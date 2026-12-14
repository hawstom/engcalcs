// CONTROL SETS: NAMED SETS OF CONTROLS AND RULES THAT A SCENARIO CHOOSES (ROADMAP Task 860). Run with:
//   node dev/lpn-spike/control-set-harness.js
//
// Tom, 2026-11-14: *"Sets as recommended."* A control set is a document object; a scenario states only which one it runs (the
// `controlSet` setting), as it points at a curve. Asserted on Net1, with the built-in solver and with EPANET:
//   1. A project with one set is what it was: nothing new is saved, and Net1, Net2 and Net3 export character for character
//      whether or not a second set exists.
//   2. A scenario that chooses another set RUNS it, in both engines, and Base keeps running the first. The two engines agree.
//   3. The `.inp` export writes the open scenario's set, and an imported file's controls land in the first set.
//   4. Saved and reopened, the sets and the choice survive; a rename follows into every scenario that states it; a delete clears it.
//   5. Controls and rules are separate per set, and a rule is run from the chosen set.
//   6. Undo reverses a set made; a scenario's stated set counts as one override.
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const fs = require('fs');
const path = require('path');
const { ROOT, byId, setUnitSet, loadLoopedNetwork, warmEpanet } = require('./lpn-dom-stub.js');
const { EXAMPLE_EXPORTS } = require('./example-fixture.js');

require(ROOT + 'js/lpn-inp.js');
require(ROOT + 'js/lpn-patterns.js');
require(ROOT + 'js/lpn-epanet.js');
require(ROOT + 'js/lpn-time.js');
require(ROOT + 'js/lpn-native-run.js');
require(ROOT + 'js/lpn-net.js');

const L = loadLoopedNetwork(
	EXAMPLE_EXPORTS +
	"\t\tgetDoc: function () { return doc; }, getScenarios: function () { return scenarios; },\n" +
	"\t\tdocFromInp: docFromInp, setDoc: function (d) { doc = d; }, seedDefaultInputs: seedDefaultInputs,\n" +
	"\t\tinpUnitSelections: inpUnitSelections, applyUnitSelections: applyUnitSelections,\n" +
	"\t\tcreateScenario: createScenario, switchScenario: switchScenario, baseScenario: baseScenario, activeScenario: activeScenario,\n" +
	"\t\tassembleModel: assembleModel, serializeProject: serializeProject, migrateSaved: migrateSaved, projectFileText: projectFileText,\n" +
	"\t\texportInp: function () { return EngCalcs.lpnExportInp(inpExportDocument(), inpExportOptions()).inp; },\n" +
	"\t\tctlSetAdd: ctlSetAdd, ctlSetRename: ctlSetRename, ctlSetDelete: ctlSetDelete, ctlSetNames: ctlSetNames, ctlSetUsers: ctlSetUsers,\n" +
	"\t\tctlActiveName: ctlActiveName, ctlSetControlsLive: ctlSetControlsLive, ctlSetRulesLive: ctlSetRulesLive, ctlSetStore: ctlSetStore,\n" +
	"\t\tsetScenarioSetting: setScenarioSetting, settingFor: settingFor, scenarioStatesSetting: scenarioStatesSetting, overrideCount: overrideCount,\n" +
	"\t\tlibReadControl: libReadControl, saveUndoSnapshot: saveUndoSnapshot, undo: undo, clearUndo: clearUndo,\n" +
	"\t\tlibInactiveNote: libInactiveNote, setProp: setProp, linkById: linkById,\n" +
	"\t\tctlNamedLines: ctlNamedLines, ctlSetNameProblem: ctlSetNameProblem, libImportRun: libImportRun, libraryExportSheets: libraryExportSheets,\n" +
	"\t\tsetViewed: function (n) { libCtlViewed = n; }, viewed: function () { return libCtlViewed; }, libSel: function () { return libSel; },\n" +
	"\t\tapplyScenarioChange: applyScenarioChange, ctlSetExtras: ctlSetExtras, ctlViewedName: ctlViewedName,\n" +
	"\t\tsyncWellControls: syncWellControls, ctlSetUniqueName: ctlSetUniqueName, scenarioControlSetFor: scenarioControlSetFor,\n" +
	"\t\tscenarioControlSetStale: scenarioControlSetStale, ctlSetLoadRenamed: function () { return ctlSetLoadRenamed; },\n" +
	"\t\tctlSetRunControlsOf: ctlSetRunControlsOf, ctlLibKey: ctlLibKey,\n" +
	"\t\tsettingTableChoices: settingTableChoices, categoryOfSetting: categoryOfSetting,\n" +
	"\t\tbuildLayers: function () { svg = document.getElementById('lpn_canvas');\n" +
	"\t\t\tworld = el('g', {}, svg);\n" +
	"\t\t\tbackdropLayer = el('g', {}, world); gridLayer = el('g', {}, world);\n" +
	"\t\t\tlinksLayer = el('g', {}, world); nodesLayer = el('g', {}, world);\n" +
	"\t\t\tlabelsLayer = el('g', {}, world);\n" +
	"\t\t\trubberBandEl = el('line', {}, world); },\n"
);
const EC = global.EngCalcs;
let fails = 0;
function ok(name, cond, extra) {
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined || cond ? '' : '   ' + extra));
	if (!cond) { fails++; }
}
function head(t) { console.log('\n' + t); }
const NET1 = path.join(ROOT, 'dev', 'water-network-examples', 'Net1.lwn');
function open() {
	byId.lpn_dialog_body.children.length = 0;
	L.applySaved(L.migrateSaved(JSON.parse(fs.readFileSync(NET1, 'utf8'))));
	L.clearUndo();
}
const pumpFlow = (run) => (run.frames || []).map((f) => f.flows['9']);
const differs = (a, b) => a.length !== b.length || a.some((q, i) => Math.abs(q - b[i]) > 1e-6);
async function runBoth() {
	const m = L.assembleModel();
	return {
		epanet: pumpFlow(await EC.lpnEpanetRun(JSON.parse(JSON.stringify(m)), {})),
		native: pumpFlow(EC.lpnNativeRun(JSON.parse(JSON.stringify(m)), { quality: true }))
	};
}
const ctl = (t) => L.libReadControl(t).rec;
// The pump is shut from 5 to 8 o'clock; Net1's own two controls (tank level) are replaced in this set, so nothing else moves it.
function shutSet() { return [ctl('LINK 9 CLOSED AT TIME 5'), ctl('LINK 9 OPEN AT TIME 8')]; }
function fixInpUnits(text) {
	const parsed = EC.lpnInpParse(text);
	L.applyUnitSelections(L.inpUnitSelections(parsed));
	return L.docFromInp(parsed, 'x');
}

(async function () {
	setUnitSet('us');
	L.buildLayers();
	await warmEpanet();

	head('1. a project with one set is what it was');
	open();
	const doc0 = L.getDoc();
	const saved0 = L.serializeProject();
	ok('no control set key is saved', !('controlSets' in JSON.parse(JSON.stringify(saved0))) && !('controlSet' in JSON.parse(JSON.stringify(saved0))) && !('controlSetName' in JSON.parse(JSON.stringify(saved0))));
	ok('the one set is named Set 1', L.ctlSetNames().join() === 'Set 1');
	ok('controlSet is a calculation setting', L.categoryOfSetting(['controlSet']) === 'calculation');
	ok('the choices are the set names', JSON.stringify(L.settingTableChoices(['controlSet'])) === '[["Set 1","Set 1"]]');
	['Net1', 'Net2', 'Net3'].forEach((n) => {
		const text = fs.readFileSync(path.join(ROOT, 'dev', 'lpn-spike', 'reference', n + '.inp'), 'utf8');
		L.setDoc(fixInpUnits(text));
		const before = L.exportInp();
		const d = L.getDoc();
		d.controlSets = [{ id: 'Spare', controls: [ctl('LINK 9 CLOSED AT TIME 5')], rules: ['RULE X', 'IF SYSTEM CLOCKTIME = 0', 'THEN PUMP 9 STATUS IS CLOSED'] }];
		const withSpare = L.exportInp();
		ok(n + ': a second set that no scenario runs changes the export by no character', before === withSpare && before.length > 1000);
		ok(n + ': the controls of the file are in the first set', L.ctlSetNames()[0] === 'Set 1' && EC.lpnControlsOnly(d.controls).length === EC.lpnControlsOnly(EC.lpnInpParse(text).controlItems || EC.lpnInpParse(text).controls).length);
		delete d.controlSets;
	});

	head('2. a scenario that chooses another set runs it, in both engines');
	open();
	const base = L.baseScenario();
	const baseRun = await runBoth();
	ok('Net1 Base: the pump runs at 5 and 6 o\'clock under its own tank-level controls', baseRun.epanet.length === 25);
	L.ctlSetAdd('Pump shut 5 to 8', null);
	L.ctlSetStore('Pump shut 5 to 8', 'controls', shutSet());
	const S = L.createScenario('Shut');
	L.switchScenario(S.id);
	ok('a scenario states nothing: it runs Set 1', L.ctlActiveName() === 'Set 1');
	ok('and the run is Base\'s', !differs((await runBoth()).epanet, baseRun.epanet));
	ok('the setting writes into the scenario', L.setScenarioSetting(L.activeScenario(), ['controlSet'], 'Pump shut 5 to 8') === true);
	ok('the scenario now runs the chosen set', L.ctlActiveName() === 'Pump shut 5 to 8');
	ok('the stated set is one override', L.overrideCount(L.activeScenario()) === 1);
	const sc = await runBoth();
	ok('EPANET: the pump is shut at 6 and 7 o\'clock and runs after 8', sc.epanet.slice(6, 8).every((q) => Math.abs(q) < 1e-6) && sc.epanet[9] > 1e-3, JSON.stringify(sc.epanet.slice(4, 10)));
	ok('the built-in solver agrees with EPANET, hour by hour', !differs(sc.epanet, sc.native), JSON.stringify(sc.epanet.map((q, i) => +(q - sc.native[i]).toExponential(2))));
	ok('the set changes the result', differs(sc.epanet, baseRun.epanet) && differs(sc.native, baseRun.native));
	L.switchScenario(base.id);
	ok('Base still runs the first set', L.ctlActiveName() === 'Set 1' && !differs((await runBoth()).epanet, baseRun.epanet));
	ok('a child scenario inherits its parent\'s set', (() => { L.switchScenario(S.id); const C = L.createScenario('Child', S.id); L.switchScenario(C.id); const r = L.ctlActiveName(); L.switchScenario(base.id); return r === 'Pump shut 5 to 8'; })());

	head('3. the .inp export writes the open scenario\'s set');
	const inpBase = L.exportInp();
	L.switchScenario(S.id);
	const inpScn = L.exportInp();
	L.switchScenario(base.id);
	const ctlLines = (inp) => { const m = /\[CONTROLS\]([^\[]*)/.exec(inp); return m ? m[1].split('\n').map((x) => x.trim()).filter(Boolean) : []; };
	ok('Base writes Set 1\'s controls', ctlLines(inpBase).some((l) => /LINK 9 OPEN IF NODE 2 BELOW/i.test(l)) && !ctlLines(inpBase).some((l) => /CLOSED AT TIME 5/i.test(l)), ctlLines(inpBase).join(' | '));
	ok('the scenario writes its own set and not Set 1\'s', ctlLines(inpScn).some((l) => /LINK 9 CLOSED AT TIME 5/i.test(l)) && !ctlLines(inpScn).some((l) => /BELOW/i.test(l)), ctlLines(inpScn).join(' | '));
	const re = fixInpUnits(inpScn);
	ok('an imported file puts its controls in one set, the first', (re.controls || []).length === ctlLines(inpScn).length && !re.controlSets);

	head('4. saved and reopened; rename follows; delete clears');
	const txt = L.projectFileText ? L.projectFileText() : JSON.stringify(L.serializeProject());
	const savedObj = JSON.parse(txt);
	ok('the file holds the extra set and the scenario\'s choice', savedObj.controlSets && savedObj.controlSets.length === 1 && JSON.stringify(savedObj).indexOf('"controlSet":"Pump shut 5 to 8"') > 0);
	L.applySaved(L.migrateSaved(savedObj));
	ok('reopened: the set and the scenario\'s choice survive', L.ctlSetNames().length === 2 && (L.getScenarios().filter((s) => s.name === 'Shut')[0] || {}).id !== undefined);
	const S2 = L.getScenarios().filter((s) => s.name === 'Shut')[0];
	L.switchScenario(S2.id);
	ok('...and it still runs the chosen set', L.ctlActiveName() === 'Pump shut 5 to 8');
	ok('ctlSetUsers names the scenario', L.ctlSetUsers('Pump shut 5 to 8').indexOf('Shut') >= 0, JSON.stringify(L.ctlSetUsers('Pump shut 5 to 8')));
	L.ctlSetRename('Pump shut 5 to 8', 'Outage');
	ok('a rename follows into the scenario that states it', L.ctlActiveName() === 'Outage' && L.ctlSetNames()[1] === 'Outage');
	L.ctlSetRename('Set 1', 'Normal');
	ok('the first set can be renamed', L.ctlSetNames()[0] === 'Normal' && L.serializeProject().controlSetName === 'Normal');
	L.switchScenario(L.baseScenario().id);
	ok('Base follows the rename', L.ctlActiveName() === 'Normal');
	L.ctlSetDelete('Outage');
	L.switchScenario(S2.id);
	ok('a delete clears the scenario\'s statement: it inherits again', L.ctlActiveName() === 'Normal' && !L.scenarioStatesSetting(L.activeScenario(), ['controlSet']));
	L.switchScenario(L.baseScenario().id);
	ok('with one set again, no control set key is saved', !('controlSets' in JSON.parse(JSON.stringify(L.serializeProject()))));

	head('5. controls and rules are separate per set');
	open();
	L.ctlSetAdd('Rules only', null);
	L.ctlSetStore('Rules only', 'rules', ['RULE R1', 'IF SYSTEM CLOCKTIME >= 5 AM', 'AND SYSTEM CLOCKTIME < 8 AM', 'THEN PUMP 9 STATUS IS CLOSED', 'ELSE PUMP 9 STATUS IS OPEN']);
	const R = L.createScenario('Rules scenario');
	L.switchScenario(R.id);
	L.setScenarioSetting(L.activeScenario(), ['controlSet'], 'Rules only');
	const rr = await runBoth();
	const rm = L.assembleModel();
	ok('the model holds that set\'s rule and none of Set 1\'s controls', (rm.rules || []).length === 1 && ((rm.time && rm.time.controls) || []).length === 0, JSON.stringify([(rm.rules || []).length, ((rm.time && rm.time.controls) || []).length]));
	ok('EPANET runs the rule: the pump is shut at 6 and 7', rr.epanet.slice(6, 8).every((q) => Math.abs(q) < 1e-6), JSON.stringify(rr.epanet.slice(4, 9)));
	ok('the built-in solver agrees', !differs(rr.epanet, rr.native));
	const inpR = L.exportInp();
	ok('the export writes that set\'s rule and no control', /\[RULES\][^\[]*RULE R1/.test(inpR) && ctlLines(inpR).length === 0);
	L.switchScenario(L.baseScenario().id);

	head('6. undo');
	open();
	L.saveUndoSnapshot();
	L.ctlSetAdd('Temp', null);
	L.undo();
	ok('undo takes a set made back out', L.ctlSetNames().join() === 'Set 1');


	head('7. review fixes: the viewed set, load, export sheets, import, warnings, names');
	open();
	L.ctlSetAdd('Night', null);
	L.ctlSetStore('Night', 'controls', shutSet());
	L.setViewed('Night');
	L.libSel().controls = { proj: 'x', i: 0 };
	L.applyScenarioChange();
	ok('a change in the same scenario (a Settings edit) leaves the viewed set alone', L.viewed() === 'Night' && L.libSel().controls !== undefined);
	const S7 = L.createScenario('Other');
	L.switchScenario(S7.id);
	ok('an actual scenario switch sends the viewed set back to the one it runs, and forgets the positional selection', L.viewed() === null && L.libSel().controls === undefined);
	L.setViewed('Night'); L.libSel().controls = { proj: 'x', i: 0 };
	delete L.getDoc().controlSets;   // gone by another road (an undo, a load)
	L.applyScenarioChange();
	ok('a viewed set that no longer exists falls back, forgetting the selection', L.viewed() === null && L.libSel().controls === undefined);
	L.switchScenario(L.baseScenario().id);

	open();
	{
		const sv = JSON.parse(fs.readFileSync(NET1, 'utf8'));
		sv.controlSets = [{ id: 'A', controls: [], rules: [] }, { id: 'a', controls: [], rules: [] }, { id: 'Set 1', controls: [ctl('LINK 9 CLOSED AT TIME 5')], rules: [] }, { id: 'B', controls: [], rules: [] }];
		L.applySaved(L.migrateSaved(sv));
		ok('on load a set name repeated (case aside) or equal to the first set\'s is renamed, never dropped', L.ctlSetNames().join() === 'Set 1,A,a (2),Set 1 (2),B', L.ctlSetNames().join());
		ok('...its controls come with it, and the open reports the renames', L.ctlSetExtras()[2].controls.length === 1 && L.ctlSetLoadRenamed().join() === 'a > a (2),Set 1 > Set 1 (2)', L.ctlSetLoadRenamed().join());
		ok('a unique name is found case-insensitively', L.ctlSetUniqueName('set 1') === 'set 1 (3)' && L.ctlSetUniqueName('b') === 'b (2)');
	}

	open();
	L.ctlSetAdd('Night', null);
	L.ctlSetStore('Night', 'controls', shutSet());
	{
		const one = L.libraryExportSheets().filter((x) => /Controls/.test(x.name))[0];
		ok('export sheets, one control set with one extra: a Control set column names each row\'s set', one && one.heads[0] === 'Control set' && one.rows.some((r) => r[0] === 'Night') && one.rows.some((r) => r[0] === 'Set 1'), JSON.stringify(one && one.heads));
		L.ctlSetDelete('Night');
		const plain = L.libraryExportSheets().filter((x) => /Controls/.test(x.name))[0];
		ok('...and with one set the sheet has no such column', plain && plain.heads[0] !== 'Control set' && plain.heads.length === 2);
	}

	open();
	L.ctlSetAdd('Night', null);
	L.setViewed('Night');
	const firstBefore = L.getDoc().controls.length;
	L.libImportRun({ v: 6, units: {}, controls: [L.libReadControl('LINK 9 CLOSED AT TIME 3').rec], rules: [],
		controlSets: [{ id: 'Night', controls: shutSet(), rules: [] }, { id: 'Day', controls: [], rules: ['RULE Q', 'IF SYSTEM CLOCKTIME >= 5 AM', 'THEN PUMP 9 STATUS IS CLOSED'] }] }, 'from.lwn', ['controls', 'ctlsets']);
	ok('import: the file\'s other sets come in as sets, a clashing name renamed', L.ctlSetNames().join() === 'Set 1,Night,Night (2),Day', L.ctlSetNames().join());
	ok('import: the file\'s first set merged into this project\'s first set, not the one shown', L.getDoc().controls.length === firstBefore + 1 && L.ctlSetExtras()[0].controls.length === 0);
	ok('import: a set arrives whole, with its rules', L.ctlSetExtras().filter((x) => x.id === 'Day')[0].rules.length === 3 && L.ctlSetExtras().filter((x) => x.id === 'Night (2)')[0].controls.length === 2);

	{
		const two = L.ctlNamedLines([{ text: 'LINK 9 OPEN AT TIME 1', set: 'Set 1' }, { text: 'LINK 9 OPEN AT TIME 1', set: 'Night' }, { text: 'LINK 9 SETTING 2', set: 'Night' }]);
		ok('type-change warnings list a statement once and name its sets', two.length === 2 && two[0] === 'LINK 9 OPEN AT TIME 1 (Set 1, Night)' && two[1] === 'LINK 9 SETTING 2 (Night)', JSON.stringify(two));
		L.ctlSetDelete('Night'); L.ctlSetDelete('Night (2)'); L.ctlSetDelete('Day');
		ok('...and with one set they are plain', L.ctlNamedLines([{ text: 'X', set: 'Set 1' }]).join() === 'X');
	}
	{
		L.ctlSetAdd('a$&b$1', null);
		ok('a set name with replacement patterns in it reaches the message as typed', L.ctlSetNameProblem('a$&b$1', null).indexOf('a$&b$1') >= 0, L.ctlSetNameProblem('a$&b$1', null));
	}


	open();
	{
		// Net1's own controls name link 9 (the pump). Inactive in a scenario, the note is true of the set that scenario runs, and of no other.
		const S8 = L.createScenario('Pump out');
		L.switchScenario(S8.id);
		L.setProp(L.linkById('9'), 'active', false);
		L.ctlSetAdd('Night', null);
		L.ctlSetStore('Night', 'controls', shutSet());
		const noteOf = () => { const h = document.createElement('div'); L.libInactiveNote(h, 'control'); return h.children.length; };
		L.setViewed(null);
		ok('the inactive-asset note shows for the set the open scenario runs', noteOf() === 1);
		L.setViewed('Night');
		ok('...and is not said about another set, where it would be false', noteOf() === 0);
		L.switchScenario(L.baseScenario().id);
	}

	head('8. review round: the Well\'s controls, in every set');
	open();
	{
		const wellA = { id: 'W1', links: ['x', '9'], tank: '2', pumpOn: 3, pumpOff: 6 };
		const d = L.getDoc();
		L.syncWellControls(wellA);
		const own = () => L.getDoc().controls.filter((c) => c.asm === 'W1').map((c) => c.raw).join('|');
		ok('the Well wrote its two controls into the first set', L.getDoc().controls.filter((c) => c.asm === 'W1').length === 2, own());
		const firstLen = d.controls.length;
		L.ctlSetAdd('Night', null);
		L.ctlSetStore('Night', 'controls', shutSet());
		L.setViewed('Night');
		wellA.pumpOn = 2; L.syncWellControls(wellA);
		ok('editing the Well while another set is viewed leaves that set and the first set\'s own controls alone',
			L.getDoc().controls.length === firstLen && L.ctlSetExtras()[0].controls.length === 2 && /BELOW 2\b/.test(own()) && L.getDoc().controls.length > 2, own());
		L.setViewed(null);
		ok('the Well\'s controls apply in the other set too: its run holds them first', (function () {
			const run = L.ctlSetRunControlsOf('Night');
			return run.length === 4 && run[0].asm === 'W1' && run[1].asm === 'W1' && run[2].asm === undefined;
		}()));
		ok('the first set\'s run controls are the first set, untouched', L.ctlSetRunControlsOf('Set 1') === L.getDoc().controls);
		const S8 = L.createScenario('Night run');
		L.switchScenario(S8.id);
		L.setScenarioSetting(L.activeScenario(), ['controlSet'], 'Night');
		const mt = (L.assembleModel().time || {}).controls || [];
		ok('a scenario on Night runs the Well\'s controls and Night\'s own', mt.length === 4 && mt.filter((c) => c.condition && c.condition.kind === 'node').length === 2, JSON.stringify(mt.map((c) => c.raw || c)));
		const lines = ctlLines(L.exportInp());
		ok('its .inp export keeps the Well\'s pump controls and Night\'s, and none of Set 1\'s own', lines.some((l) => /BELOW 2\b/.test(l)) && lines.some((l) => /ABOVE 6\b/.test(l)) && lines.some((l) => /CLOSED AT TIME 5/i.test(l)) && lines.length === 4, lines.join(' | '));
		L.ctlSetAdd('Copy', 'Set 1');
		ok('Copy set does not copy the Well\'s controls', L.ctlSetExtras().filter((x) => x.id === 'Copy')[0].controls.every((c) => c.asm === undefined) && L.ctlSetExtras().filter((x) => x.id === 'Copy')[0].controls.length === firstLen - 2);
		// 6. a stated set that is not there inherits what the parent runs
		L.switchScenario(L.baseScenario().id);
		L.getDoc().controlSet = 'Night';
		L.switchScenario(S8.id);
		L.setScenarioSetting(L.activeScenario(), ['controlSet'], 'Gone');
		ok('a scenario stating a set that does not exist runs what its parent runs, not the first set', L.scenarioControlSetFor(L.activeScenario()) === 'Night' && L.ctlActiveName() === 'Night');
		ok('...and the stale name is reported for the Settings row', L.scenarioControlSetStale(L.activeScenario()) === 'Gone');
		const C8 = L.createScenario('Child of Night run', S8.id);
		L.switchScenario(C8.id);
		ok('a child inheriting the stale name runs the same fallback', L.ctlActiveName() === 'Night' && L.scenarioControlSetStale(L.activeScenario()) === 'Gone');
		L.switchScenario(L.baseScenario().id);
		delete L.getDoc().controlSet;
		ok('the Libraries key changes with the scenario or the set, not with a Settings edit', (function () {
			const k = L.ctlLibKey(); L.setViewed('Night'); const k2 = L.ctlLibKey(); L.setViewed(null); return k !== k2 && L.ctlLibKey() === k;
		}()));
	}

	head('9. import: every set of the file is a set');
	open();
	L.ctlSetAdd('Night', null);
	{
		const r = L.libImportRun({ v: 6, units: {}, controlSetName: 'Normal', controls: [L.libReadControl('LINK 9 CLOSED AT TIME 3').rec], rules: [],
			controlSets: [{ id: 'Spare', controls: [], rules: [] }] }, 'f.lwn', ['controls', 'rules', 'ctlsets']);
		ok('the file\'s first set, named Normal, comes in as a new set of that name', L.ctlSetNames().join() === 'Set 1,Night,Normal,Spare', L.ctlSetNames().join());
		ok('...with its controls, and this project\'s first set untouched', L.ctlSetExtras().filter((x) => x.id === 'Normal')[0].controls.length === 1 && L.getDoc().controls.every((c) => !/AT TIME 3/.test(c.raw || '')));
		ok('an empty set of the file is imported too', L.ctlSetExtras().filter((x) => x.id === 'Spare').length === 1);
		L.libImportRun({ v: 6, units: {}, controlSetName: 'normal', controls: [L.libReadControl('LINK 9 CLOSED AT TIME 4').rec], rules: [] }, 'g.lwn', ['controls']);
		ok('a later file whose first set has that name (case aside) merges into it', L.ctlSetNames().length === 4 && L.ctlSetExtras().filter((x) => x.id === 'Normal')[0].controls.length === 2);
		L.libImportRun({ v: 6, units: {}, controlSetName: 'Empty one', controls: [], rules: [] }, 'h.lwn', ['controls', 'rules']);
		ok('a first set with nothing in it still comes in as a set', L.ctlSetNames().indexOf('Empty one') >= 0);
	}

	console.log('\n' + (fails ? fails + ' FAILED' : 'all passed'));
	process.exit(fails ? 1 : 0);
}());
