# Rock Chute Design (`rc_`) against published sources (audit, 2027-01-01)

## References

1. USDA NRCS, Conservation Practice Standard 468, *Lined Waterway or Outlet (ft)*, NRCS MOFOTG Transmittal No. 392, March 2004, Criteria (credits Robinson, Rice and Kadavy), https://efotg.sc.egov.usda.gov/references/Delete/2008-10-25/468_304.pdf . Text layer read by hand (PDF streams inflated myself), page numbering 468-3/468-4 by my count. Gives, for 2% to 10%: D50 (in) = [q S^1.5 / 4.75(10)^-3]^0.529 and z = [n q / (1.486 S^0.5)]^0.6, q in ft3/s/ft. For slopes above 10% it sends the reader to practice standard 410.
2. USDA NRCS, *National Engineering Handbook* Part 654, Technical Supplement 14C *Stone Sizing Criteria* (210-VI-NEH, Aug 2007), https://irrigationtoolbox.com/NEH/Part%20654/TECHNICAL-SUPPLEMENTS/TS14C.pdf : "ARS rock chutes" (applies to bed slopes of 40 percent and less; two equations, S < 0.1 and 0.1 < S < 0.4; the equation glyphs are scrambled in the text layer, so I used reference 1's form for the numbers), Example problems "Mild slope" and "Steep slope", and Figure TS14C-7 (the Rock Chute Design spreadsheet screen, v4.01 04/23/03, "Based on Design of Rock Chutes by Robinson, Rice, Kadavy, ASAE, 1998").
3. Robinson, Rice and Kadavy, "Design of Rock Chutes", Trans. ASAE 41(3):621-626 (1998). NOT read: the only copies I reached (Minnesota BWSR Appendix 11, https://bwsr.state.mn.us/sites/default/files/2021-07/Appendix%2011_Rock%20Chutes%20Design%20Guidelines.pdf ) are encrypted and partly scanned images, with no text I could extract here. A search snippet of it shows n = 0.0292 (D50 S0)^0.147 and Q = 3.0 m3/s, q = 0.6 m2/s, qm = Vm (2 D50) for an example I could not read in full.

Not found: a printed full worked example (every output) in SI. Two independent sources were found, but they print few numbers.

Harness: `dev/calc-spike/rc-published-harness.js` (19 checks), beside `rc-harness.js`. It is picked up by the `*harness*.js` glob in `run_calc_harnesses.sh`.

## Results

The page is SI (D50 in mm, q in m2/s). US inputs are converted with the exact 0.3048.

| Published | Source | Page | Result |
|---|---|---|---|
| The constant 4.75e-3 (D50 in, q ft2/s) | 468 | page's 9.76e-7 converts to 4.7485e-3 | match (0.03 percent, inside the 3-figure rounding of 4.75) |
| The exponents 1.5 and 0.529 | 468 | 1.50 and 1/1.89 = 0.5291 | match |
| D50 for seven (S, q) pairs, 2% to 10% | 468 equation | 0.02 to 0.09 percent high | match (the rounding above) |
| z = [n q / (1.486 S^0.5)]^0.6 | 468 | page's Manning depth with k = 1.48592 | match to 0.1 percent (n, q_s print to 4 decimals) |
| Mild slope, 40 ft, Q 2,200, S 0.01: ARS D50 3.6 in | TS14C | 3.65 in | match (book shows one decimal, truncates); page flags S < 2 percent, as the book says the method is not advisable there |
| Steep slope, 40 ft, Q 2,340, S 0.06: ARS D50 1.1 ft | TS14C | 15.65 in = 1.30 ft | **differs, 18 percent** (see below) |
| Spreadsheet screen: qt 13.65, Fs 1.20, D50 Fs 16.2 in, thickness 32.4 in, n 0.054 | TS14C fig. 7 | 16.19 in, 32.38 in, 0.0544 | match, at chute slope S = 0.20 (an inference, see below) |
| Thickness 2 D50 Fs, apron 15 D50 Fs | fig. 7 legend | layer = 2 D50, apron = 15 D50 (Fs not applied, a factor the page lacks) | match for the multiples |

## Every difference, with its cause

1. **TS14C steep-slope ARS 1.1 ft against 1.30 ft.** At S = 0.06, q = 2,340/40 = 58.5 ft3/s/ft, the NRCS 468 equation gives 15.64 in = 1.30 ft and so does the page. TS14C's printed 1.1 ft would need q of about 42 ft3/s/ft. The same table's Abt and Johnson value is 1.3 ft, and the text says "the 1.1 to 1.3 foot D50". I could not read the TS14C equation glyphs to see whether the handbook's own equation gives 1.1, so the cause is unresolved. The mild example (3.6 in) uses the same equation and agrees, so a different equation is unlikely at S < 0.1. I treat it as an unreproducible printed number, not a page defect, and changed no code. The harness pins both the equation agreement and the difference.
2. **Figure 7 chute slope.** The slope is not in the text layer of the screen capture. S = 0.20 is the slope at which the printed D50 x Fs (16.2), n (0.054) and thickness (32.4) all agree with the page, and it is consistent with the screen's "m = 4" only if m is the chute side slope. The D50 fit is circular; n = 0.054 and the thickness are independent of the slope once D50 is set. Read this row as a consistency check, not proof.
3. **The screen's chute depth 1.07 ft** is for a trapezoidal chute (equivalent unit discharge 13.65 cfs/ft from a trapezoid); the page takes a per-unit-width q, so the depth is not comparable (page Manning would give about 1.27 ft for a wide rectangle). Not pinned.
4. **Page differences by construction.** Constants: US Manning 1.48592 against 1.486 (0.006 percent). The page applies no factor of safety (the screen applies Fs 1.20 to D50, thickness and apron); the designer multiplies D50 by Fs.

## Validity limits

- **Stated and flagged, not enforced.** The page warns (red status) for S below 0.02 and above 0.40, and still computes. TS14C: "bed slopes of 40 percent and less", "particularly useful for slopes greater than 2 percent". NRCS 468 itself applies the equation only between 2 and 10 percent and sends steeper chutes to standard 410; the page's 10 to 40 percent branch is the paper's second equation, and TS14C supports it. Nothing invented.
- **Not checked by the page:** the 15 to 278 mm D50 range (stated in the D50 tip and shown as "extrapolated", no flag); the mantle layer's q is not checked against the paper's test range.
- **Rock checks** (specific gravity 2.54 to 2.82, gradation SD 1.15 to 1.47): not found in either source; left as they are.

## Not checked

The constants 8.07e-6 (second equation), 0.58, 0.0292 and 0.147, the mantle velocity Vm = np sqrt(S g D50 / 4) and the weir head Hp = (q/1.45)^(2/3). None appears in a readable form in sources 1 and 2. The existing `rc-harness.js` guards their exponents and the join of the two equations at S = 0.10 (0.31 percent step). The TS14C equation for 0.10 < S < 0.40 has a printed exponent 0.233 and a coefficient I could not read; I could not confirm the page's constant against it.

## Verdict

No defect found in the first equation, Manning depth, layer thickness or n; no code changed. One printed handbook value (1.1 ft) is not reproduced, cause unresolved; the second equation's constants remain unverified against a readable source.
