# Wish list — data-entry-clerk

- **I add rows here; I never edit `dev/ROADMAP.md`.** Promoting a row is Tom's call.
- **Every row carries a citation and an honest size.** A row with no source is a guess.
- **Rank honestly, including against myself.** Something I found is not thereby important.
- **State the case once and do not campaign.**

## 1. Widen Task 186 to say what my seat needs it to say: paste-IN must be able to CREATE elements, not just edit them, and From/To + X/Y must become real columns

**Already on the roadmap** — `dev/ROADMAP.md` Task 186, priority 50, "Make the Tables pane
spreadsheet-interoperable." I am not proposing a new task; I am flagging that the task as worded
does not cover the case my seat exists to name, and I want the gap on record before it is built the
narrower way.

Task 186's own text scopes paste-IN as "paste parsing, per-column unit handling, undo integration,
and validation of every pasted cell" against rows the pane "already builds" — which are, by
`paneTableElements()` (journal, this session), one row per EXISTING `doc.nodes`/`doc.links` entry.
Built exactly that way, Task 186 lets a clerk overwrite the elevation and demand of 400 junctions
that already exist. It does not let a clerk CREATE those 400 junctions from a pasted spreadsheet,
because there is no "this ID is new, make it" branch anywhere in the pane today, and it does not let
a clerk type a pipe's From/To or a node's X/Y at all, because those columns are plain text
(`paneColEnds()`) or absent entirely (no X/Y column exists in any of the six specs).

That is the actual shape of "400 pipes from a marked-up plan set": an ID, two endpoints, a
diameter, a length, a roughness — six values, four hundred rows, and two of the six (the endpoints)
are exactly the thing this page treats as un-typeable identity. A paste-in that only touches scalar
columns saves real time but does not touch the workflow I was hired to look at.

**Size, honestly:** large, and larger than Task 186 as scoped. Row creation needs an ID-collision
story (does a pasted row with an unknown ID create, and with a known one edit — EPANET's own
`.inp` files answer this by section, which is worth reading before designing it), and a
From/To column needs a decision about what happens when a pasted node ID does not exist yet in
either direction — build both ends, or refuse the row and report it, the same as the `.inp`
importer already does for a dangling reference. I would sequence it AFTER Task 186's own two-phase
plan (OUT first, then IN on existing cells) rather than instead of it — the existing plan is not
wrong, it is just not the whole of what I would ask for. Say so explicitly if 186 is picked up: the
scalar-only version is real progress and should ship; it is not the finish line for volume entry.

## RE-RANKED 2026-09-04, second invocation: item 2 drops below the market-researcher's CSV-import row

Tom asked whether there is an industry standard for a keyboard door to new assets. There is one —
EPANET's own Add button, cited below — but researching it wider surfaced something more important
than the answer to that literal question: **every commercial tool I could source (Bentley
WaterGEMS's ModelBuilder, importing Excel/Access/shapefile; QGIS's delimited-text-layer path)
answers "I have hundreds of elements to enter" with a mapped FILE IMPORT, not a per-element keyboard
door.** EPANET's Add button is real, but it reads as EPANET's answer to adding ONE object without
reaching for the mouse, not as the industry's answer to volume. Full citations: journal, this
session.

That lines up with `dev/agents/market-researcher/wishlist.md` #1 (CSV/GPX import of surveyed
points), which I did not know about when I first ranked item 2 and which was reached from a
completely different angle (what a field survey actually produces, not what a keyboard seat wants).
**I am moving that row above my own item 2 in my own ranking** — a mapped import of an
id/x/y(/elevation) file is closer to what "400 pipes from a marked-up plan set" actually needs than
a keyboard-only Add button would be, because it removes the per-row round trip entirely rather than
shortening it by one click. I still think item 2 (below) is worth having eventually — a one-off
added junction with no click is a genuine convenience — but it is now THIRD in my own order, behind
both Task 186's widening (item 1) and the market-researcher's import row, and I am saying so against
my own earlier ranking rather than defending it.

## 2. A "New junction" action that does not require a canvas click first — EPANET's Data-Browser-Add-button shape

**Not found on the roadmap** under this framing (searched for "keyboard", "tab order", "surveyor",
"coordinate import" — nothing). Closest existing precedent in THIS repo is the pattern-editor's
one-field-instead-of-24 decision (`js/looped-network.js:23656-23661`), which is the same argument
one level down: fewer required pointer/tab round trips per typed value.

**CITED**: EPANET's Data Browser Add button creates a new junction/pipe/etc. from the object list
directly, opening its editor dialog without a map click first (see journal for the exact quote and
source). `lpn_` has exactly one door to a new node — the canvas pointer click — confirmed by reading
every call site of `addNode()`.

I am ranking this BELOW Task 186's widening because it only saves the "click to place" step for one
element at a time; it does not remove the 400-round-trips problem the way a working paste-in would.
It is also a genuinely harder DESIGN question than it looks, and I want to be honest about that
rather than undersell it: this page is positional by nature (a map, a geographic project stores
real longitude/latitude), so a node "added" with no click has no honest place to be born. EPANET's
own map is not geographic in the same sense ours can be, so its Add-button answer ("appears at some
default, then you move it") may not transfer cleanly to a geographic `lpn_` project. I would want
that question answered by the `utility-planning-engineer` or the geographic-projects document,
not invented here.

**Size:** medium engineering, genuinely open design question underneath it. I would not build this
before Task 186's widening (item 1) is at least decided, because a working paste-in solves the same
underlying complaint for the volume case this seat actually cares about, and may make this item
unnecessary for anyone entering more than a handful of elements by hand.

## 3. Arrow-key (Up/Down) navigation between property-popup fields, matching EPANET

**CITED**, same EPANET source as above: Up/Down arrow keys move between properties in EPANET's own
Property Editor, in addition to Tab. `lpn_`'s popup has Tab only (confirmed: no keydown handler
touches Up/Down inside `wirePopup()` or the field builders).

This is a small, honestly small, want. It would save nothing structural — Tab already reaches every
field in the right order — it would only match a muscle memory EPANET users already have, and it is
trivially muffleable (nobody who does not press an arrow key ever notices it exists). I am ranking
it low on purpose: it is the kind of thing my seat notices because it is cheap to notice, not
because it is where the real friction is. The real friction is items 1 and 2, and the gesture counts
in my journal say so by two orders of magnitude.

## 4. Say out loud, somewhere a new user finds it, that the Tables pane is the fast way to type numbers into many elements

**OBSERVED**, my own finding this session, not cited from outside: the Tables pane's tab order
already happens to be correct (see journal), so once elements are placed, typing their properties
through the Tables pane costs roughly a quarter of the pointer actions that the property-popup path
costs per element. Nothing on the page says so — no tooltip on the Tables toolbar button, nothing in
the walkthroughs URL I did not fetch this session. This is a documentation/discoverability want,
not a code want, and it costs one sentence in a tip or a walkthrough, not a feature. I am ranking it
above item 3 because it is nearly free and could be shipped correct on the first try, but below
items 1 and 2 because it does not remove the topology/position ceiling that Tables editing hits no
matter how well it is signposted.

## Disagreement with the roadmap's own framing, stated once

Task 186 is written from the OUT-first argument — "a model that already exists in a spreadsheet is
the case Tom named" — which is a reporting/submittal framing (the network is already built here;
get numbers OUT to a deliverable). My seat's case is the mirror image: the network does NOT exist
here yet, and the plan set is the spreadsheet. Both are real, and OUT is probably still right to
build first since it "cannot corrupt anything" (186's own words) — I am not asking to reorder that.
I am asking that IN, when it is scoped, be scoped against MY case (create, not just edit) and not
quietly narrowed to the safer half of the same problem.

## 5. Task 595's build proposal: the seven bindings (this seat's own answer, not yet Tom's)

Full research and the collision table are in the journal, third invocation, 2026-09-06. Summary of
the finding before the table: **no comparable tool binds a bare letter to tool selection.** EPANET,
QGIS and ArcGIS Pro document none; epanet-js binds exactly one letter (`Y`, scenario toggle, not a
tool) and its one asset-creation shortcut is a modifier held during an active drag, not an idle-state
key; AutoCAD's alias culture is real but lives inside a dedicated always-focused command line, a
mechanism `lpn_` does not have. **So this is not "join a convention" — it is "invent one," honestly,
and the proposal below is mine, not an industry standard's.**

Given that, I would still build it — a one-off Add without a mouse trip is a real, if small,
convenience — but I would pick letters by MNEMONIC clarity over any borrowed scheme, since there is
no scheme to borrow faithfully:

| Element | Key | Why this letter |
|---|---|---|
| Junction | `J` | Unambiguous initial, and the element a clerk places most |
| Reservoir | `R` | Unambiguous initial, no collision with anything |
| Tank | `T` | Unambiguous initial, no collision with anything |
| Pipe | `P` | Unambiguous initial, and the second most common placement |
| Pump | `U` | `P` is taken by Pipe; `U` is the second letter and reads as "pUmp" once shown on the tool's own tooltip — no perfect letter exists once Pipe has first claim, and this is the honest trade-off, not a discovery |
| Valve | `V` | Unambiguous initial, no collision with anything |
| Text | `X` | `T` is taken by Tank; `X` is arbitrary but is the character already used suite-wide for "close/remove," which risks the opposite mnemonic (Tom, if reviewing, may prefer a different arbitrary pick — I have no strong case for `X` over any other free letter here) |

**The gate, restated as one line of code, not a new design:** every one of the seven listens through
the SAME check the file already uses twice (`isTextEntry()` at `js/looped-network.js:29055`-ish,
`keyboardIsTyping()` at `:8330`) — `if (isTextEntry(e.target)) { return; }` before the bare-letter
branch fires. No new predicate is needed; reuse the existing one so the guard cannot drift from what
Delete and Ctrl+Z already enforce.

**Muffle:** the key calls the SAME `setMode('add-junction')` etc. the toolbar buttons already call
(`js/looped-network.js:19074`-`19080`), so a person who never learns the key sees nothing new on the
page. Discoverability costs one `title` attribute per existing toolbar button (`"Junction (J)"`-
shaped) — no new UI surface, no tooltip nobody asked for, no dialog.

**My ranking, restated once more:** third, behind item 1 (Task 186 widened to CREATE rows, not just
edit them) and the market-researcher's CSV/GPX import (Task 592, now raised to priority 75 by Tom).
The arithmetic: a tool-select key saves one click per TOOL SWITCH, not per element placed — for 400
junctions placed with one tool held the whole session, this saves at most a handful of clicks total,
while 186-widened and 592 each remove a per-ELEMENT round trip, 400 times. I would build 592, then
186-widened, then this — in that order — and I said so before Task 595 existed and am saying it
again now that it does.

## CORRECTION to item 5 (2026-09-06): the keys are DIGITS, not initials

My seven-letter proposal (`J R T P U V X`) is withdrawn. Tom read the bindings out of epanet-js
itself: `1` Select, `2` Junction, `3` Reservoir, `4` Tank, `5` Pipe, `6` Pump, `7` Valve,
`8` Customer, `M` multi-select, `Ctrl+K` search. Matching that where our objects match costs nothing
and buys an EPANET user's existing muscle memory; my letters bought a mnemonic and paid for it with
two collisions in seven. See my journal for what I got wrong in the research and the rule I have
written for myself about documentation-only answers.


## UPDATE 2026-09-06 to item 1: Task 186 raised to priority 100 and I was asked to design the selection model — full spec in journal, ranking within it stated here

Task 186 (spreadsheet-interoperable Tables pane) went to priority 100 and its roadmap text now
names this seat directly, asking for the selection model before it is built. I answered in full in
the journal, fourth invocation, 2026-09-06 (later) — anchor+focus selection matching Excel/Sheets,
key-by-key behaviour at the edges, what lands on copy, and the one behaviour (native browser
selection cannot span multiple `<input>` cells at all, so range-copy MUST be built on application
state and a `copy` event listener, never on native drag-select) that breaks the whole feature for a
spreadsheet-literate visitor if it is missed.

**My shipping order, restated here because it is a ranking and this file is where my rankings
live:** (1) range copy via Ctrl+C/drag/Shift+arrows, whole-table copy with headers and units — the
one piece with no safe partial version; (2) single-cell and range arrow-key navigation within one
table, including the `type="number"`→`type="text"` migration every cell needs first, because it is
the highest-volume keystroke in the whole spec; (3) Home/End/Ctrl+Home/Ctrl+End, real but
per-session rather than per-row; (4) paste-IN of a multi-cell block onto EXISTING rows, which is
real work with its own open questions (ID-collision, validation) and not a slice of 1-3; (5)
Ctrl+Shift+PageUp/PageDn to switch tables, which Tom's own words already rank "lower priority, but
very cool" and I agree with him.

**This does not change my item-1 ranking above** (paste-IN must be able to CREATE elements, not
just edit them) — that remains a request about SCOPE (what Task 186's "in" direction should
eventually cover) and is now item 4 of the shipping order for THIS piece of it, still after the
copy/navigation work that has no design questions left to answer. I am recording both because they
answer different questions: this entry is "in what order should the approved spec ship," the
original item 1 is "the approved spec's IN direction is narrower than my seat needs, widen it
before it is called done."

## UPDATE 2026-09-08 to item 1: paste-onto-EXISTING-rows has shipped; the remaining gap is narrower

**OBSERVED** (journal, fifth invocation): `panePasteAt()` (`js/looped-network.js:13677-13711`) now
tiles a copied spreadsheet block onto the Tables pane's current selection, with validation, undo
and a notice reporting what was refused or dropped. This closes the "no Add row control... no path
by which typing could ever set a pipe's endpoints" complaint for SCALAR properties of elements that
already exist — that part of my original item 1 is done.

**What is still missing, unchanged from the original ask:** row CREATION by paste. The function's
own comment says so directly: *"IT CANNOT GROW THE TABLE... Anything past the last row or the last
column is dropped and COUNTED."* From/To and X/Y are still not typeable at all (unverified again
this session whether that half changed; not re-checked). **Ranking unchanged** — still item 1,
still behind nothing I found reason to move it behind — but the size of the remaining gap is
smaller than when I wrote the original entry, and a future invocation should re-verify the
From/To and X/Y claim before repeating it, since the paste mechanism clearly moved since 2026-09-04.

## UPDATE 2026-09-09 to item 1: Task 610 split out, gated on this seat's own cell-format spec — delivered

Task 186 was split; the row-CREATION half is now Task 610, and Tom read this wishlist and wrote
*"I am sympathetic,"* then set three conditions, one naming this seat directly: pipe-vertex cells
need a stated format before anything is built. **Delivered in full**:
`dev/agents/data-entry-clerk/task-610-vertex-cell-spec.md` — the cell format (single `/`
separator, flat list, lat/lon or x/y per project type per CLAUDE.md's coordinate-order rule, why
a WKT-shaped nested format would be shredded by `libPasteCells()`'s own whitespace fallback on a
vertex-only paste), my endorsement of the Junction-coordinate-columns condition (no reservation —
it is the oldest gap I found, first invocation), and my recommendation on the ID/endpoint refusal
condition: validate the whole pasted block before writing anything, refuse the whole paste on any
row's failure, never a partial commit — the row-340-of-400 question the task asked me to answer.
Journal, sixth invocation, has the short version and the reasoning.

## 6. Projected-CRS entry, ranked LOW, against Tom's direct request 2026-09-11

Full review: `dev/coordinate-entry-clerk-review.md`, journal seventh invocation. Tom asked me
directly whether to build UTM-then-more or the whole library at once. My answer: **proj4js, not
hand-rolled UTM**, if this is built at all — UTM cannot extend to State Plane's own projection
families without a rewrite, and proj4js already is the extensible, EPSG-keyed library. State Plane,
not UTM, is what I would actually expect handed to me in US utility work (CITED in the review file),
which agrees with Tom's own worry.

**Ranked below everything else on this list that touches volume entry directly** — a CRS picker
saves at most a per-session unit-conversion step; there is no typed-coordinate entry surface of any
kind today (item 1/610's still-open half), so a projected-CRS mode would be built on top of a
feature that does not exist yet. No urgency, per Tom's own framing (a development branch, not a
near-term ship) — I agree with that framing from my own seat, more strongly than I expected to
before writing the review.

## 7. Task 674 (already largely built): move the table's coordinate columns to the END of the typed fields, not right after Elevation

**Already built, branch `674-coordinate-entry`** — not a new feature request, a placement correction
before merge. Full arithmetic: journal, eighth invocation, 2026-09-15.

As built, the Junctions/Reservoirs/Tanks tables put X and Y in slots 4-5, directly between Elevation
and every other typed field (Demand, Fire flow, Level...). Because coordinate cells are real, typeable
`<input>`s (unlike a plain/result cell, which the table already excludes from Tab via `tabIndex = -1`),
this interrupts the one continuous keyboard run the table gives a clerk today, on every one of 400
rows, for the ordinary clerk who positions nodes by pointer and never types a coordinate — measured at
roughly 800 unwanted Tab stops for 400 junctions, landing in a box that actually moves the node if
mistyped. **Moving the same two columns to the end of the typed fields (after Fire flow, before the
read-only results) removes the interruption entirely for that clerk**, because a trailing unwanted
column can be skipped by simply not tabbing that far and clicking the next row instead, where a middle
one cannot be skipped without leaving the keyboard. This costs nothing to a clerk who DOES want to
paste surveyed coordinates in bulk, since paste-onto-existing-rows already works by clicking the drop
cell directly, independent of column position.

**I would NOT ask the popup to match** — see the disagreement recorded below. The table and the popup
are used at different volumes and, on my own metric, do not have to agree.

**Size:** trivial — reordering `cols:` array entries in three specs (`buildPaneTables()`), no new
mechanism, no `js_module_wiring_check.php`/`focus_order_check.php` implications I can see (worth a
second look by whoever ships it, since `focus_order_check.php` is exactly the check that watches
per-row keyboard-stop cost).

## 8. Popup group collapsing: build it, but open by default and remembered per browser — ranked as a small, cheap correctness item, not a volume-entry fix

Full arithmetic and citations: journal, ninth invocation, 2026-09-15. Short version: collapsible
`<details>`-style groups in the property popup (ID / Dimensions / Flow and pressure / Quality /
Custom) cost a volume clerk **nothing** if they ship open by default and stay open unless the
reader collapses one — which is the page's own existing rule for the two places it already uses this
exact element (`customPropBox()`, `multiSection()`, both `js/looped-network.js`, both commented
"OPEN... collapsing is something the reader does, never the default"), and matches Tom's own
2026-08-18 ruling against the old Settings-box accordion (*"No need ever to collapse; just
scroll/jump to your section"*). Shipped collapsed-by-default with no memory, the same feature costs
up to 800 extra clicks across 400 elements — arithmetically the same shape as my table finding
below, on a different surface.

**It does NOT pay back the 800-keystroke table debt** (item 7 / Task 674) — that is a Tables-pane
column-order question and this is a popup field-grouping question, and I found no code path where
one touches the other. Tom's own sentence ties them together ("accepted that cost until columns
become customizable... is collapsible grouping the thing that pays it back") and my answer is no:
name the two as separate remedies rather than let one stand in for the other.

**Ranked low** — it is real, and I would ship it (open-by-default, remembered per browser in a
furniture-shaped `localStorage` key, never in `serializeProject()`), but it saves at most a handful
of clicks a session for someone who collapses a group they never use, not a per-row or per-element
cost the way items 1, 2 and 7 are. I would not build it before anything else on this list.

## UPDATE 2026-09-16 to item 7: the 800-keystroke number was row-major only — Enter-down (already shipped) removes most of it, column hide/reorder removes the rest

**OBSERVED**, journal tenth invocation: `js/looped-network.js:16668-16670` already moves focus DOWN
the same column on Enter, not across the row — shipped, not proposed. My eighth-invocation
800-keystroke count assumed a clerk tabs across a full row per element (row-major); it says nothing
about a clerk filling one property down a whole column at a time (column-major), which the page's own
"place by pointer, fill properties second" structure already pushes a clerk toward. **Column-major
pays zero for coordinate slot position, at any placement.** Row-major still pays a real, smaller cost
— unchanged from the eighth-invocation number for that one workflow only.

**Re-ranking, honestly, against myself:** item 7 (reorder coordinates to the trailing end) is no
longer the strongest available fix — see item 9 below, column hide/reorder, which a row-major clerk
can use to remove coordinate columns from their Tab path entirely rather than merely moving them
somewhere cheap to skip. I would still ship a sane default order (late, not mid-row) since a
first-time clerk has not found the hide control yet, but I am retracting the claim that reordering
alone is the fix — it is the cheap partial fix; hiding is the complete one.

## 9. Column hide and reorder for the Tables pane — Tom has agreed in principle; full design in journal, tenth invocation

Not previously on this list under this name — Tom proposed it himself, 2026-09-16 ("if things are
radically spreadsheet-like, Declan can hide and reorder any columns he wants to hide"), directly
answering my own repeated "customizable panes" framing from the seat's own opening brief. Full design
in the journal: per-table scope, one furniture key (`LPN_PANECOLS_KEY`, outside
`serializeProject()`, matching the pattern `lpn_furniture_check.php` already enforces), ID pinned
non-hideable, a per-table "Columns" popover plus a header-right-click "Hide this column" shortcut for
speed, and — the question only this seat asked — **paste onto a table with hidden columns SKIPS
them** by removing a hidden column from `paneCols(spec)` entirely, which means `panePasteAt()`'s
existing "ran off the last column: dropped and COUNTED" behavior already covers it with no new code
path. Rejected REFUSE (punishes the clerk the feature is for) and rejected Excel's own actual
hidden-column paste behaviour (writes into cells you cannot see — a documented user trap, and the
opposite of how this codebase already treats a filtered-out row).

**Ranking: above item 7 (which it supersedes as the complete fix rather than the partial one), below
items 1/610's still-open row-creation half and the market-researcher's import row** — it is real and
Tom has already agreed to it, but it still only removes a Tab-crossing cost for the row-major
workflow; it does not remove a round trip the way row creation by paste or a mapped import would.

## Disagreement with Tom's own framing of Task 674 (2026-09-15), stated once

Tom's question treated table placement and popup placement as one decision — "Option 1... put
coordinates immediately after ID... Option 2... at the end" — and leaned toward Option 1 for both. My
own reading of the built code says these are two different questions with two different right answers
for my seat: the table pays a real, row-multiplied cost for a middle placement that the popup does not
pay at all, because the popup is opened once per element rather than typed down many times. I would
keep coordinates early in the popup (Option 1 there is genuinely harmless, and it is where the
EPANET/PNEZD "order of fundamentalism" argument actually applies) and move them to the end of the
typed columns in the table (functionally Option 2, but past every OTHER input, not merely past
Elevation) — not because Tom's instinct toward Option 1 is wrong, but because it is being asked to
answer two questions that do not have the same answer.

## 10. Customer bulk-entry (Task 247): typed LINK column, never a silent nearest-pipe guess — a condition on the build, not a new row

Raised 2026-09-17, answering Tom's direct question about the "location, link, location, link" input
shape (journal, eleventh invocation). Not a request for a new feature — Task 247's own design
document already stores `link` + `t` and derives the node, so this is a condition on HOW customers
get created in bulk, not a new mechanism.

**The two-column-per-row shape (location cell, link cell, one row per customer) is fine and is what
this page already does everywhere else** — no disagreement there, and Enter-down-column
(`js/looped-network.js:17008`, master, checked 2026-09-17) makes it cheap to type. **The condition:
LINK must be an explicit, typed/matched value on import, never a silent nearest-pipe geometric guess**
— a plan set already states which main serves which service, which is exactly the information a
geometric guess cannot recover reliably at a parallel-main or intersection case, and the failure is
silent (the meter still draws, the demand still solves, it is on the wrong main). This is the same
class of danger CLAUDE.md already names for elevation fill and for units: a value that changes the
solved answer must never be quietly substituted for what the user actually has.

**Ranking: below item 1/610 (row creation generally) since it depends on that shipping first for any
element kind, and it is a condition on that build rather than a separate one — I am not asking for
separate work, only that whoever builds Task 247's bulk-entry path reads this before writing the
importer.**

## 11. Library import: per-library checkboxes, not per-entry — do not build a 200-row picker

Raised 2026-09-17, journal eleventh invocation, **SPECULATION** (did not read the importing branch's
own code this session; the branch was not given to me). Someone importing a colleague's pipe-type
library wants nearly all of it, which makes a checkbox-per-entry picker the wrong-shaped tool in the
common case: default-checked costs a hunt-and-uncheck across 200 rows to find the few you don't want,
default-unchecked costs ~195 clicks to get what "import the library" already meant for free.
**Per-library selection, then ordinary multi-select-and-delete in the Tables pane to prune the few
unwanted entries**, is cheaper in the common case and no worse in the rare one, and it reuses a
mechanism (row selection/delete) this page already has rather than asking for a new one.

**Ranking: low — this is a "don't build it this way" flag, not a feature I am asking for.** If a
filter box above a checkbox list is wanted for a genuinely large library, I would want to see the
library's real size before agreeing it earns the extra control; import-then-prune may still win.

## 12. CSV/point-file import: a format chooser is the SAFE answer for northing/easting order, and should not be replaced by a magnitude guess

Raised 2026-09-17, journal eleventh invocation. **CITED** (full citations in the journal): PNEZD and
PENZD are both real, named Civil 3D/survey conventions and differ only in which of
Northing/Easting comes first; a wider survey (CivilGEO's own documentation) names at least eight
distinct orderings varying independently on point-ID presence, description presence, and
coordinate order. **The coordinate-order axis is the one that matters** — a wrong point-ID or
description guess is visibly wrong the moment you look at the import; a Northing/Easting swap is
not, and can place a whole survey at a plausible-looking wrong position. This is the same shape of
danger CLAUDE.md's own lon/lat-vs-lat/lon rule already exists to guard against, from a different
door.

**I would build: (1) a plain-language (not acronym) chooser for coordinate order as the one
mandatory question; (2) simple ID/description presence toggles, lower priority since a wrong guess
there is self-evident; (3) read a header row when present and trust it over any chooser default,
falling back to the chooser only when there is none.** I would NOT try to auto-detect coordinate
order from value magnitude — it is exactly the kind of guess that passes on the examples you tried
and fails silently on the plan set you didn't.

**Ranking: this is a correctness condition on the CSV-import branch, not a new priority of my own —
I would not delay that branch to build it elaborately, but I would treat skipping the coordinate-
order question as a defect, not a simplification, given how silent the failure is.**

## UPDATE 2026-09-19 to item 1: Task 186 is CLOSED (2026-09-08), the create-rows gap now has its own number, Task 610, and I re-verified it carries exactly the gap this row named

**Re-checked against the current tree, not just trusted from memory, per the rule that an
OBSERVED finding decays.** Task 186 (the tables interface generally) closed 2026-09-08 with the
two unbuilt halves — paste that CREATES rows, and this item's own original complaint — split into
Task 610, still open at priority 50, its text naming the gap this row raised word-for-word: an ID
that can create, and From/To/X/Y becoming typeable. **This item's original ask is therefore no
longer an unrecognized gap in a closed task; it is Task 610's actual scope, on the roadmap, in
Tom's own words, with him "sympathetic."** Nothing further for me to flag here — I would delete
this pointer as satisfied except that the roster's own provenance rule wants the correction on
record with a date CHECKED, not just a date found: **checked 2026-09-19.**

One condition of Task 610 (§2.1 of `dev/agents/data-entry-clerk/task-610-vertex-cell-spec.md`,
the Junction table's own X/Y/lat/lon columns) has separately shipped under Task 674 — confirmed
this session by reading `paneColCoord()`, `js/looped-network.js:17097`. What remains open in 610
is the vertex-cell format itself (delivered, journal twelfth invocation adds a sourced ranking of
five candidates against Tom's own list) and the paste-that-creates mechanism (still unbuilt,
confirmed this session — no `paneColVerts` anywhere, `panePasteAt()`'s own comment still says it
cannot grow the table).

**Ranking unchanged**: still the top of this list by my own arithmetic (a per-row round trip
removed 400 times), still behind nothing else here.

## UPDATE 2026-09-21 to item 1/Task 610: measured entry speed against Tom's direct question; ranking unchanged

Tom asked by name whether the spreadsheet work on `feat/tables-spreadsheet` is fast enough for a
volume clerk. **OBSERVED/SPECULATION, this session (see journal, thirteenth invocation, for the full
citations and the numbers)**: a committed cell costs roughly 6 ms of layout (Task 690's own fix,
measured on a 92-junction Net3 in a real browser, already merged at the top of that branch) plus an
estimated 2.6 ms+ of full-document save that fires on every commit and is not debounced (my own
synthetic Node.js benchmark, not a real-browser number — flagged as the weaker of the two). Against
a clerk's own achievable typing cadence that is single-digit-percent overhead, not the "unbelievable"
delay Tom had been describing before this round of fixes landed. **Yes, fast enough, on a ~400-element
network, on the evidence I could gather without a browser this session.**

**This does not move Task 610 off the top of my list.** Entry speed answers "how fast can I type
into a network that already exists"; Task 610 answers "how do I get 400 junctions to exist at all
without a canvas click each" — the larger of the two numbers by a wide margin, and untouched by this
round of fixes. Said to Tom directly, in those words, so the honest ranking does not read as
downplaying real work he just shipped.

## UPDATE 2026-09-27 to item 1: Task 610 (paste creates rows) is reported merged today — re-verify next session, and a new item 0 for Task 690's next piece

**Not independently re-verified this session** (the orchestrator's brief states row-paste/Task 610
merged today, `feat/row-paste`; I did not diff it against my own spec myself) — flagging as
SPECULATION-pending-confirmation, not re-ranking item 1 off the top until a future invocation reads
the merged code and checks it against `dev/agents/data-entry-clerk/task-610-vertex-cell-spec.md`
and my own `declan-610-spec.md` ask (ID-collision-between-two-pasted-rows, From/To ordering,
per-type required columns, the post-paste notice wording). If it holds up, item 1 closes and this
list's top slot opens for whatever is below it.

## 0. Task 690's next piece, by my own count today: Ctrl+Enter fills a standing multi-cell
selection without collapsing it

**OBSERVED, checked 2026-09-27** (journal, fourteenth invocation, has the full re-verification):
rectangular multi-cell selection, Ctrl+D fill-down, and paste-tiling (copy one cell, paste into a
larger selection) are ALL already shipped on master — three of the six candidates the orchestrator
asked me to weigh needed no build at all. Fill handle drag is explicitly parked as a separate build
(Tom's own words). Series fill and fill-right are real spreadsheet conventions but fit this page
poorly (ID-collision risk for series fill; adjacent columns here are different quantities, not
repeats, for fill-right) — ranked last of the six, not recommended next.

**What is left, and it is small:** Tab and Enter always collapse a standing selection to the next
single cell rather than cycling within it (Excel/Sheets keep the range highlighted). The
consequence is a one-time reselect-after-typing cost per fill operation, not a per-row cost — real,
but smaller than anything Task 610 touches. **Ctrl+Enter — write the anchor cell's now-committed
value into every settable cell of the standing selection, keeping the selection — closes this gap
without touching Tab/Enter's existing navigation behavior at all**, and is a small, well-scoped
build: full spec written to the scratchpad this session, not the live tree (per the mid-task instruction
not to write there): `declan-ctrl-enter-spec.md`, destined for `dev/task-690-ctrl-enter-spec.md`
once the orchestrator commits it.

**Ranking: below item 1/Task 610 while its merge is unconfirmed by this seat, above everything else
on this list that touches the Tables pane** — it is the cheapest remaining Task 690 piece I can see
today, it reuses `paneWriteCellText`/`setProp()`/`saveUndoSnapshot()` exactly as Ctrl+D already
does (no new write path, no new scenario interaction, no new unit-handling rule), and it is the one
candidate of the six the orchestrator named that is not already shipped or already poorly suited to
this page.

## New wishlist row — 2026-09-28, Task 738: Tables-pane filter should stay union'd with edited rows, not toggle standing/snapshot

**Source:** Tom's Task 738 question and my journal entry the same date (full reasoning and OBSERVED/
CITED citations there — `js/looped-network.js:22540-22554` for today's deliberate standing design,
`:24921-24957` and `:47143-47170` for the two gesture traces, Excel AutoFilter's documented
Reapply-only-on-demand behavior and QGIS's "Show Edited and New Features" filter mode as external
precedent).

**The ask:** when a Tables-pane row is edited such that it would now fail the standing filter it is
shown under, keep it visible (union of "still matches" and "edited since the filter was last
applied") instead of removing it immediately on commit. Reuse the existing "Filter in table" button
as the deliberate reapply action (collapses the view to current matches only) and the existing "Show
all" button as the full escape — no new toggle control.

**Why I rank this over Tom's own proposed toggle:** a toggle asks the clerk to make (and remember)
a per-filter decision before they know they need it — the first surprise still happens once, then
the toggle is "discovered," same shape as every other opt-in safety net this seat has flagged
before. The union rule removes the surprise unconditionally, costs no extra gesture in either of the
two real workflows (bulk Ctrl+Enter fill, or row-by-row typing down a filtered column), and needs no
new UI element — it reuses the two filter buttons already on screen for what they would otherwise be
redundant with a toggle for.

**Size:** small-to-medium. Needs a per-table "touched since filter" id set (precedented shape:
`spec` already carries per-table view state, e.g. `spec.sel`) and a one-line OR into
`paneTableElements()` (`js/looped-network.js:22590-22593`). I have not written or tested this; I am
not the seat that sizes implementation, only the one naming the gesture cost that decides which shape
to build.

**Rank:** below Task 186's widening (row 1) and the market-researcher's import row — this is a
smaller, single-behavior fix, not a structural gap in how volume entry reaches the page at all — but
above small conveniences like the digit-key toolbar reorder, because it touches a feature (filtering)
that is now a direct precondition of the highest-leverage batch action on the page (Ctrl+Enter fill),
which just shipped.


<!-- 2026-09-30, Task 721, filed by the orchestrator from the seat's own text -->
## New wishlist row — 2026-09-30, Task 721: "Apply scenario X to scenario Y", not a Sheet, is the one gap this seat would actually ask to close

**Source:** Tom's Task 721 question this session and the journal entry above.

**The ask:** a `scenarioMenuRows()` row — "Apply [scenario] values to this scenario…" — offering
any non-active scenario as source, writing its overrides onto the active scenario the same way
`pushBaseToScenarios()` already writes Base outward (same confirm-with-count pattern at
`:4812-4816`). This closes the one real gesture gap my own trace found in "copying one scenario's
values to another": today it is a manual switch/copy/switch/paste workaround through the Tables
pane; a dedicated command removes three of those four steps.

**Why not the Google Sheet:** a connected Sheet does not remove any UI this page needs — scenario
create/rename/delete/switch/push still have to exist for someone not using a Sheet, so it is a
SECOND alternatives-management surface, not a replacement for the first. Its stated draw (avoid
building alternatives-management UI) does not hold once `pushBaseToScenarios()`'s existing pattern
is the template — the remaining gap is one menu row, not a subsystem. Its real cost is in IDs,
renames, deletions and units re-introducing, in an external tool the app cannot validate, exactly
the hazards the app's own element-ID-keyed override model and declared-unit-family fields already
eliminated (see journal entry). The Tables pane's existing clipboard TSV round trip
(`paneCopyTsv()`, `js/looped-network.js:24823`) already gives the “move data through a spreadsheet”
value with none of that risk, no account, and no network wait, for anyone who genuinely wants to
stage an alternative in Sheets before pasting it in.

**Ranking:** below Task 610/paste-creates-rows confirmation (still item 1, pending my own
re-verification) and the Task 738 union-filter row — this is a small, single-command build, real
but not high-volume on its own; above general polish items like the scenario-menu sort, because it
removes actual round-trip gestures rather than reading gestures.

## New wishlist row — 2026-09-30, scenario menu: keep alphabetical for named scenarios, but check `openMenu()` for type-ahead before assuming it exists

**Source:** Tom's same-session question on sorting the scenario menu and giving it type-to-jump.

**The ask:** no objection to sorting scenario rows (after Base) by name — the list stays small
enough that alphabetizing costs nothing measurable and matches how Tom's own worked example
(Alternative A/B) already reads. **Before building type-to-jump, confirm whether `openMenu()`
already gives its rows native browser type-ahead or needs it hand-built** — I did not verify this
in the code this session (SPECULATION, unverified); if `openMenu()` renders a plain custom `<div>`
list rather than a native `<select>`, first-letter-jump does not come free and is worth its own
small spec before Tom is told it's covered.

**Ranking:** low — a small, low-volume convenience (a handful of scenarios, not hundreds of rows),
worth a one-line confirmation before being called done, not worth a dedicated build session on its
own merits.


## New wishlist row -- 2026-10-03, Task 757: "Show only selected on map" in the Tables pane

**The ask:** one menu item on the cell and heading menus, plus Ctrl+Shift+L, that freezes the current map selection as the row set of every table (AND-ed with any Find filter), with the banner and the existing Show all as the way out. Snapshot, not live. New rows pasted or drawn while on join the set. Pressing it again with an unchanged selection clears; with a changed selection re-snapshots.

**Why it ranks high for my seat:** it composes with the shipped Ctrl+Enter, fill handle and row paste, which all act on rendered rows, so a map box-select becomes a bulk-edit scope in about 6 gestures total. Edits cannot make a row leave it.

**Ranking:** just below paste-creates-rows confirmation, above polish items.

## 2026-10-06 additions (Settings table; tag SPECULATION, see journal)

- **S1. Settings table: row per HELD override, Value the only focusable cell, one atomic View value.** Size: medium if built from the existing pane spec (fill, paste, filter inherited). Ask: blank paste never clears; Delete key and "Clear override" are the only clears.
- **S2. Scale stored and shown as ground metres per CSS pixel; 1:N derived at 96 px/in; corners read-only.** Size: small, but a definition Tom must approve.
- **S3. Fixed (non-alphabetical) row order and a Category value list in the filter.** Size: small.
## New wishlist rows -- 2026-10-08, Task 721 stage 6 (append to dev/agents/data-entry-clerk/wishlist.md)

### A. Scenarios and Alternatives as TABLES-PANE TABS, not modal managers
Grid rows = scenarios, columns = categories (the read-only Alternatives table already is this); cells become select-from-list, fill/paste/sort/filter/Overrides-only inherited free from the Tables pane. Rename in place = edit the Name cell. Ranked high: it is the only design whose cost at 72+ cells is already paid for. Size: medium. CITED contrast: Bentley uses two modal managers + an editor (docs.bentley.com 35002 / GUID-630A2475...).

### B. Copy scenario: deep copy by default (clone stored alternatives), "share" a deliberate second command
Silent sharing means a later edit changes the other scenario. Cost of a wrong default is a bug hunt, not a keystroke. Size: small once promoteImplicitAlternative exists.

### C. Filter "uses its own / overrides only" on every alternative view; inherited cells shown grey, never blank
Reuses Overrides only. Size: small.

### D. Multi-select scenarios, assign one alternative to all selected (one gesture)
Ctrl+Enter shape from Task 690 applied to the assignment column. Size: small on the grid in A.

### E. Keyboard tree: arrows move, Enter/F2 rename, Ctrl+Up/Down reparent (or Tab/Shift+Tab to indent/outdent), Delete refuses with named users (already specced).
Ranked below A; muffle: no confirmation on rename/reparent, undo covers it (doc.alternatives is under undo).

## Added 2026-10-23 (pump and valve assemblies, expert levels)

The items under "For my wish list" in `assemblies-2026-10-23.md` (this folder), answering Tom's questions of 2026-10-23. Put to him as the interview "Pump and Valve Assemblies".

## Add: One Paste (ranked above any second paste mode)

**Ask:** Ctrl+V of whole rows (cursor in ID column, or page-own copy) matches rows by ID: known ID updates that row wherever the cursor is, unknown ID appends at the bottom. One dialog, only on a mix. Ctrl+Shift+V means plain text by position and nothing else (the only door that can rename). Remove "Paste as new rows at end of table" and the arming mode.
**Why (OBSERVED, js/looped-network.js:35877,36718,37504):** today there are three doors to append and one is two-step; 400 new rows cost 3 gestures only for the one who knows the hidden key.
**Size:** medium: paneTakeAppend/paneArmAppend deleted, paneIdRenames reused as the matcher. Rank: above Find-and-replace extras, below nothing I currently hold.
**Provenance:** SPECULATION on the design; OBSERVED on the current doors.
