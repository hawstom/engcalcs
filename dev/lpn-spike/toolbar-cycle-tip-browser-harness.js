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
		await P.click('#lpn_toolbar button[data-tool="add-reservoir"], button[data-tool="add-reservoir"]'); await a.settle(200);
		await P.click('button[data-tool="add-reservoir"], button[data-tool="add-well"]'); await a.settle(200);
		const s = await tip('add-well');
		const w2 = 'Press again to cycle to ' + (await L('lpn_tool_add_welltank')) + ', ' + (await L('lpn_tool_add_welltankp')) + ', and ' + (await L('lpn_tool_add_reservoir')) + '.';
		ok('after a press, Well lists the rest in press order, round to Reservoir', !!s && s.indexOf(w2) >= 0, JSON.stringify(s));
		ok('no page errors', a.errors.length === 0, a.errors.slice(0, 2).join(' | '));
		await a.context.close().catch(() => {});
		console.log('toolbar-cycle-tip-browser-harness: ' + (checks - fails) + '/' + checks + ' ok');
	} finally { await browser.close(); env.stopServer(); }
})().then(() => process.exit(fails ? 1 : 0), (e) => { console.error(e); process.exit(1); });
