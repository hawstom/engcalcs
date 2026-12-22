# Jordan's Handbook of Gravity-Flow Water Systems: what we can take from it

Source: Thomas D. Jordan, *A Handbook of Gravity-Flow Water Systems for Small Communities*, UNICEF Kathmandu, 1980 (256 pages; PDF in `~/tom-files/`). Read whole by CC on 2026-12-21. A field manual for overseers who design and build hill-village systems: spring or stream, a buried HDPE main, break-pressure tanks, a reservoir if needed, public tapstands at 0.225 L/s each.

## Jordan designs; our pipe tools analyse

He takes the ground (source and tap elevations, distances along the pipe), the flow each tap needs and the head wanted at each tap, and works out per stretch which pipe sizes and how many metres of each. Where no single size burns off the head exactly, two sizes in series, lengths solved by one formula (Appendix C). Four limits checked: pipe pressure class at shut-in (all taps shut) pressure; hydraulic grade line at least 10 m above ground; velocity 0.7 to 3 m/s; 7 to 56 m residual head at every tap. Our Hazen-Williams, Darcy-Weisbach and Branched Pipe Network take a diameter as given. Task 874 (Tom, 2026-12-21: *"Yes, if we can make the UI elegant."*) builds the design mode inside the Branched Pipe Network, placing and naming break-pressure tanks.

## Other findings, and Tom's answers

- **Shut-in pressure check in the Branched Pipe Network**: the excessive-pressure flag compared only flowing pressure with the rating. Tom: *"Yes."* (`fix/bpn-shutin`).
- **Village storage tank size** (running hourly balance from dry-season source flow, 45 L/person/day grown over 15 to 25 years, two hourly patterns: one theoretical, Johnson's observed in Western Nepal; first decide whether a tank is needed at all; check overnight refill). Tom: interested, *"What's the online gap? What's the need?"*
- **Source-flow measuring** (bucket and stopwatch; a 60° V-notch weir cut from board or tin; float method, surface speed × 0.85 × area). We have broad-crested and irregular weirs, no sharp V-notch. Tom: interested, same question.
- **Hydraulic ram**: lifted flow = 2/3 × fall × drive flow ÷ lift, lift to about 100 m, rarely more than a quarter of the source delivered. Check against a current source before building.
- **Air-block check (Appendix B)**: Boyle's law on each air pocket trapped at high points of a hilly line at first filling; says whether a small flow still gets through or an air valve is needed, and where. EPANET assumes full pipes. Needs a ground profile, so it belongs with Task 874. Publishable research.
- **Smaller**: the "frictional diffuser" (a hot-nail hole in an end cap) as an Orifice example; a Jordan-style village example network for the Looped Network (break-pressure tank with float valve, parallel pipes in a deep U, all taps open versus all shut); HDPE sized by outside diameter (20, 32, 50, 63, 90 mm) in 60 and 100 m classes, so a design tool needs an OD-to-ID pipe list per class.
