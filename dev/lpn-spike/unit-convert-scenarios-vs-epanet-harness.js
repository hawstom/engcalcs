// CONVERTING A PROJECT'S UNITS WHILE SCENARIOS EXIST, AGAINST EPANET (audit 2026-12-19,
// dev/audits/unit-convert-scenarios-vs-epanet-2026-12-19.md). Run with:
//   node dev/lpn-spike/unit-convert-scenarios-vs-epanet-harness.js            (every source, one process each)
//   node dev/lpn-spike/unit-convert-scenarios-vs-epanet-harness.js --one=Net1 [--list]
//
// THE QUESTION. Hydraulics and quality are physically invariant to the unit system, so a project converted
// from US (gpm, ft, in, psi) to SI (L/s, m, mm, m of water) and back must give EPANET the same answer in
// every scenario, and the .inp it then exports must run in EPANET to the same answer. The page offers two
// doors, both of which call convertUnitValues(): one unit's selector (onUnitChange) and the SI / US
// buttons (onUnitPreset). This drives the BUTTONS, the dialog's Convert answer, because it changes every
// unit at once; a unit-at-a-time pass is run on Net1 too.
//
// For each source (Net1, Net2, Net3, the usovr fixture with valves, emitters and a curve pump, and the
// shipped SI scenario example) it
//   1. opens the file the way a visitor does and gives it scenarios overriding every overridable property
//      it can (a pipe's diameter, roughness, minor loss and length; a junction's elevation, base demand,
//      emitter, extra demand category, initial quality; a tank's level, limits, diameter, base, minimum
//      volume; a reservoir's head; a pump's speed; a valve's setting; a pipe's status), through setProp(),
//      one scenario per element kind and one holding all of them;
//   2. records for Base and every scenario the assembled model, the EPANET run (the page's bridge) and the
//      EPANET run of the .inp the page exports;
//   3. clicks Convert on the SI button, then on the US button, and records the same again;
//   4. compares: the model (which property differs), the EPANET frames (heads, pressures, flows, tank
//      levels, quality), the exported .inp's EPANET frames, and the stored numbers after the round trip.
// A real difference is a FAIL line; a known and listed one is a NOTE (KNOWN below), so the audit's table and
// this output cannot disagree.
'use strict';
const fs = require('fs');
const path = require('path');
const cp = require('child_process');
const { ROOT, byId, unitSelects, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');
const T = require('./native-eps-energy-truth.js');
require(ROOT + 'js/lpn-inp.js');
require(ROOT + 'js/lpn-patterns.js');
require(ROOT + 'js/lpn-epanet.js');
require(ROOT + 'js/lpn-time.js');
require(ROOT + 'js/lpn-rules.js');
global.alert = global.window.alert = function () { };
require(ROOT + 'js/lpn-net.js');
global.FileReader = function () {
	this.readAsArrayBuffer = function (file) {
		const bytes = new TextEncoder().encode(file._text);
		this.result = bytes.buffer.slice(bytes.byteOffset, bytes.byteOffset + bytes.byteLength);
		if (this.onload) { this.onload({ target: { result: this.result } }); }
	};
};
const L = loadLoopedNetwork(EXAMPLE_EXPORTS +
	"\t\tcurrentModel: function () { return assembleModel(); },\n" +
	"\t\timportInp: importInpFromFile, getDoc: function () { return doc; }, getScenarios: function () { return scenarios; },\n" +
	"\t\tcreateScenario: createScenario, setProp: setProp, effective: effective, activeScenario: activeScenario,\n" +
	"\t\tswitchScenario: switchScenario, baseScenarioId: function () { return baseScenario().id; },\n" +
	"\t\tsetScenarioSetting: setScenarioSetting, scnSetting: scnSetting,\n" +
	"\t\tremember: rememberUnitSelections,\n" +
	"\t\tonUnitPreset: onUnitPreset, onUnitChange: onUnitChange, unitKey: unitKey, serializeProject: serializeProject,\n" +
	"\t\tsettings: function () { return settings; }, unitServes: unitServes,\n" +
	"\t\texportInp: function () { return EngCalcs.lpnExportInp(inpExportDocument(), inpExportOptions()); },\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas'); world = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world); linksLayer = el('g', {}, world);\n" +
	"\t\t\tnodesLayer = el('g', {}, world); labelsLayer = el('g', {}, world); rubberBandEl = el('line', {}, world); },\n");
L.buildLayers();
const EC = global.EngCalcs;

// Tolerance, stated. A solved head, level or pressure: 2 mm (EPANET's own head tolerance is 0.15 mm, and a
// US-to-SI conversion that goes through a pressure unit (psi to m of water) carries that unit's constant).
// Flow: 2e-6 m3/s or 1e-5 of the largest. Quality: 1e-3 relative with a floor of 1e-3 of its range.
const TOL = { head: 2e-3, flowAbs: 2e-6, flowRel: 1e-5 };
// Stored-number round trip, with Decimals left blank: convertUnitValues() holds 12 significant figures.
// A head of -330 m (Net2 with a scenario that drains its one tank: an unphysical state, the engine reports it with a warning) is only good to its own
// convergence, 1e-5 of its size; a physical state is held to 2 mm.
const HEAD_REL = 2e-5;
// EPANET's quality transport can be chaotic: Net2's tank cycles move a parcel boundary when an input moves by 1e-12, and a quality then differs by 3e-3. So a quality
// is judged against the NOISE FLOOR the run itself has, measured per source by moving every elevation and length by 1e-12 and running again (3 times what that moved).
let QNOISE = 0;
const RT_REL = 1e-9;
// A Settings number is held to six significant figures when converted (convSetting()), so it can be 5e-6 off, twice over a round trip.
const SET_REL = +(process.env.UC_SET_REL || 1e-5);
let fails = 0, notes = 0;
const rows = [];
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}
function note(name, extra) { notes++; console.log('  NOTE ' + name + (extra === undefined ? '' : '   ' + extra)); }

// ---- driving the dialog -------------------------------------------------------------------------------------
function press(label) {
	const b = byId.lpn_dialog_buttons.children.find((x) => x.textContent === label);
	if (!b) { throw new Error('no button "' + label + '", have ' + JSON.stringify(byId.lpn_dialog_buttons.children.map((x) => x.textContent))); }
	(b._listeners.click || []).forEach((f) => f());
}
function preset(system, answer, decimals) {
	byId.lpn_dialog_body.children.length = 0;
	byId.lpn_dialog_buttons.children.length = 0;
	L.onUnitPreset(system);
	if (!byId.lpn_dialog_buttons.children.length) { return false; }   // nothing asked
	if (decimals !== undefined) {
		(function walk(el) { (el.children || []).forEach((c) => { if (c._tag === 'input' && c.getAttribute('data-decimals-for')) { c.value = String(decimals); } walk(c); }); })(byId.lpn_dialog_body);
	}
	press(answer || (global.EngCalcs.pageConfig.lpn_convas_ok || 'Convert'));
	return true;
}

// One unit at a time, the way a visitor changes the selectors one by one; each asks its own question and Convert is answered.
function convertEach(system) {
	let asked = 0;
	Object.keys(unitSelects).forEach((name) => {
		const sel = unitSelects[name], to = (EC.unitSets[system] || {})[sel.dataset.family], i = sel.options.findIndex((o) => o.value === to);
		L.remember();
		if (!to || i < 0 || sel.options[sel.selectedIndex].value === to) { return; }
		byId.lpn_dialog_body.children.length = 0; byId.lpn_dialog_buttons.children.length = 0;
		sel.selectedIndex = i;
		L.onUnitChange(sel, name);
		if (byId.lpn_dialog_buttons.children.length) { asked++; press(global.EngCalcs.pageConfig.lpn_convas_ok || 'Convert'); }
	});
	return asked;
}

// ---- the scenarios ------------------------------------------------------------------------------------------
// Every write is a typed number in the units the project is in, through setProp(), as the Properties box does it.
const r3 = (v) => Math.round(v * 1000) / 1000;
function elements() {
	const d = L.getDoc();
	const nodes = d.nodes, links = d.links;
	return {
		junctions: nodes.filter((n) => n.type === 'junction'), tanks: nodes.filter((n) => n.type === 'tank'),
		reservoirs: nodes.filter((n) => n.type === 'reservoir'),
		pipes: links.filter((l) => l.type === 'pipe'), pumps: links.filter((l) => l.type === 'pump'), valves: links.filter((l) => l.type === 'valve')
	};
}
// Writers per kind; each returns the list of 'id.prop' it wrote. A property the element cannot take is skipped, never faked.
const WRITERS = {
	pipes(E, set) {
		const out = [], ps = E.pipes.filter((p) => !p.virtual).slice(0, 4);
		ps.forEach((p, i) => {
			set(p, 'diameter', r3(L.effective(p, 'diameter') * (i % 2 ? 0.9 : 1.1)), out);
			set(p, 'roughness', r3(L.effective(p, 'roughness') * (i % 2 ? 1.05 : 0.9)), out);
			set(p, 'k', 1.5 + i, out);
			set(p, 'length', r3(L.effective(p, 'length') * 1.07), out);
		});
		// a pipe of the library: the scenario points the fourth pipe at another type (the override is on WHICH type)
		if (ps[3] && L.getDoc().pipeTypes && L.getDoc().pipeTypes.length > 1) { set(ps[3], 'typeId', 'PT2', out); }
		const closed = E.pipes.filter((p) => String(L.effective(p, 'status')).toLowerCase() === 'closed')[0];
		if (closed) { set(closed, 'status', 'open', out); }
		return out;
	},
	nodes(E, set) {
		const out = [];
		E.junctions.slice(0, 5).forEach((j, i) => {
			set(j, 'elev', r3(L.effective(j, 'elev') + 6 + i), out);
			set(j, 'demand', r3((L.effective(j, 'demand') || 40) * 1.3), out);
			set(j, 'initQuality', 0.3 + i / 10, out);
		});
		const j0 = E.junctions[1] || E.junctions[0];
		if (j0) {
			set(j0, 'emitter', 0.0015, out);
			// a further demand category, the scenario's own list (R-369), 25 in the demand unit
			set(j0, 'demands', [{ base: r3((L.effective(j0, 'demand') || 40) + 25), pattern: '', desc: '' }], out);
			set(j0, 'fireFlow', 500, out);
		}
		E.reservoirs.forEach((r) => set(r, 'head', r3(L.effective(r, 'head') + 12), out));
		return out;
	},
	tank(E, set) {
		const out = [];
		E.tanks.forEach((t) => {
			const mn = L.effective(t, 'minLevel') || 0, mx = L.effective(t, 'maxLevel') || 0, lv = L.effective(t, 'level');
			set(t, 'minLevel', r3(mn + (mx - mn) * 0.05), out);
			set(t, 'maxLevel', r3(mx - (mx - mn) * 0.05), out);
			set(t, 'level', r3(mn + (mx - mn) * 0.6), out);
			set(t, 'tankDiameter', r3(L.effective(t, 'tankDiameter') * 0.9), out);
			set(t, 'bottomElev', r3(L.effective(t, 'bottomElev') + 7), out);
			set(t, 'elev', r3(L.effective(t, 'elev') + 7), out);
			set(t, 'minVolume', 1500, out);
			void lv;
		});
		return out;
	},
	pump(E, set) {
		const out = [];
		E.pumps.forEach((p) => { set(p, 'speed', 1.06, out); });
		return out;
	},
	valves(E, set) {
		const out = [];
		E.valves.forEach((v, i) => {
			const t = String(v.valveType || 'TCV').toUpperCase(), s = L.effective(v, 'setting');
			if (typeof s === 'number' && t !== 'GPV') { set(v, 'setting', r3(s * (i % 2 ? 0.85 : 1.15)), out); }
		});
		return out;
	}
};
function makeScenarios(report) {
	const E = elements(), made = [];
	function one(name, kinds) {
		L.switchScenario(L.baseScenarioId());
		const sc = L.createScenario(name), wrote = [];
		const set = (el, prop, val, out) => { L.setProp(el, prop, val); out.push((el.id) + '.' + prop); };
		kinds.forEach((k) => { WRITERS[k](E, set).forEach((x) => wrote.push(x)); });
		made.push({ id: sc.id, name, wrote });
		report.push({ scenario: name, count: wrote.length, list: wrote.join(' ') });
	}
	// a scenario's own SETTINGS (the unit-bearing numbers a scenario may state: Calculation and Constituent)
	function settingsScenario() {
		L.switchScenario(L.baseScenarioId());
		const sc = L.createScenario('S settings'), wrote = [];
		[[['settings', 'hydraulics', 'minPressure'], 12], [['settings', 'hydraulics', 'reqPressure'], 45], [['settings', 'hydraulics', 'headError'], 0.5],
			[['settings', 'hydraulics', 'flowChange'], 0.05], [['settings', 'reactions', 'globalWall'], -0.7], [['settings', 'velocityLimit'], 8]].forEach((x) => {
			if (L.setScenarioSetting(sc, x[0], x[1])) { wrote.push(x[0].slice(1).join('.')); }
		});
		made.push({ id: sc.id, name: 'S settings', wrote });
		report.push({ scenario: 'S settings', count: wrote.length, list: wrote.join(' ') });
	}
	one('S pipes', ['pipes']); one('S nodes', ['nodes']); one('S tank', ['tank']); one('S pump', ['pump']); one('S valves', ['valves']);
	one('S all', ['pipes', 'nodes', 'tank', 'pump', 'valves']);
	settingsScenario();
	L.switchScenario(L.baseScenarioId());
	return made;
}

// ---- the typed numbers, scenario by scenario, and what each must become --------------------------------------
// The model compares what the SOLVER is given; a number the solver never reads (a required fire flow) is invisible
// there, so the typed values are read back through effective() and must have moved by the unit's own factor.
const UNIT_OF = {
	diameter: () => 'lpn_u_diameter', length: () => 'lpn_u_length', tankDiameter: () => 'lpn_u_length',
	elev: () => 'lpn_u_elevhead', bottomElev: () => 'lpn_u_elevhead', minLevel: () => 'lpn_u_elevhead', maxLevel: () => 'lpn_u_elevhead',
	level: () => 'lpn_u_elevhead', head: () => 'lpn_u_elevhead', demand: () => 'lpn_u_flow', fireFlow: () => 'lpn_u_flow',
	minVolume: () => 'lpn_u_volume',
	setting: (el) => { const t = String(el.valveType || '').toUpperCase(); return t === 'FCV' ? 'lpn_u_flow' : (t === 'PRV' || t === 'PSV' || t === 'PBV') ? 'lpn_u_pressure' : null; }
};
function typedValues() {
	const out = {}, d = L.getDoc(), unitsNow = {};
	['lpn_u_length', 'lpn_u_diameter', 'lpn_u_elevhead', 'lpn_u_pressure', 'lpn_u_flow', 'lpn_u_volume'].forEach((n) => { unitsNow[n] = L.unitKey(n); });
	L.getScenarios().forEach((sc) => {
		L.switchScenario(sc.id);
		d.nodes.concat(d.links).forEach((el) => {
			Object.keys(UNIT_OF).forEach((prop) => {
				const un = UNIT_OF[prop](el); if (!un) { return; }
				const v = L.effective(el, prop);
				if (typeof v === 'number' && v !== 0) { out[sc.name + '|' + el.id + '.' + prop] = { v, un }; }
			});
		});
	});
	// the starting values a new asset is drawn with (Settings, New assets) go with the network's (Tom, 2026-10-16)
	const dfl = L.settings().defaults || {}, DU = { nodeElev: 'lpn_u_elevhead', tankLevel: 'lpn_u_elevhead', tankMinLevel: 'lpn_u_elevhead', tankMaxLevel: 'lpn_u_elevhead', demand: 'lpn_u_flow', diameter: 'lpn_u_diameter', tankDiameter: 'lpn_u_length' };
	Object.keys(DU).forEach((key) => { if (typeof dfl[key] === 'number' && dfl[key] !== 0) { out['settings|defaults.' + key] = { v: dfl[key], un: DU[key], loose: true }; } });
	L.switchScenario(L.baseScenarioId());
	return { vals: out, units: unitsNow };
}
function factorCheck(t0, t1, label) {
	const bad = [];
	Object.keys(t0.vals).forEach((k) => {
		const a = t0.vals[k], b = t1.vals[k], f = EC.unitFactors[t1.units[a.un]] / EC.unitFactors[t0.units[a.un]];
		if (!b) { bad.push(k + ' lost'); return; }
		if (Math.abs(b.v - a.v * f) > 1e-9 + (a.loose ? 1e-5 : 1e-6) * Math.abs(a.v * f)) { bad.push(k + ' ' + a.v + ' -> ' + b.v + ' (expected ' + a.v * f + ')'); }
	});
	return bad;
}

// ---- reading an answer -------------------------------------------------------------------------------------
let MOD = null;
const N_HEAD = 10, N_PRESS = 11, N_QUAL = 12, L_FLOW = 8;
// The engine alone on an .inp text, quantities in SI (the file's own scale from the parser).
async function rawRun(text) {
	const sc = EC.lpnInpParse(text).scale || { len: 1, head: 1, press: 1, flow: 0.001 };
	const ws = new MOD.Workspace();
	await ws.loadModule();
	// the vendored engine (2.3.x) converts an SI file's POWER kW to hp twice; EPANET 2.2 once. See native-eps-energy-truth.js engineSiPower().
	ws.writeFile('a.inp', T.engineSiPower(text));
	const p = new MOD.Project(ws);
	try { p.open('a.inp', 'a.rpt', 'a.out'); } catch (e) {
		let rpt = ''; try { rpt = ws.readFile('a.rpt').split('\n').filter((x) => /Error|ERROR|line|Line/.test(x)).slice(0, 4).join(' / '); } catch (x) { }
		if (process.env.UC_DUMP) { fs.writeFileSync(process.env.UC_DUMP, text); }
		throw new Error(e.message + (rpt ? ' [' + rpt + ']' : ''));
	}
	const ids = [], lids = [];
	const nn = p.getCount(0), ln = p.getCount(2);
	for (let i = 1; i <= nn; i++) { ids.push(p.getNodeId(i)); }
	for (let i = 1; i <= ln; i++) { lids.push(p.getLinkId(i)); }
	const frames = [];
	p.openH(); p.initH(1);
	for (;;) {
		const t = p.runH();
		const f = { t, heads: {}, pressures: {}, flows: {} };
		ids.forEach((id, i) => { f.heads[id] = p.getNodeValue(i + 1, N_HEAD) * sc.head; f.pressures[id] = p.getNodeValue(i + 1, N_PRESS) * sc.press; });
		lids.forEach((id, i) => { f.flows[id] = p.getLinkValue(i + 1, L_FLOW) * sc.flow; });
		frames.push(f);
		if (p.nextH() <= 0) { break; }
	}
	p.closeH();
	p.close();
	return frames;
}
// One scenario's three records: the model, the bridge run, the exported file's run.
async function record(id) {
	L.switchScenario(id);
	const model = JSON.parse(JSON.stringify(L.currentModel()));
	const bm = JSON.parse(JSON.stringify(model));
	bm.hydraulics = Object.assign({}, bm.hydraulics || {}, { accuracy: 1e-5 });
	const br = await EC.lpnEpanetRun(bm, {});
	const ex = L.exportInp();
	let raw = null, rawErr = null;
	if (ex && ex.ok !== false && ex.inp) { try { raw = await rawRun(ex.inp); } catch (e) { rawErr = e.message; } }
	return { model, frames: br.ok ? br.frames : null, bridgeIssues: br.ok ? null : JSON.stringify(br.issues || br).slice(0, 200), raw, rawErr, inp: ex && ex.inp };
}

// ---- comparing ---------------------------------------------------------------------------------------------
function numDiff(a, b, p, out, rel) {
	// a number carried as TEXT (Diffusivity is) is compared as the number it states; the file's own spelling of one it no longer states (`tok`) is not a value
	if (typeof a === 'string' && typeof b === 'string' && /^[-+0-9.eE]+$/.test(a) && /^[-+0-9.eE]+$/.test(b) && isFinite(parseFloat(a)) && isFinite(parseFloat(b))) { a = parseFloat(a); b = parseFloat(b); }
	if (/\.tok(\.|$)/.test(p)) { return; }
	if (typeof a === 'number' && typeof b === 'number') {
		if (!isFinite(a) || !isFinite(b)) { if (a !== b) { out.push(p + ' ' + a + ' vs ' + b); } return; }
		if (Math.abs(a - b) > 1e-9 + rel * Math.max(Math.abs(a), Math.abs(b))) { out.push(p + ' ' + a + ' vs ' + b); }
		return;
	}
	if (a && b && typeof a === 'object' && typeof b === 'object') {
		const keys = {}; Object.keys(a).forEach((k) => { keys[k] = 1; }); Object.keys(b).forEach((k) => { keys[k] = 1; });
		Object.keys(keys).forEach((k) => numDiff(a[k], b[k], p + '.' + k, out, rel));
		return;
	}
	if (a !== b && JSON.stringify(a) !== JSON.stringify(b)) { out.push(p + ' ' + JSON.stringify(a) + ' vs ' + JSON.stringify(b)); }
}
// The model, element by element, so the line names the property that came through in the wrong units.
function modelDiff(m0, m1) {
	const out = [];
	['nodes', 'links'].forEach((g) => {
		const by1 = {}; (m1[g] || []).forEach((e) => { by1[e.id] = e; });
		(m0[g] || []).forEach((e) => { numDiff(e, by1[e.id], g + ' ' + e.id, out, SET_REL); });
	});
	// reportUnits names the unit the report is read in: it is supposed to change
	// a rule's TEXT (its lines and each clause's raw and value token) states the number in the unit it was written in, so it is supposed to change; its numeric value is compared
	const rest = (m) => {
		const c = Object.assign({}, m); delete c.nodes; delete c.links; delete c.reportUnits;
		if (Array.isArray(c.rules)) { c.rules = c.rules.map((r) => Object.assign({}, r, { lines: undefined, clauses: (r.clauses || []).map((q) => Object.assign({}, q, { raw: undefined, valueText: undefined })) })); }
		return c;
	};
	numDiff(rest(m0), rest(m1), 'model', out, SET_REL);
	return out;
}
function framesDiff(a, b, label) {
	// a, b arrays of frames, SI. Worst per quantity.
	const w = {}; let qMax = 0;
	const keyOf = { heads: 'head', pressures: 'head', levels: 'head', flows: 'flow', qualities: 'qual', demands: 'flow' };
	if (!a || !b) { return { missing: true }; }
	// the whole hours only: a tank filling or a control firing makes the engine stop at its own instant, and a 1e-5 difference moves that instant by a second
	a = a.filter((f) => f.t % 3600 === 0); b = b.filter((f) => f.t % 3600 === 0);
	if (a.length !== b.length) { return { frames: a.length + ' vs ' + b.length, w }; }
	a.forEach((f) => { Object.keys(f.flows || {}).forEach((id) => { qMax = Math.max(qMax, Math.abs(f.flows[id])); }); });
	const tolQ = Math.max(TOL.flowAbs, TOL.flowRel * qMax);
	a.forEach((f, i) => {
		const g = b[i];
		if (f.t !== g.t) { w.time = (w.time || 0) + 1; return; }
		Object.keys(keyOf).forEach((k) => {
			if (!f[k] || typeof f[k] !== 'object' || !g[k]) { return; }
			Object.keys(f[k]).forEach((id) => {
				if (typeof f[k][id] !== 'number' || typeof g[k][id] !== 'number') { return; }
				const d = Math.abs(f[k][id] - g[k][id]), tol = keyOf[k] === 'flow' ? tolQ : (keyOf[k] === 'qual' ? Math.max(1e-3 * Math.max(1, Math.abs(f[k][id])), 3 * QNOISE) : TOL.head + HEAD_REL * Math.max(Math.abs(f[k][id]), Math.abs(g[k][id])));
				if (d > tol && (!w[k] || d > w[k].d)) { w[k] = { d, id, t: f.t / 3600, a: f[k][id], b: g[k][id] }; }
			});
		});
	});
	void label;
	return { w };
}
const fmtW = (w) => Object.keys(w).map((k) => k + ' ' + (w[k].d !== undefined ? w[k].d.toExponential(2) + ' ' + w[k].id + '@' + w[k].t + 'h (' + w[k].a + ' vs ' + w[k].b + ')' : w[k])).join('; ');

// KNOWN: differences already understood, keyed by a regular expression over "<kind> <text>"; each is a NOTE not a FAIL.
// Filled in as the audit finds them; every entry names its row in the audit's table.
const KNOWN = [];
function judge(kind, label, lines) {
	if (!lines.length) { ok(label + ': ' + kind + ' identical', true); return; }
	const known = lines.filter((l) => KNOWN.some((k) => k.re.test(kind + ' ' + l)));
	const bad = lines.filter((l) => known.indexOf(l) < 0);
	if (known.length) { note(label + ': ' + kind + ' ' + known.length + ' known difference(s) (' + KNOWN.filter((k) => known.some((l) => k.re.test(kind + ' ' + l))).map((k) => k.row).join(',') + ')'); }
	if (bad.length) { ok(label + ': ' + kind, false, bad.length + ' difference(s): ' + bad.slice(0, 6).join(' | ') + (bad.length > 6 ? ' ...' : '')); rows.push({ label, kind, lines: bad }); }
}
// the distinct properties that came through in the wrong units, ids and indexes stripped, for the audit's table
const typedSeen = {};
function typedBad(bad) { bad.forEach((x) => { const m = /\.([A-Za-z]+) /.exec(x); typedSeen[m ? m[1] : x] = (typedSeen[m ? m[1] : x] || 0) + 1; }); }
function summary() {
	Object.keys(typedSeen).sort().forEach((k) => console.log('  DIFFERS typed ' + k + '   (' + typedSeen[k] + ')'));
	const seen = {};
	rows.forEach((r) => { if (r.kind !== 'model') { return; } r.lines.forEach((l) => { const k = l.replace(/ [-+0-9.e]+ vs .*$/, '').replace(/^(nodes|links) [^.]+\./, '$1 *.').replace(/\.[0-9]+(?=\.|$)/g, '.#').replace(/ (?:vs).*$/, ''); seen[k] = (seen[k] || 0) + 1; }); });
	Object.keys(seen).sort().forEach((k) => console.log('  DIFFERS ' + k + '   (' + seen[k] + ')'));
}

// ---- one source ---------------------------------------------------------------------------------------------
const SOURCES = {
	Net1: { file: 'dev/water-network-examples/Net1.inp', inp: true },
	Net2: { file: 'dev/water-network-examples/Net2.inp', inp: true },
	Net3: { file: 'dev/water-network-examples/Net3.inp', inp: true },
	mixed: { file: 'dev/lpn-spike/fixtures/unit-convert/mixed.inp', inp: true },
	'mixed-dw': { file: 'dev/lpn-spike/fixtures/unit-convert/mixed-dw.inp', inp: true },
	'pbvgpv-us': { file: 'dev/lpn-spike/fixtures/eps-audit/pbvgpv-us.inp', inp: true },
	usovr: { file: 'dev/lpn-spike/fixtures/eps-audit/usovr.inp', inp: true },
	'Community-well-tank': { file: 'examples/Community-well-tank.lwn', inp: false },
	'Fire-flow-extension-SI': { file: 'examples/Fire-flow-extension-SI.lwn', inp: false, si: true },
	Valves: { file: 'examples/Valves.lwn', inp: false },
	'Net3-Novato-CA-World': { file: 'examples/Net3-Novato-CA-World.lwn', inp: false },
	'Net1-Scenarios-SI': { file: 'examples/Net1-Scenarios-SI.lwn', inp: false, si: true },
	'Net1-Scenarios': { file: 'examples/Net1-Scenarios.lwn', inp: false }
};

async function runSource(name) {
	const src = SOURCES[name], text = fs.readFileSync(ROOT + src.file, 'utf8');
	console.log('\n=== ' + name + ' (' + src.file + ') ===');
	setUnitSet(src.si ? 'si' : 'us');
	// the stub keeps a select's family in dataset; onUnitPreset() reads the attribute the real select carries
	Object.keys(unitSelects).forEach((n) => { unitSelects[n]['data-family'] = unitSelects[n].dataset.family; });
	if (src.inp) { L.importInp({ name: path.basename(src.file), _text: text }); }
	else { const saved = L.acceptImportedText(text); L.applySaved(saved); L.buildDom(); L.applyMethodUI(); }
	EC.lpnTimeArrived && EC.lpnTimeArrived();
	const startUnits = { flow: L.unitKey('lpn_u_flow'), length: L.unitKey('lpn_u_length') };
	console.log('  starts in ' + JSON.stringify(startUnits));
	const report = [];
	// the pipe library: Base states a type on one pipe; a scenario will point another pipe at a second type
	{
		const d = L.getDoc(), pp = d.links.filter((l) => l.type === 'pipe' && !l.virtual);
		const dw = L.settings().hydraulics && /D-W|DW/i.test(String(L.settings().hydraulics.headloss || ''));
		d.pipeTypes = [{ id: 'PT1', note: 'unit audit 1', props: { diameter: 8, roughness: 105, wallCoeff: -0.4 } }, { id: 'PT2', note: 'unit audit 2', props: { diameter: 6, roughness: 95, wallCoeff: -0.2 } }];
		void dw;
		if (pp[5]) { L.setProp(pp[5], 'typeId', 'PT1'); }
	}
	// the scenarios the file already has, plus ours
	const preExisting = L.getScenarios().map((s) => s.id);
	makeScenarios(report);
	report.forEach((r) => console.log('  ' + r.scenario + ': ' + r.count + ' overrides: ' + r.list.slice(0, 160)));
	const ids = L.getScenarios().map((s) => ({ id: s.id, name: s.name }));
	const toSystem = src.si ? 'us' : 'si', backSystem = src.si ? 'si' : 'us';
	// a Darcy-Weisbach roughness comes back in the preset's own unit (ft), not the file's (millifeet): the model comparison holds its physical value
	const strip = (k, v) => ((k === '_roughness' || k === 'roughness') && typeof v === 'number' ? undefined : v);
	const snap0 = JSON.parse(JSON.stringify([L.getDoc(), L.getScenarios(), L.settings()], strip)), typed0 = typedValues();
	const rec0 = {};
	for (const s of ids) { rec0[s.id] = await record(s.id); }
	{
		const m = JSON.parse(JSON.stringify(rec0[ids[0].id].model));
		m.nodes.forEach((n) => { if (typeof n.elev === 'number') { n.elev *= 1 + 1e-12; } });
		m.links.forEach((l) => { if (typeof l.length === 'number') { l.length *= 1 + 1e-12; } });
		const r = await EC.lpnEpanetRun(m, {});
		QNOISE = 0;
		(rec0[ids[0].id].frames || []).forEach((f, i) => { Object.keys(f.qualities || {}).forEach((id) => { if (r.frames && r.frames[i] && r.frames[i].qualities) { QNOISE = Math.max(QNOISE, Math.abs(f.qualities[id] - r.frames[i].qualities[id])); } }); });
		console.log('  quality noise floor (inputs moved by 1e-12): ' + QNOISE.toExponential(1));
	}
	L.switchScenario(L.baseScenarioId());
	{
		// what the comparison has to bite on: the frames, the tank level span and the quality span of the busiest scenario
		const fr = rec0[ids[ids.length - 2].id].frames || [], lv = [], q = [];
		fr.forEach((f) => { Object.keys(f.levels || {}).forEach((i) => lv.push(f.levels[i])); Object.keys(f.qualities || {}).forEach((i) => q.push(f.qualities[i])); });
		console.log('  covers ' + fr.length + ' frames' + (lv.length ? ', tank level ' + Math.min.apply(null, lv).toFixed(2) + ' to ' + Math.max.apply(null, lv).toFixed(2) + ' m' : '') + (q.length ? ', quality ' + Math.min.apply(null, q).toFixed(3) + ' to ' + Math.max.apply(null, q).toFixed(3) : ', no quality'));
	}
	ok(name + ': every scenario solves in EPANET before the conversion', ids.every((s) => rec0[s.id].frames), ids.filter((s) => !rec0[s.id].frames).map((s) => s.name + ' ' + rec0[s.id].bridgeIssues).join(' | '));
	ok(name + ': every scenario\'s exported .inp runs in EPANET before the conversion', ids.every((s) => rec0[s.id].raw), ids.filter((s) => !rec0[s.id].raw).map((s) => s.name + ' ' + rec0[s.id].rawErr).join(' | '));
	void preExisting;

	// ---- there: the SI (or US) button, Convert ----
	const asked = preset(toSystem);
	ok(name + ': the ' + toSystem.toUpperCase() + ' button asks the question', asked);
	console.log('  units now ' + L.unitKey('lpn_u_flow') + ', ' + L.unitKey('lpn_u_length') + ', ' + L.unitKey('lpn_u_diameter') + ', ' + L.unitKey('lpn_u_elevhead') + ', ' + L.unitKey('lpn_u_pressure'));
	// every control's SENTENCE (what the .inp says and the Library shows) must state the number its fields hold
	{
		const bad = [], d = L.getDoc();
		[{ controls: d.controls }].concat(d.controlSets || []).forEach((set) => (set.controls || []).forEach((c) => {
			if (!c || c.comment || !c.raw || !c.condition) { return; }
			const parsed = EC.lpnParseControl(String(c.raw).trim().split(/\s+/));
			if (!parsed.ok) { bad.push(c.raw + ' does not parse'); return; }
			const a = parsed.control, cv = a.condition && a.condition.value, av = a.action && a.action.setting;
			if (c.condition.kind === 'node' && Math.abs(cv - c.condition.value) > 1e-9) { bad.push(c.raw + ' says ' + cv + ', fields hold ' + c.condition.value); }
			if (c.action && typeof c.action.setting === 'number' && Math.abs(av - c.action.setting) > 1e-9) { bad.push(c.raw + ' setting ' + av + ' vs ' + c.action.setting); }
		}));
		ok(name + ': after Convert every control sentence states the numbers its fields hold', !bad.length, bad.join(' | '));
	}
	const typed1 = typedValues();
	{ const bad = factorCheck(typed0, typed1); judge('typed values moved by their unit factor', name + ' ' + startUnits.flow + '->' + L.unitKey('lpn_u_flow'), bad.map((x) => 'typed ' + x.replace(/^([^|]*)\|[^.]+\./, '$1 *.'))); typedBad(bad); }
	const rec1 = {};
	for (const s of ids) { rec1[s.id] = await record(s.id); }
	for (const s of ids) {
		const lab = name + ' [' + s.name + '] ' + startUnits.flow + '->' + L.unitKey('lpn_u_flow');
		judge('model', lab, modelDiff(rec0[s.id].model, rec1[s.id].model));
		const fd = framesDiff(rec0[s.id].frames, rec1[s.id].frames);
		judge('EPANET frames', lab, fd.missing ? ['no frames'] : (fd.frames ? ['frame count ' + fd.frames] : (Object.keys(fd.w).length ? [fmtW(fd.w)] : [])));
		const xd = framesDiff(rec0[s.id].raw, rec1[s.id].raw);
		judge('exported .inp run', lab, xd.missing ? ['no run'] : (xd.frames ? ['frame count ' + xd.frames] : (Object.keys(xd.w).length ? [fmtW(xd.w)] : [])));
	}

	// ---- and back: the other button ----
	preset(backSystem);
	{ const bad = factorCheck(typed1, typedValues()); judge('typed values moved by their unit factor', name + ' round trip back', bad); }
	const rec2 = {};
	for (const s of ids) { rec2[s.id] = await record(s.id); }
	for (const s of ids) {
		const lab = name + ' [' + s.name + '] round trip';
		judge('model', lab, modelDiff(rec0[s.id].model, rec2[s.id].model));
		const fd = framesDiff(rec0[s.id].frames, rec2[s.id].frames);
		judge('EPANET frames', lab, fd.missing ? ['no frames'] : (fd.frames ? ['frame count ' + fd.frames] : (Object.keys(fd.w).length ? [fmtW(fd.w)] : [])));
		const xd = framesDiff(rec0[s.id].raw, rec2[s.id].raw);
		judge('exported .inp run', lab, xd.missing ? ['no run'] : (xd.frames ? ['frame count ' + xd.frames] : (Object.keys(xd.w).length ? [fmtW(xd.w)] : [])));
	}
	// ---- the same journey one unit at a time, and Decimals ----
	{
		const typedA = typedValues();
		const asked1 = convertEach(toSystem);
		ok(name + ': one unit at a time, the selectors ask', asked1 > 0, String(asked1));
		const recA = {}; for (const s of ids) { recA[s.id] = await record(s.id); }
		const badA = factorCheck(typedA, typedValues());
		judge('typed values moved by their unit factor', name + ' one unit at a time ' + toSystem, badA);
		for (const s of ids) {
			const lab = name + ' [' + s.name + '] one unit at a time ' + toSystem;
			judge('model', lab, modelDiff(rec0[s.id].model, recA[s.id].model));
			const fd = framesDiff(rec0[s.id].frames, recA[s.id].frames);
			judge('EPANET frames', lab, fd.missing ? ['no frames'] : (fd.frames ? ['frame count ' + fd.frames] : (Object.keys(fd.w).length ? [fmtW(fd.w)] : [])));
		}
		convertEach(backSystem);
		const recB = {}; for (const s of ids) { recB[s.id] = await record(s.id); }
		for (const s of ids) { judge('model', name + ' [' + s.name + '] one unit at a time back', modelDiff(rec0[s.id].model, recB[s.id].model)); }
	}
	const snap2 = JSON.parse(JSON.stringify([L.getDoc(), L.getScenarios(), L.settings()], strip));
	const stored = [];
	numDiff(snap0[0].nodes, snap2[0].nodes, 'doc.nodes', stored, RT_REL);
	numDiff(snap0[0].links, snap2[0].links, 'doc.links', stored, RT_REL);
	numDiff(snap0[1], snap2[1], 'scenarios', stored, SET_REL);
	numDiff(snap0[2], snap2[2], 'settings', stored, SET_REL);
	judge('stored numbers after the round trip', name, stored);
	// Decimals: every converted input is rounded to the places the question was answered with, and to no other
	{
		const t0 = typedValues();
		preset(toSystem, undefined, 2);
		const t1 = typedValues(), bad = [];
		Object.keys(t0.vals).forEach((k) => {
			const a = t0.vals[k], b = t1.vals[k];
			if (!b || a.loose) { return; }
			const exact = a.v * EC.unitFactors[t1.units[a.un]] / EC.unitFactors[t0.units[a.un]];
			if (Math.abs(b.v - exact) > 0.005 + 1e-9) { bad.push(k + ' ' + b.v + ' vs ' + exact); }
		});
		judge('Decimals 2 rounds to two places and no further', name, bad);
	}
	return fails;
}

(async function () {
	await warmEpanet();
	MOD = await EC.lpnEpanetLoad('file://' + path.join(ROOT, 'js', 'vendor', 'epanet-js.js'));
	const argv = process.argv.slice(2), one = (argv.find((a) => /^--one=/.test(a)) || '').slice(6);
	if (!one) {
		// The suite's own list: a US file of each kind and the shipped SI example back to US. `--all` adds the gallery files and the audit fixtures.
		const DEFAULT = ['Net1', 'Net2', 'Net3', 'mixed', 'mixed-dw', 'usovr', 'Net1-Scenarios-SI'];
		const names = argv.indexOf('--all') >= 0 ? Object.keys(SOURCES) : DEFAULT, outs = {};
		let bad = 0, next = 0;
		// two sources at a time; the output is printed in list order so a run reads the same whenever it finishes
		async function lane() {
			while (next < names.length) {
				const n = names[next++];
				await new Promise((resolve) => {
					const c = cp.spawn(process.execPath, [__filename, '--one=' + n], { stdio: ['ignore', 'pipe', 'pipe'] });
					let o = '';
					c.stdout.on('data', (d) => { o += d; });
					c.stderr.on('data', () => { });
					c.on('close', (code) => { outs[n] = o; if (code !== 0) { bad++; } resolve(); });
				});
			}
		}
		await Promise.all([lane(), lane()]);
		names.forEach((n) => process.stdout.write(outs[n] || ''));
		console.log(bad ? '\n' + bad + ' source(s) FAILED' : '\nunit-convert-scenarios-vs-epanet: ALL PASS');
		process.exit(bad ? 1 : 0);
	}
	if (one === 'mixed') {
		// the rule rewriter: only the value token moves; spacing, comment, blank lines, a clock time and an unread line stay
		const src = [';a note', 'RULE R1  ;why', '  IF TANK T1 LEVEL ABOVE 20  ; twenty', 'AND SYSTEM CLOCKTIME > 3 PM', 'THEN PUMP P1 STATUS IS OPEN', '', 'PRIORITY 2', 'this line is not a clause'];
		const r = EC.lpnRuleRewrite(src, (v, kind) => (kind === 'head' ? v * 0.3048 : undefined), () => 'none');
		ok('lpnRuleRewrite restates a level and nothing else', r.n === 1 && JSON.stringify(r.lines) === JSON.stringify([';a note', 'RULE R1  ;why', '  IF TANK T1 LEVEL ABOVE 6.096  ; twenty', 'AND SYSTEM CLOCKTIME > 3 PM', 'THEN PUMP P1 STATUS IS OPEN', '', 'PRIORITY 2', 'this line is not a clause']), JSON.stringify(r));
	}
	await runSource(one);
	summary();
	console.log(fails ? '\n' + fails + ' check(s) FAILED' : '\n' + one + ': ALL PASS' + (notes ? ' (' + notes + ' known)' : ''));
	process.exit(fails ? 1 : 0);
})().catch((e) => { console.log('  FAIL threw: ' + (e && e.stack || e)); process.exit(1); });
