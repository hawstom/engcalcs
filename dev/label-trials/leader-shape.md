# Leaders a person would draw: properties, counts on master, one rule tried (Task 812, 2026-12-19, `feat/leader-shape`)

Verdict: **nothing to keep.** On master (490a137b5) no leader property shows a clear defect that a placement rule can fix without
costing labels; the one rule tried is recorded as rejected. Prior rounds: `leaders-and-n163-2026-11-14.md`, `-11-17.md`,
`leader-path-inquiry.md` (its R1-R8 and counts still hold: this round reproduced them, 5,223 leaders against 5,238).

## 1. What a person draws: sources and Tom's words

CITED means a source states it; CITED-SECONDARY means only a web summary of the source was read, not the standard or paper itself.

| property | source |
|---|---|
| leader straight, short, crosses no other leader | CITED: boundary-labelling literature scores leaders by total length, bends and crossings (Benkert, Haverkort, Kroll, Nollenburg 2009, "Algorithms for Multi-Criteria Boundary Labeling", JGAA 13(3):289-317; abstract read, details not). Bekos et al. 2007 as in `leader-path-inquiry.md` |
| a leader is never level or plumb; 30/45/60 degrees suggested | CITED-SECONDARY: ASME Y14.2 line conventions as summarised by course notes (not the standard). Ours: Tom, 2026-08-16 |
| a leader is not drawn parallel to a dimension or extension line | CITED-SECONDARY: same notes. Our reading: not laid over a pipe |
| label clearly tied to its feature, nothing covered | CITED: Imhof 1975, "Positioning Names on Maps", The American Cartographer 2(2):128-144 (legibility, clear association, no overlap). **No leader rule of his was found; his text was not read** |
| leader ends at the label's near edge, not a far corner | OBSERVED: Tom's 2026-10-20 picture (`labels-curious-leader-1.png`); fixed by `attachToNearestRow()` |
| leader does not pass through another node's symbol | SPECULATION: it reads as a link to that node |

Tom (`tom-1020/lessons.md`, 2026-10-20): the leader to N163's label *"takes a path a person would not draw"*; with N163 stacked while *"open ground runs to the right"* and neighbours are one line. Roadmap, 2026-11-18: *"I really like our best current label placement"*; start from master.

## 2. Measurable properties

`dev/lpn-spike/label-leader-props-measure.js` (new, offline, reads raw views that `label-leader-draw-measure.js` now writes with
`DRAW_RAW=<dir>`): xPipe (crosses a pipe not its own node's), xLeader, xSym (within 5 px of another node's centre), alongPipe (5 of 12
points within 3 px of one pipe), long3/long6 (over 3 / 6 text rows), steep/flat (within 15 degrees of plumb/level; 15-degree grid rays
land at the edge, so these are inflated), farEnd (ends over 1.5 rows beyond the nearest point of its label), back (leaves over 60 degrees
from the label), and **avoidable**: of the leaders with xPipe, xLeader or xSym, those for which another 15-degree ray (never level or
plumb) to the same label's rows has none of the three and crosses no leader-holding label's row (an upper bound: a label with no leader is not in the raw view).

## 3. Counts on master (Chromium; Novato 17 notches 0-16, Net3 in a 390 px window 13 notches, n600 10 notches; 1920 x 1000)

| property | Novato (1,362 leaders) | Net3 (638) | n600 (3,223) |
|---|---|---|---|
| across a pipe not its own | 175 (13%) | 91 (14%) | 736 (23%) |
| across another leader | 0 | 0 | 4 |
| through another node's symbol | 24 (2%) | 113 (18%) | 100 (3%) |
| along a pipe | 43 (3%) | 59 (9%) | 216 (7%) |
| over 3 rows long / over 6 | 317 (23%) / 9 | 45 (7%) / 1 | 510 (16%) / 6 |
| steep / flat (see above) | 109 / 229 | 92 / 101 | 350 / 409 |
| far-corner end / leaves away from label | 12 / 0 | 0 / 6 | 10 / 0 |
| of the faults above (pipe, leader, symbol), fixable by moving only the leader's end: | 9 of 192 | 13 of 171 | 66 of 766 |

- **Re-anchoring is exhausted.** Only 88 of 1,129 leaders with a crossing or symbol fault (8%) have a clean ray to another point of the same label. `attachToNearestRow()` already took the clear cases. Extending it to one-line labels would gain at most that, and it is an upper bound.
- **The big number is pipe crossings (13-23%)**, and the cure was built twice and rejected (`leaders-and-n163-2026-11-14.md`: -23% crossings, hides 28/10/204 pipe labels master shows). A drafter crosses a pipe to reach open ground.
- **Along a pipe** is mostly a node leader running along its own incident pipe (227 of 270 along-pipe node leaders), and mostly short: only 1.1% (Novato), 1.3% (n600), 0% (Net3) of node leaders are within 8 degrees of an incident pipe; the along cases at Novato 6 are 18 and 20 px leaders 17 and 26 degrees off the pipe.
- Leaders over 6 rows: 16 in 5,223. Across another leader: 4. Through another label: 0 (`dropStruckLeaders()`).

## 4. The rule tried: no leader laid over a pipe (`leaderAlongLink` in `lpn-collide.js`; patch kept in scratch only)

- **Version 1: in `leaderClear()`, so strict first-fit (pipe labels) refuses a side whose leader runs along a pipe.** Over 40 views pipe labels shown 3,773 -> 3,590 (-183, -4.9%), all of it Net3 in the phone window (pipe leaders 234 -> 31). Rejected; no timing run.
- **Version 2: the same test for node labels only (both first-fit checks).** Identical to master in every count (5,166 node and 3,773 pipe labels shown; every property identical): node leaders along a pipe are not made by that check (they are short, or stacks whose end `attachToNearestRow()` slid). No timing run: nothing to time.
- Not tried: a version that moves the end after placement for the 227 own-pipe leaders (they are 1% within 8 degrees of the pipe; not a defect class).

## 5. N163 on Novato, notches 11-15 (1920 x 1000; pictures `_panel/www/img/leader-shape/novato-notch11..15.png`)

Master: N163 is a stack at 12-15 with leader 42 px (12-14) and 20 px (15), one line with a 24 px leader at 8-11, none drawn at 16. Faults on N163's leader by any measure above: none at any notch 8-17. Whole-view leaders with any fault at 11-15: 1, 3, 2, 1, 2 of 60-78.
What a person would draw: at 12-14 the stack left of the node with its short leader up-left, as master does (pictures 11, 13): the ground right of the node holds L180's label and its leader, N164's label and N161's label; a one-line label below-right would sit across L180's leader and L180's own three-row label. At 15 the stack right of the node with a 20 px leader (picture 15) is the drawing a person would make. The only free ground, below-right under L180, is what `leaders-and-n163-2026-11-17.md` showed costs +24% time and -61 pipe fields to reach. I would leave it; Tom's own picture of 10-20 is not reproduced on master at any of these notches in this window.

## Not checked
The standards themselves (ASME Y14.2, Imhof's text, the JGAA paper beyond its abstract); Tom's window size; windows other than the three above; level pipe-label leaders as a separate class; dragged labels; "avoidable" by moving the label (only the end of the leader was tried); a Perry-method timing (no rule survived to time).
