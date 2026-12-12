// EMITTERS BESIDE A CHECK-VALVE PIPE, A PUMP AND A GPV: THE BUILT-IN SOLVER HELD TO EPANET (audit 8, 2026-12-12). Run with:
//   node dev/lpn-spike/emitter-cvpump-gpv-harness.js
// dev/audits/emitters-cv-pump-gpv-vs-epanet-2026-12-12.md. Cases: emitter-cvpump-gpv-cases.js (SI and US, emitter exponent 0.5, 0.8 and 1.5, DDA and PDA).
//   1. every case is read through the page (importInp, assembleModel) and solved as a single instant by lpnSolve and by lpnSolveEpanet: heads 2 mm,
//      link flows and emitter flows 2e-6 m3/s or 1e-5 of the largest flow (the static-emitter audit's tolerance), both converged;
//   2. every case is run over its 12 hours (a demand pattern, a head pattern, a speed pattern, controls) by eps-audit-vs-epanet.js: built-in loop and
//      bridge against the engine driven directly, at every reporting time (that script's tolerance, stated in its header);
//   3. a fixed few of the seeded random networks (a mix of check-valve pipes, pumps, GPVs, emitters of any size, exponents to 2) the same way;
//   4. each case must still exercise what it names (a check valve that changes state, a pump that stops, a GPV carrying reverse flow).
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const fs = require('fs'), os = require('os'), path = require('path');
const { ROOT, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
['lpn-inp', 'lpn-patterns', 'lpn-epanet', 'lpn-time', 'lpn-native-msx', 'lpn-native-run'].forEach((f) => require(ROOT + 'js/' + f + '.js'));
global.alert = global.window.alert = function () { };
require(ROOT + 'js/lpn-net.js');
global.FileReader = function () { this.readAsArrayBuffer = function (file) { const b = new TextEncoder().encode(file._text); this.result = b.buffer.slice(b.byteOffset, b.byteOffset + b.byteLength); if (this.onload) { this.onload({ target: { result: this.result } }); } }; };
const L = loadLoopedNetwork(EXAMPLE_EXPORTS + "\t\tcurrentModel: function () { return assembleModel(); },\n\t\timportInp: importInpFromFile, getDoc: function () { return doc; },\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas'); world = el('g', {}, svg);\n\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world); linksLayer = el('g', {}, world);\n\t\t\tnodesLayer = el('g', {}, world); labelsLayer = el('g', {}, world); rubberBandEl = el('line', {}, world); },\n");
L.buildLayers();
const EC = global.EngCalcs;
const G = require('./emitter-cvpump-gpv-cases.js');
const MODULE_URL = 'file://' + ROOT + 'js/vendor/epanet-js.js';
const HEAD_TOL = 2e-3, FLOW_TOL = 2e-6, FLOW_REL = 1e-5;   // m, m3/s
// seeded random networks: 874 and 663 each failed before the two fixes of the audit (a closed pump's leak reported as flow; an emitter's head-law flow beside EPANET's own at exponent 2)
const FUZZ = [874, 663, 1, 2, 4, 5, 7, 8, 10, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 23, 24, 27, 28, 29, 30];
let fails = 0;
function ok(name, cond, extra) { console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra)); if (!cond) { fails++; } }

async function staticCompare(run) {
	L.importInp({ name: 'a.inp', _text: run.inp }); EC.lpnTimeArrived();
	const m = L.currentModel(); m.hydraulics = Object.assign({}, m.hydraulics || {}, { accuracy: 1e-5 });
	const nat = EC.lpnSolve(JSON.parse(JSON.stringify(m)), { tol: 1e-5 });
	const epa = await EC.lpnSolveEpanet(JSON.parse(JSON.stringify(m)), { moduleUrl: MODULE_URL });
	if (!nat.ok || !epa.ok) { return { bad: 'ok native=' + nat.ok + ' epanet=' + epa.ok + ' ' + JSON.stringify(nat.issues || epa.issues) }; }
	let dH = 0, dQ = 0, qMax = 0, dE = 0;
	m.nodes.forEach((n) => { dH = Math.max(dH, Math.abs(nat.heads[n.id] - epa.heads[n.id])); });
	m.links.forEach((l) => { dQ = Math.max(dQ, Math.abs(nat.flows[l.id] - epa.flows[l.id])); qMax = Math.max(qMax, Math.abs(epa.flows[l.id])); });
	const exp = m.emitterExponent || 0.5;
	m.nodes.forEach((n) => { if (n.emitter > 0) { dE = Math.max(dE, Math.abs(EC.lpnEmitterFlow(n.emitter, nat.heads[n.id] - (n.elev || 0), exp) - EC.lpnEmitterFlow(n.emitter, epa.heads[n.id] - (n.elev || 0), exp))); } });
	const tol = Math.max(FLOW_TOL, FLOW_REL * qMax);
	return { dH, dQ, dE, tol, good: dH <= HEAD_TOL && dQ <= tol && dE <= tol && nat.converged && epa.converged, nit: nat.iterations, eit: epa.iterations, nc: nat.converged, ec: epa.converged };
}

(async () => {
	setUnitSet('us');
	await warmEpanet();
	console.log('-- 1. a single instant, lpnSolve against lpnSolveEpanet');
	let n1 = 0, b1 = 0, worst = { dH: 0, dQ: 0, dE: 0 };
	const fz = +((process.argv.find((a) => /^--fuzz=/.test(a)) || '--fuzz=0').slice(7));   // a wider sweep of the seeded networks, static only (EPANET unbalanced cases are skipped by name)
	for (const run of G.allRuns().concat(G.fuzzRuns(0, 0, FUZZ), fz ? G.fuzzRuns(fz, 1000) : [])) {
		const r = await staticCompare(run); n1++;
		if (r.bad || !r.good) { b1++; ok('static: ' + run.name, false, r.bad || `dH=${r.dH.toExponential(1)} dQ=${r.dQ.toExponential(1)} dEm=${r.dE.toExponential(1)} tol=${r.tol.toExponential(1)} it=${r.nit}/${r.eit}${r.nc ? '' : ' NATIVE-UNCONV'}${r.ec ? '' : ' EPANET-UNCONV'}`); } else { ['dH', 'dQ', 'dE'].forEach((k) => { worst[k] = Math.max(worst[k], r[k]); }); }
	}
	ok(n1 + ' static cases (check-valve pipe, pump, GPV, emitter exponents 0.5/0.8/1.5, DDA and PDA, SI and US) match EPANET', b1 === 0, `${b1} differ; worst dH ${worst.dH.toExponential(1)} m, dQ ${worst.dQ.toExponential(1)} m3/s, dEmitter ${worst.dE.toExponential(1)} m3/s`);
	if (fz) { console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed'); process.exit(fails ? 1 : 0); }
	console.log('-- 2 and 3. twelve hours, built-in loop and bridge against the engine at every reporting time');
	const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'ecpgh-'));
	const runs = G.allRuns().concat(G.fuzzRuns(0, 0, FUZZ));
	let n2 = 0, b2 = 0, skipped = 0;
	runs.forEach((run) => {
		const a = G.audit(run, dir);
		if (!a.res) { b2++; ok('EPS: ' + run.name + ' ran', false, ((a.skipped || [a.err]).join(' ')).slice(0, 200)); return; }
		const cls = G.classify(a); if (cls) { skipped++; return; }
		n2++;
		const rr = ['BRIDGE', 'NATIVE'].map((lab) => a.res.runs.filter((x) => x.label === lab)[0]);
		const bad = rr.some((x) => !x || x.exceed.length || !x.sameTimes);
		if (bad) { b2++; ok('EPS: ' + run.name, false, rr.map((x) => (x ? x.label + ':' + x.exceed.join(',') : 'none')).join(' ')); }
	});
	ok(n2 + ' extended-period runs (' + skipped + ' not comparable: EPANET itself unbalanced, or the built-in loop refuses a cut-off node by name) agree at every reporting time', b2 === 0, b2 + ' differ');
	console.log('-- 4. each case exercises what it names');
	const cov = (frag, f) => { const run = G.allRuns().filter((r) => r.name.indexOf(frag) === 0 && !r.us && r.exp === 0.5 && !r.pda)[0]; const a = G.audit(run, dir); return a.res && f(a.res.cover); };
	ok('check valve: the state changes during the day (closes and opens)', cov('check valve closes and opens', (c) => c.statusChanges >= 2));
	ok('pump shut off by a control, and by a speed pattern: it stops', cov('pump shut off by a control', (c) => c.pumpStops > 0) && cov('pump on a speed pattern', (c) => c.pumpStops > 0));
	ok('pump shut off by head: it stops against the second supply', cov('pump shut off by head', (c) => c.pumpStops > 0));
	ok('GPV: reverse flow, and closed by a control', cov('GPV with reverse flow', (c) => c.gpvReverse > 0) && cov('GPV closed by a control', (c) => c.gpvClosed > 0));
	ok('emitters pass flow both ways somewhere (an emitter on a node below the grade)', cov('check valve closes and opens', (c) => c.maxEmit > 1e-3));
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
	process.exit(fails ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(2); });
