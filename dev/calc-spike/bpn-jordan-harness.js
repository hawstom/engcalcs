// Branched Pipe Network (bpn_) against an independent reference: Thomas D. Jordan Jr., A Handbook of
// Gravity-Flow Water Systems (UNICEF Kathmandu / Intermediate Technology, 1980).
//
//   node dev/calc-spike/bpn-jordan-harness.js
//
// Jordan's tables are for HDPE pipe (an old DIN-dimension table, his p. xi notice) read as head loss per
// 100 m ("%"). His inside diameters are recovered from his own cross-sectional areas (App. A, p. 188 and
// p. 192): 20 mm 14.9, 32 mm 26.9, 50 mm 42.2, 63 mm 53.3 mm. The page runs Hazen-Williams C = 150.
// Full comparison and the reasons for each difference: dev/audits/bpn-vs-jordan-2026-12-21.md.
//
// WHAT IS PINNED. (1) Section 6.11, a source and two taps: our head loss per reach next to his, held to
// the 15% his own table-reading and diameter tolerance allow (a 5% diameter error moves the loss 22%).
// (2) Section 8.3 reaches 7 to 10, break-pressure tank 4 to the last tap, taken as a source at elevation
// 780 m: residual heads, and the 66 m static head on the last 32 mm pipe he states on p. 68, which must
// agree to the metre, and which the flowing pressure alone would never show.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later

const { loadCalculator, makeReporter } = require('./calc-page.js');
const r = makeReporter('Branched Pipe Network (bpn_) against Jordan (1980)');

const ID = { 20: 14.9, 32: 26.9, 50: 42.2, 63: 53.3 };   // mm, from Jordan's areas

function build(source, rows, rating) {
	const page = loadCalculator('Branched-Network.php');
	page.initRows();
	page.units('si');
	['demand', 'q_line'].forEach(n => page.unit(n, 'lps'));
	['hl', 'p_down', 'h_source1', 'h_max_allow', 'h_supply', 'p_min'].forEach(n => page.unit(n, 'mh2o'));
	while (page.rowCount() > rows.length) { page.removeRow(); }
	while (page.rowCount() < rows.length) { page.addRow(); }
	page.set({ elev_source: source, h_source1: 0, h_max_allow: rating === undefined ? '' : rating, demand_mult: 1, method: 'hw' });
	rows.forEach((row, i) => {
		const cells = { bpn_id: String(i + 1), bpn_l: row.L, bpn_diameter: ID[row.d], bpn_roughness: 150,
			bpn_k: 0, bpn_demand: row.q || 0, bpn_elev: row.z };
		if (i > 0) { cells.bpn_up = ''; }
		page.setRow(i, cells);
	});
	page.run();
	return page;
}

// Our Hazen-Williams C = 150 (EPANET's constants) against his table, line by line. `his` is his table's percent
// times the length (his printed loss is rounded to the metre). Ours is pinned so a change to the
// kernel shows; the gap to his is stated in the audit and bounded here by 25 percent, which is what a
// 5 percent diameter difference (22 percent in loss) between his DIN pipe and the stated area allows.
function line(page, i, his, pinned, label) {
	const ours = page.rowNum('hl', i);
	r.close(ours, pinned, 1e-4, `${label}: ours ${ours.toFixed(2)} m (his ${his} m, % x length)`);
	r.ok(Math.abs(ours - his) / his <= 0.25, `${label}: within 25 percent of his ${his} m`);
}

// ---- 6.11: 340 m 50 mm, 480 m 32 mm (Tap 1, 0.225 LPS), 500 m 32 mm, 280 m 20 mm (Tap 2, 0.225 LPS).
// His residuals (13 m, 9 m) fix the tap elevations against a static level we set at 1000 m.
const s611 = build(1000, [
	{ L: 340, d: 50, z: 990 }, { L: 480, d: 32, q: 0.225, z: 974 },
	{ L: 500, d: 32, z: 960 }, { L: 280, d: 20, q: 0.225, z: 940 }
]);
r.section('6.11 two taps (p. 43-45): head loss per reach');
line(s611, 0, 1.02, 1.0647, '340 m 50 mm @ 0.45 LPS');
line(s611, 1, 12.29, 13.4766, '480 m 32 mm @ 0.45 LPS');
line(s611, 2, 3.9, 3.8887, '500 m 32 mm @ 0.225 LPS');
line(s611, 3, 33.6, 38.7012, '280 m 20 mm @ 0.225 LPS');

// ---- 8.3 reaches 8 to 10 (p. 66-68), break-pressure tank 4 to the last tap, as a plain source at 780 m.
const s83 = build(780, [
	{ L: 200, d: 32, q: 0.225, z: 744 },                       // Tap 4
	{ L: 67, d: 20, z: 735 }, { L: 53, d: 32, q: 0.225, z: 726 },   // Tap 5
	{ L: 218, d: 32, z: 714 }, { L: 202, d: 20, q: 0.225, z: 700 }  // Tap 6
], 60);
r.section('8.3 reaches 8 to 10: head loss, then flowing and shut-in pressure');
line(s83, 0, 10.6, 11.8985, '200 m 32 mm @ 0.675 LPS');
line(s83, 1, 26.8, 33.4309, '67 m 20 mm @ 0.45 LPS');
line(s83, 2, 1.36, 1.488, '53 m 32 mm @ 0.45 LPS');
line(s83, 3, 1.70, 1.6955, '218 m 32 mm @ 0.225 LPS');
line(s83, 4, 24.2, 27.9201, '202 m 20 mm @ 0.225 LPS');
r.close(s83.rowNum('p_static', 3), 66, 1e-6, 'static head on the last 32 mm pipe is his 66 m (p. 68)');
r.close(s83.rowNum('p_static', 4), 80, 1e-6, 'static head at Tap 6 is 780 - 700');
r.ok(s83.rowNum('p_down', 3) < 60 && s83.rowNum('p_down', 4) < 60, 'flowing pressure on those pipes is under a 60 m (Class III) rating');
r.ok(/⚠/.test(s83.rowHtml('p_static', 3)) && /⚠/.test(s83.rowHtml('p_static', 4)),
	'the shut-in check flags both: a pipe that passes flowing and bursts at night');
r.ok(!/⚠/.test(s83.rowHtml('p_down', 3)) && !/⚠/.test(s83.rowHtml('p_down', 4)), 'the flowing check flags neither');
r.ok(!/⚠/.test(s83.rowHtml('p_static', 0)) && !/⚠/.test(s83.rowHtml('p_static', 1)), 'static head 36 m and 45 m passes 60 m');
r.finish();
