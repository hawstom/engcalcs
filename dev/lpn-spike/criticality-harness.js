// CRITICALITY ANALYSIS -- break each asset in turn and report what the system loses. Tom,
// 2026-09-30: *"Criticality analysis: This sounds like a fun report to build. Break each asset and
// report."* Run with:
//   node dev/lpn-spike/criticality-harness.js
//
// On Net1 (examples/Net1.lwn), through the page's own Run path:
//   1. As shipped, Net1 is fully looped: breaking any pipe cuts nothing off.
//   2. With pipe 122 taken out of the network first, pipe 31 is the only way to junction 32:
//      breaking it reports 32 cut off with its demand, and 121 cuts off 31 and 32 with both.
//      Rows are sorted by severity, the asset ID is a go-to link, and the project is unchanged.
//   3. A case whose solve fails is a row saying so, never an abort.
//   4. Selected with nothing selected says so and runs nothing; Selected breaks only the selection.
//   5. Below minimum: rows name the junctions pushed under the minimum, and never one that was
//      already under it with nothing broken.
//   6. A closed pipe is no path; a junction already cut off is nobody's fault.
//   7. Fire flow's Clear rings leaves this report alone; the two analyses never run at once.
//   8. Severity order and row tints: fire flow's four tiers and its own row classes -- demand not
//      served, or any junction left with no source, red (lpn-ff-fail), below minimum, or only an inflow cut off, orange
//      (lpn-ff-design), no answer grey (lpn-ff-error), nothing lost untinted -- most severe first.
//
// Mutations this must catch (Perry, 2026-09-30): the already-below exclusion removed; closed pipes
// treated as open; already-unreachable junctions counted; the minimum forced to 0; Clear rings
// clearing this report.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const fs = require('fs');
const path = require('path');
const { byId, loadLoopedNetwork, setUnitSet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
const PC = global.EngCalcs.pageConfig;
const ROOT = path.join(__dirname, '..', '..') + '/';

const L = loadLoopedNetwork(
	EXAMPLE_EXPORTS +
	"\t\tgetDoc: function () { return doc; },\n" +
	"\t\tidPrefix: function (g) { return labelPrefixFor(g, 'id'); },\n" +
	"\t\trunSolve: runSolve, openBox: openCriticalityBox, wireBox: wireCriticalityBox,\n" +
	"\t\trunCrit: runCriticality, run: function () { return critRun; },\n" +
	"\t\tmoreLine: ffMoreLine,\n" +
	"\t\tsetScope: function (v) { critAsk.scope = v; },\n" +
	"\t\tsetSkipDead: function (v) { critAsk.skipDeadEnds = v; },\n" +
	"\t\tdocGuard: function () { return critDocGuard; },\n" +
	"\t\tsetOutage: function (v) { critAsk.outageHours = v; }, getOutage: function () { return critAsk.outageHours; }, closeBox: closeCriticalityBox,\n" +
	"\t\tminPressureText: function () { return critFireFlowAsk().minPressure; },\n" +
	"\t\tsetMin: function (t) { critFireFlowAsk().minPressure = t; },\n" +
	"\t\tpressures: function () { var m = assembleModel(), r = EngCalcs.lpnSolve(m, {}), o = {};\n" +
	"\t\t\tObject.keys(r.pressures || {}).forEach(function (k) { o[k] = +toDisplay(r.pressures[k], 'lpn_u_pressure').toFixed(1); }); return o; },\n" +
	"\t\tsetInactive: function (id, on) { setProp(linkById(id), 'active', on === true ? true : false); },\n" +
	"\t\tsetStatus: function (id, st) { setProp(linkById(id), 'status', st); },\n" +
	"\t\tfakeFfRun: function () { fireFlowRun = { byId: {}, results: [] }; },\n" +
	"\t\tclearRings: function () { clearFireFlowRun(true); },\n" +
	"\t\trunFf: runFireFlowSweep, ffBusy: function () { return fireFlowBusy; }, critBusy: function () { return critBusy; },\n" +
	"\t\tffRun: function () { return fireFlowRun; },\n" +
	"\t\tsetSelectionList: setSelectionList, clearSel: clearSelection,\n" +
	"\t\tnotice: function () { var n = document.getElementById('lpn_map_notice'); return n ? n.textContent : ''; },\n" +
	"\t\tswapEngine: function (f) { var was = EngCalcs.lpnSolve, wasE = EngCalcs.lpnSolveEpanet;\n" +
	"\t\t\tEngCalcs.lpnSolve = f(was); EngCalcs.lpnSolveEpanet = null; return function () { EngCalcs.lpnSolve = was; EngCalcs.lpnSolveEpanet = wasE; }; },\n" +
	"\t\treset: function () { doc = { nodes: [], links: [], labels: [] };\n" +
	"\t\t\tnodeEls = {}; linkEls = {}; labelEls = {}; incidentLinks = {}; labelsByAnchor = {};\n" +
	"\t\t\tnextId = { J: 1, R: 1, L: 1, P: 1, T: 1 };\n" +
	"\t\t\tsettings = defaultSettings(); seedDefaultInputs();\n" +
	"\t\t\tsvg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); }\n"
);

let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}
function kids(n) { return (n && (n.childNodes || n.children)) || []; }
function isTag(n, t) { return String(n && (n.tagName || n._tag)).toLowerCase() === t; }
function text(n) {
	if (!n) { return ''; }
	if (n.nodeType === 3 || n._text !== undefined && !kids(n).length) { return String(n.textContent || n._text || ''); }
	const k = kids(n);
	return k.length ? k.map(text).join('') : String(n.textContent || '');
}
function rows(el) {
	const out = [];
	(function walk(x) {
		if (!x) { return; }
		if (isTag(x, 'tr')) { const tds = kids(x).filter((c) => isTag(c, 'td')); if (tds.length) { out.push(tds); } return; }
		kids(x).forEach(walk);
	})(el);
	return out;
}
function trs(el) {
	const out = [];
	(function walk(x) {
		if (!x) { return; }
		if (isTag(x, 'tr')) { if (kids(x).some((c) => isTag(c, 'td'))) { out.push(x); } return; }
		kids(x).forEach(walk);
	})(el);
	return out;
}
function rowTint(tr) { return (String(tr.className || '').match(/lpn-ff-(fail|design|error|none)/) || [])[1] || ''; }
// The page prints an id as labelPrefixFor(group, 'id') + id (the shipped examples state N and L);
// the checks below compare the bare id, so strip exactly the prefix the page applies.
function bare(group, t) { const p = L.idPrefix(group); t = String(t); return p && t.indexOf(p) === 0 ? t.slice(p.length) : t; }
function bareText(group, b) { return bare(group, b.textContent); }
function rowId(tr) { const b = gotoIn(kids(tr)[0])[0]; return b ? bareText('link', b) : ''; }
function gotoIn(el) {
	const out = [];
	(function walk(x) {
		if (!x) { return; }
		if (isTag(x, 'button') && String(x.className || '').indexOf('lpn-ff-goto') >= 0) { out.push(x); }
		kids(x).forEach(walk);
	})(el);
	return out;
}
const GPM = 3.785411784e-3 / 60;

function openNet1() {
	L.reset();
	const saved = L.acceptImportedText(fs.readFileSync(ROOT + 'dev/water-network-examples/Net1.lwn', 'utf8'));
	if (!saved) { throw new Error('Net1.lwn did not open'); }
	L.applySaved(saved);
	L.buildDom();
	L.applyMethodUI();
	L.wireBox();
	L.runSolve();
	L.openBox();
}

(async function () {
	setUnitSet('us');

	console.log('--- 1. Net1 as shipped is looped: no link cuts anything off ---');
	openNet1();
	let before = JSON.stringify(L.getDoc());
	L.setScope('all');
	await L.runCrit();
	let set = L.run();
	ok('a run happened', !!set && set.ok, set && JSON.stringify({ ok: set.ok, code: set.code }));
	ok('every link was broken: 12 pipes and the pump', !!set && set.results.length === 13 &&
		set.results.filter((r) => r.type === 'pipe').length === 12 && !!set.byId['9'], set && set.results.length);
	ok('no link cuts off a junction', !!set && set.results.every((r) => r.cutOff && r.cutOff.length === 0),
		set && JSON.stringify(set.results.filter((r) => r.cutOff && r.cutOff.length).map((r) => r.id)));
	const r111 = set && set.byId['111'];
	ok('looped pipe 111: nothing cut off, no demand lost', !!r111 && r111.cutOff.length === 0 && r111.unserved === 0,
		JSON.stringify(r111));
	ok('the minimum pressure is fire flow\'s own, as the box shows it', L.minPressureText() === '20', L.minPressureText());
	ok('the document is unchanged', JSON.stringify(L.getDoc()) === before && L.docGuard());

	console.log('\n--- 5. Below minimum, at 113 psi (junction 32 sits at about 111 psi intact) ---');
	L.setMin('113');
	await L.runCrit();
	set = L.run();
	ok('the run used the box\'s minimum', !!set && Math.abs(set.minPressure / global.EngCalcs.lpnFireFlowPsiToHead(1) - 113) < 1e-6,
		set && set.minPressure);
	ok('exactly one junction is already below it with nothing broken', !!set && set.baselineBelow === 1, set && set.baselineBelow);
	const below = (id) => (set.byId[id].below || []).map((b) => b.id).sort().join();
	ok('breaking 111 drops 21 and 31 below the minimum', below('111') === '21,31', below('111'));
	ok('breaking 121 drops 31', below('121') === '31', below('121'));
	ok('breaking the pump drops 10 and 11', below('9') === '10,11', below('9'));
	ok('junction 32, already below, is on no row', set.results.every((r) => !(r.below || []).some((b) => b.id === '32')));
	let tr = rows(byId.lpn_crit_report);
	const row111 = tr.filter((r) => gotoIn(r[0])[0] && bareText('link', gotoIn(r[0])[0]) === '111')[0];
	ok('the below-minimum cell names them as links', !!row111 && gotoIn(row111[3]).map((b) => bareText('node', b)).sort().join() === '21,31',
		row111 && text(row111[3]));
	ok('the note says how many were already below', text(byId.lpn_crit_report).indexOf(
		PC.lpn_crit_baseline_below.replace('{n}', '1')) >= 0);
	ok('the summary counts the four links that lose something (9 and 10 leave only the tank)',
		text(byId.lpn_crit_report).indexOf(PC.lpn_crit_summary.replace('{n}', '4').replace('{total}', '13')
			.replace('{pressure}', '113 psi')) >= 0);
	let trEls = trs(byId.lpn_crit_report);
	const tints = trEls.map((t) => rowId(t) + ':' + rowTint(t));
	ok('8. below-minimum rows wear the design tint and follow the fail rows, most junctions first',
		tints.slice(0, 4).sort().join() === '10:fail,111:design,121:design,9:fail' &&
		tints.slice(2, 4).join() === '111:design,121:design' &&
		set.byId['111'].below.length === 2 && set.byId['9'].below.length === 2 && set.byId['121'].below.length === 1,
		tints.join());
	ok('8. the rest are untinted', tints.slice(4).every((x) => /:none$/.test(x)), tints.slice(4).join());
	L.setMin('20');

	console.log('\n--- 2. With 122 out, 31 and 121 isolate junctions ---');
	L.setInactive('122');
	L.runSolve();
	before = JSON.stringify(L.getDoc());
	await L.runCrit();
	set = L.run();
	ok('122 itself is not broken again (it is already out)', !!set && !set.byId['122'] && set.results.length === 12,
		set && set.results.length);
	const r31 = set.byId['31'], r121 = set.byId['121'];
	ok('breaking 31 cuts off junction 32', !!r31 && r31.cutOff.join() === '32', JSON.stringify(r31 && r31.cutOff));
	ok('...with its demand, 100 gpm, not served', !!r31 && Math.abs(r31.unserved / GPM - 100) < 1e-6,
		r31 && r31.unserved / GPM);
	ok('breaking 121 cuts off 31 and 32, 200 gpm', !!r121 && r121.cutOff.slice().sort().join() === '31,32' &&
		Math.abs(r121.unserved / GPM - 200) < 1e-6, JSON.stringify(r121));
	ok('a looped pipe still cuts off nothing', set.byId['111'].cutOff.length === 0);
	ok('the document is unchanged', JSON.stringify(L.getDoc()) === before && L.docGuard());

	tr = rows(byId.lpn_crit_report);
	ok('one row per broken asset', tr.length === 12, tr.length);
	const first = tr[0] && gotoIn(tr[0][0])[0];
	ok('sorted by severity: 121 first, then 31', !!first && bareText('link', first) === '121' &&
		bareText('link', gotoIn(tr[1][0])[0]) === '31', tr.slice(0, 3).map((r) => text(r[0])).join());
	ok('the asset ID is a go-to link', !!first && first.title === PC.lpn_goto_on_map);
	ok('the cut-off cell names the junctions as links (and no supply line: both are already cut off)', gotoIn(tr[0][2]).map((b) => bareText('node', b)).sort().join() === '31,32' &&
		text(tr[0][2]).indexOf(PC.lpn_crit_nosupply) < 0, text(tr[0][2]));
	ok('the demand cell reads in gpm', /^200 gpm$/.test(text(tr[0][1])), text(tr[0][1]));
	trEls = trs(byId.lpn_crit_report);
	ok('8. rows that leave demand unserved wear fire flow\'s fail tint', trEls.slice(0, 2).every((t) => rowTint(t) === 'fail'),
		trEls.slice(0, 3).map((t) => rowId(t) + ':' + rowTint(t)).join());
	ok('8. the two rows that leave only the tank to supply wear fail, then the rest are untinted',
		trEls.slice(2, 4).every((t) => rowTint(t) === 'fail') && trEls.slice(4).every((t) => rowTint(t) === 'none'),
		trEls.slice(2).map((t) => rowId(t) + ':' + rowTint(t)).join());
	const ths = [];
	(function walk(x) { if (!x) { return; } if (isTag(x, 'th')) { ths.push(x); return; } kids(x).forEach(walk); })(byId.lpn_crit_report);
	ok('headings are the page\'s own words', ths.length === 4 && ths.some((t) => String(t.textContent).indexOf(PC.lpn_crit_col_unserved) >= 0));

	console.log('\n--- 3. A case that fails to solve is a row, never an abort ---');
	const restore = L.swapEngine((was) => function (m, o) {
		if (!m.nodes.some((n) => n.id === '32')) { return { ok: false, issues: [{ code: 'test-failure', ids: [] }] }; }
		return was(m, o);
	});
	await L.runCrit();
	restore();
	set = L.run();
	ok('the run finished all 12', !!set && set.ok && set.results.length === 12, set && set.results.length);
	const e31 = set.byId['31'];
	ok('31 is an error row that still knows what it cut off', e31.state === 'error' && e31.cutOff.join() === '32' &&
		Math.abs(e31.unserved / GPM - 100) < 1e-6, JSON.stringify(e31));
	const row31 = rows(byId.lpn_crit_report).filter((r) => gotoIn(r[0])[0] && bareText('link', gotoIn(r[0])[0]) === '31')[0];
	ok('...and its row says the solve failed', !!row31 && text(row31[3]) === PC.lpn_ff_err_solve, row31 && text(row31[3]));
	trEls = trs(byId.lpn_crit_report);
	ok('8. an unsolved row that still lost demand is red, not grey: the loss is known',
		trEls.filter((t) => rowId(t) === '31').map(rowTint).join() === 'fail',
		trEls.map((t) => rowId(t) + ':' + rowTint(t)).join());

	console.log('\n--- 6. A closed pipe is no path; an already cut-off junction is nobody\'s fault ---');
	L.setInactive('122', true);
	L.setStatus('122', 'closed');
	await L.runCrit();
	set = L.run();
	ok('with 122 closed (not removed), breaking 31 still cuts off 32', set.byId['31'].cutOff.join() === '32',
		JSON.stringify(set.byId['31'].cutOff));
	L.setStatus('122', 'open');
	L.setInactive('122');
	L.setInactive('31');
	await L.runCrit();
	set = L.run();
	ok('with 32 already isolated, breaking 121 cuts off only 31', set.byId['121'].cutOff.join() === '31' &&
		Math.abs(set.byId['121'].unserved / GPM - 100) < 1e-6, JSON.stringify(set.byId['121']));
	ok('...and no row blames anyone for 32', set.results.every((r) => (r.cutOff || []).indexOf('32') < 0));
	L.setInactive('31', true);

	console.log('\n--- 7. Fire flow and criticality stay out of each other\'s way ---');
	await L.runCrit();
	const kept7 = L.run();
	L.fakeFfRun();
	L.clearRings();
	ok('fire flow\'s Clear rings leaves the criticality report standing', L.run() === kept7 && rows(byId.lpn_crit_report).length > 0);
	const pc = L.runCrit();
	const ffBefore = L.ffRun();
	L.runFf();
	ok('fire flow refuses while criticality runs', L.critBusy() && !L.ffBusy() && L.ffRun() === ffBefore, String(L.ffBusy()));
	ok('...and says why', L.notice() === PC.lpn_crit_busy, L.notice());
	await pc;
	const pf = L.runFf();
	const critBefore = L.run();
	await L.runCrit();
	ok('criticality refuses while fire flow runs', L.ffBusy() && L.run() === critBefore);
	ok('...and says why', L.notice() === PC.lpn_crit_busy, L.notice());
	await pf;

	console.log('\n--- 4. Selected scope ---');
	L.clearSel();
	L.setScope('selected');
	ok('an earlier All answer is on screen', !!L.run() && rows(byId.lpn_crit_report).length > 0);
	await L.runCrit();
	ok('nothing selected: no run, and the All answer no longer stands as if it answered it', L.run() === null && rows(byId.lpn_crit_report).length === 0);
	ok('...and the notice says so', L.notice() === PC.lpn_crit_no_selection, L.notice());
	ok('...and so does the box (Tom, 2026-10-02)', text(byId.lpn_crit_report) === PC.lpn_crit_no_selection, text(byId.lpn_crit_report));
	L.setSelectionList([{ kind: 'link', id: '31' }, { kind: 'link', id: '9' }, { kind: 'node', id: '32' }]);
	await L.runCrit();
	set = L.run();
	ok('Selected breaks exactly the selected links, pump included', !!set && set.results.map((r) => r.id).sort().join() === '31,9',
		set && set.results.map((r) => r.id).join());
	ok('...and says the node was not broken', L.notice() === PC.lpn_crit_skipped.replace('{n}', '1'), L.notice());

	console.log('\n--- Skip dead ends (122 still out) ---');
	L.setScope('all');
	L.setSkipDead(true);
	await L.runCrit();
	set = L.run();
	ok('checked: 31 and 121 are skipped, the ten looped links run', !!set && set.results.length === 10 &&
		set.skippedDeadEnds.slice().sort().join() === '121,31' && !set.byId['31'] && !set.byId['121'],
		set && (set.results.length + ' / ' + set.skippedDeadEnds.join()));
	ok('...the looped ones are kept', !!set.byId['111'] && set.byId['111'].cutOff.length === 0);
	ok('...and the summary says how many were skipped', text(byId.lpn_crit_report).indexOf(PC.lpn_crit_skipped_dead.replace('{n}', '2')) >= 0);
	L.setSkipDead(false);
	await L.runCrit();
	set = L.run();
	ok('unchecked is unchanged: 12 rows, none skipped', set.results.length === 12 && set.skippedDeadEnds.length === 0 &&
		text(byId.lpn_crit_report).indexOf(PC.lpn_crit_skipped_dead.replace('{n}', '0')) < 0);

	console.log('\n--- 8. Severity order and tiers, on records alone ---');
	const E = global.EngCalcs, S = E.lpnCriticalityStates;
	const recs = [
		{ id: 'n', state: S.NONE, unserved: 0, cutOff: [], below: [] },
		{ id: 'e', state: S.ERROR, unserved: 0, cutOff: [] },
		{ id: 'd1', state: S.IMPACT, unserved: 0, cutOff: [], below: [{ id: 'x' }] },
		{ id: 'f1', state: S.IMPACT, unserved: 1, cutOff: ['a'], below: [] },
		{ id: 'z', state: S.IMPACT, unserved: 0, cutOff: ['q'], starved: 1, below: [] },
		{ id: 'zi', state: S.IMPACT, unserved: 0, cutOff: ['i'], starved: 0, below: [] },
		{ id: 'd3', state: S.IMPACT, unserved: 0, cutOff: [], below: [{ id: 'x' }, { id: 'y' }, { id: 'w' }] },
		{ id: 'fe', state: S.ERROR, unserved: 2, cutOff: ['a', 'b'] },
		{ id: 'f5', state: S.IMPACT, unserved: 5, cutOff: ['a'], below: [{ id: 'x' }] }
	];
	ok('tiers: unserved is fail, even unsolved; a zero-demand cut-off is fail; below or an inflow-only cut-off is design; then error; then none',
		recs.map((r) => r.id + ':' + E.lpnCriticalitySeverity(r)).join() ===
		'n:none,e:error,d1:design,f1:fail,z:fail,zi:design,d3:design,fe:fail,f5:fail',
		recs.map((r) => r.id + ':' + E.lpnCriticalitySeverity(r)).join());
	const ord = E.lpnCriticalityOrder(recs).map((r) => r.id).join();
	ok('order: most demand lost first, then most junctions below, then most cut off, then error, then none',
		ord === 'f5,fe,f1,z,d3,d1,zi,e,n', ord);
	ok('the order is a copy; the run\'s own list is untouched', recs.map((r) => r.id).join() === 'n,e,d1,f1,z,zi,d3,fe,f5');

	console.log('\n--- 8b. A junction left with no source rates fail, whatever the minimum (Tom, 2026-12-19) ---');
	{
		// R - A - B (B a dead end), A - C (C an inflow dead end), A - D (D a consumer dead end), A - E (E zero-demand), and a loop R - F - G - R.
		const node = (id, type, demand) => ({ id, type, demand });
		const nodes = [node('R', 'reservoir'), node('A', 'junction', 0), node('B', 'junction', 0), node('C', 'junction', -5),
			node('D', 'junction', 3), node('F', 'junction', 1), node('G', 'junction', 1)];
		const lk = (id, from, to) => ({ id, from, to, type: 'pipe' });
		const links = [lk('RA', 'R', 'A'), lk('AB', 'A', 'B'), lk('AC', 'A', 'C'), lk('AD', 'A', 'D'),
			lk('RF', 'R', 'F'), lk('FG', 'F', 'G'), lk('GR', 'G', 'R')];
		const sweepIt = async (minP, pressure) => {
			const solve = (m) => ({ ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: pressure }))) });
			return E.lpnCriticalitySweep({ nodes, links }, { solve, links: links.map((l) => l.id), minPressure: minP });
		};
		for (const minP of [0, 20]) {
			const r = await sweepIt(minP, 30);
			const t = (id) => E.lpnCriticalitySeverity(r.byId[id]);
			ok('min ' + minP + ': zero-demand dead end cut off (AB) is fail, nothing unserved', t('AB') === 'fail' && r.byId.AB.unserved === 0, t('AB'));
			ok('min ' + minP + ': consumer cut off (AD) is fail, as before', t('AD') === 'fail' && r.byId.AD.unserved === 3, t('AD'));
			ok('min ' + minP + ': a supply junction cut off (AC) is fail, though nothing else is lost', t('AC') === 'fail' && r.byId.AC.noSupply.join() === 'C' && r.byId.AC.cutOff.join() === 'C', t('AC'));
			ok('min ' + minP + ': a loop leg breaks nothing, none', t('FG') === 'none', t('FG'));
		}
		// A junction in a cut-off group that has the inflow AND a zero-demand junction: the zero-demand one has no source.
		const nodes2 = nodes.concat([node('H', 'junction', 0)]), links2 = links.concat([lk('CH', 'C', 'H')]);
		const r2 = await E.lpnCriticalitySweep({ nodes: nodes2, links: links2 }, { solve: (m) => ({ ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: 30 }))) }), links: ['AC'], minPressure: 0 });
		ok('an inflow cut off with a zero-demand junction behind it is fail', E.lpnCriticalitySeverity(r2.byId.AC) === 'fail', E.lpnCriticalitySeverity(r2.byId.AC));
		// Nothing cut off, one junction below the minimum: still design.
		const r3 = await sweepIt(20, 10);
		ok('nothing cut off, below minimum (baseline excluded) is not fail', E.lpnCriticalitySeverity(r3.byId.FG) === 'none', E.lpnCriticalitySeverity(r3.byId.FG));
		let calls = 0;
		const r4 = await E.lpnCriticalitySweep({ nodes, links }, { solve: (m) => { calls++; return { ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: (calls > 1 && n.id === 'G') ? 10 : 30 }))) }; }, links: ['FG'], minPressure: 20 });
		ok('nothing cut off, G pushed below minimum is design, not fail', r4.byId.FG.cutOff.length === 0 && E.lpnCriticalitySeverity(r4.byId.FG) === 'design', E.lpnCriticalitySeverity(r4.byId.FG) + ' ' + JSON.stringify(r4.byId.FG.below));
	}


	console.log('\n--- 9. A tank is not a source: a loss that leaves only a tank to supply rates fail (Tom, 2026-12-21) ---');
	{
		const node = (id, type, demand) => (type === 'tank' ? { id, type, demand, level: 1, minLevel: 0, diameter: 1 } : { id, type, demand });
		const lk = (id, from, to) => ({ id, from, to, type: 'pipe' });
		// Every link carries 1 m3/s away from a tank, so a tank (0.785 m3 above its minimum) lasts under a second: not 24 hours.
		const solveAll = (m) => ({ ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: 30 }))),
			flows: Object.assign({}, ...m.links.map((l) => ({ [l.id]: m.nodes.some((n) => n.id === l.to && n.type === 'tank') ? -1 : 1 }))) });
		// R - A - B loop (R-A, A-B, B-R), A - T (tank dead end), B - C - D (C, D consumers hanging off B), and a tank-fed zone: T - E - F.
		const nodes = [node('R', 'reservoir'), node('A', 'junction', 1), node('B', 'junction', 1), node('T', 'tank'),
			node('E', 'junction', 2), node('F', 'junction', 0)];
		const links = [lk('RA', 'R', 'A'), lk('AB', 'A', 'B'), lk('BR', 'B', 'R'), lk('AT', 'A', 'T'), lk('TE', 'T', 'E'), lk('EF', 'E', 'F')];
		const r = await E.lpnCriticalitySweep({ nodes, links }, { outageHours: 24, solve: solveAll, links: links.map((l) => l.id), minPressure: 0 });
		const t = (id) => E.lpnCriticalitySeverity(r.byId[id]);
		ok('a pipe in a loop still rates by pressure (none here)', t('AB') === 'none' && !r.byId.AB.noSupply, t('AB'));
		ok('a pipe that feeds only a tank-fed zone fails at the snapshot, though the tank still holds a head (AT); only the consumer is named, never the tank',
			t('AT') === 'fail' && r.byId.AT.noSupply.join() === 'E' && r.byId.AT.cutOff.length === 0, JSON.stringify(r.byId.AT.noSupply));
		ok('...and its demand is not counted unserved (the tank still pushes water at the instant)', r.byId.AT.unserved === 0);
		ok('a pipe cut beyond the tank (TE) is the tank-fed junctions cut off, as before, no supply line', t('TE') === 'fail' && r.byId.TE.noSupply === undefined && r.byId.TE.cutOff.slice().sort().join() === 'E,F');
		// Net2's shape: the supply is a junction with a negative demand, one pipe, and a tank elsewhere.
		const nodes2 = [node('S', 'junction', -10), node('A', 'junction', 3), node('B', 'junction', 4), node('T', 'tank')];
		const links2 = [lk('SA', 'S', 'A'), lk('AB', 'A', 'B'), lk('BT', 'B', 'T'), lk('AT', 'A', 'T')];
		const r2 = await E.lpnCriticalitySweep({ nodes: nodes2, links: links2 }, { outageHours: 24, solve: solveAll, links: links2.map((l) => l.id), minPressure: 0 });
		ok('the supply junction\'s only pipe fails, with the supply reason, and names the supply and the consumers, not the tank',
			E.lpnCriticalitySeverity(r2.byId.SA) === 'fail' && r2.byId.SA.noSupply.slice().sort().join() === 'A,B,S' && r2.byId.SA.unserved === 0,
			JSON.stringify(r2.byId.SA.noSupply));
		ok('a loop leg of the same network (AT) still rates by pressure: A and B keep the supply', E.lpnCriticalitySeverity(r2.byId.AT) === 'none');
		// With no reservoir or supply junction at all, nothing was supplied intact and nobody's loss is blamed.
		const r3 = await E.lpnCriticalitySweep({ nodes: [node('A', 'junction', 1), node('B', 'junction', 1), node('T', 'tank')], links: [lk('AB', 'A', 'B'), lk('BT', 'B', 'T')] },
			{ outageHours: 24, solve: solveAll, links: ['AB'], minPressure: 0 });
		ok('a network with a tank and no reservoir or supply junction blames no pipe for the missing supply', !r3.byId.AB.noSupply, JSON.stringify(r3.byId.AB));
		// An island with a supply junction and consumers but no reservoir or tank had no water intact: a break inside it blames nothing.
		const nodesI = [node('R', 'reservoir'), node('C1', 'junction', 1), node('S', 'junction', -10), node('A', 'junction', 3), node('B', 'junction', 4)];
		const linksI = [lk('RC', 'R', 'C1'), lk('SA', 'S', 'A'), lk('AB', 'A', 'B')];
		const rI = await E.lpnCriticalitySweep({ nodes: nodesI, links: linksI }, { outageHours: 24, solve: solveAll, links: ['AB', 'SA'], minPressure: 0 });
		ok('a break inside an island with no reservoir or tank blames nothing for the supply', !rI.byId.AB.noSupply && !rI.byId.SA.noSupply && E.lpnCriticalitySeverity(rI.byId.AB) !== 'fail',
			JSON.stringify([rI.byId.AB.noSupply, rI.byId.SA.noSupply]));
		// A supply junction found cut off only by the solve (no water there) is a lost supply, listed once.
		const nodesX = [node('R', 'reservoir'), node('A', 'junction', 1), node('B', 'junction', 1), node('C', 'junction', -5)];
		const linksX = [lk('RA', 'R', 'A'), lk('AB', 'A', 'B'), lk('BR', 'B', 'R'), lk('AC', 'A', 'C')];
		const solveX = (m) => ({ ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: (n.id === 'C' && !m.links.some((l) => l.id === 'BR')) ? -2e4 : 30 }))) });
		const rX = await E.lpnCriticalitySweep({ nodes: nodesX, links: linksX }, { outageHours: 24, solve: solveX, links: ['BR'], minPressure: 0 });
		ok('a supply junction the solve finds with no water rates fail, and is listed once', E.lpnCriticalitySeverity(rX.byId.BR) === 'fail' &&
			rX.byId.BR.noSupply.join() === 'C' && rX.byId.BR.noSource.join() === 'C', JSON.stringify(rX.byId.BR));
		// Over a whole run a supply junction cut off still fails; the tank-fed part is still not applied.
		const framesW = [{ t: 0, pressures: { A: 30, B: 30, C: 30 }, converged: true, levels: {}, demands: {} }, { t: 3600, pressures: { A: 30, B: 30, C: 30 }, converged: true, levels: {}, demands: {} }];
		const rW = await E.lpnCriticalitySweep({ nodes: nodesX, links: linksX }, { outageHours: 24, solve: () => ({ ok: true, converged: true, frames: framesW, steps: 2, reportStep: 3600, pressures: {}, stopped: null }), links: ['AC', 'BR'], minPressure: 0 });
		ok('over a whole run, cutting off a supply junction (AC) still rates fail, with the supply listed', E.lpnCriticalitySeverity(rW.byId.AC) === 'fail' && rW.byId.AC.noSupply.join() === 'C', JSON.stringify(rW.byId.AC.noSupply));
		ok('...and a loop leg over a run is not blamed', !rW.byId.BR.noSupply);
		// A run: a tank does supply for a while, the account is `run.emptyAt`, and the rule is not applied.
		const frames = [{ t: 0, pressures: { A: 30, B: 30, E: 30, F: 30 }, converged: true, levels: { T: 5 }, demands: {} },
			{ t: 3600, pressures: { A: 30, B: 30, E: 30, F: 30 }, converged: true, levels: { T: 5 }, demands: {} }];
		const rr = await E.lpnCriticalitySweep({ nodes, links }, { outageHours: 24, solve: () => ({ ok: true, converged: true, frames, steps: 2, reportStep: 3600, pressures: {}, stopped: null }), links: ['AT'], minPressure: 0 });
		ok('over a whole run the rule is not applied: no supply reason, rated as before', !rr.byId.AT.noSupply && E.lpnCriticalitySeverity(rr.byId.AT) !== 'fail', JSON.stringify(rr.byId.AT.noSupply));
	}

	console.log('\n--- 9b. Every shipped example: how many pipes change rating (a tank is not a source) ---');
	{
		const manifest = JSON.parse(fs.readFileSync(ROOT + 'examples/manifest.json', 'utf8')).examples;
		const EXPECT = { 'Fire-flow-extension-SI.lwn': [0, 7], 'Fire-flow-extension.lwn': [0, 7], 'Community-well-tank-SI.lwn': [0, 9], 'Community-well-tank.lwn': [0, 9],
			'Net3-Novato-CA-World-SI.lwn': [8, 119], 'Net3-Novato-CA-World.lwn': [8, 119], 'Net2-Branford-CT-SI.lwn': [1, 40], 'Net2-Branford-CT.lwn': [1, 40],
			'Elm-Street-Center.lwn': [0, 19], 'Valves.lwn': [0, 13], 'Net1-Scenarios-SI.lwn': [2, 13], 'Net1-Scenarios.lwn': [2, 13] };
		for (const ex of manifest) {
			setUnitSet(ex.system === 'si' ? 'si' : 'us');
			L.reset();
			const saved = L.acceptImportedText(fs.readFileSync(ROOT + 'examples/' + ex.file, 'utf8'));
			if (!saved) { ok(ex.file + ' opens', false); continue; }
			L.applySaved(saved); L.buildDom(); L.applyMethodUI(); L.wireBox(); L.runSolve(); L.openBox();
			L.setScope('all'); L.setSkipDead(false);
			await L.runCrit();
			const st = L.run();
			if (!st) { ok(ex.file + ' runs', false); continue; }
			// The old rating: the same record without the supply rule (an unsolved row stays unsolved).
			const old = (rec) => E.lpnCriticalitySeverity(Object.assign({}, rec, { noSupply: undefined,
				state: rec.state === S.ERROR ? S.ERROR : ((rec.cutOff && rec.cutOff.length) || (rec.below && rec.below.length) ? S.IMPACT : S.NONE) }));
			const changed = st.results.filter((rec) => old(rec) !== E.lpnCriticalitySeverity(rec));
			const failNow = st.results.filter((rec) => E.lpnCriticalitySeverity(rec) === 'fail').length;
			const line = ex.file + ': ' + st.results.length + ' pipes/pumps/valves, ' + changed.length + ' change (' + changed.map((r) => r.id + ' ' + old(r) + '->fail').join('; ') + '), ' + failNow + ' rate fail';
			console.log('  ' + line);
			if (EXPECT[ex.file] !== undefined) { ok(ex.file + ': ' + changed.length + ' of ' + st.results.length + ' change to fail', changed.length === EXPECT[ex.file][0] && st.results.length === EXPECT[ex.file][1], line); }
		}
	}


	console.log('\n--- 9c. Outage duration: how long a tank counts as a source (Sue, Tom 2026-12-21: "0 duration should be forever credit") ---');
	{
		const node = (id, type, demand) => (type === 'tank' ? { id, type, demand, level: 1, minLevel: 0, diameter: 10 } : { id, type, demand });
		const lk = (id, from, to) => ({ id, from, to, type: 'pipe' });
		// The tank holds PI/4 x 10^2 x 1 = 78.54 m3 above its minimum and sends 0.01 m3/s into every link it feeds: it lasts 78.54/0.01 s = 2.18 h.
		const solveT = (m) => ({ ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: 30 }))),
			flows: Object.assign({}, ...m.links.map((l) => ({ [l.id]: m.nodes.some((n) => n.id === l.to && n.type === 'tank') ? -0.01 : 0.01 }))) });
		const nodes = [node('R', 'reservoir'), node('A', 'junction', 1), node('B', 'junction', 1), node('T', 'tank'), node('E', 'junction', 2)];
		const links = [lk('RA', 'R', 'A'), lk('AB', 'A', 'B'), lk('BR', 'B', 'R'), lk('AT', 'A', 'T'), lk('TE', 'T', 'E')];
		const sev = (r, id) => E.lpnCriticalitySeverity(r.byId[id]);
		const at = async (h) => E.lpnCriticalitySweep({ nodes, links }, { solve: solveT, links: ['AT'], minPressure: 0, outageHours: h });
		const r0 = await at(0), rBlank = await at(undefined), r1 = await at(1), r3 = await at(3);
		ok('(a) 0 hours: the tank counts with no time limit, so the tank-fed junction is supplied', sev(r0, 'AT') === 'none' && !r0.byId.AT.noSupply, JSON.stringify(r0.byId.AT));
		ok('(a) blank is the same as 0', sev(rBlank, 'AT') === 'none' && r0.outageHours === 0 && rBlank.outageHours === 0);
		ok('(c) 1 hour, shorter than the 2.18 hours the tank lasts: the tank counts, the pipe passes', sev(r1, 'AT') === 'none' && r1.outageHours === 1, JSON.stringify(r1.byId.AT));
		ok('(b) 3 hours, longer than the tank lasts: the tank-fed junction is left without a supply, the pipe fails', sev(r3, 'AT') === 'fail' && r3.byId.AT.noSupply.join() === 'E', JSON.stringify(r3.byId.AT));
		// A volume curve states the water above the minimum instead of the cylinder: 20 m3 over 0.01 m3/s is 0.56 h.
		const nodesC = nodes.map((n) => n.id === 'T' ? Object.assign({}, n, { volCurveSI: [[0, 0], [2, 40]] }) : n);
		const rC = await E.lpnCriticalitySweep({ nodes: nodesC, links }, { solve: solveT, links: ['AT'], minPressure: 0, outageHours: 1 });
		ok('a usable volume curve decides the volume: 20 m3 does not last 1 hour', sev(rC, 'AT') === 'fail', JSON.stringify(rC.byId.AT));
		// Over a whole run: the tank empties at hour 2 (level at its minimum from the 7200 s frame on).
		const mk = (t, empty) => ({ t, pressures: { A: 30, B: 30, E: 30 }, converged: true, levels: { T: empty ? 0 : 1 }, demands: {} });
		const frames = [mk(0, false), mk(3600, false), mk(7200, true), mk(10800, true)];
		const runSolve = () => ({ ok: true, converged: true, frames, steps: 4, reportStep: 3600, pressures: {}, stopped: null });
		const rr = async (h) => E.lpnCriticalitySweep({ nodes, links }, { solve: runSolve, links: ['AT'], minPressure: 0, outageHours: h });
		// the intact run is the same frames, so the tank is "empty with nothing broken" and nobody's fault; give the intact run a full tank
		let calls = 0;
		const runSolve2 = () => ({ ok: true, converged: true, steps: 4, reportStep: 3600, pressures: {}, stopped: null,
			frames: (calls++ === 0) ? [mk(0, false), mk(3600, false), mk(7200, false), mk(10800, false)] : frames });
		const rrr = async (h) => { calls = 0; return E.lpnCriticalitySweep({ nodes, links }, { solve: runSolve2, links: ['AT'], minPressure: 0, outageHours: h }); };
		const w0 = await rrr(0), w1 = await rrr(1), w3 = await rrr(3);
		ok('(a) whole run, 0: the tank that empties at 2 h is a failure at any length (the run itself is the limit)', sev(w0, 'AT') === 'fail' && w0.byId.AT.run.emptyAt.t === 7200);
		ok('(c) whole run, 1 hour: the tank empties after the outage ends, so the pipe passes', sev(w1, 'AT') === 'none' && !w1.byId.AT.run.emptyAt && w1.byId.AT.run.steps === 2, JSON.stringify(w1.byId.AT.run));
		ok('(b) whole run, 3 hours: the tank empties inside the outage, so the pipe fails', sev(w3, 'AT') === 'fail' && w3.byId.AT.run.emptyAt.t === 7200, JSON.stringify(w3.byId.AT.run));
		void rr;
		// A run that reports from 10:00 on is judged for N hours from ITS first frame, not from the clock.
		const late = (t, bad) => ({ t, pressures: { A: bad ? -5 : 30, B: 30, E: 30 }, converged: true, levels: { T: 1 }, demands: {} });
		const lateFrames = [late(36000), late(39600), late(43200, true), late(46800, true)];
		let lc = 0;
		const rl = await E.lpnCriticalitySweep({ nodes, links }, { outageHours: 1.5, links: ['AT'], minPressure: 10,
			solve: () => ({ ok: true, converged: true, steps: 4, reportStep: 3600, pressures: {}, stopped: null, frames: lc++ === 0 ? [late(36000), late(39600), late(43200), late(46800)] : lateFrames }) });
		ok('frames start at 10:00: 1.5 hours keeps two steps, and a pressure below the minimum after them is not counted',
			rl.byId.AT.run.steps === 2 && rl.byId.AT.below.length === 0 && rl.byId.AT.state === 'none', JSON.stringify(rl.byId.AT));
		lc = 0;
		const rl2 = await E.lpnCriticalitySweep({ nodes, links }, { outageHours: 3, links: ['AT'], minPressure: 10,
			solve: () => ({ ok: true, converged: true, steps: 4, reportStep: 3600, pressures: {}, stopped: null, frames: lc++ === 0 ? [late(36000), late(39600), late(43200), late(46800)] : lateFrames }) });
		ok('...and 3 hours reaches the low step, so the junction is below the minimum', rl2.byId.AT.below.length > 0, JSON.stringify(rl2.byId.AT.below));
		// A zone the intact network feeds from a tank alone (T - E, the tank joined to nothing else).
		const nodesZ = [node('R', 'reservoir'), node('A', 'junction', 1), node('T', 'tank'), node('E', 'junction', 2)];
		const linksZ = [lk('RA', 'R', 'A'), lk('TE', 'T', 'E')];
		const zone = (h, solve) => E.lpnCriticalitySweep({ nodes: nodesZ, links: linksZ }, { solve: solve || solveT, links: ['RA'], minPressure: 0, outageHours: h });
		const z3 = await zone(3), z1 = await zone(1), z0 = await zone(0);
		ok('a zone fed only by a tank that does not last 3 hours is listed once for the intact network, and no pipe is blamed',
			z3.baselineNoSupply.join() === 'E' && !z3.byId.RA.noSupply, JSON.stringify([z3.baselineNoSupply, z3.byId.RA]));
		ok('...and not when the tank lasts (1 hour) or the duration is not limited', z1.baselineNoSupply.length === 0 && z0.baselineNoSupply.length === 0);
		// No flows in the solve: no tank can be said to last, so none counts.
		const zN = await zone(1, (m) => ({ ok: true, converged: true, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: 30 }))) }));
		ok('without flows a tank does not count, and the zone is said once', zN.baselineNoSupply.join() === 'E', JSON.stringify(zN.baselineNoSupply));

		// WHERE THE OUTAGE BEGINS (Tom 2026-12-22): startSeconds. A fake engine that draws the tank down 0.5 m an hour and
		// reports one frame an hour, so what the sweep hands each case (start level, clock, length, controls) can be read.
		const seen = [];
		const eng = (m) => {
			const tk = m.nodes.find((n) => n.type === 'tank'), t = m.time.times;
			seen.push({ kept: m.links.some((l) => l.id === 'AB'), connOpen: m.links.some((l) => /^__cc/.test(l.id) && l.status === 'open'), level: tk && tk.level, dur: t.duration, patStart: t.patternStart || 0, clock: t.startClock || 0, ctl: (m.time.controls || []).map((c) => c.condition.seconds).join() });
			const frames = [];
			for (let s = 0; s <= t.duration; s += 3600) { frames.push({ t: s, pressures: { A: 30, B: 30, E: 30 }, converged: true, levels: { T: Math.max(0, (tk ? tk.level : 1) - 0.5 * s / 3600) }, demands: {} }); }
			return { ok: true, converged: true, frames, steps: frames.length, reportStep: 3600, pressures: {}, stopped: null };
		};
		const modelT = { nodes: [node('R', 'reservoir'), node('A', 'junction', 1), node('B', 'junction', 1), Object.assign(node('T', 'tank'), { level: 3 }), node('E', 'junction', 2)], links,
			time: { times: { duration: 10 * 3600, patternStart: 0, startClock: 0, reportStart: 0 },
				controls: [{ link: 'AB', condition: { kind: 'time', seconds: 3 * 3600 }, action: { status: 'closed' } }, { link: 'AB', condition: { kind: 'time', seconds: 8 * 3600 }, action: { status: 'open' } }] } };
		const win = (h, st) => E.lpnCriticalitySweep(modelT, { solve: eng, links: ['AB'], minPressure: 0, outageHours: h, startSeconds: st });
		seen.length = 0;
		const q = await win(4, 6 * 3600);
		ok('begins at 6:00, lasts 4 hours: window 6:00 to 10:00, 5 steps judged, baseline over the same 5', q.window.start === 21600 && q.window.end === 36000 && !q.window.extended && q.baselineRun.steps === 5 && q.byId.AB.run.steps === 5, JSON.stringify(q.window));
		ok('the intact network ran from 0:00 to 10:00 with the tank at its own start level', seen[0].level === 3 && seen[0].dur === 36000 && seen[0].patStart === 0, JSON.stringify(seen[0]));
		ok('the outage case runs from 0:00 on the network as stated (tank at its own 3 m, pattern and clock starts unmoved) to the end of the window, 10:00', seen[1].level === 3 && seen[1].dur === 36000 && seen[1].patStart === 0 && seen[1].clock === 0, JSON.stringify(seen[1]));
		ok('the project\'s own controls are untouched (3:00 and 8:00) and one more closes the broken link\'s connector at 6:00 (21600 s)', seen[1].ctl === '10800,28800,21600', seen[1].ctl);
		ok('the broken link stays in the case, with a connector behind it that is open until 6:00', seen[1].kept === true && seen[1].connOpen === true, JSON.stringify(seen[1]));
		// Started at 0:00 the connector is still open in the input and a control at time 0 closes it: a connector closed in the
		// input leaves junctions with no source before the run begins, which both engines refuse to start.
		seen.length = 0;
		await win(2, 0);
		ok('begun at 0:00 the connector is open in the input and closes by a control at time 0', seen[1].connOpen === true && seen[1].ctl === '10800,28800,0', JSON.stringify(seen[1]));
		// A tank that emptied before a late start must not stop the reading at the window's first frame: pressures are still judged.
		const engDryT = (m) => {
			const frames = [], cased = m.links.some((l) => /^__cc/.test(l.id));
			for (let s = 0; s <= m.time.times.duration; s += 3600) { frames.push({ t: s, pressures: { A: 30, B: cased ? 5 : 30, E: 30 }, converged: true, levels: { T: 0 }, demands: {} }); }
			return { ok: true, converged: true, frames, steps: frames.length, reportStep: 3600, pressures: {}, stopped: null };
		};
		const dry = await E.lpnCriticalitySweep(modelT, { solve: engDryT, links: ['AB'], minPressure: 10, outageHours: 2, startSeconds: 6 * 3600 });
		ok('a tank already empty at the start of the window: the pressures are still judged, junction B (5 m) is below minimum', dry.byId.AB.below && dry.byId.AB.below.some((b) => b.id === 'B'), JSON.stringify(dry.byId.AB.below));
		ok('...and the tank that was empty before the outage is not blamed on this outage', !dry.byId.AB.run.emptyAt, JSON.stringify(dry.byId.AB.run.emptyAt));
		// (g) The intact network's own no-supply check is read at the START of the window, not at 0:00: junction E has water until
		// 3:00 and none (a head of minus millions) from then on, so it is left out of every case that begins at 4:00 and kept
		// in one that begins at 0:00.
		const nodesE = [node('R', 'reservoir'), node('A', 'junction', 1), node('B', 'junction', 1), node('E', 'junction', 2)];
		const linksE = [lk('RA', 'R', 'A'), lk('AB', 'A', 'B'), lk('BE', 'B', 'E'), lk('RE', 'R', 'E')];
		const modelE = { nodes: nodesE, links: linksE, time: { times: { duration: 8 * 3600 } } };
		const seenE = [];
		const engE = (m) => {
			seenE.push(m.nodes.map((n) => n.id + (n.demandPattern && /^__d/.test(n.demandPattern) ? '*' : '')).join(''));
			const frames = [];
			for (let t = 0; t <= m.time.times.duration; t += 3600) {
				frames.push({ t, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: (n.id === 'E' && t >= 3 * 3600) ? -1e7 : 30 }))), converged: true, levels: {}, demands: {} });
			}
			return { ok: true, converged: true, frames, steps: frames.length, reportStep: 3600, pressures: {}, stopped: null };
		};
		const runE = (st) => { seenE.length = 0; return E.lpnCriticalitySweep(modelE, { solve: engE, links: ['AB'], minPressure: 0, outageHours: 2, startSeconds: st }); };
		await runE(4 * 3600);
		ok('begun at 4:00, the junction the intact run leaves without water at 4:00 draws no demand from 4:00 on (a case-only pattern), and is in the case before then', seenE.length > 1 && /E\*/.test(seenE[seenE.length - 1]) && /E\*/.test(seenE[1]), seenE.join(' | '));
		await runE(0);
		ok('begun at 0:00 that junction still has water at the start, so its demand is not cut', !/E\*/.test(seenE[seenE.length - 1]) && /E/.test(seenE[seenE.length - 1]), seenE.join(' | '));
		// A BRIDGE: B hangs off A by the one link AB. Breaking AB at 2:00 leaves B with no water from then, and the demand it
		// would draw must not be drawn through the closed link: B gets a pattern of its own, its demand as the project states
		// it (2 x the pattern 1, 2, 3 per hour) up to 2:00 and 0 from then, laid out far enough that it never wraps.
		const nodesB = [node('R', 'reservoir'), node('A', 'junction', 1), Object.assign(node('B', 'junction', 2), { demandBase: 2, demandPattern: 'P' })];
		const linksB = [lk('RA', 'R', 'A'), lk('AB', 'A', 'B')];
		const modelB = { nodes: nodesB, links: linksB, time: { times: { duration: 6 * 3600 }, patterns: [{ id: 'P', multipliers: [1, 2, 3] }] } };
		const seenB = [];
		const engB = (m) => { seenB.push(m); return eng3(m); };
		const eng3 = (m) => {
			const frames = [];
			for (let t = 0; t <= m.time.times.duration; t += 3600) { frames.push({ t, pressures: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: 30 }))), converged: true, levels: {}, demands: Object.assign({}, ...m.nodes.map((n) => ({ [n.id]: n.demand || 0 }))) }); }
			return { ok: true, converged: true, frames, steps: frames.length, reportStep: 3600, pressures: {}, stopped: null };
		};
		const rB = await E.lpnCriticalitySweep(modelB, { solve: engB, links: ['AB'], minPressure: 0, outageHours: 3, startSeconds: 2 * 3600 });
		const caseB = seenB[seenB.length - 1], nB = caseB.nodes.find((n) => n.id === 'B'), pB = caseB.time.patterns.find((q) => q.id === nB.demandPattern);
		ok('the cut junction draws its own demand up to 2:00 and none after (2 x 1, 2 x 2, then 0), in a pattern that is long enough not to wrap',
			!!pB && pB.multipliers.slice(0, 4).join() === '2,4,0,0' && pB.multipliers.length >= 5 + 1 && nB.demandBase === 1 && !nB.demands, JSON.stringify(pB));
		ok('...and the bridge is reported as cutting B off, with its demand unserved', rB.byId.AB.cutOff.join() === 'B' && rB.byId.AB.unserved === 2, JSON.stringify([rB.byId.AB.cutOff, rB.byId.AB.unserved]));
		ok('the pattern id and the connector ids are short and not the project\'s', /^__d\d+$/.test(nB.demandPattern) && caseB.links.some((l) => /^__cc\d+$/.test(l.id)) && caseB.nodes.some((n) => /^__cx\d+$/.test(n.id)));
		// A link id of 40 characters: the connector's id is still short (EPANET's limit is 31), and a project that already uses __cc1 is not collided with.
		const longId = 'L'.repeat(40);
		const linksL = [lk('RA', 'R', 'A'), lk(longId, 'A', 'B'), lk('__cc1', 'R', 'B')];
		seenB.length = 0;
		await E.lpnCriticalitySweep({ nodes: nodesB, links: linksL, time: modelB.time }, { solve: engB, links: [longId], minPressure: 0, outageHours: 3, startSeconds: 2 * 3600 });
		const cL = seenB[seenB.length - 1].links.filter((l) => /^__cc/.test(l.id) && l.id !== '__cc1');
		ok('a 40-character link id gets a connector id of at most 8 characters, which is not the project\'s own __cc1', cL.length === 1 && cL[0].id.length <= 8 && cL[0].id !== '__cc1', cL.map((l) => l.id).join());
		// The junction the connector makes follows the end node: a reservoir's head, a tank's elevation, never 0 by default.
		for (const [type, extra, want] of [['reservoir', { head: 55, elev: 0 }, 55], ['tank', { elev: 12, level: 1, minLevel: 0, diameter: 5 }, 12], ['junction', { elev: 7 }, 7]]) {
			const ns = [node('R', 'reservoir'), Object.assign(node('A', 'junction', 1), { elev: 1 }), Object.assign(node('Z', type, 0), extra)];
			seenB.length = 0;
			await E.lpnCriticalitySweep({ nodes: ns, links: [lk('RA', 'R', 'A'), lk('AZ', 'A', 'Z'), lk('RZ', 'R', 'Z')], time: { times: { duration: 7200 } } }, { solve: engB, links: ['AZ'], minPressure: 0, outageHours: 1, startSeconds: 3600 });
			const xe = seenB[seenB.length - 1].nodes.find((n) => /^__cx/.test(n.id));
			ok('the connector junction behind a link that ends at a ' + type + ' is at ' + want, !!xe && xe.elev === want, xe && xe.elev);
		}
		// A junction the case solve finds dry at the start step (a valve that shut) is cut off and the case solved again.
		let dryCalls = 0;
		const engDry = (m) => {
			const r = eng3(m), cutNow = m.nodes.some((n) => n.id === 'B' && /^__d/.test(n.demandPattern || ''));
			if (m.links.some((l) => /^__cc/.test(l.id)) && !cutNow) { dryCalls++; r.frames.forEach((f) => { f.pressures.B = -1e7; }); }
			return r;
		};
		const nodesD = [node('R', 'reservoir'), node('A', 'junction', 1), node('B', 'junction', 3)];
		const rD = await E.lpnCriticalitySweep({ nodes: nodesD, links: [lk('RA', 'R', 'A'), lk('RA2', 'R', 'A'), lk('AB', 'A', 'B'), lk('RB', 'R', 'B')], time: { times: { duration: 7200 } } }, { solve: engDry, links: ['RB'], minPressure: 0, outageHours: 1, startSeconds: 3600 });
		ok('a junction found dry at the start step is cut off and solved again: noSource lists it, its demand is unserved, no pressure of it is judged',
			dryCalls === 1 && rD.byId.RB.noSource && rD.byId.RB.noSource.join() === 'B' && rD.byId.RB.unserved === 3 && rD.byId.RB.below.length === 0, JSON.stringify([dryCalls, rD.byId.RB.noSource, rD.byId.RB.unserved, rD.byId.RB.below]));
		// The connector's head loss is nothing for each friction method: the same flow through a pipe with and without it.
		for (const method of ['hw', 'dw', 'manning']) {
			const rough = method === 'dw' ? 0.0001 : (method === 'manning' ? 0.013 : 130);
			const nodesH = [{ id: 'R', type: 'reservoir', elev: 0, head: 100 }, { id: 'A', type: 'junction', elev: 0, demand: 0 }, { id: 'B', type: 'junction', elev: 0, demand: 0.5 }];
			const pipe = (id, f, t, d, L) => ({ id, from: f, to: t, type: 'pipe', diameter: d, length: L, roughness: rough, status: 'open', k: 0 });
			seenB.length = 0;
			await E.lpnCriticalitySweep({ nodes: nodesH, links: [pipe('1', 'R', 'A', 0.6, 500), pipe('2', 'A', 'B', 0.6, 500), pipe('3', 'R', 'B', 0.3, 5000)], method, time: { times: { duration: 7200 } } }, { solve: engB, links: ['3'], minPressure: 0, outageHours: 1, startSeconds: 3600 });
			const cm = seenB[seenB.length - 1], conn = cm.links.find((l) => /^__cc/.test(l.id));
			ok('connector for method ' + method + ': roughness ' + conn.roughness + ' and length ' + conn.length + ' m on a ' + conn.diameter + ' m pipe', conn.length === 0.01 && conn.diameter === 3);
			const q = 0.5, hl = (() => {
				if (method === 'manning') { return conn.roughness * conn.roughness * conn.length / (Math.pow(conn.diameter / 4, 4 / 3) * Math.pow(Math.PI * conn.diameter * conn.diameter / 4, 2)) * q * q; }
				const solved = E.lpnSolve({ nodes: [{ id: 'R', type: 'reservoir', elev: 0, head: 100 }, { id: 'B', type: 'junction', elev: 0, demand: q }], links: [conn && Object.assign({}, conn, { from: 'R', to: 'B' })], method, visc: 1.004e-6 }, {});
				return 100 - solved.heads.B;
			})();
			ok('connector for method ' + method + ': head loss at 0.5 m3/s is ' + hl.toExponential(2) + ' m, under 1 mm', isFinite(hl) && Math.abs(hl) < 1e-3, hl);
		}
		const q2 = await win(undefined, 8 * 3600);
		ok('blank duration: from 8:00 to the end of the simulation at 10:00 (3 steps), not extended', q2.window.end === 36000 && q2.byId.AB.run.steps === 3 && !q2.window.extended, JSON.stringify(q2.window));
		// 0 hours with a start: the instant. One step judged, no tank emptying tested, the window is the start itself.
		seen.length = 0;
		const q0 = await win(0, 6 * 3600);
		ok('0 hours from 6:00: the window is 6:00 to 6:00, marked instant, one step judged', q0.window.start === 21600 && q0.window.end === 21600 && q0.window.instant === true && q0.byId.AB.run.steps === 1 && q0.outageHours === 0, JSON.stringify(q0.window));
		ok('0 hours: the case runs only to 6:00 with the connector closing at 6:00', seen[1].dur === 21600 && seen[1].ctl === '10800,28800,21600', JSON.stringify(seen[1]));
		ok('0 hours: the tank drawn down by 6:00 (level 0 in this fake) is not reported as emptying', q0.byId.AB.run.emptyAt === null && q0.baselineEmpty.length === 0, JSON.stringify(q0.byId.AB.run));
		ok('a positive duration is not instant', q.window.instant === false);
		// off the reporting grid: pattern step 1 h, report step 2 h, start 1:00. The instant is still solved (the case reports from the start).
		const engGrid = (m) => {
			const t = m.time.times, rs = t.reportStart || 0, frames = [];
			for (let s = rs; s <= t.duration; s += 7200) { frames.push({ t: s, pressures: { A: 30, B: 30, E: 30 }, converged: true, levels: { T: 2 }, demands: {} }); }
			return { ok: true, converged: true, frames, steps: frames.length, reportStep: 7200, pressures: {}, stopped: null };
		};
		const qg = await E.lpnCriticalitySweep(modelT, { solve: engGrid, links: ['AB'], minPressure: 0, outageHours: 0, startSeconds: 3600 });
		ok('0 hours at 1:00 with a 2 h report step: one step is judged, not "no reporting step"', qg.ok && qg.baselineRun.steps === 1 && qg.byId.AB.run.steps === 1 && qg.window.instant && !qg.window.extended, JSON.stringify(qg.window));
		// a tank that ran out before the start, or a run EPANET stopped there: not tested at one instant, the row is not flagged for it
		const engStop = (m) => { const r = eng(m); r.stopped = { t: 21600, tank: 'T' }; r.frames.forEach((f) => { f.levels = { T: 0 }; }); return r; };
		const qs = await E.lpnCriticalitySweep(modelT, { solve: engStop, links: ['AB'], minPressure: 0, outageHours: 0, startSeconds: 6 * 3600 });
		ok('0 hours: a stopped run or empty tank is no emptyAt, no stoppedAt, and the row is not tinted for it', !qs.byId.AB.run.emptyAt && qs.byId.AB.run.stoppedAt === null && E.lpnCriticalitySeverity(qs.byId.AB) === 'none', JSON.stringify(qs.byId.AB.run));
		const qe = await E.lpnCriticalitySweep(modelT, { solve: eng, links: ['AB'], minPressure: 0, outageHours: 0, startSeconds: 20 * 3600 });
		ok('0 hours with a start past the end of the simulation: not "extended"', qe.window.instant === true && qe.window.extended === false, JSON.stringify(qe.window));
		const q3 = await win(5, 8 * 3600);
		ok('begins at 8:00, lasts 5 hours: ends at 13:00 past the 10:00 end, so the run is extended and says so', q3.window.end === 46800 && q3.window.extended === true && q3.byId.AB.run.steps === 6, JSON.stringify(q3.window));

	}

	console.log('\n--- 9d. Outage duration in the page: default, survival, and the three checks ---');
	{
		ok('the box opens on 24 hours', L.getOutage() === '24');
		openNet1();
		L.setOutage('36');
		L.closeBox(); L.openBox();
		ok('the value survives closing and reopening the dialog (this page load, like Lowest pressure allowed)', L.getOutage() === '36');
		const inputs = [];
		(function walk(x) { if (!x) { return; } if (isTag(x, 'input') && x.type === 'text') { inputs.push(x); } kids(x).forEach(walk); })(byId.lpn_crit_controls);
		ok('...and the box shows it', inputs.some((i) => i.value === '36'), inputs.map((i) => i.value).join());
		// A decimal comma is read; anything else that is not a number of hours is refused in the dialog, never "no limit".
		L.setOutage('1,5'); await L.runCrit();
		ok('"1,5" is read as 1.5 hours', !!L.run() && L.run().outageHours === 1.5, L.run() && L.run().outageHours);
		for (const bad of ['24h', '-5', 'abc']) {
			L.setOutage(bad); await L.runCrit();
			ok('"' + bad + '" is refused with a message and runs nothing', L.run() === null && text(byId.lpn_crit_report).indexOf(PC.lpn_crit_supply_bad) >= 0, text(byId.lpn_crit_report).slice(0, 80));
		}
		L.setOutage('36');
		ok('the one-time-step label is "' + PC.lpn_crit_supply + '"', text(byId.lpn_crit_controls).indexOf(PC.lpn_crit_supply) >= 0 && !/Outage duration/.test(text(byId.lpn_crit_controls)));
		const failIds = (st) => st.results.filter((r) => E.lpnCriticalitySeverity(r) === 'fail').map((r) => r.id).sort().join();
		// Net1 at 116 psi: Tom's check, "(4 of 13)" with pipe 110 untinted, under the default and under no limit.
		for (const [lab, v] of [['24 hours', '24'], ['blank', ''], ['0', '0']]) {
			openNet1(); L.setOutage(v); L.setMin('116');
			await L.runCrit();
			const st = L.run();
			const sumText = text(kids(byId.lpn_crit_report).find((c) => /lpn-ff-summary/.test(c.className || '')));
			const t110 = trs(byId.lpn_crit_report).find((t) => rowId(t) === '110');
			console.log('  Net1 at 116 psi, outage ' + lab + ': ' + sumText + ' | fail rows: ' + failIds(st) + ' | pipe 110 tint: ' + (t110 ? rowTint(t110) : 'absent'));
			ok('Net1 / ' + lab + ': pipe 110 is untinted', !!t110 && rowTint(t110) === 'none');
			if (v === '' || v === '0') { ok('Net1 / ' + lab + ': the tank counts, so pump 9 and pipe 10 no longer fail', !/(^|,)(9|10)(,|$)/.test(failIds(st)), failIds(st)); }
			else { ok('Net1 / ' + lab + ': pump 9 and pipe 10 still fail (the tank cannot carry the network for that long)', /(^|,)9(,|$)/.test(failIds(st)) && /(^|,)10(,|$)/.test(failIds(st)), failIds(st)); }
		}
		// Net2 pipe 1: the supply junction's only pipe, a failure whatever the duration.
		// Munday well and tank (Community-well-tank): CV-1.
		for (const f of ['Net2-Branford-CT.lwn', 'Community-well-tank.lwn']) {
			for (const [v, when] of (f.indexOf('Net2') === 0 ? [['24', 'now'], ['0', 'now']] : [['24', 'now'], ['0', 'now']])) {
				L.reset();
				const dir = f.indexOf('Net2') === 0 ? 'dev/water-network-examples/' : 'examples/';
				const saved = L.acceptImportedText(fs.readFileSync(ROOT + dir + f, 'utf8'));
				L.applySaved(saved); L.buildDom(); L.applyMethodUI(); L.wireBox(); L.runSolve(); L.openBox();
				L.setScope('all'); L.setSkipDead(false); L.setOutage(v);
				await L.runCrit();
				const st = L.run();
				const key = f.indexOf('Net2') === 0 ? '1' : 'CV-1';
				const rec = st.byId[key];
				console.log('  ' + f + ', outage ' + v + ', ' + when + ': ' + (rec ? key + ' ' + E.lpnCriticalitySeverity(rec) + ' noSupply=' + JSON.stringify(rec.noSupply) + ' cutOff=' + JSON.stringify(rec.cutOff) : key + ' absent') + ' | fail rows: ' + failIds(st));
				// Munday's tank holds 192 m3 and the step on screen (0:00) draws about 12 gpm, so at one instant it lasts 70 hours and
				// counts when the duration is 24 or 0; the whole-run answer is in eps-analysis-harness.js.
				const want = f.indexOf('Net2') === 0 ? 'fail' : 'none';
				ok(f + ' / ' + v + ' / ' + when + ': ' + key + ' is ' + want, !!rec && E.lpnCriticalitySeverity(rec) === want, rec && E.lpnCriticalitySeverity(rec));
				if (f.indexOf('Net2') === 0) { ok('Net2 pipe 1 says "Left without a supply"', !!rec.noSupply && rec.noSupply.length > 0); }
			}
		}
	}

	// **{n} AFTER A COLON, AND THE RIGHT NOUN** (Tom's 2026-10-02 pass: "1 more junctions are not
	// shown"). Criticality's hidden rows are links; fire flow's and the lowest pressures' are junctions.
	console.log('\n--- Rows not shown: one and two, junctions and links ---');
	[[1, false], [2, false], [1, true], [2, true]].forEach(([n, lk]) => {
		const host = document.createElement('div');
		L.moreLine(host, n, lk);
		const want = (lk ? PC.lpn_ff_rows_more_links : PC.lpn_ff_rows_more).replace('{n}', String(n));
		ok((lk ? 'links' : 'junctions') + ', n=' + n + ': "' + want + '"', !!want && text(host) === want &&
			/: \{n\}\.$/.test(lk ? PC.lpn_ff_rows_more_links : PC.lpn_ff_rows_more), text(host));
	});
	const none = document.createElement('div');
	L.moreLine(none, 0, true);
	ok('nothing hidden: no line', text(none) === '');

	if (fails) { console.log('\n' + fails + ' criticality check(s) FAILED'); process.exit(1); }
	console.log('\nCriticality harness: all checks passed.');
	process.exit(0);
}()).catch((e) => { console.log('  FAIL threw: ' + (e && e.stack || e)); process.exit(1); });
