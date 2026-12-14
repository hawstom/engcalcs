// THE DEFAULT DEMAND PATTERN IS A SETTINGS ROW -- ROADMAP Task 553. Run with:
//   node dev/lpn-spike/default-pattern-harness.js
//
// WHY THIS EXISTS. `[OPTIONS] Pattern` is the quietest thing in an EPANET file: it decides what
// EVERY junction with a blank pattern column does, and until Task 553 the only place a person
// could see it was one line inside the Libraries box, three clicks from the map, filed under a
// list of pattern definitions. Tom, 2026-08-28: *"No pattern means to use the default pattern, and
// the default pattern must be specified in Settings along with other Hydraulics options."*
//
// The acceptance case is his: **import Net3 and the row says 1**, with nobody having typed it.
// Net3's `[OPTIONS]` carries `Pattern 1`, and 92 junctions rely on it.
//
// WHAT THIS HARNESS CAN AND CANNOT SEE. It builds the REAL Settings box through
// rebuildSettingsFields() and reads the DOM the page would draw, so a row that is not built, or
// built into the wrong section, fails here. It does not render, so it says nothing about where the
// row sits on screen.

'use strict';

const fs = require('fs');
const path = require('path');
const { ROOT, byId, ensure, loadLoopedNetwork } = require('./lpn-dom-stub.js');
// Read from the real lib/lang.ec.en.php the stub loads, so a rewording is not a red build here
// (dev/scripts/harness_wording_check.php).
const PC = global.EngCalcs.pageConfig;

// The page's own load order. lpn-time.js must be here or every multiplier is read at t = 0 whatever
// the transport says -- the stub-holds-the-coupling-constant failure dev/testing-notes.md names,
// and section 3 below is exactly a question about a multiplier.
require(ROOT + 'js/lpn-patterns.js');
require(ROOT + 'js/lpn-time.js');
require(ROOT + 'js/lpn-inp.js');
require(ROOT + 'js/lpn-net.js');

global.FileReader = function () {
	this.readAsArrayBuffer = function (file) {
		const bytes = new TextEncoder().encode(file._text);
		this.result = bytes.buffer.slice(bytes.byteOffset, bytes.byteOffset + bytes.byteLength);
		if (this.onload) { this.onload({ target: { result: this.result } }); }
	};
};
global.alert = global.window.alert = function () { };

const L = loadLoopedNetwork(
	"\t\timportInp: importInpFromFile, getDoc: function () { return doc; },\n" +
	"\t\tserialize: serializeProject,\n" +
	"\t\tlibPatterns: libPatterns,\n" +
	"\t\tresolvedDemand: resolvedDemand,\n" +
	"\t\trebuildSettings: rebuildSettingsFields,\n" +
	"\t\tbuildPatternSection: buildPatternSection,\n" +
	// The document is drawn on import, and the draw walks these layers. Same six the other
	// import-driving harnesses here build.
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); }\n"
);
L.buildLayers();

let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}

// Every element under `root`, depth first. The stub's nodes carry `children`, so this is the same
// walk every other popup harness here does.
function all(root) {
	const out = [];
	(function walk(n) {
		(n.children || []).forEach(function (c) { out.push(c); walk(c); });
	}(root));
	return out;
}
function tagged(root, tag) { return all(root).filter(n => n.tagName === tag); }

// A Settings row is a <label class="lpn-set-row"> holding a <span> of label text and one control.
// Read back as {label, control} so an assertion can name the row the way a person would.
// **THE HYDRAULICS SECTION SPECIFICALLY**, not the whole box: the row's SECTION is half the
// claim. Tom asked for it "in Settings along with other Hydraulics options", and a row that built
// itself into Default inputs would satisfy a search of the whole panel and none of the request.
function settingsRows() {
	const box = byId.lpn_set_hydraulics_fields;
	if (!box) { return []; }
	return all(box)
		.filter(n => n.tagName === 'LABEL' && /lpn-set-row/.test(n.className || ''))
		.map(function (line) {
			const span = (line.children || []).filter(c => c.tagName === 'SPAN')[0];
			const ctl = (line.children || []).filter(c => c.tagName !== 'SPAN')[0];
			return { label: span ? span.textContent : '', control: ctl };
		});
}

const REF = path.join(ROOT, 'dev', 'lpn-spike', 'reference', 'Net3.inp');

// ---------------------------------------------------------------------------
// 1. Net3's own [OPTIONS] Pattern reaches the document.
// ---------------------------------------------------------------------------
console.log('\n--- Net3 states a default pattern, and we keep it ---');
{
	L.importInp({ name: 'Net3.inp', _text: fs.readFileSync(REF, 'utf8') });
	const doc = L.getDoc();
	ok("the imported document's defaultPattern is Net3's own", doc.defaultPattern === '1',
		JSON.stringify(doc.defaultPattern));
	// The pattern itself must exist too, or the row would offer a value it cannot show.
	ok('...and pattern 1 is in the library to be chosen',
		L.libPatterns().some(p => String(p.id) === '1'),
		L.libPatterns().map(p => p.id).join(','));
	// It survives a save. It is PROJECT state, not page state -- which is the whole reason the row
	// writes through libCommit() and not through the page's own settings object.
	ok('...and it is carried in the serialized project', L.serialize().defaultPattern === '1');
}

// ---------------------------------------------------------------------------
// 2. The Settings box draws the row, and it opens on Net3's answer.
// ---------------------------------------------------------------------------
console.log('\n--- Settings shows it, without anybody typing it ---');
let patRow;
{
	L.rebuildSettings();
	const rows = settingsRows();
	ok('the Settings box built some rows at all', rows.length > 0, rows.length + ' rows');
	patRow = rows.filter(r => r.label.indexOf(PC.lpn_settings_default_pattern) >= 0)[0];
	ok('...one of which is Default demand pattern', !!patRow,
		rows.map(r => r.label.replace(/\s+/g, ' ').trim()).join(' | '));
	ok('...drawn as a select, not a text box',
		!!patRow && patRow.control && patRow.control.tagName === 'SELECT',
		patRow && patRow.control ? patRow.control.tagName : 'none');
	// **THE ACCEPTANCE CASE, IN TOM'S OWN WORDS.**
	ok('...whose value is 1, which is what Net3 said and nobody typed',
		!!patRow && patRow.control.value === '1',
		patRow && patRow.control ? JSON.stringify(patRow.control.value) : 'none');
	ok('...offering every pattern in the library and no blank while pattern 1 exists',
		!!patRow && tagged(patRow.control, 'OPTION').length === L.libPatterns().length,
		patRow ? tagged(patRow.control, 'OPTION').map(o => o.value).join(',') : '');
	// EPANET refuses a blank default and fills in 1; so does this row, while a pattern "1" is there.
	ok('...with no blank option at all',
		!!patRow && tagged(patRow.control, 'OPTION').every(o => o.value !== ''),
		patRow ? tagged(patRow.control, 'OPTION').map(o => JSON.stringify(o.value)).join(',') : '');
	// It carries a tip, because "default" alone does not say default for WHAT.
	ok('...and the label carries its tip', !!patRow && /\?/.test(patRow.label),
		patRow ? JSON.stringify(patRow.label) : '');
}

// ---------------------------------------------------------------------------
// 3. Choosing in that row writes the document and changes the answer.
// ---------------------------------------------------------------------------
console.log('\n--- and it is a control, not a readout ---');
{
	const doc = L.getDoc();
	// A junction with no pattern of its own is the one this row is about. Net3 has 92 of them; take
	// the first, and read what it draws before and after.
	const j = doc.nodes.filter(n => n.type === 'junction' && !n.demandPattern &&
		typeof n._demand === 'number' && n._demand !== 0)[0];
	ok('Net3 has a junction relying on the project default', !!j, j && j.id);
	const before = L.resolvedDemand(j, 0);
	patRow.control.value = '2';
	patRow.control._listeners.change[0]();
	ok('choosing 2 states it as the default', doc.defaultPattern === '2', JSON.stringify(doc.defaultPattern));
	patRow.control.value = '1';
	patRow.control._listeners.change[0]();
	// "1" is what is implied, so choosing it returns to nothing stated: the export writes no Pattern line.
	ok('...and choosing 1 again returns to the implied default, and the junction as it was',
		doc.defaultPattern === null && L.resolvedDemand(j, 0) === before, 'draws ' + L.resolvedDemand(j, 0));
}

// ---------------------------------------------------------------------------
// 4. It is in ONE place. The Libraries box does not draw it any more.
// ---------------------------------------------------------------------------
console.log('\n--- one row, one place ---');
{
	// Two controls writing doc.defaultPattern is the two-places problem the Settings/Libraries line
	// exists to prevent -- and it would be a stale one, because the Libraries box is rebuilt on its
	// own schedule and would not hear a change made in Settings.
	const host = { tagName: 'DIV', children: [], appendChild: function (c) { this.children.push(c); } };
	let built = true;
	try { L.buildPatternSection(host); } catch (e) { built = false; }
	ok('the Libraries pattern section still builds', built);
	const sels = tagged(host, 'SELECT');
	ok('...and holds no default-pattern chooser of its own', sels.length === 0,
		sels.length + ' select(s)');
	const text = all(host).map(n => n.textContent || '').join(' ');
	ok('...nor the words for one', text.indexOf(PC.lpn_settings_default_pattern) < 0);
}

// ---------------------------------------------------------------------------
// 5. Building the row does not WRITE to the document.
// ---------------------------------------------------------------------------
console.log('\n--- and drawing it changes nothing ---');
{
	// **THE DEFECT THIS SECTION EXISTS FOR.** libPatterns() is a getter that ASSIGNS --
	// `doc.patterns = doc.patterns || []` -- so a caller can push onto the result. That is right for
	// a writer and wrong for a reader, and it was harmless only while the sole reader was a box
	// somebody had to open. This row is rebuilt on every unit change, so on a project that states no
	// patterns it wrote `patterns: []` into the document just by being drawn. `unit-change-harness.js`
	// caught it as a non-destructive unit switch that was not byte-identical; assert it at the source
	// too, because the symptom there names neither this row nor that getter.
	const doc = L.getDoc();
	delete doc.patterns;
	const before = JSON.stringify(doc);
	L.rebuildSettings();
	ok('a document that states no patterns still states none after the rebuild',
		JSON.stringify(doc) === before,
		'patterns is now ' + JSON.stringify(doc.patterns));
	ok('...and the row still built, offering "None (constant)" alone',
		settingsRows().some(r => r.label.indexOf(PC.lpn_settings_default_pattern) >= 0));
}

// ---------------------------------------------------------------------------
// 6. And the OTHER getters of that shape, resolved on Tom's ask.
// ---------------------------------------------------------------------------
console.log('\n--- the same shape, wherever else it lives ---');
{
	// **FOUR FUNCTIONS IN js/looped-network.js RETURN `(doc.x = doc.x || [])`.** That assignment is
	// right for a WRITER, which needs something to push onto, and wrong for a READER, where it turns
	// a look into a document change. libPatterns() was the one that bit (a Settings row rebuilt on
	// every unit change wrote `patterns: []` into documents that stated none); savedProfiles() and
	// libControls() have the identical shape and were split the same way on 2026-08-28; libRules()
	// joined them 2026-09-05 with the Rules editor (Task 248.03) and was written split from the
	// start, which is what this assertion is for -- the count moves only when the pair does.
	//
	// **ASSERTED ON THE SOURCE, because the defect is structural.** A behavioural test would only
	// catch the reader that happens to fire today, and the whole point is the one that fires after
	// the next refactor.
	const src = fs.readFileSync(path.join(ROOT, 'js', 'looped-network.js'), 'utf8');
	const assigning = (src.match(/return \(doc\.[a-zA-Z]+ = doc\.[a-zA-Z]+ \|\| \[\]\)/g) || []);
	// SEVEN since 2026-09-06: docPipeTypes() joined them with the pipe type library (Task 465) and
	// docFittingSets() with the fittings library (Task 590), both split from the start for the
	// reason docCurves() was -- each of those sections RENDERS on every open of the Libraries box,
	// and a render must not write `pipeTypes: []` or `fittingSets: []` into a document that stated
	// none.
	// FIVE of that shape since Task 860: the controls and rules getters became ctlSetControlsLive() and ctlSetRulesLive() (a control SET is
	// named, so the assigning half chooses the set); libControls() and libRules() call them, and libControlsRead() and libRulesRead()
	// call the pure halves ctlSetControlsOf() and ctlSetRulesOf(), asserted below to assign nothing.
	ok('there are exactly five assigning getters of this shape, and no more crept in',
		assigning.length === 5, assigning.length + ': ' + assigning.join(' | '));
	// Each one has a pure sibling. Named by convention so a reader can find it without asking.
	// docCurves()/docCurvesRead() joined them 2026-09-05 with the curve library (Task 586), split
	// from the start for exactly the reason libPatterns() had to be: the Curves section RENDERS on
	// every open of the Libraries box, and a render must not write `curves: []` into a document
	// that stated none.
	['libPatternsRead', 'savedProfilesRead', 'docCurvesRead',
		'docPipeTypesRead', 'docFittingSetsRead'].forEach(function (fn) {
		ok(fn + '() exists as the pure half',
			new RegExp('function\\s+' + fn + '\\s*\\(\\)\\s*\\{\\s*return doc\\.[a-zA-Z]+ \\|\\| \\[\\];').test(src));
	});
	// Controls and rules, by set (Task 860): the reading half assigns nothing, the Library's reader goes through it.
	['ctlSetControlsOf', 'ctlSetRulesOf'].forEach(function (fn) {
		const m = new RegExp('function ' + fn + '\\(name\\) \\{([^\\n]*)\\}').exec(src);
		ok(fn + '() exists as the pure half and assigns nothing', !!m && !/(doc|x)\.[a-zA-Z]+ = /.test(m[1]), m && m[1]);
	});
	ok('libControlsRead() and libRulesRead() read through the pure halves',
		/function libControlsRead\(\) \{ return ctlSetControlsOf\(/.test(src) && /function libRulesRead\(\) \{ return ctlSetRulesOf\(/.test(src));
	
}

console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
process.exit(fails ? 1 : 0);
