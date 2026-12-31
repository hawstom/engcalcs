// lpn-criticality.js -- criticality analysis: break each asset in turn and report what the system
// loses. Computation only.
//
// THE QUESTION, in Tom's words, 2026-09-30, reading about WaterGEMS: *"Criticality analysis: This
// sounds like a fun report to build. Break each asset and report."* WaterGEMS's Criticality tool
// loops through the segments it is given, turning each off in turn. EPANET has no such tool and no
// term for it, so the industry's name is the one used.
//
// **ONE ASSET OUT AT A TIME, THE SAME STATE AS UNCHECKING "PART OF THIS NETWORK".** An inactive
// element is not in the model assembleModel() builds, so breaking a link here means the case model
// simply does not have it. Then, for that case:
//
//   CUT OFF       every junction left with no path, through open links, to a reservoir or a tank.
//                 Found by walking the graph, never by watching a solve fail: a junction with no
//                 source is not a small pressure, it is a question with no answer.
//   NOT SERVED    the sum of the cut-off junctions' demands at this time step (consumers only: a junction
//                 with a negative demand is an inflow, and its loss is not demand unserved).
//   BELOW MINIMUM every junction still connected whose pressure falls below the caller's minimum
//                 -- and that was NOT already below it with nothing broken. A junction that fails
//                 with the whole network intact would otherwise appear on every row, which says
//                 nothing about any one asset; the caller is told how many there were instead.
//
// The cut-off junctions are REMOVED from the case model before it is solved, with every link that
// touches them. Both engines would refuse, or invent pressures for, a junction with no source; the
// connected remainder is a well-posed network and its answer is the one the report wants.
//
// PURE, like js/lpn-fireflow.js: values in, values out. No DOM, no `doc`, no strings, no engine of
// its own (options.solve is injected, because a network holding a PRV/PSV/FCV goes to EPANET
// whatever the preference says). It never touches the caller's model: every case is a new object
// whose node and link lists are new arrays, and nothing here writes a field on a node or a link.

var EngCalcs = (typeof require === 'function' && typeof module !== 'undefined')
	? require('./PipeHydraulics.lib.js')
	: (EngCalcs || {});

(function () {
	'use strict';

	var STATES = {
		IMPACT: 'impact',   // something was cut off or fell below the minimum
		NONE: 'none',       // nothing was lost
		ERROR: 'error'      // the connected remainder did not solve
	};
	// The two solve codes are fire flow's own values, on purpose: one page function turns either
	// sweep's code into words, and two spellings of "did not converge" would be two keys.
	var CODES = {
		OK: 'ok',
		UNKNOWN_LINK: 'link-not-found',
		NO_CONVERGENCE: 'solve-did-not-converge',
		SOLVE_FAILED: 'solve-reported-issues',
		BASELINE_FAILED: 'baseline-did-not-solve'
	};

	// A solved pressure at or below this, in metres of head, is not a pressure. Both engines print one
	// for a junction no water can reach in the state the solve found (EPANET's disconnected-node value is
	// about -1e7 m, and -2e5 m for one with no demand): a flow-control valve at its limit, a PRV or PSV
	// that shut, a check valve that closed. The walk over the drawing cannot see those states.
	var NO_SOURCE_P = -1e4;

	function isFixed(n) {
		return EngCalcs.lpnIsFixedHead ? EngCalcs.lpnIsFixedHead(n) : (n.type === 'reservoir' || n.type === 'tank');
	}

	// A link EPANET lets water through in one direction only: a pump (it closes at reverse flow), a
	// check-valve pipe, a PRV and a PSV (each closes at reverse flow). A TCV, PBV, GPV, FCV (which, unable
	// to hold its flow, acts as open) and an ordinary pipe pass water both ways.
	function oneWay(l) {
		var vt = l.type === 'valve' ? String(l.valveType || 'TCV').toUpperCase() : '';
		return l.type === 'pump' || (l.type === 'pipe' && l.status === 'cv') || vt === 'PRV' || vt === 'PSV';
	}

	// Which nodes can be reached from a reservoir or a tank through links that are not closed, water
	// going the way each link allows. A closed link carries nothing; a one-way link carries water from
	// its start node to its end node only, so a junction whose only way out of the network is the
	// suction side of a pump has no source (random network 1 of the audit: pipe 5 broken left J5 with
	// the pump's suction as its one link, and EPANET reports it disconnected at -3.2e6 m).
	// `isSeed` (optional) says which nodes water starts from: every reservoir and tank when omitted.
	function reachable(nodes, links, isSeed) {
		var adj = {}, seen = {}, queue = [], i, id, l;
		for (i = 0; i < nodes.length; i++) { adj[nodes[i].id] = []; }
		for (i = 0; i < links.length; i++) {
			l = links[i];
			if (l.status === 'closed' || !adj[l.from] || !adj[l.to]) { continue; }
			adj[l.from].push(l.to);
			if (!oneWay(l)) { adj[l.to].push(l.from); }
		}
		for (i = 0; i < nodes.length; i++) {
			if ((isSeed || isFixed)(nodes[i])) { seen[nodes[i].id] = true; queue.push(nodes[i].id); }
		}
		while (queue.length) {
			id = queue.shift();
			for (i = 0; i < adj[id].length; i++) {
				if (!seen[adj[id][i]]) { seen[adj[id][i]] = true; queue.push(adj[id][i]); }
			}
		}
		return seen;
	}

	// A SOURCE is a reservoir or a supply junction (a negative demand, Net2's junction 1). A TANK IS NOT ONE
	// BY ITSELF (Tom, 2026-12-21: "a tank cannot be considered a source"): it holds water, and only for a
	// while. `options.outageHours` says how long. Blank or 0 is Tom's "it works for now": a tank counts as a
	// source with no time limit. A positive number N counts a tank only while it holds water through N hours
	// of the outage: over a whole run, the frames after N hours are not read and a tank that empties inside
	// them fails; at one instant, a tank counts when its volume above the minimum level divided by its
	// outflow in that case's solve is at least N hours (an estimate: the outflow is held at its value now).
	// The walk above still seeds from every tank to decide what to remove before the solve, because a tank
	// is a fixed head the solve needs.
	function isSource(n) {
		return n.type === 'reservoir' || (n.type === 'junction' && typeof n.demand === 'number' && n.demand < 0);
	}
	// The seed for the supply walk: the sources, and the tanks `good` allows (null: every tank).
	function seedFor(good) {
		return function (n) { return isSource(n) || (n.type === 'tank' && (good === null || !!good[n.id])); };
	}
	// Water a tank holds above its minimum level, m3: a usable volume curve when the model carries one,
	// otherwise the cylinder of its diameter. Zero when neither can be told.
	function tankVolumeAbove(n) {
		var lvl = n.level, mn = n.minLevel || 0, c = n.volCurveSI;
		function at(x) {
			var i;
			if (x <= c[0][0]) { return c[0][1]; }
			for (i = 1; i < c.length; i++) {
				if (x <= c[i][0]) { return c[i - 1][1] + (c[i][1] - c[i - 1][1]) * (x - c[i - 1][0]) / (c[i][0] - c[i - 1][0]); }
			}
			return c[c.length - 1][1];
		}
		if (typeof lvl !== 'number' || !isFinite(lvl) || lvl <= mn) { return 0; }
		if (Array.isArray(c) && c.length > 1) { return Math.max(0, at(lvl) - at(mn)); }
		return n.diameter > 0 ? Math.PI / 4 * n.diameter * n.diameter * (lvl - mn) : 0;
	}

	// The case model: the caller's model with `links` in place of its own, and without the nodes in
	// `drop` or any link touching them. A rule naming a dropped element is dropped too, because
	// EPANET rejects the whole input over one (assembleModel()'s modelRules() says so), and a rule
	// cannot change a single-instant answer anyway.
	function caseModel(model, links, drop) {
		var out = {}, k;
		for (k in model) {
			if (Object.prototype.hasOwnProperty.call(model, k)) { out[k] = model[k]; }
		}
		out.nodes = model.nodes.filter(function (n) { return !drop[n.id]; });
		out.links = links.filter(function (l) { return !drop[l.from] && !drop[l.to]; });
		if (Array.isArray(model.rules) && model.rules.length) {
			var gone = {};
			model.links.forEach(function (l) { gone[l.id] = true; });
			out.links.forEach(function (l) { delete gone[l.id]; });
			out.rules = model.rules.filter(function (r) {
				return !(r.nodes || []).some(function (id) { return drop[id]; }) &&
					!(r.links || []).some(function (id) { return gone[id]; });
			});
		}
		return out;
	}

	// ---------------------------------------------------------------------------
	// A WHOLE RUN AS ONE ANSWER (Task 578), shared with demand scaling
	// ---------------------------------------------------------------------------
	//
	// An extended-period run is handed to a sweep in the shape of a one-instant solve, so the
	// sweeps' own judging code stays what it was: `pressures` is each node's LOWEST pressure over the
	// run, `pressureHour` the reporting step it occurs at, `velocities` each link's highest. The
	// frames ride along (`frames`) for the one sweep that reads them again, and are dropped with the
	// result. A run EPANET stopped part-way (a tank ran dry and left junctions with no source) keeps
	// the periods it solved, and says where it stopped.
	var TANK_TOL = 1e-3;
	function tankEmptyAt(frames, model, exclude) {
		var tanks = model.nodes.filter(function (n) { return n.type === 'tank' && !(exclude && exclude[n.id]); }),
			i, j, f, lvl;
		for (i = 0; i < frames.length; i++) {
			f = frames[i];
			for (j = 0; j < tanks.length; j++) {
				lvl = f.levels ? f.levels[tanks[j].id] : undefined;
				if (typeof lvl === 'number' && lvl <= (tanks[j].minLevel || 0) + TANK_TOL) {
					return { id: tanks[j].id, t: f.t };
				}
			}
		}
		return null;
	}
	function runResult(run, model, options) {
		var frames = (run && run.frames) || [], pressures = {}, hour = {}, velocities = {}, bad = false,
			stopped = null, i, id, p, v, f, step, emptied, stopT = Infinity;
		if (!run || (!run.ok && !frames.length)) {
			return { ok: false, converged: false, issues: (run && run.issues) || [] };
		}
		emptied = tankEmptyAt(frames, model, null);
		// `beforeEmpty`: read pressures and velocities only up to the step a tank empties. After it
		// EPANET reports a head of minus millions of metres for every junction left with no source.
		if (options && options.beforeEmpty) {
			if (emptied) { stopT = emptied.t; }
			if (!run.ok && typeof run.stoppedAt === 'number') { stopT = Math.min(stopT, run.stoppedAt); }
		}
		for (i = 0; i < frames.length; i++) {
			f = frames[i];
			if (f.t >= stopT) { break; }
			// A step that did not balance AFTER a tank emptied is the garbage the empty tank leaves (junctions with no
			// source), not a failure of the run: the case reports the tank, and the steps before it are good. Before it,
			// an unbalanced step is still no answer. (Net1 in metres with the pump out: 11:00 did not balance, the
			// tank had been empty since 5:00, and the whole row read "did not converge".)
			if (f.converged === false && !(emptied && f.t >= emptied.t)) { bad = true; }
			for (id in f.pressures) {
				if (!Object.prototype.hasOwnProperty.call(f.pressures, id)) { continue; }
				p = f.pressures[id];
				if (typeof p === 'number' && isFinite(p) && (!(id in pressures) || p < pressures[id])) {
					pressures[id] = p; hour[id] = f.t;
				}
			}
			for (id in f.velocities) {
				if (!Object.prototype.hasOwnProperty.call(f.velocities, id)) { continue; }
				v = Math.abs(f.velocities[id]);
				if (typeof v === 'number' && isFinite(v) && (!(id in velocities) || v > velocities[id])) { velocities[id] = v; }
			}
		}
		if (!run.ok) {
			stopped = { t: run.stoppedAt, tank: run.cutOff && run.cutOff.tankState === 'empty' ? run.cutOff.tank : null };
		}
		step = frames.length > 1 ? frames[1].t - frames[0].t : 0;
		return {
			ok: true, converged: !bad, issues: [], pressures: pressures, pressureHour: hour, velocities: velocities,
			frames: frames, steps: frames.length, reportStep: step, stopped: stopped,
			emptied: emptied
		};
	}

	function solveOnce(solve, m) {
		return Promise.resolve().then(function () { return solve(m); });
	}
	function badResult(r) {
		if (!r || !r.ok) { return { code: CODES.SOLVE_FAILED, issues: (r && r.issues) || [] }; }
		if (r.converged === false) { return { code: CODES.NO_CONVERGENCE, issues: [] }; }
		return null;
	}
	function defaultYield() {
		if (typeof setTimeout === 'function') {
			return new Promise(function (resolve) { setTimeout(resolve, 0); });
		}
		return Promise.resolve();
	}

	/**
	 * EngCalcs.lpnCriticalitySweep(model, options) -> Promise<resultSet>
	 *
	 * options:
	 *   solve        REQUIRED function(model) -> result | Promise<result>, in lpnSolve's shape
	 *   links        REQUIRED array of link ids to break, one at a time. THE CALLER CHOOSES THE SET.
	 *   minPressure  metres of head; a connected junction below it is counted. 0 when omitted.
	 *   outageHours  how long the outage lasts, hours; 0 or omitted: no limit, every tank counts as a source.
	 *                A positive N: a whole run is judged only up to N hours, and at one instant a tank counts
	 *                only if its volume above the minimum level over its outflow in the case is N hours or more.
	 *   startSeconds a whole run only: the time, in seconds into the run, at which each outage BEGINS. Each case runs
	 *                from 0:00 on the network as the project states it, with the broken link taken out at that time
	 *                (closed by a timed control on a connector in series with it), and every reporting step from then
	 *                to the end of the outage is judged, the step at the end too. `outageHours` omitted: to the end of the run; exactly 0: the instant at the start only (one step, every tank a source, no tank emptying tested). A window
	 *                that ends after the run's own end extends the run (the patterns repeat). `solve` is called with
	 *                a model whose `time.times.duration` is the end of the window. Omitted: the older reading, the
	 *                first N hours of the run's frames.
	 *   onProgress   function({ done, total, id, result }) after every asset.
	 *   skipDeadEnds true: a link whose removal cuts off any junction (or other node) that the intact
	 *                network reaches is NOT solved and is not in `results`. That is a bridge with no
	 *                source on its far side, found by the same walk the case already makes, so a
	 *                skipped link costs no solve. The ids come back in `skippedDeadEnds`.
	 *   shouldStop   function() -> true to stop between assets; what is done is kept.
	 *   yield        function() -> Promise, between assets, so a long run paints and can be stopped.
	 *
	 * Resolves to { ok, results, byId, requested, processed, skippedDeadEnds, minPressure, baselineBelow, baselineCutOff,
	 * solves, stopped } -- or { ok: false, code, issues } when the intact network itself did not
	 * solve, because every row would then be measured against nothing.
	 */
	function sweep(model, options) {
		var opts = options || {},
			ids = opts.links || [],
			minPressure = (typeof opts.minPressure === 'number' && isFinite(opts.minPressure)) ? opts.minPressure : 0,
			yieldTo = opts.yield || defaultYield,
			hours = (typeof opts.outageHours === 'number' && isFinite(opts.outageHours) && opts.outageHours > 0) ? opts.outageHours : 0,
			horizon = hours > 0 ? hours * 3600 : Infinity,
			// A 0-HOUR OUTAGE (Tom, 2026-12-30: "An instantaneous outage tests a lot of things"): with a start, `outageHours` of exactly 0 is
			// the instant itself, the window the one step at the start. The run is the same as any window's, so the tanks are at the levels
			// the unbroken run gives them then and all count as sources; only what a tank does afterwards is not tested.
			instant = typeof opts.startSeconds === 'number' && opts.startSeconds >= 0 && opts.outageHours === 0,
			// WHERE A WHOLE RUN'S OUTAGE BEGINS (Tom, 2026-12-22: "I assume that we want the break to begin at the time in
			// question and to continue from then for the specified duration"). `startSeconds` is the time step on screen.
			// Null: the legacy reading, the judgement clipped to `outageHours` from the run's first frame.
			start = (typeof opts.startSeconds === 'number' && isFinite(opts.startSeconds) && opts.startSeconds >= 0) ? opts.startSeconds : null,
			windowEnd = Infinity,
			simEnd = 0,
			baseGood = null,
			baseNoSupply = [],
			results = [],
			solves = 0,
			processed = 0,
			skippedDeadEnds = [],
			stopped = false,
			linkById = {},
			demandOf = {},
			isInflow = {},
			isJunction = {},
			reach0,
			src0,
			drop0 = {},
			baseBelow = {},
			baseEmpty = {},
			baseNoSource = {},
			baseRun = null,
			baseFrames = null,
			baseCut = 0;

		if (typeof opts.solve !== 'function') {
			throw new TypeError('lpnCriticalitySweep: options.solve must be a function(model).');
		}
		model.links.forEach(function (l) { linkById[l.id] = l; });
		simEnd = (model.time && model.time.times && model.time.times.duration > 0) ? model.time.times.duration : 0;
		if (instant) { horizon = 0; }
		if (start !== null && horizon !== Infinity) { windowEnd = start + horizon; }
		model.nodes.forEach(function (n) {
			if (n.type === 'junction') {
				isJunction[n.id] = true;
				// A negative demand is an inflow (Net2's junction 1): cutting it off loses supply, not demand, and
				// netting it against the consumers cut off beside it printed a negative "demand not served".
				isInflow[n.id] = typeof n.demand === 'number' && n.demand < 0;
				demandOf[n.id] = (typeof n.demand === 'number' && isFinite(n.demand) && n.demand > 0) ? n.demand : 0;
			}
		});

		// THE INTACT NETWORK, ONCE. Its unreachable junctions are nobody's fault in this report, and
		// its low-pressure junctions are said once above the table rather than on every row.
		reach0 = reachable(model.nodes, model.links);
		model.nodes.forEach(function (n) {
			if (!reach0[n.id]) { drop0[n.id] = true; if (isJunction[n.id]) { baseCut++; } }
		});

		function belowIn(result, m, skip) {
			var out = [];
			m.nodes.forEach(function (n) {
				var p = result.pressures ? result.pressures[n.id] : undefined;
				if (skip && skip.indexOf(n.id) >= 0) { return; }
				if (isJunction[n.id] && typeof p === 'number' && isFinite(p) && p < minPressure && p > NO_SOURCE_P) {
					out.push({ id: n.id, pressure: p });
				}
			});
			return out;
		}

		// What one outage did over the run: the lowest pressure and when, the time any connected
		// junction (one not already low with nothing broken) spent below the limit, and the first
		// tank to empty (one that did not already empty with nothing broken).
		// Frame times are read from the run's own first frame, so a run that reports from a later clock time is
		// still judged for N hours of the outage.
		function clip(frames) {
			var t0;
			if (start !== null) { return frames.filter(function (f) { return f.t >= start && f.t <= windowEnd; }); }
			if (horizon === Infinity || !frames.length) { return frames; }
			t0 = frames[0].t;
			return frames.filter(function (f) { return f.t - t0 <= horizon; });
		}
		var windowed = start !== null || horizon !== Infinity;
		// a tank's emptying is not tested at one instant
		function emptyOf(fr, m, exclude) { return instant ? null : tankEmptyAt(fr, m, exclude); }
		// WHERE A WHOLE RUN'S OUTAGE BEGINS: every run starts at 0:00 on the network as the project states it, so tanks,
		// pumps, valves, settings, rules, quality and mixing are exactly what the intact run had at the start time, in
		// either engine, with nothing copied from a report frame. The broken link is taken out AT the start time.
		// The run lasts until the end of the window (past the simulation's own end where the window runs past it).
		function runEnd() { return windowEnd < Infinity ? Math.max(windowEnd, start) : Math.max(simEnd, start); }
		function withDuration(m, dur) {
			var out = Object.assign({}, m), tm = Object.assign({}, m.time || {});
			tm.times = Object.assign({}, tm.times || {}, { duration: dur });
			out.time = tm;
			return out;
		}
		// Ids this module adds to a case model are short (EPANET's limit is 31 characters) and never an id the project uses.
		var usedIds = {};
		model.nodes.forEach(function (n) { usedIds[String(n.id)] = true; });
		model.links.forEach(function (l) { usedIds[String(l.id)] = true; });
		((model.time && model.time.patterns) || []).forEach(function (q) { usedIds[String(q.id)] = true; });
		var idCount = {};
		function freshId(prefix) {
			var k = (idCount[prefix] || 0) + 1;
			while (usedIds[prefix + k]) { k++; }
			idCount[prefix] = k;
			usedIds[prefix + k] = true;
			return prefix + k;
		}
		// Water is no longer supplied to these junctions from the start time on, and the water they would have drawn
		// must not be drawn through the closed link (it moves every pressure around it). Each gets a pattern of its own
		// that is its demand as the project states it up to the start and 0 from the first pattern period that begins at
		// or after it, laid out over the whole run so it never wraps back. (The page refuses a start that is not on a
		// pattern time step: a period is the smallest time the engines hold a demand for, so it could not cut mid-period.)
		function cutDemandFrom(m, ids) {
			var tm = Object.assign({}, m.time || {}), times = tm.times || {}, pats = (tm.patterns || []).slice(),
				pStep = times.patternStep > 0 ? times.patternStep : 3600, pStart = times.patternStart > 0 ? times.patternStart : 0,
				np = Math.floor((runEnd() + pStart) / pStep) + 2, byPat = {};
			pats.forEach(function (q) { byPat[String(q.id)] = q; });
			function mult(pid, t) {
				var q = pid ? byPat[String(pid)] : null, mm = q ? (q.multipliers || (q.length !== undefined ? q : null)) : null, i;
				if (!mm || !mm.length) { return 1; }
				i = Math.floor((t + pStart) / pStep) % mm.length;
				if (i < 0) { i += mm.length; }
				return isFinite(mm[i]) ? mm[i] : 1;
			}
			function eff(n, t) {
				var sum = 0;
				if (n.demands && n.demands.length) {
					n.demands.forEach(function (r) { sum += (r.base || 0) * mult(r.pattern, t); });
					return sum;
				}
				if (typeof n.demandBase === 'number') { return n.demandBase * mult(n.demandPattern, t); }
				return n.demand || 0;
			}
			m.nodes = m.nodes.map(function (n) {
				var pid, vals = [], j, tj;
				if (n.type !== 'junction' || !ids[n.id]) { return n; }
				pid = freshId('__d');
				for (j = 0; j < np; j++) {
					tj = j * pStep - pStart;
					// from 0:00 nothing is drawn at all, whatever period the clock is in; otherwise from the period that begins at the start
					vals.push((tj >= start || start === 0) ? 0 : eff(n, Math.max(0, tj)));
				}
				pats.push({ id: pid, multipliers: vals });
				return Object.assign({}, n, { demands: null, demandBase: 1, demandPattern: pid });
			});
			tm.patterns = pats;
			m.time = tm;
		}
		// The elevation of a node as a connector's junction should have it.
		function elevOf(n) { return n.type === 'reservoir' ? (typeof n.head === 'number' ? n.head : (n.elev || 0)) : (n.elev || 0); }
		// The case model for breaking link `id` at the start time: the intact network with nothing left out but what the
		// project's drawing leaves out (`drop0`), the broken link kept, and a short wide connector in series with it that
		// closes at the start time. Closing the connector rather than the link itself means a control or rule of the
		// project on the broken link, which may name it, cannot open it again. The connector adds no head loss worth
		// reading and its junction has no demand. `cutIds` are junctions that get no water from the start time on.
		// `id` null: the intact network (no connector).
		function windowCase(id, cutIds) {
			var base = caseModel(model, model.links, drop0), l = null, k, x, conn, tm, ctl, rough, to;
			if (id !== null) { for (k = 0; k < base.links.length; k++) { if (base.links[k].id === id) { l = base.links[k]; break; } } }
			if (l) {
				rough = base.method === 'dw' ? 0.0001 : (base.method === 'manning' ? 0.013 : 140);
				to = null;
				base.nodes.forEach(function (n) { if (n.id === l.to) { to = n; } });
				x = { id: freshId('__cx'), type: 'junction', elev: to ? elevOf(to) : 0, demand: 0, demandBase: 0, demandPattern: null, demands: null, initQuality: 0 };
				conn = { id: freshId('__cc'), type: 'pipe', from: x.id, to: l.to, diameter: 3, roughness: rough, length: 0.01, status: 'open', k: 0 };
				base.nodes = base.nodes.concat([x]);
				base.links = base.links.map(function (q) { return q === l ? Object.assign({}, l, { to: x.id }) : q; }).concat([conn]);
				tm = Object.assign({}, base.time || {});
				ctl = (tm.controls || []).slice();
				// At 0:00 too: a connector closed in the input would leave junctions with no source before the run begins, which
				// both engines refuse to start; a control at time 0 closes it before the first solve in either.
				ctl.push({ link: conn.id, condition: { kind: 'time', seconds: start }, action: { status: 'closed' } });
				tm.controls = ctl;
				base.time = tm;
			}
			base = withDuration(base, runEnd());
			// an instant is always solved: report from the start, so a start off the reporting grid still has its one frame
			if (instant) { base.time = Object.assign({}, base.time, { times: Object.assign({}, base.time.times, { reportStart: start }) }); }
			if (cutIds && Object.keys(cutIds).length) { cutDemandFrom(base, cutIds); }
			return base;
		}
		// The first frame of the window (the one at the start time), where a run's first frame is 0:00.
		function windowFirst(frames) {
			var i;
			if (start === null) { return frames[0]; }
			for (i = 0; i < frames.length; i++) { if (frames[i].t >= start) { return frames[i]; } }
			return frames[0];
		}
		// The caller's solve, with a whole run's one-answer summary (lowest pressures, convergence) read from the
		// frames inside the outage only, so what happens after N hours is judged nowhere.
		function solveClipped(m) {
			return Promise.resolve(opts.solve(m)).then(function (r) {
				var fr, emptied, pressures = {}, hour = {}, bad = false, i, id, p, f, already = {};
				if (!windowed || !r || !r.frames) { return r; }
				fr = clip(r.frames);
				// a tank already at its minimum at the window's first frame was emptied before the outage: it is not this outage's
				// doing, and it must not stop the reading at that first frame
				m.nodes.forEach(function (n) {
					if (n.type === 'tank' && fr.length && emptyOf([fr[0]], { nodes: [n] }, null)) { already[n.id] = true; }
				});
				emptied = emptyOf(fr, m, already);
				for (i = 0; i < fr.length; i++) {
					f = fr[i];
					if (emptied && f.t >= emptied.t && i > 0) { break; }
					if (f.converged === false) { bad = true; }
					for (id in f.pressures) {
						if (!Object.prototype.hasOwnProperty.call(f.pressures, id)) { continue; }
						p = f.pressures[id];
						if (typeof p === 'number' && isFinite(p) && (!(id in pressures) || p < pressures[id])) { pressures[id] = p; hour[id] = f.t; }
					}
				}
				return Object.assign({}, r, { frames: r.frames, pressures: pressures, pressureHour: hour, converged: r.ok === false ? r.converged : !bad });
			});
		}
		function runDigest(r, m, skip) {
			var fr = clip(r.frames), out = { steps: fr.length, lowest: null, belowSeconds: 0, emptyAt: null, stoppedAt: null }, i, j, f, any, p;
			out.emptyAt = emptyOf(fr, m, baseEmpty);
			if (!instant && r.stopped && !(start !== null ? r.stopped.t > windowEnd : (r.stopped.t - (r.frames && r.frames.length ? r.frames[0].t : 0)) > horizon)) {
				out.stoppedAt = r.stopped.t;
				if (!out.emptyAt && r.stopped.tank && !baseEmpty[r.stopped.tank]) {
					out.emptyAt = { id: r.stopped.tank, t: r.stopped.t };
				}
			}
			for (i = 0; i < fr.length; i++) {
				f = fr[i];
				any = false;
				for (j = 0; j < m.nodes.length; j++) {
					if (!isJunction[m.nodes[j].id] || (skip && skip.indexOf(m.nodes[j].id) >= 0)) { continue; }
					p = f.pressures ? f.pressures[m.nodes[j].id] : undefined;
					if (typeof p !== 'number' || !isFinite(p)) { continue; }
					// **THE LOWEST PRESSURE IS READ BEFORE A TANK EMPTIES.** EPANET closes an empty tank, and a
					// junction left with no source reports a head of minus millions of metres: not a pressure
					// anybody can use. From that step on the row says the tank emptied and counts the time.
					if (!(out.emptyAt && f.t >= out.emptyAt.t) && (!out.lowest || p < out.lowest.pressure)) {
						out.lowest = { id: m.nodes[j].id, pressure: p, t: f.t };
					}
					if (p < minPressure && !baseBelow[m.nodes[j].id]) { any = true; }
				}
				// the time spent below is the interval to the next step; the last step is an instant
				if (any && i + 1 < fr.length) { out.belowSeconds += fr[i + 1].t - f.t; }
			}
			return out;
		}

		// Over a whole run the demand not served is the LARGEST, over the reporting steps, of the
		// cut-off junctions' demands in the intact run, and the step it occurs at.
		function unservedOver(rec, cutList) {
			if (!baseFrames) { return; }
			rec.unserved = 0;
			delete rec.unservedAt;
			baseFrames.forEach(function (f) {
				var sum = 0;
				cutList.forEach(function (cid) { var d = f.demands ? f.demands[cid] : 0; sum += (typeof d === 'number' && isFinite(d) && d > 0) ? d : 0; });
				if (sum > rec.unserved) { rec.unserved = sum; rec.unservedAt = f.t; }
			});
		}

		// Solve the case, and where the solve leaves a junction with no water (a pressure of millions of metres
		// below the ground: a flow-control valve at its limit, a PRV or PSV that shut, a check valve that
		// closed) take that junction out and solve again, as the walk of the drawing does for one it can see.
		// Left in, its demand is drawn through the shut link and moves every pressure around it (random
		// network 43 of the audit: 5.7 m on every junction). `extra` lists the junctions found this way.
		function solveDropping(links, drop, always) {
			var extra = [];
			function go(depth) {
				var m = caseModel(model, links, drop);
				if (!always && !depth && !m.nodes.some(function (n) { return isJunction[n.id]; })) { return Promise.resolve({ r: null, m: m, extra: extra }); }
				if (depth && !m.nodes.some(function (n) { return isJunction[n.id]; })) { return Promise.resolve({ r: null, m: m, extra: extra }); }
				solves++;
				return solveOnce(solveClipped, m).then(function (r) {
					var found = [];
					if (badResult(r) || depth >= 8) { return { r: r, m: m, extra: extra }; }
					// One instant: the pressures. A run: the first step only, where nothing has emptied yet; what a
					// tank leaves later has its own account (`run.emptyAt`).
					var at = r.frames ? (windowFirst(r.frames) && windowFirst(r.frames).pressures) : r.pressures;
					m.nodes.forEach(function (n) {
						var p = at ? at[n.id] : undefined;
						if (isJunction[n.id] && typeof p === 'number' && p <= NO_SOURCE_P) { found.push(n.id); }
					});
					if (!found.length) { return { r: r, m: m, extra: extra }; }
					found.forEach(function (id) { drop[id] = true; extra.push(id); });
					return go(depth + 1);
				});
			}
			return go(0);
		}

		// Cut-off junctions left with no source and not themselves one: a consumer or a zero-demand junction has
		// no water; an inflow (negative demand) is a supply, and losing it is not a node without water.
		function starvedIn(cutList) {
			return cutList.filter(function (nid) { return !isInflow[nid]; }).length;
		}

		// AT ONE INSTANT, what the loss leaves without a supply: a junction with demand that the intact
		// network supplied and that no reservoir or supply junction now reaches (a tank-fed zone included), and any
		// supply junction cut off. Over a whole run a tank does supply, for as long as it holds water, and
		// `run.emptyAt` is that account, so the consumers part is not applied there (`baseFrames` is set for a
		// run); a supply junction cut off still is. A junction with no water in the intact network (`drop0`,
		// `baseNoSource`) is nobody's fault. Called again once the solve has added its own cut-off junctions.
		function noSupplyIn(links, cut, good) {
			var reachS, out = [];
			if (!baseFrames) {
				reachS = reachable(model.nodes, links, seedFor(good));
				model.nodes.forEach(function (n) {
					if (!src0[n.id] || reachS[n.id] || drop0[n.id] || baseNoSource[n.id] || cut.indexOf(n.id) >= 0) { return; }
					if (demandOf[n.id] > 0) { out.push(n.id); }
				});
			}
			cut.forEach(function (nid) { if (isInflow[nid] && out.indexOf(nid) < 0) { out.push(nid); } });
			return out;
		}

		// Which tanks count as a source in a solved case: all of them when the outage is not limited, else those
		// whose volume above the minimum lasts `hours` at the outflow this solve gives them (a tank that is
		// filling or idle lasts). A solve with no flows leaves the intact network's answer standing.
		function tankGoodIn(r, m) {
			var good = {};
			if (!hours) { return null; }
			if (!r || !r.flows) { return {}; }   // no flows, no way to say a tank lasts: none counts
			m.nodes.forEach(function (n) {
				var out = 0, q;
				if (n.type !== 'tank') { return; }
				m.links.forEach(function (l) {
					q = r.flows[l.id];
					if (typeof q !== 'number' || !isFinite(q)) { return; }
					if (l.from === n.id) { out += q; } else if (l.to === n.id) { out -= q; }
				});
				if (out <= 1e-9 || tankVolumeAbove(n) / out >= horizon) { good[n.id] = true; }
			});
			return good;
		}

		// A case of a whole run that begins at `start`: the whole network from 0:00 with the broken link closed at the start
		// time and no demand drawn by the junctions it leaves without water. Those are the walk's `cut`, the intact run's
		// own dry junctions (`baseNoSource`) and, found by this solve at the start step (a valve that shut, a check valve
		// that closed), more: each found round is cut off and solved again, as solveDropping does, up to its limit.
		// Neither kind is judged for a pressure, because both engines print a number for a junction nobody can supply.
		function windowRound(id, cut, extra, depth) {
			var cutIds = {}, m;
			cut.forEach(function (k) { cutIds[k] = true; });
			extra.forEach(function (k) { cutIds[k] = true; });
			Object.keys(baseNoSource).forEach(function (k) { cutIds[k] = true; });
			m = windowCase(id, cutIds);
			solves++;
			return solveOnce(solveClipped, m).then(function (r) {
				var found = [], f;
				if (r && !badResult(r) && r.frames && depth < 8) {
					f = windowFirst(clip(r.frames));
					model.nodes.forEach(function (n) {
						var p = f && f.pressures ? f.pressures[n.id] : undefined;
						if (isJunction[n.id] && !drop0[n.id] && !cutIds[n.id] && typeof p === 'number' && (p <= NO_SOURCE_P || p >= 1e6)) { found.push(n.id); }
					});
				}
				if (found.length) { return windowRound(id, cut, extra.concat(found), depth + 1); }
				return { r: r, m: m, extra: extra };
			});
		}
		function solveWindowed(id, cut) { return windowRound(id, cut, [], 0); }

		function breakOne(id) {
			var links, reach, drop = {}, cut = [], unserved = 0, noSupply, rec;
			rec = { id: id };
			if (!linkById[id]) {
				rec.state = STATES.ERROR;
				rec.code = CODES.UNKNOWN_LINK;
				return Promise.resolve(rec);
			}
			rec.type = linkById[id].type;
			links = model.links.filter(function (l) { return l.id !== id; });
			reach = reachable(model.nodes, links);
			if (opts.skipDeadEnds && model.nodes.some(function (n) { return reach0[n.id] && !reach[n.id]; })) {
				rec.skipped = true;
				return Promise.resolve(rec);
			}
			model.nodes.forEach(function (n) {
				if (reach[n.id]) { return; }
				drop[n.id] = true;
				if (isJunction[n.id] && reach0[n.id]) { cut.push(n.id); unserved += demandOf[n.id]; }
			});
			rec.cutOff = cut;
			rec.unserved = unserved;
			rec.starved = starvedIn(cut);
			noSupply = noSupplyIn(links, cut, baseGood);
			// Over a whole run the demand not served is the LARGEST, over the reporting steps, of the
			// cut-off junctions' demands in the intact run, and the step it occurs at.
			unservedOver(rec, cut);
			if (noSupply.length) { rec.noSupply = noSupply; }
			Object.keys(baseNoSource).forEach(function (nid) { drop[nid] = true; });
			return (start !== null ? solveWindowed(id, cut) : solveDropping(links, drop, false)).then(function (o) {
				var r = o.r, m = o.m, bad;
				if (!r) {
					rec.below = [];
					rec.state = (cut.length || noSupply.length) ? STATES.IMPACT : STATES.NONE;
					rec.code = CODES.OK;
					return rec;
				}
				// What the solve found with no water is cut off like the rest, its demand unserved, as EPANET's own
				// report says "disconnected"; it is not a pressure below the minimum. Static only: a run's
				// frames have their own account of a tank that emptied (`run.emptyAt`).
				o.extra.forEach(function (nid) { cut.push(nid); rec.unserved += demandOf[nid]; });
				if (o.extra.length) { unservedOver(rec, cut); rec.starved = starvedIn(cut); }
				if (o.extra.length) { rec.noSource = o.extra.slice(); }   // found by the solve, not by the walk of the drawing
				if (o.extra.length || hours) {
					// a supply junction the solve found cut off is a lost supply too; and the tanks that last the outage are
					// known only from this solve
					noSupply = noSupplyIn(links, cut, tankGoodIn(r, m));
					if (noSupply.length) { rec.noSupply = noSupply; } else { delete rec.noSupply; }
				}
				bad = badResult(r);
				if (bad) {
					rec.state = STATES.ERROR;
					rec.code = bad.code;
					rec.issues = bad.issues;
					return rec;
				}
				rec.below = belowIn(r, m, cut.concat(Object.keys(baseNoSource))).filter(function (b) { return !baseBelow[b.id]; });
				if (r.frames) { rec.run = runDigest(r, m, cut.concat(Object.keys(baseNoSource))); }
				rec.code = CODES.OK;
				rec.state = (cut.length || noSupply.length || rec.below.length || (rec.run && (rec.run.emptyAt || rec.run.stoppedAt))) ? STATES.IMPACT : STATES.NONE;
				return rec;
			}, function (err) {
				rec.state = STATES.ERROR;
				rec.code = CODES.SOLVE_FAILED;
				rec.issues = [];
				rec.thrown = String(err && err.message || err);
				return rec;
			});
		}

		function next(k) {
			if (k >= ids.length) { return Promise.resolve(); }
			if (opts.shouldStop && opts.shouldStop()) { stopped = true; return Promise.resolve(); }
			return breakOne(ids[k]).then(function (rec) {
				processed++;
				if (rec.skipped) { skippedDeadEnds.push(rec.id); } else { results.push(rec); }
				if (opts.onProgress) {
					opts.onProgress({ done: processed, total: ids.length, id: rec.id, result: rec });
				}
				return yieldTo().then(function () { return next(k + 1); });
			});
		}

		return (start !== null ? windowRound(null, [], [], 0) : solveDropping(model.links, drop0, true)).then(function (o) {
			var r = o.r, base = o.m, bad = badResult(r);
			if (bad) { return { ok: false, code: CODES.BASELINE_FAILED, cause: bad.code, issues: bad.issues }; }
			o.extra.forEach(function (nid) { baseNoSource[nid] = true; });
			belowIn(r, base, Object.keys(baseNoSource)).forEach(function (b) { baseBelow[b.id] = true; });
			if (r.frames) {
				baseFrames = clip(r.frames);
				(function () {
					var e = emptyOf(baseFrames, base, null);
					if (e) { baseEmpty[e.id] = true; }
					// every tank empty in the intact run, not only the first
					base.nodes.forEach(function (n) {
						if (n.type === 'tank' && emptyOf(baseFrames, { nodes: [n] }, null)) { baseEmpty[n.id] = true; }
					});
					baseRun = runDigest(r, base, Object.keys(baseNoSource));
					baseRun.times = baseFrames.map(function (f) { return f.t; });
				}());
			} else { baseGood = tankGoodIn(r, base); }
			src0 = reachable(model.nodes, model.links, seedFor(baseGood));
			// Junctions the intact network already leaves without a supply because no tank lasts the outage: nobody's
			// fault in any row, so they are said once instead.
			if (hours && !baseFrames) {
				model.nodes.forEach(function (n) {
					if (isJunction[n.id] && demandOf[n.id] > 0 && reach0[n.id] && !src0[n.id] && !drop0[n.id] && !baseNoSource[n.id]) { baseNoSupply.push(n.id); }
				});
			}
			return next(0).then(function () {
				var byId = {};
				results.forEach(function (rec) { byId[rec.id] = rec; });
				return {
					ok: true,
					results: results,
					byId: byId,
					requested: ids.length,
					processed: processed,
					skippedDeadEnds: skippedDeadEnds,
					minPressure: minPressure,
					outageHours: hours,
					window: start === null ? null : {
						start: start,
						end: horizon !== Infinity ? windowEnd : Math.max(simEnd, start),
						simEnd: simEnd,
						steps: baseRun ? baseRun.times : [],
						extended: !instant && horizon !== Infinity && simEnd > 0 && windowEnd > simEnd,
						instant: instant
					},
					baselineNoSupply: baseNoSupply,
					baselineBelow: Object.keys(baseBelow).length,
					baselineCutOff: baseCut,
					baselineRun: baseRun,
					baselineEmpty: Object.keys(baseEmpty),
					solves: solves,
					stopped: stopped
				};
			});
		}, function (err) {
			return { ok: false, code: CODES.BASELINE_FAILED, cause: CODES.SOLVE_FAILED, issues: [],
				thrown: String(err && err.message || err) };
		});
	}

	// HOW BAD ONE ROW IS, in fire flow's own four tiers so the two reports tint and read alike (Tom,
	// 2026-10-02: "It's of course critical that we have consistent styles throughout the app."):
	//   'fail'    demand left unserved, or any junction left with no source at all (a zero-demand one too,
	//             whatever the minimum; Tom, 2026-12-19) -- the system failed to deliver, as a fire-flow FAIL
	//             does. This holds even when the remainder did not solve, because the loss is known by the walk.
	//   'design'  no junction without a source, but one fell below the minimum, or only an inflow was cut
	//             off -- fire flow's "pushes something else out of limits".
	//   'error'   the remainder did not solve and no demand is known lost.
	//   'none'    nothing was lost.
	var TIERS = ['fail', 'design', 'error', 'none'];
	function severity(r) {
		if (r.unserved > 0 || r.starved > 0 || (r.noSupply && r.noSupply.length > 0) || (r.run && (r.run.emptyAt || r.run.stoppedAt))) { return 'fail'; }
		if (r.state === STATES.ERROR) { return 'error'; }
		if (r.state === STATES.IMPACT) { return 'design'; }
		return 'none';
	}

	// The reading order: what the system loses most first. The tier, then demand not served, then
	// junctions pushed below the minimum, then junctions cut off; ties keep the order they ran in.
	function severityOrder(results) {
		function count(a) { return a ? a.length : -1; }
		return results.map(function (r, i) { return { r: r, i: i, t: TIERS.indexOf(severity(r)) }; }).sort(function (a, b) {
			var da, db;
			if (a.t !== b.t) { return a.t - b.t; }
			da = a.r.unserved || 0; db = b.r.unserved || 0;
			if (da !== db) { return db - da; }
			if (count(a.r.below) !== count(b.r.below)) { return count(b.r.below) - count(a.r.below); }
			if (count(a.r.cutOff) !== count(b.r.cutOff)) { return count(b.r.cutOff) - count(a.r.cutOff); }
			return a.i - b.i;
		}).map(function (x) { return x.r; });
	}

	EngCalcs.lpnEpsRunResult = runResult;
	EngCalcs.lpnEpsTankEmptyAt = tankEmptyAt;
	EngCalcs.lpnCriticalitySweep = sweep;
	EngCalcs.lpnCriticalityStates = STATES;
	EngCalcs.lpnCriticalityCodes = CODES;
	EngCalcs.lpnCriticalityOrder = severityOrder;
	EngCalcs.lpnCriticalitySeverity = severity;
	EngCalcs.lpnCriticalityReachable = reachable;
}());

if (typeof module !== 'undefined' && module.exports) {
	module.exports = EngCalcs;
}
