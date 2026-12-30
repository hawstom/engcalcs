// FIRE FLOW: WHAT NO FIRE IS COUNTED AGAINST, AND THE PASS COUNT UNDER THE STRICT RULE. Run with:
//   node dev/lpn-spike/fireflow-atrest-harness.js
//
// A junction already below the Lowest system pressure allowed (or a pipe already over the velocity
// limit) with no fire drawn is not counted against any fire. This checks, on a small network built
// here and on EPANET's Net3 at 0:00 (junctions 10, 20, 40 and 50 are below 20 psi at rest):
//   1. the summary line that counts the passes with those elements counted against every fire
//      (Net3: 0 of 92), and that count never exceeds the main pass count;
//   2. an element fast at rest that a fire SLOWS is not charged to that fire (a synthetic solve
//      slows one pipe when the fire is at B, so only B passes strictly);
//   3. the note above the table lists each element with its no-fire reading and the time step;
//   4. the Limited by tip and the shared Copy HTML tip are read from pageConfig, not an English
//      fallback.
// Copyright 2009 Thomas Gail Haws. GNU GPL v3 or later.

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

const L = loadLoopedNetwork(
	EXAMPLE_EXPORTS +
	"\t\trunFireFlowSweep: runFireFlowSweep,\n" +
	"\t\tsetAsk: function (k, v) { if (!fireFlowAsk) { fireFlowAsk = fireFlowDefaults(); } fireFlowAsk[k] = v; },\n" +
	"\t\tffRun: function () { return fireFlowRun; },\n" +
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

// A reservoir feeding three junctions by three pipes. The solve is wrapped so that pipe PX runs at
// 5 m/s with no fire (over the 3 m/s limit), stays there in a fire at A or C, and drops to 1 m/s
// in a fire at B: a fire that slows a pipe already fast at rest.
function synthetic() {
	const gpm = EngCalcs.lpnFireFlowGpmToSI, psi = EngCalcs.lpnFireFlowPsiToHead;
	const model = { method: 'hw', nodes: [{ id: 'R', type: 'reservoir', elev: 0, head: 60 }].concat(['A', 'B', 'C'].map((id) =>
		({ id: id, type: 'junction', elev: 10, demand: gpm(10) }))),
		links: ['A', 'B', 'C'].map((id) => ({ id: 'P' + id, type: 'pipe', from: 'R', to: id, length: 100, diameter: 0.2, roughness: 130, k: 0, status: 'open' }))
			.concat([{ id: 'PX', type: 'pipe', from: 'R', to: 'A', length: 100, diameter: 0.2, roughness: 130, k: 0, status: 'open' }]) };
	const solve = (m) => {
		const r = EngCalcs.lpnSolve(m, { tol: 1e-12, maxIter: 400 });
		const fireAt = m.nodes.filter((n) => n.type === 'junction' && n.demand > gpm(10) * 1.5).map((n) => n.id);
		if (r && r.velocities) { r.velocities.PX = fireAt.length === 1 && fireAt[0] === 'B' ? 1 : 5; }
		return r;
	};
	return EngCalcs.lpnFireFlowSweep(model, { solve: solve, junctions: ['A', 'B', 'C'], required: gpm(100), residual: psi(20),
		design: { nodes: ['A', 'B', 'C'], links: ['PX'], minPressure: psi(5), maxVelocity: 3 }, yield: () => Promise.resolve() });
}
(async () => {
	head('0. A pipe fast at rest that a fire slows is not charged to that fire');
	const syn = await synthetic();
	check(Object.keys(syn.atRest.links).join() === 'PX', 'PX is left out as already over the limit at rest');
	check(syn.modes.clean === 3, 'all three junctions pass the plain way (' + JSON.stringify(syn.modes) + ')');
	check(syn.modes.strict === 1 && syn.byId.B.stillOut === 0 && syn.byId.A.stillOut === 1 && syn.byId.C.stillOut === 1, 'only B passes strictly: its fire slows PX, A and C leave it fast (' + syn.modes.strict + ')');

	setUnitSet('us'); L.buildLayers(); await warmEpanet();
	open('Net3.lwn');
	L.setAsk('scope', 'all');
	await L.runFireFlowSweep();
	const set = L.ffRun(), P = paras(byId.lpn_ff_report);
	const m = set.modes;
	head('1. Net3, default settings');
	check(m.strict === 0 && m.strict <= m.clean, 'the strict pass count is 0 and never above the main count');
	check(set.results.length === 92 && m.clean === 85 && m.fire === 5, '92 junctions: 85 pass, 5 fail the fire flow (' + JSON.stringify(m) + ')');
	check(Object.keys(set.atRest.nodes).sort().join() === '10,20,40,50' && !Object.keys(set.atRest.links).length, 'junctions 10, 20, 40, 50 are at rest below the limit, no pipes');
	head('2. The strict count, said once');
	const strict = PC.lpn_ff_summary_strict_nodes.replace('{n}', '4').replace('{clean}', '0');
	check(P.indexOf(strict) >= 0, 'the summary gives the strict count: "' + strict + '"');
	check(P.filter((t) => t === strict).length === 1, 'and it appears once');
	// a caveat, not a second result: normal weight, set by the stylesheet rule the paragraph's class names
	const cls = (e) => (e.children || []).reduce((a, c) => a.concat(cls(c)), (e._tag === 'p' || e.tagName === 'P') && textOf(e) === strict ? [String(e.className)] : []);
	const css = fs.readFileSync(ROOT + 'css/engcalcs.css', 'utf8'), min = fs.readFileSync(ROOT + 'css/engcalcs.min.css', 'utf8');
	check(cls(byId.lpn_ff_report).join() === 'lpn-ff-summary lpn-ff-caveat', 'the strict line is a caveat paragraph under the summary (' + cls(byId.lpn_ff_report).join() + ')');
	check(/\.lpn-ff-summary\.lpn-ff-caveat\s*\{[^}]*font-weight:\s*normal/.test(css) && /\.lpn-ff-summary\.lpn-ff-caveat\s*\{[^}]*font-weight:\s*normal/.test(min), 'and the stylesheet gives it normal weight');
	head('3. The note lists each with its no-fire pressure and the step');
	const note = P.find((t) => t.indexOf('Junctions already below') === 0);
	check(!!note && /N10 \(-?[\d.]+ psi\)/.test(note) && /N20 \(12\.57 psi\)/.test(note) && /N40 \(5\.68 psi\)/.test(note) && /N50 \(10\.18 psi\)/.test(note), note);
	check(!!note && / at 0:00,/.test(note), 'and it names the time step');
	head('4. The tips come from pageConfig');
	check(/largest flow at which this junction still holds its residual pressure/.test(PC.lpn_ff_col_limited_tip) && /which can be less than the available flow/.test(PC.lpn_ff_col_limited_tip), 'Available flow limited by tip defines Available flow as residual-only and says the limit can be below it');
	check(/tab-separated/.test(PC.lpn_report_copy_html_tip) && /word processor/.test(PC.lpn_report_copy_html_tip), 'Copy HTML tip says formatted table vs tab-separated text');
	console.log(failures ? '\n' + failures + ' FAILED' : '\nall ok');
	process.exit(failures ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(1); });
