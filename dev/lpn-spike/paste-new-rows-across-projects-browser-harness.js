// PASTE AS NEW ROWS BETWEEN TWO GALLERY EXAMPLES, IN A REAL CHROME WITH REAL KEYPRESSES (Task 867, Tom 2026-12-19: "I can't get
// paste as new rows from Net1 to Net3 to work"). Page A (one browser context) opens one example, selects every Junctions row with
// real clicks and presses a real Ctrl+C: the page's copy event writes text/plain and the private application/x-engcalcs-cols (the
// harness records both as the page sets them). Page B (a second context, so no page memory is shared) opens the other example.
// Net1 and Net3 differ in columns (Follow DEM on one, quality columns on the other):
//   (a) the armed route, right-click "Paste as new rows at end of table" then a real Ctrl+V, lands by column key: junction 10 is in both
//       examples, so the first paste is refused by name (renumbering is Tom's call); with the IDs changed, on the clipboard the way the
//       copy event writes both types, every row lands with its elevation, both ways; a pattern ID the target lacks is named in the report;
//   (b) a real Ctrl+Shift+V does NOT carry the map (Chromium strips custom types from a plain-text paste): it is read by position at once, never
//       asked about first, and the report says the two widths ("Columns in this paste (n) differ from this table (m)."). Net3's rows into a new
//       project are pasted by position, warned about after, and one real Ctrl+Z takes the whole paste back. This documents the limit rather than hiding it;
//   (e) the SAME page: Ctrl+C in Net1, then Open example > Net3 in that page (a fetch, no reload: a page marker survives), then a real Ctrl+Shift+V
//       lands by key, because the page remembers its own last copy (paneLastCopy) and the pasted text is exactly it;
//   (c) the keyboard paste doors never read the clipboard through the async API: navigator.clipboard.read() and readText() are called zero times
//       (the right-click Paste uses readText, as it always did, and is not exercised here);
//   (d) the copy writes text/plain, the private type, and an HTML table of the same cells carrying the map (the right-click Paste reads that);
//   (f) Tom's four sequences of 2026-12-20, one browser, two tabs, the real clipboard: each ends with a message on screen and the right outcome
//       (ZZ9 on a Demand pattern cell names the pattern; Paste as new rows of Net1's junctions into Net3 refuses junction 10 by name; the right-click
//       Paste over Net3's rows keeps them in their places, selected and in view; Ctrl+Shift+V says why nothing was pasted), and Net1's rows 2..last
//       pasted as new rows across tabs land by key and show in Net3's table.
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
			ok(label + ': a real Ctrl+C wrote the rows as plain text, the column map as the private type, and an HTML table carrying the map, and nothing else', lines.length > 1 && !!map && Object.keys(rec).sort().join() === ['text/plain', TYPE, 'text/html'].sort().join() && !/[<]/.test(text) && /^<table data-engcalcs-cols="/.test(rec['text/html'] || '') && (rec['text/html'].match(/<tr>/g) || []).length === lines.length, Object.keys(rec).join());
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
			// (b) Ctrl+Shift+V: the map does not arrive; by position, nothing asked first, the widths said in the report.
			const n1 = (await junctions(P)).length;
			await putClipEvent(B, renamed('S'), map);
			await shiftPaste(B);
			// Wider: a warning with both counts. Narrower (from the first column): information, naming the columns the cells were read as.
			const posNote = await B.notice(), widthSaid = keysFrom.length > keysTo.length
				? (await B.lang('lpn_pane_paste_width_differs')).replace('{n}', String(keysFrom.length)).replace('{m}', String(keysTo.length))
				: (await B.lang('lpn_pane_paste_width_first')).split('{n}').join(String(keysFrom.length)).split(': {cols}')[0] + ': ';
			ok(label + ': (b) a real Ctrl+Shift+V does not carry the map: read by position with nothing asked first', !(await B.dialog()), JSON.stringify(await B.dialog()));
			ok(label + ': (b) ...what position cannot read refuses the whole paste; wider, the widths and the suggestion lead the reasons; narrower, the columns read follow them', /not a valid/.test(posNote) && (keysFrom.length > keysTo.length ? posNote.indexOf(widthSaid + ' ' + await B.lang('lpn_pane_paste_by_column_tip') + ' Nothing was pasted.') === 0 : posNote.indexOf(widthSaid) > 0) && (await junctions(P)).length === n1, posNote);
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
			const gNote = await G.notice(), gCols = await keysOf(P), wide = text.split('\n')[0].split('\t').length;
			ok('grid project: Ctrl+Shift+V of Net3 rows with no map writes them by position, nothing asked first', !(await G.dialog()) && (await junctionsAt(P, rows)).length === rows, gNote);
			ok('grid project: ...then warns, after the counts, with both widths and the way back',
				gNote.indexOf((await G.lang('lpn_pane_paste_width_differs')).replace('{n}', String(wide)).replace('{m}', String(gCols.length)) + ' ' + await G.lang('lpn_pane_paste_check_undo')) > 0, gNote);
			ok('grid project: the table shows the pasted rows', (await P.evaluate(() => document.querySelectorAll('#lpn_pane_junctions table tbody tr').length)) === rows);
			// One real Ctrl+Z takes the whole paste back (the paste is one undo step).
			const first = (await cellHandle(P, 'first')).asElement();
			await first.click();
			await P.keyboard.press('Control+z');
			await G.settle(1200);
			let back = await junctions(P);
			for (let k = 0; k < 30 && back.length; k++) { await P.waitForTimeout(500); back = await junctions(P); }
			ok('grid project: one Ctrl+Z undoes the whole paste', back.length === 0, String(back.length));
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
		// One tab: Net3's Junctions copied, a new Local US project made in the same page, Ctrl+Shift+V on its empty table: the page's own last copy, by key.
		console.log('\n--- one tab: Net3 rows into a new project by Ctrl+Shift+V (the last copy is this page\'s own) ---');
		{
			const N = await openSide('net3'), P = N.page;
			const rec = await realCopy(N);
			const rows = (rec['text/plain'] || '').split('\n').filter((l) => l.length).length;
			await clearDialogs(N);
			await N.newProject('us');
			for (let k = 0; k < 2; k++) {
				await P.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click()); await N.settle(900);
				if (await P.locator('#lpn_pane_junctions .lpn-pane-paste-target').count()) { break; }
				await N.toolbarClick(await N.lang('lpn_pane_toggle')); await N.settle(700);
			}
			await P.locator('#lpn_pane_junctions .lpn-pane-paste-target').first().click();
			await P.keyboard.press('Control+Shift+V');
			await N.settle(1500);
			const note = await N.notice(), got = await junctionsAt(P, rows);
			ok('one tab: all of Net3\'s rows land, by column, with no width sentence', got.length === rows && !/differ from this table|were read as the first columns/.test(note), got.length + ' of ' + rows + '; ' + note);
			ok('one tab: ...and the patterns this project lacks are named', /Patterns not in this project: 3, 4, 2, 5\. Those cells were left unchanged\./.test(note), note);
			await N.close();
		}
		// (f) Tom's four sequences (2026-12-20), in one browser with two tabs and the real clipboard, every key and click real.
		console.log('\n--- (f) Tom\'s four sequences: Net1 in one tab, Net3 in another, the real clipboard ---');
		{
			const T = await Session.open(browser, NAME + '-tabs', { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 }, permissions: ['clipboard-read', 'clipboard-write'] });
			const prep = async (a) => {
				const Q = a.page;
				Q.on('pageerror', (e) => errors.push(String(e && e.message)));
				await Q.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
				await a.goto('Looped-Network.php?ec_nolog=1');
				await a.answerTrainingPanel().catch(() => {});
				await Q.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
				await a.settle(1500);
			};
			// The gallery wall shows on a fresh profile; a second tab reopens the last project, so the wall comes from the Examples menu there.
			const openEx = async (a, key) => {
				const wall = await a.page.$eval('#lpn_empty_hint', (e) => e.style.display !== 'none').catch(() => false);
				if (!wall) { await a.menuClick(await a.lang('lpn_examples_menu')); await a.settle(800); }
				await a.openExampleCard(await a.lang(TITLES[key])); await a.settle(1500);
				for (let k = 0; k < 3; k++) { const d = await a.dialog(); if (!d) { break; } const b = (d.buttons || [])[0]; if (b) { await a.dialogClick(b); } await a.settle(600); }
				// The Tables pane is browser furniture: it may already be open in a second tab.
				for (let k = 0; k < 2; k++) {
					await a.page.evaluate(() => document.getElementById('lpn_pane_tab_junctions').click()); await a.settle(900);
					if (await a.page.evaluate(() => document.querySelectorAll('#lpn_pane_junctions table tbody tr').length)) { break; }
					await a.toolbarClick(await a.lang('lpn_pane_toggle')); await a.settle(700);
				}
			};
			const td = (Q, r, key) => Q.evaluateHandle(([r, key]) => {
				const trs = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr'));
				return Array.from(trs[r < 0 ? trs.length + r : r].querySelectorAll('td')).filter((x) => x._lpnPaneKey === key)[0];
			}, [r, key]);
			const ids = (Q) => Q.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr')).map((tr) => { const i = tr.querySelector('td input'); return i ? i.value : ''; }));
			const fresh = async (a) => { await a.page.evaluate(() => { const e = document.getElementById('lpn_map_notice'); if (e) { e.textContent = ''; e.style.display = 'none'; } }); };
			const A = T; await prep(A); await openEx(A, 'net1');
			// 4: ZZ9 typed in a text box and copied; a Demand pattern cell clicked; Ctrl+V.
			await A.page.evaluate(() => { const i = document.createElement('input'); i.id = '__t'; i.style.cssText = 'position:fixed;top:0;left:0;z-index:99999'; document.body.appendChild(i); });
			await A.page.click('#__t'); await A.page.keyboard.type('ZZ9'); await A.page.keyboard.press('Control+a'); await A.page.keyboard.press('Control+c');
			await A.page.evaluate(() => document.getElementById('__t').remove());
			const patTd = (await td(A.page, 2, 'demandPattern')).asElement();
			const patBefore = await patTd.evaluate((t) => t.querySelector('select').value);
			await A.page.evaluate(() => { window.__md = []; window.addEventListener('mousedown', (e) => window.__md.push(e.defaultPrevented)); });
			await patTd.click(); await A.settle(200);
			ok('(f) 4: a first click on a Demand pattern cell selects it and leaves its list shut (the keyboard is the table\'s)', await A.page.evaluate(() => document.activeElement && document.activeElement.tagName === 'SELECT'));
			await fresh(A);
			await A.page.keyboard.press('Control+v'); await A.settle(800);
			const n4 = await A.notice();
			ok('(f) 4: Ctrl+V of ZZ9 there names the pattern the project lacks, and the cell is unchanged',
				n4.indexOf((await A.lang('lpn_pane_paste_refs_unknown')).replace('{ids}', 'ZZ9')) >= 0 && (await patTd.evaluate((t) => t.querySelector('select').value)) === patBefore, n4);
			// Focus lost, as after a redraw: a click on the cell that is still the selected one opens its list (decided by the selection, not the focus).
			await A.page.keyboard.press('Escape');
			await A.page.evaluate(() => { document.activeElement && document.activeElement.blur && document.activeElement.blur(); });
			await (await td(A.page, 2, 'demandPattern')).asElement().click(); await A.settle(200);
			const md = await A.page.evaluate(() => window.__md);
			ok('(f) 4: the first press was kept from opening the list; a press on the cell already selected (focus lost meanwhile) opens it', md.length >= 2 && md[0] === true && md[md.length - 1] === false, JSON.stringify(md));
			await A.page.keyboard.press('Escape');
			// Net1's whole Junctions table copied with a click, Ctrl+A, Ctrl+C.
			await (await td(A.page, 0, 'id')).asElement().click();
			await A.page.keyboard.press('Control+a'); await A.page.keyboard.press('Control+c'); await A.settle(300);
			const net1Text = await A.page.evaluate(() => navigator.clipboard.readText());
			const net1Ids = net1Text.split(/\r?\n/).filter((l) => l).map((l) => l.split('\t')[0]);
			// Net3 in a second tab of the same browser.
			const B = new Session(T.context, await T.context.newPage(), NAME + '-tabB'), Q = B.page;
			await prep(B); await openEx(B, 'net3');
			const n3 = (await ids(Q)).length;
			// 1: right-click an ID cell, Paste as new rows at end of table, Ctrl+V.
			await (await td(Q, 3, 'id')).asElement().click({ button: 'right' }); await B.settle(300);
			await Q.locator('.lpn-pane-ctxmenu button', { hasText: await B.lang('lpn_pane_paste_append') }).first().click(); await B.settle(300);
			await Q.keyboard.press('Control+v'); await B.settle(1200);
			const n1note = await B.notice();
			ok('(f) 1: Paste as new rows, Ctrl+V: refused by name, nothing added', n1note.indexOf((await B.lang('lpn_pane_paste_id_taken')).replace('{row}', '1').replace('{id}', '10')) >= 0 && (await ids(Q)).length === n3, n1note);
			// 3: Ctrl+Shift+V on an ID cell (Chromium strips the column map from a plain-text paste: by position, so the report says the widths).
			await (await td(Q, 3, 'id')).asElement().click(); await B.settle(200);
			await fresh(B);
			await Q.keyboard.press('Control+Shift+V'); await B.settle(1200);
			const n3note = await B.notice();
			const lead3 = (await B.lang('lpn_pane_paste_width_differs')).replace('{n}', '19').replace('{m}', '16') + ' ' + await B.lang('lpn_pane_paste_by_column_tip') + ' Nothing was pasted. Row 1: the ID 10 is already in use. Row 2: 150 is not a valid Follow DEM.';
			ok('(f) 3: Ctrl+Shift+V leads with the widths and the suggestion, then says why nothing was pasted', !(await B.dialog()) && n3note.indexOf(lead3) === 0 && (await ids(Q)).length === n3, n3note);
			// 2: right-click the first ID cell, Paste: over the existing rows (renaming them asks first); the rows stay in place, selected and in view.
			const before2 = await ids(Q), top = before2.slice(0, net1Ids.length);
			const emit3 = await Q.evaluate((n) => Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr')).slice(0, n).map((tr) => { const t = Array.from(tr.querySelectorAll('td')).filter((x) => x._lpnPaneKey === 'emitter')[0]; const i = t && t.querySelector('input'); return i ? i.value : (t ? t.textContent : ''); }), net1Ids.length);
			await (await td(Q, 0, 'id')).asElement().click({ button: 'right' }); await B.settle(300);
			await Q.locator('.lpn-pane-ctxmenu button').filter({ hasText: new RegExp('^' + (await B.lang('points_data_paste')) + '$') }).first().click(); await B.settle(1500);
			const q2 = await B.dialog();
			// The right-click Paste reads this page's HTML map from the other tab: by column, so no width sentence.
			ok('(f) 2: the right-click Paste over rows with other IDs asks first, in Tom\'s words, and (by column) says nothing about widths', !!q2 && q2.text === (await B.lang('lpn_pane_paste_ids_differ')).replace('{n}', String(net1Ids.filter((id, i) => id !== top[i]).length)), q2 && q2.text);
			if (q2) { await B.dialogClick(await B.lang('points_data_paste')); await B.settle(1500); }
			const after2 = await ids(Q), n2note = await B.notice();
			ok('(f) 2: the pasted rows are where the paste landed, in the order pasted', after2.slice(0, net1Ids.length).join() === net1Ids.join() && after2.length === n3, after2.slice(0, 12).join() + '; ' + n2note);
			const sel2 = await Q.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr')).map((tr, i) => (tr.querySelector('td.lpn-pane-sel') ? i : -1)).filter((i) => i >= 0));
			ok('(f) 2: ...selected', sel2.length === net1Ids.length && sel2[0] === 0, JSON.stringify(sel2));
			const vis2 = await Q.evaluate(() => { const p = document.getElementById('lpn_pane_junctions'), tr = p.querySelector('table tbody tr'), a = p.getBoundingClientRect(), b = tr.getBoundingClientRect(); return b.bottom > a.top && b.top < a.bottom; });
			ok('(f) 2: ...in view, and the report says what was pasted, no width warning', vis2 && /^Pasted cells \(\d+\)/.test(n2note) && !/differ from this table/.test(n2note), n2note);
			// By column: each Net1 elevation is in Net3's Elevation column, and Net3's Emitter coefficient is untouched (by position it took Net1's Head).
			const colVals = (Q2, key) => Q2.evaluate((key) => Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr')).map((tr) => { const t = Array.from(tr.querySelectorAll('td')).filter((x) => x._lpnPaneKey === key)[0]; const i = t && (t.querySelector('input') || t.querySelector('select')); return i ? i.value : (t ? t.textContent : ''); }), key);
			const iElevA = (await keysOf(A.page)).indexOf('elev');
			const net1Elev = net1Text.split(/\r?\n/).filter((l) => l).map((l) => l.split('\t')[iElevA]);
			const elev3 = (await colVals(Q, 'elev')).slice(0, net1Ids.length);
			ok('(f) 2: ...by column: Net1\'s elevations are in the Elevation column', elev3.every((v, i) => Number(v) === Number(net1Elev[i])), elev3.join() + ' vs ' + net1Elev.join());
			ok('(f) 2: ...and the Emitter coefficient column is as it was', JSON.stringify((await colVals(Q, 'emitter')).slice(0, net1Ids.length)) === JSON.stringify(emit3), (await colVals(Q, 'emitter')).slice(0, 9).join());
			// Ctrl+Z puts Net3 back before the next paste.
			await (await td(Q, 0, 'id')).asElement().click(); await Q.keyboard.press('Control+z'); await B.settle(1200);
			ok('(f) 2: one Ctrl+Z puts Net3\'s rows back, in their places', (await ids(Q)).join() === before2.join(), (await ids(Q)).slice(0, 10).join());
			ok('(f) 2: ...and takes the paste\'s report down', (await B.notice()) === '', await B.notice());
			// Rows 2..last of Net1 (no ID in common with Net3) copied in tab A, pasted as new rows in tab B with a plain Ctrl+V: by key, and shown in the table.
			await A.page.bringToFront();
			await (await td(A.page, 1, 'id')).asElement().click();
			await (await cellHandle(A.page, 'last')).asElement().click({ modifiers: ['Shift'] });
			await A.page.keyboard.press('Control+c'); await A.settle(300);
			await B.page.bringToFront();
			await (await td(Q, 3, 'id')).asElement().click({ button: 'right' }); await B.settle(300);
			await Q.locator('.lpn-pane-ctxmenu button', { hasText: await B.lang('lpn_pane_paste_append') }).first().click(); await B.settle(300);
			await Q.keyboard.press('Control+v'); await B.settle(1500);
			const nKeyed = await B.notice(), afterK = await ids(Q), want = net1Ids.slice(1);
			ok('(f) across tabs, Paste as new rows then Ctrl+V lands by key: the rows are in Net3\'s table, with no width warning', afterK.length === n3 + want.length && want.every((id) => afterK.indexOf(id) >= 0) && !/differ from this table/.test(nKeyed), afterK.length + '; ' + nKeyed);
			const visK = await Q.evaluate((id) => { const p = document.getElementById('lpn_pane_junctions'), tr = Array.from(p.querySelectorAll('table tbody tr')).filter((t) => { const i = t.querySelector('td input'); return i && i.value === id; })[0]; if (!tr) { return false; } const a = p.getBoundingClientRect(), b = tr.getBoundingClientRect(); return b.bottom > a.top && b.top < a.bottom; }, want[0]);
			ok('(f) ...and the first new row is in view', visK);
			// 2 again, with Show scenarios on (Net1 has scenarios): the rows a paste writes are selected and in view, their keys read after the write.
			await A.page.bringToFront();
			await (await td(A.page, 0, 'id')).asElement().click({ button: 'right' }); await A.settle(300);
			await A.page.locator('.lpn-pane-ctxmenu button', { hasText: await A.lang('lpn_pane_scn_show') }).first().click(); await A.settle(800);
			const scnRows = await A.page.evaluate(() => document.querySelectorAll('#lpn_pane_junctions table tbody tr').length);
			ok('(f) 2s: Show scenarios is on in Net1 (more rows than junctions)', scnRows > net1Ids.length, String(scnRows));
			await (await td(A.page, 0, 'id')).asElement().click({ button: 'right' }); await A.settle(300);
			await A.page.locator('.lpn-pane-ctxmenu button').filter({ hasText: new RegExp('^' + (await A.lang('points_data_paste')) + '$') }).first().click(); await A.settle(1500);
			for (let k = 0; k < 2; k++) { const d = await A.dialog(); if (!d) { break; } await A.dialogClick(d.buttons[0]); await A.settle(1200); }
			const sNote = await A.notice();
			const sSel = await A.page.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr')).map((tr, i) => (tr.querySelector('td.lpn-pane-sel, td.lpn-pane-cur') ? i : -1)).filter((i) => i >= 0));
			ok('(f) 2s: with Show scenarios on, the pasted rows are selected from the row pasted on', sSel.length === net1Ids.length - 1 && sSel[0] === 0, JSON.stringify(sSel) + '; ' + sNote);
			const sVis = await A.page.evaluate(() => { const p = document.getElementById('lpn_pane_junctions'), tr = p.querySelector('table tbody tr'), a = p.getBoundingClientRect(), b = tr.getBoundingClientRect(); return b.bottom > a.top && b.top < a.bottom; });
			ok('(f) 2s: ...and in view', sVis && /^Pasted cells/.test(sNote), sNote);
			await B.page.close();
			await T.close();
		}
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(failures ? 'FAILED: ' + failures + ' of ' + checks : 'all ' + checks + ' checks passed');
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
