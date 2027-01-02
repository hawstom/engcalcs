# Manning Trapezoidal Channel (`mtc_`) against published worked examples and an exact solution (audit, 2026-12-30)

## References

1. Indiana DOT, *Design Manual*, Part 4 Vol. 1, ch. 30 (archived, English), https://www.in.gov/dot/div/contracts/standards/dm-Archived/07%20English/Part%204%20Vol%201/ECh%2030/ECh30.pdf , section 30-8, Examples 30-8.3, 30-8.4 (marked "From HEC-15"), 30-8.5 and 30-8.6. US units, Manning 1.486, g = 32.2, gamma = 62.4. Read from the PDF text, which I extracted by hand: the pdf's own page numbers were not recoverable, so examples are cited by number.
2. R. J. Charbeneau, CE 365K Hydraulic Engineering Design, University of Texas at Austin, "Open Channel Flow and Manning Equation" notes (slides 3.12-3.14 Example 13, 3.42-3.44 Example 16), https://www.caee.utexas.edu/prof/maidment/ce365kspr14/visual/openchannels.pdf . US units, 1.486.
3. An exact solution of my own: bisection to machine precision on Manning's equation and on Q^2 T = g A^3, written separately in the harness (it shares no expression with the page), in SI and US, for a trapezoid, rectangle, triangle (b = 0), very flat slope and steep supercritical slope.
4. FHWA HEC-15 ch. 6 (web archive of the 2005 edition, https://webarchive.library.unt.edu/eot2008/20081109021927/http:/www.fhwa.dot.gov/engineering/hydraulics/pubs/05114/hec1506.cfm): only the constant of the Blodgett roughness equation, 0.319 (SI) and 0.262 (customary), could be read. Its equations were not machine readable otherwise.

Not found: any SI worked example with printed numbers that I could read (the NPTEL unit 18.4 notes give the method but no numbers; the Indiana metric edition's examples are not online as text; Chow 1959 is not online and I did not quote it from memory). Not checked against any published number: the Isbash, Maynord, Searcy rock sizes and the Bathurst and P&I roughness values (the existing `mtc-harness.js` pins them to hand computation and to Witheridge's Eq. 14/17/18, as before). No HEC-15 or HEC-22 channel-capacity example with a printed full result table was readable either.

Harness: `dev/calc-spike/mtc-published-harness.js` (added, 86 checks), beside the existing `mtc-harness.js` (80 checks, still passing). It is picked up by `run_calc_harnesses.sh`'s glob.

## What the page outputs

Inputs b, y, z1, z2, S0, n (typed or Strickler, Blodgett/Bathurst, P&I), rock inputs. Outputs: A, Pw, R, T, V, Q, velocity head hv, Froude number, average shear stress tau, four roughness estimates, five rock sizes. It does **not** output normal depth (a "solve for y given Q" button bisects on the same `mtc_iterate`), critical depth, specific energy or freeboard. Critical depth and specific energy are therefore checked as the Froude number at the published critical depth, and E = y + hv from the page's hv.

Constants: all computation is SI. A US result is the SI one converted by the exact 0.3048, so the US Manning constant is 1/0.3048^(1/3) = **1.48592**. The books print 1.486 (same, 0.006 percent low) and some use 1.49 (0.27 percent high). g is 9.80665 m/s2, i.e. 32.174 ft/s2; the books use 32.2 (0.08 percent). The 62.4 lb/ft3 of the books is 62.427 on the page (9806.65 N/m3).

## Results

| Published value | Source | Page | Result |
|---|---|---|---|
| b 4 ft, 4:1, y 1.60 ft: A 16.6 ft2 | INDOT 30-8.4 | 16.64 | match (book rounds) |
| same: P 17.19 ft; R 0.97 ft | 30-8.4 | 17.1939; 0.9678 | match |
| same, n 0.072, S 0.01: Q 33.6 ft3/s | 30-8.4 | 33.5996 | match (1.486 vs 1.48592) |
| b 4, 3:1, S 0.005, n 0.033, Q 21: y 1.12 ft | 30-8.3 | solver 1.10575 | -1.3 percent; the book reads a chart (y/b = 0.28); exact is 1.10575 (1.486: 1.10572) |
| same at y 1.12: R 0.74 ft | 30-8.3 | 0.7437 | match |
| same: "maximum bed shear 62.4 y S = 0.35 psf" | 30-8.3 | tau 0.2321 | different quantity, see below |
| rectangle b 10, Q 300, n 0.02, S 0.001: y 6.50 ft | 30-8.5 | solver 6.4131 | -1.3 percent, chart reading again (y/b = 0.65; exact 0.6413) |
| same at y 6.5: A 65 ft2 | 30-8.5 | 65 | match |
| same: E2 = 6.83 ft; V2 = 4.6 ft/s | 30-8.5 | (300/65)^2/2g + 6.5 = 6.831 | match; the page's own Q at y = 6.5 is 305.3, the 1.7 percent chart error |
| rectangle b 6, Q 300: yc 4.27 ft, Vc 11.7 ft/s | 30-8.5 | Fr 1.00, V 11.7 at y 4.27, Q held at 300 | match |
| rectangle b 10, Q 300: yc 3.0 ft | 30-8.5 | Fr 1.02 at 3.0 ft | the book rounds; exact yc 3.035 ft |
| rectangle b 10, y 1, V 30: Fr 5.3 | 30-8.6 | V / sqrt(g y) | match (5.29) |
| b 8, 2:1, n 0.030, S 0.005, Q 250: yn 3.13 ft | CE 365K Ex. 16 | solver 3.12657 | match |
| same: yc 2.51 ft | Ex. 16 | Fr 1.00 at 2.51 | match (exact 2.5123 with g 32.2, 2.5128 with 32.174) |
| b 5, 2:1, y 4, S 0.008, n 0.05: R 2.3 ft, V 4.6 ft/s, Q 240 | Ex. 13 | 2.272; 4.60; 238.9 | match (the slide multiplies the rounded V by A = 52; 4.60 x 52 = 239.2) |
| same, n 0.03: Q 400 | Ex. 13 | 398.1 | -0.5 percent; slide rounds up |

Exact solution (harness, SI, page against my independent bisection): normal depth to 2e-5 relative, and A, Pw, R, T, V, Q, hv, Froude, tau to the page's four printed decimals, for the trapezoid, rectangle (z = 0), triangle (b = 0), very flat slope (S = 1e-6) and a steep supercritical channel (S = 0.05). Froude exceeds 1 exactly when yn < yc in each. The same physical channel typed in feet and in metres gives Q and V equal to 5e-5.

## Every difference, with its cause

1. **Normal depth 1.12 and 6.50 ft against the page's 1.106 and 6.413 ft.** The book's depth is read from the HEC-15 trapezoidal capacity chart (y/b to two figures). The page and my bisection agree with each other and with the book's own equation; at the book's y the book's own R, A and V agree with the page. Not a defect of the page.
2. **Constant 1.48592 against 1.486 and 1.49.** The page is an SI program that converts, so it is 0.006 percent below the 1.486 books and 0.27 percent below a 1.49 hand calculation. A 1.49 reference would differ by 0.3 percent in Q and about 0.1 percent in normal depth (3.1222 against 3.1266 ft for Example 16); none of the references above uses 1.49, so this explains no mismatch.
3. **Shear stress.** The book's 0.35 psf is the maximum bed shear, gamma y S (HEC-15's design quantity for a riprap or grass lining). The page's label says "Average shear stress" and it computes gamma R S (0.232 psf for the same channel). Both are right for what they are named; a designer comparing the page to HEC-15's permissible shear must use gamma y S, which the page does not print. The harness pins the page's value as gamma R S and the book's as gamma y S, so a change is deliberate. I made no change: the visitor string is accurate. If Tom wants max shear it is a new output, and a roadmap decision, not a defect.
4. **Froude number.** The page divides by sqrt(g (A/T) cos(atan S0)), the slope-corrected form for steep channels, and uses g = 32.174 in US. At the slopes of every example above the cosine is 1 to 5e-5. At S = 0.05 it moves Fr by 0.06 percent. The books print Fr without it and with g = 32.2 (0.04 percent). Both inside the printed two decimals of every example.
5. **Specific energy and critical depth are not outputs.** A reader wanting them gets only hv and Froude. (Not a defect; listed because the brief asked for them.)
6. **Strickler roughness.** The page uses n = d50^(1/6)/21.1 (d50 in metres), the common Strickler form, giving 0.0346 for d50 = 6 in. CE 365K slide 3.9 prints n = 0.034 k^(1/6) with k in feet, i.e. for 0.5 ft the slide gives 0.034 x 0.5^(1/6) = 0.0303, against the page's 0.0346 (also 0.0346 when 0.5 ft is entered as d50). The two use different lengths (k, the roughness height of a surface, against d50, the grain), so they are not the same equation, and the slide's concrete example (k 0.06 cm, n 0.012) is consistent with its own constant, not the page's. I do not call it a defect; no source I could read states Strickler's constant for d50.
7. **Blodgett n.** The page's SI form (0.319 da^(1/6)/...) equals HEC-15's customary 0.262 with da and d50 in feet; the harness pins the equality.
8. **Display precision.** The page prints four decimals and two for Froude; a very flat channel (S = 1e-6) shows V 0.0780 and tau 0.0000036 in SI Pa, so small numbers lose significant figures at display only. Computation is double precision.

## Verdict

No defect found; no code changed. The calculator reproduces every printed number I could read, to the printed precision, in US units, and an independent solution in SI, including triangular, rectangular, very flat and supercritical cases. The only gaps in the reference set: no printed SI example, none for the Isbash/Maynord/Searcy/Bathurst/P&I columns, and no HEC-22 or USBR example (neither contained a readable trapezoidal channel table I could reach).
