// THE TANKS TABLE CARRIES A TANK'S VOLUME CURVE (Mauricio, 2026-12: "The tank curve works well in the property tab, but
// is it missing in table."). Run with:
//   node dev/lpn-spike/tank-volume-curve-table-browser-harness.js
// (it takes /tmp/engcalcs-browser.lock itself; never wrap it in that lock).
//
// Opens a two-tank .inp, one tank on a volume curve, and reads the Tanks table: a Tank volume column after Maximum depth,
// the curved tank's cell holding its curve, and its diameter and minimum volume reading Not used, as the Properties box
// hides them. The other tank keeps typeable cells. Choosing the curve in the table writes it to the tank.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const path = require('path');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_TANKVOLCURVE_LOCKED';

if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* none */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '180', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.error) { console.error('tank-volume-curve-table-browser-harness: flock re-exec failed: ' + r.error.message); process.exit(1); }
		if (r.status === 75) {
			console.error('tank-volume-curve-table-browser-harness: NOT RUN -- another session held ' + LOCK_FILE + ' for 180 s.');
			process.exit(1);
		}
		process.exit(r.status === null ? 1 : r.status);
	}
	console.error('tank-volume-curve-table-browser-harness: no `flock` binary found -- running WITHOUT the browser lock.');
}

let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}

const INP = [
	'[TITLE]', 'Two tanks, one on a volume curve', '',
	'[JUNCTIONS]', ' J1  100  10', '',
	'[RESERVOIRS]', ' R1  150', '',
	'[TANKS]',
	';ID  Elev  InitLvl  MinLvl  MaxLvl  Diam  MinVol  VolCurve',
	' T1  120  5  1  10  20  0  VC',
	' T2  120  5  1  10  30  0', '',
	'[PIPES]', ' P1  R1  J1  1000  12  100  0  Open', ' P2  J1  T1  1000  8  100  0  Open', ' P3  J1  T2  1000  8  100  0  Open', '',
	'[CURVES]', ';VOLUME:', ' VC  0  0', ' VC  5  2000', ' VC  10  5000', '',
	'[OPTIONS]', ' Units GPM', ' Headloss H-W', '',
	'[COORDINATES]', ' J1  0  0', ' R1  -100  0', ' T1  100  50', ' T2  100  -50', '',
	'[END]', ''
].join('\n');

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	let chromium;
	try { chromium = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core')).chromium; }
	catch (err) { console.error('playwright-core is not installed (cd dev/browser-pass && npm install).'); process.exit(1); }
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) {
		console.error('tank-volume-curve-table-browser-harness: no Chromium found (set CHROME_PATH). SKIPPING.');
		env.stopServer();
		process.exit(0);
	}
	const browser = await chromium.launch({ executablePath });
	try {
		const a = await Session.open(browser, 'tankvolcurve', { viewport: { width: 1700, height: 950 } });
		const page = a.page;
		await page.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
		await a.goto('Looped-Network.php?ec_nolog=1');
		await page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await page.setInputFiles('#lpn_inp_file', { name: 'TwoTanks.inp', mimeType: 'text/plain', buffer: Buffer.from(INP) });
		await a.settle(1500);
		for (let k = 0; k < 4; k++) {
			if (!(await a.dialog())) { break; }
			await page.click('#lpn_dialog_buttons button');
			await a.settle(800);
		}
		ok('the two-tank file opened', (await a.nodeCount()) >= 4, String(await a.nodeCount()));
		await a.toolbarClick(await a.lang('lpn_pane_toggle'));
		await a.settle(500);
		await page.click('#lpn_pane_tab_tanks');
		await a.settle(800);
		const read = () => page.evaluate(() => {
			const t = document.querySelector('#lpn_pane_tanks table');
			const heads = Array.from(t.querySelectorAll('th')).map((h) => h.textContent.replace(/­/g, '').trim());
			const rows = Array.from(t.querySelectorAll('tbody tr')).map((tr) => Array.from(tr.children).map((td) => {
				const i = td.querySelector('input, select');
				return { text: td.textContent.trim(), ctl: i ? i.tagName : '', value: i ? i.value : null };
			}));
			return { heads, rows };
		});
		const tVol = await a.lang('lpn_curve_kind_volume'), tMax = await a.lang('lpn_field_tank_maxlevel_short'),
			tDia = await a.lang('lpn_field_tank_diameter'), tMinV = await a.lang('lpn_field_tank_minvol'), notUsed = await a.lang('lpn_pane_not_used');
		let s = await read();
		const iVol = s.heads.findIndex((h) => h.indexOf(tVol) === 0), iMax = s.heads.findIndex((h) => h.indexOf(tMax) === 0),
			iDia = s.heads.findIndex((h) => h.indexOf(tDia) === 0), iMinV = s.heads.findIndex((h) => h.indexOf(tMinV) === 0);
		ok('the Tanks table has a ' + tVol + ' column, right after ' + tMax, iVol >= 0 && iVol === iMax + 1, s.heads.join(' | '));
		const row = (id) => s.rows.find((r) => r.some((c) => c.value === id || c.text === id));
		let t1 = row('T1'), t2 = row('T2');
		ok('both tanks have a row', !!t1 && !!t2, s.rows.length + ' rows');
		if (t1 && t2 && iVol >= 0) {
			ok('T1\'s cell is a chooser holding its curve VC', t1[iVol].ctl === 'SELECT' && t1[iVol].value === 'VC', JSON.stringify(t1[iVol]));
			ok('T2\'s cell is a chooser holding no curve', t2[iVol].ctl === 'SELECT' && t2[iVol].value === '', JSON.stringify(t2[iVol]));
			ok('T1 runs on its curve, so its diameter and minimum volume read ' + notUsed, t1[iDia].text === notUsed && t1[iMinV].text === notUsed && !t1[iDia].ctl,
				JSON.stringify([t1[iDia], t1[iMinV]]));
			ok('T2\'s diameter stays a typeable 30', t2[iDia].ctl === 'INPUT' && t2[iDia].value === '30', JSON.stringify(t2[iDia]));
			// Choose VC for T2 in the table, the way a reader does.
			await page.evaluate(([col]) => {
				const tr = Array.from(document.querySelectorAll('#lpn_pane_tanks table tbody tr'))
					.find((r) => Array.from(r.querySelectorAll('input')).some((i) => i.value === 'T2') || r.textContent.indexOf('T2') >= 0);
				const sel = tr.children[col].querySelector('select');
				sel.value = 'VC';
				sel.dispatchEvent(new Event('change', { bubbles: true }));
			}, [iVol]);
			await a.settle(900);
			s = await read();
			t2 = row('T2');
			ok('choosing VC for T2 in the table holds, and its diameter now reads ' + notUsed, t2 && t2[iVol].value === 'VC' && t2[iDia].text === notUsed,
				JSON.stringify(t2 && [t2[iVol], t2[iDia]]));
		}
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall tank volume curve table checks passed');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
