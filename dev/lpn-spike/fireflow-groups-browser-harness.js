// FIRE FLOW RESULTS TABLE: THREE BANDS (Fire flow, System effect at fire flow, Summary), TWO DIVIDERS, TOM'S HEADINGS.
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

		console.log('\n2. The head and the rows');
		const shape = await P.evaluate(() => {
			const t = document.querySelector('#lpn_ff_report table.lpn-ff-table'), rows = Array.from(t.querySelectorAll('thead tr'));
			const txt = (th) => th.textContent.replace(/\s*\?$/, '').trim().replace(/\s*\([^)]*\)$/, '');
			return { n: rows.length, tier: Array.from(rows[0].children).map((th) => [txt(th), th.colSpan]),
				mid: Array.from(rows[1].children).map((th) => [txt(th), th.colSpan, th.rowSpan]),
				cells: Array.from(t.querySelectorAll('tbody tr')).map((r) => Array.from(r.children).reduce((n, c) => n + c.colSpan, 0)),
				notes: Array.from(document.querySelectorAll('#lpn_ff_report p.lpn-ff-note')).map((p) => p.textContent.trim()) };
		});
		const gF = await lg('lpn_alt_cat_fireflow'), gS = await lg('lpn_ff_band_system'), gU = await lg('lpn_ff_band_summary');
		ok('two head rows', shape.n === 2, String(shape.n));
		ok('the band row holds "' + gF + '" over 6 columns, "' + gS + '" over 6 and "' + gU + '" over 4', JSON.stringify(shape.tier) === JSON.stringify([[gF, 6], [gS, 6], [gU, 4]]), JSON.stringify(shape.tier));
		ok('the head spans as many columns as every body row does (16, spanned cells counted)', shape.cells.every((n) => n === 16) && shape.tier.reduce((n, x) => n + x[1], 0) === 16, JSON.stringify(Array.from(new Set(shape.cells))));
		const midNames = shape.mid.map((x) => x[0]);
		const want = [];
		for (const k of ['lpn_ff_col_test', 'lpn_ff_col_static', 'lpn_ff_col_minp', 'lpn_ff_col_availmin', 'lpn_ff_required', 'lpn_ff_col_passfail', 'lpn_ff_col_syslow', 'lpn_ff_col_syslow_at',
			'lpn_ff_col_others_fail', 'lpn_ff_col_sysvel', 'lpn_ff_col_sysvel_at', 'lpn_ff_col_others_fail', 'lpn_ff_col_nofail', 'lpn_ff_col_limit', 'lpn_ff_col_solves', 'lpn_ff_col_failmodes']) { want.push(await lg(k)); }
		ok('the headings are Tom\'s, in his order', JSON.stringify(midNames) === JSON.stringify(want), JSON.stringify(midNames));
		const tipKeys = ['test', 'static', 'minp', 'availmin', 'passfail', 'syslow', 'syslow_at', 'syslow_fail', 'sysvel', 'sysvel_at', 'sysvel_fail', 'nofail', 'limit', 'solves', 'failmodes'];
		const tips = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_report thead tr:nth-child(2) th')).map((th) => (th.querySelector('.ec-help') || {}).title || th.title || ''));
		const wantTips = [];
		for (const k of tipKeys) { wantTips.push(await lg('lpn_ff_col_' + k + (k === 'static' ? '' : '') + '_tip')); }
		wantTips.splice(4, 0, await lg('lpn_ff_required_tip'));
		ok('every heading shows a ? with its own tip', tips.length === 16 && tips.every((t, i) => t && t === wantTips[i]), tips.map((t) => t.slice(0, 20)).join(' | '));
		ok('the Highest flow with no system failures tip never says Available flow', !/available flow/i.test(tips[12]), tips[12]);
		ok('there is no line about the run under the table, Runs being a column', !shape.notes.some((p) => /solved the whole network/.test(p)), shape.notes.join(' | ').slice(0, 200));
		const arias = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_report thead tr:nth-child(2) th .lpn-ff-sortarrow')).map((b) => b.getAttribute('aria-label')));
		ok('the sixteen sort buttons have distinct names, the two How many others fail? told apart by their neighbours', arias.length === 16 && new Set(arias).size === 16 && /Lowest system pressure/.test(arias[8]) && /Highest system velocity/.test(arias[11]), arias.slice(8, 12).join(' | '));
		const nf = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_report tbody tr')).map((tr) => [tr.children[0].textContent.trim(), tr.children[3].textContent.trim(), tr.children[12].textContent.trim()]));
		const geq = nf.filter((x) => x[2].indexOf('\u2265') === 0);
		ok('where nothing fails up to the junction\'s own available flow the cell reads \u2265 and that flow, never a dash', geq.length > 0 && geq.every((x) => x[2] === '\u2265 ' + x[1]) && nf.every((x) => x[2] !== '\u2013' || x[1] === '\u2013' || /Static failed/.test(x[1])), JSON.stringify(geq.slice(0, 3)));
		console.log('   first \u2265 rows: ' + JSON.stringify(geq.slice(0, 4)));
		const nfIdx = nf.findIndex((x) => x[0].replace(/^\D*/, '') === '139');
		console.log('   N139 Highest flow with no system failures: ' + JSON.stringify(nf[nfIdx]));
		const verdict = await P.evaluate(() => { const c = document.querySelector('#lpn_ff_report tbody tr td:nth-child(6)'); return [c.textContent.trim(), (c.querySelector('[title]') || c).title]; });
		ok('the verdict leads with a mark and the whole cell is the tip target', /^[\u2713\u26A0] /.test(verdict[0]) && verdict[1].length > 20, JSON.stringify(verdict));
		const rowOf = (id) => P.evaluate((i) => { const r = Array.from(document.querySelectorAll('#lpn_ff_report tbody tr')).find((tr) => tr.firstElementChild.textContent.trim().replace(/^\D*/, '') === i); return r ? Array.from(r.children).map((c) => c.textContent.trim()) : null; }, id);
		for (const id of ['143', '139', '60', '10']) { console.log('   N' + id + ': ' + JSON.stringify(await rowOf(id))); }
		const n60 = await rowOf('60'), n10 = await rowOf('10');
		ok('N60: pressure count reads a dash (not a blank) and one pipe runs over the velocity limit', n60 && n60[8] === '\u2013' && n60[11] === '1' && n60[13] === 'Velocity', JSON.stringify(n60));
		ok('N10 (already below the limit with no fire drawn) fails its own test', n10 && n10[5] === '\u26A0 Fail', JSON.stringify(n10));
		const passIdx = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_report tbody tr')).map((tr) => [tr.children[5].textContent.trim(), tr.children[15].textContent.trim()]));
		ok('Pass/Fail agrees with Failure modes on every row: Fail exactly when the modes name Fire flow',
			passIdx.every((x) => (x[0] === '\u26A0 Fail') === /^Fire flow/.test(x[1])), JSON.stringify(passIdx.filter((x) => (x[0] === '\u26A0 Fail') !== /^Fire flow/.test(x[1])).slice(0, 3)));

		console.log('\n3. The group row and the divider, in each theme');
		for (const theme of ['light', 'dark', 'hc', 'desktop']) {
			await P.evaluate((t) => document.documentElement.setAttribute('data-theme', t), theme);
			await a.settle(200);
			const g = await P.evaluate(() => {
				const tiers = Array.from(document.querySelectorAll('#lpn_ff_report th.lpn-ff-tierhead')), dv = Array.from(document.querySelectorAll('#lpn_ff_report .lpn-ff-divider'));
				const cs = (e) => getComputedStyle(e), box = (e) => { const r = e.getBoundingClientRect(); return [Math.round(r.width), Math.round(r.height)]; };
				const bodyCell = document.querySelector('#lpn_ff_report tbody td.lpn-ff-divider');
				const plain = document.querySelector('#lpn_ff_report tbody td');
				return { rows: document.querySelectorAll('#lpn_ff_report tbody tr').length, n: tiers.length, boxes: tiers.map(box), bg: tiers.map((e) => cs(e).backgroundColor), plainBg: cs(plain).backgroundColor,
					rule: tiers.map((e) => cs(e).borderBottomWidth + ' ' + cs(e).borderBottomStyle), align: tiers.map((e) => cs(e).textAlign),
					dvHead: dv.filter((e) => e.tagName === 'TH').length, dvBody: dv.filter((e) => e.tagName === 'TD').length,
					dvWidth: dv.map((e) => cs(e).borderLeftWidth + ' ' + cs(e).borderLeftStyle).filter((v, i, x) => x.indexOf(v) === i), bodyBox: bodyCell ? box(bodyCell) : null };
			});
			ok(theme + ': the three bands are drawn with a width and a height', g.n === 3 && g.boxes.every((b) => b[0] > 0 && b[1] > 0), JSON.stringify(g.boxes));
			ok(theme + ': the group row is tinted, apart from the body (' + g.bg[0] + ')', g.bg.every((c) => c !== 'rgba(0, 0, 0, 0)' && c !== g.plainBg), g.bg.join(' / ') + ' vs ' + g.plainBg);
			ok(theme + ': a 2 px rule under the span, heads centred', g.rule.every((r) => r === '2px solid') && g.align.every((x) => x === 'center'), g.rule.join(' / '));
			ok(theme + ': the dividers (two) are 2 px on the band and heading cells and on every body row', g.dvHead === 4 && g.dvBody === 2 * g.rows && g.dvWidth.length === 1 && g.dvWidth[0] === '2px solid' && g.bodyBox && g.bodyBox[0] > 0, JSON.stringify([g.dvHead, g.dvBody, g.dvWidth]));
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
