// AUDIT SCRIPT: a single-instant solve of networks with emitters beside each valve type, built-in vs EPANET.
//   node dev/lpn-spike/static-emitter-cases.js [--quiet]
// The cases and compare() are used by native-valve-harness.js (section "emitters beside valves").
'use strict';
const path = require('path');
const ROOT = path.join(__dirname, '..', '..');
require('./bootstrap.js');
const EngCalcs = require(path.join(ROOT, 'js', 'lpn-solver.js'));
global.EngCalcs = EngCalcs;
require(path.join(ROOT, 'js', 'lpn-epanet.js'));
const MODULE_URL = 'file://' + path.join(ROOT, 'js', 'vendor', 'epanet-js.js');
const LPS = 0.001;
const pipe = (id, from, to, length, d, c) => ({ id, type: 'pipe', from, to, length, diameter: d, roughness: c || 130, k: 0, status: 'open' });
const valve = (id, from, to, vt, setting, extra) => Object.assign({ id, type: 'valve', valveType: vt, from, to, length: 0, diameter: 0.2, roughness: 150, setting, k: 0, status: 'open' }, extra || {});
const jn = (id, elev, q, em) => { const n = { id, type: 'junction', elev, demand: (q || 0) * LPS, demandBase: (q || 0) * LPS, demandPattern: null }; if (em) { n.emitter = em; } return n; };
const res = (id, h) => ({ id, type: 'reservoir', elev: h, head: h });

// R(100) -P1-> J1 -V-> J2 -P2-> J3 -P4-> R3(drain). emitters E1 on J1, E2 on J2, E3 on J3.
function line(vt, setting, em, o) {
	o = o || {};
	const nodes = [res('R', 100), jn('J1', 0, 0, em[0]), jn('J2', 10, o.q2 || 0, em[1]), jn('J3', 10, o.q3 === undefined ? 30 : o.q3, em[2])];
	const links = [pipe('P1', 'R', 'J1', 800, 0.25), valve('V', 'J1', 'J2', vt, setting, o.vx), pipe('P2', 'J2', 'J3', 600, 0.2)];
	if (o.drain) { nodes.push(res('R3', o.drain)); links.push(pipe('P4', 'J3', 'R3', 300, 0.3)); }
	if (o.tie) { links.push(pipe('P7', 'J1', 'J3', o.tie, 0.15)); }
	if (o.back) { nodes.push(res('R2', o.back)); links.push(pipe('P3', 'R2', 'J3', 300, 0.3)); }
	return { method: 'hw', nodes, links, emitterExponent: o.exp, hydraulics: o.hyd };
}
// a valve type with a setting that lands on `state`
const V = {
	PRV: { active: 40, open: 95 }, PSV: { active: 85, open: 30 }, FCV: { active: 20 * LPS, open: 2000 * LPS }, TCV: { active: 5 }, PBV: { active: 20 }
};
const COEF = [2e-5, 2e-4, 2e-3, 1e-2];
const CASES = [];
function add(name, model, want) { CASES.push({ name, model, want }); }
function pda(m, h) { m.hydraulics = Object.assign({ demandModel: 'PDA', minPressure: 0, reqPressure: 20, pressureExponent: 0.5 }, h || {}); return m; }
const drain = 20;
for (const vt of ['PRV', 'PSV', 'FCV', 'TCV', 'PBV']) {
	const tail = (vt === 'PSV' || vt === 'FCV') ? { drain } : {};
	const states = vt === 'TCV' || vt === 'PBV' ? ['active'] : ['active', 'open'];
	for (const st of states) {
		for (const c of COEF) {
			for (const exp of [0.5, 1, 1.5]) {
				if (exp !== 0.5 && c !== 2e-4 && c !== 1e-2) { continue; }
				const e = vt === 'FCV' || vt === 'PSV' ? 1 : 1;
				add(`${vt} ${st}, emitters J1+J2+J3 C=${c} n=${exp}`, line(vt, V[vt][st], [c, c, c], Object.assign({ exp }, tail)));
			}
		}
		add(`${vt} ${st}, emitter downstream only C=2e-3`, line(vt, V[vt][st], [0, 2e-3, 0], tail));
		add(`${vt} ${st}, emitter upstream only C=2e-3`, line(vt, V[vt][st], [2e-3, 0, 0], tail));
		add(`${vt} ${st}, emitter C=2e-3, PDA on (starved)`, pda(line(vt, V[vt][st], [2e-3, 2e-3, 2e-3], Object.assign({ q3: 60 }, tail))));
		add(`${vt} ${st}, emitter C=2e-3 n=1.5, PDA on, Pmin 5`, pda(line(vt, V[vt][st], [2e-3, 2e-3, 2e-3], Object.assign({ q3: 60, exp: 1.5 }, tail)), { minPressure: 5, reqPressure: 30, pressureExponent: 1 }));
	}
}
// the usovrtie fault, static: a tie holds the node below the PRV up, emitter there
for (const c of [2e-4, 2e-3, 1e-2]) {
	for (const tie of [400, 900, 2500]) {
		add(`PRV with a tie J1-J3 (${tie} m), emitters C=${c}`, line('PRV', 40, [c, c, c], { tie }));
		add(`PRV with a tie J1-J3 (${tie} m), emitter below only C=${c}, PDA`, pda(line('PRV', 40, [0, c, c], { tie, q3: 50 })));
	}
	add(`PRV reverse flow (higher source beyond), emitters C=${c}`, line('PRV', 40, [c, c, c], { back: 140 }), { V: 'closed' });
	add(`PSV reverse flow, emitters C=${c}`, line('PSV', 30, [c, c, c], { back: 140 }), { V: 'closed' });
	add(`FCV against a higher source, emitters C=${c}`, line('FCV', 20 * LPS, [c, c, c], { back: 140 }));
	add(`PRV set above its source, emitters C=${c}`, line('PRV', 95, [c, c, c], { back: 140 }));
}
// an emitter on a node above the hydraulic grade (backflow allowed) and elevated emitter junctions
add('PRV, emitter node above the grade (below-elevation head)', Object.assign(line('PRV', 40, [0, 1e-3, 1e-3]), {}));
CASES[CASES.length - 1].model.nodes.forEach((n) => { if (n.id === 'J3') { n.elev = 140; } });
add('PRV closed by the user, emitters on both sides', line('PRV', 40, [1e-3, 1e-3, 1e-3], { vx: { status: 'closed' }, tie: 900 }));
add('FCV closed by the user, emitters on both sides', line('FCV', 20 * LPS, [1e-3, 1e-3, 1e-3], { drain, vx: { status: 'closed' } }));
// two valves, emitter between
(function () {
	const m = { method: 'hw', nodes: [res('R', 150), jn('A', 0, 0, 1e-3), jn('B', 0, 5, 1e-3), jn('C', 10, 20, 2e-3), jn('E', 5, 10, 1e-3), jn('F', 5, 0, 1e-3), res('S', 30)],
		links: [pipe('P1', 'R', 'A', 600, 0.3), valve('VPRV', 'A', 'B', 'PRV', 70), pipe('P2', 'B', 'C', 500, 0.25), pipe('P4', 'B', 'E', 900, 0.15), pipe('P3', 'C', 'E', 400, 0.2),
			valve('VPSV', 'E', 'F', 'PSV', 40), pipe('P5', 'F', 'S', 300, 0.2)] };
	add('PRV + PSV in one network, emitters on every junction', m);
	add('same, PDA on', pda(JSON.parse(JSON.stringify(m)), { reqPressure: 40 }));
})();

const HEAD_TOL = 2e-3, FLOW_TOL = 2e-6, FLOW_REL = 1e-5;
function classify(m, id, r) {
	const l = m.links.find((x) => x.id === id), byId = {}; m.nodes.forEach((n) => { byId[n.id] = n; });
	const q = r.flows[id], hu = r.heads[l.from], hd = r.heads[l.to], z = (n) => byId[n].elev || 0, s = l.setting;
	if (l.status === 'closed' || Math.abs(q) < 1e-6) { return 'closed'; }
	if (l.valveType === 'PRV') { return Math.abs(hd - z(l.to) - s) < 2e-3 ? 'active' : 'open'; }
	if (l.valveType === 'PSV') { return Math.abs(hu - z(l.from) - s) < 2e-3 ? 'active' : 'open'; }
	if (l.valveType === 'FCV') { return Math.abs(q - s) < 2e-6 ? 'active' : 'open'; }
	if (l.valveType === 'PBV') { return Math.abs(hu - hd - s) < 2e-3 ? 'active' : 'open'; }
	return 'open';
}
function emitFlows(m, r) {
	const o = {}; m.nodes.forEach((n) => { if (n.emitter > 0) { o[n.id] = EngCalcs.lpnEmitterFlow(n.emitter, r.heads[n.id] - (n.elev || 0), m.emitterExponent || 0.5); } });
	return o;
}
async function compare(c) {
	const m = JSON.parse(JSON.stringify(c.model));
	const nat = EngCalcs.lpnSolve(m, { tol: 1e-5 });
	const epa = await EngCalcs.lpnSolveEpanet(Object.assign({}, m, { hydraulics: Object.assign({ accuracy: 1e-5 }, m.hydraulics || {}) }), { moduleUrl: MODULE_URL });
	if (!nat.ok || !epa.ok) { return { c, bad: `ok native=${nat.ok} epanet=${epa.ok} ${JSON.stringify(nat.issues || epa.issues)}` }; }
	let dH = 0, dQ = 0, qMax = 0, dE = 0, dD = 0;
	m.nodes.forEach((n) => { dH = Math.max(dH, Math.abs(nat.heads[n.id] - epa.heads[n.id])); if (nat.demands && epa.demands && n.type === 'junction') { dD = Math.max(dD, Math.abs(nat.demands[n.id] - epa.demands[n.id])); } });
	m.links.forEach((l) => { dQ = Math.max(dQ, Math.abs(nat.flows[l.id] - epa.flows[l.id])); qMax = Math.max(qMax, Math.abs(epa.flows[l.id])); });
	const en = emitFlows(m, nat), ee = emitFlows(m, epa);
	Object.keys(en).forEach((k) => { dE = Math.max(dE, Math.abs(en[k] - ee[k])); });
	const qTol = Math.max(FLOW_TOL, FLOW_REL * qMax);
	const vs = m.links.filter((l) => l.type === 'valve').map((l) => l.id + ':' + classify(m, l.id, nat) + '/' + classify(m, l.id, epa));
	const stOk = vs.every((s) => { const [a, b] = s.split(':')[1].split('/'); return a === b; });
	const wantOk = !c.want || Object.keys(c.want).every((id) => (nat.valveStatus || {})[id] === c.want[id] || classify(m, id, epa) === c.want[id]);
	const good = dH <= HEAD_TOL && dQ <= qTol && dE <= qTol && dD <= qTol && stOk && nat.converged && epa.converged;
	return { c, good, dH, dQ, dE, dD, qTol, vs, nit: nat.iterations, eit: epa.iterations, nc: nat.converged, ec: epa.converged, natSt: nat.valveStatus, wantOk };
}
module.exports = { CASES, compare };
if (require.main === module) {
	(async () => {
		let bad = 0; const q = process.argv.includes('--quiet');
		for (const c of CASES) {
			const r = await compare(c);
			if (r.bad) { bad++; console.log('FAIL ' + c.name + '  ' + r.bad); continue; }
			if (!r.good) { bad++; }
			if (!r.good || !q) { console.log((r.good ? 'PASS ' : 'FAIL ') + c.name + `  dH=${r.dH.toExponential(1)} dQ=${r.dQ.toExponential(1)} dEm=${r.dE.toExponential(1)} dDem=${r.dD.toExponential(1)} tol=${r.qTol.toExponential(1)} [${r.vs.join(' ')}] it=${r.nit}/${r.eit}${r.nc ? '' : ' NATIVE-UNCONV'}${r.ec ? '' : ' EPANET-UNCONV'}`); }
		}
		console.log(`\n${CASES.length - bad} passed, ${bad} failed of ${CASES.length}`);
		process.exit(bad ? 1 : 0);
	})().catch((e) => { console.error(e); process.exit(2); });
}
