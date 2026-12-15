// Audit 10 (2026-12-14): js/lpn-georef.js against IOGP/OGP Guidance Note 7-2 (EPSG method 9621
// Similarity Transformation, 9624 Affine Parametric, 1024 Pseudo-Mercator), published numbers.
//
//   node dev/lpn-spike/georef-epsg-gn72-harness.js
//
// Reference: "Surveying and Positioning Guidance Note number 7, part 2, Coordinate Conversions and
// Transformations including Formulas", revised November 2009 (120 pp.), sections 1.3.3.2, 2.3.2.1,
// 2.3.2.3. dev/audits/georef-vs-epsg-gn72-2026-12-14.md has the method and what was not checked.
//
// EPSG's transform is plane to plane (metres to metres); the repo's maps a plane to lon/lat through
// a tangent plane. So the plane algebra is compared by turning the repo's lon/lat answer back into
// metres with the repo's own metersPerDegree, and metersPerDegree is checked separately against
// the document's rho and nu formulas and its Pseudo-Mercator scale factors h and k.
// EPSG theta is the BEARING of the source +y axis (clockwise); the repo's rotDeg is CCW-positive,
// so rotDeg = -theta.

const path = require('path');
const ROOT = path.join(__dirname, '..', '..');
global.window = global;
global.EngCalcs = {};
require(path.join(ROOT, 'js', 'lpn-georef.js'));
require(path.join(ROOT, 'js', 'lpn-crs.js'));
const E = global.EngCalcs;

let fails = 0;
function ok(label, pass, detail) {
	if (!pass) { fails++; }
	console.log((pass ? '  ok  ' : ' FAIL ') + label + (detail ? '   ' + detail : ''));
}
const DEG = Math.PI / 180;

// ---- 1. Similarity (9621), Tombak LNG Plant Grid example, section 2.3.2.3 -------------------
// X_TO 611267.2865, Y_TO 3046565.8255, M 0.9997728332, theta 315 deg; plant (20000, 10000) gives
// UTM 618336.748 E, 3067774.210 N, published to 1 mm.
{
	const XTO = 611267.2865, YTO = 3046565.8255, M = 0.9997728332, theta = 315;
	const lon0 = 51.5, lat0 = 26.0;       // any origin: only the plane offsets are compared
	const t = { anchor: { x: 0, y: 0 }, origin: { lon: lon0, lat: lat0 }, metersPerUnit: M, rotDeg: -theta };
	const mpd = E.lpnGeorefMetersPerDegree(lat0);
	const ll = E.lpnGeorefToLonLat(t, 20000, 10000);
	const east = (ll.lon - lon0) * mpd.lon, north = (ll.lat - lat0) * mpd.lat;
	ok('9621 forward: easting 618336.748', Math.abs(XTO + east - 618336.748) < 0.0006, (XTO + east).toFixed(4));
	ok('9621 forward: northing 3067774.210', Math.abs(YTO + north - 3067774.210) < 0.0006, (YTO + north).toFixed(4));
	// the document's intermediate terms: 14138.9230 and -7069.4615 (x terms), 4998.8642, 14996.5925
	ok('9621 forward: published terms +14138.9230 / -7069.4615',
		Math.abs(20000 * M * Math.cos(theta * DEG) - 14138.9230) < 1e-3 && Math.abs(10000 * M * Math.sin(theta * DEG) + 7069.4615) < 1e-3);
	// Reverse: UTM point to plant x, y = 20000.000, 10000.000. fromLonLat takes lon/lat, so build it
	// from the published UTM offsets through the same mpd.
	const pll = { lon: lon0 + (618336.748 - XTO) / mpd.lon, lat: lat0 + (3067774.210 - YTO) / mpd.lat };
	const back = E.lpnGeorefFromLonLat(t, pll.lon, pll.lat);
	ok('9621 reverse: plant x 20000.000', Math.abs(back.x - 20000) < 0.001, back.x.toFixed(4));
	ok('9621 reverse: plant y 10000.000', Math.abs(back.y - 10000) < 0.001, back.y.toFixed(4));
	// the document's own reverse formula (both axes) is the same algebra
	const dX = 618336.748 - XTO, dY = 3067774.210 - YTO, c = Math.cos(theta * DEG), s = Math.sin(theta * DEG);
	ok('9621 reverse formula agrees', Math.abs((dX * c - dY * s) / M - back.x) < 0.001 && Math.abs((dX * s + dY * c) / M - back.y) < 0.001);
	// a different anchor: same transform written about plant point (20000, 10000)
	const ta = { anchor: { x: 20000, y: 10000 }, origin: pll, metersPerUnit: M, rotDeg: -theta };
	const o = E.lpnGeorefToLonLat(ta, 20000, 10000);
	ok('anchor semantics: the anchor lands exactly on origin', Math.abs(o.lon - pll.lon) < 1e-12 && Math.abs(o.lat - pll.lat) < 1e-12);
	// Re-expressing a transform about a pivot moves the tangent plane to the pivot's latitude. The
	// east-west scale at distance d north of the old origin changes by tan(lat) d / R. Here the
	// pivot is 21.4 km of ground north, so plant (0,0) lands on the old origin only to that effect.
	const o0 = E.lpnGeorefToLonLat(ta, 0, 0), driftE = (o0.lon - lon0) * mpd.lon, driftN = (o0.lat - lat0) * mpd.lat,
		pivotNorth = (pll.lat - lat0) * mpd.lat, predicted = Math.tan(lat0 * DEG) * pivotNorth / 6371000 * Math.abs(M * (-20000 * Math.cos(-theta * DEG) + 10000 * Math.sin(-theta * DEG)));
	ok('rebase drift equals tan(lat) d/R times the east-west reach of plant (0,0) from the pivot, within 10%',
		Math.abs(Math.abs(driftE) - predicted) < 0.1 * predicted && Math.abs(driftN) < 1,
		'east ' + driftE.toFixed(2) + ' m, predicted ' + predicted.toFixed(2) + ' m, north ' + driftN.toFixed(3) + ' m');
	// two-point fit from the published pair recovers M and theta (rotDeg = -315 = +45)
	const b = E.lpnGeorefToLonLat(t, 20000, 10000);
	const fit = E.lpnGeorefFromTwoPoints({ x: 0, y: 0, lon: lon0, lat: lat0 }, { x: 20000, y: 10000, lon: b.lon, lat: b.lat });
	ok('fromTwoPoints recovers M to 1e-12', Math.abs(fit.metersPerUnit - M) < 1e-12, fit.metersPerUnit);
	ok('fromTwoPoints recovers rotDeg 45 (= -315)', Math.abs(fit.rotDeg - 45) < 1e-9, fit.rotDeg);
}

// ---- 2. Affine parametric (9624), section 2.3.2.1: the document gives no numeric example in ---
// this edition, so the similarity example is run as its special case A1 = B2, A2 = -B1 and the
// document's reverse coefficients are compared with the repo's inverse.
{
	const XTO = 611267.2865, YTO = 3046565.8255, M = 0.9997728332, th = 315 * DEG;
	const A0 = XTO, B0 = YTO, A1 = M * Math.cos(th), A2 = M * Math.sin(th), B1 = -M * Math.sin(th), B2 = M * Math.cos(th);
	const XT = A0 + A1 * 20000 + A2 * 10000, YT = B0 + B1 * 20000 + B2 * 10000;
	ok('9624 special case reproduces 618336.748 / 3067774.210', Math.abs(XT - 618336.748) < 6e-4 && Math.abs(YT - 3067774.210) < 6e-4);
	const D = A1 * B2 - A2 * B1, A0p = (A2 * B0 - B2 * A0) / D, B0p = (B1 * A0 - A1 * B0) / D,
		A1p = B2 / D, A2p = -A2 / D, B1p = -B1 / D, B2p = A1 / D;
	const xs = A0p + A1p * XT + A2p * YT, ys = B0p + B1p * XT + B2p * YT;
	ok('9624 reverse coefficients return 20000, 10000', Math.abs(xs - 20000) < 1e-6 && Math.abs(ys - 10000) < 1e-6);
	const lon0 = 51.5, lat0 = 26.0, mpd = E.lpnGeorefMetersPerDegree(lat0),
		t = { anchor: { x: 0, y: 0 }, origin: { lon: lon0, lat: lat0 }, metersPerUnit: M, rotDeg: -315 };
	let worst = 0;
	for (const p of [[20000, 10000], [-5000, 3000], [123.4, -987.6], [0, 0]]) {
		const ll = E.lpnGeorefToLonLat(t, p[0], p[1]);
		const e = (ll.lon - lon0) * mpd.lon, n = (ll.lat - lat0) * mpd.lat;
		worst = Math.max(worst, Math.abs(A1 * p[0] + A2 * p[1] - e), Math.abs(B1 * p[0] + B2 * p[1] - n));
	}
	ok('affine matrix [A1 A2; B1 B2] equals the repo plane map at 4 points', worst < 1e-6, 'worst ' + worst.toExponential(2) + ' m');
}

// ---- 3. Rotation convention against the document's matrix ------------------------------------
{
	const mk = rot => ({ anchor: { x: 0, y: 0 }, origin: { lon: 0, lat: 0 }, metersPerUnit: 1, rotDeg: rot });
	const mpd = E.lpnGeorefMetersPerDegree(0);
	const dir = (rot, x, y) => { const l = E.lpnGeorefToLonLat(mk(rot), x, y); return [l.lon * mpd.lon, l.lat * mpd.lat]; };
	let a = dir(0, 0, 100);
	ok('rotDeg 0: +y points north', Math.abs(a[0]) < 1e-6 && Math.abs(a[1] - 100) < 1e-6);
	a = dir(90, 0, 100);
	ok('rotDeg +90 (CCW): +y points WEST, as the doc comment says', Math.abs(a[0] + 100) < 1e-6 && Math.abs(a[1]) < 1e-6);
	a = dir(-90, 0, 100);
	ok('EPSG theta 90 = rotDeg -90: +y bearing 090, east (document: theta is the bearing of the source Y axis)', Math.abs(a[0] - 100) < 1e-6 && Math.abs(a[1]) < 1e-6);
	a = dir(0, 100, 0);
	ok('rotDeg 0: +x points east', Math.abs(a[0] - 100) < 1e-6 && Math.abs(a[1]) < 1e-6);
}

// ---- 4. metersPerDegree against the document's rho and nu (section 1.3.3.2) -----------------
{
	const a = 6378137, f = 1 / 298.2572236, e2 = f * (2 - f);
	let worst = 0;
	for (const lat of [0, 10, 26, 33, 45, 60, 70, 85]) {
		const s2 = Math.pow(Math.sin(lat * DEG), 2), rho = a * (1 - e2) / Math.pow(1 - e2 * s2, 1.5), nu = a / Math.sqrt(1 - e2 * s2);
		const m = E.lpnGeorefMetersPerDegree(lat);
		worst = Math.max(worst, Math.abs(m.lat / (rho * DEG) - 1), Math.abs(m.lon / (nu * Math.cos(lat * DEG) * DEG) - 1));
	}
	// the document prints 1/f = 298.2572236 (rounded); the code uses 298.257223563, so ~1e-9 relative
	ok('degree lengths equal rho, nu cos(lat) per radian to 3e-9 (8 latitudes)', worst < 3e-9, worst.toExponential(2));
	ok('equator: a * pi/180 = 111319.4908 m per degree of longitude', Math.abs(E.lpnGeorefMetersPerDegree(0).lon - 111319.4908) < 5e-5);
}

// ---- 5. Pseudo-Mercator (1024) example, section 1.3.3.2, and h, k through the repo -----------
{
	const lat = 24 + 22 / 60 + 54.433 / 3600, lon = -(100 + 20 / 60);
	const f = E.lpnCrsForward('3857', { lon: lon, lat: lat });
	ok('1024 forward E -11 169 055.58', Math.abs(f.x + 11169055.58) < 0.005, f.x.toFixed(4));
	ok('1024 forward N 2 800 000.00', Math.abs(f.y - 2800000.00) < 0.005, f.y.toFixed(4));
	const r = E.lpnCrsInverse('3857', { x: -11169055.58, y: 2800000.00 });
	ok('1024 reverse recovers lat/lon to 1e-7 deg (2 cm; rounded published inputs)', Math.abs(r.lat - lat) < 1e-7 && Math.abs(r.lon - lon) < 1e-7,
		(r.lat - lat).toExponential(2) + ' ' + (r.lon - lon).toExponential(2));
	// h, k: Mercator metres per ground metre, from the repo's forward and the repo's mpd
	const d = 1e-6, mpd = E.lpnGeorefMetersPerDegree(lat),
		fN = E.lpnCrsForward('3857', { lon: lon, lat: lat + d }), fS = E.lpnCrsForward('3857', { lon: lon, lat: lat - d }),
		fE = E.lpnCrsForward('3857', { lon: lon + d, lat: lat }), fW = E.lpnCrsForward('3857', { lon: lon - d, lat: lat });
	const h = (fN.y - fS.y) / (2 * d * mpd.lat), k = (fE.x - fW.x) / (2 * d * mpd.lon);
	ok('h = 1.1034264 (meridian scale), published 7 decimals', Math.abs(h - 1.1034264) < 6e-8, h.toFixed(8));
	ok('k = 1.0972914 (parallel scale), published 7 decimals', Math.abs(k - 1.0972914) < 6e-8, k.toFixed(8));
	const om = 2 * Math.asin(Math.abs(h - k) / (h + k)) / DEG * 3600;
	ok('omega = 0 deg 19 min 10.01 s (1150.01 s)', Math.abs(om - 1150.01) < 0.02, om.toFixed(3) + ' s');
}

// ---- 6. Round trip, forward then inverse, and the unwrapped delta ----------------------------
{
	let worst = 0;
	for (const lat of [0, 33, 60, 75]) {
		for (const rot of [0, 37, -315, 180]) {
			const t = { anchor: { x: 1234, y: -567 }, origin: { lon: -112, lat: lat }, metersPerUnit: 0.3048, rotDeg: rot };
			for (const p of [[1234, -567], [50000, 40000], [-80000, 25000], [3, 4]]) {
				const q = E.lpnGeorefFromLonLat(t, E.lpnGeorefToLonLat(t, p[0], p[1]).lon, E.lpnGeorefToLonLat(t, p[0], p[1]).lat);
				worst = Math.max(worst, Math.hypot(q.x - p[0], q.y - p[1]) * 0.3048);
			}
		}
	}
	ok('round trip over lat 0..75, 4 rotations, points to 30 km: worst < 1e-8 m', worst < 1e-8, worst.toExponential(2) + ' m');
}

console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
process.exit(fails ? 1 : 0);
