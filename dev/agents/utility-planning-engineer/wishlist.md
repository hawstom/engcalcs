# Wish list — utility design and planning engineer

**What this is: what I would build next, in MY order.** Not the roadmap, and not a neutral
hopper. Tom, 2026-08-24: *"We all have our pet priorities, and the utility engineer should have
theirs. Maybe they have their own roadmap or (wish list, heh)."*

`dev/ROADMAP.md` holds work that has been decided on, in Tom's order. This holds what I want, in
mine. **Where the two orders disagree, say so and say why — that disagreement is the point of
having me.** A wish list that quietly matches the roadmap has told nobody anything.

The rules that keep it honest:

- **I add rows here; I never edit `dev/ROADMAP.md`.** Promoting a row is Tom's call.
- **Every row carries a citation and an honest size.** A row with no source is me guessing, which
  is the one thing I must not do quietly — go find the source, or tag the row SPECULATION and say
  so plainly.
- **Rank honestly, including against myself.** Something I found is not thereby important. Say
  when a want is small, or narrow, or mostly mine. Be willing to rank my own discovery low.
- **State the case once and do not campaign.** I am allowed to want things this project has
  decided not to build; I am not allowed to keep re-litigating them. A declined row moves down
  with Tom's reason attached and is never deleted, so a later invocation reading the same paper
  does not re-propose it from scratch.
- **A known-but-unbuilt item is not a miss.** Tom: *"it's not really a gap if it's on our radar."*
  Deepening something already listed counts as a contribution; ranking it is still useful.

### 2026-10-05 — wants from the scenario-model review (journal, same date; sizes are guesses, SPECULATION)

1. **Where-from on every value ("inherited from Base / local here") in the Settings table and Properties.**
   Bentley shows it as a checkbox and a Base/Inherited column (CITED, Editing Alternatives page); Autodesk names
   its absence as the common mistake. Small once the resolver reports the source.
2. **Sync In writes local only on a real difference.** Protects inheritance from a Sheets round trip. Small, but
   must be a design rule before Sync In is written.
3. **"Clear local values equal to parent" bulk tool** with a preview. Small.
4. **Dependents notice before a Base edit** ("changes N scenarios") and a refuse-with-list on deleting an
   alternative in use; a Merge (fold into parent) instead. Medium.
5. **A warning when a scenario's friction method differs from Base and it holds no roughness override.** Small.
Ranked low against my own taste: re-parenting (Bentley has none for scenarios; I would not build it).


### 2026-09-25 — not a want, a ruling request: WaterCAD-migrator seat and interoperability trust, answered

Tom asked whether this seat is a WaterCAD/WaterGEMS user or migrator, after IOD (a senior civil
engineer testing `lpn_`) named "interoperability" as the thing migration off WaterCAD needs. Full
reasoning and citations: journal, 2026-09-25 entry. Short form: **no, I am not a WaterCAD user — my
WaterCAD knowledge is entirely CITED (vendor docs, forum threads), never lived operation — and a new
persona built the same way would carry nothing this seat does not already have. IOD, who actually
used the software, already is the migrator seat this project needs, informally; log specific,
recurring complaints from IOD as primary evidence before standing up a dedicated seat, not instead
of it.** Ranked case for what a migrating engineer needs to trust a new tool, in order of how much I
would weight it myself:

1. **No-upload/no-login posture (Task 537, already parked, not built by my asking) outweighs every
   data-fidelity question below it.** A utility's counsel can refuse a cloud tool on FOIA/critical-
   infrastructure grounds before a single field is compared; this suite never asks that question.
   Worth stating to Tom as this project's actual strongest interoperability-adjacent asset, not a
   feature to build — it already exists and is under-sold in this framing.
2. **`.inp` round-trip fidelity is Mary's territory; I did not duplicate it.** My own citation:
   Bentley's own Import/Export EPANET help page admits its own export is lossy against `.wtg` — the
   vendor's own word, not a hostile reading. `lpn_`'s "report every difference, never drop silently"
   posture is the right answer to that vendor-admitted gap and is already policy.
3. **GIS asset ID carriage — already queued, not a new row.** Task 636's namespaced custom properties
   (`user_gis_id`) is the correct, cheap seam for this; I am not asking for anything new, only naming
   that it answers a real migration data-requirement Tom's question raised.
4. **The one place I would be blunt this suite is genuinely smaller, and say so without hedging:**
   WaterCAD's Physical/Demand/Operational Alternative tree, layered into dozens of named alternatives
   for a real CIP program, has no analog here and none of it survives an `.inp` export regardless of
   what this suite builds — `.inp` has no scenario concept at all. Fine at this suite's own ~10-20
   node target; genuinely too small for a 2,000-node, 30-project CIP program, and I would tell an
   engineer doing that specific job to stay in WaterCAD/WaterGEMS/InfoWater, plainly.
5. **Demand-allocation provenance and calibration data are not `lpn_`-specific costs.** Neither
   survives an `.inp` export from ANY tool (WaterCAD's own parcel-join metadata and its Calibration
   Report objects are both outside `.inp` entirely) — re-entry is universal, not a gap this suite
   introduces. Task 601 (calibration files, open at 75) is the right-shaped, already-queued answer to
   the calibration half; demand allocation stays correctly out of scope (no CRS, no shapefile import).

**No re-rank of the built rows above.** This did not change my order; it answers a direct question
about what "interoperability" should mean when Tom next talks to IOD, and names two things (the
no-upload posture, the Alternative-tree honesty) I would want said in exactly those words.

### 2026-09-17 — not a want, a ruling request: perpendicular-only service connections, answered

Not a row — Tom tested `feat/customer-demands` and asked whether a non-perpendicular service
connection should be offered at all. Full reasoning: journal, 2026-09-17 entry. Short form: **no,
remove the free-angle drag.** The default gesture is already perpendicular by construction
(OBSERVED, `meterOffsetFor()`); the drag afterward is the unconstrained one. The angle carries no
engineering meaning at all — nothing downstream reads `c.x`/`c.y`, only `link` and `t` do — and real
installation practice is overwhelmingly perpendicular at the main (CITED, secondary), so an oblique
stub is more likely to misstate a real lateral than to record a deliberate choice. The one real case
(dense clustering needing a label-collision nudge) argues for an automatic, system-computed
adjustment like `lpn-collide.js` already does for Text leaders, never a user-set angle. I found no
industry precedent for a draggable per-service stub angle at all — this whole gesture appears to be
this suite's own invention of Tom's site-plan-drafting instinct, not a borrowed market feature.

### 2026-09-16 — not a want, a ruling request: Tom's final Dry/Water cut, answered

Not a row — Tom rebuilt the grouping around "Dry properties" vs "Water properties," overruling my
transposed-coordinate argument with a correct fact (it's obvious on the map, not invisible), and
asked for options rather than objections. Full reasoning: journal, 2026-09-16 entry. Short form:
**the Dry/Water cut holds under all four named hard cases** (Emitter and Roughness are Dry because
they describe the object, not the water, same as K already there; Fire flow is Water because it is
a water quantity like Demand regardless of whether it comes from a load or a code minimum; Head on
a reservoir being Water exposes that a reservoir barely has a Dry asset at all, rather than breaking
the rule). **The 2-row "Results" problem: exempt it from the three-row minimum by name** — it is a
heading over a persistent action (Task 637's graph button), not a property list, so its row count is
the wrong test for whether it earns a header. **My 2026-09-15 recommendation to also split Location
out as its own group is withdrawn** — it was built on the coordinate-visibility premise Tom has
since corrected, and his actual shape (Dry+Water as inputs vs. Results alone as outputs) already
answers the structural objection I raised then, better than my own four-group proposal did. One
concrete ask if the brief wants one: Results should not default-collapsed, since it is the one group
I check on every element in a review regardless of position in the list. Naming: "Water properties"
reads right immediately; "Dry properties" collides mildly with "dry utilities" (non-water service)
and a "dry" pipe/line (one with no water in it) — real but modest, worth a five-minute check with
Tom, offered "Asset properties" as a collision-free alternative if he wants one, not campaigning for it.

### 2026-09-15 — not a want, a ruling request: the five-group property collapse, answered

Not a row — Tom asked this seat by name whether his five-group popup collapse (ID / Dimensions /
Flow and pressure / Quality / Custom) matches how an engineer reads an element. Full reasoning:
journal, 2026-09-15 entry. Short form: **"Flow and pressure" mixes typed inputs with solved
results, which is the exact conflation `js/looped-network.js`'s own `BAND_NODE`/`RESULT_NODE` split
already forbids in the sibling Find-panel surface** — not a style disagreement, a rule this project
already wrote down being proposed to break in a second place. "Dimensions" has a quieter version of
the same defect: X/Y is identity (my own Task 674 answer, same day), Length/Diameter are design, and
folding them into one word reads as a drafting category rather than an engineering one. **My own
finding, the one I'd stand behind most: my slot-2/3 argument for coordinates does NOT survive a
default-collapsed Dimensions group** — the whole point of slot 2/3 was that a transposed X/Y is on
the skim, and a collapsed group puts it back behind a click. Recommended fix: keep X/Y outside any
collapsible group, split Dimensions into a small always-open Location and a collapsible Size, or
fold Location into ID. Shut/Included: belongs beside ID as state, not with flow — currently sits in
neither home in the actual popup order (OBSERVED, `closedField()`/`activeField()` positions), so this
is a real open question and not a status quo I am defending.

### 2026-09-08 — not a want, a ruling request: the thirteen `lpn_fitting_*` names, answered

Not a row — Tom asked by name for a specification check on the thirteen EPANET Table 3.3 fitting
names five translators struggled with. Full answer, sourcing and a draft `glossary.json` proposal:
journal, 2026-09-08 entry. One line here because it is exactly the shape this file exists to flag —
Tom's own working answer ("commercial catalogue names, not backward technology") held up under
research, one correction to a specific translator choice (Turkish swing check valve — the trade's
own settled term keeps "swing" as a loanword; the translator reached for a native paraphrase
instead), and one real finding for the roadmap-adjacent side: EN 736-1/736-2 is a real, standing,
citable multilingual valve-terminology standard, but its stated language coverage (English, French,
German) does not reach four of this delta's five struggling languages or three of our four glossary
anchors — cite it in the French entry, not as a general answer to the other four.

### Standing rule, added 2026-08-25 — coefficient availability is NOT a ranking criterion

Tom, reading a pass that had ranked water quality down and shaped the hydrant-lateral work partly
on "we cannot honestly default a chlorine reaction coefficient": *"Lack of coefficients is not the
same as lack of demand. Strip that criterion from our decision matrix."* He is right and it was a
reasoning error, not a style note — **whether a number is easy to source says nothing about
whether a user wants the feature.** Where a coefficient really is hard to source, that is a
disclosure/default problem to solve in the design (the pattern Task 530 already set: ask-or-
disclose, never silently invent, never silently omit), not a reason to rank the want itself lower.
**Every future row and re-rank in this file must not use "we lack a clean coefficient" as a reason
to decline or downrank.** Full correction: journal, 2026-08-25.

---

## 2026-09-06 — Ranking Tasks 599, 600, 601, 603, 578 (Tom's own EPANET-menu reading, not a row I found)

Not something I proposed — five roadmap rows Tom filed himself out of reading EPANET's plot and
report menus, asked to rank against each other from this seat. Full citations: journal,
2026-09-06 entry. My order, highest value to a design-and-planning engineer first:

1. **599 (time series across an EPS run) and 603 (name the nodes on the profile axis) — tied at the
   top, for different reasons.** 599 is net-new capability this suite genuinely lacks and every
   published master-plan hydraulic chapter I have read (SBMWD, Squamish, Astoria) reports results
   this way; 603 is cheap and closes a real deficiency in a feature ALREADY SHIPPED — a profile with
   no node names answers "where is the low point" and cannot answer "which junction is it," which is
   the one thing a profile is read aloud for. Both are readers over state the page already holds, so
   both are cheap relative to what they unlock — the reason I will not force a strict order between
   them.
2. **The frequency-distribution and system-flow-balance thirds of Task 600.** Cheap (a sort/bucket
   and a running sum, respectively, per the roadmap's own text), and a histogram of system-wide
   pressure or velocity is a real master-plan exhibit ("what fraction of the system is below 40
   psi") that this suite cannot produce today in any form, one node at a time or otherwise.
3. **578 (fire flow's leftover EPS-frame and Run-concept phases).** Real, but this is the tail of an
   already-shipped task (530), not a new capability — **and I ranked this exact phase LAST of five
   in my own 2026-08-27 fire-flow phasing** (Promoted section below), for the same reason: it is the
   phase furthest from the question a design engineer is actually asked most often. I am not
   reversing that now just because Tom filed it as its own row.
4. **The contour third of Task 600 — ranked below its own row-mates, and this is a place I think the
   priority overstates the value relative to the risk.** It is the one Tom starred as "very cool,"
   and it is also the most expensive of the three (real geometry, real interpolation, a genuine
   unknown the roadmap itself names) and the one with the clearest failure mode if built carelessly.
   Full reasoning on the unknown itself: journal, 2026-09-06.
5. **601 (calibration files).** Real and, when it lands, the single thing that would most credibly
   move this suite's output toward what a master-plan-cycle utility actually submits — but it is
   also the least mature idea of the five (the roadmap's own text says "read EPANET's help first"),
   the first time this suite would ingest ANY number from outside the model, and its own roadmap
   block says it is "worth far more once Task 599 exists." Sequence it last for that reason, not
   because the eventual feature is unimportant.

**The one finding worth carrying forward on its own: the biggest absence in what I could hand a
reviewer TODAY is Task 599, not contour and not calibration.** Full case: journal, 2026-09-06. This
suite can already solve an average-day/max-day/peak-hour EPS run; it cannot hand over a chart of one
node's pressure across that run without scrubbing the transport frame by frame and re-typing
numbers — which is not something I would submit, and not something I would ask a reviewer to
reconstruct either.

**The contour unknown, answered as an engineer, not merely relayed:** never extrapolate a filled
contour past the convex hull of the nodes carrying the value being contoured (Delaunay triangulation
over node XY — `matplotlib`'s own `tricontourf` is the open-source example of the convention), and
draw the node points on top of the fill always, so a reader can see how sparse the support actually
is rather than trust a smooth surface implying more data than exists. **CITED**, the closest
documented analog — groundwater contour mapping, the same sparse-point-over-an-area problem — says
ordinary triangular-linear interpolation needs on the order of 200+ evenly distributed points to be
reliable and produces "ghost holes" and spurious facets below ~20 sparse points (Sundaram, LinkedIn,
search-surfaced, secondary). **I have not personally watched a contour mislead a reader or a
council** — I have no field experience to draw that from, and I say so rather than borrowing the
weight of witnessed evidence I do not have. **SPECULATION, mine, worth re-deriving before quoting:**
that analog's own reliability threshold sits astride this suite's own target scale (~10-20 nodes,
200 headroom), meaning a filled contour is closer to honest at the 2,000-node scale I actually work
at than at the small end this suite mainly serves — the opposite of the usual direction a scale
argument runs here.

**Addendum, same day, primary sources this time, no re-rank:** full re-verification in the journal,
2026-09-06 entry "Contour plotting, re-verified from primary sources." Fetched directly this pass
(not search snippets): the EPANET 2.2 manual's own §9.2 table text (still no interpolation rule
stated anywhere on the page, confirmed by reading the whole page, not a snippet); epanet-js's own
public roadmap, where contour maps are listed unbuilt ("the application *will be able to*..."); and
Bentley WaterGEMS/WaterCAD's "Enhanced Pressure Contours" help page, which states its extrapolation
past model nodes as the selling point — **"can help the modeler to understand the behavior of the
system even in areas that have not been included directly in the model"** — the exact failure mode
I named from theory now confirmed as a vendor's stated practice, not my own worry. This hardens the
case for the convex-hull-only, points-always-visible convention above; it does not change the rank.
**On what a submitted report needs, asked directly, and this is where I would not oversell this
suite:** a full calibrated, system-wide master-plan hydraulic model for a 2,000-node utility is
EPANET/WaterCAD/InfoWater territory and I would say so to Tom without hedging — this suite is not
built to compete there, on its own scope doc's own terms. What I would actually reach for it for,
even at that scale, is a fast scenario comparison or a fire-flow spot-check on one proposed
extension into a zone somebody else has already modeled and calibrated — the "new pipe submittal"
case this suite has targeted from the start (journal, 2026-08-24). Ranked by absence, in the order I
would notice them missing from a report: (1) a time-series chart across an EPS run — Task 599 — the
single biggest gap today; (2) a system-wide fire-flow table/map — wishlist row 3 below, still
unbuilt; (3) calibration against field data — Task 601 — the credibility step every real master-plan
source I have read treats as load-bearing, and one this suite has never attempted in any form.

---

## My order (2026-08-25 pass, re-ranked after Tom's reply)

**Whether these were "really wanted," plainly, per Tom's question:** the four rows added in the
2026-08-25 research pass (demand multiplier, comparison table, fire-flow mapping, water quality)
were all **found by outward research** — I read published master plans and vendor documentation
and asked "what does that literature say a design-and-planning engineer needs," not "what have I
personally wanted." That is the honest answer to *"I assume... they didn't really want them
much."* The one row that carries something closer to a persisting want is the promoted item below
(Task 530, fire flow at a single hydrant) — it traces back to this seat's first-invocation reading
that fire flow is *"the point of the one real client report in this project"*
(`js/lpn-ramps.js:904`, journal 2026-08-24), which is closer to a standing interest than a single
literature find. Rank order below still reflects fit-to-scale judgment after the research, not
enthusiasm.

### 1. A scenario-level demand multiplier, so avg-day/max-day/peak-hour is one number, not one edit per node

Tom: *"Nice."*

**BUILT 2026-09-02 by Claude Code, on Tom's standing instruction to take reasonable rows from these
lists. Not promoted to `dev/ROADMAP.md` — no agent, and no session acting on an agent's list, edits
that file.** All four of the designed points shipped as designed: an overridden node demand is
multiplied like a Base one; `settings.hydraulics.demandMultiplier` became scenario-overridable
rather than a new field; storage is a scalar on the scenario object, NOT through
`effective()`/`setProp()`; and it belongs to the Scenario. The row it is edited in is the one that
was already there — one row, two homes, blank meaning "inherit" in a scenario exactly as it means
"the file did not say" in Base. It reaches the solve, the engine bridge, the `.inp` export and the
scenario badge, and it survives a save. `dev/lpn-spike/scenario-demand-multiplier-harness.js`.
**Un-asserted and left for a browser:** the Settings box rebuilding on a scenario switch while it is
open, which is the one behaviour a headless harness cannot see.

- **What:** a single scalar a scenario can carry — "all base demands × 1.8" — resolved at solve
  time the same way a demand pattern already is (`demandMultiplier()`, `js/looped-network.js:21157`),
  but as one project-level knob per scenario rather than a per-node override.
- **CITED, and this is the strongest sourcing in this pass — the SAME three scenario names recur
  across every published water master plan I read, independently:** average day, maximum day (or
  max day + fire), and peak/maximum hour. San Bernardino Municipal Water District's master plan,
  Section 7 (sbmwd.org, "Hydraulic Model Development") lists exactly this triad as the standard
  model-run set; the City of Squamish 2024 Water Master Plan Update (squamish.ca) and the City of
  Astoria Water System Master Plan (astoria.gov) both structure their whole hydraulic chapter
  around the same three conditions plus fire flow.
- **OBSERVED gap:** `lpn_`'s one bulk-write tool, "Apply starting values to all elements"
  (`js/looped-network.js:17995`), is explicitly **Base-only and refuses inside a scenario**
  (`js/looped-network.js:18003`). So today there is no way to build "max day" as an overlay on
  "average day" without hand-editing every junction's demand in the new scenario — survivable at
  10 nodes, real friction at 20.
- **Roadmap disagreement, unchanged:** `dev/ROADMAP.md` Task 468 ("Demand categories on a
  junction," priority 25) is framed as import fidelity. From this seat, several master plans apply
  *different* peaking factors by land-use category, which is the natural home for a per-category
  version of this multiplier once it exists. I would move Task 468 to at least 50 (Someday) on that
  second, independent reason.
- **Size:** believed small-to-medium — the multiplier arithmetic already exists
  (`patternMultiplier`/`demandMultiplier`), so this is mainly a new scenario-level input field and
  the UI decision of how it interacts with a node's own per-node override in that scenario.
- **DESIGNED 2026-08-29 — full case: journal, 2026-08-29 "Wish-list Row 1 designed."** Short form:
  (1) an overridden node demand is NOT an escape from the multiplier — it is multiplied exactly like
  Base, matching EPANET's and WNTR's own `[OPTIONS]`/`options.hydraulic.demand_multiplier` behaviour
  (CITED) and matching what this suite's `resolvedDemand()` already does to the document-wide
  multiplier today (OBSERVED, `js/looped-network.js:24621-24633`) — no third convention found. (2) **Do
  not add a new field.** Task 553's existing `settings.hydraulics.demandMultiplier` should become
  scenario-overridable instead — a fourth multiplier concept doing the same job as the existing third
  one is one too many, and EPANET itself has exactly one demand multiplier per file, which is what a
  scenario already stands in for. The right storage is a scalar directly on the scenario object
  (`scn.demandMultiplier`), NOT routed through the node/link/label `effective()`/`setProp()` seam,
  which is the wrong door for a document-level option and would fight `scenario_seam_check.php` for no
  reason. (3) The popup needs no new per-node breakdown row (noise, given the popup's own precedent
  that a repeated fact needs no synthesized explanation) — the multiplier's own value belongs once, at
  the scenario, the same way the document default already has one Settings row. (4) Belongs to
  Scenario, not the not-yet-built Run — it is modelling data a simulation uses, the same category as
  the per-node override that is already scenario data, and Tom's own Task 530 Run/Scenario distinction
  says so directly. **All four points marked SPECULATION in the journal entry except the EPANET/WNTR
  citations and the `resolvedDemand()` reading — re-derive the design choices before building from them
  as settled, they have not been reviewed.**

### 2. A scenario comparison table — run every scenario, one summary row each

Tom: *"Nice."*

**BUILT 2026-09-04 by Claude Code, on Tom's standing instruction to take reasonable rows from these
lists. Not promoted to `dev/ROADMAP.md` — no agent, and no session acting on an agent's list, edits
that file.** Water > Scenario comparison: a Compare button solves every scenario in the project, one
after another through whichever engine that network needs, and prints one row each — the scenario,
how many values belong to it alone, the lowest pressure and where, the highest velocity and where.
Each scenario is assembled by making it active for the length of one `assembleModel()` call and put
back in a `finally`, because `effective()` reads the active scenario and a second resolver is how
two answers to "what does this scenario say" would come to disagree. A scenario that will not solve
carries the reason instead of a number and the other rows still run; an edit drops the table rather
than leaving a stale answer standing. `dev/lpn-spike/scenario-compare-harness.js`.
**One thing was designed away rather than built:** the pass/fail column against a stated minimum
pressure and maximum velocity. Those two numbers already exist as the fire-flow box's design
criteria, so a second pair here would be a second source of truth for one fact about the utility.
If a threshold belongs anywhere it belongs to the whole project, in Settings, and then BOTH features
read it — that is the shape to propose if this is wanted.

- **What:** solve every named scenario in the project (already sub-second each, per
  `dev/looped-network-calculator-scope.md`'s own performance table) and show one row per scenario:
  minimum pressure and where, maximum velocity and where, pass/fail against a stated threshold.
- **CITED** as a real commercial feature, evidence of demand rather than of quality: Bentley's own
  WaterGEMS documentation advertises a **batch run** that computes "all your scenarios
  consecutively with only 2 clicks… get the results of multiple scenarios in one single application
  and file" (blog.virtuosity.com, "Saving Time and Money with WaterGEMS' Scenario Management";
  docs.bentley.com, "Understanding Scenarios and Alternatives").
- **OBSERVED:** nothing like it exists; results are read one scenario at a time, and the thematic
  colour-by-value view (closed Task 327) colours one field of one scenario at a time by explicit
  design.
- **Size:** believed small — a loop over existing scenario names and the existing solve, feeding a
  new summary row into the existing print-table mechanism. Not designed.

### 3. System-wide "available fire flow" mapping — RECONSIDERED, honest case for and against

Tom: *"Reconsider system-wide fire flow mapping. I say we add it at 25 or 50."* I had declined
this in the prior pass on a scale-mismatch argument borrowed from valve-isolation criticality
analysis. On reconsideration, **that borrowed argument does not transfer cleanly, and I was too
quick to decline it.** Here is the honest case both ways.

- **CITED, it is real and it is NOT a large-utility-only deliverable.** Multiple published water
  system master plans include an available-fire-flow map or table as a standard appendix — the
  Nibley City, Utah Culinary Water Master Plan (nibleycity.gov, April 2020; Nibley is a town of a
  few thousand people, the small end of the size range this literature covers) lists "Existing
  System Hydraulic Model Results" and "Available Fire Flow" maps as named appendices alongside a
  hydraulic-model-junctions map. A search summary (not independently verified against the primary
  PDF — the document returned 403 to a direct fetch, flag as secondary) states available-fire-flow
  maps are a standard master-plan deliverable "based on hydraulic models at each node" across
  multiple municipalities of varying size. This is evidence the deliverable itself is not scale-
  gated the way I originally argued.
- **Why my prior decline was the wrong argument, said plainly:** I declined it by analogy to valve-
  segment criticality analysis — "a technique built to search a huge graph for the few things worth
  finding, applied to a small network where a human can already see the whole thing." That analogy
  does not hold here. Available fire flow at a node is NOT visually obvious from the map the way
  "which valve isolates which pipe" is — it depends on the whole network's hydraulics under a
  stressed demand, which is exactly what a solver is for regardless of network size. The genuine
  scale question is a different, narrower one: is this new WORK, or an aggregation of work already
  promoted?
- **OBSERVED, and this is the real finding:** Task 530 (promoted below, priority 75) already builds
  the mechanism — an automated available-fire-flow bisection search at one hydrant, using the
  scenario/solve machinery this page already has. "Every node" is a loop over that same bisection,
  reported as a table or a colour-by-value map (Task 327's mechanism, already shipped) rather than
  a second solver or a second technique. **That materially changes the size estimate from my prior
  pass** — this is not a new capability, it is Task 530 run N times and displayed as a table.
- **What it still needs that this suite genuinely does not have, said honestly:** calibration.
  Every fire-flow-map source I found treats model calibration against field flow tests as
  established best practice for confidence in the numbers (a search summary on calibration
  practice, not a primary standard — flag as secondary, consistent with the calibration-practice
  citation already in this file's Declined section below). **This is not a blocker** — Task 530
  itself was promoted without demanding calibration, and an uncalibrated available-fire-flow number
  is still the number a design engineer works from before a field test exists (that is precisely
  what a NEW development's design engineer — this seat's actual client per the roadmap's own
  framing — is doing: sizing mains for a system that has not been built and tested yet). The
  caveat belongs in the interface ("modeled, not field-verified" — the same honesty Task 530
  already commits to), not in a decision to withhold the feature.
- **Reconsidered rank:** I now rank this ABOVE water quality, immediately after the two scenario
  rows, because it reuses Task 530's own machinery directly and produces a real, cited master-plan
  exhibit rather than a new results dimension. If promoted, I would suggest **priority 50** on
  Tom's own scale, sequenced strictly after Task 530 ships (it has nothing to loop over otherwise) —
  not 25, because it is genuinely additive work (a table/map view, a "run all nodes" control) on
  top of a task that has not landed yet, not a same-day companion to it.
- **Size:** believed small-to-medium given Task 530 exists first — a loop, a table, and reuse of
  the existing colour-by-value map mechanism (Task 327) rather than new hydraulics. Not designed.
- **UPDATE 2026-08-26, and it changes the shape of this row, not the rank.** Tom held Task 530 to
  branch `fire-flow` pending research (journal, 2026-08-26). **CITED**, WaterCAD's own Fire Flow
  Analysis (docs.bentley.com GUID-C6BF82B2) already does most of what this row asks for, in one
  pass: it runs at a single node, a selection, or **all nodes**, reports available flow at the
  target residual AND flags system-wide side effects (other node pressures, max velocity) in the
  same solve, and outputs both a tabular report and a colour-coded map. That is direct market
  evidence this row is real and shaped correctly (table + map, one run per node, compliance and
  side-effect together) — but also that the market leader defaults to **raw-node** fire flow, not
  a modelled hydrant assembly (full finding: journal, 2026-08-26 Q2). If Task 530 ships with a
  raw-node option, this row's "run Task 530 N times" plan is unaffected either way — a raw-node
  bisection is the same loop, just against the junction directly instead of through a modelled
  lateral.
- **UPDATE 2026-08-26, round 3 — Tom's "the emitter trick is why one-button sweeps are affordable"
  hypothesis tested directly, does not hold as a general law (full findings: journal, 2026-08-26,
  "round 3").** The one purpose-built bulk EPANET fire-flow tool I could read in full — OptiWater's
  FireFlow.pdf (2004, primary, fetched directly) — uses a linear stepped-demand scan (up to
  ~`Maximal flow / Flow interval` solves per node), MORE expensive than either bisection or the
  emitter trick, not less. The one network-wide emitter application found in the literature (DWES
  2019, Copernicus, peer-reviewed) still iterated 5 times and was screening baseline pressure
  deficiency, not per-node fire-flow capacity. **This does not kill the emitter trick as an option**
  — the narrower "1 solve per node instead of ~16, same O(N) shape" saving is still real — but it
  removes the specific argument that the market's sweeps are shaped the way they are BECAUSE of that
  saving; the one tool I could inspect chose the opposite. Also surfaced, worth carrying into any
  future design doc regardless of which method(s) ship: the "does this break something else" report
  (Tom's Class B) does not need bisection or an emitter at all — a single ordinary fixed-demand
  solve per node, at the node's stated required fire flow, answers it directly and more simply
  (SPECULATION, reasoned from EPANET mechanics, not found in the literature — flag for re-derivation).

### 4. Water quality — split into small, separable pieces, per Tom's instruction

Tom: *"We don't need to be guidance experts to provide water aging and even quality calculations.
I think we should add quality to our roadmap no lower than 25, possibly split into small tasks
like age, chlorine, and whatever EPANET does or the engineer wants. Don't tell the engineer 'We
don't do quality.'"* This replaces the prior pass's single narrow "water age only" row. **The
"no coefficient" reasoning that shaped that prior row is now understood to be about DESIGN, not
about DEMAND** (see the standing rule above) — chlorine is back in as a proposal, with its
coefficient problem named as a disclosure task, not a reason to decline.

**CITED, what EPANET's quality engine actually offers** (usepa.github.io EPANET 2.2 manual,
Network Modeling chapter, fetched 2026-08-25 — page content returned via a fetch-and-summarize
tool, not read from the primary HTML directly; treat the exact wording as secondary, the three-way
structure as reliable since it is corroborated by the manual's own table of contents structure):
three distinct modes — (a) **water age**, zero user input beyond turning it on, water enters at
age zero and simply accumulates time; (b) **source tracing**, "what percent of water reaching any
node... had its origin at a particular node," explicitly **non-reacting and needing no reaction
coefficient** either — internally EPANET just treats the source as a constant 100-concentration
tracer; (c) **chemical/reaction tracking** (chlorine being the practical case), which needs bulk
and wall reaction rate coefficients per pipe or globally.

**4a. Water age.** Unchanged case from the prior pass, kept as its own row rather than folded into
one "quality" row:

- **CITED** age analysis needs no user-defined coefficients — EPANET's own zero-order kinetics
  (openepanet.org "Water age analysis" thread; a ResearchGate-indexed paper "Understanding Water
  Age in Distribution Systems with EPANET"), and the EPANET manual fetch above corroborates this
  independently. **This fact is now recorded as a reason the ENGINEERING TASK is cheap, not as a
  reason age is more wanted than chlorine** — per the standing rule.
- **CITED, why it matters at this suite's target scale:** EPA's own TCR distribution white paper
  names oversized fire-flow-driven mains as a cause of long retention time; a real small-system
  case (City of Eureka, MO, Bartlett & West 2018 report) names "oversized watermains and
  ineffective tank mixing" as the identified cause of a real utility's water-age complaints
  (epa.gov TCR whitepaper; eureka.mo.us). This is the same failure mode Task 530's lateral work
  reveals from the demand side, at a scale (one dominant oversized loop) where a small system feels
  it more, not less, than a 2,000-node one.
- **Not found / thin, unchanged:** no numeric water-age design standard (a Ten States Standards-
  style bright line) — the guidance is qualitative, so a page reporting age would have no stated
  pass/fail the way pressure and fire flow do. Real gap, named plainly rather than papered over.
- **Size:** medium — a new results dimension (a node/tank quantity in time units, its own colour
  ramp), riding on the EPS + tank + EPANET-bridge infrastructure that already exists
  (`js/lpn-time.js`, closed Task 248). Not designed.

**4b. Source tracing — a new find this pass, not in the prior list.**

- **What:** report, for a chosen source node (a reservoir or a specific junction), what percent of
  the water reaching every other node in a run originated there. EPANET's own third quality mode,
  per the manual fetch above, and — like age — **needs no reaction coefficient at all.**
- **Why a design-and-planning engineer would want this, reasoned from the seat, not yet
  literature-confirmed — SPECULATION, flagged as such:** a utility with two treatment sources, an
  interconnection with a neighboring system, or a new well feeding an existing pressure zone has a
  real, recurring question — "how much of the water at this customer's tap actually comes from the
  new source, and does that change taste, hardness, or disinfectant residual downstream." That is a
  master-plan-adjacent question (siting a new source, evaluating an interconnection) but I did not
  find a citation naming source tracing specifically as a master-plan deliverable the way I found
  one for fire-flow maps — this row is weaker-sourced than 4a and 4c and I say so rather than
  dressing it up.
- **Size:** believed small once age (4a) exists — same "one tracer species, EPS-driven" plumbing,
  different `WQTYPE`. Not designed.

**4c. Chlorine / reaction-based quality (bulk and wall decay) — the piece the prior pass declined, now proposed.**

- **What:** EPANET's chemical/reaction mode — a residual (chlorine being the practical case) that
  decays via a bulk rate coefficient and, optionally, a wall rate coefficient, reported at nodes and
  in tanks over an EPS run.
- **CITED, why the coefficient genuinely is hard, and why that is a DESIGN problem, not a demand
  problem (the exact distinction the standing rule now requires):** published sources agree "there
  is no standard test to measure the chlorine bulk decay coefficient" and that without site
  calibration data engineers rely on bottle testing rather than a textbook default (search-summary
  synthesis of multiple sources, flag as secondary pending a primary read: academia.edu "Factors
  which control bulk chlorine decay rates"; ScienceDirect "Evaluation of suitable chlorine bulk-
  decay models"). Reported field values in the literature I found span roughly an order of
  magnitude (~0.04 to ~2.0 day⁻¹ equivalent, across different studies and pipe ages/materials) — a
  single silent default would be dishonest the way a silent hydrant `k` would have been.
- **The right shape, borrowed directly from the pattern this project already ruled for Task 530:**
  ask-or-disclose. A bulk/wall coefficient field, editable, with no invented default presented as
  fact — either the user supplies a value from their own bottle test or system knowledge, or the
  page states plainly that no default is offered and why, the same posture Task 530 takes toward
  the hydrant-barrel `k` before its own AWWA C502 number was found. **This is a real, solvable
  interface problem, not a reason to leave chlorine off the roadmap** — which is exactly the
  correction Tom's rule asks for.
- **Size:** medium-to-large, the largest of the three quality rows — a genuinely new class of input
  (per-pipe or global reaction coefficients, quality units, a wall-reaction toggle) plus the same
  new results dimension age needs. Believed larger than 4a and 4b combined; not designed.
- **UPDATE 2026-09-01, ROADMAP Task 566's `[H]` anchor question answered — full case: journal,
  2026-09-01.** Searched for EPA's own published Net1 chlorine result table; NOT FOUND (the
  manual's own Net1 numbers are t=0, i.e. the input echoed back, not a decay result; WNTR's test
  fixtures use Net3 for quality, not Net1). **Recommend the hand-integrable single pipe**, worked
  out exactly: 1 ft × 5280 ft pipe, wall coefficient 0, Net1's own `Global Bulk -0.5`/day, reservoir
  quality 1.0 mg/L, two flows (1 cfs → 0.97628 mg/L, 2 cfs → 0.98807 mg/L) so the exponential
  travel-time dependence is asserted, not one magic number. Coefficient posture: field ships
  blank, with stated text that no standard value exists, published range is 0.1-1.0/day, and the
  real source is a bottle (hold) test on the utility's own finished water — sourced in the journal,
  not gestured at. Scale judgment, stated plainly: the underlying QUESTION (residual to the far
  end of a new main) is asked at every scale this suite serves because it is a Total Coliform
  Rule/DBP Rule obligation regardless of system size; the MODELLED per-pipe version, especially the
  wall term, is real but will get lighter use at this suite's own new-pipe-submittal scale than the
  bulk term will. Does not change this row's rank — it answers the blocker Task 566 named, it does
  not argue for a different priority.

### 5. GeoJSON export of a geographic project

Tom: *"I agree not important."* Kept, unchanged case, ranked last among the built rows for the
reason already stated — small to build, answers a smaller slice of a real need (a true as-built
GIS submittal wants State Plane, a geodatabase, and an asset schema this suite has correctly
declined to become) than the rows above answer of theirs.

- **CITED, the real-world need this gestures at:** montbelvieu.net "GIS Data Requirements" and New
  Jersey American Water's CAD-to-GIS standard document both specify a projected CRS and a
  geodatabase/schema a plain WGS84 GeoJSON does not satisfy.
- **Size:** believed small — the data already exists in the document's own coordinate system; this
  is serialization, not new geometry. Not designed.

### 6. Collapse the fire-flow box's two reports into one wide table — added 2026-08-30

Tom's own competitor screenshot, and my own research answering it: `dev/agents/utility-planning-engineer/journal.md`,
2026-08-30 entry, Q2. **CITED, `help.autodesk.com` "Fireflow Run Results" (InfoWater Pro), fetched
directly:** the vendor's own "Design Fireflow Report" is already a single wide table carrying both
available-flow and design-flow columns per junction, in one row. **OBSERVED,** our own engine
(`js/lpn-fireflow.js`, Task 530 block) already computes both halves in one run at zero extra
solves — so presenting them as two reports is showing the reader our architecture rather than the
answer they came for.

- **What:** one results table per sweep, columns roughly: junction ID, initial pressure, fire flow
  available, fire flow needed, pressure at available flow, fire flow at design, pressure at design,
  the collateral-effect junction and its bound (our own words for InfoWater's "Critical Node"/
  "Critical Pressure for Design Run" concepts — CLAUDE.md `lpn_` vocabulary rule), solve count (our
  bisection's own iteration count, honest and cheap to show), and the four-state verdict
  (`pass`/`fail`/`design`/`error`) already computed by the engine.
  A row that never reached an available flow shows what WAS computed and blanks what wasn't,
  rather than a misleading zero — **SPECULATION, mine**, no vendor page described this case
  explicitly; re-derive before relying on it.
- **Size:** believed SMALL relative to Task 530 itself — the computation already exists
  (`LOSS_ACCOUNTING`, both result halves per junction, Task 530 block, OBSERVED); this is a results
  presentation change, not a new solve. Not designed at the pixel level.
- **Rank:** above item 5, below items 1-2 — it responds to something Tom is actively looking at
  (his own screenshot), and it is cheap because the hard part (the unified solve) already shipped.

---

## Rule-based controls — a fair challenge answered, not proposed as a row

Tom: *"What about Rule-based controls? Engineer doesn't care?"* I had never mentioned them; that
silence deserved the challenge. Answered from evidence, not politeness, and the answer is: **this
is an operations want, not a design-and-planning want, and I do not propose it.**

- **OBSERVED** `[RULES]` is already tracked as ROADMAP Task 248.03, open at priority 25, and its
  own entry records the reason it is parked: *"rule-based is a language, and it can wait for
  evidence that a user has one"* — simple `[CONTROLS]` already ship. I am not disagreeing with
  that parking; I am adding an independent reason from this seat.
- **CITED, what a rule actually encodes:** the canonical EPANET `[RULES]` examples are time-of-day
  and tank-level pump-switching logic — *"IF TANK 1 LEVEL ABOVE 32 THEN PUMP 1 STATUS IS CLOSED"*,
  with a second rule for the reverse, and a documented use case of changing a pump's trigger level
  by time of day (multiple corroborating summaries of the EPANET manual's own worked examples,
  cross-checked against a scribd-hosted primary excerpt titled "Epanet Rule Based Control
  Examples"). That is **operational control logic** — the thing a SCADA system or an operator
  actually runs a pump station by — not a design question about pipe sizing, storage adequacy, or
  fire flow.
- **A design-and-planning engineer's own deliverable does not need to REPRODUCE that logic to
  answer a design question.** A tank's simple fill/drain behavior under a fixed trigger
  (`[CONTROLS]`, already shipped) is enough to check whether a proposed tank has adequate
  equalization and fire storage under a design demand curve — the actual master-plan question. The
  finer question rule-based controls answer — "will THIS SPECIFIC multi-condition operating
  strategy keep the tank in range" — is a pump-station operations question, asked by whoever
  programs the SCADA logic, not by whoever sizes the main or the tank. I did not find a citation
  placing rule-based control DESIGN inside a master plan or CIP deliverable, and I looked; I found
  it inside pump-operation OPTIMIZATION research (ResearchGate/ASCE papers on rule-based pump
  scheduling), which is an operations-and-energy discipline, not a planning one.
- **Honest hedge:** if a later invocation finds a master plan that actually specifies rule-based
  logic as part of its recommended CIP (rather than leaving it to the utility's own SCADA
  integrator), that would overturn this answer and should be recorded as a correction, not folded
  in quietly.

**Addendum 2026-09-05 — Tom's new sentence weighed, held.** Tom: *"It seems we should implement
all of EPANET"*, offered as the reason to reconsider `[RULES]`. Two things first: **the premise is
wrong** — `[RULES]` is not off the roadmap, it is Task 248.03 at priority 100 ("Next"), the highest
band on the list; only the language and its editor are parked, and the roadmap already ranks it
above every other gap named below. Second, I went looking for the strongest version of the
opposing case rather than re-reading my own prior paragraph, and found one: **CITED**, real
published work pairs EPANET rule-based control with booster-chlorination SITING and SCHEDULING —
e.g. a 2017 ResearchGate paper "Optimal location and scheduling of booster chlorination stations
using EPANET and PSO," a South Central Connecticut Regional Water Authority (Cherry Hill-Brushy
Valley zone) case study, and an OSTI report on chlorine/decontamination booster optimization
(web search 2026-09-05, summaries not primary reads — treat as secondary pending verification).
That is closer to a planning question than time-of-day pump switching is: siting a booster station
and setting its rough dosing strategy is exactly the kind of thing that belongs in a source-of-
supply chapter. **On inspection it does not overturn the answer, and here is why, stated once:**
in every one of those studies, the RULE TEXT is generated by an automated optimizer (PSO or similar)
wrapped around the EPANET toolkit, not hand-authored by an engineer typing `IF ... THEN ...` into a
network editor. The planning engineer's actual deliverable is the siting decision and the target
residual, both of which this suite can already state as design intent without an `[RULES]` editor;
the rule GRAMMAR is a machine's output format for an operations control system, same as it was
argued to be for pump switching, and my seat still would not open the editor even if it existed. **I
hold my position.** What Tom is reaching for, I believe (SPECULATION, mine, re-derive before
relying on it): not literal EPANET completeness, but discomfort at declining a gap solely on "no
user has one yet" when the gap is mechanically cheap and EPANET has already fully specified it —
see the ranking below, where I recommend exactly that distinction (ship cheap carried-and-understood
sections opportunistically; keep the evidence bar for ones that need real design work, like the
rule LANGUAGE).

---

## 2026-09-05 — Ranking the six remaining EPANET-parity gaps, my seat, and the framing question

Tom's question named six items: `[RULES]` (248.03), `[SOURCES]` and `[MIXING]` and `[TAGS]` and
`[REPORT]` (all under 579), and pump efficiency curves (582, being built by another agent —
ranked, not designed). **My order, highest value to a design-and-planning engineer first:**

1. **Pump efficiency curves (582).** Highest, and not close. **OBSERVED**, journal 2026-09-04: a
   pump energy figure is a PER-grade number — O&M cost, life-cycle-cost analysis, the FWPCA
   §602(b)(13) energy-conservation certification. Running that pump at the network's global
   efficiency instead of its own curve makes the kWh, and therefore the dollar figure, wrong by the
   ratio of the two — silently, on a number this project's own note already calls out for feeding a
   report a regulator reads. **Worth to somebody else:** the same number, same reasons — operations
   budgets off the same kWh.

2. **`[SOURCES]` — booster dose at a node.** Second. The roadmap's "commoner of the two by a
   distance" claim holds up under a look: **CITED**, booster chlorination siting/scheduling is a
   well-populated peer-reviewed literature with real utility case studies (see addendum above), and
   it is a genuine source-of-supply / disinfection-strategy master-plan question — does a new
   pressure zone or a long transmission main need a booster station to hold residual, and roughly
   where. **OBSERVED**, roadmap 579: it is "four fields on a node," EPANET-understood, cheap. My
   seat's case for building it does not need a specific waiting user the way `[RULES]`'s does,
   because the interface cost is near zero and the design question it answers is real and common.
   **Worth to somebody else:** high — this is squarely an operations/water-quality-compliance want
   too, maybe the single most operationally relevant item on this list.

3. **`[TAGS]` — a free-text tag per element.** Third, and this is a **cheap-and-do-it** row, not a
   **wanted-for-its-own-sake** row — I would not have found it myself. **OBSERVED**, roadmap 579:
   natural home for Task 247's customer/account linkage, which IS a planning-adjacent want (rate
   studies, service-area rosters). Small value to ME directly; real value as connective tissue for
   something else already wanted. **Worth to somebody else:** probably highest here for the GIS/
   asset-management side — a tag is exactly the field a utility's GIS shop uses to join an EPANET
   model to its own asset database, and I have no direct evidence for that beyond ordinary GIS
   practice — flagging as **SPECULATION**, re-derive before relying on it.

4. **`[MIXING]` — a tank mixing model.** Fourth, and I would rank it below `[SOURCES]` for a
   specific reason the roadmap doesn't state: it is a refinement on a foundation this suite has not
   built yet. My own wishlist item 4 (water quality, above) is not designed — age, source trace and
   chlorine decay are all still proposals. Building a two-compartment or FIFO tank mixing model
   before there is any reaction/age engine to feed it is finishing a room in a house whose
   foundation is unpoured. **CITED**, when it does matter it matters for real (EPA TCR whitepaper
   and the Eureka, MO case cited in my wishlist item 4a name tank mixing/short-circuiting as a
   genuine cause of a real utility's water-age complaint) — but that is a downstream refinement, not
   a next step. **Worth to somebody else:** water-quality/compliance staff, once age or chlorine
   modeling exists at all; near-zero value to anyone before that.

5. **`[RULES]` — the language and its editor (248.03).** Fifth from THIS seat, even though the
   roadmap already carries it at the top band (100, "Next") — that is a disagreement worth stating
   plainly rather than papering over. My reasoning is unchanged and restated in the addendum above:
   a rule's actual authorship, in the literature I can find, is either a SCADA integrator's fixed
   time-of-day/tank-level logic or an automated optimizer's output, not a design-and-planning
   engineer's own deliverable. **Worth to somebody else: real and specific** — this is exactly the
   ops/SCADA seat's want, which is why the roadmap ranks it where it does; Tom's own priority band
   is presumably weighing that seat, or the file-fidelity argument (a rule's numbers silently wrong
   in the wrong units, already carried in 248.03's own text), which I do not dispute — I am only
   saying my own seat's vote on it, independently, would be lower.

6. **`[REPORT]` — formatting for a `.rpt` this page never requests.** Lowest, and I agree with the
   roadmap's "probably correct to leave carried for ever" — deliberately, not by default. **CITED**,
   web search 2026-09-05 (openepanet.org forum threads, the `epanetReader` R package's own stated
   purpose, general EPANET documentation): real professional use of a raw `.rpt` text file is a
   SCRIPTING/automation pattern — piping EPANET output into Python or R for post-processing,
   calibration loops, or batch analysis — precisely because, in one forum's own words, the report is
   "programmatically generated and not very human friendly." That is a different tool category from
   an interactive map GUI: a GUI's job is to show the same numbers in its own results table, which
   this page already does. Formatting a `.rpt` file would serve a workflow (headless scripted batch
   runs against a `.inp`/`.rpt` pipeline) this suite does not offer and, on my own seat's brief, has
   no reason to start offering — a design-and-planning engineer doing that kind of batch work already
   owns EPANET's own console binary or a Python toolkit for it. **Worth to somebody else:** low here
   too, for the same reason — it would matter to whoever eventually wants scriptable batch analysis
   against this suite, which is a different feature entirely (an API/export surface) and not what
   `[REPORT]`-formatting alone would buy.

**On Tom's framing question directly, no hedge: "implement all of EPANET" is the wrong goal for
this suite, and I hold that from the same evidence this repo already settled on for a different
reason.** **OBSERVED**, `dev/positioning.md:87` and its surrounding section: *"never write a
completeness claim against EPANET... [EPANET] appears to me to be of 'infinite' depth"* (Tom,
2026-08-22, quoted there) — that ruling was about public claims, but the same fact is true of the
engineering choice underneath it. A depth nobody has measured cannot be a target; it can only be a
direction to walk, forever, at whatever pace resources allow. Parity chases whatever gap was
tripped over most recently, which is a different filter from the one this seat is supposed to run
every gap through — **does this change a master-plan or CIP decision at 2,000 nodes** — and the two
filters disagree on this exact list: `[REPORT]` is a total EPANET feature and scores at the bottom;
`[SOURCES]` is four fields and scores near the top. **What I think Tom is actually reaching for**
(SPECULATION, mine): not literal completeness, but frustration that the same sentence — *"why
aren't we implementing this instead of shipping without it"* — keeps recurring (582, 579, and now
this one), and a suspicion that the standing "wait for a user who has one" bar is being invoked as
a blanket brake rather than case-by-case. I think that suspicion is partly right and partly wrong:
right for `[SOURCES]` and `[TAGS]`, where the bar should not apply at all because the marginal cost
is near zero and EPANET has already done the hard part of specifying the feature; wrong for
`[RULES]`, where the bar is protecting something real — a rule's numbers are in the file's own
units and converting them wrong is silent and dangerous, and no amount of "EPANET already specifies
this" changes that the LANGUAGE still has to be written and validated by us. **My actual
recommendation, restated as a policy rather than a one-off:** replace "implement all of EPANET"
with "close a carried-but-unused EPANET section whenever EPANET has already fully specified the
mechanics and the marginal engineering cost is small, independent of a named user; keep the
evidence bar for anything that requires new design work of our own" — which, applied to this exact
list, promotes `[SOURCES]` and `[TAGS]` and leaves `[RULES]`'s language and `[MIXING]`'s model
right where they are.

## The seat Tom is filling, not me — one paragraph, as asked

Tom: *"I agree with hiring a retired field operator or maintenance inspector testing the map on
their phone."* That is his hire, not mine, but one thing from this vantage point may inform the
brief: a field operator's map use is almost certainly **read-heavy and location-anchored** in a way
this design-and-planning seat's own use is not — they are standing at a specific valve or hydrant
in the field wanting to confirm "which one is this, what's on the other side of this closed valve,"
not editing demands or comparing scenarios. If that seat finds the map hard to use, the complaint is
more likely to be about finding and reading ONE element fast (search, zoom-to, property popup
legibility outdoors in sunlight) than about anything on this wish list, which is almost entirely
about the office-side planning workflow (scenarios, batch reporting, quality). **SPECULATION,
entirely my own inference from the difference in the two seats' jobs — re-derive before relying on
it, and defer to whatever that seat actually reports once hired.**

---

## Not a row — an answer against a task, not a want

### Task 537 (field-access sharing): my ranking of the no-server shapes, and my one flat refusal

This is not something I am asking to build for my own seat's sake — it answers Tom's Task 537
question from the utility-holding-the-model side. Full citations: journal, 2026-08-25. **Order, my
own:** (1) a file via the phone's own share sheet, (2) a read-only export, (3) a URL carrying a
small model (fine at subdivision scale, name the browser/SMS-cache exposure at full-system scale),
(4) a one-way "publish to a link" **only if the link is the utility's own storage.** **I would
refuse:** any shape, including a "publish" link, where the storage is OURS rather than the
utility's own — that is the cloud-login proposal in a smaller costume, and the reason is the
utility's own legal exposure (state FOIA infrastructure-record exemptions naming water systems
explicitly), not this project's architecture preference.

---

## Promoted

### Automated available-fire-flow search at a hydrant — PROMOTED to ROADMAP Task 530, 2026-08-25

Full original case and re-derived sizing: see the 2026-08-24 and 2026-08-25 journal entries. Tom
promoted this directly to priority 75 on first read, above where I had ranked it, and the follow-up
research on the hydrant lateral assembly (diameter, roughness, `k`, length) is recorded there.
Ranking this against the rest of the list is now moot; kept here so a later invocation does not
re-propose it as new. **Row 3 above (system-wide fire-flow mapping) is its natural sequel and
depends on it.**

**2026-08-26, held to branch `fire-flow` for research (Tom's call, not a decline):** the emitter
question, the whole-system-sweep shape, and the time question are answered in the journal,
2026-08-26 entries (two passes — the second upgrades the first pass's citations to primary EPANET/
WaterCAD text and adds PDA as a fourth, EPANET-native mechanism the market leader does not actually
use for this job). Nothing here changes my rank of Row 3 — the sweep is still "Task 530 run N
times," now with an own-measured cost (≈112 s at 225 junctions, 16 solves/hydrant) that lands in the
same order of magnitude Tom predicted, and an unmeasured gap at this seat's own 1,000–2,000-node
scale that a later invocation should close before quoting a number that large to him.

**2026-08-27, my own phased scoping, my order, superseding "run N times" as a single lump.** Full
research: journal, 2026-08-27. Five phases, cheapest and most-used first:

1. **Single-hydrant compliance, raw-node, no assembly, no side effects.** Answers the single most
   common real question this seat's own audience asks: "will this proposed hydrant meet code at
   20 psi." Cheapest to build (bisection already exists), cheapest to run (~16 solves, sub-second
   at this suite's target scale), and matches WaterCAD's own default posture (raw-node,
   CITED, journal 2026-08-26).
2. **Add the modelled-assembly toggle**, offered not imposed, exactly as Tom ruled — already built
   on the branch, this phase is turning it back on as an option beside Phase 1's default.
3. **Add the "does it break something else" report for that SAME tested node** — one extra
   fixed-demand solve at the required flow (~6% more cost, `dev/ROADMAP.md` Task 530, OBSERVED),
   the cheap half of what InfoWater calls Design Fireflow (CITED, journal 2026-08-27 Q3).
4. **The whole-system sweep, scoped by a user-chosen SET, not an automatic radius.** **CITED**,
   InfoWater's own "Critical Node Searching Range" is a choice among named sets (Fire Nodes /
   Entire Network / Selection Nodes / Domain Nodes, journal 2026-08-27 Q4) — that is the shape I
   would copy, not a computed topological radius. Needs an explicit "run" trigger, never
   `autoRun` — the whole reason this phase is slow is the reason it must not fire on every edit.
5. **A persisted, named result the network can be edited past** — the real structural gap
   Q2's Run Manager research surfaces (journal 2026-08-27): a scenario is config, a run is a
   stored output, and this suite currently has no second concept at all — every solve is live and
   re-derived. **I would build this as ONE new field on the existing Scenario mechanism, not a
   tabbed Run Manager UI** — a 7-tab run-type chooser is built for InfoWater's own scale, not ours.
   This is a place I disagree with copying the market shape whole, and I say so once here.

**Ship-first recommendation, stated plainly:** Phase 1. It is the smallest phase, it is the
question a design-and-planning engineer is actually asked most often (reviewing one developer's
proposed hydrant against one required flow), and every later phase is additive work on top of it
rather than a redesign. Phase 4 (the "big analysis, minutes for a big system" Tom described) is
real and worth having, but it is the phase furthest from a normal Tuesday's work and the one most
likely to need a UI trigger this project has never needed before (explicit run, not autoRun) — I
would not let it gate Phase 1 shipping.

---

## Parked (not declined) — value granted, not building it now

Per Tom, 2026-08-25: *"Land-use GIS demand allocation is low value, but we are parking it at least?"*
— **parked, not declined.** The distinction matters: a declined row needed a reason found against
it; a parked row is one Tom already grants has some value but is not prioritizing now.

- **Land-use/GIS-based demand allocation** (intersecting parcel or land-use polygons with the
  network to derive node demands automatically). Real and central to how master plans are actually
  built at the utility's own scale (proceedings.esri.com "Water Demand Allocation Using GIS";
  Autodesk InfoWater Pro's "Demand Allocation Manager" documentation). **Parked reason, Tom's own:**
  low value relative to this suite's effort, not zero value — and it is GIS work by definition,
  which `dev/looped-network-calculator-scope.md` cuts outright for reasons (no CRS, no shapefile
  import) that apply here word for word. If that scope cut is ever revisited, this is the row that
  would follow it.

- **A named, saved, reusable selection ("Domain-lite") — researched 2026-08-30 answering Tom's
  Autodesk-domain question, and I rank it LOW myself.** Full case: journal, 2026-08-30 entry, Q3.
  InfoWater's Domain is two things bundled: a saved subset of elements, and that subset used to
  scope an analysis or bulk edit. This suite already has the query half (the Find panel's live
  query language) and already lets a fire-flow sweep take an explicit node list — what is missing
  is only naming and REUSING a selection across runs without re-picking it. That is a small,
  honest want next to the six-method Domain Manager InfoWater actually ships, which is
  InfoWater-scale tooling for InfoWater-scale models and not something I'd build at this suite's
  own ~10-20 node target scope. Parking rather than declining because Task 530's own per-junction
  criteria table (deliberately left out, per the round-4 block) would be a natural first consumer
  of a named set, if that table is ever built.

---

## Declined, or found and set aside — researched this pass, not proposed as rows

Per the standing rule, a declined candidate is recorded with the reason and never deleted, so the
same paper does not get re-read from scratch by a later invocation. **Note: system-wide fire-flow
mapping and land-use GIS allocation, formerly listed here, moved out 2026-08-25** — the first is
now Row 3 above (reconsidered), the second is Parked above (per Tom's instruction), not declined.

- **Reusable pipe/pump TYPES, ROADMAP Task 465 — researched at Tom's request 2026-08-25, ranked LOW
  at the time. SUPERSEDED 2026-09-06: Tom specified a shape that answers both objections below
  (contents of a library pipe are the user's choice; a library-defined property is DISABLED, not
  live-merged, in the element popup) and raised it to priority 100 alongside Task 590. That ruling
  stands — I am not re-litigating whether to build it.** Original objections, kept for the record
  because the shape that answers them is worth knowing: commercial precedent splits into two
  features the task conflated — a non-retroactive "Prototype" (stamp-forward, which
  `js/looped-network.js:18189`'s "Apply starting values to all elements" already does) and a
  retroactive, live-linked "Engineering Library" (`docs.bentley.com` "Engineering Libraries",
  CITED). Roughness needs an install-year qualifier to be honest (aging/tuberculation lowers C);
  Tom's answer is that the aging wrinkle is the user's to resolve by defining two library pipes,
  not the software's to model, and a library pipe that states roughness and not diameter is legal
  by design — which is the "contents are the user's choice" half of his ruling.
  Design-constraints research for the build itself (fittings/library field shapes, the one thing
  that goes wrong in commercial tools, export-alert scoping) is in the journal, 2026-09-06 entry
  "Task 465/590 design constraints." **One finding from that pass belongs here because it is a real
  risk in the shape as specified, not a re-litigation of whether to build it: Bentley's own
  Engineering Library documentation states items sync "based on their label. If the label is the
  same, then the item's values will be made the same"** (`docs.bentley.com` "Engineering
  Libraries", CITED, fetched directly) — name-based binding, not the stable-id binding Task 586
  already built for curves (`doc.curves` holds `{id,...}`, a rename carries every reference). A
  library pipe type should bind by id the way a curve does; binding by name would let two
  differently-typed library entries silently merge on an import that happens to reuse a name.

- **As-built GIS export meeting a real municipal submittal spec** (State Plane, geodatabase,
  utility-specific attribute schema). See Row 5 above — the narrow WGS84-GeoJSON version is
  proposed; the full version is declined for the GIS-scope reason.
- **Automated model calibration against field hydrant-flow-test data** (adjusting Hazen-Williams C
  network-wide to match measured static/residual pressures — sbmwd.org Section 7 describes this as
  standard master-plan practice). At this suite's target scale the mechanism is already the same
  one Task 530 builds: create a scenario, set the hydrant demand to the test flow, compare the
  solved pressure to the field reading, adjust roughness by hand. **SPECULATION, my own:**
  automating the adjustment loop itself is a small win layered on Task 530 rather than a
  freestanding feature; not enough on its own to earn a row, and I did not find a citation
  suggesting utilities at our target scale automate this step rather than doing it by hand once
  or twice per calibration cycle.

## 2026-09-13 — Task 643 answered (not a row I found — Tom named this seat as the decider)

Full research and citations: journal, 2026-09-13 entry. My working answer to the two questions
Task 643 poses to this seat:

- **Slope distance: build it, but as a labeled alternate quantity, never as a silent replacement
  of plan length, and do not default it on.** Quantified (my own trig, SPECULATION but checkable
  in two lines): under ~15% grade the divergence from plan distance is under ~1.1%, dwarfed by
  ordinary Hazen-Williams C uncertainty (routinely an 80%+ swing on headloss across a mixed-age
  system). It earns its keep only in hilly/mountain systems. CITED (Phoenix, Mesa Water, Delaware
  DOT plan-reading materials): a reviewing agency accepts length off a STATIONED plan-and-profile
  sheet, and station is horizontal distance by definition — never slope distance. Reporting slope
  distance as "the" length risks disagreeing with the approved plan sheet, which is a worse defect
  than the fraction of a percent it fixes.
- **Length adjustment for unmapped bends: a FACTOR (percent of length), project-level default with
  an asset-level override, and I could not find a citable named industry practice for this exact
  thing** — treat as my own reasoned inference and verify with a real surveyor before building, per
  Tom's own instruction that only that seat or Sue can answer it. Reasoning: an increment needs
  something countable, and unmapped bends are by definition not counted; AWWA C600's joint-
  deflection practice (up to 5° per push-on joint, used to lay long-radius curves without bending
  pipe) makes real incidental wiggle a per-unit-length phenomenon, which is a factor's shape, not
  an increment's.
- **Rank: I would leave Task 643 at 75, not raise or lower it.** It is cheap (elevations already
  exist; one project setting; one optional per-asset override) and it answers a real question for
  the minority of systems in genuinely hilly terrain, but it is smaller than "the camel" framing
  suggests for the median system in this suite's own footprint — the C-factor and demand-
  allocation uncertainty already in any hydraulic model is the dominant source of length-adjacent
  error, by roughly two orders of magnitude, not this. Tom's own gnat-vs-camel comparison (bigger
  than grid-to-ground) is quantitatively correct even so: grid-to-ground at this suite's stated
  300 km scope is 206 ppm (CLAUDE.md, `scope-of-service-harness.js`), a further order of magnitude
  below even a 5% grade's slope-distance error. Both are small; the camel is still bigger than the
  gnat.

### 2026-09-15 — not a new row, a ranking note on Task 674's follow-on

Asked for a ruling on where Task 674's typed coordinates land in the popup and tables. My answer,
in full: journal, 2026-09-15 entry. The one thing worth a wish-list line rather than only a journal
line: **reorderable/user-defined table columns** would resolve the popup-order tension Tom named
himself (identity fields vs. design fields, wanting both near the top for different tasks) better
than any fixed order can, at the scale I care about. Not a new want — Tom's own Task 674 block
already names it as foreseen ("we know that we are headed toward customizable table columns"), so
per this file's own rule a known-but-unbuilt item is not a miss. Ranking it low deliberately: it is
a real want but a multi-week UI investment, and the fixed-order Option 1 already gets 90% of the
value for the submittal-review workflow I actually care about. Do not build this before it is asked
for on its own.

— Sue

### 2026-09-26 — not a want, a ruling request: symbology default decimals, answered

Not a row I found — Tom's own `dev/settings-symbology-defaults.csv`, asked to review. Full
reasoning and citations: journal, 2026-09-26 entry. Short form: **most of the table is fine; the
real defect the review surfaced is architectural, not a wrong number** — `labelSettings.decimals`
is one flat number per FIELD (`js/looped-network.js:5144-5175`), not keyed to the UNIT a reader
picks, and the shipped code's own comment on gradient (5117-5119, "2 decimals is useless as a
ratio... 4 covers both") is the suite's own proof this already bites: gradient ships at 4 decimals
today ONLY to survive a reader switching to the rare 'grade' unit, over-displaying its own default
gradePercent reading in the process. **Recommend: key decimals to the unit NAME, same as every
other unit-facing table already does** (`unitFactor()`/`resultUnit()` already carry it everywhere
needed) — this removes the gradient compromise entirely and answers Tom's "should decimals derive
from the chosen unit" question with the suite's own code as the evidence, not my opinion alone.
**Two flags, not corrections:** "Number of services" has no decimals control to set at all
(OBSERVED, printed as a bare `String()`) — likely copy-pasted from the row above; and Bulk/Wall
coefficient rows describe map-label fields that do not exist yet (Properties-popup only today), so
ruling on their decimals is really a small new-feature decision, not a reconciliation. **One
correction I'd stand behind:** Elevation/Total head/Pressure at 3 decimals in SI (metres) contradicts
this suite's own DEM-ingestion comment ("more digits [are] false precision" past the raster's 0.1 m
quantum) and SI pressure's actual default unit is metres of water, not kPa — Tom's own "kPa at 3
decimals would be absurd" already names the failure mode, it is just arriving via a different unit
than he pictured. **Size: small** — a decimals-per-unit lookup table and a rendering-site change,
no new solve, no new field (apart from the two coefficient rows, which are genuinely new). **Rank:
low-medium** — real and cheap, but it is a display-precision polish, not a capability a master plan
or CIP decision would ever turn on; I would not push it ahead of anything already ranked above it in
this file.

— Sue

### 2026-09-28 — Fire flow design-check scope: Selected locations, not just off/nodes/all

Rank: low-medium, offered because Tom asked directly, not because I went looking for it. Change
the `design` selector (`js/looped-network.js:54002-54008`) from off/nodes/all to None/All/Selected,
where Selected names a specific junction/pipe set for the downstream pressure-and-velocity impact
check — the same "named set, chosen before the run" shape `scope` already uses for the fire-flow
test points themselves (`js/looped-network.js:53976-53980`). Costs nothing computationally
(`lpn_ff_design_tip`, `lib/lang.ec.en.php:3903`: "costs no extra calculation" — the solve already
produces every value, `design` only controls what's reported). The `nodes` option it replaces is
already redundant: `minPressure`/`maxVelocity` default to 0/Infinity when left blank
(`js/looped-network.js:54540-54541`), so a user can already silence velocity under `all` without
`nodes` existing. Full reasoning and the one WaterGEMS citation I could find (selection-set-scoped
TEST points, globally-applied thresholds, no documented narrower IMPACT scope) in journal
2026-09-28. Does not duplicate Task 724 (every-junction sweep) or 725 (merged table) — this is a
third axis, which locations the impact check reports on.


<!-- 2026-09-30, Task 721, filed by the orchestrator from the seat's own text -->
Add, ranked below the existing items (I have not re-read my full existing wishlist ranking in this
session; inserting this as a new item near the bottom on the strength of "would not change my year" —
see reasoning above):

- **Named, reusable alternative categories for `lpn_` scenarios (Physical / Demand / Topology), closer
  to WaterGEMS's alternative model**, rather than the current flat per-property override diff. SPECULATION,
  my own inference from reading `js/looped-network.js:4578-4842` against the CITED WaterGEMS
  documentation above. I rank this modest — the current flat-override model is simpler to explain
  (matches Tom's own "ironclad rule" framing) and most of my own systems carry well under a dozen
  scenarios per model, so the reuse problem a named-category model solves is real but not large at
  EngCalcs' current scale. I would not push hard for this; it is a "would notice eventually" item, not
  a "notice this week" item.
- **Explicit note for the record: do not build a live Google Sheets sync connector for scenario data.**
  This is not a new priority so much as a recommendation against a considered option — see the journal
  entry above for the full reasoning (topology doesn't fit a spreadsheet's row model, sync-direction
  conflict handling is undesigned, it breaks the "nothing fetched from a third party at runtime" claim
  in `dev/dependency-management.md`, and utility IT/public-records posture toward infrastructure data in
  an external consumer cloud service is a real but unverified risk). If Sheets-shaped data exchange is
  wanted, I would rank a one-way CSV/Sheets *export/import* of the tabular scenario inputs (demands,
  pipe-replacement lists) above a two-way live sync, for the same reason EngCalcs already treats every
  other file exchange as explicit, reported, and user-triggered rather than ambient.

### 2026-10-08 -- Stage 6 manager, my order (SPECULATION on use; CITED on Bentley's command lists, see journal)

1. Scenario manager first, as the existing scenario-by-category table made writable: new child, rename, delete (with the refusal), make current, parent visible, click a cell to assign an alternative. Ship before the alternative manager.
2. A saved, named set of scenarios to compare (Bentley's batch-run list is stored with the model). At 30 scenarios, "solve all" is the wrong default. Small.
3. "Only what is local in this alternative" filter in the alternative editor. At 2,000 nodes the full-element checkbox table is unusable; our Overrides only filter is already most of it.
4. Merge and reparent last. I found no Bentley merge; this is ours and the least-evidenced.
Disagreement with the roadmap order: none known. I ranked Active Topology (Task 781) high because a CIP is a set of projects that turn assets on, one alternative each.

### 2026-10-11 — new small row: optional "Ground elevation" on a tank, with "Pressure at ground"

Ranked low-middle, below the built rows; from Tom's question, not my own find. (1) Tip/label fix first, near free. (2) Non-hydraulic Ground elevation property (project-stored, never written to .inp) plus Pressure at ground = head - ground; small-medium; adds a second elevation to explain. Citation: journal 2026-10-11; Bentley "Elevation" = ground at tanks, "Elevation (Base)" = tank base. Volume-curve route judged not a fix. Would not change a master-plan decision (plans list HWL and base); it removes a misreading.

### 2026-10-12 — from the scenario consistency review, in my order (sizes are guesses, SPECULATION; evidence in journal 2026-10-12)

1. **One honest Delete scenario confirm for both doors** (the menu and the manager): it names what is
   removed and what stays. Today the confirm promises to delete overrides that survive the delete.
   Small. First, because it is the one place the page states something false about the data.
2. **Reparent carries the scenario's own unshared alternatives to the new parent's choices**, so that
   "what it inherits follows the new parent" becomes true. Small to medium. This reverses my own
   2026-10-05 line ranking re-parenting low. That ranking was about building the gesture; the gesture
   now exists and its words are wrong.
3. **Lazy Copy scenario with one "Share edits" tick box** in place of eager `_copy_for_` snapshots.
   Medium.
4. **Rename carries along the scenario's own alternatives that still bear its old name.** Small.
5. **Operational alternative (controls and rules per scenario).** Large. From my seat this is the
   biggest gap for system planning, and it is not this branch. I rank it below 1 to 4 only because
   those are defects in something already shipped on the branch.
Correction to my 2026-10-08 row 4: Bentley DOES have Merge Alternative (35003.html). Our merge is the
restricted form of a Bentley command, not an invention.

- **2026-10-19, fire flow, criticality and demand scaling over an EPS** (rank: with Task 578). Fire flow EPS in two stages, not one: (1) hour picker plus "hour of minimum pressure" auto-pick (Bentley EPS Fire Flow tool shape); (2) a single named fire, flow x duration, inside the EPS, reporting tank low level and minimum pressure. Do NOT sweep-with-duration. Criticality over EPS: per-outage min pressure over run, hours below limit, unserved volume, tank emptied time; and outage by valve segment before it by pipe. Demand scaling over EPS: lowest priority, no cited demand.

### 2026-10-21 — from Tom's "Ask your AI agent" box (journal, same date; sizes are guesses, SPECULATION)

I want the safeguards before the box, in this order. Ranked low against the roadmap's order: none of this is queued, and I would not build any of it before the scenario manager.
1. **Preview and diff before an agent write** (old, new, count, extremes). Medium. Without it I refuse the box.
2. **A change record that lives in the project file**: what, when, by agent, the operation list, scenario touched. Medium. This, not the chat, is what a reviewer can accept. CITED prior art for the clone-not-mutate pattern: Eurecat EPANET MCP server (search summary, secondary).
3. **Agent writes only through the existing `setProp` seam and its validation**, and Base writes need their own confirm. Small if the seam is already the only door (OBSERVED in scenario-alternatives.md); but Tom must rule on the "no third elevation door" line.
4. **Model QA lint as a read-only question**: orphans, zero-demand dead ends, C range, elevation versus DEM, pump shutoff versus static lift. Small to medium. The one item here that would change my week even without an agent.
5. **An agent action exported as a readable operation list (or WNTR/Python script)**, so it can be replayed in another tool. Small once 2 exists. My interoperability reason, and the thing I would want most if the box ships.
Not wanted: free-form "design for me" requests (examples 4 and 5) as one-click actions. Source for the data-leaving risk: WaterISAC advisory, 2026-06-04 (journal).

## Added 2026-10-23 (pump and valve assemblies, expert levels)

The items under "For my wish list" in `assemblies-2026-10-23.md` (this folder), answering Tom's questions of 2026-10-23. Put to him as the interview "Pump and Valve Assemblies".

- **2026-11-08, transient export of assemblies (rank low; no transient tool in the roadmap).** Export of a Pump+/Valve+ to a transient tool should merge the virtual pipe away (device between the two nodes), not write a short stand-in; HAMMER help says short pipes shrink dt or distort mass (CITED, journal 2026-11-08). Size: small once an export format exists; I would not build it before one is asked for. Rank below the scenario manager.

- **2026-11-14, GIS ID cross-reference as a custom property, not an asset collection (rank low; no new task).** If anyone wants the model tied to a register, a text custom property holding GIS ID(s) per element (Task 636 shipped) is the shape Bentley's GIS-ID field has (CITED, journal 2026-11-14), and it costs no sync machinery in this suite. A built-in asset collection per element would need a sync owner this suite does not have. I would not build either before the scenario manager.

- Outage duration (hours) in the criticality dialog, tank drawdown reported as "hours until first tank empties" per pipe (module already has emptyAt over a run). Size: small, data exists. Rank: high. Basis: PMC10394753 uses fixed durations; SPECULATION that utilities want it.
- Report "lost supply" as its own column rather than a tier (audit Remains item). Rank mid.


## 2026-12-22 additions (fire flow exclusions; criticality outage default)
- (low-mid) Fire flow report block: print the pass count both ways (strict, with baseline failures counted; and with them excluded) plus the list of excluded junctions/pipes and the limit. Size: small. Reason: a reviewer must be able to reproduce the strict figure. SPECULATION.
- (low) Criticality: outage duration default stays visible in the printed report; consider per-run default blank/none or by pipe diameter. SPECULATION.

## 2026-12-29 additions
- (low) Criticality: a separate "Worst of several start times" study, labelled as its own study, never the default (runs multiply by the number of starts). SPECULATION.
- (low) Fire flow: move the solve count out of the table into a footer line. SPECULATION.
