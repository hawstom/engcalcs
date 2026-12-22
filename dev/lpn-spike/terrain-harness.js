// ELEVATIONS FROM THE LAND SURFACE -- ROADMAP Task 497. Run with:
//   node dev/lpn-spike/terrain-harness.js
//
// WHY THIS EXISTS. This is the first feature that WRITES NUMBERS INTO THE DOCUMENT from outside it,
// and every way it can go wrong is silent:
//
//   1. **It overwrites something the user typed.** An elevation replaced by a terrain reading looks
//      exactly like an elevation that was always there. Nothing throws, nothing is coloured, and the
//      only person who could notice is the one who typed the original.
//   2. **It sends before it is allowed to.** The consent gate is one `if`, and a request that
//      escapes it discloses where the visitor's whole network stands. There is no error message for
//      "we asked afterwards".
//   3. **The decode or the tile arithmetic is wrong.** A Terrain-RGB pixel is one 24-bit number
//      split across three channels, so a mistake of ONE in the red channel is 6,553.6 m and a
//      mistake in the tile index is a plausible elevation from the wrong hillside. Both produce a
//      number that solves.
//   4. **The undo is per node.** Twenty nodes filled and twenty Ctrl-Z's to get back is the same to
//      the code and quite different to the person pressing it.
//
// **THE NETWORK IS STUBBED, AND WHAT THE STUB PRESERVES IS THE POINT** (dev/testing-notes.md: a stub
// that removes the coupling makes a harness pass for the wrong reason). The stub does NOT return
// elevations. It returns BYTES, and it produces them by taking the tile and pixel indices the real
// code computed, converting them back to a longitude and latitude through an INDEPENDENT inverse
// Mercator, evaluating a synthetic sloping terrain there, and ENCODING that height with Mapbox's own
// formula. So the relationship the real thing has -- height varies with WHERE THE PIXEL IS -- is the
// one the stub varies too. Get the tile index wrong, the pixel wrong, or the decode wrong, and the
// number that lands in the document is wrong by more than the tolerance below. Nothing here ever
// touches the real api.mapbox.com; `window.fetch` is replaced by a spy that FAILS the run if it is
// ever called at all.

const { ROOT, byId, setUnitSet, loadLoopedNetwork } = require('./lpn-dom-stub.js');
// The page's own sentences, read from the real lib/lang.ec.en.php the stub loads
// (dev/scripts/harness_wording_check.php). A message carrying {placeholders} is asserted as a
// PATTERN with the numbers left open, because the numbers are what this harness is about.
const PC = global.EngCalcs.pageConfig;
function msgRe(key, fill) {
	var t = PC[key];
	Object.keys(fill || {}).forEach(function (k) { t = t.replace('{' + k + '}', fill[k]); });
	// A left-open placeholder -- {u} here is a unit's DISPLAY TEXT ('ft H2O'), which carries a
	// space, so it cannot be matched by a run of non-space characters. Lazy `.+?` instead, which
	// still stops at the next literal the template states (the following space, or the period).
	return new RegExp(t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
		.replace(/\\\{\w+\\\}/g, '.+?'));
}

let fails = 0;
function ok(label, cond, detail) {
	if (!cond) { fails++; }
	console.log(`${cond ? '  ok  ' : ' FAIL '} ${label}${detail === undefined ? '' : '   ' + detail}`);
}
function section(name) { console.log(`\n--- ${name} ---`); }

// ---- a cookie jar, since lpn-dom-stub.js's document has none ------------------------------------
// Added here rather than there on purpose: the stub is shared by ~90 harnesses and a document
// property that only this one needs belongs with this one.
const jar = { value: '' };
Object.defineProperty(global.document, 'cookie', {
	configurable: true,
	get() { return jar.value; },
	set(v) {
		const name = String(v).split('=')[0];
		const expired = /expires=Thu, 01 Jan 1970/.test(v);
		const others = jar.value.split('; ').filter(c => c && c.split('=')[0] !== name);
		if (!expired) { others.push(String(v).split(';')[0]); }
		jar.value = others.join('; ');
	}
});

// js/lpn-terrain.js binds to `window`, and the stub's window is a plain object that does not carry
// the EngCalcs every other file uses. Without this alias the module would build a SECOND, empty
// EngCalcs and js/looped-network.js would find no lpnTerrainInit at all -- a harness passing because
// the feature was never loaded.
global.window.EngCalcs = global.EngCalcs;
global.window.document = global.document;
global.window.setTimeout = setTimeout;
global.window.clearTimeout = clearTimeout;
global.window.location = { protocol: 'https:' };
global.EngCalcs.pageConfig.lpn_mapbox_token = 'pk.test-token';

require(ROOT + 'js/lpn-terrain.js');
const EC = global.EngCalcs;

// ================================================================================================
// 1. THE DECODE, against Mapbox's published formula and its own edges
// ================================================================================================
section('1. the Terrain-RGB decode');
// height = -10000 + ((R * 256 * 256 + G * 256 + B) * 0.1). These are hand-computed from that
// formula, not from this code: (1,134,160) is 100000 quanta, which is exactly the -10000 m offset.
ok('(0,0,0) is the bottom of the range, -10000 m', EC.lpnTerrainDecode(0, 0, 0) === -10000);
ok('(1,134,160) is exactly sea level',
	Math.abs(EC.lpnTerrainDecode(1, 134, 160) - 0) < 1e-9, EC.lpnTerrainDecode(1, 134, 160));
ok('one unit of BLUE is 0.1 m',
	Math.abs(EC.lpnTerrainDecode(1, 134, 161) - 0.1) < 1e-9, EC.lpnTerrainDecode(1, 134, 161));
ok('one unit of GREEN is 25.6 m',
	Math.abs(EC.lpnTerrainDecode(1, 135, 160) - 25.6) < 1e-9, EC.lpnTerrainDecode(1, 135, 160));
// **THE REASON `.pngraw` IS NOT NEGOTIABLE.** One unit of chroma noise in the red channel is two
// thirds of the way to the Moon; a lossy re-encode of a terrain tile is not a blurred picture.
ok('one unit of RED is 6553.6 m -- why the tile must be lossless',
	Math.abs(EC.lpnTerrainDecode(2, 134, 160) - 6553.6) < 1e-9, EC.lpnTerrainDecode(2, 134, 160));
// Mount Whitney at 4421 m round-trips: encode by hand, decode by the code.
{
	const q = Math.round((4421 + 10000) / 0.1);
	const r = (q >> 16) & 255, g = (q >> 8) & 255, b = q & 255;
	ok('4421 m encodes and decodes back to itself',
		Math.abs(EC.lpnTerrainDecode(r, g, b) - 4421) < 0.05, EC.lpnTerrainDecode(r, g, b));
}
// A missing or malformed channel must be NOTHING, never a number. A NaN written into a document is
// a node that solves as nothing at all; a 0 is sea level, which reads as a real answer.
ok('a missing channel is undefined, not NaN', EC.lpnTerrainDecode(1, 134, undefined) === undefined);
ok('a non-integer channel is undefined', EC.lpnTerrainDecode(1, 134.5, 160) === undefined);
ok('an out-of-range channel is undefined', EC.lpnTerrainDecode(256, 0, 0) === undefined);
ok('a string channel is undefined', EC.lpnTerrainDecode('1', 134, 160) === undefined);

// ================================================================================================
// 2. THE TILE ARITHMETIC, against the slippy-map scheme stated independently
// ================================================================================================
section('2. which tile, and which pixel');
const P = EC.lpnTerrainPolicy();
// The reference expressions use Math.asinh, which is a DIFFERENT way of writing the same Mercator
// (ln(tan+sec) === asinh(tan)). A harness that re-typed the implementation would agree with any
// mistake in it.
function refTile(lon, lat, z) {
	const n = Math.pow(2, z);
	const fx = (((lon + 180) % 360 + 360) % 360) / 360 * n;
	const fy = (1 - Math.asinh(Math.tan(lat * Math.PI / 180)) / Math.PI) / 2 * n;
	return { x: Math.floor(fx), y: Math.floor(fy), px: Math.floor((fx % 1) * 256), py: Math.floor((fy % 1) * 256) };
}
[[-122.6367, 38.2323, 14], [0, 0, 1], [-0.1276, 51.5072, 12], [151.2093, -33.8688, 15], [10, 60, 10]]
	.forEach(([lon, lat, z]) => {
		const got = EC.lpnTerrainTilePixel(lon, lat, z), want = refTile(lon, lat, z);
		ok(`${lat},${lon} at z${z} lands on the slippy tile the scheme says`,
			got && got.x === want.x && got.y === want.y && got.px === want.px && got.py === want.py,
			got ? `${got.z}/${got.x}/${got.y} px ${got.px},${got.py}` : 'null');
	});
ok('longitude 0 latitude 0 at z=1 is the tile at 1,1', (t => t.x === 1 && t.y === 1 && t.px === 0 && t.py === 0)(EC.lpnTerrainTilePixel(0, 0, 1)));
// The antimeridian is a seam, not a journey -- a network drawn across it is still on the Earth.
ok('longitude wraps rather than falling off the world',
	EC.lpnTerrainTilePixel(181, 0, 4).x === EC.lpnTerrainTilePixel(-179, 0, 4).x);
// Past the Mercator limit there IS no tile, and asking for one is a 404 per node.
ok('past the Mercator limit there is no tile', EC.lpnTerrainTilePixel(0, 87, 12) === null);
ok('a non-finite coordinate has no tile', EC.lpnTerrainTilePixel(NaN, 38, 12) === null);
ok('a zoom past the tileset has no tile', EC.lpnTerrainTilePixel(0, 38, 22) === null);
// Web Mercator's own published constant: 156543.03 m per pixel at z=0 on the equator.
ok('ground resolution at z0 on the equator is the Web Mercator constant',
	Math.abs(EC.lpnTerrainGroundResolution(0, 0) - 156543.034) < 0.01,
	EC.lpnTerrainGroundResolution(0, 0).toFixed(3));
// The accuracy sentence in the interface claims about 30 m. The zoom the fill actually uses must
// therefore SAMPLE at least that finely, or the sentence is a claim the request does not support.
ok('the fill zoom samples finer than the accuracy the interface claims',
	EC.lpnTerrainGroundResolution(P.fillZoom, 45) < 30,
	EC.lpnTerrainGroundResolution(P.fillZoom, 45).toFixed(2) + ' m at 45 deg');
ok('...and the fill zoom is about 9.5 m across the ground',
	Math.abs(EC.lpnTerrainGroundResolution(14, 0) - 9.555) < 0.01,
	EC.lpnTerrainGroundResolution(14, 0).toFixed(3));

// ================================================================================================
// 3. THE REQUEST PLAN -- one request per TILE, and the budget met by stepping down
// ================================================================================================
section('3. the request plan');
{
	// Forty nodes on one small site. The whole economy of this feature is that this is one or two
	// requests rather than forty.
	const site = [];
	for (let i = 0; i < 40; i++) { site.push({ id: 'J' + i, lon: -122.6367 + i * 0.0002, lat: 38.2323 + i * 0.0002 }); }
	const plan = EC.lpnTerrainPlan(site);
	ok('forty nodes on one site are a handful of requests, not forty',
		plan.tiles.length <= 4, plan.tiles.length + ' tiles at z' + plan.zoom);
	ok('...and every node is in the plan exactly once',
		plan.tiles.reduce((a, t) => a + t.points.length, 0) === 40);
	ok('...at the native fill zoom', plan.zoom === P.fillZoom, 'z' + plan.zoom);
}
{
	// A network scattered across a continent. The zoom STEPS DOWN to meet the budget rather than the
	// extent being clipped or the command refused -- the basemap's own policy, applied here.
	const wide = [];
	for (let i = 0; i < 60; i++) { wide.push({ id: 'W' + i, lon: -120 + i * 0.7, lat: 35 + (i % 9) * 0.7 }); }
	const plan = EC.lpnTerrainPlan(wide);
	ok('a continent-wide network steps the zoom DOWN rather than being clipped',
		plan.zoom < P.fillZoom, 'z' + plan.zoom);
	// It does NOT fit the budget even at the floor, and that is reported rather than papered over:
	// stepping down further would make the accuracy sentence a lie, so the confirm names the count
	// and the person decides. The zoom floor protects the accuracy claim; the hard cap protects
	// somebody else's server.
	ok('...says so when it still does not fit the budget', plan.overBudget === true,
		plan.tiles.length + ' of ' + P.maxTiles);
	ok('...and stays under the hard cap that refuses outright',
		plan.tiles.length <= P.hardTiles, plan.tiles.length + ' of ' + P.hardTiles);
	ok('...with every node still in it',
		plan.tiles.reduce((a, t) => a + t.points.length, 0) === 60);
}
{
	// A site fits the budget outright, so nothing is flagged.
	const plan = EC.lpnTerrainPlan([{ id: 'A', lon: -122.6, lat: 38.2 }, { id: 'B', lon: -122.61, lat: 38.21 }]);
	ok('a site is not over budget', plan.overBudget === false, plan.tiles.length + ' tiles');
}
{
	const plan = EC.lpnTerrainPlan([{ id: 'N', lon: 0, lat: 88 }, { id: 'S', lon: 0, lat: 38 }]);
	ok('a node past the Mercator limit is reported, not silently dropped',
		plan.unplaced.length === 1 && plan.unplaced[0] === 'N', JSON.stringify(plan.unplaced));
}
{
	const url = EC.lpnTerrainUrl({ z: 14, x: 2626, y: 6335 }, 'pk.tok&en');
	ok('the tile URL is the lossless pngraw on the Mapbox host',
		url === 'https://api.mapbox.com/v4/mapbox.terrain-rgb/14/2626/6335.pngraw?access_token=pk.tok%26en', url);
	ok('a token cannot forge a second parameter', url.indexOf('%26en') > 0);
	// NOTHING ABOUT THE PROJECT RIDES ALONG. The URL is the tile and the token, and that is all.
	ok('no project name, no node id, no count is in the URL',
		!/name|node|count|id=/.test(url.replace('access_token', '')), url);
}

// ================================================================================================
// 4. THE CONSENT RECORD
// ================================================================================================
section('4. the consent record');
jar.value = '';
ok('a visitor who has never been asked has not consented', EC.lpnTerrainConsented() === false);
document.cookie = 'ec_terrain=1.1755000000.1; path=/';
ok('a yes for the current version of the ask is a yes', EC.lpnTerrainConsented() === true);
// **THE VERSION PIN IS THE WHOLE MECHANISM**: change what we send or who we send it to, bump
// EC_TERRAIN_VERSION, and exactly these people are re-asked -- nobody else, and without touching the
// site-wide banner or EC_CONSENT_VERSION.
jar.value = 'ec_terrain=1.1755000000.0';
ok('a yes given for an OLDER version of the ask is not a yes now', EC.lpnTerrainConsented() === false);
jar.value = 'ec_terrain=0.1755000000.1';
ok('there is no stored NO -- a 0 state is not consent either', EC.lpnTerrainConsented() === false);
jar.value = 'ec_terrain=garbage';
ok('a hand-edited cookie is not consent', EC.lpnTerrainConsented() === false);
jar.value = 'lpn_other=keep; ec_terrain=1.1755000000.1';
EC.lpnTerrainForget();
ok('Erase everything removes it', EC.lpnTerrainConsented() === false, jar.value);
ok('...and removes nothing else', jar.value.indexOf('lpn_other=keep') >= 0, jar.value);
// It is separate STORAGE from the geocoder's, not a second reading of one answer.
jar.value = 'ec_geosearch=1.1755000000.1';
ok('saying yes to place-name search is NOT saying yes to sending node positions',
	EC.lpnTerrainConsented() === false);

// ================================================================================================
// 5. THE PAGE. The real js/looped-network.js, a real geographic project, and the document write.
// ================================================================================================
section('5. the fill, through the real page');

// The network spy. **A CALL HERE IS A FAILURE, ALWAYS** -- this feature must never reach a real host
// from a test run, and the assertion is structural rather than remembered.
let realFetches = 0;
global.window.fetch = function () { realFetches++; return Promise.reject(new Error('no network in a harness')); };

const L = loadLoopedNetwork(
	"\t\tgetDoc: function () { return doc; },\n" +
	"\t\taddNode: addNode, undo: undo, isGeo: isLatLonProject,\n" +
	"\t\tsetDefaultElev: function (v) { settings.defaults.nodeElev = v; },\n" +
	"\t\tplace: function (id, lon, lat) { var n = nodeById(id); n.x = inwardX(lon); n.y = inwardY(lat); },\n" +
	"\t\tsetElev: function (id, v) { var n = nodeById(id); if (v === undefined) { delete n.elev; } else { n.elev = v; } },\n" +
	"\t\telev: function (id) { return nodeById(id).elev; },\n" +
	"\t\treset: function (coords) { doc = { nodes: [], links: [], labels: [] };\n" +
	"\t\t\tterrainReadAt = {}; terrainAskedAt = {};\n" +
	// **A NEW DOCUMENT FORGETS THE READINGS, as the real open path does** (applySaved calls
	// lpnTerrainForget() and clears these two). Without it the stub holds a constant the page does
	// not: node ids restart at J1 on every reset, so section 7's freshly minted J2 inherited the
	// reading section 6b took for a different J2, on a different continent. That is the
	// stub-removes-the-coupling failure dev/testing-notes.md leads with, and it cost an hour here.
	"\t\t\tterrainLastRead = {}; terrainAsked = {};\n" +
	"\t\t\tnodeEls = {}; linkEls = {}; labelEls = {}; incidentLinks = {}; labelsByAnchor = {};\n" +
	"\t\t\tnextId = { J: 1, R: 1, T: 1, L: 1, P: 1, V: 1, X: 1 };\n" +
	"\t\t\tproject = { name: 'T', activeScenario: 'base' };\n" +
	"\t\t\tif (coords) { project.coords = coords; }\n" +
	"\t\t\tscenarios = defaultScenarios();\n" +
	"\t\t\tsettings = defaultSettings(); seedDefaultInputs();\n" +
	"\t\t\tsvg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); },\n" +
	"\t\tGEO: LPN_COORDS_GEO,\n" +
	// Task 542's two new doors, and the queue between the first one and the tiles.
	"\t\tsetElevSource: function (v) { settings.defaults.nodeElevSource = v; },\n" +
	"\t\tnewProjectElevSource: newProjectElevSource,\n" +
	"\t\tflushNewNodes: flushTerrainForNewNodes,\n" +
	// The three lists EC.lpnTerrainFill() used to consult before it was deleted; see decideFill().
	"\t\tneeding: terrainNodesNeedingElevation, withElev: terrainNodesWithElevation,\n" +
	"\t\tatDefault: terrainNodesAtDefaultElevation,\n" +
	"\t\tlastRead: function (id) { return terrainLastRead[id]; },\n" +
	"\t\trenderNode: renderNodeFields,\n" +
	// **THE POPUP IS OPENED THE WAY THE PAGE OPENS IT, AND THAT IS NOT A DETAIL.** This wrote
	// `display = 'block'` until 2026-09-17 -- its own opinion about what an open popup looks like --
	// while openPopupAt() has opened it as a flex column ever since the body had to scroll inside a
	// dragged height. refreshPopupIfOpen() tested for 'block', so on the real page it returned on
	// its first line for all ~70 of its callers, and here it did not: the stub was holding constant
	// the very thing the bug varied, which is dev/testing-notes.md's leading lesson. Pressing Read
	// DEM in a browser therefore read the height, recorded it, and changed nothing on screen.
	"\t\topenPopupFor: function (id) { currentPopup = { kind: 'node', id: id };\n" +
	"\t\t\topenPopupAt(10, 10);\n" +
	"\t\t\trenderNodeFields(id); },\n" +
	"\t\tpopupDisplay: function () { return document.getElementById('lpn_popup').style.display; },\n" +
	"\t\tpopupText: function () { return document.getElementById('lpn_popup_fields').textContent || ''; },\n" +
	"\t\tpopupButtons: function () { var out = []; (function walk(e) { (e.children || []).forEach(function (c) {\n" +
	"\t\t\tif (c.tagName === 'BUTTON') { out.push(c); } walk(c); }); })(document.getElementById('lpn_popup_fields')); return out; },\n" +
	"\t\tqueueLength: function () { return terrainNewQueue.length; },\n" +
	"\t\tswitchProject: function () { project = { name: 'other', activeScenario: 'base' }; },\n" +
	// Task 867: a node that follows the DEM. A move goes through writeNodeCoord(), the one door every route (drag, typed
	// coordinates, multi-select) writes a position by; a typed elevation goes through setProp(), the one door every edit does.
	"\t\tmove: function (id, lon, lat) { var n = nodeById(id); writeNodeCoord(n, false, inwardX(lon), lon); writeNodeCoord(n, true, inwardY(lat), lat); },\n" +
	"\t\ttype: function (id, v) { setProp(nodeById(id), 'elev', v); },\n" +
	"\t\tsnapshot: saveUndoSnapshot,\n" +
	"\t\tflushMoved: flushTerrainForMovedNodes,\n" +
	"\t\tmovedQueued: function () { return Object.keys(terrainMovedQueue).length; },\n" +
	// Stops the 600 ms timer and keeps the queue, so a check that needs a follower still queued does not race it under load.
	"\t\tholdMoved: function () { if (terrainMovedTimer) { clearTimeout(terrainMovedTimer); terrainMovedTimer = null; } },\n" +
	"\t\tmovedIds: function () { return Object.keys(terrainMovedQueue).join(); },\n" +
	"\t\tnode: nodeById,\n" +
	"\t\tserialize: function () { return JSON.parse(JSON.stringify(serializeProject())); },\n" +
	"\t\treopen: function (saved) { applySaved(JSON.parse(JSON.stringify(saved))); },\n" +
	"\t\tmark: markDemFollow,\n" +
	"\t\taddPipe: function (a, b) { return addLink('pipe', a, b, []); },\n" +
	"\t\tbreakMark: function (pipeId, x, y) { return markDemFollow(breakPipeAtPoint(linkById(pipeId), 'junction', x, y, null).node); },\n" +
	// What the open scenario holds for a node: its own overrides and the values in the alternatives it names (a scenario may keep a category in one).
	"\t\tovOf: function (id) { var k = ovKey(nodeById(id)), o = {}, s = activeScenario(); Object.assign(o, (s.overrides || {})[k] || {});\n" +
	"\t\t\t(storedList('alt') || []).forEach(function (a) { if (a.values && a.values[k] && (s.alternatives || {})[a.category] === a.id) { Object.assign(o, a.values[k]); } }); return o; },\n" +
	"\t\tsetDrag: function (v) { drag = v; },\n" +
	"\t\tredo: redo,\n" +
	"\t\tinScenario: function (id) { if (!scenarioById(id)) { scenarios.push({ id: id, name: id, parent: baseScenario().id, overrides: {} }); } project.activeScenario = id; },\n" +
	"\t\tdeleteScn: function (id) { var s = scenarioById(id); scenarios.splice(scenarios.indexOf(s), 1); },\n" +
	"\t\tclearOverride: function (id, prop) { clearOverride(nodeById(id), prop); },\n" +
	"\t\texportInp: function () { return EngCalcs.lpnExportInp(inpExportDocument(), inpExportOptions()).inp; },\n" +
	"\t\timportInp: function (text) { return docFromInp(EngCalcs.lpnInpParse(text), 'x'); },\n" +
	"\t\ttableCols: function (id) { var t = paneTables().filter(function (x) { return x.id === id; })[0]; return t ? t.cols.filter(function (c) { return !c.when || c.when(); }) : []; },\n" +
	"\t\tfindProps: function (scope) { findState.scope = scope; findState.prop = 'id'; findState.op = 'contains'; findState.value = ''; findNormalize(); return findPropDefs().map(function (d) { return d[0]; }); },\n" +
	"\t\tfindFollowers: function (scope, word) { findState.scope = scope; findState.prop = 'demFollow'; findState.op = 'equals'; findState.value = word; return findMatches().map(function (c) { return c.el.id; }).sort(); },\n" +
	"\t\treplaceFollow: function (scope, word) { findState.scope = scope; findState.prop = 'id'; findState.op = 'contains'; findState.value = ''; replaceState.prop = 'elev'; replaceState.source = word === 'yes' ? 'follow' : 'dem'; replaceState.value = ''; runReplacePreview(); return applyReplace(); },\n" +
	"\t\treplaceProps: function (scope) { findState.scope = scope; findState.prop = 'id'; findState.op = 'contains'; findState.value = ''; return replaceSpecs().map(function (x) { return x.field; }); },\n" +
	"\t\tsourceOptions: function () { return settingTableChoices(['settings', 'nodeElevSource']).map(function (o) { return o[0]; }); },\n" +
	"\t\tpasteRow: function (tableId, map) { var spec = paneTableById(tableId), line = paneCols(spec).map(function (c) { return map[c.key] === undefined ? '' : map[c.key]; }).join('\\t'); return panePasteAt(spec, libPasteCells(line), { allNew: true }); },\n" +
	"\t\tpasteProps: function (fromId, toId) { copyProperties({ kind: 'node', id: fromId }); pasteProperties([{ kind: 'node', id: toId }]); },\n" +
	"\t\tpopupRowText: function () { var out = null; function inputs(e, acc) { (e.children || []).forEach(function (c) { if (c.tagName === 'INPUT') { acc.push(c); } inputs(c, acc); }); return acc; }\n" +
	"\t\t\t(function walk(e) { (e.children || []).forEach(function (c) { if (!out && c.tagName === 'LABEL' && inputs(c, []).some(function (i) { return /lpn-dem-follow/.test(i.className || ''); })) { out = { label: c, inputs: inputs(c, []) }; } walk(c); }); })(document.getElementById('lpn_popup_fields')); return out; },\n" +
	"\t\tfollowers: function () { return doc.nodes.filter(function (n) { return nodeDemFollowing(n); }).map(function (n) { return n.id; }).sort(); },\n" +
	"\t\tfollowing: function (id) { return nodeDemFollowing(nodeById(id)); },\n" +
	"\t\ttick: function (id, on) { saveUndoSnapshot(); return demFollowSet(nodeById(id), on); },\n" +
	"\t\tretype: applyNodeTypeChange,\n" +
	"\t\ttankBase: function (id) { return tankBottom(nodeById(id)); },\n" +
	"\t\tbuildTank: function (id, tankDiam) { var n = nodeById(id); n.bottomElev = 5; n._level = 2; n.minLevel = 1; n.maxLevel = 4; },\n" +
	"\t\tmapMenuRows: mapMenuRows,\n" +
	"\t\trefreshOpen: refreshFollowersOnOpen, pushSerial: function () { return undoPushSerial; }, setNoticeText: function (t) { setNotice(t); },\n" +
	"\t\televSourceRow: function () { rebuildSettingsBox(); var out = null; (function walk(e) { (e.children || []).forEach(function (c) { if (!out && c.tagName === 'SELECT' && (c.children || []).some(function (o) { return o.value === 'follow'; })) { out = c; } walk(c); }); })(document.getElementById('lpn_set_default_fields'));\n" +
	"\t\t\tif (!out) { return null; } var line = out.parentNode, help = null; (function w(e) { (e.children || []).forEach(function (c) { if (!help && /ec-help/.test(c.className || '')) { help = c; } w(c); }); })(line);\n" +
	"\t\t\treturn { sel: out, label: help ? help.textContent.replace(/\\s*\\?\\s*$/, '').trim() : '', tip: help ? (help.getAttribute('data-bs-original-title') || help.title) : '' }; },\n" +
	"\t\treplaceFollowPreview: function (scope, word) { findState.scope = scope; findState.prop = 'id'; findState.op = 'contains'; findState.value = ''; replaceState.prop = 'elev'; replaceState.source = word === 'yes' ? 'follow' : 'dem'; replaceState.value = ''; runReplacePreview(); return replacePending ? replacePending.refs.length : 0; },\n" +
	"\t\treplace: function (prop, source) { findState.scope = 'junction'; findState.prop = 'id';\n" +
	"\t\t\tfindState.op = 'contains'; findState.value = '';\n" +
	"\t\t\treplaceState.prop = prop; replaceState.source = source; replaceState.value = '';\n" +
	"\t\t\trunReplacePreview(); return applyReplace(); }\n"
);
byId.lpn_toolbar.querySelectorAll = () => [];
setUnitSet('us');

// ---- the synthetic terrain, and the stub that serves it ----------------------------------------
// A plane tilted in both directions, so a wrong tile or a wrong pixel gives a WRONG HEIGHT rather
// than the same height as the right one. Metres.
function surface(lon, lat) { return 1000 + 1000 * (lat - 38) + 500 * (lon + 122); }
// The independent inverse of the tile scheme: index back to the pixel's own corner on the Earth.
function pixelLonLat(tile, p) {
	const n = Math.pow(2, tile.z);
	const lon = (tile.x + p.px / 256) / n * 360 - 180;
	const lat = Math.atan(Math.sinh(Math.PI * (1 - 2 * (tile.y + p.py / 256) / n))) * 180 / Math.PI;
	return { lon: lon, lat: lat };
}
let tileRequests = 0, servedTiles = [];
EC.lpnTerrainFetchPixels = function (tile) {
	tileRequests++;
	servedTiles.push(tile.z + '/' + tile.x + '/' + tile.y);
	// **BYTES, NOT HEIGHTS.** The real Mapbox encoding, so the real decode above is what turns this
	// back into metres. A change to either half breaks the round trip.
	return Promise.resolve(tile.points.map(function (p) {
		const ll = pixelLonLat(tile, p);
		const q = Math.round((surface(ll.lon, ll.lat) + 10000) / 0.1);
		return { id: p.id, r: (q >> 16) & 255, g: (q >> 8) & 255, b: q & 255 };
	}));
};

const FT = EC.unitFactor('fth2o');   // the US elevation/head unit the strip is on
function metresOf(displayValue) { return displayValue / FT; }

// Three junctions on a hillside near Petaluma.
const SITE = [
	{ id: 'J1', lon: -122.6367, lat: 38.2323 },
	{ id: 'J2', lon: -122.6300, lat: 38.2360 },
	{ id: 'J3', lon: -122.6250, lat: 38.2400 }
];
function buildSite() {
	L.reset(L.GEO);
	SITE.forEach(function (s) { L.addNode('junction', 0, 0); });
	SITE.forEach(function (s) { L.place(s.id, s.lon, s.lat); });
}

// The status notice is the OTHER half of what this feature says out loud, and until 2026-08-25 no
// assertion here had ever read it. setNotice() writes it into #lpn_map_notice.
function noticeText() { return byId.lpn_map_notice.textContent || ''; }

let confirmAnswers = [], confirmTexts = [];
global.confirm = global.window.confirm = function (m) { confirmTexts.push(m); return confirmAnswers.shift() === true; };
// The fetch stub resolves immediately; two microtask turns settle Promise.all and its .then. Split
// out of runFill() by Task 542, whose two doors start a fill without going through it.
function settle() {
	return new Promise(function (r) { setImmediate(function () { setImmediate(r); }); });
}
// **THE LIST THE DELETED MENU ROW USED TO DECIDE, DECIDED HERE INSTEAD.**
//
// `EC.lpnTerrainFill()` was removed on 2026-09-17. Task 542 had already deleted the Map-menu row
// that pressed it -- Tom's own "a cool new button that I found" -- and nothing on the page called
// it afterwards, so the only two sentences it could emit were unreachable while being maintained
// in 27 languages. Tom, reading one of them: *"When could that possibly display?"*
//
// What it did was pick a list and hand it to `lpnTerrainFillFor()`. **Everything below that pick
// is what these sections are really about** -- the consent gate, the plan and its counts, the tile
// budget, the write, the single undo -- and all of it is reached by the three live doors (a node
// born on a geographic project, Find and replace with Elevation set to From DEM, and the node
// popup's own two buttons). So the pick moves here, as a fixture, and every assertion below keeps
// testing shipped code rather than being deleted with the entry point.
function decideFill() {
	var want = L.needing(), keep = L.withElev(), replacing;
	if (!want.length) {
		var atDefault = L.atDefault();
		if (atDefault.points.length) {
			want = atDefault.points;
			replacing = atDefault.value;
			var moving = {};
			want.forEach(function (p) { moving[p.id] = true; });
			keep = keep.filter(function (id) { return !moving[id]; });
		}
	}
	return { want: want, keep: keep, replacing: replacing };
}
function runFill(answers) {
	confirmAnswers = answers.slice();
	confirmTexts = [];
	tileRequests = 0;
	var d = decideFill();
	EC.lpnTerrainFillFor(d.want, { keep: d.keep, replacing: d.replacing, confirm: true });
	return settle();
}

(async function () {
	// ---- 5a. NOTHING IS SENT BEFORE CONSENT --------------------------------------------------
	jar.value = '';
	buildSite();
	L.setElev('J1', 123.45);          // typed, by a person
	L.setElev('J2', undefined);        // blank
	L.setElev('J3', undefined);        // blank
	await runFill([false]);            // "no" to the consent question
	ok('a refusal sends nothing at all', tileRequests === 0, tileRequests + ' tile requests');
	ok('...and writes no consent cookie', jar.value === '', jar.value);
	ok('...and changes no elevation',
		L.elev('J1') === 123.45 && L.elev('J2') === undefined && L.elev('J3') === undefined);
	// Two different assertions, deliberately split. The first is about the PAGE: the whole
	// disclosure reached the screen, whatever it says today. The second is about the STRING, and it
	// reads the shipped string rather than a copy of it -- a consent gate that stops naming the
	// host and what is sent is a privacy defect, not a rewording, so this one is MEANT to go red.
	ok('the consent question reaches the reader whole',
		confirmTexts[0].indexOf(PC.lpn_terrain_consent_1) >= 0 &&
		confirmTexts[0].indexOf(PC.lpn_terrain_consent_4) >= 0, confirmTexts[0]);
	ok('...and it names the host and what is sent',
		/api\.mapbox\.com/.test(PC.lpn_terrain_consent_1) &&
		/latitude and longitude/.test(PC.lpn_terrain_consent_1), PC.lpn_terrain_consent_1);
	ok('...and says a refusal costs nothing else on the page',
		/keeps working exactly as it does now/.test(PC.lpn_terrain_consent_4),
		PC.lpn_terrain_consent_4);

	// ---- 5b. CANCELLING THE PLAN SENDS NOTHING EITHER ------------------------------------------
	jar.value = '';
	await runFill([true, false]);      // yes to consent, no to the fill
	ok('cancelling the plan sends nothing', tileRequests === 0, tileRequests + ' tile requests');
	ok('...but the consent answer is remembered, because it was given',
		EC.lpnTerrainConsented() === true, jar.value);
	// **THE ACCURACY IS IN THE INTERFACE, NOT IN A COMMENT.** This is the confirm a person reads
	// immediately before the numbers change.
	// Asserted on the NUMBER and the caveat, not on the sentence. Tom rewrote this wording on
	// 2026-08-25 ("about 30 m horizontal resolution and several meters vertical accuracy") and a
	// check pinned to his old phrasing failed for no reason anybody cared about. What must never
	// go missing is the resolution itself and the sentence that stops a reader trusting it.
	ok('the plan states the ground resolution', /30 m/.test(confirmTexts[1]), confirmTexts[1]);
	// Same split again: that the accuracy note reached the plan is about the page; that it still
	// refuses to be trusted as a survey is about lpn_terrain_accuracy, and is read off the shipped
	// string. CLAUDE.md requires the accuracy to be stated IN THE INTERFACE.
	ok('...and the accuracy note reaches the reader whole',
		confirmTexts[1].indexOf(PC.lpn_terrain_accuracy) >= 0);
	ok('...and it still says it is not a survey', /not a survey/.test(PC.lpn_terrain_accuracy));
	ok('...and promises the one-step undo', /One Undo/.test(confirmTexts[1]));
	ok('...and counts the nodes it will leave alone',
		/1 node\(s\) already have an elevation/.test(confirmTexts[1]), confirmTexts[1]);
	ok('...and counts the requests it is about to make',
		msgRe('lpn_terrain_requests').test(confirmTexts[1]), confirmTexts[1]);
	// **AND NAMES THEM, IN BOTH DIRECTIONS** (2026-08-25). Tom: *"Elsewhere in lpn we are careful
	// to list what we found. Add a way to indicate which nodes were edited or will be edited or
	// both."* A count is a promise; a list is a promise a person can check against the drawing in
	// front of them before pressing the button.
	ok('...and NAMES the nodes it will fill in',
		/will get an elevation: J2, J3/.test(confirmTexts[1]), confirmTexts[1]);
	ok('...and NAMES the node it will leave alone',
		/Those nodes are: J1/.test(confirmTexts[1]), confirmTexts[1]);
	ok('...and never names a node on the wrong side of the line',
		!/will get an elevation: [^\n]*J1/.test(confirmTexts[1]));

	// ---- 5c. THE FILL ITSELF -------------------------------------------------------------------
	await runFill([true]);             // already consented; one confirm, the plan
	ok('the blank elevations are filled in', typeof L.elev('J2') === 'number' && typeof L.elev('J3') === 'number',
		L.elev('J2') + ', ' + L.elev('J3'));
	// **THE PROMISE THE WHOLE FEATURE RESTS ON.**
	ok('AN ELEVATION SOMEBODY TYPED IS NEVER OVERWRITTEN', L.elev('J1') === 123.45, String(L.elev('J1')));
	// Two, because these three nodes straddle a z14 tile boundary -- which is the point: the count is
	// TILES, not nodes, and it is the tile grid that decides, not us.
	ok('a handful of nodes cost a handful of requests, not one each',
		tileRequests <= 2, tileRequests + ' requests: ' + servedTiles.join(' '));
	// The value is checked against the synthetic surface AT THE NODE, so a wrong tile, a wrong pixel
	// or a wrong decode all fail here. Tolerance is one pixel of terrain slope plus the 0.1 m quantum.
	SITE.slice(1).forEach(function (s) {
		const got = metresOf(L.elev(s.id)), want = surface(s.lon, s.lat);
		ok(`${s.id} reads the land surface at its own position`, Math.abs(got - want) < 1.0,
			got.toFixed(2) + ' m vs ' + want.toFixed(2) + ' m');
	});
	// The number lands in the unit the strip is showing, not in metres.
	ok('the number is in the project\'s own elevation unit, not metres',
		L.elev('J2') > surface(SITE[1].lon, SITE[1].lat) * 3, L.elev('J2') + ' ft');
	ok('...and is rounded to the precision the data has',
		String(L.elev('J2')).split('.')[1] === undefined || String(L.elev('J2')).split('.')[1].length <= 2,
		String(L.elev('J2')));

	// ---- 5c-quater. THE NOTICE AFTERWARDS NAMES WHAT WAS ACTUALLY WRITTEN ------------------------
	// The other direction of the same promise. It is composed from the ids the DOCUMENT handed back,
	// not from the ids that were asked for, which is what makes it survive 5c-bis below.
	ok('the result notice names the nodes that were filled in',
		/got an elevation: J2, J3/.test(noticeText()), noticeText());
	ok('...and does not name the one it left alone', !/J1/.test(noticeText()), noticeText());
	ok('...and still carries the accuracy sentence and the Mapbox credit',
		/30 m/.test(noticeText()) && /Mapbox/.test(noticeText()));

	// ---- 5c-ter. A LONG LIST IS CAPPED, NOT A WALL -----------------------------------------------
	// These sentences go into a native confirm() and a self-clearing status notice, neither of which
	// can scroll -- so the list names the first few and then says how many it did not name. The
	// import report can afford every id because it renders into a dialog with a scrollbar; this
	// cannot. What must never happen is a count that disagrees with the list beside it.
	{
		const N = 40;
		L.reset(L.GEO);
		for (let i = 0; i < N; i++) { L.addNode('junction', 0, 0); }
		for (let i = 0; i < N; i++) {
			L.place('J' + (i + 1), -122.6367 + i * 0.0004, 38.2323 + i * 0.0004);
			L.setElev('J' + (i + 1), undefined);
		}
		await runFill([true]);
		const plan = confirmTexts[0];
		const m = plan.match(/will get an elevation: ([^\n]*)/);
		ok('a 40-node fill does not print 40 names into the confirm',
			!!m && m[1].split(',').length <= 14, m && m[1]);
		ok('...it says how many it did not name, and the two add up',
			!!m && /and (\d+) more/.test(m[1]) &&
			(m[1].match(/J\d+/g).length + Number(m[1].match(/and (\d+) more/)[1]) === N),
			m && m[1]);
		ok('...and the result notice caps the same way',
			/got an elevation: [^\n]*and \d+ more/.test(noticeText()), noticeText());
		// The pure renderer, on its own, at the boundary. Twelve is the cap; twelve prints whole.
		const twelve = [];
		for (let i = 1; i <= 12; i++) { twelve.push('J' + i); }
		ok('exactly at the cap, every name is printed and nothing is elided',
			EC.lpnTerrainNameList(twelve) === twelve.join(', ') &&
			!/more/.test(EC.lpnTerrainNameList(twelve)), EC.lpnTerrainNameList(twelve));
		ok('...one past it, the elision starts and counts the remainder',
			/and 1 more/.test(EC.lpnTerrainNameList(twelve.concat(['J13']))),
			EC.lpnTerrainNameList(twelve.concat(['J13'])));
		ok('an empty list produces no sentence at all', EC.lpnTerrainNameList([]) === '');
	}

	// ---- 5c-bis. TYPED WHILE THE REQUEST WAS IN FLIGHT ------------------------------------------
	// **THE SECOND HALF OF THE PROMISE, AND THE ONLY WAY TO SEE IT.** The plan is built from the
	// nodes that had no elevation, so in the ordinary path a typed node is never even in the list.
	// The guard that matters is the one at the moment of WRITING: between the request going out and
	// the answer coming back, a person may have typed the very number we are about to replace. This
	// makes that happen, by typing from inside the tile stub.
	{
		buildSite();
		SITE.forEach(function (s) { L.setElev(s.id, undefined); });
		const realStub = EC.lpnTerrainFetchPixels;
		EC.lpnTerrainFetchPixels = function (tile) {
			L.setElev('J2', 55.5);          // the user types, while the tile is on the wire
			return realStub(tile);
		};
		await runFill([true]);
		EC.lpnTerrainFetchPixels = realStub;
		ok('an elevation typed WHILE the request was in flight is not overwritten',
			L.elev('J2') === 55.5, String(L.elev('J2')));
		ok('...and the others are still filled', typeof L.elev('J3') === 'number', String(L.elev('J3')));
		// **AND THE NOTICE TELLS THE TRUTH ABOUT IT.** J2 was asked for and not written, so it must
		// be named as still blank and must NOT be named as filled in -- which is only possible
		// because the list comes back from the document rather than from the request.
		ok('a node that was asked for but not written is named as still blank',
			/still have no elevation: [^\n]*J2/.test(noticeText()), noticeText());
		ok('...and is not also named among the ones that were filled in',
			!/got an elevation: [^.]*J2/.test(noticeText()), noticeText());
		L.undo();
	}

	// ---- 5d. ONE UNDO PUTS THE WHOLE FILL BACK -------------------------------------------------
	buildSite();
	L.setElev('J1', 123.45);
	L.setElev('J2', undefined);
	L.setElev('J3', undefined);
	await runFill([true]);
	L.undo();
	ok('ONE Ctrl-Z reverts every node the fill touched',
		L.elev('J2') === undefined && L.elev('J3') === undefined,
		L.elev('J2') + ', ' + L.elev('J3'));
	ok('...and leaves the typed one where it was', L.elev('J1') === 123.45);

	// ---- 5e. **DELETED WITH EC.lpnTerrainFill() ON 2026-09-17** ----------------------------------
	// It asserted lpn_terrain_none_needed, the sentence a whole-drawing fill said when every node
	// already had an elevation somebody had set. No live door can reach that state: Find and
	// replace hands over the set its own query found, and a node being born hands over itself. The
	// key is gone from all 27 language files with the entry point that alone could show it.

	// ---- 5f. THE STARTING ELEVATION IS A SEPARATE QUESTION ---------------------------------------
	// A node drawn on the map is born at 0, so a freshly drawn network has no blanks at all -- only
	// a number nobody typed. That is offered, in its own question, with the number named in it.
	buildSite();   // addNode() seeds every node with settings.defaults.nodeElev, which is 0
	ok('a freshly drawn network has no blank elevations at all',
		L.elev('J1') === 0 && L.elev('J2') === 0 && L.elev('J3') === 0);
	await runFill([true]);
	// The three nodes and the 0 they are still sitting at are the assertion; the sentence they are
	// named in is lpn_terrain_confirm_default_1's, and is substituted in from it.
	ok('the starting elevation is offered as its own question, naming the number',
		confirmTexts[0].indexOf(
			PC.lpn_terrain_confirm_default_1.replace('{n}', '3').replace('{v}', '0')) >= 0,
		confirmTexts[0]);
	ok('...and it fills them once agreed', L.elev('J1') !== 0 && L.elev('J2') !== 0 && L.elev('J3') !== 0,
		[L.elev('J1'), L.elev('J2'), L.elev('J3')].join(', '));
	L.undo();
	ok('...and one undo puts all three back to the starting elevation',
		L.elev('J1') === 0 && L.elev('J2') === 0 && L.elev('J3') === 0);
	// Declining that second question changes nothing, which is the whole reason it is asked.
	await runFill([false]);
	ok('declining the starting-elevation question changes nothing',
		L.elev('J1') === 0 && L.elev('J2') === 0 && L.elev('J3') === 0);
	// And a typed number that HAPPENS to differ from the seed is never in that set.
	buildSite();
	L.setElev('J1', 7);
	await runFill([true]);
	ok('a typed elevation is not swept up by the starting-elevation question',
		L.elev('J1') === 7, String(L.elev('J1')));

	// ---- 5g. A GRID PROJECT HAS NO PLACE ON THE EARTH ---------------------------------------------
	L.reset(null);
	L.addNode('junction', 10, 10);
	L.setElev('J1', undefined);
	await runFill([true, true]);
	ok('a grid project asks nothing and sends nothing',
		tileRequests === 0 && confirmTexts.length === 0, tileRequests + ' requests');
	ok('...because it can offer no node a place on the Earth', L.needing().length === 0,
		JSON.stringify(L.needing()));

	// ---- 6. TASK 542: TWO ORDINARY CONTROLS, AND THE MENU ROW GONE ------------------------------
	//
	// Tom pressed the menu row and wrote the defect himself: *"To be honest, I did not expect nor
	// necessarily welcome what I got. I was just a dilettante pushing a cool new button that I
	// found."* It filled every blank elevation on the drawing in one press. His replacement, in his
	// words: an option at *"Setting.New assets.Values.Elevation"*, and *"From DEM as an option for
	// New value"* in Find and replace. **And then the row goes.**
	section('Task 542: elevation on creation, and on a found set');

	// ---- 6a. THE ROW IS GONE, WHICH IS THE PART THAT IS EASY TO FORGET --------------------------
	{
		buildSite();
		const rows = L.mapMenuRows();
		const words = rows.map(r => String(r.label || '')).join(' | ');
		ok('the Map menu no longer offers a terrain-elevations row',
			!/[Ee]levation/.test(words), words);
	}

	// ---- 6a. WHAT A NEW PROJECT'S ELEVATION SOURCE IS (Tom, 2026-10-04) ------------------------
	{
		L.reset(L.GEO);
		ok('a new geographic project defaults to Mapbox DEM', L.newProjectElevSource() === 'dem');
		L.reset(null);
		ok('a new local project keeps the typed elevation', L.newProjectElevSource() === 'value');
		const fs = require('fs'), path = require('path');
		const ex = JSON.parse(fs.readFileSync(path.join(__dirname, '../../examples/Net3-Novato-CA-World.lwn'), 'utf8'));
		ok('the georeferenced example carries Mapbox DEM', ex.settings.defaults.nodeElevSource === 'dem');
		['Net1', 'Net1-SI', 'Net2-Branford-CT', 'Net2-Branford-CT-SI', 'Elm-Street-Center'].forEach(function (n) {
			const e = JSON.parse(fs.readFileSync(path.join(__dirname, /^Basic-/.test(n) ? 'fixtures/' : /^Net1/.test(n) ? '../../dev/water-network-examples/' : '../../examples/', n + '.lwn'), 'utf8'));
			ok(n + ' (local) is unchanged', (e.settings.defaults.nodeElevSource || 'value') === 'value');
		});
	}

	// ---- 6b. A NODE BORN ON A GEOGRAPHIC PROJECT READS ITS OWN GROUND --------------------------
	{
		jar.value = '';
		L.reset(L.GEO);
		L.setElevSource('dem');
		L.addNode('junction', 0, 0);
		L.place('J1', -122.4, 37.8);
		// **BORN BLANK, NOT BORN AT THE DEFAULT.** The fill refuses to overwrite a number that is
		// already there, so seeding settings.defaults.nodeElev first and reading the DEM second
		// would give every node the default and nothing else. Blank is also the honest interim
		// state: 0 is sea level, which is a claim.
		ok('the new node is born with no elevation at all', L.elev('J1') === undefined,
			String(L.elev('J1')));
		ok('...and is queued rather than fetched on the spot', L.queueLength() === 1,
			L.queueLength());
		// The consent gate applies here exactly as it does to the menu row: what it protects is that
		// a node coordinate says where the user's network IS, which is true however the fill started.
		confirmAnswers = [false];
		confirmTexts = [];
		tileRequests = 0;
		L.flushNewNodes();
		await settle();
		ok('refusing consent leaves it blank and sends nothing',
			L.elev('J1') === undefined && tileRequests === 0, tileRequests + ' requests');
	}
	{
		jar.value = '';
		L.reset(L.GEO);
		L.setElevSource('dem');
		// **A BURST OF DRAWING IS ONE BATCH.** Ten junctions in a few seconds is ten addNode() calls
		// for ten points almost certainly on the same tile; ten requests would be nine spent on
		// nothing, with the consent-gated third-party call on the critical path of the gesture.
		for (let i = 0; i < 6; i++) {
			L.addNode('junction', 0, 0);
			L.place('J' + (i + 1), -122.4 + i * 0.001, 37.8);
		}
		ok('six nodes drawn in a burst are one queue', L.queueLength() === 6, L.queueLength());
		confirmAnswers = [true];   // the consent question, asked once per browser
		confirmTexts = [];
		tileRequests = 0;
		byId.lpn_map_notice.textContent = '';   // the refusal above is not this block's news
		L.flushNewNodes();
		await settle();
		ok('...answered by ONE tile request, not six', tileRequests === 1, tileRequests + ' requests');
		ok('...and every one of them has an elevation now',
			['J1', 'J2', 'J3', 'J4', 'J5', 'J6'].every(id => typeof L.elev(id) === 'number'),
			JSON.stringify(['J1', 'J2', 'J3', 'J4', 'J5', 'J6'].map(id => L.elev(id))));
		// **QUIET.** A node being born must not narrate itself; the elevations simply appear. The
		// menu row's own "Reading the land surface…" and its done-line are what this replaced.
		ok('...and it said nothing, because nothing went wrong', noticeText() === '',
			JSON.stringify(noticeText()));
	}
	{
		// The setting is off by default, and off means exactly the old behaviour.
		jar.value = '';
		L.reset(L.GEO);
		tileRequests = 0;
		L.setElevSource('value');
		L.addNode('junction', 0, 0);
		L.place('J1', -122.4, 37.8);
		ok('with the setting off a node still takes the typed default',
			L.elev('J1') === 0 && L.queueLength() === 0, String(L.elev('J1')));
		// And a GRID project cannot read the Earth however the setting is set.
		L.reset(null);
		L.setElevSource('dem');
		L.addNode('junction', 10, 10);
		ok('a grid project ignores the setting entirely',
			L.elev('J1') === 0 && L.queueLength() === 0, String(L.elev('J1')));
	}

	{
		// **A 600 ms TIMER OUTLIVES A TAB SWITCH.** The queue holds IDS, and an id resolves against
		// whatever document is open when it fires -- so a node drawn as J1 here, and a switch to a
		// project with its own J1, would write an elevation into a network nobody was looking at
		// from a place they never drew. Dropping a MISSING id cannot catch that: the collision is
		// between two ids that both exist.
		jar.value = '';
		L.reset(L.GEO);
		L.setElevSource('dem');
		L.addNode('junction', 0, 0);
		L.place('J1', -122.4, 37.8);
		ok('the node is queued', L.queueLength() === 1, L.queueLength());
		L.switchProject();
		confirmAnswers = [true];
		tileRequests = 0;
		L.flushNewNodes();
		await settle();
		ok('a project switch before the timer fires sends nothing',
			tileRequests === 0, tileRequests + ' requests');
		ok('...and leaves the node it was about untouched', L.elev('J1') === undefined,
			String(L.elev('J1')));
	}

	// ---- 6b2. GROUND ELEVATION THAT FOLLOWS THE DEM (Task 867) ---------------------------------
	// The stub's terrain is a plane (surface()), so the elevation a node should hold is known in advance from where it stands.
	let breakId = null;
	{
		const want = (lon, lat) => +(surface(lon, lat) * FT).toFixed(2);
		const near = (v, w) => typeof v === 'number' && Math.abs(v - w) < 25;   // one pixel of the plane is about 10 m of ground; the plane slopes
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		L.setElevSource('follow');
		L.mark(L.addNode('junction', 0, 0)); L.place('J1', -122.4, 37.8);
		L.mark(L.addNode('junction', 0, 0)); L.place('J2', -122.4, 37.801);
		L.mark(L.addNode('tank', 0, 0)); L.place('T1', -122.4, 37.802);
		L.mark(L.addNode('reservoir', 0, 0)); L.place('R1', -122.4, 37.803);
		ok('867: nodes placed under Mapbox DEM, with Follow DEM, are ticked; a reservoir does not',
			L.node('J1').demFollow === true && L.node('J2').demFollow === true && L.node('T1').demFollow === true && !L.node('R1').demFollow,
			JSON.stringify(['J1', 'J2', 'T1', 'R1'].map(id => !!L.node(id).demFollow)));
		confirmAnswers = [true];
		L.flushNewNodes();
		await settle();
		ok('867: the placement fill read the DEM for the junctions and the tank', ['J1', 'J2', 'T1'].every(id => typeof L.elev(id) === 'number'),
			JSON.stringify(['J1', 'J2', 'T1'].map(id => L.elev(id))));
		L.buildTank('T1');
		const tank0 = { b: L.node('T1').bottomElev, l: L.node('T1')._level, lo: L.node('T1').minLevel, hi: L.node('T1').maxLevel };

		// A move refills the elevation at the new spot, once the move settles.
		const e1 = L.elev('J1');
		const xy1 = [L.node('J1').x, L.node('J1').y];
		L.snapshot();
		L.move('J1', -122.3, 37.9);
		ok('867: a move queues the follower and does not fetch on the spot', L.movedQueued() === 1 && L.elev('J1') === e1);
		tileRequests = 0;
		L.flushMoved();
		await settle();
		ok('867: the moved junction now holds the DEM elevation of its new spot', near(L.elev('J1'), want(-122.3, 37.9)) && L.elev('J1') !== e1,
			JSON.stringify({ was: e1, now: L.elev('J1'), want: want(-122.3, 37.9) }));
		ok('867: ...with one tile request and no network', tileRequests === 1 && realFetches === 0, tileRequests + ' requests');
		ok('867: ...and it still follows', L.node('J1').demFollow === true);

		// Undo takes the move and the refill back together.
		L.undo();
		ok('867: Undo restores the old place and the old elevation together',
			L.elev('J1') === e1 && L.node('J1').x === xy1[0] && L.node('J1').y === xy1[1] && L.node('J1').demFollow === true, String(L.elev('J1')));
		L.move('J1', -122.4, 37.8);   // back where it stood, for the next checks
		L.flushMoved(); await settle();

		// A typed elevation sticks.
		L.type('J2', 77);
		ok('867: typing an elevation ends the following', !L.node('J2').demFollow);
		L.move('J2', -122.3, 37.9);
		L.flushMoved(); await settle();
		ok('867: a typed elevation stays when the node is moved', L.elev('J2') === 77, String(L.elev('J2')));

		// A tank's ground follows; its base and levels do not.
		L.move('T1', -122.3, 37.92);
		L.flushMoved(); await settle();
		const t = L.node('T1');
		ok('867: a moved tank takes the DEM elevation of its new ground', near(t.elev, want(-122.3, 37.92)), String(t.elev));
		ok('867: ...and its base elevation and levels stay put', t.bottomElev === tank0.b && t._level === tank0.l && t.minLevel === tank0.lo && t.maxLevel === tank0.hi,
			JSON.stringify({ b: t.bottomElev, l: t._level, lo: t.minLevel, hi: t.maxLevel }));

		// A reservoir is excluded: it is not queued and its elevation is not rewritten.
		L.setElev('R1', 321);
		L.move('R1', -122.3, 37.95);
		ok('867: a moved reservoir is not queued', L.movedQueued() === 0);
		L.flushMoved(); await settle();
		ok('867: ...and keeps its elevation', L.elev('R1') === 321, String(L.elev('R1')));

		// A node built by addNode() alone (an import, a paste, a Well's or an assembly's own) is not placed by the user and is not marked.
		const j9 = L.addNode('junction', 0, 0).id; L.place(j9, -122.4, 37.81);
		ok('867: addNode() alone does not mark (imports, pastes and assembly nodes are not placed)', !L.node(j9).demFollow);

		// A pending refill waits for a fill that is on the wire, quietly, and is then made (it is not lost to the busy refusal).
		{
			const j10 = L.addNode('junction', 0, 0).id; L.place(j10, -122.45, 37.8);
			const before10 = L.elev('J1');
			L.move('J1', -122.25, 37.85);
			L.flushNewNodes();   // the new-node fill of J10 is on the wire now
			byId.lpn_map_notice.textContent = '';
			L.flushMoved();
			ok('867: a refill meeting a fill in flight keeps its ids and says nothing', L.movedQueued() === 1 && noticeText() === '' && L.elev('J1') === before10,
				JSON.stringify({ q: L.movedQueued(), n: noticeText() }));
			await settle();
			await new Promise(r => setTimeout(r, 900));   // the retry timer
			await settle();
			ok('867: ...and it is made once the other fill has finished', near(L.elev('J1'), want(-122.25, 37.85)) && L.movedQueued() === 0, String(L.elev('J1')));
			ok('867: ...with no "already being filled" notice', noticeText().indexOf(PC.lpn_terrain_busy) < 0, noticeText());
		}

		// A drag still holding the button is not the end of the move.
		{
			const e = L.elev('J1');
			L.setDrag({ type: 'node' });
			L.move('J1', -122.15, 37.9);
			tileRequests = 0;
			L.flushMoved(); await settle();
			ok('867: no refill while a drag is active', tileRequests === 0 && L.elev('J1') === e && L.movedQueued() === 1);
			L.setDrag(null);
			L.flushMoved(); await settle();
			ok('867: the refill is made once the drag has ended', near(L.elev('J1'), want(-122.15, 37.9)) && L.elev('J1') !== e, String(L.elev('J1')));
		}

		// An Undo while the refill is on the wire cancels it. Undo and Redo queue nothing: the snapshot holds the place and the elevation together.
		{
			const e = L.elev('J1'), xy = [L.node('J1').x, L.node('J1').y];
			L.snapshot();
			L.move('J1', -122.05, 37.95);
			L.flushMoved();
			L.undo();   // before the tile answers
			await settle();
			ok('867: an Undo before the refill lands cancels it (place and elevation both as before)', L.elev('J1') === e && L.node('J1').x === xy[0] && L.node('J1').y === xy[1], String(L.elev('J1')));
			ok('867: ...and the Undo queued no refill', L.movedQueued() === 0);
			// Landed refill, then Undo and Redo: the moved place comes back with the refilled elevation, and nothing is fetched.
			L.snapshot();
			L.move('J1', -122.0, 37.96);
			L.flushMoved(); await settle();
			const eNew = L.elev('J1'), xNew = L.node('J1').x;
			ok('867: the refill landed', near(eNew, want(-122.0, 37.96)));
			tileRequests = 0;
			L.undo();
			ok('867: Undo takes back the place and the refilled elevation together, queueing nothing', L.node('J1').x !== xNew && L.elev('J1') === e && L.movedQueued() === 0, String(L.elev('J1')));
			L.redo();
			ok('867: Redo restores the moved place with the refilled elevation, queueing nothing', L.node('J1').x === xNew && L.elev('J1') === eNew && L.movedQueued() === 0, String(L.elev('J1')));
			L.flushMoved(); await settle();
			ok('867: ...and nothing was fetched for either', tileRequests === 0, tileRequests + ' requests');
		}

		// In a scenario: a move and an Undo leave no elevation override, and Base is untouched.
		{
			const baseElev = L.elev('J1'), baseX = L.node('J1').x;
			L.inScenario('s4');
			L.snapshot();
			L.move('J1', -121.0, 38.4);
			L.flushMoved(); await settle();
			const ov = L.ovOf('J1') || {};
			ok('867: in a scenario the move and the refill are the scenario\'s own overrides, Base untouched', typeof ov.elev === 'number' && typeof ov.x === 'number' && L.node('J1').elev === baseElev && L.node('J1').x === baseX, JSON.stringify(ov));
			L.undo();
			const ov2 = L.ovOf('J1') || {};
			ok('867: Undo in the scenario leaves no elevation override and no moved place', !('elev' in ov2) && !('x' in ov2) && L.node('J1').elev === baseElev && L.movedQueued() === 0, JSON.stringify(ov2));
			L.inScenario('base');
		}

		// A node inserted on a pipe is a placed node, and follows.
		{
			const a = L.addNode('junction', 0, 0).id, b = L.addNode('junction', 0, 0).id;
			L.place(a, -122.4, 37.7); L.place(b, -122.4, 37.72);
			const pipe = L.addPipe(a, b);
			const mid = L.breakMark(pipe.id, L.node(a).x, (L.node(a).y + L.node(b).y) / 2);
			ok('867: a node inserted on a pipe is marked', mid.demFollow === true);
			breakId = mid.id;
		}

		// An edit between the move and the refill: the refill is a step of its own, so Undo of the edit cannot swallow it.
		{
			L.snapshot();
			L.move('J1', -121.95, 38.0);
			const eMid = L.elev('J1');
			L.snapshot();   // some other edit, between
			L.flushMoved(); await settle();
			const eNew = L.elev('J1');
			ok('867: the refill landed after the intervening edit', near(eNew, want(-121.95, 38.0)) && eNew !== eMid);
			const xMoved = L.node('J1').x;
			L.undo();   // takes back the refill alone
			ok('867: Undo takes the refill back as a step of its own, the place staying moved', L.elev('J1') === eMid && L.node('J1').x === xMoved);
			L.undo();
			L.undo();
		}

		// A move in another scenario than the refill goes out for: dropped, and the node says it kept its elevation.
		{
			L.snapshot();
			const e = L.elev('J1');
			L.move('J1', -121.9, 38.05);
			L.inScenario('s2');
			byId.lpn_map_notice.textContent = '';
			L.flushMoved(); await settle();
			ok('867: a scenario change before the refill drops it and says so', L.elev('J1') === e && noticeText().indexOf('J1') >= 0, noticeText());
			L.inScenario('base');
		}

		// A move off the terrain map: the old elevation stays, and the visitor is told.
		{
			const e = L.elev('J1');
			byId.lpn_map_notice.textContent = '';
			L.move('J1', 0, 86.9);
			L.flushMoved(); await settle();
			ok('867: a follower moved off the terrain map keeps its elevation and says so', L.elev('J1') === e && noticeText().indexOf('J1') >= 0, noticeText());
		}

		// A tank with a BLANK Base elevation (its base is "at the ground"): the base is fixed at the old ground first, so the water surface does not move.
		{
			const t2id = L.mark(L.addNode('tank', 0, 0)).id; L.place(t2id, -122.4, 37.83);
			L.flushNewNodes(); await settle();
			const t2 = L.node(t2id), ground0 = t2.elev, level0 = t2._level;
			ok('867: the new tank has a blank base', t2.bottomElev === undefined && typeof ground0 === 'number');
			L.snapshot();
			L.move(t2id, -122.3, 37.99);
			L.flushMoved(); await settle();
			ok('867: its ground follows, and its base stays where the ground was', near(t2.elev, want(-122.3, 37.99)) && t2.bottomElev === ground0 && L.tankBase(t2id) === ground0 && t2._level === level0,
				JSON.stringify({ elev: t2.elev, base: t2.bottomElev, ground0 }));
			L.undo();
			ok('867: Undo leaves the base blank, as it was, and the ground as it was', L.node(t2id).bottomElev === undefined && L.node(t2id).elev === ground0 && L.movedQueued() === 0,
				JSON.stringify({ base: L.node(t2id).bottomElev, elev: L.node(t2id).elev }));
			L.redo();
		}

		// A scenario's own Follow DEM: typing an elevation there turns it off in that scenario only (an ordinary override, as Elevation is);
		// clearing the override returns to Base's tick; a reservoir made of a follower loses it.
		{
			const n = L.node('J2');
			n.demFollow = true;   // J2 had a typed elevation in Base; tick it again by hand
			L.inScenario('s2');
			ok('867: Base\'s tick shows in a scenario', L.following('J2') === true);
			L.type('J2', 55);
			ok('867: typing an elevation in a scenario turns Follow DEM off there, as an override', L.following('J2') === false && L.ovOf('J2').demFollow === false && n.demFollow === true, JSON.stringify(L.ovOf('J2')));
			L.inScenario('base');
			ok('867: ...and Base is still ticked', L.following('J2') === true);
			L.inScenario('s2');
			L.clearOverride('J2', 'demFollow');
			ok('867: clearing the scenario\'s override returns the scenario to Base\'s tick', L.following('J2') === true && !('demFollow' in L.ovOf('J2')));
			L.inScenario('base');
			L.retype(n, 'reservoir');
			ok('867: a follower turned into a reservoir loses the tick', !n.demFollow && L.following('J2') === false);
			L.retype(n, 'junction');
			ok('867: ...and turning it back does not resume following', !n.demFollow);
		}

		// Save and reload keep the mark.
		const saved = L.serialize();
		ok('867: the saved project carries the mark on the followers and not on the typed node or reservoir',
			saved.nodes.filter(n => n.demFollow).map(n => n.id).sort().join() === ['J1', 'T1', 'T2', breakId].sort().join(), saved.nodes.filter(n => n.demFollow).map(n => n.id).join());
		L.reopen(saved);
		const e1b = L.elev('J1');
		L.move('J1', -122.2, 37.97);
		ok('867: after reload a move still queues the follower', L.movedQueued() === 1);
		L.flushMoved(); await settle();
		ok('867: ...and refills it', near(L.elev('J1'), want(-122.2, 37.97)) && L.elev('J1') !== e1b, String(L.elev('J1')));
	}
	{
		// Only nodes placed under the setting follow: not ones that already existed, not ones placed under the plain DEM source.
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		L.setElevSource('value');
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.8);
		L.setElevSource('dem');
		L.addNode('junction', 0, 0); L.place('J2', -122.4, 37.801);
		L.setElevSource('follow');
		const before = L.elev('J1');
		L.move('J1', -122.3, 37.9); L.move('J2', -122.3, 37.9);
		ok('867: a node that existed before, and one placed under plain Mapbox DEM, do not follow',
			!L.node('J1').demFollow && !L.node('J2').demFollow && L.movedQueued() === 0 && L.elev('J1') === before);
		// An imported node (a file with no mark) is the same: a reopened project without the mark queues nothing.
		const file = L.serialize();
		file.nodes.forEach(n => { delete n.demFollow; });
		L.reopen(file);
		L.move('J1', -122.2, 37.9);
		ok('867: an imported node does not follow', L.movedQueued() === 0);
	}

	// ---- 6b3. THE FOLLOW DEM TICK, ON EVERY DOOR (Task 867; Tom, 2026-12-16) ----------------------
	const atOnce = async () => { await new Promise(r => setTimeout(r, 30)); await settle(); };   // the zero-delay timer a tick sets, then the stubbed tiles
	{
		const want = (lon, lat) => +(surface(lon, lat) * FT).toFixed(2);
		const near = (v, w) => typeof v === 'number' && Math.abs(v - w) < 25;
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		L.setElevSource('value');
		ok('867: Elevation source offers three values, the third being the Follow DEM one', L.sourceOptions().join() === 'value,dem,follow', L.sourceOptions().join());
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.8);
		L.addNode('junction', 0, 0); L.place('J2', -122.4, 37.801);
		L.addNode('tank', 0, 0); L.place('T1', -122.4, 37.802);
		L.addNode('reservoir', 0, 0); L.place('R1', -122.4, 37.803);
		L.setElev('J1', 111); L.setElev('J2', 222);
		ok('867: nothing placed under Typed value is ticked', ['J1', 'J2', 'T1', 'R1'].every(id => !L.following(id)));

		// Ticking reads the DEM at once, over the typed number, in one undo step.
		tileRequests = 0;
		confirmAnswers = [true];
		ok('867: ticking a junction is accepted', L.tick('J1', true) === true);
		ok('867: ...and the tick shows at once', L.following('J1') === true && L.node('J1').demFollow === true);
		await atOnce();
		ok('867: the junction\'s elevation is the DEM reading of where it stands', near(L.elev('J1'), want(-122.4, 37.8)) && L.elev('J1') !== 111, String(L.elev('J1')));
		ok('867: ...from one request', tileRequests === 1 && realFetches === 0, tileRequests + ' requests');
		L.undo();
		ok('867: one Undo takes back the tick and the reading together', L.elev('J1') === 111 && !L.following('J1') && L.movedQueued() === 0, JSON.stringify({ e: L.elev('J1'), f: L.following('J1') }));
		L.redo();
		ok('867: Redo ticks it again without a second request', L.following('J1') === true && L.movedQueued() === 0);

		// A tank ticks too; its Base elevation and levels are not touched by the reading.
		L.buildTank('T1');
		const tk0 = { b: L.node('T1').bottomElev, l: L.node('T1')._level };
		L.tick('T1', true); await atOnce();
		ok('867: a tank\'s ground reads the DEM when ticked', near(L.elev('T1'), want(-122.4, 37.802)), String(L.elev('T1')));
		ok('867: ...and its base and levels do not move', L.node('T1').bottomElev === tk0.b && L.node('T1')._level === tk0.l);

		// A reservoir never follows, on any door.
		byId.lpn_map_notice.textContent = '';
		ok('867: a reservoir refuses the tick', L.tick('R1', true) === false && !L.following('R1') && !L.node('R1').demFollow);
		ok('867: ...and says so', noticeText().indexOf(PC.lpn_follow_unavailable) >= 0, noticeText());
		ok('867: the Reservoirs table has no Follow DEM column', !L.tableCols('reservoirs').some(c => c.key === 'demFollow'));
		ok('867: Find offers no Follow DEM under Reservoir', L.findProps('reservoir').indexOf('demFollow') < 0);
		ok('867: Replace never offers Follow DEM as a property (it is a source of Elevation)', ['reservoir', 'junction', 'tank'].every(sc => L.replaceProps(sc).indexOf('demFollow') < 0));

		// Typing a number turns it off, and the typed number stays through a move.
		L.type('J1', 99);
		ok('867: typing an Elevation clears the tick', !L.following('J1') && L.node('J1').demFollow === undefined && L.elev('J1') === 99);
		L.move('J1', -122.3, 37.9);
		ok('867: an unticked node is not queued by a move', L.movedQueued() === 0);
		L.flushMoved(); await atOnce();
		ok('867: ...and keeps the typed elevation', L.elev('J1') === 99);
		// A node ticked and then moved is refilled.
		L.tick('J1', true); await atOnce();
		L.move('J1', -122.2, 37.95);
		ok('867: a ticked node is queued by a move', L.movedQueued() === 1);
		L.flushMoved(); await atOnce();
		ok('867: ...and refilled at the new spot', near(L.elev('J1'), want(-122.2, 37.95)), String(L.elev('J1')));
		// Untick leaves the elevation where it is.
		const eKeep = L.elev('J1');
		L.tick('J1', false);
		ok('867: unticking leaves the elevation and removes the property', !L.following('J1') && L.node('J1').demFollow === undefined && L.elev('J1') === eKeep);

		// Tables: a Follow DEM column on junctions and tanks, reading and writing through the same door.
		{
			const col = L.tableCols('junctions').filter(c => c.key === 'demFollow')[0];
			ok('867: the Junctions table has a Follow DEM column, a tick', !!col && col.bool === true && col.prop === 'demFollow' && L.tableCols('tanks').some(c => c.key === 'demFollow'));
			ok('867: ...heading text', PC[col.label] === 'Follow DEM', String(PC[col.label]));
			ok('867: the cell reads the node', col.get(L.node('J2')) === false && col.get(L.node('J1')) === false);
			col.set(L.node('J2'), true); await atOnce();
			ok('867: ticking the cell ticks the node and reads the DEM', L.following('J2') === true && near(L.elev('J2'), want(-122.4, 37.801)), String(L.elev('J2')));
			ok('867: the cell reads ticked', col.get(L.node('J2')) === true);
		}

		// Find and replace: a yes/no row for junctions and tanks, setting many at once.
		{
			ok('867: Find offers Follow DEM under Junction and Tank', L.findProps('junction').indexOf('demFollow') >= 0 && L.findProps('tank').indexOf('demFollow') >= 0);
			ok('867: Find reads it as yes and no', L.findFollowers('junction', 'yes').join() === 'J2' && L.findFollowers('junction', 'no').join() === 'J1');
			L.addNode('junction', 0, 0); L.place('J3', -122.4, 37.804);
			L.setElev('J1', 10); L.setElev('J3', 30);
			tileRequests = 0;
			const n = L.replaceFollow('junction', 'yes'); await atOnce();
			ok('867: Replace Elevation from Mapbox DEM with Follow DEM ticks the nodes that were not ticked', n === 3 && L.following('J1') && L.following('J2') && L.following('J3'), String(n));
			ok('867: ...and each reads the DEM, in one batch of requests', near(L.elev('J3'), want(-122.4, 37.804)) && near(L.elev('J1'), want(-122.2, 37.95)) && tileRequests <= 2, tileRequests + ' requests');
			const m = L.replaceFollow('junction', 'no'); await atOnce();
			ok('867: Replace Elevation from Mapbox DEM (once) reads them all and clears the ticks', m === 3 && !L.following('J1') && !L.following('J2') && !L.following('J3') && near(L.elev('J3'), want(-122.4, 37.804)), String(m));
		}

		// Save and reload keep the tick; a scenario override is part of the project.
		{
			L.tick('J1', true); await atOnce();
			L.inScenario('s5'); L.tick('J1', false);
			ok('867: unticking in a scenario is an override and Base stays ticked', !L.following('J1') && L.ovOf('J1').demFollow === false && L.node('J1').demFollow === true);
			L.inScenario('base');
			const saved = L.serialize();
			L.reopen(saved);
			ok('867: the project file keeps the tick and the scenario override', L.following('J1') === true && L.node('J1').demFollow === true);
			L.inScenario('s5');
			ok('867: ...in the scenario too', L.following('J1') === false);
			L.inScenario('base');
		}

		// The .inp: written as a comment, read back, and absent when nothing follows.
		{
			L.addNode('junction', 0, 0); L.place('J4', -122.4, 37.805);
			L.tick('J2', true); L.tick('T1', true); await atOnce();
			const inp = L.exportInp();
			const line = (inp.split('\n').filter(l => /^;FOLLOWDEM:/.test(l)) || [])[0] || '';
			ok('867: the .inp carries a ;FOLLOWDEM: comment naming the ticked junctions and tanks', /^;FOLLOWDEM: /.test(line) && line.split(/\s+/).slice(1).sort().join() === L.followers().join(), line);
			ok('867: ...never a reservoir', line.indexOf('R1') < 0);
			const back = L.importInp(inp);
			const got = back.nodes.filter(n => n.demFollow).map(n => n.id).sort().join();
			ok('867: reading the .inp back restores the ticks', got === L.followers().join(), got + ' vs ' + L.followers().join());
			ok('867: ...and an exported scenario writes its own state', (function () { L.inScenario('s5'); const t = L.exportInp(); L.inScenario('base'); return /;FOLLOWDEM: [^\n]*/.exec(t) === null || !/;FOLLOWDEM:[^\n]*\bJ1\b/.test(t); }()));
			// Nothing follows: no comment at all, so a plain file is character-exact.
			L.followers().forEach(id => L.tick(id, false));
			ok('867: nothing ticked, no ;FOLLOWDEM: line', L.exportInp().indexOf(';FOLLOWDEM') < 0);
		}
	}

	// ---- 6b4. A PASTED NODE THAT FOLLOWS READS THE DEM WHERE IT LANDS; THE TICK IS ON THE ELEVATION ROW (Task 867) ----
	{
		const want = (lon, lat) => +(surface(lon, lat) * FT).toFixed(2);
		const near = (v, w) => typeof v === 'number' && Math.abs(v - w) < 25;
		const wait = async () => { await new Promise(r => setTimeout(r, 30)); await settle(); };
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		L.setElevSource('value');
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.8);
		const before = L.followers().length;
		// Paste a new row whose Follow DEM cell says Yes and whose Elevation carries the copied number.
		const row = { id: 'J7', axis1: '37.9', axis2: '-122.3', elev: '5', demFollow: 'Yes' };
		L.snapshot();
		L.pasteRow('junctions', row);
		const n7 = L.node('J7');
		ok('867: a pasted junction row is made and ticked', !!n7 && L.following('J7') === true, JSON.stringify(n7 && { x: n7.x, y: n7.y, f: n7.demFollow }));
		await wait();
		ok('867: ...and reads the DEM at the place it landed, over the copied number', n7 && near(L.elev('J7'), want(-122.3, 37.9)) && L.elev('J7') !== 5, String(L.elev('J7')));
		// One Undo takes the paste back whole: the node and its reading.
		L.undo();
		ok('867: one Undo takes the paste and the reading together', !L.node('J7') && L.movedQueued() === 0 && L.followers().length === before, String(!!L.node('J7')));
		L.redo();
		ok('867: Redo brings the pasted node back with its reading, fetching nothing', !!L.node('J7') && near(L.elev('J7'), want(-122.3, 37.9)) && L.movedQueued() === 0);
		// Where the DEM cannot be read (no token on this server) the copied elevation and the tick are kept, as for a move.
		const tokenKey = 'lpn_mapbox_token', hadToken = PC[tokenKey];
		PC[tokenKey] = '';
		L.snapshot();
		L.pasteRow('junctions', { id: 'J8', axis1: '37.91', axis2: '-122.31', elev: '7', demFollow: 'Yes' });
		await wait();
		ok('867: with no DEM available a pasted ticked node keeps the copied elevation and the tick', !!L.node('J8') && L.node('J8').demFollow === true && L.elev('J8') === 7, JSON.stringify(L.node('J8') && { e: L.elev('J8'), f: L.node('J8').demFollow }));
		// Where a node already follows the doors stay, so the tick can be cleared; ticking another is refused with the reason.
		L.openPopupFor('J8');
		const lab = L.popupRowText('J8');
		ok('867: with no DEM the ticked node\'s tick is shown, enabled', !!lab && lab.inputs[0].checked === true && lab.inputs[0].disabled === false);
		ok('867: ...and the Junctions table and Find still offer Follow DEM, because nodes follow', L.tableCols('junctions').some(c => c.key === 'demFollow') && L.findProps('junction').indexOf('demFollow') >= 0);
		byId.lpn_map_notice.textContent = '';
		ok('867: ...ticking another is refused, with the reason', L.tick('J1', true) === false && noticeText().indexOf(PC.lpn_follow_unavailable) >= 0, noticeText());
		ok('867: ...and unticking works', L.tick('J8', false) === true && !L.following('J8'));
		// With no follower anywhere there is no door.
		L.followers().forEach(id => { L.tick(id, false); });
		L.openPopupFor('J8');
		ok('867: with no DEM and no follower the popup has no tick', !L.popupRowText('J8'));
		ok('867: ...the Junctions table has no Follow DEM column and Find offers none', !L.tableCols('junctions').some(c => c.key === 'demFollow') && L.findProps('junction').indexOf('demFollow') < 0);
		PC[tokenKey] = hadToken;
		// The row: Elevation's own label holds the tick, its words, and the number box, in that order; no separate tick row.
		L.openPopupFor('J1');
		const lab3 = L.popupRowText('J1');
		const kids = lab3 ? lab3.inputs.map(i => i.type) : [];
		ok('867: the tick is inside the Elevation row\'s label, before its number box', kids.length === 2 && kids[0] === 'checkbox' && kids[1] === 'number', kids.join());
		ok('867: its words are Follow DEM', /Follow DEM/.test(lab3.label.textContent), lab3.label.textContent);
		// Paste properties onto a node carries the tick too.
		L.addNode('junction', 0, 0); L.place('J9', -122.2, 37.95);
		L.tick('J1', true); await wait();
		L.pasteProps('J1', 'J9'); await wait();
		ok('867: pasting properties onto a node carries the tick and reads the DEM there', L.following('J9') === true && near(L.elev('J9'), want(-122.2, 37.95)), String(L.elev('J9')));
	}

	// ---- 6b3. REVIEW LEFTOVERS: Use DEM, one `?`, Redo, Clear override (Task 867) ----------------
	{
		const want = (lon, lat) => +(surface(lon, lat) * FT).toFixed(2);
		const near = (v, w) => typeof v === 'number' && Math.abs(v - w) < 25;
		const wait = async () => { await new Promise(r => setTimeout(r, 30)); await settle(); };
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		L.setElevSource('follow');
		L.mark(L.addNode('junction', 0, 0)); L.place('J1', -122.4, 37.8);
		L.mark(L.addNode('junction', 0, 0)); L.place('J2', -122.4, 37.81);
		L.mark(L.addNode('junction', 0, 0)); L.place('J3', -122.4, 37.82);
		confirmAnswers = [true];
		L.flushNewNodes(); await settle();
		// Use DEM is a reading, not typing: the tick stays. Reading first, then writing.
		L.openPopupFor('J1');
		const row = L.popupRowText('J1');
		const tipOf = el => el.title || (el.getAttribute && el.getAttribute('data-bs-original-title')) || '';   // an armed tip keeps its text there
		const countTips = row => (function count(e) { return ((e.className || '').split(/\s+/).indexOf('ec-tip') >= 0 ? 1 : 0) + (e.children || []).reduce((t, c) => t + count(c), 0); })(row.label);
		ok('867: a junction\'s Elevation label has exactly one ?, the Follow DEM tip', countTips(row) === 1 && row.label.children.some(function (c) { return c.className === 'ec-help' && tipOf(c) === PC.lpn_field_dem_follow_tip; }), String(countTips(row)));
		L.mark(L.addNode('tank', 0, 0)); L.place('T1', -122.4, 37.83);
		L.openPopupFor('T1');
		const trow = L.popupRowText('T1');
		ok('867: a tank\'s Elevation label has exactly one ?, its own tip then the Follow DEM tip', countTips(trow) === 1 && trow.label.children.some(function (c) { return c.className === 'ec-help' && tipOf(c) === PC.lpn_tank_ground_elev_tip + ' ' + PC.lpn_field_dem_follow_tip; }), String(countTips(trow)));
		L.openPopupFor('J1');
		{
			// Typing an Elevation in the open box clears the tick in the box at once, with no reselecting; the next click reads the DEM.
			const r = L.popupRowText('J1'), chk = r.inputs[0], num = r.inputs[1];
			ok('867: the open box starts with the tick selected', chk.checked === true);
			num.value = '123';
			(num._listeners.change || []).forEach(function (f) { f({ target: num }); });
			ok('867: typing an Elevation and leaving the box clears the tick in the open box', L.following('J1') === false && chk.checked === false, String(chk.checked));
			chk.checked = true;
			(chk._listeners.change || []).forEach(function (f) { f({ target: chk }); });
			await wait();
			ok('867: ...and the next click reads the DEM', L.following('J1') === true && L.elev('J1') !== 123, String(L.elev('J1')));
		}
		L.openPopupFor('J1');
		ok('867: the Follow DEM tip rides on the tick as a title', row.inputs[0].title === PC.lpn_field_dem_follow_tip && !!PC.lpn_field_dem_follow_tip, JSON.stringify(row.inputs[0].title));
		L.openPopupFor('J1');
		L.popupButtons().filter(b => /Use DEM/.test(b.textContent))[0]._listeners.click[0]();
		await settle();
		ok('867: Use DEM leaves the Follow DEM tick on', L.following('J1') === true && L.node('J1').demFollow === true);
		L.openPopupFor('J1');
		L.popupButtons().filter(b => /Use DEM/.test(b.textContent))[0]._listeners.click[0]();
		await settle();
		ok('867: ...also when a reading is already in hand', L.following('J1') === true);
		L.type('J1', 5);
		ok('867: typing still clears the tick', L.following('J1') === false);

		// The tank placed above queued its own new-node fill, which the page fires on a 600 ms timer. Left to that timer it fires
		// whenever the wall clock gets there (on a loaded machine, in the middle of this block) and pushes an undo step that
		// empties the redo stack. Fire it now, deterministically, and let its answer land before the steps below.
		L.flushNewNodes(); await settle();
		// Redo of a move whose refill was dropped by the Undo: the follower is refilled at the redone place.
		const e2 = L.elev('J2');
		L.snapshot();
		L.move('J2', -122.3, 37.9);
		L.flushMoved();
		L.undo();
		await settle();   // the answer arrives and is dropped: it was for a state that is gone
		ok('867: Undo before the refill leaves the old place and elevation', L.elev('J2') === e2);
		L.redo();
		ok('867: Redo to a place its elevation was not read for queues the refill', L.movedQueued() === 1 && L.elev('J2') === e2, L.movedIds());
		L.flushMoved(); await settle();
		ok('867: ...and J2 then holds the elevation of the redone place', near(L.elev('J2'), want(-122.3, 37.9)) && L.elev('J2') !== e2, String(L.elev('J2')));
		L.undo();
		ok('867: ...in the redone step: one Undo returns the old elevation', L.elev('J2') === e2, String(L.elev('J2')));
		L.redo();
		ok('867: Redo of a move whose refill had arrived queues nothing', L.movedQueued() === 0);

		// Clear override on a follower's place in a scenario: back at Base's place, refilled there.
		{
			const e3 = L.elev('J3');
			L.inScenario('s9');
			L.snapshot();
			L.move('J3', -121.0, 38.4);
			L.flushMoved(); await settle();
			ok('867: the scenario holds J3 elsewhere with its own elevation', near(L.ovOf('J3').elev, want(-121.0, 38.4)), JSON.stringify(L.ovOf('J3')));
			L.clearOverride('J3', 'x');
			L.clearOverride('J3', 'y');
			ok('867: clearing a follower\'s place override queues a refill', L.movedQueued() === 1);
			L.flushMoved(); await settle();
			ok('867: ...and the scenario elevation is that of Base\'s place', near(L.elev('J3'), want(-122.4, 37.82)) && Math.abs(L.elev('J3') - e3) < 25, String(L.elev('J3')));
			L.inScenario('base');
		}
	}

	// ---- 6c. FIND AND REPLACE, WITH ELEVATION SET TO FROM DEM -----------------------------------
	{
		jar.value = '';
		L.reset(L.GEO);
		L.setElevSource('value');
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.80);
		L.addNode('junction', 0, 0); L.place('J2', -122.4, 37.81);
		// **NUMBERS A PERSON PUT THERE**, which is the whole difference between this door and the
		// menu row: Replace exists to change what is already there, the user chose the property and
		// the set, and the preview says how many before anything happens.
		L.setElev('J1', 111);
		L.setElev('J2', 222);
		tileRequests = 0;
		confirmAnswers = [true];   // consent; the fill itself asks nothing on this door
		const asked = L.replace('elev', 'dem');
		await settle();
		ok('Replace with From DEM asks for every node the query found', asked === 2, asked);
		ok('...and overwrites the numbers that were there',
			L.elev('J1') !== 111 && L.elev('J2') !== 222 &&
			typeof L.elev('J1') === 'number' && typeof L.elev('J2') === 'number',
			L.elev('J1') + ', ' + L.elev('J2'));
		// **AND IT IS ONE UNDO STEP**, taken inside terrainFillElevations() where the numbers
		// actually arrive -- not one here as well, which would put an empty step on the stack.
		L.undo();
		ok('...and one undo puts both back', L.elev('J1') === 111 && L.elev('J2') === 222,
			L.elev('J1') + ', ' + L.elev('J2'));
	}
	{
		// The source is only ever offered for Elevation, and switching property must not leave it
		// armed -- a Replace marked 'dem' on Diameter would be a write nobody asked for.
		jar.value = '';
		L.reset(L.GEO);
		L.addNode('junction', 0, 0);
		L.place('J1', -122.4, 37.8);
		L.setElev('J1', 55);
		tileRequests = 0;
		confirmAnswers = [true];
		const n = L.replace('demand', 'dem');
		await settle();
		ok('a DEM source on a property that is not Elevation sends nothing',
			tileRequests === 0, tileRequests + ' requests');
		ok('...and leaves the elevation exactly as it was', L.elev('J1') === 55, String(L.elev('J1')));
		void n;
	}

	// ---- 7. SAMPLE FIRST, THEN DECIDE (Task 542, Tom 2026-08-29) --------------------------------
	//
	// *"I want to see the DEM elevation before I destroy the current elevation. Telling me what the
	// Mapbox DEM says after putting it in the input is of no value whatsoever."* And then, of the
	// rebuilt control: *"DEM Sample does nothing."* So this section drives the button the way the
	// popup does and asserts each link of the chain separately -- "does nothing" can break at the
	// request, at the recording, or at the redraw, and a harness that only checked the last one
	// would not say which.
	section('Task 542: sample, see the number, then decide');
	{
		jar.value = '';
		L.reset(L.GEO);
		L.addNode('junction', 0, 0);
		L.place('J1', -122.4, 37.8);
		L.setElev('J1', 500);          // a number a person put there, which must survive a sample
		confirmAnswers = [true];       // the consent question, once per browser
		tileRequests = 0;
		let got = null;
		EC.lpnTerrainSample([{ id: 'J1', lon: -122.4, lat: 37.8 }], function (h) { got = h; });
		await settle();
		ok('Sample sends one tile request', tileRequests === 1, tileRequests + ' requests');
		ok('...and calls back with a reading', !!got && got.length === 1, JSON.stringify(got));
		// **THE READING IS RECORDED WHERE THE POPUP LOOKS FOR IT.** This is the link that "does
		// nothing" would break silently: the fetch succeeds, the callback fires, and the number
		// never reaches terrainLastRead because the `record` seam was not wired.
		ok('...recorded against the node, for the popup to show',
			typeof L.lastRead('J1') === 'number', String(L.lastRead('J1')));
		// **AND IT WROTE NOTHING**, which is the whole point of a sample.
		ok('...while the elevation the person typed is untouched', L.elev('J1') === 500,
			String(L.elev('J1')));
	}
	{
		// The popup, built after a sample, must SHOW the number and offer to use it.
		L.renderNode('J1');
		const text = L.popupText();
		ok('the popup states what the DEM said', msgRe('lpn_elev_dem_said').test(text),
			JSON.stringify(text.slice(0, 200)));
		const btns = L.popupButtons().map(b => b.textContent);
		ok('...and offers a Use button carrying the number',
			btns.some(t => /^Use /.test(t)), JSON.stringify(btns));
	}
	{
		// **OPENING A NODE SAMPLES NOTHING** (Tom, 2026-08-29, deprecating the automatic read:
		// *"we should instead have buttons under Elevation for Sample DEM and Use DEM"*). Merely
		// LOOKING at a node must not send a consent-gated third-party request, and a control that
		// only appears once some invisible state exists is what made the previous shape unreadable.
		L.setElevSource('value');
		const nid = L.addNode('junction', 0, 0).id;
		L.place(nid, -122.5, 37.9);
		L.setElev(nid, 42);
		confirmAnswers = [true];
		tileRequests = 0;
		L.openPopupFor(nid);
		await settle();
		ok('opening a node editor sends nothing at all', tileRequests === 0,
			tileRequests + ' requests');
		ok('...and leaves the elevation alone', L.elev(nid) === 42, String(L.elev(nid)));
		// **BOTH BUTTONS ARE THERE BEFORE ANYTHING HAS BEEN READ.** That is the whole of what makes
		// a press legible: press Sample, and if nothing you can see changes, the second button is
		// still there to tell you the row exists and the press was heard.
		const b0 = L.popupButtons().map(b => b.textContent);
		ok('...but both buttons are already offered',
			b0.some(t => /Read DEM/.test(t)) && b0.some(t => /Use DEM/.test(t)),
			JSON.stringify(b0));
		// Sample reads and shows, and writes nothing.
		const sampleBtn = L.popupButtons().filter(b => /Read DEM/.test(b.textContent))[0];
		tileRequests = 0;
		sampleBtn._listeners.click[0]();
		await settle();
		ok('pressing Sample DEM sends one request', tileRequests === 1, tileRequests + ' requests');
		// **READ WITHOUT RE-RENDERING BY HAND.** The line must appear because the sample's own
		// callback called refreshPopupIfOpen(), which is the link a "does nothing" report is about.
		ok('...and states the height without touching the elevation',
			msgRe('lpn_elev_dem_said').test(L.popupText()) && L.elev(nid) === 42,
			L.elev(nid) + ' / ' + JSON.stringify(L.popupText().slice(0, 90)));
		// Use writes it.
		const useBtn = L.popupButtons().filter(b => /Use DEM/.test(b.textContent))[0];
		useBtn._listeners.click[0]();
		await settle();
		ok('...and Use DEM then writes that height into the elevation',
			typeof L.elev(nid) === 'number' && L.elev(nid) !== 42, String(L.elev(nid)));
	}
	{
		// **Use DEM WITH NOTHING SAMPLED READS FIRST, THEN WRITES.** Pressing a button that says
		// "Use DEM" is asking for exactly that, and the number it used is stated underneath after.
		L.setElevSource('value');
		const nid2 = L.addNode('junction', 0, 0).id;
		L.place(nid2, -122.6, 38.0);
		L.setElev(nid2, 77);
		confirmAnswers = [true];
		tileRequests = 0;
		L.openPopupFor(nid2);
		const use2 = L.popupButtons().filter(b => /Use DEM/.test(b.textContent))[0];
		use2._listeners.click[0]();
		await settle();
		ok('Use DEM with nothing sampled reads and then writes', tileRequests === 1 &&
			typeof L.elev(nid2) === 'number' && L.elev(nid2) !== 77,
			tileRequests + ' requests, elev ' + L.elev(nid2));
		ok('...and says which height it used', msgRe('lpn_elev_dem_said').test(L.popupText()),
			JSON.stringify(L.popupText().slice(0, 90)));
	}

	// ---- 5i. WHAT THE PERSON WHO PRESSED THE BUTTON IS TOLD -------------------------------------
	//
	// **THE FAILURE TOM TOOK TO AN ENGINEERS WITHOUT BORDERS CHAPTER ON 2026-09-17.** He pressed
	// Read DEM on a geographic project and nothing at all happened -- no number, no message.
	// Reproduced on https://librewaternet.org/app/ with dev/lpn-spike/browser-drive.js: the
	// request went out, Mapbox answered with a real height, the reading was recorded, and the
	// popup was never redrawn, because refreshPopupIfOpen() tested for a display value the box
	// had stopped using. The first assertion here is that the box is opened by the page's own
	// opener; the ones above in 5g are what actually go red when the guard is wrong.
	//
	// The rest is the other half: a press that produces NO height must say WHICH no it was. Four
	// kinds, and only one of them is about the reader's connection.
	section('what the person who pressed the button is told');
	{
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		const nid = L.addNode('junction', 0, 0).id;
		L.place(nid, -122.5, 37.9);
		L.setElev(nid, 42);
		L.openPopupFor(nid);
		await settle();
		// **THE STUB HOLDS NO OPINION ABOUT WHAT AN OPEN POPUP LOOKS LIKE.** openPopupAt() decides,
		// and a harness that decided for itself is what hid the defect above for as long as it
		// existed. Asserted as "not hidden" rather than as a literal, for the same reason the page
		// itself now asks it that way.
		ok('the popup is opened by the page, and is not hidden',
			L.popupDisplay() !== 'none' && L.popupDisplay() !== '', JSON.stringify(L.popupDisplay()));

		const realStub = EC.lpnTerrainFetchPixels;
		function pressReadDem() {
			byId.lpn_map_notice.textContent = '';
			L.openPopupFor(nid);
			const b = L.popupButtons().filter(x => /Read DEM/.test(x.textContent))[0];
			b._listeners.click[0]();
			return settle().then(settle);
		}
		function failWith(err) { EC.lpnTerrainFetchPixels = function () { return Promise.reject(err); }; }

		// A 403 is a refusal. It must never be worded as being offline, and it must appear UNDER
		// THE BUTTON as well as in the map notice -- an unread notice at the far side of the
		// screen is indistinguishable from silence, which is the whole of Tom's report.
		failWith({ kind: 'http', status: 403 });
		await pressReadDem();
		ok('a refused request says it was refused, in the notice',
			noticeText() === PC.lpn_terrain_denied.replace('{status}', '403'), noticeText());
		ok('...and does NOT tell the reader they may be offline',
			!/offline/i.test(noticeText()), noticeText());
		ok('...and the same reason is under the button that was pressed',
			L.popupText().indexOf(PC.lpn_terrain_denied.replace('{status}', '403')) >= 0,
			JSON.stringify(L.popupText().slice(0, 160)));
		ok('...and the line no longer claims the DEM simply has no data here',
			L.popupText().indexOf(PC.lpn_elev_dem_none) < 0, JSON.stringify(L.popupText().slice(0, 160)));

		// A 429 is neither a refusal nor a lost network: the same request works in a minute.
		failWith({ kind: 'http', status: 429 });
		await pressReadDem();
		ok('a rate limit gets its own sentence', noticeText() === PC.lpn_terrain_rate_limited, noticeText());
		ok('...which is not the refusal one and not the offline one',
			noticeText() !== PC.lpn_terrain_denied && !/offline/i.test(noticeText()), noticeText());

		// Any other status is reported as the number it was, and explicitly not as the network.
		failWith({ kind: 'http', status: 500 });
		await pressReadDem();
		ok('another status is reported as that status',
			noticeText() === PC.lpn_terrain_http.replace('{status}', '500'), noticeText());

		// And the one case where "you may be offline" is the truth.
		failWith(new TypeError('Failed to fetch'));
		await pressReadDem();
		ok('a lost network IS reported as a lost network', noticeText() === PC.lpn_terrain_failed, noticeText());

		// A read that succeeds clears the reason, so a stale failure cannot sit under a good number.
		EC.lpnTerrainFetchPixels = realStub;
		await pressReadDem();
		ok('a later success shows the height and not the last failure',
			msgRe('lpn_elev_dem_said').test(L.popupText()) &&
			L.popupText().indexOf(PC.lpn_terrain_failed) < 0,
			JSON.stringify(L.popupText().slice(0, 120)));
	}
	{
		// **AN EMPTY LIST IS AN ANSWER, NOT A NO-OP.** Four places handle it and two of them used
		// to `return` in silence -- lpnTerrainSample() (the node popup's two buttons) and
		// lpnTerrainFillFor() (a node born on a geographic project, and Find and replace with
		// Elevation set to From DEM). A projected project whose coordinate system this page has no
		// transform for hands back exactly that empty list, so the press did nothing and said
		// nothing.
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		tileRequests = 0;
		byId.lpn_map_notice.textContent = '';
		EC.lpnTerrainSample([], function () {});
		await settle();
		ok('Read DEM on nodes with no place on the Earth says so rather than nothing',
			noticeText() === PC.lpn_terrain_no_place, JSON.stringify(noticeText()));
		byId.lpn_map_notice.textContent = '';
		EC.lpnTerrainFillFor([], {});
		await settle();
		ok('...and so does the fill door that Find and replace and a new node use',
			noticeText() === PC.lpn_terrain_no_place, JSON.stringify(noticeText()));
		ok('...and neither of them sent anything', tileRequests === 0, tileRequests + ' requests');
	}

	// ---- 6b5. FOLLOW DEM AFTER TOM'S PASS (Task 867; Tom, 2026-12-19) -----------------------------
	{
		const want = (lon, lat) => +(surface(lon, lat) * FT).toFixed(2);
		const near = (v, w) => typeof v === 'number' && Math.abs(v - w) < 25;
		const wait = async () => { await new Promise(r => setTimeout(r, 30)); await settle(); };
		// (1) Opening a project re-reads the DEM for followers: changed elevations are written and counted; unchanged ones leave no step.
		jar.value = 'ec_terrain=1.1755000000.1';
		L.reset(L.GEO);
		L.setElevSource('value');
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.8);
		L.addNode('junction', 0, 0); L.place('J2', -122.4, 37.801);
		L.addNode('junction', 0, 0); L.place('J3', -122.4, 37.802);
		L.setElev('J1', 5); L.setElev('J2', want(-122.4, 37.801)); L.setElev('J3', 7);
		L.node('J1').demFollow = true; L.node('J2').demFollow = true;   // J3 does not follow
		byId.lpn_map_notice.textContent = '';
		const s0 = L.pushSerial();
		tileRequests = 0;
		L.refreshOpen(); await wait();
		ok('867 open: a follower whose elevation differs from the DEM is updated', near(L.elev('J1'), want(-122.4, 37.8)) && L.elev('J1') !== 5, String(L.elev('J1')));
		ok('867 open: a node that does not follow keeps its elevation', L.elev('J3') === 7);
		ok('867 open: the notice says how many nodes changed', noticeText() === PC.lpn_follow_opened.replace('{n}', '1'), noticeText());
		ok('867 open: one request, one undo step', tileRequests === 1 && L.pushSerial() === s0 + 1, tileRequests + ' requests, serial ' + (L.pushSerial() - s0));
		// Nothing differs now: no step, no notice.
		byId.lpn_map_notice.textContent = '';
		const s1 = L.pushSerial();
		L.refreshOpen(); await wait();
		ok('867 open: with nothing changed there is no undo step and no notice', L.pushSerial() === s1 && noticeText() === '', noticeText());
		// Not consented: nothing is asked and nothing is sent.
		jar.value = '';
		L.setElev('J1', 5); tileRequests = 0; confirmTexts.length = 0;
		L.refreshOpen(); await wait();
		ok('867 open: without the terrain consent nothing is asked, sent or changed', tileRequests === 0 && confirmTexts.length === 0 && L.elev('J1') === 5);
		// No token: nothing changes and nothing speaks.
		jar.value = 'ec_terrain=1.1755000000.1';
		const hadTok = PC.lpn_mapbox_token;
		PC.lpn_mapbox_token = '';
		byId.lpn_map_notice.textContent = '';
		L.refreshOpen(); await wait();
		ok('867 open: with no DEM available nothing changes and nothing nags', L.elev('J1') === 5 && noticeText() === '' && tileRequests === 0);
		PC.lpn_mapbox_token = hadTok;
		// A grid project: nothing.
		L.reset(null);
		L.addNode('junction', 10, 10); L.node('J1').demFollow = true; L.setElev('J1', 3);
		L.refreshOpen(); await wait();
		ok('867 open: a grid project is left alone', L.elev('J1') === 3 && tileRequests === 0);

		// (2) the Follow DEM column sits immediately after Elevation, in Junctions and Tanks.
		L.reset(L.GEO);
		['junctions', 'tanks'].forEach(id => {
			const keys = L.tableCols(id).map(c => c.key), i = keys.indexOf('elev');
			ok('867 columns: ' + id + ' has Follow DEM immediately after Elevation', i >= 0 && keys[i + 1] === 'demFollow', keys.slice(Math.max(0, i - 1), i + 3).join());
		});

		// (3) On a project that cannot read the DEM every Follow DEM door is absent, not greyed.
		L.reset(null);
		L.addNode('junction', 10, 10); L.addNode('tank', 20, 20);
		ok('867 grid: Find offers no Follow DEM', L.findProps('junction').indexOf('demFollow') < 0 && L.findProps('tank').indexOf('demFollow') < 0);
		ok('867 grid: the Junctions and Tanks tables have no Follow DEM column', !L.tableCols('junctions').some(c => c.key === 'demFollow') && !L.tableCols('tanks').some(c => c.key === 'demFollow'));
		ok('867 grid: Replace offers no Follow DEM property', L.replaceProps('junction').indexOf('demFollow') < 0);
		ok('867 grid: Replace Elevation from Follow DEM does nothing', L.replaceFollowPreview('junction', 'yes') === 0 && !L.following('J1'));
		// On a geographic project: Yes sets and reads, one undo step takes it all back, and From Mapbox DEM still works.
		L.reset(L.GEO); L.setElevSource('value');
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.8);
		L.addNode('junction', 0, 0); L.place('J2', -122.4, 37.801);
		L.setElev('J1', 11); L.setElev('J2', 22);
		const sR = L.pushSerial();
		ok('867 replace: Yes previews both junctions', L.replaceFollowPreview('junction', 'yes') === 2);
		L.snapshot();
		const nSet = L.replaceFollow('junction', 'yes'); await wait();
		ok('867 replace: Yes sets Follow DEM and reads the DEM at once', nSet === 2 && L.following('J1') && L.following('J2') && near(L.elev('J1'), want(-122.4, 37.8)) && near(L.elev('J2'), want(-122.4, 37.801)));
		ok('867 replace: Mapbox DEM with Follow DEM reports as the plain Mapbox DEM replace does (the done line)', noticeText().indexOf((PC.lpn_terrain_done || '').replace('{n}', '2')) >= 0, noticeText().slice(0, 120));
		L.undo();
		ok('867 replace: one Undo restores the elevations and the ticks together', L.elev('J1') === 11 && L.elev('J2') === 22 && !L.following('J1') && !L.following('J2'), JSON.stringify([L.elev('J1'), L.elev('J2'), L.following('J1')]));
		// A moved follower still queued (inside its 600 ms window) does not make the Replace two Undo steps.
		L.reset(L.GEO); L.setElevSource('value');
		['J1', 'J2', 'J3'].forEach((id, i) => { L.addNode('junction', 0, 0); L.place(id, -122.4, 37.8 + i * 0.001); L.setElev(id, 11 * (i + 1)); });
		L.snapshot(); L.tick('J1', true); await wait();
		L.move('J1', -122.39, 37.8); L.holdMoved();
		ok('867 replace: a follower is queued by its move', L.movedQueued() === 1);
		L.replaceFollow('junction', 'yes'); await wait();
		ok('867 replace: the others follow now', L.following('J2') && L.following('J3'));
		L.undo();
		ok('867 replace: with a moved follower queued, one Undo restores the ticks and the elevations together', !L.following('J2') && !L.following('J3') && L.elev('J2') === 22 && L.elev('J3') === 33, JSON.stringify([L.following('J2'), L.elev('J2'), L.elev('J3')]));
		L.reset(L.GEO); L.setElevSource('value');
		['J1', 'J2'].forEach((id, i) => { L.addNode('junction', 0, 0); L.place(id, -122.4, 37.8 + i * 0.001); L.setElev(id, 11 * (i + 1)); });
		// Mapbox DEM, with Follow DEM, then Mapbox DEM once over it: the second clears the ticks, and one Undo restores them with the elevations.
		L.snapshot(); L.replaceFollow('junction', 'yes'); await wait();
		const eFol = [L.elev('J1'), L.elev('J2')];
		confirmAnswers = [true];
		const askedOnce = L.replace('elev', 'dem'); await wait();
		ok('867 replace: Mapbox DEM (once) clears the ticks it finds', askedOnce === 2 && !L.following('J1') && !L.following('J2') && L.node('J1').demFollow === undefined);
		L.undo();
		ok('867 replace: one Undo puts the ticks and the elevations back', L.following('J1') && L.following('J2') && L.elev('J1') === eFol[0] && L.elev('J2') === eFol[1], JSON.stringify([L.following('J1'), L.elev('J1'), eFol[0]]));
		L.undo();
		ok('867 replace: and one more Undo, the follow replace', !L.following('J1') && L.elev('J1') === 11);
		L.setElevSource('value');
		confirmAnswers = [true];
		const asked = L.replace('elev', 'dem'); await wait();
		ok('867 replace: From Mapbox DEM still reads the whole found set', asked === 2 && near(L.elev('J1'), want(-122.4, 37.8)), String(asked));

		// (4) The Elevation source row is there only where the DEM can be used.
		L.reset(null);
		let row = L.elevSourceRow(), sel = row && row.sel;
		const opts = o => (o.children || []).map(x => x.value + (x.disabled ? ':off' : ':on')).join();
		ok('867 source row: a grid project has no Elevation source row', !row && !sel);
		L.reset(L.GEO);
		row = L.elevSourceRow(); sel = row && row.sel;
		ok('867 source row: the row is labelled Elevation source', row.label === 'Elevation source' && row.label === PC.lpn_settings_elev_source, row.label);
		ok('867 source row: a geographic project with a token shows them enabled', !!sel && opts(sel) === 'value:on,dem:on,follow:on', sel && opts(sel));

		// (5) The open-time refresh reads where a placed node is read (z14), whatever else is in the set.
		const spread = (count, step) => {
			L.reset(L.GEO); L.setElevSource('value');
			for (let i = 0; i < count; i++) { L.addNode('junction', 0, 0); L.place('J' + (i + 1), -122.4 + i * step, 37.8); L.setElev('J' + (i + 1), 5); L.node('J' + (i + 1)).demFollow = true; }
		};
		spread(40, 0.1);   // 40 tiles at z14: over the ordinary budget of 24, under the hard cap
		servedTiles.length = 0; tileRequests = 0; byId.lpn_map_notice.textContent = '';
		L.refreshOpen(); await wait();
		ok('867 open: a widely spread set is still read at z14, as a placed node is', tileRequests === 40 && servedTiles.every(t => t.split('/')[0] === '14'), tileRequests + ' requests, zooms ' + Array.from(new Set(servedTiles.map(t => t.split('/')[0]))).join());
		ok('867 open: ...and the readings were written', near(L.elev('J7'), want(-122.4 + 6 * 0.1, 37.8)) && L.elev('J7') !== 5);
		const sSp = L.pushSerial(), eSp = L.elev('J7');
		tileRequests = 0; L.refreshOpen(); await wait();
		ok('867 open: opening it again changes nothing', L.pushSerial() === sSp && L.elev('J7') === eSp);
		// Over the hard cap at z14: skipped without a word.
		spread(250, 0.05);
		servedTiles.length = 0; tileRequests = 0; byId.lpn_map_notice.textContent = '';
		L.refreshOpen(); await wait();
		ok('867 open: a set over the hard tile cap is skipped silently', tileRequests === 0 && L.elev('J1') === 5 && noticeText() === '', tileRequests + ' requests, notice ' + JSON.stringify(noticeText()));

		// (6) A failed read says nothing on opening.
		spread(2, 0.001);
		const goodFetch = EC.lpnTerrainFetchPixels;
		EC.lpnTerrainFetchPixels = () => Promise.reject({ kind: 'http', status: 403 });
		byId.lpn_map_notice.textContent = '';
		L.refreshOpen(); await wait();
		ok('867 open: an unreachable or refusing service leaves no notice', noticeText() === '' && L.elev('J1') === 5, JSON.stringify(noticeText()));
		EC.lpnTerrainFetchPixels = goodFetch;

		// (7) Another fill on the wire at the moment of opening: the refresh waits and then runs.
		spread(2, 0.001);
		const realBusy = EC.lpnTerrainBusy;
		let busyOn = true;
		EC.lpnTerrainBusy = () => busyOn;
		tileRequests = 0;
		L.refreshOpen(); await wait();
		ok('867 open: while a fill is on the wire nothing is sent', tileRequests === 0);
		busyOn = false;
		await new Promise(r => setTimeout(r, 600)); await settle();
		ok('867 open: ...and it runs when the wire is free', tileRequests === 1 && L.elev('J1') !== 5, tileRequests + ' requests, J1 ' + L.elev('J1'));
		EC.lpnTerrainBusy = realBusy;

		// (8) A stored 123.456 against a reading of 123.46 is the same elevation: nothing is rewritten.
		L.reset(L.GEO); L.setElevSource('value');
		L.addNode('junction', 0, 0); L.place('J1', -122.4, 37.8);
		L.setElev('J1', want(-122.4, 37.8) + 0.004); L.node('J1').demFollow = true;
		const sR8 = L.pushSerial(), eR8 = L.elev('J1');
		byId.lpn_map_notice.textContent = '';
		L.refreshOpen(); await wait();
		ok('867 open: an elevation equal to the reading at two decimals is not rewritten', L.pushSerial() === sR8 && L.elev('J1') === eR8 && noticeText() === '', JSON.stringify([L.elev('J1'), eR8, noticeText()]));
	}

	// ---- 5h. THE ONE STRUCTURAL ASSERTION ABOUT THE NETWORK --------------------------------------
	ok('NOT ONE REAL REQUEST LEFT THIS PROCESS', realFetches === 0, realFetches + ' real fetches');

	console.log(fails ? `\n${fails} FAILURE(S)` : '\nall assertions passed');
	process.exit(fails ? 1 : 0);
}());
