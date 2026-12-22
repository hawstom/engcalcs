# Branched Pipe Network (`js/branched-network.js`) against Jordan's Handbook of Gravity-Flow Water Systems (audit, 2026-12-21)

## Reference

Thomas D. Jordan Jr., *A Handbook of Gravity-Flow Water Systems*, UNICEF Kathmandu with Intermediate Technology Publications, 1980 (the text the session extracted; page numbers below are the book's own). It is independent of EPANET and of this repo: a Peace Corps and UNICEF design manual for Nepalese gravity systems, in HDPE and GI pipe, with head loss read from a printed table of "m per 100 m" for a given flow and nominal size.

Harness: `dev/calc-spike/bpn-jordan-harness.js` (added) and the shut-in section of `dev/calc-spike/bpn-harness.js` (extended).

## What the book says that the page did not do (defect, FIXED)

Jordan, section 6.12 (p. 45): the profile "should only be plotted for the two extremes: all taps open, and all taps closed." Section 6.14 (p. 48): "these maximum pressures are always the result of static pressure levels." Pipe class is chosen from the static head (Class III 60 m, Class IV 100 m, GI 250 m). His worked mainline (p. 68) checks the last 32 mm pipe at "about 66m of head" static.

The page compared the pressure rating the visitor typed only against the pressure with the design demand flowing. A pipe could pass and burst with every tap shut. **Fix:** the page now also computes, per line, the shut-in pressure head, the source water surface (source elevation plus the zero-flow supply head, so a pump curve's shutoff head, never the flowing head) minus the line's lower end, and shows it in a new narrow column "Static press." in the unit chosen for "DS press.". Against the same rating the cell carries `⚠ High, shut-in` with its own tip. The flowing check is unchanged, so the two cells say which case exceeds. New keys (English only): `bpn_p_static`, `bpn_p_static_tip`, `bpn_pressure_static_high`, `bpn_pressure_static_high_short`. No break-pressure-tank wording was added (decision 2026-07-24).

## Method

Both examples are entered through the page's own `pageCalculator` (the `dev/calc-spike/README.md` recipe), SI preset, flow in L/s, Hazen-Williams C = 150 (the harness's page default). His inside diameters are recovered from the cross-sectional areas he prints (App. A, p. 188 and p. 192): 20 mm 1.74 cm2 gives 14.9 mm, 32 mm 5.68 cm2 gives 26.9 mm, 50 mm 13.99 cm2 gives 42.2 mm, 63 mm 22.31 cm2 gives 53.3 mm. His own table loss is "percent x length"; his printed head losses are rounded to the metre, so the comparison uses percent x length (the unrounded product).

The elevations in his figures are not legible in the extraction, so they are recovered from the residual heads he states. That makes the head-loss comparison honest (it does not depend on them) and the residual comparison circular, so residuals are not compared. Static head is a pure elevation difference and is compared where he states a number.

## Results

Example A, section 6.11 (p. 43-45), source then two taps at 0.225 L/s each:

| Reach | His percent | His loss (percent x length) | Ours | Ratio |
|---|---|---|---|---|
| 340 m 50 mm @ 0.45 L/s | 0.30 | 1.02 m | 1.06 m | 1.04 |
| 480 m 32 mm @ 0.45 L/s | 2.56 | 12.3 m | 13.5 m | 1.10 |
| 500 m 32 mm @ 0.225 L/s | 0.78 | 3.9 m | 3.89 m | 1.00 |
| 280 m 20 mm @ 0.225 L/s | 12.0 | 33.6 m | 38.7 m | 1.15 |

Example B, section 8.3 reaches 8 to 10 (p. 66-68), the last tap run, taken from its break-pressure tank as a plain source at 780 m:

| Reach | His percent | His loss | Ours | Ratio |
|---|---|---|---|---|
| 200 m 32 mm @ 0.675 L/s | 5.3 | 10.6 m | 11.9 m | 1.12 |
| 67 m 20 mm @ 0.45 L/s | 40 | 26.8 m | 33.4 m | 1.25 |
| 53 m 32 mm @ 0.45 L/s | 2.56 | 1.36 m | 1.49 m | 1.09 |
| 218 m 32 mm @ 0.225 L/s | 0.78 | 1.70 m | 1.70 m | 1.00 |
| 202 m 20 mm @ 0.225 L/s | 12.0 | 24.2 m | 27.9 m | 1.15 |

Shut-in pressure, the same run: the last 32 mm pipe's lower end is at 714 m (the point at which he says the static head is "about 66m"), so the page gives 780 - 714 = **66 m**, his number; Tap 6 at 700 m gives 80 m. With a 60 m rating (his Class III) both fail the shut-in check while their flowing pressures pass, which is the case the old check missed.

## Differences and verdict

| # | Difference | Cause | Verdict |
|---|---|---|---|
| 1 | Ours runs 0 to 25 percent above his loss, never below, and by size: 32 mm 0 to 12 percent, 20 mm 15 to 25 percent, 50 mm 4 percent | His table is for an older DIN-dimension HDPE, drawn from a chart, which his front-matter notice says was later replaced. Head loss goes as d^-4.87, so a 3 percent larger bore than the area he prints (15.3 mm against 14.9 for the 20 mm) removes the whole 15 percent; a 32 mm table value of 2.56 at 0.45 L/s matches Hazen-Williams at C of about 158, the 0.78 at 0.225 L/s matches at 150 | Not our defect: the formula is EPANET's Hazen-Williams, the same as the solver everywhere in the suite, and the direction (the book's table reads lower) is the conservative one for a design. His own warning (p. 41): the factors "are never perfectly accurate". |
| 2 | The 20 mm pipe is the largest gap (up to 25 percent at 2.6 m/s) | The smallest bore, so the most sensitive to diameter and to C at the highest velocity he allows | As 1. A visitor who knows their pipe's inside diameter should type that, not the nominal size. |
| 3 | Velocity head and the page's pressure definition | His text ignores velocity head ("negligible", p. 191); ours takes it out of the downstream pressure (0.5 m at his 3 m/s maximum) | Ours is the more exact; the difference is below his own rounding. |
| 4 | His examples cover break-pressure tanks, a combination of two sizes in one reach and a valve's equivalent length | The page has none of those; two sizes in one reach is entered as two lines | Not a defect. Break-pressure tanks are deliberately left unmentioned (2026-07-24). |
| 5 | A page that checked only flowing pressure | See above | FIXED. |

Nothing else was found. The two-pass solve (flows then heads) reproduces his hand arithmetic: reach losses add down the tree and his residual-head rule (static level minus tap elevation minus summed losses) is the page's DS pressure.

## Not checked

Section 6.13's valve-throttling and "natural flow" calculations (his Figure 6-7) are demand-driven by a throttled tap, a different problem from this page's fixed demands. His GI-pipe table was not used (the page has no GI preset). The reference is a design handbook, so its values are tolerances to a table, not a computation to compare to a digit; the harness pins ours exactly and bounds the gap to his at 25 percent.
