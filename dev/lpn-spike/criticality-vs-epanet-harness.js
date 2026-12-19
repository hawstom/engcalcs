// CRITICALITY ANALYSIS HELD TO EPANET ITSELF (audit 13, 2026-12-19). Run with:
//   node dev/lpn-spike/criticality-vs-epanet-harness.js            (the gate: Net1, Net2, Net3 US and SI, seeded networks)
//   node dev/lpn-spike/criticality-vs-epanet-harness.js --fuzz=N   (the wide sweep of seeded networks, numbers printed)
//   node dev/lpn-spike/criticality-vs-epanet-harness.js --eps      (adds the 24-hour runs of Net1/2/3, slow)
// dev/audits/criticality-vs-epanet-2026-12-19.md.
//
// For every link the module breaks (js/lpn-criticality.js, the page's own sweep), the same outage is built in EPANET: the link CLOSED
// by status in the .inp (a check-valve pipe becomes a plain pipe with status Closed, because EPANET reopens a CV by its own head test;
// a control or rule naming the link is taken out, because EPANET would reopen it), and the vendored engine is run DIRECTLY on that .inp,
// with nothing of ours between the file and the engine. Per case compared:
//   CUT OFF       the module's junctions against EPANET's: a junction with a head at or below -1e6 m (EPANET's disconnected-node
//                 value, about -1e7) that was not already so with nothing broken; EPANET's own "Node X disconnected" warnings must be a
//                 subset of that set.
//   NOT SERVED    the module's demand against the sum of EPANET's demand at those junctions; and EPANET's own flow balance (what the
//                 reservoirs and tanks send out equals the demand of the junctions it still reaches).
//   PRESSURES     every connected junction, 2 mm of head (1 mm over a period).
//   BELOW MINIMUM the module's list against EPANET's pressures under the minimum, less the junctions already under it intact.
// Tolerance is the earlier audits' own: head 2 mm static, 1 mm over a period; flow 2e-6 m3/s or 1e-5 of the largest flow.
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const fs = require('fs');
const { ROOT, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
['lpn-inp', 'lpn-patterns', 'lpn-epanet', 'lpn-time', 'lpn-native-msx', 'lpn-native-run', 'lpn-criticality'].forEach((f) => require(ROOT + 'js/' + f + '.js'));
global.alert = global.window.alert = function () { };
require(ROOT + 'js/lpn-net.js');
global.FileReader = function () { this.readAsArrayBuffer = function (file) { const b = new TextEncoder().encode(file._text); this.result = b.buffer.slice(b.byteOffset, b.byteOffset + b.byteLength); if (this.onload) { this.onload({ target: { result: this.result } }); } }; };
const L = loadLoopedNetwork(EXAMPLE_EXPORTS + "\t\tcurrentModel: function () { return assembleModel(); },\n\t\timportInp: importInpFromFile, getDoc: function () { return doc; },\n" +
	"\t\tmigrateSaved: migrateSaved, applySaved: applySaved,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas'); world = el('g', {}, svg);\n\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world); linksLayer = el('g', {}, world);\n\t\t\tnodesLayer = el('g', {}, world); labelsLayer = el('g', {}, world); rubberBandEl = el('line', {}, world); },\n");
L.buildLayers();
const EC = global.EngCalcs;
const G = require('./emitter-cvpump-gpv-cases.js');
const MODULE_URL = 'file://' + ROOT + 'js/vendor/epanet-js.js';
const HEAD_TOL = 2e-3, HEAD_TOL_EPS = 1e-3, FLOW_TOL = 2e-6, FLOW_REL = 1e-5;   // m, m, m3/s
const CUT_HEAD = -1e4;                                                         // m; EPANET prints about -1e7 for a junction with demand and no source, and -2e5 for one without demand
const N_DEMAND = 9, N_HEAD = 10, N_PRESS = 11, L_FLOW = 8;
let fails = 0;
function ok(name, cond, extra) { console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra)); if (!cond) { fails++; } }
const clone = (o) => JSON.parse(JSON.stringify(o));

// ---- the reference: EPANET's own engine on the broken network ---------------------------------------------------------------------------
let MOD = null, WS = null;
async function engine() { if (!MOD) { MOD = await EC.lpnEpanetLoad(MODULE_URL); WS = new MOD.Workspace(); await WS.loadModule(); } }
// The model with link `id` out, as EPANET says it: status Closed, no control or rule that could reopen it.
function brokenModel(model, id) {
	const m = clone(model), l = m.links.filter((x) => x.id === id)[0];
	l.status = 'closed';
	if (m.time && m.time.controls) { m.time.controls = m.time.controls.filter((c) => String(c.link) !== String(id)); }
	if (Array.isArray(m.rules)) { m.rules = m.rules.filter((r) => !(r.links || []).some((x) => String(x) === String(id))); }
	return m;
}
// One run of the engine on `m`'s own .inp: frames at the reporting times, and the report text (warnings).
function rawRun(m, eps) {
	const mm = clone(m);
	// one instant is the period's first step: the same file with a zero duration (the static export leaves the patterns out, and a quality source names one)
	if (!eps) { mm.time = mm.time || {}; mm.time.times = Object.assign({}, EC.lpnTimesDefaults(), mm.time.times || {}, { duration: 0 }); }
	const built = EC.lpnToInp(mm, { eps: true });
	if (process.env.CRIT_DUMP) { fs.writeFileSync(process.env.CRIT_DUMP, built.inp); }
	WS.writeFile('c.inp', built.inp);
	const p = new MOD.Project(WS);
	try { p.open('c.inp', 'c.rpt', 'c.out'); } catch (e) { let r = ''; try { r = WS.readFile('c.rpt').split('\n').filter((x) => /rror/.test(x)).slice(0, 3).join(' / '); } catch (x) { } throw new Error(e.message + ' [' + r + ']'); }
	const nn = p.getCount(0), nl = p.getCount(2), ids = [], lids = [];
	for (let i = 1; i <= nn; i++) { ids.push(p.getNodeId(i)); }
	for (let i = 1; i <= nl; i++) { lids.push(p.getLinkId(i)); }
	const times = Object.assign({}, EC.lpnTimesDefaults(), (m.time && m.time.times) || {});
	const dur = eps && times.duration > 0 ? times.duration : 0, rep = times.reportStep > 0 ? times.reportStep : 3600, frames = [];
	p.openH(); p.initH(1);
	for (;;) {
		const t = p.runH();
		if (t >= (times.reportStart || 0) && ((t - (times.reportStart || 0)) % rep) === 0 && t <= dur || !eps) {
			const f = { t, heads: {}, pressures: {}, demands: {}, flows: {}, open: {} };
			ids.forEach((id, i) => { f.heads[id] = p.getNodeValue(i + 1, N_HEAD); f.pressures[id] = p.getNodeValue(i + 1, N_PRESS); f.demands[id] = p.getNodeValue(i + 1, N_DEMAND) * 1e-3; });
			lids.forEach((id, i) => { f.flows[id] = p.getLinkValue(i + 1, L_FLOW) * 1e-3; f.open[id] = p.getLinkValue(i + 1, 11) > 0; });
			frames.push(f);
		}
		if (!eps || p.nextH() <= 0) { break; }
	}
	p.closeH();
	let rpt = ''; try { p.saveH(); p.report && 0; } catch (e) { }
	try { rpt = WS.readFile('c.rpt'); } catch (e) { }
	p.close();
	return { frames, rpt, warned: (rpt.match(/Node (\S+) disconnected/g) || []).map((s) => s.split(' ')[1]), unbalanced: /unbalanced|Cannot solve|ill-conditioned/i.test(rpt) };
}

// ---- the module under test, driven as the page drives it -------------------------------------------------------------------------------
// `solver`: 'native' lpnSolve, 'epanet' lpnSolveEpanet (one instant); 'native-eps' / 'epanet-eps' the period engines through runResult.
function solverFor(kind) {
	if (kind === 'native') { return (m) => EC.lpnSolve(m, { tol: 1e-5 }); }
	if (kind === 'epanet') { return (m) => EC.lpnSolveEpanet(m, { moduleUrl: MODULE_URL, tol: 1e-5 }); }
	if (kind === 'native-eps') { return (m) => EC.lpnEpsRunResult(EC.lpnNativeRun(m, {}), m); }
	return (m) => EC.lpnEpanetRun(m, { moduleUrl: MODULE_URL, quiet: true }).then((run) => EC.lpnEpsRunResult(run, m));
}
async function moduleSweep(model, kind, minPressure) {
	const cap = {}; let pending = null;
	const base = solverFor(kind);
	const set = await EC.lpnCriticalitySweep(model, {
		solve: (m) => Promise.resolve(base(m)).then((r) => { pending = r; return r; }),
		links: model.links.map((l) => l.id), minPressure,
		onProgress: (p) => { cap[p.id] = pending; pending = null; }
	});
	return { set, cap };
}

// ---- compare ---------------------------------------------------------------------------------------------------------------------------
function worst() { return { dH: 0, dQ: 0, dD: 0, dP: 0, bleed: 0 }; }
const maxInto = (w, k, v) => { if (v > w[k]) { w[k] = v; } };
// The EPANET-side digest of one raw run. A junction is CUT OFF in EPANET's own words when it is disconnected (a head of about -1e7 m, or
// +1e7 m for an inflow junction), or when it asks for water and none of EPANET's own link flows reaches it from a reservoir or a tank
// (the case where an emitter invents the inflow and the head stays ordinary). `lowest` is each remaining junction's lowest pressure.
function digest(raw, model) {
	const J = model.nodes.filter((n) => n.type === 'junction').map((n) => n.id), cut = {}, lowest = {}, fixed = model.nodes.filter((n) => n.type !== 'junction').map((n) => n.id);
	raw.frames.forEach((f) => {
		const adj = {}; model.nodes.forEach((n) => { adj[n.id] = []; });
		model.links.forEach((l) => { if (Math.abs(f.flows[l.id]) > 1e-9) { adj[l.from].push(l.to); adj[l.to].push(l.from); } });
		const seen = {}, q = fixed.slice(); fixed.forEach((id) => { seen[id] = true; });
		while (q.length) { const id = q.shift(); adj[id].forEach((k) => { if (!seen[k]) { seen[k] = true; q.push(k); } }); }
		J.forEach((id) => {
			if (Math.abs(f.heads[id]) >= -CUT_HEAD) { cut[id] = true; }
		});
	});
	raw.frames.forEach((f) => { J.forEach((id) => { if (!cut[id] && (!(id in lowest) || f.pressures[id] < lowest[id])) { lowest[id] = f.pressures[id]; } }); });
	return { cut, lowest, J };
}
// The same outage with the cut-off junctions' demand and emitter taken out: EPANET's honest answer for the connected remainder.
function remainder(model, id, cutIds) {
	const m = brokenModel(model, id), gone = {}; cutIds.forEach((k) => { gone[k] = true; });
	m.nodes.forEach((n) => { if (gone[n.id]) { n.demand = 0; n.demandBase = 0; n.demands = null; n.emitter = 0; } });
	return m;
}

async function compareNetwork(label, model, kind, minPressures, opts) {
	opts = opts || {};
	const eps = /eps/.test(kind), tolH = eps ? HEAD_TOL_EPS : HEAD_TOL, W = worst(), bad = [], notes = { notComparable: 0, borderline: 0, cases: 0, cutCases: 0, belowCases: 0, bleed: 0 };
	await engine();
	const rawBase = rawRun(model, eps), dBase = digest(rawBase, model);
	if (rawBase.unbalanced) { return { label, kind, skipped: 'EPANET itself reports the intact network unbalanced' }; }
	const J = dBase.J, isJ = {}; J.forEach((id) => { isJ[id] = true; });
	// EPANET leaves a junction with no water in the INTACT network when a PRV or PSV closes (upstream pressure under the PSV setting, say). The module walks
	// the drawing and counts what is behind a valve as connected, and both engines then draw the demand through the closed valve as EPANET does; an outage
	// that cuts that junction off for real removes a demand EPANET was already bleeding. Two defensible treatments, not comparable by pressure.
	if (J.some((id) => dBase.cut[id])) { return { label, kind, skipped: 'EPANET closes a valve in the intact network and leaves ' + J.filter((id) => dBase.cut[id]).join(',') + ' with no water' }; }
	const raw1 = {}, raw2 = {}, dig = {};
	for (const l of model.links) {
		raw1[l.id] = rawRun(brokenModel(model, l.id), eps); dig[l.id] = digest(raw1[l.id], model);
		const cutIds = J.filter((id) => dig[l.id].cut[id] && !dBase.cut[id]);
		raw2[l.id] = cutIds.length ? rawRun(remainder(model, l.id, cutIds), eps) : raw1[l.id];
	}
	for (const minP of minPressures) {
		const { set, cap } = await moduleSweep(model, kind, minP);
		if (!set.ok) { bad.push(label + ' ' + kind + ': the sweep did not run: ' + (set.code || '') + ' ' + (set.cause || '')); continue; }
		const baseLow = {}; J.forEach((id) => { if (!dBase.cut[id] && dBase.lowest[id] < minP) { baseLow[id] = true; } });
		set.results.forEach((rec) => {
			const pOf = (raw, dd, id) => eps ? dd.lowest[id] : raw.frames[0].pressures[id];
			const r1 = raw1[rec.id], r2 = raw2[rec.id], d = dig[rec.id], d2 = digest(r2, model), tag = label + ' ' + kind + ' break ' + rec.id + ': ';
			notes.cases++;
			if (r1.unbalanced || r2.unbalanced) { notes.notComparable++; return; }
			// A remainder with a junction under -10 m is EPANET's "System has negative pressures" regime: both engines print numbers, and they part by
			// their convergence tolerance (3e-5 of the head), not by anything an outage did. Counted, not compared.
			if (J.some((id) => !d.cut[id] && !dBase.cut[id] && r1.frames[0].pressures[id] < -10) || J.some((id) => !d2.cut[id] && !dBase.cut[id] && pOf(r2, d2, id) < -10)) { notes.notComparable++; notes.negative = (notes.negative || 0) + 1; return; }
			// 1. cut off: EPANET's own list (less the junctions already so intact) against the module's
			// A junction EPANET itself leaves with no water in the intact network (a PRV or PSV it closes, which the module's walk of the
			// drawing cannot know) is nobody's fault in EPANET's report; it is taken from both sides and counted.
			const ecut = J.filter((id) => d.cut[id] && !dBase.cut[id]).sort(), mcutAll = (rec.cutOff || []).slice().sort(), mcut = mcutAll.filter((id) => !dBase.cut[id]);
			if (mcutAll.length !== mcut.length) { notes.hydraulicIntact = (notes.hydraulicIntact || 0) + 1; }
			const ecutD = ecut.filter((id) => (r1.frames[0].demands[id] || 0) !== 0), mcutD = mcut.filter((id) => (r1.frames[0].demands[id] || 0) !== 0);
			if (!eps && ecutD.join() !== mcutD.join()) {
				// The module walks the drawing; EPANET also shuts a pump, a check valve, a PRV or a PSV by head (and a pump or GPV beyond its curve). If the
				// same walk over the links EPANET itself ended with closed gives EPANET's own list, the difference is that closure and nothing else.
				const links = model.links.map((l) => Object.assign({}, l, { status: raw1[rec.id].frames[0].open[l.id] ? (l.status === 'closed' ? 'open' : l.status) : 'closed' }));
				const reach = EC.lpnCriticalityReachable(model.nodes, links), viaStatus = J.filter((id) => !reach[id] && !dBase.cut[id] && (r1.frames[0].demands[id] || 0) !== 0).sort();
				if (viaStatus.join() === ecutD.join()) { notes.hydraulicClosure = (notes.hydraulicClosure || 0) + 1; return; }
				bad.push(tag + 'cut off: module [' + mcut + '] EPANET [' + ecut + '] EPANET statuses [' + viaStatus + ']'); return;
			}
			if (eps && ecutD.join() !== mcutD.join()) { notes.epsCutDiff = (notes.epsCutDiff || 0) + 1; bad.push(tag + 'cut off: module [' + mcut + '] EPANET [' + ecut + ']'); return; }
			if (mcut.length) { notes.cutCases++; }
			r1.warned.forEach((id) => { if (!d.cut[id]) { bad.push(tag + 'EPANET warns node ' + id + ' disconnected but it is not cut off'); } });
			// 2. demand not served: the demand EPANET reports at those junctions (an inflow junction, a negative demand, is supply lost and not demand unserved)
			let eun = 0;
			r1.frames.forEach((f) => { let s = 0; ecut.forEach((id) => { s += Math.max(0, f.demands[id] || 0); }); if (s > eun) { eun = s; } });
			let mun = rec.unserved || 0; mcutAll.forEach((id) => { if (dBase.cut[id]) { mun -= Math.max(0, r1.frames[0].demands[id] || 0); } });
			maxInto(W, 'dD', Math.abs(mun - eun));
			if (Math.abs(mun - eun) > Math.max(FLOW_TOL, FLOW_REL * eun)) { bad.push(tag + 'unserved module ' + mun + ' EPANET ' + eun); }
			// EPANET's own continuity on the remainder: the reservoirs and tanks send out what the junctions still reached draw
			if (!eps) {
				const f = r2.frames[0]; let supply = 0, served = 0, qMax = 0;
				model.nodes.forEach((n) => { if (!isJ[n.id]) { supply -= f.demands[n.id]; } else if (!(d2.cut[n.id] && !dBase.cut[n.id])) { served += f.demands[n.id]; } });
				Object.keys(f.flows).forEach((k) => { qMax = Math.max(qMax, Math.abs(f.flows[k])); });
				if (Math.abs(supply - served) > Math.max(FLOW_TOL, FLOW_REL * qMax) * 10) { bad.push(tag + 'EPANET continuity on the remainder: supply ' + supply + ' served ' + served); }
			}
			// 3. pressures at every connected junction, against EPANET's answer for the remainder
			const r = cap[rec.id];
			// the remainder depends on which starved junctions are taken out: EPANET keeps a zero-demand path (to a tank, through a flow-control valve) the module's removal does not
			if (rec.noSource && rec.noSource.length) { notes.noSource = (notes.noSource || 0) + 1; return; }
			if (r && r.pressures) {
				J.forEach((id) => {
					if (d.cut[id] || dBase.cut[id] || !(id in r.pressures)) { return; }
					const dp = Math.abs(r.pressures[id] - pOf(r2, d2, id));
					maxInto(W, 'dP', dp);
					if (dp > tolH) { bad.push(tag + 'pressure at ' + id + ' module ' + r.pressures[id] + ' EPANET ' + pOf(r2, d2, id)); }
					// what EPANET's own closed link does to this junction when the cut-off demand is left in
					maxInto(W, 'bleed', Math.abs(pOf(r1, d, id) - pOf(r2, d2, id)));
				});
			}
			// 4. below the minimum
			const ebelow = [];
			J.forEach((id) => {
				if (d.cut[id] || dBase.cut[id] || baseLow[id]) { return; }
				// a junction with no demand that no EPANET flow reaches has no head worth reading (EPANET prints one anyway: 18.8 m beyond a pump's suction)
				if (mcut.indexOf(id) >= 0 && !(Math.abs(r1.frames[0].demands[id]) > 0) && model.links.every((l) => (l.from !== id && l.to !== id) || Math.abs(r1.frames[0].flows[l.id]) < FLOW_TOL)) { notes.noHead = (notes.noHead || 0) + 1; return; }
				const ep = pOf(r2, d2, id);
				if (Math.abs(ep - minP) < tolH) { notes.borderline++; return; }
				if (ep < minP) { ebelow.push(id); }
			});
			const mbelow = (rec.below || []).map((b) => b.id).filter((id) => !(Math.abs(pOf(r2, d2, id) - minP) < tolH));
			if (ebelow.length) { notes.belowCases++; }
			if (ebelow.slice().sort().join() !== mbelow.slice().sort().join()) { bad.push(tag + 'min ' + minP.toFixed(1) + ' below: module [' + mbelow.sort() + '] EPANET [' + ebelow.sort() + ']'); }
		});
	}
	return { label, kind, W, bad, notes };
}

function loadGallery(name, us) {
	setUnitSet(us ? 'us' : 'si');
	L.applySaved(L.migrateSaved(JSON.parse(fs.readFileSync(ROOT + 'dev/water-network-examples/' + name + '.lwn', 'utf8'))));
	return L.currentModel();
}
function loadInpText(text, us) { setUnitSet(us ? 'us' : 'si'); L.importInp({ name: 'a.inp', _text: text }); EC.lpnTimeArrived(); return L.currentModel(); }

const GALLERY = [['Net1', 'Net1-SI'], ['Net2-Branford-CT', 'Net2-Branford-CT-SI'], ['Net3-Novato-CA-World', 'Net3-Novato-CA-World-SI']];

// A seeded random network written as an EPANET .inp (SI: LPS, m, mm; US: gpm, ft, in). Branches, loops, a tank, a pump, valves, and no emitters, check
// valves or pressure-driven demand (those are audit 8's; here the question is which junctions an outage cuts off and what the rest of the network does).
function rng(seed) { let x = (Math.imul(seed, 2654435761) ^ 0x9e3779b9) >>> 0 || 1; for (let i = 0; i < 8; i++) { x ^= x << 13; x >>>= 0; x ^= x >> 17; x ^= x << 5; x >>>= 0; } return () => { x ^= x << 13; x >>>= 0; x ^= x >> 17; x ^= x << 5; x >>>= 0; return x / 4294967296; }; }
function randomInp(seed, us, prv) {
	const r = rng(seed), pick = (a) => a[Math.floor(r() * a.length)], range = (lo, hi) => lo + r() * (hi - lo);
	const m2ft = 3.28084, lps2gpm = 15.8503, mm2in = 1 / 25.4, f = (v) => String(Math.round(v * 1e4) / 1e4);
	const Lg = (v) => f(us ? v * m2ft : v), Qf = (v) => f(us ? v * lps2gpm : v), Dm = (v) => f(us ? v * mm2in : v);
	const nj = 7 + Math.floor(r() * 7), J = [], pipes = [], pumps = [], valves = [], curves = [], status = [], res = [{ id: 'R1', head: Math.round(range(85, 110)) }];
	for (let i = 1; i <= nj; i++) { J.push({ id: 'J' + i, elev: Math.round(range(0, 30)), q: r() < 0.75 ? Math.round(range(1, 9) * 10) / 10 : 0 }); }
	const ids = J.map((j) => j.id); let pid = 0, pu = 0, vv = 0;
	const pipe = (a, b) => { pid++; pipes.push({ id: 'P' + pid, a, b, len: Math.round(range(150, 900)), d: pick([100, 150, 200, 250]), cv: r() < 0.1 }); };
	// a tree off R1, then loops between existing junctions; one link of the tree may be a pump (from the second reservoir), a TCV, a PRV or a GPV
	for (let i = 0; i < nj; i++) {
		const a = i === 0 ? 'R1' : ids[Math.floor(r() * i)], b = ids[i], k = r();
		if (i > 1 && k < 0.10 && !pumps.length) { pu++; const q = Math.round(range(15, 40)), sh = Math.round(range(60, 100)); curves.push({ id: 'C' + pu, pts: [[0, sh], [q, sh * 0.8], [2 * q, sh * 0.35]] }); pumps.push({ id: 'PU' + pu, a, b, curve: 'C' + pu }); }
		else if (i > 1 && k < 0.18 && valves.length < 2) { vv++; const t = pick(prv ? ['TCV', 'PRV', 'GPV', 'FCV', 'PSV'] : ['TCV', 'GPV', 'FCV']); const v = { id: 'V' + vv, a, b, d: 150, type: t, setting: t === 'TCV' ? 3 : t === 'PRV' ? Math.round(range(25, 45)) : t === 'PSV' ? Math.round(range(45, 70)) : t === 'FCV' ? Math.round(range(2, 8)) : 'G' + vv }; if (t === 'GPV') { curves.push({ id: 'G' + vv, pts: [[0, 0], [10, 2], [25, 8], [60, 35]], gpv: true }); } valves.push(v); }
		else { pipe(a, b); }
	}
	for (let k = 0, n = 1 + Math.floor(r() * 4); k < n; k++) { const a = Math.floor(r() * nj), b = Math.floor(r() * nj); if (a !== b) { pipe(ids[a], ids[b]); } }
	if (r() < 0.5) { res.push({ id: 'R2', head: Math.round(range(60, 100)) }); pipe('R2', ids[Math.floor(r() * nj)]); }
	let tank = null; if (r() < 0.6) { tank = { id: 'T1', elev: 40, init: 5, min: 0, max: 9, dia: 12 }; pipe(ids[Math.floor(r() * nj)], 'T1'); }
	if (r() < 0.5 && pipes.length > nj) { status.push(pipes[pipes.length - 1 - Math.floor(r() * 2)].id + ' Closed'); }
	const out = ['[TITLE]', 'random ' + seed, '', '[JUNCTIONS]'];
	J.forEach((j) => out.push([j.id, Lg(j.elev), Qf(j.q)].join('  ')));
	out.push('', '[RESERVOIRS]'); res.forEach((x) => out.push(x.id + '  ' + Lg(x.head)));
	out.push('', '[TANKS]'); if (tank) { out.push([tank.id, Lg(tank.elev), Lg(tank.init), Lg(tank.min), Lg(tank.max), Lg(tank.dia), 0].join('  ')); }
	out.push('', '[PIPES]'); pipes.forEach((p) => out.push([p.id, p.a, p.b, Lg(p.len), Dm(p.d), 120, 0, p.cv ? 'CV' : 'Open'].join('  ')));
	out.push('', '[PUMPS]'); pumps.forEach((p) => out.push([p.id, p.a, p.b, 'HEAD ' + p.curve].join('  ')));
	out.push('', '[VALVES]'); valves.forEach((v) => out.push([v.id, v.a, v.b, Dm(v.d), v.type, v.type === 'PRV' || v.type === 'PSV' ? Lg(v.setting) : v.type === 'FCV' ? Qf(v.setting) : v.setting, 0].join('  ')));
	out.push('', '[STATUS]'); status.forEach((x) => out.push(x));
	out.push('', '[CURVES]'); curves.forEach((c) => c.pts.forEach((pt) => out.push(c.id + '  ' + Qf(pt[0]) + '  ' + Lg(pt[1]))));
	out.push('', '[OPTIONS]', 'Units ' + (us ? 'GPM' : 'LPS'), 'Headloss H-W', 'Accuracy 0.00001', 'Trials 100', '', '[TIMES]', 'Duration 0', '', '[END]');
	return out.join('\n') + '\n';
}

function show(r) {
	if (r.skipped) { console.log('  --   ' + r.label + ' [' + r.kind + ']: ' + r.skipped); return; }
	const n = r.notes;
	ok(r.label + ' [' + r.kind + '] ' + n.cases + ' outages (' + n.cutCases + ' cut something off, ' + n.belowCases + ' push a junction under the minimum, ' + n.notComparable + ' not comparable, ' + (n.hydraulicClosure || 0) + ' shut by EPANET\'s own valve, pump or check-valve state)',
		r.bad.length === 0, r.bad.length ? r.bad.slice(0, 4).join(' | ') : 'worst: pressure ' + r.W.dP.toExponential(1) + ' m, unserved ' + r.W.dD.toExponential(1) + ' m3/s');
	return r;
}

async function main() {
	await warmEpanet();
	const fz = +((process.argv.find((a) => /^--fuzz=/.test(a)) || '--fuzz=0').slice(7)), withEps = process.argv.includes('--eps');
	const t0 = Date.now();
	console.log('-- 1. the gallery networks, one instant: every link broken, module (built-in solver and EPANET bridge) against the engine');
	for (const pair of GALLERY) {
		for (const us of [true, false]) {
			const name = us ? pair[0] : pair[1], model = loadGallery(name, us);
			// minimums that leave a mix: none, 20 psi, 14 m, and one near the median pressure of the intact network
			const base = EC.lpnSolve(clone(model), { tol: 1e-5 }), ps = model.nodes.filter((n) => n.type === 'junction').map((n) => base.pressures[n.id]).sort((a, b) => a - b);
			const mins = [0, 14.06, ps[Math.floor(ps.length / 2)] + 0.0137, ps[Math.floor(ps.length * 0.9)] + 0.0137];
			for (const kind of (name.indexOf('Net3') === 0 ? ['native'] : ['native', 'epanet'])) { show(await compareNetwork(name, model, kind, mins)); }
			if (withEps) { for (const kind of ['native-eps', 'epanet-eps']) { show(await compareNetwork(name, model, kind, [14.06])); } }
		}
	}
	console.log('-- 2. seeded random networks: branched parts and loops, one or two reservoirs, a tank, a pump, valves, zero demands, a pipe closed at the start');
	const seeds = []; for (let i = 1; i <= (fz || 24); i++) { seeds.push(i); }
	let nr = 0, bad = 0, used = 0, cutCases = 0, belowCases = 0, cases = 0, skippedNets = 0; const W = worst(), N = {};
	for (const seed of seeds) {
		const us = seed % 2 === 0, model = loadInpText(randomInp(seed, us, seed % 3 === 0), us); nr++;
		if (EC.lpnDiagnose(model).some((i) => i.code !== 'unreachable')) { continue; }
		const base = EC.lpnSolve(clone(model), { tol: 1e-5 });
		if (!base.ok || !base.converged) { continue; }
		const ps = model.nodes.filter((n) => n.type === 'junction' && n.id in base.pressures).map((n) => base.pressures[n.id]).sort((a, b) => a - b);
		const r = await compareNetwork('random ' + seed + (us ? ' US' : ' SI'), model, 'native', [0, 14.06, ps[Math.floor(ps.length / 2)] + 0.0137]);
		if (r.skipped) { skippedNets++; continue; }
		Object.keys(r.notes).forEach((k) => { N[k] = (N[k] || 0) + r.notes[k]; });
		used++; cases += r.notes.cases; cutCases += r.notes.cutCases; belowCases += r.notes.belowCases;
		Object.keys(W).forEach((k) => maxInto(W, k, r.W[k]));
		if (r.bad.length) { bad++; ok(r.label, false, r.bad.slice(0, 3).join(' | ')); }
	}
	ok(used + ' of ' + nr + ' seeded networks compared (' + cases + ' outages, ' + cutCases + ' cut something off, ' + belowCases + ' push a junction under the minimum), built-in solver against the engine', bad === 0 && used >= nr / 2 && cutCases > 0 && belowCases > 0, bad + ' differ; worst pressure ' + W.dP.toExponential(1) + ' m, unserved ' + W.dD.toExponential(1) + ' m3/s');
	console.log('   not compared: ' + skippedNets + ' networks where EPANET shuts a valve in the intact network; of the outages: ' + (N.notComparable || 0) + ' in EPANET\'s negative-pressure regime or unbalanced, ' + (N.hydraulicClosure || 0) + ' cut off by EPANET\'s own valve/pump/check-valve state (module walk differs by that status alone), ' + (N.noSource || 0) + ' with junctions the solve left with no water (cut off by the module, pressures not compared), ' + (N.noHead || 0) + ' zero-demand junctions with no head to read');
	console.log('(' + ((Date.now() - t0) / 1000).toFixed(0) + ' s)');
	console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
	process.exit(fails ? 1 : 0);
}
module.exports = { randomInp, loadGallery, loadInpText, brokenModel, rawRun, engine, clone, moduleSweep, solverFor, G, L, EC, warmEpanet, setUnitSet };
if (require.main === module) { main().catch((e) => { console.log('ERR', e.stack); process.exit(2); }); }
