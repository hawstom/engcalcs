// Rock Chute Design (rc_) against published sources.
//
//   node dev/calc-spike/rc-published-harness.js
//
// Audit: dev/audits/rc-vs-published-2027-01-01.md. PINNED PUBLISHED VALUES:
//   NRCS Conservation Practice Standard 468, Lined Waterway or Outlet (ft), MOFOTG Transmittal 392,
//     March 2004, Criteria (Robinson, Rice & Kadavy): D50 = [q S^1.5 / 4.75e-3]^0.529 in inches for
//     2% to 10%, with q in ft3/s/ft, and z = [n q / (1.486 S^0.5)]^0.6.
//   NRCS NEH Part 654 Technical Supplement 14C (Aug 2007), "ARS rock chutes" and its two example
//     problems (mild slope S = 0.01, steep slope S = 0.06), and Figure TS14C-7 (the Rock Chute
//     Design spreadsheet screen, v4.01): chute n 0.054, rock chute thickness 2 D50 Fs.
// Printed values are compared at their printed precision. One printed value (TS14C steep-slope
// ARS D50 = 1.1 ft) is NOT reproduced by the equation and is pinned as a known difference.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later

const { loadCalculator, makeReporter } = require('./calc-page.js');
const r = makeReporter('Rock Chute Design against published sources');
const page = loadCalculator('Rock-Chute.php');
const FT = 0.3048;

// Drive the page in SI with a US input converted by the exact 0.3048; read results in US.
function runUS(S0, qft, extra) {
	extra = extra || {};
	page.units('si')
		.unit('rc_S0', 'grade').unit('rc_qt', 'm2ps').unit('rc_D50', 'mm').unit('rc_layer', 'mm')
		.unit('rc_crest_radius', 'm').unit('rc_crest_length', 'm').unit('rc_apron_length', 'm')
		.unit('rc_Vm', 'mps').unit('rc_qm', 'm2ps').unit('rc_qs', 'm2ps').unit('rc_d', 'm').unit('rc_Hp', 'm')
		.set({ rc_S0: S0, rc_qt: qft * FT * FT, rc_np: 0.45, rc_sg: 2.65, rc_SD: 1.30, rc_yn: '' }).run();
	return {
		Din: page.num('rc_D50') / 25.4, layerIn: page.num('rc_layer') / 25.4,
		n: page.num('rc_n_chute'), dft: page.num('rc_d') / FT, qsft: page.num('rc_qs') / (FT * FT),
		status: page.html('rc_eq_used')
	};
}

// ---- NRCS 468: the 2% to 10% equation, in its own units --------------------------------------
r.section('NRCS 468: D50 (in) = [q S^1.5 / 4.75e-3]^0.529, q in ft3/s/ft, 2% <= S <= 10%');
for (const [S, q] of [[0.02, 5], [0.03, 20], [0.05, 10], [0.06, 58.5], [0.08, 30], [0.0999, 40], [0.10 - 1e-4, 1]]) {
	const pub = Math.pow(q * Math.pow(S, 1.5) / 4.75e-3, 0.529);
	const s = runUS(S, q);
	// 4.75e-3 and 0.529 are printed to three figures; the page's SI constants convert to 4.7485e-3 and
	// 1/1.89 = 0.52910, so the two differ by under 0.1 percent.
	r.close(s.Din, pub, 1.5e-3, `S = ${S}, q = ${q} ft3/s/ft: D50 ${pub.toFixed(2)} in`, `page ${s.Din.toFixed(3)} in`);
}

r.section('NRCS 468: flow depth z = [n q / (1.486 S^0.5)]^0.6, with the page\'s own n and surface flow');
for (const [S, q] of [[0.03, 20], [0.06, 58.5], [0.08, 30]]) {
	const s = runUS(S, q);
	const z = Math.pow(s.n * s.qsft / (1.486 * Math.sqrt(S)), 0.6);
	// The page is SI (1.48592 in US), the book's 1.486: 0.006 percent in the base, 0.004 percent in z.
	// n and q_s print to four decimals, so allow their rounding as well.
	r.close(s.dft, z, 2e-3, `S = ${S}, q = ${q}: depth ${z.toFixed(3)} ft`, `page ${s.dft.toFixed(3)} ft`);
}

// ---- NEH 654 TS14C example problems ----------------------------------------------------------
r.section('NEH 654 TS14C example, mild slope: 40 ft wide, Q = 2,200 ft3/s, S = 0.01 -> ARS D50 = 3.6 in');
{
	const s = runUS(0.01, 2200 / 40);
	r.close(s.Din, 3.6, 0.02, 'D50 3.6 in (printed one decimal; the page 3.65, which the book truncated)', `page ${s.Din.toFixed(3)}`);
	r.ok(/⚠/.test(s.status), 'and the page warns that 1% is below the tested 2% (the book itself says the method is not advisable there)', s.status);
}

r.section('NEH 654 TS14C example, steep slope: 40 ft wide, Q = 2,340 ft3/s, S = 0.06 -> ARS D50 = 1.1 ft (printed)');
{
	const s = runUS(0.06, 2340 / 40);
	const eq468 = Math.pow(58.5 * Math.pow(0.06, 1.5) / 4.75e-3, 0.529);
	r.close(s.Din, eq468, 1.5e-3, `page equals the NRCS 468 equation at these inputs: ${eq468.toFixed(2)} in = ${(eq468 / 12).toFixed(2)} ft`, `page ${s.Din.toFixed(3)} in`);
	// KNOWN DIFFERENCE, not a page defect: the TS14C printed 1.1 ft does not follow from the
	// equation NRCS prints in 468 (1.30 ft). 1.1 ft needs q S^1.5 about 0.62, i.e. q about 42 ft3/s/ft,
	// not 58.5. Pinned so that any change is deliberate; see the audit.
	r.ok(Math.abs(s.Din / 12 - 1.1) / 1.1 > 0.15, 'the printed 1.1 ft is 15+ percent below what the equation gives (known difference, source side)',
		`page ${(s.Din / 12).toFixed(3)} ft against 1.1 ft`);
	r.ok(!/⚠/.test(s.status), 'a 6 percent slope is inside the validity range', s.status);
}

// ---- Figure TS14C-7, the Rock Chute Design spreadsheet screen ---------------------------------
r.section('TS14C Figure 7 spreadsheet screen: q_t = 13.65 cfs/ft, Fs = 1.20, D50 Fs = 16.2 in, n = 0.054, thickness 32.4 in');
{
	// The chute slope is not legible in the text layer of the figure; S = 0.20 is the slope at which the
	// printed D50 Fs / 1.2 = 13.5 in, n = 0.054 and thickness 2 x 16.2 = 32.4 in are all consistent,
	// so this pins three printed numbers to one inferred slope (an inference, stated in the audit).
	const s = runUS(0.20, 13.65);
	r.close(s.Din * 1.2, 16.2, 6e-3, 'D50 x Fs = 16.2 in', `page ${(s.Din * 1.2).toFixed(2)}`);
	r.close(s.n, 0.054, 8e-3, 'chute Manning n = 0.054', `page ${s.n}`);
	r.close(s.layerIn * 1.2, 32.4, 6e-3, 'rock chute thickness = 2 D50 Fs = 32.4 in', `page ${(s.layerIn * 1.2).toFixed(2)}`);
}

// ---- unit conversion of the constants: the two equations ---------------------------------------
r.section('the page\'s SI constants are the published ones in other units');
{
	// 9.76e-7 (q m2/s, D50 mm) is exactly NRCS 468's 4.75e-3 (q ft2/s, D50 in).
	const c = 1 / Math.pow(Math.pow(FT * FT / 9.76e-7, 1 / 1.89) / 25.4, 1.89);
	r.close(c, 4.75e-3, 1e-3, '9.76e-7 converts to 4.75e-3 (468), computed ' + c.toExponential(4));
}

r.finish();
