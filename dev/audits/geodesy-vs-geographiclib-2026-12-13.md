# Geographic lengths and EPSG:3857 against GeographicLib (audit 9, 2026-12-13)

The question: does `geodesicMeters()` in `js/lpn-geom.js`, the one function that measures a pipe in a lat/lon project and, after the inverse transform, in an EPSG:3857 project, agree with an independent geodesic, and are the stated figures (flat per leg, 206 ppm at the 300 km mission scope) true?

## Reference and method

- **GeographicLib's geodesic inverse on WGS84** (Karney 2013, "Algorithms for geodesics", J. Geodesy 87, 43-55), npm `geographiclib-geodesic` 2.x, installed in a scratch folder, not in the repo.
- Cross-checks of the reference itself: JFK (40.64 N, 73.78 W) to Singapore Changi (1.36 N, 103.99 E) gives 15 347 512.94 m, Karney's published figure; Flinders Peak to Buninyong, the published Geoscience Australia line, gives 54 972.27 m against the published 54 972.271 m; the EPSG Guidance Note 7-2 Pseudo-Mercator example (24 22 54.433 N, 100 20 W gives E -11 169 055.58, N 2 800 000.00) reproduces to 0.003 m. GeodTest.dat was not downloaded.
- Legs: starts at -112 longitude, latitudes 0, 33, 45, 60, 70; bearings N-S, E-W and 45 degrees; lengths 1 m, 10 m, 100 m, 1 km, 10 km, 50 km, 300 km. The far end of each leg comes from the library's Direct; the reference length is its Inverse between the two points; the code's value is `geodesicMeters(lon1, lat1, lon2, lat2)` on the same two points. Also four legs across the antimeridian (lon 179.99 and -179.99), four near a pole (89 and 89.9 N), and the degree-sized legs the documentation states.
- 3857: forward and inverse in `js/lpn-crs.js` against the EPSG formula, against `R * atanh(sin(lat))` as a second spelling, and the ground length of a 3857 leg (the page's route: inverse to lon/lat, then `geodesicMeters`) against the library.
- Harness, library not needed: `dev/lpn-spike/geodesy-geographiclib-harness.js` (the library's answers are written in).

## Results

Worst departure over the three bearings, in ppm (code against GeographicLib):

| Leg | lat 0 | lat 33 | lat 45 | lat 60 | lat 70 |
|---|---|---|---|---|---|
| 1 m | 0.003 | 0.003 | -0.002 | -0.002 | 0.002 |
| 10 m | 0.000 | 0.000 | 0.000 | 0.000 | 0.000 |
| 100 m | 0.000 | 0.000 | 0.000 | 0.000 | 0.000 |
| 1 km | 0.000 | 0.001 | 0.001 | 0.003 | 0.01 |
| 10 km | 0.03 | 0.07 | 0.13 | 0.33 | 0.80 |
| 50 km | 0.63 | 1.74 | 3.25 | 8.45 | 20.38 |
| 300 km | 22.76 | 65.51 | 123.52 | 329.57 | 824.77 |

Examples (metres): 300 km at 33 N due east, reference 300 000.000, code 300 011.634 (38.8 ppm); 300 km at 70 N bearing 45, reference 300 000.000, code 300 247.431 (824.8 ppm); 10 km at 60 N due east, reference 10 000.000, code 10 000.003 (0.31 ppm).

- **Antimeridian**: 10 km at 33 N across 180 gives 0.04 ppm, 100 km 4.3 ppm, 50 km at 60 N 8.5 ppm, the same as the same legs away from 180. The wrap is correct.
- **Pole**: no claim is made. 1 km east-west at 89 N is 3.3 ppm; 10 km at bearing 45 from 89 N is 367 ppm; N-S legs are fine. Recorded, not fixed.
- **The stated figures reproduce**: a leg of 0.1, 1, 2.7 and 6 degrees on both axes from latitude 60 (the worst start, 0 to 60) is 0.3, 27.8, 206.1 and 1052.3 ppm against GeographicLib, the numbers in `dev/geographic-projects.md` (which were measured against a hand-written Vincenty; GeographicLib agrees to the digit).
- **EPSG:3857**: forward and inverse agree with the EPSG formula (0.003 m at the Guidance Note example, the residue being its two-decimal rounding), and 35 points from the equator to 85 N, longitude -179.9 to 179.9, round-trip to 3e-14 degrees. A 3857 ground length (inverse, then `geodesicMeters`) matches GeographicLib to 0.001 ppm for a 1 km leg at 33, 45 and 60 N, any bearing; at 100 km east-west the flat form gives 3 to 9 ppm, as above. The scale is the ellipsoid's, not 1/cos(lat): at 33 N a 1000 m map leg is 839.505 ground metres where cos(lat) alone says 838.67, and north-south at the equator is 0.9933, not 1, because the latitude Web Mercator is given is geodetic. Nothing in a length route uses a bare 1/cos(lat); the one place that does (the search-fit zoom, `perUnit`) sets a view scale only.

## Conclusion

The code is what its comment and the documentation say it is: a flat local frame at the mid-latitude, and the documented 206 ppm is true for the case it describes (a leg 2.7 degrees on each axis, start latitude to 60, 334 km on the ground). Nothing in the length routes is wrong, so no code changed.

**One reading of the figure was too generous**, and CLAUDE.md now says so: the error grows with latitude as well as length, so a leg 300 km long on the GROUND costs 330 ppm at 60 N and 825 ppm at 70 N (22 ppm at the equator). Every pipe leg of ordinary size is far inside it: 1 km is 0.01 ppm anywhere to 70 N, 10 km is 0.8 ppm, 50 km is 20 ppm. A single 300 km leg is not a pipe.

Not done, and why: replacing the flat form with an inverse geodesic (Vincenty or Karney) would remove the growth, but the documented trade (a site-sized network, no iteration, six lines) holds and a leg of that size is not a pipe; Tom's call if he wants it.
