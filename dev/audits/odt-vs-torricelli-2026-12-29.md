# Orifice Drain Time (`odt_`) and Orifice Flow (`or_`) against the Torricelli integral and published orifice flows (audit, 2026-12-29)

## Reference

1. The falling-head balance A(h) dh/dt = -Cd a sqrt(2 g h), integrated three ways: (a) by the antiderivative written out separately for each tank shape; (b) by RK4 time stepping of the ODE itself (shares no expression with the page); (c) volumes by the prismoid formula. Prism result as in Wikipedia, "Torricelli's law", https://en.wikipedia.org/wiki/Torricelli%27s_law (ideal T = (A/a) sqrt(2H/g); the page article gives no Cd form and no worked numbers).
2. Published orifice flows: Engineering Toolbox, "Liquid Flow from Containers - Emptying Time", https://www.engineeringtoolbox.com/flow-liquid-water-tank-d_1753.html : 0.1 m sharp-edged aperture, Cd = 0.62 x 0.97 ~ 0.6, A ~ 0.008 m2, 3 m head, 0.037 m3/s; 0.026 at 1.5 m; 0.015 at 0.5 m.

Not found: a published numeric drain-time example I could read. Attempts: Wikipedia (none), Engineering Toolbox (flow only), the Ohio EPA drawdown worksheet (URL returned 404 for me), USBR Water Measurement Manual (not searched for a drain-time example; its orifice Cd was not re-read). So drain time is checked against the exact integral, not a book's printed answer.

Harness: `dev/calc-spike/odt-audit-harness.js` (29 checks), beside the existing `or-harness.js`.

## What the page does

`odt_`: head h measured from the orifice centroid; pond area from the conic model sqrt(A) = sqrt(A0) + (sqrt(A1) - sqrt(A0)) h/h1 (a prism when A1 = A0, a cone with apex at the centroid when A0 = 0, a frustum between); t = integral from h2 to h1 of A dh / (Cd a sqrt(2 g h)) in closed form; refused (all results 0) unless h1 > h2 >= D/2. `or_`: Q = Cd a sqrt(2 g h), h from the centroid when free, from the tailwater surface when the tailwater is above the centroid.

## Results

Run through the page's own `pageCalculator`. Time to 4 significant figures (the page prints seconds with no decimals).

| Case | Reference | Page | Result |
|---|---|---|---|
| Prism 40,000 ft2, 10 to 0.5 ft, 6 in orifice, Cd 0.61, t (s) | 204429.8 (closed form), 204429.9 (RK4) | 204430 | match |
| Apex cone (A0 = 0), 40,000 ft2, 10 to 1 ft | 52494.87 (closed form), 52494.87 (RK4) | 52495 | match |
| Frustum 10,000 to 40,000 ft2, 10 to 0.5 ft | 107659.3 (antiderivative), 107659.3 (RK4) | 107659 | match |
| Pond narrowing upward 40,000 to 10,000 ft2 | 130800.2 (RK4) | 130800 | match |
| Rectangular 12 x 6 in orifice, centroid at 100 ft, 110 to 102 ft | closed form | | match |
| Volumes: prism, cone, frustum (prismoid formula), ending area | closed form | | match |
| US and SI input of the same pond | | time and volume agree to 4 figures | match |
| Orifice, 0.1 m, Cd 0.6, 3 / 1.5 / 0.5 m | 0.037 / 0.026 / 0.015 (published) | 0.036 / 0.026 / 0.015 | within the published rounding (their A = 0.008 against 0.00785); exact Cd a sqrt(2gh) matches to the page's 3 decimals |
| Edge: h2 = h1, h2 below the crown, h2 = 0, h1 = 0, Cd 0 | refuse | all seven results 0, no NaN | match |
| Edge: h2 exactly at the crown (D/2) | accept | accepted | match |

## Differences

None that change a number. The closed form in `js/orifice-drain-time.js` is exact for the conic model (term by term: 2/5 A + 8/15 sqrt(A A0) + 16/15 A0 equals 2a^2 + 4/3 a s + 2/5 s^2 with s = sqrt(A) - a).

Observations, not changed:

| # | Observation | Verdict |
|---|---|---|
| 1 | The derivation page says the integral runs "down to zero"; the calculator refuses an ending head below the orifice crown (D/2) and the head-at-zero case, since the opening would run part full and Cd a sqrt(2gh) no longer holds. | Calculator is the safer side; no change |
| 2 | Cd is not bounded (Cd = 1.5 or larger is accepted). | A typed number is the visitor's own; not changed |
| 3 | The conic model is the only pond shape; a pond with a measured stage-area table is out of scope. | By design |
| 4 | Submerged outlet is `or_` only; `odt_` is a free discharge to a head above the centroid. | By design |

## Not checked

The Cd values themselves (0.61 default against USBR Water Measurement Manual or Brater and King), the `or_` sketch, the status messages, and the translated strings.
