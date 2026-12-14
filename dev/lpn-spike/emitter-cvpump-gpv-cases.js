// AUDIT SCRIPT: emitters beside a check-valve pipe, a pump and a GPV, a static solve and a short extended period, built-in vs EPANET.
//   node dev/lpn-spike/emitter-cvpump-gpv-cases.js [--quiet] [name-fragment ...]
// Builds each case as an EPANET .inp (SI: LPS, m, mm; US: GPM, ft, in, psi), then runs eps-audit-vs-epanet.js on it (RAW engine, the page's
// EPANET bridge and the built-in loop compared at every reporting time; the first frame, t = 0, is the single-instant solve).
// Used by dev/audits/emitters-cv-pump-gpv-vs-epanet-2026-12-12.md; gate: emitter-cvpump-gpv-harness.js.
'use strict';
const fs = require('fs'), os = require('os'), path = require('path'), cp = require('child_process');
const ROOT = path.join(__dirname, '..', '..') + path.sep;

const D1 = '1.0 0.7 0.5 0.5 0.8 1.3 1.7 1.6 1.2 1.0 1.0 1.1';
const HP = '0.85 0.9 1.0 1.1 1.25 1.4 1.4 1.25 1.1 1.0 0.9 0.85';   // reservoir head pattern, so a check valve closes and opens
const SP = '1.0 1.0 0.0 0.0 1.0 1.1 0.9 1.0 1.0 0.7 1.0 1.0';       // pump speed pattern with a shut-off
// a case is written in SI; `us` converts every number as the page's US set would show it
function build(c, us, exp, pda) {
	const m2ft = 3.28084, lps2gpm = 15.8503, mm2in = 1 / 25.4, mm2in2 = mm2in;
	const L = (v) => (us ? v * m2ft : v), Q = (v) => (us ? v * lps2gpm : v), Dm = (v) => (us ? v * mm2in2 : v);
	const f = (v) => String(Math.round(v * 1e4) / 1e4);
	const pressRef = us ? 28 : 20;                    // for sizing C: flow of about 3 L/s at 20 m
	const C = (3 / Math.pow(20, exp)) * (us ? lps2gpm * Math.pow(20 / 28, exp) * Math.pow(1, 0) * Math.pow(28 / 20, 0) : 1);
	// US: emitter flow in gpm per psi^n; 1 psi = 0.70307 m, so 3 L/s at 20 m = 47.5 gpm at 28.44 psi
	const Cus = (3 * lps2gpm) / Math.pow(20 / 0.70307, exp);
	const Ce = us ? Cus : C / (us ? lps2gpm * Math.pow(20 / 28, exp) : 1);
	const out = [];
	out.push('[TITLE]', 'Audit: ' + c.name + (us ? ' (US)' : ' (SI)') + ', emitter exponent ' + exp + (pda ? ', PDA' : ''), '');
	out.push('[JUNCTIONS]');
	c.junctions.forEach((j) => out.push([j.id, f(L(j.elev)), f(Q(j.q || 0)), j.q ? 'D1' : ''].join('  ')));
	out.push('', '[RESERVOIRS]');
	c.reservoirs.forEach((r) => out.push([r.id, f(L(r.head)), r.pat || ''].join('  ')));
	out.push('', '[TANKS]');
	(c.tanks || []).forEach((t) => out.push([t.id, f(L(t.elev)), f(L(t.init)), f(L(t.min)), f(L(t.max)), f(L(t.dia)), 0].join('  ')));
	out.push('', '[PIPES]');
	c.pipes.forEach((p) => out.push([p.id, p.a, p.b, f(L(p.len)), f(Dm(p.d)), 120, 0, p.status || 'Open'].join('  ')));
	out.push('', '[PUMPS]');
	(c.pumps || []).forEach((p) => out.push([p.id, p.a, p.b, (p.power ? 'POWER ' + (us ? p.power * 1.341 : p.power) : 'HEAD ' + p.curve) + (p.pattern ? ' PATTERN ' + p.pattern : '')].join('  ')));
	out.push('', '[VALVES]');
	(c.valves || []).forEach((v) => out.push([v.id, v.a, v.b, f(Dm(v.d)), v.type, v.setting, 0].join('  ')));
	out.push('', '[EMITTERS]');
	c.junctions.forEach((j) => { if (j.em) { out.push(j.id + '  ' + f(Ce * j.em)); } });
	out.push('', '[PATTERNS]', 'D1  ' + D1, 'HP  ' + HP, 'SP  ' + SP);
	out.push('', '[CURVES]');
	Object.keys(c.curves || {}).forEach((id) => { c.curves[id].forEach((pt) => out.push(id + '  ' + f(Q(pt[0])) + '  ' + f(L(pt[1])))); });
	out.push('', '[CONTROLS]');
	(c.controls || []).forEach((x) => out.push(x));
	out.push('', '[OPTIONS]', 'Units ' + (us ? 'GPM' : 'LPS'), 'Headloss H-W', 'Accuracy 0.00001', 'Trials 100', 'Emitter Exponent ' + exp);
	if (pda) { out.push('Demand Model PDA', 'Minimum Pressure 0', 'Required Pressure ' + (us ? 100 : 70), 'Pressure Exponent 0.5'); }
	out.push('', '[TIMES]', 'Duration 12:00', 'Hydraulic Timestep 1:00', 'Pattern Timestep 1:00', 'Report Timestep 1:00', '', '[END]');
	return out.join('\n') + '\n';
}
const J = (id, elev, q, em) => ({ id, elev, q, em });
const CASES = [];
// (a) a check-valve pipe J1 -> J2 between two supplies; the second reservoir's head pattern rises above J1 and the valve closes, falls and it opens
const cvBase = () => ({
	junctions: [J('J1', 10, 0, 1), J('J2', 12, 8, 1), J('J3', 15, 5, 1)],
	reservoirs: [{ id: 'R1', head: 80 }, { id: 'R2', head: 70, pat: 'HP' }],
	pipes: [{ id: 'P1', a: 'R1', b: 'J1', len: 500, d: 200 }, { id: 'CV1', a: 'J1', b: 'J2', len: 400, d: 150, status: 'CV' }, { id: 'P3', a: 'R2', b: 'J2', len: 500, d: 150 }, { id: 'P2', a: 'J2', b: 'J3', len: 300, d: 150 }]
});
CASES.push(Object.assign({ name: 'check valve closes and opens' }, cvBase()));
(function () { const c = cvBase(); c.name = 'check valve, emitter only below it'; c.junctions[0].em = 0; c.junctions[2].em = 0; CASES.push(c); })();
(function () { const c = cvBase(); c.name = 'check valve, emitter only above it'; c.junctions[1].em = 0; c.junctions[2].em = 0; CASES.push(c); })();
(function () { const c = cvBase(); c.name = 'check valve, reversed (CV points the wrong way at start)'; c.pipes[1] = { id: 'CV1', a: 'J2', b: 'J1', len: 400, d: 150, status: 'CV' }; CASES.push(c); })();
// (b) pumps: R1 (head 5) -> PU1 -> J1 -> J2 -> J3 -> T1
const pumpBase = (curves) => ({
	junctions: [J('J1', 10, 0, 1), J('J2', 12, 8, 1), J('J3', 15, 5, 1)],
	reservoirs: [{ id: 'R1', head: 5 }],
	tanks: [{ id: 'T1', elev: 40, init: 4, min: 0, max: 8, dia: 12 }],
	pipes: [{ id: 'P2', a: 'J1', b: 'J2', len: 400, d: 200 }, { id: 'P3', a: 'J2', b: 'J3', len: 300, d: 150 }, { id: 'P4', a: 'J3', b: 'T1', len: 200, d: 150 }],
	pumps: [{ id: 'PU1', a: 'R1', b: 'J1', curve: 'C1' }],
	curves: curves || { C1: [[0, 70], [30, 55], [60, 30]] }
});
CASES.push(Object.assign({ name: 'pump, three-point curve, tank' }, pumpBase()));
CASES.push(Object.assign({ name: 'pump, one-point curve' }, pumpBase({ C1: [[30, 50]] })));
(function () {
	const c = pumpBase(); c.name = 'pump shut off by a control, then reopened'; c.controls = ['LINK PU1 CLOSED AT TIME 3', 'LINK PU1 OPEN AT TIME 8']; CASES.push(c);
	const d = pumpBase(); d.name = 'pump on a speed pattern with shut-off hours'; d.pumps[0].pattern = 'SP'; CASES.push(d);
	// the pump cannot lift against a second reservoir whose head pattern rises above its shut-off head; EPANET closes it (its own check valve)
	const e = pumpBase(); e.name = 'pump shut off by head (second supply rises above the shut-off head)';
	e.reservoirs.push({ id: 'R2', head: 60, pat: 'HP' }); e.pipes.push({ id: 'P5', a: 'R2', b: 'J1', len: 200, d: 250 }); CASES.push(e);
	const g = pumpBase(); g.name = 'pump, emitter at pump discharge only'; g.junctions[1].em = 0; g.junctions[2].em = 0; CASES.push(g);
})();
// (c) GPV (headloss curve) J1 -> J2, reverse flow from a second supply on a head pattern
const gpvBase = () => ({
	junctions: [J('J1', 10, 0, 1), J('J2', 12, 8, 1), J('J3', 15, 5, 1)],
	reservoirs: [{ id: 'R1', head: 80 }],
	pipes: [{ id: 'P1', a: 'R1', b: 'J1', len: 500, d: 200 }, { id: 'P2', a: 'J2', b: 'J3', len: 300, d: 150 }],
	valves: [{ id: 'GV1', a: 'J1', b: 'J2', d: 150, type: 'GPV', setting: 'GC1' }],
	curves: { GC1: [[0, 0], [10, 3], [25, 12], [50, 40]] }
});
CASES.push(Object.assign({ name: 'GPV in line' }, gpvBase()));
(function () {
	const c = gpvBase(); c.name = 'GPV with reverse flow from a second supply'; c.reservoirs.push({ id: 'R2', head: 75, pat: 'HP' }); c.pipes.push({ id: 'P3', a: 'R2', b: 'J2', len: 500, d: 150 }); CASES.push(c);
	const d = gpvBase(); d.name = 'GPV closed by a control, emitters both sides'; d.reservoirs.push({ id: 'R2', head: 60 }); d.pipes.push({ id: 'P3', a: 'R2', b: 'J2', len: 500, d: 150 }); d.controls = ['LINK GV1 CLOSED AT TIME 4', 'LINK GV1 OPEN AT TIME 9']; CASES.push(d);
	const g = gpvBase(); g.name = 'GPV, emitter downstream only'; g.junctions[0].em = 0; CASES.push(g);
})();

// RANDOM networks (seeded): 6 to 10 junctions on a random connected graph with one or two reservoirs, one to three of {check-valve pipe, pump, GPV}
// beside emitters of any size and exponent, sometimes a tank, a control, a head pattern. `fuzz` is the audit's wider sweep; the gate runs a fixed few.
function rng(seed) { let x = (Math.imul(seed, 2654435761) ^ 0x9e3779b9) >>> 0 || 1; for (let i = 0; i < 8; i++) { x ^= x << 13; x >>>= 0; x ^= x >> 17; x ^= x << 5; x >>>= 0; } return () => { x ^= x << 13; x >>>= 0; x ^= x >> 17; x ^= x << 5; x >>>= 0; return x / 4294967296; }; }
function randomCase(seed) {
	const r = rng(seed), pick = (a) => a[Math.floor(r() * a.length)], range = (lo, hi) => lo + r() * (hi - lo);
	const nj = 6 + Math.floor(r() * 5), c = { name: 'random ' + seed, junctions: [], reservoirs: [], pipes: [], pumps: [], valves: [], tanks: [], curves: {}, controls: [] };
	for (let i = 1; i <= nj; i++) { c.junctions.push(J('J' + i, Math.round(range(0, 30)), r() < 0.7 ? Math.round(range(1, 12)) : 0, r() < 0.7 ? Math.round(range(0.3, 4) * 10) / 10 * (r() < 0.2 ? 5 : 1) : 0)); }
	c.reservoirs.push({ id: 'R1', head: Math.round(range(70, 110)) });
	if (r() < 0.6) { c.reservoirs.push({ id: 'R2', head: Math.round(range(40, 100)), pat: r() < 0.7 ? 'HP' : '' }); }
	const nodes = c.junctions.map((j) => j.id), sup = c.reservoirs.map((x) => x.id);
	let pid = 0, pu = 0, gv = 0;
	const kinds = ['cv', 'pump', 'gpv'].filter(() => r() < 0.6); if (!kinds.length) { kinds.push(pick(['cv', 'pump', 'gpv'])); }
	const link = (a, b) => {
		const k = kinds.length && r() < 0.35 ? pick(kinds) : 'pipe';
		if (k === 'pump') { pu++; const sh = Math.round(range(30, 90)), q = Math.round(range(10, 50)); c.curves['C' + pu] = r() < 0.3 ? [[q, sh]] : [[0, sh], [q, sh * 0.8], [2 * q, sh * 0.35]]; c.pumps.push({ id: 'PU' + pu, a, b, curve: 'C' + pu, pattern: r() < 0.15 ? 'SP' : '' }); if (r() < 0.3) { c.controls.push('LINK PU' + pu + ' CLOSED AT TIME ' + Math.floor(range(2, 6)), 'LINK PU' + pu + ' OPEN AT TIME ' + Math.floor(range(6, 10))); } return; }
		if (k === 'gpv') { gv++; c.curves['G' + gv] = [[0, 0], [10, Math.round(range(1, 5))], [25, Math.round(range(8, 15))], [60, Math.round(range(30, 60))]]; c.valves.push({ id: 'GV' + gv, a, b, d: 150, type: 'GPV', setting: 'G' + gv }); return; }
		pid++; c.pipes.push({ id: 'P' + pid, a, b, len: Math.round(range(150, 900)), d: pick([100, 150, 200, 250]), status: k === 'cv' ? 'CV' : 'Open' });
	};
	for (let i = 0; i < nj; i++) { link(i === 0 ? sup[0] : nodes[Math.floor(r() * i)], nodes[i]); }
	if (sup[1]) { link(sup[1], nodes[Math.floor(r() * nj)]); }
	for (let k = 0, n = 1 + Math.floor(r() * 3); k < n; k++) { const a = Math.floor(r() * nj), b = Math.floor(r() * nj); if (a !== b) { link(nodes[a], nodes[b]); } }
	if (r() < 0.4) { const t = nodes[Math.floor(r() * nj)]; c.tanks.push({ id: 'T1', elev: 40, init: 4, min: 0, max: 8, dia: 12 }); c.pipes.push({ id: 'PT', a: t, b: 'T1', len: 200, d: 150 }); }
	return c;
}
const EXPS = [0.5, 0.8, 1.5];
function allRuns() {
	const runs = [];
	CASES.forEach((c) => [false, true].forEach((us) => EXPS.forEach((exp) => [false, true].forEach((pda) => {
		runs.push({ name: c.name + ' | ' + (us ? 'US' : 'SI') + ' | n=' + exp + ' | ' + (pda ? 'PDA' : 'DDA'), inp: build(c, us, exp, pda), c, us, exp, pda });
	}))));
	return runs;
}
// one run of eps-audit-vs-epanet.js; returns its json result
function audit(run, dir) {
	const base = path.join(dir, 'f' + Math.abs(hash(run.name)) + '.inp'), jf = base + '.json';
	fs.writeFileSync(base, run.inp);
	const r = cp.spawnSync(process.execPath, [path.join(__dirname, 'eps-audit-vs-epanet.js'), '--one=' + base, '--json=' + jf], { encoding: 'utf8', maxBuffer: 1 << 26, cwd: ROOT });
	let j = null; try { j = JSON.parse(fs.readFileSync(jf, 'utf8')); } catch (e) { }
	return { res: j && j.results && j.results[0], skipped: j && j.skipped, err: r.stderr, out: r.stdout };
}
// a case is not comparable when EPANET itself does not converge (a warning it prints, not a result), or when the built-in loop refuses the run by name
// (a closed link cut a demand node off: audit 5 finding 3, by design)
function classify(a) {
	if (/hydraulically unbalanced/.test((a.err || '') + (a.out || ''))) { return 'EPANET unbalanced'; }
	if (/native did not run: \[\{"code":"unreachable"/.test(a.out || '')) { return 'built-in refuses: unreachable'; }
	return '';
}
function hash(s) { let h = 0; for (let i = 0; i < s.length; i++) { h = (h * 31 + s.charCodeAt(i)) | 0; } return h; }
function fuzzRuns(n, first, seeds) {
	const runs = [];
	for (let i = 0; i < (seeds ? seeds.length : n); i++) {
		const seed = seeds ? seeds[i] : (first || 1) + i, c = randomCase(seed), r = rng(seed + 77), exp = [0.5, 0.5, 0.7, 1, 1.5, 2][Math.floor(r() * 6)], us = r() < 0.5, pda = r() < 0.4;
		runs.push({ name: c.name + ' | ' + (us ? 'US' : 'SI') + ' | n=' + exp + ' | ' + (pda ? 'PDA' : 'DDA'), inp: build(c, us, exp, pda), c, us, exp, pda });
	}
	return runs;
}
module.exports = { classify, CASES, allRuns, fuzzRuns, audit, build };
if (require.main === module) {
	const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'ecpg-'));
	const frags = process.argv.slice(2).filter((a) => !/^--/.test(a) && !/^\d+$/.test(a)), quiet = process.argv.includes('--quiet');
	let bad = 0, n = 0; const skippedBy = {};
	(process.argv.includes('--fuzz') ? fuzzRuns(+process.argv[process.argv.indexOf('--fuzz') + 1] || 100, +(process.argv.find((a) => /^--from=/.test(a)) || '--from=1').slice(7)) : allRuns()).filter((r) => !frags.length || frags.some((f) => r.name.indexOf(f) >= 0)).forEach((run) => {
		n++;
		const a = audit(run, dir);
		if (!a.res) { bad++; console.log('NORUN ' + run.name + '  ' + ((a.skipped || [a.err]).join(' ')).slice(0, 300)); return; }
		const rr = ['BRIDGE', 'NATIVE'].map((lab) => a.res.runs.filter((x) => x.label === lab)[0]);
		const cls = classify(a);
		if (cls) { skippedBy[cls] = (skippedBy[cls] || 0) + 1; if (!quiet) { console.log('SKIP ' + run.name + '  ' + cls); } return; }
		const good = rr.every((x) => x && x.exceed.length === 0 && x.sameTimes);
		if (!good) { bad++; }
		if (!good || !quiet) { console.log((good ? 'PASS ' : 'FAIL ') + run.name + (good ? '' : '  ' + rr.map((x) => x ? x.label + ':' + x.exceed.join(',') : 'none').join(' '))); }
	});
	console.log(`\n${n - bad - Object.keys(skippedBy).reduce((t, k) => t + skippedBy[k], 0)} passed, ${bad} failed, not comparable: ${JSON.stringify(skippedBy)} of ${n}`);
	process.exit(bad ? 1 : 0);
}
