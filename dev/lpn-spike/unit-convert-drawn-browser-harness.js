// CONVERT UNITS ON A DRAWN PROJECT REFUSES THE LENGTH UNIT, IN A REAL CHROME. Run with:
//   node dev/lpn-spike/unit-convert-drawn-browser-harness.js
// (it takes /tmp/engcalcs-browser.lock itself; never wrap it in that lock).
//
// A project with no coordinate system draws in its Length unit, so converting the typed lengths would leave
// the drawing and every Auto length behind (1000 ft became 304.8 m, then 1001 m at the next drag). The dialog
// says so, names File, Convert as, and offers only Keep and Cancel; the other units still convert.
// The text read here comes from the page's own strings (lpn_units_convert_drawn), never retyped.
'use strict';
const path = require('path');
const { execFileSync, spawnSync } = require('child_process');
const NAME = 'unit-convert-drawn-browser-harness';
const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_UCD_LOCKED';
if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* none */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '280', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.status === 75) { console.error(NAME + ': NOT RUN -- lock held 280 s.'); process.exit(1); }
		process.exit(r.status === null ? 1 : r.status);
	}
}
let fails = 0, checks = 0;
function ok(name, cond, extra) {
	checks++;
	if (!cond) { fails++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + name + (extra === undefined ? '' : '   ' + extra));
}
const US_UNITS = { lpn_u_length: 'ft', lpn_u_elevhead: 'fth2o', lpn_u_pressure: 'psi', lpn_u_diameter: 'in',
	lpn_u_flow: 'gpm', lpn_u_velocity: 'ftps', lpn_u_gradient: 'gradePercent' };
function project(auto) {
	return {
		format: 'hawsedc-lpn', v: 12,
		project: { name: 'Drawn', activeScenario: 'base' },
		scenarios: [{ id: 'base', name: 'Base', isBase: true, overrides: {} }],
		nodes: [
			{ id: 'R1', type: 'reservoir', x: 0, y: 300, _head: 200 },
			{ id: 'J1', type: 'junction', x: 0, y: 0, elev: 0, _demand: 50 },
			{ id: 'J2', type: 'junction', x: 1000, y: 0, elev: 0, _demand: 50 }
		],
		links: [
			{ id: 'P1', type: 'pipe', from: 'R1', to: 'J1', verts: [], _diameter: 6, _roughness: 130, _length: 300, lenAuto: auto, _status: 'open', _k: 0 },
			{ id: 'P2', type: 'pipe', from: 'J1', to: 'J2', verts: [], _diameter: 6, _roughness: 130, _length: 1000, lenAuto: auto, _status: 'open', _k: 0 }
		],
		labels: [], nextId: {}, units: US_UNITS
	};
}
async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error(NAME + ': no Chromium found. SKIPPING.'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const a = await Session.open(browser, 'ucd', { viewport: { width: 1500, height: 950 }, extraHTTPHeaders: { 'Accept-Language': 'en-US,en;q=0.9' } });
		await a.goto('Looped-Network.php?ec_nolog=1');
		await a.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await a.dismissGallery();
		const S = (k) => a.lang(k);
		const openFile = async (name, obj) => {
			await a.writeFile(name, JSON.stringify(obj, null, '\t'));
			await a.queuePick(name);
			await a.menuClick(await S('lpn_file_open'));
			await a.settle(300);
			await a.answerTrainingPanel();
			await a.settle(1800);
		};
		const setSel = (name, v) => a.page.evaluate(([n, u]) => { const s = document.getElementById(n); s.value = u; s.dispatchEvent(new Event('change', { bubbles: true })); }, [name, v]);
		const dialogText = () => a.page.evaluate(() => (document.getElementById('lpn_dialog_body') || {}).textContent || '');
		const buttons = () => a.page.evaluate(() => Array.from(document.querySelectorAll('#lpn_dialog_buttons button')).map((b) => b.textContent.trim()));
		const press = (label) => a.page.evaluate((t) => {
			const b = Array.from(document.querySelectorAll('#lpn_dialog_buttons button')).find((x) => x.textContent.trim() === t);
			if (b) { b.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, detail: 1 })); }
			return !!b;
		}, label);
		const lens = () => a.page.evaluate(() => {
			const ix = JSON.parse(localStorage.getItem('lpn_index') || '{}');
			const d = JSON.parse(localStorage.getItem('lpn_project_' + ix.openId) || 'null');
			return d.links.map((l) => l._length);
		});
		const refusal = await S('lpn_units_convert_drawn'), keep = await S('lpn_units_keep'), cancel = await S('lpn_cancel'), conv = await S('lpn_convas_ok');

		console.log('\n--- a drawn project whose pipes follow the drawing ---');
		await openFile('drawn.lwn', project(true));
		ok('the page is on feet', await a.page.evaluate(() => document.getElementById('lpn_u_length').value) === 'ft');
		const before = JSON.stringify(await lens());
		await setSel('lpn_u_length', 'm');
		await a.settle(500);
		ok('the dialog shows the refusal text', (await dialogText()).indexOf(refusal) >= 0, (await dialogText()).slice(0, 120));
		ok('...which names File, Convert as', /File, Convert as/.test(refusal));
		ok('...and offers only Keep and Cancel', JSON.stringify(await buttons()) === JSON.stringify([keep, cancel]), JSON.stringify(await buttons()));
		await press(cancel);
		await a.settle(400);
		ok('Cancel leaves the unit on feet and the lengths as they were', await a.page.evaluate(() => document.getElementById('lpn_u_length').value) === 'ft'
			&& JSON.stringify(await lens()) === before, JSON.stringify(await lens()));
		await setSel('lpn_u_flow', 'lps');
		await a.settle(500);
		ok('flow still asks the ordinary question, with Convert', (await dialogText()).indexOf(refusal) < 0 && (await buttons()).indexOf(conv) >= 0, JSON.stringify(await buttons()));
		await press(conv);
		await a.settle(700);
		ok('flow converted: the unit changed', await a.page.evaluate(() => document.getElementById('lpn_u_flow').value) === 'lps');
		ok('...and no length moved', JSON.stringify(await lens()) === before, JSON.stringify(await lens()));

		console.log('\n--- the same drawing with every pipe length typed ---');
		await openFile('typed.lwn', project(false));
		await setSel('lpn_u_length', 'm');
		await a.settle(500);
		ok('the ordinary question is asked, with Convert', (await dialogText()).indexOf(refusal) < 0 && (await buttons()).indexOf(conv) >= 0, JSON.stringify(await buttons()));
		await press(cancel);
		ok('no uncaught page errors', a.errors.length === 0, a.errors.slice(0, 2).join(' | '));
		await a.close();
	} finally { await browser.close(); env.stopServer(); }
	console.log('\n' + NAME + ': ' + (checks - fails) + '/' + checks + ' checks passed');
	process.exit(fails ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
