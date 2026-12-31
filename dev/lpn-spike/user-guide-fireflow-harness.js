// THE GUIDE'S FIRE FLOW ANALYSIS CHAPTER (Task 785).
//   node dev/lpn-spike/user-guide-fireflow-harness.js   (takes the browser lock itself)
//
// Real Chromium on Net1:
//   1. Every interface name the chapter quotes is the language file's own.
//   2. The entry has the box's paragraphs and the chapter's four terms.
//   3. The example is performed: Analyze, Fire flow analysis, Run, with the box as it opens; the table
//      and the summary hold the chapter's numbers, cell for cell, and the 184 solves.
//   4. The columns are the ones the chapter lists, in its order; a dash stands where there is no
//      number; the circles are outlined by result with different dash patterns; Selected junctions
//      tests only the selection and counts what else is selected.
//   5. A page in another language renders the same terms.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const path = require('path');
const L = require('./user-guide-chapter-lib.js');
const { U, ok, enString, esString, plain, checkQuotes, openGuide, entry, finish } = L;
const NAME = 'user-guide-fireflow-harness';
U.takeBrowserLock(NAME, 'EC_UGFF_LOCKED');

const TERMS = ['lpn_guide_ff_asks_term', 'lpn_guide_ff_result_term', 'lpn_guide_ff_marks_term', 'lpn_dur_option', 'lpn_guide_scn_example_term'];
// The headings row, in the chapter's order (the band row above it is not listed here).
const COLS = ['lpn_ff_col_test', 'lpn_ff_col_static', 'lpn_ff_col_minp', 'lpn_ff_col_availmin', 'lpn_ff_required', 'lpn_ff_col_passfail', 'lpn_ff_col_syslow', 'lpn_ff_col_syslow_at', 'lpn_ff_col_others_fail', 'lpn_ff_col_sysvel', 'lpn_ff_col_sysvel_at', 'lpn_ff_col_others_fail', 'lpn_ff_col_nofail', 'lpn_ff_col_limit', 'lpn_ff_col_solves', 'lpn_ff_col_failmodes'];
async function main() {
	const env = require(path.join(L.REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { chromium } = require(path.join(L.REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	console.log('\n1. Every interface name the chapter quotes is the language file\'s');
	checkQuotes({
		lpn_guide_ff_asks_def: ['lpn_ff_required', 'lpn_ff_minpressure', 'lpn_ff_maxvelocity', 'lpn_ff_design_off'],
		lpn_guide_ff_result_def: ['lpn_alt_cat_fireflow', 'lpn_ff_col_test', 'lpn_ff_col_static', 'lpn_ff_col_minp', 'lpn_ff_residual', 'lpn_ff_col_availmin', 'lpn_ff_required', 'lpn_ff_col_passfail', 'lpn_ff_band_system', 'lpn_ff_col_syslow', 'lpn_ff_col_syslow_at', 'lpn_ff_col_others_fail', 'lpn_ff_minpressure', 'lpn_ff_col_sysvel', 'lpn_ff_col_sysvel_at', 'lpn_ff_col_others_fail', 'lpn_ff_maxvelocity', 'lpn_ff_band_summary', 'lpn_ff_col_nofail', 'lpn_ff_col_limit', 'lpn_ff_col_solves', 'lpn_ff_col_failmodes', 'lpn_ff_mode_none', 'lpn_alt_cat_fireflow', 'lpn_ff_mode_system'],
		lpn_guide_ff_marks_def: ['lpn_ff_selected', 'lpn_ff_stop'],
		lpn_guide_ff_dur_def: ['lpn_dur_option', 'lpn_when', 'lpn_ff_required', 'lpn_dur_start', 'lpn_dur_length', 'lpn_ff_residual'],
		lpn_guide_ff_example_def: ['lpn_menu_project', 'lpn_analyze_menu', 'lpn_ff_calculate', 'lpn_ff_col_solves']
	});
	ok('the example names the menu row without its ellipsis', plain(enString('lpn_guide_ff_example_def')).indexOf(enString('lpn_ff_menu').replace(/…$/, '')) >= 0);
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium found. SKIPPING.'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const ctx = await U.openNet1(browser, NAME);
		const { a, P } = ctx;
		const T = async (k) => { try { return await U.lang(ctx, k); } catch (e) { return enString(k); } };
		const settle = (ms) => a.settle(ms || 500);
		await openGuide(a);
		console.log('\n2. The entry');
		const en = await entry(P, 'lpn_ff_box');
		ok('the entry holds the chapter\'s five terms after the box\'s paragraphs', !!en && TERMS.every((k, i) => en.dts[i] === enString(k)) && en.paras >= 3, en && JSON.stringify(en.dts));
		ok('the entry\'s help text describes the reporting step choices (its own paragraph, whole)', await P.evaluate((t) => document.body.innerText.replace(/\s+/g, ' ').indexOf(t.replace(/\s+/g, ' ')) >= 0, enString('lpn_ff_intro').split(/\\n\\n|\n\n/)[1]));
		await P.evaluate(() => document.getElementById('lpn_hotkeys_close').dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })));
		await settle(400);

		console.log('\n3. The example');
		await a.menuClickSub(await T('lpn_analyze_menu'), await T('lpn_ff_menu'), 'project');
		await settle(1000);
		const ctl = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_ff_controls select')).map((s) => ({ v: s.value, t: s.options[s.selectedIndex].textContent })));
		ok('the box opens with All junctions and a design check scope that is not None', ctl[0].t === enString('lpn_ff_all') && ctl[1].t !== enString('lpn_ff_design_off'), JSON.stringify(ctl));
		const clickRun = () => P.evaluate((t) => { Array.from(document.querySelectorAll('#lpn_ff_box button')).filter((x) => x.textContent.trim() === t)[0].click(); }, enString('lpn_ff_calculate'));
		const waitTable = async () => { await a.waitFor(() => P.evaluate(() => !!document.querySelector('#lpn_ff_report table')), 'ff table', 120000); await settle(1200); };
		await clickRun();
		await waitTable();
		// The head is two rows: the three bands, and the headings.
		// `head` is the headings row (the chapter's column list); `start` is each one's first column in the body rows' cells.
		const rep = await P.evaluate(() => ({ head: Array.from(document.querySelectorAll('#lpn_ff_report table thead tr:nth-child(2) th')).map((t) => t.textContent.trim().replace(/ \?$/, '').replace(/\s*\([^)]*\)$/, '')),
			start: (() => { let c = 0; return Array.from(document.querySelectorAll('#lpn_ff_report table thead tr:nth-child(2) th')).map((t) => { const at = c; c += t.colSpan || 1; return at; }); })(),
			subs: Array.from(document.querySelectorAll('#lpn_ff_report table thead tr:nth-child(3) th')).map((t) => t.textContent.trim()), bands: Array.from(document.querySelectorAll('#lpn_ff_report table thead tr:nth-child(1) th')).map((t) => t.textContent.trim()), rows: Array.from(document.querySelectorAll('#lpn_ff_report table tbody tr')).map((r) => Array.from(r.cells).map((c) => c.textContent.trim())), text: document.getElementById('lpn_ff_report').innerText.replace(/\s+/g, ' ') }));
		const ex = plain(enString('lpn_guide_ff_example_def'));
		const byJ = {}; rep.rows.forEach((r) => { byJ[r[0]] = r; });
		const idx = {}; COLS.forEach((k, i) => { if (idx[k] === undefined) { idx[k] = rep.start[i]; } });   // by position: two headings read How many others fail?
		ok('nine junctions were tested', rep.rows.length === 9, String(rep.rows.length));
		const n32 = byJ.N32, n31 = byJ.N31, n12 = byJ.N12, at = (r, k) => r[idx[k]];
		ok('Junction N32: static ' + at(n32, 'lpn_ff_col_static') + ', required ' + at(n32, 'lpn_ff_required') + ', available ' + at(n32, 'lpn_ff_col_availmin') + ', failing the fire flow',
			[at(n32, 'lpn_ff_col_static'), at(n32, 'lpn_ff_required'), at(n32, 'lpn_ff_col_availmin')].every((v) => ex.indexOf(v) >= 0) && at(n32, 'lpn_ff_col_passfail') === enString('lpn_ff_fail') && at(n32, 'lpn_ff_col_failmodes') === enString('lpn_alt_cat_fireflow'), JSON.stringify(n32));
		ok('Junction N31 delivers ' + at(n31, 'lpn_ff_col_availmin') + ' and N12 ' + at(n12, 'lpn_ff_col_availmin'), ex.indexOf(at(n31, 'lpn_ff_col_availmin')) >= 0 && ex.indexOf(at(n12, 'lpn_ff_col_availmin').replace(/^.* (\d+)$/, '$1 gpm')) >= 0 && at(n12, 'lpn_ff_col_availmin').indexOf('10000') >= 0, JSON.stringify([n31, n12]));
		const runsSum = rep.rows.reduce((n, r) => n + (parseInt(at(r, 'lpn_ff_col_solves'), 10) || 0), 0);
		ok('the Runs column adds up to 184 solves of the whole network, and the chapter says so', runsSum === 184 && ex.indexOf('184 solves') >= 0, String(runsSum));
		ok('the summary counts eight passed and one failed, as the chapter says (eight of the nine pass; N32 fails)', rep.text.indexOf(enString('lpn_ff_summary').replace('{clean}', '8').replace('{fire}', '1').replace('{design}', '0')) >= 0 && ex.indexOf('Eight of') >= 0);
		ok('the time step shown is 0:00, as the chapter says', /Time step: 0:00/.test(rep.text) && ex.indexOf('0:00') >= 0);

		console.log('\n4. Columns, rings, and the selection');
		ok('the columns are the ones the chapter lists, in its order', JSON.stringify(rep.head) === JSON.stringify(await Promise.all(COLS.map(T))), JSON.stringify(rep.head));
		ok('...and there are no sub-headings, and the chapter names three bands', rep.subs.length === 0 && rep.bands.length === 3, JSON.stringify([rep.subs, rep.bands]));
		const dashes = await P.evaluate(() => {
			const q = (c) => { const e = document.querySelector('#lpn_canvas circle.' + c); return e ? getComputedStyle(e).strokeDasharray : null; };
			return { pass: q('lpn-ff-pass'), fail: q('lpn-ff-fail'), nPass: document.querySelectorAll('#lpn_canvas .lpn-ff-pass').length, nFail: document.querySelectorAll('#lpn_canvas .lpn-ff-fail').length };
		});
		ok('eight junctions are outlined as passed and one as failed, with different dash patterns', dashes.nPass === 8 && dashes.nFail === 1 && dashes.pass !== dashes.fail, JSON.stringify(dashes));
		await P.evaluate((t) => { Array.from(document.querySelectorAll('#lpn_ff_box button')).filter((x) => x.textContent.trim() === t)[0].click(); }, enString('lpn_ff_clear'));
		await settle(500);
		ok('Clear rings removes the outlines', (await P.evaluate(() => document.querySelectorAll('#lpn_canvas [class*="lpn-ff-"]').length)) === 0);
		// Selected junctions: one junction and one pipe.
		const pt = (kind, id) => P.evaluate(([k, i]) => { const all = Array.from(document.querySelectorAll('#lpn_canvas [data-' + k + '="' + i + '"]')); const e = all.filter((x) => x.tagName === 'circle' && x.getBoundingClientRect().width > 0)[0] || all.filter((x) => x.classList.contains('lpn-link-hit') && (x.getBoundingClientRect().width > 0 || x.getBoundingClientRect().height > 0))[0] || all.filter((x) => x.getBoundingClientRect().width > 0)[0]; const r = e.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2 }; }, [kind, id]);
		await P.evaluate(() => document.getElementById('lpn_ff_close').dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })));
		await settle(400);
		const j = await pt('node', '31'), l = await pt('link', '121');
		await P.mouse.click(j.x, j.y);
		await settle(800);
		await P.keyboard.down('Shift'); await P.mouse.click(l.x, l.y); await P.keyboard.up('Shift');
		await settle(900);
		await a.menuClickSub(await T('lpn_analyze_menu'), await T('lpn_ff_menu'), 'project');
		await settle(900);
		await P.evaluate((t) => { const s = document.querySelector('#lpn_ff_controls select'); s.value = Array.from(s.options).filter((o) => o.textContent === t)[0].value; s.dispatchEvent(new Event('change', { bubbles: true })); }, enString('lpn_ff_selected'));
		await settle(300);
		await clickRun();
		await waitTable();
		await P.evaluate(() => document.getElementById('lpn_msglog_btn').click());
		await settle(500);
		const skipNote = await P.evaluate(() => document.getElementById('lpn_msglog_panel').innerText.replace(/\s+/g, ' '));
		const rows2 = await P.evaluate(() => document.querySelectorAll('#lpn_ff_report table tbody tr').length);
		ok('Selected junctions tests the one junction selected', rows2 === 1, String(rows2));
		ok('...and the selected pipe is counted and not tested', skipNote.indexOf(enString('lpn_ff_skipped').replace('{n}', '1')) >= 0, skipNote.slice(0, 300));
		ok('no page errors (English)', a.errors.length === 0, a.errors.slice(0, 2).join(' | '));
		await a.context.close().catch(() => {});

		console.log('\n5. Another language');
		const { Session } = require(path.join(L.REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
		const b = await Session.open(browser, NAME + '-es', { locale: 'es', viewport: { width: 1400, height: 900 } });
		await b.page.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
		await b.goto('Looped-Network.php?lang=es');
		await b.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await b.openExampleCard(await b.lang('lpn_ex_net1_title'));
		await b.settle(1200);
		await openGuide(b);
		const es = await entry(b.page, 'lpn_ff_box');
		ok('the Spanish page shows the four terms', !!es && TERMS.every((k, i) => es.dts[i] === esString(k)), es && JSON.stringify(es.dts));
		ok('no page errors (Spanish)', b.errors.length === 0, b.errors.slice(0, 2).join(' | '));
		await b.context.close().catch(() => {});
	} catch (e) {
		console.error(e && e.stack || e);
		ok('the harness ran to the end', false, String(e && e.message));
	} finally {
		await browser.close().catch(() => {});
		env.stopServer();
	}
	process.exit(finish(NAME));
}
main();
