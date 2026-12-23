// WHAT NO FIRE IS COUNTED AGAINST, ON NET3, AND THE PASS COUNT UNDER THE STRICT RULE. Run with:
//   node dev/lpn-spike/fireflow-atrest-harness.js
// Net3 at 0:00 has junctions 10, 20, 40 and 50 below 20 psi with no fire drawn. The fire flow
// summary says so, lists each with its no-fire pressure and the step, and gives the pass count with
// them counted against every fire (the master rule's, 0 of 92). Also the Limited by tip and the
// shared Copy HTML tip, read from pageConfig.
//
// Tom, 2026-09-25, on EPA's Net3: pump 10 is closed at 0:00 and its control opens it at 1:00,
// yet the map, Properties and the Tables kept calling it closed; and fire flow's static pressure
// at Junction 10 "never matches the map pressure, and it's always significantly lower". He also
// asked that several selected hydrants each be tested.
//
// Everything here goes through the page's own doors: the gallery file opened the way a visitor
// opens it, the Run through lpnTimeRunNow() and the real EPANET engine, the transport moved with
// lpnTimeGoTo(), and the answers read from the same accessors the Properties box, the Tables pane
// and the map read.

const { ROOT, byId, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
const PC = global.EngCalcs.pageConfig;
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
const fs = require('fs');

require(ROOT + 'js/lpn-inp.js');
require(ROOT + 'js/lpn-patterns.js');
require(ROOT + 'js/lpn-epanet.js');
require(ROOT + 'js/lpn-time.js');
require(ROOT + 'js/lpn-fireflow.js');

let failures = 0;
function check(ok, msg) {
	console.log((ok ? '  ok   ' : '  FAIL ') + msg);
	if (!ok) { failures++; }
}
function head(t) { console.log('\n' + t); }
const wait = (ms) => new Promise((r) => setTimeout(r, ms));

const L = loadLoopedNetwork(
	EXAMPLE_EXPORTS +
	"\t\tgetDoc: function () { return doc; }, runSolve: runSolve,\n" +
	"\t\tlastResult: function () { return lastSolveResult; },\n" +
	"\t\tlinkById: linkById, nodeById: nodeById, effective: effective,\n" +
	"\t\tlinkStatusText: linkStatusText, renderLinkFields: renderLinkFields,\n" +
	"\t\tlinkClass: function (id) { return linkEls[id] ? (linkEls[id].line.getAttribute('class') || '') : null; },\n" +
	"\t\tpaneTables: paneTables, paneCellText: paneCellText,\n" +
	"\t\tcolorNodeValue: colorNodeValue,\n" +
	"\t\tsetSelectionList: setSelectionList,\n" +
	"\t\trunFireFlowSweep: runFireFlowSweep, rebuildFireFlowReport: rebuildFireFlowReport,\n" +
	"\t\tfireFlowModel: function () { var m = assembleModel(); fireFlowAtFrame(m); return m; },\n" +
	"\t\tengineFor: engineFor, assembleModel: assembleModel,\n" +
	"\t\tsetAsk: function (k, v) { if (!fireFlowAsk) { fireFlowAsk = fireFlowDefaults(); } fireFlowAsk[k] = v; },\n" +
	"\t\tffRun: function () { return fireFlowRun; },\n" +
	"\t\tsetEngine: function (e) { settings.engine = e; },\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); },\n"
);
const EngCalcs = global.EngCalcs;


function open(file) {
	const saved = L.acceptImportedText(fs.readFileSync(ROOT + 'dev/water-network-examples/' + file, 'utf8'));
	if (!saved) { throw new Error('did not open ' + file); }
	L.applySaved(saved); L.buildDom(); L.applyMethodUI();
}
function textOf(e) { return (e.children || []).map(textOf).join('') + (e._text || ''); }
function paras(e, out) { out = out || []; if (e._tag === 'p' || e.tagName === 'P') { out.push(textOf(e)); } (e.children || []).forEach((c) => paras(c, out)); return out; }
(async () => {
	setUnitSet('us'); L.buildLayers(); await warmEpanet();
	open('Net3.lwn');
	L.setAsk('scope', 'all');
	await L.runFireFlowSweep();
	const set = L.ffRun(), P = paras(byId.lpn_ff_report);
	const m = set.modes;
	head('1. Net3, default settings');
	check(set.results.length === 92 && m.clean === 85 && m.fire === 5, '92 junctions: 85 pass, 5 fail the fire flow (' + JSON.stringify(m) + ')');
	check(Object.keys(set.atRest.nodes).sort().join() === '10,20,40,50' && !Object.keys(set.atRest.links).length, 'junctions 10, 20, 40, 50 are at rest below the limit, no pipes');
	head('2. The strict count, said once');
	const strict = PC.lpn_ff_summary_strict_nodes.replace('{n}', '4').replace('{clean}', '0');
	check(P.indexOf(strict) >= 0, 'the summary gives the strict count: "' + strict + '"');
	check(P.filter((t) => t === strict).length === 1, 'and it appears once');
	head('3. The note lists each with its no-fire pressure and the step');
	const note = P.find((t) => t.indexOf('Junctions already below') === 0);
	check(!!note && /N10 \(-?[\d.]+ psi\)/.test(note) && /N20 \(12\.57 psi\)/.test(note) && /N40 \(5\.68 psi\)/.test(note) && /N50 \(10\.18 psi\)/.test(note), note);
	check(!!note && / at 0:00,/.test(note), 'and it names the time step');
	head('4. The tips come from pageConfig');
	check(/stops at some limit/.test(PC.lpn_ff_col_limited_tip) && /passes reached its required flow before that limit/.test(PC.lpn_ff_col_limited_tip), 'Limited by tip says every junction stops at a limit and a passing one reached its required flow first');
	check(/tab-separated/.test(PC.lpn_report_copy_html_tip) && /word processor/.test(PC.lpn_report_copy_html_tip), 'Copy HTML tip says formatted table vs tab-separated text');
	console.log(failures ? '\n' + failures + ' FAILED' : '\nall ok');
	process.exit(failures ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(1); });
