# Converting a project's units while scenarios exist, against EPANET (audit 9, 2026-12-19)

Closes the line in `dev/session-handoff.md` that listed "a unit switch after a scenario exists" as never audited. Follows `us-scenario-overrides-vs-epanet-2026-12-07.md` (overrides typed in US units) and `scenario-overrides-run-vs-epanet-2026-11-22.md`.

**The question.** EPANET's hydraulics and quality do not depend on the unit system. A project converted from US (gpm, ft, in, psi) to SI (L/s, m, mm, m of water) and back must give the same EPANET answer in every scenario, and the `.inp` it then exports must run in EPANET to the same answer.

## What the page offers

Three doors, all calling `convertUnitValues(name, k, decimals, probe, fromKey)` in `js/looped-network.js`, which rewrites the stored numbers one unit selector decides, Base and every scenario's overrides together (it must not go through `setProp()`):

- one selector (`onUnitChange`): the dialog "Convert inputs from {old} to {new}?" with Convert, Keep, Cancel and a Decimals field;
- the SI and US buttons (`onUnitPreset`): the same dialog, one block per unit the click changes;
- File, Convert as (`convasApplyUnits`): the same function on a copy.

Keep reinterprets (the standing rule, untouched by this audit). Only Convert is audited here. Convert converts values; it never touches a coordinate (`unitServes()`: no unit decides a coordinate), so the drawing is not scaled (see row 9).

## Method

`dev/lpn-spike/unit-convert-scenarios-vs-epanet-harness.js` (registered by its name, so `run_harnesses.sh` and `check_all` run it; 45 s). For each source it opens the file the way a visitor does, gives it eight scenarios, then clicks Convert on the SI button, Convert on the US button, and walks the same journey one selector at a time (the second door), and Decimals 2.

- Sources: Net1, Net2, Net3 (`dev/water-network-examples/*.inp`, US), `mixed` and `mixed-dw` (new fixtures, `dev/lpn-spike/fixtures/unit-convert/`: a curve pump and a constant-power pump in parallel, a cylindrical and a volume-curve tank, tank-level, pressure and flow controls, rules, chlorine with a wall reaction, PRV and FCV, emitters; the second under Darcy-Weisbach with an absolute viscosity and diffusivity), `usovr` (valves, emitters, curve pump), and the shipped `Net1-Scenarios-SI` going SI to US. `--all` adds `pbvgpv-us`, `Net1-Scenarios`, `Community-well-tank`, `Fire-flow-extension-SI`, `Valves` and `Net3-Novato-CA-World` (all pass).
- Scenarios per source: Base; `S pipes` (diameter, roughness, minor loss, length of four pipes, status, a pointer to a second library pipe); `S nodes` (elevation, base demand, initial quality of five junctions, emitter, a second demand category, required fire flow, reservoir head); `S tank` (level, minimum and maximum level, diameter, base, ground, minimum volume); `S pump` (speed); `S valves` (PRV, PSV, PBV, FCV settings); `S all`; `S settings` (the scenario's own Minimum pressure, Required pressure, Head error limit, Flow change limit, Wall reaction coefficient, Velocity warning limit). All through `setProp()` or `setScenarioSetting()` with the numbers as typed.
- Per scenario, before and after every conversion: (a) the assembled model, element by element, so a line names the property that crossed in the wrong unit; (b) the page's EPANET bridge, every reporting time: heads, pressures, demands, tank levels, flows, node quality; (c) the `.inp` the page exports, run in the vendored EPANET (whole hours; its own unit scale; the engine's SI POWER double conversion undone as `native-eps-energy-truth.js` does); (d) the typed values read back through `effective()` against their unit factor (a number the solver never reads, such as a required fire flow, is invisible to the model); (e) after the round trip, the stored numbers against the originals.
- Tolerance: head, level, pressure 2 mm plus 2e-5 of its size (EPANET's own convergence; matters only at -330 m in Net2's unphysical drained-tank scenarios); flow 2e-6 m3/s or 1e-5 of the largest; a Settings number 5e-6 (the page holds a converted setting to six significant figures); every other stored number 1e-9 (12 significant figures). Quality: 1e-3, or three times the source's own noise floor. Net2's quality moves 3e-3 when an elevation moves by 1e-12 (EPANET's parcel merging), so Net2's quality cannot discriminate; Net1, Net3 and the fixtures can (floors 1e-7 to 1e-6).

## Differences found (before any change)

| # | Case | What differs | Whose | Status |
|---|---|---|---|---|
| 1 | Net1, Net3, `Net1-Scenarios` (US to SI), `Net1-Scenarios-SI` (SI to US) | Control and rule thresholds kept their old number: `LINK 9 OPEN IF NODE 2 BELOW 110` was 110 ft, then 110 m. Tank levels in Base differed by 12 m, heads by 48 m, the pump cycled at other times; the `.inp` exported after Convert carried the old numbers. Controls: tank level, junction pressure, a numeric valve setting; rules: LEVEL, PRESSURE, FLOW and SETTING clauses, in every control set | ours | fixed, `37f5dce87` |
| 2 | every source with chemical quality (Net1, Net2, Net3, fixtures) | First-order wall reaction coefficient is a length per day. Global `-1` ft/day became `-1` m/day (a third as much wall decay), per-pipe and per-scenario `wallCoeff` and a scenario's own Global wall likewise | ours | fixed, `ac1f1b2c7` |
| 3 | `mixed` | A library pipe's diameter (and a Darcy-Weisbach roughness, and wall coefficient) was not converted: a pipe naming the type `8` in became 8 mm | ours | fixed, `ac1f1b2c7` |
| 4 | `mixed` | A scenario's own Settings numbers (Minimum pressure, Required pressure, Head error limit, Flow change limit, Wall coefficient) kept the old number; only the project's own were converted (the Velocity warning limit already was) | ours | fixed, `ac1f1b2c7` |
| 5 | every source with a junction | A junction's Required fire flow (Base and scenario override), typed in the flow unit, was not converted: 500 gpm became 500 L/s. Not visible to the solver, found by reading the typed value back | ours | fixed, `544da8230` |
| 6 | `mixed` | A constant-power pump's power (hp under a US flow unit, kW otherwise) was left as typed: 25 hp became 25 kW (a 34 percent weaker pump), Base and scenario | ours | fixed, `544da8230` |
| 7 | `mixed` | A VOLUME curve (depth against volume, both read in the Elevation/Head unit and its cube) was left in feet: 5 ft deep, 9000 ft3 became 5 m, 9000 m3 | ours | fixed, `544da8230` |
| 8 | `mixed-dw` | An absolute Viscosity (1.1E-5 ft2/s) and Diffusivity (1.3E-8) are in ft2/s under a US flow unit and m2/s otherwise; the number stayed, so the water became 10.76 times as viscous (EPANET reads a value above 1e-3 or 1e-4 as relative, below as absolute) | ours | fixed, `aedbc8752` |
| 9 | a drawn project (no georeference) with Automatic pipe lengths | Convert multiplies each `_length` by the unit factor, and leaves the drawing: 1000 drawn units, length 1000 ft, becomes 304.8 m, and the first geometry update afterwards (a dragged node, a reshaped pipe, a reopen that rebuilds) writes the Auto length from the drawing again, 1001 m, 3.28 times as long. A project whose pipes state their own length (any `.inp`) is unaffected; a geographic project is unaffected (its auto length is geodesic times the unit factor) | ours, but the repair is a decision | OPEN for Tom, below |
| 10 | Net2 scenarios `S nodes`, `S tank`, `S all` | Head differs by 2 to 4 mm at -330 m, 20 m at 1.9e7 m; quality by 2e-3 | EPANET: these scenarios drain Net2's only tank and leave it with no source; the same model moved by 1e-12 gives the same differences | none; tolerance and noise floor stated above |
| 11 | `mixed-dw`, round trip | A Darcy-Weisbach roughness read from the file in millifeet comes back from SI in feet, the US preset's own unit (0.45 mf became 0.00045 ft) | by design (the preset names a unit) | none; the model compares equal |

Not differences, checked and clean: pipe diameter, roughness (Hazen-Williams, Darcy-Weisbach), minor loss, length (typed); junction elevation, base demand, a second demand category, emitter, initial quality; tank level, minimum and maximum level, diameter, base, ground, minimum volume; reservoir head; pump speed, head curve points (flow and head); PRV, PSV, PBV, FCV and TCV settings; GPV head-loss curves (`pbvgpv-us`); status; velocity limit; Settings defaults for new assets; Well assemblies (`Community-well-tank`); a geographic project (`Net3-Novato-CA-World`); the typed-number round trip (12 significant figures, Decimals 2 rounds to two places and no further); `onUnitChange` one selector at a time against the buttons; quality (chlorine) at every node, every hour.

## Results after the fixes

All of the above sources: model identical (to 1e-5, the Settings rounding), EPANET frames identical, exported-`.inp` run identical, in US to SI, SI to US, the round trip, and one selector at a time. A mutation (the control conversion removed) fails 41 checks.

## Open for Tom

1. **Row 9, the drawing.** Three ways to make an Auto length and a converted unit agree on a drawn (non-georeferenced) project; none built. (a) Convert also scales every coordinate, vertex, label anchor and backdrop by the factor, so the drawing is in the new length unit (this overrules "no unit ever decides a coordinate" and needs `doc.origin` handled); (b) Convert turns Auto off on every pipe that has it, so the converted lengths stay typed; (c) Convert asks nothing and Auto pipes are re-measured from the drawing (what happens now, silently). A warning in the Convert dialog is a fourth.
2. **The dialog's field list is the scope** (`unitServes()`, one name per line). Added from existing strings only: Wall reaction coefficient (Length), Pipe types (Diameter), Controls and Rules (Elevation/Head, Pressure, Flow), Required fire flow (Flow). **Not named** because no existing string says it: pump power (hp and kW), viscosity and diffusivity, a volume curve's points, a scenario's own Settings. They convert, and the dialog does not list them.
3. **Colour breaks and contour intervals** are typed in a unit (`refreshValueColors()` says so) and are not converted. Not hydraulic; not audited; listed so the decision is made on purpose.

## Not checked

- The built-in solver after a conversion (only EPANET, the reference, was run; the built-in loop reads the same SI model, which is compared field by field).
- MSX, `[RULES]` PRIORITY and clock times (they are not numbers any unit decides); pressure-driven demand models; pump energy cost.
- The Convert as wizard's own copy path (`convasApplyUnits`) beyond its shared `convertUnitValues` and the `fromKey` it now passes; `convert-as-harness.js` and `convert-as-fotobi-harness.js` still pass.
- A browser: the dialog was driven through the stub's dialog, not in Chromium.
- Quality over Net2 (noise floor 3e-3), pump efficiency curves, a scenario that overrides the wall reaction order.
