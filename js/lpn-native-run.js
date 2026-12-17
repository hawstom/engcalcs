// lpn-native-run.js -- THE BUILT-IN SOLVER'S EXTENDED-PERIOD LOOP, SLICES 1 TO 6 (Task 733, phase 3),
// AND ITS WATER-QUALITY PASS (phase 4; see the WATER QUALITY section below).
//
// js/lpn-solver.js solves ONE INSTANT. This file walks the clock around it, the way EPANET's own
// runH()/nextH() loop does (hydraul.c), and holds the one piece of state an instant does not have:
// each tank's water level. It adds no hydraulics. Every step builds the model for that moment --
// demands at their pattern multiplier, a reservoir at its head pattern, a tank standing at its
// current level -- and hands it to EngCalcs.lpnSolve, which already knows a tank is a fixed head
// and already shuts a link that would push water into a full tank or draw it from an empty one.
//
// WHAT IS TRANSCRIBED, from OWA-EPANET 2.3.5 (the engine vendored in js/vendor/):
//   timestep()      hydraul.c -- the next step is the shortest of the hydraulic step, the time to the
//                   next pattern period, the time to the next reporting time, and the time for any
//                   tank to fill or drain.
//   tanktimestep()  hydraul.c -- the time to fill or drain is the volume still to go over the net
//                   inflow, rounded to the whole second, and only counted when it falls inside the step.
//   tanklevels()    hydraul.c -- volume moves by inflow x step; within one second of full or empty
//                   it is taken to be full or empty.
//   demands()       hydraul.c -- pattern period = (time + pattern start) / pattern step, modulo the
//                   pattern's length; a reservoir's head is its Head x its pattern.
//   [TIMES]         input1.c -- the hydraulic step is cut to the pattern step and the report step.
// SLICE 2, SIMPLE CONTROLS ([CONTROLS]), also from OWA-EPANET 2.3.5:
//   controldata()   input3.c -- what a control line means: OPEN/CLOSED, or a number that is a pump's
//                   speed, a valve's setting, or a pipe's open (> 0) or closed (0); and input1.c
//                   adjustdata()'s conversions (a tank's level and a junction's pressure become a
//                   head above the node's elevation; AT TIME is truncated to the whole second).
//   controls()      hydraul.c -- before each solve: a tank control fires when the tank's volume is
//                   within one second's inflow of the control level, AT TIME when the clock equals
//                   it, AT CLOCKTIME when the time of day does; in file order, so the last control
//                   to fire on a link wins. A status or setting changes only if it differs.
//   pswitch()       hydsolver.c -- a control on a JUNCTION's pressure is decided inside the solve,
//                   on each converged trial (lpnSolve's `opts.pswitch`), not between steps.
//   controltimestep() hydraul.c -- the step is cut to land on the second a tank reaches a control
//                   level, an AT TIME, or an AT CLOCKTIME, but only for a control that would change
//                   its link's status or setting.
//   setlinkstatus()/pumpcoeff() -- a pump's setting is its speed, applied to the curve by the
//                   affinity laws (h0 s^2, a s^(2-b)); OPEN is speed 1, CLOSED speed 0.
// SLICE 3, PUMP SPEED PATTERNS AND A PUMP'S STARTING STATE, also from OWA-EPANET 2.3.5:
//   demands()       hydraul.c -- at EVERY hydraulic step, before the controls, a pump on a pattern
//                   is handed that period's multiplier as its speed (setlinksetting()): above 0 it
//                   OPENS a pump that is shut for any reason, a stated Closed or a control's
//                   included; exactly 0 shuts an open one. So a control that shuts a pump on a
//                   pattern holds only until the next step, in EPANET and here alike.
//   pumpdata()      input3.c -- a pump's SPEED is its starting setting, and a SPEED of 0 is a pump
//                   that is OPEN at speed 0: no flow (pumpcoeff()), but its status reads open.
// SLICE 4, RULE-BASED CONTROLS ([RULES]), also from OWA-EPANET 2.3.5 (rules.c, hydraul.c):
//   input1.c        -- the rule time step is a tenth of the (adjusted) hydraulic step, in whole
//                   seconds, and never more than the hydraulic step.
//   ruletimestep()  hydraul.c -- instead of one tanklevels() over the whole step, the clock is
//                   walked in rule steps (the first only up to the next multiple of the rule
//                   step), the tanks are moved by each increment, and checkrules() is asked after
//                   each; the first increment at which an action is actually TAKEN ends the step.
//                   So a rule firing between hydraulic steps shortens the step, and the tanks are
//                   already where they stood at that moment.
//   checkrules()    rules.c -- every rule in file order; premises true adds its THEN actions to the
//                   action list, false its ELSE actions. A link already on the list keeps its
//                   action unless the new rule's PRIORITY is strictly higher. The list is built by
//                   pushing on the front, so actions are taken last-added first (order never
//                   matters, one action per link).
//   evalpremises()  rules.c -- the first premise is an AND; an OR premise is judged only while the
//                   result so far is false, an AND premise ends the rule at the first false result.
//   checkvalue()    rules.c -- node and link values are those of the LAST solve (tank levels moved
//                   by tanklevels() since), judged in the file's units with a tolerance of 0.001,
//                   and with EPANET's own lopsided <= and >= (LE is false above value - tol).
//   checktime()     rules.c -- TIME and CLOCKTIME compare the END of the increment; `=` and `<>`
//                   ask whether the stated second fell inside it (past midnight too).
//   checkstatus()   rules.c -- anything at or below CLOSED reads closed, ACTIVE reads active.
//   takeactions()   rules.c -- OPEN on a closed link and CLOSED on an open one are setlinkstatus();
//                   a number is setlinksetting(), taken only when it differs from the link's
//                   setting by more than 0.001 in EPANET's internal units (feet of head, cfs). A
//                   pipe given a number is opened (non-zero) or closed (zero). ACTIVE does nothing
//                   but still holds its link's place on the action list.
//   hour()          input2.c -- how "10 AM", "13:30", "36 HOURS" become seconds.
// Times are whole seconds, as EPANET's are.
//
// SLICE 5, TANK VOLUME CURVES, MINIMUM VOLUME AND OVERFLOW, also from OWA-EPANET 2.3.5:
//   inittanks()     input1.c -- a tank on a VOLUME curve takes its minimum, maximum and initial volumes
//                   from the curve read at MinLvl, MaxLvl and InitLvl; a stated MinVol is then ignored.
//   tankdata()      input3.c -- with no curve Vmin is MinVol when above 0 (else area x MinLvl) and the
//                   others are measured up from it, so a stated MinVol only moves the zero of the scale.
//   tankvolume(), tankgrade(), interp()  hydraul.c, project.c -- level to volume and back by linear
//                   interpolation on the curve, never extrapolating past either end; the curve stays in
//                   the file's units (here metres and cubic metres, as js/lpn-epanet.js writes it).
//   tankstatus()    hydstatus.c -- a full tank closes the link into it unless CanOverflow is set; an
//                   overflowing tank at its maximum keeps taking the inflow, tanklevels() holds its
//                   volume at Vmax, and the excess is the tank's reported inflow.
//   validate.c      a curve that does not reach from MinLvl to MaxLvl is error 225.
// tanktimestep(), controls(), controltimestep() and the rules need no change: they already read the
// volume through tankVolume()/tankGrade(), which are now the curve's when there is one.
//
// SLICE 6, PUMP ENERGY, also from OWA-EPANET 2.3.5 (hydraul.c, output.c, report.c):
//   getenergy()     hydraul.c -- a pump's kW = head across it (ft) x flow (cfs) x specific gravity / 8.814 /
//                   efficiency x 0.7457; zero when the link is CLOSED, XHEAD or TEMPCLOSED (status <= CLOSED).
//                   Efficiency is the global one (default 75 percent) or the pump's EFFIC curve read at its
//                   flow brought to full speed (q / speed, in the file's flow unit), then "Sarbu and Borza"
//                   100 - (100 - e) x (1 / speed)^0.1, held between 1 and 100 percent.
//   getallpumpsenergy(), nexthyd()  hydraul.c -- power and efficiency are read from each step's solution
//                   BEFORE the step is chosen (rules and controls act after), and a pump whose efficiency
//                   reads 0 (closed) is skipped.
//   addenergy()     hydraul.c -- per step of hstep seconds (one hour when the duration is 0, nothing at
//                   the final instant): time on line, efficiency x dt, kW/Q x dt, kWh, the largest kW, and
//                   cost = price x kW x dt, the price being the pump's own (when above 0) or the global
//                   one, times the pump's price pattern or else the global pattern, at period
//                   (time + pattern start) / pattern step; Emax is the largest sum of kW over the pumps
//                   that were on line at one step.
//   saveenergy()    output.c -- the report's numbers: usage as a share of the duration, efficiency, kW and
//                   kWh/flow averaged over the time on line, cost per day (x 24 / duration), and the
//                   demand charge = Emax x Demand Charge; writeenergy() (report.c) prints the totals line.
//
// WHAT IT REFUSES is only what EPANET itself refuses, and EngCalcs.lpnDiagnose names each of those in both
// engines before either runs (lpnPeriodRefused, lpnRulesRefused): a rule EPANET rejects when it reads the file,
// a hydraulic step under 10 s with a rule or no quality step, a speed pattern the model lacks or with a
// negative multiplier, a tank volume curve or initial level EPANET refuses, a source type, source pattern
// or mixing model EPANET does not know, an EPANET-MSX file it cannot read, pump energy input it refuses, and a
// control it refuses (on a check valve, a GPV given a number). lpnNativeRunRefusals lists them for the loop's
// own guard; lpnNativeRunGaps lists what is left over, which is empty for every model the page can build.
// Nothing the loop lacks is handed to EPANET: a pressure-driven demand model, a valve of any type, a tank with
// no area, a trace from a node out of the run and the rest are run here (dev/native-eps-plan.md).
//
// WIRED TO THE PAGE (slice 7). js/lpn-time.js runs a period through lpnNativeRun(model, {quality: true})
// whenever the project's engine setting is the built-in solver (EngCalcs.lpnTimeNativePlan). It is held to
// EPANET's answer by dev/lpn-spike/native-eps-harness.js and its siblings, to EPANET's refusals by
// dev/lpn-spike/native-refusal-harness.js, and, through the page's own run path, by
// dev/lpn-spike/native-wire-harness.js.

(function (root) {
	'use strict';

	var EC = root.EngCalcs = root.EngCalcs || {};

	// **A TANK IS CARRIED IN EPANET'S OWN UNITS, FOR ONE REASON.** The bridge always hands the
	// engine an LPS-and-metres file, which EPANET turns into feet and cubic feet with the constants
	// below (consts.h, input1.c). Two things then depend on that arithmetic and not on physics:
	//   1. a litre per second is 1/28.317 cfs while a cubic foot is 28.3168466 L, so a tank's volume
	//      moves 5.6e-6 faster than exact SI says (about a tenth of a millimetre over a 20 m swing);
	//   2. whether a tank AT ITS MAXIMUM is full. OWA-EPANET 2.3.5 decides it by `head >= Hmax` on a head
	//      rebuilt from the volume (hydraul.c tankgrade), which lands one ulp under Hmax for some tanks, so
	//      its tankstatus() left the pipe into a full tank open and water kept entering it. Neither engine
	//      copies that now: this loop calls a tank full when its volume has reached the maximum
	//      (solverLevel()), and js/lpn-epanet.js pins the engine's tank to its limit (pinFullTanks()).
	// The emptiness test cannot go the other way: a snapped-empty head is Hmin + 0.
	var FT = 0.3048,                       // m per ft            (MperFT)
		FT3 = FT * FT * FT,                // m3 per ft3          (Ucf[VOLUME], input1.c)
		LPS_PER_CFS = 28.317,              // L/s per cfs         (LPSperCFS, which is NOT 1000 / 0.0283168466)
		QZERO = 1e-6,                      // cfs                 (consts.h)
		EDGE = 1e-9,                       // m, the hair a not-quite-full level is kept under its limit
		KW_PER_HP = 0.7457,                // types.h KWperHP
		CBIG = 1e8,                        // consts.h, the conductance pumpcoeff() gives a pump at setting 0
		EPUMP = 75;                        // input1.c / types.h EPUMP, the default pump efficiency (percent)


	// **FLOWS IN EPANET'S OWN CUBIC FEET** (Task 733, native-wire). The bridge hands EPANET an LPS file and
	// EPANET divides every flow in it by 28.317 to get cfs, though a cubic foot is 28.3168466 L. Its
	// hydraulics are therefore the physical problem with every flow (demands, emitter and curve flows,
	// an FCV setting) 5.4e-6 smaller than exact SI says, and it reports them back times the same 28.317.
	// An hourly tank level differs by that and a control or a tank limit decides on it, so a network
	// near an event (Net3 with demands at 1.5, pumps past their curves) lands the event seconds
	// apart and carries the gap into every later step. The loop solves in EPANET's flows and reports
	// the file's: inputs times FLOW_G, outputs divided by it. The pump curve is a head against flow, so
	// its power-law coefficient takes the same factor to the power b.
	var FLOW_G = 28.316846592 / LPS_PER_CFS;
	function scaleFlowIn(m) {
		var g = FLOW_G;
		return Object.assign({}, m, {
			nodes: m.nodes.map(function (n) {
				var c;
				if (!(n.demand || n.emitter)) { return n; }
				c = Object.assign({}, n);
				if (c.demand) { c.demand *= g; }
				if (c.emitter) { c.emitter *= g; }
				return c;
			}),
			links: m.links.map(function (l) {
				var c = l;
				if (l.type === 'pump') {
					c = Object.assign({}, l);
					if (c.a) { c.a *= Math.pow(g, -(c.b || 1)); }
					if (c.curveSI && c.curveSI.length) { c.curveSI = c.curveSI.map(function (pt) { return [pt[0] * g, pt[1]]; }); }
				} else if (l.type === 'valve') {
					c = Object.assign({}, l);
					if (String(c.valveType).toUpperCase() === 'FCV' && c.setting) { c.setting *= g; }
					if (c.curvePoints && c.curvePoints.length) { c.curvePoints = c.curvePoints.map(function (pt) { return [pt[0] * g, pt[1]]; }); }
				}
				return c;
			})
		});
	}
	function scaleFlowMap(o, f) {
		var r = {};
		if (!o) { return o; }
		Object.keys(o).forEach(function (k) { r[k] = o[k] * f; });
		return r;
	}
	function solveInFeet(stepModel, sOpts) {
		var o = Object.assign({}, sOpts), r;
		if (o.flows0) { o.flows0 = scaleFlowMap(o.flows0, FLOW_G); }
		if (o.eflow0) { o.eflow0 = scaleFlowMap(o.eflow0, FLOW_G); }
		var scaled = scaleFlowIn(stepModel), orig = o.pswitch;
		// A control on a junction's pressure changes the original link objects inside the solve
		// (pswitch() above); the solver holds the scaled copies, so they follow.
		if (orig) {
			o.pswitch = function (headOf) {
				var any = orig(headOf), fresh;
				if (any) {
					fresh = scaleFlowIn(stepModel).links;
					scaled.links.forEach(function (l, k) { if (l !== stepModel.links[k]) { Object.assign(l, fresh[k]); } });
				}
				return any;
			};
		}
		r = EC.lpnSolve(scaled, o);
		if (!r.ok) { return r; }
		r.flows = scaleFlowMap(r.flows, 1 / FLOW_G);
		if (r.leakFlows) { r.leakFlows = scaleFlowMap(r.leakFlows, 1 / FLOW_G); }
		if (r.emitterQ) { r.emitterQ = scaleFlowMap(r.emitterQ, 1 / FLOW_G); }
		if (r.demands) { r.demands = scaleFlowMap(r.demands, 1 / FLOW_G); }
		if (r.demandDeficits) { r.demandDeficits = scaleFlowMap(r.demandDeficits, 1 / FLOW_G); }
		return r;
	}


	// ---- THE RUN REPORT (Task 733, native-wire slice 4) ---------------------------------------------
	//
	// EPANET writes a text report as it runs (report.c, epanet.c, hydraul.c); the built-in loop writes the same words
	// in the same order from the same moments. It is held to EPANET 2.3.5's own report, line for line, on Net1, Net2
	// and Net3 (dev/lpn-spike/native-report-harness.js), only the three clock stamps differing. The strings are
	// text.h's: FMT18 to FMT69, WARN01 to WARN06, and enumstxt.h's StatTxt/LinkTxt.
	var STAT_TXT = ['closed because cannot deliver head', 'temporarily closed', 'closed', 'open', 'active',
			'open but exceeds maximum flow', 'open but cannot deliver flow', 'open but cannot deliver pressure',
			'filling', 'emptying', 'overflowing'],
		EN_FILLING = 8, EN_EMPTYING = 9, EN_OVERFLOWING = 10,
		DAY_NAMES = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
		MONTH_NAMES = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
	function two(n) { return (n < 10 ? '0' : '') + n; }
	// C's ctime(): "Sun Nov  1 16:13:38 2026" (the newline it ends with is added by the caller).
	function ctimeText(d) {
		return DAY_NAMES[d.getDay()] + ' ' + MONTH_NAMES[d.getMonth()] + ' ' + (d.getDate() < 10 ? ' ' : '') + d.getDate() + ' ' +
			two(d.getHours()) + ':' + two(d.getMinutes()) + ':' + two(d.getSeconds()) + ' ' + d.getFullYear();
	}
	// report.c clocktime(): "%01d:%02d:%02d" from seconds.
	function clockText(sec) {
		var h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60);
		return h + ':' + two(m) + ':' + two(sec - 3600 * h - 60 * m);
	}
	function padLeft(str, n) { str = String(str); while (str.length < n) { str = ' ' + str; } return str; }
	function fmtF(x, d) { return x.toFixed(d); }   // C's "%.<d>f"

	function tankHasArea(n) { return n.type === 'tank' && n.diameter > 0; }
	// The rows of a tank's volume curve, [[level m, volume m3], ...], exactly as the bridge writes them
	// (js/lpn-epanet.js: a curve goes out only with a name AND rows), or null.
	function curveRows(n) {
		var r = n.volCurveSI, i;
		if (!n.volCurve || !r || r.length < 2) { return null; }
		for (i = 0; i < r.length; i++) {
			if (!(isFinite(r[i][0]) && isFinite(r[i][1]))) { return null; }
			if (i && !(r[i][0] > r[i - 1][0])) { return null; }   // input3.c curvedata(): X must increase (error 230)
		}
		// validate.c: the curve must reach from MinLvl to MaxLvl, within TINY (error 225); EPANET
		// refuses to run otherwise, so the built-in loop names it rather than inventing an answer.
		if (n.minLevel < r[0][0] - 1e-6 || n.maxLevel > r[r.length - 1][0] + 1e-6) { return null; }
		return r;
	}
	// project.c interp(): linear on a data curve, never extrapolating past either end; a step in x
	// of under TINY (1e-6) returns the upper y.
	function interp(x, y, xx) {
		var n = x.length, k, dx, dy;
		if (n === 0) { return 0; }
		if (xx <= x[0]) { return y[0]; }
		for (k = 1; k < n; k++) {
			if (x[k] >= xx) {
				dx = x[k] - x[k - 1]; dy = y[k] - y[k - 1];
				if (Math.abs(dx) < 1e-6) { return y[k]; }
				return y[k] - (x[k] - xx) * dy / dx;
			}
		}
		return y[n - 1];
	}
	// hydraul.c tankvolume(): the cylinder (Vmin + (h - Hmin) x A) when there is no curve; with one,
	// the curve read at the level in the curve's own units (the file's, here metres and cubic
	// metres), brought to cubic feet. `h` is a head in feet.
	function tankVolume(tk, h) {
		if (!tk.cx) { return tk.Vmin + (h - tk.Hmin) * tk.A; }
		return interp(tk.cx, tk.cy, (h - tk.El) * FT) / FT3;
	}
	// hydraul.c tankgrade(): the other way, interpolating the curve with volume as the abscissa.
	function tankGrade(tk, v) {
		if (!tk.cx) { return tk.Hmin + (v - tk.Vmin) / tk.A; }
		return tk.El + interp(tk.cy, tk.cx, v * FT3) / FT;
	}

	/**
	 * The rules EPANET itself refuses to read (errors 201 to 207: a clause it cannot parse, a node or link
	 * the file lacks, a time it cannot read, FILLTIME on a junction, a negative setting, an action on a check
	 * valve, no premise or no THEN action), as rule names, for a project that runs a period.
	 * EngCalcs.lpnDiagnose asks it, so both engines name the same rules before either runs.
	 */
	EC.lpnRulesRefused = function (model) {
		var times = model && model.time && model.time.times, nodeType = {}, linkOf = {};
		if (!model || !model.rules || !model.rules.length || !times || !(times.duration > 0)) { return []; }
		(model.nodes || []).forEach(function (n) { nodeType[String(n.id)] = n.type; });
		(model.links || []).forEach(function (l) { linkOf[String(l.id)] = l; });
		return parseRules(model, nodeType, linkOf, true).refused;
	};
	/**
	 * **WHAT EPANET ITSELF WILL NOT RUN IN A PERIOD, NAMED, WHICHEVER ENGINE IS CHOSEN** (Task 733). Each
	 * record is `{code, ids}` in lpnDiagnose's vocabulary, for a project that runs a period (Duration above 0):
	 * input EPANET refuses to read (errors 205, 207, 211, 213, 217, 225, 230), an EPANET-MSX file it cannot read,
	 * a rule step or a quality step that comes to 0 s (EPANET's walk then fails or never ends), and a pump speed
	 * pattern with a negative multiplier or a pattern the model lacks. EngCalcs.lpnDiagnose asks it, so the
	 * built-in setting and the EPANET setting say the same thing before either runs. The rules EPANET refuses are
	 * lpnRulesRefused's. Every case here is held against EPANET itself by dev/lpn-spike/native-refusal-harness.js.
	 */
	var REFUSED_CODES = { 'native-run-control-unsupported': 'control-refused', 'native-run-speed-pattern': 'speed-pattern-refused', 'native-run-demand-pattern': 'demand-pattern-refused',
		'native-run-volume-curve': 'tank-curve-refused', 'native-run-tank-levels': 'tank-levels-refused',
		'native-run-quality': 'quality-refused', 'native-run-energy': 'energy-refused' };
	// What the loop refuses and lpnDiagnose does NOT name: the records left, as `{code, ids}`. Empty for every model
	// the page can build; a rule the bridge could not read back, or the MSX parser not loaded, would show here.
	EC.lpnNativeRunGaps = function (model, options) {
		var named = {}, out = [];
		(EC.lpnRulesRefused(model) || []).forEach(function (id) { named[id] = true; });
		named['Rule Timestep'] = true;
		EC.lpnNativeRunRefusals(model, options).forEach(function (r) {
			if (r.code === 'native-run-rules') {
				var rest = r.ids.filter(function (id) { return !named[id]; });
				if (rest.length) { out.push({ code: r.code, ids: rest }); }
			} else if (!(REFUSED_CODES[r.code] && r.ids.length)) { out.push(r); }
		});
		return out;
	};
	EC.lpnPeriodRefused = function (model) {
		var times = model && model.time && model.time.times, out = [];
		if (!model || !times || !(times.duration > 0)) { return out; }
		EC.lpnNativeRunRefusals(model, { quality: true }).forEach(function (r) {
			if (r.code === 'native-run-rules') {
				if (r.ids.length === 1 && r.ids[0] === 'Rule Timestep') { out.push({ code: 'rule-step-refused', ids: ['Rule Timestep'] }); }
			} else if (REFUSED_CODES[r.code] && r.ids.length) {
				out.push({ code: REFUSED_CODES[r.code], ids: r.ids.slice() });
			}
		});
		return out;
	};
	/**
	 * The reasons the built-in solver cannot run this model's period, as `{code, ids}` records, or
	 * an empty list when it can. Pure: nothing is solved.
	 */
	EC.lpnNativeRunRefusals = function (model, options) {
		var out = [], time = (model && model.time) || {}, ids, q;
		function add(code, list, always) { if (always || list.length) { out.push({ code: code, ids: list }); } }
		ids = [];
		var nodeType = {}, linkOf = {};
		(model.nodes || []).forEach(function (n) { nodeType[String(n.id)] = n.type; });
		(model.links || []).forEach(function (l) { linkOf[String(l.id)] = l; });
		(time.controls || []).forEach(function (c) {
			var cond = c.condition || {}, l = linkOf[String(c.link)], act = c.action || {};
			if (!l) { return; }   // left out of the run, as js/lpn-epanet.js leaves it out
			// EPANET refuses these when it reads the file (input3.c controldata(): error 207, 211).
			if (!act.status && l.type === 'valve' && String(l.valveType).toUpperCase() === 'GPV') { ids.push(String(c.link)); return; }
			if (!act.status && l.type !== 'valve' && !(act.setting >= 0)) { ids.push(String(c.link)); return; }
			// ...and a control on a check-valve pipe (error 207, "attempt to control a CV").
			if (l.type === 'pipe' && l.status === 'cv') { ids.push(String(c.link)); }
		});
		add('native-run-control-unsupported', ids);
		if (model.rules && model.rules.length) {
			var rp = parseRules(model, nodeType, linkOf);
			if (rp.bad.length) { add('native-run-rules', rp.bad); }
			// input1.c: a rule step of zero (a hydraulic step under 10 s) is EPANET's `% 0`.
			else if (hydStepOf(time.times) < 10) { add('native-run-rules', ['Rule Timestep']); }
		}
		// A speed pattern is run only on the page's own model of a pump: the curve at speed 1 beside
		// it (h0Base/aBase), which is also the only pump js/lpn-epanet.js writes a PATTERN for
		// (pumpEps). A pump without it, or with no curve, is run at the speed its curve states, with its
		// pattern ignored, as both engines do. What is refused is what EPANET fails on: a pattern the
		// model lacks (error 205) and a negative multiplier (a power of a negative speed is NaN for
		// most curves).
		ids = [];
		(model.links || []).forEach(function (l) {
			var p;
			if (l.type !== 'pump' || !l.speedPattern || !(l.h0 > 0 || l.a > 0 || l.power > 0) || (l.h0Base === undefined && !(l.power > 0))) { return; }
			p = ((model.time && model.time.patterns) || []).filter(function (x) { return String(x.id) === String(l.speedPattern); })[0];
			if (!p || (p.multipliers || []).some(function (v) { return !(v >= 0); })) { ids.push(l.id); }
		});
		add('native-run-speed-pattern', ids);
		// A DEMAND PATTERN THE MODEL LACKS (input3.c juncdata() and demanddata(): error 205), named in a junction's own
		// column or one of its demand rows. A junction that names none, under a default no pattern defines, is
		// constant in EPANET (input1.c adjustdata(): DefPat stays 0) and is not here: the page's models carry
		// no name for it (definedDefaultPattern in js/looped-network.js).
		ids = [];
		var havePat = {};
		((model.time && model.time.patterns) || []).forEach(function (x) { havePat[String(x.id)] = true; });
		(model.nodes || []).forEach(function (n) {
			if (n.type !== 'junction') { return; }
			var names = [n.demandPattern].concat((n.demands || []).map(function (r) { return r.pattern; }));
			if (names.some(function (nm) { return nm && !havePat[String(nm)]; })) { ids.push(n.id); }
		});
		add('native-run-demand-pattern', ids);
		ids = [];
		(model.nodes || []).forEach(function (n) {
			// SLICE 5 RUNS A VOLUME CURVE THE PAGE HANDED OVER (`volCurve` with `volCurveSI`, the
			// level in metres and the volume in cubic metres, js/lpn-time.js lpnTankVolumeAttach). A
			// tank that names a curve with NO rows is written by the bridge as a cylinder, and the loop
			// runs it as one, as EPANET does. A curve EPANET itself will not run (one row, X not
			// increasing, not reaching from MinLvl to MaxLvl: validate.c error 225) is refused.
			if (n.type === 'tank' && n.volCurve && n.volCurveSI && n.volCurveSI.length && !curveRows(n)) { ids.push(n.id); }
		});
		add('native-run-volume-curve', ids);
		ids = [];
		(model.nodes || []).forEach(function (n) {
			if (tankHasArea(n) && !(n.minLevel <= n.level && n.level <= n.maxLevel)) {
				ids.push(n.id);
			}
		});
		add('native-run-tank-levels', ids);
		// WATER QUALITY (phase 4) runs only when the caller asks for it (`options.quality`): the page
		// keeps every quality run on EPANET until slice 7's wiring says otherwise, exactly as before.
		// Asked for, what the pass cannot copy is refused by name; EPANET-MSX always is.
		q = model.quality;
		if (q && q.mode === 'msx') {
			// EPANET-MSX: run when the caller asks for quality and the file reads and its expressions are complete
			// (js/lpn-native-msx.js); what it cannot read is refused by name. With no file attached EPANET runs no
			// analysis (js/lpn-epanet.js msxOn), and neither does the loop. An attached file under another mode is unused.
			var mc = (options && options.quality) ? msxConfig(model) : null;
			if (!(model.msx && model.msx.text)) { /* no analysis */ }
			else if (!mc) { add('native-run-quality', [], true); }
			else if (mc.bad.length) { add('native-run-quality', mc.bad); }
			else if (!((time.times && time.times.qualityStep > 0) || mc.spec.options.qstep > 0 || hydStepOf(time.times) >= 10)) { add('native-run-quality', ['Quality Timestep']); }
		}
		else if (q && q.mode && q.mode !== 'none') {
			if (!(options && options.quality)) { add('native-run-quality', [], true); }
			else {
				var qc = qualityConfig(model);
				if (qc.bad.length) { add('native-run-quality', qc.bad); }
				// input1.c: the quality step defaults to a tenth of the hydraulic step, in whole seconds;
				// under 10 s that is 0 and EPANET's own walk never advances.
				else if (qc.mode && !((time.times && time.times.qualityStep > 0) || hydStepOf(time.times) >= 10)) {
					add('native-run-quality', ['Quality Timestep']);
				}
			}
		}
		add('native-run-energy', energyConfig(model).bad);
		return out;
	};

	/**
	 * Run the period. Returns `{ok:true, engine:'native', frames, warnings, duration}` in the shape
	 * EngCalcs.lpnEpanetRun resolves to (frames carry t, heads, pressures, demands, levels, flows,
	 * velocities, headlosses, statuses and the step's convergence), or `{ok:false, refused:true,
	 * issues}` when it cannot, which is the caller's cue to use EPANET. A network the built-in
	 * solver refuses at any step (lpnDiagnose) comes back `{ok:false, issues}`.
	 *
	 * `options.tol` is the per-step solve tolerance (lpnSolve's own default when absent).
	 *
	 * **A GENERATOR, SO THE PAGE CAN BREATHE** (Task 733, slice 7). It yields `{phase, done, of}` after every
	 * solve and every quality record, and returns the result above; js/lpn-time.js drives it in slices of
	 * about 50 ms so a large network does not freeze the page, and stops driving it when the run is
	 * superseded. EC.lpnNativeRun below drives it to the end at once, which is what every harness calls.
	 */
	EC.lpnNativeRunSteps = function* (model, options) {
		var opts = options || {}, refusals = EC.lpnNativeRunRefusals(model, opts), tm, times, dur,
			patStep, patStart, repStep, hydStep, tStart, byPat = {}, dm, tanks = [], frames = [], warnings = [], solveTimes = [],
			htime = 0, rtime, guard = 0, epAcc, res, stepModel, tstep, t, nextPat, dmult, levelNow = {}, cur,
			links, ls, ctl, tankById = {}, nodeById = {};
		if (refusals.length) { return { ok: false, refused: true, issues: refusals }; }
		tm = model.time || {};
		times = Object.assign({}, EC.lpnTimesDefaults(), tm.times || {});
		dur = times.duration > 0 ? times.duration : 0;
		patStep = times.patternStep > 0 ? times.patternStep : 3600;
		patStart = times.patternStart > 0 ? times.patternStart : 0;
		repStep = times.reportStep > 0 ? times.reportStep : 3600;
		tStart = times.startClock > 0 ? times.startClock % SEC_PER_DAY : 0;
		// input1.c: the hydraulic step is never longer than the pattern step or the report step.
		hydStep = times.hydraulicStep > 0 ? times.hydraulicStep : 3600;
		if (hydStep > patStep) { hydStep = patStep; }
		if (hydStep > repStep) { hydStep = repStep; }
		(tm.patterns || []).forEach(function (p) { byPat[String(p.id)] = p; });
		// **THE SOLVE STOPS WHERE EPANET'S DOES** (hydsolver.c hasconverged()): the first trial whose total flow change is within
		// Accuracy of the total flow, Accuracy being the project's, held by EPANET to 1e-5 .. 1e-1 (0.001 when none is
		// stated). Its answer is that trial's, not a tighter one, and "Balanced after N trials" counts to it.
		epAcc = opts.epAcc || Math.min(Math.max(model.hydraulics && model.hydraulics.accuracy > 0 ? model.hydraulics.accuracy : 0.001, 1e-5), 1e-1);
		dm = model.hydraulics && typeof model.hydraulics.demandMultiplier === 'number'
			? model.hydraulics.demandMultiplier : 1;
		dmult = dm;

		model.nodes.forEach(function (n) {
			nodeById[String(n.id)] = n;
			if (tankHasArea(n)) {
				tanks.push(tankState(n));
				tanks[tanks.length - 1].V0 = tanks[tanks.length - 1].V;
				tankById[String(n.id)] = tanks[tanks.length - 1];
				levelNow[n.id] = solverLevel(tanks[tanks.length - 1]);
			}
		});
		links = model.links;
		ls = links.map(linkState);
		ctl = compileControls(model, links, nodeById, tankById, warnings);
		var speedPat = [];   // [k, pattern id] of each pump on a speed pattern (slice 3)
		links.forEach(function (l, k) { if (ls[k].kind === 'pump' && l.speedPattern && (l.h0Base !== undefined || l.power > 0)) { speedPat.push([k, l.speedPattern]); } });

		// ---- PUMP ENERGY (slice 6): the pumps EPANET would list, in file order, with their sums ----
		var ecfg = energyConfig(model), epumps = [], emax = 0, anyPumpLink = false;
		links.forEach(function (l, k) {
			var pe;
			if (l.type === 'pump') { anyPumpLink = true; }
			if (ls[k].kind !== 'pump') { return; }
			pe = ecfg.per[String(l.id)] || null;
			epumps.push({ k: k, id: l.id, from: l.from, to: l.to, pe: pe, p: 0, e: 0, q: 0,
				hours: 0, eff: 0, perFlow: 0, kwh: 0, maxKw: 0, cost: 0 });
		});

		// ---- RULES (slice 4): compiled once; evaluated inside the step, by ruleTimestep() below ----
		var rules = [], linkIxById = {}, curById = {}, dsys = 0, ruleStep = 0, nodeTypeOf = {}, linkOfId = {};
		links.forEach(function (l, k) { linkIxById[String(l.id)] = k; linkOfId[String(l.id)] = l; });
		model.nodes.forEach(function (n) { nodeTypeOf[String(n.id)] = n.type; });
		if (model.rules && model.rules.length) {
			rules = parseRules(model, nodeTypeOf, linkOfId).rules;
			// input1.c adjustdata(): a tenth of the hydraulic step unless the file states one, and never more than the hydraulic step.
			ruleStep = Math.min(times.ruleStep > 0 ? Math.floor(times.ruleStep) : Math.floor(hydStep / 10), hydStep);
		}

		function mult(patId, time) {
			var p = patId ? byPat[String(patId)] : null;
			return p ? EC.lpnPatternValue(p, time, patStep, patStart) : 1;
		}
		function stepNodes(time) {
			dsys = 0;   // hydraul.c demands(): Dsystem, the demand categories above zero
			return model.nodes.map(function (n) {
				var c, sum, dj;
				if (n.type === 'junction') {
					if (n.demands && n.demands.length) {
						sum = 0;
						n.demands.forEach(function (r) { dj = (r.base || 0) * mult(r.pattern, time) * dmult; if (dj > 0) { dsys += dj; } sum += dj; });
						c = Object.assign({}, n); c.demand = sum;
						return c;
					}
					if (typeof n.demandBase === 'number') {
						c = Object.assign({}, n); c.demand = n.demandBase * mult(n.demandPattern, time) * dmult;
						if (c.demand > 0) { dsys += c.demand; }
						return c;
					}
					if (n.demand > 0) { dsys += n.demand; }
					return n;
				}
				if (n.type === 'reservoir' && n.headPattern && typeof n.headBase === 'number') {
					c = Object.assign({}, n); c.head = n.headBase * mult(n.headPattern, time);
					return c;
				}
				if (tankHasArea(n)) {
					c = Object.assign({}, n);
					c.level = levelNow[n.id];
					c.head = (n.elev || 0) + levelNow[n.id];
					return c;
				}
				return n;
			});
		}
		function isReportTime(now) {
			return now >= times.reportStart && ((now - times.reportStart) % repStep) === 0 && now <= dur;
		}
		// hydsolver.c pswitch(): the controls on a junction's pressure, judged on a converged trial.
		// Only pipes and pumps are judged inside the solve (valveSwitch() judges a valve's, between solves).
		// EPANET compares a pipe's STATUS and a pump's SETTING, and changes both when either differs.
		function pswitch(stepLinks) {
			return function (headOf) {
				var any = false;
				ctl.forEach(function (c) {
					var h, reset = false, st = ls[c.k], s;
					if (c.on !== 'junction' || st.kind === 'valve') { return; }   // a valve's is judged after the solve
					h = headOf(c.node) / FT;
					if (c.type === LOWLEVEL && h <= c.grade + HTOL) { reset = true; }
					if (c.type === HILEVEL && h >= c.grade - HTOL) { reset = true; }
					if (!reset) { return; }
					s = st.s === XHEAD || st.s === TEMPCLOSED ? OPEN : st.s;
					if ((st.kind === 'pipe' && s !== c.status) || (st.kind === 'pump' && st.k !== c.setting)) {
						st.s = c.status;
						if (st.kind === 'pump') { st.k = c.setting; }
						applyLink(stepLinks[c.k], st);
						any = true;
					}
				});
				return any;
			};
		}
		// hydstatus.c pswitch() for a VALVE: a valve (PRV and above) changes when its setting differs from the
		// control's, else when its status does (measured: an OPEN control re-opens a valve stated Closed). The solver holds a valve's state in arrays it builds once, so
		// the loop judges this between solves: solve, ask, and solve again from the same flows until nothing
		// changes -- the fixed point EPANET's trials walk to inside one solve.
		function valveSwitch(stepLinks, headOf) {
			var any = false;
			ctl.forEach(function (c) {
				var h, reset = false, st = ls[c.k];
				if (c.on !== 'junction' || st.kind !== 'valve') { return; }
				h = headOf(c.node) / FT;
				if (c.type === LOWLEVEL && h <= c.grade + HTOL) { reset = true; }
				if (c.type === HILEVEL && h >= c.grade - HTOL) { reset = true; }
				if (!reset) { return; }
				// hydsolver.c pswitch(): the setting decides; the status is compared only when the valve has no setting (MISSING)
				if (st.k !== c.setting || (st.k === MISSING && st.s !== c.status)) {
					st.s = c.status;
					st.k = c.setting;
					applyLink(stepLinks[c.k], st);
					any = true;
				}
			});
			return any;
		}
		// The pressure valves carry on from the status the trials reached; valveSwitch() then re-states the ones a control changed.
		function syncValves(stepLinks2, r) {
			stepLinks2.forEach(function (sl) {
				var vs2 = sl.valveStart !== undefined && r.valveStatus && r.valveStatus[sl.id];
				if (vs2) { sl.valveStart = vs2; }
			});
		}
		// hydraul.c tanklevels()
		function tankLevels(dt) {
			tanks.forEach(function (tk) {
				var q = tk.q;
				if (Math.abs(q) <= QZERO) { return; }
				tk.V += q * dt;
				if (tk.V + q >= tk.Vmax) { tk.V = tk.Vmax; }
				else if (tk.V - q <= tk.Vmin) { tk.V = tk.Vmin; }
				tk.h = tankGrade(tk, tk.V);
			});
		}
		// The head (m) of a node as rules.c reads NodeHead: a tank's from its volume, any other
		// node's from the last solve.
		function headNow(id) {
			var tk = tankById[id];
			return tk ? tk.h * FT : res.heads[id];
		}
		// rules.c checkvalue(): the numbers are the file's (LPS: metres, L/s), tolerance 0.001.
		function ruleValue(p) {
			var n, tk, x, i, q;
			if (p.sys) { return dsys * 1000; }
			if (p.link) {
				i = linkIxById[p.link];
				if (p.attr === 'FLOW') { return Math.abs(res.flows[p.link] || 0) * 1000; }
				if (p.constX !== undefined) { return p.constX; }
				x = ls[i].k;                                      // SETTING
				return x === MISSING ? null : x * p.scale;
			}
			n = nodeById[p.node]; tk = tankById[p.node];
			switch (p.attr) {
			case 'DEMAND':
				if (tk) { return tk.q * LPS_PER_CFS; }
				if (n.type === 'junction') { return (curById[p.node].demand || 0) * 1000; }
				q = 0;                                            // a reservoir: net inflow, as newflows() sums it
				links.forEach(function (l) {
					var f = res.flows[l.id] || 0;
					if (l.to === n.id) { q += f; }
					if (l.from === n.id) { q -= f; }
				});
				return q * 1000;
			case 'HEAD': case 'GRADE': return headNow(p.node);
			case 'LEVEL': case 'PRESSURE': return headNow(p.node) - (p.baseHead !== undefined ? p.baseHead : (n.elev || 0));
			case 'FILLTIME':
				if (!tk || !(tk.q > 1e-6)) { return null; }       // TINY, consts.h; a reservoir has no area
				return (tk.Vmax - tk.V) / tk.q;
			case 'DRAINTIME':
				if (!tk || !(tk.q < -1e-6)) { return null; }
				return (tk.Vmin - tk.V) / tk.q;
			}
			return null;
		}
		// rules.c checkpremise(), t1..t2 being the increment just taken
		function checkPremise(p, t1, t2) {
			var x, v, st, j, tol = RTOL;
			if (p.attr === 'TIME' || p.attr === 'CLOCKTIME') {
				if (p.attr === 'CLOCKTIME') { t1 = (t1 + tStart) % SEC_PER_DAY; t2 = (t2 + tStart) % SEC_PER_DAY; }
				x = p.value;
				switch (p.rel) {
				case R_LT: return t2 < x;
				case R_LE: return t2 <= x;
				case R_GT: return t2 > x;
				case R_GE: return t2 >= x;
				default:   // equality: did the stated second fall inside the increment?
					j = t2 < t1 ? (x >= t1 || x <= t2) : (x >= t1 && x <= t2);   // e.g. 11:00 pm to 1:00 am
					return p.rel === R_EQ ? j : !j;
				}
			}
			if (p.never) { return false; }
			if (p.status > A_NUMBER) {                            // checkstatus()
				st = ls[linkIxById[p.link]].s;
				j = st <= CLOSED ? A_CLOSED : st === ACTIVE ? A_ACTIVE : A_OPEN;
				return (j === p.status && p.rel === R_EQ) || (j !== p.status && p.rel === R_NE);
			}
			v = ruleValue(p);
			if (v === null) { return false; }
			x = p.value;
			switch (p.rel) {
			case R_EQ: return !(Math.abs(v - x) > tol);
			case R_NE: return !(Math.abs(v - x) < tol);
			case R_LT: return !(v > x + tol);
			case R_LE: return !(v > x - tol);
			case R_GT: return !(v < x - tol);
			case R_GE: return !(v < x + tol);
			}
			return false;
		}
		// rules.c evalpremises()
		function evalPremises(r, t1, t2) {
			var result = true, i, p;
			for (i = 0; i < r.prem.length; i++) {
				p = r.prem[i];
				if (p.logop === 'OR') {
					if (result === false) { result = checkPremise(p, t1, t2); }
				} else {
					if (result === false) { return false; }
					result = checkPremise(p, t1, t2);
				}
			}
			return result;
		}
		// rules.c setlinkstatus(), setlinksetting()
		function setStatus(st, open) {
			if (open) {
				if (st.kind === 'pump') { st.k = 1; }
				if (st.kind === 'valve' && st.vt !== 'GPV') { st.k = MISSING; }
				st.s = OPEN;
			} else {
				if (st.kind === 'pump') { st.k = 0; }
				if (st.kind === 'valve' && st.vt !== 'GPV') { st.k = MISSING; }
				st.s = CLOSED;
			}
		}
		function setSetting(st, x) {
			if (st.kind === 'pump') {
				st.k = x;
				if (x > 0 && st.s <= CLOSED) { st.s = OPEN; }
				if (x === 0 && st.s > CLOSED) { st.s = CLOSED; }
			} else if (st.vt === 'FCV') {
				st.k = x; st.s = ACTIVE;
			} else {
				if (st.k === MISSING && st.s <= CLOSED) { st.s = OPEN; }
				st.k = x;
			}
		}
		// rules.c checkrules() with takeactions(): returns how many actions changed something
		function checkRules(t1, t2) {
			var list = [], taken = 0;
			function onList(r, a) {   // onactionlist(): a link on the list stays, unless outranked
				var i;
				for (i = 0; i < list.length; i++) {
					if (list[i].a.link === a.link) {
						if (r.priority > list[i].r.priority) { list[i] = { a: a, r: r }; }
						return true;
					}
				}
				return false;
			}
			rules.forEach(function (r) {
				var acts = evalPremises(r, t1, t2) ? r.then : r.els;
				acts.forEach(function (a) { if (!onList(r, a)) { list.push({ a: a, r: r }); } });
			});
			for (var q = list.length - 1; q >= 0; q--) {   // the list is built from the front
				var a = list[q].a, st = ls[linkIxById[a.link]], flag = false, x, v;
				if (a.status === A_OPEN && st.s <= CLOSED) { setStatus(st, true); flag = true; }
				else if (a.status === A_CLOSED && st.s > CLOSED) { setStatus(st, false); flag = true; }
				else if (a.setting !== null) {
					x = a.setting; v = st.k;
					// EPANET compares in its internal units: feet of head, cubic feet per second.
					if (st.vt === 'PRV' || st.vt === 'PSV' || st.vt === 'PBV') { x /= FT; v /= FT; }
					else if (st.vt === 'FCV') { x = x * 1000 / LPS_PER_CFS; v = v * 1000 / LPS_PER_CFS; }
					if (Math.abs(x - v) > RTOL) { setSetting(st, a.setting); flag = true; }
				}
				if (flag) { taken++; reportRule(t2, linkIxById[a.link], list[q].r.name); }
			}
			return taken;
		}
		// hydraul.c ruletimestep(): walk the step in rule steps, moving the tanks, until a rule acts
		function ruleTimestep(tstepIn) {
			var tnow = htime, tmax = tnow + tstepIn, now = tnow, dt = ruleStep, dt1 = ruleStep - (tnow % ruleStep);
			dt = Math.min(dt, tstepIn); dt1 = Math.min(dt1, tstepIn);
			if (dt1 === 0) { dt1 = dt; }
			do {
				now += dt1;
				tankLevels(dt1);
				if (checkRules(now - dt1 + 1, now)) { break; }
				dt = Math.min(dt, tmax - now);
				dt1 = dt;
			} while (dt > 0);
			return now - tnow;
		}
		// hydraul.c getallpumpsenergy(): each pump's power and efficiency from this step's solution.
		function pumpsEnergyNow() {
			epumps.forEach(function (pu) {
				var st = ls[pu.k], h1 = nodeHeadM(pu.from) / FT, h2 = nodeHeadM(pu.to) / FT, q = (res.flows[pu.id] || 0) * 1000 / LPS_PER_CFS, r;
				// hydcoeffs.c pumpcoeff(): a pump at setting 0 is a link of conductance 1/CBIG, so the flow
				// EPANET holds for it is the head difference over CBIG (a few millionths of a cfs), where
				// the built-in solver, which shuts it, holds 0. getenergy() reads that flow.
				if (st.k === 0 && st.s > CLOSED) { q = (h1 - h2) / CBIG; }
				r = pumpEnergyNow(ecfg, pu.pe, st.s, st.k, q, h1, h2);
				pu.p = r[0]; pu.e = r[1]; pu.q = q;
			});
		}
		function nodeHeadM(id) {
			var tk = tankById[String(id)];
			return tk ? tk.h * FT : res.heads[id];
		}
		// hydraul.c addenergy(): the step of `hstep` seconds starting at htime.
		function addEnergy(hstep) {
			var dt, f0 = 1, psum = 0;
			if (dur === 0) { dt = 1; } else if (htime < dur) { dt = hstep / 3600; } else { dt = 0; }
			if (dt === 0) { return; }
			if (ecfg.epat) { f0 = mult(ecfg.epat, htime); }
			epumps.forEach(function (pu) {
				var q, c;
				if (pu.e === 0) { return; }                       // a closed pump is skipped
				q = Math.max(QZERO, Math.abs(pu.q));
				c = pu.pe && pu.pe.ecost > 0 ? pu.pe.ecost : ecfg.ecost;
				if (pu.pe && pu.pe.epat) { c *= mult(pu.pe.epat, htime); } else { c *= f0; }
				psum += pu.p;
				pu.hours += dt;
				pu.eff += pu.e * dt;
				pu.perFlow += pu.p / q * dt;
				pu.kwh += pu.p * dt;
				pu.maxKw = Math.max(pu.maxKw, pu.p);
				pu.cost += c * pu.p * dt;
			});
			emax = Math.max(emax, psum);
		}
		rtime = repStep;
		var qcfg = opts.quality ? qualityConfig(model) : { mode: null }, msxCfg = opts.quality ? msxConfig(model) : null, hydRecs = [],
			stepsRun = 0, stepsUnconverged = 0, firstBadT = null, worstRelErr = 0, convAccuracy = null;


		// ---- THE RUN REPORT: what report.c, epanet.c and hydraul.c write as the run goes ----
		var repOn = opts.report !== false, repOut = [], repStamp = new Date(), oldLink = [], oldTank = [], tankLikes = [],
			linkGroup = [], fb = { inflow: 0, outflow: 0, consumer: 0, emitter: 0, deficit: 0, storage: 0 },
			hy = model.hydraulics || {}, qlt = model.quality || {}, nodeIx = {}, nodeList = [], adj = [], repNj = 0;
		// report.c reports in the project's units (EngCalcs.lpnReportUnits, the same answer the EPANET run is switched by): a flow in
		// the project's flow unit, a length in feet or metres, the unit words as text.h writes them
		var repU = EC.lpnReportUnits ? EC.lpnReportUnits(model.reportUnits) : null,
			repFlowDiv = repU ? repU.flow : 1, repLenDiv = repU ? repU.head : 1,
			repFlowTxt = repU ? ['cfs', 'gpm', 'mgd', 'Imgd', 'a-f/d', 'L/s', 'Lpm', 'ML/d', 'm3/h', 'm3/d'][repU.code] : 'L/s',
			repLenTxt = repU && repU.head !== 1 ? 'ft' : 'm';
		function rline(x) { if (repOn) { repOut.push(x); } }
		function linkTxt(k) {
			var st = ls[k];
			if (st.kind === 'cv') { return 'CV'; }
			if (st.kind === 'pump') { return 'Pump'; }
			if (st.kind === 'valve') { return st.vt === 'GPV' && !(links[k].curvePoints || []).length ? 'TCV' : st.vt; }
			return 'Pipe';
		}
		// EPANET's node numbering (junctions, reservoirs, tanks) and link numbering ([PIPES] with the pump that has no
		// curve among them, [PUMPS], [VALVES]), 1-based; the adjacency lists are built by prepending, link by link.
		if (repOn) {
			['junction', 'reservoir', 'tank'].forEach(function (ty) {
				model.nodes.forEach(function (n) {
					var t = n.type === 'reservoir' || n.type === 'tank' ? n.type : 'junction';
					if (t === ty) { nodeList.push(n); nodeIx[String(n.id)] = nodeList.length; if (ty === 'junction') { repNj++; } }
				});
			});
			[0, 1, 2].forEach(function (g) {
				links.forEach(function (l, k) {
					var kd = ls[k].kind, gg = kd === 'valve' ? 2 : kd === 'pump' ? 1 : 0;
					if (gg === g) { linkGroup.push(k); }
				});
			});
			for (var ni = 0; ni <= nodeList.length; ni++) { adj.push([]); }
			linkGroup.forEach(function (k, j) {
				var a = nodeIx[String(links[k].from)], b = nodeIx[String(links[k].to)];
				if (a === undefined || b === undefined) { return; }
				adj[a].unshift({ node: b, link: k, ix: j });
				adj[b].unshift({ node: a, link: k, ix: j });
			});
			links.forEach(function (l, k) { oldLink[k] = ls[k].s; });
			model.nodes.forEach(function (n) { if (n.type === 'reservoir') { tankLikes.push(n); } });
			model.nodes.forEach(function (n) { if (n.type === 'tank') { tankLikes.push(n); } });
			tankLikes.forEach(function (n, i) { oldTank[i] = 1; });   // inithyd(): OldStatus starts TEMPCLOSED
		}
		function netInflowCfs(id) {
			var q = 0;
			links.forEach(function (l) {
				var f = (res.leakFlows && typeof res.leakFlows[l.id] === 'number') ? res.leakFlows[l.id] : (res.flows[l.id] || 0);
				if (l.to === id) { q += f; }
				if (l.from === id) { q -= f; }
			});
			return q * 1000 / LPS_PER_CFS;
		}
		// the emitter's outflow at a junction, m3/s (hydcoeffs.c emitter coefficient: Ke (h - El)^(1/n))
		function emitterOut(n) {
			return emitterOf(res, model, n);
		}
		function demandOut(n, id) {   // the delivered consumer demand, m3/s (EPANET's DemandFlow)
			return res.demands && typeof res.demands[id] === 'number' ? res.demands[id] - emitterOut(n) : (n.demand || 0);
		}
		function reportHeader() {
			var nj = 0, nres = 0, ntk = 0, np = 0, npu = 0, nv = 0, q, tol, units, ds;
			model.nodes.forEach(function (n) {
				if (n.type === 'reservoir' || (n.type === 'tank' && !tankHasArea(n))) { nres++; }
				else if (n.type === 'tank') { ntk++; } else { nj++; }
			});
			links.forEach(function (l, k) { var kd = ls[k].kind; if (kd === 'valve') { nv++; } else if (kd === 'pump') { npu++; } else { np++; } });
			// The banner names the solver that wrote the report: EPANET's own banner is EPANET's to print.
			['******************************************************************',
				'*                 Looped Network built-in solver                 *',
				'*                  Hydraulic and Water Quality                   *',
				'*                   Analysis for Pipe Networks                   *',
				'*                Report layout follows EPANET 2.3                *',
				'******************************************************************', '',
				'EngCalcs looped network', ' ',
				'    Input Data File ................... temp.inp',
				'    Number of Junctions................ ' + nj,
				'    Number of Reservoirs............... ' + nres,
				'    Number of Tanks ................... ' + ntk,
				'    Number of Pipes ................... ' + np,
				'    Number of Pumps ................... ' + npu,
				'    Number of Valves .................. ' + nv,
				'    Headloss Formula .................. ' + (model.method === 'dw' ? 'Darcy-Weisbach' : model.method === 'manning' ? 'Chezy-Manning' : 'Hazen-Williams'),
				'    Nodal Demand Model ................ ' + (String(hy.demandModel || '').toUpperCase() === 'PDA' ? 'PDA' : 'DDA'),
				'    Hydraulic Timestep ................ ' + fmtF(hydStep / 3600, 2) + ' hrs',
				'    Hydraulic Accuracy ................ ' + fmtF(epAcc, 6)].forEach(rline);
			if (hy.headError > 0) { rline('    Headloss Error Limit .............. ' + fmtF(hy.headError / repLenDiv, 6) + ' ' + repLenTxt); }
			if (hy.flowChange > 0) { rline('    Flow Change Limit ................. ' + fmtF(hy.flowChange * 1000 / repFlowDiv, 6) + ' ' + repFlowTxt); }
			rline('    Status Check Frequency ............ ' + (hy.checkFreq !== undefined ? hy.checkFreq : 2));
			rline('    Maximum Trials Checked ............ ' + (hy.maxCheck !== undefined ? hy.maxCheck : 10));
			rline('    Damping Limit Threshold ........... ' + fmtF(hy.dampLimit !== undefined ? hy.dampLimit : 0, 6));
			rline('    Maximum Trials .................... ' + (hy.trials !== undefined ? hy.trials : 200));
			q = qualityConfig(model);
			if (!q.mode || dur === 0) { rline('    Quality Analysis .................. None'); }
			else if (q.mode === 'chemical') { rline('    Quality Analysis .................. ' + String(qlt.chemical || 'CHEMICAL').split(/\s+/)[0]); }
			else if (q.mode === 'trace') { rline('    Quality Analysis .................. Trace From Node ' + q.traceNode); }
			else { rline('    Quality Analysis .................. Age'); }
			if (q.mode && dur > 0) {
				ds = times.qualityStep > 0 ? times.qualityStep : (hydStep >= 3600 ? 300 : Math.floor(hydStep / 10));
				rline('    Water Quality Time Step ........... ' + fmtF(ds / 60, 2) + ' min');
				units = q.mode === 'age' ? 'hrs' : q.mode === 'trace' ? '% from' : String(qlt.chemical || 'CHEMICAL').split(/\s+/)[1] || 'mg/L';
				tol = typeof qlt.tolerance === 'number' && isFinite(qlt.tolerance) ? qlt.tolerance : 0.01;
				rline('    Water Quality Tolerance ........... ' + fmtF(tol, 2) + ' ' + units);
			}
			[ '    Specific Gravity .................. ' + fmtF(typeof hy.specificGravity === 'number' ? hy.specificGravity : 1, 2),
				'    Relative Kinematic Viscosity ...... ' + fmtF(typeof hy.viscosity === 'number' ? hy.viscosity : 1, 2),
				'    Relative Chemical Diffusivity ..... ' + fmtF(typeof qlt.diffusivity === 'number' ? qlt.diffusivity : 1, 2),
				'    Demand Multiplier ................. ' + fmtF(dm, 2),
				'    Total Duration .................... ' + fmtF(dur / 3600, 2) + ' hrs',
				'    Reporting Criteria:', '       No Nodes', '       No Links', ' ',
				'Analysis begun ' + ctimeText(repStamp) + '\n', ' ', 'Hydraulic Status:',
				'-----------------------------------------------------------------------'].forEach(rline);
		}
		// hydraul.c controls() -> report.c writecontrolaction()
		function reportControl(c, k) {
			var n;
			if (c.type === LOWLEVEL || c.type === HILEVEL) {
				n = nodeById[c.node];
				rline(padLeft(clockText(htime), 10) + ': ' + linkTxt(k) + ' ' + links[k].id + ' changed by ' +
					(n.type === 'tank' && tankHasArea(n) ? 'Tank' : n.type === 'tank' || n.type === 'reservoir' ? 'Reservoir' : 'Junction') + ' ' + c.node + ' control');
			} else {
				rline(padLeft(clockText(htime), 10) + ': ' + linkTxt(k) + ' ' + links[k].id + ' changed by timer control');
			}
		}
		// rules.c takeactions() -> report.c writeruleaction(); `now` is the clock inside the rule step
		function reportRule(now, k, name) {
			rline(padLeft(clockText(now), 10) + ': ' + linkTxt(k) + ' ' + links[k].id + ' changed by rule ' + name);
		}
		// report.c writehydstat(), then writehydwarn() (the warnings the report keeps)
		function reportStep() {
			var atime = padLeft(clockText(htime), 10), relerr = res.epRelErr, flag = 0, i, count, firstNode = 0, marked, stack, top, j;
			if (!repOn) { return; }
			rline(atime + ': ' + (relerr <= epAcc ? 'Balanced after ' + res.iterations + ' trials'
				: 'Unbalanced after ' + res.iterations + ' trials (flow change = ' + fmtF(relerr, 6) + ')'));
			if (String(hy.demandModel || '').toUpperCase() === 'PDA') {
				var nd = 0, tdem = 0, tred = 0;
				cur.forEach(function (n) {
					var full, got;
					if (n.type !== 'junction' || !(n.demand > 0)) { return; }
					full = n.demand * 1000 / LPS_PER_CFS; got = demandOut(n, n.id) * 1000 / LPS_PER_CFS;
					if (got + 0.0001 < full) { nd++; tdem += full; tred += full - got; }
				});
				if (nd > 0) {
					rline(nd === 1 ? '            1 node had its demand reduced by a total of ' + fmtF(tred / tdem * 100, 2) + '%'
						: '            ' + nd + ' nodes had demands reduced by a total of ' + fmtF(tred / tdem * 100, 2) + '%');
				}
			}
			tankLikes.forEach(function (n, i) {
				var tk = tankById[String(n.id)], q = tk ? tk.q : netInflowCfs(n.id), nw;
				if (Math.abs(q) < 0.001) { nw = CLOSED; }
				else if (q < 0) { nw = EN_EMPTYING; }
				else if (tk && Math.abs(tk.h - tk.Hmax) < 0.001) { nw = EN_OVERFLOWING; }
				else { nw = EN_FILLING; }
				if (nw === oldTank[i]) { return; }
				rline(tk ? atime + ': Tank ' + n.id + ' is ' + STAT_TXT[nw] + ' at ' + fmtF((tk.h - tk.El) * FT / repLenDiv, 2) + ' ' + repLenTxt
					: atime + ': Reservoir ' + n.id + ' is ' + STAT_TXT[nw]);
				oldTank[i] = nw;
			});
			linkGroup.forEach(function (k) {
				if (ls[k].s === oldLink[k]) { return; }
				rline(htime === 0 ? atime + ': ' + linkTxt(k) + ' ' + links[k].id + ' ' + STAT_TXT[ls[k].s]
					: atime + ': ' + linkTxt(k) + ' ' + links[k].id + ' changed from ' + STAT_TXT[oldLink[k]] + ' to ' + STAT_TXT[ls[k].s]);
				oldLink[k] = ls[k].s;
			});
			rline(' ');
			// ---- report.c writehydwarn(), in its order ----
			var maxIter = hy.trials !== undefined ? hy.trials : 200;
			if (res.iterations > maxIter && relerr <= epAcc) {
				rline('WARNING: Maximum trials exceeded at ' + clockText(htime) + ' hrs. System may be unstable.'); flag = 2;
			}
			if (String(hy.demandModel || '').toUpperCase() !== 'PDA') {
				count = 0;
				cur.forEach(function (n) {
					if (n.type === 'junction' && res.heads[n.id] < (n.elev || 0) && demandOut(n, n.id) + emitterOut(n) > 0) { count++; }
				});
				if (count > 0) { rline('WARNING: Negative pressures at ' + clockText(htime) + ' hrs.'); flag = 6; }
			}
			linkGroup.forEach(function (k) {
				if (ls[k].kind === 'valve' && ls[k].s >= XFCV) {
					rline('WARNING: ' + linkTxt(k) + ' ' + links[k].id + ' ' + STAT_TXT[ls[k].s] + ' at ' + clockText(htime) + ' hrs.'); flag = 5;
				}
			});
			linkGroup.forEach(function (k) {
				var st = ls[k], sx, f, qmax, pc;
				if (st.kind !== 'pump') { return; }
				sx = st.s;
				f = (res.flows[links[k].id] || 0) * 1000;
				if (st.s >= OPEN) {
					pc = links[k].curveSI && links[k].curveSI.length ? EC.lpnPumpFromCurve(links[k].curveSI) : null;
					qmax = pc && pc.custom ? pc.x[pc.x.length - 1] * 1000 : Math.pow(st.h0 / st.a, 1 / st.b) * 1000;
					if (f > st.k * qmax) { sx = 5; }
					if (f < 0) { sx = 0; }
				}
				if (sx === 0 || sx === 5) { rline('WARNING: Pump ' + links[k].id + ' ' + STAT_TXT[sx] + ' at ' + clockText(htime) + ' hrs.'); flag = 4; }
			});
			if (res.iterations > maxIter && relerr > epAcc) {
				rline('WARNING: System unbalanced at ' + clockText(htime) + ' hrs.' + (hy.unbalanced === 'stop' ? ' EXECUTION HALTED.' : '')); flag = 1;
			}
			if (flag > 0) {
				// report.c disconnected()
				marked = []; stack = [];
				tankLikes.forEach(function (n) { var ix = nodeIx[String(n.id)]; marked[ix] = 1; stack.push(ix); });
				nodeList.forEach(function (n, ix) {
					var id = ix + 1, q;
					if (n.type !== 'junction') { return; }
					q = demandOut(cur[model.nodes.indexOf(n)], n.id) + emitterOut(cur[model.nodes.indexOf(n)]);
					if (q < 0) { marked[id] = 1; stack.push(id); }
				});
				for (i = 0; i < stack.length; i++) {
					adj[stack[i]].forEach(function (a) {
						var l = links[a.link], kd = ls[a.link].kind, n1 = nodeIx[String(l.from)];
						if (marked[a.node]) { return; }
						if ((kd === 'cv' || (kd === 'valve' && (ls[a.link].vt === 'PRV' || ls[a.link].vt === 'PSV'))) && a.node === n1) { return; }
						if (ls[a.link].s > CLOSED) { marked[a.node] = 1; stack.push(a.node); }
					});
				}
				count = 0;
				for (i = 1; i <= repNj; i++) {
					var jn = nodeList[i - 1], jq = demandOut(cur[model.nodes.indexOf(jn)], jn.id) + emitterOut(cur[model.nodes.indexOf(jn)]);
					if (!marked[i] && jq !== 0) {
						count++;
						if (count <= 10) { rline('WARNING: Node ' + jn.id + ' disconnected at ' + clockText(htime) + ' hrs'); }
						firstNode = i;
					}
				}
				if (count > 0) {
					if (count > 10) { rline('WARNING: ' + (count - 10) + ' additional nodes disconnected at ' + clockText(htime) + ' hrs'); }
					// getclosedlink(): from the last unmarked node, the first closed link met on the way to a marked one
					var seen = [], st2 = [firstNode], hit = null;
					seen[firstNode] = 2;
					while (st2.length && !hit) {
						i = st2.pop();
						adj[i].forEach(function (a) {
							if (hit || seen[a.node] === 2) { return; }
							if (marked[a.node] === 1) { hit = links[a.link].id; return; }
							seen[a.node] = 2; st2.push(a.node);
						});
					}
					if (hit !== null) { rline('WARNING: System disconnected because of Link ' + hit); }
				}
				rline(' ');
			}
		}
		// flowbalance.c updateflowbalance(): the step just solved, weighted by its length
		function reportBalance(hstep) {
			var dt, inflow = 0, outflow = 0, cons = 0, em = 0, def = 0, stor = 0;
			if (!repOn) { return; }
			dt = dur === 0 ? 1 : hstep;
			cur.forEach(function (n) {
				var d, e;
				if (n.type !== 'junction') { return; }
				d = demandOut(n, n.id) * 1000; e = emitterOut(n) * 1000;
				if (d < 0) { inflow += -d; } else { cons += d; outflow += d; }
				em += e; outflow += e;
				if (String(hy.demandModel || '').toUpperCase() === 'PDA' && n.demand > 0 && n.demand * 1000 - d > 0) { def += n.demand * 1000 - d; }
			});
			tankLikes.forEach(function (n) {
				var tk = tankById[String(n.id)], v = (tk ? tk.q : netInflowCfs(n.id)) * LPS_PER_CFS;
				if (tk) { stor += v; }
				else if (v >= 0) { outflow += v; } else { inflow += -v; }
			});
			fb.inflow += inflow * dt; fb.outflow += outflow * dt; fb.consumer += cons * dt; fb.emitter += em * dt;
			fb.deficit += def * dt; fb.storage += stor * dt;
		}
		// report.c writemassbalance(): the water quality mass balance of an EPANET quality run, the engine's own raw figures
		function massBalanceLines(m) {
			var qm = model.quality || {}, qlu = String((model.quality || {}).chemical || '').split(/\s+/)[1] || 'mg/L',
				unit = qm.mode === 'trace' ? ' (mg)' : qm.mode === 'age' ? ' (hrs)' : /^mg/i.test(qlu) ? ' (mg)' : /^ug/i.test(qlu) ? ' (ug)' : '',
				massin = m.initial + m.inflow, massout = m.outflow + m.final, ratio;
			if (m.reacted > 0) { massout += m.reacted; } else { massin -= m.reacted; }
			ratio = massin === 0 ? 1 : massout / massin;
			return ['Water Quality Mass Balance' + unit, '================================',
				'Initial Mass:      ' + cE(m.initial), 'Mass Inflow:       ' + cE(m.inflow), 'Mass Outflow:      ' + cE(m.outflow),
				'Mass Reacted:      ' + cE(m.reacted), 'Final Mass:        ' + cE(m.final), 'Mass Ratio:         ' + ratio.toFixed(5),
				'Total Segments:     ' + m.segCount, '================================\n'];
		}
		// C's %12.5e
		function cE(x) { var t = x.toExponential(5), ix = t.indexOf('e'), ex = t.slice(ix + 2); return padLeft(t.slice(0, ix + 2) + (ex.length < 2 ? '0' + ex : ex), 12); }
		function reportEnd(endTime, msxText, qmb) {
			var sec = endTime > 0 ? endTime : 1, qin = fb.inflow / sec, qout = fb.outflow / sec, qs = fb.storage / sec, r;
			if (!repOn) { return ''; }
			if (qs > 0) { qout += qs; } else { qin -= qs; }
			r = qin === qout ? 1 : qin > 0 ? qout / qin : 0;
			['Hydraulic Flow Balance (' + repFlowTxt + ')', '================================',
				'Total Inflow:      ' + padLeft(fmtF(fb.inflow / sec / repFlowDiv, 3), 12), 'Consumer Demand:   ' + padLeft(fmtF(fb.consumer / sec / repFlowDiv, 3), 12),
				'Demand Deficit:    ' + padLeft(fmtF(fb.deficit / sec / repFlowDiv, 3), 12), 'Emitter Flow:      ' + padLeft(fmtF(fb.emitter / sec / repFlowDiv, 3), 12),
				'Leakage Flow:      ' + padLeft(fmtF(0, 3), 12), 'Total Outflow:     ' + padLeft(fmtF(fb.outflow / sec / repFlowDiv, 3), 12),
				'Storage Flow:      ' + padLeft(fmtF(fb.storage / sec / repFlowDiv, 3), 12), 'Flow Ratio:        ' + padLeft(fmtF(r, 3), 12),
				'================================\n'].concat(qmb ? massBalanceLines(qmb) : [], msxText === null ? [] : ['Processing MSX input file temp.msx\n'], ['Analysis ended ' + ctimeText(new Date()) + '\n']).forEach(rline);
			return '  Page 1                                    ' + ctimeText(repStamp) + '\n' + repOut.map(function (x) { return '\n  ' + x; }).join('') + (msxText ? '\n' + msxText : '');
		}
		if (repOn) { reportHeader(); }

		// hydraul.c inithyd()/initlinkflow(): the flows the FIRST solve starts from, by each link's state before anything
		// has been applied to it. A closed link starts at QZERO (1e-6 cfs), a pump at its speed times its design flow,
		// every other link at 1 ft/s. In the file's flow scale (see FLOW_G): a flow of the area times 1 ft/s is 1/g of it.
		var initFlows = {};
		links.forEach(function (l, k) {
			var st = ls[k], area = Math.PI * l.diameter * l.diameter / 4, pc, q0, qmax;
			if (st.s <= CLOSED) { initFlows[l.id] = 1e-6 * FT3 / FLOW_G; return; }
			if (st.kind === 'pump') {
				pc = l.curveSI && l.curveSI.length ? EC.lpnPumpFromCurve(l.curveSI) : null;
				if (l.power > 0) { q0 = FT3 / FLOW_G; }   // validate.c constpowerpump(): Q0 = 1 cfs
				else if (pc && pc.custom) { q0 = (pc.x[0] + pc.x[pc.x.length - 1]) / 2; }
				else if (st.a > 0 && st.b > 0 && st.h0 > 0) { qmax = Math.pow(st.h0 / st.a, 1 / st.b); q0 = qmax / 2; }
				else { q0 = FT * area / FLOW_G; }
				// a pump on a speed pattern starts from speed 1: its stated SPEED is discarded by the pattern (measured on EPANET's first trial)
				initFlows[l.id] = (l.speedPattern && (l.h0Base !== undefined || l.power > 0) ? 1 : (st.k > 0 ? st.k : 1)) * q0;
				return;
			}
			initFlows[l.id] = FT * area / FLOW_G;
		});

		var vTrial, trialsSoFar, pumpShut = {};
		links.forEach(function (l, k) { if (ls[k].kind === 'pump' && l.power > 0) { pumpShut[k] = ls[k].s <= CLOSED; } });
		for (;;) {
			// ---- hydraul.c runhyd(): demands(), then controls(), then the solve ----
			// demands()' last loop, setlinksetting() on a pump: the multiplier IS the speed.
			speedPat.forEach(function (sp) {
				var st = ls[sp[0]], v = mult(sp[1], htime);
				st.k = v;
				if (v > 0 && st.s <= CLOSED) { st.s = OPEN; }
				if (v === 0 && st.s > CLOSED) { st.s = CLOSED; }
			});
			controls(ctl, ls, tankById, htime, tStart, function (c) { reportControl(c, c.k); });
			cur = stepNodes(htime);
			cur.forEach(function (n) { curById[String(n.id)] = n; });
			var stepLinks = links.map(function (l, k) { return applyLink(Object.assign({}, l), ls[k]); });
			stepModel = Object.assign({}, model, { nodes: cur, links: stepLinks });
			delete stepModel.time;
			var sOpts = {};
			if (opts.tol) { sOpts.tol = opts.tol; }
			sOpts.closedLeak = true;
			sOpts.epAcc = epAcc;
			if (ctl.some(function (c) { return c.on === 'junction'; })) { sOpts.pswitch = pswitch(stepLinks); }
			sOpts.tempClosed = {};
			sOpts.xhead = {};   // and a pump that could not lift starts the next solve shut, as XHEAD does
			// A check valve the last step shut starts this solve shut, as EPANET carries its status.
			sOpts.cvClosed = {};
			ls.forEach(function (st, k) {
				if (st.s === TEMPCLOSED) { sOpts.tempClosed[links[k].id] = true; }
				if (st.s === XHEAD && st.kind === 'pump') { sOpts.xhead[links[k].id] = true; }
				if (st.s === TEMPCLOSED && st.kind === 'pump' && links[k].power > 0) { sOpts.xhead[links[k].id] = true; }   // hydstatus.c pumpstatus(): a constant-power pump under TINY flow is TEMPCLOSED, and starts the next solve shut
				if (st.kind === 'cv' && st.s === CLOSED) { sOpts.cvClosed[links[k].id] = true; }
			});
			// hydraul.c resetpumpflow(): a constant-power pump that a control, a rule or a speed pattern re-opens from shut starts from its Q0,
			// 1 cfs (validate.c constpowerpump()), and not from the flow it was holding shut. `pumpShut` is how each stood at the last solve.
			var reopened = {};
			links.forEach(function (l, k) {
				if (ls[k].kind !== 'pump' || !(l.power > 0)) { return; }
				if (pumpShut[k] && ls[k].s > CLOSED) { reopened[String(l.id)] = FT3 / FLOW_G; }
				pumpShut[k] = ls[k].s <= CLOSED;
			});
			if (opts.warm !== false && res) { sOpts.flows0 = Object.assign({}, res.flows, res.leakFlows || {}, reopened); sOpts.eflow0 = res.emitterQ; }
			else if (!res) { sOpts.flows0 = initFlows; }
			res = solveInFeet(stepModel, sOpts);
			if (!res.ok) { return { ok: false, issues: res.issues || [], t: htime }; }
			trialsSoFar = res.iterations;
			for (vTrial = 0; vTrial < 20 && (syncValves(stepLinks, res), valveSwitch(stepLinks, function (id) { return res.heads[id]; })); vTrial++) {
				sOpts.flows0 = Object.assign({}, res.flows, res.leakFlows || {});
				sOpts.eflow0 = res.emitterQ;
				// and goes on from the statuses the trials had reached (a link a full tank shut, a pump that could not lift, a check
				// valve, a pressure valve), not the ones the step began with
				sOpts.tempClosed = {}; sOpts.xhead = {}; sOpts.cvClosed = {};
				(res.tankClosed || []).forEach(function (id) { sOpts.tempClosed[String(id)] = true; });
				(res.pumpXhead || []).forEach(function (id) { sOpts.xhead[String(id)] = true; });
				(res.cvClosed || []).forEach(function (id) { sOpts.cvClosed[String(id)] = true; });
				res = solveInFeet(stepModel, sOpts);
				if (!res.ok) { return { ok: false, issues: res.issues || [], t: htime }; }
				// EPANET carries on counting trials after a control changes a valve (hydsolve() continues; it does not start again)
				trialsSoFar += res.iterations; res.iterations = trialsSoFar;
			}
			// The run's convergence is a conjunction over its solves, as js/lpn-epanet.js noteStep() keeps it.
			stepsRun++;
			if (convAccuracy === null) { convAccuracy = res.accuracy; }
			if (res.relativeError > worstRelErr) { worstRelErr = res.relativeError; }
			if (res.converged === false) { stepsUnconverged++; if (firstBadT === null) { firstBadT = htime; } }
			readBack(stepModel, stepLinks, ls, res);
			solveTimes.push(htime);
			if (qcfg.mode || msxCfg) { hydRecs.push(hydRecord(model, cur, res, ls, htime, !!msxCfg)); }   // savehyd()
			// A tank's net inflow, from the link flows the solve returned (a link a full or empty tank
			// shut reports no flow, which is what keeps the level from passing its limits).
			tanks.forEach(function (tk) {
				var s = 0;
				links.forEach(function (l) {
					// hydsolver.c newlinkflows(): only a link above CLOSED adds to a fixed-grade node's net flow, so a shut
					// link's leak is not a tank's inflow (res.flows is 0 for it).
					var q = res.flows[l.id] || 0;
					if (l.to === tk.id) { s += q; }
					if (l.from === tk.id) { s -= q; }
				});
				tk.q = s * 1000 / LPS_PER_CFS;   // cfs, as EPANET holds it
			});
			reportStep();
			if (isReportTime(htime)) {
				frames.push(frameOf(model, cur, res, htime, tanks, ls));
			}
			// hydraul.c nexthyd(): getallpumpsenergy() reads the solve just made, before the step is chosen
			pumpsEnergyNow();
			if (!(htime < dur)) { if (dur === 0) { addEnergy(0); reportBalance(0); } break; }
			// ---- hydraul.c timestep() ----
			tstep = hydStep;
			nextPat = (Math.floor((htime + patStart) / patStep) + 1) * patStep - htime;
			if (nextPat > 0 && nextPat < tstep) { tstep = nextPat; }
			t = rtime - htime;
			if (t > 0 && t < tstep) { tstep = t; }
			tanks.forEach(function (tk) {   // tanktimestep()
				var q = tk.q, v, xt, ts;
				if (Math.abs(q) <= QZERO) { return; }
				if (q > 0 && tk.h < tk.Hmax) { v = tk.Vmax - tk.V; }
				else if (q < 0 && tk.h > tk.Hmin) { v = tk.Vmin - tk.V; }
				else { return; }
				xt = v / q;
				if (Math.abs(xt) > tstep + 1) { return; }
				ts = round(xt);
				if (ts > 0 && ts < tstep) { tstep = ts; }
			});
			tstep = controlTimestep(ctl, ls, tankById, htime, tStart, tstep);
			// hydraul.c timestep(): rules, when there are any, move the tanks themselves
			if (rules.length) { tstep = ruleTimestep(tstep); } else { tankLevels(tstep); }
			reportBalance(tstep);   // flowbalance.c updateflowbalance(), with the step actually taken
			addEnergy(tstep);   // nexthyd(): addenergy(hydstep), with the clock not yet moved
			tanks.forEach(function (tk) { levelNow[tk.id] = solverLevel(tk); });
			htime += tstep;
			if (htime >= rtime) { rtime += repStep; }
			if (++guard >= 100000) { break; }
			yield { phase: 'hydraulic', done: htime, of: dur };
		}
		// ---- EPANET-MSX: its own pass, over the same records ----
		var msxSpecies, msxReport = null, qualMass = null;
		if (msxCfg) {
			var mnet = qualityNet(model), mtanks = {};
			tanks.forEach(function (tk) {
				var mx = tk.node.mixing || {}, mmx = mx.model ? keywordOf(mx.model, MIX_TYPES) : MIX1, f1 = typeof mx.fraction === 'number' && isFinite(mx.fraction) && mx.fraction !== 0 ? mx.fraction : 1;
				mtanks[tk.id] = { V0: tk.V0, Vmax: tk.Vmax, v1frac: f1, mix: mmx === MIX1 ? 0 : mmx === MIX2 ? 1 : mmx === FIFO ? 2 : 3 };
			});
			var mqs = times.qualityStep > 0 ? times.qualityStep : Math.floor(hydStep / 10);
			var mres = yield* EC.lpnMsxPassSteps({ text: model.msx.text, spec: msxCfg.spec, net: mnet, recs: hydRecs, tanks: mtanks, tankCount: mnet.nodes.filter(function (nd) { return nd && (nd.type === 'reservoir' || nd.type === 'tank'); }).length,
				method: model.method || 'hw', dur: dur, qstep: Math.min(mqs, hydStep), patStep: patStep, patStart: patStart, isReportTime: isReportTime, frames: frames,
				repStart: times.reportStart || 0, repStep: repStep });
			if (!mres.ok) { return { ok: false, issues: mres.issues }; }
			msxSpecies = mres.species; msxReport = mres.report || '';
		}
		// ---- WATER QUALITY (phase 4): EPANET's second pass, over the hydraulics just saved ----
		if (qcfg.zero) {
			// a trace named for a node out of the run: no analysis, and EPANET's quality is its initial 0 everywhere
			frames.forEach(function (f) {
				f.qualities = {}; f.linkQualities = {};
				model.nodes.forEach(function (n) { f.qualities[n.id] = 0; });
				model.links.forEach(function (l) { f.linkQualities[l.id] = 0; });
			});
		}
		if (qcfg.mode) {
			tanks.forEach(function (tk) { tk.vEnd = tk.V; });
			var qres = yield* qualityPassSteps(model, qcfg, hydRecs, frames, tanks, times, byPat, hydStep);
			if (!qres.ok) { return { ok: false, issues: qres.issues }; }
			qualMass = qres.massBalance;
		}
		return { ok: true, engine: 'native', frames: frames, warnings: warnings, duration: dur, solveTimes: solveTimes, report: reportEnd(dur, msxReport, qualMass), msxSpecies: msxSpecies,
			// whether a quality analysis ran at all (a trace on a node out of the run is no analysis, in either engine)
			qualityRan: !!(qcfg.mode || qcfg.zero || msxCfg),
			// The same convergence fields lpnEpanetRun resolves to, so the page reads one shape.
			converged: stepsUnconverged === 0, steps: stepsRun, stepsUnconverged: stepsUnconverged,
			firstUnconvergedTime: firstBadT, relativeError: worstRelErr, accuracy: convAccuracy,
			reportStart: times.reportStart || 0, reportStep: repStep,
			// What the pumps used and cost, or null for a model with no pump (the page's own rule,
			// js/lpn-epanet.js). A pump without a curve is a pipe to EPANET and is not listed.
			energy: anyPumpLink ? energySummary(ecfg, epumps, emax, dur) : null };
	};

	// ---- SIMPLE CONTROLS (slice 2) -----------------------------------------------------------------
	//
	// EPANET's link STATE, by its own codes (types.h StatusType), because the controls compare them
	// as numbers: `<= CLOSED` is "shut for any reason". TEMPCLOSED is a link a full or empty tank
	// shut and XHEAD a pump that cannot lift against the head; both are what the LAST solve ended
	// with, and the next solve starts by re-opening them (hydstatus.c linkstatus()), but a control
	// sees them in between -- controltimestep() cuts the step for `status != control status`.
	var XHEAD = 0, TEMPCLOSED = 1, CLOSED = 2, OPEN = 3, ACTIVE = 4, XFCV = 6, XPRESSURE = 7,
		MISSING = -1e10,                    // types.h MISSING, an unset valve setting
		LOWLEVEL = 0, HILEVEL = 1, TIMER = 2, TIMEOFDAY = 3,
		SEC_PER_DAY = 86400,
		HTOL = 0.0005;                      // ft (input1.c HTOL), pswitch()'s head tolerance

	// ROUND, as consts.h defines it (half away from zero).
	function round(x) { return x >= 0 ? Math.floor(x + 0.5) : -Math.floor(-x + 0.5); }

	// One link's state as hydraul.c inithyd() starts it. `kind` is how a control treats it: a pump
	// with no curve is written to EPANET as a pipe (js/lpn-epanet.js), so it is one here too.
	function linkState(l) {
		var closed, st = { s: OPEN, k: MISSING, kind: 'pipe' };
		if (l.type === 'pump' && (l.h0 > 0 || l.a > 0 || l.power > 0)) {
			closed = (l.statusBase !== undefined ? l.statusBase : l.status) === 'closed';
			st.kind = 'pump';
			// The curve at speed 1. A page model carries it as h0Base/aBase beside its speed; a model
			// without them has its speed already in h0/a and EPANET is handed no SPEED, so 1.
			st.h0 = l.h0Base !== undefined ? l.h0Base : l.h0;
			st.a = l.aBase !== undefined ? l.aBase : l.a;
			st.b = l.b;
			// input3.c changestatus(): a pump stated Closed has setting 0; otherwise its speed.
			// A page model states its speed (0 included: OPEN at speed 0, pumpdata()); a speed pattern
			// replaces it at the first step, before anything is solved.
			st.s = closed ? CLOSED : OPEN;
			st.k = closed ? 0 : ((l.h0Base !== undefined || l.power > 0) && l.speed >= 0 ? l.speed : 1);
			return st;
		}
		if (l.type === 'valve') {
			st.kind = 'valve';
			st.vt = String(l.valveType || 'TCV').toUpperCase();
			if (st.vt === 'GPV') {           // input3.c valvedata(): a GPV is OPEN, its setting its curve
				st.s = l.status === 'closed' ? CLOSED : OPEN;
				st.k = 1;
				return st;
			}
			// valvedata() starts a valve ACTIVE at its setting; inithyd() unsets the setting of one
			// stated Closed (or Open), which is what makes it FIXED. A PRV, PSV, FCV or TCV stated Open (`valveFixed`, from the file's
			// [STATUS]) starts OPEN with no setting; a control or rule can still give it one.
			if (l.status !== 'closed' && l.valveFixed === 'open' && (st.vt === 'PRV' || st.vt === 'PSV' || st.vt === 'FCV' || st.vt === 'TCV')) { st.s = OPEN; st.k = MISSING; }
			else if (l.status === 'closed') { st.s = CLOSED; st.k = MISSING; }
			else { st.s = ACTIVE; st.k = l.setting || 0; }
			return st;
		}
		// A check-valve pipe (status 'cv') starts OPEN and the solve decides it (Task 733's seam).
		if (l.type === 'pipe' && l.status === 'cv') { st.kind = 'cv'; return st; }
		st.s = l.status === 'closed' ? CLOSED : OPEN;
		return st;
	}

	// The step's copy of a link, as the built-in solver is to see it this step. TEMPCLOSED and
	// XHEAD are open to the solver: it re-decides both, as linkstatus() does.
	function applyLink(c, st) {
		if (st.kind === 'pump') {
			if (st.s === CLOSED || st.k === 0) { c.status = 'closed'; return c; }
			c.status = 'open';
			// A constant-power pump has no curve to turn: the solver takes the speed and cubes it (EC.lpnPowerPumpCoeffs).
			if (c.power > 0) { c.pumpSpeed = st.k; return c; }
			c.h0 = st.h0 * st.k * st.k;
			c.a = st.a * Math.pow(st.k, 2 - st.b);
			// A custom (multi-point) curve is turned by js/lpn-solver.js itself, from its points
			// (curveSI) and this speed; h0 above is then its shutoff head at speed. Only a page
			// model's: one without h0Base states its speed already in h0 and pumpSpeed.
			if (c.h0Base !== undefined) { c.pumpSpeed = st.k; }
			return c;
		}
		if (st.kind === 'valve') {
			delete c.valveFixed;
			if (st.vt === 'GPV') { c.status = st.s === CLOSED ? 'closed' : 'open'; return c; }
			if (st.k === MISSING) {
				if (st.s === CLOSED) { c.status = 'closed'; return c; }
				c.status = 'open';
				// Fixed open: a PRV, PSV, FCV or TCV is told so (a TCV's loss is then its stated minor loss k,
				// hydcoeffs.c tcvcoeff(), EngCalcs.lpnLinkK); a PBV with no setting is its open minor loss,
				// which a setting of zero is (pbvcoeff()).
				if (st.vt === 'PRV' || st.vt === 'PSV' || st.vt === 'FCV' || st.vt === 'TCV') { c.valveFixed = 'open'; }
				else { c.setting = 0; }
				return c;
			}
			c.status = 'open';
			c.setting = st.k;
			// hydraul.c: a valve's status is carried from solve to solve, so the next solve starts from the state the
			// last one ended in (readBack()), not from ACTIVE as inithyd() starts a run.
			if (st.vt === 'PRV' || st.vt === 'PSV' || st.vt === 'FCV') {
				c.valveStart = st.s === OPEN ? 'open' : st.s === CLOSED ? 'closed' : st.s === XPRESSURE ? 'xpressure' : st.s === XFCV ? 'xfcv' : 'active';
			}
			return c;
		}
		if (st.kind === 'cv') { c.status = 'cv'; return c; }
		c.status = st.s === CLOSED ? 'closed' : 'open';
		return c;
	}

	// What the solve ended with, in EPANET's codes, for the controls to compare.
	function readBack(stepModel, stepLinks, ls, res) {
		var tankShut = {}, xhead = {}, cvShut = {};
		(res.tankClosed || []).forEach(function (id) { tankShut[String(id)] = true; });
		(res.pumpXhead || []).forEach(function (id) { xhead[String(id)] = true; });
		(res.cvClosed || []).forEach(function (id) { cvShut[String(id)] = true; });
		stepLinks.forEach(function (l, k) {
			var st = ls[k], vs;
			if (st.kind === 'pipe') {
				if (st.s !== CLOSED) { st.s = tankShut[String(l.id)] ? TEMPCLOSED : OPEN; }
				return;
			}
			if (st.kind === 'cv') {
				st.s = cvShut[String(l.id)] ? CLOSED : tankShut[String(l.id)] ? TEMPCLOSED : OPEN;
				return;
			}
			if (st.kind === 'pump') {
				if (st.s === CLOSED) { return; }
				// linkstatus(): XHEAD and TEMPCLOSED re-open, and a pump at speed 0 is not judged
				// by pumpstatus(), so it ends the solve OPEN (a speed pattern at 0 shut it already).
				if (st.k === 0) { st.s = OPEN; return; }
				// hydstatus.c pumpstatus() (XHEAD, a pump that cannot lift) then tankstatus(), both
				// decided inside the solve, which reports each (res.pumpXhead, res.tankClosed).
				st.s = xhead[String(l.id)] ? (l.power > 0 ? TEMPCLOSED : XHEAD) : tankShut[String(l.id)] ? TEMPCLOSED : OPEN;
				return;
			}
			if (st.k === MISSING || !(st.vt === 'PRV' || st.vt === 'PSV' || st.vt === 'FCV')) { return; }
			vs = res.valveStatus && res.valveStatus[l.id];
			st.s = vs === 'open' ? OPEN : vs === 'closed' ? CLOSED : vs === 'xpressure' ? XPRESSURE :
				vs === 'xfcv' ? XFCV : ACTIVE;
		});
	}

	// input3.c controldata() and input1.c adjustdata(): each control as EPANET holds it. A control
	// on an asset not in the run is left out, as js/lpn-epanet.js leaves it out, and said the same way.
	function compileControls(model, links, nodeById, tankById, warnings) {
		var out = [], linkIx = {}, dropped = [];
		links.forEach(function (l, k) { linkIx[String(l.id)] = k; });
		((model.time && model.time.controls) || []).forEach(function (c) {
			var cond = c.condition, act = c.action || {}, k = linkIx[String(c.link)], st, rec, n, hrs, sec;
			if (!cond) { return; }
			if (k === undefined || (cond.kind === 'node' && !nodeById[String(cond.node)])) {
				if (dropped.indexOf(String(c.link)) < 0) { dropped.push(String(c.link)); }
				return;
			}
			st = linkState(links[k]);
			rec = { k: k, status: ACTIVE, setting: MISSING };
			if (act.status) {
				rec.status = act.status === 'closed' ? CLOSED : OPEN;
				if (st.kind === 'pump') { rec.setting = act.status === 'closed' ? 0 : 1; }
				if (st.kind === 'valve' && st.vt === 'GPV') { rec.setting = 1; }
			} else if (isFinite(act.setting)) {
				rec.setting = act.setting;
				if (st.kind === 'pump' || st.kind === 'pipe') { rec.status = act.setting === 0 ? CLOSED : OPEN; }
			} else { return; }
			if (cond.kind === 'node') {
				n = nodeById[String(cond.node)];
				rec.type = cond.cmp === 'above' ? HILEVEL : LOWLEVEL;
				rec.node = String(cond.node);
				rec.on = tankById[rec.node] ? 'tank' : n.type === 'reservoir' ? 'reservoir' : 'junction';
				// The control level as a head in feet: the node's elevation plus the level (a tank)
				// or the pressure (a junction), both stated in metres in the LPS file.
				rec.grade = (n.elev || 0) / FT + cond.value / FT;
			} else if (cond.kind === 'time' || cond.kind === 'clocktime') {
				// js/lpn-epanet.js writes H:MM[:SS]; input2.c hour() reads it back as decimal hours
				// and controldata() truncates 3600 x hours to a whole second.
				sec = Math.max(0, Math.round(cond.seconds || 0));
				hrs = Math.floor(sec / 3600) + Math.floor((sec % 3600) / 60) / 60 + (sec % 60) / 3600;
				rec.time = Math.trunc(3600 * hrs);
				rec.type = cond.kind === 'time' ? TIMER : TIMEOFDAY;
				if (rec.type === TIMEOFDAY) { rec.time %= SEC_PER_DAY; }
			} else { return; }
			out.push(rec);
		});
		if (dropped.length) { warnings.push({ code: 'control-inactive', ids: dropped }); }
		return out;
	}

	
	// hydraul.c controls(): the tank, time and time-of-day controls, before the step's solve.
	function controls(ctl, ls, tankById, htime, tStart, onChange) {
		ctl.forEach(function (c) {
			var reset = false, tk, v1, v2, vplus, st = ls[c.k], s1, k2;
			// hydraul.c controls() reads any node past the junctions as a tank. A reservoir is one of no
			// area: tankvolume() gives 0 at the control level and at the node's head alike, so both
			// LOWLEVEL (0 <= 0 + vplus) and HILEVEL (0 >= 0 - vplus) are met at every step.
			if (c.on === 'reservoir') { reset = true; }
			if (c.on === 'tank') {
				tk = tankById[c.node];
				vplus = Math.abs(tk.q || 0);
				v1 = tankVolume(tk, tk.h);
				v2 = tankVolume(tk, c.grade);
				if (c.type === LOWLEVEL && v1 <= v2 + vplus) { reset = true; }
				if (c.type === HILEVEL && v1 >= v2 - vplus) { reset = true; }
			}
			if (c.type === TIMER && c.time === htime) { reset = true; }
			if (c.type === TIMEOFDAY && (htime + tStart) % SEC_PER_DAY === c.time) { reset = true; }
			if (!reset) { return; }
			s1 = st.s <= CLOSED ? CLOSED : OPEN;
			k2 = st.kind !== 'pipe' ? c.setting : st.k;
			if (s1 !== c.status || st.k !== k2) { st.s = c.status; st.k = k2; if (onChange) { onChange(c); } }
		});
	}

	// hydraul.c controltimestep(): the step cut to the next control that would change something.
	function controlTimestep(ctl, ls, tankById, htime, tStart, tstep) {
		ctl.forEach(function (c) {
			var t = 0, tk, q, st = ls[c.k], t1;
			if (c.node !== undefined) {
				if (c.on !== 'tank') { return; }
				tk = tankById[c.node];
				q = tk.q || 0;
				if (Math.abs(q) <= QZERO) { return; }
				if ((tk.h < c.grade && c.type === HILEVEL && q > 0) || (tk.h > c.grade && c.type === LOWLEVEL && q < 0)) {
					t = round((tankVolume(tk, c.grade) - tk.V) / q);
				}
			}
			if (c.type === TIMER && c.time > htime) { t = c.time - htime; }
			if (c.type === TIMEOFDAY) {
				t1 = (htime + tStart) % SEC_PER_DAY;
				t = c.time >= t1 ? c.time - t1 : SEC_PER_DAY - t1 + c.time;
			}
			if (t > 0 && t < tstep && ((st.kind !== 'pipe' && st.k !== c.setting) || st.s !== c.status)) {
				tstep = t;
			}
		});
		return tstep;
	}

	// ---- RULES (slice 4) ---------------------------------------------------------------------------

	// input1.c adjustdata(): the hydraulic step as EPANET settles it (never past the pattern or report step).
	function hydStepOf(timesIn) {
		var t = Object.assign({}, EC.lpnTimesDefaults(), timesIn || {}),
			h = t.hydraulicStep > 0 ? t.hydraulicStep : 3600,
			p = t.patternStep > 0 ? t.patternStep : 3600,
			r = t.reportStep > 0 ? t.reportStep : p;
		if (h > p) { h = p; }
		if (h > r) { h = r; }
		return h;
	}

	// input2.c match(): the keyword must be the START of the token, not case-sensitive.
	function starts(tok, kw) { return String(tok || '').toUpperCase().indexOf(kw) === 0; }
	// input2.c getfloat(): strtod over the whole token.
	function getFloat(tok) {
		return /^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/.test(String(tok)) ? parseFloat(tok) : NaN;
	}
	// input2.c hour(): a time in hours, or -1. `text` is the premise's value words ("10 AM", "13:30").
	function hourOf(text) {
		var w = String(text || '').trim().split(/\s+/), units = w.length > 1 ? w[1] : '', parts, y = [0, 0, 0], n, v, i;
		if (w.length > 2 || !w[0]) { return -1; }
		parts = w[0].split(':').filter(function (x) { return x.length; });
		n = parts.length;
		if (n < 1 || n > 3) { return -1; }
		for (i = 0; i < n; i++) { v = getFloat(parts[i]); if (isNaN(v)) { return -1; } y[i] = v; }
		if (n === 1) {
			if (!units) { return y[0]; }
			if (starts(units, 'SEC')) { return y[0] / 3600; }
			if (starts(units, 'MIN')) { return y[0] / 60; }
			if (starts(units, 'HOU')) { return y[0]; }
			if (starts(units, 'DAY')) { return y[0] * 24; }
		}
		if (n > 1) { y[0] = y[0] + y[1] / 60 + y[2] / 3600; }
		if (!units) { return y[0]; }
		if (starts(units, 'AM')) { return y[0] >= 13 ? -1 : y[0] >= 12 ? y[0] - 12 : y[0]; }
		if (starts(units, 'PM')) { return y[0] >= 13 ? -1 : y[0] >= 12 ? y[0] : y[0] + 12; }
		return -1;
	}

	// rules.c enums
	var R_EQ = 0, R_NE = 1, R_LE = 2, R_GE = 3, R_LT = 4, R_GT = 5,
		A_NUMBER = 0, A_OPEN = 1, A_CLOSED = 2, A_ACTIVE = 3,
		RELOP = { '=': R_EQ, IS: R_EQ, '<>': R_NE, NOT: R_NE, '<=': R_LE, '>=': R_GE, '<': R_LT, BELOW: R_LT, '>': R_GT, ABOVE: R_GT },
		RTOL = 1e-3;                        // rules.c checkvalue()/takeactions() tolerance

	function statusWord(tok) {
		return starts(tok, 'OPEN') ? A_OPEN : starts(tok, 'CLOSED') ? A_CLOSED : starts(tok, 'ACTIVE') ? A_ACTIVE : A_NUMBER;
	}

	/**
	 * rules.c newpremise()/newaction()/newpriority(): `model.rules` (the converted blocks
	 * assembleModel() hands both engines, SI values) as EPANET holds them. `bad` lists the names of
	 * the rules this loop does not copy exactly, or that EPANET would reject on reading the file.
	 */
	// What rules.c reads as a GPV's SETTING: LinkSetting holds the GPV's Kc, which input3.c valvedata() sets to the
	// INDEX of its head-loss curve, in the order EPANET first meets a curve id in [CURVES]. The bridge's own file
	// is the authority on both that order and which GPVs went out as one (a GPV with no points is written as a
	// TCV at zero loss, and its setting is that 0), so it is read from there. null when the bridge is not loaded.
	function gpvSettingOf(model, id) {
		var inp, order = [], seen = {}, sec = '', hit = null;
		if (typeof EC.lpnToInp !== 'function') { return null; }
		try { inp = EC.lpnToInp(model, { eps: true }); } catch (e) { return null; }
		inp = inp && inp.inp !== undefined ? inp.inp : inp;
		if (typeof inp !== 'string') { return null; }
		inp.split('\n').forEach(function (line) {
			var t = line.replace(/;.*$/, '').trim().split(/\s+/), m = /^\[(\w+)\]/.exec(line.trim());
			if (m) { sec = m[1].toUpperCase(); return; }
			if (!t[0]) { return; }
			if (sec === 'CURVES' && !seen[t[0]]) { seen[t[0]] = true; order.push(t[0]); }
			if (sec === 'VALVES' && t[0] === String(id)) { hit = t; }
		});
		if (!hit) { return null; }
		if (String(hit[4]).toUpperCase() === 'GPV') { return order.indexOf(hit[5]) + 1 || null; }
		return Number(hit[5]);
	}
	function parseRules(model, nodeType, linkOf, refusalOnly) {
		var rules = [], bad = [], refused = [];
		(model.rules || []).forEach(function (b, ri) {
			var name = b && b.name ? String(b.name) : '#' + (ri + 1), r, state = 'cond', fail = false, copyFail = false, nPrem = 0, nThen = 0;
			if (!b || !b.name || !Array.isArray(b.clauses)) { bad.push(name); refused.push(name); return; }
			r = { name: name, prem: [], then: [], els: [], priority: 0 };
			b.clauses.forEach(function (c) {
				var p, a, l, x, s, v, w;
				if (fail) { return; }
				if (c.part === 'priority') { r.priority = c.value; if (!isFinite(c.value)) { fail = true; } return; }
				if (!c.ok) { fail = true; return; }
				if (c.part === 'cond') {
					p = { logop: c.join === 'OR' ? 'OR' : 'AND', rel: RELOP[c.rel], attr: c.attr, status: A_NUMBER, value: 0 };
					if (p.rel === undefined) { fail = true; return; }
					if (c.object === 'SYSTEM') {
						p.sys = true;
						if (c.attr === 'TIME' || c.attr === 'CLOCKTIME') {
							x = hourOf(c.valueText);
							if (x < 0) { fail = true; return; }
							p.value = Math.trunc(x * 3600);
						} else if (c.attr === 'DEMAND') {
							p.value = c.value * 1000;                    // L/s, the file's flow unit
						} else { fail = true; return; }
					} else if (c.attr === 'FLOW' || c.attr === 'STATUS' || c.attr === 'SETTING') {
						l = linkOf[c.id];
						if (!l) { fail = true; return; }
						p.link = String(c.id);
						if (c.attr === 'STATUS') {
							s = statusWord(c.valueText);
							if (s !== A_NUMBER) { p.status = s; } else { p.never = true; }   // checkvalue() has no STATUS
						} else if (c.attr === 'FLOW') {
							p.value = c.value * 1000;
						} else {
							// A setting: a pump's speed, a valve's setting. A pipe's is its roughness (rules.c
							// checkvalue() reads LinkSetting, which inithyd() fills from Kc, and converts it
							// only for a PRV, PSV, PBV or FCV) and a GPV's is the INDEX of its curve; neither
							// moves during a run, so each is a number read once (`constX`).
							if (l.type === 'pipe') {
								// input1.c: a Darcy-Weisbach roughness is held in feet, from the millimetres the file states.
								p.constX = model.method === 'dw' ? (l.roughness || 0) * 1000 / (1000 * FT) : l.roughness;
								if (!isFinite(p.constX)) { copyFail = true; nPrem++; return; }
							} else if (l.type === 'valve' && String(l.valveType).toUpperCase() === 'GPV') {
								p.constX = refusalOnly ? 0 : gpvSettingOf(model, l.id);   // the refusal check must not write the file it is part of
								if (p.constX === null) { copyFail = true; nPrem++; return; }
							}
							p.value = c.kind === 'flow' ? c.value * 1000 : c.value;
							// the file states a Darcy-Weisbach roughness in millimetres, the model holds metres
							if (c.kind === 'roughness' && model.method === 'dw') { p.value = c.value * 1000; }
							p.scale = c.kind === 'flow' ? 1000 : 1;
						}
					} else {
						// a node's DEMAND, HEAD, GRADE, LEVEL, PRESSURE, FILLTIME or DRAINTIME
						if (!nodeType[String(c.id)]) { fail = true; return; }
						p.node = String(c.id);
						if (c.attr === 'FILLTIME' || c.attr === 'DRAINTIME') {
							if (nodeType[p.node] === 'junction') { fail = true; return; }   // error 201 in EPANET
							if (!isFinite(c.value)) { fail = true; return; }
							p.value = c.value * 3600;
						} else {
							if (!isFinite(c.value)) { fail = true; return; }
							// A reservoir's level and pressure are its head less its elevation, and EPANET keeps a
							// reservoir's base head in its elevation (input3.c reservdata()): 0, until a head pattern
							// moves the head.
							if (nodeType[p.node] === 'reservoir' && (c.attr === 'LEVEL' || c.attr === 'PRESSURE')) {
								x = (model.nodes || []).filter(function (nn) { return String(nn.id) === p.node; })[0];
								p.baseHead = x ? (typeof x.headBase === 'number' ? x.headBase : x.head) : undefined;
								if (!isFinite(p.baseHead)) { copyFail = true; nPrem++; return; }
							}
							p.value = c.attr === 'DEMAND' ? c.value * 1000 : c.value;
						}
					}
					r.prem.push(p);
					nPrem++;
					state = 'cond';
					return;
				}
				// an action: THEN or ELSE opens its list, AND continues the one in force
				if (c.join === 'THEN') { state = 'then'; } else if (c.join === 'ELSE') { state = 'else'; }
				l = linkOf[c.id];
				if (!l || (l.type === 'pipe' && l.status === 'cv')) { fail = true; return; }   // errors 204 and 207
				a = { link: String(c.id), status: A_NUMBER, setting: null };
				w = String(c.valueText || '');
				s = statusWord(w);
				if (s !== A_NUMBER) { a.status = s; }
				else {
					v = c.value;
					if (!isFinite(v) || !(v >= 0)) { fail = true; return; }          // error 202
					if (l.type === 'valve' && String(l.valveType).toUpperCase() === 'GPV') { fail = true; return; }
					if (l.type === 'pipe') { a.status = v === 0 ? A_CLOSED : A_OPEN; }
					else { a.setting = v; }
				}
				(state === 'else' ? r.els : r.then).push(a);
				if (state !== 'else') { nThen++; }
			});
			// EPANET reads a rule with no premise or no THEN action as a syntax error (201); a premise this loop does
			// not copy (copyFail) is a rule EPANET reads and runs.
			if (fail || !nPrem || !nThen) { bad.push(name); refused.push(name); return; }
			if (copyFail) { bad.push(name); return; }
			rules.push(r);
		});
		return { rules: rules, bad: bad, refused: refused };
	}


	// ---- PUMP ENERGY (slice 6) ---------------------------------------------------------------------
	//
	// input3.c energydata(): the [ENERGY] section as EPANET holds it, from `model.energy` (the shape
	// js/looped-network.js docEnergy() hands both engines: globalEfficiency, globalPrice, globalPattern,
	// demandCharge, and per pump price, pattern, effic (a curve name) with efficCurves[name] = [[m3/s,
	// percent], ...]). It follows what js/lpn-epanet.js WRITES, because that is what EPANET reads: a
	// value only when stated, and a per-pump row only for a pump that went out as a pump (one with a
	// curve; a curveless pump is a pipe there and has no energy). `bad` lists what EPANET refuses to read:
	// error 217 (a negative price, a global efficiency of 0 or less), 213 (a negative demand charge), 205
	// (a pattern the file lacks) and 230 (a curve whose x does not increase).
	function energyConfig(model) {
		var e = model.energy || {}, bad = [], pats = {}, pumps = {}, c, y, curves;
		function has(v) { return !(v === undefined || v === null || v === ''); }
		c = { epump: EPUMP, ecost: 0, epat: null, dcost: 0, per: {}, bad: bad, spGrav: 1 };
		((model.time && model.time.patterns) || []).forEach(function (p) { pats[String(p.id)] = true; });
		(model.links || []).forEach(function (l) { if (l.type === 'pump' && (l.h0 > 0 || l.a > 0 || l.power > 0)) { pumps[String(l.id)] = true; } });
		if (model.hydraulics && typeof model.hydraulics.specificGravity === 'number' && isFinite(model.hydraulics.specificGravity)) {
			c.spGrav = model.hydraulics.specificGravity;
		}
		if (has(e.globalEfficiency)) {
			y = Number(e.globalEfficiency);
			if (!(y > 0)) { bad.push('Global Efficiency'); } else { c.epump = y; }
		}
		if (has(e.globalPrice)) {
			y = Number(e.globalPrice);
			if (!(y >= 0)) { bad.push('Global Price'); } else { c.ecost = y; }
		}
		if (has(e.globalPattern)) {
			if (!pats[String(e.globalPattern)]) { bad.push('Global Pattern'); } else { c.epat = String(e.globalPattern); }
		}
		if (has(e.demandCharge)) {
			y = Number(e.demandCharge);
			if (!(y >= 0)) { bad.push('Demand Charge'); } else { c.dcost = y; }
		}
		function per(id) { return c.per[id] || (c.per[id] = { ecost: 0, epat: null, curve: null }); }
		Object.keys(e.price || {}).forEach(function (id) {
			if (!pumps[id] || !has(e.price[id])) { return; }
			y = Number(e.price[id]);
			if (!(y >= 0)) { bad.push(id); } else { per(id).ecost = y; }
		});
		Object.keys(e.pattern || {}).forEach(function (id) {
			if (!pumps[id] || !has(e.pattern[id])) { return; }
			if (!pats[String(e.pattern[id])]) { bad.push(id); } else { per(id).epat = String(e.pattern[id]); }
		});
		curves = e.efficCurves || {};
		Object.keys(e.effic || {}).forEach(function (id) {
			var nm = e.effic[id], pts = nm ? curves[nm] : null, i, x = [], v = [];
			if (!pumps[id] || !pts || !pts.length) { return; }   // js/lpn-epanet.js writes no EFFIC row
			for (i = 0; i < pts.length; i++) {
				if (!isFinite(pts[i][0]) || !isFinite(pts[i][1])) { return; }
				x.push(pts[i][0] * 1000); v.push(pts[i][1]);       // m3/s to L/s, as the file states it
			}
			for (i = 1; i < x.length; i++) { if (!(x[i] > x[i - 1])) { bad.push(id); return; } }
			per(id).curve = { x: x, y: v };
		});
		return c;
	}

	// hydraul.c getenergy() for one pump: [kW, efficiency as a fraction], or [0, 0] when it is shut.
	// `headFt` gives a node's head in feet, `qCfs` the pump's flow in cfs, `status` and `speed` are its
	// EPANET status code and setting.
	function pumpEnergyNow(cfg, pe, status, speed, qCfs, h1Ft, h2Ft) {
		var q, dh, e, q4eff;
		if (status <= CLOSED) { return [0, 0]; }
		q = Math.abs(qCfs);
		dh = Math.abs(h1Ft - h2Ft);
		e = cfg.epump;
		if (pe && pe.curve) {
			q4eff = q / speed * LPS_PER_CFS;                      // the flow at full speed, in L/s (Ucf[FLOW])
			e = interp(pe.curve.x, pe.curve.y, q4eff);
			e = 100 - ((100 - e) * Math.pow(1 / speed, 0.1));      // Sarbu and Borza pump speed adjustment
		}
		e = e <= 100 ? e : 100;                                   // C's MIN and MAX, which differ from
		e = e >= 1 ? e : 1;                                       // Math.min/max when e is NaN
		e /= 100;
		return [dh * q * cfg.spGrav / 8.814 / e * KW_PER_HP, e];
	}

	// output.c saveenergy() and report.c writeenergy(): the accumulated sums as the report states them,
	// in the shape js/lpn-epanet.js lpnEnergySummary() returns (a fraction, never a percent, for usage and
	// avgEfficiency; kwh and cost over the whole run), with EPANET's own report columns beside them
	// (kwhPerM3 for the "Kw-hr /m3" column, costPerDay for "Cost /day").
	function energySummary(cfg, list, emax, dur) {
		var out = { pumps: [], energyCost: 0, kwh: 0, peakKw: emax, demandCharge: 0, totalCost: 0,
				costPerDay: 0, totalCostPerDay: 0, duration: dur }, hdur = dur / 3600;
		list.forEach(function (pu) {
			var t = pu.hours, row;
			row = {
				id: pu.id,
				onSeconds: t * 3600,
				usage: hdur === 0 ? t : t / hdur,                  // saveenergy(): with no duration it stays hours
				avgKw: t > 0 ? pu.kwh / t : 0,
				peakKw: pu.maxKw,
				avgEfficiency: t > 0 ? pu.eff / t : 0,
				kwh: pu.kwh,
				cost: pu.cost,
				kwhPerM3: t > 0 ? pu.perFlow / t * (1000 / LPS_PER_CFS / 3600) : 0,
				costPerDay: hdur === 0 ? pu.cost * 24 : pu.cost * 24 / hdur
			};
			out.pumps.push(row);
			out.kwh += pu.kwh;
			out.energyCost += pu.cost;
			out.costPerDay += row.costPerDay;
		});
		out.demandCharge = emax * cfg.dcost;
		out.totalCost = out.energyCost + out.demandCharge;
		out.totalCostPerDay = out.costPerDay + out.demandCharge;
		return out;
	}

	// ---- WATER QUALITY (phase 4 of Task 733: Q1 water age, Q2 source trace, Q3 one chemical) -------
	//
	// EPANET runs quality as a SECOND PASS over the hydraulics it saved (js/lpn-epanet.js: closeH(),
	// then openQ()/initQ()/runQ()/nextQ()), and so does this: the hydraulic loop above keeps one record
	// per solve, as savehyd() writes one, and qualityPass() walks them afterwards. A record holds what
	// the hydraulics file holds and in its precision: each link's flow in cfs as a 4-byte float, zero
	// for a link at or below CLOSED, and each junction's demand the same way (output.c savehyd(),
	// readhyd()). Transcribed, function by function, from OWA-EPANET 2.3.5:
	//   quality.c   initqual(), runqual(), nextqual(), flowdirchanged(), avgqual(), findsourcequal(),
	//               sourcequal();
	//   qualroute.c transport(), evalnodeinflow(), findnodequal(), noflowqual(), evalnodeoutflow(),
	//               sortnodes(), selectnonstacknode(), initsegs(), reversesegs(), addseg();
	//   qualreact.c setreactflag(), getucf(), ratecoeffs(), reactpipes(), reacttanks(), piperate(),
	//               pipereact(), tankreact(), bulkrate(), wallrate(), mixtank(), tankmix1() to tankmix4();
	//   input1.c    adjustdata() (the quality step, the tolerance, viscosity and diffusivity, the default
	//               and roughness-correlated coefficients) and convertunits() (a concentration is held
	//               per cubic foot, x 28.317; a coefficient per second);
	//   project.c   buildadjlists(), whose list order decides the node sort and so the answer.
	// Mass balance and the average reaction rates (mass per hour) are not kept: the page shows neither. The
	// per-pipe reaction rate (PipeRateCoeff) is kept, for a chemical, as `linkRates` on each frame.
	var Q_STAGNANT = 0.005 / 448.831,      // cfs (quality.c, 0.005 gpm)
		LPERFT3 = 28.317,                  // L per ft3 (types.h LperFT3)
		Q_BIGNUM = 1e10,                   // types.h BIG
		Q_TINY = 1e-6,                     // types.h TINY
		VISCOS = EC.EPANET_VISCOS_FT2S,    // ft2/s (types.h), the default kinematic viscosity, defined once in PipeHydraulics.lib.js
		DIFFUS = 1.3e-8,                   // ft2/s (types.h), the default diffusivity (chlorine)
		Q_PI = Math.PI,
		MIX1 = 0, MIX2 = 1, FIFO = 2, LIFO = 3,
		SRC_TYPES = ['CONCEN', 'MASS', 'SETPOINT', 'FLOWPACED'],
		MIX_TYPES = ['MIXED', '2COMP', 'FIFO', 'LIFO'];
	function sgn(x) { return x < 0 ? -1 : 1; }   // types.h SGN: SGN(0) is 1
	// input2.c match(): the keyword is matched against the start of the token, ignoring case.
	function keywordOf(token, list) {
		var t = String(token === undefined || token === null ? '' : token).trim().toUpperCase(), i;
		for (i = 0; i < list.length; i++) { if (t.indexOf(list[i]) === 0) { return i; } }
		return -1;
	}

	// What the model asks of the quality pass, as js/lpn-epanet.js writes it to EPANET, and what of it
	// the loop cannot run (`bad`, ids for native-run-quality). `mode` is null for no analysis.
	// EPANET-MSX: the attached file, read against the run's own nodes and links. null when there is none to run;
	// `bad` lists what stops the run, named in the file's words (the line, the code).
	function msxConfig(model) {
		var q = model.quality || {}, nodeId = {}, linkId = {}, r, bad = [];
		if (q.mode !== 'msx' || !model.msx || !model.msx.text || typeof EC.lpnMsxParse !== 'function') { return null; }
		(model.nodes || []).forEach(function (n) { nodeId[String(n.id)] = true; });
		(model.links || []).forEach(function (l) { linkId[String(l.id)] = true; });
		r = EC.lpnMsxParse(model.msx.text, { node: function (id) { return !!nodeId[id]; }, link: function (id) { return !!linkId[id]; } });
		r.errors.forEach(function (e) { bad.push('line ' + e.line + ' (' + e.code + ')'); });
		if (!bad.length && typeof EC.lpnMsxCheck === 'function') {
			var code = EC.lpnMsxCheck(r.spec);
			if (code) { bad.push('expressions (' + code + ')'); }
		}
		return { spec: r.spec, bad: bad };
	}
	function qualityConfig(model) {
		var q = model.quality || {}, bad = [], pats = {}, cfg = { mode: null, bad: bad }, inNode = {};
		(model.nodes || []).forEach(function (n) { inNode[String(n.id)] = n; });
		((model.time && model.time.patterns) || []).forEach(function (p) { pats[String(p.id)] = true; });
		if (q.mode === 'age') { cfg.mode = 'age'; }
		else if (q.mode === 'trace') {
			// The bridge writes no Quality line for a trace on a node out of the run (EPANET would refuse
			// the file), so EPANET runs no analysis and reports a quality of 0 everywhere; the loop does the
			// same (`zero`, `mode` stays null).
			if (!q.traceNode || !inNode[String(q.traceNode)]) { cfg.zero = !!q.traceNode; return cfg; }
			cfg.mode = 'trace'; cfg.traceNode = String(q.traceNode);
		} else if (q.mode === 'chemical') { cfg.mode = 'chemical'; }
		else { return cfg; }
		(model.nodes || []).forEach(function (n) {
			var s = n.source, m = n.mixing;
			if (cfg.mode === 'chemical' && s && typeof s.quality === 'number' && isFinite(s.quality)) {
				if (keywordOf(s.type || 'CONCEN', SRC_TYPES) < 0) { bad.push(String(n.id)); }          // input3.c error 213
				if (s.pattern && !pats[String(s.pattern)]) { bad.push(String(n.id)); }                  // error 205
			}
			if (n.type === 'tank' && m && m.model && keywordOf(m.model, MIX_TYPES) < 0) { bad.push(String(n.id)); }   // error 213
		});
		return cfg;
	}

	// Build the pass's network in EPANET's own indexing: junctions, then reservoirs, then tanks (the
	// order the bridge writes [JUNCTIONS], [RESERVOIRS], [TANKS]), and links as [PIPES] (a pump with no
	// curve among them, the bridge's 0.01 m by 1000 mm pipe), [PUMPS], [VALVES]. 1-based, as in C.
	function qualityNet(model) {
		var nodes = [null], links = [null], ix = {}, method = model.method || 'hw';
		['junction', 'reservoir', 'tank'].forEach(function (ty) {
			model.nodes.forEach(function (n) {
				var t = n.type === 'junction' || n.type === 'reservoir' || n.type === 'tank' ? n.type : 'junction';
				// A tank with no area is a reservoir to EPANET's quality code (Tank[].A = 0), in its place among the tanks.
				if (t === ty) { ix[String(n.id)] = nodes.length; nodes.push(n.type === 'tank' && !tankHasArea(n) ? Object.assign({}, n, { type: 'reservoir' }) : n); }
			});
		});
		['pipe', 'pump', 'valve'].forEach(function (ty) {
			model.links.forEach(function (l, k) {
				var asPipe = l.type === 'pump' && !(l.h0 > 0 || l.a > 0 || l.power > 0), t = asPipe ? 'pipe' : l.type === 'pump' || l.type === 'valve' ? l.type : 'pipe';
				if (t !== ty) { return; }
				links.push({
					k: k, l: l, id: l.id, n1: ix[String(l.from)], n2: ix[String(l.to)],
					// types.h LinkType: CVPIPE (0) and PIPE (1) are "<= PIPE"; only a PIPE reacts or ages.
					type: t === 'pipe' ? (l.type === 'pipe' && l.status === 'cv' ? 'cv' : 'pipe') : t,
					len: asPipe ? 0.01 / FT : (l.length || 0) / FT,                 // ft
					diam: asPipe ? 1 / FT : (l.diameter || 0) / FT,                // ft
					kc: asPipe ? (method === 'dw' ? 0.0000015 / 1000 / FT : method === 'manning' ? 0.008 : 150)
						: (method === 'dw' ? (l.roughness || 0) / FT : l.roughness)
				});
			});
		});
		return { nodes: nodes, links: links, ix: ix, nj: nodes.filter(function (n) { return n && n.type !== 'reservoir' && n.type !== 'tank'; }).length };
	}

	// One saved hydraulic solution (output.c savehyd()): link flows and junction demands in cfs as
	// 4-byte floats, a link at or below CLOSED saved with no flow. Keyed by the model's own link order.
	function hydRecord(model, cur, res, ls, t, withHyd) {
		var q = new Array(model.links.length), closed = new Array(model.links.length), d = {}, exp = model.emitterExponent || 0.5;
		model.links.forEach(function (l, k) {
			closed[k] = ls[k].s <= CLOSED;
			q[k] = closed[k] ? 0 : Math.fround((res.flows[l.id] || 0) * 1000 / LPS_PER_CFS);
		});
		cur.forEach(function (n) {
			var x;
			if (n.type !== 'junction' && n.type !== undefined) { return; }
			x = n.demand || 0;
			if (res.demands && res.demands[String(n.id)] !== undefined) { d[String(n.id)] = Math.fround(res.demands[String(n.id)] * 1000 / LPS_PER_CFS); return; }   // pressure-driven: what was delivered, emitter included
			// hydraul.c: a junction's NodeDemand is its demand plus what its emitter discharges.
			x += EC.lpnEmitterFlow(n.emitter, (res.heads[n.id] || 0) - (n.elev || 0), exp);
			d[String(n.id)] = Math.fround(x * 1000 / LPS_PER_CFS);
		});
		if (withHyd) {
			// What EPANET-MSX reads from the hydraulics file (output.c savehyd()): every node's head (ft), every link's flow (none
			// in a link at or below CLOSED), as 4-byte floats; and the net inflow of each reservoir and tank, its node demand, a
			// closed link's leak included.
			var h = {}, dn = {}, qr = new Array(model.links.length), net = {};
			model.links.forEach(function (l, k) {
				var f = res.leakFlows && typeof res.leakFlows[l.id] === 'number' ? res.leakFlows[l.id] : (res.flows[l.id] || 0);
				qr[k] = f * 1000 / LPS_PER_CFS;
				if (l.to !== undefined) { net[String(l.to)] = (net[String(l.to)] || 0) + qr[k]; }
				if (l.from !== undefined) { net[String(l.from)] = (net[String(l.from)] || 0) - qr[k]; }
				qr[k] = closed[k] ? 0 : Math.fround(qr[k]);   // savehyd(): a link at or below CLOSED is saved with no flow
			});
			model.nodes.forEach(function (n) {
				h[String(n.id)] = Math.fround((res.heads[n.id] || 0) / FT);
				if (n.type === 'reservoir' || n.type === 'tank') { dn[String(n.id)] = Math.fround(net[String(n.id)] || 0); }
			});
			return { t: t, q: qr, closed: closed, d: d, h: h, dn: dn };
		}
		return { t: t, q: q, closed: closed, d: d };
	}

	// The quality pass. `recs` are the hydraulic records in time order (each step is the gap to the
	// next, the last 0); `frames` gain `qualities` and `linkQualities` at the times they are report
	// times, in the bridge's units (seconds of age, percent, the chemical's own unit). `tanks` are the
	// hydraulic loop's tank states (EPANET's Tank[], ft3): V0 at the start, and `vEnd`, the volume the
	// hydraulic run ended at, which is what tank->V still holds when EPANET's separate quality pass
	// asks whether a FIFO or LIFO tank is full.
	function* qualityPassSteps(model, cfg, recs, frames, tanks, times, byPat, hydStep) {
		var net = qualityNet(model), nodes = net.nodes, links = net.links, N = nodes.length - 1, L = links.length - 1,
			q = model.quality || {}, re = model.reactions || {}, hyd = model.hydraulics || {},
			CHEM = cfg.mode === 'chemical', AGE = cfg.mode === 'age', TRACE = cfg.mode === 'trace',
			ucfQ = CHEM ? 1 / LPERFT3 : 1,                                    // input1.c Ucf[QUALITY]
			ucfElev = FT,                                                     // an SI file: Ucf[ELEV] is MperFT
			patStep = times.patternStep > 0 ? times.patternStep : 3600, patStart = times.patternStart > 0 ? times.patternStart : 0,
			dur = times.duration > 0 ? times.duration : 0,
			qstep, ctol, viscos, diffus, sc, bulkOrder, wallOrder, tankOrder, kbulk, kwall, climit, rfactor, bucf, tucf,
			mb = { initial: 0, inflow: 0, outflow: 0, reacted: 0, final: 0, segCount: 0 },
			nodeQual = new Array(N + 1), sourceQual = 0, flowDir = new Array(L + 1), rc = new Array(L + 1), pipeRate = new Array(L + 1).fill(0),
			first = [], last = [], adj = [], sorted = new Array(N + 1), reactflag,
			tk = [], tankOfNode = {}, srcOf = new Array(N + 1), kb = new Array(L + 1), kw = new Array(L + 1),
			cur = null, i, j, k, n, r, frameAt = {}, traceIx = cfg.traceNode ? net.ix[cfg.traceNode] : 0, qtime;
		function num(v, dflt) { return typeof v === 'number' && isFinite(v) ? v : dflt; }

		// ---- input1.c adjustdata() and convertunits(), as the bridge's LPS file states them ----
		qstep = times.qualityStep > 0 ? times.qualityStep : Math.floor(hydStep / 10);
		qstep = Math.min(qstep, hydStep);
		ctol = CHEM && typeof q.tolerance === 'number' && isFinite(q.tolerance) ? q.tolerance : 0.01;   // AGETOL, CHEMTOL
		ctol /= ucfQ;
		viscos = hyd.viscosity !== undefined ? Number(hyd.viscosity) : null;
		viscos = viscos === null ? VISCOS : viscos > 1e-3 ? viscos * VISCOS : viscos / (FT * FT);
		diffus = CHEM && typeof q.diffusivity === 'number' && isFinite(q.diffusivity) ? q.diffusivity : null;
		diffus = diffus === null ? DIFFUS : diffus > 1e-4 ? diffus * DIFFUS : diffus / (FT * FT);
		sc = diffus > 0 ? viscos / diffus : 0;
		// [REACTIONS] goes out for a chemical only (js/lpn-epanet.js), so an age or a trace has EPANET's defaults.
		if (!CHEM) { re = {}; }
		bulkOrder = num(re.orderBulk, 1); tankOrder = num(re.orderTank, 1);
		wallOrder = num(re.orderWall, 1); wallOrder = wallOrder === 0 ? 0 : 1;        // input3.c: 0 or 1, anything else 1
		kbulk = num(re.globalBulk, 0) / SEC_PER_DAY; kwall = num(re.globalWall, 0) / SEC_PER_DAY;
		climit = num(re.limitingPotential, 0) / ucfQ;
		rfactor = num(re.roughnessCorrelation, 0);
		function getucf(order) { if (order < 0) { order = 0; } return order === 1 ? 1 : 1 / Math.pow(LPERFT3, order - 1); }
		bucf = getucf(bulkOrder); tucf = getucf(tankOrder);
		for (k = 1; k <= L; k++) {
			r = links[k];
			kb[k] = 0; kw[k] = 0;
			if (r.type !== 'pipe' && r.type !== 'cv') { continue; }               // pumpdata()/valvedata(): 0
			// A per-pipe row goes out for a real pipe only (js/lpn-epanet.js), never for a curveless pump.
			kb[k] = r.l.type === 'pipe' && re.bulk && num(re.bulk[r.id], null) !== null ? re.bulk[r.id] / SEC_PER_DAY : kbulk;
			if (r.l.type === 'pipe' && re.wall && num(re.wall[r.id], null) !== null) { kw[k] = re.wall[r.id] / SEC_PER_DAY; }
			else if (rfactor === 0) { kw[k] = kwall; }
			else if (r.kc > 0 && r.diam > 0) {
				var m = model.method || 'hw';
				if (m === 'hw') { kw[k] = rfactor / r.kc; }
				if (m === 'dw') { kw[k] = rfactor / Math.abs(Math.log(r.kc / r.diam)); }
				if (m === 'manning') { kw[k] = rfactor * r.kc; }
				kw[k] /= SEC_PER_DAY;
			}
		}
		// The tanks: EPANET's Tank[] holds reservoirs too (A = 0, no segments).
		for (n = 1; n <= N; n++) {
			var nd = nodes[n];
			if (nd.type === 'reservoir' || nd.type === 'tank') {
				var ts = nd.type === 'tank' ? tanks.filter(function (x) { return x.id === nd.id; })[0] : null, mx = nd.mixing || {}, mm, v1;
				mm = nd.type === 'tank' && mx.model ? keywordOf(mx.model, MIX_TYPES) : MIX1;
				// input3.c mixingdata(): the fraction is read for 2COMP only, and 0 is taken as 1.
				v1 = mm === MIX2 && typeof mx.fraction === 'number' && isFinite(mx.fraction) ? mx.fraction : 1;
				if (v1 === 0) { v1 = 1; }
				tk.push({ node: n, A: ts ? 1 : 0, V0: ts ? ts.V0 : 0, Vmax: ts ? ts.Vmax : 0, V: ts ? ts.vEnd : 0,
					mix: mm, v1frac: v1, C: 0, chain: L + tk.length + 1,
					kb: nd.type === 'tank' && re.tank && num(re.tank[nd.id], null) !== null ? re.tank[nd.id] / SEC_PER_DAY : kbulk });
				tankOfNode[n] = tk[tk.length - 1];
			}
			srcOf[n] = null;
			if (CHEM && nd.source && typeof nd.source.quality === 'number' && isFinite(nd.source.quality)) {
				srcOf[n] = { c0: nd.source.quality, type: keywordOf(nd.source.type || 'CONCEN', SRC_TYPES), pat: nd.source.pattern ? byPat[String(nd.source.pattern)] : null };
			}
		}
		// project.c buildadjlists(): each link is pushed on the FRONT of both end nodes' lists.
		for (n = 0; n <= N; n++) { adj[n] = []; }
		for (k = 1; k <= L; k++) {
			adj[links[k].n1].unshift({ node: links[k].n2, link: k });
			adj[links[k].n2].unshift({ node: links[k].n1, link: k });
		}
		frames.forEach(function (f) { frameAt[f.t] = f; });

		// ---- segments (qualroute.c addseg(), reversesegs()) ----
		function addseg(c, v, cc) {
			var s = { v: v, c: cc, prev: null };
			if (!first[c]) { first[c] = s; }
			if (last[c]) { last[c].prev = s; }
			last[c] = s;
			mb.segCount++;
		}
		function reversesegs(c) {
			var s = first[c], ns, ps = null;
			first[c] = last[c]; last[c] = s;
			while (s) { ns = s.prev; s.prev = ps; ps = s; s = ns; }
		}
		function linkflow(k2) { var x = links[k2]; return cur.closed[x.k] ? 0 : cur.q[x.k]; }
		function linkvol(k2) { return 0.785398 * links[k2].len * links[k2].diam * links[k2].diam; }

		// ---- quality.c initqual() ----
		for (n = 1; n <= N; n++) {
			nodeQual[n] = TRACE ? 0 : (CHEM ? num(nodes[n].initQuality, 0) / ucfQ : 0);   // [QUALITY] goes out for a chemical only
		}
		tk.forEach(function (t) { t.C = nodeQual[t.node]; });
		if (TRACE) { nodeQual[traceIx] = 100; }
		// qualreact.c setreactflag()
		if (TRACE) { reactflag = false; }
		else if (AGE) { reactflag = true; }
		else {
			reactflag = false;
			for (k = 1; k <= L; k++) { if ((links[k].type === 'pipe' || links[k].type === 'cv') && (kb[k] !== 0 || kw[k] !== 0)) { reactflag = true; } }
			tk.forEach(function (t) { if (t.kb !== 0) { reactflag = true; } });
		}
		// qualroute.c initsegs()
		for (k = 1; k <= L; k++) {
			first[k] = null; last[k] = null;
			if (links[k].type === 'pipe') { addseg(k, linkvol(k), nodeQual[links[k].n2]); }
		}
		tk.forEach(function (t) {
			var c0, v, v1;
			first[t.chain] = null; last[t.chain] = null;
			if (t.A === 0) { return; }
			c0 = CHEM ? num(nodes[t.node].initQuality, 0) / ucfQ : 0;              // Node C0, not NodeQual
			v = t.V0;
			addseg(t.chain, v, c0);
			if (t.mix === MIX2) {
				v1 = Math.max(0, v - t.v1frac * t.Vmax);
				first[t.chain].v = v1;
				addseg(t.chain, v - v1, c0);
			}
		});
		for (k = 1; k <= L; k++) { flowDir[k] = 0; rc[k] = 0; pipeRate[k] = 0; }
		// quality.c findstoredmass(): the mass in every pipe and every tank (a reservoir holds none)
		function storedMass() {
			var tot = 0, s2, k3;
			for (k3 = 1; k3 <= L; k3++) { for (s2 = first[k3]; s2; s2 = s2.prev) { tot += s2.c * s2.v; } }
			tk.forEach(function (t) { if (t.A !== 0) { for (s2 = first[t.chain]; s2; s2 = s2.prev) { tot += s2.c * s2.v; } } });
			return tot;
		}
		mb.initial = storedMass(); mb.segCount = 0;

		// ---- qualreact.c ----
		function piperate(k2) {
			var r2 = links[k2], d = r2.diam, a, u, qq, kf, kk, y, re2, sh;
			if (sc === 0) {
				if (wallOrder === 0) { return Q_BIGNUM; }
				return kw[k2] * (4 / d) / ucfElev;
			}
			qq = linkflow(k2);
			a = Q_PI * d * d / 4;
			u = Math.abs(qq) / a;
			re2 = u * d / viscos;
			if (re2 < 1) { sh = 2; }
			else if (re2 >= 2300) { sh = 0.0149 * Math.pow(re2, 0.88) * Math.pow(sc, 0.333); }
			else {
				y = d / r2.len * re2 * sc;
				sh = 3.65 + 0.0668 * y / (1 + 0.04 * Math.pow(y, 0.667));
			}
			kf = sh * diffus / d;
			if (wallOrder === 0) { return kf; }
			kk = kw[k2] / ucfElev;
			return (4 / d) * kk * kf / (kf + Math.abs(kk));
		}
		function ratecoeffs() {
			// qualreact.c ratecoeffs() also zeroes qual->PipeRateCoeff, the reaction rate a report reads.
			for (var k2 = 1; k2 <= L; k2++) { rc[k2] = kw[k2] !== 0 ? piperate(k2) : 0; pipeRate[k2] = 0; }
		}
		function bulkrate(c, kk, order) {
			var c1;
			if (order === 0) { c = 1; }
			else if (order < 0) {
				c1 = climit + sgn(kk) * c;
				if (Math.abs(c1) < Q_TINY) { c1 = sgn(c1) * Q_TINY; }
				c = c / c1;
			} else {
				c1 = climit === 0 ? c : Math.max(0, sgn(kk) * (climit - c));
				if (order === 1) { c = c1; }
				else if (order === 2) { c = c1 * c; }
				else { c = c1 * Math.pow(Math.max(0, c), order - 1); }
			}
			if (c < 0) { c = 0; }
			return kk * c;
		}
		function wallrate(c, d, kk, kf) {
			if (kk === 0 || d === 0) { return 0; }
			if (wallOrder === 0) {
				kf = sgn(kk) * c * kf;
				kk = kk * ucfElev * ucfElev;
				if (Math.abs(kf) < Math.abs(kk)) { kk = kf; }
				return kk * 4 / d;
			}
			return c * kf;
		}
		function pipereact(k2, c, dt) {
			var cnew;
			if (AGE) { cnew = c + dt / 3600; return Math.max(0, cnew); }
			cnew = c + bulkrate(c, kb[k2], bulkOrder) * bucf * dt + wallrate(c, links[k2].diam, kw[k2], rc[k2]) * dt;
			return Math.max(0, cnew);
		}
		function tankreact(c, kk, dt) {
			var dc = AGE ? dt / 3600 : bulkrate(c, kk, tankOrder) * tucf * dt;
			return Math.max(0, c + dc);
		}
		function reactpipes(dt) {
			var k2, s, cn, rsum, vsum;
			for (k2 = 1; k2 <= L; k2++) {
				if (links[k2].type !== 'pipe') { continue; }
				rsum = 0; vsum = 0;
				for (s = first[k2]; s; s = s.prev) {
					cn = pipereact(k2, s.c, dt);
					mb.reacted += (s.c - cn) * s.v;
					// qualreact.c reactpipes(): the volume-weighted mean of |c_new - c_old| over the segments
					// in the pipe, per second of the step, scaled to a day (a chemical only).
					rsum += Math.abs(cn - s.c) * s.v; vsum += s.v;
					s.c = cn;
				}
				pipeRate[k2] = CHEM && vsum > 0 ? rsum / vsum / dt * 86400 : 0;
			}
		}
		function reacttanks(dt) {
			tk.forEach(function (t) {
				if (t.A === 0) { return; }
				for (var s = first[t.chain]; s; s = s.prev) { var c0 = s.c; s.c = tankreact(s.c, t.kb, dt); mb.reacted += (c0 - s.c) * s.v; }
			});
		}
		// tankmix1(): complete mixing
		function tankmix1(t, vin, win, vnet) {
			var s = first[t.chain], vnew;
			if (!s) { return; }
			vnew = s.v + vin;
			if (vnew > 0) { s.c = (s.c * s.v + win) / vnew; }
			s.v += vnet;
			s.v = Math.max(0, s.v);
			t.C = s.c;
			if (s.v > t.Vmax) { mb.outflow += (s.v - t.Vmax) * t.C; s.v = t.Vmax; }
		}
		// tankmix2(): two compartments
		function tankmix2(t, vin, win, vnet) {
			var mz = last[t.chain], sz = first[t.chain], vt = 0, vmz, vsz;
			if (!mz || !sz) { return; }
			vmz = t.v1frac * t.Vmax;
			if (vnet > 0) {
				vt = Math.max(0, mz.v + vnet - vmz);
				if (vin > 0) { mz.c = (mz.c * mz.v + win) / (mz.v + vin); }
				if (vt > 0) { sz.c = (sz.c * sz.v + mz.c * vt) / (sz.v + vt); }
			} else if (vnet < 0) {
				if (sz.v > 0) { vt = Math.min(sz.v, -vnet); }
				if (vin + vt > 0) { mz.c = (mz.c * mz.v + win + sz.c * vt) / (mz.v + vin + vt); }
			}
			if (vt > 0) {
				if (vnet > 0) {
					mz.v = vmz;
					sz.v += vt;
					vsz = t.Vmax - vmz;
					if (sz.v > vsz) { mb.outflow += (sz.v - vsz) * sz.c; sz.v = vsz; }
				} else {
					sz.v = Math.max(0, sz.v - vt);
					mz.v = vmz + vt + vnet;
				}
			} else {
				mz.v += vnet;
				mz.v = Math.min(mz.v, vmz);
				mz.v = Math.max(0, mz.v);
				if (vmz - mz.v > 0) { sz.v = 0; }
			}
			t.C = mz.c;
		}
		// tankmix3(): first in, first out
		function tankmix3(t, vin, win, vnet) {
			var c = t.chain, vout, vseg, cin, vsum = 0, wsum = 0, s;
			if (!last[c] || !first[c]) { return; }
			if (vin > 0) {
				cin = win / vin;
				s = last[c];
				if (Math.abs(s.c - cin) < ctol) { s.v += vin; } else { addseg(c, vin, cin); }
			}
			vout = vin - vnet;
			if (t.V >= t.Vmax && vnet > 0) { vout = vin; }
			while (vout > 0) {
				s = first[c];
				if (!s) { break; }
				vseg = Math.min(s.v, vout);
				if (s === last[c]) { vseg = vout; }
				vsum += vseg; wsum += s.c * vseg;
				vout -= vseg;
				if (vout >= 0 && vseg >= s.v) { if (s.prev) { first[c] = s.prev; } }
				else { s.v -= vseg; }
			}
			if (vsum > 0) { t.C = wsum / vsum; }
			else if (!first[c]) { t.C = 0; }
			else { t.C = first[c].c; }
			if (t.V >= t.Vmax && vnet > 0) { mb.outflow += vnet * t.C; }
		}
		// tankmix4(): last in, first out
		function tankmix4(t, vin, win, vnet) {
			var c = t.chain, cin, vsum, wsum, vseg, s;
			if (!last[c] || !first[c]) { return; }
			cin = vin > 0 ? win / vin : 0;
			t.C = last[c].c;
			s = last[c];
			if (vnet > 0) {
				if (Math.abs(s.c - cin) < ctol) { s.v += vnet; } else { addseg(c, vnet, cin); }
				t.C = last[c].c;
				if (t.V >= t.Vmax) {
					wsum = 0;
					while (vnet > 0) {
						s = first[c];
						if (!s) { break; }
						vseg = Math.min(s.v, vnet);
						if (s === last[c]) { vseg = vnet; }
						wsum += s.c * vseg;
						vnet -= vseg;
						if (vnet >= 0 && vseg >= s.v) { if (s.prev) { first[c] = s.prev; } }
						else { s.v -= vseg; }
					}
					mb.outflow += wsum;
				}
			} else if (vnet < 0) {
				vsum = 0; wsum = 0; vnet = -vnet;
				reversesegs(c);
				while (vnet > 0) {
					s = first[c];
					if (!s) { break; }
					vseg = Math.min(s.v, vnet);
					if (s === last[c]) { vseg = vnet; }
					vsum += vseg; wsum += s.c * vseg;
					vnet -= vseg;
					if (vnet >= 0 && vseg >= s.v) { if (s.prev) { first[c] = s.prev; } }
					else { s.v -= vseg; }
				}
				reversesegs(c);
				t.C = (wsum + win) / (vsum + vin);
			}
		}
		function mixtank(n2, vin, win, vout) {
			var t = tankOfNode[n2], vnet = vin - vout;
			if (t.mix === MIX1) { tankmix1(t, vin, win, vnet); }
			else if (t.mix === MIX2) { tankmix2(t, vin, win, vnet); }
			else if (t.mix === FIFO) { tankmix3(t, vin, win, vnet); }
			else { tankmix4(t, vin, win, vnet); }
			return t.C;
		}

		// ---- quality.c sourcequal(), findsourcequal() ----
		function sourcequal(src) {
			var c = src.c0;
			if (src.type === 1) { c /= 60; } else { c /= ucfQ; }                  // MASS per minute; a concentration per ft3
			if (!src.pat) { return c; }
			return c * EC.lpnPatternValue(src.pat, qtime, patStep, patStart);
		}
		function findsourcequal(n2, volout, tstep) {
			var src = srcOf[n2], c;
			if (!CHEM || !src) { return 0; }
			if (src.c0 === 0) { return 0; }
			if (volout / tstep <= Q_STAGNANT) { return 0; }
			c = sourcequal(src);
			switch (src.type) {
			case 0:                                                               // CONCEN
				if (nodes[n2].type !== 'reservoir' && nodes[n2].type !== 'tank') {
					var dn = cur.d[String(nodes[n2].id)] || 0;
					c = dn < 0 ? -c * dn * tstep / volout : 0;
				}
				break;
			case 1: c = c * tstep / volout; break;                               // MASS
			case 2: c = Math.max(c - nodeQual[n2], 0); break;                    // SETPOINT
			default: break;                                                       // FLOWPACED
			}
			return c;
		}

		// ---- qualroute.c ----
		function isJunction(n2) { return nodes[n2].type !== 'reservoir' && nodes[n2].type !== 'tank'; }
		function noflowqual(n2) {
			var c = 0, kount = 0;
			adj[n2].forEach(function (a) {
				var k2 = a.link, dir = flowDir[k2], inflow;
				if (links[k2].n2 === n2 && dir >= 0) { inflow = true; }
				else if (links[k2].n1 === n2 && dir < 0) { inflow = true; }
				else { inflow = false; }
				if (inflow && first[k2]) { c += first[k2].c; kount++; }
				else if (!inflow && last[k2]) { c += last[k2].c; kount++; }
			});
			return kount > 0 ? c / kount : c;
		}
		function findnodequal(n2, volin, massin, volout, tstep) {
			var ty = nodes[n2].type;
			if (isJunction(n2)) {
				volin -= Math.min(0, cur.d[String(nodes[n2].id)] || 0) * tstep;
				if (volin > 0) { nodeQual[n2] = massin / volin; }
				else if (reactflag) { nodeQual[n2] = noflowqual(n2); }
			} else if (ty === 'tank') {
				nodeQual[n2] = mixtank(n2, volin, massin, volout);
			}
			sourceQual = 0;
			if (TRACE) {
				if (n2 === traceIx) {
					sourceQual = ty === 'reservoir' ? 100 : Math.max(100 - nodeQual[n2], 0);
					nodeQual[n2] = 100;
				}
				return nodeQual[n2];
			}
			sourceQual = findsourcequal(n2, volout, tstep);
			if (sourceQual === 0) { return nodeQual[n2]; }
			if (isJunction(n2)) { nodeQual[n2] += sourceQual; return nodeQual[n2]; }
			if (ty === 'tank') { return nodeQual[n2] + sourceQual; }
			nodeQual[n2] = sourceQual;                                             // a reservoir
			return sourceQual;
		}
		function evalnodeinflow(k2, tstep, acc) {
			var v = Math.abs(linkflow(k2)) * tstep, s, vseg;
			while (v > 0) {
				s = first[k2];
				if (!s) { break; }
				vseg = Math.min(s.v, v);
				acc.volin += vseg;
				acc.massin += vseg * s.c;
				v -= vseg;
				if (v >= 0 && vseg >= s.v) {
					first[k2] = s.prev;
					if (!first[k2]) { last[k2] = null; }
					mb.segCount--;
				} else { s.v -= vseg; }
			}
		}
		function evalnodeoutflow(k2, c, tstep) {
			var v = Math.abs(linkflow(k2)) * tstep, s;
			if (v === 0) { return; }
			s = last[k2];
			if (s && Math.abs(s.c - c) < ctol) {
				s.c = (s.c * s.v + c * v) / (s.v + v);
				s.v += v;
			} else { addseg(k2, v, c); }
		}
		function transport(tstep) {
			var jj, n2, acc, volout, nodequal;
			if (reactflag) { reactpipes(tstep); reacttanks(tstep); }
			for (jj = 1; jj <= N; jj++) {
				n2 = sorted[jj];
				acc = { volin: 0, massin: 0 };
				volout = 0;
				adj[n2].forEach(function (a) {
					var k2 = a.link, m2 = flowDir[k2] < 0 ? links[k2].n1 : links[k2].n2;
					if (m2 === n2) { evalnodeinflow(k2, tstep, acc); }
					else { volout += Math.abs(linkflow(k2)); }
				});
				if (isJunction(n2)) { volout += Math.max(0, cur.d[String(nodes[n2].id)] || 0); }
				volout *= tstep;
				nodequal = findnodequal(n2, acc.volin, acc.massin, volout, tstep);
				adj[n2].forEach(function (a) {
					var k2 = a.link, m2 = flowDir[k2] < 0 ? links[k2].n2 : links[k2].n1;
					if (m2 === n2) { evalnodeoutflow(k2, nodequal, tstep); }
				});
				// qualroute.c updatemassbalance(): what a node takes out of the network and puts into it this step
				if (isJunction(n2)) { mb.outflow += Math.max(0, cur.d[String(nodes[n2].id)] || 0) * tstep * nodeQual[n2]; mb.inflow += sourceQual * volout; }
				else if (nodes[n2].type === 'reservoir') { mb.outflow += acc.massin; mb.inflow += (sourceQual > 0 ? sourceQual : nodeQual[n2]) * volout; }
				else { mb.inflow += sourceQual * volout; }
			}
		}
		function selectnonstacknode(numsorted, indegree) {
			var ii, m2, aa;
			for (ii = numsorted; ii > 0; ii--) {
				m2 = sorted[ii];
				for (aa = 0; aa < adj[m2].length; aa++) { if (indegree[adj[m2][aa].node] > 0) { return adj[m2][aa].node; } }
			}
			for (ii = 1; ii <= N; ii++) { if (indegree[ii] > 0) { return ii; } }
			return 0;
		}
		function sortnodes() {
			var indegree = new Array(N + 1).fill(0), stack = new Array(N + 1).fill(0), stacksize = 0, numsorted = 0, k2, n2, ii, jj, aa, a;
			for (k2 = 1; k2 <= L; k2++) {
				if (flowDir[k2] > 0) { n2 = links[k2].n2; } else if (flowDir[k2] < 0) { n2 = links[k2].n1; } else { continue; }
				indegree[n2]++;
			}
			for (ii = 1; ii <= N; ii++) { if (indegree[ii] === 0) { stacksize++; stack[stacksize] = ii; } }
			while (numsorted < N) {
				if (stacksize === 0) {
					jj = selectnonstacknode(numsorted, indegree);
					if (jj === 0) { break; }
					indegree[jj] = 0;
					stacksize++; stack[stacksize] = jj;
				}
				ii = stack[stacksize];
				stacksize--;
				numsorted++;
				sorted[numsorted] = ii;
				for (aa = 0; aa < adj[ii].length; aa++) {
					a = adj[ii][aa]; k2 = a.link;
					if (flowDir[k2] === 0) { continue; }
					n2 = flowDir[k2] < 0 ? links[k2].n1 : links[k2].n2;
					if (n2 !== ii && indegree[n2] > 0) {
						indegree[n2]--;
						if (indegree[n2] === 0) { stacksize++; stack[stacksize] = n2; }
					}
				}
			}
			return numsorted < N ? 120 : 0;
		}
		function flowdirchanged() {
			var result = false, k2, olddir, newdir, qq;
			for (k2 = 1; k2 <= L; k2++) {
				olddir = flowDir[k2];
				qq = linkflow(k2);
				newdir = sgn(qq);
				if (Math.abs(qq) < Q_STAGNANT) { newdir = 0; }
				if (newdir * olddir < 0) { reversesegs(k2); }
				if (newdir !== olddir) { result = true; }
				flowDir[k2] = newdir;
			}
			return result;
		}
		// quality.c avgqual()
		function avgqual(k2) {
			var vsum = 0, msum = 0, s;
			for (s = first[k2]; s; s = s.prev) { vsum += s.v; msum += s.c * s.v; }
			if (vsum > 0) { return msum / vsum; }
			return (nodeQual[links[k2].n1] + nodeQual[links[k2].n2]) / 2;
		}
		function report(t) {
			var f = frameAt[t], scale = AGE ? 3600 : ucfQ, n2, k2;
			if (!f) { return; }
			f.qualities = {}; f.linkQualities = {};
			for (n2 = 1; n2 <= N; n2++) { f.qualities[nodes[n2].id] = nodeQual[n2] * scale; }
			for (k2 = 1; k2 <= L; k2++) { f.linkQualities[links[k2].id] = avgqual(k2) * scale; }
			// output.c linkoutput(REACTRATE): PipeRateCoeff x Ucf[LINKQUAL], mass/L/day, for a pipe only.
			if (CHEM) {
				f.linkRates = {};
				for (k2 = 1; k2 <= L; k2++) { if (links[k2].type === 'pipe') { f.linkRates[links[k2].id] = pipeRate[k2] * ucfQ; } }
			}
		}

		// ---- quality.c runqual() / nextqual(), over the saved hydraulics ----
		qtime = 0;
		for (r = 0; r < recs.length; r++) {
			yield { phase: 'quality', done: r, of: recs.length };
			cur = recs[r];
			var hstep = r + 1 < recs.length ? recs[r + 1].t - cur.t : 0, htime, err;
			report(cur.t);                                                        // runQ(): the value at t
			if (qtime < dur) {
				if (reactflag && !AGE) { ratecoeffs(); }
				if (flowdirchanged()) {
					err = sortnodes();
					if (err) { return { ok: false, issues: [{ code: 'native-run-quality-sort', ids: [], t: cur.t }] }; }
				}
			}
			htime = cur.t + hstep;
			if (!(htime <= dur) || hstep <= 0) { break; }
			var qt = 0, dt;
			while (qt < hstep) {
				dt = Math.min(qstep, hstep - qt);
				qt += dt;
				transport(dt);
			}
			qtime += hstep;
		}
		// quality.c evalmassbalance()
		mb.final = storedMass();
		return { ok: true, massBalance: mb };
	}

	/**
	 * The quality pass alone, over hydraulics handed in rather than solved: `recs` are records in the
	 * shape the loop keeps (`{t, q, closed, d}`: flows by the model's link order and junction demands by
	 * id, both in cfs) and `vEnd` maps a tank's id to the volume (ft3) its hydraulic run ended at. For
	 * a harness that hands it EPANET's own saved hydraulics, so the transcription of the quality code
	 * is held to EPANET apart from any difference between the two hydraulic solutions. Returns
	 * `{ok, frames}`, one frame per report time carrying `qualities` and `linkQualities`.
	 */
	// Run a stepper to its end at once.
	function drive(g) {
		var r;
		do { r = g.next(); } while (!r.done);
		return r.value;
	}
	EC.lpnNativeRun = function (model, options) { return drive(EC.lpnNativeRunSteps(model, options)); };
	EC.lpnNativeQualityOver = function (model, recs, vEnd) {
		var times = Object.assign({}, EC.lpnTimesDefaults(), (model.time && model.time.times) || {}),
			dur = times.duration > 0 ? times.duration : 0, repStep = times.reportStep > 0 ? times.reportStep : 3600,
			cfg = qualityConfig(model), tanks = [], byPat = {}, frames = [], res;
		if (!cfg.mode || cfg.bad.length) { return { ok: false, issues: [{ code: 'native-run-quality', ids: cfg.bad }] }; }
		((model.time && model.time.patterns) || []).forEach(function (p) { byPat[String(p.id)] = p; });
		model.nodes.forEach(function (n) {
			var tk;
			if (!tankHasArea(n)) { return; }
			tk = tankState(n); tk.V0 = tk.V; tk.vEnd = vEnd && vEnd[n.id] !== undefined ? vEnd[n.id] : tk.V;
			tanks.push(tk);
		});
		recs.forEach(function (r) {
			if (r.t >= times.reportStart && ((r.t - times.reportStart) % repStep) === 0 && r.t <= dur) { frames.push({ t: r.t }); }
		});
		res = drive(qualityPassSteps(model, cfg, recs, frames, tanks, times, byPat, hydStepOf(times)));
		return res.ok ? { ok: true, frames: frames } : res;
	};

	// One tank in EPANET's internal units (input1.c, input3.c).
	function tankState(n) {
		// input3.c tankdata(): Vmin = area x MinLvl, or the stated MinVol when above 0; V0 and Vmax
		// are measured up from it. input1.c inittanks(): a VOLUME CURVE replaces all three with the
		// curve read at MinLvl, InitLvl and MaxLvl (a stated MinVol is then ignored) and the area is
		// no longer used by tankvolume()/tankgrade().
		var area = Math.PI * n.diameter * n.diameter / 4,
			rows = curveRows(n),
			vminM = n.minVolume > 0 ? n.minVolume : area * n.minLevel,
			El = (n.elev || 0) / FT,
			tk = {
				id: n.id, node: n, El: El,
				Hmin: El + n.minLevel / FT, Hmax: El + n.maxLevel / FT,
				A: Math.PI * Math.pow(n.diameter / FT, 2) / 4,
				Vmin: vminM / FT3,
				Vmax: (vminM + area * (n.maxLevel - n.minLevel)) / FT3,
				V: (vminM + area * (n.level - n.minLevel)) / FT3
			};
		if (rows) {
			tk.cx = rows.map(function (r) { return r[0]; });
			tk.cy = rows.map(function (r) { return r[1]; });
			tk.Vmin = interp(tk.cx, tk.cy, n.minLevel) / FT3;
			tk.Vmax = interp(tk.cx, tk.cy, n.maxLevel) / FT3;
			tk.V = interp(tk.cx, tk.cy, n.level) / FT3;
		}
		tk.h = El + n.level / FT;   // hydraul.c initialises the grade to H0, not to tankgrade(V0)
		return tk;
	}
	// The level (m above the base) the built-in solver is handed: the limit itself when EPANET
	// would call the tank full or empty, and otherwise a level kept a hair inside the limits.
	function solverLevel(tk) {
		var n = tk.node, lvl = (tk.h - tk.El) * FT;
		// A tank is FULL when its volume has reached the maximum, not when a head rebuilt from that volume lands
		// at or above the limit: hydraul.c tankgrade() puts the rebuilt head one ulp under Hmax for some tanks
		// (a 10 ft tank with a 25 ft limit, a 20 ft one with 30), and OWA-EPANET 2.3.5's tankstatus() then
		// leaves the link into a full tank open, so water kept entering a tank at its limit. EPANET's own
		// 2.2.0 tolerates Htol and its development branch tests the volume; this loop does the same.
		if (tk.h >= tk.Hmax || (tk.V >= tk.Vmax && !n.overflow)) { return n.maxLevel; }
		// hydraul.c tanklevels() clamps a draining tank to Vmin only when it is a full second of flow below,
		// so a tank can sit a hair BELOW its minimum, and tankstatus() still calls it empty. EPANET solves with
		// that head, not the limit.
		if (tk.h <= tk.Hmin) { return Math.min(lvl, n.minLevel); }
		return Math.min(n.maxLevel - EDGE, Math.max(n.minLevel + EDGE, lvl));
	}

	// A junction's emitter discharge as the solve left it. EPANET's EN_EMITTERFLOW and its node demand read the emitter's own flow (the fictitious pipe's,
	// hydraul.c emitterflows), which is the head law's value only to the solve's tolerance; where the law is steep (exponent 2 at a pressure under a metre) the two
	// part by 2e-5 m3/s while every head and pipe flow agrees to 1e-11, and the head law's number then breaks continuity at the node (audit 8, finding 2).
	function emitterOf(res, model, n) {
		return res.emitterQ && typeof res.emitterQ[n.id] === 'number' ? res.emitterQ[n.id]
			: EC.lpnEmitterFlow(n.emitter, (res.heads[n.id] || 0) - (n.elev || 0), model.emitterExponent || 0.5);
	}
	function frameOf(model, cur, res, t, tanks, ls) {
		var f = {
			t: t, heads: Object.assign({}, res.heads), pressures: Object.assign({}, res.pressures),
			demands: {}, levels: {}, flows: Object.assign({}, res.flows),
			velocities: Object.assign({}, res.velocities), headlosses: Object.assign({}, res.headlosses),
			statuses: {}, converged: res.converged, relativeError: res.relativeError,
			accuracy: res.accuracy, iterations: res.iterations
		}, byTank = {}, tk;
		// A link at or below CLOSED reads no flow, velocity or head loss (epanet.c EN_getlinkvalue). The solve holds a closed pump or pipe at 1/CBIG and its flow,
		// the leak (res.leakFlows), is what the next step starts from and what the pump energy reads; reported it grew to 3e-6 m3/s over three steps where
		// EPANET prints 0 (audit 8, finding 1). A reservoir's demand below reads these reported flows, as EPANET's does.
		model.links.forEach(function (l, k) { if (ls[k].s <= CLOSED) { f.flows[l.id] = 0; f.velocities[l.id] = 0; f.headlosses[l.id] = 0; } });
		tanks.forEach(function (tk) { byTank[tk.id] = tk; });
		cur.forEach(function (n) {
			if (byTank[n.id]) {
				tk = byTank[n.id];
				f.demands[n.id] = tk.q * LPS_PER_CFS / 1000;
				f.levels[n.id] = (tk.h - tk.El) * FT;
				f.heads[n.id] = tk.h * FT;
				return;
			}
			// A tank with no area is a reservoir to EPANET: its level is its head less its elevation, and it reports the water it takes out of the network.
			if (n.type === 'tank') { f.levels[n.id] = ((res.heads[n.id] || 0) - (n.elev || 0)); }
			// EN_DEMAND is the demand plus what the junction's emitter discharges (hydraul.c NodeDemand), as lpnSolve's pressure-driven res.demands already is.
			f.demands[n.id] = n.type === 'junction' ? (res.demands && res.demands[n.id] !== undefined ? res.demands[n.id]
				: (n.demand || 0) + emitterOf(res, model, n)) : 0;
		});
		// A reservoir's pressure is its head less its elevation (epanet.c EN_PRESSURE), and EPANET's elevation for a reservoir is its
		// BASE head: 0 on a steady head, head less base head when a head pattern moves it. lpnSolve answers 0 always.
		cur.forEach(function (n) {
			var sg = (model.hydraulics && typeof model.hydraulics.specificGravity === 'number' && isFinite(model.hydraulics.specificGravity))
				? model.hydraulics.specificGravity : 1;
			if (n.type === 'reservoir' && n.headPattern && typeof n.headBase === 'number') { f.pressures[n.id] = (res.heads[n.id] - n.headBase) * sg; }
		});
		// A pressure-driven run also reports what each junction asked for and did not get (EN_DEMANDDEFICIT).
		if (res.demandDeficits) { f.demandDeficits = Object.assign({}, res.demandDeficits); }
		// EPANET's demand at a reservoir is the water it takes from the network: negative while it supplies.
		model.nodes.forEach(function (n) {
			var s;
			if (n.type !== 'reservoir' && !(n.type === 'tank' && !byTank[n.id])) { return; }
			s = 0;
			model.links.forEach(function (l) {
				var q = f.flows[l.id] || 0;
				if (l.to === n.id) { s += q; }
				if (l.from === n.id) { s -= q; }
			});
			f.demands[n.id] = s;
		});
		// epanet.c EN_getlinkvalue(EN_STATUS): anything `<= CLOSED` reads closed. A pump at speed 0
		// reads OPEN when it is OPEN (a stated SPEED 0); one a control or a pattern set to 0 is CLOSED.
		model.links.forEach(function (l, k) {
			f.statuses[l.id] = ls[k].s <= CLOSED ? 'closed' : 'open';
		});
		// What EPANET reports beside the flows (EN_TANKVOLUME m3, EN_SETTING, EN_EMITTERFLOW m3/s), so a period can be audited against it:
		// a tank's volume, a pump's speed, a valve's setting (PRV, PSV, PBV metres of head; FCV m3/s; TCV unitless; a setting
		// that is MISSING reads 0, epanet.c getlinkvalue), and a junction's emitter discharge.
		f.volumes = {}; f.pumpSettings = {}; f.valveSettings = {}; f.emitterFlows = {};
		tanks.forEach(function (tk) { f.volumes[tk.id] = tk.V * FT3; });
		model.links.forEach(function (l, k) {
			var st = ls[k];
			if (st.kind === 'pump') { f.pumpSettings[l.id] = st.k; }
			if (st.kind === 'valve' && st.vt !== 'GPV') { f.valveSettings[l.id] = st.k === MISSING ? 0 : st.k; }
		});
		cur.forEach(function (n) {
			if (n.type !== 'junction') { return; }
			f.emitterFlows[n.id] = emitterOf(res, model, n);
		});
		return f;
	}
}(typeof globalThis !== 'undefined' ? globalThis : this));
