// CONTROL SETS IN THE LIBRARIES AND THE SETTINGS (ROADMAP Task 860). Real Chromium, the real page.
//   node dev/lpn-spike/control-set-browser-harness.js   (takes the browser lock itself)
//
// Tom, 2026-11-14: *"Sets as recommended."* On plain Net1 (two controls, one set):
//   1. Libraries, Controls: the Control set bar shows Set 1 alone; Delete set is dimmed (the first set cannot go).
//   2. New set, named in the dialog: the bar offers both, shows the new one, which is empty, and says the open scenario runs Set 1.
//   3. Add a control in the new set; the first set still holds Net1's two, the new one holds one.
//   4. A new scenario, and the Control set row of Settings: choosing the new set stores it in the scenario's settings and not in Base.
//   5. The Override manager lists the scenario's one override as Control set with its value, beside the value it replaces.
//   6. The Libraries then open on the set the scenario runs, with no note; Rules shows the same bar.
//   7. Delete set asks, names the scenario that states it, and clears the scenario's statement.
// Runs in both engines, the export and the saved file: control-set-harness.js.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const path = require('path');
const U = require('./scenario-ui-helper.js');
const NAME = 'control-set-browser-harness';
const REPO = path.resolve(__dirname, '..', '..');

U.takeBrowserLock(NAME, 'EC_CTLSET_BROWSER_LOCKED');

let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined || cond ? '' : '   ' + extra));
	if (!cond) { fails++; }
}

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	let chromium;
	try { chromium = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core')).chromium; }
	catch (err) { console.error('playwright-core is not installed (cd dev/browser-pass && npm install).'); process.exit(1); }
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium found (set CHROME_PATH). SKIPPING.'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const ctx = await U.openNet1(browser, NAME);
		const { a, P } = ctx;
		const L = (k) => U.lang(ctx, k);
		const settle = (ms) => a.settle(ms || 500);
		const press = (label) => P.evaluate((l) => {
			const b = Array.from(document.querySelectorAll('#lpn_dialog_buttons button')).find((x) => x.textContent.trim() === l);
			b.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 }));
		}, label);
		const openLib = async (sec) => {
			const open = await P.evaluate(() => { const b = document.getElementById('lpn_library_box'); return !!b && getComputedStyle(b).display !== 'none'; });
			if (!open) { await a.menuClick(await L('lpn_library_menu'), 'project'); await P.waitForSelector('#lpn_library_box', { state: 'visible' }); }
			await P.evaluate((s) => { document.getElementById('lpn_libbox_link_' + s).dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); }, sec);
			await settle(300);
		};
		const bar = () => P.evaluate(() => {
			const b = document.getElementById('lpn_ctlset_bar');
			if (!b) { return null; }
			const sel = b.querySelector('select');
			const del = Array.from(b.querySelectorAll('button')).pop();
			return { options: Array.from(sel.options).map((o) => o.value), value: sel.value, delOff: del.disabled, note: (b.querySelector('.lpn-lib-ctlset-note') || {}).textContent || '',
				entries: document.querySelectorAll('#lpn_libbox_content .lpn-lib-entry').length };
		});
		const storedScn = async () => { const sv = await U.storedProject(ctx); return sv; };
		const closeLib = () => P.evaluate(() => { const b = document.getElementById('lpn_library_box'); if (b) { b.style.display = 'none'; } });

		console.log('--- 1. the bar, on one set ---');
		await openLib('controls');
		let s = await bar();
		ok('the Control set bar is there with Set 1 alone', s && s.options.join() === 'Set 1' && s.value === 'Set 1', JSON.stringify(s));
		ok('Net1\'s two controls are listed', s.entries === 2, String(s && s.entries));
		ok('Delete set is dimmed on the first set', s.delOff === true);

		console.log('\n--- 2. a new set ---');
		await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ctlset_bar button'))[0].dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })));
		await a.waitDialog(3000);
		await P.fill('#lpn_dialog_body input.lpn-dialog-input', 'Night');
		await press(await L('lpn_dialog_ok'));
		await settle(500);
		s = await bar();
		ok('both sets are offered and the new one is shown', s.options.join() === 'Set 1,Night' && s.value === 'Night', JSON.stringify(s));
		ok('the new set is empty', s.entries === 0, String(s.entries));
		ok('the bar says the open scenario runs Set 1', /Set 1/.test(s.note), s.note);
		ok('Delete set is on for a set that is not the first', s.delOff === false);

		console.log('\n--- 3. a control goes into the shown set only ---');
		await P.evaluate((l) => Array.from(document.querySelectorAll('#lpn_libbox_content button')).find((b) => b.textContent.trim() === l).dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })), await L('lpn_library_control_add'));
		await settle(400);
		s = await bar();
		ok('Night holds one control', s.entries === 1, String(s.entries));
		await P.selectOption('#lpn_ctlset_select', 'Set 1');
		await settle(400);
		s = await bar();
		ok('Set 1 still holds its two, and the note is gone', s.entries === 2 && s.value === 'Set 1' && s.note === '', JSON.stringify(s));
		await closeLib();

		console.log('\n--- 4. a scenario chooses the set in Settings ---');
		const made = await U.createScenarioViaMenu(ctx);
		const CHILD = made.scenario.name;
		await a.toolbarClick(await L('lpn_tool_settings'));
		await P.waitForSelector('#lpn_settings_box', { state: 'visible' });
		await settle(600);
		await P.selectOption('#lpn_set_control_set', 'Night');
		await settle(900);
		const sv = await storedScn();
		const sc = sv.scenarios.find((x) => x.name === CHILD);
		const holder = JSON.stringify([sc, (sv.calcSets || []).filter((c) => c.id === sc.calc)]);
		ok('the scenario (its calculation set) stores the set it chose', /"controlSet":"Night"/.test(holder), holder.slice(0, 300));
		ok('Base is unchanged: no controlSet saved', !('controlSet' in sv));
		ok('the sets are saved with the project', sv.controlSets && sv.controlSets.length === 1 && sv.controlSets[0].id === 'Night' && sv.controlSets[0].controls.length === 1);
		ok('the row reads Night', (await P.inputValue('#lpn_set_control_set')) === 'Night');
		const ovState = () => P.evaluate(() => {
			const row = document.querySelector('#lpn_settings_box [data-lpn-setting*="controlSet"]');
			const pat = document.querySelector('#lpn_settings_box [data-lpn-setting*="defaultPattern"]');
			return { row: !!row, dot: !!(row && row.querySelector('.lpn-ovm-dot')), held: !!(row && row.classList.contains('lpn-set-held')), patDot: !!(pat && pat.querySelector('.lpn-ovm-dot')) };
		});
		let ov = await ovState();
		ok('the Control set row shows the override dot, as the other rows do', ov.row && ov.dot && ov.held, JSON.stringify(ov));
		// The dot clears the scenario's statement, as on every other Settings row; choosing the set again restores the state the later steps expect.
		await P.click('#lpn_settings_box [data-lpn-setting*="controlSet"] .lpn-ovm-dot');
		await settle(700);
		ov = await ovState();
		ok('clicking the dot clears the override: no dot, the row reads Set 1', !ov.dot && !ov.held && (await P.inputValue('#lpn_set_control_set')) === 'Set 1', JSON.stringify(ov));
		ok('the scenario no longer states a set', !/"controlSet"/.test(JSON.stringify(await storedScn())));
		await P.selectOption('#lpn_set_control_set', 'Night');
		await settle(900);
		ov = await ovState();
		ok('choosing Night again restores the dot', ov.dot && ov.held, JSON.stringify(ov));

		console.log('\n--- 5. the Override manager lists it ---');
		const MO = await L('lpn_sm_list_overrides');
		await P.click('#lpn_scenario_btn');
		await P.waitForSelector('#lpn_menu_popup', { state: 'visible' });
		for (const r of await P.$$('#lpn_menu_list button.lpn-menu-row')) { if ((await r.textContent()).trim() === MO) { await r.click(); break; } }
		await settle(800);
		const rows = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_dialog_body tbody tr')).map((tr) => tr.textContent));
		ok('one row, the Control set, Night over Set 1', rows.length === 1 && /Control set/.test(rows[0]) && /Night/.test(rows[0]) && /Set 1/.test(rows[0]), JSON.stringify(rows));
		await P.evaluate(() => { const b = document.querySelector('#lpn_dialog_buttons button'); if (b) { b.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); } });
		await settle(300);

		console.log('\n--- 6. the Libraries open on the set this scenario runs ---');
		await openLib('controls');
		s = await bar();
		ok('Controls shows Night, with no note', s.value === 'Night' && s.note === '' && s.entries === 1, JSON.stringify(s));
		await openLib('rules');
		s = await bar();
		ok('Rules carries the same bar, on Night', s && s.value === 'Night' && s.options.length === 2, JSON.stringify(s));

		console.log('\n--- 6b. the open scenario changes while Libraries is open ---');
		const pickScenario = async (label) => {
			await P.click('#lpn_scenario_btn');
			await P.waitForSelector('#lpn_menu_popup', { state: 'visible' });
			for (const r of await P.$$('#lpn_menu_list button.lpn-menu-row')) {
				const t = (await r.textContent()).trim().replace(/^✓\s*/, '').replace(/\s*\(\d+\)$/, '');
				if (t === label) { await r.click(); break; }
			}
			await settle(900);
		};
		await openLib('controls');
		await pickScenario(await L('lpn_scenario_base'));
		ok('the Libraries box is still open', await P.evaluate(() => getComputedStyle(document.getElementById('lpn_library_box')).display !== 'none'));
		s = await bar();
		ok('in Base the bar follows to Set 1 (two controls)', s && s.value === 'Set 1' && s.entries === 2, JSON.stringify(s));
		ov = await ovState();
		ok('in Base the Control set row shows no override dot', ov.row && !ov.dot && !ov.held, JSON.stringify(ov));
		await pickScenario(CHILD);
		s = await bar();
		ok('back in the scenario it follows to Night (one control)', s && s.value === 'Night' && s.entries === 1, JSON.stringify(s));
		ov = await ovState();
		ok('back in the scenario the Control set row shows its dot again', ov.dot && ov.held, JSON.stringify(ov));

		console.log('\n--- 6c. a Settings edit does not move the set shown ---');
		await openLib('controls');
		await P.selectOption('#lpn_ctlset_select', 'Set 1');
		await settle(400);
		if (!(await P.evaluate(() => getComputedStyle(document.getElementById('lpn_settings_box')).display !== 'none'))) { await a.toolbarClick(await L('lpn_tool_settings')); }
		await P.waitForSelector('#lpn_settings_box', { state: 'visible' });
		await settle(500);
		const edited = await P.evaluate(() => {
			const r = Array.from(document.querySelectorAll('#lpn_setbox_content [data-lpn-setting]')).filter((e) => /demandMultiplier/.test(e.getAttribute('data-lpn-setting')))[0];
			const i = r && r.querySelector('input');
			if (!i) { return false; }
			i.focus(); i.value = '1.3'; i.dispatchEvent(new Event('input', { bubbles: true })); i.dispatchEvent(new Event('change', { bubbles: true })); i.blur();
			return true;
		});
		await settle(900);
		s = await bar();
		ok('the demand multiplier was edited', edited === true);
		ok('the bar still shows Set 1 and says the scenario runs Night', s && s.value === 'Set 1' && /Night/.test(s.note) && s.entries === 2, JSON.stringify(s));

		console.log('\n--- 7. Delete set ---');
		await openLib('controls');
		await P.selectOption('#lpn_ctlset_select', 'Night');
		await settle(300);
		await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ctlset_bar button')).pop().dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })));
		const d = await a.waitDialog(3000);
		ok('it asks, and names the scenario that states it', d && /Night/.test(d.text) && d.text.indexOf(CHILD) > 0, d && d.text);
		await press(await L('lpn_dialog_ok'));
		await settle(800);
		const after = await storedScn();
		ok('the set is gone from the file', !after.controlSets);
		ok('the scenario no longer states it', !/controlSet/.test(JSON.stringify([after.scenarios.find((x) => x.name === CHILD), after.calcSets || []])));
		s = await bar();
		ok('the bar is back to Set 1 alone', s.options.join() === 'Set 1' && s.value === 'Set 1', JSON.stringify(s));
		ok('the page is alive', await P.evaluate(() => !!document.getElementById('lpn_library_box')));
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(fails === 0 ? '\n' + NAME + ': all checks passed' : '\n' + NAME + ': ' + fails + ' FAILED');
	process.exit(fails === 0 ? 0 : 1);
}
main().catch((e) => { console.error(e); process.exit(1); });
