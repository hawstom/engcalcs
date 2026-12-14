// A PIPE'S CHECK VALVE IS DRAWN ON IT, IN A REAL CHROME. Run with:
//   node dev/lpn-spike/check-valve-symbol-browser-harness.js
//
// Task 870 (Maurizio, 2026-12-08): see on the map whether a pipe has a check valve. The symbol stands at the
// half-way point of the pipe's polyline, turned to the segment it lands on and pointing start node to end node;
// it follows the Check valve tick, a scenario's override of it, and a pipe drawn the other way; and it goes into
// the picture the Copy / Save as picture paths clone (the clone is the SVG the page draws, styles inlined).
//
// Copyright 2009 Thomas Gail Haws
// Licensed under GNU GPL v3.0 or later
'use strict';

const path = require('path');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_CV_SYMBOL_LOCKED';
const NAME = 'check-valve-symbol-browser-harness';

if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* no flock */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '280', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.error) { console.error(NAME + ': flock re-exec failed: ' + r.error.message); process.exit(1); }
		if (r.status === 75) {
			console.error(NAME + ': NOT RUN -- another session held ' + LOCK_FILE + ' for 280 s. Lock contention; re-run it alone.');
			process.exit(1);
		}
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
		const P = a.page;
		await P.route(/tile\.openstreetmap\.org|api\.mapbox\.com|nominatim/, (r) => r.abort());
		await a.goto('Looped-Network.php?ec_nolog=1');
		await P.evaluate(() => { localStorage.clear(); localStorage.setItem('lpn_hovercard', 'off'); });
		await a.reload(); await a.answerTrainingPanel().catch(() => {});
		await P.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
		await a.settle(1200);
		await P.setInputFiles('#lpn_project_file', path.join(REPO, 'dev', 'lpn-spike', 'well-test-net1.lwn'));
		await a.settle(2500);

		// A long pipe, found from the page: the pipe's own drawn polyline is the points of its line.
		const pick = await P.evaluate(() => {
			const lines = Array.from(document.querySelectorAll('#lpn_canvas polyline.lpn-link[data-link]'));
			let best = null;
			lines.forEach((ln) => {
				const pts = ln.getAttribute('points').trim().split(/\s+/).map((p) => p.split(',').map(Number));
				let len = 0; for (let i = 1; i < pts.length; i++) { len += Math.hypot(pts[i][0] - pts[i - 1][0], pts[i][1] - pts[i - 1][1]); }
				const b = ln.getBoundingClientRect();
				if (!best || len > best.len) { best = { id: ln.getAttribute('data-link'), len: len, n: pts.length, cx: b.left + b.width / 2, cy: b.top + b.height / 2 }; }
			});
			return best;
		});
		ok('the fixture draws pipes', !!pick, JSON.stringify(pick));

		// Where the pipe's middle is, in client pixels, and the direction of the segment there, start to end.
		const expect = (id) => P.evaluate((id) => {
			const ln = document.querySelector('#lpn_canvas polyline.lpn-link[data-link="' + id + '"]');
			const pts = ln.getAttribute('points').trim().split(/\s+/).map((p) => p.split(',').map(Number));
			let total = 0; for (let i = 1; i < pts.length; i++) { total += Math.hypot(pts[i][0] - pts[i - 1][0], pts[i][1] - pts[i - 1][1]); }
			let want = total / 2, x = 0, y = 0, ang = 0;
			for (let i = 1; i < pts.length; i++) {
				const d = Math.hypot(pts[i][0] - pts[i - 1][0], pts[i][1] - pts[i - 1][1]);
				if (want <= d || i === pts.length - 1) {
					const t = d ? want / d : 0;
					x = pts[i - 1][0] + (pts[i][0] - pts[i - 1][0]) * t; y = pts[i - 1][1] + (pts[i][1] - pts[i - 1][1]) * t;
					ang = Math.atan2(pts[i][1] - pts[i - 1][1], pts[i][0] - pts[i - 1][0]) * 180 / Math.PI; break;
				}
				want -= d;
			}
			const m = ln.getScreenCTM(), pt = ln.ownerSVGElement.createSVGPoint(); pt.x = x; pt.y = y;
			const c = pt.matrixTransform(m);
			return { x: c.x, y: c.y, ang: ang, bent: pts.length > 2 };
		}, id);
		// What the page drew: the symbol's centre (client px) and the screen direction of its tip (the body's apex minus its base).
		const drawn = (id) => P.evaluate((id) => {
			// A project held aside by a switch keeps its own layers in the page, hidden: only the drawn one counts.
			const g = Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="' + id + '"]')).filter((e) => e.getClientRects().length > 0 && getComputedStyle(e).display !== 'none')[0];
			if (!g) { return null; }
			const body = g.querySelector('.lpn-link-symbol-backdrop'), m = body.getScreenCTM(), svg = body.ownerSVGElement;
			const at = (x, y) => { const p = svg.createSVGPoint(); p.x = x; p.y = y; const q = p.matrixTransform(m); return { x: q.x, y: q.y }; };
			// The icon's own 24-unit frame: its centre is the place, its x axis is the direction, its width the box.
			const c = at(12, 12), tip = at(16, 12), base = at(3, 12), r = g.getBoundingClientRect(), l0 = at(0, 12), l1 = at(24, 12);
			return { x: c.x, y: c.y, ang: Math.atan2(tip.y - base.y, tip.x - base.x) * 180 / Math.PI, box: Math.hypot(l1.x - l0.x, l1.y - l0.y), w: r.width, h: r.height, fill: getComputedStyle(body).fill };
		}, id);
		const near = (u, v, tol) => Math.abs(((u - v + 540) % 360) - 180) < tol;
		const tick = async (on) => {
			await P.mouse.click(pick.cx, pick.cy); await a.settle(600);
			const st = await P.evaluate(() => Array.from(document.querySelectorAll('#lpn_popup_fields label')).filter((l) => /check valve/i.test(l.textContent)).map((l) => l.querySelector('input').checked));
			return st;
		};

		ok('before any tick, no check valve is drawn', (await drawn(pick.id)) === null);
		// Select the pipe by its own element, then tick Check valve through the popup.
		const selectAndTick = async (want) => {
			const pos = await P.evaluate((id) => {
				const ln = document.querySelector('#lpn_canvas polyline.lpn-link[data-link="' + id + '"]');
				const pts = ln.getAttribute('points').trim().split(/\s+/).map((p) => p.split(',').map(Number));
				const i = Math.floor((pts.length - 1) / 2), p = pts[i], q = pts[i + 1];
				// a point on the pipe a quarter of the way along its middle segment, away from the symbol
				const x = p[0] + (q[0] - p[0]) * 0.2, y = p[1] + (q[1] - p[1]) * 0.2;
				const sv = ln.ownerSVGElement, pt = sv.createSVGPoint(); pt.x = x; pt.y = y; const c = pt.matrixTransform(ln.getScreenCTM());
				return { x: c.x, y: c.y };
			}, pick.id);
			await P.mouse.click(pos.x, pos.y); await a.settle(700);
			const r = await P.evaluate((want) => {
				const l = Array.from(document.querySelectorAll('#lpn_popup_fields label')).filter((x) => /check valve/i.test(x.textContent))[0];
				if (!l) { return 'nolabel'; }
				const inp = l.querySelector('input');
				if (inp.checked !== want) { inp.click(); }
				return inp.checked;
			}, want);
			await a.settle(900);
			return r;
		};
		const t1 = await selectAndTick(true);
		ok('the Check valve tick is there and ticked', t1 === true, String(t1));
		await P.keyboard.press('Escape'); await a.settle(500);
		const e1 = await expect(pick.id), d1 = await drawn(pick.id);
		ok('a ticked pipe draws a check valve', !!d1, JSON.stringify(d1));
		ok('it stands at the middle of the pipe by length along the vertices (' + (e1.bent ? 'bent' : 'straight') + ' pipe)', d1 && Math.hypot(d1.x - e1.x, d1.y - e1.y) < 3, d1 && JSON.stringify([d1, e1]));
		ok('it points start node to end node along the local segment', d1 && near(d1.ang, e1.ang, 3), d1 && d1.ang.toFixed(1) + ' vs ' + e1.ang.toFixed(1));
		ok('it is a solid mark, in the map ink', d1 && d1.fill !== 'none' && d1.w > 4, d1 && d1.fill);

		// The picture paths (Copy, Save as picture, print) render the page's own SVG: the mark is in the picture. The same
		// small rectangle round the mark is rendered ticked and, below, unticked; the ink must differ.
		const crop = (c) => ({ x: c.x - 14, y: c.y - 14, w: 28, h: 28 });
		const pngOf = (c) => P.evaluate(async (at) => {
			const r = document.getElementById('lpn_canvas').getBoundingClientRect();
			const url = await EngCalcs.lpnRenderMapPng({ x: at.x - r.left, y: at.y - r.top, w: at.w, h: at.h });
			const img = new Image(); img.src = url; await img.decode();
			const cv = document.createElement('canvas'); cv.width = img.width; cv.height = img.height;
			const g = cv.getContext('2d'); g.drawImage(img, 0, 0);
			return Array.from(g.getImageData(0, 0, cv.width, cv.height).data);
		}, crop(c));
		const withCv = await pngOf(d1);

		// Untick: it goes.
		await selectAndTick(false); await P.keyboard.press('Escape'); await a.settle(600);
		ok('unticking Check valve removes the symbol', (await drawn(pick.id)) === null);
		const without = await pngOf(d1);
		let diff = 0; for (let i = 0; i < withCv.length; i += 4) { if (Math.abs(withCv[i] - without[i]) + Math.abs(withCv[i + 1] - without[i + 1]) > 60) { diff++; } }
		ok('the picture the page renders for Copy and Save carries the mark (pixels differ with and without it)', withCv.length === without.length && diff > 20, 'differing pixels ' + diff);

		// Retick, then set it Open through the Closed box path: status is one property, so ticking Closed clears CV.
		await selectAndTick(true); await P.keyboard.press('Escape'); await a.settle(500);
		ok('ticked again, it is back', !!(await drawn(pick.id)));

		// Zoom: the mark keeps its place on the pipe and its size keeps the drawing's proportion to the pipe's length.
		await P.mouse.move(700, 500); await P.keyboard.down('Control'); await P.mouse.wheel(0, -400); await P.keyboard.up('Control'); await a.settle(900);
		const e2 = await expect(pick.id), d2 = await drawn(pick.id);
		ok('after a zoom it is still at the pipe\'s middle and pointing the same way', d2 && Math.hypot(d2.x - e2.x, d2.y - e2.y) < 3 && near(d2.ang, e2.ang, 3), d2 && JSON.stringify([d2, e2]));
		ok('a zoom changes the size only as it does a pump or valve (symbolFactor()); place and direction held above', d2 && d1 && Math.abs(d2.w - d1.w) < 1.5, d2 && d1 && d1.w.toFixed(1) + ' -> ' + d2.w.toFixed(1));

		// The picture paths clone the page's SVG with styles inlined; the symbol must be in that clone, filled.
		const snip = await P.evaluate(() => {
			const g = document.querySelector('#lpn_canvas .lpn-link-symbol-checkvalve');
			return g ? { n: document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve').length, color: getComputedStyle(g).color, linkSymbolLayer: !!g.closest('.lpn-symbols') } : null;
		});
		ok('the symbol lives in the symbol layer with the pumps and valves, so every picture path that clones the map carries it', !!snip && snip.linkSymbolLayer && snip.color !== '', JSON.stringify(snip));

		// The mark is no obstacle to a click on the pipe elsewhere, and a press on the mark itself still reaches the pipe.
		const hit = await P.evaluate((id) => { const g = document.querySelector('#lpn_canvas .lpn-link-symbol-checkvalve'); return getComputedStyle(g).pointerEvents; }, pick.id);
		ok('the mark takes no press of its own (the pipe under it does)', hit === 'none', hit);

		// ---- A BENT PIPE, A REVERSED ONE, AND A SCENARIO'S OWN CHECK VALVE (fixtures written from the shipped one) ----
		const fs = require('fs'), os = require('os');
		const base = JSON.parse(fs.readFileSync(path.join(REPO, 'dev', 'lpn-spike', 'well-test-net1.lwn'), 'utf8'));
		const fixture = (name, edit) => {
			const d = JSON.parse(JSON.stringify(base)); edit(d); d.project = Object.assign({}, d.project, { docId: 'cvfix' + name + process.pid, name: 'CV ' + name });
			const f = path.join(os.tmpdir(), 'cv-fixture-' + process.pid + '-' + name + '.lwn');
			fs.writeFileSync(f, JSON.stringify(d)); return f;
		};
		const pipeOf = (d) => d.links.find((l) => String(l.id) === '111');
		const load = async (f) => { await P.setInputFiles('#lpn_project_file', f); await a.settle(2500); await P.keyboard.press('Escape'); await a.settle(300); };
		const made = [];
		try {
			// 1. Bent: legs of 15, 30 and about 33 units, so the length-midpoint is mid-run on the second segment, not the first.
			const bent = fixture('bent', (d) => { const l = pipeOf(d); l._status = 'cv'; l.verts = [{ x: 30, y: 55 }, { x: 60, y: 55 }]; });
			made.push(bent); await load(bent);
			const eb = await expect('111'), db = await drawn('111');
			ok('a bent pipe: the mark is at the length-midpoint, which is on the second segment, not the first', !!db && eb.bent && Math.hypot(db.x - eb.x, db.y - eb.y) < 3 && Math.abs(eb.ang - 90) > 10, db && JSON.stringify([db, eb]));
			ok('a bent pipe: the mark points along the segment it lands on, start to end', !!db && near(db.ang, eb.ang, 3), db && db.ang.toFixed(1) + ' vs ' + eb.ang.toFixed(1));

			// 2. Reversed: the same straight pipe with its two end nodes swapped in the document, as Reverse will leave it.
			const fwd = fixture('fwd', (d) => { pipeOf(d)._status = 'cv'; });
			const rev = fixture('rev', (d) => { const l = pipeOf(d); l._status = 'cv'; const t = l.from; l.from = l.to; l.to = t; });
			made.push(fwd, rev); await load(fwd);
			const df = await drawn('111'); await load(rev);
			const dr = await drawn('111'), er = await expect('111');
			ok('a pipe with its ends swapped redraws its mark pointing the other way', !!df && !!dr && near(Math.abs(dr.ang - df.ang), 180, 3) && near(dr.ang, er.ang, 3), df && dr && df.ang.toFixed(1) + ' -> ' + dr.ang.toFixed(1));
			ok('and at the same place on the pipe', !!df && !!dr && Math.hypot(df.x - dr.x, df.y - dr.y) < 3);

			// 3. A scenario's own check valve: Base is open, "Peak" overrides the status to CV; the mark follows the switch.
			const scn = fixture('scn', (d) => { d.scenarios.push({ id: 's1', name: 'Peak', overrides: { 'l:111': { status: 'cv' } } }); });
			made.push(scn); await load(scn);
			const openScn = async (name) => {
				await P.click('#lpn_scenario_btn'); await P.waitForSelector('#lpn_menu_popup', { state: 'visible' });
				await P.evaluate((n) => { const r = Array.from(document.querySelectorAll('#lpn_menu_list button.lpn-menu-row, #lpn_menu_list2 button.lpn-menu-row')).find((b) => b.textContent.indexOf(n) >= 0); if (r) { r.dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })); } }, name);
				await a.settle(1200);
			};
			ok('Base has no check valve drawn', (await drawn('111')) === null);
			await openScn('Peak');
			ok('switching to the scenario that sets CV draws the mark', !!(await drawn('111')));
			await openScn('Base');
			ok('switching back to Base removes it', (await drawn('111')) === null);
			await openScn('Peak');
			ok('and forward again it returns', !!(await drawn('111')));

			// 4. Colour by value: the mark takes its pipe's colour (the pump's and valve's rule), and follows a rename.
			const col = fixture('col', (d) => { pipeOf(d)._status = 'cv'; d.settings.colorLinkField = 'diameter'; });
			made.push(col); await load(col);
			const cols = await P.evaluate(() => {
				const g = Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="111"]')).filter((e) => e.getClientRects().length > 0)[0];
				const ln = Array.from(document.querySelectorAll('#lpn_canvas polyline.lpn-link[data-link="111"]')).filter((e) => e.getClientRects().length > 0)[0];
				if (!g || !ln) { return null; }
				return { mark: getComputedStyle(g.querySelector('svg')).color, pipe: getComputedStyle(ln).stroke, ink: getComputedStyle(g).color };
			});
			ok('coloured by value, the mark takes the pipe\'s colour, not the plain ink', !!cols && cols.mark === cols.pipe && cols.mark !== cols.ink, JSON.stringify(cols));
			// Rename the pipe through its Properties box: the mark is tagged with the new id and still drawn.
			await load(fwd);
			const pos = await P.evaluate(() => {
				const ln = Array.from(document.querySelectorAll('#lpn_canvas polyline.lpn-link[data-link="111"]')).filter((e) => e.getClientRects().length > 0)[0];
				const pts = ln.getAttribute('points').trim().split(/\s+/).map((q) => q.split(',').map(Number));
				const x = pts[0][0] + (pts[1][0] - pts[0][0]) * 0.2, y = pts[0][1] + (pts[1][1] - pts[0][1]) * 0.2;
				const pt = ln.ownerSVGElement.createSVGPoint(); pt.x = x; pt.y = y; const c = pt.matrixTransform(ln.getScreenCTM());
				return { x: c.x, y: c.y };
			});
			await P.mouse.click(pos.x, pos.y); await a.settle(700);
			const renamed = await P.evaluate(() => {
				const inp = document.querySelector('#lpn_popup_title input[type="text"]');
				if (!inp) { return 'noinput'; }
				inp.value = 'CV9'; inp.dispatchEvent(new Event('change', { bubbles: true })); inp.blur();
				return 'ok';
			});
			await a.settle(900); await P.keyboard.press('Escape'); await a.settle(400);
			const after = await P.evaluate(() => ({
				oldTag: Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="111"]')).filter((e) => e.getClientRects().length > 0).length,
				newTag: Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="CV9"]')).filter((e) => e.getClientRects().length > 0).length,
				pipe: document.querySelectorAll('#lpn_canvas polyline.lpn-link[data-link="CV9"]').length
			}));
			ok('renaming the pipe: the mark is tagged with the new name and the old tag is gone', renamed === 'ok' && after.pipe > 0 && after.newTag === 1 && after.oldTag === 0, JSON.stringify([renamed, after]));
			const dren = await drawn('CV9'), eren = await expect('CV9');
			ok('and it still stands at the middle, pointing along the pipe', !!dren && Math.hypot(dren.x - eren.x, dren.y - eren.y) < 3 && near(dren.ang, eren.ang, 3));

			// 5. Recalculate off: ticking Check valve runs no network label pass, yet the pipe's own label must not lie on the new mark.
			const norun = fixture('norun', (d) => { d.settings.autoRun = false; });
			made.push(norun); await load(norun);
			ok('this fixture starts with no mark', (await drawn('111')) === null);
			await selectAndTick(true); await P.keyboard.press('Escape'); await a.settle(700);
			const lap = await P.evaluate(() => {
				const vis = (e) => e.getClientRects().length > 0 && getComputedStyle(e).display !== 'none';
				const g = Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="111"]')).filter(vis)[0];
				const txt = Array.from(document.querySelectorAll('#lpn_canvas text[data-linklbl="111"]')).filter(vis);
				if (!g) { return { mark: false }; }
				const m = g.getBoundingClientRect();
				return { mark: true, labels: txt.length, overlaps: txt.filter((t) => { const r = t.getBoundingClientRect(); return r.left < m.right && r.right > m.left && r.top < m.bottom && r.bottom > m.top; }).length };
			});
			ok('Recalculate off: the pipe\'s own label does not sit on the new mark', lap.mark && lap.labels > 0 && lap.overlaps === 0, JSON.stringify(lap));

			// 6. THE SIZE OF A VALVE (Perry: nine to eleven pixels was too small): same box as the valve symbol at the same zoom.
			const valves = path.join(REPO, 'examples', 'Valves.lwn');
			const vfx = (() => { const d = JSON.parse(fs.readFileSync(valves, 'utf8')); const pp = d.links.find((l) => l.type === 'pipe'); pp._status = 'cv'; d.project = Object.assign({}, d.project, { docId: 'cvfixvalves' + process.pid, name: 'CV valves' }); const f = path.join(os.tmpdir(), 'cv-fixture-' + process.pid + '-valves.lwn'); fs.writeFileSync(f, JSON.stringify(d)); made.push(f); return { f, id: String(pp.id) }; })();
			await load(vfx.f);
			const sizes = await P.evaluate((id) => {
				const vis = (e) => e.getClientRects().length > 0 && getComputedStyle(e).display !== 'none';
				const boxOf = (g) => { const b = g.querySelector('.lpn-link-symbol-backdrop'), m = b.getScreenCTM(), sv = b.ownerSVGElement; const q = (x) => { const p = sv.createSVGPoint(); p.x = x; p.y = 12; return p.matrixTransform(m); }; const a = q(0), z = q(24); return Math.hypot(z.x - a.x, z.y - a.y); };
				const v = Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-valve')).filter(vis)[0];
				const c = Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="' + id + '"]')).filter(vis)[0];
				return v && c ? { valve: boxOf(v), cv: boxOf(c) } : null;
			}, vfx.id);
			ok('the check valve is drawn in the valve symbol\'s own box (within 10%), at the same zoom', !!sizes && Math.abs(sizes.cv - sizes.valve) <= 0.1 * sizes.valve && sizes.cv > 12, JSON.stringify(sizes));

			// 7. A FLOW ARROW NEVER STANDS IN THE MARK: the shipped Community well tank's CV-1, once solved.
			await load(path.join(REPO, 'examples', 'Community-well-tank.lwn'));
			await a.settle(2500);
			const clash = await P.evaluate(() => {
				const vis = (e) => e.getClientRects().length > 0 && getComputedStyle(e).display !== 'none';
				const g = Array.from(document.querySelectorAll('#lpn_canvas .lpn-link-symbol-checkvalve[data-symbol-link="CV-1"]')).filter(vis)[0];
				if (!g) { return null; }
				const m = g.getBoundingClientRect(), arrows = Array.from(document.querySelectorAll('#lpn_canvas .lpn-arrow[data-link="CV-1"]')).filter(vis);
				const hit = arrows.filter((e) => { const r = e.getBoundingClientRect(); return r.left < m.right && r.right > m.left && r.top < m.bottom && r.bottom > m.top; });
				const others = Array.from(document.querySelectorAll('#lpn_canvas .lpn-arrow')).filter(vis).length;
				return { arrows: arrows.length, hit: hit.length, otherArrowsOnMap: others };
			});
			ok('on CV-1 of the Community well tank no flow arrow stands in the check valve mark (and the map still draws arrows)', !!clash && clash.hit === 0 && clash.otherArrowsOnMap > 0, JSON.stringify(clash));

			// 8. A VERTEX NEVER UNDER THE MARK: two equal runs, so the length-midpoint is exactly the vertex.
			const vtx = fixture('vtx', (d) => { const l = pipeOf(d); l._status = 'cv'; l.verts = [{ x: 40, y: 55 }]; });
			made.push(vtx); await load(vtx);
			const vd = await drawn('111');
			const vpos = await P.evaluate(() => {
				const ln = Array.from(document.querySelectorAll('#lpn_canvas polyline.lpn-link[data-link="111"]')).filter((e) => e.getClientRects().length > 0)[0];
				const pts = ln.getAttribute('points').trim().split(/\s+/).map((q) => q.split(',').map(Number));
				const pt = ln.ownerSVGElement.createSVGPoint(); pt.x = pts[1][0]; pt.y = pts[1][1]; const c = pt.matrixTransform(ln.getScreenCTM());
				return { x: c.x, y: c.y, n: pts.length };
			});
			const half = vd ? vd.box / 2 : 0;
			ok('a bend at the length-midpoint: the mark slides to one run, clear of the vertex by its half-length', !!vd && vpos.n === 3 && Math.hypot(vd.x - vpos.x, vd.y - vpos.y) >= half * 0.95, vd && JSON.stringify({ gap: Math.hypot(vd.x - vpos.x, vd.y - vpos.y), half: half }));
		} finally { made.forEach((f) => { try { fs.unlinkSync(f); } catch (e) { /* gone */ } }); }
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log('\n' + (failures ? 'FAILED: ' + failures + ' of ' + checks : 'ALL PASS: ' + checks + ' checks'));
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
