// Orifice Drain Time (odt_) and Orifice Flow (or_) against independent references (audit 2026-12-29).
//
//   node dev/calc-spike/odt-audit-harness.js
//
// Audit: dev/audits/odt-vs-torricelli-2026-12-29.md. or-harness.js already checks the closed form
// against Simpson's rule on the page's own integrand; this file adds what that one does not:
//   1. an INTEGRATOR THAT SHARES NOTHING WITH THE PAGE: the falling-head ODE A(h) dh/dt = -Cd a sqrt(2gh)
//      stepped in time (RK4) from h1 down to h2, so neither the page's antiderivative nor the
//      u = sqrt(h) substitution is reused;
//   2. the three tank shapes in closed form written out separately (prism, apex cone, frustum), times
//      and volumes, from the text-book integrals, not from the page's combined expression;
//   3. the same physical pond typed in US and in SI units giving the same time and volume;
//   4. a published flow example: Engineering Toolbox, "Liquid Flow from Containers - Emptying Time",
//      https://www.engineeringtoolbox.com/flow-liquid-water-tank-d_1753.html (3 m head, 0.1 m
//      sharp-edged aperture, Cd 0.6: 0.037 m3/s; 0.026 at 1.5 m; 0.015 at 0.5 m);
//   5. edge cases: head at the orifice, h2 = h1, h2 below the crown, Cd 0, apex cone (A0 = 0),
//      a pond that narrows upward (A1 < A0), an orifice centroid above zero elevation.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later

const { loadCalculator, makeReporter } = require('./calc-page.js');
const r = makeReporter('Orifice Drain Time and Orifice Flow against independent references');
const G = 9.80665, FT = 0.3048, FT2 = FT * FT;

function shape(p, rect) {
	p.document.getElementById('shape_rect').checked = !!rect;
	p.document.getElementById('shape_circ').checked = !rect;
	p.radio('shape', rect ? 'rectangular' : 'circular');
}
const usP = loadCalculator('Orifice-Drain-Time.php');
const siP = loadCalculator('Orifice-Drain-Time.php', { lang: 'es' });
// typed numbers are in the preset's own display units: ft, ft2, in (US); m, m2, mm (SI)
function runUS(o) { shape(usP, o.rect); usP.units('us').set({ h1_elev: o.h1, a1: o.a1, h2_elev: o.h2, h_orifice: o.hz || 0, a0: o.a0, d: o.d, w: o.w || 12, cd: o.cd === undefined ? 0.61 : o.cd }).run(); return usP; }
function runSI(o) { shape(siP, o.rect); siP.units('si').set({ h1_elev: o.h1, a1: o.a1, h2_elev: o.h2, h_orifice: o.hz || 0, a0: o.a0, d: o.d, w: o.w || 300, cd: o.cd === undefined ? 0.61 : o.cd }).run(); return siP; }

/** Independent: step A(h) dh/dt = -K sqrt(h) with RK4 in time until h = h2; return t. SI throughout. */
function odeTime(Afn, h1, h2, K) {
	const f = function (h) { return -K * Math.sqrt(Math.max(h, 0)) / Afn(h); };
	let h = h1, t = 0;
	while (h > h2) {
		// step chosen so h falls by about 0.05 percent of h1 and lands on h2 exactly
		const dt0 = 0.0005 * h1 / (-f(h));
		const k1 = f(h), k2 = f(h + 0.5 * dt0 * k1), k3 = f(h + 0.5 * dt0 * k2), k4 = f(h + dt0 * k3);
		const dh = dt0 * (k1 + 2 * k2 + 2 * k3 + k4) / 6;
		if (h + dh <= h2) { t += dt0 * (h - h2) / (-dh); h = h2; } else { h += dh; t += dt0; }
	}
	return t;
}
const sig4 = function (a, b) { return Math.abs(a - b) <= 5e-4 * Math.abs(b); };
function cmp(label, got, want) { r.report(sig4(got, want), label, `page ${got}, reference ${want}`); }

r.section('closed forms, US, circular 6 in orifice, Cd 0.61');
const aorM2 = Math.PI * Math.pow(0.5 * FT, 2) / 4;
const K = 0.61 * aorM2 * Math.sqrt(2 * G);                 // Q = K sqrt(h)
// prism, 40000 ft2 pond, 10 ft head to 0.5 ft: t = 2A (sqrt(h1) - sqrt(h2)) / K
{
	const A = 40000 * FT2, h1 = 10 * FT, h2 = 0.5 * FT;
	const p = runUS({ h1: 10, a1: 40000, h2: 0.5, a0: 40000, d: 6 });
	cmp('prism, t', p.num('t_sec'), 2 * A * (Math.sqrt(h1) - Math.sqrt(h2)) / K);
	cmp('prism, t by RK4 time stepping', p.num('t_sec'), odeTime(function () { return A; }, h1, h2, K));
	cmp('prism, volume ft3', p.num('vol'), 40000 * 9.5);
	cmp('prism, Q at start (cfs)', p.num('q_max'), K * Math.sqrt(h1) / (FT * FT2));
}
// apex cone, apex at the orifice centroid (A0 = 0): A = A1 (h/h1)^2, t = 2 A1 (h1^2.5 - h2^2.5) / (5 h1^2 K)
{
	const A1 = 40000 * FT2, h1 = 10 * FT, h2 = 1 * FT;
	const p = runUS({ h1: 10, a1: 40000, h2: 1, a0: 0, d: 6 });
	cmp('apex cone, t', p.num('t_sec'), 2 * A1 * (Math.pow(h1, 2.5) - Math.pow(h2, 2.5)) / (5 * h1 * h1 * K));
	cmp('apex cone, t by RK4', p.num('t_sec'), odeTime(function (h) { return A1 * h * h / (h1 * h1); }, h1, h2, K));
	cmp('apex cone, volume ft3', p.num('vol'), 40000 * (1000 - 1) / (3 * 100));
	cmp('apex cone, area at end (ft2)', p.num('a_ending'), 40000 * 1 / 100);
}
// frustum, side walls straight: A(h) = (a + b h)^2 with sqrt(A0) = 100 ft, sqrt(A1) = 200 ft
{
	const A0 = 10000 * FT2, A1 = 40000 * FT2, h1 = 10 * FT, h2 = 0.5 * FT;
	const al = Math.sqrt(A0), be = (Math.sqrt(A1) - al) / h1;
	const p = runUS({ h1: 10, a1: 40000, h2: 0.5, a0: 10000, d: 6 });
	// textbook integral of (a + b h)^2 / sqrt(h): 2 a^2 sqrt(h) + 4/3 a b h^1.5 + 2/5 b^2 h^2.5
	const F = function (h) { return 2 * al * al * Math.sqrt(h) + 4 / 3 * al * be * Math.pow(h, 1.5) + 0.4 * be * be * Math.pow(h, 2.5); };
	cmp('frustum, t', p.num('t_sec'), (F(h1) - F(h2)) / K);
	cmp('frustum, t by RK4', p.num('t_sec'), odeTime(function (h) { const s = al + be * h; return s * s; }, h1, h2, K));
	// prismoid volume of a frustum of a pyramid/cone between h2 and h1: h/3 (Ab + At + sqrt(Ab At))
	const A2 = Math.pow(al + be * h2, 2);
	const vol = (h1 - h2) / 3 * (A1 + A2 + Math.sqrt(A1 * A2)) / (FT * FT2);
	cmp('frustum, volume by the prismoid formula', p.num('vol'), vol);
	cmp('frustum, area at the end (ft2)', p.num('a_ending'), A2 / FT2);
}
// pond narrowing upward (A1 < A0)
{
	const A0 = 40000 * FT2, A1 = 10000 * FT2, h1 = 10 * FT, h2 = 0.5 * FT;
	const al = Math.sqrt(A0), be = (Math.sqrt(A1) - al) / h1;
	const p = runUS({ h1: 10, a1: 10000, h2: 0.5, a0: 40000, d: 6 });
	cmp('inverted frustum, t by RK4', p.num('t_sec'), odeTime(function (h) { const s = al + be * h; return s * s; }, h1, h2, K));
}

r.section('rectangular orifice and a centroid above zero elevation');
{
	// 12 in by 6 in; centroid at elevation 100 ft; water 110 to 102 ft: h1 = 10, h2 = 2 ft
	const A = 20000 * FT2, h1 = 10 * FT, h2 = 2 * FT;
	const Kr = 0.61 * (0.5 * FT) * (1 * FT) * Math.sqrt(2 * G);
	const p = runUS({ rect: true, h1: 110, a1: 20000, h2: 102, hz: 100, a0: 20000, d: 6, w: 12 });
	cmp('rectangular, t', p.num('t_sec'), 2 * A * (Math.sqrt(h1) - Math.sqrt(h2)) / Kr);
	cmp('rectangular, head h1 (ft)', p.num('h1'), 10);
}

r.section('same pond in US and in SI units');
{
	const u = runUS({ h1: 10, a1: 40000, h2: 0.5, a0: 10000, d: 6 });
	const s = runSI({ h1: 10 * FT, a1: 40000 * FT2, h2: 0.5 * FT, a0: 10000 * FT2, d: 6 * 25.4 });
	cmp('time agrees', s.num('t_sec'), u.num('t_sec'));
	cmp('volume agrees (m3 against ft3)', s.num('vol') * 35.31466672148859, u.num('vol'));
}

r.section('edge cases');
{
	const z = function (p, why) { r.report(['t_sec', 'vol', 'q_max', 'a_ending', 'h1'].every(function (n) { return p.num(n) === 0; }), why + ': refused, every result zero, no NaN', ''); };
	z(runUS({ h1: 10, a1: 40000, h2: 10, a0: 40000, d: 6 }), 'ending head equals starting head');
	z(runUS({ h1: 10, a1: 40000, h2: 0.2, a0: 40000, d: 6 }), 'ending head below the orifice crown (0.2 ft < 0.25 ft)');
	z(runUS({ h1: 10, a1: 40000, h2: 0, a0: 40000, d: 6 }), 'ending head at the orifice centroid');
	z(runUS({ h1: 10, a1: 40000, h2: 5, a0: 40000, d: 6, cd: 0 }), 'Cd 0');
	z(runUS({ h1: 0, a1: 40000, h2: 0, a0: 40000, d: 6 }), 'starting head 0');
	const ok = runUS({ h1: 10, a1: 40000, h2: 0.25, a0: 40000, d: 6 });
	r.report(ok.num('t_sec') > 0, 'ending head exactly at the crown (D/2) is accepted', `t ${ok.num('t_sec')}`);
}

r.section('Orifice Flow against the published Engineering Toolbox example (SI, free discharge)');
{
	// 0.1 m sharp-edged aperture, Cd 0.6, head 3 m, 1.5 m, 0.5 m above the centroid. Published to two figures.
	const o = loadCalculator('Orifice.php', { lang: 'es' });
	[[3, 0.037], [1.5, 0.026], [0.5, 0.015]].forEach(function (c) {
		shape(o, false);
		// centroid at 0 m: invert -0.05 m; tailwater below the invert
		o.units('si').set({ hwe: c[0], twe: -5, zinv: -0.05, d: 100, w: 100, cd: 0.6 }).run();
		const q = o.si('q');
		r.report(Math.abs(q - c[1]) / c[1] < 0.06, `h = ${c[0]} m: published ${c[1]} m3/s`, `page ${q.toFixed(5)}; published figure uses a rounded area 0.008`);
		r.report(Math.abs(q - 0.6 * Math.PI * 0.0025 * Math.sqrt(2 * G * c[0])) <= 5e-4, `h = ${c[0]} m: Cd A sqrt(2gh) written out (page prints 3 decimals)`, `page ${q}`);
	});
}

r.finish();
