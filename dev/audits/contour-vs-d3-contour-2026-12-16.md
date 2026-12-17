# Contour plot against d3-contour and exact surfaces (audit 11, 2026-12-16)

The question: does `js/lpn-contour.js` (the interpolated surface, marching squares, level selection) agree with independent definitions, and are its stated conventions true?

## Reference

- **d3-contour 4.0.2** (BSD), installed with npm into an empty directory outside the repo and imported by the harness (`EC_D3_CONTOUR`, default `/tmp/claude-1000/ref16/d3`; the section skips with a note when absent). It is marching squares with linear edge interpolation, so its vertex set must equal ours.
- **Exact surfaces**: a plane (contours are straight lines) and a cone (circles of known radius).
- **Franke and Nielson (1980) modified Shepard**, the weight `((R - d) / (R d))^2`, re-derived in the harness by brute force over all pipes, with no buckets, no faults.
- **Marching squares by hand**: all 16 corner patterns and both saddle outcomes.
- Python was not available with a venv (`python3-venv` missing), so contourpy and scikit-image were not run; d3 stands in. No TIN or Delaunay is used by the module, so scipy `griddata` has nothing to be compared with: the surface is a distance-weighted average over pipes, not a triangulation.

Harness: `dev/lpn-spike/contour-d3-analytic-harness.js` (picked up by `run_harnesses.sh`).

## Compared

- **Edge crossings against d3-contour**: 20 random smooth fields (40 x 30) and 10 noise fields (30 x 30, 1009 saddle squares). Every vertex of ours is a vertex of d3's, and every interior vertex of d3's is ours, to 3.6e-15 cells.
- **Corner patterns**: 0, 1, 1, 1, 1, 2, 1, 1, 1, 1, 2, 1, 1, 1, 1, 0 line pieces for patterns 0 to 15. A crossing at level 0.25 between 1 and 0 sits at 0.75 of the edge, to 1e-12. A value exactly on the level counts as above: one line, no gap, no double.
- **Saddle**: the centre mean decides. Centre above the level: lines cut off the low corners; centre below: the high corners. This is the standard centre-average rule, a documented choice. d3 fixes its saddle pairing without looking at the centre; only the pairing differs, never a vertex. Not a defect.
- **Plane** v = 0.3x + 0.7y: every vertex on the exact line to 5e-15 cells, raw and smoothed.
- **Cone**, radius 5, 10, 20 cells: worst vertex distance from the exact circle 0.0194, 0.0110, 0.0028 cells raw (bound 1/(4L)); with the page's two corner-cutting passes (`smooth: 2`) 0.0407, 0.0212, 0.0101 cells. The smoothing pulls a curved line inward by up to a few hundredths of a cell: display only, no value is read from the smoothed line.
- **Shepard**: 2214 coloured cells, worst difference from the brute-force average 3.2e-13; 966 cells with no pipe within R are bare. On a single pipe the value is the linear value at the nearest point (1.4e-14); no cell leaves the node range.
- **Levels**: `levelsFor` gives multiples of the step with the ends inclusive and no float dust (step 0.1 over 0..1: eleven clean levels), no -0, null above the cap; `niceStep` returns 1, 2 or 5 times a power of ten.

## Found

No defect. No code changed.

## Not checked

The corridor reach R and the fade; zone and fault handling (walls); `zoneBreaks`, `clipNear` and label placement; colour classes and `fillRGBA`; the page layer in `js/looped-network.js` (which links carry values, the ground subtraction, units of the level step); contourpy and scikit-image; behaviour on very large grids.
