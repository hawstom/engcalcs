// FIRE FLOW HELD TO EPANET ITSELF (audit 14, 2026-12-21). Run with:
//   node dev/lpn-spike/fireflow-vs-epanet-harness.js            (the gate: examples, US and SI, both engines)
//   node dev/lpn-spike/fireflow-vs-epanet-harness.js --eps      (adds Net3 over its day, slow)
//   node dev/lpn-spike/fireflow-vs-epanet-harness.js -v         (prints every comparison)
// dev/audits/fire-flow-vs-epanet-2026-12-21.md.
//
// The page's own Run (runFireFlowSweep, through the box's own typed numbers in the project's units) is compared with the vendored EPANET
// engine run DIRECTLY on the network the page solves (assembleModel plus the frame on screen), nothing of ours between the file and the
// engine except the one .inp export the page itself uses. The reference is the standard method (AWWA M31 / WaterCAD): add the fire demand
// at the junction to its base demand, solve, and bisect on the added flow to 1e-9 m3/s for the largest flow at which the junction holds
// its residual. Per junction, per engine:
//   STATIC       the junction's pressure with no fire drawn
//   AT REQUIRED  its pressure at the required flow, and the meets/fails verdict
//   AVAILABLE    the available flow: the page's answer is the largest flow the search KNEW held, so it may sit under the true one by
//                at most the search tolerance (1 gpm), and never over it; and EPANET's pressure at the page's flow must hold the residual
//   LIMIT        "at least the ceiling" is reported only where EPANET holds the residual at the ceiling
//   DESIGN       at the required flow, the other junctions under the minimum and the pipes over the velocity limit, against EPANET's own
//   CONSTRAINED  the largest flow at which the tested junction holds its residual AND no other junction goes under the minimum, by
//                bisection; the page flags a design issue exactly when this is under the required flow
// Tolerance: pressure 2 mm of head (the earlier audits' own); flow 1e-4 of the 10,000 gpm ceiling plus what 2 mm of head is worth in flow.
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const fs = require('fs');
const { ROOT, byId, setUnitSet, loadLoopedNetwork, warmEpanet, settleEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
['lpn-inp', 'lpn-patterns', 'lpn-epanet', 'lpn-time', 'lpn-native-msx', 'lpn-native-run', 'lpn-fireflow'].forEach((f) => require(ROOT + 'js/' + f + '.js'));
global.alert = global.window.alert = function () { };
const argv = process.argv.slice(2), VERBOSE = argv.indexOf('-v') >= 0, EPS = argv.indexOf('--eps') >= 0;
const L = loadLoopedNetwork(EXAMPLE_EXPORTS +
	"\t\tunitKey: unitKey, assembleModel: assembleModel, importInp: importInpFromFile, resetAsk: function () { fireFlowAsk = null; },\n" +
	"\t\tgetDoc: function () { return doc; }, runFireFlowSweep: runFireFlowSweep, fireFlowModel: function () { var m = assembleModel(); fireFlowAtFrame(m); return m; },\n" +
	"\t\tsetAsk: function (k, v) { if (!fireFlowAsk) { fireFlowAsk = fireFlowDefaults(); } fireFlowAsk[k] = v; },\n" +
	"\t\tgetAsk: function () { if (!fireFlowAsk) { fireFlowAsk = fireFlowDefaults(); } return fireFlowAsk; },\n" +
	"\t\tffRun: function () { return fireFlowRun; }, setEngine: function (e) { settings.engine = e; }, setHyd: function (o) { settings.hydraulics = Object.assign({}, settings.hydraulics || {}, o); },\n" +
	"\t\tanalysisModelAt: analysisModelAt, setSelectionList: setSelectionList,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas'); world = el('g', {}, svg);\n\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world); linksLayer = el('g', {}, world);\n\t\t\tnodesLayer = el('g', {}, world); labelsLayer = el('g', {}, world); rubberBandEl = el('line', {}, world); },\n");
L.buildLayers();
const EC = global.EngCalcs;
global.FileReader = function () { this.readAsArrayBuffer = function (file) { const b = new TextEncoder().encode(file._text); this.result = b.buffer.slice(b.byteOffset, b.byteOffset + b.byteLength); if (this.onload) { this.onload({ target: { result: this.result } }); } }; };
const { randomInp } = require('./random-inp.js');
// an EPANET file opened as a visitor opens one (File > Import), in US or SI units
const fromInp = (text, us) => () => { setUnitSet(us ? 'us' : 'si'); L.importInp({ name: 'a.inp', _text: text }); EC.lpnTimeArrived(); };
const MODULE_URL = 'file://' + ROOT + 'js/vendor/epanet-js.js';
let PTOL = 2e-3;                           // m of head; EPANET's own Accuracy of 0.001 is why an extended-period comparison is allowed 6 mm
const GPM = 6.309019640343977e-5;          // m3/s
const FLOW_TOL = 1e-4 * 10000 * GPM;       // the search's own bracket: 1 gpm
// below -10 m both engines print a number for a negative pressure that no pipe would carry (EPANET warns); the tolerance there is relative
const tolOf = (r) => { let m = 0; Object.keys(r.pressures).forEach((k) => { if (r.pressures[k] < m && r.pressures[k] > -1e4) { m = r.pressures[k]; } }); return PTOL + 5e-5 * Math.max(0, -m - 10); };
// a junction no water reaches (a pump or valve shut by its own state, a pipe closed) prints about -1e7 m of head, and the two engines print different numbers
const stranded = (r) => Object.keys(r.pressures).some((k) => r.pressures[k] < -1e4);
const EN_BASEDEMAND = 1, EN_DEMAND = 9, N_PRESS = 11, L_VEL = 9;
let fails = 0;
function ok(name, cond, extra) { if (!cond || VERBOSE) { console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra)); } if (!cond) { fails++; } }
function head(t) { console.log('\n' + t); }

// ---- the reference: EPANET's own engine, the network's own .inp, the fire as an added base demand --------------------------------------
let MOD = null, WS = null, wsN = 0;
async function engine() { if (!MOD) { MOD = await EC.lpnEpanetLoad(MODULE_URL); WS = new MOD.Workspace(); await WS.loadModule(); } }
function reference(model) {
	const built = EC.lpnToInp(model), name = 'f.inp';
	WS.writeFile(name, built.inp);
	const p = new MOD.Project(WS);
	p.open(name, name + '.rpt', name + '.out');
	const nn = p.getCount(0), nl = p.getCount(2), idx = {}, lidx = {}, lids = [];
	for (let i = 1; i <= nn; i++) { idx[p.getNodeId(i)] = i; }
	for (let i = 1; i <= nl; i++) { lidx[p.getLinkId(i)] = i; lids.push(p.getLinkId(i)); }
	const J = model.nodes.filter((n) => n.type === 'junction');
	const base = {};
	J.forEach((n) => { base[n.id] = p.getNodeValue(idx[n.id], EN_BASEDEMAND) * 1e-3; });
	return {
		base, J,
		// one solve with `q` m3/s added at junction `id`; the pressures of every junction and the velocity of every link
		solve(id, q) {
			p.setNodeValue(idx[id], EN_BASEDEMAND, (base[id] + q) * 1e3);
			try { p.solveH(); } catch (e) { p.setNodeValue(idx[id], EN_BASEDEMAND, base[id] * 1e3); return null; }
			const out = { pressures: {}, velocities: {}, delivered: {}, asked: base[id] + q };
			J.forEach((n) => { out.pressures[n.id] = p.getNodeValue(idx[n.id], N_PRESS); });
			out.delivered[id] = p.getNodeValue(idx[id], EN_DEMAND) * 1e-3;   // what the junction actually receives (less than asked under pressure-driven demand)
			lids.forEach((l) => { out.velocities[l] = p.getLinkValue(lidx[l], L_VEL); });
			p.setNodeValue(idx[id], EN_BASEDEMAND, base[id] * 1e3);
			return out;
		},
		close() { try { p.close(); } catch (e) { /* closed */ } }
	};
}
// the largest q in [0, hiQ] with ok(solve(q)); null when even q = 0 fails. Bisection to 1e-9 m3/s.
function bisect(ref, id, hiQ, okFn) {
	const top = ref.solve(id, hiQ);
	if (top && okFn(top)) { return { q: hiQ, atCeiling: true }; }
	let lo = 0, hi = hiQ;
	const r0 = ref.solve(id, 0);
	if (!r0 || !okFn(r0)) { return null; }
	while (hi - lo > 1e-9) { const mid = (lo + hi) / 2, r = ref.solve(id, mid); if (r && okFn(r)) { lo = mid; } else { hi = mid; } }
	return { q: lo, atCeiling: false };
}

// ---- one network, one engine, one set of asks ----------------------------------------------------------------------------------------
// asks are typed in the project's units, as a visitor types them: { required, residual, minPressure, maxVelocity }
async function compare(label, file, dir, engineName, asks, opts) {
	opts = opts || {};
	if (typeof file === 'function') { file(); }
	else {
		const saved = L.acceptImportedText(fs.readFileSync(ROOT + dir + file, 'utf8'));
		if (!saved) { throw new Error('did not open ' + file); }
		L.applySaved(saved); L.buildDom(); L.applyMethodUI();
	}
	// as the page does on opening a project: the clock arrives, and nothing a project before this one started is left running to lay its frame over this one
	if (!opts.keepProject) { EC.lpnTimeArrived(); await settleEpanet(); EC.lpnTimeArrived(); }
	L.setEngine(engineName);
	if (opts.setup) { opts.setup(L.getDoc()); }
	if (!opts.keepProject) { L.resetAsk(); }   // the box as a fresh page load shows it, in this project's units
	// the box as it stands when the project opens, then the typed numbers (in the project's own units, as a visitor types them)
	const dflt = L.getAsk(); if (opts.keepProject) { asks = Object.assign({}, asks); }
	['required', 'residual', 'minPressure', 'maxVelocity'].forEach((k) => {
		L.setAsk(k, asks[k] !== undefined ? String(asks[k]) : (asks[k + 'Factor'] !== undefined ? String(Math.round(+dflt[k] * asks[k + 'Factor'] * 1e4) / 1e4) : dflt[k]));
	});
	L.setAsk('scope', 'all'); L.setAsk('design', 'all'); L.setAsk('when', opts.when || 'now'); if (opts.step !== undefined) { L.setAsk('step', String(opts.step)); }
	const t0 = Date.now();
	await L.runFireFlowSweep();
	const set = L.ffRun();
	if (!set || !set.ok) { ok(label + ': the page ran', false); return; }
	await engine();
	// the typed numbers cross to SI once, with the constants written out here and not read from the page
	{
		const u = { lpn_u_flow: L.unitKey('lpn_u_flow'), lpn_u_pressure: L.unitKey('lpn_u_pressure') }, flowF = { gpm: GPM, lps: 1e-3 }[u.lpn_u_flow], presF = { psi: 0.3048 / 0.4333, mh2o: 1 }[u.lpn_u_pressure];
		if (flowF && asks.required !== undefined && set.results.length) { const r = set.results.filter((x) => x.required !== undefined)[0]; ok(label + ': ' + asks.required + ' ' + u.lpn_u_flow + ' reaches the engine as ' + (asks.required * flowF).toExponential(6) + ' m3/s', Math.abs(r.required - asks.required * flowF) < 1e-9 * Math.abs(asks.required * flowF), r.required); }
		if (presF && asks.residual !== undefined) { ok(label + ': ' + asks.residual + ' ' + u.lpn_u_pressure + ' reaches the engine as ' + (asks.residual * presF).toFixed(4) + ' m', Math.abs(set.residual - asks.residual * presF) < 1e-9, set.residual); }
	}
	const model = opts.model ? opts.model() : L.fireFlowModel();
	const ref = (opts.ref || reference)(model), ceiling = EC.lpnFireFlowDefaults.maxFlow;
	const W = { stat: 0, req: 0, avail: 0, resAt: 0, dFlow: 0, nBelow: 0, nAtLeast: 0, nFail: 0, nPass: 0, nDesign: 0, nLimited: 0, nErr: 0, nNC: 0, nStranded: 0, nShort: 0, nUnsupplied: 0, nLimit: 0, limFlow: 0, nPlain: 0, nParted: 0, nodeMis: 0, linkMis: 0, minusMax: 0 };
	const bad = [], activeValve = model.links.some((l) => l.type === 'valve' && /^(PRV|PSV|FCV)$/i.test(l.valveType || ''));
	for (const rec of set.results) {
		const id = rec.id, minP = set.design ? set.design.minPressure : 0, maxV = set.design ? set.design.maxVelocity : Infinity;
		if (rec.state === 'error' && rec.code === 'solve-did-not-converge' && rec.flowAtFailure === 0) { W.nNC++; W.nPlain++; continue; }   // the built-in solver does not settle the network with no fire at all: not a fire flow question
		if (rec.state === 'error') { W.nErr++; bad.push(id + ': page error ' + rec.code + (rec.issues && rec.issues.length ? ' ' + JSON.stringify(rec.issues).slice(0, 200) : '')); continue; }
		if (rec.unsupplied) {
			// a junction no open pipe reaches: the page's model leaves it out. EPANET on the file as written prints it at about -1e7 m of head
			W.nUnsupplied++;
			if (rec.state !== 'fail' || rec.code !== 'below-residual-at-rest') { bad.push(id + ': no open pipe reaches it, page ' + rec.state + ' ' + rec.code); }
			if (opts.inpText) {
				const nm = 'u.inp'; WS.writeFile(nm, opts.inpText);
				const pp = new MOD.Project(WS); pp.open(nm, nm + '.rpt', nm + '.out'); pp.solveH();
				const pr = pp.getNodeValue(pp.getNodeIndex(id), N_PRESS); pp.close();
				if (!(pr < set.residual)) { bad.push(id + ': EPANET holds ' + pr.toFixed(3) + ' m at a junction the page says no pipe reaches'); }
			}
			continue;
		}
		const r0 = ref.solve(id, 0);
		if (!r0) { W.nNC++; continue; }
		const resid = set.residual, req = rec.required;
		// a junction no water reaches has a head of about -1e7 m in both engines, and the two print different numbers: only that it is under the residual is compared
		const cut = r0.pressures[id] < -1e4;
		if (!cut) {
			const dS = Math.abs(rec.staticPressure - r0.pressures[id]);
			W.stat = Math.max(W.stat, dS);
			if (dS > tolOf(r0)) {
				// the two engines part with NO fire drawn: a PRV, PSV or FCV that each settles in its own state (audit 5, finding 3). Not a fire flow
				// question, counted and not hidden; in a network with no such valve it is a failure
				W.nParted++; W.nNC++;
				if (!activeValve) { bad.push(id + ': static pressure page ' + rec.staticPressure.toFixed(4) + ', EPANET ' + r0.pressures[id].toFixed(4)); }
				continue;
			}
		}
		// a junction holds the residual AND receives the whole fire flow: under pressure-driven demand EPANET gives it less when the pressure is low
		// pressure-driven: the shortfall is read against the solve's own accuracy (1e-3 of what was asked), as the page reads it
		const shortTol = (r) => 1e-9 + 1e-3 * Math.abs(r.asked);
		const okSelf = (r) => r.pressures[id] >= resid && (r.asked - r.delivered[id]) <= shortTol(r);
		// at rest
		if (r0.pressures[id] < resid - PTOL) {
			if (rec.code !== 'below-residual-at-rest' || rec.state !== 'fail') { bad.push(id + ': EPANET has ' + r0.pressures[id].toFixed(3) + ' m at rest, under the residual ' + resid.toFixed(3) + '; page code ' + rec.code); }
			W.nBelow++; continue;
		}
		if (r0.pressures[id] < resid) { W.nNC++; continue; }   // inside the tolerance of the residual at rest
		if (rec.code === 'below-residual-at-rest' && rec.reason !== 'demand-short') { bad.push(id + ': page says below residual at rest (' + rec.staticPressure.toFixed(4) + '), EPANET ' + r0.pressures[id].toFixed(4)); continue; }
		if (r0.asked - r0.delivered[id] > shortTol(r0)) {
			// holds the residual yet is not given its own demand: one pressure scales every demand at the node, so no added flow is delivered in full
			W.nShort++;
			if (rec.state !== 'fail' || rec.code !== 'below-residual-at-rest' || rec.reason !== 'demand-short' || rec.available !== undefined) { bad.push(id + ': EPANET gives it ' + (r0.delivered[id] / GPM).toFixed(2) + ' of ' + (r0.asked / GPM).toFixed(2) + ' gpm with no fire; page ' + rec.state + ' ' + rec.code + ' ' + rec.reason + ' ' + rec.available); }
			continue;
		}
		const rq = ref.solve(id, req);
		if (!rq) { W.nNC++; continue; }
		{
			const dR = Math.abs(rec.pressureAtRequired - rq.pressures[id]);
			if (stranded(rq)) { W.nStranded++; } else { W.req = Math.max(W.req, dR); }
			if (dR > tolOf(rq) && !stranded(rq)) { bad.push(id + ': pressure at the required ' + (req / GPM).toFixed(1) + ' gpm: page ' + rec.pressureAtRequired.toFixed(4) + ', EPANET ' + rq.pressures[id].toFixed(4)); }
		}
		// the verdict at the required flow
		const margin = rq.pressures[id] - resid;
		if (Math.abs(margin) > PTOL && (rec.holdsAtRequired !== okSelf(rq))) { bad.push(id + ': holds at required: page ' + rec.holdsAtRequired + ', EPANET pressure ' + rq.pressures[id].toFixed(4) + ' vs residual ' + resid.toFixed(4) + ', receives ' + (rq.delivered[id] / GPM).toFixed(1) + ' of ' + (rq.asked / GPM).toFixed(1) + ' gpm'); }
		// the available flow
		const b = bisect(ref, id, ceiling, okSelf);
		if (!b) { W.nNC++; continue; }
		if (b.atCeiling) {
			W.nAtLeast++;
			if (!rec.atLeast) { bad.push(id + ': EPANET holds the residual at the ceiling, page says ' + (rec.available / GPM).toFixed(1) + ' gpm'); }
		} else {
			if (rec.atLeast) { bad.push(id + ': page says at least the ceiling, EPANET ' + (b.q / GPM).toFixed(1) + ' gpm'); }
			else {
				const d = b.q - rec.available;
				W.dFlow = Math.max(W.dFlow, Math.abs(d));
				// the page's flow must hold the residual in EPANET, and the next 1.01 brackets above must not hold it
				const at = ref.solve(id, rec.available), over = ref.solve(id, rec.available + FLOW_TOL * 1.01);
				if (at) { W.avail = Math.max(W.avail, Math.max(0, resid - at.pressures[id])); }
				if (rec.residualAt !== undefined && at) { const dA = Math.abs(rec.residualAt - at.pressures[id]); if (!stranded(at)) { W.resAt = Math.max(W.resAt, dA); } if (dA > tolOf(at) && !stranded(at)) { bad.push(id + ': pressure at the available ' + (rec.available / GPM).toFixed(1) + ' gpm: page ' + rec.residualAt.toFixed(4) + ', EPANET ' + at.pressures[id].toFixed(4)); } }
				if (at && !stranded(at) && at.pressures[id] < resid - tolOf(at)) { bad.push(id + ': at the page\'s ' + (rec.available / GPM).toFixed(1) + ' gpm EPANET holds ' + at.pressures[id].toFixed(4) + ' m, under the residual ' + resid.toFixed(4)); }
				if (at && !stranded(at) && (at.asked - at.delivered[id]) > 2e-3 * Math.abs(at.asked) + 1e-9) { bad.push(id + ': at the page\'s ' + (rec.available / GPM).toFixed(1) + ' gpm EPANET gives the junction ' + (at.delivered[id] / GPM).toFixed(1) + ' of the ' + (at.asked / GPM).toFixed(1) + ' gpm asked'); }
				if (over && !stranded(over) && !stranded(at || over) && okSelf(over) && over.pressures[id] > resid + PTOL) { bad.push(id + ': ' + (FLOW_TOL / GPM * 1.01).toFixed(2) + ' gpm above the page\'s ' + (rec.available / GPM).toFixed(1) + ' EPANET still holds ' + over.pressures[id].toFixed(4) + ' m'); }
				if (d < -FLOW_TOL * 0.01 && at && at.pressures[id] >= resid - PTOL) { W.minusMax = Math.max(W.minusMax, -d); }   // over by less than the solver tolerance is not a defect; counted
			}
		}
		// meets / fails
		const refMeets = b.atCeiling || b.q >= req;
		if (Math.abs(b.q - req) > FLOW_TOL * 2 && !b.atCeiling) {
			const failsPage = rec.state === 'fail';
			if (failsPage === refMeets) { bad.push(id + ': page ' + rec.state + ', EPANET available ' + (b.q / GPM).toFixed(1) + ' gpm against required ' + (req / GPM).toFixed(1)); }
		}
		// the design half at the required flow
		if (set.design) {
			// a junction already under the minimum with NO fire drawn is not the fire's doing and is not counted against it (2026-12-21)
			const refNodes = {}, nearNodes = {}, restLow = {};
			ref.J.forEach((n) => { if (n.id === id) { return; } if (r0.pressures[n.id] < minP - PTOL) { restLow[n.id] = true; return; } if (r0.pressures[n.id] < minP + PTOL) { nearNodes[n.id] = true; } const p = rq.pressures[n.id]; if (p < minP - PTOL) { refNodes[n.id] = p; } else if (p < minP + PTOL) { nearNodes[n.id] = true; } });
			const pageNodes = {}; ((rec.effects && rec.effects.nodes) || []).forEach((e) => { pageNodes[e.id] = e.pressure; });
			Object.keys(refNodes).forEach((k) => { if (!(k in pageNodes)) { W.nodeMis++; bad.push(id + ': EPANET has ' + k + ' at ' + refNodes[k].toFixed(3) + ' m (min ' + minP.toFixed(3) + '), page does not flag it'); } });
			Object.keys(pageNodes).forEach((k) => { if (!(k in refNodes) && !nearNodes[k]) { W.nodeMis++; bad.push(id + ': page flags ' + k + ' at ' + pageNodes[k].toFixed(3) + ', EPANET ' + (rq.pressures[k] === undefined ? '?' : rq.pressures[k].toFixed(3))); } });
			const refLinks = {}; Object.keys(rq.velocities).forEach((l) => { if (rq.velocities[l] > maxV + 1e-4 && !(r0.velocities[l] > maxV - 1e-4)) { refLinks[l] = true; } });
			const pageLinks = {}; ((rec.effects && rec.effects.links) || []).forEach((e) => { pageLinks[e.id] = e.velocity; });
			Object.keys(refLinks).forEach((k) => { if (!(k in pageLinks)) { W.linkMis++; bad.push(id + ': EPANET has pipe ' + k + ' over the velocity limit (' + rq.velocities[k].toFixed(3) + '), page does not flag it'); } });
			Object.keys(pageLinks).forEach((k) => { if (!(k in refLinks) && !(Math.abs(rq.velocities[k] - maxV) < 1e-3)) { W.linkMis++; bad.push(id + ': page flags pipe ' + k + ' at ' + pageLinks[k].toFixed(3) + ', EPANET ' + (rq.velocities[k] === undefined ? '?' : rq.velocities[k].toFixed(3))); } });
			// CONSTRAINED: the largest flow with the junction at its residual and every other junction that held the minimum with no fire still at it
			if (rec.holdsAtRequired) {
				const okAll = (r) => r.pressures[id] >= resid && ref.J.every((n) => n.id === id || restLow[n.id] || r.pressures[n.id] >= minP);
				const c = bisect(ref, id, req * 1.0000001 > ceiling ? ceiling : req * 1.0000001, okAll);
				const flagged = rec.state === 'design';
				const refLimited = !c || (!c.atCeiling && c.q < req - FLOW_TOL * 0.05);
				if (refLimited) { W.nLimited++; }
				if (Math.abs((c ? c.q : 0) - req) > 1e-5 && flagged !== refLimited && Object.keys(nearNodes).length === 0) { bad.push(id + ': design issue flagged ' + flagged + ', EPANET limited by another junction ' + refLimited); }
			}
			// THE JUNCTION OR PIPE THAT GIVES OUT FIRST (rec.limit): the largest flow up to the available at which no other junction that held the
			// minimum with no fire falls under it and no pipe runs over the velocity limit, by an independent bisection, and the junction EPANET has under the minimum just above it
			if (b.q > FLOW_TOL && !rec.floorHeld) {
				const okOthers = (r) => ref.J.every((n) => n.id === id || restLow[n.id] || r.pressures[n.id] >= minP)
					&& Object.keys(r.velocities).every((l) => r.velocities[l] <= maxV + 1e-4 || r0.velocities[l] > maxV - 1e-4);   // a pipe over its velocity limit ends the flow too
				const cl = bisect(ref, id, b.atCeiling ? ceiling : b.q, okOthers);
				// a neighbour that gives out within the search's own bracket of the available flow is the same flow, as far as the page can tell
				if (cl && Object.keys(nearNodes).length === 0 && (cl.atCeiling || cl.q < b.q - FLOW_TOL * 1.01 || rec.limit)) {
					if (cl.atCeiling) { if (rec.limit) { bad.push(id + ': page says ' + rec.limit.id + ' gives out at ' + (rec.limit.flow / GPM).toFixed(1) + ' gpm, EPANET has nobody under the minimum up to ' + (b.q / GPM).toFixed(1)); } }
					else if (!rec.limit) { bad.push(id + ': EPANET has a neighbour giving out at ' + (cl.q / GPM).toFixed(1) + ' gpm, page names none'); }
					else {
						W.nLimit++;
						const dL = cl.q - rec.limit.flow;
						W.limFlow = Math.max(W.limFlow, Math.abs(dL));
						// each bisection stops within one bracket of the true limit, so the two agree within two
						if (dL > FLOW_TOL * 2.01 || dL < -FLOW_TOL * 0.01 - 1e-9) { bad.push(id + ': neighbour gives out at ' + (cl.q / GPM).toFixed(2) + ' gpm, page ' + (rec.limit.flow / GPM).toFixed(2)); }
						const above = ref.solve(id, cl.q + 2 * FLOW_TOL);
						if (above && !(above.pressures[rec.limit.id] < minP + PTOL || above.velocities[rec.limit.id] > maxV - 1e-3)) { bad.push(id + ': page names ' + rec.limit.id + ' as the first to give out, EPANET holds it at ' + (above.pressures[rec.limit.id] === undefined ? 'velocity ' + above.velocities[rec.limit.id] : above.pressures[rec.limit.id].toFixed(3)) + ' m (min ' + minP.toFixed(3) + ')'); }
					}
				}
			}
		}
		if (rec.state === 'pass') { W.nPass++; } else if (rec.state === 'fail') { W.nFail++; } else if (rec.state === 'design') { W.nDesign++; }
	}
	ref.close();
	const sec = ((Date.now() - t0) / 1000).toFixed(0);
	ok(label + ' [' + engineName + ']: ' + set.results.length + ' junctions (pass ' + W.nPass + ', fail ' + W.nFail + ', design ' + W.nDesign + ', at least ' + W.nAtLeast + ', under at rest ' + W.nBelow + (W.nLimited ? ', limited by another junction ' + W.nLimited : '') + (W.nLimit ? ', first to give out named ' + W.nLimit + ' (flow within ' + (W.limFlow / GPM).toFixed(2) + ' gpm)' : '') +
		(W.nShort ? ', short of its own demand at rest ' + W.nShort : '') + (W.nUnsupplied ? ', no open pipe reaches ' + W.nUnsupplied : '') + (W.nErr ? ', page error ' + W.nErr : '') + (W.nNC ? ', not comparable ' + W.nNC + (W.nPlain ? ' (' + W.nPlain + ' the built-in solver does not settle with no fire)' : '') + (W.nParted ? ' (' + W.nParted + ' the engines part with no fire, a valve in its own state)' : '') : '') + (W.nStranded ? ', ' + W.nStranded + ' strand a junction at the required flow (not compared)' : '') + ')  static ' + W.stat.toExponential(1) + ' m, at required ' + W.req.toExponential(1) + ' m, residual at available ' + W.resAt.toExponential(1) +
		' m, flow below true max ' + (W.dFlow / GPM).toFixed(2) + ' gpm, ' + sec + ' s', bad.length === 0 && W.nErr === 0);
	bad.slice(0, 8).forEach((b) => console.log('       ' + b));
	if (bad.length > 8) { console.log('       ... and ' + (bad.length - 8) + ' more'); }
	return { set, W };
}

// EPANET's own extended-period run to reporting time `t` (hydraulic steps, tank levels and controls all its own), then the fire as a second demand
// on the junction, solved again at that same instant. This is the reference for "fire flow at a reporting step": nothing of ours lays a tank level or a
// pump status over the network, EPANET is simply left running to that time with the fire opened there.
function epsReference(t) {
	return (model) => {
		const mm = JSON.parse(JSON.stringify(model));
		mm.time = mm.time || {}; mm.time.times = Object.assign({}, EC.lpnTimesDefaults(), mm.time.times || {});
		mm.time.times.duration = Math.max(t, mm.time.times.duration || 0);
		const built = EC.lpnToInp(mm, { eps: true }), name = 'e.inp';
		WS.writeFile(name, built.inp);
		const p = new MOD.Project(WS);
		p.open(name, name + '.rpt', name + '.out');
		const nn = p.getCount(0), nl = p.getCount(2), idx = {}, lidx = {}, lids = [];
		for (let i = 1; i <= nn; i++) { idx[p.getNodeId(i)] = i; }
		for (let i = 1; i <= nl; i++) { lidx[p.getLinkId(i)] = i; lids.push(p.getLinkId(i)); }
		const J = mm.nodes.filter((n) => n.type === 'junction'), dmult = (mm.hydraulics && typeof mm.hydraulics.demandMultiplier === 'number') ? mm.hydraulics.demandMultiplier : 1;
		p.openH(); p.initH(0);
		for (;;) { const tt = p.runH(); if (tt >= t) { break; } if (p.nextH() <= 0) { break; } }
		// a flat pattern of 1: a demand with no pattern is given the project's default one, and a fire is not scaled by the time of day
		p.addPattern('FIRE1'); p.setPattern(p.getPatternIndex('FIRE1'), [1]);
		J.forEach((n) => { p.addDemand(idx[n.id], 0, 'FIRE1', 'fire'); });
		const dIdx = {}; J.forEach((n) => { dIdx[n.id] = p.getDemandIndex(idx[n.id], 'fire'); });
		const base = {}; J.forEach((n) => { base[n.id] = p.getNodeValue(idx[n.id], EN_DEMAND) * 1e-3; });   // what each junction draws at this instant, pattern in
		return {
			base, J,
			solve(id, q) {
				p.setBaseDemand(idx[id], dIdx[id], q * 1e3 / dmult);
				try { p.runH(); } catch (e) { p.setBaseDemand(idx[id], dIdx[id], 0); return null; }
				const out = { pressures: {}, velocities: {}, delivered: {}, asked: base[id] + q };
				J.forEach((n) => { out.pressures[n.id] = p.getNodeValue(idx[n.id], N_PRESS); });
				lids.forEach((l) => { out.velocities[l] = p.getLinkValue(lidx[l], L_VEL); });
				out.delivered[id] = p.getNodeValue(idx[id], EN_DEMAND) * 1e-3;
				p.setBaseDemand(idx[id], dIdx[id], 0);
				return out;
			},
			close() { try { p.closeH(); p.close(); } catch (e) { /* closed */ } }
		};
	};
}
async function epsSection() {
	head('NET3 AT REPORTING STEPS (extended period, EPANET engine): the page\'s Run at a step against EPANET run to that time with the fire opened');
	const saved = L.acceptImportedText(fs.readFileSync(ROOT + 'dev/water-network-examples/Net3.lwn', 'utf8'));
	L.applySaved(saved); L.buildDom(); L.applyMethodUI(); L.setEngine('epanet');
	EC.lpnTimeArrived(); EC.lpnTimeRunNow();
	const t0 = Date.now();
	while (EC.lpnTimeRunState().frames === 0 && Date.now() - t0 < 120000) { await new Promise((r) => setTimeout(r, 25)); }
	ok('the Net3 run produced frames', EC.lpnTimeRunState().frames === 25);
	const U = { required: 1000, residual: 20, minPressure: 20, maxVelocity: 10 };
	PTOL = 6e-3;
	for (const t of [0, 3600, 7 * 3600, 13 * 3600, 20 * 3600]) {
		await compare('Net3 at ' + EC.lpnFormatTime(t), () => { }, '', 'epanet', U, { keepProject: true, when: 'hour', step: t, ref: epsReference(t) });
	}
	PTOL = 2e-3;
	// the whole run: each junction's lowest available flow over the steps is the smallest of the steps' own answers
	const per = {}, frames = [];
	for (let t = 0; t <= 24 * 3600; t += 3600) { frames.push(t); }
	for (const t of frames) {
		L.setAsk('when', 'hour'); L.setAsk('step', String(t)); L.setAsk('design', 'off');
		await L.runFireFlowSweep();
		L.ffRun().results.forEach((r) => { (per[r.id] = per[r.id] || []).push(r.available === undefined ? -1 : r.available); });
	}
	L.setAsk('when', 'all'); await L.runFireFlowSweep();
	const all = L.ffRun(); let worstD = 0, nMin = 0, bad = [];
	all.results.forEach((r) => {
		const steps = per[r.id] || [], m = Math.min.apply(null, steps);
		if (m < 0) { if (r.available !== undefined) { bad.push(r.id + ': below the residual at rest at a step, page lowest ' + (r.available / GPM).toFixed(1)); } return; }
		nMin++; worstD = Math.max(worstD, Math.abs(r.available - m));
		if (Math.abs(r.available - m) > FLOW_TOL * 1.5) { bad.push(r.id + ': lowest over the run ' + (r.available / GPM).toFixed(1) + ' gpm, smallest of the steps ' + (m / GPM).toFixed(1)); }
	});
	ok('Net3, whole run: the lowest available flow of ' + nMin + ' junctions is the smallest over the ' + frames.length + ' steps (worst ' + (worstD / GPM).toFixed(2) + ' gpm)', bad.length === 0, bad.slice(0, 4).join(' | '));
}

// the required pressure in the file's own pressure unit (psi in the US files, metres in the SI ones), a little above the residual so a junction can hold the
// residual and still be given less than it asks for
function pdaSetup(reqPressure) {
	return () => { L.setHyd({ demandModel: 'PDA', minPressure: 0, reqPressure, pressureExponent: 0.5 }); };
}
// a reservoir at 60 m feeding a loop, with a hydrant on a dead end of 100 mm main two pipes long
function deadEndInp(us) {
	const m2ft = 3.28084, lps2gpm = 15.8503, mm2in = 1 / 25.4, f = (v) => String(Math.round(v * 1e4) / 1e4), Lg = (v) => f(us ? v * m2ft : v), Qf = (v) => f(us ? v * lps2gpm : v), Dm = (v) => f(us ? v * mm2in : v);
	return ['[JUNCTIONS]', ['A', Lg(2), Qf(2)], ['B', Lg(3), Qf(1.5)], ['C', Lg(4), Qf(1)], ['D', Lg(5), Qf(0.5)], ['E', Lg(5), Qf(0.2)], '[RESERVOIRS]', ['R', Lg(75)], '[PIPES]',
		['P1', 'R', 'A', Lg(300), Dm(250), 120, 0, 'Open'], ['P2', 'A', 'B', Lg(400), Dm(200), 120, 0, 'Open'], ['P3', 'B', 'C', Lg(400), Dm(150), 120, 0, 'Open'], ['P4', 'A', 'C', Lg(600), Dm(150), 120, 0, 'Open'],
		['P5', 'C', 'D', Lg(350), Dm(100), 120, 0, 'Open'], ['P6', 'D', 'E', Lg(300), Dm(75), 120, 0, 'Open'],
		'[OPTIONS]', 'Units ' + (us ? 'GPM' : 'LPS'), 'Headloss H-W', '[END]'].map((x) => Array.isArray(x) ? x.join('  ') : x).join('\n') + '\n';
}
// the source is strong and close to B; C sits high on a small pipe off B, so a fire at B or A pulls C under its minimum before B itself runs out
function limitedInp(us) {
	const m2ft = 3.28084, lps2gpm = 15.8503, mm2in = 1 / 25.4, f = (v) => String(Math.round(v * 1e4) / 1e4), Lg = (v) => f(us ? v * m2ft : v), Qf = (v) => f(us ? v * lps2gpm : v), Dm = (v) => f(us ? v * mm2in : v);
	return ['[JUNCTIONS]', ['A', Lg(0), Qf(1)], ['B', Lg(0), Qf(1)], ['C', Lg(40.45), Qf(1.5)], ['D', Lg(0), Qf(1)], '[RESERVOIRS]', ['R', Lg(55)], '[PIPES]',
		['P1', 'R', 'A', Lg(200), Dm(300), 120, 0, 'Open'], ['P2', 'A', 'B', Lg(300), Dm(300), 120, 0, 'Open'], ['P3', 'A', 'C', Lg(500), Dm(100), 120, 0, 'Open'], ['P4', 'B', 'D', Lg(400), Dm(150), 120, 0, 'Open'],
		'[OPTIONS]', 'Units ' + (us ? 'GPM' : 'LPS'), 'Headloss H-W', '[END]'].map((x) => Array.isArray(x) ? x.join('  ') : x).join('\n') + '\n';
}

(async function () {
	setUnitSet('us');
	await warmEpanet();
	const US = { required: 1000, residual: 20, minPressure: 20, maxVelocity: 10 }, SI = { required: 60, residual: 14, minPressure: 14, maxVelocity: 3 };
	const NETS = [
		['Net1 US', 'Net1.lwn', 'dev/water-network-examples/', US], ['Net1 SI', 'Net1-SI.lwn', 'dev/water-network-examples/', SI],
		['Net2 US', 'Net2.lwn', 'dev/water-network-examples/', US], ['Net2 SI', 'Net2-Branford-CT-SI.lwn', 'dev/water-network-examples/', SI],
		['Net3 US', 'Net3.lwn', 'dev/water-network-examples/', US], ['Net3 SI', 'Net3-Novato-CA-World-SI.lwn', 'dev/water-network-examples/', SI],
		['Johnson City extension US', 'Fire-flow-extension.lwn', 'examples/', US], ['Johnson City extension SI', 'Fire-flow-extension-SI.lwn', 'examples/', SI],
		['Community well and tank US', 'Community-well-tank.lwn', 'examples/', { required: 500, residual: 20, minPressure: 35, maxVelocity: 10 }],
		['Elm Street Center', 'Elm-Street-Center.lwn', 'examples/', US]
	];
	for (const eng of ['native', 'epanet']) {
		head('ONE INSTANT, ' + (eng === 'native' ? 'BUILT-IN SOLVER' : 'EPANET ENGINE'));
		for (const n of NETS) { await compare(n[0], n[1], n[2], eng, n[3]); }
		// other asks: a small required flow, a large one, a high residual, a low one, the design minimum above and below the residual
		for (const n of NETS.slice(0, 8)) {
			await compare(n[0] + ', required x0.3, residual x2', n[1], n[2], eng, Object.assign({}, n[3], { required: undefined, requiredFactor: 0.3, residual: undefined, residualFactor: 2, minPressureFactor: 1.5 }));
			await compare(n[0] + ', required x3, residual x0.4', n[1], n[2], eng, Object.assign({}, n[3], { required: undefined, requiredFactor: 3, residual: undefined, residualFactor: 0.4, minPressureFactor: 0.6 }));
		}
	}
	head('HYDRANTS ON DEAD ENDS, AND A JUNCTION LIMITED BY ANOTHER');
	for (const eng of ['native', 'epanet']) {
		for (const us of [false, true]) {
			await compare('dead ends ' + (us ? 'US' : 'SI'), fromInp(deadEndInp(us), us), '', eng, { requiredFactor: 0.2 });
			await compare('limited by a high neighbour ' + (us ? 'US' : 'SI'), fromInp(limitedInp(us), us), '', eng, { requiredFactor: 0.4 });
		}
	}
	head('SEEDED RANDOM NETWORKS (branches, loops, a tank, a pump, valves, check valves, a closed pipe)');
	for (const eng of ['native', 'epanet']) {
		for (let seed = 1; seed <= (+((argv.find((a) => /^--fuzz=/.test(a)) || '--fuzz=24').slice(7))); seed++) {
			const us = seed % 2 === 0;
			await compare('random ' + seed + (us ? ' US' : ' SI'), fromInp(randomInp(seed, us, seed % 3 === 0), us), '', eng, { requiredFactor: [0.1, 0.3, 1][seed % 3], residualFactor: [1, 0.5, 1.5][seed % 3] }, { inpText: randomInp(seed, us, seed % 3 === 0) });
		}
	}
	head('PRESSURE-DRIVEN DEMAND (the file states a required pressure above the residual)');
	for (const n of [NETS[0], NETS[1], NETS[4], NETS[6]]) {
		const us = /US/.test(n[0]);
		for (const eng of ['native', 'epanet']) { await compare(n[0] + ', pressure-driven, required pressure ' + (us ? 40 : 28), n[1], n[2], eng, n[3], { setup: pdaSetup(us ? 40 : 28) }); }
		// the required pressure a hair (0.01 m) above the residual: the shortfall is inside the solve's accuracy until the pressure falls well under it
		for (const eng of ['native', 'epanet']) { const pr = us ? n[3].residual + 0.01 * 0.4333 / 0.3048 : n[3].residual + 0.01; await compare(n[0] + ', pressure-driven, required pressure residual + 0.01 m', n[1], n[2], eng, n[3], { setup: pdaSetup(pr) }); }
		// a required pressure above the pressure at rest of several junctions (Net3 pump shut, Net1 at its lowest): short of their own demand with no fire
		for (const eng of ['native', 'epanet']) { await compare(n[0] + ', pressure-driven, required pressure ' + (us ? 90 : 63), n[1], n[2], eng, n[3], { setup: pdaSetup(us ? 90 : 63) }); }
	}
	if (EPS) { await epsSection(); }   // last: it leaves a run on the clock that the one-instant sections above would inherit
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall ok');
	process.exit(fails ? 1 : 0);
}()).catch((e) => { console.error(e); process.exit(1); });
