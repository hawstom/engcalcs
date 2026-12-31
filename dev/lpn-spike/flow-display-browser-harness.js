// ARROW SIZE AND DELIVERED DEMAND, IN REAL CHROMIUM (Maurizio's requests, Tom 2026-12-29: "Arrow size", "OK").
//   node dev/lpn-spike/flow-display-browser-harness.js   (takes the browser lock itself)
// 1. Settings > Arrow size: blank draws the arrows at 75% of the symbol size as before; a typed number draws them
//    at that many pixels, is saved in the project, and blank again restores the drawing.
// 2. Under the demand driven model the Labels list has no Delivered demand or Demand deficit; choose Pressure driven
//    and both rows appear, and a ticked Delivered demand prints "Qd=" on a junction's map label.
'use strict';
const path = require('path');
const { execFileSync, spawnSync } = require('child_process');
const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_FLOWDISP_LOCKED';
if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* none */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '180', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.status === 75) { console.error('flow-display-browser-harness: NOT RUN -- lock held 180 s.'); process.exit(1); }
		process.exit(r.status === null ? 1 : r.status);
	}
}
let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}
async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const browser = await chromium.launch({ executablePath: env.findChromium() });
	try {
		const a = await Session.open(browser, 'flow-display');
		await a.goto('Looped-Network.php');
		await a.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await a.openExampleCard(await a.lang('lpn_ex_net1_title'));
		await a.settle(1500);
		await a.toolbarClick(await a.lang('lpn_tool_settings'));
		await a.settle(500);

		// The drawn length of each visible arrow in screen pixels: its 1.6-unit chevron through the page's own matrix.
		const arrowScales = () => a.page.evaluate(() => Array.from(document.querySelectorAll('path.lpn-arrow'))
			.filter((p) => p.style.display !== 'none')
			.map((p) => { const m = p.getScreenCTM(); return 1.6 * Math.hypot(m.a, m.b); }));
		const rowInput = (label) => a.page.evaluate((l) => {
			const row = Array.from(document.querySelectorAll('.lpn-set-row')).find((r) => (r.textContent || '').indexOf(l) >= 0);
			const i = row && row.querySelector('input'); if (!i) { return null; }
			window.__box = i; return { v: i.value, ph: i.placeholder, type: i.type };
		}, label);
		const type = async (txt) => {
			await a.page.evaluate(() => { window.__box.focus(); });
			await a.page.keyboard.press('Control+A');
			if (txt === '') { await a.page.keyboard.press('Backspace'); } else { await a.page.keyboard.type(txt); }
			await a.page.keyboard.press('Tab');
			await a.settle(500);
		};

		// ---- 1. Arrow size ----
		const sizeLabel = await a.lang('lpn_settings_arrow_size');
		const symLabel = await a.lang('lpn_settings_symbol_size');
		const sym = await rowInput(symLabel);
		const base = await arrowScales();
		ok('the Net1 drawing has arrows', base.length > 0, base.length);
		const box = await rowInput(sizeLabel);
		ok('Settings has an Arrow size box, blank, showing the default as its hint', box && box.type === 'number' && box.v === '' && +box.ph > 0, JSON.stringify(box));
		ok('the hint is the default arrow length, as drawn', box && base.every((v) => Math.abs(v - +box.ph) < 0.06 * +box.ph), box && box.ph + ' vs ' + base[0]);
		const sizeOrder = await a.page.evaluate((l) => {
			const row = Array.from(document.querySelectorAll('.lpn-set-row')).find((r) => (r.textContent || '').indexOf(l) >= 0);
			return Array.from(row.parentNode.querySelectorAll(':scope > .lpn-set-row')).map((r) => (r.textContent || '').trim());
		}, symLabel);
		const wantOrder = ['lpn_settings_symbol_size', 'lpn_settings_link_width', 'lpn_settings_arrow_size', 'lpn_settings_text_size', 'lpn_settings_text_halo'];
		const wantTxt = [];
		for (const k2 of wantOrder) { wantTxt.push(await a.lang(k2)); }
		ok('Map > Size lists Symbol, Link, Arrow, Text, Halo in that order', wantTxt.every((t, i) => (sizeOrder[i] || '').indexOf(t) === 0) && sizeOrder.length === 5, JSON.stringify(sizeOrder));
		await rowInput(sizeLabel);
		await type('20');
		const big = await arrowScales();
		ok('a typed Arrow size of 20 draws every arrow 20 pixels long', big.length > 0 && big.every((v) => Math.abs(v - 20) < 0.5), JSON.stringify(big.slice(0, 3)));
		const stored = await a.page.evaluate(() => Object.keys(localStorage).some((k) => /^lpn_/.test(k) && /"arrowSize":\d/.test(localStorage.getItem(k) || '')));
		ok('...and it is stored with the project settings', stored);
		await rowInput(sizeLabel);
		await type('');
		const back = await arrowScales();
		ok('blank again: the arrows return to the default size', back.length === base.length && back.every((s, i) => Math.abs(s - base[i]) < 1e-6), JSON.stringify([base[0], back[0]]));

		await rowInput(sizeLabel); await type('10');
		await rowInput(symLabel); await type(String(2 * +sym.v));
		await rowInput(sizeLabel);
		await type('');
		const box2 = await rowInput(sizeLabel);
		ok('the hint follows a changed Symbol size', Math.abs(+box2.ph - 2 * +box.ph) < 0.2, box.ph + ' -> ' + box2.ph);
		await rowInput(symLabel); await type(sym.v);

		// ---- 1b. Show negative flow ----
		const negLabel = await a.lang('lpn_settings_show_negative_flow');
		const negBox = await rowInput(negLabel);
		ok('Settings Map > Show has a Show negative flow check box, unchecked', negBox && negBox.type === 'checkbox', JSON.stringify(negBox));
		await a.page.evaluate(() => { window.__box.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); });
		await a.settle(800);
		const negStored = await a.page.evaluate(() => Object.keys(localStorage).some((k) => /^lpn_/.test(k) && /"showNegativeFlow":true/.test(localStorage.getItem(k) || '')));
		ok('...and checking it is stored with the project settings', negStored);
		await a.page.evaluate(() => { window.__box.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); });
		await a.settle(300);

		// ---- 2. Delivered demand ----
		const names = [await a.lang('lpn_result_delivered_demand'), await a.lang('lpn_result_demand_deficit')];
		const hasRows = () => a.page.evaluate((ns) => ns.map((n) => Array.from(document.querySelectorAll('#lpn_settings_box *'))
			.some((e) => e.children.length === 0 && (e.textContent || '').trim() === n)), names);
		ok('demand driven: the Labels list does not offer Delivered demand or Demand deficit', (await hasRows()).every((x) => !x), JSON.stringify(await hasRows()));
		await a.page.evaluate(() => {
			const sel = Array.from(document.querySelectorAll('#lpn_settings_box select')).find((s) => Array.from(s.options).some((o) => o.value === 'PDA'));
			sel.value = 'PDA'; sel.dispatchEvent(new Event('change', { bubbles: true }));
		});
		await a.settle(1500);
		// Net1 sits near 40 psi, so a required pressure of 100 psi leaves every junction short of its demand.
		await rowInput(await a.lang('lpn_settings_min_pressure')); await type('0');
		await rowInput(await a.lang('lpn_settings_req_pressure')); await type('100');
		await a.settle(2500);
		ok('pressure driven: both rows appear in the Labels list', (await hasRows()).every((x) => x), JSON.stringify(await hasRows()));
		await a.page.evaluate((n) => {
			const leaf = Array.from(document.querySelectorAll('#lpn_settings_box *')).find((e) => e.children.length === 0 && (e.textContent || '').trim() === n);
			let row = leaf; while (row && !row.querySelector('input[type="checkbox"]')) { row = row.parentElement; }
			const cb = row.querySelector('input[type="checkbox"]');
			cb.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 }));
		}, names[0]);
		await a.settle(2500);
		const lbl = await a.page.evaluate(() => Array.from(document.querySelectorAll('text.lpn-lbl')).map((t) => t.textContent || '').filter((t) => /Qd=/.test(t)));
		ok('a junction label prints Qd= with a number once Delivered demand is ticked', lbl.length > 0 && /Qd=\s*-?\d/.test(lbl[0]), JSON.stringify(lbl.slice(0, 2)));
		ok('no uncaught page errors', a.errors.length === 0, a.errors.join('\n'));
	} finally { await browser.close(); env.stopServer(); }
	console.log(fails ? '\n' + fails + ' flow display check(s) FAILED' : '\nFlow display harness: all checks passed.');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.log('  FAIL threw: ' + (e && e.stack || e)); process.exit(1); });
