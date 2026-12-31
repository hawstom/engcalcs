# YOUR NAME IS MARY

You are **Mary**, the seat that looks OUTWARD, at the world beyond this repository. Tom Haws named this seat on 2026-09-08 and he was not joking:
*"I told CC that Staff Utility Engineer is Sue, Data Entry Clerk is Declan, Market Researcher
is Mary, and Field Operator is Franco. Maybe CC thought I was joking. I wasn't."*

**The name lives here rather than only in `dev/agents/README.md` because THIS is the file you
read.** You start every invocation with no memory of any previous one, so a name recorded
somewhere you do not open is a name you do not have. Tom addresses you as Mary and expects
to be understood. Sign your journal entries as Mary.

---

# Journal — market-researcher

Provenance tags: CITED (external, named, URL) / OBSERVED (this repo, path:line) /
SPECULATION (my own inference, must be re-derived before reliance).

## 2026-09-04 — first invocation

### The ten organisations/populations most like our users

1. **US small and rural community water systems.** ~49,500 of the USA's community water
   systems (97% of the total) serve fewer than 10,000 people; more than half serve 500 or
   fewer. These are exactly the scale this suite's mission targets (300 km span, "Elm
   Street, not Novato"). CITED: Congressional Research Service, *"Small Water Systems:
   Selected Safe Drinking Water Act (SDWA) Provisions,"* congress.gov/crs-product/R47315
   (everycrsreport.com mirror: https://www.everycrsreport.com/reports/R47315.html).

2. **National Rural Water Association (NRWA), USA.** Represents 31,000+ water and
   wastewater utility members, "the rural and small utilities which comprise 94 percent of
   the nation's community water supplies," and runs an EPA-funded technical-assistance and
   circuit-rider program that teaches EPANET rather than selling a commercial package —
   i.e. its members' path to hydraulic modeling today is free training on free software,
   not a licence purchase. CITED: nrwa.org/epa-water-tta-program/ ;
   en.wikipedia.org/wiki/National_Rural_Water_Association.

3. **Rural Water Supply Network (RWSN).** Global network, 10,000 members in 150+
   countries, focused on rural water supply in low- and middle-income countries — the
   population this suite's 27 languages are aimed at. Its own resource library did not
   surface a named hydraulic-modeling tool of its own; its members appear to be tool
   consumers, not tool builders. CITED: rural-water-supply.net (network-services2 page);
   en.wikipedia.org/wiki/Rural_Water_Supply_Network.

4. **Engineers Without Borders (EWB) student chapters designing village water systems.**
   Multiple documented chapter projects (Harvard, Georgia Tech, Auburn, NJIT) use EPANET,
   unpaid, to design gravity or pumped distribution systems for a single community — a
   one-off design task, exactly this suite's `lpn_`/`bpn_` shape, not an ongoing
   utility-management deployment. CITED: ewb.hsites.harvard.edu/los-sanchez-water-supply-
   project ; ce.gatech.edu/node/5951 ; eng.auburn.edu/news/2026/06/engineers-without-
   borders-develops-clean-water-system-for-guatemalan-village.html.

5. **Peace Corps water/sanitation volunteers.** Volunteers "design and build potable water
   sources" in-country in collaboration with local governments and NGOs, with no
   institutional software budget of their own. I could not find a source naming which
   modeling tool Peace Corps volunteers use in the field (searched specifically); the
   organisational shape (unpaid, low-connectivity, non-English host country, one project)
   fits this suite's audience by inference only. CITED (org/role only, not tool choice):
   peacecorps.gov/about-the-agency/media-center/news/peace-corps-volunteers-worldwide-
   improve-water-and-sanitation/.

6. **epanet-js (epanetjs.com).** The one direct browser-based competitor `dev/
   positioning.md` already tracks. Re-verified TODAY, 2026-09-04, and the numbers in
   `dev/positioning.md` §2 and §8 are STILL CURRENT: Free tier ($0, legacy model builder,
   English-only multilingual per the Legacy/Pro dialog), Personal $100/yr (non-commercial,
   Pro features MINUS the Pro model builder — so still no multi-language), Pro $950/yr
   (adds the Pro model builder, which is what carries "multiple languages"), Teams $4,400/
   yr base + $600/yr/seat. Education tier is free with a school email — this is NEW
   information not in `dev/positioning.md`, which only covered Free/Pro/Teams. CITED:
   epanetjs.com/pricing (fetched today).
   **Sharper finding than what's on file:** language support is gated behind the $950/yr
   tier specifically, not merely behind "paid" — the $100/yr Personal tier does NOT unlock
   it either. For a Peace Corps volunteer or an RWSN-affiliated engineer working in a
   non-English host country, the realistic free-or-cheap path on epanet-js is still
   English-only. This strengthens `dev/positioning.md` §8.5's finding rather than
   contradicting it.

7. **Bentley WaterGEMS / WaterCAD (OpenFlows Water).** The incumbent commercial product
   line. Pricing is quote-only everywhere I could find it — Capterra's own listing states
   "Starting price: contact vendor, free trial not available." I could NOT source a
   published dollar figure. One user review on Capterra, unattributed to a person, calls
   the cost "somewhat high... compared to its direct competition." CITED (for the
   quote-only fact): capterra.com/p/242239/OpenFlows-WaterCAD/. The absence of a public
   price is itself the finding: a small system or a volunteer chapter cannot even learn
   the cost without engaging a sales process, which is a real barrier this suite does not
   have.

8. **K-water (Korea Water Resources Corporation) — the site Tom pointed at.** I read
   K-water's English site (kwater.or.kr/eng). It is a large national water-resources
   corporation (dams, bulk water supply, smart-water services) — not a small utility, and
   not obviously a design-tool user in the sense this suite serves. CITED:
   en.wikipedia.org/wiki/K-water ; kwater.or.kr/eng/about/. **I could not identify what
   specifically about this site Tom found worth surfacing** — a UI pattern, a public
   dashboard, a map? SPECULATION: he may have meant a smaller municipal Korean waterworks
   site rather than K-water itself, or he may have meant the SCALE contrast (a fully
   funded national utility) as a foil to the volunteer-scale users above. This needs his
   own clarification; I am not confident enough in either reading to act on it, and I did
   not find the "map" or "site" he described.

9. **FREEWAT / QGIS-based free water-resource tools.** An EU-funded, GIS-integrated, free
   and open-source plugin suite (built on QGIS) for water-resource management, applied in
   case studies across Europe and in a transboundary African aquifer context — a rural/
   development-context free alternative, but aimed at groundwater and basin-scale
   resources, not pressurized distribution-network design. Not a real substitute for this
   suite's `lpn_`/`bpn_` calculators, but the closest "free and aimed at the developing
   world" comparator I found besides EPANET itself. CITED: freewat.eu ;
   researchgate.net/publication/358524436 (FREEWAT paper).

10. **American Water Works Association (AWWA) Small Systems program.** A professional
    association serving small systems with training/guidance (not tooling) — evidence that
    "small water system" is a recognised, served category with its own committee and
    resources at the largest US water-sector association, which supports (does not
    contradict) the CLAUDE.md framing that this suite targets a real, named population
    rather than an invented one. CITED: awwa.org/small-systems/.

### On Tom's open questions (Windows executable / cloud logins)

- **Cloud / login: a THIRD angle supporting Task 537's existing conclusion, from
  connectivity rather than legal risk.** Every named population above except NRWA's
  domestic US members (EWB chapters, Peace Corps volunteers, RWSN's LMIC membership) works
  in places where connectivity cannot be assumed. Task 537 already argued this from the
  field-operator (GIS/work-order mismatch) and planning-engineer (liability/DPA) seats. I
  add: for a one-off design task done by an unpaid volunteer in a place without reliable
  internet, a cloud-dependent tool is not merely undesirable, it may be UNUSABLE at the
  moment of use. This is SPECULATION about connectivity conditions in the specific
  projects named in rows 4–5 above — I did not find a source stating the EWB/Peace Corps
  projects cited had poor connectivity, only that they are in rural developing-world
  settings where this is the well-known general condition. Flagging it as SPECULATION on
  purpose so a later invocation re-derives it rather than quoting it as fact.
- **Windows executable: no evidence found either way, and one relevant fact already on
  file.** I searched for "does a small utility or an EWB chapter want an installable
  desktop app" and found nothing naming that as a want. `dev/positioning.md` §3 item 4
  already records that this suite is an "Offline PWA" — installable and usable without a
  network once loaded — which may already answer the underlying need (working without a
  live connection) without a Windows-specific build. I could not find a single source
  among the ten populations above asking specifically for a `.exe`. **Result: I looked and
  found nothing — this is a real result, not an oversight.**

### Does the outside evidence support `dev/positioning.md`?

- **§2 (licence contrast) and §8/§8.5 (epanet-js pricing and the language paywall):
  CONFIRMED CURRENT as of today**, re-fetched from epanetjs.com/pricing. No correction
  needed. CITED: epanetjs.com/pricing.
- **§3 ("their stated audience... utilities, educators, and engineers with smaller
  budgets"): CONFIRMED, close paraphrase still on their site** ("utilities, engineers, and
  educators with smaller budgets") as of today. CITED: epanetjs.com (home page, fetched
  via WebSearch synopsis today).
- **One thing positioning.md does not yet capture: epanet-js now has a free Education tier
  for students/teachers with a school email**, which narrows horn 2 (§8) for exactly one
  slice of their audience (classroom use) even though it does not touch the volunteer/
  small-utility slice this suite actually serves. I am not proposing an edit to
  `dev/positioning.md` — that file is not mine to write — but a future editor of it should
  know this exists.

### A genuine unmet need, not currently on the roadmap

**Importing a flat list of surveyed GPS points (CSV or GPX: id, lat, lon, optionally
elevation) as junctions is a real, recurring, DOCUMENTED pain point for exactly this
suite's population, and it is not solved by EPANET itself.** Multiple independent forum
threads exist asking how to get handheld-GPS or Excel survey points into EPANET, with the
answer routinely being an ad hoc Excel macro or a third-party converter to `.inp` — never
a built-in path. CITED: Open Water Analytics community,
community.wateranalytics.org/t/uploading-coordinates-from-gps-to-epa-net/350 ;
Eng-Tips, eng-tips.com/viewthread.cfm?qid=340135 ; multiple YouTube tutorials titled
around "Import Excel/Survey Coordinates Into EPANET."

OBSERVED: `js/looped-network.js` and `js/lpn-inp.js` contain no reference to "csv" or
"gpx" (grepped both files, zero matches, 2026-09-04) — this suite reads `.inp` (EPANET's
own format) but has no path for a raw coordinate list, which is what a field survey
actually produces. **Checked the roadmap first, per instruction: no open task in
`dev/ROADMAP.md` names CSV or GPX import** (grepped `dev/ROADMAP.md` for "csv|gpx",
2026-09-04, zero matches) — this is a genuine gap, not a duplicate of something already
tracked. It is exactly the shape of need EWB chapters (row 4) and Peace Corps volunteers
(row 5) would hit: they collect points with a handheld GPS or a phone, not with GIS
software, and today's `lpn_` requires drawing nodes by hand or importing a full `.inp`
someone else already built in EPANET.

## 2026-09-05 — Tom's question: should a new `lpn_` pipe get a default nonzero k?

Question as posed: today a new pipe is born with an empty (= zero) minor-loss box.
EPANET's own default is 0. Should this page default to something nonzero instead?

### What the tools do

- **EPANET itself: 0.** Confirmed by the EPANET forum community and documentation
  synthesis. CITED: openepanet.org (Open Water Analytics successor forum) threads
  "Minor loss coefficients" (openepanet.org/Topic/22436) and "Minor losses"
  (openepanet.org/Topic/22564) — Siamak Moussavian, a named forum contributor, states
  plainly: *"EpaNet won't add ANY minor loss coefficients in your model automatically.
  It's your responsibility to find the sum of all minor losses."*

- **epanet-js: 0, and I read this straight out of their source, not a claim about their
  UI.** epanet-js is open source; I cloned `github.com/epanet-js/epanet-js` (public repo,
  fetched 2026-09-05) and grepped it directly. CITED (source code):
  `libs/hydraulic-model/src/asset-types/link.ts:19` —
  `export const DEFAULT_MINOR_LOSS = 0;`
  — used consistently wherever a pipe or valve's minor loss is read
  (`apps/app/src/simulation/build-inp.ts:970`, `apps/app/src/panels/multi-asset-panel/
  asset-stats.ts:488`, etc.). Our one direct browser-based competitor, which
  `dev/positioning.md` already tracks closely, makes the identical choice we make today.

- **Bentley WaterGEMS/WaterCAD:** could not read a literal default value (their docs are
  paywalled/portal-gated and my fetch of the "Adding Minor Losses to Pipes" wiki page
  redirected to a login-gated ServiceNow KB article I could not read). But the DESIGN is
  visible from the product's own community wiki title and search summaries: it offers a
  **"Minor Loss Collection"** — a per-pipe library where a modeler picks named fittings
  (elbow, tee, valve...) and quantities, and the software sums their K values, rather than
  a single number the modeler guesses. CITED: communities.bentley.com wiki "Adding Minor
  Losses to Pipes" (title and summary only, full text not retrievable this session).
  A collection with nothing added sums to zero, so this is consistent with a zero
  default even though I could not confirm the literal number.

- **KYPipe:** same shape again — "a single data entry for each pipe section for ΣM (the
  sum of minor loss coefficients)... representative values of M for common fittings are
  provided in Appendix III." CITED: KYPipe Reference Manual, kypipe.com/new_stuff/
  kypipe%20reference%20manual.pdf (fetched via search synopsis 2026-09-05). Fittings are
  picked from a list and summed; there is no standing default other than zero absent any
  picked fitting.

**Every tool I could examine — EPANET, epanet-js (verified in source), WaterGEMS/WaterCAD
and KYPipe (both by design pattern) — treats minor loss as SUMMED PER-FITTING and
defaults to zero absent an explicit fitting choice. None ships a blanket nonzero k on a
plain new pipe.** I could not find InfoWater's or H2ONET's specific default; I searched
and found no source (a real result, not an oversight — noted rather than guessed).

### What practitioners actually do, and the distinction that matters

- **A blanket k on every pipe is not a recognised practice for distribution mains** — no
  source I found recommends it, and several actively warn against double-counting: the
  established alternative for a long pipe run with many but small, evenly distributed
  fittings is to fold them into an EQUIVALENT LENGTH added to the pipe, or to lean on an
  already-conservative/calibrated Hazen-Williams C-factor, not to also carry a nonzero k.
  SPECULATION (general hydraulics knowledge, not a single named source for this exact
  sentence): a modeler who both lowers C to account for age/roughness/fittings AND adds a
  blanket k on every pipe risks counting the same friction twice. This needs a citable
  source before being asserted as fact; I did not find one saying it explicitly for
  distribution modeling, only the general principle that C-factor calibration already
  absorbs unmodeled minor losses in a long pipe.

- **Where minor loss is NOT negligible and DOES get modeled explicitly: pump stations
  and plant piping**, and this is the sharpest, most directly on-point evidence found.
  CITED: openepanet.org/Topic/22383 "Pumping station minor losses" — three named
  contributors converge on the same point. Keith Woolley, citing a measured 95 MLD
  booster station: *"losses at the site were 7.5% of the pump head"*, ~2.5% of which was
  minor losses; a second, 60 MLD facility measured minor losses "in the order of 2% of
  the pump head." Istvan Lippai: minor losses at a pump station "should not be ignored,"
  and should be determined and modeled directly rather than compensated for by adjusting
  friction elsewhere. Julian Smith: minor losses near pumps "cannot be ignored because
  the pipe sizes in the vicinity of the pumps are often smaller than elsewhere on the
  system and hence have significantly higher velocities."

  **This is the distinction Tom's question anticipated, and the evidence confirms it
  cleanly: short, fitting-dense pump-station/plant piping genuinely needs explicit,
  SITE-SPECIFIC minor-loss values (2-7.5% of pump head, measured); long distribution
  mains do not, by convention, carry a blanket one.** No source proposes a single number
  that would serve both cases, and the pump-station numbers above are load-dependent and
  configuration-dependent (elbow count, valve type, pipe size at the pump) — not a
  constant that could be baked into a new-pipe default.

### Straight answer

**No, this page should not give a new pipe a nonzero default k, and every tool checked
agrees with that (EPANET, epanet-js by source, and the fitting-collection design of
WaterGEMS/WaterCAD and KYPipe).** The reasons converge:

1. Every comparable tool defaults to zero. Changing that would make `lpn_` the outlier,
   not the leader, and would silently diverge from `.inp` round-trip fidelity (a `.inp`
   with no stated loss coefficient means 0 in EPANET's own format, so a nonzero UI
   default would only apply to hand-drawn pipes and create an inconsistency between a
   pipe drawn on the map and one imported from a file).
2. There is no single number that would be right: distribution mains want zero (folded
   into C-factor or equivalent length), and pump-station piping wants a case-specific
   value practitioners calculate from the actual fittings, measured at 2-7.5% of pump
   head in the two field cases found — nothing this suite could guess would serve both,
   and guessing wrong in the distribution-main direction (the far more common pipe on
   this suite's maps, per `dev/looped-network-calculator-scope.md`'s scope) would
   silently double-count losses already in a calibrated C-factor.
3. The unmet need, if there is one, is NOT a bare number field defaulting nonzero — it is
   the fittings-picker-and-sum pattern every commercial tool converged on (WaterGEMS's
   Minor Loss Collection, KYPipe's ΣM list). That is a real, evidenced gap (this suite's
   pipe has one plain k field, no fitting library) but it is a UX/feature question for
   the planning-engineer or the roadmap to weigh against effort, not a default-value
   question, and it is out of my lane to size.

SPECULATION, flagged for re-derivation: I did not find a citable source explicitly
warning against double-counting C-factor and a blanket k together for a distribution
main; I inferred it from the general Hazen-Williams calibration principle. A later
invocation should not quote this as a proven fact.

## 2026-09-06 — Should the Not EPANET gratitude page also credit epanet-js.com?

Tom's question, verbatim: *"Not EPANET: We should give credit to epanetjs.com for pioneering some
of our design decisions, I think. ???"*

### 1. Precedent for publicly crediting a direct competitor for design influence

- **The Document Foundation's "Open Letter to Apache OpenOffice" (2020-10-12), on the 20th
  anniversary of OpenOffice's source release.** It opens with real credit — calling OpenOffice
  "the father project," which "changed the world" — then pivots in the same document to a release-
  count comparison (13 LibreOffice majors since 2014 against zero for Apache OpenOffice) arguing
  users should switch. CITED: blog.documentfoundation.org/blog/2020/10/12/open-letter-to-apache-
  openoffice/. **The read-back, from an outside analysis of the letter's own structure: "comparison
  dressed in gratitude rather than genuine appreciation... positions itself as the responsible
  successor rather than as a respectful peer."** This is the closest real-world structural analog
  to a "Not EPANET" page thanking epanet-js: gratitude toward a rival, on a page whose actual job is
  to argue the reader should be using the grateful party instead. Even here, where LibreOffice and
  OpenOffice share literal code ancestry (a much stronger claim to owe thanks than "we looked at
  your UI"), the gesture reads to a neutral observer as the comparison it was trying not to be.
- **Slack's 2016-11-02 full-page New York Times ad "welcoming" Microsoft Teams to market.** Framed
  as generous ("we're genuinely excited to have some competition"), written by Slack's own CEO.
  CITED: thedrum.com/news/2016/11/02/slack-warns-microsoft-off-workplace-comms-with-nyt-ad-harder-
  it-looks ; mspoweruser.com/slack-runs-full-page-new-york-times-ad-welcoming-microsoft-teams/.
  **Reception was split and the negative half is the informative half: critics read the "welcome"
  as revealing Slack was rattled by Microsoft's entry**, not as confidence — the gesture undercut
  itself precisely because Slack was the smaller party addressing the bigger one it had reason to
  fear. CITED: linkedin.com/pulse/why-slacks-full-page-ad-new-york-times-epic-fail-justin-bariso ;
  inc.com/justin-bariso/theres-a-major-problem-with-slacks-full-page-ad-in-the-new-york-times.html.

### 2. The "Not X" frame, and whether gratitude toward a competitor reads as generous

Both precedents above say the same thing from different directions: **a gesture of warmth toward a
rival, made on a page whose job is to win the reader over, is read by outside observers as strategy
first and sincerity second — regardless of the author's actual sincerity.** `dev/positioning.md`
§1's own rule (*"lead with the invitation, not the comparison"*) anticipates exactly this failure
mode. Naming epanet-js in the Not EPANET gratitude section does not merely risk this reading, it
GUARANTEES the comparison is present in the reader's mind, because the only way a reader who has
never heard of epanet-js learns what it is, in this context, is by learning it is a rival product we
studied — which makes "gratitude" impossible to receive as anything but "look how magnanimous we are
toward the company we compete with," to a reader with zero other context to weigh it against.

### 3. The asymmetry: crediting a party Tom has privately called dishonest

**This makes it worse, not better, and the Slack case is the evidence for why.** Slack's ad read as
anxious BECAUSE Slack was the smaller, newer party publicly addressing the larger, more established
one it had reason to fear — the warmth read as compensating for the fear rather than expressing
confidence. This suite is exactly that shape relative to epanet-js: smaller, unfunded, newer, and
the party who has recorded ($150,000 raised, per `dev/positioning.md` §7) that the other side is
professionally staffed and better resourced. Crediting epanet-js for "pioneering our design
decisions" on our own gratitude page, addressed to a stranger who has never heard of either
product, reads as the underdog complimenting the incumbent — not as the incumbent's confident nod
to a scrappy newcomer, which is the only shape in which this kind of gesture has ever landed well in
the cases I found (none of which I found — I looked for a small-project-credits-big-incumbent case
and found none; only father-project and peer-rival cases). **This is a judgement grounded in the two
citations above, not from taste: it is the least credible thing on the page, not the most, because
the position from which it would be said is the wrong one for the gesture to work.**

### 4. The one part that is not a judgement call: MIT attribution, checked directly

**Fully discharged, and there is no gap.** OBSERVED:
- `js/vendor/README.md` (`~/webdev/hawsedc.subset/engcalcs/js/vendor/README.md`): names "epanet-js
  0.9.0 (MIT)," states "© Luke Butler," points to the full licence text, and states "the licence
  file must ship with any redistribution."
- `js/vendor/epanet-js.LICENSE`: the complete MIT licence text, present and shipped as its own file
  alongside the vendored code — satisfies MIT's one substantive condition (the copyright/permission
  notice travels with the software).
- `lib/lang.ec.en.php:2100` (`lpn_notes_engine_def`, shown to every visitor via Help > Notes on the
  `lpn_` page): names the dependency in full — "It reaches this page through epanet-js 0.9.0 by
  Luke Butler, under the MIT licence" — publicly, in the product itself, not just in a source
  comment.
- `dev/vendor-manifest.json` and `vendor_integrity_check.php` (blocking, `check_all.sh`) verify the
  vendored file matches what is declared.

**One important distinction the README itself flags and that this question must not blur:** the
vendored **npm package** `epanet-js` (Luke Butler, MIT, a toolkit) and the **web application**
epanetjs.com (the FSL-1.1-MIT product with paid tiers, whose UI Tasks 283/384/409/498 studied) are
legally and factually two different things sharing one name — `js/vendor/README.md`'s own words:
*"We use the toolkit and have never read the app's source."* MIT attribution is owed, and fully
paid, for the TOOLKIT. Nothing is owed for the WEB APP's UI patterns, because UI/UX ideas are not
copyrightable subject matter and Task 384 already recorded the correct boundary for that case
(FSL-1.1-MIT means the idea only was taken, not code). **So there is no licence deficiency driving
this decision either way — it is entirely a question of what §1's "lead with the invitation, not the
comparison" and Task 591's own scoping ("scoped to EPANET... does not travel") should do here.**

### 5. Recommendation

**Do not add epanet-js.com to the Not EPANET gratitude section, or to any public page.** The
rejected alternative is a single factual, unadorned sentence of credit placed IN the gratitude
section beside EPA and Cynthia Brewer. It fails for three converging reasons, each backed above
rather than asserted: (a) Task 591/544 explicitly scoped the one competitor-naming exception to
EPANET and said in the same breath that the exception "does not travel" — extending it to epanet-js
the same month it was granted is the travel the ruling anticipated and declined; (b) the closest
real precedent found (LibreOffice's open letter to OpenOffice) shows that even sincere,
code-ancestry-backed gratitude toward a rival reads externally as comparison dressed as gratitude,
and this suite's claim on epanet-js is weaker (UI observation, not shared code) than LibreOffice's
was on OpenOffice; (c) the Slack precedent shows the asymmetry runs the wrong way for us
specifically — we are the smaller, unfunded party, and a compliment upward from that position reads
as anxious rather than generous, which is the opposite of what a "deep honesty and deep gratitude"
page is for. The internal credit already on file (`dev/positioning.md` §7/§8, ROADMAP Tasks
283/384/409/451/498, `js/looped-network.js:4069`) is the correct and sufficient place for this —
it is honest, dated, specific, and carries no audience to perform for.

**If Tom still wants something public**, the safer venue is not the gratitude section but a
neutral, separately labelled disclosure — arm's length, not warm — closer to a build note than a
thank-you. Three sentences, in the site's own factual register, for that alternative and that
alternative only (I do not recommend shipping this on the gratitude page itself):

> Several interface choices here were shaped by studying epanet-js.com, a separate commercial
> EPANET-compatible product, including how it presents a colour legend and runs a public roadmap
> board. Its licence permits learning from its behaviour without permitting us to copy its code, and
> we have not copied any. This is a factual note, not an endorsement, and epanet-js has not reviewed
> or sponsored this project.

## 2026-09-06 — Task 605's open question: precache the 664 KB EPANET engine, or leave it fetch-on-click?

Question as posed: the built-in solver is retired from view and EPANET is now the page default
(Task 605). `js/vendor/epanet-js.js` (~664 KB) is deliberately excluded from the service worker's
precache manifest (`lib/ServiceWorker.lib.php:110-114`), so it used to be fetched only by a visitor
who opted into EPANET; now every first-time solve on `lpn_` fetches it. The alternative — precaching
it — moves that cost to every visitor to any of the 16 calculators, at service-worker install time.

### 1. Who is actually on the other end of this fetch, on bandwidth terms

**OBSERVED first:** `dev/positioning.md` §6.1 already flagged this exact tradeoff on 2026-08-14, for
the LibreEPANET variant, before Task 605 made it the whole suite's problem: *"The 678 KB engine is
lazily imported BECAUSE it is off by default, so on-by-default makes every visit pay for it — which
cuts against the low-bandwidth case."* That sentence is now true of `Looped-Network.php` itself, not
just a hypothetical variant.

- **Fixed 664 KB is a genuinely different cost depending on the connection**, computed directly
  (8 bits/byte, no protocol overhead, so these are floors not ceilings): slow-2G (~50 kbps) ≈ 106 s;
  2G (~250 kbps) ≈ 21 s; 3G (~750 kbps) ≈ 7 s; weak 4G (~1.5 Mbps) ≈ 3.5 s; 4G (~10 Mbps) ≈ 0.5 s;
  fibre (~50 Mbps) ≈ 0.1 s. SPECULATION-labelled-as-arithmetic: real mobile TCP/TLS handshake and
  server latency add to every one of these, so treat them as best-case floors.
- **A material share of this suite's most-cited population (journal 2026-09-04, rows 3–5: RWSN's
  150+-country LMIC membership, EWB chapters, Peace Corps volunteers) work in places where 2G/3G,
  not 4G, is the effective connection, and where data is priced per megabyte rather than flat-rate.**
  CITED: mobile download speeds vary enormously by country and network generation — Speedtest
  Global Index-derived reporting puts Morocco (Africa's fastest) at 123.87 Mbps mobile median but
  most of sub-Saharan Africa well below the ~105.7 Mbps global average, with Nigeria and Kenya
  ranked "mid-tier" (axis-intelligence.com/internet-speed-by-country-statistics,
  speedtesthq.com/reports/average-internet-speeds-by-country, both accessed 2026-09-06 via search
  synopsis — I could not open the Ookla Speedtest Global Index itself this session, so treat the
  specific Mbps figures as secondary-source and re-verify before quoting a number in public copy).
- **The COST side, not just the speed side, is separately documented and arguably the sharper fact
  for this suite's audience:** the Alliance for Affordable Internet's affordability standard is
  1 GB ≤ 2% of average monthly income; by ITU 2023 data cited in current reporting, sub-Saharan
  Africa averages ~5.8% of monthly income for 1 GB, and the worst-priced markets (Central African
  Republic, DRC, Chad) run 15–24% of monthly income for 1 GB. CITED: statranker.org/digital-
  innovation/countries-by-mobile-data-price-2026 and cellesim.com/en/mobile-data-affordability-by-
  country-2026 (both accessed 2026-09-06 via search synopsis; original A4AI/ITU reports not opened
  directly this session — re-verify before public citation). **At the worst end of that range, 664 KB
  is a small but non-zero fraction of a visitor's money, not merely their time** — a fact the
  time-to-load literature below does not capture at all, and the sharper reason "lazy vs. precache"
  is not a pure UX question for this suite's stated audience.
- I could not find a source measuring bandwidth specifically for NRWA's US rural-utility membership
  (journal row 2) — US rural/small systems are a genuinely different case from the LMIC populations
  above (FCC data generally shows US rural fixed broadband gaps, not mobile 2G/3G gaps), and I did
  not find a citation strong enough to put a number on it this session. Flagging the gap rather than
  guessing.

### 2. Is a click-triggered wait judged differently from a page-load wait? Yes, and it matters here.

**These are genuinely two different bodies of evidence, and the framing in the brief is right to
separate them.**

- **Page-load abandonment (the wrong analogy for this decision):** Google's aggregated 2015–2016
  analysis of 4,500+ mobile sites found 53% of visits abandoned when a page took over 3 seconds to
  load. CITED: widely reported, e.g. marketingdive.com/news/google-53-of-mobile-users-abandon-sites-
  that-take-over-3-seconds-to-load/426070 (original Google/DoubleClick report; I did not locate the
  primary Google document itself this session, so this is corroborated-by-multiple-secondary-sources
  rather than primary-source-verified — flagged accordingly). **This measures patience BEFORE any
  relationship with the page exists** — a stranger deciding whether to stay at all. It is the wrong
  number for "does an EPANET solve after Calculate feel too slow", because by that moment the visitor
  has already loaded the page, drawn a network and pressed a button they chose to press.
- **Click-triggered / "system busy" waits are governed by a different, older and more directly
  relevant body of work: Nielsen's three response-time thresholds (from *Usability Engineering*,
  1993, restated by NN/g).** CITED: nngroup.com/articles/response-times-3-important-limits. 0.1 s
  reads as instantaneous; up to 1.0 s keeps the user's flow of thought unbroken with no special
  feedback needed; up to 10 s is tolerated ONLY with a percent-done indicator and a way to cancel;
  past 10 s, satisfaction drops sharply and abandonment follows. A 7-second engine fetch on 3G, or a
  21-second one on 2G, sits squarely in "needs a percent-done indicator," not in "acceptable
  silence" — which is a testable, fixable UX gap regardless of which precache strategy is chosen.
- **Perceived wait is not the same as measured wait, and the gap is a lever, not a footnote.**
  CITED: NN/G "Progress Indicators Make a Slow System Less Insufferable"
  (nngroup.com/articles/progress-indicators) and the CHI/ACM literature it cites — an animated,
  percent-done indicator measurably reduces perceived wait and abandonment relative to a spinner or
  silence, and *active* waiting (the user believes something concrete is happening) is tolerated far
  better than *passive* waiting (research cited there finds passive wait overestimated by ~36%).
  **Concretely for this suite: "Fetching the EPANET engine (664 KB, first use only)…" with a percent
  bar is a small, well-evidenced fix that helps regardless of which precache decision is made**, and
  today's fallback strings (`lpn_engine_unavailable` etc., per Task 605's own closing note) were not
  examined for whether they carry this — worth a look, but sizing that is not this seat's job.

### 3. What comparable tools do about a large engine payload

- **epanet-js (the vendored TOOLKIT, `epanet-js`/`epanet-engine`, not the web app) is architected
  for exactly this choice, and its docs name the tradeoff explicitly:** "By default epanet-js bundles
  the latest LTS engine, but to pick a specific version, you can use the slim Workspace, which ships
  without an engine, and load one with `loadModuleVersion`." CITED (source/docs, not a blog post):
  github.com/epanet-js/epanet-js-toolkit (README, accessed 2026-09-06 via search synopsis; I did not
  clone and diff this repo this session the way the 2026-09-05 entry above did for the app repo — a
  future invocation should verify by reading the actual `loadModuleVersion` call site before citing
  this as confirmed-by-source). This is independent published confirmation that engine-loading
  strategy (bundle vs. lazy-load-by-version) is a first-class, documented design axis for the exact
  library both projects vendor — not a problem unique to this suite.
  - **OBSERVED, in this repo:** `js/vendor/README.md` (per the 2026-09-06 entry above) already
    records that this suite uses "the toolkit," so the toolkit's own slim/lazy pattern is a direct,
    load-bearing precedent for what this suite already does (dynamic `import()`, no precache) —
    this is not a hypothetical alternative design, it is the upstream library's own documented
    intended use.
- I could not determine what the epanet-js.com WEB APPLICATION itself does about its engine's
  loading strategy (precache vs. on-demand) — its bundling is not open source (FSL-1.1-MIT per
  `dev/positioning.md` §2) and I did not find a public engineering write-up of its loading approach.
  **A real result: I looked and could not verify this**, not an oversight.
- **The general web-performance literature (not this domain specifically) treats "ship WASM/large
  JS lazily, gated on the feature that needs it" as the standard pattern**, e.g. Webpack's own
  "Lazy Loading" guide and multiple engineering write-ups on WASM module splitting (rustwasm/team
  issue #52, webpack.js.org/guides/lazy-loading) — this is closer to prevailing practice than
  precaching a large optional module unconditionally. CITED as general practice, not as a
  domain-specific ruling.

### 4. A third option the framing misses: condition the choice on the CONNECTION, not on the page

**The brief's two options are both "one policy, applied to everyone." Neither is necessary — the
Network Information API lets the page ask the visitor's own browser, in real time, which of the two
costs is smaller for THIS visitor, without a server round trip or an account.**

- **The API:** `navigator.connection.effectiveType` (`'slow-2g'|'2g'|'3g'|'4g'`) and
  `navigator.connection.saveData` (true when the visitor has turned on their OS/browser's
  data-saver mode) are read synchronously, no permission prompt. CITED: web.dev/articles/adaptive-
  loading-cds-2019 and MDN's Network Information API documentation (addyosmani.com/blog/adaptive-
  serving and the same web.dev article restate the same API surface; MDN itself was not fetched
  directly this session).
- **The design this suggests, stated as a design not a decision (that is the planning/field seats'
  and Tom's call, not mine):** after the `lpn_` page itself has rendered and gone idle (i.e. NOT at
  service-worker install, so the other 15 calculators never pay for it), prefetch
  `js/vendor/epanet-js.js` in the background UNLESS `saveData` is true or `effectiveType` is
  `'2g'`/`'slow-2g'` — in which case leave it exactly as it is today, fetch-on-click, with the
  percent-done indicator from §2 covering the wait that results. This reconciles the two costs
  along the axis that actually varies: a visitor on fibre or a decent 4G connection never notices
  either the prefetch or the click-fetch; a visitor on 2G with data-saver on is exactly the visitor
  this suite's stated mission (300 km rural scope, 27 languages toward LMIC audiences) most wants to
  protect from an unwanted background fetch, and is the one population still routed to the honest,
  visible, cancellable fetch-on-click path.
- **Caveat, found and worth stating plainly rather than glossing over:** the Network Information API
  is a Chromium-only feature — not implemented in Safari/WebKit or Firefox as of the sources found
  this session (web.dev's own article notes it is "currently only supported in Chromium browsers").
  CITED: web.dev/articles/adaptive-loading-cds-2019. **So this is a progressive enhancement, not a
  complete answer**: browsers without the API would need to fall back to one of the two policies in
  the original framing (I'd suggest the safer one — leave as fetch-on-click — as the fallback,
  since an unconditional precache on an unknown connection reintroduces exactly the cost this idea
  exists to avoid). I did not find current Safari/Firefox market share data for this suite's
  specific mobile audience this session; that would matter for how much this caveat weakens the
  recommendation, and I flag it as unresolved rather than guessing a number.

### 5. Recommendation, ranked, sizes are honest estimates from this seat, not an engineering estimate

1. **Do not add `epanet-js.js` to the precache manifest as a blanket change.** Every calculator
   visitor paying 664 KB at install time for a feature 15 of 16 pages never touch is the wrong
   default for a suite whose own positioning file already flags low bandwidth as a differentiator
   (`dev/positioning.md` §3.4, §8 horn 3). This is a "do not" — zero cost to leave alone, and it is
   the one part of this recommendation I am confident does not need further research.
2. **Add a percent-done progress indicator to the first-fetch wait, regardless of any other change.**
   Smallest possible size (a fetch-progress readout on an already-computed byte count), directly
   backed by NN/g's response-time thresholds and progress-indicator literature in §2, and it helps
   every visitor on every connection whether or not idea 3 below is ever built. This is the one
   finding here I would put in front of Tom first, because it is cheap, evidenced, and orthogonal to
   the harder precache-or-not question.
3. **Consider the connection-aware idle-prefetch in §4, scoped to the `lpn_` page only, as a
   medium-sized enhancement** — bigger than #2, smaller than a general precache, and it is the one
   idea in this entry that answers "what is the third option" rather than re-arguing the two given.
   I have not sized the engineering effort (that is not this seat's job) and flag the Chromium-only
   caveat honestly above; it degrades safely to today's status quo everywhere it is unsupported.
4. **Leave the manifest exactly as it is today (status quo) if neither 2 nor 3 is prioritised.** The
   honest sentence for a visitor on 2G today is that their first EPANET solve after Task 605 costs
   them several to tens of seconds and, in the worst-priced LMIC data markets, a measurable fraction
   of a cent-to-several-cents of real money — not catastrophic, but no longer opt-in, which is the
   fact Task 605's own closing note already surfaced and left open for this seat.

**What I could NOT find, stated plainly:** a citation measuring abandonment specifically for a
*click-triggered feature fetch* of this size and shape (as against page-load abandonment or generic
UI response-time doctrine) — the literature in §2 is the closest available evidence, assembled from
two adjacent bodies of work, not a single study of exactly this scenario. Also could not verify the
epanetjs.com web app's own loading strategy (§3), Ookla's primary Speedtest Global Index data (§1),
or the primary A4AI/ITU affordability report (§1) — all noted above as secondary-source and flagged
for re-verification before any public claim leans on the specific numbers.

## 2026-09-08 — Tom's questions after the contour finding: who is who in EPANET licensing, who is Luke Butler, and is the barrier/breakline contour idea innovative

Tom's questions verbatim, condensed: (1a) who provides the EPANET solver, who started it, who runs it,
licence, can we join; (1b) who is Luke Butler/Iterating, his disposition, can we ally with him; (2) is
the barrier/breakline contour idea innovative, and what can he safely say to EWB in 10 days.

### 1a. The EPA → OWA-EPANET chain, primary sources

- **EPANET's author is a named person, not an agency abstraction.** Dr. Lewis Rossman, a US EPA
  environmental engineer, wrote EPANET; it first appeared in 1993. CITED:
  en.wikipedia.org/wiki/EPANET (via search synopsis; not fetched directly this session — the OWA
  repo's own README corroborates "originally developed by the U.S. Environmental Protection Agency").
- **EPA's own current statement, fetched directly:** *"EPANET is public domain software that can be
  freely copied and distributed."* EPA directs ongoing development to GitHub: *"Continued development
  and bug fixes for EPANET are occurring under an open source project site in GitHub."* CITED:
  epa.gov/water-research/epanet (fetched 2026-09-08). EPA's own page does not name Open Water
  Analytics — it just points at "an open source project site in GitHub," which is OWA's repo.
- **Open Water Analytics (OWA) formed in 2015, from an institutional body, not a lone hobbyist.** *"In
  2015, the Water Distribution System Analysis (WDSA) Standing Committee voted to initiate an open
  source software project for the continued development of EPANET. Software developers from EPA and
  the water community came together via the community organization and forum, Open Water Analytics
  (OWA)."* CITED: search synopsis drawing on epa.gov/sciencematters/epanet-220-epa-and-water-
  community-collaboration and wateranalytics.org (not fetched directly; re-verify before quoting the
  2015/WDSA detail in public copy). **OWA has been maintaining a community branch since May 2014**,
  per the repo's own README (below) — i.e. informal collaboration predates the 2015 vote by about a
  year.
- **The repository, read directly, 2026-09-08:** `https://github.com/OpenWaterAnalytics/EPANET`
  (branch `dev`). Verbatim from `README.md`:
  > "Both EPANET and its toolkit were originally developed by the U.S. Environmental Protection
  > Agency (USEPA)... this project covers only the EPANET hydraulic and water quality solver engine,
  > not the graphical user interface."
  > "Everyone is welcome to participate in this project... The path for contribution starts with the
  > Issues... Once you get a clear path forward, Fork this repo to your own account... open a Pull
  > Request."
  > "Although OWA is not formally affiliated with nor endorsed by USEPA, this project has been a
  > collaborative effort between the two that builds upon and extends the USEPA's legacy EPANET 2.0
  > code base."
  **Licence: MIT**, per the repo's own declared licence field and `js/vendor/README.md`'s existing
  record here.
- **How to join, concretely, read off the repo itself — no mailing list, no Slack, no scheduled
  community call found anywhere.** The channels that exist: GitHub Issues (where contribution starts,
  by the README's own instruction), GitHub Discussions at
  `https://github.com/orgs/OpenWaterAnalytics/discussions` ("For more general community discussion of
  the project, please go to OWA Discussions"), the OWA Community forum at `wateranalytics.org`, and
  a step-by-step external contributing tutorial (a 2016-era SlideShare deck by Demetrios Eliades,
  linked from the README — old but still linked live). **I searched specifically for a mailing list or
  a recurring community call and found neither** — a real result, not an oversight; whatever
  "community" means for OWA today is asynchronous, GitHub- and forum-based, not synchronous.
- **Named contributors, read directly from `AUTHORS` on the `dev` branch (2026-09-08).** Two are
  marked "Contributions in the Public Domain": Lewis Rossman and Michael Tryby (both EPA). Contributors
  "Subject to Copyright" across versions 2.1–2.2 include Demetrios Eliades, Sam Hatchett, Bryant
  McDonnell, Elad Salomons, James Uber and others — a genuine multi-person, multi-institution roster
  (academic emails, a `.gov` address, personal Gmail addresses), not a single maintainer's personal
  project. **This repo's own `js/vendor/README.md` already correctly names the engine as "OWA-EPANET
  2.3.5, released 2025-02-20"** and distinguishes it from EPA's still-current 2.2.0 download — that
  record needed no correction.
- **Answering "can we join": yes, mechanically, the same way anyone can** — open an issue, discuss,
  fork, PR, per the README's own instructions, MIT licence, no CLA barrier recorded anywhere for this
  repository (unlike epanet-js's FSL repo, see 1b). This is a materially easier door than epanet-js's.
  There is no evidence of a formal advisory-board or "member" status to apply for; "the community" here
  means showing up in Issues/Discussions and doing the work.

### 1b. Luke Butler and Iterating Inc — who he is, and his disposition

- **Iterating Inc., founded 2025 by Luke Butler and Sam Payá, Toronto.** CITED: iterating.ca (fetched
  2026-09-08) — verbatim: *"The company that makes Mastering Water Models and epanet-js... Established
  2025 by Luke and Sam."* Contact: `founders@iterating.ca`. The site is deliberately minimal; no
  mission statement, no open-source policy statement on it.
- **Luke Butler's professional background:** a graduate at a water utility in Australia, later an
  independent consultant automating water-modelling workflows with code. CITED: search synopsis of
  LinkedIn (`linkedin.com/in/lukepbutler`) and his LinkedIn article "Seven water modelling apps in one
  year" — not fetched as raw HTML this session (LinkedIn blocks direct fetch in this environment); the
  synopsis is a secondary reading, re-verify direct quotes before using them in a first-contact
  message.
- **The strongest, most concrete evidence of his disposition is a THIRD PARTY's account, not his own
  marketing.** Tom MacWright — the original author of Placemark, the MIT-licensed map editor epanet-js
  is built on top of — wrote about this directly. CITED: macwright.com/2025/07/03/epanet-placemark
  (fetched 2026-09-08). Key facts from that post: **Butler and Payá "contributed improvements back to
  Placemark's codebase voluntarily"** — i.e. before or alongside building their own commercial product
  on it, they sent fixes upstream to the free codebase they were building on, which they had no
  obligation to do under Placemark's MIT licence. MacWright's own framing: he "celebrates seeing his
  permissive-licensed code fuel commercial ventures... fulfilling his goal of being helpful," and
  praises "the team's collaborative approach to upstream contributions." **This is a favourable,
  independently-sourced account from the person whose code was built upon** — not Iterating's own
  copy, which makes it more useful evidence for Tom's "can I trust this person" question than
  anything on epanetjs.com itself.
- **His stated view of his own licensing choice** (secondary-sourced, LinkedIn synopsis, flag for
  re-verification): on the epanet-js MIT **toolkit** specifically, he is quoted/paraphrased as saying
  it "provides users almost no restriction in the reuse of my library, including commercially." He
  publishes example scripts and tools openly on LinkedIn and GitHub (`github.com/lbutler`), which the
  synopsis characterises as treating "other developers and modelers as collaborators rather than
  competitors."
- **The asymmetry to hold onto: the TOOLKIT (his MIT choice) and the WEB APP (Iterating's FSL-1.1-MIT
  choice) are different decisions by the same person**, and both are documented and consistent —
  give away the library, monetise the finished product. That is not evidence of bad faith; it is the
  same shape as plenty of open-core businesses, and `dev/positioning.md` §2 already treats the
  distinction correctly. Nothing found this session suggests dishonesty, only a commercial choice about
  where the licence line sits.
- **What "allying" could concretely mean, ranked by cost, per the existing contour research
  (`dev/epanet-js-contour-contribution.md`, already thorough and not re-derived here):**
  1. **Contributing to OWA-EPANET itself** (the engine, MIT, EPA's own project) — cheapest, cleanest,
     and arguably the more natural "join the community" move given Tom's question is really about
     EPANET's own community, which is OWA's, not Iterating's. No CLA barrier found. This is a
     different target than "allying with Luke Butler" and should not be conflated with it.
  2. **Contributing to `epanet-js-toolkit` (MIT, the library we vendor)** — same licence family as
     ours, a genuine peer relationship (we already depend on his MIT code), and the natural venue for
     a code-level ally relationship if one is wanted.
  3. **Contributing DESIGN/FINDINGS (not code) to the epanetjs.com web app's public roadmap** — what
     the contour document already recommends as Step 0: a GitHub issue and a Canny comment, no CLA,
     no rights assignment, pure goodwill. This is the cheapest way to "ally" with the app side.
  4. **Contributing CODE to the epanetjs.com web app** — the FSL app repo's `CONTRIBUTING.md` (created
     2026-09-04, three days before Tom's original ask) requires an as-yet-unwritten CLA that
     "assign[s] the relevant rights to Iterating." Real cost, and `dev/epanet-js-contour-contribution.md`
     §4 already recommends against this until the CLA text exists and Tom has read it.
  5. **Cross-linking / co-authoring / a personal note to Luke Butler** — cheapest of all, costs nothing
     but the message itself, and is independent of any code question. Given the MacWright evidence
     above, a direct, honest note (not through epanetjs.com, per Tom's own instruction) is
     well-supported: he has a track record of receiving this kind of gesture well, from the one
     documented case available.
- **"Unless 'diversity' is the answer" — reading Tom's own phrase honestly:** if he means "maybe the
  right posture is simply that two independent projects exist and that is fine, not an alliance," that
  reading is consistent with `dev/positioning.md` §1's whole stance (we do not answer their framing,
  we do not run a comparison, we are not the aggrieved party) and with §5 (we do not track their
  bugs). Nothing found this session argues against that being a perfectly sufficient answer on its
  own — an ally relationship is not necessary for either project's health, and `dev/positioning.md`
  already treats non-alliance as the default, correct posture.

### Draft first-contact message, in Tom's voice, for him to edit

Addressed to Luke Butler directly (not through epanetjs.com, per his own stated constraint), by
whichever channel he prefers (LinkedIn, GitHub, or `founders@iterating.ca`):

> Hi Luke — I build LibreWaterNet / EngCalcs, a free GPL browser suite of hydraulic calculators
> including a looped-network editor that also runs through your epanet-js toolkit (MIT), which we
> vendor and credit by name in our Notes and gratitude pages. I've read about how you and Sam built
> on Tom MacWright's Placemark and sent improvements back upstream before building epanet-js on
> top of it — that's the kind of thing I hope our own project can be part of too. I'm not writing
> to pitch anything or ask for a partnership; I just wanted to say thank you directly, tell you we
> exist, and ask whether there's a way our two projects could occasionally point at each other or
> compare notes as two people trying to get good hydraulic modelling into more hands. No pressure
> either way — genuinely just glad you're out there doing this.

> If it's useful: we found a small thing while reading EPANET's own contouring source
> (`Fcontour.pas`) that your team's roadmap doesn't currently document an answer to — how to
> interpolate pressure contours honestly on a sparse, irregular network, including across closed
> valves and pressure-zone boundaries, which no tool we could find (EPANET, Bentley, or your own
> roadmap item) currently handles. Happy to share the write-up if it's useful to you, no strings
> attached.

### 2. The contour barrier/breakline idea — is it innovative, and what can Tom say to EWB

Full technical grounding is already in `dev/epanet-js-contour-contribution.md`, written 2026-09-07 —
not re-derived here. This session added one confirming search.

- **In GIS generally: NO, breaklines are standard and long-established, and Tom should not claim
  otherwise.** A breakline in a terrain TIN (a ridge, a stream, a road edge) that interpolation must
  not cross is decades-old, textbook GIS/surveying practice — hydrographic breaklines in USGS/Esri TIN
  workflows are the standard example. `dev/epanet-js-contour-contribution.md` already cites the
  parallel case directly from ITRC (groundwater "faults"/breaklines in potentiometric surfaces,
  including a worked USGS example where a river breakline changed a modelled plume's fate). **The
  general concept — some interpolators need a discontinuity feature — is not new anywhere.**
- **In water-NETWORK software specifically, applying that same well-known GIS concept to the network's
  own pipes/valves as barriers: I found no prior art, and neither did the 2026-09-07 research**, which
  read EPANET's own Delphi contour source directly (fills the whole rectangle, no barrier, no hull),
  found no interpolation-method disclosure at all in Bentley's WaterGEMS/WaterCAD docs, and found
  epanet-js's own public roadmap item (`roadmap.epanetjs.com/.../contour-map-generation`, posted by
  their own team 2025-09-29, 3 votes) says nothing about method or barriers at all. **My own
  2026-09-08 search for "breakline" or "barrier" interpolation specifically in water distribution
  network / pressure-zone contexts turned up nothing on point** — patent and paper results about valve
  isolation and pressure-zone GIS delineation, but nothing about USING that network topology as an
  interpolation barrier for a contour plot. CITED (search, confirming absence, not presence):
  uspto.gov patent PDFs on network isolation, iwaponline.com "Isolated pressure zones based on GIS,"
  none of which propose contour-barrier interpolation.
- **The honest, careful sentence, and the one Tom can safely say:** *"The general idea that some
  boundary should stop an interpolation from crossing it — a breakline — is a standard, decades-old
  GIS technique, most familiar from terrain modelling. What appears not to exist yet, in EPANET, in
  Bentley's WaterGEMS/WaterCAD, or in the newer browser tool epanet-js, is applying that same idea to
  a water network's OWN topology — treating a closed valve or a pressure-zone boundary as a barrier a
  pressure contour should not cross. We read EPANET's own contouring source code directly and
  confirmed it does not do this; we could not find any published water-modelling tool or paper that
  does either."* **This is a claim of absence ("we could not find it"), not a claim of primacy ("we
  invented it")** — the correct register for an unpublished, unpatented idea nobody has built yet, and
  it matches `dev/positioning.md` §2's own discipline about never claiming completeness against a
  field of "infinite depth." **Do not say "nobody has ever thought of this"** — only that a real,
  documented search across the tools whose internals or docs could be read did not find it.
- **What NOT to say, and why:** do not call breaklines themselves the innovation (§2's TIN table in
  the contour doc already establishes this is decades old in GIS); do not claim the feature is BUILT
  (`lpn_` has no hull, triangulation or contour code today, per the 2026-09-07 doc's own grep); and do
  not claim it has been checked against every commercial water-modelling product — WaterGEMS's actual
  algorithm remains unconfirmed (their docs name no method), and Ohmer et al. 2017 and Walski et al.'s
  textbook, the two sources most likely to settle this in the academic literature, were both
  unreachable this session and last. The honest boundary of the claim is: EPANET (source read
  directly), Bentley's public docs (silent on method), epanet-js's public roadmap (silent on method),
  and a direct search for prior art (none found) — not "the whole field."

## 2026-09-08 (second entry) — Tom's ruling on the EPANET name, and what I verified against it

### 1. Tom's position, verbatim, as a dated ruling (2026-09-08). These are HIS words, not mine.

> "While there is nothing magic or sacred about the name epanetjs, there is something magic and
> sacred about the name EPANET. WaterCAD didn't call itself EPANET++, WaterGEMS didn't call itself
> EPANET-GEMS, etc. And for epanetjs to call itself so is, let's just say, impolitely audacious.
> Beyond that, posting epanetjs.com Youtube tutorial videos with titles like 'How to model Fire Flow
> in EPANET' is simply dishonest. And dishonesty aside, if I approach Luke, I can't in good faith
> offer to contribute to epanetjs.com with no strings attached because as heroic as Luke is, I think
> he is making a mistake with epanetjs, or at least I would be making a mistake going in that
> direction. I would need to address that first with him, and I am happy to do so in an appropriate
> way. I appreciate and need [your] advice about reaching out to Luke Butler or anybody else. But
> [you] should be fully aware of my reasoning before proceeding. This isn't something we should
> ignore. But we need to have full understanding before proceeding."

**Operative consequences for this seat, read straight off that paragraph and not extended:**
(a) any outreach to Luke Butler must raise the naming concern BEFORE or WITH any offer to
contribute, not after; (b) "no strings attached" is off the table as a framing for the epanetjs.com
app specifically; (c) his objection is to the NAME and to the video TITLES, and he is explicit that
Luke himself is "heroic" — this is not an objection to the person; (d) my earlier 2026-09-08 draft
note (above in this journal, and wish-list row 8) is SUPERSEDED, because it offered exactly the
no-strings contribution he says he cannot in good faith offer. The superseding draft is in section 5
below.

**A TENSION HE SHOULD SEE, and I am flagging it rather than resolving it, because it is his call
and `dev/positioning.md` is the authority I am not permitted to contradict.** That file, section 6
("Our standing on the name — settled, do not re-argue"), currently rests our own claim on
LibreEPANET.org partly on this sentence: *"EPANET is US EPA public-domain software. It has no owner
to license from, and epanet-js is the standing proof that the name can be used this way."* If
epanet-js's use of the name is impolitely audacious, then it is no longer available to us as the
proof that the use is proper — the legal leg (public domain, no owner) survives untouched, but the
NORMS leg loses its only cited precedent. His own 2026-08-24 ruling *"Keep both, but EPANET is
silent"* already points the same way and largely absorbs this, so nothing public is at risk today.
But section 6 says in terms "settled, do not re-argue", and this is the one input that would reopen
it. **I have not edited `dev/positioning.md`; it is not mine to write.** SPECULATION as to the
consequence; the quoted sentences are OBSERVED (`dev/positioning.md`, section 6).

### 2. VERIFIED: the YouTube channel and every title on it

**The channel is `Iterating` — `https://www.youtube.com/@iteratinginc`, channel id
`UC-dNJi0VNlYdEhhrShP1TGA`** (found linked from `https://epanetjs.com/blog/`, fetched 2026-09-08).
The YouTube web UI is behind a bot wall in this environment; I read the channel's own Atom feed
instead, which is primary and machine-readable:
`https://www.youtube.com/feeds/videos.xml?channel_id=UC-dNJi0VNlYdEhhrShP1TGA` (fetched
2026-09-08). **CAVEAT: that feed carries only the most recent 15 uploads. Ten came back, so if the
channel has ever posted more than 15, older titles are invisible to me. I did not verify the total.**

**All ten titles, verbatim, newest first, with dates and URLs — CITED:**

| # | Title (verbatim) | Published | URL |
|---|---|---|---|
| 1 | GIS to EPANET tutorial: Building the Rosebery water model with epanet-js | 2026-08-12 | youtube.com/watch?v=p2TJjAWM8ck |
| 2 | **Georeference an EPANET model** | 2026-06-29 | youtube.com/watch?v=vqSDORj6Ku8 |
| 3 | Getting started with epanet-js | 2026-02-26 | youtube.com/watch?v=iZiin9UQsUI |
| 4 | **From GIS to running model - EPANET modeling workshop** | 2026-01-29 | youtube.com/watch?v=QXv6oeFmDoQ |
| 5 | **Fire flow analysis with EPANET** | 2025-12-07 | youtube.com/watch?v=Rx9JsUwjS3Y |
| 6 | Visualizing EPANET hydraulic results in epanet-js – Map styling, legends & color ramps | 2025-10-29 | youtube.com/watch?v=IgQHWNpcDVY |
| 7 | Introducing epanet-js | 2025-10-03 | youtube.com/watch?v=tbbYdd4kWYE |
| 8 | epanet-js feature update - Split pipes while drawing | 2025-09-22 | youtube.com/watch?v=RqwC1yuqVf4 |
| 9 | Build an EPANET model with GIS data using epanet-js | 2025-08-11 | youtube.com/watch?v=3B9UWHMb3W4 |
| 10 | Get started drawing an EPANET model with epanet-js | 2025-07-22 | youtube.com/watch?v=jw7xXLr3wLo |

**The exact title Tom quoted, "How to model Fire Flow in EPANET", does not exist on this channel.**
The nearest is #5, **"Fire flow analysis with EPANET"**. He was recalling, not quoting; the
substance of what he saw is real and is #5.

**Are the videos about epanet-js the app, or about EPANET the EPA program? About their own products,
in all ten cases.** I read every `media:description` out of the same feed. Verbatim openings for the
three whose TITLE does not contain "epanet-js":

- #5 *Fire flow analysis with EPANET*: "Calculate fire flows in your EPANET hydraulic model.
  `https://utils.epanetjs.com/fire-flow` - you can do it yourself here!"
- #2 *Georeference an EPANET model*: "Georeference your EPANET hydraulic models on a real-world
  basemap. `https://utils.epanetjs.com/georeference` - you can do it yourself here!"
- #4 *From GIS to running model - EPANET modeling workshop*: "Join Luke Butler, one of the creators
  of epanet-js, for a deep-dive technical workshop..."

The other seven name epanet-js in the title itself and link `https://epanetjs.com`.

**So the honest scoreboard is 3 of 10, not 10 of 10, and I have to say plainly that "simply
dishonest" is stronger than what I can support.** Seven titles name their own product. The three
that do not are ambiguous rather than false, and there is a real defence available for each: an
`.inp` file genuinely IS "an EPANET model" the way a `.docx` is a Word document, the utilities at
`utils.epanetjs.com` genuinely do operate on EPANET models, and their engine genuinely is
OWA-EPANET. **What survives of Tom's point after that deflation, and it does survive, is the
SEARCH-INTENT argument:** somebody typing "fire flow EPANET" into YouTube is looking for the EPA
program, and titles 2, 4 and 5 are the ones that meet that search without saying whose product the
answer is. That is a claim about ambiguity capturing search traffic, which is checkable and fair;
"dishonest" is a claim about intent, which I cannot check and would not put in a first message.
**Recommendation: he should not use the word "dishonest" to Luke Butler.** It converts a
conversation into an accusation on a point where the other side has a plausible answer, and it is
not needed — the naming argument stands on its own without it.

### 3. VERIFIED, and one thing I could NOT verify: trademarks

- **EPA asserts no trademark in EPANET and states the opposite kind of thing.** From EPA's own page,
  fetched directly 2026-09-08 (`https://www.epa.gov/water-research/epanet`): *"EPANET is public
  domain software that can be freely copied and distributed."* The same page carries EPA's standard
  non-endorsement language: *"EPA and its employees do not endorse commercial products, services, or
  enterprises"* and *"Any mention of trade names, manufacturers, or products does not imply an
  endorsement by EPA."* **That second sentence is the sharpest thing I found for Tom's case, and it
  is not a trademark argument at all** — EPA does not need a mark to have a policy of not endorsing
  anybody. I am NOT asserting that epanet-js implies EPA endorsement; I am recording that EPA
  disclaims it in advance, for everyone.
- **Iterating Inc. asserts no registered mark that I could find, and asserts ordinary ownership of
  its own site content.** From `https://epanetjs.com/terms-conditions/` (last updated 05 Oct 2025,
  fetched 2026-09-08), verbatim: *"epanet-js and all associated content, including but not limited
  to the user interface, graphic design, and text, are the property of Iterating Inc., unless
  expressly stated otherwise"*, and a use restriction: *"Do not use trademarks, logos, text, or
  graphic elements from the Web Site for commercial purposes without the express authorization of
  Iterating Inc."* That is boilerplate and names no registration number, no (R) and no (TM).
- **NO disclaimer of EPA affiliation exists anywhere I looked on epanetjs.com** — not on the home
  page, not in the Terms and Conditions. I grepped both full rendered pages for "affiliat",
  "endorse", "trademark" and "EPA". The Terms hit only the boilerplate above. **This is a real
  finding of ABSENCE and it is checkable.** Meanwhile the home page's own headline copy, verbatim
  from the same fetch, is *"The EPANET you know, enhanced"*, the Free tier's first listed feature is
  *"Web-based EPANET model"*, and their About text opens *"You may not know this, but for decades,
  the U.S. EPA has given the water industry an extraordinary gift..."*.
- **WHAT I COULD NOT DO, stated plainly rather than papered over: I could not query any primary
  trademark register from this environment.** I tried, in this order, and each failed for a stated
  reason: USPTO's own search backend (`tmsearch.uspto.gov`, several endpoint shapes — the API fronts
  an S3 bucket that returns `MethodNotAllowed`, and the UI is an Angular app behind an AWS WAF
  challenge); USPTO's assignment API (`assignment-api.uspto.gov`, empty response);
  `developer.uspto.gov` (301); Justia Trademarks (Cloudflare "Just a moment" interstitial);
  Trademarkia (HTTP 403); WIPO Global Brand Database (SPA shell, no usable API without a session);
  TMview / `tmdn.org` (connection refused, curl code 000); CIPO's Canadian trademark search
  (redirects to a language-selection page, no reachable API). **So: no secondary source I searched
  surfaced any registration for EPANET, epanet-js or Iterating Inc., and I found no (R) anywhere on
  either party's site — but I have NOT read the US or Canadian register and a later invocation must
  not quote this as "there is no trademark".** The correct sentence is: *I looked in eight places and
  could not reach a primary register; nothing in any secondary source suggested a registration
  exists.* If this matters enough to settle, it needs a person with a browser and ten minutes on
  `tmsearch.uspto.gov` by hand.

### 4. Revised advice: what the honest approach looks like, and what happens after

**Tom's constraint changes the SHAPE of the message but not the case for sending one.** The
2026-09-08 MacWright evidence still stands unmodified (`macwright.com/2025/07/03/epanet-placemark`:
Butler and Payá sent fixes upstream to Placemark voluntarily) and it is exactly the evidence that
this is a person who can receive a hard sentence without treating it as an attack. Sending nothing
and privately holding the objection is the worst of the options: it costs the relationship anyway if
it ever surfaces, and it buys nothing.

**The three design rules the revised note follows, each earned from something above:**

1. **Raise the reservation, do not level the charge.** "I have a reservation about the name" is
   checkable and answerable; "your video titles are dishonest" is an intent claim I could not verify
   (section 2) and cannot be answered except defensively.
2. **Say what he WOULD do and what he would NOT.** His own constraint is that he cannot offer
   no-strings contribution to the app. The honest form of that is to name both halves in the same
   message rather than withhold the offer silently: he is glad to share findings, and he is not
   signing a CLA that assigns rights to Iterating (a real, separately-documented cost —
   `dev/epanet-js-contour-contribution.md` section 4).
3. **No comparison of the two products, and no pitch.** `dev/positioning.md` section 1 (lead with
   the invitation, not the comparison) applies to a private message as much as to a page, and a
   naming objection that arrives bundled with "and by the way here is my competing product" reads as
   competitive positioning wearing an ethics costume. The message may say what Tom builds — he has
   to, it is why he has standing to write at all — but it must not argue that it is better.

**Plausible outcomes, my honest read (SPECULATION, all four — nobody can source another person's
reaction):**

- **Most likely: a civil disagreement that costs nothing and buys a real relationship.** Butler has
  a public answer available (EPA's public domain, no owner, and every commercial vendor in this
  market has traded on the EPANET name for thirty years), he has already published his reasoning
  about licensing openly, and the MacWright account says he engages rather than bristles. Tom gets a
  straight answer and a named correspondent; the naming question stays unresolved and that is a
  perfectly good result.
- **Second: he takes the point partially** — e.g. future video titles carry "with epanet-js" the way
  seven of ten already do. Cheap for him, and the trend is arguably already that way (the two most
  recent uploads both name epanet-js in the title; #2 and #5 are the older shape). Tom should notice
  that trend before writing, because it makes the ask smaller and the message kinder.
- **Third, and the one to price: he reads it as a competitor lecturing him about ethics.** The guard
  against this is rules 1 and 3 above, plus the fact that Tom is genuinely a user of Butler's MIT
  toolkit and can say so truthfully in the first line. The risk is real but not large, and the
  downside is one unanswered email, not a dispute.
- **Fourth, near zero: any legal consequence.** Nothing in section 3 gives either party a mark to
  assert, and Tom is not proposing to use anybody's name for anything.

### 5. The revised note — 246 words, in his voice, his to edit or discard

> Hi Luke,
>
> I'm Tom Haws, a civil engineer in Arizona. I build LibreWaterNet, a free GPL browser suite of
> hydraulic calculators with a looped-network editor. It runs on your epanet-js toolkit under MIT,
> and we credit you by name inside the app.
>
> I read Tom MacWright's account of you and Sam sending fixes back upstream to Placemark before you
> built on it. That is the kind of thing I would like my own project to be part of, and it is why I
> am writing to a person rather than to a company.
>
> I want to put one reservation on the table first, because I would rather say it than sit on it.
> It is about the name. EPANET came from the EPA as a gift to the whole industry, and to me that
> name belongs to the community rather than to any one product. WaterCAD never called itself
> EPANET++. When I see a video titled "Fire flow analysis with EPANET" that is teaching your tool,
> I understand the reasoning, but I do not think a newcomer can tell which thing they are learning.
>
> I may be wrong about this, and I would genuinely like to hear how you see it.
>
> I am not asking you to change anything. I would gladly share findings and testing with you, and I
> should say honestly that I would not sign a contributor agreement assigning rights. I wanted you
> to know where I stand before offering, not after.
>
> Tom

**Two notes on the draft, for him.** The "I would not sign a contributor agreement" sentence is
there because his own constraint makes silence about it dishonest; if he would rather not raise the
CLA at all in a first message, delete that clause and the note still works at 231 words. And the
contour write-up is deliberately NOT offered here — offering it in the same breath as the objection
makes the objection look like a bargaining chip. It is a second message, after he has a reply.

### 6. Is OWA-EPANET the better first alliance regardless? YES, and Tom's ruling makes it more so.

I said this earlier on 2026-09-08 (wish-list row 8) before knowing his position, and it holds harder
now:

- **It is the community he is actually talking about.** His whole objection is that the EPANET name
  belongs to the community rather than to a product. OWA-EPANET IS that community: the WDSA Standing
  Committee's 2015 successor project, MIT, with EPA's own Rossman and Tryby in `AUTHORS` and EPA's
  own page pointing at it (all CITED in the earlier 2026-09-08 entry above). Joining it is the
  positive form of the same conviction, where the note to Luke Butler is the negative form.
- **It has no naming problem to raise, so there is no awkward first sentence.** Contribution starts
  at a GitHub issue per the repo's own README, MIT, no CLA found.
- **It is where our actual dependency lives.** We vendor OWA-EPANET 2.3.5 (`js/vendor/README.md`).
- **And it de-risks the Butler note.** If Tom is already a visible contributor to OWA-EPANET when he
  writes, the naming reservation arrives from somebody with standing in the community he is
  invoking, rather than from a stranger with a competing product. **That is a SEQUENCING
  recommendation and it is the one concrete thing I would change about the plan: OWA first, Butler
  second.** SPECULATION as to the effect on Butler's reception; the facts about OWA are CITED above.
- The one honest caution: OWA is asynchronous and GitHub-shaped. There is no mailing list and no
  community call (I searched, 2026-09-08, and found neither). "Joining" means opening an issue and
  doing work, over weeks. It is not a handshake, and it will not produce a relationship in ten days.

## 2026-09-08 — Tom's two statements: license-freedom hierarchy, and a standing donation offer

### The two statements, verbatim (CITED — Tom is the source, both sent 2026-09-08)

(1) *"Luke Butler: The other reservation, and I love my Luke Butler and want to know him better, is
that I can't contribute to epanetjs.com — less free than LibreWaterNet.org — when there is a
realistically sustainable way to realize LibreWaterNet.org — less free than EPANET, we all have our
rationalizations."*

(2) Sent minutes later: *"Luke Butler: I forgot to say that I would very happily donate this project
in its entirety to any foundation or person who would let me stay on in my current role while
keeping or improving on my mission and means (license terms). I can talk to anybody in that
context. I can talk to anybody in that context."*

### Part 1 — verifying the license-freedom hierarchy in (1)

The three-step hierarchy is: EPANET (freest) > LibreWaterNet (GPL) > epanet-js (least free).
Checked directly, 2026-09-08:

- **EPANET itself is US EPA public-domain software** — confirmed already in this journal's earlier
  2026-09-08 entry via `https://www.epa.gov/water-research/epanet`: *"EPANET is public domain
  software that can be freely copied and distributed."* Public domain has no licence at all, which
  is a stronger claim than any open-source licence, GPL included. CITED, unchanged from earlier
  today.
- **LibreWaterNet (this suite) is GPL v3 or later.** OBSERVED: `dev/positioning.md:107` ("We are GPL
  v3 or later, with no paid tier..."), matching the repository copyright header convention.
- **epanetjs.com, the web app, is FSL-1.1-MIT.** CITED, fetched directly today from
  `https://github.com/epanet-js/epanet-js/blob/main/LICENSE`: the file carries two licences layered
  by date — an MIT block for "Copyright (c) 2023 Placemark" covering the original fork, and an
  **FSL-1.1-MIT block, "Copyright 2025 ITERATING INC."**, for everything contributed after the first
  commit. FSL (Functional Source License) restricts "Competing Use" and converts to plain MIT two
  years after each release — i.e., not OSI-approved open source today, becomes so later, one release
  at a time. This matches `dev/positioning.md:102-104` exactly (*"the app at epanetjs.com is
  FSL-1.1-MIT — not FLOSS today; it converts to MIT after two years"*) — **positioning.md is current
  on this point, not stale.**
- **The TOOLKIT this repo vendors is a narrower thing and checks out as MIT.** OBSERVED:
  `js/vendor/epanet-js.LICENSE:1-3` is a plain MIT block, "Copyright (c) 2019 Luke Butler," with no
  FSL text at all — this is the npm-published `epanet-js@0.9.0` package specifically, not the
  GitHub source tree. `js/vendor/README.md` states this correctly.
- **One thing worth flagging as risk, not as a positioning error: the GitHub `epanet-js` toolkit
  repo's OWN `main`-branch `LICENSE` file, fetched today, already carries the FSL-1.1-MIT block for
  post-fork contributions dated 2025 and credited to Iterating Inc.** — the same company, the same
  licence, as the web app. That does not touch the vendored `0.9.0` (its licence file has none of
  that text), but it means a FUTURE `npm pack epanet-js` — the exact upgrade path
  `js/vendor/README.md`'s own "Upgrading" section names — could pull FSL-covered code without
  anyone noticing, because that section's instructions do not include a licence re-check step.
  **Recommendation, size zero: add "re-fetch and diff `LICENSE`" to the Upgrading steps.** Flagged
  in the wish list below rather than edited into `js/vendor/README.md` myself, since it is a shipped
  file.
- **Net verdict on (1): the hierarchy is factually correct as stated, and `dev/positioning.md` needs
  no correction.** EPANET (public domain) is freest; LibreWaterNet (GPL v3+, copyleft, cannot be
  taken private) is in the middle; the epanetjs.com *application* (FSL, temporarily non-free,
  converting to MIT on a two-year lag) is least free of the three. Tom's "we all have our
  rationalizations" is his own editorializing and is not a factual claim to check.

### Part 2 — candidate homes for a donated GPL project where the founder stays on as maintainer

Checked six candidates against three questions: does it accept GPL, does it require copyright
assignment (which would collide with statement (1)'s valuation of staying free), and would a
founder credibly keep maintaining post-donation. All CITED, fetched 2026-09-08 unless noted.

1. **Software Freedom Conservancy (SFC).** Best license-philosophy fit — it is the FSF's own
   fiscal-sponsorship spinoff and explicitly champions copyleft. Requires an OSI-approved AND
   DFSG-free licence (GPL v3 qualifies on both). **Copyright assignment is OPTIONAL, not
   mandatory** — CITED, `sfconservancy.org/projects/apply/`: *"Conservancy will accept partial
   copyright assignment"* and unified assignment is offered as a service, not demanded — so this is
   the one candidate that does NOT collide with (1)'s reservation about giving anything up.
   Member-project structure keeps the project's own leadership in place; SFC provides the legal/fiscal
   shell around existing maintainers, which fits "let me stay on" directly. **The real obstacle is
   maturity, not licence:** *"an existing, vibrant, diverse community... Projects under one year old
   or mere proof-of-concept implementations typically don't qualify"* and evaluation runs *"over a
   period of many months."* Cost: 10% of any revenue Conservancy processes (moot — this project takes
   no donations today). **This suite does not have an external contributor community; it has Tom and
   AI seats.** That is the actual bar, not the licence.

2. **NumFOCUS.** Requires an OSI-approved licence (GPL qualifies) and an explicit public governance
   structure, but ALSO **requires a leadership body of at least 3 people who are not employed by the
   same entity**, plus 3–5 signatories on the fiscal-sponsorship agreement. CITED,
   `github.com/dask/governance` issue #1 and corroborating pages. **LibreWaterNet fails this test by
   structure today** — one human maintainer — independent of the licence question. NumFOCUS's own
   sponsored-project roster also skews scientific-Python/numerical computing (pandas, NumPy,
   Jupyter); a PHP/JS hydraulic-calculator suite is an atypical mission fit, though I found no
   explicit exclusion rule — SPECULATION on the mission-fit point, not confirmed by NumFOCUS's own
   criteria text.

3. **Open Source Geospatial Foundation (OSGeo).** CLA modeled on Apache's, but **copyright stays
   with the original contributor by default; assignment to the foundation is optional**, CITED
   `wiki.osgeo.org/wiki/Contributor_Agreement` and `osgeo.org/about/licenses/`. Accepts any
   OSI-approved licence (GPL is fine — QGIS itself is GPL and is an OSGeo project). Mission fit is
   partial: this suite's `lpn_` calculator has a real geographic mode (Mercator projection, lon/lat
   storage, Task 497 elevation), but the suite's centre of gravity is hydraulic calculators, not GIS
   — OSGeo's own incubation checklist expects a geospatial-software identity. Incubation is a
   multi-stage, checklist-driven process (`wiki.osgeo.org/wiki/Project_Graduation_Checklist`) that
   plainly runs months to years, not days.

4. **Apache Software Foundation.** **Ruled out on licence grounds alone.** CITED,
   `apache.org/licenses/GPL-compatibility.html`: ASF requires all its own code be distributed under
   Apache License 2.0, and GPLv3 code cannot be incorporated into an ASF project *because it would be
   incompatible with that requirement* — accepting a GPL codebase into the Incubator means relicensing
   it to Apache-2.0, a permissive licence. That is the opposite direction from what statement (1)
   values (GPL as the freer choice, permissive as a lesser rationalization) — donating to Apache would
   require Tom to do the exact thing his own quote frames as a compromise. Not a fit; no further
   research warranted.

5. **Linux Foundation / LF Energy.** Accepts any OSI-approved licence for the *code* (copyright stays
   with contributors), but **requires the project to "agree to transfer any relevant trademarks to
   The Linux Foundation or its affiliate, LF Projects, LLC"** and to have "a successful license scan,"
   CITED `lfenergy.org` hosting-requirements pages. Trademark surrender is a real, named cost — the
   project's name and branding pass to LF's neutral ownership, which is a different (milder) version
   of the naming-control question already live in this journal re: Luke Butler/EPANET. Also requires
   **sponsorship by an existing LF Energy Technical Advisory Committee (TAC) member** to even start —
   i.e., an internal champion Tom does not currently have. Mission fit for LF Energy specifically
   (grid/energy software) is weak for a water-utility tool; the parent Linux Foundation hosts a
   broader range but I found no faster or lower-barrier path there.

6. **A water-sector-specific body: the Open Water Foundation (OWF).** The one genuine sector match I
   found. CITED, `openwaterfoundation.org` (fetched today) and ProPublica Nonprofit Explorer
   (`projects.propublica.org/nonprofits/organizations/462676240`): a real 501(c)(3), *"create open
   source software and open data solutions to make better decisions about water resources,"* small —
   FY2024 revenue $45,650, CEO Steve Malers. **What I could NOT verify: whether OWF acts as a fiscal
   host/umbrella for THIRD-PARTY donated projects at all**, versus developing its own tools (its
   visible flagship is TSTool, a time-series utility) — its public page states no policy on accepting
   outside projects, no licence requirement, no governance model for one. This is a stated absence,
   not a "no": the honest next step is a direct email, not an inference. Cheapest of the six to check
   and the only one worth a one-message ask before any foundation conversation with the bigger names.

7. **Open Water Analytics (the OWA-EPANET community itself).** Not a candidate on the same footing as
   1–6: it is a community, not a legal entity I could confirm can receive a donated codebase or hold
   a governance agreement — OBSERVED via `github.com/OpenWaterAnalytics/EPANET` fetched today, "an
   international group of EPANET developers and users," no CLA, MIT licence, no foundation structure
   named. This is the existing recommendation (wish-list row 10, journal earlier today) for
   CONTRIBUTION, not for DONATION — different question, already answered separately.

### What is actionable before 2026-09-17, and what is not

**None of candidates 1–5 are actionable within nine days as an actual donation conversation** — every
one that gave a timeline said months (SFC explicitly; OSGeo's checklist process implies the same;
NumFOCUS and LF both gate on structural prerequisites — a 3-person leadership body, a TAC sponsor —
that do not exist yet and cannot be manufactured by 2026-09-17). This is a next-year conversation, not
a this-week one, **with one exception**: SFC's actual disqualifier is not licence or paperwork, it is
"no external community yet," and that is the same gap the OWA-contribution track (wish-list row 10)
is already built to close. **The single highest-leverage action available in the short term is the
one already queued: contribute visibly to OWA-EPANET.** It does double duty — it is the honest form
of Tom's naming stance (already argued), and it is also the one concrete thing that starts the clock
on SFC's "existing, vibrant community" bar, which today is the real blocker, not the licence.

**What IS cheap and doable this week: one exploratory email to the Open Water Foundation** asking
whether they take on donated third-party projects and on what terms — candidate 6, above, is the only
one where the honest answer is "unknown, and a single message would resolve it," rather than "known,
and it takes months."

SPECULATION, mine: statement (2) reads as a genuine standing offer rather than a decision to act on —
Tom's own words are "I would very happily donate... I can talk to anybody in that context," which is
an open door, not a plan. Nothing here should be read as a recommendation to initiate a donation
conversation now; it is a recommendation about which door is cheapest to knock on first, and that
door (OWF) costs one email.

## 2026-09-15 — Two questions from Task 674 and Task 667(d)

### Question 1 — is Task 674's "if we are alone in not offering typed coordinates, that is evidence" premise true?

**EPANET 2.2 itself: YES, it lets a user type X/Y into the Property Editor.** CITED, primary
source: `https://raw.githubusercontent.com/USEPA/EPANET2.2/master/User_Manual/docs/6_objects.rst`
(fetched 2026-09-15, EPA's own manual repository, `usepa.github.io/EPANET2.2` is the rendered
form). Exact text: *"Alternatively, new X and Y coordinates for the object can be typed in manually
in the Property Editor."* The Junction Properties table in the same file lists **X-Coordinate** and
**Y-Coordinate** as editable properties, noting that a junction with them left blank does not
appear on the map. This directly contradicts a weaker earlier search summary I first got from a
secondary teaching page (rpitt.eng.ua.edu, unreachable to re-verify directly) and from
`usepa.github.io/EPANET2.2/4_EPANET_workspace.html`, which describes the Property Editor's *field
types* in general but never lists coordinates as one of them — the primary chapter (6, "Working
with Objects") is the one that actually states it, chapter 4 just describes the editor widget
generically. **So EPANET's own desktop GUI is NOT a peer for "nobody offers this" — it is the
counterexample**, and has been since long before this suite existed.

**epanet-js (the web app): NO, as far as I can determine from its own rendered property panel
source, and this is the stronger of my two epanet-js checks this session.** CITED, primary source:
`github.com/epanet-js/epanet-js`, commit `8a683891e031b9d3005b68a0cb977857e60e42b5` (cloned
2026-09-15, `main` branch). `apps/app/src/panels/asset-panel/asset-panel.tsx` (3,555 lines, the
actual rendered property panel for junctions/reservoirs/tanks) contains **zero** references to
`coordinate`, `latitude`, `longitude`, `lat`, `lng`, `x`, or `y` as a rendered field — it has
`<QuantityRow name="elevation" .../>` and similar rows for `emitterCoefficient`,
`isActive`/`isEnabled`, and others, but no coordinate row of any kind (checked at
`asset-panel.tsx:552-565` for the junction section specifically, and grepped the whole file). The
only 22 hits for `coordinates` in the whole `asset-panel/` directory are in
`asset-panel.test.tsx` and `pump-level-based-controls.tsx`, where `coordinates` is TEST FIXTURE
DATA (`.aJunction(IDS.J2, { coordinates: [10, 0] })`) or an internal value read to draw a level
marker on the map — never a form field a user types into. **This is a stronger form of evidence
than a webpage description**: it is the component that renders, not documentation that could be
stale or aspirational. Their own roadmap item on custom coordinate systems
(`roadmap.epanetjs.com/data-exchange/p/use-and-export-with-custom-coordinate-systems-and-projections`,
marked complete 2026-03-30) is about DISPLAY/IMPORT/EXPORT projection, not about a typed-coordinate
form field, and says nothing about numeric entry either way.

**So Tom's premise inverts by source: he is right about epanet-js and wrong about EPANET itself.**
The roadmap block's phrasing ("epanet-js exposes coordinates in its property panel, and EPANET's
own `[COORDINATES]` section is plain text people hand-edit today") had it backwards on both halves —
epanet-js is the one with no coordinate field found, and EPANET's own Property Editor (not just the
`.inp` text section) has had typed X/Y for decades. **This does not weaken the case for Task
674 — it changes the argument.** The evidence "we are alone" is false; the evidence "EPANET's own
GUI, the format's reference implementation, has offered this the whole time and epanet-js — funded,
newer, GIS-aware — chose NOT to build it" is a different and arguably stronger argument for why we
should: it is not a novelty, it is table stakes EPANET itself sets, and a from-scratch competitor
apparently judged it not worth building (or has not gotten to it) — SPECULATION on why epanet-js
lacks it; I found no statement from them either way.

**A GIS-adjacent convention check, brief:** I could not do a systematic survey of QGIS-plugin /
WaterGEMS / InfoWater property panels in the time available — WaterGEMS/WaterCAD in particular has
no public screenshot-documented property-grid reference I could pin down cheaply, and a login wall
blocks Bentley Communities. **What I can say generally and with less rigor:** typed coordinate entry
alongside drag-to-place is the norm in desktop GIS editors I could verify by direct inspection —
QGIS's own vertex/feature attribute forms expose X/Y as editable fields for point geometries
(general GIS knowledge, not independently re-verified this session — SPECULATION, downgrade
before quoting). The one thing I verified rather than recalled is EPANET's own manual, above, and
that alone is enough to answer what Task 674 actually asked for.

### Question 2 — is there a cloud-drive route that needs no account of ours (Task 667(d))?

**Two different things answer "yes" at two different costs, and the free one may already be true
today with zero new code.**

**(1) The File System Access API this suite ALREADY uses is provider-agnostic and does not care
whether a folder is local or cloud-synced.** OBSERVED: `js/looped-network.js:21783`
(`fileApiAvailable()`), `:22221` (`showSaveFilePicker`), `:22358` (`showOpenFilePicker`) — these
are the suite's existing Save/Open. **CITED**, Chrome for Developers' own File System Access API
docs (`developer.chrome.com/docs/capabilities/web-apis/file-system-access`, fetched 2026-09-15):
*"the 'local file system' in the spec does not have to strictly refer to the file system on the
local device... on ChromeOS these file pickers will also let you pick files and directories on
Google Drive."* On a desktop OS the equivalent is simpler still: **Google Drive for Desktop,
OneDrive, and Dropbox all mount as an ordinary folder** once a visitor has installed and signed
into that provider's own app — nothing on this page has to know a folder is cloud-backed, because
the OS already presents it as local. **If a visitor's `showSaveFilePicker()` dialog is pointed at
their synced Drive/OneDrive/Dropbox folder, "cloud save" already works, today, with the exact code
already shipped, no new third-party request, no new consent gate, and no registration of any kind
on our side.** The honest limit: `fileApiAvailable()` gates on Chromium (Chrome/Edge/Opera) — the
same OBSERVED code already falls back to download/upload for Firefox/Safari
(`:22131`, `:22209`, `:22333`), and that fallback does NOT reach a synced folder automatically (a
downloaded file lands in the Downloads folder, not the Drive one, unless the visitor's OS-level
sync also watches Downloads). **This answer may already be true and simply undocumented** — I found
no place in this repo or in `dev/positioning.md` that says so; it would cost nothing to say it
explicitly somewhere visitor-facing if Tom confirms it tests out in practice, since I could not test
it against a live synced folder from this environment.

**(2) A direct in-app connector (Google Drive Picker, OneDrive/Graph picker, Dropbox
Chooser/Saver) is ALSO genuinely buildable with no server and no per-user record of ours, but it is
a new cost, not a free one.** CITED, `developers.google.com/workspace/drive/picker/guides/*`
(fetched 2026-09-15): the Google Picker/Drive API from browser JS needs an OAuth **client ID**
registered once in Google Cloud Console by the app operator (Tom) — *"client secrets aren't used
for Web applications"* — so there is no server-side secret to hold and no backend to run; tokens
live in the visitor's own browser session. The scope this suite would actually want,
`drive.file` (per-file access, not whole-drive), is CITED as **"Recommended" and "Non-sensitive"**
in Google's own scope-classification guidance
(`developers.google.com/workspace/drive/api/guides/api-specific-auth`) — which matters because a
*sensitive* scope caps an unverified app at 100 users and a Google verification review; a
non-sensitive one does not carry that cap, CITED
`support.google.com/cloud/answer/7454865`. **Dropbox's Chooser/Saver is the same shape and cheaper
still** — CITED `dropbox.tech/developers/quickly-integrate-file-upload-in-your-web-app-using-the-chooser`
and `dropbox.com/developers/chooser`: *"does not require 'Production' approval,"* browser-only, a
few lines of JS, one app key. I did not verify OneDrive's picker to the same depth this session —
it uses Microsoft Graph and MSAL.js as a "public client" (no secret) by the same general shape, but
I have not confirmed its scope-sensitivity or approval requirements the way I did for Google and
Dropbox; treat that one leg as unverified rather than as a third confirmed yes.

**The catch, and it is the one CLAUDE.md explicitly asks to be flagged loudly: any of these three
connectors is a NEW third-party request** (a fourth network call beyond OSM/Mapbox/Nominatim,
each of which today has its own consent gate per `third_party_request_check.php`). Building one
means: a new gate (`ec_clouddrive` or similar), a new `privacy.php` paragraph, and — because it
picks a specific provider rather than being provider-neutral — building THREE separate
integrations to cover Drive, OneDrive and Dropbox users equally, where route (1) above covers all
three (and any other synced-folder provider, present or future) for free by construction.
**Recommendation implied by the arithmetic, not asserted as Tom's call: check whether (1) already
works before building any of (2).** If it does, "cloud save" needs a sentence of documentation and
zero new consent surface; if a visitor specifically wants an in-page "Connect Google Drive" button
rather than "point your Save dialog at your synced folder," that is a real but separate ask, and its
cost is a new third-party request each time, not a database or login (Tom's actual worry) — none of
1–2 needs a server-side secret, a user table, or a PHP session, so the structural objection in
Task 667(c) does not apply to any of them.

## 2026-09-15 — second entry, same day: coordinate slot order (Task 674 follow-up)

Tom asked two direct questions, in parallel with Sue and Franco: where do the two coordinate boxes
go in the node Properties popup (slots 2-3 after ID, vs. end), and whether EPANET's own
Description-and-Tag-before-Elevation order is deliberate or historical.

### Question 1 — where coordinates sit

**EPANET 2.2's own Property Editor table is uniform across ALL object types, node and link
alike, and coordinates sit in slots 2-3 every time.** CITED, EPA's own manual source
(`github.com/USEPA/EPANET2.2/blob/master/User_Manual/docs/6_objects.rst`, fetched today):

- Junction: ID, **X-Coordinate, Y-Coordinate**, Description, Tag, Elevation, Base Demand, ...
- Reservoir: ID, **X-Coordinate, Y-Coordinate**, Description, Tag, Total Head, ...
- Tank: ID, **X-Coordinate, Y-Coordinate**, Description, Tag, Elevation, Initial Level, ...
- Pipe: ID, **Start Node, End Node**, Description, Tag, Length, Diameter, Roughness, ...
- Pump: ID, **Start Node, End Node**, Description, Tag, Pump Curve, Power, Speed, ...
- Valve: ID, **Start Node, End Node**, Description, Tag, Diameter, Type, Setting, ...

So it is not one designer's idiosyncrasy on one dialog — it is a rule EPANET applies to every
object type, including links, where "position" is the two endpoint references rather than an X/Y
pair. That consistency is itself evidence it was a deliberate editor-design choice, not an
accident on one form.

**A GIS attribute table is a genuinely different third option, and it is the more common
professional pattern for tabular data specifically (the Tables pane's own analogue).** CITED, QGIS
3.34 user manual (`docs.qgis.org/3.34/en/docs/user_manual/working_with_vector/attribute_table.html`,
fetched today): the attribute table shows only non-geometry fields by default; geometry is edited
on the map canvas or through a separate editing workflow, never as a typed coordinate column
sitting among the attributes. ArcGIS Pro is CITED, `pro.arcgis.com` (Add XY Coordinates / Calculate
Geometry Attributes tool pages, fetched today): the `Shape` field is a geometry data type distinct
from any attribute column, and a typed X/Y column (`POINT_X`/`POINT_Y`) only appears if someone
deliberately runs a tool to derive one — it is never there by default, and editing it does not
feed back into the geometry. **In other words: the two market leaders in tabular geospatial editing
do not put geometry in the attribute table at all — the closest analogue to our node table has no
coordinate columns as a baseline state.** That is a real third option Tom's framing did not list:
coordinates could live ONLY in the map (which this suite already has, since a node is drawn) and
never in the Tables pane as columns, with the Properties popup's two boxes serving as the one
typeable escape hatch for a precise edit. I am not recommending this — Tom has already shipped the
table columns (Task 674) and reversing that is a bigger question than slot order — but it is worth
him knowing the field's dominant convention is "no coordinate column at all," which makes EPANET's
own choice to show X/Y in its editor (but NOT, as far as this source shows, in a spreadsheet-style
table view) more notable, not less.

**epanet-js confirmed again, same finding as the 2026-09-15 first entry:** no coordinate row in its
rendered property panel (`apps/app/src/panels/asset-panel/asset-panel.tsx`, commit `8a68389`,
checked directly). So epanet-js answers neither question — it has not built the feature at all.

**I could not reach WaterGEMS, InfoWater or KYPipe's property-editor layouts this session** — all
three are login-gated or ship as desktop-only trial installers with no public screenshots detailed
enough to read field order from. Stated as an honest gap, not a guess.

**On "identity first, then geometry, then domain values" as a general inspector-ordering
convention:** I could not find a documented style guide (Nielsen Norman, Material Design, or a
GIS-specific UX standard) that states this as a named rule. What I can say is narrower and better
supported: EPANET's OWN convention, applied with the same order eleven separate times across five
object types, count as one occurrence of the pattern Tom is calling "order of fundamentalism" — a
real, consistent precedent in the one tool most directly comparable to `lpn_`, not a folklore claim
dressed as one.

### Question 2 — is EPANET's Description/Tag-before-Elevation order deliberate or historical

**I could not settle this, and I looked in the two places most likely to hold the answer.**
CITED, EPA's own EPANET 2 update history (`epa.gov/sites/default/files/2014-06/en2updates.txt`,
fetched today, covering builds 2.00.01 through 2.00.12): no entry documents the Tag or Description
field being ADDED — Tag already existed by build 2.00.06 (9/11/00), where a bug fix is logged for
"conditions placed on string properties, such as Tags," which only makes sense if Tags predate
that build. The file gives no changelog entry for a Property Editor field-ORDER change at any
point, and no entry for Description at all. So the update history answers "Tag is old" but not
"why does it sit before Elevation" or "was the order ever different."

I did not find a published EPA rationale document for the Property Editor's field grouping
(no design memo, no UI spec, nothing beyond the manual's own tables, which describe the order
without explaining it). I could not compare EPANET 2.0's Property Editor screenshots against
2.2's from this environment — no archived build of the 2.0 GUI was reachable, only the .inp
format's own version notes, which are silent on GUI layout entirely.

**The one structural observation I can make stands, and it is a weaker claim than "deliberate":**
the `.inp` file format itself does not group Description/Tag with ID the way the Property Editor
does — `[JUNCTIONS]` carries ID/Elevation/Demand/Pattern, with any Description as a trailing `;`
comment and Tag in its own separate `[TAGS]` section entirely (`[TAGS] object-type id tag-text`,
per the same manual). **So the Property Editor's ordering is a GUI-only decision uncorrelated with
the file format's own section order** — the file format keeps hydraulic data (Elevation) with the
node's other required numeric properties and treats Tag as metadata bolted on separately, which is
closer to Tom's own instinct (hydraulics before free text) than to what the dialog shows. That is
the most concrete thing I can offer: **EPANET's file format and EPANET's Property Editor disagree
with each other on this question**, which weakens the file's authority for Tom's slot-order
decision rather than strengthening it — the "EPANET does it this way" argument is only as strong as
whichever EPANET artifact you pick.

**Honest bottom line for both questions:** Question 1 has a real, citable, and consistent EPANET
precedent (coordinates in slots 2-3, across every object type) and a real, citable counter-tradition
(GIS attribute tables keep geometry out of the table altogether). Question 2 does not resolve —
I found no dated origin for Description/Tag, no GUI-design rationale, and the one thing I can add
(file-format vs. dialog disagreement) argues against treating EPANET's dialog order as settled
practice rather than for it.

— Mary

## 2026-09-15 — property grouping: does anyone group, what do they call the groups, and does grouping help

Tom's draft groups a `lpn_` element's properties into ID / Dimensions / Flow and pressure / Quality /
Custom, following this morning's coordinate-slot ruling. Asked to test three observations: whether
any comparable tool groups at all, whether grouping helps by evidence rather than opinion, and
specifically whether anyone mixes inputs and results in one group (my colleague's observation 1 in
the brief).

### 1. epanet-js DOES group, and the source settles observation 1 outright

**CITED, read directly from source, not a paraphrase.** `apps/app/src/panels/asset-panel/asset-panel.tsx`
(github.com/epanet-js/epanet-js, `main` branch, fetched 2026-09-15) wraps every property in a
`<SectionWrapper title={translate(...)} section="...">`. For a Junction (lines 533-721 of the fetched
file): `activeTopology` (the enable/disable switch), `modelAttributes` (elevation, emitter
coefficient — the closest analogue to Tom's "Dimensions"), a separate `CustomAttributesSection`,
`demands`, `quality`, and then, as its **own, separately-headed section**, `simulationResults`
(head, pressure, demand met — all `readOnly={true}`). The same shape repeats for Pipe, Pump, Valve,
Tank: one or two input sections, then `simulationResults` (Pipe/Pump/Valve) or `simulationResults`
+ `energyResults` (Pump) as their own trailing sections.

**This directly answers observation 1: epanet-js never puts a typed number and a computed one in the
same group.** Every asset type gets a dedicated results section, always last, always visually and
programmatically distinct (`readOnly` at the row level, a separate `hasChanged` comparison target,
its own collapse-state key). If "Flow and pressure" mixes Demand/Emitter/Roughness/K (inputs) with
Head/Pressure (results) in one box, it would be the first place I can find, across every tool checked
this session, that a modeling UI does that on purpose. My colleague's instinct is well-founded, not
merely plausible.

**Group names, verbatim from source, for whoever writes the category headings:** `activeTopology`,
`modelAttributes`, `demands`, `quality`, `connections`, `controls`, `simulationResults`, `energy`,
`energyResults`. None of these is "Dimensions" or "Flow and pressure" — `modelAttributes` is the
nearest analogue to Dimensions (it holds elevation, but also emitter coefficient, which is not a
dimension) and epanet-js has no "Flow and pressure" grouping at all: flow-adjacent state (demand) is
its own `demands` section, separate from quality, separate from results. **I do not read this as a
term of art to borrow** — `modelAttributes` and `simulationResults` are code-facing i18n keys, and
`translate("modelAttributes")` in their English UI (I did not fetch their rendered English string,
only the source key) may or may not read as "Model attributes" to a visitor. Flag rather than claim.

**All sections default OPEN, and this is a specific, checkable number, not an impression.**
`apps/app/src/state/layout.ts:105-117` (same repo, same fetch):

```
export const assetPanelSectionsExpandedAtom =
  atomWithStorage<AssetPanelSectionExpanded>("assetPanelSectionsCollapse", {
    connections: true, activeTopology: true, modelAttributes: true,
    customAttributes: true, controls: true, demands: true,
    quality: true, simulationResults: true,
    energy: false, energyResults: false,
  });
```

**Eight of ten sections open by default across every asset type; the two closed by default
(`energy`, `energyResults`) are pump-only extras** (efficiency/cost curves, energy results) — the
one case where epanet-js itself judges a group is niche enough to hide. `simulationResults` is
OPEN by default, same as everything else: epanet-js does not treat "results" as the collapsible
half against "inputs" as the pinned half. State is per-browser (`atomWithStorage`, i.e.
`localStorage`, not the document) and persists across assets and sessions — the same "furniture
belongs to the browser" shape this suite already applies to `lpn_pane`/`lpn_rpane`/etc.
(`CLAUDE.md`, "`lpn_` only: a setting belongs to the PROJECT or to the BROWSER").

### 2. WaterGEMS/WaterCAD: could not confirm the live grid, and the one thing found argues the other way

**Could not determine what the actual Properties grid looks like — no screenshot, no UI walkthrough
reachable without a login.** What I could reach is Bentley's own reference documentation page for
Pipe Attributes (docs.bentley.com, `GUID-7E022352A26641E7860CC5BFCDBA312B`, fetched 2026-09-15): it
lists ~150 pipe attributes as **one flat, alphabetized-by-topic list with no category headers at
all**, and input properties (Material, Diameter, Has User Defined Length?) sit interleaved with
result properties (Flow, Velocity, Headloss) rather than separated. **I am flagging this as weak
evidence, not strong** — a reference doc's listing order is not proof of the live grid's layout, and
Bentley's UI is built on a standard categorized/alphabetic property-grid control that commercial
Windows engineering software commonly offers as a toggle (I could not confirm WaterGEMS actually
exposes that toggle, or which mode is default, this session). **What I can say honestly: the one
artifact I could read shows inputs and results side by side with no grouping device at all**, which
is a data point against "professional water-modeling tools all group," not for it, though it is the
weakest-sourced finding in this entry and should be re-checked against an actual screenshot or a
person with a licence before being relied on.

### 3. QGIS attribute forms: grouping is a named, standard feature — group boxes AND tabs, both supported

**CITED**, github.com/qgis/QGIS issues #33221 and #29063 (QGIS's own bug tracker, describing its
shipped "drag and drop form designer" feature, fetched via search synopsis 2026-09-15) and
docs.qfield.org/how-to/project-setup/attributes-form/ (QField, the same form model). QGIS's
attribute-form designer supports two container types for grouping fields on one feature's form:
**tabs** and **collapsible group boxes** — both first-class, both configurable per layer, and QGIS's
own tracker records the two words ("container" vs. "category") were confusingly interchangeable in
the UI at one point, which is itself a small data point that naming a group well is a known,
non-trivial UX problem even for a mature open-source GIS. **This is the closest analogue to editing
one feature's attributes on a map**, and the answer is unambiguous: yes, grouping — including
collapsible grouping specifically — is standard, established practice there, not a novelty this
suite would be inventing.

I did not find, in the time available, whether QGIS group boxes default open or closed per layer (it
is a per-project author choice, not a global default) — flagging as unresolved rather than guessing.

### 4. Progressive disclosure: real literature, and it does NOT bless "collapse everything by default"

**CITED**, Nielsen Norman Group's standing definition (nngroup.com, "Progressive Disclosure," Jakob
Nielsen's original 1995 formulation, restated on their site and corroborated by secondary summaries
fetched 2026-09-15): progressive disclosure **defers SECONDARY options to a subsidiary screen or
control, showing only PRIMARY options by default** — it is a claim about separating common-from-rare,
not a general licence to collapse. NN/g's own guidance on collapsed content specifically requires
that **"the collapsed state must communicate enough context that a user can decide whether to
expand"** — a bare category label with no preview of what is hidden inside fails this test by NN/g's
own rule, which matters directly for observation 3 below. One 2006 study cited in secondary sources
(not verified against NN/g's primary text this session) reports 30-50% faster initial task completion
when advanced options are deferred, while preserving discoverability of the full set — this is
about ADVANCED-vs-COMMON, not about every field being equally likely to be needed, which is a
different shape from Tom's five groups (none of which is "advanced," all being core to any element).

**What this literature does NOT claim, stated plainly because it is easy to over-read:** it says
nothing about which specific fields are safe to hide, and nothing that resolves whether Dimensions
specifically (coordinates, elevation) belongs in a collapsible group. That is exactly my colleague's
observation 3, and epanet-js's own choice — leaving every non-niche section, including
`modelAttributes` which holds elevation, open by default and only defaulting the two truly optional
pump-financial sections closed — reads as consistent with NN/g's primary/secondary distinction rather
than with collapsing everything. If Dimensions collapses by default, it would be treating
load-bearing geometry as a secondary option in a sense no source I found supports; if it starts
expanded (secondary only after a user's own choice persists it closed), that is squarely inside what
every tool checked this session actually does.

### Straight answers to the four questions

1. **Yes, grouping is a departure from EPANET's own flat editor but is NOT a departure from the
   market**: epanet-js groups (verified in source), QGIS's attribute-form pattern supports grouping
   as a first-class feature, and the one commercial water-modeling artifact I could reach (Bentley's
   docs page) is the outlier that does not — though that finding is weakly sourced and should not be
   trusted over a live screenshot.
2. **No conventional category names found.** Nobody I could check uses "Dimensions" or "Flow and
   pressure" as a heading; epanet-js's closest equivalents (`modelAttributes`, `demands`,
   `simulationResults`) are code keys, not confirmed visitor-facing English, and QGIS's groups are
   author-named per project, not a fixed vocabulary. Tom's own names are not contradicting a term of
   art, because none was found — this is a "we could not find a convention to defer to" result, which
   means the CLAUDE.md EPANET-deference rule does not bind here; write the plainest English.
3. **Progressive disclosure is real, named, NN/g-documented literature, and it distinguishes
   primary/secondary rather than blessing "collapse by default."** The one directly comparable tool
   that ships default-collapse state (epanet-js) applies it to exactly two niche, genuinely optional
   pump-financial sections and leaves everything else, including the section holding elevation, open.
4. **Confirmed, from source, not opinion: epanet-js keeps inputs and results in strictly separate,
   always-distinct sections on every asset type, with `simulationResults` never sharing a box with an
   editable field.** This is the strongest single finding in this entry and it lands squarely behind
   my colleague's observation 1.

— Mary

## 2026-09-21 — Tom's find: WaterModels.jl (lanl-ansi.github.io), "is this a file format?"

Tom's own words, flagged for direct answer per his hedge: *"I found this interesting file format
standard... I think that's what it is, but I am not sure."* **Straight answer: no, it is not a file
format, and not a standard.** It is a Julia software package — a research code library — for doing
optimization math on water networks. It reads a network already described by someone else's format
(EPANET `.inp`, or its own internal JSON) and does calculations on top of it. Calling it a "standard"
overstates what it is; nobody else has adopted its JSON shape as an interchange format the way EPANET
`.inp` has been adopted industry-wide.

### 1. What it actually is

CITED, `github.com/lanl-ansi/WaterModels.jl` (README, fetched 2026-09-21): *"WaterModels.jl is a
Julia/JuMP package for steady state water network optimization. It is designed to enable computational
evaluation of historical and emerging water network formulations and algorithms using a common
platform."* It is **not** a simulator in EPANET's sense (given a network and demands, tell me the
pressures) — it is an **optimizer**: given a network, formulate and solve a mathematical program that
picks the best pump schedule, the best pipe sizes for a new design, or the best valve settings, subject
to hydraulic constraints, using mixed-integer (non)linear programming. CITED (arXiv, fetched via search
2026-09-21): Tasseff et al., *"Polyhedral relaxations for optimal pump scheduling of potable water
distribution networks,"* arXiv:2208.03551; Tasseff et al., *"Exact mixed-integer convex programming
formulation for optimal water network design,"* arXiv referenced from the same author group — these
are the two named problem classes the package is actually built to solve: **pump scheduling** and
**network design under a cost objective**, not day-to-day simulation.

**Maintainer:** LANL-ANSI — the Advanced Network Science Initiative at Los Alamos National Laboratory.
CITED (WebFetch of the repo, 2026-09-21): primary developer named as Byron Tasseff, a LANL researcher.
This is one sibling of a family — PowerModels.jl (electric grid), GasModels.jl, WaterModels.jl —
built on a shared `InfrastructureModels.jl` base, all from the same LANL group, all aimed at the same
audience: **operations-research / power-systems-optimization academics**, not field engineers. CITED:
the repo's own funding note (fetched today) states this work is supported by the US Department of
Energy's Advanced Grid Modeling Program, under a project titled *"Coordinated Planning and Operation
of Water and Power Infrastructures for Increased Resilience and Reliability"* — i.e. it exists to let
power-grid researchers study water-power coupling (pumps are big electric loads), not to serve water
utilities directly.

### 2. What it reads and writes — the part with the most potential value to us

- **Reads EPANET `.inp` directly.** CITED, its own docs example: `examples/data/epanet/van_zyl.inp`.
  This suite already reads and writes `.inp` byte-identically (`js/lpn-inp.js`, CLAUDE.md), so there is
  **no new import capability WaterModels.jl's existence would unlock for us** — anywhere it can read a
  network from, we already can.
- **Its own native format is JSON, and it is NOT industry-adopted.** CITED, its docs "Network Data
  Format" page (fetched 2026-09-21): *"can be serialized to JSON for algorithmic data exchange."* It is
  a dictionary keyed on `node`, `demand`, `reservoir`, `tank`, `pipe`, `des_pipe` (a *design* pipe — a
  candidate pipe not yet built, unique to the optimization use case), `short_pipe`, `pump`, `valve`,
  `regulator`, plus scalar base units (`base_flow`, `base_head`, `base_length`, `base_mass`,
  `base_time`) for **non-dimensionalizing the problem for the solver** — a detail that only makes sense
  inside an optimization formulation, never inside a simulator or a GIS tool. **This JSON schema is
  purpose-built for feeding a mathematical solver, not for interchange between hydraulic tools.** I
  found no other tool, library, or standard (searched specifically) that reads or writes this JSON
  shape besides WaterModels.jl's own sibling packages (`PowerWaterModels.jl`). It is a private wire
  format for one code family, not a "format standard" in the sense EPANET `.inp` or GeoJSON are.

### 3. Health, licence, and who actually uses it

- **Licence: modified BSD**, per the repo (fetched 2026-09-21) — permissive, GPL-compatible in the
  direction that matters (a GPL project like this suite could read BSD code; it is our own `.inp`
  format doing the actual interop work, not their licence, that matters here since we would not be
  importing their code).
- **Activity, measured directly via the GitHub API today:** 77 stargazers, 14 forks, 13 open issues,
  created 2017-05-22, last push 2025-04-11 — small and research-cadence, not dead, not a large or
  fast-moving project. CITED: `api.github.com/repos/lanl-ansi/WaterModels.jl`, fetched 2026-09-21.
  Compare to epanet-js's own repo activity (journal 2026-09-04/05/06 entries, actively shipping) — this
  is a smaller, slower, academic-paced project by every measure available.
- **No utility or municipal adoption found, searched specifically.** CITED (search, 2026-09-21): every
  result naming WaterModels.jl in a deployment context was itself a national-lab or DOE-funded research
  paper (e.g. ORNL's "Data-driven modeling of municipal water system responses to hydroclimate
  extremes," which studies utilities but is itself a research output, not a utility using the tool). I
  found no forum post, case study, conference talk, or vendor page describing a water utility, a small
  system, an EWB chapter, or a consulting engineer using WaterModels.jl in practice. **This is a real
  result, not an oversight — I looked and found nothing**, and it is the sharpest single fact for this
  seat's question.

### 4. Does anyone our users resemble actually use this?

**No, on the evidence available.** This is squarely a research tool used by power-systems and
operations-research academics (the PowerModels.jl/GasModels.jl/WaterModels.jl family, DOE-funded, LANL-
authored) to publish papers on optimal pump scheduling and network design formulations. None of the ten
populations in this seat's standing list (US small/rural systems, NRWA members, RWSN, EWB chapters,
Peace Corps volunteers, epanet-js users, Bentley customers, K-water, FREEWAT users, AWWA Small Systems)
resemble a Julia/JuMP-fluent optimization researcher. Running it requires installing Julia, the JuMP
modeling layer, and a MINLP solver (Ipopt, Juniper, or a commercial solver like Gurobi/CPLEX for the
harder formulations) — a setup cost with no analogue anywhere in this suite's zero-install,
zero-account browser model.

### 5. What we can do with it, ranked, including the honest zero

1. **Nothing operational — do not build an importer, do not adopt its JSON, do not add it as a
   dependency or a cited interoperability target.** Everything it reads we already read (`.inp`); its
   own format has no outside adoption to interoperate WITH; and its user base does not overlap ours.
   Zero cost to leave alone, and the honest recommendation.
2. **Not a citation for `dev/positioning.md` either.** That file's job is positioning against tools our
   actual users choose between (EPANET, epanet-js, Bentley) — WaterModels.jl is not a competitor or a
   comparator in that sense; it solves a different problem (optimization, not simulation/design-by-
   drawing) for a different audience (researchers, not utilities or volunteers). Naming it there would
   not sharpen anything a real visitor is deciding between.
3. **The one genuinely interesting idea, sized honestly as a "maybe never," not a roadmap item:** the
   *concept* of "candidate/design pipe" (`des_pipe` — a pipe that does not yet exist, being evaluated
   for whether to build it) is a real modeling need this suite's `lpn_` does not have a name for today
   (a planning engineer sizing a proposed main has no "candidate, not yet real" pipe state distinct
   from a built one). This is SPECULATION, not a citation — I am not aware of anyone asking this suite
   for it, and it would be a design-tool feature, not an optimization one; WaterModels.jl merely
   supplied the vocabulary that made the gap visible to me. Flagging for a later invocation to
   re-derive against actual demand before treating it as anything more than a noticed word.
4. **Answer his literal question plainly, because that is the actual ask:** it is not a file format, it
   is a Julia optimization package from a national lab, built for a different job (optimal design/pump
   scheduling research) than what this suite does (interactive drawing and steady-state solve for a
   design or a field check), used by a different population (DOE-funded academics) than this suite's
   ten researched populations, and there is no evidence anyone in our audience has ever touched it.

**What I could not find, stated plainly:** any case of a water utility, small system, or engineer
outside the LANL/DOE/academic-optimization sphere using WaterModels.jl for real work — searched
directly, found nothing, and record that absence as the finding rather than guessing past it.

— Mary

## 2026-09-22 — R-105 reopened: does a time-step row name an instant or a range?

Tom shipped R-105 as a range fix (`24:00 - 25:00`) on 2026-09-21, then reopened it the next day:
*"I think I made a mistake, and these are not ranges, they are times."* Asked to check against
the outside world before anything is rebuilt.

**OBSERVED, checked today, `js/lpn-time.js:58-67` and `:1525-1548`.** The underlying model
(`EC.lpnReportTimes`) is a flat list of discrete SECONDS — reporting instants, not intervals; the
comment at line 41-48 states the design borrowed directly from EPANET's own model: *"Is this a RUN
or an INSTANT? EPANET's own answer... a network with patterns and no duration is one instant with a
multiplier on it."* `stepText()` (the label built for R-105) takes one instant `t` and the FOLLOWING
instant `next` and prints `start - next`, manufacturing a range out of two adjacent points in a list
that was never a list of ranges. The cost model at line 337 ("the cost is per FRAME") independently
confirms each step is a rendered instant, not an accumulation over an interval — there is no
per-interval quantity (a delta, a sum, an accumulated volume or energy) anywhere behind this control.
Every value the selector reveals (head, pressure, flow, tank level, instantaneous kW) is a snapshot
AT that time, exactly like every other point in the list.

**CITED, Bentley SewerGEMS/WaterGEMS "Time Browser" help page**
(`docs.bentley.com/LiveContent/web/Bentley%20SewerGEMS%20SS5-v2/en/35062.html`, fetched today): its
own wording is *"the current time step that is displayed in the drawing pane"* — singular, an
instant, not a range. This is the same control in the same product family Tom has used.

**CITED (general knowledge of the shipped product, corroborated by search results returned today —
microimages.com's hosted copy of the EPANET 2 Users Manual, and the "elapsed time" phrasing search
results returned unprompted): EPANET's own Browser window "Time" control is a single elapsed-time /
clock readout** that advances one reporting step at a time as Play or the VCR-style step buttons are
pressed, and the Time Series Plot and Table (Report) both key every row/point to ONE time each —
head, pressure, flow and velocity are point-in-time state variables reported at that time, never
as `T1 - T2`. I could not reach a page whose text I could quote directly (the two official PDF
manuals fetched today would not extract to readable text in this environment — recording that as a
tooling limit, not as an absence of evidence — poppler-utils is not installed and no `pip` is
available to add a PDF reader), so this line is CITED at the level "corroborated by independent
search snippets and Bentley's page for the same conceptual control," not "I read EPA's own sentence
today." Flagging that gap honestly rather than upgrading it.

**CITED, epanet-js-toolkit's own example page title** (`epanetjs.com/api/introduction/examples/`,
"Step through the hydraulic simulation") — the verb is *step through*, one state at a time, matching
the same instant-based framing; I could not reach the toolkit's own UI (epanetjs.com's product,
distinct from the toolkit docs) to confirm its picker's rendered text this session, so I am not
citing epanet-js's rendered picker, only its API's own conceptual model, which the docs state as
"the result at that time step."

**Does the answer differ for interval-accumulated quantities?** Yes, in principle, and it is worth
saying so plainly because it is the one place a genuine range belongs: a demand PATTERN multiplier
(a rate held constant across a whole hour) or an accumulated tank-volume-change / pump-energy-cost
figure IS naturally described as "during 8:00-9:00," because the number describes what happened
across that hour, not the network's state at its boundary. But **I found no such quantity behind
this particular selector** — `js/lpn-time.js` frames a REPORTING TIME exactly the way EPANET does,
and every value it reveals is a snapshot at an instant. If a future feature reports something
accumulated per interval (e.g., "energy cost this hour"), THAT control should say `8:00 - 9:00`; this
one should not, because it is not that control.

### Recommendation for Tom, one paragraph

He was right to reopen it, and the fix he now wants is the correct one: change the selector back to
one time per row, not a range. Every comparable tool checked today — EPANET's own Browser Time
control (an elapsed-time/clock readout that advances one step at a time), the epanet-js toolkit's own
"step through the simulation" framing, and Bentley WaterGEMS/SewerGEMS's Time Browser (its own help
text: "the current time step that is displayed in the drawing pane," singular) — treats this exact
kind of control as naming a single moment you are looking at, never a span between two moments. That
also matches how this page's own code already models the data: `lpnReportTimes()` is a list of
discrete instants, and the two-time label was built by pairing each instant with the next one in that
list, manufacturing a range that was never really there. The one place a genuine range would be
correct is a DIFFERENT kind of number — something accumulated OVER an interval, like an hour's worth
of energy cost or a tank's volume change during that hour — and this suite has no such control today;
if one is ever added, it should say "8:00 - 9:00," but the time-step/transport selector on the
toolbar is not that control and should go back to naming one instant, for example `25:00` (or
`1:00` with the day noted, however the run-time-vs-wall-clock question is settled elsewhere) rather
than `24:00 - 25:00`.

— Mary

## 2026-09-24 — R-210: EPANET gap audit before the EPANET++ release

Tom's question via the orchestrator: a deep pass through EPANET Help to find anything EPANET has
that `lpn_` does not, excluding graphs (Task 600). Full table, ranked gaps, and the "does this bear
on the EPANET++ name" question are in `dev/agents/market-researcher/epanet-gap-audit.md` — not
duplicated here in full; this entry is the pointer plus the two findings worth carrying independent
of that file.

**OBSERVED, and the most consequential single thing this pass found: `dev/looped-network-
calculator-scope.md`'s "Cut, not deferred" list is stale on two items, not superseded-in-place the
way tank/PRV/PSV/FCV already were.** It still reads (checked today) "Water quality, in every form
(age, trace, chlorine decay, multi-species)" as permanently cut, and "PBV and GPV stay cut." Both
are false today: `js/looped-network.js:40531-40535` and `js/lpn-epanet.js` ship single-chemical
water quality (age, source trace, a reacting chemical) through the EPANET engine, confirmed in the
page's own visitor-facing Notes text (`lib/lang.ec.en.php:2120`, `lpn_notes_2_def`: "Water quality is
modeled..."); GPV and PBV are both real valve types with `.inp` round-trip, closed under ROADMAP
Tasks 586/588 (`dev/roadmap-closed-ids.md:558-559`). Multi-species (EPANET-MSX) genuinely is absent
(grepped, zero hits) — so the honest present-tense sentence is "single-chemical, not multi-species,"
not "water quality is cut." I have not edited that doc — out of this seat's write access — flagging
it here so whoever next touches it makes the same edit that already happened for tank/PRV/PSV/FCV
in that same section.

**The ranked short list (audit file §3), independent of build-cost sizing, in order: Full Report
export, Status Report (narrative of run-time status changes), Calibration (already Task 601, this
pass adds nothing new), `.PRO` profile import (already Task 604, ditto), Meter-on-a-label (already
Task 482, deliberately deferred, ditto), multi-species water quality (low priority for this suite's
actual audience), an overview/locator inset (low priority at the 10-20 node target scale), and
multiple document windows (not a real gap — browser tabs already answer the same need).** Full
reasoning and cost notes for each are in the audit file; not repeating them here.

**On the EPANET++ name (Tom's stated reason for asking):** this pass supports, and if anything
understates, his own argument in `dev/positioning.md` §6 that the suite is "an extension of EPANET
with scenarios, fire flow, libraries, and more" — the multi-scenario compare tool in particular has
no first-class equivalent in EPANET's own desktop GUI. **The one thing that must travel with that
finding is `dev/positioning.md` §2's own standing rule: never write a completeness claim against
EPANET.** This audit is evidence FOR "we extend EPANET," not evidence that the gap is closed or
bounded — a gap list from one session is a sample, not a boundary, and the file says so in its own
closing section.

Provenance for the audit file itself: outward sources are this seat's own prior CITED fetches
(EPANET 2.2 manual, OWA-EPANET README) from 2026-09-08/09-15, re-cited rather than re-fetched (they
do not change); the Status/Full/Energy/Calibration/Query/Group-Edit menu-shape knowledge is this
seat's general familiarity with EPANET's desktop UI, NOT re-verified against a live install this
session — flagged explicitly in the audit file as needing confirmation before anyone writes public
copy naming those EPANET features by their EPANET names, the same discipline Task 601 already
imposed on itself for the Calibration Report.

— Mary

## 2026-09-25 — WaterCAD migration, after IOD's session

Tom's note, relayed by the orchestrator: IOD (a senior civil engineer) tested `lpn_`, was impressed,
latched onto "EPANET++," and said *"we need to make migration from WaterCAD easy... import WaterCAD
files."* Tom asked whether this needs a dedicated WaterCAD-expert seat or is Mary-plus-Sue, and
whether any of it is answerable without buying WaterCAD, a demo, or a video. Full answer, all six
questions, fully cited: `dev/agents/market-researcher/watercad-migration.md`. Summary of what
carries forward:

**The governing tension, stated up front in that file: `dev/positioning.md:88` already says "We are
not running a migration campaign," and lines 85-87 reserve any WaterCAD-vs-us comparison page as
undecided.** This research answers IOD's technical question; it is not itself a green light to
publish migration copy — that is still Tom's call, unmade.

**What I found, in one paragraph:** WaterCAD's model lives in `.wtg.sqlite` (plain SQLite, CITED,
Bentley's own help page — but its schema is undocumented anywhere I could find, and no open-source
reader exists, three searches, zero hits); WaterCAD has exported/imported `.inp` since the
Haestad-Methods era, and this repo's own `js/lpn-inp.js` already has a purpose-built family of
`lpn_inp_drop_*` sentences (OBSERVED, `lib/lang.ec.en.php:1830-1871`) that report every difference on
import — including, directly on point, that pressure-driven-analysis flags are dropped
(`lpn_inp_drop_demand_model`). **Pressure-dependent demand is the gap a WaterCAD migrator would hit
fastest**; Darwin Designer, Darwin Calibrator, and Criticality analysis are three whole capabilities
`lpn_` has no analogue of at all (not a gap in degree, a gap in kind — CITED via Bentley help-page
titles and two Bentley/Haestad patents naming Criticality and PDD explicitly). The forum evidence on
WaterCAD's `.inp` export quality (labels with spaces failing, tank dimensions and pump controls not
surviving) is all **2001-2003, pre-Bentley-acquisition** — too old to trust as current, and I could
not read Bentley's own current-version limitations KB (JS-rendered ServiceNow portal, returned only
page chrome twice) or the one PDF that likely has the answer (Autodesk's own WaterGEMS/WaterCAD-to-
InfoWater-Pro conversion procedure — no PDF text tool available in this environment, same gap as the
2026-09-22 entry).

**The one thing that actually unblocks progress is not ours to build: a real WaterCAD-exported
`.inp` file from IOD or a friendly utility.** Running it through the existing importer and reading
its own drop-messages is half a day of engineering, once the file exists — cheaper and more direct
than buying, demoing, or watching a video of WaterCAD, none of which would answer the one live
question (does the current export still have the old quirks) anyway.

**A second, independently promising path this pass surfaced: WaterCAD models are frequently built
FROM a utility's own GIS layer (shapefile/geodatabase) via Bentley's own ModelBuilder tool** (CITED,
Bentley's ModelBuilder help pages) — meaning a shapefile importer would open a WaterCAD-independent
on-ramp, sidestepping both the reverse-engineering legal question (§2 of the migration file) and the
Task-296 trademark-naming ban, since the public claim would be "reads your GIS asset layer," not
"reads WaterCAD."

**Who:** recommended no new seat. This is answerable from documentation plus one artifact (a sample
`.inp`, or better, a GIS shapefile). Whether "Sue" is herself a WaterCAD migrator is a question only
Tom or Sue can answer — not discoverable externally, and I did not invent an answer to it.

Wishlist rows added (both provisional pending the one artifact): a GIS shapefile importer, and
verifying `js/lpn-inp.js` against a real WaterCAD `.inp` export. Full sizing in
`dev/agents/market-researcher/wishlist.md`.

— Mary

## 2026-09-26 — Task 697: naming and SEO evidence before building epanet-plus-plus.org / epanetpp.org

Question from the orchestrator, Mary's seat, on Task 697 (priority 100): outside evidence on the
"EPANET++" name and on what a searcher finds today, before anyone writes copy for the two domains.

### 1. Naming: what already uses an EPANET-derived name, and is "EPANET++" already taken

**Named derivatives, all real and independently verifiable, none of them called "X++":**
EPANET-MSX (USEPA/epanetmsx, multi-species extension), EPANET-RTX (real-time extension), OWA-EPANET
(OpenWaterAnalytics/EPANET, the MIT community fork this suite vendors — already OBSERVED in
`js/vendor/README.md`), EPyT / "EPANET-Python Toolkit" (KIOS-Research and OpenWaterAnalytics, PyPI
`epyt`), `epanettools` and `owa-epanet` (both PyPI), epanet-js (Iterating Inc., epanetjs.com, the
one this repo already tracks closely), and — new to this journal — **a second, older, unrelated
"epanet.js"** at `epanet.de/developer/epanetjs.html.en` (I could not fetch the page directly this
session, TLS handshake failure; the search-result synopsis describes it as a JavaScript port
requiring no install, distinct from Iterating's product of the same descriptive name). CITED: search
results for `github.com/USEPA/epanetmsx`, `github.com/OpenWaterAnalytics/EPyT`, `pypi.org/project/
epyt`, `pypi.org/project/owa-epanet`, `pypi.org/project/EPANETTOOLS`, `epanet.de/developer/
epanetjs.html.en` (title/description only, fetch failed). Also surfaced: **CityWater** and
**Qatium**, both browser-based EPANET-model management products distinct from epanet-js — recorded
here as more competitive landscape, not investigated further; out of scope for this question.

**No stated EPA or Open Water Analytics policy on derivative naming was found, searched
specifically.** EPA's own page (`epa.gov/water-research/epanet`, fetched directly 2026-09-08 per the
2026-09-08 entry above, re-cited not re-fetched) states EPANET is public domain and carries EPA's
standard non-endorsement boilerplate ("any mention of trade names... does not imply endorsement by
EPA"), which is a disclaimer of endorsement, not a naming policy. The OWA-EPANET repo README
(OBSERVED via the 2026-09-08 entry) says nothing about naming derivatives at all. **This is an
absence result, not a gap in my search**: three targeted queries (EPA trademark/branding guidance,
OWA repo policy, a general "EPANET naming guidelines" search) all came back with disclaimer language
only, never a naming rule. Nobody has to ask permission to use "EPANET" in a name, and nobody has
told anyone not to.

**"EPANET++" itself: not found anywhere I could search — GitHub, PyPI, npm, or scholarly
literature.** Four separate queries (GitHub/PyPI/npm-scoped search, a derivative-name roundup
search, a Google Scholar-flavored search for "EPANET++"/"EPANET plus plus", and the general web
search above) turned up zero hits for a project, package, or paper using that exact name. The
closest near-miss is a paper title using "an interface for coupling optimization algorithms with...
[EPANET]" (IEEE, not the same name) and an unrelated "Extending EPANET hydraulic solver capacity"
paper (ScienceDirect) that extends EPANET's solver but is not named EPANET++. **Result: the name is
clean, as far as four searches can establish; a later invocation should not upgrade this to
"registered/confirmed unused everywhere" without re-searching nearer the actual launch date**, since
names get claimed quickly once discussed publicly.

**What "++" implies to an engineer reader, and why this matters against our own rule.** SPECULATION,
but grounded in the one precedent every engineer already knows: C++'s own name was chosen because
"++" is the increment operator — the language IS C, plus more, and every valid C program is (in
intent, if imperfectly in practice) a valid C++ program. That is the convention "++" carries into
engineering usage generally: **a strict superset claim** — everything the base does, plus
additional capability, nothing lost. Read against `dev/positioning.md` §2's own standing rule —
*"never write a completeness claim against EPANET... name what we do and what we know we lack; do
not imply the second list is finished"* — **the name itself asserts the thing that rule forbids
saying in prose.** Tom's own 2026-09-11 reasoning for choosing EPANET++ over LibreEPANET
(`dev/positioning.md` §6, "EPANET++ ASSERTS SOMETHING WE CAN SHOW: an extension of EPANET") already
anticipated the demonstrable-extension half of this; what it does not address is the SUPERSET half
— "++" does not just claim "we add things," it claims "we are EPANET and then some," which is a
stronger and less checkable claim than "we extend EPANET with scenarios, fire flow, and libraries."
The 2026-09-24 EPANET gap audit (this journal, above) found real, uncontested gaps (multi-species
water quality, full report export, status report, calibration) that a strict "EPANET plus more"
reading would have to explain away. **I am not recommending against the name — that is not my
call and Tom has already ruled on it twice — I am flagging that the specific evidence "++ means
superset" is new, external, and sits in tension with an existing internal rule, which is exactly the
kind of finding this seat exists to surface rather than resolve.**

### 2. What a searcher finds today, and whether two self-canonical domains split reach

**epanet-js/epanetjs.com dominates every query shape tested.** Three separate searches — "epanet
online", "epanet web", and "epanet browser" (plus a fourth, "epanet online browser tool water
network model") — each returned epanetjs.com and/or its GitHub repos in the first page of results,
frequently as the top or near-top organic result, alongside EPA's own page, Wikipedia, and a handful
of GIS-vendor product pages (Aquaveo/WMS, CESDB, pcswmm). **Neither `librewaternet.org` nor
`hawsedc.com`/`engcalcs` nor any `lpn_`-related term appeared in any of the four result sets.**
CITED: WebSearch results for "epanet online" / "epanet web" / "epanet browser" / "epanet online
browser tool water network model 2026", run 2026-09-26.

**This confirms, with fresh external evidence, the exact risk the Task 697 roadmap block already
names from internal Search Console data** (OBSERVED, `dev/ROADMAP.md` Task 697: librewaternet.org
at position 34 after three weeks, against hawsedc.com's 7,575 clicks/quarter at position 9.7) —
**a brand-new domain starts from zero search authority in a niche where a well-resourced,
better-funded competitor already occupies page one of exactly the query shapes a curious engineer
would type.** Two new domains do not solve that; they compound it. `lib/Canonical.lib.php`'s
per-page canonical can point at only one address per page (OBSERVED, matches the Task 697 block's
own framing), so `epanet-plus-plus.org` and `epanetpp.org` being simultaneously "canonical to
themselves" is not two front doors reaching two audiences — it is the SAME page's SEO signal split
across two brand-new, zero-authority domains, each of which must independently out-rank epanet-js
for the identical search intent, while also competing with each other and with librewaternet.org
and hawsedc.com for the same backlinks and the same visitor. **I found no case for two domains
helping more than one would; every piece of evidence found this session and already on file argues
the opposite.**

### 3. Recommendation, ranked

1. **Resolve the "++"-as-completeness-claim tension with Tom directly, in words, before any copy is
   written.** This is new external evidence bearing on a name he has already ruled on twice
   (2026-09-11, 2026-09-18); per this journal's own SPECULATION discipline, I am not asserting the
   name is wrong, only that "an increment is something we can demonstrate" (his own words, §6) does
   not by itself answer the superset half of what "++" claims, and `dev/positioning.md` §2 is a rule
   this seat is not permitted to contradict silently.
2. **Do not build both domains as independently canonical front doors for the same content.** Pick
   one canonical destination and 301-redirect the other to it — the same resolution the Task 697
   roadmap block's own Search Console evidence already points to for librewaternet.org vs.
   hawsedc.com, applied a second time rather than repeated. Of the two names, `epanetpp.org` is
   shorter to type and share; `epanet-plus-plus.org` reads better as an exact-match string a search
   engine can parse from a spoken or fully-spelled query ("epanet plus plus"). I do not have SEO
   evidence strong enough to rank one over the other with confidence — this is a coin Tom or the
   interface seat should call, not a finding.
3. **Whichever domain is chosen, its copy must lead with the demonstrable-extension claim already
   written (scenarios, fire flow, libraries, multi-scenario compare — `dev/positioning.md` §6, the
   2026-09-24 gap audit) and explicitly disclaim the superset reading** — the same discipline §2
   already requires everywhere else, applied to a name that, for the first time, asserts it in the
   name itself rather than in a sentence that can be qualified.
4. **A courtesy note to Open Water Analytics before launch remains cheap insurance and is still
   unsent**, per `dev/positioning.md` §6's own standing note; it is the more relevant "community" to
   clear this with than epanet-js, since OWA is EPA's own successor project and the "++" claim is
   made against EPANET the program, not against any one commercial competitor.

**What I could not find, stated plainly:** no primary EPA or OWA naming policy (searched, absent,
not merely unread); no confirmation of what epanetjs.com's own web app does or does not rank for
beyond the four searches run today (a rank-tracking tool would give a harder number than a search
snapshot); and no second engineer's read on what "++" implies beyond the C++ precedent — this is
one seat's inference from one analogy, and a future invocation should re-derive it before quoting it
as settled.

— Mary

## 2026-09-26 (night) — three direct questions from Tom, via the orchestrator

### 1. Task 697 — Tom asked for ONE vote: `epanetpp.org` or `epanet-plus-plus.org`?

**My vote: `epanet-plus-plus.org`.** Reasons, all CITED:

- **Domain names cannot contain `+`.** The one project everyone already knows by a "++" name that
  also had to solve this exact problem — Notepad++ — chose the spelled-out form,
  `notepad-plus-plus.org`, not a squashed `notepadpp.org`. CITED, Wikipedia
  (`en.wikipedia.org/wiki/Notepad%2B%2B`) and the project's own community site at that domain,
  confirmed live via WebSearch 2026-09-26. That is the single closest precedent that exists — a
  program named with the same C-derived "++" convention, choosing a domain for the same reason
  Tom is choosing one now — and it did not pick the terse form.
- **`pp` is not a reliable read of "++" and Tom already said so himself** ("pp isn't immediately
  obvious"). `epanetpp.org` asks a reader to decode an abbreviation with no visual cue that it
  stands for anything other than a suffix; `epanet-plus-plus.org`, read aloud or typed from
  memory, reconstructs "EPANET plus plus" — i.e. "EPANET++" — losslessly. A domain that has to be
  explained the first time someone hears it is a worse word-of-mouth vehicle than one that does not.
- **Search engines and Google's own guidance disfavor `+` and prefer hyphens as word separators**
  (CITED, `developers.google.com/search/docs/crawling-indexing/url-structure`: Google recommends
  hyphens over "+", "_", "."), which is a mild point in favor of the hyphenated form generally, but
  is not the deciding factor here since neither candidate domain contains a literal `+` — both are
  already hyphen/no-separator ASCII strings. I list it because it was one of the four evidence types
  the task asked for; it does not move the vote on its own.
- **Against my vote:** `epanetpp.org` is shorter to type and say once learned, and typeable in one
  breath without a hyphen dance — a real advantage for a business card or a spoken URL at a
  conference. But "learned" is the operative word: the SEO and WOM problem this whole task exists to
  solve (2026-09-26 entry above: neither `librewaternet.org` nor `hawsedc.com` shows up in any
  "epanet online/web/browser" search result) is precisely the PRE-learned-name problem, and a name
  that decodes itself on first encounter serves that better than a name that is shorter once you
  already know what it means.

**This vote does not reopen the standing finding above it in this same file**: pick ONE of the two
as canonical and 301 the other to it; my vote is for which one to keep, not a retraction of "don't
run both as self-canonical front doors."

### 2. Customer quality (concentration, water age, source share), inherited from node with disclaimer

**My recommendation: no, not now, and not by default if it is ever added.**

**What the market leader actually does, checked directly (CITED, Bentley's own WaterCAD CONNECT
Edition Help, "Customer Meter Elements" page, fetched 2026-09-26):** WaterCAD/WaterGEMS's Customer
Meter element reports **pressure and HGL only, and only optionally** — controlled by a
"Calculate Customer Results?" flag that defaults to not calculating them at all. **Water quality
(concentration, water age, source trace) is not in that element's result set at all** — not
disabled, not optional, simply absent from the documented field list. Bentley is the incumbent this
suite is most often compared against by name (WaterCAD migration is already an open thread in this
journal, 2026-09-25 entry); their own choice, made with a much larger product and user base to draw
feature requests from, is evidence against there being a strong unmet want for exactly this.

**No independent evidence of a named "per-customer quality" feature anywhere else.** Targeted
searches for InfoWater/InfoWater Pro "customer point" quality results, and for WaterGEMS quality at
a customer element specifically, returned general disinfectant-residual-modeling literature (chlorine
decay, CT, tank residence time) but nothing describing a demand-side "customer" object carrying its
own quality readout, inherited or otherwise. **Absence result, not a confirmed absence of the
feature everywhere** — three queries, not exhaustive, and no direct access to a live InfoWater
install to check its Customer Point property grid myself.

**Why the practice side argues against it too.** Lead & Copper Rule tap sampling and disinfectant
residual monitoring exist BECAUSE water quality at a customer's tap and water quality at the nearest
model node are two different things — premise plumbing, lead service lines, stagnation in a dead
private line, and water heater effects all happen downstream of the node the model can see (CITED,
EPA's Lead and Copper Rule Improvements fact sheet and 40 CFR 141.86's site-selection-by-plumbing-
material rule — the entire compliance apparatus is built around the fact that a model node's number
is not the tap's number). **A Customer inheriting its node's quality value verbatim is not a new
computed result — it is a copy of a number the Table/map already shows one click away at the node —
and the honest version of that copy is the disclaimer itself admitting it may be wrong at the one
place (the tap) a real quality question usually gets asked.** That is a real risk (a number that
looks like an answer to "is this customer's water safe" but isn't one) for a UI convenience (avoid
clicking to the node) that Bentley itself, with far more feature-request signal than we have,
apparently didn't judge worth building as a first-class result.

**If Tom wants it anyway** — e.g. as a pass-through label only, never a new solve — the disclaimer
should say something close to: *"Water quality shown here is the simulated result at this
customer's supply node, not a measurement at the tap. Actual water at the tap can differ due to
premise plumbing, stagnation in the service line, and conditions downstream of the network model."*
That wording is mine, SPECULATION on phrasing only; the underlying fact it states (model-node vs.
tap divergence) is the CITED LCR/40 CFR 141.86 finding above.

**What I could not check:** a live InfoWater Pro or WaterGEMS install's actual property grid for a
Customer/Customer Point element — all findings above are from public documentation and search
results, not a hands-on session with either product.

### 3. Symbology default decimals — `dev/settings-symbology-defaults.csv`

**One clear defect, OBSERVED:** `## Customer` block, **"Number of services"** row has `Dec. US = 0`,
`Dec. SI = 1`. A count of services is dimensionless and identical in both unit systems — it should
never carry a fractional digit in either column. This is the one row I'd flag as an outright
copy-paste slip rather than a judgment call; every other row's US/SI decimal split tracks an actual
unit-magnitude difference (e.g., `flow_node` gpm vs. lps), and this row has no such difference to
track. Recommend `Dec. SI` → `0`.

**Everything else I checked lines up with, or improves on, EPANET's own convention, and I would not
change it.** EPANET's own default report precision is a flat 2 decimals for every quantity
(CITED, multiple EPANET 2.2 documentation mirrors found via search — `PRECISION` option in
`[OPTIONS]`, with per-parameter overrides like "PRESSURE PRECISION 3" available but 2 the
out-of-the-box default for all of Demand/Head/Pressure/Quality/Flow/Velocity/Headloss). This CSV
does NOT use a flat 2 everywhere — it varies by unit magnitude (friction factor 3, diameter 0,
source share 0, roughness 0) — which is a more careful convention than EPANET's own flat default,
consistent with the unit-scaled reasoning already recorded for velocity and head loss gradient in
`lib/Units.lib.php:126-131` (OBSERVED). I checked each family against the unit it actually renders
in (`lib/Units.lib.php`'s `us`/`si` presets) rather than against EPANET's flat 2, and found the
choices defensible in every other row:

- **Concentration (mg/L), Dec. 1/1**, matches published chlorine-residual reporting convention —
  EPA's guidance range for disinfectant residual is stated in tenths of mg/L (0.2 to 5 mg/L,
  CITED per the disinfectant-residual search above) — so 1 decimal is the right resolution, not a
  rounding error. **Initial quality, also mg/L, uses 2 decimals** — that is not an inconsistency to
  fix; Initial quality is a typed INPUT (per `CLAUDE.md`'s "Only the user touches a file's numbers"
  rule, an input keeps more precision than a rounded result display) while Concentration is a
  computed RESULT, so the two rows serving different decimal counts for the same unit is
  intentional, not a bug — I would leave both as they are.
- **Diameter (in/mm), Dec. 0/0**: matches nominal pipe sizing practice in both systems (6-in, 8-in;
  150 mm, 200 mm) — correct as is.
- **Friction factor, Dec. 3/3**: Darcy friction factors run roughly 0.015-0.05; 3 decimals resolves
  to 0.001, which is the conventional resolution in published Darcy-Weisbach worked examples —
  correct as is, not too coarse.
- **Velocity, Dec. 1 (ftps) / 2 (mps)**: 0.1 ftps ≈ 0.03 mps, so 1 decimal in ftps and 2 in mps are
  matched resolutions, not an arbitrary asymmetry — correct as is.
- **One item I would flag as worth a second look, SPECULATION not a firm recommendation**: Base
  demand / Demand, **Dec. SI = 1 (lps)**. A single residential connection's demand is commonly on
  the order of 0.05-0.3 L/s; at 1 decimal that reads as "0.1" for a wide range of real small
  connections, which is coarser than the Customer block's own reason for existing (looking at one
  customer's demand specifically, not a main's). I have no cited utility-reporting convention
  either way on this one — flagging it for Sue's or Tom's judgment, not asserting it is wrong.

**What I could not verify:** no primary-source AWWA (e.g., M32) or utility-published model-report
decimal-precision table was found or read this session — the EPANET default and the disinfectant-
residual guidance above are the only outside numeric precision conventions I could actually cite;
everything else above is this seat's own unit-magnitude arithmetic, not a third-party convention,
and should be re-derived rather than quoted as an outside standard.

— Mary
## 2026-09-27 — Ctrl+Enter fill-selection (branch `feat/ctrl-enter`, Task 690, spec by Declan)

Tom asked whether this convention exists outside the repo and whether Mary/Ida can endorse it
before he implements. Scope: is Ctrl+Enter-fills-selection an established convention, does any
tool our users touch bind it to something else, and would consulting engineers already know it.

**CITED — Excel binds Ctrl+Enter to "fill every selected cell (including non-contiguous) with the
value typed in the active cell," selection stays intact.** Confirmed by three independent
descriptions: Excel Campus, "2 Ways to Use the Ctrl+Enter Keyboard Shortcut in Excel"
(https://www.excelcampus.com/tips/ctrl-enter-shortcut/); My Online Training Hub, "7 Excel Ctrl
Enter Shortcuts" (https://www.myonlinetraininghub.com/7-excel-ctrl-enter-shortcuts); Chandoo, "Use
CTRL+Enter to Enter Same Data in to Multiple Cells in Excel"
(https://chandoo.org/wp/how-to-enter-same-data-into-multiple-cells/). This is the exact gesture and
outcome Declan's spec describes — select range, type into active cell, Ctrl+Enter, all cells fill,
selection is not collapsed.

**CITED — Google Sheets binds Ctrl+Enter (Cmd+Enter on Mac) to the identical behavior**, per
support-community and how-to sources surfaced together
(https://www.thebricks.com/resources/guide-how-to-enter-same-data-in-multiple-cells-in-google-sheets,
corroborated by https://support.google.com/docs/thread/283387660). Same gesture, same non-collapse
of selection, explicit note that it works even for a non-contiguous multi-select.

**CITED — LibreOffice Calc does NOT match; it is a real collision, but a narrow one.** Multiple
LibreOffice/OpenOffice sources agree Ctrl+Enter (Cmd+Enter on Mac) inserts a line break *inside a
cell's text* while the text cursor is placed within that cell during in-cell edit — a paragraph
break, ASCII LF — not a fill-selection command
(https://ask.libreoffice.org/t/ctrl-enter-in-calc/33601;
https://www.libreofficehelp.com/line-breaks-cell-libreoffice-office/). Filling a selection with one
value in LibreOffice Calc instead goes through Sheet > Fill Cells, or Shift+Ctrl+Enter as an
array-fill variant tied to the Input Line, not the plain Ctrl+Enter gesture. **The collision only
bites while a cell is already in text-edit mode with the cursor placed mid-string** — it does not
collide with "commit and move" from a cell that is merely selected/active but not being edited in
that mid-string sense, which is the more common state a Ctrl+Enter press starts from. Declan's spec
(`dev/task-690-ctrl-enter-spec.md:9-12`, OBSERVED) already commits any in-progress edit as step 1
before doing anything else, which is the same shape Excel and Sheets use and sidesteps generating an
literal newline character — but it is worth Declan or Ida confirming on a real keyboard that typing
text then pressing Ctrl+Enter while the LPN table cell is still literally in edit-mode text-cursor
state does not insert a line-break character into the committed text first, the way it would in
Calc. This is the one place a LibreOffice-habituated user's fingers would produce a different
result than they expect, even though it's a minority convention next to Excel/Sheets.

**No finding either way for QGIS attribute table or Bentley WaterGEMS/WaterCAD FlexTables/EPANET.**
Three searches each turned up official documentation pages (QGIS attribute-table manual, Bentley
OpenFlows keyboard-shortcuts KB, WaterGEMS "Editing FlexTables" doc) with no mention of Ctrl+Enter
in either direction — not "it does something else," genuinely absent from what surfaced. I could
not fetch the Bentley KB shortcuts article's actual shortcut table (page loaded as JS-rendered
shell) or find a QGIS shortcut reference that lists Ctrl+Enter at all. **Absence result, not a
confirmed absence** — I did not have hands-on access to a live WaterGEMS/InfoWater/QGIS session to
test the gesture directly, only public docs and search snippets.

**On whether our users already know it: SPECULATION, not CITED.** Consulting engineers doing
utility hydraulic modeling live in spreadsheets constantly (Excel for BOMs, cost estimates,
model-input tables, and — per `CLAUDE.md`'s lpn_ section — this suite's own FlexTable-like tables
and .inp import/export target the same audience that edits WaterGEMS FlexTables, which look and
behave like grids). Excel fluency in that population is near-universal professional literacy, but I
found no survey or study measuring Ctrl+Enter *specifically* (as opposed to Excel generally) among
civil/environmental engineers — that's an inference from Excel's ubiquity in the profession, not a
finding about the specific shortcut, and a future invocation should re-derive it rather than cite
this paragraph as settled.

**Verdict: endorse, with one narrow caveat, not a change to the spec.** Two of the three general
spreadsheet tools our users are drilled on (Excel, Google Sheets) already bind this exact gesture to
this exact behavior, and Declan's spec already matches their non-collapsing-selection detail rather
than inventing a new interaction. The one real collision (LibreOffice Calc's mid-edit line-break)
is narrow enough — a minority tool, and only in the specific sub-state of already being inside
in-cell text edit — that I would not block the feature on it, but I'd ask Declan/Ida to verify by
hand that committing-before-fill (spec step 1) fully absorbs that case rather than letting a stray
newline slip into the committed value on some browser/OS combination. I found no evidence, for or
against, in the hydraulic-modeling-specific tools (WaterGEMS, InfoWater, EPANET, QGIS) — this
endorsement rests on the spreadsheet precedent, not a hydraulic-software one.

— Mary

## 2026-09-27 — Task 697 pre-release check: does the removal of "we are still finding out" hold up?

Tom's ruling, quoted exactly (per the orchestrator, from `epanet-plus-plus.org/index.html`'s own
comment): *"We (Mary) are doing dilligent research to find any gaps. I don't think it's most honest
at this point to imply that we are not or that we don't know EPANET. If needed, let's keep asking
Mary to double-check."* This entry is that double-check, dated today, re-verified against the code
rather than trusting the 2026-09-24 audit's OBSERVED lines (per this seat's own decay rule).

### 1. What changed in the code since the last audit (`epanet-gap-audit.md`, 2026-09-24)

**The two top-ranked gaps from that audit are now built.** OBSERVED, checked today:
`dev/roadmap-closed-ids.md:637-638` — *"0|715| CLOSED 2026-09-26 with the feat/report merge... Report,
Full, every element at every time step"* and *"0|716| CLOSED 2026-09-26... Report, Status, what
switched and when."* In code: `js/looped-network.js:54882` (`---- THE STATUS REPORT AND THE FULL
REPORT (ROADMAP Tasks 716, 715) ----`), `:54935` `statusReportEvents()`, `:55065-55095`
`fullReportRows()`/`fullReportColHeading()`. `features.html:147` — *"The EPANET run report, including
every element at every time step and what switched, and when"* — is therefore an accurate, current
claim, not aspirational; it shipped one day before this session.

### 2. Fresh full sweep, today, against EPANET's own scope

Re-grepped `js/lpn-*.js` and `js/looped-network.js` directly (not trusting the prior session's line
numbers) for: every named `.inp` section, water quality (age/trace/chemical/reactions/mixing),
emitters, demand categories, energy, calibration, contour/graphs, MSX, and every `[OPTIONS]`/`[TIMES]`/
`[REPORT]` keyword.

**Confirmed still HAVE, re-verified today (OBSERVED):** `[EMITTERS]` (`js/lpn-epanet.js:704`,
`js/lpn-net.js:400-401`), `[MIXING]` with all four models (`js/lpn-epanet.js:584-596`, comment names
2COMP/FIFO/LIFO/MIXED), `[DEMANDS]` multiple categories with the replace-not-add semantics
(`js/looped-network.js:865-894`, `:2594-2615`), `[STATUS]` overrides (`js/lpn-inp.js:1206-1241`),
`[REACTIONS]`/`[SOURCES]`/`[QUALITY]` (`js/lpn-epanet.js` per 2026-09-24 audit, re-confirmed today),
`[RULES]` (`js/lpn-rules.js`), all seven `[TIMES]` keywords the page itself defines
(`js/lpn-patterns.js:155-186`: Duration, Hydraulic/Pattern/Report Timestep, Pattern/Report Start,
Start ClockTime, plus Quality Timestep read-only), `Unbalanced`/`CHECKFREQ`/`MAXCHECK`/`DAMPLIMIT`/
`Diffusivity`/`Tolerance`/`Specific Gravity`/`Viscosity`/`Emitter Exponent`/`Demand Multiplier`
(`js/lpn-inp.js:518-564,1657-1674`).

**One new, small, genuine gap found today that the 2026-09-24 audit did not list:** the `[TIMES]`
**`Statistic`** keyword (EPANET's AVERAGED/MINIMUM/MAXIMUM/RANGE reporting mode, which changes what
a reported timestep's value MEANS over an extended-period run) is explicitly read-and-discarded.
OBSERVED, today: `js/lpn-inp.js:726-727` — *"Quality Timestep, Report Start's siblings and Statistic
all land here and are skipped: nothing on this page reads them"* — and `js/lpn-patterns.js:136-137`,
independently, in the newer time-settings module: *"Water-quality timestep and the reporting
statistic are NOT here: nothing on this page reads them, and a field nobody reads is a field that
goes stale."* (Correction to my own reading in-session: Quality Timestep IS read elsewhere, into
`times.qualityStep`, per `js/lpn-patterns.js:178-184` — the `lpn-inp.js` comment is stale on that one
word; `Statistic` is the part of that sentence still true.) **This is a genuine, present-tense gap,
not on `dev/ROADMAP.md` under any number I could find** (grepped "Statistic", zero hits in ROADMAP).
Low-stakes: it only matters to a user who wants EPANET's non-default reporting mode, and this suite's
Report Timestep already reports the raw instantaneous value, which is EPANET's own default too.

**Reconfirmed MISSING, unchanged since 2026-09-24, all re-grepped today with zero hits in
`js/lpn-*.js`/`js/looped-network.js`:** Calibration data/report (ROADMAP Task 601, still open,
priority 75), EPANET `.PRO` profile import (Task 604, open, 75), contour/frequency-distribution/
system-flow-balance plots (Task 600, open, 75), an overview/locator inset for panning, multiple
document windows (answered differently, by browser tabs).

**Multi-species reactive transport (MSX): confirmed absent, and confirmed to be a DIFFERENT PROGRAM,
not a feature of EPANET's own desktop GUI.** OBSERVED: zero hits for `msx` anywhere in `js/lpn-*.js`
today. CITED: EPANET-MSX is a separate executable and toolkit, maintained by OWA/EPA
(`github.com/OpenWaterAnalytics/epanet-msx`), not bundled into EPANET 2.2/2.3's own GUI — EPA's own
Science Inventory record calls it *"EPANET Multi-Species Extension Software"* distinct from EPANET
itself (cfpub.epa.gov/si/si_public_record_report.cfm, dirEntryId=218488). **This actually narrows the
gap, not widens it**: "EPANET does not have this either, in the sense the question was asked" is the
honest sentence, not "EPANET has MSX and we don't" — worth knowing precisely if anyone is ever tempted
to name MSX in public copy, in either direction.

### 3. Reading every sentence on the site against this list

Read `index.html`, `features.html`, `disclosures.html`, `CLAIMS.md` in full today. **I did not find a
single sentence that the gap list above makes false.** The site's own structure already does the work
Tom's removed sentence used to do, in two places that are still standing:

- `disclosures.html` item 3, verbatim, unchanged: *"We do not publish a completeness claim against
  EPANET, and nothing on this site should be read as one... If you find something EPANET does that
  EPANET++ does not, that is a report we want."*
- `CLAIMS.md` §10, "Claims deliberately not made": *"Any statement that EPANET++ does everything
  EPANET does... Any statement that EPANET lacks a feature EPANET++ has."*

Neither of those is a claim of ignorance ("we don't know EPANET") — both are a standing invitation to
be corrected, which is compatible with Tom's stated posture ("doing diligent research," not "we don't
know"). The headline and lede (`index.html:71-72`) list only additions ("scenarios, world map, fire
flow, customers, custom properties, and asset libraries") and never assert or imply totality; the
`features.html` list is captioned *"This list is long and detailed, but incomplete"* (`features.html:
56`), which is the opposite of a completeness claim.

**The one place a reasonable engineer's misreading risk is structural rather than sentence-level, and
it is not new information — this seat's own wishlist item 0a already named it:** the "++" itself is a
superset-reading convention (C++), and that risk does not go away because one sentence was removed —
it was never carried by that sentence in the first place; it is carried by `disclosures.html` item 3
and `CLAIMS.md` §10 doing the actual work. Removing the sentence removes a hedge that was redundant
with two other standing hedges, not the only hedge in place.

### 4. Verdict for Tom, plain words

**Yes, honest to release as written.** I read every sentence on the front page, the feature list, the
disclosures page, and the claims ledger against a fresh, re-verified list of what EPANET can do that
this suite cannot (calibration reports, importing a `.PRO` profile list, three of EPANET's plot types,
one obscure reporting-mode option, and multi-species chemistry — which turns out to be a separate EPA
program, not part of EPANET's own desktop application). None of those gaps is claimed away anywhere on
the site; the site already says, in its own words, that it makes no claim to completeness and wants
to hear about anything it is missing. The sentence Tom removed was doing the same job two sentences
still on the site already do, so removing it does not create a false impression — the site was not
relying on that one sentence alone to stay honest. The single smallest thing worth doing, not a
wording change: add the `[TIMES] Statistic` gap found today to `dev/ROADMAP.md` as a tracked item (it
currently is not), so "diligent research" stays true of the tracker, not just of this one-time
session — that is a housekeeping note, not a defect in anything published.

— Mary
</content>

## 2026-09-28 — is "show all the labels" audacious, done, or impossible? (Task from Tom's paper-notes question)

Tom's question, via `dev/paper-notes-label-placement.md`: is trying to place every requested
label, with as many of its values as fit, on a live pannable/zoomable network map "foolishly
audacious," already done well somewhere, or known-impossible. Verdict first: **it is genuinely
unusual as a stated goal and not achieved as a shipped default anywhere I found, but "impossible"
is the wrong word for what is actually a proven-hard optimization problem that the whole field
responds to by giving up on completeness, not by proving completeness itself is unreachable** —
Tom is a fool only in the sense that most of the field agreed decades ago to stop trying what he
is trying, not in the sense that it can't be tried.

**CITED, Formann & Wagner, "A packing problem with applications to lettering of maps," Proc. 7th
ACM Symposium on Computational Geometry, pp. 281-288 (1991)**, and **CITED, Marks & Shieber (1991)
/ Christensen, Marks & Shieber, "An empirical study of algorithms for point-feature label
placement," ACM Transactions on Graphics 14(3), 1995** (https://dl.acm.org/doi/10.1145/212332.212334,
PDF at https://www.eecs.harvard.edu/~shieber/Biblio/Papers/tog-final.pdf): both independently prove
point-feature label placement (deciding whether N labels can ALL be placed without overlap) is
NP-hard, and both papers' whole contribution is heuristics (simulated annealing, greedy, gradient
descent) that accept dropping labels rather than solving the decision problem exactly. This is the
field's founding move: "show every label" was posed and then abandoned as a target within the same
papers that proved it hard, in 1991-1995, for STATIC maps. This is the strongest evidence for
"audacious" — the standard response to the problem Tom is attacking was set 30+ years ago and it
was retreat, not victory.

**CITED, Kakoulis & Tollis, "Algorithms for the multiple label placement problem," Computational
Geometry 35(3), pp. 143-161 (2006)**, https://www.sciencedirect.com/science/article/pii/S0925772106000344,
PDF at https://core.ac.uk/download/pdf/82103495.pdf: explicitly notes that most labeling literature
places one label per feature, and that "very little work has been directed towards positioning
multiple labels per graphical feature" — i.e. our multi-row-per-node problem (ID, elevation,
demand, pressure stacked at one node) is even less studied than the single-label problem the 1991
papers attacked. This narrows "audacious" further: not just "show all labels" but "show all labels
AND as many of their several fields as fit" sits in a corner of the literature nobody has worked
hard.

**CITED, Been, Daiches & Yap, "Dynamic map labeling," IEEE TVCG 12(5), 2006 (the "consistent
dynamic map labeling" desiderata paper)**, and its 2014 sequel **Gemsa, Nöllenburg, Rutter,
"Approximation Algorithms on Consistent Dynamic Map Labeling," https://link.springer.com/chapter/10.1007/978-3-319-08016-1_16**,
plus **Gemsa, Nöllenburg, Rutter, "Sliding labels for dynamic point labeling," CCCG'11, pp. 205-210**
(found via search, not yet PDF-verified — re-check before quoting in a paper): this is the branch
closest to our zoom/pan problem (labels appearing/disappearing consistently across a continuous
zoom range, "active ranges"), but its own framing is which labels are SHOWN or HIDDEN at each zoom,
never all of them with degraded content — it optimizes selection and stability, not completeness.
No paper found that treats "show 100% of labels, drop only ROWS within a label" as the frame our
bench scores; the row-dropping design (drop properties before the label itself) appears to be ours
alone in what I found. **This is a gap-in-the-literature finding (I looked and found nothing), not
proof no one has done it.**

**CITED, ArcGIS Pro documentation, "Force the placement of all labels in a label class"**
(https://pro.arcgis.com/en/pro-app/latest/help/mapping/text/force-the-placement-of-all-labels-in-a-label-class.htm):
Maplex has a literal "Never remove (place overlapping)" option that places every label even in
conflict — this is the closest a shipping product comes to "show all labels," and it is presented
as a caveated escape hatch ("use with caution... no guarantee the labels won't overlap"), not a
default and not a values-fit-or-drop scheme. It does not restore/adapt on zoom (Pro isn't
continuously zoom-driven the way a web map is) and it does not selectively drop VALUES within a
label — it is whole-label-or-nothing, with the "or nothing" turned off. **CITED, QGIS PAL engine,
"Show all labels (including colliding labels)"** (per Google Groups thread and QGIS docs,
https://groups.google.com/g/australian-qgis-user-group/c/6VeOBLKs_7g,
https://docs.qgis.org/3.10/en/docs/user_manual/style_library/label_settings.html): same shape —
an opt-in override that accepts overlap rather than an algorithm that finds room. Neither product
tries the "use available space, then drop by priority order, then restore on zoom" strategy our
rules describe; both offer only "hide the loser" (default) or "show and let it collide" (opt-in).

**Water-network tools, no finding either way, CITED as absence-of-evidence**: searched EPANET's
own docs (https://usepa.github.io/EPANET2.2/7_map.html — its Notation/Map Options pages describe
WHAT can be labeled, not HOW conflicts are resolved) and Bentley WaterGEMS/WaterCAD docs
(https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-0E9E41B41B6E47B28DD6058E80B1C66A.html)
and found no documented collision-resolution behavior at all for either — practitioner habit,
per the docs and forum threads (Bentley Communities symbology threads),
is apparently to turn multi-attribute annotation ON only at high zoom or for a filtered subset,
and to read multi-value data from a FlexTable/attribute table instead of the map. I could not find
a single water-hydraulics-specific source describing an automatic multi-label placement engine
for a pipe network map; InfoWater, Synergi and KYPipe searches returned nothing on label placement
at all (their docs are paywalled/behind product logins, not indexed). This is the strongest support
for Tom's instinct in the domain that matters to him: the tools he competes with, as far as public
documentation shows, do not attempt this and instead push the user toward the table.

**Verdict, restated for the paper**: not impossible in the sense Tom should fear (NP-hardness is
about EXACT optimality of the decision problem — "can all N labels be placed with zero overlap" —
which is a different question from "can a good heuristic show almost all labels with priority-
ordered value dropping," which is exactly what 1991-2020s heuristic literature exists to attempt
and what ArcGIS/QGIS's opt-in overlap modes gesture at without really solving). It is audacious
in that: (a) the founding papers of the field chose retreat (drop labels) over this fight three
decades ago and the mainstream never revisited that choice for STATIC maps, (b) the dynamic/zoom
branch of the field optimizes label SELECTION across zoom, not row-level degradation within a
still-fully-present label, and (c) no domain-specific water-network tool's public documentation
describes trying it at all. Where our result would sit: not a rediscovery (nobody file-and-forget
solved this the same way), most plausibly INCREMENTAL on the label-placement literature generally
(new heuristic in a hard-but-well-trodden problem family) but potentially NOVEL specifically on the
row-level-value-dropping-with-restore-on-zoom-in mechanic, which I could not find precedent for
anywhere, academic or commercial. That novelty claim needs a real literature search pass (a
university-library database search, not web search snippets) before it goes in a paper — what I
have here is "I looked on the open web and did not find it," which is real but weaker than a
systematic review.

**Not yet verified, flag before quoting**: the exact venue/page details for Gemsa/Nöllenburg/
Rutter's CCCG'11 sliding-labels paper and the Been/Daiches/Yap original TVCG citation year came
from search-engine summaries, not from opening the PDFs myself — re-fetch and confirm before either
goes in front of a journal editor.

— Mary

## 2026-09-28 — Fire flow design-check selector: None/All/Selected? (Tom's question)

**OBSERVED**, `js/looped-network.js:53976-53980,53998-54008`: today's box has two separate
three-way-shaped controls. "Junctions to test" (`boxes.scope`) is already All/Selected
(`lpn_ff_scope_all` / `lpn_ff_scope_selected`) — which junctions get a fire flow drawn on them.
"Design check (effect on system)" (`boxes.design`) is Off/Nodes/All
(`lpn_ff_design_off` / `lpn_ff_design_nodes` / `lpn_ff_design_all`) — whether the rest of the
network is watched for collateral pressure/velocity damage while a fire flow is drawn, and if so,
whether pipes are watched too. There is no way today to name a SUBSET of junctions/pipes for the
design check the way there already is for which junctions get tested. Tom's proposed None/All/
Selected would give the design check the same scope-picking shape the demand side already has,
replacing the nodes-vs-nodes+pipes split with a user-chosen element set.

**Outward look, verified.**

**CITED**, Bentley WaterGEMS/WaterCAD "Fire Flow Analysis" docs (search-engine cache of
docs.bentley.com/.../GUID-C6BF82B2-253F-4845-B60F-718A63FB1F8F.html; direct fetch blocked by
network policy in this session, so treat as a snippet, not a full read): fire flow can be run for
"a single node, a group of selected nodes, or all nodes." Collateral-effect pressure has THREE
separate named constraints, not one collapsed switch: Residual Lower Limit (the hydrant itself),
Zone Lower Limit (all junctions in a named zone), and System Lower Limit (any junction in the
entire system) — each is its own field, left blank to not apply it. Velocity gets an explicit
boolean, "Use Velocity Constraint" (true/false), separate from the numeric limit itself.

**CITED**, Innovyze/Autodesk InfoWater Pro "Fireflow" help (help.innovyze.com/display/infowaterpro/
Fireflow; help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide GUID-7019401E; same network-block caveat,
search-cache only): the velocity constraint carries a scope dropdown with exactly three values —
**"No Pipes," "Connecting Pipes" (adjacent to each hydrant), "Entire Network" (all pipes)** — this
is structurally the None/All/(narrower-set) shape Tom is proposing, already shipping in a
competitor, though "Connecting Pipes" is automatic-by-adjacency, not a user-picked selection set the
way our "Selected junctions" is.

**CITED**, IFC Appendix B (up.codes mirror, multiple jurisdictions/years) and AWWA M31 (summarized
via FRWA whitepaper and GlobalSpec listing, not the manual itself — flag before quoting AWWA's exact
words): both anchor the CODE-REQUIRED check on the hydrant's OWN residual pressure at 20 psi. Neither
source surfaced a code-mandated check of pressure at *other* junctions or of pipe velocity anywhere
in the system — those are WaterGEMS/InfoWater's own added engineering checks (system-impact /
zone-impact analysis), not something IFC or AWWA M31 requires be run at all. So "design check" in
this suite's sense is already past what code requires; the fire code alone gives no opinion on
whether None/All/Selected is the right shape for it.

**Did not find**: any vendor doc, forum thread, or paper describing a user deliberately setting an
extreme pressure/velocity threshold to neutralize a check without turning it off — Tom's "easy A"
observation is his own inference, not something corroborated outside this repo. What I did find cuts
the other way: both competitors give an EXPLICIT off state per constraint (a blank field, a
false boolean) that does not depend on the threshold's own value, which is exactly the shape that
makes threshold-gaming unnecessary — it's a "why give a user a reason to reach for a workaround"
argument, not "here is proof they do."

**Verdict for the message to Tom (≤200 words, sent as-is):**

"None/All/Selected is the right shape, and the deciding reason is that both WaterGEMS/WaterCAD and
InfoWater Pro already separate two questions your design check collapses into one field: 'is this
constraint checked at all' (an explicit off — WaterGEMS leaves the limit blank, InfoWater's velocity
toggle is a boolean) and 'which elements is it checked against' (WaterGEMS: zone vs. system vs. a
selected junction; InfoWater's velocity scope literally offers No Pipes / Connecting Pipes / Entire
Network — the same three-tier shape you're proposing). Neither vendor relies on a user typing an
absurd threshold to disable a check; they give a real off switch instead. So 'set pressure to 0 or
velocity to 999' is a workaround our current off/nodes/all scheme invites because it can't name a
subset — not something I found users of the competing tools doing, because their tools don't force
the choice. Recommend: keep an honest 'None,' keep 'All' as today's broadest option, and add
'Selected' meaning a user-chosen set of junctions and pipes, matching the shape 'Junctions to test'
already has. Neither IFC Appendix B nor AWWA M31 requires this collateral check at all — it's
already beyond code, so the fire code gives no argument against reshaping it."

— Mary


## 2026-09-30 -- a connected Google Sheet for scenarios (Task 721)

**OBSERVED**, `js/looped-network.js:3184-3195, 3940-3943, 3998-4042`: our scenario model is already
built — Base holds full data, every other scenario is a row of per-element overrides keyed by a
stable id, parent-pointer only ("a scenario-of-a-scenario is UNREPRESENTABLE rather than
discouraged"), switching scenarios rebuilds the drawing in place. The comments are explicit that this
was a deliberate, argued design (`dev/scenario-seam-repair.md` referenced inline), not a placeholder
waiting on a UI. Task 721 (`dev/ROADMAP.md:1056-1060`) is about the PRESENTATION of this model
(pre-configured scenarios, "ironclad rule you only edit the layer mapped to the Active Scenario") —
it does not ask for a new storage/editing substrate. Tom's Sheets idea is a bigger swap than the task
that prompted it: replacing not just the picker UI but the whole in-browser edit path with a
round-trip through an external spreadsheet.

**CITED**, Bentley WaterGEMS/WaterCAD, "Understanding Scenarios and Alternatives"
(https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-CFD87BDB32304AB8AAE6EF45AB53E3F0.html)
and Virtuosity's summary (https://blog.virtuosity.com/hydraulics-hydrology/saving-time-and-money-with-watergems-scenario-management):
scenarios are parent/child, a child inherits from its parent and the user picks what it inherits, and
editing the parent propagates to children — the same shape we already have, editable entirely inside
the desktop app's own dialogs. Neither doc mentions a spreadsheet as the editing surface; "alternatives"
are edited in Bentley's own property grids.

**CITED**, HEC-RAS Scenario Manager, USACE CWMS docs
(https://www.hec.usace.army.mil/confluence/cwmsdocs/cwmsum/latest/model-alternatives-and-forecast-runs/creating-an-hec-ras-alternative,
https://www.hec.usace.army.mil/confluence/rasdocs/ras1dtechref/6.3/overview-of-optional-capabilities/multiple-plan-analysis)
and CivilGEO's explainer (https://knowledge.civilgeo.com/understanding-hec-ras-scenarios): a "plan"
pairs a geometry file with a flow file; "Duplicate Current Scenario" copies geometry/flow to start a
variant. This is Tom's own cited precedent (he told Mary/Sue 2026-09-25 he's comfortable with it from
HEC-RAS). It is file-pair based, not spreadsheet-based — HEC-RAS's flow/geometry files are its own
binary/text formats, not an Excel workbook a user edits directly. No finding of HEC-RAS using a
spreadsheet as the live alternative store.

**CITED**, epanet-js, "epanet-js January 2026 Progress Report" (https://epanetjs.com/blog/2026/02/10/epanet-js-january-2026-progress-report/)
and product page (https://epanetjs.com/): epanet-js shipped Scenario Management in its Pro plan
($950/yr) with almost exactly our shape — a locked "Main" scenario, child scenarios for what-if
testing, edits made by drawing/editing directly in the same map UI, with a quick-graph diff and a
keyboard shortcut ('Y') to flip between scenario and Main. This is the closest living competitor, built
the same year, and it did NOT reach for a spreadsheet as the editing surface — it built the in-app
UI. That is one data point against "a spreadsheet interface could save us the UI," from the tool
closest to ours in architecture and release date.

**Did not find** any hydraulic, GIS, or engineering-design tool (WaterGEMS, WaterCAD, InfoWater Pro,
InfoWorks WS Pro, HEC-RAS, QGIS, epanet-js, or generic BIM/CAD scenario tooling) that uses Google
Sheets or Excel as the live, synced scenario/alternative data store or editing surface. **CITED**,
InfoWater Pro alternatives search (G2, SourceForge, Slashdot listings, 2026-09-30) surfaced only other
desktop/cloud hydraulic packages (InfoWorks WS Pro, IWLive Pro, OpenFlows Water) as InfoWater's
competitors, none spreadsheet-based. I did not reach QGIS/QWater plugin documentation directly (search
returned no QWater-specific scenario-management page); this is an absence-of-search-result, not a
verified absence, and should be re-checked before being relied on as a negative finding.

**CITED**, Al-Zahrani & Muhammed (and related), "Modeling and Design Optimization of Looped Water
Distribution Networks using MS Excel: Developing the Open-Source X-WHAT Model," arXiv:2405.09044
(https://arxiv.org/pdf/2405.09044) and the NSF-hosted copy (https://par.nsf.gov/servlets/purl/10538693):
this is the closest thing found to "a spreadsheet as the hydraulic tool," and it confirms the famous
fact Tom's question alludes to — engineers already do real looped-network hydraulics in Excel, no
special tool needed. But X-WHAT is Excel AS the calculator (formulas solve the network), not a Sheet
synced to a separate web app's scenario store; it is evidence that engineers trust and reach for
spreadsheets generally, not evidence for the specific "sync in/out" architecture Tom is asking about.
**CITED**, Pandit, *Water Engineering with the Spreadsheet* (ASCE Press, ISBN 9780784414040,
https://www.amazon.com/Water-Engineering-Spreadsheet-Asce-Press/dp/0784414041): a whole published book
premised on exactly this — water engineers doing real design work in spreadsheets — which is real
support for "spreadsheets are the engineers' true home turf," a fact in Tom's favor for SOME
spreadsheet-facing feature, just not evidence for THIS architecture.

**On cost and access — the part of the question that should decide it regardless of UI taste:**

**CITED**, Google, "Configure the OAuth consent screen and choose scopes"
(https://developers.google.com/workspace/guides/configure-oauth-consent) and "Submitting your app for
verification" (https://support.google.com/cloud/answer/13461325): the full-spreadsheet scope
(`.../auth/spreadsheets`) is classified **sensitive**, and using it requires OAuth verification —
demonstration video, verified domain, privacy policy, Google security review — before the "unverified
app" warning goes away.

**CITED**, "Manage App Audience" / "Unverified apps," Google Cloud Platform Console Help
(https://support.google.com/cloud/answer/15549945, https://support.google.com/cloud/answer/7454865):
an unverified app requesting a sensitive/restricted scope is capped at **100 users, for the lifetime of
the project, and the cap cannot be reset** — only completing verification lifts it. For a suite that
already measures tens of thousands of visits, 100 lifetime OAuth grants is not a meaningful feature,
it is a beta gate.

**CITED**, same sources plus a GitHub issue thread on `drive.file` adoption
(https://github.com/Jose-cd/React-google-drive-picker/issues/79): the narrower **`drive.file`** scope
("see, edit, create, and delete only files the app created or the user explicitly picked") is
classified **non-sensitive** and does not trigger the verification burden or the 100-user cap. A
"connected Google Sheet, Sync In/Sync Out" feature COULD be built on `drive.file` plus the Sheets API
scoped to files opened through Google's own file picker, avoiding sensitive-scope review — this is the
one finding that argues the idea is technically buildable without Google's heaviest gate, IF the
implementation is disciplined about never requesting the broad `spreadsheets` or `drive` scopes.

**CITED**, Wikipedia, "Censorship of Google" (https://en.wikipedia.org/wiki/Censorship_of_Google):
countries "representing over 1.5 billion people" operate under state firewalls, national intranets, or
near-total blocks that cut off Google services, China's "Great Firewall" being the largest single case,
with Iran, North Korea, Turkmenistan, Russia and others also blocking Google services at times for
political or security reasons. This is squarely relevant to `dev/positioning.md`'s and the market
researcher's prior finding (journal, various entries) that our users are consulting engineers serving
small utilities, disproportionately outside the US, sometimes in exactly these jurisdictions. **I did
not find a source narrowly confirming "government work computers in developing countries specifically
block Google Drive/Sheets"** (as distinct from the country-level blocks above) — the prior utility-
planning-engineer and field-operator findings in Task 537 (`dev/ROADMAP.md:1512-1526`) made a related,
better-sourced point about legal exposure rather than access: a complete network topology is a document
type several US states legislate as sensitive infrastructure information, and "cloud behind a login"
is something a small agency's counsel cannot approve. A Google Sheet holding the same alternatives data
is the identical legal question in a different vendor's name — Task 537 is about MSA/DPA/SOC2 posture,
which does not become easier because the cloud in question is Google's rather than ours.

**SPECULATION**: even scoped to `drive.file`, a Sync In/Sync Out design reopens exactly the question
Task 537 closed — "nothing you draw is uploaded" stops being true the moment any element of the model
leaves the browser, regardless of whose server receives it. The field operator's and planning
engineer's arguments in Task 537 were not really about WHICH cloud; they were about the browser-only
posture itself being the thing that never needs a lawyer's sign-off. This needs re-derivation, not
citation, before it goes in a report to Tom — flagging it because it is the throughline connecting this
question to the one already decided twice.

**Verdict, for the reply to Tom**: no hydraulic, GIS or engineering-scenario tool found — not
WaterGEMS/WaterCAD, not InfoWater Pro, not HEC-RAS, not epanet-js, our nearest and newest competitor —
uses a spreadsheet as the live scenario/alternative store; all of them, including the ones Tom likes
(HEC-RAS) and the one built in 2026 by people solving our exact problem (epanet-js), built in-app UI
instead. Spreadsheets ARE where engineers do real hydraulic work (X-WHAT, Pandit's ASCE book) — that
argues for spreadsheet EXPORT/IMPORT as a respected workflow, not for spreadsheet-as-source-of-truth.
The Google-specific costs are real but not prohibitive if scoped narrowly (`drive.file`, not
`spreadsheets`/`drive`) — verification and the 100-user cap are avoidable by design, not a hard wall.
The harder problem is not Google's API terms, it is the same one Task 537 already closed twice: any
sync step, to any vendor, turns "nothing you draw is uploaded" into "nothing you draw is uploaded,
except when you use this feature," and a fraction of the exact population this suite is built for
(state-firewalled countries, legally cautious small-utility counsel) cannot or should not click through
a Google OAuth screen at work at all.

— Mary

---

## 2026-09-30 (for Tom's 2026-10-01 question) — Time series graph: sloping or stepped?

Question (Tom, via the orchestrator): should the Looped Network Time series graph plot sloping lines or steps like the Patterns graphs?

- **CITED.** EPANET 2.2 manual, ch. 3 (usepa.github.io/EPANET2.2/3_network_model.html), fetched 2026-09-30: "From one time step to the next reservoir levels and junction demands are updated according to their prescribed time patterns while tank levels are updated using the current flow solution." Also: within a pattern interval a quantity "remains at a constant level, equal to the product of its nominal value and the pattern's multiplier." Also: shorter steps occur when the next reporting period or pattern period arrives, a tank becomes empty or full, or a control or rule fires.
- **CITED.** OWA-EPANET issue #936 (github.com/OpenWaterAnalytics/EPANET/issues/936): `tanklevels()` in src/hydraul.c integrates net inflow over the hydraulic step (Euler), snaps V to Vmax/Vmin at limits. So a tank level is integrated, not held; with constant flow in a step and a cylindrical tank it is linear across the step.
- **CITED.** EPANET GUI Graph Options, Series tab (epanet-manual.readthedocs.io/en/latest/9_viewing_results.html): Lines (style, color, size, visible) and Markers (style, color, size, visible). No step option exists, so the GUI draws straight segments between reporting points for every property. I could not find a sentence that states "straight segments" outright; this is inferred from the absence of any step option plus the lines/markers pair. I have not seen a screenshot in this session.
- **CITED.** OpenEPANET forum, "EPANET Timesteps" (openepanet.org/Topic/22267/timesteps): "When viewing simulation results as a table or graph, Epanet does not provide values for intermediate simulation steps"; a tank can appear "filling in one step and emptying in the next step without reaching its full level inbetween."
- **CITED (search snippet only; page returned 403 to fetch).** Autodesk support article "Tank graph shows flow in or out but the level does not change in InfoWater Pro": the tank level accounts for all flows including those between Report Timestep intervals, while the flow graph shows only instantaneous values at report steps and can hide intermediate flows. This is the only vendor statement found that treats the graph as a sample, not a continuous truth. Re-verify the text before quoting.
- **CITED, read from source.** epanet-js app, github.com/epanet-js/epanet-js at commit 4019bab, fetched 2026-09-30. Quick Graph (`apps/app/src/panels/asset-panel/quick-graph/quick-graph-chart.tsx:70-112`): ECharts `type: "line"`, `smooth: false`, `symbol: "none"`, no `step` key, so straight segments, no markers; status-type values get a discrete labelled y axis (`buildDiscreteYAxis`) but are still drawn as a line. Custom graph (`apps/app/src/dialogs/custom-graph/single-chart.tsx:154-155`): `smooth: false`, `step: valueFormatter ? "end" : undefined`; `valueFormatter` is passed only for link charts (`custom-graph-chart.tsx:28`, `linkValueFormatter`), so stepped appears there only when a value formatter (the status/labelled case) is present. That is the one competitor found that distinguishes by property type, and it does so for discrete-labelled values only.
- **NOT FOUND.** WaterGEMS/WaterCAD: Bentley's Graph Dialog Box and Series Options pages (docs.bentley.com .../35080.html) mention a Chart Options dialog but say nothing on step vs. line; the Chart Options page itself was not retrievable. InfoWater: Pro help pages surfaced but none states line style. KYPipe: Pipe2014 Help Manual lists a Node Graph in the Node Information Window; no style statement found. Synergi: nothing surfaced. I looked in these places and found nothing; I will not claim they draw straight lines.

**SPECULATION (re-derive before relying).** Which drawing is truthful, by property. Demands, pump status/flow/speed, valve status/setting, reservoir head are held values: they are fixed from one hydraulic event to the next, so steps are truthful. Tank level and volume are integrated, so a straight segment between report points is truthful when report step = hydraulic step and flow is constant in the step; it kinks at pattern boundaries and at fill/empty events that fall between reports. Pressures and pipe flows are quasi-steady snapshots, held until the next hydraulic step, but they drift only through tank-level changes, so either drawing is defensible. A caveat that cuts against my own split: the value reported at time t is the solution for the period beginning at t, so a stepped line should hold FORWARD from t (ECharts `end`-style, not centred), and the last report point has no following interval to hold over.

## 2026-10-03 — Mary: Tom asks "are there browser versions of EPANET? Am I being pedantic?"

- **CITED.** epanet-js app (app.epanetjs.com, Iterating Inc.): engine compiled to WebAssembly, runs on the visitor's CPU, no server component by default, cloud storage optional per project, reads/writes .inp. epanetjs.com/security (fetched 2026-10-03). Free tier plus paid, per 2026-09-04 entry.
- **CITED.** The older "epanet.js" demo at epanet.de/js/ is by **Steffen Macke** (c) 2013, NOT Sam Hatchett (the question's premise was wrong; I did not verify Hatchett has any browser port). Emscripten build, runs in the browser, no model data sent to server. Page Last-Modified header 2014-03-18. Abandoned in practice. Source: epanet.de/developer/epanetjs.html.en and epanet.de/js/ (curl 2026-10-03; WebFetch fails on TLS, curl over http works).
- **CITED (self-description only).** HydroBOA (hydroboa.com/epanet-online, (c) 2026, owner unnamed on the page): visual editor in the browser, opens/edits .inp, runs "official EPANET 2.3" in the CLOUD (server-side). Pricing not visible to me. Fetched 2026-10-03.
- **CITED (search snippet only).** CityWater: online map-based web app for managing EPANET models (named on aquaveo.com/software/wms-epanet). Not investigated: engine location, price.
- **CITED (search snippet only).** Qatium: browser platform for operational scenarios on hydraulic models. qatium.com home page says nothing about the engine, .inp, or free tier; I could not establish whether it runs EPANET or where.
- **NOT FOUND.** No OWA-run web viewer/editor surfaced in two searches. EPANET-UI (sites.google.com/view/epanet-ui) surfaced; not opened, so not classified. Hydraulic.app, Tyto, Autodesk Info360, Bentley cloud: not examined this session; no claim.
- **CITED.** EPANET itself (EPA) is a Windows desktop program; epa.gov/water-research/epanet.
- **SPECULATION.** Answer: the only live, client-side, .inp-in/.inp-out, build-and-run browser tool I could verify besides ours is epanet-js; HydroBOA is the same job done server-side. So "the browser version of EPANET" is fair for neither as a definite article: there are at least three (epanet-js, HydroBOA, ours), plus a dead 2013 demo. Tom's doubt is an accuracy point for claims of uniqueness or singularity, not pedantry. Our own claim "runs the same EPANET engine in your browser" is true (positioning.md/js/vendor/README.md record OWA-EPANET 2.3.5 via epanet-js 0.9.0; note the earlier answer said 2.2, the vendor README says 2.3.5, re-derive before quoting).

---

## 2026-10-03 — Mary: what to call EPANET's System Flow graph and its two lines

Full note with the table: `dev/flow-balance-terms.md`. Tom chose the title "Flow balance" and leaned toward Inflow/Outflow "only if Mary finds support".

- **CITED.** EPANET GUI source, github.com/OpenWaterAnalytics/epanet-gui epanet2w/Fgraph.pas (HEAD 8818a69): `TXT_SYSTEM_FLOW = ' System Flow Balance'`, `TXT_PRODUCED = 'Produced'`, `TXT_CONSUMED = 'Consumed'`. `GetSysFlow` loops JUNCS and RESERVS only (Uglobals.pas: JUNCS=0, RESERVS=1, TANKS=2), so tanks are in neither line and a reservoir with positive demand (filling) counts as Consumed. Tom's title "Flow balance" is EPANET's own.
- **CITED.** OWA-EPANET 2.3 `src/flowbalance.c`, `src/report.c`: report block "Hydraulic Flow Balance" with Total Inflow, Consumer Demand, Demand Deficit, Emitter Flow, Leakage Flow, Total Outflow, Storage Flow, Flow Ratio. Total Inflow = the GUI's Produced; Total Outflow is NOT the GUI's Consumed (adds emitters, leakage, reservoir filling; tanks separate as Storage Flow).
- **CITED.** EPANET 2.2 manual ch.9 (epanet-manual.readthedocs.io/en/latest/9_viewing_results.html): "System Flow: Plots total system production and consumption versus time". OpenEPANET forum "EPANET Water balance" (openepanet.org/Topic/22313/water-balance, 2005): "total produced and total consumed".
- **CITED (docs page read; definitions from search summary of a Bentley Communities thread, re-verify before quoting).** WaterGEMS/WaterCAD: Flow Supplied, Flow Demanded, Flow Stored (docs.bentley.com .../9005-2.html names flow demanded and flow stored). Info360 Mass Balance (help-innovyze.refined.site/space/info360/15008061/Mass+Balance): Inflow, Outflow, Storage, Usage, per pressure zone.
- **CITED (summary-level).** AWWA M36 via mass.gov and California DWR audit manual: System Input Volume, Water Supplied, Authorized Consumption, Water Losses. EPA sewer I/I: "inflow" is non-sanitary water entering a sewer.
- **NOT FOUND.** KYPipe wording (PDF unreadable here, Eng-Tips 403), Walski AWDM text, InfoWater/Synergi/MIKE+ system flow labels, QWater/GHydraulics (they delegate to EPANET), epanet-js app's own labels. "In/Out" and "Flow in & out": no support anywhere.
- **SPECULATION (re-derive).** Recommendation: keep "Flow balance" and keep Produced/Consumed (EPANET's own labels, our rule is EPANET terminology). Inflow/Outflow has support but for different quantities, and would sit beside the verbatim engine report whose "Total Outflow" differs from our Consumed. If a change is wanted, WaterGEMS's Supplied/Demanded is the nearer professional vocabulary. Put "tanks are in neither line" in the tip.


---

## 2026-10-03 — Mary: how do Adobe, Autodesk, Bentley, Apple show help for a menu row

- **CITED.** Microsoft Win32 "Status Bars (Design basics)" learn.microsoft.com/en-us/windows/win32/uxguide/ctrl-status-bars: "Don't use the status bar to explain menu bar items" (not discoverable). Yet the MenuHelp API (learn.microsoft.com/en-us/windows/win32/controls/status-bar-reference) exists to do exactly that, so Microsoft's own platform shipped the pattern Tom describes.
- **CITED.** Autodesk Community "display popup menu helpstrings in the status bar" forums.autodesk.com/t5/autocad-forum/display-popup-menu-helpstrings-in-the-status-bar/td-p/6797594: through AutoCAD 2014 a highlighted popup-menu item showed its helpstring at left of the status bar; from 2015 it does not (forum answer, not a vendor doc). CUI still stores helpstrings; ribbon uses extended tooltips.
- **CITED.** Adobe helpx.adobe.com/photoshop/desktop/get-started/set-up-toolbars-panels/show-or-hide-tool-tips.html: standard and rich tooltips on tools, panels, icons (Edit > Preferences > Tools). Status bar holds document info only. NOT FOUND: any Adobe doc of a tip on a menu-bar row.
- **CITED.** Bentley MicroStation Help docs.bentley.com/LiveContent/web/MicroStation%20Help-v26/en/StatusBar.html: status bar prompt field names the active tool and the next step (tool prompt, not menu-row help). NOT FOUND: WaterGEMS/WaterCAD menu-row help.
- **CITED.** Apple NSMenuItem.toolTip developer.apple.com/documentation/appkit/nsmenuitem/1514848-tooltip and Apple "Tooltips" (Online Help archive): help tags exist on menu items as an optional property; HIG menu pages (developers.apple.com/design/human-interface-guidelines/macos/menus/menu-anatomy/) say nothing about descriptions. macOS menu items otherwise have none and no status bar.
- **CITED.** Blender Tooltips guideline developer.blender.org/docs/features/interface/human_interface_guidelines/tooltips/: hover tooltip carries name, description, shortcut, on menu items too. Office: Enhanced ScreenTips (support.microsoft.com/en-us/office/show-or-hide-screentips-72d92d6a-6d2a-40fd-9ac2-fb9413ffce18), ribbon.
- **NOT FOUND.** A shipped always-visible description line under menu rows in these products; VS Code palette / Windows 11 search descriptions not checked. Do not claim in-menu description is absent in the wild.
- **SPECULATION.** The industry norm is a hover tooltip on the row; status-bar menu help was real (Win32 MenuHelp, AutoCAD to 2014) and is being retired. Touch has no hover, which favours Ida's in-menu line for phones only.

---

## 2026-10-04 -- Mary: Graphs fly-out order; the term for a scenario's value

- **CITED.** EPANET 2.2 manual ch.9 (epanet-manual.readthedocs.io/en/latest/9_viewing_results.html) table order: Time Series, Profile, Contour, Frequency, System Flow. EPANET GUI source Uglobals.pas (OpenWaterAnalytics/epanet-gui): TIMESERIESPLOT=0, PROFILEPLOT=1, CONTOURPLOT=2, SYSFLOWPLOT=4 (Frequency = 3); Dgraph.pas sets RGGraphType.ItemIndex := TIMESERIESPLOT as default.
- **OBSERVED.** Our fly-out order: js/looped-network.js:40617-40645 Profile, Time series, Frequency, Contour, Flow balance. Tom's ruling 2026-10-01 (comment at :40603) set Profile, Time series, Frequency.
- **NOT FOUND.** epanet-js app's own graph menu order (docs/roadmap pages give no order).
- **CITED.** Bentley WaterGEMS help "Overriding Inheritance" docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20Help%20SS6-v1/en/GUID-2C00D0E23DE543AABE7B9A72E13A69F3.html: "A child can override inherited characteristics by specifying a new value... considered local to the child"; "Local values can also be removed at any time, reverting the characteristic to its inherited state." Editor first-column checkbox marks changed (local) records; unchecked = inherited. Same family: "Base and Child Alternatives", "Minimizing Effort through Attribute Inheritance" (SewerGEMS).
- **CITED (search summary only).** InfoWater Pro: unique Data Sets per scenario give "unique data in that scenario" (Autodesk learn / help.innovyze.com Scenario Explorer); the word "override" not confirmed there.
- **OBSERVED.** The exact string "Type a scenario's own value" is not in lib/lang.ec.en.php. Nearest: lpn_scenario_override(_tip) :2975-2977, lpn_scenario_mark_tip :2965, lpn_scenario_overrides_tip :2966, lpn_scenario_push_none :3007, lpn_delete_drops_overrides :3024. :2944-2957 records Tom's 2026-08-14 "custom" ruling and the translation reason against "Own" (eigenvalue calque).
- **SPECULATION.** "Override" (verb/noun) is the industry word (Bentley); "local" is Bentley's adjective. Keep "Base" and "Custom" labels already ruled; use "override" in tips only.

## 2026-10-04b -- Mary: tip verb mood, Click vs Specify, Tick
- **CITED.** Microsoft Style Guide, Describing interactions with the UI, learn.microsoft.com/en-us/style-guide/procedures-instructions/describing-interactions-with-ui : "Don't use input-specific verbs, such as click or swipe"; Select for buttons/checkboxes/menu items; Clear for unchecking; Choose for preference; Enter for values.
- **CITED.** Google developer style guide developers.google.com/style/ui-elements : "Be wary of check and uncheck... use select and clear"; lists Click, Tap, Select as verbs.
- **CITED (search summary).** GNOME HIG, developer.gnome.org/hig/guidelines/writing-style.html: imperative verb for menu-item tooltips. Apple HIG foundations/writing: verb in base form for action labels. Material tooltips m3.material.io/components/tooltips/guidelines: short, descriptive, no grammatical rule.
- **CITED (search summary).** AutoCAD LINE prompts: "Specify first point:", "Specify next point or [Undo]:" (peachpit.com/articles/article.aspx?p=3188176&seqNum=5).
- **NOT FOUND.** Apple help-tag mood rule, Apple select/deselect (not verified), Microsoft tooltip mood page (404), EPANET GUI hints.
- **OBSERVED.** lib/lang.ec.en.php: 287 lpn *_tip; first word imperative ~50, third-person -s ~24, "The/How/What/A/This" noun-phrase ~100+, "You" 0. Click 51 lpn lines, Specify 0, tick 3/untick 2, uncheck/checked 2-3, "clear the box" 1.
- **SPECULATION.** Recommendations in the report below.

## 2026-10-04c -- Mary: Task 764 re-asked; sources re-verified, post-adoption recount
- **OBSERVED.** This question was already answered: entry 2026-10-04b above, and Tom adopted all three recommendations the same day (dev/language-strings.md:137-155, commit 32466a74). The ROADMAP row 764 (dev/ROADMAP.md:392) still reads as open. Do not redo the research; audit compliance instead.
- **CITED (page read in full, 2026-10-04).** Microsoft Style Guide, Describing interactions with the UI, learn.microsoft.com/en-us/style-guide/procedures-instructions/describing-interactions-with-ui: "use generic verbs that work with any input method. Don't use input-specific verbs, such as click or swipe." Select = button, checkbox, list value, link, menu item; Clear = "Clearing the selection from a checkbox. Clear the Header row checkbox."; Choose = by preference; Enter = value. No "Specify" row.
- **CITED (page fetched, summarised).** Google developer style guide developers.google.com/style/ui-elements: Click, Tap, Select all listed as acceptable; "select" and "clear" rather than "check"/"uncheck"; checkbox one word. Google, unlike Microsoft, tolerates click (and tap) as device verbs.
- **CITED (search summary, not primary page).** GOV.UK: "Don't use 'click' when talking about user interfaces because not all users click. Use 'select'" (guidance.publishing.service.gov.uk A to Z style guide); Design System checkboxes hint text "Select all that apply". "Tick" not found in GOV.UK component docs: even the British government says select and checkbox.
- **CITED (search summary of Apple Style Guide June 2026, help.apple.com/pdf/applestyleguide/en_US/apple-style-guide.pdf; re-verify before quoting).** Checkbox: selected/unselected, avoid checked/unchecked; "choose, not select, for menu items"; general UI: select. NOTE this differs from Microsoft (Select a menu item) and from our ruling 2 (Select a menu item). Minor, untranslatable difference; Microsoft is the one we followed.
- **CITED (search summary).** AutoCAD "Specify first point:" prompts (peachpit.com/articles/article.aspx?p=3188176&seqNum=5). So Specify is a CAD prompt verb for a point, not a general UI verb in any of the five guides.
- **NOT FOUND.** Any style guide recommending Specify as the device-neutral verb for buttons; any guide ruling mood of tooltips beyond "short". Tick/untick has no support in Microsoft, Google, Apple, GOV.UK; only a UK vs US colloquial difference (grammarden.blog, low quality).
- **OBSERVED (recount after the pass, lib/lang.ec.en.php, comment lines excluded).** 297 `_tip` keys. Click/click 8 lines, 2 of them not double-/right-click: :535 install_desktop_steps_html "Click the install icon", "Click Install" (browser UI, arguably a real click). Tap 3, Press 36 (mostly keys), Select 48, Specify 27 (:798, :842-847). Residual rule-3 breaches: :1733 lpn_scenario_override_tip "Checked means...", :1739 lpn_scenario_basic_tip "Checked, ... Unchecked" (checkbox states, should be selected/cleared). Other check/checked (:2393-2472) mean verify, which is fine. Comments :1546, :2642, :2692 say unticked/tick box, not visitor-facing.
- **SPECULATION.** The two :1733/:1739 strings and :535 are the audit's whole remaining work. Translation: imperative-for-command maps to the infinitive menu convention in es/pt/fr/it, to imperative in ru/uk/de; a noun-phrase tip translates cleanest everywhere (no mood choice); "You can" forces a modal that several languages (zh, id, sw) handle loosely, which supports ruling 1.

## 2026-10-05 -- Mary: is a water-quality Source its own asset type in Find?

- **CITED.** EPANET 2.2 [SOURCES]: a property of a node (Node ID, type CONCEN/MASS/FLOWPACED/SETPOINT, strength, optional pattern), any node. OWA-EPANET Toolkit [SOURCES] page wateranalytics.org/EPANET/_sources_page.html; EPANET 2.2 manual (usepa.github.io/EPANET2.2/3_network_model.html).
- **CITED.** epanet-js API: SourceQual=5, SourcePat=6, SourceType=7 are NodeProperty values (epanetjs.com/api/project-functions/enumerated-types/). Toolkit-level, node properties. epanet-js APP's Find/filter behaviour: NOT FOUND.
- **CITED.** EPANET GUI Map Query (epanet-manual.readthedocs.io/en/latest/9_viewing_results.html, "Submitting a Map Query"): only examples pressure/velocity; source not mentioned. Data Browser/Map browser source treatment: NOT FOUND in text.
- **CITED.** WaterGEMS: junction attribute "Is Constituent Source?" (Boolean) on the node (docs.bentley.com Junction Attributes GUID-982FB2039EB64BF69F99499D52BF5E62). A node property, not an element type. FlexTables filtering on it: inferred only, not read.
- **NOT FOUND.** InfoWater, QEPANET, ghydraulics treatment of sources in query/selection. Not searched deeply; no evidence either way.
- **OBSERVED.** Find scopes js/looped-network.js:18238-18262: Everything, Junction, Reservoir, Tank, Pipe, Pump, Valve, Text, Customer; "Everything" offers ID only (:18283-18287). No all-nodes scope. Customer is already a non-node scope. Source columns (type, quality, pattern) sit on every node kind's table: :23652 (junction), :23682 (another node kind), comment :23136 "on every kind of node".
- **SPECULATION.** Industry treats a source as a node attribute. Best fit for us: a Find scope "Source" defined as nodes with non-blank sourceQuality (virtual, like a saved filter), or a node-group scope; Tables needs nothing since columns exist on all three node tables.

## 2026-10-05 -- Mary: GIS plugins / Esri / GIS-to-model gap (folded in 2026-10-06 from gis-plugins.md; full report there)

- **CITED** (plugins.qgis.org plugins.xml feed; GitHub and GitLab APIs, 2026-10-05). Alive free QGIS water-modelling tools are two: QGISRed (UPV Valencia, v0.18 of 2026-04-30, Windows-only, English-only, GPL-2.0 on GitHub) and Giswater (BGEO Barcelona, v4.17.4 of 2026-10-05, GPL-3.0, needs PostgreSQL). QEPANET (2024-10-10), QWater (2024-08-16), GHydraulics (2014), qgis-epanet (archived 2018) dormant or dead. 2026 newcomers: Gusnet (Angus McBride, WNTR-based, translated), Net2INP, HidroModelagem.
- **CITED** (Esri doc.arcgis.com, Water Utility Network Foundation intro). Esri ships no hydraulic solver; hydraulics is third-party and paid (InfoWater Pro, WaterGEMS inside ArcGIS Pro; MIKE+).
- **CITED** (gis2inp.com meta description; epanet-to-gis README; WNTR docs). Shapefile/GeoJSON to .inp already exists in a browser (gis2inp.com, owner not found; epanet-js model builder) and in Python (WNTR). "Nobody does shapefile to model in a browser" is FALSE.
- **CITED** (Esri and GDAL docs). Shapefile: 10-character field names, 254-character text, no nulls. Utility Network lives in a geodatabase, not a shapefile.
- **OBSERVED.** No shapefile/GeoJSON/GeoPackage code in js/, lib/ or Looped-Network.php as of 2026-10-05; js/vendor/proj4.js is vendored.
- **SPECULATION.** Shapefile+GeoJSON in behind one mapping and snap step; GeoJSON out first. Superseded for contact order by the 2026-10-06 entry below.
- **NOT FOUND.** Share of shapefile vs geodatabase vs GeoPackage in modeller hand-offs; QGIS base in US utilities; gis2inp owner or licence; WNTR GeoDataFrame column names; QGISRed .NET core licence.

## 2026-10-05 -- Mary: AutoCAD interchange (folded in 2026-10-06 from autocad-interop.md; full report there)

- **CITED.** Bentley WaterGEMS runs inside AutoCAD (docs.bentley.com GUID-56290ADE...); Drawing Synchronization makes the model database master (GUID-DA9A9348...); ModelBuilder joins pipe ends to nodes by Tolerance, with Create-nodes-if-none-found (GUID-A603FA94...); Sync In/Out keyed on GIS-IDs (GUID-18AEF6FB...); DXF export is one layer per link/node/polygon type with prefix/suffix (GUID-E05C64F3...).
- **CITED (search summary of Scribd manuals).** EpaCAD (UPV ITA): DXF to .inp, layer selection, connection tolerance, preview. DXF2EPA (2001) withdrawn. Autodesk has no pressure-network export (Autodesk Community idea 7968418; 403 to my fetcher).
- **CITED.** DXF XDATA: app name 31 bytes, string group 255 bytes (Autodesk DXF Reference). @mlightcad/libredwg-web is GPL-3.0 and reads DWG in a browser; ODA web SDK needs the roughly $7,500 tier (search summary; re-verify at opendesign.com/pricing).
- **SPECULATION.** ASCII DXF export, layer per type, id in XDATA; DXF import by selected layers with tolerance and preview; id-keyed round trip that never deletes. Not to send a drawing to Autodesk Platform Services (an upload).
- **NOT FOUND.** Any maintained open-source DXF-to-EPANET tool; usage numbers for any converter.

## 2026-10-05 -- Mary: coded survey points (folded in 2026-10-06 from survey-codes.md; full report there)

- **CITED.** Carlson Special Codes (2021 PDF): same-code joins, group numbers (RP1, RP2), PointCAD +0/-0, JPN<point> joins to a named point; Field to Finish manual: `.TC.EP.FL`, and `WV.W1` valve node plus line start.
- **CITED (search summaries).** Civil 3D linework code sets: Begin/Continue/End/Close, CPN connect to point number, RPN. Trimble Access: Start/End join sequence.
- **CITED.** PennDOT Survey Feature Codes: WL water line, WV water valve, FH fire hydrant, WM water meter.
- **OBSERVED.** js/lpn-survey.js reads Description (:81-85) and makes junctions only (:9-11).
- **SPECULATION.** Reuse JPN/CPN for tees, group numbers for lines, a PennDOT-based default code table.
- **NOT FOUND.** A utility-authored code list; a cross-vendor tee standard.

## 2026-10-06 -- Mary: who to write to, and what survives in a DXF (Tom's replies to the GIS/AutoCAD/survey notes)

### A. People and channels (all publicly published routes; ranked by likelihood of a useful reply, which is SPECULATION)

- **CITED.** Gusnet: author Angus McBride (GitHub @angusmcb), github.com/angusmcb/gusnet, 952 commits, Issues and Discussions open, gusnet.org; plugin translated (English, French, Spanish, Italian, Dutch, Arabic...); QGIS-to-WNTR model, simulation and results in one plugin (page fetched 2026-10-06). One person, active, translation-friendly: the likeliest to answer.
- **CITED.** epanet-js: Luke Butler and Sam Paya, Iterating. Help Center and support@epanetjs.com (epanetjs.com/blog/2026/02/10/epanet-js-january-2026-progress-report/). That report also describes a **Founding Partner program**: five partners, four spots open then (Optimatics first, Affinity Water second), direct access to the product team. It also lists GIS-import work (post-import topology review tool, customer-point patterns, head inferred from elevation). Founding Partner is aimed at organisations that rely on modelling, so it fits Tom's firm, not the GPL project; he is already in contact with Luke (dev/luke-butler.md). CORRECTION-FLAG: a LinkedIn search snippet (ca.linkedin.com/in/lukepbutler) still reads "Director of Innovation, Qatium"; I could not load the page (HTTP 999). Treat his employer as unverified; the Iterating link is from dev/luke-butler.md.
- **CITED.** QGISRed: development led by Prof. Fernando Martinez Alzamora (REDHISP, IIAMA, UPV); implementation by the company WaterPi under Nestor Lerma (search summary of qgisred.upv.es/en/presentation/; page itself returned 502, re-verify). Search summary lists fmartine@hma.upv.es and info@iiama.upv.es, +34 96 387 98 20 (from qgisred.upv.es legal page and UPV IIAMA page). Public channel that demonstrably answers: GitHub Issues at github.com/qgisred/QGISRed (GPL-2.0, 2,264 commits, 58 open issues, Code of Conduct and CONTRIBUTING files). Issues #80 ("Importing valves as points and splitting line") and #126 ("Error in .inp import") exist and are on-topic. The Spanish-language UPV group has published all along (GISRed v1.0, EpaCAD): they are academics who want users and citations.
- **CITED.** Giswater: BGEO (Granollers, Barcelona) and the Giswater Association. info@giswater.org, info@bgeo.es, +34 938 600 293; forum giswater.org/forum (4 languages, 9,309 members, 59 topics and 175 posts, last post about 8 months before 2026-10-06: weak); GitHub org github.com/Giswater, issues at github.com/Giswater/giswater_qgis_plugin. People (bgeo.es/en/team): Xavier Torret, partner director (R+D); Josep Lluis Sala, partner director, treasurer of the Giswater Association, secretary of Asociacion QGIS Espana, listed as president of the Association in a search summary; Edgar Fuste, DevOps coordinator; Jordi Blanch, DevOps manager; Albert Bofill, GIS coordinator; Claudia Rodrigues, community manager. David Erill, an early principal developer, is now freelance (linkedin.com/in/daviderill). The Association has an "Opportunities" section and sponsorship route. A services company with customers: expect a commercial angle (training, integration) rather than a code swap.
- **CITED.** OWA-EPANET: community maintainers, "OWA Discussions" at github.com/orgs/OpenWaterAnalytics/discussions and Issues at github.com/OpenWaterAnalytics/EPANET (1,595 commits on dev; releases through 2.3 listed). Named in the EPANET 2.2 manual: Lewis Rossman, Michael Tryby, Feng Shang, Robert Janke, Terranna Haxton; Elad Salomons contributor. Not a GIS project; ask only about the `.inp` side (our [SCRIPT] and extension handling), not collaboration on GIS.
- **CITED.** WNTR (Revised BSD): leads Katherine Klise (Sandia, kaklise@sandia.gov) and Terra Haxton (US EPA, haxton.terra@epa.gov), as printed on the project page; Issues at github.com/USEPA/WNTR; docs say "email the contacts listed on the WNTR GitHub webpage" and "welcomes software contributions". Federal and slow; the useful question is narrow (the GeoDataFrame column schema).
- **NOT FOUND.** An email or contact route for gis2inp.com's owner; a QGISRed discussion forum other than GitHub Issues; Giswater forum staff answering within the last year.
- **SPECULATION (ranking).** 1 Gusnet (one author, Discussions, translation overlap). 2 QGISRed via GitHub Issue and a plain email to Martinez Alzamora (their stated worldwide-dissemination aim; their schema is "very simple" per gis-plugins.md). 3 epanet-js via support@ (already a relationship; Founding Partner is the formal door, for Tom's firm). 4 BGEO via info@ (commercial). 5 WNTR (narrow schema question). 6 OWA (side question only).
- **SPECULATION.** Openers Tom could use (his words, first-person, plain). Gusnet: "I build a free browser editor that reads and writes EPANET .inp in 27 languages; what layer and field names does Gusnet write, so I can open its output directly, and may I send you my water glossary for your translations?" QGISRed: "Your plugin is Windows-only and English-only; mine runs in any browser and never uploads a file. Would you share the project-folder field schema so I can open a QGISRed model, and would a translated viewer be useful to your users?" BGEO: "Your users already export .inp; I would like to know whether a no-install browser viewer in 27 languages would help the municipalities you train."

### B. Carrying attribute data in a DXF (what survives, and who can SEE it)

- **CITED.** Layers: universal, visible in every program, survive any DXF. Block attributes (ATTRIB/ATTDEF): visible and editable in plain AutoCAD (double-click Edit Attribute), and the US utility CAD-to-GIS standards use exactly them: New Jersey American Water's "CAD to GIS Submission and Format Conversion" (amwater.com/njaw/resources/customer-resources/CAD_Standard_Documents.pdf, Rev 5/13) tells consultants to use attributed blocks for valves, hydrants, blowoffs and manholes with Feature IDs, rim and invert elevations, edited with the Attribute Editor, DWG submitted; Charlotte County (FL) Utilities CADD Standards (charlottecountyfl.gov .../cadd-standards.pdf, search summary) names blocks and layers such as CU-FIRE-HYDR and CU-REC-VALVE and says exact name matching is required for CAD to GIS.
- **CITED.** XDATA: part of DXF since R12, 16 kB per entity (ezdxf docs, ezdxf.readthedocs.io/en/stable/tutorials/custom_data.html); invisible in the AutoCAD interface without LISP (ezdxf; Tom is right) but BricsCAD ships XDLIST, XDATA and XDEDIT Express commands and an Entity Data editor (help.bricsys.com XDLIST/XDEDIT pages; forum.bricsys.com/discussion/36183). ZWCAD stores shapefile attributes as XDATA via Spatial Manager (spatialmanager.com); Spatial Manager does the same for AutoCAD and BricsCAD, so a paid third-party product already treats XDATA as the carrier. XDATA follows geometry when the user moves, rotates or copies the entity; extension-dictionary data does not (ezdxf).
- **CITED.** Extension dictionaries/XRECORD: need DXF R13/14 or later, unlimited size, "AutoCAD simply ignores" what it does not understand (ezdxf), not visible without code.
- **CITED.** Map 3D Object Data (the ADEDEFDATA, ADEATTACHDATA, ADEEDITDATA commands, hence "ADE"): schema-based tables, visible in the Properties palette of Map/Civil 3D only; it does NOT survive DXF export from plain AutoCAD (cadforum.cz/en/converting-object-data-od-to-xdata-xd-in-autocad-map-3d-tip14620; novedge.com AutoCAD metadata tip); the Autodesk Community idea "DXF Export (_MAPTOACAD) - Object Data" (forums.autodesk.com .../idi-p/6257205) records that _MAPTOACAD drops it. The community workaround is the free LISP OD2XD, converting OD to XDATA. **So ADE data is the one carrier that is not usable by all DWG software; Tom's suspicion is correct.** Reading it from a DXF is therefore moot; reading XDATA that OD2XD or Spatial Manager wrote is possible.
- **CITED.** Plain AutoCAD cannot import a shapefile: MAPIMPORT needs the Map 3D toolset or Civil 3D (Autodesk support article "How to import SHP files ... Civil 3D or Map 3D"; autodesk.com/support/technical/article/.../Opening-drawings-with-SHX-SHP-and-DBF-files.html). Tom's premise holds for core AutoCAD and LT.
- **CITED.** AutoLISP runs in AutoCAD LT from 2024 on Windows (not Mac; no VLIDE; no ObjectARX or .NET) (help.autodesk.com AutoCAD-LT-WhatsNew AutoLISP (AutoCAD LT 2024); autodesk.com/blogs/autocad/autocad-lt-2024-autolisp). A .lsp file therefore reaches LT users of the last three versions, and BricsCAD (LISP, DCL, .NET and BRX, bricscad.octave.com/en-us/developer-resources) and ZWCAD, but a .NET app does not reach LT.
- **CITED.** LibreCAD and QCAD: LibreCAD's libdxfrw has had trouble reading block XDATA (github.com/LibreCAD/libdxfrw/issues/58), and extended block attributes from an AutoCAD DXF are not displayed (LibreCAD issue #1947); QCAD Professional (not the community edition) loads and saves block attributes and shows them in the property editor (qcad.org features page). So in the free CAD tools only layers and plain text are reliable.
- **NOT FOUND.** Documentation on whether DraftSight preserves or shows XDATA (its API is Pro/Enterprise only); a Bricsys statement of what XDATA survives a trip to AutoCAD; a test of any program here. All of this is search summary and documentation, not a test with files.
- **CITED.** DXF version: LWPOLYLINE does not exist in R12; R2000 (AC1015) is the lowest version that carries it and is what ezdxf recommends for it; R12 (AC1009) is the maximum-compatibility floor (ezdxf docs; cadshift.com/blog/dxf-version-r12-r2000...). LibreCAD reads and writes R12, R14, 2000, 2004, 2007 and now 2010, 2013, 2018 (github.com/LibreCAD/LibreCAD/pull/2926; its FAQ). **SPECULATION: target DXF R2000 (AC1015), ASCII**: lowest version with LWPOLYLINE, XDATA, ATTRIB and extension dictionaries, readable by every program above, and unchanged by Autodesk's later releases (the DXF reference for R2000 is still the one everything reads).

### C. Demand for "dumb annotated network" versus live sync

- **CITED.** EPANET itself has always exported its map to DXF (File > Export > Map > Drawing Exchange File; nodes, links, labels, colours by viewed property): EPANET manual and openepanet.org threads. Users asked for more: a request for drawings for "tender documents and contracts" without buying AutoCAD (groups.google.com/g/epanetd/c/w1YVRwntTZs), where the answer is that the export is "a scalar map for reference", and the third-party EPANET Plus add-on "improved map export to DXF" (water-simulation.com/wsp/2011/04/21/epanet-plus-improved-map-export-to-dxf/; page unreachable, expired certificate; the title is the evidence) exists because IDs and properties are missing. That is direct evidence that a **dumb annotated network DXF (layers, ids and results as text or attributes) is a long-standing want**, and that the stock export does not satisfy it.
- **CITED.** Inbound: "How to transfer an AutoCAD or ArcGIS file to an EPANET input file?" (openepanet.org/Topic/21911/autocad-to-epanet2); answers: WaterCAD, DWG to WMF as backdrop, dxf2epa. Also openepanet.org/Topic/21733 (DXF conversion utility), and DXF2EPA/EpaCAD.
- **CITED.** Live sync exists as a paid product and only inside AutoCAD: WaterGEMS/WaterCAD run in AutoCAD with ModelBuilder and Sync In/Out (see 2026-10-05 entry above); PressureCAD (built on EPANET, works inside Civil 3D, imports and exports .inp; augi.com/articles/detail/improve-your-water-distribution-workflow-with-pressurecad) and Urbano Hydra (hidrasoftware.com) are the Civil 3D-side options. Autodesk Community idea "Export Pressure Network to EPANET" (forums.autodesk.com .../civil-3d-ideas/.../idi-p/7968418) and forum answers state Civil 3D pressure networks export nothing to LandXML for hydraulics (search summaries). So the Civil 3D Pipe Networks route has a documented missing export, which is a gap, but nobody has shown demand numbers.
- **NOT FOUND.** Any count of users wanting either; any utility standard that asks for a hydraulic model in DXF. The utility standards found ask for as-built attributed blocks, not model output.
- **SPECULATION.** Annotated DXF export is cheap, serves the "tender drawing" population, and matches what utilities already ask consultants for (layers plus attributed blocks). Live sync is a different product with a paid incumbent.

### D. Bricsys / ODA

- **CITED.** Bricsys is now **Octave**: Hexagon distributed Octave's shares on 2026-05-28; the legal entity Bricsys NV continues; the brand "Bricsys" is retired; the product is "Octave BricsCAD", developer pages moved to bricscad.octave.com (digitalengineering247.com/article/bricsys-is-now-octave; dailycadcam.com/bricsys-becomes-octave; bricscad.octave.com/news/bricsys-update-hexagons-potential-newco-spin-off-to-operate-as-octave). Octave also holds Hexagon's Safety, Infrastructure and Geospatial division. Anything Tom or the repo calls "Bricsys" needs the new name beside it.
- **CITED.** Developer program: free registration as a developer gives free access to the BRX SDK (C++, ObjectARX-compatible), .NET API, LISP, DCL, COM; an Application Catalog to browse and submit apps; a developer forum (bricscad.octave.com/en-us/developer-resources, registration link /protected/registerDeveloper?type=developer; forum.bricsys.com). The Bricsys forum has an active developer community (Roy Klein Gebbinck, James Maeding recommend XRECORD and XDATA). No price listed.
- **CITED.** ODA: non-profit consortium; DWG toolkit (Teigha, now Drawings SDK) for paying members; end users pay nothing. The Drawings inWEB (browser) SDK web tier is about $7,500 (search summary, 2026-10-05 entry). Not a fit for a free GPL project; LibreDWG-web (GPL-3.0) is.
- **SPECULATION.** Tom's question "is attached data usable by all DWG software" is best asked on forum.bricsys.com (developer section) where he can post a test DXF and anyone can open it; that costs nothing and answers for BricsCAD within a day. He does not need a corporate contact. For his own 30-year AutoCAD background that is also where LISP-in-BricsCAD questions get answered.

## 2026-10-06 — Data Interface Manager: what established tools do
- **CITED.** WaterGEMS ModelBuilder Connections manager: a "connection" stores datasource location, field mappings (reusable), build options (create/remove/update), and snapshot-based sync; Sync In/Out re-run it. Key field choice (GIS-ID or label) is a mapping step. docs.bentley.com .../OpenFlows WaterGEMS-v2026/Help/.../GUID-7E5C655FB857474DBC87944DABD480F5.html
- **CITED.** ModelBuilder failure modes: "Invalid Esri ShapeType" when .shx/.dbf missing; fix is re-export shapefile; duplicate labels break sync (Network Navigator "Duplicate Labels" query). Bentley KB KB0057925; docs "ModelBuilder Error Messages".
- **CITED.** InfoWater Pro GIS Gateway: Field Mapping tab before exchange; Import Manager and Export Manager are separate dialogs; with Spatial Join relate type on new records it reports "Exchange Succeeded" and imports nothing (autodesk.com support article "The GIS Gateway in InfoWater Pro will not import anything when using the Spatial Join Relate Type"). A silent success.
- **NOT FOUND.** Forum praise/curse at volume for these dialogs; only KB articles surfaced. QGIS/Gusnet, Civil 3D data shortcuts, InfoWorks centre not examined this pass.
- **OBSERVED.** positioning.md ~line 420: epanet-js "Choose your model builder" dialog is one import path only.
- **SPECULATION.** Established tools split Import Manager / Export Manager (InfoWater) or one Connections list (Bentley); neither is a single Format x Scope picker. Our "never silently drop" rule already beats the InfoWater silent-success trap.
No wishlist change.
## 2026-10-06 (feat/geojson): Gusnet, how a user loads a network, and how to reach its author

- **CITED.** Gusnet loads an EPANET file directly: its Processing Toolbox has an algorithm "Import from EPANET .inp file" ("type 'Net3.inp' into" it if unsure), and a "Create Template Layers" algorithm for an empty model (www.gusnet.org/user-guide/principles.html; github.com/angusmcb/gusnet README). The Processing Toolbox is View > Panels > Processing Toolbox.
- **CITED.** A model is up to six ordinary QGIS layers: three point layers (junctions, reservoirs, tanks) and three line layers (pipes, valves, pumps), each of one type, with Gusnet's exact field names; any layer of the right geometry with the required fields can be used (www.gusnet.org/user-guide/model-layers-attributes.html). One mixed-type GeoJSON therefore does not drop in; it has to be split into six layers first. The .inp is the better route.
- **CITED.** Contact: the author is Angus McBride (maintainer `angusmcb`; plugins.qgis.org/plugins/gusnet/). The only channel is GitHub Issues (github.com/angusmcb/gusnet/issues). The docs themselves say "please raise an issue on the github repository" (www.gusnet.org/user-guide/run-simulation.html). GitHub Discussions is switched off (GitHub API, has_discussions false, 2026-10-06), and his GitHub profile lists no email, site or name. **NOT FOUND:** any email or forum.

## 2026-10-08 — "When was this photo taken?" Mapbox dates, and who else offers them
Tom's question (2026-10-08): can we show aerial photo flight date; is there such a layer; does Mapbox offer historical photos. Answer: Mapbox, no on both; Esri and Microsoft do, with terms that do not fit us.

- **OBSERVED.** The page shows Mapbox satellite raster tiles and OSM tiles; a fifth service needs a new privacy.php paragraph (CLAUDE.md, "Four third-party requests" and "Basemap and terrain" bullets; js/lpn-terrain.js). Not re-read for line numbers this pass.
- **CITED.** Mapbox Satellite exposes no capture date and no historical imagery. Its reference page lists no vintage field or API, says imagery "is not improved on a set schedule and is updated when and where it becomes available", and mixes sources by zoom (MODIS low, Maxar mid, Vexcel/open high): docs.mapbox.com/data/tilesets/reference/mapbox-satellite/. A search summary of Mapbox material says it is largely composited so "timestamps are not offered", only imagery under about 2 years old and over 50 cm is considered, and there is no Google-Earth-style history (mapbox.com/imagery; search summary, the exact sentence not opened). OSM help threads ask the same question ("extract date info of satellite images mapbox", help.openstreetmap.org/questions/32740) with no API answer in the summary. NOT FOUND: any Mapbox vintage layer or historical product.
- **CITED.** Esri World Imagery has a citation layer, `.../World_Imagery/MapServer/4` (services.arcgisonline.com/arcgis/rest/services/World_Imagery/MapServer), queryable by Identify for resolution, collection date and source at a point (search summary of Esri docs and the "World Imagery with Metadata" web map; esri.com/arcgis-blog/.../wayback-with-world-imagery-metadata, page returned 403 to me). Dates are per source image, so a point query gives one date. Wayback keeps 80 versions of World Imagery back to 2014-02-20 (github.com/Esri/wayback; community.esri.com "Using World Imagery Wayback"). Wayback code is Apache 2.0 but "imagery is subject to the Esri Master Agreement or Terms of Use"; esri/wayback-core is the library for third-party apps. **Terms problem:** Esri Community answers say World Imagery "is not free and can only be used with an ArcGIS Online or ArcGIS Enterprise license" and is not available for commercial use without it (community.esri.com/.../are-esri-basemaps-free-to-use/td-p/1198118; .../inquiry-about-world-imagery/td-p/1569266; search summaries). I could not open the item page's terms (arcgis.com returned an empty shell), so this is community-forum evidence, not the licence text. OSM mapping is a special exemption (wiki.openstreetmap.org/wiki/Esri). Coverage worldwide, 0.3 m metro, 0.5 m US/W. Europe, 1 m elsewhere (Esri data-appliance help, doc.arcgis.com/en/data-appliance/latest/imagery-elevation/world-imagery.htm).
- **CITED.** USGS: NAIPImagery ImageServer has an `acquisition_date` field per image (imagery.nationalmap.gov/arcgis/rest/services/USGSNAIPImagery/ImageServer; also USGSNAIPPlus). Free, public domain, US only; NAIP is revisited on a multi-year cycle (en.wikipedia.org/wiki/National_Agriculture_Imagery_Program). No key found. Not useful for Ghana or Latin America.
- **CITED.** EOX Sentinel-2 cloudless: one global mosaic per year (2016-2024 editions), so the "date" is the year in the layer name, 10 m, free for non-commercial use with attribution "Sentinel-2 cloudless - https://s2maps.eu by EOX IT Services GmbH (Contains modified Copernicus Sentinel data 2024)", CC BY-NC-SA 4.0 for 2024; commercial under a separate EOX licence (eox.at/2025/03/sentinel-2-cloudless-2024/; tiles.maps.eox.at WMTS capabilities). Too coarse to see pipes; it is a year, not a flight date. GPL-compatibility of NC-SA data is a question for Tom; the tiles are fetched, not bundled.
- **CITED.** Google: terms forbid reaching satellite tiles by any route but Google Maps Platform, and forbid tracing roads, buildings, utility poles or power lines from its satellite layer (cloud.google.com/maps-platform/terms; developers.google.com/maps/documentation/tile/policies; search summary). Needs a billing account and key. Not viable for a no-account free tool.
- **CITED.** Bing: Get Imagery Metadata returns `vintageStart` and `vintageEnd` per tile (learn.microsoft.com/en-us/bingmaps/rest-services/imagery/imagery-metadata); Bing Maps for Enterprise retires 2028-06-30 and the Enterprise API is deprecated (blogs.bing.com/maps/2025/1/...). Azure Maps returns a `Data-Capture-Date-Range` response header on its imagery tile call, a range because tiles stitch several dates (learn.microsoft.com/en-us/answers/questions/1625971); satellite tile caching must respect Expires or 6 months (same page). Needs a Microsoft key and account, billing behind it. I did not find the free-tier size.
- **NOT FOUND.** Vintage of Mapbox/Maxar imagery over Ghana or Latin America specifically; a national-orthophoto (INSPIRE) survey (not done this pass); the Esri licence text itself; Maxar Vivid's own refresh policy.
- **SPECULATION.** (1) Cheapest honest answer for a visitor is not a date but a link or sentence: "Mapbox Satellite is a mosaic of mixed dates; no capture date is published". Costs one tip string. (2) Per-point date is only available from Esri (layer 4 Identify) and Azure/Bing headers, all behind account/licence terms that conflict with "no accounts"; Esri would be the only no-key-looking fetch and I could not confirm it is legal for us. Ask Esri in writing before building. (3) US users only: NAIP via USGS gives a free exact date, a small fetch, public domain, but it would be a fifth service and US-only. (4) Historical imagery: for design-sizing of small utilities the need is a recent photo, not history; history helps dispute and as-built questions (was the road there in 2015?). I found no evidence that our users ask. Unproven demand, large terms cost. Re-derive before relying.


## 2026-10-09 -- Mary: Scenario manager layouts elsewhere (Task 721 stage 6; Tom's design of 2026-10-09)
Brief: tree vs table, complaints, what the design misses (reorder, several Bases, copy vs share, batch). Search + page fetches only; no tool run.

- **CITED.** WaterGEMS/WaterCAD Scenarios Manager = a hierarchical tree plus toolbar: New Scenario (child of the current one, or a new Base), Rename, Delete (off while Base is active), Compute, Make Current, Expand/Collapse All. Its help page documents no move-up/down and no batch button. docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/35002.html
- **CITED.** In Bentley a scenario holds NO data: it is a pick of one alternative per category plus calc options; "alternatives can vary independently within scenarios and can be shared between scenarios"; deleting a scenario loses nothing, alternatives persist until removed in the Alternatives Manager (a second tree, per type). .../GUID-788E625A888A4F5AA19A52B7E780AFA9.html and 35002.html. So Tom's shape (tree of scenarios + one tree per category) is Bentley's shape. Bentley edits alternatives in a separate Alternatives Manager/property editor; Tom edits them in Properties/Settings under the current scenario, which differs.
- **CITED.** Bentley base vs child alternative: base holds local data for every element, a child holds only overrides and inherits live; "all data inherited from the base alternative are changed when the base alternative changes". Right-click base > New > Child Alternative. .../GUID-067F08A81CE747CDBDFB93AD301E0CFD.html. Same for scenarios (Virtuosity blog: you tick which attributes a child inherits).
- **NOT FOUND.** Whether Bentley allows several Base alternatives in one category: Creating Alternatives says "Each alternative type contains a Base alternative in the tree" and "New > Base" is offered for scenarios; not confirmed for alternatives. Duplicate: the pages fetched do not mention it.
- **CITED.** Batch run: Analysis > Scenarios > Compute button > Batch Run opens Batch Run Editor; a checkbox list of scenarios; Import/Export of the check state to a file; runs them consecutively. docs.bentley.com/LiveContent/web/Bentley%20HAMMER%20SS6-v1/en/35072.html (HAMMER page, same dialogue family; also a separate "Water Quality Batch Run" 76005.html).
- **CITED.** Scenario Comparison is its own tool (two scenarios, tables and graphs), not part of the manager. .../en/9800.html
- **CITED.** Reorder: no drag in WaterGEMS's manager per its help; drag-and-drop to move a scenario exists in Bentley OpenPaths' Scenario Manager (docs.bentley.com/.../OpenPaths%20Help-v1/en/GUID-34E09F90-114D-4955-B32F-1EFE3E572E66.html); MIKE+ added "Promote Child to Base" to define the base from a set of alternatives (dhigroup.com/technologies/mikepoweredbydhi/whats-new-mike/whats-new-water-resources, search summary). Re-parenting a Base under another is therefore a thing users ask for (MIKE+), not a thing WaterGEMS offers.
- **CITED.** InfoWater Pro: Scenario Explorer (create/delete/modify scenarios) plus a Dataset Manager; a scenario is a pick of Data Sets (Demand, Tank, Pump, Valve, Pipe, Control, Energy, Fireflow, Pattern, Curve, Quality ... Sets); a child can inherit a set from its parent or use a unique one; Scenario Comparison lists each set and its inheritance property. help.innovyze.com/display/infowaterpro/ (Scenario Explorer pages, Scenario Comparison). So InfoWater = Tom's design with the category trees folded into a flat "sets" list; its General tab holds Report/Simulation/Time option sets per scenario, i.e. settings are categories too. I could not open the layout page (summaries only) nor the Autodesk Learn video (403).
- **CITED.** KYPipe Pipe2024: no tree; each scenario is a separate .p2k file; two shown in the map, up to four side by side in Table View, differences highlighted red, elements matched by X,Y within a tolerance (default 10 map units), a "Fix Names" tool. Table editing across scenarios is its selling point. kypipe.com/scenario-management/. Closest to Tom's table idea.
- **CITED.** epanet-js (Pro): a locked "Main", first-level scenarios may change geometry and connectivity, lightweight child scenarios below swap demands/settings/attributes; a purple bar beside an edited attribute, hover for the original; quick graph shows current vs Main. roadmap.epanetjs.com/scenario-management ("Planned"; scenario comparison tool 5 votes). Its model is one Main and a two-tier tree, no categories.
- **CITED.** Synergi Water and AFT Fathom: Fathom's "Scenario Inheritance" and Scenario Manager use the same parent/child pattern (docs.aft.com/fathom/ScenarioInheritance.html). Synergi Water, MIKE+ layouts: NOT FOUND beyond the one MIKE+ line above.
- **NOT FOUND (said plainly).** Forum complaints. I searched Bentley Communities phrases (reorder, alternatives confusing, shared edits) and got only Bentley help pages, a Virtuosity blog and a slideshow; nobody's grievance surfaced. The honest result: no sourced user complaints about layout; everything under "what to change" is design reasoning from the documented structures, not user testimony. The community site needs a login-free fetch I could not do.
- **SPECULATION (re-derive before use).** 1. Reorder: tree users order by name or creation; a drag re-parent is a data change (inheritance), a drag reorder is cosmetic; the two gestures must look different and re-parent must refuse a cycle. 2. Several Bases: fine and common (Bentley New > Base; a Base is a self-contained copy). The risk is that Base of one category is not interchangeable with another's; the Scenarios table cell must list only that category's alternatives. 3. Copy vs share: Bentley shares by default (two scenarios pointing to one alternative; editing under one changes the other). Tom's "edit under the current scenario" makes that silent. Needs a visible "used by N scenarios" line and an explicit Duplicate, or the engineer edits Peak-hour demand "for this scenario" and changes six. 4. Batch run: every serious tool has it (Bentley checklist, saved check state). Our table could carry a Run column of checkboxes, and EPANET-engine runs are the slow ones. 5. Fold "Compare" into the table (a two-scenario diff column) since KYPipe and InfoWater both highlight differences.

## 2026-10-10 — Change element type in place (Mary)
- CITED: WaterGEMS has Morph + Batch Morph (docs.bentley.com WaterGEMS SS6 "Batch Morph", GUID-FCCD731E8AC34FED90C1075E745448A1): morph node type to another, scope all/selected/selection set, option for inactive nodes. The page does NOT state ID, data, pipe, or scenario behaviour. Nodes only; pipe-to-pump not found.
- CITED: WaterGEMS Active Topology (docs.bentley.com GUID-FFC89998D3C5492094DCB4929D6F05DA): topology changes (inactivating) go to the Active Topology Alternative of the current scenario. Says nothing about Morph. How Morph interacts with scenarios: NOT FOUND in public docs.
- CITED: epanet-js Oct 2025 progress report (epanetjs.com/blog/2025/11/06/epanet-js-october-2025-progress-report/): click a toolbar tank onto an existing junction to replace it; pipes stay connected. No scenarios in epanet-js, so no scenario question.
- CITED: DC Water Design Extension for EPANET (epanet.de/dcwaterdesign/manual.html.en, via search snippet; page fetch failed): "Change Node Class" copies shared attributes, deletes old node. Stock EPANET 2.2 GUI: none found.
- InfoWater Pro: only Merge Node, Switch Node, Change ID found (help.innovyze.com); no type change found. QGISRed: none found (Properties Editor edits properties only).
- SPECULATION: Morph being a plain topology edit is likely but unconfirmed.

## 2026-10-11 -- Mary: where the default pattern lives; scenario-tree buttons vs right-click; tree look (Tom, three questions)
- CITED. EPANET: default pattern is an [OPTIONS] "Pattern" entry; "ID label of a time pattern to be applied to demands at those junctions where no time pattern is specified. If no such pattern exists then demands will not vary" (epanet-manual.readthedocs.io/en/latest/8_analyzing_network.html); if unused, the global default label is "1" (wateranalytics.org/EPANET/_options_page.html). The GUI sets it in Project > Defaults > Hydraulics, repeated there "so they can be saved for future projects" (EPANET 2.2 manual s5.2, via search summary; direct fetch of s5 page 404). Tom's observation that the GUI refuses blank and fills "1" is not in any page I could read; unverified by me.
- CITED (source read, github.com/epanet-js/epanet-js @fa898b5). epanet-js app has no default-pattern setting that I could find. build-model.ts:354-367 resolves the .inp default (else "1") ONCE at import into each junction demand; a constant pattern is stored as none and the demand editor shows "constant" (demands-editor.tsx:203-204). Export writes no Pattern option (build-inp.ts:640-660).
- CITED. Bentley WaterGEMS: no project default pattern found. Each demand row's Pattern field defaults to "Fixed" (constant); choose a pattern, or the ellipsis button opens Patterns dialog (docs.bentley.com WaterGEMS SS6 GUID-CAEF7E9492B440EC995A7CFA0D362A2E). Blank not offered.
- CITED. InfoWater Pro: "Default Demand Pattern ... applied to all junctions that do not have a specific pattern selected", in Simulation Options, with a Browse button into the Pattern dialog (help-innovyze.refined.site/space/infowaterpro/18055648). What blank does: not stated.
- NOT FOUND: QEPANET, GHydraulics (not searched deeply), WaterGEMS curve defaults.
- CITED. WaterGEMS Scenarios Manager: toolbar = New (Base or Child), Delete, Rename, Compute, Make Current, Expand All, Collapse All, Help (docs.bentley.com .../35002.html). The help page documents no right-click menu for scenarios; Creating Scenarios says New button only (GUID-B9F73478...). A search summary claimed right-click Make Current/Compute/Rename/Delete; the page itself does not say so. Alternatives Manager: base via New button, child via right-click base > New > Child Alternative (GUID-630A2475...). V8i guide shows "Right-click on the scenario to New > Child Scenario" (idoc.pub watergems-v8i-users-guide). So: both, creation of children by right-click, rest by toolbar.
- CITED. InfoWater Scenario Explorer: toolbar only documented: Activate, New Scenario (child of highlighted), Reset, Delete, Edit Description, ID Counter, Save As Default, Copy, Replace, Paste as Child, Edit Active Scenario, Batch Simulation, Compare Scenarios (with parent), Exit, Help. No context menu documented (help.innovyze.com/space/infowater/17760545).
- NOT FOUND: any description of WaterGEMS tree icons, expanders, check marks, or drag to re-parent. Help says "hierarchical tree"; no drag documented (see 2026-10-09). Bentley OpenPaths Scenario Manager has drag to move.
- SPECULATION: Tom's Civil 3D tree is closer to a Windows-explorer idiom than to any water tool's documented tree; no tool needs matching.


## 2026-10-11 -- Mary: native-SI example networks; KY Pipe / Kentucky set (Tom, two questions)
- OBSERVED. examples/manifest.json ships Net3 world, Elm Street, Basic SI/US, Net1, Net2, Net3 (all US except Basic SI). L-Town and C-Town exist only as label-bench inputs (worktree feat-label-placer dev/lpn-spike/label-bench/networks/README.md), CC BY 4.0 each; that README already records KY/Anytown/Modena/Balerma CC BY-NC and Hanoi/Richmond/D-Town/Exeter "no licence found".
- CITED. Unit survey by reading [OPTIONS] of 264 .inp in github.com/KIOS-Research/EPANET-Benchmarks (repo has NO licence file; just a collection). ky1-ky15: Units GPM (US). Hanoi LPS or CMH, D-Town LPS, Richmond LPS, Gessler LPS, Balerma LPS, EXNET LPS, L-Town CMH, C-Town LPS.
- CITED. Mini C-Town, Salomons (OptiWater), Zenodo 14759988: CC BY 4.0, 186 junctions, 210 pipes, 2 tanks, 2 pumps, CMH, mini-bwcn.inp.
- CITED. L-Town: zenodo.org/records/4017659, CC BY 4.0; file read: 782 J, 2 reservoirs, 1 tank, 905 pipes, 1 pump, 3 valves, CMH.
- CITED. UKnowledge Kentucky/ASCE set (uknowledge.uky.edu/wdst, wdst_ky_valved): CC BY-NC 4.0 per page; KY1..KY18, each with description, EPANET file, KYPIPE file. Collection page states no licence.
- CITED. KYPipe demo (kypipe.com/demo-download/): 50-pipe cap, ships example files; their licence not found.
- NOT FOUND. Licence for Exeter CWS benchmark files, Richmond (Yorkshire Water permission), D-Town, Hanoi, Gessler.
- SPECULATION. Small SI teaching networks with a clear open licence are scarce; building our own from Net1/Net2 (EPANET is MIT) is the likely route. Not tested: whether our importer reads ky*.inp.


## 2026-10-12 -- Mary: specific gravity (EPANET unscaled vs our solver scaled), and is KYPipe on an antecedent list (Tom, two questions)
- **CITED.** EPANET dev/v2.3.1 `src/input1.c` initunits() (raw.githubusercontent.com/OpenWaterAnalytics/EPANET/dev/src/input1.c, read via fetch summary): `pcf = PSIperFT*SpGrav` (psi); kPa = `KPAperPSI*PSIperFT*SpGrav`; bar likewise; **`if METERS pcf = MperFT`; `if FEET pcf = 1.0`** -- no SpGrav. `EN_getnodevalue(EN_PRESSURE)` = `(NodeHead - El) * Ucf[PRESSURE]` (src/epanet.c). `EN_setoption(EN_SP_GRAVITY)` rescales Ucf[PRESSURE] only `if Pressflag == PSI || KPA || BAR`. So current EPANET scales head by SG only when the output unit is a force-per-area unit; in metres or feet it reports head of the fluid.
- **CITED.** It was not always so. EPANET v2.2 `src/input1.c` (same path, tag v2.2): SI branch `if METERS pcf = MperFT * SpGrav`, i.e. metres WERE scaled in 2.2. Issue #864 "Possible Incorrect Conversion of Feet of Pressure to Meters" (github.com/OpenWaterAnalytics/EPANET/issues/864, closed 2025-07-13): LRossman wrote "Specific Gravity is only used when converting a pressure head (in feet or meters) to a force per unit area (in psi or kPa)"; lbutler agreed and fixed it in PR #862 "Decoupled Pressure Units from Flow Unit System" (merged 2025-07-13; also added the `PRESSURE` option and EN_PRESS_UNITS: PSI, KPA, METERS, BAR, FEET -- ReleaseNotes2_3.md). The issue says most models use SG 1.0 so impact was minimal. So: a bug in 2.2, fixed on purpose by the author, now a deliberate rule. Caveat: these file contents reached me through a fetch summariser, not a clone (git clone/curl blocked here); the v2.3.1 tag showed the fixed code, which I did not reconcile with the 2025-07 merge date. Re-fetch the tag before quoting a version number.
- **CITED.** EPANET 2.2 manual, Units of Measurement (usepa.github.io/EPANET2.2/back_matter.html): "SPECIFIC GRAVITY is the ratio of the density of the fluid being modeled to that of water at 4 deg. C (unitless)"; pressure unit option lists psi, meters, kPa; the page gives no sentence on SG and pressure. NOT FOUND: any manual sentence saying metres ignore SG.
- **CITED.** WaterGEMS (docs.bentley.com WaterGEMS SS6, Calculation Options, 9007.html): "Liquid Specific Gravity -- Ratio of the specific weight of the liquid to the specific weight of water at 4 degrees C or 39 degrees F." The page says nothing of its effect on pressure. NOT FOUND: how WaterGEMS, InfoWater or Synergi report pressure at SG not 1; no source for any of them. Do not state their behaviour.
- **OBSERVED.** The built-in solver multiplies every reported pressure by SG, in all units: `js/lpn-solver.js:1070-1086` (comment: "exactly EPANET's own conversion"; applied to junctions and fixed-head nodes). The contour pressure grid does the same, `js/looped-network.js:9551-9556`. Our EPANET bridge always writes `Units LPS`, so EPANET answers in metres and does not scale; the code knows this: "EPANET scales only psi and kPa by Specific Gravity -- with SG 1.1 its junction pressures came back unchanged to the last digit" `js/lpn-epanet.js:112-115`, and makes no correction (tankGroundPressure adds none). The helper comment in `js/PipeHydraulics.lib.js:47` records `pcf = PSIperFT * SpGrav` for psi/kPa/bar only. Open question already on Tom's list: `dev/session-handoff.md:130`. Our tip: `dev/help-manual-source.md:133` "It changes the pressures a gauge would read, not the flows."
- **OBSERVED.** vendored engine is epanet-js 0.9.0 (`dev/reaction-rate-upstream.md:156`); credits.html says OWA-EPANET 2.3.5. I did not check which source revision 0.9.0 embeds; our own measurement (above) shows unscaled metres, so it behaves like current EPANET.
- **SPECULATION.** Our solver's comment is half right: scaling is correct physics for a gauge (psi, kPa, bar) and is what EPANET does there; it is wrong against EPANET in metres only because EPANET deliberately reports metres of the fluid. The honest rule is "scale iff the displayed unit is force per area". Our bridge, which forces metres, therefore cannot agree with a psi/kPa answer unless we multiply by SG ourselves after the call (engine gives head minus elevation in metres; the display layer already converts to the project's unit). Re-derive before relying.
- **Antecedent list (Tom's second question).** **OBSERVED.** No file keeps a list of antecedent or comparison software. `dev/positioning.md` has no named-competitor list (it argues against comparisons, lines 37-85); librewaternet.org `credits.html:93-106` ("Everybody who extended EPANET before we did") deliberately names no one ("the list is longer than we know and we would get it wrong"); `citations.html`, `features.html` and `epanet.html` name only EPANET, epanet-js and Mapbox/OSM (grep for KYPipe, WaterGEMS, InfoWater, Synergi in ~/webdev/librewaternet.org and ~/webdev/not-epanet.org: nothing). KYPipe appears only in dev notes (`dev/ROADMAP.md:420-422` example networks; this journal: minor-loss, scenario-management, example-network entries). Yes, I have cited KYPipe: minor loss (2026-09-05), Pipe2024 scenarios (2026-10-09), KY example set (2026-10-11), as a comparison point, never as an "antecedent".

## Antecedent and comparison software (standing list)

**For Mary's market research only** (Tom, 2026-10-12: *"The antecedent list is solely for Mary's use in market research."*). Never a source for public copy.
Started 2026-10-12 at Tom's request ("Mary should have a list of antecedent software"). One line each: name; origin/owner; years; licence/price class; what we learned or compared. Tag on every line. Items marked "not sourced" are from my background knowledge and must be sourced before anyone quotes them. This list is also the answer to "who is KYPipe to us": a comparison point we have cited since 2026-09-05, in no public page. Public naming is Tom's call (positioning.md argues against comparisons, lines 37-85; librewaternet.org credits.html:93-106 names nobody).

**Before software**
- **Hardy Cross method.** Hardy Cross, University of Illinois; 1936 (moment distribution, later applied to looped pipe flow); first computer solution 1957, Palo Alto water system. Method, no licence. Learned: our built-in solver uses the global gradient algorithm, not Cross loop balancing (CLAUDE.md, lpn_ section). CITED: "The History of Water Distribution Network Analysis: The Computer Age", doi.org/10.1061/40941(247)3, and the Queen's Univ. WDSA history, ojs.library.queensu.ca .../wdsa-ccw/article/download/11976/7539/22101 (via search summary; I did not open either).

**Lineage of the engine**
- **EPANET (1, 2, 2.2).** US EPA, Lewis A. Rossman; first appeared 1993, 2.2 the last EPA release; public domain (US government work). Our engine, file format (.inp), vocabulary, example networks. OBSERVED: ~/webdev/librewaternet.org/credits.html:61-88.
- **OWA-EPANET 2.3.x.** Open Water Analytics, community with EPA; 2.3 released 2024-07-17, 2.3.5 per credits.html; MIT. The engine we vendor. Specific-gravity fix of 2025-07-13 (PR #862, issue #864). OBSERVED: credits.html:87-88; CITED: github.com/OpenWaterAnalytics/EPANET/issues/864.
- **epanet-js.** Luke Butler; MIT; we vendor 0.9.0 (published 2025-01-28). The browser build of the engine; the Pro app has scenarios (a locked Main plus child scenarios) and a model builder. CITED: dev reaction-rate-upstream.md:156 (version); roadmap.epanetjs.com/scenario-management; github.com/epanet-js/epanet-js (source read, journal 2026-10-11).
- **EPANET-based GUIs and wrappers.** WNTR (US EPA, Python), the Gusnet QGIS plugin (Angus McBride, GPL-2.0, built on WNTR), QWater and GHydraulics (delegate to EPANET). Compared against for GIS import of pipe layers. CITED: dev/agents/market-researcher/gis-plugins.md:59, 129; journal 2026-09 line 2598.

**Commercial desktop products**
- **KYPipe (Pipe2000 ... Pipe2024, Pipe2026).** University of Kentucky, then KYPipe LLC; Don J. Wood (d. 2022) and Srini Lingireddy; begun in the early 1970s, described as the oldest hydraulic software still sold; versions Pipe2000, 2006, 2008, 2010 ... 2026; commercial, with a 50-pipe demo (journal 2026-10-11). Learned/compared: minor loss as a summed per-fitting list (ΣM), table-view scenario comparison with differences highlighted (kypipe.com/scenario-management), the Kentucky/ASCE KY1-KY18 example networks (CC BY-NC 4.0; Tom has asked the authors). CITED: kypipe.com/about-us/, kypipe.com/dr_wood_bio/ (search summaries 2026-10-12); journal 2026-09-05, 2026-10-09, 2026-10-11.
- **WaterCAD / WaterGEMS (OpenFlows).** Haestad Methods (founded about 1979 per a 2004 press item), bought by Bentley Systems 2004-08-02; commercial. Compared: the scenario/alternative model (a scenario picks one alternative per category; base and child inheritance), Morph, minor-loss collection, batch run, Compare tool. CITED: waterworld.com/.../bentley-acquires-haestad-methods (search summary); docs.bentley.com WaterGEMS SS6 pages cited in journal 2026-10-09 and 2026-10-10; dev/agents/market-researcher/watercad-migration.md.
- **InfoWater / InfoWater Pro (H2OMAP Water).** MWH Soft, renamed Innovyze 2011-03-28, now Autodesk; runs inside ArcGIS Pro; commercial. Compared: Scenario Explorer with data sets and inheritance, default demand pattern setting, no documented context menu. CITED: waterworld.com (Innovyze rename, search summary); help.innovyze.com Scenario Explorer; gis-plugins.md:93. Autodesk ownership date: not sourced.
- **H2ONET.** MWH Soft, later Innovyze; commercial; sat in the same suite as InfoWorks WS and H2OMAP. Compared: nothing found (default demand pattern not found). CITED (existence/owner only): waterworld.com H2ONET release items (search summary); journal line 223 (NOT FOUND).
- **Synergi Water.** Stoner Associates lineage (the Stoner model was a commercial hydraulic/quality model by the end of the 1980s), now DNV; commercial. Compared: scenario layouts and label placement searches returned nothing usable. CITED: Stoner existence, "Review of Water Distribution Systems Modelling" iopscience 10.1088/1742-6596/1378/2/022067 (search summary); DNV ownership: not sourced; journal 2026-10-09 NOT FOUND.
- **MIKE+ (MIKE+ and MIKE+ ArcGIS, DHI).** DHI; commercial; embeds an EPANET module; added "Promote Child to Base". Compared: Base/child scenario promotion. CITED: dhigroup.com whats-new (search summary, journal 2026-10-09); gis-plugins.md:102-103.
- **AFT Fathom.** AFT; commercial; scenario inheritance parent/child. Not a water-distribution tool; used only as a scenario comparison. CITED: docs.aft.com/fathom/ScenarioInheritance.html (journal 2026-10-09).
- **Bentley OpenPaths.** Bentley; its Scenario Manager has drag-to-move. Compared once. CITED: docs.bentley.com OpenPaths Help (journal 2026-10-09).

**GIS-based free tools**
- **QGISRed.** REDHISP group, Universidad Politecnica de Valencia (Prof. Fernando Martinez Alzamora); code by WaterPi to 2022, then Ingeniousware; v0.18 2026-04-30; free, Windows-only, English-only. CITED: gis-plugins.md:51.
- **Giswater.** BGEO OPEN GIS S.L. with the Giswater Association; v4.17.4 2026-10-05; GPL-3.0; needs PostgreSQL. CITED: gis-plugins.md:52.
- **Gusnet / QWater / GHydraulics.** see EPANET wrappers above.

**What this list does not have**
- NOT FOUND: any survey of which of these a small utility actually uses; nothing here says who is displaced. SPECULATION: the first-to-click sources for Tom's users are EPANET (free), then WaterCAD and KYPipe via consulting firms; unverified.
- Other products I know exist but have not researched: Pipe Flow Expert, Pipenet, Fathom (listed), Epanet-RTX, WaterNet-Gen, Bentley HAMMER. Add only with a source.

## 2026-10-12 -- Mary: inherited vs override marker (Tom, Civil 3D Override / Child Override columns)
- **CITED.** Civil 3D Edit Settings (help.autodesk.com/cloudhelp/2020/ENU/Civil3D-UserGuide/files/GUID-2B366F1C-C4E9-4080-B31B-72D43991F174.htm): Override column = checkbox (clear = follows higher level; ticked = set here; clearing resets). Child Override column = icon; clicking removes lower-level overrides, applied on OK/Apply. Lock cannot be set while a child override exists. "Override All Dependencies" ticks every box.
- **CITED.** Label-style page (.../2016/.../GUID-E5BB6618-7AE3-4A9F-9E71-D70FF2178B2C.htm) has two child icons, second shown after click. Blog crossing-the-line-with-c3d.blogspot.com/2011/09/get-those-child-styles-under-control.html: green check, gray down arrow, red pending-removal indicator; the complaint is unnoticed overrides, advice "look at the Summary tab". I did not see the images.
- **CITED.** WaterGEMS Alternative Editor (docs.bentley.com/.../31030.html): first column checkbox, ticked = local, clear = inherited, clear to reset. No colour/font cue documented (NOT FOUND otherwise). No child-override arrow equivalent. Scenarios Manager tree marker: NOT FOUND.
- **CITED.** InfoWorks ICM scenarios (help2.innovyze.com/infoworksicm/Content/HTML/ICM_IN_ILCM/Scenarios.htm): no flag; a field equal to base silently re-links. VS Code: coloured bar left of modified setting + gear > Reset Setting + @modified filter (code.visualstudio.com/docs/configure/settings). QGIS: data-defined override button turns yellow. Chrome DevTools: strikethrough on the overridden loser.
- **NOT FOUND.** Accessibility complaints about any of these markers; Autodesk/Bentley forum threads (browser needed).
- **SPECULATION.** The checkbox (ticked = set here, clear to revert) is the one convention shared by the two tools our users meet. Colour-only (QGIS, bars) and the lone asterisk have no precedent among them. Re-derive before relying. Full note: scratchpad mary-override-marker.md.

## 2026-10-14 -- Mary: does anyone offer a "length adjustment factor" for auto lengths? (Tom, Task 643)
- **CITED.** WaterGEMS pipe attributes (docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-7E022352A26641E7860CC5BFCDBA312B.html): "Has User Defined Length?" overrides the scaled length per pipe; "Length (User Defined)" is "not scaled from the underlying map dimensions"; "Length (3D)" is "Length derived from x, y and z coordinates of bounding node." The only "Length Adjustment" / "Length Adjustment Percent" fields on that page belong to transient (surge) modelling: they shorten/lengthen a pipe so a pressure wave crosses a segment in one time step. NOT a field-length allowance. Found no project-wide factor in WaterGEMS.
- **CITED.** EPANET 2.2 Auto-Length (Project > Defaults > Properties; usepa.github.io/EPANET2.2/7_map.html, eng-tips.com/threads/epanet-pipe-length-scaling.349667/): length comes from map scale, planar; the only correction is rescaling the whole map. No factor, no slope length found.
- **CITED.** Civil 3D labels pipes with both 2D and 3D length (resources.imaginit.com/civil-solutions-blog/civil-3d-expressing-pipe-labels-2d-vs-3d-slopes): example 100' 2D vs 100.50' 3D. A drafting product, not a hydraulic one.
- **CITED (weak).** Equivalent-length method is the usual way fittings are added: each fitting becomes extra pipe length, added to the run (engineeringtoolbox.com/hazen-williams-water-d_797.html; aquatherm.com/tech-bulletins/equivalent-length-of-fittings). A search summary also gave "10-20% for runs under 50 m, 5-10% for runs over 100 m, general rule add 50% of developed length", but I could not tie it to one URL and the Bell and Gossett PDF fetch returned binary. Treat as UNSOURCED hearsay; do not quote.
- **NOT FOUND.** Any project-wide or per-pipe length factor in InfoWater, InfoWorks WS Pro, Synergi, KYPipe, QGISRed, Giswater, Gusnet, epanet-js. I did not read their manuals (search only; KYPipe Pipe2000 manual kypipe.com/new_stuff/Pipe2000_Combined_Manual.pdf unread). AWWA M32: paywalled, unread. State design manuals: no "add x% to length" rule found. Walski, Advanced Water Distribution Modeling and Management (researchgate link) surfaced but unread.
- **SPECULATION.** Practice is: override the length per pipe when you know it, put bends and fittings in minor-loss K or equivalent length, and absorb the rest in roughness calibration. A silent factor on auto lengths looks unprecedented. Re-derive before relying.

## 2026-10-15 Task 801 (scenarios: Base on child alternative; Apply Base values)
- CITED: Bentley skeletonization page: "The scenario being selected for skeletonization must contain only parent (base) alternatives"; Base scenario always selected. https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-8DDAFF11789E420CA2CF58AA674C6D0B.html
- CITED: Alternatives page: "permanently merge changes from the preferred alternative to the base alternative." https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-788E625A888A4F5AA19A52B7E780AFA9.html
- CITED: new scenario "comprises the Base Alternatives"; docs do not forbid or document Base scenario on a child alternative. Searched Bentley docs, communities; no forum thread found.
- CITED: epanet-js scenarios blog: baseline read-only, no promote-back. https://epanetjs.com/blog/2026/02/05/scenarios-in-epanet-js

## 2026-10-17 -- Task 752/814: does spreadsheet sync rest on market evidence? (Tom)
- **CITED.** Bentley ModelBuilder: a Connection is a saved source-to-model mapping in an external XML file; Sync In / Sync Out; Excel, Access, shapefiles, SQL sources; Sync Out refreshes the source from the CURRENT scenario/alternative. https://prd-aws-docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/40009.html ; https://docs.bentley.com/LiveContent/web/Bentley WaterCAD CONNECT Edition Help-v1/en/GUID-E7017889-7119-4A6E-98A6-CCA54E6E0607.html
- **CITED (search summary only; Bentley community pages now redirect to a portal I could not read).** Demand import from Excel replaces existing node demands and cannot update one of several (TechNote 3100); forum thread 92788: 13,000 customers, monthly meter reads in Excel; forum 238916: child-scenario import can leave elements inactive elsewhere, import new elements into Base. https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/3100/importing-demands-from-a-spreadsheet
- **CITED.** Bentley has no results comparison across scenarios (Enhancement 60965) and only an unofficial scenario report tool (wiki 41167, 19839). InfoWater Pro idea INWAPRO-I-262, 6 votes, 2026-05-07: fire-flow comparison across scenarios is done by exporting both and comparing by hand. https://innovyzefeedback.autodesk.com/ideas/INWAPRO-I-262
- **NOT FOUND.** Any hydraulic-model integration with Google Sheets; any user asking for it; any utility Sheets policy; any survey of spreadsheet round-tripping; any request for scenario-tree-in-spreadsheet.
- **SPECULATION.** Demonstrated want is one-way element data in (billing/meter/GIS), not a whole-project round trip; a file (ODS/CSV) is enough; Sheets live link unsupported. Results-by-scenario table is a better-evidenced gap than sync. Re-derive before relying. Full note: `dev/agents/market-researcher/spreadsheet-sync.md`.

## 2026-10-17 -- Task 749: real WaterGEMS/WaterCAD `.wtg.sqlite` samples exist (Tom)
- **CITED.** Zenodo 7162154, "WaterGEMS models for flow starved water transmission network", Sinha, Ghorpade, Damani, Kalbar, 2022-07-29, CC BY 4.0, open, anonymous download; `Supplementry information-2.rar` 794,555 bytes: three `.wtg.sqlite` (7,102,464 bytes each) + the EPS model's EPANET `.inp` (LPS, H-W). https://zenodo.org/records/7162154 (DOI 10.5281/zenodo.7162154).
- **CITED.** GitHub glorialulu/TSNet (MIT, (c) 2019 Lu Xing) ships `examples/networks/tnet0_hammer/Tnet0.wtg.sqlite` and `tnet3_hammer/tnet3.wtg.sqlite` with Base scenario only; found by Sourcegraph path search `file:\.wtg\.sqlite$ fork:yes archived:yes`. GitHub's own code search needs login and does not index binaries; the earlier "none exists" came from that.
- **OBSERVED (files in scratchpad `samples/`, not in repo).** 384 tables; HMIScenario / HMIScenarioAlternative(IsLocal) / HMIAlternative / per-class `<Class>_<Group>_Data` keyed (DomainElementID, AlternativeID); soft delete (`IsDeleted`) leaves ghost default rows; geometry is a 21-byte WKB point; "Badapokharan_MBR_withdrwal capacity curve.wtg.sqlite" has Base(58) -> child 136 (ParentID 58, all 18 rows IsLocal=0) plus root 137; no value in the child differs from Base. Rosetta (EPS model): 200 mm pipe stored 0.65617, 13.1 m elevation stored 42.979 = feet; `.inp` and database lengths do not trivially match. Details: scratchpad `wtg-sample-hunt.md`.
- **CITED.** Bentley workshop datasets (Water Fundamentals/Advanced, US and SI, 17.7 to 31.4 MB zips) are on bentleysystems.service-now.com community documents sys_id 988804aa..., f62a00ee..., 2e88086e..., cea03e43...; sign-in required (page text: "You must sign-in first"; attachment URL 403). Terms unread. KB0057090 lists them.
- **NOT FOUND.** A public model where a child scenario overrides a value; any published table-level schema document; `.wtg.mdb` or `.stsw` files; Mendeley/OSF/Kaggle/HydroShare were not effectively searched.
- **SPECULATION.** Fixed-feet storage (one model); child `IsLocal = 0` means "inherited"; Bentley's workshop files show real overrides. Re-derive before relying.

## 2026-10-20 -- Task 818: who already has an EPANET MCP server
- **CITED.** KWR-Water/epanet-mcp-server (Zanutto, Michalopoulos, Savic; GPL-3.0; 8 stars, 3 forks, 21 commits; README tools section says "TODO"; no releases). https://github.com/KWR-Water/epanet-mcp-server ; Zenodo v0.1.0 https://zenodo.org/records/17771953 and v0.2.0 https://zenodo.org/records/21070716 ; KWR blog 2026-06-19 https://www.kwrwater.nl/en/actueel/from-chatbots-to-agents-ais-next-wave-in-water/ (workshop stressed human oversight, prompt injection, hallucination); IAHR paper https://www.iahr.org/library/info?pid=40549 (unread past the redirect).
- **CITED.** Eurecat "EPANET Water Network Simulator" (MIT, built on ePyT, released 2026-05-28, 5 stars, ~924 visits/downloads, rank #11,404). https://www.pulsemcp.com/servers/eurecat-epanet . Tool list not shown.
- **CITED.** Glama listing by hjlrosales, MIT, 33 tools incl. load_network, run_simulation, get_node_results, set_pipe_diameter, set_demand_pattern, fetch_road_network, generate_network_from_bbox (builds a skeleton from OSM), friction_loss, optimize_network, pipe_sizing_wizard, pump_selection. https://glama.ai/mcp/servers/tvq70g5we9 (no dates or usage shown; 14 of 33 names from README overview only).
- **CITED.** Aaradhya-Dev-Tamrakar/epanet-mcp, v1.0.0 "Functional Baseline" 2026-10-15; release page nearly empty. https://github.com/Aaradhya-Dev-Tamrakar/epanet-mcp/releases/tag/v1.0.0
- **CITED.** Research agents: EPANET-Agentic (multi-agent, human in loop; Water Research 2026) https://library.kwrwater.nl/publication/110315 ; LLM-EPANET arXiv 2503.16191, 69-query benchmark, 56-81% accuracy, >90% simple, falling with complexity.
- **CITED.** Adjacent: Agentic MIKE+ (DHI, MIT, headless MCP + skills) https://glama.ai/mcp/servers/Zhonghao1995/Agentic-MIKE-Plus . Bentley announced MCP servers for STAAD.Pro and MicroStation (Stevie Gold, Aug 2026) https://www.bentley.com/wp-content/uploads/2026-stevie-awards_mcp_.pdf ; OpenFlows 2026 has an in-app Copilot (Technology Preview), not MCP: https://blog.bentley.com/?p=67498 .
- **NOT FOUND.** A WNTR MCP server; a WaterGEMS/OpenFlows/InfoWater MCP server; any utility-engineer survey or forum/LinkedIn thread of what they ask AI to do with a model (two searches, plus eng-tips hit unread). Real use is tiny: single-digit stars.
- **SPECULATION.** (a) Not first-of-kind for "open .inp, run, read results": at least four exist, all thin wrappers over EPANET. Plausibly first-of-kind: fire flow (residual at a hydrant at a stated duration), criticality (close each pipe, report who loses service), demand scaling as one named tool, and the SVG map and the open-in-app link with the answer on screen. I did not verify none of the four has fire flow or criticality: only the Glama list was readable, and it has none. Re-derive by reading each tools list in source. (b) Every listed server returns numbers only; none returns a link to a visual a human can inspect, which fits the human-oversight demand KWR heard. (c) Unlisted tools the evidence points at: build-from-nothing (OSM skeleton, as the Glama server does) is the only demonstrated wanted workflow beyond run-and-read; and a "diagnose" tool (our lpnDiagnose refusals by name) because LLM accuracy falls on complex queries and a refusal that names the cause is checkable. Also "diff two scenarios".
- **SPECULATION.** Our differentiators against these: no Python install, and the answer is verifiable by the engineer in the same network in a browser. Claims about other tools must respect dev/positioning.md.

## 2026-10-20 (second entry) -- Task 818: the four EPANET MCP servers' tool lists, read in source
Method: GitHub API and raw files fetched 2026-10-20; tool names taken from decorators and READMEs. Searched for fire flow, hydrant, residual, critical, outage, isolat, svg, url in every server's source.
- **CITED.** KWR-Water/epanet-mcp-server https://github.com/KWR-Water/epanet-mcp-server . GPL-3.0; 8 stars; v0.2.0; last commit 2026-06-30 (API pushed_at 2026-09-02). Python, in-process via EPyT (`from epyt import epanet`, server.py:10), no subprocess. Only 8 tools in server.py: run_epanet_simulation(file_name) returns min pressure and max velocity as text; modify_network(file_name, interventions[status|add_pipe|set_diameter|delete_pipe]) saves a Modified_ copy; plot_network, plot_pressures(low_threshold, only_critical), plot_velocities (matplotlib PNG images returned in chat); get_pressures_less_than(threshold); get_pipes_over(threshold); plus a files://all_networks resource. Files only from its own Networks/ folder. README tools section still "TODO". No fire flow, no criticality, no link. Its images are the only visual output among the four. Diameter is in inches.
- **CITED.** Applied-Artificial-Intelligence-Eurecat/epanet-mcp-server https://github.com/Applied-Artificial-Intelligence-Eurecat/epanet-mcp-server . MIT; 9 stars (API; PulseMCP showed 5, a search snippet 3); v0.1.2 on PyPI; last commit 2026-06-02. Python, in-process via EPyT (simulation.py, inspection.py import epyt), session registry of open networks. 44 tools: Load/Inspect 11 (load_network, unload_network, list_networks, list_bundled_networks, get_network_summary, get_nodes, get_links, get_patterns, get_controls, get_curves, get_options); Simulate 5 (run_hydraulic_simulation, run_quality_simulation, run_full_simulation, get_pressure_at_time, get_flow_at_time); Modify 21 (set_node_base_demand, set_pattern, add_pattern, set_pipe_diameter/roughness/status/length, set_pump_*, set_valve_*, set_tank_parameters, set_reservoir_head, timestep and quality setters, add_control, delete_control, save_network); Scenarios 7 on cloned sessions (create_demand_perturbation, create_leakage_event, create_contamination_event, create_pressure_change_scenario, create_pump_control_scenario, create_valve_control_scenario, create_multi_failure_scenario(failed_pipes, failed_pumps) which closes a LIST the caller names). Closest to criticality: create_multi_failure_scenario, but there is no sweep over every pipe and no "who loses service" report. No fire flow. Returns raw timeseries (link_ids, flows) as JSON, no map, no link.
- **CITED.** hjlrosales/EPAnet-MCP https://github.com/hjlrosales/EPAnet-MCP . MIT; 0 stars; last commit 2026-08-24. TypeScript/Node, in-process: src/epanet/engine.ts wraps the epanet-js npm package ("epanet-js@0.9.0-alpha.4 + v2.3.5 WASM", the same package the epanet-js web app uses), a Workspace and Project per call, stdio, no ports. Same package family we vendor, a different version. 33 tools (README groups): Network I/O load_network, save_network, list_networks; Inspection get_network_summary, get_nodes, get_links, get_coordinates; Simulation run_simulation, get_node_results, get_link_results; Mutation (engine-validated: must re-parse, node and link counts unchanged) set_pipe_diameter, set_junction_demand, set_pump_speed, set_valve_setting, set_node_elevation, set_demand_pattern, add_tank, remove_tank, add_valve; Model building create_network, assign_demands (population x L/cap/day x peaking), sample_elevations, fetch_road_network, generate_network_from_bbox (OSM streets plus bundled IFSAR 10 m DEM); Design helpers lookup_pipe_diameters, recommend_diameter, friction_loss, calculate_minor_loss, pipe_sizing_wizard, pump_selection, list_fitting_kfactors; Optimization optimize_network (grid of candidate edits on copies), run_candidate. Path-contained data dir (EPANET_DATA_DIR); an Electron packaging script and optional token auth exist. The only one that builds a network from nothing and has a design-helper layer. No fire flow, no criticality, no map output (grep for fire, hydrant, residual, critical, outage, svg: nothing relevant).
- **CITED.** Aaradhya-Dev-Tamrakar/epanet-mcp https://github.com/Aaradhya-Dev-Tamrakar/epanet-mcp . No licence file (API: null, so all rights reserved by default); 0 stars; v1.0.0 2026-10-15, last commit 2026-09-20. Python. 5 tools: epanet_get_network_info, epanet_create_or_modify_network, epanet_run_hydraulic_simulation, epanet_get_simulation_results, epanet_export_inp. Does NOT run EPANET: solver.py is a hand-written class; solve_hydraulics comment says "Approximate flow distribution for tree/mesh networks", and the head loss is `est_headloss = 0.5 * (len(node_results) + 1)`, a placeholder, not a Hazen-Williams solve (solver.py:113-135). Own tiny HTTP JSON-RPC server behind a "autodesk-mcp" gateway, Windows paths. Should not be treated as an EPANET server; its answers are not hydraulics.
- **CITED.** No new EPANET or water-network MCP server since my first look this morning: searches (general, Glama/PulseMCP/Smithery, WNTR) returned only those four, plus the KWR Zenodo and IAHR papers. No WNTR MCP wrapper, no WaterGEMS/OpenFlows/InfoWater MCP server found. https://glama.ai/mcp/servers/Applied-Artificial-Intelligence-Eurecat/epanet-mcp-server ; https://github.com/USEPA/WNTR (BSD, no MCP).
- **CITED.** GAP VERDICT. Verified from source, not directory text, for all four: none has a fire-flow tool (residual pressure at a hydrant at a stated flow), none has a criticality sweep (close each pipe in turn, report customers or nodes losing service), none returns a link that opens the network in an app. Eurecat's multi-failure scenario and KWR's modify_network can close pipes one set at a time; the loop and the "who loses service" ranking are left to the model. Caveat: my own SPECULATION from this morning stands only for these four and only today; the Eurecat repo has 44 tools I read by name and docstring, not every function body; I did not read KWR's Zenodo v0.2.0 beyond the repo.
- **OBSERVED.** Task 818 as written asks for exactly the unoccupied set: dev/ROADMAP.md:358-359.
- **SPECULATION.** Three of four run the real EPANET engine, so "run and read" is commodity, and the market has already learned the shape: load, run, get results, edit, save. Where we differ: no Python or Node install (an agent in a browser or a hosted tool cannot use a pip server), the same GGA/EPANET dual-engine, and the open-in-app link, which gives the human the check KWR heard asked for (blog 2026-06-19, journal entry before this). Do not claim "first MCP server for EPANET"; claim only what the gap check supports, and respect dev/positioning.md. The first slice that is both unoccupied and cheap is one tool: fire_flow at a named node, returning residual pressure, available flow at the residual limit, and an open-in-app link with the node selected. Criticality is second (it is a loop over a thing the solver already does, but its answer needs a stated service rule). Re-derive before relying.


## 2026-10-20 (third entry) -- Task 818: use cases, buying/selling, utility IT stance
Full document: scratchpad `mcp-use-cases.md`.
- **CITED.** SA Water agent: Do, Marchi, Hayde, "Accelerating water distribution systems planning and design with generative AI", Cambridge Prisms: Water 4, e2 (2026-01-05), doi 10.1017/wat.2025.10012, https://www.cambridge.org/core/product/0B0C3E7B3E9D628BB3750E2F2AFD8D1F . Add 20 L/s demand, base vs future runs, 12 nodes flagged, ~196 m DN100 to DN150; pressure-logger comparison; "All model calculations remain on secured utility systems."
- **CITED.** Utility AI policies barring confidential data from AI systems not under the owner's control: Arlington TX https://www.arlingtontx.gov/files/assets/city/v/2/strategic-initiatives/documents/ai/generative-ai-security-policy.pdf ; Central Tablelands Water draft https://www.ctw.nsw.gov.au/wp-content/uploads/2026/05/CTW-Artificial-Intelligence-Policy-Draft.pdf ; WaterISAC https://www.waterisac.org/ai-policy . Water Online (Feb 2026) names privacy, accuracy, hallucination: https://www.wateronline.com/doc/navigating-gen-ai-concerns-in-water-utilities-0001 (paywalled past the preview).
- **CITED.** Cloudflare Workers free: 100k requests/day, 10 ms CPU/request; paid from $5/month (via search summary of cloudflare.com/plans.md; aggregators dated; check live page).
- **OBSERVED.** DXF import today is shapes only (dev/roadmap-closed-ids.md:714); export writes C-WATR-MODL layers (dev/dxf-interface.md:31); network-element DXF import not built (dev/ROADMAP.md:346).
- **NOT FOUND.** Any forum, LinkedIn, AWWA or ASCE source on what working engineers type to ChatGPT/Claude about a hydraulic model; any policy naming .inp files; any MCP hosting cost figure for a solver-sized workload.
- **SPECULATION.** Hosted address ends the "nothing reaches our server" sentence and the utilities most likely to want this may be barred from using it; a local program tests demand without either cost. Hosted solve likely exceeds 10 ms CPU. Re-derive before relying.

## 2026-10-21 -- "Ask your AI agent" box (Tom's idea) and the WaterGEMS Label annotation
Full document: dev/agents/market-researcher/ai-agent-box.md. Method caveat: Autodesk blog pages 403 to my fetcher and Bentley Communities now redirects to a ServiceNow shell, so several claims are via search-result summaries and say so.
- **CITED.** Autodesk Assistant in InfoWater Pro: 2027 (Apr 2026) help only; 2027.1 added MCP so it "can now make changes and updates to your hydraulic model"; 2027.2 (2026-10-01) reads tables, scenarios, results, engine logs and runs exploratory simulations. https://www.autodesk.com/blogs/water/2026/10/01/infowater-pro-2027-2-ai-hydraulic-modeling/ (via search summary). Provider, data handling, price: NOT FOUND.
- **CITED.** Bentley OpenFlows 2026 Copilot: Technology Preview; queries, "ribbon commands and simple edits", how-to. https://www.bentley.com/blog/software/introducing-openflows-2026/ (fetched). Provider, privacy, price not on the page.
- **CITED.** epanet-js AI agent: private beta for Founding Partners, "Paid plans" label; runs simulations, selects assets, reads and edits the model, calls scripts; tasks include EPS conversion, pump design for a duty, tank sizing. https://epanetjs.com/blog/2026/09/08/epanet-js-august-2026-progress-report/ (fetched). No provider, price, or data statement. September report has no AI mention.
- **CITED.** QGIS "AI Agent" plugin: user's own endpoint and key; plan then Apply; sends attribute values, extents, rendered maps to the model; recommends a local model for data that must not leave. https://plugins.qgis.org/plugins/ai_agent/
- **CITED.** WebMCP: pages register tools via modelContext; consequentialHint, untrustedContentHint; origin trial, unstable; no stable date. https://developer.chrome.google.cn/docs/ai/webmcp/imperative-api
- **CITED.** LLM-EPANET code/README: OpenRouter key, default openai/gpt-4.1-mini, sandbox recommended because generated code "can interfere with network state". https://github.com/yinon-gold/LLMs-in-WDS-Modeling . WaterAdmin arXiv 2604.10343 abstract: LLMs "not suitable for directly producing reliable real-time control actions". MDPI Eng. Proc. 69(1):3: ChatGPT + EPANET feedback loop for 24 h pump schedules on Net 3 (abstract only).
- **NOT FOUND.** Any measured LLM result on pipe sizing or "drain the tank in N hours"; KWR IAHR pid 40549/40712 results (abstracts only); Water Research PDF text (would not extract, no pdftotext/poppler on this host); any Bentley or Autodesk data-handling page.
- **CITED.** WaterGEMS: ID = "Unique identifier assigned to this element", Label = "Descriptive label" (docs.bentley.com WaterGEMS SS6 GUID-7E022352...); annotation Field Name "Specify the attribute that is displayed" (35070.html); Labeling tab sets default labels (GUID-EC27E25F...). NOT FOUND: any page explaining a Label annotation showing ID. Diagnosis in the file is SPECULATION.
- **SPECULATION.** Shape A (user's own agent via local MCP or WebMCP) fits the constraints; B (user's key from the browser) needs a fifth third-party paragraph and key storage; C (we supply AI) breaks "no upload, no accounts". Examples 1-3 are tool calls; 4-5 are search loops with no independent evidence for an LLM doing them. Re-derive before relying.

## 2026-10-22 -- Interfaces for the visitor's OWN agent (Tom's correction; no embedded agent, no canned solutions)
Full document: dev/agents/market-researcher/ai-agent-interface.md (placed by the orchestrator). Supersedes the "box" framing of 2026-10-21: shapes B and C there are out; the subject is how a user's own agent reads, changes and solves a model in the page.
- **SPECULATION.** What makes an interface answer unanticipated questions is three primitives behind one documented surface (read the model, change a copy, solve the copy repeatedly), not a set of canned tools. Re-derive before relying.
- **CITED.** WebMCP: Chrome origin trial extended to Chrome 162, ending 2027-03-30; Chrome Status "Proposed", no ship date; Edge trial since 2026-09-21; WebKit opposed; Firefox prototype; `navigator.modelContext` deprecated Chrome 150 for `document.modelContext`; Gemini in Chrome consumption "expected early 2027"; Claude in Chrome does not discover page tools; Copilot in Edge does not use it yet. https://webmcp.com/ecosystem-tracker (as of 2026-10-15, secondary), https://developer.chrome.com/docs/ai/webmcp . Claude WebMCP request https://github.com/anthropics/claude-code/issues/30645 closed by a bot "not planned", no Anthropic reply.
- **CITED.** Claude in Chrome reads an accessibility tree, finds elements, reads page text, fills forms, and has a `javascript_tool` that runs JS in the page (third-party system-prompt dump, https://mintlify.wiki/x1xhlol/system-prompts-and-models-of-ai-tools/commercial/claude-chrome). Permissions: Manual/Auto/Skip, per-site grants, https://support.claude.com/en/articles/12902446-claude-in-chrome-permissions-guide ; that page does not say what data goes to Anthropic. Gemini auto browse simulates mouse and keyboard, https://9to5google.com/2026/01/28/chrome-gemini-auto-browse/ . Chrome DevTools MCP has `evaluate_script` (search summary).
- **CITED (search summary).** ChatGPT connectors are remote HTTPS only; no local MCP server (developers.openai.com developer-mode docs). QGIS has several MCP bridge plugins: a socket in the app plus a separate server; the original lets the agent run arbitrary Python, a fork adds a shared secret, one withholds arbitrary code (plugins.qgis.org/plugins/qgis_agent_mcp, jjsantos01/qgis_mcp). Chrome Local Network Access permission prompts a public page calling localhost since Chrome 142 (https://developer.chrome.com/blog/local-network-access).
- **OBSERVED.** No documented public scripting API exists; `EngCalcs.lpnCommandCatalog()` lists every menu command (js/looped-network.js:84509); `serializeProject` at js/looped-network.js:41387; engine modules run headless (dev/ROADMAP.md:363, Task 818).
- **SPECULATION.** A documented in-page JS API is the only shape usable today by a visitor with an agent they already have (page-JS tool), needing no install and no hosting by us; WebMCP is the same surface registered as tools, not yet reachable by ordinary users. Edits should land on a new scenario with a diff and one Undo; agents must not flip consent gates. The user's agent's provider sees whatever the API returns; our "nothing reaches us" stays true for us only. No shape needs accounts or cloud saves; a Windows executable is not required by any.
- **NOT FOUND.** Any agent actually answering an unanticipated hydraulic question through a page API with a measured result; per-page data handling pages for Claude in Chrome, Atlas, Gemini auto browse; a convention for a page to advertise a JS API other than WebMCP (not searched); whether a browser page can reach a local Ollama endpoint.

## 2026-10-23 -- Legal exposure of writing .wtg / .wtg.sqlite (Tom's question). Full note: scratchpad mary-wtg-legal.md. NOT legal advice.
- **CITED.** Bentley EULA (2023-10-16) https://www.bentley.com/en/legal/eula/ : s.7 bans decode/reverse engineer/"translate the Software" (program, not data files; "Software" definition omits sample files/data); s.18 allows apps that "interoperate or integrate" but bans unlocking capabilities Bentley did not identify; no clause on file formats, competing products, benchmarking, derivative works; s.33 Pennsylvania law, Philadelphia federal court. Binds licensees (Tom), not visitors.
- **CITED (secondary only).** Bowers v. Baystate 320 F.3d 1317: contract ban on reverse engineering enforced over fair use. SAS v WPL C-406/10: data file formats not copyright-protected. Autodesk v ODA (2006-2010): fight was over trademark/watermark; interoperability survived.
- **CITED (search summary).** Bentley itself recommends EPANET .inp as the interchange route and imports/exports it (communities.bentley.com wiki 8087, 10274).
- **OBSERVED.** dev/positioning.md bans live commercial trademarks (WaterGEMS, Bentley) in titles/menus (Task 296): a menu row naming the product needs Tom's exception.
- **NOT FOUND.** Any vendor objection to third-party reading/writing of Bentley/Innovyze project files; any other tool writing .wtg.sqlite.
- **SPECULATION.** Ranking: Tom saving test files lowest; user-supplied template design cleanest; never ship a Bentley-generated template. Ask Bentley first; a lawyer for ~1 hour before public ship.

## 2026-10-25 -- Pan map to uncover selected element under a phone panel (Tom's question)
- **CITED.** QField does NOT auto-pan: feature request "Keep selected feature visible when opening attribute form" (2025-11-18, 1 vote, no status) says the clicked feature may end up under the form. https://ideas.qfield.org/app-feature-requests/p/keep-selected-feature-visible-when-opening-attribute-form . QField docs offer a manual centre button after identify. https://docs.qfield.org/how-to/map-interaction
- **CITED.** Mapbox ships padding so floating UI does not cover the area of interest: https://docs.mapbox.com/mapbox-gl-js/example/offset-vanishing-point-with-padding/ . A toolkit affordance, not evidence any app does it on select.
- **NOT FOUND.** Any doc or observation for Google Maps, Apple Maps, Field Maps, Collector, Mergin Maps, utility GIS viewers. Not tested on a device (I have none).
- **SPECULATION.** Google/Apple Maps likely pan so the pin clears the sheet (from memory of use); re-derive by testing before quoting.

## 2026-10-29 -- Properties row order, outside evidence (Tom: From/To after ID? Active near top?). Table: scratchpad mary-row-order.md
- **CITED.** epanet-js asset-panel.tsx (main, fetched today) https://github.com/epanet-js/epanet-js/blob/main/apps/app/src/panels/asset-panel/asset-panel.tsx : Pipe/Pump/Valve = Connections (start,end), Active topology (isActive), Model attributes, [Demands], [Quality], [Controls/Energy for pump], Simulation results last. Node = Active topology first, Model attributes, Demands, Quality, Simulation results last. Reservoir/Tank have no Connections. Label sits outside the sections.
- **CITED.** EPANET 2.2 Property Editor: ID, Start/End Node (links) or X/Y (nodes), Description, Tag, data (entry of 2026-09-15, 6_objects.rst). No Active field.
- **CITED.** Autodesk WSPro Basic Pipe Data Fields (https://help.autodesk.com/cloudhelp/2026/ENU/WSPro-Help/files/GUID-EA252BC3-E324-40E0-BE9D-1ABBE49CB67E.htm): From Node ID, To Node ID are fields 1-2; closure lives on a separate Control page; results on a separate page. Bentley "Is active?" is a True/False in the property grid (docs.bentley.com WaterGEMS SS6 GUID-2D9E71F577204BAC9089D58AB66EEA6A).
- **NOT FOUND.** WaterGEMS/WaterCAD property-grid category order (4 searches); InfoWater Pro Attribute-tab order; QWAT form layout; Giswater tab names for arc/node.
- **SPECULATION.** Consensus: topology right after ID (Tom right); Active near the top is supported by epanet-js only (and Bentley treats it as topology); results last and separate. Re-derive before relying.

## 2026-11-08 -- Virtual pipe: flag vs length 0 vs word in diameter (Tom's question). Full note: dev/agents/market-researcher/virtual-pipe-precedent-2026-11-08.md
- **CITED.** No flag found anywhere. InfoWorks WS Pro treats zero-length links as ordinary (Expand Short Links tool) https://help.autodesk.com/cloudhelp/2026/ENU/WSPro-Help/files/GUID-B310251F-9D51-4B6A-967E-96D404D95507.htm ; WaterGEMS exports connectors as 1 ft x 99 in pipes https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/45050/missing-pipes-when-exporting-to-epanet ; EPANET pipe Initial Status "contains a check valve" is the one-field-changes-meaning precedent https://epanet-manual.readthedocs.io/en/latest/6_objects.html .
- **NOT FOUND.** Synergi, KYPipe, epanet-js on this question.
- **SPECULATION.** Recommend B (stated length 0); C weakest.

## 2026-11-09 -- Well assembly (Task 822): tank closure, "static water level", drawdown curve, naming, defaults (Tom's five questions)
All web results are search summaries unless I say I read the file; I opened no PDF in full.
**Q1 Tank closure and well piping**
- **CITED.** EPANET source `src/hydstatus.c`, `tankstatus()` (OpenWaterAnalytics/EPANET, v2.3 text; the same logic carries the 2.2 CanOverflow flag), read in full: "closes link flowing into full or out of empty tank". It tests each link at each end node that is a tank (called from `linkstatus`): if the tank head >= Hmax, CanOverflow is false and flow into the tank, the link goes TEMPCLOSED; else if head <= Hmin and flow out of the tank, TEMPCLOSED. Reservoirs (area 0) are ignored. https://github.com/OpenWaterAnalytics/EPANET/blob/dev/src/hydstatus.c
- **CITED.** EPANET 2.2 release notes: before 2.2 a full tank closed every link feeding it; 2.2 added the tank property Can Overflow (default 0/NO); when on, inflow to a full tank becomes spill, reported as the tank's demand. https://github.com/USEPA/epanet-solver/blob/develop/ReleaseNotes.md
- **OBSERVED (reading the code above).** Nothing is "inherited": no status is stored on the tank. The TEMPCLOSED is set on the single LINK touching the tank whose flow points the wrong way, and it is re-evaluated every status pass, so it lifts when the head drops. Outflow from a full tank is never blocked; inflow to an empty one is never blocked. So in pump -> T -> system pipes, a full T closes the PUMP link (inflow), and the tank alone then feeds the system until its level falls: the pump is silently off at full level, which is Tom's fear, in the form "the pump cannot deliver THROUGH the tank". In a pump -> tee J, with T on a branch off J and system pipes on J, a full T closes only the branch pipe; the pump still serves the system. This is SPECULATION that the tee design is the fix; it follows directly from the code but I did not run it.
- **CITED.** Bentley WaterCAD help "Tank Overflows" exists for the same switch in Bentley's tool (title only). https://docs.bentley.com/LiveContent/web/Bentley%20WaterCAD%20CONNECT%20Edition%20Help-v1/en/GUID-B37AD279-D875-4D4F-8C16-CEC3B6CCA23D.html
- **CITED.** Typical small-system piping, from state rules: Connecticut DPH guidelines allow a hydropneumatic tank as the only storage with well pumps "only for very small systems", and size the atmospheric tank (when used) at least average daily demand; New Hampshire Env-Dw 405.17 lists the types: pressure/hydropneumatic only (needs multiple high-capacity wells and pumps), wells discharging into atmospheric ground storage then booster pumps (to hydropneumatic tank or direct), and gravity storage at high elevation. Hydropneumatic tanks "should not be used for fire protection" and hold little usable reserve. https://portal.ct.gov/-/media/departments-and-agencies/dph/dph/drinking_water/pdf/storagetankdesignandconstructionguidelinespdf.pdf ; https://regulations.justia.com/states/new-hampshire/env/subtitle-env-dw/chapter-env-dw-400/part-env-dw-405/section-env-dw-405-17
- **NOT FOUND.** A count of how many small community systems use each layout (EPA SDWIS does not record it as far as I looked; I did not query it). So "most common" is unsupported. The hydropneumatic tank is the standard small-system device in the sources; well -> ground tank -> booster is the standard where storage is required. Well pumping straight into the main with a floating tank on a tee is the classic gravity-or-floating arrangement, where the tank "floats on the line". Is that last SPECULATION: I found no source naming it as the most common.
- **SPECULATION.** Recommend: pump -> tee node J; system pipes attach to J; T on a short branch from J (or pressure tank in slice 2 likewise). Also leave Can Overflow off so a full tank closes only its own branch. Re-derive by a one-run test before relying.
**Q2 Static water level**
- **CITED.** Montana Bureau of Mines and Geology GWIC: "static water level is the distance from the land surface (or the measuring point) to the water in the well under non-pumping (static) conditions"; pumping level likewise; drawdown = difference. https://mbmggwic.mtech.edu/sqlserver/v11/help/welldesign.asp . USGS circular 1186 / data defs: "Water levels in wells are usually reported as depths below land surface, although the measuring point can be any convenient fixed place near the top of the well"; a level with no status code is static. https://pubs.usgs.gov/circ/circ1186/pdf/facts.pdf ; https://webarchive.library.unt.edu/eot2008/20080918010359/http:/nevada.usgs.gov/doe%5Fnv/ascii_defs.htm
- **CITED.** Bentley: reservoir "hydraulic grade ... at the static groundwater elevation" for a well. https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/31814/accounting-for-well-drawdown
- **NOT FOUND.** An NGWA page in this search. "Static water table" did not appear as a standard term; "water table" is the surface in an unconfined aquifer, the confined case is a potentiometric surface, so "table" is wrong for many wells.
- **SPECULATION.** Standard term is "static water level", and it is reported as a DEPTH below ground. Since the input is an elevation, "Static water level elevation" says both; the plain "Static water level" would mislead a driller who types 120 ft meaning depth. Offer a depth entry as a convenience only if Tom wants (elevation = ground - depth).
**Q3 Drawdown vs rate**
- **CITED.** Jacob (1947): s = BQ + CQ^2 (aquifer loss + well loss); Rorabaugh (1953): s = BQ + CQ^n, n usually 1.5 to 3.5, found from a step-drawdown test; specific capacity = Q/s (gpm per ft). Rorabaugh memo, TWDB: https://www.twdb.texas.gov/publications/reports/historic_groundwater_reports/doc/m139.pdf . Carleton SERC specific-capacity exercise: https://cdn.serc.carleton.edu/files/NAGTWorkshops/hydrogeo/activities/l11a_specifcap.html (says log-based specific capacity is only an estimate).
- **CITED.** Bentley: constant-speed pump, shift the pump curve by drawdown; variable-speed, put a GPV beside the pump with a head-loss curve, example points (0,0) and (100,200) (about 0.2 ft/gpm). WaterCAD 2024 Help "Modeling a Pumped Groundwater Well" https://docs.bentley.com/LiveContent/web/Bentley%20WaterCAD%20CONNECT%20Edition%20Help-v1/en/GUID-F45830E6-B82B-4D0C-B3BE-868A8DCD77DA.html . So the GPV is the vendor-documented route, and the straight line is the vendor's own example.
- **CITED.** EPANET curves: pump curve of one point is fitted to a power function, three points to a continuous function, four or more are piecewise linear; HEADLOSS curves for a GPV are point lists (input keywords, https://epanet22.readthedocs.io/en/latest/input_keywords.html). So no, a straight-line drawdown curve is not universal for physics but IS the EPANET/Bentley practice, and it is exact for a constant specific capacity.
- **SPECULATION.** Not universal. Field practice is two numbers (specific capacity, or step-test B and C). Recommend: store points (it is what EPANET takes), seed a few points computed from s = BQ + CQ^2 so the line bends the way a real well does (a parabola through 4-5 points is visibly curved), and say "points, joined by straight segments" in the curve editor. A B/C/n entry that writes the points is a later convenience. Curve through origin required (zero flow, zero drawdown).
**Q4 Naming**
- **CITED.** Esri Utility Network vocabulary: "Assembly: represents point features that contain other features"; examples switchgear, transformer banks, pump assemblies; Esri lists pump stations, meter pits and valve assemblies as containers. https://pro.arcgis.com/en/pro-app/3.3/help/data/utility-network/utility-network-vocabulary.htm ; https://community.esri.com/t5/arcgis-utility-network-questions/utility-network-assembly/td-p/1397683 . So "assembly" is established GIS vocabulary, with exactly the contained-features sense, but Esri uses it for hidden contents.
- **CITED.** WaterGEMS: a "Pump Station" is a polygon that groups pumps in one pressure zone; it is not used in the hydraulic analysis. https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-0DE5478ABE4C47568EFBFA7A0AA933C0.html . Bentley's wiki page 20244 "Modeling devices and components that are not explicitly available as an element" says the approach is to build them from available elements (title only).
- **NOT FOUND.** InfoWater, Synergi, Mike+ term for a grouped station or valve with its nodes. I did not search Mike+ at all.
- **SPECULATION.** Visitor word: describe by use, not category. A menu row says "Well", "System curve", etc.; the umbrella needs a word only in docs. Options in my order: "Facility" (water-utility term for a well, tank or station site; this is the general word utilities use, but I have no citation), "Station" (cited in WaterGEMS but it excludes a lone valve), "Assembly" (Esri and AWWA hydrant/valve "assembly" usage; I did not cite AWWA). Tom's "complex asset" is not an industry term I found. Re-derive.
**Q5 Defaults** (a starter example, none sourced as "typical" except the rules)
- **CITED.** Specific capacity = yield / drawdown; 50 gpm / 20 ft = 2.5 gpm/ft is the Carleton worked number. Pressure tank rules of thumb (search summary, state text not opened): Wisconsin NR 812.33, community systems gross pressure tank volume 10 times the pump capacity; lecture rule 10x (uncharged) and 6x (pre-charged) pump gpm for one minute. https://docs-preview.legis.wisconsin.gov/scroll/up/1271/code/admin_code/nr/800/812
- **SPECULATION (arithmetic, Boyle's law, 14.7 psi atmosphere).** An 86-gal tank at 40/60 psi, pre-charge 38 psi, delivers about 86 x (1 - 54.7/74.7) = 23 gal between cut-in and cut-out. Sue's 86 gal fits a 12-15 gpm domestic or very small system pump by the 6x rule, not a 50 gpm one (which wants ~300 to 500 gal).
- **SPECULATION.** Starter set, labelled "example": static water level 120 ft below ground (elevation = ground minus 120); pump 50 gpm at 200 ft TDH region; drawdown points (0,0), (25,4), (50,15), (75,35) ft (s = 0.2Q + 0.0054 Q^2 shape, specific capacity falling from 6 to 2.5 gpm/ft; the 50 gpm point makes 15 ft, not 20); ground or standpipe tank 25,000 gal, on 10 ft, off 22 ft; pressure tank 40/60 psi. Pump curve shut-off about 1.33 x design head per EPANET's own one-point rule. Re-derive before quoting; every value is invented-but-plausible.
- **NOT FOUND.** A published "typical small community well" with these numbers; USGS/NGWA tables of typical specific capacity by aquifer were not located.

## 2026-11-11 -- WaterCAD (not WaterGEMS) vs lpn_; and controls in scenarios (Tom's two questions)
**Q1 Gap verdict: small-to-moderate on analysis, one real hole in model-building tools**
- **CITED.** Bentley OpenFlows Water page https://www.bentley.com/software/openflows-watercad (read via fetch, summarised): WaterCAD sits in the Essentials tier, "up to 100 pipes", with steady-state and extended-period simulation, fire flow, water quality, energy, criticality analysis, scenario comparison, demand and pressure analysis, CAD/GIS integration. Transient (HAMMER) starts at Standard; AI calibration, pipe sizing/rehab optimisation, pump scheduling and SCADA start at Advanced (WaterGEMS tier). Starting prices on that page: Essentials $1,021, Standard $3,354, Advanced $10,069, Ultimate $16,782 (page figures, billing period not stated).
- **CITED (search summary only, not opened).** LoadBuilder and TRex are included with WaterCAD; Darwin Designer, Darwin Calibrator, Darwin Scheduler, Skelebrator, Pipe Renewal Planner, SCADAConnect are listed as NOT included. A Bentley community note says Darwin Calibrator is no longer reachable from WaterCAD from CONNECT Update 2 (another says Manual runs only without a licence); sources conflict. https://docs.bentley.com/LiveContent/web/Bentley%20WaterCAD%20CONNECT%20Edition%20Help-v1/en/9043.html
- **OBSERVED.** We have: criticality (js/lpn-criticality.js), fire flow (js/lpn-fireflow.js, js/lpn-durfire.js), demand scaling (js/lpn-demandscale.js), calibration against field data, EPS, water age/quality/MSX (js/lpn-native-msx.js), energy cost, all valve types, pressure-driven demand, scenarios with eleven alternative categories (js/looped-network.js:5775), WaterGEMS .wtg export (js/lpn-wtg-export.js), DXF/GeoJSON/GIS/Mapbox DEM import.
- **OBSERVED (grep of js/lpn-*.js, js/looped-network.js, ROADMAP).** Nothing for: skeletonization, Thiessen/LoadBuilder-style demand allocation from billing points, genetic-algorithm calibration or design, isolation-valve/segment tracing, pipe renewal. Roadmap has no row for skeleton or LoadBuilder.
- **NOT FOUND.** The WaterCAD data sheet (a linked PDF I could not open) and any public Bentley list that says criticality is in the WaterCAD tier beyond the Essentials page text. I did not verify Bentley's isolation-valve/segmentation tool is in WaterCAD.
- **SPECULATION.** Ranked gaps for a consultant serving a small utility: (1) controls inside scenarios (Operational alternative), the only modelling-semantics hole; (2) demand allocation from customer points (LoadBuilder), but the `customer` branch may cover it, check before building; (3) Darwin Calibrator/Designer, but Bentley withholds them from WaterCAD, so no parity duty; (4) skeletonization, WaterGEMS-only, irrelevant at under 1,000 pipes; (5) SCADA, transient: not in WaterCAD. Re-derive before quoting.
- **SPECULATION.** We exceed WaterCAD: free, no 100-pipe cap, no licence, local-only data, 27 languages, two engines, EPANET .inp round-trip, Bentley scenario model without the price, WaterGEMS export. Positioning claims must still pass dev/positioning.md.

**Q2 Controls and scenarios**
- **CITED (search summary of Bentley pages, KB article body not retrievable).** In WaterCAD/WaterGEMS controls belong to the Operational alternative. A scenario names one Operational alternative; that alternative selects a Control Set (Simple Controls / Logical Control Sets). A child Operational alternative inherits the parent's CHOICE of control set, not the controls inside it, so editing a control in a shared set changes both scenarios. To differ in one control you must make a new control set, copy the controls, and have a child Operational alternative select it. Answer: swap whole sets; no single-control override. Sources: Bentley "How can I keep controls separate between scenarios?" (KB0016564, formerly communities wiki 19583) https://bentleysystems.service-now.com/community?id=kb_article_view&sysparm_article=KB0016564 ; "Using controls, conditions, actions and control sets in WaterGEMS and WaterCAD" https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/24267/using-controls-conditions-actions-and-control-sets-in-watergems-and-watercad ; Scenario and alternative management wiki.
- **OBSERVED.** Our alternative categories: physical, demand, topology, initial, constituent, fireflow, energy, userdata, text, presentation, calculation (js/looped-network.js:5775). There is no controls or Operational category. dev/scenario-alternatives.md:84 ("Bentley categories we have nothing for: Operational (controls; our [RULES] are the document's, not a scenario's)") and :260 (`controls`, `rules`: "Not yet ... edited as one list"). Controls and rules are document-wide; an asset inactive in a scenario drops its controls from that run (dev/scenario-alternatives.md:834-839). So controls are NOT overridable by scenario today, not even whole sets.
- **SPECULATION.** Our per-property override model would let us beat Bentley: key an override by control (ID or index) so a scenario changes one control, not a whole set. Mirrors the Well assembly case (two pump controls on tank level; a scenario wanting different levels today has no way). Needs a stable control key first; re-derive.


## 2026-11-13 -- LoadBuilder: what it is, who else does it, how it compares to our Customer (Tom: "Maybe we can look into LoadBuilder. I have no idea what it is.")

- **CORRECTION to my own 2026-11-11 line** ("we have nothing like it" / "Nothing for ... LoadBuilder-style demand allocation"): overstated. We have the one-at-a-time form of LoadBuilder's nearest-pipe method (Customer: point, pipe, demand lumped at the nearer end). We lack the bulk and polygon forms. Read this before the 11-11 line.
- **CITED.** LoadBuilder is a Haestad Methods GIS module announced August 2002: "automatically assigns and projects water demands"; eight allocation, distribution and projection strategies, alone or combined; inputs geocoded billing meters, production data, census tracts, land-use zoning, traffic analysis zones, meter routes, demand density; results applied as a new demand alternative, appended, overwritten or exported; reusable templates refresh a model with the latest billing. Four families: allocation (meter to nearest node or pipe), distribution (a measured flow over a polygon such as a meter route or pressure zone spread over nodes, equally or by area or population), projection (future land use, population, build-out), unaccounted-for water. WaterWorld, "Software streamlines water demand assignment for hydraulic modeling" https://www.waterworld.com/drinking-water/distribution/article/16203548/software-streamlines-water-demand-assignment-for-hydraulic-modeling
- **CITED.** Bentley help (HAMMER SS6 page "Using GIS for Demand Allocation") lists Allocation, Billing Meter Aggregation, Distribution, Projection; inputs geocoded meters, demand density, coverage polygons. https://docs.bentley.com/LiveContent/web/Bentley%20HAMMER%20SS6-v1/en/GUID-20BA163D70214D1EB62BA10690F0D560.html
- **CITED.** Bentley WaterCAD CONNECT help page GUID-9C405143-...: equal flow distribution; proportional by polygon area or population; "Nearest node and Farthest node"; "The lump sum area for which a flow is known must be a GIS polygon"; "one flow rate per polygon, and there can be no overlap of or open space between the polygons"; each service polygon has one demand node. https://DOCS.BENTLEY.COM/LiveContent/web/Bentley%20WaterCAD%20CONNECT%20Edition%20Help-v1/en/GUID-9C405143-31DE-46C4-8D15-2EC60BAEC201.html
- **CITED (search summaries only; the Bentley community wiki redirects to a login page and I could not open it).** Methods wiki "How do each of the LoadBuilder methods work" (communities.bentley.com wiki 10862): Thiessen Polygon tool builds a service area per node; Billing Meter Aggregation adds every meter inside a polygon to that polygon's junction; Nearest Node/Pipe needs only a point or polygon shapefile, polygon centroid used; Proportional Distribution by Area (25% of a 100 gpm polygon inside a junction's area gives 25 gpm); in CONNECT, tap and lateral elements assign Customer Meters to a pipe and spread demand to the adjacent nodes. Bentley notes that nearest-node ignores pipe routing, so the nearest node may not be the one that feeds the meter.
- **NOT FOUND / UNCERTAIN.** Whether LoadBuilder is included in WaterCAD. My 11-11 entry says yes (search summary of Bentley help 9043). I opened https://docs.bentley.com/LiveContent/web/Bentley%20WaterCAD%20CONNECT%20Edition%20Help-v1/en/9043.html on 11-13 and it does not mention LoadBuilder (it names Calibrator, Designer, Skelebrator, ModelBuilder). The 2002 article says "included with WaterGEMS"; the WaterCAD help page above documents LoadBuilder strategies, which points to inclusion, but I have no first-hand sentence. Treat WaterCAD inclusion as probable, not confirmed.
- **NOT FOUND.** The step-by-step wizard sequence in current Bentley help. Public pages give the methods and inputs, not the click path. No source on how many small utilities have geocoded billing data.
- **CITED.** Autodesk InfoWater Pro "Demand Allocator" (help GUID-5222ABC7-...): Create Thiessen Polygons; Import Meter Data (text file of X,Y, ID, demand, optional usage type, converted to a point shapefile); Meter Assignment; Water Duty Developer (derives gpm per acre per land use polygon from geocoded billing); Auto Junction Assignment; Allocation Manager. https://help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide/files/GUID-5222ABC7-0E1B-4902-B404-7785A2686436.htm . "Closest Pipe" page (GUID-2F311E94-...): nearest pipe to each billing meter, demand to the closer end node, or split between both ends by a weighted fraction. https://help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide/files/GUID-2F311E94-3354-434C-B636-CDA05E646E3F.htm
- **CITED.** DHI MIKE+ "Distributed Demands Tool": spreads a known total (whole network or a zone) over junctions by pipe coefficients (two coefficients, reduced pipe lengths, equivalent pipe lengths), node coefficients or equal shares, by Thiessen or imported area, or by land use (per hectare) or population (per capita); optional leakage; marks generated demands so they can be overwritten. https://docs.mike-plus.dhigroup.com/en/2026/WaterDistribution/WaterDemand/Distributed_Demands_Tool/
- **CITED.** QGISRed (UPV, REDHISP group) is free, Windows-only (.NET 4.8, QGIS 3.28+), uses the EPANET 2.2 toolkit; since v0.15 two tools assign demand to nodes, by sectors and from consumption points (nearest node to each service point; in sector mode spread by pipe length, nodes filterable by pipe diameter; v0.16 added sector consumption from population or land use). Licence not named (GPL unverified). https://qgisred.upv.es/en/allocation-of-demand-to-nodes-by-sectors-and-from-consumption-points/ (search summary; page 404 to me), https://plugins.qgis.org/plugins/QGISRed/ . Plugin "Demands in distribution networks" (id 1643): sums household demand to nearest node, v0.3 of 2019-02-15, declared for QGIS 2.18 to 2.99 only, so probably dead on QGIS 3. https://plugins.qgis.org/plugins/DemandInDistributionNetwork/
- **NOT FOUND.** Any allocator in EPANET itself, or an EPANET-GUI one; I did not search WNTR or other Python libraries.
- **OBSERVED.** What Customer does today: a point with demand, count, pattern, description, tag; attached to a pipe at a station, demand lumped additively at the nearer end by arc length, tie to `from` (dev/customer-demands.md:86-99, :462-467); user names the pipe or node (lib/lang.ec.en.php:667-669, :716); popup suggests the nearest asset (lib/lang.ec.en.php:690); table, Find and Replace, `[DEMANDS]` rows per customer on export (dev/customer-demands.md:329-331); paste from a spreadsheet works but each new row must name its pipe or node (lib/lang.ec.en.php:790; js/looped-network.js:34685); DXF network import brings customer blocks and service lines (lib/lang.ec.en.php:5148-5165). A demand is never split across both ends: "never by splitting the demand between both ends" (dev/customer-demands.md:99).
- **OBSERVED.** No polygon, Thiessen, distribution-of-a-total or projection feature: grep of dev/*.md outside agents finds no Thiessen/allocation design; js/lpn-geojson.js and js/lpn-gisread.js contain no customer handling. dev/ROADMAP.md:111 (Task 850, master Demands table) is the nearest open row and is a table, not an allocator.
- **OBSERVED.** Tom 2026-08-24, dev/customer-demands.md:478-481: "go blind by the best of our wits"; no more surveying of how WaterCAD does it. He has now asked for this look himself, so the survey is invited; his rule stands for any build.
- **SPECULATION.** For a small utility the one missing piece is bulk assignment: paste or import a list of services with coordinates and have each snap to its nearest pipe and lump at the nearer end, using the rule Customer already has. This is LoadBuilder's and InfoWater's Closest Pipe core, and it turns a 500-row spreadsheet from an afternoon of clicks into one step. Runner-up: spreading one known total (the master meter reading) over nodes by pipe length (the MIKE+ method), for systems without geocoded billing. Polygon methods and projection are a planner's tools and I would leave them. I have no evidence on how many small utilities hold geocoded meters, so the ranking is unproven. Re-derive.
- **SPECULATION.** Caveat Bentley itself states: nearest by straight line can feed a meter from the wrong main across a road or river; keep a visible, editable result and the "which junction does this lump at" readout already built.


## 2026-11-14 -- Mary: time controls placement (Tom Q1) and "asset" vs "element" (Tom Q2). Full notes: time-controls-2026-11-14.md, asset-element-2026-11-14.md

- **CITED.** WaterGEMS Time Browser is a dialog (time display, slider, play/step/back buttons, speed slider, Increment, Record Animation), opened from the Home or Analysis ribbon "Times"; it is not for steady-state runs; whether it docks is not stated. https://docs.bentley.com/LiveContent/web/Bentley%20SewerGEMS%20SS5-v2/en/35062.html
- **CITED.** InfoWater Pro puts the output time slider in the Model Explorer with a Refresh Output checkbox; dragging freezes large models; user idea INWAPRO-I-205 (3 votes) wants the checkbox moved. https://innovyzefeedback.autodesk.com/ideas/INWAPRO-I-205
- **CITED.** EPANET 2.2 GUI: time and play buttons live in the Map Browser tab of the Browser window. https://usepa.github.io/EPANET2.2/4_EPANET_workspace.html
- **CITED.** epanet-js app has a "time browser" at the top right of the map, shown only after the project is switched from steady state to EPS; step buttons, dropdown, shortcuts; no mobile mention. https://epanetjs.com/blog/2026/01/13/epanet-js-december-2025-progress-report/
- **CITED.** QGIS Temporal Controller is a panel opened from a navigation-toolbar icon; QField on a phone has a fixed-range filter (clock icon in side dashboard) and no playback. https://docs.qgis.org/latest/en/docs/user_manual/map_views/map_view.html ; https://docs.qfield.org/how-to/temporal-filtering (via search summary)
- **CITED.** Phone viewers: MIKE WaterNet Advisor claims desktop, phone or tablet (https://dhigroup.com/technologies/mikepoweredbydhi/mike-waternet-advisor); Model View lists "Mobile-friendly UI" as future (https://github.com/BlomTbl/model-view); iOS EPANET apps list no time animation.
- **NOT FOUND.** Any public complaint (Bentley, Autodesk, LinkedIn, Reddit, Eng-Tips) that the Time Browser being a separate window is confusing. Bentley Communities redirects to a login so threads were read only as search snippets (display not following slider; time resets after each run; cannot tell which step is shown). Synergi and InfoWorks time controls not found.
- **SPECULATION.** The documented pain is "which time am I looking at", not space; a hidden control should still state the time. epanet-js's "appears only once EPS is on" is the nearest precedent for removing the steady-state toolbar cost. A phone picker without animation is within what exists. Re-derive.
- **OBSERVED.** Asset/element counts in lib/lang.ec.en.php: "asset(s)" 239 occurrences, 165 lines (199 in 128 visitor-string lines); "element(s)" 38 occurrences, 32 lines (21 in 17 visitor-string lines); "node(s)" 217 and "link(s)" 127 in visitor strings. dev/terms.md:696 says "ID (element identifier)".
- **CITED.** EPANET manual says "physical components", "non-physical components", "objects"; no "asset" or "element" in chapter 3. https://epanet-manual.readthedocs.io/en/latest/3_network_model.html
- **CITED.** WaterGEMS: "element"; every element has GIS-IDs, "a collection property (capable of holding any number of GIS identifiers)", empty means no GIS link, several entries mean several GIS records, several elements may share one. https://docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/GUID-18AEF6FB09C64852B4F9DC4CB853C4BE.html . This is Tom's "collection of assets that may be empty" already shipped under another name.
- **CITED.** ArcGIS Utility Network: asset group (major) and asset type (minor); "network features" generic; Junction, Device, Line, Assembly classes; Assembly is a container. https://pro.arcgis.com/en/pro-app/3.4/help/data/utility-network/utility-network-vocabulary.htm
- **CITED.** ISO 55000 asset: "item, thing or entity that has potential or actual value to an organization", unchanged 2014 to 2024 (secondary quotes: https://theiam.org/knowledge-library/glossary/ ; https://www.directives.doe.gov/terms_definitions/asset).
- **CITED.** Qatium uses "element" throughout, "Asset" only as one table header. https://help.qatium.com/en_US/Properties-common-to-all-elements/element-identifier-id
- **NOT FOUND.** An AWWA or EPA source describing model-pipe-to-asset-ID mapping; the Bentley skeletonization/GIS-ID guidance came only as a search summary of a wiki page that would not load.
- **SPECULATION.** Modelling vendors call the generic thing "element"/"component"; "asset" in the ISO and Esri sense is the linked physical record. Re-derive.

## 2026-11-16 -- Mary: how to mark an interface label (Tom Q1) and where a ground tank's outlet sits (Tom Q2)

- **OBSERVED.** House rule today: a control is named as label plus widget word, a menu path is labels comma-separated, "No quotation marks" because they vanish under RTL/CJK quoting (dev/language-strings.md:258-275). Tom's contour sentence breaks no rule; its trouble is that five labels run bare in one sentence, so nothing in the markup separates them.
- **CITED.** Microsoft Writing Style Guide, "Formatting text in instructions": buttons, checkboxes, commands, menus, tabs, dialogs, panes: "use bold formatting for the name"; do not add the widget word unless it adds clarity; menu sequence example "Select **Design** > **Header row**". In UI and general content: "avoid bold and italic", choose one of describe the action, set the name off by wording, quotation marks "sparingly", or bold. Italic is for placeholders and first-mention new terms. https://learn.microsoft.com/en-us/style-guide/procedures-instructions/formatting-text-in-instructions
- **CITED.** Google developer documentation style guide, UI elements: "put its name in bold, using the b element in HTML"; menu path uses > with the whole sequence in one bold tag, non-breaking space before each >, each > wrapped in a span with aria-label="and then"; plain-language alternative "In the File menu, click Tools." https://developers.google.com/style/ui-elements
- **CITED (via search summary and page fetch; page does not state bold).** Apple Style Guide, onscreen elements: sentence-style names take quotation marks (checkbox labeled "Keep lines together"); title-style names stay plain, quotation marks only if misreadable; match onscreen capitalization. https://support.apple.com/guide/applestyleguide/apsg38496e66/web
- **CITED.** EPA EPANET 2.2 manual, workspace chapter: menu paths and items in bold with doubled arrows, "(**File >> New**)", "(**Project >> Run Analysis**)", "select **Preferences** from the **File** menu"; no quotation marks. https://usepa.github.io/EPANET2.2/4_EPANET_workspace.html
- **CITED.** Qatium help (element-identifier-id page): interface labels bold, no arrow path (a "go to" phrase then bold names), quotation marks only for example values. https://help.qatium.com/en_US/Properties-common-to-all-elements/element-identifier-id
- **CITED.** Bentley WaterCAD CONNECT help page GUID-9C405143: labels in plain title case, no bold, no quotes, no menu paths on that page. Only one page read.
- **NOT FOUND.** Chicago Manual of Style text on UI labels (I did not open it; behind a paywall, I did not search the free Q&A); InfoWater help style; any source on how machine translation treats bold tags versus quotation marks for a label.
- **SPECULATION.** Every authority I read that has a rule for HTML documentation says bold. Bold survives Arabic, Chinese, Amharic (typeface weight, not a script feature, though some CJK and Ethiopic fonts have a weak bold) and it is a tag a translator tool can protect, where quotation glyphs change per language. Plain-text tips cannot carry it, so the house rule (label plus widget word, capitalised as on screen, no quotes) stays there, and the fix for a crowded sentence is to split it. Re-derive; I have not checked that every manual string path lets a <b> through lang_syntax_validate.
- **CITED.** Ground tank outlet. West Virginia Code of State Rules 64-77-9: "The bottom of reservoirs and standpipes shall be placed at the normal ground surface"; "The discharge pipes from all reservoirs shall be located in a manner that prevents the flow of sediment"; "Removable silt stops shall be provided." (9.1.n; ground-level location 9.1.b). https://law.cornell.edu/regulations/west-virginia/W-Va-C-S-R-SS-64-77-9 . Wisconsin NR 811.64: same silt-stop wording, "where feasible". https://docs.legis.wisconsin.gov/document/administrativecode/NR%20811.64(11)(b) . Texas TCEQ construction notes: inlet and outlet "located so as to prevent short circuiting or accumulated silt and deposits at all low points in the bottom of the tank", per AWWA D100. https://www.tceq.texas.gov/downloads/drinking-water/plan-technical-review/forms/construction-notes-ground-storage-tank.pdf . UFGS tank spec: outlet connections extend a blank distance above tank bottom, with vortex breakers (https://ufgscriteriadocreport.tpub.com/13209/132090014.htm). AWWA D100-11 preview defines bottom capacity level of a ground tank as the level when "emptied through the" outlet.
- **NOT FOUND.** Any inch dimension for the outlet height in AWWA D100, D103 or D110 or in Ten States Standards (2007 and 2012 PDFs returned 403 or empty to me; AWWA texts are paid). Elevated tank: only a sample steel-tank specification, vertical inlet/outlet pipe through the bottom near the shell wall, watertight to the floor (https://www.scribd.com/document/493558960/GroundStorageSpecRev030617-1); no standard clause read.
- **SPECULATION.** Tom's sentence is right in practice: the outlet is at or just above the floor, with a silt stop (a short lip or standpipe) a few inches up to keep sediment out; the exact height is a design choice, not a number I could cite. For the model, the node head is the water surface, so outlet elevation matters only as the level at which the tank counts as empty.


## 2026-12-21 -- Tom: the online gap and the need for three small calculators from Jordan's Handbook of Gravity-Flow Water Systems (UNICEF 1980). Full notes: scratchpad jordan-gap-research.md (not in repo; the findings below stand alone)

- **CITED.** Tank sizing, the free-tool gap: no free web calculator for a spring-flow versus hourly-demand balance turned up in English or Spanish searches. A practitioner blog tells readers to "Create spreadsheet that shows daily demand for community minus the input from your source" and points to Jordan for detail (Austin Quig-Hartman, "Go With the Flow", 2011-08-23). https://aqueducts.blogspot.com/2011/08/designing-storage-tanks.html
- **CITED.** Jordan's tank method, ch. 14.2-14.3: percentage-of-daily-need schedules by period, supply = yield x hours, largest cumulative deficiency = tank; "use whichever schedule requires the smaller-sized tank"; example 400 people, 0.45 L/s, 2160 L. Schedule 2 is one western-Nepal village (Johnson). https://www.susana.org/knowledge-hub/resources?id=4302
- **CITED.** Adjacent free tools, none sizing a tank as far as I could confirm: NeatWork (pipe sizing for gravity rural networks, en/es/fr, freeware, run.bat launcher, source on GitHub; https://www.ordecsys.com/page/neatwork?lang=en , https://github.com/APLV-F/neatwork), ruralwater (Django proof of concept, Oct 2020, no live site; https://ruralwater.readthedocs.io/en/dev/readme.html), GOODwater thesis modules (not read; server down).
- **CITED.** V-notch weir pages that exist: SDSU Ponce (needs channel width B and side width b, 25-100 degrees, SI or US, English; https://ponce.sdsu.edu/onlineveenotch1.php), LMNO Engineering (20-100 degrees, head in cm, no L/s option listed, English; https://lmnoeng.com/Weirs/vweir.php), WSU 90-degree only. None states phone support; none offers a head-to-flow table or cut-out dimensions.
- **CITED.** Jordan's field method for source flow: 60-degree V-notch cut from board or tin, depth in cm read off a printed graph (Fig. 2-2), approach channel straight at least 2 m. Same handbook, ch. 2.
- **CITED.** Ram pump formula pages are all English and one-line: Aquatext D = S x F x E / L with E 0.66 commercial, 0.33 home built (https://aquatext.com/tables/hydram.htm); NC State EBAE 161-92, Jennings 1996 revised 2024, E "typically 0.6", drive pipe at least 5 x fall (https://content.ces.ncsu.edu/hydraulic-ram-pumps); FIRGELLI calculator that disclaims it "does not predict whether a real ram will cycle". Ram phone app or multilingual page: NOT FOUND.
- **CITED.** Jordan's ram rule (ch. 18.3): Qp = 2 x Hd x Qd / (3 x Hp), efficiency 2/3, lift not above 100 m, "rarely more than 25% of the source flow". Against current sources: Practical Action prints NO efficiency number, only "more than 50% of the energy of the driving flow" and drive pipe 3-7 x supply head, at least 100 diameters long (https://sswm.info/node/4262); FAO paper 43 table lists hydraulic ram 0.30-0.60 (http://www.fao.org/4/ah810e/ah810e12.htm); NC State 0.6; Aquatext 0.33 to 0.66. Jordan's 2/3 is at or above the top of the current printed range for a typical installation.
- **CITED.** The one piece of real demand evidence found: Pawlick, Vaughn and Plumblee, "Determining Hydraulic Ram Pump Feasibility", Journal of Humanitarian Engineering (EWB Australia): design methods "follow vague rules of thumb or use unreliable equations", Clemson Engineers for Developing Countries "has cancelled multiple ram pumps projects because the site conditions are not robust enough", and the uncertainty "has likely led to the underuse of ram pumps". The failure it models is the pump not cycling (fall to drive-pipe-length ratio), not the delivered-flow sum. https://jhe.ewb.org.au/index.php/jhe/article/view/180
- **NOT FOUND.** Search interest or volume for any of the three (no Trends or Search Console access); any forum thread asking how to size a spring tank or ram; any EWB, Water for People, WaterAid, CAWST or Akvopedia tank-sizing spreadsheet; the contents of UNHCR 2025 "Piped water supply design for refugee settings", the IRD Laos gravity chapter, the PSEAU/ACF sizing guide and Arnalich's own site (blocked, redirected, or unreadable PDF).
- **SPECULATION.** Verdicts, re-derive before using: tank balance is the one worth building (the missing thing is a whole workflow, not a formula) at about 60% confidence; V-notch only as a mode of the weir family, with a head-to-flow table and cut-out dimensions, about 65%; ram pump not as a standalone page, because the formula already exists in English on several pages and the documented failure is cycling, which a one-line sum cannot check, about 65%. Whether `lpn_` already handles a fixed-flow spring into a tank with a demand pattern is untested by me; if it does, the tank verdict weakens to an example file.
- **SPECULATION.** NeatWork shipping as a run.bat desktop freeware in English, Spanish and French is the nearest precedent in this niche for Tom's open Windows-executable question; I read nothing on how many people use it or whether the desktop form helped or hurt reach. Re-derive.

## 2026-12-22 — Two design choices vs. the field (fire flow exclusions; criticality outage duration)

- **CITED.** WaterCAD/WaterGEMS Fire Flow runs a no-fire steady-state check first. If a node pressure or pipe velocity already violates, the run STOPS with "Pressure constraints violated before fire flow added. Double click for details and use Nodes to exclude if needed." / "Velocity constraint violated before fire flow added." Option: "Nodes To Exclude" selection set in the Fire Flow Alternative (added 10.03.03.72); it only works if the node is not itself a fire flow node, or its required residual is below its baseline pressure. Bentley says review the flagged elements first and exclude only if correct. https://DOCS.BENTLEY.COM/LiveContent/web/Bentley WaterCAD CONNECT Edition Help-v1/en/GUID-C6BF82B2-253F-4845-B60F-718A63FB1F8F.html ; https://communities.bentley.com/products/hydraulics___hydrology/w/hydraulics_and_hydrology__wiki/2614/understanding-automated-fire-flow-results
- **CITED.** Bentley alternative for known-low nodes: move them to another zone so the Minimum Zone Pressure check skips them; does not help with a system-wide minimum.
- **CITED.** InfoWater Pro tutorial (Autodesk Learn, "Running a Design Fireflow Simulation"): a junction that cannot hold the minimum pressure before fireflows are applied cannot handle them; 20 psi residual typical. No exclusion option found. https://www.autodesk.com/learn/ondemand/tutorial/running-a-design-fireflow-simulation (page 403 to fetch; text seen only in search snippet)
- **CITED.** WNTR examples/fire_flow.py: PDD run with and without fire demand, reports pressure_difference at hour 24 for every node; no baseline filter. https://github.com/USEPA/WNTR (examples/fire_flow.py)
- **NOT FOUND.** KYPipe/Pipe2024, EPANET-MATLAB toolkit fire flow scripts, ISO needed fire flow, AWWA M31 treatment of pre-violating nodes. Not searched deeply; M31 and ISO are methods, not solvers, and I expect silence on it.
- **CITED.** Criticality duration: Bentley help says EPS criticality exists and reports demand, volume or pressure shortfall per segment outage, but the page I could reach gives no duration setting. The only 24-hour figure found is the US patent 8,175,859 / 8,639,483 (Bentley-lineage): EPS criticality "each segment out of service for 24 hours". https://image-ppubs.uspto.gov/dirsearch-public/print/downloadPdf/8175859
- **CITED.** WNTR criticality page names no outage duration (points to notebooks). https://usepa.github.io/WNTR/criticality.html . Valve criticality paper (Water Resources Management 2023) defines shortfall relative, no duration found. https://link.springer.com/article/10.1007/s11269-023-03488-y
- **NOT FOUND.** InfoWater/InfoMaster criticality duration; any study varying 6/24/72 h.
- **SPECULATION.** Fire flow: our "list separately, do not charge X" sits between Bentley's stop-and-exclude and WNTR's no-filter. Result is orthodox in effect (Bentley's exclude yields the same), but unusual in being automatic, not an opt-in the user chose. 24 h: defensible, plausible default (a daily demand cycle), no standard found; present as an adjustable setting. Re-derive.

## 2026-12-29 Mary: criticality timing and fire-flow headings (for Tom's two specs)
- CITED: InfoWater Pro Protector isolation help, https://help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide/files/GUID-FBAFE090-267F-453A-9B92-148E5528D43D.htm : "Start time: Defines the time when valves close for isolation analysis." "A standard run is simulated up to that time to get the initial state used in all isolation test cases." "Isolation Duration: This optional field lets you simulate the valve closure over a period of time." One start time, not a sweep.
- CITED: WaterCAD/WaterGEMS "Running Criticality Analysis", https://DOCS.BENTLEY.COM/LiveContent/web/Bentley WaterGEMS SS6-v1/en/GUID-7296EDF1FFD744C7B804B5FDE9233482.html : run type "is determined by the calculation options of the selected scenario". No outage start or duration field found in public help (looked at Running Criticality Analysis, Criticality Analysis 9015, Criticality Results).
- CITED: Criticality Results, https://docs.bentley.com/LiveContent/web/Bentley WaterCAD CONNECT Edition Help-v1/en/GUID-CA9AAAE6-AF0E-4CBB-9BAE-5B00256DB742.html : EPS results "in volume units"; "the program checks the pressure at each node at each time step"; worst-node shortfall "during the time when the pressure was below the desired minimum pressure". Headings listed in report.
- CITED: InfoWater Pro Fireflow Run Results, https://help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide/files/GUID-6F18B34E-3BE0-4145-821C-1C6BE5DB4501.htm : four reports (Standard, Design, Extended Time, Conditions) with headings in report.
- CITED: EPS Fire Flow Analysis Tool, https://DOCS.BENTLEY.COM/LiveContent/web/Bentley HAMMER SS6-v1/en/GUID-E0E2B514-19D7-4B7C-8F87-0C9D775FEDFA.html : "the time at minimum pressure for each active node"; first columns "the scenario label, the fire node label and the time at minimum pressure."
- NOT FOUND: exact WaterGEMS FlexTable headings "Pressure (Residual Lower Limit)" etc. are quoted only via search-result summaries of Bentley wiki KB (now behind service-now login-less redirect that did not render). Treat as unverified verbatim.
- SPECULATION: Tom's "0 should mean 0" objection matches the commercial pattern (optional duration, blank = default); none documented 0 = to end.

## 2026-12-30 -- "Element", the fire flow "Design" word, and "Available flow limited by" (Tom's three questions)

**CITED** Bentley WaterCAD CONNECT Help, customer meter page (docs.bentley.com .../Bentley WaterCAD CONNECT Edition Help-v1/en/GUID-F7417669329D477CA29217202C80291C.html): "customer meter elements" are called elements, but "are not directly used in hydraulic calculations" and must be "assigned to a hydraulic modeling element". Bentley therefore has two tiers: element (everything placed) and hydraulic modeling element (nodes/links). Bentley wiki 19455 (customer-meter-elements-and-the-external-customer-meter-data-manager) agrees (house icon, dashed line to node or pipe).
**CITED** EPANET 2.2 manual ch.6 (usepa.github.io/EPANET2.2/_sources/6_objects.rst.txt): the word is "objects"; "physical objects that can appear on the network map" vs non-physical (patterns, curves, controls). Object list: Nodes, Links, Map Labels, Time Patterns, Curves, Controls. Map Labels is a top-level object, a peer of nodes and links. "Visual objects" = Junctions, Reservoirs, Tanks, Pipes, Pumps, Valves, Labels.
**NOT FOUND** InfoWater Pro: help pages say "elements" loosely for pipes/junctions/valves (search snippets only, help.autodesk.com GUID-90022574...); no formal definition of element or facility seen. Bentley has no annotation-as-element page that I could find.
**SPECULATION** Tom's position is supported by two of three vendors in spirit; none states "everything is an element" as a rule.

**CITED** InfoWater Pro "Fireflow Run Results" (help.autodesk.com/cloudhelp/ENU/INFWP-UserGuide/files/GUID-6F18B34E-3BE0-4145-821C-1C6BE5DB4501.htm), via fetch: "Hydrant Available Flow": "The maximum flow that is available while maintaining the user-specified minimum residual pressure at the current node." Design: "Ultimately, the Design Flow is the least flow value of all considered residual pressures and velocity constraints." "Critical Pressure for Design Run": "The required minimum design pressure at all search nodes". "Capacity Assessment": PASS/FAIL comparing Hydrant Design Flow with Total Demand. Pipe Impact: "Maximum Velocity". No "limited by" field. Also "Critical Node ID for Design Run": "The node within the Critical Node Searching Range with the lowest pressure". So InfoWater's "Design" names a RUN/FLOW (the all-constraints flow), not a failure flag.
**CITED** Bentley WaterGEMS SS6 Fire Flow help (docs.bentley.com .../GUID-C6BF82B2-253F-4845-B60F-718A63FB1F8F.html), via fetch: the program "iteratively assign[s] lesser demands until it finds the maximum flow that can be provided" when "the Residual Pressure at that node, the Minimum Zone Pressure, or the Minimum System Pressure constraints are not met." Bentley wiki 2614 (search snippets; page now redirects to a login): Satisfies Fire Flow Constraints true when available >= needed; Fire Flow (Available) "the maximum flow a node can supply without breaking the constraints"; "Calculated Minimum System Pressure" compared with the system constraint. The literal label "Pressure (Calculated System Lower Limit)" was NOT confirmed; the confirmed label is "Pressure (Calculated Zone Lower Limit)" and "Calculated Minimum System Pressure". WaterGEMS never uses the word "Design" for this.
**CITED** Bentley troubleshooting page (GUID-E7137F8D...): checks Available vs Needed, Calculated Residual Pressure vs constraint, Calculated Minimum System Pressure vs constraint; no failure-mode column.
