// Looped Pipe Network -- READING an EPANET `.inp` file (ROADMAP Task 196).
//
// The other direction already existed: EngCalcs.lpnToInp() in js/lpn-epanet.js writes one, so the
// real EPANET engine can solve what this page has drawn. This is the missing half, and it is much
// the harder one -- writing only has to express what we model, while reading has to survive
// everything EPANET can express, including the elements this calculator deliberately does not
// have (dev/looped-network-calculator-scope.md's "Cut, not deferred" list: patterns, water
// quality, extended-period simulation -- tanks and valves both left that list in Task 248).
//
// THE ONE RULE THAT DECIDES EVERY CASE BELOW: never drop anything silently, and never reject a
// file for using a cut feature. Real production models routinely use them -- a rejecting importer
// refused a third of the first real test set. So: import the supported subset, and hand the caller
// a `dropped` list precise enough to show the user element by element.
//
// UNITS. An `.inp` names its flow unit, and that one keyword fixes every other unit in the file --
// GPM means feet, inches, psi and gpm together; LPS means metres, millimetres, metres-of-water and
// L/s together.
//
// **EVERY NUMBER IS HANDED BACK IN THE FILE'S OWN UNIT, unconverted**, and `scale` says what one
// of those units is in SI so a caller that wants SI can multiply. This is exactness, not
// convenience: a value normalised to SI here and converted back for display by
// lib/Units.lib.php's factors does NOT return the number the file stated. Both halves are correct
// to sixteen digits and their product still is not exactly 1 -- 710 ft came back as
// 709.9913664 and 150 gpm as 149.98747841154 while the two tables disagreed, and even with
// exactly-reciprocal factors 35% of a random sample fails to return bit-identical, because
// (x*f)/f is not an identity in doubles. Passing the token through untouched is the only way the
// user's own numbers survive, and the page stores what the user typed (CLAUDE.md's unit rule).
//
// A number's TEXT is preserved alongside its value -- see mergeTok() and EngCalcs.lpnNumText()
// below. `parseFloat` is exact and still loses `220.0`, `20.00` and `4530.`.
//
// `lengthUnit` names the length unit and the caller sets the Length/Map selector to match; the
// other selectors follow `unitSystem` and `flowUnits`. The ONE quantity still normalised is an
// emitter coefficient, which has no display unit on this page at all -- see the [EMITTERS] note.
//
// This module is DOM-free and EngCalcs-free by design, so it can be tested in Node
// (dev/lpn-spike/validate_inp.js) against EPA's own Net1/Net2/Net3 without a browser.

(function (root) {
	'use strict';

	var EngCalcs = root.EngCalcs = root.EngCalcs || {};

	// js/lpn-patterns.js owns what a pattern, a time setting and a control MEAN (ROADMAP Task 248);
	// this file reads them out of the text. In the browser the page's script tags supply it. In
	// Node a harness has no script tags, so it is pulled in here rather than left for every harness
	// to remember -- forgetting it is silent, and the symptom is three sections quietly reported as
	// unread.
	if (typeof require === 'function' && typeof __dirname === 'string' &&
		typeof EngCalcs.lpnTimesDefaults !== 'function') {
		require(__dirname + '/lpn-patterns.js');
	}

	// js/lpn-fittings.js owns what a fittings list MEANS -- k = sum(quantity x coefficient), Task
	// 590 -- and the exporter has to ask it, because a pipe whose k is added up from a list must
	// write the SUM and not the number sitting underneath it. Pulled in here for exactly the reason
	// the patterns above are: in Node a harness has no script tags, and forgetting it would be
	// silent.
	if (typeof require === 'function' && typeof __dirname === 'string' &&
		typeof EngCalcs.lpnFittingsSum !== 'function') {
		require(__dirname + '/lpn-fittings.js');
	}

	// The exact definitions, so every factor below is DERIVED rather than typed off a calculator.
	// CLAUDE.md names the first three; the imperial gallon is exactly 4.54609 L by the 1985 Weights
	// and Measures Act and is the one quantity here the suite does not otherwise define.
	// (2026-09-09: CFS, MGD and PSI_M were rounded decimals -- 0.0283168466, 0.0438126364 and
	// 0.703070 -- and nothing compared js/*.js with lib/Units.lib.php in either direction until
	// dev/scripts/js_constant_check.php. The errors were parts in ten million and the reason to
	// remove them is not the size: the suite has ONE definition of a foot, and a second one a few
	// digits away is what makes two answers that ought to be identical disagree.)
	var M3_PER_FT3 = 0.3048 * 0.3048 * 0.3048,
		M3_PER_GAL = 3.785411784e-3,
		M3_PER_IMP_GAL = 4.54609e-3,
		SEC_PER_DAY = 86400;

	// Flow unit keyword -> {toSI: m3/s per unit, system: 'us'|'si'}. The `system` is what fixes
	// every OTHER unit in the file; EPANET has no way to mix them.
	var FLOW_UNITS = {
		CFS: { toSI: M3_PER_FT3, system: 'us' },
		GPM: { toSI: M3_PER_GAL / 60, system: 'us' },
		MGD: { toSI: 1e6 * M3_PER_GAL / SEC_PER_DAY, system: 'us' },
		IMGD: { toSI: 1e6 * M3_PER_IMP_GAL / SEC_PER_DAY, system: 'us' },
		AFD: { toSI: 43560 * M3_PER_FT3 / SEC_PER_DAY, system: 'us' },
		LPS: { toSI: 1e-3, system: 'si' },
		LPM: { toSI: 1e-3 / 60, system: 'si' },
		MLD: { toSI: 1e3 / SEC_PER_DAY, system: 'si' },
		CMH: { toSI: 1 / 3600, system: 'si' },
		CMD: { toSI: 1 / SEC_PER_DAY, system: 'si' }
	};

	// Exported so a caller comparing our numbers with EPANET's own output has ONE table to read
	// from rather than a second copy of it (dev/lpn-spike/validate_inp.js).
	EngCalcs.lpnInpFlowUnits = FLOW_UNITS;

	var FT = 0.3048, IN = 0.0254, MM = 0.001;
	// 1 psi of water column, in metres, on EPANET's PSIperFT = 0.4333 (EngCalcs.EPANET_PSI_PER_FT,
	// js/PipeHydraulics.lib.js) so a file's PRV/PSV setting and emitter coefficient mean here what
	// they mean to EPANET, which divides by that same constant. Only used for emitters and valve
	// settings, the places EPANET states a number per unit of PRESSURE rather than per unit of head.
	var PSI_M = FT / EngCalcs.EPANET_PSI_PER_FT;

	// Sections we read. Anything else in the file is either irrelevant to a steady-state hydraulic
	// solve (report/times/graphics settings) or a cut feature, and the cut ones are named in
	// REPORTABLE below so they are counted rather than skipped in silence.
	// [PATTERNS], [TIMES] and [CONTROLS] LEFT THIS TABLE in Task 248: they are read now, into
	// `patterns`, `times` and `controls` on the result. [RULES] stays -- rule-based controls are a
	// language and are deliberately out of scope (see js/lpn-patterns.js's header).
	// **[BACKDROP] UNITS -- THE FILE'S OWN STATEMENT ABOUT ITS COORDINATES** (Task 447). EPANET's Map
	// Dimensions dialog offers exactly these four words and writes the chosen one here, so a file
	// saying DEGREES is a file saying its X and Y are a longitude and a latitude. Any other word is
	// left as the file's own token with no meaning attached; see the reader below for why "the file
	// said NONE" and "the file said nothing" must stay tellable apart.
	var LPN_INP_MAP_UNITS = {
		FEET: 'feet', METERS: 'meters', DEGREES: 'degrees', NONE: 'none'
	};

	var REPORTABLE = {
		VALVES: 'valves',
		RULES: 'rules', ENERGY: 'energy', QUALITY: 'quality', REACTIONS: 'reactions',
		SOURCES: 'sources', MIXING: 'mixing', TAGS: 'tags', REPORT: 'report'
	};

	// **EVERY SECTION THIS READER TAKES APART.** Anything else in the file -- [ENERGY], [QUALITY],
	// [SOURCES], [REACTIONS], [MIXING], [TAGS], [REPORT], [RULES], and any section some other
	// program invented -- is CARRIED VERBATIM (Tom, 2026-08-29: *"every setting from EPANET must be
	// added and implemented unless research says otherwise"*). Carrying is the [RULES] answer of
	// Task 248.03 generalised: the file's own characters, kept line for line, written back
	// unchanged, and never handed to a solver. It is the only form that can be right for a section
	// nothing here understands, and it is what the input-file-is-canonical rule requires -- a value
	// this page cannot use is still the user's, and reading past it spent it.
	//
	// **THE LIST IS OF WHAT IS READ, NOT OF WHAT IS CARRIED**, deliberately: a section nobody here
	// has heard of then carries by default rather than vanishing, which is the safe direction for
	// the one case we cannot enumerate.
	var INP_SECTIONS_READ = {
		TITLE: 1, JUNCTIONS: 1, RESERVOIRS: 1, TANKS: 1, PIPES: 1, PUMPS: 1, VALVES: 1,
		DEMANDS: 1, STATUS: 1, PATTERNS: 1, CURVES: 1, CONTROLS: 1, EMITTERS: 1,
		TIMES: 1, OPTIONS: 1, COORDINATES: 1, VERTICES: 1, LABELS: 1, BACKDROP: 1, END: 1
	};

	// The carried sections EPANET's own writer has a place for, and therefore the ones the exporter
	// puts back where they belong. A section NOT here is still carried; it simply has no home in
	// EPANET's order, so it is written after the options, in the order the source stated it.
	// **`CURVES` IS HERE AND IT IS NOT A CARRIED SECTION** (Task 586). The exporter WRITES that
	// section, from `doc.curves`, so what this entry buys is the negative: `carriedRest()` must not
	// write a SECOND `[CURVES]` after the options out of a project saved before the library existed,
	// whose `inpSections.CURVES` the v10 -> v11 migration has already emptied into it.
	var LPN_CARRIED_PLACED = {
		TAGS: 1, ENERGY: 1, QUALITY: 1, SOURCES: 1, REACTIONS: 1, MIXING: 1, REPORT: 1,
		CURVES: 1
	};

	/**
	 * Split one line into tokens, honouring the quoted string [LABELS] uses for its text.
	 * EPANET strips `;` comments first, and so do we -- a label's own text is quoted before
	 * any semicolon it might contain could matter.
	 */
	function tokenize(line) {
		var out = [], i = 0, n = line.length, c, start;
		while (i < n) {
			c = line.charAt(i);
			if (c === ' ' || c === '\t') { i++; continue; }
			if (c === '"') {
				start = ++i;
				while (i < n && line.charAt(i) !== '"') { i++; }
				out.push(line.slice(start, i));
				i++; // closing quote
				continue;
			}
			start = i;
			while (i < n && line.charAt(i) !== ' ' && line.charAt(i) !== '\t') { i++; }
			out.push(line.slice(start, i));
		}
		return out;
	}

	// EPANET's three head loss formulas, as the page's friction method keys.
	var HEADLOSS_METHOD = { 'H-W': 'hw', 'D-W': 'dw', 'C-M': 'manning' };
	EngCalcs.lpnInpHeadlossMethod = HEADLOSS_METHOD;

	// The index of the first `;` that is not inside a double-quoted string, or -1.
	function semicolonOutsideQuotes(line) {
		var inQuote = false, k, c;
		for (k = 0; k < line.length; k++) {
			c = line.charAt(k);
			if (c === '"') { inQuote = !inQuote; }
			else if (c === ';' && !inQuote) { return k; }
		}
		return -1;
	}

	function num(tok, fallback) {
		var v = parseFloat(tok);
		return isFinite(v) ? v : (fallback === undefined ? 0 : fallback);
	}

	// ---- THE TOKEN, KEPT BESIDE THE NUMBER (ROADMAP Task 390 step 3) ----------------------------
	//
	// A number's VALUE and its TEXT are two different facts about the file, and both of them are the
	// user's. `parseFloat('710.0')` can only ever come back as `710`; across EPA's own Net1/Net2/Net3
	// 243 of 2,608 numeric tokens (9.3%) are written in a form `String(parseFloat(t))` does not
	// reproduce -- `220.0`, `20.00`, `4530.`. Value fidelity was fixed by passing the NUMBER through
	// untouched; this is the other half.
	//
	// **A TOKEN IS A STRING AND MUST NEVER REACH ARITHMETIC.** `'710' * 2` is 1420 and `'710' + 1` is
	// `'7101'`, and only one of those looks wrong. So a token never occupies the field its number
	// occupies: every record carries a SEPARATE `tok` object keyed by field name, nothing reads it
	// but EngCalcs.lpnNumText() below, and that function returns a string in every branch. This is
	// CLAUDE.md's rule -- a number the user supplied and a number we computed must never share a
	// field -- applied one level down, to the text and the number.
	//
	// Three conditions, and each one deletes a class of bug rather than warning about it:
	//   1. `String(v) !== tok` -- nothing to remember when the plain rendering already matches, so an
	//      ordinary file carries no `tok` object at all and only the 9.3% costs anything.
	//   2. `parseFloat(tok) === v` -- the text must still SAY this number. A value that was scaled
	//      (a demand times a multiplier), converted, or defaulted from a missing column fails this
	//      and keeps no token, so no later reader can be handed the text of a different number.
	//   3. the same test AGAIN at read time (lpnNumText), so a value the user later edited drops its
	//      stale token by itself. No edit path has to remember to clear one, which is why this needs
	//      nothing of setProp() or of the scenario-override machinery.
	// SETS OR REMOVES -- never only sets. A field written twice (a [DEMANDS] category over a
	// [JUNCTIONS] demand, a [STATUS] setting over a [VALVES] one) would otherwise keep the first
	// row's text against the second row's number, which is the exact confusion this whole task is
	// about. Making the function an assignment rather than an accumulation means no call site has
	// to know it is the second one.
	function mergeTok(rec, key, tok, v) {
		if (typeof tok === 'string' && tok !== '' && String(v) !== tok && parseFloat(tok) === v) {
			(rec.tok || (rec.tok = {}))[key] = tok;
		} else if (rec.tok) {
			delete rec.tok[key];
		}
		return v;
	}

	/**
	 * The exact text a value must be written back as. Task 281's (`.inp` export) one entry point,
	 * and dev/lpn-spike/inp-token-harness.js's.
	 *
	 * ALWAYS RETURNS A STRING. That is the whole containment: nothing that reads this can be
	 * mistaken for a number, and nothing that reads the number can be handed a token.
	 */
	EngCalcs.lpnNumText = function (rec, key, value) {
		var t = rec && rec.tok ? rec.tok[key] : undefined;
		if (typeof t === 'string' && parseFloat(t) === value) { return t; }
		return String(value);
	};

	/**
	 * A junction's demands, in order, as one list (ROADMAP Task 468).
	 *
	 * **ROW 0 IS THE JUNCTION'S OWN `_demand` / `demandPattern` / `demandCategory`,** and the rest
	 * are `extraDemands`. One function says so, and the reader, the writer, the solve, the resolved
	 * Demand and the property popup all ask it -- so a junction with one demand (every junction in
	 * Net1, Net2 and Net3, and every junction anybody draws) is exactly the object it always was,
	 * and nothing downstream has a second opinion about where row 0 lives.
	 *
	 * `base` is row 0's base demand, passed in rather than read, because inside a scenario it is
	 * `effective(n, 'demand')` and this file knows nothing of scenarios. Omit it and the Base
	 * document's own number is used.
	 *
	 * `rec`/`key` on each row name WHERE THAT NUMBER'S OWN TEXT IS KEPT, which is what lets the
	 * writer hand every one of them back character-for-character (EngCalcs.lpnNumText).
	 */
	EngCalcs.lpnDemandRows = function (nd, base) {
		var out = [{
			base: base === undefined ? nd._demand : base,
			pattern: nd.demandPattern || null,
			category: nd.demandCategory || null,
			rec: nd, key: '_demand'
		}], extra = nd.extraDemands || [], i;
		for (i = 0; i < extra.length; i++) {
			out.push({
				base: extra[i].base, pattern: extra[i].pattern || null,
				category: extra[i].category || null, rec: extra[i], key: 'base'
			});
		}
		return out;
	};

	/**
	 * Does this junction's demand have to be written in [DEMANDS] rather than in the [JUNCTIONS]
	 * demand column? Three reasons, and each is a thing the [JUNCTIONS] column cannot say:
	 * more than one row, a CATEGORY name on row 0 (the column has nowhere to put one), or the file
	 * it came from having said it there already -- a statement written back where it was made.
	 */
	EngCalcs.lpnDemandItemized = function (nd) {
		return !!(nd && (nd.demandItemized || nd.demandCategory ||
			(nd.extraDemands && nd.extraDemands.length)));
	};

	/**
	 * ---- CUSTOMERS: METERED DEMANDS, LUMPED AT THE NEAREST NODE (ROADMAP Task 247) -------------
	 *
	 * **A CUSTOMER IS ONE OF TASK 468'S DEMAND ROWS, EXTENDED, AND NOT A SECOND STRUCTURE.** It
	 * carries the description and tag every other element carries, a count of identical services, a
	 * place on the map and an attachment to a pipe; everything else about it is a demand row. Which is why these three
	 * functions live HERE, beside EngCalcs.lpnDemandRows(): the editor's own totals and the `.inp`
	 * writer both have to answer "how much does this junction draw" the same way, and two
	 * implementations of that is how a demand goes missing on export.
	 *
	 * **THE DOCUMENT STORES THE ATTACHMENT AND DERIVES THE JUNCTION.** A customer says *this
	 * service comes off that pipe, at this station along it*; which end it lumps at is a
	 * consequence, and a consequence that is recomputed cannot go stale when the pipe is re-routed,
	 * bent, or has an end node dragged past the other.
	 *
	 * **ADDITIVE, AND NOTHING IS DEDUCTED** (Tom, 2026-08-24: *"468 is a sum of all the 247 plus
	 * any additionals at the node (additive)"*, and *"we don't do any fancy footwork like deducting
	 * flows at the node as meters are placed"*). Placing a meter never edits a number the user
	 * typed on the junction -- which is the suite's standing rule about the user's own numbers,
	 * arriving here from a different door.
	 */
	// The flow a meter represents: what one service draws, times how many of them this symbol
	// stands for. **THE COUNT IS WHY A ROW OF FORTY-TWO HOUSES IS ONE SYMBOL** (Tom, 2026-08-24:
	// *"should we make meter only a Type and Count object?"*), and it defaults to 1 so a single
	// service is the count-of-one case rather than a different kind of thing.
	EngCalcs.lpnCustomerFlow = function (c) {
		var d = (c && typeof c.demand === 'number' && isFinite(c.demand)) ? c.demand : 0,
			n = (c && typeof c.count === 'number' && isFinite(c.count) && c.count > 0) ? c.count : 1;
		return d * n;
	};
	// **THE LUMPING RULE, IN ONE PLACE.** The end of the attached pipe that is nearer MEASURED
	// ALONG THE PIPE -- not in a straight line to the two node symbols, which on a bent pipe is a
	// different end. Arc length is the one that means something: it is the pipe the water actually
	// reaches the meter through. Returns null for a customer attached to nothing, which is a real
	// state (see the detach rule in js/looped-network.js) and not an error.
	//
	// `link` is passed in rather than looked up, because this file holds no document.
	//
	// **WITH NO LIVE PIPE, `c.node` IS THE FALLBACK ANSWER** (Task 247; Tom, 2026-09-25). A
	// Customer connected exactly to a node keeps lumping its demand there even after the pipe it
	// snapped through is deleted -- js/looped-network.js's detachCustomersFromLink() is what writes
	// `c.node` at the moment that pipe goes, and this is the one reader every consumer of a
	// customer's demand shares (the resolved Demand, both solvers, the `.inp` writer). `nodeExists`
	// is optional so a caller that has not built a lookup yet still gets the pre-fallback answer;
	// EngCalcs.lpnCustomerRowsByNode() below always passes one, because a `c.node` naming a junction
	// that has ALSO since been deleted must answer null, not a stale id.
	EngCalcs.lpnCustomerNode = function (c, link, nodeExists) {
		if (c && link && c.link && c.link === link.id) {
			if (!EngCalcs.lpnGeom || !EngCalcs.lpnGeom.arcEndNearer) { return null; }
			return EngCalcs.lpnGeom.arcEndNearer(c.t) === 'from' ? link.from : link.to;
		}
		if (c && c.node && (typeof nodeExists !== 'function' || nodeExists(c.node))) { return c.node; }
		return null;
	};
	/**
	 * Every junction's customer demand rows, keyed by node id: `{nodeId: [row, ...]}`.
	 *
	 * A row is shaped exactly like one of EngCalcs.lpnDemandRows()' -- `base`, `pattern`,
	 * `category`, `rec`, `key` -- so every reader downstream treats it as the demand row it is, and
	 * it carries `customer` as well for the one caller that needs to know which meter it came from.
	 *
	 * **`rec` IS null, WHICH IS THE HONEST ANSWER ABOUT ITS TEXT.** `base` is count times demand --
	 * a number of OURS, computed from two the user typed -- so there is no file token to hand back
	 * and EngCalcs.lpnNumText() composes it. A customer never came out of an `.inp` in the first
	 * place; no `.inp` has customers.
	 *
	 * **THE CATEGORY IS THE TAG, and that is the only slot EPANET has for a name** (Tom, 2026-09-19,
	 * retiring the owned account number: *"Since Customer is a pseudo-node, what if we provide
	 * existing properties like Description and Tag instead of Account number?"*). Task 468 occupies
	 * the category with *who* the demand is, and a tag is exactly that kind of name -- it is what
	 * somebody else's records call this service, which is the join key EPANET's own `[TAGS]` holds
	 * for every node and link. **The DESCRIPTION is deliberately NOT written here**: it is a
	 * sentence about where the service is, the category slot is one token EPANET reads back as a
	 * name, and a sentence in it would round-trip as its first word.
	 *
	 * Blank where the meter has no tag, which leaves a nameless row rather than a fabricated name.
	 */
	EngCalcs.lpnCustomerRowsByNode = function (docLike) {
		var out = {}, byId = {}, nodeIds = {}, list = (docLike && docLike.customers) || [];
		(((docLike && docLike.links) || [])).forEach(function (l) { if (l && l.id !== undefined) { byId[l.id] = l; } });
		(((docLike && docLike.nodes) || [])).forEach(function (n) { if (n && n.id !== undefined) { nodeIds[n.id] = true; } });
		list.forEach(function (c) {
			var link = c && c.link ? byId[c.link] : null,
				nid = EngCalcs.lpnCustomerNode(c, link, function (id) { return !!nodeIds[id]; });
			if (nid === null || nid === undefined) { return; }
			if (!out[nid]) { out[nid] = []; }
			out[nid].push({
				base: EngCalcs.lpnCustomerFlow(c),
				pattern: c.pattern || null,
				category: c.tag ? String(c.tag) : null,
				rec: null, key: 'base', customer: c
			});
		});
		return out;
	};

	/**
	 * Read an EPANET `.inp` into an SI model plus a report of everything it could not keep.
	 *
	 * Returns null-free: `ok` false with `error` set means the text was not an `.inp` at all.
	 * `ok` true with a non-empty `dropped` means it WAS imported, and the caller owes the user
	 * the list.
	 */
	// **GROUP IDS ARE UNIQUE ACROSS EVERY GROUP** (Task 822, Round 8). A Well's ID is its outlet NODE's and a Pump+'s or Valve+'s its device's LINK's, and nodes
	// and links are separate namespaces, so two groups can arrive with one ID (a Well W1 and a Pump+ W1). The group is found by that ID everywhere (the box, the
	// graph's remembered member, the controls it wrote), so a clash is resolved here, once, for the `.inp` reader and the project file alike: the first group in
	// the file keeps the ID; a later Well that took its ID from its outlet falls back to its pump's ID (the form a file before Round 8 has) if that is free; any
	// other is not grouped (its elements stay, as for every unresolved group) and its ID is returned in `clashed` for the caller to say so.
	EngCalcs.lpnGroupIdFix = function (list) {
		var seen = {}, kept = [], clashed = [], renamed = [];
		(list || []).forEach(function (a) {
			if (seen[a.id] && a.kind === 'well' && a.idBy === 'node' && a.links && !seen[a.links[1]]) { renamed.push({ from: a.id, to: a.links[1], pump: a.links[1], tank: a.tank }); a.id = a.links[1]; delete a.idBy; }
			if (seen[a.id]) { clashed.push(a.id); return; }
			seen[a.id] = 1; kept.push(a);
		});
		return { kept: kept, clashed: clashed, renamed: renamed };
	};
	// The cubic Volume unit nearest a Length unit's cube (ft -> ft3, m -> m3, mm -> m3): the one reading of "the Volume unit of a document that states none", used by
	// the page (a project saved before the Volume selector) and by the writer below. `keys` are the candidates, the Volume selector's own options on the page.
	EngCalcs.lpnCubedVolumeKey = function (lengthKey, keys) {
		var t = EngCalcs.unitFactors || {}, f = t[lengthKey], best, bd = Infinity, i, k, g, d;
		keys = keys || Object.keys(t).filter(function (x) { return /3$/.test(x); });
		if (!(f > 0)) { return undefined; }
		for (i = 0; i < keys.length; i++) {
			k = keys[i]; g = t[k];
			if (!/3$/.test(k) || !(g > 0)) { continue; }
			d = Math.abs(Math.log(g / (f * f * f)));
			if (d < bd) { bd = d; best = k; }
		}
		return best;
	};
	EngCalcs.lpnInpParse = function (text) {
		var lines = String(text == null ? '' : text).split(/\r\n|\r|\n/).reduce(function (acc, l) {
				// `;ASSEMBLY: + tokens` continues the `;ASSEMBLY:` line above it (the writer keeps each line under 255 characters, which EPANET reads to).
				var m = /^;ASSEMBLY: \+ (.*)$/.exec(l);
				if (m && acc.length && /^;ASSEMBLY: /.test(acc[acc.length - 1])) { acc[acc.length - 1] += ' ' + m[1]; } else { acc.push(l); }
				return acc;
			}, []),
			section = '',
			rawSections = {},   // name -> array of token arrays, for the sections we read below
			seen = {},          // name -> row count, for the ones we only count
			i, line, semi, toks, cmt, titleLines = [];

		var markVirtual = [], markFollow = [], markAssemblies = [], assemblyMalformed = [];
		var carried = {};   // section name -> the file's own lines, for every section not read below
		// The `;PUMP:`-style line last seen inside [CURVES], waiting for the row it describes.
		var pendingCurveType = null;
		// The last row read in one of the six sections that carry a description, which a `;|` line
		// after it continues; and which sections those are.
		var pendingCurveCont = { more: [], raw: [] };
		var lastDescRow = null,
			DESC_ROW_SECTIONS = { JUNCTIONS: 1, RESERVOIRS: 1, TANKS: 1, PIPES: 1, PUMPS: 1, VALVES: 1 };
		// The file's own comment and blank lines since the last row of [PATTERNS] or [CONTROLS],
		// waiting for the row they sit above (`toks.preLines`), and what is left over at the end of
		// each section (`sectionFoot`). See the reading below and lpnInpSplitPre().
		var pendingRaw = [], sectionFoot = {};
		function flushFoot() {
			if ((section === 'PATTERNS' || section === 'CONTROLS') && pendingRaw.some(function (l) { return l.trim(); })) {
				sectionFoot[section] = (sectionFoot[section] || []).concat(pendingRaw);
			}
			pendingRaw = [];
		}
		for (i = 0; i < lines.length; i++) {
			line = lines[i];
			// **[TITLE] IS TEXT, TAKEN WHOLE** (audit 2026-11, F4): every line the file has, `;`
			// included. EPANET's engine keeps three lines and its GUI (Uimport.pas ReadTitleData) the
			// first as the title and the rest as notes, each as the LINE, with no comment stripped;
			// a blank line, or one that is only a comment, is skipped by both. The page keeps all of
			// them and writes all of them back.
			if (section === 'TITLE' && !/^\s*\[/.test(line)) {
				if (line.slice(0, line.indexOf(';') < 0 ? line.length : line.indexOf(';')).trim()) { titleLines.push(line); }
				continue;
			}
			semi = line.indexOf(';');
			// **A LABEL'S TEXT IS QUOTED, so a `;` inside the quotes is the text's own** (audit 2026-11,
			// F4). EPANET itself cuts a label at its first `;` even inside the quotes (the engine's
			// gettokens, the GUI's StripComment), so a file written by this page with a `;` in a label
			// reads in EPANET as the shorter text; here the quoted string is kept whole.
			if (section === 'LABELS' && semi >= 0) { semi = semicolonOutsideQuotes(line); }
			cmt = '';
			// **ONE SECTION'S DATA IS WRITTEN AS A COMMENT, AND IT IS [DEMANDS].** A demand
			// CATEGORY -- the name of who is drawing this water -- is a trailing `;Elm Acres`, not
			// a fourth column: EPANET's own writer emits it that way and its reader reads it back
			// out of the comment. Stripping comments and stopping there is what threw the
			// categories away before Task 468. Kept on the token array rather than as a fifth
			// token, so no section that does NOT mean anything by its comments can mistake one for
			// data.
			if (semi >= 0) { cmt = line.slice(semi + 1).trim(); line = line.slice(0, semi); }
			// **THE GROUPING COMMENTS THIS PAGE WRITES** (Task 822): `;VIRTUAL: id ...` and
			// `;ASSEMBLY: kind up down link ...`, read wherever they sit and never carried as text.
			if (semi >= 0 && !line.trim()) {
				var gm = /^(VIRTUAL|ASSEMBLY|FOLLOWDEM): (.*)$/.exec(cmt);   // exactly as this page writes them: a user's `;Virtual: ...` or `;VIRTUAL:text` is an ordinary comment
				if (gm) {
					var gt = gm[2].split(/\s+/).filter(Boolean), gOpt = {};
					// `ON=3 OFF=6` after a well's ids: the pump-on and pump-off tank depths its two controls were written from.
					// `TEE=` `TANK=` `PIPES=a,b` after a Well with tank's ids: its tee, its tank and the two pipes between them (Round 7).
					// `ID=` the Well's own id, written where it is not the pump's (Round 8: the outlet node's, W1, the pump being W1P).
					// `PT=vol,pre,on,off,curve` a Well with pressure tank's own numbers in the FILE's units, as a tank's MinVol is (volume in the file's length cubed, pressures in its pressure unit; the empty pressure blank while it follows its default), and the VOLUME curve it wrote.
					if (gm[1] === 'FOLLOWDEM') { gt.forEach(function (tk) { markFollow.push(tk); }); continue; }
					if (gm[1] === 'VIRTUAL') {
						// `id` or `id=length|diameter|roughness|minor`: the pipe's own typed numbers, which the stand-in row replaced (written by this page).
						gt.forEach(function (tk) { var eq = tk.indexOf('='); markVirtual.push(eq < 0 ? { id: tk } : { id: tk.slice(0, eq), tok: tk.slice(eq + 1).split('|') }); });
						continue;
					}
					// `APART` (no value) was written by an earlier build, for a tank dragged out of the joined drawing, which is no longer drawn: read and ignored.
					gt = gt.filter(function (tk) { return tk !== 'APART'; });
					gt = gt.filter(function (tk) { var kv = /^(ID|ON|OFF|TEE|TANK|PIPES|PT)=(.+)$/.exec(tk); if (kv) { gOpt[kv[1].toLowerCase()] = kv[2]; return false; } return true; });
					if (!gt.length) { assemblyMalformed.push(cmt); continue; }
					if (gt[0] === 'well') {
						// `;ASSEMBLY: well R D P V W` is the Well: groundwater reservoir, drawdown node, pump outlet, drawdown valve, pump. A Well with tank
						// adds `TEE=x TANK=y PIPES=a,b`. Two older forms put the tank at the Well's own point and are read as their elements, with a
						// report: `well R S T D G P B` (reservoir, pump's upstream node, tank, tee, drawdown valve, pump, virtual pipe) and the
						// earlier `well R S T G P` (no tee). Anything else is not one.
						if (gt.length === 6) { markAssemblies.push({ kind: 'well', nodes: gt.slice(1, 4), links: gt.slice(4), opt: gOpt }); }
						else if (gt.length === 8) { markAssemblies.push({ kind: 'well', nodes: gt.slice(1, 5), links: gt.slice(5), opt: gOpt }); }
						else { assemblyMalformed.push(cmt); }
					}
					else if ((gt[0] === 'pump' || gt[0] === 'valve') && gt.length >= 4) { markAssemblies.push({ kind: gt[0], up: gt[1], down: gt[2], links: gt.slice(3) }); }
					else { assemblyMalformed.push(cmt); }
					continue;
				}
			}
			// **A `;|` LINE CONTINUES THE DESCRIPTION ABOVE IT**, in a file written by an early build of
			// Task 806, before line breaks went on the one comment as "\P" (EngCalcs.lpnDescText).
			// Still read, never written. On the row of one of the six element sections, or on the
			// `;TYPE:` line of a curve. Anywhere else it is an ordinary comment and is treated as one.
			if (semi >= 0 && !line.trim() && lines[i].charAt(semi + 1) === '|') {
				if (lastDescRow && DESC_ROW_SECTIONS[section]) {
					(lastDescRow.more = lastDescRow.more || []).push(lines[i].slice(semi + 2).replace(/\s+$/, ''));
					continue;
				}
				// A curve's `;|` lines sit ABOVE its `;TYPE:` line (that build's layout).
				if (section === 'CURVES') {
					pendingCurveCont.more.push(lines[i].slice(semi + 2).replace(/\s+$/, ''));
					pendingCurveCont.raw.push(lines[i].replace(/\s+$/, ''));
					continue;
				}
			}
			lastDescRow = null;
			// **[CURVES] STATES A CURVE'S TYPE IN A COMMENT, AND EPANET'S OWN WRITER ALWAYS EMITS
			// ONE** (Task 586): `;PUMP: Pump Curve for Pump 10` sits above the rows it describes,
			// and Net1/Net2/Net3 all carry them. It is the file's own statement of what a curve IS,
			// so it beats any inference from what references the curve -- and it is the ONLY thing
			// that can type a curve nothing references yet, which is exactly what the Library's
			// "Add a curve" button makes. Held until the next row, which is the curve it belongs to.
			if (section === 'CURVES' && !line.trim() && cmt) {
				var ctm = /^(PUMP|EFFICIENCY|VOLUME|HEADLOSS)\s*:\s*([\s\S]*)$/i.exec(cmt);
				if (ctm) {
					pendingCurveType = {
						raw: lines[i].replace(/\s+$/, ''),
						type: ctm[1].toUpperCase(),
						note: ctm[2].trim(),
						more: pendingCurveCont.more, rawMore: pendingCurveCont.raw
					};
					pendingCurveCont = { more: [], raw: [] };
				}
			}
			// **A PATTERN'S DESCRIPTION IS THE WHOLE-LINE COMMENT DIRECTLY ABOVE IT.** That is EPANET's
			// own rule: the toolkit keeps the whole-line comment directly before a pattern's first row as
			// its Comment, in [PATTERNS] and [CURVES] only (input2.c, `LineComment`, which a blank line
			// clears; input3.c patterndata()), and writes it back as `;<comment>` on the line above
			// (inpfile.c). EPANET has no description for a control or a rule; its GUI keeps both sections
			// as the file's own lines, comments in place (Uimport.pas ReadControlData / ReadRuleData,
			// Uexport.pas ExportControls), so a comment in [CONTROLS] or [RULES] is a row of its own in the
			// Libraries list and describes nothing by position (Task 859).
			// Every comment AND every blank line is kept here, because a blank line is what tells a
			// pattern's heading from its description, and is the `gap` a control or comment row remembers.
			if (!line.trim() && (section === 'PATTERNS' || section === 'CONTROLS')) {
				pendingRaw.push(semi >= 0 ? lines[i].replace(/\s+$/, '') : '');
				continue;
			}
			// [RULES] keeps its comment lines and its blank lines, for the same reason: the blank
			// line is what separates a heading from the description of the RULE under it.
			if (!line.trim() && section === 'RULES') {
				if (!carried.RULES) { carried.RULES = []; }
				carried.RULES.push(semi >= 0 ? lines[i].replace(/\s+$/, '') : '');
				continue;
			}
			if (!line.trim()) { continue; }
			if (line.charAt(0) === '[' || /^\s*\[/.test(line)) {
				flushFoot();
				section = line.trim().replace(/^\[|\]\s*$/g, '').toUpperCase();
				if (!rawSections[section]) { rawSections[section] = []; }
				continue;
			}
			// **EVERY SECTION THIS READER DOES NOT TAKE APART IS KEPT AS TEXT, LINE FOR LINE.**
			// [RULES] was the first (Task 248.03): a rule is a small LANGUAGE -- priorities, AND/OR
			// clauses, an ELSE -- and this page does not model it. What it could do, and until that
			// task did not, is stop THROWING IT AWAY: the section was counted as a difference and
			// then dropped, so a file with rules came back out of the exporter with none, which is
			// the input-file-is-canonical rule broken exactly as `[OPTIONS]` was under Task 553.
			// [ENERGY], [QUALITY], [SOURCES], [REACTIONS], [MIXING], [TAGS] and [REPORT] were the
			// same defect a third time, and they are kept here on the same terms.
			//
			// The ORIGINAL line, not the tokens: nothing here understands these sections well enough
			// to write one, so the only honest form is the characters the file stated. A
			// comment-only line inside such a section is lost with the blank lines above -- it is
			// not data, and keeping it would mean carrying the section's whitespace too.
			// **AND IT IS STILL COUNTED.** `seen` is what makes REPORTABLE say "this file has rules" at
			// the end, and the early `continue` below skips the counter every other section reaches --
			// so keeping the text silently stopped the import REPORTING the text. Caught by
			// import-notes-harness.js. Carrying a thing and telling the user about it are two jobs.
			if (section && !INP_SECTIONS_READ[section]) {
				if (!carried[section]) { carried[section] = []; }
				carried[section].push(lines[i].replace(/\s+$/, ''));
				seen[section] = (seen[section] || 0) + 1;
				continue;
			}
			toks = tokenize(line);
			if (!toks.length) { continue; }
			if (cmt) { toks.cmt = cmt; }
			// **[CURVES] IS THE ONE READ SECTION THAT ALSO KEEPS ITS OWN TEXT** (Task 586). Every
			// curve is a document object now (`doc.curves`), and a curve nobody edited goes back out
			// as the characters the file stated -- comment, spacing and all. That was true of an
			// EFFICIENCY curve since Task 582 and is now true of a pump head curve too, because the
			// points are no longer sampled on the way in or re-sampled on the way out. Kept on the
			// token array beside `cmt` rather than as a parallel list, so a row and its text cannot
			// fall out of step.
			if (section === 'CURVES') {
				toks.raw = lines[i].replace(/\s+$/, '');
				if (pendingCurveType) { toks.typeLine = pendingCurveType; pendingCurveType = null; }
				pendingCurveCont = { more: [], raw: [] };
			}
			if (section === 'PATTERNS' || section === 'CURVES') { toks.line = i + 1; }
			if (section === 'PATTERNS' || section === 'CONTROLS') {
				// A control keeps its blank lines even with no comment among them (`gap`, below).
				if (pendingRaw.length && (section === 'CONTROLS' || pendingRaw.some(function (l) { return l.trim(); }))) { toks.preLines = pendingRaw; }
				pendingRaw = [];
			}
			if (!rawSections[section]) { rawSections[section] = []; }
			rawSections[section].push(toks);
			if (DESC_ROW_SECTIONS[section]) { lastDescRow = toks; }
			seen[section] = (seen[section] || 0) + 1;
		}
		flushFoot();
		// The blank lines at either END of [RULES] are layout between sections, not separators
		// inside it; the exporter writes its own. Kept, they would grow by one on every round trip.
		if (carried.RULES) {
			while (carried.RULES.length && !carried.RULES[0].trim()) { carried.RULES.shift(); }
			while (carried.RULES.length && !carried.RULES[carried.RULES.length - 1].trim()) { carried.RULES.pop(); }
			if (!carried.RULES.length) { delete carried.RULES; }
		}

		// A file with no [JUNCTIONS] and no [PIPES] is not a network, whatever else it holds. This
		// is the whole "is this an .inp?" test, and it is deliberately weak: a hand-edited file
		// missing [TITLE] or [END] is still a perfectly good network, and refusing it would be
		// pedantry the user cannot act on.
		if (!rawSections.JUNCTIONS && !rawSections.PIPES && !rawSections.RESERVOIRS) {
			return { ok: false, error: 'not-an-inp' };
		}

		var dropped = [];
		// **`group` IS NOT DECORATION: AN EPANET ID IS ONLY UNIQUE WITHIN ITS OWN KIND.** Net3 has a
		// junction 123 and a pipe 123, and 3 of its 4 element-naming differences name an id that
		// exists twice -- so a per-asset note keyed by the bare id lands a junction's demand pattern
		// on a pipe as well. The kind is known at the moment the difference is found and nowhere
		// afterwards, so it is stated here rather than inferred from the code later. Null means the
		// difference belongs to the network, not to an element.
		function drop(code, ids, detail, group) {
			dropped.push({
				code: code, ids: ids || [], detail: detail === undefined ? null : detail,
				group: group || null
			});
		}

		// ---- [OPTIONS], first, because the flow unit fixes every other unit in the file ----
		//
		// **`hydraulics` IS SPARSE ON PURPOSE** (Task 553). A key is present only where the FILE
		// stated it, so absent means "EPANET's own default" and never "we set it to the default".
		// The exporter writes back exactly the keys that are present, which is the same rule the
		// `Pattern` line has always followed: writing a line that says the default is a statement
		// the source file never made, and it would fail the byte-identity test the round trip is
		// held to.
		var flowKey = 'GPM', headloss = 'H-W', headlossStated = false, emitterExponent = 0.5, demandMultiplier = 1,
			defaultPattern = null, hydraulics = {}, qualityOptions = {}, fileOptions = {}, rows, r;
		rows = rawSections.OPTIONS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			var key = (r[0] || '').toUpperCase();
			if (key === 'UNITS' && r[1]) { flowKey = r[1].toUpperCase(); }
			else if (key === 'HEADLOSS' && r[1]) { headloss = r[1].toUpperCase(); headlossStated = true; }
			else if (key === 'EMITTER' && r[2]) { emitterExponent = num(r[2], 0.5); hydraulics.emitterExponent = emitterExponent; }
			// **`Demand` NAMES TWO DIFFERENT OPTIONS AND ONLY ONE OF THEM IS A NUMBER.**
			// `Demand Multiplier 1.5` scales every demand; `Demand Model PDA` chooses EPANET 2.2's
			// pressure-driven analysis. Matching on the first token alone read `Demand Model PDA`
			// as a multiplier, got `NaN`, fell back to 1, and then WROTE `Demand Multiplier 1` in
			// place of the line the file stated -- a carried value replaced by an invented one,
			// which is worse than the dropping this task exists to stop. The keyword is tested, so
			// `Demand Model` now falls through to the carry at the end of this chain.
			else if (key === 'DEMAND' && /^MULT/.test((r[1] || '').toUpperCase()) && r[2]) { demandMultiplier = num(r[2], 1); hydraulics.demandMultiplier = demandMultiplier; }
			// **PRESSURE-DRIVEN ANALYSIS IS A SETTING, NOT A CARRY** (Task 762). `Demand Model`
			// and its three companions are read into `hydraulics`, where Settings shows them and
			// the EPANET engine is handed them. The model's token is kept as written; each number
			// keeps its own text (`Minimum Pressure 0.0` must not come back as `0`). A line that
			// lacks its value still falls through to the carry at the end of this chain.
			else if (key === 'DEMAND' && /^MODEL$/i.test(r[1] || '') && /^(DDA|PDA)$/i.test(r[2] || '')) { hydraulics.demandModel = r[2].toUpperCase(); }
			else if (key === 'MINIMUM' && /^PRESSURE$/i.test(r[1] || '') && r[2] && isFinite(+r[2])) { hydraulics.pdaSrc = true; hydraulics.minPressure = mergeTok(hydraulics, 'minPressure', r[2], +r[2]); }
			else if (key === 'REQUIRED' && /^PRESSURE$/i.test(r[1] || '') && r[2] && isFinite(+r[2])) { hydraulics.pdaSrc = true; hydraulics.reqPressure = mergeTok(hydraulics, 'reqPressure', r[2], +r[2]); }
			else if (key === 'PRESSURE' && /^EXPONENT$/i.test(r[1] || '') && r[2] && isFinite(+r[2])) { hydraulics.pdaSrc = true; hydraulics.pressureExponent = mergeTok(hydraulics, 'pressureExponent', r[2], +r[2]); }
			// **THE REST OF EPANET'S HYDRAULIC OPTIONS** (Task 553, Tom's own list). Every one was
			// read past in silence until now -- not even reported as a difference -- so a file
			// stating `Viscosity 1.3` came back out of the exporter stating nothing, which is the
			// input-file-is-canonical rule broken in the quietest possible way.
			//
			// The token positions are the file's own two-word keywords: `Specific Gravity 1.0` puts
			// the number at r[2] exactly as `Demand Multiplier` and `Emitter Exponent` do, while
			// one-word keywords put it at r[1].
			// **THE FILE'S OWN CHARACTERS RIDE WITH IT** (`Viscosity 1.10`, `Viscosity 1.1e-5`), and the value is
			// the number as written, whichever of EPANET's two readings it has (EngCalcs.lpnFluidOptionRead).
			else if (key === 'VISCOSITY' && r[1]) { hydraulics.viscosity = mergeTok(hydraulics, 'viscosity', r[1], num(r[1], 1)); }
			else if (key === 'SPECIFIC' && r[2]) { hydraulics.specificGravity = num(r[2], 1); }
			else if (key === 'TRIALS' && r[1]) { hydraulics.trials = num(r[1], 40); }
			else if (key === 'ACCURACY' && r[1]) { hydraulics.accuracy = num(r[1], 0.001); }
			else if (key === 'HEADERROR' && r[1]) { hydraulics.headError = num(r[1], 0); }
			else if (key === 'FLOWCHANGE' && r[1]) { hydraulics.flowChange = num(r[1], 0); }
			else if (key === 'DAMPLIMIT' && r[1]) { hydraulics.dampLimit = num(r[1], 0); }
			else if (key === 'CHECKFREQ' && r[1]) { hydraulics.checkFreq = num(r[1], 2); }
			else if (key === 'MAXCHECK' && r[1]) { hydraulics.maxCheck = num(r[1], 10); }
			// **`Unbalanced Continue 10` IS ONE OPTION IN TWO TOKENS**, and the count is optional:
			// `Unbalanced Stop`, `Unbalanced Continue` and `Unbalanced Continue 10` are all legal.
			// Stored as the two fields the exporter needs to write the line back as it came.
			else if (key === 'UNBALANCED' && r[1]) {
				hydraulics.unbalanced = r[1].toUpperCase() === 'CONTINUE' ? 'continue' : 'stop';
				if (r[2] !== undefined && r[2] !== '') { hydraulics.unbalancedTrials = num(r[2], 0); }
			}
			// A REPORTING option, not a hydraulic one: it decides what EPANET's own `.rpt` holds,
			// and this page has no `.rpt`. Carried verbatim so an export does not delete it, and
			// deliberately given NO control -- CLAUDE.md's emitter-exponent precedent, that the
			// most technical-looking control in a box must not be one that adjusts nothing.
			else if (key === 'STATUS' && r[1]) { hydraulics.statusReport = r[1].toUpperCase(); }
			// **[OPTIONS] Pattern IS THE DEFAULT DEMAND PATTERN, AND IT IS THE EASIEST THING IN
			// THIS FILE TO MISS.** A junction whose [JUNCTIONS] pattern column is BLANK does not
			// have "no pattern" -- it has this one. Net3 says `Pattern 1`, and pattern 1 starts at
			// 1.34, so a reader that treats a blank column as 1.00 is 34% low on nearly every
			// demand in the network at t=0 while every number it can see looks reasonable. That is
			// the second of the two bugs recorded in dev/lpn-spike/net3-vs-epanet-report.js's
			// header, and it cost 13% of flow.
			else if (key === 'PATTERN' && r[1]) { defaultPattern = r[1]; }
			// **THE THREE WATER-QUALITY OPTIONS, CARRIED AS THE FILE'S OWN CHARACTERS.** Net1 states
			// `Quality Chlorine mg/L`, `Diffusivity 1.0` and `Tolerance 0.01`, and every one of them
			// was read past in silence until now -- so a file stating them came back out of the
			// exporter stating none, which is the input-file-is-canonical rule broken in exactly the
			// way the rest of `[OPTIONS]` was under Task 553.
			//
			// **VERBATIM, NOT PARSED, AND THAT IS THE CHEAP CORRECT ANSWER.** CLAUDE.md's rule is
			// that a unit is a LABEL and a MAGNITUDE with different requirements: a magnitude is
			// only needed by a SOLVE, and no solve on this page reads any of these three. So they
			// are carried as text and never as numbers, which also happens to be the only form that
			// round-trips -- `Quality Trace Lake` (Net3) is not a number at all, and `String(1.0)`
			// is `'1'`, so a parsed `Diffusivity` could not come back as the file wrote it.
			// One value, one string: `Quality` takes the rest of the line because its value is two
			// tokens (a chemical and its unit, or TRACE and a node id) and the pair is one fact.
			else if (key === 'QUALITY' && r[1]) { qualityOptions.quality = r.slice(1).join(' '); }
			else if (key === 'DIFFUSIVITY' && r[1]) { qualityOptions.diffusivity = r[1]; }
			else if (key === 'TOLERANCE' && r[1]) { qualityOptions.tolerance = r[1]; }
			// **THE TWO `[OPTIONS]` KEYS THAT NAME A FILE**, carried for exactly the reason the
			// three above are: an import that reads past a line the source stated and then writes
			// the file back without it has DELETED the user's data, which is the one thing this
			// reader may never do. Neither is a number a person could type on this page -- `Map`
			// names a `.map` of coordinates beside the `.inp`, and `Hydraulics USE/SAVE` names a
			// `.hyd` of already-solved hydraulics -- and neither changes an answer here, so they
			// are a CARRY and not a control. Verbatim and never parsed, on the same argument the
			// quality three carry: nothing solves with them, so their text is the only form that
			// can round-trip. The value takes the rest of the line because both are two tokens
			// (`USE net.hyd`) or one path with no fixed shape.
			else if (key === 'MAP' && r[1]) { fileOptions.map = r.slice(1).join(' '); }
			else if (key === 'HYDRAULICS' && r[1]) { fileOptions.hydraulics = r.slice(1).join(' '); }
			// **AND EVERY OTHER `[OPTIONS]` LINE, WHATEVER IT SAYS.** This is the section-carry of
			// Task 553 done one level down, and it is what finally makes this class of defect
			// impossible rather than fixed for the fourth time: the branches above are the list of
			// what this page READS, and anything else is carried by DEFAULT instead of vanishing --
			// exactly the rule INP_SECTIONS_READ states for a section nobody here has heard of.
			//
			// What it catches today, all of them EPANET 2.2 options this reader never had a branch
			// for: `Pressure psi|kPa|m`, which names the
			// pressure unit; and the obsolete `Segments` and `Verify` EPANET itself now ignores.
			// What it catches tomorrow is whatever EPANET adds next, with no edit here.
			//
			// TOKENS, NEVER NUMBERS, on the same argument the quality and file options carry:
			// nothing on this page solves with any of these, so the file's own characters are the
			// only form that can round-trip (`Minimum Pressure 0.0` parsed and re-written is `0`).
			//
			// (The `Demand Model` quartet is read above since Task 762 and no longer lands here; this
			// paragraph's "demand-driven" caveat is retired with it.)
			else if (r.length) { fileOptions.other = (fileOptions.other || []).concat([r.slice()]); }
		}
		// **CARRYING A THING AND TELLING THE USER ABOUT IT ARE TWO JOBS** (Task 248.03's lesson,
		// recorded there after `[RULES]` stopped being reported the moment it started being kept).
		// These three are kept and written back, and they are still a difference: nothing on this
		// page acts on them, so a network whose chlorine decays is not being modelled here. The
		// sentence says both halves, and it is a different sentence from the one about the
		// water-quality SECTIONS -- [QUALITY], [REACTIONS], [SOURCES], [MIXING] -- every one of
		// which is now read and used (Tasks 566 and 579).
		if (Object.keys(qualityOptions).length) {
			drop('quality-options', [], Object.keys(qualityOptions).length);
		}
		// **CARRIED AND STILL REPORTED**, the same two jobs. Both name a file this page cannot
		// open, and a user who saves an `.inp` from here and moves it will find those lines
		// pointing at nothing -- which is a fact about their file worth one sentence.
		// **THE COUNT IS OF THE TWO THAT NAME A FILE, AND `other` IS DELIBERATELY NOT IN IT.** The
		// sentence this code reaches says "this file points at another file beside it", which is
		// true of `Map` and `Hydraulics` and false of everything the catch-all above holds. Saying
		// it about a `Demand Model` line would be a worse report than none.
		var namedFiles = (fileOptions.map ? 1 : 0) + (fileOptions.hydraulics ? 1 : 0);
		if (namedFiles) {
			drop('file-options', [], namedFiles);
		}
		// **THE DEMAND MODEL NEEDS NO SENTENCE ANY MORE** (Task 762): `Demand Model PDA` is read into
		// Settings and solved by the EPANET engine, so the file and the page agree. Only the lines
		// this reader still has no branch for are counted.
		var otherCount = (fileOptions.other || []).length;
		if (otherCount) { drop('other-options', [], otherCount); }

		// **THE FILE'S OWN `Pressure` UNIT IS NOT HONOURED, SO IT IS REPORTED** (Task 762). This reader
		// takes every pressure in the file (valve settings, emitters, the pressure-driven limits) as
		// psi for a US flow unit and metres otherwise. A `Pressure KPA` line that says otherwise
		// would be misread in silence, and honouring it would mean changing how PRV and emitters
		// are read, which is beyond this task. The line is kept and written back.
		(fileOptions.other || []).forEach(function (o) {
			var u;
			if (!/^PRESSURE$/i.test(o[0] || '') || /^EXPONENT$/i.test(o[1] || '') || !o[1]) { return; }
			u = o[1].toUpperCase();
			var sysUs = (FLOW_UNITS[flowKey] || FLOW_UNITS.GPM).system === 'us';
			if (u !== (sysUs ? 'PSI' : 'METERS') && !(!sysUs && u === 'M')) { drop('pressure-unit', [], u); }
		});

		var fu = FLOW_UNITS[flowKey];
		if (!fu) { drop('unknown-flow-units', [], flowKey); fu = FLOW_UNITS.GPM; flowKey = 'GPM'; }
		var us = fu.system === 'us',
			lenSI = us ? FT : 1,            // file length unit -> m
			diaSI = us ? IN : MM,           // file pipe-diameter unit -> m
			headSI = us ? FT : 1,           // file elevation/head unit -> m
			pressSI = us ? PSI_M : 1,       // file PRESSURE unit -> m of water (emitters, PRV/PSV)
			qSI = fu.toSI;

		// **THE HEAD LOSS FORMULA IS THE FILE'S** (audit 2026-11, F1). The page computes all three of
		// EPANET's (H-W, D-W, C-M) in both engines, so docFromInp() takes the method from
		// `headloss` below and a supported word is no difference at all. The roughness numbers
		// cross as written and are read in EPANET's own unit for that formula: a C for H-W, a
		// Manning n for C-M, and for D-W millimetres in an SI file and MILLIFEET in a US one
		// (EPANET 2.2 manual, Network Data). Only a word EPANET itself refuses (its error 213) is
		// still reported, and the roughness is then read as H-W's C.
		if (!HEADLOSS_METHOD[headloss]) { drop('headloss-formula', [], headloss); }

		// ---- [PATTERNS] and [TIMES] (ROADMAP Tasks 248.01, 248.02) ----
		//
		// THE ARITHMETIC IS NOT HERE. js/lpn-patterns.js owns what a pattern MEANS -- the wrap, the
		// pattern-start offset, the [TIMES] defaults, the four control sentences -- and this file
		// owns only what the file SAYS. Two files, one subject, and the split is the same one
		// lpn-geom.js draws: the pure half is testable without a file and the reading half without
		// a browser.
		//
		// **A MISSING js/lpn-patterns.js DEGRADES, IT DOES NOT THROW.** The page loads its scripts
		// in a fixed order and a forgotten tag would otherwise take the whole importer down for a
		// section that is not even the point of the file. So the sections are reported as unread,
		// exactly as they were before Task 248, and the reason is named in the report rather than
		// left for somebody to notice.
		var haveClock = typeof EngCalcs.lpnParseControl === 'function' &&
			typeof EngCalcs.lpnTimesDefaults === 'function';
		if (!haveClock) {
			// Exactly the pre-Task-248 report, section by section, so a page that has not yet added
			// the script tag behaves as it always did rather than telling every user about a
			// section their file does not contain.
			if (seen.PATTERNS) { drop('patterns', [], 'lpn-patterns.js not loaded'); }
			if (seen.CONTROLS) { drop('controls', [], 'lpn-patterns.js not loaded'); }
			if (seen.TIMES) { drop('extended-period', [], 'lpn-patterns.js not loaded'); }
		}

		var patterns = [], patternIndex = {}, times = null, controls = [];
		// Comment lines in [PATTERNS] that no pattern can keep (the controls' are lostCtlComments below).
		// Reported at the end as one `comments` difference.
		var lostPatternComments = [];
		rows = rawSections.PATTERNS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			// **THE ID REPEATS AND THE MULTIPLIERS CONCATENATE.** Net3's pattern 1 is four lines of
			// six values and is one 24-hour pattern, not four patterns of six; a reader that
			// replaced instead of appending would keep only the last six hours of the day.
			var pat = patternIndex[r[0]];
			if (!pat) {
				pat = { id: r[0], multipliers: [] };
				patterns.push(pat); patternIndex[r[0]] = pat;
			}
			// **THE DESCRIPTION IS THE LAST WHOLE-LINE COMMENT DIRECTLY ABOVE A RUN'S FIRST ROW**,
			// exactly as EPANET's toolkit reads it (input2.c overwrites `LineComment` on each comment
			// line and a blank line empties it; input3.c patterndata() takes it only when the row
			// starts a run and the pattern has none yet). So in Net3, `;ID Multipliers` above
			// `;General Default Demand Pattern` is a column heading and the second line is pattern
			// 1's description. Every OTHER comment above a pattern's first row -- that heading, or a
			// block a blank line separates -- is kept as `head` and written back where it stood.
			// A comment anywhere a pattern cannot keep it is REPORTED, never dropped in silence.
			var runStart = (i === 0 || rows[i - 1][0] !== r[0]);
			if (r.preLines) {
				var psp = EngCalcs.lpnInpSplitPre(r.preLines, true),
					pnote = psp.desc.length ? EngCalcs.lpnInpDescFromLinesAbove(psp.desc) : '';
				if (!pnote) { psp.head = psp.head.concat(psp.desc); }
				if (runStart && !pat.note && pnote) {
					pat.note = pnote; pnote = '';
					if (psp.desc.length === 1) { EngCalcs.lpnDescTokSet(pat, 'note', psp.desc[0].replace(/^\s*;/, ''), pat.note); }
				}
				if (runStart && pat.multipliers.length === 0 && EngCalcs.lpnInpHasComment(psp.head)) {
					pat.head = psp.head;
				} else {
					lostPatternComments = lostPatternComments.concat(psp.head);
				}
				if (pnote) { lostPatternComments = lostPatternComments.concat(psp.desc); }
			}
			// A trailing comment on a pattern row means nothing to EPANET (input2.c replaces it
			// with the line comment in [PATTERNS]) and has nowhere to go in six-per-line rows.
			if (EngCalcs.lpnDescText(r.cmt)) { lostPatternComments.push(';' + r.cmt); }
			for (var pj = 1; pj < r.length; pj++) {
				var pv = parseFloat(r[pj]);
				if (!isFinite(pv)) { continue; }
				// A multiplier's own text, keyed by its position in the CONCATENATED series -- so
				// `m5` is the sixth value of the pattern however many lines it took to write. `.76`
				// and `1.10` are both in Net3 and neither survives String(parseFloat()).
				mergeTok(pat, 'm' + pat.multipliers.length, r[pj], pv);
				pat.multipliers.push(pv);
			}
		}

		// **THE SAME PATTERN OR CURVE ID IN TWO SEPARATE PLACES** (Task 859). Only a hand-edited file
		// does it. EPANET finds the pattern or curve by ID (input3.c patterndata(), curvedata():
		// `findpattern()`, `findcurve()`) and appends the later rows to the first object, so the two
		// runs are ONE pattern or curve; this reader does the same (patternIndex, curveRecord), and
		// the report says so. Each entry reads "Pattern PAT1 (lines 12 and 40)": the id and the first line of each run.
		function duplicateRuns(sectionRows, entryKey, entryFallback) {
			var pcf = EngCalcs.pageConfig || {};
			function say(lines) {
				var n = lines.length, and = pcf.lpn_inp_dup_and || ' and ', comma = pcf.lpn_inp_dup_comma || ', ';
				return n < 2 ? lines.join('') : lines.slice(0, n - 1).join(comma) + and + lines[n - 1];
			}
			var runs = {}, order = [], prev = null, k, row;
			for (k = 0; k < sectionRows.length; k++) {
				row = sectionRows[k];
				if (!row[0]) { continue; }
				if (row[0] !== prev) {
					if (!runs[row[0]]) { runs[row[0]] = []; order.push(row[0]); }
					runs[row[0]].push(row.line);
				}
				prev = row[0];
			}
			return order.filter(function (id) { return runs[id].length > 1; })
				.map(function (id) { return (pcf[entryKey] || entryFallback).replace('{id}', id).replace('{lines}', say(runs[id])); });
		}
		var dupPatterns = duplicateRuns(rawSections.PATTERNS || [], 'lpn_inp_dup_pattern_entry', 'Pattern {id} (lines {lines})'),
			dupCurves = duplicateRuns(rawSections.CURVES || [], 'lpn_inp_dup_curve_entry', 'Curve {id} (lines {lines})');
		if (dupPatterns.length) { drop('duplicate-pattern-id', dupPatterns); }
		// **A DEFAULT PATTERN THE FILE NEVER DEFINES IS NOT AN ERROR, AND IS REPORTED**. [OPTIONS]
		// Pattern only stores its token (input3.c optionchoice(), no findpattern()); adjustdata()
		// (input1.c, `i = findpattern(net, parser->DefPatID); if (i > 0) hyd->DefPat = i;`) leaves
		// the default at 0 when no such pattern exists, so every demand with a blank pattern column
		// is constant. Only a pattern named in a demand's own column is refused (error 205, input3.c
		// juncdata(), demanddata()). Hence the difference is reported here and nothing is refused.
		if (haveClock && defaultPattern && !patternIndex[defaultPattern]) { drop('missing-default-pattern', [defaultPattern]); }
		if (dupCurves.length) { drop('duplicate-curve-id', dupCurves); }

		// [TIMES] values are DURATIONS AND CLOCK TIMES, not plain numbers -- `24:00` is 86400
		// seconds and parseFloat says 24 -- so mergeTok cannot hold their text and they keep their
		// own `text` bag, read back through EngCalcs.lpnTimeText(). Same rule, different parser.
		rows = rawSections.TIMES || [];
		if (haveClock) {
			times = EngCalcs.lpnTimesDefaults();
			times.text = {};
			for (i = 0; i < rows.length; i++) {
				r = rows[i];
				if (!r[0]) { continue; }
				// EPANET's keywords are one or two words ('Duration', 'Pattern Timestep'), matched
				// with the spaces squeezed out so 'PatternTimestep' and 'PATTERN TIMESTEP' agree.
				var tk1 = (r[0] || '').toUpperCase(),
					tk2 = tk1 + (r[1] || '').toUpperCase(),
					twoWord = !!EngCalcs.lpnTimesKeys[tk2],
					field = twoWord ? EngCalcs.lpnTimesKeys[tk2] : EngCalcs.lpnTimesKeys[tk1],
					vals = twoWord ? r.slice(2) : r.slice(1),
					secs;
				// Statistic is a word, not a time: carried as `times.statistic`, with the file's own
				// spelling beside it, and written back by the exporter (Task 735). A word that is
				// none of the five is kept verbatim in `text` and written back as it came.
				if (tk1 === 'STATISTIC') {
					if (r[1]) {
						var sv = EngCalcs.lpnParseStatistic(r[1]);
						if (sv) { times.statistic = sv; }
						times.text.statistic = r[1];
					}
					continue;
				}
				if (!field) { continue; }
				secs = EngCalcs.lpnParseTime(vals);
				if (secs === null) { continue; }
				times[field] = secs;
				times.text[field] = vals.join(' ');
			}
		}

		// **THE TRAILING COMMENT, READ AS THE ELEMENT'S DESCRIPTION** (Task 674). Six sections mean
		// a description by it -- [JUNCTIONS], [RESERVOIRS], [TANKS], [PIPES], [PUMPS], [VALVES] --
		// and every other read section that means something by a comment already reads its own:
		// [DEMANDS] a demand category, [CURVES] a `;PUMP:`-style type line. So this is called at
		// those six sites and nowhere else, rather than applied to every row from the main loop,
		// where it would give [CONTROLS], [PATTERNS], [OPTIONS] and [STATUS] a description nothing
		// means by them. See EngCalcs.lpnDescText for what is refused.
		// EPANET's own writer emits a bare trailing `;` on every row of Net1/2/3, so an EMPTY
		// comment must read as no description at all -- which is what lpnDescText's trim gives.
		function readDesc(el, r) {
			var d = EngCalcs.lpnDescJoin(r.cmt, r.more);
			if (d) {
				el.desc = d;
				if (!(r.more && r.more.length)) { EngCalcs.lpnDescTokSet(el, 'desc', r.cmt, d); }
			}
			return el;
		}
		// ---- nodes ----
		var nodes = [], nodeIndex = {};
		function addNode(n) { nodes.push(n); nodeIndex[n.id] = n; return n; }

		rows = rawSections.JUNCTIONS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			var jn = addNode({
				id: r[0], type: 'junction', x: 0, y: 0,
				elev: num(r[1]),
				// The multiplier is dimensionless, so applying it here keeps the number in the
				// file's own flow unit.
				// **NOT MULTIPLIED BY `Demand Multiplier`** (Task 553). It used to be, and that made
				// the stored number one nobody typed: a file stating 189.95 with a multiplier of
				// 2.5 came in as 474.875, and came back out of the exporter as 474.875 -- the
				// user's own characters spent, which is the one thing CLAUDE.md's file rule forbids
				// outright. The multiplier is now carried in `hydraulics` and applied where every
				// other scaling is, at resolvedDemand().
				demand: num(r[2]),
				emitter: 0
			});
			mergeTok(jn, 'elev', r[1], jn.elev);
			// Keeps no token when the multiplier is not 1: the text says the file's number and the
			// field now holds a scaled one, so mergeTok's own second test refuses it. Nothing here
			// has to know that -- see its comment.
			mergeTok(jn, 'demand', r[2], jn.demand);
			// THE REFERENCE IS KEPT, and the difference is still REPORTED: the pattern is on the
			// junction now, but no solve reads it yet (the solve is one moment, ROADMAP Task 248),
			// so at t=0 this page still shows the base demand where EPANET shows the base demand
			// times the pattern's first multiplier. That is a real difference until the run does,
			// and the importer's contract is to name every one of them.
			// null means "the column was blank", NOT "no pattern": the document-level
			// `defaultPattern` above applies. The resolution is the CALLER's -- storing the default
			// here would put a number the file never wrote on this junction into a field labelled
			// as the file's, which is the confusion CLAUDE.md's number rule is about. Read it as
			// `jn.demandPattern || parsed.defaultPattern`.
			readDesc(jn, r);
			jn.demandPattern = r[3] || null;
			if (r[3]) { drop('demand-pattern', [r[0]], r[3], 'node'); }
		}

		rows = rawSections.RESERVOIRS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			// **EPANET's reservoir column is a TOTAL HEAD, so it lands in HEAD and nowhere else**
			// (ROADMAP Task 390's last open item). It used to be written into the elevation as
			// well, on the reasoning that a reservoir's water surface sits at its ground -- which
			// is a fact about a reservoir somebody DREW, not one this file states. An `.inp` says
			// where the water surface is and says nothing whatever about the ground, so writing a
			// ground elevation from it put a number the user never supplied into a field labelled
			// as theirs. The solve is identical either way: reservoirHead() reads the head.
			//
			// What follows from it is that an imported reservoir has NO elevation, so its pressure
			// is not knowable and is shown as blank rather than as zero. That is the honest reading
			// of the file, and it is the shape this whole task is about: one field, one meaning.
			var rn = addNode({ id: r[0], type: 'reservoir', x: 0, y: 0, head: num(r[1]) });
			// One token for one column, under the name the DOCUMENT stores it as.
			readDesc(rn, r);
			mergeTok(rn, 'head', r[1], rn.head);
			rn.headPattern = r[2] || null;
			if (r[2]) { drop('head-pattern', [r[0]], r[2], 'node'); }
		}

		// TANKS ARE IMPORTED AS TANKS, never as a reservoir at their initial level -- that
		// substitution would silently turn a storage element into an infinite source.
		//
		// [TANKS] is  ID  Elev  InitLvl  MinLvl  MaxLvl  Diam  MinVol  [VolCurve]  [Overflow].
		// EVERY LENGTH HERE IS IN THE FILE'S LENGTH UNIT, THE DIAMETER INCLUDED -- unlike a pipe
		// diameter two sections later, which is in inches or millimetres. MinVol is a VOLUME, so it
		// is the length unit cubed.
		rows = rawSections.TANKS || [];
		var volCurveIds = [], volCurveNames = [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			var tn = addNode({
				id: r[0], type: 'tank', x: 0, y: 0,
				elev: num(r[1]),
				level: num(r[2]),
				minLevel: num(r[3]),
				maxLevel: num(r[4]),
				diameter: num(r[5]),
				// The solve reads `head`, and at the instant a steady-state solve describes, the
				// water surface is the bottom plus the initial level. See EngCalcs.lpnIsFixedHead.
				// DERIVED, so it gets no token: it is a number we computed, and the whole point of
				// the split is that such a number never carries the user's text.
				head: num(r[1]) + num(r[2])
			});
			readDesc(tn, r);
			mergeTok(tn, 'elev', r[1], tn.elev);
			mergeTok(tn, 'level', r[2], tn.level);
			mergeTok(tn, 'minLevel', r[3], tn.minLevel);
			mergeTok(tn, 'maxLevel', r[4], tn.maxLevel);
			mergeTok(tn, 'diameter', r[5], tn.diameter);
			// **MinVol (column 7) AND Overflow (column 9) ARE THE FILE'S** (audit 2026-11, F2). They
			// were read past in silence and the row came back out as `... 0`. MinVol is a volume in
			// the file's length unit cubed, kept with its own characters like every number here;
			// Overflow is kept as the word the file wrote (`YES`, `no`) because it is carried, never
			// computed with, and the ninth column cannot be written without the eighth, so a `*`
			// placed there is remembered as the file wrote it. Both engines read them from the model
			// (js/lpn-epanet.js, js/lpn-native-run.js), which docs' assembleModel() fills.
			if (r[6] !== undefined && isFinite(parseFloat(r[6]))) {
				tn.minVol = mergeTok(tn, 'minVol', r[6], num(r[6]));
			}
			if (r[8] !== undefined && r[8] !== '') {
				tn.overflow = r[8];
				if (r[7] === '*' || r[7] === '0') { tn.volColumn = r[7]; }
			}
			// A VOLUME CURVE makes the tank non-cylindrical, and this page holds only a diameter.
			// The level -> head relationship a steady-state solve uses is unaffected (the surface is
			// still Elev + InitLvl), so the imported network solves identically; what is lost is how
			// the level would MOVE over time, which matters once extended-period simulation lands.
			// Reported rather than faked, per this module's whole contract.
			// **THE TANK KEEPS THE NAME** (Task 586). Nothing here USES a volume curve yet -- the
			// level-to-volume relationship an extended-period run integrates is separate arithmetic,
			// and its own task -- but the reference is the user's and dropping it wrote a `[TANKS]`
			// row that silently lost a column. Base-owned, on the same limb as `tankDiameter`: a
			// scenario changes operating state, not what was built.
			if (r[7] && r[7] !== '*' && r[7] !== '0') {
				volCurveIds.push(r[0]); volCurveNames.push(r[7]);
				tn.volCurve = r[7];
			}
		}
		if (volCurveIds.length) { drop('tank-volume-curve', volCurveIds, null, 'node'); }

		// ---- demand categories ----
		// [DEMANDS] REPLACES the [JUNCTIONS] demand rather than adding to it, measured rather than
		// assumed: a junction with 100 in [JUNCTIONS] and rows of 50 and 25 in [DEMANDS] is reported
		// by the real engine as 75, not 175 (checked against js/vendor/epanet-js.js). Adding instead
		// of replacing inflates every multi-category junction in silence.
		// **THE CATEGORIES ARE KEPT, ONE ROW EACH** (Task 468). They used to be SUMMED into this
		// page's single demand and the loss reported as `demand-categories`; a junction now holds
		// an ordered LIST of (base, pattern, category) rows, so there is nothing to report and
		// nothing thrown away. `50 gpm residential + 20 gpm irrigation` is how a demand is actually
		// assembled, and two categories on two patterns are two daily shapes no single row can say.
		//
		// ROW 0 LANDS ON THE JUNCTION'S OWN `demand` / `demandPattern` FIELDS and the rest ride in
		// `extraDemands`. That asymmetry is deliberate and is EPANET's own: its property sheet
		// shows category 1 as the junction's Base Demand and the rest behind a categories editor.
		// It is what makes a one-category junction -- every junction in Net1, Net2 and Net3 -- come
		// out of here byte-for-byte the shape it always did.
		var demandNodes = [], started = {};
		rows = rawSections.DEMANDS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			var dn = nodeIndex[r[0]];
			if (!dn || dn.type !== 'junction') { continue; }
			if (!started[r[0]]) {
				started[r[0]] = true;
				demandNodes.push(dn);
				// **[DEMANDS] REPLACES THE [JUNCTIONS] DEMAND rather than adding to it** -- measured,
				// not assumed: a junction with 100 there and rows of 50 and 25 here is reported by
				// the real engine as 75 (checked against js/vendor/epanet-js.js). Adding instead of
				// replacing inflates every multi-category junction in silence. EPANET's own writer
				// makes the same statement from the other end -- it writes [JUNCTIONS] with an
				// elevation and NO demand column whenever [DEMANDS] carries one -- which is the
				// shape the exporter writes back and why no copy of the discarded column is kept.
				dn.demandItemized = true;
				dn.demands = [];
			}
			// A row is its own record with its own token bag, so mergeTok()'s three conditions
			// apply to a category's base exactly as they apply to a junction's elevation.
			var drow = {
				// Unmultiplied, for the reason given at the [JUNCTIONS] column above.
				base: num(r[1]),
				// null means the column was blank, which is NOT "no pattern" -- [OPTIONS] Pattern
				// applies, exactly as it does for the [JUNCTIONS] column. Same resolution, made by
				// the same caller.
				pattern: r[2] || null,
				// **WHO, NOT WHAT KIND** (Tom, 2026-08-21). The pattern is the type of user
				// ("residential"); the category is the user ("Elm Acres", "Taco Bell 354"). Nothing
				// validates it and nothing indexes it, because it is a name and not a key -- EPANET
				// validates nothing here either and runs happily with varying text on one pattern.
				category: r.cmt || null
			};
			mergeTok(drow, 'base', r[1], drow.base);
			dn.demands.push(drow);
			if (r[2]) { drop('demand-pattern', [r[0]], r[2], 'node'); }
		}
		for (i = 0; i < demandNodes.length; i++) {
			var dnode = demandNodes[i], first = dnode.demands[0] || { base: 0, pattern: null, category: null };
			dnode.demand = first.base;
			// mergeTok SETS OR REMOVES: handing it the row's kept token restores the file's own
			// text, and handing it nothing (because String(value) already said it) clears the
			// [JUNCTIONS] column's stale token off this field. Neither case needs a caller to know
			// which one it is in.
			mergeTok(dnode, 'demand', first.tok ? first.tok.base : null, dnode.demand);
			dnode.demandPattern = first.pattern;
			dnode.demandCategory = first.category;
			dnode.extraDemands = dnode.demands.slice(1);
			delete dnode.demands;
		}

		// ---- emitters ----
		// THE ONE QUANTITY STILL CONVERTED TO SI, and it is the exception that proves the rule: an
		// emitter coefficient is a DERIVED quantity (flow per pressure^gamma), this page has no
		// selector for it and never displays it, so there is no file unit for it to be returned in
		// and no display round trip for a conversion to spoil. EPANET states it per unit of
		// PRESSURE (psi under US units, metres under SI); js/lpn-solver.js wants it per unit of
		// HEAD in metres, with flow in m3/s. Both scales move.
		rows = rawSections.EMITTERS || [];
		var emitterIds = [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			var en = nodeIndex[r[0]];
			if (!en) { continue; }
			en.emitter = num(r[1]) * qSI / Math.pow(pressSI, emitterExponent);
			emitterIds.push(r[0]);
		}
		// Imported rather than dropped -- an emitter changes the answer, so removing it would be
		// the silent-data-loss this module exists to avoid. But nothing in the UI can show or edit
		// one yet (see the note at settings.emitterExponent), so the user is told it is there.
		if (emitterIds.length) { drop('emitters-not-editable', emitterIds, null, 'node'); }

		// ---- links ----
		var links = [], linkIndex = {};

		rows = rawSections.PIPES || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			var st = (r[7] || 'OPEN').toUpperCase();
			// A CHECK VALVE IS KEPT (status 'cv'): a pipe that passes flow only from its start node
			// to its end node, solved by either engine and written back as CV.
			var pipe = {
				id: r[0], type: 'pipe', from: r[1], to: r[2],
				length: num(r[3]),                    // stays in the FILE's length unit -- see header
				diameter: num(r[4]),                  // stays in the FILE's pipe-diameter unit
				roughness: num(r[5]),                 // dimensionless C for H-W; see headloss note
				k: num(r[6]),
				status: st === 'CLOSED' ? 'closed' : st === 'CV' ? 'cv' : 'open',
				verts: []
			};
			readDesc(pipe, r);
			mergeTok(pipe, 'length', r[3], pipe.length);
			mergeTok(pipe, 'diameter', r[4], pipe.diameter);
			mergeTok(pipe, 'roughness', r[5], pipe.roughness);
			mergeTok(pipe, 'k', r[6], pipe.k);
			links.push(pipe); linkIndex[pipe.id] = pipe;
		}

		// ---- [CURVES], READ IN FULL AND KEPT AS DOCUMENT OBJECTS (Task 586) ----------------------
		//
		// **A CURVE IS A THING THE DOCUMENT HOLDS, NOT A PROPERTY OF WHATEVER REFERENCES IT.** Every
		// row of the section becomes one record in `curveList` -- id, points, the file's own lines,
		// and what KIND of curve the file's own references say it is. The three loops below stamp
		// that kind as they resolve their references, which is why this list is built first and
		// classified afterwards.
		//
		// **EVERY POINT, AND THE FILE'S OWN TEXT WITH IT.** Until this task a pump head curve of
		// more than three points was sampled at its ends and middle on the way in and re-sampled off
		// our own fitted curve on the way out, so a five-point manufacturer's curve was rewritten
		// twice and the user's numbers never came back. Nothing here samples now: the fit is derived
		// at the solver handoff, from the library curve, and the document holds what the file said.
		//
		// **AND A CURVE NOBODY REFERENCES IS KEPT TOO.** A tank volume curve used to be read into a
		// local map, used for nothing and never written back -- silent loss in the one module whose
		// contract is that there is none. It arrives as `kind: 'generic'` (or `'volume'`) and goes
		// back out as its own characters.
		var curves = {}, curveList = [], curveById = {};
		function curveRecord(name) {
			var c = curveById[name];
			if (!c) {
				// `generic` is EPANET's own G_CURVE: a curve whose type neither its file nor any
				// reference states. The four REAL types are PUMP, EFFICIENCY, VOLUME and HEADLOSS,
				// and they are the whole of EPANET's set (Tom, 2026-09-05).
				c = { id: name, kind: 'generic', points: [], src: [] };
				curveById[name] = c;
				curveList.push(c);
			}
			return c;
		}
		// The file's own `;TYPE:` comment, which BEATS any inference: it is a statement, where a
		// reference is a deduction, and it is the only thing that can type an unreferenced curve.
		function curveTyped(name, typeLine) {
			var c = curveById[name];
			if (!c || !typeLine || c.stated) { return; }
			c.kind = INP_CURVE_TYPE[typeLine.type] || 'generic';
			c.stated = true;
			var cnote = EngCalcs.lpnDescJoin(typeLine.note, typeLine.more);
			if (cnote) { c.note = cnote; }
		}
		function curveKind(name, kind) {
			if (!name || !curveById[name]) { return; }
			// FIRST CLAIM WINS, and the FILE'S OWN STATEMENT wins over any of them. A file naming one
			// curve as both a head curve and an efficiency curve is malformed; picking the later
			// reading would make the answer depend on section order.
			if (curveById[name].stated) { return; }
			if (curveById[name].kind === 'generic') { curveById[name].kind = kind; }
		}
		rows = rawSections.CURVES || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			var crec = curveRecord(r[0]);
			// The type comment goes into `src` AHEAD of the row it describes, so a curve nobody
			// edited writes its own line back with the rest of its own characters.
			if (r.typeLine) {
				curveTyped(r[0], r.typeLine);
				// A type line an early Task 806 build continued on `;|` lines goes back as the one line
				// it now is, its line breaks as "\P" (lpnDescText()).
				if (!crec.src.length) {
					crec.src.push(r.typeLine.rawMore.length
						? ';' + r.typeLine.type + ': ' + EngCalcs.lpnDescInline(EngCalcs.lpnDescJoin(r.typeLine.note, r.typeLine.more))
						: r.typeLine.raw);
				}
			}
			if (r.raw) { crec.src.push(r.raw); }
			if (r.length < 3) { continue; }
			var cx = num(r[1]), cy = num(r[2]);
			if (!isFinite(cx) || !isFinite(cy)) { continue; }
			if (!curves[r[0]]) { curves[r[0]] = []; }
			// File flow unit and file head unit, matching every other number here.
			curves[r[0]].push([cx, cy]);
			// **THE TOKEN, KEPT PER COORDINATE** (Task 586). `mergeTok` keys a record by field name,
			// and a curve's fields are its coordinates, so the key is the point's index and its axis.
			// Without this `220.0` comes back as `220` -- the same 9.3% of Net1/2/3's tokens the
			// element fields already keep, on the one section that used to keep none.
			crec.points.push([cx, cy]);
			mergeTok(crec, (crec.points.length - 1) + 'x', r[1], cx);
			mergeTok(crec, (crec.points.length - 1) + 'y', r[2], cy);
		}
		// [TANKS] is read BEFORE this section, so the volume curves it named are stamped here
		// rather than there -- the records did not exist yet when the tank row was read.
		volCurveNames.forEach(function (nm) { curveKind(nm, 'volume'); });

		rows = rawSections.PUMPS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			var pump = { id: r[0], type: 'pump', from: r[1], to: r[2], curvePoints: [], verts: [] },
				j, kw;
			for (j = 3; j < r.length; j++) {
				kw = (r[j] || '').toUpperCase();
				if (kw === 'HEAD' && r[j + 1]) {
					// **A PUMP HOLDS A REFERENCE, AND THE CURVE ITSELF IS THE DOCUMENT'S** (Task
					// 586). The name is the user's own label, it is never arithmetic, and it is now
					// the whole of what the pump stores about its curve -- so Net3's curves `1` and
					// `2` stay `1` and `2`, and a five-point curve keeps all five points because
					// nothing on this path truncates one any more.
					// EPANET (input3.c pumpdata()) keeps the LAST of POWER and HEAD on a row; the other is discarded, and said so.
					if (pump.power !== undefined) { delete pump.power; if (pump.tok) { delete pump.tok.power; } drop('pump-power-and-curve', [r[0]], r[j + 1], 'link'); }
					pump.curveId = r[j + 1];
					curveKind(r[j + 1], 'head');
					if (!(curves[r[j + 1]] || []).length) { drop('pump-curve-missing', [r[0]], r[j + 1], 'link'); }
					j++;
				} else if (kw === 'POWER') {
					// **A CONSTANT-POWER PUMP KEEPS ITS POWER AS THE FILE STATED IT** (kW in an SI file, hp in a US one,
					// which is the unit the page shows it in -- EngCalcs.lpnPowerUnit), token and all, so an unedited
					// export writes back what came in. Both solvers run EPANET's own law for it (EngCalcs.lpnPowerPumpCoeffs).
					// A value EPANET refuses (not a number above 0, input3.c pumpdata() error 202) is reported by name and kept
					// verbatim (`powerRaw`), so the export writes the file's own text back and both engines refuse the pump by
					// name (EngCalcs.lpnDiagnose, 'pump-power-invalid'), as EPANET refuses the file.
					var pw = num(r[j + 1], 0);
					if (pw > 0) {
						if (pump.curveId) { drop('pump-power-and-curve', [r[0]], pump.curveId, 'link'); delete pump.curveId; }
						pump.power = mergeTok(pump, 'power', r[j + 1], pw);
					} else {
						drop('pump-power-invalid', [r[0]], r[j + 1], 'link');
						pump.powerRaw = String(r[j + 1] === undefined ? '' : r[j + 1]);
					}
					j++;
				} else if (kw === 'SPEED') {
					// A RELATIVE SPEED, dimensionless: 1 is the curve as drawn, 0.9 is the same
					// pump turning slower. It scales the curve as h = s^2 h0 - a (Q/s)^b, which is
					// EPANET's own law and the one js/looped-network.js applies at the solve.
					// The token is kept beside it like every other number the file states, so a
					// `1.20` comes back out as `1.20`.
					pump.speed = num(r[j + 1], 1);
					mergeTok(pump, 'speed', r[j + 1], pump.speed);
					if (pump.speed !== 1) { drop('pump-speed', [r[0]], r[j + 1], 'link'); }
					j++;
				} else if (kw === 'PATTERN') {
					// A pump SCHEDULE: the multiplier series is a speed, not a demand, which is
					// why js/lpn-patterns.js knows nothing about what a pattern is for.
					pump.speedPattern = r[j + 1] || null;
					if (r[j + 1]) { drop('pump-pattern', [r[0]], r[j + 1], 'link'); }
					j++;
				}
			}
			readDesc(pump, r);
			links.push(pump); linkIndex[pump.id] = pump;
		}

		// VALVES ARE IMPORTED AS VALVES. Four of the five types are real elements, and the split
		// that remains is about WHICH ENGINE, not about what we can hold:
		//   - TCV        a throttle: a minor loss on a zero-length link, so it solves in either
		//                engine (EngCalcs.lpnLinkK).
		//   - PRV/PSV/FCV  active controls whose open/active/closed state comes out of the solve.
		//                Imported in full and solved in either engine since Task 733. Filtered out of
		//                the loss report (LPN_INP_NOT_A_LOSS) because nothing was lost.
		//   - PBV/GPV    imported as valves of their own type (Task 248, below): a PBV with its
		//                pressure drop, a GPV with its head-loss curve. Either engine since Task 733
		//                phase 2.
		//
		// SETTING UNITS DIFFER BY TYPE and are fixed by the file's own flow-unit keyword, exactly
		// as on the writing side (js/lpn-epanet.js): a PRV/PSV setting is a PRESSURE (psi in a US
		// file, metres of water in an SI one), an FCV setting is a FLOW, a TCV setting is
		// dimensionless. Reading a psi as a metre is a factor of 1.42 and the network still solves.
		// A setting is handed back exactly as the file wrote it, like everything else here, so
		// there is no conversion function -- only a rule about which unit the number is IN, and
		// `settingUnit` states it so a caller never has to re-derive the type table. A [STATUS]
		// line can override a valve's setting, and reads the same way.
		function valveSettingUnit(type) {
			if (type === 'PRV' || type === 'PSV' || type === 'PBV') { return 'press'; }
			if (type === 'FCV') { return 'flow'; }
			return null;   // TCV is dimensionless; a GPV's "setting" is a curve id, not a number.
		}

		rows = rawSections.VALVES || [];
		var tcvIds = [], activeValveIds = [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if (!r[0]) { continue; }
			var vtype = (r[4] || '').toUpperCase(),
				vdia = num(r[3]),
				setting = num(r[5]),
				vloss = num(r[6]),
				vlink;
			// LENGTH ZERO on every one of these, and that is exact rather than approximate: a valve
			// has no length in EPANET, and EngCalcs.lpnResistance returns r = 0 for a zero-length
			// link while the minor-loss term (k V^2 / 2g) is computed from k and diameter alone. So
			// no friction is ever smuggled in by giving a valve a plausible-looking length.
			// A valve with no diameter of its own would divide by zero in that same term, so it
			// falls back to a sensible main rather than breaking the solve.
			var vcommon = {
				id: r[0], from: r[1], to: r[2],
				length: 0,
				diameter: vdia || (us ? 8 : 200),   // in the file's pipe-diameter unit: in or mm
				roughness: 150,
				status: (r[7] || '').toUpperCase() === 'CLOSED' ? 'closed' : 'open',
				verts: []
			};
			// **PBV AND GPV ARE REAL ELEMENTS NOW** (Task 248). Both used to arrive as an open pipe
			// carrying the minor-loss column, with the control reported gone. A PBV is a fixed
			// pressure DROP -- a setting in the same unit as a PRV's -- and a GPV's head loss
			// follows a CURVE, which this page can now hold because the curve belongs to the valve
			// and is named after it (Task 248.04), exactly as a pump's does.
			//
			// **A GPV NAMING A CURVE THE FILE DOES NOT CONTAIN still arrives as a valve**, with no
			// points. It solves as an open connection and js/lpn-epanet.js reports that, which is
			// the same treatment a pump with no curve gets -- an honest empty element beats a pipe
			// wearing the wrong name.
			{
				if (vtype === 'TCV') { tcvIds.push(r[0]); } else { activeValveIds.push(r[0]); }
				// A GPV's sixth column is a curve NAME, so the points come out of [CURVES] under it
				// and there is no numeric setting at all. The NAME is what the valve keeps (Task
				// 586): a head-loss curve is a document object exactly as a pump's head curve is.
				var gcurve = vtype === 'GPV' ? (curves[r[5]] || []) : null;
				if (vtype === 'GPV' && r[5]) { curveKind(r[5], 'headloss'); }
				vlink = Object.assign({}, vcommon, {
					type: 'valve',
					valveType: vtype || 'TCV',
					setting: vtype === 'GPV' ? 0 : setting,
					settingUnit: valveSettingUnit(vtype),
					// A TCV's loss is its SETTING ALONE while it regulates: EPANET's tcvcoeff() (hydcoeffs.c)
					// replaces Km by 0.02517 x setting / d^4 for the solve. The stated minor loss is kept in k
					// and is the TCV's loss only when it is fixed OPEN (setting unset: [STATUS] Open, or a control
					// or rule that opens it), where tcvcoeff() leaves Km as read. EngCalcs.lpnLinkK is the one
					// place that rule lives.
					k: vloss
				});
				if (vtype === 'GPV' && r[5]) {
					vlink.curveId = r[5];
					if (!gcurve.length) { drop('gpv-curve-missing', [r[0]], r[5], 'link'); }
				}
			}
			// A valve's diameter falls back to a plausible main when the column is blank, a number WE chose,
			// so mergeTok refuses its column's text on its own and needs no branch here. A TCV's k is the
			// stated column, kept (it is the loss when the valve is fixed open).
			mergeTok(vlink, 'diameter', r[3], vlink.diameter);
			mergeTok(vlink, 'k', r[6], vlink.k);
			if (vlink.type === 'valve') { mergeTok(vlink, 'setting', r[5], vlink.setting); }
			readDesc(vlink, r);
			links.push(vlink); linkIndex[vlink.id] = vlink;
		}
		if (tcvIds.length) { drop('valve-tcv', tcvIds, null, 'link'); }
		// ---- THE GROUPING COMMENTS (Task 822) ----
		// Read after every link kind is in, the valves last, so a Valve+ finds its valve.
		// A pipe named by `;VIRTUAL:` comes back virtual; an assembly comes back only if every element it
		// names is in the file as the right kind. One that is not is reported, never half-restored.
		markFollow.forEach(function (id) {
			var fn = nodeIndex[id];
			if (fn && fn.type !== 'reservoir') { fn.demFollow = true; }
		});
		markVirtual.forEach(function (mv) {
			var vp = linkIndex[mv.id], tk = mv.tok;
			if (!vp || vp.type !== 'pipe') { return; }
			vp.virtual = true;
			// The stand-in row's own diameter, as the file wrote it: an UNEDITED import writes it back as it came (import to export is
			// byte-identical); only a pipe made or edited here gets the computed twice-the-widest stand-in. Dropped when the box is changed.
			vp.standDia = (vp.tok && vp.tok.diameter) || String(vp.diameter);
			// The typed numbers the stand-in row replaced, put back as the characters they were written with.
			if (tk) {
				[['length', 0], ['diameter', 1], ['roughness', 2], ['k', 3]].forEach(function (f) {
					var t = tk[f[1]];
					if (t !== undefined && t !== '' && isFinite(parseFloat(t))) { vp[f[0]] = mergeTok(vp, f[0], t, num(t)); }
				});
			}
		});
		var assemblies = [], assemblyBad = [], wellTankOld = [], assemblyKind = [];
		function isType(coll, id, type) { return !!coll[id] && coll[id].type === type; }
		markAssemblies.forEach(function (a) {
			var un, dn, wn, good, w, pipes, opt, ptf;
			if (a.kind === 'well') {
				wn = a.nodes.map(function (id) { return nodeIndex[id]; });
				// A Well is R, D, P: a reservoir and two junctions. When the third is a tank the file is a one-point Well with a tank, a form that is no
				// longer made: every element is kept and none is grouped, and it is reported.
				if (wn[0] && wn[1] && wn[2] && wn[0].type === 'reservoir' && wn[1].type === 'junction' && (wn[2].type === 'tank' ? (a.nodes.length < 4 || (wn[3] && wn[3].type === 'junction')) : (wn[2].type === 'junction' && a.nodes.length === 3)) &&
					a.links.every(function (id) { return !!linkIndex[id]; })) {
					if (wn[2].type === 'tank') { wellTankOld.push(a.links[1]); return; }
					// The two links must be a general purpose valve and a pump (a pump with no curve is written, and so read back, as a pipe: pump-no-curve-as-pipe), or it is not a Well.
					if (!isType(linkIndex, a.links[0], 'valve') || !(isType(linkIndex, a.links[1], 'pump') || isType(linkIndex, a.links[1], 'pipe'))) { assemblyKind.push(a.links[1]); return; }
					opt = a.opt || {};
					// The group's id is the outlet node's when the file says so (`ID=`), else the pump's, as a file written before Round 8 has it.
					w = { id: opt.id === a.nodes[2] ? a.nodes[2] : a.links[1], kind: 'well', nodes: a.nodes.slice(), links: a.links.slice(), staticTyped: true, _opt: opt };
					if (opt.id === a.nodes[2]) { w.idBy = 'node'; }
					pipes = String(opt.pipes || '').split(',');
					if (opt.tee || opt.tank || opt.pipes) {
						// A tee, a tank and two pipes named but of the wrong kinds: the whole grouping is dropped and reported, never half-restored.
						if (!(isType(nodeIndex, opt.tee, 'junction') && isType(nodeIndex, opt.tank, 'tank') && pipes.length === 2 && pipes.every(function (id) { return isType(linkIndex, id, 'pipe'); }))) { assemblyKind.push(a.links[1]); return; }
					}
					if (nodeIndex[opt.tee] && nodeIndex[opt.tee].type === 'junction' && nodeIndex[opt.tank] && nodeIndex[opt.tank].type === 'tank' && pipes.length === 2 &&
						pipes.every(function (id) { return !!linkIndex[id]; })) {
						w.tee = opt.tee; w.tank = opt.tank; w.branch = pipes;
						ptf = String(opt.pt || '').split(',');
						if (opt.pt !== undefined) {
							// Five fields, as written; anything else is reported and the group is not restored, never half-restored without its tank's numbers.
							if (ptf.length === 5 && ptf[4] && [ptf[0], ptf[2], ptf[3]].every(function (x) { return x !== '' && isFinite(+x); }) && (ptf[1] === '' || isFinite(+ptf[1]))) {
								w.pt = { vol: +ptf[0], on: +ptf[2], off: +ptf[3], curve: ptf[4] };
								if (ptf[1] !== '') { w.pt.pre = +ptf[1]; }
							} else { assemblyMalformed.push('PT=' + opt.pt + ' (' + a.links[1] + ')'); return; }
						}
					}
					assemblies.push(w);
				} else { assemblyBad.push(a.links[0]); }
				return;
			}
			un = nodeIndex[a.up]; dn = nodeIndex[a.down];
			good = !!un && !!dn && un.type === 'junction' && dn.type === 'junction' && a.links.every(function (id) { return !!linkIndex[id]; });
			if (good && !a.links.every(function (id) { return linkIndex[id].type === a.kind || (a.kind === 'pump' && linkIndex[id].type === 'pipe'); })) { assemblyKind.push(a.links[0]); return; }
			if (good) { assemblies.push({ id: a.links[0], kind: a.kind, up: a.up, down: a.down, links: a.links.slice() }); }
			else { assemblyBad.push(a.links[0]); }
		});
		var idFix = EngCalcs.lpnGroupIdFix(assemblies);
		assemblies = idFix.kept;
		if (idFix.clashed.length) { drop('assembly-id-clash', idFix.clashed, null, 'link'); }
		if (assemblyBad.length) { drop('assembly-unresolved', assemblyBad, null, 'link'); }
		if (wellTankOld.length) { drop('assembly-well-tank', wellTankOld, null, 'link'); }
		if (assemblyKind.length) { drop('assembly-kind', assemblyKind, null, 'link'); }
		if (assemblyMalformed.length) { drop('assembly-malformed', assemblyMalformed, null); }

		if (activeValveIds.length) { drop('valve-active', activeValveIds, null, 'link'); }

		// ---- [STATUS] overrides ----
		rows = rawSections.STATUS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			var sl = linkIndex[r[0]];
			if (!sl) { continue; }
			var sv = (r[1] || '').toUpperCase();
			if (sv === 'CLOSED') { sl.status = 'closed'; sl.fixedOpen = false; }
			// A valve stated OPEN is FIXED open to EPANET (input3.c: its setting is unset), so it never regulates and is its plain
			// minor loss. The page keeps that as `fixedOpen`, written back by both exporters and run by both engines. A TCV too:
			// its stated minor loss (k) is then its whole loss (EngCalcs.lpnLinkK).
			else if (sv === 'OPEN') {
				sl.status = 'open';
				if (sl.type === 'valve' && /^(PRV|PSV|FCV|PBV|TCV)$/.test(String(sl.valveType).toUpperCase())) { sl.fixedOpen = true; }
			}
			else if (sl.type === 'valve' && r[1] !== '' && isFinite(+r[1])) {
				// A NUMBER here is a SETTING, not a status, and for a valve that is a value this
				// page can hold -- so it is applied rather than reported as a loss. It is in the
				// same units the [VALVES] row's own setting column was, so it goes through the
				// same converter. For a PUMP a number is a speed multiplier,
				// which this page has no element for, so that case still falls through to the
				// report below.
				sl.setting = +r[1];
				sl.fixedOpen = false;
				mergeTok(sl, 'setting', r[1], sl.setting);
			}
			else { drop('link-setting', [r[0]], r[1], 'link'); }
		}

		// ---- [CONTROLS] (ROADMAP Task 248.03) ----
		//
		// The sentence shapes are parsed by js/lpn-patterns.js, which knows the grammar and nothing
		// else. WHAT THIS FILE ADDS IS THE UNITS, and they are the trap: a multiplier is
		// dimensionless, but a control's threshold and its setting are neither dimensionless nor
		// the same as each other.
		//
		//   threshold  a TANK's is a water LEVEL above its own bottom, in the file's length unit;
		//              a JUNCTION's is a PRESSURE. Told apart only by the node's TYPE. A reservoir
		//              counts as a tank here, which is EPANET's own reading -- everything that is
		//              not a junction is a level.
		//   setting    whatever a number means on THAT link: valveSettingUnit() for a valve, a
		//              dimensionless speed multiplier for a pump. Read from the same function the
		//              [VALVES] rows and the [STATUS] overrides use, so there is one type table in
		//              this file and not three.
		//
		// A control naming a link or a node the file does not contain is reported, not dropped in
		// silence and not repaired -- the same treatment a dangling link gets.
		// **A COMMENT IN [CONTROLS] IS A ROW OF ITS OWN** (Task 859; Tom, 2026-11-16, after Net3's
		// `;Lake source operates only part of the day`, which sits over two controls: *"Yes."* to making
		// each comment independent, as in EPANET's editor). A run of whole-line comments becomes one
		// `{ comment: true, lines }` item in the list, in the order the file states, and nothing guesses
		// which control it describes. `gap` is the count of blank lines the file had just before an item,
		// so an unedited section goes back out character for character. A control's own Description is
		// only a `;comment` trailing its line.
		var ctlItems = [];
		function pushCommentRows(lines, keepTrailingGap) {
			var sc = EngCalcs.lpnInpCommentRows(lines);
			sc.rows.forEach(function (cr) { ctlItems.push(cr); });
			return keepTrailingGap ? sc.gap : 0;
		}
		rows = rawSections.CONTROLS || [];
		// A control not kept leaves its end-of-line comment reported and its blank lines to the next row, so nothing vanishes silently.
		var carryGap = 0, lostCtlComments = [];
		function ctlNotKept(r, gap) {
			if (EngCalcs.lpnDescText(r.cmt)) { lostCtlComments.push(';' + r.cmt); }
			carryGap = Math.max(carryGap, gap || 0);
		}
		for (i = 0; i < rows.length; i++) {
			if (!haveClock) { lostCtlComments = lostCtlComments.concat(rows[i].preLines || []); if (EngCalcs.lpnDescText(rows[i].cmt)) { lostCtlComments.push(';' + rows[i].cmt); } continue; }
			var firstNew = ctlItems.length;
			var ctlGap = pushCommentRows(rows[i].preLines || [], true);
			if (carryGap && ctlItems.length > firstNew) { ctlItems[firstNew].gap = Math.max(ctlItems[firstNew].gap || 0, carryGap); carryGap = 0; }
			var parsedCtl = EngCalcs.lpnParseControl(rows[i]);
			if (!parsedCtl.ok) { drop('controls', [], parsedCtl.raw + ' (' + parsedCtl.error + ')'); ctlNotKept(rows[i], ctlGap); continue; }
			var ctl = parsedCtl.control, cLink = linkIndex[ctl.link];
			if (!cLink) { drop('controls', [ctl.link], ctl.raw + ' (link not in file)', 'link'); ctlNotKept(rows[i], ctlGap); continue; }
			if (ctl.action.setting !== undefined) {
				ctl.action.settingUnit = cLink.type === 'valve'
					? valveSettingUnit((cLink.valveType || '').toUpperCase())
					: null;
			}
			if (ctl.condition.kind === 'node') {
				var cNode = nodeIndex[ctl.condition.node];
				if (!cNode) { drop('controls', [ctl.condition.node], ctl.raw + ' (node not in file)', 'node'); ctlNotKept(rows[i], ctlGap); continue; }
				// 'head' and 'press' are keys of `scale` below, so a caller wanting SI
				// multiplies by scale[unit] and never re-derives which is which.
				ctl.condition.unit = cNode.type === 'junction' ? 'press' : 'head';
			}
			var trail = EngCalcs.lpnDescText(EngCalcs.lpnDescFromInline(rows[i].cmt));
			if (trail) { ctl.note = trail; ctl.noteAt = 'end'; EngCalcs.lpnDescTokSet(ctl, 'note', rows[i].cmt, trail); }
			ctlGap = Math.max(ctlGap, carryGap); carryGap = 0;
			if (ctlGap) { ctl.gap = ctlGap; }
			ctlItems.push(ctl);
		}
		if (sectionFoot.CONTROLS) {
			if (haveClock) { pushCommentRows(sectionFoot.CONTROLS, false); }
			else { lostCtlComments = lostCtlComments.concat(sectionFoot.CONTROLS); }
		}
		if (ctlItems.length) { delete ctlItems[0].gap; }
		controls = EngCalcs.lpnControlsOnly(ctlItems);
		// **A WELL'S PUMP CONTROLS** (Task 822): `ON=` and `OFF=` on the ;ASSEMBLY: line say the well wrote them. The well owns a
		// control only while the file still has exactly the sentence it would write (OPEN IF NODE tank BELOW on; CLOSED IF NODE tank
		// ABOVE off) for that pump and tank. A control edited by hand, or gone, leaves the well without that level and the control an
		// ordinary one, so the file always opens.
		assemblies.forEach(function (a) {
			var opt = a._opt, tank = a.tank, pump = a.links[1];
			if (a.kind === 'well' && !(nodeIndex[tank] && nodeIndex[tank].type === 'tank')) { opt = null; }
			delete a._opt;
			if (!opt || a.kind !== 'well') { return; }
			[['on', 'open', 'below', 'pumpOn'], ['off', 'closed', 'above', 'pumpOff']].forEach(function (k) {
				var want = parseFloat(opt[k[0]]), c;
				if (!isFinite(want)) { return; }
				c = controls.filter(function (x) {
					return !x.asm && x.link === pump && x.action && x.action.status === k[1] && x.condition && x.condition.kind === 'node' &&
						x.condition.node === tank && x.condition.cmp === k[2] && x.condition.value === want;
				})[0];
				if (c) { c.asm = a.id; a[k[3]] = want; }
			});
		});
		// **WHAT FOLLOWS THE LAST PATTERN** stays with it as `foot`, written back after it.
		(function () {
			var foot = sectionFoot.PATTERNS, last = patterns[patterns.length - 1];
			if (!foot) { return; }
			while (foot.length && !foot[0].trim()) { foot.shift(); }
			while (foot.length && !foot[foot.length - 1].trim()) { foot.pop(); }
			if (last) { last.foot = foot; }
			else { lostPatternComments = lostPatternComments.concat(foot); }
		})();
		// A comment line this page has no place for is reported, never dropped in silence (blank ones carry no words).
		function reportLost(list, code, sec) {
			var lost = list.filter(function (l) { return EngCalcs.lpnDescText(String(l).replace(/^\s*;/, '')); });
			if (lost.length) { drop(code, lost.map(function (l) { return l.trim(); }), sec); }
		}
		reportLost(lostPatternComments, 'comments', 'PATTERNS');
		reportLost(lostCtlComments, 'control-comments', 'CONTROLS');

		// ---- geometry ----
		rows = rawSections.COORDINATES || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			var cn = nodeIndex[r[0]];
			if (cn) {
				cn.x = num(r[1]); cn.y = num(r[2]);
				mergeTok(cn, 'x', r[1], cn.x);
				mergeTok(cn, 'y', r[2], cn.y);
			}
		}
		rows = rawSections.VERTICES || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			// A VERTEX IS ITS OWN RECORD and carries its own `tok`, rather than the link carrying
			// one bag for all of them: the bag is keyed by field name, and a link has as many x's
			// as it has bends.
			if (linkIndex[r[0]]) {
				var vt = { x: num(r[1]), y: num(r[2]) };
				mergeTok(vt, 'x', r[1], vt.x);
				mergeTok(vt, 'y', r[2], vt.y);
				linkIndex[r[0]].verts.push(vt);
			}
		}

		var labels = [];
		rows = rawSections.LABELS || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			// x y "text" [anchor node]. The anchor is kept: this page has the same concept, so a
			// Text object imported from an anchored EPANET label follows its node exactly as one
			// drawn here does.
			var lb = { x: num(r[0]), y: num(r[1]), text: r[2] || '', anchorNode: r[3] || null, notes: [] };
			mergeTok(lb, 'x', r[0], lb.x);
			mergeTok(lb, 'y', r[1], lb.y);
			// **AN ANCHOR NAMING SOMETHING THE FILE DOES NOT CONTAIN was silently forgotten** until
			// Task 483: the text landed as a free-floating Text at the file's own point and nothing
			// anywhere said what it had been attached to. A label carries no id of its own in the
			// file, so its notes ride on the label record and docFromInp() moves them onto the Text
			// element it mints. The anchor itself is still dropped -- there is nothing to follow --
			// but the name it named survives in the note.
			if (lb.anchorNode && !nodeIndex[lb.anchorNode]) {
				lb.notes.push({ code: 'label-anchor-missing', detail: lb.anchorNode });
				// The missing NAME rides in the ids slot so the report says which one; it is not an
				// element id, and nothing reads it as one -- a Text element takes its notes from
				// this record, never from the id map.
				drop('label-anchor-missing', [lb.anchorNode], null, 'label');
				lb.anchorNode = null;
			}
			labels.push(lb);
		}

		// A PUMP NEEDS A DIAMETER even though no head-loss term uses one. js/lpn-solver.js seeds
		// every link's starting flow from 0.3 * pi d^2 / 4, so a pump without one starts at NaN and
		// the whole network solves to NaN while still reporting ok -- the trap documented on
		// pumpCase in dev/lpn-spike/cases.js. EPANET pumps carry no diameter, so one is inherited
		// from the largest pipe the pump touches (a fair guess at the main it sits in) and falls
		// back to a plain 200 mm / 8 in main when it touches none.
		links.forEach(function (l) {
			if (l.type !== 'pump') { return; }
			var best = 0;
			links.forEach(function (o) {
				if (o.type === 'pump' || !(o.diameter > 0)) { return; }
				if (o.from === l.from || o.to === l.from || o.from === l.to || o.to === l.to) {
					best = Math.max(best, o.diameter);
				}
			});
			l.diameter = best || (us ? 8 : 200);   // file pipe-diameter unit: in or mm
		});

		// A link whose end node never appeared is a broken file, not a cut feature. Left OUT rather
		// than imported, because lpnDiagnose would only report it again as a dangling link, and a
		// drawing the user cannot repair is worse than a drawing that says what was missing.
		var dangling = [];
		links = links.filter(function (l) {
			if (nodeIndex[l.from] && nodeIndex[l.to]) { return true; }
			dangling.push(l.id);
			return false;
		});
		if (dangling.length) { drop('dangling-link', dangling, null, 'link'); }

		// ---- everything else we can only count ----
		Object.keys(REPORTABLE).forEach(function (name) {
			// VALVES is reported above, element by element, which is strictly better. TANKS is not
			// in this table at all: tanks are imported in full, so there is nothing to report.
			if (name === 'VALVES') { return; }
			if (seen[name]) { drop(REPORTABLE[name], [], seen[name]); }
		});
		// **A SECTION NO VERSION OF EPANET DOCUMENTS, AND THEREFORE NO SENTENCE CAN DESCRIBE.** It is
		// carried like the rest and reported BY NAME, because the only true thing we can say about it
		// is what the file called it. A file stating none produces no line, which is why this is
		// inside the test rather than a sentence that always shows.
		var otherSections = Object.keys(carried).filter(function (name) {
			return name !== 'RULES' && !REPORTABLE[name];
		});
		if (otherSections.length) { drop('other-sections', otherSections, null); }
		// **NO LONGER REPORTED: the run landed** (Task 248, 2026-08-18). The sentence said a file with
		// a duration describes more than this page shows, and it was true for exactly as long as a
		// solve was one moment. `js/lpn-time.js` now runs the whole period through the EPANET engine
		// and the map follows the clock, so keeping the line would be telling the user we dropped
		// something we did not. The `extended-period` case stays in inpDropText() for reports saved
		// before today.

		var backdrop = null, mapUnits = null, mapUnitsRaw = null, backdropDims = null, backdropOffset = null;
		rows = rawSections.BACKDROP || [];
		for (i = 0; i < rows.length; i++) {
			r = rows[i];
			if ((r[0] || '').toUpperCase() === 'FILE' && r[1]) {
				// The image itself is NEVER in the file -- neither `.inp` nor EPANET's binary `.net`
				// embeds it, both store only a path on somebody else's disk. So this reports the
				// name and the user attaches the picture themselves through Map, Backdrop.
				backdrop = { file: r.slice(1).join(' ') };
				drop('backdrop-not-embedded', [], backdrop.file);
			}
			// **DIMENSIONS AND OFFSET ARE READ AS NUMBERS AND ARE NEVER WRITTEN BACK FROM HERE** (Task
			// 282). They go to the page only so an image the user hands over can be placed where the
			// file says; the export writes [BACKDROP] from the attached image, not from these.
			// EPANET 2.2 manual, [BACKDROP]: DIMENSIONS is "the X and Y coordinates of the lower-left
			// and upper-right corners of the map's bounding rectangle" (LLx LLy URx URy); OFFSET is
			// "the X and Y distance that the upper-left corner of the backdrop image is offset from
			// the upper-left corner of the map's bounding rectangle", default zero.
			if ((r[0] || '').toUpperCase() === 'DIMENSIONS' && r.length >= 5) {
				var dn = [Number(r[1]), Number(r[2]), Number(r[3]), Number(r[4])];
				if (dn.every(isFinite) && dn[2] > dn[0] && dn[3] > dn[1]) { backdropDims = dn; }
			}
			if ((r[0] || '').toUpperCase() === 'OFFSET' && r.length >= 3) {
				var on = [Number(r[1]), Number(r[2])];
				if (on.every(isFinite)) { backdropOffset = on; }
			}
			// **ABSENT AND `NONE` ARE DIFFERENT FACTS, AND THEY STAY DIFFERENT HERE.** Both open an
			// XY project today, but only one of them is a file that never said anything -- EPA's own
			// Net1, Net2 and Net3 all write `UNITS None`, so treating a missing line as NONE would
			// erase the only distinction a later reader could act on. `mapUnitsRaw` is the file's own
			// token and is null ONLY when there is no UNITS line at all; a word this page does not
			// know keeps its token and leaves `mapUnits` null.
			if ((r[0] || '').toUpperCase() === 'UNITS' && r[1]) {
				mapUnitsRaw = r[1];
				mapUnits = LPN_INP_MAP_UNITS[r[1].toUpperCase()] || null;
			}
		}

		if (backdrop && backdropDims) {
			backdrop.dimensions = backdropDims;
			backdrop.offset = backdropOffset || [0, 0];
		}

		var title = titleLines.length ? titleLines[0] : '';

		// **AN EFFICIENCY CURVE IS A LIBRARY CURVE LIKE ANY OTHER** (Task 586). [ENERGY] is a
		// carried section, so the pumps' `EFFIC` rows are read back out of it here -- but only to
		// say what KIND each named curve is and to put the reference on the pump. The points
		// themselves came out of [CURVES] with everything else, so nothing is read twice.
		(function () {
			var e = EngCalcs.lpnEnergyParse ? EngCalcs.lpnEnergyParse(carried.ENERGY || []) : null;
			if (!e) { return; }
			Object.keys(e.effic).forEach(function (id) {
				var nm = e.effic[id], lk = linkIndex[id];
				curveKind(nm, 'effic');
				if (lk && lk.type === 'pump' && nm) { lk.efficCurveId = nm; }
			});
		}());

		// `stated` is a fact about this PARSE -- did the file's own comment type this curve -- and it
		// is what makes the comment beat a reference and the first claim win. It is not a fact about
		// the curve, so it does not ride out onto the document, where it would be a key that reads
		// as live and is consulted by nothing.
		curveList.forEach(function (c) { delete c.stated; });

		return {
			ok: true,
			title: title,
			// Every title line, each whole (EPANET's own reader keeps three, its GUI all of them).
			titleLines: titleLines,
			flowUnits: flowKey,
			unitSystem: fu.system,
			lengthUnit: us ? 'ft' : 'm',
			// SI per ONE of the file's own units, for a caller that wants SI (the solver
			// harnesses do; the page does not). Exported rather than re-derived, so nothing
			// keeps a second copy of these constants.
			scale: { len: lenSI, dia: diaSI, head: headSI, press: pressSI, flow: qSI },
			headloss: headloss,
			// Whether [OPTIONS] said it at all: a file that does not leaves the project's formula unstated
			// (EPANET's own default, H-W, and a Settings row that reads "(default)").
			headlossStated: headlossStated,
			// The unit EPANET reads a D-W roughness in for this file (millifeet in a US file,
			// millimetres in an SI one); null for the two dimensionless formulas.
			roughnessUnit: headloss === 'D-W' ? (us ? 'millifeet' : 'mm') : null,
			emitterExponent: emitterExponent,
			// Every [OPTIONS] key this file stated that is not the flow unit, the head-loss formula
			// or the default pattern -- sparse, so absent is "the file did not say" (Task 553).
			hydraulics: hydraulics,
			// The three water-quality `[OPTIONS]`, as the file's own text. Sparse on the same rule
			// as `hydraulics`: absent means the file did not say it, so the exporter writes nothing.
			qualityOptions: qualityOptions,
			// The `[OPTIONS]` this page carries instead of reading: `map` and `hydraulics` name a
			// file beside the `.inp`, and `other` holds every remaining line as its own tokens.
			// Sparse on the same rule -- a key is here only where the file stated it.
			fileOptions: fileOptions,
			// [RULES], verbatim, one string per line (Task 248.03). Empty for a file with none, so
			// no caller has to test for absence.
			rules: carried.RULES || [],
			// **EVERY OTHER SECTION THIS READER DOES NOT TAKE APART, VERBATIM** -- name -> the
			// file's own lines. [RULES] is NOT in here: it has had its own field since Task 248.03
			// and `EngCalcs.lpnRuleBlocks()` reads it, so one section in two places would be two
			// answers to the same question. Empty object for a file with none.
			// **[CURVES] IS NO LONGER CARRIED AT ALL** (Task 586). It was a partial carry until
			// then -- head-curve points tokenised out, efficiency lines kept as text -- because the
			// document had no place to put a curve. It has one now: `curves` below holds every
			// entry the file stated, each with its own lines, so the section is composed rather
			// than carried and there is one answer about a curve rather than two.
			inpSections: (function () {
				var out = {}, k;
				for (k in carried) {
					if (k !== 'RULES' && carried[k].length) { out[k] = carried[k]; }
				}
				return out;
			}()),
			// **EVERY [CURVES] ENTRY THIS FILE STATED, AS DOCUMENT OBJECTS** (Task 586): id, points
			// in the file's own units, the file's own lines, per-coordinate tokens, and the kind the
			// file's own references say it is. Empty for a file with none, so no caller has to test
			// for absence.
			curves: curveList,
			// The clock (ROADMAP Task 248). `times` is null only when js/lpn-patterns.js was not
			// loaded, which is reported above; `patterns` and `controls` are empty arrays for a
			// file that states none, so a caller never has to test for absence.
			patterns: patterns,
			// The [OPTIONS] Pattern default, for every junction whose own column is blank.
			defaultPattern: defaultPattern,
			times: times,
			controls: controls,
			// The controls and the comment rows between them, in the file's order (Task 859); what a document keeps.
			controlItems: ctlItems,
			nodes: nodes,
			links: links,
			labels: labels,
			assemblies: assemblies,
			backdrop: backdrop,
			// [BACKDROP] UNITS: 'feet', 'meters', 'degrees' or 'none' when the file names one of
			// EPANET's four, and null both when the line is absent and when its word is one this
			// page does not know. `mapUnitsRaw` tells those two apart -- null there, and only there,
			// means the file said nothing. DEGREES is the one that changes what happens: the import
			// opens a lat/lon project, and every other answer opens an XY one.
			mapUnits: mapUnits,
			mapUnitsRaw: mapUnitsRaw,
			dropped: dropped
		};
	};

	/**
	 * PER-ASSET IMPORT NOTES (ROADMAP Task 483). The import report is a dialog you read once and
	 * dismiss; after that the fact that THIS pump lost its curve, or THIS junction had three demand
	 * categories added together, was gone. This regroups `parsed.dropped` by the element each
	 * difference NAMES, so docFromInp() can file a copy on the element itself and the property
	 * popup can hand it back weeks later.
	 *
	 * **THE NOTE IS A RECORD, NOT A SENTENCE.** `{code, detail}` is stored, never rendered English:
	 * the document is opened in whatever language the reader is using, and freezing the import-time
	 * language into the file would make a Spanish reader's own project speak English forever. The
	 * sentence is composed at display time from the same inpDropText() the report uses, so the two
	 * can never drift apart either.
	 *
	 * A drop with no ids is network-wide (the flow unit, the head-loss formula) and belongs to no
	 * element; it stays in the report alone. A drop naming a dangling link names something that is
	 * deliberately NOT in the document, so it simply matches nothing here.
	 */
	// **A NOTE ON AN ELEMENT IS A LOSS; A LINE IN THE REPORT CAN BE GOOD NEWS.** The two readers are
	// different people asking different questions. The report answers "what happened to my file",
	// and "these valves came in whole and are solved by the EPANET engine" is exactly the kind of
	// thing it should say. The popup answers "what is missing from THIS element", and the same
	// sentence there is a note about nothing.
	//
	// Tom, 2026-08-29, of a `demand-pattern` note on Net3's junction 15 — *"These junctions change
	// their demand through the day. Their patterns came in whole, and the demand you see is the one
	// for the moment the clock is showing."*: *"The detail does not seem like something we can't
	// handle. So I don't understand why I get the note."* He is right, and it is a leftover: every
	// code below described a real loss when it was written, and each stopped doing so as the feature
	// that closed the gap shipped -- patterns and the clock with Task 423 and 248.02, the two live
	// valve fates with 248's phase 2. The SENTENCES were rewritten each time; nobody asked whether
	// the element still deserved a note at all.
	//
	// So the list is here rather than in a filter at the call site: this is a fact about the code,
	// and the next feature that closes a gap adds its code here in the same commit that rewrites its
	// sentence. `dev/lpn-spike/import-notes-harness.js` asserts both halves -- in the report, absent
	// from the element.
	var LPN_INP_NOT_A_LOSS = {
		'demand-pattern': 1,   // Task 423: applied at the solved moment, and the clock runs (248.02).
		'head-pattern': 1,     // Task 248.02: a reservoir rises and falls.
		'pump-speed': 1,       // Task 248.02: the speed and its pattern are kept and solved.
		'pump-pattern': 1,
		'valve-tcv': 1,        // Task 248 phase 2: a throttle valve is a throttle valve; either solver.
		'valve-active': 1      // ...and PRV/PSV/FCV come in whole; either solver since Task 733.
	};
	// **THE FILTER RUNS AT DISPLAY TIME AS WELL, and that is the half that matters to anybody who
	// already has a project.** A note is written into the document at import, so filtering only here
	// fixes the next import and leaves every network already on disk wearing the note it was given.
	// Tom, 2026-08-29, having reloaded: *"Node 15 has not changed. It still has the note."* The
	// record is kept -- it is the document's, and a later feature may make it a loss again or make
	// it good news -- and the popup simply does not compose a sentence for it.
	EngCalcs.lpnInpNoteIsLoss = function (code) { return !LPN_INP_NOT_A_LOSS[code]; };
	EngCalcs.lpnInpNotes = function (dropped, group) {
		var byId = {};
		(dropped || []).forEach(function (d) {
			if (!d || !d.ids || !d.ids.length) { return; }
			// **KEYED BY KIND AS WELL AS BY ID.** A caller asking for nodes must not be handed a
			// pipe's note because the two share a number -- see the comment on drop(). A difference
			// that named no kind belongs to no element and is skipped here; it is still in the
			// report, which is where a network-wide statement belongs.
			if (!d.group || (group && d.group !== group)) { return; }
			if (LPN_INP_NOT_A_LOSS[d.code]) { return; }
			d.ids.forEach(function (id) {
				if (!byId[id]) { byId[id] = []; }
				byId[id].push({ code: d.code, detail: d.detail === undefined ? null : d.detail });
			});
		});
		return byId;
	};

	// ============================================================================================
	// WRITING an EPANET `.inp` (ROADMAP Task 281)
	// ============================================================================================
	//
	// The reader's mirror, and it lives beside it on purpose: the two share the flow-unit table, the
	// pressure constant and the token rule, and a writer keeping its own copies of those would be a
	// second opinion about one file format.
	//
	// NOT js/lpn-epanet.js's lpnToInp(). That one writes LPS always, samples a pump curve at
	// [0, 0.5, 0.9] q_max and preserves nothing, because the only thing that ever reads it is the
	// engine, which hands its answers straight back. A file a HUMAN keeps has the opposite
	// requirement: it comes back in the units they were working in, carrying their own numbers,
	// character for character. Both writers therefore stay.
	//
	// THE ACCEPTANCE CRITERION IS BYTE IDENTITY, never tolerance: import then export reproduces every
	// value the user did not edit as the characters the file stated
	// (dev/lpn-spike/inp-export-harness.js). That is what EngCalcs.lpnNumText() above is for, and it
	// is why nothing here formats a number.
	//
	// THE DOCUMENT IT READS is the SAVED shape -- what docFromInp() builds and serializeProject()
	// writes. Coordinates are Cartesian (y up) and LOCAL to `doc.origin`, so the origin is added back
	// here; this is one of the outward-facing sites Task 354 names. Overridable properties are read
	// through `opts.effective`, so this file spells no scenario key and duplicates no resolver; with
	// no resolver supplied it writes Base.
	//
	// THE ONE PLACE IT REACHES OUTSIDE ITSELF is EngCalcs.unitFactors, and only when the project's
	// units are not a set EPANET can name. Everything else here is still DOM-free and testable in
	// Node.

	// EPANET's ten flow keywords as the unit NAMES this suite uses -- the exact inverse of
	// LPN_INP_FLOW_UNIT in js/looped-network.js, which is the reading direction. That the two are
	// inverses is asserted by dev/lpn-spike/inp-export-harness.js rather than left to inspection.
	var FLOW_KEYWORD_UNIT = {
		GPM: 'gpm', MGD: 'mgd', IMGD: 'imgd', CFS: 'ft3ps', AFD: 'afd',
		LPS: 'lps', LPM: 'lpm', MLD: 'mld', CMH: 'cmh', CMD: 'cmd'
	};
	// The other units a keyword fixes, per system. `fth2o` and `ft` are the same magnitude, as are
	// `mh2o` and `m`, which is why the comparison below is on FACTORS and never on names: an
	// elevation in fth2o is ALREADY in EPANET's US length unit and must not be "converted" through a
	// pair of factors whose product is not exactly 1.
	var FILE_UNITS = {
		us: { len: 'ft', dia: 'in', head: 'ft', press: 'psi', vol: 'ft3' },
		si: { len: 'm', dia: 'mm', head: 'm', press: 'mh2o', vol: 'm3' }
	};
	/**
	 * The pressure unit an `.inp` written for this project's flow unit is read in (psi for a US
	 * flow keyword, metres otherwise), which is the unit EPANET's own unstated defaults are in.
	 */
	EngCalcs.lpnFilePressureUnit = function (flowUnit, lengthUnit, diameterUnit) {
		var kw, sys = null;
		for (kw in FLOW_KEYWORD_UNIT) {
			if (FLOW_KEYWORD_UNIT[kw] === flowUnit) { sys = FLOW_UNITS[kw].system; break; }
		}
		if (!sys) { sys = (lengthUnit === 'ft' || diameterUnit === 'in') ? 'us' : 'si'; }
		return FILE_UNITS[sys].press;
	};

	/**
	 * The unit a constant-power pump's power is stated in: horsepower for a US flow keyword, kilowatts otherwise,
	 * which is the unit EPANET's own [PUMPS] POWER is in (input1.c Ucf[POWER]). Decided like the pressure unit
	 * above: by the flow unit, and by the length and diameter units when that flow unit names no keyword.
	 * Returns the unit's name as lib/Units.lib.php's 'power' family spells it ('hp', 'kw').
	 */
	EngCalcs.lpnPowerUnit = function (flowUnit, lengthUnit, diameterUnit) {
		return EngCalcs.lpnFilePressureUnit(flowUnit, lengthUnit, diameterUnit) === 'psi' ? 'hp' : 'kw';
	};

	/**
	 * **VISCOSITY AND DIFFUSIVITY, READ AS EPANET READS THEM** (EPANET 2.2 input1.c adjustdata(),
	 * measured on the vendored engine). A value above the threshold (1e-3 for Viscosity, 1e-4 for
	 * Diffusivity) is RELATIVE: that many times EPANET's own default (1.1e-5 ft2/s and 1.3e-8
	 * ft2/s). At or below it the value is ABSOLUTE, in the file's own system: ft2/s for a US flow
	 * keyword, m2/s for an SI one. Zero is "not stated", EPANET's default.
	 *
	 * Returns the RELATIVE number, which is the one form both engines take: the built-in solver
	 * multiplies it into the default, and the EPANET bridge writes it into a file whose own system
	 * does not matter for a relative value. The file's own number is never changed; this reads it.
	 * `flowUnit`, `lengthUnit` and `diameterUnit` are the project's, decided the way the writer
	 * decides which system a file is in.
	 */
	var FLUID_OPTIONS = { viscosity: { limit: 1e-3, ft2s: 1.1e-5 }, diffusivity: { limit: 1e-4, ft2s: 1.3e-8 } };
	EngCalcs.lpnFluidOptionRead = function (kind, value, flowUnit, lengthUnit, diameterUnit) {
		var o = FLUID_OPTIONS[kind], kw, sys = null;
		if (!o || typeof value !== 'number' || !(value > 0) || value > o.limit) { return value; }
		for (kw in FLOW_KEYWORD_UNIT) {
			if (FLOW_KEYWORD_UNIT[kw] === flowUnit) { sys = FLOW_UNITS[kw].system; break; }
		}
		if (!sys) { sys = (lengthUnit === 'ft' || diameterUnit === 'in') ? 'us' : 'si'; }
		return (sys === 'us' ? value : value / (FT * FT)) / o.ft2s;
	};

	/**
	 * **WHICH ELEMENTS A [RULES] BLOCK NAMES, WITHOUT UNDERSTANDING A RULE** (ROADMAP Task 248.03).
	 *
	 * This page does not model rule-based controls and this function does not pretend to. It reads
	 * ONE fact out of the text -- the ids -- because that is the only fact needed to decide whether
	 * a rule can safely be handed to the EPANET engine. **A `[RULES]` line naming a link the file
	 * does not declare makes EPANET reject the WHOLE input**, so passing rules through blind would
	 * turn "this network has rules we do not model" into "this network does not solve at all".
	 *
	 * The grammar it leans on is one line of EPANET's: after an object keyword the next token is the
	 * id, and SYSTEM is the one object that has none. That is true in the IF, the AND/OR and the
	 * THEN/ELSE alike, so no clause has to be told apart from another. Everything else in the rule --
	 * the attribute, the relation, the value, the priority -- is passed over without being read,
	 * which is exactly what "we do not model this" should look like in code.
	 *
	 * Returns one record per rule: its name, its lines in order, and the ids it names split by kind.
	 * A line before the first `RULE` keyword is impossible in a valid file and is attached to an
	 * unnamed leading record rather than dropped, so nothing silently disappears.
	 */
	var RULE_NODE_WORDS = { NODE: 1, JUNCTION: 1, RESERVOIR: 1, TANK: 1 };
	var RULE_LINK_WORDS = { LINK: 1, PIPE: 1, PUMP: 1, VALVE: 1 };
	EngCalcs.lpnRuleBlocks = function (lines) {
		var out = [], cur = null, i, j, toks, w;
		for (i = 0; i < (lines || []).length; i++) {
			toks = String(lines[i]).replace(/;.*$/, '').trim().split(/\s+/).filter(Boolean);
			if (!toks.length) { continue; }
			if (toks[0].toUpperCase() === 'RULE') {
				cur = { name: toks[1] || '', lines: [], nodes: [], links: [] };
				out.push(cur);
			} else if (!cur) {
				cur = { name: '', lines: [], nodes: [], links: [] };
				out.push(cur);
			}
			cur.lines.push(String(lines[i]));
			for (j = 0; j < toks.length - 1; j++) {
				w = toks[j].toUpperCase();
				if (RULE_NODE_WORDS[w]) { cur.nodes.push(toks[j + 1]); j++; }
				else if (RULE_LINK_WORDS[w]) { cur.links.push(toks[j + 1]); j++; }
			}
		}
		return out;
	};

	// The stand-in pipe a curveless pump becomes needs a roughness in the file's own formula, and
	// "very smooth" is a different number in each. The same three js/lpn-epanet.js uses.
	function roughStandIn(method) {
		if (method === 'dw') { return '0.0000015'; }
		if (method === 'manning') { return '0.008'; }
		return '150';
	}

	// ONE [OPTIONS] LINE PER KEY THE DOCUMENT ACTUALLY HOLDS, in EPANET's own spelling and in the
	// order its own writer uses. Sparse in, sparse out: this is the export half of the rule stated
	// at the importer, that a key absent from `hydraulics` means the source file never said it.
	//
	// **`Unbalanced` IS THE ONE THAT IS NOT A NUMBER**, and its trailing trial count is optional --
	// `Stop`, `Continue` and `Continue 10` are all legal and all round-trip as they came.
	var LPN_OPT_LINES = [
		['accuracy', 'Accuracy'], ['trials', 'Trials'], ['headError', 'HeadError'],
		['flowChange', 'FlowChange'], ['dampLimit', 'DampLimit'],
		['checkFreq', 'CheckFreq'], ['maxCheck', 'MaxCheck'],
		['viscosity', 'Viscosity'], ['specificGravity', 'Specific Gravity'],
		['demandMultiplier', 'Demand Multiplier'], ['statusReport', 'Status']
	];
	// The water-quality half of the same list, in EPANET's own spelling and order, and STRINGS all
	// the way through: these are carried, never computed with, so nothing ever turns one into a
	// number and back (`Diffusivity 1.0` would come back as `1`, and `Quality Trace Lake` is not a
	// number at all).
	var LPN_QUAL_LINES = [
		['quality', 'Quality'], ['diffusivity', 'Diffusivity'], ['tolerance', 'Tolerance']
	];
	// **`Quality` IS THE ONE OF THE THREE THAT IS NOW A LIVE INPUT** (water age and source share).
	// The other two, Diffusivity and Tolerance, only mean anything to a reacting chemical, which
	// this page still does not work out, so they stay carried text and nothing below touches them.
	//
	// **HOW THE FILE'S OWN TOKEN SURVIVES BEING INTERPRETED.** The importer keeps `Quality`'s
	// characters verbatim on `settings.qualityOptions.quality` and NEVER writes to that field
	// again; the interpreted setting lives beside it on `settings.quality`, carrying the token it
	// was derived from as `src`. The exporter writes the token back byte for byte while the
	// interpreted setting still parses out of it, and composes its own line only once the user has
	// actually chosen something else. That is the `_xsrc`/`_ysrc` rule from CLAUDE.md's coordinate
	// note applied to a word instead of a number: believe the source text while the derived value
	// is still the one derived from it.
	//
	// A CHEMICAL IS NEVER COMPOSED. `Quality Chlorine mg/L` parses to mode 'chemical', which means
	// "carried, not worked out" -- so it can only ever go back out as its own token, and the moment
	// a user picks age or source share instead, the file stops claiming a chemical it no longer has.
	EngCalcs.lpnQualityParse = function (text) {
		var t = String(text === undefined || text === null ? '' : text).trim(), w;
		if (!t) { return { mode: 'none', traceNode: '' }; }
		w = t.split(/\s+/);
		if (/^none$/i.test(w[0])) { return { mode: 'none', traceNode: '' }; }
		if (/^age$/i.test(w[0])) { return { mode: 'age', traceNode: '' }; }
		if (/^trace$/i.test(w[0])) { return { mode: 'trace', traceNode: w[1] || '' }; }
		// Everything else names a chemical -- `Chlorine mg/L`, or EPANET's own longer
		// `CHEMICAL Chlorine mg/L`. Kept whole, because the name and its units are the user's.
		return { mode: 'chemical', traceNode: '' };
	};
	/**
	 * The `[OPTIONS] Quality` value this document now states, or '' where it states none.
	 * `src` wins whenever it still parses to the same thing, so an untouched file round-trips.
	 */
	EngCalcs.lpnQualityText = function (q) {
		var mode = (q && q.mode) || 'none', src = q && q.src, was;
		// **EPANET-MSX (Task 717) LEAVES THE `.inp`'S OWN QUALITY LINE ALONE** (Tom, 2026-10-18):
		// the solve turns EPANET's quality off in its copy, so the file still states the analysis
		// that was chosen before Multi-species (`before`), in its own characters where untouched.
		if (mode === 'msx') {
			return EngCalcs.lpnQualityText(Object.assign({}, q, { mode: q.before || 'none' }));
		}
		if (src !== undefined && src !== null && src !== '') {
			was = EngCalcs.lpnQualityParse(src);
			// **A CHEMICAL NOW HAS THE SAME "STILL MATCHES THE TOKEN?" TEST A TRACE NODE ALREADY
			// HAD** (R-323's Chemical/Mass units rows): `q.chemical` undefined means the name and
			// units have never been touched since import, so `src` still wins byte for byte; a
			// stated `chemical` that differs from `src` is a real edit and must fall through to be
			// composed below, the same way retargeting a trace already did.
			if (was.mode === mode && (mode !== 'trace' || was.traceNode === ((q && q.traceNode) || ''))
				&& (mode !== 'chemical' || (q && q.chemical) === undefined
					|| String(q.chemical) === String(src))) {
				return String(src);
			}
		}
		if (mode === 'age') { return 'Age'; }
		if (mode === 'trace') { return 'Trace ' + ((q && q.traceNode) || ''); }
		// **A CHEMICAL WITH A STATED NAME COMPOSES**, on the same terms a retargeted trace does;
		// one with none stated is not a state anything can produce -- the mode exists only to name
		// a token we did not interpret -- so it falls through with 'none' to the one honest answer:
		// say nothing, and let EPANET's own default stand.
		if (mode === 'chemical' && q && q.chemical) { return String(q.chemical); }
		return '';
	};
	function qualityOptionRows(qual, row, live) {
		var q = qual || {}, out = '', text;
		LPN_QUAL_LINES.forEach(function (pair) {
			if (pair[0] === 'quality') {
				// **THE LIVE SETTING DECIDES ONLY ONCE IT HAS MET THE TOKEN.** A setting carrying no
				// `src` has never been derived from this document's own text -- a project saved
				// before the option was interpreted at all -- and reading its default 'none' as a
				// decision would delete a line the source stated. `src` present, or a mode the user
				// can only have chosen, is what makes it a decision.
				var decided = live && (live.src !== undefined || (live.mode && live.mode !== 'none'));
				text = decided ? EngCalcs.lpnQualityText(live)
					: (q.quality === undefined || q.quality === null ? '' : String(q.quality));
				if (text !== '') { out += row([pair[1], text]) + '\n'; }
				return;
			}
			if (q[pair[0]] === undefined || q[pair[0]] === null || q[pair[0]] === '') { return; }
			out += row([pair[1], String(q[pair[0]])]) + '\n';
		});
		return out;
	}

	// ------------------------------------------------------------------------------------------
	// **[REACTIONS] AND [QUALITY], INTERPRETED** (ROADMAP Task 566; dev/water-quality.md steps 1-3).
	//
	// Both sections were carried verbatim and never read, so a file stating `Global Bulk -.5`
	// arrived with no coefficient at all and a chemical could not be run. They are interpreted
	// here on EXACTLY the terms `[OPTIONS] Quality` already uses: the interpretation lives BESIDE
	// the file's own text, never over it. The carried lines stay in `doc.inpSections` and stay the
	// source of truth; the exporter writes them back character for character while the live values
	// still parse out of them, and composes its own section only once somebody has really changed
	// something. That is CLAUDE.md's `_xsrc`/`_ysrc` rule applied to a section instead of a number.
	//
	// **WHAT A COEFFICIENT MEANS, AND THE ONE OF THEM THAT CARRIES A UNIT.** A first-order BULK
	// coefficient is a reciprocal time (1/day) and a zero-order one is a concentration per day, so
	// neither moves between unit systems -- a concentration is never converted by anybody, EPANET
	// included. A first-order WALL coefficient is a LENGTH PER DAY, and the length is the one the
	// file's own flow units imply. Measured against the engine rather than read off a manual:
	// `Global Wall -1` in an LPS file and `Global Wall -3.2808...` in an otherwise identical GPM
	// file give the same concentration to 1e-6 (dev/lpn-spike/reaction-anchor-harness.js). That is
	// the dimensioned quantity this feature has, and js/looped-network.js converts it on a clone at
	// the engine boundary, never in the document.
	function reactNum(t) {
		var v = parseFloat(t);
		return isFinite(v) ? v : undefined;
	}
	function reactSet(out, key, v) { if (v !== undefined) { out[key] = v; } }
	var LPN_REACT_GLOBALS = ['orderBulk', 'orderTank', 'orderWall', 'globalBulk', 'globalWall',
		'limitingPotential', 'roughnessCorrelation'];
	/**
	 * `[REACTIONS]` as a record. Sparse: a key is present only where the section stated it, so
	 * absent means "the file said nothing" and the exporter writes nothing -- the same rule
	 * `hydraulics` and `qualityOptions` follow.
	 *
	 * `bulk`/`wall` are keyed by PIPE id and `tank` by tank id; all three are always objects, so no
	 * caller has to test for absence.
	 */
	EngCalcs.lpnReactionsParse = function (lines) {
		var out = { bulk: {}, wall: {}, tank: {} };
		(lines || []).forEach(function (raw) {
			var line = String(raw), semi = line.indexOf(';'), w, k0, k1;
			if (semi >= 0) { line = line.slice(0, semi); }
			line = line.trim();
			if (!line) { return; }
			w = line.split(/\s+/);
			k0 = (w[0] || '').toUpperCase();
			k1 = (w[1] || '').toUpperCase();
			if (k0 === 'ORDER') {
				if (k1 === 'BULK') { reactSet(out, 'orderBulk', reactNum(w[2])); }
				else if (k1 === 'TANK') { reactSet(out, 'orderTank', reactNum(w[2])); }
				else if (k1 === 'WALL') { reactSet(out, 'orderWall', reactNum(w[2])); }
				return;
			}
			if (k0 === 'GLOBAL') {
				if (k1 === 'BULK') { reactSet(out, 'globalBulk', reactNum(w[2])); }
				else if (k1 === 'WALL') { reactSet(out, 'globalWall', reactNum(w[2])); }
				return;
			}
			if (k0 === 'LIMITING') { reactSet(out, 'limitingPotential', reactNum(w[2])); return; }
			if (k0 === 'ROUGHNESS') { reactSet(out, 'roughnessCorrelation', reactNum(w[2])); return; }
			// A per-element row. The keyword is the same word the global rows use, told apart by
			// the SECOND token being an id rather than BULK/WALL -- which is EPANET's own grammar.
			if ((k0 === 'BULK' || k0 === 'WALL' || k0 === 'TANK') && w[1] && w[2] !== undefined) {
				reactSet(out[k0.toLowerCase()], w[1], reactNum(w[2]));
			}
		});
		return out;
	};
	function reactMapSame(a, b) {
		var ka = Object.keys(a || {}), kb = Object.keys(b || {}), i;
		if (ka.length !== kb.length) { return false; }
		for (i = 0; i < ka.length; i++) {
			if (!Object.prototype.hasOwnProperty.call(b, ka[i]) || b[ka[i]] !== a[ka[i]]) { return false; }
		}
		return true;
	}
	function reactSame(a, b) {
		var i;
		for (i = 0; i < LPN_REACT_GLOBALS.length; i++) {
			if (a[LPN_REACT_GLOBALS[i]] !== b[LPN_REACT_GLOBALS[i]]) { return false; }
		}
		return reactMapSame(a.bulk, b.bulk) && reactMapSame(a.wall, b.wall)
			&& reactMapSame(a.tank, b.tank);
	}
	function reactRow(cells) {
		var out = '', i;
		for (i = 0; i < cells.length; i++) { out += (i ? '\t' : ' ') + String(cells[i]); }
		return out;
	}
	/**
	 * The `[REACTIONS]` lines this document now states, or [] where it states none.
	 * `src` wins whenever it still parses to the same record, so an untouched file round-trips
	 * byte for byte.
	 */
	EngCalcs.lpnReactionsText = function (live, src) {
		var r = live || {}, out = [], k;
		if (src && src.length && reactSame(EngCalcs.lpnReactionsParse(src), {
			orderBulk: r.orderBulk, orderTank: r.orderTank, orderWall: r.orderWall,
			globalBulk: r.globalBulk, globalWall: r.globalWall,
			limitingPotential: r.limitingPotential, roughnessCorrelation: r.roughnessCorrelation,
			bulk: r.bulk || {}, wall: r.wall || {}, tank: r.tank || {}
		})) { return src.slice(); }
		// EPANET's own writer order, and sparse: nothing is written that the document does not say.
		[['orderBulk', 'Order Bulk'], ['orderTank', 'Order Tank'], ['orderWall', 'Order Wall'],
			['globalBulk', 'Global Bulk'], ['globalWall', 'Global Wall'],
			['limitingPotential', 'Limiting Potential'],
			['roughnessCorrelation', 'Roughness Correlation']].forEach(function (pair) {
			if (r[pair[0]] === undefined || r[pair[0]] === null) { return; }
			out.push(reactRow([pair[1], String(r[pair[0]])]));
		});
		[['bulk', 'BULK'], ['wall', 'WALL'], ['tank', 'TANK']].forEach(function (pair) {
			var m = r[pair[0]] || {};
			Object.keys(m).forEach(function (id) {
				if (m[id] === undefined || m[id] === null) { return; }
				out.push(reactRow([pair[1], id, String(m[id])]));
			});
		});
		return out;
	};
	/**
	 * `[QUALITY]` -- the concentration each node starts the run holding, keyed by node id.
	 *
	 * **AND FOR A RESERVOIR IT IS NOT AN INITIAL VALUE AT ALL**: EPANET holds a reservoir at its
	 * own quality for the whole run, which is what makes this section the simplest way a chemical
	 * enters a network. The BOOSTER kind is `[SOURCES]`, read below (Task 579).
	 */
	EngCalcs.lpnInitQualityParse = function (lines) {
		var out = {};
		(lines || []).forEach(function (raw) {
			var line = String(raw), semi = line.indexOf(';'), w, v;
			if (semi >= 0) { line = line.slice(0, semi); }
			line = line.trim();
			if (!line) { return; }
			w = line.split(/\s+/);
			if (!w[0] || w[1] === undefined) { return; }
			v = parseFloat(w[1]);
			if (isFinite(v)) { out[w[0]] = v; }
		});
		return out;
	};
	/** The `[QUALITY]` lines this document now states. `src` wins while it still parses to them. */
	EngCalcs.lpnInitQualityText = function (live, src) {
		var m = live || {}, out = [];
		if (src && src.length && reactMapSame(EngCalcs.lpnInitQualityParse(src), m)) { return src.slice(); }
		Object.keys(m).forEach(function (id) {
			if (m[id] === undefined || m[id] === null) { return; }
			out.push(reactRow([id, String(m[id])]));
		});
		return out;
	};

	// ------------------------------------------------------------------------------------------
	// **[SOURCES] AND [MIXING], INTERPRETED** (ROADMAP Task 579).
	//
	// A booster dose at a node, and how the water in a tank mixes. Both were carried verbatim and
	// never read: a file stating `[SOURCES] N123 CONCEN 1.5 PAT1` ran here with no chlorine
	// entering at that node at all, and every tank ran completely mixed whatever its file said.
	// Tom, 2026-09-05: *"we are far beyond my own wish list that implementing 'all of EPANET'
	// seems to be the only sensible thing to do right now."*
	//
	// Read on exactly the terms `[QUALITY]`, `[REACTIONS]` and `[ENERGY]` already use, and the
	// first of those terms is the one that keeps a round trip byte-identical:
	//
	//   * **THE CARRIED TEXT IS NOT TOUCHED AND STAYS THE SOURCE OF TRUTH.** Neither section is on
	//     `INP_SECTIONS_READ` and neither is joining it. That list is of the sections the reader
	//     takes APART into tokens; a section on it loses its own characters, which is precisely
	//     what the input-file-is-canonical rule forbids for a value we may hand straight back.
	//     "Interpreted" here means what it means for `[QUALITY]`: parsed BESIDE the carried lines,
	//     with the exporter writing those same lines back while they still parse to what the
	//     document now states. `LPN_CARRIED_PLACED` therefore keeps both names, and keeps doing the
	//     one job it did before -- stopping `carriedRest()` writing a SECOND `[SOURCES]` after the
	//     options with the same lines in it.
	//   * **NOTHING HERE CARRIES A UNIT.** A source strength is a concentration (CONCEN, SETPOINT,
	//     FLOWPACED) or a mass rate stated in the same mass unit (MASS); a compartment fraction is
	//     a fraction. EPANET converts a concentration nowhere either, so there is no factor
	//     anybody could check ours against -- the unit is the label the document states beside the
	//     chemical's name, shown and never converted (concentrationUnitText()).
	//   * **EPANET'S OWN WORDS**, both for the four source types and for the four mixing models.
	//     CLAUDE.md's vocabulary rule is about Label and Text and nothing else; CONCEN, MASS,
	//     SETPOINT, FLOWPACED, MIXED, 2COMP, FIFO and LIFO are what an engineer reads on a report.
	var LPN_SOURCE_TYPES = { CONCEN: 1, MASS: 1, SETPOINT: 1, FLOWPACED: 1 };
	var LPN_MIXING_MODELS = { MIXED: 1, '2COMP': 1, FIFO: 1, LIFO: 1 };
	/**
	 * `[SOURCES]` -- `NodeID  [Type]  Strength  [Pattern]`, keyed by node id.
	 *
	 * **THE TYPE IS OPTIONAL IN THE FORMAT AND IS FILLED IN AS CONCEN**, which is EPANET's own
	 * reader's rule: it takes the second token as a type only when it is one of the four keywords,
	 * and treats the row as a concentration source otherwise. Filling it in here rather than
	 * leaving it absent is what lets the popup always show a real type, and it costs no bytes: a
	 * file whose row omitted the word is handed straight back while nothing about it has changed.
	 *
	 * The pattern is a NAME and is kept verbatim -- reading it as a number is how `P1` becomes NaN.
	 */
	EngCalcs.lpnSourcesParse = function (lines) {
		var out = {};
		(lines || []).forEach(function (raw) {
			var line = String(raw), semi = line.indexOf(';'), w, type, n, q, pat;
			if (semi >= 0) { line = line.slice(0, semi); }
			line = line.trim();
			if (!line) { return; }
			w = line.split(/\s+/);
			if (!w[0] || w[1] === undefined) { return; }
			if (LPN_SOURCE_TYPES[String(w[1]).toUpperCase()]) { type = String(w[1]).toUpperCase(); n = 2; }
			else { type = 'CONCEN'; n = 1; }
			q = parseFloat(w[n]);
			if (!isFinite(q)) { return; }
			pat = w[n + 1];
			out[w[0]] = pat ? { type: type, quality: q, pattern: pat } : { type: type, quality: q };
		});
		return out;
	};
	/** `[MIXING]` -- `TankID  Model  [Fraction]`, keyed by tank id. */
	EngCalcs.lpnMixingParse = function (lines) {
		var out = {};
		(lines || []).forEach(function (raw) {
			var line = String(raw), semi = line.indexOf(';'), w, model, f;
			if (semi >= 0) { line = line.slice(0, semi); }
			line = line.trim();
			if (!line) { return; }
			w = line.split(/\s+/);
			if (!w[0] || w[1] === undefined) { return; }
			model = String(w[1]).toUpperCase();
			if (!LPN_MIXING_MODELS[model]) { return; }
			f = parseFloat(w[2]);
			out[w[0]] = isFinite(f) ? { model: model, fraction: f } : { model: model };
		});
		return out;
	};
	function sourceMapSame(a, b) {
		var ka = Object.keys(a || {}), kb = Object.keys(b || {}), i, x, y;
		if (ka.length !== kb.length) { return false; }
		for (i = 0; i < ka.length; i++) {
			x = a[ka[i]]; y = (b || {})[ka[i]];
			if (!y || x.type !== y.type || x.quality !== y.quality || x.pattern !== y.pattern) { return false; }
		}
		return true;
	}
	function mixingMapSame(a, b) {
		var ka = Object.keys(a || {}), kb = Object.keys(b || {}), i, x, y;
		if (ka.length !== kb.length) { return false; }
		for (i = 0; i < ka.length; i++) {
			x = a[ka[i]]; y = (b || {})[ka[i]];
			if (!y || x.model !== y.model || x.fraction !== y.fraction) { return false; }
		}
		return true;
	}
	/** The `[SOURCES]` lines this document now states. `src` wins while it still parses to them. */
	EngCalcs.lpnSourcesText = function (live, src) {
		var m = live || {}, out = [];
		if (src && src.length && sourceMapSame(EngCalcs.lpnSourcesParse(src), m)) { return src.slice(); }
		Object.keys(m).forEach(function (id) {
			var s = m[id];
			if (!s || typeof s.quality !== 'number' || !isFinite(s.quality)) { return; }
			out.push(reactRow(s.pattern
				? [id, s.type || 'CONCEN', String(s.quality), s.pattern]
				: [id, s.type || 'CONCEN', String(s.quality)]));
		});
		return out;
	};
	/** The `[MIXING]` lines this document now states. `src` wins while it still parses to them. */
	EngCalcs.lpnMixingText = function (live, src) {
		var m = live || {}, out = [];
		if (src && src.length && mixingMapSame(EngCalcs.lpnMixingParse(src), m)) { return src.slice(); }
		Object.keys(m).forEach(function (id) {
			var x = m[id];
			if (!x || !x.model) { return; }
			out.push(reactRow(typeof x.fraction === 'number' && isFinite(x.fraction)
				? [id, x.model, String(x.fraction)] : [id, x.model]));
		});
		return out;
	};

	// ------------------------------------------------------------------------------------------
	// **[TAGS], INTERPRETED** (ROADMAP Task 579).
	//
	// A free-text label on an element, and the ONE interpreted section that changes no answer: a tag
	// reaches no engine and no solve, because EPANET does not read one either. That is what makes it
	// the cheapest of the four and it is also why it earns its place -- **a tag is the join key to
	// whatever system the utility already keeps its assets in**, which is the whole of what makes a
	// model of somebody's real network somebody's real network. It is also the natural home for
	// Task 247's customer work.
	//
	// **EPANET'S TAG IS ONE WORD AND OURS HAS TO BE TOO.** `[TAGS]` is `NODE|LINK  id  tag` and the
	// reader stops at whitespace, so a tag containing a space would come back as a truncated one and
	// the round trip would silently lose everything after the first word. `lpnTagText()` states that
	// rule in one place; the popup applies it as you type rather than at save time, because a rule
	// enforced where the damage happens is a rule nobody has to be told.
	//
	// **A TAG IS AN IDENTITY, SO IT IS BASE-OWNED AND NOT OVERRIDABLE.** A scenario asks what if
	// this pipe were bigger, not what if this pipe were a different asset. Same limb `mixingModel`
	// sits on and the same limb the element's own id sits on.
	var LPN_TAG_KINDS = { NODE: 'node', LINK: 'link' };
	/** `[TAGS]` -- `NODE|LINK  id  tag`, as two maps so a node 123 and a pipe 123 cannot collide. */
	EngCalcs.lpnTagsParse = function (lines) {
		var out = { node: {}, link: {} };
		(lines || []).forEach(function (raw) {
			var line = String(raw), semi = line.indexOf(';'), w, kind;
			if (semi >= 0) { line = line.slice(0, semi); }
			line = line.trim();
			if (!line) { return; }
			w = line.split(/\s+/);
			kind = LPN_TAG_KINDS[String(w[0]).toUpperCase()];
			// A row naming neither NODE nor LINK is not a tag row. Dropped from the MAP and NOT from
			// the file: the carried text is still what the exporter writes back while it parses to
			// what the document states, so an unrecognised row survives untouched.
			if (!kind || !w[1] || w[2] === undefined || w[2] === '') { return; }
			out[kind][w[1]] = w[2];
		});
		return out;
	};
	/**
	 * **THE ELEMENT'S DESCRIPTION** (ROADMAP Task 674, Tom 2026-09-15 on finding it nowhere in the
	 * interface: *"Description: Isn't this new to us? ... All that is a bit embarrassing."*).
	 *
	 * EPANET carries a description as the TRAILING COMMENT on the element's own row -- `J1 100 50
	 * ;Corner of Elm and Main` -- and until this existed this reader split that comment into `cmt`
	 * and no node or link reader touched it. **The description was discarded and `dropped` was
	 * EMPTY**, which is this module's one contract broken: import takes the supported subset and
	 * reports every difference, never dropping silently. Measured through this parser on a
	 * six-element fixture before the fix; every one of the six lost its text.
	 *
	 * **THE MACHINERY WAS ALREADY ONE SECTION OVER.** `[DEMANDS]` reads its trailing comment as the
	 * demand CATEGORY, deliberately, and its own note records that stripping comments and stopping
	 * there is what threw the categories away before Task 468. This is that reading, applied to the
	 * six sections whose comment EPANET means as a description and to no others -- `[DEMANDS]`
	 * already means a category by it, `[CURVES]` types a curve with a `;PUMP:`-style line, and
	 * `[TAGS]` is carried as text.
	 *
	 * **ONLY THE LINE BREAK IS REFUSED, AND THAT IS ALL THE FORMAT CANNOT HOLD.** A trailing comment
	 * runs to the end of the line, so a `;` inside a description round-trips exactly (everything
	 * after the FIRST `;` is the description, a second one included) and so does a tab. A newline
	 * cannot be written as a trailing comment at all, so it is collapsed to one space at this one
	 * door -- which the popup applies as the user types, the way the tag's space rule is applied.
	 * Trimmed, because the reader trims: a leading space could not survive a round trip either, and
	 * storing what the file cannot hold is how a field comes to disagree with its own document.
	 */
	/**
	 * The comment and blank lines a file states above a row, split into what DESCRIBES the row and
	 * what is a HEADING over it. The description is the run of comment lines directly above it, with
	 * no blank line between; `onlyLast` keeps just the last of that run, EPANET's own reading for a
	 * pattern (input2.c `LineComment`). Everything above it, blank lines included, is the heading,
	 * kept as the file's own lines. Leading blank lines are layout and are not kept.
	 */
	EngCalcs.lpnInpSplitPre = function (lines, onlyLast) {
		var L = (lines || []).map(String), k;
		while (L.length && !L[0].trim()) { L.shift(); }
		k = L.length;
		while (k > 0 && L[k - 1].trim()) { k--; }
		var out = { head: L.slice(0, k), desc: L.slice(k) };
		if (onlyLast && out.desc.length > 1) {
			// The last description is the last comment line AND the `;|` lines directly above it, which
			// continue it (a pattern's first line is the LAST comment line over its rows).
			var g = out.desc.length - 1;
			while (g > 0 && /^\s*;\|/.test(out.desc[g - 1])) { g--; }
			out.head = out.head.concat(out.desc.slice(0, g));
			out.desc = out.desc.slice(g);
		}
		return out;
	};
	/**
	 * A run of the file's own lines (whole-line comments and blank lines, as the reader keeps them)
	 * cut into comment rows: each run of consecutive comment lines is one `{ comment: true, lines,
	 * gap }`, `gap` being the blank lines directly before it. `gap` of the result is the blank lines
	 * left after the last comment, for the item that follows. Nothing is added or lost.
	 */
	EngCalcs.lpnInpCommentRows = function (lines) {
		var sc = EngCalcs.lpnInpLineRuns(lines, function () { return 'comment'; });
		return { rows: sc.runs.map(function (r) {
			var row = { comment: true, lines: r.lines };
			if (r.gap) { row.gap = r.gap; }
			return row;
		}), gap: sc.gap };
	};
	/**
	 * THE ONE CUTTER OF A RUN OF LINES INTO ITEMS (comment rows of Controls and Rules, and the non-rule text of Rules). `kindOf(line)` names
	 * what a non-blank line is; consecutive lines of one kind are one run `{ kind, lines, gap }`, `gap` being the blank lines directly before
	 * it (0 when none). A blank line ends a run. `gap` of the result is the blank lines after the last run. Nothing is added or lost.
	 */
	EngCalcs.lpnInpLineRuns = function (lines, kindOf) {
		var runs = [], gap = 0, open = null, kind;
		(lines || []).forEach(function (l) {
			l = String(l);
			if (!l.trim()) { gap++; open = null; return; }
			kind = kindOf(l);
			if (open && open.kind === kind) { open.lines.push(l); return; }
			open = { kind: kind, lines: [l], gap: gap };
			runs.push(open); gap = 0;
		});
		return { runs: runs, gap: gap };
	};
	/**
	 * The blank lines to write before an item that had `gap` of them: two comment rows never meet without at least one, because consecutive
	 * comment lines read back as ONE row. The one place that rule is written.
	 */
	EngCalcs.lpnGapBefore = function (gap, prevIsComment, isComment) {
		return (prevIsComment && isComment) ? Math.max(gap | 0, 1) : (gap | 0);
	};
	/**
	 * A list of controls (or of any items with `comment` and `gap`) after an edit has brought two comment rows together: the later one takes a
	 * blank line, so the memory holds what the `.inp` will say and the two never read back as one. Comment rows stay where they are when the item
	 * beside them is deleted or moved (a comment is a row of its own, so it is never deleted with a neighbour). Returns the list.
	 */
	EngCalcs.lpnControlsSeparate = function (list) {
		(list || []).forEach(function (c, k) {
			if (k && c && c.comment && list[k - 1] && list[k - 1].comment) { c.gap = EngCalcs.lpnGapBefore(c.gap, true, true); }
		});
		return list;
	};
	/**
	 * A project saved before comments were rows of their own holds a control's description above it
	 * (`note` with no `noteAt`, and `noteSrc`), a heading (`head`), a trailing block (`foot`) and a
	 * `tail` comment. Those become comment rows in the same places. A control's own `note` is now only
	 * ever the comment trailing its line, which is why it always carries `noteAt: 'end'`. A list that holds none of them is returned as it is.
	 */
	EngCalcs.lpnControlsUpgrade = function (list) {
		var old = false, out = [], carry = 0;
		(list || []).forEach(function (c) {
			if (c && !c.comment && (c.head || c.foot || c.noteSrc || c.tail || (c.note && c.noteAt !== 'end'))) { old = true; }
		});
		if (!old) { return list || []; }
		function rows(lines) {
			var sc = EngCalcs.lpnInpCommentRows(lines);
			sc.rows.forEach(function (r) { out.push(r); });
			return sc.gap;
		}
		list.forEach(function (c) {
			var lines = [], note, above, src, k, tailRows = null, tailText;
			if (!c || c.comment) {
				// Blank lines a foot left over belong to the comment row that follows it.
				c = c && Object.assign({}, c);
				if (c && carry) { c.gap = Math.max(c.gap | 0, carry); carry = 0; }
				out.push(c);
				return;
			}
			for (k = 0; k < carry; k++) { lines.push(''); }
			carry = 0;
			lines = lines.concat(Array.isArray(c.head) ? c.head : []);
			note = EngCalcs.lpnDescText(c.note);
			above = !!note && c.noteAt !== 'end';
			if (above) {
				src = Array.isArray(c.noteSrc) && EngCalcs.lpnInpDescFromLines(c.noteSrc) === note
					? c.noteSrc : [';' + EngCalcs.lpnDescInline(note)];
				lines = lines.concat(src);
			}
			c = Object.assign({}, c);
			if (c.tok) { c.tok = Object.assign({}, c.tok); }
			delete c.head; delete c.noteSrc;
			if (above) {
				delete c.note;
				if (c.tok) { delete c.tok.note; }
			}
			// The `tail` becomes the trailing note; when the control already has one it is kept as a comment row after the control. Never dropped.
			tailText = EngCalcs.lpnDescText(c.tail);
			if (tailText && !c.note) { c.note = tailText; c.noteAt = 'end'; if (c.tok && c.tok.tail !== undefined) { c.tok.note = c.tok.tail; } }
			else if (tailText) { tailRows = [';' + EngCalcs.lpnDescInline(tailText)]; }
			delete c.tail;
			if (c.tok) { delete c.tok.tail; if (!Object.keys(c.tok).length) { delete c.tok; } }
			k = rows(lines);
			if (k) { c.gap = k; }
			out.push(c);
			if (tailRows) { rows(tailRows); }
			if (Array.isArray(c.foot)) { carry = rows(c.foot); }
			delete c.foot;
		});
		if (out.length) { delete out[0].gap; }
		return EngCalcs.lpnControlsSeparate(out);
	};
	EngCalcs.lpnInpHasComment = function (lines) {
		return (lines || []).some(function (l) { return /^\s*;/.test(String(l)); });
	};
	/**
	 * **A DESCRIPTION IS LINES AND PARAGRAPHS** (Task 806; Tom, 2026-10-15: *"all Description fields
	 * should allow multiple lines and paragraphs like most software to allow internal
	 * documentation"*). Stored with `\n`, whatever the platform pasted in: CRLF and CR become LF, each
	 * line loses its trailing blanks (a file cannot keep them -- the reader trims), and the whole
	 * text loses its leading and trailing blank lines. A blank line in the middle is a paragraph break
	 * and is kept as typed. It used to collapse every line break to a space.
	 *
	 * **ONE LINE, WITH "\P" FOR EACH LINE BREAK, WHEREVER A DESCRIPTION MUST SIT ON ONE LINE**
	 * (Tom, 2026-10-16: *"Maybe " \P ", since it's both intuitive, and it's what Autodesk
	 * historically used in Dimensions."*, then *"Change it from " \P " to "\P"."*). EPANET holds
	 * one line per description: a trailing `;comment` on the row, or for a pattern or curve the one
	 * comment line above its first row (input2.c `LineComment`), with no continuation syntax. So the
	 * whole description goes in that one place, each line break written as backslash, capital P,
	 * with no spaces; and the Tables pane's cell shows and edits it the same way. EPANET keeps the
	 * whole text, `\P` and all, on its own re-save. A blank paragraph line is two markers in a row
	 * (`a\P\Pb`).
	 *
	 * Reading one back, `\P` is a line break and the spaces round it are the text's own (an indent
	 * after it survives; lpnDescText() trims a line's trailing spaces). A backslash-P the person
	 * TYPED is written with one more backslash (`\\P`) and read back as typed, so the text is never
	 * changed by a round trip; a file from elsewhere whose comment says `C:\Pumps` is read as a line
	 * break, which is the price of the convention, and is written back as the file spelled it
	 * (lpnDescTokSet()). A comment with no `\P` in it is read exactly as it always was.
	 *
	 * Files this branch wrote before that call carried the later lines on `;|` comment lines; the
	 * reader still takes those (lpnInpParse), and nothing writes them.
	 */
	EngCalcs.lpnDescText = function (v) {
		return ((v === undefined || v === null) ? '' : String(v))
			.replace(/\r\n|\r/g, '\n').split('\n').map(function (l) { return l.replace(/\s+$/, ''); })
			.join('\n').trim();
	};
	/** The description's first line, for a place that has room for one line (a map label). */
	EngCalcs.lpnDescFirstLine = function (v) {
		return EngCalcs.lpnDescText(v).split('\n')[0];
	};
	/** The description on one line, lines joined by a space: for a pull-down's option text. */
	EngCalcs.lpnDescOneLine = function (v) {
		return EngCalcs.lpnDescText(v).replace(/\n+/g, ' ');
	};
	/**
	 * The description on one line to be read back and edited: each line break as "\P", no spaces
	 * (Tom, 2026-10-16: *"Change it from " \P " to "\P"."*). One case needs a space before the
	 * marker: a line ending in a backslash (so the run stays the line's own; the reader keeps the
	 * space and lpnDescText() trims it as the line's trailing space).
	 */
	EngCalcs.lpnDescInline = function (v) {
		var L = EngCalcs.lpnDescText(v).split('\n').map(function (l) {
			return l.replace(/(\\+)P/g, '\\$1P');
		}), out = L[0], k;
		for (k = 1; k < L.length; k++) {
			if (/\\$/.test(L[k - 1])) { out += ' \\P'; }
			else { out += '\\P'; }
			out += L[k];
		}
		return out;
	};
	/**
	 * lpnDescInline() read back: "\P" is a line break, "\\P" a typed "\P". Spaces round the
	 * marker are the text's own.
	 */
	EngCalcs.lpnDescFromInline = function (s) {
		var t = (s === undefined || s === null) ? '' : String(s);
		if (t.indexOf('\\P') < 0) { return t; }
		return t.replace(/(\\+)P/g, function (m, bs) { return bs.length === 1 ? '\n' : bs.slice(1) + 'P'; });
	};
	/**
	 * **A DESCRIPTION READ FROM A FILE GOES BACK OUT AS THE FILE SPELLED IT** while it still says the
	 * same text: CLAUDE.md's "only the user touches a file's numbers", applied to its words. A file
	 * that writes a bare `C:\Pumps`, is not re-spelled by an
	 * export nobody asked for. Kept in `rec.tok[key]` only when it differs from what the writer would
	 * say, and checked again at write time, so an edit retires it by itself (lpnNumText()'s rule).
	 */
	EngCalcs.lpnDescTokSet = function (rec, key, raw, text) {
		var r = (typeof raw === 'string') ? raw.replace(/\s+$/, '') : null;
		if (r !== null && r !== EngCalcs.lpnDescInline(text)
				&& EngCalcs.lpnDescText(EngCalcs.lpnDescFromInline(r)) === EngCalcs.lpnDescText(text)) {
			(rec.tok || (rec.tok = {}))[key] = r;
		} else if (rec.tok) {
			delete rec.tok[key];
			if (!Object.keys(rec.tok).length) { delete rec.tok; }
		}
	};
	/** The one-line text a description is written as: the file's own spelling while it still holds. */
	EngCalcs.lpnDescInlineOf = function (rec, key, text) {
		var t = rec && rec.tok ? rec.tok[key] : undefined;
		if (typeof t === 'string' && EngCalcs.lpnDescText(text)
				&& EngCalcs.lpnDescText(EngCalcs.lpnDescFromInline(t)) === EngCalcs.lpnDescText(text)) { return t; }
		return EngCalcs.lpnDescInline(text);
	};
	/** A first line plus the `;|` continuation texts the reader gathered, back into one description. */
	EngCalcs.lpnDescJoin = function (first, more) {
		return EngCalcs.lpnDescText([EngCalcs.lpnDescFromInline(first || '')].concat(more || []).join('\n'));
	};
	/** The same for a pattern, whose first line is the LAST comment line and whose `;|` lines precede it. */
	EngCalcs.lpnInpDescFromLinesAbove = function (lines) {
		var L = (lines || []).map(function (l) { return String(l).replace(/^\s*;/, ''); }), first;
		if (!L.length) { return ''; }
		first = L.pop().trim();
		return EngCalcs.lpnDescJoin(first, L.map(function (s) { return (s.charAt(0) === '|' ? s.slice(1) : s).replace(/\s+$/, ''); }));
	};
	/**
	 * The description a run of whole-line comments says: a plain `;` line is a line of its own
	 * (joined to the one before by a space, as several comment lines always were read), and a `;|`
	 * line continues the one before on a new line.
	 */
	EngCalcs.lpnInpDescFromLines = function (lines) {
		var res = '';
		(lines || []).forEach(function (l, k) {
			var s = String(l).replace(/^\s*;/, '');
			if (k > 0 && s.charAt(0) === '|') { res += '\n' + s.slice(1).replace(/\s+$/, ''); }
			else { s = EngCalcs.lpnDescFromInline(s.trim()); if (s) { res += (res ? ' ' : '') + s; } }
		});
		return EngCalcs.lpnDescText(res);
	};
	/** One word, because EPANET's reader stops at whitespace. Empty means the element has no tag. */
	EngCalcs.lpnTagText = function (v) {
		var t = (v === undefined || v === null) ? '' : String(v).trim();
		return t ? t.split(/\s+/)[0] : '';
	};
	function tagMapSame(a, b) {
		var i, k, ka, kb;
		for (i = 0; i < 2; i++) {
			k = i ? 'link' : 'node';
			ka = Object.keys((a || {})[k] || {}); kb = Object.keys((b || {})[k] || {});
			if (ka.length !== kb.length) { return false; }
			if (ka.some(function (id) { return a[k][id] !== b[k][id]; })) { return false; }
		}
		return true;
	}
	/** The `[TAGS]` lines this document now states. `src` wins while it still parses to them. */
	EngCalcs.lpnTagsText = function (live, src) {
		var m = live || { node: {}, link: {} }, out = [];
		if (src && src.length && tagMapSame(EngCalcs.lpnTagsParse(src), m)) { return src.slice(); }
		['node', 'link'].forEach(function (k) {
			Object.keys(m[k] || {}).forEach(function (id) {
				var t = EngCalcs.lpnTagText(m[k][id]);
				if (t) { out.push(reactRow([k === 'node' ? 'NODE' : 'LINK', id, t])); }
			});
		});
		return out;
	};

	// ------------------------------------------------------------------------------------------
	// **[ENERGY], INTERPRETED** (ROADMAP Task 566; dev/pump-energy.md).
	//
	// The one section on the carried list whose ANSWER IS MONEY. It was carried verbatim and never
	// read, so a file stating `Global Efficiency 75` arrived with no efficiency at all and the page
	// could not say what a pump costs to run. Read here on exactly the terms `[REACTIONS]` already
	// uses: the interpretation lives BESIDE the file's own text, never over it, and the exporter
	// writes the carried lines back character for character while the live values still parse out
	// of them.
	//
	// **NOTHING IN THIS SECTION CARRIES A UNIT, AND THAT IS WORTH SAYING RATHER THAN ASSUMING.**
	// An efficiency is a percent; a price is a currency per kWh and a demand charge a currency per
	// kW, and EPANET states energy in kWh and power in kW whatever the flow units are. A currency
	// is a LABEL, like the concentration unit beside a chemical's name: carried and shown, never
	// converted, with no currency family and no factor. So `[ENERGY]` needs no
	// engineHydraulics()/engineQuality() clone; the numbers cross to the engine as they stand.
	// **The dimensioned quantity in pump energy is the HEAD**, and it is already SI everywhere past
	// assembleModel().
	//
	// `Global Pattern` and a pump's own `PATTERN` name a price schedule: an id, not a number.
	// `PUMP <id> EFFIC <curve>` names a [CURVES] entry, and since Task 586 that is a reference into
	// `doc.curves` exactly as a pump's `HEAD` reference is -- one library, one editor, one rename
	// rule, and a curve two pumps share written once.
	var LPN_ENERGY_GLOBALS = [['globalEfficiency', 'Global Efficiency'],
		['globalPrice', 'Global Price'], ['globalPattern', 'Global Pattern'],
		['demandCharge', 'Demand Charge']];
	/**
	 * `[ENERGY]` as a record. Sparse, like `lpnReactionsParse`: a key is present only where the
	 * section stated it, so absent means "the file said nothing" and the exporter writes nothing.
	 *
	 * `effic`, `price` and `pattern` are keyed by PUMP id and are always objects, so no caller has
	 * to test for absence. `globalPattern`, `pattern` and `effic` hold the id VERBATIM: a pattern
	 * name is a name, and reading it as a number is how `P1` becomes NaN.
	 */
	EngCalcs.lpnEnergyParse = function (lines) {
		var out = { effic: {}, price: {}, pattern: {} };
		(lines || []).forEach(function (raw) {
			var line = String(raw), semi = line.indexOf(';'), w, k0, k1, k2;
			if (semi >= 0) { line = line.slice(0, semi); }
			line = line.trim();
			if (!line) { return; }
			w = line.split(/\s+/);
			k0 = (w[0] || '').toUpperCase();
			k1 = (w[1] || '').toUpperCase();
			if (k0 === 'GLOBAL') {
				if (k1 === 'EFFIC' || k1 === 'EFFICIENCY') { reactSet(out, 'globalEfficiency', reactNum(w[2])); }
				else if (k1 === 'PRICE') { reactSet(out, 'globalPrice', reactNum(w[2])); }
				else if (k1 === 'PATTERN' && w[2]) { out.globalPattern = w[2]; }
				return;
			}
			if (k0 === 'DEMAND' && k1 === 'CHARGE') { reactSet(out, 'demandCharge', reactNum(w[2])); return; }
			// A per-pump row. EPANET's own grammar: the keyword PUMP, the pump's id, then which of
			// the three this line states.
			if (k0 === 'PUMP' && w[1] && w[2]) {
				k2 = String(w[2]).toUpperCase();
				if ((k2 === 'EFFIC' || k2 === 'EFFICIENCY') && w[3]) { out.effic[w[1]] = w[3]; }
				else if (k2 === 'PRICE') { reactSet(out.price, w[1], reactNum(w[3])); }
				else if (k2 === 'PATTERN' && w[3]) { out.pattern[w[1]] = w[3]; }
			}
		});
		return out;
	};
	/**
	 * **THE CURVES A DOCUMENT CARRIES AS TEXT, AS NUMBERS.** `sections` is `doc.inpSections`; its
	 * `CURVES` entry holds the efficiency-curve lines a project saved before Task 586 carries.
	 * Returns `{ curveName: [[flow, percent], ...] }` in the file's own row order, empty for a
	 * document that carries none, so no caller has to test for absence.
	 *
	 * **THE ONE READER LEFT ON THAT PATH IS THE v10 -> v11 MIGRATION.** Nothing writes
	 * `inpSections.CURVES` any more: the section is composed from `doc.curves` (see
	 * `EngCalcs.lpnCurveLines`), so this exists to move an old project's carried lines into the
	 * library once and for all.
	 *
	 * **`flowToSI` IS THE WHOLE TRAP AND IT IS THE CALLER'S TO SUPPLY.** A curve's first column is a
	 * FLOW in the unit the document is working in; the engine input js/lpn-epanet.js writes is L/s
	 * always. Getting the factor wrong moves the money and nothing on screen looks wrong -- an
	 * efficiency curve read a thousand times too wide simply pins at its last point. The second
	 * column is a PERCENT and crosses untouched, which is why only one of the two is scaled.
	 * `dev/lpn-spike/pump-effic-curve-harness.js` anchors it on a GPM file.
	 */
	EngCalcs.lpnEfficCurves = function (sections, flowToSI) {
		var out = {}, k = (typeof flowToSI === 'number' && isFinite(flowToSI)) ? flowToSI : 1;
		(((sections || {}).CURVES) || []).forEach(function (raw) {
			var t = String(raw).split(';')[0].trim().split(/\s+/), x, y;
			if (t.length < 3) { return; }
			x = parseFloat(t[1]); y = parseFloat(t[2]);
			if (!isFinite(x) || !isFinite(y)) { return; }
			if (!out[t[0]]) { out[t[0]] = []; }
			out[t[0]].push([x * k, y]);
		});
		return out;
	};
	// ---- THE CURVE LIBRARY, READ AND WRITTEN (Task 586) ------------------------------------------
	//
	// **A CURVE IS A DOCUMENT OBJECT: `{ id, kind, points, src, tok }`.** `id` is the name the file
	// gave it and the name every reference uses; `kind` is what the file's own references say it is
	// (`head`, `effic`, `headloss`, `volume`, `other`); `points` are its pairs in the project's own
	// units; `src` is the file's own lines and `tok` the per-coordinate text.
	//
	// **WHY `kind` IS STORED RATHER THAN DERIVED.** EPANET puts a curve's type in an optional
	// `;PUMP:`-style COMMENT, which real files omit, so the type is really decided by who references
	// the curve. That inference is made once, at the one place every reference is read, and recorded
	// -- so the Library can label a column and pick a unit without walking every element, and a
	// curve nobody references keeps an identity instead of being dropped.
	// **EPANET'S FOUR CURVE TYPES, AND THEY ARE THE WHOLE SET** (Tom, 2026-09-05: *"there will be
	// four kinds of curve, Pump (head), (Pump) Efficiency, (Tank) Volume, and Headloss. Right?"* --
	// right, and `[CURVES]` has no fifth). `generic` is not a fifth kind: it is EPANET's own
	// G_CURVE, the state of a curve whose type neither its file nor any reference states, and no
	// control offers it as a choice.
	var LPN_CURVE_KINDS = { head: 1, effic: 1, headloss: 1, volume: 1, generic: 1 };
	EngCalcs.lpnCurveKinds = LPN_CURVE_KINDS;
	// The file's own word for each, both ways. EPANET writes the comment as `;PUMP:` and reads it
	// back the same way, so this one table is what makes a type survive a round trip.
	var INP_CURVE_TYPE = { PUMP: 'head', EFFICIENCY: 'effic', VOLUME: 'volume', HEADLOSS: 'headloss' },
		INP_CURVE_WORD = { head: 'PUMP', effic: 'EFFICIENCY', volume: 'VOLUME', headloss: 'HEADLOSS' };
	EngCalcs.lpnCurveTypeWord = function (kind) { return INP_CURVE_WORD[kind] || null; };
	/**
	 * The points `lines` state, in file order. The parse the exporter's fidelity test runs against
	 * its own source, and the one a saved document's carried lines are read with.
	 */
	EngCalcs.lpnCurveParse = function (lines) {
		var out = [];
		(lines || []).forEach(function (raw) {
			var t = String(raw).split(';')[0].trim().split(/\s+/), x, y;
			if (t.length < 3) { return; }
			x = parseFloat(t[1]); y = parseFloat(t[2]);
			if (!isFinite(x) || !isFinite(y)) { return; }
			out.push([x, y]);
		});
		return out;
	};
	/** Two point lists, compared exactly. Nothing here rounds. */
	function curvePtsSame(a, b) {
		if (!a || !b || a.length !== b.length) { return false; }
		for (var i = 0; i < a.length; i++) {
			if (a[i][0] !== b[i][0] || a[i][1] !== b[i][1]) { return false; }
		}
		return true;
	}
	EngCalcs.lpnCurvePointsSame = curvePtsSame;
	/**
	 * Every finite point of one curve, as `[[x, y], ...]`. The one filter, so the exporter, the
	 * engine and the Library cannot disagree about which half-typed rows count.
	 */
	EngCalcs.lpnCurvePoints = function (curve) {
		return ((curve && curve.points) || []).filter(function (p) {
			return p && isFinite(p[0]) && isFinite(p[1]);
		}).map(function (p) { return [+p[0], +p[1]]; });
	};
	/**
	 * **THE `[CURVES]` LINES ONE CURVE NOW STATES.** `xc`/`yc` are `{same, mul}` converters for the
	 * two axes, exactly as the element writers use.
	 *
	 * **THE FILE'S OWN LINES WIN WHILE THEY STILL SAY THIS CURVE** -- the same rule `[TAGS]`,
	 * `[SOURCES]` and the efficiency curves are already on, and what makes an untouched five-point
	 * pump curve come back character for character, comment and spacing included. Edit one point
	 * and the whole curve is composed, because a half-verbatim curve would be two writers.
	 */
	EngCalcs.lpnCurveLines = function (curve, xc, yc) {
		var pts = EngCalcs.lpnCurvePoints(curve),
			cx = xc || { same: true, mul: 1 }, cy = yc || { same: true, mul: 1 },
			word = INP_CURVE_WORD[curve && curve.kind], out = [];
		if (cx.same && cy.same && curve && curve.src && curve.src.length
				&& curvePtsSame(EngCalcs.lpnCurveParse(curve.src), pts)) {
			return curve.src.slice();
		}
		// **THE TYPE GOES OUT AS EPANET'S OWN COMMENT.** It is how EPANET itself persists a curve's
		// type, and it is the only place a curve NOTHING REFERENCES can carry one -- which the
		// Library's "Add a curve" button makes routinely. A `generic` curve states nothing, because
		// there is nothing to state.
		if (word) {
			var cn = EngCalcs.lpnDescInline(curve.note);
			out.push(';' + word + ':' + (cn ? ' ' + cn : ''));
		}
		pts.forEach(function (p, i) {
			out.push(reactRow([curve.id,
				cx.same ? EngCalcs.lpnNumText(curve, i + 'x', p[0]) : String(p[0] * cx.mul),
				cy.same ? EngCalcs.lpnNumText(curve, i + 'y', p[1]) : String(p[1] * cy.mul)]));
		});
		return out;
	};

	function energySame(a, b) {
		var i;
		for (i = 0; i < LPN_ENERGY_GLOBALS.length; i++) {
			if (a[LPN_ENERGY_GLOBALS[i][0]] !== b[LPN_ENERGY_GLOBALS[i][0]]) { return false; }
		}
		return reactMapSame(a.effic, b.effic) && reactMapSame(a.price, b.price)
			&& reactMapSame(a.pattern, b.pattern);
	}
	/**
	 * The `[ENERGY]` lines this document now states, or [] where it states none.
	 * `src` wins whenever it still parses to the same record, so an untouched file round-trips
	 * byte for byte. Net1, Net2 and Net3 all state this section.
	 */
	EngCalcs.lpnEnergyText = function (live, src) {
		var e = live || {}, out = [], now = {
			effic: e.effic || {}, price: e.price || {}, pattern: e.pattern || {}
		};
		LPN_ENERGY_GLOBALS.forEach(function (pair) { now[pair[0]] = e[pair[0]]; });
		if (src && src.length && energySame(EngCalcs.lpnEnergyParse(src), now)) { return src.slice(); }
		// EPANET's own writer order: the globals, then every pump that states something of its own.
		LPN_ENERGY_GLOBALS.forEach(function (pair) {
			if (e[pair[0]] === undefined || e[pair[0]] === null || e[pair[0]] === '') { return; }
			out.push(reactRow([pair[1], String(e[pair[0]])]));
		});
		[['effic', 'EFFIC'], ['price', 'PRICE'], ['pattern', 'PATTERN']].forEach(function (pair) {
			var m = now[pair[0]];
			Object.keys(m).forEach(function (id) {
				if (m[id] === undefined || m[id] === null || m[id] === '') { return; }
				out.push(reactRow(['PUMP', id, pair[1], String(m[id])]));
			});
		});
		return out;
	};

	// `Map` and `Hydraulics USE/SAVE`, as the file's own characters. The value is split back into
	// its own tokens so `Hydraulics USE net.hyd` comes out as three columns the way it went in,
	// rather than as a keyword and one long string.
	var LPN_FILE_LINES = [['map', 'Map'], ['hydraulics', 'Hydraulics']];
	function fileOptionRows(files, row) {
		var f = files || {}, out = '';
		LPN_FILE_LINES.forEach(function (pair) {
			if (f[pair[0]] === undefined || f[pair[0]] === null || f[pair[0]] === '') { return; }
			out += row([pair[1]].concat(String(f[pair[0]]).split(/\s+/))) + '\n';
		});
		// Every other `[OPTIONS]` line the source stated and this page does not read, in the order
		// it stated them, each token exactly as it came. See the importer's note: this is the
		// section carry one level down, and it is why a new EPANET option needs no edit here.
		(f.other || []).forEach(function (toks) {
			if (toks && toks.length) { out += row(toks) + '\n'; }
		});
		return out;
	}

	// `scenarioDM`, when the caller supplies one, REPLACES the document's `Demand Multiplier` --
	// the export writes the scenario the user is looking at, which is already what `opts.effective`
	// does to every element property. Undefined leaves the document's own key exactly as it is,
	// present or absent, so sparse in stays sparse out.
	function hydraulicOptionRows(hyd, row, scenarioDM, pressNum) {
		var h = hyd || {}, out = '';
		if (scenarioDM !== undefined && scenarioDM !== null) {
			h = Object.assign({}, h, { demandMultiplier: scenarioDM });
		}
		LPN_OPT_LINES.forEach(function (pair) {
			if (h[pair[0]] === undefined || h[pair[0]] === null) { return; }
			out += row([pair[1], typeof h[pair[0]] === 'number' ? EngCalcs.lpnNumText(h, pair[0], h[pair[0]]) : String(h[pair[0]])]) + '\n';
		});
		// **PRESSURE-DRIVEN ANALYSIS** (Task 762), EPANET's own order, sparse like every line above.
		// The pressures are stored in the project's pressure unit; `pressNum` writes them in the
		// file's, and hands the user's own characters back while nothing has changed.
		if (h.demandModel) { out += row(['Demand', 'Model', String(h.demandModel)]) + '\n'; }
		// The three companions go out only when PDA is chosen, or when the source file stated them
		// (carried, character for character). Numbers left behind after a switch back to demand
		// driven are not written: EPANET's own reader refuses them.
		var pdaOn = String(h.demandModel || '').toUpperCase() === 'PDA';
		[['minPressure', 'Minimum', true], ['reqPressure', 'Required', true],
			['pressureExponent', 'Pressure', false]].forEach(function (t) {
			var v = h[t[0]];
			if (!pdaOn && !h.pdaSrc) { return; }
			if (typeof v !== 'number' || !isFinite(v)) { return; }
			out += row([t[1], t[0] === 'pressureExponent' ? 'Exponent' : 'Pressure',
				t[2] && pressNum ? pressNum(h, t[0], v) : EngCalcs.lpnNumText(h, t[0], v)]) + '\n';
		});
		if (h.unbalanced) {
			out += row(['Unbalanced', h.unbalanced === 'continue' ? 'Continue' : 'Stop']
				.concat(h.unbalanced === 'continue' && h.unbalancedTrials !== undefined
					? [String(h.unbalancedTrials)] : [])) + '\n';
		}
		return out;
	}


	/**
	 * Write an EPANET `.inp` for a saved lpn_ document.
	 *
	 *   doc   the saved document shape (docFromInp / serializeProject)
	 *   opts  .effective(el, prop)  scenario resolver; default is Base (`el['_' + prop]`)
	 *         .coordOverride(id)    {x, y} the ACTIVE SCENARIO moved this node to, or null
	 *         .textOverride(id)     the ACTIVE SCENARIO's own {x?, y?, align?, valign?} for a Text,
	 *                               or null: x/y an absolute outward point for a free Text, an
	 *                               offset in this document's frame for an attached one
	 *         .demandRows(node)     the ACTIVE SCENARIO's own demand list for this junction
	 *                               ([{base, pattern, category, tok?}]), or null for the document's
	 *         .demandMultiplier      the active scenario's own, if it has one; the document's otherwise
	 *         .times                {duration?, hydraulicStep?, text} the ACTIVE SCENARIO states, or null
	 *         .labelSize(label)     {w, h} of the rendered label IN MAP UNITS, for the corner shift
	 *         .title                [TITLE] text; default doc.project.name
	 *
	 * Returns { ok: true, inp: text, differences: [{code, ids, detail}] }, `differences` being the
	 * export-side twin of the reader's `dropped`: everything this file cannot say, said out loud.
	 * { ok: false, error, detail } is refusal, and there is exactly one cause -- a unit whose
	 * magnitude this browser does not know, where a conversion is unavoidable. Per CLAUDE.md a unit
	 * we cannot convert is NAMED and the operation refused, never guessed at.
	 */
	EngCalcs.lpnExportInp = function (doc, opts) {
		opts = opts || {};
		// The properties a document stores under their own name rather than an underscore, which
		// every one became overridable as (Tom, 2026-10-12; LPN_BARE_PROP in js/looped-network.js).
		var BARE = { demFollow: 1, elev: 1, bottomElev: 1, minLevel: 1, maxLevel: 1, tankDiameter: 1, volCurve: 1, minVolume: 1, overflow: 1, mixingModel: 1, mixingFraction: 1,
			headPattern: 1, speed: 1, speedPattern: 1, power: 1 };
		// A caller's resolver written before then reads `_prop` only; a bare one it cannot find is
		// read off the element, which is what Base holds.
		var effIn = typeof opts.effective === 'function' ? opts.effective : function (el, prop) { return el['_' + prop]; },
			eff = function (el, prop) { var v = effIn(el, prop); return (v === undefined && BARE[prop]) ? el[prop] : v; };
		/**
		 * **A NODE THE ACTIVE SCENARIO HAS MOVED** (ROADMAP Task 674). Deliberately NOT through
		 * `eff()`, and the reason is the frame: this writer is handed the SERIALIZED document, whose
		 * coordinates are already absolute in the file's own frame, while `effective()` reads the
		 * LIVE document and adds the live origin to whatever it finds. Asking it here would add an
		 * origin twice.
		 *
		 * The override is itself an absolute outward pair, which is the frame these rows are written
		 * in, so it goes straight into the row.
		 */
		var covOf = typeof opts.coordOverride === 'function' ? opts.coordOverride : function () { return null; };
		// A Text the active scenario moved or reshaped (Tom, 2026-10-12), on the node's rule above.
		var txOf = typeof opts.textOverride === 'function' ? opts.textOverride : function () { return null; };
		// A scenario that owns a junction's whole demand list (R-369) hands it over here; null is
		// the document's own rows, read by EngCalcs.lpnDemandRows() exactly as before.
		var ovRowsOf = typeof opts.demandRows === 'function' ? opts.demandRows : function () { return null; };
		var movedByScenario = [];
		function isActive(el) {
			var a = eff(el, 'active');
			return a === undefined || a === null || a === true;
		}
		var differences = [], failure = null;
		// **THE CUSTOMER ROWS, WORKED OUT ONCE** (Task 247), through the same function the editor's
		// own totals go through -- so the file and the screen cannot disagree about what a junction
		// draws. Empty for every document that has no customers, which is every document written
		// before they existed.
		var custByNode = EngCalcs.lpnCustomerRowsByNode(doc);
		function diff(code, ids, detail) {
			differences.push({ code: code, ids: ids || [], detail: detail === undefined ? null : detail });
		}

		var units = doc.units || {},
			settings = doc.settings || {},
			origin = (doc.origin && isFinite(doc.origin.x) && isFinite(doc.origin.y)) ? doc.origin : { x: 0, y: 0 };

		// ---- which .inp unit set this project is written in ----
		// The FLOW selector decides, because the flow keyword is the only unit an `.inp` states.
		var flowUnit = units.lpn_u_flow, flowKey = null, kw;
		for (kw in FLOW_KEYWORD_UNIT) {
			if (FLOW_KEYWORD_UNIT[kw] === flowUnit) { flowKey = kw; break; }
		}
		if (!flowKey) {
			// The three flow units this page offers that EPANET has no keyword for (m3ps, lph, gph).
			// The file cannot name them, so the flows convert into the keyword of the same system and
			// the user is told which. The alternative -- writing the number under a keyword that
			// means something else -- is the silent corruption this module exists to prevent.
			flowKey = (units.lpn_u_length === 'ft' || units.lpn_u_diameter === 'in') ? 'GPM' : 'LPS';
			diff('flow-units-not-epanet', [], (flowUnit || '?') + ' -> ' + flowKey);
		}
		var sys = FLOW_UNITS[flowKey].system, fileU = FILE_UNITS[sys];

		// A converter between two unit NAMES. `same` is the pass-through case, decided by the FACTORS
		// being identical rather than the names being equal: nothing is multiplied, so the user's own
		// token survives. Anything else really does convert, and says so once.
		function converter(projUnit, fileUnit, what) {
			var table = EngCalcs.unitFactors || {},
				fp = Object.prototype.hasOwnProperty.call(table, projUnit) ? table[projUnit] : undefined,
				ff = Object.prototype.hasOwnProperty.call(table, fileUnit) ? table[fileUnit] : undefined;
			if (!projUnit || fp === undefined) {
				if (!failure) { failure = { ok: false, error: 'unknown-unit', detail: projUnit || what }; }
				return { same: true, mul: 1 };
			}
			if (ff === undefined || fp === ff) { return { same: true, mul: 1 }; }
			diff('unit-converted', [], what + ': ' + projUnit + ' -> ' + fileUnit);
			return { same: false, mul: ff / fp };
		}
		// **D-W ROUGHNESS IS A LENGTH IN EPANET'S OWN UNIT** (EPANET 2.2 manual, Network Data):
		// millimetres in an SI file, MILLIFEET in a US one. Both are units the Roughness selector
		// offers, so a project whose selector shows the file's unit passes its characters through
		// and any other unit converts, said once. H-W's C and C-M's n are dimensionless and pass
		// through. A document saved before the selector existed has no unit to convert from; it is
		// written as stored, as it always was.
		var cRough = { same: true, mul: 1 };
		if ((doc.settings || {}).method === 'dw' && units.lpn_u_roughness) {
			cRough = converter(units.lpn_u_roughness, sys === 'si' ? 'mm' : 'millifeet', 'roughness');
		}
		var cLen = converter(units.lpn_u_length, fileU.len, 'length'),
			cDia = converter(units.lpn_u_diameter, fileU.dia, 'diameter'),
			cHead = converter(units.lpn_u_elevhead, fileU.head, 'elevation'),
			cPress = converter(units.lpn_u_pressure, fileU.press, 'pressure'),
			cFlow = converter(units.lpn_u_flow, FLOW_KEYWORD_UNIT[flowKey], 'flow');
		// **A TANK'S MinVol IS THE FILE'S LENGTH UNIT CUBED** and the project holds it in its Volume
		// unit (Task 857), so it converts exactly as a length does: only when the two differ, said
		// once, and the file's own characters otherwise. Made only when a tank states one, so a file
		// with none never reports a volume conversion it did not make. A document saved before the
		// Volume selector existed typed it in its Length unit cubed, and still writes that way.
		var cVolMade = null;
		function cVolume() {
			if (cVolMade) { return cVolMade; }
			var vk = units.lpn_u_volume || EngCalcs.lpnCubedVolumeKey(units.lpn_u_length);   // the page's own reading (cubedVolumeUnit()) of a document that states no Volume unit
			cVolMade = vk ? converter(vk, fileU.vol, 'volume') : (cLen.same ? PLAIN : { same: false, mul: Math.pow(cLen.mul, 3) });
			return cVolMade;
		}
		var PLAIN = { same: true, mul: 1 };
		if ((doc.nodes || []).some(function (x) { return x.type === 'tank' && eff(x, 'minVolume') > 0; }) || (doc.assemblies || []).some(function (a) { return a && a.pt && a.pt.curve; })) { cVolume(); }   // before the gate below: an unknown Volume unit fails here, as MinVol's does
		if (failure) { return failure; }

		// ONE NUMBER, WRITTEN. `rec`/`key` name where the file's own text was kept, and lpnNumText()
		// hands it back only while it still states this value -- so an edited number loses its token
		// by itself, and a converted one never had a claim to it (`same` is false, the arithmetic
		// moves the value, and the text no longer parses to it).
		function n(c, rec, key, value) {
			var v = (typeof value === 'number' && isFinite(value)) ? value : 0;
			if (c.same) { return EngCalcs.lpnNumText(rec, key, v); }
			return String(v * c.mul);
		}
		// A dimensionless number -- roughness C, minor loss k, a map coordinate. Same token rule (PLAIN, above).

		// Column-separated like EPANET's own writer, because the first thing anybody does with an
		// exported file is read it.
		function row(cells) {
			var out = '', i;
			for (i = 0; i < cells.length; i++) { out += (i ? '\t' : ' ') + String(cells[i]); }
			return out;
		}

		/**
		 * **THE DESCRIPTION, BACK ON THE END OF THE ROW WHERE EPANET PUTS IT** (Task 674). One
		 * function, so the six sections that carry one cannot come to six conclusions about how a
		 * description is written -- and so `\t;` is spelled once.
		 *
		 * `lpnDescText()` again rather than the stored string: the popup, the table and Find and
		 * replace all clean at their own doors, so this is a no-op for anything typed on this page
		 * -- but a hand-edited project file can hold a newline, and a newline here would BREAK THE
		 * FILE, turning the rest of a description into a data row EPANET would reject. Nothing is
		 * reported because nothing typed here can reach this state; see lpnDescText's own note for
		 * what is refused and why a `;` and a tab are not.
		 *
		 * EPANET's own writer emits a bare `;` on every row and this one writes none, exactly as it
		 * writes no column-heading comment: both are decoration, and inp-export-harness.js compares
		 * tokens with comments stripped.
		 */
		function descOf(el) {
			var d = EngCalcs.lpnDescInlineOf(el, 'desc', el && el.desc);
			return d ? '\t;' + d : '';
		}

		var junctions = [], reservoirs = [], tanks = [], pipes = [], pumps = [], valves = [],
			virtualIds = [], followIds = [],
			curves = [], emitters = [], statuses = [], coords = [], verts = [], labelRows = [],
			demandRows = [],
			nodeById = {}, linkById = {}, omitted = {}, offLink = {}, i, j, nd, lk, lb;
		// **THE CURVE LIBRARY** (Task 586), indexed by name so a reference resolves in one step.
		// **EVERY CURVE IS WRITTEN, REFERENCED OR NOT**, which is why there is no "used" set here to
		// filter by: a curve nothing points at is a legitimate document object now (the Library makes
		// them), and dropping one on export would be the silent loss this module exists to prevent.
		// A curve whose only pump a scenario switched off is still the document's, not that pump's.
		var docCurves = (doc.curves || []), curveById = {};
		docCurves.forEach(function (c) { if (c && c.id !== undefined) { curveById[c.id] = c; } });

		// ---- THE TWO THINGS THAT FLATTEN (ROADMAP Tasks 465 and 590, dev/pipe-library-design.md §6) ----
		//
		// **THEY ARE TWO DIFFERENT LOSSES AND THEY DO NOT SHARE A MESSAGE.**
		//
		//   - A LIBRARY PIPE loses its INDIRECTION. Every number still goes out byte for byte -- the
		//     definition's diameter and roughness are written on each pipe's own row -- so Task 281's
		//     round trip is untouched. What is gone is that four hundred pipes were one definition.
		//   - A FITTINGS LIST loses its ITEMISATION. The summed k was exportable before this feature
		//     existed, so nothing about the export is worse than it was; only the elbows, valves and
		//     tees behind the number are gone.
		//
		// **BOTH ARE REPORTED ONLY WHERE THEY REALLY HAPPEN.** A network with no types and no lists
		// gets neither, which is the whole discipline: a warning that fires on every export teaches
		// people to dismiss it. The ids are the PIPES affected, so the caller can state a count the
		// way find and replace does.
		var typedPipes = [], typesUsed = {}, fittedPipes = [],
			fittingSetById = {};
		(doc.fittingSets || []).forEach(function (f) {
			if (f && f.id !== undefined) { fittingSetById[f.id] = f; }
		});
		/**
		 * A LINK'S MINOR LOSS, AND WHERE IT CAME FROM. `derived` is what decides whether the file's
		 * own token may be reused: a summed k is a number this page computed, so it has no claim on
		 * text the user typed, and lpnNumText() must not be asked for one.
		 */
		function linkMinorLoss(lk) {
			var id = eff(lk, 'fittingsId'),
				set = (id && Object.prototype.hasOwnProperty.call(fittingSetById, id))
					? fittingSetById[id] : null;
			if (set && typeof EngCalcs.lpnFittingsSum === 'function') {
				return { derived: true, k: EngCalcs.lpnFittingsSum(set) };
			}
			return { derived: false, k: eff(lk, 'k') || 0 };
		}
		function minorLossText(lk) {
			var ml = linkMinorLoss(lk);
			if (!ml.derived) { return n(PLAIN, lk, '_k', ml.k); }
			fittedPipes.push(lk.id);
			return String(ml.k);
		}

		// ---- nodes ----
		for (i = 0; i < (doc.nodes || []).length; i++) {
			nd = doc.nodes[i];
			nodeById[nd.id] = nd;
			if (!isActive(nd)) { omitted[nd.id] = 1; continue; }
			// Follow DEM (Task 867), as the scenario being written states it: a junction or a tank, never a reservoir.
			if (nd.type !== 'reservoir' && eff(nd, 'demFollow') === true) { followIds.push(nd.id); }
			if (nd.type === 'reservoir') {
				// A blank head means "the water surface follows the ground", which is a rule of this
				// page and not of the file. EPANET states one number, so the rule is resolved here --
				// exactly as reservoirHead() resolves it for the solver.
				var rh = eff(nd, 'head');
				// **THE HEAD PATTERN IS THE THIRD COLUMN, AND IT IS THE NODE'S OWN OR NOTHING**
				// (Task 248.02) -- the same rule the junction's pattern column follows below. There
				// is no document-wide default for a head pattern in EPANET, so a blank column here
				// really does mean "no pattern" and writing one would state what the user never did.
				var rpat = eff(nd, 'headPattern') ? [String(eff(nd, 'headPattern'))] : [];
				if (rh === undefined || rh === null || rh === '') {
					reservoirs.push(row([nd.id, n(cHead, nd, 'elev', eff(nd, 'elev') || 0)].concat(rpat)) + descOf(nd));
				} else {
					reservoirs.push(row([nd.id, n(cHead, nd, '_head', rh)].concat(rpat)) + descOf(nd));
				}
			} else if (nd.type === 'tank') {
				// ID Elev InitLvl MinLvl MaxLvl Diam MinVol. The first four are in the ELEVATION
				// unit. **THE DIAMETER IS NOT** (CLAUDE.md: "Tank diameter is in the LENGTH unit") --
				// it is a horizontal distance across the vessel, so it converts with `cLen`, the same
				// converter a pipe's own length uses, and NOT with `cHead` the way it used to: a
				// project whose Length and Elevation/Head selectors differ (a state the mixed-units
				// test below exists to reach) now moves the diameter by the right factor instead of
				// the wrong one. MinVol 0 is EPANET's own "no separate minimum volume".
				// **AND THE VOLUME CURVE'S NAME IN COLUMN EIGHT WHERE THE FILE PUT IT** (Task 586).
				// Written only where the tank states one, so a cylindrical tank's row is unchanged.
				// **COLUMN TWO IS THE BASE, NEVER THE GROUND** (Tom, 2026-10-11): EPANET's tank
				// Elevation is the vessel floor. The ground is this page's pressure datum and has no
				// column in [TANKS], so it is not written; a blank base is at the ground, and is
				// written as that number in the ground's own characters.
				// Both through eff(): a scenario may hold its own base or ground (2026-10-12).
				var tankBottom = eff(nd, 'bottomElev'),
					tankBaseKey = (typeof tankBottom === 'number' && isFinite(tankBottom)) ? 'bottomElev' : 'elev',
					tankBase = eff(nd, tankBaseKey) || 0;   // EngCalcs.lpnTankBottom's rule, spelled here so this module stands alone
				var tankRow = [nd.id,
					n(cHead, nd, tankBaseKey, tankBase),
					n(cHead, nd, '_level', eff(nd, 'level') || 0),
					n(cHead, nd, 'minLevel', eff(nd, 'minLevel') || 0),
					n(cHead, nd, 'maxLevel', eff(nd, 'maxLevel') || 0),
					n(cLen, nd, 'tankDiameter', eff(nd, 'tankDiameter') || 0),
					// MinVol, as the file wrote it unless the Volume unit differs from the file's length
					// unit cubed. Absent is EPANET's own 0, "no separate minimum volume".
					(typeof eff(nd, 'minVolume') === 'number' && isFinite(eff(nd, 'minVolume')))
						? n(eff(nd, 'minVolume') === 0 ? PLAIN : cVolume(), nd, 'minVolume', eff(nd, 'minVolume')) : '0'];
				if (eff(nd, 'volCurve')) {
					tankRow.push(String(eff(nd, 'volCurve')));
				} else if (eff(nd, 'overflow')) {
					tankRow.push(nd.volColumn || '*');   // the eighth column stands aside for the ninth
				}
				if (eff(nd, 'overflow')) { tankRow.push(String(eff(nd, 'overflow'))); }
				tanks.push(row(tankRow) + descOf(nd));
			} else {
				// **THE PATTERN COLUMN IS THE JUNCTION'S OWN OR NOTHING** (Task 423). A blank column
				// means [OPTIONS] Pattern applies, which is written once below -- so writing the
				// document-wide default into every row here would be putting a name the file never
				// stated at this row into a column that says the file did.
				//
				// **A JUNCTION WITH DEMAND CATEGORIES GOES OUT ITEMIZED** (Task 468), one [DEMANDS]
				// row each and NO demand column here at all -- which is EPANET's own writer's
				// layout, and the only unambiguous one, since [DEMANDS] REPLACES this column. Any
				// lumping for readability is a decision the property popup and the Tables pane get
				// to make; the file states the rows.
				// **A CUSTOMER'S DEMAND RIDES OUT AS A [DEMANDS] ROW ON THE JUNCTION IT LUMPS AT**
				// (Task 247). EPANET has no customer object, so the numbers go out and the
				// geometry cannot -- reported per meter below, never dropped in silence. Appended
				// after the junction's own rows because the total is ADDITIVE (Tom, 2026-08-24):
				// what the junction says plus what its customers say, in one direction, with
				// nothing the user typed rewritten by a symbol placed somewhere else.
				var crows = custByNode[nd.id] || [];
				var ovRows = ovRowsOf(nd);
				var drows = (ovRows
					? ovRows.map(function (r) {
						return { base: r.base, pattern: r.pattern || null, category: r.category || null, rec: r, key: 'base' };
					})
					: EngCalcs.lpnDemandRows(nd, eff(nd, 'demand') || 0)).concat(crows);
				// **A JUNCTION WITH CUSTOMERS IS ITEMIZED WHETHER OR NOT IT WAS BEFORE**, because
				// the [JUNCTIONS] demand column can hold exactly one number and there are now at
				// least two. A junction with NO customers is untouched by this, which is what
				// keeps every Net1/2/3 token identical (dev/lpn-spike/inp-export-harness.js).
				if (EngCalcs.lpnDemandItemized(nd) || crows.length ||
						(ovRows && (ovRows.length > 1 || ovRows[0].category))) {
					junctions.push(row([nd.id, n(cHead, nd, 'elev', eff(nd, 'elev') || 0)]) + descOf(nd));
					for (j = 0; j < drows.length; j++) {
						// The CATEGORY is a trailing comment, not a column -- see the reader's note
						// at [DEMANDS]. Written verbatim, with anything that would start a second
						// comment or break the line taken out, because it is a name the user typed.
						demandRows.push(row([nd.id,
							n(cFlow, drows[j].rec, drows[j].key, drows[j].base || 0)].concat(
							drows[j].pattern ? [String(drows[j].pattern)] : [])) +
							(drows[j].category
								? '\t;' + String(drows[j].category).replace(/[;\r\n]+/g, ' ')
								: ''));
					}
				} else {
					junctions.push(row([nd.id,
						n(cHead, nd, 'elev', eff(nd, 'elev') || 0),
						n(cFlow, drows[0].rec, drows[0].key, drows[0].base || 0)].concat(
						drows[0].pattern ? [String(drows[0].pattern)] : [])) + descOf(nd));
				}
				var em = eff(nd, 'emitter');
				if (em > 0) {
					// THE ONE QUANTITY THAT CANNOT COME BACK AS TEXT, and it is the same exception the
					// reader documents at [EMITTERS]: the coefficient is held in the solver's own SI
					// terms (m3/s per metre^gamma) because this page has no display unit for it, so
					// the file's number was converted on the way in and converts back here. The VALUE
					// returns; the characters need not.
					emitters.push(row([nd.id, String(em *
						Math.pow(sys === 'us' ? PSI_M : 1, settings.emitterExponent || 0.5) /
						FLOW_UNITS[flowKey].toSI)]));
				}
			}
			// **AN EPANET FILE HOLDS ONE POSITION PER NODE, so it states the one on screen and says
			// so.** That is the rule every other property here already follows -- the export writes
			// the scenario the user is looking at -- and a position is no different in kind from a
			// demand. What the format cannot hold is the OTHER scenarios' positions, which is a
			// difference, and a difference is reported rather than dropped in silence.
			//
			// Still through `n(PLAIN, nd, ...)`: lpnNumText() hands a kept token back only while it
			// still states the value it was read for, so an overridden coordinate loses the file's
			// own characters by itself and a Base one keeps them.
			var cov = covOf(nd.id), cx = (nd.x || 0) + origin.x, cy = (nd.y || 0) + origin.y;
			if (cov && (typeof cov.x === 'number' || typeof cov.y === 'number')) {
				if (typeof cov.x === 'number') { cx = cov.x; }
				if (typeof cov.y === 'number') { cy = cov.y; }
				movedByScenario.push(nd.id);
			}
			coords.push(row([nd.id, n(PLAIN, nd, 'x', cx), n(PLAIN, nd, 'y', cy)]));
		}
		if (movedByScenario.length) { diff('node-coords-scenario', movedByScenario); }

		// ---- links ----
		// A VIRTUAL PIPE IS ONE MARKED VIRTUAL OR OF LENGTH 0 (Tom, 2026-11-09): length 0 is what the word
		// means, and EPANET refuses it. Its stand-in is 0.01 m of TWICE the project's widest ordinary pipe (Tom,
		// 2026-12-21: EPANET should get a stand-in at least twice the largest ordinary pipe), the scenario's own diameters, in the file's
		// diameter unit; 1000 mm only when there is no ordinary pipe.
		function isVirtualPipe(l) { return l.type === 'pipe' && (l.virtual === true || eff(l, 'length') === 0); }
		var widest = null;
		for (i = 0; i < (doc.links || []).length; i++) {
			lk = doc.links[i];
			if (lk.type === 'pipe' && isActive(lk) && !isVirtualPipe(lk) && (eff(lk, 'diameter') || 0) > (widest ? eff(widest, 'diameter') : 0)) { widest = lk; }
		}
		function standInFor(lk) { return (lk && lk.standDia && cDia.same) ? lk.standDia : standInDia; }
		var standInDia = widest ? String(Number((2 * eff(widest, 'diameter') * (cDia.same ? 1 : cDia.mul)).toPrecision(12))) : (sys === 'us' ? '40' : '1000');
		for (i = 0; i < (doc.links || []).length; i++) {
			lk = doc.links[i];
			linkById[lk.id] = lk;
			if (!isActive(lk)) { offLink[lk.id] = 1; continue; }
			if (omitted[lk.from] || omitted[lk.to]) {
				// A link to a node this scenario switched off has nowhere to land, and EPANET rejects
				// a file naming a node it does not contain.
				diff('inactive-node-link', [lk.id]);
				offLink[lk.id] = 1;
				continue;
			}
			var status = eff(lk, 'status') === 'closed' ? 'Closed' : 'Open',
				// EPANET's own token for a check-valve pipe; only a pipe row has the column for it.
				pipeStatus = lk.type === 'pipe' && eff(lk, 'status') === 'cv' ? 'CV' : status,
				dia = n(cDia, lk, '_diameter', eff(lk, 'diameter') || 0);
			if (lk.type === 'valve') {
				var vt = (lk.valveType || 'TCV').toUpperCase(),
					setting = eff(lk, 'setting') || 0,
					settingText;
				// A SETTING IS A DIFFERENT QUANTITY PER TYPE and there is no symptom when it goes out
				// in the wrong one -- the same trap js/lpn-epanet.js's [VALVES] writer carries, and
				// the reader's valveSettingUnit() states the type table.
				if (vt === 'FCV') { settingText = n(cFlow, lk, '_setting', setting); }
				else if (vt === 'PRV' || vt === 'PSV' || vt === 'PBV') { settingText = n(cPress, lk, '_setting', setting); }
				else { settingText = n(PLAIN, lk, '_setting', setting); }
				if (vt === 'GPV') {
					// **A GPV NAMES A LIBRARY CURVE** (Task 586), through the resolver seam like
					// every other overridable property: the reference is what a scenario overrides,
					// and the curve behind it belongs to the document.
					var gname = eff(lk, 'curveId'),
						gcurve = gname ? curveById[gname] : null;
					if (!gcurve || !EngCalcs.lpnCurvePoints(gcurve).length) {
						// EPANET rejects a GPV naming a curve that is not there, so an empty one goes
						// out as an open throttle and is reported -- which is what the reader does in
						// the other direction.
						diff('gpv-no-curve-as-open', [lk.id]);
						vt = 'TCV';
						settingText = '0';
					} else {
						settingText = gname;
					}
				}
				// A TCV's minor-loss column is ignored by EPANET while it regulates and is its whole loss when fixed open
				// (hydcoeffs.c tcvcoeff()), so it is written as stated.
				valves.push(row([lk.id, lk.from, lk.to, dia, vt, settingText,
					n(PLAIN, lk, '_k', eff(lk, 'k') || 0)]) + descOf(lk));
				// A valve row has no status column; a closed one is stated in [STATUS].
				if (status === 'Closed') { statuses.push(row([lk.id, 'Closed'])); }
				else if (lk.valveOpen && vt !== 'GPV') { statuses.push(row([lk.id, 'Open'])); }
			} else if (lk.type === 'pump') {
				// **A PUMP NAMES A LIBRARY CURVE** (Task 586). The reference goes through the
				// resolver seam, because it is overridable (Tom, 2026-09-05: *"Scenario pump
				// reference: Yes."*), and the points behind the name are the document's -- written
				// once in [CURVES] however many pumps share them.
				var cname = eff(lk, 'curveId'),
					pcurve = cname ? curveById[cname] : null,
					pts = pcurve ? EngCalcs.lpnCurvePoints(pcurve) : [];
				var ppow = eff(lk, 'power'),
					powBad = !(typeof ppow === 'number' && isFinite(ppow) && ppow > 0) && !pts.length && lk.powerRaw !== undefined;
				if ((typeof ppow === 'number' && isFinite(ppow) && ppow > 0) || powBad) {
					// **A CONSTANT-POWER PUMP** states `POWER p` in place of `HEAD c`, in the file's own power unit (kW or hp,
					// the unit the page shows it in), with the same SPEED / PATTERN pairs and the same token rule as a curve pump.
					var powRow = [lk.id, lk.from, lk.to, 'POWER ' + (powBad ? lk.powerRaw : n(PLAIN, lk, 'power', ppow))],
						psp2 = eff(lk, 'speed');
					if (typeof psp2 === 'number' && isFinite(psp2) && psp2 !== 1) { powRow.push('SPEED ' + n(PLAIN, lk, 'speed', psp2)); }
					if (eff(lk, 'speedPattern')) { powRow.push('PATTERN ' + String(eff(lk, 'speedPattern'))); }
					pumps.push(row(powRow) + descOf(lk));
					if (status === 'Closed') { statuses.push(row([lk.id, 'Closed'])); }
				} else if (pts.length) {
					// **KEYWORD-VALUE PAIRS, AND ONLY THE ONES THIS PUMP ACTUALLY STATES** (Task
					// 248.02). EPANET reads a [PUMPS] row as `HEAD c [SPEED s] [PATTERN p]` in any
					// order; a speed of exactly 1 is EPANET's own default, so writing it would put a
					// column in the file that the file it came from did not have. The SPEED token is
					// kept like every other number's, so `1.20` returns as `1.20`.
					var pumpRow = [lk.id, lk.from, lk.to, 'HEAD ' + cname],
						psp = eff(lk, 'speed');
					if (typeof psp === 'number' && isFinite(psp) && psp !== 1) {
						pumpRow.push('SPEED ' + n(PLAIN, lk, 'speed', psp));
					}
					if (eff(lk, 'speedPattern')) { pumpRow.push('PATTERN ' + String(eff(lk, 'speedPattern'))); }
					pumps.push(row(pumpRow) + descOf(lk));
					if (status === 'Closed') { statuses.push(row([lk.id, 'Closed'])); }
				} else {
					// A PUMP WITH NO CURVE IS THE ONE ELEMENT THAT CANNOT ROUND-TRIP. It is this
					// page's own idea -- a lossless connection, the state every freshly drawn pump is
					// in -- and EPANET has no such element, so it goes out as a short, very wide, very
					// smooth pipe whose head loss is below solver tolerance, and it is reported.
					// Reading that file back gives a pipe, not a pump.
					pipes.push(row([lk.id, lk.from, lk.to, '0.01', standInDia,
						roughStandIn(settings.method), '0', status]) + descOf(lk));
					diff('pump-no-curve-as-pipe', [lk.id]);
				}
			} else {
				// A TYPED PIPE'S NUMBERS ARE ALREADY THE DEFINITION'S HERE, because they come
				// through the caller's own effective() -- which is why every value still goes out
				// unchanged and only the indirection is lost.
				if (eff(lk, 'typeId')) {
					typedPipes.push(lk.id);
					typesUsed[eff(lk, 'typeId')] = true;
				}
				if (isVirtualPipe(lk)) {
					// A VIRTUAL PIPE (Task 822) goes out as the stand-in a curveless pump uses: EPANET
					// refuses length 0, so 0.01 of a very wide, very smooth pipe, whose loss is below
					// solver tolerance. The `;VIRTUAL:` line below is what lets it come back as virtual.
					// The typed length, diameter, roughness and minor loss ride on the `;VIRTUAL:` line, as the characters an ordinary row would carry, so they survive a round trip.
					virtualIds.push(lk.id + '=' + [n(cLen, lk, '_length', eff(lk, 'length') || 0), dia, n(cRough, lk, '_roughness', eff(lk, 'roughness') || 0), minorLossText(lk)].join('|'));
					pipes.push(row([lk.id, lk.from, lk.to, '0.01', standInFor(lk),
						roughStandIn(settings.method), '0', pipeStatus]) + descOf(lk));
				} else {
					pipes.push(row([lk.id, lk.from, lk.to,
						n(cLen, lk, '_length', eff(lk, 'length') || 0),
						dia,
						n(cRough, lk, '_roughness', eff(lk, 'roughness') || 0),
						minorLossText(lk),
						pipeStatus]) + descOf(lk));
				}
			}
			for (j = 0; j < (lk.verts || []).length; j++) {
				verts.push(row([lk.id,
					n(PLAIN, lk.verts[j], 'x', (lk.verts[j].x || 0) + origin.x),
					n(PLAIN, lk.verts[j], 'y', (lk.verts[j].y || 0) + origin.y)]));
			}
		}

		// ---- text labels ----
		//
		// **EPANET'S [LABELS] POINT IS THE LABEL'S UPPER-LEFT CORNER** -- its own documentation says
		// so -- while this page anchors most text at its centre. The shift back is half the label's
		// width and half its height IN MAP UNITS, which only the renderer can measure, so the caller
		// supplies `opts.labelSize`. Without it a centred label would go out half its own width to the
		// left of where it sits, so the point is written unshifted and the difference REPORTED rather
		// than guessed at. A label that arrived from an `.inp` is already stored left/top (Task 332)
		// and needs no shift, which is why an imported file round-trips with no measurer at all.
		// **EPANET'S ANCHOR IS A NODE AND ONLY A NODE.** A Text attached to a LINK (Task 502) has
		// no fourth token it could be given, so the words go out at the place they are drawn and
		// the attachment is REPORTED rather than faked -- writing the link id there would name a
		// node that does not exist, and writing the nearest node would move the note.
		// linkAnchorPoint() resolves the same fraction the editor draws at, from the file's own
		// coordinates, so the exported point is where the reader was looking.
		var unmeasured = [], linkAnchored = [];
		function linkAnchorPoint(lb2) {
			var lk = linkById[lb2.anchorLink], pts, t;
			if (!lk || !EngCalcs.lpnGeom || !EngCalcs.lpnGeom.pointAlongPolyline) { return null; }
			pts = [nodeById[lk.from]].concat(lk.verts || [], [nodeById[lk.to]]);
			if (!pts[0] || !pts[pts.length - 1]) { return null; }
			t = (typeof lb2.anchorT === 'number' && isFinite(lb2.anchorT))
				? Math.max(0, Math.min(1, lb2.anchorT)) : 0.5;
			return EngCalcs.lpnGeom.pointAlongPolyline(pts, t);
		}
		for (i = 0; i < (doc.labels || []).length; i++) {
			lb = doc.labels[i];
			if (!isActive(lb)) { continue; }
			var anchor = lb.anchorNode ? nodeById[lb.anchorNode] : null;
			if (!anchor && lb.anchorLink) {
				// REPORTED WHETHER OR NOT THE POINT RESOLVES: the attachment is lost from the file
				// either way, and the count the user is shown must say so.
				anchor = linkAnchorPoint(lb);
				linkAnchored.push(lb.id);
			}
			var tov = txOf(lb.id) || {}, ox = typeof tov.x === 'number' ? tov.x : lb.x, oy = typeof tov.y === 'number' ? tov.y : lb.y,
				px = (ox || 0) + (anchor ? (anchor.x || 0) : 0) + origin.x,
				py = (oy || 0) + (anchor ? (anchor.y || 0) : 0) + origin.y,
				// An anchored label is rendered from the side its offset points to and is vertically
				// centred (labelHAlign/labelVAlign); a free one uses its own align/valign, which
				// default to centre and middle.
				hal = anchor ? (ox >= 0 ? 'left' : 'right') : ((tov.align !== undefined && tov.align !== null ? tov.align : lb.align) || 'center'),
				val = anchor ? 'middle' : ((tov.valign !== undefined && tov.valign !== null ? tov.valign : lb.valign) || 'middle'),
				size = (typeof opts.labelSize === 'function') ? opts.labelSize(lb) : null;
			if (!anchor && typeof tov.x === 'number') { px = tov.x; }
			if (!anchor && typeof tov.y === 'number') { py = tov.y; }
			if (hal !== 'left' || val !== 'top') {
				if (size && isFinite(size.w) && isFinite(size.h)) {
					if (hal === 'center') { px -= size.w / 2; } else if (hal === 'right') { px -= size.w; }
					// Y IS CARTESIAN HERE, so the top edge is ABOVE the centre and this adds where a
					// screen-frame version would subtract.
					if (val === 'middle') { py += size.h / 2; } else if (val === 'bottom') { py += size.h; }
				} else {
					unmeasured.push(lb.id);
				}
			}
			var et = eff(lb, 'text'),
				text = String(et === undefined || et === null ? (lb._text || '') : et);
			if (/[\r\n]/.test(text)) {
				// **A MULTI-LINE LABEL CANNOT ROUND-TRIP**: [LABELS] is ONE quoted string per row and
				// EPANET has no line break inside it. FLATTENED TO ONE LINE rather than split into N
				// labels, because N labels need a line spacing in MAP units -- the same quantity a
				// screen-pixel-sized label does not have, which is what makes the corner shift above
				// need a measurer. One label with all the words in it loses the line breaks and
				// nothing else; N labels invent positions and come back as separate notes somebody has
				// to re-join.
				diff('label-multiline-flattened', [lb.id]);
				text = text.replace(/[\r\n]+/g, ' ');
			}
			if (text.indexOf('"') >= 0) {
				// EPANET's quoting has no escape, so a quote inside the text would end the string.
				diff('label-quote-replaced', [lb.id]);
				text = text.replace(/"/g, "'");
			}
			// EPANET cuts a Text at its first `;`, quotes or not (the engine's gettokens, the GUI's
			// StripComment). It is written whole, as it always was; the receipt says what EPANET will do.
			if (text.indexOf(';') >= 0) { diff('label-semicolon', [lb.id]); }
			labelRows.push(row([n(PLAIN, lb, 'x', px), n(PLAIN, lb, 'y', py), '"' + text + '"']
				.concat(lb.anchorNode && anchor ? [lb.anchorNode] : [])));
		}
		if (unmeasured.length) { diff('label-anchor-unmeasured', unmeasured); }
		if (linkAnchored.length) { diff('label-link-anchor-flattened', linkAnchored); }

		// ---- backdrop ----
		//
		// **ONLY AN IMAGE BACKDROP HAS ANYTHING AN `.inp` CAN SAY**, and even then not the picture:
		// EPANET stores a PATH on somebody's disk and this page stores the image itself, so the
		// placement goes out and the file name cannot. A TILE BASEMAP is not a file at all -- there is
		// no path to write and inventing one would name a file that does not exist -- so it is
		// reported and nothing is written. That is the seam shared with the tile-basemap track: this
		// writer recognises an image by its `href` and writes [BACKDROP] for nothing else.
		var backdrop = doc.backdrop, backdropRows = [];
		// **UNITS COMES FIRST AND IS NOT ABOUT THE IMAGE.** [BACKDROP] UNITS is the file's own
		// statement about what its [COORDINATES] MEAN, which is the one thing the reader uses to
		// decide grid or lat/lon (LPN_INP_MAP_UNITS above). A geographic project that exported
		// without it re-imported as a GRID project holding longitudes -- and since Task 145's
		// projection seam those numbers would then be drawn unprojected, so the loss is visible
		// rather than merely nominal. Written only when geographic: a grid document's coordinates
		// are canvas units and this page has no business claiming they are feet or metres.
		if (doc.project && doc.project.coords === 'geo') {
			backdropRows.push(row(['UNITS', 'DEGREES']));
		}
		if (backdrop && backdrop.href) {
			// DIMENSIONS is lower-left x, lower-left y, upper-right x, upper-right y in map
			// coordinates. `tx`/`ty` are the image's TOP-left corner in the stored Cartesian frame, so
			// the bottom edge is ty - height.
			var bx = (backdrop.tx || 0) + origin.x, by = (backdrop.ty || 0) + origin.y,
				bw = (backdrop.width || 0) * (backdrop.s || 1),
				bh = (backdrop.height || 0) * (backdrop.s || 1);
			// **A GEOGRAPHIC DOCUMENT'S backdrop.ty IS A MERCATOR Y, NOT A LATITUDE.** serializeProject()
			// unprojects every node, vertex and label but only adds the origin back to the picture
			// (it is ours, stored in the drawing frame), so without this a picture over latitude 33
			// was written as 34.99 -- the Mercator y of 33. The rectangle's edges are the file's
			// latitudes, so each goes back through the inverse projection. x is longitude already.
			var geoBd = doc.project && doc.project.coords === 'geo' && EngCalcs.lpnGeom && EngCalcs.lpnGeom.mercLat,
				latOf = function (y) { return geoBd ? EngCalcs.lpnGeom.mercLat(y) : y; };
			backdropRows.push(row(['DIMENSIONS', String(bx), String(latOf(by - bh)), String(bx + bw), String(latOf(by))]));
			// **THE PICTURE IS NAMED WHEN THE PAGE SAVES IT BESIDE THE FILE** (Tom, 2026-10-05: "it
			// should save .INP, .PNG, and .PGW"). opts.backdropFile is that saved picture's bare name.
			// EPANET opens an .inp by first making its folder the current one (Fmain.pas OpenFile:
			// SetCurrentDir(ExtractFileDir(Fname))), so a bare name finds the picture beside it, and
			// its reader takes FILE's first token only (Uimport.pas ReadBackdropData), so the name has
			// no spaces (safeFileName). OFFSET 0 0 with DIMENSIONS equal to the picture's own corners
			// is the one pair GetBackdropBounds (Umap.pas) turns back into exactly those corners: the
			// picture's own aspect leaves its fitted size unchanged. dev/backdrop-export.md.
			if (opts.backdropFile) {
				backdropRows.push(row(['FILE', String(opts.backdropFile)]));
				backdropRows.push(row(['OFFSET', '0', '0']));
			} else {
				diff('backdrop-image-not-named', []);
			}
		} else if (backdrop) {
			diff('backdrop-not-a-file', [], backdrop.type || 'backdrop');
		}

		// ---- the clock (ROADMAP Task 423) ----------------------------------------------------
		//
		// **WITHOUT THESE THREE SECTIONS AN EXPORTED Net3 SOLVES DIFFERENTLY IN EPANET THAN THE FILE
		// IT CAME FROM**, and every number in it looks reasonable: its demands are the base ones, a
		// third low. The document has carried them since Task 423; this is the other end of that.
		//
		// Every value goes out as ITS OWN TEXT where it still says the same thing -- a multiplier
		// through lpnNumText against the `m<i>` tokens the reader kept, a time through lpnTimeText,
		// which is the same rule for a quantity whose text is not a number (`24:00`, `12 am`).
		var patternRows = [], controlRows = [], timeRows = [];
		(doc.patterns || []).forEach(function (pat) {
			var mults = (pat.multipliers || []), k, line, note = EngCalcs.lpnDescText(pat.note);
			// A heading the file stated above it, its own lines (see the reader).
			if (Array.isArray(pat.head)) { pat.head.forEach(function (l) { patternRows.push(String(l)); }); }
			// The description on the line above the first row, as EPANET's own writer puts it
			// (inpfile.c: `\n;%s` before the rows) and as its reader takes it back. **EPANET WRITES
			// IT EVEN FOR A PATTERN WITH NO MULTIPLIERS** -- the `if (Comment)` stands before the
			// loop over the factors -- so this does too. A pattern with no rows cannot be stated in
			// an .inp at all, so a blank line follows it: both EPANET's reader (a blank line
			// empties `LineComment`, input2.c) and this one then keep it off the next pattern.
			// One line, its line breaks as "\P" (see lpnDescText).
			if (note) { patternRows.push(';' + EngCalcs.lpnDescInlineOf(pat, 'note', note)); }
			if (note && !mults.length) { patternRows.push(''); }
			// SIX PER LINE, which is EPANET's own layout and the one Net3 is written in. The id
			// repeats on each line and the values concatenate; that is the format, not a nicety.
			for (k = 0; k < mults.length; k += 6) {
				line = [String(pat.id)];
				for (var q = k; q < Math.min(k + 6, mults.length); q++) {
					line.push(EngCalcs.lpnNumText(pat, 'm' + q, mults[q]));
				}
				patternRows.push(row(line));
			}
			if (Array.isArray(pat.foot)) { pat.foot.forEach(function (l) { patternRows.push(String(l)); }); }
		});
		// **A CONTROL GOES OUT AS THE LINE IT CAME IN AS.** Nothing on this page edits one yet, so
		// its own text is exactly right and composing a sentence from the record could only differ
		// from it. THE DAY A CONTROL EDITOR EXISTS this must compose from the record instead, and
		// `raw` becomes a fallback -- an edited control would otherwise be written back unedited.
		// **EXCEPT ONE NAMING AN ASSET THIS SCENARIO LEAVES OUT** (Task 781): EPANET rejects a file
		// whose control names a link or node it does not contain, so the line is not written and the
		// difference says which.
		// **A COMMENT ROW GOES BACK AS ITS OWN LINES, AND A CONTROL'S DESCRIPTION ON ITS OWN LINE**, each
		// after the blank lines (`gap`) the file had before it.
		var offControls = [];
		// A skipped control hands its blank lines to the next row written, and two comment rows never meet without one
		// (consecutive comment lines read back as ONE row).
		var prevWasComment = false, carryGapOut = 0;
		function gapLines(item) {
			var g = EngCalcs.lpnGapBefore(Math.max(item.gap | 0, carryGapOut), prevWasComment, !!item.comment);
			carryGapOut = 0;
			prevWasComment = !!item.comment;
			if (!controlRows.length) { return; }
			for (var k = 0; k < g; k++) { controlRows.push(''); }
		}
		(doc.controls || []).forEach(function (ctl) {
			var note, line, cn;
			if (ctl && ctl.comment && Array.isArray(ctl.lines)) {
				gapLines(ctl);
				ctl.lines.forEach(function (l) { controlRows.push(String(l)); });
				return;
			}
			if (!ctl || !ctl.raw) { return; }
			cn = ctl.condition && ctl.condition.kind === 'node' ? ctl.condition.node : null;
			if ((ctl.link !== undefined && ctl.link !== null && offLink[ctl.link]) || (cn !== null && omitted[cn])) {
				offControls.push(String(ctl.raw).trim());
				carryGapOut = Math.max(carryGapOut, ctl.gap | 0);
				return;
			}
			note = EngCalcs.lpnDescText(ctl.note);
			line = ctl.raw;
			if (note) { line += ' ;' + EngCalcs.lpnDescInlineOf(ctl, 'note', note); }
			gapLines(ctl);
			controlRows.push(line);
		});
		if (offControls.length) { diff('inactive-control', offControls); }
		// The same for a [RULES] block (EngCalcs.lpnRuleBlocks() reads the ids it names). Only when a
		// block is left out is the section rebuilt from the kept blocks' lines; otherwise it goes out
		// as the text it came in as.
		var ruleLines = doc.rules || [], offRules = [];
		if (ruleLines.length && (Object.keys(offLink).length || Object.keys(omitted).length)) {
			// Only a rule's own lines go; the comments and blank lines around it stay (they are rows of their own), and two comment
			// rows the removal brings together get a blank line between them, so they read back as two.
			var keptRules = [], removed = false;
			function isCom(l) { return /^\s*;/.test(String(l)); }
			(EngCalcs.lpnRuleSplit ? EngCalcs.lpnRuleSplit(ruleLines) : []).forEach(function (c) {
				var body = c.lines.slice(0, c.lines.length - (c.trailing || 0)), tail = c.lines.slice(body.length), blk, off = false;
				if (c.name) {
					blk = EngCalcs.lpnRuleBlocks(body)[0];
					off = !!blk && (blk.nodes.some(function (id) { return omitted[id]; }) || blk.links.some(function (id) { return offLink[id]; }));
				}
				if (off) { offRules.push(c.name || '?'); removed = true; } else { keptRules = keptRules.concat(body); removed = removed && !body.length; }
				if (tail.length && removed && keptRules.length) { for (var bl = EngCalcs.lpnGapBefore(0, isCom(keptRules[keptRules.length - 1]), isCom(tail[0])); bl > 0; bl--) { keptRules.push(''); } }
				if (tail.length) { removed = false; }
				keptRules = keptRules.concat(tail);
			});
			if (offRules.length) { diff('inactive-rule', offRules); ruleLines = keptRules; }
		}
		// **THE OPEN SCENARIO'S OWN RUN TIME AND TIME STEP** (Task 755), when it states them, on the
		// rule the demand multiplier follows: the export writes the scenario the user is looking at.
		// Laid over the document's block on a COPY, so the document is not written; and where the
		// document states no [TIMES] at all, only the scenario's own lines go out, rather than seven
		// defaults the file never said.
		var expTimes = doc.times, timeKeysOnly = null;
		if (opts.times) {
			expTimes = Object.assign({}, doc.times || {});
			expTimes.text = Object.assign({}, (doc.times && doc.times.text) || {});
			// The run time and time step first (Task 755); any other [TIMES] value the scenario
			// holds in its settings block rides the same way (dev/scenario-alternatives.md).
			['duration', 'hydraulicStep', 'patternStep', 'patternStart', 'reportStep', 'reportStart',
				'startClock'].forEach(function (k) {
				if (typeof opts.times[k] !== 'number') { return; }
				expTimes[k] = opts.times[k];
				if (opts.times.text && typeof opts.times.text[k] === 'string') { expTimes.text[k] = opts.times.text[k]; }
				else { delete expTimes.text[k]; }
				if (!doc.times) { (timeKeysOnly = timeKeysOnly || {})[k] = true; }
			});
		}
		if (expTimes) {
			[['Duration', 'duration'], ['Hydraulic Timestep', 'hydraulicStep'],
				['Pattern Timestep', 'patternStep'], ['Pattern Start', 'patternStart'],
				['Report Timestep', 'reportStep'], ['Report Start', 'reportStart'],
				['Start ClockTime', 'startClock']].forEach(function (pair) {
				if (timeKeysOnly && !timeKeysOnly[pair[1]]) { return; }
				timeRows.push(row([pair[0], EngCalcs.lpnTimeText(expTimes, pair[1], expTimes[pair[1]])]));
			});
			// Statistic goes out only when the project states one (Task 735): the file's own word
			// while it still means the stored value.
			if (!timeKeysOnly && expTimes.ruleStep > 0) { timeRows.push(row(['Rule Timestep', EngCalcs.lpnTimeText(expTimes, 'ruleStep', expTimes.ruleStep)])); }
			var statText = !timeKeysOnly && EngCalcs.lpnStatisticText ? EngCalcs.lpnStatisticText(expTimes) : null;
			if (statText) { timeRows.push(row(['Statistic', statText])); }
		}

		// ---- assembly ----
		function section(name, rows) { return rows.length ? '[' + name + ']\n' + rows.join('\n') + '\n\n' : ''; }
		// **A CARRIED SECTION GOES BACK OUT AS THE TEXT IT CAME IN AS**, on the [RULES] rule: nothing
		// on this page edits one and nothing here understands one well enough to compose a line. The
		// section is omitted entirely when the document holds none, so an empty [ENERGY] is never a
		// statement the source did not make.
		var carriedOut = doc.inpSections || {};
		function carriedSection(name) {
			var lines = carriedOut[name];
			return (lines && lines.length) ? '[' + name + ']\n' + lines.join('\n') + '\n\n' : '';
		}
		// **THE TWO WATER-QUALITY SECTIONS THAT ARE NO LONGER MERELY CARRIED** (Task 566). The
		// file's own lines are still in `carriedOut` and are still what goes out while the live
		// values parse out of them; these compose only once a coefficient or an initial
		// concentration has really been edited. Same rule, same shape, as `[OPTIONS] Quality`.
		function liveReactions() {
			var r = (settings.reactions || {}), out = { bulk: {}, wall: {}, tank: {} }, i, lk2, bv, wv, nd3, tv;
			['orderBulk', 'orderTank', 'orderWall', 'globalBulk', 'globalWall',
				'limitingPotential', 'roughnessCorrelation'].forEach(function (k) {
				if (r[k] !== undefined && r[k] !== null) { out[k] = r[k]; }
			});
			// **A TANK COEFFICIENT IS READ OFF THE TANK, like the pipe pair below** (Task 566). It
			// was carried on the setting while nothing on this page could edit one; the tank popup
			// and the Tanks table both write it now, so the element is where it lives and
			// `eff()` is how a scenario's own value reaches the file.
			// An older project's map is moved onto its tanks when it is opened; see
			// adoptTankCoeffs() in js/looped-network.js.
			Object.keys(r.tank || {}).forEach(function (id) { out.tank[id] = r.tank[id]; });
			for (i = 0; i < (doc.nodes || []).length; i++) {
				nd3 = doc.nodes[i];
				if (nd3.type !== 'tank' || omitted[nd3.id]) { continue; }
				tv = eff(nd3, 'tankCoeff');
				if (typeof tv === 'number' && isFinite(tv)) { out.tank[nd3.id] = tv; }
			}
			for (i = 0; i < (doc.links || []).length; i++) {
				lk2 = doc.links[i];
				if (lk2.type !== 'pipe' || omitted[lk2.id]) { continue; }
				bv = eff(lk2, 'bulkCoeff'); wv = eff(lk2, 'wallCoeff');
				if (typeof bv === 'number' && isFinite(bv)) { out.bulk[lk2.id] = bv; }
				if (typeof wv === 'number' && isFinite(wv)) { out.wall[lk2.id] = wv; }
			}
			return out;
		}
		function liveInitQuality() {
			var out = {}, i, nd2, v;
			for (i = 0; i < (doc.nodes || []).length; i++) {
				nd2 = doc.nodes[i];
				if (omitted[nd2.id]) { continue; }
				v = eff(nd2, 'initQuality');
				if (typeof v === 'number' && isFinite(v)) { out[nd2.id] = v; }
			}
			return out;
		}
		// **A DOCUMENT THAT HAS NEVER MET THE INTERPRETER STILL WRITES ITS CARRIED TEXT**, which is
		// the `decided` guard qualityOptionRows() already states one section along. `settings.reactions`
		// is written by the import pass that reads BOTH of these sections, so its presence is what
		// says "these lines have been read"; absent, the live record would be empty for the honest
		// reason that nobody ever filled it, and composing from it would delete a section the source
		// stated. A project saved before Task 566 is exactly that case.
		function anyReaction(r) {
			var i;
			for (i = 0; i < LPN_REACT_GLOBALS.length; i++) {
				if (r[LPN_REACT_GLOBALS[i]] !== undefined) { return true; }
			}
			return !!(Object.keys(r.bulk).length || Object.keys(r.wall).length
				|| Object.keys(r.tank).length);
		}
		function reactionsSection() {
			var live = liveReactions();
			// A document with neither an interpreted record nor one live value has never met the
			// interpreter, so composing from the empty record would delete a section the source
			// stated. A value typed on a pipe counts on its own -- a project that never imported an
			// `.inp` has no `settings.reactions` until somebody edits a global.
			if (!settings.reactions && !anyReaction(live)) { return carriedSection('REACTIONS'); }
			var lines = EngCalcs.lpnReactionsText(live, carriedOut.REACTIONS);
			return lines.length ? '[REACTIONS]\n' + lines.join('\n') + '\n\n' : '';
		}
		// **[ENERGY], ON THE SAME TERMS** (Task 566). The globals live on `settings.energy` and the
		// per-pump price and price pattern on the pumps, through the resolver seam; the efficiency
		// curve id is carried on the setting, having no control on this page. `settings.energy` is
		// written by the import pass that reads the section, so its presence is what says "these
		// lines have been read" -- absent, the carried text is what goes out.
		// **A PUMP'S EFFICIENCY CURVE IS A REFERENCE INTO THE LIBRARY** (Task 586). `efficCurveId`
		// names one and the curve itself is the document's, so there is nothing to gather here but
		// the name -- and it comes through `eff()`, because the reference is overridable exactly as
		// the head-curve reference is.
		var efficNow = { effic: {} };
		(function () {
			var i, lk, nm;
			for (i = 0; i < (doc.links || []).length; i++) {
				lk = doc.links[i];
				if (lk.type !== 'pump' || omitted[lk.id]) { continue; }
				nm = eff(lk, 'efficCurveId');
				if (!nm) { continue; }
				efficNow.effic[lk.id] = nm;
			}
		}());
		function liveEnergy() {
			var e = (settings.energy || {}), out = { effic: {}, price: {}, pattern: {} }, i, lk3, pv;
			['globalEfficiency', 'globalPrice', 'globalPattern', 'demandCharge'].forEach(function (k) {
				if (e[k] !== undefined && e[k] !== null && e[k] !== '') { out[k] = e[k]; }
			});
			// **THE EFFIC ROWS ARE COMPOSED FROM THE PUMPS, NOT FROM THE SETTING** (Task 585). The
			// pump names the curve and `[CURVES]` below writes the library, so a name here that the
			// section does not define is exactly the input EPANET refuses -- and cannot arise, since
			// both read the same library.
			Object.keys(efficNow.effic).forEach(function (id) { out.effic[id] = efficNow.effic[id]; });
			for (i = 0; i < (doc.links || []).length; i++) {
				lk3 = doc.links[i];
				if (lk3.type !== 'pump' || omitted[lk3.id]) { continue; }
				pv = eff(lk3, 'energyPrice');
				if (typeof pv === 'number' && isFinite(pv)) { out.price[lk3.id] = pv; }
				pv = eff(lk3, 'energyPattern');
				if (pv) { out.pattern[lk3.id] = pv; }
			}
			return out;
		}
		function anyEnergy(e) {
			return e.globalEfficiency !== undefined || e.globalPrice !== undefined
				|| e.globalPattern !== undefined || e.demandCharge !== undefined
				|| !!(Object.keys(e.effic).length || Object.keys(e.price).length
					|| Object.keys(e.pattern).length);
		}
		function energySection() {
			var live = liveEnergy();
			if (!settings.energy && !anyEnergy(live)) { return carriedSection('ENERGY'); }
			var lines = EngCalcs.lpnEnergyText(live, carriedOut.ENERGY);
			return lines.length ? '[ENERGY]\n' + lines.join('\n') + '\n\n' : '';
		}
		function initQualitySection() {
			var live = liveInitQuality();
			if (!settings.reactions && !Object.keys(live).length) { return carriedSection('QUALITY'); }
			var lines = EngCalcs.lpnInitQualityText(live, carriedOut.QUALITY);
			return lines.length ? '[QUALITY]\n' + lines.join('\n') + '\n\n' : '';
		}
		// **[SOURCES] AND [MIXING], ON THE SAME TERMS** (Task 579). Both live entirely on the
		// ELEMENT -- a booster dose on the node it is injected at, a mixing model on the tank --
		// so there is nothing of either on the setting except the record that says the section has
		// been READ. `settings.sources` and `settings.mixing` are that record, and they are what
		// stops a document which has never met the interpreter composing an empty section over
		// text the source stated: a project saved before this task is exactly that case.
		function liveTags() {
			var out = { node: {}, link: {} }, i, t;
			for (i = 0; i < (doc.nodes || []).length; i++) {
				if (omitted[doc.nodes[i].id]) { continue; }
				t = EngCalcs.lpnTagText(doc.nodes[i].tag);
				if (t) { out.node[doc.nodes[i].id] = t; }
			}
			for (i = 0; i < (doc.links || []).length; i++) {
				if (omitted[doc.links[i].id]) { continue; }
				t = EngCalcs.lpnTagText(doc.links[i].tag);
				if (t) { out.link[doc.links[i].id] = t; }
			}
			return out;
		}
		function tagsSection() {
			var live = liveTags(), lines;
			// The same guard `sourcesSection()` uses, and for the same document: one saved before
			// this task carries the file's own [TAGS] text and has no `tag` on any element, so
			// composing from the elements would write an empty section over what the file said.
			// `settings.tags` is the record that the section has been READ at all.
			if (!settings.tags && !Object.keys(live.node).length && !Object.keys(live.link).length) {
				return carriedSection('TAGS');
			}
			lines = EngCalcs.lpnTagsText(live, carriedOut.TAGS);
			return lines.length ? '[TAGS]\n' + lines.join('\n') + '\n\n' : '';
		}
		function liveSources() {
			var out = {}, i, nd4, q, t, p;
			for (i = 0; i < (doc.nodes || []).length; i++) {
				nd4 = doc.nodes[i];
				if (omitted[nd4.id]) { continue; }
				q = eff(nd4, 'sourceQuality');
				if (typeof q !== 'number' || !isFinite(q)) { continue; }
				t = eff(nd4, 'sourceType');
				p = eff(nd4, 'sourcePattern');
				out[nd4.id] = p ? { type: t || 'CONCEN', quality: q, pattern: p }
					: { type: t || 'CONCEN', quality: q };
			}
			return out;
		}
		function sourcesSection() {
			var live = liveSources();
			if (!settings.sources && !Object.keys(live).length) { return carriedSection('SOURCES'); }
			var lines = EngCalcs.lpnSourcesText(live, carriedOut.SOURCES);
			return lines.length ? '[SOURCES]\n' + lines.join('\n') + '\n\n' : '';
		}
		function liveMixing() {
			var out = {}, i, nd5, mo, fr;
			for (i = 0; i < (doc.nodes || []).length; i++) {
				nd5 = doc.nodes[i];
				if (nd5.type !== 'tank' || omitted[nd5.id]) { continue; }
				mo = eff(nd5, 'mixingModel');
				if (!mo) { continue; }
				fr = eff(nd5, 'mixingFraction');
				out[nd5.id] = (typeof fr === 'number' && isFinite(fr))
					? { model: mo, fraction: fr } : { model: mo };
			}
			return out;
		}
		function mixingSection() {
			var live = liveMixing();
			if (!settings.mixing && !Object.keys(live).length) { return carriedSection('MIXING'); }
			var lines = EngCalcs.lpnMixingText(live, carriedOut.MIXING);
			return lines.length ? '[MIXING]\n' + lines.join('\n') + '\n\n' : '';
		}
		// Everything carried that EPANET's own writer has no place for -- a section some other
		// program invented. Written last, before the drawing, in the order the source stated them.
		function carriedRest() {
			var out = '';
			Object.keys(carriedOut).forEach(function (name) {
				if (LPN_CARRIED_PLACED[name] || !carriedOut[name] || !carriedOut[name].length) { return; }
				out += '[' + name + ']\n' + carriedOut[name].join('\n') + '\n\n';
			});
			return out;
		}
		var method = settings.method || 'hw',
			headloss = { hw: 'H-W', dw: 'D-W', manning: 'C-M' }[method] || 'H-W';
		// **[CURVES] IS THE LIBRARY, WRITTEN IN THE DOCUMENT'S OWN ORDER** (Task 586).
		//
		// **EACH AXIS TAKES THE CONVERTER ITS KIND NAMES.** A head, efficiency or head-loss curve's
		// abscissa is a FLOW, so it moves when the flow keyword does; a head or head-loss ordinate
		// is a HEAD and moves with that; an efficiency ordinate is a PERCENT and crosses untouched.
		// A volume curve and a curve nobody references are numbers this page never computes with, so
		// both axes cross untouched -- carry the label, convert nothing, which is the third of
		// CLAUDE.md's three outcomes for a quantity we do not interpret.
		//
		// A curve nobody touched goes out as the characters the file stated. That was true of an
		// efficiency curve since Task 582 and is true of every kind now, which is what makes an
		// imported five-point pump curve come back byte for byte.
		var PLAIN_AXIS = { same: true, mul: 1 };
		docCurves.forEach(function (c) {
			if (!c || c.id === undefined || c.id === null || c.id === '') { return; }
			var xc = (c.kind === 'volume' || c.kind === 'generic') ? PLAIN_AXIS : cFlow,
				yc = (c.kind === 'head' || c.kind === 'headloss') ? cHead : PLAIN_AXIS;
			EngCalcs.lpnCurveLines(c, xc, yc).forEach(function (ln) { curves.push(ln); });
		});
		/**
		 * **THE GROUPING IS COMMENT LINES, AND ONLY WHERE THERE IS ONE** (Task 822; dev/assemblies.md).
		 * `;FOLLOWDEM: id id ...` names the nodes that follow the DEM; `;VIRTUAL: id id ...` names the pipes that are virtual (written as the stand-in row above) and
		 * `;ASSEMBLY: pump U1 D1 P1` names an assembly's kind, upstream node, downstream node and links.
		 * Plain EPANET sees comments. A file without either gets no line, so Net1/2/3 stay character-exact.
		 */
		// Whether the well still owns a live control of this action in the document being written.
		function wellOwns(a, action) {
			return (doc.controls || []).some(function (c) { return c && c.asm === a.id && c.action && c.action.status === action && c.raw && !offLink[c.link]; }) &&
				typeof (action === 'open' ? a.pumpOn : a.pumpOff) === 'number';
		}
		// A converted PT= number: tidied to 12 significant figures, as a Convert does (binary noise is not written); the same unit writes the characters as stored.
		function ptNum(c, rec, key, v) { return c.same ? n(c, rec, key, v) : String(+(v * c.mul).toPrecision(12)); }
		function assemblyComments() {
			var out = '', live = {};
			doc.links.forEach(function (l2) { if (!offLink[l2.id]) { live[l2.id] = 1; } });
			// Several lines, none over 254 characters (EPANET reads a line to 255).
			(function () {
				var line = '';
				virtualIds.forEach(function (v) {
					if (line && (';VIRTUAL: ' + line + ' ' + v).length > 254) { out += ';VIRTUAL: ' + line + '\n'; line = ''; }
					line += (line ? ' ' : '') + v;
				});
				if (line) { out += ';VIRTUAL: ' + line + '\n'; }
			}());
			// `;FOLLOWDEM: id id ...` names the junctions and tanks whose ground Elevation follows the Mapbox DEM (Task 867), in several lines as above.
			(function () {
				var line = '';
				followIds.forEach(function (v) {
					if (line && (';FOLLOWDEM: ' + line + ' ' + v).length > 254) { out += ';FOLLOWDEM: ' + line + '\n'; line = ''; }
					line += (line ? ' ' : '') + v;
				});
				if (line) { out += ';FOLLOWDEM: ' + line + '\n'; }
			}());
			(doc.assemblies || []).forEach(function (a) {
				var ends = a && a.kind === 'well' ? a.nodes : a && [a.up, a.down], tail = a && a.kind === 'well' && a.tank && a.tee && a.branch ? [a.tee, a.tank].concat(a.branch) : [];
				if (!a || !ends || !ends.every(Boolean) || !a.links || !a.links.length) { return; }
				if (ends.concat(tail.slice(0, 2)).some(function (id) { return omitted[id]; }) || !a.links.concat(tail.slice(2)).every(function (id) { return live[id]; })) { return; }
				var toks = [a.kind || 'pump'].concat(ends, a.links), cur;
				if (a.kind === 'well' && a.idBy === 'node') { toks.push('ID=' + a.id); }
				if (a.kind === 'well' && wellOwns(a, 'open')) { toks.push('ON=' + a.pumpOn); }
				if (a.kind === 'well' && wellOwns(a, 'closed')) { toks.push('OFF=' + a.pumpOff); }
				if (tail.length) { toks.push('TEE=' + tail[0], 'TANK=' + tail[1], 'PIPES=' + tail[2] + ',' + tail[3]); }
				if (tail.length && a.pt && a.pt.curve) { toks.push('PT=' + [ptNum(cVolume(), a.pt, 'vol', a.pt.vol), a.pt.pre === undefined ? '' : ptNum(cPress, a.pt, 'pre', a.pt.pre), ptNum(cPress, a.pt, 'on', a.pt.on), ptNum(cPress, a.pt, 'off', a.pt.off), a.pt.curve].join(',')); }
				// Several lines, none over 254 characters (EPANET reads a line to 255), as the ;VIRTUAL: lines are: a continuation reads `;ASSEMBLY: + tokens`.
				cur = ';ASSEMBLY:';
				toks.forEach(function (t) {
					if (cur.length + 1 + t.length > 254 && !/^;ASSEMBLY:( \+)?$/.test(cur)) { out += cur + '\n'; cur = ';ASSEMBLY: +'; }
					cur += ' ' + t;
				});
				out += cur + '\n';
			});
			return out ? out + '\n' : '';
		}
		var title = opts.title !== undefined ? opts.title : ((doc.project && doc.project.name) || '');
		// **THE FILE'S OWN TITLE LINES GO BACK OUT, while the project still has the name it was
		// opened under** (audit 2026-11, F4): the carried text speaks for that name and no other, so
		// a project the user renamed is titled by its new name, as it always was. A `;` is part of a
		// title line; EPANET reads the line whole.
		var inpTitle = (doc.project && doc.project.inpTitle) || null,
			titleOut = (opts.title === undefined && inpTitle && inpTitle.lines && inpTitle.lines.length &&
				inpTitle.name === (doc.project && doc.project.name))
				? inpTitle.lines.map(String).join('\n')
				: String(title).replace(/[\r\n]+/g, ' ');
		var inp = '[TITLE]\n' + titleOut + '\n\n' +
			// [JUNCTIONS] is written even when empty: it is one of the three sections lpnInpParse()
			// tests for to decide the text is an `.inp` at all.
			'[JUNCTIONS]\n' + (junctions.length ? junctions.join('\n') + '\n' : '') + '\n' +
			section('RESERVOIRS', reservoirs) +
			section('TANKS', tanks) +
			section('PIPES', pipes) +
			section('PUMPS', pumps) +
			section('VALVES', valves) +
			// [TAGS], where EPANET's own writer puts it. Read and composed since Task 579.
			tagsSection() +
			// After [JUNCTIONS], whose rows it replaces, and beside [EMITTERS], the other section
			// that says something extra about a node this page draws once (Task 468).
			section('DEMANDS', demandRows) +
			section('EMITTERS', emitters) +
			section('CURVES', curves) +
			// After the links, because a [STATUS] row names a link that must already be declared.
			section('STATUS', statuses) +
			section('PATTERNS', patternRows) +
			// After the links a control names, and after the patterns, which is EPANET's own order.
			section('CONTROLS', controlRows) +
			// **[RULES] GOES BACK OUT AS THE TEXT IT CAME IN AS** (Task 248.03). Nothing on this
			// page edits a rule, and nothing here understands one well enough to compose a line, so
			// the file's own characters are the only honest form. The section is omitted entirely
			// when the document holds none -- an empty `[RULES]` is a statement the source never
			// made, the same rule `[OPTIONS] Pattern` follows.
			(ruleLines.length ? '[RULES]\n' + ruleLines.join('\n') + '\n\n' : '') +
			// **THE ENERGY AND WATER-QUALITY SECTIONS**, in EPANET's own writer order. What is left
			// carried here this page really does not work out, and that is exactly why those have
			// to be written back untouched: a value we cannot use is still the user's.
			energySection() +
			initQualitySection() +
			sourcesSection() +
			reactionsSection() +
			mixingSection() +
			section('TIMES', timeRows) +
			// EPANET's own report settings. This page has its own way of showing answers and reads
			// none of these; they go back out as they came in.
			carriedSection('REPORT') +
			'[OPTIONS]\n' +
			row(['Units', flowKey]) + '\n' +
			row(['Headloss', headloss]) + '\n' +
			// The DEFAULT demand pattern, for every junction whose own column is blank. Omitted
			// entirely when the document has none: EPANET's own default is "no pattern", and writing
			// a line that says so is a statement the source file never made.
			(doc.defaultPattern ? row(['Pattern', String(doc.defaultPattern)]) + '\n' : '') +
			// **SPARSE, LIKE EVERY OTHER OPTION BESIDE IT.** This line was written unconditionally,
			// so a source file that stated no exponent came back out of the exporter stating one --
			// the same invented-line defect as the rest of this section, hidden because every EPA
			// reference model states it and so the round-trip fixtures never saw it. The document's
			// own sparse home is `hydraulics.emitterExponent`; `settings.emitterExponent` is the
			// LIVE value the solver reads and always has a number in it, which is why it cannot be
			// the test. A pre-Task-553 document that carries only the live copy is honoured too,
			// but only where it is not EPANET's own default -- an untouched 0.5 there is our
			// default showing through, not a statement the user made.
			(function () {
				var h = settings.hydraulics || {};
				if (h.emitterExponent !== undefined && h.emitterExponent !== null) {
					return row(['Emitter Exponent', String(h.emitterExponent)]) + '\n';
				}
				if (settings.emitterExponent !== undefined && settings.emitterExponent !== null
					&& +settings.emitterExponent !== 0.5) {
					return row(['Emitter Exponent', String(settings.emitterExponent)]) + '\n';
				}
				return '';
			}()) +
			// **EVERY OTHER HYDRAULIC OPTION THE DOCUMENT HOLDS, AND ONLY THOSE** (Task 553). The
			// list is sparse -- see the importer's own note -- so a key absent here means the file
			// did not state it and neither do we. That is what keeps a round trip byte-identical:
			// EPANET's defaults written out explicitly would be eleven lines the source never had.
			hydraulicOptionRows(settings.hydraulics, row, opts.demandMultiplier,
				function (rec, key, v) { return n(cPress, rec, key, v); }) +
			// **THE WATER-QUALITY OPTIONS GO BACK OUT AS THE TEXT THEY CAME IN AS**, last, which is
			// where EPANET's own writer puts them. Nothing here computes with them, so the file's
			// own characters are the only honest form -- see the importer's note. Sparse in, sparse
			// out: a document holding none writes none.
			qualityOptionRows(settings.qualityOptions, row, settings.quality) +
			// **AND THE TWO THAT NAME A FILE, LAST**, because EPANET's own writer emits neither and
			// there is therefore no order of its to follow. Written only where the source stated
			// one; a project holding none writes none, exactly as every other option here.
			fileOptionRows(settings.fileOptions, row) + '\n' +
			carriedRest() +
			section('COORDINATES', coords) +
			section('VERTICES', verts) +
			section('LABELS', labelRows) +
			section('BACKDROP', backdropRows) +
			assemblyComments() +
			'[END]\n';
		// Reported LAST, so the two counts are complete: the walks above are what fill them.
		if (typedPipes.length) {
			diff('pipe-type-flattened', typedPipes, String(Object.keys(typesUsed).length));
		}
		if (fittedPipes.length) { diff('fittings-flattened', fittedPipes, null); }
		// **WHAT AN .inp CANNOT HOLD ABOUT A CUSTOMER** (Task 247). Its demand went out, on the
		// junction it lumps at; its tag went out too, in the one field of a [DEMANDS] row that can
		// hold a name. What has nowhere to go is the METER: where it sits, which pipe
		// serves it, where along that pipe the service connects, and how many identical services
		// one symbol stands for. `detail` is the number of meters, so the sentence can say it.
		//
		// **REPORTED RATHER THAN FAKED, and the rejected alternative is named in the design doc:**
		// fabricating a service node and a lateral per customer would round trip beautifully and
		// would be a lie about the network, with a length and a diameter we invented.
		if ((doc.customers || []).length) {
			diff('customer-geometry', (doc.customers || []).map(function (c) { return c.id; }),
				String((doc.customers || []).length));
			// A customer whose demand lands on a junction this scenario leaves out has no row in the
			// file (Task 781), so the export alert must not say every customer's demand is written.
			var offCust = [];
			Object.keys(custByNode).forEach(function (nid) {
				if (omitted[nid]) { custByNode[nid].forEach(function (r) { offCust.push(r.customer.id); }); }
			});
			if (offCust.length) { diff('customer-inactive-node', offCust, String(offCust.length)); }
		}
		return { ok: true, inp: inp, differences: differences };
	};

}(typeof globalThis !== 'undefined' ? globalThis : this));
