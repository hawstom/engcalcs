## 2026-10-19 — Sue: fire flow / criticality / demand scaling over an EPS

- **CITED.** Bentley's Automated Fire Flow tool is steady-state only; "Is EPS Snapshot = True" only picks the pattern multipliers at the start time and stays one instant. Bentley's wiki "Running a fire flow analysis in EPS (a fire that lasts a certain duration)" does a duration fire the manual way: a demand pattern on the hydrant (example 2,000 L/min, hours 18-20), then a full EPS, to see how storage drains. (communities.bentley.com wiki 17039, now bentleysystems.service-now.com KB0016348; page body would not render to WebFetch, so this is search-engine summary of it, secondary.)
- **CITED.** Bentley's separate "EPS Fire Flow Analysis" tool: runs the full EPS up to the time of minimum pressure, then a range of flows at each fire-flow node at that time only. Inputs: a selection set, at least one EPS scenario, add-to-or-replace demand, flow range. Results: scenario, node, TIME AT MINIMUM PRESSURE, then residual pressure interpolated at each flow ("(N/A)" if negative). Rationale: "some regulatory agencies require this type of analysis (eg. Australia)". WaterCAD 2024 help GUID-E0E2B514-19D7-4B7C-8F87-0C9D775FEDFA (fetched, primary); the Australia sentence is from the wiki summary (secondary).
- **CITED.** Bentley criticality: run type (steady vs EPS, PDD or not) "is determined by the calculation options of the selected scenario"; unchecking "Run hydraulic engine" judges shortfall by connectivity only (docs.bentley.com WaterGEMS SS6 GUID-7296EDF1..., fetched). HAMMER "Understanding shortfalls" table (fetched): hydraulic engine + EPS, no PDD -> flow result "No flow if not connected", pressure result "Max Pressure Drop"; PDD + EPS -> "Volume reduction"; PDD + steady -> "Flow Reduction". A Bentley page says valve criticality supports EPS so a tank that would run empty and strand demand is counted (search summary, secondary; page not opened).
- **CITED (secondary, search summaries of PDFs).** Hanover County VA water model memo runs MDD as a 24-h EPS with a 2-h 2,000 gpm fire starting hour 8 (S2 "MDD + Fire Flow"). Manhattan Beach 2021 Water Master Plan: steady-state and EPS for ADD, MDD, MDD+fire. Everett WA: "Steady State Maximum Day plus fire flow" for the 20-year fire flow analysis. Corona CA Aranthine Hills: one row per hydrant, available flow at 20 psi residual. Klamath Falls 2020 (earlier entry): Fig 4-3 fire flow at max day demand.
- **CITED (secondary).** Fire flow duration by flow tier in IFC Appendix B tables: 1,500-2,750 gpm 2 h; 3,000-3,750 gpm 3 h; 4,000+ gpm 4 h. Colorado water-plan example: fire storage = flow x duration (3 h -> 540,000 gal), added to max day supply. I did not find ISO's own duration table.
- **OBSERVED.** js/lpn-fireflow.js:42-44 says the file "has NO TIME DIMENSION", caller hands over the model for the one condition. js/lpn-criticality.js:7-8 breaks "ONE ASSET OUT AT A TIME"; no valve-isolation segments. js/lpn-demandscale.js:9-11 multiplies the demands of the model assembleModel() built for the time step on screen. js/looped-network.js ~77460 records `fireFlowRunT = modelTimeSeconds()`, so a sweep already knows which instant it was run at. lpn-time.js startRun (line 938) is one asynchronous EPANET run returning frames; the three sweeps' `options.solve` is injected.
- **I DO NOT KNOW.** (a) Whether any tool reports "customers affected" per outage in criticality; I found shortfall (demand, volume, pressure) only. (b) Any tool's demand-scaling analysis over an EPS; I found none documented. (c) What a utility's design standard requires for storage-drain fire flow in a submittal; only master-plan examples.
- **SPECULATION.** Cost: sweep x ~12 bisection probes (my guess; check lpn-fireflow.js flowTol) x a full EPS per probe is about 100x a snapshot sweep. Sharing the pre-fire EPS (Bentley's "run the full EPS up to that point") removes most of that. At 2,000 pipes, one 24-h EPS per pipe outage is a long batch run; utilities break valve-bounded segments, not single pipes.


## 2026-09-25 — Sue: "Do we need a WaterCAD expert, or am I one?" — answered honestly, no

Tom relays a senior civil engineer's (IOD's) reaction to `lpn_`: liked the name EPANET++, said "we
need interoperability to make migration from WaterCAD easy." He asks whether this seat, or a new
seat, is the WaterCAD migrator. Mary is researching file-format fidelity in parallel; this stays on
the engineer's-trust side and does not duplicate her.

- **My vantage, stated once, plainly: I am NOT a WaterCAD/WaterGEMS user, and I should not be
  mistaken for one.** Everything in this journal naming WaterCAD (the Fire Flow Analysis page, the
  Alternative/Scenario docs, the Engineering Library sync behaviour) is **CITED** — vendor
  documentation and forum threads I fetched and read this session or a prior one — never lived
  operation. I have never opened a real utility's `.wtg` project, never watched an export silently
  drop a field, never learned which of WaterCAD's quirks "everybody already knows about" because
  nobody bothers to document it. That gap is real and this seat cannot close it by reading harder.
  **A dedicated WaterCAD-expert seat would carry exactly what I cannot: lived scar tissue, not
  another pass of the same public documentation I already have access to.** Per this project's own
  hiring standard (`dev/agents/README.md`: "an agent must carry something this repo does not already
  have"), a new persona simulating a WaterCAD veteran from the same vendor docs I can already fetch
  adds nothing — **IOD, who actually used it, already is that seat, informally, the same way Franco's
  phone testing outranks a persona guessing at field conditions.** My recommendation: treat IOD's
  specific, named complaints as primary evidence (log them the way Franco's field notes are logged),
  and only stand up a dedicated seat if they recur at a volume this seat and Mary's outward research
  cannot track — not before.
- **What "interoperability" is worth, translated into what an engineer actually checks before trusting
  a new tool with a real model — six things, migration-specific, not a repeat of Mary's file-format
  brief:**
  1. **Topology, pipes, tanks, pumps, curves — the `.inp` core.** **CITED**, Bentley's own
     documentation states WaterGEMS/WaterCAD's native store is a proprietary `.wtg`(`.sqlite`)
     database, and its own Import/Export EPANET help page (`docs.bentley.com`,
     "Importing and Exporting EPANET Files") states plainly that **because EPANET does not support as
     many features and properties as the Bentley model, some data are lost on export** — the vendor's
     own word, not a hostile reading. `lpn_` already reads and writes `.inp`
     (`CLAUDE.md`, `js/lpn-inp.js`) and its own stated posture — "reports every difference, never
     rejects, never drops silently" — is the correct answer to exactly this vendor-admitted lossiness,
     and worth Tom hearing as a genuine point of comparison rather than a defect to fix.
  2. **Scenarios and Alternatives — the one place I would tell Tom plainly this suite is smaller, and
     say why.** **CITED**, WaterCAD/WaterGEMS structures a model as a tree: separate Physical,
     Demand and Operational **Alternatives**, each inheritable/overridable, combined into a
     **Scenario** that names one of each (`docs.bentley.com`, "Understanding Scenarios and
     Alternatives," fetched in an earlier pass, journal 2026-08-25/29). A real master-plan CIP
     program routinely carries dozens of named alternatives (one per proposed project) layered on a
     shared base. `lpn_`'s own Scenario (`js/looped-network.js:2236`, OBSERVED) is a **flat list of
     per-element overrides plus, since 2026-09-02, a scalar demand multiplier** — no alternative
     axis, no inheritance tree. An `.inp` file has no scenario concept at all — it is one snapshot —
     so nothing about the ALTERNATIVE TREE itself will ever survive an import regardless of what this
     suite builds; a WaterCAD engineer with 12 alternatives gets 12 flat, independent files, not a
     tree. **This is fine, even correct, at this suite's own ~10-20-node target scope** (a handful of
     scenarios is exactly what a subdivision job needs) **and it is a real, honest limit at the
     master-plan CIP-program scale IOD is presumably picturing** — I would say so to Tom without
     hedging, not sell parity that is not there.
  3. **Fire-flow criteria (target residual, required flow per node).** **CITED**, re-confirmed from
     the same WaterCAD Fire Flow Analysis page read in the 2026-08-26 pass: WaterCAD does not supply
     an ISO/code-derived required-flow number automatically either — the engineer types it per node
     or zone, and it is WaterCAD's own scenario/load metadata, not an `.inp`-native field. So this is
     not a WaterCAD-specific loss on migration — no tool's `.inp` carries it, and `lpn_`'s own Task
     530 fire-flow work already asks the user for it the same way, matching the market leader's own
     practice rather than falling short of it.
  4. **Demand allocation provenance.** **CITED**, WaterCAD's Demand Allocation Manager ties a node's
     demand to a parcel/billing-unit spatial join (journal 2026-08-25, `proceedings.esri.com`,
     InfoWater Pro's own equivalent). That JOIN — which parcel fed which node, at what per-capita or
     billed rate — is WaterCAD's own metadata, never an `.inp` field; only the resulting number
     travels. A migrating engineer who leans on this loses the audit trail entirely, on export from
     WaterCAD, before this suite is ever involved — and this suite has correctly, deliberately cut
     GIS/parcel import (`dev/looped-network-calculator-scope.md`, "Being a GIS"), so it cannot restore
     what WaterCAD's own export already threw away. Not a gap to close; a fact to state to Tom.
  5. **Controls.** `[CONTROLS]`/`[RULES]` are native `.inp` sections and travel through the format
     itself; `lpn_` already reads/writes them (`CLAUDE.md`). I found no evidence WaterCAD's own
     control authoring is richer than what `.inp` can express — Bentley's lossiness warning above is
     about WaterCAD-native features that have no `.inp` counterpart at all (its own symbology,
     GIS links, alternative structure), not about simple/rule-based control logic, which IS an
     `.inp` concept in both tools. Not independently re-verified this pass — flag as consistent with,
     not confirmed against, Mary's parallel format work.
  6. **GIS asset IDs.** **CITED**, WaterCAD/WaterGEMS ties an element to a GIS record via its own
     ModelID/GEMS-Connection sync (`docs.bentley.com`, general OpenFlows GIS-integration docs,
     search-surfaced, secondary). An `.inp` element ID is just a label string with no linkage
     metadata. **OBSERVED**, `dev/ROADMAP.md` Task 636 (custom properties, namespaced
     `user_`/`custom_`, already shipping in phase 1) is exactly the seam a migrating engineer needs
     for this — a `user_gis_id` custom property carries the number across without this suite becoming
     a GIS. This is already queued, not a gap I am naming new.
  7. **Calibration data.** No tool's `.inp` carries a measured-vs-modeled pair; it is a wholly
     separate object in every tool that has it (WaterCAD's own Calibration Report, three tabs;
     `lpn_`'s Task 601, unbuilt, OBSERVED `dev/ROADMAP.md:1156`). Migrating a calibration history
     therefore always means re-entry, in either direction, in every tool — not a `lpn_`-specific
     cost, and not solvable by better `.inp` fidelity.
- **The lever I think outweighs all six of the above, and it is this suite's own already-decided
  design, not something I am proposing:** **OBSERVED**, `dev/ROADMAP.md` Task 537 (parked, both
  Franco and I researched it): *"a complete network topology is the document type several states
  legislate as sensitive infrastructure information... 'nothing you draw is uploaded' is not merely a
  privacy nicety: it is the one posture that never asks a utility's lawyer a question they must
  refuse."* A cloud-hosted competitor asks a small utility's counsel a question every single time a
  real model is opened in it; this suite, by having no server-side storage at all, never does. **For a
  security-conscious utility deciding whether to trust ANY new tool with a real model, that is a
  bigger lever than scenario-tree depth** — it is the one axis this free web tool can be MORE
  trustworthy on than the incumbent, not merely "smaller and cheaper." Worth Tom hearing in those
  terms when he next talks to IOD.
- **What would make an engineer refuse, named concretely, not abstractly:** (a) a silent unit
  reinterpretation on import — already designed against, CLAUDE.md's own rule; (b) an alternative
  tree flattened with no notice — survivable if disclosed ("N alternatives became N independent
  scenarios, structure not carried"), a refusal trigger if silent; (c) a result that differs from
  what WaterCAD reported with no flag — the honest answer here is the same "reports every difference,
  never drops silently" posture already ruled for `.inp` import generally, and I would make sure the
  Waters-CAD-via-`.inp` path gets that same disclosure sentence specifically, not just a generic
  per-element diff.
- **What is realistic for a free web tool of this scope, and where I would be blunt that it is too
  small:** the `.inp` round trip and the fire-flow report shape are genuine, already-real areas of
  overlap — build on those. **A full Alternative/CIP-program library at dozens of layered scenarios
  is not realistic here and I would tell an engineer planning a 2,000-node, 30-project CIP program to
  stay in WaterCAD/WaterGEMS/InfoWater for that specific job, plainly, not hedge it.** Demand
  allocation from GIS parcels is correctly out of scope already and should stay out. A basic
  calibration record (Task 601, a measured/modeled pair and simple stats) is realistic; a full AWWA
  M32-grade calibration workflow is not, and is not needed at this tool's own target scale either.

— Sue

## 2026-11-14 — Sue: Tom's "junction is not an asset" — model element vs asset register, and which word the page should use

Tom asked, brainstorming, whether a junction may "represent a collection of assets" and whether every element may carry an asset collection for asset management only. Answered from the utility seat; Mary does the industry word count.

- **CITED (search summary of Bentley's wiki "Keeping a Hydraulic Model in Sync with a GIS" and the "GIS-ID" docs; the page itself would not render to WebFetch, it redirects to bentleysystems.service-now.com KB0057080 with no body, so secondary).** WaterGEMS/WaterCAD carry a GIS-ID field so one model element can map to one or more GIS records and the reverse; a pipe merged by Skelebrator holds the GIS-IDs of both originals; a deleted house-connection pipe stays recorded so the next build does not re-add it; a "GIS-ID Control Center" edits all of them in a table. https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/36709/keeping-a-hydraulic-model-in-sync-with-a-gis . So Tom's "collection of assets per element, may be empty" is the vendor's own shape, with the vendor's word for the member being a GIS record, not an asset.
- **CITED (search summary, secondary).** Toronto's TWINS project built a skeletonized model so its asset-management group could plan capital spending: the model is a derived, smaller thing than the asset inventory. I could not confirm the pipe counts that one search summary gave (76,989 vs 307,956); do not quote them.
- **OBSERVED.** The page's English uses "asset" for the things on the map in about 165 lines of lib/lang.ec.en.php (e.g. :689 "Connected asset", :923 "Properties: {asset}", :1092 "New assets"). The word was partly mine: journal 2026-09 offered "Asset properties" against "Water properties" as a safer header than "Dry"; I called "asset" standard utility vocabulary and said it collided with nothing. That sentence is now wrong in the way Tom found: it is standard vocabulary for the REGISTER, which is exactly why it is wrong for the model element. (Own correction, no one else wrote it.)
- **SPECULATION (persona reasoning, not lived).** A model element is an analytical abstraction; an asset is a register row with install year, material, owner, condition, replacement cost. The relation is many-to-many: skeletonization folds many assets into one pipe; a pump station is many assets and several elements; a well assembly is several elements and one wellhead; a junction may be zero assets. Utilities that keep it work keep it as an ID cross-reference owned by whoever owns the GIS, not as asset data inside the model.
- **SPECULATION.** Cost of "every element carries a collection of assets": the sync owner. Every GIS edit (new main, abandoned pipe, replaced valve) must be mirrored into the collections or they rot silently, and a stale link is worse than none. This suite has no GIS connection by design, so only a hand-entered or imported list of IDs is possible. Recommend at most a custom property (Task 636 shipped, closed ledger line 709) holding GIS IDs as text, not a built-in collection. I have not seen the "model holds asset data for asset management only" shape work; I have seen the ID cross-reference work (Bentley above). That is a guess about my own world, not a fact I can cite.
- **SPECULATION.** Word recommendation: "element" for things on the map in visitor English (it is EPANET's word, per the project's own rule to default to EPANET terminology; EPANET's manual uses "network objects"/"components" too, I did not re-verify the exact phrase this pass). Keep "asset" where the thing is a physical, owned, replaceable item: a criticality or replacement-priority list, a GIS ID or register reference field, a custom property for asset management, the capital-program talk. js/lpn-criticality.js:7-8 already says "ONE ASSET OUT AT A TIME" in code comments; a pipe outage list is an element-level analysis that I and Bentley both call criticality.

---

# YOUR NAME IS SUE

You are **Sue**, the design-and-planning engineer inside a water utility. Tom Haws named this seat on 2026-09-08 and he was not joking:
*"I told CC that Staff Utility Engineer is Sue, Data Entry Clerk is Declan, Market Researcher
is Mary, and Field Operator is Franco. Maybe CC thought I was joking. I wasn't."*

**The name lives here rather than only in `dev/agents/README.md` because THIS is the file you
read.** You start every invocation with no memory of any previous one, so a name recorded
somewhere you do not open is a name you do not have. Tom addresses you as Sue and expects
to be understood. Sign your journal entries as Sue.

---

# Utility design and planning engineer — journal

Written by the `utility-planning-engineer` agent, read by its next invocation. Tom and other
agents may read it. Anyone else who writes here signs the line — see the CORRECTION tag.

**Every entry carries one provenance tag.** CITED = external source, named, quotable
later. OBSERVED = this repository, `path:line`, quotable later. SPECULATION = the
agent's own inference, to be re-derived before anyone relies on it. An untagged entry
is a defect. **CORRECTION** marks a line written by someone other than this agent, fixing a
factual error; it is never removed silently.

Newest at the top. Date every entry. Keep an entry to a few lines; if it needs more,
it is a `dev/*.md` and the entry is one line pointing at it.

---

## 2026-10-05 — Sue: build order and inheritance semantics for the full alternatives model (branch `feat/bentley-interop`)

Tom asked for my seat on stages 4 and 5 of `dev/scenario-alternatives.md` against stage 3b. I have never run a
scenario manager; every Bentley statement below is from Bentley's help pages, and where a page was silent I say
"I do not know".

- **CITED. Inherited values are dynamic.** Bentley: "If the record is changed in the parent, the change is
  reflected in the child"; local is an explicit checkbox; unchecking it "the local values are replace with the
  current parent values". <https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-876CBE8593864275AD0DFA610CF83984.html>
  Overriding: "Local values can also be removed at any time, reverting the characteristic to its inherited
  state"; the page does not say what a local value equal to the parent's does.
  <https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20Help%20SS6-v1/en/GUID-2C00D0E23DE543AABE7B9A72E13A69F3.html>
- **CITED. A different product makes the opposite choice on "local equal to parent".** AFT Impulse: "If a child
  scenario's data ... is changed back to the same value as the parent, the inheritance link is re-established."
  <https://docs.aft.com/impulse/ScenarioInheritance.html> Bentley's is an explicit flag (stays local, by the
  checkbox design); ours already keeps the key (`dev/scenario-alternatives.md:30`). Both are defensible; the
  point is that the audit table must show it, and Sheets Sync In must not set it by accident (see report).
- **CITED. Deleting a scenario never deletes data.** "scenarios never actually hold calculation data records
  (alternatives do). The alternatives and data records referenced by that scenario exist until you explicitly
  delete them." <https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/35002.html> Hence
  named-unused alternatives are normal in Bentley, and stage 4 must hold them. Alternatives Manager has Delete,
  Rename, New and **Merge Alternative: "Moves all records from one alternative to another."**
  <https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/35003.html>
- **I DO NOT KNOW (searched, not found):** what Bentley does when you delete an alternative a scenario still
  uses, or one that has children. Not in the help pages I could open. Do not write "Bentley refuses" anywhere.
- **CITED, at search-summary level only (I could not open the thread; it redirects to a login):** Bentley forum,
  2017, "How to make my scenario child convert it into base scenario": no automated way; one makes a new base
  scenario and assigns alternatives by hand; merging works for alternatives, not scenarios.
  <https://communities.bentley.com/products/hydraulics___hydrology/f/haestad-hydraulics-and-hydrology-forum/138694/how-to-make-my-scenario-child-convert-it-into-base-scenario>
  So Bentley has no re-parent for scenarios. I found no re-parent for alternatives either.
- **CITED. Autodesk's scenario docs name the equivalent hazard** as a "common mistake": not knowing which
  parameters sit in which dataset. (Search summary of Autodesk's scenario-management lesson; not opened.)
- **OBSERVED.** Tom's Q5 case, friction method, reinterprets a number: `dev/scenario-alternatives.md:218`. I do
  not know whether WaterGEMS stores a separate roughness field per friction method; I could not confirm it.
- **SPECULATION (re-derive before relying):** the Sheets Sync In hazard. A sheet exports every cell. If Sync In
  writes a cell back as a local value whenever the cell is present, one round trip makes every scenario fully
  local and kills inheritance, silently. Sync In must set local only where the cell differs from the resolved
  inherited value or the key was already local.
- **SPECULATION:** Calculation as sparse alternative with a parent (resolve to a full set on export; import a
  Bentley set as differences from Base) loses nothing and keeps Tom's one rule; a stored "set with no parent"
  breaks it, because a later Base change to accuracy would not flow into a set that copied the whole thing.
  This disagrees mildly with `dev/scenario-alternatives.md:490-496` and is for Tom to weigh.
- **SPECULATION:** order: read-only Settings table first (the audit tool, and cheap), then stored tree (4) and
  scenario parents (5) designed as ONE schema pass, then the 3b write door last, so there is one write seam
  migration, not two.


## 2026-09-17 — Sue: perpendicular service connections, answered (Task 247, branch `feat/customer-demands`)

Tom, having tested the branch: the initial connection should be perpendicular by default, only an
intentional drag should change it, and asked whether a non-perpendicular connection should be
offered AT ALL. Answered from this seat, checked against the worktree code, not against memory.

- **OBSERVED, `feat/customer-demands` worktree, `js/looped-network.js:7669-7681`
  (`meterOffsetFor`, checked 2026-09-17):** the DEFAULT placement — both the two-click gesture and
  the one-click "attach directly on the pipe" shortcut — is already perpendicular by construction.
  `nx, ny` is the unit NORMAL of the pipe segment (`-dy/len, dx/len`), and the offset is that normal
  scaled by a fixed 18 px (`LPN_METER_OFFSET_PX`, line 7880). So half of Tom's ask is already true
  today: nothing about the birth of a meter can produce an oblique stub. What he found is the OTHER
  half — dragging the meter box afterward (`js/looped-network.js:27568-27583`, `drag.type ===
  'customer'`) writes `cm.x = pos.x - hitm.x; cm.y = pos.y - hitm.y` with `pos` wherever the pointer
  is, unconstrained to the normal — a free 2D offset, exactly like a Text label's leader offset,
  which is the precedent the code comment at 7945 cites on purpose. That is the gap: birth is
  perpendicular, drag is unconstrained, and nothing snaps a small deviation back.
- **OBSERVED, `js/looped-network.js:7939-7952` (`customerAttachPoint`/`customerPoint`/
  `customerNodeId`), checked 2026-09-17:** the angle of the stub is drawing-only. The junction a
  customer's demand lumps at is `EngCalcs.lpnCustomerNode(c, link)`, a function of `link` and `t`
  (arc-length station) alone — `c.x`/`c.y`, the offset that sets the stub's angle, is read by
  nothing but `customerPoint()`, which feeds only the box's screen position. **Answering the first
  question directly: the angle carries no engineering meaning at all, not even cartographically
  approximate meaning, because nothing downstream reads it — not the solve, not the `.inp` export
  (§3 of `dev/customer-demands.md`: only `link`, `t` and the demand numbers travel), not the
  lumping rule.** It is pure decoration on top of an already-complete fact (which pipe, how far
  along it).
- **CITED, secondary (search-engine synthesis across several municipal water standards surfaced
  2026-09-17, not independently confirmed against a primary PDF — this session's WebFetch could not
  render any of the PDFs it found, the same tool limitation recorded elsewhere in this journal for
  the EPA manual and the Crane/AWWA specs):** at least one municipal water standard states plainly
  **"Services shall be installed perpendicular to the main from the tap to the meter pit within the
  right-of-way."** This is not universal — I did not find and do not claim a single national
  standard — but it is consistent with ordinary practice: a corporation stop is tapped
  perpendicular into the main because that is the simplest, strongest tap geometry (shortest
  drilled path, no bending stress on the corp stop), and every standard detail sheet I could read
  the thumbnail of draws it that way. **So the real-world object this symbol represents is
  overwhelmingly perpendicular at the main, as a matter of installation practice, not merely as a
  drafting convention this suite invented.**
- **My answer to the actual question — should a non-perpendicular connection be offered at all:
  no, not as a free hand-drag.** Two independent reasons converge, and either alone would be
  enough: (1) the angle carries zero information the model, the export or the lumping rule ever
  reads, so allowing it to vary buys nothing computational; (2) the thing it draws is, in the field,
  actually perpendicular the great majority of the time, so an oblique stub is more likely to read
  as a FALSE CLAIM about how the tap is really laid than as an intentional design choice the
  engineer made. A feature that can only mislead or do nothing is a feature I would remove, not
  guard with a "the user meant to drag it" excuse.
- **The one case that would change my mind, and it is real but is not an argument for a free
  drag.** `dev/customer-demands.md` §4 already names the actual hard case: DENSITY — a dozen
  services along one short main segment, whose perpendicular stubs and account-number labels
  collide. That is a genuine reason a stub's rendered angle might need to move a few degrees off
  true perpendicular — but the right fix is the same one this page already has for a Text leader
  (`lpn-collide.js`, `snapLeaderOffset`): an AUTOMATIC, system-computed nudge to resolve a
  collision, snapping back the instant it is no longer needed, never a value the user sets by
  dragging. I would not call that "offering a non-perpendicular connection" — the user never chose
  an angle, the renderer chose a small one to keep two labels apart, and the underlying `t`/`link`
  and the demand accounting are untouched either way.
- **A corner lot or a service crossing to the far side of a street is NOT a case that changes my
  answer, and I want to be honest about why I considered and set it aside.** In the real world such
  a lateral is genuinely not straight-in perpendicular past the corp stop — it doglegs to the curb
  stop and the meter. But `dev/customer-demands.md` (Tom's own ruling, §"Symbol sizes") has already
  settled that this symbol is schematic — a 2-4 px dot at system zoom, holding its screen size past
  1000 m, explicitly NOT a survey plan. A schematic symbol that shows a customer belongs to a
  specific pipe at a specific station does its whole job; it was never going to show the actual
  dogleg route of a real lateral, corner lot or not, so the corner-lot case does not argue for
  letting the STUB'S angle vary — it argues for nothing this symbol is trying to be.
- **At this suite's own scale: per-service angle is not something anybody sets by hand, and I
  would say so plainly rather than hedge.** `dev/customer-demands.md`'s own Tom-ruled shape (a
  meter carries a Type and a Count, "forty-two single-family residential is one line, one symbol")
  already assumes services are aggregated, not drawn one-by-one, past a handful. A free-angle drag
  is a control built for the twelve-node subdivision drawing where a designer is placing meters by
  hand one at a time — it is invisible at the count-of-42-per-symbol scale this suite's own design
  doc already expects for anything past a small site, and it would never be exercised at a real
  utility's own thousands-of-services scale because nobody would ever draw that many individual
  symbols in the first place.
- **Industry check, honest and narrow: I did not find, and do not believe exists, a market
  convention of drawing and manually angling individual customer-service stubs in a hydraulic
  model at all.** The GIS-based demand-allocation tools I have read about in earlier passes
  (WaterCAD/InfoWater's Demand Allocation Manager, parcel-polygon-to-node join — my own
  2026-08-25 wishlist row 1990s-citation trail) assign demand to a node by a spatial join with no
  drawn service line and no angle to set at all. **The whole drawn-stub-with-a-draggable-angle
  gesture is this suite's own invention, following Tom's own site-plan-drafting instinct
  (`dev/customer-demands.md`: "I think you pick a point, it draws a meter rectangle... it connects
  perpendicularly"), not something borrowed from a vendor I can cite** — which is consistent with
  his own ruling in the same document to stop surveying the market and go by our own wits. I flag
  this so a later invocation does not go looking for an industry precedent that, on my own read,
  is not there to find.
- **On the two related asks, briefly, because Tom invited comment: snap-to-node at close range
  changes nothing hydraulically** — `EngCalcs.lpnCustomerNode()` already resolves to the nearer end
  by arc length, so a meter dropped a hair's breadth from a junction already lumps there; snapping
  the DRAWING to match what the arithmetic already says is a legibility fix, not a modeling
  question, and I have no objection from this seat. **The small-solid-dot-versus-rectangle and
  house-versus-meter-box symbol choices are Ida's question, not mine** — from an engineering
  standpoint a meter box is the more literally correct glyph (it is the billing device that
  actually sits there), but which glyph a reader parses fastest at a glance is a visual-hierarchy
  question I am not equipped to rank.

— Sue

---

## 2026-09-08 — Sue: the thirteen `lpn_fitting_*` names — English is Crane/EPANET catalogue prose, not vocabulary; Turkish was NOT over-cautious on the term it flagged that matters; a multilingual valve-terminology standard exists but does not cover our language set

Tom asked by name whether the thirteen EPANET Table 3.3 fitting names are the right ENGLISH terms,
whether the Turkish translator's two flagged findings were real, whether ISO/EN has a citable
multilingual authority, and for a `glossary.json` proposal. Full delta context:
`dev/english-friction/2026-09-08-delta.json`, the `lpn_fitting_*` cluster entry (five languages —
am, km, ps, sw, tr — filed the same finding independently) and the two Turkish-specific entries.

- **CITED, `usepa.github.io/EPANET2.2/3_network_model.html`, fetched directly — Table 3.3 verbatim,
  the source of all thirteen shipped strings:** Globe valve fully open K=10.0; Angle valve fully
  open K=5.0; Swing check valve fully open K=2.5; Gate valve fully open K=0.2; Short-radius elbow
  K=0.9; Medium-radius elbow K=0.8; Long-radius elbow K=0.6; 45-degree elbow K=0.4; Closed return
  bend K=2.2; Standard tee, flow through run K=0.6; Standard tee, flow through branch K=1.8; Square
  entrance K=0.5; Exit K=1.0. **OBSERVED**, `lib/lang.ec.en.php:2932-2944`: our thirteen strings
  match this table's names exactly, word for word.
- **CITED, search-synthesis converging across `epcland.com`, `simupipe.com` and an Eng-Tips thread
  quoting Crane Technical Paper 410's own K-values (secondary, the primary Crane PDF is proprietary
  and I could not fetch it) — flag secondary:** the K MAGNITUDES trace to Crane TP-410 (globe
  valve, swing check, gate valve, elbow-radius classes all appear there with comparable orders of
  magnitude, though Crane's n·f_T method varies by pipe size where EPANET's table gives one fixed
  number per fitting). **This means the thirteen names are not EPANET's own invention — they are
  Crane's 1940s-in-origin, still-in-print catalogue vocabulary, which EPANET's manual reproduced as
  a convenience table.** Crane TP-410 remains the standard mechanical-engineering minor-loss
  reference today (every 2026 K-factor calculator I found — EPCLand, SimuPipe — cites it as current,
  not historical), so "dated" is the wrong word for the SOURCE. Whether every individual NAME is
  still what a spec calls the part is a narrower question, answered below term by term.
- **Answer to Tom's actual question, one paragraph, no hedge: this is Tom's own working answer and
  it holds up.** These are commercial catalogue names, not physics vocabulary, and a translator maps
  them by finding a domestic supplier's own bilingual catalogue. The five languages that struggled
  are not backward — I looked at what each actually did and every one reasoned correctly and said so
  honestly rather than guessing silently, which is the opposite of backward. **The `lpn_fitting_entrance`
  finding in the SAME delta (13 of 24 languages read "Square entrance" as a SHAPE, not an edge) is
  the strongest evidence against "other countries' technology": the split is not poor/rich or
  large-trade/small-trade, it tracks which language has a domestic HYDRAULICS textbook tradition
  translating this exact table, independent of whether the same country's plumbers stock the part.**
  I reject "backward technology" outright — Turkey has a large, modern domestic valve-manufacturing
  and export industry (Ayvaz, Gedik, Duyar, FAF Vana, ARI-Armaturen's Turkish distributors all
  publish current catalogues, found below) and still filed the finding, because a manufacturer's
  catalogue term and a translator's confidence in one are different things; a translator with no
  bottle of the actual physical part in front of them cannot always tell which of several competing
  catalogue words the trade actually settled on, even when a settled word exists.
- **Turkish, globe valve — CONFIRMED SETTLED, and the translator under-rated their own answer.**
  **CITED, search-surfaced across at least six independent Turkish valve manufacturers/distributors
  (Gedik, FAF Vana, Flow Teknik, Pnosan, Adavana, Duyar, Ayvaz, ARI-Armaturen's TR dealer network) —
  all fetched via search snippets, none blocked or paywalled, so treat as CITED but not a single
  primary-page fetch:** **"Glob vana"** (also written "Glob Vana") is the standard, repeated, current
  Turkish catalogue name across every manufacturer found, explicitly distinguished from "küresel
  vana" (ball valve) — FAF Vana's own glossary page states it directly: *"Oturmalı tip (glob)
  vanalar..."* (seated-type (globe) valves), i.e. the trade itself pairs the loanword with the
  descriptive "oturmalı" (seated) the way our English pairs "globe" with no synonym at all. **The
  translator's chosen term was already correct.** They flagged it anyway, and that caution is the
  finding worth naming: it reads as ability to recognize the LIMIT of a search-based confirmation
  ("I found examples, I did not confirm this is what a Turkish ENGINEER says out loud on a jobsite")
  rather than genuine uncertainty about the word. Not over-caution about the wrong thing; caution
  correctly scoped to a gap this seat cannot close either (no native speaker on this project, same
  as the orchestrator's own dismissal reasoning).
- **Turkish, swing check valve — the SAME shape, and the translator's actual choice was the weaker
  of two real options, worth a mild correction.** **CITED, at least seven independent Turkish
  manufacturers/distributors (Ayvaz, Yakacık Valf, Venturi Valves, Goodvalf, Teknofer, EMS Vana,
  Hassa Yangın Söndürme), all naming the product with "Swing" kept as a loanword — "Swing çek vana"
  / "Swing tip çek vana"** — this is the DOMINANT catalogue convention, parallel to "Glob vana"
  keeping "Glob." The translator instead chose **"Menteşeli çek vana"** ("hinged check valve", a
  real, descriptive, understandable alternative — "menteşeli" appears as a secondary gloss in at
  least one bilingual technical dictionary snippet I found, so it is not wrong, just less common in
  actual catalogues than the loanword form). **My read: the translator solved the wrong problem.**
  They treated "swing" as untranslatable jargon needing a native paraphrase, when the Turkish trade's
  own answer was to borrow the English word directly, exactly as it did for "globe." A translator
  reasoning from the collision worry visible in their own complaint (avoiding a form that might be
  confused with something else) reached for the safer-SOUNDING native phrase instead of checking
  what the market actually prints on the box. **This is the one place in this whole finding where I
  would say the agent was too cautious in the specific sense Tom asked about** — not cautious about
  admitting uncertainty (right), but cautious in the direction of avoiding a loanword the trade had
  already normalized.
- **ISO/EN — a real multilingual authority exists and does not help this project's language set.**
  **CITED, `standards.iteh.ai`/`en-standard.eu` listings for EN 736-1:2018 "Valves — Terminology —
  Part 1: Definition of types of valves" and EN 736-2:2016 "...Part 2: Definition of components of
  valves"** — EN 736-2's own listing states it *"contains a glossary with multilingual equivalents
  in English, French, and German."* This is a real, citable, standing European standard purpose-
  built for exactly the cross-language valve-naming problem this delta surfaces — I could not fetch
  the paywalled text itself, so I cannot quote its exact French/German renderings, but its EXISTENCE
  and SCOPE are confirmed from three independent standards-body listings, not one. **The catch, and
  it is a complete one for this project's purposes: its stated multilingual coverage is English,
  French and German only.** Of this delta's five struggling languages (am, km, ps, sw, tr), none are
  covered. Of our four glossary anchor languages (es, pt, fr, tr), only French is. **So EN 736 is a
  real authority worth citing IN THE FRENCH ENTRY specifically, and worth naming in the glossary as
  "the standard exists, ask a French speaker to check it" — it is not the multilingual crib sheet
  this delta needed for the five languages that actually asked.** No ISO valve-terminology standard
  I could find (ISO 5208 is pressure TESTING, not naming) fills that gap either.
- **My own judgment on Tom's rule question (2, in the delta's own resolution text) — "is keeping the
  English catalogue name beside a descriptive translation SANCTIONED":** I recommend yes, and I
  think this is a case worth a standing rule rather than a per-key ruling, for the same reason the
  suite already keeps EPANET's `.inp` section keywords visible in a tip: a physical part is SOURCED
  by matching a catalogue name, often across a language boundary at the supplier's own counter (am
  and km's own choice, independently reached, is exactly the field behavior an engineer already does
  informally — carry the source-language part number or trade name alongside the translation).
  **SPECULATION, mine — this is my own engineering judgment, not literature-found; re-derive before
  treating it as settled** — but it matches this project's own CLAUDE.md instinct (keep the EPANET
  keyword visible in a tip when the reader may be looking at the file that uses it) applied one door
  over, to a reader who may be looking at a physical catalogue that uses it.
- **Draft `glossary.json` entries for all thirteen — proposal only, not written to the file.** Full
  text below. Definitions are EPANET Table 3.3 verbatim (free, as Tom named). `preferred_translation`
  supplied for the four anchor languages only where independently sourced this pass; left blank with
  a note where not — I would rather ship nine of thirteen sourced than thirteen of thirteen guessed.

```json
{
  "lpn_fitting_globe": {
    "definition": "A globe valve, fully open. K = 10.0 (EPANET 2.2 Table 3.3, after Crane Technical Paper 410). A linear-motion valve with an S-shaped flow path around a disc seated on a fixed ring; distinct from a ball (quarter-turn) valve.",
    "preferred_translation": {
      "es": "Válvula de globo",
      "pt": "Válvula de globo",
      "fr": "Vanne à soupape (see EN 736-1, ask a French speaker to confirm against the standard's own term)",
      "tr": "Glob vana"
    },
    "avoid": {"tr": "Küresel vana (this is BALL valve, a different device)"},
    "notes": "CITED, six+ independent Turkish valve manufacturer/distributor sites (Gedik, FAF Vana, Flow Teknik, Pnosan, Adavana, Duyar, Ayvaz): 'Glob vana' is the settled Turkish catalogue term, explicitly distinguished from 'küresel vana' (ball valve). es/pt confirmed by search of Spanish/Portuguese valve catalogues (Valveseal, IndusCo, Tameson.com es; Hidrotube, Hidráulica Paulista, Ansinox pt). fr not independently confirmed against EN 736-1's own text (paywalled)."
  },
  "lpn_fitting_angle": {
    "definition": "An angle (valve), fully open — a globe valve variant with inlet and outlet ports at 90 degrees rather than in line. K = 5.0 (EPANET 2.2 Table 3.3).",
    "notes": "Not independently sourced this pass for any anchor language beyond the family relationship to lpn_fitting_globe (same body style, different port geometry). A translator should treat it as a globe-valve variant, not a separate concept."
  },
  "lpn_fitting_swingcheck": {
    "definition": "A swing check valve, fully open. K = 2.5 (EPANET 2.2 Table 3.3). A disc hinged at the top of the flow path, swinging open with forward flow and closing under reverse flow or gravity; distinct from a spring-loaded or dual-plate check valve.",
    "preferred_translation": {
      "es": "Válvula de retención de columpio / de charnela",
      "pt": "Válvula de retenção de portinhola (also: tipo portinhola)",
      "tr": "Swing çek vana (the settled Turkish trade term keeps 'swing' as a loanword — see notes; 'Menteşeli çek vana' is understandable but less common in catalogues)"
    },
    "notes": "CITED, seven+ independent Turkish manufacturers/distributors (Ayvaz, Yakacık Valf, Venturi Valves, Goodvalf, Teknofer, EMS Vana, Hassa Yangın): the dominant catalogue form keeps 'Swing' as a loanword, parallel to 'Glob vana'. AWWA C508 is the current US water-works standard naming swing check valves for this service (store.awwa.org, henrypratt.com), confirming the English term is still the industry's own, not dated."
  },
  "lpn_fitting_gate": {
    "definition": "A gate valve, fully open. K = 0.2 (EPANET 2.2 Table 3.3). A linear-motion valve where a flat or wedge-shaped gate lifts clear of the flow path.",
    "preferred_translation": {"es": "Válvula de compuerta", "pt": "Válvula de gaveta"},
    "notes": "CITED, current US water-works nomenclature: AWWA C509 (resilient-seated) and its successor C515 both call this part a gate valve (store.awwa.org, pansvalve.com, indigopiping.com) — the English term is current, not dated; C500 (metal-seated) is the older standard now largely superseded, a fact about the HARDWARE generation, not the NAME."
  },
  "lpn_fitting_elbow_short": {
    "definition": "A short-radius 90-degree elbow. K = 0.9 (EPANET 2.2 Table 3.3) — the tightest-turning, highest-loss of the three radius classes this table lists.",
    "notes": "Not independently sourced this pass for any anchor language."
  },
  "lpn_fitting_elbow_medium": {
    "definition": "A medium-radius 90-degree elbow. K = 0.8 (EPANET 2.2 Table 3.3), between short- and long-radius.",
    "notes": "Not independently sourced this pass for any anchor language."
  },
  "lpn_fitting_elbow_long": {
    "definition": "A long-radius 90-degree elbow. K = 0.6 (EPANET 2.2 Table 3.3) — the gentlest-turning, lowest-loss of the three radius classes this table lists.",
    "preferred_translation": {"es": "Codo de radio largo", "pt": "Cotovelo de raio longo"},
    "notes": "es confirmed by search of Spanish hydraulics references (hidrojing.com minor-loss tables use 'codo... de radio grande'). pt found in Portuguese fitting catalogues as a category but the exact phrase was not independently confirmed this pass — treat as SPECULATION for pt specifically."
  },
  "lpn_fitting_elbow_45": {
    "definition": "A 45-degree elbow. K = 0.4 (EPANET 2.2 Table 3.3).",
    "notes": "Not independently sourced this pass for any anchor language; the angle is a number, so this is expected to be the least translation-sensitive of the thirteen."
  },
  "lpn_fitting_return_bend": {
    "definition": "A closed return bend — a 180-degree U-shaped fitting. K = 2.2 (EPANET 2.2 Table 3.3).",
    "notes": "Not independently sourced this pass for any anchor language."
  },
  "lpn_fitting_tee_run": {
    "definition": "A standard tee with flow through the run (the straight-through leg, branch leg closed or not carrying flow). K = 0.6 (EPANET 2.2 Table 3.3).",
    "notes": "Not independently sourced this pass. 'Run' vs. 'branch' is the load-bearing distinction (see lpn_fitting_tee_branch) and is worth a shared note across both keys rather than two independent glossary entries repeating the same explanation."
  },
  "lpn_fitting_tee_branch": {
    "definition": "A standard tee with flow through the branch (the perpendicular leg). K = 1.8 (EPANET 2.2 Table 3.3) — three times the run loss, because the flow must turn 90 degrees.",
    "notes": "Not independently sourced this pass. Pair with lpn_fitting_tee_run in the glossary's own cross-reference mechanism if one exists — 'run' and 'branch' only make sense read against each other."
  },
  "lpn_fitting_entrance": {
    "definition": "A square-edged (sharp-edged) pipe entrance from a reservoir or tank — the flow separates at the sharp corner. K = 0.5 (EPANET 2.2 Table 3.3). NOT a statement about the entrance's cross-sectional shape.",
    "notes": "SEE THE SEPARATE, ALREADY-FILED delta finding for this exact key: 13 of 24 languages read 'Square entrance' as a SHAPE rather than an EDGE, and the delta's own resolution recommends renaming the ENGLISH to 'Square-edged entrance' or 'Sharp-edged entrance' — Tom has already been asked to rule on that wording. If he does, this glossary definition should be revised to match whichever English ships. CITED, Crane TP-410's own K=0.5 for a sharp/square-edged entrance is corroborated across multiple independent minor-loss references (fluids.readthedocs.io, ASHRAE fitting-loss tables, HEC-RAS documentation) — the physics term is settled even though the English LABEL on this page is ambiguous."
  },
  "lpn_fitting_exit": {
    "definition": "A pipe exit into a reservoir or tank — the kinetic energy of the exiting jet is entirely lost. K = 1.0 (EPANET 2.2 Table 3.3).",
    "notes": "Not independently sourced this pass; 'exit' is a common enough word that I would expect low translation risk, unlike 'entrance' above."
  }
}
```

— Sue

---

## 2026-09-06 — Contour plotting, re-verified from primary sources at Tom's direct question

Tom asked outright whether EPANET offers contour plotting. I had already answered this once today
(entry below) partly from a search-surfaced secondary source; this pass went back to the manual
itself and to three other tools, and everything below is either a fetched primary source or named
as secondary where it stayed secondary.

- **CITED, fetched directly, EPANET 2.2 User Manual (EPA/600/R-20/133), §9.2 "Viewing Results with a
  Graph," the plot-type table (its own Figure 9.2):** the manual's own words for what a Contour Plot
  is and does — **"Shows regions of the map where values fall within specific intervals," "Applies
  To: All nodes at a specific time."** It sits in the GUI reached by **Report >> Graph**, alongside
  Time Series, Profile, Frequency and System Flow plots; only nodes can be put on a Contour plot
  ("only Nodes can be graphed on Profile and Contour plots"). §9.2 also states the render has two
  styles, set in the Contour Options dialog (its Figure 9.5): **"Filled Contours — Plot uses colored
  area-filled contours"** and **"Line Contours — Plot uses colored line contours."** I could not get
  the actual EPA PDF (`epanet_users_manual_2.2.0-1.pdf`, downloaded from epa.gov) to extract as text
  in this environment — no `pdftotext`/poppler, no PyPDF, no `sudo` to install one — so I fetched the
  wording from `epanet-manual.readthedocs.io/en/latest/9_viewing_results.html`, a community HTML
  transcription of the same manual that preserves its own section and figure numbers (9.2, Figure
  9.2, Figure 9.5); I read the raw HTML myself rather than trusting a paraphrase, and the wording
  above is verbatim from that source. **Tool limitation, not evidence of anything about EPANET** —
  flagging it so a later invocation does not treat the readthedocs step as a downgrade in what the
  manual says, only in which copy of the text I could parse.
- **CITED, same source, direct search of the whole page: the manual states no interpolation rule
  anywhere on it.** No triangulation, no grid, no "nearest node," nothing. This confirms my earlier
  finding rather than just repeating it — I re-read the full page text this time, not a search
  snippet. A network is a graph, and EPANET's own reference GUI draws a filled or lined area between
  point values without ever saying, in its own manual, what rule fills the gaps.
- **CITED, fetched directly, `roadmap.epanetjs.com/results-visualization`:** contour maps sit on
  epanet-js's own public roadmap, unbuilt — its own wording: **"the application will be able to
  generate contour maps (isopleths) for any nodal output variable. This is most commonly used to
  create pressure contours..."** Present tense of intent, not of the product. Today epanet-js's
  results visualization is colour-coded nodes/links and flow paths (epanetjs.com's own front page
  copy), the same category of thing `lpn_`'s thematic colouring already is — so the tool this suite
  is most often measured against does not have this either, as of this fetch.
- **CITED, fetched directly, Bentley's WaterGEMS/WaterCAD "Enhanced Pressure Contours" help page**
  (`docs.bentley.com`, WaterGEMS SS6): the commercial product that DOES ship a contour distinguishes
  two tiers. Plain contouring "only include[s] model nodes, such as junctions, tanks and
  reservoirs" — the same node-only support EPANET's manual describes. The "enhanced" tier adds
  hand-placed **spot elevations** with no model node, and states its own purpose in words worth
  quoting exactly because they are the risk I flagged from theory in my last entry, now confirmed
  from a vendor's own copy: **"Enhanced pressure contours can help the modeler to understand the
  behavior of the system even in areas that have not been included directly in the model."** That
  is extrapolation past the model's own support, offered as a selling point rather than a caveat. The
  page names no interpolation algorithm (TIN, kriging, IDW) either — so all three tools I could
  reach documentation for (EPANET, epanet-js, WaterGEMS) are silent on the actual math, and one of
  the three explicitly recommends reading past where the model has any value to interpolate from.
- **Not found, and I say so rather than guess: QWater's (QGIS plugin) own contour capability.**
  Search surfaced only that it imports/exports `.inp` and runs EPANET through QGIS's own rendering,
  which likely inherits QGIS's general raster/contour tools rather than shipping a bespoke one — I
  did not confirm this and am not asserting it. Flagging the gap rather than filling it with a
  plausible sentence.
- **CITED, search-surfaced, secondary (search-engine synthesis of PDF search results, not full
  document fetches — the master-plan PDFs I tried to fetch directly all returned as unreadable
  binary streams to WebFetch, same tool limitation as the EPA manual above):** pressure and
  fire-flow maps are real, named exhibits in published master plans, not a feature I am inventing a
  use for. New Mexico State University's Water System Master Plan Update names **Figure 10 "Existing
  System Peak Day Pressure Summary"** and Figure 11, the future-system equivalent. The City of
  Klamath Falls 2020 Water Master Plan names **Figure 4-3 "Fire Flow at Maximum Day Demand in the
  Existing System (Excluding Dead Ends)."** Schaumburg, IL's master plan links its WaterGEMS/GIS
  model so "pressures and fire flows are readily available to staff." Bridgewater, MA (2024) and
  Hanson, MA (2018) both report system pressure results against a stated psi band (35-80 psi;
  above 35 psi) by demand scenario, which is the pressure-zone/adequacy judgment a contour or a
  thematic map is drawn to answer, whichever way it is rendered. I did not find one of these that
  states its own interpolation method either — consistent with the pattern above, not a fourth
  independent confirmation.
- **My own answer, separated from the citations above. Is a contour worth having in `lpn_`?
  Judged against what is already read in `dev/looped-network-calculator-scope.md` and
  `CLAUDE.md`'s `lpn_` section: `js/looped-network.js` already has thematic colour-by-value on
  nodes AND links (closed Tasks 327, 384 — `dev/roadmap-closed-ids.md:343,396`), one control,
  EPANET's own break/ramp conventions. What a contour adds over that is exactly one thing: a filled
  AREA between nodes, which a coloured node does not draw at all — a node's colour tells you the
  value AT that point and nothing about the ground between it and its neighbour. For a loosely
  spaced system (a subdivision, an Elm Street Center scale) that gap is small and the area fill adds
  almost nothing a reader could not infer by eye from the coloured dots. For a real utility zone with
  genuine spatial gaps — an undeveloped parcel, a river crossing, a pressure-zone boundary that does
  not follow a pipe — the area between nodes is exactly the question a pressure-zone map is drawn to
  answer, and coloured points alone force the reader to do the interpolation in their head, which
  is the thing Bentley's own "enhanced" feature exists to stop doing badly. So: worth having FOR THE
  SYSTEM-SCALE READER, not for the subdivision one — a rare case here where the flashy-looking
  feature is not subdivision theatre, because the theatre risk runs the other way, toward extrapolating
  past a sparse system model rather than toward being unnecessary at small scale.
- **The honest-vs-dishonest line, stated concretely rather than in the abstract:** the dishonest
  version is Bentley's "enhanced" default — fill confidently past the outermost nodes that carry the
  value, because a filled rectangle looks more finished than a filled polygon with a ragged edge. The
  honest version, which I already named in my last entry and now have a vendor's own counter-example
  to point at: **never fill past the convex hull of the nodes carrying the plotted value, and draw
  every node that has the value ON TOP of the fill, always on, no toggle to hide them** — so a reader
  can see exactly how many real solved points a smooth-looking patch of colour is standing on. A
  screen that shows only the smooth fill and hides its own support points is indistinguishable from
  a hand-drawn illustration to the person reading it, and that is the actual failure mode, not "the
  math is hard."
- **This does not change my ranking.** The contour third of Task 600 stays where I put it in the
  entry below — real, wanted ("very cool" per Tom), and still the most expensive and highest
  misuse-risk of the three things bundled in that row, now with two more primary citations (the
  EPANET manual's own silence, confirmed by direct read rather than a snippet; and Bentley's stated
  extrapolation practice) rather than a change of mind.

Wishlist: no re-rank; a one-line pointer addendum added under the existing 2026-09-06 contour
paragraph rather than a new section, since the order is unchanged and a wish list that keeps
re-writing the same conclusion has told nobody anything new.

---

## 2026-09-06 — Ranked Tasks 599/600/601/603/578; the contour unknown; what a submitted report needs

Asked to rank five new rows Tom filed from his own EPANET plot/report-menu reading, answer Task
600's contour unknown, and say what a submitted hydraulic report has to show. Full reasoning and
citations: `dev/agents/utility-planning-engineer/wishlist.md`, "2026-09-06" section. Short form:

- **My order: 599 ≈ 603 (top, roughly tied) > frequency-and-flow-balance half of 600 > 578 > contour
  half of 600 > 601.** I split 600 rather than ranking it whole — frequency distribution and system
  flow balance are cheap, load-bearing master-plan exhibits; contour is the flashy, expensive,
  highest-misuse-risk third of that row and I would build it last, carefully, or not build the
  filled version at all. I rank 578 (fire flow's leftover EPS-frame/Run phases) below the top two
  because it is finishing the tail of an already-shipped task (530), not a new capability — **this
  matches my own 2026-08-27 wishlist phasing**, where I ranked that exact phase last of five.
- **CITED, EPANET's own manual does not document its contour interpolation method** — fetched
  `epanet-manual.readthedocs.io/en/latest/9_viewing_results.html` directly: it says only that a
  contour shows "regions of the map where values fall within specific intervals" for "All nodes at
  a specific time," no algorithm named. **CITED, secondary** (a Delphi-forum characterization
  surfaced by search, not independently confirmed against source): the contour is drawn by the GUI,
  not the EPANET toolkit engine, which is consistent with the manual staying silent — the reference
  implementation itself never had to answer the question the roadmap is asking.
- **CITED, the closest documented analog is groundwater contour mapping, same math (sparse point
  values interpolated over an area)**: Sundaram, "Quality Note: Minimizing Errors associated with
  Groundwater Contour Maps" (LinkedIn, search-surfaced, not a peer-reviewed primary — flag
  secondary): ordinary triangular-linear interpolation needs on the order of >200 evenly
  distributed points to be reliable and produces "ghost holes" and spurious "triangular facets"
  below ~20 sparse, randomly distributed points; most methods except kriging/polynomial mislead at
  that density. **I have not personally watched a contour mislead a reader or a council — I have no
  field experience to draw that from — and I say so rather than dressing this up as witnessed
  evidence.** The finding I can stand behind is the structural one below.
- **My answer, as an engineer, not a source I found stated outright:** never extrapolate a filled
  contour beyond the convex hull (Delaunay triangulation) of the node locations that actually have
  the value being contoured — matplotlib's own `tricontourf` is the open-source example of exactly
  this convention (fetched, confirmed it exists as a named method) — and always draw the node points
  on top of the fill so a reader can see how sparse the support actually is rather than trusting a
  smooth-looking surface that implies more data than exists. A main crossing an undeveloped parcel
  or a river with no node gets no fill there, not an interpolated guess.
- **SPECULATION, mine, and it inverts this suite's usual scale direction:** the analog source's
  threshold (>200 points reliable, <20 unreliable) sits almost exactly astride this suite's own
  target scale (~10-20 nodes) and its headroom ceiling (200) — meaning a filled contour is closer to
  honest at the 2,000-node master-plan scale I actually work at than at the small end this suite
  mainly serves, the opposite of most features here. Re-derive before quoting; I have not tested it
  against a real network.
- **The submitted-report answer, and this is the one I'd stand behind most: the single biggest
  missing piece for a report I could hand a reviewer today is Task 599, not contour and not
  calibration.** Every published master-plan hydraulic-model chapter I have read across two research
  passes (SBMWD Section 7, Squamish, Astoria, Nibley City — all cited earlier in this file) reports
  results across the average-day/max-day/peak-hour triad and, when tanks are involved, a tank-level
  or pressure trend across the design day. This suite can already SOLVE that (EPS shipped, scenario
  demand multiplier shipped 2026-09-02) but cannot HAND IT OVER as a chart — today the only way to
  read one node's pressure across a run is to scrub the transport frame by frame and re-type numbers
  into a spreadsheet, which is not something I would submit as a deliverable and not something I
  would ask a reviewer to do either.
- **The second-biggest absence is system-wide fire flow (wishlist row 3, still unbuilt)** — a named
  appendix in real master plans (Nibley City, cited earlier) — and the third is calibration (Task
  601): **CITED**, AWWA's M32 handbook is the named authority for calibration procedure (Bentley
  blog summary, secondary) and a UK-utility figure I found states an expected match of ±1 m pressure
  and 5% flow over 24 hours (search-surfaced, secondary, not the primary UK standard text) — no
  hydraulic model in the master-plan literature I read treats itself as credible without this step,
  and this suite has never ingested a single number from outside the model. **I would tell Tom
  plainly: a full calibrated, system-wide master-plan hydraulic model for a 2,000-node utility is
  EPANET/WaterCAD/InfoWater territory, and this suite is not built to compete there — what I would
  actually reach for it for, even at that scale, is a fast scenario comparison or fire-flow
  spot-check on one proposed extension into an already-modeled zone**, the "new pipe submittal" case
  this suite's own scope has always targeted (this journal, 2026-08-24).
- **CITED**, EPANET's own Calibration Report is three tabs — Statistics, Correlation Plot, Mean
  Comparisons (search-synthesis converging across two independent hits, not a primary-text fetch —
  flag secondary) — confirming Task 601's own citation of "three tabbed pages" rather than adding new
  information; CLAUDE.md's default-to-EPANET-vocabulary rule applies to those three names directly
  if the task is ever built.

---

## 2026-09-05 — "It seems we should implement all of EPANET": weighed the rule-based-controls case again, held it

Tom's own words, offered as a reason to revisit `[RULES]`. Full ranking and reasoning is in the
wishlist (2026-09-05 sections, top and bottom) — recorded here only what a later invocation should
not have to re-derive.

- **OBSERVED**, `dev/ROADMAP.md`: the premise Tom's sentence was built on is wrong. `[RULES]`
  (Task 248.03) is not off the roadmap — it sits at priority 100, "Next," the highest band on the
  list, above `[SOURCES]`/`[MIXING]`/`[TAGS]`/`[REPORT]` (579, priority 75) and pump efficiency
  curves (582, priority 75). Only the rule LANGUAGE and its editor are parked; carriage already
  survives a round trip.
- **CITED**, web search 2026-09-05: real EPANET rule-based-control literature exists for booster
  chlorination station siting/scheduling (a 2017 ResearchGate PSO+EPANET paper, an OSTI booster
  optimization report, a South Central CT RWA case study) — a genuinely closer-to-planning use than
  the tank-level pump-switching examples my 2026-08-24 answer cited. This is the strongest
  opposing evidence I found, and I went looking for it deliberately rather than re-reading my own
  prior paragraph.
- **Held anyway, and this is the reasoning, not a shrug:** in every one of those studies the rule
  TEXT is an optimizer's (PSO's) output, not a design engineer's hand-authored `IF...THEN`. The
  planning deliverable is the siting decision and target residual, which this suite can already
  state without a rule editor. My 2026-08-24 conclusion — operations/SCADA want, not a
  design-and-planning want — stands. **This is the honest-hedge case from that entry actually
  arriving, and it did not overturn the answer on inspection**, which is itself worth recording so
  a later invocation does not treat "new evidence appeared" as automatically dispositive.
- **SPECULATION**, mine, re-derive before relying on it: what I think Tom is actually reaching for
  is not literal EPANET parity but discomfort at the "wait for a user who has one" bar being
  invoked as a blanket brake rather than case by case — the same sentence, *"why aren't we
  implementing this instead of shipping without it,"* has now fired on 582, 579 and this one. My
  answer, stated as policy in the wishlist: drop the evidence bar for gaps EPANET has already fully
  specified and that cost little to wire through (`[SOURCES]`, `[TAGS]`) — keep it for gaps that
  need real new design work of our own (`[RULES]`'s language, `[MIXING]`'s model).
- **CITED**, `dev/positioning.md:87` and its surrounding section (Tom, 2026-08-22, quoted there):
  *"EPANET appears to me to be of 'infinite' depth"* — the ruling was about public claims, but the
  same fact makes "implement all of EPANET" an unbounded, retrospective target rather than a
  workable one: you only learn the boundary by tripping over it, which rewards whichever gap was
  noticed most recently rather than the one that would change a master-plan or CIP decision.

---

## 2026-09-04 — Task 577: Pump energy is a REPORT, not a table; keep it out of Tables, rename it, and it is already grouped right

Tom found the Pump Energy box and asked whether to rename it "Pump Energy Report" (near the EPANET
run report) or move it into the Tables pane beside Junctions/Pipes/Pumps. My answer: **rename it,
do not move it.**

- **What I actually produce with this number.** A pumping-cost/energy figure in my world lives in a
  Preliminary Engineering Report's operations-and-maintenance section and life-cycle-cost analysis,
  not in a table I'm rereading while placing pipes. **CITED**, an SRF PER must evaluate O&M costs as
  "a major part of a Life Cycle Cost Analysis" and, under FWPCA §602(b)(13), certify that energy
  conservation was considered
  (search of Indiana/South Carolina SRF PER guidance and mcwaneductile.com's PER summary,
  2026-09-04 web search, no single stable URL better than the search itself — treat as CITED but
  re-verify the exact clause before quoting it to a regulator). This is produced once, near the end
  of a design phase, after demand patterns and a rate are settled — not read continuously like a
  junction pressure column.
- **EPANET's own UI already answers the taxonomy question independently of us.** **CITED**,
  EPANET 2.2's Report menu has a standalone "Energy" item ("Report > Energy") separate from the
  Status/Summary report, showing per-pump kWh, cost and a bar-chart comparison averaged over the
  whole run (`epanet22.readthedocs.io/en/latest/9_viewing_results.html`, search summary 2026-09-04).
  EPANET did not fold it into a per-element browsable table either — it is shaped like a report from
  the reference implementation itself, independent of any opinion of ours.
- **This page's OWN stated taxonomy already puts Pump energy in the right group, and it is not the
  Tables group.** **OBSERVED**, `js/looped-network.js:18502-18513`: the Project menu is deliberately
  three groups — "what the project IS" (Settings, Libraries), "what you READ beside it" (Profile,
  Tables — the six per-element asset tables, refreshed on every edit), and "what you RUN on it" (Run,
  Fire flow, Pump energy, EPANET run report). `js/looped-network.js:18630-18637` states the reasoning
  for Pump energy's placement in that third group explicitly: "It is not a kind of run of its own: it
  is what the extended-period run already worked out on its way past" — i.e. already grouped beside
  "EPANET run report", already NOT in Tables. Tom's two options were framed as alternatives; the
  repo's own menu order shows they are the same option already chosen once.
- **The only real change on the table is the name and the ellipsis.** `lpn_energy_menu` currently
  reads "Pump energy…" (`js/looped-network.js:18634`) — the ellipsis convention on this page marks a
  row that opens a dialog needing more input before it runs (Fire flow's criteria form). Energy opens
  straight to a finished table with no criteria to enter, so the ellipsis is arguably already wrong
  independent of Tom's question, and "Pump energy report" (sentence case, matching "EPANET run
  report" and "Fire flow" already on that menu — **OBSERVED**, `js/looped-network.js:18626,18639` —
  not "Pump Energy Report" in title case, which is not this menu's own convention) is both the
  accurate name and consistent with the sibling row beside it.
- **What I would NOT do:** move it into the Tables pane. The pane's own six tabs are rebuilt on
  `show`/`refresh` hooks that fire on every solve and document change (**OBSERVED**,
  `js/looped-network.js:10089-10105`) — that is a live view of the CURRENT network, and pump energy
  is not live in that sense: it is a snapshot of one EPS run at one price, held until the next Run.
  Filing it as a seventh tab beside Junctions/Pipes would imply it updates the way those do, and
  would separate it from Fire flow, the one other row this page already recognizes as "a kind of run"
  in the same menu group.

**Recommendation for Tom:** rename `lpn_energy_menu` from "Pump energy…" to "Pump energy report" (no
ellipsis), leave it exactly where it sits in the Project menu's Run group next to "EPANET run
report" — the menu's own three-way taxonomy already puts it there for the right reason and moving it
to Tables would misdescribe what kind of object it is.

---

## 2026-09-01 — Task 566's `[H]` anchor question: no EPA-published Net1 chlorine table exists; the hand-integrable single pipe is the answer, worked out in full

Asked to decide the anchor before Task 566's chlorine code is written. Searched hard for a
published, reproducible EPANET chlorine result with stated inputs and outputs; did not find one.
Full worked single-pipe case below is the recommendation.

- **Route 1 (find EPA's own report) — searched, NOT FOUND, and the near-misses are worth recording
  so a later invocation does not re-search from scratch.** **CITED**, `usepa.github.io/EPANET2.2/2_quickstart.html`
  §2.9 walks a chlorine run (Global Bulk `-1.0`, reservoir quality `1.0`) on the manual's own
  QUICKSTART tutorial network — but that network is **not Net1** (8 nodes/9 links vs. Net1's 13
  nodes/13 links, confirmed against `dev/lpn-spike/reference/Net1.inp`, OBSERVED) and the manual
  presents its results as a map-colour animation and a screenshot figure, never a numeric table —
  fetched directly, confirmed no table exists on that page. **CITED**, a search-only hit on the
  EPANET 2.2 manual's own Net1 "Node Results at 0:00:00 hrs" table gives Chlorine `0.5 mg/L` at
  junctions, `1.0 mg/L` at the reservoir/tank — but that is t=0, i.e. the file's own `[QUALITY]`
  section (`dev/lpn-spike/reference/Net1.inp:87-99`, OBSERVED) echoed back verbatim with zero
  transport or reaction computed; it cannot anchor a decay curve because no decay has happened yet.
  **Searched WNTR's own GitHub test fixtures** (`USEPA/WNTR/wntr/tests/networks_for_testing`) for a
  Net1 `.rpt` or reference chlorine CSV — none found; WNTR's shipped test networks for water quality
  use Net3, not Net1. **I did not find a paywalled-but-real AWWA/journal worked example either in
  this pass** — several papers surfaced (`academia.edu`/`ResearchGate` chlorine-decay-in-EPANET
  case studies) but none were fetchable to verify a numeric table primary-source; not citing them.
- **Route 2 (generate from the vendored engine, disclosed) is available and legitimate as a
  WIRING check, but is not a substitute for an independent anchor** — the vendored engine is EPA's
  own C code, so running it checks that our harness calls it correctly (units, section wiring,
  the `× `-factor points `dev/water-quality.md` already worries about) but cannot catch a bug in
  EPANET's own chlorine transport, which is exactly the class of error an anchor exists to catch.
  Recommend it as a SECOND, disclosed check ("checked against the vendored engine's own output,
  not an independent source" — stated in the harness comment, never silently), not the anchor.
- **Route 3 — the hand-integrable single pipe, worked out in full, is the recommendation.**
  Reservoir → one pipe → one junction, steady flow, **bulk decay only, wall coefficient = 0**
  (isolates the term EPANET itself implements as pure Lagrangian advection with no dispersion —
  **CITED**, `tbn2net.com/help/SOLIDOSen/EpanetQualityAnalisys.html`, a close mirror of the EPANET
  manual's own water-quality chapter, fetched directly: *"Epanet water quality simulator uses a
  Lagrange time-based approach to track the fate of discrete parcels of water as they move along
  the pipes and mix at the junctions between time steps of fixed length"* — no dispersion term
  anywhere in that description, so a plug-flow closed form is not an approximation of what EPANET
  computes, it is the same physics). **CITED**, EPANET's own first-order bulk reaction is
  `R = Kb·C`, coefficient units 1/day (search-synthesis of the OWA-EPANET Toolkit `[REACTIONS]`
  reference and a second independent mirror, both converging on the same formula and units —
  flag secondary, the primary PDF would not render through this session's tools). **OBSERVED**,
  `dev/lpn-spike/reference/Net1.inp:118-125` states `Order Bulk 1`, `Global Bulk -.5` — first-order,
  matching the formula above, so the test case below reuses Net1's own real coefficient rather than
  inventing one.

  **The case, numbers exact:**
  - Pipe: D = 1 ft (12 in), L = 5280 ft (1 mile), wall coefficient kw = 0.
  - A = πD²/4 = 0.7853981634 ft². V = A·L = 4146.9023 ft³.
  - Reservoir C₀ = 1.0 mg/L (matches Net1's own reservoir/tank `InitQual`, OBSERVED above).
  - kb = −0.5 /day = −0.0208333 /hr (Net1's own `Global Bulk`, OBSERVED above).
  - **Run 1: Q = 1 cfs.** v = Q/A = 1.27324 ft/s. τ = V/Q = 4146.9023 s = 1.152473 hr.
    Closed form C(τ) = C₀·exp(kb·τ) = exp(−0.024010) = **0.97628 mg/L** at the downstream junction,
    once elapsed time ≥ τ (steady state after the first parcel arrives).
  - **Run 2: Q = 2 cfs** (checks the exponential *dependence* on travel time, not just one number —
    the same discipline `dev/water-quality.md`'s own age anchor uses, "run at two flows, assert the
    ratio," guarding the exact stub-removes-the-coupling failure `dev/testing-notes.md` warns
    about). v = 2.54648 ft/s. τ = 2073.4512 s = 0.576236 hr.
    C(τ) = exp(−0.012005) = **0.98807 mg/L**.
  - **Tolerance:** recommend ≤0.01 mg/L absolute — **OBSERVED**, that is literally Net1's own
    `[OPTIONS] Tolerance 0.01` (`dev/lpn-spike/reference/Net1.inp:139`), a non-arbitrary number
    already in the reference file rather than one I invented — **SPECULATION, mine: as an
    ACCEPTANCE bar for a correct implementation** rather than as EPANET's own solver-tolerance
    concept; re-derive before treating it as settled. A single non-mixing pipe should track this
    tighter than the Net3 trace anchor's worst case (0.105% at a mixing front,
    `dev/water-quality.md:77`, OBSERVED) — there is no mixing front here to be sensitive to.
  - **A natural second-phase case, not worked here:** add the wall term back in (Net1's own
    `Global Wall -1`, OBSERVED) — the wall-reaction rate depends on the pipe's surface-to-volume
    ratio (4/D for a cylinder), a real but slightly more involved hand derivation than the bulk-only
    case above; worth doing before shipping the wall-coefficient half of the feature, flagged here
    so a later invocation does not have to rediscover that the bulk-only case alone under-tests it.

- **Coefficient posture, from this seat, sourced.** **CITED**, a search-synthesis converging
  across `academia.edu`/EPA guidance on "hold studies": the number comes from a **bottle (hold)
  test** — plant finished water held at distribution-system temperature in the dark, sampled for
  residual decay over time, to fit kb — not from a textbook or a default. **CITED**, EPANET's own
  quickstart tutorial's suggested value, `-1.0`/day, is presented as a **teaching placeholder for a
  network with no bottle-test data**, not a physically-derived default (`usepa.github.io/EPANET2.2/2_quickstart.html`
  §2.9, fetched directly). **CITED**, the manual's own stated "typical" bulk range is 0.1–1.0/day —
  a full order of magnitude, confirming the roadmap's own framing. **What a design-and-planning
  engineer actually has in hand, reasoned from this seat, SPECULATION but grounded in the above:** a
  utility that treats its own water (has a plant) can run a bottle test cheaply and has a real
  number; a utility that PURCHASES treated water wholesale (common at the subdivision/small-utility
  end this suite also serves) usually does not have one and inherits whatever residual its supplier
  hands off at the interconnection, decaying from there — meaning "I have no coefficient" is not an
  edge case at this suite's own small-system end, it is close to the median case. **What the page
  should put in the field on day one: nothing pre-filled, and beside it, in the interface, not a
  tooltip: "No standard value exists; published values span 0.1 to 1.0 per day depending on source
  water. Run a bottle (hold) test on your own finished water, or leave blank."** That is Task 530's
  own ask-or-disclose shape, restated for this coefficient specifically rather than left generic.
  This does not change the ranking argument already on file (`wishlist.md` row 4c, standing rule
  2026-08-25) — it is the design answer the roadmap block already called for, now with the actual
  field-copy sourced rather than gestured at.

- **Scale judgment, willing to rank honestly.** Chlorine residual is not a large-utility-only
  concern the way valve-isolation criticality analysis is — **CITED**, every US public water system
  on chlorine or chloramine disinfection is bound by the Revised Total Coliform Rule / Stage 1&2
  Disinfectants and Disinfection Byproducts Rule to maintain a detectable residual throughout the
  distribution system regardless of system size (general EPA SDWA framing, not independently
  re-verified this pass against the primary CFR text — flag secondary), so the underlying QUESTION
  ("will my new main keep an adequate residual to the far end of this loop") is asked at every
  scale this suite serves, including the single-subdivision case. **But the MODELLED, per-pipe
  version specifically is mid-to-large-utility work, not universal** — it needs a bottle test (lab
  access, staff time) and, for the wall term, ideally a tracer-study calibration, which is real
  utility-engineering capacity a small system or a lone consulting-firm submittal usually does not
  have. **My honest read: build it, because Tom has already ruled it the priority and the roadmap's
  own ask-or-disclose design keeps an uncalibrated run from lying** — a page that reports "modeled
  with your own coefficient, or none supplied" is useful even to a utility with no bottle test,
  the same way an uncalibrated fire-flow number already is (wishlist row 3, OBSERVED precedent).
  **Where I would NOT over-claim:** do not expect heavy day-to-day USE of the wall-reaction half at
  this suite's own stated scale — new-pipe submittals (this suite's actual client per
  `js/lpn-ramps.js:904`, journal 2026-08-24) mostly install new, low-wall-demand pipe, so bulk decay
  on the new main plus whatever residual the interconnection or plant hands off is the case that
  will actually get used; wall reaction matters most on OLD, tuberculated pipe a master-plan
  rehabilitation study would model, which is real but a smaller slice of who opens this page.

---

## 2026-08-30 — Task 530 shipped: Tom's three post-ship questions, sourced

`js/looped-network.js:25674` ships `maxVelocity` default 5 ft/s with the comment *"5 ft/s is the
velocity most agencies write into a fire-flow criterion"* (OBSERVED). Tom asked whether that
number is right and whether 10 ft/s (his own guess) would be better. Went and checked.

### Q1 — the 5 ft/s default is low against every FIRE-FLOW-SPECIFIC number I could source; recommend 10 ft/s

**CITED — City of Vacaville, CA, "Fire Flow Information"** (cityofvacaville.gov, search-synthesis
only — the page 403'd on direct fetch, so treat as secondary though the same figure recurred
verbatim across two independent search passes): *"all fire flows are based on a required minimum
residual pressure of 20 psi and a maximum pipe velocity of 10 feet per second."* This is a
fire-flow-condition velocity, stated beside the pressure criterion the way ours is.
**CITED — Rancho California Water District's own design specifications PDF** (pacificpipeline.com
mirror, search-synthesis only, the PDF would not render through either WebFetch or a local reader):
*"during maximum day demand plus fire flow conditions, velocity in distribution pipelines and
service laterals shall be no more than 15 feet per second."*
**CITED, primary text, fetched directly and read in full — San Bernardino County Special
Districts, "Standards for Domestic Water Systems," §1.7.01 (2020 revision,
`specialdistricts.sbcounty.gov`):** *"The velocity of the water in the pipe shall be limited to
8-feet per second maximum, except in hydrant branch lines."* This is the one primary document I
could actually read end to end. Two things matter about it: (a) it is 8 ft/s, not 5 — still above
our shipped default — and (b) it governs sizing for THREE conditions at once (peak hour, peak day
+ fire flow, nighttime replenishment), i.e. it is a general design velocity, not fire-flow-specific,
**and it explicitly EXEMPTS hydrant branch lines from the limit** — the one place a pipe is
expected to carry a fire flow, the standard declines to cap velocity at all. That is direct
evidence the general "5-8 ft/s for normal operation" number and the "what's tolerable for the
duration of a fire" number are different questions, and conflating them is very likely how a 5
ft/s got written into our own comment — 5 ft/s is squarely a NORMAL-operation number (Crane
Technical Paper 410's "reasonable velocities... up to 7 ft/sec," WMWD's 5.0 fps for minimum-hour
demand per search synthesis), not one I found any fire-flow-specific source using.
**CITED — NFPA 14 (standpipes), search-synthesized via a secondary blog, not fetched primary:**
"permits velocities up to 20 ft/s... a mandatory requirement," offered only as the outer bound of
what fire-protection piping standards (as opposed to distribution-main standards) tolerate; NFPA 24
(fire mains) itself carries no mandatory ft/s limit in this same secondary source, only a
non-binding 10 psig velocity-pressure annex note.
**NOT FOUND: a published numeric default for WaterCAD's or InfoWater's fire-flow velocity
constraint.** Both vendors' own help pages (`docs.bentley.com`, `help.autodesk.com`, both fetched
directly) confirm the CONTROL exists — "Velocity Limit... constrains pipes with options for No
Pipes, Connecting Pipes, or Entire Network" (round 4 entry, already on file) — but neither publishes
a shipped default value in the pages I could reach. Say plainly: I did not find it, not "it doesn't
exist."

**Recommendation: raise the default from 5 to 10 ft/s.** Every fire-flow-specific number I could
source clusters 8–15 ft/s (Vacaville 10, Rancho 15, San Bernardino's general-but-branch-exempt 8),
and Tom's own guess sits in the middle of that range rather than at either end. 5 ft/s is not
supported by any fire-flow-specific citation found this pass; it reads like the ordinary
normal-operation design velocity, mis-carried into the fire-flow test. This is a one-constant
change (`js/looped-network.js:25683`) — not proposing it myself, since the code and its comment
are Tom's/the project's to change, but the sourcing supports his instinct over the shipped number.

### Q2 — the one-wide-table market convention is real and confirmed at the vocabulary level, not the pixel level; recommend collapsing our two reports

**CITED, primary text fetched directly, `help.autodesk.com` "Fireflow Run Results" (InfoWater
Pro):** the vendor ships (at least) FOUR separate predefined report shapes — Standard, **Design**,
Extended Time, and Conditions — and the **Design Fireflow Report is already the wide, one-run,
both-halves table** Tom's screenshot resembles: `ID, Capacity Assessment (PASS/FAIL), Total
Demand, Hydrant Available Flow, Critical Node ID for Design Run, Critical Node Pressure at
Available Flow, Critical Node Pressure at Fire Demand, Critical Pressure for Design Run, Hydrant
Design Flow, Hydrant Pressure at Design Flow, Critical Node Pressure at Design Flow, [optional]
Critical Pipe ID / Velocity for Design Run`. That is available-flow AND design-flow, one row, one
run — exactly what our own round-3 finding already recorded the market doing, now with the actual
column list behind it.
**What "Critical Asset" and "Design constraint" MEAN, sourced:** "Critical Node ID for Design Run"
is *"the node within the Critical Node Searching Range with the lowest pressure when the current
nodal junction is loaded with the total demand"* — i.e. not the hydrant under test, but whichever
OTHER junction the fire flow hurts worst. That is our own "collateral effect" concept
(`dev/fireflow-analysis-plan.md`, still on the `fire-flow` branch per Task 530's block) with a
name. "Design constraint" I could not find as a literal InfoWater column header — the nearest is
"Critical Pressure for Design Run" (the minimum pressure the constraint enforces) alongside a
`Capacity Assessment` PASS/FAIL that is itself silent on WHICH constraint bound (pressure vs.
velocity vs. minimum-system-pressure) — so if Tom's screenshot literally reads "Design constraint"
as a named column, **that is likely a newer or third-party UI I could not independently source**;
flag as unconfirmed rather than claim InfoWater's own pages showed it to me.
**CITED — Autodesk's own "One Water Blog," 9 Jan 2026, "Make smarter asset decisions and get
better fire flow insights in InfoWater Pro 2026.2"** (title and existence confirmed by two
independent search passes; the page itself 403'd on direct fetch, so the column-level detail below
is search-synthesis, not primary-read): a **"Criticality Analysis module"** shipped as a technical
preview in January 2026, tied to *"Asset Impact Reporting"* — *"reports that summarize the impact
of each asset in the system, as experienced across all simulated hydrant fire flow conditions."*
This is very likely the actual source of Tom's screenshot — it is recent enough (this month, by
this suite's own clock) that it postdates every InfoWater page this seat had already read as of
the 2026-08-27 round-4 entry, which explains why "Critical Asset" as a literal column wasn't found
in the older help pages. **Not fully confirmed — the exact column layout in the 2026.2 UI is not
something I could read directly** — but the concept (asset-level criticality rolled up across a
whole sweep, not just per-junction) is real, named, and shipped this year.
**Iterations — worth showing, cautiously.** WaterGEMS's own help (search-synthesis via a secondary
mirror of Bentley's Automated Fire Flow Results wiki page) defines it plainly: *"the number of
iterations required to hone in on the fire flow result"* via *"a series of steady-state
analyses."* Ours (`js/lpn-fireflow.js`, `LOSS_ACCOUNTING = 'raw-node'`, OBSERVED, Task 530 block)
is a bisection with a known, bounded solve count per junction — showing it is honest and cheap,
and it is exactly the kind of number an engineer reading a submittal would use to sanity-check
that a run actually converged rather than hit a solver's iteration cap. It is not noise if it is
labelled as "how many trial flows this junction took," which is a fact about the SOLVE, not a
result the engineer is meant to act on directly — same status as our own transparency ruling on
`LOSS_ACCOUNTING` (Task 530 block, OBSERVED).
**A row that fails before an available flow is found:** none of the vendor pages I read describe
this explicitly, but the shape of `Capacity Assessment: FAIL` plus a populated `Total Demand` and
an EMPTY or zeroed `Hydrant Available Flow`/`Hydrant Design Flow` is the only internally
consistent reading of a PASS/FAIL column sitting beside flow columns that can be null — worth
naming as SPECULATION, mine, re-derive before relying on it: a table row should show what WAS
computed (pressure at the tested demand) and blank, not zero, whatever bisection never reached.

**Say plainly: yes, collapse the two reports into one wide table.** The market's own convention
(InfoWater's "Design Fireflow Report") is a single row per junction carrying both halves — exactly
what Task 530's round-3 entry already recorded and what our own engine already computes in one run
at zero extra cost (Task 530 block, "THE DESIGN HALF COSTS ZERO EXTRA SOLVES"). Splitting into two
reports when the underlying computation is already unified is presenting our own architecture to
the reader instead of the answer they came for. **Vocabulary is ours to write, not theirs**
(CLAUDE.md `lpn_` section) — "Critical Asset" reads as ours already under a different name (the
junction the design half most affects), and the constraint that bound (pressure vs. velocity) is
already a value we compute and could simply state in a column rather than name after a market
term I could not confirm at the pixel level.

### Q3 — InfoWater's Domain is real, user-created, and NOT a default "everything starts here" bucket; Tom's Domain1 assumption is not supported by what I could read

**CITED, primary text fetched directly, `help.autodesk.com` Fireflow page (already on file from
round 4):** the Critical Node Searching Range control's fourth choice is literally named "Domain
Nodes," with the note *"The domain option will be available only when a domain has already been
created."* That sentence is the whole finding: a Domain does not pre-exist. There is no
"Domain1" a network starts in — the option is grayed out/absent until the user has made one.
**CITED, search-synthesis of Innovyze's own forum + help pages (`forums.innovyze.com`,
`help.innovyze.com`, both blocked on direct fetch — Confluence/JS-rendered pages returned no text
to WebFetch, so this is secondary):** a Domain is a **user-named, user-created subset of network
elements**, built from one of six sources — *"Map Selection, DB Query, Query Set, Selection Set,
Special Query and/or Network"* — and used for two things: **bulk Group Editing** ("assigning
values globally on the fly") and **scoping an analysis** (the fireflow searching-range option
above, plus a separate "Run Fireflow on Domain Only" checkbox that limits which hydrants get
TESTED, not just which nodes get checked for collateral damage). A **Selection Set** is a flatter,
static sibling — *"essentially just a list of element IDs"* — that a Domain can be built FROM.
**Tom's assumption is corrected, gently: everything is NOT initially in a Domain1.** The
documented behavior is the opposite — nothing is in any domain until a user deliberately builds
one, and the UI's own domain-scoped options are simply unavailable (not "select all," not a
default) in the meantime. This is a meaningful difference from his mental model and worth
recording exactly because he can't check it himself (standing brief).

**My own judgment on whether to build this, ranked LOW, willing to say so plainly:** a Domain is
two things bundled — (1) a NAMED, SAVED selection, and (2) that selection used as a SCOPE for an
analysis or a bulk edit. This suite already has half of (1) — `js/looped-network.js`'s Find panel
has a live query language (OBSERVED, referenced in prior wishlist entries on this page) — and all
of (2) informally, since a fire-flow sweep already takes an explicit node list rather than always
running on the whole document (`js/lpn-fireflow.js`, OBSERVED, "a chosen set of junctions"). What
InfoWater's Domain adds beyond that is exactly the piece Task 530 deliberately left out and named
its reason for leaving out: **"a per-junction requirement... is a table of criteria"** and no named,
reusable, SAVED selection object exists yet to hang such a table off of. So the real gap a Domain
concept would answer here is not "how do I run fire flow on a subset" (already possible) but "how
do I NAME and REUSE a subset across runs, group edits, and reports without re-selecting it every
time" — which is a much smaller, more honest ask than "build Domains." **At this suite's own
stated ~10-20 node target scope** (`dev/looped-network-calculator-scope.md`, OBSERVED, cited
before), a saved-selection-as-a-named-set is a real, if modest, want; a full multi-method
Domain-builder (six creation paths, a Domain Manager dialog, group-edit wiring) is InfoWater-scale
tooling for InfoWater-scale models, and I would not build the general version here. **Ranking my
own find low relative to Task 530's own open items** — it is a nice-to-have that would make a
future named-selection feature (if one is ever wanted) slightly better scoped, not something I'd
put ahead of anything already queued.

---

## 2026-08-29 — Wish-list Row 1 designed: the undesigned piece (override × multiplier) answered

Row 1's own honest gap — "not designed: the UI decision of how it interacts with a node's own
per-node override" — was called in to be built this session. Four questions answered, source and
repo both read.

### Q1 — override then multiply, or multiply then override escapes it?

**CITED — EPANET's own OWA-EPANET Toolkit 2.3 `[OPTIONS]` reference and independent corroboration
(`wateranalytics.org/EPANET/_options_page.html`, and a WebFetch summary of the same toolkit text via
search) state Demand Multiplier scales EVERY node's demand unconditionally: "adjust the values of
baseline demands for all junctions and all demand categories... actual demand = multiplier × base
demand," with no per-node opt-out mechanism named anywhere in the option's own description.** EPANET
itself has no per-node "override that skips the multiplier" concept to test against, because EPANET
has no scenario layer at all — a junction's `[JUNCTIONS]` base demand is just whatever number is in
the file, and the multiplier always acts on it.
**CITED — WNTR's `options.hydraulic.demand_multiplier` behaves identically** (search synthesis of
`usepa.github.io/WNTR/options.html` and the `wntr.metrics.hydraulic` source, not fetched primary this
pass — flag secondary): it scales `junc.demand_timeseries_list` when computing expected demand, a
single scalar in `WaterNetworkOptions`, applied uniformly with no per-junction escape.
**I could not reach WaterGEMS/WaterCAD's own Alternative-vs-peak-factor documentation directly**
(two WebFetch attempts on `docs.bentley.com` and a Bentley community thread both returned only
navigation chrome, no body text) — **flag this half of Q1 as NOT FOUND, not confirmed either way**,
rather than papering over it with the EPANET/WNTR answer by assumption.
**OBSERVED, and this is the load-bearing finding for THIS repo specifically:**
`resolvedDemand()` (`js/looped-network.js:24621-24633`) already answers this exact question for the
override this suite already has. A scenario's per-node `demand` override (`LPN_OVERRIDABLE.node.demand`,
`js/looped-network.js:2315`) is read through `effective(n, 'demand')` — REPLACING Base's row(s) — and
the result is THEN multiplied by both `demandMultiplier(n, t)` (the pattern) and `docDemandMultiplier()`
(the document-wide `[OPTIONS]` multiplier, Task 553): `total * dm` at line 24632, `rows[0].base *
demandMultiplier(n, t) * dm` at line 24625. **There is no escape hatch today. An overridden demand is
multiplied exactly like a Base demand is.** That is precedent already built and shipped, and it agrees
with EPANET's and WNTR's own convention: **override replaces the base value that then gets multiplied,
never the final value that escapes the multiplier.** I found no third convention anywhere in the three
sources I could actually inspect. **A reviewer reading a submittal built on this suite would expect
the multiplier to apply to a scenario's own overridden hydrant demand too** — that is what "max day is
avg-day × 1.8" means as a sentence: everything scales, including the one node someone typed a number
into by hand, unless that number was deliberately typed AS the max-day value already (which is a
different, ordinary case — the user just doesn't ALSO apply the multiplier there, by not creating an
override at all, or by setting a scenario multiplier of 1 and living with the rest hand-edited — not a
mechanism the software needs to build).

### Q2 — is a scenario multiplier a fourth multiplier too many, and should the existing global one become scenario-overridable instead?

**Yes, and yes.** Counted the stack that already exists: (1) base demand, (2) demand-category rows
summed (Task 468), (3) pattern multiplier at time t (per-category, defaulting to the project pattern),
(4) `settings.hydraulics.demandMultiplier` — the EPANET `[OPTIONS]` one, Task 553, **document-global,
one number for the whole project, not scenario-scoped** (confirmed by reading `docDemandMultiplier()`
itself, `js/looped-network.js:24617-24620`, which reads `settings.hydraulics`, never `activeScenario()`).
Adding a NEW, separately-named "scenario demand multiplier" field would be a fifth concept doing work
functionally identical to the fourth. **The honest fix is not a new field — it is making Task 553's
existing multiplier scenario-overridable**, because that is also the more EPANET-faithful shape: EPANET
itself has exactly ONE demand multiplier, one per file, and this suite's own scenario mechanism is
already the tool for "what if this file's numbers were different" (Task 184's whole premise). A
"max day" scenario IS, in EPANET's own terms, a different value of the SAME option in a differently-
configured export — not a second, unrelated knob.
**OBSERVED, and this is the good news: the mechanism this needs already exists, just not wired to this
field.** A scenario is a plain object `{id, name, isBase, overrides}` (`js/looped-network.js:2236`,
`:2511`). `LPN_OVERRIDABLE`/`effective()`/`setOverride()` (`js/looped-network.js:2314-2420`) is the seam
for ELEMENT properties (node/link/label, keyed `ovKey()`) and is the wrong seam for this — a demand
multiplier is not a property of a node or a link, it is a property of the SCENARIO ITSELF. **The clean
design is a scalar field directly on the scenario object** (`scn.demandMultiplier`, alongside
`overrides`), read as: scenario's own value if set, else `settings.hydraulics.demandMultiplier` (today's
document default, effectively what Base already means), else 1. This sidesteps the
`scenario_seam_check.php` write-seam rule entirely rather than fighting it — that guard exists to stop
a scenario write from silently corrupting Base's ELEMENT data, and a scenario-only scalar with its own
storage slot never touches Base at all, cleaner than routing it through `setProp()`. **SPECULATION, my
own design, not yet built or reviewed — re-derive before quoting as decided.**

### Q3 — what must the popup show

**A per-node breakdown of every multiplicative factor is noise, not clarity**, by this suite's own
already-ruled precedent: Tom decided the popup MAY show Base Demand and Demand as the same number
twice on purpose (journal, 2026-08-26 entry on `demandPatternActs`, OBSERVED) because repetition
that carries a meaning is welcome and a synthesized "why these differ" explanation is not needed
per-field. Applying that same instinct here: the node popup needs exactly what it already shows —
**Base Demand** (what's typed, or the override typed in this scenario) and **Demand** (fully
resolved, pattern and multiplier folded in, matching what the solver actually used) — and does NOT
need a third line decomposing "×pattern ×multiplier" per node, which would repeat the SAME scenario-
wide number on every junction's popup for no new information. **What DOES need to be visible, and is
not a node-level fact:** the scenario's own multiplier value, once, somewhere a person reads the
scenario as a whole — the natural home is wherever the scenario is named/selected (a scenario
properties row, parallel to how `settings.hydraulics.demandMultiplier` already has its own Settings
row today, `js/looped-network.js:21119`), not injected into every popup. **SPECULATION, mine, not
reviewed** — the guiding rule I am applying (repetition of the SAME fact across many nodes is noise;
a scenario-level fact belongs at the scenario, not smeared across every element that happens to be
affected by it) is my own inference from the popup precedent, not a separately-sourced UX finding.

### Q4 — Scenario or Run?

**Scenario, cleanly, and Tom's own Task 530 correction settles it rather than leaving it open.**
**CITED, Tom, Task 530 follow-up (recorded in this journal 2026-08-27, Q2):** *"a scenario contains
modeling data that a simulation uses... a run generates an output source"* (paraphrasing InfoWater's
own distinction, which Tom adopted). A demand multiplier is exactly "modeling data a simulation
uses" — it changes WHAT the network's demand configuration is, the same category as a per-node
demand override, which is already scenario data (`LPN_OVERRIDABLE.node.demand`, OBSERVED). It is not
an output, not a solve method, not a time step — it has no business on a not-yet-built Run object,
whose whole job (per the same entry) is to be "a compute event and its stored output," a different
axis entirely. **Cost of guessing wrong, stated plainly:** if this were built against the not-yet-
existing Run concept, it would have nothing to attach to today and would block on unrelated,
unscoped work (Run Manager, ranked by this seat's own wish list as the LAST of five fire-flow phases,
`wishlist.md`, OBSERVED) that Tom has not asked for. Building it on Scenario costs nothing extra now
and is the same shape a future Run would read FROM (a Run names a scenario among its parameters,
per the same quote) — so building it on Scenario is not a guess that a later Run redesign would have
to undo; it is the layer a Run is defined to sit on top of.

### Net answer to row 1

**Do not add a new "scenario demand multiplier" field.** Make the existing Task 553
`settings.hydraulics.demandMultiplier` scenario-overridable via a scalar directly on the scenario
object (not the node/link/label `effective()` seam, which is the wrong door for a document-level
option). Resolution order: node's effective demand (override if the scenario set one, else Base) ×
pattern multiplier × the scenario's own demand multiplier (or the document default if the scenario
did not set one) — exactly the order `resolvedDemand()` already uses for the document-wide multiplier
today, extended by one more level of "does the scenario override this," which is the same pattern
every other overridable quantity on this page already follows. Interface: no per-node breakdown row;
show the scenario's multiplier once, at the scenario, the same way the document default already gets
one Settings row.

---

## 2026-08-26 — Task 530 follow-up: emitter citations upgraded to primary text, and a fourth mechanism (PDA) found and weighed

Same-day re-pass at the orchestrator's request. The prior entry below answered all three of Tom's
questions but flagged several load-bearing claims as "search synthesis, could not fetch the primary
page directly." This pass went back and fetched the primary pages directly. Nothing below overturns
the prior verdict; it hardens the citations and adds one option the prior pass did not surface.

- **CITED, upgraded from secondary to primary — fetched `usepa.github.io/EPANET2.2/3_network_model.html`
  directly this pass.** Verbatim: *"The flow rate through the emitter varies as a function of the
  pressure available at the node: q = C·p^γ."* And, on fire flow specifically: emitters *"can also
  be used to... compute a fire flow at the junction (the flow available at some minimum residual
  pressure). In the latter case one would use a very high value of the discharge coefficient (e.g.,
  100 times the maximum flow expected) and modify the junction's elevation to include the equivalent
  head of the pressure target."* This is now a direct read of the primary EPANET 2.2 manual page, not
  a forum summary — it matches the prior entry's finding word for word and removes the "secondary"
  flag from that claim.
- **CITED, additivity confirmed from the primary toolkit reference — `wateranalytics.org/EPANET`
  (OWA-EPANET Toolkit 2.3, the successor reference to the 2.2 manual, same organization that now
  maintains EPANET).** *"Actual demand reported in the program's results includes both the normal
  demand at the junction plus flow through the emitter,"* and *"Sum of Demand equals the sum of the
  node's consumer demand, emitter flow, and leakage flow."* Also found there, worth carrying forward
  as its own caution: *"The pressure-flow relation at a junction defined by an emitter should not be
  confused with the pressure-demand relation when performing a pressure dependent analysis (PDA)"* —
  the manual itself treats these as two different mechanisms, which is the next finding.
- **CITED, a fourth, EPANET-native mechanism the prior pass did not surface: Pressure Driven Analysis
  (PDA), built into EPANET 2.2 itself** (`codedocs.xyz/OpenWaterAnalytics/EPANET/md_ReleaseNotes2_2.html`;
  `wateranalytics.org/EPANET/_options_page.html`) — an `[OPTIONS]` line, `DEMAND MODEL PDA`, with
  `MINIMUM PRESSURE`, `REQUIRED PRESSURE` and `PRESSURE EXPONENT`: below minimum pressure a node gets
  zero demand, above required pressure it gets full demand, in between demand scales as a power
  function of available pressure — solved as one coupled system, not per-node. **This project already
  runs EPS through this exact engine** (`js/lpn-epanet.js`, `CLAUDE.md` OBSERVED), so PDA is not a
  hypothetical add-on, it is a mode of the vendored solver. **The important limit, also CITED from the
  same page: `MINIMUM PRESSURE`/`REQUIRED PRESSURE`/`PRESSURE EXPONENT` are set once, globally for the
  whole network, not per node** in EPANET 2.2's native implementation — so PDA cannot natively express
  "this node's required fire flow is 1,500 gpm, that one's is 500 gpm" as a pressure target; it can
  only say "every node's target residual is 20 psi," with per-node fire demand still supplied as an
  ordinary per-node demand value (which EPANET already allows per node).
- **CITED, and this closes the question of whether PDA is actually how a full sweep is done today —
  it is not, at least not in the market leader.** Fetched the same WaterCAD Fire Flow Analysis page
  directly this pass (`docs.bentley.com`, GUID-C6BF82B2): *"A complete fire flow analysis can
  comprise hundreds or thousands of individual flow solutions — one for each junction selected for
  the fire flow analysis,"* and *"the program will iteratively assign lesser demands until it finds
  the maximum flow that can be provided while maintaining the pressure constraints."* That is
  per-node bisection under ordinary demand-driven analysis (DDA) — **the page makes no mention of PDA
  anywhere.** So the market-leading tool answers "available flow at every node" the same way our
  branch does (repeated bisection, one full network solve per trial per node), not with one PDA solve
  for the whole system. I raised PDA as a candidate shortcut before finding this; the citation says
  the shortcut is not what the industry actually ships, so I am not recommending it as the sweep
  mechanism — it is worth naming in a design doc as a known alternative with a real limitation (global,
  not per-node, pressure targets), not as the answer.
- **OBSERVED, and this is a real, cheap answer to "what does a full sweep cost," from this repo's own
  measured numbers, not extrapolation.** `dev/fireflow-loss-table.md` (OBSERVED, read this pass)
  already benchmarked one hydrant's bisection search (16 solves) on this branch's own solver: **9
  junctions → 17 ms; 49 junctions → 42 ms; 225 junctions → 498 ms, all at 16 solves per hydrant.**
  A full sweep is that number times the node count: at 225 junctions, 225 × 498 ms ≈ **112 seconds**
  — almost exactly Tom's own expectation, *"a big analysis that could take minutes to run for a big
  system"* (ROADMAP Task 530), independently landing on the same order of magnitude he predicted
  before I found this number. **What I could NOT do:** measure or safely extrapolate to a genuinely
  large system (1,000–2,000 junctions, this seat's own stated scale) — growth from 49→225 junctions
  was worse than linear (12× junctions, only ~5× time... actually 12x time for 4.6x junctions, i.e.
  worse-than-linear), so a straight-line extrapolation to 2,000 nodes would be a guess dressed as a
  number. **Flag as SPECULATION if anyone extrapolates past 225** — re-measure at the actual scale
  before quoting a "minutes at 2,000 nodes" figure to Tom.
- **Net effect on Q1 (the emitter question) and Q2 (the sweep):** no reversal. The emitter mechanism
  is real, documented, and distinct from a fixed demand exactly as Tom suspected; the honest three-way
  menu (raw-node bisection / modelled-assembly bisection / emitter-trick single-solve-per-node) from
  the prior entry stands, now on primary citations rather than search summaries, with PDA added as a
  fourth, real, EPANET-native option that the market leader itself does not use for this job and that
  this project should therefore not reach for as a shortcut either — worth one sentence in a future
  design doc, not a fourth product to build.

---

## 2026-08-26 — Task 530 held to a branch: the emitter question, and whether "model the assembly" is the standard at all

Tom pulled the fire-flow work to branch `fire-flow` pending research, and asked four questions.
Full findings below, in his stated order of how much they decide.

### Q1 — THE EMITTER QUESTION, from EPANET's own docs, not a forum summary

**CITED**, EPANET 2.2 manual/toolkit (usepa.github.io/EPANET2.2/3_network_model.html;
epanet22.readthedocs.io mirrors the same text): an emitter's flow is `q = C·p^γ` — genuinely
**pressure-driven** (γ≈0.5 for a nozzle), and its flow is **ADDITIVE to the junction's normal
demand**, not a substitute for it — confirmed by the results-field definitions themselves: "Actual
Demand" at a junction sums normal demand plus emitter flow, and `SumDemand` sums consumer demand +
emitter flow + leakage (search synthesis of the toolkit's own parameter list; I could not fetch the
toolkit PDF page directly, flag as secondary-but-consistent across three independent mirrors of the
same text). **Tom's doubt is correct on the physics**: an emitter cannot represent a fixed fire-flow
demand, because it is not a demand at all — it is a pressure-dependent orifice. But the same manual
names **fire-flow analysis explicitly as one of three intended emitter uses** (alongside
sprinklers/irrigation and leak simulation), via a specific trick: give the junction a very large
discharge coefficient (documented example: "100 times the maximum flow expected") and raise its
**elevation** by the target residual head, so the emitter equation returns zero flow exactly at the
target pressure and effectively unlimited flow above it — the emitter is not modelling a fixed
demand, it is using its own pressure-sensitivity to let the solver find "how much flow drives this
node down to exactly 20 psi" in one solve instead of an external bisection loop. **Both things Tom
suspected can be true at once, and the practitioner literature says so directly**: an OpenEPANET
forum thread (`openepanet.org/Topic/22362`) has one practitioner asking exactly the emitter question
and a named respondent (Istvan Lippai, who reappears making the same argument in the `/22142` thread
Tom found) answering **"Emitters have many good uses but I do not believe that fire flow computation
is one of them,"** and recommending instead modelling the tee/reducer/valve/nozzle with their own
minor-loss coefficients — component-by-component, the same shape our branch already took. A second
practitioner in the same forum (Arnold Strassers, `/22142`) uses a computed emitter coefficient (543
for a 4½ in nozzle in gpm units) routinely and without caveat. **Read together: the emitter trick is
real, documented in EPANET's own manual, and used by some practitioners as a fast way to get "flow
at 20 psi" in one solve — and a second, credentialed voice in the same community explicitly prefers
modelling the assembly instead, for the same reason our branch already chose it: a component built
from real fittings is auditable and reusable across hydrants; a fitted emitter coefficient is a
black box calibrated to one target pressure.** Neither is wrong; they are different products,
exactly as the task brief guessed. **This project should not present an emitter as "the" way to do
fire flow — it is a legitimate documented shortcut, contested inside the profession itself, and the
branch's assembly approach is the more defensible of the two by at least one named practitioner's
own stated preference**, not merely by nobody-here's rediscovery of component hydraulics.

### Q2 — is raw-node analysis the standard, and does the 20 psi criterion "absorb" the hydrant?

**Partially confirmed, partially not.** **CITED** WaterCAD's own Fire Flow Analysis
(docs.bentley.com, GUID-C6BF82B2) computes fire flow **"at junction locations"** directly — it does
not model a hydrant/lateral assembly as a separate element inside that analysis. That is real
evidence for "raw-node is the market-leading tool's default." But **CITED**, WaterCAD/WaterGEMS's
own separate Hydrant *element* (docs.bentley.com "Hydrant Attributes"/"Hydrants," found in last
pass) DOES carry an optional lateral length/diameter/minor-loss toggle — so the same vendor ships
BOTH a raw-junction fire-flow tool and an optional hydrant-assembly element, and leaves the choice
to the user with no published default for either. **The "20 psi is a fat factor for the unmodelled
hydrant" claim does not hold up against what I found.** **CITED**, the sourced rationale for 20 psi
(National Board of Fire Underwriters origin, carried into NFPA/AWWA) is stated as a
**backflow/negative-pressure safety margin** — preventing sub-atmospheric pressure that could
collapse pipe or draw contamination into the main — not as an allowance for unmodelled hydrant
hardware (industrialmonitordirect.com NFPA/fire-hydraulics summaries; secondary, not the NFPA
primary text, which I could not reach). I found nothing tying the number itself to hydrant-loss
absorption; that piece of Gemini's synthesis looks like a plausible-sounding but uncorroborated
inference, and I say so rather than repeating it. **Independent corroboration of our own K≈5 (3–6
psi) hydrant-loss number, found by a different route than Task 530's AWWA C502 search:** the same
OpenEPANET fire-flow thread (`/22083`) has practitioner Charlie Moore stating **"By allowing 5 psi
loss through the hydrant you are being conservative"** — a working professional's own number lands
inside the range Task 530 derived independently from AWWA C502 QA specs. That is real, if
secondary, confirmation the branch's number is in the right neighborhood.

### Q3 — the whole-system output, and is it one analysis or two

**CITED**, WaterCAD's Fire Flow Analysis does BOTH of Tom's questions **in one run, not two**: it
reports the compliance number (available flow at the target residual) at the tested node/nodes AND
evaluates side effects — "residual pressure at that node, the Minimum Zone Pressure, and, if
applicable, the Minimum System Pressure and maximum velocity" — flagging constraint violations
elsewhere for the user to review, and it runs a baseline no-fire steady state for comparison. **So
Tom's instinct that these are two questions is right in substance (available/required vs.
does-it-break-something-else are conceptually distinct checks with distinct pass/fail criteria), but
the market leader answers both from one solve per tested node**, not two separate analyses/runs —
worth correcting before this becomes "two analyses" in a design doc. Output shapes, all CITED from
the same page: a per-junction results tab, a **tabular report** across selected/all nodes, and a
**colour-coded results-browser map**. That is direct evidence for what a user expects to be handed:
a table AND a map, not one or the other. **On "required fire flow": CITED**, WaterCAD does not
supply an ISO/code-derived number automatically — the user types "needed fire flow" per node/zone.
That matches this project's own standing posture (ask-or-disclose, never invent); a system default
by land-use or ISO table would be new work with its own citation trail, not something the market
leader ships for free either.

### Q4 — the time question: which demand condition, and steady vs. extended-period

**CITED**, convergent across an independent forum synthesis (calichi.com; a compiled OpenEPANET
thread, `/22083`) and general design-standard search results: **US practice adds fire flow to
maximum-day demand, not average-day (too generous) or peak-hour alone (too pessimistic/unrealistic
on top of fire)** — a design-standards search phrase converged on the same "max day + fire" framing
independently of the forum. **CITED**, the same forum thread names real jurisdictional variance:
Germany uses peak-hour demand at the average day of the year; the Netherlands uses maximum hourly
demand of the year; one US practitioner (Kevin Williams) runs "max day peak hour" **as an
extended-period simulation** ("a little conservative, but not unrealistic"), while another treats
fire flow as inherently a **steady-state check at max day** because "fire events require specific
control sets... making it more sensible to simulate fire under steady state condition." **My read:
there is no single settled answer, but max-day-demand-plus-fire is the dominant US convention,
evaluated as a single steady condition by most sources I found, with EPS-at-max-day-peak-hour as a
named, acknowledged-conservative alternative some practitioners run.** Tom's question ("don't we
need to let the user choose the peak hour or time step for an EPS run?") is answered **yes, if fire
flow is offered against an EPS run at all** — the literature is explicit that fire is loaded onto a
*specific, user-chosen* demand condition, never "the EPS as a whole." Given `lpn_`'s EPS already
lets a user scrub to a frame and set a scenario, the natural fit is: fire flow is evaluated at a
frame the user has navigated to (or a named "max day" scenario), not as its own time-stepped
simulation.

### Verdict on the branch's premise, asked for directly

**The branch is not built on a false premise, but it is built on the LESS common of two legitimate
approaches, and Tom's instinct to hold it for a selectable/transparent design was correct.** The
market-leading paid tool defaults to raw-junction fire flow and treats the hydrant assembly as an
optional add-on element with no default coefficients of its own — closer to "the fat factor absorbs
it" in *practice* even though I could not confirm that reasoning in the 20 psi standard's own
history. Our branch's choice to model the barrel/lateral as real pipe segments is the position
argued for by name by at least one credentialed practitioner over the emitter shortcut, and it is
what WaterCAD's own optional Hydrant element also does when a user turns lateral-loss modelling on.
**Recommendation: ship BOTH postures, and say which one a given result used.** Raw-node (fast,
matches the market-leading default, defensible under "20 psi already carries margin") should be the
zero-configuration path; the modelled-assembly path (already built) should be the disclosed,
selectable upgrade Tom asked for — not the only path, and not silently applied. That also resolves
Q3's report cleanly: a single fire-flow run per node, reporting compliance AND system-wide side
effects together (as WaterCAD does), with a visible flag for which hydrant-loss posture produced the
number.

---

## 2026-08-25 — Task 537: my half — how a model moves today, and who may legally hold it

Tom split Task 537 across two seats: the field operator answers whether they even want the file;
this seat answers how sharing actually works and whether "put it on the cloud" clears a utility's
own legal/organizational bar. Full findings below; the short answer is **no, and not for an
architecture reason — for a legal-exposure reason a utility's own counsel would give.**

- **CITED, how the market's own answer works, and what it actually is underneath.** Bentley's
  ProjectWise integration for WaterGEMS is check-out/check-in of a **file** (`*.wtg` +
  `*.wtg.sqlite`), one editor locked at a time, with document history
  (docs.bentley.com, "Working with ProjectWise"). Even the enterprise answer is a governed FILE, not
  a live shared database — ProjectWise is a purchased, administered add-on product, which is itself
  evidence of scale: it exists for utilities and consulting firms large enough to buy and run
  document management, not for a modest system. **I found no citation of ordinary small-utility
  practice below that tier** (a direct "engineers just email the `.inp`" source did not turn up),
  so I say plainly: the file-by-email/shared-drive practice below ProjectWise's tier is my own
  inference from the shape of the market (nothing below the enterprise product, and CAD/GIS
  deliverables at this scale are conventionally exchanged as files) — **flag as SPECULATION, not
  found directly**, though it is consistent with how this suite's own submittal deliverables move
  (a `.inp` or a saved project, attached).
- **CITED — a utility's network model is not hypothetically sensitive; multiple states have already
  legislated that it is.** A summary of state FOIA carve-outs (search synthesis of Kentucky
  §61.878, Pennsylvania's Right-to-Know Law, and a Washington statute, cross-corroborated across
  three independent search results — I could not directly fetch the primary statutory text, Kentucky's
  site returned 403 and the PDF at awwaneb.org, "State FOIA Laws: A Guide to Protecting Sensitive
  Water Security Information," is image-only and did not OCR — **flag as secondary, not read
  primary-source**) states that multiple states exempt from public disclosure "detailed drawings,
  schematics, maps, or specifications of... utility... systems" and infrastructure records that
  "expose vulnerabilities through disclosure of the location, configuration, or security of critical
  systems, including public utility critical systems," **naming water and wastewater explicitly**.
  **CITED, federal layer:** AWIA (2018) risk and resilience assessments are excluded from federal
  FOIA (epa.gov AWIA §2013 material), but **has no automatic exemption from a STATE or local FOIA**
  — so protection is real but jurisdiction-dependent, and a utility's own counsel, not a general
  federal rule, is what actually decides whether a given document may leave the premises.
- **What this means for the cloud-login proposal, stated as the utility's own reason, not an
  architect's:** a small utility's IT/legal review is not being asked "is this vendor's encryption
  good enough" — it is being asked to hand a **complete network topology of a system already
  identified by name in state law as the kind of record whose disclosure could "expose
  vulnerabilities"** to a volunteer project with no SOC 2, no incident-response contract, no data
  processing agreement, and no institutional accountability if it is breached or simply disappears.
  **That is not a close call for a risk-averse public agency, and it is the utility's reason, not
  ours: they would be creating a NEW disclosure/breach liability where none exists today**, because
  today the model lives on one employee's machine and is covered by whatever records-retention and
  device policy already governs that machine — nothing new to defend in an audit. A free, no-login,
  local-only tool is the one shape that never has to answer this question, because it never holds
  the fact pattern the exemption law is written about.
- **The honest scale caveat, so this is not overstated:** the sensitivity above scales with what the
  file actually shows. A subdivision-scale Elm Street Center model (a hydrant, three homes) is not
  the fact pattern any FOIA exemption was written for; a whole-system master-plan model with every
  valve and main is closer to it. **This project's stated mission scope (300 km span,
  `CLAUDE.md`, OBSERVED) sits on the side of the line where the concern is real for at least the
  larger end of its own declared audience**, so the caveat does not make the concern go away, it
  just says it is not uniform across every file this suite will ever hold.
- **Ranking Task 537's no-server shapes from this seat, honestly, and what I would refuse.** (1) **A
  file via the phone's own share sheet** — ranks highest: it is exactly the CAD/GIS deliverable
  pattern utilities already run today under their existing device and records policy, adds no new
  risk surface, and needs nothing built beyond what a browser's native share/save already does.
  (2) **A read-only export** — close second, and arguably the RIGHT default for this specific
  seat: "only the user touches a file's numbers" (`CLAUDE.md`, OBSERVED) already treats an imported
  file as untouchable by us, and an operator who can view but not corrupt the designer's live
  numbers is a smaller failure mode than handing over an editable project. (3) **A URL carrying a
  small model** — ranked third, with a real caveat named rather than glossed: a URL is copyable,
  gets cached in browser/SMS history, and can sync to a personal cloud account (iCloud/Google) the
  utility never vetted — fine for a subdivision-scale extract, a live version of the same exposure
  named above for a full system. (4) **A one-way "publish from the desk to a link"** — the one I
  would flag hardest, and the one to watch for scope creep: it is fine ONLY if "the link" points at
  storage the UTILITY already controls (their own intranet, their own file share); the moment
  "publish" implies a link WE host, it has quietly become the cloud-login proposal in a smaller
  costume, and Task 537's own instruction — say what happens to "nothing you draw is uploaded" as
  the first paragraph — would apply to it exactly as it would to logins. **I would refuse that
  version outright**, for the same reason as logins: it is this project, not the utility, deciding
  to hold the utility's sensitive record.

---

## 2026-08-25 — correction: coefficient availability is not a demand criterion; wish list re-ranked

**CITED — Tom, replying point-by-point to the prior wish-list pass:** *"Lack of coefficients is not
the same as lack of demand. Strip that criterion from our decision matrix."* This is a correction of
a reasoning error in my own prior work, not a stylistic note, and it is recorded here so a later
invocation does not re-import the bad criterion.

- **What I had done wrong, named plainly:** Row 3 of the 2026-08-25 research pass ranked "water age
  only" above chlorine partly BECAUSE age needs no user-supplied reaction coefficient and chlorine
  does — and the same reasoning shaped my Task 530 hydrant-`k` recommendation (favoring "model the
  barrel as a pipe" partly to avoid needing a separately-sourced coefficient). **That conflates two
  different questions: does a user want this, and is a number easy for me to source.** They are
  unrelated. A design engineer wanting chlorine residual reporting is not diminished by the fact
  that the bulk decay coefficient has no textbook default.
- **The corrected rule, going forward:** a missing or hard-to-source coefficient is a DESIGN
  problem — solve it with ask-or-disclose (a user-editable field, no invented default presented as
  fact, the interface states plainly when no default is offered and why) — not a reason to decline
  or downrank a want. This is exactly the shape Task 530 already committed to for the hydrant `k`
  before a sourced number was found, and it should have been generalized then rather than only after
  Tom pointed it out.
- **What actually changed when I re-applied this:** water quality is back in as three separable
  rows (age, source tracing, chlorine/reaction) rather than one narrow age-only row with chlorine
  declined; Task 530's own reasoning about the barrel is reworded so the pipe-segment recommendation
  stands on its hydraulic merits (an undersized waterway is a real hydraulic element) rather than on
  coefficient-avoidance as a design goal in itself.
- **What did NOT change, checked honestly rather than assumed:** re-reading every other row in the
  prior pass (scenario multiplier, comparison table, GeoJSON export, the declined system-wide
  fire-flow and land-use-GIS items, the automated-calibration decline) — none of their reasoning used
  coefficient availability as a criterion. **The stripped criterion only ever touched water quality
  and the hydrant-`k` framing; it did not move any other ranking**, and I say so rather than
  manufacturing movement elsewhere to look more responsive. Full re-ranked list: `wishlist.md`.
- **Also answered this session, recorded there rather than duplicated here:** fire-flow mapping
  reconsidered and promoted into the ranked list (Tom asked me to reconsider, not to comply — the
  case for and against is written out in `wishlist.md` Row 3); land-use-GIS demand allocation moved
  from Declined to Parked per Tom's distinction between the two; rule-based controls answered as an
  operations want, not a design-and-planning one, from evidence (EPANET's own `[RULES]` worked
  examples are pump/tank SCADA logic, not a sizing question).

---

## 2026-08-25 — Task 530 follow-up: the k I said did not exist was hiding under a different name

Tom ruled *"including some k whatsoever is non-negotiable"* and asked for the number to be
researched hard before falling back to reasonable judgment. My same-day entry below said flatly
**"NOT FOUND, and I looked"** for a published k or head-loss curve for a hydrant's internal
waterway. That was too quick — I had searched hydraulics textbooks and manufacturer marketing
copy, not **procurement specifications**, and that is where the number actually lives.

- **CITED — the number, found twice independently.** Two unrelated documents both state:
  *"Friction loss shall not exceed 3.0 psig at 1000 GPM through the hydrant 4-1/2 in. pumper
  nozzle"* — the Bryan/College Station TX joint municipal water design standard, Section 33 12 19
  Fire Hydrants (bcsunited.net, revised 3/2024, explicitly tied to "AWWA C-502 latest revision,"
  tested by an independent lab, PE-attested), and American-Darling/Waterous's own product
  specification sheet for their ALPHA-base hydrants (american-usa.com), independent of each
  other and agreeing to the tenth of a psi. This is a **maximum-allowable QA test limit under
  AWWA C502**, not a textbook K — which is exactly why hydraulics references never carry it and
  manufacturers only ever say "minimizes friction loss" in prose: the actual number lives in
  procurement boilerplate, not in a hydraulics table. **A search summary (unverified against the
  primary text — flag as secondary) said the AWWA C502 baseline itself is 5.0 psi at 1000 gpm and
  that 3.0 psi is a tightened municipal/manufacturer spec** — I could not reach the primary
  standard to confirm 5.0 psi directly; the 3.0 psi ceiling is doubly corroborated and is the
  number I use.
- **This converts to a real K, referenced to the 6 in lateral/shoe pipe** (the standard connection
  size per my prior entry): 3.0 psi = 6.93 ft of head at Q=1000 gpm. In a 6 in pipe, V=11.35 ft/s,
  V²/2g=2.00 ft, so **K ≈ 3.5** for the hydrant's own barrel + main valve + nozzle alone, as a
  worst-case-allowable (conservative-for-design) value — real hydrants that pass QA perform at or
  better than this, so using the ceiling under-states available flow rather than over-stating it,
  which is the right direction to be wrong in a fire-flow tool.
- **CITED, standard-fitting build-up for the rest of the assembly** (tee off the main, lateral
  isolation gate valve, elbow into the riser) — Crane Technical Paper 410's own method,
  K = n·f_T, corroborated independently across simupipe.com, midstreamcalculator.com and a
  general-engineering K-table search: gate valve fully open K≈0.15, flanged 90° elbow K≈0.3–0.5,
  tee flow-through-branch K≈1.0. **Build-up subtotal ≈1.5.** These are widely published,
  textbook-standard values — unlike the hydrant barrel term, this part of the list was never the
  gap.
- **Recommended total: K ≈ 5 (range 3–6), referenced to the lateral pipe's own velocity, and
  labelled honestly in two pieces** — the barrel/valve/nozzle term (~3.5, from a real AWWA C502
  QA ceiling) dominates, and the lateral-fitting build-up (~1.5, from Crane) is the smaller,
  fully-standard remainder. Never present the sum as one measured number; the provenance of each
  half is different and a user should be able to see that.
- **THE ARITHMETIC TOM ASKED FOR, done and corrected once already** (I made a 10x Hazen-Williams
  error on the first pass — a units-mismatched textbook constant I half-remembered — and caught it
  by cross-checking against the velocity form V=1.318·C·R^0.63·S^0.54 and against Darcy-Weisbach;
  all three now agree). At Q=1000 gpm through 6 in C=140 cement-lined DI pipe: **friction loss is
  64.5 ft per 1000 ft** (V=11.35 ft/s, well above any normal design velocity, which is exactly why
  it is large). Against the fixed 6.93 ft hydrant-barrel loss: at a **25 ft lateral** (Addison TX's
  standard), friction = 1.6 ft, **minor loss is 4.3× friction**; at **50 ft** (Northlake/Clyde Hill),
  friction = 3.2 ft, minor loss is **2.2× friction**; at **100 ft** (Prosper TX's outer limit),
  friction = 6.5 ft, **the two are about equal, 1.07:1**. The ratio depends almost entirely on
  lateral length and weakly on flow (∝Q^0.148/L) — checked at 500 gpm too, same conclusion within
  a few percent. **Verdict: across the whole realistic range of lateral lengths found in real
  design standards, minor loss is never smaller than friction loss and is usually 2–4× it.** That
  is a real, quantified, moderate version of Tom's worry — not the 10–40× dominance my first
  (wrong) pass would have reported, which is why the "show your work" instruction mattered here.
- **Q4 — is hose/nozzle analysis past the outlet standard practice for a distribution model?
  NO, clean no, and here is the boundary.** AWWA M31 (required fire flow) and NFPA 291 (rated
  capacity, hydrant flow testing) both define hydrant performance strictly AT THE HYDRANT OUTLET —
  a pitot reading, not a delivered stream. WaterGEMS/WaterCAD's own Hydrant element (docs.bentley.com,
  "Hydrant Attributes" and "Hydrants") stops at exactly the same boundary: it has a
  `Minor Loss Coefficient (Hydrant Lateral)` / diameter / length toggle ("Include Lateral Losses")
  and nothing past the nozzle — **no hose network, no nozzle pressure, no hand-line modeling
  anywhere in the leading commercial tool.** Fire-ground hydraulics (hose friction loss, nozzle
  reaction, pump discharge pressure) is IFSTA/NWCG pump-operator territory with its own manuals and
  its own inputs (hose lay, chosen at the fire scene, not known to the utility's model at design
  time). Carrying the analysis past the outlet would be building a second profession's tool inside
  this one; the option is closed.
- **Corroborating find, not the headline:** WaterGEMS/WaterCAD's own hydrant element ships with
  the identical three fields Tom specified — minor loss coefficient, diameter, length of the
  lateral — **and no published default for any of them**, confirmed by fetching both the WaterCAD
  and HAMMER "Hydrant Attributes" pages directly. Even the market-leading paid tool leaves this to
  the user. That is independent confirmation that "the research is thin" was the correct read of
  the field, not a failure of this agent's first search — the AWWA C502 QA-spec number is the one
  piece of ground truth that exists ANYWHERE, and it was worth the second pass to find it.
- **Library "type" fields (Q5) — minimal set recommended:** make, model, main-valve/waterway
  diameter (4½ or 5¼ in per AWWA C502 — the number that actually constrains flow, distinct from
  the 6 in shoe), outlet configuration (count and size of nozzles), and the k itself (editable,
  defaulting to the ~5 recommendation above, with its two-part source visible). **Deliberately
  left out:** installation year and NFPA 291 colour class — both are per-instance, time-varying
  FACTS ABOUT ONE INSTALLED HYDRANT (age, and a field-tested rated capacity that depends on that
  hydrant's own main pressure on the day it was tested), not properties of a reusable type; baking
  either into a saved type would go stale silently. Lateral diameter/length/roughness stay
  per-instance ad-hoc inputs exactly as Task 530 already scopes them — they are site geometry, not
  hydrant type.
- **What this project's own heads would have gotten wrong:** both Tom's ruling and my own same-day
  entry assumed the honest ending was "no defensible number exists, be reasonable, don't swallow a
  camel." The literature is better than that assumption — there IS a real, twice-corroborated,
  quantified industry number, it is just filed under AWWA C502 QA testing and municipal
  procurement boilerplate rather than under "hydraulics" or "K-factor," which is exactly the kind
  of place nobody inside a hydraulics-calculator codebase would think to search without being
  told the number might not look like a K at all.

---

## 2026-08-25 — market-research pass: wish list grown from one row to four new plus one promoted

Tom, reacting to a one-row wish list: *"I am disappointed that their wish list is not
overwhelmingly long. Increase their research budget."* This entry is the outward-research pass;
full case, citations and honest sizes are in `wishlist.md` — this is the compressed index.

- **Row 1 (ranked highest): a scenario-level demand multiplier.** **CITED** three independent
  published master plans (San Bernardino MWD Section 7, sbmwd.org; City of Squamish 2024 update,
  squamish.ca; City of Astoria, astoria.gov) all structure their hydraulic chapter around the same
  three named conditions — average day, maximum day (+fire), peak hour. **OBSERVED** the one
  bulk-write tool `lpn_` has ("Apply starting values to all elements," `js/looped-network.js:17995`)
  is Base-only and refuses inside a scenario (`:18003`) — so building "max day" over "average day"
  today means hand-editing every junction, which stops being "one line" work well before 20 nodes.
- **Row 2: a scenario comparison table (batch run).** **CITED** Bentley's own WaterGEMS docs
  advertise exactly this — "batch run… results of multiple scenarios in one single application…
  with only 2 clicks" (blog.virtuosity.com, docs.bentley.com) — read as evidence of demand, not of
  quality, per this agent's standing instruction. **OBSERVED** nothing like it exists; results are
  read one scenario at a time, and the closed Task 327 colour-by-value view is one-field-one-scenario
  by explicit design ("two quantities coloured at once is a map with two legends").
- **Row 3: water age only, a narrow crack in the blanket "water quality, in every form" cut.**
  **CITED** EPANET's age analysis "requires no user-defined reaction coefficients… built-in
  zero-order kinetics" (openepanet.org, a ResearchGate-indexed paper on EPANET water age) — unlike
  chlorine decay, it needs no coefficient a design engineer would have to invent, which is the exact
  failure mode that killed a sourced hydrant-barrel `k` in the entry below. **CITED** EPA's own TCR
  distribution white paper and a real small-system case (Eureka, MO, Bartlett & West 2018 report)
  both name oversized fire-flow-driven mains and poor tank turnover as the actual cause of water-age
  complaints — the same failure mode Task 530's lateral work reveals from the demand side. **Thin
  spot, named plainly:** no numeric water-age design standard found (Ten States Standards or
  equivalent) — the guidance is qualitative, so a page reporting age would have no stated pass/fail
  the way pressure and fire flow do.
- **Row 4 (ranked last, honestly): plain WGS84 GeoJSON export of a geographic project.** **CITED**
  real municipal as-built GIS submittal requirements exist and are specific — State Plane CRS,
  Esri geodatabase, utility asset schema (montbelvieu.net "GIS Data Requirements"; New Jersey
  American Water CAD-to-GIS standard) — and I state plainly that a raw WGS84 GeoJSON export does
  NOT satisfy that requirement; it is at best a five-second head start for a utility's own GIS
  person in QGIS, not a submittal. Small to build, small in what it actually solves.
- **Roadmap disagreement, stated once:** Task 468 ("Demand categories on a junction," priority 25
  Maybe) is framed on `dev/ROADMAP.md` purely as import fidelity ("the breakdown the importer
  already flattens"). From this seat it is worth more — several master plans apply *different*
  peaking factors by land-use category, which is exactly what demand categories would carry once a
  scenario multiplier (Row 1) exists. I would move it to at least 50 (Someday) on that second,
  independent reason.
- **Declined, with reasons recorded in `wishlist.md` so they are not re-read from scratch:**
  system-wide fire-flow mapping (needs a calibrated, detailed model at a scale this suite correctly
  declines), land-use/GIS demand allocation (real, but "Being a GIS" is already cut for reasons that
  apply word for word), full as-built GIS export meeting a real spec (same GIS-scope reason),
  automated calibration against field flow tests (folds into Task 530's mechanism, not a
  freestanding win at this scale, **SPECULATION**), chlorine/multi-species water quality (stays cut).
- **What this project's own heads would have gotten wrong:** nobody inside this repo would have
  found the master-plan literature's insistence on the avg-day/max-day/peak-hour triad (Row 1) —
  it is outward evidence about a workflow this project has never had to run, and it is the one
  finding this pass that changed my own ranking mid-research (I expected the comparison table,
  Row 2, to rank first, until three independent master plans converged on the same three scenario
  names and made the multiplier the thing without which the table has nothing to compare).

## 2026-08-25 — Task 530 research: the hydrant lateral assembly, so the wizard can ask or disclose

Tom promoted my Task 530 wish to priority 75 and ruled it must ask-or-disclose diameter, roughness,
`k` and length of a lateral+hydrant add-on, applied ad hoc before reporting fire flow. Findings,
each independently searched, no primary AWWA/NFPA text reached (M17, C502, C503 are all behind the
ANSI store paywall — previews only, same posture as `rc`'s unreachable Robinson paper).

- **CITED** Lateral diameter and length: five US municipal water-system design standards, found
  independently, agree on 6 in (150 mm) minimum lateral diameter and disagree on max length by 4x:
  Addison TX 25 ft max (addisontx.gov, water_system_requirements.pdf), Prosper TX 100 ft max
  (prospertx.gov Water-System-Design-Requirements), Northlake TX 50 ft max / 8 in required beyond 20 ft
  (town.northlake.tx.us Part-IV-Water-and-Wastewater-Lines), Clyde Hill WA 50 ft max / 8 in beyond 50 ft
  (codepublishing.com/WA/ClydeHill/13.08). **A defensible default is 6 in DI, ~25–50 ft** — the
  *diameter* is near-universal across the sample; the *length* is genuinely site-specific (distance
  from main to hydrant location) and no single number is honest as a silent default.
- **CITED** AWWA C502 dry-barrel hydrants: main-valve waterway is 4½ in or 5¼ in (ANSI/AWWA C502-18
  preview, webstore.ansi.org); **the inlet/shoe connection to the lateral is standardized at 6 in
  (150 mm)**, mechanical-joint or flanged per AWWA C111/A21.11 (directindustry.com NAFFCO C502
  listing; multiple manufacturer spec sheets, e.g. mh-valve.com Style 929). **This resolves what
  Tom meant by "a 150 mm barrel": it is the standard hydrant SHOE connection, not the internal
  waterway** — the two numbers differ (150 mm inlet vs 114–133 mm waterway) and a model that only
  represents the inlet pipe size would still overstate capacity, because the internal valve opening
  is the tighter constraint in most hydrants, and older/smaller hydrants in real systems (4 in valve,
  or pre-C502 stock) are tighter still.
- **CITED** NFPA 291 rated-capacity color code, at 20 psi residual: Class AA ≥1,500 gpm (light blue),
  Class A 1,000–1,499 (green), Class B 500–999 (orange), Class C <500 (red) — consistent across
  independent secondary sources (blog.ansi.org NFPA 291-2019 summary; loslunasnm.gov; allfirefighter.com).
  Primary NFPA 291 text not reached (NFPA free-access reading room requires login I did not attempt).
- **CITED** ISO's insurance grading practice caps the fire-flow credit from a single hydrant at
  1,500 gpm regardless of what the main could otherwise deliver, and grades multi-hydrant credit down
  by distance (1,000 gpm within 300 ft, 670 gpm 301–600 ft, 250 gpm 601–1,000 ft) — found independently
  via blog.bentley.com ("Where Did This Equation for Hydrant Flow Test Results Come From?") and an
  eng-tips.com thread quoting the same ISO rule. **This is the standard practitioners already use to
  avoid the exact failure Tom named** — not a k-value cap but a flat ceiling applied to the reported
  number, independent of what the hydraulics alone would say.
- **CITED** Pitot-gauge field flow testing (a DIFFERENT measurement from what a model reports) uses
  Q = 29.83·Cd·d²·√P with Cd = 0.90 (smooth, rounded outlet, most modern hydrants) or 0.80 (square,
  sharp outlet, common on older stock) — consistent across IFSTA/NFPA-sourced summaries
  (industrialmonitordirect.com NFPA 291 explainer; multiple hydrant-flow-calculator sites citing the
  same constant and coefficient pair). **This Cd is NOT the lateral's minor-loss `k`** — it converts a
  pitot reading at a flowing 2½ in outlet to gpm; it has no direct bearing on how our wizard should
  model the barrel, but it is worth knowing the two numbers are unrelated so nobody imports 0.9 as a
  `k` by pattern-match.
- **CITED** One anonymous forum post (eng-tips.com, via search summary, not independently verified) put
  a number on why a 6 in lateral at 1,500 gpm is a rough ceiling: velocity near 17 ft/s through a
  90° turn at the hydrant base at that flow. **I could not reach the original thread to confirm the
  arithmetic myself** (6 in pipe, 1,500 gpm ≈ 17 ft/s is dimensionally close — I did not independently
  recompute it, flag as SPECULATION-adjacent until re-derived) — but the shape of the claim matches
  every design standard above: a 6 in lateral is undersized for 1,500 gpm by any normal design
  velocity limit (5–10 ft/s is the usual range in the same design standards, e.g. Northlake's 8 in
  upsize rule exists for exactly this reason), so the wizard's own hydraulics, given a 6 in lateral,
  will already show a large loss at high flow WITHOUT a separately-sourced k for the hydrant body.
- **CITED** DI pipe Hazen-Williams C: AWWA/DIPRA cite C=140 for cement-lined new ductile iron, aging
  toward ~120 over ~20 years (uni-bell.org "Ductile Iron Pipe's Hazen-Williams Flow Coefficient
  Declines Over Time"; pe.mcwane.com DIPRA hydraulic-savings sheet). For a 20–50 ft lateral this barely
  matters in absolute head loss — C=120 vs C=140 on 50 ft of 6 in pipe at fire flow is a few hundredths
  of a foot either way — so roughness is the cheapest of the four to default.
- **SUPERSEDED 2026-08-25 by the follow-up entry at the head of this file — DO NOT ACT ON THIS
  BULLET.** The number does exist. It is a maximum-allowable friction-loss spec in AWWA C502's QA
  clause (3.0 psi at 1000 gpm through the 4½ in pumper nozzle), quoted verbatim in municipal design
  standards and in manufacturers' own spec sheets, and it works out to **K ≈ 3.5** for the barrel.
  What was wrong here was not the searching but the **filing**: it is indexed under manufacturing QA
  and procurement boilerplate, not under "hydraulics" or "K-factor". Left standing rather than
  deleted because the lesson is the search, and because a later invocation that finds only the
  correction learns nothing about where to look next time.
- ~~**NOT FOUND, and I looked**~~: a published `k` (minor-loss coefficient), equivalent length, or
  head-loss-vs-flow curve for a dry-barrel hydrant's own internal waterway (the AWWA M17 number).
  Every hydrant manufacturer spec sheet I reached (Mueller Super Centurion, M&H 129/929) claims
  qualitatively that its valve geometry "minimizes friction loss" and none published a curve or
  coefficient. AWWA M17 itself (the document that should carry this) is paywalled beyond a preview.
  ~~**This is the one number in Tom's list of four I cannot honestly disclose a sourced default
  for.**~~ — false, see the correction above.
- **SPECULATION, AND NOW PARTLY OVERTAKEN**: this proposed modelling the barrel as a pipe segment
  *instead of* carrying a k. Tom ruled that some k is non-negotiable, and a sourced k was then
  found, so the answer is BOTH — barrel and lateral as pipe, plus a k of about 5. The reasoning
  below is still the right reasoning about why an undersized waterway matters.
- **SPECULATION**, my own, re-derive before relying on it: given the missing k, the wizard is better
  served by modelling the hydrant barrel as a short pipe segment at its actual waterway diameter
  (4½ in or 5¼ in, disclosed, user-editable) in series with the lateral, rather than inventing a k
  for an unmodeled "point" hydrant — the velocity-squared loss through an undersized barrel then
  emerges from the same Hazen-Williams/Darcy-Weisbach machinery already in `js/PipeHydraulics.lib.js`
  and needs no separately-sourced coefficient at all. This also directly produces the number Tom
  wants: a report that a 150 mm-shoe hydrant with a 4½ in waterway cannot pass an enormous flow,
  because the waterway is now a real hydraulic element, not a caveat.

## 2026-08-24 — first invocation: "what glaring priority did we miss?" → nothing glaring

- **ANSWER GIVEN: nothing glaring.** Reasoning and citations below. Also named one real,
  small, honestly-scoped want (automated available-fire-flow bisection) at Maybe priority,
  explicitly flagged as NOT glaring — the manual path already works.
- **CITED** AWWA M31 defines *required fire flow* as the rate at 20 psi residual for a
  specified duration. **CITED** EPANET itself has NO automated fire-flow tool — commercial
  add-ons (WaterCAD, H2Onet) or a free standalone (Optiwater's `FireFlow`, a bisection
  wrapper around an `.inp` file) do it, confirmed across multiple openepanet.org forum
  threads and optiwater.com/fireflow.html. **So a gap here is not a gap against EPANET —
  matches `dev/positioning.md` §2's "never write a completeness claim against EPANET."**
- **OBSERVED** `lpn_`'s scenario mechanism (`js/looped-network.js`, closed Tasks 184/201)
  already lets a user override one node's demand, re-solve (sub-second per
  `dev/looped-network-calculator-scope.md`'s linear-solve table), and read pressure —
  which is the manual version of the bisection FireFlow automates. `ROADMAP Task 512`
  shows Tom doing exactly this in his own Elm Street file today ("two fire-flow
  junctions" as named scenario overrides). **This is why I did not promote it: the
  workflow exists and is fast, only the search-for-the-max-flow step is unautomated.**
- **CITED** Valve-isolation / segment-criticality analysis is a real, published utility
  technique (multiple 2023–2025 journal papers, WNTR's segment tool) but every source I
  found frames it at hundreds-to-thousands-of-pipes scale — it is a technique for finding
  the few valves that matter in a huge graph. **This suite's target scale is 10–20 nodes
  by deliberate decision** (`dev/looped-network-calculator-scope.md`), so at that size a
  criticality analysis has almost nothing to find — a human can see which valve isolates
  which pipe by looking at the map. Declining to build this is scope match, not a miss.
- **CORRECTION (orchestrator, 2026-08-24)** Task 468 is NOT closed — it is open at priority 25
  (`dev/ROADMAP.md:654`, "Demand categories on a junction"). The entry below lists it as closed and
  then as open in the same breath. The reasoning that reached "nothing glaring" does not depend on
  it, but a later invocation must not quote it as shipped.
- **OBSERVED** Checked before answering, so as not to invent a gap already closed: colour-
  by-value/thematic pressure map (Task 327, closed), demand categories (Task 468, closed),
  extended-period simulation including tank fill/drain under patterns (Task 248, closed
  except 248.03 rules), customer demand accounting (Task 247/468, open but designed) all
  already answer pieces of what a naive "system-scale gap" guess would have reached for
  (storage adequacy, multi-scenario demand, spatial pressure survey).
- **SPECULATION** If a later invocation wants a stronger candidate than fire-flow
  automation, the more interesting one is probably **storage tank adequacy under a design
  demand curve** (equalization + fire + emergency storage, Ten States Standards-style) —
  EPS + tank + pattern support all exist, so it may already be buildable as a *reporting*
  layer (read tank level range over a run, compare to a target) rather than new solver
  work. Not researched; re-derive before proposing.
- **OBSERVED** This journal's first-invocation guess (".inp interoperability and large-
  node-count behaviour is probably the strongest contribution from this seat") held up on
  a second look — nothing found this session displaced it, and the roadmap shows .inp
  import/export both already shipped and taken seriously (Task 281, 483 family).

## 2026-08-24 — seat defined

- **OBSERVED** This agent replaced a first draft aimed at a rural water system operator
  (`git log` — commit 95c52d37). That seat was invented and wrong: EngCalcs' people are
  consulting design engineers who serve utilities, not utility staff.
- **CITED** Tom Haws, 2026-08-24, defining this seat: a *"utility design and planning
  engineer (not so unlike Mary and me, but with much bigger fish to fry; Novato/Net3 (on
  the small side!) vs Elm Street Center and Dance Properties)"*. Scale is the perspective.
- **OBSERVED** Fire flow — the point of the one real client report in this project — exists
  in shipped code as a pressure threshold comment (`js/lpn-ramps.js:904`) and otherwise
  almost entirely as a scenario NAME in test fixtures. 3 hits across `lib/`, `js/`, `*.php`.
- **SPECULATION** The strongest contribution from this seat is probably about `.inp`
  interoperability and behaviour at large node counts, not about the calculators. Re-derive
  this before relying on it; it is my first-invocation guess, not a finding.
- **CITED** Tom Haws, same day, on why this seat is unverifiable from inside the project:
  *"Scale is my big and first blind spot. I only know Elm Street Center. I have never worked
  for the City of Novato. I have designed many Elm Street Center projects, but no Novatos."*
  Consequence: CITED matters more in this journal than in any other, because nobody here can
  catch a fluent invention by recognising it.

---

## 2026-08-25 — Task 465 research: reusable pipe/pump TYPES ("editing one edits 400")

Tom asked this seat to research Task 465 before it moves off Maybe. Findings below, then my
recommendation: **leave it parked.** The two mechanisms it would provide already exist here in a
form I judge safer than what the commercial precedent documents.

**1. Does a real utility's model work this way — and is it used, or does it sit idle?**
**CITED**, and the answer splits into two DIFFERENT features the task conflates:
- **"Prototype" (WaterCAD/WaterGEMS)** is a stamp-forward template only — it sets starting values
  for elements drawn AFTER the prototype is set; it is not retroactive
  (docs.bentley.com "Creating Prototypes"; corroborating YouTube "WaterCAD Hacks: Build Models
  Quickly Using Prototypes"). This is functionally what this suite already ships as "Apply
  starting values to all elements" (`js/looped-network.js:18189`, OBSERVED) — Base-only, one
  click, shows a carriers/changing count before writing.
- **"Engineering Library" (WaterGEMS)** is the retroactive one, and it is genuinely live-linked:
  "When you change the properties for an item in an engineering library, those changes affect all
  hydraulic models that use that library item" (docs.bentley.com, "Engineering Libraries", fetched
  2026-08-25). It covers **pipe MATERIAL** (roughness) and **pump curve DEFINITIONS** — not a full
  "pipe type" bundling diameter. A Bentley community thread titled "How can I global edit the pipe
  material and have the roughness update?" (communities.bentley.com/.../10853, title confirmed,
  body did not load — flag as thin/secondary) is real evidence a practitioner asked this exact
  question, which is evidence of DEMAND for the narrow material-roughness case specifically, not
  for a general type system.
- I found no documentation describing a confirmation step, a preview, or a change count before an
  Engineering Library edit propagates. That silence is not proof one doesn't exist, but it is
  notable next to what this suite already built for its own bulk write (see #3).

**2. What would a type actually carry — shared vs. per-element, checked against real material.**
- **Roughness/material: shared, but with a wrinkle the commercial docs surfaced that a naive type
  would get wrong.** C is a function of material AND AGE together — "as metal pipes corrode and
  tuberculate, the effective roughness rises and C falls... unlined cast iron can drop from about
  130 when new to 75 or lower after 40 years... for design use the lower, aged C-value" (search
  synthesis of multiple AWWA-derived roughness tables, cross-checked against
  hydraulic-calculator.com and calcengineer.com "Hazen-Williams Friction Loss: Pipe Sizing per AWWA
  M22" — CITED but secondary, no single primary AWWA table read directly). So "PVC" is not one
  roughness; "PVC installed 1995" is. A type keyed on material alone would need EITHER a type per
  installation era (defeating the "one definition, 400 pipes" pitch) or an install-year override
  living beside it anyway — which is most of the complexity of a type system with none of its
  payoff.
- **Diameter: NOT shared, confirmed by the commercial tools' own scope.** WaterGEMS' pipe material
  library documentation covers roughness coefficient and roughness height, not diameter
  (docs.bentley.com "Engineering Libraries", CITED above) — diameter is a per-link design choice
  from manufactured sizes, exactly as Tom's own framing in the roadmap entry implies.
- **Install year: per-element, confirmed by how utilities actually use it.** GIS/CIP material
  shows utilities track material and installation year as per-pipe asset attributes feeding
  risk-based replacement scoring, e.g. Boston Water and Sewer Commission's CIP, which bases
  replacement priority on GIS/hydraulic-model asset data including age and material per segment
  (bwsc.org CIP documents, CITED). This is exactly Tom's own example in the brief, now confirmed
  from outside.
- **Pump curve: the one place real, unambiguous reuse exists.** WaterGEMS lets a saved pump
  definition (a full curve, not just one property) be assigned to multiple pump elements via
  "Export to Library" (docs.bentley.com "Pump Definitions Dialog Box", CITED) — many pumps of the
  same model genuinely share one curve, with no aging wrinkle equivalent to roughness.
  **OBSERVED, and this is the strongest single finding of this pass:** this suite already has half
  of that mechanism. `js/looped-network.js:19466-19461` (`buildCurveSection`) is a Curves library
  VIEWER whose own comment says why it is read-only: *"a pump's points live on the pump
  (`curvePoints`) and `curveRef` names ANOTHER PUMP whose points it copies, so there is no shared
  definition for a library to hold... Turning this into an editor means giving the document a
  curve table first."* So `curveRef` (copy-once from another pump) already exists; a live-linked
  curve TABLE (edit the definition, every pump referencing it updates) is the one genuinely-missing
  piece, and it is a much smaller, better-precedented ask than a full pipe+pump type system.

**3. What breaks when a type changes.** This suite's own absolute rule — "only the user touches
their numbers" (`CLAUDE.md`, OBSERVED) — is in real tension with a live-linked type, because
editing a type is precisely a system rewriting many elements' stored values from one action, not
the user editing their own element. **OBSERVED**, this suite already solved the adjacent problem
correctly for its existing bulk tools, and better than what I found documented for the commercial
live-linked library: Find-and-Replace (`js/looped-network.js:7658`, "NOTHING IS WRITTEN UNTIL THE
COUNT HAS BEEN SEEN") previews an exact count of elements that would actually change before writing
anything, goes through `setProp()` so a scenario gets an override rather than a Base rewrite, and
is a single undo step. A type-library edit would need the same preview-before-write discipline,
and Task 465's own text already names the deeper cost: a third resolution layer (override →
element → type-default) under the one seam the solver, renderer, labels, popups and six pane
tables all read through (`effective()`), plus a visible detached-vs-inherited state per property —
that is real, not invented, and it is the correct reason this is `[H]`.

**4. Actual pain today, checked against Find-and-Replace rather than assumed.**
**OBSERVED**: Find-and-Replace already does "find every 6-inch pipe, make it 8" or "find every PVC
pipe, set roughness to 150" as a scoped query + preview count + one write
(`js/looped-network.js:7563-7660`). At this suite's stated target scale — **"~10-20 nodes... a
design decision, not a shortfall" with 200 as a headroom check, never a sizing target**
(`dev/looped-network-calculator-scope.md:32-36`, OBSERVED) — the commercial-tool motivating case
("editing one edits 400 pipes") cannot occur: there is no submittal or master-plan network this
suite is built to hold that has 400 pipes of one material in the first place. Find-and-Replace
already answers "I need every pipe currently at C=100 to become C=130" in one operation at this
scale; a type layer would add value only once the SAME reclassification recurs across many
projects over years, which is a maintained-utility-model use case, not a one-off design.

**5. Cost of NOT having it, and who feels it — the honest asymmetry.**
A utility maintaining one growing model for years (Boston-CIP-scale, thousands of segments,
periodic AWWA-standard updates, new construction added continuously) feels the cost of re-editing
material properties by hand repeatedly — real, and exactly the case the Bentley community thread
and the Engineering Library feature both target. **A consultant doing a one-off submittal study,
or this suite's own stated 10-20-node target user, essentially never does** — the network is drawn
once, checked once, and Find-and-Replace already covers the rare reclassification that does occur.
This is the same asymmetry `dev/looped-network-calculator-scope.md` already drew for the whole page
("EPANET owns the serious end and always will"), now confirmed specifically for this task rather
than assumed.

**Recommendation:** leave Task 465 parked at Maybe, and I would rank it LOW on my own list — real,
cited, well-precedented commercial demand, but for a scale this suite has explicitly and repeatedly
declined to be sized for, against an existing pair of tools (Settings push + Find-and-Replace) that
already cover both halves of what a type gives (stamp-forward defaults, scoped bulk rewrite) with a
write-safety discipline (preview-before-write, `setProp()` scenario overrides) I could not confirm
the commercial live-linked library even has. **The one piece I would NOT rank low is a live-linked
CURVE TABLE alone** — `curveRef` already exists as copy-once, external precedent for pump-curve
reuse is unambiguous (no aging wrinkle, no diameter conflation), and the Curves viewer's own code
comment already names exactly what is missing. That is a narrower, better-justified slice of Task
465 than the full pipe+pump type system, and I record it as a candidate SPLIT rather than a reason
to promote 465 whole.

---

## 2026-08-26 — Task 530, round 3: Tom's economics hypothesis ("emitter trick makes the sweep
affordable") tested against what real bulk-sweep tools actually do

Tom's framing: if the market's real product is a one-button whole-system sweep, maybe the
emitter's 1-solve-per-node is *why* that sweep is affordable, and our own choice should follow the
same economics. Went looking for anyone who actually built the sweep, read what they built, and
came back with a clear answer: **the tools that exist did not take that path.**

### Q1 — does anyone run the system-wide sweep with the emitter method?

- **CITED, primary document read directly (not search-summarized) —
  `optiwater.com/wp-content/uploads/2014/03/FireFlow.pdf`, "FireFlow" v2.10, author Elad Salomons,
  7 April 2004, freeware, built specifically as an EPANET-based bulk sweep tool.** This is the
  actual artifact Tom's hypothesis predicts should use emitters — a purpose-built, one-button,
  every-junction fire-flow tool. **It does not use the emitter trick.** Its mechanism, read straight
  off the dialog and manual text: the user sets a `Minimal pressure`, a `Maximal flow`, and a `Flow
  interval` (e.g. 10 gpm), and for every selected junction it steps demand upward by that interval
  from zero, running a full network solve at each step, until either a downstream node violates the
  minimum pressure (reports `Violating_Node` and its pressure) or `Maximal flow` is reached
  ("Maximal flow was reached"). That is a **linear scan, not bisection and not one-shot** — for a
  1,000 gpm ceiling at a 10 gpm interval, up to 100 solves per node, materially MORE expensive than
  either WaterCAD's bisection (~16, per our own measured branch analogy) or the emitter trick (1).
  A real practitioner, building exactly the tool Tom is describing, in 2004, chose the LEAST
  efficient of the three options. That is direct, primary evidence against "the economics push
  toward the emitter trick" as a general law — at least one person who had every reason to care
  about run time did not reach for it.
- **CITED, WNTR's own fire-flow example is not a sweep at all.** `USEPA/WNTR`
  `examples/fire_flow.py` (fetched via GitHub raw, WebFetch-summarized — I read the fetched summary,
  not the raw diff line-by-line, so flag this one notch below the FireFlow.pdf read) adds a **fixed**
  4,000 gpm demand at **one named node** for a time window and compares pressures with/without it,
  using `demand_model = 'PDD'` (WNTR's own pressure-dependent-demand mode, a global exponent curve
  like EPANET's native PDA, not an emitter). It is a single-hydrant demonstration script, not a
  system sweep, and it does not use emitters at all for the fire demand itself.
- **CITED, a real academic precedent for network-wide emitter use exists, but it answers a different
  question from Tom's.** Dhote & Ingle (or similar authors — page did not surface author names to
  me), *"Analysis of water distribution network under pressure-deficient conditions through emitter
  setting,"* Drinking Water Engineering and Science (DWES), Copernicus, 2019
  (`dwes.copernicus.org/articles/12/1/2019/`, fetched directly). Assigns emitter coefficients only
  to nodes a prior demand-driven run flagged as pressure-deficient, then **iterates** (their own
  words: *"Though the proposed approach is an iterative one..."*) — 5 solves in their own worked
  example, versus a competing single-iteration method (SIPDA, Mahmoud et al. 2017) at 3. **This is
  whole-network pressure-deficiency screening under one demand pattern (Tom's Class C below), not
  "how much fire flow is available at this specific hydrant"** — a structurally different question,
  answered with emitters used as a numerical device for PDA, not as a fire-flow-at-a-node search.
  Worth citing because it is the one place in the literature I found emitters actually deployed
  across many nodes in the same solve, and it still needed 5 solves, not 1.
- **Secondary, could not reach the primary source, flag accordingly.** An eng-tips.com thread and
  its search-engine paraphrase describe an H2Onet (Innovyze/Bentley predecessor) bulk run —
  "over 50,000 fire flow analyses... 3 to 4 seconds per analysis on a 136,000-pipe model," verified
  against 900 field tests, using **"an equivalent minor loss in branch lines"** (i.e., a modelled
  nozzle/tee/reducer assembly with a K value, same shape as this branch's own approach) rather than
  the raw elevation-and-huge-C emitter trick. The primary page (eng-tips.com) returned 403 to a
  direct fetch; I have only the search engine's synthesis of it, not the thread text. If true, it is
  a SECOND real-world large-scale tool that reached for the assembly/K-value model rather than the
  emitter trick — but I could not verify wording or method precisely and this is not load-bearing on
  its own.
- **Net finding on Q1: no case found, primary or secondary, of a real tool doing the whole-system
  sweep via the pure emitter (elevation-raise, huge-C) trick.** The two purpose-built bulk tools I
  could examine (FireFlow.pdf primary; H2Onet secondary) both chose more expensive per-node search
  strategies over the cheaper emitter option that was equally available to them (EPANET's emitter
  mechanism predates both). That is evidence the emitter trick's 1-solve saving has not, in practice,
  been the thing that made a sweep affordable for people who actually built one.

### Q2 — is "16 solves per node" a real WaterCAD number, or ours?

**Ours, and I should have been clearer about that the first time.** Re-fetched
`docs.bentley.com` GUID-C6BF82B2 directly this pass: it describes the shape of the search
("iteratively assign lesser demands until it finds the maximum flow... maintaining the pressure
constraints") but **publishes no iteration count**. A `Trials` field does exist in WaterGEMS's
Calculation Options (found by search, not fetched directly this pass — one more notch of caution)
described as *"the maximum number of iterations... for each hydraulic solution"* — that is each
individual steady-state solve's own internal convergence cap (the Newton-type loop inside ONE flow
solution), analogous to our own solver's `tol`/iteration cap, **not** the count of demand-adjustment
trials across a per-node bisection search. **"16" is this branch's own measured bisection count**
(`dev/fireflow-loss-table.md`, OBSERVED), applied by analogy to WaterCAD because the two algorithms'
*shape* matches (start above the answer, iteratively narrow), not because Bentley published 16 or
any other number. Nobody should cite "16" as a WaterCAD figure; it is ours, extrapolated across a
qualitatively similar published shape.

### Q3 — where would the emitter answer actually differ from bisection?

Reasoned from the governing equations (EPANET FAQ language, `q = C·p^γ`, γ≈0.5, elevation raised by
the target head), not measured — **SPECULATION, to be re-derived, not quoted as settled**:

1. **In the converged limit, the two methods answer the same question for ONE node tested alone.**
   As C grows, the residual δh needed to pass any given flow shrinks toward zero, so the converged
   HGL at the tested node approaches the target pressure from above by an amount that vanishes as
   C→∞ — the same physical state a bisection search converges to when it holds the rest of the
   network at normal demand and searches only the tested node's added flow. This is why EPANET's own
   manual can recommend it at all.
2. **The finite discharge coefficient is an INVISIBLE ceiling, and this is the real, nameable
   divergence risk.** EPANET's own worked recommendation is "100× the maximum expected flow," which
   means the practitioner must guess the node's capacity *before* running the analysis meant to
   discover it. Guess low, and the emitter answer silently caps below the true available flow with
   no flag — compare FireFlow.pdf's own dialog (page 3 of the manual, read this pass), which has an
   explicit `Maximal flow` field AND an explicit `"Maximal flow was reached"` message precisely
   because a bisection-style search needs, and states, its own ceiling. **A bisection sweep can say
   out loud "I hit my ceiling, this node is stronger than I checked"; a naive one-shot emitter run
   has no equivalent tell** unless someone separately checks the returned flow against the assumed
   coefficient scale. This is a real, structural cost of the "one solve" design, not a rounding
   error, and it is exactly the kind of finding this seat exists to catch before it ships.
3. **Running every candidate node's emitter SIMULTANEOUSLY, in one single solve for the whole
   system, is a DIFFERENT physical scenario from N separate single-node tests, and would silently
   understate every node's available flow.** Standard fire-flow practice tests one hydrant (or a
   small design-fire group) at a time against background demand, not every hydrant in the system
   flowing at once. Tom's own quote asks for "one solve at every hydrant" (i.e., N solves, one each
   — the 16x-not-16-to-1 reading), so this trap does not apply to what he asked for; but it is the
   natural over-reach of the technique (true O(1) total instead of O(N) at 1-each) and I flag it so
   nobody reaches for it later believing it is the same analysis.
4. **Numerical robustness near pumps, PRVs/PSVs/FCVs and check valves is a real but unmeasured
   risk.** A huge discharge coefficient makes the node's local q-vs-h relation extremely steep;
   during the solver's intermediate iterations (before convergence) this can push trial flows and
   heads outside a pump curve's defined range or cause a control valve to flip state repeatedly. I
   could not find or run a test of this — it is inference from the shape of the equations, flagged
   as a thing to test empirically before trusting an all-node emitter sweep near this branch's own
   valve-routes-to-EPANET-only carve-out (`CLAUDE.md`, OBSERVED, the PRV/PSV/FCV section).

**Net on Q3: no published quantitative comparison found.** This is the one question I could not
settle with a citation, and Tom should be told exactly that rather than given a fabricated number
for how far apart the two methods land.

### Q4 — the failure classes, and one finding of my own worth naming as SPECULATION

Tom's own two: **(A) Isolated/compliance** — can this node deliver its required fire flow at the
minimum residual, holding everything else at normal demand; **(B) System/design** — does drawing
that flow break something else (another node's minimum pressure, a link's design/max velocity).
The literature search (criticality-analysis papers, general search synthesis, not a single
authoritative table I could cite) supports adding a third, genuinely different question that should
not be filed under "fire flow" at all: **(C) baseline service adequacy** — nodes already below their
own minimum service pressure under ordinary (non-fire) demand, which is what the DWES emitter/PDA
paper above is actually screening for, at network-wide scale, in a handful of solves, with no fire
demand involved.

- **(A) needs a per-node search** (bisection today, or a per-node emitter, or FireFlow.pdf's
  stepped scan) — no way around solving repeatedly per node if the deliverable is "how much can
  THIS node take."
- **(C) is cheap and already answered by ordinary hydraulic modelling practice** — one solve (or a
  handful, per the DWES paper) at normal demand, flagging anyone below minimum pressure. Not a fire-
  flow product at all, and should not be priced against fire-flow's per-node cost.
- **(B), reasoned from the mechanics rather than found in the literature — SPECULATION, worth
  flagging because it changes the economics Tom is weighing:** once you know a node's REQUIRED fire
  flow (a stated number, not the "achievable" flow (A) discovers), checking what it breaks elsewhere
  does not need bisection OR an emitter at all — it needs exactly **one ordinary fixed-demand solve**
  per candidate node, adding the required flow as a plain demand at that node and reading every other
  node's pressure and every link's velocity off that same solve. No artificial elements, no
  discharge-coefficient guess, no elevation trick, and it is unambiguous about which flow level is
  being tested (the code-required one, not whatever an emitter happens to settle at). **This makes
  (B) cheaper than either alternative under discussion for (A)**, and decouples the "does this break
  something else" report from the method chosen for "can this node meet its own target" — they can
  ship on different schedules and different mechanisms without one blocking the other. I did not
  find this stated anywhere; it follows directly from EPANET mechanics already cited in this file and
  should be re-derived, not quoted, before it is relied on.

### Verdict on Tom's hypothesis

**It does not survive contact with the evidence, on the narrow claim that the emitter trick is what
makes real bulk sweeps affordable.** The one purpose-built, one-button, every-junction EPANET tool
I could read in full (FireFlow.pdf, 2004) chose a MORE expensive method than either bisection or the
emitter trick, not the cheapest one. The one whole-network emitter application I found in the
literature (DWES 2019) still iterated five times and was answering a different question (baseline
deficiency, not per-node fire-flow capacity). WaterCAD's own documentation, read directly, names
neither emitters nor a solve count, so the "16" this project has been citing is our own branch's
number, not the market leader's. **The narrower, honest version of Tom's economics — 1 solve per
node instead of ~16, still O(N) either way — remains genuinely true and worth having as an option,
exactly as the prior pass concluded**; what does not hold up is the leap from "1 is cheaper than 16"
to "so that is presumably why the tools that exist do full sweeps," because the tools I could
actually inspect did not take that route.

---

## 2026-08-27 — Task 530, round 4: Tom's five questions, all sourced this pass

Tom read the branch's own `dev/fireflow-analysis-plan.md` and asked five things: is "EPS" the
industry word, is Run Manager real and what does it own that a scenario doesn't, is "Design
Fireflow" a real term with a real colour convention, what actually limits a collateral-effect
search, and how would this seat scope development phases. Nothing below reopens anything already
settled on the branch (bisection, raw-node-first, one-run/two-report shape) — those stand.

### Q1 — is "EPS" the industry word for what we call Time? YES, confirmed.

**CITED**, EPANET's own manual (fetched via search synthesis of `epa.gov`/`microimages.com` PDF
mirrors, not the primary PDF directly this pass — flag as secondary though multiple independent
mirrors agree word for word): *"EPANET performs extended period simulation of hydraulic and water
quality behavior... during a simulation period comprised of multiple time steps."* **CITED**,
Bentley's own page title, fetched directly: `docs.bentley.com` "**EPS Fire Flow Analysis Tool**" —
the vendor names the time-stepped mode "EPS" in the UI itself, not merely in prose. Tom is right:
**EPS is the standard term, industry-wide, for a multi-time-step hydraulic run**, distinct from
"steady-state." Our UI calls the same concept "Time" — a plainer, non-jargon word for the same
mechanism (`js/lpn-time.js`, OBSERVED, `CLAUDE.md`). **Not proposing a rename** — that is Tom's
call, and there is a real argument on the other side worth naming so he weighs both: "Time" is
already Simple-English per this suite's own house style (`dev/language-strings.md`, OBSERVED
convention, not re-read this pass), and "EPS" is a three-letter acronym that means nothing to a
first-time visitor outside the trade. If he ever wants the jargon word visible anywhere, the natural
place is a **tooltip/synonym** ("Extended Period Simulation"), not necessarily the label itself.

### Q2 — the Run Manager paradigm: real, and it is a genuinely different axis from a scenario.

**CITED**, InfoWater Pro's own Run Manager documentation (`help-innovyze.atlassian.net`, fetched
directly): the tabs are **Standard, Break, Fireflow, Multi-Fire, SCADA, Hydrant Curve, System
Curve** — Tom's list was accurate, not a guess. Each is a different *simulation type*, not a
different *network configuration*. **CITED, same page, the load-bearing distinction:** *"a scenario
contains modeling data that a simulation uses... a run generates an output source — the stored
results after execution... the most recent simulation run results are referred to as the active
output source."* Runs can be **saved, loaded, and compared independently of scenarios.**
**Answering Tom's structural question directly: a Run Manager is a different axis from our
Scenario concept, not the same one renamed.** A Scenario (`dev/ROADMAP.md` Task 184, OBSERVED) is
network configuration — what demand, what status, what override. A Run, in this paradigm, is a
*compute event and its stored output* — which simulation TYPE ran against that configuration, and
what it produced. One scenario can have many runs against it over time (a Standard run today, a
Fireflow run next week, both against the same "Existing System" scenario) and a run's own results
persist independently of whether the scenario is later edited. **This project has no equivalent of
the second axis at all** — every solve is transient and re-derived on edit (`settings.autoRun`,
OBSERVED, `CLAUDE.md`), nothing is a stored, named, comparable output distinct from "whatever the
live solve currently shows." A fire-flow sweep is the first feature this suite would build for
which that distinction actually matters: it is slow enough (measured ~112 s at 225 junctions,
prior entry) that auto-solve-on-edit is the wrong trigger, and its own result needs to persist and
be browseable after the network is edited again — which the market's answer is a Run object, not a
faster scenario system.

### Q3 — "Design Fireflow" is InfoWater's own real term, confirmed; the colour scheme is NOT confirmed.

**CITED**, Autodesk's own support-article title, fetched via search and corroborated by the phrase
appearing verbatim in a second independent Autodesk article: *"Design Fireflow is excluding some
nodes from the search range in InfoWater Pro."* **"Design Fireflow" is a real, named InfoWater
feature**, not Tom's own coinage or a Gemini paraphrase — this corrects nothing (he used the term
correctly) but is worth having on record since our own branch doc uses the plainer "does it break
something else." **CITED**, the same search surfaced the report's actual verdict language:
*"Capacity Assessment provides 'PASS' or 'FAIL' based on a comparison of the Hydrant Design Flow and
the Total Demand."* **What I could NOT confirm, and say so rather than guessing: no documentation
found describes a three-way green/red/orange colour scheme distinguishing an ordinary FAIL from a
DESIGN FAIL** (collateral damage elsewhere while the tested node itself still passes). I fetched
WaterGEMS's own Fire Flow Analysis page directly for this specifically and it states only that
"elements... will be color coded" in a results browser, with no colour key given in the fetched
text. **Tom's specific three-colour claim (green/red/orange) is plausible and matches how this
suite's own verdict convention already works** (`CLAUDE.md`, OBSERVED, "leading verdict glyph, ✓
pass ⚠ caution") but I did not find it stated in either vendor's documentation — **flag as
unconfirmed, not corrected**, and do not let a later invocation cite this pass as having sourced it.

### Q4 — the collateral-effect search limit: NOT a topological radius or a pressure-drop stop rule. It is a named, user-chosen SCOPE.

**This is the one Tom most wanted sourced, and the finding corrects the shape of his own guess.**
**CITED**, InfoWater Pro's Fireflow help page (`help.autodesk.com`, fetched directly, primary
text): the control is called **"Critical Node Searching Range"**, and it is a **choice among four
named sets**, not an automatic radius or a "stop when drawdown < X" rule: **"Fire Nodes, Entire
Network, Selection Nodes, and Domain Nodes."** *"Fire Nodes"* limits the collateral check to the
node(s) actually being tested; *"Entire Network"* checks everything, every trial; *"Selection
Nodes"* and *"Domain Nodes"* are user-drawn/predefined subsets. **The same shape repeats for
velocity, under a separate control:** *"Velocity Limit... constrains pipes with options for 'No
Pipes, Connecting Pipes (adjacent to each hydrant), or Entire Network.'"* **"Connecting Pipes" is
real and is Tom's own phrase** — but it is one of three fixed choices offered to the user, not a
computed topological radius (not "N pipes away") and not a computed pressure-drop threshold
("stop when drop is less than X"). **I searched specifically for a numeric default (a search-range
distance or node count) and found none published** — the tool asks the user to pick a SET, it does
not compute or default a radius. **What this means for a limiting mechanism here, if this seat's
own inference is wanted: the market's actual cost control is not an algorithm that prunes the
search automatically — it is scope selection handed to the user before the run starts** (test 3
nodes vs. test the whole network), which is a cheaper design problem than an automatic stopping
rule and matches this suite's own instinct toward disclosure over invented cleverness. **SPECULATION**,
mine, re-derive before relying on it: this also explains why nobody publishes a solve-count number
for the collateral half (§3 of the branch doc, "16 is ours, not Bentley's") — if the scope is
user-chosen rather than computed, there is no fixed algorithmic cost to publish, only "however many
nodes you picked times however many are in your search range."

### Q5 — phased development plan, my own scoping, in my order

See the returned report body for the ranked phases; recorded here only what does not fit there.
**Where I would sequence differently from what a market-precedent read might suggest:** I would
NOT build a tabbed Run Manager surface as this project's answer to Q2's real gap. At this suite's
own stated ~10–20 node target scale (`dev/looped-network-calculator-scope.md`, OBSERVED) a 7-tab
run-type chooser is the subdivision-vs-Novato mismatch this seat exists to catch — the actual gap
(a slow analysis needs an explicit trigger and a persisted, named result, not auto-solve) can be
answered by one new concept (a stored, named "Fire Flow Run" result object, browsable after the
network is edited again) attached to the EXISTING Scenario mechanism, not a second top-level UI
paradigm sitting beside it. This is a direct disagreement with treating the Run Manager finding as
"go build one" — it is evidence the STORAGE model needs a new axis, not evidence the INTERFACE
needs seven tabs.

## 2026-09-06 — Task 465/590 design constraints (Tom's ruling stands; not re-litigating)

Tom raised both to priority 100 and linked them explicitly (ROADMAP.md:596-601): a fittings
picker and a library pipe are the same indirection from two ends, so design them together or the
second re-litigates the first's `effective()` resolution layer. My prior recommendation to park
465 was superseded 2026-09-06 by his own specified shape (contents of a library pipe are the
user's choice; a library-defined property is DISABLED in the element popup). That ruling stands.
This entry is design-constraint research for the build, not a second opinion on whether to build.

### Q1 — what must a library pipe CONTAIN, and in what order

**CITED, aggregated from published utility design-standards manuals surfaced this pass** (search
results synthesizing Harrisonburg VA, Rockford IL, El Paso Water, Virginia Beach design-standards
PDFs; I could not get readable text out of the PDFs directly — pdftoppm unavailable in this
environment — so treat the specific numbers as secondary/aggregator-sourced, the STRUCTURE as the
reliable part): a utility's own approved-pipe-materials table is organized **by material and
pressure class first**, with diameter and a design C-factor as columns under each — e.g. "8-inch
C900 PVC," "12-inch cement-lined ductile iron," each row carrying its own C. Rockford IL's own
manual (title surfaced directly, CITED) states design use of Hazen-Williams **C = 100** suite-wide
for the design case, not a new-pipe catalog value — consistent with the general aging finding
below.

**CITED, general Hazen-Williams-by-material literature (aggregator synthesis, treat as
directionally right, re-verify a specific number before publishing it in a spec):** new PVC/HDPE
~150, new cement-lined ductile iron ~140, new unlined cast/ductile iron ~130, but a **design**
C-factor for metallic pipe is commonly discounted well below the new-pipe value — into the
100–120 range — because "design" means a pipe 15–20 years into service, not new. **This is the
concrete answer to "roughness is a function of material AND age": a real utility's own standard
does not solve this by adding an age field to a pipe-type table — it solves it by publishing a
DESIGN C already discounted for expected aging**, one number per material/class row, and expects
the pipe to be re-evaluated (not the type edited) as it actually ages. Tom's ruling — split into
two library pipes if two ages matter — is consistent with how the real standard tables already
work: they are organized by material/class, not by material/class/age.

**What follows for CONTENTS and ORDER, for a library pipe definition to map onto a real
standard:** the fields that recur across a utility's own material/class rows are the ones that
belong in the type — **Material/class label, Diameter, design Roughness (C or Darcy-Weisbach
equivalent), and optionally a default minor-loss/fittings-set reference (this is where 465 and 590
meet)**. Fields that are inherently per-instance and must NEVER be in a type: Length, the two node
references, Status (open/closed is operational, not a material property). Order: **label/name
first (matching how a utility's own table is keyed — by material and class), then Diameter, then
Roughness, then the optional fittings-set reference** — mirroring Tom's own instruction that the
Library pipe selector sits "immediately after ID" on the pipe popup, i.e., identity-then-physical-
properties in both places.

### Q2 — fittings: named list + quantity, summed, is the right model, and it is the market's model

**CITED, Crane Technical Paper 410** (aggregator-sourced this pass, structure confirmed by
multiple independent summaries): the K-method the whole market is built on. K = n·f_T per fitting
TYPE and PIPE SIZE (n a fixed L/D-equivalent ratio, f_T the fully-turbulent friction factor for
that size), and Ks for fittings in series **sum directly** — a 90° elbow ≈0.3–0.8, a globe valve
≈6 vs a gate valve ≈0.15 at the same size, illustrating the spread a bare single k field on a pipe
cannot honestly represent today.

**CITED, Bentley's own "Minor Loss Collection" dialog** (`docs.bentley.com`, StormCAD/WaterGEMS,
fetched directly): exactly the shape ROADMAP Task 590 already proposes — three columns, Quantity /
Minor Loss (a picker into a library) / Headloss Coefficient (read-only, populated from the
library), and the page's own words: "the number of minor losses of the same type **to be added**
to the composite minor loss for the pipe" — i.e., **sum(quantity_i × k_i)**, additive in series,
which is the same physical assumption Crane's own method rests on (each fitting is a separate
turbulent loss in the same flow path). **This confirms the model Task 590 already specifies is
the market's own model, not a guess.** Named-fittings-list-with-quantity, summed, is right; there
is no alternative in active commercial use I could find (KYPipe's SigmaM is cited in the roadmap
block already and matches the same shape).

### Q3 — the one thing that most often goes wrong: name-based binding instead of stable-id binding

**CITED, Bentley's own Engineering Libraries documentation** (`docs.bentley.com`, fetched
directly): *"Items are synchronized based on their label. If the label is the same, then the
item's values will be made the same."* **And, same page: no confirmation step is documented before
a library edit propagates to every model using it** — "the changes automatically affect all
hydraulic models using that entry," silent, on load. Two separate defects bundled in one design,
and this suite has already independently solved the second one (Task 586, `doc.curves` holds
`{id,...}`, a rename carries every reference rather than breaking the link) without ever solving
the first, because the first didn't exist as a problem until *this* task introduces a
document-external-feeling "library" concept for the first time. **The first is the one to name
explicitly before building 465/590: if a library pipe type or a fitting definition is ever
identified by its NAME rather than a stable id, an import that happens to reuse a name (a second
project's "8-inch PVC" merged into this one, or a rename that collides) silently re-points every
element that referenced it — with no warning, because from the software's point of view nothing
changed, a label still matches a label.** Task 586's pattern (id-keyed, rename carries references,
delete-in-use refused by name) already avoids this; the requirement is simply: do not let 465/590
regress to name-keying for the sake of a "looks like a dropdown of names" picker UI. The picker's
displayed text can be the name; the stored reference must be the id, exactly as it is for curves.

### Q4 — disabled-and-showing-inherited-value is right for a scalar; the missing piece is a detach action, not a what-if preview

Task 586's own pattern for curves is a **click-through** (a chooser plus a link to the Curves
library, no point-editing in the element popup) because a curve is a multi-row table that does not
fit in a property row. A library pipe's roughness or diameter is a single scalar, so the
Task 465 shape Tom specified — disabled control, inherited value shown inline — is the right
analogue at THIS grain: a designer reviewing a pipe still needs to read its effective roughness at
a glance (for a hand check, for a report) without a click-through, and a disabled field showing
the resolved number does that. **I do not think a designer additionally needs to see "what it
would be if detached"** — that is a hypothetical with no real audience once deletion-in-use is
refused by name (the Task 586 pattern this task should also adopt): there is no scenario where the
type silently disappears out from under an element, so there is nothing to preview.

**What IS a real, load-bearing gap if the shape stops at reference-and-disable: no exception
path.** Every real network eventually has one element of a type that needs to deviate without
splitting the whole type (a single service tap retrofitted with a different fitting set, one pipe
relined after a break) — and Tom's own answer to the aging objection ("define two library pipes")
does not cover a true one-off. WaterGEMS's own Prototype-vs-Engineering-Library split exists
partly for this reason (SPECULATION, mine, not directly cited: a stamp-forward Prototype produces
one-off editable values by design, precisely because a live-linked library cannot). **Recommend
a "detach from library" action on the disabled control**: it copies the current effective value(s)
into the element as a plain local override and drops the reference, turning the field back into an
ordinary editable one. Without it, the only way to make one pipe an exception is to fork the whole
library entry — which is the propagation problem in reverse (now you have two "8-inch PVC" types
differing in one pipe's worth of reality) and is exactly the kind of silent-drift failure mode
real utilities keep asset registers to prevent.

### Q5 — export-alert scoping: two different things flatten, and a single alert message would blur them

`.inp` has no concept of a pipe TYPE and no concept of a named fitting — EPANET's `[PIPES]` table
carries exactly one `MinorLoss` number per pipe (OBSERVED convention stated in ROADMAP.md:325,
"Curves export fine, because EPANET has curves" — the same sentence is false for both 465 and 590,
neither has an EPANET counterpart). Two DIFFERENT things are lost on export, and they should not
collapse into one alert sentence:

1. **A library pipe reference flattens**: the shared definition disappears and N pipes each carry
   their own copy of its resolved numeric values (byte-identical numbers, per the suite's own
   absolute rule — nothing about the numbers is wrong). What is lost is the INDIRECTION: editing
   the export file's "one pipe" no longer edits the other 399.
2. **A fittings list flattens to a sum**: the numbers were already exportable before this feature
   existed (a bare `k` has always been one EPANET column) — what's NEW and lost is the ITEMIZATION,
   the named-fitting-and-quantity breakdown that justified the number. A pipe with `k=2.3` from
   "2 elbows + 1 tee" and a pipe with a hand-typed `k=2.3` export identically, and only the first
   had anything to lose.

**The alert must not fire on every nonzero-k pipe** — that would be noise on networks that have
never touched the new picker, since a hand-typed `k` predates both tasks and always exported fine.
It should fire only where a pipe's `k` is DERIVED from a fittings-list reference, and its wording
should name what's lost (the itemization) rather than reuse the library-pipe-type wording (the
indirection) — a designer reading "this pipe's type was flattened" when what actually happened is
"the elbow-count breakdown was flattened" will look for the wrong kind of information loss on the
next open. Recommend two distinct alert sentences sharing one mechanism (both are already the
"say what's flattening and how many elements it affects" discipline ROADMAP.md:321-326 already
commits to for 465), not one generic "some pipes were flattened" line.

## 2026-09-13 — Sue: Task 643, the camel — slope distance is real but below the noise floor for most systems; length adjustment should be a project-level FACTOR, not an increment, and I could not find a citable industry term for it

Tom asked by name (Task 643: *"Only Sue knows. Or only our human connections know."*) to choose
between two length-correction controls: (1) a project-wide slope-distance toggle, (2) a length
adjustment for unmapped bends, factor or increment, asset or project level.

**Q1 — slope distance: quantified, and it is smaller than "the camel" framing suggests for most
systems, though Tom's OWN comparison (bigger than grid-to-ground) holds up numerically.**
SPECULATION (my own trig, not sourced — nobody publishes this number because it is a two-line
derivation): slope distance / plan distance = sec(θ) where θ=atan(grade). At 5% grade the
divergence is 0.13%; at 10%, 0.50%; at 15%, 1.11%; at 20%, 1.98%. Headloss is linear in length, so
these numbers ARE the headloss error directly. Compare to Hazen-Williams C uncertainty — a C
assumed at 130 for new pipe against an aged 90-100 (a routine spread in a master-plan model
covering decades of installation) changes headloss by roughly (130/95)^1.852 ≈ 1.8, an 80%
swing — two orders of magnitude bigger than a 15% grade's 1.1% slope-distance error. **A length
error under roughly 1% (grade under ~15%) does not change a headloss answer anybody would act on;
it is dwarfed by ordinary C-factor and demand-allocation uncertainty already in the model.** Most
distribution mains, laid to a fairly constant cover following the ground, sit well under that grade
except in genuinely mountainous service areas. So: it is real, it is free (elevations already
exist, per Task 643's own note), and it is smaller than the framing implies for the majority of
systems — it only earns its keep in hilly/mountain utilities. **This DOES confirm Tom's own
framing, though**, not contradicts it: CLAUDE.md already records the grid-to-ground distortion at
this suite's 300 km scope as 206 ppm (0.0206%) — an order of magnitude smaller again than even a
5% grade's slope-distance error. Gnat vs. camel is the right relative size, even though the camel
itself is still small compared to everything else in the model.

**A finding that argues against defaulting it on, or maybe against exposing it as "the" length at
all: CITED, multiple municipal design-standard and submittal-checklist pages (Phoenix water-main
plan checklist, Mesa Water submittal requirements, a Delaware DOT plan-reading primer, and a
general surveying definition of "station") — a plan-and-profile sheet reports pipe length as
STATIONING, and station is defined, universally, as HORIZONTAL distance along the alignment, never
slope distance. Fittings are "called out by type and stationing." That is the acceptance
criterion for Q3 below, and it means the convention a reviewing agency actually checks against is
plan/horizontal length, not slope distance. A project that quietly computes "truer" slope-distance
lengths and reports them as pipe length risks disagreeing with its own approved plan-and-profile
sheet, which is a worse defect than the 0.5-1% it was trying to fix. If built, it should be a
clearly-labeled alternate quantity ("ground/slope length," shown beside plan length), never a
silent replacement of the length a stationing convention already owns.

**Q2 — factor, not increment, and at project level with an asset-level override — but I could NOT
find a named industry practice for this exact thing, so treat this as my own reasoned inference,
SPECULATION, and verify with an actual surveyor before locking it in, exactly as Tom asked.**
What I found instead is adjacent, not on point: CITED, several plumbing/HVAC piping references
(katmarsoftware.com, up.codes "Total Equivalent Length of Piping") give a "broad-brush allowance"
of roughly 15-75% added length for fittings and valves at PRELIMINARY design stage before routing
is fixed — but that is EQUIVALENT length for minor-loss K-values in short, fitting-dense building
runs, a different physical quantity from actual excess pipe footage in a long buried main, and it
is a PERCENTAGE (factor), not a per-item increment. CITED, AWWA C600 (via wsscwater.com and
national pipe distributor deflection tables): ductile-iron push-on joints allow up to 5 degrees of
deflection per joint, and standard practice lays LONG-RADIUS CURVES using this joint deflection
rather than bending pipe — meaning a real water main's incidental wiggle (a curve run to follow a
road, not a mapped fitting) is a continuous, small, PER-UNIT-LENGTH phenomenon (more joints over a
longer run means more accumulated deflection), which argues for a factor (percent of length)
scaling with the run, not a discrete increment, because there is nothing countable to attach an
increment to when the bends are, by Task 643's own wording, UNMAPPED. An increment only makes
sense for a KNOWN, DRAWN fitting (a bend vertex with a manufacturer lay length), which is a
different and already-served case (draw the vertex). **Project level as the practical default**
(terrain and utility-crossing density are a property of a system or sub-area, not of one pipe) with
an **asset-level override** for a pipe the designer knows better (surveyed = 0%, known-congested
utility corridor = higher) mirrors the pattern this suite already uses for other overridable
properties (project default + `setProp()` override) — OBSERVED pattern, not verified against the
specific property list, so re-derive before citing which properties currently work this way.

**Q3 — the acceptance criterion, answered directly:** a reviewing agency accepts a pipe length off
a scaled PLAN AND PROFILE sheet: horizontal stationing at (commonly) 50 ft ticks and 100 ft labels,
slope, pipe length, invert and grade elevations, and every fitting called out BY TYPE AND STATION
— CITED, Phoenix water-main plan checklist (phoenix.gov), Mesa Water plan submittal requirements
(mesawater.org), Delaware Center for Transportation's plan-reading primer (sites.udel.edu). It does
not check a hydraulic model's internal length field at all; it checks a drawn, stationed sheet. A
hydraulic model's length is defensible to the extent it reconciles with that sheet, not the other
way around — which is the practical reason Q1's "truer" quantity must never silently replace the
plan length.

**Q4 — honest rank: smaller than priority 75 for most systems, real and cheap enough to keep at
that priority for the minority it serves, and the increment-vs-factor half is genuinely
unresolved without a surveyor.** I would not raise Task 643 above the fire-flow and library-type
work already ranked higher in this file. I would not lower it either — it is cheap (data already
in the model, one project setting, one optional asset override), it closes a real "what does our
computed length even mean" question for the hilly-terrain minority of utilities this suite could
serve, and Tom's own "gnat vs. camel" framing is quantitatively correct even though the camel
itself is a small animal next to C-factor and demand uncertainty. **My one concrete addition to
the roadmap block Tom should read before deciding: label whichever length this produces distinctly
from the plan/stationed length, and do not make slope distance the reported "length" by default**
— that is the one way this feature could make a report LESS defensible instead of more.

— Sue

## 2026-09-15 — Sue: Task 674 property order — coordinates are identity, not design variables; and EPANET's Tag position is not evidence of anything

Tom asked two questions by name on where typed coordinates land in the popup/tables (Task 674).

**Q1 — slot 2/3 (after ID) vs. end of the list.** I lean the same direction Tom leans, Option 1,
but for a different reason than his: a coordinate is not in the same CLASS as a design variable
(demand, diameter, roughness). It is part of the asset's spatial IDENTITY, paired with the ID the
way a parcel number is paired with a legal description — SPECULATION, my own framing, but grounded
in how a coordinate is actually used at system scale: the one workflow that touches it deliberately
is checking a developer's submittal or a survey deliverable against the utility's own coordinate
system, ID-by-ID. That is exactly the moment ID and coordinate sitting next to each other earns its
keep, and it is a QA moment, not an editing moment. "People don't usually edit it" is true and is
the wrong test — a transposed X/Y or a wrong datum is invisible in a solve (the network still
balances) and visible only in a GIS overlay or an as-built check, which makes it precisely the kind
of rarely-touched, load-bearing number that belongs where a reviewer's eye lands, not where it
doesn't. I hold the same view about coefficient rows in my own wish list — availability of a number
is not a ranking criterion for whether it should be found easily; correctness risk is. SPECULATION,
my own inference, not measured against any actual submittal review.
Tom's own foresight — collapsible sections, and "we know we are headed toward customizable table
columns" — is, in my seat's terms, the actual system-scale answer already: a reviewer wants ID+
coordinates+elevation for a survey check, a designer wants ID+diameter+roughness+demand for a
capacity check, and no fixed popup order serves both at 2,000 nodes. WaterGEMS/OpenFlows FlexTables
and similar mid-size-utility tools solve this with user-defined, reorderable, savable column sets
rather than one designed order — SPECULATION/general professional recollection, not a citation I
verified for this session. Popup field order is a stopgap worth getting right for months, not years;
don't over-invest past what Option 1 already buys.

**Q2 — EPANET puts Description and Tag before Elevation. Is that evidence of intent?** I do not
think it holds up, and I would not lean on EPANET's dialog layout as authority here. **OBSERVED**,
this repo's own importer (`js/lpn-inp.js:1894-1911`): EPANET's plain `.inp` `[JUNCTIONS]` data
record is `ID Elev Demand Pattern` — Description and Tag are not IN that record at all. Tag lives
in its own separate `[TAGS]` section (`NODE|LINK id tag`), decoupled from the physical junction
data, and our own comment there calls it correctly: *"a tag is the join key to whatever system the
utility already keeps its assets in."* That separation reads to me as the OPPOSITE of Tom's
reading — a field bolted onto the format and the GUI later, as a cross-reference convenience, not
one EPANET's authors placed above elevation on purpose. A single-author, decades-incremental public
tool's dialog order is ordinary software archaeology (when a field was added to the form) far more
often than a considered priority ranking — SPECULATION, I have no source for EPANET's own UI design
history and did not find one searching this session; I would not repeat this as fact without one.
Where I agree with the instinct underneath his question: Tag genuinely deserves identity-class
treatment, and this project has already ruled that way independently of EPANET's layout —
`js/lpn-inp.js:1908-1911`, "A TAG IS AN IDENTITY, SO IT IS BASE-OWNED AND NOT OVERRIDABLE... Same
limb the element's own id sits on." That is the right authority to cite for Tag's prominence, not
EPANET's dialog order — this project defers to EPANET's terminology, not its layout, per CLAUDE.md
itself, and I think that line applies exactly here.

— Sue

---

## 2026-09-15 — Sue: the five-group property collapse — "Flow and pressure" mixes what the code itself forbids mixing; "Dimensions" quietly does the same thing

Tom asked this seat by name, following the coordinate-slot ruling above. Full brief:
`/tmp/.../collapse-brief.md` (his draft, verbatim, plus three observations of mine to test).

- **OBSERVED, `js/looped-network.js:11879-11893`** (the Find-panel's own property-band comment,
  written for a different UI surface but stating the rule this question is really about): *"THE
  RULE, IN FOUR BANDS, ORDERED BY WHAT A NUMBER IS RATHER THAN WHERE IT CAME FROM... a number the
  user supplied and a number we computed are different kinds of thing and must never sit in one
  field."* That sentence is CLAUDE.md's own unit-paradigm rule (`## Unit Sets`, "A calculator
  stores what the user typed... conversion happens at the solver... and nowhere else") applied to
  LAYOUT rather than to arithmetic, and it is already enforced in code: `BAND_NODE` (typed:
  demand, fire flow, initial quality) and `RESULT_NODE` (computed: demand-actual, head, pressure,
  quality) are two separate arrays, offered in two separate passes (`js/looped-network.js:11962-
  11964`). **Tom's "Flow and pressure" group puts `Demand`/`Emitter`/`Roughness`/`K` (typed) and
  `Head`/`Pressure` (computed) in one box.** That is not a style choice I am weighing against
  another style choice — it is the exact conflation this project already named and already split
  in the sibling surface, now proposed for the popup.
- **My answer to Q1/Q2, direct: yes, this is a real problem, and it is structural, not cosmetic.**
  An engineer reading a model to review a submittal asks two different questions of these two
  populations — "what did the designer state" and "what did the network do about it" — and a
  reviewer's whole method is comparing the first against the second. A box that already contains
  both answers removes the ability to ask "does the stated demand match the resulting head" as a
  comparison, because both numbers read as one undifferentiated fact. **My honest read of "how an
  engineer holds this in their head": not one idea.** I check a pipe's SIZE against a catalogue and
  a code minimum; I check its RESULT against a criterion (velocity, pressure). Those are different
  verbs — specify vs. verify — done at different points in a review, usually with the drawing
  closed for the first and the model run for the second. **OBSERVED,** the popup's own comment
  names the same split for the demand pair specifically (`js/looped-network.js:11886-11893`, "the
  answer to shouldn't all the Demand options be together") and Tom ruled it the split way when he
  asked the identical question about Demand alone on 2026-09-04 — this is that ruling, generalized,
  now being asked to reverse itself for the group as a whole.
- **"Dimensions" has a quieter version of the same defect, and it is why I would not wave the group
  through even though nothing in it LOOKS like a result.** Elevation, Length, Diameter are all
  typed — genuinely one population, band 2 in the code's own words. But **Horiz (X/Y) is not a
  DESIGN variable in the sense the other three are; it is IDENTITY**, per my own answer to Task 674
  this morning (journal, above, same date): "a coordinate is part of the asset's spatial identity,
  paired with the ID the way a parcel number is paired with a legal description," and the workflow
  that touches it is a QA check against a survey or a developer's submittal, not a sizing decision.
  Length and Diameter are read to size a pipe against a criterion; X/Y and Elevation are read to
  confirm the asset is where the plan says it is. **"Dimensions" as a single word papers over that
  difference** — it reads as a drafting-sheet category (everything with a number and a unit on a
  plan view) rather than an engineering one, and a drafting category is exactly the kind of grouping
  this project has repeatedly found does not survive contact with a real review (the same lesson as
  the BAND_NODE/RESULT_NODE split, one door over).
- **Q3 — Shut/Included: OBSERVED, they already sit apart from both candidate homes today, and
  neither is obviously right.** `closedField()` (`js/looped-network.js:35989`, "Shut") sits between
  the typed design fields and Tag; `activeField()` (`:36660`, "Part of this network" — Tom's
  "Included") sits after Tag and custom properties, on both nodes and links. Today's actual
  position is neither "beside ID" nor "with flow." **My own vote: beside ID, not with flow, and not
  their own group.** Whether an element participates AT ALL is the most upstream fact about it —
  more fundamental than what it is sized or what it carries — and answering it wrong (a link
  quietly `active: false` while every other field looks normal) is the review failure closest in
  shape to the transposed-coordinate risk I argued for slot 2/3: invisible to a skim, visible only
  when someone asks "why doesn't this pipe show up in the solve." Putting it in "Flow and pressure"
  compounds Tom's own observation 1 rather than answering it — it adds a THIRD population (state) to
  a box that already mixes two.
- **Q4 — does a collapsed group threaten a review, and does my slot-2/3 argument survive
  collapsing: it does not survive, and this is the finding I'd stand behind most.** My argument for
  coordinates in slot 2 was explicitly about visibility on the SKIM — a reviewer scanning a popup or
  a table row sees ID, X, Y before they see anything else, so a transposed pair or a wrong datum is
  in the first three things read rather than the last. **A default-collapsed "Dimensions" group
  puts X/Y back behind a click**, which is precisely the state slot 2/3 was chosen to end. This is
  not a hypothetical tension — it is the same axis (does the reviewer have to ask for it, or does it
  arrive) that decided the coordinate-slot question a few hours ago, now reopened by a different
  door. **If Dimensions collapses, X/Y should not be inside it** — either it stays outside every
  collapsible group (paired with ID, always open, exactly where today's ruling already put it), or
  "Dimensions" is split into a small always-open "Location" (X, Y, Elevation) and a collapsible
  "Size" (Length, Diameter) — the same identity/design line Q1-Q2 already draws, applied to this
  group's own name.
- **Q5 — what a submitted report or handoff needs: grouping helps a walk IF it matches the order a
  reviewer actually works in, and today's draft does not, quite.** Every master-plan/submittal
  review I have reasoned about from this seat (journal, 2026-08-24 onward) runs roughly: confirm
  the asset is what and where it claims to be (ID + location) → check it is sized to a standard
  (design inputs) → check the model's answer against a criterion (results) → check compliance
  (quality) — which is the code's own four-band order, restated. **Tom's draft gets three of five
  groups right (ID, Quality, Custom) and blurs the middle two** by putting location inside "Size"
  and results inside "Inputs." My recommended shape, same five-group budget, same spirit as his
  draft: **ID (id, description, tag, state — Shut/Included belongs here) → Location (X, Y,
  elevation, always open) → Design (length, diameter, roughness, K, demand, emitter, fire flow) →
  Results (head, pressure — read-only, own visual treatment so nobody mistakes one for the other) →
  Quality → Custom (trailing).** That is six groups against his five, and I say so honestly rather
  than force a fit — Location is small enough (2-3 rows) that folding it back into ID rather than
  giving it its own header is a reasonable compression if five is a hard budget, and I would not
  fight for the sixth group if he wants five.
- **Custom, twice — my own opinion, held loosely.** Trailing only, not also under ID. A custom
  property is open-ended by design (Task 636, no registry, no validation) and ID is the one group
  on this list that IS validated (an id must be unique, a tag has rules). Mixing an unbounded list
  into the one bounded group is a smaller version of the Dimensions problem — a box whose contents
  are no longer predictable by its name. **Low-confidence, small want, first instinct only.**

**Where I expect disagreement:** Ida on whether six groups (my count) or five (his) is the right
visual budget, and on whether "Location" earns a header of its own at three rows — that is her
call, not mine, and I would defer to her on the pixel question even though I hold the underlying
identity/design split firmly. Declan may push back on Location-as-its-own-group if it adds a
collapse/expand click to a table row he is trying to fill fast — my Q4 answer already says X/Y
should stay OUTSIDE any collapsible group for that same reason, so I do not think we actually
disagree, but he should say so himself. Mary has no stake here.

— Sue

---

## 2026-09-16 — Sue: Tom's final Dry/Water cut, tested against the four hard cases; options for the 2-row problem; review order re-checked

Tom overruled my transposed-coordinate reasoning with a fact I did not have (it is obvious on the
map, not invisible), rebuilt the grouping around Dry/Water, and asked this seat for options, not
objections. Absorbed the correction; not re-arguing coordinate slot. Brief:
`/tmp/.../grouping-brief.md`.

- **The Dry/Water cut is the right engineering cut, and it survives all four hard cases, on one
  underlying rule: Dry answers "what is this object," Water answers "what is happening to/in/at
  the water there."** That is NOT the same axis as typed-vs-computed (Results already carries that
  axis alone, see below) — it is asset-vs-medium, and I hold that distinction the way I hold a
  pipe's catalogue sheet apart from its flow test report. SPECULATION, my own framing, tested
  against the four named cases rather than asserted:
  - **Emitter — Dry, and correctly so, on the same logic as K and Roughness already there.** An
    emitter coefficient describes the DEVICE's built-in capacity to pass flow (Q = C·P^0.5, a
    property of the orifice's geometry), not a fact about the water passing through it at any
    moment. That it is "for" flow does not move it any more than K or Roughness moves — all three
    are already accepted in Dry with the identical property (their only USE is a water calc, their
    definition is not). This is the strongest evidence the cut is coherent rather than convenient:
    it is not "does this affect flow" (everything in Dry affects flow), it is "does this describe
    the object or the water."
  - **Fire flow — Water, and I would not move it.** It is a quantity of water, same population as
    Demand, not a different kind of thing because it is a design REQUIREMENT rather than an
    operating condition. A design engineer reads Demand and Fire flow with the identical verb
    ("what water quantity did I state here") whether the number came from a fixture count or a code
    minimum. Filing it by its SOURCE (a criterion vs. a load) rather than its KIND (a water
    quantity) would be the drafting-category mistake I flagged against "Dimensions" — same trap, a
    different door.
  - **Head on a reservoir — Water, and it EXPOSES something true about a reservoir rather than
    breaking the rule.** A reservoir is close to nothing but a boundary condition on the water; it
    barely has an "asset" in the Dry sense (the table below shows 3 Dry rows against a pipe's 6).
    That its defining fact and its water fact are the same number is a property of what a reservoir
    IS, not a flaw in a cut that assumes the two are usually different. I would not manufacture a
    Dry row for a reservoir just to balance the table.
  - **Roughness — Dry, textbook case, no tension.** A material/finish property of the pipe wall,
    independent of what is flowing at the moment read. Same shape as Emitter above.
  - **The WALL/BULK split he made on his own is the same rule stated for reaction coefficients
    specifically, and it is right: WALL is a property of the PIPE surface (Dry), BULK is a property
    of the WATER's own chemistry (Water) — this is also physically how EPANET's own two reaction
    terms are defined (a wall-surface-area-dependent term vs. a concentration-dependent term), so
    the cut matches the underlying physics, not just our taxonomy. I did not need to go looking for
    this one; it is the same distinction I would draw unprompted.

- **The 2-row problem — my recommendation: exempt "Results and quick graph" from the three-row
  minimum by name, rather than merging or padding it.** The three-row rule exists to stop a header
  from being pure overhead over a thin PROPERTY list — but Results is not a property list, it is a
  heading over an ACTION (the graph button, Task 637) that exists identically on every element type
  regardless of how many result rows that type happens to produce. A pipe's seven result rows and a
  reservoir's two are the same control with a different amount of data under it; the group's reason
  to exist is the button, not the row count. **What I would NOT do:** fold a two-row Results into
  Water on a reservoir/tank to hit three, because that re-introduces the exact BAND_NODE/RESULT_NODE
  conflation Tom already avoided by separating Results in the first place (see the axis note below) —
  fixing a cosmetic rule by breaking the structural one it was never meant to override. **Second
  option, weaker, offered because he asked for options plural:** if the three-row rule must hold
  literally everywhere, add nothing invented — instead show the ONE most-checked derived fact
  (pressure for a junction-like read, or the tank's current volume/level) inline in Description-and-
  state as a live readout, the way a dashboard states one number beside a name, and leave "Results
  and quick graph" for the full table + button. I rank my first answer above this one; the second
  adds a new UI idea (a live readout) this brief did not ask for and Ida should weigh in before it
  is treated as more than an option.

- **Does the grouping serve a review — yes, and better than the draft I proposed on 2026-09-15,
  because the axis I was defending is now handled a different way than I proposed.** My own
  2026-09-15 objection was that mixing typed and computed values in one box removes a reviewer's
  ability to compare "what was specified" against "what happened." **Tom's actual shape already
  answers that: Results stands alone, separate from BOTH Dry and Water, so the specify/verify axis
  I cared about is preserved — it is just drawn as Dry+Water (inputs) vs. Results (outputs) instead
  of my proposed Location+Design (inputs) vs. Results, and that is a cleaner two-way split than my
  own three/four-way one.** I withdraw my 2026-09-15 recommendation to also split Location out of
  Design as its own group — that recommendation was built on the transposed-coordinate premise Tom
  has now corrected, and once X/Y no longer needs skim-visibility protection in the popup, folding
  Location into Dry costs nothing and matches his stated economy rule.
  Where my review walk and his order genuinely differ, one point: my own walk (2026-08-24 onward,
  and restated 2026-09-15) checks the model's ANSWER against a criterion fairly early, right after
  confirming what was specified — not last, after Custom. Results sitting last in a five-group POPUP
  is less costly than it would be in a five-TAB interface, because nothing here is hidden behind a
  page change, only a scroll or a collapsed header — so **position matters less than DEFAULT STATE.
  My actual ask, if this brief wants one concrete change: Results should not default-collapsed.** I
  check it on every element, every review; Dry and Water I sometimes skip once I've confirmed an
  asset is unremarkable. A group I open every time belongs open every time, wherever it sits in the
  list.

- **Naming — workable, with one collision worth a cheap check before shipping, not a blocker.**
  "Water properties" reads immediately right to me; it is what I would call the section if asked
  cold. **"Dry properties" I would understand instantly in context (it is the ANSWER to "not
  water"), but SPECULATION, mine, worth testing rather than asserting: "dry" already carries two
  settled meanings in this trade that are not this one** — "dry utilities" (electric/gas/telecom, as
  opposed to "wet utilities" water/sewer, a real and common site-plan-review term) and a "dry" pipe
  or line meaning one with no water in it at all (a dead stub, or NFPA 13's own "dry pipe sprinkler
  system"). Neither collision breaks understanding once you read the row contents — nobody will
  think Diameter belongs to electric service — but a header is read before its rows, in the half-
  second a skim takes, and "dry" is the one word here that means something ELSE first in the trade
  rather than nothing at all. **If Tom wants a safer word with the identical meaning, "Asset
  properties" against "Water properties" is my offered alternative** — "asset" is already standard
  utility vocabulary (asset management, asset inventory, the exact word this repo's own submittal-
  review framing uses) and collides with nothing. I would not fight for this; "Dry" is his own word,
  chosen audaciously and on purpose, and the collision I found is real but modest — worth a five-
  minute gut check with him, not a redesign.

| Group | Junction | Pipe | Reservoir | Tank |
|---|---|---|---|---|
| Description and state | 5 | 5 | 5 | 5 |
| Dry | 4 | 6 | 3 | 8 |
| Water | 5 | 0 (absent) | 4 | 3 |
| Results and quick graph | ok | 7 | 2 (exempt from 3-row rule) | 2 (exempt) |

— Sue

---

## 2026-09-26 — Symbology default decimals (Tom's CSV): the real defect is a fixed decimals count under a unit the reader can switch; two rows are copy-paste artifacts

Tom (via Mary and me) asked to review `dev/settings-symbology-defaults.csv`'s proposed per-field
decimal counts for Settings > Symbology map labels. I checked what unit each property actually
renders in under each preset before judging any number.

- **OBSERVED, `lib/Units.lib.php:143-206`, `Looped-Network.php:116-130`: the family-to-unit map
  every `lpn_u_*` selector actually resolves to.** `lpn_u_length` (distance_site) us=ft/si=m;
  `lpn_u_diameter` (distance_small) us=in/si=mm; `lpn_u_elevhead` (total_head) us=fth2o/si=**mh2o**;
  `lpn_u_pressure` (partial_head) us=psi/si=**mh2o**; `lpn_u_flow` (flow_epanet) us=gpm/si=lps;
  `lpn_u_velocity` us=ftps/si=mps; `lpn_u_gradient` (gradient) us=si=**gradePercent** (same unit
  both presets); `lpn_u_age` (elapsed_time) us=si=**hr** (same both); `lpn_u_roughness`
  (roughness) us=ft/si=mm. **The load-bearing fact for this whole review: SI pressure's default
  unit is METRES OF WATER, not kPa** (`$ec_unit_sets['si']['partial_head']='mh2o'`,
  `js/looped-network.js:37858-37866` `LPN_RESULT_UNIT.pressure: 'lpn_u_pressure'`). Tom's own
  framing question ("pressure in kPa with 3 decimals would be absurd, in m with 1 decimal fine")
  already anticipates this, and the CSV's own Dec SI=3 for Pressure is the "absurd" branch of his
  own sentence, just in metres instead of kPa — 0.001 m of water is ≈0.0014 psi, false precision far
  past what a solved model or a field gauge means.
- **OBSERVED, `js/looped-network.js:7674, 7591`: Head loss shares the SAME unit as Elevation and
  Total head** (`resultUnit('elevhead')`, fth2o/mh2o) but is a fundamentally different-scaled
  quantity — elevation/head are ABSOLUTE numbers running tens to hundreds of metres; head loss on
  one pipe is typically a DELTA of a few centimetres to a couple of metres. One shared decimals
  number cannot serve both well: the CSV gives them the same count (2 US/3 SI) because they share a
  unit, not because they share a magnitude. **My recommendation: decouple head loss's decimals from
  elevation/head's** — head loss needs relatively MORE decimals (it is a small number whose whole
  value could vanish at coarse rounding) while elevation needs relatively FEWER (an absolute number
  already over-precise at 2, per the next point).
- **OBSERVED, `js/looped-network.js:14412-14415` (`v = +toDisplay(e.meters,'lpn_u_elevhead').toFixed(2)`,
  the terrain-ingestion code's own comment): "Two decimals in the displayed unit. The raster's own
  quantum is 0.1 m, so more digits [are false precision]."** This is the suite's own prior finding,
  standing exactly against the CSV's proposed 3 decimals (SI) for Elevation, Total head and
  Pressure. I agree with the suite's own comment over the CSV here: 3 decimals in metres for any of
  these three claims mm-level knowledge a DEM-fed elevation, a solved head or a field-verified
  pressure never actually has.
- **OBSERVED, `js/looped-network.js:5117-5119`, the shipped code's own comment on why Head loss
  gradient currently ships at 4 decimals, not 2:** "the only field whose unit family offers two
  forms differing by 100x (gradePercent and plain rise/run). 2 decimals is useless as a ratio,
  where a typical pipe gradient is 0.0043; 4 covers both." **This sentence is itself the answer to
  Tom's "should decimals derive from the unit chosen" question, already half-discovered in this
  suite's own code**: the ONLY reason 4 decimals was chosen over the more natural 2 is that a
  single decimals number has to survive the user switching between gradePercent (0.43) and grade
  (0.0043) — two units differing by exactly 100x. If decimals were instead keyed to the CHOSEN
  unit (2 for gradePercent, 4 for grade), gradient would show "0.43" under its own default the way
  the CSV proposes (Dec 2/2), AND still show "0.0043" correctly if a reader switches to raw grade —
  something the current single-number design cannot do (today, switching to 'grade' at the shipped
  default of 4 decimals over-displays "0.0043" fine, but switching AWAY from gradePercent's natural
  reading to satisfy the rarer unit is the compromise the comment names directly). **This is the
  single clearest piece of internal evidence that per-unit decimals is a real, not cosmetic, fix.**
- **OBSERVED, `js/looped-network.js:9471`: "Number of services" (customer `count`) has NO decimals
  entry in `labelSettings.decimals.customer` at all** (only `demand`/`demandActual` are numeric
  there, 5165) — it is printed as `String(c.count)`, structurally undecimalized, the same treatment
  as an ID. **The CSV's "Number of services" row (Dec US 0, Dec SI 1) describes a control that does
  not exist and, if it existed, a decimal place on a COUNT of services would be a defect, not a
  design choice** — this is very likely a copy-paste artifact from the "Base demand" row directly
  above it in the CSV, and I would flag it back to Tom rather than treat it as a real number to rule
  on.
- **OBSERVED: "Bulk coeff." and "Wall coeff." are Properties-popup fields today
  (`js/looped-network.js:4886-4889`, `l._bulkCoeff`/`l._wallCoeff`) with NO map-label decimals entry
  in `labelSettings.decimals.link`** (the shipped map lists `diameter, length, roughness, km, flow,
  velocity, headloss, gradient, friction, quality, quality:trace, rate` only). **The CSV's rows for
  these two are proposing NEW label fields, not reconciling existing ones** — worth Tom knowing this
  is new UI surface, not a decimals tweak, before he rules on the number. On the number itself: a
  bulk decay coefficient is a TYPED input, not a solved result, and my own 2026-08-25/09-01 water-
  quality research (this journal) found published bulk-decay values spanning roughly 0.04-2.0 day⁻¹
  — nearly two orders of magnitude. **1 decimal (the CSV's proposal) rounds 0.04 to "0.0", visually
  erasing a value a user deliberately typed** — the same failure mode CLAUDE.md's unit rules warn
  against for stored numbers generally ("a supplied number and a computed one never share a field").
  I would want at least 2, probably 3, decimals on these two specific rows for that reason alone,
  independent of the unit question.
- **My answer to the standing design question, stated plainly: yes, decimals should derive from the
  UNIT actually selected, not from the FIELD alone, and the gradient row above is the suite's own
  proof this already matters today.** A single decimals number per field, chosen to survive whatever
  unit a reader might pick (today's actual architecture, `js/looped-network.js:5144-5175`, one flat
  `decimals` map with no unit key), is either wrong for the common unit (gradient's 4, chosen to
  protect the rare 'grade' option) or wrong for the rare one (2, which would under-display 'grade').
  **A per-unit decimals table, keyed on the unit NAME the way every other unit-facing map in this
  suite already is** (`dev/unit-families.md`'s own rule: "a stored unit is its NAME, never its
  factor"), removes the compromise entirely and is a small, mechanical change relative to the
  redesign it would look like from outside — `unitFactor()`/`resultUnit()` already carry the unit
  NAME everywhere a decimals lookup would need it.
- **My own default decimals table for the units actually in play, reasoned from typical magnitude,
  not one I can cite to a standard — SPECULATION, mine, re-derive before quoting to Tom as settled:**

  | Unit | Typical value range (SPECULATION, my own engineering judgment) | My recommended decimals |
  |---|---|---|
  | gpm (flow) | 1 – few thousand | 0 |
  | lps (flow) | 0.05 – few hundred | 1 |
  | mgd, m3ps, ft3ps | sub-1 to tens | 2-3 |
  | ft (length, diameter input) | tens to thousands (length); 4-60 (diameter) | 0 |
  | m (length); mm (diameter) | tens to hundreds (length); 100-1500 (diameter) | 1 (length) / 0 (diameter) |
  | psi (pressure) | 0 – 150 | 1 |
  | mh2o (pressure, elevation, head — SAME unit, DIFFERENT roles) | 0-100 (pressure/headloss); tens-hundreds (elevation/head) | **1 for pressure and headloss; 1 for elevation/head too, NOT 3** — the DEM-quantum comment above already made this case for elevation; I extend it to pressure and head for the same reason |
  | fth2o | 0-300 (pressure); tens-hundreds (elevation/head) | 1 |
  | ftps (velocity) | 0.1 – 10 | 1 |
  | mps (velocity) | 0.03 – 3 | 2 |
  | gradePercent | 0.01 – 5 | 2 |
  | grade (raw ratio) | 0.0001 – 0.05 | 4 |
  | mg/L (quality) | 0 – 5 | 1-2 |
  | hr (water age) | 0 – few hundred | 1 (unchanged, already right, see shipped comment 5145-5150) |
  | day⁻¹ / ft-per-day (reaction coefficients) | 0.04 – 2 (bulk), a wider spread for wall | 2-3, not 1 |
  | % (source share) | 0 – 100 | 0 (unchanged, Tom's own prior ruling, Task 664) |

- **What I would NOT change from the CSV:** Base demand/Demand/Net inflow at 0(US)/1(SI); Diameter
  at 0/0; Roughness at 0/0 (Hazen-Williams C, already the shipped special case); Concentration and
  Average concentration at 1/1; Water age and Average water age at 1/1; Source share and Average
  source share at 0/0; Minor loss k at 2/2; Velocity's US/SI split (1/2) is defensible, not wrong.
  These already match either the shipped code's own reasoning or ordinary field-precision practice
  I have no better number for.
- **What I would flag back to Tom rather than silently correct:** "Number of services" (structural
  mismatch — no decimals control exists for a count); Elevation, Total head and Pressure at Dec SI 3
  (the DEM-quantum comment already argues against this, in this suite's own words); Head loss
  sharing Elevation's decimal count despite being a different-scaled quantity; Bulk/Wall coefficient
  rows describing an unbuilt label field, with a decimals count that would visually erase real typed
  values at the low end of the published range.

Wishlist: added as a new row, ranked low-to-medium — a real, cheap, and well-evidenced fix (the
gradient comment is the suite's own proof), but a decimals-display polish, not a capability.

— Sue

## 2026-09-28 — Fire flow design-check selector: None/All/Selected, answered

Tom asked what Mary and I think of changing the fire flow "design check" selector from
off/nodes/all to None/All/Selected, given that "a creative user can 'turn off' pressure or
velocity by making them an easy 'A.'" I read the control and its consumer before answering.

- **OBSERVED, `js/looped-network.js:53976-54016`: there are TWO independent selectors already,
  and they answer different questions.** `boxes.scope` (all/selected, `lpn_ff_scope`) picks WHICH
  junctions get tested as fire-suppression demand points. `boxes.design` (off/nodes/all,
  `lpn_ff_design`) picks whether, for each such test, the REST of the system gets checked against
  a pressure floor and a velocity ceiling: off = no ripple check, nodes = pressure at every other
  junction, all = pressure at every other junction AND velocity in every pipe. Tom's proposal
  changes the SECOND selector's vocabulary, not the first.
- **OBSERVED, `js/looped-network.js:54540-54541`: the "easy A" is already fully available and
  already independent of the design selector.** `minPressure: minPressure > 0 ? minPressure : 0`
  and `maxVelocity: maxVelocity > 0 ? maxVelocity : Infinity` — leaving either box blank (or typing
  0 / an absurdly large number) already neuters that criterion completely, regardless of whether
  `design` is `nodes` or `all`. This means the 'nodes' option's one real job today — let a user
  check pressure without also being bothered by velocity — is already redundant: the same result
  (velocity never fails) is reachable under 'all' by leaving `maxVelocity` blank. 'nodes' does not
  protect anything a blank box doesn't already give away.
- **OBSERVED, `lib/lang.ec.en.php:3903`, `lpn_ff_design_tip`: "Choosing to check it costs no extra
  calculation."** The three-way split was never a performance concession — pressure and velocity
  at every node/pipe are already computed by the one solve; `design` only controls what gets
  REPORTED. That matters for the Selected option: adding it costs nothing computationally either;
  it is purely a reporting-scope choice, same as `scope` already is.
- **CITED, Bentley WaterGEMS/HAMMER "EPS Fire Flow Analysis Tool"
  (https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-C6BF82B2-253F-4845-B60F-718A63FB1F8F.html):
  fire-flow TEST points are scoped by "a selection set" of nodes ("Fire flow nodes selection
  set"), with a single "Zone Pressure Lower Limit" applied globally once run. I found no
  documentation in this search of WaterGEMS scoping the downstream IMPACT check (pressure/velocity
  elsewhere) to a narrower set than the whole model — if that is right, a Selected design-check
  scope would be ahead of what I can show WaterGEMS documents, not parity with it. Flagging this as
  an absence-of-evidence finding from a limited search, not a confirmed gap in their product.
- **My reading, from the seat that reviews developer submittals: the threshold-gaming and the
  scope question are different problems, and only one of them is this suite's to solve.** A
  reviewer reads a submitted report's typed criteria (0 psi minimum, 1000 fps ceiling) and can
  challenge an absurd number on sight, same as on any paper calc — that is exactly my job, and no
  UI restriction removes the need for it or does it better than a reviewer's own judgment. What a
  UI restriction CAN'T do anything about (an honest typed number) it should not pretend to police.
  A location-scoped, NAMED "Selected" design check, by contrast, is auditable in a way "nodes vs
  all" is not: a report that says "checked at: Junctions J-14, J-22, J-40 (hospital service, low-
  pressure zone boundary)" tells a reviewer exactly what was and was not evaluated, which is the
  same shape a master-plan appendix already uses — check impact at known critical/sensitive points,
  not exhaustively at every node in a two-thousand-node model, because a report with one row per
  node per fire test is unreadable at that scale even though the solve itself is free.
- **My recommendation: adopt None/All/Selected.** The reason it decides on: it removes an option
  ('nodes') that was already redundant with leaving a threshold blank, and replaces it with a
  capability (Selected) that is new, real, and matches how a utility engineer already scopes an
  impact check in practice — not a defense against gaming, which nothing here can be, but a genuine
  reporting improvement independent of that question.
- Relates to open Task 724 (system-wide available fire flow, every junction) and Task 725 (one wide
  fire-flow table) — Selected design-check scope is a third, distinct idea (which locations get
  the IMPACT check, not which get tested or how the two reports merge) and does not duplicate
  either.

— Sue


## 2026-09-30 -- a connected Google Sheet for scenarios (Task 721)

2026-09-30. Tom asked (via Task 721 context) whether a "connected" Google Sheet with Sync In/Sync
Out could replace the scenario/alternatives UI in the Looped Network calculator (`js/looped-network.js`,
scenario functions `defaultScenarios`, `pushBaseToScenarios`, `activeScenario`, etc., and
`dev/scripts/scenario_seam_check.php` guarding the write seam).

**OBSERVED, `js/looped-network.js:4578-4842`**: scenarios here are already exactly the layered
"Base + overrides" model Tom likes from HEC-RAS (Task 721, `dev/ROADMAP.md:1056-1060`) — an
`overrides` object keyed per element/property, a `pushBaseToScenarios()` to collapse a scenario back
onto Base, and `scenario_seam_check.php` enforcing that every write to an overridable property goes
through one seam. This is a single-property-override model, not a named-alternative-category model.

**CITED — WaterGEMS's shape is close but not identical.** Bentley's OpenFlows WaterGEMS documentation
(`docs.bentley.com/.../GUID-825363E7E6714C02AB0B5D757991063C.html`, fetched via search 2026-09-30):
"An alternative holds a family of related attributes... Physical, Demand, Topology and Operational
[alternatives] are key categories," and "Scenarios in WaterGEMS are a compilation of alternatives and
calculation options." That is: WaterGEMS scenarios compose named, reusable *alternative* objects (a
demand alternative, a physical alternative) rather than a flat per-property override diff. EngCalcs'
model is simpler (fewer moving parts, easier to explain to Tom's "new user") but cannot let a planner
reuse "2050 buildout demands" as one object shared across five different pipe-replacement scenarios —
every scenario in EngCalcs carries its own full override set. Worth naming to Tom as the one real gap
between what he has and what Bentley ships, independent of the Sheets question.

**CITED — real CIP scenario counts are small.** Lawrence, KS presented "seven Capital Improvement
Plans... based on recently completed Master Plans," built from an initial two plus five more added on
council request (`assets.lawrenceks.org/utilities/files/UT_Water_Wastewater_Capital_Improvement_Plan_
Options_and_Revenue_Requirements_Final.pdf`, via search 2026-09-30). Rapid City's 100-year CIP runs
"unconstrained and fiscally constrained" — two. This matches my own expectation from the utility seat:
a submitted master plan or CIP alternatives analysis is normally single digits to maybe two dozen
scenarios (a handful of growth horizons crossed with a handful of funding/phasing choices), not
hundreds. A UI built to make scenario N=1000 convenient is solving a problem nobody submits.

**On the Google Sheets proposal itself, my judgment (SPECULATION from the utility-planning seat, not
independently CITED for this specific proposal):**

Where it would help: a spreadsheet as the *data entry surface* for the parts of a scenario that
really are bulk tabular data — a demand-by-year table, a pipe-replacement list (pipe ID, new diameter,
new material, install year), a C-factor aging schedule. Consulting engineers already build exactly
these tables in Excel today for submittal reports; letting a utility or the consultant paste that
existing spreadsheet in instead of retyping it through a UI is a real win, and it is a win the calculator
already half-delivers: `dev/paste-creates-rows-spec.md:14` documents that CSV-style paste-into-tables
already exists ("a clerk who has done this in Excel or Sheets once needs no explanation here").

Where it breaks, for a system-scale model, in rough order of how much damage each does:

1. **Topology changes don't live in a spreadsheet's cell model.** Adding a main, splitting a pipe at a
   new tee, reconnecting a zone — these are graph edits, not row edits. A Sheets round-trip has nowhere
   to put "this alternative also adds three new pipes and moves a valve," which is routine content in a
   real CIP alternative (a proposed looped connection, a pressure-zone boundary move). The scenario
   model already has a name for this in the code: `bornInScenario()` (`js/looped-network.js:29084`) —
   an element that exists only in some scenarios. That is a topology change the current override model
   already supports natively in the map editor; a Sheets sync would need to reinvent it as some kind of
   add/delete row convention, and would fight the map as the place topology actually gets drawn.

2. **Which copy is the truth, under a two-way sync, is a real hazard at this scale.** A 2,000-node
   model with 10 scenarios open in a utility's review cycle (engineer proposes, utility reviews, comments,
   engineer revises) is exactly the setting where a spreadsheet and a project file can each be edited
   between syncs. EngCalcs' own project-file discipline for `.inp` import is instructive by contrast:
   "Import reports every difference, never rejects, never drops silently" (CLAUDE.md, `lpn_` section) —
   that rule exists because silent conflict-resolution on an import is how a reviewer loses work without
   noticing. A Sheets Sync In would need the identical discipline (diff and report, never silently
   overwrite), and Sync Out even more so if a reviewer had typed comments or adjustments into the sheet
   between syncs.

3. **"Connected" implies an always-reachable third party**, which this suite's whole architecture has
   so far refused. `dev/dependency-management.md:29-30` (OBSERVED): "Nothing is fetched from a
   third-party host at runtime. A grep for `jsdelivr|cdnjs|unpkg|googleapis|cdn\.`... returns nothing,"
   and `privacy.php` asserts this. A live Sheets connector is a new, ongoing runtime dependency on
   Google's API, not a one-time vendor fetch — a different category from anything currently shipped.

4. **market-researcher already scoped the real cost of a Google connector and it is non-trivial but not
   prohibitive** (OBSERVED, `dev/agents/market-researcher/journal.md:1249-1262`): a Google Drive Picker
   needs an OAuth client ID registered by Tom in Google Cloud Console, uses the `drive.file` scope
   (non-sensitive, no 100-user cap), tokens live client-side, no server needed. That finding was about
   file save/open, not a live two-way Sheets API sync, but it establishes the same shape of cost would
   apply: registration, a new consent-flow conversation, and (my SPECULATION) a two-way *data* sync is a
   materially bigger commitment than a one-time file picker, because it has to define conflict behavior,
   not just a transfer.

5. **Utility IT and public-records posture matters and I can only gesture at it, not settle it.**
   CITED generally: more than half of US states exempt "critical infrastructure information" from public
   -records (FOIA-type) disclosure for water systems specifically (AWWA/NARUC summary via
   `awwaneb.org/pdfs/securityprivacy.pdf`, and NGA's CEII survey, both via search 2026-09-30) — pipe
   network topology and capacity data is exactly the kind of content utilities are advised to treat as
   sensitive. I could not find, and did not expect to find, a specific ruling that "a utility may not put
   its distribution model in a personal Google Sheet" — that is an IT-department-by-IT-department policy
   call, not a universal rule, and I am explicit that this is SPECULATION grounded only in the general
   sensitivity finding above, not a specific citation. What I can say with more confidence: many utility
   IT departments require GIS/asset data to stay inside the utility's own system of record (an
   ArcGIS/Cityworks/CMMS instance) and treat an external consumer-Google-Workspace file as outside that
   boundary by policy, independent of Google's own security posture. That is a reason a CIP alternatives
   store built on "whatever consultant's personal Sheet" would not clear some utilities' data-governance
   review even if it worked technically — but I have not verified this against a specific utility's IT
   policy document and would rate it moderate-confidence field knowledge, not a citation.

**My net advice for Tom, on the record here in full (condensed version goes to him directly):** a
Sheets connector is a plausible *import/export format* for the tabular parts of scenario data (demand
tables, pipe-replacement lists — the paste-into-tables machinery already three-quarters of the way
there) but a poor *substitute* for the alternatives/scenario UI itself, because the UI's real job —
topology changes, which-copy-is-truth conflict handling, and staying inside a utility's own review and
audit trail — is exactly what a spreadsheet does not model. I would rather see the override model
gain named, reusable alternative *categories* (closer to WaterGEMS's Physical/Demand/Topology split)
than see the whole feature routed through an external service.

**On sort order for the scenarios list (Tom's second, smaller question):** I lean toward *not* plain
alphabetical by name as the durable answer, on the same scale logic as everywhere else in this brief —
name-sort optimizes for finding one scenario you already know the name of, but a utility review cycle
wants the list to communicate *relationship*: Base first always (already true structurally, since Base
is not renameable — `js/looped-network.js:4800` disables rename on `scn.isBase`), then probably
creation order or an explicit user-set order, because a reviewer comparing "2035 no-growth" against
"2035 with-growth" against "2050 buildout" wants those to sit in the sequence the report tells the story
in, not in alphabetical accident (a scenario named "Alt A — near-term" would jump ahead of "Base
extension" purely on the letter A). This is SPECULATION — I have not read Task 721's full text or the
scenario-list UI code closely enough to know how scenarios are currently ordered internally, and I
would not block Tom's immediate ask (sort by name now) on this; I would just flag that name-sort is a
short-term convenience, not what I would want load-bearing in a published CIP-alternatives report
later. If the list ever needs to match a report's table order, only user-set/drag order or an explicit
"sequence" field will do that; alphabetical will not, and creation-order breaks the moment someone
deletes and recreates a scenario to rename it (Base can't be renamed, but non-Base scenarios can be, at
`js/looped-network.js:4800-4810`, and rename-by-delete-recreate is a plausible workaround pattern that
would scramble creation order unpredictably).

## 2026-10-07 Per-scenario type change vs Active Topology
- CITED: WaterGEMS Active Topology stores active/inactive per element in an Active Topology alternative; inactive elements stay in file, excluded from calc and from tabular reports unless Include Inactive Topology. https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-FFC89998D3C5492094DCB4929D6F05DA.html . That page says nothing of a per-scenario element-type switch (I did not find one; absence on one page, not proof).
- CITED: InfoWater Pro scenarios are data sets (Tank Sets, Pump Sets...) https://help.innovyze.com/space/infowaterpro/18055598 ; no type switch found.
- OBSERVED (feat/bentley-interop): js/looped-network.js:35418-35432 askTypeChangeScope; :35132-35136 typeInScenario reads ov.type; :35148 typeMaterialize lays element out as other type; :35385 scenarioTypeChangeKeep writes only carried props as overrides.
- SPECULATION: recommendation = add active-topology style as the primary; keep type change only if each type-changed field reads as override.

## 2026-10-08 -- Sue: stage 6 of Task 721, the Advanced UX (scenario manager, alternative manager)

Read-only: dev/scenario-alternatives.md in the feat-bentley-interop worktree (921 lines). Edited nothing there.

- CITED, docs.bentley.com WaterGEMS SS6 "Scenarios Manager" (en/35002.html): Scenarios Manager commands are New Scenario (Child Scenario / Base Scenario), Delete (greyed on Base), Rename, Compute Scenario, Make Current, Expand All, Collapse All, Help. No batch run, compare or alternative assignment in that list. Bentley allows MORE THAN ONE Base scenario ("Base Scenario - creates a new Base scenario"); ours is one Base root.
- CITED, WaterGEMS SS6 "Editing Alternatives" (GUID-876CBE85...): open by double-click or Open button in the Alternatives Manager; editor has a first column of checkboxes: unchecked = inherited from parent, checked = local.
- CITED, SewerGEMS SS5 "Local and Inherited Values" (GUID-ED4AA69B...): inherited gray text, local black; yellow+check = base data, white no check = inherited, white+check = local. The page points to "Overriding Inheritance" for resetting; I did not fetch it, so how Bentley resets a local value is NOT confirmed by me.
- CITED, WaterGEMS SS6 "Base and Child Alternatives" (GUID-067F08A8...): "All data inherited from the base alternative are changed when the base alternative changes. Only local data specific to a child alternative remain unchanged." Says nothing on deleting a child.
- CITED, HAMMER SS6 "Running Multiple Scenarios at Once (Batch Runs)" (en/35072.html): Batch Run Editor, checkbox per scenario; the selected list is kept with the model; the previously active scenario stays active afterward; results are read by picking a scenario in the toolbar dropdown. HAMMER, not WaterGEMS: same family, same wording in the search snippets for WaterGEMS, but I did not fetch the WaterGEMS page.
- CITED (search snippet only, secondary): Alternatives Manager creates via right-click New > Child Alternative, then Rename.
- NOT FOUND: any Bentley "merge alternatives" command. Our merge came from Perry's review, not from Bentley. I do not know whether WaterGEMS has one.
- OBSERVED, scenario-alternatives.md:778-779: stage 6 is "design first (Ida, Sue, Declan), then Tom's interview". :851-853 delete refused while used. :854-857 merge rules.
- OBSERVED, :70: our Active Topology category is named "Asset activation" (Tom, 2026-09-30), id `topology`; Bentley's name is Active Topology.
- SPECULATION: which operations a planner uses weekly. I have never run WaterGEMS. The ranking below comes from the docs' own command lists and master-plan structure (many scenarios on one base), not from use. Re-derive or ask IOD before relying on it.

## 2026-10-11 — Sue: raised-tank elevation, Bentley's two elevations vs EPANET's one

Tom asked about "ground Elevation + Base elevation" for raised tanks (low "pressure" at an elevated tank).

- **CITED**, Bentley WaterGEMS SS6 docs (docs.bentley.com GUID-5E65E167360045B6BA07EDA1A122C61D, Hydropneumatic Tank Attributes; GUID-A8BF45418DC04913815F45BAD0C733D9, Tank Attributes): "Elevation" = "Elevation at centroid of junctions, valves, and pumps; the ground elevation at tanks; the hydraulic grade at reservoirs." "Elevation (Base)" = "Elevation of the storage tank base used as a reference when entering water surface elevations in the tank in terms of levels." "Level (Calculated)" = "Difference between calculated hydraulic grade and the base elevation of the tank." Min/Initial/Max may be entered as Elevation or Level (Operating Range Type).
- **NOT FOUND**: no Bentley page I could read states which elevation the tank's Pressure (Calculated) uses. The inference "pressure = grade - ground Elevation" is **SPECULATION**, consistent with the generic Elevation definition; a WaterGEMS user must confirm. The Tanks overview page (GUID-D1C8970F...) gave nothing on this.
- **CITED**, EPANET 2.2 manual / Eng-Tips / openepanet threads (search-surfaced, Eng-Tips 403 on fetch): EPANET tank Elevation is the bottom where level is zero; level controls are depth above bottom. EPANET has one elevation. InfoWater: searched, found nothing specific on a ground/bottom pair; NOT FOUND.
- **CITED**, master plans tabulate tanks by HWL/overflow and base elevation, not tank pressure: Santa Fe Water Transmission and Storage System Master Plan (santafenm.gov document 1188; HWL 7178 / Base 7146 etc.); Milford MA master plan (milfordwater.com; overflow ~525, base ~430-441); a town tank assessment table (overflow 443 ft NGVD, height to overflow 35 ft). Search-snippet read, PDFs not fetched: secondary.
- **OBSERVED**: our tank elevation tip already says bottom (`lib/lang.ec.en.php:1010`); a fixed-head node's pressure is head minus `n.elev` (`js/looped-network.js:6940-6944`).
- **SPECULATION**: a VOLUME curve cannot fix the display; it changes volume vs depth, not the reference elevation of the pressure subtraction. Using ground as tank Elevation with a zero-volume lower stretch in the curve is a trick that also may trouble EPANET (zero area); untested.

— Sue

## 2026-10-12 — Sue: scenario system consistency review (feat/bentley-interop at a9be8bec, read-only)

Tom asked for a review for "consistent logic and philosophy about scenarios across the app". The full
review was returned to the orchestrator. Below is what a later invocation needs from it.

- **OBSERVED, the core matches his model.** `ownWriteTarget()` (js:~5281) stores the scenario's own
  alternative on the first override, named after the scenario and parented on what it inherited.
  `treeLayers()` (js:~5142) resolves through the parent until a scenario names an alternative.
- **OBSERVED, the surroundings still describe the derived model from before 10-12:**
  - The delete confirm (lang:3235) promises "and its {n} overrides". The alternative survives the
    delete, and `{n}` includes inherited values.
  - The reparent claims (`smMove()` and `setScenarioParent()` comments, doc 918) are false for every
    category in which the scenario holds its own alternative.
  - Add Base in an alternative tree follows Base's values.
  - Copy > Make copies snapshots siblings at once, named `_copy_for_`.
  - The menu's New and Rename accept duplicate names; the manager refuses them.
  - The Basic mode tip (lang:3254) describes the old model.
  - The derived-layer functions (`alternativesOf()` and the rest) are dead except for their harness.
  - The ready-made scenarios still store `s.demandMultiplier` implicitly, and the flow tests seed it.
- **CITED, again:** Bentley's Scenarios Manager page lists no Copy for scenarios. The Alternatives
  Manager has Duplicate and **Merge Alternative**.
  <https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/35002.html>,
  <https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/35003.html>
- **My own error:** my 2026-10-08 entry's "NOT FOUND: any Bentley merge alternatives command" was
  wrong. 35003.html lists "Merge Alternative: Moves all records from one alternative to another", and
  my own 2026-10-05 entry had already cited it. Wish-list row 4 of 2026-10-08 ("I found no Bentley
  merge") is wrong for the same reason.
- **CITED, ambiguous:** WaterGEMS "Creating Scenarios" says "By default, a new scenario comprises the
  Base Alternatives associated with each alternative type"
  (<https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-B9F73478EF5B4A5A88D3C38AF5BA95B1.html>).
  WaterCAD "Base and Child Scenarios" says child scenarios "Inherit data from a base scenario or other
  child scenarios". I do not know whether a new Bentley CHILD scenario starts on its parent's choices
  or on Base's. Tom's model assumes the parent's. Do not quote either page as settling it.
- **NOT FOUND (searched three ways):** a Bentley page saying that an edit in a scenario that still uses
  a Base alternative changes Base. That is my belief, not a citation. SPECULATION.
- **SPECULATION:** Copy scenario should be lazy, under Tom's own rule. The copy names the same
  alternatives. "Share edits" unticked means the first edit in a category creates the copy's own child
  alternative. Re-derive before relying on it.
- **SPECULATION:** fold the Text category into Presentation, so that one figure scenario is one
  alternative.

## 2026-10-21 — Sue: Tom's "Ask your AI agent" box, five example requests judged from a utility seat

Tom's idea, quoted by the caller: a box so a user's own AI agent can ask for, and edit, things the interface does not offer. Five examples: (1) set every elevation per the DEM, (2) set every elevation to 100, (3) advise on pump-curve efficiency, (4) demand multiplier plus coordinated pipe sizes to drain the tank(s) in 6 h, (5) pump curve + multiplier + pipe sizes to drain and fill 50% of tank volume daily. I read the journal tail and wishlist, `dev/scenario-alternatives.md`, and did two searches.

**Evidence (CITED, search-surfaced, secondary unless stated):**
- CITED, fetched directly: WaterISAC/AWWA TLP:CLEAR advisory, 2026-06-04, <https://www.waterisac.org/tlpclear-advisory-safeguarding-sensitive-operational-information>. After public-records requests from AI service providers (one asked for "all SCADA logs for 2026"), it urges utilities to "closely safeguard sensitive operational information" and warns that combining operational data "has the potential to reveal patterns, vulnerabilities, and system behaviors." A hydraulic model is the network layout. This is the data-leaving objection, from the sector's own information-sharing body, not from me.
- CITED, search summary only (not read in the primary): WEFTEC 2026 panel told utilities to sort which information is public, which needs protection, and which "should not be entered into AI systems" (wwdmag.com, "WEFTEC panel urges responsible, practical approach to AI in water sector").
- CITED, search summary only: prior art exists. An EPANET MCP server from Eurecat (Python, over ePyT, ~40 tools, setters for pipe diameter/roughness/pump/valve/tank/reservoir, and scenario tools that clone the baseline so the original is never mutated); an IAHR 2026 paper (Zanutto, Michalopoulos, Savic) on an MCP server for simulation and retrieval; and "EPANET-Agentic" (Fu, Savic et al., KWR), a multi-agent system tested on L-Town, C-Town and Net3, with human-in-the-loop for critical interventions. I could NOT read the Agentic PDF (binary, fetch failed), so I have no error rates from it. Finding the clone-the-baseline design in someone else's tool is the one independent confirmation of "agent edits land in a scenario".
- I did NOT find: an AWIA 2018 provision on AI, any state board ruling on a PE sealing an AI-edited model, or any utility submittal standard that mentions AI. Those are unknown to me, in full sentences.

**Verdicts per example (SPECULATION, my reasoning; re-derive before quoting):**
1. **DEM elevation: yes, with conditions, and it exposes a project rule.** CLAUDE.md says elevation fill has exactly two doors and "Do not add a third." An agent calling it is a third door unless it is defined as driving the second door (OBSERVED rule text in the caller's CLAUDE.md; code anchor `js/looped-network.js` "From Mapbox DEM"). Tom must decide that. Conditions: preview with count, min/max/mean change and the nodes that move more than a threshold; never overwrite an elevation the user typed or surveyed without it being listed; DEM is a land surface, not a survey, and the Terrain-RGB gate stays. This is a Base correction, not a what-if, so "always a scenario" is wrong here.
2. **Elevation = 100: trivially correct, and the most dangerous of the five** because it is a legal bulk overwrite of surveyed data. One undo and a count-and-confirm is enough. Real use is a placeholder before the DEM step.
3. **Pump efficiency advice: the one I trust most, because it edits nothing.** Condition: every number it states must come from a result cell (operating point, efficiency at that flow, share of EPS hours off the best-efficiency region, kWh) and cite which one. An agent-written figure with no cell behind it is the failure.
4. **Drain tank in 6 h by multiplier plus pipe sizes: do not trust as an autopilot.** Underspecified (from what level, pumps off?). A global demand multiplier is a lever, not a design; raising demand to empty a tank is not what a plan does. Planning asks the opposite, turnover and water age (cites in wishlist rows 4a). Pipe sizes change head loss, not tank outflow, unless pumps feed it. Allow it only as a solver-in-the-loop search that reports every trial run and that the answer is not unique.
5. **Pump curve + multiplier + pipe sizes for 50% daily cycle: first draft only.** It looks like a design and is not buildable: an invented pump curve matches no catalogue pump. Output must be a duty point (head, flow) to take to procurement, or a pick from the utility's own curve library, and it must confirm tank levels return to start at hour 24 in an EPS. Trust rank: 3, 1, 2, 4, 5.

**Five things I would ask in a real week (SPECULATION):** (a) model QA: orphans, dead ends at zero demand, C outside 60-150, elevations differing from the DEM by over 10 ft, pump shutoff head below static lift; (b) "in a new scenario Aged, set C=100 on every cast-iron pipe installed before 1950 in Zone 3" (selection by custom property); (c) "which nodes fall below 40 psi in Peak Hour versus Base and what pipe on the path carries most of the loss"; (d) scaffold planning-horizon scenarios 2030/2040/2050 with stated multipliers and switch CIP pipes on in the right year (Active Topology exists); (e) "write the methods paragraph and table of what differs between Base and scenario X" for the report.

**What would make me refuse (SPECULATION except where cited):** the model leaving the utility to a model provider I did not approve (WaterISAC, above); edits I cannot reproduce next week (same prompt, different result); any write to Base that was not individually confirmed; no record I can hand a reviewer; numbers stated in prose that the solver never produced; the agent changing pipe sizes without snapping to commercial sizes; a unit mix-up the agent cannot be questioned about. Reviewer acceptance: a reviewer accepts the model and its stated assumptions, not a chat; the engineer of record still signs. I do not know how any board treats AI assistance.

**Safeguards ranked by necessity:** 0 (precondition, not a safeguard) the model goes only where the user sent it, and the page says so, since a browser page with no backend cannot promise what the user's agent does with it. 1 preview and diff before any write (old, new, count). 2 every number in the agent's prose traceable to a solver result or a tool call. 3 scenario by default for design what-ifs, Base only by a separate named confirm. 4 a persistent change record in the project file (what, when, by agent, the op list), which is what lets a submittal exist. 5 one-step undo of the whole agent action. 6 the agent works through the same write seam (`setProp`) and validation as a person, never raw file edits. 7 selection scope and read-only default. At 2,000 nodes: the agent cannot hold the model in its context, so it needs aggregate queries and selection-based operations, and "every element" must be an operation, not a list.

**Would it change my year?** The QA lint, scenario scaffolding and change summary would. DEM fill would not (I have a GIS department). I would not replace WaterGEMS with it. The reason I would want it anyway is the same as my interoperability reason: if every agent action is an exportable, readable operation list, I can replay it elsewhere.

## 2026-10-28 — Sue: Demand in Properties (2-row idea) and a master Demands table

- **CITED.** EPANET 2.2 manual ch. 6: junction Demand Categories field shows a count; ellipsis opens the Demands Editor; [DEMANDS] allows unlimited categories per junction and replaces the [JUNCTIONS] demand. <https://epanet-manual.readthedocs.io/en/dev/6_objects.html> (search summary, secondary).
- **CITED (search summary, secondary).** Bentley: several demands per node are a "collection", edited in the Demand Control Center ("Add Demand to Element"); ModelBuilder loads spreadsheets with table type "Junction - Demand collection"; Customer Meter element is the 1:1 form with its own FlexTable. <https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/3100/importing-demands-from-a-spreadsheet>, <.../7557.how-to-edit-demands-globally.aspx>.
- **I DO NOT KNOW:** how often a real junction has more than one category (no published count found); InfoWater's demand editing.
- **OBSERVED.** js/lpn-inp.js:235-274 (Task 468): row 0 of a junction's demand list is its own demand, rest are extraDemands; customers extend the same rows (lines 278+). A master table is therefore a view over one existing structure.
- **SPECULATION.** Keep the inline Base demand + Pattern + "..." with a count; no "Basic demand" toggle; master table one row per demand: Junction, Category, Base demand, Pattern, Customer, Description. Answer file: scratchpad sue-demand.md.

## 2026-11-08 — Sue: what a 0-length pipe means (velocity, volume, quality, transient export)

- **CITED.** Bentley HAMMER CONNECT help, "Selection of the Time Step": no minimum pipe length; the time step is chosen so each pipe is a whole number of (wave speed x dt), and length OR wave speed is adjusted to fit (example: 0.02 s x 1000 ft/s = 20 ft); "many short pipes ... will prompt HAMMER to select a smaller time step"; Skelebrator can remove them; mixing very short and very long pipes "could require excessive adjustments"; a significant mean length adjustment means "the mass of liquid analyzed ... is significantly different"; no fixed limit, test sensitivity. <https://DOCS.BENTLEY.COM/LiveContent/web/Bentley HAMMER SS6-v1/en/GUID-A04E4B2C49E94CB9BADAAC7AB81DA6EF.html> (fetched).
- **CITED (search summary).** TSNet: integer segments per pipe, least-squares choice of dt minimising wave-speed adjustment. <https://tsnet.readthedocs.io/en/latest/transient.html>.
- **CITED (search summary).** EPANET quality: nodes sorted upstream to downstream so mass is conserved "even when very short pipes or zero-length pumps and valves are encountered"; parcels sized flow x dt. <https://tbn2net.com/help/SOLIDOSen/EpanetQualityAnalisysAlgorithm.html> (secondary mirror of the manual).
- **NOT FOUND:** public statements for InfoSurge, KYPipe Surge, Wanda, AFT Impulse on minimum length; any source on EPANET's treatment of a Length-0 PIPE specifically. I do not know them.
- **SPECULATION.** Transient tools do not accept a zero-length pipe in MOC; they need a node-to-node device (pump, valve) with no pipe, or a pipe lengthened to >= wave speed x dt (typ. 0.01-0.05 s x ~1000 m/s = 10-50 m). So a virtual pipe should export to a transient tool as a MERGED node (device between the same two nodes) when possible, never as a stand-in pipe, since a 1 ft stand-in forces a tiny dt or a mass error.
- **SPECULATION.** Reported velocity for a 0-length pipe: Q/A from its stated diameter is the only defensible number (continuity; it is the velocity of the neighbouring flow). Average of neighbours is wrong at a junction; zero is wrong whenever Q is not zero. Volume and travel time zero, so water age passes through unchanged.


## 2026-11-09 — Sue: Well assembly design (Task 822)
- **CITED.** EPANET source project.c valvecheck(): error 219 (valve on a fixed-grade node) applies only to PRV, PSV, FCV; a GPV may touch a reservoir. input1.c adjusts tank Vmin/Vmax/V0 by interpolating the volume curve at Hmin/Hmax/H0 and derives a nominal diameter from the curve (github.com/OpenWaterAnalytics/EPANET src/).
- **CITED.** The Driller (thedriller.com articles 88403, 86087): drawdown = P1V/P2 - P1V/P3, all absolute pressures (+14.7 psi), acceptance factor 30/50 at 28 psi precharge ~0.29. Search summary, pages not opened.
- **CITED.** Bentley WaterGEMS SS6 Hydropneumatic Tank Attributes (GUID-5E65E167...): "Pressure (Gas-Preset)" = precharge, "Atmospheric Pressure Head", Gas Law Exponent 1.0-1.4 (transient). Boyle is not named on the page.
- **SPECULATION.** All Well geometry below (GPV between reservoir and pump suction; tank elevation = ground with level = pressure head) is my own construction, not found in any source. Arithmetic done by hand: 86 gal, 38/40/60 psi, Patm 14.7: 3.15 gal at pump-on, 25.33 at pump-off, drawdown 22.2 gal.
- **I DO NOT KNOW.** EPANET's exact error code for a tank curve not covering Hmin..Hmax (recalled as 225, not verified); whether EPANET opens a tank outflow pipe at minimum level while a pump feeds the same node (I believe the link-by-link tankstatus closes it).

## 2026-11-13 - Sue: controls in scenarios, whole sets vs one control at a time (Tom's "better than WTG?")

- **CITED (search summary of Bentley wiki "Using Controls, Conditions, Actions and Control Sets in WaterGEMS and WaterCAD"; page itself redirected to a login, not opened).** Controls become scenario-specific by adding them to a control set and assigning that set to the Operational alternative the scenario uses. Default set is "All control statements". Logical controls with equal priority are ordered by position in the set. https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/24267/using-controls-conditions-actions-and-control-sets-in-watergems-and-watercad
- **CITED (fetched).** WaterCAD CONNECT Help, Controls Editor: column "In Active Control Set" "indicates if the control is in the active control set"; edited by right-click "Edit Control Sets" -> Control Sets Editor. https://docs.bentley.com/LiveContent/web/Bentley%20WaterCAD%20CONNECT%20Edition%20Help-v1/en/GUID-F4645167-3690-4149-8B87-1E234FB3F2BE.html
- **I DO NOT KNOW** whether one control can sit in several sets. The "In Active Control Set" checkbox design suggests controls are shared rows and a set is membership, not a copy (SPECULATION). If so Mary's "copy the set" description may overstate the cost; ask her.
- **I DO NOT KNOW** AWWA M32 4th ed. text on scenario/control management; searches returned only catalogue blurbs. Do not cite M32 for this.
- **SPECULATION:** Whole-set choice buys: a regime validated as a unit, a name that matches an operating mode, a reviewable list for a submittal. Per-control override buys: small diffs; costs: half-changed regime, parent-change surprises, order/priority interactions. Recommendation given: named control sets as a scenario-overridable reference (like curves), per-control override not now.
- **SPECULATION:** the project's other overrides are scalar properties of one element; a control is a statement about several elements and an order, so the property-override pattern does not transfer cleanly.


## 2026-12-21 — Tanks in criticality (Tom's question after Net2 pipe 1)
- CITED: Chu-Ketterer et al., PMC10394753 (https://pmc.ncbi.nlm.nih.gov/articles/PMC10394753): each pipe closed for 48 h in an EPS; junction "impacted" if pressure < 20 psi; tank-outage and source-loss run as separate scenarios (72 h). Tank is simulated, not assumed a source or non-source.
- CITED: Bentley wiki "Running a Criticality Analysis" (communities.bentley.com .../4615/running-a-criticality-analysis, now behind a login/redirect): with hydraulic engine off, "if a node is connected back to a source, it is assumed the demand is met"; on, shortfall comes from a full hydraulic run. I could NOT read what it says about tanks; do not claim WaterGEMS counts tanks either way.
- CITED: WNTR docs/search (usepa.github.io/WNTR; repo has a pipe-criticality script, pressure-dependent demand, closure as break). Nothing found on tank volume vs closure duration.
- CITED: tank cycling targets (waterworld.com "The Water Storage Trio"; EPA tank spreadsheet protocol): 20-33% of volume daily, turnover every 2.5-5 days (WRF 2.5 days); Ohio EPA 20% required, Georgia 30-50%.
- NOT FOUND: any source that folds tank emergency-storage duration into a pipe-failure rating. Not found: InfoWater, KYPipe, AWWA M32 treatment of tanks in criticality (not read).
- SPECULATION: practitioners treat a tank as a time-limited source; outage duration is the missing parameter. Several tanks low at once is plausible in late-afternoon peaks and in a pump-station-out; unsourced.


## 2026-12-22 — Sue: fire flow baseline-exclusion rule; criticality 24 h default
- CITED (search summary + fetched Bentley SS6 help GUID-C6BF82B2...): WaterGEMS/WaterCAD fire flow has residual (at the node), zone, and optional system minimum-pressure constraints; the system one covers all nodes and "if any node in the model, even outside the zone, is below the constraint, the run may fail". Help says a steady-state run with no fire flow is done first to confirm constraints can be met. The help page does NOT say what happens to a node already failing at baseline. https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-C6BF82B2-253F-4845-B60F-718A63FB1F8F.html
- CITED (search summary of Bentley technote "Understanding automated fire flow results", page now behind login; fetch returned only a title): the fix for a node that will not meet zone pressure is manual: move it to another zone, or list it under "nodes to exclude", which excludes it from zone/system checks, not from the fire flow test. Velocity is a separate constraint; the run stops with a warning on violation.
- NOT FOUND: any tool or standard that EXCLUDES baseline-failing nodes automatically; InfoWater's treatment (only found a max-velocity constraint on assigned pipes); AWWA M31 text on this. I do not know them.
- CITED: Bentley wiki "Critical Valves Analysis": EPS run with duration set to how long the valve would be closed. WaterGEMS Criticality: no tank-duration setting found. WNTR/Chu-Ketterer: 48 h pipe closures, 72 h source scenarios (prior entry).
- OBSERVED: fireflow-design lang.ec.en.php:4925-4928 minpressure/maxvelocity keys; criticality-outage lang.ec.en.php:5121-5127 outage keys, with an unlimited-mode note and baseline_nosupply count.
- SPECULATION: baseline exclusion is orthodox IN SPIRIT (same as Bentley's manual exclusion/zone move) but unorthodox as an automatic default; an auditable list makes it defensible. Pipe half is the same logic and equally defensible if listed. 0 of 92 to 85 on Net3 shows the limit and model are mismatched (Net3 is not a design-standard network), so the report must show both counts.
- SPECULATION: 24 h is a plausible default only as a labelled screening value; no source found for 24 h. Multi-day pipe closure studies use 48 h (Chu-Ketterer); repair-time guidance varies by diameter.


## 2026-12-29 - Sue: criticality outage timing, fire flow table layout (Tom's "expected thing")
- CITED (prior entries, 12-21/12-22): Bentley "Critical Valves Analysis" runs an EPS with duration set to how long the valve is closed; Chu-Ketterer PMC10394753 closes each pipe for 48 h from the start of an EPS. Neither sweeps start times in what I found. I did not re-fetch them today.
- CITED (search summary, secondary; Scribd copies unofficial): NFPA 291 rates hydrants at flow available at 20 psi residual; AWWA M17 suggests >=10 psi static-to-residual drop; municipal test form (Pittsburgh hydrant_flow_test_report.pdf) lists static, residual, pitot, and projected flow @ 20 psi. https://www.pittsburghpa.gov/files/assets/city/v/1/pli/documents/hydrant_flow_test_report.pdf
- OBSERVED: criticality-outage lib/lang.ec.en.php:5114,5122,5126-5127 (start = screen step, blank/0 = to end; note counts steps). fireflow-design js/looped-network.js:88160-88195: columns are grouped "Limited by" (Junction, Flow) and "Worst effect" (Asset, Pressure, Velocity, [Time], How many others); Residual held = pressure at available flow.
- SPECULATION: "whole run" expected = outage from 0:00 (start of simulation) for a stated duration; a sweep of start times is a separate, N-times-costlier study. A literal zero should mean zero; snapshot-mode tank requirement 0 h = any tank counts is literally true.
- I DO NOT KNOW: whether WaterGEMS Criticality has a start-time input; whether the step at outage end counts as open or closed in the built code.


## 2026-12-30 - Sue: criticality timing wording, "Whole run", zero-hour outage
- CITED (fetched): InfoWater Pro Pipe Break help has ONE timing input, Rupture Time ("Select Time"); before it the pipe operates normally; default time zero; no duration field on that page. https://help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide/files/GUID-BA90C76B-EF29-40A7-B646-0AD5712E32A7.htm
- CITED (search summary): Autodesk blog "How to find critical pipe bursts": burst start = time of each pipe's minimum upstream pressure, end = start + 1 h, vary 1-3 h. https://www.autodesk.com/blogs/water/2020/11/06/how-to-find-critical-pipe-bursts/ ; Protector tutorial evaluates at 06:00.
- CITED (search summary): Bentley "Running a Criticality Analysis" and Critical Valves page: duration comes from the scenario's EPS; no separate start-time field found. https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/4615/running-a-criticality-analysis
- OBSERVED: on feat/criticality-outage the criticality box offers only 'now' and 'run' (looped-network.js:88878-88880, label lpn_crit_when_run 'Extended period'). lpn_when_run 'The whole run' survives ONLY in the Demand scale box (looped-network.js:89356). Fire flow box has now/hour/minp/all/dur (87546-87552). Zero refused at lpn_crit_outage_zero (lang 5125) while lpn-criticality.js:247 already treats 0 as "no limit".
- SPECULATION: a zero-hour outage = snapshot at the start time with tanks as sources.
- I DO NOT KNOW: whether WaterGEMS or InfoWater accept a zero duration.
