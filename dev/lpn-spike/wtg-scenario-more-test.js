// WaterGEMS child-scenario test file for the kinds added 2026-12-21 (Task 749): a pipe's length, a pipe's minor loss, a tank's
// diameter, a tank's minimum and maximum level. The chlorine project of ctl-composite-test (Tom's own WaterGEMS save of
// 2026-11-09), Base plus four children, one kind each, written by the candidate scenario writer.
//
//   node dev/lpn-spike/wtg-scenario-more-test.js [--out <dir>]    default ~/tom-files/2026-12-29/wtg-scenario-more-test
//
// Prints EPANET's expected J1 pressure at hour 0 and T1 level at hours 3, 12 and 21 for Base and each child, to the terminal ONLY,
// so Tom's reading stays blind (the same numbers are in dev/wtg-export.md). EPANET runs on the network WaterGEMS holds (the pump
// a node between two 1 ft pipes), default rule step. Licence line: nobody decompiles or probes Bentley software.
'use strict';
const fs = require('fs');
const os = require('os');
const path = require('path');
const ft = require('./wtg-feature-tests.js');
const st = require('./wtg-scenario-test.js');
const NAME = 'ctl-scenario-more-test';

const base = st.baseNet;
function edit(re, to) { const t = base().replace(re, to); if (t === base()) { throw new Error('the edit did not apply: ' + re); } return t; }
// Each: name, what differs from Base, and the network text of that scenario.
const SCENARIOS = [
	{ name: 'Longer pipe', what: 'pipe 3 length 5000 ft (Base 500)', inp: () => edit(/ 3\s+J1\s+T1\s+500\s+8 /, ' 3 J1 T1 5000 8 ') },
	{ name: 'Minor loss', what: 'pipe 3 minor loss coefficient 100 (Base 0)', inp: () => edit(/ 3\s+J1\s+T1\s+500\s+8\s+120\s+0 /, ' 3 J1 T1 500 8 120 100 ') },
	{ name: 'Wider tank', what: 'tank T1 diameter 60 ft (Base 30)', inp: () => edit(/ T1\s+120\s+12\s+2\s+25\s+30 /, ' T1 120 12 2 25 60 ') },
	{ name: 'Tank levels', what: 'tank T1 minimum level 10 ft and maximum level 24 ft (Base 2 and 25)', inp: () => edit(/ T1\s+120\s+12\s+2\s+25\s+30 /, ' T1 120 12 10 24 30 ') }
];

async function build(env) {
	const parsed = env.EngCalcs.lpnInpParse(base());
	const out = env.lib.writeWtg(env.SQL, env.tplSqlite, parsed, { initial: {}, changes: [] }, { name: NAME, efficiency: 75, candidate: { scenarios: SCENARIOS.map((s) => ({ name: s.name, inp: s.inp() })) } });
	const wtg = env.lib.patchWtgXml(env.tplWtg, out.report.removedChildScenarios, out.report.baseScenarioId, out.report.removedChildAlternatives, out.report.extentFt, out.report.addedScenarios);
	return { sqlite: out.bytes, wtg: wtg, report: out.report };
}

// Holds no expected numbers, so the reading stays blind. Tank levels keeps every tank-level threshold of the rules (14, 20, 22 ft)
// inside its range: WaterGEMS refuses to compute a scenario whose tank range excludes one (Tom, 2026-12-22).
function readme() {
	return '# wtg-scenario-more-test\n\nOpen `' + NAME + '.wtg` in WaterGEMS. Scenario Manager: Base and four children under it, each changing one thing from Base:\n\n' +
		SCENARIOS.map((s) => '- ' + s.name + ': ' + s.what).join('\n') +
		'\n\nFor Base and each child: make it current, Compute, and read J1 pressure at hour 0 and T1 level at hours 3, 12 and 21. Anything in a child that differs from Base other than the one thing listed is a defect. If a child shows Base\'s value for its one thing, if it will not compute, or the file does not open, say which.\n';
}

async function main(outDir) {
	const env = await ft.setup();
	const b = await build(env);
	fs.mkdirSync(outDir, { recursive: true });
	fs.writeFileSync(path.join(outDir, NAME + '.wtg.sqlite'), b.sqlite);
	fs.writeFileSync(path.join(outDir, NAME + '.wtg'), b.wtg);
	fs.writeFileSync(path.join(outDir, 'README.md'), readme());
	return b.report;
}

module.exports = { NAME, SCENARIOS, build, main };

if (require.main === module) {
	(async function () {
		const args = {};
		for (let i = 2; i < process.argv.length; i += 2) { args[process.argv[i].replace(/^--/, '')] = process.argv[i + 1]; }
		const outDir = args.out || path.join(os.homedir(), 'tom-files', '2026-12-29', 'wtg-scenario-more-test');
		const r = await main(outDir);
		console.log('written under ' + outDir + ': integrity ' + r.integrity + ', foreign key violations ' + r.foreignKeyViolations + ', written ' + r.scenarios.filter((x) => x.written).length + ' of ' + r.scenarios.length);
		const rows = [['Base', 'nothing', base()]].concat(SCENARIOS.map((s) => [s.name, s.what, s.inp()]));
		for (const [label, what, net] of rows) {
			const e = await st.expected(net, null);
			console.log('EPANET ' + label + ' (' + what + '): J1 hour 0 ' + e.j1p0.toFixed(2) + ' psi; T1 hour 3 ' + e.t1[3].toFixed(2) + ', hour 12 ' + e.t1[12].toFixed(2) + ', hour 21 ' + e.t1[21].toFixed(2) + ' ft');
		}
	}()).catch((e) => { console.error(e); process.exit(1); });
}
