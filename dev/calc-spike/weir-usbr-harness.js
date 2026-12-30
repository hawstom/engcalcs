// Weir pages (ws_, wi_) against the U.S. Bureau of Reclamation Water Measurement Manual.
//
//   node dev/calc-spike/weir-usbr-harness.js
//
// Reference: USBR, Water Measurement Manual, 3rd ed., 2001 (public domain),
// https://www.usbr.gov/tsc/techreferences/mands/wmm/WMM_3rd_2001.pdf . Audit:
// dev/audits/weir-vs-usbr-2026-12-22.md.
//
// PINNED PUBLISHED VALUES (each run through the page's own pageCalculator):
//   Table A7-3 (Francis, standard suppressed rectangular weir, Q = 3.33 L h^1.5), ft3/s
//   Table A7-5 (Cipolletti, Q = 3.367 L h^1.5), ft3/s
//   Chapter 7 section 13(e), overshot gate example, Q = (1.115)(3.42)(6.497)(3.253)^1.5 = 145.3 ft3/s
//   Eq. 2-38, ideal broad-crested weir, coefficient sqrt(g)(2/3)^1.5 (3.087 US, 1.705 SI)
// The tables are printed to three figures, so each is compared at the printed precision.
// wi_ at a level crest must give the same discharge as ws_; stations may run either way.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later

const { loadCalculator, makeReporter } = require('./calc-page.js');
const r = makeReporter('Weir pages against USBR Water Measurement Manual');
const ws = loadCalculator('Weir-Flow-Simple.php');
const Q = function (l, h, cw) { ws.set({ l: l, h: h, cw: cw }).run(); return ws.num('q'); };
const FT = 0.3048;

function printed(got, want, dp, label) {
	// The page prints two decimals; a table value is good to its own printed digits.
	r.report(Math.abs(got - want) <= Math.max(0.005, 0.5 * Math.pow(10, -dp)) + 1e-9, label, `page ${got}, USBR ${want}`);
}

r.section('Table A7-3, Francis Cw = 3.33 (USBR p. A7-3), ft3/s');
[[1.0, 0.30, 0.547, 3], [1.0, 0.20, 0.298, 3], [5.0, 0.20, 1.49, 2], [5.0, 0.50, 5.89, 2],
 [3.0, 0.50, 3.53, 2], [5.0, 0.60, 7.74, 2], [5.0, 0.64, 8.52, 2], [2.0, 0.64, 3.41, 2], [1.5, 0.50, 1.77, 2]]
	.forEach(function (c) { printed(Q(c[0], c[1], 3.33), c[2], c[3], `L = ${c[0]} ft, h = ${c[1]} ft: ${c[2]}`); });

r.section('Table A7-5, Cipolletti Cw = 3.367, ft3/s');
[[5.0, 0.60, 7.82], [3.0, 0.60, 4.69], [2.0, 0.61, 3.21], [5.0, 0.62, 8.22], [4.0, 0.61, 6.42]]
	.forEach(function (c) { printed(Q(c[0], c[1], 3.367), c[2], 2, `L = ${c[0]} ft, h = ${c[1]} ft: ${c[2]}`); });

r.section('Chapter 7 overshot gate example, Q = Ca Ce Le he^1.5 = 145.3 ft3/s');
// Ca Ce = 1.115 x 3.42 = 3.8133; Le = 6.497 ft; he = 3.253 ft. The manual prints 145.3; the
// arithmetic of its own numbers is 145.35 (it truncates), so the bound is 0.1 ft3/s.
r.close(Q(6.497, 3.253, 1.115 * 3.42), 145.3, 0.1 / 145.3, 'the printed example, within its own rounding');

r.section('Eq. 2-38 ideal broad-crested coefficient, US and SI the same physical weir');
const G = ws.EngCalcs.G;
const cwUS = Math.sqrt(G / FT) * Math.pow(2 / 3, 1.5), cwSI = Math.sqrt(G) * Math.pow(2 / 3, 1.5);
r.close(cwUS, 3.087, 5e-4, 'ideal US coefficient is 3.087 ft^0.5/s');
r.close(cwSI, 1.705, 5e-4, 'ideal SI coefficient is 1.705 m^0.5/s');
[[20, 1.5], [60, 2.0], [100, 4]].forEach(function (c) {
	const qUS = Q(c[0], c[1], cwUS);
	const qSI = Q(c[0] * FT, c[1] * FT, cwSI) / (FT * FT * FT);
	r.close(qSI, qUS, (0.005 + 0.005 / (FT * FT * FT)) / qUS, `L = ${c[0]} ft, h = ${c[1]} ft: feet and metres agree`);
});
r.close(cwSI / cwUS, Math.sqrt(FT), 1e-12, 'the coefficient converts by sqrt(0.3048) = 0.552');

r.section('wi_: a level crest is ws_, and stations may run either way');
function wi(X, Z, hw, cw) {
	const p = loadCalculator('Weir-Flow-Irregular.php');
	p.initRows();
	while (p.rowCount() > X.length) { p.removeRow(); }
	while (p.rowCount() < X.length) { p.addRow(); }
	p.set({ hw: hw, cw: cw });
	X.forEach(function (x, i) { p.setRow(i, { station: x, elevation: Z[i] }); });
	p.run();
	return parseFloat(p.rowHtml('qc', X.length - 1));
}
printed(wi([0, 5], [0, 0], 0.64, 3.33), 8.52, 2, 'level 5 ft crest, h = 0.64 ft, Francis: Table A7-3 value 8.52');
printed(wi([5, 0], [0, 0], 0.64, 3.33), 8.52, 2, 'the same crest surveyed from the other bank (stations 5 then 0)');
printed(wi([0, 10], [0, 0.5], 1, 3), wi([10, 0], [0.5, 0], 1, 3), 2, 'a sloping crest and its mirror survey agree');
printed(wi([10, 0], [0, 0.5], 1, 3), wi([0, 10], [0.5, 0], 1, 3), 2, 'descending stations, sloping crest, other tilt');
printed(wi([0, 6.097], [0, 0], 0.46 * FT, 1.705 * 1.0), Q(6.097, 0.46 * FT, 1.705), 2, 'wi_ and ws_ agree in SI');

r.section('Default Cw: 3 in feet and seconds, 1.66 in metres and seconds (3 / sqrt(3.2808) = 1.656)');
['Weir-Flow-Simple.php', 'Weir-Flow-Irregular.php'].forEach(function (pg) {
	r.report(loadCalculator(pg).input('cw') === '3', pg + ' US default Cw is 3', 'got ' + loadCalculator(pg).input('cw'));
	r.report(loadCalculator(pg, { lang: 'es' }).input('cw') === '1.66', pg + ' SI default Cw is 1.66', 'got ' + loadCalculator(pg, { lang: 'es' }).input('cw'));
});
{
	// The same physical weir: 1 m by 1 m at the SI default, and 3.2808 ft by 3.2808 ft at the US default.
	const siQ = loadCalculator('Weir-Flow-Simple.php', { lang: 'es' }).run().num('q');
	const usQ = Q(1 / FT, 1 / FT, 3) * FT * FT * FT;
	r.report(Math.abs(siQ / usQ - 1) < 0.01, 'the two default coefficients describe the same weir within 1 percent', `SI ${siQ} m3/s, US ${usQ} m3/s`);
	r.report(siQ > 1.5 && siQ < 1.8, 'the SI default opens on a sensible flow (1 m, 1 m)', `${siQ} m3/s`);
}

r.finish();
