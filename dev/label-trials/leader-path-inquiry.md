# Leaders a person would draw: inquiry on master (Task 812, 2026-12-06, `feat/label-leader-path`)

Verdict: **nothing built.** On master today N163's leader is not odd in any of the 1920 x 1000 Novato notches 0-16, and
the faults left over are the small, deliberate kind. Prior rounds: `leaders-and-n163-2026-11-14.md`, `-11-17.md`.

## 1. What a leader's path is today

- A leader is one straight segment, node centre to a point on the label's near edge (`updateDataLeader()`,
  js/looped-network.js:353-366; geometry `leaderAttach()` js/lpn-geom.js:280). Never bent or curved.
- The first fit picks the side by `Collide.polarCandidates()` angles on the 15-degree grid, never level or plumb
  (js/lpn-collide.js:220-228, 449-451); it scores leader-vs-symbol and leader-vs-link (:57-61, :595-623).
- A stack's leader end is then slid to the row nearest the node, on a grid ray, by `attachToNearestRow()`
  (js/looped-network.js:3508, flag `LPN_LEADER_NEAREST_ROW`, :3488), and a leader through another label's row is
  dropped by `dropStruckLeaders()` (:3436).

**What made N163's leader odd in Tom's 2020-10-20 picture (inference, not reproduced):** before `ef210af6a`
a stack's leader always ended on the FIRST row, wherever the node stood. A stack hanging below-right of N163
was reached across its whole height, beside the pipe label L180 and the pipe. That is the "far corner" fault, and
`attachToNearestRow()` is its fix. I did not rebuild the 10-20 tree, so this is the cause the 11-14 note found,
not a fresh reproduction.

**Reproduction on master:** `n163-notch12.png` (stack left of the node, leader 42 px to its first row, level with
the node, no pipe crossed), `n163-notch15.png` (stack below right, leader about 20 px). `n163-notch13-nearest-row-off.png`
is the same notch with the flag off: N163's leader is identical (len 42), because the stack's first row is already the
nearest. Window 1920 x 1000; Tom's own window was not recorded, other windows were not swept this round.
`DRAW_ONLY=novato DRAW_NOTCHES=12,15 DRAW_SHOTS=<dir> DRAW_W=260 DRAW_H=190 DRAW_DSF=3 node dev/lpn-spike/label-leader-draw-measure.js`.

## 2. Rules (testable)

| Rule | Source |
|---|---|
| R1 straight, one segment | CITED: boundary labelling uses straight-line leaders (Bekos et al., "Boundary Labeling", i11www.iti.kit.edu/extra/publications/bkns-blol-09.pdf) |
| R2 short: no more than 8 px beyond the nearest point of its own label | CITED as "short leaders" in the same literature; the 8 px is ours |
| R3 crosses no other leader | CITED (same) |
| R4 crosses no other label, and no label crosses it | CITED: MapServer RFC 81 (leader and label may not collide) |
| R5 does not pass within 5 px of another node's centre | SPECULATION |
| R6 crosses no pipe that is not its own node's; at under 30 degrees it is a fault in any case | SPECULATION (tried and rejected, below) |
| R7 leaves toward the label (within 60 degrees of node-to-label-centre), never through its own text | SPECULATION |
| R8 on the 15-degree grid, never level or plumb | Tom, 2026-08-16 |

No source found states Imhof's leader rules; I did not reach his text.

## 3. Counts on master (Chromium; Novato 17 notches, Net3 phone 13, n600 10; 5,238 leaders)

`dev/lpn-spike/label-leader-draw-measure.js` with `DRAW_FULL=1`, extended this round (R2, R7, own-row).

| rule broken | Novato (1,362) | Net3 (638) | n600 (3,238) | total |
|---|---|---|---|---|
| R2 more than 8 px beyond nearest row | 237 | 109 | 551 | 897 (17%) |
| R3 across another leader | 0 | 0 | 4 | 4 |
| R4 through another label | 0 (dropStruckLeaders) | 0 | 0 | 0 |
| R5 through another node's symbol | 24 | 113 | 101 | 238 |
| R6 across any pipe / at under 30 degrees | 175 / 8 | 91 / 1 | 745 / 37 | 1,011 / 46 |
| R7 leaves away from the label; through its own text | 0; 0 | 6; 0 | 0; 0 | 6; 0 |
| leaders over 6 rows long | 6 | 1 | 9 | 16 |

N163 itself: breaks none of R2-R7 at any Novato notch 0-16.

R2: median excess 10 px, 90th percentile 17 px (Novato), 10 and 10 (Net3); 152 of Novato's 237 are stacks. This is the 15-degree
grid at work (a grid ray meets the near edge a little away from the closest point), not a path a person would reject.
R5 is almost all Net3 in a phone window, nodes about 10 px apart: no leader fits. R6 across any pipe is 19% of leaders, and
a drafter crosses a pipe to reach open ground.

## 4. Why nothing is built

- R6 was built twice (`ef210af6a`, `leaderPipes`): -23% node leaders across a pipe, but it hides pipe labels master shows
  (Novato 28, Net3 10, n600 204). Rejected on "do not make master worse".
- R2: shortening off the grid breaks Tom's 15-degree rule; the nearest-row step already took the clear cases (-30% long).
  What is left is under 17 px in nine of ten leaders.
- R3, R4, R7: 0-6 occurrences in 5,238; not a class of defect.
- R5: density; no free ground to move into.
- N163 as a line (the other half of his picture) is the steep-sides lever, +24% time and -61 pipe fields: rejected
  (`leaders-and-n163-2026-11-17.md`).
So no cheap rule meets "no loss of labels, time within +3%", and no Perry-method run was made (nothing to compare).

## 5. Changed and not checked

Changed: `label-leader-draw-measure.js` gained R2/R7/own-row counts, `DRAW_FULL`, and `DRAW_DSF`/`DRAW_W`/`DRAW_H`.
Not checked: Tom's actual window size, windows below 1920 for N163, a rebuild of the 10-20 tree to see the original leader,
level pipe-label leaders, dragged labels. R7's own-row test ignores 3 px at the box edges.
