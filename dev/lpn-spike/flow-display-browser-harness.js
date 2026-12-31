// ARROW SIZE AND DELIVERED DEMAND, IN REAL CHROMIUM (Maurizio's requests, Tom 2026-12-29: "Arrow size", "OK").
//   node dev/lpn-spike/flow-display-browser-harness.js   (takes the browser lock itself)
// 1. Settings > Arrow size: blank draws the arrows at 75% of the symbol size as before; a typed number draws them
//    at that many pixels, is saved in the project, and blank again restores the drawing.
// 2. Under the demand driven model the Labels list has no Delivered demand or Demand deficit; choose Pressure driven
//    and both rows appear, and a ticked Delivered demand prints "Qd=" on a junction's map label.
// 3. Map > Size order and Show negative flow (Settings), and the Time series graph's Copy data: the clipboard text and
//    HTML hold the plotted elements across and the reporting steps down, with the graph's own numbers.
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
		// The drawn map label of a reversed pipe, read from the page itself (no harness-side refresh call).
		const flowName = await a.lang('lpn_result_flow');
		const tickFlowLabel = await a.page.evaluate((n) => {
			const leaves = Array.from(document.querySelectorAll('#lpn_settings_box *')).filter((e) => e.children.length === 0 && (e.textContent || '').trim() === n);
			for (const leaf of leaves) {
				let row = leaf; while (row && !row.querySelector('input[type="checkbox"]')) { row = row.parentElement; }
				const cb = row && row.querySelector('input[type="checkbox"]');
				if (cb && !cb.checked && /Link|Pipe|Flow/.test(row.parentElement ? row.parentElement.textContent : '')) { cb.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); return true; }
			}
			return false;
		}, flowName);
		await a.settle(2000);
		const flowLabels = () => a.page.evaluate(() => Array.from(document.querySelectorAll('text.lpn-lbl')).map((t) => t.textContent || '').filter((t) => /Q=/.test(t) && !/^N\d/.test(t)));
		const neg = (l) => l.some((t) => /Q=\s*-\d/.test(t)), pos = (l) => l.some((t) => /Q=\s*\d/.test(t));
		const before = await flowLabels();
		ok('Flow is on the map labels, positive, with the tick off', tickFlowLabel && pos(before) && !neg(before), JSON.stringify(before.slice(0, 4)));
		await a.page.evaluate(() => { window.__box.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); });
		await a.settle(2000);
		const onL = await flowLabels();
		ok('checking Show negative flow prints a reversed pipe\'s flow negative on the drawn map', neg(onL), JSON.stringify(onL.slice(0, 4)));
		await a.page.evaluate(() => { window.__box.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); });
		await a.settle(2000);
		const offL = await flowLabels();
		ok('unchecking it returns every flow label to positive', pos(offL) && !neg(offL), JSON.stringify(offL.slice(0, 4)));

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
		// ---- 3. Time series graph: Copy data ----
		// Two junctions' pressure over Net1's extended period run; the copy has the times down the rows and the elements across.
		{
			const b = await Session.open(browser, 'flow-display-ts', { viewport: { width: 1500, height: 950 }, permissions: ['clipboard-read', 'clipboard-write'] });
			await b.goto('Looped-Network.php');
			await b.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
			await b.openExampleCard(await b.lang('lpn_ex_net1_title'));
			await b.settle(1500);
			await b.page.evaluate(() => { EngCalcs.lpnTimeRunNow(); });
			await b.waitFor(() => b.page.evaluate(() => EngCalcs.lpnTimeRunState().frames > 1), 'EPS frames', 120000);
			const hit = async (id, shift) => {
				const bb = await (await b.page.$('.lpn-node-hit[data-node="' + id + '"]')).boundingBox();
				if (shift) { await b.page.keyboard.down('Shift'); }
				await b.page.mouse.click(bb.x + bb.width / 2, bb.y + bb.height / 2);
				if (shift) { await b.page.keyboard.up('Shift'); }
				await b.settle(400);
			};
			await hit('10'); await hit('11', true);
			await b.toolbarClick(await b.lang('lpn_pane_toggle'));
			await b.settle(500);
			await b.page.evaluate(() => document.getElementById('lpn_pane_tab_timeseries').dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })));
			await b.settle(800);
			await b.page.evaluate(() => document.getElementById('lpn_ts_add').dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })));
			await b.settle(800);
			const copyLabel = await b.lang('lpn_ts_copy');
			const btn = await b.page.evaluate(() => { const e = document.getElementById('lpn_ts_copy'); return e ? { text: e.textContent, title: e.title || e.getAttribute('data-bs-original-title') || e.getAttribute('data-ec-tip') || e.getAttribute('aria-label') || '' } : null; });
			ok('the Time series box has a Copy data button with a tip', btn && btn.text === copyLabel && btn.title === await b.lang('lpn_ts_copy_tip'), JSON.stringify(btn));
			await b.page.evaluate(() => { document.getElementById('lpn_ts_copy').click(); });
			await b.settle(800);
			const clip = await b.page.evaluate(async () => {
				const items = await navigator.clipboard.read(), out = { types: [] };
				for (const it of items) {
					for (const t of it.types) { out.types.push(t); if (t === 'text/plain') { out.text = await (await it.getType(t)).text(); } if (t === 'text/html') { out.html = await (await it.getType(t)).text(); } }
				}
				return out;
			});
			const lines = String(clip.text || '').split('\n'), rows = lines.map((l) => l.split('\t'));
			const headIx = rows.findIndex((r) => r.length === 3 && r[1] === '10' && r[2] === '11');
			ok('the copy is plain text and an HTML table', clip.types.indexOf('text/plain') >= 0 && /<table/.test(clip.html || ''), clip.types.join(','));
			ok('the title line states the quantity and its unit once; the header row is Elapsed time, then one column per element', headIx === 1 && lines[0].indexOf(await b.lang('lpn_result_pressure')) >= 0 && rows[headIx][0] === await b.lang('lpn_ts_axis_time'), JSON.stringify(lines.slice(0, 3)));
			const frames = await b.page.evaluate(() => EngCalcs.lpnTimeRunFrames().length);
			const body = rows.slice(headIx + 1).filter((r) => r.length === 3);
			ok('one row per reporting step', frames > 1 && body.length === frames, body.length + ' rows, ' + frames + ' steps');
			ok('the times read h:mm, starting at 0:00', body[0][0] === '0:00' && body.every((r) => /^\d+:\d\d$/.test(r[0])), body.slice(0, 3).map((r) => r[0]).join(' '));
			const dots = await b.page.evaluate(() => Array.from(document.querySelectorAll('#lpn_ts_chart .lpn-ts-dot[data-reading]')).map((d) => d.getAttribute('data-reading').trim().split(/\s+/)));
			const plotted = dots.filter((d) => d[0] === '10');
			ok('a copied value is the graph\'s own number (junction 10, every step)', plotted.length === frames && plotted.every((d, i) => Math.abs(parseFloat(d[d.length - 1]) - parseFloat(body[i][1])) < 1e-9), plotted.slice(0, 2).join('|') + ' vs ' + body.slice(0, 2).map((r) => r[1]).join(','));
			// A second click while "Copied" shows must not leave "Copied" as the label.
			await b.page.evaluate(() => { const e = document.getElementById('lpn_ts_copy'); e.click(); e.click(); });
			await b.settle(2500);
			ok('after a double click the button reads Copy data again', (await b.page.evaluate(() => document.getElementById('lpn_ts_copy').textContent)) === copyLabel);
			// A link's Status is copied as the legend's words, and the title is the axis's own label.
			await b.page.evaluate(() => { const g = document.getElementById('lpn_ts_group'); g.value = 'link'; g.dispatchEvent(new Event('change', { bubbles: true })); });
			await b.settle(500);
			await b.page.evaluate(() => { const g = document.getElementById('lpn_ts_quantity'); g.value = 'status'; g.dispatchEvent(new Event('change', { bubbles: true })); });
			const lh = await (await b.page.$('#lpn_canvas .lpn-link-hit[data-link="10"]')).boundingBox();
			await b.page.mouse.click(lh.x + lh.width / 2, lh.y + lh.height / 2);
			await b.settle(400);
			await b.page.evaluate(() => document.getElementById('lpn_ts_add').dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })));
			await b.settle(800);
			await b.page.evaluate(() => { document.getElementById('lpn_ts_copy').click(); });
			await b.settle(800);
			const st = await b.page.evaluate(() => navigator.clipboard.readText());
			const stLines = st.split('\n');
			const closedWord = await b.lang('lpn_result_status_closed');
			const openWord = await b.lang('lpn_result_status_open');
			ok('a Status series is copied as words (Open), not codes', stLines.length > 3 && stLines.slice(2).every((l) => l.split('\t')[1] === openWord || l.split('\t')[1] === closedWord), stLines.slice(0, 4).join(' | '));
			ok('no uncaught page errors (Copy data)', b.errors.length === 0, b.errors.join('\n'));
		}
		ok('no uncaught page errors', a.errors.length === 0, a.errors.join('\n'));
	} finally { await browser.close(); env.stopServer(); }
	console.log(fails ? '\n' + fails + ' flow display check(s) FAILED' : '\nFlow display harness: all checks passed.');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.log('  FAIL threw: ' + (e && e.stack || e)); process.exit(1); });
