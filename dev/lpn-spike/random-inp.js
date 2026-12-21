// Seeded random networks as EPANET .inp text, shared by the audit harnesses (extracted from criticality-vs-epanet-harness.js, 2026-12-21).
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
// A seeded random network written as an EPANET .inp (SI: LPS, m, mm; US: gpm, ft, in). Branches, loops, a tank, a pump, valves, one pipe in ten a check valve, no emitters
// or pressure-driven demand (those are audit 8's; here the question is which junctions an outage cuts off and what the rest of the network does).
function rng(seed) { let x = (Math.imul(seed, 2654435761) ^ 0x9e3779b9) >>> 0 || 1; for (let i = 0; i < 8; i++) { x ^= x << 13; x >>>= 0; x ^= x >> 17; x ^= x << 5; x >>>= 0; } return () => { x ^= x << 13; x >>>= 0; x ^= x >> 17; x ^= x << 5; x >>>= 0; return x / 4294967296; }; }
function randomInp(seed, us, prv, eps) {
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
	J.forEach((j) => out.push([j.id, Lg(j.elev), Qf(j.q)].concat(eps && j.q ? ['D1'] : []).join('  ')));
	out.push('', '[RESERVOIRS]'); res.forEach((x) => out.push(x.id + '  ' + Lg(x.head)));
	out.push('', '[TANKS]'); if (tank) { out.push([tank.id, Lg(tank.elev), Lg(tank.init), Lg(tank.min), Lg(tank.max), Lg(tank.dia), 0].join('  ')); }
	out.push('', '[PIPES]'); pipes.forEach((p) => out.push([p.id, p.a, p.b, Lg(p.len), Dm(p.d), 120, 0, p.cv ? 'CV' : 'Open'].join('  ')));
	out.push('', '[PUMPS]'); pumps.forEach((p) => out.push([p.id, p.a, p.b, 'HEAD ' + p.curve].join('  ')));
	out.push('', '[VALVES]'); valves.forEach((v) => out.push([v.id, v.a, v.b, Dm(v.d), v.type, v.type === 'PRV' || v.type === 'PSV' ? Lg(v.setting) : v.type === 'FCV' ? Qf(v.setting) : v.setting, 0].join('  ')));
	out.push('', '[STATUS]'); status.forEach((x) => out.push(x));
	out.push('', '[CURVES]'); curves.forEach((c) => c.pts.forEach((pt) => out.push(c.id + '  ' + Qf(pt[0]) + '  ' + Lg(pt[1]))));
	if (eps) { out.push('', '[PATTERNS]', 'D1  0.6 0.5 0.5 0.7 1.0 1.4', 'D1  1.6 1.5 1.3 1.1 0.9 0.7'); if (pumps.length && r() < 0.5) { out.push('', '[CONTROLS]', 'LINK PU1 CLOSED AT TIME 4', 'LINK PU1 OPEN AT TIME 8'); } }
	out.push('', '[OPTIONS]', 'Units ' + (us ? 'GPM' : 'LPS'), 'Headloss H-W', 'Accuracy 0.00001', 'Trials 100', '', '[TIMES]', eps ? 'Duration 12:00\nHydraulic Timestep 1:00\nPattern Timestep 1:00\nReport Timestep 1:00' : 'Duration 0', '', '[END]');
	return out.join('\n') + '\n';
}
module.exports = { rng, randomInp };
