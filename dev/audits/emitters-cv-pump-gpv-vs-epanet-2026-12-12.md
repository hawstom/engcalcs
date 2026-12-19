# Emitters beside a check-valve pipe, a pump and a GPV, static and extended period, against EPANET 2.2 (audit 8, 2026-12-12)

Follows `static-emitter-valves-vs-epanet-2026-12-08.md`, whose "Remains" list named these three. The question: does the built-in solver (`lpnSolve`, and its extended-period loop `js/lpn-native-run.js`) answer as EPANET does when junctions with emitters sit beside a check-valve pipe that closes and opens, a pump (with a curve of three points or of one, shut off by a control, a speed pattern or the head), or a GPV?

## Method

Each case is written as an EPANET `.inp` (SI: LPS, m, mm; US: GPM, ft, in) by `dev/lpn-spike/emitter-cvpump-gpv-cases.js`, read by the page (`importInp`, `assembleModel`), and run three ways:

- **Static**: `lpnSolve` against `lpnSolveEpanet` (the vendored EPANET engine on the `.inp` the page writes), at Accuracy 1e-5, one instant.
- **Twelve hours**: `eps-audit-vs-epanet.js` runs the vendored engine directly (RAW), the page's EPANET bridge, and the built-in loop, and compares every reporting time (13 frames): heads, pressures, demands, emitter flows, demand deficits (PDA), tank levels and volumes, link flows, velocities, head losses, link status, pump speed.
- The 12-hour cases carry a demand pattern, a reservoir head pattern (which closes and opens the check valve and reverses the GPV), a pump speed pattern with zeros, and time controls.

**Tolerance** (the audits' own, not loosened): head 2 mm static, 1 mm over time; flow, demand and emitter flow 2e-6 m3/s or 1e-5 of the largest flow. Both engines are at Accuracy 1e-5, EPANET's own convergence tolerance is 0.15 mm of head, so a difference above these is not solver noise.

| Group | Cases |
|---|---|
| Check-valve pipe J1 to J2 between two supplies; the second on a head pattern closes it for some hours; emitters on all three junctions, upstream only, downstream only; and the pipe pointing the wrong way at the start | 4 networks |
| Pump R1 to J1 (curve of 3 points; curve of 1 point; closed by control then reopened; speed pattern with shut-off hours; shut off by head against a second supply on a pattern; emitter at the discharge only), to a tank | 6 networks |
| GPV J1 to J2 (in line; reverse flow from a second supply; closed by control; emitter downstream only) | 4 networks |
| Each of the 14 networks | SI and US; emitter exponent 0.5, 0.8 and 1.5; demand-driven and pressure-driven (Pmin 0, Preq 70 m / 100 psi, exponent 0.5): 168 cases |
| Seeded random networks (6 to 10 junctions, 1 or 2 reservoirs, a random mix of check-valve pipes, pumps, GPVs, emitters of 0.3 to 20 L/s per m^n, exponents 0.5 to 2, sometimes a tank, controls, a speed pattern) | 1000 (12 hours each); a further 400 static only |

## Results

**The 168 matrix cases: all within tolerance, static and over time, both before and after the fixes below.** Worst differences, built-in against the engine over 12 hours, over all cases of each device (SI and US alike):

| Device | Head | Flow and demand | Emitter flow | Head loss |
|---|---|---|---|---|
| Check-valve pipe (48 runs) | 2.3e-13 m | 2.9e-10 m3/s | 8e-17 m3/s | 1.9e-9 m |
| Pump (36 runs, 6 networks) | 5.3e-13 m | 4.9e-14 m3/s | 1.2e-16 m3/s | 1.3e-8 m |
| GPV (24 runs) | 3.4e-13 m | 3.4e-15 m3/s | 4.7e-17 m3/s | 8.2e-10 m |

The page's EPANET bridge against the engine driven directly: 3e-13 m, 7.6e-15 m3/s, identical to rounding. Static (193 cases, matrix plus 25 seeded): worst head 7.7e-5 m, flow 2.1e-7 m3/s, emitter flow 2.2e-8 m3/s.

The seeded networks (1000 over time) found three differences beyond tolerance, two of them faults of the built-in solver:

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | A pump (or pipe) that a control had closed was reported with its leak as flow. The loop holds a closed link at 1/CBIG and carries its leak to the next step, and the report printed that leak: 7e-7, then 1.8e-6, then 3.1e-6 m3/s over three steps on a closed 570 gpm pump (seed 874, US, 6 h), where EPANET prints 0 (EN_getlinkvalue reads 0 for flow, velocity and head loss at or below CLOSED). The reservoir demand, summed from those flows, carried the same 3.1e-6. Beyond the 2e-6 tolerance | native extended-period report | FIXED: `frameOf` in `js/lpn-native-run.js` reports a link at or below CLOSED with no flow, velocity or head loss, and sums a reservoir's demand from the reported flows. The solve, the carried leak and the pump energy keep reading the leak |
| 2 | An emitter's reported flow and the node's demand came from the head law (`C (H - z)^n`). EPANET reports the emitter's own flow (the fictitious pipe's), which equals the law only to the solve's tolerance. At exponent 2 and a pressure under a metre the law is steep: the two parted by 2.3e-5 m3/s (seed 663, J10, 4 h; heads and every pipe flow agree to 1e-11) and the head-law number broke continuity at the node (inflow 1.834e-4, reported demand 2.063e-4). In the 168 matrix cases (exponents 0.5 to 1.5) the gap is below 1e-15 | native extended-period report | FIXED: `frameOf` and the pressure-driven demand in `lpnSolve` read the solve's own emitter flow (`report.emitterQ`), as EPANET does. `lpnEmitterFlow` stays for a model with no solve behind it |
| 3 | A pump whose speed pattern falls to 0, in the one step where it falls: EPANET still reads the pump open at speed 0 (flow -7.5e-8 m3/s) and prints a head loss equal to the head difference across it (-80.8 m, seed 95, 2 h); the built-in loop prints 0. Heads, every flow, demand and emitter flow agree to 1e-12. At the next hour EPANET prints 0 as well | EPANET's own one-step report quirk of a pump at speed 0 (the same family as the recorded "a pump stated SPEED 0 reads as open") | NOT changed; reporting only, the solved state is identical |

Where neither engine can be compared (counted and listed by the script, not hidden):

- **EPANET itself does not converge.** 16 of 1000 networks print "System hydraulically unbalanced" (exponent 2, heads below the elevations). Nothing to compare.
- **The built-in loop refuses a run by name** (`unreachable`) when a closed link or a check valve pointing the wrong way cuts a demand node off from every fixed-head node; EPANET runs it at about -1.0e7 m. 136 of 1000 random networks. This is the standing difference of audit 5 finding 3 (his call whether it matters), not new.
- **EPANET's own accuracy floor.** Two static cases of 400 differ above tolerance: head 0.019 m (exponent 2, 29 EPANET trials) and flow 2.3e-6 m3/s (PDA, 9 EPANET trials). The built-in answer is the same to 1e-9 at Accuracy 1e-5, 1e-7 and 1e-9; EPANET stops at its relative criterion and does not move when asked for more. Not a built-in defect.
- **A constant-power pump (`POWER 30`)** is built on branch feat/pump-power: it imports as a pump with a stated power, both engines run EPANET's law for it and the export is character-exact (`dev/lpn-spike/pump-power-harness.js`); until that branch merges it imports as a pipe, as the original finding said.

## Gate

`dev/lpn-spike/emitter-cvpump-gpv-harness.js` (found by `run_harnesses.sh`, 56 s): the 168 cases and 25 fixed random networks static, the same 193 over 12 hours, and a check that each case exercises what it names (the check valve changes state, a pump stops, a GPV carries reverse flow). Run on the code before the fixes it fails on seeds 874 (flow, demand) and 663 (demand, emitter); after, it passes. `dev/lpn-spike/emitter-cvpump-gpv-cases.js --fuzz N --from=K` is the wide sweep; a `--one=<absolute path>` was added to `eps-audit-vs-epanet.js` for it.

## Remains / not checked

- Networks are 5 to 11 nodes; no large network with emitters beside pumps, valves and check valves together.
- Exponent below 0.5, a pump with an efficiency curve and energy beside emitters, and an emitter on a tank-fed network with Overflow were not run.
- Finding 3 is read from one seed; other speed-pattern shut-offs in the matrix agree to 1e-8, so the head-loss print appears only where the head across the pump is large.
- Browser harnesses were not run; the change is in the solver report and the loop's frame, not in page code.
