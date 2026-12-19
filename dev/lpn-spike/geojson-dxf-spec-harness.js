// AUDIT 12: the GeoJSON and DXF exports against RFC 7946 and the Autodesk DXF Reference
// (dev/audits/geojson-dxf-vs-rfc7946-dxf-2026-12-19.md). Run with:
//   node dev/lpn-spike/geojson-dxf-spec-harness.js
//
// Every assertion is a clause of the reference, written here from the clause and not from the
// writers (js/lpn-geojson.js, js/lpn-dxf.js):
//   RFC 7946 sections 2, 3.1.1, 3.1.2, 3.1.4, 3.1.6, 3.2, 3.3, 4, 12 and RFC 8259 section 8.1.
//   DXF Reference (AutoCAD 2000, AC1015): group-code pairs, HEADER/CLASSES/TABLES/BLOCKS/ENTITIES/
//   OBJECTS, table counts (group 70), LWPOLYLINE 90/70/10/20, INSERT 66 + ATTRIB + SEQEND, symbol-
//   table names, $INSUNITS codes, string limits.
// Independent validators run when installed (the section says NOT RUN when they are not):
//   EC_GJ_REF   a folder holding node_modules/@mapbox/geojsonhint and @placemarkio/check-geojson
//               (default /tmp/claude-1000/ref19/npm)
//   EC_EZDXF_PYTHON, else ~/venvs/ezdxf/bin/python: ezdxf's recover + audit, and its reading of
//               what the file says (the second, independent reader of the DXF).
'use strict';
const fs = require('fs');
const path = require('path');
const os = require('os');
const { spawnSync } = require('child_process');
const stub = require('./lpn-dom-stub.js');
const { ROOT, setUnitSet, loadLoopedNetwork } = stub;

global.window.EngCalcs = global.EngCalcs;
require(path.join(ROOT, 'js', 'lpn-inp.js'));
require(path.join(ROOT, 'js', 'lpn-geojson.js'));
require(path.join(ROOT, 'js', 'lpn-crs.js'));
require(path.join(ROOT, 'js', 'lpn-dxf.js'));
const proj4 = global.window.proj4 = require(path.join(ROOT, 'js', 'vendor', 'proj4.js'));
const DEFS = JSON.parse(fs.readFileSync(path.join(ROOT, 'js', 'data', 'epsg-proj4.json'), 'utf8'));
global.fetch = () => Promise.resolve({ ok: true, status: 200, json: () => Promise.resolve(DEFS) });

let checks = 0, fails = 0;
function ok(label, cond, detail) {
	checks++;
	if (!cond) { fails++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + label + (cond || detail === undefined ? '' : '   -- ' + detail));
}
function note(label) { console.log('  NOT RUN ' + label); }
const clone = (o) => JSON.parse(JSON.stringify(o));
const EX = (f) => JSON.parse(fs.readFileSync(path.join(ROOT, 'dev/water-network-examples', f), 'utf8'));
const WORLD = () => EX('latlon-originals/Net3-Novato-CA-World.lwn');

// ---- RFC 7946, from the clauses ---------------------------------------------------------------
function signedArea(ring) {   // positive = counterclockwise with x east, y north
	let a = 0;
	for (let i = 0; i + 1 < ring.length; i++) { a += ring[i][0] * ring[i + 1][1] - ring[i + 1][0] * ring[i][1]; }
	return a / 2;
}
function rfc7946(text) {
	const errs = [];
	if (/^\uFEFF/.test(text)) { errs.push('a byte order mark (RFC 8259 8.1: MUST NOT be added)'); }
	let g;
	try { g = JSON.parse(text); } catch (e) { return ['not JSON: ' + e.message]; }
	if (g.type !== 'FeatureCollection' || !Array.isArray(g.features)) { return ['3.3: not a FeatureCollection with a features array']; }
	if ('crs' in g) { errs.push('4: crs member'); }
	const pos = (p, w) => {
		if (!Array.isArray(p) || p.length < 2 || p.length > 3 || !p.every((v) => typeof v === 'number' && isFinite(v))) { errs.push('3.1.1 ' + w + ': bad position'); return; }
		if (Math.abs(p[0]) > 180 || Math.abs(p[1]) > 90) { errs.push('4 ' + w + ': ' + p[0] + ',' + p[1] + ' is not lon,lat'); }
	};
	g.features.forEach((f, i) => {
		const w = 'feature ' + i;
		if (f.type !== 'Feature' || !('geometry' in f) || !('properties' in f)) { errs.push('3.2 ' + w); return; }
		if ('id' in f && typeof f.id !== 'string' && typeof f.id !== 'number') { errs.push('3.2 ' + w + ': id'); }
		if (f.properties !== null && (typeof f.properties !== 'object' || Array.isArray(f.properties))) { errs.push('3.2 ' + w + ': properties'); }
		const geo = f.geometry;
		if (geo === null) { return; }
		if (geo.type === 'Point') { pos(geo.coordinates, w); }
		else if (geo.type === 'LineString') {
			if (!Array.isArray(geo.coordinates) || geo.coordinates.length < 2) { errs.push('3.1.4 ' + w + ': two positions'); } else { geo.coordinates.forEach((p, k) => pos(p, w + '[' + k + ']')); }
		} else if (geo.type === 'Polygon') {
			geo.coordinates.forEach((ring, r) => {
				if (ring.length < 4) { errs.push('3.1.6 ' + w + ': ring has ' + ring.length + ' positions'); return; }
				ring.forEach((p, k) => pos(p, w + '[' + r + '][' + k + ']'));
				const a = ring[0], b = ring[ring.length - 1];
				if (a[0] !== b[0] || a[1] !== b[1]) { errs.push('3.1.6 ' + w + ': ring not closed'); }
				const ar = signedArea(ring);
				if (r === 0 && ar < 0) { errs.push('3.1.6 ' + w + ': exterior ring clockwise'); }
				if (r > 0 && ar > 0) { errs.push('3.1.6 ' + w + ': interior ring counterclockwise'); }
			});
		} else { errs.push(w + ': geometry ' + geo.type); }
	});
	return errs;
}

// ---- 1. GeoJSON: shipped examples ---------------------------------------------------------------
async function geojsonPart() {
	console.log('\n1. GeoJSON from the shipped examples, against RFC 7946');
	await new Promise((r) => global.EngCalcs.lpnCrsLoad(r));
	const E = global.EngCalcs;
	const world = WORLD();
	let out = E.lpnExportGeoJson(world, {});
	ok('Net3 on the world exports', out.ok);
	ok('3.3, 3.2, 3.1: a FeatureCollection of Features, Points and LineStrings, no crs, valid positions', rfc7946(out.text).length === 0, rfc7946(out.text).join('; '));
	ok('2: UTF-8, no byte order mark, one JSON text', !/^\uFEFF/.test(out.text) && JSON.parse(out.text).type === 'FeatureCollection');
	let g = JSON.parse(out.text);
	ok('3.1.1: longitude first (Novato is near -122, 38)', g.features.every((f) => (f.geometry.type === 'Point' ? [f.geometry.coordinates] : f.geometry.coordinates).every((p) => p[0] < -100 && p[1] > 30)));
	ok('3.1.1: positions are the project\'s own stored numbers, exactly', world.nodes.every((n) => {
		const f = g.features.find((x) => x.properties.node_type && x.properties.name === String(n.id));
		return f && f.geometry.coordinates[0] === n.x && f.geometry.coordinates[1] === n.y;
	}));
	const bent = clone(world);
	bent.links[0].verts = [{ x: world.nodes[0].x + 0.001, y: world.nodes[0].y + 0.002 }, { x: world.nodes[0].x + 0.003, y: world.nodes[0].y + 0.001 }];
	const gb = JSON.parse(E.lpnExportGeoJson(bent, {}).text);
	const fb = gb.features.find((x) => x.properties.link_type && x.properties.name === String(bent.links[0].id)).geometry.coordinates;
	ok('3.1.4: a pipe with bends is a LineString of node, vertices, node, in order', fb.length === 4 && fb[1][0] === bent.links[0].verts[0].x && fb[2][1] === bent.links[0].verts[1].y, JSON.stringify(fb));
	ok('3.1.1: no position beyond three elements, none non-finite', g.features.every((f) => rfc7946(JSON.stringify({ type: 'FeatureCollection', features: [f] })).length === 0));

	// independent validators
	const ref = process.env.EC_GJ_REF || '/tmp/claude-1000/ref19/npm';
	let hint = null, chk = null;
	try { hint = require(path.join(ref, 'node_modules/@mapbox/geojsonhint')); chk = require(path.join(ref, 'node_modules/@placemarkio/check-geojson')); } catch (e) { /* absent */ }
	const feed = [['Net3 world', out.text]];
	if (hint) {
		feed.forEach(([n, t]) => {
			const h = hint.hint(t);
			ok(n + ': @mapbox/geojsonhint (RFC 7946 rules, right-hand rule) reports nothing', h.length === 0, JSON.stringify(h.slice(0, 3)));
			let cm = ''; try { chk.check(t); } catch (e) { cm = e.message; }
			ok(n + ': @placemarkio/check-geojson accepts it', cm === '', cm);
		});
	} else { note('geojsonhint and check-geojson (npm install @mapbox/geojsonhint @placemarkio/check-geojson into EC_GJ_REF)'); }

	// a projected project (State Plane Texas North Central, US survey feet)
	const com = EX('Community-well-tank.lwn');
	const o2 = E.lpnExportGeoJson(com, {});
	ok('a projected project (EPSG:2276) exports', o2.ok, o2.error);
	const g2 = JSON.parse(o2.text);
	ok('4: the projected export is lon,lat and valid RFC 7946', rfc7946(o2.text).length === 0, rfc7946(o2.text).join('; '));
	ok('4: Munday, Texas lands at about 99.6 W, 33.4 N (not swapped, not in feet)', g2.features.every((f) => f.geometry.type !== 'Point' || (Math.abs(f.geometry.coordinates[0] + 99.6) < 0.2 && Math.abs(f.geometry.coordinates[1] - 33.4) < 0.2)));
	const fw = com.nodes[0], fp = g2.features.find((f) => f.properties.name === String(fw.id));
	const back = proj4('EPSG:4326', DEFS.defs['2276'], fp.geometry.coordinates);
	ok('...and projecting it back gives the file\'s easting and northing to a millimetre', Math.abs(back[0] * 0.3048006096 - (fw.x + com.origin.x) * 0.3048006096) < 1e-3 && Math.abs(back[1] - (fw.y + com.origin.y)) * 0.3048006096 < 1e-3, back.join(',') + ' vs ' + (fw.x + com.origin.x) + ',' + (fw.y + com.origin.y));
	ok('4: the file states the conversion (no datum shift for NAD83)', /no datum shift/.test(JSON.parse(o2.text).lwn.coordinates));
	if (hint) { ok('projected export: geojsonhint reports nothing', hint.hint(o2.text).length === 0); }

	// the datum statement must be true (the defect this audit found)
	const nad27 = clone(com); nad27.project.crs = 'EPSG:32039';
	const o3 = E.lpnExportGeoJson(nad27, {});
	const wgs = proj4(DEFS.defs['32039'], 'EPSG:4326', [nad27.nodes[0].x + nad27.origin.x, nad27.nodes[0].y + nad27.origin.y]);
	const nos = proj4(DEFS.defs['32039'].replace(/\+towgs84=\S+ /, ''), 'EPSG:4326', [nad27.nodes[0].x + nad27.origin.x, nad27.nodes[0].y + nad27.origin.y]);
	const shiftM = Math.hypot((wgs[0] - nos[0]) * 93000, (wgs[1] - nos[1]) * 111000);
	ok('NAD27 State Plane: proj4 does shift the datum (metres)', shiftM > 20, shiftM.toFixed(1));
	ok('...so lwn.coordinates must not say "no datum shift", and says the shift is applied',
		o3.ok && !/no datum shift/.test(JSON.parse(o3.text).lwn.coordinates) && /applies the datum shift/.test(JSON.parse(o3.text).lwn.coordinates), o3.ok && JSON.parse(o3.text).lwn.coordinates);
	ok('EPSG:3857 and a zero-shift NAD83 system are reported as not shifted, an unknown code as null',
		E.lpnCrsDatumShifted('EPSG:3857') === false && E.lpnCrsDatumShifted('EPSG:2276') === false && E.lpnCrsDatumShifted('EPSG:32039') === true && E.lpnCrsDatumShifted('EPSG:999999') === null);

	// Web Mercator, independent formula
	const wm = clone(world); wm.project = { name: 'wm', crs: 'EPSG:3857' };
	const R = 6378137;
	wm.nodes.forEach((n, i) => { n.x = -13600000 + i * 100.5; n.y = 4600000 + i * 33.25; });
	wm.origin = { x: 0, y: 0 };
	const o4 = E.lpnExportGeoJson(wm, {});
	const g4 = JSON.parse(o4.text);
	const f4 = g4.features.filter((f) => f.properties.node_type);
	ok('EPSG:3857: lon = x / R, lat = 2 atan(exp(y / R)) - 90 degrees, to 1e-9', wm.nodes.every((n) => {
		const c = f4.find((f) => f.properties.name === String(n.id)).geometry.coordinates;
		return Math.abs(c[0] - n.x / R * 180 / Math.PI) < 1e-9 && Math.abs(c[1] - (2 * Math.atan(Math.exp(n.y / R)) - Math.PI / 2) * 180 / Math.PI) < 1e-9;
	}));

	// a local grid project is refused rather than written with a made-up system
	ok('a local grid project (Net1) is refused as `local`, nothing written', (() => { const r = E.lpnExportGeoJson(EX('Net1.lwn'), {}); return r.ok === false && r.error === 'local' && r.text === undefined; })());

	// shapes: right-hand rule, closed ring, both windings
	const sh = clone(world);
	const sq = [[-122.6, 38.1], [-122.6, 38.2], [-122.5, 38.2], [-122.5, 38.1]];   // clockwise
	sh.shapes = [
		{ id: 'CW', closed: true, pts: sq.map(([x, y]) => ({ x, y })) },
		{ id: 'CCW', closed: true, pts: sq.slice().reverse().map(([x, y]) => ({ x, y })) },
		{ id: 'LINE', closed: false, pts: sq.slice(0, 3).map(([x, y]) => ({ x, y })) },
		{ id: 'DOT', closed: false, pts: [{ x: -122.55, y: 38.15 }] }
	];
	const o5 = E.lpnExportGeoJson(sh, {});
	const g5 = JSON.parse(o5.text);
	ok('3.1.6: a clockwise and a counterclockwise Shape both leave as counterclockwise, closed rings', rfc7946(o5.text).length === 0 &&
		['CW', 'CCW'].every((id) => { const f = g5.features.find((x) => x.properties.name === id); return f.geometry.type === 'Polygon' && signedArea(f.geometry.coordinates[0]) > 0 && f.geometry.coordinates[0].length === 5; }), rfc7946(o5.text).join('; '));
	ok('an open Shape is a LineString and a single point a Point', g5.features.find((x) => x.properties.name === 'LINE').geometry.type === 'LineString' && g5.features.find((x) => x.properties.name === 'DOT').geometry.type === 'Point');
	if (hint) { ok('Shapes: geojsonhint reports nothing (right-hand rule)', hint.hint(o5.text).length === 0, JSON.stringify(hint.hint(o5.text).slice(0, 2))); }

	// identifiers with spaces, quotes, backslash, newline and non-ASCII
	const odd = clone(world);
	const OD = 'J \u00e9 \u4e2d\u6587 "q" \\ \n\t \ud83d\ude00';
	odd.nodes[0].id = OD;
	odd.links.forEach((l) => { if (l.from === world.nodes[0].id) { l.from = OD; } if (l.to === world.nodes[0].id) { l.to = OD; } });
	const o6 = E.lpnExportGeoJson(odd, {});
	const g6 = JSON.parse(o6.text);
	ok('IDs with spaces, quotes, backslash, newline, CJK and an emoji survive a JSON round trip, and valid RFC 8259 text', o6.ok && g6.features.some((f) => f.properties.name === OD) && g6.features.some((f) => f.properties.start_node_name === OD || f.properties.end_node_name === OD));
	ok('...and the UTF-8 bytes decode back to the same text', Buffer.from(o6.text, 'utf8').toString('utf8') === o6.text);

	// round trip through the importer
	const scan = E.lpnGeoJsonNetScan(out.text);
	ok('our own file is recognised on import', scan.ok !== false && scan.ours === true, JSON.stringify(scan).slice(0, 120));
	if (scan.ours) {
		const b = E.lpnGeoJsonNetBuild(scan, {});
		ok('import returns every node and link, ids and positions as written',
			b.ok && b.nodes.length === world.nodes.length && b.links.length === world.links.length &&
			world.nodes.every((n) => { const m = b.nodes.find((x) => String(x.id) === String(n.id)); return m && m.x === n.x && m.y === n.y; }));
		ok('...with every pipe bend back', world.links.every((l) => { const m = b.links.find((x) => String(x.id) === String(l.id)); return m && (m.verts || []).length === (l.verts || []).length; }));
	}
}

// ---- 2. DXF ------------------------------------------------------------------------------------
// A reader of the DXF Reference's own grammar: pairs of lines, a group code (an integer) and a value.
function readDxf(text) {
	const lines = text.split('\r\n');
	const errs = [];
	if (lines.pop() !== '') { errs.push('the file does not end in a line break'); }
	if (lines.length % 2) { errs.push('an odd number of lines'); }
	const pairs = [];
	for (let i = 0; i + 1 < lines.length; i += 2) {
		if (!/^\s*\d+$/.test(lines[i])) { errs.push('line ' + (i + 1) + ': group code ' + JSON.stringify(lines[i])); }
		pairs.push([parseInt(lines[i], 10), lines[i + 1]]);
	}
	const sec = {}, order = [];
	let cur = null, ent = null, hv = null; const header = {};
	for (const [c, v] of pairs) {
		if (c === 0 && v === 'SECTION') { cur = { name: null, ents: [] }; continue; }
		if (cur && cur.name === null && c === 2) { cur.name = v; sec[v] = cur.ents; order.push(v); continue; }
		if (c === 0 && v === 'ENDSEC') { cur = null; ent = null; continue; }
		if (c === 0 && v === 'EOF') { order.push('EOF'); continue; }
		if (!cur) { errs.push('a pair outside any section: ' + c + ' ' + v); continue; }
		if (cur.name === 'HEADER') { if (c === 9) { hv = v; header[hv] = []; } else if (hv) { header[hv].push([c, v]); } continue; }
		if (c === 0) { ent = { type: v, codes: [] }; cur.ents.push(ent); continue; }
		if (ent) { ent.codes.push([c, v]); }
	}
	return { pairs, sec, order, header, errs };
}
const g1 = (e, c) => { const p = e.codes.find((x) => x[0] === c); return p ? p[1] : undefined; };
const gA = (e, c) => e.codes.filter((x) => x[0] === c).map((x) => x[1]);
const FLOAT = /^-?\d+(\.\d+)?(E[+-]?\d+)?$/;

function dxfSpec(label, text, expect) {
	const d = readDxf(text);
	ok(label + ': pairs are (integer group code, value) lines, CRLF, ending in a line break', d.errs.length === 0, d.errs.slice(0, 3).join('; '));
	ok(label + ': sections in the Reference\'s order, then EOF last', JSON.stringify(d.order) === JSON.stringify(['HEADER', 'CLASSES', 'TABLES', 'BLOCKS', 'ENTITIES', 'OBJECTS', 'EOF']), d.order.join(','));
	ok(label + ': the last pair is 0 / EOF', d.pairs[d.pairs.length - 1][0] === 0 && d.pairs[d.pairs.length - 1][1] === 'EOF');
	ok(label + ': HEADER carries $ACADVER AC1015 and $HANDSEED', d.header.$ACADVER && d.header.$ACADVER[0][1] === 'AC1015' && !!d.header.$HANDSEED);
	if (expect && expect.insunits !== undefined) {
		ok(label + ': $INSUNITS ' + expect.insunits + ' (HEADER code table)', parseInt(d.header.$INSUNITS[0][1], 10) === expect.insunits, d.header.$INSUNITS[0][1]);
		ok(label + ': $MEASUREMENT ' + expect.measurement, parseInt(d.header.$MEASUREMENT[0][1], 10) === expect.measurement);
	}
	// every real-number group is a number a reader can parse, in the Reference's float form
	const FLOATS = new Set([10, 20, 30, 11, 21, 31, 12, 22, 14, 24, 15, 25, 40, 41, 42, 43, 50]);
	const badNums = [];
	['TABLES', 'BLOCKS', 'ENTITIES'].forEach((s) => d.sec[s].forEach((e) => e.codes.forEach(([c, v]) => { if (FLOATS.has(c) && !FLOAT.test(v)) { badNums.push(s + ' ' + e.type + ' ' + c + '=' + v); } })));
	ok(label + ': every coordinate and size is a plain decimal or E-notation number', badNums.length === 0, badNums.slice(0, 3).join('; '));
	// TABLE counts (group 70 on the TABLE) equal the records that follow
	const tables = d.sec.TABLES, counts = {};
	let tcur = null;
	tables.forEach((e) => { if (e.type === 'TABLE') { tcur = { name: g1(e, 2), n: parseInt(g1(e, 70), 10), seen: 0 }; counts[tcur.name] = tcur; } else if (e.type !== 'ENDTAB' && tcur) { tcur.seen++; } });
	ok(label + ': each TABLE\'s group 70 equals its record count', Object.values(counts).every((t) => t.n === t.seen), JSON.stringify(Object.values(counts).filter((t) => t.n !== t.seen)));
	// symbol-table names: the characters the Reference forbids, and the length
	const names = [];
	tables.filter((e) => ['LAYER', 'BLOCK_RECORD', 'LTYPE', 'STYLE', 'APPID'].includes(e.type)).forEach((e) => names.push(g1(e, 2)));
	d.sec.BLOCKS.filter((e) => e.type === 'BLOCK').forEach((e) => names.push(g1(e, 2)));
	ok(label + ': no table or block name holds < > / \\ " : ; ? * | = ` (symbol-table rule; *Model_Space and *Paper_Space are the reserved names)', names.every((n) => n.charAt(0) === '*' || !/[<>\/\\":;?*|=`]/.test(n.replace(/\\U\+[0-9A-F]{4}/g, 'x'))), names.filter((n) => n.charAt(0) !== '*' && /[<>\/\\":;?*|=`]/.test(n.replace(/\\U\+[0-9A-F]{4}/g, 'x'))).join(' '));
	// every entity refers to a layer in the LAYER table
	const layers = new Set(tables.filter((e) => e.type === 'LAYER').map((e) => g1(e, 2)));
	const ents = d.sec.ENTITIES;
	ok(label + ': every entity\'s layer (group 8) is in the LAYER table', ents.every((e) => layers.has(g1(e, 8))), ents.filter((e) => !layers.has(g1(e, 8))).map((e) => e.type + ':' + g1(e, 8)).slice(0, 3).join(','));
	// LWPOLYLINE: 90 = vertex count, 10 then 20 for each, 70 is 0 or 1
	const polys = ents.filter((e) => e.type === 'LWPOLYLINE');
	ok(label + ': LWPOLYLINE: group 90 equals the number of 10/20 pairs, 10 always followed by 20, group 70 is 0 or 1', polys.every((e) => {
		const xs = gA(e, 10), ys = gA(e, 20), seq = e.codes.filter((c) => c[0] === 10 || c[0] === 20).map((c) => c[0]).join('');
		return parseInt(g1(e, 90), 10) === xs.length && xs.length === ys.length && seq === '1020'.repeat(xs.length) && ['0', '1'].includes(g1(e, 70)) && xs.length >= 2;
	}) && polys.length > 0);
	// INSERT with group 66 is followed by ATTRIBs then SEQEND; the block exists; every tag is an ATTDEF of that block
	const blockAtt = {};
	let bcur = null;
	d.sec.BLOCKS.forEach((e) => { if (e.type === 'BLOCK') { bcur = g1(e, 2); blockAtt[bcur] = []; } else if (e.type === 'ATTDEF' && bcur) { blockAtt[bcur].push(g1(e, 2)); } else if (e.type === 'ENDBLK') { bcur = null; } });
	let bad = [];
	for (let i = 0; i < ents.length; i++) {
		const e = ents[i];
		if (e.type !== 'INSERT') { continue; }
		const blk = g1(e, 2);
		if (!(blk in blockAtt)) { bad.push('INSERT of undefined block ' + blk); continue; }
		const has66 = g1(e, 66) === '1';
		if (has66 !== (blockAtt[blk].length > 0)) { bad.push(blk + ': group 66 does not match its ATTDEFs'); }
		let k = i + 1; const tags = [];
		while (k < ents.length && ents[k].type === 'ATTRIB') { tags.push(g1(ents[k], 2)); if (g1(ents[k], 70) === undefined) { bad.push('ATTRIB with no flags'); } k++; }
		if (has66 && (ents[k] === undefined || ents[k].type !== 'SEQEND')) { bad.push(blk + ': no SEQEND after its ATTRIBs'); }
		if (tags.join() !== blockAtt[blk].join()) { bad.push(blk + ': ATTRIB tags ' + tags + ' vs ATTDEF ' + blockAtt[blk]); }
	}
	ok(label + ': INSERT 66 / ATTRIB / SEQEND grammar; block defined; ATTRIB tags equal the block\'s ATTDEFs in order', bad.length === 0, bad.slice(0, 3).join('; '));
	ok(label + ': no ATTDEF tag holds a space or "!" (ATTDEF rule)', Object.values(blockAtt).every((t) => t.every((x) => !/[ !]/.test(x))));
	// strings: no raw control character, none longer than 2049; MTEXT chunks at most 250
	const strCodes = new Set([1, 2, 3, 7, 8]);
	const longs = [], ctl = [];
	['TABLES', 'BLOCKS', 'ENTITIES', 'OBJECTS'].forEach((s) => d.sec[s].forEach((e) => e.codes.forEach(([c, v]) => {
		if (strCodes.has(c) && v.length > 2049) { longs.push(c); }
		if (strCodes.has(c) && /[\x00-\x1f\x7f]/.test(v)) { ctl.push(c); }
		if (e.type === 'MTEXT' && (c === 3 || c === 1) && v.length > 250) { longs.push('mtext' + v.length); }
	})));
	ok(label + ': no string exceeds 2049 characters (MTEXT chunks 250) and none holds a raw control character', longs.length === 0 && ctl.length === 0, longs.concat(ctl).slice(0, 3).join());
	return d;
}

function ezdxf(file, label, wantTexts) {
	const py = process.env.EC_EZDXF_PYTHON || (fs.existsSync(path.join(os.homedir(), 'venvs/ezdxf/bin/python')) ? path.join(os.homedir(), 'venvs/ezdxf/bin/python') : 'python3');
	if (spawnSync(py, ['-c', 'import ezdxf'], { encoding: 'utf8' }).status !== 0) { note(label + ': ezdxf (set EC_EZDXF_PYTHON)'); return; }
	const script = [
		'import sys, json, ezdxf', 'from ezdxf import recover',
		'doc, aud = recover.readfile(sys.argv[1]); a = doc.audit()',
		'ins = [[e.dxf.name, list(e.dxf.insert)[:2], [(t.dxf.tag, t.dxf.text) for t in e.attribs]] for e in doc.modelspace() if e.dxftype() == "INSERT"]',
		'pl = [[list(p)[:2] for p in e.get_points("xy")] + ([list(e.get_points("xy")[0])[:2]] if e.closed else []) for e in doc.modelspace() if e.dxftype() == "LWPOLYLINE"]',
		'print(json.dumps({"n": [len(aud.errors), len(aud.fixes), len(a.errors), len(a.fixes)], "ver": doc.dxfversion, "units": doc.header.get("$INSUNITS"), "ins": ins, "pl": pl}))'
	].join('\n');
	const r = spawnSync(py, ['-c', script, file], { encoding: 'utf8' });
	let j = null; try { j = JSON.parse(r.stdout); } catch (e) { /* below */ }
	ok(label + ': ezdxf recover + audit: no errors, no fixes; version AC1015', !!j && j.n.join() === '0,0,0,0' && j.ver === 'AC1015', (r.stdout || '') + (r.stderr || ''));
	if (j && wantTexts) { wantTexts(j); }
}

async function dxfPart() {
	console.log('\n2. DXF against the Autodesk DXF Reference (AC1015)');
	const E = global.EngCalcs;
	const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'gj-dxf-spec-'));
	// 2a. the writer alone, with identifiers the grammar could trip on
	const IDS = ['J 1', 'Z\u00fcrich', '\u4e2d\u6587 pipe', 'a\\b', '50%', 'x"y', 'C:\\dir', 'tab\there', '\u20ac', 'a^b', 'back\\U+0041', 'semi;colon'];
	const nodes = IDS.map((id, i) => ({ id, type: 'junction', x: i * 1.5, y: -i * 2.25, attrs: [{ tag: 'ID', value: id }] }));
	nodes.push({ id: 'tiny', type: 'junction', x: 1e-7, y: -1.5e-9, attrs: [{ tag: 'ID', value: 'tiny' }] });
	nodes.push({ id: 'huge', type: 'junction', x: 1e21, y: 123456789.123456789, attrs: [{ tag: 'ID', value: 'huge' }] });
	const links = [{ id: 'P1', type: 'pipe', pts: [{ x: 0, y: 0 }, { x: 1.5, y: -2.25 }, { x: 3, y: 0 }, { x: 4.5, y: -4.5 }], attrs: [{ tag: 'ID', value: 'P1' }] }];
	const model = { insunits: 2, measurement: 0, nodes, links, shapes: [{ pts: [{ x: 0, y: 0 }, { x: 5, y: 0 }, { x: 5, y: 5 }], closed: true }, { pts: [{ x: 9, y: 9 }] }], readme: ['TEST'], tags: { junction: ['ID'], pipe: ['ID'] }, idTags: { junction: 'ID', pipe: 'ID' }, alternative: 'BASE' };
	const text = E.lpnDxfWrite(model);
	const d = dxfSpec('writer', text, { insunits: 2, measurement: 0 });
	const file = path.join(tmp, 'writer.dxf');
	fs.writeFileSync(file, Buffer.from(E.lpnDxfBytes(text)));
	const want = { 'a^b': 'a^ b', 'tab\there': 'tab^Ihere' };
	ezdxf(file, 'writer', (j) => {
		const got = {}; j.ins.forEach((i) => { if (i[2].length) { got[i[2][0][1]] = i[1]; } });
		const missing = IDS.map((id) => want[id] || id).filter((id) => !(id in got));
		ok('ezdxf reads every identifier back as written (a caret is "^ ", a control character its ^ form)', missing.length === 0, JSON.stringify(missing));
		const hu = j.ins.find((i) => i[2].length && i[2][0][1] === 'huge'), ti = j.ins.find((i) => i[2].length && i[2][0][1] === 'tiny');
		ok('1e21 and 1e-7 and a 17-digit number come back as the same doubles', hu && hu[1][0] === 1e21 && hu[1][1] === 123456789.123456789 && ti && ti[1][0] === 1e-7 && ti[1][1] === -1.5e-9);
		const poly = j.pl.find((p) => p.length === 4 && p[1][0] === 1.5);
		ok('a four-vertex pipe polyline reads back vertex for vertex', !!poly && poly[3][0] === 4.5 && poly[3][1] === -4.5);
		const closed = j.pl.find((p) => p.length === 4 && p[0][0] === 0 && p[1][0] === 5 && p[3][0] === 0);
		ok('a closed Shape is a closed LWPOLYLINE with its first vertex not written twice', !!closed);
	});
	const lw = d.sec.ENTITIES.filter((e) => e.type === 'LWPOLYLINE').map((e) => [g1(e, 90), g1(e, 70)].join('/'));
	ok('writer: the Shape\'s closed flag is group 70 = 1 and the pipe\'s 0', lw.includes('3/1') && lw.includes('4/0'), lw.join());
	// 2b. $INSUNITS codes
	const U = { 'in': 1, 'ft': 2, 'mi': 3, 'mm': 4, 'cm': 5, 'm': 6, 'km': 7, 'yd': 10 };
	ok('$INSUNITS: in 1, ft 2, mi 3, mm 4, cm 5, m 6, km 7, yd 10 (HEADER table)', Object.keys(U).every((u) => E.lpnDxfInsUnits(u) === U[u]) && E.lpnDxfInsUnits('us-ft') === 2 && E.lpnDxfInsUnits('furlong') === 0);
	// 2c. the layer-name limit: a very long scenario name
	const lay = E.lpnDxfAlternative('S'.repeat(400));
	ok('a 400-character scenario name makes a layer name of at most 255 characters', (E.lpnDxfModelPrefix + 'NODE-' + lay).length <= 255, (E.lpnDxfModelPrefix + 'NODE-' + lay).length);
	ok('...an ordinary name is unchanged and a name with no letters is empty', E.lpnDxfAlternative('Fire flow') === 'FIRE_FLOW' && E.lpnDxfAlternative('???') === '');

	// 2d. the page's own exports
	setUnitSet('us');
	const L = loadLoopedNetwork(
		"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
		"\t\t\tworld = el('g', {}, svg);\n" +
		"\t\t\tbasemapLayer = el('g', {}, world); basemapEls = {};\n" +
		"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
		"\t\t\tmodelLayer = el('g', {}, world);\n" +
		"\t\t\tcustomersLayer = el('g', { 'class': 'lpn-customers' }, modelLayer);\n" +
		"\t\t\tlinksLayer = el('g', { 'class': 'lpn-symbols' }, modelLayer);\n" +
		"\t\t\tlinkSymbolLayer = el('g', { 'class': 'lpn-symbols' }, modelLayer);\n" +
		"\t\t\tnodesLayer = el('g', { 'class': 'lpn-symbols' }, modelLayer);\n" +
		"\t\t\tlabelsLayer = el('g', {}, modelLayer);\n" +
		"\t\t\trubberBandEl = el('line', {}, world); },\n" +
		"\t\tsetCanvas: function (w, h) { svg.clientWidth = w; svg.clientHeight = h;\n" +
		"\t\t\tsvg.getBoundingClientRect = function () { return { left: 0, right: w, top: 0, bottom: h, width: w, height: h }; }; },\n" +
		"\t\tmarkSized: noteMapSized,\n" +
		"\t\tnewProject: newProject, applySaved: applySaved, migrateSaved: migrateSaved, refreshAll: refreshAllFromDocument,\n" +
		"\t\tsaveToStorage: saveToStorage, flush: flushLabelRefresh, refreshLabelText: refreshLabelText,\n" +
		"\t\tserialize: serializeProject, dxfFrame: dxfFrame, dxfExportText: dxfExportText"
	);
	L.buildLayers(); L.setCanvas(1400, 700); L.markSized();
	const open = (file) => { const json = EX(file); if (json.settings) { json.settings.labelMaxWidth = null; } L.newProject(); L.applySaved(L.migrateSaved(json)); L.refreshAll(); L.refreshLabelText(); L.flush(); return json; };
	const run = () => new Promise((res) => L.dxfFrame((fr) => res(L.dxfExportText(fr))));

	open('Net1.lwn');
	let r = await run();
	let dd = dxfSpec('Net1 (grid, ft)', r.text, { insunits: 2, measurement: 0 });
	fs.writeFileSync(path.join(tmp, 'Net1.dxf'), Buffer.from(E.lpnDxfBytes(r.text)));
	const n1 = EX('Net1.lwn'), org = n1.origin || { x: 0, y: 0 };
	const insId = {};
	const ents = dd.sec.ENTITIES;
	for (let i = 0; i < ents.length; i++) { if (ents[i].type === 'INSERT' && g1(ents[i], 2) === 'WATR_JUNCTION') { const a = ents[i + 1]; if (a && a.type === 'ATTRIB') { insId[g1(a, 1)] = [parseFloat(g1(ents[i], 10)), parseFloat(g1(ents[i], 20))]; } } }
	ok('Net1: every junction INSERT sits at the file\'s own X and Y, number for number (a grid is not converted)',
		n1.nodes.filter((n) => n.type === 'junction').every((n) => { const p = insId[String(n.id)]; return p && p[0] === n.x + org.x && p[1] === n.y + org.y; }));
	const pipePoly = dd.sec.ENTITIES.filter((e) => e.type === 'LWPOLYLINE');
	ok('Net1: one LWPOLYLINE per link, with vertices = bends + 2', pipePoly.length === n1.links.length && n1.links.every((l, i) => pipePoly.some((p) => parseInt(g1(p, 90), 10) === 2 + (l.verts || []).length)));
	const ext = (v) => d0(dd.header[v]);
	function d0(a) { return [parseFloat(a.find((x) => x[0] === 10)[1]), parseFloat(a.find((x) => x[0] === 20)[1])]; }
	const allX = pipePoly.flatMap((p) => gA(p, 10).map(parseFloat)), allY = pipePoly.flatMap((p) => gA(p, 20).map(parseFloat));
	ok('Net1: $EXTMIN and $EXTMAX enclose every vertex', ext('$EXTMIN')[0] <= Math.min(...allX) && ext('$EXTMIN')[1] <= Math.min(...allY) && ext('$EXTMAX')[0] >= Math.max(...allX) && ext('$EXTMAX')[1] >= Math.max(...allY));
	ezdxf(path.join(tmp, 'Net1.dxf'), 'Net1');

	open('Net1-SI.lwn');
	r = await run();
	dxfSpec('Net1-SI (grid, m)', r.text, { insunits: 6, measurement: 1 });

	open('Community-well-tank.lwn');
	r = await run();
	dd = dxfSpec('Community-well-tank (EPSG:2276, US survey ft)', r.text, { insunits: 2, measurement: 0 });
	const cw = EX('Community-well-tank.lwn');
	const wh = dd.sec.ENTITIES.find((e, i, a) => e.type === 'INSERT' && g1(e, 2) === 'WATR_JUNCTION' && a[i + 1] && a[i + 1].type === 'ATTRIB' && g1(a[i + 1], 1) === String(cw.nodes[0].id));
	ok('a projected project is written in its own plane, number for number', !!wh && parseFloat(g1(wh, 10)) === cw.nodes[0].x + cw.origin.x && parseFloat(g1(wh, 20)) === cw.nodes[0].y + cw.origin.y);
	ok('...and its read-me says which system, in capitals', /EPSG:2276/.test(gA(dd.sec.ENTITIES.find((e) => e.type === 'MTEXT'), 3).concat(gA(dd.sec.ENTITIES.find((e) => e.type === 'MTEXT'), 1)).join('')));
	fs.writeFileSync(path.join(tmp, 'cw.dxf'), Buffer.from(E.lpnDxfBytes(r.text)));
	ezdxf(path.join(tmp, 'cw.dxf'), 'Community-well-tank');

	// a latitude/longitude project: written in UTM metres, checked against an independent vector
	const w = WORLD();
	open('latlon-originals/Net3-Novato-CA-World.lwn');
	r = await run();
	dd = dxfSpec('Net3 world (lat/lon to UTM)', r.text, { insunits: 6, measurement: 1 });
	const wn = w.nodes[0];
	const wins = dd.sec.ENTITIES.find((e, i, a) => e.type === 'INSERT' && g1(e, 2) === 'WATR_JUNCTION' && a[i + 1] && a[i + 1].type === 'ATTRIB' && g1(a[i + 1], 1) === String(wn.id));
	const utm = proj4('EPSG:4326', '+proj=utm +zone=10 +datum=WGS84 +units=m +no_defs', [wn.x, wn.y]);
	ok('lat/lon: the node is at its UTM zone 10 (WGS 84) position, to a millimetre', !!wins && Math.abs(parseFloat(g1(wins, 10)) - utm[0]) < 1e-3 && Math.abs(parseFloat(g1(wins, 20)) - utm[1]) < 1e-3);
	// UTM against closed-form facts: on the central meridian x is the false easting, 500 000 m
	ok('UTM: a point on the central meridian (123 W) has easting 500000 m and northing 4 982 950.4 m at 45 N',
		(() => { const p = E.lpnCrsForward('EPSG:32610', { lon: -123, lat: 45 }); return Math.abs(p.x - 500000) < 1e-6 && Math.abs(p.y - 4982950.4) < 0.05; })());
	fs.writeFileSync(path.join(tmp, 'geo.dxf'), Buffer.from(E.lpnDxfBytes(r.text)));
	ezdxf(path.join(tmp, 'geo.dxf'), 'Net3 world');
	fs.rmSync(tmp, { recursive: true, force: true });
}

(async () => {
	await geojsonPart();
	await dxfPart();
	console.log('\n' + (fails ? fails + ' FAILED of ' + checks : 'all ' + checks + ' checks passed'));
	process.exit(fails ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(1); });
