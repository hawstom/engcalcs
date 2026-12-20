// PASTE AS NEW ROWS BETWEEN TWO GALLERY EXAMPLES, IN A REAL CHROME (Task 867, Tom 2026-12-19: "I can't get paste
// as new rows from Net1 to Net3 to work"). Copies every Junctions row of one example the way the Tables' own copy
// does (a real copy event, so the page writes text/plain AND the private column map), then opens the other example in a
// SECOND browser context (a different page: no memory shared with the first, as another tab or a reload) and pastes with
// Ctrl+Shift+V, a paste event carrying both types exactly as the copy wrote them (the browser's own clipboard is not
// used: headless Chromium gives a page no clipboard permission to rely on). Net1 and Net3 differ in columns (Follow DEM
// on one, quality columns on the other), and a whole-row copy lands by column key, not position (paneRemapByKeys()):
//   - Net1 and Net3 share junction 10, so the whole paste is refused by name until the ID is changed;
//   - with new IDs every row arrives with its elevation, both ways;
//   - a pattern ID the target lacks (Net3's 2, 3, 4, 5 in Net1) is not written and is counted in "Cells not changed";
//   - the same text with no column map (another program's copy) is read by position and refuses, writing nothing;
//   - a copy writes text/plain and the private application/x-engcalcs-cols and never text/html (a spreadsheet prefers html).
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
	const errors = [];
	// A fresh page with one gallery example open and its Junctions table showing.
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
	// A real copy event over the whole body of the table; both flavours as the page wrote them.
	const copyAll = (P) => P.evaluate(() => {
		const trs = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr'));
		const cells = (tr) => Array.from(tr.querySelectorAll('td')).filter((x) => x._lpnPaneKey);
		const first = cells(trs[0])[0], last = cells(trs[trs.length - 1]).slice(-1)[0];
		first.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, detail: 1 }));
		first.dispatchEvent(new MouseEvent('mouseup', { bubbles: true, detail: 1 }));
		last.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, detail: 1, shiftKey: true }));
		last.dispatchEvent(new MouseEvent('mouseup', { bubbles: true, detail: 1, shiftKey: true }));
		const dt = new DataTransfer();
		last.closest('table').dispatchEvent(new ClipboardEvent('copy', { clipboardData: dt, bubbles: true, cancelable: true }));
		return { text: dt.getData('text/plain'), cols: dt.getData('application/x-engcalcs-cols'), types: Array.from(dt.types) };
	});
	// Ctrl+Shift+V on a cell, then the paste event carrying what the clipboard holds.
	const pasteNew = (P, clip) => P.evaluate((c) => {
		const td = Array.from(document.querySelectorAll('#lpn_pane_junctions table tbody tr:first-child td')).find((x) => x._lpnPaneKey);
		td.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, detail: 1 }));
		td.dispatchEvent(new MouseEvent('mouseup', { bubbles: true, detail: 1 }));
		td.dispatchEvent(new KeyboardEvent('keydown', { key: 'V', ctrlKey: true, shiftKey: true, bubbles: true, cancelable: true }));
		const dt = new DataTransfer(); dt.setData('text/plain', c.text); if (c.cols) { dt.setData('application/x-engcalcs-cols', c.cols); }
		td.closest('table').dispatchEvent(new ClipboardEvent('paste', { clipboardData: dt, bubbles: true, cancelable: true }));
	}, clip);
	const junctions = (P) => P.evaluate(() => { const d = JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')); return (d.nodes || []).filter((n) => n.type === 'junction').map((n) => ({ id: n.id, elev: n.elev, demFollow: n.demFollow === true })); });
	const near = (x, y) => typeof x === 'number' && typeof y === 'number' && Math.abs(x - y) < 0.01;
	try {
		for (const [from, to] of [['net1', 'net3'], ['net3', 'net1']]) {
			const label = from + ' into ' + to;
			console.log('\n--- ' + label + ' ---');
			const A = await openSide(from);
			const keysFrom = await keysOf(A.page);
			const clip = await copyAll(A.page);
			// The keyboard's own copy (a real Ctrl+C, so the browser lets execCommand copy run): the types the page writes.
			const spied = await A.page.evaluate(() => { window.__set = []; const o = DataTransfer.prototype.setData; DataTransfer.prototype.setData = function (t, v) { window.__set.push(t); return o.call(this, t, v); }; return true; });
			await A.page.keyboard.press('Control+c');
			await A.settle(400);
			const typesKey = await A.page.evaluate(() => window.__set);
			ok(label + ': the keyboard copy writes the plain text and the private column map only, never text/html', spied && typesKey.indexOf('application/x-engcalcs-cols') >= 0 && typesKey.indexOf('text/html') < 0, JSON.stringify(typesKey));
			await A.close();
			const lines = clip.text.split('\n').filter((l) => l.length).map((l) => l.split('\t'));
			ok(label + ': the copy holds the source rows', lines.length > 1, lines.length + ' lines');
			ok(label + ': the copy writes the plain text and the private column map, and no text/html', clip.types.join() === 'text/plain,application/x-engcalcs-cols' && !/[<]/.test(clip.text), clip.types.join());
			ok(label + ': the column map names the keys, the group and the type', JSON.parse(clip.cols).keys[0] === 'id' && JSON.parse(clip.cols).group === 'node' && JSON.parse(clip.cols).type === 'junction', clip.cols.slice(0, 80));
			const iElev = keysFrom.indexOf('elev');
			const B = await openSide(to), P = B.page;
			const keysTo = await keysOf(P);
			ok(label + ': the two tables have different columns (the point of the test)', keysFrom.join() !== keysTo.join(), keysFrom.length + ' and ' + keysTo.length);
			const before = await junctions(P);
			// A second page: the page that copied is gone. The IDs collide (both examples have a junction 10).
			await pasteNew(P, clip);
			await B.settle(800);
			const refusal = await B.notice();
			ok(label + ': a colliding ID refuses the whole paste by name, writing nothing', /already in use/.test(refusal) && (await junctions(P)).length === before.length, refusal);
			// Text with no keys (another program's copy) is read by position: the columns differ, and nothing is half-written.
			const renamed = lines.map((c) => ['N' + c[0]].concat(c.slice(1)).join('\t')).join('\n');
			if (from === 'net1') {
				await pasteNew(P, { text: renamed, cols: '' });
				await B.settle(800);
				ok(label + ': without the column map it is read by position, and what it cannot read refuses the whole paste', (await junctions(P)).length === before.length, await B.notice());
			}
			await pasteNew(P, { text: renamed, cols: clip.cols });
			await B.settle(1000);
			const after = await junctions(P), note = await B.notice();
			ok(label + ': with new IDs every row arrives', after.length === before.length + lines.length, before.length + ' -> ' + after.length + '; ' + note);
			const byId = {}; after.forEach((j) => { byId[j.id] = j; });
			const bad = lines.filter((c) => !byId['N' + c[0]] || !near(byId['N' + c[0]].elev, +c[iElev])).map((c) => c[0]);
			ok(label + ': each new row has the elevation it was copied with', bad.length === 0, bad.slice(0, 5).join());
			ok(label + ': no new row follows the DEM (the source had no such tick)', lines.every((c) => !byId['N' + c[0]].demFollow));
			// A pattern the target lacks: not written, and counted, not dropped silently.
			const iPat = keysFrom.indexOf('demandPattern');
			const targetPats = await P.evaluate(() => (JSON.parse(localStorage.getItem('lpn_project_' + ((JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover')) || localStorage.getItem('lpn_project_hover')).patterns || []).map((x) => x.id));
			const lacking = lines.filter((c) => c[iPat] && targetPats.indexOf(c[iPat]) < 0);
			const skipped = /Cells not changed \((\d+)\)/.exec(note);
			ok(label + ': the pattern IDs the target lacks (' + lacking.length + ' rows) are counted among the cells not changed', !lacking.length || (!!skipped && +skipped[1] >= lacking.length), note);
			ok(label + ': no uncaught page errors', errors.length === 0, errors.slice(0, 2).join(' | '));
			await B.close();
		}
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(failures ? 'FAILED: ' + failures + ' of ' + checks : 'all ' + checks + ' checks passed');
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
