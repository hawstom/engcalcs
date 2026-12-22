# Criticality analysis (`js/lpn-criticality.js`) against EPANET 2.3.5, static and extended period (audit 13, 2026-12-19)

Follows `emitters-cv-pump-gpv-vs-epanet-2026-12-12.md`. The question: when the module breaks a link, does it report the junctions cut off, the demand not served, the pressures of what remains, the junctions under the minimum and (over a run) the tank that empties, as EPANET itself does with the same link out?

## Method

For every link of the network, the module's own sweep (`lpnCriticalitySweep`, the solve the page hands it) is run, and the same outage is built for EPANET: the link CLOSED by status in the `.inp` the page writes (`lpnToInp`, patterns in, duration 0 for one instant); a check-valve pipe becomes a plain pipe with status Closed (EPANET re-tests a CV by head and would reopen it); controls and rules naming the link are taken out (EPANET would reopen it). The vendored engine runs that file directly (`openH/runH/nextH`, `rawRun` in the harness), nothing of ours between the file and the engine.

- **Cut off** is EPANET's own: a junction left with a head of about -1e7 m (+1e7 for an inflow junction), or -2e5 m with no demand, and its own "Node X disconnected" warnings (which must be a subset). EPANET 2.2 manual, *Analyzing a Network*: "EPANET classifies a network as being disconnected if there is no way to provide water to all nodes that have demands ... If the problem is caused by a closed link EPANET will still compute a hydraulic solution", and "Negative pressures can occur when portions of the network can only receive water through links that have been closed off."
- **Reference for the connected remainder.** EPANET with the link closed keeps the cut-off junction's demand and draws it through the closed link at a head of -1e7 m, so the pressures around it are not those of the remainder. The reference for pressures and the minimum is the same file with the cut-off junctions' demand and emitter set to zero (the module removes them). Both runs are kept; the bleed is measured (below).
- **Compared per case:** cut-off list; demand not served (EPANET's demand at those junctions, and EPANET's own continuity: reservoirs and tanks send out what the reached junctions draw); pressure of every connected junction; "below minimum" list (minimums 0, 14.06 m, and two taken from the network's own median and 90th percentile pressure); over a run, per reporting step pressures, the first tank to empty and when, the lowest pressure before it and the time under the minimum.
- **Networks:** Net1, Net2 (Branford) and Net3 (Novato) from `dev/water-network-examples/` in US and SI, one instant (built-in solver and the page's EPANET bridge) and 24 or 72 hours (built-in loop and bridge); 400 seeded random networks (7 to 13 junctions, branches and loops, 1 or 2 reservoirs, a tank, a pump, TCV/GPV/FCV and, one seed in three, PRV/PSV, check-valve pipes, zero demands, a pipe closed at the start; SI and US) one instant; 120 over 12 hours with a demand pattern and a pump shut by time controls.
- **Tolerance** the earlier audits' own: head 2 mm one instant, 1 mm over a run; flow 2e-6 m3/s or 1e-5 of the largest flow.

## Results

All inside tolerance after the fixes below (the harness is `dev/lpn-spike/criticality-vs-epanet-harness.js`, found by `run_harnesses.sh`, 23 s; `--fuzz=N` for the wide sweep).

| Group | Outages | Worst pressure difference | Worst unserved difference |
|---|---|---|---|
| Net1 US/SI, one instant, built-in and bridge | 208 (0 cut off, 36 push a junction under the minimum) | 1.8e-4 m | 0 |
| Net2 US/SI, one instant | 640 (304 cut off, 34 under the minimum; 32 not comparable) | 1.8e-4 m (built-in), 6.9e-5 m (bridge) | 6.9e-18 m3/s |
| Net3 US/SI, one instant | 952 (136 cut off, 82 under the minimum; 16 not comparable) | 6.0e-4 m | 5.6e-17 m3/s |
| Net1, Net2, Net3 US/SI over the run, both engines | 13 / 40 / 119 per run; 86 empty a tank (id and time agree in every comparable case) | 1.2e-4 m | 8.7e-19 m3/s |
| 361 of 400 random networks, one instant | 14250 (4578 cut off, 912 under the minimum) | 1.4e-3 m | 2.1e-17 m3/s |
| 96 of 120 random networks, 12 h | 1276 (338 cut off, 28 empty a tank) | 7.8e-4 m | 1.4e-17 m3/s |

Not compared, counted by the harness and not hidden: outages in EPANET's own negative-pressure regime or unsolvable (2103 of the 14250 random, Net2 4 to 12 of 160, Net3 8 of 476); 36 random networks where EPANET itself shuts a PRV/PSV in the intact network (the module walks the drawing and cannot know); EPS runs EPANET stops with Error 110 part-way; junctions with no demand that no water reaches (EPANET prints a head for them, as does the built-in solver, and they differ); the post-empty and post-fill steps (head of -1e7 or +1e7 m).

The unfixed read of the old module (master) fails 16 checks of this harness.

## Findings

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | A junction whose only way out is the suction side of a pump (or the upstream side of a check valve, PRV or PSV) was counted as connected: the walk treated every link as two-way. Pipe 5 out in a seeded network left J5 on a pump's suction; EPANET reports it disconnected (-3.2e6 m), the module reported no cut-off, no unserved demand and a "below minimum" of -6.4e6 m | module (ours) | FIXED: `reachable()` is directional for a pump, a check-valve pipe, a PRV and a PSV (the links EPANET closes at reverse flow). TCV, PBV, GPV and FCV (which, unable to hold its flow, acts as open) stay two-way; checked by 400 seeds with each type |
| 2 | "Demand not served" netted a cut-off inflow (negative demand) against the consumers: Net2 junction 1 (-42 L/s) cut off printed -666 gpm unserved | module (ours) | FIXED: consumers only. The loss of an inflow shows as the cut-off junction; there is no tier or column for lost supply (Remains) |
| 3 | A junction the solve left with no water (a flow-control valve at its limit, a PRV/PSV or check valve shut) came back as a pressure of -1e7 m: listed under "below minimum", not cut off, demand unserved 0, and its demand drawn through the shut link moved every pressure around it (up to 5.7 m on every junction) | module (ours) | FIXED: the solve is repeated without the junctions at or below -1e4 m of pressure (first step only over a run), they are listed as cut off (`rec.noSource`), their demand counted unserved, and excluded from "below minimum". Junctions already so with nothing broken are dropped from every case and are nobody's fault |
| 4 | Over a run, a step that did not balance after a tank had emptied turned the whole row into "solve did not converge" (Net1 in metres with pump 9 out: 11:00, tank empty since 5:00; Net3 link 125) | module (ours) | FIXED: `runResult` counts non-convergence only before the first tank-empty step; the row now says which tank emptied and when |
| 5 | `lpnSolveEpanet` (the page's one-instant EPANET solve) failed with Error 200 on Net2 with the EPANET engine chosen: a quality source named pattern 3, and the one-instant file carries no `[PATTERNS]`. Every criticality, fire flow and demand scale step at the current time was refused | EPANET export (ours) | FIXED in `lpnToInp`: the source's pattern is written only with the patterns (`eps`) |
| 6 | After a removed link the case model is not EPANET's closed link. EPANET keeps drawing the cut-off junction's demand through the closed link at -1e7 m of head: Net3 pipe 137 out, 3.6 L/s of supply that no junction takes, pressures 4e-3 m off; a cut-off inflow junction (Net2) lifts the rest by 4.5 m | EPANET's own behaviour (the manual: "EPANET will still compute a hydraulic solution") | Kept: the module removes what it cuts off, as the 2026-10-09 call says. Measured as the "bleed" by the harness, not failed |
| 7 | EPANET shuts a PRV or PSV by its own state in the intact network (36 of the 400 random networks): the module's walk of the drawing counts what is behind it as connected, and both engines draw that demand through the shut valve | standing structural-versus-hydraulic difference (audit 5 finding 3) | Kept; those networks are not compared by pressure |
| 8 | Over a run the built-in loop refuses by name a run in which a control or check valve cuts a demand node off at some step (EPANET runs it at -1e7 m): the row is "error" although the cut-off is real | standing difference, audit 5 finding 3 | Kept (his call, noted again) |
| 9 | A junction with no demand that no water ever reaches (a dead end behind a pump that is off) has a "lowest pressure" the two engines print differently (-1.7 m against 3.95 m on Net3 pipe 10) and the row names it as the lowest | indeterminate quantity | Not changed; the harness does not compare it |

## Against WaterGEMS's public description (Bentley help, public wiki, no decompilation)

- WaterGEMS defines a **segment** as the smallest part of the system that can be isolated by valves, and the run shuts one segment at a time. Ours breaks one **link** at a time; there are no isolation valves in the model, so a pipe is its own segment. A row here is a lower bound on the outage of a real valve closure; the Remains list this.
- WaterGEMS's shortfall is "demand not supplied", from a full hydraulic run, or from connectivity only when "Run hydraulic engine" is off ("if a node is connected back to a source, it is assumed the demand is met"). Ours is the connectivity walk plus, since finding 3, the solve's own verdict that a junction has no water. That is stricter than their connectivity-only mode and no more than their hydraulic mode.
- Their **customers out of service** (meters on the outage segment) has no counterpart: ours has no meter list in this report. Demand not served is in the model's flow unit.
- "Below minimum" corresponds to their pressure-shortfall limits; ours is one minimum for the run, and a junction already under it intact is left out and counted.
- The wording differs ("assets" and "break" here, "segment" and "outage" there). The meaning is close enough that it does not need changing; the page should not claim valve-segment isolation.

## Remains / not checked

- Rule, on Tom's calls of 2026-12-21 ("a tank cannot be considered a source"; "0 duration should be forever credit ... Maybe blank could mean infinite"): a source is a reservoir, a supply junction (negative demand), or a tank that lasts the outage. `outageHours` (the dialog's Outage duration (hours), default 24, blank or 0 for no limit). At one instant a tank lasts when its volume above its minimum level divided by its outflow in that case's solve is at least N hours (an estimate, stated in the result note); over a run the frames after N hours are not read and a tank that empties inside them fails (`run.emptyAt`). A pipe whose loss leaves a junction with demand with no path to a source, or cuts off a supply junction, rates "fail" (`rec.noSupply`, "Left without a supply"), whatever the pressures. A junction with no demand reached only through a tank is not named. A tank cut off from supply is not itself a failure, so a tank's own pipe rates by pressure.
- Rule changed on Tom's call 2026-12-19: any junction left with no source (a zero-demand one too) rates "fail", whatever the minimum.
- Over a run the no-source rule reads only the first step; a junction starved by a valve only later in the run is not removed (it is covered by the tank-empty account, or by nothing).
- A tank that is full and has no outlet leaves +1e7 m heads at later steps; only the empty tank has a row field (`emptyAt`).
- Networks are Net1 to Net3 and 7 to 13-junction random networks; nothing larger. No emitters, pressure-driven demand, check valves on a closed-by-control path, GPV curves with reverse flow or valves in series were set up beside the criticality cases (audit 8 holds the solvers there).
- Quality, energy and the "Selected" scope were not touched; browser harnesses were not run (the change is in the sweep arithmetic and one export line).
- WaterGEMS read from its public wiki summary and help only; the page itself was not opened in full.
