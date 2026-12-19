// A TANK'S HEAD ON ITS MAP LABEL AND IN PROPERTIES FOLLOWS THE RUN (reported by an outside tester,
// 2026-12-19: "Tank T2 Head H in label and Properties stays at 124 through the EPS even though the
// Time Series graph indicates that the head varies").
//
//   node dev/lpn-spike/tank-head-eps-browser-harness.js
//
// The fixture is the tester's file: tank T2 (initial depth 4 = maximum, overflow YES) draws down
// under its rules. Inside a run the tank's head is a RESULT, the frame's, and every display of it
// (the label's H=, the Properties Head row, the Depth row, the Tables pane) must read that one
// number. Opens the file, runs the period run, steps the clock and compares each display with the
// frame the graph reads.
//
// DO NOT PREFIX THIS WITH `flock`: it takes /tmp/engcalcs-browser.lock itself.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const path = require('path');
const fs = require('fs');
const { execFileSync, spawnSync } = require('child_process');
const REPO = path.resolve(__dirname, '..', '..');
const NAME = 'tank-head-eps-browser-harness';
const FIXTURE = path.join(__dirname, 'fixtures', 'tank-head-eps.epp');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
if (process.env.EC_THE_LOCKED !== '1') {
	let has = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); has = true; } catch (e) { /* none */ }
	if (has) {
		const r = spawnSync('flock', ['-E', '75', '-w', '280', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { EC_THE_LOCKED: '1' }) });
		if (r.status === 75) { console.error(NAME + ': NOT RUN -- browser lock held 280 s.'); process.exit(1); }
		process.exit(r.status === null ? 1 : r.status);
	}
}
let fails = 0;
function ok(name, cond, extra) {
	if (!cond) { fails++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
}

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium; SKIPPING'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const a = await Session.open(browser, 'the');
		const errors = [];
		a.page.on('pageerror', (e) => errors.push(String(e && e.message)));
		await a.page.setViewportSize({ width: 1600, height: 1000 });
		await a.goto('Looped-Network.php?ec_nolog=1');
		await a.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await a.writeFile('tank-head-eps.epp', fs.readFileSync(FIXTURE, 'utf8'));
		await a.queuePick('tank-head-eps.epp');
		await a.menuClick(await a.lang('lpn_file_open'));
		await a.settle(2500);
		for (let k = 0; k < 4; k++) {
			const d = await a.dialog();
			if (!d) { break; }
			await a.page.evaluate(() => {
				const b = document.querySelector('#lpn_dialog_buttons button');
				if (b) { b.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); }
			});
			await a.settle(1200);
		}
		await a.page.evaluate(() => { EngCalcs.lpnTimeRunNow(); });
		await a.waitFor(() => a.page.evaluate(() => EngCalcs.lpnTimeRunState().frames > 1), 'the period run', 120000);
		const frames = await a.page.evaluate(() => EngCalcs.lpnTimeRunFrames().map((f) => ({ t: f.t, head: f.heads.T2 })));
		const hs = frames.map((f) => f.head);
		ok('premise: the graph moves T2 (head ' + Math.min.apply(null, hs).toFixed(2) + ' to ' + Math.max.apply(null, hs).toFixed(2) + ')',
			Math.max.apply(null, hs) - Math.min.apply(null, hs) > 2);

		// Select T2 by its label, as a person does.
		const pos = await a.page.evaluate(() => {
			const e = Array.from(document.querySelectorAll('svg text')).find((x) => /T2/.test(x.textContent));
			if (!e) { return null; }
			const r = e.getBoundingClientRect(); return [r.x + r.width / 2, r.y + r.height / 2];
		});
		ok('T2 has a label on the map', !!pos);
		await a.page.mouse.click(pos[0], pos[1]);
		await a.settle(800);

		const read = () => a.page.evaluate(() => {
			const lab = Array.from(document.querySelectorAll('svg text')).map((x) => x.textContent).find((x) => /T2/.test(x)) || '';
			const row = (re) => {
				const r = Array.from(document.querySelectorAll('tr, .lpn-field, label')).map((e) => e.textContent.trim().replace(/\s+/g, ' ')).find((x) => re.test(x));
				const m = r && /(-?\d+(?:\.\d+)?)\s*$/.exec(r);
				return m ? parseFloat(m[1]) : NaN;
			};
			const m = /H\s*=\s*(-?\d+(?:\.\d+)?)/.exec(lab);
			return { label: m ? parseFloat(m[1]) : NaN, propHead: row(/^Head \(/), propDepth: row(/^Depth \(/) };
		});
		for (const k of [0, 4, 12, 24]) {
			const f = frames[k];
			await a.page.evaluate((t) => EngCalcs.lpnTimeGoTo(t), f.t);
			await a.settle(600);
			const r = await read();
			const near = (v, w, tol) => Math.abs(v - w) <= tol;
			ok('t=' + f.t + 's: label H= is the frame head ' + f.head.toFixed(2), near(r.label, f.head, 0.06), String(r.label));
			ok('t=' + f.t + 's: Properties Head is the frame head', near(r.propHead, f.head, 0.01), String(r.propHead));
			ok('t=' + f.t + 's: Properties Depth is the frame head less the base (120)', near(r.propDepth, f.head - 120, 0.01), String(r.propDepth));
		}
		ok('no uncaught page errors', errors.length === 0, errors.slice(0, 2).join(' | '));
		await a.close();
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
