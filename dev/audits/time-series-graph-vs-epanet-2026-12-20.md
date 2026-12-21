# Time Series graph (`tsSeries`, `pgAvailable`, `tsDraw` in `js/looped-network.js`) against EPANET 2.3.5 (audit 14, 2026-12-20)

Follows `criticality-vs-epanet-2026-12-19.md`. The question: is every number the Time series tab and the Properties box graph plot at each reporting time the number EPANET itself reports, in the project's display units, and does link flow keep the sign EPANET gives it?

## Method

Net1, Net2 and Net3 (`dev/lpn-spike/reference/`, GPM, US display units) are opened through `docFromInp`, then run by the page's own door (`lpnTimeRunNow`) under the built-in solver and under the EPANET engine. Every element's series is read the way the tab reads it (`tsSeries`, through `colorValueOf` and the unit selectors). The reference is the vendored engine run directly on the `.inp` the page writes (`lpnToInp`, patterns in): `openH/runH/nextH` for head, pressure, demand and link flow, velocity, head loss; `openQ/runQ/nextQ` for quality. Nothing of ours is between the file and the engine. Values are compared at every reporting time, element by element, in display units.

- **Tolerance** the earlier audits' own, in SI and carried to the display unit: head and head loss 2 mm, flow 2e-6 m3/s (EPANET's own accuracy criterion is 0.001 of the flow, so two correct runs part by that much), velocity 1e-4 m/s, demand 1e-9 m3/s, quality 2e-3 in its own unit.
- **Sign:** wherever the engine's flow is clear of noise (more than twice the tolerance), the plotted sign equals the engine's.
- **EPANET's own convention**, measured on the same runs: link flow is signed (negative is from the end node to the start node); velocity is never negative (0 of all readings); a pipe's or valve's head loss is never negative (0), a pump's is (15 readings on Net1, 22 on Net3: the head it adds, with a minus sign). EPANET 2.2 manual, *Link Flow*: "negative flow indicates flow from the end node to the start node" in the output convention.

## Results

All inside tolerance, both engines (`dev/lpn-spike/time-series-vs-epanet-harness.js`, found by `run_harnesses.sh`).

| Network | Engine | Points compared (head, pressure, demand, quality, flow, velocity, head loss) | Worst flow difference | Links that reverse |
|---|---|---|---|---|
| Net1 | built-in / EPANET | 275, 250, 225, 275, 325, 300, 325 | 5.1e-6 / 6.1e-6 gpm | 4 (10, 11, 21, 110) |
| Net2 | built-in / EPANET | 2016, 2016, 1960, 2016, 2240, 2240, 2240 | 5.3e-4 / 2e-13 gpm | 21 (1, 2, 4, 5, 6, 7, 9, 11, ...) |
| Net3 | built-in / EPANET | 2425, 2375, 2300, 2425, 2975, 2925, 2975 | 5.5e-4 / 9.5e-4 gpm | 64 (20, 40, 50, 105, 107, ...) |

Worst head and pressure differences are under 1e-5 (psi, ft); the built-in solver's worst head loss is 2.7e-3 ft (Net3 pipe 145, 57600 s), inside 2 mm. Signs agree on every clear flow (Net1 305, Net2 2218, Net3 2910 per engine). Net3 pipe 20 reverses from +2000.6 to -4501.4 gpm over the run and is the example the harness draws.

## Findings

| # | Finding | Class | Status |
|---|---|---|---|
| 1 | Link flow was plotted as `|Q|` in both graphs: a reversal, the event a flow-against-time chart exists to show, was folded onto the positive side. The page's `shownFlow()` display rule (map labels, Tables, Properties, extrema) reaches the graphs through `colorValueOf` | module (ours), disagrees with EPANET's own plot of link flow | FIXED: `graphValueOf()` reads a link's flow signed for the two graphs only (Time series tab, Properties box graph); a zero line is drawn whenever zero lies inside the axis (`.lpn-ts-zero`), nothing is forced onto an axis, and a measured flow ring takes the computed flow's sign at its time. Map, Tables, Properties, Full report, extrema and statistics keep the magnitude |
| 2 | Velocity: EPANET reports a magnitude. Plotted as such | matches EPANET | Kept |
| 3 | Head loss of a pipe or valve: EPANET reports a magnitude; the page the same. A pump's head loss is EPANET's negative number; the page plots the head it adds, positive (Tom, 2026-10-02: the pump "Head") | standing display call | Kept; the harness states the sign flip |
| 4 | Node head, pressure, demand, quality (chlorine, fluoride, trace) and link velocity, head loss agree with the engine to rounding in both engines | none | No difference to fix |
| 5 | Statistic frames (Averaged, Minimum, Maximum, Range) take `|Q|` for link flow, as measured earlier against EPANET (`times-statistic-harness.js` section 5). The graphs plot real frames, never a statistic frame, so this does not reach them | standing | Kept |

## Remains / not checked

- **The Full report's flow column and the Tables pane print the magnitude; EPANET's own report prints the signed flow.** That is the standing display rule (arrow carries direction), left as it was because Tom's request named the graph. If he wants the report and Tables to follow EPANET, `shownFlow()` is the one place.
- **The calibration box compares measurements with the magnitude** of flow, as before (a measured flow file is normally unsigned).
- Frequency and Profile graphs: not flow graphs (Frequency is of node/link values by distribution, read as magnitude; Profile is head). Not touched.
- Tank level, tank volume, valve status, reaction rate, link quality, source share and EPANET-MSX species were not compared against the engine (the fields exist in the graph's list; the harness covers the seven the question named). Pump efficiency, energy and tank depth graphs have their own harnesses.
- Net1 to Net3 only, US display units, no scenarios, no pressure-driven demand, no emitters in these runs.
- The browser was not driven; the chart is drawn through the stub's SVG tree (zero line, axis range) only.
