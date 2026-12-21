// Looped Pipe Network -- optional solve through the REAL EPANET engine (ROADMAP Task 243).
//
// WHY THIS EXISTS. js/lpn-solver.js already agrees with EPANET to 0.0002 ft of head and 0.004
// gpm of flow on EPA's own Net1/Net2/Net3 (see dev/lpn-spike/), so this buys no correctness. It
// buys two things: for some agencies "does it run the actual EPANET engine?" is a yes/no
// procurement gate, and it is the door to tanks, valves, extended-period simulation and .inp
// interop we would otherwise hand-write.
//
// VALVES ARE THE FIRST FEATURE THIS PAGE HAS THAT THE ENGINE TOGGLE DOES NOT MERELY ACCELERATE.
// A throttle valve (TCV) is a minor loss and solves in either engine, and since Task 733 so does
// every other type: js/lpn-solver.js switches a PRV, PSV and FCV by EPANET's own rules (phase 1)
// and applies a PBV's and a GPV's laws as EPANET does (phase 2). No valve routes a network here
// any more; the valve data EPANET would refuse is refused by EngCalcs.lpnDiagnose, by name, for
// both engines alike.
//
// THIS MODULE IS THE DEFAULT SOLVER (Task 605, Tom 2026-09-06: *"'Always use the EPANET solver'
// is the page default."*). It used to be the opt-in, and the reason was never speed -- EPANET is
// faster, measured by dev/lpn-spike/engine-bench.js:
//
//   21 nodes    native 0.43 ms    EPANET's actual SOLVE 0.05 ms     -- EPANET ~9x faster
//   201 nodes   native 36.3 ms    EPANET's actual SOLVE 0.78 ms     -- EPANET ~46x faster
//
// The C engine beats a JavaScript dense Cholesky and degrades gracefully where ours is O(n^3).
// The honest cost of this module is the ONE-TIME load: 663 KB to fetch (236 KB gzipped) and
// ~33 ms to import and instantiate in Node. A first-time visitor now pays it on their first
// solve, and that is the accepted consequence of the ruling rather than a defect. It remains the
// whole of the case for KEEPING a native solver: js/lpn-solver.js is what answers when this
// module cannot be fetched, which is this page's offline promise. Never a speed argument.
//
// MEASURE THE EXPORTED FUNCTION END TO END before believing any decomposition of its cost. Two
// separate benches of this file went wrong by hoisting setup out of their own timing loop, so
// they measured a shape the shipped code never had and blamed the .inp parse for time that
// belonged to WASM instantiation.
//
// LICENSING. js/vendor/epanet-js.js is epanet-js 0.9.0, MIT, (c) Luke Butler, wrapping
// OWA-EPANET (also MIT). MIT is GPL-3-compatible, so this suite stays GPL v3+. The full
// licence text is js/vendor/epanet-js.LICENSE and must ship with any redistribution.
// NOTE the name collision that caused real confusion when this was scoped: the epanetjs.com
// WEB APP is FSL-1.1-MIT (not FLOSS today, MIT after two years) and is a different thing from
// this MIT toolkit. We use the toolkit. We have never read the app's source.
//
// UNITS. lpn-solver.js is SI throughout: Q in m3/s, heads/lengths/diameters in m. EPANET's
// LPS unit set is metric but NOT the same metric: flow in L/s, diameter in MILLIMETRES, and
// everything else in m. Every conversion in this file exists for that mismatch, and getting
// one wrong is silent -- a 0.15 m pipe written as "0.15" is read as 0.15 mm and the network
// still solves, just absurdly. That is why validate_epanet.js compares against the native
// solver rather than eyeballing output.

(function (root) {
	'use strict';

	var EngCalcs = root.EngCalcs = root.EngCalcs || {};

	// EPANET headloss formula keyword per our method code. All three of ours map to a
	// native EPANET formula -- Chezy-Manning is the one people forget EPANET has.
	var HEADLOSS = { hw: 'H-W', dw: 'D-W', manning: 'C-M' };

	// EPANET node/link property codes we read back. These are the toolkit's own enum values;
	// spelled out here so a reader does not have to trust a magic number.
	var EN_ELEVATION = 0,
		EN_EMITTER = 3,
		EN_HEAD = 10,
		EN_PRESSURE = 11,
		// A tank's limits, in the same length unit as its head, so full and empty are EPANET's
		// own comparison and not one of ours (R-402).
		EN_MINLEVEL = 20,
		EN_MAXLEVEL = 21,
		EN_DEMANDDEFICIT = 27,
		// The node's water-quality value at the moment the quality clock is standing on. What it
		// MEANS is whatever [OPTIONS] Quality asked for: HOURS for water age, PERCENT for a source
		// share. EPANET reports both through this one property, which is why the caller has to know
		// which analysis it asked for -- the number carries no unit with it.
		EN_QUALITY = 12,
		EN_FLOW = 8,
		EN_TANKLEVEL = 8,
		EN_VELOCITY = 9,
		EN_HEADLOSS = 10,
		EN_INITSTATUS = 4,
		// Link properties a VALVE needs and a pipe does not. EN_DIAMETER is shared with a pipe
		// but reached separately here, because setPipeData() is not valid on a valve index.
		EN_DIAMETER = 0,
		EN_MINORLOSS = 3,
		EN_INITSETTING = 5,
		// **WHAT A PUMP IS COSTING AT THIS INSTANT** (ROADMAP Task 566; dev/pump-energy.md).
		// EN_ENERGY is the pump's power in KILOWATTS at the moment the hydraulic clock is standing
		// on, and EN_PUMP_EFFIC the percent efficiency the engine worked that power out with --
		// both of them the toolkit's own enum values, checked against the vendored engine. They are
		// kW and percent whatever the flow units are, which is the reason `[ENERGY]` needs no
		// conversion clone: see the note over EngCalcs.lpnEnergyParse.
		EN_ENERGY = 13,
		// **THE LINK'S AVERAGE WATER-QUALITY VALUE** (ROADMAP Task 638). The twin of EN_QUALITY
		// above and read in exactly the same way: EPANET averages the value over the segments
		// standing in the link at the moment the quality clock is on, and what the number MEANS is
		// whatever [OPTIONS] Quality asked for -- HOURS for water age, PERCENT for a source share,
		// the chemical's own stated unit for a concentration. It is the only quality quantity the
		// toolkit exposes for a link. A friction factor and a REACTION RATE have no getter at all --
		// both live in the binary output file and in a full report table, and that is where the
		// reaction rate is now read from (Task 652; see the rateOn note inside lpnEpanetRun).
		EN_LINKQUAL = 14,
		// EPANET-MSX object and species codes (epanetmsx.h): MSX_NODE, MSX_LINK, MSX_SPECIES, MSX_WALL.
		MSX_NODE = 0, MSX_LINK = 1, MSX_SPECIES = 3, MSX_WALL = 1,
		EN_PUMP_EFFIC = 17;

	// **THE STATISTICS AND OPTIONS THAT SAY WHETHER THE RUN CONVERGED** (ROADMAP Task 565).
	// EN_AnalysisStatistic on the left, EN_Option on the right; both are the toolkit's own enum
	// values and both were verified against the vendored engine before this code was written.
	var EN_STAT_ITERATIONS = 0,
		EN_STAT_RELATIVEERROR = 1,
		EN_STAT_MAXHEADERROR = 2,
		EN_STAT_MAXFLOWCHANGE = 3,
		EN_OPT_ACCURACY = 1,
		EN_OPT_HEADERROR = 5,
		EN_OPT_FLOWCHANGE = 6;

	// **EPANET MEASURES A TANK'S PRESSURE ABOVE ITS BASE; THIS PAGE MEASURES IT ABOVE THE GROUND**
	// (Tom, 2026-10-11: *"Pressure is above ground. No special meaning at tanks."*). The engine is
	// handed the base, because that is what its [TANKS] Elevation is, so its EN_PRESSURE at a tank is
	// H - base. Moved onto the ground here, at the one door its pressures come through, so both
	// engines report one number. Every other node's pressure passes untouched.
	// **WATER HEIGHT IS FUNDAMENTAL AND PRESSURE UNITS ARE DERIVED** (Tom, 2026-10-12): pressure =
	// SG x (H - z), in m or ft of water; psi, kPa and bar follow by fixed factors.
	// **SPECIFIC GRAVITY IS APPLIED HERE, AFTER THE SHIFT** (Tom, 2026-10-12: *"1 ft or meter of
	// water creates a pressure that varies with specific gravity"*). Under `Units LPS` the engine's
	// pressure is a head of the fluid in METRES with no SG in it (measured: SG 1.1 left its junction
	// pressures unchanged), whereas the built-in solver reports (H - z) x SG in every unit, so a
	// pressure in m or ft is a column of WATER. This is the one door both engines' pressures leave
	// through: a tank is moved onto the ground first, then every node is multiplied, which is
	// SG x (pEngine + base - ground). Head stays a head of the fluid, unscaled.
	function specificGravityOf(model) {
		var h = model && model.hydraulics;
		return (h && typeof h.specificGravity === 'number' && isFinite(h.specificGravity)) ? h.specificGravity : 1;
	}
	function tankGroundPressure(n, pEngine, sg) {
		var p = pEngine;
		if (n && n.type === 'tank' && typeof n.ground === 'number' && isFinite(n.ground)) { p = pEngine + ((n.elev || 0) - n.ground); }
		return p * (sg === undefined ? 1 : sg);
	}

	/**
	 * **THE RUN REPORT IS IN THE PROJECT'S UNITS; THE NUMBERS HANDED BACK ARE NOT CHANGED BY IT**
	 * (Tom, 2026-10-11: a US project's report said L/s, and "closed at 7.01 m" left him asking
	 * whether m was minutes or metres. It is metres: the tank's water depth above its bottom).
	 *
	 * The input this file writes stays LPS and metres. After the engine has read it, a project
	 * whose flow unit EPANET can name switches the engine's REPORTING units with setFlowUnits(),
	 * so the report EPANET writes reads gpm, ft and psi (or m3/h and m). EPANET holds every value
	 * in its own internal feet and cfs either way, so the solve is the same one; only the unit the
	 * getters answer in moves, and lpnEpanetRun multiplies each read back into L/s and metres with
	 * the factors below. Rules and curves are converted by the switch itself; a pipe's wall
	 * reaction coefficient is not, and lpnReportWallKept() does it (dev/lpn-spike/run-report-units-harness.js).
	 *
	 * **THE FACTORS ARE EPANET'S OWN ROUNDED CONSTANTS (src/types.h), NOT THE EXACT ONES**, each
	 * found in the vendored wasm: the engine converts with 28.317 L/s per cfs, not 28.3168, and
	 * converting back with the exact one would move every flow by 7 ppm. `code` is EN_FlowUnits.
	 * A flow unit EPANET cannot name (m3ps, lph, gph) takes the keyword of the same system, as the
	 * .inp exporter does.
	 *
	 * **PRESSURE IS NOT SWITCHED, AND THAT IS MEASURED, NOT ASSUMED.** setFlowUnits() leaves the
	 * pressure unit the file stated (metres, under `Units LPS`), so EN_PRESSURE still answers
	 * metres and is read back as it always was; this build has no option to change it. The status
	 * report a visitor reads prints no pressures, so nothing on it is in metres for that reason.
	 * The harness fails if a future engine starts switching it.
	 */
	var REPORT_FLOW = {
		ft3ps: { code: 0, perCfs: 1, us: true },
		gpm: { code: 1, perCfs: 448.831, us: true },
		mgd: { code: 2, perCfs: 0.64632, us: true },
		imgd: { code: 3, perCfs: 0.5382, us: true },
		afd: { code: 4, perCfs: 1.9837, us: true },
		lps: { code: 5, perCfs: 28.317 },
		lpm: { code: 6, perCfs: 1699.0 },
		mld: { code: 7, perCfs: 2.4466 },
		cmh: { code: 8, perCfs: 101.94 },
		cmd: { code: 9, perCfs: 2446.6 }
	};
	var EPANET_M_PER_FT = 0.3048, EPANET_LPS_PER_CFS = 28.317;

	/**
	 * **THE ONE COEFFICIENT setFlowUnits() FORGETS: A PIPE'S WALL REACTION RATE.** EPANET keeps
	 * every other input in its internal feet, or converts it in setFlowUnits() itself (curves,
	 * rules), but a wall coefficient stays in the FILE's length unit and is divided by the CURRENT
	 * one at every quality step (src/qualreact.c). Switched from metres to feet without this, a
	 * first-order 0.3 m/day would act as 0.3 ft/day -- a chlorine answer wrong by 3.28 with every
	 * hydraulic number still right, which is how Net1's harness caught it. So each pipe's own
	 * coefficient is restated in feet: divided by 0.3048 for a first-order wall reaction (length
	 * per day), multiplied by 0.3048 squared for a zero-order one (mass per area per day). The
	 * order is the engine's own, asked for rather than read off the model. Answers false when it
	 * cannot be done, and the caller then switches back to L/s rather than run a wrong reaction.
	 */
	var EN_KWALL = 7, EN_OPT_WALLORDER = 20;
	EngCalcs.lpnReportWallKept = function (p, model, ru) {
		var i, idx, kw, scale, todo = [], done = 0;
		if (ru.head === 1) { return true; }
		// Every value is READ and worked out before any is WRITTEN, so a failure while reading
		// leaves the engine exactly as it loaded the file.
		try {
			scale = p.getOption(EN_OPT_WALLORDER) === 0 ? ru.head * ru.head : 1 / ru.head;
			for (i = 0; i < model.links.length; i++) {
				if (model.links[i].type !== 'pipe') { continue; }
				idx = p.getLinkIndex(model.links[i].id);
				kw = p.getLinkValue(idx, EN_KWALL);
				if (kw) { todo.push([idx, kw]); }
			}
		} catch (e) { return false; }
		// **A WRITE THAT FAILS PART WAY IS UNDONE BEFORE THE CALLER SWITCHES BACK TO L/s**, or the
		// pipes already restated in feet would run as metres and the chlorine would be silently
		// wrong (Perry's review, 2026-10-11). An undo that also fails cannot be made safe, so it
		// throws and the run is refused rather than answered.
		try {
			for (done = 0; done < todo.length; done++) { p.setLinkValue(todo[done][0], EN_KWALL, todo[done][1] * scale); }
		} catch (e) {
			for (i = 0; i < done; i++) { p.setLinkValue(todo[i][0], EN_KWALL, todo[i][1]); }
			return false;
		}
		return true;
	};

	/**
	 * `units` is the project's {flow, length, diameter} unit names (assembleModel's reportUnits).
	 * Answers null when the report stays in LPS and metres -- no switch, no factor -- or
	 * { code, flow, head }: the EN_FlowUnits code to switch to, and what multiplies a getter's
	 * answer back into L/s and into metres (of head, of head loss, and per second of velocity).
	 */
	EngCalcs.lpnReportUnits = function (units) {
		var u = units || {}, f = REPORT_FLOW[u.flow];
		if (!f) { f = (u.length === 'ft' || u.diameter === 'in') ? REPORT_FLOW.gpm : null; }
		if (!f || f === REPORT_FLOW.lps) { return null; }
		return {
			code: f.code,
			flow: EPANET_LPS_PER_CFS / f.perCfs,
			head: f.us ? EPANET_M_PER_FT : 1
		};
	};

	/**
	 * **DID THIS HYDRAULIC STEP ACTUALLY CONVERGE?** ROADMAP Task 565.
	 *
	 * Until this existed, both success sites in this file returned `converged: true` HARDCODED and
	 * the steady site threw `runH()`'s return away. EPANET reports an unbalanced system as a
	 * WARNING, not an error: the run completes and hands back the last iterate. The vendored
	 * wrapper's `_checkError()` prints any code under 100 to `console.warn` and returns, so
	 * nothing throws, nothing rejects, and the page drew a plausible answer nobody had checked.
	 * Measured on Net3 with `Trials 1`: node 10's head came back 47.05 m against the converged
	 * 50.35 m, and the page said it converged.
	 *
	 * **THE TEST IS EPANET'S OWN, not a tolerance of ours.** The engine stops when the relative
	 * flow-change error is within Accuracy AND, where a limit is set, the maximum head error and
	 * maximum flow change are within theirs. All six numbers are readable after `runH()` through
	 * `EN_getstatistic`/`EN_getoption`, which is the documented way to ask and the only one the
	 * wrapper exposes -- it swallows the warning code itself.
	 *
	 * **READ THE ACCURACY BACK FROM THE ENGINE RATHER THAN FROM `model.hydraulics`**, because
	 * EPANET CLAMPS IT to [1e-5, 1e-1] on input. Comparing against what we asked for would call
	 * every run unconverged the moment somebody asked for 1e-8. Measured: we wrote `Accuracy 1e-8`
	 * and `getOption(EN_OPT_ACCURACY)` answered 1e-5.
	 *
	 * A build too old for a statistic is the one case that must not turn into a false alarm: an
	 * engine that cannot answer the question has not said no, so it is reported as UNKNOWN
	 * (`converged: null`) and the caller decides. Nothing in the vendored build takes that path.
	 */
	function convergenceOf(p) {
		var relErr, iterations, maxHeadErr, maxFlowChg, accuracy, headLimit, flowLimit;
		try {
			iterations = p.getStatistic(EN_STAT_ITERATIONS);
			relErr = p.getStatistic(EN_STAT_RELATIVEERROR);
			maxHeadErr = p.getStatistic(EN_STAT_MAXHEADERROR);
			maxFlowChg = p.getStatistic(EN_STAT_MAXFLOWCHANGE);
			accuracy = p.getOption(EN_OPT_ACCURACY);
			headLimit = p.getOption(EN_OPT_HEADERROR);
			flowLimit = p.getOption(EN_OPT_FLOWCHANGE);
		} catch (e) {
			return { converged: null, iterations: null, relativeError: null, accuracy: null };
		}
		var ok = relErr <= accuracy
			&& (!(headLimit > 0) || maxHeadErr <= headLimit)
			&& (!(flowLimit > 0) || maxFlowChg <= flowLimit);
		return {
			converged: ok,
			iterations: iterations,
			relativeError: relErr,
			accuracy: accuracy,
			maxHeadError: maxHeadErr,
			maxFlowChange: maxFlowChg
		};
	}

	/**
	 * Roughness as EPANET wants it for the chosen formula.
	 *   H-W  -> Hazen-Williams C, dimensionless, same number we hold.
	 *   D-W  -> absolute roughness in MILLIMETRES; we hold metres.
	 *   C-M  -> Manning n, dimensionless, same number we hold.
	 */
	function roughnessFor(method, link) {
		if (method === 'dw') { return (link.roughness || 0) * 1000; }
		return link.roughness;
	}

	/**
	 * Build an EPANET .inp for a model in this suite's SI convention.
	 *
	 * Exported (not private) because it is independently useful: it is most of what Task 196
	 * needs for .inp export, and it is the piece a reader should be able to eyeball.
	 */
	EngCalcs.lpnToInp = function (model, options) {
		// `options.eps` asks for the EXTENDED-PERIOD form of the same network (Task 248): the clock,
		// the patterns and the controls are written out and EPANET runs its own time loop. Without it
		// this writes exactly what it always wrote -- one instant, demands already multiplied.
		var eps = !!(options && options.eps) && !!model.time,
			time = eps ? model.time : null,
			method = model.method || 'hw',
			headloss = HEADLOSS[method] || 'H-W',
			emitterExp = model.emitterExponent || 0.5,
			// The project's own [OPTIONS], sparse: a key is here only where a file stated it or a
			// person typed it, so `undefined` means "leave EPANET's default alone" (Task 553).
			hyd = model.hydraulics || {},
			junctions = [],
			reservoirs = [],
			tanks = [],
			pipes = [],
			pumps = [],
			// The pumps that really went out as pumps -- a curveless one became a pipe, and an
			// [ENERGY] row naming a link that is not a pump is an input EPANET refuses (Task 582).
			pumpsWritten = {},
			valves = [],
			statuses = [],
			curves = [],
			emitters = [],
			demands = [],
			// **THE TWO WATER-QUALITY SECTIONS A CHEMICAL RUN NEEDS** (Task 566). Written only for
			// a chemical: an age or a source-share run has no species to start anywhere and no
			// reaction to apply, and stating either would be handing EPANET input for an analysis
			// nobody asked for.
			initQuality = [],
			reactionRows = [],
			// **[SOURCES] AND [MIXING]** (Task 579). A booster dose at a node and a tank's mixing
			// model, both of which EPANET honours with no arithmetic of ours. The sources go out
			// only for a chemical, like [QUALITY] and [REACTIONS] beside them; the mixing models go
			// out for any water-quality analysis, because how long a parcel sits in a tank decides
			// a water AGE as much as it decides a residual.
			sourceRows = [],
			mixingRows = [],
			energyRows = [],
			// Which tank volume curves have already been written into `curves` (Task 587). Two
			// tanks naming one curve is legal and ordinary, and EPANET rejects a `[CURVES]` id
			// stated twice with different rows.
			volCurvesWritten = {},
			warnings = [],
			// **EVERY ROW THAT NAMES AN ELEMENT NAMES ONE THIS FILE DECLARES** (Tom, 2026-10-14,
			// Fotobi). The model is this run's network: an inactive asset, a link whose end is
			// inactive, and a node with no path to a source are already out of it. A control, an
			// [ENERGY] row or a reaction coefficient read from the document can still name one, and
			// EPANET refuses the whole input over it (Error 204, 216) -- which is how a pump switched
			// off in a scenario took the run down. So each such row is checked against these two
			// lists, the model's own, at the one place the text is written.
			inNode = {}, inLink = {},
			i, n, k, link;
		for (i = 0; i < model.nodes.length; i++) { inNode[model.nodes[i].id] = model.nodes[i].type; }
		for (i = 0; i < model.links.length; i++) { inLink[model.links[i].id] = model.links[i].type; }

		for (i = 0; i < model.nodes.length; i++) {
			n = model.nodes[i];
			if (n.type === 'reservoir') {
				// EPANET reservoirs carry a total head, which is exactly what we store.
				// **UNDER `eps` THE HEAD IS THE BASE HEAD AND THE PATTERN IS NAMED BESIDE IT**
				// (Task 248.02), for the same reason a junction's demand is written that way twenty
				// lines down: EPANET multiplies Head by Pattern on its own clock, so writing the
				// t=0 head under a pattern would apply the first multiplier twice.
				reservoirs.push(' ' + n.id + '  ' +
					(eps && n.headBase !== undefined ? n.headBase : (n.head || 0)) +
					(eps && n.headPattern ? '  ' + n.headPattern : ''));
			} else if (n.type === 'tank') {
				// [TANKS] is  ID  Elev  InitLvl  MinLvl  MaxLvl  Diam  MinVol  [VolCurve].
				//
				// EVERY ONE OF THESE IS IN THE LENGTH UNIT, INCLUDING THE DIAMETER -- metres under
				// LPS. That is NOT the rule for a pipe, whose diameter is in millimetres in the
				// same file (see roughnessFor() and the [PIPES] writer below), and mixing the two
				// up is the exact silent failure this file's header warns about: a 20 m tank
				// written as 20000 still solves, it just holds a thousand times the water.
				//
				// MinVol is written as 0, which means "no separate minimum volume" -- EPANET's own
				// default, not a stand-in for missing data.
				//
				// **VOLCURVE IS WRITTEN WHEN THE TANK NAMES ONE** (Task 587). The eighth column
				// turns the vessel from a cylinder of the stated diameter into the shape the file
				// gave, and EPANET does the whole of the level-to-volume integration itself once it
				// has the column and the rows: there is no arithmetic of ours on this path to get
				// right, and none was written. It changes NOTHING at a single instant -- the water
				// surface is still the level the document states -- and everything over a run,
				// which is why js/lpn-time.js is where the curve is put on the node.
				//
				// The curve goes out under a `V_` name for the same reason a pump's goes out as
				// `C_`: nothing reads this file but the engine, so a file curve called `1` cannot
				// collide with a pump curve of the same name. Two tanks may share one curve, so it
				// is written once.
				var vname = '';
				if (n.volCurve && n.volCurveSI && n.volCurveSI.length) {
					vname = 'V_' + n.volCurve;
					if (!volCurvesWritten[vname]) {
						volCurvesWritten[vname] = 1;
						var vrows = [], vi;
						for (vi = 0; vi < n.volCurveSI.length; vi++) {
							// Level in metres and volume in CUBIC metres, which is what LPS pairs
							// with the length unit. js/lpn-time.js is where they were converted.
							vrows.push(' ' + vname + '  ' + n.volCurveSI[vi][0] + '  ' + n.volCurveSI[vi][1]);
						}
						curves.push(vrows.join('\n'));
					}
				}
				// **MinVol AND Overflow ARE WRITTEN ONLY WHEN THE MODEL STATES THEM** (`minVolume` in
				// cubic metres, `overflow` true). The page holds neither, so its model never does; a
				// model built by hand (dev/lpn-spike/native-eps-harness.js, Task 733 slice 5) can, and
				// the built-in loop (js/lpn-native-run.js) then copies what EPANET does with them.
				// The ninth column needs the eighth, and `*` is EPANET's own "no curve".
				tanks.push(' ' + n.id + '  ' + (n.elev || 0) + '  ' + (n.level || 0) + '  ' +
					(n.minLevel || 0) + '  ' + (n.maxLevel || 0) + '  ' + (n.diameter || 0) + '  ' + (n.minVolume > 0 ? n.minVolume : 0) +
					(vname || n.overflow ? '  ' + (vname || '*') : '') + (n.overflow ? '  YES' : ''));
			} else {
				// Demand m3/s -> L/s.
				// **UNDER `eps` THE DEMAND IS THE BASE DEMAND AND THE PATTERN IS NAMED BESIDE IT**, so
				// EPANET applies the multiplier on its own clock. Written the ordinary way instead, the
				// t=0 multiplier would be baked in and then multiplied AGAIN at every step -- 1.34 squared
				// at the start of Net3, and a run that looks like a run.
				// **AND A JUNCTION WITH DEMAND CATEGORIES GOES OUT AS [DEMANDS] ROWS** (Task 468),
				// under `eps` only, for exactly the reason above: two categories on two patterns are
				// two daily shapes, and one base times one pattern cannot state them. [DEMANDS]
				// REPLACES the [JUNCTIONS] column rather than adding to it, so the column is left
				// off entirely -- EPANET's own writer's layout. A ONE-INSTANT solve needs none of
				// it: `n.demand` is already the sum at the moment on the clock.
				if (eps && n.demands && n.demands.length) {
					junctions.push(' ' + n.id + '  ' + (n.elev || 0));
					for (var di = 0; di < n.demands.length; di++) {
						demands.push(' ' + n.id + '  ' + (n.demands[di].base || 0) * 1000 +
							(n.demands[di].pattern ? '  ' + n.demands[di].pattern : ''));
					}
				} else {
					junctions.push(' ' + n.id + '  ' + (n.elev || 0) + '  ' +
						(eps && n.demandBase !== undefined ? n.demandBase : (n.demand || 0)) * 1000 +
						(eps && n.demandPattern ? '  ' + n.demandPattern : ''));
				}
				if (n.emitter > 0) {
					// Our emitter is Q = C (H - z)^gamma with Q in m3/s and head in m.
					// EPANET's is the same law in FLOW UNITS per (pressure unit)^gamma, and in
					// LPS the pressure unit is m, so only the flow scale changes.
					emitters.push(' ' + n.id + '  ' + n.emitter * 1000);
				}
			}
		}

		for (k = 0; k < model.links.length; k++) {
			link = model.links[k];
			if (link.type === 'valve') {
				// [VALVES] is  ID  Node1  Node2  Diameter  Type  Setting  [MinorLoss].
				//
				// TWO DIFFERENT UNIT TRAPS SIT ON ONE ROW, and neither one can be caught by
				// comparing engines -- both produce a network that solves perfectly, just not the
				// network the user drew:
				//
				//   DIAMETER is in the PIPE diameter unit -- MILLIMETRES under LPS. That is the
				//   OPPOSITE of a tank's diameter twenty lines up, which is in metres. Same word,
				//   three units, one file. It is only read through the minor-loss term (k V^2/2g),
				//   so a 200 mm valve written as "0.2" is read as 0.2 mm and develops an
				//   astronomically large loss -- which at least shows. Written the other way, a
				//   valve on a network with a small k barely moves and the error hides.
				//
				//   SETTING MEANS A DIFFERENT QUANTITY PER TYPE, and this is the one with no
				//   symptom at all:
				//     PRV/PSV  a PRESSURE   -> LPS pressure unit is METRES of water, which is what
				//                             this suite stores, so it passes through unscaled.
				//     PBV      a PRESSURE DROP, the same unit as a PRV's setting and unscaled with it.
				//     FCV      a FLOW       -> m3/s to L/s, x1000, same as a junction demand.
				//     TCV      a LOSS COEFFICIENT, dimensionless, unscaled.
				//     GPV      a CURVE ID, not a number at all -- see below.
				//   dev/lpn-spike/valve-harness.js round-trips them through the text, because
				//   validate_epanet.js cannot: it compares two engines reading the SAME .inp, so a
				//   setting written in the wrong unit is wrong identically on both sides.
				var vt = (link.valveType || 'TCV').toUpperCase(),
					setting = link.setting || 0;
				if (vt === 'FCV') { setting = setting * 1000; }
				// **A GPV'S "SETTING" IS THE NAME OF A HEAD-LOSS CURVE.** Its points are (flow,
				// head loss) rather than a pump's (flow, head), and they belong to this valve --
				// which is exactly the shape Task 248.04 says a curve should have here: owned by
				// one element and named after it, with no separate curve library to manage.
				//
				// A GPV WITH NO POINTS CANNOT BE WRITTEN. EPANET rejects a GPV naming a curve that
				// does not exist, so an empty one becomes a plain throttle at zero loss -- an open
				// connection, reported, exactly as a pump with no curve does.
				if (vt === 'GPV') {
					var gpts = (link.curvePoints || []).filter(function (q) {
						return q && q[0] !== undefined && q[1] !== undefined;
					});
					if (!gpts.length) {
						warnings.push({ code: 'gpv-no-curve-as-open', ids: [link.id] });
						vt = 'TCV';
						setting = 0;
					} else {
						// ONE POINT IS WRITTEN AS TWO, the origin and that point. EPANET's own
						// curvecoeff() would read past the end of a one-point curve's array (see
						// EngCalcs.lpnGpvCurveProblem); written out, the line through the origin it
						// happened to produce is the line it is told, and the page says so.
						if (gpts.length === 1 && gpts[0][0] > 0) {
							gpts = [[0, 0]].concat(gpts);
							warnings.push({ code: 'gpv-one-point', ids: [link.id] });
						}
						var gname = 'G_' + link.id, grows = [], gi;
						for (gi = 0; gi < gpts.length; gi++) {
							// m3/s -> L/s on the flow, head loss already in metres.
							grows.push(' ' + gname + '  ' + (gpts[gi][0] * 1000) + '  ' + gpts[gi][1]);
						}
						curves.push(grows.join('\n'));
						setting = gname;
					}
				}
				valves.push(' ' + link.id + '  ' + link.from + '  ' + link.to + '  ' +
					(link.diameter * 1000) + '  ' + vt + '  ' + setting + '  ' +
					// A TCV's minor-loss column is ignored while it regulates and is its whole loss when fixed
					// open (hydcoeffs.c tcvcoeff(); EngCalcs.lpnLinkK). Every other type applies it while the
					// valve is fully open. So it is written for all.
					(link.k || 0));
				// A VALVE HAS NO STATUS COLUMN of its own -- unlike a pipe, whose Open/Closed is
				// the eighth token on its own row. A closed valve is stated in [STATUS] instead,
				// which is why that section exists below and did not before.
				if (link.status === 'closed') { statuses.push(' ' + link.id + '  Closed'); }
				else if (link.valveFixed === 'open') { statuses.push(' ' + link.id + '  Open'); }
			} else if (link.type === 'pump') {
				// **UNDER `eps` THE CURVE IS THE UNSCALED ONE AND THE SPEED IS NAMED BESIDE IT**
				// (Task 248.02). EPANET applies SPEED and its PATTERN to the curve itself, so
				// sampling the already-scaled curve here and then stating the speed as well would
				// apply the multiplier twice -- the pump-curve twin of the demand trap below.
				// The STATUS is the document's for the same reason: assembleModel() closes a pump
				// whose schedule reads 0 at this instant, and that is a fact about the instant.
				var pumpEps = eps && link.h0Base !== undefined,
					ph0 = pumpEps ? link.h0Base : link.h0,
					pa = pumpEps ? link.aBase : link.a,
					pStatus = (eps && link.statusBase !== undefined) ? link.statusBase : link.status;
				if (link.power > 0) {
					// **A CONSTANT-POWER PUMP** (EPANET's `POWER`, kW under LPS; input3.c pumpdata()). The text states the power as typed, but THE
					// ENGINE IS HANDED IT AGAIN THROUGH THE API (setPumpPowers()), because the vendored engine converts a file's kW to hp twice: EPANET 2.2
					// input1.c convertunits() divides the stated kW by Ucf[POWER] (0.7457) once, and 2.3.x (validate.c constpowerpump(), at openH) divides
					// again unless the project's units were switched to US first. EN_PUMP_POWER skips the first division, so one remains, as 2.2 has it
					// (pump-power-harness.js section 0). No curve, and no affinity scaling
					// baked in anywhere, so the SPEED goes out as itself: the instant's (`pumpSpeed`, the pattern's multiplier included)
					// for a single solve, and under `eps` the pump's own speed or its PATTERN, as for a curve pump. EPANET cubes the speed
					// (hydcoeffs.c pumpcoeff(): R * setting^(2 - N), N = -1), as the built-in solver does.
					pumpsWritten[link.id] = 1;
					pumps.push(' ' + link.id + '  ' + link.from + '  ' + link.to + '  POWER ' + link.power +
						(eps ? (link.speedPattern ? '  PATTERN ' + link.speedPattern : (link.speed !== undefined && link.speed !== 1 ? '  SPEED ' + link.speed : ''))
							: (link.pumpSpeed > 0 && link.pumpSpeed !== 1 ? '  SPEED ' + link.pumpSpeed : '')));
					if (pStatus === 'closed') { statuses.push(' ' + link.id + '  Closed'); }
				} else if (ph0 > 0 || pa > 0) {
					// Our curve is H = h0 - a Q^b, and EPANET fits exactly that form to a 3-point
					// HEAD curve -- so three points sampled off our own curve round-trip it
					// rather than approximating it, PROVIDED the first sample sits at Q = 0.
					//
					// THE FIRST POINT MUST BE THE SHUTOFF POINT (Q = 0). This is not a preference
					// and it is not documented anywhere obvious; without it EPANET fits a DIFFERENT
					// curve through the samples and the pump quietly delivers less head, which
					// reads as extra loss. Measured across four samplings: [0, .5, .9] and
					// [0, .6, .95] reproduce our curve to 0.0000 m; [.25, .5, .75] is off by
					// 0.40 m and [.1, .5, .9] by 1.60 m. Anything whose first point has Q > 0 is
					// wrong. dev/lpn-spike/validate_epanet.js carries a pump case so this cannot
					// regress unnoticed.
					var cname = 'C_' + link.id,
						samples = pumpCurveSamples(link, ph0, pa),
						rows = [],
						j;
					for (j = 0; j < samples.x.length; j++) {
						rows.push(' ' + cname + '  ' + samples.x[j] + '  ' + samples.y[j]);
					}
					curves.push(rows.join('\n'));
					// SPEED then PATTERN, and each only when the pump states one: a speed of 1 is
					// EPANET's own default, so writing it would put a column in the file that says
					// nothing. Both are dimensionless and cross unconverted.
					// SPEED, or PATTERN, and never both: EPANET DISCARDS the speed of a pump that
					// also names a pattern and uses the multiplier as the speed itself (measured --
					// dev/lpn-spike/pattern-attach-harness.js). Writing both would state a number
					// the engine throws away, which is the same rule as a TCV's minor-loss column
					// above. Both are dimensionless and cross unconverted.
					// **AND A CURVE WRITTEN AS ITSELF MUST STATE THE SPEED BESIDE IT** (Task 586).
					// Outside an extended-period run the affinity scaling is baked into h0/a by
					// assembleModel(), so the fit's own samples already carry it and no SPEED column
					// is needed. The REAL points are the curve as measured, unscaled -- so a pump
					// with more than three points and a speed of 0.9 would run at full speed unless
					// the column is written. Same rule either way: SPEED, or PATTERN, never both.
					// Under `eps` only the page's own unscaled model (h0Base) is given a SPEED or a PATTERN: a pump
					// without it states its speed already in its curve, so a pattern beside it means nothing and
					// the built-in loop ignores it the same way.
					var speedNamed = pumpEps || (samples.real && !eps);
					pumpsWritten[link.id] = 1;
					pumps.push(' ' + link.id + '  ' + link.from + '  ' + link.to + '  HEAD ' + cname +
						(speedNamed && link.speedPattern ? '  PATTERN ' + link.speedPattern :
							(speedNamed && link.speed !== undefined && link.speed !== 1 ? '  SPEED ' + link.speed : '')));
					// **A PUMP HAS NO STATUS COLUMN EITHER**, exactly like a valve, so a closed one is
					// stated in [STATUS] or it is written open. pushValues() writes EN_INITSTATUS over the
					// top, which hid this for as long as every solve went through the warm path; an
					// extended-period run opens a Project from the text alone, and Net3's pump 10 -- closed
					// until its own control opens it at 1:00 -- came out 96 ft wrong at midnight.
					if (pStatus === 'closed') { statuses.push(' ' + link.id + '  Closed'); }
				} else {
					// A pump with NO curve is our own concept: a lossless connection, the state
					// every freshly drawn pump is in. EPANET has no such element, so it becomes a
					// short, very smooth pipe twice the project's widest ordinary pipe (as a virtual pipe's stand-in) -- head loss below solver tolerance.
					// This is an APPROXIMATION and the only one in this file; it is reported so
					// the UI can say so rather than quietly diverging from the native solver.
					pipes.push(' ' + link.id + '  ' + link.from + '  ' + link.to +
						'  0.01  ' + Number((virtualStandInDiameter(model) * 1000).toPrecision(12)) + '  ' + (method === 'dw' ? '0.0000015' : (method === 'manning' ? '0.008' : '150')) +
						'  0  ' + (link.status === 'closed' ? 'Closed' : 'Open'));
					warnings.push({ code: 'pump-no-curve-as-pipe', ids: [link.id] });
				}
			} else if (link.virtual) {
				// A VIRTUAL PIPE (Task 822) is the same stand-in a curveless pump uses: EPANET refuses
				// a pipe of length 0, so it gets 0.01 m of pipe twice as wide as the project's widest ordinary pipe, at the smoothest roughness,
				// whose head loss is below solver tolerance. Not reported: it is exactly what was asked for.
				pipes.push(' ' + link.id + '  ' + link.from + '  ' + link.to +
					'  0.01  ' + Number((virtualStandInDiameter(model) * 1000).toPrecision(12)) + '  ' + (method === 'dw' ? '0.0000015' : (method === 'manning' ? '0.008' : '150')) +
					'  0  ' + (link.status === 'closed' ? 'Closed' : link.status === 'cv' ? 'CV' : 'Open'));
			} else {
				// length m, diameter m -> mm, minor-loss coefficient dimensionless.
				pipes.push(' ' + link.id + '  ' + link.from + '  ' + link.to + '  ' +
					link.length + '  ' + (link.diameter * 1000) + '  ' +
					roughnessFor(method, link) + '  ' + (link.k || 0) + '  ' +
					// A CHECK-VALVE PIPE IS WRITTEN CV, EPANET's own token, and EPANET solves the
					// one-way rule itself (hydstatus.c cvstatus()).
					(link.status === 'closed' ? 'Closed' : link.status === 'cv' ? 'CV' : 'Open'));
			}
		}

		// MANNING IS THE ONE METHOD WHERE THE TWO ENGINES GENUINELY DISAGREE, by about 0.6%,
		// and the user is told rather than left to notice. Measured over an 8x diameter range
		// (0.1 m to 0.8 m): EPANET's Chezy-Manning head loss is 0.9939 to 0.9944 of ours, i.e. a
		// near-constant factor, NOT a truncated 16/3 exponent (that hypothesis predicts 0.9924 to
		// 0.9993 and the data refute it). Our resistance is the exact derivation from
		// V = (1/n)R^(2/3) with R = d/4, giving 10.2936; EPANET's implies 10.231.
		//
		// WE DO NOT ADOPT EPANET'S NUMBER HERE, unlike on Hazen-Williams. Two reasons, both
		// stronger than interop: ours is the exact form and EPANET's is rounded, and Manning's n
		// is shared with Manning-Pipe-Flow,
		// Manning-Pipe-Head-Loss and Manning-Trap -- the calculators carrying the large
		// majority of this suite's users. Matching EPANET on this page would make it disagree
		// with those, which is a far worse outcome than a 0.6% delta on an opt-in toggle.
		if (method === 'manning') {
			warnings.push({ code: 'manning-constant-differs', ids: [] });
		}

		// MINOR LOSSES AGREE: the built-in solver forms them with EPANET's own 0.02517 constant
		// (EngCalcs.EPANET_G_MINOR, js/PipeHydraulics.lib.js), so there is nothing to declare.

		// ---- the clock, written only for an extended-period run (Task 248) ----
		//
		// Every number below is already SI when it arrives, so the conversions are the SAME ones the
		// rest of this file makes, for the same reason: LPS is metric but not our metric. A pattern
		// multiplier is dimensionless and passes straight through; a control's threshold is a head
		// or a pressure, both METRES under LPS; a control's setting means whatever the link says it
		// means, and only an FCV's flow is scaled.
		var patternRows = [], controlRows = [], timeRows = [], ruleRows = [];
		// **[RULES], IN THE ENGINE'S OWN UNITS** (Task 248.03). `model.rules` is not text: it is
		// the parsed, filtered, SI-valued records assembleModel()'s modelRules() built through
		// js/lpn-rules.js, so the only thing left to do here is the last leg every other quantity
		// in this file makes -- m3/s to L/s, and metres to the millimetres a Darcy-Weisbach input
		// states a roughness in.
		//
		// **WRITTEN ON EVERY INPUT, NOT ONLY THE `eps` ONE, AND THAT IS NOT THE SAME AS BEING
		// APPLIED.** EPANET checks its rule base between time steps (`checkrules()` off the
		// timestep), so a run of zero duration never reaches one and a rule cannot change a
		// single-instant answer -- measured, on the GPM fixture in
		// dev/lpn-spike/rules-language-harness.js, where the pump keeps running at a level the rule
		// says shuts it. That is EPANET's own behaviour and this bridge copies it rather than
		// simulating a rule the engine would not have applied. The section is still stated on the
		// instant input, so the text handed to the engine describes the same network either way.
		if (EngCalcs.lpnRuleWrite && model.rules && model.rules.length) {
			ruleRows = EngCalcs.lpnRuleWrite(model.rules,
				{ flow: 1000, roughness: method === 'dw' ? 1000 : 1 });
		}
		if (eps) {
			(time.patterns || []).forEach(function (pat) {
				var mults = pat.multipliers || [], q, row;
				// Six per line, EPANET's own layout: the id repeats and the values concatenate.
				for (q = 0; q < mults.length; q += 6) {
					row = ' ' + pat.id;
					for (var z = q; z < Math.min(q + 6, mults.length); z++) { row += '  ' + mults[z]; }
					patternRows.push(row);
				}
			});
			// **A CONTROL IS COMPOSED FROM THE RECORD, NEVER COPIED FROM ITS `raw` LINE.** The raw
			// line states its numbers in the FILE's units -- Net3's `Link 335 OPEN IF Node 1 BELOW
			// 17.1` is 17.1 FEET -- and this file is LPS. Copied through, that tank would switch its
			// pump at 17.1 metres, which is above its own maximum level, so the pump never starts and
			// the run is quietly wrong rather than visibly broken.
			var controlsOut = [];
			(time.controls || []).forEach(function (c) {
				var line, act = c.action || {}, cond = c.condition;
				if (!cond) { return; }
				// **A CONTROL ON AN ASSET OUT OF THIS RUN IS LEFT OUT OF THE RUN** (EPANET Error 204).
				// The ids ride on the warnings as `control-inactive`, the code js/looped-network.js
				// uses for the same drop; where it is said is the page's business, not this file's.
				if (!inLink[String(c.link)] || (cond.kind === 'node' && !inNode[String(cond.node)])) {
					if (controlsOut.indexOf(String(c.link)) < 0) { controlsOut.push(String(c.link)); }
					return;
				}
				if (act.status) { line = ' LINK ' + c.link + ' ' + (act.status === 'closed' ? 'CLOSED' : 'OPEN'); }
				else if (isFinite(act.setting)) {
					line = ' LINK ' + c.link + ' ' +
						(act.settingUnit === 'flow' ? act.setting * 1000 : act.setting);
				} else { return; }
				if (cond.kind === 'node') {
					line += ' IF NODE ' + cond.node + ' ' + (cond.cmp === 'above' ? 'ABOVE' : 'BELOW') +
						' ' + cond.value;
				} else if (cond.kind === 'time') {
					line += ' AT TIME ' + EngCalcs.lpnFormatTime(cond.seconds);
				} else if (cond.kind === 'clocktime') {
					line += ' AT CLOCKTIME ' + EngCalcs.lpnFormatTime(cond.seconds);
				} else { return; }
				controlRows.push(line);
			});
			if (controlsOut.length) { warnings.push({ code: 'control-inactive', ids: controlsOut }); }
			// H:MM rather than a bare number, because a BARE NUMBER IN [TIMES] IS HOURS -- writing
			// 86400 for a one-day duration asks EPANET for a ten-year run.
			[['Duration', 'duration'], ['Hydraulic Timestep', 'hydraulicStep'],
				['Pattern Timestep', 'patternStep'], ['Pattern Start', 'patternStart'],
				['Report Timestep', 'reportStep'], ['Report Start', 'reportStart'],
				['Start ClockTime', 'startClock']].forEach(function (pair) {
				timeRows.push(' ' + pair[0] + '  ' + EngCalcs.lpnFormatTime(time.times[pair[1]] || 0));
			});
			// **THE QUALITY TIME STEP, ONLY WHERE THE DOCUMENT STATES ONE.** Absent it, EPANET uses
			// its own default (a tenth of the hydraulic step), which is the right answer for a
			// network nobody has said anything about -- and stating a made-up number here would put
			// this bridge's opinion in front of the engine's. Net3 states 0:05 and its published
			// report is worked out at that step, which is why reproducing that report needs it.
			if (time.times.qualityStep > 0) {
				timeRows.push(' Quality Timestep  ' + EngCalcs.lpnFormatTime(time.times.qualityStep));
			}
			// The rule time step, only where the document states one (EPANET's default is a tenth of the hydraulic step).
			if (time.times.ruleStep > 0) {
				timeRows.push(' Rule Timestep  ' + EngCalcs.lpnFormatTime(time.times.ruleStep));
			}
		}

		// **THE WATER-QUALITY ANALYSIS, ALL THREE OF WHICH THIS PAGE NOW WORKS OUT.**
		// `model.quality` is the document's interpreted setting (js/lpn-inp.js's lpnQualityParse).
		// Mode 'age' and mode 'trace' were the first two; mode 'chemical' joined them when
		// [REACTIONS] and [QUALITY] started being written (Task 566), and [SOURCES] and [MIXING]
		// followed (Task 579), so a booster dose and a tank that is not completely mixed now reach
		// the engine as themselves rather than as carried text nothing acted on.
		//
		// A TRACE WITH NO SOURCE NAMED IS NOT WRITTEN either: EPANET rejects the file over an
		// unknown trace node, and refusing the whole network is a far worse answer than leaving the
		// quality column empty until the user picks one.
		var qual = model.quality || {}, qualMode = qual.mode, qualLine = '';
		if (qualMode === 'age') { qualLine = 'AGE'; }
		// The same for a trace node out of this run: EPANET refuses a trace on a node it lacks.
		else if (qualMode === 'trace' && qual.traceNode && inNode[qual.traceNode]) { qualLine = 'TRACE ' + qual.traceNode; }
		else if (qualMode === 'chemical') {
			// **THE CHEMICAL'S NAME AND ITS UNITS ARE THE USER'S OWN TEXT, PASSED THROUGH.**
			// `Chlorine mg/L` is a name and a unit label, and EPANET converts neither -- a
			// concentration is transported and reacted in whatever units its sources and its
			// coefficients are stated in, so there is no factor to get wrong and none to invent.
			// A document that names nothing gets EPANET's own default, exactly as every other
			// unstated option here does.
			qualLine = String(qual.chemical || 'CHEMICAL');
		}
		// **[MIXING] -- HOW THE WATER IN EACH TANK MIXES**, for whichever analysis is running.
		// `TankID Model [Fraction]`, EPANET's own four models. The fraction goes out only where the
		// tank states one: it means something to 2COMP alone and EPANET's own default is 1, so a
		// number we invented would state a split the user never made.
		// Skipped entirely when no analysis is running -- a hydraulics-only file gets exactly the
		// input it always got, and a mixing model means nothing without a quality run.
		// EPANET-MSX reads a tank's mixing model from the same section, so a multi-species run needs it written too (it was not, and
		// every MSX tank mixed completely whatever the page said).
		if (qualLine || (qualMode === 'msx' && model.msx && model.msx.text)) {
			for (i = 0; i < model.nodes.length; i++) {
				n = model.nodes[i];
				if (!n.mixing || !n.mixing.model) { continue; }
				mixingRows.push(' ' + n.id + '  ' + n.mixing.model
					+ (typeof n.mixing.fraction === 'number' && isFinite(n.mixing.fraction)
						? '  ' + n.mixing.fraction : ''));
			}
		}
		// **[QUALITY] -- WHAT EACH NODE STARTS THE RUN HOLDING, AND FOR A RESERVOIR WHAT IT HOLDS
		// FOR EVER.** This is how a chemical gets into the network at all; the booster kind,
		// [SOURCES], is still carried and not read (dev/water-quality.md).
		//
		// **NOT CONVERTED, AND THAT IS NOT AN OMISSION.** See the note on the Quality line above:
		// a concentration has no factor on either side of this boundary.
		if (qualMode === 'chemical') {
			for (i = 0; i < model.nodes.length; i++) {
				n = model.nodes[i];
				if (typeof n.initQuality === 'number' && isFinite(n.initQuality) && n.initQuality !== 0) {
					initQuality.push(' ' + n.id + '  ' + n.initQuality);
				}
			}
			// **[REACTIONS], FROM THE MODEL'S OWN RECORD.** Every number here is already at the
			// engine's boundary: js/looped-network.js's engineQuality() has converted the WALL
			// coefficients out of the project's length unit into metres, on a clone, because this
			// writer emits an LPS-and-metres file always. That is the same defect `HeadError`
			// had -- a coefficient stated in ft/day arriving as m/day is wrong by 3.28 in the one
			// term that decides how much chlorine is left.
			// **[SOURCES] -- WHERE MORE OF THE CHEMICAL IS ADDED.** `NodeID Type Strength [Pattern]`,
			// EPANET's own four keywords. Not converted, for the reason the [QUALITY] note above
			// gives: a concentration has no factor on either side of this boundary, and a MASS
			// source's strength is a mass rate in the same mass unit.
			for (i = 0; i < model.nodes.length; i++) {
				n = model.nodes[i];
				if (!n.source || typeof n.source.quality !== 'number' || !isFinite(n.source.quality)) { continue; }
				sourceRows.push(' ' + n.id + '  ' + (n.source.type || 'CONCEN') + '  ' + n.source.quality
					// The one-instant file carries no [PATTERNS], so a pattern named here is an input EPANET refuses
					// (Error 200); Net2's source on pattern 3 made the whole static solve fail.
					+ (eps && n.source.pattern ? '  ' + n.source.pattern : ''));
			}
			var react = model.reactions || {};
			[['orderBulk', 'Order Bulk'], ['orderTank', 'Order Tank'], ['orderWall', 'Order Wall'],
				['globalBulk', 'Global Bulk'], ['globalWall', 'Global Wall'],
				['limitingPotential', 'Limiting Potential'],
				['roughnessCorrelation', 'Roughness Correlation']].forEach(function (pair) {
				if (typeof react[pair[0]] !== 'number' || !isFinite(react[pair[0]])) { return; }
				reactionRows.push(' ' + pair[1] + '  ' + react[pair[0]]);
			});
			[['bulk', 'BULK'], ['wall', 'WALL'], ['tank', 'TANK']].forEach(function (pair) {
				var m2 = react[pair[0]] || {};
				Object.keys(m2).forEach(function (id) {
					if (typeof m2[id] !== 'number' || !isFinite(m2[id])) { return; }
					// A pipe or tank out of this run has no row: EPANET refuses one naming it.
					if (pair[0] === 'tank' ? inNode[id] !== 'tank' : inLink[id] !== 'pipe') { return; }
					reactionRows.push(' ' + pair[1] + '  ' + id + '  ' + m2[id]);
				});
			});
		}

		// **[ENERGY]: WHAT A PUMP COSTS TO RUN** (Task 566). Written on a hydraulic run and not
		// only on a quality one -- energy is what the pumps did, so it belongs to every run that
		// has a clock. Nothing here is converted: an efficiency is a percent, a price is a currency
		// per kWh and a demand charge a currency per peak kW, and EPANET reports kW and kWh
		// whatever the flow units are (see the note over EngCalcs.lpnEnergyParse).
		//
		// **`PUMP <id> EFFIC <curve>` IS WRITTEN, AND ITS CURVE IS WRITTEN WITH IT** (Task 582).
		// It names a [CURVES] entry, and naming one that is not in the file is how EPANET comes to
		// reject a network it would otherwise solve -- which is why the row went unwritten until
		// the points were kept. `model.energy.efficCurves` is where they arrive, from
		// EngCalcs.lpnEfficCurves(), with the abscissa already in m3/s like every other flow on
		// this model.
		//
		// **THE CURVE IS RENAMED `EF_<pumpid>` AND NOT GIVEN THE DOCUMENT'S OWN NAME.** Nothing
		// reads this file but the engine, and the head curves here are already `C_<pumpid>`, so a
		// document whose efficiency curve happened to be called `C_10` would collide with pump 10's
		// own head curve and quietly change its head. One name per pump also means two pumps
		// sharing a curve need no bookkeeping: the points are simply written twice.
		//
		// **AND ONLY FOR A PUMP THAT WENT OUT AS A PUMP.** A curveless one becomes a pipe above, and
		// an [ENERGY] row naming a link that is not a pump is another input EPANET refuses.
		var energyIn = model.energy || {};
		[['globalEfficiency', 'Global Efficiency'], ['globalPrice', 'Global Price'],
			['globalPattern', 'Global Pattern'], ['demandCharge', 'Demand Charge']
		].forEach(function (pair) {
			var v = energyIn[pair[0]];
			if (v === undefined || v === null || v === '') { return; }
			energyRows.push(' ' + pair[1] + '  ' + v);
		});
		[['price', 'PRICE'], ['pattern', 'PATTERN']].forEach(function (pair) {
			var m3 = energyIn[pair[0]] || {};
			Object.keys(m3).forEach(function (id) {
				if (m3[id] === undefined || m3[id] === null || m3[id] === '') { return; }
				// A pump out of this run (inactive, or its reservoir is) is not a pump in this file:
				// `PUMP <id> PRICE` naming it is EPANET's Error 216 and refuses the whole input.
				if (!pumpsWritten[id]) { return; }
				energyRows.push(' PUMP  ' + id + '  ' + pair[1] + '  ' + m3[id]);
			});
		});
		var efficCurves = energyIn.efficCurves || {};
		Object.keys(energyIn.effic || {}).forEach(function (id) {
			var nm = energyIn.effic[id], pts = nm ? efficCurves[nm] : null, cname, rows = [], ei;
			if (!pumpsWritten[id] || !pts || !pts.length) { return; }
			cname = 'EF_' + id;
			for (ei = 0; ei < pts.length; ei++) {
				if (!isFinite(pts[ei][0]) || !isFinite(pts[ei][1])) { return; }
				// m3/s -> L/s on the flow; the efficiency is a percent and is already one.
				rows.push(' ' + cname + '  ' + (pts[ei][0] * 1000) + '  ' + pts[ei][1]);
			}
			curves.push(rows.join('\n'));
			energyRows.push(' PUMP  ' + id + '  EFFIC  ' + cname);
		});

		var inp = '[TITLE]\nEngCalcs looped network\n\n' +
			'[JUNCTIONS]\n' + junctions.join('\n') + '\n\n' +
			'[RESERVOIRS]\n' + reservoirs.join('\n') + '\n\n' +
			(tanks.length ? '[TANKS]\n' + tanks.join('\n') + '\n\n' : '') +
			(pipes.length ? '[PIPES]\n' + pipes.join('\n') + '\n\n' : '') +
			(pumps.length ? '[PUMPS]\n' + pumps.join('\n') + '\n\n' : '') +
			(valves.length ? '[VALVES]\n' + valves.join('\n') + '\n\n' : '') +
			(curves.length ? '[CURVES]\n' + curves.join('\n') + '\n\n' : '') +
			(demands.length ? '[DEMANDS]\n' + demands.join('\n') + '\n\n' : '') +
			(emitters.length ? '[EMITTERS]\n' + emitters.join('\n') + '\n\n' : '') +
			// After [VALVES] and [PUMPS], because a [STATUS] line names a link that must already
			// have been declared.
			(statuses.length ? '[STATUS]\n' + statuses.join('\n') + '\n\n' : '') +
			(patternRows.length ? '[PATTERNS]\n' + patternRows.join('\n') + '\n\n' : '') +
			// After the links a control names, and after the patterns -- EPANET's own order.
			(controlRows.length ? '[CONTROLS]\n' + controlRows.join('\n') + '\n\n' : '') +
			// **[RULES], AFTER [CONTROLS] AND BEFORE [ENERGY]** -- EPANET's own section order, and it
			// must follow the links and the patterns a rule names.
			//
			// **THIS SECTION WAS DELIBERATELY EMPTY UNTIL Task 248.03's LANGUAGE LANDED, AND THE
			// REASON WAS UNITS.** Handing the file's own rule text through looked obviously right --
			// this page does not solve a rule and the engine does -- and it is false: this writer
			// emits LPS and METRES always, and a rule's numbers are in the units of the file the
			// user opened. `IF TANK T1 LEVEL ABOVE 20` means 20 FEET in a GPM file and arrived here
			// beside a tank whose level this writer had restated as 4.572, so the rule never fired,
			// and one that DID fire would have fired at the wrong threshold with every number on
			// screen looking reasonable. js/lpn-rules.js is what makes the conversion possible: you
			// cannot scale a rule's numbers without knowing, clause by clause, whether the value is
			// a level, a pressure, a flow, a setting, a roughness or a bare count of hours.
			//
			// The document is untouched by any of it: `js/lpn-inp.js` still writes the user's own
			// rule text back verbatim, where verbatim is exactly right.
			(ruleRows.length ? '[RULES]\n' + ruleRows.join('\n') + '\n\n' : '') +
			// EPANET's own section order puts [ENERGY] after the controls and before [QUALITY].
			(energyRows.length ? '[ENERGY]\n' + energyRows.join('\n') + '\n\n' : '') +
			(initQuality.length ? '[QUALITY]\n' + initQuality.join('\n') + '\n\n' : '') +
			(sourceRows.length ? '[SOURCES]\n' + sourceRows.join('\n') + '\n\n' : '') +
			(reactionRows.length ? '[REACTIONS]\n' + reactionRows.join('\n') + '\n\n' : '') +
			// EPANET's own writer order puts [MIXING] after [REACTIONS]. Written for ANY quality
			// analysis, not only a chemical: a tank running FIFO holds water for a different length
			// of time than one running MIXED, so the mixing model moves a water age too.
			(mixingRows.length ? '[MIXING]\n' + mixingRows.join('\n') + '\n\n' : '') +
			(timeRows.length ? '[TIMES]\n' + timeRows.join('\n') + '\n\n' : '') +
			'[OPTIONS]\n Units LPS\n Headloss ' + headloss +
			'\n Emitter Exponent ' + emitterExp +
			(qualLine ? '\n Quality ' + qualLine : '') +
			// **`Tolerance` IS THE PARCEL-MERGING TOLERANCE AND IT DOMINATES A CHEMICAL RUN'S
			// ACCURACY.** EPANET merges two adjacent parcels of water whose concentrations differ
			// by less than this, so a big one smears the whole profile: measured on the single-pipe
			// analytic case in dev/lpn-spike/reaction-anchor-harness.js, EPANET's own default of
			// 0.01 puts the answer up to 0.9% off the exact first-order decay and refuses to
			// converge as the quality step shrinks, where a tight one lands inside 0.01%.
			//
			// **THIS FILE USED TO SEND NEITHER**, on the reasoning that they mean something only to
			// a reacting chemical -- which was true while a chemical was carried and not run, and
			// is false now. Sent only for a chemical, and only where the document states one.
			((qualMode === 'chemical' && typeof qual.tolerance === 'number' && isFinite(qual.tolerance))
				? '\n Tolerance ' + qual.tolerance : '') +
			((qualMode === 'chemical' && typeof qual.diffusivity === 'number' && isFinite(qual.diffusivity))
				? '\n Diffusivity ' + qual.diffusivity : '') +
			// **THE FLUID, WHERE THE PROJECT NAMES IT** (Task 553). Written only when stated, so a
			// project that says nothing gets EPANET's own defaults exactly as it always did.
			// Viscosity here is EPANET's RELATIVE one, which is the form the option is stored in;
			// the native solver multiplies it into an absolute at assembleModel() instead.
			(hyd.viscosity !== undefined ? '\n Viscosity ' + hyd.viscosity : '') +
			(hyd.specificGravity !== undefined ? '\n Specific Gravity ' + hyd.specificGravity : '') +
			// **THE DEMAND MULTIPLIER IS WRITTEN ONLY ON THE EXTENDED-PERIOD PATH, AND THAT IS NOT AN
			// OMISSION.** On a one-instant run this bridge hands EPANET `n.demand`, which came out
			// of resolvedDemand() with the multiplier ALREADY IN IT; stating the option as well
			// would apply it twice. On an extended-period run it hands `demandBase` and the pattern
			// name and lets the engine do the multiplying, so there the option is the only thing
			// that can carry it. The same one-or-the-other rule assembleModel() states for the two
			// demand fields, seen from this end.
			(eps && hyd.demandMultiplier !== undefined ? '\n Demand Multiplier ' + hyd.demandMultiplier : '') +
			// **PRESSURE-DRIVEN ANALYSIS** (Task 762), stated only where the project states it.
			// engineHydraulics() has already put the two pressures in metres, which is what EPANET
			// reads under `Units LPS`. The three numbers mean something to PDA alone, so they are
			// written for PDA alone; an unstated one is EPANET's own default (0, 0.1, 0.5).
			(hyd.demandModel ? '\n Demand Model ' + hyd.demandModel : '') +
			(String(hyd.demandModel || '').toUpperCase() === 'PDA'
				? (typeof hyd.minPressure === 'number' ? '\n Minimum Pressure ' + hyd.minPressure : '') +
					(typeof hyd.reqPressure === 'number' ? '\n Required Pressure ' + hyd.reqPressure : '') +
					(typeof hyd.pressureExponent === 'number' ? '\n Pressure Exponent ' + hyd.pressureExponent : '')
				: '') +
			// **HOW HARD TO TRY.** Accuracy defaults to EPANET's own 0.001 (R-388, Tom 2026-10-15;
			// it was 1e-5 here, and his two-system project failed to converge at that and converged
			// at 0.001), the same number solveAccuracy() in js/looped-network.js uses and the
			// Settings tip quotes. Trials stays ours, 200 against EPANET's 40. A project that STATES
			// a value overrules either -- the user asked for their file's number.
			//
			// **THE DEFAULT WAS 1e-8 AND THAT WAS A FICTION** (Task 565): EPANET CLAMPS Accuracy to
			// [1e-5, 1e-1] as it reads the file, so every run this bridge has ever made was solved
			// at 1e-5 while this line claimed three more decades. Measured -- we wrote 1e-8,
			// `getOption(EN_OPT_ACCURACY)` answered 1e-5. Writing the number the engine will
			// actually honour changes no result and stops the comment being false. It is also why
			// convergenceOf() reads the accuracy back out of the engine rather than off `hyd`.
			//
			// `Unbalanced Continue 10` stays the fallback: refusing to report a network that did
			// not converge would give this page nothing to draw. **What changed is that the page
			// no longer PRETENDS it converged** -- convergenceOf() asks, applySolveResult() says so,
			// and the numbers are still drawn.
			'\n Accuracy ' + (hyd.accuracy !== undefined ? hyd.accuracy : '0.001') +
			'\n Trials ' + (hyd.trials !== undefined ? hyd.trials : '200') +
			'\n Unbalanced ' + (hyd.unbalanced === 'stop' ? 'Stop'
				: hyd.unbalanced === 'continue'
					? 'Continue ' + (hyd.unbalancedTrials !== undefined ? hyd.unbalancedTrials : 10)
					: 'Continue 10') +
			// **THE TWO THAT CARRY UNITS.** This writer emits LPS and metres always, and the model
			// reaching it is already in SI -- so a head error goes out as it stands and a flow
			// change is scaled the same 1000 every other flow on this page is. The document's own
			// copy is in the project's units; assembleModel()'s engineHydraulics() is where the
			// conversion happens, for the same reason every other unit conversion is there.
			(hyd.headError !== undefined ? '\n HeadError ' + hyd.headError : '') +
			(hyd.flowChange !== undefined ? '\n FlowChange ' + hyd.flowChange * 1000 : '') +
			(hyd.dampLimit !== undefined ? '\n DampLimit ' + hyd.dampLimit : '') +
			(hyd.checkFreq !== undefined ? '\n CheckFreq ' + hyd.checkFreq : '') +
			(hyd.maxCheck !== undefined ? '\n MaxCheck ' + hyd.maxCheck : '') +
			'\n\n' +
			'[END]\n';

		// **THE TIME BLOCK'S OWN DROPS COME OUT HERE** (Task 466). EngCalcs.lpnTimeModelBlock throws
		// away a control naming an element that no longer exists -- it has to, EPANET rejects the
		// whole input over one of them -- and until now it did so silently. It has no channel of its
		// own to the status bar, and inventing a second one would give the page two places to look
		// for "what did we ignore"; this array is already that place, already carried on the solve
		// result, and already read by js/looped-network.js's applySolveResult(). So the block states
		// its drops as the same {code, ids} records lpnToInp states its own, and one message design
		// serves both.
		if (eps && Array.isArray(time.warnings) && time.warnings.length > 0) {
			warnings = warnings.concat(time.warnings);
		}
		// **AND THE RULES LEFT OUT, ON THE SAME CHANNEL AND FOR THE SAME REASON** (Task 248.03).
		// assembleModel()'s modelRules() drops a rule naming an element that is no longer here --
		// it must, EPANET rejects the whole input over one of them -- and a rule it cannot read.
		// Not gated on `eps`: rules are written to every input this file builds, so their drops
		// have to be reportable on every one of them too.
		if (Array.isArray(model.ruleWarnings) && model.ruleWarnings.length > 0) {
			warnings = warnings.concat(model.ruleWarnings);
		}

		return { inp: inp, warnings: warnings };
	};

	// Cached module promise -- the 664 KB import happens at most once per page.
	//
	// A FAILURE IS NOT CACHED, and that is the whole point of the catch below. Storing the promise
	// unconditionally means a single failed import -- being offline for one moment, a blocked
	// request, a flaky connection -- is remembered FOREVER: every later call gets the same rejected
	// promise back and EPANET stays dead for the rest of the page's life even after the network
	// returns. Nothing surfaces it, because the visible symptom is identical to "this network cannot
	// be solved here", which is a message we legitimately print. warmEpanetEngine() in
	// js/looped-network.js makes the first attempt happen early and in worse conditions than a solve
	// would, so caching its failure would be a permanent penalty for being briefly offline.
	var enginePromise = null;

	/**
	 * **WATCHING THE 664 KB ARRIVE, SO THE WAIT CAN BE SAID OUT LOUD** (ROADMAP Task 608).
	 *
	 * A dynamic `import()` reports nothing on its way: it either resolves or it does not, and at
	 * 7 s on 3G and 21 s on 2G that is the wait Nielsen's doctrine says a reader abandons. So when
	 * a caller hands in a progress callback, the same URL is FETCHED first and read a chunk at a
	 * time for the count, and the `import()` that follows is then served from the browser's own
	 * HTTP cache rather than off the wire again.
	 *
	 * **THAT CACHE IS THE ASSUMPTION, AND IT IS STATED RATHER THAN HIDDEN.** js/vendor/epanet-js.js
	 * is an ordinary static file with a Last-Modified far in the past and no `Cache-Control`, so
	 * heuristic freshness covers the microseconds between the two, and the worst realistic outcome
	 * is a 304 rather than a second download. A response served `no-store` would be fetched twice,
	 * which is why the progress pass is OPT-IN per call and not the default.
	 *
	 * **A BLOB URL WAS THE OBVIOUS FIX AND IS IMPOSSIBLE HERE**: the vendored module opens with a
	 * static `import ... from "./slim/index.js"`, and a relative specifier has no base to resolve
	 * against inside a `blob:` module.
	 *
	 * The progress pass NEVER REJECTS. Whatever goes wrong in it -- no `fetch`, no streaming body,
	 * a refused request -- it resolves quietly and lets `import()` be the one that decides whether
	 * the engine can be had, exactly as it did before this existed.
	 *
	 * `onProgress({loaded, total})` is called with `total` 0 when the transfer does not state one.
	 * **Do not invent a percentage from a guess at the size**: a bar that reaches 90% and stops is
	 * worse than a byte count that keeps moving. The caller is the one that decides what to say.
	 */
	function watchFetch(href, onProgress) {
		if (typeof onProgress !== 'function' || typeof fetch !== 'function') { return Promise.resolve(); }
		return fetch(href, { credentials: 'same-origin' }).then(function (res) {
			if (!res.ok || !res.body || typeof res.body.getReader !== 'function') { return null; }
			// **A GZIPPED RESPONSE COUNTS TWO DIFFERENT THINGS.** Content-Length is then the
			// ENCODED length while the reader hands back DECODED bytes, so the ratio runs well
			// past 100%. This host does not compress .js today; a host that did would otherwise
			// produce a confidently wrong number, so an encoded response reports no total at all.
			var enc = res.headers.get('content-encoding'),
				total = enc ? 0 : (Number(res.headers.get('content-length')) || 0),
				reader = res.body.getReader(),
				got = 0;
			onProgress({ loaded: 0, total: total });
			return (function pump() {
				return reader.read().then(function (r) {
					if (r.done) { return null; }
					got += (r.value && r.value.length) || 0;
					onProgress({ loaded: got, total: total });
					return pump();
				});
			})();
		}).catch(function () { return null; });
	}

	// ------------------------------------------------------------------------------------------
	// **FETCHING THE ENGINE WHEN THE PAGE IS IDLE, FOR A VISITOR WHO HAS NOT ASKED FOR IT** (Task 726,
	// Tom, 2026-10-05: *"EPANET pre-fetch slowly: Yes."*). Task 608's background warm waits for a
	// network that can be solved; this one is for the visitor still looking at an empty map, so
	// that their first Run does not wait on 664 KB. "Slowly" is read as: last in line, and never
	// against a visitor who has said bandwidth matters.
	//
	// It only FETCHES. The bytes land where the next real load finds them (the browser's HTTP cache
	// and, through sw.php's cache-first route, the service worker's `engcalcs-assets` cache) and
	// nothing is parsed or run, so an idle visitor pays no CPU for a solver they may never use.
	// BOTH files are fetched, because the engine opens with a static import of ./slim/index.js: the
	// 664 KB alone would leave an offline first Run one 1.3 KB file short.
	//
	// Refused, each answered by a different string so the harness can tell them apart:
	//   'loaded'   the engine is already loading or loaded (enginePromise), or a prefetch ran
	//   'cached'   Cache Storage already holds it (a previous visit, or a previous Run)
	//   'savedata' the browser's Save-Data preference is on
	//   'slow'     the connection reports slow-2g or 2g (Mary's wish: "unless the connection says
	//              slow or metered")
	// NEVER REJECTS, and a failure is not retried: the load path still decides whether the engine
	// can be had, exactly as before. **A RUN NEVER WAITS BEHIND THE PREFETCH**: lpnEpanetLoad()
	// aborts a prefetch still in flight and starts its own ordinary-priority load at once (Perry,
	// 2026-10-05). An aborted fetch leaves nothing half-written: a Cache Storage entry is only put
	// from a complete response, and a body that errors mid-put rejects the put.
	var prefetchPromise = null, prefetchAbort = null;
	function prefetchRefusal() {
		var c = (typeof navigator !== 'undefined') ? navigator.connection : null;
		if (c && c.saveData) { return 'savedata'; }
		if (c && /(^|-)2g$/.test(String(c.effectiveType || ''))) { return 'slow'; }
		return '';
	}
	EngCalcs.lpnEpanetPrefetch = function (url) {
		var href = url || '/engcalcs/js/vendor/epanet-js.js',
			why = prefetchRefusal();
		if (enginePromise !== null || prefetchPromise !== null) { return Promise.resolve('loaded'); }
		if (why) { return Promise.resolve(why); }
		if (typeof fetch !== 'function') { return Promise.resolve('unsupported'); }
		var slim = href.replace(/[^\/]*$/, 'slim/index.js');
		prefetchAbort = (typeof AbortController === 'function') ? new AbortController() : null;
		var signal = prefetchAbort ? prefetchAbort.signal : undefined;
		function one(u) {
			return fetch(u, { credentials: 'same-origin', priority: 'low', signal: signal }).then(function (res) {
				return res.ok ? res.arrayBuffer() : null;
			});
		}
		var cached = (typeof caches !== 'undefined' && caches.match)
			? caches.match(href).catch(function () { return null; })
			: Promise.resolve(null);
		prefetchPromise = cached.then(function (hit) {
			if (hit) { return 'cached'; }
			return Promise.all([one(href), one(slim)]).then(function () { return 'fetched'; });
		}).catch(function () { return 'failed'; }).then(function (r) { prefetchAbort = null; return r; });
		return prefetchPromise;
	};

	EngCalcs.lpnEpanetLoad = function (url, onProgress) {
		if (enginePromise === null) {
			var href = url || '/engcalcs/js/vendor/epanet-js.js';
			if (prefetchAbort) { prefetchAbort.abort(); prefetchAbort = null; }
			enginePromise = watchFetch(href, onProgress).then(function () {
				return import(href);
			}).catch(function (err) {
				enginePromise = null;   // let the next caller try again
				throw err;
			});
		}
		return enginePromise;
	};

	// ------------------------------------------------------------------------------------------
	// KEEPING THE PROJECT OPEN ACROSS SOLVES.
	//
	// Measured by dev/lpn-spike/engine-bench.js, before this existed:
	//
	//   21 nodes     our .inp writer 0.01 ms    engine PARSE 1.18 ms    engine SOLVE 0.05 ms
	//   201 nodes    our .inp writer 0.26 ms    engine PARSE 1.68 ms    engine SOLVE 0.78 ms
	//
	// i.e. ~95% of the round trip was the engine re-reading a text file we had just re-written, on
	// a page that re-solves 300 ms after every keystroke. None of that cost was EPANET's.
	//
	// So a Project is opened once and kept, and an ordinary edit is pushed through the toolkit's
	// own setters (setJunctionData/setTankData/setPipeData/setNodeValue/setLinkValue/setCurve).
	//
	// THE FAILURE MODE THIS INTRODUCES, and why the split is DERIVED rather than declared. A stale
	// Project answers the OLD network with a perfectly converged, perfectly plausible set of
	// numbers -- no exception, no NaN, nothing on screen that looks wrong. The obvious design (let
	// the caller say "that was only a value edit") breaks silently the first time someone adds a
	// code path and forgets, and nothing would ever tell us. So the caller says NOTHING:
	// signatureOf() reduces the model to the things a setter CANNOT change -- which ids exist,
	// what type each one is, what each link connects, which pumps have a curve at all, the
	// friction method, the emitter exponent -- and any difference from the signature the open
	// Project was built from forces a full rebuild and reopen. A field added to the model in
	// future is therefore treated as a value (the cheap path) until someone puts it in the
	// signature; dev/lpn-spike/session-harness.js is what catches that being wrong, because it
	// mutation-tests the trigger instead of trusting it.
	//
	// Reopening costs 1.0-1.8 ms at this page's sizes and happens on discrete clicks -- placing an
	// element, deleting one, renaming an id, re-pointing a link, changing the friction method.
	// Nobody types those.
	//
	// UNITS ARE NOT IN THE SIGNATURE, ON PURPOSE. The model handed to this file is always SI
	// (js/looped-network.js's assembleModel() is the edge that converts), so a unit switch arrives
	// here as changed NUMBERS, and the value path is already right for it.
	var session = null;

	/**
	 * **THE POINTS A PUMP'S CURVE STATES TO EPANET, IN SI** (Task 586). `[0, y]` first when
	 * sampled, because EPANET reads three samples whose first point has Q > 0 as a DIFFERENT curve.
	 *
	 * **A CUSTOM CURVE GOES OUT AS ITSELF; A POWER-LAW ONE AS THE FIT'S OWN SAMPLING.** EPANET reads
	 * a curve of one point, or of three starting at zero flow, as a power law, and
	 * EngCalcs.lpnPumpFromCurve fits exactly that one, so for those the sampled fit and the typed
	 * points describe the same pump, and sampling keeps the speed baked into h0/a on the warm
	 * path. Every other curve -- two points, three not starting at zero, four or more -- EPANET
	 * runs as straight segments between the points it states, and so does the built-in solver
	 * (fix/pump-curve-multipoint), so the points themselves are the only honest input. That used to
	 * be drawn at more than three points, which left a two-point curve running as a parabola here
	 * and as a straight line in a file a visitor exported.
	 */
	function isCustomCurve(link) {
		var real = link.curveSI || [];
		return real.length > 0 && !!EngCalcs.lpnPumpFromCurve(real).custom;
	}
	// **THE POWER OF EVERY CONSTANT-POWER PUMP, GIVEN TO THE ENGINE THROUGH THE API** (see the POWER writer in lpnToInp for why not the
	// file's own text). EN_PUMP_POWER stores the number as the engine's `Km` with no conversion, and openH then divides it by Ucf[POWER] once
	// (validate.c constpowerpump(): R = -8.814 Km / Ucf[POWER]). Ucf[POWER] is 0.7457 while the engine is in an SI flow unit and 1 once
	// it has been switched to a US one, so the number is kilowatts in the first case and horsepower in the second: `engineUs` says which.
	// Call it after the last flow-unit switch and before openH.
	var EN_PUMP_POWER = 18, ENGINE_KW_PER_HP = 0.7457;
	function setPumpPowers(p, model, engineUs) {
		var i, l;
		for (i = 0; i < model.links.length; i++) {
			l = model.links[i];
			if (l.type === 'pump' && l.power > 0) { p.setLinkValue(p.getLinkIndex(l.id), EN_PUMP_POWER, engineUs ? l.power / ENGINE_KW_PER_HP : l.power); }
		}
	}
	function pumpCurveSamples(link, h0, a) {
		var real = link.curveSI || [], pts = [0, 0.5, 0.9], xs = [], ys = [], j, q, qMax;
		if (isCustomCurve(link)) {
			return {
				real: true,
				x: real.map(function (pt) { return pt[0] * 1000; }),
				y: real.map(function (pt) { return pt[1]; })
			};
		}
		qMax = Math.pow(h0 / a, 1 / link.b);
		for (j = 0; j < pts.length; j++) {
			q = qMax * pts[j];
			xs.push(q * 1000);
			ys.push(h0 - a * Math.pow(q, link.b));
		}
		return { real: false, x: xs, y: ys };
	}

	function isCurvedPump(link) {
		// Must stay identical to the test of lpnToInp's [PUMPS] writer for a HEAD row: a pump with neither a curve nor a power is
		// written there as a short fat pipe, so it is a PIPE to every setter below. The two are
		// held together by dev/lpn-spike/session-harness.js, which parses lpnToInp's own output.
		// A pump with a power (isPowerPump) is the writer's other [PUMPS] row, a POWER row: a pump to the engine, with no curve for
		// a setter to push (its power is set through setPumpPowers() and is in the signature).
		return link.type === 'pump' && !(link.power > 0) && (link.h0 > 0 || link.a > 0);
	}
	function isPowerPump(link) { return link.type === 'pump' && link.power > 0; }

	/**
	 * The warm path's curve, and it is the SAME answer lpnToInp's [CURVES] writer states -- one
	 * function now (Task 586), where it used to be two copies of the sampling held together by
	 * session-harness.js. The risk that duplication carried was a pump answering one way on the
	 * solve after a reopen and another way on the solve after a value edit.
	 *
	 * The SCALED coefficients, because the warm path is the single-instant one: an extended-period
	 * run re-opens the session (h0Base/aBase and the SPEED column are the eps path's, in lpnToInp).
	 */
	function pumpCurvePoints(link) { return pumpCurveSamples(link, link.h0, link.a); }

	/**
	 * Everything about a model that a setter cannot reach. Same string => the open Project is
	 * still the right shape and only values need pushing.
	 */
	// One flat string for a bag of settings, one level deep: `reactions` carries three id-keyed
	// maps inside it, and a per-pipe coefficient must move the signature exactly as a global does.
	function bagSignature(o) {
		var b = o || {};
		return Object.keys(b).sort().map(function (k) {
			var v = b[k];
			if (v && typeof v === 'object') {
				return k + '=' + Object.keys(v).sort().map(function (id) {
					return id + ':' + v[id];
				}).join(',');
			}
			return k + '=' + v;
		}).join('');
	}
	// THE STAND-IN WIDTH OF A VIRTUAL PIPE (Tom, 2026-11-09: "1000mm isn't good enough ... use the
	// project maximum"; 2026-12-21: "at least twice the largest ordinary pipe in the project"): twice the largest
	// diameter, in metres, among the model's ordinary pipes (not virtual, not length 0) in the network being run.
	// A project with no other pipe falls back to 1 m.
	// The model is already the scenario's, so this is the scenario's maximum.
	function virtualStandInDiameter(model) {
		var d = 0;
		(model.links || []).forEach(function (l) {
			if (l.type === 'pipe' && !l.virtual && l.length > 0 && l.diameter > d) { d = l.diameter; }
		});
		return d > 0 ? 2 * d : 1;
	}
	// THE HOLD ITSELF (see pinFullTanks() in the run loop for why). `p` is an engine project in the middle of a
	// run (after nextH()), `nodeIdx` the model's node ids to engine indexes, `pinned` a record the caller keeps
	// of the tanks that had to be set by EN_TANKLEVEL (their initial levels need restoring).
	EngCalcs.lpnHoldFullTanks = function (p, model, nodeIdx, pinned) {
		var k, n, ix, h, el, mx, j, v, done;
		for (k = 0; k < model.nodes.length; k++) {
			n = model.nodes[k];
			if (n.type !== 'tank' || !(n.diameter > 0) || n.overflow) { continue; }
			try {
				// Everything here is in the engine's own length unit, which is not always metres (a run in US units
				// reads feet), so no number of the model's is mixed with one of the engine's.
				ix = nodeIdx[n.id];
				// The initial level, as the engine states it, before anything here can move it (restoreTankStarts()).
				if (pinned['@' + n.id] === undefined) { pinned['@' + n.id] = p.getNodeValue(ix, EN_TANKLEVEL); }
				h = p.getNodeValue(ix, EN_HEAD);
				el = p.getNodeValue(ix, EN_ELEVATION);
				mx = p.getNodeValue(ix, EN_MAXLEVEL);
				if (!(mx > 0) || !(h >= el + mx - 1e-7)) { continue; }
				try { p.setNodeValue(ix, EN_MAXLEVEL, h - el - 1e-12); }
				catch (e225) {
					// A tank that started full: its maximum cannot go under its initial level. Set its level to the
					// greatest value the engine takes at or under its maximum.
					done = false;
					for (j = 8; j >= -8 && !done; j--) {
						v = mx * (1 + j * 2.3e-16);
						try { p.setNodeValue(ix, EN_TANKLEVEL, v); pinned[n.id] = true; done = true; } catch (e) { /* above Hmax */ }
					}
				}
			} catch (err) { /* the engine could not be asked or told; the tank is left as it stands */ }
		}
	};
	function signatureOf(model) {
		var parts = [model.method || 'hw', model.emitterExponent || 0.5], i, n, l;
		// **EVERY `[OPTIONS]` VALUE IS IN THE SIGNATURE, AND IT HAS TO BE** (Task 553). These are
		// written into the `.inp` text and nothing pushes them afterwards -- there is no setter for
		// Accuracy or Viscosity the warm path could use. Left out, a person who changed Accuracy or
		// Specific gravity in Settings and pressed solve got the PREVIOUS session's options back,
		// silently and forever, because the network's SHAPE had not changed. Measured before this
		// line existed: fourteen different option sets on one four-pipe network returned the
		// identical head to the last bit, including `Trials 1 Unbalanced Stop`, which cannot
		// converge and must refuse.
		//
		// Sorted, because `hydraulics` is built by two different writers (the importer's own scan
		// order and the Settings box's) and key ORDER is not a fact about the network.
		var hyd = model.hydraulics || {};
		parts.push(Object.keys(hyd).sort().map(function (k) {
			return k + '=' + hyd[k];
		}).join(''));
		// **AND EVERY WATER-QUALITY VALUE, FOR EXACTLY THE SAME REASON** (Task 566, 2026-09-04).
		// The `Quality` option, `[QUALITY]` and `[REACTIONS]` are written into the `.inp` TEXT and
		// nothing pushes them into a warm session afterwards -- there is no setter for a bulk
		// coefficient any more than there is one for Accuracy. Left out, a person who changed the
		// analysis, the trace node or a reaction coefficient and pressed Run got the previous
		// session's answer back, silently, for as long as the network's SHAPE held. That is the
		// defect the paragraph above records for `hydraulics`, one field over, and it was missed when
		// the chemical mode landed because a mode change usually moves something else as well.
		//
		// Sorted for the same reason: these bags are built by the importer's scan order and by the
		// Settings box, and key order is not a fact about the network.
		parts.push('q' + bagSignature(model.quality));
		parts.push('r' + bagSignature(model.reactions));
		for (i = 0; i < model.nodes.length; i++) {
			n = model.nodes[i];
			// **A TANK'S VOLUME CURVE IS IN THE SIGNATURE, AND IT HAS TO BE** (Task 587), for the
			// same reason a GPV's is below: the curve is written into the `.inp` TEXT, and the warm
			// path pushes a tank's numbers through setTankData without touching the rows of the
			// curve it names. Left out, a user who edited the curve in the Library and pressed Run
			// would get the previous curve's schedule back for as long as the network's SHAPE held,
			// which is the silent stale answer this signature exists to make impossible.
			parts.push('n' + n.id + '\u0001' + n.type +
				'\u0001' + (n.type === 'tank' && n.volCurve ? n.volCurve : '') +
				'\u0001' + (n.type === 'tank' && n.volCurveSI
					? n.volCurveSI.map(function (q) { return q[0] + ',' + q[1]; }).join(';')
					: '') +
				'\u0001' + (n.type === 'tank' ? (n.minVolume > 0 ? n.minVolume : 0) + (n.overflow ? 'Y' : '') : ''));
		}
		for (i = 0; i < model.links.length; i++) {
			l = model.links[i];
			// isCurvedPump decides whether this link is a [PUMPS] row or a [PIPES] row, so a pump
			// gaining or losing its curve is a topology change even though nothing moved.
			// VALVE TYPE IS IN THE SIGNATURE, and it has to be. The setting of a PRV is a
			// pressure and the setting of an FCV is a flow, so retyping a valve changes what the
			// number beside it MEANS. Pushing a new
			// type through a setter is not possible anyway: EPANET fixes a link's type when the
			// file is read.
			parts.push('l' + l.id + '\u0001' + l.type + '\u0001' + l.from + '\u0001' + l.to + '\u0001' + (l.valveFixed || '') +
				'\u0001' + (isCurvedPump(l) ? 'c' : (isPowerPump(l) ? 'w' + l.power + ':' + l.pumpSpeed : 'p')) +
				// **HOW MANY POINTS A PUMP'S CURVE HAS IS A TOPOLOGY FACT** (Task 586). EPANET
				// decides what KIND of pump curve it is holding -- a fitted power law or a
				// piecewise-linear custom curve -- when the file is read, and setCurve() on a
				// different number of points cannot re-ask that question. The VALUES still ride the
				// warm path through setCurve(); only the count re-opens.
				// **AND THE SPEED JOINS IT FOR A CURVE WRITTEN AS ITSELF, AND ONLY THERE.** A fitted
				// curve carries the affinity scaling in its own points, so setCurve() pushes a speed
				// change with them; a real curve states the speed in its [PUMPS] row, which no setter
				// on this path rewrites -- so without this a speed edit would silently be ignored,
				// which is the stale answer this signature exists to make impossible.
				'\u0001' + (l.type === 'pump'
					? String((l.curveSI || []).length)
						+ (isCustomCurve(l) ? ':' + l.speed + ':' + l.speedPattern : '')
					: '') +
				'\u0001' + (l.type === 'valve' ? String(l.valveType || 'TCV').toUpperCase() : '') +
				// **A GPV'S CURVE IS IN THE SIGNATURE, AND IT HAS TO BE.** Every other valve's behaviour
				// is a SETTING, which the warm path pushes through setLinkValue on every solve. A GPV's
				// is a CURVE, and EPANET refuses to be controlled through the API at all for one (error
				// 207, "attempt to control CV/GPV link"), so pushValues() deliberately skips it. Nothing
				// else would then notice a curve the user edited, and the answer would silently be the
				// PREVIOUS curve's -- exactly the stale answer this signature exists to make impossible.
				// Measured before the fix: a curve steepened at every point still reported the old 6 m.
				'\u0001' + (l.type === 'valve' && String(l.valveType || '').toUpperCase() === 'GPV'
					? (l.curvePoints || []).map(function (q) { return q[0] + ',' + q[1]; }).join(';')
						// **AND ITS STATUS**: error 207 refuses EN_INITSTATUS on a GPV too, so a Closed
						// GPV could never reach a warm session (54 L/s through a closed valve).
						+ (l.status === 'closed' ? ':shut' : '')
					: '') +
				// **A PUMP'S STATUS IS IN THE SIGNATURE, AND IT HAS TO BE** (2026-09-25). A session
				// opened with a pump shut and then handed EN_INITSTATUS = open by pushValues() still
				// solves with that pump delivering nothing: measured on Net3's pump 10, shut at 0:00
				// and opened by its control at 1:00, 30 psi low at Junction 10 against the run it was
				// asked to reproduce, while the same model opened cold was right to 0.0001 psi. So a
				// pump opening or shutting reopens the Project from its text, which is always right.
				'\u0001' + (l.type === 'pump' ? (l.status === 'closed' ? 'shut' : 'open') : '') +
				// **A CHECK-VALVE PIPE IS A LINK TYPE TO EPANET** (CVPIPE, fixed when the file is read),
				// and error 207 refuses EN_INITSTATUS on one, so turning CV on or off reopens the Project.
				'\u0001' + (l.type === 'pipe' && l.status === 'cv' ? 'cv' : '') +
				// A pipe turning virtual (Task 822) is written as a different [PIPES] row, so it reopens.
				'\u0001' + (l.virtual ? 'v' + virtualStandInDiameter(model) : ''));
		}
		// U+0001 between fields and U+0002 between records, because an id is user-typed: with a
		// plain separator a node called "A|B" could forge another network's signature, and the
		// consequence of a signature COLLISION is precisely the silent stale answer above.
		return parts.join('\u0002');
	}

	function closeSession() {
		if (session && session.project) {
			try { session.project.close(); } catch (e) { /* already closed or torn down */ }
		}
		session = null;
	}

	// Build the .inp, hand EPANET a fresh Project, and cache everything that stays fixed for as
	// long as the signature holds: the index of every node, link and pump curve, and lpnToInp's
	// warnings, which depend on the signature alone (a warning raised from a VALUE would go
	// stale under an edit and must be recomputed at every solve, not cached here).
	// THE WORKSPACE OUTLIVES THE PROJECT. A Workspace owns the instantiated WASM engine; a Project
	// is one network inside it. Building a new Workspace and calling loadModule() per solve costs
	// 8-9 ms of a ~10 ms solve -- five times more than the .inp parse. Keeping it means even a
	// TOPOLOGY click pays ~1.5 ms rather than ~10.
	var workspace = null, workspaceUrl;

	/**
	 * **A REFUSAL RETIRES THE ENGINE IT HAPPENED IN** (Tom, 2026-10-14: "memory access out of
	 * bounds" on a network with nothing unusual in it).
	 *
	 * Measured on the vendored epanet-js 0.9.0, in node and in Chromium alike: closing a Project
	 * whose open() EPANET refused leaves the engine's memory damaged, and some later call in the
	 * SAME Workspace fails for no reason of its own -- a malloc that never returns in one order of
	 * calls, a "memory access out of bounds" trap on every call after it in another (Tom's message,
	 * word for word). dev/lpn-spike/epanet-topology-refusal-harness.js, part E, holds a sequence
	 * that does it through this file's own functions. Not closing the refused Project
	 * avoids the damage but leaks it, and its report (the only place EPANET names the offending
	 * line) is unreadable until it is closed.
	 *
	 * So the refused Project is closed for its report, and then the whole Workspace is dropped:
	 * the warm session goes with it WITHOUT being touched, and the next solve or run builds a
	 * fresh engine. That costs one ~9 ms instantiation per refusal, and a refusal is rare. A run
	 * still walking the old Workspace keeps its own reference and finishes there.
	 */
	function retireEngine() {
		session = null;
		workspace = null;
	}

	function workspaceFor(mod, moduleUrl) {
		if (workspace && workspaceUrl === moduleUrl) { return Promise.resolve(workspace); }
		return Promise.resolve().then(function () {
			var ws = new mod.Workspace();
			return Promise.resolve(ws.loadModule()).then(function () {
				workspace = ws;
				workspaceUrl = moduleUrl;
				return ws;
			});
		}).then(null, function (err) { throw lpnStage(err, 'engine'); });
	}

	// **A FAILED RUN SAYS WHICH STAGE FAILED**, because the three have three different remedies and
	// the banner used to give the first one for all of them. 'fetch': the module never arrived.
	// 'engine': it arrived and the browser would not start it (WebAssembly refused). 'run': it
	// started and the run itself threw, which is a defect in this page. The first stage to tag an
	// error keeps it.
	function lpnStage(err, stage) {
		var e = (err && typeof err === 'object') ? err : new Error(String(err));
		if (!e.lpnStage) { e.lpnStage = stage; }
		return e;
	}
	function stageOf(p, stage) { return p.then(null, function (err) { throw lpnStage(err, stage); }); }
	// Which message a failed run earns. Offline is only ever a fetch that failed with the browser
	// reporting no network; an engine or run failure while offline is still an engine or run failure.
	// The sentence for a cause other than 'offline', from pageConfig. {wrong} in the run sentence is
	// this language's own label of the one-tap report link, so every language names its own link.
	EngCalcs.lpnEngineReason = function (why) {
		var pc = EngCalcs.pageConfig || {};
		if (why === 'fetch') { return pc.lpn_time_engine_fetch_failed || 'The download of the EPANET solver failed. Reload the page to try again; a firewall, proxy, or browser extension may be blocking it.'; }
		if (why === 'engine') { return pc.lpn_time_engine_start_failed || 'The browser refused to start the EPANET solver. WebAssembly may be turned off by a security setting or an extension.'; }
		if (why === 'run') {
			return (pc.lpn_time_engine_run_failed || 'The EPANET run failed. That is a defect in this page; use the {wrong} link to report it.')
				.replace('{wrong}', pc.lpn_wrong_btn || 'Something wrong here?');
		}
		return '';
	};
	EngCalcs.lpnEngineFailWhy = function (err) {
		var stage = (err && err.lpnStage) || 'run';
		if (stage === 'fetch' && typeof navigator !== 'undefined' && navigator.onLine === false) { return 'offline'; }
		return stage;
	};

	function openSession(mod, model, sig, moduleUrl) {
		closeSession();
		var built = EngCalcs.lpnToInp(model);
		return workspaceFor(mod, moduleUrl).then(function (ws) {
			var p = new mod.Project(ws);
			ws.writeFile('net.inp', built.inp);
			p.open('net.inp', 'net.rpt', 'net.out');
			setPumpPowers(p, model, false);   // the session stays in LPS
			var s = {
				ws: ws, project: p, sig: sig, moduleUrl: moduleUrl || null,
				warnings: built.warnings, nodeIdx: {}, linkIdx: {}, curveIdx: {}
			}, i, n, l;
			for (i = 0; i < model.nodes.length; i++) {
				n = model.nodes[i];
				s.nodeIdx[n.id] = p.getNodeIndex(n.id);
			}
			for (i = 0; i < model.links.length; i++) {
				l = model.links[i];
				s.linkIdx[l.id] = p.getLinkIndex(l.id);
				if (isCurvedPump(l)) { s.curveIdx[l.id] = p.getCurveIndex('C_' + l.id); }
			}
			session = s;
			return s;
		});
	}

	// Push the model's numbers into an already-open Project. Every conversion here has to match
	// the corresponding one in lpnToInp exactly -- the same trap the writer has, and just as
	// silent: a diameter pushed in metres solves fine, for a pipe a thousand times too narrow.
	function pushValues(s, model) {
		var p = s.project, method = model.method || 'hw', i, n, l, idx, pts;
		for (i = 0; i < model.nodes.length; i++) {
			n = model.nodes[i];
			idx = s.nodeIdx[n.id];
			if (n.type === 'reservoir') {
				// EPANET keeps a reservoir's total head in its ELEVATION property -- there is no
				// separate head field -- which is why [RESERVOIRS] is written with head above.
				p.setNodeValue(idx, EN_ELEVATION, n.head || 0);
			} else if (n.type === 'tank') {
				// One call, because the checks EPANET runs are on the SET: pushing these one at a
				// time can transiently violate min <= level <= max and be rejected. All lengths in
				// metres under LPS, the vessel diameter included (see the [TANKS] note above).
				// **AND THE VOLUME CURVE'S NAME WITH THEM** (Task 587). The eighth argument is the
				// `[TANKS]` eighth column, so a tank that names a curve keeps naming it across a
				// warm solve; the curve's own ROWS are not pushed here, because a change to them
				// reopens the Project through signatureOf() instead. `''` is a cylinder, and is set
				// every time rather than skipped, for the same reason the emitter below is: a tank
				// that HAD a curve and lost it must not go on filling on the old shape's schedule.
				p.setTankData(idx, n.elev || 0, n.level || 0, n.minLevel || 0,
					n.maxLevel || 0, n.diameter || 0, n.minVolume > 0 ? n.minVolume : 0,
					(n.volCurve && n.volCurveSI && n.volCurveSI.length) ? 'V_' + n.volCurve : '');
			} else {
				// Demand m3/s -> L/s. Empty pattern id = no time pattern, matching the [JUNCTIONS]
				// rows (this page has no patterns).
				p.setJunctionData(idx, n.elev || 0, (n.demand || 0) * 1000, '');
				// Set the emitter EVERY time, including to 0. lpnToInp only writes an [EMITTERS]
				// row for a node that has one, so skipping the zero case would leave a node that
				// HAD an emitter and lost it still discharging -- a value edit that silently did
				// not take, which is the whole class of bug this section is trying not to create.
				p.setNodeValue(idx, EN_EMITTER, (n.emitter > 0 ? n.emitter * 1000 : 0));
			}
		}
		for (i = 0; i < model.links.length; i++) {
			l = model.links[i];
			idx = s.linkIdx[l.id];
			if (isCurvedPump(l)) {
				pts = pumpCurvePoints(l);
				p.setCurve(s.curveIdx[l.id], pts.x, pts.y);
			} else if (l.type === 'pump') {
				// A constant-power pump (a POWER row: its power is in the signature and was set when the session opened), or a curveless one,
				// a stand-in pipe whose geometry lpnToInp fixes from the method, and the method is in the signature. Only its status can change.
			} else if (l.virtual) {
				// A virtual pipe (Task 822) is the same stand-in: its geometry is fixed, only its status moves.
			} else if (l.type === 'valve') {
				// A VALVE IS NOT A PIPE AND setPipeData() IS NOT VALID ON ONE. Without this branch
				// a valve falls through to the pipe branch and its SETTING is never pushed at all.
				//
				// ORDER IS LOAD-BEARING, AND GETTING IT WRONG COSTS THE WHOLE VALVE. In EPANET a
				// valve has THREE states, not two: closed, fully open, and ACTIVE (controlling to
				// its setting). Writing EN_INITSTATUS = OPEN puts it in the fully-open state, where
				// the setting is IGNORED -- that is what "open" means for a valve, as distinct from
				// a pipe, where it only means not closed. Writing EN_INITSETTING is what puts it
				// back into the active state. So the status is written HERE, before the setting,
				// and the shared status line below skips valves entirely.
				//
				// Written in the other order the network solves with the valve wide open: measured
				// as exactly one k V^2/2g of missing head (0.271 m on cases.valveTcvCase) with the
				// flows still agreeing to 2e-10 m3/s. A plausible number in a plausible place.
				//
				// Same two unit traps as the [VALVES] writer above, and they must agree with it or
				// the cold path and the warm path answer differently: diameter m -> MILLIMETRES
				// (the pipe convention, the opposite of a tank's), and the setting means a
				// different quantity per type, of which only FCV is scaled.
				// **A GPV IS NOT CONTROLLABLE FROM THE API AT ALL, and EPANET says so by name:**
				// error 207, "attempt to control CV/GPV link", thrown by setLinkValue on its status
				// OR its setting. Its behaviour is entirely its curve, which arrived with the file
				// and cannot be pushed through this warm path -- so a GPV whose curve changed needs
				// a REBUILD, and signatureOf() carries its points for exactly that reason.
				//
				// Diameter is still pushed: it is a geometric property, not a control.
				p.setLinkValue(idx, EN_DIAMETER, l.diameter * 1000);
				// **AND ITS MINOR LOSS, AFTER THE DIAMETER** (Task 733): a PRV/PSV/FCV/PBV applies it
				// whenever it is not holding its setting, and without this line a warm session kept
				// the loss of the first network it read -- found by native-valve-harness.js as
				// exactly one k V^2/2g on an open PRV. After, because EN_DIAMETER rescales the stored
				// loss by the diameter ratio and EN_MINORLOSS converts with the current diameter. A
				// TCV's is written as [VALVES] writes it (EngCalcs.lpnLinkK).
				p.setLinkValue(idx, EN_MINORLOSS, l.k || 0);
				if (String(l.valveType || 'TCV').toUpperCase() === 'GPV') { continue; }
				p.setLinkValue(idx, EN_INITSTATUS, l.status === 'closed' ? 0 : 1);
				// A valve FIXED open (valveFixed 'open', every type but GPV) has no setting in EPANET: [STATUS] Open unset it
				// when the .inp was read (input3.c), so the setting is not written here or it would start regulating again.
				if (l.status !== 'closed' && l.valveFixed !== 'open') {
					p.setLinkValue(idx, EN_INITSETTING,
						String(l.valveType || 'TCV').toUpperCase() === 'FCV'
							? (l.setting || 0) * 1000
							: (l.setting || 0));
				}
				continue;
			} else {
				// length m, diameter m -> mm, minor-loss coefficient dimensionless.
				p.setPipeData(idx, l.length, l.diameter * 1000, roughnessFor(method, l), l.k || 0);
			}
			// Valves never reach this line -- they `continue` above, having written their own
			// status BEFORE their setting. See that comment for why the order cannot be shared.
			// A CV pipe is skipped: EPANET decides its status itself, and refuses to be told (207).
			if (l.type === 'pipe' && l.status === 'cv') { continue; }
			p.setLinkValue(idx, EN_INITSTATUS, l.status === 'closed' ? 0 : 1);
		}
	}

	/**
	 * **A REFUSAL AND AN ABSENT ENGINE ARE DIFFERENT CONDITIONS, AND THEY LEAVE HERE BY DIFFERENT
	 * DOORS** (ROADMAP Task 471).
	 *
	 * EPANET refusing our `.inp` is a fact about THIS NETWORK -- one dangling control, one setting
	 * it would not take -- and the user has to be told what it objected to. The engine being
	 * unreachable is a fact about this SESSION: the network is fine, there is nothing to fix, and
	 * the honest answer is the one instant our own solver can give.
	 *
	 * Both used to arrive as a rejected promise, so the page's single rejection handler called
	 * noEngine() for both -- and a run EPANET refused outright looked exactly like a run that
	 * happened, with our steady answer on screen and nothing saying the engine never ran. That is
	 * the whole of Task 471. **A rejected promise now means only "no engine"**; a refusal is a
	 * RESOLVED result carrying `refused: true`. The two can no longer be confused by a caller that
	 * forgets to look, because they no longer arrive at the same place.
	 *
	 * `engineError` is EPANET's own words, verbatim and untranslated: they name what it choked on,
	 * which is the part a user can act on, and nothing of ours could reconstruct them. The caller
	 * says the rest in the user's language.
	 */
	/**
	 * **WHICH LINK EPANET HAD CLOSED WHEN A RUN STOPPED, AND WHY** (R-402; Tom, 2026-10-15:
	 * "It seems to me that the solver should be smart enough to handle 0"). Error 110 says only
	 * that EPANET "cannot solve network hydraulic equations". Its status report says more, at the
	 * stop: "System ill-conditioned at node X", "Pipe L temporarily closed" (or "changed from open
	 * to temporarily closed"), and sometimes "Node Y disconnected at ...". This reads those back
	 * and adds the one fact the report leaves out: whether L joins a tank that stood full or empty,
	 * which is why EPANET closes such a link (to keep water out of a full tank, or in an empty one).
	 *
	 * Measured on Tom's Fotobi project with its demand patterns at 0 (dev/lpn-spike/zero-demand-stop-harness.js): a
	 * full tank, no water moving, pipes with minor losses. EPANET closes and reopens the pipe beside
	 * the tank on flows of next to nothing, and at one of those closures its matrix gives out. Stock
	 * EPANET on the exported .inp stops identically, and no [OPTIONS] value changes it. Nothing here
	 * changes a number; it only says which link, which tank and which nodes.
	 *
	 * Returns { link, nodes, tank, tankState } or null where the report names no closed link at
	 * the stop.
	 */
	EngCalcs.lpnRunCutOff = function (report, model, tankStates) {
		var lines = String(report || '').split(/\r?\n/), i, m, stopAt = -1, clock = null, link = null,
			nodes = [], seen = {}, lk, ends, k, tank = null, st = null;
		// The stop is the last time-stamped line before the error line.
		for (i = 0; i < lines.length; i++) {
			if (/Error 110\b/.test(lines[i])) { stopAt = i; break; }
		}
		if (stopAt < 0) { return null; }
		for (i = stopAt - 1; i >= 0 && clock === null; i--) {
			m = /^\s*(\d+:\d\d:\d\d):/.exec(lines[i]);
			if (m) { clock = m[1]; }
		}
		if (clock === null) { return null; }
		function add(id) { if (!seen[id]) { seen[id] = true; nodes.push(id); } }
		for (i = 0; i < stopAt; i++) {
			m = /^\s*(\d+:\d\d:\d\d):\s+(?:Pipe|Pump|Valve|\w+) (\S+) (?:temporarily closed|changed from \S+ to (?:temporarily )?closed)\s*$/.exec(lines[i]);
			if (m && m[1] === clock) { link = m[2]; }
		}
		// A link closed earlier and still closed is not logged again at the stop; EPANET then names
		// it in its own "System disconnected because of Link L" warning.
		if (link === null) {
			for (i = 0; i < stopAt; i++) {
				m = /System disconnected because of Link (\S+)/.exec(lines[i]);
				if (m) { link = m[1]; }
			}
		}
		if (link === null) { return null; }
		// The nodes the engine itself names at the stop: disconnected ones where it lists them,
		// else the node it could not solve for.
		for (i = 0; i < stopAt; i++) {
			m = /WARNING: Node (\S+) disconnected at (\S+) hrs/.exec(lines[i]);
			if (m && m[2] === clock) { add(m[1]); }
		}
		if (!nodes.length) {
			for (i = 0; i < stopAt; i++) {
				m = /^\s*(\d+:\d\d:\d\d):\s+System ill-conditioned at node (\S+)/.exec(lines[i]);
				if (m && m[1] === clock) { add(m[2]); }
			}
		}
		if (!nodes.length) { return null; }
		lk = ((model && model.links) || []).filter(function (l) { return String(l.id) === link; })[0];
		if (lk) {
			ends = [lk.from, lk.to];
			for (k = 0; k < ends.length; k++) {
				if (tankStates && (tankStates[ends[k]] === 'full' || tankStates[ends[k]] === 'empty')) {
					tank = String(ends[k]); st = tankStates[ends[k]]; break;
				}
			}
		}
		return { link: link, nodes: nodes, tank: tank, tankState: st };
	};

	function engineRefusal(err, extra) {
		var out = {
			ok: false, refused: true, engine: 'epanet', issues: [], warnings: [],
			converged: false, iterations: 0,
			// EPANET's words are "Error 110: cannot solve ..."; the wrapper prefixes its own
			// "EPANET Error 110: ", which put the code on screen twice. Its prefix goes, EPANET's stays.
			engineError: String((err && err.message) || err || 'Error: EPANET refused the network and gave no reason.').replace(/^EPANET Error (\d+): (Error \1:)/, '$2')
		}, k;
		for (k in (extra || {})) {
			if (Object.prototype.hasOwnProperty.call(extra, k)) { out[k] = extra[k]; }
		}
		return out;
	}

	/**
	 * Drop the open Project. The page never needs this -- the signature handles every edit -- but
	 * a test that wants to time or prove the cold path needs a way back to it, and so does any
	 * caller that has to release the WASM heap.
	 */
	// The session signature, exposed for dev/lpn-spike/reaction-anchor-harness.js. Reusing a warm
	// session for a model that changed is a SILENT wrong answer, so the one string that decides it
	// is worth asserting directly rather than inferring from two engine runs.
	EngCalcs.lpnEpanetSignatureForTest = function (model) { return signatureOf(model); };
	EngCalcs.lpnEpanetReset = function () { closeSession(); };

	/**
	 * Solve through the real EPANET engine, returning the SAME SHAPE lpnSolve returns, in the
	 * SAME SI units, so the caller can swap engines without touching anything downstream.
	 *
	 * Async, unavoidably: the WASM module has to be instantiated. The native solver stays the
	 * default precisely because it is not.
	 *
	 * Structural diagnostics still run through lpnDiagnose FIRST and are still ours. EPANET
	 * reports these as numeric error codes with no offending id attached, which is strictly
	 * worse for a user staring at a drawing -- "node J7 is isolated behind a closed link" beats
	 * "error 110" every time.
	 */
	function solveEpanetInner(model, options) {
		var opts = options || {};
		var issues = EngCalcs.lpnDiagnose(model);
		if (issues.length > 0) {
			return Promise.resolve({ ok: false, issues: issues, converged: false, iterations: 0, engine: 'epanet' });
		}

		var sig = signatureOf(model);
		var url = opts.moduleUrl || null;

		// **ONLY THIS CALL MAY REJECT**, and its rejection means the module could not be fetched or
		// instantiated -- no engine. Everything after it is EPANET reading OUR network, and a throw
		// there is a REFUSAL, which resolves instead. See engineRefusal().
		return stageOf(EngCalcs.lpnEpanetLoad(opts.moduleUrl), 'fetch').then(function (mod) {
			// Reuse the open Project when the model is still the same SHAPE; otherwise rebuild.
			// getting this wrong in the reuse direction is the silent-stale-answer failure the
			// section comment above is about, so the test is on the derived signature and on
			// nothing the caller told us.
			var reusable = session && session.sig === sig && session.moduleUrl === url;
			return Promise.resolve(reusable ? session : openSession(mod, model, sig, url));
		}).then(function (s) {
			try {
				pushValues(s, model);

				var p = s.project;
				p.openH();
				p.initH(0);
				p.runH();
				// **ASKED, NOT ASSUMED** (Task 565). `runH()`'s own return is the current TIME, not
				// a status -- the wrapper eats the warning code -- so the question is put to the
				// engine's statistics instead. See convergenceOf().
				var conv = convergenceOf(p);

				var heads = {}, pressures = {}, flows = {}, headlosses = {}, velocities = {}, statuses = {},
					demands = null, deficits = null, pda = EngCalcs.lpnDemandModelIsPda(model),
					i, n, k, link, idx;
				// **UNDER PDA A JUNCTION RECEIVES WHAT ITS PRESSURE ALLOWS** (Task 762). EN_DEMAND is
				// then the delivered flow and EN_DEMANDDEFICIT the shortfall against the request,
				// both L/s. Absent under DDA, where every demand is met by definition.
				if (pda) { demands = {}; deficits = {}; }

				for (i = 0; i < model.nodes.length; i++) {
					n = model.nodes[i];
					idx = s.nodeIdx[n.id];
					heads[n.id] = p.getNodeValue(idx, EN_HEAD);
					pressures[n.id] = tankGroundPressure(n, p.getNodeValue(idx, EN_PRESSURE), specificGravityOf(model));
					if (pda && n.type !== 'reservoir' && n.type !== 'tank') {
						demands[n.id] = p.getNodeValue(idx, EN_DEMAND) / 1000;
						deficits[n.id] = Math.max(0, p.getNodeValue(idx, EN_DEMANDDEFICIT)) / 1000;
					}
				}
				for (k = 0; k < model.links.length; k++) {
					link = model.links[k];
					idx = s.linkIdx[link.id];
					// L/s -> m3/s, and EPANET's headloss is already m for a pipe.
					flows[link.id] = p.getLinkValue(idx, EN_FLOW) / 1000;
					velocities[link.id] = link.virtual ? 0 : p.getLinkValue(idx, EN_VELOCITY);
					headlosses[link.id] = link.virtual ? 0 : p.getLinkValue(idx, EN_HEADLOSS);
					// A check-valve pipe's state is the solve's answer, so it is reported, as the
					// built-in solver reports it.
					if (link.status === 'cv') { statuses[link.id] = p.getLinkValue(idx, EN_STATUS) > 0 ? 'open' : 'closed'; }
				}

				// closeH() but NOT close(): the hydraulics workspace is per-solve, the parsed
				// network is what we are keeping.
				p.closeH();

				return {
					ok: true,
					engine: 'epanet',
					engineVersion: s.ws.version,
					// **EMPTY BECAUSE IT WAS EARNED, NOT BECAUSE NOBODY LOOKED** (Task 565's second
					// half). `issues` is lpnDiagnose()'s vocabulary -- our own structural findings,
					// each naming an offending id -- and lpnSolveEpanet() returns early above when
					// it has any, so reaching here means it found none. EPANET has no second list
					// of its own to merge in here: what it can say about a completed run is the
					// convergence state, which is now read and carried, and its refusals, which
					// arrive as a throw and become engineRefusal(). The two statistics that WOULD
					// belong here, deficient nodes and demand reduction, exist only under
					// pressure-driven analysis, which this bridge never asks for.
					issues: [],
					warnings: s.warnings,
					converged: conv.converged,
					iterations: conv.iterations,
					relativeError: conv.relativeError,
					accuracy: conv.accuracy,
					heads: heads,
					pressures: pressures,
					demands: demands,
					demandDeficits: deficits,
					flows: flows,
					headlosses: headlosses,
					velocities: velocities,
					statuses: statuses
				};
			} catch (e) {
				// A Project that threw part-way through is of unknown state -- half its values
				// pushed, hydraulics possibly still open. Keeping it would make the NEXT solve
				// answer from that unknown state, so drop it -- and the engine it lives in, untouched
				// (retireEngine()) -- and let the next call reopen cold.
				retireEngine();
				return engineRefusal(e, { warnings: s.warnings || [] });
			}
		}, function (e) {
			// openSession() itself threw: EPANET would not even parse the file we wrote. The same
			// condition one step earlier, and the same answer.
			retireEngine();
			return engineRefusal(e, {});
		});
	}
	// **ONE EPANET JOB AT A TIME IN THE SHARED WORKSPACE.** Two solves started together used to share
	// the warm session: the second, finding a different signature, closed the Project the first was
	// about to solve in, and both came back refused ("Error 102: no network data available"). A run
	// and a run, or a run and a solve, shared the Workspace's one filesystem: both write temp.out,
	// and the run-report box refreshing itself (applySolveResult -> lpnTimeReportAsync) started a
	// run while a visitor's own run was still going. The file read back was truncated. Every job,
	// steady solve or period run, now waits for the one before it. There is no superseded-job
	// notion in this file to drop jobs by, so none is dropped; a steady solve takes milliseconds.
	var jobQueue = Promise.resolve();
	function queued(job) {
		var p = jobQueue.then(job);
		jobQueue = p.then(function () {}, function () {});
		return p;
	}
	EngCalcs.lpnSolveEpanet = function (model, options) {
		return stageOf(queued(function () { return solveEpanetInner(model, options); }), 'run');
	};

	/**
	 * **A RESULTS FILE IS READ ONLY IF IT IS ALL THERE.** The vendored readBinary() trusts the counts
	 * in the file's own header and allocates by them, so a truncated or overwritten file sends it into
	 * an allocation without bound and the tab dies of out-of-memory. This checks first and throws a
	 * plain Error instead: the magic number at both ends, and that the declared periods fit the bytes.
	 */
	EngCalcs.lpnCheckOutBytes = function (bytes) {
		var MAGIC = 516114521, PROLOG_INTS = 15, EPILOG = 28, dv, n, links, periods, per;
		if (!bytes || typeof bytes.length !== 'number' || bytes.length < PROLOG_INTS * 4 + EPILOG) {
			throw new Error('EPANET results file is truncated (' + (bytes ? bytes.length : 0) + ' bytes)');
		}
		dv = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);
		if (dv.getInt32(0, true) !== MAGIC || dv.getInt32(bytes.length - 4, true) !== MAGIC) {
			throw new Error('EPANET results file is incomplete (no closing marker)');
		}
		n = dv.getInt32(8, true); links = dv.getInt32(16, true);
		periods = dv.getInt32(bytes.length - 12, true);
		per = 4 * (4 * n + 8 * links);
		if (n < 0 || links < 0 || periods < 0 || periods * per > bytes.length) {
			throw new Error('EPANET results file is inconsistent (' + periods + ' periods do not fit ' + bytes.length + ' bytes)');
		}
		return bytes;
	};


	// ------------------------------------------------------------------------------------------
	// THE RUN (ROADMAP Task 248). One instant becomes a period.
	//
	// EPANET'S OWN TIME LOOP DOES THIS, and that is the whole design decision. We could step the
	// clock ourselves -- re-solve a steady state at each reporting time with the pattern multipliers
	// for that moment -- and it would look right on every junction and be a lie at every TANK: a
	// tank's level at 9:00 is the integral of everything that flowed into it since midnight, so a
	// series of independent steady states leaves every tank exactly where it started, for ever.
	// runH()/nextH() carries that state; nothing outside EPANET has to integrate anything.
	//
	// A FRESH PROJECT, NEVER THE WARM ONE. The session above is an open Project built from the
	// STEADY-STATE .inp -- no [TIMES], no [PATTERNS], demands already multiplied. Pushing an
	// extended-period run through it would answer from that network, which is the silent-stale
	// answer signatureOf() exists to prevent, arriving by a different door.
	//
	// nextH() returns the seconds to the next hydraulic event, which is NOT the reporting step: it
	// also stops when a tank fills or empties and when a control fires. So a frame is kept only at a
	// REPORTING time, and the intermediate solves happen and are discarded, exactly as EPANET's own
	// report does it.
	var EN_STATUS = 11, EN_DEMAND = 9;

	// initH()'s InitHydOption. 0 runs the hydraulics and throws them away as it goes; 1 SAVES them,
	// which is the whole precondition for a water-quality analysis -- runQ() transports a species
	// along flows that have already been worked out, so it reads a saved hydraulics file rather
	// than re-solving. Asking for the save costs a scratch file inside the engine's own filesystem
	// and nothing on this side, but it is asked for only when a quality run is actually wanted.
	var EN_NOSAVE = 0, EN_SAVE = 1;

	// ------------------------------------------------------------------------------------------
	// **PUMP ENERGY AND WHAT IT COSTS** (ROADMAP Task 566; dev/pump-energy.md).
	//
	// **EPANET-ONLY AND RUN-ONLY, for the same reason water quality is.** Energy is power
	// integrated over time, so there is no such thing as a day's pumping cost at one instant.
	// js/lpn-solver.js has no time dimension and is not getting one; with the engine unreachable
	// the page says so rather than showing a column of zeros.
	//
	// **THE ARITHMETIC IS OURS AND IT IS EPANET'S OWN, WRITTEN OUT.** EPANET accumulates, at every
	// hydraulic step and for every pump that is running:
	//
	//     time on line += dt          efficiency += e dt        kWh += P dt
	//     peak kW = max P             cost += price(t) P dt
	//
	// and then reports the average power and the average efficiency over the time the pump was ON,
	// the usage factor over the whole duration, and a demand charge on the peak of the TOTAL power
	// of every pump at once. Every one of those definitions is checked against EPA's own published
	// Net3 report in dev/lpn-spike/energy-anchor-harness.js -- the report has an Energy Usage table,
	// so this is anchored against a published document and not against ourselves.
	//
	// **AT EVERY HYDRAULIC STEP, NOT AT EVERY REPORTED FRAME.** nextH() also stops when a tank
	// fills and when a control fires, and those steps are shorter than the reporting step and are
	// discarded from the frames. Integrating over the frames instead would weight a five-minute
	// tank event as an hour. That is the one thing in this file that must not be moved into the
	// `isReportTime()` branch.
	//
	// **THE PRICE IS RESOLVED HERE AND THE SUMMARY IS PURE.** Which price a pump pays at time t is
	// a question about patterns; what a run cost is arithmetic on numbers already gathered. Keeping
	// them apart is what lets the money be tested with no engine in the room.
	/** A fresh accumulator for the pumps named, and nothing else. */
	EngCalcs.lpnEnergyAccInit = function (ids) {
		var acc = { ids: (ids || []).slice(), pumps: {}, peakTotalKw: 0, seconds: 0 };
		acc.ids.forEach(function (id) {
			acc.pumps[id] = { onSeconds: 0, kwh: 0, effSum: 0, peakKw: 0, cost: 0 };
		});
		return acc;
	};
	/**
	 * One hydraulic step, `dt` seconds long, worth of pump power.
	 *
	 * `sample` is `{ id: { kw, effic, price } }` -- the power and efficiency the engine just
	 * reported, and the price ALREADY resolved through whatever pattern applies at this moment.
	 * A pump that is off reports zero power and contributes no time on line, which is EPANET's own
	 * rule and the reason a usage factor is a number at all.
	 */
	EngCalcs.lpnEnergyAccumulate = function (acc, sample, dt) {
		var total = 0, hours = dt / 3600;
		if (!acc || !(dt > 0)) { return acc; }
		acc.seconds += dt;
		acc.ids.forEach(function (id) {
			var s = sample[id], a = acc.pumps[id], kw;
			if (!s || !a) { return; }
			kw = (typeof s.kw === 'number' && isFinite(s.kw)) ? s.kw : 0;
			total += kw;
			// **ON LINE IS EPANET'S WORD: THE PUMP IS OPEN, WHICH IS WHEN ITS EFFICIENCY READS ABOVE
			// 0, WHATEVER IT DELIVERS** (Task 821; hydraul.c addenergy() skips a pump whose
			// efficiency is 0). getenergy() returns 0 power and 0 efficiency for a pump whose status
			// is closed, temporarily closed or unable to lift (XHEAD), and a positive efficiency
			// (never under 1 percent) for every other one, even with no flow at all. The page used to
			// ask for power above 0; the two parted on a pump left open with nothing to deliver, and
			// the page's Energy box now counts it as the engine's own report does
			// (dev/lpn-spike/energy-count-harness.js).
			if (!(typeof s.effic === 'number' && s.effic > 0)) { return; }
			a.onSeconds += dt;
			a.kwh += kw * hours;
			a.effSum += ((typeof s.effic === 'number' && isFinite(s.effic)) ? s.effic : 0) * dt;
			if (kw > a.peakKw) { a.peakKw = kw; }
			a.cost += kw * hours * ((typeof s.price === 'number' && isFinite(s.price)) ? s.price : 0);
		});
		// **THE DEMAND CHARGE IS ON THE PEAK OF THE SUM, NOT ON THE SUM OF THE PEAKS.** A utility
		// is billed for the most it ever drew at one moment, and two pumps whose peaks fall at
		// different hours never drew both at once. EPANET does it this way and so does the bill.
		if (total > acc.peakTotalKw) { acc.peakTotalKw = total; }
		return acc;
	};
	/**
	 * What the run cost, per pump and altogether.
	 *
	 * `demandCharge` is a currency per peak kW; absent or zero means the tariff has no such term.
	 * `duration` is the run's own length in seconds and is what a usage factor is a fraction OF.
	 *
	 * **NO CURRENCY ARITHMETIC AND NO ROUNDING.** A currency is a label this page carries and shows
	 * (see EngCalcs.lpnEnergyParse); the numbers here are in whatever currency the price was typed
	 * in, and rounding them to two places is a decision for whoever prints them.
	 */
	EngCalcs.lpnEnergySummary = function (acc, opts) {
		var o = opts || {}, dur = (o.duration > 0) ? o.duration : (acc ? acc.seconds : 0),
			out = { pumps: [], energyCost: 0, kwh: 0, peakKw: 0, demandCharge: 0, totalCost: 0,
				duration: dur };
		if (!acc) { return out; }
		out.peakKw = acc.peakTotalKw;
		acc.ids.forEach(function (id) {
			var a = acc.pumps[id], on = a.onSeconds;
			var row = {
				id: id,
				onSeconds: on,
				// A fraction, never a percent: the reader's own formatter decides that, and a
				// number that is sometimes 0.58 and sometimes 58 is the defect this avoids.
				usage: dur > 0 ? on / dur : 0,
				// **AVERAGED OVER THE TIME IT RAN, WHICH IS EPANET'S OWN DEFINITION.** Net3's pump
				// 10 reports 62.06 average kW against a 62.76 peak at a 58.33% usage factor: the
				// average is plainly not over the whole day, and reproducing that report is what
				// settled this.
				avgKw: on > 0 ? a.kwh * 3600 / on : 0,
				peakKw: a.peakKw,
				avgEfficiency: on > 0 ? a.effSum / on : 0,
				kwh: a.kwh,
				cost: a.cost
			};
			out.pumps.push(row);
			out.kwh += a.kwh;
			out.energyCost += a.cost;
		});
		if (typeof o.demandCharge === 'number' && isFinite(o.demandCharge)) {
			out.demandCharge = o.demandCharge * acc.peakTotalKw;
		}
		out.totalCost = out.energyCost + out.demandCharge;
		return out;
	};
	/**
	 * The price one pump pays at time `t`: its own, or the network's, scaled by whichever price
	 * pattern applies. Absent everything it is 0, which is the honest answer for a document that
	 * has never stated a price -- there is no default price on this page and there must not be one.
	 */
	function energyPriceAt(model, id, t) {
		var e = model.energy || {}, price = (e.price || {})[id],
			pid = (e.pattern || {})[id] || e.globalPattern, times, pat;
		if (typeof price !== 'number' || !isFinite(price)) { price = e.globalPrice; }
		if (typeof price !== 'number' || !isFinite(price)) { return 0; }
		if (!pid || !EngCalcs.lpnPatternById || !model.time) { return price; }
		pat = EngCalcs.lpnPatternById(model.time.patterns || [], pid);
		if (!pat) { return price; }
		times = model.time.times || {};
		return price * EngCalcs.lpnPatternValue(pat, t, times.patternStep, times.patternStart);
	}

	/**
	 * Does this model ask for a water-quality analysis this bridge can actually run?
	 *
	 * **THE ONE PLACE THAT LINE IS DRAWN**, the same way EngCalcs.lpnDemandModelIsPda is the one
	 * place the demand-model line is. Age needs nothing but the switch. A source share needs a source named, and
	 * an unnamed one is not a quality run at all -- EPANET rejects the file over a trace node it
	 * cannot resolve, so it must never reach the writer. A chemical is carried, never run: see the
	 * note in lpnToInp.
	 */
	EngCalcs.lpnQualityRuns = function (quality) {
		var q = quality || {};
		if (q.mode === 'age') { return true; }
		// **A CHEMICAL RUNS NOW** (Task 566). It needs nothing named to be legal input -- an
		// unstated coefficient is EPANET's own zero, which is a chemical that does not react, and
		// a network with no initial concentration anywhere answers zero everywhere, which is the
		// true answer to the question asked rather than a failure.
		if (q.mode === 'chemical') { return true; }
		return q.mode === 'trace' && !!q.traceNode;
	};

	function nowMs() {
		return (root.performance && root.performance.now) ? root.performance.now() : Date.now();
	}

	/**
	 * **HOW LONG THE RUN MAY HOLD THE THREAD BEFORE IT LETS GO.** Task 450.
	 *
	 * runH()/nextH() is a synchronous loop, and on a network over the auto-run budget it is
	 * SECONDS of synchronous loop. While it holds the thread nothing paints -- so a progress bar
	 * fed from inside it would be a progress bar nobody ever sees move, and the page is frozen
	 * besides. So the loop runs in slices and yields between them.
	 *
	 * **THIS DOES NOT TOUCH ONE NUMBER.** EPANET's whole hydraulic state lives in the Project, and
	 * a slice boundary is simply a moment between two toolkit calls; the sequence of calls, and
	 * therefore every result, is byte-identical to the old do/while. dev/lpn-spike/eps-net3-harness.js
	 * and eps-document-harness.js are what say so out loud -- both still match EPA's own published
	 * report.
	 *
	 * 100 ms because it is the shortest slice whose yield overhead stays negligible (one macrotask,
	 * ~4 ms clamped in a browser, so ~4%) while still giving a 3 second run thirty repaints, which
	 * is far more than a bar needs to read as motion. A run shorter than one slice never yields at
	 * all, so the cheap networks this page re-runs by itself pay nothing.
	 */
	EngCalcs.LPN_EPANET_SLICE_MS = 100;

	/**
	 * **THE SHARE OF THE PROGRESS BAR THE OUTPUT-FILE READ OWNS** (ROADMAP Task 686).
	 *
	 * **THE DEFECT WAS THE BAR, NOT THE MILLISECONDS.** Reading the reaction rate out of EPANET's
	 * binary output costs a measured 234 ms on Net3 over 24 hours at a 5 minute step -- and it ran
	 * AFTER the bar had already reached 100%, on the main thread. A bar at 100% that then freezes
	 * does not read as a run still working; it reads as the page hanging. It scales with links
	 * times periods, so a utility-scale network at a fine step pays seconds of exactly that.
	 *
	 * **SO THE READ GETS A SHARE OF THE BAR AND THE BAR DOES NOT FINISH UNTIL THE OUTPUT IS IN
	 * HAND** (Tom, 2026-09-18, rejecting both a worker and a narrower reader: *"Add some arbitrary
	 * amount to the progress bar (just guess a percent like 10% based on what you've seen so far)
	 * and don't finish the progress bar until all the output is available."*). 10% is his own
	 * guess and is deliberately a guess: the read's cost against the run's is a property of the
	 * network, not a constant, and no honest number exists to put here. What the share buys is not
	 * accuracy -- it is that the freeze happens at 90% with a bar still saying "running" instead of
	 * at 100% with a bar saying "done".
	 *
	 * **AND THE RUN YIELDS BEFORE THE READ**, which is the half a reserved share alone would not
	 * give: without one macrotask between them the browser never paints the 90%, and the reader
	 * would see the bar jump from wherever it was straight to 100% after the freeze.
	 *
	 * Zero where there is nothing to read -- no chemical quality analysis means no output file and
	 * no read, and a bar that stopped at 90% for ever would be a defect of its own.
	 */
	EngCalcs.LPN_EPANET_READ_SPAN = 0.10;

	/**
	 * `options.onProgress` is called with `{t, duration, fraction, frames}` at the end of every
	 * slice, plus once at the start and once at the end. **THE FRACTION IS SIMULATED TIME**, which
	 * is real progress rather than a guess: EPANET's clock only ever moves forward, so t/duration is
	 * monotonic by construction, and it is the same axis the reporting grid is on.
	 *
	 * `run.report` is **EPANET'S OWN REPORT FILE**, verbatim -- the header, the input summary, the
	 * hydraulic status messages, the flow balance. It is not composed by us and must never be:
	 * setStatusReport(1) tells the engine to write it, and it is read back off the engine's own
	 * in-memory filesystem after the Project closes. Empty string if the build cannot produce one.
	 */
	function epanetRunInner(model, options) {
		var opts = options || {}, url = opts.moduleUrl || null;
		var issues = EngCalcs.lpnDiagnose(model);
		if (issues.length > 0) {
			return Promise.resolve({ ok: false, engine: 'epanet', issues: issues, frames: [], report: '' });
		}
		var built = EngCalcs.lpnToInp(model, { eps: true });
		// Factors back from the report's units to L/s and metres; null means none are needed.
		var ru = EngCalcs.lpnReportUnits(model.reportUnits),
			ruFlow = function (v) { return ru ? v * ru.flow : v; },
			ruHead = function (v) { return ru ? v * ru.head : v; };
		var times = (model.time && model.time.times) || EngCalcs.lpnTimesDefaults(),
			reportStart = times.reportStart || 0,
			reportStep = times.reportStep > 0 ? times.reportStep : 3600,
			duration = times.duration || 0,
			onProgress = typeof opts.onProgress === 'function' ? opts.onProgress : null,
			sliceMs = opts.sliceMs > 0 ? opts.sliceMs : EngCalcs.LPN_EPANET_SLICE_MS;

		return stageOf(EngCalcs.lpnEpanetLoad(url), 'fetch').then(function (mod) {
			return workspaceFor(mod, url).then(function (ws) {
				var p = new mod.Project(ws), frames = [], nodeIdx = {}, linkIdx = {},
					i, n, l, t = 0, tstep, guard = 0, seen = 0, closed = false,
					// **THE QUALITY ANALYSIS IS A SECOND PASS OVER THE SAME CLOCK, NOT A SECOND
					// COLUMN IN THE FIRST ONE.** EPANET transports a species along flows that have
					// already been solved, so the order is fixed: run the hydraulics with EN_SAVE,
					// close them, then open the quality clock and walk it. Interleaving runH() and
					// runQ() is not a thing the toolkit offers, and doing the quality pass first is
					// not either.
					qualOn = EngCalcs.lpnQualityRuns(model.quality),
					qualityIsAge = qualOn && (model.quality || {}).mode === 'age',
					/**
					 * **EPANET-MSX, THE MULTI-SPECIES PASS** (ROADMAP Task 717, phase 2). The
					 * attached `.msx` is the user's own text, handed to the engine as a COPY in
					 * its in-memory filesystem and never rewritten. EPANET-MSX reads the
					 * hydraulics this run saves (`saveHydFile`), so it is a second walk over the
					 * same clock exactly as EPANET's own quality pass is, and it replaces that
					 * pass: an MSX study states `Quality NONE` in its `.inp`, and this mode writes
					 * no Quality line at all. Values leave in the units the `.msx` declares, per
					 * species, converted by nobody (CLAUDE.md, "only the user touches a file's
					 * numbers"); dev/lpn-spike/msx-run-harness.js anchors them.
					 */
					msxOn = !qualOn && (model.quality || {}).mode === 'msx' && !!(model.msx && model.msx.text),
					msxOpened = false, msxSpecies = null, msxReportOn = false,
					/**
					 * **THE REACTION RATE IS EPANET'S OWN NUMBER, READ OUT OF EPANET'S OWN BINARY
					 * OUTPUT FILE** (ROADMAP Task 652). Nothing on this page computes it, and
					 * nothing here may learn to.
					 *
					 * The toolkit's `LinkProperty` enum stops at `LinkQual`, so there is no getter,
					 * which is why this page shipped a friction factor and no reaction rate: an f is
					 * the DEFINITION of head loss rearranged, where a reaction rate is a MODEL, and
					 * deriving the second would have been inventing arithmetic nothing checks.
					 * **The binary `.out` file is the door that was missed.** EPANET fills
					 * `qual->PipeRateCoeff[k]` in `reactpipes()` (`src/qualreact.c`) as the
					 * volume-weighted mean of `fabs(c_new - c_old)` over the parcels standing in the
					 * pipe, divided by the quality step and scaled by `SECperDAY`; it writes that
					 * array as the seventh of eight per-link series in `linkoutput()`
					 * (`src/output.c`, `case REACTRATE`), which is the very array its own `.rpt`
					 * link table prints from. The vendored wrapper already exports a reader for that
					 * file -- `readBinary()` -- and names the series `reactionRate`. So the number
					 * this page shows and the number in EPANET's report are one value out of one
					 * array, not two implementations that happen to agree.
					 *
					 * **IT IS A MAGNITUDE AND IT IS IN mass/L/day**, both EPANET's own decisions:
					 * the `fabs` is in the line above and the `SECperDAY` beside it, so a decaying
					 * chlorine and a growing one report the same sign. Say so wherever it is shown.
					 *
					 * **ASKED FOR ONLY WHEN IT CAN BE ANSWERED, AND THE COST IS MEASURED.** Saving the
					 * output makes EPANET write every node and link series for every reporting period,
					 * and `PipeRateCoeff` stays at zero unless `Qualflag == CHEM` -- so a water age or a
					 * source trace would pay for the whole file and get a column of zeros.
					 *
					 * **MEASURED 2026-09-13, on Net3 over 24 hours at a 5 minute reporting step** (289
					 * periods, 119 links, 97 nodes): a 1.56 MB output file, 11 ms to read it out of the
					 * engine's filesystem and **234 ms in readBinary()**, which materialises all eight
					 * series for every link and all four for every node. It scales with links times
					 * periods, so a utility-scale network at a fine reporting step would pay seconds of
					 * it, on the main thread, at the end of a run -- and the run's own progress bar has
					 * already finished by then. **That is the known weakness of this approach** and the
					 * reason the measurement is written down rather than left to be rediscovered. The
					 * cheap fix if it ever bites is to read the seventh series out of the file directly
					 * instead of every series out of it; the expensive one is a worker. Neither was done
					 * on speculation, and using the library's own reader is what keeps the file format
					 * somebody else's opinion rather than a second one of ours.
					 */
					rateOn = qualOn && (model.quality || {}).mode === 'chemical',
					// The bytes of `temp.out`, read in shutdown() beside the report and for the same
					// reason: closing is what flushes the last period to the engine's filesystem.
					outBytes = null,
					// The two passes share one progress bar, so each owns half of it. Both are the
					// same walk over the same duration, which is the only reason a flat half-and-half
					// split is honest rather than a guess.
					// **THE BAR HAS THREE PHASES WHEN THERE IS AN OUTPUT FILE TO READ** (Task
					// 686): the hydraulic walk, the quality walk, and the read. The first two
					// share what the read does not take, still half and half -- they are the same
					// walk over the same duration, which is the only reason a flat split is honest
					// rather than a guess. See LPN_EPANET_READ_SPAN for why the third exists.
					readSpan = rateOn ? EngCalcs.LPN_EPANET_READ_SPAN : 0,
					runSpan = 1 - readSpan,
					phase0 = 0, phaseSpan = (qualOn || msxOn) ? runSpan / 2 : runSpan;

				// ALWAYS closed, on every path out. A Project is a WASM allocation inside a
				// Workspace that outlives it, so a run that threw would otherwise leak the whole
				// network on every retry. The report is read back HERE because closing is what
				// flushes the last of it to the engine's filesystem.
				function shutdown() {
					var txt = '';
					if (closed) { return txt; }
					closed = true;
					try { p.closeQ(); } catch (e) { /* no quality pass, or already shut */ }
					// MSX state is the engine's own global, not the Project's, so a run that opened
					// it must close it or the next run inherits a half-finished one.
					// EPANET-MSX's own text report, into the run report, when the file's [REPORT] section asks for one (it needs
					// the results file, which msxInit(1) keeps).
					if (msxOpened && msxReportOn) { try { p.msxReport(); } catch (e) { /* no report this time */ } }
					if (msxOpened) { try { p.msxClose(); } catch (e) { /* already shut */ } msxOpened = false; }
					try { p.closeH(); } catch (e) { /* never opened, or already shut */ }
					try { p.close(); } catch (e) { /* already torn down */ }
					try { txt = ws.readFile('temp.rpt') || ''; } catch (e) { txt = ''; }
					// The same flush, the same moment, the other file. Wrapped on its own rather
					// than sharing the report's catch: a build whose filesystem cannot hand back
					// the binary must still hand back the report.
					if (rateOn) {
						try { outBytes = ws.readFile('temp.out', 'binary') || null; } catch (e) { outBytes = null; }
					}
					return txt;
				}
				function tell(frac) {
					if (!onProgress) { return; }
					// A consumer that throws must not take the run down with it: the run is the
					// work, the progress bar is decoration on top of it.
					try {
						onProgress({ t: t, duration: duration, fraction: frac, frames: frames.length });
					} catch (e) { /* the caller's problem, not the run's */ }
				}
				function fractionNow() {
					var f = duration > 0 ? t / duration : 1;
					if (!(f >= 0)) { f = 0; }
					if (f > 1) { f = 1; }
					f = phase0 + f * phaseSpan;
					// Monotonic OUT as well as in: nothing downstream should ever have to wonder.
					if (f < seen) { f = seen; }
					seen = f;
					return f;
				}
				// Is `t` a moment the report keeps? The hydraulic loop and the quality loop ask the
				// same question of the same grid, and asking it twice in two places is how the two
				// passes end up with different frame lists.
				function isReportTime(now) {
					return now >= reportStart && ((now - reportStart) % reportStep) === 0 && now <= duration;
				}

				// **`temp`, BECAUSE THE REPORT NAMES ITS INPUT FILE** (Tom, 2026-10-11): EPANET prints
				// "Input Data File ... temp.inp" at the head of the run report a visitor reads, and
				// `eps.inp` raised a question `temp.inp` does not. Not the single-instant session's
				// `net.*`: that Project stays open in the same Workspace between solves, holding its
				// report file, and a run beside it must not write into the same one.
				ws.writeFile('temp.inp', built.inp);
				try {
					p.open('temp.inp', 'temp.rpt', 'temp.out');
					// **THE REPORT IN THE PROJECT'S UNITS** -- see EngCalcs.lpnReportUnits. Switched
					// before the clock starts, so every line EPANET writes is in them. A build that
					// refuses the switch keeps L/s and metres, and `ru` says so to every read below.
					if (ru) {
						try { p.setFlowUnits(ru.code); } catch (e) { ru = null; }
						if (ru && !EngCalcs.lpnReportWallKept(p, model, ru)) {
							p.setFlowUnits(REPORT_FLOW.lps.code);
							ru = null;
						}
					}
					setPumpPowers(p, model, !!(ru && ru.code <= 4));   // EN_FlowUnits 0-4 (CFS, GPM, MGD, IMGD, AFD) are the US ones   // after the last flow-unit switch above, before openH
					// The engine writes its own report only when it is asked to. Level 1 is the
					// status report -- what balanced in how many trials, which control fired, which
					// tank filled -- which is the half of EPANET's report that says what HAPPENED.
					// Wrapped because a build without it must degrade to "no report offered", never
					// to "no run".
					try { p.setStatusReport(1); } catch (e) { /* this build writes no status report */ }
					for (i = 0; i < model.nodes.length; i++) { nodeIdx[model.nodes[i].id] = p.getNodeIndex(model.nodes[i].id); }
					for (i = 0; i < model.links.length; i++) { linkIdx[model.links[i].id] = p.getLinkIndex(model.links[i].id); }
					p.openH();
					p.initH((qualOn || msxOn) ? EN_SAVE : EN_NOSAVE);
				} catch (e) {
					// **THE REFUSAL** (Task 471). EPANET has our file and will not take it -- a
					// dangling control, an id it cannot resolve. It resolves rather than rejects,
					// so the page can tell this apart from an engine it could not fetch, and it
					// carries the engine's own report because a rejected open still writes one and
					// that text is the only place the offending line is named.
					// Closing it is what flushes that report, and is also what damages the engine,
					// so the engine is retired straight after (retireEngine()).
					var refusedReport = shutdown();
					if (ws === workspace) { retireEngine(); }
					return engineRefusal(e, {
						warnings: built.warnings, frames: [], report: refusedReport,
						duration: duration, reportStart: reportStart, reportStep: reportStep
					});
				}

				return new Promise(function (resolve) {
					// The frames, by their own reporting time, so the quality pass can find the one
					// it is standing on without searching the array at every step.
					var frameAt = {}, hydPhase = true;
					// **THE ENERGY ACCUMULATOR, FILLED AT EVERY HYDRAULIC STEP** (Task 566). The
					// pumps are named once, here, so the loop below asks the engine only about
					// links that can consume anything.
					var pumpIds = [], energyAcc;
					for (i = 0; i < model.links.length; i++) {
						if (model.links[i].type === 'pump') { pumpIds.push(model.links[i].id); }
					}
					energyAcc = EngCalcs.lpnEnergyAccInit(pumpIds);
					// **CONVERGENCE OVER A WHOLE RUN IS A CONJUNCTION** (Task 565). Every hydraulic
					// step is a separate solve with its own answer, so a run converged only if all
					// of them did, and the first step that did not is the one worth naming -- after
					// it, tank levels carry the error forward and every later step is downstream of
					// a number nobody checked. `worst` is the largest relative error seen, which is
					// what a user comparing two runs actually wants.
					var stepsRun = 0, stepsUnconverged = 0, firstBadT = null, worstRelErr = 0,
						convAccuracy = null, convUnknown = false;
					// **WHAT THE RUN COST THE THREAD, WITHOUT THE WAITING BETWEEN SLICES** (Task
					// 653). The wall clock js/lpn-time.js takes around a run also counts whatever
					// else the page did while the run was yielding -- on opening a project that is
					// the whole label pass, and it made a 100 ms run read as three seconds. This is
					// the sum of the slices alone, which is the cost the next edit would pay again.
					var busyMs = 0;
					function noteStep(tNow, c) {
						stepsRun++;
						if (c.converged === null) { convUnknown = true; return; }
						if (convAccuracy === null) { convAccuracy = c.accuracy; }
						if (c.relativeError > worstRelErr) { worstRelErr = c.relativeError; }
						if (!c.converged) {
							stepsUnconverged++;
							if (firstBadT === null) { firstBadT = tNow; }
						}
					}
					/**
					 * **THE REACTION RATE OFF EPANET'S BINARY OUTPUT, ONTO THE FRAMES THAT ALREADY
					 * EXIST** (Task 652). Called once, after shutdown() has flushed `temp.out`.
					 *
					 * **PERIOD i IS FRAME i, AND THAT IS ASSERTED RATHER THAN ASSUMED.** EPANET
					 * writes one period per reporting instant from `Rstart` on, and isReportTime()
					 * walks the identical grid, so the two lists are the same instants in the same
					 * order -- but they are produced by two different loops, so a length that
					 * disagrees means one of them is not the grid we think it is. **A disagreement
					 * fills NOTHING**, because a rate hung on the wrong frame is a wrong answer
					 * rather than a missing one, and this page's own rule is that a value it cannot
					 * stand behind is simply absent.
					 *
					 * A pump and a valve are not pipes, and `reactpipes()` skips them -- their
					 * series is a run of zeros. Left undefined here rather than carried as 0: a
					 * zero-length link holds no water, so it has no rate, and 0 reads as one.
					 */
					function fillReactionRates() {
						var parsed, links, k, per, l, frame, series,
							// **THE PIPE TYPE IS ASKED FOR, NOT ASSUMED TO BE 1.** It is EPANET's own enum
							// value and the wrapper publishes it, so a build that does not is one whose
							// numbering we cannot vouch for -- and reading the series with a guessed
							// type would put a rate on a pump. No rate at all is honest there.
							pipeType = mod.LinkType && mod.LinkType.Pipe;
						if (!rateOn || !outBytes || typeof mod.readBinary !== 'function') { return; }
						if (typeof pipeType !== 'number') { return; }
						try { parsed = mod.readBinary(EngCalcs.lpnCheckOutBytes(outBytes)); } catch (e) { return; }
						links = parsed && parsed.results && parsed.results.links;
						if (!links || !parsed.prolog) { return; }
						if (parsed.prolog.reportingPeriods !== frames.length) { return; }
						for (k = 0; k < links.length; k++) {
							l = links[k];
							series = l && l.reactionRate;
							if (!series) { continue; }
							// **EPANET'S OWN GATE, NOT A SECOND OPINION BUILT OUT OF OUR DOCUMENT.**
							// `reactpipes()` is written `if (Link[k].Type != PIPE) continue;`, so
							// the engine reacts EXACTLY the links whose type is Pipe and writes a
							// run of zeros for every other one. A pump and a valve hold no water,
							// and so does a check-valve pipe as far as this array is concerned --
							// CVPipe is a type of its own in that enum and the engine skips it.
							// Left undefined rather than carried as 0: EPANET did not compute a
							// rate for these, and a 0 reads as one that it did.
							if (l.type !== pipeType) { continue; }
							for (per = 0; per < frames.length && per < series.length; per++) {
								frame = frames[per];
								if (!frame) { continue; }
								if (!frame.linkRates) { frame.linkRates = {}; }
								// **NOT CONVERTED, AND THAT IS NOT AN OMISSION.** It is a
								// concentration per day, and a concentration is the one quantity on
								// this bridge that has no factor on either side (see the [QUALITY]
								// note above). The `day` is EPANET's, fixed, and is named in the
								// heading rather than scaled away.
								frame.linkRates[l.id] = series[per];
							}
						}
					}
					/**
					 * **THE BAR FINISHES WHEN THE OUTPUT IS IN HAND, NOT WHEN THE CLOCK STOPS**
					 * (Task 686). Where there is a binary output file to read, the run holds the
					 * bar at `runSpan` and YIELDS before reading it: one macrotask is what lets
					 * the browser paint that 90% before 234 ms -- or, on a big network at a fine
					 * step, seconds -- of synchronous reading. Without the yield the reserved
					 * share would exist and nobody would ever see it.
					 *
					 * Where there is nothing to read this is the old path exactly, single task
					 * and all: `readSpan` is 0, so `runSpan` is 1 and the last tick of the walk
					 * already said 100%.
					 */
					function done() {
						if (!rateOn) { finish(shutdown()); return; }
						tell(runSpan);
						setTimeout(function () {
							var read0 = nowMs(), report = shutdown();
							fillReactionRates();
							busyMs += nowMs() - read0;
							finish(report);
						}, 0);
					}
					function finish(report) {
						seen = 1;
						tell(1);
						resolve({
							ok: true, engine: 'epanet', engineVersion: ws.version,
							// See the steady site's note: empty because lpnDiagnose() found none,
							// not because nothing was asked.
							issues: [],
							warnings: built.warnings,
							converged: convUnknown ? null : (stepsUnconverged === 0),
							iterations: null,
							steps: stepsRun,
							stepsUnconverged: stepsUnconverged,
							firstUnconvergedTime: firstBadT,
							relativeError: worstRelErr,
							accuracy: convAccuracy,
							busyMs: busyMs,
							frames: frames,
							duration: duration, reportStart: reportStart, reportStep: reportStep,
							quality: (qualOn || msxOn) ? (model.quality || null) : null,
							// The species EPANET-MSX ran, in the file's order: [{id, wall, units}].
							msxSpecies: msxOn ? msxSpecies : undefined,
							// **WHAT THE PUMPS COST, OR NULL WHERE THERE ARE NO PUMPS** (Task 566).
							// Null and not an empty table: a network with nothing to pump has no
							// energy answer, and a table of zeros reads as one.
							energy: pumpIds.length ? EngCalcs.lpnEnergySummary(energyAcc, {
								duration: duration,
								demandCharge: (model.energy || {}).demandCharge
							}) : null,
							report: report
						});
					}
					// 'full', 'empty' or absent per tank, from the engine's own numbers at this
					// moment, all in one unit so no conversion can disagree with EPANET's test.
					function tankStatesNow() {
						var out = {}, k, n, ix, h, el, tol = 1e-3;
						for (k = 0; k < model.nodes.length; k++) {
							n = model.nodes[k];
							if (n.type !== 'tank') { continue; }
							try {
								ix = nodeIdx[n.id];
								h = p.getNodeValue(ix, EN_HEAD);
								el = p.getNodeValue(ix, EN_ELEVATION);
								if (h >= el + p.getNodeValue(ix, EN_MAXLEVEL) - tol) { out[n.id] = 'full'; }
								else if (h <= el + p.getNodeValue(ix, EN_MINLEVEL) + tol) { out[n.id] = 'empty'; }
							} catch (err) { /* the engine could not be asked; no state is claimed */ }
						}
						return out;
					}
					// **A FULL TANK IS HELD FULL, SO THE ENGINE CLOSES THE LINK INTO IT.** OWA-EPANET 2.3.5's
					// tankstatus() calls a tank full only when `NodeHead >= Hmax`, and tanklevels() sets NodeHead to a head
					// rebuilt from the snapped volume, which lands one ulp UNDER Hmax for some tanks (a 20 ft tank with a
					// 30 ft limit does, so do 10 ft / 25 ft and 80 ft / 25 ft, on a tank standing at ground 0). That tank
					// is not full to the engine, the pipe into it stays open, and water enters a full tank for the rest
					// of the run. EPANET 2.2.0 tests `>= Hmax - Htol` and its development branch tests the volume; this
					// does the same job from outside: a tank standing at its limit (within a tenth of a micrometre) has
					// its maximum lowered to a picometre under the head it stands at, by the toolkit's own EN_MAXLEVEL,
					// which leaves its initial level and volume alone. A tank that STARTED full cannot have a maximum
					// under its initial level (error 225); that one is set to its limit by EN_TANKLEVEL instead, which
					// also moves its initial level, so restoreTankStarts() puts that back before the quality walk. A
					// tank that can overflow is left alone: it is meant to keep taking water at its limit.
					var pinned = {};
					function pinFullTanks() { EngCalcs.lpnHoldFullTanks(p, model, nodeIdx, pinned); }
					// EN_TANKLEVEL also writes the tank's INITIAL level and volume, which the quality walk starts its tanks
					// from. Put them back before the hydraulics close: the pin is a hydraulic device, not a new start.
					function restoreTankStarts() {
						Object.keys(pinned).forEach(function (id) {
							if (id.charAt(0) === '@' || pinned[id] !== true) { return; }
							try { p.setNodeValue(nodeIdx[id], EN_TANKLEVEL, pinned['@' + id]); } catch (err) { /* left as pinned */ }
						});
					}
					function failed(e) {
						var kept = hydPhase ? frames : [], last = kept.length ? kept[kept.length - 1].t : null;
						// Read BEFORE shutdown(): whether each tank stood full or empty at the
						// period that stopped, which is what decides WHY EPANET closed a link
						// beside it (R-402). See EngCalcs.lpnRunCutOff().
						var tankStates = hydPhase ? tankStatesNow() : {};
						// A run that threw part-way is the same damaged engine as a refusal.
						var failedReport = shutdown();
						if (ws === workspace) { retireEngine(); }
						// `stoppedAt`: the run STARTED and stopped part-way (a tank ran dry and left
						// junctions with no source is EPANET's Error 110), which is not "rejected, so the
						// run did not start" -- js/lpn-time.js says which.
						resolve(engineRefusal(e, {
							// **THE PERIODS ALREADY SOLVED STAY** (Task 808). Each frame is pushed only
							// after runH() and every read of it returned, so a frame in the list is a
							// whole period EPANET solved; the period that threw never became one. Only
							// a stop in the hydraulic walk keeps them -- a stop in the quality walk
							// would leave frames with no water age beside the ones that have it.
							// `solvedTo` is the last of them; nothing is carried past it, estimated or
							// zeroed.
							warnings: built.warnings, frames: kept, partial: kept.length > 0, solvedTo: last, qualityNotRun: !!(qualOn || msxOn),
							report: failedReport, stoppedAt: t,
							cutOff: hydPhase ? EngCalcs.lpnRunCutOff(failedReport, model, tankStates) : null,
							duration: duration, reportStart: reportStart, reportStep: reportStep
						}));
					}
					/**
					 * **THE QUALITY WALK.** Same clock, same reporting grid, same slicing -- and a
					 * frame that already exists rather than a second frame list, so a scrub of the
					 * transport can never show a head from one moment beside a water age from
					 * another.
					 *
					 * **THE NUMBER IS CONVERTED HERE AND NOWHERE ELSE.** EPANET reports water age in
					 * HOURS, and every result on this bridge leaves in SI -- so age crosses to
					 * SECONDS at this one line, exactly as a flow crosses from L/s. A source share
					 * is a percentage and is nobody's unit, so it crosses nothing. Getting this
					 * backwards would be silent: 6.5 read as seconds is a plausible small number
					 * beside a plausible large one.
					 */
					function qslice() {
						var slice0 = nowMs(), finished = false, f, tq, qstep, qi, qn, ql;
						try {
							for (;;) {
								tq = p.runQ();
								t = tq;
								f = frameAt[tq];
								if (f && isReportTime(tq)) {
									f.qualities = {};
									for (qi = 0; qi < model.nodes.length; qi++) {
										qn = model.nodes[qi];
										f.qualities[qn.id] = p.getNodeValue(nodeIdx[qn.id], EN_QUALITY) *
											(qualityIsAge ? 3600 : 1);
									}
									// **THE SAME WALK, THE SAME FRAME, THE SAME CONVERSION** (Task
									// 638). A link's average quality has to cross to SECONDS under
									// water age exactly as a node's does, or the map would print a
									// pipe in hours beside a junction in seconds under one heading.
									f.linkQualities = {};
									for (qi = 0; qi < model.links.length; qi++) {
										ql = model.links[qi];
										f.linkQualities[ql.id] = p.getLinkValue(linkIdx[ql.id], EN_LINKQUAL) *
											(qualityIsAge ? 3600 : 1);
									}
								}
								qstep = p.nextQ();
								if (!(qstep > 0) || ++guard >= 200000) { finished = true; break; }
								if (nowMs() - slice0 >= sliceMs) { break; }
							}
						} catch (e) { failed(e); return; }
						busyMs += nowMs() - slice0;
						if (!finished) { tell(fractionNow()); setTimeout(qslice, 0); return; }
						done();
					}
					function startQuality() {
						try {
							// closeH() flushes the saved hydraulics the quality walk reads. It is
							// the precondition, not tidying up.
							hydPhase = false;
							restoreTankStarts();
							p.closeH();
							p.openQ();
							// EN_SAVE here is what writes `temp.out` at all -- see the rateOn note
							// above. It is the entire cost of the reaction rate, and it buys
							// EPANET'S OWN number in place of one of ours.
							p.initQ(rateOn ? EN_SAVE : EN_NOSAVE);
						} catch (e) { failed(e); return; }
						phase0 = runSpan / 2; phaseSpan = runSpan / 2; t = 0; guard = 0;
						qslice();
					}
					/**
					 * **THE MSX WALK** (Task 717). Same reporting grid, same frames, same slicing
					 * as the quality walk above. Each frame gains `msxNodes` and `msxLinks`: per
					 * element, one number per species in the `.msx`'s own order. A WALL species
					 * lives on the pipe wall, so a node carries `null` for it rather than a value
					 * the engine has no meaning for.
					 */
					function msxRead(tq) {
						var f = frameAt[tq], k, s, n2, l2, row;
						if (!f || !isReportTime(tq)) { return; }
						f.msxNodes = {}; f.msxLinks = {};
						for (k = 0; k < model.nodes.length; k++) {
							n2 = model.nodes[k]; row = [];
							for (s = 0; s < msxSpecies.length; s++) {
								row.push(msxSpecies[s].wall ? null : p.msxGetQual(MSX_NODE, nodeIdx[n2.id], s + 1));
							}
							f.msxNodes[n2.id] = row;
						}
						for (k = 0; k < model.links.length; k++) {
							l2 = model.links[k]; row = [];
							for (s = 0; s < msxSpecies.length; s++) { row.push(p.msxGetQual(MSX_LINK, linkIdx[l2.id], s + 1)); }
							f.msxLinks[l2.id] = row;
						}
					}
					function msxSlice() {
						var slice0 = nowMs(), finished = false, r;
						try {
							for (;;) {
								r = p.msxStep();
								t = r.t;
								msxRead(t);
								if (!(r.tleft > 0) || ++guard >= 1000000) { finished = true; break; }
								if (nowMs() - slice0 >= sliceMs) { break; }
							}
						} catch (e) { failed(e); return; }
						busyMs += nowMs() - slice0;
						if (!finished) { tell(fractionNow()); setTimeout(msxSlice, 0); return; }
						done();
					}
					function startMsx() {
						var k, cnt, sp, id;
						try {
							hydPhase = false;
							restoreTankStarts();
							p.closeH();
							p.saveHydFile('temp.hyd');
							// A COPY of the user's characters, written to the engine's own disk.
							ws.writeFile('temp.msx', String(model.msx.text));
							p.msxOpen('temp.msx');
							msxOpened = true;
							p.msxUseHydFile('temp.hyd');
							cnt = p.msxGetCount(MSX_SPECIES);
							msxSpecies = [];
							for (k = 1; k <= cnt; k++) {
								sp = p.msxGetSpecies(k);
								id = p.msxGetId(MSX_SPECIES, k);
								// EPANET-MSX's own report heading: a bulk species per litre, a wall
								// species per unit of the file's AREA_UNITS. A label, never a factor.
								msxSpecies.push({ id: id, wall: sp.type === MSX_WALL, units: sp.units,
									unitText: String(sp.units) + '/' + (sp.type === MSX_WALL ? EngCalcs.lpnMsxAreaUnits(model.msx.text) : 'L') });
							}
							msxReportOn = !!(EngCalcs.lpnMsxReportWanted && EngCalcs.lpnMsxReportWanted(String(model.msx.text)));
							p.msxInit(msxReportOn ? 1 : 0);
						} catch (e) { failed(e); return; }
						phase0 = runSpan / 2; phaseSpan = runSpan / 2; t = 0; guard = 0;
						try { msxRead(0); } catch (e) { failed(e); return; }
						msxSlice();
					}
					function slice() {
						var slice0 = nowMs(), finished = false, f, stepConv, esample;
						try {
							for (;;) {
								t = p.runH();
								stepConv = convergenceOf(p);
								noteStep(t, stepConv);
								// The reporting grid, and nothing else. `>= reportStart` because a run
								// may be asked to report only its second half; the modulo because
								// runH() lands on tank and control events that belong to nobody's
								// report.
								if (isReportTime(t)) {
									f = {
										t: t, heads: {}, pressures: {}, demands: {}, levels: {},
										flows: {}, velocities: {}, headlosses: {}, statuses: {},
										// **PER FRAME, BECAUSE THE SCRUBBER IS PER FRAME** (Task 565).
										// A run of 25 steps where step 14 did not converge is one bad
										// frame and 24 good ones; marking the whole run would put the
										// warning on every frame, and marking none would put it on the
										// frame that needs it. `null` means the engine could not be
										// asked, which is neither a yes nor a no.
										converged: stepConv.converged,
										relativeError: stepConv.relativeError,
										accuracy: stepConv.accuracy,
										iterations: stepConv.iterations
									};
									for (i = 0; i < model.nodes.length; i++) {
										n = model.nodes[i];
										f.heads[n.id] = ruHead(p.getNodeValue(nodeIdx[n.id], EN_HEAD));
										f.pressures[n.id] = tankGroundPressure(n, p.getNodeValue(nodeIdx[n.id], EN_PRESSURE), specificGravityOf(model));
										// L/s -> m3/s, the same scale a [JUNCTIONS] demand is written in.
										f.demands[n.id] = ruFlow(p.getNodeValue(nodeIdx[n.id], EN_DEMAND)) / 1000;
										// Under PDA only (Task 762): what the junction asked for and did not get.
										if (EngCalcs.lpnDemandModelIsPda(model) && n.type !== 'reservoir' && n.type !== 'tank') {
											(f.demandDeficits || (f.demandDeficits = {}))[n.id] =
												Math.max(0, ruFlow(p.getNodeValue(nodeIdx[n.id], EN_DEMANDDEFICIT))) / 1000;
										}
										// **THE TANK LEVEL IS A RESULT, NOT AN INPUT** -- the point of the run.
										// It is metres above the tank's own bottom under LPS, the same quantity
										// and the same unit the document's `level` field holds. They must never
										// be written into each other; see the note in js/lpn-time.js.
										//
										// DERIVED FROM THE HEAD, NOT READ FROM EN_TANKLEVEL. Measured against
										// EPA's own Net3 report: EN_TANKLEVEL answers the INITIAL level and
										// keeps answering it for the whole run, so every tank reads flat all day
										// while its head moves nine feet underneath it. Head minus elevation is
										// the level by definition -- it is what a tank IS, see
										// EngCalcs.lpnIsFixedHead -- and it tracks the report.
										if (n.type === 'tank') { f.levels[n.id] = f.heads[n.id] - (n.elev || 0); }
									}
									for (i = 0; i < model.links.length; i++) {
										l = model.links[i];
										f.flows[l.id] = ruFlow(p.getLinkValue(linkIdx[l.id], EN_FLOW)) / 1000;
										f.velocities[l.id] = l.virtual ? 0 : ruHead(p.getLinkValue(linkIdx[l.id], EN_VELOCITY));
										f.headlosses[l.id] = l.virtual ? 0 : ruHead(p.getLinkValue(linkIdx[l.id], EN_HEADLOSS));
										f.statuses[l.id] = p.getLinkValue(linkIdx[l.id], EN_STATUS) > 0 ? 'open' : 'closed';
									}
									frames.push(f);
									frameAt[f.t] = f;
								}
								// **READ BEFORE THE CLOCK MOVES, ACCUMULATED WITH THE STEP THE
								// CLOCK ACTUALLY TOOK.** nextH() returns the length of the interval
								// this solution holds for, which is what EPANET itself integrates
								// energy over -- and it is shorter than the reporting step whenever
								// a tank fills or a control fires, which is exactly why this cannot
								// live in the isReportTime() branch above.
								if (pumpIds.length) {
									esample = {};
									for (i = 0; i < pumpIds.length; i++) {
										esample[pumpIds[i]] = {
											kw: p.getLinkValue(linkIdx[pumpIds[i]], EN_ENERGY),
											effic: p.getLinkValue(linkIdx[pumpIds[i]], EN_PUMP_EFFIC),
											price: energyPriceAt(model, pumpIds[i], t)
										};
									}
								}
								tstep = p.nextH();
								if (tstep > 0) { pinFullTanks(); }
								// **A SINGLE INSTANT COUNTS AS ONE HOUR**, as EPANET's addenergy() does when
								// the duration is 0 (nextH() then returns 0): the box shows the pump's
								// power for an hour, not a table of nothing.
								if (pumpIds.length) { EngCalcs.lpnEnergyAccumulate(energyAcc, esample, duration === 0 ? 3600 : tstep); }
								// A guard, not a policy: a network that somehow never advances would hang
								// the tab. 100000 steps is far past any real model at any real timestep.
								if (!(tstep > 0) || ++guard >= 100000) { finished = true; break; }
								if (nowMs() - slice0 >= sliceMs) { break; }
							}
						} catch (e) {
							// A refusal can also arrive mid-run: EPANET checks some things only
							// when it reaches them. Same condition, same shape, resolved for the
							// same reason -- and the frames gathered so far go, because a partial
							// period drawn as a whole one is the silent wrong answer again.
							failed(e);
							return;
						}
						busyMs += nowMs() - slice0;
						if (!finished) {
							tell(fractionNow());
							// setTimeout rather than a microtask ON PURPOSE: a microtask does not
							// end the task, so the browser never gets to paint and the whole point
							// of slicing is lost.
							setTimeout(slice, 0);
							return;
						}
						if (qualOn) { startQuality(); return; }
						if (msxOn) { startMsx(); return; }
						done();
					}
					tell(0);
					slice();
				});
			});
		});
	}
	/**
	 * The `[OPTIONS] AREA_UNITS` an EPANET-MSX file states, as its own characters, or EPANET-MSX's
	 * default `FT2` where it states none. Read only to NAME a wall species' unit.
	 */
	EngCalcs.lpnMsxAreaUnits = function (text) {
		var sec = '', out = 'FT2';
		String(text || '').split(/\r\n|\r|\n/).forEach(function (raw) {
			var line = raw.split(';')[0].trim(), m = /^\[\s*([A-Za-z_]+)\s*\]/.exec(line), w;
			if (m) { sec = m[1].toUpperCase(); return; }
			w = line.split(/\s+/);
			if (sec === 'OPTIONS' && w.length > 1 && /^AREA_UNITS$/i.test(w[0])) { out = w[1]; }
		});
		return out;
	};
	EngCalcs.lpnEpanetRun = function (model, options) {
		var p;
		return stageOf(queued(function () { return epanetRunInner(model, options); }), 'run');
	};

}(typeof globalThis !== 'undefined' ? globalThis : this));
