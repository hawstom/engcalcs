// EVERY SCENARIO-OVERRIDABLE SETTINGS ROW SHOWS ITS OVERRIDE DOT (real Chromium, Net3, a new scenario).
//   node dev/lpn-spike/setbox-every-row-dot-browser-harness.js   (takes the browser lock itself)
// Tom, 2026-12-12: the Control set row showed no dot after a pick. A row whose handler writes outside the
// Settings box's scenario seam gets no redraw of its marks. For every tagged row with a select or a tick:
// in a scenario change it to a different value -> its dot shows; click the dot -> the dot goes; in Base no row has a dot.
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const U = require('./scenario-ui-helper.js');
const NAME = 'setbox-every-row-dot-browser-harness';
U.takeBrowserLock(NAME, 'EC_SBERD_LOCKED');
const path = require('path');
const REPO = path.resolve(__dirname, '..', '..');
let fails = 0, checks = 0;
function ok(name, cond, extra) { checks++; console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined || cond ? '' : '   ' + extra)); if (!cond) { fails++; } }

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium. SKIPPING.'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const ctx = await U.openNet1(browser, NAME);
		const { a, P } = ctx;
		const settle = (ms) => a.settle(ms || 500);
		// Net3, not Net1: it holds two patterns, so the Default demand pattern row has another value to choose.
		await a.openExampleCard(await U.lang(ctx, 'lpn_ex_net3_title'));
		await settle(1500);
		await U.createScenarioViaMenu(ctx);
		await a.toolbarClick(await U.lang(ctx, 'lpn_tool_settings'));
		await P.waitForSelector('#lpn_settings_box', { state: 'visible' });
		await settle(600);
		// The rows to try: a select or a tick, one per tagged row (a row's tag is its identity).
		const tags = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_settings_box [data-lpn-setting]')).map((el) => {
			const c = el.matches('select, input[type=checkbox]') ? el : el.querySelector('select, input[type=checkbox]');
			return c && !c.disabled ? el.getAttribute('data-lpn-setting') : null;
		}).filter(Boolean));
		console.log('  rows tried: ' + tags.length);
		const dotOn = (tag) => P.evaluate((t) => {
			const el = Array.from(document.querySelectorAll('#lpn_settings_box [data-lpn-setting]')).find((e) => e.getAttribute('data-lpn-setting') === t);
			return !!(el && el.querySelector('.lpn-ovm-dot'));
		}, tag);
		const change = (tag) => P.evaluate((t) => {
			const el = Array.from(document.querySelectorAll('#lpn_settings_box [data-lpn-setting]')).find((e) => e.getAttribute('data-lpn-setting') === t);
			const c = el.matches('select, input[type=checkbox]') ? el : el.querySelector('select, input[type=checkbox]');
			if (c.tagName === 'SELECT') {
				const o = Array.from(c.options).find((x) => x.value !== c.value && !x.disabled);
				if (!o) { return false; }
				c.value = o.value;
				c.dispatchEvent(new Event('change', { bubbles: true }));
			} else { c.click(); }
			return true;
		}, tag);
		const bad = [];
		for (const tag of tags) {
			if (!(await change(tag))) { console.log('  note  no other value to choose: ' + tag); continue; }
			await settle(500);
			const dlg = await P.evaluate(() => {
				const bd = document.getElementById('lpn_dialog_backdrop');
				if (!bd || getComputedStyle(bd).display === 'none') { return null; }
				const bs = Array.from(document.querySelectorAll('#lpn_dialog_buttons button'));
				const t = (document.getElementById('lpn_dialog_body') || {}).textContent || '';
				if (bs.length) { bs[0].dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); }
				return t.slice(0, 80) + ' [' + bs.map((b) => b.textContent.trim()).join('/') + ']';
			});
			if (dlg) { console.log('  note  ' + tag + ' asked: ' + dlg + '; pressed the first button'); await settle(500); }
			if (!(await dotOn(tag))) { bad.push(tag); continue; }
			await P.evaluate((t) => {
				const el = Array.from(document.querySelectorAll('#lpn_settings_box [data-lpn-setting]')).find((e) => e.getAttribute('data-lpn-setting') === t);
				el.querySelector('.lpn-ovm-dot').dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 }));
			}, tag);
			await settle(400);
			if (await dotOn(tag)) { bad.push('not cleared: ' + tag); }
		}
		ok('every select or tick row shows its dot after a change in a scenario, and the dot clears it', bad.length === 0, bad.join(' | '));
		await P.click('#lpn_scenario_btn');
		await P.waitForSelector('#lpn_menu_popup', { state: 'visible' });
		const base = await U.lang(ctx, 'lpn_scenario_base');
		for (const r of await P.$$('#lpn_menu_list button.lpn-menu-row')) { if ((await r.textContent()).trim().replace(/^✓\s*/, '').replace(/\s*\(\d+\)$/, '') === base) { await r.click(); break; } }
		await settle(900);
		const n = await P.evaluate(() => document.querySelectorAll('#lpn_settings_box .lpn-ovm-dot').length);
		ok('in Base no row has a dot', n === 0, String(n));
	} finally { await browser.close(); env.stopServer(); }
	console.log(NAME + ': ' + (fails ? fails + ' FAILED' : 'all ' + checks + ' checks passed'));
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
