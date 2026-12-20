// PASTE AS NEW ROWS BETWEEN TWO GALLERY EXAMPLES, IN A REAL CHROME WITH REAL KEYPRESSES (Task 867, Tom 2026-12-19: "I can't get
// paste as new rows from Net1 to Net3 to work"). Page A (one browser context) opens one example, selects every Junctions row with
// real clicks and presses Ctrl+C. Page B (a second context, so no memory is shared) opens the other example and presses Ctrl+Shift+V,
// the key Tom is told to use. The system clipboard carries the plain text and the page's column map (a web custom format, read back
// with navigator.clipboard.read()); both contexts are granted clipboard-read and clipboard-write. Net1 and Net3 differ in columns
// (Follow DEM on one, quality columns on the other) and a whole-row copy lands by column key, not position (paneRemapByKeys()):
//   - Net1 and Net3 share junction 10, so the paste is refused by name until the ID is changed (renumbering is Tom's call);
//   - with new IDs every row arrives with its elevation, both ways, by Ctrl+Shift+V and by the armed route (menu "Paste as new rows
//     at end of table", then Ctrl+V);
//   - a pattern ID the target lacks (Net3's 2, 3, 4, 5 in Net1) is not written, and is named in the report;
//   - the same text with no column map on the clipboard (another program's copy) is read by position and refuses, writing nothing;
//   - the copy writes text/plain and the private map and never text/html (a spreadsheet prefers html).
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
	const WEB = 'web application/x-engcalcs-cols';
	const errors = [];
	// A fresh page (its own context, clipboard granted) with one gallery example open and its Junctions table showing.
	async function openSide(key) {
		const a = await Session.open(browser, NAME + '-' + key, { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 }, permissions: ['clipboard-read', 'clipboard-write'] });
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
	// Real clicks select the whole body of the table, a real Ctrl+C copies it.
	async function realCopy(A) {
		const P = A.page, first = (await cellHandle(P, 'first')).asElement(), last = (await cellHandle(P, 'last')).asElement();
		await first.click();
		await last.click({ modifiers: ['Shift'] });
		await P.keyboard.press('Control+c');
		await A.settle(500);
	}
	// What the system clipboard holds, as page B reads it: the plain text, the web custom map, and every type listed.
	const readClip = (P) => P.evaluate(async (WEB) => {
		const items = await navigator.clipboard.read();
		const it = items[0], types = Array.from(it.types);
		const text = await (await it.getType('text/plain')).text();
		const map = types.indexOf(WEB) >= 0 ? await (await it.getType(WEB)).text() : '';
		return { types, text, map };
	}, WEB);
	// Put text (and a map, where given) on the clipboard the way this page's own copy does.
	const putClip = (P, text, map) => P.evaluate(async ([text, map, WEB]) => {
		const item = { 'text/plain': new Blob([text], { type: 'text/plain' }) };
		if (map) { item[WEB] = new Blob([map], { type: WEB }); }
		await navigator.clipboard.write([new ClipboardItem(item)]);
	}, [text, map, WEB]);
	// A real Ctrl+Shift+V on the first row's first cell.
	async function realPasteNew(B) {
		const first = (await cellHandle(B.page, 'first')).asElement();
		await first.click();
		await B.page.keyboard.press('Control+Shift+V');
		await B.settle(1500);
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
			// The keyboard copy's own writes, seen on the DataTransfer type list as the page writes them (the fallback path) are not asserted: the async write is used.
			await realCopy(A);
			const B = await openSide(to), P = B.page;
			const clip = await readClip(P);
			const lines = clip.text.split('\n').filter((l) => l.length).map((l) => l.split('\t'));
			ok(label + ': a real Ctrl+C put the rows on the clipboard', lines.length > 1, lines.length + ' lines');
			ok(label + ': the clipboard holds the plain text and the private map, never text/html', clip.types.indexOf('text/plain') >= 0 && clip.types.indexOf(WEB) >= 0 && clip.types.indexOf('text/html') < 0 && !/[<]/.test(clip.text), clip.types.join());
			const m = JSON.parse(clip.map || '{}');
			ok(label + ': the map names the keys, the group and the type', (m.keys || [])[0] === 'id' && m.group === 'node' && m.type === 'junction', clip.map.slice(0, 80));
			const iElev = keysFrom.indexOf('elev');
			const keysTo = await keysOf(P);
			ok(label + ': the two tables have different columns (the point of the test)', keysFrom.join() !== keysTo.join(), keysFrom.length + ' and ' + keysTo.length);
			const before = await junctions(P);
			// Ctrl+Shift+V of the copy as it stands: junction 10 is in both examples.
			await realPasteNew(B);
			const refusal = await B.notice();
			ok(label + ': Ctrl+Shift+V of a colliding ID refuses the whole paste by name, writing nothing', /already in use/.test(refusal) && !/not a valid/.test(refusal) && (await junctions(P)).length === before.length, refusal);
			// New IDs, on the clipboard as this page's copy writes them (text and map).
			const renamed = (pre) => lines.map((c) => [pre + c[0]].concat(c.slice(1)).join('\t')).join('\n');
			// No map (another program's copy): by position.
			if (from === 'net1') {
				await putClip(P, renamed('Z'), '');
				await realPasteNew(B);
				ok(label + ': text with no column map is read by position, and what it cannot read refuses the whole paste', (await junctions(P)).length === before.length, await B.notice());
			}
			await putClip(P, renamed('N'), clip.map);
			await realPasteNew(B);
			const after = await junctionsAt(P, before.length + lines.length), note = await B.notice();
			ok(label + ': Ctrl+Shift+V with new IDs: every row arrives', after.length === before.length + lines.length, before.length + ' -> ' + after.length + '; ' + note);
			const byId = {}; after.forEach((j) => { byId[j.id] = j; });
			const bad = lines.filter((c) => !byId['N' + c[0]] || !near(byId['N' + c[0]].elev, +c[iElev])).map((c) => c[0]);
			ok(label + ': each new row has the elevation it was copied with', bad.length === 0, bad.slice(0, 5).join());
			ok(label + ': no new row follows the DEM (the source had no such tick)', lines.every((c) => !byId['N' + c[0]].demFollow));
			// Patterns the target lacks are named in the one report.
			const iPat = keysFrom.indexOf('demandPattern');
			const targetPats = await P.evaluate(() => (JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')).patterns || []).map((x) => x.id));
			const lacking = Array.from(new Set(lines.filter((c) => c[iPat] && targetPats.indexOf(c[iPat]) < 0).map((c) => c[iPat])));
			ok(label + ': the pattern IDs the target lacks (' + (lacking.join(', ') || 'none') + ') are named in the report', lacking.every((id) => new RegExp('Patterns not in this project:[^.]*\\b' + id + '\\b').test(note)) && (lacking.length > 0 || !/Patterns not in this project/.test(note)), note);
			// The armed route and plain Ctrl+V carry the map too.
			await putClip(P, renamed('M'), clip.map);
			await armedPaste(B);
			const after2 = await junctionsAt(P, after.length + lines.length);
			ok(label + ': the armed route (menu, then Ctrl+V) pastes by column too', after2.length === after.length + lines.length && lines.every((c) => { const r = after2.find((j) => j.id === 'M' + c[0]); return r && near(r.elev, +c[iElev]); }), after.length + ' -> ' + after2.length + '; ' + await B.notice());
			// The clipboard is read (and the browser asks permission) only where a map could matter: at the ID column, more than one column wide.
			await P.evaluate(() => { window.__reads = 0; const o = navigator.clipboard.read.bind(navigator.clipboard); navigator.clipboard.read = function () { window.__reads++; return o.apply(null, arguments); }; });
			const reads = () => P.evaluate(() => window.__reads);
			const descCell = async () => (await P.evaluateHandle(() => Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr:first-child td')).find((x) => x._lpnPaneKey === 'desc'))).asElement();
			await clearDialogs(B);
			await putClip(P, 'hello', '');
			await (await descCell()).click();
			await P.keyboard.press('Control+v'); await B.settle(600);
			ok(label + ': a one-column paste reads the clipboard zero times', (await reads()) === 0, String(await reads()));
			await putClip(P, '5\t6', '');
			await (await descCell()).click();
			await P.keyboard.press('Control+v'); await B.settle(600);
			ok(label + ': a two-column paste that does not start at the ID column reads it zero times', (await reads()) === 0, String(await reads()));
			await putClip(P, renamed('R'), clip.map);
			await realPasteNew(B);
			ok(label + ': a whole-row paste at the ID column reads it once', (await reads()) === 1, String(await reads()));
			ok(label + ': no uncaught page errors', errors.length === 0, errors.slice(0, 2).join(' | '));
			await B.close();
			await A.close();
		}
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(failures ? 'FAILED: ' + failures + ' of ' + checks : 'all ' + checks + ' checks passed');
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
