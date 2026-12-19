// **FOLLOW DEM, IN A REAL BROWSER** (Task 867; Tom, 2026-12-19, after his pass: "Doesn't appear on existing
// projects. This is bad."). terrain-harness.js section 6b5 holds the same rules against a DOM stub; the
// defects Tom found were ones a stub does not draw (a row that was not there, a column in the wrong place, a
// refresh that never ran on opening), so this drives the real page:
//   1. Net3 (a grid project): Settings > Elements > Values shows the Elevation source row, visible, with all
//      three values and the two Mapbox ones disabled, and its tip leads with the "unavailable" sentence.
//   2. Net3: Find and replace offers Follow DEM in Find and in Replace for junctions; Replace to Yes writes
//      nothing and says why.
//   3. A new latitude/longitude project, DEM stubbed: the row's values are enabled; two junctions inserted;
//      the Junctions table's column right after Elevation is Follow DEM; Replace Yes on all junctions sets
//      the ticks and writes the ground, and one Undo takes both back.
//   4. Reopening: a saved project whose follower's elevation differs from the DEM is opened through File >
//      Open; the elevation is updated and the notice counts it. Opening what that left changes nothing and
//      says nothing.
//   5. The Properties tick's tip is lpn_field_dem_follow_tip.
// The Mapbox DEM is stubbed in the page (EngCalcs.lpnTerrainFetchPixels answers encoded pixels, consent
// reads as given); nothing reaches api.mapbox.com. Expected words come from EngCalcs.pageConfig.
//
//   node dev/lpn-spike/follow-dem-browser-harness.js   (takes the browser lock itself)
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const path = require('path');
const fs = require('fs');
const U = require('./scenario-ui-helper.js');
const NAME = 'follow-dem-browser-harness';
U.takeBrowserLock(NAME, 'EC_FOLLOW_DEM_BROWSER_LOCKED');
const REPO = U.REPO;

let checks = 0, failures = 0;
function ok(label, cond, detail) {
	checks++;
	if (!cond) { failures++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + label + (detail === undefined ? '' : '   ' + detail));
}
const near = (x, y, tol) => typeof x === 'number' && typeof y === 'number' && Math.abs(x - y) <= tol;

// The DEM the stub serves: one height everywhere, encoded as Mapbox Terrain-RGB encodes it.
const DEM_M = 123.4;
const DEM_FT = DEM_M / 0.3048;

async function openPage(browser, Session, name, doc) {
	const a = await Session.open(browser, name, { serviceWorkers: 'block', viewport: { width: 1600, height: 1000 } });
	const P = a.page;
	a.pageErrors = [];
	P.on('pageerror', (e) => a.pageErrors.push(String(e && e.message)));
	await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
	await a.goto('Looped-Network.php?ec_nolog=1');
	if (doc) {
		await P.evaluate((t) => { localStorage.clear(); localStorage.setItem('lpn_project_hover', t); }, doc);
		await a.reload();
	}
	await a.answerTrainingPanel().catch(() => {});
	await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
	await a.settle(2500);
	return a;
}
// Consent given, and every requested pixel answers DEM_M.
const stubDem = (P, m0) => P.evaluate((m) => {
	const v = Math.round((m + 10000) / 0.1), r = Math.floor(v / 65536), g = Math.floor((v % 65536) / 256), b = v % 256;
	window.__demCalls = 0;
	EngCalcs.lpnTerrainConsented = () => true;
	EngCalcs.lpnTerrainFetchPixels = (tile) => { window.__demCalls++; return Promise.resolve(tile.points.map((p) => ({ id: p.id, r, g, b }))); };
}, m0 === undefined ? DEM_M : m0);
const storedDoc = (P) => P.evaluate(() => {
	const i = (JSON.parse(localStorage.getItem('lpn_index') || '{}').openId) || 'hover';
	return JSON.parse(localStorage.getItem('lpn_project_' + i) || localStorage.getItem('lpn_project_hover') || 'null');
});

// Settings > Elements > Values: the Elevation source row's select, its label, and its tip as the tip system holds it.
const sourceRow = (P) => P.evaluate(() => {
	const sel = Array.from(document.querySelectorAll('#lpn_set_default_fields select')).find((s) => Array.from(s.options).some((o) => o.value === 'follow'));
	if (!sel) { return null; }
	const row = sel.closest('label'), help = row.querySelector('.ec-help');
	const r = row.getBoundingClientRect(), s = sel.getBoundingClientRect();
	const box = Array.from(document.querySelectorAll('#lpn_set_default_fields input')).find((i) => { const l = i.closest('label'); return l && l !== row && (l.firstElementChild.textContent || '').trim().indexOf(EngCalcs.pageConfig.lpn_field_elev) === 0 && i.type !== 'checkbox'; });
	return {
		selected: sel.value, elevBox: box ? { disabled: box.disabled, value: box.value } : null,
		options: Array.from(sel.options).map((o) => o.value + (o.disabled ? ':off' : ':on')).join(),
		label: (row.firstElementChild.textContent || '').replace('?', '').trim(),
		tip: help ? (help.getAttribute('data-bs-original-title') || help.title || '') : '',
		rowW: r.width, rowH: r.height, selW: s.width
	};
});
const openSettings = async (a) => {
	if (await a.page.evaluate(() => { const e = document.getElementById('lpn_set_default_fields'); return !!e && e.getBoundingClientRect().width > 0; })) { return; }
	await a.toolbarClick(await a.lang('lpn_tool_settings').catch(() => 'Settings'));
	await a.settle(800);
};
const findForm = (P) => P.evaluate(() => document.getElementById('lpn_find_form').innerText);
const optionValues = (P, n) => P.evaluate((k) => Array.from((document.querySelectorAll('#lpn_find_form select')[k] || { options: [] }).options).map((o) => o.value), n);
async function openFind(a, scope) {
	await a.menuClick(await a.lang('lpn_find_menu'), 'edit');
	await a.page.waitForSelector('#lpn_find_form', { state: 'visible' });
	await a.page.selectOption('#lpn_find_form select >> nth=0', scope);
	await a.settle(300);
}
async function replaceFollowYes(a) {
	const P = a.page;
	await P.selectOption('#lpn_find_form select >> nth=3', 'demFollow');
	await a.settle(300);
	await P.selectOption('#lpn_find_form select >> nth=4', 'yes');
	await a.settle(200);
	const btn = await a.lang('lpn_replace_btn');
	await P.evaluate((t) => { const b = Array.from(document.querySelectorAll('#lpn_find_form button')).find((x) => x.textContent.trim() === t); if (b) { b.click(); } }, btn);
	await a.settle(500);
}
async function applyReplace(a) {
	const t = await a.lang('lpn_replace_apply');
	await a.page.evaluate((x) => { const b = Array.from(document.querySelectorAll('#lpn_find_form button')).find((e) => e.textContent.trim() === x); if (b) { b.click(); } }, t);
	await a.settle(1500);
}
async function dialogsAway(a) {
	const readOnly = await a.lang('lpn_lock_open_readonly'), asCopy = await a.lang('lpn_copy_copy');
	for (let k = 0; k < 4; k++) {
		const d = await a.dialog();
		if (!d) { break; }
		if ((d.buttons || []).indexOf(asCopy) >= 0) { await a.dialogClick(asCopy); } else if ((d.buttons || []).indexOf(readOnly) >= 0) { await a.dialogClick(readOnly); } else { await a.answerTrainingPanel().catch(() => {}); }
		await a.settle(1200);
	}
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
		// ---------------- Net3: a grid project ----------------
		console.log('\n--- Net3 (a grid project): the row is there, the DEM is not ---');
		{
			// Net3 as a project that was saved while its Elevation source was Follow DEM, then opened where the DEM cannot be used.
			const net3 = JSON.parse(fs.readFileSync(path.join(REPO, 'dev', 'water-network-examples', 'Net3.lwn'), 'utf8'));
			net3.settings.defaults.nodeElevSource = 'follow'; net3.settings.defaults.nodeElev = 12;
			const a = await openPage(browser, Session, NAME + '-net3', JSON.stringify(net3));
			const P = a.page;
			const pc = await P.evaluate(() => EngCalcs.pageConfig);
			await openSettings(a);
			const row = await sourceRow(P);
			ok('1 the Elevation source row is on Settings > Elements > Values', !!row);
			ok('1 ...it is visible (non-zero width and height)', !!row && row.rowW > 0 && row.rowH > 0 && row.selW > 0, row && JSON.stringify([row.rowW, row.rowH, row.selW]));
			ok('1 ...it is labelled by lpn_settings_elev_source', !!row && row.label === pc.lpn_settings_elev_source, row && row.label);
			ok('1 ...all three values, the two Mapbox ones disabled', !!row && row.options === 'value:on,dem:off,follow:off', row && row.options);
			ok('1 ...and its tip contains lpn_settings_elev_source_unavailable', !!row && !!pc.lpn_settings_elev_source_unavailable && row.tip.indexOf(pc.lpn_settings_elev_source_unavailable) >= 0, row && row.tip.slice(0, 100));
			ok('1b a stored Follow DEM shows Typed value as selected where the DEM cannot be used', !!row && row.selected === 'value', row && row.selected);
			ok('1b ...and the default Elevation box stays enabled and holds its number', !!row && !!row.elevBox && !row.elevBox.disabled && +row.elevBox.value === 12, row && JSON.stringify(row.elevBox));
			await P.keyboard.press('Escape');

			// The Tables' Follow DEM column is there on a grid project too, its cells disabled with the unavailable sentence as the tip.
			await a.toolbarClick(await a.lang('lpn_pane_toggle'));
			await a.settle(700);
			await P.evaluate(() => { const t = document.getElementById('lpn_pane_tab_junctions'); if (t) { t.click(); } });
			await a.settle(900);
			const col = await P.evaluate(() => {
				const heads = Array.from(document.querySelectorAll('#lpn_pane_junctions th')).filter((t) => t.getBoundingClientRect().width > 0).map((t) => t.textContent.replace(/\u00AD/g, '').replace(/\s+/g, ' ').trim());
				const boxes = Array.from(document.querySelectorAll('#lpn_pane_junctions input[type=checkbox]')).filter((i) => (i.getAttribute('aria-label') || '').indexOf(EngCalcs.pageConfig.lpn_field_dem_follow) === 0);
				return { heads, n: boxes.length, off: boxes.filter((i) => i.disabled).length, tips: Array.from(new Set(boxes.map((i) => i.title || i.getAttribute('data-bs-original-title') || ''))) };
			});
			ok('3 Net3: the Junctions table has a Follow DEM column', col.heads.some((h) => h.indexOf(pc.lpn_field_dem_follow.replace(/\u00AD/g, '')) === 0), JSON.stringify(col.heads));
			ok('3 ...its cells are all disabled', col.n > 0 && col.off === col.n, col.off + ' of ' + col.n);
			ok('3 ...with lpn_follow_unavailable as the tip', col.tips.length === 1 && col.tips[0] === pc.lpn_follow_unavailable, JSON.stringify(col.tips));

			await openFind(a, 'junction');
			ok('2 Find offers Follow DEM for junctions', (await optionValues(P, 1)).indexOf('demFollow') >= 0);
			ok('2 Replace offers Follow DEM for junctions', (await optionValues(P, 3)).indexOf('demFollow') >= 0);
			const before = JSON.stringify((await storedDoc(P)).nodes);
			await replaceFollowYes(a);
			const form = await findForm(P);
			ok('2 Replace to Yes says lpn_follow_unavailable', form.indexOf(pc.lpn_follow_unavailable) >= 0, form.slice(-160).replace(/\n/g, ' | '));
			ok('2 ...and offers no "Change them" step', form.indexOf(pc.lpn_replace_apply) < 0);
			await a.settle(1500);
			ok('2 ...and writes nothing', JSON.stringify((await storedDoc(P)).nodes) === before && !(await storedDoc(P)).nodes.some((n) => n.demFollow));
			ok('Net3: no uncaught page errors', a.pageErrors.length === 0, a.pageErrors.slice(0, 2).join(' | '));
			await a.close();
		}

		// ---------------- a new latitude/longitude project ----------------
		console.log('\n--- A new latitude/longitude project, the DEM stubbed ---');
		const a = await openPage(browser, Session, NAME + '-geo', null);
		const P = a.page;
		const pc = await P.evaluate(() => EngCalcs.pageConfig);
		await a.dismissGallery();
		await a.newGeoProject();
		await stubDem(P);
		await a.settle(500);
		await openSettings(a);
		const row = await sourceRow(P);
		ok('3 the Elevation source values are all enabled', !!row && row.options === 'value:on,dem:on,follow:on', row && row.options);
		ok('3 ...and the tip does not lead with the unavailable sentence', !!row && row.tip.indexOf(pc.lpn_settings_elev_source_unavailable) < 0);
		await P.keyboard.press('Escape');

		const box = await P.evaluate(() => { const r = document.getElementById('lpn_canvas').getBoundingClientRect(); return { x: r.left, y: r.top }; });
		await P.keyboard.press('2');
		for (let i = 0; i < 2; i++) { await P.mouse.click(box.x + 400 + i * 150, box.y + 400); await a.settle(400); }
		await P.keyboard.press('Escape'); await P.keyboard.press('Escape');
		await a.settle(1500);
		const d1 = await storedDoc(P);
		const ids = (d1.nodes || []).filter((n) => n.type === 'junction').map((n) => n.id);
		ok('3 two junctions were inserted', ids.length === 2, ids.join());
		const elev0 = (d1.nodes || []).map((n) => n.elev);

		// The bottom pane, Junctions tab: header order.
		await a.toolbarClick(await a.lang('lpn_pane_toggle'));
		await a.settle(700);
		await P.evaluate(() => { const t = document.getElementById('lpn_pane_tab_junctions'); if (t) { t.click(); } });
		await a.settle(700);
		const heads = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions thead th, #lpn_pane_junctions th')).filter((t) => t.getBoundingClientRect().width > 0).map((t) => t.textContent.replace(/\u00AD/g, '').replace(/\s+/g, ' ').trim()));
		const iE = heads.findIndex((h) => h.indexOf(pc.lpn_field_elev.replace(/\u00AD/g, '')) === 0), iF = heads.findIndex((h) => h.indexOf(pc.lpn_field_dem_follow.replace(/\u00AD/g, '')) === 0);
		ok('3 the Junctions table has an Elevation column and a Follow DEM column', iE >= 0 && iF >= 0, JSON.stringify(heads));
		ok('3 ...Follow DEM is the column immediately after Elevation', iE >= 0 && iF === iE + 1, 'Elevation at ' + iE + ', Follow DEM at ' + iF);

		await openFind(a, 'junction');
		await replaceFollowYes(a);
		ok('3 Replace previews the two junctions', (await findForm(P)).indexOf(pc.lpn_replace_preview.replace('{n}', '2')) >= 0, (await findForm(P)).slice(-120).replace(/\n/g, ' | '));
		await applyReplace(a);
		const d2 = await storedDoc(P);
		const js = (d2.nodes || []).filter((n) => ids.indexOf(n.id) >= 0);
		ok('3 Follow DEM = Yes set the tick on both junctions', js.length === 2 && js.every((n) => !!n.demFollow), JSON.stringify(js.map((n) => n.demFollow)));
		ok('3 ...and their Elevation is the stubbed ground', js.every((n) => near(+n.elev, DEM_FT, 0.1)), JSON.stringify(js.map((n) => n.elev)) + ' want ' + DEM_FT.toFixed(2));
		// The Elevation cells in the table say the same.
		const cells = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions td')).filter((t) => t._lpnPaneKey === 'elev').map((t) => { const i = t.querySelector('input'); return i ? i.value : t.textContent.trim(); }));
		ok('3 ...and so do the Elevation cells of the table', cells.length === 2 && cells.every((c) => near(+String(c).replace(/[^0-9.+-]/g, ''), DEM_FT, 0.1)), JSON.stringify(cells));
		await P.evaluate(() => { const c = document.getElementById('lpn_find_close'); if (c) { c.click(); } });
		await P.keyboard.press('Escape');
		await P.keyboard.press('Control+z');
		await a.settle(1500);
		const d3 = await storedDoc(P);
		const js3 = (d3.nodes || []).filter((n) => ids.indexOf(n.id) >= 0);
		ok('3 one Undo takes the ticks back', js3.length === 2 && js3.every((n) => !n.demFollow), JSON.stringify(js3.map((n) => n.demFollow)));
		ok('3 ...and the elevations too', JSON.stringify(js3.map((n) => n.elev)) === JSON.stringify((d1.nodes || []).filter((n) => ids.indexOf(n.id) >= 0).map((n) => n.elev)), JSON.stringify(js3.map((n) => n.elev)) + ' was ' + JSON.stringify(elev0));

		// ---------------- 5. the Properties tick's tip (with the ticks on again) ----------------
		console.log('\n--- Properties ---');
		await P.keyboard.press('Control+y');
		await a.settle(1500);
		await U.openProperties({ a, P }, 'node', ids[0]);
		const tick = await P.evaluate(() => { const i = document.querySelector('#lpn_popup_fields input.lpn-dem-follow'); return i ? { title: i.title || i.getAttribute('data-bs-original-title') || '', checked: i.checked, disabled: i.disabled, w: i.getBoundingClientRect().width } : null; });
		ok('5 the Properties Follow DEM tick is drawn', !!tick && tick.w > 0, JSON.stringify(tick));
		ok('5 ...its tip is lpn_field_dem_follow_tip', !!tick && tick.title === pc.lpn_field_dem_follow_tip, tick && tick.title);
		await P.evaluate(() => { const b = document.getElementById('lpn_popup_close'); if (b && b.offsetParent) { b.click(); } });
		await P.keyboard.press('Escape');

		// ---------------- 4. reopening ----------------
		console.log('\n--- Reopening a project whose follower is out of date ---');
		const d4 = await storedDoc(P);
		const fol = (d4.nodes || []).filter((n) => n.demFollow);
		ok('4 the project to save holds two followers', fol.length === 2, String(fol.length));
		// Serialized through the page's own Save as, then one elevation moved in the file.
		await a.menuClick(await a.lang('lpn_file_saveas'));
		await a.settle(800);
		if (await a.dialog()) { await a.answerTrainingPanel().catch(() => {}); await a.settle(1500); }
		const files = (await a.listFiles()).filter((f) => /\.(lwn|epp|json)$/i.test(f));
		ok('4 Save as wrote one project file', files.length >= 1, files.join(', '));
		const doc = JSON.parse(await a.readFile(files[0]));
		const mine = (doc.nodes || []).filter((n) => ids.indexOf(n.id) >= 0);
		ok('4 the saved file carries both ticks', mine.length === 2 && mine.every((n) => !!n.demFollow));
		const stale = mine[0], fresh = mine[1];
		stale.elev = 1;
		// A file with no document id is not asked about ("original or copy?"), which would put its own notice over ours.
		doc.project = Object.assign({}, doc.project, { name: 'FollowDemReopened' });
		delete doc.project.docId;
		const open = async (fname, text) => {
			await a.writeFile(fname, text);
			await a.queuePick(fname);
			await a.menuClick(await a.lang('lpn_file_open'));
			await a.settle(2500);
			await dialogsAway(a);
			await a.settle(1500);
		};
		await open('FollowOne.lwn', JSON.stringify(doc));
		const notice1 = await a.notice();
		const want1 = pc.lpn_follow_opened.replace('{n}', '1');
		const d5 = await storedDoc(P);
		const n5 = (d5.nodes || []).filter((n) => n.id === stale.id)[0], f5 = (d5.nodes || []).filter((n) => n.id === fresh.id)[0];
		ok('4 the opened project is the file (named for it)', !!d5 && !!d5.project && d5.project.name === 'FollowDemReopened', d5 && d5.project && d5.project.name);
		ok('4 the out-of-date follower was updated to the ground', !!n5 && near(+n5.elev, DEM_FT, 0.1), n5 && String(n5.elev));
		ok('4 ...the follower already at the ground kept its value', !!f5 && near(+f5.elev, +fresh.elev, 0.001));
		ok('4 the notice carries the count', notice1.indexOf(want1) >= 0, JSON.stringify(notice1) + ' want ' + JSON.stringify(want1));
		ok('6 ...and the opening sentence of the same opening stays with it', notice1.indexOf('FollowOne.lwn') >= 0 && notice1.indexOf(want1) > notice1.indexOf('FollowOne.lwn'), JSON.stringify(notice1));
		// Save what that left and open it: nothing differs.
		await a.menuClick(await a.lang('lpn_file_saveas'));
		await a.settle(800);
		if (await a.dialog()) { await a.answerTrainingPanel().catch(() => {}); await a.settle(1500); }
		const files2 = (await a.listFiles()).filter((f) => /\.(lwn|epp|json)$/i.test(f) && f !== 'FollowOne.lwn');
		const doc2 = JSON.parse(await a.readFile(files2[files2.length - 1] || files[0]));
		doc2.project = Object.assign({}, doc2.project, { name: 'FollowDemAgain' });
		delete doc2.project.docId;
		await open('FollowTwo.lwn', JSON.stringify(doc2));
		const notice2 = await a.notice();
		const d6 = await storedDoc(P);
		ok('4 reopened again: the project opened', !!d6 && d6.project && d6.project.name === 'FollowDemAgain', d6 && d6.project && d6.project.name);
		ok('4 ...nothing changed, and no Follow DEM notice', notice2.indexOf(pc.lpn_follow_opened.split('{n}')[0]) < 0, JSON.stringify(notice2));
		const n6 = (d6.nodes || []).filter((n) => ids.indexOf(n.id) >= 0);
		ok('4 ...the elevations are as the file had them', n6.length === 2 && n6.every((n) => near(+n.elev, DEM_FT, 0.1)), JSON.stringify(n6.map((n) => n.elev)));
		// Opened as a copy (a new file carrying the id of the project open here, so the page asks "Original or copy?" and the harness answers
		// A copy): the copy's sentence comes after an await and must not wipe the count.
		const doc3 = JSON.parse(JSON.stringify(doc2));
		const openId = d6 && d6.project && d6.project.docId;
		ok('4c the open project has a document id to repeat', !!openId, String(openId));
		doc3.project = Object.assign({}, doc3.project, { name: 'FollowDemCopy', docId: openId });
		(doc3.nodes || []).filter((n) => n.id === stale.id).forEach((n) => { n.elev = 2; });
		await open('FollowThree.lwn', JSON.stringify(doc3));
		await a.settle(1500);
		const notice3 = await a.notice();
		const want3 = pc.lpn_follow_opened.replace('{n}', '1');
		const copyHeads = [pc.lpn_copy_opened, pc.lpn_copy_opened_unsaved].map((t) => String(t || '').split('{file}')[0]);
		const d7 = await storedDoc(P);
		const n7 = (d7.nodes || []).filter((n) => n.id === stale.id)[0];
		ok('4c opened as a copy: the follower was updated', !!n7 && near(+n7.elev, DEM_FT, 0.1), n7 && String(n7.elev));
		ok('4c ...the notice keeps the Follow DEM count', notice3.indexOf(want3) >= 0, JSON.stringify(notice3));
		ok('4c ...and the copy sentence', copyHeads.some((h) => h && notice3.indexOf(h) >= 0), JSON.stringify(notice3));
		ok('4c ...naming the file once', notice3.split('FollowThree.lwn').length === 2, JSON.stringify(notice3));
		// File > Revert loads the file again, and its followers are read again with it; the revert sentence and the count both stay.
		await stubDem(P, DEM_M + 5);   // the file (saved with the copy) holds the old ground, so Revert has something to update
		await a.makeEdit();   // Revert is offered on a tab with changes the file does not have
		await a.menuClick(await a.lang('lpn_file_revert'));
		await a.settle(500);
		await a.dialogClick(await a.lang('lpn_dialog_ok'));
		await a.settle(2500);
		const notice4 = await a.notice(), n8 = ((await storedDoc(P)).nodes || []).filter((n) => n.id === stale.id)[0];
		ok('4d Revert: the followers are read again', !!n8 && near(+n8.elev, (DEM_M + 5) / 0.3048, 0.1), n8 && String(n8.elev));
		ok('4d ...and the notice keeps both the revert sentence and the count', notice4.indexOf(pc.lpn_status_reverted.split('{file}')[0]) >= 0 && notice4.indexOf(pc.lpn_follow_opened.replace('{n}', '2')) >= 0, JSON.stringify(notice4));
		// Closing the tab lands on another project, whose followers are read as it arrives (the ground now reads differently).
		await stubDem(P, DEM_M + 10);
		await P.evaluate(() => { const t = document.querySelector('#lpn_tabs .lpn-tab-current .lpn-tab-x'); if (t) { t.click(); } });
		await a.settle(800);
		if (await a.dialog()) { await a.dialogClick(await a.lang('lpn_close_discard')); }
		await a.settle(2500);
		const notice5 = await a.notice(), d9 = await storedDoc(P);
		const n9 = ((d9 && d9.nodes) || []).filter((n) => n.demFollow);
		ok('4e Closing a tab: the project landed on has its followers read', n9.length >= 1 && n9.every((n) => near(+n.elev, (DEM_M + 10) / 0.3048, 0.1)), JSON.stringify(n9.map((n) => n.elev)));
		ok('4e ...and the notice keeps both the closing sentence and the count', notice5.indexOf(pc.lpn_status_closed_opened.split('{closed}')[0] + '') >= 0 && notice5.indexOf(pc.lpn_follow_opened.replace('{n}', String(n9.length))) >= 0, JSON.stringify(notice5));
		ok('geo: no uncaught page errors', a.pageErrors.length === 0, a.pageErrors.slice(0, 2).join(' | '));
		await a.close();
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log('\n' + NAME + ': ' + (checks - failures) + '/' + checks + ' checks passed');
	if (failures) { process.exitCode = 1; }
}
main().catch((e) => { console.error(e); process.exitCode = 1; }).finally(() => { process.exit(process.exitCode || 0); });
