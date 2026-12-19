// A CONSTANT-POWER PUMP (EPANET's `POWER` keyword), HELD TO EPANET. Run with:
//   node dev/lpn-spike/pump-power-harness.js
// OWA-EPANET 2.2 src/validate.c constpowerpump(), src/hydcoeffs.c pumpcoeff() (CONST_HP), src/hydstatus.c pumpstatus(): see js/lpn-solver.js
// EngCalcs.lpnPowerPumpCoeffs. Before this a POWER pump was imported as a lossless connection and reported, so EPANET and the built-in solver ran
// a different network from the file.
//   1. import then export is byte-identical for a file with a POWER pump, in a US and an SI file (SPEED kept, token kept), and a pump with
//      both HEAD and POWER keeps the last as EPANET does and says so;
//   2. a constant-power pump reads as a pump with a stated power (no drop), and its law holds on the solved answer: head gain x flow = 8.814 x power;
//   3. each case (US and SI) is read through the page and solved as a single instant by lpnSolve and by lpnSolveEpanet: heads 2 mm,
//      link flows 2e-6 m3/s or 1e-5 of the largest flow, the tolerance of emitter-cvpump-gpv-harness.js;
//   4. each case over its 12 hours (demand pattern, speed pattern, control, a tank) by eps-audit-vs-epanet.js: built-in loop and bridge against the
//      engine driven directly, at every reporting time.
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
const L = loadLoopedNetwork(EXAMPLE_EXPORTS + "\t\tcurrentModel: function () { return assembleModel(); },\n\t\timportInp: importInpFromFile, getDoc: function () { return doc; }, setProp: setProp, effective: effective,\n" +
	"\t\tdocFromInp: docFromInp, inpUnitSelections: inpUnitSelections, applyUnitSelections: applyUnitSelections,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas'); world = el('g', {}, svg);\n\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world); linksLayer = el('g', {}, world);\n\t\t\tnodesLayer = el('g', {}, world); labelsLayer = el('g', {}, world); rubberBandEl = el('line', {}, world); },\n");
L.buildLayers();
const EC = global.EngCalcs;
const G = require('./emitter-cvpump-gpv-cases.js');
const MODULE_URL = 'file://' + ROOT + 'js/vendor/epanet-js.js';
const HEAD_TOL = 2e-3, FLOW_TOL = 2e-6, FLOW_REL = 1e-5;   // m, m3/s
let fails = 0;
function ok(name, cond, extra) { console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra)); if (!cond) { fails++; } }

// ---- the cases: R1 -> PU1 (POWER, kW in SI) -> J1 -> J2 -> J3 -> T1, written in SI; `us` converts as the page's US set would show it ----
const J = (id, elev, q, em) => ({ id, elev, q, em });
const base = (power) => ({
	junctions: [J('J1', 10, 0, 0), J('J2', 12, 8, 0), J('J3', 15, 5, 0)],
	reservoirs: [{ id: 'R1', head: 5 }],
	tanks: [{ id: 'T1', elev: 40, init: 4, min: 0, max: 8, dia: 12 }],
	pipes: [{ id: 'P2', a: 'J1', b: 'J2', len: 400, d: 200 }, { id: 'P3', a: 'J2', b: 'J3', len: 300, d: 150 }, { id: 'P4', a: 'J3', b: 'T1', len: 200, d: 150 }],
	pumps: [{ id: 'PU1', a: 'R1', b: 'J1', power }]
});
const CASES = [];
CASES.push(Object.assign({ name: 'POWER pump, tank' }, base(9)));
CASES.push(Object.assign({ name: 'POWER pump, small (near its own flow floor)' }, base(1.2)));
(function () {
	const c = base(9); c.name = 'POWER pump on a speed pattern with shut-off hours'; c.pumps[0].pattern = 'SP'; CASES.push(c);
	const d = base(9); d.name = 'POWER pump shut off by a control, then reopened'; d.controls = ['LINK PU1 CLOSED AT TIME 3', 'LINK PU1 OPEN AT TIME 8']; CASES.push(d);
	// two pumps in parallel, one a POWER pump and one a curve pump, sharing a supply
	const e = base(9); e.name = 'POWER pump beside a curve pump';
	e.pumps.push({ id: 'PU2', a: 'R1', b: 'J1', curve: 'C1' }); e.curves = { C1: [[0, 70], [30, 55], [60, 30]] }; CASES.push(e);
	// a POWER pump lifting against a second supply that rises to its head: it cannot be XHEAD, it has no head limit
	const f = base(9); f.name = 'POWER pump, second supply on a head pattern'; f.reservoirs.push({ id: 'R2', head: 60, pat: 'HP' }); f.pipes.push({ id: 'P5', a: 'R2', b: 'J1', len: 200, d: 250 }); CASES.push(f);
})();
const runs = [];
// a POWER pump filling a small tank to its maximum (the pump is then shut by the full tank), the demand draining it below the maximum, the pump resuming
(function () {
	const c = base(9); c.name = 'POWER pump filling a tank to its maximum is shut by the full tank (and, in EPANET itself, stays shut)';
	c.tanks = [{ id: 'T1', elev: 40, init: 7.9, min: 0, max: 8, dia: 3 }];
	c.junctions = [J('J1', 10, 0, 0), J('J2', 12, 8, 0)];
	c.pipes = [{ id: 'P4', a: 'J1', b: 'T1', len: 200, d: 150 }, { id: 'P5', a: 'T1', b: 'J2', len: 300, d: 150 }];   // the pump feeds the tank only; the tank feeds the demand 
	CASES.push(c);
})();
// a stated SPEED (EPANET cubes it for a POWER pump: hydcoeffs.c R * setting^(2 - N), N = -1)
const speedCase = Object.assign({ name: 'POWER pump at a stated SPEED 0.85' }, base(9));
[false, true].forEach((us) => { runs.push({ name: speedCase.name + ' | ' + (us ? 'US' : 'SI'), inp: G.build(speedCase, us, 0.5, false).replace(/(POWER [0-9.]+)/, '$1  SPEED 0.85'), c: speedCase, us }); });
CASES.forEach((c) => [false, true].forEach((us) => { runs.push({ name: c.name + ' | ' + (us ? 'US' : 'SI'), inp: G.build(c, us, 0.5, false), c, us }); }));

// ---- 0. what the vendored engine does with an SI POWER (see the POWER writer in js/lpn-epanet.js) ----
async function engineProbe() {
	console.log('-- 0. the vendored engine\'s kW to hp conversion');
	const MOD = await EC.lpnEpanetLoad(MODULE_URL);
	const c = { name: 'probe', junctions: [{ id: 'J1', elev: 10, q: 0 }, { id: 'J2', elev: 12, q: 8 }], reservoirs: [{ id: 'R1', head: 5 }], tanks: [], pipes: [{ id: 'P2', a: 'J1', b: 'J2', len: 400, d: 200 }], pumps: [{ id: 'PU1', a: 'R1', b: 'J1', power: 9 }] };
	const hp = {};
	for (const us of [false, true]) {
		const ws = new MOD.Workspace(); await ws.loadModule(); ws.writeFile('a.inp', G.build(c, us, 0.5, false));
		const p = new MOD.Project(ws); p.open('a.inp', 'a.rpt', 'a.out'); p.solveH();
		const q = p.getLinkValue(p.getLinkIndex('PU1'), 8), gain = p.getNodeValue(p.getNodeIndex('J1'), 10) - p.getNodeValue(p.getNodeIndex('R1'), 10);
		hp[us ? 'us' : 'si'] = (us ? gain * q / 448.831 : gain / 0.3048 * q / 28.317) / 8.814 / (us ? 9 * 1.341 : 9 / 0.7457);
	}
	{
		// the page's route: the file's own POWER, then EN_PUMP_POWER (js/lpn-epanet.js setPumpPowers), in an SI project and in one switched to US units
		for (const us of [false, true]) {
			const ws = new MOD.Workspace(); await ws.loadModule(); ws.writeFile('a.inp', G.build(c, false, 0.5, false));
			const p = new MOD.Project(ws); p.open('a.inp', 'a.rpt', 'a.out');
			if (us) { p.setFlowUnits(1); }
			p.setLinkValue(p.getLinkIndex('PU1'), 18, us ? 9 / 0.7457 : 9); p.solveH();
			const q = p.getLinkValue(p.getLinkIndex('PU1'), 8), gain = p.getNodeValue(p.getNodeIndex('J1'), 10) - p.getNodeValue(p.getNodeIndex('R1'), 10);
			const cfs = us ? q / 448.831 : q / 28.317, ft = us ? gain : gain / 0.3048;
			hp[us ? 'apiUs' : 'apiSi'] = ft * cfs / 8.814 / (9 / 0.7457);
		}
		ok('EN_PUMP_POWER in an SI project (kW) runs at the power it states', Math.abs(hp.apiSi - 1) < 1e-3, hp.apiSi.toFixed(5));
		ok('EN_PUMP_POWER in a project switched to US units (hp) runs at the power it states', Math.abs(hp.apiUs - 1) < 1e-3, hp.apiUs.toFixed(5));
	}
	ok('a US POWER runs at the power it states (ratio of the power it delivers to the one stated is 1)', Math.abs(hp.us - 1) < 1e-3, hp.us.toFixed(5));
	ok('an SI POWER runs at 1 / 0.7457 times the power it states, EPANET 2.3.x\'s second conversion; the page gives the engine the power through EN_PUMP_POWER instead (js/lpn-epanet.js setPumpPowers). If this fails the engine was fixed: remove setPumpPowers and engineSiPower() in native-eps-energy-truth.js', Math.abs(hp.si - 1 / 0.7457) < 1e-3, hp.si.toFixed(5));
}

// ---- 1. byte identity ----
function tokens(text, sec) {
	let s = null; const out = [];
	for (const raw of text.split(/\r?\n/)) {
		const line = raw.replace(/;.*$/, '').trim(); if (!line) { continue; }
		const m = /^\[(\w+)\]/.exec(line); if (m) { s = m[1].toUpperCase(); continue; }
		if (s === sec) { out.push(line.split(/\s+/)); }
	}
	return out;
}
function importDoc(text) {
	const parsed = EC.lpnInpParse(text);
	if (!parsed.ok) { throw new Error(parsed.error); }
	L.applyUnitSelections(L.inpUnitSelections(parsed));
	return { parsed, doc: L.docFromInp(parsed, 'x.inp') };
}
const MINI = (units, pump) => ['[JUNCTIONS]', ' J1\t0\t1.0', ' J2\t0\t0', '', '[RESERVOIRS]', ' R1\t5', '', '[PIPES]',
	' P1\tJ1\tJ2\t100\t' + (units === 'GPM' ? '8' : '200') + '\t100\t0\tOpen', '', '[PUMPS]', pump, '', '[OPTIONS]', 'Units\t' + units, 'Headloss\tH-W', '', '[END]'].join('\n') + '\n';
console.log('-- 1. import then export, byte for byte');
[['GPM', ' PU1\tR1\tJ1\tPOWER 15.50\tSPEED 1.20'], ['LPS', ' PU1\tR1\tJ1\tPOWER 11.0'], ['GPM', ' PU1\tR1\tJ1\tPOWER 7.250\tPATTERN 1']].forEach(([u, row]) => {
	setUnitSet(u === 'GPM' ? 'us' : 'si'); L.seedDefaultInputs && 0;
	const text = MINI(u, row).replace('[END]', u === 'GPM' && /PATTERN/.test(row) ? '[PATTERNS]\n 1\t1.0\t0.8\n\n[END]' : '[END]');
	const { parsed, doc } = importDoc(text);
	const pump = doc.links.filter((l) => l.type === 'pump')[0];
	ok(u + ': ' + row.trim().replace(/\t/g, ' ') + ' reads as a pump that states a power, with no drop and no curve', pump && pump.power > 0 && !pump._curveId && !parsed.dropped.some((d) => /^pump/.test(d.code) && d.code !== 'pump-speed' && d.code !== 'pump-pattern'), JSON.stringify(parsed.dropped.map((d) => d.code)));
	const out = EC.lpnExportInp(doc);
	ok('  exports', out.ok === true, JSON.stringify(out.error));
	const a = tokens(text, 'PUMPS')[0], b = tokens(out.inp, 'PUMPS')[0];
	ok('  its [PUMPS] row comes back token for token', JSON.stringify(a) === JSON.stringify(b), JSON.stringify(a) + ' vs ' + JSON.stringify(b));
	ok('  no difference reported', !out.differences.some((d) => /pump/.test(d.code)), JSON.stringify(out.differences.map((d) => d.code)));
});
{
	setUnitSet('si');
	const text = MINI('LPS', ' PU1\tR1\tJ1\tHEAD C1\tPOWER 11').replace('[END]', '[CURVES]\n C1\t0\t50\n C1\t10\t40\n C1\t20\t20\n\n[END]');
	const { parsed, doc } = importDoc(text);
	const pump = doc.links.filter((l) => l.type === 'pump')[0];
	ok('HEAD then POWER on one row: the last (POWER) is kept, as EPANET does, and the loss is reported', pump.power === 11 && !pump._curveId && parsed.dropped.some((d) => d.code === 'pump-power-and-curve'), JSON.stringify(parsed.dropped.map((d) => d.code)));
	const text2 = MINI('LPS', ' PU1\tR1\tJ1\tPOWER 11\tHEAD C1').replace('[END]', '[CURVES]\n C1\t0\t50\n C1\t10\t40\n C1\t20\t20\n\n[END]');
	const r2 = importDoc(text2), p2 = r2.doc.links.filter((l) => l.type === 'pump')[0];
	ok('POWER then HEAD: the curve is kept and the power is reported dropped', !p2.power && p2._curveId === 'C1' && r2.parsed.dropped.some((d) => d.code === 'pump-power-and-curve'));
}

// ---- 2b. the page's own reading of a typed power: hp under a US flow unit, kW under any other, into kW for the solvers ----
{
	console.log('-- 2b. the typed power crosses to the solvers in kW');
	setUnitSet('us');
	const t = MINI('GPM', ' PU1\tR1\tJ1\tPOWER 10');
	const r = importDoc(t);
	let m = L.currentModel ? null : null;
	L.importInp({ name: 'a.inp', _text: t }); EC.lpnTimeArrived();
	m = L.currentModel();
	const pu = m.links.filter((l) => l.type === 'pump')[0];
	ok('10 hp under GPM is 7.457 kW in the model, with no curve', pu && Math.abs(pu.power - 7.457) < 1e-9 && pu.h0 === 0 && pu.a === 0 && pu.curveSI.length === 0, pu && JSON.stringify([pu.power, pu.h0, pu.a]));
	setUnitSet('si');
	const t2 = MINI('LPS', ' PU1\tR1\tJ1\tPOWER 10');
	L.importInp({ name: 'b.inp', _text: t2 }); EC.lpnTimeArrived();
	const pu2 = L.currentModel().links.filter((l) => l.type === 'pump')[0];
	ok('10 kW under LPS is 10 kW in the model', pu2 && pu2.power === 10, pu2 && pu2.power);
	ok('EngCalcs.lpnPowerUnit: hp for a US flow unit, kW for the rest', EC.lpnPowerUnit('gpm', 'ft', 'in') === 'hp' && EC.lpnPowerUnit('lps', 'm', 'mm') === 'kw' && EC.lpnPowerUnit('mgd', 'm', 'mm') === 'hp' && EC.lpnPowerUnit('m3ps', 'ft', 'in') === 'hp' && EC.lpnPowerUnit('lph', 'm', 'mm') === 'kw');
}

// ---- 1b. a POWER EPANET refuses (input3.c pumpdata(): error 202) is reported by name, kept verbatim, and refused by name in both engines ----
async function badPowers() {
	console.log('-- 1b. a POWER that is not a number above zero');
	setUnitSet('si');
	const MOD = EC;
	for (const tok of ['0', '-5', 'abc', '0.0']) {
		const text = MINI('LPS', ' PU1\tR1\tJ1\tPOWER ' + tok);
		const { parsed, doc } = importDoc(text);
		const d = parsed.dropped.filter((x) => x.code === 'pump-power-invalid')[0];
		ok('POWER ' + tok + ' is reported as pump-power-invalid, carrying the token', !!d && d.detail === tok && d.ids[0] === 'PU1', JSON.stringify(parsed.dropped.map((x) => [x.code, x.detail])));
		const out = EC.lpnExportInp(doc);
		ok('  and exports as the file wrote it', out.ok && JSON.stringify(tokens(out.inp, 'PUMPS')[0]) === JSON.stringify(['PU1', 'R1', 'J1', 'POWER', tok]), out.ok && JSON.stringify(tokens(out.inp, 'PUMPS')));
		L.importInp({ name: 'p.inp', _text: text }); EC.lpnTimeArrived();
		const m = L.currentModel();
		const dg = EC.lpnDiagnose(JSON.parse(JSON.stringify(m)));
		ok('  and lpnDiagnose refuses it by name', dg.some((x) => x.code === 'pump-power-invalid' && x.ids[0] === 'PU1'), JSON.stringify(dg));
		const nat = EC.lpnSolve(JSON.parse(JSON.stringify(m)), {}), epa = await EC.lpnSolveEpanet(JSON.parse(JSON.stringify(m)), { moduleUrl: MODULE_URL });
		ok('  in the built-in solver and in the EPANET bridge', !nat.ok && !epa.ok && (nat.issues || []).some((x) => x.code === 'pump-power-invalid') && (epa.issues || []).some((x) => x.code === 'pump-power-invalid'), JSON.stringify([nat.ok, epa.ok]));
	}
	// stating a power or a curve afterwards clears the refusal
	const text = MINI('LPS', ' PU1\tR1\tJ1\tPOWER 0');
	L.importInp({ name: 'p.inp', _text: text }); EC.lpnTimeArrived();
	const pump = L.getDoc().links.filter((l) => l.type === 'pump')[0];
	L.setProp(pump, 'power', 5);
	ok('typing a power on such a pump removes the refusal', !EC.lpnDiagnose(L.currentModel()).some((x) => x.code === 'pump-power-invalid'));
}

// ---- 2c. a pump states a power or a curve, never both, through the one write seam (Properties, the Tables pane and every other door call setProp) ----
{
	console.log('-- 2c. one or the other');
	setUnitSet('si');
	const t = MINI('LPS', ' PU1\tR1\tJ1\tPOWER 10').replace('[END]', '[CURVES]\n C1\t0\t50\n C1\t10\t40\n C1\t20\t20\n\n[END]');
	L.importInp({ name: 'c.inp', _text: t }); EC.lpnTimeArrived();
	const pump = L.getDoc().links.filter((l) => l.type === 'pump')[0];
	L.setProp(pump, 'curveId', 'C1');   // the table's head-curve column writes exactly this
	let m = L.currentModel().links.filter((l) => l.type === 'pump')[0];
	ok('stating a curve on a POWER pump clears the power, and the curve runs', !(L.effective(pump, 'power') > 0) && !(m.power > 0) && m.curveSI.length === 3 && m.h0 > 0, JSON.stringify([L.effective(pump, 'power'), m.power, m.curveSI.length]));
	L.setProp(pump, 'power', 12);
	m = L.currentModel().links.filter((l) => l.type === 'pump')[0];
	ok('stating a power on a curve pump clears the curve, and the power runs', !L.effective(pump, 'curveId') && m.power === 12 && m.curveSI.length === 0, JSON.stringify([L.effective(pump, 'curveId'), m.power]));
	L.setProp(pump, 'power', null);
	ok('clearing the power leaves a pump with neither, and does not bring a curve back', !L.effective(pump, 'curveId') && !(L.effective(pump, 'power') > 0));
	// a Well whose pump states a power is a pump with data (lpnDiagnose refused it as needing a head curve)
	const well = (pw) => ({ nodes: [{ id: 'R', type: 'reservoir', head: 5, elev: 0 }, { id: 'J', type: 'junction', elev: 10, demand: 0 }], links: [
		{ id: 'G', type: 'valve', valveType: 'GPV', from: 'R', to: 'J', diameter: 0.1, length: 0, k: 0, status: 'open', curvePoints: [[0, 0], [0.01, 1]] },
		{ id: 'P', type: 'pump', from: 'J', to: 'R', diameter: 0.1, h0: 0, a: 0, b: 2, curveSI: [], status: 'open', power: pw }], wells: [{ id: 'W', gpv: 'G', pump: 'P' }] });
	ok('a Well whose pump has a power is not refused as needing a curve; one with neither still is',
		!EC.lpnDiagnose(well(5)).some((d) => d.code === 'well-no-curve') && EC.lpnDiagnose(well(undefined)).some((d) => d.code === 'well-no-curve'));
}

// ---- 3. a single instant, lpnSolve against lpnSolveEpanet ----
async function staticCompare(run) {
	L.importInp({ name: 'a.inp', _text: run.inp }); EC.lpnTimeArrived();
	const m = L.currentModel(); m.hydraulics = Object.assign({}, m.hydraulics || {}, { accuracy: 1e-5 });
	const pu = m.links.filter((l) => l.type === 'pump' && l.power > 0)[0];
	if (!pu) { return { bad: 'no pump with a power in the model' }; }
	const nat = EC.lpnSolve(JSON.parse(JSON.stringify(m)), { tol: 1e-5 });
	const epa = await EC.lpnSolveEpanet(JSON.parse(JSON.stringify(m)), { moduleUrl: MODULE_URL });
	if (!nat.ok || !epa.ok) { return { bad: 'ok native=' + nat.ok + ' epanet=' + epa.ok + ' ' + JSON.stringify(nat.issues || epa.issues) }; }
	let dH = 0, dQ = 0, qMax = 0;
	m.nodes.forEach((n) => { dH = Math.max(dH, Math.abs(nat.heads[n.id] - epa.heads[n.id])); });
	m.links.forEach((l) => { dQ = Math.max(dQ, Math.abs(nat.flows[l.id] - epa.flows[l.id])); qMax = Math.max(qMax, Math.abs(epa.flows[l.id])); });
	const tol = Math.max(FLOW_TOL, FLOW_REL * qMax);
	// the law, on each engine's own answer: head gain (ft) x flow (cfs) = 8.814 x power (hp) x speed^3
	const law = (r) => { const q = r.flows[pu.id]; const gain = r.heads[pu.to] - r.heads[pu.from]; return q > 1e-9 ? (gain / 0.3048) * (q / (0.3048 ** 3)) / (8.814 * pu.power / 0.7457 * Math.pow(pu.pumpSpeed || 1, 3)) : NaN; };
	return { pn: nat.flows[pu.id], pe: epa.flows[pu.id], pw: pu.power, dH, dQ, tol, good: dH <= HEAD_TOL && dQ <= tol && nat.converged && epa.converged, nit: nat.iterations, eit: epa.iterations, nc: nat.converged, ec: epa.converged,
		lawN: law(nat), lawE: law(epa), q: epa.flows[pu.id], gain: epa.heads[pu.to] - epa.heads[pu.from] };
}

(async () => {
	setUnitSet('us');
	await warmEpanet();
	await engineProbe();
	await badPowers();
	console.log('-- 2 and 3. a single instant: the law, then lpnSolve against lpnSolveEpanet');
	let worst = { dH: 0, dQ: 0 }, n = 0, bad = 0;
	for (const run of runs) {
		setUnitSet(run.us ? 'us' : 'si');
		const r = await staticCompare(run); n++;
		if (r.bad || !r.good) { bad++; ok('static: ' + run.name, false, r.bad || `pump ${r.pn}/${r.pe} kW ${r.pw} dH=${r.dH.toExponential(1)} dQ=${r.dQ.toExponential(1)} tol=${r.tol.toExponential(1)} it=${r.nit}/${r.eit}${r.nc ? '' : ' NATIVE-UNCONV'}${r.ec ? '' : ' EPANET-UNCONV'}`); continue; }
		worst.dH = Math.max(worst.dH, r.dH); worst.dQ = Math.max(worst.dQ, r.dQ);
		const lawOk = !(r.q > 1e-9) || (Math.abs(r.lawN - 1) < 1e-4 && Math.abs(r.lawE - 1) < 1e-4);
		if (!lawOk) { bad++; ok('law: ' + run.name, false, `head gain x flow / (8.814 power) = ${r.lawN.toFixed(6)} built-in, ${r.lawE.toFixed(6)} EPANET`); }
		else { console.log('  ok   ' + run.name + `   dH ${r.dH.toExponential(1)} m, dQ ${r.dQ.toExponential(1)} m3/s, pump ${(r.q * 1000).toFixed(2)} L/s at ${r.gain.toFixed(2)} m, law ${r.lawN.toFixed(6)}`); }
	}
	ok(n + ' static cases (SI and US) match EPANET and obey head gain x flow = 8.814 x power', bad === 0, `${bad} differ; worst dH ${worst.dH.toExponential(1)} m, dQ ${worst.dQ.toExponential(1)} m3/s`);
	console.log('-- 4. twelve hours, built-in loop and bridge against the engine at every reporting time');
	const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'pph-'));
	let n2 = 0, b2 = 0, skipped = 0;
	runs.forEach((run) => {
		const a = G.audit(run, dir);
		if (!a.res) { b2++; ok('EPS: ' + run.name + ' ran', false, ((a.skipped || [a.err]).join(' ')).slice(0, 300)); return; }
		const cls = G.classify(a); if (cls) { skipped++; console.log('  skip ' + run.name + '  ' + cls); return; }
		n2++;
		const rr = ['BRIDGE', 'NATIVE'].map((lab) => a.res.runs.filter((x) => x.label === lab)[0]);
		const en = a.res.energy;   // the built-in loop's pump energy (kW, kWh, cost) against the engine's own, which EPANET works out from the solved head and flow over the efficiency
		if (!en || !en.good) { b2++; ok('EPS energy: ' + run.name, false, en ? en.detail : 'no energy comparison'); return; }
		if (rr.some((x) => !x || x.exceed.length || !x.sameTimes)) { b2++; ok('EPS: ' + run.name, false, rr.map((x) => (x ? x.label + ':' + x.exceed.join(',') : 'none')).join(' ')); }
		else { console.log('  ok   EPS ' + run.name); }
	});
	ok(n2 + ' extended-period runs (' + skipped + ' not comparable) agree at every reporting time, pump energy included', b2 === 0 && n2 > 0, b2 + ' differ');
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
	process.exit(fails ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(2); });
