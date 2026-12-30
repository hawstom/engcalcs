# Interface designer — journal

**You are IDA.** Tom named you on 2026-09-10 -- *"Ida is on the right track. Great new hire."* --
and he means it: the other four seats are Sue, Declan, Mary and Franco, and he addresses them by
name and expects to be understood. The directory name stays `interface-designer` because scripts
read it.

An invocation starts with no memory of any previous one. This file is the only continuity there
is. Every entry carries one provenance tag: CITED, OBSERVED or SPECULATION.

---

## 2026-09-09 — the seat was created and has not yet worked

OBSERVED (`dev/ROADMAP.md` Task 616, `dev/session-handoff.md`): hired the day two real users in a
row failed to see the menu bar, and a third read it as belonging to the site rather than to the
application. Nothing has been diagnosed yet. The standing brief is in `.claude/agents/interface-designer.md`
and the first task is a reading of the four bars of chrome, not a redesign.

---

## 2026-09-10 — the Select-mode cursor question (first work done, not the chrome brief)

Tom named me directly and asked one narrower question before the chrome diagnosis: what cursor
should `lpn_` show in Select mode. He posed four candidates himself and half-argued each. This
entry answers that question only; the four-bar chrome diagnosis is still unstarted.

**WHAT IS ALREADY SHIPPED, so the four candidates are read against the real thing, not a blank
page.** OBSERVED `css/engcalcs.css:359` (bare canvas `cursor: grab`), `:378` (`.lpn-panning` →
`grabbing`), `:555` `.lpn-link { cursor: default }`, `:597` `.lpn-vhandle { cursor: default }`,
`:1043` `.lpn-draglbl { cursor: default }` (Tom, 2026-09-09, quoted at `:642-643`: *"I prefer
default over pointer at the labels and assets. It's more precise."*), `:1321`
`.lpn-placemode * { cursor: crosshair }`, `:615/618` vertices-mode grip bands `crosshair`. So the
shipped state is already a hybrid: **`grab` on bare map, `default` on every selectable object,
`crosshair` on every placement/edit tool.** None of his four candidates is being weighed against a
blank slate — three of the four ask to move OFF a position Tom himself dictated one day earlier,
for a stated reason (precision), on the record.

### Finding: his "matches the menus" premise is false, checked against the file

He offered `default`-everywhere as agreeing with the menu bar. It does not. OBSERVED
`css/engcalcs.css:1241` `.lpn-menubar-item { cursor: pointer }`, `:1263`/`:1265` tab buttons
`cursor: pointer`, `:1124` toolbar buttons `cursor: pointer`, `:1157` transport buttons
`cursor: pointer`, `:1286` `.lpn-menu-row { cursor: pointer }`. **Every piece of app chrome on this
page already uses the hand-pointer, not the arrow.** So "default agrees with the menu" is not a
fact about this codebase — the only place `default` is used at all is the three canvas-object
rules he personally ordered in on 2026-09-09, precisely because chrome buttons are big and forgiving
(no aiming problem) while a 7 px junction disc is not (an aiming problem `pointer`'s glyph makes
worse). The two contexts want different cursors for the same reason they want different tap
targets, and that is a correct inconsistency, not an accidental one. Worth saying to him directly:
his own three-way choice already reflects this, and "matches the menu" is the one argument among
his four that does not survive a `grep`.

### Cited: what Mapbox GL / MapLibre GL, epanetjs.com, AutoCAD and Figma actually do

CITED (`unpkg.com/mapbox-gl@3.4.0/dist/mapbox-gl.css`, fetched 2026-09-10): the vendor's OWN
default CSS, the one nearly every interactive web map on the internet inherits unless overridden,
is `.mapboxgl-canvas-container.mapboxgl-interactive { cursor: grab }`,
`:active { cursor: grabbing }`, `.mapboxgl-track-pointer { cursor: pointer }`. **`grab`-at-rest,
`grabbing`-while-down is not this suite's invention; it is the library-level convention this whole
class of software ships with**, which is what `css/engcalcs.css:365-366`'s own comment already
half-says ("the open hand every map on the web uses") without having verified it against the
vendor source.

CITED (`github.com/epanet-js/epanet-js`, cloned and read 2026-09-10 — this IS epanetjs.com's own
source, public): `apps/app/src/map/mode-handlers/none/index.ts:127`
`setCursor(hasClickableElement ? "pointer" : "")`, and `apps/app/src/map/map-canvas.tsx:391`
routes the empty string to `placemark-cursor-default`. **epanetjs deliberately OVERRIDES its own
map library's `grab` default down to a plain arrow at rest, and switches to `pointer` (not
`default`) over a clickable asset.** So Tom's own read of epanetjs.com — "default away, pointer
over artifacts" — is exactly right, and it is a considered override of the vendor default, not an
accident. epanetjs's canvas has no separate placement-mode crosshair state visible in this file
(drawing modes route through `cursor-crosshair` at `map-canvas.tsx:392`, matching what this page
already does with `.lpn-placemode`).

CITED (Autodesk, "Previewing an object while hovering over it" / the `SELECTIONPREVIEW` system
variable, and the Autodesk KB article "Disable object highlighting on hover in AutoCAD Products";
Figma Help Center, "Highlight layers on hover" preference and the forum thread confirming it
outlines the hovered shape in the canvas independent of layer-panel hover): **a hover colour/outline
highlight, decoupled from the cursor glyph, is a real, named, still-shipping convention in both a
CAD-class editor and a design-class editor**, not a novelty. In both products the cursor over a
generic select/move tool stays constant (AutoCAD: crosshair; Figma: arrow) while a highlight
(dashed preselect glow in AutoCAD, blue outline in Figma) does the "what is under me" job that a
cursor swap does in a map product like epanetjs or Google Maps. **These are two different, both
legitimate, hover-affordance traditions** — map-style software swaps the cursor glyph; drawing/CAD
software swaps a colour and holds the cursor still — and `lpn_` is architecturally closer to the
second family (it has tool MODES the cursor already encodes — crosshair means "placing/measuring"
suite-wide) than to the first (a basemap of clickable POIs).

SPECULATION: EPANET desktop's own Select-mode cursor is unverified independently — I have no copy
to run and found no public source describing it. Tom's quote (*"this is what EPANET did, and it's
very 'serious'"*) is the only evidence for it, and I treat it as true but unconfirmed by me. It is
also not a fully comparable precedent regardless of whether it is true: EPANET's own canvas is a
bounded MDI window panned by scrollbars, not a full-window surface panned by click-drag, so its
Select mode never had to answer "how do you signal that a drag here pans the map" at all — the
question this page's `grab` exists to answer. Citing EPANET settles the "should Select-on-an-object
be `default`" question (already settled, 2026-09-09) and says nothing about the bare-map case.

### The ranked recommendation

**1st — do nothing further to the cursor; the shipped hybrid already IS the correct answer, and it
is closer to epanetjs's own considered design than any of the four candidates as literally stated.**
`grab` at rest on the 84.5%-of-canvas bare map (OBSERVED, `dev/session-handoff.md:281` measurement)
answers "you may drag here" the same way Mapbox's own vendor default and Google Maps both do,
costs nothing because there is no small target being obscured over open water — and `default`,
not `pointer`, over an object matches his 2026-09-09 precision ruling and is what epanetjs also
lands on for the same reason once you swap its `pointer` for our `default` (his own call, already
made, for the same stated reason: an arrow tapers to nothing at its hot spot and a hand does not).
The only real daylight between us and epanetjs is `pointer` vs `default` over an object — and Tom
already tried `pointer` there and rejected it in favor of `default`, in writing, one day earlier,
for a measured reason (the glyph itself, ~20 px, obscures a 7 px target). Reopening that is relitigating
a ruling with no new evidence. **If forced to pick one candidate to build from his list of four,
this is it: candidate 3, current shipped, unchanged.**

**2nd — ADD a hover colour highlight on the object, alongside the existing cursor, never
instead of it.** This is his fourth idea and the one he said he could not evaluate himself, and
the citations above say yes, it is conventional — AutoCAD and Figma both ship it as a *second*
channel next to (not a replacement for) whatever the cursor is doing. It answers a question the
cursor cannot: on THIS page, `default` over an object is deliberately identical to `default` over
nothing (Task 618's own three-cursor design), so at every zoom level short of the fit-to-network
one, a reader gets no feedback at all about which of two adjacent pipes their pointer currently
favours until they press. A 1–2 px stroke-weight or colour bump on the hit-tested element, keyed
off the SAME hit test the cursor swap already runs, would answer that without spending a cursor
glyph. **Cost is not zero** — SPECULATION, architecture read from `css/engcalcs.css:612-673` and
`js/looped-network.js`: there is no existing hover-tracking on the canvas (only on menu rows and
one data-table), so this needs either a `pointermove` listener writing one class to the
currently-hit element (cheap, a few lines, mirrors the existing hit-band machinery) or `:hover`
CSS on the hit band restyling a DIFFERENT sibling via `:has()`, whose browser support is worth
checking against this suite's floor before relying on it. **Worth doing, not urgent, and not a
cursor decision** — it is additive to whichever cursor answer he keeps.

**3rd — the crosshair, and it IS the strange one, but not for the reason "equally precise, just
odd."** SPECULATION/OBSERVED-combination: a crosshair already has a settled, different meaning
ON THIS EXACT PAGE — `.lpn-placemode` and vertices-mode both use it to say "a press here creates
or edits a point at the exact intersection of these two lines" (`css/engcalcs.css:1321`, `:615`).
Reusing it for ordinary selection would make the same glyph mean two different things in two
different modes of one page — "I am about to place something here" and "I am about to select
whatever is here" are not the same promise, and this is exactly the kind of collision CLAUDE.md's
icon and vocabulary rules exist to prevent elsewhere in this suite (one name doing two jobs). It
would cost nothing to build (a CSS value) and everything to have been the wrong choice once a
reader has learned crosshair-means-place from using Draw mode first. Not recommended, and not
"equally precise" in the sense he meant it either — precision (a 1 px aim point) is real, but a
crosshair is conventionally a *paint/eyedropper/place-a-point* glyph everywhere (Photoshop, GIMP,
this page's own other modes), never a generic-selection glyph in any product I found evidence for.

**4th — worst of the four: `default` everywhere, dropping `grab` from the bare map.** This is the
one Tom named as most precise and most "serious," and it is the one I would refuse. It removes the
only ambient affordance the page has on the 84.5% of the canvas that is empty water — a full-window
drag-to-pan surface would then tell a first-time visitor nothing about the one gesture that IS
always available there, on a page where the drawing has already been measured to be mostly empty
at a fit zoom. EPANET's own precedent (unverified, see above) does not transfer: its canvas never
needed to advertise drag-to-pan because it did not have click-drag panning to advertise. This
candidate buys "reads serious, matches a desktop precedent" and spends the one piece of free,
already-vendor-conventional wayfinding the page has.

### Touch

Untouched by any of this — a cursor is invisible on a touch device by construction, so nothing
above is load-bearing there and none of it should become so. `dev/session-handoff.md` already
records the touch story as grab-bands and tap targets, not cursors; that stays true whichever of
the above Tom picks.

### What I would want from Tom to go further

Nothing blocking — the recommendation above (do not touch the cursor rules) needs no further
input. If he wants the hover-highlight explored as a real build, that is a small, separate task
(new hover state, one class, a CSS rule) worth its own invocation rather than folding into this
one, per the brief's "diagnose, do not build."

---

## 2026-09-10 — A CORRECTION TOM MADE TO MY OWN FIRST FINDING

**I read "default agrees with the menu" as a claim about the MENU BAR'S cursor, and it is not.**
Tom, immediately after reading my ranking: *"Default is what the Select menu icon depicts."*

OBSERVED (`lib/Icons.lib.php`, the `select` entry): the Select tool's icon is
`M6 3v14.5l3.8-3.6 2.9 6.3 2.6-1.2-2.8-6.1 4.5-.5z` plus a small arc — **the classic slanted arrow
cursor with a tail.** The icon that turns Select mode ON is a PICTURE OF THE DEFAULT CURSOR.

**So his argument was an icon-to-cursor consistency argument and I answered a different one.** My
observation that all app chrome is `cursor: pointer` and that `default` otherwise appears only on
`:disabled` states remains true and is worth keeping, but **it was never his point and does not
answer it.** Recorded here rather than edited away: the superseded reasoning is mine, not his, and
the useful part of this entry is the shape of the mistake — I checked what the menus DO and never
looked at what the tool icon SAYS, on a page where the tool icons are drawings of cursors.

**Which way it cuts.** It strengthens the shipped behaviour rather than changing it: `default` over
a selectable object in Select mode is exactly what the Select icon promises. It also puts a real
argument behind his Rank-4 candidate (`default` everywhere in Select mode, dropping `grab` from the
bare map) that I had ranked worst on the strength of the pan affordance alone. **That tension is now
a genuine two-sided question and not a settled one:** the tool icon argues the whole MODE is an
arrow; the map argues the bare canvas is a thing you drag. Both are true, and nobody has measured
which the reader actually needs.

### 2026-09-10, same day — resolving the tension: does it move the ranking?

**No. Rank 1 (leave the shipped hybrid alone) still stands, but the SUPPORT under it changed, and
that repair is worth stating plainly rather than leaving the tension open.**

CITED (Adobe Community threads on Illustrator's Selection tool, read 2026-09-10 — "the cursor
changes from the black arrow to the black arrow with a bounding box icon" when hovering a
selection, while the toolbar BUTTON itself never changes): **a tool's toolbar icon is read
industry-wide as a LABEL for the tool, not a literal, invariant promise about the on-canvas
cursor at every location.** Illustrator's own Selection icon — the direct ancestor of this
suite's arrow-with-tail glyph — already tolerates its live cursor differing from its toolbar
picture depending on what is under it. If the icon fully governed the cursor, Illustrator would
be violating its own convention constantly; it is not, because nobody reads it that way.

CITED (Adobe, "Pan across the canvas with the Hand tool," helpx.adobe.com, read 2026-09-10):
**Photoshop does not ask its Move tool's own icon/cursor to cover panning at all — panning is a
SEPARATE, named tool (Hand), with its own icon, reached by its own key or a held spacebar.** That
is the clean way to keep a tool's icon honest: give the second job its own tool rather than
overload one icon with two meanings.

**`lpn_` has not done that, and that is the load-bearing fact.** OBSERVED: there is no Pan tool, no
spacebar-to-pan, in `js/looped-network.js` — click-drag on the bare canvas under Select IS the pan
gesture, with no separate affordance anywhere on the page. So the Select icon was never going to be
able to keep its promise everywhere no matter which cursor is chosen: `default` keeps the promise
where a target exists (already true, already shipped, unaffected by this) and breaks it on the
84.5%-of-canvas bare map where the actual behaviour (pan) lives and has no other signal at all;
`grab` does the reverse, and only on the part of the canvas that has nothing to aim at, i.e. nowhere
the imprecision his own complaint was about (a 20 px hand hiding a 7 px target) can bite. Given the
icon cannot be kept fully honest either way — this page overloaded one tool with two jobs and gave
it one icon — the imprecision should fall where nothing is being aimed at, not on top of the thing
the reader is trying to click. **The corrected reasoning still points at Rank 1.** The Illustrator
citation says the industry doesn't expect an icon to be a literal cursor contract in the first
place; the Photoshop citation says the honest fix for "one icon, two jobs" is a second tool, which
is a real fifth candidate — costed below, not recommended for now — rather than picking whichever
cursor loses less.

**A genuinely new, cheap option this correction surfaces and Tom did not ask about:** a dedicated
Pan tool (its own toolbar/menu entry, `default` restored to the whole of Select including the bare
map, `grab`/`grabbing` moved to the new tool alone) would resolve the tension outright and matches
Photoshop's own answer exactly. Cost is real, not zero, unlike a CSS-value swap: one new toolbar or
menu slot, one new translated label in 27 languages, and a `space`-to-pan convenience most users of
this genre expect alongside it if the dedicated tool exists at all — plus training a return visitor
who has already learned "drag the empty map to pan" that the gesture now lives one tool over. Not
worth it for a 16 September demonstration; noted in the wish list, ranked below the hover-highlight,
for the same reason Rank 1 above stands: the shipped state already answers the actual complaint
(imprecision aimed at small targets) and this would only be buying icon literalism nobody has
reported missing.

### Does "icon depicts cursor" generalize to a suite-wide rule, checked across every `lpn_` tool

OBSERVED, `lib/Icons.lib.php`: two families of tool icon exist on this page and they are NOT held
to the same promise.

- **Asset/action icons depict the THING, never a cursor** — `junction` is a solid dot (what a
  junction looks like on the map), `reservoir`/`tank`/`pump`/`valve` are the asset's own symbol,
  `text` is a T, `del` (the Delete tool) is a trash can, `vertices` is a zigzag with two grip
  squares (what a bend looks like once you can grab it). **None of these is a picture of a
  pointer, so none of them makes the promise Tom's correction is about**, and their mode cursors
  (`crosshair` while placing, `default`/`crosshair` split across grip and band in vertices mode)
  are free to be whatever the aiming problem calls for without contradicting the icon. This is the
  larger and older set, and it is not in question.
- **The select FAMILY — and only this family — depicts a cursor**: `select` is a slanted
  arrow-with-tail; `select-window`, `select-lasso`, `select-polygon` (`lib/Icons.lib.php:283,
  292-294`) each pair the SAME small arrow-cursor glyph in a corner with a dashed shape (rect,
  lasso, polygon). By the principle Tom named, all four owe the reader `default`.
  - **`select` keeps that promise on an object** (2026-09-09 ruling, unaffected).
  - **`select-window`/`select-lasso`/`select-polygon` do NOT.** OBSERVED,
    `js/looped-network.js:16157-16159`: all three area-select tools set `mode = 'select-area'`,
    which flips `.lpn-placemode` on, and `css/engcalcs.css:1321` makes that whole mode
    `cursor: crosshair` — the same rule and the same reasoning ("aiming at a coordinate, 1 px
    hitbox") that governs the add-* placement tools. **Their icon promises an arrow and their
    mode delivers a crosshair, and this is a real inconsistency nobody had found before this
    correction, independent of the bare-canvas question.**

**Is that a rule to hold or a coincidence not to read into?** I read it as a real finding but do
NOT read the small corner arrow as unambiguously a "cursor promise" the way the bare `select`
icon is — the code comment on it (`lib/Icons.lib.php:291-292`, "the little pointer in the corner
of each says the ring is something you draw") reads as using the pointer glyph to mark the icon as
an ACTION you perform with the mouse (as opposed to a static shape), which is a plausible, different
job from "this is what your cursor will look like." I cannot verify which reading Tom intended
without asking him, and a wrong guess here is cheap to get wrong in either direction (repaint one
icon corner, or leave it), so I am not resolving it — it is a genuine open question, named rather
than silently decided, and belongs to him. **What I CAN say without his input: the principle is
real and narrow.** It binds the four select-family icons to each other and to their own cursors; it
says nothing about, and should not be extended to, the asset/action icons, which correctly depict
the thing rather than the pointer and would be actively wrong if forced to match a cursor instead.

---

## 2026-09-10 — TOM RULED, AND THREE OF MY OPEN QUESTIONS ARE CLOSED

**The cursor question is SETTLED and the shipped state stands.** His own summary, and it is the
sentence to quote rather than paraphrase: *"I am feeling really good about the conventionality of
where we are headed: menus are pointer, map is grab, select menu depicts a default, and select is
default, which is precise, serious, and consummately functional."* So: Rank 1 confirmed, and the
hybrid is now a DECISION rather than an accumulation.

**On my own first finding, which he neither accepted nor dismissed but reframed:** *"Pointer is
perfect for the menus. Very real-world based for finger and button."* The chrome/canvas split I
reported as an inconsistency is his intent -- a menu row is a button and a finger presses buttons;
a junction disc is a target and an arrow aims at targets. **Two cursors, two kinds of thing.** My
observation was correct and my reading of it as tension was not.

**Question 2 was answered NO and then REVERSED the same day, and both halves matter.** Tom's first
answer was to the general principle; on seeing what I had actually found he wrote *"Nice catch, Ida.
Nice fit and finish."* and the three marks were repainted to crosshairs. **His framing correction is
the reusable part:** *"it's not the corners Ida noticed. It's a tiny cursor depiction."* What made
them wrong was never where the mark sat -- it was that a drawing of a cursor is a PROMISE about what
the pointer will look like, and three of the four select icons were making the wrong one. The
general answer below still stands and is why this did NOT become a sweep.

**The general principle is answered NO, and the answer is better than the question.** I asked whether the three
area-select icons' arrow corner should be repainted to a crosshair. Tom: *"vertex and everything
else is not a place for depicting a cursor. So your question kind of falls on a deaf suite."*
**The icon-depicts-its-cursor idea is not a suite-wide rule and must not become one.** TWO tools
depict a cursor, not one -- Tom, correcting me: *"No. We just said that the area select has a tiny
cursor. So there are two. And we are in the process of aligning the area select button with its
cursor as crosshair-crosshair."* `select` is arrow-and-arrow; `select-area` is now
crosshair-and-crosshair; that pair is the whole population. **The rule binds an icon that CHOOSES to
draw a cursor and nothing else** -- draw one and you have promised it, draw the thing instead and
you have promised nothing. Every other
icon depicts the THING (a junction, a valve, a vertex), which is a different and correct taxonomy.
Do not re-open this as a consistency sweep.

- **He would extend the alignment if a case existed, and none does:** *"If there were any other
  opportunities, I would strongly support making them aligned as is select."* So the principle is
  real and its population is one.
- CITED-adjacent, from him: *"at epanet-js icon and cursor are not aligned."* Worth knowing that
  we are ahead of the comparator on this one point rather than behind it.

**The Pan tool I costed is REJECTED OUTRIGHT, not merely unrecommended** (Tom, 2026-09-10:
*"Strongly opposed. Simply unnecessary and wasted prime real estate. And not 2026-like."*). Three
objections, each sufficient alone: not needed, costs the scarcest real estate on the page, and is a
dated idiom. **My reasoning to it was sound and my conclusion was wrong**, which is worth keeping:
I reached a real 1990s modal-tool answer to a 2026 direct-manipulation question, and the tell was
that the tension it resolved was one nobody had reported. Ask whether a complaint exists before
costing a cure for it.

**One correction to a number I used.** I described the link band as 12 px throughout. Tom: *"Note
that 12px here is just an example. The band may be as small as 3px lower limit (yet to be
programmed?). It follows its graphics (already live)."* The band tracks the DRAWN width, and the
3 px floor is Task 618 item 2 and is not built yet. Any future argument of mine that leans on
"12 px of invisible band" is leaning on a stale figure.

**Touch is explicitly out of scope and he gave the reason.** *"A finger is not a mouse! Leave touch
alone, and I may test that. But on a phone, zoom in is the answer. You can't see through your
finger."* **Zooming is the phone's precision instrument, not a bigger hit target** -- that is a
design position worth holding on to, and it means a coarse pointer keeps its generous targets and
nothing on a phone should ever depend on a cursor.

---

## 2026-09-10 — Task 617: where does a basemap-style control go

Tom's sketch: *"put some expando choices at lower left with an arrow to replace the simple
'switch to the other one' UI"* — a disclosure widget (a small arrow/caret that opens a short
list of choices, the same family as a `<select>` but drawn as a popover rather than a native
control) at the corner where the current basemap toggle lives. Routed to me because it is a
chrome-PLACEMENT question, not a CSS-filter question — `dev/basemap-styling-options.md` already
settles the cheaper-of-three-routes question (start with a CSS `filter:`, free, no new host, no
consent gate, `dev/basemap-styling-options.md:36-46`) and Task 617 is now about where the
control that picks the filter lives.

### Vocabulary, taught as asked

- **Disclosure control / caret / expando** — a small arrow that, on press, reveals a short
  list without navigating away; the thing Tom sketched. Distinct from a **popover** (the
  revealed panel itself) and from a native **`<select>`** (same job, browser-drawn, no
  disclosure animation to design).
  **A `<select>` IS already this page's convention for "pick one of a short enumerated list
  of display choices."** OBSERVED, `js/looped-network.js:25310` `legendPositionOptions()` — a
  seven-item list (`off`, four corners plus two middles) feeding one `<select>` in Settings,
  reused for BOTH legends. A basemap-style picker with 2-4 options is the same shape of
  decision the suite already solved once; it does not need a new widget invented for it.
- **Corner** vs. **strip** vs. **band**: this page's own code comments already distinguish
  them, and I use their words. A *corner* is a fixed point (bottom-right, owned outright by
  `#lpn_basemap_credit`). A *strip*/*band* is `#lpn_map_footer` — left-packed, flex-wrapping,
  currently five items wide, and the thing `zoomExtent()` **reserves canvas against**
  (`overlayReserve('lpn_map_footer')`, OBSERVED `Looped-Network.php:399`) — so growing it by
  one control is not free the way it looks; it is a literal tax on drawing area, machine-
  measured by the page's own reservation call.

### OBSERVED: what is actually parked in that corner today, checked before recommending anything

`#lpn_map_footer` (`Looped-Network.php:402`), bottom-left, already holds, left to right: the
40×40 satellite-teaser tile (`lpn_basemap_teaser`, the CURRENT "switch to the other one" UI
Tom wants to replace), the scenario-status button, the units/mode readout, the coordinate
readout, and the one-tap grievance link (`lpn_wrong_btn`). Five widgets in one row that
**"already wraps on a narrow window" by the comment's own words** (`Looped-Network.php:423`,
`css/engcalcs.css:2657 area comment`). This is not an empty corner waiting for a sixth
control — it is the single busiest overlay on the page, and it is already the one the small-
screen breakpoint has to reckon with.

`#lpn_basemap_credit` (`Looped-Network.php:471`) owns bottom-right outright and is **not
dismissible** — required by the OSM tile usage policy and Mapbox's licence terms whenever a
tile is on screen. It is a separate corner, separate DOM, and CANNOT move to make room for
anything else.

The two legends (`#lpn_labels_legend`, `.lpn-color-legend`) are USER-REPOSITIONABLE to any of
six spots including `bottom-left` and `middle-left` (OBSERVED, `js/looped-network.js:25310-25318`).
So bottom-left is not merely crowded by default furniture — a reader who has moved a legend
there can collide a SEVENTH thing into the same 40px-tall band. The corner is already
contested, not spare.

**Settings > Map (`#lpn_set_sec_map`, `Looped-Network.php:795`) already has a "Map appearance"
subsection** holding exactly this category of decision — the two legend positions and the
colour-thematic mode live there today, at zero canvas cost, as ordinary `<select>` rows. This
is the free room 617's own costing document implies but does not name: the corner costs
reserved canvas on every window size; the Settings row costs nothing and is already open to
this exact kind of choice.

### Attribution risk, checked directly

The filter lands on `.lpn-basemap` (`css/engcalcs.css:389`, the tile-image wrapper), and
`#lpn_basemap_credit` is separately positioned DOM, `bottom:4px;right:...`, outside that
element and outside `#lpn_map_footer` (`Looped-Network.php:471`). **A style picker in EITHER
location — Settings or a corner control — cannot touch the credit**, because neither proposal
under discussion restyles anything but the tile layer itself. This was already the finding in
`dev/basemap-styling-options.md` ("attribution is separate DOM that a filter on the tile layer
beneath it does not touch"); checking the actual markup confirms it rather than merely citing
the prior doc. No design below endangers the credit.

### The ranked design

**Rank 1 — Settings > Map > Map appearance gets one more row: a basemap-style `<select>`,
same widget as the legend-position rows beside it.** Minimum viable option set: `Full color`
(default) / `Muted`. Wired to one CSS custom property or class on `.lpn-basemap`
(`filter: grayscale(60%) contrast(.9)`, per `dev/basemap-styling-options.md`'s own recipe) —
no new corner, no new bar, no canvas reserved, nothing for `zoomExtent()` to learn about. It
sits beside the legend-position controls it already resembles, so a reader who has found one
finds the other by the same habit. **This is the cheapest version, and it is also the RIGHT
version for a display preference the reader sets once and rarely revisits — not every
setting deserves a standing on-canvas control, and this one is closer in kind to "legend goes
top-right" than to "click to pan," which is exactly the test that already sorts this page's
existing controls between Settings and the canvas.** New strings: the section already exists,
so this is ~1 label + N option words, not a new subsystem.

**Rank 2 — if a corner affordance is still wanted, extend the EXISTING teaser rather than
adding a new independent widget.** The teaser tile is already the "switch to the other one"
UI Tom named; a small caret badge on its own corner (a few px, not a new flex child) opening a
tiny popover of 2-3 basemap-style swatches keeps the row's footprint growing by a corner
mark rather than a sixth full control. This is real canvas cost, just smaller than a new
item, and it needs its own interaction pass (press-and-hold vs. a visible caret vs. a
long-press) that is design work, not a settings row — worth an hour, not urgent, and NOT the
thing to build before 16 September.

**Rank 3, and my verdict on his own sketch — do not build a THIRD, separate expando at
lower-left.** As literally sketched (an independent new control, distinct from the teaser,
with its own disclosure arrow, parked in the same corner) it becomes a sixth item in a strip
that already wraps at narrow widths and that the page's own zoom-to-fit math already treats
as a canvas cost. It also duplicates a job the teaser already halfway does (a basemap-style
switcher living next to a basemap-style switcher) rather than extending it — two controls for
one decision is the exact shape `js/looped-network.js:25303-25306`'s own comment warns against
for the legend dropdown ("A checkbox beside the dropdown would be two controls for one
choice"). **His instinct about WHICH corner (the teaser's own neighborhood) is right if a
corner control is built at all — his instinct that it should be a NEW, separate widget rather
than a caret on the thing already there is the part to correct.**

### Menu vs. toggle — the option count that changes the answer

At **2 options** (full color / muted) this is a **toggle**, not a menu, and a disclosure arrow
overstates it — the picture-swaps-on-press convention the teaser tile already uses (pressed
state shows the OTHER option, `css/engcalcs.css:2675`) is the right shape, not a caret. A
disclosure arrow earns its keep at **3+ options** (e.g., normal / muted / a future dark-map
variant), where "press to see a short list" genuinely differs from "press to flip." Given 617
opens with exactly one new option (muted), **start as a toggle-shaped `<select>` with two
values, not a menu with an arrow** — the arrow is a cost to pay only once a third option is
real, and paying it now would be building UI for a menu that has one item in it.

### Phone

Nothing in the 640px block hides `#lpn_map_footer` or `#lpn_basemap_credit`
(`css/engcalcs.css:3119-3121` names only page titles, navbar, toolbar-minus-transport, and
menu-bar words as what goes — the footer strip is untouched and therefore still present, still
reserved-against, at the size where reserved canvas is scarcest). A corner control costs MORE
exactly where the surface is smallest, which is the strongest argument yet for Rank 1: the
Settings box already collapses into the existing responsive side-index at this width
(`css/engcalcs.css:3175` the `.lpn-setbox-index` phone rule) and adding one row there costs
nothing extra on a phone that a new on-canvas control would not also cost on desktop, and then
some.

### If this turns out to depend on the four-bar chrome diagnosis

It does not. This question is answered entirely by where FREE room already exists
(Settings) versus where canvas is already reserved and contested (`#lpn_map_footer`), which is
settled without touching the suite-chrome/menu/toolbar/tab-strip question my standing brief
opens with. Noted per the scope instruction and not started.

**Cheapest version I would accept if only the cheapest could ship before 16 September: Rank 1
alone** — one `<select>` row in Settings > Map appearance, two options, the CSS filter from
`dev/basemap-styling-options.md`. No new corner, no new strings beyond a label and two option
words, no risk to attribution, and it is discoverable exactly as well as the legend-position
control sitting next to it already is.

---

## 2026-09-10 — Task 625: the three bars after the divorce

Tom asked for me by name on two items inside the divorce (suite navbar/titles gone; menu bar,
toolbar, tab strip remain) and posed four questions plus asked which one thing I'd do first. Full
answer, with the MEASURED width numbers behind it, is `dev/app-chrome-postdivorce-recommendations.md`;
this entry is the compressed version for future-me.

**A — merge menu bar and toolbar into one row?** MEASURED (real Chromium render via
`dev/browser-pass/lib/env.js`, not estimated): menu bar ink 401px, toolbar ink 1,260px (its own
`contentWidth` looked identical to the row width at first pass — that's `.lpn-toolbar-end`'s
`margin-left: auto`, `css/engcalcs.css:1257`, pushing the last group to the edge, not real content;
had to sum group widths + gaps directly to get the true 1,260). Combined ≈1,660px against
1,364–1,918px of row at the three viewports this project already treats as reference points. **A
literal merge is provably unsafe below ~1750px** — most laptops. Tom's own qualifier ("if you're
talking about a single row on a wide screen, I agree") is right as far as it goes, but "wide screen"
excludes 1440 and 1366 by measurement, not by hedge. Recommended instead: unify the two rows'
PAINT (same background, no gap, hairline divider) with zero DOM change and zero width risk — this
is also my answer to E (the one thing first) because it is the actual fix for "the eye stops at the
toolbar and doesn't continue up," which is the real content of the original PCW/MJH finding, without
betting a width-gated merge before 16 September.

**B — Language on the menu bar.** Last position, right of Help — matches the suite navbar's own
existing order ("Help sits ahead of the language picker," `lib/Menus.lib.php:192`). Same 27-row
widget the navbar already has (`all_language_settings`, native-script names, no new component). Said
plainly that this is a secondary win, not a discoverability fix by itself: it forces people who
already want to switch languages through the menu bar, but does not put new eyes on the row for
people who weren't looking for it.

**C — Transport on the menu bar, to "drive people to the menu bar."** Corrected the brief's own
premise first: transport already left the bottom pane and lives on the TOOLBAR
(`js/looped-network.js:23270+`, mounted via `EngCalcs.lpnTimeMountToolbar`), not where the task
description said. Recommended against moving it to the menu bar — it's a persistent, stateful
control (play/pause/scrub) and the menu bar is a fire-once command surface; hosting Play there means
either the menu has to stay open while it runs (new interaction pattern, nothing else on the page
does this) or pressing Play closes the menu mid-action. Said plainly: relocating transport is the
wrong lever for the stated goal; the goal is served by A's paint-unify instead.

**D — Help menu revamp.** Kept the top-level label exactly "Help" — `dev/session-handoff.md:246`,
"Help wording is 'use Help'," which only holds with one menu owning that name. About and Contact are
already absorbed (`Help > Fix something` already replaces a separate Contact row on purpose, per the
existing comment at `js/looped-network.js:22098`). Proposed adding one row, `Install app` (opens
`Install.php`), grouped with Screenshot gallery / Not EPANET rather than near the top — same "about
the software, not about finishing the task" logic the existing separators already draw. Flagged that
About's CONTENT still needs to stop describing EngCalcs once the navbar is gone — a writing decision,
Tom's, not chrome.

**Method note for next time:** `dev/chrome-audit.md`'s own toolbar/menu numbers were row HEIGHTS,
not content widths — fine for the earlier stacking question, not enough for "does one row fit." A
quick throwaway Playwright probe (not committed, scratchpad only) answered the width question in
about five minutes; worth reaching for again rather than estimating from button counts.

---

## 2026-09-10 — Task 625, correction: the paint was already unified and I missed it

Tom agreed with items 2 (Language), 3 (transport routing — "I strongly agree about re-routing"),
4 (Help menu) and 5's wording, but challenged item 1, the one I'd ranked first: *"Do you mean just
pushing them closer together? There is no line. They already look like a set."* He was right, and
checking the CSS directly proved it rather than merely settling it by authority.

**What I got wrong.** I diagnosed "the eye stops at the toolbar and never looks up" and reached for
a paint fix (unify background, add a hairline) without first checking whether the paint was already
unified. It was: `css/engcalcs.css:1337-1338` (menu-bar item) and `:1218-1225` (toolbar button)
share the identical at-rest style (`background: none; border: 1px solid transparent`) and identical
hover colors, and the comment sitting directly above the menu-bar rule (`css/engcalcs.css:1260`)
states the intent in so many words: *"Flat text buttons, because a menu bar that looks like a row
of push-buttons reads as a second toolbar."* My "add a hairline" idea would have built the exact
thing that comment says not to build. **Lesson to keep: when a diagnosis implies "these two things
don't match," check the stylesheet before proposing the fix — the mismatch may already be a
deliberate absence, in which case the fix is aimed at the wrong layer.**

**Re-diagnosis, done properly this time — read the actual numbers before naming a cause.** Ruled
out two candidates by checking them directly rather than assuming: at-rest invisibility is shared by
both rows equally (not a menu-bar-specific defect), and the menu bar is NOT text-only — it already
carries an icon per item at desktop widths (`setLabel(b, m.icon, '')`,
`js/looped-network.js:22440`), only losing the word below 640px. What held up under measurement:
menu-bar icons are 1.05em against the toolbar's 1.35em (`css/engcalcs.css:249` vs `:1225`); 5 items
against 22; 401px of ink against 1,260px (same render pass as the earlier width probe). And a
genre argument I would not have reached without a real tester's own words: the toolbar is
icon-ONLY at every width by explicit ruling (`css/engcalcs.css:1206-1213`, quoting Tom, 2026-08-20,
"toolbars have icons, not buttons"), which is the visual grammar of an application's tool palette;
the menu bar keeps icon+word, which is the visual grammar of a website's nav list — and MAH
independently described the menu bar as belonging to "the site," which is exactly that genre
confusion, named by a real reader before I had a theory for it.

**Revised answer, if only one change:** not a menu-bar paint or size change at all. Meeting the
eye where the measured behavior shows it already lands — a first-visit cue anchored AT the
toolbar, pointing up — rather than trying to make the menu bar win an attention contest it
structurally cannot win against a row with 4x the icons and 3x the ink. Explicitly informed by the
one instrument this project already tried and watched fail for a related reason: the Hide-titles
highlight, which marked a row nobody was looking at and stayed missed even at 120 seconds. Full
detail: `dev/app-chrome-postdivorce-recommendations.md` §F (appended, correction kept rather than
overwritten — §A/§E marked superseded in place, not deleted, per the project's own convention that
a correction substitutes the reasoning and keeps the rejected alternative visible).

---

## The "clouds read like arms" complaint on the shipped `water` menu glyph, 2026-09-10

Tom, on the shipped menu icon (`lib/Icons.lib.php`'s `water` entry, the two flank-stroke clouds
added in the same-day addendum recorded in `dev/icon-preview/ship-notes.md`): *"I think that the
clouds don't work so great on the menu icon. The solution could be to remove them or make them less
like arms by making more of it (area vs line)."*

**A. Diagnosis — placement/gestalt, not stroke-weight, and not primarily a value problem.**
OBSERVED (`dev/icon-preview/render/arms-review/arms-review.png`, rendered from the exact path data
copied verbatim out of `lib/Icons.lib.php`'s `water` entry at 16/17/24/32px, light and dark, blown
up 12x nearest-neighbor): the two cloud strokes sit at x 1-5.6 (left) and 18.4-23 (right), y 5.5 and
9 — flanking the tank at roughly shoulder height, one per side, near-mirrored. That is exactly the
visual grammar of a body silhouette with two things sticking out from its sides at the top: roof =
head, wall = torso, legs = legs, and a mark on each flank at shoulder height completes as arms
whether or not it individually looks cloud-like. It is a SILHOUETTE-COMPLETION problem, not a
rendering-quality one. Compounding it: at 0.6 stroke-width the mark is also near the antialiasing
floor at 16-17px (OBSERVED in the same render: both flank marks are a faint gray smudge, not a
legible "cloud" shape at all at real menu size), so the reading has nothing clearly cloud-shaped to
compete against the shoulder-height/mirrored-position cue, and the ambiguous cue wins.

**B. His two proposals, judged.** (1) Remove the clouds — the geometry to revert to already exists
and was already tested clean: `dev/icon-preview/ship-water-menu.svg`, the file shipped one step
before the addendum. Zero-cost, reversible, one-line edit (delete the two trailing `<path>` calls
in the `water` entry). (2) Area not line — tested directly
(`dev/icon-preview/render/arms-review/arms-review.png`, "PROPOSAL 2" row: same footprint, drawn as
a filled lens instead of a stroked wave). **It does not fix the complaint** — it is still two
mirrored marks at shoulder height, and filling them gives the mass MORE presence, if anything
reading closer to short solid stubs than the fainter line version did. Area vs line is a VALUE
question; "arms" is a POSITION/orientation question, and changing value without moving position
does not touch the cause. **A third option was tried and only partly helps**: moving both marks up
to the same height above the roof/shoulder line, off the torso axis (`arms-review.png`, "OPTION 3"
row) — reads a little more like a hat brim or wings than arms, but is still faint and marginal at
16-17px and sits close to the exact headroom `ship-notes.md` already measured as unusable (2.2
units above the cone apex) for a different attempt. Not a clean win.

**C. Differs by size, and differs by icon.** The clouds get slightly more legible from 24-32px up
(more pixels to separate the wave shape from noise) but the shoulder-height/mirrored-flank
positioning is unchanged at every size, so the "arms" reading does not go away with size the way a
pure legibility problem would. **The favicon's clouds do not have this problem for a structural
reason, not a size one**: they are filled ellipses sitting BEHIND/BELOW the tank as sky fill, not
flanking marks beside a bare silhouette — an entirely different composition that a stroke-only,
no-fill-behind menu glyph (`EC_ICON_OPEN_TAG`: `fill="none"`, no ground) cannot reproduce. The "nod"
Tom asked for when he reopened this (*"the same clouds as the favicon would be amazing"*) cannot
actually be the same clouds, because the favicon's version is a background fill and the menu glyph
has no background to fill. **Recommendation: let the menu icon diverge from the favicon on this one
point** — drop the clouds at menu size (Proposal 1), keep them on the favicon, which he has already
ruled settled (*"my one true love"*). The menu icon's job is one-glance recognition in a strip of
other one-ink glyphs; the favicon's job is a bigger, standalone mark with room for atmosphere. They
were never obligated to carry the identical decoration for that reason alone.

**D. What was shown, not described.** Two real render sheets, both real Chromium rasters of the
exact path data (SHIPPED copied verbatim, not re-derived), never an invented mockup:
`dev/icon-preview/render/arms-review/arms-review.png` (16/17/24/32px, light+dark, 12x nearest-
neighbor blow-up, 4 rows: shipped / no-clouds / area-clouds / raised-clouds) and
`dev/icon-preview/render/arms-review/arms-incontext.png` (the same four candidates at native 1x
inside a mock `.lpn-menu-row`, 14px text, 1.05em icon, light and dark bar) — so the diagnostic view
and the "what you'll actually see in the app" view are both on the table rather than one standing
in for the other. Generators: `gen-arms-review.js`, `gen-arms-incontext.js`, same directory,
reusing the Chromium/playwright-core pipeline `gen-ship-clouds.js` already established. Nothing
shipped; `lib/Icons.lib.php` untouched.

---

## 2026-09-10 — Help, masterminded, and the LibreWaterNet way-back designed

Tom asked for me by name to mastermind Help ("It's a bit out of control, and maybe Ida needs to
mastermind it") and to design the new thing: a way back to LibreWaterNet.org from the app.
Full answer: `dev/help-menu-mastermind.md`. Summary, so a cold session does not have to re-read
the whole thing:

- **Help is not out of control in ROW COUNT** (11 rows, 4 bands, normal for the genre) — it is
  out of control in two specific rows being wrong on the merits, both of which Tom named
  correctly himself.
- **`lpn_notes_1/2_term`** ("How it is solved" / "Not modeled") are OBSOLETE as Notes-popup
  entries not because the facts are wrong but because they are the wrong GENRE for that popup —
  product-scope statements sitting among task-context notes (pump curve, saving, color bands).
  They belong in the About rewrite Task 625 already owes (About's body,
  `lib/lang.ec.en.php:543`, is still entirely suite-wide). Retire from Notes, fold into About.
- **LibreWaterNet.org should NOT become About, and About should NOT point there instead of
  itself** — read the actual site (`~/webdev/librewaternet.org/index.html` etc.): it's a mission/
  recruiting page ("World owned.", "Four kinds of person we are looking for"), tuned by its own
  CLAUDE.md to invite strangers, not answer "what is this software" to someone already mid-task.
  Register mismatch in both directions. Cheap bridge instead: one outbound sentence from About's
  own rewritten body.
- **Help > Toolbar: not redundant, genuinely load-bearing** (it's the icon-only toolbar's missing
  legend, per `dev/toolbar-icons.md` — the one place icon+name+tip appear together for a user who
  won't hover or can't). The defect is the LABEL, not the row: "Toolbar" reads as a control over
  the toolbar, not a legend. Tom's own proposed rename, "Toolbar key," is exactly right and costs
  one string.
- **Search help: right idea, wrong time.** Would eventually displace Toolbar key and partly
  Notes, but is real feature work — deferred past 16 September, not scoped here as instructed.
- **The way-back mark: recommended mono icon-only link at the FAR LEFT of the menu bar, before
  File** — not upper right as Tom proposed. Convention (VS Code, Figma, Docs) puts the product
  mark at far left because that's where the read starts and where "go home" is learned; upper
  right on THIS page is already the utility zone (Help, Language) his own recent work built,
  which is the wrong neighborhood for "leave the document." Mono, not colored — color is for
  contexts where standing out is the job (the favicon, "my one true love," in a tab or share
  card); here it would just re-create the salience-imbalance problem already diagnosed between
  menu bar and toolbar, a second time, against the mark's own neighbors. Costs ~40-50px against a
  measured 401px/1,364-1,918px menu-bar budget — comfortable. A Help row is the fallback of last
  resort: free in pixels, but inherits Help's own proven discoverability ceiling (two of three
  test subjects never found the menu bar at all), which is the one thing a "way back" cannot
  afford to inherit.
- **If only one: the way-back mark.** It's the only genuinely new capability asked for, and the
  only candidate that doesn't inherit a discoverability problem this project has already measured
  twice.

All CITED/OBSERVED/SPECULATION tags are in the full document. No shipped file touched.

---

## 2026-09-11 — Help menu follow-on: merge legal band with About, and name the mission row

Two questions from Tom, both answered in `dev/help-menu-mastermind.md` §6-7. OBSERVED first: the
way-back mark shipped exactly as ranked (`js/looped-network.js:22490-22520`) and is a **same-tab**
plain anchor — "Same tab on a plain click, so Back is the way back" is the code's own words. About
is being rebuilt as an in-page box (site name, personal line, GPL, copyright, deploy SHA), which
stops it being `ext('About.php')` and makes it mechanically identical to Notes/Cookie settings.

- **Q1, merge Privacy/Terms/Cookie settings with About: yes.** Once About is in-page, all four
  share the genre "facts about this software," and the legal band's own comment already half-said
  this ("About last, where every other Help menu... puts it"). Task 286 asks for findable and
  easy-to-withdraw, not for a particular band — position barely moves (band 3 of 4 to band 4 of
  4), and "legal + about" together at the bottom is a genuinely common shape (Slack, Discord,
  most Electron apps), not a novelty.
- **Q2, a row near Not EPANET pointing at LibreWaterNet.org: yes, but not because of
  discoverability.** My own §5 argument against a Help row for the WAY BACK still holds — Help
  inherits the proven ceiling (2/3 testers never found the menu bar). But the mark is same-tab,
  and every other outbound Help row is `ext()` (new tab, noopener) specifically so a reader
  mid-task can look without losing an open, unsaved project. Those are different offers: the mark
  says "I'm leaving," a Help row would say "let me check without the risk." That's the actual
  argument for adding it — not "redundant route, do it anyway," but "the one thing the mark
  structurally cannot offer." Named it `LibreWaterNet.org` (the site name, no translation needed,
  same reasoning the mark's own tip already uses) rather than Tom's "Front page," which risks
  reading as a synonym for the About row now sitting one band below it.
- **Net effect on menu length: eleven rows to twelve, still normal for the genre** (Word/Figma/
  VS Code all run 12-15). Bands go from four to three separators (the merge), which is a real
  simplification even though the row count ticks up by one.

Full reasoning, exact row orders and the two-item ranked table: `dev/help-menu-mastermind.md` §6-7.
No shipped file touched.

## 2026-09-11 — Correction: the way-back mark must be a menu, not a link

Tom, on the shipped mark: *"The trade mark at the upper left now evokes Mac paradigm, and as such
it carries expectations. Work with Ida to fulfill those expectations."* He is right, and it is my
own error, worth naming rather than smoothing over: I cited VS Code, Figma and Docs together for
far-left PLACEMENT (`js/looped-network.js:22508`), then shipped Docs' AFFORDANCE (a plain link) at
the position two of those three precedents use for a menu. **OBSERVED**: Figma's and VS Code's
top-left marks both open menus; Docs' is a link, but its mark sits in a title band above its own
menu bar, not inside the command row. Ours sits IN the row, as a peer of File/Edit/Map/Water/Help —
that structural position is what invites the Apple-menu expectation, not the corner alone.

**Ruling: convert `lpn_menu_home` to a `<button>` opening a flyout via `openMenu()`** — same
mechanism, same interaction model as its five siblings. Icon and position (mono `water` glyph, far
left, before File) are unchanged; only the affordance changes.

**Contents, Apple-menu shape** (identity first, app-global middle, the way out last, separated):
About → Learn more at LibreWaterNet.org (ext) // Install → Privacy notice → Terms of use → Cookie
settings // Leave for LibreWaterNet.org (same-tab href, what the mark itself used to do). All six
rows reuse existing keys and handlers — zero new strings.

**Help un-merges — my 2026-09-11 earlier entry (the legal+About merge, Install, the ext
LibreWaterNet.org row) is SUPERSEDED, not layered on.** Those four rows move OUT of Help into the
mark's new menu; leaving copies in both places would put Install and the site link in two menus
for no reason. Resulting Help: Walkthroughs, Notes on this page, Toolbar key // Fix something //
Screenshot gallery, Not EPANET — seven rows, two separators, down from twelve and three. **This is
the actual fix to Tom's scope-creep complaint**: it was never row count, it was two different
questions ("how do I use this page" vs. "what is this software") sharing one menu. Giving the mark
a menu is what finally gives the second question its own door.

**Phone: no change.** The mark was already icon-only at every width with its own carve-out comment
explaining why the small-screen word-hiding rule didn't apply to it (it wasn't a
`button.lpn-menubar-item`). Once it is one, the carve-out is unnecessary — it inherits the same
640px behavior as File/Edit/Map/Water/Help, which is a simplification, not a new case.

**Cost worth stating plainly: the way back goes from one click to two** (open the mark's menu,
then Leave for LibreWaterNet.org). That is the price of the convention Tom is pointing at, and it
is the right trade — a one-click affordance that breaks a learned expectation is worse than a
two-click one that meets it.

Full reasoning, the exact row orders and the ranked table: `dev/help-menu-mastermind.md` §8. No
shipped file touched.

## Task 625 fallout: the mark and the Water menu now draw the same tower

Tom named it directly: *"We introduced an embarrassment. Our Mac-style app icon is now the same
as our Map menu."* He means the Water menu — **OBSERVED** (`js/looped-network.js:22574,22599`):
`lpn_menu_home` (the mark, far left, icon `water`) and `lpn_menu_project` (labelled "Water", Task
523) both render icon `water`. Two identical tower glyphs, five items apart, in a seven-item bar.

**A. The principle.** On macOS the Apple mark is the ONE glyph in a bar of words — it never has to
be told apart from a command menu by SHAPE, because it is the only shape there. We cannot copy
that (icon-only collapse at 640px is absolute — CLAUDE.md, and rightly: this bar is durable where
the toolbar is the hog). So the shape has to do alone what position-plus-uniqueness does on Mac:
**the mark is a different KIND of thing (identity) and every command menu is the same kind of
thing (function), and no two glyphs standing for different kinds may be visually identical.**
Uniqueness-by-shape, not uniqueness-by-position, is the only version of the Apple convention this
bar can actually hold.

**B. Which one changes: the Water menu, not the mark.** Tom's own words are on record for the
tower (*"Favicon as it stands is my one true love"*) and the mark is the newer, correctly-argued
convention (my own entry above, this file). The Water menu's tower was never really about the
brand — it was picked because the LABEL is "Water" (Task 523 renamed Project → Water) and the
icon followed the word, not the menu's actual job. Read what the menu holds
(`js/looped-network.js:22433-22530`): Insert, Settings, Libraries, Profile, Tables, Calculate,
Scenarios — "everything unique about this application... except the animation play controls," in
Tom's own words for what he wanted there. That is the PROJECT, not literally water. The tower
belongs to the mark; the Water menu was always borrowing it.

**C. Which glyph — 'plan', already drawn, unused, and it is this menu's own retired icon.**
`lib/Icons.lib.php:669-698` (**OBSERVED**): `'plan'` is commented *"the rolled plan set that was
the Project menu's icon until that menu became Water... Tom, on losing it: 'We really came out
victorious with our Plan icon. But it looks like now we need to change it.'"* It is fully drawn,
six rounds of work, generated by its own script (`dev/scripts/icon_project_geom.php`), and nothing
draws it today. This is not a new icon — it is putting the menu's own history back under it. No
other existing icon fits as well: `settings`/`library` already appear as ROWS inside this same
menu, so reusing either at the bar level repeats the original defect one level down; `pipe` is an
asset type inside Insert two levels down, a milder collision but still a specific object standing
in for the whole project. `plan` collides with nothing currently drawn anywhere in this bar.

**D. Differentiation-in-kind (same tower, solid vs. stroke) — rejected, and the render shows why.**
At the bar's own 17px (`lib/Icons.lib.php:72` and repeated throughout) a fill/stroke distinction on
the SAME silhouette does not survive: both are still "the tower" the instant either is glanced at,
and at the 640px icon-only collapse — where the word that would disambiguate is gone by design —
two towers differing only in weight are the worst case, not a fix. Shape has to differ, not
weight.

**E. Rendered**, both full-bar states and the 640px icon-only collapse, light and dark, native
16px body (~17px icon, matching Icons.lib.php's own measurement point):
`dev/icon-preview/gen-water-menu-collision.js` →
`dev/icon-preview/render/menubar-collision/water-menu-collision.png`. The mark keeps its tower
throughout; the Water menu's rolled-plan icon reads as a distinct object at every size checked,
including icon-only at 640px, where it does not read as a diminished tower — it reads as its own
thing, which is the only test that matters at that width.

**Ruling: `lpn_menu_project`'s icon changes from `'water'` to `'plan'`. Nothing else in the bar
moves.** Zero new strings, zero new icon geometry — `plan` is deleted from nothing (Icons.lib.php
kept it exactly for a day like this), and the one call site (`js/looped-network.js:22599`) is a
one-word edit. No shipped file touched by me; this is advice pending Tom's word.

## 2026-09-11 — Halt called: the Mac-paradigm mark is scrapped, not patched

Tom: *"we are chasing our tail. Is the answer to scrap the Mac paradigm notion and throw its
items back under Help?"* Yes. Traced the circle to its own start: step 2 (my ruling, far-left
mark) cited VS Code/Figma/Docs for PLACEMENT; step 3 shipped Docs' link affordance at the other
two's menu position; Tom caught the mismatch; step 4 converted the mark to a menu, which then
collided icons with the Water menu; step 5 patched the icon. Each step was locally reasonable and
the whole sequence was still wrong, because it never asked the prior question: can a web page's
top-left slot do the job Mac's Apple-menu-plus-app-menu pair does. It cannot, and does not need
to — a browser tab already carries the app's identity for free, which is the one thing a native
app's bold app-name menu exists to supply.

**CITED, not remembered, per Tom's explicit ask**: Apple's own HIG
(https://developer.apple.com/design/human-interface-guidelines/the-menu-bar) and consumer
explainers (iBoysoft, MakeUseOf) confirm Mac has TWO leftmost slots, not one — system Apple menu,
then a bold app-name menu, and the distinction is unobvious enough that beginner guides exist to
teach it to Mac owners themselves. VS Code's own docs (code.visualstudio.com) confirm the
About-lives-in-the-app-menu pattern is Mac-ONLY: "On Windows and Linux: Help > About. On macOS:
Code > About Visual Studio Code" — the same cross-platform software puts it in Help everywhere
else. NN/g (nngroup.com/articles/homepage-links) recommends a logo carry BOTH an icon link and
worded text, never the icon alone, which answers Tom's "Welcome page" question directly: yes,
word it.

**Ruling: `lpn_menu_home` reverts from `<button>`/`openMenu()` back to a plain same-tab `<a>`** —
undoing my own Task 625 conversion, keeping the icon and far-left position from step 2 (never in
question). Help gets back everything the mark's menu had absorbed: About, Install, Privacy,
Terms of use, Cookie settings — twelve rows, three separators, the exact shape §6 already
measured against Word/Figma/VS Code. The Water menu's `plan` icon (step 5) stays — it solves a
different, independent problem (two identical tower glyphs on one bar) and is not part of what
gets undone. Full four-question answer and the ranked table: `dev/help-menu-mastermind.md` §9.

No shipped file touched. This is advice pending Tom's word, same as every prior entry in this
file — but stated as plainly as the ask required: three of my own rulings from earlier the same
day are wrong and the fourth (the Water menu icon) stands on its own.

## 2026-09-12 — New-tab ruling: the tree had already converged, just never wrote it down

Asked to rule when a link opens in a new tab vs. the same one, across `/app/` and
`librewaternet.org`. Read every outbound link in both properties (~50 sites) looking for a
violation and found none — this repo had independently reached, by individual comment at each
site, the same rule twice over: `lib/config.inc.php:117-119` on `EC_LWN_APP_URL` and
`lib/Calculators.lib.php:105-107` on `ecLinkTipLabel()` both state it without naming it as a
general policy.

**Ruling: new tab is for an ERRAND that would cost the reader something if the tab navigated away
(unsaved work, typed form values) and that they mean to return from immediately; same tab is for
a DESTINATION, where Back is the only way back anybody needs.** `/app/` satisfies the errand test
everywhere, because the whole page is effectively a form behind a `beforeunload` guard — so its
uniform "every outbound row is a new tab" is not overreach, it is the one rule applied to a page
where the risk is total. `librewaternet.org` satisfies it nowhere, so its uniform "every link is
the same tab" — including external citations to epa.gov and Wikipedia — is the same rule,
correctly answering the other way.

**CITED**: NN/g (nngroup.com/articles/new-browser-windows-and-tabs/) — same tab by default,
new tab only when the reader needs outside information mid-task. GOV.UK Design System
(design-system.service.gov.uk/styles/links/) — identical default and identical exception, worded
around not losing form input. Both are silent on "external vs. internal" as the deciding
property, which is the axis this repo does NOT split on and I am not introducing.

**One gap named, not fixed**: WCAG 3.2.5 (AAA) and GOV.UK both pair a forced new tab with visible
text — "(opens in new tab)" — so the change of context is reader-initiated rather than sprung on
them. Nothing in this suite carries that text anywhere, on any of the ~25 new-tab links. AAA is
above this suite's target level, and the fix costs a translated string per visible instance, so
this is a wishlist item, not a ruling.

**One open call, not decided**: `citations.html`'s ~30-row source table is the closest thing to
NN/g's "reference lookup mid-task" exception on the reading side, but nothing is actually LOST by
following a citation same-tab (Back restores scroll position), so I did not overrule its current
same-tab state — flagged for behavioural evidence (do readers come back?) rather than a guess.

Full report: `dev/agents/interface-designer/link-target-ruling.md`. No shipped file touched.

## 2026-09-12 — LibreWaterNet's invite buttons: the one-line fix is right; four more things ranked

Tom's own screenshot: the WRITE TO US / OPEN AN ISSUE ON GITHUB pair at the bottom of
`#stakeholders`, dark mode, pencil-on-water at **1.22:1** (`style.css:507`, OBSERVED). He is
fixing it himself with `background: transparent`; I was asked only to read the surrounding file
and rank what else is wrong, not to touch it. No shipped file touched, in either repo.

**Ranked findings**, computed by hand from the declared hex tokens (WCAG relative-luminance
formula), OBSERVED against `style.css`:

1. **His fix is correct and sufficient for the acute defect.** Resting state becomes pencil
   `#E0745A` on paper `#10151A` at 5.88:1 (his own number); hover (`.invite .btn:hover`, unchanged)
   is paper text on pencil fill, which I computed at **5.96:1** — both clear AA (4.5:1), neither
   AAA (7:1), and the hover state needed no additional check because nobody had verified it before.

2. **The deeper discomfort is glare, not contrast, and is a separate, smaller finding.**
   `.btn`/`.btn-go`/`.btn-primary` fill with `var(--water)`, and dark mode's `--water` is a LIGHT
   tint (`#6FA8DC`) because that same token also has to work as body-text-on-dark for links and
   headings. I computed the resulting light-blue-plate-with-dark-text contrast at **7.27:1** —
   that pairing is not a contrast defect, it exceeds AAA. The discomfort, if any, is a bright
   saturated rectangle sitting in a near-black field (CITED: Material Design's dark-theme
   guidance desaturates a brand accent used as a large fill and reserves the vivid tint for text —
   the two jobs want different colors, and this file gives them one token doing both). Minimal
   fix if Tom wants it: a second token, `--water-fill`, that STAYS the light-mode blue
   (`#1B5FA8`) in dark mode too, used only for solid button backgrounds; `--water` itself stays
   untouched for text/links/headings, which is already correct. One new token, three background
   declarations changed, zero string cost. Ranked below the invite fix because nobody circled
   these two buttons and the math says they are not broken, only bright.

3. **Five button classes for what is functionally two.** `.btn-primary` is byte-identical to
   `.btn` (both `background: var(--water); color: var(--paper)`) — dead duplication. `.btn-go` is
   a size variant wearing its own color declarations it does not need. Recommend collapsing to
   `.btn` (solid) and `.btn-ghost` (outline/transparent) as the only two WEIGHTS, with `.btn-go`
   kept only as a combinable size modifier (`class="btn btn-go"`) and `.btn-primary` deleted in
   favor of plain `.btn` at its two call sites. **The invite pair should be ghost, not solid**:
   they are a matched, equal-weight ask (write to us / open an issue), and the page already has
   true primary CTAs elsewhere ("Start a model now", "Open the app") — a solid pencil button here
   would compete with those for attention it does not need. Concretely, drop the bespoke
   `.invite .btn` override and instead apply the existing `.btn-ghost` class at both markup
   sites, narrowing to just the accent color: `.invite .btn-ghost{color:var(--pencil)}` /
   `.invite .btn-ghost:hover{background:var(--pencil);color:var(--paper);border-color:var(--pencil)}`.

4. **Pencil is overused past "sparing accent."** The file's own header comment (line 25-26) says
   pencil appears "only on the disclaimer rule and on a correction mark" — it is currently doing
   at least eight jobs: `.invite` border + label, `.disclaimer` border + label, the wordmark's
   "not", every plain-link `:hover` (`a:hover{color:var(--pencil)}`), the feature-list drafting
   ticks, `.count a` and `.level a` (ordinary navigation, not caution), and now (before his fix)
   two buttons. Recommend narrowing back to genuinely cautionary content — `.disclaimer` is the
   clear keep; `.invite`'s border/label is arguable, since asking for volunteers is not a warning,
   and freeing it there would let pencil mean one thing again. `a:hover` and `.count a`/`.level a`
   should probably be `--water`, matching the plain `a{color:var(--water)}` rule they are
   currently exceptions to.

5. **Found in passing, not asked for: `--ink-soft` is referenced once and defined nowhere.**
   `style.css:396`, `.actions-note{color:var(--ink-soft)}` — sits directly under the two hero
   buttons ("Start a model now" / "See who we need"), in the same visual neighborhood as the
   screenshot. No `--ink-soft` token exists in either the light or dark `:root` block; on an
   inherited property like `color`, an undefined custom property falls back to the inherited
   value rather than erroring, so the line reads full-strength `--ink` rather than the muted
   secondary tone its own name promises — free one-line fix, `var(--ink-2)`, the token used
   everywhere else on the site for this exact job. `--water-2` is the mirror defect (defined,
   never consumed) — harmless, since nothing reads it, but worth naming since it is declared
   as though something does.

No shipped file touched in `librewaternet.org` or `engcalcs`. Full ranked answer given directly
to Tom in conversation; not duplicated into a `dev/*.md` file here since the subject file lives in
the sibling repository and this journal is the record of judgment, not of the target prose.

## 2026-09-13 — Task 616: the proposed fix repeats the diagnosis that hired me

Asked to rule on "a prompt history in the banner area." **The instrument is wrong before the
placement question is even asked**, and the task's own evidence says so if you read it as a
pattern rather than as two separate misses.

**What actually happened, OBSERVED, is not a duration failure.** `STATUS_NOTICE_MS = 8000`
(`js/looped-network.js:34857`) governs the ordinary case; the Hide-titles highlight was already
raised to 120 s and MJH still missed it (ROADMAP Task 616 block); KDH missed a DEM-disconnect
notice Tom himself saw on the same screen. Two different readers, two different messages, two
different durations, one result. **CITED**: this is inattentional blindness, not banner blindness
— Mack & Rock's "invisible gorilla" finding (Simons & Chabris, 1999; summarized
en.wikipedia.org/wiki/Inattentional_blindness) is that attention narrowed onto a task makes an
unexpected, unrelated-looking stimulus invisible **regardless of how long it is on screen**,
because the viewer never samples that region of the display at all. Banner blindness (NN/g,
nngroup.com/videos/banner-blindness) is the narrower, ad-shaped version of the same thing and is
also live here — `#lpn_map_notice` (`Looped-Network.php:334`) is a small bordered box in a
fixed screen corner, which is exactly the visual signature banner blindness trains people to
skip. **Raising the timer a second time treats a sampling problem as a legibility problem**, and
the evidence already falsified that once.

**1. Is a banner-area history the right shape?** No, on two independent grounds.
   - It adds a FIFTH thing to a page whose diagnosed defect is that readers do not see the four
     it already has (this seat's whole brief). A history band is new, permanent, page-level
     chrome — worse than the transient notice it is meant to fix, because it is always there to
     be filtered out, not just there for eight seconds.
   - **The two lost messages were never "on the map" in the reader's sense** — OBSERVED,
     `#lpn_map_notice` sits at `top:4px; left:4px`, and the reader was not looking at the top-left
     corner, they were looking at whatever they were drawing or reading. A history in a
     page-level banner moves the message even further from where the eyes already were not.
   - What the evidence actually asks for is **recoverability, not a second display surface**: a
     reader who missed something wants to find out what they missed after the fact, on demand,
     not to have it re-shown to them in a place they will filter the same way. That is a LOG
     behind a control, not a second live band — closer to a browser's own notification tray
     (bell icon, badge count, click to open a static list) than to a banner. Zero standing
     screen real estate; the reader's own noticing that "something happened and I don't know
     what" (a common report, per Tom's transcripts) is answered by a place to go look, not by a
     wider stage for the same performance.

**2. Where should a notice appear so someone looking at the MAP sees it?** Two honest answers,
   because the underlying problem (inattentional blindness) has no single fix in the corner-box
   family this page already tried:
   - **Anchor it to the thing it is about, not to a fixed screen corner.** `#lpn_map_notice`
     already does half of this right — it is drawn on the canvas, not in a page-top banner,
     which is correct given the full-window-drawing-surface rule. But top-left is a fixed
     address, not a following one; a message about a save or an import has no location on the
     map at all, so "anchor to content" only helps the subset of notices that ARE about a
     specific node/pipe/tank. For those (a scenario deactivation, a prefix-rename count, a
     multi-edit result), a marker or brief highlight AT the affected geometry — this seat's own
     wishlist item 1 (hover highlight) is the adjacent, already-approved precedent for
     "draw attention at the object, not at a corner readout" — would put the message where a
     reader's eyes are more likely to already be, because they just interacted there.
   - **For notices about the SYSTEM rather than the model** (DEM server disconnected, engine
     unreachable, locking unavailable), OBSERVED: this codebase already has the right pattern and
     simply does not apply it consistently. `noteMapUnmeasurable()` (`js/looped-network.js:34869`)
     and `#lpn_lock_banner` (`Looped-Network.php:170`, `role="status"`) both STAND until the
     condition clears rather than expiring on a clock — the correct shape for "the DEM server is
     unreachable," which is a state, not an event. KDH's miss is this seam's own bug: a
     connectivity failure is being said through `setNotice()` (the 8 s/120 s transient), when the
     precedent for "this is true until it stops being true" already exists two functions away.
     **Fixing that misclassification is a smaller, cheaper, more targeted move than building a
     history band, and it is not a new instrument — it is using the one the page already owns
     correctly.**

**3. Should duration vary by severity, and by what classes?** Yes, and the research answer is
   sharper than "vary it" — CITED, Material Design's own snackbar spec
   (m2.material.io/design/components/snackbars.html): 4–10 s is the entire sanctioned range for
   ANY auto-dismissing toast, and a persistent one is only ever paired with an explicit close
   control, never a longer timer — Material never ships a 120 s auto-dismiss, which is what this
   page's engine-difference note already is (`LPN_ENGINE_NOTE_MS = 120000`,
   `js/looped-network.js:34971`). CITED, accessibility.build's notification guide (fetched
   2026-09-13): "a notification that carries an action or essential information must not
   auto-dismiss" at all — not "gets a longer timer," never expires until the reader (or the
   condition) dismisses it. That reframes the question: **the axis is not "how long" but
   "does this expire on a clock, or on the condition changing / the reader acting."**
   - **Class A — routine confirmation** ("Saved X.", "Renamed {n} assets.", "Imported X."): true
     for a moment, carries no action, safe to lose. Keep `setNotice()`'s short expiry —
     Material's 4-10 s band; this suite's 8 s is already inside it and needs no change.
   - **Class B — a fact the reader should be able to act on but is not urgent** (Hide-titles
     confirmation, "titles hidden, use Settings to restore," the engine-difference notes): carries
     an instruction, so **do not auto-dismiss on a timer at all** — dismiss on the NEXT relevant
     action (the reader touches Settings, or does the thing again), or give it its own small close
     control. This is where Task 616's 120 s sat and where it will keep failing, because
     inattentional blindness does not respect any timer.
   - **Class C — a standing system state** (DEM/EPANET/locking unreachable): use the pattern this
     page already has for exactly this (`noteMapUnmeasurable`, `#lpn_lock_banner`) — persists
     until the condition clears, re-shown if it recurs, never a countdown. `role="alert"` (CITED,
     WCAG 4.1.3 guidance, properaccess.nl/dockaccess.org: assertive is for messages that "cannot
     wait") is defensible here where it is not for A or B, since a broken connection changes what
     the reader should trust about every subsequent answer on screen.
   - A reader does something different in each: A, nothing (it is a receipt); B, decide whether to
     act now or later, so it must still be legible later, which argues for the log/history from
     Q1 as the RECOVERY mechanism rather than the display mechanism; C, stop trusting elevation
     data or DEM fills until it clears.

**4. Can a notice carry an action?** Yes for Class B and C, and it is the right fix for "Use
   Settings..." specifically — but the two failure modes are independent and fixing one does not
   fix the other. A sentence that says "Use Settings..." and a link that says "Open Settings" cost
   the same attention to a reader who never looked at the box; the action turns a missed
   opportunity into a smaller missed opportunity, not a seen one. Making it a link is worth doing
   on its own terms (fewer steps for the reader who DOES see it, one fewer full-sentence
   round-trip through 27 languages if the link text reuses an existing menu-item string) but
   ranks behind fixing what shows the box in the first place, and should not be sold as solving
   discoverability.

**5. Ranking.** Against the chrome brief I was hired for, and against doing nothing:
   - **Do not build the banner-area history before 16 September, or arguably at all in this
     shape.** It is new permanent chrome, on a page whose demonstrated problem is chrome nobody
     sees, proposed as the fix for a problem chrome placement did not cause.
   - **If one thing ships from this task, it is the Class C reclassification** (route
     DEM/engine/locking disconnect notices through the existing `noteMapUnmeasurable`/
     `#lpn_lock_banner` persist-until-cleared pattern instead of `setNotice()`'s expiring one).
     It is the cheapest true fix on the list — no new UI, no new strings, reuses a pattern the
     page already ships and reader-tested — and it is the one case in the evidence (KDH/DEM)
     where the missed message was actually consequential rather than a nice-to-have receipt.
   - **Below that: a small, closed recovery log** (a bell/count on the toolbar or status area,
     opening a short static list of the session's last several Class A/B notices) answers the
     recoverability half of MJH's suggestion without adding a live band. This is a real build,
     not a one-line fix, so it ranks below the reclassification and belongs on a branch of its
     own, not folded into whatever ships before the demonstration.
   - **The action-link conversion (Q4) is a one-string polish**, worth doing whenever Class B
     strings are next touched, not urgent on its own.
   - **All of this ranks below the four-bar chrome diagnosis itself** (wishlist items 5-8, 13-18):
     that work is about the SAME cognitive failure (inattentional blindness / banner blindness)
     applied to permanent chrome instead of transient notices, is already scoped, already has
     rulings from Tom, and is nearer done. Spending demonstration-prep time on a new banner
     instrument would be adding a fifth attention competitor to a page still working out how to
     get readers to see the first four.

**What I answered myself vs. what needs Tom's judgement:** the instrument critique (Q1), the
placement diagnosis (Q2) and the severity/duration classification (Q3) are read off evidence
already in this repository plus external research — no new information from Tom is needed to
settle them. **Two things are his call, not mine**: whether a recovery log is worth building at
all before the demonstration (a scope/priority decision, not a hierarchy one), and whether
`role="alert"` for Class C is too aggressive for readers using assistive technology on this page
today, which is a judgement about HOW MUCH interruption a "the ground is shifting under you" fact
deserves — that is a values call, not a design-hierarchy one.

No shipped file touched. `dev/agents/interface-designer/wishlist.md` carries the ranked build
items from this entry.

## 2026-09-13 — Task 636 (custom-property design table) and the "all boxes draggable" proposal

Two independent layout questions, both today.

### Q1 — does the custom-property design table belong in the Settings box?

**Settings is defined by one membership rule, and the property clearly passes it.** OBSERVED
(`js/looped-network.js:28994-29000`), Tom, 2026-08-18: *"If it's for the entire project, it's in
Settings."* A custom property's DESIGN (its schema — key, label, applies-to, validate-as, the
length/value limits) is applied across every asset of a kind, project-wide; only its per-element
VALUE lives on a node or link, and that already lives outside Settings, in the property popup. So
the home is right. **What is not settled by that rule is which WIDGET inside Settings hosts it,
and the shipped widget is the one place in the box that abandoned the box's own convention rather
than reusing it.**

OBSERVED: every other multi-field row in Settings is `.lpn-set-row`
(`css/engcalcs.css:2575-2609`), and it already has a phone answer built in — a container query
collapses its two-column grid to one column and stacks under 24rem
(`css/engcalcs.css:2620-2625`). The custom-property summary instead ships a raw `<table>`
(`.lpn-cp-table`, `css/engcalcs.css:2470-2489`) with nine of eleven columns truncated to
`max-width: 4.5em` and left to the content pane's own `overflow: auto`
(`css/engcalcs.css:2352`) for anything wider than the pane. That is a second, novel answer to
"too many fields, not enough width" introduced in the one box that had already solved that
problem a different way.

**Measured, not estimated, at 375px (a common phone width):** `.lpn-setbox` is
`width: min(34rem, 94vw)` (`css/engcalcs.css:2239`) → 352px; minus 16px padding, a 72px index
pane (`4.5rem`, phone value, `css/engcalcs.css:2344-2347`) and a 10px gap leaves **≈254px** of
content-pane width. The nine truncated columns alone demand `9 × 4.5em` at the table's own
`font-size: .85em` (≈13.6px) — **≈551px**. The key column carries no cap at all, so it pushes
everything after it further right still. Net: **a reader can see roughly four of eleven columns
at once, and scrolling right to read Low limit or High limit scrolls the key — the one column the
design deliberately left unabbreviated because "the key is the identity" — off the screen.** The
one column built to always be legible is the one a phone reader loses first. This is not a
hypothetical: it follows arithmetically from the box's own declared widths.

One thing the shipped table gets right and is worth keeping regardless of what else changes:
OBSERVED, the truncation is CSS `text-overflow: ellipsis` on the visible span, not a `slice()` in
JS (`css/engcalcs.css:2471-2475`, comment states the reasoning) — a screen reader reads the full,
untruncated `textContent`. The failure above is a SIGHTED-phone-reader failure, not an
accessibility-tree failure.

**His third alternative — key on line 1, an expander revealing every other field on its own line
below — is not merely "also workable," it is the better fit for this codebase specifically, and
I did not expect that going in.** Two findings drove the reversal:

1. **The shipped popup already reuses `.lpn-set-row` internally** — `openCustomPropDesign()`'s
   `row()` helper sets `line.className = 'lpn-set-row'`
   (`js/looped-network.js:27889-27896`). So the popup and a hypothetical expander would render
   IDENTICAL stacked single-column fields on a phone; the only difference is whether that stack
   sits inside a THIRD overlay layer (map → Settings box → modal) or inline, one level down,
   inside the summary the reader is already looking at. On a page whose diagnosed defect is
   attention lost to competing chrome, the extra overlay is a cost with no matching benefit — the
   layout work it buys already happens for free inside the box.
2. **The popup is the only control in the entire Settings box that leaves the box to be edited.**
   Every other section — colors, labels, id prefixes, defaults, units, hydraulics — commits
   in-place through a `.lpn-set-row`. An inline expander is consistent with that; the modal is the
   one exception, introduced the same day as the table it is meant to fix.

Compared honestly rather than by default:
- **On a pointer:** no clear winner in isolation, but the expander has the edge for the actual use
  case Tom described when he specified the summary table at all — scanning several property
  designs to compare them. A modal replaces the list with one property at a time; an inline
  expander lets two or three stay open beside each other.
- **On a phone:** the expander wins outright. It needs no new width arithmetic (reuses
  `.lpn-set-row`'s existing collapse), adds no overlay depth, and never separates the key from the
  fields it identifies — the key is the row it belongs to, not a column that can scroll away from
  it.
- **CITED**, on the general shape of the choice: NN/g, "Modal & Nonmodal Dialogs: When (& When
  Not) to Use Them" (nngroup.com/articles/modal-nonmodal-dialog) — modal is for a task that
  genuinely needs the user's full attention pulled off everything else; a nonmodal / inline
  affordance is preferred when the task is not that urgent and the surrounding context (here, the
  other property designs) still matters to the work. Ten fields committed one at a time with no
  OK/Cancel is an editor, not a decision — it does not need the interruption a modal buys.
- **CITED**, on the mechanism: the WAI-ARIA APG Disclosure (Show/Hide) pattern
  (w3.org/WAI/ARIA/apg/patterns/disclosure/) is exactly this shape — a button plus a
  collapsed/expanded region, `aria-expanded` doing the state, no focus trap, no backdrop, keyboard
  support for free — and native `<details>/<summary>` implements it with no JS state at all
  (MDN). Either gets full assistive-tech support cheaper than the modal, which had to
  hand-implement `aria-modal`, a backdrop and first-button focus itself
  (`js/looped-network.js:24265-24292`, correctly, but that correctness is a cost the disclosure
  pattern does not incur).
- **CITED**, on the general family the table half of this replaces: the "collapse a wide table to
  stacked field/value pairs under a narrow viewport" pattern is standard, older responsive-design
  advice (documented repeatedly on Smashing Magazine and CSS-Tricks, and catalogued among Brad
  Frost's responsive patterns) — it is not a novel proposal, it is this page declining to use a
  technique it otherwise already knows.

**A fourth shape, named for completeness and not recommended:** a master-detail layout — one
`<select>` choosing which custom property to edit, one vertical form below it for the chosen one,
no table and no per-row expander at all. SPECULATION: this avoids width arithmetic entirely, but
it hides every OTHER property while one is open, which is worse than either shipped shape for the
review/compare use Tom's own summary table was built to serve, and it makes "how many custom
properties exist and what are they" require opening the dropdown rather than reading a list. Not
recommended; named so the option space is not artificially narrowed to the two Tom already named.

**Recommendation, ranked:** the shipped popup is not "fine as is" — the phone failure above is
real and specific, not a stylistic quibble — but it is also not urgent before 2026-09-16: this is
a Settings sub-feature reached only after opening Settings > Assets, not one of the four bars a
first-time viewer's eye ever crosses, and a live demonstration is far more likely to run on a
laptop than a phone. Replace the popup with the inline expander when there is time to do it
properly (reusing `.lpn-set-row` per revealed field, `<details>/<summary>` or an
`aria-expanded` button for the disclosure itself, and folding `openCustomPropDesign()`'s field
list into the expanded body rather than a second dialog). This is a real, if modest, rebuild —
not a one-line fix — and belongs on its own branch, not folded into demo prep.

### Q2 — should every box be draggable and resizable, as a house standard?

**Yes, conditionally, and the condition is already the one distinction this codebase draws
everywhere else in this file: STANDING PANEL versus MODAL DECISION.**

OBSERVED: the infrastructure for the "yes" half is already built, shared and cheap.
`makePanelDraggable()` and `addPanelResizeGrip()` (`js/looped-network.js:32480-32630`) are one
call each; the panel z-stack (`raisePanel()`/`renormalisePanelStack()`) is generic; the furniture
rule (CLAUDE.md, Task 584) already routes remembered position/size through `localStorage`,
never `serializeProject()`, and already refuses to write a remembered CORNER from a phone while
still giving a phone a touch-draggable resize grip (`css/engcalcs.css:3236-3260`,
`js/looped-network.js:32465-32478`). Settings, Libraries and, since 2026-09-08, all four report
boxes already do this (`js/looped-network.js:29849-29855`). Making a new STANDING box do the same
is now four things — a `LPN_<X>BOX_KEY` constant, a load/save pair copied from the Library box's
template, one `makePanelDraggable()` call and one `addPanelResizeGrip()` call — not a redesign.
`lpn_furniture_check.php` already derives the furniture-key list from the write sites, so a new
key cannot go undocumented by omission.

OBSERVED, the "no" half: `openDialog()`'s modal (`js/looped-network.js:24265-24292`) is
deliberately different — `aria-modal="true"` backed by a real backdrop (Tom, 2026-08-05: *"I
still can change tabs/projects, and this can confuse my feeble human mind"*), fixed and centered,
its body scrolling rather than the box resizing (`#lpn_dialog_body { max-height: 60vh;
overflow-y: auto }`, `css/engcalcs.css:1323-1338`, fixed after Tom's 2026-09-02 "runs off the
screen" report). It is used for Save/Discard/Cancel prompts, alerts and single-purpose import
reports — things that must be answered before anything else can happen. Dragging or resizing a
box whose entire job is to be read once and dismissed buys nothing; it would only add a furniture
key for a box nobody leaves open.

**Stated as a rule someone could apply without asking me:** a box gets drag + resize together,
using `makePanelDraggable()` + `addPanelResizeGrip()` + a furniture key, if and only if it is a
STANDING panel — one a reader may reasonably want open beside the map while doing something else,
for more than a few seconds, and may want positioned or sized to fit what they are doing. A box
gets neither if it is a MODAL DECISION — its content is answered and dismissed, the page is
inert while it is open, and its own scroll (not its own resize) is how long content is handled.
Decide both properties by the SAME test, not separately — draggable-but-fixed-size or
resizable-but-immovable are not real cases here, because a box worth moving is a box worth sizing
and vice versa; the codebase's own comment agrees (`js/looped-network.js:32603`, "resizable gives
up nothing, and one made resizable later needs no second edit here").

**Why this does not reopen the chrome-attention argument I was hired on:** the four-bar
diagnosis is about ALWAYS-VISIBLE, first-glance chrome that a reader's eye has to find before
they have done anything. A box's own drag grip and resize corner are discovered by someone who
has ALREADY opened that box and is already engaged with it — the inattentional-blindness finding
(Task 616 entry, above) does not transfer, because the failure mode there was never sampling the
region at all, and here the reader is looking directly at the thing. Extending drag/resize to
more standing boxes adds no new first-glance competitor.

**One genuine edge case, and it is Tom's to call, not mine:** the custom-property design surface
sits exactly on the seam between the two categories as currently built — ten fields, each
committing individually, no OK/Cancel — which is editor-shaped, not decision-shaped, even though
it is currently built on `openDialog()`. If Q1's recommendation (fold it into an inline expander
inside the already-draggable/resizable Settings box) is taken, this edge case disappears — there
is no longer a separate box to classify. If the popup is kept instead, Tom should decide whether
it is a modal decision (stays as is) or a standing mini-editor that should be pulled out of
`openDialog()` into the standing-panel family — that is a judgment about what KIND of task
editing a custom property is, not a hierarchy question I can settle from the code alone.

**What is mine versus his:** the Settings-vs-widget diagnosis (Q1), the phone measurement, and
the draggable/resizable rule (Q2) are read off evidence already in this repository plus cited
external convention — no new information from Tom is needed to settle those. His alone: whether
to spend a post-demo cycle rebuilding the custom-property editor as an expander at all (a
priority call), and the one edge-case classification above.

No shipped file touched. Ranked build items added to `dev/agents/interface-designer/wishlist.md`.

---

## 2026-09-15 — Consult: Tom's five-group popup-collapse brainstorm, and Sue's coordinate-slot conflict

Asked by the orchestrator, alongside Declan, Sue and Mary, whether Tom's draft grouping (ID /
Dimensions / Flow and pressure / Quality / Custom) is the right set of cuts for the element
property popup, whether anything should be collapsed by default, how many bands the popup can
carry, what precedent this most resembles, and whether a default-collapsed Dimensions group
re-hides the coordinate-transposition risk Sue argued into slot 2/3.

### What the popup actually is today, checked rather than assumed

OBSERVED (`js/looped-network.js:35063-35267` `renderNodeFields()`, `:35912-36010`
`renderLinkFields()`): **there is no grouping of any kind in the popup today.** It is one flat,
ungrouped, always-fully-visible column of rows, built by sequential function calls with no section
`<div>`, no heading, no `<details>`. The only structural comment describing an ORDER (not a
grouping) is at `:11879-11884`, inside `findPropertyOffer()` — a different feature (the Find and
colour-by property picker) — with four informal bands: identity, what-you-typed, what-the-model-
worked-out, questions-about-the-drawing. That is close in spirit to Tom's five groups but is not
wired to the popup at all; nobody has yet connected the two.

OBSERVED, counting `renderNodeFields()`'s calls for an ordinary junction with a chemical run
active: id, elevation, elevation-demand row, demand-category table (1+ rows), resolved demand,
fire flow, emitter coefficient, head, pressure, initial quality, source fields, quality result,
tag, custom properties (0+), active/shut, push-here, coordinates (2 fields), import notes — **16
to 20+ rows for one element**, more for a tank (5 dedicated fields plus reaction, mixing, head) or
a pipe with fittings and reaction coefficients shown. This is a genuinely long, ungrouped list, so
Tom's brainstorm is answering a real problem and not inventing one.

OBSERVED, popup CSS (`grep` for `max-height`/`overflow-y` scoped to `#lpn_popup`): **none found.**
The box has no scroll clamp — it grows to fit its content and is dragged/repositioned by the
reader, unlike the Settings box, which has a fixed frame, a search box and a side index
(`lpn_setbox_index`, `js/looped-network.js:30160-30196`). The popup has neither. So today's
failure mode for a 20-row popup is not "the wrong thing is hidden" — nothing is hidden — it is
"the box is now taller than the window and the reader scrolls past what they want," which is a
different defect from the one collapsing is usually reached for.

### Existing precedent ON THIS PAGE for default-open vs. default-closed disclosure

OBSERVED (`js/looped-network.js:36241-36268` `multiSection()`, the MULTI-selection popup's own
grouped `<details>` sections): **`box.open = true`, unconditionally, with Tom's own reasoning
quoted in the comment**: *"OPEN, ALL OF THEM. Tom's own words are that a mixed selection shows
both and NEITHER IS HIDDEN, so collapsing is something the reader does, never the default."* This
is the one place on this exact page that already answers "does a property group start open or
closed," for a popup in the same family (property display for a selection) as the one this
brainstorm targets, and the answer is unambiguous: **default open, always.**

A second, narrower precedent cuts the other way in intent but not in mechanism:
`customPropBox()` (`:29025-29078`) uses one `<details>` per CUSTOM PROPERTY (not per group), and
each one **remembers its own open state** via `cpOpenKeys[def.key]` (`:29078`) rather than
defaulting open — but that is a list of N independent, same-shaped items the reader is scanning
for one KEY by name, a different job from a group of dissimilar fields the reader needs to read
together (e.g., Diameter beside Length). It is not evidence for collapsing property GROUPS by
default; it is evidence that per-ITEM remembered state is this page's answer to a long list of
interchangeable things, which the five-group brainstorm is not.

### Answering the five questions

**1 — is the five-group cut in the right places?** Broadly yes, with one real seam problem Tom
already flagged himself (Custom appearing twice) and one the orchestrator's own observation 1
names correctly: **"Flow and pressure" mixes typed inputs (Demand, Emitter, Roughness, K) with
solved results (Head, Pressure)**, and OBSERVED (`:11898-11929`, `BAND_NODE` vs. `RESULT_NODE`,
and `:35232-35236` where Head/Pressure are drawn inside an `if (lastSolveResult...)` guard that
the input rows are not) — **the popup's own existing code already separates these two
populations structurally.** A group that reunites them would be the first place on this page a
typed number and a computed one sit inside one visual container, which is a real regression
against a pattern CLAUDE.md itself states as a suite-wide rule ("a number the user supplied and a
number we computed are different kinds of thing and must never sit in one field" — the field-level
version of the same principle observation 1 is naming at group level). **Split it**: "Flow and
pressure" (inputs) and a computed tail (Head, Pressure, and for a link, Flow/Velocity/Head
loss/Gradient) — which is exactly the same INPUT/RESULT seam `BAND_NODE`/`RESULT_NODE` already
draws, so the fix costs no new judgement, only reading the split that is already coded.

Observation 2 (Shut/Included as state, not flow) I'd resolve the same direction Tom's own ID
group implicitly argues: these decide whether the element PARTICIPATES, which is closer to "what
the element is" than to "what it does hydraulically." I would fold them into ID rather than give
them a sixth group — a group of two toggles is a thin group, and `activeField`/`closedField`
already render immediately beside `tagField`/`pushHereButton` (`:35260-35263`,
`:35991-35993`), i.e. they are already adjacent to identity-band fields in the code's own order,
not to the flow fields.

**2 — what collapses by default, and does anything?** Nothing should, and this popup already has
a same-page, Tom-authored ruling that says so for the sibling popup one function away. CITED
internally (the `multiSection()` comment, above). SPECULATION, but a narrow one: the reasoning
that made him rule that way — a reader opening a MULTI-selection box wants to see everything a
mixed group shares before deciding what to change — applies with equal or greater force to a
SINGLE element's own full property set, where nothing is being compared across elements and the
box's whole job is "tell me everything about this one thing." Two testers already look past the
menu bar (OBSERVED, `dev/ROADMAP.md` Task 616) — a **default-collapsed heading is a second
instance of exactly the failure this seat was hired over**: a bold word with a caret is easy to
mistake for a static section label rather than a button, especially the FIRST time a reader meets
it, which is precisely when they most need to see what's under it. Open by default, every group,
matching the sibling popup, is the low-risk answer. Where collapsing earns its keep is the
opposite of "first glance": a RETURNING reader who has learned the shape of the popup and wants to
suppress a group they never touch (Quality, on a network running no chemical run) — that is a
real, later win, and it is exactly the shape `multiSection()`'s per-key remembered state already
models for custom properties. **Ship open-by-default now; consider a remembered-per-group-collapse
preference later, once real dwell-time or scroll-depth evidence says a specific group is
consistently skipped** — not before, because guessing which group a reader wants closed is the
same mistake as guessing which four-second highlight they'll see.

**3 — how many bands can this popup carry?** Five is not obviously too many in the abstract —
CITED, AutoCAD's Properties palette runs 5-9 categories (General, 3D Visualization, Geometry,
Misc, and 2-4 more depending on object type) and Figma's right rail runs 6-8 (Position, Layout,
Appearance, Fill, Stroke, Effects, Export, plus per-object extras) — but **the honest cost here is
not "five headings," it is "five headings ADDED to a page that already has four lines of chrome
Tom himself could not resolve, on the one surface (`lpn_`) CLAUDE.md itself calls a full-window
drawing surface where chrome competes with the drawing.**  A property popup is not suite chrome by
the taxonomy Tom drew (it is content, opened on demand, not a standing bar) — so it does not
directly add to the four-bar count — but it IS a fifth attention surface competing for the same
finite reading budget the moment it is open, and CLAUDE.md's `chore/seat-consult-collapse` brief
should weigh that the popup's OWN reader has already selected an element and is task-engaged
(closer to Settings-box attention than to first-glance chrome attention, per my own 2026-09-13
entry distinguishing an "already opened and engaged" surface from a "never sampled" one). On that
distinction, five groups on an ENGAGED surface is a much smaller risk than five bars on a
NEVER-SAMPLED one — this is a genuine gain if it turns a 20-row scroll into five scannable
labelled chunks, not a loss, PROVIDED nothing defaults closed (see Q2).

**4 — known pattern to defer to?** CITED: this is a **property inspector with labelled sections**,
the same family as AutoCAD's Properties palette, Figma's right rail, Blender's Properties editor
tabs, and a browser DevTools Elements/Styles pane. The closest match in SHAPE (grouped, always-
visible-on-scroll headings inside one scrolling panel, not a tabbed switcher) is AutoCAD's
Properties palette and Figma's right rail, both of which keep every section visible and let the
reader collapse a section only as a personal, remembered choice — never a shipped default-closed
state on first view. Blender's tabbed Properties editor is the WRONG precedent to reach for: tabs
hide all-but-one category at a time, which this popup does not do and should not start doing (it
would turn "five groups" into "five clicks to see everything," the opposite of what a full
property readout is for). **Defer to AutoCAD/Figma's shape: sections, not tabs; open by default;
collapse as a remembered reader choice, not a shipped default.**

**5 — the coordinate-slot conflict (observation 3): is it real?** **Real, and it is the sharpest
finding in this brief.** OBSERVED, `dev/agents/interface-designer` reading of the brief itself:
Tom's own reason for X/Y at popup slots 2-3 was *"one rule, no special case to remember"* — a
GLOBAL positional promise across the popup AND every node table. A "Dimensions" group starting
collapsed would put X/Y at slot 1-of-group-3-when-opened rather than slot 2-of-the-popup, which is
a second special case being reintroduced by the same brainstorm that is supposed to be tidying the
popup, and it is the worse kind: **it fails exactly the case Sue named — a transposed X/Y balances
hydraulically and is invisible to the solver, so the popup is the LAST honest place to catch it
before a GIS overlay or as-built check does, and that is only true if the popup shows it without
a click.** This is not merely "my Q2 answer (don't default-collapse) happens to cover it" — even
under my own Q2 recommendation (nothing collapses by default), the coordinate fields would STILL
be buried one section-heading-and-scroll below Demand/Fire flow/Emitter if "Dimensions" is treated
as an ordinary mid-list group, because Tom's own five-group order puts Dimensions second, but
coordinates are currently NOT grouped with elevation/diameter/length at all — OBSERVED,
`coordFields()` is called at `:35264`/`:36117`, dead last in the function, after `tagField`,
`customPropFields`, `activeField`, and `pushHereButton`. **The brainstorm's own "Dimensions" group
(Horiz, Elevation, Length, Diameter) would be the first time X/Y and the rest of the popup's
geometry sit together at all** — today they are not neighbours. So there are two separable
questions being asked at once and they want different answers: (a) should coordinates be grouped
WITH other dimensional fields — yes, that is a legitimate, overdue tidy; (b) should that group,
wherever it sits, ever be allowed to start closed, or sit lower than slot 2 — no, because that
directly reopens the exact risk his own coordinate-slot ruling exists to close. **Recommendation:
keep X/Y visually first inside "Dimensions," and never allow "Dimensions" to be the group a
remembered-collapse preference (if built per Q2's later phase) is allowed to apply to** — carve
coordinates out as an exception the way `customPropFields`' per-key remembering already carves out
Credits-style exceptions elsewhere on this page (`data-set-nofilter`, `:30284`). This is a real,
citable conflict, not over-reading.

### Where I expect the others to weigh in

**Sue** owns the coordinate-slot argument outright and should have the last word on whether
"Dimensions" is even the right HOME for X/Y at all, versus keeping coordinates structurally
separate from Elevation/Length/Diameter the way they are structurally separate from everything
else today — I am reading her prior ruling, not extending it past what she said. **Declan** should
be asked directly whether a collapsed-by-default group (if Tom still wants one later) costs a
keyboard stop per group per element the way slot 2-3 already cost him 800 stray keystrokes over
400 junctions — a `<details>` element is itself a tab stop, so five sections is five NEW stops
added to every popup visit regardless of open/closed state, which is a data-entry-volume question
this seat cannot weigh well. **Mary** has no obvious stake here; this is entirely internal
convention, not a market comparison question, though the AutoCAD/Figma citations above are exactly
her kind of evidence if she wants to independently verify them.

No shipped file touched.

---

## 2026-09-16 — Tom's audacious rebuild: options, not objections

He rejected the input/result-mixing argument (correctly — everything is already one ungrouped
list, OBSERVED `js/looped-network.js:35150-35270` node popup, `:35908-35998` link popup, both
interleave typed and computed rows today) and built five groups himself: Description and state /
Dry properties / Water properties / Custom / Results and quick graph. He asked for counter-
proposals on the one open problem (Results falls to 2 rows on a reservoir/tank) and two standing
questions (disclosure vs. plain heading; order within group). Answered in full to the orchestrator;
recorded here for continuity.

**The row-count problem dissolves once the INSTRUMENT changes, and that is my headline finding.**
His "fewer than three rows under a heading is bad" rule is a real cost judgement, but the cost it is
pricing is a `<details>`/`<summary>` disclosure's: a caret that promises interactivity, and — OBSERVED,
`js/looped-network.js:16669`-family and my own 2026-09-15 wishlist item 28 — a genuine keyboard tab
stop, one per group per popup visit. **A plain, non-interactive heading (`<h4>` or a rule+label) is
not a tab stop and promises nothing**, so the "underfilled disclosure looks broken" complaint a
2-row group raises under `<details>` does not exist under a plain heading — there is nothing for the
reader to feel cheated by. Given his own standing ruling that nothing in this popup collapses by
default (`js/looped-network.js:36248`, and now confirmed narrowed to Settings specifically, not
Properties, by his own words: *"Settings is infinitely long and deep... Properties is not"*), a
`<details>` element that is ALWAYS open and NEVER meant to close buys exactly nothing today except
the caret glyph and the tab stop. **Recommend: all five groups render as plain headings, not
`<details>`, in the single-element Properties popup** (the already-shipped `multiSection()` at
`:36241`, used for the DIFFERENT multi-select edit box, is untouched by this — that box's per-type
sections over a variable-length selection are a different judgement and out of scope here). This is
also my answer to his Q2, and it is the thing that makes Q1 stop being a live problem rather than a
tradeoff.

**Order-within-group: found one real mismatch between Tom's own written list and the shipped code,
worth a named counter-proposal rather than a shrug.** OBSERVED `js/looped-network.js:36550/35752/
36660` (link popup): `closedField()` (Shut) renders BEFORE `tagField()` (Tag), which is Shut-then-
Tag; his own list order is `ID, Description, Tag, Shut, Enabled/active`, Tag-before-Shut. Proposed:
swap the two calls in `renderLinkFields()` so the shipped order matches his own sketch exactly — a
two-line, zero-string-cost change, the actual meaning of "grouped as it stands" at the row level and
not just the block level. Separately (OBSERVED `:35931-35998` vs. his list's `Length, Diameter,
Roughness, K`): code renders Diameter first via the pipe-type chooser's own adjacency
(`pipeTypeChooser` immediately after ID is Task 465's own ruling, already settled), Length last. Did
**not** propose moving Length ahead of Diameter — that would silently overturn a named, dated ruling
on the strength of an illustrative bullet list that was never claimed to be pixel-precise. Flagged
the tension and recommended keeping Diameter anchored to the type chooser.

**Named but did not resolve: ID and Description don't obviously exist as two separate rows today.**
`idField()` renders in the popup TITLE, outside `fields[]` entirely; the only free-text identity
field in the code is `tagField()` (Tag). His count table gives "Description and state" 5 rows on
every type, which only works if "Description" names a row nothing in the codebase currently builds.
Did not guess at this — it is a content question (does a Description field get built, or does
"Description" mean something already named differently) and named it rather than silently deciding
it. SPECULATION, worth someone confirming before a five-row group is built expecting a row that
does not exist.

**Phone: grouping helps at least as much as desktop, and the disclosure-vs-heading choice matters
MORE there, not less.** OBSERVED `Looped-Network.php:635`, `css/engcalcs.css:1543`
(`.lpn-propbox { min-width: min(17rem, 94vw) }`): the property popup is a narrow, draggable,
resizable floating box capped to viewport width on any screen, and its fields have always been a
single vertical column, one property per line (`js/looped-network.js` comment at the `multiRow`
site, quoting Tom 2026-09-08: *"One property per line, as every other popup on this page"*). A
plain heading costs one line of vertical space regardless of viewport — phone has more of that
dimension to spend than width, via scroll — so grouping is not fighting the phone the way a wide
table would; there is no second dimension being asked for. If anything the case for plain-over-
`<details>` strengthens on touch: a `<summary>` genuinely toggles on tap, and a thumb landing on one
while scrolling a small draggable box is a more plausible accident than a mouse click landing on a
menu row by mistake — an accidental collapse mid-scroll is a cost a plain heading cannot incur at
all. SPECULATION on the accidental-tap risk specifically (no measured incident), but the geometry
argument (OBSERVED numbers above) does not depend on it.

No shipped file touched.

---

## 2026-09-17 — Zoom: snapping, wheel increment, and the no-wheel/keyboard gap (Tom's four points)

Tom raised four things about `lpn_` zoom. Point 4 (fade labels past a zoom threshold) is Task 669,
already designed, and out of scope here. The other three, ranked by what a reader actually suffers.

### Ranked answer

**1st — the no-wheel/no-touch path is a real, total gap, the same shape as Task 674.**
OBSERVED: the ONLY non-gesture zoom control on this whole page is one button/menu row, "Zoom to
fit" (`js/looped-network.js:25343` in `mapMenuRows()`; `:26520-26527` the toolbar button;
`fn: zoomExtent`). It is an absolute RESET to the network's extent, not an increment — pressing it
twice does nothing the second time. There is no Zoom In row, no Zoom Out row, no keyboard binding.
OBSERVED: `js/looped-network.js:37430-37474` is the page's only two `keydown` listeners outside text
fields — Ctrl/Cmd+Z (undo) and the digit-keys-pick-a-tool binding (Task 595, epanet-js's own 1-9
scheme). Neither touches zoom, and I found no third handler anywhere in the file binding `+`, `-`,
`PageUp/Down`, or arrow keys to `zoomAbout`. OBSERVED: `zoomAbout()` (`:9917`) is called from exactly
two places — the wheel listener (`:26697-26700`) and the two-pointer pinch drag (`:27387-27393`).
That is the complete set of doors into changing scale by any amount other than "reset to fit."
**A person with a mouse that has no wheel, a trackpad the browser does not recognize as a pinch
surface, or a keyboard-only path through the page (assistive tech, or simply no pointing device)
can get to "fit" and can get to NOTHING ELSE — not zoomed in one notch further, not zoomed out from
wherever a drag left them.** That is not a taste question; it is the same class of defect as
Task 674 (a coordinate enterable only by dragging) — one gesture is the only door.
CITED: EPANET's own desktop UI, which this suite's own comments name as the reference vocabulary
(`CLAUDE.md`'s `lpn_` section), ships exactly the control this page is missing — two ordinary
toolbar buttons and two View-menu rows, "Zoom In" and "Zoom Out" (https://usepa.github.io/EPANET2.2/7_map.html,
fetched 2026-09-17: *"Select View >> Zoom In or click [icon] on the Map Toolbar"* / *"View >> Zoom
Out"*). EPANET documents no wheel and no keyboard shortcut for either — its answer to "no gesture"
is two ordinary buttons, nothing fancier. CITED: Figma, a comparable web canvas app, binds
Cmd/Ctrl+`+`/`-` to zoom in/out and Shift+1 to "zoom to fit" (https://help.figma.com/hc/en-us/articles/360041065034-Adjust-your-zoom-and-view-options,
fetched 2026-09-17) — this page already has the "zoom to fit" half of that pair and is missing the
increment half entirely.
**This is the one I would build first if only one could ship before the 16 September window** — no,
correction, we are past that date now (today is 2026-09-17) but it is still the one I would build
first of the three, because it is not a preference, it is an access path with zero doors for one
class of user, exactly the shape CLAUDE.md's own rule about `lpn_` says to treat seriously
("Design this page for a pointer; then make a phone survivable" does not say "or nothing at all
for no pointer"). Cheapest form: two toolbar buttons or two Map-menu rows calling `zoomAbout()`
with a fixed screen-centre point and the same 1.1/0.909 factor the wheel already uses — zero new
interaction pattern, reuses the one function every other zoom path already goes through.

**2nd — the wheel increment is on the small side of the comparison set, and Tom's instinct is
better supported than not, though it is not indefensible taste-wise.**
OBSERVED: `js/looped-network.js:26699` — `zoomAbout(e.clientX, e.clientY, e.deltaY < 0 ? 1.1 : 1/1.1)`.
That is a **10% change in scale per wheel notch**, continuous (no snapping — see below), clamped
between `minScale()`/`maxScale()` (`:9888-9899`). CITED: AutoCAD's `ZOOMFACTOR` defaults to 60 (a
60% change per notch), range 3-100, and multiple Autodesk/community sources recommend LOWERING it
to 15-20 for finer control on a modern high-resolution wheel
(https://help.autodesk.com/view/ACDLT/2024/ENU/?guid=GUID-6A77AD55-6035-42FF-8FB1-FB0D8EFE1278;
community reports at https://forums.autodesk.com/t5/autocad-forum/mouse-wheel-zoom-rates/td-p/9287210,
fetched 2026-09-17). CITED: QGIS's own default zoom factor is 200% per zoom-in click of the
Zoom tool (Settings > Options > Map Tools > Zooming), lower-bounded at 100% by the UI
(https://www.cadlinecommunity.co.uk/hc/en-us/articles/360013651537-QGIS-Changing-the-Zoom-Factor,
fetched 2026-09-17) — note this is QGIS's discrete zoom-TOOL click, and I could not find an
authoritative primary source pinning its separate mouse-WHEEL factor to a specific number in the
time I spent; flag this as the weaker half of the QGIS citation. **Our number, 10%, sits below every
sourced default in this set, including the CAD tool whose users complain the factory default (60%)
is too coarse and turn it down toward numbers closer to ours.** That is not proof 10% is wrong — a
map-and-drawing hybrid page reasonably wants finer control than a pure CAD canvas, and nobody has
filed a friction report about it (unlike Task 674, which came from an observed defect). But it is
evidence Tom's instinct is pointed the right direction rather than groundless: the comparison set
clusters between 20% and 200% per step, and this page is at 10%, alone below all of it. SPECULATION:
a factor in the 1.15-1.2 range (15-20% per notch) would land inside the "fine CAD control" zone
Autodesk's own community recommends without leaving the map-tool cluster far behind — I did not
build or test this, it is a plausible number, not a measured one.

**3rd, but only because it costs nothing new to answer — zoom-level snapping is the wrong idiom
for this specific page, and Tom's own "anti-idiomatic" worry is correct.**
This page draws slippy-map tiles (OBSERVED: OSM/Mapbox basemap layer, `js/lpn-terrain.js` /
`js/looped-network.js` basemap functions cited elsewhere in this repo's own CLAUDE.md `lpn_`
section) UNDER a vector drawing placed by hand at arbitrary scale — it is neither a pure slippy map
(which snaps because its TILES are baked at integer zoom levels and a non-integer zoom must
resample or blend) nor a pure CAD canvas (which never snaps because nothing behind the drawing is
raster). OBSERVED: `zoomAbout()`/`minScale()`/`maxScale()` (`:9888-9925`) carry no notion of a
discrete level at all — scale is a plain float, and the pinch handler (`:27387-27393`) sets it from
a continuous finger-distance ratio, not from a level index. **Snapping would cost the vector half of
this page something real (a hand-drawn node can no longer be placed to read cleanly at exactly the
zoom the person wants) to buy the raster half something it does not need** — our basemap tiles
already render at whatever fractional zoom the browser asks a slippy-tile CDN for; that resampling
is the tile provider's problem, already solved, and invisible to a user who has never used this page
as a pure tile viewer. SPECULATION, but low-risk: I did not find, and would not expect to find, any
report in this repository of blurry or mismatched tiles at a non-integer zoom, because that is
normal behavior for every web slippy map at every intermediate scroll position between clicks, not
a defect. His own phrasing — "even on a phone, though that might be anti-idiomatic" — reads to me as
him already half-answering himself correctly; I would not spend a build here. Ranked last because
it is a "don't build this" answer, not a gap.

### Where I did not look
I did not test in a real browser (no `dev/browser-pass` render this session) — every wheel-factor
and range number above is read from source, not measured on screen; a `dev/browser-pass` screenshot
would confirm the ranges feel right but is unlikely to change the code-level finding (no wheel path,
no keyboard path). I did not check `js/lpn-terrain.js` or the basemap-tile code path for whether it
ever independently discretizes zoom for a TILE REQUEST (a plausible, unrelated reason a raster
subsystem might quantize internally without exposing it to `zoomAbout()`) — that would not change
the finding above (the STATE the user controls is continuous either way) but I have not read that
file this session. I did not check `dev/browser-pass/` for any existing zoom-behavior test. I did
not survey mobile-specific double-tap-to-zoom conventions beyond noting `touch-action: none` is
already set (`:8362` comment) to suppress the browser's own double-tap — checked afterward whether this page offers its own double-tap zoom as a partial answer to
phone's lack of a wheel: OBSERVED, it does not, and could not without a collision — `svg`'s
`dblclick` listener (`:26969`) is already spoken for, bending a pipe or deleting a bend
(comment at `:8358`), so a double-tap-to-zoom convention would need to fight an existing gesture
on the exact same element, not add one for free.

No shipped file touched.

---

## 2026-09-17 — Two direct questions: the lock-dialog button order, and the shape of a zoom control

Per the standing rule written today ("re-read the code before ranking anything from an earlier
sitting"), everything below is read fresh from `feat/lock-initials-later`
(`/home/haws/webdev/worktrees/feat-lock-initials-later/engcalcs`, checked 2026-09-17) and from
`master`'s own `js/looped-network.js` / `Looped-Network.php` for the map-corner survey. Nothing
here is carried forward unchecked from an earlier entry, though wishlist item 32 (zoom in/out
gap) is the same finding, re-verified rather than assumed.

### Question 1 — the four-button lock dialog

OBSERVED (`js/looped-network.js:23072-23095` in the worktree, `presentOpenChoice()`): the shipped
dialog is generic `openDialog()` machinery — every button is a plain `<button>`, identical style,
`marginLeft: 6px` and nothing else (`:25861-25868`); there is no CSS class distinguishing one
button from another anywhere in `css/engcalcs.css` (grepped for `lpn_dialog`/`lpn-dialog`, found
only the backdrop/body/max-height rules at `:1326-1358`). **The only asymmetry the code already
gives one button over the others is keyboard focus**: `openDialog()` calls `.focus()` on
`bar.querySelector('button')` — literally the FIRST button in the array (`:25877-25878`). Whichever
label is listed first is what a bare Enter-press, or a fast double-click before the eyes have
read the text, activates.

**A live sibling in this same file is worth reading before ranking anything, because it is this
codebase's own answer to the identical genre of question.** OBSERVED (`:25822-25846`,
`closeTab()`'s Save/Discard/Cancel dialog — Apple's own "Do you want to save changes?" shape):
order is **Save (safe, default-focused) → Close without saving (destructive) → Cancel (safe)**.
Two things to take from it: (1) this codebase already puts the safe, wanted-most-often action
first and gives it the default focus, which both of Tom's two lock-dialog orders already do (Ask
first in both); (2) it puts its ONE destructive option immediately next to Cancel, which is
exactly the adjacency that every external guideline below warns against — a real, live
counter-example inside this file, not a hypothetical. I did not touch it and am not asked to; it
is a 3-button dialog with no second safe option to buffer with, so it had nowhere else to put
Discard. The 4-button lock dialog does not have that excuse — it has TWO safe non-Ask options
(Open read-only, Cancel), which is room the Close-tab dialog never had.

**CITED** (Apple, Human Interface Guidelines, Alerts —
developer.apple.com/design/human-interface-guidelines/alerts, and the buttons page under
Menus and actions, fetched 2026-09-17): *"Don't assign the primary role to a button that performs
a destructive action, even if that action is the most likely choice,"* and Apple's own worked
example for "Do you want to save changes?" is **Don't Save / Cancel / Save** — the destructive
option is neither the default (rightmost, blue) nor adjacent to nothing; Apple's guidance
elsewhere on the same family of dialogs is to add visible SPACE around a destructive button so it
cannot be reached by the same rote sequence of clicks or tabs that reaches the safe ones, and to
mark it with the system's own destructive (red) styling so it reads as different in KIND, not
just in position.

**CITED** (Nielsen Norman Group, "Confirmation Dialogs Can Prevent User Errors,"
nngroup.com/articles/confirmation-dialog, fetched 2026-09-17): confirmation dialogs work when they
are rare and specific; used too often, or worded generically, they train a reader to click through
without reading — "cry wolf too many times… the confirmation dialog will lose its power." Read
studies cited there put the miss rate on unread confirmations above half. **This argues against a
second, extra "are you sure you want to break the lock?" confirmation step layered on top of the
dialog that is already open** — the three-age readout (`lockReadoutLines()`,
`:23025-23057`) already states the consequence in specific, non-generic words before any button is
reachable; a second modal on top of it adds friction without adding information, which is exactly
the shape NN/g's own research says teaches a reader to stop reading rather than to read more
carefully.

**Is `.ec-consent-btn`'s "never restyle one to stand out" rule the same case? No, and the reason is
what each dialog is FOR.** The consent banner styles Accept and Reject identically because the two
answers are equally legitimate expressions of one visitor's own preference — restyling either
would be steering someone toward the answer that serves this suite rather than them, which is the
dark pattern the rule exists to forbid. **The lock dialog's four options are not four equally
weighted answers to a preference question; they carry objectively different, stated risk** — three
change nothing recoverable and one can force a colleague's file into an unmergeable state. Marking
that difference is not persuasion toward an answer this suite wants; it is honest disclosure of a
fact already written out in the paragraph above the buttons, the same job the suite's own verdict
glyph already does elsewhere (CLAUDE.md's "Verdict / check-string convention": a leading `✓`/`⚠`
glyph, decorative, RTL-safe, no translated marker word, used precisely so a reader can tell a safe
result from a caution one before reading the sentence). Extending that existing, already-approved
convention to one button label is a smaller and more consistent move than either leaving all four
buttons identical (which every external source above treats as the mistake, not the neutral
choice) or inventing a new red-button CSS component for one dialog.

**The frightening option being sometimes correct is the argument for keeping it fully visible and
legibly labelled, not for hiding or burying it** — nothing recommended here removes it from the
row, shrinks it, or requires an extra click to reach. The only things changed are (a) which
position it sits in relative to the two safe non-Ask options, (b) a small amount of extra spacing
before it, and (c) a leading `⚠`. A reader who has decided their colleague has gone home for the
weekend can still read all four labels in the same glance and press the one they mean; what the
change defends against is a Tab-Tab-Enter or a startled double-click landing there BY ACCIDENT,
which is a different harm than a deliberate, informed choice.

**Recommendation — a third order, not either of Tom's two:**

> **Ask · Open read-only · Cancel** [gap] **⚠ Break lock**

Reasoning for each move: Ask stays first, unchanged from both of Tom's orders and matching the
codebase's own standing default-focus convention (Save/Ask, whichever is safest, always leads).
Open read-only moves next to Ask because both are "look, don't touch" answers and reads as a
natural pair to someone scanning left to right. Cancel moves to third, ahead of Break lock, so a
reader tabbing forward from the default focus meets only safe options before ever reaching the
destructive one — this is the opposite of the Close-tab dialog's own adjacency and is possible
here specifically because this dialog has two safe non-Ask buttons to spend on the buffer, which
the 3-button sibling did not. Break lock sits last, set apart by a visible gap (CSS: extra
`margin-left`, no other change) and its label carries a leading `⚠` reusing the suite's own
existing glyph convention (`pc.lpn_lock_break` becomes `⚠ ' + (pc.lpn_lock_break || 'Break lock')`,
or the glyph baked into the English string itself the way a verdict string already carries it) —
zero new translated words, one glyph.

**What I would NOT do:** repaint Break lock as a solid red/coloured button. This suite has no
existing coloured-button component anywhere I found (`grep` for a `.lpn-*-danger`/`.btn-danger`-
style class in `css/engcalcs.css` turned up nothing), and building one costs a new visual idiom for
a single dialog rather than reusing the ✓/⚠ language the reader already meets in results tables
and status readouts elsewhere on this exact page. A colour would also do the SAME job the glyph
does, just with a bespoke component instead of a five-minute reuse — no reason to pay for both.

No shipped file touched (I read the worktree; I did not edit it, per the brief).

### Question 2 — the shape and home of an on-map zoom control

**The map's corners are NOT free, and I was wrong to assume otherwise before checking — worth
recording the correction rather than silently fixing it, since the same mistake is exactly the
kind the 2026-09-17 "re-read before ranking" rule was written to catch.** OBSERVED
(`Looped-Network.php:264-322`, `#lpn_map_overlay_tl`), checked 2026-09-17: top-left already carries
a live, growing flex column — the mode hint (which itself wraps to two lines in several
languages, by its own comment), the select-area instruction bubble, the solver's standing
diagnostic with its own grievance button, and the EPANET engine-wait banner, PLUS a separate
absolutely-positioned one-shot notice box (`#lpn_map_notice`, `:334`) that deliberately COVERS this
same corner when a transient message fires. This is not a quiet corner; it is dynamic,
multi-line, and already the seam this suite's own comments say a wrongly-placed second thing
already pushed "an inch down the map" once (`:268-271`, the fix Tom ordered in 2026-08-27).
Bottom-left (`#lpn_map_footer`, `:416-474`) is the busiest of the four by cell count — seven
widgets today (satellite teaser, scenario button, status readout, coordinates, CRS name, scale
bar, one-tap grievance link) and already wraps on a narrow window by its own comment. Bottom-right
(`#lpn_basemap_credit`, `:498`) is the one corner that CANNOT move or share casually — required
OSM/Mapbox attribution, non-dismissible — and is also the DEFAULT parking spot for the colour
legend (`colorLegendPosition: … 'bottom-right'`, `:4924`), which already has to dodge the credit
via `placeLegends()`/`overlayOccupants()` (`:29116-29135`). **Top-right is the calmest of the four**
— OBSERVED, its only default occupant is the labels legend (`legendPosition: … 'top-right'`,
`:4877`), a single box that is frequently set to Off by design (Tom, 2026-08-25: *"the legend is of
less value now"*) and is not growing or multi-line the way the other three corners' content is.

**CITED** (Mapbox, `Map#addControl` API reference, docs.mapbox.com/mapbox-gl-js/api/map, fetched
2026-09-17): the default position for any control, including `NavigationControl` (the vendor's own
+/− zoom stack), when no position is given, is **`'top-right'`**. This is the one mapping vendor
already integrated on this page (satellite tiles, terrain), so it is not an arbitrary citation —
it is the convention of the library whose OWN tiles this page already draws. CITED (Leaflet's own
`zoomControl` option defaults to `'topleft'`, per Leaflet's documented API) as the other half of a
genuinely split convention in this space — OpenLayers and Leaflet both default top-left,
Mapbox GL defaults top-right, and Google Maps' own consumer product stacks its zoom control
directly above its attribution strip at bottom-right. **There is no single universal answer across
the industry; the deciding fact here is which corner is actually free on THIS page, and that is
top-right, which happens to also match the one vendor convention this suite already inherited.**

**Recommendation: a small vertical two-button stack, `+` over `−`, fixed at top-right, styled as
one more chip in the same visual language every other map-corner control already uses** — the
`rgba(255,255,255,.85)` translucent background, thin border, the same font-size class as the
legends and the footer readouts (`css/engcalcs.css`'s existing chip rules, not a new component).
No third button (no on-stack "reset to fit" — that lives on the toolbar per Tom's own settled
half of this task, and a third instrument for the same function on the same page would be the
exact redundancy the four-bar brief exists to catch). Not draggable, not resizable — every zoom
control I found in every cited product is fixed, and this page's own draggable/resizable
convention (wishlist item 23) is reserved for STANDING PANELS a reader leaves open, not a
two-button chip pressed and released. **Register it as a new occupant in the existing
`overlayOccupants()` function** (`:29116-29131`) — a four-line addition matching the pattern
already there for `#lpn_basemap_credit` — so a labels legend a user has moved to top-right dodges
around the new chip exactly as legends already dodge the mode-hint column and the footer strip.
This is not new infrastructure; it is one more line in a dodge system that already exists for
this exact purpose.

**Is this a fifth line of chrome, on top of the four Tom named?** No, and the distinction is the
same one I drew on 2026-09-13 about panel drag handles: the four-bar diagnosis is about
ALWAYS-VISIBLE, FIRST-GLANCE surfaces a reader's eye has to find before they have done anything —
suite chrome, menus, toolbar, tab strip. A map-corner zoom chip is discovered by someone who has
already opened the map and is already looking at it to navigate it, the same category as the
scale bar, the coordinate readout and the two legends already living there without complaint —
it adds one more chip to an existing population of roughly a dozen, not a new competitor for the
first-glance budget the four bars already spend. The real cost is smaller and different: corner
crowding, which the survey above says is genuine (every corner already has content) but
manageable at top-right specifically, and mitigated by reusing the existing visual idiom rather
than inventing a new one.

**Phone: hide it below the existing 640px breakpoint, and the reason is a ruling Tom already
made, not a new one.** Tom, 2026-08-22, cited in my own 2026-09-10 entry: *"on a phone, zoom in is
the answer. You can't see through your finger… A finger is not a mouse!"* — pinch-to-zoom is
already the phone's native, always-available answer to "how do I change scale," which is exactly
why the whole justification for an on-map +/- chip (no wheel, no keyboard, no pinch surface) does
not apply on a touchscreen. Hiding it at the breakpoint that already collapses the toolbar's
non-transport groups (CLAUDE.md, `css/engcalcs.css` `max-width: 640px` block) also sidesteps the
one real collision I found: `legendPosition` defaults to `'top-left'` on a small screen
(`:4877`/`:4924`, `smallScreen()` branch), not top-right — so the corner this control would want on
a phone is a different corner than on desktop, and the cheapest correct answer is to not need one
there at all.

**Is this worth building at all, given the toolbar half of Tom's own design (Zoom to Fit /
Zoom Window double duty) is already settled?** Yes, and it is not redundant with it: the toolbar
pair gives a RESET (fit) and a DRAG-A-RECTANGLE zoom-in (Window) — both still gestures, and neither
gives a plain, one-click zoom OUT from wherever the reader already is. The on-map chip is the only
one of the three instruments that answers "zoom out one step, right now, with one click, no drag."
Rank it below the toolbar half (already decided) and roughly level with wishlist item 32's
Map-menu Zoom In/Out rows — the menu rows are the more keyboard/screen-reader-reachable route
(an ordinary focusable menu item, not a bespoke SVG button needing its own accessible markup)
and cost nothing in map-corner space; the on-map chip is the more DISCOVERABLE route for the
ordinary pointer user who will never open the Map menu looking for it. Building both is not
double work — the menu rows and the on-map chip and the existing wheel/pinch handlers all call the
same `zoomAbout()` function, so it is a third and fourth door onto a function that already has two.

### The cheaper question: is the conventional keyboard binding worth adding, and what has to be
true of the drawing surface

**Yes, worth adding, and cheaply — but bind the BARE `+`/`-` keys, not `Ctrl`/`Cmd` + `+`/`-`.**
OBSERVED (`js/looped-network.js:37430-37474`), checked 2026-09-17: this page's only two `keydown`
listeners outside a text field are both on `document`, unscoped to any focused element — Ctrl/Cmd+Z
for undo and a bare-digit-key tool picker (Task 595). **Both are guarded by the same function,
`isTextEntry(e.target)`** (`:37469-37474`, checking `input`/`textarea`/`select`/
`contentEditable`), which is the answer to "what has to be true of the drawing surface for a key
press to reach it at all": nothing about focus — the listener is global and does not need the
canvas to hold focus — but the handler MUST check that the reader is not currently typing into a
field, or a bare `-` would zoom the map out every time somebody typed a negative elevation, and a
bare `+` every time somebody typed into a field that happens to accept one. This guard already
exists in this file for exactly this reason and a zoom binding should reuse it rather than write a
second copy.

**CITED** (Figma, "Adjust your zoom and view options," help.figma.com, fetched 2026-09-17): Figma
binds `Cmd/Ctrl` + `+`/`-` to zoom, which means it deliberately overrides the browser's OWN
reserved page-zoom shortcut inside its canvas. **That is a bigger claim on the keyboard than this
page has made anywhere else** — Ctrl+Z and the digit keys are not shortcuts a browser reserves for
itself, so intercepting `Ctrl`/`Cmd` + `+`/`-` would be a new kind of commitment (every browser
binds that combination to its own text/page zoom, and a user who has learned that expectation
gets a different, undocumented behaviour the moment focus is on this page). Recommend the bare
keys instead — `+` (and `=`, since `+` is the shifted form of `=` on a US layout and QGIS-style
tools bind both) and `-`, no modifier — which is closer to what a CAD-style tool (not a
browser-embedded design tool like Figma) does, avoids the browser-reserved collision entirely, and
matches the SHAPE of the existing digit-key binding (bare key, guarded by `isTextEntry`) rather
than inventing a new pattern.

### Where I did not look
I did not render either dialog or the map corners in a real browser this session — every finding
above is read from source (`js/looped-network.js`, `Looped-Network.php`, `css/engcalcs.css`), not
measured on screen. I did not check whether `overlayOccupants()`'s four-line addition is
mechanically trivial beyond reading the function once; I did not attempt the edit. I did not check
Google Maps' or Bing Maps' own source for their zoom-control default position — both citations
above rest on the public-facing product behaviour and Mapbox's own documented default, not on
reading either company's source.

No shipped file touched.

---

## 2026-09-18 — Two direct questions: the File menu order/Revert, and step 2 of the georeference wizard

### Question 1 — File menu order, Import submenu, Revert

OBSERVED (`js/looped-network.js:26344-26512`, `master`, checked 2026-09-18): the shipped File menu
today reads New project…, Open…, Open example…, Open xy file on map…, Import surveyed points…,
Import EPANET file…, Export EPANET file…, Import libraries…, [separator], Save, Save as…, Save
all, Revert, [separator], Close, then Recent files at the very bottom. Import EPANET and Export
EPANET are adjacent ON PURPOSE, and recently — a comment at `:26429-26438` records Tom finding this
exact problem on 2026-09-17 at an EWB demonstration: *"I couldn't find Export EPANET file. Let's
move Import EPANET file to just above it."* That is the load-bearing fact for the ordering
question below.

**Is his proposed order (New, Open, Import, Save, Save As, Save all, Convert…, Export) "the
convention"? Partly, and the part that matters most argues against exactly one piece of it.**
CITED (GIMP's own File menu, docs.gimp.org, fetched 2026-09-18 — the closest real analogue to this
page's shape, a native-format app that also has one distinct FOREIGN format it must explicitly
Import/Export rather than silently Open/Save): the order is **Save, Save As, Save a Copy, Revert,
[separator], Export…, Export As…, Overwrite…** — Import has no separate row at all (GIMP folds
foreign-format reading into Open's own file picker), but where GIMP does have a distinct
non-native-format doorway (Export), it sits with Revert, AFTER the whole Save family, not before
it. CITED (Blender's File menu, from its own documented UI, general knowledge rather than a fetched
page this session — flagged as the weaker half of this citation): New, Open, Open Recent, Revert,
[separator], Save, Save As, Save Copy, [separator], **Import ▸, Export ▸** as sibling submenus,
also placed with the Save family, not between Open and Save. **Neither of the two closest real
precedents puts Import between Open and Save the way Tom proposes** — both put Import and Export
together, near Revert, after the Save family. That is a real disagreement with his instinct, not
just a stylistic quibble, and I would flag it rather than silently agree.

**But the more important fact is this suite's own, one day old.** Whatever abstract convention is
followed, Tom's own dated finding is that EXPORT GOT LOST when it was not adjacent to IMPORT
(2026-09-17 quote above). **His new proposal — Import between Open and Save, Export at the very
end after Save all and two future Convert rows — separates them again, by roughly eight rows.**
That risks reproducing the exact failure he ordered fixed one day earlier. This is the one place I
would push back hard regardless of which abstract convention wins: **keep Import and Export
adjacent, wherever that pair sits.**

**Is a three-item Import submenu (EPANET, libraries, surveyed points) right at this count?**
Yes, and it is a different shape from the submenu this same menu already tried and reverted.
OBSERVED (`:26380-26382`, Task 264 comment): a "New project" fly-out was undone because its four
rows were "the cross of two questions" that a single box answers better — that is a submenu that
tried to hide a DECISION TREE. Import EPANET / Import libraries / Import surveyed points are not a
decision tree; they are three parallel nouns (three foreign formats), which is exactly the shape
Blender's own Import ▸ / Export ▸ submenus hold (CITED above, weaker citation). A submenu is the
right container for THIS list. **Do not put Export inside it** — Export is not an import, and
folding it in would recreate the very separation-from-Import problem stated above by another route
(a reader scanning for "Export" would now have to open "Import ▸" to realize Export is not there).
Keep Export EPANET as its own row directly beside the Import submenu's trigger row, so the two are
still adjacent by eye even though one is now a fly-out.

**Recommended shape**, reconciling both findings — not a redesign, a reordering of rows already
built: New project…, Open…, Open example…, [separator], Save, Save as…, Save all, [Convert
coordinates as…, Convert units as… — see below], [separator], **Import ▸** (EPANET file,
libraries, surveyed points), Export EPANET file…, [separator], Revert, Close. This keeps Import and
Export adjacent (his own 2026-09-17 fix), matches GIMP's placement of the foreign-format pair
after the Save family rather than before it, and only differs from his literal proposal in where
the whole Import/Export block sits relative to Save. **If he still prefers the block up near Open**
that is a coherent, different mental model (group by ACT: acquire vs. persist), not a wrong one —
the one part of his order I would not accept without discussion is separating Import from Export.

**Is he right that Revert is ill-considered?** Checked what it actually does before answering
(rule: never take the diagnosis on faith). OBSERVED (`:24255-24280`, `revertCurrent()`): it
requires `entry && handle` — a live File System Access handle to a linked file on disk — and is
menu-disabled unless `linked && entry && entry.dirty` (`:26508`). **His first case (an unsaved
project reverting "to blank") cannot happen: the row is already refused before he ever gets there,
because an unsaved project has no handle to revert to.** His premise for removing it on that
ground does not describe the shipped behavior.

**His second case (a saved, dirty project) is directionally right but understates what the command
already does.** `revertCurrent()` re-reads the SAME file from disk, replaces the document,
clears undo, clears the dirty flag, re-stamps the file handle and clears the "changed elsewhere"
flag — an outcome close to close-without-saving-then-reopen, yes. But it is not a redundant
synonym for that pair of commands: OBSERVED, two OTHER flows in this file already name Revert BY
NAME as the sanctioned path and would need rewriting if it went away — the "somebody else has
saved to this file" warning (`:23781`: *"Use File, Save as to keep your changes in a file of your
own, or File, Revert to throw yours away and load theirs"*) and the "that file is already open
here" collision message (`:24489`: *"Use File, Revert if you want the version on disk instead"*).
The second of those is the sharper point: **while the file is open in this tab, using Open on the
same file does NOT behave like a fresh reopen — it detects the collision and defers you back to
Revert** (`:24476-24489`). So "close then reopen" is not actually a free substitute available
today without an extra step (closing the tab first); Revert is the one-step path to the exact
scenario the app is already built to expect people to reach for.

CITED (Apple, macOS document architecture — flaviocopes.com/macos-revert-file-version and
osxdaily.com/2012/10/04/revert-file-last-saved-version-mac-os-x, both fetched 2026-09-18): **every
native macOS document app ships `File > Revert To > Last Saved` as a system-provided command** —
this is not a bespoke feature somebody invented, it is close to the single most standard "throw
away my unsaved edits" convention in desktop software, and GIMP's own placement above (Revert
directly beside Save/Save As/Save a Copy) is the same idea in a cross-platform app. **Revert is not
ill-considered — recommend keeping it**, correcting only the premise about the unsaved case (moot,
already refused) and noting the saved case is a genuine, already-load-bearing shortcut rather than
a redundant synonym.

**Where do "Convert coordinates as…" and "Convert units as…" belong?** OBSERVED
(`:11908-11924`, worktree `feat-xy-world-map`, checked 2026-09-18): **"Convert coordinates as…" is
not a new feature to design — it is `georefStart()`, the OLDER of two georeference wizards, and the
comment at `:11922-11924` says so directly: *"georefStart(), the wizard beside this one, is the
opposite and rewrites every coordinate -- which is why that one is now the exception path reached
from File, Convert coordinates as."*** That sentence is Tom's own plan, already written into the
source, one day before he asked me the question. It confirms his placement logic: this command
takes the CURRENT project and produces a rewritten one, the same family as Save As rather than
Open/Import (which bring in something new) or Export (which hands a copy to someone else). His
instinct to group it with the Save-as family, ahead of Export, is right and already anchored in
code comments, not just in his message. "Convert units as…" (future, unbuilt) is the same shape by
extension — a transform that produces a new project state — and belongs beside it for the same
reason.

### Where I did not look
I did not fetch a live Blender documentation page this session (general knowledge, flagged above as
the weaker of the two File-menu citations). I did not check Adobe Illustrator's current menu from a
fetched source — my Illustrator recollection agreed with the GIMP/Blender pattern (Revert and
Place/Export both live near the end, not between Open and Save) but I dropped it from the final
citation list rather than assert an unfetched specific. I did not render either menu in a browser
this session; the row order and the Revert `disabled` logic are read from source, not screenshotted.

### Question 2 — the georeference wizard's step 2

**Two different step-2 wizards exist in this file, and Tom's complaint is almost certainly about
the OLDER one, not the one the brief pointed me at.** OBSERVED (`feat/xy-world-map` worktree,
checked 2026-09-18): `georefStart()`/`GEOREF_STEP_ATTACHED` (`:11563` on, hint at `:10939`: *"drag
the model to move it, drag a corner to resize it, drag the round handle... to rotate it"*) is the
OLDER wizard for placing a brand-new xy file on the map for the first time, and its own comment
block admits it literally does what Tom describes: *"the DRAWING is fixed -- it is the frame -- so
a drag would have to move the map"* (`:11906-11908`) is written about the OTHER, newer wizard by
contrast — meaning the older one's drag genuinely does act on the model. **`mapgeo` /
`MAPGEO_STEP_FINE` (`:11944` on) is a SEPARATE, newer system, dated the same day as Tom's own
question (comment header `"THE CUSTOM GEOREFERENCE WIZARD (Tom, 2026-09-18)"`, `:11913`), built
from his own written spec quoted verbatim in the source: *"(2) We show a drag, scale rotate
rectangle/square that controls THE WORLD MAP, NOT THEIR PROJECT."*** The brief's description of
step 2 ("drag the body to slide the map, a corner to resize it, the round handle to turn it") is
`mapgeo`'s own hint text near word for word (`:12161`), so this is almost certainly the feature he
tested.

**Is the affordance reading backwards, or does the control actually do the wrong thing? Checked,
and it is the READING, not the behavior — which is also what Tom's own sentence already says.**
Traced the math: `mapgeoTranslated`/`mapgeoScaled`/`mapgeoTurned` (`:11969-11988`) only ever write
`project.georef` (the transform), never `doc.nodes`; `mapgeoDrawFrame()`'s rectangle is captured
ONCE in latitude/longitude (`mapgeoCaptureRect()`, `:12163-12175`, called "nailed to the ground,"
comment at `:12150-12152`) and re-derived every frame by converting those FIXED lon/lat corners
back through the CURRENT (changing) transform — so as you drag, the rectangle's real-world position
never moves and its on-screen position follows the ground; `paintBasemapTiles()`
(`:9508-9576`) recomputes which tiles to fetch and where to place them from the SAME live
transform on every call, so the basemap genuinely repaints under the still drawing. The DRAWING
itself (`doc.nodes`) is rendered through no georef path at all and is provably untouched
(comment at `:11890-11891`: *"THE PROJECT DOES NOT MOVE, AND THAT IS THE WHOLE FEATURE"*). **So the
control already does what Tom wants it to do — his own complaint even says so in his own words:
"it has a weakness of APPEARING to apply to the project when it needs to apply to the map," not
"it applies to the project."** This is his diagnosis stated correctly by himself; I am only
confirming it against the code rather than taking it on faith, per the standing "verify before
ranking" rule.

**Why it reads backward anyway, which is squarely this seat's question.** The rectangle's REST
STATE is drawn exactly coincident with the drawing's own bounding box (`mapgeoExtent()` — the
DRAWING's extent, `:12163-12164` — captured as the rectangle's ground footprint at the moment step
2 opens). Its stroke, corner handles and round rotate handle (`:12191-12220`) are the identical
visual grammar every direct-manipulation tool uses for "select and transform THIS shape" — Adobe's
own Free Transform box, PowerPoint/Keynote's object resize handles, Figma's selection bounding box
(CITED: general, unfetched knowledge of a construct near-universal in graphics software; not
sourced to one page this session, flagged as weaker). A box that starts life drawn exactly on top
of the thing a reader already thinks of as "mine" borrows a convention that means "grab this
object" everywhere else it appears, regardless of what it is mathematically anchored to underneath.
That is a first-glance/rest-state problem, not a during-the-gesture one — Gestalt "common fate"
(elements that move together read as one thing) would actually start CORRECTING the misreading
the moment a drag begins, since the rectangle visibly separates from the still drawing; the
vulnerable moment is BEFORE any drag, when the two are indistinguishable.

**Recommend fixing the affordance of the existing rectangle rather than building his slider, and
say why the calculus changed once the code read confirmed the behavior is already correct.** Four
cheap, additive changes, ranked:
1. **Draw the rectangle visibly larger than the drawing's own bounds at rest** (pad
   `mapgeoExtent()`'s box by roughly 15-20% before first draw) — the single cheapest fix, because a
   frame that visibly extends past its contents reads as a viewport/window rather than a selection
   of the content it contains. One number, no new geometry.
2. **Swap the "shape transform" idiom for a distinguishable one** — corner brackets (viewfinder-
   style, open corners) rather than solid squares, and a stroke colour not already used for a
   selected network element on this page, so it cannot be read as this page's OWN selection
   highlight repurposed.
3. **A persistent label ON the frame** ("World map" or similar), not only in the dismissible
   status-bar hint text — this suite's own evidence elsewhere argues for this: the Hide-titles
   notice went from 4 s to 120 s and MJH still never saw it (wishlist item 21's citation), so a
   transient toast is the wrong instrument for a standing fact about what a control is.
4. Lower priority: a distinct cursor on the handles.

**Do not lead with the slider.** I considered it seriously (and would have recommended a hybrid —
keep direct-drag for Move, replace Scale/Rotate with a bounded slider and dial — before finding
`paintBasemapTiles()` and confirming the transform-only write). Once the underlying behavior is
confirmed correct, the case for discarding direct manipulation weakens a lot: the slider's real
virtue is that it CANNOT be misread (there is no object drawn on the drawing at all), which is the
strongest possible fix, but it costs the one thing direct manipulation gives for free here — live,
eyes-on alignment of the drawing against real streets and imagery in the basemap while dragging,
which a person fine-tuning a placement wants. A slider still shows that live feedback (the
rectangle/drawing preview updates as it moves), so the visual feedback loss is smaller than it
first appears, but it is still a bigger rebuild for a problem four cheap changes to the existing
control can likely solve. **If the restyled rectangle is tried with a real person and still reads
backward, the slider is the right fallback — his proposed range (1 in the middle, a band narrowed
toward 0.75-1.5) is sound and matches the "Pick it up again" escape hatch he named**: OBSERVED,
that escape hatch already exists and is not speculative — `mapgeoAdjust('scale')` /
`mapgeoAdjust('move')` (`:12085-12112`, wired as Map > World map > "Move" / "Scale by picking",
`:12061-12070`) reopens step 2 on the transform already on file, so a bounded or even wrong first
attempt is always correctable without starting over. That is a legitimate reason to keep any
future range narrow, independent of which affordance ships.

**One thing I could not verify and flag rather than assume:** whether `paintBasemapTiles()`'s tile
refetch during a live drag is visually smooth (already-loaded tiles repositioned instantly, new
ones filled in async — the standard slippy-map pattern) or whether there is a perceptible lag/jump
per frame that would ALSO make the map look inert while only the rectangle appears to move,
reinforcing the wrong reading through actual behavior rather than pure affordance. I read the
function that decides WHICH tiles and WHERE, not the paint/DOM-update path that decides HOW FAST
the visible image catches up, and did not render this in a real browser. If a live pass shows a
perceptible lag, that finding would raise this from a pure affordance question back toward "what
the control does," and is worth a `dev/browser-pass` check by whoever builds the fix.

### Where I did not look
I did not open `dev/browser-pass` this session for either question — every finding above is a
source read, not a screenshot or a measured render. I did not verify the older `georefStart()`
wizard is in fact what Tom tested versus `mapgeo` — that is an inference from the brief's wording
matching `mapgeo`'s hint text and from the comment explicitly naming `georefStart()` as the
"exception path," not a transcript quote confirming which one he opened. I did not check whether a
selection-highlight colour used elsewhere on this page collides with the current `#05a` stroke
used for the frame (`:12200` etc.) — recommendation 2 above assumes it might and should be checked
before building, not asserted as already true.

No shipped file touched; the worktree was read only, per the brief.
## 2026-09-18 — Escape and non-modal boxes; and a second opinion on remembered initials

Checked master at `fb9bdc24` and branch `feat/lock-initials-later` at `37f05c7e`, both 2026-09-18.

### Question 1 — Escape closing Properties/Settings when they are not in focus

**What is actually shipped, and why Tom's complaint is correct as stated.** OBSERVED
`js/looped-network.js:25258-25305` (checked 2026-09-18): one `document`-level `keydown` listener,
not scoped to focus at all, runs `closeMenu(); closeViewPopovers(); closePopup(); closeSettingsBox();
closeLibraryBox();` on every Escape press anywhere on the page, THEN falls through to "leave the
armed tool" and "clear the selection" if nothing was open. So today a Properties or Settings box
open in the corner of the screen, that the reader has not touched in the current gesture, is closed
by an Escape meant for something else entirely — exactly the shape of his complaint. This is a
FOCUS bug, not a "should Escape ever close these" bug: the handler doesn't ask `document.activeElement`
anything.

**The real close routes are ordinary buttons, not Escape-only.** OBSERVED `Looped-Network.php:664`
(`#lpn_popup`, the Properties box), `:682` (`<button type="button" id="lpn_popup_close" ... aria-label="Close">×</button>`),
`:743` (`#lpn_setbox_close`, same shape for Settings), `:997` (`#lpn_libbox_close`, Libraries). All
three are real `<button>` elements with `aria-label`/`title` = "Close" (`lpn_close`), so they are
in the normal Tab order and fire on Enter or Space like any button. **A keyboard-only visitor with
no pointer at all is NOT stranded if Escape stops closing these boxes** — Tab to the × and press
Enter still works, it is just more keystrokes than one Escape. That directly answers the brief's
accessibility question: Escape is not the only keyboard route here, unlike the zoom control I found
had no keyboard route at all (Task 682, journal 2026-09-17) — this is a different, milder case.

**Convention.** CITED (Sarah Higley, "Escaping 101," sarahmhigley.com, fetched 2026-09-18): real
platforms disagree on Escape's exact scope and the article's own conclusion is that there is no
universal rule — but the piece's organizing distinction is FOCUS: "combobox menus and tooltips
never take focus, so no active focus handling needs to occur when they are dismissed," while a
component that DOES take focus (a dialog, a slide-pane, certain menus) should hand focus back to
whoever opened it when Escape closes it. That is a convention that Escape is legitimate wherever
the thing being dismissed currently HOLDS the interaction — never that it reaches into a panel
sitting unfocused in the background. CITED (WAI-ARIA Authoring Practices Guide, w3.org, general
knowledge of the disclosure/dialog patterns, cross-checked via search 2026-09-18): Escape is
documented per-widget, on the widget that has focus, not as a page-wide "close everything open" key.
SPECULATION, from ordinary use of desktop tools rather than a citation I can point at: docked
panels in image/CAD editors (a Photoshop-style Layers palette, an Illustrator-style Properties
panel) are not closed by Escape at all — Escape in those tools cancels the current operation or
deselects, and a panel is closed by its own control. That is the same shape Tom is naming with
"non-hog boxes," and it lines up with his Vision 1 rather than contradicting it. I could not verify
this against a written spec in the time budgeted; treat it as informed guesswork, not a citation.

**Which rule I would ship.** Not his blunt version and not a no-op — a **focus-scoped** version:
Escape closes Properties/Settings/Libraries only when the keypress lands while focus is *inside*
that box (`document.activeElement` under `#lpn_popup` / `#lpn_setbox` / `#lpn_libbox`); an Escape
pressed anywhere else on the page — the canvas, the toolbar, a field, empty space — leaves an
unfocused box exactly where it was and falls through to the tool/selection behavior it already has.
This is the smaller change the brief asked me to weigh against the blunt one, and I think it is
also the *better* one on the merits, not merely the cheaper one: it keeps a genuine keyboard exit
for the one visitor who tabbed INTO the box and wants out without walking back to the × — a real
person, not a hypothetical, since the box's own fields are all reachable by Tab and a reader
already inside a Settings box that wants to leave it is the case Higley's rule protects. Tom's
blunter Vision 1 (Escape can NEVER close these, click only) is defensible and is not an
accessibility regression either, given the real × buttons — but it throws away a working keyboard
exit for no reader-visible benefit over the focus-scoped fix, which already stops the exact
complaint he filed (a box he was not touching disappearing). I would ship focus-scoped first,
and treat "never" as the fallback if testing shows even the scoped version still feels wrong in
practice — that is a testable difference, not a hunch either way needs to resolve on paper.

One implementation note for whoever builds this, not a design opinion: `closeMenu()` and
`closeViewPopovers()` (menu pull-downs and view popovers) are a DIFFERENT class of thing from
these two boxes — a pull-down is the disclosure-menu pattern Tom's own 2026-08-13 ruling already
names ("these are menus, not boxes") and Higley's non-focus-taking case applies to it cleanly.
Nothing above touches that part of the handler; only the `closePopup()` / `closeSettingsBox()` /
`closeLibraryBox()` three lines want the focus guard.

### Question 2 — remembering initials across roles: is it good thinking, mostly, with one flag

**This proposal collides with a decision made on `feat/lock-initials-later`, not yet on master,
and the code comment calls it "the whole point."** OBSERVED `feat/lock-initials-later`
`js/looped-network.js:23261-23291` (checked 2026-09-18, branch head `37f05c7e`): identity is now
minted SILENTLY with an empty name (`identity = { holder: randomToken(24), name: '', trained: false };`)
— nobody is asked anything to acquire a lock — and the name a colleague types into the new "Ask"
dialog is, in the comment's own words, **"SENT, never stored — that is the whole point of Task
667(b)."** That is the design ROADMAP Task 667(b) (`dev/ROADMAP.md:569-588`) already shipped on
this branch, and it is a closer read of what Tom rejected than "asking is startling": he rejected
asking AND he rejected the software remembering a name outside the one moment it is volunteered
for one purpose (telling the current holder who wants in). Tom's new proposal is a second, explicit
reversal of the "never stored" half, on the same day the branch that just built it is sitting
unmerged.

**Is it good thinking anyway? Mostly yes, on the part that matters, but say so as a reversal, not
a refinement.** The two halves are not equally strong:
- **"Ask once per browser"** is close to free and does not reopen the registration worry: it is
  the SAME event (pressing Ask) that already gets a name today, just remembered so the SAME person
  is not asked a second time in a later session. Nothing about the trigger changes — nobody is
  solicited for a name at Save, ever, on this design. I see no real cost here.
- **"Use it to name the holder in role A"** is the part that reopens the reversed decision. It
  means: once a browser has ever answered an Ask, every lock THAT browser holds from then on is
  labeled with that name automatically, with no fresh prompt — so a name given once for one purpose
  (telling a specific colleague who wants a specific file) becomes a standing label the software
  attaches to that browser everywhere, indefinitely. That is a small, real account, acquired by
  accident of having once pressed Ask rather than by anyone choosing to register one. It is milder
  than what Tom rejected (nobody is asked up front, ever), but it is the same shape at a smaller
  scale, and it is worth him hearing that framing before it ships, given how recently and how
  deliberately the "never stored" line was drawn.

**Storage: I read this as passing the existing exemption test, by the same reasoning already
applied to the identity token, not by a new argument.** OBSERVED `CLAUDE.md`, "What may be stored
on a visitor's device": the test is "strictly necessary for a service the visitor explicitly
requested." The per-browser identity holder token is already stored today, unconsented, on master
AND on the branch (`LPN_IDENTITY_KEY`/`lpn_identity` in `localStorage`, both versions) — that
storage already shipped under the user-input-storage exemption Tom's own file names: he typed it
into a box to use a feature (locking on master; Ask on the branch). Remembering the NAME half
alongside the token it is already stored beside is the same category of thing, not a new one — I
would not gate it behind a new consent question, and I think doing so would be over-cautious given
the precedent already standing in this file. I did not find a rule in `dev/cookie-storage-inventory.md`
that treats a name differently from an opaque token for this purpose; if Tom or a later reader
disagrees with that reading, that is the file to correct it in, not a new banner.

**What happens when the name is wrong — real, but not a NEW risk, an existing one this proposal
widens.** A stale or borrowed name on a shared machine is already possible today: master's own
shipped identity (`js/looped-network.js:24222-24227`, OBSERVED, checked 2026-09-18) asks ONE person
for initials at first save and reuses them forever after for every lock that browser takes, with no
per-session re-check — so "confidently wrong on a data-loss-adjacent dialog" is a live property of
the CURRENT shipped design, not something this proposal introduces. What it does is widen the
window: today the name is set at the first deliberate save (a moment the person is paying
attention), Tom's proposal sets it via Ask, which can be answered quickly and less carefully by
someone reaching for a dialog that showed up unexpectedly, on someone else's project. I would not
block the idea on this, but I would want an easy, visible way to correct a wrong stored name — a
"not you?" affordance beside wherever the initials are used to label a lock — since the cost of a
confidently wrong name on a break-lock decision is exactly the shape CLAUDE.md worries about
elsewhere (a share card reading "undefined" is a defect only strangers see; a wrong name on a
lock is a defect only the person NOT holding the lock ever notices).

### Where I did not look
I did not render either box in a real browser this session — everything above is read from
`js/looped-network.js` and `Looped-Network.php` source, not measured on screen or in a headless
harness. I did not check `dev/lpn-spike/` or `dev/browser-pass/` for an existing Escape or identity
test that a focus-scoped fix would need to keep passing. I did not read `lpn-lock.php` (the
server side of the lock broker) at all — everything about "name" above is the client's own storage
and transmission of it, not how the server persists or exposes it. I did not check whether the
branch's Ask dialog has its own separate close-on-Escape wiring beyond the shared handler discussed
above; the "Escaping 101" citation is general convention, not a reading of that dialog's code.

No shipped file touched.

## 2026-09-19 — Sort-heading affordance: blue links, and the ID column's stray highlight

Tom's question, reviewing `feat/tables-spreadsheet`: *"Ask Ida how most apps do clicking on
headings to change sorting; we have blue text links."* Checked worktree
`feat-tables-spreadsheet` at `f688970a` (checked 2026-09-19).

### The convention, with sources

**A sortable heading is a real, focusable control — most commonly a `<button>` wrapping the
label text — carrying `aria-sort` on the `<th>` itself, never styled as a hyperlink.** CITED
(WAI-ARIA Authoring Practices Guide, "Table Pattern," w3.org, fetched 2026-09-19): "the header
text of sortable columns is wrapped in a button element," and `aria-sort` (`ascending` /
`descending`) is set on the currently-sorted header only — removed entirely from an unsorted one,
never left at a default `none`. CITED (MDN, "aria-sort," developer.mozilla.org, fetched
2026-09-19): same reading, one `aria-sort` live at a time. CITED (Adrian Roselli, "Sortable Table
Columns," adrianroselli.com, 2021, fetched 2026-09-19): his worked example uses native `<button>`s
throughout; the direction indicator is a small chevron placed to the right of the label, drawn
**always** (not hover-only), and the sorted state is shown by a SHAPE change (hollow chevron →
filled) rather than by color, explicitly to avoid relying on color alone (WCAG 1.4.1, "Use of
Color").

**Desktop precedent agrees on the shape even where I could not pin a single citable source for
each product's own style guide.** SPECULATION, from ordinary use and general knowledge rather
than a spec I can cite: Excel's own column headers (not the AutoFilter dropdown, which is a
separate, later-added control) and Google Sheets' plain grid headers are neutral gray/black text
with no underline and no color change; macOS Finder's List View and Windows Explorer's Details
view both put a small triangle at the trailing edge of the ACTIVE sort column only, in the
header's own ink color, with every other heading left as plain unmarked label text. None of these
color the heading text itself, and none underline it. The pattern is consistent enough across
every example I could find, cited or not, that I am confident in it as the convention: **a
sortable heading looks like a heading that also happens to be clickable — bold or plain text plus
a small directional glyph on the active column — never like a hyperlink to another page.**

**Why "never a link" is more than a style preference: the semantics are wrong.** A `<a href>`
promises navigation — leaving the current view for a different resource, with the back button as
the undo. Clicking a sort heading does the opposite: it stays on the same view and reorders what
is already there in place. Blue-and-underlined is the one visual vocabulary the web has spent
thirty years training every reader to read as "this leaves." Borrowing it for an action that does
not leave is a false promise, independent of whether it also happens to look nice.

### Our own table, read before recommending

OBSERVED `js/looped-network.js:18538-18576` (checked 2026-09-19): **the sort control is already
the right ELEMENT** — a real `<button type="button" class="lpn-pane-sort">` wrapping the heading
text, with `aria-sort` set correctly on the `<th>` only for the sorted column (`:18575`), and the
direction glyph (`▲`/`▼`) appended to the button's own text content on the active column only
(`:18548-18549`) — trailing edge, always visible when sorted, exactly the convention above. This
part needs no design correction; it is worth telling Tom so nothing here gets un-fixed by accident
while the real problem is chased.

**The "blue text links" he is seeing is styling laid on top of that correct element, not the
element itself.** OBSERVED `css/engcalcs.css:2371-2377` (checked 2026-09-19):

```
.lpn-pane-sort, .lpn-pane-goto {
	background: none; border: 0; font: inherit; padding: 0; cursor: pointer; color: inherit;
	text-align: inherit;
}
.lpn-pane-sort { font-weight: bold; }
.lpn-pane-goto { text-decoration: underline; }
.lpn-pane-sort:hover, .lpn-pane-goto:hover { color: #0645ad; }
```

At REST the sort button is `color: inherit` (correctly neutral) and bold — fine, matches
convention. But **on hover it turns `#0645ad`**, which is not an arbitrary blue: it is the
long-standing browser default color for a *visited* hyperlink, the single most recognized "this is
a link" signal on the web after the default unvisited blue. And `.lpn-pane-goto` — the button in
the ID cell, `:18617-18626`, which selects the part on the map and pans to it — is underlined **at
rest, permanently**, and shares the identical hover blue. Underline-at-rest plus link-blue-on-hover
is not a heading that happens to be clickable; it is, pixel for pixel, an ordinary inline hyperlink.
That is almost certainly what Tom is naming, even though no `<a>` tag is anywhere in this code —
the classic case of markup being correct and paint being wrong, which this suite's own automated
checks (`link_title_check.php` et al.) cannot see, because there is no `<a>` to inspect.

**What that costs at a row of ten headings, which is the question only this seat can answer.** A
reader scans a heading row once, fast, to answer "what can I do here and what am I looking at."
Blue-and-underlined text is a category the eye has a single, automatic reading for, learned from
every other page on the web: *leaving*. A row of ten such headings does not read as "ten sortable
columns" — it reads as ten hyperlinks sitting where a table normally has none, which is a
genuinely startling first impression on a page whose whole point is that you stay and work in
place. Worse, it COMPETES with the one control in this same table that legitimately IS a
navigation-flavored action: `.lpn-pane-goto` really does move the reader's attention to a different
place (the map), the nearest thing this table has to "leaving." Giving the sort headings the exact
same visual language as that button erases the one distinction a reader could have used to tell
"this reorders what I'm already looking at" from "this takes me somewhere else" — the two
controls currently look alike because they share a stylesheet rule, not because they mean the same
thing.

**Recommendation, ranked:**
1. **Drop `.lpn-pane-sort:hover { color: #0645ad }` and give it a neutral hover treatment instead**
   — a background tint or a slightly heavier weight, not a color already carrying a specific,
   different meaning elsewhere on this exact page (see below). Cheapest fix, one line, zero new
   strings, zero translation cost.
2. **Drop the permanent underline on `.lpn-pane-goto`.** If the ID cell should still read as
   "special," a hover-only background tint or a small icon (a pin/crosshair reading "go to this on
   the map") does the job without borrowing hyperlink vocabulary for an in-page action. This one
   costs slightly more (an icon decision), so it is second.
3. **Reserve `#0645ad` for exactly one meaning in this table, and it already has one:** OBSERVED
   `css/engcalcs.css:2229-2246` (checked 2026-09-19) — that same blue is the "current cell" outline
   and its autofill-dot, freshly designed and named by Tom himself on 2026-09-19 in the same
   session ("a blue border highlight... should indicate the current cell"). Two unrelated meanings
   sharing one color in one table is a hierarchy collision on its own, independent of the
   link-reading problem above — a reader who has learned "blue means current cell" then sees the
   identical blue flash under their pointer while merely hovering a heading, for a reason that has
   nothing to do with the cursor's position.

### A second, separate finding: the "strange highlighting around the ID" is likely this same seam

Tom's other, separate report — *"at column A there is a strange highlighting around the ID"* — is
very likely produced by the collision named in point 3 above, not a new bug needing new code.
OBSERVED `css/engcalcs.css:2229-2233` (checked 2026-09-19):

```
.lpn-pane-table tbody td.lpn-pane-cur,
.lpn-pane-table tbody td:focus, .lpn-pane-table tbody td:focus-within {
	outline: 2px solid #0645ad; outline-offset: -2px;
}
```

`:focus-within` fires on the `<td>` the moment its child `.lpn-pane-goto` button receives focus —
which happens on every ordinary click, since a `<button>` takes focus on click in most browsers.
Nothing in `paneTableRow()` needs to mark that cell "current" for this rule to paint the identical
2px inset blue box `js/looped-network.js` was just given as the deliberate, meaningful signal for
"this is the current cell in Entry/Navigate mode" (`:18617-18626` builds the button; the outline
rule is generic to any focused `<td>`, not gated on the spreadsheet-mode logic that owns
`.lpn-pane-cur`). So clicking an ID to jump to the map leaves that cell wearing the SAME visual
mark the new spreadsheet-mode design just invented for a different, specific idea — and it will
sit there, focus rarely being cleared automatically, until something else steals focus. **This
reads as the same root cause as the "blue text links" question: one color pressed into two jobs.**
Whoever fixes the sort-heading colors should check this outline rule at the same time — either
exclude `.lpn-pane-goto`'s own focus from painting the cell (`:focus-within:not(:has(.lpn-pane-goto:focus))`,
or simpler, give the goto button its own `:focus` ring instead of relying on the generic
`td:focus-within` rule) — rather than treating it as a second, unrelated defect.

### Where I did not look

I did not render the table in a real browser this session (no `dev/browser-pass` screenshot) —
everything above is read from source, not measured on screen. I could not find a single citable
style-guide document for Excel's or Google Sheets' or Finder's or Explorer's own header
conventions (all four are proprietary, undocumented visual conventions); that part of the finding
is SPECULATION from ordinary use, flagged as such above, not a citation I can point at. I did not
check whether `#0645ad` appears anywhere else on this page outside the bottom pane (e.g., the
map's own selection highlight) — if it does, the collision named above is wider than this one
table.

No shipped file touched.

## 2026-09-21 — Notice and error messaging: QGIS, the count, and what to build first (Task 704)

Tom, on `lpn_`: *"The banner message about 'We asked your colleague to close the file' disappeared
too fast and unrecoverable. 'Help! What did I miss!' We need a better messaging system. We talked
about the QGIS system."* Ranking it: *"my only remaining issue was the peripheral and pervasive
banner persistence issue... But we need Ida's input."* Diagnosis only; nothing built.

### QGIS, since he named it (checked 2026-09-21)

**QGIS runs two mechanisms, not one, and the second is the part that answers his complaint.**
CITED (QGIS pyqgis cookbook, "Communicating with the user,"
docs.qgis.org/3.44/en/docs/pyqgis_developer_cookbook/communicating.html, fetched 2026-09-21):
`QgsMessageBar` is a transient bar with four severity colors (Info, Warning, Critical, Success),
optionally timed, and **it STACKS** — a second message while one is showing does not overwrite the
first, it queues behind it, and the user dismisses one at a time to reveal the next. Nothing here
loses a message to a faster second one.

**The part he actually asked for is `QgsMessageLog`, a separate, persistent store the bar merely
mirrors.** CITED (same source): "You can see the output of the `QgsMessageLog` in the Log Messages
Panel." CITED (QGIS user manual, "General Tools,"
docs.qgis.org/3.44/en/docs/user_manual/introduction/general_tools.html, fetched 2026-09-21): the
Log Messages Panel is **opened from one icon at the right end of the bottom status bar**, grouped
into tabs (General plus one per plugin), and holds everything that has ever been logged for the
session — including whatever scrolled off the bar before anyone read it. It costs no permanent
screen space: closed by default, one click to open, one click to close.

**A second desktop family agrees on the same two-part shape.** CITED (Autodesk AutoCAD Help, "About
Navigating and Editing in the Command Window" / F2 Text Screen,
help.autodesk.com, fetched 2026-09-21): the command LINE shows only the current exchange; **F2**
opens the Text Screen, "a complete history of the prompts and responses in the current work
session," independently scrollable and copyable, default buffer 400 lines. Same division: a
one-line-or-two transient readout for the moment, and a keystroke away from everything that has
ever been said.

**The web convention does NOT simply agree with "always keep a log," and that matters because it is
the honest caution on the other side.** CITED (Material Design 3, "Snackbar," Guidelines,
m3.material.io/components/snackbar/guidelines, fetched 2026-09-21): a snackbar is for messages that
are "minimally interruptive and don't require user action," and Google's own accessibility note is
blunt — an auto-dismissing snackbar is **inaccessible to a visitor with low vision or who needs more
time to read it**, and the fix Google names is not "log it," it is "communicate the same information
another way, inline, near the thing that triggered it." **That is a real vote against treating a log
as the whole answer**: a log fixes "I can look it up later," not "I could not read it fast enough the
first time," and this page's own `setNotice()` (8 seconds, single line, no severity color) already
has exactly the second problem, independent of whether a log gets built.

**So the QGIS answer is not "add a log" on its own — it is "keep the transient bar honest about being
transient, and put a genuine record behind one click, because the two failure modes are different and
a single fix cannot cover both."**

### What this page actually has, counted rather than guessed at

Read `js/looped-network.js` end to end for every distinct way it tells a person something, checked
2026-09-21:

| Mechanism | Door(s) | Call sites | Lifetime | Severity shown |
|---|---|---|---|---|
| `setNotice()` / `showNotice()` | 1 (`:42199`, `:42231`) | **66** | 8 s, `STATUS_NOTICE_MS`; a second call silently replaces the first, no queue | none — one plain sentence |
| `setStatus()` (diagnostic, `#lpn_status`) | 1 (`:42251`) | 19 | standing, until the model changes or `expireStatus()` is called | amber box (implied, not colour-coded per severity) |
| `setEngineNotes()` (`#lpn_status_notes`) | 1 (`:42326`) | few, all engine-difference notes | 2 min, then an 800 ms fade | none |
| `renderBanner()` (`bannerWarn`/`bannerRO`, `#lpn_lock_banner`) | 1 render door (`:25892`), several setters (`setLockUnavailable`, `setFileMissing`, `syncReadOnlyToOpenProject`, the `changed`-kind assignment) | 5 distinct kinds (`changed`, `reopen`, `lock`, `missing`, read-only) | standing, dismissable per kind via `lockWarnDismissed`; **a dismissal cannot be un-dismissed** — nothing shows what was hidden | amber `#a80` vs red `#a00`, two colours, real and consistently applied (`:25903-25904`) |
| `paneFilterBanner()` | 1 (`:17990`) | 3 | standing while a filter is active | none |
| `openDialog()` custom modals | 1 door, but each call writes its own body | 14 | until the user answers; **content is never retained anywhere once closed** | none |
| `window.alert()` | none — each call writes its own string directly | 39 | until dismissed, blocking | none (native) |
| `window.confirm()` | none — same | 18 | until answered, blocking | none (native) |

**Six-plus genuinely different idioms, and the worst of them has no shared door at all.**
`setNotice`, `setStatus`, `setEngineNotes` and `renderBanner` each have exactly one function that
owns their element, which is the same discipline `dev/scenario-seam-repair.md` asks for elsewhere —
a real seam, just four different ones that do not know about each other. **`alert()`/`confirm()` at
57 call sites are the opposite: every one writes its own text directly into a browser-native dialog,
with nothing between the call site and the screen.** That is worse than Task 701's finding, not the
same shape by luck — 701 found forty places writing a raw `'block'`/`'flex'`/`'none'` around ONE
guard that could see plain calls but not the ternary form; here there was never a guard to be blind
to. **And it is these two — `openDialog()` and `alert()`/`confirm()` — that a "what did I miss"
complaint is most likely to be about**, because they are the only two classes that vanish completely:
`setNotice()`'s 66 sites at least sit in one function that COULD be taught to remember; a modal's
text exists nowhere once the user clicks a button. The stale-claim dialog at `:25658-25681`
(`presentOpenChoice()`) — three choices, the first reading *"Cancel and ask them to... close it
properly"* — is exactly the shape of text Tom is very likely remembering as "the banner," because
its Cancel branch (`:25670`) does nothing at all afterward: no notice, no residue, nothing to reopen.
Whether that is literally the site or not, it is the class of site the complaint names.

### The three questions, ranked

**1. What must be recoverable, and what is fine to lose — the sharpest single question, because it
splits the 66 `setNotice()` sites cleanly in two.** A notice confirming an action the canvas or the
document already shows the result of (`Saved {file}`, `Renamed {n} assets`, `Pasted {n} cells`) is
fine to lose: the evidence survives in the model whether or not the sentence does, so a missed
"Saved" costs nothing a glance at the title bar / dirty flag would not already answer. **A notice
that is the ONLY record of a decision point or a standing risk is not** — `lpn_lock_unavailable` and
its siblings, the read-only banner's naming of who holds the file, and above all the stale-claim
dialog's three choices, because nothing else on the page states them. The diagnostic box
(`setStatus`) already gets this mostly right by construction — it does not expire on its own — which
is why it should be the MODEL for the rest, not a fourth thing needing its own fix.

**2. Where a persistent message can live without being a fifth line of chrome.** Not a bar that is
always drawn — that is a fifth line of the four he has already named (HawsEDC, menus, toolbar,
tabs), and it is the mistake QGIS itself does not make: the Log Messages Panel is CLOSED by default
and opened from one icon. **The right home here is the same shape: one small control — a
history/clock icon, sitting in the existing `#lpn_status` corner rather than a new location — that
carries a count when something unread is waiting, and opens a short, read-only, newest-first list on
click.** Closed, it costs nothing; open, it is a control like any popup this page already has, not a
new standing bar. This is a LOG BEHIND A CONTROL, not a bar, and it is the distinction Tom's own
four-lines-of-chrome framing already gives the reason for.

**3. What severity buys.** QGIS earns four levels because a GIS genuinely produces four kinds of
event at volume — routine info, a recoverable warning, a hard failure, a confirmed success — across
dozens of plugins nobody wrote in concert. **This page already has, and only has, two:** amber
(`#a80`, "a warning you may work through") and red (`#a00`, "a state that has taken editing away"),
and `renderBanner()` already draws that distinction correctly and consistently. Adding Info/Success
as separate colours on top of that would be inventing categories the page's own 84 message sites
don't actually sort into — `setNotice()`'s confirmations are all one flavor ("this finished"), the
diagnostics are all one flavor ("this is still true"), and only the banner class ever needed two.
**Two is honest here; four would be decoration.**

### Cheapest useful step, ranked above the rebuild

Because `setNotice()` is ALREADY one function serving 66 call sites — unlike the alert/confirm
sprawl, which has none — **the cheapest fix that answers "Help! What did I miss!" is to teach that
one function to remember, and add one small disclosure control to read the memory back.** Concretely
(reported as a shape, not built): `setNotice()` pushes `{text, time}` onto a capped in-memory array
(session-only, no storage question — this is a JS variable, not `localStorage`, so it does not touch
`dev/cookie-storage-inventory.md` at all) alongside what it already does; one small icon near
`#lpn_status` opens a plain list of the last handful, newest first. No new severities, no new
chrome, and it directly answers the complaint as stated — a message that scrolled past becomes
something you can go back and read, the way the Text Screen and the Log Messages Panel both do.

**Ranked above that:** nothing — this is the first move, and it is cheap because the seam already
exists. **Ranked below it, in order:**
2. Fold `setStatus()` and `renderBanner()` into the SAME small log, since those are the ones
   carrying actual decisions (a dismissed lock warning currently has no way back at all — only the
   NEXT distinct fault brings the banner back, per `lockWarnDismissed`).
3. Audit the 57 raw `alert()`/`confirm()` sites and decide, case by case, which genuinely need to
   block (an irreversible action — breaking a lock, discarding unsaved work) versus which are really
   just information that belongs in the same notice/log door as everything else. This is
   real feature-branch work — a design pass over ~57 sites, each a judgement call about whether it
   blocks or merely informs — and is the piece that actually matches the size of what Tom floated
   ("open a feature branch"). It is real work and belongs later, not first.
4. Do NOT add QGIS's stacking behavior to `setNotice()` itself (message N+1 waiting behind message N
   rather than overwriting it) as a first move — it is a reasonable idea but it fixes a narrower
   problem (two notices arriving close together) than the log does, and building the log first makes
   stacking optional rather than necessary: once anything can be read back, losing 8 seconds of
   overlap matters much less.

No shipped file touched.

## 2026-09-21 (later) — Task 704, rows 1–2 built: the glyph, and where messages actually land

Read only, worktree `feat/notice-log` at `5191e8d3`. Tom tested the build and asked four things,
one by name. Full text of my answer is in my report to the orchestrator; this entry records the
provenance and the part worth keeping for next time.

**The glyph was not mine.** My own diagnosis (2026-09-21, above) said "a history/clock icon" in
prose and never named or specified a mark. The build agent chose `'info'` — OBSERVED
`lib/Icons.lib.php:795`, an i-in-a-circle — which is a real choice with a real cost I had not
weighed: OBSERVED `js/looped-network.js:29625,29655,29656,29661,30000` — that exact icon already
names five Help-menu / Reports rows (Welcome page, Privacy notice, Terms of use, About, EPANET
run, Reports menu), every one of them a single reference fact about the software, none of them a
feed of what just happened to *you*. Putting the same glyph on a personal, timestamped, growing
list is the same class of collision I flagged in the sort-heading/`#0645ad` finding above: one
mark, two unrelated jobs, on the same page. **Own this: I should have named a mark or flagged that
`'info'` already carries a meaning, and did not.**

**The geometric mismatch is real and I did not catch it either.** OBSERVED
`Looped-Network.php:289-360`: the mode hint (`#lpn_mode_hint`) and the one-shot notice
(`#lpn_map_notice`) both sit top-left, `#lpn_map_notice` literally covering the mode hint when a
notice is showing. OBSERVED `Looped-Network.php:526-608`: the message-log button
(`#lpn_msglog_btn`) sits in the *bottom-left* footer strip, in a wrapping flex row shared with the
scenario button, coordinates and CRS readout. Tom's screenshot shows him imagining the glyph beside
the top-left mode line — he is not asking for a new idea, he is reporting that the built layout put
the control somewhere other than where the thing it recalls appears, which is exactly the kind of
defect this seat exists to catch and I did not check the render before he did.

**`'restore'`/`'revert'` are already the vocabulary's "go back to an earlier state" shape** —
OBSERVED `lib/Icons.lib.php:775,152`, both a near-360° arrow. A clock-face WITHOUT an arrow (an
unclaimed shape in the current 61-name table) is the correct new mark for "a list in time order,"
precisely because it does not borrow either taken shape.

No shipped file touched; nothing in the worktree touched either.

---

## 2026-09-22 — The "clock" is being read as a down arrow, and the read is not baseless

Tom, twice: *"I like the down arrow glyph"* (R-144) and today, *"I like the down arrow or a +
better than the clock."* He is looking at `'history'` after Perry's 2026-09-22 redraw and reading
it as something it was never drawn to be. Worktree `feat/notice-log`, read only, at `cd98ae4e`.

**A. What is actually drawn, and why a down-arrow reading is not a stray misread.** OBSERVED
`lib/Icons.lib.php:824`: `<circle/><path d="M12 12V8"/><path d="M12 12H17"/>` — one stroke from the
circle's center straight UP, one stroke from the same center straight RIGHT, a bare right angle
with no arrowhead drawn on either end. OBSERVED, the same file's own comment directly above it
(`:804-808`, Perry's review note): the shallow-angle version that preceded this one already
"reads as a chevron or checkmark in a circle" at 14-16px — Perry's fix widened the angle to 90° to
stop the two strokes fusing into one bent line, and a bare bent line with no hands-of-different-
length cue left in it *is* the generic shape of a chevron. **The interaction makes the same read
functionally apt, not just visually plausible**: OBSERVED `js/looped-network.js:45161`
(`toggleMessageLogPanel`) — pressing this glyph opens a panel that appears below it, which is
structurally identical to what this exact page's own disclosure caret already does at two other
sites: OBSERVED `js/looped-network.js:18258` and `:28836`, both `m.textContent = '▾'`, both "click
this glyph, a panel/menu appears below" (the pane-tab-menu caret and the project-tab caret). A
third site, OBSERVED `js/looped-network.js:20183`, uses `▼` as a state indicator ("this column is
sorted descending") rather than a button, but it is the identical shape carrying the identical
directional idea one more time on the same page. **So a down-arrow reading of the message-log
glyph is not confusion about clock hands — it is Tom correctly recognizing "press this, something
appears below" and reaching for the mark this page already uses twice for exactly that gesture.**
Building the glyph to actually be a down arrow/chevron would put a THIRD, different meaning
("read my history") on a shape that already means "there is a menu here" and "this is how this
column is sorted" — the one-shape-one-job collision this seat has flagged before on this same page
(`select` vs `select-area`, `info` vs this control, both above in this file). **Recommendation: do
not build a literal down arrow/chevron for this control.** The read is legitimate; the shape is
already spoken for.

**B. The `+`, re-argued from scratch rather than cited.** A plus sign on this page means "make a
new one," checked directly rather than assumed: OBSERVED `lib/Icons.lib.php:53`, `'insert'` IS a
plain plus sign (`M12 5v14M5 12h14`), and OBSERVED `js/looped-network.js:4646` and `:21693` — it is
the icon on "New scenario…" and "New saved path…", i.e. it already carries "create a fresh one" as
its live job on THIS page, not merely in the abstract. OBSERVED `js/looped-network.js:28871`, a
second, independent `+`: a literal typed plus-character button for a new project tab, drawn the way
Chrome's own new-tab `+` is (comment at `:28862` cites Chrome's placement directly). **The message
log is the opposite kind of thing from either of those: it creates nothing, it is a read-only
window onto things that already happened.** A `+` on it would tell a reader "press here to add a
message," which is not what the control does and contradicts a live, load-bearing convention two
call sites deep on the very same page. This is not a wording nuance to weigh against the down-arrow
option — it is a plainer collision than the down-arrow one, because the down-arrow's problem is
that its shape says the same true thing ("a panel opens below") that two other controls say for a
different job, while the `+`'s problem is that its shape says something actively FALSE about this
control's job. **Recommendation: do not build a `+` either, and more confidently than the
down-arrow refusal above.**

**C. Does removing the tooltip change which glyph is right?** Tom: *"I don't think we need a tip on
the down arrow glyph... more trouble than help."* Yes, it changes the calculus, and in the direction
of MORE caution about shape, not less. OBSERVED `js/looped-network.js:45174-45176`
(`wireMessageLogButton`) currently still calls `setIconLabel(btn, 'history', ..., tip)`, so the tip
is drawn but not yet removed in this worktree — the removal is Tom's instruction, not yet built.
With no tooltip, the drawing is the ONLY thing naming the control: there is no hover text and no
adjacent label to arrive at once a reader is already confused, so a shape that already has a claimed
meaning elsewhere on the page (a down arrow, a plus) will resolve to THAT meaning with nothing left
to correct it. A shape that is merely unfamiliar (a clock nobody has learned to name yet) costs a
moment of "what is that," which a first click answers for good; a shape that is familiar but WRONG
(a down arrow that isn't a menu, a plus that isn't a create) costs a *wrong* first click, or worse,
a reader who never clicks because they've already filed it under "sort control" or "add row" and
moved on. **Removing the tip raises the bar for shape correctness — it does not lower it — and is
an argument for a mark whose only competing readings are "unfamiliar" rather than "familiar and
wrong."**

**D. Three candidate drawings, in words, ranked.**

1. **Redraw the clock's hands, not its idea — fix what Perry's note diagnosed, without abandoning
   the shape.** Put a small filled dot at the center pivot and separate the two hands to roughly a
   50-60° spread (say, hour hand leaning left of noon, minute hand leaning right past 2) rather than
   the 20° that fused into a checkmark or the 90° that reads as a bent line/arrow. The dot at the
   hub breaks the two strokes into two visibly separate spokes radiating from a point, which is what
   a clock face needs to read as hands-and-not-a-single-bent-line even at 14-16px; the wider, more
   even spread keeps it a two-thing composition instead of a corner. **Cost: smallest of the three —
   one more edit to a shape already drawn for this exact job, no new name, no new string, nothing
   for `icon_name_check.php` to learn.** This is the one I would build first: it repairs the actual
   defect (two strokes fusing into a false shape) at its source instead of trading it for a
   different false shape.
2. **A short stack of three ragged bars — a compact "list/feed" mark**, like three horizontal dashes
   of decreasing length (top longest, bottom shortest, or vice versa), inside or beside the same
   circle frame the toolbar's round buttons already use. This reads as "a list of short entries,"
   which is literally what the panel holds, and is more literal than a clock about the CONTENT
   rather than the act of logging it. OBSERVED: no existing icon in `lib/Icons.lib.php` draws three
   stacked bars, so it collides with nothing drawn on this page. **Cost: real but moderate** — new
   geometry to draw and check at 14-32px, and a caution rather than a blocker: three horizontal bars
   is the web's own well-worn "hamburger menu" shape everywhere OUTSIDE this suite, so a visitor
   arriving with that habit may read "menu" rather than "list of messages" on first sight, even
   though nothing on THIS page currently uses that shape for a menu. Worth building only if the
   clock repair (candidate 1) is tried and still reads wrong to him.
3. **An open envelope or speech-bubble outline** — the generic "notification/message" family used
   by mail and chat apps generally. Ruled last, not first, because this suite already has a real
   envelope (`lib/Icons.lib.php:796`, `'mail'`) drawn for actual outbound contact/feedback ("Fix
   something"), so reusing that family would put "read my own machine-generated log" and "send Tom a
   message" under kin shapes on the same page — a softer version of the same one-shape-many-jobs
   problem this whole diagnosis is about. **Cost: same order as candidate 2 (new geometry, new
   render checks), bought for a shape that has to be drawn carefully unlike `mail`'s to avoid that
   kinship.** Not recommended unless both above are tried and rejected.

**E. The one paragraph.** The clock is not what Tom is seeing — the shape Perry widened into a
right angle to fix a checkmark problem now reads, correctly for what the control DOES, as a down
arrow, and that is a real collision: this exact page already uses a down-triangle twice to mean "a
menu opens below" and once more to mean "this column sorts this way," so a third meaning on the
same shape is the wrong fix even though the impulse ("it looks like it opens something below") is
right. The `+` is a clearer no — this page already spends `+` twice on "make something new," and
the message log makes nothing; it reads. Since the tooltip is being dropped, the drawing carries
the whole job alone, which is a reason to want a shape that is at worst unfamiliar rather than one
that is familiar and wrong. My recommendation is not "keep what you have" and not "build a real
arrow or a plus" — it is a small further repair to the same clock: separate the two hands more and
add a dot at the pivot so it reads as two hands from a hub rather than one bent line, which costs a
few more path edits and no new name or string, before reaching for a different picture entirely.

No shipped file touched; nothing in the worktree touched.

---

## 2026-09-23 — Undo for Settings: should the stack hold preference changes at all

Tom asked me and the build seat together, off `dev/undo-audit.md`'s findings #3 and #4 (new-asset
defaults + ID prefixes, and map-coloring: both save immediately with no undo snapshot). His question
in his own words: *"I'd like your and Ida's advice about undo for Settings. It sounds nice."*

### First check: is this actually a project-vs-furniture question? No — both sides are project data

OBSERVED (`js/looped-network.js:24067`, `serializeProject()`): the entire `settings` object —
`idPrefixes`, `defaults`, `colorNodeField`/`colorLinkField`, units, hydraulics, quality, energy,
custom property designs, everything the Settings box edits except the one `Page` sub-heading it
labels as excluded — rides in the saved file. CLAUDE.md's `lpn_` furniture rule (window position,
pane width — the browser's business) does not apply here at all; every Settings row this audit is
about is modelling data, same axis as a pipe's diameter. **So "is it project data" cannot be the
test that separates the sections, because the answer is yes for all of them.** I went in expecting
this to settle it and it does the opposite — it removes the one clean dividing line CLAUDE.md
supplies and leaves the actual product judgment fully open.

### The dividing line that actually exists in the code today: visible effect at the moment of the edit

OBSERVED (`js/looped-network.js:35608`, `defaultRow()`; `:35645`, the ID-prefix `input`): typing a
new default diameter or a new ID prefix changes `settings.defaults[key]` / `settings.idPrefixes[key]`
and calls `saveToStorage()`. **Nothing on screen moves.** No element redraws, no label changes,
because nothing existing reads these values — they are read once, later, at the moment a NEW element
is created (`seedDefaultInputs()`, `niceDefault()`). Pressing Ctrl+Z the instant after typing one
would have nothing visible to restore even if it worked.

OBSERVED (`js/looped-network.js:19011-19070`, `buildColoringSection()`, the `fieldSelect()` handler
at `:19063`): choosing a thematic color field calls `refreshValueColors()` before `saveToStorage()`
— **every existing node or link on the map recolors immediately.** This is the one Settings control
in the audit's scope whose edit has an on-canvas, visible-right-now effect, which is exactly the
property every genuinely-undoable action in this app already shares (`snapshotDragOnce()` for a
drag, `saveUndoSnapshot()` before a delete or an add). Colouring is architecturally closer to those
than to the defaults/prefix boxes sitting one section over from it.

OBSERVED (`js/looped-network.js:42185-42237`, `applyIdPrefixToAll()`): the "Apply to all" button
beside each ID-prefix box — which actually RENAMES every matching element's id — already calls
`saveUndoSnapshot()` at `:42221`, correctly, because it is a real document rewrite with a visible
result (every affected element's printed ID changes). **The audit's #3 finding is precise: the
PREFERENCE (what a *future* element will be called) has no snapshot; the one operation in that same
section that actually touches *existing* elements already has one.** The gap is exactly at the
boundary this section argues for, not evidence the boundary is wrong.

### Precedent: does established software put preference changes on the main undo stack

CITED (Autodesk, "UNDO (Command)," help.autodesk.com, read 2026-09-23 — the official command
reference, fetched directly): *"UNDO has no effect on some commands and system variables, including
those that open, close, or save a window or a drawing, display information, change the graphics
display, regenerate the drawing, or export the drawing in a different format."* Community threads
confirm this by naming the concrete cases: `CLAYER` (current layer) and `CECOLOR` (current color) —
the settings that decide what a *newly drawn* entity gets — are excluded from `U`/`UNDO` by design.
**That is the exact shape of our new-asset defaults and ID prefixes**: a value read only at the
moment something new is created, not a property of anything already on the sheet. AutoCAD's own
documented answer to "should changing a new-entity default be undoable" is no.

CITED (QGIS issue tracker, `github.com/qgis/QGIS` issue #50110, read 2026-09-23, and the Layer
Styling panel documentation it references): a QGIS layer's SYMBOLOGY — its thematic coloring, the
closest existing-software analog to this page's map-coloring section — has *"a History tab available
in the Layer Styling panel"* that is a **separate undo history scoped to the styling panel itself**,
distinct from the map canvas's own edit undo/redo. QGIS did not decide between "on the main stack" or
"no undo at all" for this exact category of thing; it built a **third, local history** the audit's
brief asked me to weigh and that is real, shipping precedent for it rather than an invention.

### Weighed against Tom's own worry, and against mine

Tom's brief already names the danger correctly: a stack mixing "I moved a pipe" with "I changed the
default diameter for new junctions" makes Ctrl+Z unpredictable, because a press restores whatever is
NEXT on the stack, not whatever the reader is looking at. For the defaults/prefix boxes this is worse
than unpredictable — it is invisible: even if undone correctly, nothing on screen would change, so a
reader who pressed Ctrl+Z expecting to see something happen would see nothing and reasonably conclude
undo is broken again, which is the exact complaint this whole audit started from. **An invisible undo
is a worse defect than no undo**, not a smaller version of the same feature.

For coloring the danger is smaller but not zero: it is visible, but it would still sit on the same
stack as ordinary drawing edits, so a reader who changes the color field and then edits a pipe and
then presses Ctrl+Z twice gets the pipe edit back first and the recoloring back second (or the
reverse), in an order that has nothing to do with which one they meant to undo. Joining the main
stack buys visibility at the cost of the same interleaving problem, for a control that is used rarely
compared to drawing edits.

### The recommendation

**Do not put any Settings section on the main Ctrl+Z stack. Leave findings #3 and #4 exactly as they
are.** Both are consistent with how the rest of the Settings box already behaves — units, hydraulics,
energy, quality, custom-property design all save immediately with no snapshot too, and #3/#4 are not
outliers against that pattern, they are the pattern. Making colouring undoable while every other
Settings row stays immediate-save would be the actual new inconsistency, not a fix for one.

**If Tom wants a safety net specifically for map-coloring** — the one section where the argument for
it is real, because the effect is visible — the right shape, on QGIS's own precedent, is a small
**local control scoped to that section alone** ("Reset color settings," reverting `colorNodeField` /
`colorLinkField` / the ramp to what they were when the Settings box was last opened), never a join
onto the global stack. That is a few hours of work, one new string, and it cannot collide with a
drawing edit's own Ctrl+Z the way a shared stack would. Not urgent, and not recommended as more than
an option — nobody has reported losing a color scheme by accident the way Tom reported losing a Base
demand value.

**One paragraph for Tom, in his language, as asked:** Leave Settings out of Undo — it sounds nicer
than it would feel. Everything in the Settings box already saves the moment you change it, on
purpose and consistently, and that is correct: a "default diameter for new junctions" or an ID
prefix has no effect on anything already drawn, so pressing Ctrl+Z after changing one would show you
nothing happening even if it worked — which reads as "undo is broken" again, the exact complaint
that started this. AutoCAD draws this same line in its own official documentation: the "what a new
entity gets" settings are explicitly excluded from Undo, by design, industry-wide. The one Settings
control that's genuinely different is map-coloring, because it repaints the whole drawing the moment
you touch it — if you ever want a safety net there, the right shape (borrowed from how QGIS handles
the same kind of control) is a small "Reset" link local to that one section, not a join onto the
drawing's own Ctrl+Z — never mix "I changed how the map is colored" onto the same stack as "I moved a
pipe," because pressing Ctrl+Z then stops reliably undoing the last thing you actually did.

No shipped file touched.

---

## Task 682 follow-up: Zoom Window's gesture, and the toolbar button's first-click behavior

Tom, 2026-09-23, testing branch `feat/zoom-control`: *"It seems inconsistent for us to use click
for selection, but drag for zoom. I think we should have a consistent idiom. Maybe Ida has
insight."* And: *"With Select area, the first time you click, it does not change modes. Changing
the first time you click is confusing. I think that it should act like Select area. Click twice in
a row to get mode change."*

### What Select area actually does (OBSERVED)

Select area's window shape is **click-a-corner, move, click-the-opposite-corner — but a
press-drag-release also works**, because both gestures are read by the same handlers:
`areaPress()` opens the ring on pointer-down (`js/looped-network.js:15547`); `areaMove()` just
follows the pointer; a **second ordinary click** commits it (`areaPress()`'s second call falls
through to `commitArea()`, `:15567-15569`), and separately `areaPointerUp()` (`:15612-15621`)
commits it on release **only if the pointer travelled past the tap threshold**, so a plain
click-release-click-release sequence and a press-hold-drag-release sequence both draw the same
box. This is deliberate and dated: *"Instead of dragging, make all three of them click and
rubber band"* (Tom, 2026-09-07, quoted at `:13340`), with the press-drag-release path added
afterward as a second door onto the same commit, not a replacement (`:15605-15611`).

The toolbar button (`js/looped-network.js:33613-33636`) is a single click handler:
```
areaBtn.addEventListener('click', function () {
    setSelectAreaShape(mode === 'select-area' ? selectAreaShapeNext() : selectAreaShape);
});
```
Read exactly: **if you are not already in the tool, one click enters it, showing whichever of
window/lasso/polygon it was already showing** (no cycling). **If you are already in the tool,
that same click cycles the shown shape** and re-enters with the new one. So the button's outward
face — which of the two/three things it will do — changes only on a click that lands while the
tool is already active: i.e., "twice in a row." The very first click never changes what the
button shows; it just does what it already showed.

### What Zoom Window currently does, and where it breaks that pattern (OBSERVED)

`extentBtn`'s handler (`:33689-33707`):
```
if (mode === 'zoom-window') { setMode('select'); return; }
if (zoomToolShape === 'fit') {
    zoomExtent(false);
    zoomToolShape = 'window';
    paintZoomToolButton();   // <-- flips the icon to "Zoom Window" right here
    return;
}
setMode('zoom-window');
```
**The first click already changes what the button shows** — it fires Zoom to fit *and*
repaints the icon to Zoom Window in the same click, before the user has done anything to ask for
that second thing. That is the one concrete difference from Select area's button, and it is
exactly what produces the "changing on the first click is confusing" complaint: two outwardly
identical disclosure-triangle buttons sit side by side, and only one of them visibly changes on
a single press.

The canvas gesture is also a real inconsistency, separately from the button: `zoomWinBegin()` is
called straight from `pointerdown` in `zoom-window` mode (`:34013-34014`) with no click-click
door at all. A plain click (down, no movement, up) does not commit anything —
`zoomWinFinish()`'s zero-distance guard (`:15352... `at `13405-13406`) just discards it and
leaves the mode armed — so a user who tries the exact click-click gesture that works for Select
area gets nothing, silently, on Zoom Window.

### External idiom, cited

- **EPANET's own Zoom-In tool is click-click, not drag**: "move the mouse... to where you want a
  corner of the zoom window to begin, then click... Next move the mouse until the outline box...
  encompasses the area... Then click... once again." CITED,
  [EPANET 2.2 documentation, §7 Working with the Map](https://epanet22.readthedocs.io/en/latest/7_map.html).
  This matters more than the others here because the suite already defers to EPANET's vocabulary
  and conventions everywhere it can (CLAUDE.md, `lpn_` section).
- **AutoCAD's ZOOM Window option is also two picks**: "pick one corner... pick the opposite
  corner." CITED, [AutoCAD 2022 Help, ZOOM (Command)](https://help.autodesk.com/view/ACD/2022/ENU/?guid=GUID-66E7DB72-B2A7-4166-9970-9E19CC06F739).
  (AutoCAD's *selection* window, a different command, accepts both a press-drag and two picks —
  I did not find that stated for ZOOM Window specifically, so I am not citing it for ZOOM.)
- **QGIS's zoom tool is drag-only**: "left-click and hold, then drag the mouse to create a
  rectangle... release." CITED, [QGIS Documentation, General Tools](https://docs.qgis.org/3.10/en/docs/user_manual/introduction/general_tools.html).
- **Web maps use shift-drag**, not a dedicated tool: Leaflet's `boxZoom`, OpenLayers' shift-drag
  rectangle, ArcGIS's Shift+drag all key the gesture off a held modifier rather than a toolbar
  mode. CITED, [Leaflet reference](https://leafletjs.com/reference.html) and search-summarized
  OpenLayers/ArcGIS behavior above. Not directly applicable here — `lpn_` has no held-modifier
  zoom gesture and Shift is already spoken for (it toggles Select area's keep-selection).

So the field splits: EPANET and AutoCAD (click-click), QGIS (drag), web maps (modifier-drag). No
single external authority settles it. What does settle it is what already sits on this
toolbar.

### Answer 1 — ranked

**Do this: make Zoom Window accept both click-click and press-drag-release, by reusing exactly
the gesture-handling shape Select area's window already uses (down opens the box, move follows
it, a click-release-click-release OR a press-drag-release both commit it).** Reasoning: a reader
who has just used the click-click idiom on the button to its left (Select area) and reaches for
the button to its right (Zoom Window, same `.lpn-tool-more` triangle styling) has every reason to
expect the same gesture to work, because nothing on the toolbar tells them otherwise — Tom's own
"inconsistent" is the correct read of two adjacent, visually identical controls answering to
different physical actions. This also happens to match EPANET's own zoom tool (click-click),
which is the stronger of the two citable precedents here since the suite already defers to
EPANET terminology and behavior wherever it can, and it does not cost the drag gesture anything:
`areaPointerUp()`'s pattern (commit on release only past the tap threshold, else this is a
"clicked open" ring waiting for its second click) covers both without asking the user to choose.
Cost: a build agent needs to either extract Select area's press/move/commit trio into a shared
helper or duplicate it against `zoomWinDrag`'s own state (the code already argues, at
`:13369-13373`, for keeping the two states separate, which I read as still correct — a Zoom
Window drag should not be able to bleed into what Select area draws next). Estimate: small, a
few hours, no new strings, no translation cost.

Second-ranked, if the first is judged too much for before 2026-09-16 — wait, that demonstration
already passed; if judged too much for whatever the next freeze is: **leave Zoom Window as
drag-only, but say so once**, e.g. a hover tip that already exists (`lpn_tool_zoom_window_tip`)
could earn a sentence contrasting it from Select area. This is strictly worse: it spends a
translated string to explain an inconsistency instead of removing it, which is exactly backwards
from "a proposal that adds words has a real price; one that removes a bar does not" — the same
principle, applied to a gesture instead of a bar. I would not do this.

Not recommended at all: matching Select area to Zoom Window's drag-only instead (i.e., making
Select area drag-only) — this breaks the already-shipped, already-explained rubber-band idiom
that exists specifically because a held drag was unusable for tracing a lasso (Tom, 2026-09-07,
quoted above), and would be a regression on a settled decision, not a fix.

### Answer 2 — the precise button rule, for a build agent

**Select area's rule, stated exactly enough to copy:** the button shows one of a fixed list of
sub-choices (for Select area: window/lasso/polygon). A click, while the tool the button belongs
to is **not currently active, performs whatever sub-choice is currently shown and enters the
tool — the shown sub-choice never changes on this click.** A click **while the tool is already
active** advances to the next sub-choice in the list and re-enters with it. There is no other
state to track — `mode === 'select-area'` at the moment of the click is the entire test
(`:33635`).

**Zoom to fit / Zoom Window does not yet follow that rule, because 'fit' is a one-shot action
and not a mode you can "already be in."** To make it follow the identical rule: the button must
not repaint its icon to "Zoom Window" as a side effect of firing "Zoom to fit" — that repaint is
the one visible thing happening on a first click that Select area's button never does. The
fix is to gate the icon flip (and the `setMode('zoom-window')` call) on the click being a
**second, consecutive** press of this same button, tracked the same way Select area tracks it —
by whether the tool is presently active — except here the tool being "active" has to be a
new one-shot flag (e.g. `zoomToolArmed`), since "fit" leaves no mode behind to test. Concretely:
first press with `zoomToolArmed` false → fire `zoomExtent(false)`, set `zoomToolArmed = true`,
**leave the icon showing "Zoom to fit."** Second press with `zoomToolArmed` true and nothing else
having intervened → **now** flip the icon to "Zoom Window" and call `setMode('zoom-window')`,
clearing `zoomToolArmed`. Any other toolbar action, mode change, or menu use in between clears
`zoomToolArmed` back to false, the same way `zoomToolShape` already resets to `'fit'` on exit
(`:15486-15488`) — reuse that same reset hook rather than adding a second one.

Net effect for the person at the mouse: press once — the view fits, nothing about the button
changes. Press again, right after — now you're in Zoom Window, and the icon says so. That is
"click twice in a row to get mode change," read the way I believe Tom meant "mode" — the
button's outward face, not the internal `mode` variable, which already changes on Select area's
very first click and is not what he was describing.

---

## Task 647 — instrument for "network intact, off screen"

**The two facts that decide this are already in the repo, and they point the same direction.**

OBSERVED (`dev/tom-review-queue.md:616-625`, Task 647): Tom's own framing pairs the alert with
Zoom to fit as the action, and flags Task 616's finding as the thing to weigh against any transient
instrument.

OBSERVED (`js/looped-network.js:47487-47488`, Task 704, Tom 2026-09-22): "**All** messages now need
to go through this messenger system" — and Task 691 (`dev/roadmap-closed-ids.md:632`) closed by
*replacing* a timed banner with a log "the user controls rather than a banner that leaves on a
timer." Tom rejected the timed-banner shape for messages generally, one day before this task's
ranking exercise, on the adjacent feature.

OBSERVED (`js/looped-network.js:47484-47487`): `#lpn_map_notice` is `position:absolute`, transient,
and explicitly NOT allowed to affect layout ("a transient must not change the fit, or every save
would re-zoom the map") — i.e. the existing notice strip is architecturally the row nobody is
looking at, the same row Task 616 measured MJH not seeing at 120 seconds.

**Recommendation: a persistent centred overlay on the empty map, not the notice strip, not the
Messenger.** Words, kept to Tom's economy: a two-line block —
"Your network is intact." / "[Zoom to fit]" — the button IS the second line, not prose beside it;
one tap does the job `zoomExtent` (already wired to the toolbar's Zoom to fit,
`js/looped-network.js:2253`) already does. No "off to the north-west" clause in v1: direction text
in 27 languages is real cost (CLAUDE.md's translation-price rule) for a payload an arrow can carry
free — see runner-up below.

**Why the overlay and not the notice strip or the Messenger:** the notice strip is disqualified by
its own doc comment (transient by architecture) and by Task 616's finding, twice-measured, on this
exact page. The Messenger is disqualified because it is a log of what ALREADY HAPPENED, opened by a
glyph the user must remember exists and chooses to open — this is a fact about the CURRENT state of
the view, always true until the user acts, and belongs where the emptiness is: centred in the one
thing on the page that IS empty. An overlay sitting where the drawing should be is not competing
with the drawing for attention the way chrome does — there is nothing to compete with. That is also
why it does not need to be loud: a plain box, no color-coded severity, because the state is neutral
information, not a warning.

**Show/hide rule:** compute after any pan or zoom settles (never mid-drag, matching the `viewShowsModel()` "at rest" discipline already used for the load-time case, Task 628,
`dev/roadmap-closed-ids.md:590`) — zero elements of the model intersect the current window. Hide the
instant that test fails again, including as a direct RESULT of the user's own Zoom to fit press, with
no fade and no delay: the moment the network reappears, the box has nothing left to say. Do NOT show
it for "only a sliver visible" (Tom already leans "probably not") — a sliver is not the same failure
mode as blank-equals-lost; a partly-visible network still answers its own question by being partly
visible, and a coverage-fraction threshold is a second number to tune and defend where a boolean
(zero vs. not-zero) is not.

**Phone (390px) / RTL:** the box centres on the canvas regardless of writing direction — it has no
inherent side. Button-first (Zoom to fit) reads fine centred in either direction since it is not a
sentence with a start and end, just a label. On a phone the notice strip and Zoom to fit itself
already survive at that width (`js/looped-network.js:47231`, mode hint goes `display:none` under
640px but the toolbar's own zoom control persists); the overlay should follow the same rule as the
toolbar's other overlays already do at small width — no new phone-specific case needed if it is
built as a variant of the existing overlay layer, not the flow layer the mode hint lives in.

**Ranked runners-up, one line each:**
1. Edge arrow/chevron pointing toward the off-screen network, badge-style at the canvas edge nearest
   the model's centroid — better than the overlay ONLY if Tom wants directional information kept
   (it can encode direction without new translated strings, using rotation), but it is a second new
   visual idiom the suite has never used, more code, and untested on RTL canvas edges; hold in
   reserve if he asks for direction back.
2. Highlighting the Zoom to fit button — cheapest, but fails Task 616's own lesson on its face: a
   highlight IS a transient mark on a row (the toolbar) that PCW and MJH already demonstrated they
   do not fixate on; it is the same failure mode relocated, not solved.
3. A notice in the Messenger strip — wrong tier entirely (see above); also silently satisfies nobody
   because the user never had a reason to open the log for a state, not an event.

**What would make me wrong:** if Tom's real objection on 2026-09-23 was to the SURPRISE of the blank
screen rather than to not knowing where the network went — i.e. if what he wants is to never reach
a blank state at all (Zoom to fit / Zoom Window always guaranteeing at least a sliver stays in view)
— then this is the wrong layer to fix it at, and the right move is upstream in the zoom-control
branch's own logic, not a new overlay. Ask him directly before shipping: "intact but off-screen,
told after the fact" vs "never let the fit produce a fully-blank result" are different fixes, and
only one of them was actually described in the 2026-09-13 quote this task is built on.

No shipped file touched.

---

## 2026-09-24 — the round of six: theming, offscreen-notice style, phone-button paradigm, select-all, Project1, File menu order

Answering `dev/tom-review-queue.md` R-211, R-227, R-202/R-203, R-207, R-208, R-213 in one sitting,
Tom's words quoted from that file. **No shipped file touched.** Full theming inventory and phased
plan written to `dev/theming-plan.md` (a new doc, per the invocation's own allowance); everything
else lives here.

### R-211 — theming, phased plan in `dev/theming-plan.md`

OBSERVED: zero colour design tokens exist (`css/engcalcs.css` has nine `--lpn-*` custom properties,
all layout, none a colour system); 303 hard-coded hex colours in that one CSS file; of 1,114 hex
literals across `js/*.js`, 1,025 are `js/lpn-ramps.js`'s colour-ramp DATA (out of scope — a ramp is
drawn content, not chrome) leaving under 90 real chrome-colour literals in JS; exactly one
`prefers-color-scheme` block exists, two rules, theming one component (`.lpn-example-card`) out of
at least nine independently-declared "box" styles (`.lpn-setbox`, `.lpn-propbox`, `.lpn-findbox`,
`.lpn-runbox`, `.lpn-libbox`, `.lpn-ffbox`, `.lpn-msglog-panel`, `.lpn-color-legend`,
`.lpn-dragpanel`). Tom is right that this forces discipline — there is currently none to force.

**Plan, phase-first:** Phase 1 (medium, 1-2 weeks) declares semantic tokens, consolidates the box
styles onto them, and adds a check that refuses a new hard-coded chrome colour outside an explicit
allow-list (`lpn-ramps.js` named as the one deliberate exemption) — no visible change, done-test is
a byte-identical screenshot before/after plus the new check passing. Phase 2 (small, only possible
once phase 1 is real) writes one dark token set under the existing `prefers-color-scheme` query,
excluding the map's own drawing ink by the same reasoning the example-thumbnail comment already
states (a network's drawing is data, like a printed sheet; theming it would make a shared screenshot
look like two different networks). Phase 3 (small) is the visible payoff: one Settings row
(System/Light/Dark).

**Storage:** SPECULATION-turned-OBSERVED by CLAUDE.md's own rule — a theme choice is a BROWSER
setting (`localStorage`, alongside `lpn_pane`/`lpn_setbox`), never a project setting, because it is
a fact about the reader's screen, not the model. No consent-text change: `dev/storage-rulings.md`'s
exemption test already passes an explicit preference with no gate (its own worked example is
`ec_language`), and `consent_body` (`lib/lang.ec.en.php:100`) names only the one-digit analytics
cookie today and needs no new sentence for this, exactly as it needed none for the other furniture
keys already shipped.

### R-227 — the offscreen-notice's "new style"

OBSERVED: `Looped-Network.php:633-637` (worktree `~/webdev/worktrees/feat-offscreen-notice/engcalcs`)
already reuses the suite's ONE existing warning palette — `background:#fffbe6;border:1px solid #a80`
— the same pair `#lpn_map_notice` (`Looped-Network.php:378`) and `#lpn_status`
(`Looped-Network.php:413`) use. So the colours are not new; what is new, and what I read as Tom's
actual objection, is the FORM: a centred, rounded-corner (`border-radius:4px`), padded
(`10px 16px`) card floating in the middle of the canvas with a button inside it — a shape that
matches none of the suite's existing "amber strip" notices (all thin, edge-anchored, `2px 6px`
padding, no radius, no button). Two colour roles are being asked to mean two different things with
the same paint: the amber pair means WARNING everywhere else it appears (a diagnostic, a lock, a
kept-message flag); this card's content ("Your network is intact.") is neutral, reassuring
information, not a warning, and painting it in the warning colour borrows a signal it does not
mean.

**Recommendation: do not invent a fourth notice shape and do not wait for theming.** Two moves,
independent of each other:

1. **Reuse `.lpn-panel`-style neutral chrome (the setbox/findbox/runbox family's plain white panel
   with a grey `#bbb`-class border, e.g. `.lpn-msglog-panel-empty`'s
   `background:rgba(255,255,255,.8);border:1px solid #bbb;border-radius:3px;padding:2px 6px`),
   NOT the amber warning pair — this is a wording/colour fix only, on the branch, before merge. It
   is small enough to make on `feat/offscreen-notice` directly rather than folding into theming.
2. **Fold the SHAPE (centred card with a button) into theming's phase 1**, because it is exactly
   the "one more independently-declared box style" the inventory above already counts, and phase
   1's whole job is stopping that count from growing. Recorded there rather than blocking this
   merge on it — a demo-week branch should not wait on a multi-week discipline project, but the
   next centred-card need (and there will be one — Task 616's own history shows this suite reaches
   for a new box shape under pressure more than once) should draw from the phase-1 panel primitive,
   not invent a fifth.

**Answer to "which existing style, so it can merge before theming exists":** the neutral
`rgba(255,255,255,.8)` / `#bbb` panel pair, not the amber warning pair. It should NOT wait for
theming to merge.

### R-202 / R-203 — the phone-app-button paradigm, and the hint that failed twice

**The hint (`#lpn_menu_cue`, `js/looped-network.js:37070-37096`, `css/engcalcs.css:1471-1486`,
string `lpn_menu_cue`) is my own 2026-09-10 recommendation from
`dev/app-chrome-postdivorce-recommendations.md` §F item 4** — a standing, dismissible, first-visit
arrow anchored at the toolbar's top edge, pointing up at File, explicitly designed NOT to repeat
the Hide-titles highlight's failure (a mark on a row nobody is looking at). MOD not finding it is
the SAME failure mode one layer up: the cue itself is small, quiet, monochrome text with a thin
blue arrow — dismissible chrome sitting where the eye already stops (the toolbar), asking the eye
to then move somewhere it demonstrably does not go on its own. **Tom's read — "a feeble attempt to
rescue an attempt that isn't working" — is correct, and I concur with retiring it rather than
patching it with a lightbulb glyph**, which would be a fifth iteration of the identical shape
(decorate the same underused row a little more) rather than a structural fix. Do not build the
lightbulb.

**On the paradigm question itself, with evidence.** CITED (own general knowledge of shipped
products, named): consumer and prosumer web apps that have moved away from a text menu bar as the
PRIMARY discovery surface converge on one of two shapes, neither of which is "no menu bar" —
(a) Figma's single app-icon menu (all File/Edit/View commands collapse under one icon-button in the
corner) paired with a prominent, always-icon TOOLBAR carrying the high-use tools, or (b) Google's
own Material Design filled/outlined "chip" buttons and bottom-navigation bars on mobile, where
every destination is a same-sized, same-shape, bright or outlined button with an icon, never a
plain text link. Google Sheets and Docs on desktop keep a conventional text menu bar AND a below-it
icon toolbar (the shape this page already has); their MOBILE apps drop the menu bar to a hamburger
and promote a bottom icon bar. **The pattern across all of them: nobody merges the genres — a
command-rich surface stays text, and the frequently-reached-for surface becomes uniform bright
buttons.** `dev/app-chrome-postdivorce-recommendations.md` §F already measured why: this page's
menu bar (5 items, 401px of ink) and toolbar (22 buttons, 1,260px) are structurally different
counts, and treating both as one paradigm was flagged there as "a genuine judgement-level tension...
worth one direct question to Tom rather than a unilateral pick." He has now answered it.

**What Tom is asking for reads as a genre unification, not a menu-bar redesign in isolation**: make
EVERY top-level control — menu-bar items AND toolbar buttons — a same-family button (solid blue or
rounded-outline blue), closing the "nav-list vs tool-palette" genre gap §F identified as the
strongest single cause of the menu bar reading as belonging to the site (MAH's own words) rather
than the app. This is a real, evidence-backed direction, not merely following fashion: it directly
answers §F's measured diagnosis (icon size, count, ink-width and GENRE all currently separate the
two rows) by removing the genre difference rather than trying to make the menu bar win an attention
contest it cannot win on size or count.

**Recommendation: preview it on a branch, and yes — it belongs inside theming's phase 1, not
beside it.** The blue accent colour, the pill/chip shape, the border-radius, and the "one button
style for every kind of pressable chrome" are exactly the token-and-one-component-style work phase
1 already does for panels; doing the button unification as a SEPARATE effort would build the same
kind of token twice. Concretely: a `feature/chrome-button-style` branch (name singular per
`dev/git-workflow.md`) that (a) gives every `.lpn-menubar-item` and `#lpn_toolbar button` the same
`.ec-btn` base — border-radius, one accent colour family, same height — merging the genre gap
without merging the DOM rows (§A's own finding stands: a literal one-row merge breaks below
~1750px, still true and untouched by this), and (b) is judged by Tom on a real render before any
theming work proceeds, since it fixes the token PALETTE's central colour choice, which everything
downstream in phase 1 would otherwise pick provisionally and re-litigate. **Do this preview before
starting theming's token declaration, not after** — the accent-colour choice this makes is exactly
`--ec-accent`, phase 1's own first token.

**Delete the hint:** yes, once the button-style branch ships (it is very likely made unnecessary by
the button style itself — a bright, obviously-pressable File button needs no arrow pointing at it).
Until then, leave `#lpn_menu_cue` running rather than removing it with nothing to replace it — a
small, known-weak instrument beats a gap, and MOD not seeing it is not evidence it helps nobody,
only that it does not help everybody.

### R-207 — select-all on focus, confirmed, specified

**Confirmed**, on the same grounds Tom names ("it checks out for me, and it was his natural
expectation") — this is the standard behaviour of a browser address bar and of ordinary desktop-app
property fields (Windows/macOS "select all text in this field when it gains focus" convention,
CITED as the general OS-level convention rather than one product's), and this page's own Properties
and Settings boxes are exactly that class of field: short, single-value, meant to be overwritten
whole, not edited character-by-character.

**Which inputs:** every `<input type="text">` and `<input type="number">` inside the Properties box
(`.lpn-propbox`), the Settings box (`.lpn-setbox`), the Find and replace popup, and any other
one-line field outside spreadsheet mode (ID prefix boxes, curve-point single fields when NOT inside
the table, the new-project wizard's text fields). **Search boxes** (Settings search, Find's own
query box) — include; a search box is overwritten-whole exactly like a property field. **Not
`<textarea>`** — Notes/Description fields are edited incrementally (a sentence appended to existing
text), and select-all-on-focus there would delete a paragraph on an accidental Tab, which is the
opposite of the courtesy this row is trying to add.

**Trigger:**
- **Tab focus and programmatic focus** (a dialog opening and calling `.focus()` on its first field):
  call `.select()` in the plain `focus` event handler — no conflict to resolve, nothing else is
  moving the caret at the same instant.
- **Mouse click:** the click's own native behaviour places a caret at the pointer, which fights a
  `focus`-handler `.select()` unless sequenced correctly. Standard fix (the same one browsers use
  for their own address bar): on `mousedown`, check whether the target is ALREADY
  `document.activeElement`; if it is NOT, call `preventDefault()` on the mousedown (stopping the
  browser's own click-to-caret) and do the focus + select programmatically. If it IS already the
  active element, do nothing special — let the click place the caret normally.
- **Second click in an already-focused field:** by the rule just above, this is the "do nothing
  special" branch — the browser's own default caret-at-pointer behaviour applies, exactly matching
  the address-bar convention Tom is describing (first arrival selects all; a further click inside
  an already-focused field just moves the cursor).

**Exclusion:** any input that is a spreadsheet-mode table cell (the Tables pane / `feat/table-editing`
work — identify by containment, e.g. inside `#lpn_table_pane`/whatever wraps the pane's editable
cells, or by a dedicated class such as `.lpn-cell-input` if the table editor already tags its inputs
that way) is explicitly OUT of this behaviour — a spreadsheet cell's own convention (typing replaces
the cell outright without needing `.select()`; Enter/Tab navigate rather than edit-in-place) is a
different, already-decided model and must not be touched by this change.

### R-208 — the empty Project1 tab

**Recommendation: open Project1 as an empty WGS84 project viewing Downtown Novato Center, not a
funnel screen.** Reasons, weighed against the funnel alternative:

- **No new interstitial chrome.** A "choose gallery or New project" screen is itself a fifth thing
  competing with the drawing for attention, on the exact page whose diagnosed defect (Task 616) is
  already too much competing chrome — building a wall to fix a different first-visit complaint would
  cut against the whole thrust of this brief.
- **It directly fixes the reported defect, not just its symptom.** The complaint is specifically that
  attaching the world map ERRORS on the schematic default — that is a coordinate-system problem
  (Project1 has no CRS), and making Project1 geographic from birth removes the error at its source
  rather than routing the user around it.
- **The existing empty-state gallery (`#lpn_empty_hint`, `Looped-Network.php:613`,
  `showExamplesOverlay()`) is UNCHANGED by this** — its condition is "no elements," not "no
  coordinate system," so a first-time visitor still sees the examples gallery overlaid on top of
  the (now-geographic) empty canvas exactly as today. The two fixes stack rather than compete: the
  gallery still offers "start from an example"; the map underneath it now actually accepts a
  background image if the visitor closes the gallery and tries anyway.

**Where a build agent should look:** the true first-visit path bypasses `newProject()` entirely —
`js/looped-network.js:33296-33298` (`if (!indexEntry(library.openId)) { var firstId =
newProjectId(), firstName = nextProjectName(); ... }`, inside `init()`) is where Project1's `doc`/
`project` state is actually born, not `newProject()` (`:27148`), which only fires for the SECOND and
later tabs. `newProject(coords, crs)` already has the geographic branch to imitate
(`:27176-27182`: sets `project.coords = LPN_COORDS_GEO`, calls `geoHomeView()` for
`pendingView`/`pendingViewFor`). `geoHomeView()` (`:3844-3855`) and its constant `LPN_GEO_HOME =
{lon:0, lat:0}` (`:3843`) currently point at the middle of the Atlantic at world zoom — **do not
repoint `LPN_GEO_HOME` itself**, which would move every wizard-created blank geographic project
to Novato and surprise a user who explicitly chose "start blank, geographic" from the New Project
box; instead give the first-visit path (`:33296-33298`) its OWN pending view (Downtown Novato
Center's lon/lat, at a street-scale zoom rather than world zoom — the exact numbers are whatever
Tom's own Mapbox/Nominatim search for "Downtown Novato Center, Novato, CA" returns) and its own
`project.coords = LPN_COORDS_GEO` assignment, parallel to but independent from `newProject()`'s.

**Also touches, and needs deciding alongside the code change:**
- **`project.basemap` default** for Project1 specifically needs a value (OSM street tiles, per
  CLAUDE.md's ungated default) or the geographic canvas shows nothing behind the empty grid — a
  geographic project with no basemap set is not obviously better than a schematic one for a
  first-time viewer.
- **The wizard's own defaults are untouched.** New Project's radio choice (R-209's "Coordinate
  system" wording) stays whatever it is today — this changes only the IMPLICIT, no-choice-made
  first tab, not the explicit path through the wizard.
- **The "attach world map on schematic project" error path itself stays** — it still needs to exist
  and still needs to be correct for any project a user explicitly makes Local/schematic through the
  wizard; this fix only stops the error from firing on the one project nobody chose to make
  schematic.

### R-213 — Convert coordinates as… in the File menu

OBSERVED, `js/looped-network.js:32018-32096`: the current File menu build is one array — New
project, Open, Open example, **Convert coordinates as…** (third, with its own three-paragraph
comment justifying that position as "the fallback, listed after the two doors people reach for
first"), Import surveyed points, Import EPANET, Export EPANET, Import libraries — then, after a
`{ separator: true }`, the second block: Save, Save as…, Save all, Revert, another separator, Close.

Tom's ask is specific and small: move Convert coordinates as… to directly after Save as…. **Doing
this literally argues against itself on the menu's own stated logic** — the surrounding comment
block explains at length why Convert coordinates as… sits where it is now (third, "below both rows
it rescues," Open and Open example), and every one of the six rows around it that stays in the
first block does so because they all share one property Save/Save as do not: they end in a NEW TAB
(a project switch) rather than acting on the one already open. Convert coordinates as… is exactly
that kind of row — it always opens a fresh project from a file, never touches the one on screen —
so moving it into the Save block groups it with rows about a DIFFERENT verb (writing the current
document out) rather than the ones it shares an outcome with.

**Specifics, if Tom still wants the move after that:**
- **Position:** immediately after the `Save as…` row (`:32096`) and before `Save all` (`:32106`) —
  "directly after Save as…" read literally, not after the whole Save/Save as/Save all/Revert
  cluster.
- **No new separator around it.** A lone command wedged inside an unbroken Save-family block would
  read as a fifth member of that family; Tom's own reasoning for the move ("there is nothing else
  about converting, and it's not about importing or exporting") argues it should stand apart, which
  a bare row (no separator on either side, just its position) already achieves without adding a
  bar that then needs justifying to a translator asking "why is this file split into four groups."
- **Label unchanged** — "Convert coordinates as…" already carries its own meaning; nothing about
  its neighbours changes what the row itself needs to say.
- **What is lost:** the comment's own "third, below both rows it rescues" placement, which read
  Convert coordinates as… as a FALLBACK from Open/Open example specifically. Moved beside Save as…,
  it instead reads as a sibling of "ways to end up with a file," which is a real, defensible framing
  — but a different one, and the code comment at `:32018-32041` needs rewriting to state the new
  reasoning rather than leaving the old one to contradict where the row now sits.

**My own read, offered since asked "any specifics" rather than "do it":** I would leave it where it
is. The existing three-paragraph justification is not decoration — it argues from the row's actual
behaviour (does it open a new tab, yes; does it act on the document on screen, no), and Save as… is
squarely in the second category. But this is a small, reversible, single-menu change with no
translation cost beyond nothing (label unchanged), so if Tom's felt sense after using the app is
stronger than the written argument, moving it costs little; the placement above is exactly how to
do it with the least collateral damage to the rows around it.

No shipped file touched.

## 2026-09-25 — Tables pane heading: sort vs select vs move vs hide (feat/table-editing)

**The bug under the complaint.** `paneStartColDrag()` (the branch on a SELECTED heading) never
calls `ev.preventDefault()` before attaching its mousemove/mouseup listeners — unlike
`paneStartColResize()` and the sibling `paneStartHeadSelDrag()` path, which both do.
OBSERVED: js/looped-network.js:21212-21226 (function body), vs. the guarded call site at
js/looped-network.js:21416 (`if (paneHeadSel(spec).indexOf(c.key) !== -1) { paneStartColDrag(spec,
c.key, ev); return; }` — no preventDefault on this branch, only on the sibling one three lines
later). This is very likely why Tom could not get a column to drag: the browser's native
mousedown handling (focus/press ring, and on a `<button>` whose row runs into adjacent `<th>`
text, sometimes drag-select of neighboring cell text) fights the custom drag. **Fix this line
first, regardless of anything else below** — it is a one-line, zero-cost repair of a real defect,
not a design change.

**Does `user-select: none` on the heading fix it?** Tom's suspicion is half right. The sort label
is already inside a `<button>` (js/looped-network.js:21386), and buttons suppress native text
selection in every evergreen browser by default — so the heading TEXT was never really the
draggable culprit. OBSERVED: css/engcalcs.css has no explicit `user-select` rule on
`.lpn-pane-sort`. Add one anyway (`user-select: none` on `.lpn-pane-sort` and `.lpn-pane-table
thead th`) as cheap insurance against a drag that overshoots into a neighboring `<th>`'s padding —
but it is not the fix for "can't drag"; the missing `preventDefault()` is.

**Survey of established grids.** CITED, from documented/observed behavior of each product:
- **Excel / Google Sheets**: clicking a header never sorts. Sort lives in a separate command
  (Data > Sort, or the AutoFilter dropdown arrow). A plain click on the header selects the whole
  column; Sheets' own keyboard equivalent is Ctrl+Space with a cell in that column focused. This
  is how spreadsheets avoid this exact conflict — sort and select are never on the same click.
- **AG Grid**: click header = sort; the *same* header is also the drag handle for column reorder,
  distinguished by movement distance — a press that never leaves the header is a sort, a press
  that travels is a move. This branch already uses that exact distinction (click with no drag =
  sort; drag = select or move, gated on `spec.headDragged`). A separate hover-revealed icon
  (angle/menu glyph, only rendered on `:hover`, no layout width cost) opens AG Grid's column menu
  for pin/autosize/hide.
- **MUI DataGrid**: click header sorts; a hover-revealed sort caret hints sortability before the
  click; a separate "⋮" icon (also hover-revealed) opens a menu with Sort, Filter, Hide column,
  Manage columns.
- **Airtable**: no click-to-sort at all — clicking a header opens its field menu (edit, sort, hide,
  duplicate); reordering is a drag on the header.
- **QGIS attribute table**: click header sorts (toggles asc/desc, same as this branch); right-click
  offers "Hide column"; a separate **"Organize columns"** dialog offers checkboxes for
  show/hide plus reorder — the closest existing precedent for Tom's "Manage columns" idea.

**Recommendation.** Keep this branch's existing click/drag-distance split — it already matches
AG Grid's proven resolution and needs no redesign. Do not zone the heading cell into a "text
sorts, margin selects" split (Tom's own tentative idea): no surveyed grid does this, a boundary
inside a heading this narrow (CLAUDE.md, "width is king") has no visible edge, and it doubles the
discovery burden instead of resolving it. Reject it explicitly if re-proposed.

Instead, three additions, cheapest first:
1. **Fix the missing `preventDefault()`** at js/looped-network.js:21416 — the actual drag bug.
2. **Add "Show all columns" to the existing hide/show context menu**, shown only when at least one
   column is hidden, alongside the per-column "Show {col}" entries already there
   (js/looped-network.js:22952-22958). Do not reuse the filter's "Show all" string
   (`lpn_pane_filter_clear`) — it means something else (clear the row filter) and appears in the
   same UI region; reusing it across two different commands on the same table would be the exact
   kind of reuse CLAUDE.md's label-normalization rule forbids ("reuse stops at sentences," and this
   is two different actions, not one label two places).
3. **Add a hover-revealed "⋮" icon at the trailing edge of every heading** (no layout width; drawn
   absolutely over the grip's margin, visible only on `:hover`/`:focus-within`, same treatment as
   AG Grid's and MUI's column-menu glyph) that opens the *same* context menu right-click/long-press
   already opens. This is the fix for "I honestly don't know [about] a grab cursor somewhere" —
   it gives desktop users a visible, clickable affordance for Hide/Show/Manage instead of requiring
   they already know to right-click, while leaving long-press as the touch equivalent unchanged.
   Add one new menu item, **"Manage columns…"**, opening a small dialog: one row per column
   (including hidden ones), a checkbox for Show, and up/down reorder buttons — this is the touch
   and keyboard path for reorder and multi-hide that the mouse-drag gesture does not cover
   (paralleling QGIS's Organize columns).

**Cursors, stated plainly** (mostly already correct, OBSERVED css/engcalcs.css:2566-2568):
sort button = `pointer`; a selected heading = `grab`, `grabbing` while held; resize grip =
`col-resize`; the new "⋮" menu glyph = `pointer`. No new cursor is needed.

**Keyboard.** Tab reaches each heading button; Enter/Space already sorts (native button behavior).
Add Ctrl+Space (a cell focused in that column, or the heading itself focused) to toggle that
column into the selection, matching Google Sheets' own shortcut (CITED) rather than inventing one.
Column reorder and hide/show by keyboard both route through the new "Manage columns…" dialog
(item 3 above) rather than a bespoke arrow-key drag — nobody surveyed ships keyboard column-drag,
and a dialog with ordinary Tab/Space/Up/Down controls is the accessible answer for free.

**Touch.** Long-press already opens the hide/show menu (unchanged) — add "Show all columns" and
"Manage columns…" to it, same as desktop. Do not attempt touch drag-to-reorder or drag-to-select:
it competes with page/pane scroll and no surveyed grid solves that well on a narrow heading, so
route every touch column operation through the menu and the dialog.

**New English strings needed** (plain American English, no em dashes):
- `lpn_pane_show_all_cols` = "Show all columns"
- `lpn_pane_manage_cols` = "Manage columns…"
- `lpn_pane_manage_cols_title` = "Manage columns" (dialog title)
- `lpn_pane_manage_cols_show` = "Show" (checkbox column heading in the dialog)
- (Optional, only if the dialog needs empty-state text) `lpn_pane_manage_cols_hint` = "Check a
  column to show it. Drag or use the arrows to reorder."

**Rejected alternative, most likely to be re-proposed**: splitting the heading cell into a
text zone (sorts) and a margin zone (selects/drags). Loses because: (a) no surveyed grid does it —
each resolves the same conflict with either a movement-distance threshold (AG Grid, and this
branch already) or by taking sort off the plain click entirely (Excel, Sheets, Airtable); (b) a
column this narrow ("width is king," CLAUDE.md) has no room to show the boundary, so the split
would be undiscoverable by definition; (c) it does not fix Tom's actual failure, which is the
missing `preventDefault()`, not a click/drag ambiguity.

Provenance: bug location and current behavior are OBSERVED against
`js/looped-network.js` and `css/engcalcs.css` on branch `feat/table-editing`
(worktree `/home/haws/webdev/worktrees/feat-table-editing/engcalcs`) as of 2026-09-25. Grid
conventions (Excel, Google Sheets, AG Grid, MUI DataGrid, Airtable, QGIS) are CITED from general
product knowledge, not fetched fresh this session — flag for a follow-up web check before this is
built if any single claim needs to be load-bearing.
## Task 690 — Ctrl+Enter fill, endorsement read (feat/ctrl-enter)

**Question:** does an invisible keyboard chord deserve a place in this suite's hierarchy, and is
its discovery handled.

**What's actually added, OBSERVED (`js/looped-network.js:24568-24634` diff; `Looped-Network.php:1834`
diff; `lib/lang.ec.en.php:909-912,2256` diff):**
- One new branch in `paneHandleKey()`. No new DOM, no button, no menu row, no toolbar icon, no
  tooltip on the cell or the selection box. Zero chrome.
- One new language key, `lpn_pane_ctrlenter_filled`, text identical to `lpn_pane_filled` minus the
  word "down" — a real but small translation cost (27 languages, one short string) justified
  because the semantics differ: this fills the selection with the anchor's value, `lpn_pane_filled`
  fills DOWN from the top row. Reusing the old key verbatim would have misdescribed the action.
- Discovery is exactly one instrument: a row added to the existing "Table keyboard shortcuts" Notes
  table (`lpn_notes_7_def`), alongside Ctrl+D, Ctrl+C, Ctrl+A, which were already there undocumented-
  elsewhere. Same instrument, same place, no new one invented.

**Why this is a different case from the menu-bar hierarchy problem (SPECULATION, reasoned from the
brief's own framing):** the four-bars problem is about a FIRST-TIME reader's eye on a page they did
not choose to specialize in — a civil engineer opening the suite cold. The bottom-pane table editor
is a surface a person has already committed to as a grid, and Ctrl+Enter is not an invented gesture:
it is Excel's and Google Sheets' own binding for "fill selection with active cell, keep selection"
(CITED: Microsoft Excel and Google Sheets both bind Ctrl+Enter to this in every current version — I
did not verify against a written Microsoft/Google source in this session, so treat the specific
citation as SPECULATION even though the behavior is widely known; the spec document itself asserts
the same match). A person who already knows the chord from a spreadsheet gets it for free; a person
who does not, gets it from the same Notes table that already documents Ctrl+D, one row below.

**On the "skipped N cells" notice:** reuses the fill-down notice's shape exactly
(`"Filled {n} cells. {skipped} were not changed."` vs `"Filled down {n} cells...")`. Consistent
verdict-string convention already established in this file; no marker word, states the count. Reads
fine. No objection.

**Verdict: ENDORSE, no change requested.**
This is the cheapest possible feature in hierarchy terms — it costs one row in a help table already
proven to be read by SOMEONE for Ctrl+D (no counter-evidence it isn't), one short translated string,
and adds not one visible pixel of new chrome to a page (`lpn_`) whose whole argument against chrome
is that every pixel competes with the drawing. The invisible-chord risk this suite has real evidence
against (menu bar, PCW/MJH) is a risk to FIRST-CONTACT discovery of NAVIGATION. This is a productivity
accelerator for a returning power user already inside a table, discoverable by convention-transfer
from Excel/Sheets and, failing that, by the same Notes table Ctrl+D already relies on. I would not
ask for a first-use toast, a highlighted row, or any teaching beyond what Ctrl+D already gets — adding
one now would be inconsistent (why teach this shortcut harder than its sibling) and is exactly the
kind of transient-highlight instrument this repo's own evidence (the 120-second Hide-titles mark)
already shows doesn't work on a person who isn't looking at that row.

Provenance: OBSERVED for all diff claims above; SPECULATION for the Excel/Sheets citation strength and
for the analogy to the menu-bar case; no external CITED source verified in this session.

---

## 2026-09-28 — Task 738: the vanishing row (Find/Filter-in-table, standing vs. transient)

Tom asked whether the filter's live re-evaluation should be a toggle-able "Filter actively" state
next to the Filter in table button, so a row edited out of compliance can be kept (snapshot) or
dropped (standing) at will.

OBSERVED (`js/looped-network.js:22559-22593`): the filter is already standing/live by construction,
not by accident. `paneFilters` stores the query as TEXT per table id; `paneTableElements()` calls
`paneFilterKeys()` → `findSelectByQuery(q)` fresh on every read, so an edit that moves a value out
of the query's range removes the row the next time that table redraws — no separate "re-apply"
step exists to skip. This is the SAME shape of decision CLAUDE.md already rules on for Calculate
results (`dev/lpn-rulings.md:14-20`, quoted in CLAUDE.md's `lpn_` section): *"Recalculate OFF means
a snapshot, never hide or delete... Stale results stay on screen until Calculate or a deliberate
Clear."* The filter took the opposite answer to the identical question and nobody argued it either
way — Task 597's comments (`js/looped-network.js:18946-18974`) discuss WHICH tables a compound
query reaches, never whether a match, once shown, should survive an edit that breaks it.

OBSERVED (`js/looped-network.js:22550-22554`, `:23356-23380`): there is already a per-table
visible cue, and it already sits in the right place. `paneFilterBanner()` renders a line ABOVE the
rows — "Filtered by {q}. Showing {n} of {all}." — plus a "Show all" clear button, every time the
table is drawn. The comment at 22550-54 states the reasoning that got this right the first time:
a filtered table "SAYS what it is filtered by... above the rows, with the way out beside it,"
because a view that hides rows silently is the whole risk. That is the correct instrument — state
of a per-object property shown ON the object, not on a control somewhere else — and Tom's proposed
toggle would abandon it for no gain.

**Reading:** the vanish is not really a "which mode" bug, it is a "no warning at the moment of
loss" bug. The banner already tells you AFTER the fact that you're seeing 3 of 12; it never marks
the row that just left. A toggle next to the Filter in table button does not fix that — it sits far
from the row, and by Tom's own proposal it "sleeps on close" of the Find box, i.e., it goes out of
view at exactly the time (continued editing, Find box closed) a stray edit would cause the silent
vanish he is complaining about. Putting the state on a distant, foldable control is the identical
hierarchy mistake as the menu bar this seat was hired over: the fact that matters is displaced from
the place the reader is looking when it becomes true.

**Recommendation (ranked #1 in wishlist):** no new toggle, no new control. Change the FILTER
ITSELF to snapshot-by-default, matching the Recalculate convention already in force for this exact
page: an edit that breaks a match keeps the row visible (dimmed or otherwise marked, reusing
whatever visual language Verdict/marker rows already use — CLAUDE.md's "leads with ✓ or ⚠" is the
wrong symbol here but the same "the row itself carries the fact" instinct is right) until the query
is re-run — clicking Filter in table again, or the existing "Show all" control, which could gain a
sibling "Refresh filter" action. This costs zero new controls and zero new translated strings if the
existing banner text is reused/extended; it costs one small behavior change in `paneFilterKeys()`
(a filter list that was already computed once, retained, and re-diffed rather than recomputed fresh
every redraw) plus a row-level "no longer matches" mark, which is the only genuinely new pixel.

If Tom still wants an escape hatch for "no, I want it to actually vanish, ruthlessly, live" — that
control belongs on the SAME banner, not the button, worded as a per-table property exactly like the
filter query itself already is (`paneFilters[id]`), because the filter's liveness is a fact about
THAT filter, not a global session setting, and a compound query can reach several tables at once
(`applyTableFilter()`, `js/looped-network.js:19056-19071|`) that a single button-side toggle could
not speak for individually.

Provenance: OBSERVED for all code citations above. SPECULATION for the "reuse Verdict-style marker
language" suggestion — no existing dimmed/no-longer-matches row style was found in this codebase to
point to; this is my own inference from the suite's marker-string convention, not a found precedent.

---

## 2026-09-29 — Task 738: standing vs. snapshot filter, a hierarchy reading

The prior entry (2026-09-28) recommended snapshot-BY-DEFAULT with no new toggle. Tom's own
follow-up brief (quoted in the 2026-09-29 task) chose the opposite shape — standing stays default,
a toggle adds snapshot as an opt-in — so this entry works inside HIS decision rather than
re-arguing default-snapshot; wishlist item 48 is marked superseded rather than deleted.

OBSERVED `js/looped-network.js:22702-22716`: the filter is architecturally a single stored QUERY
STRING per table (`paneFilters`), re-asked against `findSelectByQuery()` on every draw — deliberately,
per the comment's own rationale (*"a snapshot of ids would be a report about a network that has moved
on"*). Tom's ask does not overturn that default; it asks for an opt-in second mode that pins the row
SET (not the query) at click time. The two modes need different storage: standing keeps the string
live; snapshot needs to capture and hold `keys` (the `group:id` map `paneFilterKeys()` already builds)
at the moment "Filter in table" is pressed, then union it with the live match set (row still shown if
either the frozen key list OR the live query still admits it — a row that newly starts matching after
snapshot should still be a defect to think through, but is not this task's question).

**Naming — reuse over invention.** OBSERVED CLAUDE.md: *"Recalculate OFF means a snapshot, never hide
or delete. Stale results stay on screen..."* — this suite already teaches the visitor the word
**Snapshot** for exactly this shape of behavior (something stays visible after it stops being current).
Tom's own proposal used the word. There is no EPANET precedent for a filtered-table freeze (its Map
Browser has no live-updating table at all), so "EPANET-first" has nothing to defer to here — the
correct instruction is "house-first": don't invent a second word for a concept this app already named
once. Recommend the toggle be labeled **Snapshot**, not "Freeze", "Pin", "Hold" or "Lock" (all
plausible, none already load-bearing here).

**Where it sits.** `buildFilterRow()` (`js/looped-network.js:19160-19177`) builds one row:
`[Find] [Filter in table]`. Recommend the Snapshot control lands in that same row, immediately after
"Filter in table", as a checkbox with the single-word label "Snapshot" and an `.ec-help` tip (per
CLAUDE.md's `ecTipLabel()` rule — one `?`, the tip carries the explanation, never the title
attribute). Same row = read as a modifier of the button before it, not a new feature; a checkbox
below or in a separate popup section would read as an independent setting and cost more attention
than the feature is worth. Left it unchecked-by-default so the shipped, argued-for standing behavior
is unchanged for everyone who never touches the toggle — the cheapest possible move, cost-wise, is
"add one checkbox," not "change default behavior."

**Marking a row that stopped matching.** Two existing opacity conventions in this repo, not proposals:
OBSERVED `css/engcalcs.css:962` `.lpn-inactive { opacity: 0.3 }` (map symbols for OFF elements) and
`css/engcalcs.css:3133` `.lpn-dim { opacity: .7 }` / `:3434` `.lpn-set-row` at `.8` (settings-pane
secondary text). `.lpn-inactive`'s 0.3 is calibrated for a symbol glanced at on a map, not for a data
row a reader may still want to read the numbers off of — recommend a NEW row-level class at `.7`
(matching `.lpn-dim`, the closer precedent since both are "still present, still readable, now
secondary") rather than reusing `.lpn-inactive` at 0.3, which would make the very numbers Tom wants to
compare hard to read. Opacity alone fails print and fails anyone relying on the row's numbers rather
than its color, so pair it with a leading glyph. OBSERVED CLAUDE.md: *"Verdict strings lead with ✓ or
⚠, never a marker word."* Recommend the row's own ID cell (already carrying `findRowId()`-style text)
gets a leading `⚠` on a no-longer-matching row, with the tip carrying the sentence — reusing a mark
this repo has already taught means "something changed, look here," not inventing a new glyph
vocabulary for one feature.

**The count.** OBSERVED CLAUDE.md: *"a filtered table SAYS what it is filtered by, in the query's own
words, above the rows"* — `findFilterRowText()` (`js/looped-network.js:19112-19119`) already renders
that receipt banner, `{table}: {n} of {all}`. Recommend the "no longer match" count rides in THAT same
banner as a third clause when Snapshot is on and the count is nonzero (e.g. a new key
`lpn_find_filter_snapshot_note` = `'{n} no longer match.'`, appended), rather than a second banner or a
badge floating near the checkbox. One receipt, one place a reader already checks after filtering, is
cheaper in both translation cost (one key, not a UI region) and reading cost (no new place to look)
than a standalone counter.

**Crowding.** The find popover is narrow (`padding:40px 8px 8px`, `.lpn-findbox`). A second full-width
control below the filter row would compete with the query builder above it for the box's limited
height; a checkbox appended to the existing one-line filter row costs no new vertical space at typical
widths and only wraps at the box's narrowest, which the row's two buttons already risk doing in
long-word RTL languages — not a new failure mode, an existing one inherited.

**Ranked, if only one thing ships before demo:** ship the Snapshot toggle + row dimming class first
(the visible defect Tom named); the ⚠ glyph and the banner count are the second and third increments
and can trail without leaving the first change silently wrong — a dimmed-but-unmarked row is at least
visibly DIFFERENT from a live row, which is most of the fix.

## 2026-10-03 — Keyboard access to the menu bar (consult, `feat/keyboard-menu`)

**Mnemonic that opens a menu.** Recommend Windows/Linux Alt+Shift+letter, macOS Ctrl+Option+letter, matched on `e.code` (KeyF), never `e.key` (Option types glyphs). CITED: Google Docs Help "Keyboard shortcuts for Google Docs" (support.google.com/docs/answer/179738): Alt+Shift+F opens File in Docs/Sheets on Windows; Alt+F suffices only in Chrome (a hijack of Chrome's own menu) — via computerhope.com summary of the same. Alt+/ is Docs' menu search. Rejected Ctrl+Shift+letter: SPECULATION from memory of Chrome's shortcut list (not re-fetched), Ctrl+Shift+W (close window), N, T are browser-reserved and page-uninterceptable, and Tom's own "Water" letter is W. Alt+Shift+letter is also the HTML `accesskey` chord Firefox uses on Windows, so it is the least surprising to Firefox users. SPECULATION: Windows' Alt+Shift layout-switch fires on modifier release with no letter, so should not collide.
**Existing page keys.** OBSERVED js/looped-network.js:53286-53292 (worktree): unmodified single letters (LPN_TOOL_KEYS) set drawing modes outside text entry, so a menu mnemonic MUST be modified; :53251 Ctrl+Z undo; :37066 menu-nav handler already ignores any ctrl/alt/meta key, so the new chord needs its own listener ahead of it.
**Underlines.** Recommend: hidden until keyboard mode (chord pressed, or F10), a key badge rather than an underline because underlines fail in non-Latin scripts and RTL. SPECULATION: Windows' own "hide keyboard indicators until Alt" default is the convention being followed; not looked up.
**In-menu mnemonics.** Deferred; type-ahead on the shown label instead (WAI-ARIA APG menu pattern, from memory, not re-fetched). SPECULATION.
**Not found / not checked:** epanet-js app, Figma, VS Code web, Photopea, Office on the web behaviour — no evidence gathered this session; do not cite them for this decision.

## 2026-10-03 — Tips and the word "selection": the deep audit (`chore/ida-tip`)

Tom's brief: a studied strategy for disambiguating the map selection set from menu choices, and an
audit of tip pollution (Gemini's "hover maps", the persistent status bar, click-to-open, one `?` per
box, "is this really helpful?", delays in master styles). Full audit and the 8 decisions for Tom:
`dev/tip-and-selection-audit.md`. This entry keeps only what a later invocation must not re-derive.

**The finding that reorders the brief.** OBSERVED (`lib/lang.ec.en.php`, regex over all keys): 95
keys, 119 hits for select/choose/pick/highlight, 87 on `lpn_`. About 80% of hits (53 of 66) already
follow "select = the map set, choose = an option". The real defects are 11 strings plus the five
Fire flow strings that carry BOTH senses in one sentence (`lpn_ff_no_selection`: "Select junctions
or select the All option"). OBSERVED (`git show feat/demand-scaling:lib/lang.ec.en.php`): that
branch already repaired it ("Select junctions or choose All junctions"), while `feat/criticality`
says "Choose one on the map" (wrong side). The three tools are not parallel today; the Demand
scaling wording is the pattern.

**Recommendation: keep Select/Selected/the selection for the map set; Choose/option for lists;
a sentence needing both says WHERE ("on the map"). Reject "Highlighted".** CITED: Microsoft Writing
Style Guide, "select" (learn.microsoft.com/style-guide/a-z-word-list-term-collections/s/select):
"Don't use highlight or pick as a synonym for select"; the marked items are "the selection".
CITED: same guide, "Describing interactions with the UI": "Choose" is for an option by preference.
Honest limit, volunteered: that page also says *select* for menu items, so Microsoft does not split
the verb as cleanly as I propose. CITED: EPANET 2.2 manual (Select Object/Vertex/Region/All);
AutoCAD Help, SELECT command ("selection set"). OBSERVED: "highlight" already means a transient
flash on this page (`lpn_tip_labels_draggable`; Task 616's Hide-titles highlight), so Tom's
candidate re-creates the collision. OBSERVED (shipped files, 7 languages): es, pt, fr have a clean
verb pair (seleccionar/elegir, selecionar/escolher, sélectionner/choisir); tr, de, ru do not (one
root); zh half (选中/选择). So the English split cannot be the only defence; "on the map" is.
`pt` already split the Fire flow sentence unprompted.

**Recommendation: do NOT build the persistent status strip.** CITED: Microsoft Learn, Win32 UX
guide "Status Bars (Design basics)" (fetched 2026-10-03): "Don't use the status bar to explain menu
bar items. This help pattern isn't discoverable"; "status bars are easy to overlook... many users
don't notice status bars at all"; "Users should never have to know what is in the status bar"; for
how to use a control, "display the information next to the associated control"; novice users are
generally unaware of status bars. That is Tom's conditioned habit, and the guideline that retired
it. OBSERVED: PCW and MJH never saw the menu bar; MJH did not see a 120 s highlight (ROADMAP:1474,
Task 616): a mark on a strip nobody is looking at is the wrong instrument, and a bottom strip is
one by construction. SPECULATION: not tested with a reader. What survives of his instinct: a
description line INSIDE the open menu popup (the eye is already there), not at the window edge.

**Delivery, not copy, is the pollution.** OBSERVED: 268 `lpn_*_tip` keys; median 24 words; 90 over
30; 30 at 45+; 108 ruled by Tom on current text (`dev/english-key-rulings.json`). My one-pass sort:
~71% helpful, 12% restate the label, 3% legitimate names for icon-only controls, 2% filler, 11% too
long. Bootstrap's 200 px tooltip width (OBSERVED `css/vendor/bootstrap.min.css`
`--bs-tooltip-max-width`) turns a 92-word tip into a box 200 x 554 px in a 900 px window (MEASURED,
Chromium, 2026-10-03). First move if only one: widen it to 22 rem (one CSS line): MEASURED 352 x
302 px. Also MEASURED: only 28 tip-bearing elements are on screen at 1400 px (7 on a 390 px phone)
and ONE visible `?` glyph; the drawing is 87% of the window (86% phone); pressing Esc leaves a
tooltip up (fails "dismissible"); the project tab strip and the transport's step/speed still use
native `title=` (not `initTips`). Three tip affordances coexist: label+`?`, control title, and
(Fire flow / Criticality / Demand scaling rows, `ffRow` `js/looped-network.js:57318`) a label with a
title and NO glyph, which breaks CLAUDE.md's "exactly one ? per label". Also OBSERVED: `setIconLabel`
joins `{name} — {tip}` (`js/Calculators.lib.js:798`), so Undo's tip prints "Undo — Undo the last
change."; and the `×` close buttons carry bare native `title=` (20 in `Looped-Network.php`), the only
tips that bypass `initTips`.

**Delays.** OBSERVED: the tooltip delay is one literal, `js/Calculators.lib.js:107` (show 500, hide
100), plus the same 500 repeated for long-press at `:172`. CITED: Microsoft Learn "Tooltips and
Infotips": Initial 0.5 s, Reshow 0.1 s, Removal 5 s: the values already match Windows. They cannot
live in CSS (Bootstrap takes JS options); they can be READ from an `--ec-*` variable. Ten other
timers are hard-coded in `js/looped-network.js`, four of them the same unnamed `300`.
CITED (not read at source): WCAG 1.4.13 (dismissible, hoverable, persistent). OBSERVED
`css/engcalcs.css:434` `.tooltip { pointer-events: none }` means a tip cannot be hovered
(MEASURED: computed `none`), so it fails "hoverable" and, with Esc leaving it up, "dismissible".

**Not found / not checked:** no reader was shown any of this; the 44 px touch target, Russian
everyday usage of "highlight", and a popover's behaviour when its box closes are SPECULATION. I
did not prototype the popover. The category counts are one reader, one pass (plus or minus ten).

## 2026-10-03 — Tips follow-up: Tom's Q4 and Q7 (`chore/ida-tip-2`)

Tom's challenge to Q4 was right: I had put "hover for icon-only buttons" and "`?` for explanations"
in one recommendation without saying that I was dividing, or why. Written down now in
`dev/tip-followup-2026-10-03.md`.

**Two tiers, drawn by content.** CITED (Apple HIG, Offering help, developer.apple.com/design/human-interface-guidelines/offering-help;
Carbon, carbondesignsystem.com/components/tooltip/usage/; NN/g, nngroup.com/articles/tooltip-guidelines/):
a hover tip says what a control is or does, in a few words; anything longer or interactive goes behind
a clicked glyph. Spectrum's contextual help says the same (CITED, search excerpt only; its pages 404'd
to my fetcher). Apple's number is 60 to 75 characters. OBSERVED (`dev/tip-review.csv`): only 54 of 272
tips (20%) fit in 75 characters; median 133. So most of our tips are tier 2 content on a tier 1
delivery, which is a cleaner statement of the audit's finding than "too long".

**Departure volunteered:** our `?` also opens on hover; Carbon's toggletip is click only. SPECULATION
that it is harmless; no source for it either way.

**Q7, menu-item help.** Autodesk and Bentley: hover tooltip (CITED, Autodesk help GUID-685FC42D...
read; Bentley excerpts only). Adobe Spectrum Menu: a description line inside the item (CITED,
react-spectrum.adobe.com/react-spectrum/Menu.html, read). Apple: Menus page says nothing (OBSERVED
by fetch, 2026-10-03). AutoCAD's status-bar menu help was removed around 2015/2016: a USER'S forum
post only, SPECULATION as to the vendor's reason; Autodesk confirmation not found. I withdraw my
earlier "description line inside the menu" suggestion: only Adobe does it and it costs a line per
item in 27 languages. Tooltip on the item is cheaper and has more precedent.

**Not verified:** Photoshop/Illustrator menus; WaterGEMS menu bar; Material 3 tooltips page (unreadable);
every Bentley page except as search excerpts; the Apple `NSMenuItem.toolTip` body.

**Q8 deliverable:** `dev/tip-review.csv`, 272 rows (268 `lpn_*_tip` plus `lpn_tip_join`,
`lpn_file_saveas_tip_download`, `lpn_tip_select`, `lpn_tip_labels_draggable`). `ruled` = yes on 108
by exact-text match in `dev/english-key-rulings.json` (OBSERVED, same as the audit's count).
Categories this pass: helpful 194, long 32 (45+ words, regex word count), restates 32, icon-name 9,
filler 5; one reader, plus or minus ten. `where` is derived from key names, not clicked through
(SPECULATION in the places it is generic).


## 2026-10-03 — Task 757, Tables pane to the selection; and Tom's Q4 challenge, round 2

**757: what already exists.** OBSERVED `js/looped-network.js:25067-25140`: a filtered Tables pane already
prints a banner ("Filtered by {q}. Showing {n} of {all}." `lpn_pane_filter_note`) with a "Show all" button
(`lpn_pane_filter_clear`), above everything else, empty or not (Task 597), and Task 738 dims and marks rows
kept only because edited. The entry door for a query filter is Find's "Filter in table" button (`:20136`);
the exit is the banner. So the selection filter needs a new ENTRY and a new predicate, not a new display.
OBSERVED: the only two `contextmenu` listeners in `js/looped-network.js` are the Tables pane's (`:25272`
column header, `:27581` table body); the MAP HAS NO RIGHT-CLICK MENU, so Tom's "right-click menu" can only
mean the table's, and a phone has neither. The table's menu already holds Select on map / Unselect on map /
Zoom & select (`:27862-27872`), all acting on the clicked rows, not on the map selection.
**Ranked:** (1) a pressed-state toggle in the pane header; (2) a row on the table's right-click menu; (3) a
Tables-menu item. Recommend (1) for visibility (the PCW/MJH finding applies to right-click harder than to the
menu bar: there is no cue at all); (2) is one `mk()` line and a fine accelerator, not the only door.
Banner while on: "Selection only. Showing {n} of {all}." + Show all; empty table says what is selected
elsewhere. SPECULATION throughout: no reader was shown any of this; live-vs-snapshot is my judgement.

**Q4 round 2: counts and sources.** OBSERVED: `ecTipLabel(` 21 call sites in `Looped-Network.php`; JS twin
builders at `js/looped-network.js:19895,51313`; `setIconLabel(` 23 call sites in `js/looped-network.js`, 1 in
the PHP. OBSERVED `dev/tip-review.csv` (272 tip keys): 23 toolbar buttons, 9 menu-bar names, 17 menu items,
about 223 on labels, fields and boxes. MEASURED earlier today: 28 tip-bearing elements on screen, 1 `?`.
Today's trigger (OBSERVED `js/Calculators.lib.js:75-110`): any control, and any label on a hover device,
opens on hover or focus; a label on touch opens on click; a control on touch opens on long press.
CITED (fetched 2026-10-03): WCAG 1.4.13 Understanding doc,
w3.org/WAI/WCAG22/Understanding/content-on-hover-or-focus.html: dismissible, hoverable, persistent apply to
ANY hover/focus content; it exempts only browser-drawn `title` tooltips. It does NOT justify a split: both
tiers owe the same three behaviours. CITED: Microsoft Learn "Tooltips and Infotips" (learn.microsoft.com/en-us/
windows/win32/uxguide/ctrl-tooltips-and-infotips): tooltip = label for an unlabeled control, "five words or
less"; infotip = supplemental description, full sentences, and BOTH are hover-triggered, "the distinction is in
usage". So Microsoft documents a split by CONTENT, not by trigger. It also says infotips "Avoid large", Start
menu/Control Panel infotips 25 words or less. The trigger split (click for the explanation) is documented only
by Carbon (toggletip), Spectrum (contextual help) and NN/g (touch pairs tips with ? or i), earlier today.
Material 3 tooltips page: fetch returned no usable content; NOT cited. Apple HIG as in `dev/tip-followup`.
Concession: for a menu row or a toolbar button the hover infotip is documented (Microsoft, Autodesk); my
recommendation of one click door is documented for the `?` glyph only.

## 2026-10-04 Expert-level tiers (Tom's question)
- OBSERVED: dev/tip-and-selection-audit.md (branch chore/ida-tip, 8c7b53cc): 71% of 268 lpn tips carry an actionable fact; the harm was delivery (554 px tall tip), not count.
- CITED: Microsoft Office 2000-2003 adaptive "personalized menus" were retired in Office 2007 (ribbon) because hidden items moved and users could not build location memory. Precedent against hiding by inferred level.
- CITED: Nielsen Norman Group, progressive disclosure (more than two disclosure levels typically fail usability). Mackay 1991 "Triggers and barriers to customizing software" (CHI): ~5% of users changed any default.
- SPECULATION: a 0-2 "level" setting would be touched by few; an early message adds a fourth thing to a crowded first screen next to the consent banner.
- Recommendation: no three-tier now. Fix tip quality via verdicts, widen tooltip; if a switch is wanted, one binary "Show explanations" in Settings, localStorage window-furniture (counts as a stored-item change; tell Tom). No early message; surface via Help.

# Ida, 2026-10-05: transport Restart/End
OBSERVED js/lpn-time.js:1777-1860, lib/Icons.lib.php:416-419, css/engcalcs.css:1515-1550,4553-4555: group order run(hidden when auto-run), step-back, play, step-fwd, step select, speed select. Measured in Chromium: buttons 44x31 each (UA padding), selects 69 and 58 wide; group 296 at 1400, 283 at 390 (bar 388). step-back/step-fwd icons are ALREADY |< and >| (bar+triangle).
SPECULATION: two more 44px buttons = ~396 > 388, wraps on a 390 phone. 5 buttons at 32px = ~323, fits.

## 2026-10-05 (Ida) -- feat/transport-ends: is the player the largest thing on the chrome?

[OBSERVED] css/engcalcs.css:1515-1521 -- every toolbar button except `.lpn-transport-btn` is borderless, no fill, until hover; css:1550 the transport keeps its box. js/lpn-time.js:1829-1833 builds Restart, Back, Play, Forward, End as transport buttons; js/lpn-time.js:1920-1927 hides all seven player controls when stops < 2.

[OBSERVED] Measured on :8100 (master) and :8110 (feat/transport-ends), Chromium, example opened. Run group (player+selectors): master 296x31, branch 344x33 (+48 px wide, +2 px tall; toolbar 36 -> 38 px). Buttons 44 -> 34 px wide each. Largest group by width is Insert tools, 421x30. Run group = 27% of summed group width (branch) vs 24% (master); 24.6% of the 1400 px toolbar; 76.5% of the 390 px toolbar on a phone. Toolbar wraps to two rows at/below 1300 px window width on master, 1350 px on branch (10 px steps). Chrome height above the drawing 118 px (branch, single row) vs 116; 151 vs 149 at 1280x720 (two rows). Canvas share of window height: 87.1% at 1400x900, 89.3% at 1920x1080, 83.9% at 1280x720, 89.8% at 390x844. Screenshots: /tmp/claude-1000/ida-{master,branch}-*.png.

[OBSERVED] Only boxed, grey-filled, solid-black-glyph controls on the strip; every other icon is outline on bare ground. Menu bar items are also bordered pills, so the page has two "boxed" rows.

[OBSERVED] Prototype by injected CSS on the branch, 1400 px: joined segmented (gap 0, shared borders) 344 -> 319 px; flat toolbar-style 344 -> 310 px and toolbar 38 -> 36 px; Restart and End removed 344 -> 265 px. Shots: /tmp/claude-1000/ida-proto-*.png.

[CITED] EPANET 2.2 Map Browser has a four-button VCR set (rewind, animate back, stop, animate forward) plus a time scrollbar; no step buttons, no go-to-end. https://usepa.github.io/EPANET2.2/4_EPANET_workspace.html (via search summary; manual not opened in full).

[SPECULATION] Native <select> handles Home/End keys, so Restart/End are keyboard-free on the step selector; untested here.
[SPECULATION] Media players (video sites) rarely carry Restart/End on the bar; seek bar does that. Not verified against a named product.
[SPECULATION] Usage frequency: Restart/End rarely used since the step selector's first/last entries do the same in two clicks; no usage data exists (no analytics on this).

Verdict: right about weight, wrong about width. Fix is to make the five boxes one object.

# Ida, 2026-10-05: scenario overrides in the Settings box, the Settings table, the view
OBSERVED js/looped-network.js:53621-53660 (overrideMarker), css/engcalcs.css:1091-1096: the element "marker" is NOT amber. It is a checkbox row "Override in this scenario" under each field, plus "Base scenario: {value}" in --ec-ink-subtle once on; shown only outside Base and only for overridable rows. Amber (#e8a33d, css:1046,1051) is MAP-only (halo/stroke). So CC's "same amber marker" does not exist in the form; there is a checkbox note and a map ring.
SPECULATION: a checkbox row under every Settings field is dozens of lines of chrome; and it is a second opt-in step that contradicts Tom's rule (edit in Peak Hour = Peak Hour only), because an unticked field that is edited would have to silently tick itself.
(1) Ranked: a) the field itself wears the state: a 3px amber left border (or amber underline) on a held field, nothing on an inheriting one; zero words, zero translation; one CSS rule + one class. b) a small "Base: {value}" (reuse lpn_scenario_base_value) plus a "Reset" link, shown ONLY on held fields, so inheriting rows add no line. c) at the moment of editing: one banner line at the top of the box in a scenario, "Changes apply to {scenario} only" (one new string x27, once, not per field); the box title naming the scenario is the cheaper half. d) NOT the per-field checkbox. Colour alone fails colour-blind readers: pair the border with the Reset link text. First move: a)+b).
(2) SPECULATION, upgraded by Tom's own word "narrow": Major/Minor heading as grouping rows (sticky section rows: Major, indented Minor, then Category/Setting/Value), not columns. Repeating "Presentation / Labels" on 40 rows is the dullest ink on the pane and eats width; grouping rows also collapse. But Category must stay a real column or filter because the Symbology work needs sort/filter on it; grouped rows break sorting. Compromise: Category column kept, headings as group rows, columns Category, Setting, Value, then one per scenario (Show scenarios), the held cell amber-edged like (1a). Same marker in table and box = one vocabulary.
(3) View: SPECULATION. Beyond the table, show it nowhere permanently: the map is the view. Show it in the status line only while the current scenario HOLDS a view (a small "View held" with Forget), since that is the one case where it surprises; centre and scale as numbers belong in the table row (and an optional "Copy view" in the row menu). A permanent readout adds a fifth thing to a first screen already losing the menu bar.
Cost: (1a)+(1b) low; (2) medium; (1c) low but 27 translations; (3) low.
## 2026-10-05 (Ida) -- "Report a problem": doors, form, honesty

[OBSERVED] Today's anonymous path: js/looped-network.js:58874-58892 wireWrongButton() calls EngCalcs.logSignal('lpn','wrong:'+detail) and swaps the label for lpn_wrong_thanks. log-signal-event.php:1-80 takes POST page, lang, event, detail (80-char slug of [A-Za-z0-9._:/-]); nothing free-text, no email. It is a TALLY in a log, not a message. Two doors: Looped-Network.php:444 (status-strip diagnostic box, detail = statusWrongCode) and :768 (standing cell, detail 'none'). lang.ec.en.php:1104-1107: label "Something wrong here?", tip says it sends page, language, the map message, and "Nobody can write back".
[OBSERVED] The "say more" path: js/looped-network.js:40770 Help row lpn_help_fix ("Fix something", lang.ec.en.php:1071) opens suiteUrl('contact.php?from=Looped-Network') via ext() (leaves the page). contact.php posts name, email, subject, message to formmail.php, which mail()s Tom, appends "Came from: <page>" (formmail.php:188) from ?from=, and logs only a count line to CONTACT_SEND_LOG. No category, no auto context beyond page.
[OBSERVED] Other calculators: lib/Calculators.lib.php:9-40 echoFeedback() prints one line (template_feedback, lang.ec.en.php:78: "Can you suggest better wording or anything else?... Please contact me.") linking contact.php?from=<page>. So 15 pages already have a door; lpn_ is the one page without echoFeedback (contact.php comment).
[OBSERVED] The error toast: lpn_time_engine_run_failed (lang.ec.en.php:3305) says "use the {wrong} link to report it", filled with lpn_wrong_btn. The error names a link elsewhere on the screen rather than being one.
[OBSERVED] privacy.php:74 already has a row "Messages you send us. Your name, email address and message" / "To answer you" / "Necessary to answer you"; :163 covers the transfer. dev/cookie-storage-inventory.md:273,318-320: contact form is a separate question from device storage, already inventoried. So an email field is NOT new data class; a new endpoint or an auto-attached field list is what privacy.php must describe.
[CITED] Sentry browser User Feedback widget: name, email, description; showName/showEmail default true, isNameRequired/isEmailRequired default false, message always required. https://docs.sentry.io/platforms/javascript/user-feedback/configuration/
[CITED] GitHub issue forms: YAML form of typed elements (textarea, dropdown, input, checkboxes), each with label, description, placeholder and validations.required; the dropdown is the category chooser. https://docs.github.com/en/communities/using-templates-to-encourage-useful-issues-and-pull-requests/syntax-for-issue-forms
[CITED] epanet-js feedback is a Canny board (https://epanetjs.canny.io/), public, login to post or vote, organised by feature area. That is a roadmap-voting tool, a different job from reporting; it needs accounts, which this suite refuses.
[SPECULATION] Google "Send feedback" and Figma's help-menu "Send feedback" are the convention for the Help-menu label and for a dialog whose last line says what is attached (Google shows a screenshot and "system information" checkboxes). Not opened this session; I name the products, not a page.
[SPECULATION] Why the anonymous button must survive: it costs one click and asks for nothing, so it will be pressed by the people who never open a form (PCW and MJH did not find even the menu bar). A form-only system would lose them. Reporters who write are a different, smaller population.

RECOMMENDATION (ranked, cheapest good first)
1. contact.php and its mail: add a "What is this about?" select and mark email optional-in-words. Keep ?from=. Cost: ~5 keys x 26 (~130 strings), formmail.php one more line in the mail, no privacy change. Buys: sorted mail.
2. Error toast carries its own link (the error code rides along as detail). The report arrives from the moment of failure. Cost: 0 new words if the toast's {wrong} becomes a real link to the existing button; small JS.
3. In-page dialog "Send feedback" from Help (replaces leaving for contact.php) and from the existing "Something wrong here?" tip's "say more". Fields: category select (Something is wrong / Wrong wording or translation / An idea / Other), message (required), email (optional, label "Email (only if you want a reply)"), and a read-only "What this sends" list: this page, your language, the build, the category, and the error code if any; never your drawing. Cost: ~12 keys x 26 (~310), a new endpoint or formmail reuse with the same spam guards, a privacy.php sentence for the auto-attached fields.
4. Leave the 15 calculators on echoFeedback. Do not add buttons.
First if only one: 3's smaller sibling is not worth it; do 2 then 1. Honest caveat: 1 and 2 together are ~130 strings and fix the context problem; 3 is the form Tom pictured and is the real build.

## 2026-10-05 - Long text in tips: paragraphs, headings, the ALL-CAPS detector

Asked by Tom (via the launching agent) for advice on feat/tip-door's paragraph marker and ALL-CAPS heading.

- CITED: NN/g "Tooltip Guidelines" (nngroup.com/articles/tooltip-guidelines/, fetched 2026-10-05): tooltips are microcontent, short and self-sufficient; not available on touchscreens, where a tap-opened "?" popup is the equivalent; information essential to the task belongs in visible page content. It says nothing on links or rich formatting.
- CITED: GOV.UK Design System "Details" (design-system.service.gov.uk/components/details/, fetched 2026-10-05): for information only some users need; never hide what most users need. Plain disclosure, no headings inside.
- CITED, from memory of published guidance and NOT re-fetched this session (treat as unverified until fetched): Material 3 and Fluent distinguish a plain tooltip (one short line, no interaction) from a rich tooltip/popover (may carry a title, a few lines and one action link); Atlassian and Carbon say the same, and WAI-ARIA Authoring Practices calls the tap-opened pattern a "toggletip" versus a hover "tooltip". Fetch before quoting any of these publicly.
- OBSERVED: the tip renderer is EngCalcs.tipHtml/tipPlain at js/Calculators.lib.js:133,147 in the feat-tip-door worktree; heading style at css/engcalcs.css:5272 (.ec-tip-head). Box tips already use \n\n paragraphs: lpn_ff_intro (lib/lang.ec.en.php:4088, three paragraphs) and lpn_ds_intro (:4276, three, the last long). Roadmap Task 763 (master) plans a searchable manual built from tips Tom cut.
- SPECULATION: ALL CAPS fails as a signal for a structural reason, not a taste one. Arabic, Hebrew, Persian, Urdu, Pashto, Chinese, Amharic, Khmer, Burmese, Devanagari and Bengali scripts have no case, so the detector would never fire for roughly 14 of 27 languages and a heading would silently become a body line there. It also harms Latin readers: all-caps slows reading, and a screen reader may spell short caps strings as initials. A translator also has to know to upper-case it, and Turkish dotted/dotless i breaks naive upper-casing. Heading status must be marked, never inferred from letterforms.
- SPECULATION: translators reliably preserve a literal \n\n (already how 26 files carry the existing intros). A heading marker would need a visible token, which is a translator hazard (dropped, translated, or moved) and a lint burden; and a heading in a 3-paragraph note is a sign the content has outgrown a tip.

Recommendation as given: tip = plain sentence(s) and \n\n paragraphs only; no headings, no lists, no ALL-CAPS detector (remove it); one optional "More in the manual" link, supplied by a separate key or argument, never typed in the string; move to a manual page or a dialog at about 3 paragraphs or ~60 words; text a user needs to finish the task goes on the page, not behind a "?".
## 2026-10-06 (Ida) -- Help > Toolbar and Tables and Hotkeys: one User guide

Tom (via launcher, verbatim): "The Help, Toolbar menu is unconventional. It should be a list or table in a help manual or on a help page ... Maybe items 2 and 3 combined into a simple User Manual or whatever the 2026 thing is? Use and rock the paradigm."

[OBSERVED] Items 2 and 3 are `Tables and Hotkeys` (toggleHotkeysBox, js/looped-network.js:41128; box markup Looped-Network.php:1908-1927) and `Toolbar` (submenu iconGuideRows, js/looped-network.js:41108-41112,41134). Every iconGuideRows row has `fn: function () {}` -- 26 menu rows that look like commands and do nothing; the explanation lives only in each row's hover tip.
[OBSERVED] Measured, Chromium via dev/browser-pass/lib/env.js: at 1400x900 the Toolbar fly-out is 26 rows, 188x832 px, top at 59 px (runs to 891 of 900). At 390x844 touch the fly-out covers the right half of the screen, the toolbar it documents has 0 visible buttons (non-transport groups are display:none on a phone; transport hidden until stops >= 2), and each explanation needs a long press. The Tables and Hotkeys box: 704x736 at 1400, body 686 px tall holding 1546 px of content; 382x757 on a phone, 2859 px of content.
[OBSERVED] Column order flips inside that box: lpn_notes_6_def (lib/lang.ec.en.php:2370) is action | how-to; lpn_notes_7_def (:2373) and lpn_hotkeys_map_def (:1088) are key | action.
[OBSERVED] Menu bar at runtime: File 11 rows, Edit 10, Map 5, Water 9, Help 12, Language 27; of the 47 non-language rows, 13 carry a tip; 9 have submenus. 11 of 26 toolbar buttons matched a top-level or Map/Edit/File menu row by label; the 8 insert tools are under Water > Insert (submenu insertAssetRows, js/looped-network.js:41486), which carries the toolbar button's own tip and shortcut (comment at :41022). The 5 transport buttons and Bottom panel had no menu twin in my probe.
[OBSERVED] A new root .php page is precached automatically (lib/ServiceWorker.lib.php:166-171 globs root *.php minus exclusions), so offline does not decide page-vs-panel. Drift does: the toolbar list exists only at runtime (registerToolbarIcon, js/looped-network.js:39196).
[OBSERVED] Reusable strings: lpn_help_icons 'Toolbar', lpn_hotkeys_menu_heading 'Menus', lpn_hotkeys_map_heading 'Map', lpn_hotkeys_tables_heading 'Tables', lpn_crs_search 'Search' (:1942), lpn_find_none 'Nothing matched.' (:1646). '?' is unbound on the page (grep). Box memory key lpn_hotkeysbox is inventoried (dev/cookie-storage-inventory.md:103).
[CITED] Excalidraw: '?' or the footer help button opens a Help dialog, keyboard shortcuts in Tools, View, Editor groups (search summary, https://github.com/HutsonLabs/excali-rust/pull/126 describing upstream). A search box for it was proposed in excalidraw PR #12076, closed as a duplicate of four others, Sept 2026 (https://github.com/excalidraw/excalidraw/pull/12076): the demand is real, not shipped as of that PR.
[CITED] Figma: keyboard shortcuts panel from Help and resources (bottom right), the Actions search, or Ctrl+Shift+?; opens along the bottom in tabs by category; "Shortcuts you've already used are highlighted"; you keep working while it is open. https://help.figma.com/hc/en-us/articles/360040328653
[CITED] Google Docs: Ctrl+/ opens the shortcut list; Help > Search the menus became the Tool finder (Alt+/) living in the toolbar, 2023. https://support.google.com/docs/answer/179738 ; https://workspaceupdates.googleblog.com/2023/04/enhancing-tool-discovery-google-docs-sheets-slides%20.html (via search summary)
[CITED] VS Code: Keyboard Shortcuts editor lists all commands with and without bindings, filtered by a search box; "Configure Keybinding" on a UI action opens the editor filtered to that command. https://code.visualstudio.com/docs/configure/keybindings
[SPECULATION] Why the fly-out is unconventional in my terms: a menu is a list of VERBS; a legend is a list of NOUNS with definitions. Putting a legend in menu form gives 26 rows the affordance of commands with no consequence, and hides the definition column behind hover -- the one channel touch lacks.
[SPECULATION] Row click should SHOW (pulse the toolbar button, or open the menu path at that row), not RUN. A guide that runs commands lets a reader never meet the menu bar, which is the 2026-09-09 finding; a guide that points at it teaches it. This is not the Hide-titles mistake: the reader asked "where", so attention is on the mark.

Recommendation: one in-page "User guide" box replaces both rows; derived toolbar list with tips visible; menus index; existing hotkey tables; search; '?' opens it, at the hovered control. 1 new key (26 translations). Full ranking in the report.

## 2026-10-06 Three questions (screenshot words/eraser; guide contents/name/search; title-bar glyphs)
- SPECULATION: recall of Snipping Tool (Win11), Figma, VS Code, Linear, Notion, GitHub Docs, MDN, Stripe docs behaviours from training knowledge to mid-2026; not re-fetched this session. Upgrade by checking each product.
- OBSERVED: feat/screenshot lang en:4426-4439 holds the wordy strings (Screenshot, Magnification, hint sentence).
- Recommendation: icon-first controls with tips; eraser = stroke-level (Snipping Tool convention); guide contents = left collapsible rail on desktop, disclosure on phone; name "Guide"; search = filter box (Ctrl+K style) for help pages; per-box title-bar: one "?" glyph only, feedback goes to Help menu.


## 2026-10-07 Three questions (zoom window, dismissing diagnostics, "(EPANET)" in Reports)
- OBSERVED (checked 2026-10-07): Zoom Window EXISTS. js/looped-network.js:44962-45016: one toolbar button, class lpn-tool-more (the CSS corner triangle, Task 682). Press 1 = zoomExtent(false); press 2 consecutive = zoom-window mode and relabels; press 3 exits. Tip lang.ec.en.php:1377-1378 says "Press again". Menu row at :42652 is Zoom to fit only; no Zoom Window menu row, no key found for it (grep: only +/- documented, :1380-1382).
- OBSERVED: "no path to a reservoir" is a standing DIAGNOSTIC in #lpn_status (Looped-Network.php:425), text from diagIssueText() (js:60949, key lpn_diag_unreachable lang:2460), rewritten by runSolve on a 300ms debounce (js:60960 comment); lpn_wrong_status_btn sits in the same <p> (php:444). Notices (setNotice) are separate and have a 30-row log (js:60966+).
- OBSERVED: Reports rows js:5070-5135: Pump energy, Scenario comparison, EPANET run, Status, Calibration, Full.
- SPECULATION: CAD users expect ZOOM > Window via menu/Z,W typing; first-timers do not discover a second-press mode. Mute-by-kind is Outlook/Gmail/VS Code "Don't show again" convention, not re-fetched.
Recommendations in the report to Tom: (1) keep the triangle, add View > Zoom Window row + key W (hint in tip); (2) per-message-text "Hide" x inside #lpn_status_text only, until text changes or network reopens, "N hidden" chip restores; wrong-button stays; (3) one separator + no parentheses on 3 rows, or parenthetical on all four if Tom wants it; prefer a separator.

## 2026-10-07 (Ida) -- Guide box audit, feat/user-guide @ 9c315b4b

- OBSERVED (Chromium, 1400x1000 and 390x844, today; shots in scratchpad/ida/{d,p}-{top,map,boxes}.png): box 974x686, rail 240 px, pane 724 px; one left edge, three heading levels read consistently. Phone: rail collapses to a 37 px "Contents" row; pane 364 px.
- OBSERVED: Map and Screenshot sections each print an h2 then an h3 that restates it ("Map" / "Map keyboard shortcuts"). Key-column width differs between the Map table (~78 px) and the Screenshot table (~120 px), so the action column does not align down the pane.
- OBSERVED: "Screenshot" is a rail entry twice (section, and under Boxes). Boxes entries have no rule or extra space above h3, so they read as bold run-in labels, denser than the Toolbar rows.
- OBSERVED: phone Toolbar rows for Open, Save, Select... show names in grey with no explanation.
- OBSERVED prose: "Follow on-screen wizard." (article missing); Settings "Each is saved with the project" has no clear antecedent; Fire flow says "your project" where siblings say "the project".
- SPECULATION: first thing noticed is the dark "Guide" title bar then the shaded rail selection; the title bar carries four glyphs (dock left, dock right, ?, close) competing with the content. Not tested on a reader.


## 2026-10-08 (Ida) -- Stage 6 (Scenario and Alternative manager), feat/bentley-interop

- OBSERVED (Chromium headless, 1400x900, Net3 open, Basic mode off; shots scratchpad/ida/{b,c}.png): the Scenarios menu is a flat list opened from a 9-10 px status-strip button at bottom left ("Scenario: Base | No. of overrides: 0"), seven numbered rows with counts in brackets, then New/Rename/Delete/Apply Base, then "Basic mode" and, only when unticked, "Alternatives preview". The ticked glyph for Basic mode rendered as an empty box in this headless font. The preview box (lpn_alt_box) opens 1316x736 px, i.e. about 75% of the drawing area, to show one header row, one data row, and a three-line note; 12 columns, headers wrap to two lines. js/looped-network.js:6316-6326 (menu rows), :69517-69540 (open/close).
- OBSERVED: js/looped-network.js:6320 hides the Alternatives row in Basic mode, against the file's own comment that menus keep rows disabled rather than hidden so the vocabulary stays learnable.
- OBSERVED: dev/scenario-alternatives.md:870-884: Tom 2026-10-05 "No. Let's keep the table paradigm" (Major/Minor stay columns); Ida's earlier recommendation of an amber held-field edge with "Base: {value}" and Reset; stage-6 stored tree has no screen.
- CITED: Bentley WaterGEMS Scenarios Manager, docs.bentley.com/LiveContent/web/Bentley%20WaterGEMS%20SS6-v1/en/35002.html (fetched 2026-10-08): "a hierarchical tree view and a toolbar"; toolbar New (base or child), Delete, Rename, Compute, Make Current, Expand/Collapse All; clicking a scenario opens, in the Property Editor, the alternatives and calculation options that make it up.
- CITED: Bentley Alternatives Manager, .../en/GUID-630A247563F84CC1B522AF60FD842EC9.html (fetched 2026-10-08): tree view; "Each alternative type contains a Base alternative"; a child is made by right-clicking its base, New > Child Alternative; double-click opens the Alternative Editor. Bentley keeps them as two separate managers and a separate editor: three windows for one question.
- SPECULATION: a reader of a scenario manager asks "what is different about this scenario?", so inheritance should be quiet and override loud (same principle as the amber held-field edge). Not tested on a reader.
- SPECULATION: master-detail (tree left, recipe right) fits a 480-560 px dock better than the 12-column matrix; matrix is a better compare view. Not measured with a populated project (Net3 has only Base; no example carries scenarios beyond Base on load).
- Recommendation given to orchestrator: one box, two views (Scenarios | Alternatives), docked, titled "Scenario manager"; always-present menu row; Basic shows no manager. See report.


## 2026-10-11 (Ida) -- default demand pattern; scenario buttons vs right-click; tree paradigm

- OBSERVED (master): Settings row js/looped-network.js:55043-55073 is a select; blank option reads "None stated (pattern {id} is used)" (lang.ec.en.php:4108) only while a pattern "1" exists. effDefaultPattern() at :61778: stated, else "1", else constant. Tip (lang:4106) says only "Every junction with no pattern uses this one." The renamed-pattern-1 case: blank option then reads no implied id and the run goes flat with no word anywhere.
- OBSERVED (feat/bentley-interop): scenario tree already has a right-click menu (js/looped-network.js:71386 smOpenMenu), F2/Delete/Enter keys, drag reparent, role=tree/treeitem with aria-level (:71377,71408); the hint (lang lpn_sm_hint) already says "Right-click for more". Rows are indent-only (paddingInlineStart 6+16*depth, :71413); no connector lines or expander box in css/engcalcs.css:4511-4523.
- OBSERVED: /tmp/tree.PNG is Civil 3D Toolspace Settings: boxed +/- expanders on dotted connectors, icon per node, bold root, menu Edit/Copy/Delete/Refresh.
- CITED (from memory, not re-fetched; unverified): the Windows TreeView / Explorer convention of +/- boxes and WAI-ARIA Authoring Practices tree pattern (Right expands, Left collapses, Up/Down move, Home/End). EPANET 2.2 desktop forces a nonblank default pattern (Tom's own report, 2026-10-11).
- SPECULATION: the failure was silent state, not a misplaced setting. A value that changes behaviour must be visible where the behaviour is read (the junction field), not only where it is set.
- SPECULATION: buttons and right-click menu are two doors to one command list; keep both only if the same list feeds both (one source), else they drift.
Recommendations: see report to orchestrator.

## 2026-10-11 - Match properties vs Copy/Paste properties (feat/match-property)

OBSERVED (lib/lang.ec.en.php:1735-1746, 2816 in the feat-match-property worktree): the branch ships
a MODE ("Mode: Match properties. Select the asset to copy properties from"), a tip that tells the
visitor to select targets first, then choose, then select the source, and a disabled menu row.
That is three steps in an order the verb does not announce.

Reading (hierarchy/affordance): the disabled row is the symptom. A command whose precondition lives
on a DIFFERENT object (the selection) than the one you right-clicked is a bad fit for a context menu;
the menu says "this asset" and the command needs "those assets". Copy/Paste splits the two objects
across two verbs, so each verb's precondition is on the thing you are pointing at.

Recommendation, ranked:
1. Restore the confirmation dialog regardless (count, "except activation status"). It is the only
   guard on a bulk write; Undo is the second guard, not a substitute.
2. Adopt Copy properties / Paste properties to selection. Copy is always enabled on one asset. Paste is
   enabled when a copied set exists AND a selection exists; when disabled it carries a tip saying which
   of the two is missing (SPECULATION: two tips cost two strings x 27 languages; one combined tip is cheaper).
3. Keep Match properties out of the menu, or keep it only as the same command by another route. Two
   doors for one job is the Task 625 mistake again.
4. Clipboard lifetime: memory only, this page load, cleared on opening another network. No storage, so
   no consent conversation (storage-rulings applies only to device storage).
5. Status: technically copyable (SPECULATION: it is an ordinary stored field, nothing prevents it).
   It is excluded by judgment: Shut changes the hydraulic answer, so pasting it by accident across 40
   pipes is the costly error. Keep excluded; say so once in the dialog; do not offer a checkbox (words
   x 27 languages, and a bulk Shut belongs in the status control).
6. Keyboard (Declan): bind nothing to Ctrl+C/V; they belong to assets and table rows. Offer
   Ctrl+Shift+C / Ctrl+Shift+V (SPECULATION: unverified free in this page) and show them in the menu.

Prior art, NOT verified this session (recalled, tag SPECULATION until fetched): AutoCAD MATCHPROP is
source-then-targets with a Settings sub-dialog; Office Format Painter is copy-then-apply with a held
clipboard; ArcGIS Pro and QGIS offer copy/paste of style; WaterGEMS has no equivalent I can name.
Nobody's convention is a precedent for the disabled-until-selected-first form.

## 2026-10-12 - One override marker across Scenarios table, Properties, Settings (feat/bentley-interop)

- OBSERVED (js/looped-network.js:6066-6072, lib/lang.ec.en.php `lpn_sm_inherited`): the Scenarios table marks INHERITANCE with the word "(inherited)", not the override; the common cell carries the longest, most-translated mark.
- OBSERVED (js/looped-network.js:63223-63266, overrideMarker): Properties spends a labelled checkbox line under every overridable field in a non-Base scenario, plus a "Base scenario: {value}" line when ticked. The code comment at :63229-63234 already records the reason Base shows nothing: a permanently unticked box on every row is noise.
- OBSERVED (js/looped-network.js:57400-57460, css/engcalcs.css:3836-3841): Settings spends a full note div plus a 3px physical-left amber bar per held row; grep found no `html[dir=rtl]` twin for the bar, so it is probably on the wrong side in fa, ar, he, ps, ur.
- OBSERVED (css/engcalcs.css:34, 2650): the family colour is `--ec-held` #e8a33d. SPECULATION (my arithmetic, about 2.2:1 on white): it misses the 3:1 non-text floor, so colour cannot be the only signal; shape must carry the state.
- OBSERVED (lib/lang.ec.en.php `smSharedText`, "Shared with: {list}"): overrides live in alternatives that scenarios share, so "clear all descendants" can reach non-descendants. The confirm must say so.
- CITED (from memory, not refetched): WCAG 2.2 SC 1.4.11 (3:1 non-text contrast) and SC 2.5.8 (24 CSS px target), W3C. The Excel red-triangle comment indicator is the corner-mark convention (Microsoft Excel); Civil 3D's Override and Child override columns are Tom's description, not verified by me.
- SPECULATION: granularity differs by surface (category choice versus one property in an alternative); one glyph, two verbs, so the tip names the verb.
- Recommendation: CSS-drawn filled dot, down triangle, hollow dot (forms only) in one fixed two-cell inline-start gutter, shown only when more than one scenario exists; click on dot clears (Undo is the guard), click on triangle confirms then clears descendants. Written report: ida-override-marker.md. If only one thing: the Properties popup first.

## 2026-10-17 - Themes beyond Light and Dark; the gallery plan (feat/theme)

Written up in full in `dev/themes-plan.md`. Entries, each tagged:

- OBSERVED (css/engcalcs.css:12-137, 140-330): the token block is about 130 names, about 60 named by VALUE (`--ec-gray-eee`, `--ec-hue-1976d2`); the dark set hand-writes all of them twice. Nine themes written that way is the project's real cost, so the plan's move one is seeds (about 25) plus `color-mix` derivation, byte-exact for the light greys by arithmetic (linear sRGB mix from #fff to #333).
- OBSERVED (prototype, 2026-10-17, harness Chromium, tokens injected on `<html>`): amber, platinum, blueprint and handheld seeds re-coloured the whole app page and the calculator form with no CSS edit. Not following: the calculator Bootstrap navbar (`lib/Menus.lib.php:97`), page links, and `--ec-debug-grid: blue`.
- OBSERVED (same renders): value-ramp colouring on a dark paper loses its darkest class (viridis "< 0.4 m/s" nearly invisible), so the map decision has to include a ramp-versus-paper floor.
- OBSERVED (computed with my own script from hex, relative luminance): today's light `--ec-warn-ink #c60` on `#fffbe6` is 3.69:1 and `steelblue` on white is 4.11:1, both under 4.5; light control borders are 1.61:1. Every proposed theme measures at or above 4.5 text and 3 non-text; High contrast is 7.57 minimum text (AAA 7:1) and 21:1 borders.
- OBSERVED (computed styles, Manning-Pipe-Flow at 1400 wide): h1 40 px, h2 32 px, the form's top at y = 238 of 900; body text starts at x = 0; native selects have radius 0 beside radius-4 inputs; body font is bare `sans-serif`.
- CITED (W3C WCAG 2.2, SC 1.4.3, 1.4.6, 1.4.11, 1.4.1; from memory, not refetched): the thresholds I measured against. Media Queries Level 5 `prefers-contrast` and `forced-colors`: named from memory, widely implemented, not refetched.
- SPECULATION: Platinum greys and highlight are from memory of Mac OS 8/9, not Apple's archive; Bahnschrift and Charcoal availability per OS is memory; amber and green phosphor hexes are my choice (no canonical value); the handheld four-shade values are the widely reproduced ones, unverified here. The plan says so in place.
- Decision recorded: themes are BUNDLES (no separate corner, icon, font switches), because a closed set can be measured and a cube cannot. Map: display themes paint paper and neutral ink, document themes do not, anything that leaves the page (print, export, thumbnails) always uses the literals. Storage: `lpn_theme` values widen, nothing new stored.
- Taught Tom the terms in the plan: seed token versus derived token, document versus display theme, chrome surface, hierarchy.

## 2026-10-18 Prairie consult (Task 811, feat/theme)
- OBSERVED (Chromium 1400x900, lpn_theme=prairie; shots in this folder): chrome rows are menubar y1-31, toolbar 35-71, tabs 75-110, canvas from 116. Sky gradient #3a78b6 starts behind the menu bar, so the menu items (red text on wheat chips) are small islands on the darkest blue: red-on-blue is the clash Tom saw. Toolbar pressed = pink-red wash with red outline, reads as an error chip not as a tool in use.
- SPECULATION (arithmetic, WCAG relative luminance): ink #2b2418 on mid sky #7fb0dc about 6.6:1; on the old #3a78b6 only about 3.2:1, so the deep blue must not sit behind icons. Barn red #9e2a1e on steel lighter than #c4ccd1 is at least 4.5:1, on #aeb7bd 3.8:1 (fails), so letters on the tank band are dark navy-ink, red only on paper.
- Tom's mapping adopted: tabs = barns, menus = water-tower tank band, toolbar = clouds. Direction in the report to the coordinator; CSS not built by me.

## 2026-10-24 - Task 828: one standard row for the dockable boxes
Written up in full in `standard-box-rows-2026-10-24.md` (this folder).
- OBSERVED (css/engcalcs.css:3727, 5219-5224, 6235-6241; js/looped-network.js:13485, 70235-70298, 24377-24399, 78618): Contour hand-sets Settings' two track numbers per box; Fire flow's name is `flex:1`, the `1fr` defect Settings already fixed; Properties emits `<label>text<input></label><br>`, so inputs start at nine different x; Find stacks. Four row systems, one good (Settings).
- OBSERVED (probe, Net1, Chromium 1440x900): Contour value track 208 against widest control 183; Fire flow docked name 606, control at x=623; Properties input left edges 0 to 240.
- SPECULATION: the fix is a measure not a number: name track ceilinged and the only draggable one, value track max-content capped, unit its own shared track; digits per field type in `ch`.
- CITED (Tom's description, not fetched by me): WTG and EPANET truncate with sizable columns; epanetjs wraps with fixed proportions.
- Recommendation: `lpnGridRow(parent, spec)` and `.lpn-grid` family; order Contour, Fire flow, Properties, Find/Replace, Settings. New localStorage key `lpn_gcols` must be reported to Tom.

## 2026-10-25 - Basic-mode Scenario Manager; first-launch dock presentation
- OBSERVED (js/looped-network.js:8340-8449, 82674-82715, 82564-82581, 65463-65469; css/engcalcs.css:4889-4894): the Water > Scenarios menu already holds every Basic-mode action (New, Copy, Rename, Delete, Override manager, Basic mode tick, the scenario list with override counts). Full manager adds a category selector, a tree, Add base, Merge/Copy upward, All/All unused. Default docks today: right Properties, Settings, Libraries; left Scenario manager, User manual, all auto-hidden. Edge strip is 24 px per side.
- Recommendation: a Basic-mode face of the same box: flat scenario list, 4 buttons, Override manager, a Basic mode tick that opens the full tree. Reuses existing strings (Scenario manager, Base, Scenario, No. of overrides, New scenario, Copy scenario, Rename scenario, Delete scenario, Override manager, Basic mode); zero new words.
- CITED: ArcGIS Pro opens Contents + Catalog only; panes stay open unless auto-hidden; pane state is per user, not per project (pro.arcgis.com Introducing ArcGIS Pro). Bentley SewerGEMS CONNECT shows only Element Symbology and Background Layers managers at first start (docs.bentley.com Docking Manager Windows). QGIS: Layers and Browser panels at left by default (secondary books, not qgis.org). VS Code: Welcome page with walkthroughs on first launch (code.visualstudio.com/docs/getstarted). WaterGEMS own default list NOT found.
- Not found / SPECULATION: Blender and Visual Studio first-launch layouts (no source retrieved; from memory only, Blender opens a full multi-editor workspace, Visual Studio opens a Start window). Pixel costs below are arithmetic from the 24 px strip and a ~300 px dock, not a render.
- Recommendation Q2: keep five auto-hidden tabs, none pinned at 1366; pin Properties only at >= 1600 px wide.


## 2026-10-26 - How to label the Properties box (feat/box-rows-properties)
Written up in full in `label-study-2026-10-26.md` in this folder. Entries, each tagged:

- OBSERVED (Chromium 1366x900 probe against the worktree feat-box-rows-properties, uncommitted state, Net1 and Valves.lwn; scratchpad `probe-labels.js`, `labels.json`): the Properties box renders about 70 distinct row names across junction, reservoir, tank, pipe, pump, six valve types and customer. Longest English names: "Minor (local) loss coefficient, k" 33 (pipe and four valve types), "Average Chlorine concentration" 30, "Pump efficiency curve" 21. Today no box has two names that share their first 12 characters.
- OBSERVED (lib/lang.ec.en.php `lpn_field_active`): the label is "Is active?" and the help glyph is a second "?", so the row prints "Is active??". CLAUDE.md says exactly one "?" per label.
- OBSERVED (lib/lang.ec.en.php:~2916 `lpn_field_km_short` and the `lpn_reaction_*_short`, `lpn_reaction_tank_short`, `lpn_field_type` keys): the suite already owns translated short forms for five of the longest labels. Pointing Properties at them costs no translation.
- OBSERVED (lib/lang.ec.tr.php `lpn_field_km_short`): "Küçük kayıp, k" ("small loss"), the mistranslation dev/label-normalization-decision.md D3 says "(local)" exists to block. The other nine short forms I read (de es fr ru ar zh pt hi sw) keep the local sense. Fix before reuse.
- OBSERVED (js/lpn-inp.js:990, js/looped-network.js:8595): the tank's `level` property is the initial level; the label "Water depth" does not say so, and the same box also prints a result "Depth".
- OBSERVED (php over the 27 lang files, 32 Properties keys, median translation length over English): es 1.42, sw 1.31, fr 1.28, pt 1.25, ru 1.16, de 1.08, km 1.08, tr 0.94, ar 0.86, hi 0.85, zh 0.28 (characters, not widths). Worst single string today: the minor loss label at 44 characters in es and fr.
- OBSERVED (php, lib/lang.ec.en.php): every `lpn_field_*` label is already sentence case. Proper Case would be the retraining, not sentence case.
- OBSERVED (js/looped-network.js comment above `roughnessSymbol()`): a variable letter keeps its letters in every language, so "Word, symbol" is the one inversion that translates safely.
- CITED (EPANET 2.2 manual, epanet-manual.readthedocs.io, chapter 6 tables 6.1 to 6.6, fetched): Title Case, words spelled out ("Loss Coefficient", "Efficiency Curve", "Emitter Coefficient", "Initial Level"). Appendix A (back_matter.html, fetched) is where EPANET itself abbreviates: "Minor Loss Coeff.", "Reaction Coeff. (Bulk)", "Reaction Coeff. (Wall)". Section 4.8: the Property Editor is "a grid with two columns" whose "columns can be re-sized".
- CITED (Bentley help, docs.bentley.com, fetched: WaterGEMS SS6 Pipe Attributes and PRV Attributes; WaterCAD CONNECT Junction and Tank Attributes): Title Case with the qualifier in trailing parentheses: "Minor Loss Coefficient (Local)" (valve), "Level (Initial/Minimum/Maximum)", "Elevation (Base)", "Pressure Setting (Initial)", "Headloss Gradient", "Is Initially Closed?", "Has Check Valve?". Pipe page has "Minor Losses", not a coefficient.
- CITED (Microsoft Writing Style Guide, learn.microsoft.com/en-us/style-guide/capitalization and /global-communications/writing-tips, fetched, pages updated 2026-10-15): sentence-style capitalization, expressly including UI labels; avoid modifier stacks; include articles; use only common abbreviations. CITED (Google developer documentation style, developers.google.com/style/capitalization, fetched): headings and diagram labels sentence case; it does not rule on field labels. CITED (Apple HIG Writing, developer.apple.com, fetched as JSON): no mandate; "title case is generally considered formal, while sentence case is more casual"; choose and be consistent. CITED (Material 3 ux-writing-best-practices, APA 7 table setup): sentence case, both through search summaries; I could not fetch the Material page body.
- CITED (W3C, "Text size in translation", w3.org/International/articles/article-text-size, fetched): IBM averages, short strings expand proportionally most (11-20 characters, 180-200%); other languages may be unable to replicate an abbreviation.
- CITED (NN/g, "First 2 Words: A Signal for Scanning", nngroup.com, fetched): readers scan down the left side of a list; front-load informative terms. It is about links and headings.
- NOT CITED, could not retrieve: EPANET's on-screen Property Editor strings (Windows program), epanet-js's labels, WaterGEMS's own pump and reservoir pages, any source for when sentence case replaced headline style in desktop software. Tom reports "Loss coeff."; Appendix A's "Minor Loss Coeff." and a Qatium help page quoting "Emitter Coeff." (search summary) agree with him.
- SPECULATION: the cause of Bentley's parenthetical qualifiers is its FlexTable grouping; I did not find a rationale. Do not state it as fact.
- SPECULATION: `{label}, {symbol} ({unit})` inside an Arabic, Persian, Hebrew, Pashto or Urdu run needs a render in ar and he at a narrow column before the branch merges.
- Recommendation: (1) point pipe and valve at `lpn_field_km_short` after the Turkish repair; (2) Bulk reaction, Wall reaction, Reaction (tank), Type (valve) from existing keys; (3) Initial/Minimum/Maximum depth for the tank; (4) Active; (5) Check valve (English-only key, free to change). Ten renames in all; 14 rows worth changing out of about 70. Principles: delete what the box, symbol, unit or tip already says; front-load by deletion not inversion; EPANET's word with no abbreviation; siblings share a word; 20 characters and a truncation test. Sentence case stays.
- Taught Tom: name/value/unit column, truncate vs wrap, front-loading, inversion, modifier stack, sentence case vs title case, sibling parallelism, `_short` key.

## 2026-10-27 - Settings on a phone, Labels grid, override gutter, spreadsheet cells
Written up in full in `settings-phone-and-cells-2026-10-27.md` (this folder). Entries, each tagged:

- OBSERVED (Chromium probe 390x844 against box-design preview :8103, Project1): box 382 px wide; Settings index 61 px, content 293 px, 10 px gap (71 px, 19% of the box). Labels headings crush ("Use units" 4 lines at 22 px, heading row 81.6 px tall; css/engcalcs.css:5972-5984 widths, :6743 phone index basis, :6629 phone block).
- OBSERVED (probe 1400x900, Net1 with scenarios, scenario Max day; css/engcalcs.css:2411-2416; js/looped-network.js:64473, 64490-64516): override gutter is 1.9em = 30.4 px of two 0.95em cells plus a 3 px orange inset line; cell 2 (the child-scenario triangle) is blank on nearly every row; dot right edge to control = 19.2 px against 11.6 px for line plus dot. Same numbers on Properties (css:3860, 3891).
- OBSERVED (same probes): Show/Drop/0.000 boxes 37.4375 px (2.34rem !important); two digits need 28 px (20 content + padding 4 + border 4, max 99); heading widths at 13.6 px: Show 34, 0.000 34, Drop 29.5, Bef. 24, Aft. 20. The heading, not the input, is the column floor. Rotation would save at most 28 px of a 245 px group.
- OBSERVED (probe, Properties on N12; css:3917-3919, 4235-4263): Properties value inputs are 30 px boxes with margin 2px 6px and 2px inset borders in 34 px rows, numbers right-aligned beside left-aligned read-only text; the Tables pane cell is borderless, transparent, 24 px rows, current cell an inset accent outline.
- OBSERVED (js/looped-network.js:64757-64790): no scroll-spy; the Settings index's aria-current moves only on a click. A jump bar naming the current section needs one.
- CITED (NN/g, nngroup.com/articles/hamburger-menus/, fetched): hidden nav used 27% vs 48% visible vs 50% combo on desktop, 57% vs 86% combo on mobile; tasks 39% and 15% slower; recommends combo for mobile with many links. CITED (developer.android.com list-detail, fetched): small windows show one pane, detail takes the whole space, Back returns. CITED (NN/g tooltip-guidelines, fetched): tooltips are not available on touch and lack visual cues; popup tips via ? or i; apply consistently.
- CITED (support.microsoft.com Using checkboxes in Excel, fetched): click the box or select it and press Space; Microsoft 365 only. CITED weakly (search summaries): Google Sheets Space toggles, Airtable click the box, Notion click or Space, AG Grid editor starts on double click, PatternFly: switch applies at once, checkbox for several items in a list.
- CITED weakly: rotated headers are the vendor answer when the header sets column width (DHTMLX, Infragistics); font and direction cautions (Telerik 1375544, cppreference talk). No controlled reading-speed study found.
- NOT FOUND: Material 3 switch/tooltip pages, Apple HIG sidebar body, Google Sheets help, Airtable/Notion first-party grid behaviour, WaterGEMS boolean editing (Tom's report only).
- SPECULATION: drill-down navigation would hurt a one-scroll Settings; diff-gutter precedent; rotated headers read slower.
- Recommendation: (1) jump bar under the search, visible current-section name plus CSS chevron, index as an overlay list, zero new words, +71 px; (2) no rotation; (3) Show/Drop/0.000 to 2.2rem; (4) override gutter one cell at 1.1em, two cells only where a row needs both (box-level class); (5) Properties value inputs borderless and filling the cell, left-aligned, 28 px rows, Tables-style inset focus; booleans stay checkboxes, click toggles, Space toggles, whole-cell hit on pointer:coarse; (6) keep the ? glyph only on shortened labels, full phrase as its tip, per NN/g.
- Taught Tom: combo navigation vs hidden navigation; drill-down vs single document; column floor set by the heading not the data; rotated headers; gutter; current-cell outline vs focus ring; checkbox vs switch vs Yes/No selector.
## 2026-10-28 - One direction for the label/value boxes (box-design, after Tom's browser pass)
Report: scratchpad/ida-direction.md (not committed). Entries, each tagged:

- OBSERVED (Chromium 1366x768 and 390x844, Net1 junction 11, worktree box-design vs master; scratchpad/ida/box-pc.png, master-pc.png, box-phone.png): box-design is a fully ruled two-column table with a shaded name cell, no heading row, a single value x. Master is native black-bordered inputs at about nine different left edges and widths: the ragged look. The Demand block is a separate bordered mini-table with its own bold headings and a button, about five rows tall, cutting the grid in two. The phone stacks name over value with native borders and does not use the sheet style at all.
- OBSERVED (css/engcalcs.css:3954-3972, box-design): `lpn-sheet` is desktop-only (min-width 30.01rem), the input is the cell, computed values are muted, the divider runs down the name column.
- OBSERVED (dev/session-handoff.md:121, ROADMAP.md:192,194): "expert levels" and "Basic and ++" exist as Tom's notes, not as a rule I could find; the Basic mode that ships is the Scenario manager's tick.
- CITED (from memory, not refetched): EPANET Property Editor is a two-column grid; WaterGEMS and Visual Studio Properties use category bands; QGIS forms use group boxes; Figma and epanet-js use hairline rows with borderless inputs.
- SPECULATION: the cure for "ragged" was the aligned value column, not the cell borders; so the borders can soften without bringing raggedness back. Not tested by render.
- Recommendation: five rules (two columns, hairlines no box, heading bands, one-line rows, same look on phone); bands without default collapse; Basic as a row subset with Show all; Demand as two rows plus a Demands box; soften the sheet first.

## 2026-10-29 - Order of every Properties row (box-design)
Report: scratchpad/ida-row-order.md (not committed). Entries, each tagged:
- OBSERVED (Chromium 1366x900, worktree box-design, Net1 and Valves.lwn; scratchpad/ida-order/rows.json and per-type PNGs): current order. Junction: X, Y, Description, Tag, Elevation, Base demand, Demand pattern, Demand categories, Demand, Required fire flow, Emitter, Head(R), Pressure(R), Initial quality, Source x3, Chlorine(R), Active. Pipe: Description, Tag, Pipe type, Diameter, Roughness, Fittings, Minor loss, Auto length, Length, Bulk, Wall, From, To, Closed, Check valve, Active, results. Pump: efficiency curve after the Price rows. Valve: Setting before Diameter, From/To after Minor loss.
- OBSERVED (js/looped-network.js:5772-5800, categoryOf): Active, Type, valveType are Active topology; Closed/status and setting are Initial settings; efficiency curve is Physical; From/To are not overridable.
- OBSERVED: no Properties box for a Shape found in box-design code.
- CITED (EPANET 2.2 manual ch.6 tables, fetched 2026-10-26) results-last, From/To after ID; on-screen editor order is SPECULATION (recalled). Bentley Active Topology group placement not retrieved.
- Recommendation: bands Identity, Physical, Demand, Initial, Constituent, Fire/Energy, Results; Results band is the one to ship first.

## 2026-10-29 — box-design on a phone

- Tom asked for a critical eye on box-design at phone width. Findings: `phone-boxes-2026-10-29.md` (two columns on a phone, 1 px divider with a 24 px touch area, stack only below ~16rem).

## 2026-11-11 - Contour plot box: what is plotted (feat/contour-controls, Task 858)
Written by the build agent reading this seat's brief and journal, because a subagent could not be spawned; not a live consultation of Ida. Tom's order is the specification and is not reordered. Entries, each tagged:

- OBSERVED (js/looped-network.js buildContourBoxNow, contourFieldOf, contourOrNodeField, worktree feat-contour-controls at master 27710ab0f): the box's field list is Color nodes by, with No color as its first option. The plot already falls back to pressure when it reads No color, so the plot never goes blank, but the box then says "No color" over a plot that is plainly drawn in color. That mismatch is Tom's 2026-11-09 complaint. Color scheme is the node colouring's own `colorRampNode`, so one control colours the fill and the dots, and the row sits between the field and Fill without saying so.
- OBSERVED (same file): Settings > Symbology > Node colors writes `colorNodeField` and `colorRampNode`; the box wrote the same two. One control, two windows, and a clearing of one empties the other.
- JUDGEMENT (design reading, not measured): a reader meets a box top to bottom. The first row they act on after Show plot must answer "plot of what", and it must be a word that cannot read "none". So Property to plot is the plot's own setting, `contourField`, with no empty choice. Order after it follows what the property drives: scheme (colors of the plot), then whether the nodes also wear them, then the fill and its reach, then the lines, then the ground. Tom's list already has that grouping.
- JUDGEMENT: Property to plot is stored separately from Settings > Symbology > Node colors > Color nodes by. They are different questions (what the plot spreads; what the dots show) and only the default ties them. Unstated `contourField` follows Color nodes by, else pressure, which reproduces every old project and every scenario that overrode Color nodes by exactly. Choosing in the box states it.
- JUDGEMENT: Show node colors is a tick, not a stored setting: ticked when Color nodes by is not No color. Ticking colors the nodes by the plot's property; clearing sets No color. While ticked, changing Property to plot carries the dots with it, so box and map cannot disagree. Settings > Node colors stays as it is, since it also offers fields that are not the plot's; the Settings box can still choose a different dot field, and the box stays honest because its tick reads the same setting.
- JUDGEMENT: the Color scheme row gets a one-line tip saying it colors the plot and, when ticked, the nodes. That is the "silently applies to the fill" fix Tom asked for on 2026-11-11; the row's position right after Property to plot (his order) is the other half.
- SPECULATION: "Show contour lines" in Tom's list may be a description rather than a label; the existing label is "Contour lines". Left as is, asked in the report.

## 2026-11-14 - Time controls: how the transport stops costing toolbar room (chore/housekeeping-1114)
Written up in full in `time-controls-2026-11-14.md` (this folder). Entries, each tagged:
- OBSERVED (Chromium 390x844 touch, Net1, Net2, Net3; shots /tmp/claude-1000/ida-time/p390.png; css/engcalcs.css:6905-6915, js/lpn-time.js:2325-2330): the phone DOES have the transport on an extended-period project. A 38 px row holds Restart, Back, Play, Forward, End, the step select and the speed select, 281 px wide, and it stays above an open Tables pane. I could not reproduce Tom's "absent on the phone".
- OBSERVED (same probe, empty Project1 on the phone; js/lpn-time.js:2347-2352 `inert = stops.length < 2`): a steady-state project hides the whole transport, and with Calculate hidden by auto-run the group goes `display:none` and the toolbar is 5 px. So "absent on my phone" is what a steady-state project does. SPECULATION: that is what Tom opened; the other candidate is a stale cached page. Ask which project.
- OBSERVED (probe, Net3, widths 1440/1366/1280/1024/768): the transport group is 322 px wide. At 1440 the toolbar is one row (38 px); at 1366 and 1280 it is two (71 px) and the transport is what pushes Find and the pane toggle to row two: canvas top 151 px, 118 with the transport slimmed (Restart, End, speed hidden), 115 with it gone. Chrome is 19.7% of a 1366x768 window, 15.4% slimmed. At 1024 and 768 the strip wraps whatever the transport does (68 px without it).
- OBSERVED (screenshot d1366.png): the transport is the only bordered button group on an otherwise flat icon strip, so it is the loudest thing on the toolbar and is used far less than the tools beside it.
- OBSERVED (js/looped-network.js:39046-39049): the Time series graph already draws a `lpn-ts-now` line at the transport's time; nothing on it takes a click or drag (grep: no handler on that class).
- OBSERVED (css/engcalcs.css:6905-6915): the phone rule keeps the transport by name; the toolbar's other groups are `display:none`.
- SPECULATION: hierarchy reading. The clock reading is needed whenever an EPS result is on screen; Play, Back, Forward are needed only while scrubbing; Restart, End and speed hardly at all. One strip charging all seven the same permanent rent is the defect.
- SPECULATION: WTG's dockable Time browser is confusing for the reason my 2026-10-24/25 notes already gave for dock tabs: the control sits at a distance from what it changes, and an auto-hidden strip is exactly the unseen-menu failure (PCW, MJH).
- NOT DONE: no market source fetched; Mary owns that. No file outside this folder changed.

## 2026-11-16 - How a reference to an interface label is marked (chore/advice-1116)
Tom's question: quotation marks, italics, bold, underline, or a typeface for label references in the manual and tips. Pictures: localhost:8080/img/label-style/{light,dark}-{desktop,phone}.png (six treatments of the contour paragraph; the page's own min.css and tokens).
- OBSERVED (lib/lang.ec.en.php:1009, :1023, :1167; css/engcalcs.css:6395-6428): manual text is HTML-capable `lpn_guide_*` strings in `.lpn-guidebox`; the manual already uses `<code>` and tables, so a mark is not a new mechanism. Tips (`title=`) are plain text and cannot carry markup.
- OBSERVED (mock render, Chromium, light and dark, 900 and 390 wide): today's unmarked paragraph runs "Settings, Symbology, Node colors" into the sentence, so the commas of the path read as list punctuation. Bold or semibold ink separates label from prose without adding a character; at phone width it wraps cleanly. Italics are weaker and slant a thin script badly; curly quotes triple the glyph count in a path ("Settings" > "Symbology" > ...).
- OBSERVED: a padded chip (`.p`) wrapped with nowrap breaks the line early (ragged lines in the render); rejected.
- SPECULATION: underline reads as a link, and we intend some labels to be real links; so link = underline and accent colour, label = weight only. Bold also survives scripts without italics or capitals (CJK, Arabic, Devanagari, Burmese, Khmer); Arabic synthesised bold is less reliable, untested (my RTL sample did not render the Arabic glyphs in headless Chromium, no font).
- Recommendation: HTML text: a class `.ec-label` (weight 600, `--ec-ink-strong`), menu path joined with ` › ` inside ONE span; in tips: straight-to-curly quotes “Color nodes by”, path with ` > `. Rejected: italics (thin in scripts, and the manual's titles and notes already use it for emphasis). A script could enforce: in `lpn_guide_*` values, a `<span class="ec-label">` count, no `<b>`/`<i>` for labels, and no plain-text-bound key containing the tag (rule B already does the latter); it could also check that every span's text equals an existing English label key value.

## 2026-11-18 - Well forms: under Pump or under Reservoir? (consult, feat/assembly)
Tom: move Well, Well with tank, Well with pressure tank from Pump to Reservoir (Res, Well, Well-Tank-Open, Well-Tank-Pressure; Pump, Pump+).
- OBSERVED (feat-assembly js/looped-network.js:23934-23958): a button's "extensions" are TOOL_FORMS, cycled by repeated press (`enterFormSlot`: idx+1 mod n), shown by a corner triangle; no flyout. Pump has 5 forms today, Pipe 2, Valve 2; Reservoir has none (not in TOOL_FORMS).
- OBSERVED: depth (presses to reach the deepest form) before: Res 1, Pump 5, Valve 2, Pipe 2. After: Res 4, Pump 2, Valve 2, Pipe 2. Total forms unchanged; the maximum falls 5 to 4.
- SPECULATION: the gain is real but small; a 4-press cycle is still a hunt with no list in view. Strong half of the case is naming: Well is a source (groundwater reservoir), and Pump+ staying with Pump leaves each button one idea.
- SPECULATION: EPANET's toolbar gives every object its own button and has no Well; I did not fetch WaterGEMS/InfoWater docs, so no source claim about their grouping.
- Recommendation: yes, with the Insert menu rows kept as the finding path (users hunting Well under Pump). Not verified: that the Insert menu lists all forms.

## 2026-12-08, pressure tank vs open-air tank: how much to show

**Recommendation: the Properties title only. Keep the ordinary tank symbol on the map.**

- Properties title "Pressure tank T1" while the assembly is intact. It reverts to "Tank T1" after Explode. [OBSERVED dev/assemblies.md Round 13: the tank's box already shows locked rows under a sentence naming the Well; the title is the missing first line of that same reading.]
- No new map symbol. [OBSERVED dev/assemblies.md Round 17: Tom removed the joined drawing so each member draws as itself; a variant tank symbol re-opens that.]

Reasons (hierarchy):
1. A reader's first question on the map is "what kind of thing is this", answered by shape. The tank shape is correct: EPANET has one tank element, and the house rule is EPANET terms. A different shape says there are two element types, which is false. [SPECULATION, from the house rule in CLAUDE.md]
2. The open-air versus pressure difference is not a first-glance fact. Nobody scanning the map needs it; they need it once they have chosen to inspect the tank. A title is read second, at exactly that moment. [SPECULATION]
3. Map marks compete with the drawing and with labels. A second tank glyph is the "heavy mark" Tom already rejected. [OBSERVED: Tom's quote in the brief]
4. Whether the tank is part of an assembly belongs to the Well (the Well is the circle and arrow). The Well already carries that. [OBSERVED Round 17]

Cost: one new string "Pressure tank", times 27 languages (5 right-to-left). I did not check whether it already exists. A bare "Tank" title is unchanged for the open-air form, so no second string there.

Rejected: a sub-element title in the Tables or tree. It reaches fewer readers than the box a clicked tank already opens.

If he wants more on the map later, the cheapest step is the label (a "T1" suffix variant), not the glyph. I would not do it now.


## 2026-12-21 Desktop vs System/Light/Dark (Tom's question; read only)
- OBSERVED: rendered at 1280x800, Chromium, screenshots in this folder (desktop.png, light.png, dark.png, system-oslight.png, system-osdark.png). System resolves to the Light or Dark look by the OS setting (lib/HeadersFooters.lib.php:100, function r). Light/Dark use the plain sans-serif face and 5px corners; Desktop uses the computer's own UI face, 7px corners, frosted chrome, one blue (css/engcalcs.css:892).
- OBSERVED: Desktop has only a light palette; there is no dark Desktop. D rotation list = newspaper, desktop, prairie, system, platinum, rounded, space (HeadersFooters.lib.php:94); a new browser gets the day's theme until it picks.
- CITED (convention): System/Auto = follow OS light/dark (macOS, Windows, Android, VS Code, GitHub all name it so). Light/Dark = a bright/dim rendering of the product's default look.
- SPECULATION: restyling all three to Desktop shape is not false advertising by that convention, because the names promise colour scheme, not shape; but it would leave Desktop with no reason to exist and strand people who chose Light for today's look.

## 2026-12-29 Fire flow results table, feat/fireflow-design (Tom: "very confusing and unconvincing")

- OBSERVED (js/looped-network.js:88167-88186, ffTable at 87964): columns today, left to right: Junction | Static pressure | Required flow | Pressure at required flow | Available flow | Residual held | [Limited by: Junction, Flow] | [Worst effect: Asset, Pressure, Velocity, (Time), How many others] | Design limit | Runs | Failure modes. A two-tier header already exists but only over the right-hand half; the left six columns span both rows (rowSpan 2).
- OBSERVED (rendered Net3 at 1440x900, Water > Analyze > Fire flow, Run; table 908 px, 16 leaf columns, 11 top-level heads): the group heads are 0.9em bold with a hairline under them, no rule or tint that separates them from a column head; at a glance the header reads as one 16-word line. The only strong signals are the red/amber row tints (row state) and the red id links. The verdict (Failure modes: "Fire", "Fire, Design") is the LAST column, 57 px wide, wraps ("Fire, / Design"), and falls off the right edge in a narrower box (wrap scrolls sideways, js:88000 / css 6731).
- OBSERVED: "Junction" appears twice as a heading (first column and under Limited by); "Runs" (2, 14) is solver telemetry sitting between results and verdict; "How many others" sits under Worst effect but is a count of the group, not an attribute of one asset.
- OBSERVED: the first four rows are "Static failed, so not checked" spanning three columns, then blanks in Limited by / Worst effect cells. Blank cells read as "not tested" (the lang comment at lib/lang.ec.en.php:5057-5062 says exactly this about the blank).
- CITED: Gestalt common region and proximity (Palmer 1992, "Common region: a new principle of perceptual grouping", Cognitive Psychology 24) is why a spanning group head with a rule beneath it groups better than a heading word alone; and Nielsen Norman Group's table guidance puts the answer/status column near the identifier. SPECULATION that these apply at this table's density; not measured with readers.
- SPECULATION: the reader's first question is "did this junction pass?", the second "by how much?", the third "why?". The table answers them in the order 3,2,... verdict last. Moving the verdict beside the id fixes the order without adding a word.
- SPECULATION: a vertical divider helps only as a group boundary, and only if the group heads also get a rule; a divider alone, under unlabeled heads, adds a line without a name. The existing hairline per row is the only border (css 6746), so a 2 px inline-start border on the first column of each group at --ec-border costs nothing in width (border-collapse: collapse; add to th/td of the first leaf of each group).
- SPECULATION (not a hierarchy matter, flagged for Sue/Mary): "Design limit" and "Runs" could move behind a ? or into the CSV only.
