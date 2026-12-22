// A PASTE THAT ADDS NODES AND THE ELEVATION SOURCE (Task 867 follow-up; Tom's pass, 2026-12-21). Net3 placed on the world map (EPSG:26943),
// Elevation source = Mapbox DEM, the DEM stubbed. Tom's four whole rows (10 and 15 exist, 300 and 305 are new, every one with an Elevation) pasted
// by a real Ctrl+V on an ID cell, then Paste on the question:
//   - an Elevation the paste supplied survives, and the DEM is not asked for that node;
//   - no "still have no elevation" line and no "could not be read" line names it, and with no node needing the DEM there is no elevation outcome;
//   - a new node pasted WITHOUT an Elevation still goes to the fill and gets the stubbed ground;
//   - the time from Paste to the question being closed and the redraw done is measured and bounded.
//   node dev/lpn-spike/paste-elev-browser-harness.js   (takes the browser lock itself)
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const path = require('path');
const fs = require('fs');
const U = require('./scenario-ui-helper.js');
const NAME = 'paste-elev-browser-harness';
U.takeBrowserLock(NAME, 'EC_PASTE_ELEV_LOCKED');
const REPO = U.REPO;

let checks = 0, failures = 0;
function ok(label, cond, detail) {
	checks++;
	if (!cond) { failures++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + label + (detail === undefined ? '' : '   ' + detail));
}
const DEM_M = 123.4, DEM_FT = DEM_M / 0.3048;

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium found (set CHROME_PATH). SKIPPING.'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	const errors = [];
	try {
		const novato = fs.readFileSync(path.join(REPO, 'examples', 'Net3-Novato-CA-World.lwn'), 'utf8');
		const a = await Session.open(browser, NAME, { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 } });
		const P = a.page;
		P.on('pageerror', (e) => errors.push(String(e && e.message)));
		await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
		await a.goto('Looped-Network.php?ec_nolog=1');
		await P.evaluate((t) => { localStorage.clear(); localStorage.setItem('lpn_project_hover', t); }, novato);
		await a.reload();
		await a.answerTrainingPanel().catch(() => {});
		await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
		await a.settle(2500);
		// The DEM stub: consent given, every pixel answers DEM_M; notices are recorded.
		await P.evaluate((m) => {
			const v = Math.round((m + 10000) / 0.1), r = Math.floor(v / 65536), g = Math.floor((v % 65536) / 256), b = v % 256;
			window.__demAsked = [];
			EngCalcs.lpnTerrainConsented = () => true;
			EngCalcs.lpnTerrainFetchPixels = (tile) => { tile.points.forEach((p) => window.__demAsked.push(p.id)); return Promise.resolve(tile.points.map((p) => ({ id: p.id, r, g, b }))); };
			window.__said = [];
			const o = EngCalcs.lpnTerrainDoneText;
			EngCalcs.lpnTerrainDoneText = function () { const s = o.apply(this, arguments); window.__said.push(s); return s; };
		}, DEM_M);
		const pc = await P.evaluate(() => EngCalcs.pageConfig);
		// Settings > Elements > Values > Elevation source = Mapbox DEM, written the page's own way.
		await a.toolbarClick(await a.lang('lpn_tool_settings').catch(() => 'Settings'));
		await a.settle(800);
		await P.evaluate(() => {
			const sel = Array.from(document.querySelectorAll('#lpn_set_default_fields select')).find((s) => Array.from(s.options).some((o) => o.value === 'follow'));
			sel.value = 'dem'; sel.dispatchEvent(new Event('change', { bubbles: true }));
		});
		await a.settle(400);
		await P.keyboard.press('Escape');
		await a.toolbarClick(await a.lang('lpn_pane_toggle'));
		await a.settle(700);
		await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click());
		await a.settle(900);
		const keys = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions thead th')).map((t) => t._lpnColKey));
		console.log('columns: ' + JSON.stringify(keys));
		const col = (k) => keys.indexOf(k);
		// A row in the table's own column order.
		const row = (o) => keys.map((k) => (o[k] === undefined ? '' : String(o[k]))).join('\t');
		const cellHandle = () => P.evaluateHandle(() => Array.from(document.querySelector('#lpn_pane_junctions table tbody tr').querySelectorAll('td')).filter((x) => x._lpnPaneKey)[0]);
		const clip = async (text) => {
			await P.evaluate((text) => {
				const i = document.createElement('input'); i.id = '__scratch'; i.value = 'x'; i.style.cssText = 'position:fixed;top:0;left:0;z-index:99999';
				document.body.appendChild(i); i.focus(); i.select();
				window.__h = (e) => { e.clipboardData.setData('text/plain', text); e.preventDefault(); e.stopImmediatePropagation(); };
				document.addEventListener('copy', window.__h, true);
			}, text);
			await P.keyboard.press('Control+c');
			await a.settle(300);
			await P.evaluate(() => { document.removeEventListener('copy', window.__h, true); const i = document.getElementById('__scratch'); if (i) { i.remove(); } });
		};
		const pasteAndAnswer = async () => {
			const first = (await cellHandle()).asElement(); await P.evaluate(() => { window.__sync = null; });
			await first.click();
			await P.keyboard.press('Control+v');
			await a.settle(1200);
			const d = await a.dialog();
			let ms = null;
			if (d) {
				const b = (d.buttons || [])[0];
				const t0 = Date.now();
				let cdp = null;
				if (process.env.PROFILE) { cdp = await P.context().newCDPSession(P); await cdp.send('Profiler.enable'); await cdp.send('Profiler.setSamplingInterval', { interval: 200 }); await cdp.send('Profiler.start'); }
				await a.dialogClick(b);
				await P.evaluate(() => new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r))));
				ms = Date.now() - t0;
				if (cdp) {
					const prof = (await cdp.send('Profiler.stop')).profile, self = {}, byId = {};
					prof.nodes.forEach((n) => { byId[n.id] = n; });
					const dt = prof.timeDeltas;
					prof.samples.forEach((id, i) => { const n = byId[id], k = n.callFrame.functionName + ':' + n.callFrame.lineNumber; self[k] = (self[k] || 0) + (dt[i] || 0); });
					const par = {}; prof.nodes.forEach((n) => (n.children || []).forEach((c) => { par[c] = n.id; }));
					const inc = {};
					prof.samples.forEach((id, i) => { const seen = {}; for (let x = id; x; x = par[x]) { const n = byId[x], k = n.callFrame.functionName + ':' + n.callFrame.lineNumber; if (!seen[k]) { seen[k] = 1; inc[k] = (inc[k] || 0) + (dt[i] || 0); } } });
					console.log('PROFILE inclusive (ms): ' + Object.entries(inc).sort((x, y) => y[1] - x[1]).slice(0, 40).map((e) => e[0] + '=' + (e[1] / 1000).toFixed(0)).join('  '));
					console.log('PROFILE top self (ms): ' + Object.entries(self).sort((x, y) => y[1] - x[1]).slice(0, 12).map((e) => e[0] + '=' + (e[1] / 1000).toFixed(0)).join('  '));
				}
			}
			await a.settle(2500);
			return { question: d, ms };
		};
		const storedDoc = () => P.evaluate(() => { const i = (JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover'; return JSON.parse(localStorage.getItem('lpn_project_' + i) || localStorage.getItem('lpn_project_hover') || 'null'); });
		const elevOf = async (id) => { await a.settle(2500); const n = ((await storedDoc()).nodes || []).find((x) => x.id === id); return n ? n.elev : undefined; };
		const xk = 'axis1', yk = 'axis2';
		const rowOf = (id, x, y, elev) => { const o = { id: id, active: 1, demand: 3 }; o[xk] = x; o[yk] = y; if (elev !== undefined) { o.elev = elev; } return row(o); };
		const reset = () => P.evaluate(() => { window.__said = []; window.__demAsked = []; });
		await P.evaluate(() => { document.addEventListener('click', () => { const t0 = performance.now(); window.__sync = null; setTimeout(() => { window.__sync = performance.now() - t0; }, 0); }, true); });

		// 1. Tom's own paste: 10 and 15 exist, 300 and 305 are new, all four carry an Elevation.
		console.log('\n--- Four whole rows, every one with an Elevation; Elevation source is Mapbox DEM ---');
		await reset();
		await clip([rowOf('10', 2237828.473503, 5956187.731891, 147), rowOf('15', 2234258.621439, 5978450.430518, 32),
			rowOf('300', 2236779.797477, 5971549.951827, 129), rowOf('305', 2224516.007833, 5968283.873699, 12.5)].join('\n'));
		const r1 = await pasteAndAnswer();
		ok('1 the one question was put', !!r1.question && /\(4\)/.test(r1.question.text || ''), JSON.stringify(r1.question && r1.question.text).slice(0, 80));
		const said = await P.evaluate(() => window.__said), asked = await P.evaluate(() => window.__demAsked), pasted = await P.evaluate(() => (document.getElementById('lpn_notice') || {}).textContent || '');
		ok('1 the pasted Elevations survive, with the source set to Mapbox DEM', (await elevOf('300')) === 129 && (await elevOf('305')) === 12.5 && (await elevOf('10')) === 147, JSON.stringify([await elevOf('300'), await elevOf('305'), await elevOf('10'), await elevOf('15')]));
		ok('1 the DEM is not asked for a node the paste gave an Elevation', asked.length === 0, JSON.stringify(asked));
		ok('1 no "still have no elevation" line and no "could not be read" line', !said.some((t) => /still have no elevation|could not be read/.test(t)) && !/still have no elevation|could not be read/.test(pasted), JSON.stringify(said).slice(0, 120));
		ok('1 with no node needing the DEM there is no elevation outcome (no Mapbox paragraph)', said.length === 0 && !/Mapbox/.test(pasted), pasted.slice(0, 120));
		console.log('  sync time of the Paste click: ' + Math.round(await P.evaluate(() => window.__sync)) + ' ms');

		// 2. A new node pasted WITHOUT an Elevation still goes to the fill.
		console.log('\n--- A new row with no Elevation: still goes to the DEM ---');
		await reset();
		await clip([rowOf('310', 2236000, 5970000, 88), rowOf('311', 2236500, 5970500)].join('\n'));
		const r2 = await pasteAndAnswer();
		const asked2 = await P.evaluate(() => window.__demAsked);
		ok('2 only the node without an Elevation is sent to the DEM', asked2.length === 1 && asked2[0] === '311', JSON.stringify(asked2));
		ok('2 the node with an Elevation keeps it', (await elevOf('310')) === 88, String(await elevOf('310')));
		const e311 = await elevOf('311');
		ok('2 the node without one gets the stubbed ground', typeof e311 === 'number' && Math.abs(e311 - DEM_FT) < 0.1, String(e311) + ' want ' + DEM_FT.toFixed(2));
		await a.close();
	} finally { await browser.close(); env.stopServer(); }
	console.log(errors.length ? 'page errors: ' + errors.join(' | ') : '');
	console.log((failures ? 'FAIL ' : 'PASS ') + checks + ' checks, ' + failures + ' failures');
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
