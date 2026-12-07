# PBV and GPV over an extended-period run, SI and US, with scenario overrides, against EPANET 2.2 (audit 5, 2026-12-06)

Follows `scenario-overrides-run-vs-epanet-2026-11-22.md`. Same method and tolerances (head, level, pressure, headloss 1 mm; flow 2e-6 m3/s or 1e-5 of the largest; tank volume as the script states; valve setting 1e-6).
Each fixture runs the page's own path (import, `createScenario`, `setProp`, `assembleModel`) in BOTH engines (built-in loop = NATIVE, page's EPANET bridge = BRIDGE) at every reporting time (49 frames, 48 h), against the
vendored EPANET engine (RAW) run on the file itself: the original `.inp` for a base run, the original with the overridden value typed in by hand for a scenario (never our export). Script:
`eps-audit-vs-epanet.js --one=<inp> [--scenario=<json>]`; gate: `eps-audit-fixtures-harness.js` (run by `run_harnesses.sh`, hence `check_all`).
EPANET source for the semantics: 2.2 C source, `hydcoeffs.c` `pbvcoeff()` (a PBV holds its setting as the head drop; it acts as an open TCV when the setting is MISSING or 0, or when its own minor loss already exceeds the setting) and
`gpvcoeff()`/`curvecoeff()` (the loss is read off the head-loss curve by |flow|, extrapolated along the end segments, signed by the flow direction), `hydraul.c` `setlinkstatus()` (a control or rule OPEN/CLOSED clears a PBV's setting), and `controls.c` (a numeric `LINK id value` control on a PBV sets its pressure drop).

## What was covered

| Item | Network | What was compared |
|---|---|---|
| 1. PBV setting as a pressure drop; flow with no demand; setting above the supply head; open by its own minor loss; setting changed, closed and reopened by controls | `pbvgpv.inp` (SI, LPS, metres, H-W): PBV1 12 m (control sets 18 at 10 h, CLOSED 30 h, OPEN 32 h, 7 at 40 h), PBV2 95 m (above the head: negative pressure downstream), PBV3 10 m on a dead end (zero flow), PBV4 5 m with minor loss 400 (open by its own loss at 33 of 49 times) | heads, pressures, demands, tank level and volume, flows, velocity, headloss, status, valve setting, both engines |
| 2. GPV head-loss curve; flow below the first point and above the last; reverse flow; OPEN/CLOSED by time and by tank level | same file: GPV1 (curve GC2, first point 4 L/s; closed by a level control on T1, flow below its first point at 15 times), GPV2 (GC1, flow above its last point, 20 L/s, at 33 times; CLOSED 20 h, OPEN 24 h), GPV3 between a reservoir on a head pattern and the network (flows backwards at 42 of 49 times) | same |
| 3. US units | `pbvgpv-us.inp`: the same network in GPM, feet, inches and psi (PBV settings in psi, numeric controls in psi, tank levels in feet, curves in gpm and feet) | both engines against the engine on the page's SI export, and the original US file against the export (heads) |
| 4. A PBV setting changed by a scenario | `pbvgpv.setting.scn.json` (PBV1 12 to 20, PBV2 95 to 60, PBV3 10 to 15, PBV4 5 to 2); `pbvgpv-us.setting.scn.json` (the same four, typed in psi: 25, 80, 20, 3) | both engines in the scenario against EPANET on the ORIGINAL file with the numbers written in by hand; the US reference is run in its own units and brought to SI with the parser's scale |
| 5. A scenario that changes which curve a GPV states | `pbvgpv.curve.scn.json`, `pbvgpv-us.curve.scn.json` (GPV1 GC2 to GC3, GPV2 GC1 to GC3) | the same |

Cover counts the gate holds (so a fixture cannot go on passing without testing its case): PBV active (head loss equals the setting) 104 times, open by its own minor loss 33, closed 2, no flow 49; GPV flow below the first
curve point 15, inside 68, above the last 33, reverse 42, closed 31; 10 distinct valve settings and 10 status changes. Scenarios move the answer by 35 m (setting) and 3.3 m (curve) in SI, 38.8 m and 3.3 m in US, and each is
checked not to reach Base, to answer differently from Base, and the same again after a switch back (`switchCheck`, all true).

## Results (worst difference over 49 times)

| Run | BRIDGE vs EPANET | NATIVE vs EPANET | status differences | export vs file (EPANET on each) |
|---|---|---|---|---|
| `pbvgpv` (SI) | 0 | head 7.6e-5 m, flow 9.2e-7 m3/s, tank volume 4.4e-3 m3, valve setting 1.4e-14 | 0 | 0.0 m |
| `pbvgpv-us` | 2.8e-14 m | head 1.2e-4 m, flow 1.1e-6, valve setting 1.4e-14 | 0 | 4.6e-4 m |
| `pbvgpv.setting` (SI scenario) | 0 | head 7.4e-5 m, flow 1.0e-6, valve setting 7.1e-15 | 0 | 0.0 m |
| `pbvgpv.curve` (SI scenario) | 0 | head 6.2e-5 m, flow 6.1e-7 | 0 | 0.0 m |
| `pbvgpv-us.setting` (US scenario) | head 4.8e-4 m, headloss 2.4e-4 | head 5.3e-4 m, flow 9.8e-7, valve setting 3.6e-15 | 0 | 4.8e-4 m |
| `pbvgpv-us.curve` (US scenario) | head 5.0e-4 m | head 4.0e-4 m, flow 9.7e-7 | 0 | 5.0e-4 m |

All inside tolerance. Valve settings agree to rounding at every time: an active PBV's setting, a control-changed setting (18, then 7), the cleared setting after OPEN/CLOSED, and the overridden one.

## Findings

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | No difference in PBV or GPV behaviour, either engine, SI or US, base or scenario | audit | none; fixtures added |
| 2 | US files: 4e-4 to 5e-4 m between EPANET reading the US file and EPANET reading the page's SI export, largest at the hours a PBV is open by its minor loss (21 m of loss) | EPANET's own unit constants, not ours | recorded |
| 3 | A closed link that cuts a demand node off from every fixed-head node: the built-in loop refuses the run (`unreachable`), EPANET and the bridge run it and report a head of about -1.0e7 m at the cut-off node (B at 30 h and 31 h with PBV1 closed) | difference by design, not PBV or GPV specific | not changed; see below |

### 2. US constants

The hand-typed US file, and the SI file the page writes from it, differ by up to 5.0e-4 m in EPANET itself (column "export vs file", which runs EPANET on both and touches none of our solver). The size follows the loss: 2.4e-5
relative on 21 m. That is the size of EPANET's rounded unit constants (it converts L/s to cfs with 28.317, the exact figure being 28.31685, 1.1e-5 on flow and 2.2e-5 on a loss that goes as flow squared). The same 5e-4 m
appears in BRIDGE and NATIVE, which read the SI export. Both stay under the 1 mm tolerance; the SI fixture shows 0.0.

### 3. A closed valve that isolates a node (not changed)

The first draft of the fixture closed PBV1 and GPV1 with a control while the only path to their demand nodes ran through them. The built-in loop answered `{code: 'unreachable', ids: [B, B2]}` and ran nothing; the bridge ran and
gave EPANET's answer, -1.03e7 m at B. Refusing is the better behaviour for the visitor (the EPANET figure is not a head), and it is not specific to these valves (any closed link does it), so the fixture carries bypass pipes
(P5, P6, P7) and the case is only recorded. It is a visitor-facing difference between the two engines (one refuses, one shows a number that means nothing), so it needs Tom's word before anything is changed.

## Fixed

Nothing: no difference was found.

## Remains / not checked

- A PBV or GPV setting changed by a rule (`[RULES]`) every step; a PBV stated `CLOSED` in `[STATUS]` with a later control OPEN; a GPV given a numeric control (the page refuses it in both engines by name, as EPANET's reading of a GPV setting is a curve index).
- A US scenario of a GPV curve in which the new curve's own points are typed (curves are document objects; only the reference is overridden here).
- Quality (chlorine, age, trace) through a PBV or GPV; energy (neither valve has a power cost).
- Fixtures are 14 links; a large network with hundreds of PBVs was not run (steady state on Net1 and Net3 with pipes turned into PBV and GPV is held by `native-pbv-gpv-harness.js`).
- The page's live transport and the Properties and Tables panes for PBV and GPV; this is the solver and the assembled model only.
