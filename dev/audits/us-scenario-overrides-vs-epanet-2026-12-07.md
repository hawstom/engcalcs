# Scenario overrides typed in US units, against EPANET 2.2 (audit 6, 2026-12-07)

Follows `scenario-overrides-run-vs-epanet-2026-11-22.md` (the SI case) and `pbv-gpv-vs-epanet-2026-12-06.md`. Same method and tolerances (head, level, pressure, headloss 1 mm; flow 2e-6 m3/s or 1e-5 of the largest; tank volume as the script states; valve setting 1e-6).
The question: a project in US units (gpm, ft, psi, inches) with a scenario that overrides element values; does the page's solve match EPANET 2.2 reading an `.inp` with those values written in by hand?
Each fixture runs the page's own path (import, `createScenario`, `setProp`, `assembleModel`) in BOTH engines (built-in loop = NATIVE, page's EPANET bridge = BRIDGE) at every reporting time (49 frames, 48 h), against the
vendored EPANET engine (RAW) run on the ORIGINAL US file with the overridden numbers typed in by hand, in its own units (never our export), brought to SI with the parser's scale. Script:
`eps-audit-vs-epanet.js --one=<inp> --scenario=<json>`; gate: `eps-audit-fixtures-harness.js` (run by `run_harnesses.sh`, hence `check_all`). The script gained one thing: a scenario prop value written `"x2"` means the element's own Base number times 2 (an emitter coefficient is stored in SI and the page never shows it, so there is no number to type).

## What was covered

Fixture `usovr.inp`: GPM, feet, inches, psi, H-W. A reservoir on a head pattern, a pump (3-point curve PC1 in gpm and feet, a second curve PC2), a tank floating on the system, PRV, PSV, FCV and TCV, emitters on two junctions, a demand pattern, FCV closed and reopened by controls, a pipe stated Closed. Six scenario fixtures, one per kind of element, so a failure points at its kind. The values are the typed ones (diameter 14 in, demand 110 gpm, elevation 120 ft, setting 48 psi), the page stores them as typed and converts them at assembly.

| Scenario | Overrides (as typed, US) | Moved the answer by |
|---|---|---|
| `usovr.pipes` | diameter P0 12 to 14 in, PT 8 to 6 in; roughness P4 120 to 100, P1 120 to 140; minor loss K P11 2 to 8, P2 0 to 5; status P13 Closed to Open, P12 Open to Closed | 1.5 m |
| `usovr.nodes` | base demand B 70 to 110 gpm, C 90 to 60; elevation E 100 to 120 ft, F 96 to 80, B 98 to 110; emitter B and D2 doubled; reservoir head R1 12 to 30 ft | 38 m |
| `usovr.tank` | T1 base elevation 230 to 225 ft (with the ground), initial level 12 to 18 ft, diameter 60 to 45 ft, minimum level 2 to 4, maximum level 30 to 26 | 0.9 m |
| `usovr.pump` | pump speed 1.0 to 1.08 | 17 m |
| `usovr.pumpcurve` | which curve the pump states, PC1 to PC2 | 16 m |
| `usovr.valves` | PRV1 40 to 48 psi, PSV1 50 to 80 psi, FCV1 80 to 120 gpm, TCV1 loss coefficient 4 to 9 | 27 m |

"Moved" is the engine's own difference between the unedited file and the hand-edited one, so a scenario that changes nothing fails the gate. Each is also checked not to reach Base (model and built-in run identical to those before the scenario existed), to answer differently from Base, and the same again after a switch back (`switchCheck`, all true).

## Results (worst difference over 49 times)

| Run | BRIDGE vs EPANET | NATIVE vs EPANET | status differences | export vs file (EPANET on each) |
|---|---|---|---|---|
| `usovr` (Base) | head 1.1e-7 m | head 2.8e-7 m, flow 6.8e-8, tank volume 7e-5 | 0 | 7.8e-4 m |
| `usovr.pipes` | head 8.0e-4 m | head 8.0e-4 m, flow 6.9e-8 | 0 | 8.0e-4 m |
| `usovr.nodes` | head 3.8e-4 m | head 3.8e-4 m, flow 3.4e-8 | 0 | 3.8e-4 m |
| `usovr.tank` | head 7.8e-4 m | head 7.8e-4 m, volume 1.0e-3 | 0 | 7.8e-4 m |
| `usovr.pump` | head 7.9e-4 m | head 7.8e-4 m | 0 | 7.9e-4 m |
| `usovr.pumpcurve` | head 7.9e-4 m | head 7.9e-4 m | 0 | 7.9e-4 m |
| `usovr.valves` | head 7.8e-4 m | head 7.8e-4 m | 0 | 7.8e-4 m |

All inside tolerance, both engines. The 4e-4 to 8e-4 m is EPANET's own rounded unit constants, as in audit 5 finding 2: it equals the column "export vs file", where EPANET reads the US file and then the page's SI export and none of our solver is involved. The harness holds that column to 1 mm.

## Findings

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | No difference in how an override typed in US units is converted: pipe diameter (in), demand (gpm), elevation (ft), tank levels and diameter (ft), reservoir head (ft), PRV/PSV settings (psi), FCV setting (gpm), emitter, speed and curve reference all reach both engines exactly as a Base value does | audit | none; fixtures added |
| 2 | A tank's EPANET Elevation is the page's tank base (`bottomElev`), not its ground (`elev`). A scenario that overrides only `elev` moves nothing in the solve; one that overrides only `bottomElev` solves right but the page's pressure AT THE TANK is measured from the ground, EPANET's from the base (1.5 m for a 5 ft difference) | by design (Task 787), not US specific | not changed; the fixture moves both together |
| 3 | A PRV whose downstream side another path can lift above the setting (here a tie from B2 to C2, with PRV1 closed and reopened by controls) makes the built-in loop fail to converge in one hour (101 iterations at 3 h) where EPANET converges; the frame then has B 4.3 m low and PRV1 flow 7e-4 vs ~0 m3/s, and from 8 h a status difference (PRV1 open in EPANET, closed here). The bridge matches EPANET | native solver, PRV state sequence at a pattern step; unit independent (the solver is SI inside) | FIXED on `fix/prv-tie-converge` (commit 08c35d323). Not a PRV logic fault: prvstatus()/valvestatus()/prvcoeff() already matched hydstatus.c and hydcoeffs.c. The cause was the emitter at B (the PRV's downstream node): the built-in loop linearized it in head and restarted each step at zero emitter flow, where EPANET solves it in flow (hydcoeffs.c emittercoeffs()/emitterheadloss(), hydsolver.c newemitterflows(), EmitterFlow 1 cfs at inithyd() then carried), so trial 1 of every step swung the flows, reversed PRV1 and cycled it. The extended-period solve now does it EPANET's way; trial counts and relative errors match EPANET's. Held by fixture `usovrtie` (the recipe below as a file). Recipe: `usovr.inp` plus pipe `P7  B2  C2  650  4  120  0  Open` and controls `LINK PRV1 CLOSED AT TIME 40` / `LINK PRV1 OPEN AT TIME 44`; the fixture leaves both out |
| 4 | EPANET's energy block, read from the US binary, gives kWh per million gallons (973 for PC1) where the page's summary says kWh/m3 (0.257); same figure, 3785.4 gallons per m3 | the audit script's reading of the engine, not the page | not changed; `usovr` is not in `HAS_PUMPS` (its energy comparison is not held) |

## Fixed

Nothing: no difference in the conversion or assembly of a scenario override was found.

## Remains / not checked

- The harness writes the override through `setProp()` with the number as the page stores it. The typing path (a pane cell or the dialog calling `emitterToStore()` and its siblings) was not driven; for the emitter, the one value converted before `setProp()`, the stored round trip is `emitterToDisplay()`/`emitterToStore()` and is not fixtured against EPANET here.
- Unit changes after a scenario exists (a visitor switches the project from US to SI with overrides in place) were not run against EPANET; `scenario-all-overridable-harness.js` covers elevation and tank diameter conversion only.
- PBV and GPV settings in US are audit 5. Pump speed pattern, head pattern, volume curve and mixing overrides, a tank's Can overflow and Minimum volume in US, and pipe length overrides were not run in US.
- Rule-driven or control-driven changes of an overridden setting, and a scenario on a pump with a stated efficiency curve (energy), were not covered.
- Pressure-driven demand and emitter exponent other than 0.5 under a US override.
