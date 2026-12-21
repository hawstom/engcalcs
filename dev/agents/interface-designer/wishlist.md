# Interface designer — wish list

What this seat would build next, in its own order. **Expected to disagree with `dev/ROADMAP.md`**;
that disagreement is most of what a seat is for. No agent edits the roadmap.

1. **SHIPPED 2026-09-27 (25a3cf2a, Task 727 closed 2026-10-04).** A hover colour/weight highlight on the currently-hit `lpn_` object in Select mode, additive to
   the existing cursor.** Small build (one `pointermove`-driven class on the existing hit-test, or
   a `:hover` rule if `:has()` support clears this suite's floor). Buys feedback the cursor
   deliberately cannot give here — `default` is identical over an object and over nothing by
   design (Task 618) — and is a real, named convention in AutoCAD (`SELECTIONPREVIEW`) and Figma
   ("Highlight layers on hover"), not a novelty. See journal, 2026-09-10.

2. **DONE 2026-09-10 -- Tom reversed his first answer once he saw what Ida had actually found.**
   *"Nice catch, Ida. Nice fit and finish."* The three marks are crosshairs now
   (`lib/Icons.lib.php`). His NO was to the general principle, not to this instance:
   *"vertex and everything else is not a place for depicting a cursor"* -- and these three are
   select-family, the one family whose subject IS a cursor. **The framing correction is his and it
   is the reusable part:** *"it's not the corners Ida noticed. It's a tiny cursor depiction."* What
   made it wrong was never where the mark sat; it was that a drawing of a cursor is a PROMISE about
   what the pointer will look like. Superseded text follows for the record.

   ~~CLOSED 2026-09-10 by Tom, answered NO.~~ **Ask Tom, not build: does the small corner arrow on `select-window`/`select-lasso`/
   `select-polygon` (`lib/Icons.lib.php:283,292-294`) promise `default`, or is it a generic
   "this is a mouse action" badge?** Their actual mode cursor is `crosshair`
   (`js/looped-network.js:16157-16159`; `css/engcalcs.css:1321`), which either needs the corner
   glyph repainted to a crosshair (cheap, a path edit, no translation cost — icons carry no
   language string) or needs nothing at all if the glyph was never meant to be read as a cursor
   preview. I could not settle which on my own; below the hover-highlight because it is
   cosmetic-precision, not a reported confusion. See journal, 2026-09-10.

3. **REJECTED 2026-09-10 BY TOM, and it is not to be re-proposed.** *"Pan tool: Strongly opposed.
   Simply unnecessary and wasted prime real estate. And not 2026-like."* Three separate objections
   and each one stands on its own: it is not NEEDED (dragging the empty map already pans, and that
   is the convention every web map ships with), it COSTS the scarcest thing the page has (a toolbar
   slot on a strip whose wrapping is already the reason it hides on a phone), and it is DATED --
   a modal Pan tool is a 1990s desktop idiom that direct manipulation replaced.
   - **Kept here rather than deleted, because it was reasoned to twice and would be reached again.**
     It arrived as the clean resolution of an icon-literalism tension: `select`'s icon depicts an
     arrow while Select mode also owns the pan gesture, so splitting the gesture onto its own tool
     would make the icon literally true. Photoshop's own Move/Hand separation is the precedent.
     **That reasoning is sound and the conclusion is still wrong**, because the tension it resolves
     is one nobody has reported as confusing and the cure costs more than the disease.
   - What Tom settled instead: the Select icon is a LABEL for the tool, not a pixel-exact promise
     about every cursor state, and `grab` on the bare map is correct because that is where nothing
     is being aimed at. See journal, 2026-09-10.

4. **Task 617 -- a basemap-style `<select>` in Settings > Map appearance, not a new on-canvas
   control.** Two options to start (`Full color` / `Muted`), same widget family as the legend-
   position rows already there, wired to a `filter:` on `.lpn-basemap`
   (`dev/basemap-styling-options.md`'s own free recipe). Zero canvas cost, zero risk to the
   non-dismissible OSM/Mapbox credit (separate DOM, checked directly). **Costed against Tom's own
   sketch of a lower-left expando, which I do not recommend as a first move**: `#lpn_map_footer`
   is already the busiest overlay on the page -- five widgets, already wraps on a narrow window,
   and the one strip `zoomExtent()` reserves canvas against -- so a sixth item there is a real tax
   on the drawing surface for a decision that is closer in kind to "where the legend sits" than to
   "click to pan." If a corner affordance is wanted later, extend the EXISTING satellite-teaser
   tile with a caret rather than adding a new independent widget next to it. See journal,
   2026-09-10.

5. **SUPERSEDED 2026-09-10 -- Tom caught this one and the CSS backs him.** Original entry read
   "unify menu-bar/toolbar paint before anything else, same background, hairline divider." Tom:
   *"Do you mean just pushing them closer together? There is no line. They already look like a
   set."* He was right: `css/engcalcs.css:1337-1338` and `:1218-1225` already share one hover
   treatment by explicit design comment ("a menu bar that looks like a row of push-buttons reads
   as a second toolbar," `css/engcalcs.css:1260`) -- there was no seam to close and a hairline
   would have manufactured the exact "two rows" read the design already avoids. Re-diagnosed in
   §F of `dev/app-chrome-postdivorce-recommendations.md`: the real gap is visual salience WITHIN
   an already-unified strip -- toolbar icons at 1.35em vs menu-bar icons at 1.05em, 22 toolbar
   glyphs vs 5, 1,260px of toolbar ink vs 401px of menu-bar ink (measured, same render pass), and
   a genre mismatch (icon-only grid reads as a tool palette; icon+word reads as a nav list, which
   is literally what one tester, MAH, said the menu bar looked like it belonged to -- "the site,"
   not the app). **Revised "if only one": a first-visit cue anchored AT the toolbar, where the
   eye already lands, pointing up to the menu bar** -- not a menu-bar paint or size change, which
   would either be decorative (chasing parity with a 22-tool row) or force a words-vs-icons
   genre call that's Tom's to make, not mine to default. MEASURED (real Chromium render, not
   estimate): menu-bar ink 401px, toolbar ink 1,260px, combined 1,660px against 1,364-1,918px of
   available row at the three viewports this project already treats as reference points -- a
   literal one-row merge is still provably unsafe below roughly 1,750px, so that half of the
   original entry stands. Full ranking and the width numbers:
   `dev/app-chrome-postdivorce-recommendations.md`.
6. **Same task -- Language menu, last position, right of Help, same 27-row widget the suite navbar
   already has.** Reuses `all_language_settings` and the globe icon; no new component. Secondary
   win, not a discoverability fix on its own -- it forces the traffic that WANTS language switching
   through the one row that most needs it, but does not by itself put new eyes on that row.
7. **Same task -- do NOT relocate transport to the menu bar.** Corrected a premise in my own brief
   first: transport is already on the TOOLBAR (`js/looped-network.js:23270+`), not the bottom pane.
   It is a persistent, stateful control and belongs with the toolbar's other mode-like instruments;
   a menu row cannot host Play/Pause without inventing a new interaction pattern nothing else on
   the page uses. The unify-paint fix above already carries the "drive people to the menu bar"
   intent without this cost.
8. **Same task -- Help menu gains one row, Install app, and keeps the label "Help" exactly** (the
   standing ruling that visitor copy says "use Help" only holds if one menu owns that name). About
   and Contact are already covered; About's CONTENT (not its chrome) needs to stop describing
   EngCalcs once the suite navbar is gone, which is Tom's call, not mine.

*(The four-bar chrome diagnosis Tom's brief opens with — suite chrome, menus, toolbar, tab strip —
is answered for the three that remain after the divorce; see item 5 series above and
`dev/app-chrome-postdivorce-recommendations.md`.)*

9. **Menu-icon clouds: remove them (Proposal 1), keep the favicon's.** Not a build item so much as
   a one-line edit ready when Tom confirms: delete the two trailing `<path>` cloud strokes from the
   `water` entry in `lib/Icons.lib.php`, restoring `dev/icon-preview/ship-water-menu.svg`'s
   geometry. Diagnosed 2026-09-10: the "arms" read is a shoulder-height mirrored-flank placement
   problem, not fixed by switching line to area (tested, still reads as stubs). See journal,
   2026-09-10.

10. **Rename `lpn_help_icons` from "Toolbar" to "Toolbar key."** One string
    (`lib/lang.ec.en.php:1157`). Fixes a real mislabeling — the row is a legend for the icon-only
    toolbar, not a control over it — without touching its mechanism (`iconGuideRows()`, already
    derived from `toolbarIconIndex`). Tom's own proposed name; I agree with it. See
    `dev/help-menu-mastermind.md` §3.

11. **Retire `lpn_notes_1_term`/`_def` and `lpn_notes_2_term`/`_def` from the `lpn_` Notes popup;
    fold their substance ("how it is solved," "what is not modeled") into the About rewrite Task
    625 already owes.** They are correct facts in the wrong genre of popup — product-scope
    statements sitting among task-context notes. About's body is still entirely suite-wide
    (`lib/lang.ec.en.php:543`) and needs exactly this kind of sentence once it describes the app
    rather than the suite. See `dev/help-menu-mastermind.md` §1.

12. **Add one outbound sentence from a rewritten `About.php` to LibreWaterNet.org — do not repoint
    Help > About there, and do not rework LibreWaterNet.org into an About page.** Read the actual
    site: it's a mission/recruiting page, tuned by its own CLAUDE.md to invite strangers over
    several screens, not to answer "what is this" to someone already mid-task. Register mismatch
    in both directions; the one-sentence bridge gets the benefit at near-zero cost. See
    `dev/help-menu-mastermind.md` §2.

13. **SUPERSEDED 2026-09-11 — the LINK affordance was wrong; see item 16.** Position (far left,
    before File, mono) still stands. Original text kept for the record: a way back to
    LibreWaterNet.org: a mono icon-only link at the FAR LEFT of the menu bar, before File, not at
    upper right as Tom first proposed. Convention (VS Code,
    Figma, Docs) puts a product's own mark at far left, where the read starts; upper right on
    this page is already the utility zone (Help, Language) — the wrong neighborhood for "leave
    the document." Mono, not the colored favicon: color is for contexts where standing out is the
    job (a tab, a share card); here it would recreate the menu-bar/toolbar salience imbalance
    already diagnosed, a second time, against its own neighbors. ~40-50px against a measured
    401px/1,364-1,918px menu-bar budget. Ranked above a Help-menu row for the same row, because a
    Help row inherits Help's own proven discoverability ceiling and a "way back" cannot afford
    that. If only one Help/way-back item ships before the demo, this is it. See
    `dev/help-menu-mastermind.md` §5.

14. **Merge the Help menu's legal band into the About band, now that About is becoming an
    in-page box.** Pure reorder — no new string, one fewer separator. Privacy notice/Terms of
    use/Cookie settings move down to join About as one final band; nothing about Task 286's
    findability requirement is weakened by the move. See `dev/help-menu-mastermind.md` §6.

15. **Add one Help row, `LibreWaterNet.org`, in the Install/Screenshot gallery/Not EPANET band —
    not named "Front page."** Not a discoverability fix (the far-left mark still wins that
    argument); it exists because the mark is same-tab and every other outbound Help row is
    `ext()` — this is the only route that lets a reader with an unsaved project look at the
    mission page without risking it. One string, reuse the `water` icon to tie it visually to the
    mark. See `dev/help-menu-mastermind.md` §6.

16. **Convert the way-back mark from a link to a menu button, ranked above 14/15 — those two are
    now superseded by this.** Tom named the mismatch: far left, inside the command row, is the
    Apple-menu position, and two of my own three cited precedents (Figma, VS Code) open a menu
    there, not a link — I shipped the third's (Docs') affordance at the first two's position.
    Zero new strings: `<button>` + `openMenu()`, the same mechanism as its five siblings. Contents,
    Apple-menu shape — About, Learn more at LibreWaterNet.org (ext) // Install, Privacy notice,
    Terms of use, Cookie settings // Leave for LibreWaterNet.org (same-tab, the mark's old
    behavior, now one row instead of the whole click). All four of §6's Help additions (Install,
    the merged legal/About band, the ext LibreWaterNet.org row) move OUT of Help into this menu —
    Help returns to seven rows of task-learning content only, which is the actual fix to the
    scope-creep complaint, not a row-count trim. Cost worth naming: the way back goes from one
    click to two. See `dev/help-menu-mastermind.md` §8.

17. **SUPERSEDES 16 — the Mac-paradigm mark-as-menu is scrapped, not patched.** Tom called the
    whole sequence circular and was right; step 2 (this list's own #13) was where it started.
    Revert `lpn_menu_home` to a plain same-tab link (icon and far-left position unchanged, both
    correct from the start); delete `openMarkMenu()` and its five rows rather than leave them
    unused. Help gets back everything item 16 pulled out of it: About, Install, Privacy notice,
    Terms of use, Cookie settings — twelve rows, three separators, the shape item 14/§6 already
    measured against Word/Figma/VS Code as normal for the genre. Reword the mark's tip from the
    bare domain to something naming the destination ("Welcome page — LibreWaterNet.org"), per
    NN/g's own recommendation that a logo-link carry words as well as an icon. See
    `dev/help-menu-mastermind.md` §9 for the full CITED reasoning (Apple HIG, VS Code's own
    Windows/Linux-vs-Mac About placement, NN/g on homepage links).

18. **Independent of item 17 — the Water menu's icon (`plan`, replacing `water`) stands on its
    own and is not reverted.** It solves a different problem (two identical tower glyphs on one
    bar, not the mark's menu-vs-link affordance) and stays even though the mark reverts to a
    link. Post-demo, low priority: consider a water-network-specific glyph (pipe-and-junction,
    distinct from the `pipe` asset icon two levels down) if the "plan reads as generic project,
    not water" mismatch still nags after 16 September — not urgent, and not worth a fourth icon
    change before the demo.

19. **Task 616 — reclassify DEM/engine/locking disconnect notices from `setNotice()` (expiring)
    to the existing persist-until-cleared pattern** (`noteMapUnmeasurable()`,
    `js/looped-network.js:34869`; `#lpn_lock_banner`, `Looped-Network.php:170`). No new UI, no new
    strings — reuses a pattern this page already ships and has already been read by a live tester
    (Tom saw it, KDH did not, because it was on a countdown a standing fact should never have
    been on). This is the one real fix inside Task 616's evidence; rank it above the history idea
    entirely. See journal, 2026-09-13.

20. **Task 616 — a small closed notification log (bell/count, opens a short static list), NOT a
    banner-area band.** Answers the recoverability half of MJH's suggestion without adding a
    fifth permanent attention-competitor to a page whose diagnosed defect is that readers do not
    see the four it already has. A real build — its own branch, not folded into demo prep. Ranked
    below item 19 and below the standing chrome-diagnosis work (items 5-8, 13-18), which is the
    same cognitive failure (inattentional blindness) applied to permanent chrome and is nearer
    done. See journal, 2026-09-13.

21. **Task 616 — do NOT build the banner-area prompt history as proposed.** New permanent chrome
    is the wrong instrument for a sampling problem (inattentional blindness, not legibility) that
    a longer timer already failed to fix once (120 s, still missed). If asked again, redirect to
    items 19-20. See journal, 2026-09-13.

22. **Task 636 — replace the custom-property design popup with an inline expander (key on line 1,
    each other field on its own stacked line below), not the shipped `openDialog()` modal.**
    Measured at 375px: the shipped `.lpn-cp-table` needs ≈551px for its nine truncated columns
    against ≈254px of available content-pane width, so a phone reader sees roughly four of eleven
    columns at a time and loses the key — the one column meant to stay legible — off screen while
    scrolling to read Low/High limit. The popup already renders its ten fields through
    `.lpn-set-row` internally, which is the SAME primitive the box's other multi-field rows
    collapse through on a phone (`css/engcalcs.css:2620-2625`), so an inline expander costs no new
    responsive layout work and removes a third overlay layer (map → Settings box → modal) that
    exists only because the table it replaces cannot be read at that width. Also the one control
    in the whole Settings box that leaves the box to be edited — every other section commits
    in-place. A real, if modest, rebuild; its own branch, not demo prep. See journal, 2026-09-13.

23. **A house rule for future standing boxes: draggable + resizable together, by default, using
    the existing `makePanelDraggable()`/`addPanelResizeGrip()`/furniture-key template** — but
    ONLY for a STANDING panel (one left open beside the map for more than a few seconds), never
    for a `openDialog()` MODAL DECISION (Save/Discard/Cancel, alerts, single-purpose reports),
    whose whole job is to be answered and dismissed and whose long content already scrolls inside
    a fixed frame. Decide drag and resize together, off that one classification, not separately.
    Not a new mechanism — the infrastructure already exists and is already shared by Settings,
    Libraries and the four report boxes; a new standing box is a ~4-line addition, not a build.
    See journal, 2026-09-13.

24. **One classification Tom should make, not me: is the custom-property design surface a modal
    decision or a standing mini-editor?** It is ten fields, each committing individually with no
    OK/Cancel — editor-shaped, not decision-shaped — but it currently sits inside `openDialog()`.
    If item 22 is built, this question disappears (there is no longer a separate box). If the
    popup is kept, decide whether it belongs in the modal family as-is or should be pulled into
    the standing-panel family per item 23's rule. See journal, 2026-09-13.

25. **If the five-group popup collapse is built: split "Flow and pressure" at the input/result
    seam the code already draws.** `BAND_NODE`/`RESULT_NODE` (`js/looped-network.js:11898-11929`)
    and the `if (lastSolveResult...)` guard around Head/Pressure (`:35232-35236`) already separate
    typed inputs from solved results; a merged group would be the popup's first case of a typed and
    a computed number sharing one visual container, against the suite's own stated rule that the
    two are different kinds of thing. Costs nothing — the split is already coded, only unread by
    the grouping brainstorm. See journal, 2026-09-15.

26. **If built: no group ever starts collapsed, matching `multiSection()`'s own ruling one function
    away** (`js/looped-network.js:36248`, Tom: *"OPEN, ALL OF THEM ... collapsing is something the
    reader does, never the default"*). A default-closed heading on a 16-20 row popup is a second
    instance of the exact failure this seat was hired over — a bold word with a caret is easy to
    mistake for a static label the first time a reader meets it. A remembered-per-group collapse
    (matching `customPropBox()`'s per-key `cpOpenKeys`) is a legitimate LATER phase once real
    dwell/scroll evidence names a specific group nobody opens — never a shipped default. See
    journal, 2026-09-15.

27. **If built: coordinates (X/Y) must stay visually first inside "Dimensions" and must be
    EXEMPT from any future remembered-collapse preference, the way Credits is exempted from the
    Settings-box filter (`data-set-nofilter`, `js/looped-network.js:30284`).** Sue's argument for
    X/Y at popup slots 2-3 — a transposed coordinate balances hydraulically and is invisible to the
    solver until a GIS overlay or as-built check — is defeated by a collapsed or buried Dimensions
    group exactly as it would have been defeated by the old scattered layout. Today `coordFields()`
    is called LAST in both render functions (`:35264`, `:36117`), not grouped with Elevation/
    Length/Diameter at all, so folding it into Dimensions is a real, overdue tidy — but only if the
    group can never start closed and coordinates lead it. See journal, 2026-09-15, §5.

28. **Ask Declan before shipping any collapsible group: a `<details>` element is itself a keyboard
    tab stop, so five sections is five NEW stops per popup visit regardless of open/closed state** —
    the same shape of cost he measured against coordinate slots 2-3 (800 stray keystrokes over 400
    junctions). This seat cannot weigh entry-volume cost and should not guess at it. See journal,
    2026-09-15.

29. **Build all five Properties-popup groups as plain headings, never `<details>`/`<summary>`.**
    Nothing in this popup collapses by default (Tom's ruling, narrowed to Settings but the reasoning
    — a box this short does not need a navigation aid — applies at least as strongly to Properties);
    a `<details>` that never closes buys a caret and a keyboard tab stop for zero realized benefit.
    This is also what dissolves the "Results and quick graph falls to 2 rows" problem: the cost his
    three-row rule is pricing is a disclosure widget's, and a plain heading over 2 rows costs nothing
    a plain heading over 20 rows doesn't. Self-resolving further once Task 637 (Graph button) ships
    and Results reaches 3. See journal, 2026-09-16.

30. **Two small, named, zero-string-cost order fixes inside the new grouping, if he wants the "no
    reorder" claim to hold row-for-row and not just block-for-block:** swap `tagField()` before
    `closedField()` in `renderLinkFields()` (`js/looped-network.js:36550/35752`) so Tag precedes
    Shut, matching his own written list; and do NOT move Length ahead of Diameter to match the same
    list's "Length, Diameter, Roughness, K" — Diameter's position is anchored to the pipe-type
    chooser by Task 465's own settled ruling and should not be overturned by an illustrative bullet
    order. See journal, 2026-09-16.

31. **Open question for Tom, not decided here: does "Description" in "Description and state" name a
    row that exists?** `idField()` renders in the popup title, outside the field list; the only
    free-text identity field the code builds is Tag. His own count table gives this group 5 rows on
    every element type, which needs a Description row nothing currently builds. See journal,
    2026-09-16.

32. **Rank 1st of the zoom question — add a keyboard/no-gesture zoom in and zoom out, beside the
    existing "Zoom to fit."** Two rows in the Map menu (and, if toolbar room allows, two buttons)
    calling the existing `zoomAbout()` at a fixed screen-centre point with the wheel's own factor.
    This is the same class of defect as Task 674 (a value reachable only by dragging): today
    "Zoom to fit" is the ONE zoom control that needs no wheel and no pinch, and it is a reset, not
    an increment — a keyboard-only or wheel-less desktop visitor can reach "fit" and nothing else,
    ever. EPANET itself, our own named reference vocabulary, ships exactly this pair of buttons
    (Zoom In / Zoom Out) with no wheel and no keyboard shortcut of its own — the fix is not a new
    idiom, it is the one EPANET already uses. Cheap: no new interaction pattern, reuses the one
    function every existing zoom path already goes through. See journal, 2026-09-17.

33. **Rank 2nd — widen the mouse-wheel zoom step from 1.1 (10% per notch) toward roughly 1.15-1.2
    (15-20%).** `js/looped-network.js:26699`. Every sourced comparison (AutoCAD's default 60%, and
    CAD users' own preferred lower range of 15-20%; QGIS's 200%-per-click default) sits above our
    10%, and ours is the only one below the whole cluster. Not urgent and not free of judgement —
    nobody has filed a friction report on it the way Task 674 has a report behind it — so rank this
    below the no-wheel gap, which is an access failure, not a comfort one. A specific number (1.15
    vs 1.2 vs something else) is a five-minute tuning decision better made by trying it than by
    debate; I would not spend more diagnosis on the exact constant. See journal, 2026-09-17.

34a. **Task 667(b) — reorder the four lock-dialog buttons to Ask, Open read-only, Cancel, [gap],
   ⚠ Break lock — a third order, neither of Tom's two.** `js/looped-network.js:23072-23095`
   (`feat/lock-initials-later` worktree). Puts the two safe non-Ask options between the default
   focus and the destructive one, matching Apple HIG's explicit rule (don't default-focus a
   destructive action; space it apart from the others) rather than this codebase's own live
   counter-example (`closeTab()`'s Save/Discard/Cancel puts Discard next to Cancel, which is the
   adjacency to avoid, not a precedent to repeat — it had no second safe button to buffer with,
   and this dialog does). Mark Break lock with the suite's own existing `⚠` verdict glyph rather
   than inventing a coloured-button component — zero new translated words. Do not add a second
   "are you sure" confirmation step on top of Break lock; the three-age readout already states the
   consequence in specific words, and NN/g's own research says a second confirmation teaches
   click-through rather than caution. See journal, 2026-09-17.

34b. **Task 682 second half — an on-map `+`/`−` zoom chip, top-right, registered in the existing
   `overlayOccupants()` dodge system, hidden below 640px.** Top-right is the calmest of the four
   map corners (its only default occupant, the labels legend, is one box frequently set to Off);
   the other three are busier than they look — top-left is a growing multi-line column, bottom-left
   is already the busiest strip on the page, bottom-right carries required, non-movable tile
   attribution. Matches Mapbox GL's own default control position (the one mapping vendor already
   integrated here), reuses the existing translucent-chip visual language, adds no third button
   (Zoom to Fit already lives on the toolbar per Tom's own settled half of this task). Not a fifth
   line of chrome by Tom's own four-bar taxonomy — it is engaged-surface furniture, the same
   category as the scale bar and the legends, discovered by someone already looking at the map, not
   a first-glance competitor. Worth building alongside item 32's Map-menu Zoom In/Out rows, not
   instead of them — the menu rows are the more keyboard/screen-reader-reachable route, the chip is
   the more discoverable one for an ordinary pointer user, and both call the one `zoomAbout()`
   function the wheel and pinch handlers already share. See journal, 2026-09-17.

34c. **Bind bare `+`/`-`/`=` keys to zoom, guarded by the existing `isTextEntry()` function
   (`js/looped-network.js:37469-37474`) — not `Ctrl`/`Cmd` + `+`/`-`.** The bare-key shape matches
   this page's own existing digit-key tool-picker binding; the modifier shape (Figma's own choice)
   would override a shortcut every browser already reserves for its own page zoom, which is a
   bigger and newer claim on the keyboard than anything else this page has bound. Cheap — reuses a
   guard already written for the same reason (a typed `-` must not be read as a command). See
   journal, 2026-09-17.

34. **Do NOT add zoom-level snapping.** Tom's own "anti-idiomatic" instinct is correct: this page
    is a raster basemap UNDER a hand-placed vector drawing, not a pure slippy map, and the reason
    slippy maps snap (tiles baked at integer levels) does not apply to our vector half, which wants
    to land on whatever scale reads cleanly. Snapping would cost the vector drawing a real thing
    (placing a node to read well at the zoom the user actually wants) to fix a raster problem tile
    providers already solve by resampling at fractional zoom, which is normal, unremarked behavior
    on every web map. See journal, 2026-09-17.

35. **File menu — keep Import EPANET / Import libraries / Import surveyed points as one three-row
    `Import ▸` submenu, but keep Export EPANET adjacent to it, not moved to the far end.** Matches
    Blender's own Import ▸/Export ▸ shape at this row count; breaking the Import/Export adjacency
    is the one part of Tom's 2026-09-18 proposal I would push back on, because he himself ordered
    them adjacent one day earlier after losing Export at an EWB demo. See journal, 2026-09-18.

36. **Keep Revert.** It is already correctly disabled for an unsaved project (no file handle to
    revert to), so his "goes back to blank" worry does not occur; for a saved project it is the
    one-step path two OTHER messages in the file already name by command ("Use File, Revert…"),
    and macOS's own document architecture ships the same command in nearly every native app. Do
    not remove it. See journal, 2026-09-18.

37. **Georeference wizard step 2 (`mapgeo`) — restyle the existing rectangle rather than replace it
    with a slider.** Traced the transform math: the control already writes only `project.georef`,
    never the document, matching Tom's own written spec. The "appears to apply to the project"
    complaint is a rest-state affordance problem (the frame starts exactly coincident with the
    drawing's own bounding box, drawn in the universal "select-and-transform-this-shape" idiom),
    not a behavior defect. Four cheap fixes, ranked: pad the frame visibly larger than the drawing
    at rest; swap solid corner squares for open viewfinder-style brackets in a color not already
    used for this page's own selection highlight; add a persistent "World map" label on the frame
    itself, not only in the dismissible hint text; a distinct cursor, lowest priority. Try this
    before his slider — a slider is the safer fallback if a real person still misreads the
    restyled control, and his proposed narrow range (1 in the middle, ~0.75-1.5) is sound and
    already has a working "pick it up again" door (`mapgeoAdjust`, wired as Map > World map >
    Move / Scale by picking) if it is ever built. See journal, 2026-09-18.
38. **Scope the Properties/Settings/Libraries Escape-close to focus, not to a page-wide keydown.**
   `js/looped-network.js:25258-25305` closes `#lpn_popup`/`#lpn_setbox`/`#lpn_libbox` on ANY Escape
   anywhere on the page, whether or not the reader's focus is inside the box — the exact shape of
   Tom's 2026-09-18 complaint. Guard the three close calls on `document.activeElement` being inside
   the relevant box; leave the menu/popover half of the same handler untouched (a different pattern,
   already correctly page-wide per the 2026-08-13 "these are menus, not boxes" ruling). Cheaper than
   his own blunter "never closable by Escape" proposal and keeps a real keyboard exit for the one
   reader who tabbed INTO the box — the × buttons are ordinary focusable `<button>`s either way, so
   neither version strands a keyboard-only visitor, but the focus-scoped version costs nothing a
   reader can feel and the blunt version removes a working shortcut for no visible gain. See
   journal, 2026-09-18.

39. **Before `feat/lock-initials-later` merges, get Tom's explicit yes on storing the Ask-typed
   name, since his 2026-09-18 proposal reverses a line the branch draws on purpose.**
   `js/looped-network.js:23289-23291` on that branch (checked 2026-09-18) calls the name being
   sent-never-stored "the whole point of Task 667(b)." His new want — remember it once per browser,
   reuse it to label who holds a lock — is good thinking on the "ask once" half and is a real,
   if milder, repeat of the thing he rejected on the "reuse everywhere afterward" half: a name
   given once for one purpose becomes a standing per-browser label. Not a reason to drop the idea —
   I read it as passing the existing storage exemption test the identity token already relies on —
   but it is a reversal of a decision made days ago on the same branch, and the person who should
   say so out loud is Tom, not whoever implements it next. Pair it with a visible "not you?" way to
   correct a stale or borrowed name, since a wrong name on a break-lock decision is the kind of
   defect only the person NOT holding the lock ever notices. See journal, 2026-09-18.

40. **Stop styling sortable-table headings and the ID/goto cell as hyperlinks.** The `<button>`
    markup and `aria-sort` wiring in `js/looped-network.js:18538-18576` already match the WAI-ARIA
    APG's own sortable-table pattern exactly and need no change. The paint does not:
    `css/engcalcs.css:2371-2377` turns the sort button link-blue (`#0645ad`, the default visited-
    link color) on hover and underlines the ID button permanently, so both read as ordinary
    hyperlinks to a reader scanning the row — a false "this leaves the page" signal on controls
    that both stay in place. Fix: drop the link-blue hover and the permanent underline; reserve
    `#0645ad` for the one meaning this same table just gave it on 2026-09-19, the current-cell
    outline, rather than splitting it across three unrelated signals. One-line CSS change, no new
    strings. See journal, 2026-09-19.
41. **The "strange highlighting around the ID" is very likely the same seam as #40, not a separate
    bug.** `css/engcalcs.css:2229-2233` paints the current-cell outline on ANY focused `<td>`
    (`:focus-within`), and the ID cell's goto-button takes focus on an ordinary click — so jumping
    to the map leaves that cell wearing the exact mark the new spreadsheet-mode design just
    invented to mean "current cell," with nothing to do with cursor position. Fix alongside #40:
    give `.lpn-pane-goto` its own focus ring instead of relying on the generic `td:focus-within`
    rule. See journal, 2026-09-19.

42. **Give `setNotice()` a memory and one small disclosure control — the cheapest fix for "Help!
    What did I miss."** It is already the ONE function behind 66 call sites (`js/looped-network.js
    :42199,42231`), unlike the 57 raw `alert()`/`confirm()` sites that have no shared door at all —
    so teaching it to keep the last handful of messages in memory and adding one icon near
    `#lpn_status` to read them back costs a small build, not a redesign, and directly answers Task
    704. No new storage (session-only JS array), no new severities, no new chrome bar — a log
    behind a control, the same shape QGIS's Log Messages Panel and AutoCAD's F2 Text Screen both
    use. Rank first, ahead of folding the lock/file banner into the same log (second) and auditing
    the 57 `alert()`/`confirm()` sites for which genuinely need to block (third, and the only piece
    big enough to be the "feature branch" Tom floated). See journal, 2026-09-21.

43. **Retire `#lpn_menu_cue` once (and only once) a chrome-button-style branch ships.** It is my own
    2026-09-10 recommendation and MOD's 2026-09-23 test shows it failing the same way the
    Hide-titles highlight failed — quiet chrome asking the eye to move somewhere it does not go on
    its own. Do not patch it with a lightbulb glyph (a fifth iteration of the same weak shape).
    Sequence: preview `feature/chrome-button-style` (uniform bright/outlined buttons for the menu
    bar AND toolbar, closing the nav-list-vs-tool-palette genre gap
    `dev/app-chrome-postdivorce-recommendations.md` §F measured) → Tom judges it on a real render →
    if it ships, delete the cue; if it does not, the cue stays as the weakest-but-only instrument.
    See journal, 2026-09-24 (R-202/R-203).
44. **Theming phase 1 should absorb the chrome-button-style work, not run beside it.** The accent
    colour and button shape #43 previews IS phase 1's first token (`--ec-accent`) and its
    "one component style per kind" goal for buttons — doing them as two efforts risks the palette
    being picked twice. Preview the button branch first; let its accepted colour become the token.
    Full plan: `dev/theming-plan.md`. See journal, 2026-09-24 (R-211, R-202/R-203).
45. **The offscreen-notice card (`feat/offscreen-notice`) is using the WARNING colour pair
    (`#fffbe6`/`#a80`) for a neutral, reassuring message.** Swap to the suite's neutral panel pair
    (`rgba(255,255,255,.8)` / `#bbb`-class border, as `.lpn-msglog-panel-empty` already uses) before
    merge — small, does not need to wait for theming. The CARD SHAPE itself (centred, rounded,
    padded, with a button) is a new box style worth feeding into theming's phase-1 panel primitive
    once that exists, but that is not a merge blocker. See journal, 2026-09-24 (R-227).
46. **Select-all-on-focus for Properties/Settings/Find text and number inputs** (not textarea, not
    spreadsheet-mode table cells): confirmed as correct by Tom's own reaction and the address-bar
    convention. Needs the mousedown/already-focused check so a second click in a focused field
    places the caret normally rather than re-selecting. Full spec in journal, 2026-09-24 (R-207).
47. **Project1's first-visit tab should be born geographic (WGS84, Downtown Novato Center), not
    schematic.** Fixes the reported "attach world map errors" defect at its source rather than
    routing around it with a funnel screen, and leaves the existing examples gallery overlay
    untouched. Build point: `js/looped-network.js:33296-33298` (the true first-visit path, NOT
    `newProject()`), imitating but not sharing `LPN_GEO_HOME`/`geoHomeView()`
    (`js/looped-network.js:3843-3855`) so ordinary wizard-made blank geographic projects are not
    also repointed to Novato. Needs a `project.basemap` default too, or the geographic canvas shows
    nothing behind the grid. See journal, 2026-09-24 (R-208).
(No new wishlist row from this review. Task 690's Ctrl+Enter adds no chrome and needs no follow-up
from this seat. SPECULATION, low confidence: if a future review ever finds people using Ctrl+D or
Ctrl+Enter in numbers worth measuring, the "Table keyboard shortcuts" Notes row could be promoted to
a one-line hint that appears the FIRST time a person opens a multi-cell selection in this pane — but
that is a new instrument, and Tom's own finding on the Hide-titles highlight is a reason to be
skeptical it would work. Not proposing it now; no evidence it's needed.)

48. **SUPERSEDED 2026-09-29 — Tom chose the toggle this item argued against** (task brief for
    Task 738, 2026-09-29: *"a STANDING filter while the Find box is open, with a toggle next to
    'Filter in table' to make it a SNAPSHOT instead"*). Kept for the record; item 4 below answers
    within his chosen direction rather than re-arguing default-snapshot. Original text follows.

    Make the Tables-pane filter a snapshot-by-default, like Recalculate, instead of adding a
    toggle beside the Filter in table button. An edited row that no longer matches should stay
    visible, marked, until the filter is re-applied or cleared — not vanish silently, and not gain
    a second always-live/snapshot control off in the Find box that sleeps on close. The existing
    per-table banner (`paneFilterBanner()`, `js/looped-network.js:23363-23380`) is already the
    right place for filter state; extend it rather than add chrome beside the button. Zero new
    controls if the existing "Show all" button gains a "Refresh filter" sibling; one small behavior
    change in `paneFilterKeys()`/`paneTableElements()` to retain rather than recompute the match
    set on every redraw, plus a "no longer matches" row mark (visual language TBD, no precedent
    found in this codebase). See journal, 2026-09-28 (Task 738).

4. **Task 738 — Snapshot filter mode: checkbox in the filter row, `.7`-opacity row dim + leading ⚠,
   count folded into the existing receipt banner.** See journal, 2026-09-29, for the full reading
   and citations. Ranked first of its three parts: the toggle + dim class alone already makes a
   frozen row visibly different from a live one; the ⚠ glyph and the banner count are the next
   increments and can trail the demo without leaving the first change silently wrong.

N. **Key badges in keyboard mode, not underlines** (2026-10-03): a mnemonic shown as a small boxed Latin letter beside each menu name survives all 27 languages and RTL; see journal 2026-10-03.

N+1. **Widen the tooltip: `.tooltip { --bs-tooltip-max-width: 22rem }`** in `css/engcalcs.css`. One
    line, no strings, no risk. Turns a 92-word tip from ~20 lines to ~7. First move of the tip audit
    (2026-10-03); see `dev/tip-and-selection-audit.md` section 4.3.

N+2. **Make Fire flow, Criticality and Demand scaling parallel**: one row builder that draws the
    standard `?` (they show no glyph today, `js/looped-network.js:57318`), and the Demand scaling
    scope wording ("All junctions / Selected junctions"; "Select junctions or choose All junctions")
    applied to the other two. Tom's first request, and the smallest change that answers it.

N+3. **Explanations open on click of the `?` (Bootstrap popover, `trigger: focus`), names stay
    hover-with-delay, and one `?` beside the × of each tool box.** Medium cost, no new strings,
    one model on desktop and phone, meets WCAG 1.4.13. Needs a harness for box-close sweeping
    (`dev/lpn-spike/tip-behaviour-harness.js` already guards the tooltip form of that defect).

N+4. **A description line inside an open menu, under the hovered row** — the only honest form of
    Tom's status-bar instinct. Rejected: a status strip at the window edge (Microsoft's own
    guideline and Task 616 both argue against it).

N+5. **A check that flags one English string holding both a select word and an option word
    (option / menu / choose / All).** Would have caught all five Fire flow strings. A visitor-hit
    defect a person misses, which is the bar CLAUDE.md sets for a new check.

## 2026-10-03 -- tips follow-up (Tom's Q4, Q7)

- **Draw the two-tier line by content and write it into the working guide:** hover tip = what a
  control does, about 75 characters, no glyph; anything longer or with a source/limit/consequence =
  `?` tier. Evidence in `dev/tip-followup-2026-10-03.md`. The Fire flow / Criticality / Demand scaling
  glyphless rows are the tier 2 tips missing their glyph.
- **Tom's CSV pass (`dev/tip-review.csv`) before any tip is edited**, since 108 are ruled and an edit
  lapses the ruling. Hold the copy edits until his `tom` column is back.
- **Shorten the three long menu-item tips** (`lpn_tables_menu_tip`, `lpn_run_menu_tip`,
  `lpn_reports_menu_tip`); a menu has no room for a glyph.


- **Show a reader the Tables pane toggle before building 757.** Two candidate placements (header toggle vs
  right-click row); one five-minute look at where a first-time user reaches. SPECULATION until then.
- **Fetch Material 3 tooltips and Spectrum tooltip/contextual-help pages by another route** (both were
  unreadable on 2026-10-03), so the two-tier claim does not rest on search excerpts.

- Instrument nothing, but ask Tom/testers: do you ever press Restart or End instead of the step selector? (decides whether they stay)
- Consider the menu bar's bordered pills in the same hierarchy review (same "boxed" problem as the transport; Task 616 lineage).

- **Show one reader the amber-edge field plus "Base: x / Reset" before the Settings box is built**, against the per-field checkbox, to see whether the border alone is read as "this differs". SPECULATION until then.
- **Ask Tom whether the Settings table's Category must be sortable** (it decides heading-as-columns vs group rows).
- (2026-10-05) Feedback usage data: how often does `lpn wrong:*` fire vs contact sends per week (log/lang-log-stats.sh)? Decides whether the in-page dialog is worth ~310 strings.
N. **One in-page "User guide" box replaces Help > Tables and Hotkeys and Help > Toolbar** (Tom, 2026-10-06). The toolbar section is derived from toolbarIconIndex, tips shown in full (no hover, so touch is fixed), each row naming its menu twin ("Edit > Delete") and pulsing the real control on click; a Menus index; the existing hotkey tables; one search box; '?' opens it, landing on the hovered or focused control. Cost: 1 new key x 26, a refactor of the File/Edit/Water openers into *Rows() functions, no storage change if the box keeps `lpn_hotkeysbox`. It also becomes the home for Task 763's prose. Precedents: Excalidraw '?', Figma shortcuts panel, VS Code Keyboard Shortcuts editor. See journal, 2026-10-06.

- (2026-10-06) Check whether every title-bar glyph has a keyboard path and a tip in all 27 languages (RTL mirroring of the contents rail).


## 2026-10-08 (Ida)
- Ranked 1: a populated-scenario example (Net3 with Peak hour, Fire plus max day, one shared alternative, one grandchild) so a manager can be photographed and measured; today every example opens with Base only.
- Ranked 2: an unchecked-Basic probe that opens the box at 1400x900 and 390x844 and reports box area / window area (measured 2026-10-08: preview box is about 75% of the drawing region, for one row).
- Ranked 3: check the Basic-mode tick glyph renders (empty box in headless Chromium, 2026-10-08).

## Added 2026-10-11

- Junction demand-pattern field shows the pattern actually in force as placeholder text, e.g. "(default: 1)" or "(constant)", read-only grey. Cost: one string, 27 translations. Buys the one thing Tom's rename bug lacked: visible state where it is read. (Journal 2026-10-11.)
- One look for the suite's trees (Guide rail, scenario tree, Libraries): chevron expander, indent, one selected-row shade, one keyboard model. Defer boxed +/- and dotted connectors. (Journal 2026-10-11.)

## Added 2026-10-12 (override marker)

1. One shared `overrideMark()` builder and a two-cell gutter (filled dot, down triangle; hollow dot in Properties), CSS-drawn, used by the Scenarios table, Properties and Settings. Land it in Properties first.
2. New token `--ec-held-ink` (darker amber, about 5.9:1 on white) so the glyph passes 3:1; keep `--ec-held` for the wash.
3. Measure with dev/browser-pass before building: popup height with a ticked override at 1280, 1024 and 390 px, and the "(inherited)" width in de, ru and fr.
4. A harness look at the Settings held bar in an RTL language (physical-left shadow, no rtl twin found).
5. Decide, with Tom: a Base-row arrow ("follow Base again"), and whether a click on a dot whose alternative is shared with non-descendants needs a confirm.

## Added 2026-10-17 (themes)

- **THEME GALLERY, branch 1.** Seed-derived tokens, hover-preview gallery in Settings > Page, High contrast, Amber, Green, Platinum, and the chrome-surface change ("the same, but better" #1). `dev/themes-plan.md`. Buys: Tom's fun-and-useful theme selector and the first real accessibility theme, on no new storage. Journal 2026-10-17.
- **Ramp versus paper floor.** A check that every value ramp stop reads 3:1 against every theme's map paper, plus a halo rule for dark paper. Without it a display theme makes a velocity map lie by omission. SPECULATION on the exact fix; the defect is OBSERVED in the prototype.
- **Contrast fixes in the default light theme** (warn-ink 3.69:1, help glyph 4.11:1, control borders 1.6:1). Small and measurable; independent of themes.

## Added 2026-10-23 (pump and valve assemblies, expert levels)

The items under "For my wish list" in `assemblies-2026-10-23.md` (this folder), answering Tom's questions of 2026-10-23. Put to him as the interview "Pump and Valve Assemblies".

## Added 2026-10-24 (Task 828)
- **One grid row for every dockable box** (`lpnGridRow`, `.lpn-grid` family), converting Contour, Fire flow, Properties, Find/Replace, then Settings by alias. Full design: `standard-box-rows-2026-10-24.md`. The Properties conversion is the large one (24 sites, 64 harnesses touch its fields).

## 2026-10-28 additions (box-design)
- **Soften the sheet style**: hairline row rules, borderless values, no outer frame, kept alignment. Small CSS, every box at once. First.
- **Demand as two grid rows (Base demand; Demand categories with a three-dot) plus a Demands box.** Medium. Removes the one row that breaks the grid.
- **Heading bands in Properties, collapse optional and remembered.** Small to medium.
- **Basic row subset with a Show all row.** Medium; decide first how it relates to the Scenario manager's Basic mode and the expert levels.
- **Phone shares the hairline and band styling.** Small after the first item.

- (2026-10-29) Results band heading in the Properties box, then the other category bands; reorder rows per scratchpad/ida-row-order.md. Tag: SPECULATION on value ranking, OBSERVED on current mixing of results among inputs.
- (2026-10-29) One `pointer:coarse` token block (row height, hit areas) so no box re-decides its phone sizes. Tag: SPECULATION.

- (2026-11-06) **Properties titles itself by the asset**: "Valve V12", "Pipes (2)", "Pump+ P3", live through Morph; second choice "Properties: Valve V12". Tom asked. `properties-asset-2026-11-06.md`. Tag: OBSERVED on today's title; SPECULATION on EPANET's caption.

- (2026-11-14) **Slim the transport to a clock plus Back, Play, Forward; Restart, End and speed go into a popover on the clock.** Small. Measured: gets the 1366 and 1280 laptop toolbar back to one row (canvas top 151 to 118 px) and halves the phone row. See `time-controls-2026-11-14.md`. Tag: OBSERVED on the numbers, SPECULATION on the popover's discoverability.
- (2026-11-14) **Click or drag the `now` line on the Time series graph to seek.** Small to medium; a second door to the clock, zero toolbar cost. Tag: OBSERVED that the line exists, SPECULATION that people will try it.


- Desktop Dark (SPECULATION): Desktop has no dark palette; a dark variant is the precondition for folding Desktop's shape into the default. Cost: one theme block plus contrast harness runs.
- Measure (OBSERVED gap, Task 824 logging): once theme-of-the-day data exists, compare Desktop's cell against System's on calculate rate before choosing a default.
