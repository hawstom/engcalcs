// THE TIP IS "Name (key)" ON ITS OWN BOLD LINE, THEN THE HELP TEXT (Tom, 2026-12-12: the standard style). The key
// comes from the page's key table, never a translation; a menu row's tip has no key (the row shows it); an
// RTL page isolates the key left-to-right.
// A TOOLBAR BUTTON WITH SEVERAL FORMS NAMES EVERY OTHER FORM, IN PRESS ORDER (Tom, 2026-12-12: "Reservoir:
// Press again to cycle to Well, Well with tank, and Well with pressure tank."; he struck "Press it again for
// the next one" as unnatural and misleading). Real Chromium on Net1: the Reservoir, Pipe, Pump and Valve
// buttons' tips carry his sentences; after one press the Reservoir button (now Well) lists the rest from
// Well with tank round to Reservoir; the old wording is gone.
//   node dev/lpn-spike/toolbar-cycle-tip-browser-harness.js   (takes the browser lock itself)
'use strict';
const path = require('path');
const REPO = path.resolve(__dirname, '..', '..');
const U = require('./scenario-ui-helper.js');
U.takeBrowserLock('toolbar-cycle-tip-browser-harness', 'EC_TCT_LOCKED');
let fails = 0, checks = 0;
function ok(name, cond, extra) { checks++; if (!cond) { fails++; } console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra)); }
(async () => {
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	await env.startServer();
	const browser = await chromium.launch({ executablePath: env.findChromium() });
	try {
		const { a, P } = await U.openNet1(browser, 'tct');
		const tip = (tool) => P.evaluate((t) => { const b = document.querySelector('#lpn_toolbar button[data-tool="' + t + '"]') || document.querySelector('button[data-tool="' + t + '"]'); return b ? (b.getAttribute('data-bs-original-title') || b.title) : null; }, tool);
		const L = async (k) => (await a.lang(k)).trim();
		const want = {
			'add-reservoir': 'Press again to cycle to ' + (await L('lpn_tool_add_well')) + ', ' + (await L('lpn_tool_add_welltank')) + ', and ' + (await L('lpn_tool_add_welltankp')) + '.',
			'add-pipe': 'Press again to cycle to ' + (await L('lpn_tool_add_virtual')) + '.',
			'add-pump': 'Press again to cycle to ' + (await L('lpn_tool_add_pumpplus')) + '.',
			'add-valve': 'Press again to cycle to ' + (await L('lpn_tool_add_valveplus')) + '.'
		};
		for (const t of Object.keys(want)) {
			const s = await tip(t);
			ok(t + ': the tip carries Tom\'s sentence', !!s && s.indexOf(want[t]) >= 0, JSON.stringify(s));
			ok(t + ': the old wording is gone', !!s && !/again for the next one/.test(s));
		}
		// The new shape, exactly.
		const resName = await L('lpn_tool_add_reservoir'), junName = await L('lpn_tool_add_junction'), pipeName = await L('lpn_tool_add_pipe');
		const rs = await tip('add-reservoir');
		ok('Reservoir tip is exactly "Name (3)", a line break, then the cycle sentence', rs === resName + ' (3)\n' + want['add-reservoir'], JSON.stringify(rs));
		ok('Pipe tip is exactly "Name (5)\\nPress again to cycle to Virtual pipe."', (await tip('add-pipe')) === pipeName + ' (5)\n' + want['add-pipe'], JSON.stringify(await tip('add-pipe')));
		ok('Junction (no help text) is just "Name (2)"', (await tip('add-junction')) === junName + ' (2)', JSON.stringify(await tip('add-junction')));
		const selTip = await tip('select');
		ok('Select shows two keys as "(0 / Esc)" in its head', !!selTip && /^[^\n]+ \(0 \/ Esc\)(\n|$)/.test(selTip), JSON.stringify(selTip));
		ok('no "Shortcut:" in any tip on the whole page', await P.evaluate(() => Array.from(document.querySelectorAll('[title],[data-bs-original-title]')).every((b) => ((b.getAttribute('data-bs-original-title') || b.title || '')).indexOf('Shortcut') < 0)));
		const mac = await P.evaluate(() => /Mac|iPhone|iPad/.test(navigator.platform));
		const undoTip = await P.evaluate((n) => { const b = document.querySelector('#lpn_toolbar button[aria-label="' + n + '"]'); return b ? (b.getAttribute('data-bs-original-title') || b.title) : null; }, await L('lpn_tool_undo'));
		ok('Undo shows its key in the head: "Undo (Ctrl+Z)"', /^[^\n(]+ \((Ctrl|Cmd)\+Z\)\n/.test(undoTip || ''), JSON.stringify(undoTip));
		const zfTip = () => P.evaluate(() => { const b = document.querySelector('#lpn_toolbar button[data-tool="zoom-window"]'); return b ? (b.getAttribute('data-bs-original-title') || b.title) : null; });
		const zf = await zfTip();
		ok('Zoom to fit shows no key (W starts Zoom Window)', !!zf && !/\([^)]*\)\n/.test(zf.split('\n')[0]), JSON.stringify(zf));
		await P.click('#lpn_toolbar button[data-tool="zoom-window"]'); await a.settle(300);
		await P.click('#lpn_toolbar button[data-tool="zoom-window"]'); await a.settle(300);
		const zw = await zfTip();
		ok('the Zoom Window form shows (W)', !!zw && zw.split('\n')[0] === (await L('lpn_tool_zoom_window')) + ' (W)', JSON.stringify(zw));
		await P.keyboard.press('Escape'); await a.settle(200);
		const chip = await P.evaluate(() => ['lpn_zoom_in', 'lpn_zoom_out'].map((i) => { const b = document.getElementById(i); return b.getAttribute('data-bs-original-title') || b.title; }));
		ok('the zoom chip tips are "Zoom in (+)" and "Zoom out (\u2212)", heads alone', chip[0] === (await L('lpn_zoom_in')) + ' (+)' && chip[1] === (await L('lpn_zoom_out')) + ' (\u2212)', JSON.stringify(chip));
		// A Library move button went through setIconLabel too: head, then help line.

		// Rendered: hover the Reservoir button; the head line is bold and the help text under it is not.
		await P.hover('#lpn_toolbar button[data-tool="add-reservoir"]');
		await P.waitForSelector('.tooltip.show.ec-tip-head .tooltip-inner', { timeout: 4000 });
		const r = await P.evaluate(() => { const i = document.querySelector('.tooltip.show .tooltip-inner'); return { text: i.textContent, first: getComputedStyle(i, '::first-line').fontWeight, body: getComputedStyle(i).fontWeight, ws: getComputedStyle(i).whiteSpace, h: i.getBoundingClientRect().height }; });
		ok('the rendered tip box holds the two lines', r.text === rs && r.ws === 'pre-line', JSON.stringify(r));
		ok('the head renders bold (::first-line) and the body does not', parseInt(r.first, 10) >= 600 && parseInt(r.body, 10) < 600, r.first + ' / ' + r.body);
		await P.mouse.move(5, 5); await a.settle(400);
		// A head-only tip is bold too.
		await P.hover('#lpn_toolbar button[data-tool="add-junction"]');
		await P.waitForSelector('.tooltip.show .tooltip-inner', { timeout: 4000 });
		const jb = await P.evaluate(() => { const i = document.querySelector('.tooltip.show .tooltip-inner'); return { text: i.textContent, first: getComputedStyle(i, '::first-line').fontWeight }; });
		ok('Junction (head only) renders its head bold', jb.text === junName + ' (2)' && parseInt(jb.first, 10) >= 600, JSON.stringify(jb));
		await P.mouse.move(5, 5); await a.settle(400);
		// Armed with no tip, then given a two-line tip: lines and bold head still take effect.
		await P.evaluate(() => {
			const b = document.createElement('button'); b.id = 'tct_probe'; b.type = 'button'; b.style.cssText = 'position:fixed;left:300px;top:300px;z-index:99999;width:40px;height:30px';
			document.body.appendChild(b); EngCalcs.setIconLabel(b, 'pipe', 'Probe', null, '9'); EngCalcs.initTips(document.body);
		});
		await P.hover('#tct_probe'); await P.waitForSelector('.tooltip.show', { timeout: 4000 }); await P.mouse.move(5, 5); await a.settle(500);
		await P.evaluate(() => { const b = document.getElementById('tct_probe'); b.title = ''; EngCalcs.setTipText(b, ''); EngCalcs.setIconLabel(b, 'pipe', 'Probe', 'Help line.', '9'); EngCalcs.initTips(document.body); });
		await P.hover('#tct_probe'); await P.waitForSelector('.tooltip.show .tooltip-inner', { timeout: 4000 });
		const rb = await P.evaluate(() => { const i = document.querySelector('.tooltip.show .tooltip-inner'); return { text: i.textContent, ws: getComputedStyle(i).whiteSpace, first: getComputedStyle(i, '::first-line').fontWeight }; });
		ok('an element armed with no tip, then given a two-line tip, renders pre-line and a bold head', rb.text === 'Probe (9)\nHelp line.' && rb.ws === 'pre-line' && parseInt(rb.first, 10) >= 600, JSON.stringify(rb));
		await P.mouse.move(5, 5); await a.settle(400);
		// A Library move button's tip changed format too.
		const mvTip = await P.evaluate(() => { const b = document.createElement('button'); document.body.appendChild(b); EngCalcs.setIconLabel(b, 'move-top', 'Move to top', 'Help.'); const t = b.title; b.remove(); return t; });
		ok('a setIconLabel button without a key reads "Name\\nHelp"', mvTip === 'Move to top\nHelp.', JSON.stringify(mvTip));
		// A menu row: no key in its tip (the row shows it), help line only.
		await a.openMenu('project');
		await a._clickRow('#lpn_menu_list', await a.lang('lpn_menu_insert'));
		await P.waitForSelector('#lpn_menu_popup2', { state: 'visible' });
		const chain = await P.evaluate((lab) => { const b = Array.from(document.querySelectorAll('#lpn_menu_list2 button.lpn-menu-row')).find((x) => x.textContent.trim().indexOf(lab) === 0); return b ? { title: b.getAttribute('data-bs-original-title') || b.title || '', text: b.textContent } : null; }, await L('lpn_tool_add_chain'));
		ok('the Chain menu row\'s tip is the help line alone, no key', !!chain && chain.title === await L('lpn_tool_add_chain_tip') && !/\(1\)|Shortcut/.test(chain.title), JSON.stringify(chain));
		await a.closeMenu();
		await a.openMenu('edit');
		const areaHot = await P.evaluate(async (names) => Array.from(document.querySelectorAll('button.lpn-menu-row')).filter((x) => names.some((n) => x.textContent.indexOf(n) >= 0)).map((x) => x.getAttribute('data-hotkey')), [await L('lpn_tool_area_window'), await L('lpn_tool_area_lasso'), await L('lpn_tool_area_polygon')]);
		ok('the Window, Lasso and Polygon menu rows each show the key A', areaHot.length === 3 && areaHot.every((h) => h === 'A'), JSON.stringify(areaHot));
		await a.closeMenu().catch(() => {});
		await P.click('#lpn_toolbar button[data-tool="add-reservoir"], button[data-tool="add-reservoir"]'); await a.settle(200);
		await P.click('button[data-tool="add-reservoir"], button[data-tool="add-well"]'); await a.settle(200);
		const s = await tip('add-well');
		const w2 = 'Press again to cycle to ' + (await L('lpn_tool_add_welltank')) + ', ' + (await L('lpn_tool_add_welltankp')) + ', and ' + (await L('lpn_tool_add_reservoir')) + '.';
		ok('after a press, Well lists the rest in press order, round to Reservoir', !!s && s.indexOf(w2) >= 0, JSON.stringify(s));
		// RTL: an Arabic page isolates the key left-to-right inside the parentheses.
		await a.goto('Looped-Network.php?lang=ar');
		await a.settle(1500);
		const ar = await P.evaluate(() => { const b = document.querySelector('#lpn_toolbar button[data-tool="add-junction"]'); return { dir: document.documentElement.dir, t: b ? (b.getAttribute('data-bs-original-title') || b.title) : null }; });
		ok('an Arabic page is rtl and its Junction head isolates the key: "(" LRI 2 PDI ")"', ar.dir === 'rtl' && !!ar.t && /\(\u20662\u2069\)$/.test(ar.t), JSON.stringify(ar));
		const arCyc = await P.evaluate(() => { const b = document.querySelector('#lpn_toolbar button[data-tool="add-reservoir"]'); return (b.getAttribute('data-bs-original-title') || b.title).split('\n')[1]; });
		ok('ar: the untranslated sentence joins its list in English ("..., and ...", no Arabic conjunction)', /, and [^,]+\.$/.test(arCyc) && arCyc.indexOf('\u0648') < 0, JSON.stringify(arCyc));
		await a.goto('Looped-Network.php?lang=es');
		await a.settle(1500);
		const esCyc = await P.evaluate(() => { const b = document.querySelector('#lpn_toolbar button[data-tool="add-reservoir"]'); return (b.getAttribute('data-bs-original-title') || b.title).split('\n')[1]; });
		ok('es: the untranslated sentence joins its list in English ("..., and ...", no Spanish "y")', /, and [^,]+\.$/.test(esCyc) && !/ y /.test(esCyc), JSON.stringify(esCyc));
		await a.goto('Looped-Network.php?lang=ar');
		await a.settle(1500);
		await P.hover('#lpn_toolbar button[data-tool="add-junction"]');
		await P.waitForSelector('.tooltip.show .tooltip-inner', { timeout: 4000 });
		await P.screenshot({ path: process.env.EC_TCT_SHOT || '/tmp/tct-rtl.png', clip: { x: 0, y: 0, width: 1400, height: 200 } }).catch(() => {});
		ok('no page errors', a.errors.length === 0, a.errors.slice(0, 2).join(' | '));
		await a.context.close().catch(() => {});
		console.log('toolbar-cycle-tip-browser-harness: ' + (checks - fails) + '/' + checks + ' ok');
	} finally { await browser.close(); env.stopServer(); }
})().then(() => process.exit(fails ? 1 : 0), (e) => { console.error(e); process.exit(1); });
