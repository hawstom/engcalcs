# Georeferencing transform against EPSG Guidance Note 7-2 (audit 10, 2026-12-14)

The question: does `js/lpn-georef.js` (doc XY to lon/lat by translate, uniform scale, rotate about an anchor) agree with the published similarity transformation, and are its stated conventions (CCW-positive `rotDeg`, y-up, anchor/origin, `metersPerUnit`) true?

## Reference

OGP Surveying and Positioning Guidance Note 7, part 2, "Coordinate Conversions and Transformations including Formulas", revised **November 2009**, 120 pp. (copy: `cdn.NetBSD.org/pub/pkgsrc/distfiles/epsg-docs-200911/G7-2.pdf`; iogp.org and epsg.org gave no direct PDF link from here). Sections 2.3.2.3 (Similarity, EPSG method 9621), 2.3.2.1 (Affine parametric, 9624), 1.3.3.2 (Popular Visualisation Pseudo Mercator, 1024). Harness: `dev/lpn-spike/georef-epsg-gn72-harness.js` (runs in `run_harnesses.sh`).

EPSG's transform is plane to plane; the repo's goes plane to lon/lat through a tangent plane. So the plane algebra was compared by converting the repo's lon/lat answer back to metres with its own `lpnGeorefMetersPerDegree`, and that function was checked separately.

## Compared

- **9621, Tombak LNG Plant Grid example** (X_TO 611267.2865, Y_TO 3046565.8255, M 0.9997728332, theta 315): plant (20000, 10000) to UTM 618336.748 E, 3067774.210 N. Repo (rotDeg = -315): 618336.7480, 3067774.2100. Published terms 14138.9230 and -7069.4615 agree to 1e-3. Reverse returns plant 20000.0000, 10000.0000 (published 20000.000, 10000.000). `fromTwoPoints` on the pair recovers M to 2e-14 and rotDeg to 2e-12 degrees.
- **9624 affine parametric**: this edition has no numeric example. The similarity example run as its special case (A1 = B2, A2 = -B1) gives the same 618336.748 / 3067774.210, the document's reverse coefficients return 20000, 10000, and the matrix equals the repo's plane map at four points to 1.8e-9 m.
- **Rotation convention**: the repo's `rotDeg` is **minus** EPSG's theta. EPSG theta is the bearing of the source +y axis (its "counter-clockwise" wording is about turning the axes), so theta 90 puts +y east; the repo's rotDeg +90 puts +y west, as its comment says. rotDeg 0 gives +y north, +x east. No code change: the two are consistent once the sign is stated, and the repo's comment is right.
- **Anchor/origin**: the anchor lands exactly on the origin (1e-12 degrees). `metersPerUnit` is EPSG's M (ground metres per source unit).
- **Degree lengths** against the document's rho and nu formulas at 8 latitudes (0 to 85): 8e-13 relative. Equator 111319.4908 m per degree of longitude.
- **1024 Pseudo-Mercator, the document's example** (24 22 54.433 N, 100 20 W): E -11 169 055.5763 (published -11 169 055.58), N 2 800 000.0031 (published 2 800 000.00); reverse to 3e-8 degrees (the published values are rounded to 0.01 m). **h = 1.10342637 (published 1.1034264), k = 1.09729143 (1.0972914), omega 1150.009 s (0 19 10.01)**, which also ties `lpn-crs.js` to the radii the placement uses. Audit 9 had checked the forward values only.
- **Round trip** (`toLonLat` then `fromLonLat`), latitudes 0, 33, 60, 75, four rotations, points to 30 km: worst 2.3e-9 m.

## Found

No arithmetic defect. One wrong sentence: the `rebase()` comment said a pivot shift changes the radii by "a few ppm". The east-west radius changes by tan(lat) x d / R for a pivot d north of the old origin: about 120 ppm per km at 38 N. A pivot 21 km north at 26 N moves a point 7 km east of it by 11.5 m, measured and predicted (11.48 m). The comment now says so. The size is the documented price of freezing the radii at the origin (`georef-harness.js`: 0.015% at 5 km, 0.15% at 50 km, lat 38), not new behaviour.

## Not checked

Later editions of the Guidance Note (2012 onward; the similarity wording and example may differ). The tangent-plane position error against a rigorous geodesic reference (only the existing harness measurement and the analytic law above). The `.prj`/proj4 projected-CRS route in `lpn-crs.js` other than 3857. Behaviour near the poles and the antimeridian for georef (audit 9 covered the geodesic). The wizard's pointer handling.
