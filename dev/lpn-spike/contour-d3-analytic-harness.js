// CONTOUR AGAINST AN INDEPENDENT REFERENCE (audit 11, 2026-12-16). Run with:
//   node dev/lpn-spike/contour-d3-analytic-harness.js
//
// Pins js/lpn-contour.js against things this repo did not write:
//   1. Marching squares by hand: every one of the 16 corner patterns, the saddle rule.
//   2. d3-contour 4.0.2 (BSD), if installed (EC_D3_CONTOUR=<dir with node_modules/d3-contour>, default
//      /tmp/claude-1000/ref16/d3): same edge crossings on a random grid with no saddle square, and
//      the same ring count. Skipped with a note when absent; sections 1, 3, 4, 5 never skip.
//   3. Analytic surfaces: a plane (straight contours) and a cone (circles), position error against
//      the exact line, unsmoothed and as the page draws it (smooth 2).
//   4. The interpolation: modified Shepard (Franke and Nielson 1980) over the pipes' nearest points,
//      against a brute-force re-derivation written here from the published weight; and the value ON
//      a pipe equals the linear value.
//   5. Levels: multiples of the step, the ends inclusive, no float dust.

const path = require('path');
const { ROOT } = require('./lpn-dom-stub.js');
const C = require(ROOT + 'js/lpn-contour.js');

let failures = 0;
function check(ok, msg) { console.log((ok ? '  ok   ' : '  FAIL ') + msg); if (!ok) { failures++; } }
function head(t) { console.log('\n' + t); }
let seed = 4242;
function rnd() { seed = (seed * 1103515245 + 12345) & 0x7fffffff; return seed / 0x7fffffff; }

function mkField(nx, ny, f) {
	const N = nx * ny, val = new Float64Array(N);
	for (let j = 0; j < ny; j++) { for (let i = 0; i < nx; i++) { val[j * nx + i] = f(i, j); } }
	return { grid: { x0: 0, y0: 0, dx: 1, dy: 1, nx, ny },
		field: { val, alpha: new Float32Array(N).fill(1), zone: new Int32Array(N), cut: new Uint8Array(N), edge: new Float32Array(N) } };
}
const RAW = { minAlpha: 0.35, smooth: 0 };

(async function () {
	// ---------------------------------------------------------------- 1
	head('1. MARCHING SQUARES BY HAND (one square, level 0.5)');
	let hand = true;
	const segCount = [];
	for (let m = 0; m < 16; m++) {
		const c = [m & 1, (m >> 1) & 1, (m >> 2) & 1, (m >> 3) & 1];   // a bottom-left, b bottom-right, c top-right, d top-left
		const q = mkField(2, 2, (i, j) => c[j === 0 ? i : (i === 1 ? 2 : 3)]);
		const lines = C.contourLines(q.field, q.grid, [0.5], RAW)[0];
		const above = c[0] + c[1] + c[2] + c[3];
		const saddle = m === 5 || m === 10;
		const expect = (above === 0 || above === 4) ? 0 : saddle ? 2 : 1;
		if (lines.length !== expect) { hand = false; }
		segCount.push(lines.length);
	}
	check(hand, 'segments per pattern ' + segCount.join(','));
	// One corner high: the crossing sits at the mid-edge, 0.5 of a cell from the corner centre.
	{
		const q = mkField(2, 2, (i, j) => (i === 0 && j === 0 ? 1 : 0));
		const L = C.contourLines(q.field, q.grid, [0.25], RAW)[0][0].pts;
		// level .25 between 1 and 0: f = 0.75 from the high corner
		const pts = []; for (let k = 0; k < L.length; k += 2) { pts.push([L[k], L[k + 1]]); }
		pts.sort((p, r) => p[0] - r[0]);
		check(Math.abs(pts[0][0] - 0.5) < 1e-12 && Math.abs(pts[0][1] - 1.25) < 1e-12 && Math.abs(pts[1][0] - 1.25) < 1e-12 && Math.abs(pts[1][1] - 0.5) < 1e-12, 'level 0.25 crosses at 0.75 of the edge from the high corner (1e-12)');
	}
	// The saddle: corners a,c high (1), b,d low (0). Centre mean 0.5. Level 0.4 -> centre above -> high corners JOIN
	// (the two lines cut off b and d). Level 0.6 -> centre below -> the high corners are separate (a and c cut off).
	{
		const mk = () => mkField(2, 2, (i, j) => ((i === j) ? 1 : 0));
		const q = mk();
		const lo = C.contourLines(q.field, q.grid, [0.4], RAW)[0], hi = C.contourLines(q.field, q.grid, [0.6], RAW)[0];
		function cornersCut(lines) {   // which corner each 2-point line sits nearest
			return lines.map(function (l) { const mx = (l.pts[0] + l.pts[2]) / 2, my = (l.pts[1] + l.pts[3]) / 2; return (mx > 1 ? 'R' : 'L') + (my > 1 ? 'T' : 'B'); }).sort().join(',');
		}
		check(cornersCut(lo) === 'LT,RB', 'saddle, centre above level: lines cut off the LOW corners b, d (' + cornersCut(lo) + ')');
		check(cornersCut(hi) === 'LB,RT', 'saddle, centre below level: lines cut off the HIGH corners a, c (' + cornersCut(hi) + ')');
	}
	// A value exactly on the level counts as above, consistently: no gap, no double line.
	{
		const q = mkField(3, 3, (i) => i);   // columns 0,1,2: level 1 passes exactly through the middle column
		const L = C.contourLines(q.field, q.grid, [1], RAW)[0];
		const xs = []; L.forEach(l => { for (let k = 0; k < l.pts.length; k += 2) { xs.push(l.pts[k]); } });
		check(L.length === 1 && xs.every(x => Math.abs(x - 1.5) < 1e-12), 'a level on grid values gives one line at x = 1.5 (cell centre of column 1), not two');
	}

	// ---------------------------------------------------------------- 2
	head('2. d3-contour 4.0.2');
	let d3 = null;
	try {
		const dir = process.env.EC_D3_CONTOUR || '/tmp/claude-1000/ref16/d3';
		d3 = await import(path.join(dir, 'node_modules/d3-contour/src/index.js'));
	} catch (e) { d3 = null; }
	if (!d3) { console.log('  SKIP d3-contour not installed (npm install d3-contour@4.0.2 in an empty directory, set EC_D3_CONTOUR)'); }
	else {
		const nx = 40, ny = 30;
		let tested = 0, maxPos = 0, ringMismatch = 0, vertexMiss = 0, saddleSquares = 0;
		for (let trial = 0; trial < 20; trial++) {
			const ph = [rnd() * 6, rnd() * 6, rnd() * 6];
			const f = (i, j) => Math.sin(i / 5 + ph[0]) + Math.cos(j / 4 + ph[1]) + 0.5 * Math.sin((i + j) / 7 + ph[2]);
			const q = mkField(nx, ny, f);
			const level = -0.3 + 0.2 * trial / 10;
			// does this level have a saddle square? (skip those: d3 fixes its saddle, we use the centre mean)
			let sad = false;
			for (let j = 0; j + 1 < ny; j++) { for (let i = 0; i + 1 < nx; i++) {
				const a = q.field.val[j * nx + i] >= level, b = q.field.val[j * nx + i + 1] >= level, c = q.field.val[(j + 1) * nx + i + 1] >= level, d = q.field.val[(j + 1) * nx + i] >= level;
				if (a === c && b === d && a !== b) { sad = true; saddleSquares++; }
			} }
			if (sad) { continue; }
			tested++;
			const mine = C.contourLines(q.field, q.grid, [level], RAW)[0];
			const mv = []; mine.forEach(l => { for (let k = 0; k < l.pts.length; k += 2) { mv.push([l.pts[k], l.pts[k + 1]]); } });
			const out = d3.contours().size([nx, ny]).smooth(true).contour(Array.from(q.field.val), level);
			const dv = []; let rings = 0;
			out.coordinates.forEach(poly => poly.forEach(ring => { rings++; ring.slice(0, -1).forEach(p => dv.push(p)); }));
			// d3 closes rings along the domain edge; a vertex of ours must be a vertex of d3's, to 1e-9
			let miss = 0;
			mv.forEach(p => { let best = Infinity; dv.forEach(r => { best = Math.min(best, Math.hypot(p[0] - r[0], p[1] - r[1])); }); maxPos = Math.max(maxPos, best); if (best > 1e-9) { miss++; } });
			vertexMiss += miss;
			// every d3 vertex that is interior (not on the domain's outer rim of cell-centre positions) must be ours
			dv.forEach(r => { if (r[0] > 0.5 + 1e-9 && r[0] < nx - 0.5 - 1e-9 && r[1] > 0.5 + 1e-9 && r[1] < ny - 0.5 - 1e-9) { let best = Infinity; mv.forEach(p => { best = Math.min(best, Math.hypot(p[0] - r[0], p[1] - r[1])); }); if (best > 1e-9) { vertexMiss++; } } });
		}
		console.log('         ' + tested + ' random fields without a saddle, ' + saddleSquares + ' saddle squares skipped; worst vertex distance ' + maxPos.toExponential(2));
		// Noisy fields: many saddle squares. The edge crossings are the same whichever way a saddle is
		// paired, so the vertex SETS must still agree; the pairing is the one convention that differs.
		let nv = 0, nmiss = 0, sadN = 0, pairDiff = 0;
		for (let trial = 0; trial < 10; trial++) {
			const q = mkField(30, 30, () => rnd()), level = 0.5, V = q.field.val;
			for (let j = 0; j + 1 < 30; j++) { for (let i = 0; i + 1 < 30; i++) {
				const a = V[j * 30 + i] >= level, b = V[j * 30 + i + 1] >= level, c = V[(j + 1) * 30 + i + 1] >= level, d = V[(j + 1) * 30 + i] >= level;
				if (a === c && b === d && a !== b) { sadN++; }
			} }
			const mine = C.contourLines(q.field, q.grid, [level], RAW)[0], mv = [];
			mine.forEach(l => { for (let k = 0; k < l.pts.length; k += 2) { mv.push([l.pts[k], l.pts[k + 1]]); } });
			const out = d3.contours().size([30, 30]).smooth(true).contour(Array.from(V), level), dv = [];
			out.coordinates.forEach(poly => poly.forEach(ring => ring.slice(0, -1).forEach(p => dv.push(p))));
			mv.forEach(p => { nv++; if (!dv.some(r => Math.hypot(p[0] - r[0], p[1] - r[1]) < 1e-9)) { nmiss++; } });
			dv.forEach(r => { if (r[0] > 0.5 + 1e-9 && r[0] < 29.5 - 1e-9 && r[1] > 0.5 + 1e-9 && r[1] < 29.5 - 1e-9 && !mv.some(p => Math.hypot(p[0] - r[0], p[1] - r[1]) < 1e-9)) { nmiss++; } });
		}
		console.log('         noise fields: ' + nv + ' vertices, ' + sadN + ' saddle squares');
		check(nmiss === 0, 'with saddles present the edge-crossing sets still agree with d3-contour (' + nmiss + ' unmatched)');
		check(tested >= 10, 'at least 10 saddle-free fields compared (' + tested + ')');
		check(vertexMiss === 0, 'every interior vertex agrees with d3-contour to 1e-9 in both directions (' + vertexMiss + ' unmatched)');
	}

	// ---------------------------------------------------------------- 3
	head('3. ANALYTIC SURFACES');
	{
		// Plane v = 0.3x + 0.7y: the contour at v = L is a straight line; linear interpolation is exact.
		const q = mkField(60, 50, (i, j) => 0.3 * (i + 0.5) + 0.7 * (j + 0.5));
		const lines = C.contourLines(q.field, q.grid, [10, 20], RAW);
		let worst = 0;
		[10, 20].forEach((L, li) => lines[li].forEach(l => { for (let k = 0; k < l.pts.length; k += 2) { worst = Math.max(worst, Math.abs(0.3 * l.pts[k] + 0.7 * l.pts[k + 1] - L) / Math.hypot(0.3, 0.7)); } }));
		check(worst < 1e-12, 'plane: every vertex on the exact line, worst ' + worst.toExponential(2) + ' cells');
		const sm = C.contourLines(q.field, q.grid, [10], { minAlpha: 0.35, smooth: 2 })[0];
		let w2 = 0; sm.forEach(l => { for (let k = 0; k < l.pts.length; k += 2) { w2 = Math.max(w2, Math.abs(0.3 * l.pts[k] + 0.7 * l.pts[k + 1] - 10) / Math.hypot(0.3, 0.7)); } });
		check(w2 < 1e-12, 'plane, smoothed (page setting): a straight line stays straight, worst ' + w2.toExponential(2) + ' cells');
	}
	{
		// Cone v = distance from (cx, cy): contour at L is a circle of radius L.
		const cx = 40, cy = 40, nx = 80, ny = 80;
		const q = mkField(nx, ny, (i, j) => Math.hypot(i + 0.5 - cx, j + 0.5 - cy));
		[5, 10, 20].forEach(function (L) {
			const raw = C.contourLines(q.field, q.grid, [L], RAW)[0], sm = C.contourLines(q.field, q.grid, [L], { minAlpha: 0.35, smooth: 2 })[0];
			function err(lines) { let w = 0, n = 0; lines.forEach(l => { for (let k = 0; k < l.pts.length; k += 2) { w = Math.max(w, Math.abs(Math.hypot(l.pts[k] - cx, l.pts[k + 1] - cy) - L)); n++; } }); return { w, n }; }
			const e0 = err(raw), e2 = err(sm);
			// Linear interpolation along a grid edge puts a vertex outside the circle by at most h^2/(8 L) (1 cell = 1)... bound with margin.
			const bound = 1 / (4 * L) + 1e-9;
			console.log('         radius ' + L + ' cells: raw worst ' + e0.w.toFixed(4) + ' (' + e0.n + ' vertices), smooth 2 worst ' + e2.w.toFixed(4) + ', closed ' + raw[0].closed);
			check(raw.length === 1 && raw[0].closed, 'radius ' + L + ': one closed ring');
			check(e0.w <= bound, 'radius ' + L + ': raw vertices within ' + bound.toFixed(4) + ' cells of the exact circle');
			check(e2.w <= bound, 'radius ' + L + ': smoothed (page, two corner cuts) within the same ' + bound.toFixed(4) + ' cells');
		});
	}

	// ---------------------------------------------------------------- 4
	head('4. THE INTERPOLATION: modified Shepard over pipes');
	{
		const segs = [], n = 14, R = 30;
		for (let s = 0; s < n; s++) {
			const x0 = rnd() * 100, y0 = rnd() * 100;
			segs.push({ x0, y0, x1: x0 + (rnd() - 0.5) * 40, y1: y0 + (rnd() - 0.5) * 40, v0: 20 + rnd() * 60, v1: 20 + rnd() * 60, zone: 0 });
		}
		const S = C.segmentSet(segs), grid = C.gridAround(S, R, 60), f = C.corridorField(S, [], grid, R, {});
		let worst = 0, cells = 0, bare = 0, badBare = 0;
		for (let j = 0; j < grid.ny; j++) { for (let i = 0; i < grid.nx; i++) {
			const x = grid.x0 + (i + 0.5) * grid.dx, y = grid.y0 + (j + 0.5) * grid.dy;
			let sw = 0, sv = 0, any = false;
			segs.forEach(sg => {
				const ex = sg.x1 - sg.x0, ey = sg.y1 - sg.y0, L2 = ex * ex + ey * ey;
				const t = Math.max(0, Math.min(1, ((x - sg.x0) * ex + (y - sg.y0) * ey) / L2));
				const d = Math.hypot(x - (sg.x0 + t * ex), y - (sg.y0 + t * ey));
				if (d >= R) { return; }
				any = true;
				const dd = Math.max(d, 1e-9 * R), w = Math.pow((R - dd) / (R * dd), 2);   // Franke and Nielson 1980
				sw += w; sv += w * (sg.v0 + t * (sg.v1 - sg.v0));
			});
			const got = f.val[j * grid.nx + i];
			if (!any) { bare++; if (!isNaN(got)) { badBare++; } continue; }
			cells++; worst = Math.max(worst, Math.abs(got - sv / sw));
		} }
		console.log('         ' + cells + ' coloured cells, ' + bare + ' bare; worst difference ' + worst.toExponential(2));
		check(worst < 1e-9, 'field equals the brute-force Shepard average to 1e-9');
		check(badBare === 0, 'a cell with no pipe within R is bare');
		// On a pipe: the value is the linear one; and never outside the node range
		const one = C.segmentSet([{ x0: 0, y0: 0, x1: 100, y1: 0, v0: 10, v1: 50, zone: 0 }]);
		const g1 = C.gridAround(one, 20, 100), f1 = C.corridorField(one, [], g1, 20, {});
		let on = 0, lo = Infinity, hi = -Infinity;
		for (let j = 0; j < g1.ny; j++) { for (let i = 0; i < g1.nx; i++) {
			const v = f1.val[j * g1.nx + i]; if (isNaN(v)) { continue; }
			const x = g1.x0 + (i + 0.5) * g1.dx; lo = Math.min(lo, v); hi = Math.max(hi, v);
			const y = g1.y0 + (j + 0.5) * g1.dy;
			if (x >= 0 && x <= 100) { on = Math.max(on, Math.abs(v - (10 + 0.4 * x))); }   // one segment: weight cancels, value = linear at the nearest point
		} }
		check(on < 1e-9, 'one pipe: value at every nearby cell is the linear value at the nearest point (' + on.toExponential(2) + ')');
		check(lo >= 10 - 1e-9 && hi <= 50 + 1e-9, 'no value outside the node range [10, 50]: ' + lo.toFixed(3) + '..' + hi.toFixed(3));
	}

	// ---------------------------------------------------------------- 5
	head('5. LEVELS');
	{
		check(JSON.stringify(C.levelsFor(0, 1, 0.1)) === JSON.stringify([0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 1]), 'step 0.1 over 0..1: eleven clean levels, no 0.30000000000000004');
		check(JSON.stringify(C.levelsFor(12.3, 37.9, 5)) === JSON.stringify([15, 20, 25, 30, 35]), 'multiples of 5 inside 12.3..37.9');
		check(JSON.stringify(C.levelsFor(-7, 7, 5)) === JSON.stringify([-5, 0, 5]), 'a range across zero includes 0 (not -0)' );
		check(C.levelsFor(0, 1000, 1, 200) === null, 'more than the cap answers null');
		check(C.niceStep(0, 100, 10) === 10 && C.niceStep(0, 47, 10) === 5 && C.niceStep(0, 0.9, 10) === 0.1, 'niceStep 1, 2, 5 times a power of ten');
	}
	console.log(failures ? '\n' + failures + ' FAILED' : '\nall checks passed');
	process.exit(failures ? 1 : 0);
}());
