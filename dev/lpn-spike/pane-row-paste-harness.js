// PASTE THAT CREATES ROWS -- ROADMAP Task 610, built to dev/paste-creates-rows-spec.md and, for the
// Vertices cell, dev/agents/data-entry-clerk/task-610-vertex-cell-spec.md. Run with:
//   node dev/lpn-spike/pane-row-paste-harness.js
//
// Tom's conditions are the whole of the task: a paste that ADDS is refused unless every row
// carries an ID that collides with nothing, a link row names two existing nodes, and a vertex cell
// has a stated format. What this asserts:
//
//   1. 400 junction rows pasted into an EMPTY table (through the note that stands in for it)
//      create 400 junctions, at the stated positions, in ONE undo step, and one Ctrl+Z removes all.
//   2. A duplicate ID -- against an existing element, and within the same pasted block -- refuses
//      the WHOLE paste, cells over existing rows included, and the notice names the row.
//   3. A new node with a blank coordinate refuses the whole paste.
//   4. Pipe rows join existing nodes; a pipe naming a missing node refuses the whole paste.
//   5. The Vertices cell: n1/n2/... read in slot order, whole cell or nothing, the typed latitude
//      kept exactly through a save on a geographic project.
//   6. A scenario: a pasted element is born as a drawn one is (inactive in Base, active here), its
//      position is its construction, and its property cells are this scenario's overrides.
//   9. Paste as new rows at end of table is its own action (cell and heading menus arm it, Ctrl+Shift+V does it),
//      it leaves existing rows byte-identical, and an ordinary paste never creates an element.
//   7. A real exported network, tab-separated with a heading row (EPANET's Net1, in this page's own
//      column order), pasted table by table into an empty project.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const fs = require('fs');
const path = require('path');
const { byId, setUnitSet, loadLoopedNetwork } = require('./lpn-dom-stub.js');

let checks = 0, failures = 0;
function report(ok, label, detail) {
	checks++;
	if (!ok) { failures++; }
	console.log(`${ok ? '  ok  ' : ' FAIL '} ${label}${detail === undefined ? '' : '   ' + detail}`);
}

setUnitSet('us');

const L = loadLoopedNetwork(
	"\t\tgetDoc: function () { return doc; }, addNode: addNode, addLink: addLink,\n" +
	"\t\tpaneTableById: paneTableById, openPane: openPane,\n" +
	"\t\trenderTable: function (id) { renderPaneTable(paneTableById(id)); },\n" +
	"\t\tpasteAt: function (id, text) { return panePasteAt(paneTableById(id), libPasteCells(text)); },\n" +
	"\t\tpasteAppend: function (id, text) { var s = paneTableById(id); renderPaneTable(s);\n" +
	"\t\t\treturn panePasteAt(s, libPasteCells(text), { append: true }); },\n" +
	"\t\tcopyClip: function (id) { var s = paneTableById(id), rows = paneTableRowsInOrder(s), cols = paneCols(s),\n" +
	"\t\t\tbox = { r0: 0, r1: rows.length - 1, c0: 0, c1: cols.length - 1 };\n" +
	"\t\t\treturn { text: paneCopyTsv(s, rows, cols, box), cols: paneClipMeta(s, cols, box) }; },\n" +
	"\t\tpasteClip: function (id, text, colsMeta, append) { var s = paneTableById(id); if (append) { renderPaneTable(s); }\n" +
	"\t\t\treturn panePasteAt(s, paneClipCells(text, colsMeta), append ? { append: true } : undefined); },\n" +
	"\t\tremapProbe: function (id, text, colsMeta) { var s = paneTableById(id), cells = paneClipCells(text, colsMeta);\n" +
	"\t\t\treturn paneRemapByKeys(s, paneCols(s), { c0: 0 }, cells, cells.ecClip); },\n" +
	"\t\tcommitCell: function (id, elId, key, text) { var s = paneTableById(id), c = paneColByKey(s, key),\n" +
	"\t\t\tel = (s.group === 'link' ? doc.links : doc.nodes).filter(function (x) { return x.id === elId; })[0],\n" +
	"\t\t\tinput = { value: text, type: 'text', _lpnCell: { c: c, el: el }, setAttribute: function () {}, removeAttribute: function () {}, classList: { add: function () {}, remove: function () {} }, style: {}, readOnly: true };\n" +
	"\t\t\treturn paneCommitCell(input); },\n" +
	"\t\tcopyProps: function (kind, id) { return copyProperties({ kind: kind, id: id }); },\n" +
	"\t\tpasteProps: function (targets) { return pasteProperties(targets); },\n" +
	"\t\tctrlEnter: function (id, r0, r1, c0, c1, ar, ac, pending) { var s = paneTableById(id); return paneCtrlEnterFill(s, { r0: r0, r1: r1, c0: c0, c1: c1, ar: ar, ac: ac }, pending || null); },\n" +
	"\t\tfakeInput: function (id, elId, key, text) { var s = paneTableById(id), c = paneColByKey(s, key),\n" +
	"\t\t\tel = (s.group === 'link' ? doc.links : doc.nodes).filter(function (x) { return x.id === elId; })[0];\n" +
	"\t\t\treturn { value: text, type: 'text', _lpnCell: { c: c, el: el }, setAttribute: function () {}, removeAttribute: function () {}, classList: { add: function () {}, remove: function () {} }, style: {}, readOnly: true }; },\n" +
	"\t\tmultiProbe: function (id, key, value) { var s = paneTableById(id), c = paneColByKey(s, key), host = document.createElement('div'), found = null;\n" +
	"\t\t\tmultiRow(host, c, doc.nodes.filter(function (n) { return n.type === 'junction'; }));\n" +
	"\t\t\t(function walk(e) { if (e && e.setAttribute && e._listeners && e._listeners.change && !found) { found = e; } (e && e.children || []).forEach(walk); })(host);\n" +
	"\t\t\tif (!found) { return null; } found.value = value; found._listeners.change.forEach(function (f) { f(); }); return true; },\n" +
	"\t\tfillDown: function (id) { return paneFillDown(paneTableById(id)); },\n" +
	"\t\tsetLastCopy: function (id) { var s = paneTableById(id), rows = paneTableRowsInOrder(s), cols = paneCols(s), box = { r0: 0, r1: rows.length - 1, c0: 0, c1: cols.length - 1 };\n" +
	"\t\t\tpaneLastCopy = { text: paneCopyTsv(s, rows, cols, box), meta: paneClipMeta(s, cols, box) }; return paneLastCopy.text; },\n" +
	"\t\tpasteNoType: function (id, text, append) { var s = paneTableById(id); if (append) { renderPaneTable(s); } return panePasteAt(s, paneClipCells(text, ''), append ? { append: true } : undefined); },\n" +
	"\t\tspec: paneTableById, armed: function (id) { return !!paneTableById(id).appendArmed; },\n" +
	"\t\tctxMenu: function (id, elId, key) { var s = paneTableById(id); paneOpenContextMenu(s, 1, 1, s.tds[elId][key]); },\n" +
	"\t\tcolMenu: function (id, key) { paneOpenColMenu(paneTableById(id), 1, 1, key); },\n" +
	"\t\theadings: function (id) { return paneCols(paneTableById(id)).map(function (c) { return { key: c.key, h: paneHeadingText(c) }; }); },\n" +
	"\t\ttableOrder: function (id) { return paneTableRowsInOrder(paneTableById(id)).map(function (e) { return e.id; }); },\n" +
	"\t\tselectCell: function (id, elId, key) { paneTableById(id).sel = { aId: elId, aKey: key, fId: elId, fKey: key }; },\n" +
	"\t\tsel: function (id) { return paneTableById(id).sel; },\n" +
	"\t\tcellText: function (id, elId, key) { var s = paneTableById(id),\n" +
	"\t\t\tel = paneTableRowsInOrder(s).filter(function (x) { return x.id === elId; })[0];\n" +
	"\t\t\treturn paneCellText(paneColByKey(s, key), el); },\n" +
	"\t\tsetCell: function (id, elId, key, v) { var s = paneTableById(id),\n" +
	"\t\t\tel = (s.group === 'link' ? doc.links : doc.nodes).filter(function (x) { return x.id === elId; })[0];\n" +
	"\t\t\tvar p = paneParseCellText(paneColByKey(s, key), v); if (p.ok) { paneColByKey(s, key).set(el, p.v); } return p.ok; },\n" +
	"\t\tundoDepth: function () { return undoStack.length; }, undo: undo, redo: redo,\n" +
	"\t\tscnToggle: function (id) { paneScnToggle(paneTableById(id)); },\n" +
	"\t\trename: function (oldId, newId) { saveUndoSnapshot(); applyNodeRename(oldId, newId); completeEdit(null); },\n" +
	"\t\teffective: effective, baseValue: baseValue, hasOverride: hasOverride,\n" +
	"\t\tcreateScenario: createScenario, switchScenario: switchScenario, inBase: inBaseScenario,\n" +
	"\t\tnotice: function () { return document.getElementById('lpn_map_notice').textContent || ''; },\n" +
	"\t\tvalidateNewId: validateNewId,\n" +
	"\t\tnodeById: nodeById, linkById: linkById, outwardX: outwardX, outwardY: outwardY,\n" +
	"\t\tserialize: serializeProject, GEO: LPN_COORDS_GEO,\n" +
	"\t\tsetCoords: function (k) { project.coords = k; },\n" +
	"\t\tsetDefault: function (k, v) { settings.defaults[k] = v; }, getDefault: function (k) { return settings.defaults[k]; },\n" +
	"\t\treset: function () { doc = { nodes: [], links: [], labels: [], customers: [], origin: { x: 0, y: 0 } };\n" +
	"\t\t\tnodeEls = {}; linkEls = {}; labelEls = {}; incidentLinks = {}; labelsByAnchor = {};\n" +
	"\t\t\tnextId = { J: 1, R: 1, T: 1, L: 1, P: 1, V: 1, X: 1 };\n" +
	"\t\t\tscenarios = defaultScenarios(); project.activeScenario = 'base'; undoStack.length = 0;\n" +
	"\t\t\tsettings = defaultSettings(); seedDefaultInputs();\n" +
	"\t\t\tpaneTables().forEach(function (s) { s.sel = null; s.orderIds = null; s.sig = ''; s.cells = null; }); },\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world); rubberBandEl = el('line', {}, world); }\n"
);
L.buildLayers();

function fire(el, type, ev) {
	((el && el._listeners && el._listeners[type]) || []).slice().forEach((f) => f(ev || {}));
}
function tableEl(id) { return byId['lpn_pane_' + id].children.filter((c) => c._tag === 'table')[0]; }
// The empty table's own paste target: the note renderPaneTable() puts where the table would be.
function pasteIntoEmpty(tableId, text) {
	L.openPane(tableId);
	L.renderTable(tableId);
	const host = byId['lpn_pane_' + tableId];
	const note = host.children.filter((c) => c._tag === 'p').slice(-1)[0];
	if (!note || !(note._listeners && note._listeners.paste)) { return null; }
	let prevented = false;
	fire(note, 'paste', { clipboardData: { getData: () => text }, preventDefault: () => { prevented = true; } });
	return { prevented, note };
}
// Every expected sentence is built from the language file, never restated: a reworded string must
// not break this harness (harness_wording_pins).
const PC = global.EngCalcs.pageConfig;
function say(key, vals) {
	let t = String(PC[key]);
	Object.keys(vals || {}).forEach((k) => { t = t.replace('{' + k + '}', String(vals[k])); });
	return t;
}
function has(text, key, vals) { return String(text || '').indexOf(say(key, vals)) >= 0; }
const REFUSED = say('lpn_pane_paste_refused', { reasons: '' }).trim();
function nodes() { return L.getDoc().nodes; }
function dlgButtons() { return byId.lpn_dialog_buttons.children; }
function dlgButton(label) { return dlgButtons().filter((c) => c.textContent === label)[0]; }
function dlgText() { return byId.lpn_dialog_body.children.map((c) => c.textContent).join(' '); }
function links() { return L.getDoc().links; }

console.log('\n--- 1. 400 junction rows into an empty table: 400 junctions, one undo step ---');
{
	L.reset();
	const lines = [];
	for (let i = 1; i <= 400; i++) { lines.push(['J-' + i, String(i * 10), String(i * 5)].join('\t')); }
	const d0 = L.undoDepth(), t0 = Date.now();
	const res = pasteIntoEmpty('junctions', lines.join('\r\n'));
	const ms = Date.now() - t0;
	report(!!res, 'an empty Junctions table offers a paste target');
	report(res && has(res.note.textContent, 'lpn_pane_paste_here'), '...and says so on the note', res && res.note.textContent);
	report(res && res.prevented, 'the paste is claimed, not left to the browser');
	report(nodes().length === 400, '400 junctions were created', String(nodes().length));
	report(nodes().every((n) => n.type === 'junction'), '...all of them junctions');
	const j7 = L.nodeById('J-7');
	report(!!j7 && L.cellText('junctions', 'J-7', 'axis1') === '70' && L.cellText('junctions', 'J-7', 'axis2') === '35',
		'each one sits at the X and Y its row stated', j7 && (L.cellText('junctions', 'J-7', 'axis1') + ',' + L.cellText('junctions', 'J-7', 'axis2')));
	report(j7 && j7.elev === 0 && j7._demand === 0, 'a blank elevation and demand take the new-asset defaults',
		j7 && JSON.stringify({ elev: j7.elev, demand: j7._demand }));
	report(L.undoDepth() === d0 + 1, 'the whole paste is ONE undo snapshot', d0 + ' -> ' + L.undoDepth());
	report(has(L.notice(), 'lpn_pane_pasted_rows', { n: 400, created: 400 }), 'the notice counts rows added, not cells', L.notice());
	report(ms < 5000, '400 rows paste in reasonable time headlessly', ms + ' ms');
	const s = L.sel('junctions');
	report(s && s.aId === 'J-1' && s.fId === 'J-400', 'the new rows are left selected, first to last', JSON.stringify(s));
	L.undo();
	report(nodes().length === 0, 'ONE Ctrl+Z removes all 400', String(nodes().length));
}

console.log('\n--- 2. a duplicate ID refuses the WHOLE paste ---');
{
	L.reset();
	pasteIntoEmpty('junctions', 'A\t0\t0\nB\t10\t0\nC\t20\t0');
	L.setCell('junctions', 'C', 'elev', '100');
	L.openPane('junctions'); L.renderTable('junctions');
	const d0 = L.undoDepth();
	const before = JSON.stringify(nodes());
	let r = L.pasteAppend('junctions', 'D\t30\t0\nA\t40\t0');
	report(r && r.refused === true, 'an ID already in the network refuses the paste', r && JSON.stringify(r.errors));
	report(r && r.errors.length === 1 && r.errors[0] === say('lpn_pane_paste_id_taken', { row: 2, id: 'A' }),
		'...naming the row of the pasted block and the reason', r && r.errors[0]);
	report(nodes().length === 3 && !L.nodeById('D'), 'nothing was created, not even the good row D');
	report(JSON.stringify(nodes()) === before, 'and the existing rows are exactly as they were');
	report(L.undoDepth() === d0, 'a refused paste takes no undo snapshot');
	report(L.notice().indexOf(REFUSED) === 0, 'the notice says nothing was pasted', L.notice());

	r = L.pasteAppend('junctions', 'D\t30\t0\nE\t40\t0\nD\t50\t0');
	report(r && r.refused === true && r.errors.length === 1 && r.errors[0] === say('lpn_pane_paste_id_twice', { row: 3, id: 'D' }),
		'an ID used twice WITHIN the pasted block refuses it too', r && r.errors[0]);
	report(nodes().length === 3, '...and creates nothing', String(nodes().length));

	r = L.pasteAppend('junctions', '\t30\t0\nE F\t40\t0');
	report(r && r.errors.length === 2 && r.errors[0] === say('lpn_pane_paste_no_id', { row: 1 }) && r.errors[1] === say('lpn_pane_paste_bad_id', { row: 2, id: 'E F' }),
		'a blank ID and an ID with a space are each named', r && JSON.stringify(r.errors));

	// Many bad rows: five named, the rest counted.
	const many = [];
	for (let i = 0; i < 12; i++) { many.push('A\t' + i + '\t0'); }
	r = L.pasteAppend('junctions', many.join('\n'));
	report(L.notice().indexOf(REFUSED) === 0 && has(L.notice(), 'lpn_pane_paste_more', { n: 7 }),
		'twelve failing rows: five are named and seven counted', L.notice());

	// A clean block on the new row appends, and the rows above it are byte-identical after.
	r = L.pasteAppend('junctions', 'D\t30\t0\t\t\t1\t560\nE\t40\t0');
	report(r && r.created === 2 && L.nodeById('D') && L.nodeById('E'), 'Paste as new rows at end of table adds every line',
		r && JSON.stringify(r));
	report(JSON.stringify(nodes().slice(0, 3)) === before, 'APPEND TOUCHES NO EXISTING ROW: A, B and C are byte-identical after');
	report(L.tableOrder('junctions').join(',') === 'A,B,C,D,E', 'the table reads A, B, C, D, E', L.tableOrder('junctions').join(','));
	report(L.cellText('junctions', 'D', 'elev') === '560', '...with the new row\'s cells written', L.cellText('junctions', 'D', 'elev'));
	report(has(L.notice(), 'lpn_pane_pasted_rows', { n: 2, created: 2 }), 'the notice says 2 rows, 2 added', L.notice());

	// An ORDINARY paste on the last row is a spreadsheet paste: that row is written (a DIFFERENT
	// value, so the overwrite is visible) and what runs past the bottom is dropped and counted. It
	// never creates an element and never deletes one.
	const n5 = nodes().length, e0 = L.cellText('junctions', 'E', 'elev');
	L.selectCell('junctions', 'E', 'id');
	r = L.pasteAt('junctions', 'E\t45\t0\t\t\t1\t777\nF\t50\t0');
	report(r && r.asked === true && nodes().length === n5 && !L.nodeById('F') && L.cellText('junctions', 'E', 'elev') === e0,
		'an ordinary paste running past the last row writes nothing and creates nothing until it is answered', r && JSON.stringify(r));
	fire(dlgButton(PC.lpn_cancel), 'click');
}

console.log('\n--- 3. a new node with no position refuses the paste ---');
{
	const n0 = nodes().length;
	let r = L.pasteAppend('junctions', 'G\t\t7');
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_no_position', { row: 1, first: PC.lpn_field_x, second: PC.lpn_field_y }),
		'a blank coordinate is refused, naming both axes the project uses', r && r.errors[0]);
	r = L.pasteAppend('junctions', 'G\tabc\t7');
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_bad_cell', { row: 1, text: 'abc', col: PC.lpn_field_x }),
		'a coordinate that is not a number is refused, naming the column', r && r.errors[0]);
	r = L.pasteAppend('junctions', 'G\t50\t0\t\t\t1\tlots');
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_bad_cell', { row: 1, text: 'lots', col: L.headings('junctions').filter((c) => c.key === 'elev')[0].h }),
		'any other cell of a new row that cannot be read refuses it too', r && r.errors[0]);
	report(nodes().length === n0, 'nothing was created by any of them');
}

console.log('\n--- 4. pipe rows join existing nodes; a missing node refuses the paste ---');
{
	L.reset();
	pasteIntoEmpty('junctions', 'N1\t0\t0\nN2\t100\t0\nN3\t100\t100');
	const cols = L.headings('pipes').map((c) => c.key);
	function pipeRow(o) { return cols.map((k) => (o[k] === undefined ? '' : String(o[k]))).join('\t'); }
	let res = pasteIntoEmpty('pipes', [pipeRow({ id: 'P1', from: 'N1', to: 'N2', diameter: 8 }),
		pipeRow({ id: 'P2', from: 'N2', to: 'N3' })].join('\n'));
	report(links().length === 2, 'two pipe rows create two pipes', String(links().length));
	const p1 = L.linkById('P1'), p2 = L.linkById('P2');
	report(p1 && p1.from === 'N1' && p1.to === 'N2' && p1.type === 'pipe', 'P1 joins N1 to N2');
	report(p1 && p1._diameter === 8, 'a stated diameter is written', p1 && String(p1._diameter));
	report(p2 && p2._diameter === L.getDefault('diameter') && p2.lenAuto === true && Math.abs(p2._length - 100) < 1e-9,
		'a blank diameter takes the new-asset default, and the length follows the drawing as a drawn pipe\'s does',
		p2 && JSON.stringify({ d: p2._diameter, len: p2._length, auto: p2.lenAuto }));
	let r = L.pasteAppend('pipes', [pipeRow({ id: 'P3', from: 'N3', to: 'N1' }), pipeRow({ id: 'P3b', from: 'N3', to: 'N9' })].join('\n'));
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_no_node', { row: 2, id: 'N9' }),
		'a pipe naming a node that does not exist refuses the paste', r && r.errors[0]);
	r = L.pasteAppend('pipes', pipeRow({ id: 'P3', from: 'N3' }));
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_no_ends', { row: 1 }),
		'a pipe with a blank To refuses the paste', r && r.errors[0]);
	r = L.pasteAppend('pipes', pipeRow({ id: 'P3', from: 'N3', to: 'N3' }));
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_same_ends', { row: 1 }),
		'a pipe from a node to itself refuses the paste', r && r.errors[0]);
	r = L.pasteAppend('pipes', pipeRow({ id: 'P1', from: 'N3', to: 'N1' }));
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_id_taken', { row: 1, id: 'P1' }),
		'a pipe ID another PIPE already has is taken', r && r.errors[0]);
	report(links().length === 2, 'none of those created anything', String(links().length));
	// **NODES AND LINKS ARE SEPARATE NAMESPACES** (Tom, 2026-09-26: "Junctions and pipes can use
	// same ID."). A pipe may be called N1 while junction N1 exists.
	r = L.pasteAppend('pipes', pipeRow({ id: 'N1', from: 'N3', to: 'N1' }));
	report(r && r.created === 1 && L.linkById('N1') && L.nodeById('N1') && L.linkById('N1').from === 'N3',
		'a pipe may share its ID with a junction, by paste', r && JSON.stringify(r));
	// ...and by rename, through the same rule the Properties box and the ID cell use.
	report(L.validateNewId('N2', 'P2', 'link') === true, 'renaming pipe P2 to N2 (a junction\'s ID) is allowed');
	report(L.validateNewId('P1', 'P2', 'link') !== true, 'renaming it to P1 (another pipe\'s) is not');
	report(L.validateNewId('N3', 'N2', 'node') !== true && L.validateNewId('P1', 'N2', 'node') === true,
		'and for a node: another node\'s ID is taken, a pipe\'s is free');
	L.setCell('pipes', 'P2', 'id', 'N2');
	report(L.linkById('N2') && L.nodeById('N2') && L.linkById('N2').from === 'N2' && L.linkById('N2').to === 'N3',
		'the ID cell renames pipe P2 to N2, and its ends still name junctions N2 and N3');
}

console.log('\n--- 5. the Vertices cell, per the clerk\'s vertex spec ---');
{
	const cols = L.headings('pipes');
	const vh = cols.filter((c) => c.key === 'verts')[0];
	report(!!vh && vh.h === 'Vertices (X/Y|X/Y|…)', 'the Pipes table has a Vertices column whose heading states the order', vh && vh.h);
	const keys = cols.map((c) => c.key);
	function pipeRow(o) { return keys.map((k) => (o[k] === undefined ? '' : String(o[k]))).join('\t'); }
	let r = L.pasteAppend('pipes', pipeRow({ id: 'P4', from: 'N1', to: 'N3', verts: '0/100/50/120' }));
	const p4 = L.linkById('P4');
	report(r && r.created === 1 && p4 && p4.verts.length === 2, 'n1/n2/n3/n4 is two vertices', p4 && JSON.stringify(p4.verts));
	report(p4 && L.outwardX(p4.verts[0].x) === 0 && L.outwardY(p4.verts[0].y) === 100 &&
		L.outwardX(p4.verts[1].x) === 50 && L.outwardY(p4.verts[1].y) === 120,
		'...read in pairs, X then Y on a grid project, From end first');
	// A pasted flat n1/n2/n3/n4 cell (the old format) reads back with the new '|'-between-vertices
	// display (Tom, 2026-09-27): '/' still joins a pair, '|' now separates one vertex from the next.
	report(L.cellText('pipes', 'P4', 'verts') === '0/100|50/120', 'the cell reads back with the new vertex-separator display', L.cellText('pipes', 'P4', 'verts'));
	report(p4 && Math.abs(p4._length - (100 + Math.hypot(50, 20) + Math.hypot(50, 20))) < 1e-9,
		'the auto length follows the bends', p4 && String(p4._length));
	r = L.pasteAppend('pipes', pipeRow({ id: 'P5', from: 'N1', to: 'N3', verts: '0/100/50' }));
	report(r && r.refused === true && r.errors[0] === say('lpn_pane_paste_bad_cell', { row: 1, text: '0/100/50', col: vh.h }),
		'an odd count refuses the whole paste', r && r.errors[0]);
	r = L.pasteAppend('pipes', pipeRow({ id: 'P5', from: 'N1', to: 'N3', verts: '0,100,50,120' }));
	report(r && r.refused === true, 'commas are not the separator, and a cell using them is refused, not half-read', r && r.errors[0]);
	// On an existing pipe, a bad cell is refused and counted like any other cell, and the old
	// vertices stay; a good one replaces them; an empty one straightens it.
	L.selectCell('pipes', 'P4', 'verts');
	r = L.pasteAt('pipes', '1/2/3');
	report(r && r.refused === 1 && L.linkById('P4').verts.length === 2, 'a malformed cell on an existing pipe leaves its vertices alone');
	L.selectCell('pipes', 'P4', 'verts');
	r = L.pasteAt('pipes', '10/110');
	report(L.linkById('P4').verts.length === 1 && L.cellText('pipes', 'P4', 'verts') === '10/110', 'a good one replaces them');
	report(L.setCell('pipes', 'P4', 'verts', '') && L.linkById('P4').verts.length === 0, 'an empty cell is a straight pipe');

	// A geographic project: latitude first, and the typed characters survive a save.
	L.reset();
	L.setCoords(L.GEO);
	pasteIntoEmpty('junctions', 'G1\t40.7128\t-74.006\nG2\t40.7306\t-73.9866');
	const gh = L.headings('junctions');
	report(gh[1].h === 'Latitude' && gh[2].h === 'Longitude', 'a geographic project reads Latitude, Longitude', gh[1].h + ', ' + gh[2].h);
	const vcol = L.headings('pipes').filter((c) => c.key === 'verts')[0];
	report(vcol && vcol.h === 'Vertices (Lat/Lon|Lat/Lon|…)', '...and so does the Vertices heading', vcol && vcol.h);
	const gkeys = L.headings('pipes').map((c) => c.key);
	pasteIntoEmpty('pipes', gkeys.map((k) => ({ id: 'GP', from: 'G1', to: 'G2', verts: '40.7135/-74.0071/40.72/-73.99' })[k] || '').join('\t'));
	report(L.cellText('pipes', 'GP', 'verts') === '40.7135/-74.0071|40.72/-73.99', 'the vertex cell reads back the typed latitude and longitude',
		L.cellText('pipes', 'GP', 'verts'));
	const saved = L.serialize();
	const sv = saved.links.filter((l) => l.id === 'GP')[0].verts;
	report(sv[0].y === 40.7135 && sv[0].x === -74.0071 && sv[1].y === 40.72 && sv[1].x === -73.99,
		'a save writes the typed numbers exactly, not a projection residual', JSON.stringify(sv));
	const sn = saved.nodes.filter((n) => n.id === 'G1')[0];
	report(sn.y === 40.7128 && sn.x === -74.006, 'and a pasted node\'s position too', JSON.stringify({ x: sn.x, y: sn.y }));
	const r2 = L.pasteAppend('junctions', 'G3\t95\t0');
	report(r2 && r2.refused === true && r2.errors[0] === say('lpn_pane_paste_bad_cell', { row: 1, text: '95', col: PC.lpn_field_lat }), 'a latitude off the map is refused', r2 && r2.errors[0]);
	L.setCoords(undefined);
}

console.log('\n--- 6. inside a scenario: born as a drawn element is, cells as overrides ---');
{
	L.reset();
	pasteIntoEmpty('junctions', 'B1\t0\t0\t\t\t1\t10\t5');
	const scn = L.createScenario('Growth');
	L.switchScenario(scn.id);
	const r = L.pasteAppend('junctions', 'S1\t50\t0\t\t\t1\t20\t7');
	const s1 = L.nodeById('S1');
	report(r && r.created === 1 && !!s1, 'a scenario paste creates the new junction');
	report(s1 && s1._active === false && L.hasOverride(s1, 'active') && L.effective(s1, 'active') === true,
		'it is born inactive in Base and active in this scenario, exactly as a drawn one is');
	report(s1 && L.cellText('junctions', 'S1', 'axis1') === '50' && s1.x === 50 && !L.hasOverride(s1, 'x'),
		'its position is its construction, not an override on a node at 0, 0');
	report(s1 && L.hasOverride(s1, 'demand') && L.effective(s1, 'demand') === 7,
		'its demand, an overridable property, is this scenario\'s override', s1 && String(L.effective(s1, 'demand')));
	const b1 = L.nodeById('B1');
	report(L.baseValue(b1, 'demand') === 5, 'the existing row\'s Base demand did not move', String(L.baseValue(b1, 'demand')));
	L.undo();
	report(!L.nodeById('S1'), 'one Ctrl+Z takes the scenario paste back');
	L.switchScenario('base');
}

console.log('\n--- 7. undo restores exactly ---');
{
	L.reset();
	pasteIntoEmpty('junctions', 'U1\t0\t0\nU2\t10\t0');
	const before = JSON.stringify(L.serialize().nodes);
	L.pasteAppend('junctions', 'U3\t20\t0\nU4\t30\t0\t\t\t1\t99');
	report(nodes().length === 4 && L.nodeById('U4').elev === 99, 'the paste landed');
	L.undo();
	report(JSON.stringify(L.serialize().nodes) === before, 'Ctrl+Z restores the document byte for byte');
}

console.log('\n--- 8. a real exported network: Net1, tab-separated, with a heading row ---');
{
	L.reset();
	const inp = fs.readFileSync(path.join(__dirname, 'reference', 'Net1.inp'), 'utf8');
	const sec = {};
	let cur = null;
	inp.split(/\r?\n/).forEach((ln) => {
		const m = /^\s*\[(\w+)\]/.exec(ln);
		if (m) { cur = m[1]; sec[cur] = sec[cur] || []; return; }
		const t = ln.replace(/;.*$/, '').trim();
		if (cur && t) { sec[cur].push(t.split(/\s+/)); }
	});
	const xy = {};
	sec.COORDINATES.forEach((r) => { xy[r[0]] = [r[1], r[2]]; });
	// The sheet a clerk would keep: this page's own headings (a copy never puts these on the
	// clipboard itself, R-310, but an external spreadsheet's export legitimately has them), one
	// row per element, blanks where the sheet has nothing to say.
	function sheet(tableId, rows) {
		const hs = L.headings(tableId);
		return [hs.map((c) => c.h).join('\t')].concat(rows.map((o) => hs.map((c) => (o[c.key] === undefined ? '' : String(o[c.key]))).join('\t'))).join('\r\n');
	}
	pasteIntoEmpty('junctions', sheet('junctions', sec.JUNCTIONS.map((r) => ({ id: r[0], axis1: xy[r[0]][0], axis2: xy[r[0]][1], elev: r[1], demand: r[2] }))));
	pasteIntoEmpty('reservoirs', sheet('reservoirs', sec.RESERVOIRS.map((r) => ({ id: r[0], axis1: xy[r[0]][0], axis2: xy[r[0]][1], head: r[1] }))));
	pasteIntoEmpty('tanks', sheet('tanks', sec.TANKS.map((r) => ({ id: r[0], axis1: xy[r[0]][0], axis2: xy[r[0]][1], elev: r[1], level: r[2], minLevel: r[3], maxLevel: r[4], tankDiameter: r[5] }))));
	// Net1 has junction 10 AND pipe 10, and with nodes and links in separate namespaces (Tom,
	// 2026-09-26) its pipe sheet pastes verbatim, exactly as EPANET wrote it.
	pasteIntoEmpty('pipes', sheet('pipes', sec.PIPES.map((r) => ({ id: r[0], from: r[1], to: r[2], length: r[3], diameter: r[4], roughness: r[5] }))));
	const pipesSaid = L.notice();
	pasteIntoEmpty('pumps', sheet('pumps', sec.PUMPS.map((r) => ({ id: r[0], from: r[1], to: r[2] }))));
	report(nodes().filter((n) => n.type === 'junction').length === sec.JUNCTIONS.length &&
		nodes().filter((n) => n.type === 'reservoir').length === 1 && nodes().filter((n) => n.type === 'tank').length === 1,
		'every junction, the reservoir and the tank were created, and no heading row became a node',
		nodes().map((n) => n.id).join(','));
	report(!L.nodeById('ID'), 'the heading row was recognized and skipped');
	report(links().filter((l) => l.type === 'pipe').length === sec.PIPES.length && links().filter((l) => l.type === 'pump').length === 1,
		'every pipe and the pump were created', String(links().length) + ' / ' + pipesSaid);
	report(!!L.linkById('10') && !!L.nodeById('10') && L.linkById('10').from === '10' && L.linkById('10').to === '11',
		'pipe 10 and junction 10 both exist, and pipe 10 joins junctions 10 and 11');
	const bad = sec.PIPES.filter((r) => { const l = L.linkById(r[0]); return !l || l.from !== r[1] || l.to !== r[2] ||
		l._diameter !== +r[4] || l._length !== +r[3] || l._roughness !== +r[5] || l.lenAuto !== false; });
	report(bad.length === 0, 'each pipe has its ends, length, diameter and roughness from the sheet, and a typed length turns Auto off',
		bad.map((r) => r[0]).join(','));
	const j12 = L.nodeById('12'), t2 = L.nodeById('2');
	report(j12 && j12.elev === 700 && L.baseValue(j12, 'demand') === 150 && L.cellText('junctions', '12', 'axis1') === '50',
		'junction 12 carries its elevation, demand and X', j12 && JSON.stringify({ e: j12.elev, x: L.cellText('junctions', '12', 'axis1') }));
	report(t2 && t2.minLevel === 100 && t2.maxLevel === 150 && t2.tankDiameter === 50.5, 'the tank carries its levels and diameter');
}

console.log('\n--- 9. Paste as new rows at end of table: the menu arms it, Ctrl+Shift+V does it, an ordinary paste never does ---');
{
	L.reset();
	pasteIntoEmpty('junctions', 'K1\t0\t0\nK2\t10\t0\nK3\t20\t0');
	L.openPane('junctions'); L.renderTable('junctions');
	const spec = L.spec('junctions');
	const table = () => tableEl('junctions');
	function menuEl() { return global.document.body.children.filter((c) => c['class'] === 'lpn-pane-ctxmenu' || c.className === 'lpn-pane-ctxmenu').slice(-1)[0]; }
	function item(menu) { return menu && menu.children.filter((b) => (b.textContent || '').indexOf(PC.lpn_pane_paste_append) === 0)[0]; }
	function paste(text) { fire(table(), 'paste', { clipboardData: { getData: () => text }, preventDefault: () => {} }); }
	function key(name, mod) {
		fire(table(), 'keydown', Object.assign({ key: name, shiftKey: false, ctrlKey: false, metaKey: false, altKey: false,
			preventDefault: function () {} }, mod || {}));
	}
	const before = JSON.stringify(nodes());
	L.selectCell('junctions', 'K3', 'elev');
	L.ctxMenu('junctions', 'K3', 'elev');
	const it = item(menuEl());
	report(!!it && (it.textContent || '').indexOf('Ctrl+Shift+V') > 0, 'the cell menu offers Paste as new rows at end of table, with its shortcut', it && it.textContent);
	fire(it, 'click');
	report(L.armed('junctions') && byId.lpn_pane_junctions.classList.contains('lpn-pane-appending'),
		'choosing it arms the table, visibly');
	report(L.notice() === PC.lpn_pane_paste_armed, '...and says to press Ctrl+V', L.notice());
	paste('K4\t30\t0\nK5\t40\t0');
	report(nodes().length === 5 && JSON.stringify(nodes().slice(0, 3)) === before,
		'the paste appends K4 and K5 and leaves K1..K3 byte-identical', L.tableOrder('junctions').join(','));
	report(!L.armed('junctions') && !byId.lpn_pane_junctions.classList.contains('lpn-pane-appending'), 'and the table is disarmed after it');
	// Esc cancels an armed table.
	L.colMenu('junctions', 'elev');
	const it2 = item(menuEl());
	report(!!it2, 'the heading menu offers it too');
	fire(it2, 'click');
	report(L.armed('junctions'), '...and arms the table the same way');
	key('Escape');
	report(!L.armed('junctions'), 'Esc cancels it');
	const before5 = JSON.stringify(nodes());
	L.selectCell('junctions', 'K5', 'id');
	paste('K6\t50\t0');
	report(nodes().length === 5 && dlgText().endsWith(say('lpn_pane_paste_ids_differ', { n: 1 })),
		'after Esc, a paste is ordinary again: standing on K5 it would rename K5, so it asks', dlgText());
	fire(dlgButton(PC.lpn_cancel), 'click');
	report(JSON.stringify(nodes()) === before5, '...and Cancel leaves K5 as it was');
	// Ctrl+Shift+V: the keydown marks the paste the browser then raises.
	L.selectCell('junctions', 'K5', 'elev');
	key('V', { ctrlKey: true, shiftKey: true });
	paste('K6\t50\t0\nK7\t60\t0');
	report(nodes().length === 7 && L.nodeById('K6') && L.nodeById('K7') && JSON.stringify(nodes().slice(0, 5)) === before5,
		'Ctrl+Shift+V appends K6 and K7 without touching K1..K5', L.tableOrder('junctions').join(','));
	L.selectCell('junctions', 'K7', 'elev');
	paste('70');
	report(nodes().length === 7 && L.nodeById('K7').elev === 70, 'the next plain Ctrl+V is ordinary again');
	// Text and Customers create rows by paste too (Tom, 2026-09-28: "Nothing about text is harder
	// to put in a table than a junction is"), so the action is offered there as well.
	pasteIntoEmpty('text', 'X1\t\t\tK1\t\tWords');
	L.openPane('text'); L.renderTable('text');
	L.ctxMenu('text', 'X1', 'sizeMult');
	const itText = item(menuEl());
	report(!!itText, 'the Text table\'s cell menu offers Paste as new rows at end of table too', itText && itText.textContent);
}

console.log('\n--- 10. 100 rows pasted on the first of 50: the paste asks ---');
{
	function setup() {
		L.reset();
		const l = [];
		for (let i = 1; i <= 50; i++) { l.push(['R' + i, String(i), '0', '', '', '1', String(100 + i)].join('\t')); }
		pasteIntoEmpty('junctions', l.join('\n'));
		L.openPane('junctions'); L.renderTable('junctions');
		L.selectCell('junctions', 'R1', 'id');
		return JSON.stringify(nodes());
	}
	const hundred = [];
	for (let i = 1; i <= 100; i++) { hundred.push(['R' + i, String(i), '0', '', '', '1', String(500 + i)].join('\t')); }
	const text = hundred.join('\n');
	const say3 = (k) => say(k, { n: 100, fit: 50, extra: 50 });

	let orig = setup(), d0 = L.undoDepth();
	let r = L.pasteAt('junctions', text);
	report(r && r.asked === true && r.fit === 50 && r.extra === 50, 'it asks rather than dropping the other 50', r && JSON.stringify(r));
	report(dlgText().endsWith(say3('lpn_pane_paste_overflow')), 'the question names 100, 50 and 50', dlgText());
	report(dlgText().indexOf(say('lpn_pane_paste_width_first', { cols: L.headings('junctions').slice(0, 7).map((h) => h.h).join(', ') }).split('{n}').join('7')) === 0, '...after the paste\'s width sentence, which leads the question', dlgText());
	report(dlgButtons().map((b) => b.textContent).join(' | ') === [say3('lpn_pane_paste_overflow_add'), say3('lpn_pane_paste_overflow_fit'), PC.lpn_cancel].join(' | '),
		'three answers: add, fit only, cancel', dlgButtons().map((b) => b.textContent).join(' | '));
	report(JSON.stringify(nodes()) === orig && L.undoDepth() === d0, 'nothing is written while it asks');
	fire(dlgButton(say3('lpn_pane_paste_overflow_add')), 'click');
	report(nodes().length === 100 && L.nodeById('R100') && L.nodeById('R1').elev === 501 && L.nodeById('R100').elev === 600,
		'Add: 100 rows, the 50 overwritten and 50 added', String(nodes().length));
	report(L.undoDepth() === d0 + 1, '...as ONE undo step', d0 + ' -> ' + L.undoDepth());
	L.undo();
	report(JSON.stringify(nodes()) === orig, 'one Ctrl+Z restores the original 50 exactly');

	orig = setup(); d0 = L.undoDepth();
	L.pasteAt('junctions', text);
	fire(dlgButton(say3('lpn_pane_paste_overflow_fit')), 'click');
	report(nodes().length === 50 && L.nodeById('R1').elev === 501 && L.nodeById('R50').elev === 550 && !L.nodeById('R51'),
		'Fit only: the 50 are changed and none added', String(nodes().length));

	orig = setup(); d0 = L.undoDepth();
	L.pasteAt('junctions', text);
	fire(dlgButton(PC.lpn_cancel), 'click');
	report(JSON.stringify(nodes()) === orig && L.undoDepth() === d0, 'Cancel: nothing changed');

	// A left-over row that would be refused: the dialog says why and withholds Add.
	orig = setup();
	const bad = hundred.slice(); bad[79] = 'R3\t80\t0';
	r = L.pasteAt('junctions', bad.join('\n'));
	report(r && r.errors.length === 1 && dlgText().indexOf(say('lpn_pane_paste_id_taken', { row: 80, id: 'R3' })) >= 0,
		'a left-over row that fails is named in the question', dlgText());
	report(!dlgButton(say3('lpn_pane_paste_overflow_add')) && !!dlgButton(say3('lpn_pane_paste_overflow_fit')) && !!dlgButton(PC.lpn_cancel),
		'...and only Fit only and Cancel are offered');
	fire(dlgButton(PC.lpn_cancel), 'click');
	report(JSON.stringify(nodes()) === orig, '...and Cancel leaves the table as it was');
}

console.log('\n--- 11. a paste that would change IDs asks first, in Tom\'s words ---');
{
	L.reset();
	pasteIntoEmpty('junctions', 'M1\t0\t0\t\t\t1\t1\nM2\t10\t0\t\t\t1\t2\nM3\t20\t0\t\t\t1\t3\nM4\t30\t0\t\t\t1\t4');
	L.openPane('junctions'); L.renderTable('junctions');
	const orig = JSON.stringify(nodes()), d0 = L.undoDepth();
	L.selectCell('junctions', 'M1', 'id');
	let r = L.pasteAt('junctions', 'M1\t0\t0\t\t\t1\t11\nM2\t10\t0\t\t\t1\t12');
	report(r && !r.asked && L.nodeById('M1').elev === 11 && L.nodeById('M2').elev === 12, 'matching IDs ask nothing', r && JSON.stringify(r));
	L.undo();
	L.selectCell('junctions', 'M1', 'id');
	r = L.pasteAt('junctions', 'X1\t0\t0\nM2\t10\t0\nX3\t20\t0\nX4\t30\t0');
	report(r && r.asked && r.idChanges === 3 && dlgText().endsWith(say('lpn_pane_paste_ids_differ', { n: 3 })) && dlgText().indexOf('Columns in this paste (3) were read as the first columns of this table') === 0,
		'three differing IDs ask, with n = 3', dlgText());
	report(dlgButtons().map((b) => b.textContent).join('|') === [PC.points_data_paste, PC.lpn_cancel].join('|'), '...offering Paste and Cancel');
	fire(dlgButton(PC.lpn_cancel), 'click');
	report(JSON.stringify(nodes()) === orig && L.undoDepth() === d0, 'Cancel changes nothing');
	L.pasteAt('junctions', 'X1\t0\t0\nM2\t10\t0\nX3\t20\t0\nX4\t30\t0');
	fire(dlgButton(PC.points_data_paste), 'click');
	report(L.nodeById('X1') && L.nodeById('X3') && L.nodeById('X4') && !L.nodeById('M1') && nodes().length === 4,
		'Paste renames the three', nodes().map((n) => n.id).join(','));
	report(L.undoDepth() === d0 + 1, '...as one undo step', d0 + ' -> ' + L.undoDepth());
	L.undo();
	report(JSON.stringify(nodes()) === orig, 'and one Ctrl+Z puts the four IDs back');
	// Both questions: the IDs first, then the overflow.
	L.selectCell('junctions', 'M3', 'id');
	r = L.pasteAt('junctions', 'Y3\t20\t0\nM4\t30\t0\nM5\t40\t0');
	report(r && r.idChanges === 1, 'a paste that renames AND overflows asks about the IDs first');
	fire(dlgButton(PC.points_data_paste), 'click');
	report(dlgText().endsWith(say('lpn_pane_paste_overflow', { n: 3, fit: 2, extra: 1 })), '...then about the row left over', dlgText());
	fire(dlgButton(say('lpn_pane_paste_overflow_add', { extra: 1 })), 'click');
	report(L.nodeById('Y3') && L.nodeById('M5') && nodes().length === 5 && L.undoDepth() === d0 + 1,
		'...and both land as one undo step', nodes().map((n) => n.id).join(','));
}

console.log('\n--- 12. twenty bad IDs in one paste: ONE message, not twenty alerts ---');
{
	L.reset();
	const l = [];
	for (let i = 1; i <= 25; i++) { l.push(['Z' + i, String(i), '0'].join('\t')); }
	pasteIntoEmpty('junctions', l.join('\n'));
	L.openPane('junctions'); L.renderTable('junctions');
	const orig = JSON.stringify(nodes()), d0 = L.undoDepth();
	let alerts = 0, notices = 0;
	const oldAlert = global.window.alert, oldGAlert = global.alert;
	global.window.alert = global.alert = () => { alerts++; };
	const box = byId.lpn_map_notice, last = box.textContent;
	const bad = [];
	for (let i = 1; i <= 20; i++) { bad.push('Z' + (i + 1) + '\t' + i + '\t0'); }   // each names its neighbour: taken
	L.selectCell('junctions', 'Z1', 'id');
	const r = L.pasteAt('junctions', bad.join('\n'));
	if (box.textContent !== last) { notices++; }
	global.window.alert = oldAlert; global.alert = oldGAlert;
	report(alerts === 0, 'no alert at all', String(alerts));
	report(notices === 1 && r && r.refused === true && r.errors.length === 20, 'exactly one notice, refusing the paste with 20 reasons', r && String(r.errors.length));
	report(L.notice().indexOf(REFUSED) === 0 && has(L.notice(), 'lpn_pane_paste_more', { n: 15 }) &&
		has(L.notice(), 'lpn_pane_paste_id_taken', { row: 1, id: 'Z2' }), '...naming five rows and counting fifteen', L.notice());
	report(JSON.stringify(nodes()) === orig && L.undoDepth() === d0, 'and nothing was written');
}

console.log('\n--- 13. Follow DEM is not on every project: the copy carries its columns\' keys, so a paste lands by column; text from outside lands by position ---');
{
	// placed: one node follows, so the column is shown (demFollowDoor()). grid: nothing follows, no door.
	const setProp = (id, k, v) => { L.setCell('junctions', id, k, v); };
	function build() {
		L.reset();
		const a = L.addNode('junction', 10, 10, 'JA'), b = L.addNode('junction', 20, 10, 'JB'), t = L.addNode('tank', 30, 10, 'TA');
		return { a, b, t };
	}
	function copyTsv(id) {
		const keys = L.headings(id).map((h) => h.key);
		return { keys, text: L.tableOrder(id).map((eid) => keys.map((k) => L.cellText(id, eid, k)).join('\t')).join('\n') };
	}
	function fill() {
		const { a, b, t } = build();
		setProp('JA', 'elev', '123.5'); setProp('JA', 'demand', '7.25'); setProp('JB', 'elev', '88'); setProp('JB', 'demand', '3');
		L.setCell('tanks', 'TA', 'elev', '432.1'); L.setCell('tanks', 'TA', 'tankDiameter', '50');
		return { a, b, t };
	}
	// the placed copy
	fill();
	L.nodeById('JB').demFollow = true;
	const pj = copyTsv('junctions'), pt = copyTsv('tanks');
	const ie = pj.keys.indexOf('elev');
	report(pj.keys[ie + 1] === 'demFollow' && pt.keys[pt.keys.indexOf('elev') + 1] === 'demFollow', 'the placed tables carry Follow DEM right after Elevation', pj.keys.join(','));
	const cj = L.copyClip('junctions'), ct = L.copyClip('tanks');
	report(cj.text === pj.text && !/<|data-ec/.test(cj.text), 'the plain text of a copy is the cells and nothing else (a spreadsheet sees what it saw before)');
	const cm = JSON.parse(cj.cols);
	report(cm.keys.join() === pj.keys.join() && cm.group === 'node' && cm.type === 'junction', 'the private type names the columns, the group and the type', cj.cols.slice(0, 100));
	// grid: same ids, nothing follows
	build();
	const gj0 = copyTsv('junctions');
	report(gj0.keys.indexOf('demFollow') < 0, 'a grid project shows no Follow DEM column', gj0.keys.join(','));
	// paste the placed junctions and tank as new rows into the grid project, IDs changed as a clerk must (keys from the clipboard, not the content)
	const rename = (t, f) => t.split('\n').map((l, i) => l.replace(/^[^\t]*/, f(i))).join('\n');
	L.pasteClip('junctions', rename(cj.text, (i) => 'N' + i), cj.cols, true);
	const nj = L.getDoc().nodes.filter((n) => /^N\d/.test(n.id));
	const vJ = nj.map((n) => L.cellText('junctions', n.id, 'elev') + '/' + L.cellText('junctions', n.id, 'demand'));
	report(nj.length === 2 && vJ.join('|') === '123.5/7.25|88/3', 'placed Junctions pasted into a grid project: Elevation and demand land right', vJ.join('|') + ' ' + L.notice());
	report(nj.every((n) => !n.demFollow), '...and nothing follows the DEM there');
	L.pasteClip('tanks', rename(ct.text, () => 'NT'), ct.cols, true);
	const nt = L.nodeById('NT');
	const tk = pt.keys.filter((k) => k !== 'demFollow');
	const same = nt && tk.every((k) => k === 'id' || L.cellText('tanks', 'NT', k) === pt.text.split('\n')[0].split('\t')[pt.keys.indexOf(k)]);
	report(!!nt && same, 'placed Tanks pasted into a grid project: every cell lands (elevation, levels, diameter)', nt ? tk.map((k) => k + '=' + L.cellText('tanks', 'NT', k)).join(' ') : L.notice());
	report(nt && L.cellText('tanks', 'NT', 'tankDiameter') === '50' && L.cellText('tanks', 'NT', 'elev') === '432.1', '...Diameter 50 and Elevation 432.1 by value');
	// the reverse: a grid copy over a placed project's existing rows, Follow DEM left alone
	build();
	const gclip = L.copyClip('junctions');
	fill();
	L.addNode('junction', 40, 10, 'JC'); L.nodeById('JC').demFollow = true; L.nodeById('JA').demFollow = true;   // the door stays open; JA follows
	const gtext = gclip.text.split('\n').map((l, i) => l.replace(/^[^\t]*/, i ? 'JB' : 'JA')).join('\n');
	const gkeys = JSON.parse(gclip.cols).keys;
	const gset = (t, k, v) => t.split('\n').map((l) => { const c = l.split('\t'); c[gkeys.indexOf(k)] = v; return c.join('\t'); }).join('\n');
	L.selectCell('junctions', 'JA', 'id');
	L.pasteClip('junctions', gset(gset(gtext, 'elev', '55'), 'demand', '9'), gclip.cols);
	report(L.cellText('junctions', 'JA', 'elev') === '55' && L.cellText('junctions', 'JA', 'demand') === '9',
		'a grid project\'s Junctions pasted into a placed project land right', L.cellText('junctions', 'JA', 'elev') + ' ' + L.cellText('junctions', 'JA', 'demand') + ' ' + L.notice());
	report(L.nodeById('JC').demFollow === true, '...and a node outside the paste still follows');
	// the remap leaves unmatched cells undefined, never an empty text a validator would read
	const probe = L.remapProbe('junctions', gtext, gclip.cols);
	report(!!probe && probe.cells.every((l) => l.length === probe.width) && probe.cells[0][L.headings('junctions').findIndex((h) => h.key === 'demFollow')] === undefined && Object.keys(probe.skips).length > 0,
		'a column the copy lacks is left undefined in the mapped block, and skipped', JSON.stringify(Object.keys(probe.skips)));
	// same layout, placed to placed, with keys: unchanged
	const same2 = L.copyClip('junctions');
	const valsBefore = JSON.stringify(L.getDoc().nodes.map((n) => [n.id, n.elev, n.demFollow === true, n.demand]));
	L.selectCell('junctions', 'JA', 'id');
	L.pasteClip('junctions', same2.text, same2.cols);
	const vals = () => JSON.stringify(L.getDoc().nodes.map((n) => [n.id, n.elev, n.demFollow === true, n.demand]));
	report(vals() === valsBefore, 'a same-layout paste of the page\'s own copy changes nothing', L.notice());
	// text from OUTSIDE (no keys) is by position, as before Follow DEM existed
	const keysP = L.headings('junctions').map((h) => h.key);
	const row = (id, over) => keysP.map((k) => (over[k] !== undefined ? over[k] : L.cellText('junctions', id, k))).join('\t');
	// one column WIDER (a spreadsheet with a notes column at the end), Base demand all 0: nothing is dropped or shifted
	L.selectCell('junctions', 'JA', 'id');
	(L.pasteAt('junctions', row('JA', { elev: '61', demFollow: '1', demand: '0' }) + '\tnotes here\n' + row('JB', { elev: '62', demFollow: '0', demand: '0' }) + '\tmore notes'));
	report(L.cellText('junctions', 'JA', 'elev') === '61' && L.cellText('junctions', 'JB', 'elev') === '62' && L.cellText('junctions', 'JA', 'demand') === '0' && L.cellText('junctions', 'JB', 'demand') === '0',
		'a spreadsheet paste one column wider, Demand all 0: lands by position, the Demand column kept', L.cellText('junctions', 'JA', 'elev') + '/' + L.cellText('junctions', 'JA', 'demand') + ' ' + L.notice());
	report(L.nodeById('JA').demFollow === true && !L.nodeById('JB').demFollow, '...and the Follow DEM cells are the ones in the Follow DEM column');
	// one column NARROWER from outside: by position (the cell under Follow DEM gets what the sheet's next column holds), nothing is inserted
	const narrowKeys = keysP.filter((k) => k !== 'demFollow');
	const narrow = narrowKeys.map((k) => (k === 'elev' ? '70' : k === 'demand' ? '5' : L.cellText('junctions', 'JA', k))).join('\t');
	L.selectCell('junctions', 'JA', 'id');
	(L.pasteAt('junctions', narrow));
	report(L.cellText('junctions', 'JA', 'elev') === '70' && L.cellText('junctions', 'JA', 'demand') !== '5', 'a spreadsheet paste one column narrower: by position, no cell is inserted', 'elev ' + L.cellText('junctions', 'JA', 'elev') + ' demand ' + L.cellText('junctions', 'JA', 'demand') + ' ' + L.notice());
	// the same, into a project WITHOUT the column, text whose cell after Elevation is 0 (a zero Base demand): nothing is read as a Follow DEM cell and dropped
	build();
	const gk = L.headings('junctions').map((h) => h.key);
	L.selectCell('junctions', 'JA', 'id');
	(L.pasteAt('junctions', gk.map((k) => (k === 'elev' ? '81' : k === 'demand' ? '0' : L.cellText('junctions', 'JA', k))).join('\t') + '\tnotes'));
	report(L.cellText('junctions', 'JA', 'elev') === '81' && L.cellText('junctions', 'JA', 'demand') === '0' && L.cellText('junctions', 'JA', 'demandPattern') === '', 'into a project without the column, a sheet one column wider with Demand 0 lands by position, Demand kept', L.notice());
	// two columns short: by position, as before
	const narrow2 = L.tableOrder('junctions').slice(0, 2).map((eid) => same2.text.split('\n')[0].split('\t').slice(0, -2).join('\t').replace(/^[^\t]*/, eid)).join('\n');
	L.selectCell('junctions', 'JA', 'id');
	(L.pasteAt('junctions', narrow2));
	report(L.notice().indexOf('Pasted cells') === 0, 'a paste two columns short is read by position (no insertion)', L.notice());
}

console.log('\n--- 14. a pasted demand pattern this project lacks is counted among the cells not changed, never dropped silently ---');
{
	L.reset();
	L.addNode('junction', 10, 10, 'JA');
	L.getDoc().patterns = [{ id: '1', multipliers: [1, 1] }];
	const keys = L.headings('junctions').map((h) => h.key);
	const line = (id, pat) => keys.map((k) => (k === 'id' ? id : k === 'axis1' ? '50' : k === 'axis2' ? '60' : k === 'active' ? '1' : k === 'demandPattern' ? pat : '')).join('\t');
	L.pasteAppend('junctions', line('NP', '3') + '\n' + line('NQ', '1'));
	const rep = L.notice();
	report(!!L.nodeById('NP') && !!L.nodeById('NQ'), 'both rows are added');
	report(L.cellText('junctions', 'NQ', 'demandPattern') === '1' && L.cellText('junctions', 'NP', 'demandPattern') === '', 'the known pattern lands, the unknown one is not written');
	report(/Cells not changed \(\d+\)/.test(rep) && !/Cells not changed \(0\)/.test(rep), 'the report counts the refused pattern cell', rep);
	const lonely = L.getDoc().nodes.length;
	L.selectCell('junctions', 'NP', 'demandPattern');
	L.pasteAt('junctions', '3');
	report(/Cells not changed \(1\)/.test(L.notice()) && L.getDoc().nodes.length === lonely, 'the same refusal on an ordinary paste is counted too', L.notice());
}

console.log('\n--- 15. Copy with column headings maps by heading; a refused pattern is no edit; one report names the refused IDs ---');
{
	L.reset();
	L.addNode('junction', 10, 10, 'JA');
	L.setCell('junctions', 'JA', 'elev', '40'); L.setCell('junctions', 'JA', 'demand', '2');
	L.getDoc().patterns = [{ id: '1', multipliers: [1, 1] }];
	const hs = L.headings('junctions'), keys = hs.map((h) => h.key);
	// a heading line from a table with an extra column ("Nonesuch") and the columns in another order: by heading, the extra column dropped
	const order = ['id', 'axis1', 'axis2', 'demand', 'elev'];
	const heads = order.map((k) => hs.find((h) => h.key === k).h).concat(['Nonesuch']).join('\t');
	const rowOf = (id, vals) => order.map((k) => (k === 'id' ? id : vals[k])).concat(['zzz']).join('\t');
	L.pasteAppend('junctions', heads + '\n' + rowOf('H1', { axis1: '5', axis2: '6', demand: '9', elev: '77' }) + '\n' + rowOf('H2', { axis1: '7', axis2: '8', demand: '4', elev: '66' }));
	report(!!L.nodeById('H1') && L.cellText('junctions', 'H1', 'elev') === '77' && L.cellText('junctions', 'H1', 'demand') === '9' && L.cellText('junctions', 'H2', 'elev') === '66' && L.cellText('junctions', 'H2', 'demand') === '4',
		'a heading line maps the columns by name, in any order, and drops one this table lacks', L.notice());
	// no heading line, no keys: by position, as before Follow DEM existed
	L.pasteAppend('junctions', 'P1\t1\t2\t\t\t1\t55');
	report(L.cellText('junctions', 'P1', 'elev') === '55', 'text with neither keys nor headings pastes by position');
	// a typed cell that refuses a pattern: no undo step, no change
	const d0 = L.undoDepth();
	const r = L.commitCell('junctions', 'JA', 'demandPattern', '9');
	report(r === false && L.undoDepth() === d0 && L.cellText('junctions', 'JA', 'demandPattern') === '', 'a typed pattern the project lacks writes nothing and takes no undo step', 'depth ' + d0 + ' -> ' + L.undoDepth());
	const r2 = L.commitCell('junctions', 'JA', 'demandPattern', '1');
	report(r2 === true && L.cellText('junctions', 'JA', 'demandPattern') === '1' && L.undoDepth() === d0 + 1, 'a typed pattern the project has is written, one undo step');
	// a paste of several refused patterns: ONE report, naming each ID once
	const line = (id, pat) => keys.map((k) => (k === 'id' ? id : k === 'axis1' ? '50' : k === 'axis2' ? '60' : k === 'active' ? '1' : k === 'demandPattern' ? pat : '')).join('\t');
	L.pasteAppend('junctions', line('Q1', '7') + '\n' + line('Q2', '7') + '\n' + line('Q3', '8') + '\n' + line('Q4', '1'));
	report(/Pasted rows \(4\)/.test(L.notice()) && /Patterns not in this project: 7, 8\./.test(L.notice()) && /Cells not changed \(3\)/.test(L.notice()), 'one report names the refused IDs once and counts the cells', L.notice());
}

console.log('\n--- 16. headings with another unit are taken as typed and said; dropped columns are counted; Ctrl+Enter and Paste properties refuse an unknown pattern ---');
{
	L.reset();
	L.addNode('junction', 10, 10, 'JA');
	const hs = L.headings('junctions');
	const hOf = (k) => hs.find((h) => h.key === k).h;
	const bareH = (k) => hOf(k).replace(/\s*\([^()]*\)\s*$/, '');
	// "Elevation (zz)": the unit is not this project's; the name is. Exact heading for ID and demand; an extra unknown column is dropped.
	const heads = [hOf('id'), hOf('axis1'), hOf('axis2'), bareH('elev') + ' (zz)', 'Nonesuch'].join('\t');
	L.pasteAppend('junctions', heads + '\nU1\t5\t6\t321\tx\nU2\t7\t8\t322\ty');
	const n = L.notice();
	report(L.cellText('junctions', 'U1', 'elev') === '321', 'a heading of another unit still maps by name, the number as typed', n);
	report(/Headings with different units: .*\(zz\)\. The numbers were taken as typed/.test(n), 'and the report says which headings carried another unit', n);
	report(/Cells not changed \(2\)/.test(n), 'the dropped column\'s cells (2 rows) are counted among the cells not changed', n);
	// a blank trailing heading (an empty spreadsheet column) is no lost data: nothing is counted for it
	L.pasteAppend('junctions', [hOf('id'), hOf('axis1'), hOf('axis2'), hOf('elev'), ''].join('\t') + '\nU4\t5\t6\t8\t');
	report(L.cellText('junctions', 'U4', 'elev') === '8' && !/Cells not changed/.test(L.notice()), 'a blank trailing heading column is not counted as cells not changed', L.notice());
	// an exact heading text is preferred over a bare-name match (no note when the unit matches)
	L.pasteAppend('junctions', [hOf('id'), hOf('axis1'), hOf('axis2'), hOf('elev')].join('\t') + '\nU3\t5\t6\t9');
	report(L.cellText('junctions', 'U3', 'elev') === '9' && !/other units/.test(L.notice()), 'a heading with this table\'s own unit gives no unit note', L.notice());

	// Ctrl+Enter: a pending pattern the project lacks fills nothing, takes no undo step, and says which
	L.reset();
	L.addNode('junction', 10, 10, 'JA'); L.addNode('junction', 20, 10, 'JB');
	L.getDoc().patterns = [{ id: '1', multipliers: [1, 1] }];
	const keysJ = L.headings('junctions').map((h) => h.key), ip = keysJ.indexOf('demandPattern');
	const d0 = L.undoDepth();
	const fi = L.fakeInput('junctions', 'JA', 'demandPattern', '9');
	L.ctrlEnter('junctions', 0, 1, ip, ip, 0, ip, fi);
	report(L.undoDepth() === d0 && /Patterns not in this project: 9\./.test(L.notice()), 'Ctrl+Enter with a pattern the project lacks: no undo step, the notice names it', 'depth ' + d0 + '->' + L.undoDepth() + ' ' + L.notice());

	// Paste properties: a pattern the target project lacks is counted and said, not "Values changed: 0" alone
	L.reset();
	L.addNode('junction', 10, 10, 'SA'); L.addNode('junction', 20, 10, 'SB');
	L.getDoc().patterns = [{ id: '1', multipliers: [1, 1] }];
	L.setCell('junctions', 'SA', 'demandPattern', '1');
	L.copyProps('node', 'SA');
	L.getDoc().patterns = [];
	L.pasteProps([{ kind: 'node', id: 'SB' }]);
	report(/Not pasted: 1 \(the pattern is not in this project\)\./.test(L.notice()), 'Paste properties says a pattern was not pasted because the project lacks it', L.notice());
	report(L.cellText('junctions', 'SB', 'demandPattern') === '', '...and wrote none');
}

console.log('\n--- 17. the multi-element box refuses a pattern the project lacks: no undo step, one notice ---');
{
	L.reset();
	L.addNode('junction', 10, 10, 'MA'); L.addNode('junction', 20, 10, 'MB');
	L.getDoc().patterns = [{ id: '1', multipliers: [1, 1] }];
	const d0 = L.undoDepth();
	const r = L.multiProbe('junctions', 'demandPattern', '99');
	report(r === true, 'the Properties box on two junctions has a Demand pattern row');
	report(L.undoDepth() === d0 && L.cellText('junctions', 'MA', 'demandPattern') === '' && /Patterns not in this project: 99\./.test(L.notice()), 'an unknown pattern writes nothing, takes no undo step, and the notice names it', 'depth ' + d0 + '->' + L.undoDepth() + ' ' + L.notice());
	L.multiProbe('junctions', 'demandPattern', '1');
	report(L.undoDepth() === d0 + 1 && L.cellText('junctions', 'MA', 'demandPattern') === '1' && L.cellText('junctions', 'MB', 'demandPattern') === '1', 'a known pattern is written to both in one undo step', L.notice());
}

console.log('\n--- 18. same-page paste without the private type uses this page\'s last copy; a heading line never falls back to position; a narrow keyed copy tiles as before; fills name refused patterns ---');
{
	// the in-page record: placed (Follow DEM column) copy, pasted with no private type into a grid project, text exactly as copied but for the IDs
	L.reset();
	L.addNode('junction', 10, 10, 'JA'); L.addNode('junction', 20, 10, 'JB');
	L.setCell('junctions', 'JA', 'elev', '123.5'); L.setCell('junctions', 'JA', 'demand', '7.25'); L.setCell('junctions', 'JB', 'elev', '88'); L.setCell('junctions', 'JB', 'demand', '3');
	L.nodeById('JB').demFollow = true;
	const copied = L.setLastCopy('junctions');
	const keysP = L.headings('junctions').map((h) => h.key);
	L.reset();
	L.addNode('junction', 10, 10, 'GA');
	const same = copied.split('\n').map((l) => l.replace(/^[^\t]*/, 'Z' + Math.random().toString(36).slice(2, 5))).join('\n');
	// ids differ, so the record (exact text) does not match: by position, which refuses (a Follow DEM column the grid lacks)
	(L.pasteNoType('junctions', same, true));
	const posRows = L.getDoc().nodes.filter((n) => n.id !== 'GA');
	report(posRows.length === 2 && posRows.every((n) => L.cellText('junctions', n.id, 'demand') !== '7.25' && L.cellText('junctions', n.id, 'demand') !== '3'), 'a paste that is not exactly the last copy (IDs changed) has no map: by position, so Base demand does not reach the Demand column', L.notice());
	// exactly the last copy, into a project where those IDs are free: the map applies. (Rows keep their IDs: JA and JB are free after the reset.)
	L.pasteNoType('junctions', copied, true);
	const got = ['JA', 'JB'].map((id) => L.nodeById(id) && (L.cellText('junctions', id, 'elev') + '/' + L.cellText('junctions', id, 'demand')));
	report(got.join('|') === '123.5/7.25|88/3', 'exactly the last copy pasted with no private type (Ctrl+Shift+V, menu Paste) lands by column in the same page', got.join('|') + ' ' + L.notice());

	// a heading line whose data row is another width: mapped per row as far as it goes, never dropped to position, the units note only for a mapping
	L.reset();
	L.addNode('junction', 10, 10, 'HA');
	const hs = L.headings('junctions'), hOf = (k) => hs.find((h) => h.key === k).h, bareH = (k) => hOf(k).replace(/\s*\([^()]*\)\s*$/, '');
	const hl = [hOf('id'), hOf('axis1'), hOf('axis2'), bareH('elev') + ' (zz)', hOf('demand')].join('\t');
	L.pasteAppend('junctions', hl + '\nR1\t1\t2\t50\t4\nR2\t3\t4\t60');
	report(!!L.nodeById('R1') && !!L.nodeById('R2') && L.cellText('junctions', 'R1', 'elev') === '50' && L.cellText('junctions', 'R1', 'demand') === '4' && L.cellText('junctions', 'R2', 'elev') === '60', 'a heading line with a short data row maps each row by its headings as far as it goes', L.notice());
	report(/Headings with different units: .*\(zz\)/.test(L.notice()), '...and the units note belongs to that mapping', L.notice());

	// a narrow copy at the ID column tiles across a wider selection as it does by position (master): keyed and unkeyed give the same document
	function tileRun(keyed) {
		L.reset();
		L.addNode('junction', 10, 10, 'TA'); L.addNode('junction', 20, 10, 'TB'); L.addNode('junction', 30, 10, 'TC');
		const ks = L.headings('junctions').map((h) => h.key), ne = ks.indexOf('elev');
		const text = 'TA\t1\t2\t\t\t1\t55\nTB\t3\t4\t\t\t1\t66\nTC\t5\t6\t\t\t1\t77';   // id..elev: the first 7 columns, in order
		const meta = JSON.stringify({ keys: ks.slice(0, 7), group: 'node', type: 'junction' });
		L.spec('junctions').sel = { aId: 'TA', aKey: 'id', fId: 'TC', fKey: ks[ne + 3] };   // rows TA..TC, columns id..demandPattern
		L.pasteClip('junctions', text, keyed ? meta : '');
		return { doc: JSON.stringify(L.getDoc().nodes.map((n) => [n.id, n.x, n.y, n.elev, n.demand, n.demands && n.demands.map((d) => d.pattern)])), notice: L.notice() };
	}
	const tk = tileRun(true), tu = tileRun(false), widthSaid = 'Columns in this paste (7) were read as the first columns of this table: ' + L.headings('junctions').slice(0, 7).map((h) => h.h).join(', ') + '.';
	report(tk.doc === tu.doc && /"TC",[^\]]*,77/.test(tk.doc), 'a keyed copy that is the table\'s first columns tiles across a wider selection exactly as by position', tk.doc.slice(0, 200));
	report(tu.notice.indexOf(widthSaid) > 0 && tk.notice.indexOf(widthSaid) < 0 && tu.notice.split(' Patterns not')[0].split(' Not pasted')[0].replace(' ' + widthSaid, '') === tk.notice.split(' Patterns not')[0],
		'...the same counts, but by position it also says which columns the cells were read as (a keyed copy lands by column and says nothing)', tu.notice);
	report(/Patterns not in this project: 1, 3, 5\./.test(tk.notice) && tu.notice.indexOf(say('lpn_paste_skip_pattern', { n: 3 })) > 0 && !/Patterns not in this project/.test(tu.notice),
		'...keyed, the refused patterns are named; by position at another width, only counted (they may be numbers from the next column)', tk.notice + ' | ' + tu.notice);

	// Ctrl+D (fill down) names a pattern the project lacks
	L.reset();
	L.addNode('junction', 10, 10, 'FA'); L.addNode('junction', 20, 10, 'FB');
	L.getDoc().patterns = [{ id: '1', multipliers: [1, 1] }];
	L.setCell('junctions', 'FA', 'demandPattern', '1');
	L.getDoc().patterns = [];
	L.spec('junctions').sel = { aId: 'FA', aKey: 'demandPattern', fId: 'FB', fKey: 'demandPattern' };
	L.fillDown('junctions');
	report(/Patterns not in this project: 1\./.test(L.notice()) && L.cellText('junctions', 'FB', 'demandPattern') === '', 'fill down names the pattern the project lacks, in its one notice', L.notice());
}

console.log('\n--- 19. a paste by position of another width is pasted, then warned about (never asked first); equal width, one column and a paste inside the table are not warned about; one undo step ---');
{
	L.reset();
	L.addNode('junction', 10, 10, 'WA'); L.addNode('junction', 20, 10, 'WB');
	const ks = L.headings('junctions').map((h) => h.key), n = ks.length;
	const row = (id, k) => Array.from({ length: k }, (_, i) => (i === 0 ? id : i === 1 ? '5' : i === 2 ? '6' : '')).join('\t');
	const warnOf = (p, m) => say('lpn_pane_paste_width_differs', { n: p, m: m }) + ' ' + say('lpn_pane_paste_check_undo') + ' ' + say('lpn_pane_paste_by_column_tip');
	const noteOf = (p, table) => say('lpn_pane_paste_width_first', { cols: L.headings(table || 'junctions').slice(0, p).map((h) => h.h).join(', ') }).split('{n}').join(String(p));
	const noDialog = () => !byId.lpn_dialog || byId.lpn_dialog.style.display === 'none' || !dlgText();
	// wider by one: pasted at once, then warned about with both counts, after the report's counts; one undo takes it all back
	let d0 = L.undoDepth();
	let r = L.pasteAppend('junctions', row('X1', n + 1) + '\n' + row('X1b', n + 1));
	report(r && !r.asked && noDialog() && !!L.nodeById('X1') && !!L.nodeById('X1b'), 'whole rows one column wider are pasted, nothing asked first', JSON.stringify(r));
	report(r && r.widthDiffers && L.notice().indexOf(warnOf(n + 1, n)) > 0 && L.notice().indexOf('Pasted rows (2)') === 0,
		'...and the report, after its counts, says the two widths and the way back', L.notice());
	report(L.undoDepth() === d0 + 1, '...in one undo step', d0 + ' -> ' + L.undoDepth());
	L.undo();
	report(!L.nodeById('X1') && !L.nodeById('X1b') && nodes().length === 2, 'one undo removes the whole paste', String(nodes().length));
	report(L.notice() === '', '...and takes the paste\'s report down with it', L.notice());
	// narrower whole rows: pasted, warned
	d0 = L.undoDepth();
	r = L.pasteAppend('junctions', row('X2', n - 1));
	report(r && !r.asked && noDialog() && !!L.nodeById('X2') && L.notice().indexOf(noteOf(n - 1)) > 0 && !r.widthDiffers && L.undoDepth() === d0 + 1, 'rows one column narrower from the first column: pasted, and said which columns they were read as, one undo step', L.notice());
	// a short paste (ID, X, Y): pasted; its width differs too, and that is said
	r = L.pasteAppend('junctions', 'X4\t1\t2\nX5\t3\t4');
	report(r && !r.asked && !!L.nodeById('X4') && !!L.nodeById('X5') && L.notice().indexOf(noteOf(3)) > 0 && L.notice().indexOf(say('lpn_pane_paste_check_undo')) < 0, 'ID, X and Y rows: pasted, and said as information (read as ID, X, Y), no warning', L.notice());
	// a Shapes sheet less Active: pasted by position, each cell in its column, and warned about like any other (no exception)
	{
		const sk = L.headings('shapes').map((h) => h.key), sRow = (id, k) => sk.slice(0, k).map((key) => (key === 'id' ? id : key === 'desc' ? 'Pond' : key === 'closed' ? '0' : key === 'verts' ? '1/2|3/4' : '')).join('\t');
		r = L.pasteAppend('shapes', sRow('SN1', sk.length - 1));
		report(r && !r.asked && L.tableOrder('shapes').indexOf('SN1') >= 0 && L.cellText('shapes', 'SN1', 'desc') === 'Pond' && L.cellText('shapes', 'SN1', 'verts') === '1/2|3/4' && r.widthNoted && !r.widthDiffers && L.notice().indexOf(noteOf(sk.length - 1, 'shapes')) > 0,
			'a Shapes sheet without Active lands by position, said as information like any narrower sheet', L.notice());
	}
	// equal width: not warned
	r = L.pasteAppend('junctions', row('X3', n));
	report(r && !r.asked && !!L.nodeById('X3') && !r.widthDiffers && L.notice().indexOf(say('lpn_pane_paste_check_undo')) < 0, 'equal width: pasted, no warning', L.notice());
	// one column: not warned
	L.selectCell('junctions', 'WA', 'desc');
	r = L.pasteAt('junctions', 'hello');
	report(r && !r.asked && !r.widthDiffers, 'a one-column paste: no warning', L.notice());
	// two cells inside the table (from a Demand cell, not past the last column): not warned
	L.selectCell('junctions', 'WA', 'demand');
	r = L.pasteAt('junctions', '1\t2');
	report(r && !r.asked && !r.widthDiffers, 'a two-cell paste inside the table: no warning', L.notice());
	// running past the last column from inside the table: warned, with the columns left from where it starts
	const iDem = ks.indexOf('demand');
	L.selectCell('junctions', 'WA', 'demand');
	r = L.pasteAt('junctions', Array.from({ length: n - iDem + 2 }, () => '').join('\t'));
	report(r && r.widthDiffers && L.notice().indexOf(say('lpn_pane_paste_width_differs', { n: n - iDem + 2, m: n - iDem })) > 0, 'a paste that runs past the last column is warned about, counting the columns from where it starts', L.notice());
	// a refused paste by position says the widths too, after the reasons, without the Ctrl+Z advice (nothing was written)
	r = L.pasteAppend('junctions', row('WA', n + 1));
	report(r && r.refused && L.notice().indexOf(say('lpn_pane_paste_width_differs', { n: n + 1, m: n }) + ' ' + say('lpn_pane_paste_by_column_tip') + ' ' + REFUSED) === 0 && L.notice().indexOf(say('lpn_pane_paste_check_undo')) < 0,
		'a refused paste of another width leads with the widths and the suggestion, then its reasons; no Ctrl+Z advice', L.notice());

	// an all-refused paste: no Undo step left behind
	L.reset();
	L.addNode('junction', 10, 10, 'PA');
	L.getDoc().patterns = [];
	const d1 = L.undoDepth();
	L.selectCell('junctions', 'PA', 'demandPattern');
	L.pasteAt('junctions', '7');
	report(/Patterns not in this project: 7/.test(L.notice()) && L.undoDepth() === d1, 'a paste in which every cell was refused takes no Undo step', 'depth ' + d1 + '->' + L.undoDepth() + ' ' + L.notice());
	L.selectCell('junctions', 'PA', 'elev');
	L.pasteAt('junctions', '31');
	report(L.undoDepth() === d1 + 1, '...and one that writes still takes exactly one');
}

console.log('\n--- 20. a paste over existing rows keeps a renamed row where it was, and leaves the rows it wrote selected ---');
{
	L.reset();
	['RA', 'RB', 'RC', 'RD'].forEach((id, i) => L.addNode('junction', 10 * (i + 1), 10, id));
	L.openPane('junctions'); L.renderTable('junctions');
	const before = L.tableOrder('junctions');
	L.selectCell('junctions', 'RB', 'id');
	const r = L.pasteAt('junctions', 'RB2\nRC2');
	if (r && r.asked && r.idChanges) { fire(dlgButton(PC.points_data_paste), 'click'); }
	const after = L.tableOrder('junctions');
	report(JSON.stringify(after) === JSON.stringify(before.map((id) => (id === 'RB' ? 'RB2' : id === 'RC' ? 'RC2' : id))), 'renamed rows keep their places in the table', before.join() + ' -> ' + after.join());
	const sel = L.spec('junctions').sel || {};
	report(sel.aId === 'RB2' && sel.fId === 'RC2' && sel.aKey === 'id', 'the rows the paste wrote stay selected', JSON.stringify(sel));
}


console.log('\n--- 21. Show scenarios: a rename keeps every scenario row of the element in place and Undo/Redo put it back; a paste there selects the rows it wrote and steps over the Scenario column; an unrecognised heading line is still said ---');
{
	L.reset();
	['SA', 'SB', 'SC'].forEach((id, i) => L.addNode('junction', 10 * (i + 1), 10, id));
	L.createScenario('Growth');
	L.openPane('junctions'); L.renderTable('junctions');
	L.scnToggle('junctions'); L.renderTable('junctions');
	const elOf = (k) => String(k).split(String.fromCharCode(1))[0];
	const before = L.tableOrder('junctions');
	report(before.length === 6 && before.every((k) => k.indexOf(String.fromCharCode(1)) > 0), 'Show scenarios is on: two rows per junction, keyed element + scenario', before.map(elOf).join());
	L.rename('SA', 'SA2');
	const after = L.tableOrder('junctions');
	report(JSON.stringify(after.map(elOf)) === JSON.stringify(before.map(elOf).map((e) => (e === 'SA' ? 'SA2' : e))), 'a rename keeps the element\'s scenario rows where they were', after.map(elOf).join());
	L.undo();
	report(JSON.stringify(L.tableOrder('junctions')) === JSON.stringify(before), 'Undo puts them back, in place', L.tableOrder('junctions').map(elOf).join());
	L.redo();
	report(JSON.stringify(L.tableOrder('junctions')) === JSON.stringify(after), 'Redo renames them again, in place', L.tableOrder('junctions').map(elOf).join());
	// A paste by position on the first Base row's ID: ID, X, Y step over the Scenario column (nothing to paste into there).
	const hs = L.headings('junctions'), keys = hs.map((h) => h.key);
	report(keys[1] === 'scn_name', 'the Scenario column sits after ID', keys.slice(0, 3).join());
	const first = L.tableOrder('junctions')[0];
	L.spec('junctions').sel = { aId: first, aKey: 'id', fId: first, fKey: 'id' };
	const r = L.pasteAt('junctions', elOf(first) + '\t77\t88');
	const el = L.nodeById(elOf(first));
	report(r && L.cellText('junctions', first, 'axis1') === '77' && L.cellText('junctions', first, 'axis2') === '88', 'X and Y land in X and Y, past the Scenario column', L.notice());
	const noteHs = hs.filter((h) => h.key !== 'scn_name').slice(0, 3).map((h) => h.h).join(', ');
	report(L.notice().indexOf('Columns in this paste (3) were read as the first columns of this table: ' + noteHs + '.') > 0, '...and the note names the columns read, the Scenario column left out', L.notice());
	const sel = L.spec('junctions').sel || {};
	report(L.tableOrder('junctions').indexOf(sel.aId) >= 0 && L.tableOrder('junctions').indexOf(sel.fId) >= 0, 'the selection after the paste uses the rows\' keys as they are now', JSON.stringify(sel));
	L.scnToggle('junctions');

	// A heading line read by position (it is this table's headings in place, but not a map): the width is still said.
	L.reset();
	L.addNode('junction', 10, 10, 'HA');
	L.openPane('junctions'); L.renderTable('junctions');
	const hk = L.headings('junctions'), iDem = hk.findIndex((h) => h.key === 'demand'), room = hk.length - iDem;
	L.selectCell('junctions', 'HA', 'demand');
	const head = hk.slice(iDem).map((h) => h.h).join('\t'), data = Array.from({ length: room + 1 }, () => '').join('\t');
	const rh = L.pasteAt('junctions', head + '\n' + data);
	report(rh && rh.widthDiffers && L.notice().indexOf(say('lpn_pane_paste_width_differs', { n: room + 1, m: room })) > 0, 'a heading line read by position, rows wider than the table: warned', L.notice());
}

console.log(`\n${failures ? 'FAILURES' : 'all pass'}: ${checks - failures}/${checks}`);
process.exit(failures ? 1 : 0);
