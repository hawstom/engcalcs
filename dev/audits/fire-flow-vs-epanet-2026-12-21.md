# Fire flow analysis (`js/lpn-fireflow.js`, the Run in the fire flow box) against EPANET 2.3.5, one instant and extended period (audit 14, 2026-12-21)

Follows `criticality-vs-epanet-2026-12-19.md`. The question: for each junction, does the page report the available fire flow at the residual pressure, the pressure at rest and at the required flow, the meets/fails verdict, and the other junctions and pipes the required flow pushes past their limits, as EPANET itself does when the same fire is drawn at that junction?

## Method

The reference is the standard method (AWWA M31, the WaterCAD/WaterGEMS "available flow at residual pressure"): add the fire demand at the junction to its base demand, solve, and take the largest added flow at which the junction's pressure is still at least the residual. The vendored EPANET engine runs directly on the network the page solves (`assembleModel()` plus the frame on screen, written by the page's own `lpnToInp`), with nothing of ours between the file and the engine except that one export. The fire is added by `setNodeValue(EN_BASEDEMAND)` on one open project, solved with `solveH()`, and the added flow is bisected to 1e-9 m3/s. The page's side is its own Run (`runFireFlowSweep()`), with the Required fire flow, Residual pressure, design minimum and velocity limit typed into the box in the project's own units, under the built-in solver and under the EPANET engine.

Compared per junction:

- **Static pressure** with no fire drawn.
- **At the required flow:** the pressure, and whether the junction holds the residual (meets or fails).
- **Available flow:** the page reports the largest flow its search KNEW held, so it may sit under EPANET's true figure by at most the search bracket (1 gpm) and never above it. Checked in pressure as well: EPANET at the page's flow holds the residual, and EPANET 1.01 brackets above does not. "At least 10,000 gpm" is reported only where EPANET holds the residual at the ceiling.
- **Design half**, at the required flow: the junctions under the design minimum and the pipes over the velocity limit, against EPANET's own pressures and velocities.
- **Limited by another junction:** by bisection with every other junction held at the minimum as well. The page marks a design issue exactly when that constrained flow is under the required flow.
- **The typed numbers cross to SI once:** gpm, L/s, psi and metres of head, with the constants written in the harness and not read from the page.
- **Pressure-driven demand:** a junction holds the residual only if EPANET also gives it the whole fire flow (its delivered demand equals what was asked, less what it was already short with no fire).
- **Extended period** (`--eps`, EPANET engine, Net3): the page's Run at a chosen reporting step against EPANET run to that time (its own tank levels, controls and pump statuses) with the fire opened as a second demand on a flat pattern at that instant, and the whole-run Run (lowest available flow over the steps) against the smallest of the steps' own answers.

Networks: Net1, Net2 and Net3 in US and SI, the Johnson City extension in US and SI, Community well and tank, Elm Street Center; each also with a small and a large required flow and a high and a low residual (the design minimum above and below the residual); two constructed networks, US and SI (hydrants on dead ends two pipes long; a junction that holds its own residual while a high neighbour on a small pipe falls under the minimum); 300 seeded random networks (7 to 13 junctions, branches and loops, 1 or 2 reservoirs, a tank, a pump, valves, check-valve pipes, a closed pipe, one in three with PRV/PSV; US and SI) under both engines; four networks with pressure-driven demand and a required pressure above the residual.

Tolerance: pressure 2 mm of head (the earlier audits' own); 6 mm over a period (EPANET's own Accuracy of 0.001, which the page writes, is why); below -10 m, where both engines print a number no pipe would carry, 2 mm plus 5e-5 of the depth. Flow: the search's own 1 gpm bracket.

## Results

All inside tolerance after the fixes below. The harness is `dev/lpn-spike/fireflow-vs-epanet-harness.js` (gate 23 s; `--fuzz=N` for more random networks, `--eps` for Net3 over its day, `-v` to print every comparison).

| Group | Junctions | Static | At the required flow | Pressure at the available flow | Flow below EPANET's |
|---|---|---|---|---|---|
| Gallery, 26 runs each engine, built-in solver | 876 (213 pass, 102 fail, 530 design, 199 "at least", 31 under the residual at rest) | 1.3e-4 m | 5.6e-3 m | 9.9e-4 m | 0.91 gpm |
| Same, EPANET engine | 876, the same verdicts | 1.3e-10 m | 9.8e-9 m | 1.3e-8 m | 0.91 gpm |
| Dead ends, limited by a neighbour (4 runs each engine) | 18 (6 limited by another junction) | 3.4e-6 m | 6.9e-4 m | 5.9e-4 m | 0.62 gpm |
| 300 random networks, built-in solver | 2989 (1011 pass, 694 fail, 846 design, 106 limited by another) | 6.8e-4 m* | 1.2e-3 m | 2.1e-3 m | 0.98 gpm |
| 300 random networks, EPANET engine | 2989 (the same, 864 design) | 6.8e-4 m | 1.2e-3 m | 7.4e-5 m | 0.98 gpm |
| Pressure-driven demand, 4 networks, both engines | 116 each | 1.3e-4 m | 4.3e-4 m | 8.5e-4 m | 0.77 gpm |
| Net3 at five reporting steps, EPANET engine | 460 (440 design, 185 "at least") | 7.6e-4 m | 5.0e-3 m | 4.0e-4 m | 0.87 gpm |
| Net3 whole run, lowest over 25 steps | 88 | | | | 0.61 gpm against the steps' own minimum |

\* in the built-in solver's rows 24 junctions of random networks with a PRV or PSV differ from EPANET with NO fire drawn (up to 4.2 m); they are the standing valve-state difference (finding 8) and are counted, not compared.

Counted, not compared (the harness prints them): 168 and 191 junctions (built-in and EPANET) whose required flow strands a junction (a valve shuts and a demand junction is left with no water; both engines print about -1e7 m and differ by what they draw through the shut valve); 33 random networks neither engine settles with no fire at all; 2 junctions behind a closed pipe (finding 3).

Before the fixes the harness fails: pressure-driven demand overstated the available flow by 3,146 gpm on Net1 and 5,463 gpm on Net3 (finding 1), one random network reported a junction as an error because one midpoint would not settle (finding 2), and a junction behind a closed pipe came back as "Not a junction" (finding 3).

## Findings

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | Under a pressure-driven demand model the available flow was overstated. A junction below the required pressure is given less than it asks for, its pressure then sits at the residual, and the search took "pressure at the residual" for "delivers the flow": Net1 with a 40 psi required pressure reported a junction 3,146 gpm higher than EPANET with the fire taken in full; Net3 5,463 gpm higher; 20 junctions "passed" a required flow EPANET delivers only in part | page (ours) | FIXED in `testJunction()`: a junction holds the residual only if the fire is delivered in full, a shortfall under 1e-3 of what was asked (the solve's own accuracy) counting as delivered. A junction that holds the residual yet is short of its OWN demand with no fire (pressure between the residual and the required pressure) fails with no number and the reason `demand-short`: one pressure scales every demand at the node, so EPANET gives any added flow the same fraction and no flow is delivered in full. Held by the harness and by two stand-in-solver checks in `fireflow-harness.js` |
| 2 | One midpoint of the search that the built-in solver would not settle turned the whole junction into "did not converge". Random network 9: a PSV at exactly 0.288 m3/s cycles for 101 iterations, while 0.285 and 0.291 settle; the bisection happened to land on it | built-in solver (ours); the cause is a valve on the edge of changing state | FIXED in the search: the midpoint is moved a few percent of the bracket and tried again, twice at most; the flows fixed by the question (rest, required, ceiling) are not moved, and a junction that will not settle at three flows in a row is still an error, named. The solver's own cycling at one flow remains (see Remains) |
| 3 | A junction no open pipe reaches (behind a closed pipe, or on no pipe) is not in the model, and the sweep reported it as an unknown node ("Not a junction", state error, counted as an error). EPANET on the file as written prints it at about -1e7 m: below the residual with nothing drawn | page (ours) | FIXED: `options.unsupplied` (the page passes it) records it as a fail, "below residual at rest", with no number; a bare call with an id the caller never owned still gets the named error |
| 4 | A junction already under the design minimum with no fire drawn is listed as "caused" by every other junction's fire. Net3 at 0:00 (pump 10 shut, as the file starts it): junctions 10, 20, 40 and 50 are under 20 psi before any fire, so 87 of 92 junctions rate "design" and the other five fail their own flow; none passes. The same for a pipe already over the velocity limit | definition, not an arithmetic difference: the box's own tip says "with that flow drawn there, does any other junction fall below its minimum pressure" | NOT CHANGED, needs his decision (below) |
| 5 | The available flow answers only the tested junction's own residual. EPANET's constrained flow (the flow at which the junction holds its residual AND no other junction goes under the minimum, the WaterGEMS "system pressure" limit) is not reported as a number; the design half says only that, at the required flow, something is under. The two agree exactly: in all 127 comparable cases (21 gallery, 106 random) the page rates a design issue if and only if the constrained flow is under the required flow, and the flagged junctions are EPANET's | definition | NOT CHANGED; noted for his decision (below) |
| 6 | Where a required flow strands a junction (a PRV, PSV or FCV shuts and a demand junction behind it is left with no water), both engines print about -1e7 m for it and the pressures around it differ by what each draws through the shut valve (3 m on a random network). The page lists the stranded junction in the design half, which is the honest answer | EPANET's own behaviour (its manual: "EPANET will still compute a hydraulic solution"), as in criticality finding 6 | Kept; the harness counts those cases and does not compare their pressures |
| 7 | With the EPANET engine every comparison agrees to the engine's own digits (1e-8 m), and 0.9 gpm is the search bracket working as designed | none | |
| 8 | In random networks with a PRV, PSV or FCV the built-in solver and EPANET settle different valve states with NO fire drawn (24 junctions, up to 4.2 m) | standing structural-versus-hydraulic difference (audit 5, finding 3) | Kept; counted by the harness and failed only in a network with no such valve |
| 9 | The built-in solver does not settle 33 random networks (those a plain steady solve refuses, and EPANET's bridge refuses too); the sweep reports each junction "did not converge" with the flow 0 named | not a fire flow question | Kept; counted |
| 10 | After a project with an unusual units setting is opened the box keeps its typed numbers (1,000 reads as 1,000 L/s on a metric project); the numbers are never converted | by design (CLAUDE.md: changing a unit reinterprets the typed number) | none |

## Against WaterGEMS's and WaterCAD's public description (help and public wiki, no decompilation)

- **Available flow at residual pressure** is the same quantity: add the fire flow to the node's demand and find the flow at which the node holds the residual. Ours is rounded down to 1 gpm and "at least" 10,000 gpm; theirs has a user "maximum flow" and reports it as the limit.
- **System pressure constraint** (their "Minimum system pressure"): their available flow is also limited by the lowest pressure anywhere. Ours does not report that flow; it reports whether the required flow breaks the minimum (finding 5).
- **Velocity constraint** exists there as an option on the flow; ours is tested at the required flow only.
- **Hydrant losses** are not modelled by ours (raw node, stated on the box); WaterGEMS by default also tests the node itself. Neither this page nor EPANET has one to compare.
- **Fire flow over time:** theirs is one steady state at the chosen step, the step of lowest pressure, or every step; ours offers the same three and a duration fire (below), with tank levels held at the step's value during the test.

## Remains / not checked

- **Needs his call:** findings 4 and 5 (below).
- The built-in solver's PSV cycling at one exact flow (finding 2's cause) is not fixed; fire flow now steps around it. The valve audits (5, 8) own the solver.
- A fire for a stated duration (`js/lpn-durfire.js`) was not compared: it asks a run a question (storage drain over hours), the harness `duration-fire-harness.js` holds it, and its reference is a different model (a fire that lasts) from the one here.
- Tank draw-down during a fire is not in the one-step answer by design; EPANET with the tank fixed is what the reference does too, so the audit cannot see its effect.
- Scenario overrides, a junction's own required flow (`dev/lpn-spike/fireflow-required-harness.js`) and the Selected scope were not re-run against EPANET; the harnesses beside them hold them against the page.
- The ISO 1,500 gpm single-hydrant note is not a computed quantity.
- Networks are the gallery plus 7 to 13 junction random networks: nothing over 92 junctions, no emitters set beside fire flow, no GPV curves with reverse flow, no multiple demand categories on the fired junction, no Net3 steps near a tank at its limit.
- The built-in solver in extended period (`when` at a step) was not run; the step answers are the EPANET engine's. The whole-run Run used the EPANET engine as well. The EPANET reference sets a fire demand at the instant with EPANET's tank levels from its own run, which is what the page lays over its copy; a defect that made both wrong the same way would not show.
- Browser harnesses were not run (the changes are in the search arithmetic, one option, and the page's call).
- WaterGEMS and WaterCAD were read from their public descriptions only.

## For Tom

- **A junction already under the minimum with no fire (finding 4).** On Net3 at 0:00, four junctions are under 20 psi before any fire, so every other junction shows a design issue "caused" by its fire, and none of the 92 passes. Choices: (a) leave it, as the box's own tip reads; (b) judge a design issue only for what the fire itself pushes under the limit (a junction or pipe already past its limit with no fire is not counted against the fire, and is said once elsewhere); (c) as WaterGEMS does, count it as a limit that is already reached and show the flow as zero. This is a question of what "causing a design issue" means; nothing in EPANET says.
- **Report the flow at which a neighbour gives out (finding 5).** Today a junction that holds its own residual up to 2,000 gpm but drops a neighbour under the minimum at 1,200 gpm shows "design" and 2,000 gpm. WaterGEMS would show 1,200 and name the neighbour. The number is already computable from the same search; showing it is a column, and a wording.
