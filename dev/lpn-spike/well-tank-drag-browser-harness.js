// A WELL WITH TANK IS THREE POINTS, PLACED WHERE THE THREE CLICKS WERE, AND DELETING THE WELL DELETES THE ASSEMBLY, IN A REAL CHROME. Run with:
//   node dev/lpn-spike/well-tank-drag-browser-harness.js
//
// Task 822, round 17 (Tom, round 16 pass: "It asked me for three clicks. But then it ignored clicks 2 and 3 and put the entire assembly at click 1."; "When I delete the
// assembly, only part of it deletes."). Reproduced in Chromium first: the model held three distinct positions all along; the joined drawing (the Well's circle joined to a
// vessel, the tee, tank and pipes drawn as nothing) hid them, so the screen showed everything at click 1. The joined drawing is gone: three presses at three screen points
// give three distinct model positions, each element drawn as itself. Selecting the Well and pressing Delete deletes every member in one undo step; Undo restores them.
// A tank is dragged like any tank, and the group stays. Also: a negative Tank diameter typed on a Well's box shows the page's value warning (the page flags, never refuses).
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const path = require('path');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_WELL_TANK_DRAG_LOCKED';
const NAME = 'well-tank-drag-browser-harness';

if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* no flock */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '280', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.error) { console.error(NAME + ': flock re-exec failed: ' + r.error.message); process.exit(1); }
		if (r.status === 75) { console.error(NAME + ': NOT RUN -- another session held ' + LOCK_FILE + ' for 280 s. Re-run it alone.'); process.exit(1); }
		process.exit(r.status === null ? 1 : r.status);
	}
	console.error(NAME + ': no `flock` binary found -- running WITHOUT the browser lock.');
}

let checks = 0, failures = 0;
function ok(label, cond, detail) {
	checks++;
	if (!cond) { failures++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + label + (detail === undefined ? '' : '   ' + detail));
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
		const a = await Session.open(browser, NAME, { viewport: { width: 1400, height: 1000 } });
		let P = a.page;
		await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com|nominatim/, (r) => r.abort());
		await a.goto('Looped-Network.php?ec_nolog=1');
		await P.evaluate(() => { localStorage.clear(); localStorage.setItem('lpn_hovercard', 'off'); });
		await a.reload(); await a.answerTrainingPanel().catch(() => {});
		await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await a.settle(1200);
		const stored = () => P.evaluate(() => { const i = JSON.parse(localStorage.getItem('lpn_index') || '{}').openId; return JSON.parse(localStorage.getItem('lpn_project_' + i) || 'null'); });
		const tankAt = async () => { const p = await stored(); const t = p.nodes.filter((n) => n.type === 'tank')[0]; return { x: t.x, y: t.y }; };
		const drawnTank = () => P.evaluate(() => Array.from(document.querySelectorAll('#lpn_canvas .lpn-node-symbol-tank')).filter((e) => { const r = e.getBoundingClientRect(); return r.width > 0 && getComputedStyle(e).display !== 'none' && !e.closest('.lpn-asm-hid'); }).map((e) => { const r = e.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2 }; }));
		const joinedBox = () => P.evaluate(() => { const e = Array.from(document.querySelectorAll('#lpn_canvas .lpn-node-symbol-well')).filter((x) => x.getBoundingClientRect().width > 0 && !x.closest('.lpn-asm-hid'))[0]; if (!e) { return null; } const r = e.getBoundingClientRect(); return { l: r.left, t: r.top, w: r.width, h: r.height }; });
		const wellRing = (id) => P.evaluate((id) => { const c = document.querySelector('#lpn_canvas circle.lpn-node[data-node="' + id + '"]'); if (!c) { return { found: false }; } const r = c.getBoundingClientRect(), cs = getComputedStyle(c); return { found: true, selected: c.classList.contains('lpn-selected'), w: Math.round(r.width), stroke: cs.stroke }; }, id);
		const selectedNow = () => P.evaluate(() => Array.from(document.querySelectorAll('#lpn_canvas .lpn-selected')).length);
		const hasExplode = () => P.evaluate(() => !!document.querySelector('[data-assembly-explode]'));
		const drag = async (x, y, dx, dy) => { await P.mouse.move(x, y); await P.mouse.down(); await P.mouse.move(x + dx / 2, y + dy / 2, { steps: 6 }); await P.mouse.move(x + dx, y + dy, { steps: 6 }); await P.mouse.up(); await a.settle(1000); };

		const names = (p) => p.nodes.map((n) => n.id + '@' + n.x + ',' + n.y).sort().join(' ') + ' | ' + p.links.map((l) => l.id).sort().join(' ');
		// What a plain Junction, Reservoir, Tank and Pump leave selected right after Insert: nothing (measured here, first, before any Well). Every Well form must match.
		console.log('\n--- plain inserts, for comparison ---');
		for (const [label, n] of [['Junction', 1], ['Reservoir', 1], ['Tank', 1], ['Pump', 2]]) {
			await a.newProject('us'); P = a.page; await a.dismissGallery(); await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(800);
			if (label === 'Pump') {
				await a.menuClickSub('Insert', 'Junction', 'project');
				await P.mouse.click(500, 400); await a.settle(600); await P.mouse.click(700, 400); await a.settle(600);
				await P.keyboard.press('Escape'); await a.settle(300);
			}
			await a.menuClickSub('Insert', label, 'project');
			const before = (await stored()).links.length;
			for (let i = 0; i < n; i++) { await P.mouse.click(500 + 200 * i, 400); await a.settle(700); }
			await a.settle(400);
			const st = await stored(), nsel = await selectedNow();
			ok(label + ': inserted (' + st.nodes.length + ' nodes, ' + st.links.length + ' links) and nothing is selected right after', (label === 'Pump' ? st.links.length > before : st.nodes.length > 0) && nsel === 0, JSON.stringify([st.nodes.length, st.links.length, nsel]));
		}
		for (const [label, kind] of [['Well with tank', 'welltank'], ['Well with pressure tank', 'welltankp']]) {
			console.log('\n--- ' + label + ' ---');
			await a.newProject('us'); P = a.page; await a.dismissGallery(); await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(1000);
			await a.menuClickSub('Insert', label, 'project');
			const pts = [{ x: 500, y: 400 }, { x: 700, y: 400 }, { x: 900, y: 620 }];
			await P.mouse.click(pts[0].x, pts[0].y); await a.settle(700);
			await P.mouse.click(pts[1].x, pts[1].y); await a.settle(500);
			await P.mouse.click(pts[2].x, pts[2].y); await a.settle(900);
			ok(label + ': nothing is selected right after the insertion (as after a Junction, Tank, Reservoir or Pump; Tom 2026-12-08)', (await selectedNow()) === 0, String(await selectedNow()));
			await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(900);
			const st0 = await stored(), g = st0.assemblies.filter((x) => x.kind === 'well')[0];
			const at = (id) => st0.nodes.filter((n) => n.id === id)[0];
			const pos = [at(g.id), at(g.tee), at(g.tank)];
			ok(label + ': three clicks at three screen points give three distinct model positions (the well, the tee, the tank)', [[0, 1], [0, 2], [1, 2]].every(([i, j]) => Math.hypot(pos[i].x - pos[j].x, pos[i].y - pos[j].y) > 20), JSON.stringify(pos.map((q) => [q.x, q.y])));
			ok(label + ': and the three are in the order clicked, the screen offsets matching the model offsets', Math.abs((pos[1].x - pos[0].x) - 200) < 3 && Math.abs((pos[2].x - pos[0].x) - 400) < 3 && Math.abs((pos[0].y - pos[2].y) - 220) < 3, JSON.stringify(pos.map((q) => [q.x, q.y])));
			const dt = await drawnTank();
			ok(label + ': the tank is drawn as itself, at the third click', dt.length === 1 && Math.hypot(dt[0].x - pts[2].x, dt[0].y - pts[2].y) < 14, JSON.stringify([dt, pts[2]]));
			await P.mouse.click(pts[2].x, pts[2].y); await a.settle(800);
			const tankTitle = await P.evaluate(() => (document.getElementById('lpn_popup_boxtitle') || {}).textContent || '');
			ok(label + ': the Properties title of the tank reads ' + (kind === 'welltankp' ? 'Pressure tank' : 'Tank') + ' ' + g.tank, tankTitle === 'Properties: ' + (kind === 'welltankp' ? 'Pressure tank ' : 'Tank ') + g.tank, tankTitle);
			await P.keyboard.press('Escape'); await a.settle(300);
			ok(label + ': the Well is drawn alone (no joined drawing)', !(await joinedBox()) || (await joinedBox()).w < 40);
			ok(label + ': the group carries no apart state', !JSON.stringify(st0.assemblies).includes('apart'));
			// Delete the Well: select it by its circle, press Delete.
			await P.keyboard.press('Escape'); await a.settle(300);
			await P.mouse.click(pts[0].x, pts[0].y); await a.settle(800);
			ok(label + ': the Well\'s box has Explode', await hasExplode());
			const ring = await wellRing(g.id);
			ok(label + ': a freshly inserted Well shows its selection ring, as big as its symbol (round 18: it was a junction-sized ring hidden under the symbol until a rebuild)', ring.selected && ring.w > 20 && ring.stroke !== 'none', JSON.stringify(ring));
			ok(label + ': an unexploded Well is one thing to pick: one click opened its box and no chooser (Task 861 seam)', !(await P.evaluate(() => !!document.querySelector('.lpn-pick-chooser'))));
			await P.keyboard.press('Delete'); await a.settle(150);
			const note = await P.evaluate(() => (document.querySelector('#lpn_map_notice') || {}).textContent || '');
			await a.settle(1000);
			const st1 = await stored();
			ok(label + ': Delete on the selected Well removes every member: nodes, pipes, pump, valve and the group', st1.nodes.length === 0 && st1.links.length === 0 && (st1.assemblies || []).length === 0, JSON.stringify([st1.nodes.map((n) => n.id), st1.links.map((l) => l.id), st1.assemblies]));
			ok(label + ': the status bar says what was deleted', /Deleted W1 with/.test(note) && new RegExp(g.tank).test(note) && new RegExp(g.tee).test(note), note.slice(0, 160));
			await P.keyboard.press('Control+z'); await a.settle(1000);
			const st2 = await stored();
			ok(label + ': one Undo restores every member exactly (ids and positions)', names(st2) === names(st0) && (st2.assemblies || []).length === 1, names(st2).slice(0, 120));
			ok(label + ': and the group\'s controls and curve come back', JSON.stringify(st2.controls || []) === JSON.stringify(st0.controls || []) && JSON.stringify(st2.curves || []) === JSON.stringify(st0.curves || []));
			// The tank drags like any tank: only its own point moves, and the group stays.
			await P.keyboard.press('Escape'); await a.settle(300);
			const d0 = (await drawnTank())[0];
			await drag(d0.x, d0.y, 60, -80);
			const st3 = await stored(), tk = st3.nodes.filter((n) => n.id === g.tank)[0], wl = st3.nodes.filter((n) => n.id === g.id)[0];
			ok(label + ': dragging the tank moves the tank only (the Well and the tee stay) and the group stays', Math.abs(tk.x - (pos[2].x + 60)) < 6 && Math.abs(tk.y - (pos[2].y + 80)) < 6 && wl.x === pos[0].x && (st3.assemblies || []).length === 1, JSON.stringify([tk.x, tk.y]));
			await P.keyboard.press('Escape'); await a.settle(300);
			await P.mouse.click(pts[0].x, pts[0].y); await a.settle(800);
			ok(label + ': the Well\'s box still has Explode', await hasExplode());
			if (kind === 'welltank') {
				// A negative tank diameter on the Well's box is flagged (zero is legal and is not, checked below) with the page's own words.
				for (const bad of ['-5']) {
					const flagged = await P.evaluate((v) => {
						const l = Array.from(document.querySelectorAll('#lpn_popup_fields label')).filter((x) => /^\s*Tank diameter/.test(x.textContent))[0];
						if (!l) { return { found: false }; }
						const i = l.querySelector('input'); i.value = v; i.dispatchEvent(new Event('change', { bubbles: true }));
						return { found: true };
					}, bad);
					await a.settle(800);
					const after = await P.evaluate(() => {
						const l = Array.from(document.querySelectorAll('#lpn_popup_fields label')).filter((x) => /^\s*Tank diameter/.test(x.textContent))[0];
						const w = l && l.querySelector('.lpn-valwarn');
						return { warn: !!w, tip: l ? l.outerHTML : '' };
					});
					const want = await P.evaluate(() => (EngCalcs.pageConfig || {}).lpn_valwarn_negative);
					ok('a Tank diameter of ' + bad + ' typed on the Well\'s box shows the warning', flagged.found && after.warn && after.tip.indexOf(want) >= 0, JSON.stringify([flagged, after.warn]));
				}
				for (const good of ['0', '12']) {
				await P.evaluate((v) => { const l = Array.from(document.querySelectorAll('#lpn_popup_fields label')).filter((x) => /^\s*Tank diameter/.test(x.textContent))[0]; const i = l.querySelector('input'); i.value = v; i.dispatchEvent(new Event('change', { bubbles: true })); });
				await a.settle(800);
				const clear = await P.evaluate(() => { const l = Array.from(document.querySelectorAll('#lpn_popup_fields label')).filter((x) => /^\s*Tank diameter/.test(x.textContent))[0]; return !!l && !l.querySelector('.lpn-valwarn'); });
				ok('a Tank diameter of ' + good + ' shows no warning', clear);
				}
			}
			// Exploded, its coincident members are what the chooser is for: a click on the Well's point lists them.
			await P.keyboard.press('Escape'); await a.settle(300); await P.mouse.click(pts[0].x, pts[0].y); await a.settle(800);
			await P.evaluate(() => { const b = document.querySelector('[data-assembly-explode]'); if (b) { b.dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })); } });
			await a.settle(900); await P.keyboard.press('Escape'); await a.settle(300);
			await P.mouse.click(pts[0].x, pts[0].y); await a.settle(900);
			const rows = await P.evaluate(() => Array.from(document.querySelectorAll('.lpn-pick-chooser [role="menuitem"], .lpn-pick-chooser button, .lpn-pick-chooser li')).map((e) => e.textContent.trim()).filter(Boolean));
			ok(label + ': after Explode a click on the Well\'s point opens the chooser listing its coincident members', rows.length >= 3 && rows.some((r) => /W1\b/.test(r)), JSON.stringify(rows));
			await P.keyboard.press('Escape'); await a.settle(300);
		}
		// 2026-12-08: the tank deleted alone deletes the whole assembly; one Undo restores the tank form.
		console.log('\n--- Well with tank, tank deleted alone ---');
		await a.newProject('us'); P = a.page; await a.dismissGallery(); await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(1000);
		await a.menuClickSub('Insert', 'Well with tank', 'project');
		for (const q of [[500, 400], [700, 400], [900, 620]]) { await P.mouse.click(q[0], q[1]); await a.settle(700); }
		await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(600);
		const s0 = await stored();
		await P.mouse.click(900, 620); await a.settle(700);
		await P.keyboard.press('Delete'); await a.settle(1000);
		const s1 = await stored();
		ok('Well with tank: Delete on the tank alone deletes the whole assembly', (s1.assemblies || []).length === 0 && s1.nodes.length === 0 && s1.links.length === 0, JSON.stringify([s1.nodes.map((n) => n.id), s1.links.map((l) => l.id)]));
		await P.keyboard.press('Control+z'); await a.settle(1000);
		const s2 = await stored();
		ok('Well with tank: one Undo restores the tank form', s2.nodes.length === s0.nodes.length && s2.links.length === s0.links.length && s2.assemblies[0].tank === s0.assemblies[0].tank);
		// A Well, Pump+ and Valve+ select nothing when inserted, on open ground or spliced into a pipe, and a prior selection stays (Tom, 2026-12-12).
		console.log('\n--- Insert selects nothing: Well, Pump+, Valve+ ---');
		const selIds = () => P.evaluate(() => Array.from(document.querySelectorAll('#lpn_canvas .lpn-selected')).map((e) => (e.getAttribute('data-node') ? 'n' + e.getAttribute('data-node') : e.getAttribute('data-link') ? 'l' + e.getAttribute('data-link') : e.tagName)).sort().join());
		for (const lbl of ['Well', 'Pump+', 'Valve+']) {
			await a.newProject('us'); P = a.page; await a.dismissGallery(); await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(800);
			await a.menuClickSub('Insert', lbl, 'project');
			await P.mouse.click(500, 400); await a.settle(800);
			ok(lbl + ': nothing is selected right after the insertion on open ground (Tom, 2026-12-12)', (await selectedNow()) === 0, String(await selectedNow()));
			if (lbl === 'Well') {
				// The plain Well, once selected, shows a ring as big as its symbol.
				await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(400);
				await P.mouse.click(500, 400); await a.settle(800);
				const wring = await wellRing('W1');
				ok('Well: a freshly inserted plain Well shows its selection ring, as big as its symbol', wring.selected && wring.w > 20 && wring.stroke !== 'none', JSON.stringify(wring));
			}
		}
		// Spliced into an existing pipe (clicked right of the selected junction's Properties box), with a junction selected first: the selection stays exactly as it was.
		for (const lbl of ['Pump+', 'Valve+']) {
			await a.newProject('us'); P = a.page; await a.dismissGallery(); await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(800);
			await a.menuClickSub('Insert', 'Junction', 'project');
			await P.mouse.click(300, 250); await a.settle(600); await P.mouse.click(1250, 250); await a.settle(600);
			await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(300);
			await a.menuClickSub('Insert', 'Pipe', 'project');
			await P.mouse.click(300, 250); await a.settle(600); await P.mouse.click(1250, 250); await a.settle(900);
			await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(300);
			await P.mouse.click(300, 250); await a.settle(600);
			const before = await selIds(), n0 = (await stored()).nodes.length;
			await a.menuClickSub('Insert', lbl, 'project');
			await P.mouse.click(1000, 250); await a.settle(900);
			const after = await selIds(); await a.settle(1200); const st = await stored();
			ok(lbl + ': it was spliced into the pipe (an assembly joins the pipe)', st.nodes.length > n0 && (st.assemblies || []).length === 1, JSON.stringify([n0, st.nodes.map((n) => n.id), st.links.map((l) => l.id + ':' + l.type), st.assemblies]));
			ok(lbl + ' spliced into a pipe: nothing new is selected, the prior selection stays (' + before + ')', before !== '' && after === before, JSON.stringify([before, after]));
		}
		const pageReset = async () => { await P.evaluate(() => { localStorage.clear(); localStorage.setItem('lpn_hovercard', 'off'); }); await a.reload(); await a.answerTrainingPanel().catch(() => {}); await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } }); await a.dismissGallery(); await a.settle(900); P = a.page; };
		// Insert leaves a prior selection exactly as a plain Junction insert leaves it (Tom 2026-12-08, review 6): measured with a junction selected first.
		console.log('\n--- selection before an insert ---');
		const afterInsert = async (label, clicks) => {
			await pageReset();
			await a.menuClickSub('Insert', 'Junction', 'project');
			await P.mouse.click(300, 300); await a.settle(600); await P.mouse.click(300, 700); await a.settle(600);
			await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(300);
			await P.mouse.click(300, 300); await a.settle(600);   // the first junction is selected
			const was = await selectedNow();
			await a.menuClickSub('Insert', label, 'project');
			for (const q of clicks) { await P.mouse.click(q[0], q[1]); await a.settle(700); }
			await a.settle(300);
			const ids = await selIds();
			return { was, ids };
		};
		const plainSel = await afterInsert('Junction', [[900, 400]]);
		ok('a junction was selected before the insert (' + plainSel.was + ' marked)', plainSel.was > 0);
		for (const [label, clicks] of [['Well', [[900, 400]]], ['Pump+', [[900, 400]]], ['Valve+', [[900, 400]]], ['Well with tank', [[900, 400], [1000, 400], [1100, 600]]], ['Well with pressure tank', [[900, 400], [1000, 400], [1100, 600]]]]) {
			const r = await afterInsert(label, clicks);
			ok(label + ': inserting leaves the earlier selection exactly as a plain Junction insert does (' + JSON.stringify(plainSel.ids) + ')', r.ids === plainSel.ids, JSON.stringify(r));
		}
		// The Delete KEY on a tee spliced into a pipe: the whole assembly goes, the pipe is whole again (it used to cut the user's pipe).
		console.log('\n--- Delete key on a spliced tee ---');
		await a.newProject('us'); P = a.page; await a.dismissGallery(); await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(800);
		await a.menuClickSub('Insert', 'Junction', 'project');
		await P.mouse.click(300, 600); await a.settle(600); await P.mouse.click(900, 600); await a.settle(600);
		await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(300);
		await a.menuClickSub('Insert', 'Pipe', 'project');
		await P.mouse.click(300, 600); await a.settle(600); await P.mouse.click(900, 600); await a.settle(900);
		await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(300);
		const sp0 = await stored();
		await a.menuClickSub('Insert', 'Well with tank', 'project');
		await P.mouse.click(400, 300); await a.settle(700); await P.mouse.click(600, 600); await a.settle(700); await P.mouse.click(600, 800); await a.settle(900);
		await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await a.settle(500);
		const sp1 = await stored(), gs = (sp1.assemblies || []).filter((x) => x.kind === 'well')[0];
		ok('the Well\'s tee was spliced into the user\'s pipe', !!gs && !!gs.teeSplit && sp1.links.length > sp0.links.length, JSON.stringify(gs && gs.teeSplit));
		if (gs && gs.teeSplit) {
			const tp = sp1.nodes.filter((n) => n.id === gs.tee)[0];
			await P.mouse.click(300 + (tp.x - sp1.nodes.filter((n) => n.id === sp0.nodes[0].id)[0].x), 600); await a.settle(100);
			await P.keyboard.press('Escape'); await a.settle(200);
			await P.mouse.click(600, 600); await a.settle(800);
			const selIds = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_canvas [data-node].lpn-selected')).map((e) => e.getAttribute('data-node')).join());
			await P.keyboard.press('Delete'); await a.settle(1200);
			const sp2 = await stored();
			ok('Delete key on the spliced tee (selected: ' + selIds + '): the assembly is gone and the user\'s pipe is whole, both junctions stay', (sp2.assemblies || []).length === 0 && sp2.nodes.length === 2 && sp2.links.length === 1 && sp2.links[0].id === sp0.links[0].id, JSON.stringify([sp2.nodes.map((n) => n.id), sp2.links.map((l) => l.id)]));
		}
		ok('no uncaught page errors', a.errors.length === 0, a.errors.slice(0, 2).join(' | '));
	} finally { await browser.close(); env.stopServer(); }
	console.log('\n' + (failures ? failures + ' of ' + checks + ' FAILED' : 'ALL PASS (' + checks + ' checks)'));
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
