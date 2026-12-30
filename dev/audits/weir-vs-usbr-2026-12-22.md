# Weir Flow Simple (`ws_`) and Weir Flow Irregular (`wi_`) against the USBR Water Measurement Manual (audit, 2026-12-22)

## Reference

U.S. Bureau of Reclamation, *Water Measurement Manual*, 3rd ed., 2001 (public domain), https://www.usbr.gov/tsc/techreferences/mands/wmm/ (PDF: `.../wmm/WMM_3rd_2001.pdf`). Used: chapter 2 section 13 (Eq. 2-35 to 2-40, broad-crested rectangular weir derivation); chapter 7 sections 2 (weir classes, p. 7-2), 6 (Eq. 7-1, 7-2, Table 7-1), 7 (Eq. 7-3, V-notch limits, p. 7-9 to 7-11), 10 (Francis, Eq. 7-5, Table A7-3), 11 (Cone, Eq. 7-6, Table A7-4), 12 (Cipolletti, Eq. 7-7, Table A7-5), 13(e) (overshot gate worked example); chapter 8 section 1 (a flume with only a raised bottom is a broad-crested weir; it is rated by computer, not by a table). Not used: Brater and King, USDA NRCS NEH 650 (not read for this audit; the page's linked MoDOT coefficient sheet could not be read, its text is a compressed image).

Harness: `dev/calc-spike/weir-usbr-harness.js` (added), 26 checks, plus the existing `ws-harness.js` and `wi-harness.js`.

## What the pages do

`ws_`: Q = Cw l h^1.5, three typed numbers, no unit selects. The coefficient carries the unit system. Default Cw is 3 in the US preset and 1.66 in SI.

`wi_`: the same equation integrated along a crest given as stations and elevations. Each segment is the closed form Cw/(2.5 s)(d0^2.5 - d1^2.5), depth clipped at zero, a level segment Cw l d0^1.5. The integral is checked against Simpson's rule by `wi-harness.js`.

## USBR on the broad-crested weir

Eq. 2-38 is Q = Lb sqrt(g) (2/3 H)^1.5, the critical-flow result, so the ideal coefficient is sqrt(g)(2/3)^1.5: 3.087 ft^0.5/s, 1.705 m^0.5/s. Eq. 2-39/2-40 put a discharge coefficient Cd and a velocity coefficient Cv in front for friction, curvature and velocity head at the head gauge. The page's Cw is that product times the ideal. Section 2 (p. 7-2): "true broad-crested weir flow occurs when upstream head above the crest is between the limits of about 1/20 and 1/2 the crest length in the direction of flow." Section 13(c): submergence has no effect up to about 80 percent with a vertical downstream drop, 90 percent with a sloped one. The manual rates real broad-crested weirs by computer (chapter 8), not by a fixed coefficient.

## Results

Every value run through the page's own `pageCalculator`; the page prints two decimals.

| Published value | Source | Page | Result |
|---|---|---|---|
| L 1 ft, h 0.30 ft, Cw 3.33: 0.547 ft3/s | Table A7-3 | 0.55 | match to page precision |
| L 5 ft, h 0.20 ft: 1.49 | A7-3 | 1.49 | match |
| L 3 ft, h 0.50 ft: 3.53 | A7-3 | 3.53 | match |
| L 5 ft, h 0.50 ft: 5.89 | A7-3 | 5.89 | match |
| L 5 ft, h 0.60 ft: 7.74 | A7-3 | 7.74 | match |
| L 5 ft, h 0.64 ft: 8.52 | A7-3 | 8.52 | match |
| L 3 ft, h 0.60 ft, Cw 3.367: 4.69 | Table A7-5 | 4.69 | match |
| L 5 ft, h 0.60 ft: 7.82 | A7-5 | 7.82 | match |
| L 5 ft, h 0.62 ft: 8.22 | A7-5 | 8.22 | match |
| Overshot gate, Cw 1.115 x 3.42, L 6.497 ft, h 3.253 ft: 145.3 ft3/s | ch. 7, section 13(e) | 145.36 | within 0.04 percent; the manual's own numbers multiply to 145.35, so its 145.3 is truncated |
| Ideal coefficient 3.087 US, 1.705 SI | Eq. 2-38 | 3.0876, 1.7046 | match |

US against SI: the same physical weir entered in feet with Cw 3.0876 and in metres with Cw 1.7046 gives the same flow once converted (20 ft by 1.5 ft, 60 by 2, 100 by 4; agreement within the printed rounding). The coefficient converts by sqrt(0.3048) = 0.552. Both pages convert nothing, by design, so this is the whole contract. `wi_` on a level crest equals `ws_` (Table A7-3 value 8.52 reproduced through the irregular page).

## Differences

| # | Difference | Verdict |
|---|---|---|
| 1 | **`wi_` returned negative flow when the stations were typed in descending order** (surveyed from the other bank): `l = station1 - station0` went negative. A level crest 1 unit long at head 1, Cw 3 gave -3.00; a 0.5-rise sloping segment gave -1.98 against +1.98 the other way. A wrong number a visitor could get without any warning. | **FIXED** in `js/weir-flow-irregular.js`: the segment length is `Math.abs(station1 - station0)`. Ascending input is unchanged, so no default result moves. Harness pins both orders. |
| 2 | **Default Cw = 3 in both unit systems.** 3 is a sensible US value (97 percent of the ideal 3.087). It is the right size only in feet and cubic feet per second. A visitor working in metres who leaves 3 gets a flow 76 percent too high (3 against an ideal 1.705; a typical real crest is about 1.6 to 1.7 in SI). The page has no unit selects, so nothing on it says Cw is not dimensionless. The code comment said "SI ~1.84"; 1.84 is the Francis coefficient 3.33 converted (3.33 x 0.552), a sharp-crested value, not a broad-crested one. | Note added to both pages (new keys `ws_notes_cw_term`, `ws_notes_cw_def`, English only): Cw is not dimensionless, ideal 3.09 US and 1.70 SI, multiply feet by 0.552. Code comments corrected. **Default then changed with Tom's word:** the SI preset now opens on 1.66 (3 / sqrt(3.2808) = 1.656), the US preset on 3, through a per-preset default on both pages. The Notes line stays: Cw is still not dimensionless. |
| 3 | No crest length in the flow direction is asked, so the 1/20 to 1/2 head-to-crest-length range of true broad-crested flow cannot be checked by the page. Outside it (a thin plate or a very long crest) Cw is not about 3. | Stated in the new Notes line. No input exists to check against, and none is proposed. |
| 4 | Free flow only: no submergence correction (USBR: none needed to about 80 percent submergence on a vertical drop, then it matters). | Stated in the Notes line ("free flow"). |
| 5 | Head is taken as typed; the approach velocity head is not added. USBR carries it in Cv inside Cw (Eq. 2-40). | Not a defect; the Cw the visitor types is the one that includes it. |
| 6 | The table values are for sharp-crested Francis and Cipolletti weirs, not broad-crested ones. | They test the equation Q = Cw l h^1.5 and the arithmetic, which is all the page claims. Francis is not an alternative offered by the page. |

## What the manual gives for the 90-degree V-notch weir (for a later builder)

No code here; this is the reference.

- **Cone equation, standard fully contracted 90-degree V-notch (Eq. 7-6, p. 7-15):** Q = 2.49 h1^2.48 ft3/s, h1 in ft. Table A7-4 prints it from h = 0.20 to 1.99 ft: 0.046 at 0.20, 0.446 at 0.50, 2.49 at 1.00, 4.33 at 1.25, 13.7 at 1.99 (checked: 2.49 x 0.5^2.48 = 0.447). Use only between 0.05 and 4.25 ft3/s; the 0.2 ft lower head limit is for nappe clinging; the plate edge is no thicker than 0.08 in, beveled 45 degrees (60 degrees if heads sit near 0.2 ft); full contraction needs every edge and the notch point at least two maximum heads from the approach walls; the head gauge is at least four maximum heads upstream.
- **Kindsvater-Shen, notches of any angle 25 to 100 degrees (Eq. 7-3, p. 7-9):** Q = 4.28 Ce tan(theta/2) h1e^2.5, with h1e = h1 + kh. Ce comes from Figure 7-6b (fully contracted) and kh from Figure 7-6a (both from Kulin and Compton, National Bureau of Standards, 1975); partially contracted 90-degree notches take Ce from Figure 7-7. The figures are plots and the extraction held no numbers from them; from memory (not verified here) the 90-degree fully contracted values are Ce about 0.58 and kh about 0.003 ft, which agree with the Cone equation to about 0.5 percent at 1 ft. A builder must read the figures, or take Ce and kh from ISO 1438, before coding. The constant 4.28 is 8/15 sqrt(2g) in feet; in SI it is 2.362 (8/15 sqrt(2 x 9.80665)).
- **Limits (p. 7-11):** fully contracted: 0.2 ft < h1 < 1.25 ft, h1/B at most 0.2, approach width B above 3 ft, notch point at least 1.5 ft above the pool invert; partially contracted 90-degree only: h1 below 2 ft, h1/B at most 0.4, B above 2 ft, point at least 4 in above the invert. Tailwater at least 0.2 ft below the notch point. No submerged rating for Kindsvater-Shen notches (section 15). Velocity of approach is handled by partial contraction in the Kindsvater method, not by a head correction (section 14).

## Not checked

The MoDOT coefficient sheet the page links, Brater and King, and NEH 650 were not read; the broad-crested coefficient range (about 2.6 to 3.1 US) is therefore not cited to them. Kindsvater-Carter Ce (Table 7-1) and the Figure 7-4 kb were not tested because the page does not offer them. The sketch drawing on `wi_` and the copy and paste of points were not touched. Real broad-crested rating by the manual's computer method (chapter 8, WinFlume) is outside what a typed Cw can reproduce. The Notes wording was not run through the translators, and the payloads were not regenerated.
