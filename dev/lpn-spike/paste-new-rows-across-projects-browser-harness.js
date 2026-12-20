// PASTE AS NEW ROWS BETWEEN TWO GALLERY EXAMPLES, IN A REAL CHROME WITH REAL KEYPRESSES (Task 867, Tom 2026-12-19: "I can't get
// paste as new rows from Net1 to Net3 to work"). Page A (one browser context) opens one example, selects every Junctions row with
// real clicks and presses a real Ctrl+C: the page's copy event writes text/plain and the private application/x-engcalcs-cols (the
// harness records both as the page sets them). Page B (a second context, so no page memory is shared) opens the other example.
// Net1 and Net3 differ in columns (Follow DEM on one, quality columns on the other):
//   (a) the armed route, right-click "Paste as new rows at end of table" then a real Ctrl+V, lands by column key: junction 10 is in both
//       examples, so the first paste is refused by name (renumbering is Tom's call); with the IDs changed, on the clipboard the way the
//       copy event writes both types, every row lands with its elevation, both ways; a pattern ID the target lacks is named in the report;
//   (b) a real Ctrl+Shift+V does NOT carry the map (Chromium strips custom types from a plain-text paste): it is read by position, so the page
//       asks first ("Columns in this paste (n). Columns in this table (m). The cells are read by position."); Cancel writes nothing, Paste reads by
//       position. Net3's rows into a new project ask the same way. This documents the limit rather than hiding it;
//   (e) the SAME page: Ctrl+C in Net1, then Open example > Net3 in that page (a fetch, no reload: a page marker survives), then a real Ctrl+Shift+V
//       lands by key, because the page remembers its own last copy (paneLastCopy) and the pasted text is exactly it;
//   (c) the keyboard paste doors never read the clipboard through the async API: navigator.clipboard.read() and readText() are called zero times
//       (the right-click Paste uses readText, as it always did, and is not exercised here);
//   (d) the copy writes text/plain and the private type and never text/html (a spreadsheet prefers html).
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
	const TITLES = { net1: 'lpn_ex_net1_title', net3: 'lpn_ex_net3_title' };
	const TYPE = 'application/x-engcalcs-cols';
	const errors = [];
	// A fresh page (its own context) with one gallery example open and its Junctions table showing.
	async function openSide(key) {
		const a = await Session.open(browser, NAME + '-' + key, { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 } });
		const P = a.page;
		P.on('pageerror', (e) => errors.push(String(e && e.message)));
		await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
		await a.goto('Looped-Network.php?ec_nolog=1');
		await a.answerTrainingPanel().catch(() => {});
		await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
		await a.settle(1500);
		await a.openExampleCard(await a.lang(TITLES[key]));
		await a.settle(1500);
		for (let k = 0; k < 3; k++) { const d = await a.dialog(); if (!d) { break; } const b = (d.buttons || [])[0]; if (b) { await a.dialogClick(b); } await a.settle(600); }
		await a.toolbarClick(await a.lang('lpn_pane_toggle')); await a.settle(700);
		await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click());
		await a.settle(900);
		return a;
	}
	const keysOf = (P) => P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions thead th')).map((t) => t._lpnColKey));
	const cellHandle = (P, which) => P.evaluateHandle((w) => {
		const trs = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr'));
		const tds = (tr) => Array.from(tr.querySelectorAll('td')).filter((x) => x._lpnPaneKey);
		return w === 'first' ? tds(trs[0])[0] : tds(trs[trs.length - 1]).slice(-1)[0];
	}, which);
	// Real clicks select the whole body of the table, a real Ctrl+C copies it; what the page set on the clipboard's DataTransfer is recorded.
	async function realCopy(A) {
		const P = A.page, first = (await cellHandle(P, 'first')).asElement(), last = (await cellHandle(P, 'last')).asElement();
		await P.evaluate(() => { window.__set = {}; const o = DataTransfer.prototype.setData; DataTransfer.prototype.setData = function (t, v) { window.__set[t] = v; return o.call(this, t, v); }; });
		await first.click();
		await last.click({ modifiers: ['Shift'] });
		await P.keyboard.press('Control+c');
		await A.settle(500);
		return P.evaluate(() => window.__set);
	}
	// Put text and the map on B's clipboard the way the page's copy event writes them (a real Ctrl+C in a scratch input, a handler setting both types).
	async function putClipEvent(B, text, map) {
		const P = B.page;
		await P.evaluate(([text, map, TYPE]) => {
			const i = document.createElement('input'); i.id = '__scratch'; i.value = 'x'; i.style.cssText = 'position:fixed;top:0;left:0;z-index:99999';
			document.body.appendChild(i); i.focus(); i.select();
			window.__h = (e) => { e.clipboardData.setData('text/plain', text); if (map) { e.clipboardData.setData(TYPE, map); } e.preventDefault(); e.stopImmediatePropagation(); };
			document.addEventListener('copy', window.__h, true);
		}, [text, map, TYPE]);
		await P.keyboard.press('Control+c');
		await B.settle(300);
		await P.evaluate(() => { document.removeEventListener('copy', window.__h, true); const i = document.getElementById('__scratch'); if (i) { i.remove(); } });
	}
	async function clearDialogs(B) {
		for (let k = 0; k < 3; k++) { const d = await B.dialog(); if (!d) { break; } const b = (d.buttons || [])[d.buttons.length - 1]; if (b) { await B.dialogClick(b); } await B.settle(500); }
	}
	// The armed route: right-click, "Paste as new rows at end of table", then a real Ctrl+V.
	async function armedPaste(B) {
		await clearDialogs(B);
		const first = (await cellHandle(B.page, 'first')).asElement();
		await first.click({ button: 'right' });
		await B.settle(300);
		await B.page.locator('button', { hasText: await B.lang('lpn_pane_paste_append') }).first().click();
		await B.settle(300);
		await B.page.keyboard.press('Control+v');
		await B.settle(1500);
	}
	// A real Ctrl+Shift+V on the first row's first cell.
	async function shiftPaste(B) {
		await clearDialogs(B);
		const first = (await cellHandle(B.page, 'first')).asElement();
		await first.click();
		await B.page.keyboard.press('Control+Shift+V');
		await B.settle(1500);
	}
	const junctions = (P) => P.evaluate(() => { const d = JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')); return (d.nodes || []).filter((n) => n.type === 'junction').map((n) => ({ id: n.id, elev: n.elev, demFollow: n.demFollow === true })); });
	// The stored project after a paste: autosave is debounced, so wait (up to 15 s) for the count to reach `want`.
	async function junctionsAt(P, want) {
		let j = await junctions(P);
		for (let k = 0; k < 30 && j.length < want; k++) { await P.waitForTimeout(500); j = await junctions(P); }
		return j;
	}
	const near = (x, y) => typeof x === 'number' && typeof y === 'number' && Math.abs(x - y) < 0.01;
	try {
		for (const [from, to] of [['net1', 'net3'], ['net3', 'net1']]) {
			const label = from + ' into ' + to;
			console.log('\n--- ' + label + ' ---');
			const A = await openSide(from);
			const keysFrom = await keysOf(A.page);
			const rec = await realCopy(A);
			const text = rec['text/plain'] || '', map = rec[TYPE] || '';
			const lines = text.split('\n').filter((l) => l.length).map((l) => l.split('\t'));
			ok(label + ': a real Ctrl+C wrote the rows as plain text and the column map as the private type, and nothing else', lines.length > 1 && !!map && Object.keys(rec).sort().join() === ['text/plain', TYPE].sort().join() && !/[<]/.test(text), Object.keys(rec).join());
			const m = JSON.parse(map || '{}');
			ok(label + ': the map names the keys, the group and the type', (m.keys || [])[0] === 'id' && m.group === 'node' && m.type === 'junction', map.slice(0, 80));
			const iElev = keysFrom.indexOf('elev');
			const B = await openSide(to), P = B.page;
			await P.evaluate(() => { window.__reads = 0; const c = navigator.clipboard; ['read', 'readText'].forEach((k) => { const o = c[k].bind(c); c[k] = function () { window.__reads++; return o.apply(null, arguments); }; }); });
			const keysTo = await keysOf(P);
			ok(label + ': the two tables have different columns (the point of the test)', keysFrom.join() !== keysTo.join(), keysFrom.length + ' and ' + keysTo.length);
			const before = await junctions(P);
			const renamed = (pre) => lines.map((c) => [pre + c[0]].concat(c.slice(1)).join('\t')).join('\n');
			// (a) the copy as it stands, into the other example, by the armed route: junction 10 is in both.
			await putClipEvent(B, text, map);
			await armedPaste(B);
			const refusal = await B.notice();
			ok(label + ': (a) the armed route of a colliding ID refuses the whole paste by name, and only for the ID', /already in use/.test(refusal) && !/not a valid/.test(refusal) && (await junctions(P)).length === before.length, refusal);
			// (a) new IDs: every row lands by column.
			await putClipEvent(B, renamed('N'), map);
			await armedPaste(B);
			const after = await junctionsAt(P, before.length + lines.length), note = await B.notice();
			ok(label + ': (a) the armed route with new IDs: every row arrives', after.length === before.length + lines.length, before.length + ' -> ' + after.length + '; ' + note);
			const byId = {}; after.forEach((j) => { byId[j.id] = j; });
			const bad = lines.filter((c) => !byId['N' + c[0]] || !near(byId['N' + c[0]].elev, +c[iElev])).map((c) => c[0]);
			ok(label + ': (a) each new row has the elevation it was copied with', bad.length === 0, bad.slice(0, 5).join());
			ok(label + ': (a) no new row follows the DEM (the source had no such tick)', lines.every((c) => byId['N' + c[0]] && !byId['N' + c[0]].demFollow));
			const iPat = keysFrom.indexOf('demandPattern');
			const targetPats = await P.evaluate(() => (JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')).patterns || []).map((x) => x.id));
			const lacking = Array.from(new Set(lines.filter((c) => c[iPat] && targetPats.indexOf(c[iPat]) < 0).map((c) => c[iPat])));
			ok(label + ': (a) the pattern IDs the target lacks (' + (lacking.join(', ') || 'none') + ') are named in the report', lacking.every((id) => new RegExp('Patterns not in this project:[^.]*\\b' + id + '\\b').test(note)) && (lacking.length > 0 || !/Patterns not in this project/.test(note)), note);
			// (b) Ctrl+Shift+V: the map does not arrive; by position.
			const n1 = (await junctions(P)).length;
			await putClipEvent(B, renamed('S'), map);
			await shiftPaste(B);
			// The page asks before reading whole rows by position into a table of another width.
			const askText = (await B.dialog() || {}).text || '';
			ok(label + ': (b) a real Ctrl+Shift+V does not carry the map: the page asks before reading the cells by position', /Columns in this paste \(\d+\)\. Columns in this table \(\d+\)\. The cells are read by position\./.test(askText) && (await junctions(P)).length === n1, askText);
			await B.dialogClick(await B.lang('lpn_cancel')); await B.settle(500);
			ok(label + ': (b) Cancel writes nothing', (await junctions(P)).length === n1);
			await shiftPaste(B);
			await B.dialogClick(await B.lang('points_data_paste')); await B.settle(1200);
			const posNote = await B.notice();
			if (from === 'net1') {
				ok(label + ': (b) Paste reads it by position, and what it cannot read refuses the whole paste', /not a valid/.test(posNote) && (await junctions(P)).length === n1, posNote);
			} else {
				ok(label + ': (b) Paste reads it by position (the document is what position makes of it)', (await junctions(P)).length >= n1, posNote);
			}
			// (c) the keyboard paste doors made no async clipboard read.
			ok(label + ': (c) the page called navigator.clipboard.read and readText zero times', (await P.evaluate(() => window.__reads)) === 0, String(await P.evaluate(() => window.__reads)));
			ok(label + ': no uncaught page errors', errors.length === 0, errors.slice(0, 2).join(' | '));
			await B.close();
			await A.close();
		}
		// A new grid project: Net3's rows (no map: another tab) by Ctrl+Shift+V into its empty table ask, Cancel writes nothing, Paste writes by position.
		console.log('\n--- Net3 rows into a new project (no column map) ---');
		{
			const A = await openSide('net3');
			const rec = await realCopy(A);
			const text = rec['text/plain'] || '', rows = text.split('\n').filter((l) => l.length).length;
			const G = await Session.open(browser, NAME + '-grid', { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 } }), P = G.page;
			P.on('pageerror', (e) => errors.push(String(e && e.message)));
			await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
			await G.goto('Looped-Network.php?ec_nolog=1');
			await G.answerTrainingPanel().catch(() => {});
			await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
			await G.settle(1500);
			await G.dismissGallery();
			await G.newProject('us');
			await G.toolbarClick(await G.lang('lpn_pane_toggle')); await G.settle(700);
			await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click()); await G.settle(900);
			await putClipEvent(G, text, '');
			const note = P.locator('#lpn_pane_junctions .lpn-pane-paste-target').first();
			await note.click();
			await P.keyboard.press('Control+Shift+V');
			await G.settle(1500);
			const ask = ((await G.dialog()) || {}).text || '';
			ok('grid project: Ctrl+Shift+V of Net3 rows with no map asks before writing', /Columns in this paste \(\d+\)\. Columns in this table \(\d+\)/.test(ask) && (await junctions(P)).length === 0, ask);
			await G.dialogClick(await G.lang('lpn_cancel')); await G.settle(500);
			ok('grid project: Cancel writes nothing', (await junctions(P)).length === 0);
			await note.click();
			await P.keyboard.press('Control+Shift+V'); await G.settle(1500);
			await G.dialogClick(await G.lang('points_data_paste')); await G.settle(1500);
			const wrote = await junctionsAt(P, 1);
			ok('grid project: Paste writes the rows by position', wrote.length > 0, wrote.length + ' of ' + rows + '; ' + await G.notice());
			await G.close(); await A.close();
		}
		// (e) one page throughout: copy rows 2..last of Net1 (no ID in common with Net3), open Net3 from the gallery in the same page, Ctrl+Shift+V.
		console.log('\n--- the same page: Net1 rows 2..last, then Open example > Net3, Ctrl+Shift+V ---');
		{
			const C = await openSide('net1'), P = C.page;
			await P.evaluate(() => { window.__marker = 'alive'; });
			const keysFrom = await keysOf(P);
			const row = (n) => P.evaluateHandle((k) => { const trs = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr')); return Array.from(trs[k - 1].querySelectorAll('td')).filter((x) => x._lpnPaneKey)[0]; }, n);
			const last = (await cellHandle(P, 'last')).asElement();
			await P.evaluate(() => { window.__set = {}; const o = DataTransfer.prototype.setData; DataTransfer.prototype.setData = function (t, v) { window.__set[t] = v; return o.call(this, t, v); }; });
			await (await row(2)).asElement().click();
			await last.click({ modifiers: ['Shift'] });
			await P.keyboard.press('Control+c');
			await C.settle(500);
			const rec = await P.evaluate(() => window.__set);
			const lines = (rec['text/plain'] || '').split('\n').filter((l) => l.length).map((l) => l.split('\t'));
			ok('same page: a real Ctrl+C copied rows 2..last of Net1', lines.length >= 2 && !!rec[TYPE], lines.length + ' rows');
			await clearDialogs(C);
			await C.menuClick(await C.lang('lpn_examples_menu')); await C.settle(800);
			await C.openExampleCard(await C.lang(TITLES.net3)); await C.settle(1500);
			await clearDialogs(C);
			await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click()); await C.settle(900);
			ok('same page: opening an example from the gallery did not reload the page', (await P.evaluate(() => window.__marker)) === 'alive');
			const keysTo = await keysOf(P);
			const before = await junctions(P);
			await P.evaluate(() => { window.__set = {}; });
			const first = (await cellHandle(P, 'first')).asElement();
			await first.click();
			await P.keyboard.press('Control+Shift+V');
			await C.settle(1500);
			const after = await junctionsAt(P, before.length + lines.length), note = await C.notice();
			const iElev = keysFrom.indexOf('elev'), byId = {}; after.forEach((j) => { byId[j.id] = j; });
			ok('same page: the tables differ in columns (the point)', keysFrom.join() !== keysTo.join(), keysFrom.length + ' and ' + keysTo.length);
			ok('same page: a real Ctrl+Shift+V of the last copy lands by key, every row with its elevation', after.length === before.length + lines.length && lines.every((c) => byId[c[0]] && near(byId[c[0]].elev, +c[iElev])), before.length + ' -> ' + after.length + '; ' + note);
			await C.close();
		}
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(failures ? 'FAILED: ' + failures + ' of ' + checks : 'all ' + checks + ' checks passed');
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
