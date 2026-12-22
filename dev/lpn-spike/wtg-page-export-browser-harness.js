// THE .wtg.sqlite EXPORT IN A REAL BROWSER (ROADMAP Task 749).   node dev/lpn-spike/wtg-page-export-browser-harness.js
// (it takes /tmp/engcalcs-browser.lock itself; never wrap it in that lock).
//
// The Node half, wtg-page-export-harness.js, holds what the files contain. This holds what only a
// browser can break, with Net3 opened the way a visitor opens it:
//   1. an ordinary page load fetches nothing of sql.js; the export fetches js/vendor/sql-wasm.js and
//      its wasm from this site, once each, and nothing from anywhere else;
//   2. File > Export > Network offers the row, and the row opens the box BEFORE anything is written,
//      with the list of what the export does not write and an Export button (no file is chosen);
//   3. Export downloads ONE .zip, whose database passes SQLite's integrity check (Python's, a
//      different build), holds Net3's 220 elements, and whose .wtg opens with the byte order mark the
//      template has; the built-in template (js/data/wtg-template/) is fetched from this site then, not before;
//   4. the receipt names the zip and what was left out; the scenario is named when the project has
//      more than Base; nothing is stored on the device by it (Exporting is not saving).
//

// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const fs = require('fs');
const os = require('os');
const path = require('path');
const zlib = require('zlib');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_WTGEXP_LOCKED';

const TPL_WTG = path.join(REPO, 'js', 'data', 'wtg-template', 'wtg-template.wtg.gz');

if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* none */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '180', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.error) { console.error('wtg-page-export-browser-harness: flock re-exec failed: ' + r.error.message); process.exit(1); }
		if (r.status === 75) {
			console.error('wtg-page-export-browser-harness: NOT RUN -- another session held ' + LOCK_FILE + ' for 180 s.');
			process.exit(1);
		}
		process.exit(r.status === null ? 1 : r.status);
	}
	console.error('wtg-page-export-browser-harness: no `flock` binary found -- running WITHOUT the browser lock.');
}

const JOHNSON = 'Johnson City extension, gpm (US)';
// Part 6: the sheet in dev/wtg-export.md ("Test sheet for the page's scenario export"). Edits are [kind, id, field key, value].
const SCENARIOS = [
	{ name: 'Wet year', edits: [['link', 'EXT-B', 'lpn_field_diameter', '6'], ['node', 'EXT-2', 'lpn_field_base_demand', '150']] },
	{ name: 'Wider pipe and rougher', edits: [['link', 'EXT-E', 'lpn_field_diameter', '12'], ['link', 'EXT-E', 'lpn_field_roughness', '100']] },
	{ name: 'Higher ground', edits: [['node', 'EXT-3', 'lpn_field_elev', '1223.83']] }
];
const canon = (o) => JSON.stringify(o, (k, v) => (v && typeof v === 'object' && !Array.isArray(v) ? Object.keys(v).sort().reduce((r, x) => { r[x] = v[x]; return r; }, {}) : v));
const WANT_COUNT = [2, 2, 1];
const WANT_OVER = {
	'Wet year': { 'EXT-B pipe': { diameter_in: 6, C: 140 }, 'EXT-2 demand': { gpm: 150 } },
	'Wider pipe and rougher': { 'EXT-E pipe': { diameter_in: 12, C: 100 } },
	'Higher ground': { 'EXT-3 elev': { ft: 1223.83 } }
};

let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}

// The entries of a .zip: central directory, inflated by node's zlib.
function unzip(buf) {
	const out = {};
	let e = buf.length - 22;
	while (e >= 0 && buf.readUInt32LE(e) !== 0x06054b50) { e--; }
	if (e < 0) { return out; }
	for (let i = 0, p = buf.readUInt32LE(e + 16); i < buf.readUInt16LE(e + 10); i++) {
		const method = buf.readUInt16LE(p + 10), csize = buf.readUInt32LE(p + 20), nlen = buf.readUInt16LE(p + 28),
			loc = buf.readUInt32LE(p + 42), name = buf.toString('utf8', p + 46, p + 46 + nlen);
		const start = loc + 30 + buf.readUInt16LE(loc + 26) + buf.readUInt16LE(loc + 28), body = buf.subarray(start, start + csize);
		out[name] = method === 8 ? zlib.inflateRawSync(body) : Buffer.from(body);
		p += 46 + nlen + buf.readUInt16LE(p + 30) + buf.readUInt16LE(p + 32);
	}
	return out;
}

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	let chromium;
	try { chromium = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core')).chromium; }
	catch (err) { console.error('playwright-core is not installed (cd dev/browser-pass && npm install).'); process.exit(1); }
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) {
		console.error('wtg-page-export-browser-harness: no Chromium found (set CHROME_PATH). SKIPPING.');
		env.stopServer();
		process.exit(0);
	}
	const NET3 = fs.readFileSync(path.join(REPO, 'dev', 'lpn-spike', 'reference', 'Net3.inp'));
	const browser = await chromium.launch({ executablePath });
	try {
		const s = await Session.open(browser, 'wtgexp', { serviceWorkers: 'block', viewport: { width: 1400, height: 900 }, acceptDownloads: true });
		const seen = [];
		s.context.on('request', (r) => { if (/sql-wasm|sql\.js|sqljs|wtg-template/i.test(r.url())) { seen.push(r.url()); } });
		await s.page.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
		await s.goto('Looped-Network.php');
		await s.answerTrainingPanel().catch(() => {});
		await s.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
		await s.settle(1500);

		console.log('1. Net3 opened the way a visitor opens it');
		await s.page.setInputFiles('#lpn_inp_file', { name: 'Net3.inp', mimeType: 'text/plain', buffer: NET3 });
		await s.settle(2500);
		// The import report stands in front of the page until it is answered.
		const rep = await s.waitDialog(6000);
		ok('the import report names Net3.inp', !!rep && rep.text.indexOf('Net3.inp') >= 0, rep && rep.text.slice(0, 60));
		await s.dialogClick(await s.lang('lpn_dialog_ok'));
		await s.settle(500);
		ok('an ordinary page load, and an import, fetched nothing of sql.js', seen.length === 0, JSON.stringify(seen));
		const before = await s.page.evaluate(() => JSON.stringify(Object.keys(localStorage).sort().map((k) => [k, (localStorage.getItem(k) || '').length])));

		console.log('2. File > Export > Network > the row, and its box');
		const labels = await s.page.evaluate(() => ({
			file: EngCalcs.pageConfig.lpn_file_export_menu, row: EngCalcs.pageConfig.lpn_file_export_item_wtg, go: EngCalcs.pageConfig.lpn_export_table_go, lead: EngCalcs.pageConfig.lpn_wtg_export_lost_lead, cancel: EngCalcs.pageConfig.lpn_cancel
		}));
		await s.page.click('#lpn_menu_file');
		await s.page.waitForSelector('#lpn_menu_popup', { state: 'visible' });
		await s.page.evaluate((l) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list button.lpn-menu-row')).find((b) => b.textContent.trim().indexOf(l) === 0); if (r) { r.click(); } }, labels.file);
		await s.page.waitForSelector('#lpn_menu_list2 button.lpn-menu-row', { state: 'attached' });
		await s.page.evaluate(() => { const r = document.querySelector('#lpn_menu_list2 button.lpn-menu-row[aria-haspopup]'); if (r) { r.click(); } });
		await s.page.waitForSelector('#lpn_menu_list3 button.lpn-menu-row', { state: 'attached' });
		const rowTexts = await s.page.$$eval('#lpn_menu_list3 button.lpn-menu-row', (els) => els.map((e) => e.textContent.trim()));
		ok('the row is in the Network group, named for the file and no program', rowTexts.indexOf(labels.row) >= 0 && !/water(cad|gems)|bentley/i.test(labels.row), JSON.stringify(rowTexts));
		await s.page.evaluate((l) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list3 button.lpn-menu-row')).find((b) => b.textContent.trim().indexOf(l) === 0); if (r) { r.click(); } }, labels.row);
		const box = await s.waitDialog(4000);
		ok('a box opens before any file is made', !!box && seen.length === 0, box && box.text.slice(0, 60));
		ok('it leads with "does not yet write the following", asks for no file, and names no program', !!box && box.text.indexOf(labels.lead) >= 0 && !/choose|water(cad|gems)|bentley/i.test(box.text));
		const items = await s.page.$$eval('#lpn_dialog_body li', (els) => els.map((e) => e.textContent));
		const wantItems = await s.page.evaluate(() => ['quality', 'texts', 'positions'].map((c) => EngCalcs.pageConfig['lpn_wtg_export_lost_' + c]));
		ok('it lists what the export does not write, as list entries (water quality, map Text, map positions)', JSON.stringify(items) === JSON.stringify(wantItems), JSON.stringify(items));
		const dlgW = await s.page.evaluate(() => { const b = document.getElementById('lpn_dialog_body'), r = b.getBoundingClientRect(); return { w: r.width, h: r.height, sw: b.scrollWidth, cw: b.clientWidth }; });
		ok('the box is visible and its text does not overflow sideways', dlgW.w > 200 && dlgW.h > 100 && dlgW.sw <= dlgW.cw + 1, JSON.stringify(dlgW));
		ok('its buttons are Export and Cancel', JSON.stringify(box.buttons) === JSON.stringify([labels.go, labels.cancel]), JSON.stringify(box.buttons));

		console.log('3. Export downloads one .zip');
		const tplW = zlib.gunzipSync(fs.readFileSync(TPL_WTG));
		ok('nothing of the template was fetched before Export', seen.filter((u) => /wtg-template/.test(u)).length === 0, JSON.stringify(seen));
		const dlP = s.page.waitForEvent('download', { timeout: 120000 });
		await s.dialogClick(labels.go);
		const dl = await dlP;
		const name = dl.suggestedFilename();
		ok('one download, a .zip named for the project: ' + name, name === 'Net3.wtg.zip', name);
		const files = unzip(fs.readFileSync(await dl.path()));
		ok('it holds Net3.wtg and Net3.wtg.sqlite', JSON.stringify(Object.keys(files).sort()) === JSON.stringify(['Net3.wtg', 'Net3.wtg.sqlite']), JSON.stringify(Object.keys(files)));
		const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'wtg-page-export-browser-'));
		fs.writeFileSync(path.join(tmp, 'Net3.wtg.sqlite'), files['Net3.wtg.sqlite']);
		const pyOut = JSON.parse(execFileSync('python3', ['-I', '-c', "import sqlite3,sys,json\ndb=sqlite3.connect('file:'+sys.argv[1]+'?mode=ro',uri=True)\n"
			+ "print(json.dumps({'integrity':db.execute('pragma integrity_check').fetchone()[0],'fk':len(db.execute('pragma foreign_key_check').fetchall()),'tables':db.execute(\"select count(*) from sqlite_master where type='table'\").fetchone()[0],'live':db.execute('select count(*) from HMIDomainElement where IsDeleted=0').fetchone()[0],'name':db.execute('select Name from HMIDomainDataSet').fetchone()[0]}))", path.join(tmp, 'Net3.wtg.sqlite')], { encoding: 'utf8' }));
		ok('the database passes SQLite\'s integrity check, with 406 tables, 220 live elements, named Net3', pyOut.integrity === 'ok' && pyOut.fk === 0 && pyOut.tables === 406 && pyOut.live === 220 && pyOut.name === 'Net3', JSON.stringify(pyOut));
		const wtgText = files['Net3.wtg'];
		ok('the .wtg keeps the byte order mark the template has, and a new identity',
			wtgText[0] === 0xEF && wtgText[1] === 0xBB && wtgText[2] === 0xBF && tplW[0] === 0xEF && wtgText.toString('utf8') !== tplW.toString('utf8'));

		console.log('4. The receipt, the requests, the device');
		const rc = await s.waitDialog(8000);
		const rcLeft = await s.page.evaluate(() => EngCalcs.pageConfig.lpn_wtg_export_left_out.split('{items}')[0]);
		ok('a receipt names the zip and what was left out', !!rc && rc.text.indexOf('Net3.wtg.zip') >= 0 && rc.text.indexOf(rcLeft) >= 0, rc && rc.text.slice(0, 160));
		const origin = env.origin();
		const sqlReqs = seen.filter((u) => /\/js\/vendor\/sql-wasm\.(js|wasm)/.test(u));
		const tplReqs = seen.filter((u) => /\/js\/data\/wtg-template\//.test(u));
		ok('the template (two gzip files) was fetched once each, now, from this site', tplReqs.length === 2, JSON.stringify(tplReqs));
		ok('sql.js and its wasm were fetched once each, now', sqlReqs.length === 2 && sqlReqs.some((u) => /\.js\?/.test(u)) && sqlReqs.some((u) => /\.wasm\?/.test(u)), JSON.stringify(seen));
		ok('every such request went to this site', seen.every((u) => u.indexOf(origin + '/') === 0), JSON.stringify(seen));
		const after = await s.page.evaluate(() => JSON.stringify(Object.keys(localStorage).sort().map((k) => [k, (localStorage.getItem(k) || '').length])));
		const keysOf = (j) => JSON.parse(j).map((x) => x[0]).join();
		ok('the export stored nothing new on the device', keysOf(before) === keysOf(after), keysOf(after));
		// ---- 5. a project with scenarios (Task 749): the same menu, the same box, the same download ----
		console.log('5. A project with scenarios: the menu export carries the carriable one and names the rest');
		const proj = JSON.parse(fs.readFileSync(path.join(REPO, 'dev', 'lpn-spike', 'fixtures', 'Basic-example-US-units.lwn'), 'utf8'));
		proj.scenarios.push({ id: 's1', name: 'Wet year', overrides: { 'l:L2': { diameter: 8 }, 'n:J2': { demand: 90 } } });
		proj.scenarios.push({ id: 's3', name: 'Higher ground', overrides: { 'n:J3': { elev: 67 } } });   // J3's pipes L2 and L3 follow the drawing
		proj.scenarios.push({ id: 's2', name: 'Odd one', overrides: { 'n:R1': { elev: 52 } } });   // a reservoir head: not written
		proj.project = Object.assign({}, proj.project, { activeScenario: 's1' });
		await s.page.evaluate((txt) => { localStorage.clear(); localStorage.setItem('lpn_project_hover', txt); }, JSON.stringify(proj));
		await s.reload();
		await s.answerTrainingPanel().catch(() => {});
		await s.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
		await s.settle(2500);
		await s.page.click('#lpn_menu_file');
		await s.page.waitForSelector('#lpn_menu_popup', { state: 'visible' });
		await s.page.evaluate((l) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list button.lpn-menu-row')).find((b) => b.textContent.trim().indexOf(l) === 0); if (r) { r.click(); } }, labels.file);
		await s.page.waitForSelector('#lpn_menu_list2 button.lpn-menu-row', { state: 'attached' });
		await s.page.evaluate(() => { const r = document.querySelector('#lpn_menu_list2 button.lpn-menu-row[aria-haspopup]'); if (r) { r.click(); } });
		await s.page.waitForSelector('#lpn_menu_list3 button.lpn-menu-row', { state: 'attached' });
		await s.page.evaluate((l) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list3 button.lpn-menu-row')).find((b) => b.textContent.trim().indexOf(l) === 0); if (r) { r.click(); } }, labels.row);
		const box2 = await s.waitDialog(4000);
		ok('the box says the file holds Base and Wet year as a child of Base', !!box2 && box2.text.indexOf('as children of Base, scenarios (1): Wet year.') >= 0, box2 && box2.text.slice(0, 200));
		ok('and names Higher ground: the lengths of pipes that follow the drawing change with the elevation', !!box2 && /Scenario Higher ground is not written: it changes junction elevation, and the lengths of pipes that follow the drawing \(L2, L3\) change with it\. Type those lengths/.test(box2.text), box2 && box2.text);
		ok('and lists Odd one as not written, with what it changes', !!box2 && /Scenario Odd one is not written: it differs from Base in properties this export does not write: Head/.test(box2.text), box2 && box2.text);
		const dl2P = s.page.waitForEvent('download', { timeout: 120000 });
		await s.dialogClick(labels.go);
		const dl2 = await dl2P;
		const files2 = unzip(fs.readFileSync(await dl2.path()));
		const sq2 = Object.keys(files2).find((k) => /\.sqlite$/.test(k));
		ok('one download holding the two files, named for the project and not for the open scenario', Object.keys(files2).length === 2 && !!sq2 && dl2.suggestedFilename() === 'Basic-example-US-units.wtg.zip', dl2.suggestedFilename() + ' ' + JSON.stringify(Object.keys(files2)));
		fs.writeFileSync(path.join(tmp, 'scen.wtg.sqlite'), files2[sq2]);
		const py2 = JSON.parse(execFileSync('python3', ['-I', '-c', "import sqlite3,sys,json\ndb=sqlite3.connect('file:'+sys.argv[1]+'?mode=ro',uri=True)\n"
			+ "print(json.dumps({'integrity':db.execute('pragma integrity_check').fetchone()[0],'fk':len(db.execute('pragma foreign_key_check').fetchall()),'scen':[r[0] for r in db.execute('select m.Label from HMIScenario s join HMIModelingElement m on m.ElementID=s.ScenarioID order by s.ScenarioID')],'parents':db.execute('select count(*) from HMIScenario where ParentID is not null').fetchone()[0],'active':db.execute('select m.Label from HMIDomainDataSet d join HMIModelingElement m on m.ElementID=d.ActiveScenarioID').fetchone()[0]}))", path.join(tmp, 'scen.wtg.sqlite')], { encoding: 'utf8' }));
		ok('the database is sound and holds Base and one child, Wet year; Base is the active scenario', py2.integrity === 'ok' && py2.fk === 0 && py2.parents === 1 && py2.scen.length === 2 && py2.scen.indexOf('Wet year') >= 0 && py2.active !== 'Wet year', JSON.stringify(py2));
		const rc2 = await s.waitDialog(8000);
		ok('the receipt says what was written and names Odd one as left out', !!rc2 && rc2.text.indexOf('from Base of') >= 0 && rc2.text.indexOf('as children of Base, scenarios (1): Wet year.') >= 0 && !/Wet year only/.test(rc2.text) && /Scenario Odd one is not written/.test(rc2.text), rc2 && rc2.text.slice(0, 300));
		ok('the scenario open before the export (Wet year) is still the one open', await s.page.evaluate(() => JSON.parse(localStorage.getItem('lpn_project_hover') || '{}').project.activeScenario) === 's1');

		// ---- 6. the gallery's Johnson City extension, scenarios made by hand (the sheet in dev/wtg-export.md) ----
		console.log('6. Johnson City extension (gpm): three scenarios typed in as a visitor does, exported, read back');
		const U = require(path.join(REPO, 'dev', 'lpn-spike', 'scenario-ui-helper.js'));
		const ctx = { a: s, P: s.page, strings: {} };
		await s.page.evaluate(() => { localStorage.clear(); });
		await s.reload();
		await s.answerTrainingPanel().catch(() => {});
		await s.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
		await s.settle(1500);
		await s.openExampleCard(JOHNSON);
		await s.settle(1500);
		const SCN = await s.lang('lpn_scenario_menu'), NEW = await s.lang('lpn_scenario_new'), OKL = await s.lang('lpn_dialog_ok'), BASEL = await s.lang('lpn_scenario_base');
		const chooseScenario = async (label) => {
			const dg = await s.dialog(); if (dg) { await s.dialogClick(dg.buttons[0]); await s.settle(300); }   // the receipt of the last export
			await s.page.click('#lpn_scenario_btn');
			await s.page.waitForSelector('#lpn_menu_popup', { state: 'visible' });
			for (const r of await s.page.$$('#lpn_menu_list button.lpn-menu-row')) {
				const t = (await r.textContent()).trim().replace(/^✓\s*/, '');
				if (t === label || t.replace(/\s*\(\d+\)$/, '') === label) { await r.click(); await s.settle(1200); return; }
			}
			throw new Error('no scenario row ' + label);
		};
		const edit = async (kind, id, labelKey, value) => {
			await U.openProperties(ctx, kind, id);
			await U.typeProperty(ctx, await s.lang(labelKey), value);
			await s.page.evaluate(() => { const b = document.getElementById('lpn_popup_close'); if (b && b.offsetParent) { b.dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })); } });
			await s.settle(300);
		};
		for (const sc of SCENARIOS) {
			await chooseScenario(BASEL);
			await s.menuClickSub(SCN, NEW, 'project');
			await s.waitDialog(3000);
			await s.page.fill('#lpn_dialog_body input', sc.name);
			await s.dialogClick(OKL);
			await s.settle(1000);
			for (const e of sc.edits) { await edit(e[0], e[1], e[2], e[3]); }
		}
		await chooseScenario(BASEL);
		const dumpDir = process.env.EC_WTG_DUMP;
		const inps = {};
		for (const nm of [BASEL].concat(SCENARIOS.map((x) => x.name))) {
			await chooseScenario(nm);
			const dP = s.page.waitForEvent('download', { timeout: 60000 });
			await s.menuClickSub(labels.file, await s.page.evaluate(() => EngCalcs.pageConfig.lpn_file_export_item_inp), 'file');
			const d = await dP;
			inps[nm] = fs.readFileSync(await d.path(), 'utf8');
			if (dumpDir) { fs.mkdirSync(dumpDir, { recursive: true }); fs.writeFileSync(path.join(dumpDir, nm.replace(/\W+/g, '-') + '.inp'), inps[nm]); }
			await s.settle(300);
		}
		await chooseScenario(BASEL);
		// The page's own scenario comparison, for the sheet's step that compares with WaterGEMS.
		await s.menuClickSub(await s.lang('lpn_reports_menu'), await s.lang('lpn_scncmp_title'), 'project');
		await s.waitFor(() => s.page.evaluate(() => { const t = document.querySelector('#lpn_scncmp_report > .lpn-ff-tablewrap table'); return !!t && t.rows.length >= 9; }), 'comparison table', 90000);
		const cmpRows = await s.page.evaluate(() => Array.from(document.querySelector('#lpn_scncmp_report > .lpn-ff-tablewrap table').tBodies[0].rows).map((tr) => Array.from(tr.cells).map((c) => c.textContent.trim())));
		if (dumpDir) { fs.writeFileSync(path.join(dumpDir, 'comparison.json'), JSON.stringify(cmpRows)); }
		ok('the page\'s own comparison counts two, two and one overrides for the three new scenarios', SCENARIOS.every((sc, i) => { const r = cmpRows.find((q) => q[0] === sc.name); return !!r && r[1] === String(WANT_COUNT[i]); }), JSON.stringify(cmpRows.map((q) => [q[0], q[1]])));
		await s.page.evaluate(() => { const x = document.getElementById('lpn_scncmp_close'); if (x) { x.dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })); } });
		await s.settle(300);

		await s.page.click('#lpn_menu_file');
		await s.page.waitForSelector('#lpn_menu_popup', { state: 'visible' });
		await s.page.evaluate((l) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list button.lpn-menu-row')).find((b) => b.textContent.trim().indexOf(l) === 0); if (r) { r.click(); } }, labels.file);
		await s.page.waitForSelector('#lpn_menu_list2 button.lpn-menu-row', { state: 'attached' });
		await s.page.evaluate(() => { const r = document.querySelector('#lpn_menu_list2 button.lpn-menu-row[aria-haspopup]'); if (r) { r.click(); } });
		await s.page.waitForSelector('#lpn_menu_list3 button.lpn-menu-row', { state: 'attached' });
		await s.page.evaluate((l) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list3 button.lpn-menu-row')).find((b) => b.textContent.trim().indexOf(l) === 0); if (r) { r.click(); } }, labels.row);
		const box3 = await s.waitDialog(8000);
		ok('the box says the file holds Base and the three new scenarios as children of Base', !!box3 && /It holds the Base scenario and, as children of Base, scenarios \(3\): [^.]*\./.test(box3.text) && SCENARIOS.every((sc) => box3.text.indexOf(sc.name) >= 0), box3 && box3.text.slice(0, 220));
		ok('and lists the card\'s own four scenarios as not written', !!box3 && ['1. Flow test: Static', '2. Flow test: Mid', '3. Flow test: Max', '4. Max Day'].every((n) => box3.text.indexOf('Scenario ' + n + ' is not written') >= 0), box3 && box3.text);
		const dl3P = s.page.waitForEvent('download', { timeout: 120000 });
		await s.dialogClick(labels.go);
		const dl3 = await dl3P;
		ok('the download is Extension-with-fire-flow.wtg.zip, named for the project', dl3.suggestedFilename() === 'Extension-with-fire-flow.wtg.zip', dl3.suggestedFilename());
		const files3 = unzip(fs.readFileSync(await dl3.path()));
		const sq3 = Object.keys(files3).find((k) => /\.sqlite$/.test(k));
		fs.writeFileSync(path.join(tmp, 'jc.wtg.sqlite'), files3[sq3]);
		if (dumpDir) { fs.writeFileSync(path.join(dumpDir, 'jc.wtg.sqlite'), files3[sq3]); }
		const py3 = JSON.parse(execFileSync('python3', ['-I', '-c', `
import sqlite3,sys,json
db=sqlite3.connect('file:'+sys.argv[1]+'?mode=ro',uri=True)
q=lambda s:db.execute(s).fetchall()
out={'integrity':q('pragma integrity_check')[0][0],'fk':len(q('pragma foreign_key_check'))}
out['scen']={r[0]:r[1] for r in q("select m.Label,s.ParentID from HMIScenario s join HMIModelingElement m on m.ElementID=s.ScenarioID")}
out['active']=q("select m.Label from HMIDomainDataSet d join HMIModelingElement m on m.ElementID=d.ActiveScenarioID")[0][0]
lab=lambda e:q("select Label from HMIModelingElement where ElementID=%d"%e)[0][0]
res={}
for sid,name in q("select s.ScenarioID,m.Label from HMIScenario s join HMIModelingElement m on m.ElementID=s.ScenarioID where s.ParentID is not null"):
    alts=[r[0] for r in q("select AlternativeID from HMIScenarioAlternative where ScenarioID=%d and IsLocal=1"%sid)]
    if not alts: res[name]={}; continue
    a=','.join(map(str,alts)); r={}
    for e,d,c in q("select DomainElementID,Physical_PipeDiameter,Physical_HazenWilliamsC from IdahoPipe_Physical_Data where AlternativeID in (%s)"%a): r[lab(e)+' pipe']={'diameter_in':round(d*12,4),'C':c}
    for e,v in q("select DomainElementID,Physical_NodeElevation from BaseIdahoNode_Physical_Data where AlternativeID in (%s)"%a): r[lab(e)+' elev']={'ft':round(v,4)}
    for e,f in q("select DomainElementID,DemandCollection_BaseFlow from IdahoDemandNode_Demand_DemandCollection where AlternativeID in (%s)"%a): r[lab(e)+' demand']={'gpm':round(f/0.0022280093,3)}
    res[name]=r
out['over']=res
print(json.dumps(out))
`, path.join(tmp, 'jc.wtg.sqlite')], { encoding: 'utf8' }));
		if (dumpDir) { fs.writeFileSync(path.join(dumpDir, 'jc-readback.json'), JSON.stringify(py3, null, 1)); }
		ok('the database is sound; Base and the three children (and no other child); Base is active', py3.integrity === 'ok' && py3.fk === 0 && Object.keys(py3.scen).sort().join() === ['Base'].concat(SCENARIOS.map((x) => x.name)).sort().join() && py3.active === 'Base', JSON.stringify(py3.scen) + ' active ' + py3.active);
		ok('the children hold their overrides and nothing else of the three (as typed)', canon(py3.over) === canon(WANT_OVER), JSON.stringify(py3.over));
		await s.dialogClick(await s.lang('lpn_dialog_ok')).catch(() => {});
		await s.settle(300);

		ok('no page error', s.errors.length === 0, s.errors.join(' | '));
		await s.context.close();
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
