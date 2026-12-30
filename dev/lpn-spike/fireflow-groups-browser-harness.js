// FIRE FLOW RESULTS TABLE: TWO GROUPS OF COLUMNS, A DIVIDER, THE RESULT SECOND, THE RUN COST UNDER IT.
//   node dev/lpn-spike/fireflow-groups-browser-harness.js
// (it takes /tmp/engcalcs-browser.lock itself; never wrap it in that lock).
//
// Real Chromium on EPANET's Net3 with the box as it opens (Tom, 2026-12-29: the table "very confusing
// and unconvincing"; two groups, a vertical divider, "Available flow limited by", "Worst effect on others"):
//   1. The run still gives 85 passed, 5 failed the fire flow and 3 affected the rest of the system,
//      with junctions 10, 20, 40 and 50 listed as already below the limit with no fire drawn.
//   2. The head is three rows; the group row holds the two groups, each spanning its columns; Result
//      is the second column; there is no Runs column; the run's cost is a line under the table.
//   3. In Light, Dark, High Contrast and Desktop the group row is drawn (width and height above zero),
//      tinted, with a 2 px rule under it, and the divider is a 2 px line on the head and on a body cell.
//   4. The report box's button reads Copy table.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const path = require('path');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_FFGRP_LOCKED';

if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* none */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '180', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.error) { console.error('fireflow-groups-browser-harness: flock re-exec failed: ' + r.error.message); process.exit(1); }
		if (r.status === 75) {
			console.error('fireflow-groups-browser-harness: NOT RUN -- another session held ' + LOCK_FILE + ' for 180 s.');
			process.exit(1);
		}
		process.exit(r.status === null ? 1 : r.status);
	}
	console.error('fireflow-groups-browser-harness: no `flock` binary found -- running WITHOUT the browser lock.');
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
	const executablePath = env.findChromium();
	if (!executablePath) {
		console.error('fireflow-groups-browser-harness: no Chromium found (set CHROME_PATH). SKIPPING.');
		env.stopServer();
		process.exit(0);
	}
	const browser = await chromium.launch({ executablePath });
	try {
		const a = await Session.open(browser, 'ff-groups');
		const P = a.page;
		await a.goto('Looped-Network.php');
		await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await a.openExampleCard(await a.lang('lpn_ex_net3_title'));
		await a.settle(800);
		await P.evaluate(() => { EngCalcs.lpnTimeRunNow(); });
		await a.waitFor(() => P.evaluate(() => EngCalcs.lpnTimeRunState().frames > 1), 'Net3 EPS frames', 120000);
		await a.menuClickSub(await a.lang('lpn_analyze_menu'), await a.lang('lpn_ff_menu'), 'project');
		await P.waitForSelector('#lpn_ff_box', { state: 'visible' });
		const runLabel = await a.lang('lpn_ff_calculate');
		const btns = await P.$$('#lpn_ff_controls button.lpn-ff-run');
		for (const b of btns) { if (((await b.textContent()) || '').trim() === runLabel) { await b.click(); break; } }
		await a.waitFor(() => P.evaluate(() => {
			const r = document.querySelector('#lpn_ff_report'), box = document.getElementById('lpn_ff_run_box');
			return !!r && !!r.querySelector('table tbody tr') && (!box || box.style.display === 'none');
		}), 'the Fire flow table', 600000);
		await a.settle(800);
		const lg = async (k) => (await a.lang(k)).trim();

		console.log('\n1. Net3 at the defaults');
		const text = await P.evaluate(() => document.getElementById('lpn_ff_report').innerText.replace(/\s+/g, ' '));
		const summary = (await lg('lpn_ff_summary')).replace('{clean}', '85').replace('{fire}', '5').replace('{design}', '3');
		ok('85 junctions pass, 5 fail the fire flow, 3 affect the rest of the system', text.indexOf(summary) >= 0, text.slice(0, 160));
		const atRest = (await lg('lpn_ff_atrest_nodes')).split('{when}')[0].trim();
		const noteIdx = text.indexOf(atRest);
		const note = noteIdx >= 0 ? text.slice(noteIdx, noteIdx + 400) : '';
		ok('the four junctions already below the limit with no fire drawn are listed (10, 20, 40, 50)', noteIdx >= 0 && /\(4\)/.test(note) && ['10 (', '20 (', '40 (', '50 ('].every((s) => note.indexOf(s) >= 0), note.slice(0, 200));

		console.log('\n2. The head, the Result, the run line');
		const shape = await P.evaluate(() => {
			const t = document.querySelector('#lpn_ff_report table.lpn-ff-table'), rows = Array.from(t.querySelectorAll('thead tr'));
			const txt = (th) => th.textContent.replace(/\s*\?$/, '').trim().replace(/\s*\([^)]*\)$/, '');
			return { n: rows.length, tier: Array.from(rows[0].children).map((th) => [txt(th), th.colSpan]),
				mid: Array.from(rows[1].children).map((th) => [txt(th), th.colSpan, th.rowSpan]), sub: Array.from(rows[2].children).map(txt),
				cells: Array.from(t.querySelectorAll('tbody tr')).map((r) => Array.from(r.children).reduce((n, c) => n + c.colSpan, 0)),
				note: Array.from(document.querySelectorAll('#lpn_ff_report p')).map((p) => p.textContent.trim()), tableBeforeNote: (() => {
					const ps = Array.from(document.querySelectorAll('#lpn_ff_report p.lpn-ff-note')), last = ps[ps.length - 1];
					return !!last && !!(t.compareDocumentPosition(last) & Node.DOCUMENT_POSITION_FOLLOWING); })() };
		});
		const gF = await lg('lpn_ff_group_fire'), gE = await lg('lpn_ff_group_effect');
		ok('three head rows', shape.n === 3, String(shape.n));
		ok('the group row holds "' + gF + '" over 7 columns and "' + gE + '" over 7', JSON.stringify(shape.tier) === JSON.stringify([[gF, 7], [gE, 7]]), JSON.stringify(shape.tier));
		ok('the head spans as many columns as every body row does (14, spanned cells counted)', shape.cells.every((n) => n === 14) && shape.tier.reduce((n, x) => n + x[1], 0) === 14, JSON.stringify(Array.from(new Set(shape.cells))));
		const midNames = shape.mid.map((x) => x[0]);
		const want = [await lg('lpn_ff_col_junction'), await lg('lpn_ff_col_modes'), await lg('lpn_ff_col_static'), await lg('lpn_ff_col_required'),
			await lg('lpn_ff_col_available'), await lg('lpn_ff_col_residual'), await lg('lpn_ff_col_atrequired'), await lg('lpn_ff_col_limited'),
			await lg('lpn_ff_col_affected'), await lg('lpn_ff_col_more'), await lg('lpn_ff_col_limit')];
		ok('the headings are in the new order with Result second', JSON.stringify(midNames) === JSON.stringify(want), JSON.stringify(midNames));
		const tips = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_report thead th')).reduce((o, th) => { o[th.textContent.replace(/\s*\?$/, '').trim()] = th.title || (th.querySelector('[title]') || {}).title || ''; return o; }, {}));
		ok('Result carries its tip', tips['Result'] === await lg('lpn_ff_col_modes_tip') && tips['Result'].length > 40, tips['Result']);
		ok('How many others carries its tip', tips['How many others'] === await lg('lpn_ff_col_more_tip') && tips['How many others'].length > 40, tips['How many others']);
		const n60 = await P.evaluate(() => { const r = Array.from(document.querySelectorAll('#lpn_ff_report tbody tr')).find((tr) => tr.firstElementChild.textContent.trim().replace(/^\D*/, '') === '60'); return r ? r.children[12].textContent.trim() : null; });
		ok('N60 How many others reads a dash, not a blank', n60 === '\u2013', JSON.stringify(n60));
		ok('Result is the second heading', midNames[1] === 'Result');
		ok('there is no Runs column', midNames.indexOf('Runs') < 0 && shape.sub.indexOf('Runs') < 0);
		const cost = (await lg('lpn_ff_cost')).replace('{solves}', '');
		const costLine = shape.note.find((p) => p.indexOf(cost.trim().split(' ')[0]) === 0 && /\d+/.test(p) && p.indexOf('solved') > 0) || '';
		ok('the run solved the network N times, said once in a line under the table', /^This run solved the whole network \d+ times\.$/.test(costLine) && shape.tableBeforeNote, costLine);

		console.log('\n3. The group row and the divider, in each theme');
		for (const theme of ['light', 'dark', 'hc', 'desktop']) {
			await P.evaluate((t) => document.documentElement.setAttribute('data-theme', t), theme);
			await a.settle(200);
			const g = await P.evaluate(() => {
				const tiers = Array.from(document.querySelectorAll('#lpn_ff_report th.lpn-ff-tierhead')), dv = Array.from(document.querySelectorAll('#lpn_ff_report .lpn-ff-divider'));
				const cs = (e) => getComputedStyle(e), box = (e) => { const r = e.getBoundingClientRect(); return [Math.round(r.width), Math.round(r.height)]; };
				const bodyCell = document.querySelector('#lpn_ff_report tbody td.lpn-ff-divider');
				const plain = document.querySelector('#lpn_ff_report tbody td');
				return { n: tiers.length, boxes: tiers.map(box), bg: tiers.map((e) => cs(e).backgroundColor), plainBg: cs(plain).backgroundColor,
					rule: tiers.map((e) => cs(e).borderBottomWidth + ' ' + cs(e).borderBottomStyle), align: tiers.map((e) => cs(e).textAlign),
					dvHead: dv.filter((e) => e.tagName === 'TH').length, dvBody: dv.filter((e) => e.tagName === 'TD').length,
					dvWidth: dv.map((e) => cs(e).borderLeftWidth + ' ' + cs(e).borderLeftStyle).filter((v, i, x) => x.indexOf(v) === i), bodyBox: bodyCell ? box(bodyCell) : null };
			});
			ok(theme + ': both groups are drawn with a width and a height', g.n === 2 && g.boxes.every((b) => b[0] > 0 && b[1] > 0), JSON.stringify(g.boxes));
			ok(theme + ': the group row is tinted, apart from the body (' + g.bg[0] + ')', g.bg.every((c) => c !== 'rgba(0, 0, 0, 0)' && c !== g.plainBg), g.bg.join(' / ') + ' vs ' + g.plainBg);
			ok(theme + ': a 2 px rule under the span, heads centred', g.rule.every((r) => r === '2px solid') && g.align.every((x) => x === 'center'), g.rule.join(' / '));
			ok(theme + ': the divider is 2 px on the heads and on every body row', g.dvHead >= 2 && g.dvBody >= 92 && g.dvWidth.length === 1 && g.dvWidth[0] === '2px solid' && g.bodyBox && g.bodyBox[0] > 0, JSON.stringify([g.dvHead, g.dvBody, g.dvWidth]));
		}
		await P.evaluate(() => document.documentElement.removeAttribute('data-theme'));

		console.log('\n4. The button and the table at phone width');
		const label = await lg('lpn_report_copy_html');
		const btnText = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_box button')).map((b) => b.textContent.trim()));
		ok('the report box has a "' + label + '" button, and it reads Copy table', label === 'Copy table' && btnText.indexOf('Copy table') >= 0 && btnText.indexOf('Copy HTML') < 0, btnText.join('|'));
		await P.setViewportSize({ width: 390, height: 800 });
		await a.settle(400);
		const ph = await P.evaluate(() => { const w = document.querySelector('#lpn_ff_report .lpn-ff-tablewrap'); return w ? [getComputedStyle(w).overflowX, w.clientWidth <= window.innerWidth] : null; });
		ok('at phone width the table scrolls inside its own box and not the page', !!ph && ph[0] === 'auto' && ph[1], JSON.stringify(ph));
		ok('no uncaught page errors', a.errors.length === 0, a.errors.slice(0, 2).join(' | '));
		await a.close();
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log(fails ? '\nFAILED: ' + fails : '\nfireflow-groups-browser-harness: all ok');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
