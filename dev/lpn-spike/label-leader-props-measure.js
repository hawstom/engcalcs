// LEADER PROPERTIES, MEASURED OFFLINE ON RAW VIEWS (ROADMAP Task 812, leader-shape.md). Reads the <scene>-<notch>.json files that
// label-leader-draw-measure.js writes with DRAW_RAW=<dir> and counts, per scene, the leaders that have each property:
//   xPipe      crosses a pipe that is not its own node's (or its own link)
//   xLeader    crosses another leader
//   xSym       passes within 5 px of another node's centre
//   alongPipe  runs within 3 px of a pipe over at least 40% of its length (reads as part of the pipe)
//   long3/long6 longer than 3 / 6 text rows;  steep: within 15 degrees of plumb;  flat: within 15 degrees of level
//   farEnd     ends more than 1.5 rows from the nearest point of its label's rows (anchored at a far corner)
//   back       leaves more than 60 degrees away from the direction to its label
//   avoidable  (of those with xPipe, xLeader or xSym) a leader to the same label's rows on a 15-degree ray (never level or plumb)
//              exists that has none of the three, and crosses no row of any label that holds a leader. Upper bound: a label with no
//              leader is not in the raw view, so a ray through one is not seen.
//   node dev/lpn-spike/label-leader-props-measure.js <rawdir> [maxLenPx]
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';
const fs = require('fs');
const path = require('path');
const dir = process.argv[2];
const SYM = 5;
function orient(p, q, r) { return (q.x - p.x) * (r.y - p.y) - (q.y - p.y) * (r.x - p.x); }
function cross(a, b, c, d) { return orient(c, d, a) * orient(c, d, b) < 0 && orient(a, b, c) * orient(a, b, d) < 0; }
function distPtSeg(p, a, b) { const dx = b.x - a.x, dy = b.y - a.y, l2 = dx * dx + dy * dy; let t = l2 ? ((p.x - a.x) * dx + (p.y - a.y) * dy) / l2 : 0; t = Math.max(0, Math.min(1, t)); return Math.hypot(p.x - a.x - t * dx, p.y - a.y - t * dy); }
function segBox(a, b, r) {
	let t0 = 0, t1 = 1; const dx = b.x - a.x, dy = b.y - a.y;
	for (const [p, q] of [[-dx, a.x - r.l], [dx, r.r - a.x], [-dy, a.y - r.t], [dy, r.b - a.y]]) {
		if (p === 0) { if (q < 0) { return null; } } else { const t = q / p; if (p < 0) { if (t > t1) { return null; } t0 = Math.max(t0, t); } else { if (t < t0) { return null; } t1 = Math.min(t1, t); } }
	}
	return t1 - t0 > 1e-9 ? [t0, t1] : null;
}
function faults(S, g, b, ignoreIdx) {
	const f = { xPipe: 0, xLeader: 0, xSym: 0 };
	S.leaders.forEach((h, j) => { if (j !== ignoreIdx && cross(g.a, b, h.a, h.b)) { f.xLeader = 1; } });
	S.nodes.forEach((n) => { if (g.own.node === n.id || Math.hypot(n.x - g.a.x, n.y - g.a.y) < 1.5) { return; } if (distPtSeg(n, g.a, b) < SYM) { f.xSym = 1; } });
	S.pipes.forEach((p) => {
		if (g.own.link === p.id) { return; }
		if (g.own.node !== undefined && (p.from === g.own.node || p.to === g.own.node)) { return; }
		if (cross(g.a, b, p.a, p.b)) { f.xPipe = 1; }
	});
	return f;
}
function alongPipe(S, g) {
	const len = Math.hypot(g.b.x - g.a.x, g.b.y - g.a.y); if (len < 6) { return false; }
	for (const p of S.pipes) {
		if (g.own.link === p.id) { continue; }
		let near = 0, N = 12;
		for (let i = 1; i <= N; i++) { const t = (i - 0.5) / N; if (distPtSeg({ x: g.a.x + t * (g.b.x - g.a.x), y: g.a.y + t * (g.b.y - g.a.y) }, p.a, p.b) < 3) { near++; } }
		if (near >= N * 0.4) { return true; }
	}
	return false;
}
const GRID = []; for (let d = 0; d < 360; d += 15) { if (d % 90 !== 0) { GRID.push(d * Math.PI / 180); } }
// First point where a ray from a meets one of the rows (the near edge), with that row's index.
function rayEnd(a, th, rows) {
	const b = { x: a.x + 4000 * Math.cos(th), y: a.y + 4000 * Math.sin(th) }; let best = null;
	rows.forEach((r) => { const h = segBox(a, b, r); if (h && (!best || h[0] < best.t)) { best = { t: h[0], x: a.x + h[0] * 4000 * Math.cos(th), y: a.y + h[0] * 4000 * Math.sin(th) }; } });
	return best;
}
function avoidable(S, g, i, maxLen) {
	if (!g.rows.length) { return false; }
	const origLen = Math.hypot(g.b.x - g.a.x, g.b.y - g.a.y);
	for (const th of GRID) {
		const e = rayEnd(g.a, th, g.rows); if (!e) { continue; }
		const len = Math.hypot(e.x - g.a.x, e.y - g.a.y);
		if (maxLen !== undefined && len > origLen + maxLen) { continue; }
		const f = faults(S, g, e, i); if (f.xPipe || f.xLeader || f.xSym) { continue; }
		let hit = false;
		S.leaders.forEach((h, j) => { if (!hit) { h.rows.forEach((r) => { if (segBox(g.a, { x: g.a.x + (e.x - g.a.x) * 0.999, y: g.a.y + (e.y - g.a.y) * 0.999 }, { l: r.l + 1, r: r.r - 1, t: r.t + 1, b: r.b - 1 })) { hit = true; } }); } });
		if (!hit) { return true; }
	}
	return false;
}
const maxLen = process.argv[3] === undefined ? undefined : +process.argv[3];
const files = fs.readdirSync(dir).filter((f) => /\.json$/.test(f)).sort((a, b) => { const m = (s) => s.match(/^(\w+)-(\d+)/); const x = m(a), y = m(b); return x[1] === y[1] ? x[2] - y[2] : (x[1] < y[1] ? -1 : 1); });
const KEYS = ['leaders', 'xPipe', 'xLeader', 'xSym', 'alongPipe', 'long3', 'long6', 'steep', 'flat', 'farEnd', 'back', 'avoid', 'avoidable'];
const tot = {}, per = {};
files.forEach((f) => {
	const m = f.match(/^(\w+)-(\d+)/), sc = m[1], S = JSON.parse(fs.readFileSync(path.join(dir, f), 'utf8'));
	const c = {}; KEYS.forEach((k) => { c[k] = 0; });
	S.leaders.forEach((g, i) => {
		c.leaders++;
		const fl = faults(S, g, g.b, i);
		const dx = g.b.x - g.a.x, dy = g.b.y - g.a.y, len = Math.hypot(dx, dy), ang = Math.abs(Math.atan2(dy, dx)) * 180 / Math.PI;
		const rh = g.rows.length ? g.rows[0].b - g.rows[0].t : 12;
		if (fl.xPipe) { c.xPipe++; } if (fl.xLeader) { c.xLeader++; } if (fl.xSym) { c.xSym++; }
		if (alongPipe(S, g)) { c.alongPipe++; }
		if (len > 3 * rh) { c.long3++; } if (len > 6 * rh) { c.long6++; }
		const fromH = Math.min(ang, 180 - ang);
		if (fromH > 75) { c.steep++; } if (fromH < 15) { c.flat++; }
		if (g.rows.length) {
			const near = Math.min(...g.rows.map((r) => Math.hypot(Math.max(r.l - g.a.x, 0, g.a.x - r.r), Math.max(r.t - g.a.y, 0, g.a.y - r.b))));
			if (len > near + 1.5 * rh) { c.farEnd++; }
			const cx = (Math.min(...g.rows.map((r) => r.l)) + Math.max(...g.rows.map((r) => r.r))) / 2, cy = (g.rows[0].t + g.rows[g.rows.length - 1].b) / 2;
			let d = Math.abs(Math.atan2(dy, dx) - Math.atan2(cy - g.a.y, cx - g.a.x)) * 180 / Math.PI; if (d > 180) { d = 360 - d; } if (d > 60) { c.back++; }
		}
		if (fl.xPipe || fl.xLeader || fl.xSym) { c.avoid++; if (avoidable(S, g, i, maxLen)) { c.avoidable++; } }
	});
	const key = sc + ' ' + m[2];
	per[key] = c;
	tot[sc] = tot[sc] || {}; KEYS.forEach((k) => { tot[sc][k] = (tot[sc][k] || 0) + c[k]; });
});
if (process.env.PROPS_VIEWS) { Object.keys(per).forEach((k) => console.log(k.padEnd(10), JSON.stringify(per[k]))); }
console.log('scene'.padEnd(8), KEYS.map((k) => k.padStart(9)).join(''));
Object.keys(tot).forEach((sc) => console.log(sc.padEnd(8), KEYS.map((k) => String(tot[sc][k]).padStart(9)).join('')));
