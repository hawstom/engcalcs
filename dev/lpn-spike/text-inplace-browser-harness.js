// **A TEXT IS EDITED IN PLACE** (Tom, 2026-10-14: *"It would be really nice for Text to be editable
// in place instead of only in the properties box."*). In real Chromium, with real presses and keys:
//   1. the Text tool places a Text born EMPTY (Task 854) and opens the in-place editor on it, caret
//      ready, at the map words' own font size; Esc, a press on the map, a blank Enter or leaving the
//      tool with nothing typed takes it away, leaving no Undo step, nothing saved and (in a scenario)
//      nothing born inactive in Base; typed words stay;
//   2. a double-click on the Text in Select opens the editor, not Properties; Enter is a new line,
//      Ctrl+Enter commits, and the map and the saved project hold both lines; a digit and Delete
//      typed into it are words, not shortcuts;
//   3. Esc cancels; one Undo restores the previous words; a press on the map commits;
//   4. Properties, open on the Text, shows the new words at once;
//   5. a rotated Text opens a rotated editor over its words, with Recalculate off;
//   6. the Text tool repeats: the press that finishes one Text places the next; a new Text placed
//      and typed in one go is ONE Undo step;
//   7. the same on the Spanish page;
//   8. empty words delete the Text, as one Undo step, from the editor and from Properties;
//   9. a window resize that moves the words commits the editor;
//  10. on a touch phone, the on-screen keyboard opening (the window shortens, the map with it) keeps
//      the editor open and moves it with the words (R-392), and closing it again does the same;
//      so do the visual viewport's own resize and scroll, and the zoom a phone makes onto a small
//      field (innerWidth changes, the layout's width does not); and the words box in Properties
//      keeps its focus and its typing when the keyboard opens under it.
//
//   node dev/lpn-spike/text-inplace-browser-harness.js   (takes the browser lock itself)
'use strict';
const path = require('path');
const { execFileSync, spawnSync } = require('child_process');

const REPO = path.resolve(__dirname, '..', '..');
const LOCK_FILE = process.env.EC_BROWSER_LOCK || '/tmp/engcalcs-browser.lock';
const LOCK_ENV = 'EC_TEXTINPLACE_BROWSER_LOCKED';
const NAME = 'text-inplace-browser-harness';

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

async function open(Session, browser, url, name, extra) {
	const a = await Session.open(browser, name, Object.assign({ viewport: { width: 1400, height: 900 } }, extra || {}));
	await a.page.route(/tile\.openstreetmap\.org|api\.mapbox\.com|nominatim/, (route) => route.abort());
	await a.goto(url);
	await a.answerTrainingPanel().catch(() => {});
	await a.page.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
	await a.settle(800);
	await a.newProject('us');
	await a.dismissGallery();
	await a.settle(600);
	return a;
}

function helpers(a) {
	const P = a.page;
	const settle = (ms) => a.settle(ms || 300);
	const stored = async () => {
		await settle(1200);
		return P.evaluate(() => {
			const idx = JSON.parse(localStorage.getItem('lpn_index') || '{}');
			return JSON.parse(localStorage.getItem('lpn_project_' + idx.openId) || 'null');
		});
	};
	const storedTexts = async () => ((await stored()) || {}).labels || [];
	const mapTexts = () => P.evaluate(() => Array.from(document.querySelectorAll('#lpn_canvas text.lpn-lbl[data-lbl]'))
		.map((t) => ({ id: t.getAttribute('data-lbl'), rows: t.querySelectorAll('tspan').length
			? Array.from(t.querySelectorAll('tspan')).map((s) => s.textContent) : [t.textContent],
		vis: t.style.visibility })));
	const textCentre = (id) => P.evaluate((i) => {
		const t = document.querySelector('#lpn_canvas text.lpn-lbl[data-lbl="' + i + '"]');
		if (!t) { return null; }
		const r = t.getBoundingClientRect();
		return { x: r.x + r.width / 2, y: r.y + r.height / 2 };
	}, id);
	const editor = () => P.evaluate(() => {
		const t = document.querySelector('textarea.lpn-text-inplace');
		if (!t) { return null; }
		const r = t.getBoundingClientRect();
		return { value: t.value, focused: t === document.activeElement,
			allSelected: t.selectionStart === 0 && t.selectionEnd === t.value.length,
			transform: t.style.transform, cx: r.x + r.width / 2, cy: r.y + r.height / 2,
			font: parseFloat(t.style.fontSize) };
	});
	const canvasPoint = (fx, fy) => P.evaluate(([x, y]) => {
		const r = document.getElementById('lpn_canvas').getBoundingClientRect();
		return { x: r.x + r.width * x, y: r.y + r.height * y };
	}, [fx, fy]);
	const popupText = () => P.evaluate(() => {
		const p = document.getElementById('lpn_popup');
		if (!p || p.style.display === 'none') { return null; }
		const t = p.querySelector('#lpn_popup_fields textarea');
		return t ? t.value : null;
	});
	const select = async () => { await P.keyboard.press('Escape'); await P.keyboard.press('Escape'); await settle(150); await P.keyboard.press('0'); await settle(200); };
	return { P, settle, stored, storedTexts, mapTexts, textCentre, editor, canvasPoint, popupText, select };
}

async function main() {
	const env = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'env.js'));
	const { Session } = require(path.join(REPO, 'dev', 'browser-pass', 'lib', 'session.js'));
	const { chromium } = require(path.join(REPO, 'dev', 'browser-pass', 'node_modules', 'playwright-core'));
	await env.startServer();
	const executablePath = env.findChromium();
	if (!executablePath) { console.error('no Chromium; SKIPPING'); env.stopServer(); process.exit(0); }
	const browser = await chromium.launch({ executablePath });
	try {
		console.log('\n1. The Text tool places a Text and opens the editor on it');
		const a = await open(Session, browser, 'Looped-Network.php', NAME);
		const h = helpers(a), P = h.P;
		const placeholder = 'Tank 1';   // the words the first Text is given below
		await a.toolbarClick(await a.lang('lpn_tool_add_text'));
		await h.settle(200);
		const spot = await h.canvasPoint(0.4, 0.4);
		await P.mouse.click(spot.x, spot.y);
		await h.settle(300);
		let ed = await h.editor();
		ok('the editor opens on the new Text', !!ed, JSON.stringify(ed));
		ok('...empty, with the caret ready (focused)', !!ed && ed.value === '' && ed.focused, JSON.stringify(ed));
		let texts = await h.mapTexts();
		ok('...and the map words are hidden under it', texts.length === 1 && texts[0].vis === 'hidden', JSON.stringify(texts));
		const mapPx = await P.evaluate(() => {
			const t = document.querySelector('#lpn_canvas text.lpn-lbl[data-lbl]');
			return parseFloat(t.style.fontSize || getComputedStyle(t).fontSize) * t.getScreenCTM().a;
		});
		ok('...typed at the map words\' own size, not a 12 px floor', !!ed && Math.abs(ed.font - mapPx) < 0.05 && ed.font < 12,
			JSON.stringify({ editor: ed && ed.font, map: mapPx }));
		const spotB = await h.canvasPoint(0.55, 0.3);
		await P.mouse.click(spotB.x, spotB.y);
		await h.settle(400);
		ed = await h.editor();
		texts = await h.mapTexts();
		ok('a press on the map with nothing typed takes that Text away and places the next',
			!!ed && ed.value === '' && texts.length === 1 && (await h.storedTexts()).length === 0, JSON.stringify(texts));   // the open, empty one is not in the saved project
		await P.keyboard.press('Escape');
		await h.settle(300);
		ok('Esc on that empty Text takes it away: nothing on the map, nothing saved',
			!(await h.editor()) && (await h.mapTexts()).length === 0 && (await h.storedTexts()).length === 0);
		const spotC = await h.canvasPoint(0.3, 0.6);
		await P.mouse.click(spotC.x, spotC.y);
		await h.settle(300);
		await P.keyboard.press('Enter');
		await P.keyboard.press('Control+Enter');
		await h.settle(300);
		ok('a blank line only (Enter, then commit) takes it away too',
			!(await h.editor()) && (await h.mapTexts()).length === 0 && (await h.storedTexts()).length === 0, JSON.stringify(await h.mapTexts()));
		await P.mouse.click(spotC.x, spotC.y);
		await h.settle(300);
		await P.keyboard.type(placeholder);
		await P.keyboard.press('Control+Enter');
		await h.settle(300);
		ok('typed words stay', (await h.mapTexts()).length === 1 && (await h.storedTexts())[0]._text === placeholder);
		await P.mouse.click(spotB.x, spotB.y);
		await h.settle(300);
		ok('the tool is still armed and places another', (await h.mapTexts()).length === 2 && !!(await h.editor()));
		await a.toolbarClick(await a.lang('lpn_tool_select'));
		await h.settle(400);
		ok('leaving by the toolbar with nothing typed takes that Text away',
			!(await h.editor()) && (await h.mapTexts()).length === 1 && (await h.storedTexts()).length === 1, JSON.stringify(await h.mapTexts()));
		await P.keyboard.press('Control+z');
		await h.settle(500);
		ok('the taken-back Texts left no Undo step: one Undo removes the first Text, whose own step it was',
			(await h.storedTexts()).length === 0, JSON.stringify(await h.storedTexts()));
		await P.keyboard.press('Control+y');
		await h.settle(500);
		ok('...and Redo puts it back with its words', (await h.storedTexts()).length === 1 && (await h.storedTexts())[0]._text === placeholder);
		const id = (await h.mapTexts())[0].id;

		console.log('\n2. A double-click in Select edits it; Enter is a new line; Ctrl+Enter commits');
		await h.select();
		let c = await h.textCentre(id);
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(500);
		ed = await h.editor();
		ok('a double-click opens the editor, words selected', !!ed && ed.value === placeholder && ed.allSelected, JSON.stringify(ed));
		ok('...and not the Properties box', (await h.popupText()) === null);
		await P.keyboard.type('Valve 19');
		await P.keyboard.press('Enter');
		await P.keyboard.type('Pump');
		await P.keyboard.press('Delete');
		await P.keyboard.press('Control+Enter');
		await h.settle(400);
		ok('Ctrl+Enter closes the editor', !(await h.editor()));
		texts = await h.mapTexts();
		ok('the map holds both lines, and the digits and Delete were words, not shortcuts',
			texts.length === 1 && texts[0].rows.join('|') === 'Valve 19|Pump' && texts[0].vis === '', JSON.stringify(texts));
		let st = await h.storedTexts();
		ok('the saved project holds both lines', st.length === 1 && st[0]._text === 'Valve 19\nPump', JSON.stringify(st));

		console.log('\n3. Esc cancels; Undo restores; a press on the map commits');
		c = await h.textCentre(id);
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(400);
		await P.keyboard.type('nothing');
		await P.keyboard.press('Escape');
		await h.settle(300);
		ok('Esc cancels the edit', (await h.mapTexts())[0].rows.join('|') === 'Valve 19|Pump' &&
			(await h.storedTexts())[0]._text === 'Valve 19\nPump');
		await P.keyboard.press('Control+z');
		await h.settle(500);
		ok('one Undo restores the words before the edit', (await h.mapTexts())[0].rows.join('|') === placeholder &&
			(await h.storedTexts())[0]._text === placeholder, JSON.stringify(await h.mapTexts()));
		c = await h.textCentre(id);
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(400);
		await P.keyboard.type('Clicked away');
		const away = await h.canvasPoint(0.8, 0.8);
		await P.mouse.click(away.x, away.y);
		await h.settle(400);
		ok('a press on the map commits', !(await h.editor()) &&
			(await h.storedTexts())[0]._text === 'Clicked away', JSON.stringify(await h.storedTexts()));

		console.log('\n4. Properties, open on the Text, follows at once');
		c = await h.textCentre(id);
		await P.mouse.click(c.x, c.y);
		await h.settle(700);
		ok('Properties is open on the Text', (await h.popupText()) === 'Clicked away', await h.popupText());
		c = await h.textCentre(id);
		// The box opens beside the selection and can cover the Text's middle on this viewport; a
		// person double-clicks the words they can see, so the box is moved off them first.
		await P.evaluate(() => { const p = document.getElementById('lpn_popup'); p.style.left = '1000px'; p.style.top = '80px'; });
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(400);
		ok('a double-click with Properties open still opens the editor', !!(await h.editor()), JSON.stringify(await h.editor()));
		await P.keyboard.type('Edited 42');
		await P.keyboard.press('Control+Enter');
		await h.settle(400);
		ok('...and shows the new words with no reopen', (await h.popupText()) === 'Edited 42', await h.popupText());
		await P.keyboard.press('Escape');

		console.log('\n5. A rotated Text, with Recalculate off');
		await P.evaluate(() => {
			const idx = JSON.parse(localStorage.getItem('lpn_index') || '{}'), k = 'lpn_project_' + idx.openId,
				p = JSON.parse(localStorage.getItem(k));
			p.labels[0].rot = 30;
			p.settings = p.settings || {};
			p.settings.autoRun = false;
			localStorage.setItem(k, JSON.stringify(p));
		});
		await a.reload();
		await a.answerTrainingPanel().catch(() => {});
		await h.settle(1000);
		const tr = await P.evaluate((i) => {
			const t = document.querySelector('#lpn_canvas text.lpn-lbl[data-lbl="' + i + '"]');
			return t ? t.getAttribute('transform') : null;
		}, id);
		ok('the Text is drawn turned', /rotate\(-30/.test(tr || ''), tr);
		c = await h.textCentre(id);
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(400);
		ed = await h.editor();
		ok('the editor opens turned the same way', !!ed && /rotate\(-30/.test(ed.transform), JSON.stringify(ed));
		ok('...over the words (centres within 12 px)', !!ed && Math.hypot(ed.cx - c.x, ed.cy - c.y) < 12,
			ed && JSON.stringify({ ed: [ed.cx, ed.cy], text: [c.x, c.y] }));
		await P.keyboard.type('Turned');
		await P.keyboard.press('Control+Enter');
		await h.settle(400);
		st = await h.storedTexts();
		ok('the turned Text takes the edit with Recalculate off',
			st[0]._text === 'Turned' && (await h.stored()).settings.autoRun === false, JSON.stringify(st));

		console.log('\n6. The Text tool repeats; a new Text typed in one go is one Undo step');
		await a.toolbarClick(await a.lang('lpn_tool_add_text'));
		await h.settle(200);
		const spot2 = await h.canvasPoint(0.6, 0.25);
		await P.mouse.click(spot2.x, spot2.y);
		await h.settle(300);
		await P.keyboard.type('Tank site');
		const away2 = await h.canvasPoint(0.25, 0.75);
		await P.mouse.click(away2.x, away2.y);
		await h.settle(400);
		ed = await h.editor();
		ok('the press that finishes it places the next Text, with the editor open on that one',
			!!ed && ed.value === '', JSON.stringify(ed));
		await P.keyboard.press('Escape');
		await h.settle(300);
		st = await h.storedTexts();
		ok('...and the finished one holds its words; Esc took the next one away', st.length === 2 && st[1]._text === 'Tank site',
			JSON.stringify(st));
		await h.select();
		await P.keyboard.press('Control+z');
		await h.settle(500);
		st = await h.storedTexts();
		ok('one Undo takes the typed Text away: placing and typing were one step, the taken-back one left none',
			st.length === 1 && st[0]._text === 'Turned', JSON.stringify(st));

		console.log('\n8. Empty words delete the Text, as one Undo step');
		c = await h.textCentre(id);
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(400);
		await P.keyboard.press('Control+a');
		await P.keyboard.press('Delete');
		await P.keyboard.press('Control+Enter');
		await h.settle(500);
		ok('committing empty words from the editor deletes the Text', (await h.mapTexts()).length === 0 &&
			(await h.storedTexts()).length === 0, JSON.stringify(await h.storedTexts()));
		await P.keyboard.press('Control+z');
		await h.settle(500);
		ok('...and one Undo brings it back with its words', (await h.storedTexts()).length === 1 &&
			(await h.storedTexts())[0]._text === 'Turned', JSON.stringify(await h.storedTexts()));
		c = await h.textCentre(id);
		await P.mouse.click(c.x, c.y);
		await h.settle(700);
		ok('Properties is open on it', (await h.popupText()) === 'Turned', await h.popupText());
		await P.evaluate(() => {
			const t = document.querySelector('#lpn_popup_fields textarea');
			t.value = '  \n ';
			t.dispatchEvent(new Event('change', { bubbles: true }));
		});
		await h.settle(500);
		ok('emptying the words in Properties deletes it too, and the box closes', (await h.mapTexts()).length === 0 &&
			(await h.storedTexts()).length === 0 && (await h.popupText()) === null, JSON.stringify(await h.storedTexts()));
		await P.keyboard.press('Control+z');
		await h.settle(500);
		ok('...one Undo again', (await h.storedTexts()).length === 1);

		console.log('\n9. A window resize that moves the words commits the editor');
		c = await h.textCentre(id);
		await P.mouse.dblclick(c.x, c.y);
		await h.settle(400);
		await P.keyboard.type('Resized');
		await P.setViewportSize({ width: 1100, height: 900 });
		await h.settle(800);
		ok('the editor is closed and the words written', !(await h.editor()) && (await h.storedTexts())[0]._text === 'Resized',
			JSON.stringify(await h.storedTexts()));
		await P.setViewportSize({ width: 1400, height: 900 });
		await a.close();

		console.log('\n10. On a phone the on-screen keyboard keeps the editor open (R-392)');
		{
			const ph = await Session.open(browser, NAME + '-phone', { viewport: { width: 1200, height: 800 }, hasTouch: true, isMobile: true });
			const PP = ph.page;
			await PP.route(/tile\.openstreetmap\.org|api\.mapbox\.com|nominatim/, (route) => route.abort());
			await ph.goto('Looped-Network.php');
			await ph.answerTrainingPanel().catch(() => {});
			await PP.evaluate(() => { const c = document.getElementById('ec-consent'); if (c) { c.remove(); } });
			await ph.settle(800);
			await ph.newProject('us');
			await ph.dismissGallery();
			await ph.settle(600);
			const k = helpers(ph);
			// Placed while the window is wide enough to show the Text tool, then narrowed to a phone.
			await ph.toolbarClick(await ph.lang('lpn_tool_add_text'));
			await k.settle(200);
			const sp = await k.canvasPoint(0.5, 0.3);
			await PP.touchscreen.tap(sp.x, sp.y);
			await k.settle(300);
			await PP.keyboard.type('Phone');
			await PP.keyboard.press('Control+Enter');
			await k.settle(300);
			await k.select();
			await PP.setViewportSize({ width: 412, height: 800 });
			await k.settle(1000);
			const pid = (await k.mapTexts())[0].id;
			let pc = await k.textCentre(pid);
			await PP.touchscreen.tap(pc.x, pc.y);
			await new Promise((r) => setTimeout(r, 90));
			await PP.touchscreen.tap(pc.x, pc.y);
			await k.settle(700);
			ok('a double tap opens the editor on the phone', !!(await k.editor()), JSON.stringify(await k.editor()));
			// The keyboard: the window loses about 350 px of height and keeps its width.
			await PP.setViewportSize({ width: 412, height: 450 });
			await k.settle(800);
			let pe = await k.editor();
			pc = await k.textCentre(pid);
			ok('the keyboard opening leaves the editor open and focused', !!pe && pe.focused, JSON.stringify(pe));
			ok('...and over the words, which moved with the shorter map', !!pe && !!pc && Math.abs(pe.cy - pc.y) < 12 && Math.abs(pe.cx - pc.x) < 40,
				JSON.stringify({ editor: pe, words: pc }));
			await PP.keyboard.type('Keyed');
			await PP.setViewportSize({ width: 412, height: 800 });
			await k.settle(800);
			pe = await k.editor();
			pc = await k.textCentre(pid);
			ok('the keyboard closing leaves it open over the words too', !!pe && Math.abs(pe.cy - pc.y) < 12, JSON.stringify({ editor: pe, words: pc }));
			// A keyboard that shrinks only the visual viewport (Chrome's default on Android since
			// 108, and iOS): its resize and scroll, with no window resize at all.
			await PP.evaluate(() => { visualViewport.dispatchEvent(new Event('resize')); visualViewport.dispatchEvent(new Event('scroll')); });
			await k.settle(500);
			pe = await k.editor();
			ok('the visual viewport resizing under it leaves it open and focused', !!pe && pe.focused && pe.value === 'Keyed', JSON.stringify(pe));
			// The zoom a phone makes onto a field typed in at a small size: innerWidth reports the
			// zoomed width, the layout keeps its own.
			await PP.evaluate(() => {
				window.__iw = Object.getOwnPropertyDescriptor(window, 'innerWidth');
				Object.defineProperty(window, 'innerWidth', { configurable: true, get: () => 300 });
				window.dispatchEvent(new Event('resize'));
				visualViewport.dispatchEvent(new Event('resize'));
			});
			await k.settle(500);
			pe = await k.editor();
			await PP.evaluate(() => { Object.defineProperty(window, 'innerWidth', window.__iw); });
			ok('a zoom onto the field (innerWidth changes, the layout width does not) leaves it open and focused',
				!!pe && pe.focused && pe.value === 'Keyed', JSON.stringify(pe));
			await PP.keyboard.type('!');
			await PP.keyboard.press('Control+Enter');
			ok('...and what was typed under the keyboard is written', (await k.storedTexts())[0]._text === 'Keyed!', JSON.stringify(await k.storedTexts()));
			// The same keyboard over the words box in Properties.
			pc = await k.textCentre(pid);
			await PP.touchscreen.tap(pc.x, pc.y);
			await k.settle(900);
			const wb = await PP.evaluate(() => {
				const t = document.querySelector('#lpn_popup_fields textarea'), p = document.getElementById('lpn_popup');
				if (!t || p.style.display === 'none') { return null; }
				const r = t.getBoundingClientRect();
				return { x: r.x + r.width - 10, y: r.y + 10 };
			});
			ok('a tap on the Text opens Properties on the phone', !!wb, JSON.stringify(wb));
			if (wb) {
				await PP.touchscreen.tap(wb.x, wb.y);
				await k.settle(300);
				await PP.setViewportSize({ width: 412, height: 450 });
				await PP.evaluate(() => { visualViewport.dispatchEvent(new Event('resize')); });
				await k.settle(800);
				await PP.keyboard.press('End');
				await PP.keyboard.type(' 2');
				const wst = await PP.evaluate(() => {
					const t = document.querySelector('#lpn_popup_fields textarea'), p = document.getElementById('lpn_popup');
					return { open: !!t && p.style.display !== 'none', focused: !!t && t === document.activeElement, value: t && t.value };
				});
				ok('...its words box keeps the focus and the typing when the keyboard opens', wst.open && wst.focused && wst.value === 'Keyed! 2', JSON.stringify(wst));
				await PP.setViewportSize({ width: 412, height: 800 });
				await k.settle(300);
			}
			await ph.close();
		}

		console.log('\n7. ?lang=es');
		const b = await open(Session, browser, 'Looped-Network.php?lang=es', NAME + '-es');
		const g = helpers(b);
		await b.toolbarClick(await b.lang('lpn_tool_add_text'));
		await g.settle(200);
		const s3 = await g.canvasPoint(0.4, 0.4);
		await g.P.mouse.click(s3.x, s3.y);
		await g.settle(300);
		ed = await g.editor();
		ok('es: the editor opens empty', !!ed && ed.value === '', JSON.stringify(ed));
		await g.P.keyboard.type('x');
		await g.P.keyboard.press('Control+Enter');
		await g.settle(300);
		await g.select();
		const idEs = (await g.mapTexts())[0].id;
		c = await g.textCentre(idEs);
		await g.P.mouse.dblclick(c.x, c.y);
		await g.settle(400);
		await g.P.keyboard.type('Válvula');
		await g.P.keyboard.press('Enter');
		await g.P.keyboard.type('cerrada');
		await g.P.keyboard.press('Control+Enter');
		await g.settle(400);
		ok('es: both lines on the map and in the saved project',
			(await g.mapTexts())[0].rows.join('|') === 'Válvula|cerrada' && (await g.storedTexts())[0]._text === 'Válvula\ncerrada',
			JSON.stringify(await g.mapTexts()));
		await b.close();

		console.log('\n11. Drawn in a scenario, left empty: no trace in Base or in the scenario');
		const c2 = await open(Session, browser, 'Looped-Network.php', NAME + '-scn');
		const k = helpers(c2);
		// The real dialog box, not the browser-pass answerer, so OK is a pressed button.
		await k.P.evaluate(() => { delete window.lpnDialogAnswerer; });
		await c2.menuClickSub(await c2.lang('lpn_scenario_menu'), await c2.lang('lpn_scenario_new'), 'project');
		await c2.waitDialog(3000);
		await k.P.evaluate((label) => {
			const bt = Array.from(document.querySelectorAll('#lpn_dialog_buttons button')).find((x) => x.textContent.trim() === label);
			bt.dispatchEvent(new MouseEvent('click', { bubbles: true, detail: 1 }));
		}, await c2.lang('lpn_dialog_ok'));
		await k.settle(600);
		const scn0 = await k.stored();
		ok('a scenario is current', (scn0.scenarios || []).length >= 2, JSON.stringify((scn0.scenarios || []).length));
		await c2.toolbarClick(await c2.lang('lpn_tool_add_text'));
		await k.settle(200);
		const sp = await k.canvasPoint(0.4, 0.4);
		await k.P.mouse.click(sp.x, sp.y);
		await k.settle(300);
		ok('the editor opens empty in the scenario', ((await k.editor()) || {}).value === '');
		await k.P.keyboard.press('Escape');
		await k.settle(400);
		let sd = await k.stored();
		ok('Esc leaves no Text in the file: not in Base (born inactive) and not in the scenario',
			(sd.labels || []).length === 0 && !JSON.stringify(sd.scenarios).includes('"active"'), JSON.stringify(sd.labels));
		await k.P.mouse.click(sp.x, sp.y);
		await k.settle(300);
		await k.P.keyboard.type('Booster');
		await k.P.keyboard.press('Control+Enter');
		await k.settle(400);
		sd = await k.stored();
		ok('a Text given words in the scenario carries them in Base too (inactive there), with no override made',
			sd.labels.length === 1 && sd.labels[0]._text === 'Booster' && sd.labels[0]._active === false &&
			!JSON.stringify(sd.scenarios).includes('Booster'), JSON.stringify(sd.labels));

		console.log('\n12. Mid-edit, a Text with no words is not in the saved project');
		await c2.toolbarClick(await c2.lang('lpn_tool_add_text'));
		await k.settle(200);
		const sp3 = await k.canvasPoint(0.7, 0.7);
		await k.P.mouse.click(sp3.x, sp3.y);
		await k.settle(300);
		await k.P.keyboard.type('Half typed');
		await k.P.evaluate(() => { window.dispatchEvent(new Event('pagehide')); document.dispatchEvent(new Event('visibilitychange')); });
		sd = await k.stored();
		ok('with the editor open (empty or half typed) the saved project holds only the finished Text',
			sd.labels.length === 1 && sd.labels[0]._text === 'Booster', JSON.stringify(sd.labels));
		await k.P.keyboard.press('Escape');
		await k.settle(300);
		await c2.toolbarClick(await c2.lang('lpn_tool_select'));

		console.log('\n13. Pasting new rows into the Text table: a row with no words refuses the paste, by row');
		const c3 = await open(Session, browser, 'Looped-Network.php', NAME + '-paste', { permissions: ['clipboard-read', 'clipboard-write'] });
		const m = helpers(c3);
		// One Text first, so the Text table has a tab and a heading row to paste under.
		await c3.toolbarClick(await c3.lang('lpn_tool_add_text'));
		await m.settle(200);
		const sp4 = await m.canvasPoint(0.3, 0.3);
		await m.P.mouse.click(sp4.x, sp4.y);
		await m.settle(300);
		await m.P.keyboard.type('Seed');
		await m.P.keyboard.press('Control+Enter');
		await m.settle(300);
		await c3.toolbarClick(await c3.lang('lpn_tool_select'));
		await m.settle(300);
		const paneOpen = await m.P.evaluate(() => { const p = document.getElementById('lpn_pane'); return !!p && p.offsetParent !== null && getComputedStyle(p).display !== 'none' && !p.classList.contains('lpn-pane-shut'); });
		if (!paneOpen) { await c3.toolbarClick(await c3.lang('lpn_pane_toggle')); await m.settle(400); }
		await m.P.click('#lpn_pane_tab_text');
		await m.settle(400);
		const heads = await m.P.evaluate(() => Array.from(document.querySelectorAll('#lpn_pane_text thead th')).map((t) => (t.textContent || '').trim()));
		const idH = await c3.lang('lpn_field_id'), txH = await c3.lang('lpn_tool_add_text');
		const rowOf = (id, words) => heads.map((hd) => hd === idH ? id : hd === txH ? words : /^(X|Easting)/i.test(hd) ? '100' : /^(Y|Northing)/i.test(hd) ? '200' : '').join('\t');
		await m.P.evaluate((t) => navigator.clipboard.writeText(t), rowOf('W1', '') + '\n' + rowOf('W2', 'Hello'));
		const idCell = await m.P.evaluate(() => {
			const td = Array.from(document.querySelectorAll('#lpn_pane_text tbody td')).find((t) => t._lpnPaneKey === 'id');
			if (!td) { return null; }
			const r = td.getBoundingClientRect();
			return { x: r.left + Math.min(10, r.width / 2), y: r.top + r.height / 2 };
		});
		await m.P.mouse.click(idCell.x, idCell.y);
		await m.settle(200);
		await m.P.keyboard.press('Control+V');   // new IDs on an ID cell: new rows (one Paste, the ID decides)
		await m.settle(700);
		let pt = await m.storedTexts();
		ok('the paste is refused as every paste with an unmakeable row is: no wordless Text is made', pt.length === 1 && pt[0]._text === 'Seed', JSON.stringify(pt) + ' ' + JSON.stringify(heads));
		const note = await c3.notice();
		ok('the paste says the other row needs its words', note.indexOf((await c3.lang('lpn_pane_paste_text_no_words')).replace('{row}', '1')) >= 0, note);

		console.log('\n14. Emptying a Text\'s words in the Text table deletes it, as one Undo step');
		const wordsCell = () => m.P.evaluate(() => {
			const td = Array.from(document.querySelectorAll('#lpn_pane_text tbody td')).find((t) => t._lpnPaneKey === 'text');
			if (!td) { return null; }
			const r = td.getBoundingClientRect();
			return { x: r.left + Math.min(12, r.width / 2), y: r.top + r.height / 2 };
		});
		const wc = await wordsCell();
		await m.P.mouse.dblclick(wc.x, wc.y);
		await m.settle(300);
		await m.P.keyboard.press('Control+a');
		await m.P.keyboard.press('Delete');
		await m.P.keyboard.type('  ');
		await m.P.keyboard.press('Enter');
		await m.settle(500);
		ok('blank words typed in the table cell delete the Text', (await m.storedTexts()).length === 0 && (await m.mapTexts()).length === 0,
			JSON.stringify(await m.storedTexts()));
		await m.P.mouse.click(5, 5);
		await m.P.keyboard.press('Control+z');
		await m.settle(500);
		ok('...and one Undo brings it back with its words', (await m.storedTexts()).length === 1 && (await m.storedTexts())[0]._text === 'Seed',
			JSON.stringify(await m.storedTexts()));
		await c3.close();
		await c2.close();
	} catch (e) {
		ok('harness ran to the end', false, e && e.stack);
	} finally {
		await browser.close();
		env.stopServer();
	}
	console.log('\n' + checks + ' checks, ' + (failures ? failures + ' FAILED' : 'all passed'));
	process.exit(failures ? 1 : 0);
}
main();
