// lpn-fireflow.js -- the whole-system fire flow sweep (ROADMAP Task 530), computation only.
//
// THE QUESTION, in Tom's words, 2026-08-27: *"Which nodes in my system can provide fire flow
// (available vs required) or alternatively (separate Design question and analysis) provide it
// without causing other nodes to fail or links to have excessive velocity?"* -- and every junction
// comes back Passing, Failing, or causing a Design issue.
//
// So this is a SWEEP over junctions, not a calculation for one hydrant. Two questions are asked of
// every junction and the answers are stored together:
//
//   COMPLIANCE  How much can this junction deliver while it still holds the residual pressure?
//               Flow and pressure trade against each other, so there is no closed form -- it is a
//               SEARCH. Put a demand on the junction, solve, read its pressure, bisect.
//   DESIGN      With the REQUIRED flow drawn here, does anything else in the chosen scope fall
//               below its minimum pressure or run above its velocity limit?
//
// **RAW NODES. The demand goes on the junction itself and no hydrant is modelled** (Tom,
// 2026-08-27: *"If the modelled assembly is an innovation, I would rather not ship it... Why build
// something that nobody is asking for?"*). It is also what both inspectable tools do -- WaterCAD by
// default, and OptiWater's FireFlow steps demand at the node itself. A blanket assembly model
// imposes one guessed hydrant on every junction in the system at once. The modelled assembly is
// built and lives on the `fire-flow` branch; it is not shipping. `LOSS_ACCOUNTING` below names what
// this file does instead, as a value, so the interface can state it rather than imply it.
//
// **ONE RUN, ONE STORED RESULT SET, TWO REPORTS.** Two buttons would ask the user to choose between
// the two questions before they can see what either says, and the three-state colouring needs both
// answers for every junction at once.
//
// PURE, like js/lpn-geom.js and js/lpn-collide.js: values in, values out. No DOM, no `doc`, no
// settings, no language strings, no engine of its own. Everything here is SI -- m3/s, metres of
// head, m/s -- and every imperial number is converted HERE, once, in a derivation that stays
// visible rather than as a typed-in decimal.
//
// WHAT THIS FILE DELIBERATELY IS NOT:
//   * It is not an interface. A result carries machine-readable codes and numbers; the wording,
//     the units and the colours are somebody else's job.
//   * It does not choose an engine. The solve is INJECTED (options.solve) -- the native solver is
//     synchronous and EPANET's returns a promise, and a network holding a PRV/PSV/FCV is routed to
//     EPANET whatever the preference says. Which of those applies is the caller's business.
//   * It never touches the caller's model. Every probe is made on a COPY, and the copy's node
//     objects are copies too, so the one field this file writes -- a probe demand -- cannot reach
//     the document the caller assembled it from. That is also why nothing here needs to know about
//     setProp(): it writes no element property at all, and the results live in a record of their
//     own beside the document rather than on it.
//   * sweep() has NO TIME DIMENSION. US practice loads fire flow onto maximum-day demand and
//     evaluates one steady-state condition. The caller hands over the model for the one condition
//     it wants tested and says so in the interface. A whole run is sweepSteps(), below: the same
//     sweep once per reporting step, built by the caller, each junction's worst kept.

var EngCalcs = (typeof require === 'function' && typeof module !== 'undefined')
	? require('./PipeHydraulics.lib.js')
	: (EngCalcs || {});

(function () {
	'use strict';

	// ---------------------------------------------------------------------------
	// UNIT BRIDGE -- the boundary, and the only place imperial appears
	// ---------------------------------------------------------------------------
	//
	// The conventions this feature is built on are American and are stated in psi and gpm. The
	// house rule is SI throughout with conversion at the boundary, so the conversions happen once,
	// here, DERIVED from the suite's exact definitions (CLAUDE.md: ft = 0.3048 m,
	// gal = 3.785411784 L, lbf = 4.4482216152605 N) rather than retyped as decimals.
	var M_PER_FT = 0.3048,
		M3_PER_GAL = 3.785411784e-3;

	// Pressure in psi -> head in metres of water. Exported because a caller that wants to offer
	// "20 psi" in an interface must convert with THIS function, not its own.
	function psiToHead(psi) {
		// On EPANET's psi per foot, the one this page's pressures are shown in (PipeHydraulics.lib.js).
		return psi * M_PER_FT / EngCalcs.EPANET_PSI_PER_FT;
	}
	function gpmToSI(gpm) {
		return gpm * M3_PER_GAL / 60;
	}

	// **HOW HYDRANT LOSSES ARE ACCOUNTED FOR, AS A VALUE RATHER THAN AS A SILENCE** (Tom,
	// 2026-08-25: *"I want to be very explicit and transparent, maybe even selectable, about how we
	// account if at all for hydrant losses beyond the node."*). There is exactly one method here
	// and it is the profession's default: none at all. The flow reported is the flow AT THE
	// JUNCTION, with nothing modelled between the main and the pumper nozzle -- so a real hydrant
	// on a real lateral delivers less than this says. The result set carries this string so the
	// interface has to state it rather than leave the reader to assume.
	var LOSS_ACCOUNTING = 'raw-node';

	var DEFAULTS = {
		// 20 psi residual: the AWWA M31 / NFPA 291 convention for available fire flow.
		residualPsi: 20,

		// The search ceiling. 10,000 gpm is about 6.7x the ISO single-hydrant credit cap and far
		// past any real hydrant. A junction whose pressure still holds there is reported as
		// delivering AT LEAST the ceiling; the ceiling is never presented as the answer.
		maxFlow: gpmToSI(10000),

		// Stop bisecting when the bracket is this narrow, relative to the ceiling. 1e-4 of
		// 10,000 gpm is 1 gpm -- far finer than any fire-flow number is ever quoted to.
		flowTol: 1e-4
	};

	// ISO caps the credit given to a single hydrant at 1,500 gpm whatever the hydraulics say.
	// REPORTED AS A NOTE BESIDE THE COMPUTED NUMBER, NEVER SILENTLY CLAMPED: a clamped number is a
	// lie with a tidy face, while a computed number the reader is told to cap is the truth.
	var ISO_SINGLE_HYDRANT_CAP = gpmToSI(1500);

	// ---------------------------------------------------------------------------
	// The three states, and the fourth thing that is not a state
	// ---------------------------------------------------------------------------
	//
	// Tom asked for every junction to be highlighted Passing, Failing, or causing a Design issue.
	// A junction whose solve did not produce an answer is none of those three, and calling it a
	// failure would report a broken model as a starved neighbourhood. So it is named, it is
	// counted, and the interface can say how many junctions it could not answer for.
	//
	// The four are exhaustive and mutually exclusive by construction: sweep() assigns exactly one
	// to every junction it was given, and dev/lpn-spike/fireflow-harness.js asserts the partition.
	var STATES = {
		PASS: 'pass',       // available >= required, and nothing in scope was hurt by drawing it
		FAIL: 'fail',       // available < required -- this junction cannot deliver the fire flow
		DESIGN: 'design',   // available >= required, but drawing it breaks something else in scope
		ERROR: 'error'      // no answer: the network did not solve or did not settle
	};

	// Every outcome is NAMED, and no failure is ever a number.
	//
	// BELOW_AT_REST is the one worth reading twice. "There is no available fire flow" must never
	// come back as 0 gpm, because THE QUESTION HAS NO ANSWER RATHER THAN AN ANSWER OF ZERO:
	// available fire flow is DEFINED as the flow at which the junction still holds the residual,
	// and if the residual is already unmet with nothing drawn, no flow satisfies the definition.
	// The state is FAIL -- the junction certainly cannot deliver the required flow -- but the
	// record carries no `available` field at all, and the code says why.
	var CODES = {
		OK: 'ok',
		AT_LEAST: 'search-ceiling-reached',
		BELOW_AT_REST: 'below-residual-at-rest',
		NOT_A_JUNCTION: 'node-not-a-junction',
		UNKNOWN_NODE: 'node-not-found',
		NO_CONVERGENCE: 'solve-did-not-converge',
		SOLVE_FAILED: 'solve-reported-issues',
		STOPPED: 'stopped'
	};

	// ---------------------------------------------------------------------------
	// The copy
	// ---------------------------------------------------------------------------
	//
	// ONE copy per sweep, not one per probe: the only thing a probe writes is a single node's
	// demand, and it is put back before the next junction is tested. Copying 225 nodes sixteen
	// times per junction would cost more than the solves.
	//
	// The node objects are copied too, so `demand = q` below writes to this file's own object and
	// can never reach the model the caller assembled. Links are shared by reference and are never
	// written -- a solver may cache a friction factor on one (js/lpn-solver.js writes `link.f`
	// under Darcy-Weisbach), which is the same thing an ordinary solve does to the same objects.
	function copyModel(model) {
		var out = {}, key;
		for (key in model) {
			if (Object.prototype.hasOwnProperty.call(model, key)) { out[key] = model[key]; }
		}
		out.nodes = model.nodes.map(function (n) {
			var c = {}, k;
			for (k in n) { if (Object.prototype.hasOwnProperty.call(n, k)) { c[k] = n[k]; } }
			return c;
		});
		out.links = model.links.slice();
		return out;
	}

	// ---------------------------------------------------------------------------
	// Yielding, so a sweep of minutes is not a frozen page
	// ---------------------------------------------------------------------------
	//
	// The native solver is SYNCHRONOUS, so a promise chain over it runs entirely in microtasks and
	// never gives the browser a frame: the progress line would not paint and the Stop button would
	// not answer. A macrotask between junctions is what makes both work. It is one timer per
	// junction, not per solve -- at ~16 solves a junction the timer is a rounding error, and
	// yielding per solve measurably lengthened the sweep.
	//
	// Overridable so a harness can run without timers; absent a scheduler this degrades to a
	// microtask and the answers are identical.
	function defaultYield() {
		if (typeof setTimeout === 'function') {
			return new Promise(function (resolve) { setTimeout(resolve, 0); });
		}
		return Promise.resolve();
	}

	function solveOnce(solve, m) {
		return Promise.resolve().then(function () { return solve(m); });
	}

	// ---------------------------------------------------------------------------
	// One junction
	// ---------------------------------------------------------------------------
	//
	// THE ORDER OF THE PROBES IS THE DESIGN, and it is what makes the design half nearly free.
	//
	// The roadmap's own cost note assumed the side-effect readings would have to come from an
	// extra solve, because the bisection's last iterate is at the AVAILABLE flow while the design
	// question is asked at the REQUIRED one. That is true of a bisection that starts at the
	// ceiling. Probing the REQUIRED flow FIRST answers both at once:
	//
	//   probe(0)         static pressure, and the at-rest test
	//   probe(required)  the compliance verdict outright (does it hold the residual at the flow the
	//                    code asks for?) AND every reading the design half needs, at exactly the
	//                    flow the design question is asked at
	//   probe(ceiling)   is the answer past any real hydrant?
	//   bisect           between whichever pair of those brackets the answer
	//
	// So the design half costs NO extra solve, and the compliance verdict is known after three.
	// The bisection that follows is only there to put a NUMBER on the available flow.
	function testJunction(ctx, node) {
		var solves = 0,
			required = ctx.requiredFor(node.id),
			residual = ctx.residual,
			maxFlow = ctx.maxFlow,
			base = (typeof node.demand === 'number' && isFinite(node.demand)) ? node.demand : 0,
			rec = {
				id: node.id,
				required: required,
				residual: residual,
				baseDemand: base
			};

		// **THE FIRE FLOW IS DRAWN IN ADDITION TO WHAT THIS JUNCTION ALREADY USES.** A fire is not
		// a substitute for the neighbourhood's ordinary demand; it is on top of it. That is what
		// every agency's max-day-plus-fire-flow criterion means, and it is what both inspectable
		// tools do.
		//
		// **AND THE FIRE FLOW IS NEVER MULTIPLIED** (Tom, 2026-10-18: *"If base demand is 100, fire
		// flow is 1000, and multiplier is 3.0, the fire flow analysis flow needs to be 1300, not
		// 3300."*). `base` already carries the demand multiplier and the pattern: assembleModel()
		// puts them in, and a one-instant solve hands EPANET no Demand Multiplier of its own. Should
		// the engine ever be left to multiply instead, `q` must be divided by that multiplier here.
		// dev/lpn-spike/fireflow-multiplier-harness.js holds it in both engines.
		function probe(q) {
			node.demand = base + q;
			solves++;
			return solveOnce(ctx.solve, ctx.model).then(function (r) {
				return { q: q, result: r, pressure: r && r.pressures ? r.pressures[node.id] : undefined,
					deficit: r && r.demandDeficits && typeof r.demandDeficits[node.id] === 'number' ? r.demandDeficits[node.id] : 0 };
			});
		}

		// **THE JUNCTION HOLDS ITS RESIDUAL ONLY IF THE FIRE FLOW IS DELIVERED IN FULL.** Under a
		// pressure-driven demand model a junction below its required pressure receives LESS than it
		// asks for, and its pressure then sits at the residual while the hydrant delivers a fraction
		// of what was drawn: a flow no pumper could take, reported as available (measured, Net3 with
		// a 40 psi required pressure: 5,463 gpm more than EPANET with the fire taken in full). Under
		// a demand-driven model `deficit` is 0 and this is the pressure test alone.
		//
		// **THE TOLERANCE IS THE SOLVE'S OWN.** Both engines settle to a relative flow accuracy of
		// 1e-3 and report the shortfall in L/s, so a shortfall under that fraction of what was asked
		// is not a shortfall (the harness holds it at the required pressure plus 0.01 m).
		//
		// **A JUNCTION ALREADY SHORT OF ITS OWN DEMAND WITH NO FIRE HAS NO ANSWER.** One and the same
		// pressure scales every demand at the node, so the fire flow is delivered in the same
		// fraction as the base demand: with the base short, no added flow is delivered in full,
		// and EPANET agrees (its pressure at any small flow gives the fire the same fraction). That
		// is a fail with no number, the code stating why, not an available flow of nearly zero.
		var deficitTol = (typeof ctx.deficitTol === 'number' && ctx.deficitTol > 0) ? ctx.deficitTol : 1e-3;
		function short(p) { return p.deficit > 1e-9 + deficitTol * Math.abs(base + p.q); }
		function holds(p) { return p.pressure >= residual && !short(p); }

		// A trial that did not produce a trustworthy pressure is NAMED, never folded into the
		// search as though it meant "cannot deliver". A non-converged solve is not a small flow; it
		// is an unknown one, and reporting it as a flow would be inventing an answer.
		function bad(p) {
			if (!p.result || !p.result.ok) {
				return { code: CODES.SOLVE_FAILED, issues: (p.result && p.result.issues) || [] };
			}
			if (!p.result.converged) { return { code: CODES.NO_CONVERGENCE }; }
			if (!isFinite(p.pressure)) { return { code: CODES.SOLVE_FAILED, issues: [] }; }
			return null;
		}
		function errorOut(problem, q) {
			rec.state = STATES.ERROR;
			rec.code = problem.code;
			rec.issues = problem.issues || [];
			rec.flowAtFailure = q;
			rec.solves = solves;
			return rec;
		}

		var baseline = null, reqProbe = null;
		return probe(0).then(function (rest) {
			var problem = bad(rest);
			if (problem) { return errorOut(problem, 0); }
			rec.staticPressure = rest.pressure;
			if (ctx.design) { baseline = ctx.restBaseline(rest.result, node.id); }

			// Available fire flow is the flow at which this junction still holds the residual. If
			// the residual is already unmet with nothing drawn, NO SUCH FLOW EXISTS -- the network
			// fails the criterion before a hydrant is opened. That is a FAIL with no number, not an
			// available flow of zero, and the record carries no `available` field to say so.
			if (rest.pressure < residual || short(rest)) {
				rec.state = STATES.FAIL;
				rec.code = CODES.BELOW_AT_REST;
				if (rest.pressure >= residual) { rec.reason = 'demand-short'; }   // holds the residual, yet is not given its own demand
				// **THE DESIGN QUESTION IS STILL WORTH ASKING HERE, AND TOM ASKED FOR IT** (2026-09-02):
				// *"What if I want a full system report, and node 99 doesn't need fire flow or barely
				// fails, but some other nearby demand draws 99 down unless a PRV or PSV is installed.
				// Wouldn't I want to know that even though 99 failed its own flow test?"*
				//
				// This branch used to return here, so a junction that failed at rest was the ONE case
				// with no drawdown reading at all -- and it is the case a system-wide report most wants
				// one for. Compliance is already decided and nothing below can change it; what the extra
				// probe buys is the answer to a DIFFERENT question, which is the whole premise of the
				// design half.
				//
				// **IT COSTS ONE MORE SOLVE PER STATIC-FAILING JUNCTION, and only for those.** A network
				// where nothing fails at rest is unchanged. Guarded, because this is the one probe whose
				// solve is genuinely likely to fail: drawing a fire flow at a junction that cannot hold
				// its residual with nothing running can drive the network somewhere the solver will not
				// follow. If it does fail we say so rather than invent an effect list.
				if (ctx.design) {
					return probe(required).then(function (atReq) {
						if (!bad(atReq)) { rec.effects = ctx.sideEffects(atReq.result, node.id, baseline); }
						rec.solves = solves;
						return rec;
					}, function () { rec.solves = solves; return rec; });
				}
				rec.solves = solves;
				return rec;
			}

			return probe(required).then(function (atReq) {
				var problem2 = bad(atReq);
				if (problem2) { return errorOut(problem2, required); }
				// THE COMPLIANCE VERDICT, from this one solve. Everything after it is arithmetic
				// about how much MORE (or less) than the requirement is there.
				reqProbe = atReq;
				rec.holdsAtRequired = holds(atReq);
				rec.pressureAtRequired = atReq.pressure;
				// **AND THE DESIGN READINGS, TAKEN AT THE REQUIRED FLOW, WHICH IS THE FLOW THE
				// DESIGN QUESTION IS ASKED AT.** Taken whether or not the junction passes, and no
				// extra solve is spent either way -- `atReq.result` is the solve that answered the
				// compliance question, read a second time.
				//
				// *(Corrected 2026-09-02. This said "where it fails, `sideEffects` is simply not
				// consulted", which the line below plainly contradicts: the only condition on it is
				// `ctx.design`. The false comment nearly cost a reader the right answer to "which
				// cells should a failing row blank" -- the answer is none, because a failing
				// junction IS measured for what it would pull down.)*
				if (ctx.design) {
					rec.effects = ctx.sideEffects(atReq.result, node.id, baseline);
					// the elements left out at rest, counted again in THIS fire's own solve: a fire can slow a pipe or lift a pressure
					rec.stillOut = ctx.restStill(atReq.result, node.id, baseline);
				}

				// **A FLOOR, WHEN THIS IS NOT THE FIRST STEP OF A WHOLE-RUN SWEEP.** The caller keeps
				// each junction's lowest available flow from the steps already done; this step can only
				// matter if it goes BELOW that. So the search stops as soon as the floor is shown to hold
				// here, and the record says so (`floorHeld`). The minimum over the steps is exact.
				var floor = ctx.floorFor ? ctx.floorFor(node.id) : undefined,
					topQ = maxFlow, held = null, skipTop = false;
				if (typeof floor === 'number' && floor < maxFlow) {
					if (rec.holdsAtRequired) {
						if (floor <= required) { held = required; } else { topQ = floor; }
					} else if (floor <= 0) {
						held = 0;
					} else if (floor < required) {
						topQ = floor;
					} else {
						skipTop = true;
					}
				}
				if (held !== null) {
					rec.available = held;
					rec.floorHeld = true;
					rec.code = CODES.OK;
					rec.solves = solves;
					return finish(rec);
				}
				if (skipTop) { return Promise.resolve(null).then(function () { return afterTop(null); }); }
				return probe(topQ).then(afterTop);

				function afterTop(top) {
					var problem3 = top ? bad(top) : null, lo, hi, loPressure;
					if (problem3) { return errorOut(problem3, topQ); }

					// The residual still holds at a flow past any real hydrant. Report AT LEAST the
					// ceiling; never report the ceiling as though the search had found it.
					if (top && holds(top)) {
						rec.available = topQ;
						if (topQ === maxFlow) {
							rec.atLeast = true;
							rec.code = CODES.AT_LEAST;
						} else {
							rec.floorHeld = true;
							rec.code = CODES.OK;
						}
						rec.residualAt = top.pressure;
						rec.solves = solves;
						return finish(rec);
					}

					// Step 3: bisect. `lo` always MEETS the residual and `hi` always fails, so the
					// answer reported is `lo` -- the largest flow KNOWN to hold the residual.
					// Erring on the low side is the right direction for a fire-flow number.
					//
					// The bracket starts already halved by the probe at the required flow, which is
					// why the requirement is tested before the ceiling and not after it.
					if (rec.holdsAtRequired) {
						lo = required; loPressure = atReq.pressure; hi = topQ;
					} else {
						lo = 0; loPressure = rest.pressure; hi = (topQ < required) ? topQ : required;
					}

					// **A BRACKET'S MIDPOINT IS ARBITRARY, SO A MIDPOINT THAT WILL NOT SETTLE IS NOT THE
					// JUNCTION'S ANSWER.** A valve sitting on the edge of changing state can leave the
					// built-in solver cycling at one exact flow while the flows either side settle (the
					// audit's seed 9: a PSV at 0.288 m3/s, every neighbouring flow converged). The probe
					// is moved a few percent of the bracket and tried again, twice at most; the flows at
					// the ends (rest, required, ceiling) are fixed by the question and are never moved.
					function midProbe(k, first) {
						var q = (lo + hi) / 2 + (hi - lo) * [0, 0.03, -0.045][k];
						return probe(q).then(function (p) {
							var b = bad(p);
							// not settling, or an engine refusal that names no input fault (EPANET's unbalanced
							// stop at one flow), is the cycling this retries; a refusal that names one is not
							if (b && k < 2 && (b.code === CODES.NO_CONVERGENCE || (b.code === CODES.SOLVE_FAILED && !(b.issues && b.issues.length)))) {
								return midProbe(k + 1, first === undefined ? q : first);
							}
							if (b && first !== undefined) { p.firstQ = first; }
							return p;
						});
					}
					function step() {
						var aborted = null;
						if (hi - lo <= ctx.flowTol * maxFlow) {
							rec.available = lo;
							rec.code = CODES.OK;
							rec.residualAt = loPressure;
							rec.bracket = { low: lo, high: hi };
							rec.solves = solves;
							return finish(rec);
						}
						return midProbe(0).then(function (p) {
							var b = bad(p);
							if (b) { aborted = b; rec.firstFlow = p.firstQ; return errorOut(aborted, p.q); }
							if (holds(p)) { lo = p.q; loPressure = p.pressure; }
							else { hi = p.q; }
							return step();
						});
					}
					return step();
				}
			});
		}).then(function (out) {
			// The probe demand is put back whatever happened, including on an error path: the next
			// junction's answers would otherwise be taken with this one's fire still burning.
			node.demand = base;
			return out;
		});

		// The three states, decided in ONE place from the two answers. Compliance first: a junction
		// that cannot deliver the flow is Failing whatever it does to its neighbours, because the
		// design question is not asked at a flow that cannot be drawn.
		function finish(r) {
			if (!(r.available >= r.required)) {
				r.state = STATES.FAIL;
			} else if (r.effects && (r.effects.nodes.length || r.effects.links.length)) {
				r.state = STATES.DESIGN;
			} else {
				r.state = STATES.PASS;
			}
			if (!ctx.design || ctx.limitOff || !(r.available > 0) || !(ctx.design.nodes.length || ctx.design.links.length)) { return r; }
			// a solve that throws or is refused in the limit search leaves the limit out and the junction's own answer as it was
			return limitSearch(r).then(function () { r.solves = solves; return r; },
				function () { delete r.limit; delete r.limitChecked; r.solves = solves; return r; });
		}

		// **THE JUNCTION THAT GIVES OUT FIRST, AND THE FLOW AT WHICH IT DOES** (Tom, 2026-12-21:
		// "Yes. Good research and initiative."; WaterGEMS's system pressure limit). The largest
		// flow, at most the available flow, at which no OTHER junction in the design scope that
		// held the minimum with no fire falls under it, found by a bisection on that predicate.
		// `rec.limit` is { id, flow, pressure } only when a neighbour gives out BELOW the available
		// flow, so a junction limited by itself has none. The flow is the largest KNOWN to hold,
		// as the available flow is; the id is the lowest junction at the smallest flow known to
		// break it. A pipe over its velocity limit also ends it: `limit.id` is then a PIPE id and `limit.kind` is 'link' ('node' for a junction).
		// Every consumer reads only `limit.flow` (the table cell, the sort, the every-step minimum `limits[id]` and `limitFloorFor`). The search stops at the available flow, so a flow
		// above the junction's own minimum pressure is never reported: no `limit` means nothing fails up to the available flow.
		// Monotone in flow, as the available flow's own search assumes.
		function limitSearch(r) {
			var lo = 0, hi = r.available, hiViol = null, tol = ctx.flowTol * maxFlow, w0, cap;
			function viol(p) {
				var e = ctx.sideEffects(p.result, node.id, baseline), w = null;
				e.nodes.forEach(function (x) { if (!w || x.pressure < w.pressure) { w = x; } });
				// a pipe over its velocity limit ends the flow too, when no junction does (Tom, 2026-12-29: Highest flow with no system failures)
				if (!w) { e.links.forEach(function (x) { if (!w || x.velocity > w.velocity) { w = x; } }); }
				return w;
			}
			// a midpoint the solver will not settle is moved a little, twice, as the available
			// flow's search does; a limit that cannot be found is left out, never guessed
			function at(q, k) {
				return probe(q + (hi - lo) * [0, 0.03, -0.045][k]).then(function (p) {
					var b = bad(p);
					if (b && k < 2 && (b.code === CODES.NO_CONVERGENCE || (b.code === CODES.SOLVE_FAILED && !(b.issues && b.issues.length)))) { return at(q, k + 1); }
					return p;
				});
			}
			function step() {
				// Stop is honoured here too: a stopped junction keeps its own answer and no limit
				if (ctx.shouldStop && ctx.shouldStop()) { return Promise.resolve(); }
				if (hi - lo <= tol) {
					if (hiViol) { r.limit = { id: hiViol.id, kind: hiViol.velocity !== undefined ? 'link' : 'node', flow: lo, pressure: hiViol.pressure, velocity: hiViol.velocity }; }
					r.limitChecked = true;
					return Promise.resolve();
				}
				return at((lo + hi) / 2, 0).then(function (p) {
					var w;
					if (bad(p)) { return null; }
					w = viol(p);
					if (w) { hi = p.q; hiViol = w; } else { lo = p.q; }
					return step();
				});
			}
			function afterHi(p) {
				var w;
				if (!p || bad(p)) { return null; }
				w = viol(p);
				if (!w) { r.limitChecked = true; return null; }        // nobody falls below it before the flow tested
				hiViol = w;
				return step();
			}
			// the required flow's own solve already answers the question there
			if (reqProbe && !bad(reqProbe) && reqProbe.q <= hi) {
				w0 = viol(reqProbe);
				if (w0) { hi = reqProbe.q; hiViol = w0; return step(); }
				lo = reqProbe.q;
				if (lo >= hi) { r.limitChecked = true; return Promise.resolve(); }
			}
			// **IN A WHOLE RUN** only a limit lower than the lowest found in the steps before can matter,
			// so the question is asked up to that flow and no further: a step that is clean there costs one solve.
			cap = ctx.limitFloorFor ? ctx.limitFloorFor(node.id) : undefined;
			if (typeof cap === 'number' && cap < hi) { hi = cap; if (lo >= hi) { r.limitChecked = true; return Promise.resolve(); } }
			return probe(hi).then(afterHi);
		}
	}

	/**
	 * EngCalcs.lpnFireFlowSweep(model, options) -> Promise<resultSet>
	 *
	 * options:
	 *   solve        REQUIRED function(model) -> result | Promise<result>, in lpnSolve's shape
	 *   junctions    REQUIRED array of node ids to test. THE CALLER CHOOSES THE SET -- this file
	 *                never decides what "the system" means, and there is no automatic radius and no
	 *                stop-when-the-drawdown-is-small rule anywhere in it.
	 *   required     REQUIRED fire flow in m3/s: a number for every junction, or a function(id).
	 *   residual     metres of head every tested junction must hold; omit for 20 psi.
	 *   design       omit or null for the compliance half alone. To ask the design question, pass
	 *                { nodes: [ids], links: [ids], minPressure: m, maxVelocity: m/s } -- the SET is
	 *                the caller's, picked before the run.
	 *   maxFlow      search ceiling, SI. flowTol: bracket tolerance relative to it.
	 *   onProgress   function({ done, total, id, result, modes }) after every junction. `modes`
	 *                is the running INDEPENDENT tally the report reads; see the note at its
	 *                increment for why it is not `counts`.
	 *   shouldStop   function() -> true to abandon the sweep between junctions, and between the solves of one junction's limit search. The results already
	 *                taken are returned, and `stopped` says so -- a stopped sweep is a partial
	 *                answer, never a discarded one.
	 *   yield        function() -> Promise, called between junctions. See defaultYield().
	 *   unsupplied   true: an id on the model's `omitted` list (no open pipe reaches it) is a junction with no water, not an error.
	 *   deficitTol   relative tolerance on a pressure-driven junction's demand shortfall; omit for 1e-3, the engines' own accuracy.
	 *
	 * The result set carries { ok, results, byId, counts, order, solves, stopped, residual,
	 * lossAccounting, isoCap }.
	 */
	function sweep(model, options) {
		var opts = options || {},
			m,
			byId = {},
			ids = opts.junctions || [],
			residual = (typeof opts.residual === 'number' && isFinite(opts.residual))
				? opts.residual : psiToHead(DEFAULTS.residualPsi),
			maxFlow = (typeof opts.maxFlow === 'number' && opts.maxFlow > 0)
				? opts.maxFlow : DEFAULTS.maxFlow,
			flowTol = (typeof opts.flowTol === 'number' && opts.flowTol > 0)
				? opts.flowTol : DEFAULTS.flowTol,
			design = opts.design || null,
			yieldTo = opts.yield || defaultYield,
			results = [],
			counts = { pass: 0, fail: 0, design: 0, error: 0 },
			// Independent of `counts`: a junction may appear in BOTH fire and design. See the note
			// at the increment.
			modes = { fire: 0, design: 0, clean: 0, strict: 0 },
			totalSolves = 0,
			stopped = false,
			ctx,
			i;

		if (typeof opts.solve !== 'function') {
			// A wiring error, not a network result: there is no honest answer to return.
			throw new TypeError('lpnFireFlowSweep: options.solve must be a function(model) ' +
				'returning a solve result or a promise of one. The engine is the caller\'s choice.');
		}
		if (typeof opts.required !== 'function' && !(opts.required > 0)) {
			throw new TypeError('lpnFireFlowSweep: options.required must be a flow in m3/s, or a ' +
				'function(id) returning one. There is no default fire flow requirement; it comes ' +
				'from a code or a standard and only the caller knows which.');
		}

		m = copyModel(model);
		for (i = 0; i < m.nodes.length; i++) { byId[m.nodes[i].id] = m.nodes[i]; }

		ctx = {
			model: m,
			solve: opts.solve,
			residual: residual,
			maxFlow: maxFlow,
			flowTol: flowTol,
			deficitTol: opts.deficitTol,
			omitted: (function () { var o = {}; (m.omitted || []).forEach(function (id) { o[id] = true; }); return o; }()),
			design: design,
			limitOff: opts.limitSearch === false,
			shouldStop: opts.shouldStop,
			floorFor: typeof opts.floorFor === 'function' ? opts.floorFor : null,
			requiredFor: typeof opts.required === 'function'
				? opts.required
				: function () { return opts.required; },
			// **WHAT DRAWING THE REQUIRED FLOW HERE DID TO EVERYTHING ELSE IN SCOPE.** The tested
			// junction is excluded from the node list by construction: it is expected to be pulled
			// down -- that is what the residual criterion is FOR -- and counting it as its own
			// casualty would report every passing junction as a design issue.
			//
			// **AN ELEMENT ALREADY OUTSIDE ITS LIMIT WITH NO FIRE DRAWN IS NOT THE FIRE'S DOING**
			// (Tom, 2026-12-21: "Yes. Good research and initiative."). `skip` is the set of ids
			// `sideEffects()` returned for the no-fire solve; they are left out here, so only a
			// junction the fire pushes under the minimum, or a pipe it pushes over the velocity
			// limit, counts against it. Net3 at 0:00 has four junctions under 20 psi at rest, and
			// before this every other junction of its 92 read "design" because of them.
			sideEffects: function (result, testedId, skip) {
				// `low` and `fast` are the lowest pressure among the other junctions in scope and the highest velocity in any pipe in
				// scope, whether or not either is past its limit (the elements left out as already outside it with no fire excepted,
				// as they are from the lists): the System effect at fire flow columns read them from this one solve.
				var out = { nodes: [], links: [], low: null, fast: null }, j, id, p, v;
				if (!result || !result.pressures) { return out; }
				for (j = 0; j < design.nodes.length; j++) {
					id = design.nodes[j];
					if (id === testedId) { continue; }
					if (skip && skip.nodes[id]) { continue; }
					p = result.pressures[id];
					if (typeof p === 'number' && isFinite(p) && (!out.low || p < out.low.pressure)) { out.low = { id: id, pressure: p }; }
					if (typeof p === 'number' && isFinite(p) && p < design.minPressure) {
						out.nodes.push({ id: id, pressure: p });
					}
				}
				for (j = 0; j < design.links.length; j++) {
					id = design.links[j];
					if (skip && skip.links[id]) { continue; }
					v = result.velocities ? result.velocities[id] : undefined;
					if (typeof v === 'number' && isFinite(v) && (!out.fast || v > out.fast.velocity)) { out.fast = { id: id, velocity: v }; }
					if (typeof v === 'number' && isFinite(v) && v > design.maxVelocity) {
						out.links.push({ id: id, velocity: v });
					}
				}
				return out;
			}
		};

		// What the no-fire solve already has outside its limits, as id sets for `sideEffects()`, and
		// the union over the whole sweep for the report to say once.
		ctx.atRest = { nodes: {}, links: {} };
		ctx.restBaseline = function (result, testedId) {
			var eff = ctx.sideEffects(result, testedId), skip = { nodes: {}, links: {} };
			eff.nodes.forEach(function (e) { skip.nodes[e.id] = true; ctx.atRest.nodes[e.id] = e.pressure; });
			eff.links.forEach(function (e) { skip.links[e.id] = true; ctx.atRest.links[e.id] = e.velocity; });
			// the tested junction is never in its own effects, but its own state at rest is still said once
			var own = result && result.pressures ? result.pressures[testedId] : undefined;
			if (design.nodes.indexOf(testedId) >= 0 && typeof own === 'number' && isFinite(own) && own < design.minPressure) { ctx.atRest.nodes[testedId] = own; }
			return skip;
		};

		// How many of the elements `restBaseline` left out are still beyond their limit in this solve, the tested junction itself excepted.
		ctx.restStill = function (result, testedId, skip) {
			var n = 0, id, p, v;
			if (!result || !skip) { return 0; }
			for (id in skip.nodes) {
				p = result.pressures ? result.pressures[id] : undefined;
				if (id !== testedId && typeof p === 'number' && isFinite(p) && p < design.minPressure) { n++; }
			}
			for (id in skip.links) {
				v = result.velocities ? result.velocities[id] : undefined;
				if (typeof v === 'number' && isFinite(v) && v > design.maxVelocity) { n++; }
			}
			return n;
		};

		function record(rec) {
			results.push(rec);
			totalSolves += rec.solves || 0;
			counts[rec.state]++;
			// **THE MODE COUNTS ARE INDEPENDENT AND THE STATE COUNTS ARE NOT** (Tom, 2026-09-02,
			// asking for a Failure modes column with two words in it). `rec.state` is decided in one
			// place and is exclusive -- a junction that misses its fire flow is FAIL and is never
			// also counted as DESIGN, even when it pulled half the town down doing it. That was
			// invisible while the table printed one verdict; with the two modes side by side in
			// every row, a summary counting the exclusive states would visibly disagree with the
			// rows above it. So both are carried, and the report reads the modes.
			if (rec.available === undefined || !(rec.available >= rec.required)) { modes.fire++; }
			if (rec.effects && (rec.effects.nodes.length || rec.effects.links.length)) { modes.design++; }
			if (rec.state !== STATES.ERROR
				&& rec.available !== undefined && rec.available >= rec.required
				&& !(rec.effects && (rec.effects.nodes.length || rec.effects.links.length))) {
				modes.clean++;
			}
			if (contribution(rec).strict) { modes.strict++; }
			if (opts.onProgress) {
				opts.onProgress({ done: results.length, total: ids.length, id: rec.id, result: rec, modes: modes });
			}
		}

		function next(k) {
			var node;
			if (k >= ids.length) { return Promise.resolve(); }
			if (opts.shouldStop && opts.shouldStop()) { stopped = true; return Promise.resolve(); }
			node = byId[ids[k]];
			// A junction that is not in the model, or is not a junction, is REPORTED rather than
			// skipped. A sweep that silently tested fewer junctions than it was asked to would
			// report a clean system by leaving out the part that is not.
			if (!node) {
				// **A JUNCTION THE CALLER SAYS IS IN THE PROJECT BUT THE MODEL LEFT OUT HAS NO WATER TO
				// GIVE** (`options.unsupplied`): the model drops a junction no open pipe reaches, one behind
				// a closed pipe or on no pipe at all, and EPANET prints such a junction at about -1e7 m of
				// head. That is a junction below the residual with nothing drawn, which is a FAIL with no
				// number, not an unknown node. A bare call, with ids the caller never owned, still gets the
				// error.
				if (opts.unsupplied && ctx.omitted[ids[k]]) {
					record({ id: ids[k], required: ctx.requiredFor(ids[k]), residual: residual, state: STATES.FAIL,
						code: CODES.BELOW_AT_REST, unsupplied: true, solves: 0 });
				} else {
					record({ id: ids[k], state: STATES.ERROR, code: CODES.UNKNOWN_NODE, solves: 0 });
				}
				return next(k + 1);
			}
			if (node.type !== 'junction') {
				record({ id: ids[k], state: STATES.ERROR, code: CODES.NOT_A_JUNCTION,
					type: node.type, solves: 0 });
				return next(k + 1);
			}
			return testJunction(ctx, node).then(function (rec) {
				record(rec);
				return yieldTo().then(function () { return next(k + 1); });
			});
		}

		return next(0).then(function () {
			var index = {}, j;
			for (j = 0; j < results.length; j++) { index[results[j].id] = results[j]; }
			return {
				ok: true,
				results: results,
				byId: index,
				counts: counts,
				modes: modes,
				// What was asked, carried with the answers: a report that does not state its own
				// criteria is a table of numbers nobody can check.
				requested: ids.length,
				residual: residual,
				maxFlow: maxFlow,
				design: design ? { minPressure: design.minPressure, maxVelocity: design.maxVelocity,
					nodes: design.nodes.length, links: design.links.length } : null,
				// The junctions and pipes already outside the design limits with no fire drawn, which
				// no fire is counted against (id -> pressure, or velocity).
				atRest: ctx.atRest,
				solves: totalSolves,
				stopped: stopped,
				// STATED, NOT IMPLIED. See LOSS_ACCOUNTING above.
				lossAccounting: LOSS_ACCOUNTING,
				isoCap: ISO_SINGLE_HYDRANT_CAP
			};
		});
	}

	// ---------------------------------------------------------------------------
	// A WHOLE RUN: the sweep at every reporting step, each junction's worst
	// ---------------------------------------------------------------------------
	//
	// Tom, 2026-10-19: *"I am wondering why our fire flow analysis can't do an entire EPS."* The
	// sweep above answers one instant; this asks it of every step the caller names and keeps, per
	// junction, the step where the available flow is lowest. The caller builds each step's model
	// (tank levels, patterns and statuses of that step) through ONE function, so this file stays
	// pure and a step is not a second idea of "the condition tested".
	//
	// **COST.** After the first step each junction is tested against its own running minimum: a
	// step that holds that flow stops there (`floorHeld`) and cannot lower the answer, so later
	// steps cost about three solves a junction instead of sixteen. The minimum is exact.
	function contribution(rec) {
		var fire = rec.available === undefined || !(rec.available >= rec.required),
			des = !!(rec.effects && (rec.effects.nodes.length || rec.effects.links.length));
		return { fire: fire, design: des,
			clean: rec.state !== STATES.ERROR && !fire && !des,
			// clean, and no element left out as already beyond its limit with no fire is still beyond it in this fire's own solve
			strict: rec.state !== STATES.ERROR && !fire && !des && !(rec.stillOut > 0) };
	}
	function summarize(results) {
		var counts = { pass: 0, fail: 0, design: 0, error: 0 }, modes = { fire: 0, design: 0, clean: 0, strict: 0 };
		results.forEach(function (r) {
			var c = contribution(r);
			counts[r.state]++;
			if (c.fire) { modes.fire++; }
			if (c.design) { modes.design++; }
			if (c.clean) { modes.clean++; }
			if (c.strict) { modes.strict++; }
		});
		return { counts: counts, modes: modes };
	}
	// Which of two records for one junction is the worse answer. An error is worse than a
	// junction below the residual at rest, which is worse than any flow.
	function badness(r) {
		if (r.state === STATES.ERROR) { return 3; }
		return r.available === undefined ? 2 : 1;
	}
	function sweepSteps(options) {
		var opts = options || {},
			steps = opts.steps || [],
			nJ = (opts.junctions || []).length,
			worst = {}, order = [], floors = {}, limits = {}, limChecked = {}, strictDirty = {}, designRec = {}, solvesBy = {}, modes = { fire: 0, design: 0, clean: 0, strict: 0 },
			atRest = { nodes: {}, links: {} }, solves = 0, stopped = false, stepsDone = 0, residual, maxFlow, design = null, requested = nJ;

		function bump(rec, sign) {
			var c = contribution(rec);
			if (c.fire) { modes.fire += sign; }
			if (c.design) { modes.design += sign; }
			if (c.clean) { modes.clean += sign; }
			if (c.strict) { modes.strict += sign; }
		}
		function consider(r) {
			var w = worst[r.id], replace = false, br, bw;
			solvesBy[r.id] = (solvesBy[r.id] || 0) + (r.solves || 0);
			if (!w) { replace = true; }
			else {
				br = badness(r); bw = badness(w);
				replace = br > bw || (br === bw && br === 1 && !r.floorHeld && r.available < w.available);
			}
			if (replace) {
				if (w) { bump(w, -1); } else { order.push(r.id); }
				worst[r.id] = r;
				bump(r, 1);
			}
			if (r.effects && (r.effects.nodes.length || r.effects.links.length) && !designRec[r.id]) {
				designRec[r.id] = r;
			}
			if (r.limitChecked) { limChecked[r.id] = true; }
			if (r.stillOut > 0) { strictDirty[r.id] = true; }
			if (r.limit && (!limits[r.id] || r.limit.flow < limits[r.id].flow)) { limits[r.id] = r.limit; }
			w = worst[r.id];
			// a junction no open pipe reaches this step says nothing about the next: it is tested in full there
			floors[r.id] = w.available !== undefined ? w.available
				: (w.code === CODES.BELOW_AT_REST && !w.unsupplied ? 0 : undefined);
		}

		function runStep(si) {
			var st, model, o, k;
			if (si >= steps.length) { return Promise.resolve(); }
			if (opts.shouldStop && opts.shouldStop()) { stopped = true; return Promise.resolve(); }
			st = steps[si];
			model = st.build();
			o = {};
			for (k in opts) { if (Object.prototype.hasOwnProperty.call(opts, k)) { o[k] = opts[k]; } }
			o.floorFor = function (id) { return floors[id]; };
			o.limitFloorFor = function (id) { return limChecked[id] ? (limits[id] ? limits[id].flow : Infinity) : undefined; };
			o.onProgress = function (p) {
				p.result.t = st.t;
				consider(p.result);
				if (opts.onProgress) {
					opts.onProgress({ done: si * nJ + p.done, total: nJ * steps.length, step: si + 1,
						steps: steps.length, id: p.id, result: p.result, modes: modes });
				}
			};
			return sweep(model, o).then(function (set) {
				solves += set.solves;
				['nodes', 'links'].forEach(function (k) {
					Object.keys(set.atRest[k]).forEach(function (id) {
						var v = set.atRest[k][id], w = atRest[k][id];
						// the worst reading over the steps: the lowest pressure, the highest velocity
						if (w === undefined || (k === 'nodes' ? v < w : v > w)) { atRest[k][id] = v; }
					});
				});
				residual = set.residual; maxFlow = set.maxFlow; design = set.design;
				if (set.stopped) { stopped = true; } else { stepsDone++; }
				return runStep(si + 1);
			});
		}

		return runStep(0).then(function () {
			var results = order.map(function (id) {
				var w = Object.assign({}, worst[id], { solves: solvesBy[id] }), d = designRec[id], c, lim = limits[id];   // Runs: every step's solves, not the worst step's alone
				// the lowest limit over the steps, kept only where it is under the available flow reported
				if (limChecked[id] && w.available !== undefined) {
					w = Object.assign({}, w);
					if (lim && lim.flow < w.available) { w.limit = lim; } else { delete w.limit; }
					w.limitChecked = true;
				}
				// an element left out at rest at ANY step that this junction's fire there did not clear keeps it out of the strict count
				if (strictDirty[id] && !(w.stillOut > 0)) { w = Object.assign({}, w, { stillOut: 1 }); }
				if (w.state === STATES.PASS && d && d !== w) {
					c = {};
					for (var k in w) { if (Object.prototype.hasOwnProperty.call(w, k)) { c[k] = w[k]; } }
					c.state = STATES.DESIGN;
					c.effects = d.effects;
					c.designT = d.t;
					return c;
				}
				return w;
			}), tally = summarize(results), index = {};
			results.forEach(function (r) { index[r.id] = r; });
			return {
				ok: true,
				results: results,
				byId: index,
				counts: tally.counts,
				modes: tally.modes,
				requested: requested,
				residual: residual,
				maxFlow: maxFlow,
				design: design,
				atRest: atRest,
				solves: solves,
				stopped: stopped,
				steps: steps.length,
				stepsDone: stepsDone,
				lossAccounting: LOSS_ACCOUNTING,
				isoCap: ISO_SINGLE_HYDRANT_CAP
			};
		});
	}

	// The reporting step at which the lowest pressure among `ids` occurs, from the frames of a run
	// (Bentley's "EPS Fire Flow" convention: the sweep is made at that one step). A step that did
	// not converge is skipped. Returns { index, t, pressure, id } or null.
	function minPressureStep(frames, ids) {
		var best = null;
		(frames || []).forEach(function (f, i) {
			if (!f || !f.pressures || f.converged === false) { return; }
			(ids || Object.keys(f.pressures)).forEach(function (id) {
				var p = f.pressures[id];
				if (typeof p === 'number' && isFinite(p) && (!best || p < best.pressure)) {
					best = { index: i, t: f.t, pressure: p, id: id };
				}
			});
		});
		return best;
	}

	EngCalcs.lpnFireFlowSweepSteps = sweepSteps;
	EngCalcs.lpnEpsMinPressureStep = minPressureStep;
	EngCalcs.lpnFireFlowSweep = sweep;
	EngCalcs.lpnFireFlowStates = STATES;
	EngCalcs.lpnFireFlowCodes = CODES;
	EngCalcs.lpnFireFlowDefaults = DEFAULTS;
	EngCalcs.lpnFireFlowIsoCap = ISO_SINGLE_HYDRANT_CAP;
	EngCalcs.lpnFireFlowLossAccounting = LOSS_ACCOUNTING;
	EngCalcs.lpnFireFlowPsiToHead = psiToHead;
	EngCalcs.lpnFireFlowGpmToSI = gpmToSI;
}());

if (typeof module !== 'undefined' && module.exports) {
	module.exports = EngCalcs;
}
