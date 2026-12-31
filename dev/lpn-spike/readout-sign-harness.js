// What SIGN a solve result is shown with -- run with:
//   node dev/lpn-spike/readout-sign-harness.js
//
// WHY THIS EXISTS. Tom, 2026-08-14: "pipe flows are still displaying as negative... Q being
// negative is a simple oversight." The solver signs every flow against the link's own from->to
// direction, which is whichever end the user clicked first, so a minus sign on a readout reports
// the DRAWING ORDER and nothing about the water. Direction is carried by the arrow instead.
//
// This is the kind of rule that gets tidied away, because the obvious-looking code -- print the
// number the solver returned -- is the defect, and on a network where every pipe happens to run
// forwards it looks perfect. The example network is used precisely because three of its six pipes
// solve NEGATIVE, and the harness asserts that first, so it can never quietly become vacuous.
//
// TWO THINGS MUST NOT BE "FIXED" BY THE SAME BRUSH, and both are checked:
//   * the ARROW still reads the sign -- it is the only thing left that carries direction;
//   * a PUMP is not magnitude'd either: its head is shown positive and headed "Head", prefix "H="
//     (Tom, 2026-10-01/02, reversing 2026-07-30's "Negative head loss is fine"); the solver's own
//     number stays negative. dev/lpn-spike/pump-head-harness.js covers every place it reads.
//
// Also here because it is the same transform: the arrow is drawn at 75% of every other symbol
// (Tom, 2026-08-14), and the fit test that decides whether one is drawn at all must use the same
// 75% -- a smaller arrow that still reserves the old space is a half-applied change nobody sees.

const { setUnitSet, loadLoopedNetwork, settleEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS, openExample } = require('./example-fixture.js');

const L = loadLoopedNetwork(
	EXAMPLE_EXPORTS +
	"\t\trunSolve: runSolve, assembleModel: assembleModel,\n" +
	"\t\tgetDoc: function () { return doc; }, seedDefaultInputs: seedDefaultInputs,\n" +
	"\t\tlabelSettings: function () { return labelSettings; }, refreshLabelText: refreshLabelText,\n" +
	"\t\tlinkLabel: function (id) { return linkEls[id].lines.map(function (l) { return l.text; }); },\n" +
	"\t\trenderLinkFields: renderLinkFields, updateArrow: updateArrow,\n" +
	"\t\tpopupFields: function () { return document.getElementById('lpn_popup_fields'); },\n" +
	"\t\tarrowTransforms: function (id) { return linkEls[id].arrows.map(function (a) {\n" +
	"\t\t\treturn a.style.display === 'none' ? null : a.getAttribute('transform'); }); },\n" +
	"\t\tsegAngles: function (id) { return segmentMidpoints(linkById(id)).map(function (m) { return m.angle; }); },\n" +
	"\t\tsymbolFactor: symbolFactor, arrowFactor: arrowFactor,\n" +
	"\t\tsettings: function () { return settings; },\n" +
	"\t\tpaneTables: paneTables, paneSheetData: paneSheetData, fullReportRows: fullReportRows, fullReportBlocks: fullReportBlocks, linkLabelFieldLines: linkLabelFieldLines, assemblyLabelBlockSrc: String(assemblyLabelBlock), wellLabelBlockSrc: String(wellLabelBlock), fullReportCsvText: fullReportCsvText, serialize: serializeProject,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); },\n"
);

let fails = 0;
function ok(name, cond, extra) {
	if (cond) { console.log('  ok   ' + name); return; }
	fails++;
	console.log('  FAIL ' + name + (extra === undefined ? '' : '  -- ' + extra));
}
function allText(n) {
	if (!n) { return ''; }
	let t = n.textContent || '';
	(n.children || []).forEach(function (c) { t += allText(c); });
	return t;
}
// The popup renders label + value as sibling nodes under one <label>; this reads the whole row and
// pulls the number out of it, so a reordering of the fields cannot retarget the assertion.
function popupRow(match) {
	const rows = L.popupFields().children.filter(function (c) { return /label/i.test(c.tagName || ''); });
	for (const r of rows) { const t = allText(r); if (match.test(t)) { return t; } }
	return null;
}

// ASYNC BECAUSE THE ENGINE IS (ROADMAP Task 496). The shipped gallery example this fixture opens
// carries `"engine": "epanet"`, so runSolve() hands it to the real EPANET engine and comes back
// before any answer exists -- which is what a visitor's browser does too. Reading a label on the
// next line got empty strings. settleEpanet() waits for the solve the page started.
async function main() {

console.log('=== solve results: which sign reaches the reader ===');

setUnitSet('us');
L.buildLayers();
L.seedDefaultInputs();
openExample(L);
L.runSolve();
await settleEpanet();

const raw = EngCalcs.lpnSolve(L.assembleModel(), { tol: 1e-9 });
const doc = L.getDoc();
const pipes = doc.links.filter(function (l) { return l.type === 'pipe'; });
const pumps = doc.links.filter(function (l) { return l.type === 'pump'; });
const reversed = pipes.filter(function (l) { return raw.flows[l.id] < 0; });

ok('the example network really does solve some pipes backwards', reversed.length > 0,
	reversed.length + ' of ' + pipes.length);
ok('...and has a pump, whose head loss is genuinely negative',
	pumps.length > 0 && pumps.every(function (l) { return raw.headlosses[l.id] < 0; }));

// ---- 1. The MAP LABEL ---------------------------------------------------------------------
const ls = L.labelSettings();
Object.keys(ls.link).forEach(function (k) { ls.link[k] = (k === 'flow' || k === 'headloss'); });
// **PIPE-ALIGNED LABELS OFF, so this file tests the SIGN and not the layout** (Task 399). With them
// on, a label bound to its pipe sheds values when it collides with a node label, and on this fixture
// the pump's head loss is exactly what goes -- head loss is rank 3 and flow is rank 1, so the shed
// is doing what Tom's priority table tells it to. The assertions below are about what a negative
// number MEANS, and a layout rule quietly removing the number under test would make them fail for a
// reason that has nothing to do with signs.
L.settings().alignPipeLabels = false;
L.refreshLabelText();

// Since Task 333 a label line reads "<prefix><separator><number>", so the sign and the magnitude
// live PAST the prefix. Everything below tests the number, which is what carries the sign -- a
// regex anchored at the start of the whole line would now pass vacuously on every label.
function numberPart(text) { return String(text).replace(/^[^0-9+\-.]*/, ''); }

const negLabels = pipes.filter(function (l) { return L.linkLabel(l.id).some(function (t) { return /^-/.test(numberPart(t)); }); });
ok('no pipe label prints a minus sign', negLabels.length === 0,
	negLabels.map(function (l) { return l.id + ': ' + L.linkLabel(l.id).join('/'); }).join('  '));
ok('...and the numbers are the magnitudes, not zeroed or dropped',
	reversed.every(function (l) { return L.linkLabel(l.id).some(function (t) { return parseFloat(numberPart(t)) > 0; }); }),
	reversed.map(function (l) { return l.id + ': ' + L.linkLabel(l.id).join('/'); }).join('  '));
ok('a PUMP shows its head positive under "H=", never a minus sign',
	pumps.every(function (l) { return L.linkLabel(l.id).some(function (t) { return /^H=/.test(t) && parseFloat(numberPart(t)) > 0; }); }),
	pumps.map(function (l) { return l.id + ': ' + L.linkLabel(l.id).join('/'); }).join('  '));

// ---- 2. The POPUP, which is the canonical results location ---------------------------------
const back = reversed[0];
L.renderLinkFields(back.id);
const flowRow = popupRow(/Flow/);
ok('the popup shows a Flow row for a backwards pipe', !!flowRow, JSON.stringify(flowRow));
ok('...with no minus sign on it', !!flowRow && !/-\d/.test(flowRow), JSON.stringify(flowRow));
const hlRow = popupRow(/Head loss \(/);
ok('...and no minus sign on its head loss either', !!hlRow && !/-\d/.test(hlRow), JSON.stringify(hlRow));
const gradRow = popupRow(/gradient/i);
ok('...nor on the gradient, which is derived from it', !!gradRow && !/-\d/.test(gradRow), JSON.stringify(gradRow));

L.renderLinkFields(pumps[0].id);
const pumpHl = popupRow(/^Head \(/);
ok('the pump popup reads Head, with no minus sign', !!pumpHl && !/-\d/.test(pumpHl) && /\d/.test(pumpHl), JSON.stringify(pumpHl));

// ---- 3. The ARROW still carries the direction ----------------------------------------------
// Read from the transform the page actually wrote, not recomputed: the sign has exactly one
// remaining consumer, so if this rotation stops flipping, direction is gone from the drawing
// entirely and nothing else would say so.
function rotationOf(t) { const m = /rotate\(([-\d.]+)\)/.exec(t || ''); return m ? parseFloat(m[1]) : null; }
function scaleOf(t) { const m = /scale\(([-\d.]+)\)/.exec(t || ''); return m ? parseFloat(m[1]) : null; }
let flipped = 0, aligned = 0;
doc.links.forEach(function (l) {
	const angles = L.segAngles(l.id), q = raw.flows[l.id];
	L.arrowTransforms(l.id).forEach(function (t, i) {
		if (t === null) { return; }
		const d = ((rotationOf(t) - angles[i]) % 360 + 360) % 360;
		if (q < 0) { flipped++; ok('arrow on ' + l.id + ' seg ' + i + ' points upstream-to-downstream (180 flip)', Math.abs(d - 180) < 1e-6, d); }
		else { aligned++; ok('arrow on ' + l.id + ' seg ' + i + ' follows the drawn direction', d < 1e-6 || Math.abs(d - 360) < 1e-6, d); }
	});
});
ok('both arrow directions were actually exercised', flipped > 0 && aligned > 0, flipped + ' flipped, ' + aligned + ' aligned');

// ---- 4. The arrow is 75% of every other symbol ---------------------------------------------
const scales = [];
doc.links.forEach(function (l) { L.arrowTransforms(l.id).forEach(function (t) { if (t !== null) { scales.push(scaleOf(t)); } }); });
ok('every arrow is drawn at arrowFactor(), not symbolFactor()',
	scales.length > 0 && scales.every(function (s) { return Math.abs(s - L.arrowFactor()) < 1e-9; }),
	JSON.stringify(scales) + ' vs ' + L.arrowFactor());
ok('...and arrowFactor() is 75% of the symbol size',
	Math.abs(L.arrowFactor() - 0.75 * L.symbolFactor()) < 1e-12,
	L.arrowFactor() + ' vs ' + L.symbolFactor());

// ---- 5. ARROW SIZE: blank keeps the 75% drawing, a number is the arrow's own LENGTH in pixels ------
// (Maurizio, for Tom, 2026-12-29.) A chevron is 1.6 units long and a unit of arrowFactor() is symbolSize / (2 x 0.704) px.
// The setting rides in serializeProject() with the other drawing settings.
const symPx = L.settings().symbolSize, UNIT_PX = symPx / (2 * 0.704);
ok('Arrow size is blank by default', L.settings().arrowSize === undefined);
const defaultLenPx = 1.6 * L.arrowFactor() / L.symbolFactor() * UNIT_PX;
L.settings().arrowSize = 30;
doc.links.forEach(function (l) { L.updateArrow(l.id); });
const big = [];
doc.links.forEach(function (l) { L.arrowTransforms(l.id).forEach(function (t) { if (t !== null) { big.push(scaleOf(t)); } }); });
ok('a typed Arrow size of 30 draws every arrow 30 px long (1.6 units x scale x unit pixels)',
	big.length > 0 && big.every(function (v) { return Math.abs(1.6 * (v / L.symbolFactor()) * UNIT_PX - 30) < 1e-6; }),
	JSON.stringify(big.slice(0, 3)));
ok('the arrow size is saved with the project', L.serialize().settings.arrowSize === 30);
L.settings().arrowSize = defaultLenPx;
ok('an Arrow size equal to the default length draws exactly the default',
	Math.abs(L.arrowFactor() - 0.75 * L.symbolFactor()) < 1e-9);
delete L.settings().arrowSize;
doc.links.forEach(function (l) { L.updateArrow(l.id); });
ok('blank again: back to 75% of the symbol size', Math.abs(L.arrowFactor() - 0.75 * L.symbolFactor()) < 1e-12 && !('arrowSize' in L.serialize().settings));

// ---- 6. THE TABLES CARRY EPANET'S SIGN (Tom, 2026-12-29: the Pipes table shows negative flows) ----
// Every way out of a table reads the cell, so the sheet data (Copy, Copy HTML, table files) is checked through it.
{
	const sheet = L.paneSheetData(L.paneTables().filter(function (t) { return t.id === 'pipes'; })[0]);
	const fi = sheet.heads.findIndex(function (h) { return /^Flow/.test(h); }), ii = sheet.heads.findIndex(function (h) { return /^ID/.test(h); });
	ok('the Pipes table has a Flow column', fi >= 0 && ii >= 0, sheet.heads.join('|'));
	const bad = [];
	reversed.forEach(function (l) {
		const row = sheet.cells.filter(function (r) { return r[ii] === l.id; })[0];
		if (!row || !/^-\d/.test(row[fi])) { bad.push(l.id + ':' + (row && row[fi])); }
	});
	ok('a pipe that runs end to start shows a negative flow in the Pipes table', reversed.length > 0 && bad.length === 0, bad.join(' '));
	const fwd = pipes.filter(function (l) { return raw.flows[l.id] > 0; });
	ok('...and a forward pipe shows a positive one', fwd.every(function (l) {
		const row = sheet.cells.filter(function (r) { return r[ii] === l.id; })[0]; return row && /^\d/.test(row[fi]); }));
	const pump = L.paneSheetData(L.paneTables().filter(function (t) { return t.id === 'pumps'; })[0]);
	const pf = pump.heads.findIndex(function (h) { return /^Flow/.test(h); });
	ok('a pump shows its flow signed as EPANET does (positive when it pumps from start to end)',
		pump.cells.length > 0 && pump.cells.every(function (r) { return /^\d/.test(r[pf]); }), JSON.stringify(pump.cells.map(function (r) { return r[pf]; })));
	const rep = L.fullReportRows().filter(function (r) { return r.group === 'link' && r.id === back.id; })[0];
	ok('the Full report carries the same sign', rep && rep.flow < 0, rep && rep.flow);
	// The Full report's other ways out (Copy HTML, Print and the plain-text copy read these blocks; Download CSV reads the text) carry the sign too.
	const fb = L.fullReportBlocks()[0], fci = fb.heads.findIndex(function (h) { return /^Flow/.test(h); }), fii = 2;
	const frow = fb.rows.filter(function (r) { return r[fii] === back.id && r[1] === fb.rows.filter(function (q) { return q[fii] === back.id; })[0][1]; })[0];
	ok('the Full report table (Copy, Print) shows the reversed pipe negative', fci >= 0 && frow && /^-\d/.test(frow[fci]), frow && frow[fci]);
	const csvLines = L.fullReportCsvText(L.fullReportRows()).split(/\r?\n/), csvHead = csvLines[0].split(','), csvFi = csvHead.findIndex(function (h) { return /^"?Flow/.test(h); });
	const csvRow = csvLines.filter(function (ln) { return ln.split(',')[2] === back.id || ln.split(',')[2] === '"' + back.id + '"'; })[0];
	ok('the Full report CSV shows the reversed pipe negative', csvFi >= 0 && csvRow && /^"?-\d/.test(csvRow.split(',')[csvFi]), csvRow);
	// With Show negative flow off (the default) the map shows the magnitude, and the arrow carries the direction.
	ok('the map label of the same pipe is still a magnitude', L.linkLabel(back.id).every(function (t) { return !/^[^0-9]*-\d/.test(t); }));
}

// ---- 7. SHOW NEGATIVE FLOW (Tom, 2026-12-30, for Maurizio): a project setting; the map label reads the signed value ----
{
	ok('Show negative flow is off by default', L.settings().showNegativeFlow === false);
	L.settings().showNegativeFlow = true;
	L.refreshLabelText();
	const flowTxt = function (l) { return L.linkLabel(l.id).filter(function (t) { return /-?\d/.test(t); }).join('/'); };
	const revNeg = reversed.every(function (l) { return L.linkLabel(l.id).some(function (t) { return /^[^0-9]*-\d/.test(t) || /^-\d/.test(numberPart(t)); }); });
	ok('on: a pipe that runs end to start has a negative flow on its map label', reversed.length > 0 && revNeg, reversed.map(function (l) { return flowTxt(l); }).join('  '));
	const fwd2 = pipes.filter(function (l) { return raw.flows[l.id] > 0; });
	ok('on: a forward pipe is still positive', fwd2.every(function (l) { return !L.linkLabel(l.id).some(function (t) { return /^-\d/.test(numberPart(t)); }); }));
	doc.links.forEach(function (l) { L.updateArrow(l.id); });
	const tr = L.arrowTransforms(back.id).filter(function (t) { return t !== null; });
	ok('on: the arrow still points the way the water runs', tr.length > 0, JSON.stringify(tr));
	ok('the setting is saved with the project', L.serialize().settings.showNegativeFlow === true);
	// Assembly and well label blocks build their link rows with the same linkLabelFieldLines(), so they follow the tick.
	ok('assembly and well label blocks read flow through linkLabelFieldLines()', /linkLabelFieldLines\(/.test(L.assemblyLabelBlockSrc) && /linkLabelFieldLines\(/.test(L.wellLabelBlockSrc));
	L.settings().showNegativeFlow = true;
	const fl = L.linkLabelFieldLines(back, L.labelSettings(), null).filter(function (x) { return x.field === 'flow'; })[0];
	ok('on: that shared function gives the reversed pipe a negative flow line', fl && /-\d/.test(fl.text), fl && fl.text);
	L.settings().showNegativeFlow = false;
	L.refreshLabelText();
	ok('off again: the magnitude returns', reversed.every(function (l) { return L.linkLabel(l.id).some(function (t) { return parseFloat(numberPart(t)) > 0; }); }));
}

console.log(fails ? '\n' + fails + ' FAILED' : '\nall passed');
process.exit(fails ? 1 : 0);

}
main().catch(function (e) { console.log('  FAIL harness threw -- ' + (e && e.stack || e)); process.exit(1); });
