// Manning Trapezoidal Channel (mtc_) against published worked examples and exact numerics.
//
//   node dev/calc-spike/mtc-published-harness.js
//
// Audit: dev/audits/mtc-vs-published-examples-2026-12-30.md. PINNED PUBLISHED VALUES:
//   Indiana DOT Design Manual ch. 30 (reproduces FHWA HEC-15 / HEC-14 examples), Examples 30-8.3,
//     30-8.4, 30-8.5, 30-8.6 (US, 1.486, g = 32.2, gamma = 62.4)
//   UT Austin CE 365K (Charbeneau), "Open Channel Flow and Manning Equation" notes, Examples 13 and 16
// A printed value is compared at its printed precision. A value the source read off a chart is
// compared with its chart tolerance and the exact value is pinned beside it.
// The rest is an independent solution computed here (plain bisection, no expression shared with the
// page): normal depth, critical depth, edge cases, and US/SI agreement.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later

const { loadCalculator, makeReporter } = require('./calc-page.js');
const r = makeReporter('Manning Trapezoidal Channel against published examples');

// ---- independent solution (SI, metres and seconds) ----------------------------------------------
const FTM = 0.3048;
const KUS = 1 / Math.cbrt(FTM);            // Manning's 1.486 expressed as the exact conversion, 1.48592
function geo(b, z, y) {
	const A = y * (b + z * y), P = b + 2 * y * Math.sqrt(1 + z * z), T = b + 2 * z * y;
	return { A, P, T, R: A / P };
}
function qOf(b, z, y, n, S, k) { const g = geo(b, z, y); return (k / n) * g.A * Math.pow(g.R, 2 / 3) * Math.sqrt(S); }
function bisect(f, lo, hi) { for (let i = 0; i < 200; i++) { const m = (lo + hi) / 2; if (f(m) < 0) { lo = m; } else { hi = m; } } return (lo + hi) / 2; }
function yNormal(b, z, n, S, Q, k) { return bisect((y) => qOf(b, z, y, n, S, k) - Q, 1e-9, 1000); }
function yCrit(b, z, Q, g) { return bisect((y) => -(Q * Q * geo(b, z, y).T / (g * Math.pow(geo(b, z, y).A, 3)) - 1), 1e-9, 1000); }

function us(set) { const p = loadCalculator('Manning-Trap.php'); p.set(set).run(); return p; }

// ---- Indiana DOT ch. 30, Example 30-8.4 (from HEC-15) -------------------------------------------
r.section('INDOT 30-8.4 (HEC-15): b = 4 ft, 4H:1V, y = 1.60 ft, S = 0.01, n = 0.072');
{
	const p = us({ b: 4, z1: 4, z2: 4, y: 1.6, s0: 0.01, n_in: 0.072 });
	r.close(p.num('a'), 16.6, 3e-3, 'A = 16.6 ft^2 (printed; exact 16.64)');
	r.close(p.num('pw'), 17.19, 1e-3, 'P = 17.19 ft');
	r.close(p.num('rh'), 0.97, 5e-3, 'R = 0.97 ft');
	r.close(p.num('q'), 33.6, 1e-3, 'Q = 33.6 ft3/s (printed with 1.486; page 33.5996)');
}

// ---- Indiana DOT ch. 30, Example 30-8.3 ---------------------------------------------------------
r.section('INDOT 30-8.3: b = 4 ft, 3H:1V, S = 0.005, Q = 21 ft3/s, n = 0.033');
{
	const s = loadCalculator('Manning-Trap.php');
	s.set({ b: 4, z1: 3, z2: 3, s0: 0.005, n_in: 0.033, solver_q: 21 }).run();
	s.EngCalcs.solveForY();
	const y = parseFloat(s.input('y'));
	r.close(y, 1.12, 0.015, 'normal depth 1.12 ft (printed, read from the HEC-15 chart at y/b = 0.28)');
	r.close(y, yNormal(4 * FTM, 3, 0.033, 0.005, 21 * FTM ** 3, 1) / FTM, 2e-5, 'and the exact normal depth 1.1057 ft');
	const p = us({ b: 4, z1: 3, z2: 3, y: 1.12, s0: 0.005, n_in: 0.033 });
	r.close(p.num('rh'), 0.74, 6e-3, 'R at y = 1.12 ft is 0.74 ft (printed; exact 0.7437)');
	// The book's 0.35 psf is the MAXIMUM bed shear, gamma y S. The page reports the MEAN boundary
	// shear, gamma R S (Chow's definition), which is smaller; see the audit.
	r.close(p.num('tau'), 62.4274 * 0.7437 * 0.005, 1e-3, 'page tau is the mean boundary shear gamma R S = 0.232 psf (book 0.35 is gamma y S)');
	r.close(62.4274 * 1.12 * 0.005, 0.35, 5e-3, 'and gamma y S for this y reproduces the printed 0.35 psf');
}

// ---- Indiana DOT ch. 30, Example 30-8.5 and 30-8.6 ----------------------------------------------
r.section('INDOT 30-8.5: rectangle, b = 10 ft, Q = 300 ft3/s, n = 0.02, S = 0.001');
{
	const s = loadCalculator('Manning-Trap.php');
	s.set({ b: 10, z1: 0, z2: 0, s0: 0.001, n_in: 0.02, solver_q: 300 }).run();
	s.EngCalcs.solveForY();
	const y = parseFloat(s.input('y'));
	r.close(y, 6.50, 0.015, 'normal depth 6.50 ft (printed, chart reading at y/b = 0.65)');
	r.close(y, 6.4131, 1e-4, 'exact normal depth 6.4131 ft');
	const p = us({ b: 10, z1: 0, z2: 0, y: 6.5, s0: 0.001, n_in: 0.02 });
	r.close(p.num('a'), 65, 1e-4, 'A2 = 65 ft^2 (printed)');
	r.close(p.num('q'), 300, 2e-2, 'Q at the chart-read 6.5 ft is 300 ft3/s within the chart reading (page 305.3)');
	r.close(6.5 + Math.pow(300 / 65, 2) / (2 * 32.174), 6.83, 1e-3, 'E2 = y + (Q/A)^2/2g = 6.83 ft (printed)');
}
r.section('INDOT 30-8.5/30-8.6: critical depth and Froude number, Q = 300 ft3/s');
{
	// Hold Q = 300 by choosing n, so that the page's own V is the printed V; Froude does not depend on n.
	function atDepth(b, y) {
		const S = 1e-4, g = geo(b * FTM, 0, y * FTM);
		const n = (1 / (300 * FTM ** 3)) * g.A * Math.pow(g.R, 2 / 3) * Math.sqrt(S);
		return us({ b: b, z1: 0, z2: 0, y: y, s0: S, n_in: n });
	}
	const a = atDepth(6, 4.27);
	r.close(a.num('q'), 300, 2e-3, 'b = 6 ft at y = 4.27 ft carries 300 ft3/s');
	r.close(a.num('v'), 11.7, 3e-3, 'Vc = 11.7 ft/s (printed)');
	r.close(a.num('froude'), 1.0, 1e-2, 'Froude = 1 at the printed critical depth 4.27 ft');
	const b10 = atDepth(10, 3.0);
	r.close(b10.num('froude'), 1.0, 2.5e-2, 'b = 10 ft, printed critical depth 3.0 ft (rounded; exact 3.035): Froude about 1');
	const f = loadCalculator('Manning-Trap.php');
	f.set({ b: 10, z1: 0, z2: 0, y: 1, s0: 1e-4, n_in: 0.0005 }).run();   // V = 30 ft/s: exact velocity not needed
	const V = f.num('v');
	r.close(f.num('froude'), V / Math.sqrt(32.174 * 1), 1e-2, 'Froude = V / sqrt(g y) for a rectangle (INDOT 30-8.6 prints 5.3 for V = 30 ft/s, y = 1 ft: 30/sqrt(32.2) = 5.29)');
}

// ---- Charbeneau, CE 365K ------------------------------------------------------------------------
r.section('CE 365K Example 16: b = 8 ft, 2:1, n = 0.030, S = 0.005, Q = 250 ft3/s');
{
	const s = loadCalculator('Manning-Trap.php');
	s.set({ b: 8, z1: 2, z2: 2, s0: 0.005, n_in: 0.03, solver_q: 250 }).run();
	s.EngCalcs.solveForY();
	const y = parseFloat(s.input('y'));
	r.close(y, 3.13, 2e-3, 'normal depth yn = 3.13 ft (printed)');
	r.close(y, 3.12657, 2e-5, 'exact yn = 3.12657 ft (independent bisection)');
	const c = us({ b: 8, z1: 2, z2: 2, y: 2.51, s0: 0.005, n_in: 0.03 });
	const qc = c.num('q');
	const n = 0.03 * qc / 250;                                   // n that makes Q = 250 at y = 2.51
	r.close(us({ b: 8, z1: 2, z2: 2, y: 2.51, s0: 0.005, n_in: n }).num('froude'), 1.0, 5e-3, 'Froude = 1 at the printed critical depth yc = 2.51 ft');
}
r.section('CE 365K Example 13: b = 5 ft, 2:1, y = 4 ft, S = 0.008');
{
	const a = us({ b: 5, z1: 2, z2: 2, y: 4, s0: 0.008, n_in: 0.05 });
	r.close(a.num('rh'), 2.3, 1.5e-2, 'R = 2.3 ft (printed)');
	r.close(a.num('v'), 4.6, 3e-3, 'V = 4.6 ft/s at n = 0.05');
	r.close(a.num('q'), 240, 6e-3, 'Q = 240 ft3/s at n = 0.05 (page 238.9; the slide multiplies the rounded 4.6 by 52)');
	r.close(us({ b: 5, z1: 2, z2: 2, y: 4, s0: 0.008, n_in: 0.03 }).num('q'), 400, 6e-3, 'Q = 400 ft3/s at n = 0.03 (page 398.1)');
}

// ---- exact numerics: geometry, normal depth, edge cases, US against SI -------------------------
r.section('exact solution: normal depth in SI, several shapes and slopes');
[
	{ name: 'trapezoid', b: 3, z: 1.5, n: 0.015, S: 0.0004, Q: 12 },
	{ name: 'rectangle', b: 2.5, z: 0, n: 0.013, S: 0.002, Q: 6 },
	{ name: 'triangle (b = 0)', b: 0, z: 1.5, n: 0.02, S: 0.003, Q: 1.2 },
	{ name: 'very flat slope', b: 20, z: 3, n: 0.03, S: 1e-6, Q: 15 },
	{ name: 'steep, supercritical', b: 1.5, z: 0.5, n: 0.012, S: 0.05, Q: 4 }
].forEach(function (c) {
	const p = loadCalculator('Manning-Trap.php');
	p.units('si');
	p.set({ b: c.b, z1: c.z, z2: c.z, s0: c.S, n_in: c.n, solver_q: c.Q }).run();
	p.EngCalcs.solveForY();
	const y = parseFloat(p.input('y'));
	const want = yNormal(c.b, c.z, c.n, c.S, c.Q, 1);
	r.close(y, want, 2e-5, `${c.name}: normal depth ${want.toFixed(5)} m`);
	const g = geo(c.b, c.z, want), V = c.Q / g.A;
	r.close(p.si('a'), g.A, 2e-4, `${c.name}: A`);
	r.close(p.si('pw'), g.P, 2e-4, `${c.name}: Pw`);
	r.close(p.si('rh'), g.R, 2e-4, `${c.name}: R`);
	r.close(p.si('t'), g.T, 2e-4, `${c.name}: T`);
	r.close(p.si('v'), V, Math.max(2e-4, 6e-5 / V), `${c.name}: V`);
	r.close(p.si('q'), c.Q, 2e-4, `${c.name}: Q`);
	r.close(p.num('hv'), V * V / (2 * 9.80665), Math.max(5e-4, 6e-5 / (V * V / 19.6133)), `${c.name}: V^2/2g`);
	r.close(p.num('tau'), 9806.65 * g.R * c.S, Math.max(5e-4, 6e-5 / (9806.65 * g.R * c.S)), `${c.name}: tau = gamma R S in Pa`);
	const Fr = V / Math.sqrt(9.80665 * g.A / g.T * Math.cos(Math.atan(c.S)));
	r.close(p.num('froude'), Fr, Math.max(6e-3, 0.006 / Fr), `${c.name}: Froude ${Fr.toFixed(3)}`);
	const yc = yCrit(c.b, c.z, c.Q, 9.80665);
	r.ok((want < yc) === (Fr > 1), `${c.name}: Froude ${Fr > 1 ? '>' : '<'} 1 exactly when yn ${want < yc ? '<' : '>'} yc = ${yc.toFixed(4)} m`);
});

r.section('US customary and SI give the same channel: the page constant is 1/0.3048^(1/3) = 1.48592');
{
	const u = us({ b: 4, z1: 2, z2: 2, y: 2, s0: 0.001, n_in: 0.025 });
	const s = loadCalculator('Manning-Trap.php'); s.units('si');
	s.set({ b: 4 * FTM, z1: 2, z2: 2, y: 2 * FTM, s0: 0.001, n_in: 0.025 }).run();
	r.close(u.si('q'), s.si('q'), 5e-5, 'same physical channel, Q agrees between unit sets');
	r.close(u.si('v'), s.si('v'), 5e-5, 'and V');
	const g = geo(4 * FTM, 2, 2 * FTM);
	const k = u.num('v') * 0.025 / (Math.pow(u.num('rh'), 2 / 3) * Math.sqrt(0.001));
	r.close(k, KUS, 1e-4, 'the constant the page applies to a result in feet is 1.4859, not 1.49 (and 1.486 differs by 0.006 percent)');
	r.close(u.num('q') / (1.486 / 0.025 * 16 * Math.pow(u.num('rh'), 2 / 3) * Math.sqrt(0.001)), 1, 1e-3, 'Q within 0.1 percent of the printed-book form with 1.486');
}

r.section('Blodgett n: the customary-unit constant is 0.262 (FHWA HEC-15 ch. 6, Eq. 6.1; 0.319 in SI)');
{
	const p = us({ b: 4, z1: 2, z2: 2, y: 2, s0: 0.001, n_in: 0.025, d50_in: 6 });
	const da = p.num('a') / p.num('t'), d50 = 0.5;           // ft
	r.close(p.num('n_blodgett'), 0.262 * Math.pow(da, 1 / 6) / (2.25 + 5.23 * Math.log10(da / d50)), 2e-3, 'n_blodgett equals the customary form with 0.262');
}

r.finish();
