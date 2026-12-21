// THE TIME SERIES GRAPH'S PLOTTED VALUES HELD TO EPANET ITSELF (audit 14, 2026-12-20). Run with:
//   node dev/lpn-spike/time-series-vs-epanet-harness.js
// dev/audits/time-series-graph-vs-epanet-2026-12-20.md.
//
// For Net1, Net2 and Net3 (dev/lpn-spike/reference/), each opened through docFromInp and run by the page's own door
// (lpnTimeRunNow) under BOTH engines, every element's every graphable quantity is read the way the Time series tab and the Properties
// graph read it (tsSeries / pgAvailable, through colorValueOf and the unit selectors), and compared at every reporting time with the
// vendored EPANET engine run DIRECTLY on the .inp the page writes (lpnToInp), nothing of ours between the file and the engine,
// in the project's display units:
//   node head, pressure, demand (EN_DEMAND), quality; link flow, velocity, head loss.
// Link flow is SIGNED in the graph (negative = flow from the end node to the start node, as EPANET reports it); velocity and a pipe's
// or valve's head loss are magnitudes, a pump's head loss is the head it adds. The signed value is also checked to leave the map's and
// the Tables' magnitude untouched.
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const fs = require('fs');
const { ROOT, byId, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
['lpn-inp', 'lpn-patterns', 'lpn-epanet', 'lpn-time', 'lpn-native-msx', 'lpn-native-run', 'lpn-profile'].forEach((f) => require(ROOT + 'js/' + f + '.js'));
Object.assign(global.EngCalcs, require(ROOT + 'js/lpn-calib.js'));
const L = loadLoopedNetwork(
	"\t\tdocFromInp: docFromInp, applyUnitSelections: applyUnitSelections,\n" +
	"\t\tseedDefaultInputs: seedDefaultInputs, getDoc: function () { return doc; },\n" +
	"\t\tsetDoc: function (d) { doc = d; }, setSettings: function (s) { settings = s; },\n" +
	"\t\trunSolve: runSolve, assembleModel: assembleModel,\n" +
	"\t\ttsState: function () { return tsState; }, tsSeries: tsSeries, tsPicks: tsPicks, tsAsOfFrame: tsAsOfFrame,\n" +
	"\t\tpgAvailable: pgAvailable, renderTimeSeries: renderTimeSeries,\n" +
	"\t\tcolorValueOf: colorValueOf, unitFactor: unitFactor, linkById: linkById, nodeById: nodeById,\n" +
	"\t\tsetSelectionList: setSelectionList, wirePane: wirePane, openPane: openPane, calibFilesNow: calibFilesNow,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); },\n"
);
const EC = global.EngCalcs;
const MODULE_URL = 'file://' + ROOT + 'js/vendor/epanet-js.js';
let fails = 0;
function ok(name, cond, extra) { console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra)); if (!cond) { fails++; } }
const wait = (ms) => new Promise((r) => setTimeout(r, ms));
// EPANET toolkit property codes (EN_ names in epanet2_2.h)
const N_DEMAND = 9, N_HEAD = 10, N_PRESS = 11, N_QUAL = 12, L_FLOW = 8, L_VEL = 9, L_HL = 10;

// The engine run directly: every reporting time, every element, EPANET's own numbers in the .inp's units (LPS, m).
async function rawRun(model) {
	const MOD = await EC.lpnEpanetLoad(MODULE_URL), WS = new MOD.Workspace();
	await WS.loadModule();
	const built = EC.lpnToInp(model, { eps: true });
	WS.writeFile('t.inp', built.inp);
	const p = new MOD.Project(WS);
	p.open('t.inp', 't.rpt', 't.out');
	const nn = p.getCount(0), nl = p.getCount(2), nid = [], lid = [], ltype = [], frames = {};
	for (let i = 1; i <= nn; i++) { nid.push(p.getNodeId(i)); }
	for (let i = 1; i <= nl; i++) { lid.push(p.getLinkId(i)); ltype.push(p.getLinkType(i)); }
	const times = Object.assign({}, EC.lpnTimesDefaults(), (model.time && model.time.times) || {});
	const rep = times.reportStep > 0 ? times.reportStep : 3600, start = times.reportStart || 0;
	const isRep = (t) => t >= start && ((t - start) % rep) === 0 && t <= times.duration;
	p.openH(); p.initH(1);
	for (;;) {
		const t = p.runH();
		if (isRep(t)) {
			frames[t] = { heads: {}, pressures: {}, demands: {}, flows: {}, velocities: {}, headlosses: {}, qualities: {} };
			nid.forEach((id, i) => { const f = frames[t]; f.heads[id] = p.getNodeValue(i + 1, N_HEAD); f.pressures[id] = p.getNodeValue(i + 1, N_PRESS); f.demands[id] = p.getNodeValue(i + 1, N_DEMAND); });
			lid.forEach((id, i) => { const f = frames[t]; f.flows[id] = p.getLinkValue(i + 1, L_FLOW); f.velocities[id] = p.getLinkValue(i + 1, L_VEL); f.headlosses[id] = p.getLinkValue(i + 1, L_HL); });
		}
		if (!(p.nextH() > 0)) { break; }
	}
	p.closeH();
	p.openQ(); p.initQ(0);
	for (;;) {
		const t = p.runQ();
		if (frames[t]) { nid.forEach((id, i) => { frames[t].qualities[id] = p.getNodeValue(i + 1, N_QUAL); }); }
		if (!(p.nextQ() > 0)) { break; }
	}
	p.closeQ();
	p.close();
	return { frames, nid, lid, ltype };
}

function worstOf() { return { n: 0, worst: 0, at: '' }; }
function note(w, a, b, tol, label) { const d = Math.abs(a - b); w.n++; if (d > tol) { w.bad = (w.bad || 0) + 1; w.badAt = w.badAt || label + ' page ' + a + ' engine ' + b; } if (d > w.worst) { w.worst = d; w.at = label; } }

async function oneNet(name, engineKind) {
	setUnitSet('us');
	L.buildLayers();
	L.seedDefaultInputs();
	const parsed = EC.lpnInpParse(fs.readFileSync(ROOT + 'dev/lpn-spike/reference/' + name + '.inp', 'utf8'));
	const d = L.docFromInp(parsed, name.toLowerCase());
	L.setDoc(d); L.setSettings(d.settings); L.applyUnitSelections(d.units);
	d.settings.engine = engineKind; d.settings.autoRun = true;
	await warmEpanet();
	EC.lpnTimeArrived(); EC.lpnTimeRunNow();
	const t0 = Date.now();
	while (EC.lpnTimeRunState().frames === 0 && Date.now() - t0 < 120000) { await wait(25); }
	const frames = EC.lpnTimeRunFrames();
	ok(name + ' ' + engineKind + ': the run answered', frames.length > 0, frames.length + ' frames');
	if (!frames.length) { return null; }
	const model = L.assembleModel(), raw = await rawRun(model);
	const S = L.tsState(), W = {};
	const fU = { head: L.unitFactor('lpn_u_elevhead'), pressure: L.unitFactor('lpn_u_pressure'), flow: L.unitFactor('lpn_u_flow'), vel: L.unitFactor('lpn_u_velocity') };
	// EPANET's LPS -> display flow; m -> display head; mg/L and trace percent as they stand
	const lps = (v) => v * 1e-3 * fU.flow;
	// The earlier audits' own tolerance, in SI and carried to the display unit: head 2 mm, flow 2e-6 m3/s (EPANET's own accuracy
	// criterion is 0.001 of the flow, so two correct runs part by that much); velocity 1e-4 m/s; demand a hair; quality 2e-3 as it stands.
	const tolOf = { head: 2e-3 * fU.head, pressure: 2e-3 * fU.pressure, demand: 1e-9 * fU.flow, quality: 2e-3, flow: 2e-6 * fU.flow, velocity: 1e-4 * fU.vel, headloss: 2e-3 * fU.head };
	const nodeFields = [['head', 'heads', (v) => v * fU.head], ['pressure', 'pressures', (v) => v * fU.pressure], ['demand', 'demands', lps], ['quality', 'qualities', (v) => v]];
	const linkFields = [['flow', 'flows', lps], ['velocity', 'velocities', (v) => v * fU.vel], ['headloss', 'headlosses', (v) => v * fU.head]];
	let reversing = {}, negVel = 0, negHL = 0, negHLpump = 0;
	Object.keys(raw.frames).forEach((t) => raw.lid.forEach((id, i) => { const f = raw.frames[t]; if (f.velocities[id] < -1e-9) { negVel++; } if (f.headlosses[id] < -1e-9) { if (raw.ltype[i] === 2) { negHLpump++; } else { negHL++; } } }));
	[['node', nodeFields, raw.nid], ['link', linkFields, raw.lid]].forEach((g) => {
		const group = g[0];
		g[1].forEach((q) => {
			const field = q[0] === 'demand' ? 'demandActual' : q[0];
			const key = group + ' ' + q[0], w = (W[key] = worstOf());
			S.group = group; S.fields[group] = field;
			S.picks[group] = g[2].filter((id) => { const e = group === 'link' ? L.linkById(id) : L.nodeById(id); return e && !e.virtual; });
			const series = L.tsSeries(frames);
			series.forEach((s) => {
				const e = group === 'link' ? L.linkById(s.id) : L.nodeById(s.id);
				s.points.forEach((pt) => {
					const rf = raw.frames[pt.t];
					if (!rf) { return; }
					const rv = rf[q[1]][s.id];
					if (typeof rv !== 'number' || pt.y === undefined) { return; }
					let want = q[2](rv);
					if (group === 'link' && q[0] === 'flow' && rv < 0) { reversing[s.id] = true; }
					if (q[0] === 'velocity') { want = Math.abs(want); }
					if (q[0] === 'headloss') { want = e.type === 'pump' ? -want : Math.abs(want); }
					note(w, pt.y, want, tolOf[q[0]], s.id + ' t=' + pt.t);
					// THE SIGN, which is the point of the signed graph: wherever the engine's flow is clear of noise the page's has its sign.
					if (group === 'link' && q[0] === 'flow' && Math.abs(want) > 2 * tolOf.flow) { w.signs = (w.signs || 0) + 1; if (Math.sign(pt.y) !== Math.sign(want)) { w.badSign = (w.badSign || 0) + 1; } }
				});
			});
		});
	});
	if (engineKind === 'epanet' && name === 'Net3') { await chartChecks(frames, Object.keys(reversing)); }
	return { W, negVel, negHL, negHLpump, reversing: Object.keys(reversing), frames: frames.length, raw };
}

// The drawn chart and the rest of the page, on a link that reverses (Net3 pipe 20 and its neighbours).
function chartEls(cls) {
	const out = [];
	(function walk(e) {
		if (!e) { return; }
		if (String(e['class'] || '').split(/\s+/).indexOf(cls) >= 0) { out.push(e); }
		(e.children || []).forEach(walk);
	}(byId.lpn_ts_chart));
	return out;
}
async function chartChecks(frames, reversing) {
	console.log('\nThe signed flow on the chart (Net3, a link that reverses)');
	const S = L.tsState(), id = reversing[0], e = L.linkById(id);
	L.wirePane();
	S.group = 'link'; S.fields.link = 'flow'; S.picks.link = [id];
	L.openPane('timeseries');
	L.renderTimeSeries();
	const series = L.tsSeries(frames), ys = series[0].points.map((p) => p.y).filter((y) => y !== undefined);
	ok('link ' + id + ' flow is plotted below zero when it reverses', Math.min.apply(null, ys) < 0 && Math.max.apply(null, ys) > 0, 'range ' + Math.min.apply(null, ys).toFixed(3) + ' to ' + Math.max.apply(null, ys).toFixed(3));
	ok('and the chart draws a zero line', chartEls('lpn-ts-zero').length === 1);
	S.fields.link = 'velocity';
	L.renderTimeSeries();
	ok('velocity of the same link stays a magnitude with no zero line', L.tsSeries(frames)[0].points.every((p) => p.y === undefined || p.y >= 0) && chartEls('lpn-ts-zero').length === 0);
	// An all-negative flow series is not forced to zero: the axis stays tight and no zero line is drawn.
	const allNeg = reversing.filter((k) => { const y = series0(k); return y.length > 1 && y.every((v) => v < 0); })[0];
	function series0(k) { S.fields.link = 'flow'; S.picks.link = [k]; return L.tsSeries(frames)[0].points.map((p) => p.y).filter((y) => y !== undefined); }
	if (allNeg) {
		const ys = series0(allNeg), yb = EC.lpnProfile.seriesBounds(ys, {});
		L.renderTimeSeries();
		ok('link ' + allNeg + ' flows backwards all run: its axis stops at zero and is not stretched up past it', yb.max <= 0 && yb.min < Math.min.apply(null, ys) + 1e-9, 'axis ' + yb.min + ' to ' + yb.max);
	} else { console.log('  (no link flows backwards for the whole run here)'); }
	// A measured flow file is unsigned: its ring takes the computed flow's sign, and the Calibration box keeps comparing magnitudes.
	S.fields.link = 'flow'; S.picks.link = [id]; series0(id);
	const neg = series[0].points.filter((p) => p.y < 0)[0];
	L.calibFilesNow().flow = { name: 'f.csv', parsed: { order: [id], obs: [{ id: id, t: neg.t, v: Math.abs(neg.y) }] } };
	L.renderTimeSeries();
	const rings = chartEls('lpn-calib-ring');
	ok('a measured flow ring sits on the reversed line, not on its mirror image', rings.length === 1, 'rings drawn: ' + rings.length);
	const sv = []; (function w(e) { if (e && e.class === 'lpn-calib-ring') { sv.push(e); } (e && e.children || []).forEach(w); }(byId.lpn_ts_chart));
	const lineYs = chartEls('lpn-ts-dot').filter((c) => String(c['data-reading'] || '').indexOf(String(neg.t === 0 ? '0:00' : '')) >= 0);
	ok('and its drawn height is the line\'s own at that time (same y as the dot)', sv.length === 1 && chartEls('lpn-ts-dot').some((c) => Math.abs(+c.cy - +sv[0].cy) < 0.01), 'ring cy ' + (sv[0] && sv[0].cy));
	delete L.calibFilesNow().flow;
	// The signed read must not leak: the map's, Tables' and Properties' flow is the magnitude in every frame.
	let mags = true;
	frames.forEach((f) => { const v = L.tsAsOfFrame(f, () => L.colorValueOf('link', e, 'flow')); if (typeof v === 'number' && v < 0) { mags = false; } });
	ok('the page\'s own flow reading (map label, Tables, Properties) is still a magnitude in every frame', mags);
	// the Properties box graph reads the same signed series
	const pa = L.pgAvailable('link', e, frames).filter((a) => a.field === 'flow')[0];
	ok('the Properties box graph of the link plots the same signed flow', !!pa && pa.points.every((p, i) => p.y === series[0].points[i].y || (p.y === undefined)) === true && pa.points.some((p) => p.y < 0));
}

(async function () {
	const summary = [];
	for (const net of ['Net1', 'Net2', 'Net3']) {
		for (const eng of ['native', 'epanet']) {
			console.log('\n' + net + ', ' + eng + ' engine');
			const r = await oneNet(net, eng);
			if (!r) { continue; }
			Object.keys(r.W).forEach((k) => {
				const w = r.W[k];
				ok(k + ': ' + w.n + ' points match the engine' + (w.signs ? ', ' + w.signs + ' signs agree' : ''), w.n > 0 && !w.bad && !w.badSign, 'worst ' + w.worst.toExponential(2) + (w.at ? ' at ' + w.at : '') + (w.bad ? ' ; ' + w.bad + ' differ, first ' + w.badAt : ''));
			});
			console.log('  links with reversed flow at some reporting time: ' + (r.reversing.slice(0, 12).join(', ') || 'none') + ' (' + r.reversing.length + ')');
			console.log('  EPANET itself, raw: negative velocity readings ' + r.negVel + '; negative head loss on a pipe or valve ' + r.negHL + ', on a pump ' + r.negHLpump);
			ok(net + ' ' + eng + ': EPANET reports velocity as a magnitude (no negative reading)', r.negVel === 0);
			summary.push([net, eng, r.reversing.length]);
		}
	}
	console.log('\n' + (fails ? fails + ' FAILED' : 'all passed'));
	process.exit(fails ? 1 : 0);
}());
