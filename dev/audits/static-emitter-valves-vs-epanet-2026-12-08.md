# A static solve with emitters beside every valve type, against EPANET 2.2 (audit 7, 2026-12-08)

Follows `us-scenario-overrides-vs-epanet-2026-12-07.md` (finding 3: the extended-period emitter solved in its flow). Same tolerances: head 2 mm (the `native-valve-harness.js` bound), flow 2e-6 m3/s or 1e-5 of the largest, emitter flow and delivered demand the same as flow.
The question: a single-instant solve (`EngCalcs.lpnSolve`, no `opts.epAcc`) still linearized the emitter in head. Does that fail the way the EPS loop did?

## Method

131 constructed cases, each solved by `lpnSolve` and by `lpnSolveEpanet` (the vendored EPANET engine on the `.inp` the page writes) at Accuracy 1e-5. Compared: every node head, every link flow, emitter flow at every emitter (`C (H - z)^n`, read from each engine's heads), delivered demand, convergence of both, and each valve's state (closed / open / active, classified from each engine's own answer by the same rule: PRV downstream pressure equals setting, PSV upstream, FCV flow equals setting, PBV drop equals setting). Cases and comparison: `dev/lpn-spike/static-emitter-cases.js` (run alone for the table); gate: a section of `native-valve-harness.js`.

| Group | Cases |
|---|---|
| PRV, PSV, FCV (active and open), TCV, PBV (active); emitters on J1, J2 and J3 | coefficient 2e-5, 2e-4, 2e-3, 1e-2 m3/s per m^n at exponent 0.5; 2e-4 and 1e-2 also at exponent 1 and 1.5 |
| Same valves, emitter downstream only, upstream only | C = 2e-3 |
| Same valves, pressure-driven demand on, node starved | C = 2e-3, exponent 0.5; and exponent 1.5 with Pmin 5, Preq 30, demand exponent 1 |
| PRV with a tie pipe holding the downstream node up (400, 900, 2500 m) | C = 2e-4, 2e-3, 1e-2; emitters on all three nodes, and emitter below the valve only with PDA |
| Reverse flow: PRV, PSV, FCV against a higher source; PRV set above its source | C = 2e-4, 2e-3, 1e-2 |
| Emitter node above the grade (backflow), valve closed by the user (PRV, FCV), PRV + PSV in one network, with and without PDA | various |

## Results before the fix

126 of 131 within tolerance. Five failed, all one fault (a sixth, in the table's last row, was my own case):

| Case | Built-in | EPANET | Difference |
|---|---|---|---|
| PRV, tie 2500 m, emitters 2e-4 | 101 iterations, not converged, PRV closed | 10 iterations, PRV active | head 0.28 m, flow 3.3 L/s |
| PRV, tie 2500 m, emitter below only, 2e-4, PDA | same | same | head 2.5 m, demand 20 L/s |
| PRV, tie 400 m, emitter below only, 2e-3, PDA | same | same | head 1.8 m |
| PRV, tie 900 m, emitter below only, 2e-3, PDA | same | same | head 3.8 m |
| PRV, emitter node above the grade | same | same | head 1.1 m |
| (PRV closed by the user failed in both engines: a fault in my case: nothing reached J2; it now has a tie) | | | |

Every other case matched, including all PSV, FCV, TCV and PBV cases, so the head-form emitter was wrong only where a pressure-reducing valve's downstream side is held up by another path (the same circumstance as audit 6, row 3).

## Finding and fix

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | In a static solve, the emitter linearized in head and starting at zero emitter flow lets a PRV whose downstream node another path lifts above the setting close, reopen and cycle (101 iterations, not converged, valve state and heads wrong) where EPANET converges | native solver, static path; same cause as audit 6 row 3 | FIXED: `lpnSolve` solves every emitter in its flow (EPANET's fictitious pipe, `emittercoeffs()`, `newemitterflows()`) whenever the model has one, not only under `opts.epAcc`. The gate on `opts.epAcc` is gone; the flow starts at 1 cfs as in `inithyd()`. `opts.eflow0` still carries it from step to step in the EPS loop |
| 2 | Iteration counts are now EPANET's order (e.g. 10 against 10 on the tie case), and the cases that already passed still pass at the same tolerance | | no change needed |

Callers of `lpnSolve` are many (the page's Calculate, the analysis tools, `lpnNativeRun`, harnesses). The change is inside the solver and gated only on a model having an emitter, so a network without one does exactly what it did. All 448 node-side harnesses pass (`run_harnesses.sh --node-only`), including the EPS audit fixtures and `native-pda-harness.js`.

## Remains / not checked

- Cases are 5-node networks and two small multi-valve ones; no large network with emitters and valves (Net1/Net3 carry no emitters in the shipped files).
- Valve state is classified from the answer in both engines, not read from EPANET's status code; XPRESSURE/XFCV states (badvalve, FCV cannot deliver) were not told apart from "open". The harness's existing `valveStatus` wants are unchanged.
- GPV, check valves and pumps beside emitters, an emitter on a tank-fed network, and `emitterExponent` below 0.5 were not run.
- Browser harnesses were not run (the solver path is the same one; no page code changed).
