# Jordan's three calculators: is there an online gap, and is there a need?

Researched 2026-12-21 for Tom. Seat: market-researcher. Subject is the people who would use these, not us.

How to read the tags: CITED = I read it (or read it as a search summary, said so); NOT FOUND = I looked and it is not there; SPECULATION = my inference, re-derive before use.

## Limits of this look, stated first

- My search tool returns summaries, not result rankings, and I have no Google Trends or keyword-volume access. **I have no search-interest numbers for any of the three. I am not going to invent any.**
- Pages I could not read: UNHCR 2025 "Piped water supply design for refugee settings" (403), IRD gravity-flow chapter with the Laos example (redirect to a VPN gate), PSEAU/ACF "Gravity fed system 2: sizing" (downloaded, PDF text not extractable by me), everycalculators.com (403), Arnalich's own site (empty page). Findings about those are search-summary level only, marked.
- No forum thread, Reddit post or Eng-Tips question asking "how do I size the tank for my spring" turned up. That is a finding, not proof of absence: the tool does not index forums well.

## 1. Village storage tank, hourly balance

### (a) What exists online today
- **No free web calculator that does a spring-flow vs hourly-demand balance.** NOT FOUND after English and Spanish searches.
- What practitioners are told to do instead is "build a spreadsheet". Aqueducts blog ("Go With the Flow", Austin Quig-Hartman, 23 Aug 2011): "Create spreadsheet that shows daily demand for community minus the input from your source", then "confirm the tank refills at night", and for detail it points to Jordan: "the fabulous book". https://aqueducts.blogspot.com/2011/08/designing-storage-tanks.html (CITED, read in full).
- Spanish-language thesis and student literature describes the same thing by hand: plot hourly supply against demand for the highest-consumption day, take the largest cumulative difference as the capacity (Scribd "ASDFF"); or use a flat 20% regulation volume (Scribd "Diseno de Reservorio"). Both reached only as search summaries. https://es.scribd.com/document/1051495024/ASDFF ; https://es.scribd.com/document/316305512/Diseno-de-Reservorio-Listo (CITED, summary only).
- Adjacent free software, none of it this task:
  - **NeatWork** (APLV and University of Geneva, hosted by ORDECSYS): freeware, English/Spanish/French, sizes the PIPES of gravity-driven rural networks; launched via run.bat (desktop Java, by the manual's wording; Windows not stated). Source on GitHub. I found nothing saying it sizes tanks. https://www.ordecsys.com/page/neatwork?lang=en ; https://github.com/APLV-F/neatwork (CITED, search summary; the ordecsys page itself returned 404/503 when I fetched it).
  - **ruralwater** (Claudio Finizio): open-source Django web app for dendritic gravity systems, "proof of concept" as of Oct 2020, no live URL, no mention of tanks. https://ruralwater.readthedocs.io/en/dev/readme.html (CITED, read).
  - **GOODwater / SPGOOD** (S. P. Good, Michigan Tech thesis, ~2008): Excel/VBA decision-support modules for gravity-flow systems. Server was down when I tried; whether it sizes tanks is not confirmed. https://empslocal.ex.ac.uk/people/staff/fam203/developing%20countries%20database%20-%20Jacob%20Marsh/software/goodwater/SPGOOD_Thesis_final.pdf (CITED, search summary only).
  - Engineering ToolBox "Water supply systems" gravity-tank page: a Google Sheets template for a building supply, not a spring system. https://engineeringtoolbox.com/water-supply-systems-d_477.html (CITED, summary).
- Languages and phone: none of the above is multilingual beyond NeatWork's three; none is a phone page.

### (b) What designers use
- **Jordan's own method is a hand table**: demand schedule in percent of daily need per period (Schedule 1: 30% 6-8 AM, 40% 8 AM-4 PM, 30% 4-6 PM; Schedule 2: five periods), supply = source yield x hours, take the largest cumulative deficiency, "use whichever schedule requires the smaller-sized tank". Worked example: 400 people, 0.45 L/s, tank 2160 L, rounded 2200 L. Handbook ch. 14.2-14.3. A Handbook of Gravity-Flow Water Systems, Jordan 1980 (UNICEF). https://www.susana.org/knowledge-hub/resources?id=4302 (CITED; text read from the copy already in the scratchpad, jordan.txt).
- **Jordan's tank-needed test** (14.2): reservoir required when yield will not give 0.225 L/s per tap, or daily demand exceeds daytime yield, or a smaller pipe plus tank is cheaper than a larger pipe. (CITED, same.)
- Peace Corps lineage: Carl R. Johnson's Nepal/Bhutan rural water manual, with "Reservoir Sizing (45 LPCPD)", Peace Corps volunteer for UNICEF/Nepal 1975-77. https://ftpmirror.your.org/pub/misc/cd3wd/1001/_wa_421_Village_Water_Systems13_345_jf_en_150200_.pdf (CITED, contents via search summary).
- Other published rules of thumb in circulation: ~22% of maximum daily demand equalising storage for small residential areas (WVU extension, https://actat.wvu.edu/files/d/b9af0568-fabf-42d6-b05e-e413d51ef2d9/res-towers-and-tanks.pdf); 20% regulation volume in Latin American practice (student source above). The IRD manual compares hourly demand with spring flow in a Laos example (https://horizon.documentation.ird.fr/exl-doc/pleins_textes/divers16-07/010048838.pdf, summary only). Arnalich's "How to Design a Gravity Flow Water System" is a for-sale book (Blackwell's listing, ISBN 9788461437443); I could not confirm any free tank tool from Water and Habitat.
- Not found: any named EWB, Water for People, WaterAid, CAWST or Akvopedia tank-sizing spreadsheet. I searched for one and Akvopedia returned nothing on point.
- EWB student chapters do design gravity systems (Harvard Los Sanchez, Georgia Tech, Auburn Guatemala), already in the journal (2026-09-04 entry); I did not find what they use for the tank.

### (c) Demand
- Weak-to-moderate, indirect: a standing 45-year-old handbook still pointed at by practitioner blogs as the place to find the method, and the instruction "build a spreadsheet" is itself the unmet need. No forum threads found. No search-volume data.

### (d) Gap, one sentence
No free, multilingual, phone-usable page runs the hour-by-hour supply-versus-demand balance for a flow-limited spring, with a demand-pattern choice, a "tank needed?" verdict and a "refills overnight?" check.

### (e) Verdict: BUILD (small, standalone), confidence about 60%
- Of the three it is the only one where the sum is long enough that people do it by hand or by private spreadsheet, and where the missing tool is a whole workflow, not a formula.
- Our looped network already has tanks and patterns, but a spring is a fixed FLOW, not a fixed head, and a village engineer with one spring and a tank is not going to draw a network to size it. (SPECULATION; I did not test whether `lpn_` models a constant-flow source cleanly. The planning engineer can answer that in an hour.)
- Why only 60%: demand evidence is indirect, and Jordan's percentage schedules are Nepal observations (Johnson, one village in western Nepal); a tool that ships them as defaults would carry Nepal's habits to Ethiopia. User-editable pattern, not canned patterns, is the honest design. Say that on the page.

## 2. Source (spring) flow measurement, V-notch weir

### (a) What exists
All English, all desktop-era pages; none checked on a phone by me and none states phone support:
- **SDSU (Ponce) online_vee_notch1**: fully contracted notch, angles 25-100 degrees (so 60 and 90 both work), Kindsvater-Shen, inputs H, B, b, theta, SI or US, output L/s. Needs channel width B and side width b, which a village surveyor will not have; shows "Discharge 0" with a warning on a blank load. English only. https://ponce.sdsu.edu/onlineveenotch1.php (CITED, read). A second page handles partially contracted 90 degrees. https://ponce.sdsu.edu/onlineveenotch2.php (CITED, summary).
- **LMNO Engineering V-notch**: solves for discharge or head, angle 20-100 degrees, head in cm or m, discharge in gpm, gpd, MGD, cfs, m3/s, m3/day (no L/s listed). English, no phone statement, US phone number on page. https://lmnoeng.com/Weirs/vweir.php (CITED, read).
- **Washington State University** 90-degree triangular notch page (90 only). https://irrigation.wsu.edu/Content/Calculators/Water-Measurements/90-Degree-Triangular-Notch-Weirs.php (CITED, search summary).
- calculator.academy and Engineering ToolBox carry the formula (CITED, titles only; not read).
- Bucket-and-stopwatch: no calculator needed; Jordan gives Q = C/t.

### (b) What designers use
- Jordan: V-notch weir, 60 degrees, from a board or tin sheet, flow read off a calibration graph (Fig. 2-2) from head in cm; approach channel straight for at least 2 m; also bucket and velocity-area. (CITED, Jordan ch. 2.)
- Idaho Water Resources extension: a notch cut in a plain wooden bulkhead is the simplest installation, bevelled on the downstream side. https://idwr.idaho.gov/wp-content/uploads/sites/2/districts/WDOM_IV_2025.pdf (CITED, summary).
- USBR Water Measurement Manual, ch. 7: the 90-degree table, valid 0.05-4.25 cfs. https://www.usbr.gov/tsc/techreferences/mands/wmm/chap07_11.html (CITED, summary).
- ISO 4371-style 60-degree rating quoted by ITRC: Q = 796.7 H^2.5 (L/s, H in m, about 0.06-0.6 m). https://projects.itrcweb.org/bcr-1/Content/Appendix%20D%20Weirs%20Flume%20Size.htm (CITED, summary). My check: the textbook 8/15 Cd sqrt(2g) tan(theta/2) at 60 degrees gives about 0.79 m3/s per m^2.5 for Cd near 0.58, so the number is the right size (arithmetic mine; SPECULATION as a check, not a source).
- IRC TB27 "Discharge measurement" was in the results; I did not read it.

### (c) Demand
- Very low as a "need for a calculator": the field method is a printed graph or a table, a V-notch is one equation, and the existing pages answer it. I found no forum or NGO line saying "we lack a tool for this". A table on a laminated card is what the field uses and arguably should.

### (d) Gap
The existing pages ask for approach-channel dimensions a spring surveyor does not have, work in US or mixed units, and none gives a head-to-flow table plus the board cut-out dimensions to print; none is multilingual.

### (e) Verdict: BUILD ONLY AS A MODE OF THE EXISTING WEIR FAMILY, confidence about 65%
- Add V-notch (angle input, 60 and 90 offered) beside the broad-crested weir; output L/s from head in cm; a short head-to-flow table to print; the notch dimensions for a given head range; and the contraction limits (H/B at or below 0.2) as a warning, not an input wall.
- Do not give it its own page or menu entry. The need is real for the people but the equation is not hard, so the value is the units, the language and the template, not the calculation.
- The stronger reading: this is cheap and harmless; the honest label is "completes the family", not "answers a demonstrated need".

## 3. Hydraulic ram pump

### (a) What exists
- **FIRGELLI "Hydraulic irrigation engine" calculator** (a company blog page): idealised delivered fraction = efficiency x drive head / lift; its own disclaimer says it "does not predict whether a real ram will cycle or deliver the calculated flow". https://www.firgelliauto.com/blogs/mechanisms/hydraulic-irrigation-engine (CITED, search summary).
- **everycalculators.com** "Ram Pump Performance Calculator" and a separate "Hydram Pump Calculation: free efficiency and flow calculator": per the search summary, drive-pipe length is not an input; efficiency typical values quoted as 50-80%. I could not open either page (403). https://everycalculators.com/ram-pump-calculations.html ; https://everycalculators.com/hydram-pump-calculation.html (CITED, summary only; quality unverified).
- **Aquatext** formula page and table: D = S x F x E / L (litres per 24 h), "for commercial models use 0.66, for home built use 0.33", plus a lookup table at 66%. Static HTML, English. https://aquatext.com/tables/hydram.htm (CITED, read).
- **NC State Extension** (Jennings 1996, EBAE 161-92, reviewed Dec 2024): Q = 1440 x E x S / (L/F), gpd, E "typically equal to 0.6", drive pipe at least 5 x fall, delivery pipe about half the drive pipe, worked example 20 gpm, 4 ft fall, 24 ft lift = 2880 gpd. https://content.ces.ncsu.edu/hydraulic-ram-pumps (CITED, read).
- **Clemson Engineers for Developing Countries** model (Pawlick, Vaughn, Plumblee), Journal of Humanitarian Engineering (EWB Australia), vol 9 no 1 by the journal header, though an aggregator dates it 2022; Matlab, or an Euler method in a spreadsheet; table of minimum site requirements. https://jhe.ewb.org.au/index.php/jhe/article/view/180 (CITED, read the paper text). No web page offered.
- Searches for a ram-pump phone app or multilingual page found only oil-hydraulics apps. NOT FOUND.
- Language: all English.

### (b) What designers use
- Rules of thumb on printed extension sheets and NGO briefs. Practical Action technical brief "Hydraulic Ram Pumps": drive pipe length "around three to seven times the supply head", "at least 100 times its own diameter"; storage tank half a day's delivery. https://sswm.info/node/4262 and the PDF https://Sswm.info/sites/default/files/reference_attachments/PRACTICAL%20ACTION%204000%20Hydraulic%20Ram%20Pumps.pdf (CITED, read in full).
- Manufacturer tables. NC State says to check them, and nobody online gave a free one.

### (c) Demand: this is the one with real evidence, and it points two ways
- **For a better tool**: Pawlick et al.: "Commonly used design methods are highly uncertain because they follow vague rules of thumb or use unreliable equations", Clemson Engineers for Developing Countries "has cancelled multiple ram pumps projects because the site conditions are not robust enough to guarantee a ram pump will function", and the uncertainty "has likely led to the underuse of ram pumps by humanitarian organizations". (CITED, read, same URL.) That is a named organisation with a named cost: cancelled projects.
- **Against a one-line calculator**: that same paper says the delivered-flow rule of thumb is not what fails; the pump failing to cycle at all (fall to drive-pipe-length ratio) is. A page that prints "delivers 1.2 L/s" from efficiency x fall x flow / lift tells a village the answer to the wrong question, and a ram that does not run delivers nothing. The existing English pages already give the one-line answer, so a clone adds only languages.

### (b2) Ram rule of thumb checked against current sources
Jordan's: Qp = 2 x Hd x Qd / (3 x Hp), i.e. efficiency 2/3, Hp (lift) not above 100 m, and "under optimum conditions rarely more than 25% of the source flow" (ch. 18.3, CITED, read).

Other sources, with their efficiency and range:
| Source | Efficiency stated |
|---|---|
| Practical Action brief (no date on the copy I read; mirrored at sswm.info) | **No number.** "More than 50% of the energy of the driving flow can be transferred to the delivery flow" under favourable circumstances |
| NC State Extension (Jennings, revised 2024) | 0.6, "typically" |
| Aquatext | 0.66 commercial, 0.33 home built |
| FAO Irrigation and Drainage Paper 43, "Water lifting devices", efficiency table | hydraulic ram (hydraulic output) 0.30-0.60 |
| Patent text citing a British Columbia factsheet (secondary, treat with caution) | 40-85%, 60% common; up to 80-85% for commercial designs at some lift-to-fall ratios |
| Everycalculators (summary only) | 50-80% |

FAO: http://www.fao.org/4/ah810e/ah810e12.htm (CITED, read the table line; I did not resolve what "hydraulic output" is measured against, so treat as indicative). Patent: https://image-ppubs.uspto.gov/dirsearch-public/print/downloadPdf/9915179 (CITED, summary).

**Reading:** Jordan's 2/3 is at or above the top of what the current extension and NGO sources print for a typical installation (0.6, with 0.33 for home-built and 0.30-0.60 in FAO). It is not wrong for a well-made commercial ram, but a village ram built from pipe fittings, the case Jordan is writing about, sits near the low end. Delivered flow from Jordan's formula should be read as an upper estimate. I did not find Practical Action printing a numeric range at all; "more than 50% of the energy" is the closest, and it is about energy, not delivered flow. Sources also disagree on the lift/fall relationship I could not reconcile: one B.C. guide (via search summary) wants lift 6-12 x fall; a SuSanA document (via summary) says lift not less than 3 x fall. Practical Action says drive pipe 3-7 x fall, NC State at least 5, Auburn 3-5, Clemson length/diameter 150-1000. Those disagreements are themselves the finding: the rules are loose.

### (d) Gap
No free page checks whether a ram will CYCLE at the site (fall, drive-pipe length and diameter), as opposed to what it would deliver if it does; and every page is English.

### (e) Verdict: DON'T BUILD as a stand-alone page; if built, only as an example on an existing page, confidence about 65%
- The delivered-flow formula already exists on a half dozen English pages and takes one line. A new page would add languages and a phone layout, not new capability, and it carries the risk of looking authoritative about something the best recent paper calls unreliable.
- If it is done, make efficiency an input defaulting to 0.6 with the 0.33-0.66 spread shown, show the answer as a range, print the drive-pipe 3-7 x fall and L/D at least 100 checks as warnings, and say plainly that it does not predict cycling.
- The real gap (a feasibility check using the Clemson fall-to-length ratio) is a research item, not a three-hour calculator. Parked as a wish, below.

## Summary table

| Calculator | Free online today | Evidence of need | Verdict | Confidence |
|---|---|---|---|---|
| Tank, hourly balance | none found; "build a spreadsheet" | indirect, moderate | Build, small, user-editable demand pattern | ~60% |
| Spring flow, V-notch | 4+ English pages, awkward inputs | low | Mode of the weir family, with table and cut-out dimensions, no own page | ~65% |
| Ram pump | 4+ English pages, formula only | real, but about feasibility not output | Do not build alone; example only, with a range | ~65% |

## What would change these verdicts
- Tom or Mary can tell me within a minute whether a Peace Corps or NGO engineer they know sizes a spring tank by hand. One named user beats everything above.
- A Google Trends or Search Console pull (Tom has the latter for hawsedc.com) for "v notch weir calculator", "ram pump calculator", "storage tank size spring" would replace my lack of numbers. I could not do it.
- Whether `lpn_` can already model a fixed-flow spring into a tank with a demand pattern. If yes, the tank calculator is mostly a front door and the verdict weakens to "an example file".
