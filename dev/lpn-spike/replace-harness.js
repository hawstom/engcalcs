// Headless check of REPLACE -- ROADMAP Task 389 (search and replace inputs across the network),
// which is Task 353's query with a write on the end.
//
//   node dev/lpn-spike/replace-harness.js
//
// WHY THIS EXISTS. find-harness.js already proves the query returns the right elements. This is
// about the WRITE, and a bulk write has four ways to be wrong that nobody can see happening:
//
//   1. **The count promises something the write does not do.** "37 pipes will change" is the only
//      thing the user has to go on -- the matched pipes are spread over a map they are not looking
//      at. A count of everything that MATCHED (rather than everything that will actually change) is
//      wrong by exactly the pipes already sitting at the new value, and looks right.
//   2. **Cancel writes anyway.** A preview that has already touched the document is not a preview.
//   3. **It is 37 undo steps, not one.** UNDO_LIMIT is 20, so a 37-element replace undone one
//      element at a time cannot be undone at all: the first seventeen snapshots are gone and the
//      document is permanently half-replaced.
//   4. **It writes past setProp() and edits BASE from inside a scenario** -- the seam that has
//      already produced five user-reachable defects (dev/scenario-seam-repair.md). This is the
//      invisible one: on screen inside the scenario the number is right, and every OTHER scenario
//      has silently been changed.
//
// (4) is asserted the only way it can be from outside: a replace run inside a scenario must leave
// Base's value alone and record an override. A direct write does the opposite of both, so the pair
// of assertions cannot pass without setProp().
//
// MUTATION-TESTED, 2026-08-24. Five defects were introduced into js/looped-network.js one at a time
// and all five were caught: counting matches instead of changes (4 failures); Cancel leaving the
// pending set in place (2); saveUndoSnapshot() moved inside the loop (5); replaceWrite() writing
// el['_' + prop] directly instead of setProp() (3); and a rebuilt form keeping a stale preview (1).
//
// **THE setProp() MUTANT IS THE ONE TO NOTE: scenario_seam_check.php PASSES IT.** That check reads
// the source a line at a time and matches a LITERAL property name, so a computed write --
// el['_' + spec.prop] -- is invisible to it. The guard and this harness cover different halves of
// the same rule, and the write here is generic by nature, so the assertion belongs here.

const { ensure, setUnitSet, loadLoopedNetwork } = require('./lpn-dom-stub.js');

// The Find panel's two boxes are not in the stub's harvested id list, because find-harness.js calls
// findMatches() directly and never builds the form. This one DOES build it -- the message the user
// reads is part of what is being tested -- so they have to exist.
ensure('lpn_find_form');
ensure('lpn_find_results');

const L = loadLoopedNetwork(
	"\t\tgetDoc: function () { return doc; },\n" +
	"\t\taddNode: addNode, addLink: addLink, addText: addText,\n" +
	"\t\tsetProp: setProp, effective: effective, buildDom: buildDom,\n" +
	"\t\tdeleteElement: deleteElement, baseValue: baseValue, hasOverride: hasOverride,\n" +
	// **A NODE'S POSITION AND THE PIPES IT DRAGS WITH IT** (Task 708, gap #7), and a Text's own
	// words (gap #8): read straight off the real functions Properties and the Tables column use,
	// not a second copy of the arithmetic.
	"\t\taxisNames: axisNames, nodeCoordAxis: nodeCoordAxis, nodeById: nodeById, linkById: linkById,\n" +
	"\t\tlabelById: labelById,\n" +
	"\t\tgeomLength: function (id) { return linkGeomLength(linkById(id)); },\n" +
	"\t\tcreateScenario: createScenario, switchScenario: switchScenario,\n" +
	"\t\tsetSelectionList: setSelectionList,\n" +
	"\t\tundo: undo, undoDepth: function () { return undoStack.length; },\n" +
	"\t\tclearUndo: clearUndo,\n" +
	// The query and the write, driven through the same state the pull-downs write.
	"\t\tquery: function (scope, prop, op, value) {\n" +
	"\t\t\tfindState.scope = scope; findState.prop = prop; findState.op = op; findState.value = value;\n" +
	"\t\t\treturn findMatches().map(function (c) { return c.group + ':' + c.el.id; });\n" +
	"\t\t},\n" +
	"\t\tsetReplace: function (prop, value) { replaceState.prop = prop; replaceState.value = value; },\n" +
	"\t\treplaceState: function () { return replaceState; },\n" +
	"\t\tspecFields: function (scope) { findState.scope = scope; return replaceSpecs().map(function (s) { return s.field; }); },\n" +
	"\t\tnormalize: function () { replaceNormalize(); return replaceState.prop; },\n" +
	"\t\tpreview: runReplacePreview, apply: applyReplace, cancel: cancelReplace,\n" +
	"\t\tpending: function () { return replacePending && replacePending.refs.map(function (r) { return r.group + ':' + r.id; }); },\n" +
	// The form, so the sentences a user reads are exercised rather than assumed.
	"\t\tbuildForm: rebuildFindForm,\n" +
	"\t\tmessage: function () { return replaceMsgBox ? replaceMsgBox.textContent : null; },\n" +
	// The Replace heading, and the tip that lives on it since Task 477's phone pass. Read off the
	// real element rather than off the lang key, so a heading that stopped carrying its "?" fails.
	"\t\theadingText: function () { var h = null;\n" +
	"\t\t\t(function walk(e) { (e.children || []).forEach(function (c) {\n" +
	"\t\t\t\tif (!h && c.style && c.style.fontWeight === 'bold') { h = c; } walk(c); }); })(document.getElementById('lpn_find_form'));\n" +
	"\t\t\treturn h ? h.textContent : null; },\n" +
	// **SCOPED TO THE HEADING, not to the first .ec-help anywhere in the form.** It was the latter
	// until 2026-09-02, and it started answering with the Query label\'s tip the moment that label
	// got one -- so this file failed on a change that had nothing to do with it. The heading is
	// found the same way headingText() finds it, and the tip is looked for INSIDE that.
	// **tipOf(), NOT `.title`.** Once initTips() has armed a tooltip Bootstrap holds the text in
	// data-bs-original-title and the attribute is blank, so `.title` reads '' here (2026-09-10).
	"\t\theadingTip: function () { var head = null, h = null;\n" +
	"\t\t\tfunction tipOf(e) { var t = e.getAttribute && e.getAttribute('data-bs-original-title');\n" +
	"\t\t\t\treturn (t == null ? (e.title || '') : t); }\n" +
	"\t\t\t(function walk(e) { (e.children || []).forEach(function (c) {\n" +
	"\t\t\t\tif (!head && c.style && c.style.fontWeight === 'bold') { head = c; } walk(c); }); })(document.getElementById('lpn_find_form'));\n" +
	"\t\t\tif (!head) { return null; }\n" +
	"\t\t\tif (head.className === 'ec-help' && tipOf(head)) { return tipOf(head); }\n" +
	"\t\t\t(function walk(e) { (e.children || []).forEach(function (c) {\n" +
	"\t\t\t\tif (!h && c.className === 'ec-help' && tipOf(c)) { h = c; } walk(c); }); })(head);\n" +
	"\t\t\treturn h ? tipOf(h) : null; },\n" +
	"\t\treset: function () { doc = { nodes: [], links: [], labels: [] };\n" +
	"\t\t\tnodeEls = {}; linkEls = {}; labelEls = {}; incidentLinks = {}; labelsByAnchor = {};\n" +
	"\t\t\tnextId = { J: 1, R: 1, T: 1, L: 1, P: 1, V: 1, X: 1 };\n" +
	"\t\t\tproject = { name: '', activeScenario: 'base' }; scenarios = defaultScenarios();\n" +
	"\t\t\tselection = null; findState = { scope: 'all', prop: 'id', op: 'contains', value: '' };\n" +
	"\t\t\treplaceState = { prop: '', value: '' }; replacePending = null; replaceMsgBox = null;\n" +
	"\t\t\tundoStack.length = 0;\n" +
	"\t\t\tsettings = defaultSettings(); seedDefaultInputs();\n" +
	"\t\t\tsvg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); } "
);

let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? 'PASS  ' : 'FAIL  ') + name + (extra === undefined ? '' : '   ' + extra));
	if (!cond) { fails++; }
}

ensure('lpn_toolbar').querySelectorAll = () => [];

// A reservoir, four junctions, and five pipes -- THREE of them 6 inch, one 12 inch, and one already
// 8 inch. That last one is the whole point of the count assertion: it MATCHES a search for "not 12"
// and it must not be counted as a change when the new value is 8.
function build(unitSet) {
	setUnitSet(unitSet || 'us');
	L.reset();
	const r = L.addNode('reservoir', 0, 0).id;
	const a = L.addNode('junction', 100, 0).id;
	const b = L.addNode('junction', 200, 0).id;
	const c = L.addNode('junction', 300, 0).id;
	const d = L.addNode('junction', 400, 0).id;
	const links = [L.addLink('pipe', r, a), L.addLink('pipe', a, b), L.addLink('pipe', b, c),
		L.addLink('pipe', c, d), L.addLink('pipe', a, c)];
	L.setProp(links[0], 'diameter', 6);
	L.setProp(links[1], 'diameter', 6);
	L.setProp(links[2], 'diameter', 6);
	L.setProp(links[3], 'diameter', 12);
	L.setProp(links[4], 'diameter', 8);
	[a, b, c, d].forEach(function (id, i) { L.setProp(L.getDoc().nodes.filter(n => n.id === id)[0], 'demand', 10 * (i + 1)); });
	L.buildDom();
	return { r: r, nodes: [a, b, c, d], links: links.map(l => l.id), objs: links };
}
function dia(id) { return L.effective(L.getDoc().links.filter(l => l.id === id)[0], 'diameter'); }
function nodeOf(id) { return L.getDoc().nodes.filter(n => n.id === id)[0]; }

// ---- 1. the preview counts CHANGES, not matches -------------------------------------------------
{
	console.log('\n--- the preview count ---');
	const n = build();
	L.query('pipe', 'diameter', 'lt', '12');   // the three 6 inch pipes AND the 8 inch one
	ok('the query itself matches four pipes', L.query('pipe', 'diameter', 'lt', '12').length === 4,
		JSON.stringify(L.query('pipe', 'diameter', 'lt', '12')));
	L.setReplace('diameter', '8');
	L.preview();
	ok('...but the preview promises only the three that will really change',
		L.pending() && L.pending().length === 3, JSON.stringify(L.pending()));
	ok('...and the pipe already at 8 inches is not one of them',
		L.pending().indexOf('link:' + n.links[4]) < 0, JSON.stringify(L.pending()));
	// Nothing has been written yet: a preview that has already touched the document is not a preview.
	ok('the preview writes nothing at all',
		dia(n.links[0]) === 6 && dia(n.links[3]) === 12 && L.undoDepth() === 0,
		dia(n.links[0]) + '/' + L.undoDepth());
	// A set with nothing in it is SAID, not previewed: an Apply button over an empty set is a button
	// that does nothing when pressed.
	L.setReplace('diameter', '12');
	L.query('pipe', 'diameter', 'equals', '12');
	L.preview();
	ok('a replace that would change nothing offers no button to press', L.pending() === null);
}

// ---- 2. Cancel ----------------------------------------------------------------------------------
{
	console.log('\n--- cancel ---');
	const n = build();
	L.query('pipe', 'diameter', 'equals', '6');
	L.setReplace('diameter', '8');
	L.preview();
	ok('three pipes are pending', L.pending().length === 3);
	L.cancel();
	ok('cancel drops the pending set', L.pending() === null);
	ok('...and nothing was written',
		dia(n.links[0]) === 6 && dia(n.links[1]) === 6 && dia(n.links[2]) === 6);
	ok('...and no undo step was spent on it', L.undoDepth() === 0, String(L.undoDepth()));
	// Apply with nothing pending must be a no-op rather than a write of the last previewed set:
	// that is what makes Cancel real rather than cosmetic.
	ok('applying after a cancel writes nothing', L.apply() === 0 && dia(n.links[0]) === 6);
}

// ---- 3. the write, and ONE undo step ------------------------------------------------------------
{
	console.log('\n--- the write, and the undo ---');
	const n = build();
	L.query('pipe', 'diameter', 'equals', '6');
	L.setReplace('diameter', '8');
	L.preview();
	const changed = L.apply();
	ok('the write reports the previewed count', changed === 3, String(changed));
	ok('...and every matched pipe carries the new value',
		dia(n.links[0]) === 8 && dia(n.links[1]) === 8 && dia(n.links[2]) === 8,
		[dia(n.links[0]), dia(n.links[1]), dia(n.links[2])].join('/'));
	ok('...and the pipe that did not match is untouched', dia(n.links[3]) === 12);
	// **ONE SNAPSHOT, NOT THREE.** With UNDO_LIMIT at 20, a per-element snapshot makes a large
	// replace impossible to undo at all -- the earliest snapshots have already been shifted off.
	ok('the whole replace cost exactly one undo step', L.undoDepth() === 1, String(L.undoDepth()));
	L.undo();
	ok('...and one undo puts every one of them back',
		dia(n.links[0]) === 6 && dia(n.links[1]) === 6 && dia(n.links[2]) === 6,
		[dia(n.links[0]), dia(n.links[1]), dia(n.links[2])].join('/'));
	ok('...leaving nothing further to undo', L.undoDepth() === 0);

	// The pending set is held as IDS, not as element objects: the panel stays open across an edit,
	// so an element deleted between the preview and the button must be skipped, not written through.
	L.query('pipe', 'diameter', 'equals', '6');
	L.setReplace('diameter', '8');
	L.preview();
	L.deleteElement('link', n.links[0]);
	const after = L.apply();
	ok('an element deleted between the preview and the write is skipped, not resurrected',
		after === 2 && L.getDoc().links.filter(l => l.id === n.links[0]).length === 0, String(after));
}

// ---- 4. THE SCENARIO SEAM -----------------------------------------------------------------------
// The one defect nothing on screen would show. Inside a scenario, setProp() records an OVERRIDE and
// leaves Base alone; a direct write to el['_diameter'] changes Base under every other scenario and
// records nothing. Both halves are asserted, because either one alone can be passed by accident.
{
	console.log('\n--- a replace inside a scenario goes through setProp() ---');
	const n = build();
	const scn = L.createScenario('Fire flow');
	L.switchScenario(scn.id !== undefined ? scn.id : scn);
	L.query('pipe', 'diameter', 'equals', '6');
	L.setReplace('diameter', '8');
	L.preview();
	ok('the same query and count work inside a scenario', L.pending().length === 3);
	L.apply();
	const l0 = L.getDoc().links.filter(l => l.id === n.links[0])[0];
	ok('the scenario sees the new value', L.effective(l0, 'diameter') === 8, String(L.effective(l0, 'diameter')));
	ok('...BASE DOES NOT MOVE', L.baseValue(l0, 'diameter') === 6, String(L.baseValue(l0, 'diameter')));
	ok('...and the change is recorded as an override, which is what makes it a scenario at all',
		L.hasOverride(l0, 'diameter') === true);
	// Undo has to carry the overrides with the document, or undoing a scenario-side replace leaves
	// the map showing values nothing recorded.
	L.undo();
	ok('one undo removes every override the replace wrote',
		L.hasOverride(l0, 'diameter') === false && L.effective(l0, 'diameter') === 6,
		String(L.effective(l0, 'diameter')));

	// **ELEVATION IS NO EXCEPTION ANY MORE** (Tom, 2026-10-12: every property overridable): a
	// replace inside a scenario writes the scenario's own ground, as the property popup does.
	nodeOf(n.nodes[0]).elev = 100;
	nodeOf(n.nodes[1]).elev = 100;
	L.query('junction', 'elev', 'equals', '100');
	L.setReplace('elev', '120');
	L.preview();
	ok('elevation is replaceable', L.pending() && L.pending().length === 2, JSON.stringify(L.pending()));
	L.apply();
	ok('...and writes the scenario\'s own elevation, leaving Base\'s 100',
		nodeOf(n.nodes[0]).elev === 100 && L.hasOverride(nodeOf(n.nodes[0]), 'elev') === true);
}

// ---- 5. what is offered, and where ---------------------------------------------------------------
{
	console.log('\n--- the property list follows the scope ---');
	const n = build();
	// **THE IDENTITY BAND IS LAST IN BOTH, AND IT IS WHY THIS LIST IS NOT ALL NUMBERS.** `desc` and
	// `tag` are the two rows that are neither a number nor a starting VALUE: they come from
	// replaceExtraSpecs() rather than pushSpecList(), and they are the only properties a node and a
	// link both carry. Description joined the tag on 2026-09-15 (Task 674). Their own coverage is
	// dev/lpn-spike/find-tag-harness.js and dev/lpn-spike/identity-band-harness.js.
	// **`length` AND `status` JOINED THIS LIST WITH TASK 708** (gaps #2 and #6 in
	// dev/property-venue-matrix.md): a bulk write to a pipe's length no longer needs a second
	// decision per link left unstated ("follow the drawing" is handled by clearing `lenAuto`
	// inside the spec's own `set`, per the comment on that entry in pushSpecList()), and Active/
	// Shut is now the same property Find offers, `status`. See replace-status-length-harness.js
	// for both writes' own coverage.
	ok('a pipe scope offers the pipe inputs',
		JSON.stringify(L.specFields('pipe')) === JSON.stringify(['diameter', 'roughness', 'km', 'length', 'status', 'desc', 'tag']),
		JSON.stringify(L.specFields('pipe')));
	ok('a junction scope offers the node inputs',
		// `fireFlow` joined them with Task 530 -- a junction's own required fire flow is an INPUT
		// this tool can set in bulk, which is the whole point of giving a district one number.
		// `emitter` joined them with Task 708 (gap #3); `axis1`/`axis2` joined them with gap #7,
		// Follow DEM is not a property here (Task 867): it is a source of Elevation, offered where the DEM can be used. `axis1`/`axis2` are last because nodeCoordReplaceSpecs() is concatenated after everything else.
		JSON.stringify(L.specFields('junction')) === JSON.stringify(['elev', 'demand', 'fireFlow', 'emitter', 'desc', 'tag', 'axis1', 'axis2']),
		JSON.stringify(L.specFields('junction')));
	// **RESULTS ARE SEARCHABLE AND NOT WRITABLE.** Pressure is printed on the map, so it is a
	// perfectly good thing to search on; nothing writes it, so it must never appear here.
	ok('a solved result is never offered as something to set',
		L.specFields('junction').indexOf('pressure') < 0 && L.specFields('pipe').indexOf('velocity') < 0);
	// A mixed scope has no single property to set. Nothing is offered, and it is SAID.
	ok('the all-elements scope offers nothing to set', L.specFields('all').length === 0);
	ok('a Text scope offers nothing to set either', L.specFields('text').length === 0);
	// A Text always has words (Task 854), so Replace must never offer to set a Text's words, in any scope.
	ok('no scope offers Text words to set', ['junction', 'pipe', 'all', 'text'].every((sc) => L.specFields(sc).indexOf('text') < 0));

	// The searched property is what the write offers first: "find every 6 inch main, make it 8"
	// names one property twice.
	L.query('pipe', 'diameter', 'equals', '6');
	L.setReplace('', '');
	ok('the property being searched is the one offered to change', L.normalize() === 'diameter');
	// A search on something unwritable falls back rather than leaving the control pointing at nothing.
	L.query('pipe', 'velocity', 'gt', '5');
	L.setReplace('', '');
	ok('...and a search on a result falls back to the first writable property',
		L.normalize() === 'diameter', L.normalize());
	ok('...as does a search on an ID', (L.query('pipe', 'id', 'contains', ''), L.setReplace('', ''), L.normalize()) === 'diameter');
}

// ---- 6. the sentences a person actually reads ---------------------------------------------------
{
	console.log('\n--- the form, and its messages ---');
	const n = build();
	L.query('pipe', 'diameter', 'equals', '6');
	L.buildForm();
	L.setReplace('diameter', '');
	L.preview();
	ok('an empty value is answered with what to do about it',
		/value/i.test(L.message() || ''), JSON.stringify(L.message()));
	L.setReplace('diameter', 'wide');
	L.preview();
	ok('...and so is a value that is not a number', /value/i.test(L.message() || ''), JSON.stringify(L.message()));
	L.setReplace('diameter', '8');
	L.preview();
	ok('a real preview says how many will change', /3/.test(L.message() || ''), JSON.stringify(L.message()));
	// **A CHANGED QUERY INVALIDATES THE COUNT.** A number on screen about a value the box no longer
	// holds is the one way a preview can lie, and rebuilding the form is what every scope and
	// property change goes through.
	L.buildForm();
	ok('rebuilding the form drops the pending set', L.pending() === null);
	// **THE MIXED SCOPE STILL EXPLAINS ITSELF -- AS A "?" ON THE HEADING, NOT AS A SENTENCE**
	// (Tom, 2026-08-27, of the box on a phone). It was two wrapped lines at the narrowest width this
	// page has, saying a thing worth reading once. What must NOT happen is the section vanishing:
	// that reads as a feature that comes and goes, and it is why the tip moved rather than being
	// deleted.
	L.query('all', 'id', 'contains', '');
	L.buildForm();
	ok('the all-elements scope no longer spends two lines of the box on a sentence',
		(L.message() || '') === '', JSON.stringify(L.message()));
	ok('...but the section is still there, with its heading',
		(L.headingText() || '').length > 0, JSON.stringify(L.headingText()));
	ok('...and the explanation is on it, reachable as a "?" tip',
		/one kind/i.test(L.headingTip() || ''), JSON.stringify(L.headingTip()));
	ok('...with the glyph a person can actually see and tap',
		L.headingText().indexOf('?') >= 0, JSON.stringify(L.headingText()));
	// And it goes away once the question has been answered: a permanent "choose one kind of asset"
	// on a box where one is already chosen is a "?" answering a question nobody is in.
	L.query('pipe', 'diameter', 'equals', '6');
	L.buildForm();
	ok('choosing a kind of asset takes the "?" away again',
		!L.headingTip() && L.headingText().indexOf('?') < 0, JSON.stringify(L.headingText()));
	L.query('pipe', 'diameter', 'equals', '6');
	L.setReplace('diameter', '8');
	L.preview();
	const wrote = L.apply();
	ok('the finished write says how many changed', wrote === 3 && /3/.test(L.message() || ''),
		JSON.stringify(L.message()));
	// The rows on screen are the panel's claim about the map, so they are re-run over the document
	// the write just changed: after "6 becomes 8" there are no 6 inch pipes left to list.
	ok('...and the result list no longer claims the pipes it just changed',
		L.query('pipe', 'diameter', 'equals', '6').length === 0);
}

// ---- 7. the value is in the DISPLAYED unit, both ends -------------------------------------------
// This page stores what the user typed, so 8 means 8 inches under `us` and 8 millimetres under `si`,
// and NEITHER end converts. A conversion on one end alone would make "find 6, replace with 8" mean
// two different sixes -- which no assertion about a single number can catch, so both unit sets run
// the identical script and must produce the identical stored numbers.
{
	console.log('\n--- no conversion, either end ---');
	['us', 'si'].forEach(function (set) {
		const n = build(set);
		L.query('pipe', 'diameter', 'equals', '6');
		L.setReplace('diameter', '8');
		L.preview();
		L.apply();
		ok('under ' + set + ' the typed 8 is stored as 8',
			dia(n.links[0]) === 8 && dia(n.links[3]) === 12, String(dia(n.links[0])));
	});
}

// ---- 8. A NODE'S POSITION (Task 708, ranked gap #7) ---------------------------------------------
//
// Tom, 2026-09-19, of the parallel Customer gap: *"Should coordinates be in Find? I say yes. This
// is a freedom we need to give power users."* The key is `axis1`/`axis2` -- the SLOT, not the
// document axis -- exactly as paneColCoord() already gives the Tables column, and the write goes
// through setNodeCoordAxis(), the popup's own seam, not a second reimplementation of it. What that
// buys, and what is asserted here, is that a Replace moves a node exactly the way Properties does:
// the incident pipes' geometry follows, and one undo puts it all back.
{
	console.log('\n--- Find and Replace a node\'s position ---');
	const n = build();   // r(0,0) - a(100,0) - b(200,0) - c(300,0) - d(400,0), and a-c direct
	ok('a range on the first axis finds the far junctions',
		JSON.stringify(L.query('junction', 'axis1', 'gt', '150').sort()) ===
			JSON.stringify(['node:' + n.nodes[1], 'node:' + n.nodes[2], 'node:' + n.nodes[3]].sort()),
		JSON.stringify(L.query('junction', 'axis1', 'gt', '150')));
	ok('...and none of them on the second axis, which nobody has moved off zero',
		L.query('junction', 'axis2', 'equals', '0').length === 4);

	const lenAB0 = L.geomLength(n.links[1]);   // a-b
	const lenBC0 = L.geomLength(n.links[2]);   // b-c
	const lenCD0 = L.geomLength(n.links[3]);   // c-d, does not touch b
	ok('the pipe either side of b starts at its drawn length', lenAB0 === 100 && lenBC0 === 100);

	L.query('junction', 'axis1', 'equals', '200');   // b
	L.setReplace('axis1', '250');
	L.preview();
	ok('one junction is pending', L.pending() && L.pending().length === 1, JSON.stringify(L.pending()));
	const applied = L.apply();
	ok('the write reports one node changed', applied === 1, String(applied));
	ok('the node is where it was told to go', L.nodeCoordAxis(L.nodeById(n.nodes[1]), 1) === 250,
		String(L.nodeCoordAxis(L.nodeById(n.nodes[1]), 1)));
	// **THE PIPES ON EITHER SIDE MOVE WITH IT** -- a pipe holds no vertex of its own at an endpoint,
	// so this is the assertion that setNodeCoordAxis()'s own updateNode() call was really reached,
	// not a write that moved the dot and left the network's geometry behind.
	ok('...and both incident pipes change length with it',
		L.geomLength(n.links[1]) === 150 && L.geomLength(n.links[2]) === 50,
		L.geomLength(n.links[1]) + ' / ' + L.geomLength(n.links[2]));
	ok('...while the pipe that does not touch it is unchanged', L.geomLength(n.links[3]) === lenCD0);

	L.undo();
	ok('one undo puts the node back', L.nodeCoordAxis(L.nodeById(n.nodes[1]), 1) === 200,
		String(L.nodeCoordAxis(L.nodeById(n.nodes[1]), 1)));
	ok('...and both pipes with it', L.geomLength(n.links[1]) === lenAB0 && L.geomLength(n.links[2]) === lenBC0);

	// **THE SCENARIO SEAM, ASKED OF A POSITION** -- the same pair replace-harness section 4 asks of
	// a diameter, because setNodeCoordAxis() is a second door onto the same write and a defect in
	// either door reads exactly like a working feature on screen.
	console.log('\n--- ...and inside a scenario, it is an override ---');
	const n2 = build();
	const scn = L.createScenario('Relocated');
	L.switchScenario(scn.id !== undefined ? scn.id : scn);
	L.query('junction', 'axis1', 'equals', '200');
	L.setReplace('axis1', '260');
	L.preview();
	L.apply();
	const b2 = L.nodeById(n2.nodes[1]);
	ok('the scenario sees the new position', L.effective(b2, 'x') === 260, String(L.effective(b2, 'x')));
	ok('...BASE DOES NOT MOVE', L.baseValue(b2, 'x') === 200, String(L.baseValue(b2, 'x')));
	ok('...and it is recorded as an override', L.hasOverride(b2, 'x') === true);
}

// ---- 9. A TEXT'S WORDS (Task 708, ranked gap #8) ------------------------------------------------
//
// Tom: *"Should a Text's words be replaceable? Yes. Very much yes. ... I say that for now we stay
// with whole-field replace. No string replace within texts (partial replace)."* So what is
// asserted is that the matched Text's WHOLE content becomes the typed value -- not a substring
// substitution inside it -- and that one undo puts the old words back.
{
	console.log('\n--- Find and Replace a Text\'s words ---');
	L.reset();
	const t1id = L.addText(50, 50, null).id;
	L.setProp(L.labelById(t1id), 'text', 'Old pump house note');
	const t2id = L.addText(60, 60, null).id;
	L.setProp(L.labelById(t2id), 'text', 'Valve vault');
	L.buildDom();

	ok('a Text scope now offers its words to Replace',
		L.specFields('text').indexOf('text') >= 0, JSON.stringify(L.specFields('text')));

	L.query('text', 'text', 'contains', 'pump');
	L.setReplace('text', 'Chlorine booster station');
	L.preview();
	ok('the one matching Text is pending', L.pending() && L.pending().length === 1, JSON.stringify(L.pending()));
	const applied = L.apply();
	ok('the write reports one Text changed', applied === 1, String(applied));
	// **WHOLE FIELD, NOT A SUBSTRING SPLICE.** A partial replace would still contain the words
	// "pump house"; this must not.
	ok('the matched Text\'s whole content became the typed value',
		L.effective(L.labelById(t1id), 'text') === 'Chlorine booster station',
		L.effective(L.labelById(t1id), 'text'));
	ok('...and the Text that did not match is untouched',
		L.effective(L.labelById(t2id), 'text') === 'Valve vault');

	// Re-fetched by id, not through the object returned at creation: undo restores the document
	// from a snapshot, and the old object reference is stale the moment that happens.
	L.undo();
	ok('one undo puts the old words back',
		L.effective(L.labelById(t1id), 'text') === 'Old pump house note',
		L.effective(L.labelById(t1id), 'text'));

	// **A BLANK BOX IS STILL A REFUSAL, THE SAME RULE A DESCRIPTION AND A TAG OBEY** -- erasing a
	// Text's words on every match is a real, destructive action and must not be spelled the same
	// way as leaving the box alone.
	L.query('text', 'text', 'contains', 'valve');
	L.setReplace('text', '');
	L.preview();
	ok('an empty box refuses rather than blanking the Text', L.pending() === null &&
		L.effective(L.labelById(t2id), 'text') === 'Valve vault');
}

// ---- ONLY THE SELECTED ASSETS (Tom, 2026-10-24: "a way to set all selected elevations from DEM") ----
{
	console.log('\n--- only the selected assets ---');
	const n = build();
	L.query('junction', 'id', 'contains', '');
	L.setReplace('elev', '555');
	L.replaceState().selOnly = false;
	L.preview();
	ok('with the box clear, all four junctions would change', L.pending() && L.pending().length === 4, JSON.stringify(L.pending()));
	L.cancel();
	L.setSelectionList([{ kind: 'node', id: n.nodes[1] }, { kind: 'node', id: n.nodes[2] }]);
	L.replaceState().selOnly = true;
	L.preview();
	ok('with it checked, only the two selected junctions would change',
		L.pending() && L.pending().length === 2 && L.pending().indexOf('node:' + n.nodes[1]) >= 0 && L.pending().indexOf('node:' + n.nodes[2]) >= 0,
		JSON.stringify(L.pending()));
	L.apply();
	ok('...and only those two are written', nodeOf(n.nodes[1]).elev === 555 && nodeOf(n.nodes[2]).elev === 555 && nodeOf(n.nodes[0]).elev !== 555 && nodeOf(n.nodes[3]).elev !== 555,
		[0, 1, 2, 3].map((i) => nodeOf(n.nodes[i]).elev).join(','));
	L.setSelectionList([]);
	L.cancel();
	L.setReplace('elev', '777');
	L.preview();
	ok('with it checked and nothing selected, nothing would change', L.pending() === null, JSON.stringify(L.pending()));
	L.buildForm();
	ok('...and the form still offers the property list and the box', L.specFields('junction').indexOf('elev') >= 0);
	L.replaceState().selOnly = false;
}

console.log(fails === 0 ? '\nALL PASS' : '\n' + fails + ' FAILED');
process.exit(fails === 0 ? 0 : 1);
