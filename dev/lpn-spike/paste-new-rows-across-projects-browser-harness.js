// PASTE AS NEW ROWS BETWEEN TWO GALLERY EXAMPLES, IN A REAL CHROME (Task 867, Tom 2026-12-19: "I can't get paste
// as new rows from Net1 to Net3 to work"). Copies every Junctions row of one example the way the Tables' own copy
// does, opens the other, and pastes with Ctrl+Shift+V. Net1 and Net3 share junction IDs, so the whole paste is
// refused until the IDs are changed; the harness changes them (the clerk's own remedy) and then asserts every row
// arrives with its elevation, though the two tables' columns differ (Follow DEM on one, quality columns on the other):
// a whole-row copy pasted by this page lands by column key, not position (paneRemapByKeys()).
//   node dev/lpn-spike/paste-new-rows-across-projects-browser-harness.js   (takes the browser lock itself)
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const path = require('path');
const U = require('./scenario-ui-helper.js');
const NAME = 'paste-new-rows-across-projects-browser-harness';
U.takeBrowserLock(NAME, 'EC_PASTE_NEWROWS_LOCKED');
const REPO = U.REPO;

let checks = 0, failures = 0;
function ok(label, cond, detail) {
	checks++;
	if (!cond) { failures++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + label + (detail === undefined ? '' : '   ' + detail));
}

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium found (set CHROME_PATH). SKIPPING.'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const a = await Session.open(browser, NAME, { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 } });
		const P = a.page;
		const errors = [];
		P.on('pageerror', (e) => errors.push(String(e && e.message)));
		await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
		await a.goto('Looped-Network.php?ec_nolog=1');
		await a.answerTrainingPanel().catch(() => {});
		await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
		await a.settle(1500);

		const openTab = async () => {
			if (!(await P.evaluate(() => { const e = document.getElementById('lpn_pane_tab_junctions'); return !!e && e.getBoundingClientRect().width > 0; }))) {
				await a.toolbarClick(await a.lang('lpn_pane_toggle')); await a.settle(600);
			}
			await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click());
			await a.settle(800);
			if (!(await P.evaluate(() => document.querySelectorAll('#lpn_pane_junctions tbody tr').length))) {
				await a.toolbarClick(await a.lang('lpn_pane_toggle')); await a.settle(700);
				await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click());
				await a.settle(900);
			}
		};
		const heads = () => P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions th')).filter((t) => t.getBoundingClientRect().width > 0).map((t) => t.textContent.replace(/­/g, '').replace(/\s+/g, ' ').trim()));
		// Select the whole body of the table by its first and last cells, and read the copy text.
		const copyAll = () => P.evaluate(() => {
			const trs = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr'));
			const cells = (tr) => Array.from(tr.querySelectorAll('td')).filter((x) => x._lpnPaneKey);
			const first = cells(trs[0])[0], last = cells(trs[trs.length - 1]).slice(-1)[0];
			first.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, detail: 1 }));
			first.dispatchEvent(new MouseEvent('mouseup', { bubbles: true, detail: 1 }));
			last.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, detail: 1, shiftKey: true }));
			last.dispatchEvent(new MouseEvent('mouseup', { bubbles: true, detail: 1, shiftKey: true }));
			const dt = new DataTransfer();
			last.closest('table').dispatchEvent(new ClipboardEvent('copy', { clipboardData: dt, bubbles: true, cancelable: true }));
			return dt.getData('text/plain');
		});
		// Ctrl+Shift+V on a cell, then the paste event.
		const pasteNew = (text) => P.evaluate((tx) => {
			const td = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr:first-child td')).find((x) => x._lpnPaneKey);
			td.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, detail: 1 }));
			td.dispatchEvent(new MouseEvent('mouseup', { bubbles: true, detail: 1 }));
			td.dispatchEvent(new KeyboardEvent('keydown', { key: 'V', ctrlKey: true, shiftKey: true, bubbles: true, cancelable: true }));
			const dt = new DataTransfer(); dt.setData('text/plain', tx);
			td.closest('table').dispatchEvent(new ClipboardEvent('paste', { clipboardData: dt, bubbles: true, cancelable: true }));
		}, text);
		const junctions = () => P.evaluate(() => { const d = JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')); return (d.nodes || []).filter((n) => n.type === 'junction').map((n) => ({ id: n.id, elev: n.elev })); });
		const dialogOff = async () => { for (let k = 0; k < 3; k++) { const d = await a.dialog(); if (!d) { break; } const b = (d.buttons || [])[0]; if (b) { await a.dialogClick(b); } await a.settle(600); } };

		// One page throughout, as Tom's session was: each example opens from the gallery (Open example...) into its own tab, so what the
		// page last copied is still known when the second one is pasted into.
		const TITLES = { net1: 'lpn_ex_net1_title', net3: 'lpn_ex_net3_title' };
		let first = true;
		const load = async (key) => {
			if (!first) { await dialogOff(); await a.menuClick(await a.lang('lpn_examples_menu')); await a.settle(800); }
			first = false;
			await a.openExampleCard(await a.lang(TITLES[key]));
			await a.settle(1500); await dialogOff();
			await openTab();
		};
		const near = (x, y) => typeof x === 'number' && typeof y === 'number' && Math.abs(x - y) < 0.01;
		const num = (t) => (t === '' || t === undefined ? undefined : +t);
		for (const [from, to] of [['net1', 'net3'], ['net3', 'net1']]) {
			const label = from + ' into ' + to;
			console.log('\n--- ' + label + ' ---');
			await load(from);
			const keysFrom = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions thead th')).map((t) => t._lpnColKey));
			const text = await copyAll();
			const lines = text.split('\n').filter((l) => l.length).map((l) => l.split('\t'));
			ok(label + ': the copy holds the source rows', lines.length > 1, lines.length + ' lines');
			const iElev = keysFrom.indexOf('elev');
			await load(to);
			const keysTo = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions thead th')).map((t) => t._lpnColKey));
			ok(label + ': the two tables have different columns (the point of the test)', keysFrom.join() !== keysTo.join(), keysFrom.length + ' and ' + keysTo.length);
			const before = await junctions();
			// The IDs collide (both examples have a junction 10): the whole paste is refused, by name, and nothing is written.
			await pasteNew(text);
			await a.settle(800);
			ok(label + ': a colliding ID refuses the whole paste by name', /already in use/.test(await a.notice()) && (await junctions()).length === before.length, await a.notice());
			// The clerk's remedy: other IDs.
			const renamed = lines.map((c) => ['N' + c[0]].concat(c.slice(1)).join('\t')).join('\n');
			await pasteNew(renamed);
			await a.settle(1000);
			const after = await junctions();
			ok(label + ': with new IDs every row arrives', after.length === before.length + lines.length, before.length + ' -> ' + after.length + '; ' + (await a.notice()));
			const byId = {}; after.forEach((j) => { byId[j.id] = j; });
			const bad = lines.filter((c) => !byId['N' + c[0]] || !near(byId['N' + c[0]].elev, num(c[iElev]))).map((c) => c[0]);
			ok(label + ': each new row has the elevation it was copied with', bad.length === 0, bad.slice(0, 5).join());
			const dem = await P.evaluate((ids) => { const d = JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')); return d.nodes.filter((n) => ids.indexOf(n.id) >= 0).map((n) => [n.id, n.demFollow === true, n.demand, n.demands]); }, lines.map((c) => 'N' + c[0]));
			ok(label + ': no new row follows the DEM (the source had no such tick)', dem.every((r) => r[1] === false), JSON.stringify(dem.filter((r) => r[1]).slice(0, 3)));
			ok(label + ': no uncaught page errors', errors.length === 0, errors.slice(0, 2).join(' | '));
		}
		await a.close();
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(failures ? 'FAILED: ' + failures + ' of ' + checks : 'all ' + checks + ' checks passed');
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
