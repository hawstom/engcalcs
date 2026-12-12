// **REVERSE DIRECTION** (Task 871; Maurizio, 2026-12-08). In real Chromium on Net1, with two bends given to
// pipes 11 and 12: select pipes 11 and 12, Edit > Reverse direction; From and To trade places, the bends are
// read the other way, a run gives the same head at every junction and the arrows point where the water goes,
// and ONE Undo gives the project back byte for byte. Then the pump too, from the map's right-click menu, and
// the .inp that the project exports. Edit > Reverse direction is greyed with nothing selected.
//
//   node dev/lpn-spike/reverse-direction-browser-harness.js   (takes the browser lock itself)
'use strict';
const path = require('path');
const fs = require('fs');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_REVERSE_BROWSER_LOCKED';
const NAME = 'reverse-direction-browser-harness';

if (process.env[LOCK_ENV] !== '1') {
	let hasFlock = false;
	try { execFileSync('which', ['flock'], { stdio: 'ignore' }); hasFlock = true; } catch (e) { /* no flock */ }
	if (hasFlock) {
		const r = spawnSync('flock', ['-E', '75', '-w', '280', LOCK_FILE, process.execPath, __filename], {
			stdio: 'inherit', env: Object.assign({}, process.env, { [LOCK_ENV]: '1' })
		});
		if (r.error) { console.error(NAME + ': flock re-exec failed: ' + r.error.message); process.exit(1); }
		if (r.status === 75) { console.error(NAME + ': NOT RUN -- browser lock held 280 s.'); process.exit(1); }
		process.exit(r.status === null ? 1 : r.status);
	}
}


let checks = 0, failures = 0;
function ok(label, cond, detail) {
	checks++;
	if (!cond) { failures++; }
	console.log((cond ? '  ok   ' : '  FAIL ') + label + (detail === undefined ? '' : '   ' + detail));
}
const clickRow = (P, sel, text) => P.evaluate(([q, t]) => {
	const r = Array.from(document.querySelectorAll(q)).find((b) => b.textContent.replace(/[▸\s]+$/, '').trim().indexOf(t) >= 0);
	if (r) { r.dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })); }
	return !!r;
}, [sel, text]);

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error('no Chromium; SKIPPING'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		const d = JSON.parse(fs.readFileSync(path.join(REPO, 'dev', 'water-network-examples', 'Net1.lwn'), 'utf8'));
		const byId = (arr, id) => arr.filter((x) => x.id === id)[0];
		byId(d.links, '11').verts = [{ x: 35, y: 75 }, { x: 40, y: 80 }];
		byId(d.links, '12').verts = [{ x: 55, y: 60 }];
		let a, page;
		const load = async (doc) => {
			if (a) { await a.page.close().catch(() => {}); }
			a = await Session.open(browser, 'C', { serviceWorkers: 'block' });
			page = a.page;
			await page.route(/tile\.openstreetmap\.org|api\.mapbox\.com/, (route) => route.abort());
			await a.goto('Looped-Network.php?ec_nolog=1');
			await page.evaluate((txt) => { localStorage.clear(); localStorage.setItem('lpn_project_hover', txt); }, JSON.stringify(doc));
			await a.reload();
			await a.answerTrainingPanel().catch(() => {});
			await page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } delete window.lpnDialogAnswerer; });
			await a.settle(2500);
			await a.toolbarClick(await a.lang('lpn_pane_toggle'));
			await a.settle(500);
		};
		await load(d);

		const REV = (await a.lang('lpn_edit_reverse')).trim();
		// The ID counters gain unused keys the first time the page saves after loading (nextId M, S, W): not a thing this command touches.
		const saved = async () => { await a.settle(1300); return page.evaluate(() => { const o = JSON.parse(localStorage.getItem('lpn_project_hover')); delete o.nextId; if (o.doc) { delete o.doc.nextId; } return JSON.stringify(o); }); };
		const firstDiff = (x, y) => { let i = 0; while (i < x.length && x[i] === y[i]) { i++; } return i + ': ' + x.slice(Math.max(0, i - 60), i + 80) + ' || ' + y.slice(Math.max(0, i - 60), i + 80); };
		const saved2 = async () => { await a.settle(1300); return page.evaluate(() => localStorage.getItem('lpn_project_hover')); };
		const links2 = (o) => o.links || (o.doc || {}).links;
		const links = (txt) => JSON.parse(txt).links || (JSON.parse(txt).doc || {}).links;
		const pointOf = (group, id) => page.evaluate(([g, i]) => {
			const els = Array.from(document.querySelectorAll('#lpn_canvas [data-' + g + '="' + i + '"]'));
			for (const el of els) {
				if (g === 'link' && el.getTotalLength && el.getScreenCTM) {
					const L = el.getTotalLength(), p = el.getPointAtLength(L / 2), m = el.getScreenCTM();
					return { x: m.a * p.x + m.c * p.y + m.e, y: m.b * p.x + m.d * p.y + m.f };
				}
				const r = el.getBoundingClientRect();
				if (r.width > 0) { return { x: r.left + r.width / 2, y: r.top + r.height / 2 }; }
			}
			return null;
		}, [group, id]);
		const closePopup = async () => { const open = await page.evaluate(() => { const p = document.getElementById('lpn_popup'); return !!p && getComputedStyle(p).display !== 'none'; }); if (open) { await page.click('#lpn_popup_close'); await a.settle(300); } };
		const clickAt = async (group, id, shift) => {
			await closePopup();
			const p = await pointOf(group, id);
			if (shift) { await page.keyboard.down('Shift'); }
			await page.mouse.click(p.x, p.y);
			if (shift) { await page.keyboard.up('Shift'); }
			await a.settle(500);
		};
		const clearSel = async () => { await closePopup(); await page.keyboard.press('Escape'); await a.settle(300); await page.keyboard.press('Escape'); await a.settle(300); };
		const arrowAngle = (id) => page.evaluate((i) => {
			const out = Array.from(document.querySelectorAll('#lpn_canvas path.lpn-arrow[data-link="' + i + '"]')).filter((e) => e.style.display !== 'none').map((el) => {
				const m = /rotate\(([-\d.e]+)\)/.exec(el.getAttribute('transform'));
				return m ? Math.round(((+m[1] % 360) + 360) % 360) : null;
			});
			return out.length ? out.sort((x, y) => x - y).join(',') : null;
		}, id);
		const heads = async () => {
			await page.click('#lpn_pane_tab_junctions'); await a.settle(700);
			return page.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_junctions td.lpn-pane-col-head')).map((t) => t._lpnPaneId + '=' + t.textContent.trim()).sort().join(' '));
		};
		const editRow = () => page.evaluate((l) => {
			const btn = Array.from(document.querySelectorAll('#lpn_menu_list button.lpn-menu-row')).find((b) => b.textContent.trim() === l);
			return btn ? { off: btn.disabled || btn.getAttribute('aria-disabled') === 'true' } : null;
		}, REV);
		const openEdit = async () => { await page.click('#lpn_menu_edit'); await page.waitForSelector('#lpn_menu_popup', { state: 'visible' }); };
		const reverseFromMenu = async () => { await openEdit(); await clickRow(page, '#lpn_menu_list button.lpn-menu-row', REV); await a.settle(1500); };
		async function exportInp() {
			let dl = null;
			const w = page.waitForEvent('download', { timeout: 8000 }).then((x) => { dl = x; }, () => {});
			await page.click('#lpn_menu_file');
			await page.waitForSelector('#lpn_menu_popup', { state: 'visible' });
			await clickRow(page, '#lpn_menu_list button.lpn-menu-row', (await a.lang('lpn_file_export_menu')).trim());
			await page.waitForSelector('#lpn_menu_list2 button.lpn-menu-row', { state: 'attached' });
			const item = (await a.lang('lpn_file_export_item_inp')).trim();
			if (!(await clickRow(page, '#lpn_menu_list2 button.lpn-menu-row', item))) {
				const groups = await page.$$eval('#lpn_menu_list2 button.lpn-menu-row', (els) => els.filter((e) => e.querySelector('.lpn-menu-arrow')).map((e) => e.textContent.replace(/[▸\s]+$/, '').trim()));
				for (const g of groups) {
					await clickRow(page, '#lpn_menu_list2 button.lpn-menu-row', g);
					await page.waitForSelector('#lpn_menu_list3 button.lpn-menu-row', { state: 'attached' });
					if (await clickRow(page, '#lpn_menu_list3 button.lpn-menu-row', item)) { break; }
				}
			}
			await a.settle(500);
			const asked = await a.dialog();
			if (asked) { await a.dialogClick(asked.buttons[0]); }
			await w; await a.settle(500);
			const dlg = await a.dialog();
			if (dlg) { await a.dialogClick((await a.lang('lpn_dialog_ok')).trim()); }
			return dl ? fs.readFileSync(await dl.path(), 'utf8') : '';
		}
		const section = (inp, name) => (inp.split('[' + name + ']')[1] || '').split('[')[0];
		const pipeLine = (inp, id) => (section(inp, 'PIPES').split('\n').find((l) => l.trim().split(/\s+/)[0] === id) || '').trim().split(/\s+/).slice(0, 3).join(' ');
		const vertLines = (inp, id) => section(inp, 'VERTICES').split('\n').filter((l) => l.trim().split(/\s+/)[0] === id).map((l) => l.trim().split(/\s+/).slice(1).join(' '));

		// 0. Nothing selected: the row is there and greyed.
		await openEdit();
		const row0 = await editRow();
		await page.keyboard.press('Escape');
		ok('Edit > Reverse direction is present and greyed with nothing selected', row0 && row0.off === true, JSON.stringify(row0));
		await page.mouse.click(5, 5); await a.settle(300);

		const before = await saved();
		const lBefore = links(before);
		ok('start: pipe 11 runs 11 to 12 with two bends', byId(lBefore, '11').from === '11' && byId(lBefore, '11').to === '12' && byId(lBefore, '11').verts.length === 2);
		const headsBefore = await heads();
		const angle11 = await arrowAngle('11'), angle12 = await arrowAngle('12');
		ok('start: the arrows are drawn', angle11 !== null && angle12 !== null, angle11 + ' ' + angle12);
		const inp0 = await exportInp();

		// 1. Two pipes, from the Edit menu.
		await clickAt('link', '11'); await clickAt('link', '12', true);
		await openEdit();
		const row1 = await editRow();
		ok('with pipes selected the row is enabled', row1 && row1.off === false, JSON.stringify(row1));
		await page.keyboard.press('Escape');
		await reverseFromMenu();
		const notice1 = await a.notice();
		ok('the status bar says how many were reversed', /Links reversed: 2./.test(notice1), notice1);
		const after = await saved();
		const lAfter = links(after);
		const p11 = byId(lAfter, '11'), p12 = byId(lAfter, '12');
		ok('pipe 11: From and To swapped', p11.from === '12' && p11.to === '11', p11.from + '>' + p11.to);
		ok('pipe 12: From and To swapped', p12.from === '13' && p12.to === '12', p12.from + '>' + p12.to);
		ok('pipe 11: the two bends are read the other way', JSON.stringify(p11.verts) === JSON.stringify(byId(lBefore, '11').verts.slice().reverse()), JSON.stringify(p11.verts));
		ok('pipe 12: one bend, unchanged', JSON.stringify(p12.verts) === JSON.stringify(byId(lBefore, '12').verts));
		ok('pipe 10, not selected, did not change', JSON.stringify(byId(lAfter, '10')) === JSON.stringify(byId(lBefore, '10')));
		ok('every head is the same after the run', (await heads()) === headsBefore, headsBefore.slice(0, 80) + ' / ' + (await heads()).slice(0, 80));
		ok('the arrows still point where the water goes', (await arrowAngle('11')) === angle11 && (await arrowAngle('12')) === angle12, [await arrowAngle('11'), angle11, await arrowAngle('12'), angle12].join(' '));
		const inp1 = await exportInp();
		ok('.inp: pipe 11 is written 12 to 11', pipeLine(inp1, '11') === '11 12 11', pipeLine(inp1, '11') + ' (was ' + pipeLine(inp0, '11') + ')');
		ok('.inp: pipe 12 is written 13 to 12', pipeLine(inp1, '12') === '12 13 12', pipeLine(inp1, '12'));
		const v0 = vertLines(inp0, '11'), v1 = vertLines(inp1, '11');
		ok('.inp: pipe 11 bends are listed in the reverse order', v0.length === 2 && v1.length === 2 && v1[0] === v0[1] && v1[1] === v0[0], JSON.stringify([v0, v1]));

		// 2. One Undo gives it back.
		await clearSel();
		await page.keyboard.press('Control+z'); await a.settle(1500);
		const s2 = await saved();
		ok('one Undo restores the project byte for byte', s2 === before, s2 === before ? '' : firstDiff(before, s2));
		const inp2 = await exportInp();
		ok('...and the .inp is the same as at the start', inp2 === inp0);

		// 3. Pump 9 and pipe 11, from the map's right-click menu.
		await clearSel();
		await clickAt('link', '9'); await clickAt('link', '11', true);
		const pt = await pointOf('link', '11');
		await closePopup();
		await page.mouse.move(pt.x, pt.y); await page.mouse.click(pt.x, pt.y, { button: 'right' }); await a.settle(500);
		const menuHas = await page.$$eval('.lpn-pane-ctxmenu button', (bs, l) => bs.filter((b) => b.textContent.trim() === l && b.getAttribute('aria-disabled') !== 'true').length, REV);
		ok('the right-click menu offers Reverse direction, enabled', menuHas === 1, String(menuHas));
		await page.$$eval('.lpn-pane-ctxmenu button', (bs, l) => bs.filter((b) => b.textContent.trim() === l)[0].dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 })), REV);
		await a.settle(1500);
		const notice3 = await a.notice();
		ok('the status bar says 2 reversed', /Links reversed: 2./.test(notice3), notice3);
		const l3 = links(await saved());
		ok('pump 9 now runs 10 to 9; pipe 11 runs 12 to 11', byId(l3, '9').from === '10' && byId(l3, '9').to === '9' && byId(l3, '11').from === '12', byId(l3, '9').from + '>' + byId(l3, '9').to);
		const inp3 = await exportInp();
		ok('.inp: the pump is written 10 to 9', /^\s*9\s+10\s+9\b/m.test(section(inp3, 'PUMPS')), section(inp3, 'PUMPS').trim().split('\n')[0]);
		ok('no page error', a.errors.length === 0, JSON.stringify(a.errors).slice(0, 300));
		await clearSel();
		await page.keyboard.press('Control+z'); await a.settle(1500);
		const s4 = await saved();
		ok('one Undo restores the project after the right-click reverse too', s4 === before, s4 === before ? '' : firstDiff(before, s4));

		// 4. An extended period run: every stored time step follows the reversal, so the time slider never draws an arrow against the drawing.
		await load(d);
		await a.settle(500);
		await page.evaluate(() => { EngCalcs.lpnTimeRunNow(); });
		await a.waitFor(() => page.evaluate(() => EngCalcs.lpnTimeRunState().frames > 1), 'EPS frames', 120000);
		const goTo = async (t) => { await page.evaluate((s) => EngCalcs.lpnTimeGoTo(s), t); await a.settle(700); };
		const anglesAt = async (t) => { await goTo(t); return { l10: await arrowAngle('10'), l11: await arrowAngle('11'), l12: await arrowAngle('12') }; };
		const T1 = 7200, T2 = 43200;
		const e1 = await anglesAt(T1), e2 = await anglesAt(T2);
		ok('EPS: arrows are drawn at two other times', e1.l11 !== null && e2.l11 !== null, JSON.stringify([e1, e2]));
		// The mechanism itself: negating one link's stored frames turns its arrow at every time and leaves the others alone.
		await page.evaluate(() => EngCalcs.lpnTimeNegateLinks(['10']));
		const n1 = await anglesAt(T1), n2 = await anglesAt(T2);
		ok('EPS: negating pipe 10 turns its arrow at both times and leaves pipe 11 alone', n1.l10 !== e1.l10 && n2.l10 !== e2.l10 && n1.l11 === e1.l11 && n2.l11 === e2.l11, JSON.stringify([n1, n2]));
		await page.evaluate(() => EngCalcs.lpnTimeNegateLinks(['10']));
		ok('EPS: negating again puts it back', JSON.stringify(await anglesAt(T1)) === JSON.stringify(e1));
		// A reverse after the run: a fresh run (or the kept frames) agree with the water as it was.
		await clickAt('link', '11'); await clickAt('link', '12', true);
		await reverseFromMenu();
		await a.waitFor(() => page.evaluate(() => EngCalcs.lpnTimeRunState().frames > 1), 'EPS frames again', 120000);
		await a.settle(1500);
		const f1 = await anglesAt(T1), f2 = await anglesAt(T2);
		ok('EPS: after the reverse the arrows at both times still point where the water goes', f1.l11 === e1.l11 && f1.l12 === e1.l12 && f2.l11 === e2.l11 && f2.l12 === e2.l12, JSON.stringify([e1, f1, e2, f2]));

		// 5. A reverse made while a scenario is open changes Base, exactly as typing From in the Tables does, and adds no override.
		const dS = JSON.parse(JSON.stringify(d));
		dS.scenarios.push({ id: 'sA', name: 'Scn A', overrides: {} });
		dS.project = Object.assign({}, dS.project, { activeScenario: 'sA' });
		await load(dS);
		const sBefore = JSON.parse(await page.evaluate(() => localStorage.getItem('lpn_project_hover')));
		await clickAt('link', '11');
		await reverseFromMenu();
		const sAfter = JSON.parse(await saved2());
		const sc = (o) => (o.scenarios || (o.doc && o.doc.scenarios) || []).filter((x) => x.id === 'sA')[0];
		ok('scenario: the open scenario is still Scn A', (sAfter.project || {}).activeScenario === 'sA', JSON.stringify(sAfter.project));
		ok('scenario: pipe 11 is reversed in the stored (Base) pipe', byId(links2(sAfter), '11').from === '12' && byId(links2(sAfter), '11').to === '11');
		ok('scenario: no override was created', JSON.stringify(sc(sAfter).overrides) === JSON.stringify(sc(sBefore).overrides) && !Object.keys(sc(sAfter).overrides || {}).length, JSON.stringify(sc(sAfter).overrides));
		ok('scenario: the status bar says it', /Links reversed: 1\./.test(await a.notice()), await a.notice());
		await a.settle(1500);
		ok('scenario: it still runs (heads are shown)', (await heads()).split(' ').length >= 8 && !/NaN|undefined/.test(await heads()), (await heads()).slice(0, 60));

		// 6. Recalculate off: the results on screen are a snapshot, and a reverse (and its Undo and Redo) keeps every arrow where the water went, with no new run.
		const dR = JSON.parse(JSON.stringify(d));
		dR.settings.autoRun = false;
		await load(dR);
		await page.evaluate(() => { EngCalcs.lpnTimeRunNow(); });
		await a.waitFor(() => page.evaluate(() => EngCalcs.lpnTimeRunState().frames > 1), 'EPS frames (Recalculate off)', 120000);
		const r1 = await anglesAt(T1), r2 = await anglesAt(T2);
		await goTo(T1);
		await clickAt('link', '11'); await clickAt('link', '12', true);
		await reverseFromMenu();
		const still = await page.evaluate(() => EngCalcs.lpnTimeRunState().frames);
		const g1 = await anglesAt(T1), g2 = await anglesAt(T2);
		ok('Recalculate off: the frames are kept, not re-run', still > 1, String(still));
		ok('Recalculate off: after the reverse the arrows at the time on screen and another still point with the water', g1.l11 === r1.l11 && g1.l12 === r1.l12 && g2.l11 === r2.l11 && g2.l12 === r2.l12, JSON.stringify([r1, g1, r2, g2]));
		ok('Recalculate off: pipe 11 is reversed', byId(links2(JSON.parse(await saved2())), '11').from === '12');
		await goTo(T1);
		await clearSel();
		await page.keyboard.press('Control+z'); await a.settle(1200);
		const u1 = await anglesAt(T1), u2 = await anglesAt(T2);
		ok('Recalculate off: Undo puts pipe 11 back', byId(links2(JSON.parse(await saved2())), '11').from === '11');
		ok('Recalculate off: after Undo the arrows match the state before the reverse', u1.l11 === r1.l11 && u1.l12 === r1.l12 && u2.l11 === r2.l11 && u2.l12 === r2.l12, JSON.stringify([r1, u1, r2, u2]));
		await page.keyboard.press('Control+y'); await a.settle(1200);
		const y1 = await anglesAt(T1), y2 = await anglesAt(T2);
		ok('Recalculate off: Redo reverses pipe 11 again', byId(links2(JSON.parse(await saved2())), '11').from === '12');
		ok('Recalculate off: after Redo the arrows still match', y1.l11 === r1.l11 && y1.l12 === r1.l12 && y2.l11 === r2.l11 && y2.l12 === r2.l12, JSON.stringify([r1, y1, r2, y2]));

		// 7. A meter exactly in the middle of a pipe, and one with no station, keep lumping at the same junction.
		const dM = JSON.parse(JSON.stringify(d));
		dM.customers = [{ id: 'M1', count: 1, link: '11', t: 0.5, x: 40, y: 75, demand: 120 }, { id: 'M2', count: 1, link: '12', x: 55, y: 60, demand: 90 }];
		await load(dM);
		const hM = await heads();
		await clickAt('link', '11'); await clickAt('link', '12', true);
		await reverseFromMenu();
		await a.settle(1500);
		ok('meters: the heads are the same after the reverse (demand lumps at the same junctions)', (await heads()) === hM, hM.slice(0, 60) + ' / ' + (await heads()).slice(0, 60));
		await clearSel();
		await page.keyboard.press('Control+z'); await a.settle(1200);
		ok('meters: and the same after Undo', (await heads()) === hM);

		// 8. A check valve reversed passes flow the other way, and the status bar says so.
		const dC = JSON.parse(JSON.stringify(d));
		byId(dC.links, '21')._status = 'cv';
		await load(dC);
		await clickAt('link', '21');
		await reverseFromMenu();
		const nC = await a.notice();
		ok('check valve: the status bar adds the note', /Links reversed: 1\. Check valves now pass flow the other way: 1\./.test(nC), nC);
		ok('no page error (EPS and scenario)', a.errors.length === 0, JSON.stringify(a.errors).slice(0, 300));
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log('reverse-direction-browser-harness: ' + (failures ? failures + ' of ' + checks + ' FAILED' : checks + '/' + checks + ' checks passed'));
	process.exit(failures ? 1 : 0);
}
main().catch((e) => { console.error(e); process.exit(1); });
