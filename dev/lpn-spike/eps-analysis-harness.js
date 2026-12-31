// FIRE FLOW, CRITICALITY AND DEMAND SCALING OVER AN EXTENDED-PERIOD RUN (ROADMAP Task 578).
// Run:  node dev/lpn-spike/eps-analysis-harness.js
//
// Tom, 2026-10-19: "I am wondering why our fire flow analysis can't do an entire EPS. And I suppose
// that the same question could be asked about criticality and demand scaling analysis."
//
// Through the page's own doors, on EPA's Net3 (24 hours, 25 reporting steps, tanks, pumps):
//   1. The snapshot at step k reproduces that step's frame: solved, its heads equal the run's.
//   2. Fire flow "every reporting step" equals the minimum of the per-step sweeps, junction by
//      junction, and names the step where it occurs.
//   3. "The reporting step of lowest pressure" picks the step the frames say, and its answers are
//      that step's sweep.
//   4. (later phases append their sections here.)
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const fs = require('fs');
const { ROOT, byId, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
const PC = global.EngCalcs.pageConfig;

require(ROOT + 'js/lpn-inp.js');
require(ROOT + 'js/lpn-patterns.js');
require(ROOT + 'js/lpn-epanet.js');
require(ROOT + 'js/lpn-time.js');
require(ROOT + 'js/lpn-fireflow.js');
require(ROOT + 'js/lpn-demandscale.js');

let failures = 0;
function check(ok, msg) {
	console.log((ok ? '  ok   ' : '  FAIL ') + msg);
	if (!ok) { failures++; }
}
function startAt(t) { EC.lpnTimeGoTo(t); START(t); }
function head(t) { console.log('\n' + t); }
// The box's required flow goes through the unit converter, the plain sweep's does not: same to rounding.
const same = (a, b) => (a === undefined && b === undefined) || Math.abs(a - b) <= 1e-9 * Math.max(1, Math.abs(b));
const wait = (ms) => new Promise((r) => setTimeout(r, ms));

// The outage start is its own box now (default 0:00), not the clock. These sections once moved the clock to set the start, so the
// helper moves both; section 6c checks that the clock alone no longer matters.
const START = (t) => { L.critSet('epsStart', EC.lpnFormatTime(t)); };

const L = loadLoopedNetwork(
	EXAMPLE_EXPORTS +
	"\t\tgetDoc: function () { return doc; },\n" +
	"\t\trunFireFlowSweep: runFireFlowSweep,\n" +
	"\t\tanalysisModelAt: analysisModelAt, analysisRun: analysisRun, assembleModel: assembleModel,\n" +
	"\t\tengineFor: engineFor,\n" +
	"\t\truncrit: runCriticality, critRun: function () { return critRun; },\n" +
	"\t\tsetDm: function (v) { settings.hydraulics = settings.hydraulics || {}; settings.hydraulics.demandMultiplier = v; },\n" +
	"\t\tcritSet: function (k, v) { critAsk[k] = v; },\n" +
	"\t\tdsSet: function (k, v) { dsAsk[k] = v; }, runFind: runDemandScaleSearch, runScale: runDemandScale,\n" +
	"\t\tdsSearch: function () { return dsSearch; }, dsRun: function () { return dsRun; },\n" +
	"\t\tminPressureSet: function (t) { if (!fireFlowAsk) { fireFlowAsk = fireFlowDefaults(); } fireFlowAsk.minPressure = t; },\n" +
	"\t\tsetAsk: function (k, v) { if (!fireFlowAsk) { fireFlowAsk = fireFlowDefaults(); } fireFlowAsk[k] = v; },\n" +
	"\t\task: function () { return fireFlowAsk; },\n" +
	"\t\tffRun: function () { return fireFlowRun; },\n" +
	"\t\tsetSelectionList: setSelectionList,\n" +
	"\t\tsetEngine: function (e) { settings.engine = e; },\n" +
	"\t\topenFireFlowBox: openFireFlowBox, wireFireFlowBox: wireFireFlowBox,\n" +
	"\t\tbuildFireFlowControls: buildFireFlowControls, rebuildFireFlowReport: rebuildFireFlowReport,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); },\n"
);
const EC = global.EngCalcs;

function open(file) {
	const saved = L.acceptImportedText(fs.readFileSync(ROOT + (/^Net[123]\.lwn$/.test(file) ? 'dev/water-network-examples/' : 'examples/') + file, 'utf8'));
	if (!saved) { throw new Error('did not open ' + file); }
	L.applySaved(saved);
	L.buildDom();
	L.applyMethodUI();
}
async function sweepSelected(ids, when, extra) {
	L.setSelectionList(ids.map((id) => ({ kind: 'node', id: id })));
	L.setAsk('scope', 'selected');
	L.setAsk('design', 'off');
	L.setAsk('when', when || 'now');
	Object.keys(extra || {}).forEach((k) => L.setAsk(k, extra[k]));
	await L.runFireFlowSweep();
	return L.ffRun();
}

(async function () {
	setUnitSet('us');
	L.buildLayers();
	await warmEpanet();
	L.setEngine('epanet');
	const FT = 0.3048;

	head('1. THE SNAPSHOT AT STEP k REPRODUCES THE RUN\'S FRAME');
	open('Net3.lwn');
	const run = await L.analysisRun();
	check(run && run.ok && run.frames.length === 25, 'the run has ' + (run && run.frames && run.frames.length) + ' frames');
	for (const k of [0, 1, 6, 13, 20, 24]) {
		const t = run.frames[k].t;
		const frame = EC.lpnTimeFrameResult(run, t);
		const m = L.analysisModelAt(t, frame);
		const r = await L.engineFor(m).solve(m);
		let worst = 0, where = '';
		m.nodes.forEach((n) => {
			const d = Math.abs(r.heads[n.id] - frame.heads[n.id]);
			if (d > worst) { worst = d; where = n.id; }
		});
		check(worst < 0.01 * FT, `step ${k} (${EC.lpnFormatTime(t)}): every head within 0.01 ft of the run (worst ${(worst / FT).toFixed(5)} ft at ${where})`);
	}

	head('2. FIRE FLOW, EVERY REPORTING STEP = THE MINIMUM OF THE PER-STEP SWEEPS');
	const ids = ['10', '15', '20', '35', '101', '123', '161', '209', '255'];
	const tol = EC.lpnFireFlowDefaults.flowTol * EC.lpnFireFlowDefaults.maxFlow;
	// the per-step sweeps, the plain way
	const perStep = [];
	let plainSolves = 0;
	for (let k = 0; k < run.frames.length; k++) {
		const t = run.frames[k].t;
		const m = L.analysisModelAt(t, EC.lpnTimeFrameResult(run, t));
		const set = await EC.lpnFireFlowSweep(m, {
			solve: L.engineFor(m).solve, junctions: ids, required: EC.lpnFireFlowGpmToSI(1000)
		});
		plainSolves += set.solves;
		perStep.push({ t, set });
	}
	let t0 = Date.now();
	const all = await sweepSelected(ids, 'all');
	const allMs = Date.now() - t0;
	check(all && all.at && all.at.mode === 'all' && all.at.stepsDone === 25, 'the set says it is the worst of 25 steps');
	let okAll = true, okHour = true;
	ids.forEach((id) => {
		const rec = all.byId[id];
		let minAvail = Infinity, minRec = null, rest = null;
		perStep.forEach((ps) => {
			const r = ps.set.byId[id];
			if (r.available === undefined) { if (!rest) { rest = r; } }
			else if (r.available < minAvail) { minAvail = r.available; minRec = r; }
		});
		const want = rest ? undefined : minAvail;
		const same = rest ? (rec.available === undefined) : (rec.available !== undefined && Math.abs(rec.available - want) <= 2 * tol);
		if (!same) { okAll = false; console.log('    ' + id, rec.available, want); }
		// the reported step must be a step where this junction really is that low
		const atHour = perStep.find((ps) => ps.t === rec.t);
		const ra = atHour && atHour.set.byId[id];
		const hourOk = ra && (rest ? ra.available === undefined : Math.abs(ra.available - minAvail) <= 2 * tol);
		if (!hourOk) { okHour = false; console.log('    hour', id, rec.t); }
	});
	check(okAll, 'every junction\'s available flow equals the lowest of the 25 per-step sweeps (within 2 gpm)');
	check(okHour, 'and the step it reports is a step where that junction is that low');
	check(all.solves < plainSolves / 2, `it used ${all.solves} solves against ${plainSolves} for 25 plain sweeps`);
	console.log(`    (9 hydrants, 25 steps: ${allMs} ms; plain sweeps ${plainSolves} solves)`);

	head('3. THE REPORTING STEP OF LOWEST PRESSURE');
	let best = null;
	run.frames.forEach((f, k) => {
		const fr = EC.lpnTimeFrameResult(run, f.t);
		ids.forEach((id) => { const p = fr.pressures[id]; if (!best || p < best.p) { best = { p, k, t: f.t, id }; } });
	});
	t0 = Date.now();
	const mp = await sweepSelected(ids, 'minp');
	const mpMs = Date.now() - t0;
	check(mp.at.mode === 'minp' && mp.at.t === best.t, `it picked ${EC.lpnFormatTime(mp.at.t)}; the frames say ${EC.lpnFormatTime(best.t)} (junction ${best.id})`);
	const psAt = perStep.find((ps) => ps.t === best.t).set;
	check(ids.every((id) => same(mp.byId[id].available, psAt.byId[id].available)), 'its answers are that step\'s sweep, unchanged');
	console.log(`    (9 hydrants, one step: ${mpMs} ms)`);

	head('4. A CHOSEN REPORTING STEP');
	const hr = await sweepSelected(ids, 'hour', { step: String(14 * 3600) });
	const ps14 = perStep.find((ps) => ps.t === 14 * 3600).set;
	check(hr.at.mode === 'hour' && hr.at.t === 14 * 3600, 'tested at 14:00');
	check(ids.every((id) => same(hr.byId[id].available, ps14.byId[id].available)), 'its answers are the 14:00 sweep');

	head('5. THE STEP ON SCREEN IS UNCHANGED');
	const now = await sweepSelected(ids, 'now');
	check(!now.at && now.stopped === false && ids.every((id) => now.byId[id]), 'no "at" record, every hydrant answered');

	head('5b. FIRE FLOW WHEN A TANK EMPTIES (Net1, demands x6)');
	open('Net1.lwn');
	L.setEngine('epanet');
	L.setDm(6);
	const rr = await L.analysisRun();
	const emp = EC.lpnEpsTankEmptyAt(rr.frames, L.assembleModel(), null);
	check(!!emp, 'at six times the demand the tank empties in the run (' + (emp ? EC.lpnFormatTime(emp.t) : 'never') + ')');
	for (const w of ['minp', 'all']) {
		const set = await sweepSelected(['11', '12', '13', '21', '22', '23', '31', '32'], w);
		check(set.at.emptyT === emp.t, w + ': the set records the step the tank empties');
		check(set.results.length === 8 && set.counts.error === 0, w + ': every junction answered, none an error (' + JSON.stringify(set.counts) + ')');
		check(w === 'all' ? set.at.stepsDone === rr.frames.filter((f) => f.t < emp.t).length : set.at.t < emp.t, w + ': only steps before the tank empties were tested');
	}
	L.setDm(1);

	head('6. CRITICALITY OVER THE WHOLE RUN (Net1: pump 9 and pipe 10 are the only supply to the tank)');
	open('Net1.lwn');
	L.setEngine('epanet');
	L.minPressureSet('40');
	L.critSet('scope', 'all');
	L.critSet('when', 'run');
	const cr = await L.runcrit();
	check(cr && cr.ok && cr.wholeRun === 25, 'the whole-run set says it covers 25 reporting steps');
	// the independent reading: Net1 with the link removed, run once, tank level read off its frames
	async function emptyOf(linkId) {
		const m = L.assembleModel();
		m.links = m.links.filter((l) => l.id !== linkId);
		// a rule that names the link would be an input error to EPANET, as it is in the sweep's case model
		if (Array.isArray(m.rules)) { m.rules = m.rules.filter((r) => !(r.links || []).includes(linkId)); }
		const r = await EC.lpnEpanetRun(m, {});
		const tank = m.nodes.find((n) => n.type === 'tank');
		const f = r.frames.find((fr) => fr.levels[tank.id] <= (tank.minLevel || 0) + 1e-3);
		return { tank: tank.id, t: f ? f.t : null, frames: r.frames, model: m };
	}
	for (const id of ['9', '10']) {
		const rec = cr.byId[id], want = await emptyOf(id);
		check(rec.run && rec.run.emptyAt && rec.run.emptyAt.id === want.tank && rec.run.emptyAt.t === want.t && want.t !== null,
			`outage of link ${id}: the tank empties at ${rec.run && rec.run.emptyAt ? EC.lpnFormatTime(rec.run.emptyAt.t) : 'never'} (an independent run says ${want.t === null ? 'never' : EC.lpnFormatTime(want.t)})`);
		check(rec.run.belowSeconds === (24 * 3600 - rec.run.emptyAt.t) && EC.lpnCriticalitySeverity(rec) === 'fail', '  and it counts as a failure with the hours actually spent below the minimum, the last step an instant (' + rec.run.belowSeconds / 3600 + ' h)');
		check(rec.run.lowest && rec.run.lowest.t < rec.run.emptyAt.t, '  and its lowest pressure is read before the tank emptied, not from a disconnected network');
	}
	{
		const rec = cr.byId['11'], want = await emptyOf('11');
		let lo = Infinity, at = null;
		want.frames.forEach((f) => want.model.nodes.forEach((n) => {
			if (n.type === 'junction' && f.pressures[n.id] < lo) { lo = f.pressures[n.id]; at = f.t; }
		}));
		check(rec.run.emptyAt === null && want.t === null, 'outage of link 11: no tank empties');
		check(Math.abs(rec.run.lowest.pressure - lo) < 1e-4 && rec.run.lowest.t === at, `  and its lowest pressure over the run is the independent run's (${(lo / 0.703070).toFixed(2)} psi at ${EC.lpnFormatTime(at)}; difference ${Math.abs(rec.run.lowest.pressure - lo).toExponential(2)} m, the connector's head loss)`);
	}
	{
		// OUTAGE DURATION (Sue, Tom 2026-12-21): a tank counts as a source only for the first N hours of the run.
		const t9 = cr.byId['9'].run.emptyAt.t, h = t9 / 3600;
		check(cr.outageHours === 24 && h < 24, 'the default outage duration is 24 hours and the tank empties inside it (' + h + ' h)');
		L.critSet('epsHours', String(h / 2));
		const ca = await L.runcrit();
		check(ca.byId['9'].run.emptyAt === null && EC.lpnCriticalitySeverity(ca.byId['9']) !== 'fail' && ca.byId['9'].run.steps < 25,
			'an outage shorter than the tank lasts (' + h / 2 + ' h): pump 9 passes, and only the first steps are judged (' + ca.byId['9'].run.steps + ')');
		L.critSet('epsHours', String(h + 1));
		const cb = await L.runcrit();
		check(cb.byId['9'].run.emptyAt && cb.byId['9'].run.emptyAt.t === t9 && EC.lpnCriticalitySeverity(cb.byId['9']) === 'fail',
			'an outage longer than the tank lasts (' + (h + 1) + ' h): pump 9 fails, the tank empties at the same step');
		// the defaults are the whole run: start 0:00, duration the simulation length (24 h), never the clock
		L.critSet('epsStart', '0:00'); L.critSet('epsHours', null);
		const cc = await L.runcrit();
		check(cc.outageHours === 24 && cc.window.start === 0 && cc.window.end === 86400 && !cc.window.extended && cc.byId['9'].run.emptyAt && cc.byId['9'].run.emptyAt.t === t9 && cc.wholeRun === 25,
			'untouched boxes: start 0:00, duration 24 h (the simulation length), the whole run judged over 25 steps');
		// refused by name, with nothing run
		const noteNow = () => { const k = (n) => (n && (n.childNodes || n.children)) || []; const t = (n) => (!n ? '' : (k(n).length ? k(n).map(t).join('') : String(n.textContent || n._text || ''))); return t(byId.lpn_crit_report); };
		for (const [v, msg] of [['', 'Enter the outage duration in hours.'], ['abc', 'Outage duration must be a number of hours, 0 or more.'], ['-2', 'Outage duration must be a number of hours, 0 or more.']]) {
			L.critSet('epsHours', v);
			const rr = await L.runcrit();
			check(rr === null && L.critRun() === null && noteNow().indexOf(msg) >= 0, `duration "${v}" is refused with: ${msg}`);
		}
		L.critSet('epsHours', '24'); L.critSet('epsStart', 'soon');
		check((await L.runcrit()) === null && noteNow().indexOf('Enter the outage start as a time, such as 6:00.') >= 0, 'an outage start that is no time is refused: "Enter the outage start as a time, such as 6:00."');
		L.critSet('epsStart', '0:00');
		L.critSet('epsHours', '24');
	}
	L.critSet('when', 'now');
	const cn = await L.runcrit();
	check(cn.ok && !cn.wholeRun && cn.results.every((r) => r.run === undefined), 'the step on screen is unchanged: no run record on any row');

	head('6b. CRITICALITY WHOLE RUN: DEMAND NOT SERVED IS THE LARGEST OVER THE RUN');
	open('Net3.lwn');
	L.setEngine('epanet');
	L.minPressureSet('20');
	L.critSet('when', 'run');
	const c3 = await L.runcrit();
	const base3 = await L.analysisRun();
	const peakOf = (rec) => {
		let peak = 0, peakT = null;
		base3.frames.forEach((f) => {
			const sum = rec.cutOff.reduce((x, id) => x + f.demands[id], 0);
			if (sum > peak) { peak = sum; peakT = f.t; }
		});
		return { peak, peakT };
	};
	const cutting = c3.results.filter((r) => r.cutOff && r.cutOff.length && peakOf(r).peak > 0);
	check(cutting.length > 0, 'some Net3 outage cuts off a junction that has demand (' + cutting.map((r) => r.id).join(',') + ')');
	cutting.forEach((r) => {
		const w = peakOf(r);
		check(Math.abs(r.unserved - w.peak) < 1e-12 && r.unservedAt === w.peakT,
			`outage of link ${r.id} cuts off ${r.cutOff.join(',')}: demand not served is the run's own peak (${(w.peak * 15850.3231).toFixed(2)} gpm at ${EC.lpnFormatTime(w.peakT)})`);
	});
	L.critSet('when', 'now');

	head('6c. CRITICALITY EXTENDED PERIOD: THE OUTAGE BEGINS AT THE OUTAGE START, NOT THE CLOCK (Net2, 55 hours, Tom 2026-12-29)');
	// Tom: "I assume that we want the break to begin at the time in question and to continue from then for the
	// specified duration." The independent reading: the intact Net2 run once, with a control that closes the link
	// at the start time (EPANET's own AT TIME control), and the window judged from its frames. Nothing of the
	// sweep's own method (a case that begins at the start time on the levels the intact run had) is shared.
	{
		const kids = (n) => (n && (n.childNodes || n.children)) || [];
		const textOf = (n) => (!n ? '' : (kids(n).length ? kids(n).map(textOf).join('') : String(n.textContent || n._text || '')));
		const noteText = () => textOf(byId.lpn_crit_report);
		const hh = (t) => EC.lpnFormatTime(t);
		open('Net2.lwn');
		L.setEngine('epanet');
		L.minPressureSet('20');
		L.critSet('when', 'run');
		L.critSet('scope', 'selected');
		const base = await L.analysisRun();
		const tank = L.assembleModel().nodes.find((n) => n.type === 'tank');
		const mDur = L.assembleModel().time.times.duration;
		check(mDur === 55 * 3600 && base.frames.length === 56 && !!tank, 'Net2: 55 hours, 56 reporting steps, one tank (' + (tank && tank.id) + ')');
		const levelAt = (t) => base.frames.find((f) => f.t === t).levels[tank.id];
		check(Math.abs(levelAt(6 * 3600) - tank.level) > 1e-6, 'the tank is not at its starting level at 6:00 (it is ' + levelAt(6 * 3600).toFixed(4) + ' m against ' + tank.level + ' m at 0:00), so a start at 6:00 must begin from the 6:00 level');
		// independent: the link closed by a timed control, the same model run once by EPANET itself
		async function independent(id, startS, hours) {
			const m = L.assembleModel();
			const endS = hours > 0 ? startS + hours * 3600 : mDur;
			m.time = Object.assign({}, m.time, { times: Object.assign({}, m.time.times, { duration: Math.max(endS, mDur) }),
				controls: (m.time.controls || []).concat([{ link: id, condition: { kind: 'time', seconds: startS }, action: { status: 'closed' } }]) });
			const r = await EC.lpnEpanetRun(m, {});
			const win = r.frames.filter((f) => f.t >= startS && f.t <= endS);
			let lo = Infinity, at = null;
			const junctions = m.nodes.filter((n) => n.type === 'junction');
			win.forEach((f) => junctions.forEach((n) => { const p = f.pressures[n.id]; if (typeof p === 'number' && p < lo) { lo = p; at = f.t; } }));
			return { steps: win.length, lowest: lo, at, empty: EC.lpnEpsTankEmptyAt(win, m, null), tankAtStart: (r.frames.find((f) => f.t === startS) || {}).levels };
		}
		// which links to try: those whose loss cuts nothing off and moves the lowest pressure the most when out from 0:00
		L.critSet('scope', 'all');
		L.critSet('epsHours', '24');
		const all0 = await L.runcrit();
		const cand = all0.results.filter((r) => r.state !== 'error' && (!r.cutOff || !r.cutOff.length) && r.run && r.run.lowest).slice(0, 400);
		const bl = all0.baselineRun.lowest.pressure;
		const pick = cand.slice().sort((a, b) => (bl - b.run.lowest.pressure) - (bl - a.run.lowest.pressure))[0];
		check(!!pick, 'the link whose loss drops the lowest pressure most without cutting anything off, for the comparison (' + (pick && pick.id) + ', ' + (pick && pick.run.lowest.pressure.toFixed(3)) + ' m against ' + bl.toFixed(3) + ' m with nothing broken, outage from 0:00)');
		L.critSet('scope', 'selected');
		L.setSelectionList([{ kind: 'link', id: pick.id }]);

		// (a) begins at 6:00, lasts 24 hours
		startAt(6 * 3600);
		check(EC.lpnTimeNow() === 6 * 3600, 'the clock is at 6:00');
		L.critSet('epsHours', '24');
		const a = await L.runcrit();
		const ra = a.byId[pick.id], ia = await independent(pick.id, 6 * 3600, 24);
		check(a.window && a.window.start === 21600 && a.window.end === 108000 && !a.window.extended, 'the window is 6:00 to 30:00, not extended');
		check(ra.run.steps === 25 && ia.steps === 25 && a.wholeRun === 25, '25 reporting steps judged (6:00 through 30:00 inclusive)');
		check(Math.abs(ra.run.lowest.pressure - ia.lowest) < 1e-3 && ra.run.lowest.t === ia.at,
			`link ${pick.id}: lowest pressure ${(ra.run.lowest.pressure).toFixed(5)} m at ${hh(ra.run.lowest.t)}; the independent timed-control run says ${ia.lowest.toFixed(5)} m at ${hh(ia.at)}`);
		check(JSON.stringify(ra.run.emptyAt) === JSON.stringify(ia.empty), 'the tank-empty answer is the same as the independent run (' + JSON.stringify(ia.empty) + ')');
		check(a.baselineRun.steps === 25, 'the nothing-broken baseline was judged over the same 25 steps');
		check(noteText().indexOf('Each pipe, pump, or valve was out from 6:00 to 30:00 (24 h). Pressures were judged at every reporting step in that time: 6:00 through 30:00.') >= 0, 'the note: "Each pipe, pump, or valve was out from 6:00 to 30:00 (24 h). ... in that time: 6:00 through 30:00."');
		check(noteText().indexOf('Reporting steps judged') < 0 && noteText().indexOf('began at') < 0 && noteText().indexOf('first') < 0, 'the bare count and the old wording are gone');
		// a short outage, 2 hours from 6:00: judged on 6:00 to 8:00, not on the run's first 2 hours (which is what the older reading did)
		L.critSet('epsHours', '2');
		const s6 = await L.runcrit(), i6 = await independent(pick.id, 6 * 3600, 2);
		check(noteText().indexOf('Each pipe, pump, or valve was out from 6:00 to 8:00 (2 h). Pressures were judged at every reporting step in that time: 6:00, 7:00 and 8:00.') >= 0, 'the note: "Each pipe, pump, or valve was out from 6:00 to 8:00 (2 h). Pressures were judged at every reporting step in that time: 6:00, 7:00 and 8:00."');
		check(s6.window.start === 21600 && s6.window.end === 28800 && s6.byId[pick.id].run.steps === 3 && i6.steps === 3 &&
			Math.abs(s6.byId[pick.id].run.lowest.pressure - i6.lowest) < 1e-3 && s6.byId[pick.id].run.lowest.t === i6.at,
			`2 hours from 6:00: 3 steps, lowest ${s6.byId[pick.id].run.lowest.pressure.toFixed(4)} m at ${hh(s6.byId[pick.id].run.lowest.t)}; the independent run says ${i6.lowest.toFixed(4)} m at ${hh(i6.at)}`);
		// the clock does not set the start: the same box with the clock moved elsewhere is the same answer
		EC.lpnTimeGoTo(20 * 3600);
		startAt(0); EC.lpnTimeGoTo(20 * 3600);
		const s0 = await L.runcrit();
		check(s0.window.start === 0 && s0.window.end === 7200 && Math.abs(s0.byId[pick.id].run.lowest.pressure - s6.byId[pick.id].run.lowest.pressure) > 0.01,
			`2 hours from 0:00 is another answer (${s0.byId[pick.id].run.lowest.pressure.toFixed(4)} m), so the start time matters`);
		L.critSet('epsHours', '24');
		// the built-in solver gives the same answer as EPANET for the same outage (6:00, 24 hours)
		L.setEngine('native');
		startAt(6 * 3600);
		const an = await L.runcrit();
		L.setEngine('epanet');
		check(an.ok && an.byId[pick.id].run.steps === 25 && Math.abs(an.byId[pick.id].run.lowest.pressure - ra.run.lowest.pressure) < 1e-2,
			`the built-in solver gives the same outage (6:00 for 24 hours): lowest ${an.byId[pick.id].run.lowest.pressure.toFixed(4)} m against EPANET's ${ra.run.lowest.pressure.toFixed(4)} m`);
		// (b) begins at 50:00, lasts 24 hours: runs past the 55:00 end
		startAt(50 * 3600);
		check(EC.lpnTimeNow() === 50 * 3600, 'the clock is at 50:00');
		const b = await L.runcrit();
		const rb = b.byId[pick.id], ib = await independent(pick.id, 50 * 3600, 24);
		check(b.window.start === 180000 && b.window.end === 266400 && b.window.extended === true && b.window.simEnd === 198000, 'the window is 50:00 to 74:00 and says the run was extended past 55:00');
		check(rb.run.steps === 25 && ib.steps === 25, '25 steps judged although the simulation has only 5 after 50:00 (' + rb.run.steps + ')');
		check(Math.abs(rb.run.lowest.pressure - ib.lowest) < 1e-3 && rb.run.lowest.t === ib.at,
			`extended: lowest ${rb.run.lowest.pressure.toFixed(5)} m at ${hh(rb.run.lowest.t)}; independent (duration set to 74:00, patterns repeating) ${ib.lowest.toFixed(5)} m at ${hh(ib.at)}`);
		check(noteText().indexOf('The simulation lasts 55:00, so it was extended to 74:00 to cover the outage. The patterns repeat, as in EPANET.') >= 0, 'the note says the simulation was extended from 55:00 to 74:00');
		// (c) the duration left at its default from 50:00: to the end of the simulation, 55:00
		L.critSet('epsHours', null);
		const c = await L.runcrit();
		const rc = c.byId[pick.id], ic = await independent(pick.id, 50 * 3600, 0);
		check(c.outageHours === 5 && c.window.end === 198000 && !c.window.extended && rc.run.steps === 6 && ic.steps === 6, 'default duration from 50:00 is 5 h: to the end at 55:00, 6 steps');
		check(Math.abs(rc.run.lowest.pressure - ic.lowest) < 1e-3 && rc.run.lowest.t === ic.at, 'default duration: the lowest pressure is the independent run\'s (' + ic.lowest.toFixed(5) + ' m at ' + hh(ic.at) + ')');
		check(noteText().indexOf('Each pipe, pump, or valve was out from 50:00 to 55:00 (5 h). Pressures were judged at every reporting step in that time: 50:00, 51:00, 52:00, 53:00, 54:00 and 55:00.') >= 0, 'the note lists the six steps: "... in that time: 50:00, 51:00, 52:00, 53:00, 54:00 and 55:00."');
		// the last step, at the end of the window, is judged with the pipe out (the control stays closed): the independent run reads it too
		check(c.window.steps[c.window.steps.length - 1] === 198000 && ic.steps === c.window.steps.length, 'the step at the end of the outage (55:00) is among those judged, as in the independent run');
		// the whole run: 0:00 to the end, 24 h on Net2 is not the whole run (55 h); the whole 55 h is
		L.critSet('epsStart', '0:00'); L.critSet('epsHours', null);
		const cw = await L.runcrit();
		check(cw.window.start === 0 && cw.window.end === 198000 && noteText().indexOf('Each pipe, pump, or valve was out from 0:00 to 55:00 (55 h), the whole simulation. Pressures were judged at every reporting step in that time.') >= 0,
			'the whole run: "Each pipe, pump, or valve was out from 0:00 to 55:00 (55 h), the whole simulation. Pressures were judged at every reporting step in that time."');
		L.critSet('epsStart', '50:00');
		L.critSet('epsHours', '0');
		// a 0-hour outage: accepted. Run the intact network to S, then each link out and one solve at that instant, every tank a source,
		// the tank at its level at S; equal to a single-step solve of the same link out, with the tanks at the unbroken run's levels at S.
		{
			L.critSet('epsStart', '6:00'); L.critSet('epsHours', '0'); L.critSet('scope', 'selected');
			L.setSelectionList([{ kind: 'link', id: pick.id }]);
			const z = await L.runcrit();
			check(!!z && z.ok && z.window.instant === true && z.window.start === 21600 && z.window.end === 21600 && z.outageHours === 0 && z.byId[pick.id].run.steps === 1, '0 hours from 6:00 is accepted: one step judged (' + (z && z.byId[pick.id].run.steps) + ')');
			check(noteText().indexOf('Each pipe, pump, or valve went out at 6:00 and the network was solved at that instant only, so tank drawdown and later changes were not tested.') >= 0, 'the 0-hour note: "Each pipe, pump, or valve went out at 6:00 and the network was solved at that instant only, ..."');
			check(noteText().indexOf('A tank counts as a source until it empties') < 0, 'the tank-drawdown note is not shown for 0 hours');
			check(!z.byId[pick.id].run.emptyAt, 'a 0-hour run does not test a tank emptying');
			// the one-step reading: the page's own snapshot at 6:00 (tank at the unbroken run's 6:00 level, pattern demands and controls as then), the
			// link out, every tank a source, one solve. Held to 1 mm.
			const unb = await L.analysisRun();
			const lv = unb.frames.find((f) => f.t === 21600).levels;
			const m1 = L.analysisModelAt(21600, EC.lpnTimeFrameResult(unb, 21600));
			m1.links = m1.links.filter((l) => l.id !== pick.id);
			// the one-instant entry point, as the Single time step mode uses it (the time-run entry would apply the patterns a second time)
			const single = await EC.lpnSolveEpanet(m1, {});
			const lo1 = Math.min(...m1.nodes.filter((n) => n.type === 'junction').map((n) => single.pressures[n.id]));
			check(Math.abs(z.byId[pick.id].run.lowest.pressure - lo1) < 1e-3, `0 hours at 6:00: lowest pressure ${z.byId[pick.id].run.lowest.pressure.toFixed(4)} m; a one-step solve of the same link out with the tank at its 6:00 level (${lv[tank.id].toFixed(3)} m, not ${tank.level} m at 0:00) says ${lo1.toFixed(4)} m`);
			const mT = L.assembleModel();
			mT.time = Object.assign({}, mT.time, { times: Object.assign({}, mT.time.times, { duration: 21600 }), controls: (mT.time.controls || []).concat([{ link: pick.id, condition: { kind: 'time', seconds: 21600 }, action: { status: 'closed' } }]) });
			const rT = await EC.lpnEpanetRun(mT, {}), fT = rT.frames.find((f) => f.t === 21600);
			const loT = Math.min(...mT.nodes.filter((n) => n.type === 'junction').map((n) => fT.pressures[n.id]));
			check(Math.abs(z.byId[pick.id].run.lowest.pressure - loT)< 1e-3, `0 hours at 6:00 equals EPANET run to 6:00 with the link closed there by a timed control: ${loT.toFixed(5)} m`);
			// the built-in solver gives the same 0-hour answer as EPANET
			L.setEngine('native');
			const zn = await L.runcrit();
			L.setEngine('epanet');
			check(!!zn && zn.window.instant && zn.byId[pick.id].run.steps === 1 && Math.abs(zn.byId[pick.id].run.lowest.pressure - z.byId[pick.id].run.lowest.pressure) < 1e-2,
				`0 hours at 6:00, built-in solver: lowest ${zn && zn.byId[pick.id].run ? zn.byId[pick.id].run.lowest.pressure.toFixed(4) : 'none'} m against EPANET's ${z.byId[pick.id].run.lowest.pressure.toFixed(4)} m`);
			check(Math.abs(lv[tank.id] - tank.level) > 1e-6, 'the tank level at 6:00 differs from 0:00, so the equality above needs the evolved level');
			L.critSet('scope', 'all');
		}
		{
			const noteNow = () => noteText();
			const T2 = L.getDoc().times || (L.getDoc().time && L.getDoc().time.times);
			// a start inside a pattern period would leave the cut demand on until the period ends: refused by name
			L.critSet('epsHours', '2'); L.critSet('epsStart', '6:30');
			check((await L.runcrit()) === null && noteNow().indexOf('The outage start must be a whole number of pattern time steps (1:00 each) after 0:00, so that the demand of any area cut off stops at the moment the pipe closes.') >= 0, 'a start of 6:30 on hourly patterns is refused: "The outage start must fall on a pattern time step (1:00), so that demand stops exactly when the pipe closes."');
			L.critSet('epsStart', '6:00');
			check((await L.runcrit()) !== null, 'a start of 6:00 on the same patterns runs');
			// a start at or after the end, duration untouched: the refusal names the start
			L.critSet('epsHours', null); L.critSet('epsStart', '55:00');
			check((await L.runcrit()) === null && noteNow().indexOf('The outage start is at or after the end of the simulation (55:00).') >= 0, 'a start at the end with the duration untouched: "The outage start is at or after the end of the simulation (55:00)."');
			L.critSet('epsStart', '60:00');
			check((await L.runcrit()) === null && noteNow().indexOf('(55:00)') >= 0, 'a start past the end is refused the same way');
			// an untouched duration follows the simulation: lengthen it and the default follows, it is not a stale number
			L.critSet('epsStart', '50:00');
			const dur0 = T2 && T2.duration;
			const r55 = await L.runcrit();
			check(r55.outageHours === 5, 'untouched duration from 50:00 on a 55:00 simulation is 5 h');
			if (T2 && dur0) {
				T2.duration = 58 * 3600;
				const r58 = await L.runcrit();
				T2.duration = dur0;
				check(r58 && r58.outageHours === 8, 'the simulation lengthened to 58:00 with the box untouched: the duration is 8 h, not a stale 5 (' + (r58 && r58.outageHours) + ')');
			}
			// a window with no reporting step judges nothing and says so
			L.critSet('epsStart', '6:00'); L.critSet('epsHours', '2');
			const realRun = EC.lpnTimeRunModel;
			EC.lpnTimeRunModel = (m, o) => realRun(m, o).then((run) => Object.assign({}, run, { frames: run.frames.filter((f) => f.t < 21600) }));
			let none; try { none = await L.runcrit(); } finally { EC.lpnTimeRunModel = realRun; }
			check(L.critRun() === null && noteNow().indexOf('No reporting step falls inside the outage. Lengthen the outage or change the reporting times.') >= 0, 'no reporting step in the window: "No reporting step falls inside the outage. Lengthen the outage or change the reporting times."');
			L.critSet('epsStart', '50:00'); L.critSet('epsHours', '0');
		}
		// one time step: unchanged, and says the time step it tested
		L.critSet('when', 'now');
		startAt(6 * 3600);
		L.critSet('outageHours', '24');
		const n = await L.runcrit();
		check(n.ok && !n.wholeRun && !n.window && noteText().indexOf('Time step: 6:00.') >= 0, 'one time step: no window, and the report says "Time step: 6:00."');
		// the one-time-step mode is unchanged: "Tank must supply for" 24 hours leaves 33 junctions without a supply when pipe 1 (L1) is out
		L.critSet('scope', 'all');
		const n24 = await L.runcrit();
		check(n24.byId['1'].noSupply && n24.byId['1'].noSupply.length === 33 && n24.outageHours === 24, 'one time step, tank must supply for 24 hours: pipe 1 leaves ' + (n24.byId['1'].noSupply || []).length + ' junctions without a supply (33 on master)');
		check(noteText().indexOf('Tank must supply for 24 hours.') >= 0, 'the note reads "Tank must supply for 24 hours. ..."');
		L.critSet('outageHours', '0');
		const n0 = await L.runcrit();
		check(n0.outageHours === 0 && n0.byId['1'].noSupply.length === 1 && noteText().indexOf('Tank must supply for 0 hours, so every tank counts as a source.') >= 0, 'tank must supply for 0 hours: every tank counts, so only the one junction no tank can serve is left without a supply (' + n0.byId['1'].noSupply.length + ')');
		L.critSet('outageHours', 'x');
		check((await L.runcrit()) === null && noteText().indexOf('Tank supply time must be a number of hours, 0 or more.') >= 0, 'a tank supply time that is no number is refused by name');
		L.critSet('outageHours', '24'); L.critSet('scope', 'selected');
		startAt(0);
		L.critSet('when', 'now');
		L.critSet('outageHours', '24');
		L.critSet('scope', 'all');
		// leave the page as the next section expects it: Net3 open, its run held
		open('Net3.lwn');
		L.setEngine('epanet');
		EC.lpnTimeRunNow();
		await wait(3000);
	}

	head('6e. CRITICALITY WHOLE RUN: A START BETWEEN REPORTING STEPS, A REPORT START AFTER IT, AND A RULE WITH UNITS');
	{
		const hh = (t) => EC.lpnFormatTime(t);
		// the sweep as the page calls it, and the independent reading: the same model run once by EPANET with a timed control
		const sweepOf = (model, id, T, hours) => EC.lpnCriticalitySweep(model, {
			solve: (m) => EC.lpnEpanetRun(m, {}).then((run) => EC.lpnEpsRunResult(run, m)),
			links: [id], minPressure: 0, outageHours: hours, startSeconds: T });
		async function indep(model, id, T, hours, pumpId) {
			const m = Object.assign({}, model), dur = model.time.times.duration, endS = hours > 0 ? T + hours * 3600 : dur;
			m.time = Object.assign({}, model.time, { times: Object.assign({}, model.time.times, { duration: Math.max(endS, dur) }),
				controls: (model.time.controls || []).concat([{ link: id, condition: { kind: 'time', seconds: T }, action: { status: 'closed' } }]) });
			const r = await EC.lpnEpanetRun(m, {});
			const win = r.frames.filter((f) => f.t >= T && f.t <= endS);
			let lo = Infinity;
			m.nodes.filter((n) => n.type === 'junction').forEach((n) => win.forEach((f) => { if (f.pressures[n.id] < lo) { lo = f.pressures[n.id]; } }));
			return { steps: win.length, lowest: lo, first: win[0] && win[0].t, pump: pumpId && win[0] ? win[0].statuses[pumpId] : undefined };
		}
		open('Net2.lwn');
		L.setEngine('epanet');
		const n2 = L.assembleModel();
		// (c) 2:30 is between hourly reporting steps: the window is judged from the first step after it, 3:00
		let a = await sweepOf(n2, '15', 9000, 3), ia = await indep(n2, '15', 9000, 3);
		check(a.ok && a.byId['15'].run.steps === 3 && ia.steps === 3 && ia.first === 10800, 'a start at 2:30, between steps, for 3 hours: judged on 3:00, 4:00 and 5:00 (3 steps; the independent run says ' + ia.steps + ' from ' + hh(ia.first) + ')');
		check(Math.abs(a.byId['15'].run.lowest.pressure - ia.lowest) < 1e-3, `  and the lowest pressure is the independent run's (${a.byId['15'].run.lowest.pressure.toFixed(4)} m against ${ia.lowest.toFixed(4)} m)`);
		// (c) Report Start 2:00 with the outage beginning at 1:00: no report frame exists at or before the start
		const nr = Object.assign({}, n2, { time: Object.assign({}, n2.time, { times: Object.assign({}, n2.time.times, { reportStart: 7200 }) }) });
		a = await sweepOf(nr, '15', 3600, 4); ia = await indep(nr, '15', 3600, 4);
		check(a.ok && a.byId['15'].run.steps === ia.steps && ia.steps === 4 && ia.first === 7200, `Report Start 2:00 and an outage from 1:00 for 4 hours: ${a.byId['15'].run.steps} steps from 2:00 (independent run: ${ia.steps})`);
		check(Math.abs(a.byId['15'].run.lowest.pressure - ia.lowest) < 1e-3, `  and the lowest pressure is the independent run's (${a.byId['15'].run.lowest.pressure.toFixed(4)} m against ${ia.lowest.toFixed(4)} m), the tank at its real level at 1:00, not at 0:00`);
		// (f) a rule that waits for "10 HOURS" on Munday's pump, the outage beginning at 12:00, after the rule's time
		open('Community-well-tank.lwn');
		L.setEngine('epanet');
		const mu = L.assembleModel();
		const blocks = EC.lpnRuleParse(['RULE TenHours', 'IF SYSTEM TIME >= 10 HOURS', 'THEN PUMP WP-1 STATUS IS CLOSED', 'PRIORITY 5']);
		check(blocks.length === 1 && blocks[0].ok, 'the rule "IF SYSTEM TIME >= 10 HOURS" is read');
		const withRule = Object.assign({}, mu, { rules: [EC.lpnRuleConvert(blocks[0], (v) => v, null)] });
		const run0 = await EC.lpnEpanetRun(withRule, {});
		const pumpAfter = run0.frames.filter((f) => f.t >= 12 * 3600).map((f) => f.statuses['WP-1']);
		check(run0.ok && pumpAfter.length > 0 && pumpAfter.every((x) => x === 'closed'), 'with that rule the pump is closed from 12:00 on (' + pumpAfter.length + ' steps), so the rule acted on the units (10 HOURS)');
		const b = await sweepOf(withRule, 'L-1', 12 * 3600, 3), ib = await indep(withRule, 'L-1', 12 * 3600, 3, 'WP-1');
		check(b.ok && b.byId['L-1'].run.steps === 4 && ib.steps === 4 && ib.pump === 'closed', 'pipe L-1 out from 12:00 for 3 hours: 4 steps, the pump closed at the start in the independent run');
		check(Math.abs(b.byId['L-1'].run.lowest.pressure - ib.lowest) < 1e-2, `  and the lowest pressure (within EPANET's own convergence, 1 cm, with the pump toggling) is the independent run's (${b.byId['L-1'].run.lowest.pressure.toFixed(4)} m against ${ib.lowest.toFixed(4)} m)`);
		open('Net3.lwn');
		L.setEngine('epanet');
		EC.lpnTimeRunNow();
		await wait(3000);
	}

	head('6f. CRITICALITY WHOLE RUN: A BRIDGE AT 6:00 (Net3); THE JUNCTIONS IT CUTS OFF DRAW NOTHING FROM 6:00');
	// A link whose loss cuts junctions off. Those junctions must not draw their demand through the closed link from 6:00.
	// Independent reading: EPANET itself, the link closed by a timed control and each cut junction given, by hand, a pattern
	// of its own demand up to 6:00 and 0 after. Compared: the lowest pressure of the junctions still supplied over the
	// window, and the tank levels and a pressure at the end of it, frame by frame.
	{
		open('Net3.lwn');
		L.setEngine('epanet');
		L.minPressureSet('20');
		L.critSet('when', 'run'); L.critSet('scope', 'all'); L.critSet('epsHours', '4');
		const T = 6 * 3600, END = 10 * 3600;
		EC.lpnTimeRunNow(); await wait(3000);
		startAt(T);
		const real = EC.lpnTimeRunModel; let lastFrames = null;
		EC.lpnTimeRunModel = function (m, o) { return real(m, o).then((run) => { lastFrames = run.frames; return run; }); };
		let set;
		try { set = await L.runcrit(); } finally { EC.lpnTimeRunModel = real; }
		const bridges = set.results.filter((r) => r.cutOff && r.cutOff.length && r.run);
		check(bridges.length > 0, 'Net3 has links that cut junctions off (' + bridges.map((r) => r.id + ':' + r.cutOff.length).join(' ') + ')');
		const m0 = L.assembleModel();
		const pats = m0.time.patterns, pStep = m0.time.times.patternStep, pStart = m0.time.times.patternStart || 0;
		const eff = (n, t) => {
			const mult = (pid) => { const q = pats.find((x) => x.id === pid); return q ? EC.lpnPatternValue(q, t, pStep, pStart) : 1; };
			if (n.demands && n.demands.length) { return n.demands.reduce((a, r) => a + (r.base || 0) * mult(r.pattern), 0); }
			return typeof n.demandBase === 'number' ? n.demandBase * mult(n.demandPattern) : (n.demand || 0);
		};
		async function indep(rec, zero) {
			const m = Object.assign({}, m0), cutSet = new Set(rec.cutOff);
			const hours = m0.time.times.duration / 3600 + 2;
			const extra = [];
			m.nodes = m0.nodes.map((n) => {
				if (!zero || !cutSet.has(n.id) || n.type !== 'junction') { return n; }
				const vals = [];
				for (let j = 0; j < hours; j++) { vals.push(j * 3600 >= T ? 0 : eff(n, j * 3600)); }
				extra.push({ id: 'ZERO' + n.id, multipliers: vals });
				return Object.assign({}, n, { demands: null, demandBase: 1, demandPattern: 'ZERO' + n.id });
			});
			m.time = Object.assign({}, m0.time, { patterns: pats.concat(extra), controls: (m0.time.controls || []).concat([{ link: rec.id, condition: { kind: 'time', seconds: T }, action: { status: 'closed' } }]) });
			const r = await EC.lpnEpanetRun(m, {});
			const win = r.frames.filter((f) => f.t >= T && f.t <= END);
			let lo = Infinity;
			win.forEach((f) => m.nodes.forEach((n) => { if (n.type === 'junction' && !cutSet.has(n.id) && !(n.id in (L.baseDry || {})) && f.pressures[n.id] < lo) { lo = f.pressures[n.id]; } }));
			return { lo, last: win[win.length - 1], steps: win.length };
		}
		let discriminated = 0;
		const zeroLo = {};
		for (const rec of bridges.slice(0, 4)) {
			const withZero = await indep(rec, true), without = await indep(rec, false);
			zeroLo[rec.id] = withZero.lo;
			check(rec.run.steps === withZero.steps && withZero.steps === 5, `link ${rec.id} (cuts off ${rec.cutOff.length} junctions): 5 steps judged`);
			check(Math.abs(rec.run.lowest.pressure - withZero.lo) < 1e-3, `  lowest pressure of what is still supplied: ${rec.run.lowest.pressure.toFixed(4)} m; independent run with the cut junctions' demand zeroed from 6:00: ${withZero.lo.toFixed(4)} m (with the demand left on: ${without.lo.toFixed(4)} m)`);
			if (Math.abs(withZero.lo - without.lo) > 1e-3) { discriminated++; }
		}
		console.log('    (EPANET leaves a closed link out of its equations: the drawn and the zeroed runs differ by more than 1 mm for ' + discriminated + ' of ' + Math.min(4, bridges.length) + ' of these bridges)');
		// the built-in solver, same outages
		L.setEngine('native');
		startAt(T);
		const setN = await L.runcrit();
		L.setEngine('epanet');
		for (const id of Object.keys(zeroLo)) {
			const rn = setN.byId[id];
			check(rn && rn.run && Math.abs(rn.run.lowest.pressure - zeroLo[id]) < 1e-2, `built-in solver, link ${id}: lowest of what is still supplied ${rn && rn.run ? rn.run.lowest.pressure.toFixed(4) : 'none'} m against the independent EPANET run ${zeroLo[id].toFixed(4)} m`);
		}
		// frame-by-frame on one bridge: tank levels and a supplied junction's pressure at the end of the window
		if (bridges.length) {
			const rec = bridges.find((r) => r.id === set.results.find((x) => x === r).id);
			EC.lpnTimeRunModel = function (m, o) { return real(m, o).then((run) => { lastFrames = run.frames; return run; }); };
			L.critSet('scope', 'selected'); L.setSelectionList([{ kind: 'link', id: rec.id }]);
			let one;
			try { one = await L.runcrit(); } finally { EC.lpnTimeRunModel = real; }
			const ind = await indep(rec, true);
			const ours = lastFrames.find((f) => f.t === END);
			const tanks = m0.nodes.filter((n) => n.type === 'tank');
			const worstTank = Math.max(...tanks.map((n) => Math.abs(ours.levels[n.id] - ind.last.levels[n.id])));
			check(one.ok && worstTank < 1e-3, `link ${rec.id}: every tank level at 10:00 is the independent run's (worst difference ${worstTank.toExponential(2)} m)`);
			const supplied = m0.nodes.filter((n) => n.type === 'junction' && !rec.cutOff.includes(n.id));
			const worstP = Math.max(...supplied.map((n) => Math.abs(ours.pressures[n.id] - ind.last.pressures[n.id])));
			check(worstP < 1e-2, `  and every supplied junction's pressure at 10:00 is (worst difference ${worstP.toExponential(2)} m)`);
		}
		startAt(0);
		L.critSet('when', 'now'); L.critSet('scope', 'all'); L.critSet('outageHours', '24');
	}

	head('6g. CRITICALITY WHOLE RUN FROM 0:00 (Net2, every link, both engines; Perry 2026-12-22: five rows "gave no answer")');
	{
		open('Net2.lwn');
		L.minPressureSet('20');
		L.critSet('when', 'run'); L.critSet('scope', 'all');
		const hh = (t) => EC.lpnFormatTime(t);
		for (const eng of ['epanet', 'native']) {
			L.setEngine(eng);
			for (const hours of ['2', null]) {
				startAt(0);
				L.critSet('epsHours', hours);
				const set = await L.runcrit();
				const bad = set.results.filter((r) => r.state === 'error');
				check(set.ok && set.results.length === 40 && bad.length === 0 && set.window.start === 0,
					`${eng}, from 0:00, duration ${hours === null ? 'at its default (the whole run)' : '"' + hours + '"'}: all ${set.results.length} links solve, ${bad.length} give no answer ${bad.map((r) => r.id + ' ' + r.code).join(',')}`);
				if (eng === 'epanet' && hours === '2') {
					// the independent reading: EPANET run once with the link closed by a control at time 0, judged on 0:00 to 2:00
					const m = L.assembleModel();
					let worst = 0, n = 0;
					for (const rec of set.results.filter((r) => !r.cutOff.length && r.run)) {
						const m2 = Object.assign({}, m);
						m2.time = Object.assign({}, m.time, { controls: (m.time.controls || []).concat([{ link: rec.id, condition: { kind: 'time', seconds: 0 }, action: { status: 'closed' } }]) });
						const r = await EC.lpnEpanetRun(m2, {});
						let lo = Infinity;
						r.frames.filter((f) => f.t <= 7200).forEach((f) => m.nodes.forEach((x) => { if (x.type === 'junction' && f.pressures[x.id] < lo) { lo = f.pressures[x.id]; } }));
						worst = Math.max(worst, Math.abs(lo - rec.run.lowest.pressure)); n++;
					}
					check(n > 10 && worst < 1e-3, `the ${n} links that cut nothing off: lowest pressure over 0:00 to 2:00 is the independent EPANET run's (worst difference ${worst.toExponential(2)} m)`);
					check(set.byId['1'].cutOff.join() === '1', 'pipe 1 cuts off junction 1 only (' + set.byId['1'].cutOff.join() + ')');
				}
			}
		}
		L.setEngine('epanet');
		startAt(0);
		L.critSet('when', 'now'); L.critSet('outageHours', '24');
	}

	head('6d. CRITICALITY WHOLE RUN: PUMPS BEGIN IN THE STATUS THE INTACT RUN HAD (Munday well and tank, Tom 2026-12-22)');
	// The well pump WP-1 is run by two controls on the tank level (open below 16 ft, closed above 19 ft), so the
	// status at a given hour depends on what happened before it. An outage that begins then must begin with the pump
	// as it was. Independent reading: EPANET itself, the intact network with a timed control closing the link at
	// the start time; the pump's status at the start step and the window's lowest pressure are read off its frames.
	{
		const hh = (t) => EC.lpnFormatTime(t);
		open('Community-well-tank.lwn');
		L.setEngine('epanet');
		L.minPressureSet('20');
		L.critSet('when', 'run');
		const base = await L.analysisRun();
		const M0 = L.assembleModel();
		const dur = M0.time.times.duration;
		const pumpAt = (t) => (base.frames.find((f) => f.t === t) || { statuses: {} }).statuses['WP-1'];
		const onT = base.frames.map((f) => f.t).find((t) => t > 0 && pumpAt(t) === 'open' && pumpAt(t - 3600) === 'open');
		const offT = base.frames.map((f) => f.t).find((t) => t > 0 && pumpAt(t) === 'closed' && pumpAt(t - 3600) === 'closed' && t + 3 * 3600 <= dur);
		const flips = base.frames.filter((f, k) => k > 0 && f.statuses['WP-1'] !== base.frames[k - 1].statuses['WP-1']).length;
		check(onT !== undefined && offT !== undefined && flips >= 2, `the intact run has the pump on (e.g. ${onT === undefined ? 'never' : hh(onT)}) and off (e.g. ${offT === undefined ? 'never' : hh(offT)}) at different hours, ${flips} changes of status`);
		async function independent(id, startS, hours) {
			const m = L.assembleModel(), endS = startS + hours * 3600;
			m.time = Object.assign({}, m.time, { times: Object.assign({}, m.time.times, { duration: Math.max(endS, dur) }),
				controls: (m.time.controls || []).concat([{ link: id, condition: { kind: 'time', seconds: startS }, action: { status: 'closed' } }]) });
			const r = await EC.lpnEpanetRun(m, {});
			const win = r.frames.filter((f) => f.t >= startS && f.t <= endS);
			let lo = Infinity;
			m.nodes.filter((n) => n.type === 'junction').forEach((n) => win.forEach((f) => { if (f.pressures[n.id] < lo) { lo = f.pressures[n.id]; } }));
			return { steps: win.length, lowest: lo, pump: win.map((f) => f.statuses['WP-1']), pump0: win[0].statuses['WP-1'] };
		}
		// a pipe that does not feed the well: breaking it cuts nothing off
		L.critSet('scope', 'all'); L.critSet('epsHours', '3');
		startAt(0);
		const all0 = await L.runcrit();
		const cand = all0.results.filter((r) => r.id !== 'WP-1' && r.id !== 'CV-1' && r.state !== 'error' && (!r.cutOff || !r.cutOff.length));
		check(cand.length > 0, 'a pipe that does not feed the well and cuts nothing off exists (' + (cand[0] && cand[0].id) + ')');
		const pid = cand[0].id;
		L.critSet('scope', 'selected');
		L.setSelectionList([{ kind: 'link', id: pid }]);
		// spy on the engine: the case model's status of the pump, and the first frame the case returns
		const real = EC.lpnTimeRunModel, spy = [];
		let curT = 0;
		EC.lpnTimeRunModel = function (m, o) {
			return real(m, o).then((run) => { const f = run.frames && run.frames.find((x) => x.t === curT); spy.push({ dur: m.time.times.duration, startT: m.time.times.startClock || 0, atStart: f && f.statuses['WP-1'], hasConn: m.links.some((l) => /^__cc/.test(l.id)) }); return run; });
		};
		try {
			for (const [label, T, want] of [['ON', onT, 'open'], ['OFF', offT, 'closed']]) {
				startAt(T); curT = T;
				check(EC.lpnTimeNow() === T, `the clock is at ${hh(T)}, pump ${label} in the intact run`);
				spy.length = 0;
				L.critSet('epsHours', '3');
				const set = await L.runcrit();
				const rec = set.byId[pid], ind = await independent(pid, T, 3);
				const caseRun = spy[spy.length - 1];
				check(pumpAt(T) === want && ind.pump0 === want, `pump ${label}: the intact run and the independent run both have the pump ${want} at ${hh(T)}`);
				check(caseRun.atStart === want && caseRun.startT === 0 && caseRun.hasConn, `pump ${label}: the outage case runs from 0:00 and has the pump ${caseRun.atStart} at ${hh(T)}, when the outage begins`);
				check(rec.run.steps === 4 && ind.steps === 4 && Math.abs(rec.run.lowest.pressure - ind.lowest) < 1e-3,
					`pump ${label}: pipe ${pid} out from ${hh(T)} for 3 hours: lowest ${rec.run.lowest.pressure.toFixed(4)} m, the independent timed-control run says ${ind.lowest.toFixed(4)} m`);
				check(set.window.start === T && set.window.end === T + 3 * 3600, `pump ${label}: the window is ${hh(T)} to ${hh(T + 3 * 3600)}`);
			}
		} finally { EC.lpnTimeRunModel = real; }
		startAt(0);
		L.critSet('when', 'now'); L.critSet('scope', 'all'); L.critSet('outageHours', '24');
		open('Net3.lwn');
		L.setEngine('epanet');
		EC.lpnTimeRunNow();
		await wait(3000);
	}

	head('7. DEMAND SCALING OVER THE WHOLE RUN (Net3)');
	open('Net3.lwn');
	L.setEngine('epanet');
	L.minPressureSet('20');
	// Net3 has junctions near the river below 20 psi with no demand at all, so the question is asked of
	// the hydrants, as a person would select them.
	const dsIds = ['15', '35', '101', '123', '161', '209', '255'];
	L.setSelectionList(dsIds.map((id) => ({ kind: 'node', id: id })));
	L.dsSet('scope', 'selected');
	L.dsSet('when', 'run');
	t0 = Date.now();
	await L.runFind();
	const wholeMs = Date.now() - t0;
	const ds = L.dsSearch();
	check(ds && ds.outcome === 'found' && ds.wholeRun === true, `the whole-run Find answers: demand scale ${ds && ds.multiplier} (${wholeMs} ms, ${ds && ds.solves} runs)`);
	const run3 = await L.analysisRun();
	const minP = EC.lpnFireFlowPsiToHead(20);
	// the independent reading: scale every demand, run the EPS, read every frame
	async function passes(mult) {
		const m = EC.lpnDemandScaleModel(L.assembleModel(), mult, dsIds);
		const r = await EC.lpnEpanetRun(m, {});
		if (!r.ok) { return { ok: false, why: 'run stopped' }; }
		let lo = Infinity, at = null;
		r.frames.forEach((f) => m.nodes.forEach((n) => {
			if (dsIds.includes(n.id) && f.pressures[n.id] < lo) { lo = f.pressures[n.id]; at = f.t; }
		}));
		const empty = EC.lpnEpsTankEmptyAt(r.frames, m, null);
		return { ok: lo >= minP && !empty, lo, at, empty };
	}
	const at = await passes(ds.multiplier), above = await passes(+(ds.multiplier + ds.step).toFixed(10));
	check(at.ok, `at the answer (${ds.multiplier}) an independent run holds 20 psi at every step (lowest ${(at.lo / 0.703070).toFixed(2)} psi at ${EC.lpnFormatTime(at.at)})`);
	check(!above.ok, `one step above it fails (${above.empty ? 'the tank runs dry' : (above.lo / 0.703070).toFixed(2) + ' psi at ' + EC.lpnFormatTime(above.at)})`);
	check(ds.limit && (above.empty ? ds.limit.t === above.empty.t : ds.limit.t === above.at), `the limiting reporting step is ${ds.limit && EC.lpnFormatTime(ds.limit.t)}`);

	// the single-instant answers at each reporting step, on the same frames
	let minInstant = Infinity, minAt = null;
	const instant = [];
	for (let k = 0; k < run3.frames.length; k += 1) {
		const tt = run3.frames[k].t;
		const m = L.analysisModelAt(tt, EC.lpnTimeFrameResult(run3, tt));
		const sr = await EC.lpnDemandScaleSearch(m, { solve: L.engineFor(m).solve, minPressure: minP, junctions: dsIds });
		instant.push({ t: tt, m: sr.multiplier, outcome: sr.outcome });
		if (sr.outcome === 'found' && sr.multiplier < minInstant) { minInstant = sr.multiplier; minAt = tt; }
	}
	console.log('    single-instant answers by step: ' + instant.map((x) => EC.lpnFormatTime(x.t) + '=' + x.m).join(' '));
	const instAtLimit = instant.find((x) => x.t === ds.limit.t);
	check(ds.multiplier <= instAtLimit.m + 1e-9, `the whole-run answer (${ds.multiplier}) is no larger than the single-instant answer at its limiting step ${EC.lpnFormatTime(ds.limit.t)} (${instAtLimit.m})`);
	check(ds.multiplier <= minInstant + 1e-9, `and no larger than the lowest single-instant answer (${minInstant} at ${EC.lpnFormatTime(minAt)})`);

	// Run at a scale, whole run: lowest pressure and its step per junction
	L.dsSet('multiplier', String(ds.multiplier));
	await L.runScale();
	const dr = L.dsRun();
	check(dr && dr.ok && dr.wholeRun && dr.below.length === 0 && !dr.emptied, 'Run at the answer: no junction below the limit over the run, no tank empties');
	check(dr.pressures.length > 50 && dr.pressures.every((x) => typeof x.t === 'number'), '  and every junction names the step of its lowest pressure (' + dr.pressures.length + ' junctions, ' + dr.pressures.filter((x) => typeof x.t !== 'number').map((x) => x.id).join(',') + ')');
	L.dsSet('multiplier', String(+(ds.multiplier + ds.step * 20).toFixed(10)));
	await L.runScale();
	const dr2 = L.dsRun();
	check(dr2.ok && (dr2.below.length > 0 || dr2.emptied), 'Run well above the answer: junctions fall below the limit or a tank empties');
	L.dsSet('when', 'now');
	await L.runFind();
	check(L.dsSearch().wholeRun === undefined && typeof L.dsSearch().multiplier === 'number', 'the step on screen is unchanged: no whole-run mark');

	// Timings, not assertions: every junction of Net3.
	if (process.env.EPS_TIMES) {
		L.setSelectionList([]);
		L.setAsk('scope', 'all'); L.setAsk('design', 'off');
		for (const w of ['now', 'minp', 'all']) {
			L.setAsk('when', w);
			const t1 = Date.now();
			await L.runFireFlowSweep();
			console.log(`    Net3, every junction, ${w}: ${Date.now() - t1} ms, ${L.ffRun().solves} solves, ${L.ffRun().results.length} junctions`);
		}
	}
	console.log(failures ? '\n' + failures + ' FAILED' : '\nall eps analysis checks passed');
	process.exit(failures ? 1 : 0);
}()).catch((e) => { console.error(e); process.exit(2); });
