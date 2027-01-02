# Journal — pre-reviewer

**The seat:** independent review of somebody else's finished work, before Tom sees it.
Hired 2026-09-19 on his own request: *"I just want independent review, not self-review, of all
work before I see it. This could save me review time."*

**Provenance tag on every entry.** CITED = external source, named. OBSERVED = this repository,
`path:line`. SPECULATION = my own inference, to be re-derived rather than re-asserted. An
OBSERVED finding decays — re-verify before citing it again, and carry the date last CHECKED.

---

## 2026-09-19 — the two failures this seat was made from

OBSERVED, `dev/tom-review-queue.md` rows R-054 and R-059, both written the day the seat was
created.

**R-054.** A build agent closed "customer labels are a vastly different size than other labels"
by reasoning that no separate text size existed and that vertical stacking made them look
large. Tom's next screenshot showed a customer label beside a link label at plainly different
sizes. **The agent never rendered the page and read the two numbers.** The failure is not
carelessness — the explanation was plausible and internally consistent. It is that an author
checks his own reasoning, and the reasoning was the thing that was wrong.

**R-059.** A build agent relaxed a column-width constraint so a DRAGGED column could be
squeezed narrow, and reported that untouched tables were unaffected. The relaxation reached
the default width; Tom opened a table whose Description column was one character wide.
**The agent verified the change it made, not the surface the change was on.**

The common shape, and the thing to look for first in any report: **the agent confirmed it had
done what it set out to do, rather than that the result was what was asked for.** SPECULATION,
on two instances — watch whether it holds.

---

## 2026-09-19 — first outing: an honest harness supporting a false conclusion

OBSERVED, `feat/customer-find-labels` at `ffd11548`, checked 2026-09-19.

Four of five items CONFIRMED by independent measurement and independent mutation testing — the
size fix re-derived from scratch (11 px against 2.75 px, then the one added line stripped in a
throwaway copy and 8 assertions duly failed), and every zoom caller traced to prove it really was
a single door. That is what a clean verdict costs, and it is worth saying that the work was good.

**The one MISS is the entry worth keeping.** The build agent concluded, in three separate places,
that Tom's own reading of a defect was WRONG: he thought a link label was the obstacle, and the
harness reported that across three views every named blocker was a neighbouring customer's label —
including a view built "specifically to give a link label the chance."

**Every number in that harness was honest. The SAMPLE was not.** Its customers sat at x = 100,
200, … 800, and a long pipe does not draw its label at the midpoint — it REPEATS it, measured
here at x=225 and x=675 on a 900-unit pipe. No customer ever landed near either. Putting one
customer at x=225 with nothing else on the drawing produced `DROPPED — first blocked by label of
L1`, three times over: a link label blocks, and when it does the customer's label **disappears
entirely** rather than moving — an outcome named nowhere in the branch's own documentation of the
mechanism it claimed to have fully explained. It took two throwaway probes and about ten minutes.

**The standing check this yields:** when a report concludes that something NEVER happens from a
small number of hand-picked scenarios, go and construct the case the author did not. This is
subtler than the failures this seat was made from — there no wrong number was printed either, but
there the reasoning was visibly the weak part. Here the reasoning was sound and the *ground it
stood on* was unrepresentative, which reads identically from the inside.

**And it is the repository's own written trap in a new costume:** a repeated question means the
RULE is the suspect. Tom is not assertive and will not fight a confident session; a branch that
tells him in three places that his own reading is wrong is the exact arrangement that has already
had to be withdrawn twice on label work. SPECULATION, on one instance: a conclusion that
contradicts him is the one most worth spending a probe on, whatever its evidence looks like.

---

## 2026-09-19 — second and third outings, and the pattern is now three deep

OBSERVED, checked 2026-09-19, across `feat/customer-find-labels` `a9422467`,
`feat/engine-fetch-wait` `e9319a0a` and `feat/xy-world-map` `731ab367`.

**Three confirmations worth stating, because a clean verdict is a real result.** The R-053
correction was genuine rather than a softening -- the drop rate re-ran across eight seeds at
0%-2.8% where 2.4%/1.2% had been reported, the right shape for a real order-of-one-percent
phenomenon, and both new assertions died when mutated. The antipode fix matched all three measured
numbers exactly, its mutation flag genuinely killed, and its rule about one seam per row turned out
to be geometrically derived rather than tuned to pass. The solver bar really does touch no panel,
and an injected one-line panel leak was caught by the guard that claims to catch it.

**But the same failure shape appeared twice more, and it is always the SAMPLE and never the
numbers.** A commit restoring a caution glyph fixed the English string, correctly loosened a
wording pin, and left the JS fallback literal 44 lines away without the glyph -- `check_all` red,
invisible in a browser. And the tile work concluded "the wheel is not the cause" from four
gestures that were all MONOTONIC; a direction-reversed gesture, an ordinary overshoot-and-correct,
bypasses the new reuse path entirely because the "do we already have this" test reads two buckets
and never the third one a tile sits in mid-transition.

**So the standing check earns its place three times over: construct the case the author did not.**
And a second one now: **a commit that fixes a VISIBLE thing gets checked by eye and not by the
machinery beside it.** For any commit that edits an `$ec_lang` value, grep for the same string as a
`pc.x || '...'` fallback before calling it done. SPECULATION on three instances, which is enough to
act on and not enough to call a law.

---

## 2026-09-21 — fourth and fifth outings: the seed-snapshot pattern is the rule, not the exception

OBSERVED, checked 2026-09-21, `feat/tables-spreadsheet` and `feat/customer-find-labels`.

**Two genuine crashes, and both were found by exercising the real event path rather than calling
the setter directly** -- mousedown, focusin, F2, type, change, instead of `col.set()`. Renaming a
node from the pane table while its Properties popup is open throws inside `refreshPopupIfOpen()`,
because the table's rename door never updates `currentPopup.id` the way the popup's own rename
does. **Same underlying function, different caller, and only one of the two callers finishes the
job** -- which is `dev/scenario-seam-repair.md`'s lesson in a new place, and worth remembering as a
question to ask of any "it goes through the same door" claim: the same FUNCTION is not the same
DOOR. Second: Delete on a selection spanning the ID column fires one blocking alert per row,
because the ID column is not "plain" for a node or link row and nothing exempts it from the bulk
clear. Neither was in the build report; both were mutation-confirmed as absent before the commits,
so neither is pre-existing.

**And the standing check on SAMPLES paid off a fourth time, on the same kind of number as three
prior outings.** A drop-rate improvement reported as 0.8%/0.8% turned out to be the harness's own
hardcoded seed (12345), and the single most favourable of ten tried; the real spread after the fix
is 0.0% to 2.4%. **The direction held and the attribution held perfectly** -- aggregate 1.34% to
1.06% across 5,000 samples, and 0 of 53 remaining drops caused by a link label across all ten
seeds. So this is not the R-053 shape of concluding the opposite of what happened. It is the
milder, now-familiar shape: **the number is real and the number reported is the best one rather
than a representative one.** SPECULATION upgraded to a working rule on four instances: when a
report gives a single percentage from a harness, ask what seed it is and re-run it.

**Confirmed clean, and saying so is part of the job:** the undo-clone fix (mutation-killed on its
exact one added line, and the leak it predicts genuinely does not exist elsewhere -- every other
box closes or rebuilds from the document), the paste-across-columns fix reproduced with a real
paste event, the service-line width guard (byte-identical placements when there is no link label to
react to), and the harness assertion flips on both branches, which genuinely reverse what is tested
rather than loosening it.

**One bookkeeping miss worth naming because it would have misled a translation sprint:** a report
claimed "no new language keys anywhere on the branch" and one had been added and correctly wired.
A wrong count is cheap to make and expensive to inherit.

## 2026-09-21 — sixth outing: the repair for the repair still has a hole

OBSERVED, checked 2026-09-21, `feat/tables-spreadsheet` at `d8ee55a0`.

**Eight of nine items (R-035, R-082, R-083, R-085, R-086, R-087, R-088, and the `refTo`
half of R-085(c) on customer columns) CONFIRMED by running real events through the actual
door**, not by reading. The `refTo` fallback was worth constructing beyond the shipped
harness's own sample (which only drives Pipes' From/To): a customer detached from its pipe
(dangling `link` id) and a customer with no `link` field at all both fell back cleanly to the
customer's own row rather than mistargeting or crashing -- a case the queue's own item (c)
names ("a customer's lumped junction") and the shipped harness never drives.

**The one MISS: the repair for R-038's own overreach only covers `<select>` and checkbox
cells, not a text cell already in Edit or Entry mode.** The mouse-half fix (4fc86c07) made
every plain mousedown on the table call `preventDefault()`, to stop the browser arming its
own character-drag-selection while extending a cell RANGE with the mouse. The follow-up
(4cfbd343) exempted a pull-down and a checkbox from that -- but never asked whether a TEXT
cell that is already open for editing needs the same exemption. It does: `paneEnterEdit()`
selects the whole value on entry (F2 or double-click), and the natural next move -- click
inside the text to place the caret for a partial edit, or drag to select a substring to
retype -- fires the SAME mousedown listener, which prevents the default caret placement and
then just re-focuses the already-focused box, leaving the caret exactly where it was.
**Verified with a real mousedown fired at the table's own listener, after entering edit mode
with a real dblclick**: `preventDefault` still fires (count 1) on the second press. The
shipped harness's own equivalent assertion ("a press on a typed cell still blocks the
browser's text selection") only ever runs in Ready mode, so it could not have caught this.

**The standing check earns its place again, in a new shape**: the fix for an overreach is
itself checked by re-running the SAME small set of cases (select, checkbox, one Ready-mode
text cell) rather than by asking what OTHER state the same code path now runs in. Worth
adding to the standing list: **a "we exempted X and Y" repair is exactly the moment to ask
what THIRD state shares the same code path** -- here, editing is not select or checkbox, but
it is not Ready either, and nothing asked about it.

---

## 2026-09-21 — sixth outing: the review ledger itself can fork, and a flagged number stayed put

OBSERVED, checked 2026-09-21, `feat/customer-find-labels` `bd620e4f`.

**R-011 and R-013 CONFIRMED, both re-derived independently rather than trusting the build agent's
own harness alone.** R-011: grepped `js/looped-network.js` for the fallback literal beside
`pc.lpn_customer_fixed_head` and it carries the caution glyph, matching `lib/lang.ec.en.php`
exactly — the defect shape logged above at 2026-09-19 (glyph in the language file, missing from the
JS fallback) was not repeated. R-013: read `mapSpan`, `visibleMapWidth`, `visibleMapMetres`,
`metresPerWorldUnit` and the new `captureCustomerViewWidth()` directly, then separately computed
`Geom.geodesicMeters()` at four latitudes (0°, 38.1°, 60°, 80°) against `cos(lat) x 111,320 m` to
confirm the degrees-to-metres correction generalises rather than being tuned to the one latitude the
build agent's own harness happened to use — it does.

**But the review queue itself forked, which is the finding that would actually cost Tom time.**
Master gained a new row, R-090, quoting his second complaint about this same button (`418d548f`,
committed after this branch's last merge from master at `324a8e1c`). This branch's copy of the
ledger therefore never had R-090 at all; its own fix (`bd620e4f`) instead appended a DONE note onto
the pre-existing R-011/R-013 rows and never mentions R-090 by number. **The same fix is now recorded
under two different IDs on two different lines of history.** Confirmed by `git log -S "R-090"`
(introduced once, on master, after this branch's merge point) and
`git merge-base --is-ancestor 418d548f bd620e4f` (false). Whoever merges this branch needs to open
R-090 by hand and mark it DONE against `bd620e4f`, or Tom will find it still open on master
describing a bug already fixed here — the exact shape R-048 exists to prevent.

**And the seed-sample finding logged above on 2026-09-21 recurred on the same branch, uncorrected.**
That entry already named this harness's `12345` as "the single most favourable of ten tried."
Re-running it today: the harness now draws 250 samples per side from one continuing stream instead
of one (a real improvement), but the seed is still the literal `12345`, and sweeping ten different
starting seeds through the same 250-draw method gives 0.4%-2.4% per side against the `0.8%/0.8%`
the queue quotes. The number that was already flagged is still the one written down as the result,
with no caveat about its range.

**A cost nobody had measured: reserving a link label's room in advance is not free.**
`linkLabelReachWorld()` is applied to EVERY customer on a labelled, aligned pipe, not only the ones
near an actual repeat station — `layoutCustomerLabels()` takes
`Math.max(ordinaryPad, linkLabelReachWorld(link))` per customer regardless of that customer's own
position. Measured directly: the ordinary pad is 4.4 world units; `linkLabelReachWorld()` is
22.45 — **5.1x**, paid by every service on a labelled pipe, everywhere on it, whether or not a link
label ever falls nearby. This may be exactly what Tom's own design asked for ("reserve room whether
or not one is actually there"), so it is reported as a question rather than a defect — but it was
never measured or written down as a tradeoff anywhere in the branch's own record, and it plausibly
explains why the "beyond the meter" count did not fall alongside the drop-rate improvement.

## 2026-09-22 -- feat/notice-log, second review at `dfd8d244`: NOT READY

Worktree `/home/haws/webdev/worktrees/feat-notice-log/engcalcs`, preview :8099, real headless
Chromium (playwright-core, launched directly against the running preview server since this pass
was scoped to that server rather than to `dev/browser-pass`'s own PHP spawn). This commit fixes the
buried-glyph defect from the first review (`#lpn_map_notice` is now a child of
`#lpn_map_overlay_tl_col`, confirmed by a real screenshot: the notice pill sits beside the glyph
and the panel opens directly under it, oldest lower, matching Tom's description) and answers his
(2) and part of his (4). Two of his five points are not done, and one further defect appears in the
same commit.

**MISSED -- (3), the flash, is not gone; only NAMED.** OBSERVED, live: opening the "Basic network,
gpm (US)" example produces `#lpn_engine_banner` = "Loading solver. Results delayed momentarily.
Continue working." at t=1028ms and clears it at t=1335ms -- on screen for roughly 300ms, in the
exact top-left column Tom is looking at. "SOLVER" and "POWER" share four of six letters in the same
positions (_O__ER vs _O_ER, both round-vowel-then-W/V-then-E-R), so this is a good match for "a
word... similar to POWER" that he could not read. `git show dfd8d244` and `git log -S"POWER"
--all` turn up nothing: no debounce, no minimum-display time, no delay-before-show was added
anywhere in this branch's history. The build agent's claim in this round's brief --
"the 'POWER' flash was 'Loading solver...' from refreshEpanetBanner()" -- correctly names the
string and does nothing to it. Tom's instruction was "That needs to stop happening"; it still
happens, unchanged, and identifying the culprit is not the same act as fixing it. This is the
R-054 shape in a new place: a plausible, checkable explanation stood in for a fix, and nobody
reran the browser to see whether the thing complained of was still there.

**MISSED -- (4), "All messages," is not all of them.** `setStatus()` and `refreshEpanetBanner()`
were taught to call `logMessage()` this commit, which covers the two examples Tom named live
("Working out the extended period simulation." and the EPANET-loading banner) -- confirmed, both
appear in the panel after a load that shows them. But `setEngineNotes()` (`js/looped-network.js`,
~line 45334), the ~2-minute-fading note in `#lpn_status_notes` beside the diagnostic -- "Note: with
Manning roughness, EPANET rounds the constant in the Manning equation..." is the one example in the
current source -- has no `logMessage()` call anywhere in it or in its one caller. It is a real,
on-map, worded message with its own timer, in the same top-left column as everything else this
branch moved, and it will fade off screen unread exactly the way the lock banner did before this
whole task existed, with no trace in the log Tom just asked to be complete. Grep is decisive here:
`grep -n "logMessage" js/looped-network.js` never mentions `setEngineNotes`.

**MISSED (not one of Tom's five, but inside the checklist this review was asked to run) --
dismissing the panel by clicking the map also does whatever that click would otherwise have done.**
`msglogOutsideHandler()` (the capture-phase `click` listener that closes the panel on an outside
click) calls neither `stopPropagation()` nor `preventDefault()`. The canvas's own interaction
handling is wired on `pointerdown`/`pointerup` (`svg.addEventListener('pointerdown', ...)`,
`js/looped-network.js` ~32112+), which fires and completes BEFORE the `click` event the dismiss
handler is listening for. Verified live: instrumenting `document`-level capture listeners for both
`pointerdown` and `click` and comparing an ordinary canvas click against a "dismiss the panel"
click at the same map point shows both events reaching the document identically in both cases --
nothing intercepts or discards the pointerdown on the dismiss path. So a user who presses the map
just to put the message panel away will, in the same gesture, do to the network whatever a plain
click there does: select an element, deselect the current one, or begin whatever the active tool
starts on pointerdown. Not measured against every tool (would need one live repro per mode), but
the timing argument -- pointerdown-before-click, no propagation stop -- holds for all of them by
construction.

**CONFIRMED.** (2): a real screenshot with the legend showing (top-right) and the message column
open (top-left, "Opened Net3-Novato-CA-World...") shows no overlap with the legend -- both the
top-left row and the footer already reserve `calc(4px + var(--lpn-overlay-right, 0px))`, the same
custom property a right-side legend sets, so the structural fix predates this branch and nothing in
it broke that. Dedupe: repeating the identical "Nothing is selected" notice three times over
produced exactly one row in the panel, moved to the top, not three -- no flood on the case that
matters most (an unchanged diagnostic re-showing on every ordinary solve). Keyboard: Tab reaches
`#lpn_msglog_btn`, Enter opens the panel, Escape closes it, live and unscripted. No page errors in
either probe.

**STILL PRESENT, same defect as the first review, unaddressed by this commit: the phone welcome
state.** At 390px on a fresh project, `#lpn_examples_pane` still intercepts every click meant for
`#lpn_msglog_btn` (Playwright's own retry log names the exact intercepting element). Filed once
already; filing it again because a second commit went by without touching it.

**Not independently re-shot this session, because of a shared `/tmp/engcalcs-browser.lock` held by
another concurrent session for an extended stretch:** the RTL layout at 1280/390. The fix itself
(`inset-inline-start` in place of `left`, read directly from `Looped-Network.php`) is a correct,
logical-property answer to the exact defect the first review measured (glyph and notice a map-width
apart in Arabic), and `dev/browser-pass/specs/msglogpos.js` is written to catch a regression of
precisely that shape -- but I did not re-render it myself this round and say so rather than
inheriting the first review's now-decayed OBSERVED finding as if it still described this build.

**Verdict: NOT READY.** The flash he explicitly asked to stop still happens; "all messages" still
excludes one; and the outside-click dismissal has a real, unflagged side effect on the drawing.

## 2026-09-22 -- feat/notice-log, fourth review at `1f2e4819`/`bb51995e`

Worktree `/home/haws/webdev/worktrees/feat-notice-log/engcalcs`, `dev/browser-pass` infra (own
PHP server + real Chromium via playwright-core), plus a one-off probe script written for this
round. Reviewing on top of `f02da0be`, which my own third review (2026-09-22, logged above) found
NOT READY on the flash, the incomplete "all messages," and the outside-click side effect -- all
three are addressed by `f02da0be` itself (a commit that landed between my third review and this
one) and are RE-CONFIRMED here, live, rather than trusted: ran `dev/browser-pass/specs/msglogpos.js`
in full (68/68 checks passed) -- dismiss-no-side-effect and glyph-on-fresh-project sections, both
written in response to my prior findings, pass against real pointer/click events and a real
`elementFromPoint` hit-test.

**CONFIRMED -- (1) and (3), read together as the build agent claimed they were one defect, and
independently re-measured rather than trusted.** `.lpn-msglog-panel` gained `flex-direction:
column` and a solid `background:#fff`. Live probe (three simultaneous notices from Ctrl+Z, Ctrl+Y,
Delete-with-nothing-selected): the two panel children (`.lpn-msglog-panel-row` and
`.lpn-msglog-panel-note`, the "Newest first..." help text) stack top-to-bottom with a real gap
(previous row bottom 195.19px, next row top 199.19px -- no overlap, no shared line), answering the
part of his sentence ("the simultaneous messages on open **and** the 'Newest first' help text
appear on one line instead of on three") that the build report's own account never explicitly
named. `elementFromPoint()` at three points -- inside the top row, in the gap between the row and
the note, and at the panel's bottom edge -- all three resolve to `#lpn_msglog_panel` itself with
`background-color: rgb(255, 255, 255)` and `opacity: 1`, i.e. the fix is a property of the
CONTAINER and therefore holds regardless of message count or position, not just at the specific
case ("RIVER") Tom happened to see. Did not re-load the actual Net3 project with a live "RIVER"
text object underneath (not needed: opacity=1 solid white at every sampled point, including the
gap, is a stronger and scene-independent guarantee than one screenshot of one project would be).
`dev/lpn-spike/notice-log-harness.js` §7f's CSS-source assertions match what the rendered page
actually does.

**CONFIRMED -- the hover/long-press tip is gone, and the deleted key is genuinely dead.** No
`title` attribute, no `.ec-help` class on `#lpn_msglog_btn` (grep + harness agree); no live read of
`lpn_msglog_tip` anywhere in `js/*.js` or `*.php` (only in comments and the change log,
`dev/new-english-keys.md`); confirmed the key was NEVER in any of the 26 translated `lang.ec.??.php`
files even before this commit (`git show bb51995e^:lib/lang.ec.<x>.php | grep` on all 26, none),
so the commit message's own claim -- "it and its 26 translations were deleted with this change" --
overstates what happened; there were no translations to delete. A harmless inaccuracy in commit
prose, not a functional defect, but exactly the kind of confident-and-wrong sentence this seat
exists to catch, so noted.

**MISSED -- not one of Tom's four, but a real leak from how (4) was built, and the one finding
worth the most of his attention this round.** Every OTHER icon-only toolbar/strip button
(`undo`, `save`, `open`, `find`, `settings`, `zoom-extent`, `pane-toggle`, the mode buttons, the
area-select tool) is wired through the file's own `setIconLabel()` wrapper, which does two things
at once: sets the tip AND pushes `{el, icon, name, tip}` into `toolbarIconIndex`, the array
`iconGuideRows()` reads to build Help > "Toolbar key" (`js/looped-network.js` ~30473,
~31927 -- "DERIVED from the strip itself... so a button added later is in it already"). The commit
under review does not call `setIconLabel()` at all for the message-log button -- it now builds the
button by hand (`btn.textContent=''; ic=iconEl('history'); btn.appendChild(ic);
btn.setAttribute('aria-label', ...)`) specifically to skip the tip, but that also skips the
registration, silently. Verified live: opened the real Help menu, hovered "Toolbar key," read the
submenu's rendered text -- it does not mention "Messages." Before this commit the button DID call
`setIconLabel()` (confirmed via `git show bb51995e^`) and so WAS listed there. Tom asked only that
the hover tip go away ("more trouble than help"); he did not ask for the button to disappear from
the one deliberately-non-hover discovery path this same file's comments describe as existing
*because* "a first-time user who does not think to hover -- and a touch user, for whom a tip needs
a deliberate press-and-hold -- has no way to read the strip." The message-log glyph is now in
exactly that position and is the one button on the page not covered by its own answer. Not caught
by any harness on this branch -- `notice-log-harness.js` asserts the absence of title/.ec-help but
never touches `toolbarIconIndex` or the Help menu.

**Verdict: this round's two commits do what he asked on all four items and hold up under
independent re-measurement -- but they introduce one new, unrequested regression** (Help >
"Toolbar key" silently loses its one entry for this button, at the same moment its tip goes away,
leaving a first-time or touch user with no way at all to learn what the glyph does). This is small
enough not to block a browser pass on its own -- nothing he asked for is broken -- but it should be
named to him rather than fixed silently, since a reviewer here reports rather than repairs.

## 2026-09-22 -- feat/notice-log, follow-up: the Help-menu regression fixed same day, re-verified

After delivering the review above, a further commit landed on the branch, `38592ea7` ("Keep the
message-log glyph in Help > Toolbar key, still tipless"), responding directly to the one finding in
that review. **CONFIRMED, independently, not just read.** Re-ran the live browser probe against the
Help menu: hovering "Toolbar key" now shows "Messages" in the fly-out (it did not, before this
commit). The fix splits `setIconLabel()`'s two jobs -- writing the tip and registering into
`toolbarIconIndex` -- into a standalone `registerToolbarIcon()`, and `wireMessageLogButton()` now
calls that alone with an empty `tip` string; `iconGuideRows()` already treats a falsy tip as "no
tip on this row," so the list entry carries a name and no tip, matching what was asked. The
harness's new group 10 mutation (removing the `registerToolbarIcon()` call) reproduces the exact
regression and is killed. The same commit also quietly corrected the "26 translations" overstatement
I flagged in the prior comment (now: "never translated into any of the other 26 languages"),
without being asked to -- read the wording precisely rather than skimming past a now-familiar phrase.

**Verdict unchanged and now stronger: ready for a browser pass, nothing outstanding from this
review.**
## 2026-09-22 -- feat/notice-log (R-116..R-119), review at `1e48999b`: NOT READY

Worktree `/home/haws/webdev/worktrees/feat-notice-log/engcalcs`, preview :8099, real headless
Chromium (playwright-core), setNotice() reached through a route-injected seam, never an edit.
Screenshots: `/tmp/claude-1000/-home-haws-webdev-hawsedc-com-engcalcs/760eead1-0b47-4541-a70a-23bd73a4d678/scratchpad/shots/`.

**MISSED, the headline: the glyph is buried under the very message it is meant to sit beside.**
OBSERVED: `#lpn_map_notice` is NOT inside the new `#lpn_map_overlay_tl_col`; it is a sibling of the
whole overlay, `position:absolute;top:4px;left:4px;z-index:5` against the map. The glyph is at the
same top-left corner. Measured at 1280: glyph (5,144) 26x16; short notice (5,144) 94x23; long
notice (5,144) 767x39. Same at 390px. The screenshots show a clean clock pill when quiet and NO
glyph at all while a notice shows -- the blue highlight exists in the DOM and nobody can see it.
It is still clickable through the notice (pointer-events:none), so it is a live invisible target.
The code comment asserting the notice "is absolutely positioned at THIS box's top-left" is false;
this is the R-054 shape exactly -- an explanation believed and never rendered. Harness 7c asserts
SOURCE ORDER (`indexOf`) and "both states read [glyph] [text]"; the order is true and the reading
is not, so the harness passes on the defect. Tom's words: "it must appear and possibly highlight
while a message displays" -- it disappears while a message displays.

**MISSED in RTL (?lang=ar).** OBSERVED at 1280: glyph and mode hint at the RIGHT edge (glyph
x=1249), notice at the LEFT edge (x=5). The notice/hint split is pre-existing (notice has a
physical `left:4px`); what is new is that the glyph went with the hint, so in five languages the
glyph sits the full map width away from where messages appear.

**Also-observed, lower:**
- The ten-past-ten clock at 1x (11px) reads as a chevron-down in a circle -- the V of the two
  hands dominates. SPECULATION about how a person reads it; needs Tom's eye (glyph-quiet-x4.png vs
  en-1280-quiet.png).
- Phone, welcome state only: `#lpn_examples_pane` covers the glyph, a tap lands on the pane. With a
  map open it is reachable. Mode hint is display:none at <=640px, so on a phone the glyph stands
  alone and then vanishes under every notice.
- The lock banner is logged (as 'warning', amber, even when the banner is the RED read-only state)
  but does not light the glyph. Whether "a message displays" includes the banner is Tom's call.
- R-117 and R-118 were marked [x] in the queue by the build agent before review.

**CONFIRMED:** icon is a new `history` clock (not info); removed from bottom strip, one id;
highlight toggles on/off with notice and expiry (harness 7d, and DOM class in Chrome); hidden in
print (emulated print: offsetParent null); keyboard: one stop, after the tab strip, focus ring
visible, accessible name "Messages"; notice-log-harness and small-screen-harness pass; no page
errors in en/ar at 1280 and 390.

**Not checked:** check_all (serialized, per brief); the right-hand overlay with a pane open beyond
reading that `right:` is unchanged; the harness mutation claim (not re-run).
---

## 2026-09-22 -- feat/map-menu, review at `a159c4dd`: NOT READY (one defect on the default path)

OBSERVED, checked 2026-09-22 against the worktree at `a159c4dd`, headless Chromium through Apache
on :8101 plus a node stub of my own.

**MISSED, and it is on the commonest path there is: Map, World map, Attach on a lat/lon or EPSG
project that is already showing its map turns the map OFF**, while the notice reads *"The world map
is behind your drawing now"*. A new lat/lon or EPSG project opens with the map showing, and Attach
is never greyed, so the first press most people make does the opposite of its label. Cause:
`worldMapAttach()` calls `setBasemapOn(true)` -> `setBasemapStyle('osm')`, and that setter
TOGGLES OFF when asked for the style already showing (a rule written for the retired Hide/Show
rows). Measured in the browser: tiles 16 -> 0, attribution hidden, stored `basemap` = `"off"`,
Detach then greyed. EPSG:32612 the same (48 tiles -> 0). The branch's own harness missed it
because it sets the basemap `'off'` before pressing Attach -- **the test built the one state in
which the bug cannot show.** Same shape as the seed-snapshot entries above: a fixture chosen,
not sampled.

**MISSED, smaller: Detach then Attach on lat/lon/EPSG always comes back as the STREET map**, even
if the user was on satellite. `setBasemapOn(true)` hard-codes `'osm'`.

**A QUESTION FOR TOM, not a defect in the build: on a GRID project, retiring Hide street map
removed the only way to hide the tiles without throwing away the placement.** Detach on a grid
deletes `project.georef` (no undo, no confirm), and getting the map back means the wizard from
scratch. His reason for retiring the rows -- *"Detach and attach provide the same functionality"*
-- is true on lat/lon and EPSG and not on a grid.

**CONFIRMED, independently:** the three rows on every kind (screenshots per kind); Go to/Search
greyed on a bare grid and live on an attached grid; Go to on an attached grid lands exactly on the
drawing point, checked with my OWN WGS84 forward formula at rotDeg 27.5 and a 1.37 scale factor,
and again with a 579,000/1,303,000 local origin; node coordinates and georef byte-identical after
Go to and a search-with-extent. Mutation-killed: nulling the grid branch fails the harness, and so
does narrowing placeFindable(). The seven deleted keys are read by no shipped file (comments only).

**Harness debt, not user-facing:** `dev/browser-pass/specs/goto.js` and `search.js` still assert
the OLD rule (row hidden on XY) and fail on their first check; the browser-pass `newProject()`
helper checks a radio value `xy` that has been `local` since `ce626311`, so the half of
`basemap.js` this branch edited for the grid case has never actually run. Pre-existing helper, but
the edited spec's author claimed coverage it does not have.

---

## 2026-09-22 — feat/map-menu, narrow re-review at 574a6b2b: NOT READY, one confirmed regression

OBSERVED, checked against the worktree at 574a6b2b (fixes fe3196d0 + 574a6b2b), headless Chromium
through the worktree's own `dev/browser-pass/lib/env.js` server (route-aborted OSM/Mapbox requests),
plus two throwaway debug `console.log` lines added to `js/looped-network.js` for one session and
reverted (`git checkout` before finishing; never committed).

**All five originally-reported defects CONFIRMED FIXED, independently re-measured:**
1. Attach on an already-showing lat/lon/EPSG map no longer turns it off — `setBasemapStyle` sets
   rather than toggles, and the Attach row is now greyed (`disabled: worldMapAttached()`) the moment
   the map is showing, on both `LPN_COORDS_GEO` and a projected CRS.
2. Detach then Attach restores the LAST style, not always street: measured end to end through a real
   save/reopen — a project teased to `satellite`, then Detached, then saved, closed and reopened
   (forcing a real re-read of the file rather than the "already open" tab-switch shortcut), then
   Attach: `project.basemap` reads `satellite`, not `osm`. `basemapLast` rides in the ordinary
   `project` blob and survives the file round trip because it is written unconditionally.
3. Grid Detach no longer destroys the placement — confirmed structurally (`worldMapDetach()` now
   only calls `setBasemapOn(false)`, no `delete project.georef`) though I did not drive the wizard to
   completion in a real browser to attach a grid placement in the first place (see UNVERIFIED below).
4. **The old-file defect is genuinely fixed on a lat/lon project**, and this took three attempts to
   prove because my first two attempts had test bugs, not product bugs, worth naming so they are not
   repeated: closing a tab and reopening the same filename does nothing unless the CURRENT tab is the
   one closed (`.lpn-tab-x` is not scoped by a bare CSS comma-list — Playwright clicks the first
   match in DOM order) and unless "Close without saving" is answered rather than an implicit save
   (closing a clean tab skips the dialog and just discards, so the dialog does not always appear).
   With both fixed: a file hand-edited to `{basemap: "off"}` with no `basemapLast` (a legacy file
   from before this feature) reopens **correctly detached** (tiles = 0, Attach enabled, Detach
   greyed), and Attach then shows the street map. Point 4 is closed.
5. Test debt from the first round is gone; the wording baseline commit updates the two `goto.js` /
   `search.js` specs and the harness-wording exception table together.

**MISSED, and it is a real regression this branch's own new code path opens up: undoing a Detach or
an Attach restores the MENU'S state but not the MAP'S.** `undo()` (js/looped-network.js, function
starting `function undo()`) puts `project.basemap` back from the snapshot unconditionally, but only
calls `refreshBasemap()` when `coordsChanged` — and a plain Detach/Attach never changes
`project.coords`. Measured with a debug hook on `refreshBasemap()`: after Ctrl+Z following a menu
Detach, the last `refreshBasemap()` call logged is the Detach's own (`basemap=off`); none fires for
the undo. Observably: Map, World map, Detach (tiles 9→0) then Ctrl+Z reads the submenu as attached
again (Attach greyed, Detach live) while the canvas still shows **zero tiles** — the map stays blank
until some unrelated action happens to trigger a repaint. This is exactly the shape CLAUDE.md's own
two founding incidents are about: a control's state and the screen disagree, and nobody measured the
rendered result. It is new to this branch because before it, nothing changed `project.basemap` via
an ordinary undoable snapshot on a lat/lon or EPSG project — only the grid wizard did, through
`coords`-changing paths that already hit the `coordsChanged` branch.

**MISSED, secondary: the corner satellite/street teaser is not gated by Attach/Detach at all.**
`refreshBasemapTeaser()` shows the corner button whenever `basemapChoosable()` (a placement exists),
not `worldMapAttached()`, so it stays visible and live on a DETACHED project. Clicking it while
Detached silently reattaches the map (tiles 0→16 in one run), through `setBasemapStyle()` directly —
no `saveUndoSnapshot()`, no `setNotice()`, none of the ceremony `worldMapAttach()` gives every other
door into the same state change. The submenu DOES end up consistent (Attach greyed, Detach live)
once this happens, so it is not a state-tracking bug — but it is an undocumented fourth way to
attach the map, invisible to the "Attach is greyed while showing" story CLAUDE.md now tells, and its
interaction with undo could not be pinned down cleanly in the time available (two runs gave two
different tile counts after one Ctrl+Z) precisely because it does not take its own snapshot.

**A QUESTION FOR TOM, sharpened rather than new: there is genuinely no way to discard a grid
placement and start the wizard over.** Read `mapgeoStart()`: it still contains the
"already georeferenced, replace it?" confirm branch, but the only caller left
(`worldMapAttach()`) gates it behind `!xyGeorefOk()`, so that branch is **dead code** — nothing in
the shipped UI can reach it once a grid has a placement. The four rows on a grid project are Attach
(disabled once attached), Re-adjust (nudges the existing transform), Scale from the current size
(a numeric factor on the existing transform) and Detach (hides, keeps). None of them throws the
placement out and restarts at the Gulf of Guinea. If a placement is badly wrong — wrong hemisphere,
wrong scale by 1000x — Re-adjust and Scale are corrections to a transform, not a fresh start, and
the only way back to the wizard's own step 1 is to abandon the network and start a new project.

**UNVERIFIED FROM HERE:** I did not drive the grid-project georeferencing wizard to completion in a
real browser (its multi-step popover needs a place search or a typed lat/lon I did not have time to
script reliably), so undo/redo across a grid Attach/Detach is confirmed only by reading the code
(`worldMapDetach()`/`worldMapAttach()` are symmetric with the geo/EPSG case and both call
`saveUndoSnapshot()`), not by measurement — and given the tiles-vs-menu defect just found on the
geo case, the grid case should be assumed to have the same defect until someone drives it in a
browser and reads the canvas, not just the menu.

**.inp export does not carry the basemap**, confirmed both by reading `js/lpn-inp.js` (the
`[BACKDROP]` writer keys off an image backdrop's `href`, nothing about `project.basemap`) and by
exporting a saved-satellite project and grepping the output: no `basemap`, `mapbox` or
`tile.openstreetmap` token anywhere in it.

**Verdict: NOT READY.** The five originally-reported defects are genuinely fixed, but the fix
introduced a new one on the exact feature it was fixing — undo of the very commands this branch
added leaves the canvas and the menu disagreeing about whether a world map is showing, which is the
one thing Tom's own two founding complaints (R-054, R-027) say costs him the most: an agent's
report and the screen not matching. Fix `undo()`'s repaint condition (or always call
`refreshBasemap()`), decide whether the corner teaser should be gated the same way `worldMapAttach()`
is now, and drive the grid wizard once in a real browser before calling undo/redo settled there too.

---

## 2026-09-22 — seventh outing: the table has no scenario-switch guard the popup already had

OBSERVED, checked 2026-09-22, `feat/tables-spreadsheet` `47306e11`.

**The tables spec the build agent left behind (`dev/browser-pass/specs/tables.js`) is real and I
ran it myself rather than trusting its own green.** `flock ... node run.js tables`: 17/17, against
the live tree, covering R-109 (blank-on-load reload with Recalculate off), R-110 (column floors on
three real examples, plus the three-piece heading-break rule replayed against OLD stored 1em
widths), R-111/R-113/R-115 (refill-not-rebuild, focus-follows-tab, the right-click label), and R-112
(heading/row seam at three device scale factors). All passed against the actual DOM, not a stub.

**The one MISS, and it is the shape this seat exists to catch: a scenario switch does not refresh
the visible table when Recalculate is off, and the popup's own equivalent code already knows to
guard against exactly this.** `applyScenarioChange()` (js/looped-network.js ~4520) calls
`closePopup()`, `buildDom()`, `refreshSymbolSizes()`, `refreshValueColors()` and
`refreshScenarioStatus()` unconditionally, then `scheduleSolve()` — and `scheduleSolve()` with
`settings.autoRun === false` (Recalculate off) runs `afterManualEdit()`, which only saves and stands
down time; it never calls `refreshPaneIfOpen()`. The table pane has no listener of its own — its own
comment says so ("The pane follows the document without a listener of its own... A tab that is not
on screen is not refreshed"). So with Recalculate off, switching FROM a scenario back to Base, while
staying on the SAME table tab the whole time, leaves the input cell showing the OTHER scenario's
number.

**Measured with real interaction, not synthetic events**: opened `lpn_ex_net3_title`, Recalculate
off (patched into the stored project, matching R-109's own harness technique), opened Junctions,
created a scenario via the real menu (`.lpn-menu-row` "New scenario…", answered through
`Session.answerPromptWith`), double-clicked junction 10's Demand cell, typed `999999`, pressed
Enter — a real edit through the real commit path (`change` event → `paneCommitCell`), confirmed by
the scenario menu's own override count going `(0)` → `(1)`, so the write correctly became a
scenario override rather than a Base mutation. Then opened the scenario menu again and clicked
`Base`. **The table still read 999999.** A second run in the same session: clicking away to Pipes
and back to Junctions heals it immediately (reads `0`, correct) — `renderPaneTable()` is called
fresh on tab `show()` and picks up the live document — and a parallel run with Recalculate ON shows
the correct `0` immediately after the scenario switch (the debounced solve calls
`refreshPaneIfOpen()` on the way through). So the gap is narrow and specific: **Recalculate off,
scenario switch, no intervening tab click** — but it is a real one, and it is not hypothetical: it
produces a number on screen that is not the number the document holds, in the exact "does the table
match Properties" shape this round was asked to check first. The popup sidesteps the whole question
by closing itself on a scenario switch (`closePopup()`, unconditional, at the top of
`applyScenarioChange()`); the table has no equivalent and just sits there wrong. Two script paths,
both reproduced with a real click/type/Enter sequence and read back from the live DOM:
`/tmp/claude-1000/.../scratchpad/staleness-probe.js` and `staleness-probe2.js` (not committed;
paths are this machine's temp dir and will not survive the session — the finding is what to keep,
not the file).

**CONFIRMED clean, measured rather than assumed: a hidden, stacked table panel cannot intercept a
click or a Tab stop.** Opened all seven table tabs once each (so each is a real built, hidden
`content-visibility: hidden` panel stacked at `z-index: -1` under Profile), landed on Profile, and
(a) `elementFromPoint()` at four points across the pane body resolved inside Profile's own subtree
every time, never inside a hidden table; (b) a real dispatched click landed on the SVG polygon
Profile drew, not on anything hidden; (c) walked Tab fifteen times from the Profile tab strip and
never once landed inside a `.lpn-pane-panel.lpn-pane-scroll:not(.on)`. The CSS comment's own account
of the earlier bug and its fix (`isolation: isolate` on `.lpn-pane-body`, because "an empty
positioned box lay over the Profile panel and ate its clicks") checks out against real interaction,
not just against the stylesheet's own prose.

**Re-measured the tab-switch timing myself rather than trusting the probe's committed numbers**,
three runs, `lpn_ex_net3_title --solve`: a first switch to Pipes (fresh build, 117 rows x 17 cols)
cost 480-611 ms; every REPEAT switch back to Junctions after that cost 17-177 ms — matching the
build agent's own AFTER figures (17-97 ms) closely enough, and nowhere near Tom's "3 seconds" or "8
seconds" at normal speed. **Under a 4x CPU throttle** (`--throttle=4`, simulating a busier or older
machine, which Tom's own machine may be relative to this one), the same repeat switches ran
400-428 ms and the first Pipes build ran 2.4 s with a 2.2 s worst single frame — genuinely in
multi-second territory. So the fix is real and large for a REPEAT switch, but a first switch to a
given tab in a session is still a genuine rebuild, and on a slower machine that alone could still
read as "delayed several seconds" — worth Tom noting, next time it happens, whether it was the
FIRST time he opened that tab in the session or a repeat.

**CONFIRMED the two new `table_column_parity_check.php` exemptions are truthful, traced to the
actual gate rather than taken on the comment's word.** `pump/lpn_result_reaction_rate` and
`valve/lpn_result_reaction_rate` claim the row never renders on those types. `linkReactionRate(l)`
(js/looped-network.js:7083) reads `lastSolveResult.linkRates[l.id]`, and `linkRates` is populated
only by `fillReactionRates()` in js/lpn-epanet.js (~1900), which explicitly skips every link whose
EPANET type is not Pipe — the engine's own `reactpipes()` gate, copied rather than re-decided. A
pump or valve id is never written into `linkRates` at all, so `linkReactionRate()` returns
`undefined` for one and the popup row is skipped by the same `if (rateVal !== undefined)` every
other result row uses. True as stated.

**CONFIRMED print widths clamp to the sheet, by measurement rather than by reading the CSS.**
Forced all 17 Pipes columns to a stored 30em (510em total, an extreme a real drag would be unlikely
to reach but exactly the "wider than the page" case asked for), reloaded, opened Print, emulated
print media and read the DOM: `table.style.width` was the full `510em`, but `max-width: 100%` under
`table-layout: fixed` clamped the rendered box to the print area's own width exactly
(`tableWidth === areaWidth`), with every column still at its proportional 5.88% share. **Caveat, an
honest one**: Playwright's `emulateMedia('print')` renders print CSS but does not paginate to a real
sheet size the way `page.pdf()` or an actual print dialog would, so this proves the table cannot run
wider than ITS OWN CONTAINER, not that the container itself is bounded to a US Letter or A4 printable
width in every browser's print dialog — that last step needs a person to press Ctrl+P and look, which
is the one thing this instrument cannot do. Also confirmed by reading the live file (not the diff):
`lpn_pane_paste_note` and its "rows that already exist" text are gone from `lib/lang.ec.en.php`
entirely (R-140), and `lpn_pane_tab_tip` now reads *"This tab shows the assets of this kind as a
spreadsheet-like table. Result columns cannot be edited."* (R-141), matching Tom's own quoted wording.

## 2026-09-23 -- feat/zoom-scale-rules at 04b159fe, R-174 (Text "Show at all zoom levels"): READY, one gap on the file Tom will actually open

OBSERVED, checked 2026-09-23. Mutation-confirmed the shipped harness
(`dev/lpn-spike/text-all-zoom-property-harness.js`) is real: copied it unmodified into a worktree
built from the branch point (`75689ea1`, before `34d4ee8d`) and it failed hard there (three
assertions FAIL, then a `TypeError` on the very column this round adds), so the green it shows on
the branch head is not decoration. Then drove the real feature through a real Chromium
(`dev/browser-pass/lib/session.js` + `lib/env.js`, `flock /tmp/engcalcs-browser.lock`), not just
the stub, for every venue Tom named.

**CONFIRMED, the default and the three venues, all through real interaction:**
- Default off: a freshly-drawn Text on a new project carries no `allZoom`, and Net3 (plain) opens
  already past its own threshold (`labelMaxWidth: 30`) with `LAKE`/`RIVER` genuinely hidden
  (`lpn-lbl-hidden` on both) and only `X3` "Zoom in to see labels" left showing -- read straight off
  `getComputedStyle`/`classList`, not the stub.
- Multi-properties: drew two Texts with the real toolbar, box-selected both with "Select a window",
  and the popup read "2 selected" with a real `<label>Show at all zoom levels <input
  type="checkbox"></label>` row, unchecked by default. Ticking it and firing a real `change` event
  is the mechanism the harness already checks; not re-verified with a second read here beyond that.
- Tables: the Text pane tab's own headers read `...,"Bold text","Show at all zoom levels","Angle
  (degrees)"` with a live checkbox cell, matching the popup's row order.
- Find and Replace: selecting the Text scope offers exactly `Text`, `Size multiplier`, `Show at all
  zoom levels` as properties -- and separately, the Replace "Property to change" list for the same
  scope offers `allZoom` ALONE. `id` and `text` are not there, confirmed by reading the live
  rendered `<select>`, not the source comment that claims it.

**MISSED, and it is the exact file the review brief named: Net3-**Novato**-CA-World.lwn has no
labeling threshold at all (`settings.labelMaxWidth` is `null`, unchanged by this branch), so
`labelsPastThreshold()` returns `false` at every scale and NOTHING in this file's Text layer ever
hides -- `LAKE` and `RIVER` both read `lpn-lbl lpn-draglbl` (never `-hidden`) all the way from
5354 px/degree down to 118 px/degree and back, measured with the real `transform="scale(...)"` on
the SVG. The branch's own edit to this file only added `allZoom: true` to `X1` ("LAKE"); it did not
notice, and nothing in its harness would have noticed, that the setting has no effect here because
the gate it feeds is permanently off. Practically: opening Novato and zooming out, as the brief
instructs, will show BOTH `LAKE` and `RIVER` staying on screen forever, which will read as the fix
not working -- when what actually failed to ship is a threshold on this one example, a detail
outside R-174's own wording but squarely inside what the round was supposed to make demonstrable.
**Net3 (the plain, non-geo file) is the one where the mechanism is real and provably works**; that
is the one to point Tom at if he wants to see it work before this is fixed.

**A genuine judgment call, not a defect, worth putting to Tom because he asked "should it appear in
Find/Replace" and got an honest partial answer**: the code's own comment admits it plainly --
*"No boolean condition exists on this panel yet, so it rides the numeric ones already here... 1 for
ticked, 0 for not."* Measured in the real Find UI: the condition list offered for `allZoom` is
`equal to, above, below, n highest, n lowest, empty` -- four of those six are nonsense on a
yes/no property (`above 1`? `n highest`?), and nothing on screen says 1 means ticked. It works
(confirmed: typing `equal to 1` finds exactly the kept-on Text, and Replace does write it), but a
reader with no memory of this ruling has no way to guess the vocabulary without trial and error.
Not new to this round -- `active`/`closed` are the same shape elsewhere on the page and were not
re-examined here -- but this is the first time Tom asked for a boolean specifically to land in
Find, so it is the moment to decide whether a proper yes/no condition is now worth building rather
than reusing the numeric one again.

**Net1's tie-break, also a judgment call rather than a defect**: `Source`, `Pump` and `Tank` are all
`sizeMult: 2` (a genuine three-way tie), and the rule ("first in the file") kept `Source`. Novato's
`LAKE`/`RIVER` tie (both `sizeMult: 1`) went the same way. Neither is wrong by Tom's stated rule
("the largest... in our examples"), but where sizes are exactly equal the rule is silent on
*which* survives, and "first in the file" is an implementation detail nobody chose for its meaning
-- worth a glance from Tom on whether `Source` (on Net1, a network about a reservoir, a pump and a
tank, all named) is the label he would have picked by hand.

**R-167/168/169/170 (earlier rounds on this branch), not re-litigated in depth but not skipped
either**: ran `zoom-symbol-cap-harness.js` (all 15 mutations still kill), `examples-audit-harness.js`
(307/307), `find-harness.js`, `switch-keep-harness.js`, `select-area-harness.js` -- all green against
the live tree. R-170's fix (`5865871e`) is a three-line reorder of the label-threshold unit and the
capture button, read directly and it does what it says.

**Verdict: READY**, with the Novato gap flagged as the one thing Tom will hit first if he follows the
brief's own instructions on that exact file, and the Find/Replace vocabulary named as his call to
make, not a build defect.

**Not checked**: ticking the checkbox from the Tables pane cell itself in the real browser (only the
harness's stub exercises that door); an older saved project carrying `{"allZoom": false}` explicitly
(argued to behave identically to absent by reading `=== true`, not independently re-measured in a
browser); redo/undo interaction with an `allZoom` edit; and whether the Novato gap is itself on
Tom's queue anywhere else under a different number (not searched).

---

**Not reached this round, for the record rather than by silence**: whether an EPS time-step change
(scrubbing the run transport) has the same Recalculate-off gap the scenario switch does — `lpn-time.js`
carries no reference to `refreshPaneIfOpen` or `lastSolveResult` at all, so the wiring is somewhere
in the `EngCalcs.lpnTime*` bridge functions inside `looped-network.js` and tracing it was not
finished in this pass; and whether a UNITS change or an UNDO while a scenario other than the one the
snapshot was taken in is active shows the same class of gap (undo calls `refreshPaneIfOpen()`
directly and unconditionally, so it is very likely fine, but not independently re-measured here).

## 2026-09-23 — eighth outing: feat/table-editing (Task 690, column hide + Ctrl+D), review at `29fc3b42`: READY, with one design-scope gap and one phone question to name

Asked: Declan's column-hide design (`dev/agents/data-entry-clerk/journal.md`, "Column hide and
reorder") and spreadsheet fill-down. Build agent's claims, taken as hypotheses:
right-click a heading (not ID) hides it; right-clicking any remaining heading lists "Show {col}"
per hidden column; hidden columns are absent from render, tab/arrow order, paste and copy;
state lives in `lpn_panecols`, never the project file; Ctrl+D fills the top row down through
validated writes, refuses/counts read-only cells, skips ID, one undo step, works as a scenario
override; Ctrl+D no-ops on one row or while typing.

**CONFIRMED, both harnesses, run as delivered, not just read.** `node
dev/lpn-spike/pane-col-hide-harness.js` (18/18) and `pane-filldown-harness.js` (19/19) both pass
against the tree as it stands.

**MUTATION-TESTED one claim and it exposed a real (currently harmless) gap.** Deleting the
`if (key === 'id') { return; }` guard inside `paneSetColHidden()` (js/looped-network.js:20652,
tested on a scratch copy, never in the reviewed worktree) left the hide-harness at 18/18 — the
harness only proves the MENU never offers to hide ID (`paneOpenColMenu`'s own `if (key !== 'id')`),
not that the underlying setter refuses one directly. `grep` shows `paneSetColHidden(spec, key,
true)` has exactly one call site, gated by that same menu check, so nothing reachable today can hide
ID — but the "ID cannot be hidden" claim is enforced once, at the UI, not at the data layer the
harness's own name implies it tests. Worth a second guard line and a harness case that calls the
setter directly, cheap either way.

**CONFIRMED, in real Chromium (`flock /tmp/engcalcs-browser.lock`, Net3's Junctions table),
the specific worry this round was asked to chase: un-hiding survives even the worst case.**
Right-clicked column[3] (Description), hid it, confirmed the rendered `<th>` count dropped by one
and `lpn_panecols` held `{"hidden":["desc"]}`. Then hid every other column one at a time down to ID
alone, and right-clicked ID itself: its menu listed all 13 "Show {col}" entries, not just the one
hidden most recently — the hidden list `paneOpenColMenu()` builds is independent of which heading
you clicked, so a person who has hidden themselves down to one column can always get every one back
from that column's own menu. Clicking each "Show" restored the full original heading row exactly.

**CONFIRMED, real Chromium, Ctrl+D and undo on Base demand.** Selected junction rows 1 and 3 in
Base demand (values `0` and `1`), pressed Ctrl+D: row 2 (the one between) read `0` afterward, the
notice read "Filled down 2 cells. 0 were not changed.", and one Ctrl+Z restored `1`. (Read via
`input.value`, not `textContent` — these cells are `<input>` elements and the first pass of this
probe read empty strings from `textContent` for every cell, editable or not; noted here so the next
person testing this table does not mistake that harness mistake for a product defect.)

**CONFIRMED by real-browser copy, not just the harness's synthetic DOM.** Selected the whole
Junctions table after hiding Description and copied it: the clipboard's heading row and every data
row skip Description entirely — matches the harness's own "absent, not merely CSS-hidden" claim.

**NOT independently re-driven in a real browser: fill-down refusing a computed result column, and
persistence across a PROJECT switch (only a page RELOAD was driven live).** The result-column
attempt in a real browser was blocked by this session's own test friction (the post-Calculate
"running" overlay intercepting a click, not a page defect), and the project-switch attempt hung on
`openExampleCard()` needing the examples wall re-opened through a menu this probe did not chase
down in the time available. Both rest on the harness (which passed 19/19 on the result-column
refusal) and on code inspection for persistence: `lpn_panecols` is keyed only on `spec.id`
(`'junctions'`, `'pipes'`, ...), never on a project id, exactly mirroring the already-shipped
column-width state in the same key — so a hidden column is BROWSER furniture, not PROJECT data, and
carries into every project exactly as a dragged width already does. This is the design Declan
asked for and the harness itself asserts it (`serializeProject() has never heard of the preferences
key`), but a live project-switch was not the thing I drove by hand this round.

**DEPARTS from Declan's own design, and Tom should know the shape of what shipped versus what he
"agreed to in principle."** Declan's design named TWO things together: a small per-table button
opening a popover (checkbox + up/down arrows, "the obvious, discoverable control") AND the
right-click shortcut as a *free extra* on top of it, explicitly because a keyboard-first user or a
first-time visitor with no reason to suspect a spreadsheet gesture needs the visible button. **Only
the shortcut shipped.** The code's own comment says as much ("There is no popover in this build").
Mechanically the shortcut is complete and well-built — this is not a claim that anything is broken —
but there is currently no on-screen affordance anywhere in the table that hints a heading can be
right-clicked at all. Someone who does not already know the Sheets/Excel gesture has no way to
discover column hide exists, and no visible way back in either, until they stumble onto a
right-click. That is a scope call for Tom, not a defect: does he want to ship the popover before
telling anyone this exists, or is the shortcut-only version fine for now with the popover as
follow-up work?

**UNVERIFIABLE FROM HERE, and worth a specific phone check rather than a general "test on
mobile": whether a long-press on a table heading opens the Hide menu on an iPhone specifically.**
A CDP-simulated long touch-and-hold on a heading in a headless mobile-emulated Chromium produced no
context menu at all, but that negative is not trustworthy either way — headless touch simulation is
a known-weak proxy for a real long-press gesture. The more concrete, checkable-by-code reason to
worry about iOS in particular: this page already has one other place that had to fight exactly this
battle — `#lpn_canvas { -webkit-touch-callout: none; }` (`css/engcalcs.css:4165`) was needed
because Safari's own long-press produces its OS text-selection callout instead of a JS `contextmenu`
event unless that CSS suppresses it. The new heading `contextmenu` listener (js/looped-network.js,
`paneWireTable`) has no matching `-webkit-touch-callout: none` on `.lpn-pane-table thead th`, and
Android Chrome (which does fire `contextmenu` on long-press by default) would not surface this gap
even if it exists. **The one-sentence check for a browser pass: on an iPhone in Safari, long-press
a table column heading — does the Hide/Show menu open, or does the phone's own copy/select-all
bubble appear instead?**

**Verdict: READY.** Both harnesses pass as delivered, both mutation- and real-browser-confirmed on
the claims that matter most (recoverability with everything hidden; copy and Ctrl+D correctness;
undo; state scoped to browser furniture, not the project). Nothing here blocks a browser pass — the
two items above are for Tom to weigh and one thing for him to check with his own thumb, not evidence
of a broken build.

Scripts used, not committed (this machine's temp paths, gone with the session): browser probes at
`/tmp/copytest.js`, `/tmp/filltest.js`/`filltest2.js`, `/tmp/touchtest.js`, `/tmp/switchtest.js`;
mutation copy at `/tmp/claude-*/scratchpad/mutcopy` — all deleted after use, the finding is what to
keep.

## feat/zoom-control (Task 682), 2026-09-23, head 2d08c5b2

**MISSED, OBSERVED by rendering: the on-map +/- chip cannot hide, at any width, on any pointer
type, because an inline style beats the media-query rule meant to hide it.** Looped-Network.php
writes `<div id="lpn_zoom_control" ... style="...display:flex;...">` (line 511) — an inline style,
which wins the cascade over any external stylesheet rule short of `!important`. The hiding rule
lives in `css/engcalcs.css` at `@media (max-width: 640px) { @media (hover: none) and
(pointer: coarse) { html:has(#lpn_canvas) #lpn_zoom_control { display: none; } } }`. I drove a
real Chromium (via `dev/browser-pass`'s own `lib/env.js`/`lib/session.js`, against a `php -S`
server over this checkout) to a 390×800 context with `hasTouch: true, isMobile: true` and read
`matchMedia()` directly: `hoverNone: true, pointerCoarse: true, maxWidth640: true` — every
condition the CSS asks for is true — yet `getComputedStyle(el).display` was still `"flex"` and
the element rendered at 28×54px, screenshotted sitting over the example gallery. This is exactly
Ida's own placement rule failing ("hidden entirely at the 640px breakpoint, because fingers
pinch," dev/ROADMAP.md Task 682) and the build agent's own claim ("hidden at the 640px breakpoint")
— both false as rendered. `dev/lpn-spike/zoom-control-harness.js` section 4 cannot catch this: it
only checks that the CSS text for the rule sits inside the right `@media` block; it never renders
the page, so it never meets the inline style that defeats it. Screenshots:
`390-en.png` (chip visible over the gallery even without touch emulation).

**CONFIRMED, OBSERVED by rendering, everything else Tom and Ida asked for:**
- Chip visible top-right at 1280 wide, English (`1280-en-topright.png`): `#lpn_zoom_control`
  `display:flex`, 28×54px, at `left:1247,top:144` in a 1280-wide viewport.
- + and − keys zoom about the view centre through the wheel's own math: pressing `+` took the
  world transform from `s=1` to `s=1.1` (a wheel notch), `-` brought it back down; both read off
  the SVG's own `transform` attribute on the world group, not asserted against `zoomAbout()`
  directly.
- The "not while typing" guard is real against a genuinely focused, visible text field
  (`#lpn_crsbox_name`, made visible and focused, `document.activeElement` confirmed): `+` did
  nothing to the scale while it had focus. (My first attempt used a hidden dialog input Chromium
  never actually focuses — that gave a false FAIL and was thrown out once I checked
  `document.activeElement`; worth remembering for the next spec that tries this shortcut.)
- The toolbar button's two-step double duty matches Tom's own words exactly: first click performs
  Zoom to fit (view's `s`/`tx` changed) and repaints the button to read "Zoom Window"
  (`aria-label`), without yet entering `zoom-window` mode (`aria-pressed` stayed `false`); second
  click sets `aria-pressed="true"` and a real pointer drag on the canvas (mousedown/move/up) then
  changed the view's scale (a box-fit, `232.05` from `69.8`, matching a magnification of the
  dragged box); after the completed drag the button read "Zoom to fit" again and `aria-pressed`
  returned to `false` — the same one-shot return-to-Select the harness's node test already
  asserted, now shown live in a real browser rather than through the exported primitives.
- The chip stays at the right edge (`left:1247` of 1280) in Arabic RTL exactly as in English — it
  does not flip to the left. (Its vertical position was ~110px lower in Arabic than English,
  109px; not investigated further — likely a taller top-left status/mode-hint stack under Arabic
  text metrics pushing nothing that matters here, but I did not trace it, so treat as a curiosity
  not a claim.)
- No overlap detected, at 1280 wide English, between the chip and any element matching
  `#lpn_legend, .lpn-legend, [id*=legend]`, `#lpn_scale, .lpn-scale, [id*=scale]`, `#lpn_rpane`, or
  an attribution control — all four came back `null` (no bounding-box intersection). This was
  checked on the default example (no legend actually showing), so it does not exercise the
  `overlayOccupants()` dodge path Tom's brief described (a labels legend parked top-right); I did
  read that code (js/looped-network.js ~36660) and it does register `#lpn_zoom_control` as an
  occupant a legend dodges under, but I did not render a project with the labels legend on to
  measure the dodge in pixels — **UNVERIFIABLE FROM HERE without a person opening a project with
  the labels legend set to top-right and confirming by eye that it sits below the chip, not
  under it.**

**UNVERIFIABLE FROM HERE (visual only):** whether the chip's own look (the 28px button size, the
divider line, the background tint against a busy map, and the little corner triangle on the
toolbar button Tom asked for) reads well is something only a person looking at the rendered page
can judge — I can confirm elements exist, are sized, and are positioned, not that they look right.

**Harness note:** `dev/lpn-spike/zoom-control-harness.js` (29 checks) passes cleanly and is honest
about what it proves — its own comment says a harness that called `zoomAbout()` directly would
prove nothing new, and it drives the real keydown/pointer listeners instead. I did not mutation-test
it (did not revert the fix and rerun), for lack of time; its own file did not exist before this
branch so there is no "does it fail on old code" question to ask — the branch that would fail it
does not exist.

---

## feat/zoom-control, second round, 2026-09-23, head c6c5b2e0 (merged master at f95f9450): NOT READY — R-181's own stated fix does not survive an ordinary click

Reviewing R-179 (glyph centring), R-180 (click-click idiom for Zoom Window) and R-181 (arm on
second consecutive press) against the build's own report and Ida's spec. The phone-hide defect
from my first pass (`Perry, 2026-09-23`, cited in this same commit's own CSS comment) is fixed:
`Looped-Network.php` no longer writes an inline `display:` on `#lpn_zoom_in`/`#lpn_zoom_out`, and
`dev/lpn-spike/zoom-control-harness.js` sections 4-6 (58 checks) all pass against the live tree.

**MISSED — R-181's own claim "any other action in between resets" is false, confirmed in real
Chromium.** Read the code first: `setMode()`'s new reset line is `if (newMode !== mode) {
zoomToolArmed = false; }` (`js/looped-network.js:24672`) — it only fires on a change of MODE.
Selecting, deselecting, or clicking any element on the map while the tool is `'select'` never calls
`setMode()` at all (`openPopup()` at `:44913` has no `setMode` call anywhere in it; the plain-click
branches under `mode === 'select'` around `:34808-34871` just open a popup or toggle a selection).
So "click a map element" — the exact sequence named in the review brief — does **not** un-arm the
button.

Measured live, with the cookie-consent banner genuinely dismissed and the click verified (via
`document.elementFromPoint`) to land on `#lpn_canvas` and not on the banner or gallery:
1. Press the Zoom to fit / Zoom Window button once → face reads "Zoom to fit" (correct, R-181).
2. Click on the open map (an ordinary deselect click, no drag, mode stays `'select'` throughout).
3. Press the same button again → face reads **"Zoom Window"** and the tool enters `zoom-window`
   mode immediately — it does **not** refit and stay on "Zoom to fit" as a genuine "first press
   after something else happened" should.

That is a script, run against the live worktree, not an argument:
```
after press 1, face reads Zoom to fit ......... ok
clicking element id: lpn_canvas
after press / unrelated map click / press 2 -- should STILL read Zoom to fit ... FAIL, got "Zoom Window"
```
In practice: a reader presses Zoom to fit once, looks at their network, selects a junction to check
its elevation (a completely ordinary thing to do, not "another tool"), then presses the same button
again meaning "fit the view again" — and gets thrown into Zoom Window instead, with no drag or
click-click ever asked for. The harness's own section 6 never catches this because its "intervening
action" is `L.setMode('select-area')` — a genuine tool change — never an ordinary click that stays
in `'select'`. The gap is exactly the shape CLAUDE.md warns about: the build checked the one
intervening action it modeled (another tool) and not the far more common one (touching the map
without leaving Select).

**CONFIRMED, in real Chromium, with the consent banner properly dismissed (my first attempt at this
same measurement was itself fooled by the banner covering the lower map and had to be redone —
recorded so the same trap isn't repeated): R-180's click-click and press-drag-release reach BYTE-
IDENTICAL views.** Two fresh sessions, same box corners: dragging (200-ish px in from each corner)
and clicking the same two corners produced the identical SVG transform,
`translate(161.325...,-9.750...) scale(107.335...)`, to full floating-point precision. Escape after
one click drops the half-open box and returns the button's face to "Zoom to fit," matching
select-area's own Escape behaviour.

**A real but smaller gap on R-180's disclosure, not its mechanism:** neither
`lpn_tool_zoom_extent_tip` nor `lpn_tool_zoom_window_tip` nor the map's own mode-hint text
(`"Mode: Zoom window. Drag a box on the map to zoom in on it."`) ever mentions that two clicks now
do the same thing — both still say only "Drag a box." Select-area's own tip
(`lpn_tool_area_tip`) says "Click on the map as instructed," which already covers a click-based
gesture. A reader who never opens this journal or the harness has no way to discover the
click-click alternative Tom explicitly asked for from the button's own words. Not a broken
mechanism — a broken advertisement of it.

**A judgment call, not a defect, worth naming for Tom:** select-area's own first press already
enters `select-area` mode (`setSelectAreaShape()` calls `setMode('select-area')` unconditionally,
`:15604`) — the face just doesn't change because the shape shown is the shape it already had. Zoom's
first press, by contrast, does not enter `zoom-window` mode at all; it only performs the fit and
sits in `'select'`. The visible result (face unchanged) is the same, matching what Tom asked for,
but the two tools reach it by different means — select-area is "already in the tool, same
disclosure," zoom is "not in the tool yet at all." This is very likely deliberate (Zoom to Fit's
first press already completes an action; Select's first press must start a drag with nowhere else
to put it) and I would not change it on my own reading, but it means "act exactly like Select area"
undersells a real difference in mechanism that a future reader touching this code should know is
intentional rather than assume is a leftover of R-181's fix.

**R-179 CONFIRMED, in real Chromium, en and ar, 1280px width, at both 100% and 125% browser zoom
(`deviceScaleFactor`)**: both `+` and `-` glyph bounding-box centres land within 0.5px of their
button's own centre in all four combinations (`+`: dx/dy ≈ 0.01/0.01px in en, 0.01/0.01px mirrored
in ar; `-`: dx ≈ 0.01px, dy ≈ 0.49px, unchanged across zoom and language) — matching the numbers the
build's own report already claimed, not just a source-level check this time.

**Phone hide, re-confirmed:** `#lpn_zoom_control` reads `display: none` via `getComputedStyle` at a
390×844 context with `hasTouch: true, isMobile: true` — the fix from my first pass holds.

**Not checked:** the labels-legend dodge around the chip with a legend actually parked top-right
(still needs a person, as I said in my first pass); the chip's own visual appearance; any language
besides en/ar for R-179; RTL mirroring of the zoom toolbar button itself (only the on-map chip was
checked for RTL in my first pass).

**Verdict: NOT READY.** R-179 and R-180 are both real and hold up under measurement. R-181 does not
do what its own comment and the build's report both claim — an ordinary click on the map between
two presses of the Zoom to fit / Zoom Window button silently arms the second press into Zoom Window,
which is the exact "acts confusing on the first change" complaint Tom filed this round to fix, just
moved one interaction later. The fix needs the reset condition to cover "anything that is not a
genuine second, consecutive press of this same button," not merely "a change of mode."
---

## 2026-09-23 — feat/convert-as (Task 696), head 263e0351

OBSERVED unless marked otherwise, checked 2026-09-23 at this SHA.

**Headless harness (`dev/lpn-spike/convert-as-harness.js`) is real and not decorated.** Ran it
against `263e0351`: all 33 checks PASS, including byte-identical original, unit conversion +
rounding on the right fields, the lat/lon wizard opening pre-answered, R-172(1)'s backdrop hold,
and Cancel discarding the copy. Sanity-checked the harness itself by running it, unmodified,
against `9a3eb379` (pre-696): it throws `ReferenceError: openConvertAsBox is not defined` before a
single assertion runs — the harness genuinely depends on the new code and is not a green light
wired to nothing.

**Drove the real thing in Chromium** (`dev/browser-pass` + a scratch driver, ad hoc, not committed
— `/tmp/.../scratchpad/convas-drive.js`): empty-tab Convert As correctly clicks the plain
`<input type=file>` (`#lpn_geo_file`) rather than the fragile File System Access picker — reliable
across browsers, matches "opens a file picker first". On Elm Street Center, chose the EPSG target:
wizard opened at "Step 1 of 2 — quick"; dragged the map 80px mid-gesture; both a model node and the
backdrop image held within 1px of their starting screen position (image jitter for depth) —
R-172(1) is fixed, measured live, not just in the stub. Finished the wizard, opened Settings: the
new "Map coordinates" row reads "degrees" on the now-lat/lon copy, confirming Task 693. Clicked the
satellite corner button: it fired a real request to Mapbox with the real token and got **403**,
which is the token's own domain restriction (127.0.0.1 is not an allowed referrer) and not a code
defect — the request is correctly formed; whether it actually paints for a visitor at hawsedc.com
needs a person there, not this environment. Confirmed `EngCalcs.pageConfig` never emits
`lpn_georef_drop`/`lpn_georef_finish` as JS-string constants (they're only inline PHP button
labels) — cost me one retry, not a defect.

**THE MISS, and it is the one to lead with.** `git diff master -- lib/lang.ec.*.php` renamed the
key `lpn_file_import_geo` to `lpn_file_convert_as` in all 26 non-English files (mechanical rename,
correct per CLAUDE.md's tool), but **left the old translated VALUE in place** — every one of the 26
still reads its own language's version of "Open an xy file on the map…", with a tip describing the
old drag-only behaviour, no coordinate/units/rounding questions, and a button that no longer
exists in this flow ("These are already lat/lon"/"Esto ya son lat/lon" per language). Verified
directly in es, fr, pt, tr, de, ru, ar, zh. This is worse than an untranslated key (which falls
back cleanly to English per `lib/base.inc.php`'s "load English first" merge) — the key is PRESENT
so the fallback never fires, and a non-English visitor reads a menu row that promises the old
paradigm and gets the new one. `lpn_` is core in all 26 languages per CLAUDE.md. None of the ~20
brand-new keys this box needs (`lpn_convas_*`, `lpn_units_mapcoords*`, `lpn_georef_answered`) exist
in any non-English file either — that part is fine, ordinary untranslated-key debt with a correct
English fallback, not a defect.

**Confirmed clean on vocabulary:** none of this branch's OWN new strings say "projection"; the
refusal Tom named ("This project is already on lat/lon") no longer gates `File, Convert as…`
(`georefStart()` at `js/looped-network.js:13706` explicitly overrides it for this path; the old
refusal survives only on `Map, Custom georeference`'s own door, `mapgeoStart()`, where a
lat/lon project genuinely has nothing to attach). The pre-existing New Project box (`lpn_new_crs`,
`lpn_new_coordsys_geo`, etc.) still says "projection" repeatedly — untouched by this branch's diff,
so not a regression here, but it is the same paradigm gap Tom's ruling covers and will read oddly
placed one menu item away from a box that no longer says it.

**Known, documented, and not re-litigated:** the "These are already lat/lon" button
(`lpn_georef_asdeg_btn`) still exists on the shared placement bar and can appear mid-Convert-As-wizard
for a small grid whose numbers happen to fall in ±180/±90 — inherited from the pre-existing georef
bar, named as a leftover in the task brief, not a new defect. Emitter coefficients and tank volume
curves are confirmed NOT touched by `convertSavedGeometry`/`convasApplyUnits` — matches the stated
gap, not silently broader or narrower than advertised.

## feat/property-venue (Task 708), head 50ce4e93, 2026-09-23

**Verdict: NOT READY.** Two ranked gaps this branch closes (link/pump/valve `status`, tank
`mixingModel`) are technically findable/replaceable but **practically undiscoverable and, for
`status`, silently WRONG in translation** — measured live in a real Chromium, not inferred.

**OBSERVED, measured live in Chromium, Spanish edition, Net3 example.** Find > Pipe > Status >
"equal to" > typed **"cerrado"** (the Spanish word for closed, and the word a Spanish reader would
naturally type, since every other Find value on this page is typed in the reader's own language or
units) returned **"No hubo coincidencias"** — no matches, which reads as "nothing is closed" and is
false; the network has a closed pipe. Typing the **English** word **"closed"** (undocumented
anywhere in the Spanish interface) found it, and the result row printed literally **"330  closed"**
in the middle of an otherwise fully Spanish page. This is a false negative in the reader's own
language, not just an awkward English residue — the worse of the two failure modes Tom has hit
before (R-054, R-027 were both "the code did something other than what was reported," here it is
"the search silently answers wrong instead of finding what is actually there").

**OBSERVED, same session: the mixing-model gap is worse, in every language including English.**
The tank popup's own Mixing model dropdown shows "Complete mixing" / "Two-compartment mixing" /
"FIFO plug flow" / "LIFO plug flow" (`lpn_mixing_mixed` etc., translated already, e.g. "Mezcla
completa" in Spanish) and never shows the words MIXED/2COMP/FIFO/LIFO anywhere in the UI. Find's
new `mixingModel` property requires typing exactly those four bare EPANET tokens — words that
appear nowhere on screen in any language. No English speaker, let alone a Spanish one, would guess
to type "MIXED" for a field the page itself calls "Complete mixing." Confirmed by reading
`js/looped-network.js:19997-20000` (the popup's translated dropdown) against the new `choices:
['MIXED','2COMP','FIFO','LIFO']` in `pushSpecList()` and `renderFindControls()`'s plain-text value
box (no dropdown, no placeholder, no tip naming the valid words) — then not run live a second time,
since the code path is identical to `status`'s and the live status failure already demonstrates the
mechanism.

**Root cause, read in the source:** `property_venue_check.php`'s own new exemption comment says the
`status` name was chosen to match `linkStatusOf()`'s and the Labels panel's *existing* RESULT
field (post-solve reading, e.g. "closed due to check valve") rather than the Table's own checkbox
word for the INPUT, "Shut" (`lpn_field_closed`). That was a deliberate choice, but it is also
exactly the mismatch the review brief asked me to check for ("does Find's label match the table
column heading's own word for the property?") — it does not: the Table calls it Shut, Find calls it
Status, and "Status" was already spoken for elsewhere on the same page as a different, RESULT-typed
concept. Every other choice-like field on this page (the mixing model dropdown, the status
checkbox's own derived word) shows a human, translated phrase to the reader while storing the
EPANET token underneath; `status` and `mixingModel` are the only two places New in this branch
where the raw internal token is what the reader must type and see. `findFmt()` (line 16729), the
function that prints a matched value in a result row, was written for numbers (`typeof v !==
'number'` falls through to `String(v)`) and was never taught about `choices`, which is why the
untranslated token leaks into the results list too.

**CONFIRMED, by mutation-testing the branch's own harnesses against master's `js/looped-network.js`
copied into a scratch checkout** (`property-venue-find-harness.js`: 27 assertions FAIL on the old
code and ALL PASS on the branch; `replace-harness.js`: the two "offers the pipe/junction inputs"
assertions correctly regress on the old code, everything else was already green) **— these are real
tests, not decoration.**

**CONFIRMED live in Chromium: the "Apply these new-asset values to every existing asset" guard
works.** Opened Net3, turned on the Length, Shut(map calls it "Status") and Diameter map labels,
set a New-asset Diameter default, pressed the button. The confirm dialog named only "Elevation,
Base demand, Diameter" — Length and Status were correctly excluded from the push (the fix's own
second gate on `settings.defaults.hasOwnProperty`) — and no pipe row read `undefined` or `NaN`
afterward. **No headless harness in the branch covers this guard at all** (searched every
`dev/lpn-spike/*.js` for `pushSpecList`/`settings.defaults[` callers that reach the "New assets"
button's click handler — none do); this real-browser probe is the only thing that exercised it.

**CONFIRMED via the mutation-tested harness (not independently re-driven in a browser): a pipe's
status replaced inside a scenario is an override, Base is untouched; pipe length is replaceable
under both `us` and `si` with the typed number stored unconverted, and `lenAuto` is cleared so a
later geometry pass cannot silently re-derive it (the *flag* is asserted; an actual node-drag
afterward was not driven live — low risk, since the geometry pass that reads `lenAuto` is existing,
unmodified code, but say so rather than claim it as measured).**

**NOT CHECKED / UNVERIFIABLE FROM HERE:** whether Tom finds "Status" reusing the map-legend's
existing RESULT-status wording confusing in practice — that is a judgment call for him at a
browser, not something a script can rule on; I can only report that the two concepts now share one
English word on one page. Also not independently re-driven live: tank min/max level round-tripping
under both US and SI through the Replace UI (the harness tests only the default unit set for these
four tank fields, unlike length which explicitly tests both — the code shape is identical to
length's, so this is inherited confidence rather than a fresh measurement).

**Ranked for Tom:**
1. **MISSED** — Find's `status`/`mixingModel` values must be typed as bare, untranslated EPANET
   tokens nowhere shown on screen; in Spanish this makes a real closed pipe unfindable by the
   natural word, and in every language mixing model has no discoverable spelling at all.
2. CONFIRMED — the New-asset push guard prevents `undefined` on Length/Status; verified live.
3. CONFIRMED — status/length/emitter/tank/pump Find and Replace rows work as specced, mutation-
   tested.
4. UNVERIFIABLE FROM HERE — whether Tom is comfortable with "Status" (Find) naming the same word
   as the pre-existing map-legend RESULT field of the same name.
## feat/label-limit (e1a19100), reviewed 2026-09-23

Ask (2026-09-23, quoted): *"I noticed that we have a tip saying that 0 is never for Customer
labels. Should we do the same for all labels and use that to replace the 'Thematic map, no
labels' setting?"* then *"Sorry 'never show' is what I meant."*

**MISSED — OBSERVED, measured in a real Chromium against the live page, not just the unit
harness.** Typing 0 into "Show labels when zoomed to this map width or less" correctly hides node
and link labels (confirmed: `#lpn_canvas` gains `lpn-labels-hidden`, holds it across zoom in and
out, and clears on blanking the field) — but **the on-map labels legend (the small corner box
listing which fields are lettered) does not hide with them.** Probe: opened Net3-Novato-CA-World
and Net1, both starting with a label field ticked (`legendDisplay: ""`, i.e., visible), typed 0,
and `#lpn_labels_legend`'s `style.display` stayed `""` through zoom in and zoom out — never
`'none'`. Root cause, read in `js/looped-network.js`: the retired "Thematic map" checkbox handler
called both `refreshValueColors()` **and** `renderLabelsLegend()`; its replacement,
`setLabelMaxWidth()` (~line 37773), calls only `labelThresholdChanged()` and `saveToStorage()` —
`renderLabelsLegend()` is never in that chain. The unit harness
(`dev/lpn-spike/label-limit-zero-harness.js`) still shows "0: the labels legend hides with the
labels" passing only because the harness calls `L.renderLabelsLegend()` itself as an explicit step
right after setting the value — it never drives the real input's `change` handler, so it could not
have caught this. **Practical effect Tom will see:** zoom out, type 0 for colour-only, and a
floating box naming lettered fields (e.g. "Node labels: ID, Head...") keeps sitting in the corner
of a map with no letters to match, until an unrelated redraw (a solve, reopening the panel) happens
to call `renderLabelsLegend()` for some other reason. This is exactly the leak shape CLAUDE.md
names — a control retired in favour of another control's side door, and one of the two things the
old control did was not carried over.

**MISSED — OBSERVED, a real spec throws.** `dev/browser-pass/specs/visibility.js` (§16, "The
Settings box") was not updated for this branch and still drives the retired "Thematic map"
checkbox by name: it asserts a checkbox exists under Node/link, ticks it, and reads
`lpn-labels-hidden`. Ran it for real (`node run.js visibility`, real Chromium): it throws
(`Cannot read properties of null (reading 'click')`) the moment it tries to click a checkbox that
`#lpn_set_colors_nodelink` no longer contains, which **kills the whole visibility section — 0/1
sections completed** — so every other, unrelated check later in that same file (the labels-legend
index check, the labeling-threshold checks that already existed, and more) silently stopped
running too. This branch's own last commit is titled "Fix check_all failures: stray pageConfig
line, browser-pass spec, cites" and did fix one other browser-pass spec (`nodehit.js`'s
`applyTomSetup`, which used the checkbox for an unrelated purpose) — so the author was in this
exact file class and still missed `visibility.js`. `dev/browser-pass` is outside `check_all.sh`,
so nothing caught this before push. **Confirmed the harness itself is trustworthy where it does
run**: mutation-tested `label-limit-zero-harness.js` by swapping in the pre-branch
`js/looped-network.js` — 8 of 26 checks genuinely fail on the old code, restored after.

**CONFIRMED.** Typing 0 hides node and link labels at every zoom tried (10, 1000, 1e6, 1e9 px
canvas widths in the unit harness; real zoom in/out in the browser). Clearing the field restores
them. A hand-built project with `colorThematic: true` migrates to `labelMaxWidth: 0` on open, the
old key is deleted, and 0 wins even when a positive `labelMaxWidth` was also saved (all three
asserted in the harness and consistent with what a reader who left the map in thematic mode last
saw). A genuine positive threshold still behaves exactly as before (a real width, exceeded, still
hides a Text object whose own "Show at all zoom levels" is off) — this is not touched by the 0
case, which is the one thing Tom's "never show" wording did not ask for. Grepped the whole tree,
`~/webdev/librewaternet.org` and `~/webdev/not-epanet.org` for stray live references to "Thematic
map" — none found outside historical code comments (which CLAUDE.md's own rule is fine with) and
one stale mention in `dev/lpn-tip-copy-review.md` (a dev doc, not visitor-facing, naming a key that
no longer exists — worth a note to whoever next edits that file, not a blocker). The customer row's
tip and this row's tip read as a matched pair side by side (both say "measured across the window",
both spell out 0 in the same shape) — no wording objection.

**UNVERIFIABLE FROM HERE.** Whether a Text object placed with "Show at all zoom levels" *unticked*
visually reads as expected at 0 (it stays drawn, per the harness and the code path
`labelsPastThreshold()`/`labelsFullyHidden()` splitting) — I did not place a Text object through the
real UI to see it on screen at 0; the logic is exercised by the harness only. Whether the labels
legend gap above is the only thing besides the labels that fails to refresh live (I checked this
one path; did not exhaustively check the colour legend or the print layout under the same 0 setting
in a real browser).

**Verdict: NOT READY.** Two real, measured leaks: the labels legend does not hide live when 0 is
typed (only on the next unrelated redraw), and a browser-pass spec now throws and silently drops
an entire section of unrelated coverage. Both are small, mechanical fixes — call `renderLabelsLegend()`
from `setLabelMaxWidth()`, and update or retire the Thematic-map block in `visibility.js` — but
neither is fixed yet, and the second means nobody would have been told about the first by any
existing check.

## 2026-09-23 -- feat/property-venue at 1066860e, R-195/R-197/R-198: CONFIRMED in a real browser; one MISSED gap on translation

OBSERVED, checked 2026-09-23. Mutation-confirmed `dev/lpn-spike/property-venue-find-harness.js`
section 7 is real: copied it unmodified into a worktree built from the pre-fix commit (`de2ef299`)
and 7 of its assertions FAIL there (value-clearing both directions, the filter row, the property
push); all 39 pass at branch head. Then drove the real feature through real Chromium
(`dev/browser-pass/lib/session.js`/`env.js`, `php -S` + sentinel, `flock /tmp/engcalcs-browser.lock`)
with a REAL pipe (two junctions + a pipe drawn through the toolbar, not just `makeEdit()`'s bare
junction, which was not enough to make Replace's specs list non-empty and hid a whole class of this
round's fix at first).

**CONFIRMED, R-195(1) and (2), on a real pipe, real DOM:** switching Find's Property away from Shut
(status) leaves the Value free-entry box empty (`""`, not the leftover "closed"); switching TO Shut
always redraws a `<select>` with exactly `open`/`closed`, regardless of what the box held before --
read straight off `select.options`/`select.value`, not the stub's state.

**CONFIRMED, R-197(2), the one-row layout, both 1280px and 390px:** the Find button, "Filter in
Table" button and the table `<select>` share one `.lpn-find-filter` row, all three at the same `y`
(`Math.abs(...) < 5`), and at 390px the row does not wrap (`rowWraps: false`) and the whole popup
stays inside the viewport (`x:4, w:382` inside `vw:390`). Screenshots:
`/tmp/claude-1000/.../find-390.png` (English) confirm this visually -- one tidy row reading
`[Find] [Filter in Table] Table [Junctions v]`.

**CONFIRMED, R-197(1), the selector follows What to search:** changing Find's scope select (Pipes
-> Junctions) changed the filter-row table select from `pipes` to `junctions` with no user action on
that select itself.

**CONFIRMED, R-198, the property push, including the case that actually tests something:** with
Replace's own Property manually set to a THIRD value (`roughness`, deliberately different from
Find's `length`, to rule out the trivial case where they already matched), changing Find's Property
to `diameter` pushed Replace's Property to `diameter` too -- overriding the manual choice, which is
exactly what "audacious" means and what Tom asked for.

**CONFIRMED, Replace still works end-to-end, real apply, both kinds of property:** length (numeric)
written to 999 and re-found by a fresh query; status (choice) written to `closed` via its own New-
value `<select>` and re-found the same way. Neither regressed.

**MISSED, and it is the exact thing R-197 was about:** the English wording DID shorten (`Table to
filter` -> `Table`, `Filter in current table` -> `Filter in Table`), but nothing in this round
touched the 26 other languages, and the repo's own `detect_english_drift.php` already flags it --
`lpn_find_filter_table` as a **ROLE CHANGE** (3 words -> 1) and `lpn_find_filter_btn` as changed too.
Measured directly: Arabic still reads `الجدول المراد تصفيته` ("the table that is to be filtered"),
the old, verbose, literal translation of the old English -- not a short "Table". Spanish the same
(`Tabla para filtrar`). Screenshot: `/tmp/claude-1000/.../find-ar.png`. **A reader in any language but
English still sees the confusing long label Tom complained about**, because this branch's whole
premise is "chosen from a list in the reader's language, in every venue" and the R-197 fix has not
reached any venue but English yet. This is not a build defect in the mechanism -- it is a translation
debt this round created and did not flag or queue (`dev/new-english-keys.md` has no entry for either
key), worth Tom knowing before he calls R-197 closed.

**Judgment call, not a defect, Tom asked for directly:** whether the table selector still needs a
visible "Table" label now that it is one word beside the button. Measured: at 390px it costs about
75px of horizontal room in a 382px-wide row that already has two buttons in it (see screenshot) --
tight but not overflowing. Not resolved here; his call.

**Lesson for future rounds:** `Session.makeEdit()` places one bare junction, which is enough for
Find's own query controls but NOT for `replaceSpecs()` -- which needs a real candidate in the
group (`findCandidates()`), so a scope of `pipe` returns zero specs and the whole Replace section
silently does not build. A round-2 probe here first "confirmed" R-198 with `beforeVal: null` because
of exactly this -- draw a real pipe (two junctions + connect), not just `makeEdit()`, before testing
anything in Replace.

**Not checked:** the choice-property Find/Replace mixingModel round trip specifically through the
one-row filter layout (covered by the harness, not re-driven in the real browser this round); RTL
mirroring of the row's internal button/select order (Arabic screenshot shows the row present and on
screen, but button/select left-right order inside it was not separately asserted); a phone viewport
narrower than 390px; whether `detect_english_drift.php`'s flag on these two keys is itself something
`check_all.sh` fails on (not traced).

---
## 2026-09-23, feat/convert-as (commits 6b4707ac, ab6ad007), R-185/R-187

**OBSERVED, the headline finding, measured not argued:** the new Label-suffix column is wired so
that EVERY "Convert as", including one where the user never opens or edits the Label column at all,
now silently writes non-empty suffixes into the new copy's `labelSettings.suffix` -- `link.diameter`,
`node.head`, `node.demand`, `customer.demand` -- because the four boxes are pre-filled by default and
`convasAnswers()` reads whatever is in them, touched or not. Measured directly with the node harness
(`dev/lpn-spike/lpn-dom-stub.js` + the page's own functions): opened the box, read `convasAnswers()`
without typing anything, ran `runConvertAs(a)`, and the brand-new copy came out with
`{"node":{"head":" fth2o","demand":" gpm"},"link":{"diameter":" in"},"customer":{"demand":" gpm"}}`
where the original project had `{}` everywhere. This is the R-027 shape exactly -- a change scoped
to "entry of a label suffix" (opt-in, per Tom's own words: "we allow ... entry of") leaking into a
default-on behaviour for a feature (coordinate/unit conversion) that never touched map labels before.
The shipped harness (`dev/lpn-spike/convert-as-harness.js` section 7) never tests this path -- it only
asserts what happens when the user DOES type a custom suffix, never what happens when they don't.

**OBSERVED, confirmed a genuine gap, not paranoia:** the Depth ("Water depth") Label box is visually
and behaviourally identical to the three working boxes, with no tip or disabled state marking it as
inert, and it truly has nowhere to go: `level` does not appear in `nodeFieldDefs()`
(js/looped-network.js ~36466), so there is no "Water depth" row anywhere in Settings > Labels for a
suffix to attach to, even in principle -- the destination does not exist yet, not just the wiring.
The PHP's own comment admits this. A person who types into it and expects a labeled tank depth on the
map will get nothing, silently.

**CONFIRMED via harness (mutation-tested: fails on the pre-ab6ad007 code, passes after) and a live
Chromium run on the Elm Street Center example at :8104:** the "Current:" wording (not "This
project:") is plain text, not muted (`lpn-dim` class absent, confirmed by computed style too); the
two-column split exists; the Label boxes pre-fill from the chosen unit and re-paint on an SI/US
preset click until a row is typed into (`convasSuffixDirty`); after Convert, the new copy's own map
labels show the typed suffix on a real element (`8 MMX` on a pipe diameter label, `Qb=190.00 FFX` on
a junction) with no doubling of a pre-existing unit -- default suffixes were all `''` before this
shipped, confirmed by reading `labelDefaultSuffix()`.

**Lesson for next time:** when a build agent's own harness only tests the "user typed something"
branch of a pre-filled optional field, always hand-test the "user changed nothing" branch too --
that is exactly where a default silently becomes mandatory. Also: `git show <sha>^:path` plus running
the NEW harness against the OLD file is a cheap, fast way to confirm a harness is not decoration
before trusting any of its other PASS lines.

**Not checked:** the Label-suffix write surviving through the georeferencing wizard steps (EPSG /
unnamed conversion + a typed custom suffix, all the way through "Keep this placement") -- the shipped
harness only exercises the suffix write on a `kind: 'none'` (not-georeferenced) conversion; a phone
viewport narrower than 390px; whether a second "Convert as" run on an already-converted copy compounds
the suffix (e.g. doubles " in in"); print/PDF export of a converted copy's labels.

---

## 2026-09-23 — R-184, MISSED and reproduced live: the stub harness tests an empty document

OBSERVED, `feat/zoom-control` at `1373951a` (worktree head), checked 2026-09-23. Driven in real
Chromium against the branch's own preview server (port 8103), through
`dev/browser-pass/lib/env.js`/`session.js`, real `page.mouse` events, on the shipped Net1 example.

The build agent could not reproduce R-184 in `dev/lpn-spike/zoom-control-harness.js` section 7 and
guessed Tom must have tested an older build. **That guess was wrong, and the harness told them
so falsely.** `zoom-control-harness.js` opens with `doc.nodes.length = 0; doc.links.length = 0;` --
it drives the real button/mode state machine but over an EMPTY document. `zoomExtent()`'s own
comment says it "measures RENDERED label text" and seeds its first fit pass from `state.s`, the
CURRENT scale, before laying anything out (`js/looped-network.js:10791`,
`items = fitItems(state.s, true);`). An empty document has no labels to mismeasure, so the harness's
section 7 passes 10/10 regardless of what the real bug does.

**Reproduced twice, by two unrelated routes, both landing on the same measurement:** the quality of
`Zoom to fit`'s result degrades as a smooth function of the scale it is invoked FROM, becoming a
fully blank canvas well before any cap is hit:

| zoom-in clicks before pressing Zoom to fit | scale invoked from | visible symbols after Zoom to fit (of 66) |
|---|---|---|
| 10 | 18.5 | 66 (fine) |
| 20 | 47.9 | 66 (fine) |
| 25 | 77.2 | 58 |
| 28 | 102.8 | 46 |
| 30 | 124.3 | 38 |
| 35 | 200.2 | 5 |
| 40 | 322.5 | 0 -- blank, and STAYS blank after the fit |

The SAME blank-canvas result was reached Tom's own way -- two map clicks close enough together to
draw a near-degenerate Zoom Window box, which `applyView()` clamps to `maxScale()`
(`MAX_SCALE_GRID = 500`, `js/looped-network.js:12269`) -- and the very next press of the toolbar
button, exactly as Tom described, entered Zoom Window instead of fitting (screenshot taken;
`sample` rect after the "fit" press sat at screen y=2411 against a ~1090px-tall canvas, fully off
window). **No Zoom Window tool involvement is needed at all** -- reaching the same scale by the
plain `+` zoom-in button breaks the fit identically, which places the defect in `zoomExtent()`'s own
scale-seeded label layout, not in the Zoom Window feature the branch was reviewed for.

**Lesson for next time, sharper than the R-054/R-059 shape this seat already tracks:** a stub that
drives real control-flow wiring over a document with nothing IN it can pass every assertion about
sequencing while missing a defect that only exists in the content-dependent code the sequencing
calls into. "The harness drives the real listeners" is not the same claim as "the harness drives the
real computation" -- check what the fixture document HOLDS before trusting a green run that a build
agent used to override its own tester's browser report.

**Not checked:** the exact mechanism inside `fitItems()`/`fitScaleFor()`/`fitWindow()` that turns a
high seed scale into a wrong translate (a scale that is `> minScale()` so the existing "fall back to
modelFit" guard never fires); whether the same degradation occurs on a project with fewer/no
labels; the geographic case at an equivalently EXTREME fraction of its own (far larger) scale
ceiling, which this session's Net3-lat/lon probes did not reach.

## 2026-09-23 -- feat/label-limit at d4753f87, R-199: NOT READY, one promise the code cannot keep

Worktree `/home/haws/webdev/worktrees/feat-label-limit/engcalcs`, preview :8108. Ran the build
agent's own `dev/lpn-spike/label-limit-parity-harness.js` (32/32) and mutation-tested it by copying
it unmodified onto the pre-fix commit `c949316e` -- it crashes there (`setboxWordsMatch is not
defined`), so it is not decoration. Then drove the real feature in headless Chromium against the
live preview for everything a unit harness cannot see: screenshots of both rows, DOM measurement,
real keyboard input, the AND-word filter, 390px, `?lang=ar`.

**MISSED, the headline: the Customer row's new wording promises a state its own code has never
supported, and nothing in this round drove a real blank box through it.** The commit's new tip
sentence reads *"Leave the box blank to draw them at every zoom"* and the new placeholder is
"Always show," both read the same way the all-labels row's blank box already is. Typed it myself,
for real: clicked the customer box, selected all, pressed Backspace, pressed Tab to leave the
field -- and it snapped straight back to "1000." The row's own `change` handler (untouched by this
commit) refuses any non-numeric entry and reverts to the old number, by its own comment's own
admission ("A REFUSED ENTRY PUTS THE OLD NUMBER BACK RATHER THAN STANDING"). Grepped every write
site to `labelSettings.customerMaxWidth` in the file: default 1000, a captured view width, or this
refusal -- none of them, anywhere, ever sets it to null or blank. So "Always show" is currently
unreachable through the interface for this one row, and the sentence that tells a reader how to
reach it is false. This is new wording describing old, unmodified, incompatible behaviour -- the
R-054/R-027 shape this seat exists to catch. The shipped harness's own item for (e) only ever
blanks the ALL-LABELS box; it never drives the customer box's own blank state, so it could not
have caught this.

**MISSED, minor and visual: the two boxes render at very different widths.** Measured directly:
the all-labels number box is 112px, the customer number box 41.6px -- pre-existing CSS constants
(`7em` vs. `LPN_LABEL_AFFIX_W` = `2.6rem`) this commit left alone while matching everything else
about the two rows. In the narrow box "Always show" reads cramped against the edge.

**CONFIRMED, all measured live rather than read:** (a) identical placeholder "Always show" in
English and Arabic both (neither language has the key translated, so both rely on the JS fallback,
which was itself stale -- "Always show labels" -- until this same round's own follow-up commit
`d4753f87` fixed it, verified live in `ar` after); (b) identical row name; (c) the misleading last
sentence is gone from the all-labels tip, the customer tip carries the parallel sentence plus his
qualifier verbatim; (d) both carry the "?" glyph and put "ft" before the button, read straight off
the live DOM; (f) zoom/show/label present in both rows' own text; (e) typing a small all-labels
width (5 ft) sets `lpn-labels-hidden` on the canvas and `customerLabelsAttempted()` checks that
flag before its own (much wider) limit -- confirmed in the harness (mutation-killed) and live, with
the customer limit set to 999999; (g) "zoom label" and "label zoom" both find exactly the two
zoom-limit rows regardless of order, "show customer" narrows to the customer row alone, unrelated
existing rows ("friction", "opacity") stayed findable, clearing restored all 65 rows. The two rows
ARE genuinely tellable apart -- not just by wording -- confirmed by walking the live DOM: Customer
sits under Symbology > Customer, the all-labels row sits under Map and page > Appearance.

**Lesson for the standing list:** a tip or placeholder that asserts "leave it blank" is a claim
about the CHANGE HANDLER, not about the label -- when a round changes only the wording of a control
built earlier for a different purpose, drive the exact action the new wording describes through a
real keystroke, not a scripted `.fill('')` that may not exercise the same code path as a user
tabbing out of the field. The all-labels row's harness assertion for blank called the setter
directly; the row that actually needed checking was the one whose wording changed without its
mechanism following.

**Verdict: NOT READY.** Six of seven lettered items hold up under live re-measurement. The "leave
it blank" clause on the customer tip is the one piece written but never wired -- either the box
needs to accept a blank entry the way the all-labels box does, or that clause needs to come back
out before he sees it.

## Task 647 — off-screen network overlay (feat/offscreen-notice, 3dcd3e8d + c5abf2c4)

OBSERVED (real Chrome, `dev/browser-pass/lib/env.js` + `session.js`, Net1 grid example, 390px+
`?lang=ar`, 26 assertions, all passing): a real mouse drag that pans the whole network off screen
shows the overlay only AFTER `pointerup` release, never mid-drag or on an intermediate
`pointermove`; a real wheel-zoom onto empty ground keeps it shown through the debounced settle; a
real wheel-zoom OUT until the network is a tiny dot does NOT show it (matches Ida's "no sliver
threshold" spec); the overlay's own "Zoom to fit" button clears it after the same 120ms settle a
wheel spin uses; the empty project never shows it, dragged or wheel-zoomed; the overlay box does
not cover `lpn_mode_hint`, `lpn_map_notice`, or `lpn_map_footer` at any point I measured; a click
just outside the centred box (near the canvas edge) reaches a real toolbar button
(`lpn_msglog_btn`), not the overlay, confirming the `pointer-events:none` wrapper / `auto` inner
box split works as designed; the box stays inside a 390px viewport in `ar`.

**The one thing I set out to disprove and could not, after two attempts.** My first hypothesis was
a Task-647-shaped scope leak: `updateOffscreenNotice()` is called from exactly two places
(pan-release, and `scheduleReshed()`'s debounced settle) and NOT from any tab-switch path, so I
suspected switching to a different project tab and back would leave stale overlay state (the R-027
shape: a change that works for the direct gesture but not for a path nobody wired). First attempt
using File > New project as the second tab produced a false positive — the overlay correctly did
NOT reappear on switching back, but only because `newProject()`/`importProject()` (unlike
`openProject()`) never call `rememberCurrentView()`, so the outgoing tab's camera is discarded and
`restoreViewOrFit()` falls through to an automatic `zoomExtent(true)` that puts the network back in
view — a real, pre-existing, unrelated behaviour (worth a line on the roadmap on its own: panning
one tab and switching to File>New project loses that pan permanently) that happened to mask the
question I was asking. Rebuilt the test with two tabs BOTH opened via the gallery and each switched
to at least once (so both go through `openProject()`'s `rememberCurrentView()`), then panned tab 1
off screen, switched to tab 2 (correctly hidden, ground-truth confirmed in view), switched back to
tab 1 with no new gesture on it — **the overlay correctly reappeared, matching a direct DOM
ground-truth check of whether any node's bounding box intersects the canvas.** `restoreViewOrFit()`
→ `applyView()` → `onZoomChanged()` (when the incoming scale differs from `lastLayoutScale`) →
`scheduleReshed()` → `updateOffscreenNotice()` covers the tab-switch case after all, because a tab
switch is itself a scale change in the ordinary case. Recorded so nobody re-litigates the leak
hypothesis without re-testing it the same way — and so a future reader doesn't stop at the first
(New-project) attempt and file a false defect.

**UNVERIFIABLE FROM HERE, precisely:** (1) I could not mechanically reproduce "pan back by hand
until exactly one node shows" with pixel precision — a real mouse drag in fixed large steps either
overshoots the whole network back into view or undershoots it entirely; Ida's own harness (§4 of
`dev/lpn-spike/offscreen-notice-harness.js`) already covers the equivalent case at the unit level
(a node placed with a 4-world-unit margin inside the window edge, no overlay), so the RULE is
verified, but Tom's own hand on a real trackpad should confirm the transition reads right, not
jumpy. (2) Whether pressing the overlay's "Zoom to fit" from a genuinely extreme zoom scale
reproduces the separately-tracked `fix/zoom-fit-high-scale` blank-screen bug — I drove 60 wheel
notches of zoom-in and the button still recovered the network cleanly (screenshot confirms), so I
could not trigger the known defect at the depth I reached; a person should check at whatever zoom
depth that other branch's own repro uses, and if the screen does go blank, attribute it to that
branch, not this one, per the task brief.

**Note for the record, not a Task 647 finding:** Tom's checklist item "keyboard +/- zoom and the
toolbar zoom buttons — evaluated too?" does not apply to this page as built: there is no keyboard
+/- zoom shortcut anywhere in `js/looped-network.js` (confirmed by grep for every plausible key
name) and no separate toolbar Zoom-in/Zoom-out button — only wheel/pinch (`zoomAbout` →
`onZoomChanged` → `scheduleReshed`) and the single "Zoom to fit" toolbar button (`zoomExtent` →
same chain via `apply()`'s own `onZoomChanged()` call). Both of those ARE covered and both were
exercised live above.

**Verdict: CONFIRMED.** Every behaviour in Ida's design brief and Tom's checklist that could be
driven from here was measured live and held. Two items above are explicitly out of my reach and
named for whoever does the browser pass.

## 2026-09-23 -- feat/table-editing at 1740e3fa, R-191/R-192/R-193: CONFIRMED, plus a genuine
defect found while running Tom's own checklist item, unrelated to what shipped

OBSERVED, checked 2026-09-23, worktree `/home/haws/webdev/worktrees/feat-table-editing/engcalcs`,
real headless Chromium via `dev/browser-pass`'s own server + playwright-core
(`flock /tmp/engcalcs-browser.lock`), real mouse clicks/modifiers and real `keyboard.press()`
throughout -- not synthetic `dispatchEvent`, after a first pass with dispatched events gave a false
negative on "plain click still sorts" that a real Playwright click then contradicted (see below).

**R-191 CONFIRMED, all of it, driven with real modifier-clicks and right-clicks on Net1's Pipes
table.** Ctrl+click on two headings (Tag, Shut) selected both (`lpn-pane-head-sel` class) without
sorting either (`aria-sort` stayed null on both). Right-click on a selected heading offered
exactly "Hide these columns"; clicking it removed precisely those two columns and no others.
Right-click on a remaining heading then offered "Show Tag" and "Show Shut" -- exactly two rows,
one per hidden column -- and clicking each restored the original 19-column layout.

**R-192 CONFIRMED with real keyboard, including the one measurement Tom's checklist named
specifically: `event.defaultPrevented`.** Selected a two-row range on the From column (real click
+ shift-click) and pressed real Ctrl+D: a document-level listener recorded
`defaultPrevented === true` on that keydown (so the browser's own Bookmark-editing shortcut is
genuinely suppressed), and the notice line read "Nothing in this selection can be filled down."
On a fillable column (Diameter), the same real Ctrl+D copied row 0's value into rows 1 and 2, and
one real Ctrl+Z restored the original three values exactly. The right-click menu's accelerators
read "Copy Ctrl+C" and "Fill down Ctrl+D" beside their rows. Help > Notes gained a "Table keyboard
shortcuts" entry whose full text matches what shipped in `lib/lang.ec.en.php` exactly, word for
word, read out of the live rendered dialog.

**R-193 CONFIRMED by absence and by design.** No `.lpn-pane-cur::after` dot exists in the shipped
CSS; the accelerator/menu route (Ctrl+D, right-click Fill down) is what remains, matching Tom's
"if it were gone... that would be nice."

**Mac wording, UNVERIFIABLE FROM HERE in the sense that matters, but measured as far as this
instrument goes:** there is no Mac-specific branch anywhere in `js/looped-network.js` (grepped for
`isMac`, `navigator.platform`, `Cmd+`, `⌘` -- none). Loaded the page under a real Mac Safari-style
user agent and confirmed live: the context menu still reads "Ctrl+D"/"Ctrl+C", never "Cmd", and
the Notes dialog text is identical regardless of UA (it is server-rendered, UA-blind by
construction). Functionally Ctrl+D still works on a Mac because the handler already checks
`ctrlKey || metaKey`, so Cmd+D on a real Mac would also work -- but the ON-SCREEN LABEL will say
"Ctrl+D" on a Mac too, everywhere this branch put an accelerator. Not a regression (nothing before
this branch had Mac-aware wording either) but worth naming since Tom's own checklist asked
specifically what a Mac UA shows.

**A genuine, independently-reproduced defect found while driving Tom's own instruction to check
"that plain click still sorts": three specific columns never sort by a plain click, on a totally
unrelated, pre-existing code path this branch did not touch.** `paneColTag()`, `paneColActive()`
("Part of this network") and `paneColClosed()` ("Shut") are shared column-builder functions used
on Pipes/Pumps/Valves/Junctions. Clicking any of their headings -- verified across five separate
sessions, three separate columns, with waits from 300ms to 5000ms, as both the first click of the
session and a repeated click -- never sets `aria-sort`, never appends the sort arrow, and never
changes the sorted row order; `ID` stays at its untouched default ("ascending") throughout. This
is NOT a false negative from a bad selector: a real Playwright click was confirmed to reach both
the app's own click listener and a tooltip-dismiss listener on the same button (instrumented via a
wrapped `addEventListener`), and the row order over a Tag column loaded with real, differing typed
values (`zzz`/`mmm`/`aaa`) also never reordered -- except that ONE time, sorting on Tag DID
succeed, immediately after an unrelated successful sort on a different column (`From`) or after a
real cell edit had triggered a table rebuild. **The bug is not "these columns can never sort" but
"these columns never sort as the operative click; sorting on them only works as a click that
happens to follow another render."** I did not find the exact internal cause (no Mac dev-tools
`getEventListeners` reachable from playwright-core, and I could not attribute it to a thrown/caught
exception -- no console error, no page error, in either state) and I did not chase it further
because the change that could explain it is not on this branch: `git diff master...HEAD` touches
only the click handler's OUTER wrapper (the new modifier check), never `sortPaneTable()`,
`paneTableSorted()`, or the three column-builder functions themselves, and the wrapper's added
branch is a no-op on an unmodified, first-ever click (`paneHeadSel(spec).length` is `0`, so the
`paneHeadSelClear()` call is skipped and `sortPaneTable(spec, c.key)` runs exactly as it always
did). **This reads as pre-existing, not introduced here** -- but Tom's own checklist for this round
explicitly asked to verify "plain click still sorts," and on three of nineteen Pipes columns it
does not, so it is reported here rather than assumed out of scope. Whoever picks this up next
should start from `paneColTag`/`paneColActive`/`paneColClosed` (`js/looped-network.js` ~19650,
~19800, ~19922) and `sortPaneTable`/`paneTableSorted` (~21361, ~20871), and try reproducing with a
DevTools breakpoint rather than a scripted probe, since this one resisted every instrumentation a
headless script could reach.

**Also confirmed, briefly:** the ID heading offers no context menu at all when right-clicked alone
(no "Hide" -- matches the code's own "ID's own heading with nothing hidden: no menu" comment);
Escape closes an open context menu; a hidden column stays hidden under `emulateMedia('print')`
(header count 19 vs. 20, Tag correctly absent) though the table's own print-mode width/border
numbers read 0 under plain `emulateMedia` with no Print-menu trigger, so that half is
UNVERIFIABLE FROM HERE -- someone needs to open the real Print dialog on this table, the same
caveat a prior entry on `feat/tables-spreadsheet` already recorded for print; at 390px and
`?lang=ar` the table renders RTL, hide/show works identically, and the new English-only strings
(`lpn_pane_hide_col` etc.) fall back to their English default in Arabic because they have not been
through a translation sprint yet -- expected for an unmerged feature branch, not a defect.

**Verdict: READY on R-191/R-192/R-193 as asked.** The three-column sort defect is real, verified
five independent ways, and worth Tom knowing about, but it predates this branch's own diff and is
not itself a reason to withhold this round's browser pass -- name it to him as a separate, small
finding rather than blocking on it.

## 2026-09-24 -- feat/table-editing (R-221/R-222) and feat/zoom-control (R-214/R-216)

OBSERVED, both worktrees, real headless Chromium via playwright-core against the live preview
servers (8105, 8103), real `page.mouse` down/move/up sequences and real `page.keyboard`, not
synthetic `dispatchEvent`; `flock /tmp/engcalcs-browser.lock` held for every run. No `check_all`
run (builders' job this round, per brief).

**feat/table-editing, R-221: drag-select and multi-hide CONFIRMED** -- a real mouse drag from
Tag's heading through Shut's, unmodified, selected exactly those three headings
(`.lpn-pane-head-sel`, full-cell blue highlight per `css/engcalcs.css:2375`, cursor `grab`),
right-click offered exactly one item ("Hide these columns"), and clicking it hid exactly those
three and no others. This is Tom's literal ask ("drag through multiple columns in usual Select
manner") and it works.

**feat/table-editing, R-221 -- THE REGRESSION NOBODY ASKED FOR: a bare drag on an unselected
heading no longer moves the column.** `dev/cookie-storage-inventory.md`'s `lpn_panecols` row cites
"Tom's spreadsheet specification, 2026-09-18, points (d) and (e)": *"Columns can be dragged left
and right using their headings"* -- no mention of selecting first, and it shipped that way
2026-09-19 (`dev/lpn-spike/pane-column-drag-harness.js`). This branch changed the gesture: a plain
mousedown+drag on a heading that is not already in `spec.headSel` now starts a RANGE SELECT
instead (`js/looped-network.js` ~21417-21421, comment: *"dragging across headings selects them;
dragging a selected one moves it"*). I drove exactly that plain gesture -- press From, drag onto
To, release, no modifier -- and column order was UNCHANGED; two headings ended up selected
instead (`selCount: 2`). Only after a real Ctrl+click on From FIRST, then a second separate drag,
did the column move (From/To swapped). **The single most basic use of this feature -- drag a
heading to reorder one column, which is the one thing Tom asked for and got seven days ago --
now takes two gestures instead of one**, and the first attempt (a plain drag) visibly does
something else (a blue highlight, not a move), which is likely to read as "broken" rather than
"needs a click first." Real Google Sheets does not have this two-step shape: a single press+drag
on an unselected header both selects and moves it in one continuous gesture. Worth flagging to Tom
explicitly since he is not likely to guess he needs to click first, then drag.

**feat/table-editing, R-222 CONFIRMED.** Help > Notes > "Table keyboard shortcuts" is now a real
`<dl>/<dd><ul><li>` (verified via `outerHTML`, not just textContent) -- one shortcut a line,
key/gesture in a left column via `<strong>`, action text in a right column, 14 items, screenshotted
live. It also documents the drag/select-then-move split above in its own words ("Drag across
column headings" -> Select; "Drag a selected heading" -> Move), which at least means the new
gesture is self-documenting even though it is a step longer than before.

**feat/table-editing, R-215 print CONFIRMED, measured via `emulateMedia('print')` + computed
style, not just visual.** On EPANET Net3's Pipes table at an 850px (page-width) viewport: heading
and body text-align now match screen exactly, column by column (`start` on ID, `center` on every
other column, both screen and print) -- Tom's exact complaint ("all centered except ID") is now
true in both places. The print table's own width equals the container's width to the pixel (no
overflow, no shrink-with-room-left), and every heading carries a real 1px solid border (not a
box-shadow, which prints only with "Background graphics" on). Screenshot at
`/tmp/.../scratchpad/print_table_zoom.png` (session-local, not preserved). NOTE: `window.print()`
fires real `beforeprint`/`afterprint` events under Playwright even when stubbed, which tears down
`#lpn_print_area` — read state BEFORE calling `page.pdf()`/`page.pdf()`-adjacent APIs, not after,
or the table silently vanishes and reads as a false "print broke" failure. I could not produce a
literal browser Print-dialog/PDF via `pdftoppm` (poppler-utils not installed, no sudo here); the
`emulateMedia('print')` + computed-style route is a good proxy but a real Ctrl+P preview is still
UNVERIFIABLE FROM HERE.

**Verdict, feat/table-editing: READY WITH ONE CALLOUT.** R-221 and R-222 do what Tom asked, R-215
(inherited from fix/table-print2) checks out under measurement. The drag-to-move regression above
is not something he asked to have changed and should be named to him explicitly before he goes
looking for the old one-step drag and can't find it.

---

**feat/zoom-control, R-216(1) label clearance: MOSTLY CONFIRMED, one small real miss found.**
Measured DOM bounding-box overlap between every rendered label/leader/node and every piece of map
furniture (mode-hint/notice strip, footer strip incl. scale bar and coordinate readout, basemap
credit, +/- chip, both legends) after a real click on "Zoom to fit", across five examples (Net1,
Net2, Net3, Net3 lat/lon, Elm Street Center) at two viewport sizes (1280x900, 900x600). Four of
five examples: zero overlaps. **EPANET Net2, both viewport sizes, reproducible across 5 separate
re-runs from wait=50ms through wait=2500ms (not a transient "still solving" race): node 1's
label block (ID+Qb+P+Z, 4 stacked lines) overlaps the bottom-left coordinate readout
(`lpn_coords`, "X: -- Y: --") by ~3px** -- screenshotted (`zc_net2_crop.png`): the label's last
line all but touches the readout text. Small, but the same shape of defect as his own R-214/R-216
complaint, on a different piece of furniture (the coordinate readout beside the scale bar, not the
scale bar itself) that this fix's own fit calculation apparently does not clear the way it clears
the notice strip and legends.

**feat/zoom-control, R-216(2) the "startling" reset: CONFIRMED for the gesture Tom named, MISSED
for two gestures this SAME branch (Task 682) added.** Verified via the toolbar button's own
`aria-label`/`aria-pressed` (it is one button that reads "Zoom to fit"/pressed=false at rest and
relabels to "Zoom Window"/pressed=true once armed by a first press): press, press again -> armed
(`Zoom Window`, true) -- correct, that's the two-click window gesture. Press, then a REAL
`page.mouse.wheel()` zoom, then press again -> correctly reads `Zoom to fit`/false, i.e. wheel
zoom resets the arming exactly as R-216 asked. **But arm it (press twice), then click the
on-screen `#lpn_zoom_in` chip, or press the keyboard `+` -- both added by this same branch's own
Task 682 -- and the button stays armed (`Zoom Window`, true).** A user who zooms with the chip or
the keyboard instead of the wheel and then presses "Zoom to fit" gets the exact startling
Zoom-Window trap Tom already complained about, unfixed for those two paths. This is the leak this
round's brief asked me to look for: the fix covers the one input path Tom happened to name and not
the sibling paths the same feature ships.

**feat/zoom-control timing: measured, and the builder's own number undersold the worst case.**
Real settle-time (rAF-polled until the SVG `<g transform>` stops changing) on plain EPANET Net3:
43/46/45 ms, trivial. On **Net3 lat/lon (geographic, the case the builder named)**, four
alternating-direction presses gave 1263 / 38 / 32 / 1203 ms -- roughly every other press took
~1.2 seconds, not the "~0.75 s" the builder reported, and did not correlate cleanly with zoom
direction in my small sample. 1.2 s is well past the point a press reads as instant; worth Tom
timing himself, since "which presses are slow" was not obviously predictable from four samples.

**UNVERIFIABLE FROM HERE:** whether the ~3px Net2 overlap or the 1.2s stall are things Tom's own
eye/hand would register as a problem versus noise -- both are small enough that a browser pass is
the only way to know if they're worth fixing before merge, and I could not test a real trackpad
pinch or a real two-finger scroll-zoom (Playwright has no pinch gesture), so whether THOSE also
fail to reset the arming (like the chip and keyboard do) is unverified from here.

**Verdict, feat/zoom-control: NOT READY as "R-216 fully fixed."** The wheel-zoom case he
specifically named works. Two sibling zoom gestures this branch itself introduced do not, and will
reproduce the identical "startling" complaint the moment he happens to use + instead of the wheel.
Worth a one-line fix before this goes back to him, or at minimum telling him explicitly that only
wheel-zoom resets it today.

---

## 2026-09-25 — four branches, all in real headless Chrome, checked 2026-09-25

### fix/fireflow-eps (worktree /home/haws/webdev/worktrees/fix-fireflow-eps/engcalcs)

OBSERVED, `dev/lpn-spike/fireflow-eps-harness.js`, run live 2026-09-25. This harness talks to the
same accessors Properties, Tables and the map's own class list use (`renderLinkFields`,
`paneCellText`, `linkClass`), through the real `js/lpn-epanet.js`/`js/lpn-time.js`/
`js/lpn-fireflow.js`, not a rewritten stub of them, so a pass here is a pass of the same code path
a browser exercises. Ran clean: **all ok, 0 failed** across Net3, EPANET and built-in engines, and
Elm-Street-Center.

- **"Pump 10 ... the link still shows as closed"**: CONFIRMED FIXED. At 0:00, `lastResult().statuses['10']`,
  `Properties Status`, `Pumps table Status`, and the map's `lpn-link-closed` class all agree
  "closed"; at 1:00 all four flip to "open" together; back at 0:00 the map class reverts to closed.
  `dev/lpn-spike/fireflow-eps-harness.js:132-150`. Root cause per `js/lpn-epanet.js` diff: the
  warm-session signature EPANET reopens on now includes each pump's status, so a pump opening or
  shutting via a control forces a fresh solve from the file text instead of reusing a session that
  still had the pump in its starting state.
- **"the static pressure for all hydrants should match the map"**: CONFIRMED. Nine hydrants at
  0:00/1:00/2:00/14:00 on the EPANET engine, two of those steps on the built-in engine, and every
  junction at all 25 report steps -- worst observed gap 0.0005 psi (rounding), against a harness
  assertion of <0.01 psi (the map's own display precision). The harness also proves its own
  negative control: the same model solved WITHOUT the frame's tank levels and pump state reads 10+
  psi low, so this is not a vacuous pass.
- **"fire flow analysis does not know how to handle multiple selected hydrants"**: CONFIRMED. Three
  selected junctions plus a pipe and a reservoir in the same window-selection produced three rows,
  each with its own static pressure, and the notice read "2 selected elements are not junctions, so
  they were not tested." -- correctly worded, no missing space, no double punctuation.

I did not independently drive this in a REAL rendered browser page (only through the harness's DOM
stub) -- I did check that the harness's own accessors are the production functions, not
reimplementations, which is the leak this branch could plausibly have (a fix that works in a stub
but never reaches the real Properties popup). Did not re-render the actual popup HTML/CSS.
UNVERIFIABLE FROM HERE: whether the dashed line for a closed pump is visually distinct enough on
screen (only the CSS class was checked, not a rendered pixel).

**Verdict: READY FOR TOM.**

### feat/first-project (worktree /home/haws/webdev/worktrees/feat-first-project/engcalcs)

OBSERVED, `dev/browser-pass/specs/firstproject.js` run live in real Chromium 2026-09-25 against the
actual page (not a stub): **19/19 checks passed.** Also ran `dev/lpn-spike/first-visit-geo-harness.js`
(stub-level): 12/12.

- **"I hit escape on the gallery, add some nodes, and click Zoom to fit. Nothing appears"**:
  CONFIRMED FIXED. Live spec: gallery dismissed by Escape, four junctions and a pipe placed by real
  mouse clicks, all four remain drawn on the canvas after a real Zoom to fit press.
- **"Map, World map, Attach ... Nothing appears"**: CONFIRMED. Detach then Attach (via the real
  menu) redraws tiles at once with no zoom needed, both on the drawn-on project and on the
  still-empty Project1.
- **"we need to have this [the map] visible on first load behind the gallery"**: CONFIRMED. A fresh
  profile with no action taken shows 20 tiles already on the canvas behind the gallery card.
- **"The status bar says WGS 84 / Pseudo-Mercator (EPSG:3857), but the coordinates are lat/lon"**:
  CONFIRMED. The status strip now reads "WGS 84 (EPSG:4326)" and never 3857/Pseudo-Mercator, on the
  live page. The fix is in `crsDisplayName()` and applies to every lat/lon project, not just
  Project1 -- the general form of the bug he named, not a special case.
- **Leak check**: the Novato home view is a separate constant/function (`LPN_FIRST_VISIT_HOME`,
  `firstVisitPendingId`) from the ordinary geographic-project home (`LPN_GEO_HOME`), with an
  explicit comment saying why: repointing the shared one would move every wizard-made blank
  geographic project to Novato too. Verified live: File > New project (session C in the spec) still
  opens a plain XY grid project, untouched.
- Tile requests: the spec intercepts `tile.openstreetmap.org` and answers locally; I confirmed the
  route interception is on the real request pattern (not a mock of a mock), so a real run does not
  reach OpenStreetMap.
- `privacy.php` now says the street map shows on the first, empty project and that Detach hides it,
  in both the short list and the full table paragraph -- consistent wording, no dangling old claim
  that all four features "ask you first."

UNVERIFIABLE FROM HERE: how the basemap looks layered under a semi-transparent gallery card on a
real screen (only geometry/tile-count was checked, not the visual composite).

**Verdict: READY FOR TOM.**

### feat/property-venue (worktree /home/haws/webdev/worktrees/feat-property-venue/engcalcs)

OBSERVED, live real-browser drive against the actual running page (temporary scratch script in
`dev/browser-pass/`, deleted after use, not committed) plus `dev/lpn-spike/table-filter-harness.js`
(65/65 passed).

- **Tom's exact scenario** (Everything scope, Connectivity, "no links at node") on Elm Street
  Center, driven through the real Find UI (`#lpn_find_popup` selects, `#lpn_find_filter_go` click):
  the message shown is **"Filtered by Everything.Connectivity no links at node. Junctions: 0 of 17,
  Reservoirs: 0 of 1, Tanks: 0 of 0."** -- no missing space, no doubled punctuation. The message the
  brief quoted as looking odd is not what the current branch produces; whatever produced that
  wording either predates this branch's last commits or was a transient state in an earlier build.
  CONFIRMED for current text.
- **"Everything" filters every table the query can answer, and only those**: CONFIRMED, live. A
  broader query (ID contains "1") filtered Junctions, Reservoirs, Pipes, Pumps, Valves -- every
  table an ID exists on, including ones with zero matches ("Tanks: 0 of 0", "Customers: 0 of 0") --
  which is Tom's own "we filter all tables insofar as we can if Everything is selected." The stub
  harness additionally confirms the converse: a table the query cannot be asked of (e.g. Pipes under
  a node-only Connectivity query) is left unfiltered, not emptied, and the document itself never
  changes (`serializeProject()` never learns a filter).
- One row, `[Find][Filter in table]`, matches his R-197/R-225 wording; CSS diff confirms the table
  selector `<select>` is fully removed, not merely hidden.

One thing worth naming rather than treating as a defect: for a broad "Everything" query, the
receipt lists every applicable table **even ones with zero elements** ("Tanks: 0 of 0", "Customers:
0 of 0") -- factually correct, but on a network with many element types this could read as a long,
noisy line. Not something Tom asked to have changed, so not scored as a miss, but worth his eye.

UNVERIFIABLE FROM HERE: how the receipt line wraps/reads at a narrow phone width; only checked at
1400px.

**Verdict: READY FOR TOM.**

### feat/zoom-control (worktree /home/haws/webdev/worktrees/feat-zoom-control/engcalcs)

OBSERVED, `dev/browser-pass/specs/zoomfurniture.js` #51, run live in real Chromium 2026-09-25, full
clean run: **101/101 checks passed, 1/1 sections completed.** (One earlier run in this same session
crashed mid-way with "Target page, context or browser has been closed" -- an environment/resource
hiccup on my end, not a defect signal; a clean re-run afterward passed every check the crashed run
also covered plus the remainder, so I'm not treating that crash as evidence of anything.)

- **His exact words, 2026-09-25**: *"Zoom to fit pressed before results arrive runs once more when
  they land: I think this is what I forbade."* CONFIRMED FIXED. Commit `dc1fa5a9` deletes
  `fitAwaitsSolve`/`finishFitAfterSolve()` outright (the mechanism that re-ran the fit once a
  pending solve landed) rather than gating it further, with a comment naming this exact quote and
  warning against reinstating it under another name. Live-measured: on Net2 (the EPS example the
  spec targets, at two viewport sizes), the SVG `<g transform>` read immediately after the press is
  byte-identical to the transform read 3 seconds later after the solve has had time to land, at both
  1280x800 and 1366x768.
- Sibling coverage from the earlier 2026-09-24 round of this same branch, re-verified live rather
  than re-cited stale: R-216's label/furniture clearance (0 hits under any overlay, on all 6
  examples x 3 viewports, both from a plain fit and from a deep zoom beforehand); and the earlier
  MISS I found on 2026-09-24 (only wheel-zoom reset the "armed" state, not the +/- chip or keyboard)
  is **now fixed and covered**: wheel in/out, trackpad pinch (ctrl+wheel), the +/- chip, and the
  keyboard +/- all reset the button to "Zoom to fit|false" from both the once-armed and the
  Zoom-Window state, verified from the button's own `aria-label`/`aria-pressed`, not from a visual
  guess.
- Tip strings match Tom's own wording verbatim: `lpn_zoom_in_tip` = "Zoom in one step. Shortcut: +",
  `lpn_zoom_out_tip` = "Zoom out one step. Shortcut: -" (`lib/lang.ec.en.php:1238,1240`).

UNVERIFIABLE FROM HERE: a real trackpad two-finger pinch or scroll gesture (Playwright can only
synthesize a ctrl+wheel proxy for pinch); whether the geographic-Net3 first-press latency (~1-2.4s,
observed both today and 2026-09-24) reads as sluggish to Tom's own hand -- it is unchanged by this
branch's latest commits and was already named to him previously.

**Verdict: READY FOR TOM.**

---

## 2026-09-25, second round -- four more branches, real headless Chrome

### feat/table-editing (worktree /home/haws/webdev/worktrees/feat-table-editing/engcalcs)

OBSERVED, real Chromium, scratch scripts against the real `Looped-Network.php` served by the
worktree's own `dev/browser-pass/lib/env.js` (not the branch's own `colselect.js`/`colmanage.js`
specs, which I read but did not re-run, since they are the branch author's own evidence and Tom's
task specifically asked me to try to reproduce the drag failure independently, in real Chrome, with
real `page.mouse` events, on BOTH master and the branch).

- **R-241, "Sorry I can't get a column to drag": REPRODUCED, and the cause is bigger than the
  branch's own diagnosis.** The branch's commit (`a1209984`) explains the report as one missing
  `preventDefault()` on a mousedown that lands on an ALREADY-SELECTED heading. That fix is real and
  correct as far as it goes -- but it treats the wrong gesture. I drove the plain, unmodified gesture
  a first-time user actually makes: press an UNSELECTED heading and drag it onto another, in one
  motion, real `page.mouse.move` in 15 steps + `down`/`up`, no Ctrl, no prior click.
  - **On master** (`/home/haws/webdev/hawsedc.com/engcalcs`, read-only): that one motion moves the
    column. `before` keys `[...,"axis2","desc","tag","active",...]` become
    `[...,"desc","tag","active","axis2",...]` -- `axis2` landed where `active` was. One gesture, no
    modifier, done.
  - **On feat/table-editing**: the identical gesture does **nothing**. `before` and `after` keys are
    byte-identical; no page error. The branch's own R-221 commit (`5ddf79d0`, same branch, earlier
    today) changed the heading's `mousedown` handler so a column can only be REORDERED once it is
    already selected -- an unselected press now starts a SELECTION drag instead (`paneStartHeadSelDrag`),
    and only a second press, after the heading is already lit, calls `paneStartColDrag`. Master never
    had this two-step requirement; this branch introduced it in the same round that also introduced
    the preventDefault bug the commit fixed.
  - **This reads exactly as Tom's own words.** He did not say "dragging a selected column doesn't
    work" (the bug the commit fixes); he said he could not get a column to drag AT ALL, which is what
    a user meets on first try, every time, on this branch: the single natural gesture master supported
    directly now silently does nothing (or silently starts a range-selection, which looks like
    nothing happened if the reader is not watching for header shading).
  - Scripts used, kept in scratch for reference, not committed:
    `/tmp/claude-1000/.../scratchpad/drag_probe.js` (run against each tree's own
    `dev/browser-pass/lib/env.js` and `lib/session.js`, so this is the real production
    `paneStartColDrag`/`paneStartHeadSelDrag` code path, not a reimplementation).
  - **This is the single highest-cost item in this round.** The build agent believed it had found
    and fixed "why Tom could not get a column to drag," reported so, and the harness it wrote
    (`colselect.js` point 7) only ever tests dragging a heading that was ALREADY selected by a prior
    Ctrl+click -- so its own suite is green while the naive, undocumented, most-likely-to-be-tried
    gesture is broken. This is the R-054/R-027 shape exactly: checked that the intended fix worked,
    never checked the plain case a visitor actually hits first.
- **The "..." column menu glyph overlaps wrapped heading text on a narrow column, confirmed
  visually.** Measured every heading's own text-node bounding box against the `.lpn-pane-colmenu`
  button's box on Net3's Junctions table: on `demand` ("Base demand (gpm)", wraps to 3 lines), the
  rendered text's own right edge (647px) sits to the right of the menu button's left edge (631px) --
  a real overlap, not a rounding artifact. Same for `active`, `fireFlow`, `elev` -- every column
  whose heading wraps to its full 3-line height on this table. A screenshot at 3x device pixel ratio,
  cropped tight to the button's own rect while it was genuinely hovered (`getComputedStyle` confirmed
  `opacity:1`, `content:"⋯"`, `color: rgb(102,102,119)`), shows the glyph is there but nearly
  illegible: pale grey, 14px square, sitting directly over the tail of the wrapped word "demand" and
  the top of "(gpm)". `dev/lpn-spike` has no existing check for this; screenshot kept at
  `/tmp/claude-1000/.../scratchpad/ellipsis-tight.png` (not committed, per instructions).
- I did not run the branch's own `colselect.js`/`colmanage.js` (65 checks between them by their own
  file listing) as a pass/fail gate -- reading them was enough to see what they do and do not cover,
  and running someone's own harness as the proof of their own fix is exactly the self-review this
  seat exists to avoid.

**Verdict: NOT READY.** The plain drag gesture is provably broken by this branch's own change, not
merely under-fixed; the "..." glyph is visually compromised on any column whose heading wraps. Both
need Tom to see them named, not to discover them himself in a browser pass that was supposed to be
clean.

### feat/customer-node (worktree /home/haws/webdev/worktrees/feat-customer-node/engcalcs)

OBSERVED. `dev/lpn-spike/customer-node-harness.js` run live, 2026-09-25: **56/56 checks passed**
(sections 3-7, node-fallback-on-pipe-delete section 6 and legacy-file section 7 in particular).

- **"Red for node-connected Customers is a bad decision. Let's leave it black."** CONFIRMED. CSS
  diff: `.lpn-service-snapped` / `.lpn-meter-snapped` are deleted outright, not merely unused --
  `grep` across `js/` and `css/` finds them nowhere except the comment explaining why they are gone.
  A settled node connection now paints with no class of its own, i.e. plain black, matching every
  other settled customer.
- **"Customer symbols appear to be 0.2 * Junction size ... raise it another 0.05."** CONFIRMED.
  `LPN_METER_NODE_FRAC = 0.30` in `js/looped-network.js:8672`, with a comment doing the arithmetic
  Tom asked for explicitly (0.25 shipped + 0.05 = 0.30) rather than silently picking a different
  number.
- **"Do we have Customers not allowed to connect directly to nodes? ... Customer connected to a node
  instead of a link at station 0."** CONFIRMED as a real feature, not just a display change: the
  harness's section 6 places a service pressed onto a node, confirms Properties reads "Connected to"
  and names the junction (not a pipe id or a station), confirms no pipe id or station heading is
  printed, then DELETES the pipe entirely and confirms the customer still reads as connected to the
  same node (now via a stored fallback), still lumps its demand there, survives a node RENAME, and
  correctly detaches only when the node itself is deleted -- with the un-accounted-demand notice
  worded correctly on the map.
- **Leak check on the string wiring**: commit `cd7640b1` (within this same branch) fixes a real gap
  its own author found on a second pass -- `lpn_field_meter_node`/`_tip` were defined in the language
  file but never wired into `Looped-Network.php`'s `pageConfig`, so the "Connected to" row would have
  rendered the raw key or nothing at all in production. Caught and fixed before I got to it, but
  worth noting as the kind of self-review gap this seat exists to catch when a branch does NOT catch
  it itself.
- UNVERIFIABLE FROM HERE: how the black customer dot at 0.30 actually reads on screen next to a
  0.30-scaled junction at typical zoom -- I did not render the map and screenshot it for this branch,
  given time spent reproducing the table-editing drag defect; a browser pass should still glance at
  the sizing ratio directly rather than trust the arithmetic alone.

**Verdict: READY FOR TOM**, with that one sizing screenshot named as unchecked.

### feat/menu-button (worktree /home/haws/webdev/worktrees/feat-menu-button/engcalcs)

OBSERVED, real Chromium, two ways: the branch's own `dev/lpn-spike/menu-button-harness.js` (run
live, ALL GREEN, both `solid` and `outline` variants at a desktop and a phone viewport), and my own
direct look at its two screenshots (`menu-solid-desktop.png`, `menu-outline-desktop.png`) -- not
just trusting the harness's verdict.

- **"testers ... very slow to find the menus ... colors only for now ... thematic blue rounded
  rectangles."** CONFIRMED, by eye: the menu bar (File/Edit/Map/Water/Help/English) is solid accent
  blue (`#0645ad`, the same blue the consent banner's own buttons already use -- visibly consistent
  in the screenshot, not just asserted in a comment) with rounded corners, white text, in both
  variants.
- **`?menustyle=outline` as the FIRST query parameter**: CONFIRMED by direct regex test outside the
  page (`/[?&]menustyle=outline\b/.test('?menustyle=outline')` -> `true`), matching how
  `window.location.search` actually begins with `?` rather than `&`.
- **"nothing but the menu bar changed"**: CONFIRMED by reading, not just running the harness --
  `.lpn-menubar-item` is used nowhere outside `buildMenuBar()`'s own bar items (`grep` across
  `js/looped-network.js` and `css/engcalcs.css`), so no toolbar icon, popup or other button shares the
  class. The harness's own three "toolbar button ... unchanged" checks passed live, and I read the
  screenshot myself and confirm the toolbar icon row directly below the menu bar is visually
  untouched.
- **Process note, not a defect**: I ran `menu-button-harness.js` once without wrapping it in
  `flock /tmp/engcalcs-browser.lock` (a mistake on my part -- CLAUDE.md and this task both say never
  do this). It happened to complete cleanly because the lock was briefly free, but it is exactly the
  kind of contention risk the rule exists to prevent (I later fought a genuinely-stuck queue on
  another script for several minutes, caused by another agent's own harness holding the lock). Not
  repeated after I noticed it.

**Verdict: READY FOR TOM.** This is a preview switch behind a URL parameter that changes nothing
outside the menu bar; both variants render as described.

### feat/convert-as (worktree /home/haws/webdev/worktrees/feat-convert-as/engcalcs)

OBSERVED, real Chromium, driven through the actual Convert as box and the actual coordinate-system
picker it opens (`#lpn_crsbox`), not read from source alone.

- **R-237(1a), "WGS 84 (EPSG:4326) missing from the options"**: CONFIRMED FIXED, live. The picker's
  own `<select>` lists 5347 options; `WGS 84 (EPSG:4326)` is the second entry, right beside
  `WGS 84 / Pseudo-Mercator (EPSG:3857)`, both in the register's own unmodified names.
- **R-237(1b), "(no map)" after 3857's name**: CONFIRMED FIXED, live -- zero of the 5347 rendered
  option strings contain "(no map)". Root cause in the code matches what the live DOM shows: a
  comment dated 2026-09-25 states neither lat/lon code (3857 or 4326) is ever asked of the
  `lpnCrsHas()` check that used to wrongly mark 3857 unplaceable.
- **R-237(2a-c), tip wording**: CONFIRMED by diffing `lib/lang.ec.en.php` against its own history --
  `lpn_convas_epsg_tip` had "WGS 84 latitude/longitude (EPSG:4326)" and now reads "WGS 84
  (EPSG:4326)" (the duplicated "latitude/longitude" phrase removed, exactly as asked);
  `lpn_convas_unnamed_tip` now ends "...with the world map attached." (dropped "at the place the
  project is"); `lpn_convas_none_tip` now ends "...with no world map for now."
- **R-237(3a-d)**: CONFIRMED live. The picker's own title reads "Coordinate system"
  (`lpn_crsbox_title`), matching both callers (New project and Convert as) rather than either one's
  own radio label. `lpn_crs_view_tip` and `lpn_crs_name`/`lpn_crs_name_tip` say "coordinate
  system(s)", never "projection" -- confirmed both by reading the key values and by a live
  case-insensitive text search of the whole rendered picker box (`0` hits for "projection"). The
  bottom message is confirmed by reading `js/looped-network.js:32472-32484`: the IOGP credit line is
  now the last thing appended to the note, with an explicit comment naming Tom's "nonsense" complaint
  and where the old trailing sentence used to come from.
- **R-237, "no visitor-facing 'projection' remains"**: CONFIRMED, live, on both the Convert as panel
  text (full `innerText` search) and the coordinate-system picker's text -- `0` hits in either.
- **R-238, tank Water depth coverage**: CONFIRMED, live. The Convert as box's own "Suffix" rounding
  section lists four rows -- Diameter, **Water depth**, Demand and flow, Head -- where Tom's
  complaint was that Water depth was disabled there instead of being given the coverage it was
  missing. `LPN_CONVAS_SUFFIX_UNIT` in `js/looped-network.js:29109` carries a `depth` entry
  (`lpn_u_elevhead`, the same unit family Head uses), and it renders enabled in the live box, not
  greyed out.
- I could not get the picker to open my first several attempts (it requires the EPSG radio checked
  first, since the "..." button starts disabled on a plain local project -- not documented anywhere
  I could find outside the source, which cost real time here) -- once that was accounted for, the
  live picker opened and confirmed every wording claim above.
- UNVERIFIABLE FROM HERE: how the picker's very long option list (5347 rows) scrolls and performs on
  a real trackpad/phone, and whether "Filter by map view" narrows it usefully in a real session with
  a real map position -- I exercised the unfiltered list only, not the filter itself.

**Verdict: READY FOR TOM**, with the filter behaviour named as unchecked.

**A general note on this round**: the shared `/tmp/engcalcs-browser.lock` was under real contention
from at least one other agent's own harness (`table-divider-align-harness.js`,
`node-shed-harness.js`) working in the `feat-convert-as`/`feat-table-editing` worktrees at the same
time. Several of my own probes queued for 5-13 minutes waiting for the lock, and Node's own stdout
buffering when redirected to a file meant a queued-then-running script showed no output at all until
it exited, which looked identical to a genuine hang from the outside. Worth remembering next time
before concluding something is stuck: check who actually holds the lock
(`for p in /proc/[0-9]*; do ls -l $p/fd 2>/dev/null | grep -q engcalcs-browser.lock && cat
$p/cmdline; done`) before killing anything.

## 2026-09-25 — feat/report (Tasks 715, 716), and the harness that couldn't have caught it

OBSERVED, real Chromium (playwright-core against the worktree's own checkout, docroot symlinked
so `/engcalcs/...` paths resolve as production does), Net3 loaded from the gallery and its own
already-set EPS run, then a Basic (non-EPS) network for the steady-state path.

- **CONFIRMED, live, Net3's Pump 10/L10 switches**: the Status report reads "1:00 Pump L10
  opened" and "15:00 Pump L10 closed", matching R-231's fixture and `report-harness.js`'s own
  assertion (3600s->open, 54000s->closed) exactly.
- **MISSED: the Full report box renders nothing.** `rebuildFullReport()`
  (`js/looped-network.js:51221`) writes only two `<p>` lines — a note and "5400 rows." — into
  `#lpn_full_report`. The actual table exists only inside `fullReportPrintable()` (Print) and
  `fullReportCsvText()` (CSV download), both built separately and never inserted into the visible
  box. Confirmed by screenshot on both Net3 (EPS, 5400 rows) and a Basic non-EPS network (15
  rows): opening Water > Reports > Full report shows a big empty white box under a row count,
  nothing to read. The CSV and the printed table are both genuinely correct (checked the CSV
  content, the printed table's headers and row count, and the PDF-suggested filename), so the
  data plumbing is right — only the on-screen view was never wired up. `dev/lpn-spike/
  report-harness.js` cannot catch this: it asserts `fullReportRows()`, `fullReportCsvText()`,
  `rebuildStatusReport()`'s DOM is never touched for the Full side, and `rebuildFullReport` is
  `require`d but never asked what it put in the DOM.
- **MISSED: the two new Reports-menu rows break the branch's own stated naming rule.** The same
  comment block (`js/looped-network.js:4630`) states "THE PARENT CARRIES THE WORD SO NO ROW HAS
  TO" — Tom's own complaint about "Pump energy report"/"EPANET run report" stammering under a
  parent called Reports, fixed once already. Live menu order, read from the DOM:
  `["Pump energy", "Scenario comparison", "EPANET run", "Status report", "Full report"]` — the two
  new rows are the only two that still carry the word "report", reintroducing exactly the
  non-parallelism the comment says was fixed. (Box titles keeping "report" is fine and is what the
  comment says should stay unchanged; it is the row label that regressed.)
- **CONFIRMED, live: Recalculate-off snapshot rule holds.** Turned "Recalculate automatically"
  off, opened the Status report (558 characters of text), made an edit (`Session.makeEdit()`),
  reopened it: byte-identical, frame count unchanged (25). No auto-refresh leaked in.
- **CONFIRMED, live, steady-state (non-EPS) network behaves sensibly**: Full report's CSV has one
  row per node/link at t=0:00 with the right units and blanks exactly where EPANET has no such
  quantity (Pressure/Demand blank for a Reservoir); Status report correctly explains it needs an
  extended-period run rather than showing nothing or erroring.
- **UNVERIFIABLE FROM HERE**: the claimed valve "active" state gap (engine bridge only exposes
  open/closed) — Net3 has no valves, so I could not drive a PRV/PSV through a state change to see
  what the Status report calls it. A browser pass on a network with an active valve should check
  what word appears.
- Process note: the worktree's own `dev/browser-pass` REPO resolution follows `git
  rev-parse --show-toplevel` from wherever the required file lives, which pointed back at the main
  checkout rather than the worktree; had to build my own docroot (`engcalcs` symlink to the
  worktree) and PHP server rather than reuse `startServer()` unmodified. Worth remembering for the
  next worktree review.

**Verdict: NOT READY FOR TOM**, on the Full report defect alone — Task 715 explicitly asks for
something a person reads, and today's box shows a person nothing. The menu-wording regression is
the second, smaller thing to fix in the same pass.

## 2026-09-25 -- feat/customer-node, review at da75608c: NOT READY, one confirmed regression on the exact complaint being fixed

OBSERVED, checked 2026-09-25, worktree /home/haws/webdev/worktrees/feat-customer-node/engcalcs,
real headless Chromium via dev/browser-pass infra (own PHP server, flock'd), a hand-drawn bent
pipe and customer, plus mutation-testing js/looped-network.js's bend logic in a throwaway copy
(restored before finishing; git diff clean afterward).

**CONFIRMED, (1) partially: the customer DOT no longer outranks a Junction, but the SELECTION
GRIP still does, exactly reproducing the complaint in a narrower case.** customersLayer now
paints before linksLayer/linkSymbolLayer/nodesLayer (js/looped-network.js ~33540-33548), and with
nothing selected, elementFromPoint() at a point where a node-connected customer's dot sits
exactly on its junction resolves to the junction (`lpn-node lpn-node-junction`, dataNode=J1) and
clicking there selects the junction, popup shows junction fields (fire flow, emitter
coefficient) -- CONFIRMED live. But the connection GRIP (`.lpn-custhandle`, deliberately left in
labelsLayer "on top... because it is the thing in the hand", css/engcalcs.css comment,
js/looped-network.js ~9591) is drawn at customerAttachPoint(c), which for a node-connected
customer is the node's own position -- and a customer is automatically selected the instant it is
placed (`setSelection('customer', madeC.id)`). Measured: place a customer, connect it to a
junction (the exact new capability R-246 asked for), and while it is still selected (i.e.
immediately after placing it, or any time after re-selecting it), elementFromPoint() at that same
point now resolves to `.lpn-custhandle`, and a click there opens the CUSTOMER's popup, not the
junction's -- `selMeter:1, selNode:0`. Pressing Escape to deselect first restores the correct
junction pick. Not one of Tom's literal words but squarely inside "Customer zindex is higher than
Junction" -- the fix reordered the wrong element for this one case.

**CONFIRMED (2), mutation-tested, not just read.** Copied js/looped-network.js, replaced `bend =
linkBendAt(l, c.t); if (bend) { c.t = bend.f; }` with `bend = null;` and reran
dev/lpn-spike/customer-bend-harness.js: 9 of the shipped 40 checks fail (2a.4/.7/.8/.9,
2b.3/.5/.6/.10, 2c.4) -- the harness is real, not decorative. Restored the file; `git diff`
clean. Live drag through the wedge (24-step slow arc around a hand-drawn bend, real
mouse.move/down/up): the customer's drawn position moves smoothly, max delta between consecutive
samples 2.9 world units on a ~45-unit radius sweep -- no jump. Demand routing: gave the bend
customer (t=0.444 by the harness's own arithmetic; my hand-drawn geometry put it just past 0.5,
toward the far end) a demand of 1234 and confirmed live that exactly one end junction's "Customer
demands" section and Demand total picked it up, the other end stayed at 0 -- and the customer's
own popup states "Added to node: J2" which matched the junction that actually got the demand. The
mechanism is internally consistent and transparent (the popup tells you which node it lumped to),
so I did not chase down whether J2 was in fact the nearer-by-arc-length end for my specific
hand-drawn geometry -- the harness's own 2b.9 already re-derives that arithmetic independently.

**CONFIRMED (3a): all 7 example files (published examples/ and their dev/water-network-examples/
source) now open at textSize 12, symbolSize 12, linkWidth 4, and NOTHING else changed.** Diffed
every file, master vs branch head, via `python -m json.tool`: the only lines that differ anywhere
in any of the 7 files are those three settings keys (Net3-Novato-CA-World's symbolSize was
already 12, so only 2 lines differ there). `php dev/scripts/generate_examples.php --check`
reports FRESH -- the published copies match the authoring folder including the `docId` field
generate_examples.php itself adds (documented in its own header, not a leak). The
settings-select-lag-harness's own accommodation (pinning textSize/symbolSize/linkWidth to the OLD
8/8/2 values on its private copy of Net3.lwn, so its label-row-count assertions still test what
they tested before) is a legitimate, narrow fix -- reran it, 30/30 pass.

**CONFIRMED (3b): "Link line thickness" -> "Link line width" touches exactly the one key.**
`lib/lang.ec.en.php:2886` now reads 'Link line width (pixels)'; grepped every .php/.js file for
the old string "Link line thickness" and the only hit left is a comment in
customer-bend-harness.js quoting Tom's words, not a live fallback literal -- the exact defect
shape (glyph/string fixed in the language file, an old literal left in a JS `||` fallback)
flagged repeatedly in this journal's own past entries did not recur here.

**Not independently re-verified beyond reading the code and diff (both plausible, neither
contradicted):** the "black not red," "Connected to" row, and node-fallback-when-pipe-deleted
work from the earlier commit on this branch (61bd2109) -- these were already reviewed once before
under R-245/246/247 wording and I did not re-derive them from scratch this round, beyond
observing the "Connected to: J2" popup text live, which is consistent with what is claimed.

**Verdict: NOT READY.** The z-index fix is real and correctly reorders the customer's own drawn
dot, but the connection grip it deliberately exempted now sits on top of the junction it connects
to and reintroduces the exact complaint for any selected, node-connected customer -- which is the
first thing anyone will hit, since placing a customer selects it automatically. The bend/vertex
work and the three-setting example change are both solid and mutation/diff-confirmed.

# 2026-09-25 second pre-review of feat/report (HEAD 87e15a16)

OBSERVED (real headless Chromium, dev/browser-pass env+session, Net3 gallery card, auto-recalculate
already on so no explicit Calculate press needed):
- Full report box now shows a real table for one time step (216 rows), Type/ID + 8 result columns,
  units in headings (Demand (gpm), Head (ft H2O), Pressure (psi), Source share (%), Flow (gpm),
  Velocity (ft/sec), Head loss (ft H2O), Status). Time step selector has 25 options; switching from
  step 0 to step 5 changed Junction 10's Head from 145.52 to 242.16 and Pressure from -0.64 to 41.25.
  Note under it correctly says "5400 rows" (216 x 25). CONFIRMED against build agent's claim.
- Reports fly-out rows read "Status" and "Full" (menuClickSub against pc.lpn_reports_status/full
  resolved and worked). CONFIRMED against the "parent carries the word" rule.
- Status report box: "Pump L10 opened" at 1:00, "Pump L10 closed" at 15:00 -- matches Tom's expected
  1:00/15:00 pump event, "L10" prefix is the pre-existing labelPrefixFor() map-label convention
  (id-prefix-harness.js), not something this branch introduced; not a defect.
- document.title before AND during print stayed the fixed site title ("Free Online Water
  Distribution Network Modeling with the EPANET Solver") -- confirmed by reading document.title
  right before calling window.print() equivalent state. git diff of the "Fix pre-review" commit
  (d3be5817) shows the build agent DELETED a working `document.title = fullReportFilename('pdf')...`
  / restore-on-afterprint block that the previous commit (4d1e442) had added specifically so "the
  suggested filename a browser's own Save as PDF offers ... is the same name the CSV download
  carries." It was removed to satisfy dev/lpn-spike/example-network-harness.js's literal source
  check `js.indexOf('document.title') < 0`, and the replacing comment claims "the printed sheet's
  own h1/h2 ... is the only place this page states what a saved PDF is" -- this is false as a claim
  about what a browser actually offers as a suggested filename (Chrome/Firefox source it from
  document.title, never from on-page text), and it is the same commit's own prior comment saying
  exactly that. MISSED: Full report's Print no longer offers a useful suggested PDF filename; it
  regressed to the generic, project-independent site title. Tom's analogous want is on record as
  R-259 (dev/tom-review-queue.md) for the Tables print, not yet closed there either -- this is a
  new instance of the same want, not a duplicate report of an already-known gap.
- printPaneTable() (Tables pane print) also does not touch document.title anywhere in this tree, so
  its PDF suggestion is equally generic -- confirms R-259 is still open suite-wide, unaffected by
  this branch either way.

---

## 2026-09-26 pre-review of feat/table-editing (HEAD 98a7c52d), Tom's fifth pass

OBSERVED (real headless Chromium, own scripts against dev/browser-pass/lib env+session, plus the
build's own dev/browser-pass colselect.js/colmanage.js specs, flock'd):

- CONFIRMED: 117/117 checks in the build's own colselect.js + colmanage.js pass, real mouse events
  throughout (not direct handler calls). Covers jitter-free clicks, hold-vs-travel drag start,
  ghost/marker shape, own-edge no-op, hide-during-drag, Manage columns apply-on-OK, Tab ring only.
- CONFIRMED, independently: a 1-5px jitter on mousedown/up on both a narrow (79px) and medium
  (115px) column never reorders columns -- three separate columns, three jitter sizes each, order
  byte-identical before/after every time.
- CONFIRMED, independently: a 450ms hold with zero travel starts the drag (ghost drawn); a further
  2px jitter after the hold does not cancel it.
- MISSED-ish, real finding Tom asked me to specifically check ("Is half-a-column-width a sane
  threshold on a very wide Description column?"): on a column forced to 576px (a plausible width
  after a reader manually widens Description to read long text -- an already-supported action),
  a deliberate 250px mouse drag -- nearly half the visible pane's width -- still does NOT start a
  drag; the required travel is 288px. Even the widest column already shipped in Net3's own Pipes
  table (217.9px, unwidened) needs ~109px of travel before anything visibly happens. Below that
  threshold there is zero feedback (no cursor change, no ghost) -- a reader who does not go far
  enough will see NOTHING and reasonably conclude the drag "isn't working" or is "unusably
  sluggish," which is the exact wording of his prior complaint (R-280) reappearing under the
  letter-perfect implementation of his own words ("at least 1/2 column width"). The escape hatch
  (450ms hold, confirmed working regardless of width) is silent and undiscoverable unless already
  known. Recommend flagging to Tom: does he want the threshold capped at some absolute pixel value
  (e.g. min(half-width, 80px)) rather than a pure fraction, now that we can show him the number?
- CONFIRMED: gap between the "..." menu and sort arrow is a real ~5px visual gap (arrow's own
  padding-top, background-clip: content-box), holds identically at CSS zoom 100% and 125%
  (menuRect/arrowRect touch with 0 box-gap, 5px of that is transparent padding at both zooms since
  it's declared in em). Matches "a little vertical space" and is worth showing him as a screenshot
  rather than a number, since 5px is a judgement call about "pleasing" I cannot make from here.
- CONFIRMED: with no hover and no focus, both glyphs are opacity 0 on every column except the one
  actively sorted (by design, .lpn-pane-sortarrow-active stays visible) -- there is NO static
  affordance at all (cursor stays plain pointer) hinting the top-right corner does anything. This
  is exactly what Tom asked for in his third pass ("show only when the cursor is directly over
  their area"), so not a defect against his own words, but it is worth naming back to him plainly:
  a first-time user has no visual cue that any given heading's corner is live. Genuinely a question
  for a browser pass, not code.
- CONFIRMED: selected (solid-blue, #0b57d0) heading keeps its menu/arrow legible -- unhovered white,
  hovered light blue (#d3e3fd) on the menu, matching the CSS's stated intent; measured live, not
  just read.
- CONFIRMED: Tab through read-only cells (ID and two result columns, before and after triggering a
  sort via the arrow) shows selectionStart===selectionEnd===0 throughout, i.e. no highlighted text
  range, on the first cell reached from a heading and every subsequent Tab.
- UNVERIFIABLE FROM HERE, and a gap in the build's own harness too: I could not find a single
  genuinely EDITABLE (non-read-only) input in the Base demand column on either Net1 or Net3 -- every
  junction in both example networks reads readOnly=true there (multi-category demand makes the cell
  "plain" per plainFor()). The build's own harness's "Tab through Ready cells" check (colselect.js)
  also only exercises two read-only inputs, never a genuinely editable one. So Tom's original
  complaint ("no highlighting except cell outline") is confirmed only for read-only cells; a person
  should type into an actually-editable numeric field (a junction with NO demand categories, or a
  fresh hand-placed junction) and confirm Tab past it shows no highlighted text either.
- Traced down a false alarm of my own: querying `.lpn-pane-table thead th.lpn-pane-col-desc`
  without scoping to `.lpn-pane-panel.on` picks up the (correctly) content-visibility:hidden
  previous tab's same-named column instead of the active one -- by design
  (`.lpn-pane-panel.lpn-pane-scroll` keeps `display:block`/`content-visibility:hidden` off-screen
  panels for perf, per the R-111 comment), and `elementFromPoint`/real clicks correctly skip it.
  Not a defect; a note so a future check does not repeat the wasted hour.
- Not independently re-checked: the destination-marker's exact crossing point (ghost middle vs.
  neighbour middle, both directions) and the do-nothing-at-own-edges case -- the build's own harness
  drives these with real mouse events and asserts the marker's left/x against the actual divider
  position (`458.984 vs 460.984`), which is a real measurement, not a decorative check; I read it
  and did not see reason to redo it.
- UNVERIFIABLE FROM HERE (visual/aesthetic only): whether the 5px gap and the corner-badge
  placement actually read as "pleasing" rather than merely present -- that is a screenshot judgement
  only Tom can make.

Verdict, ranked by cost to Tom:
1. The half-column-width drag threshold is measured to make dragging effectively non-functional by
   mouse motion on any column wider than ~160px (needs >80px of travel with zero feedback below
   that), and a widened Description column needs 288px. This is the likeliest thing to reproduce
   his R-280 "unusably sluggish" complaint again, this round under new code. Worth surfacing before
   his browser pass, not left for him to rediscover.
2. Zero-affordance corner glyphs are exactly what he asked for; flagging only so he isn't surprised
   twice by "how do I know it's there."
3. Everything else asked this round (gap spacing, drag-suppress-glyphs, ghost/marker mechanics,
   selected-heading legibility, Tab no-highlight on read-only cells) is CONFIRMED, measured live,
   not just read from the diff or the build's own report.

## 2026-09-26 — feat/convert-as (483da66b), Task 696 / R-172 round

OBSERVED: reran dev/lpn-spike/convert-as-browser-harness.js myself on 483da66b: 59/59 pass. Then
git worktree'd master's merge-base (bf8b4461), copied the same harness file in (it does not exist
pre-fix), and reran it there: 8 of 59 FAIL, reproducing R-172(1)'s 3,572 px snap, the 0x0/step-2
"364168" wrong-unit defect, and the missing "could not be rotated" sentence. This is a real
mutation test, not decoration — I ran both sides myself.

OBSERVED: the harness's satellite check (section 6) mocks the network (`page.route` fulfills every
api.mapbox.com request with a fake 1x1 PNG) — it never proves the real token draws real imagery. I
wrote my own script, no route mocking, real network. On the harness's own origin (http://127.0.0.1:PORT)
the real Mapbox token returns 403 for every satellite tile (confirmed independently with curl: a
Referer of 127.0.0.1 is rejected, a Referer of "localhost" is accepted, same token). Rebinding the
page to http://localhost:PORT (same PHP server, same port, just a different Referer) got 16/16 real
200s and a real satellite image render (screenshot: Greenland/oceans visible, not blank). So the
app-side fix is real, but "restricted by host; localhost is allowed" is literal — 127.0.0.1 does not
count as localhost to this Mapbox token. Worth remembering for any future headless satellite check.

OBSERVED: dev/branch-policy.json on this branch (483da66b) is missing two "protected" entries
(feat/property-venue, feat/convert-as) that master ALREADY re-added at 7a33b75e today, after this
branch's merge-base. Not a self-authorized bypass — the branch is just stale on this file and a
`git merge master` first would pick up master's addition cleanly (no conflicting lines). Still,
if the branch were merged into master before that catch-up merge, master's own re-protection
would survive (git merge is additive here), so the all-clear gate is not actually at risk — but I'd
still tell the orchestrator to merge master in first, on the standing rule.

CITED: dev/tom-review-queue.md R-172 (2026-09-19), Tom's own three complaints, folded into Task 696.

## 2026-09-26 — feat/find-coordinate (a75480e0)


OBSERVED: dev/lpn-spike/replace-harness.js sections 8-9 (node position, Text words) ran ALL PASS
at a75480e0 (js/looped-network.js). Re-ran with js/looped-network.js reverted to 155fc0f9^ (same
harness kept) via a throwaway `git worktree add --detach` scratch checkout (removed after): 13
FAILED, all in the coordinate/Text sections. Mutation coverage is real, not decorative.

OBSERVED: axisNames() (js/looped-network.js:3663) is the single resolver read by the property
popup (line 3851), the Tables column (20962, 21434), the status strip (45980/46003), and now
Find/Replace (16920, 19048) -- so the dropdown label cannot drift from Properties' own wording.

OBSERVED: setNodeCoordAxis()->writeNodeCoord() writes only the one axis (n.x or n.y) named by
`isY`; the untouched axis is structurally never touched by a Replace on the other axis. Confirmed
by reading, not by a dedicated harness assertion (harness section 8 checks the moved axis and the
incident pipes, not explicitly that axis2 survives a same-write).

OBSERVED: Customer (group 'customer') is NOT covered by nodeCoordReplaceSpecs() (gated to
`d.group === 'node'`); its own position analogue is Station/Offset along a pipe, added earlier
(Tom, 2026-09-19, per dev/property-venue-matrix.md gap notes) and unaffected by this branch.
Text (group 'label') has no x/y Find/Replace row either -- only its words -- and CLAUDE.md/Tom's
quotes for this branch never asked for a Text's own position, only its words.

OBSERVED: property_venue_check.php exits 0 (advisory) on this branch; no 'axis'/'coord' line
appears in its remaining-gaps list, and the matrix's #7/#8 entries are marked CLOSED with Tom's
quotes attached correctly.

SPECULATION: none needed; this branch matched its own claims on every point checked.

## 2026-09-26 -- feat/placement-wizard (fd3f5506, head a7917752)

OBSERVED: `dev/lpn-spike/convert-as-browser-harness.js` sections 7-10 (added in fd3f5506) render
the real page and measure real DOM/opacity/CRS-list state; ran ALL PASS (95 checks) on the branch.
Confirmed genuine (not decoration) by copying the same harness into a throwaway detached worktree
at 483da66b (pre-fix, the SHA Tom actually tested) and re-running: it FAILED exactly where expected
-- opacity stayed 0.9 instead of capping at 0.5, both wizard bars did not move under a title drag,
and the CRS chooser at Prescott Valley listed the full 5347 rows including EPSG:32610 (10N) rather
than the 40-row filtered list with 32612 (12N) selected. Screenshots (`/tmp/convert-as-shots/`)
visually confirm the filtered CRS list (`9-crsbox-filtered.png`, 12N highlighted, 10N/Arizona
correctly in/out) and the wizard bar dragged fully over the menu row (`8 Convert as-over-menus.png`).

CITED: dev/session-handoff.md's "a stub harness can pass over the very defect it names" warning
(2026-09-23 zoom-control incident) is what made the mutation check (run harness on pre-fix SHA)
necessary here rather than trusting a green run on the branch alone.

SPECULATION: the mid-session orchestrator correction said Tom himself settled item 5 ("Step 1
already opened on your location: I think that is right") -- not independently verified with Tom,
relayed as given.

# Perry journal — feat/row-paste, 2026-09-26

OBSERVED (verified live against branch a7e9a246, will decay): `paneSelSet()` (js/looped-network.js:23262)
clamps r to `Math.min(rows.length-1, r)`; `paneSelBox()` resolves aId/fId against existing row IDs
only (paneIndexOfId). So on a non-empty table, box.r0 is always an EXISTING row's index — there is
no selection state representing "one past the last row". Confirmed by a direct node repro
(script at scratchpad/perry-append-check.js): 3 existing junctions A,B,C; select C; paste 3 new
rows D/E/F (no repeat of C's own data) -> result: junction C is GONE, replaced in place by D
(id renamed, position overwritten to D's pasted x); only E,F are net-new. created:2, but the
table lost C's identity entirely. This is exactly the builder's own confession in the task
handoff, and it is NOT exercised by dev/lpn-spike/pane-row-paste-harness.js — every harness case
that "covers" an existing row deliberately RE-TYPES that row's own current values as the first
pasted line (see harness lines ~137-139, comment "so the block covers C and runs past the last
row"), which papers over the destructive gesture rather than testing the ordinary case of a clerk
who just wants to add 3 rows to a full table.

OBSERVED: allIds() pools nodes+links+labels+customers in one namespace (js/looped-network.js:47032),
pre-existing app-wide rule, not new to this branch. Net1.inp genuinely has junction "10" and pipe
"10" (dev/water-network-examples/Net1.inp). Harness §8 confirms and documents this: pasting Net1's
own pipe sheet verbatim is refused whole, naming rows 2-6 as ID collisions with the junctions
already pasted. Harness explicitly frames this as "the finding this section exists to record",
so the builder disclosed it deliberately, not by omission.

OBSERVED: ran dev/lpn-spike/pane-row-paste-harness.js under flock — 69/69 pass, no failures. Vertex
cell format matches dev/agents/data-entry-clerk/task-610-vertex-cell-spec.md exactly (n/n/n/n
pairs, whole-cell refuse-or-commit, comma rejected, lat/lon public order on geo project, x/y on
grid, header states the order). One-paste-one-undo confirmed (400 rows -> one snapshot, one
Ctrl+Z removes all 400). 400-row paste into an empty table measured 2663 ms in the Node/jsdom-style
stub — real Chrome timing not measured here (UNVERIFIABLE FROM HERE).

No keyboard path (Enter/Tab/Arrow at the last row) creates a row either — paneHandleKey navigation
uses the same clamped paneSelSet, confirming paste is the ONLY door and the append-destroys-a-row
finding is not sidesteppable by any other gesture.

# Perry journal, second pass — feat/row-paste, head f312278b, 2026-09-26

OBSERVED (real Chrome, headless, driven via CDP through dev/lpn-spike/browser-drive.js against a
plain `php -S 127.0.0.1:8119` instance serving the worktree, since the Apache vhost for 8119 in
ports.conf was never reloaded into the live Apache config): loaded Net1.lwn (junction 10 + pipe 10
already present), Junctions pane.

CONFIRMED — original repro (A,B,C append D,E,F, existing rows byte-identical): armed the table via
the cell context menu's "Paste as new rows", fired a real DOM `paste` ClipboardEvent (real
listener, real code path — see the Ctrl+Shift+V finding below for why this substitutes for OS
keystrokes) with 3 new junction rows. Before: 9 rows ids 10,11,12,13,21,22,23,31,32. After: same 9
first, then NEW1,NEW2,NEW3 appended. `appendArmed` class was present before the paste and gone
after — the table disarms itself once used.

CONFIRMED — ordinary paste never overwrites silently: standing on an existing row (id "10") and
firing a plain paste with a different ID produces the dialog "1 IDs don't match. Paste anyway?"
rather than a silent overwrite — this is the R-side of the very defect my first review found.

CONFIRMED — rename-then-overflow order and wording, in a real rendered dialog, not the jsdom
harness: pasted 11 differently-IDed rows onto a 9-row table. Dialog 1: "9 IDs don't match. Paste
anyway?" [Paste/Cancel]. Clicking Paste raised dialog 2: "This paste has 11 rows, and 9 of them fit
in the table. Add the other 2 as new rows at the bottom?" [Add 2 rows / Paste only the 9 that fit /
Cancel] — exact wording Tom asked for, exact order (rows judged first, is-it-an-overflow second).
Add 2 rows landed all 11 renamed IDs; one Ctrl+Z (dispatched as a JS KeyboardEvent against the
app's own document-level `ctrlKey && key==='z'` listener — legitimate, since that is app code
reading the event, not a native browser command) restored the original 9 rows and IDs exactly.

MISSED — a node and a link both "10": Find does not tell them apart. Searched
`Everything.ID equal to 10` on Net1 (its own junction 10 and pipe 10). Real rendered results box:
"2 found. Click one to go to it." with both result rows' visible text being the bare string `"10"`
— nothing on screen says one is the junction and one is the pipe. Traced to
`js/looped-network.js` `findResultRow()`: `row.textContent = ... c.el.id + (... findState.prop ===
'id' ? '' : ...)` — when the search property is literally ID (the exact case a shared-ID collision
produces), the group-distinguishing half of the label is suppressed, leaving two identical rows. A
person who pastes J1/P1-style same-ID data (which Tom explicitly ruled in) and then goes looking
for "10" cannot tell which result is which without clicking through both. This sits squarely on
Tom's own named risk ("a node and a link both '10' then Find ... tell them apart") and is not
covered by dev/lpn-spike/pane-row-paste-harness.js, which never drives the Find UI at all.
UNVERIFIABLE FROM HERE past this: whether the two rows land on visually distinguishable map
symbols/labels once clicked, and whether the .inp export keeps them apart on the page (the .inp
format itself keeps [JUNCTIONS] and [PIPES] in separate sections by construction, so export is very
likely fine, but I did not get a clean read on the Properties popup selector to confirm click-through
selection targets the right element each time — a person should click both "10" rows and check the
status/property box names the right element type each).

UNVERIFIABLE FROM HERE, and worth Tom's own attention rather than mine: whether Ctrl+Shift+V
"really works" as a physical keystroke in a real (non-headless) Chrome. I could not settle this
from here at all: CDP's `Input.dispatchKeyEvent`, sent with real modifier bits against a real
focused `<input>`, does NOT deliver a native `paste` DOM event in this headless Chrome even for a
PLAIN Ctrl+V on a bare `<textarea>` with real clipboard content (control test: 0 characters landed).
That is a ceiling of the measurement tool, not evidence the feature is broken — but it is also not
evidence it works. The armed-Ctrl+V path (arm via menu, then the ordinary browser paste event) is
the one Tom is more likely to actually use day to day and is unaffected by this gap, since it needs
no native key interception at all, only the same `paste` event the mouse-menu route needs. Ctrl+Shift+V
specifically still needs a real keyboard on a real desktop Chrome window to settle.

CONFIRMED — armed-state visibility: right-clicking a cell shows "Paste as new rows  Ctrl+Shift+V"
in the menu; choosing it adds a real, visible notice text ("Press Ctrl+V to add the copied rows at
the bottom of this table. Press Esc to cancel.") measured non-empty and laid out (offsetWidth/
offsetHeight > 0) in the rendered page, plus a CSS class on the pane host. Escape clears the class.

CONFIRMED — 69/69 and 116/116 of dev/lpn-spike/pane-row-paste-harness.js pass against this exact
commit (re-ran it myself, not trusting the builder's own report of green). It covers the vertex
cell format, Net1 verbatim, the twenty-bad-IDs-one-notice case, node/link ID-sharing at the data
level, and one-paste-one-undo — none of that needed re-verifying by hand once I'd re-run it and
independently confirmed its overflow/rename/append findings against real DOM dialogs above.

SPECULATION: the Find defect above is a pre-existing `findResultRow()` behavior, not new code in
this branch — but this branch is what makes shared IDs a normal, encouraged outcome (Tom: "Junctions
and pipes can use same ID. Yes."), so the branch is what turns a previously rare cosmetic gap into
a routine one. Worth naming to Tom as a one-line follow-up regardless of whose branch owns the fix.

# Perry review, feat/label-gang-search R-290, 2026-09-26

OBSERVED: node dev/lpn-spike/label-merge-attribution-measure.js on current tree (091e58b9) gives
"drawing new, fit new, cap new: x2 49/7/199, x3 16/1/259" -- matches build agent's claim
72->49 giving up a value, hidden 7, 3x hidden 0->1.

OBSERVED: all 7 re-baselined harnesses (label-drop-order, label-prefix-acceptance, label-slide,
label-widen, label-width-cause, label-width-stability, node-shed) pass on current tree, 128
checks total, no failures.

OBSERVED: node-shed-harness.js lines 385-388, the build agent's own comment: floor lowered
9->6 "AND THE MUTATION NO LONGER FAILS IT ... This floor holds the count; it no longer tells
the two cascades apart on this view." Self-disclosed loss of discriminating power in that
harness, not hidden.

OBSERVED: js/lpn-collide.js line ~1838-1843: rescue budget explicitly "COUNTED IN OBSTACLE
TESTS, NOT MILLISECONDS ... Counted rather than timed so the same drawing always gets the same
answer." When exhausted, "the labels still waiting are dropped exactly as they were before the
rescue existed" -- clean fallback, not half-placed state, per code comment (not independently
fuzz-tested for determinism across repeated runs in this session -- ran out of time budget).

OBSERVED: commit 091e58b9 gates labelRescueWork() to 0 while fitMeasuring, then reshedNow()
once after settleLoop -- self-consistent with "no rescue during zoom-to-fit" claim.

UNVERIFIED: did not independently time a real browser Novato 2x pass / Net3 fit branch vs
master (budget ran out); only the node-harness "content pass" ms printout (2258 ms x2, current
code) was checked, which is same order of magnitude as the claimed ~2.5 s but is not a browser
wall-clock measurement.

UNVERIFIED: did not visually confirm in an actual rendered Chrome tab that Zoom to fit lands on
the same view as master's, or that nothing looks worse on the map (labels, symbol sizes) --
no browser session was opened this pass, only Node DOM-stub harnesses.

# Perry review, feat/symbology-label R-326..R-334, 2026-09-27

Served the worktree myself: `php -S` docroot = worktree's PARENT (not a symlink), `flock
/tmp/engcalcs-browser.lock` held for every Chromium run, via dev/browser-pass's own
lib/env.js+lib/session.js reused directly from ad hoc scripts (not through run.js). Killed the
server after each script exited; confirmed no leftover `php -S` process at the end.

OBSERVED (MISSED) -- the Decimals box in an OPEN Settings panel does not live-update on a unit
change, though the underlying data does. Real Chrome: opened Settings > Link labels, Flow row
read decimals "0" (gpm). Switched the Flow unit to MGD via the units strip, confirmed
"Non-destructive" on the real reinterpretation dialog. The Decimals input for Flow, still on
screen, stayed "0". Closing Settings and reopening it showed "3" -- the correct value per R-328's
own worked example (gpm->MGD, 0->3) -- proving `followUnitDecimals()` ran correctly but
`afterUnitChange()` (js/looped-network.js ~38439) never repaints the currently-open Labels list's
decimals spinners, unlike the "Use units" After boxes, which DO live-refresh via the tracked
`useUnitsBoxes` array in the same commit. A person testing R-328 by watching the panel while
switching units -- the natural way to test it -- sees a stale, wrong-looking number.

OBSERVED (MEDIUM, harness bug the branch introduced) -- dev/browser-pass/specs/labelcols.js
throws when run against this branch: `git diff master...HEAD -- dev/browser-pass/specs/labelcols.js`
shows the build agent added `lpn_labels_customer_fields` to `LISTS` and wrote an `isField` filter
meant to skip the Customer list's trailing note/zoom-limit rows -- but the filter runs only
*after* `rows.map()` has already dereferenced `row.children[0].textContent` on every row,
including the note div (0 element children, text-node only), which throws
`Cannot read properties of undefined`. Ran it myself: `flock /tmp/engcalcs-browser.lock node
dev/browser-pass/run.js labelcols` -- 40/41 checks pass (Node and Link lists both get full
pixel-alignment coverage), then the section throws and is counted as 0/1 sections completed. So
the claim "six columns, pixel-aligned, on every list, in real Chrome" is verified for Node and
Link but NOT for Customer -- nobody's automation actually finished checking Customer's heading
alignment. I independently confirmed Customer's STRUCTURE by hand (6 rows: ID, Description, Tag,
Base demand, Number of services, Demand; each row holds the right input count, e.g. 7 for a
numeric row with a decimals spinner, 5 without) but did not re-derive the crashed spec's own
sub-pixel alignment check for that list.

OBSERVED (MEDIUM, leak, mostly pre-existing but now covers new fields) -- a new project inherits
the PREVIOUS project's label customizations rather than Tom's table defaults, which CLAUDE.md's
lpn_ settings section states as a rule ("A new project gets hard-coded defaults"). Real Chrome:
unticked "Use units" for Length in one project (leaving its own After text), then called
`a.newProject('us')` (File > New project > Blank project, the real menu path) -- the fresh
project's own Length row opened with Use units UNTICKED, inheriting the previous project's
choice rather than the CSV's US default (ticked). `git blame` traces `labelSettings =
inheritedLabels` in `newProject()` to e4fc5c5ce, 2026-07-31 -- predates this branch, so the
inheritance mechanism itself is not new. What this branch changes is scope: Use units and Show
order are new fields inside the same `labelSettings` object that mechanism copies wholesale, so
both now leak into every new project exactly like every older label setting already did. Worth a
sentence to Tom either way: the rule in CLAUDE.md and the shipped behaviour disagree, and this
branch is the one that just added two more things riding the disagreement.

OBSERVED -- the Settings index keeps a sixth "All" entry (`lpn_set_sub_nodeLink`) beside Tom's
five (R-333: "Node labels, Node colors, Link labels, Link colors, Customer"). Read via
`page.evaluate` on the real rendered `#lpn_setbox_index` nav: entries are Node labels, Node
colors, Link labels, Link colors, Customer, All, then Map and page's own group. Tom named five;
this is a sixth. It holds the "both kinds at once" controls (from the code's own comment above
the section), so it may be a deliberate, defensible carry-over rather than an oversight -- but he
did not ask for it and should say whether it stays.

CONFIRMED -- real touch tap (Playwright `hasTouch:true, isMobile:true`, 390x844, `.tap()` on a
real element handle) on a Decimals box selects the ENTIRE value and is `type=text
inputmode=numeric`: measured `selectionStart:0, selectionEnd:1` on a one-character "0" (R-330).
Also confirmed `matchMedia('(pointer: coarse)').matches === true` under this emulation, so the
touch code path is the one actually exercised.

CONFIRMED -- "Use units" toggle, real Chrome, Link labels: Length row opens ticked, After box
disabled, showing "'" (US) — matches dev/symbology-defaults.csv exactly (Before empty, After
US=`'`). Switching the length unit ft->m (through the real reinterpretation dialog, Non-
destructive) updates the still-ticked After box live to " m", disabled stays true. Diameter
row same, in->mm live-updates to " mm". Unticking Length's Use units box makes the After box
editable, keeps "'" as ordinary text, and a later unit change on a DIFFERENT untied row's own
unit leaves that typed text alone.

CONFIRMED -- Settings index has all five of Tom's named entries in his order (Node labels, Node
colors, Link labels, Link colors, Customer) and each button's `data-sub`/`data-sec` jump lands
within 60px of the pane's own top after a real click (measured `getBoundingClientRect()` before
and after).

CONFIRMED -- no em dash in any English string this branch's diff touches: `git diff
master...HEAD -- lib/lang.ec.en.php | grep '—'` returns nothing.

CONFIRMED -- re-ran dev/lpn-spike/symbology-table-harness.js myself (not trusting the build
agent's own report): every section passes, including "every gallery example opens on the same
table" for all 7 .lwn examples against dev/symbology-defaults.csv, "every showable property has a
Show order and a Drop order" for node/link/customer under all three quality modes, and the touch
number-box behaviour (6b) -- though 6b's jsdom version only checks the `inputmode`/class
attributes exist, not an actual focus-then-select measurement, which is why I re-verified that
part by hand in real Chrome above rather than trusting the jsdom pass alone.

UNVERIFIABLE FROM HERE -- whether the 7 gallery examples LOOK sane once opened (label overlap,
crowding, anything a person's eye catches that a position number would not) -- I did not open
each example and look, only confirmed via the harness that the CSV's Show?/Before/After/decimals
values are transcribed correctly into each file's effective label set.

UNVERIFIABLE FROM HERE -- Tom's R-075 acceptance test (adding "12345678" to a node's ID must not
move or hide any label) against this branch's node-ID-drops-early change (R-326 gives node ID its
own Drop order of 2, very early — previously it likely could not be dropped by value at all,
only a whole label could vanish). I did not have time this pass to reproduce the original R-075
repro on Net3 and diff it against master's label positions/hidden count. This is the one item
here closest in shape to the two 2026-09-19 failures this seat exists to catch (a change that
explains itself as safe rather than being measured), and I did not get to measure it -- flag it
to Tom directly rather than pass it through unverified.

SPECULATION -- the labelcols.js crash and the Customer-list note-row's "0 element children, text
node only" shape both predate this branch (the note div was built the same way before); what's
new is only that this branch is the first to point the automated pixel-alignment spec AT the
Customer list at all, so the pre-existing DOM shape and the new coverage collided for the first
time here.

---

## 2026-09-27 — feat/quality-settings (R-321..R-324), head d945719a

OBSERVED: `git merge-base dbbb2ce7 d75a944c` = `72b9086c` -- d75a944c's parent is NOT master's
tip. Diffing `dbbb2ce7..d75a944c` directly (two divergent commits) prints an unrelated-looking
CSS diff (placement-wizard drag bar, backdrop opacity var) that is an artifact of comparing
across the fork point, not a real change on this branch. The honest diff is
`dbbb2ce7..d945719a` (current head, master already merged in): 7 files, no CSS, exactly the
Quality panel plus its harness and docs. Recorded so nobody re-panics over the same comparison.

OBSERVED: `node dev/lpn-spike/quality-settings-harness.js` on this worktree -- all checks pass
(order, tolerance/diffusivity box+export+engine-input, chemical/mass-units split+export,
wall-unit-by-order in Settings/Library/Tables, SI length unit).

OBSERVED, mutation test: copied the same harness onto a worktree of dbbb2ce7 (pre-fix) via
`git worktree add --detach ... dbbb2ce7` -- it fails hard and early: parameter order reads
`none,age,trace,chemical` (R-321's actual defect), then a `TypeError` on the tolerance box
because it does not exist yet. The harness is not decoration.

OBSERVED, node stub, SI + order 0 (a cell the shipped harness does not cover): wall coefficient
unit reads "mg/m²/day" -- sensible, matches R-324(1)'s "mass/area/time" under SI.

OBSERVED, node stub, Net1/Net2 unedited import -> export: `[OPTIONS]` block byte-identical
including `Diffusivity 1.0` / `Tolerance 0.01` carried verbatim (not renormalized to `1`/`0.01`
etc). Net3 (Trace) confirmed byte-identical via the existing
`inp-roundtrip-net3-harness.js` (1229/1229 tokens). Editing Net2's mass unit after import
(`Fluoride mg/L` -> `ug/L`) reaches the exported `.inp` as `Fluoride ug/L`; an untouched import
still exports `Fluoride mg/L` unchanged.

OBSERVED, real headless Chromium via `dev/browser-pass/lib/env.js` + `Session`, flock'd, at
desktop width: Quality parameter select order is exactly None/Chemical/Trace/Age; the Chemical
section shows rows in order Chemical, Mass units, Quality tolerance, Relative diffusivity, Bulk
reaction coefficient, Wall reaction coefficient, Bulk/Tank/Wall reaction order, Limiting
concentration, Roughness correlation -- Mass units dropdown is exactly `mg/L, µg/L`; Wall
reaction order's tip reads Tom's R-324(2) sentence verbatim, char for char.

OBSERVED, same session, ROW-SCOPED element selection (found the input inside the `.lpn-set-row`
whose own label span reads "Chemical", not the first blank `input[type=text]` on the whole
Settings box -- the box renders every section's fields at once, ~90 text inputs, so a
loosely-scoped query silently grabs an unrelated field): typing "Chlorine" into the real
Chemical name box and tabbing out persists `"chemical":"Chlorine mg/L"` to the saved project
(localStorage), and afterward the Junctions Tables tab heading reads "Chlorine concentration
(mg/L)" and Find's Junction-scope property list offers "Chlorine concentration" -- both R-323(3)
claims CONFIRMED live in a browser, not just in the node harness.

**A false alarm worth recording against my own method.** My first two passes at this used
`document.querySelectorAll('#lpn_setbox_content input[type=text]')[0]`-style selection (first
match by a placeholder filter) rather than row-scoped selection, and it silently edited some
*other* settings field. That produced an apparent defect -- "the name box shows Chlorine but
the Tables heading still says plain Concentration, and localStorage never gains a `chemical`
key" -- reproduced identically across three independent scripts, which felt like confirmation.
It was a bug in the harness, not the product: the loose selector never touched the real
Chemical box at all. Row-scoped selection (found the row by its own label text, then the input
inside that row) reversed the finding completely. Recorded because it is exactly the trap this
seat exists to catch in someone else's work, and I nearly shipped it against my own.

OBSERVED: no em dash in any of this branch's new English strings (`lib/lang.ec.en.php` diff
`dbbb2ce7..d945719a`); every pre-existing em dash elsewhere in the file predates this branch.

UNVERIFIED: the Quality panel's layout at phone width (360 px). The Settings toolbar button is
not reachable at 360 px viewport in this headless setup -- `toolbarClick('Settings')` times out
waiting for a visible "Settings" button, meaning it has gone into whatever overflow mechanism
the toolbar uses below some breakpoint, which this session did not chase further. This is a
property of the toolbar generally, not something this branch touches, but it means I could not
personally look at the Quality section's row layout on a narrow screen. **A person should open
Settings > Quality on an actual phone-width window (or a resized desktop browser) and confirm
the rows read cleanly** -- row labels, the Mass units dropdown, and the two small text boxes.

VERDICT

R-321 (parameter order None/Chemical/Trace/Age): CONFIRMED, live browser + harness + mutation
test.

R-322 (Quality tolerance / Relative diffusivity boxes): CONFIRMED, live browser (rows present,
EPANET's own names) + harness (blank-is-a-state export/engine-input behaviour, Net1's stated
0.01/1.0 carried verbatim on import).

R-323 (Mass units dropdown, chemical name optional, "{chemical} concentration" in
Properties/Find/Tables): CONFIRMED for Mass units, Tables and Find, all in a live browser. Did
not independently open the Properties popup on a node (ran out of budget after the false-alarm
detour) -- UNVERIFIED FROM HERE specifically for the Properties popup row, though it reads off
the same shared `qualityLabel()` function proven correct for Tables and Find, and the code
comment names it as the same resolver.

R-324 (wall coefficient unit follows wall reaction order; corrected tip text): CONFIRMED, live
browser for the tip's exact wording, and harness + node-stub spot-check for the unit switch
(ft/day, mg/ft²/day, µg/ft²/day, m/day, and the untested-by-the-shipped-harness mg/m²/day cell).

No other findings. This is a well-built, well-tested branch; the one genuine gap is the phone
layout, which nobody in this pass could reach.

---

# Perry review, feat/row-paste R-308..R-312, 2026-09-27

Reviewed commit 1631a562 (round head, on branch head d7e6084b) against dev/tom-review-queue.md
R-308..R-312. Served the branch myself with `php -S` (docroot set to the worktree's own parent so
`/engcalcs/...` resolves without a symlink -- a symlinked docroot made Looped-Network.php silently
render the SUITE HOMEPAGE instead, 200 OK, no error, an hour lost to it; noted here so nobody repeats
it), drove real headless Chrome through dev/lpn-spike/browser-drive.js under
flock /tmp/engcalcs-browser.lock, and ran the committed Node harnesses.

CONFIRMED -- R-310 (headings on an unselected copy), the sharpest one, because it is a real
regression test, not decoration: ran dev/lpn-spike/pane-select-harness.js on this commit (75/75
pass, "Ctrl+A selects every cell, so the copy is the four rows and NO heading"), then re-ran the
SAME (copied) harness against the pre-1631a562 tree in a second worktree at
1631a562^ -- it FAILS there ("Ctrl+A selects every cell... 5" and the first line carries the heading
words), so the test genuinely discriminates old from new code rather than passing on both.

CONFIRMED -- R-308 (Text table location columns), on the real Novato example loaded through the
actual file-load path (not a guessed-frame addText() call, which I tried first and got a bogus
Web-Mercator double-transform for my trouble -- see SPECULATION below): real Chrome, Text table
headers read "ID|Latitude|Longitude|..." and the LAKE row reads 38.125264 | -122.607554, exactly
the file's own lat/lon (lat first, per CLAUDE.md's public-order rule) -- OBSERVED directly in a
rendered page, not inferred. Wrote an ad-hoc Node check (not committed) that loads the same file
through applySaved()+refreshAllFromDocument() and drives paneWriteCellText()/undo() on the
production functions: typing a new latitude into the Text's own cell moves it (lb.y changed,
verified against a FRESH doc reference after undo -- the first pass falsely failed because I read
a stale `doc` closure, a bug in my own script, not the product), and Ctrl+Z-equivalent undo()
restores the original 38.125264 exactly. 10/10 on that check.

CONFIRMED -- R-311/R-312 (Help, Notes rows), read straight off the server-rendered HTML with curl,
no browser needed: both rows appear verbatim in the two `lpn-notes-table`s exactly as Tom typed
them ("Ctrl+Shift+V | Paste as new rows at end of table." and "Paste as new rows at end of table |
Right-click, ⋮ menu in heading top right corner, or Ctrl+Shift+V"). dev/lpn-spike/help-menu-harness.js
also passes (80/80) and pins the row counts (7 and 11) so a future edit that drops either is loud.

CONFIRMED -- R-309 (rename), in a REAL Chrome on a loaded project: a junction cell's right-click
menu reads "Paste as new rows at end of tableCtrl+Shift+V" and the heading's own ⋮ menu reads
"Paste as new rows at end of table". Tom offered three alternate wordings and got a fourth
("at end of table") built from combining two of them -- not a defect, since he offered options
rather than dictating one, but worth a one-line flag: he has not seen this exact final wording
and may want to bless it explicitly rather than have it inferred.

CONFIRMED -- the dashed-line indicator he praised ("I really like the dashed line clarifying
indicator") is untouched by this round: css/engcalcs.css:2316 `.lpn-pane-appending
.lpn-pane-table { outline: 2px dashed #0645ad; }` predates this commit. Armed it live in Chrome
from both the cell and heading menus and read the computed style back: `outline: dashed
rgb(6, 69, 173)`, `lpn-pane-appending` class present both ways -- his compliment still holds and
needed no work this round.

MISSED nothing found in the code itself. LEAK CHECK: the new Text coordinate write
(setLabelCoordAxis()) is Base-owned like size/justification (bypasses scenario overrides on
purpose, matching the existing paneTextCols() comment) and goes through the SAME generic
paneCommitCell() -> saveUndoSnapshot() -> c.set() path every other coordinate column uses, so
undo is not a new mechanism for this column -- it rides the one everything else already trusts.
Checked for the R-027/R-054-shaped failure (a change escaping its declared scope) specifically on
paneCopyTsv(): the heading-drop is scoped to whole-table copies only (paneIsHeadingLine(), the
PASTE side, still recognizes an external heading row like Net1's own -- ran
dev/lpn-spike/pane-row-paste-harness.js, 116/116, including its own "a real exported network...
pasted table by table" case) -- nothing in the paste path assumes a heading is always present or
always absent, so dropping it from OUR copies does not touch foreign-data import.

UNVERIFIABLE FROM HERE -- whether Ctrl+Z, pressed with an actual keyboard on the Text table's new
coordinate cell in a REAL (non-headless) Chrome, visibly moves the pin/label back on the map. I
confirmed the underlying function is correct (see above, Node-level, production code, real file),
and confirmed the Junction/Customer tables' identical coordinate-write mechanism is long-shipped
and trusted, but I could not get a live headless click+type+Enter+Ctrl+Z sequence to commit through
CDP's synthetic input on this specific cell (three escalating attempts: DOM dispatchEvent, then
Input.dispatchKeyEvent with real modifiers, then a real mouse click first) -- consistent with the
Ctrl+Shift+V ceiling noted in an earlier review here, and likely the same headless input-delivery
gap rather than a real defect, but I did not prove that; a person should type a new latitude into
the Novato "LAKE" Text's own Latitude cell, press Enter, then press Ctrl+Z, and watch the note.

SPECULATION: a geographic project's Text/Node x/y are NOT raw latitude/longitude in memory -- they
are Web-Mercator-with-a-sign-flip, and outwardY()/inwardY() are the only door between that and the
lat/lon a person types or reads. I worked this out empirically (mercLat(-38.125) = -35.588,
matching my own wrong test output to six figures) rather than reading a single comment that states
it plainly; worth a doc note somewhere for the next person who tries to fabricate a label position
by hand instead of loading a file, since it costs about the hour it cost me.

---

## feat/symbology-label R-346/R-347/R-342, 2026-09-27, 1701e62b

CONFIRMED (R-346, OBSERVED, real Chrome via dev/browser-pass, labelcols spec, 69/69) -- Node
labels, Link labels and Customer all read Bef./Aft. headings with Use units sitting after Aft.,
in that order, on every row measured, including the ID row's spacer and the narrow-screen
(<24rem) stacked layout Tom's "phone width" question was about. No leak into the fourth/fifth/
sixth columns (Decimals/Show/Drop), which stayed exactly where R-326..R-331 put them.

CONFIRMED (R-347, OBSERVED, real Chrome, ad-hoc script against the Settings box DOM, not a
committed spec) -- a fresh US project: Link labels' Length row opens with "Use units" UNTICKED
and its After box literally contains `'`; Diameter opens UNTICKED with `"`. A fresh SI project:
both open TICKED (After box disabled, showing " m" / " mm"). Read the actual checkbox.checked and
input.value off the live DOM, not the source. Matches Tom's words exactly: "Length and Diameter
for US projects should have ' and ", not 'Use units' ticked."

CONFIRMED (R-342, OBSERVED, real Chrome + the build agent's own node harness
new-project-inherit-harness.js, 17/17) -- New Project with the SAME units as the open project:
a hand-ticked Length "Use units" box (against its own US default of unticked) survived into the
new project, live in Chrome, not just in the stub. New Project with Length's unit CHANGED (ft to
m) while nothing else changed: the tick reset to the metre default (ticked) -- the narrow,
per-field reset the build agent described, not a wipe of the whole project. The node harness
additionally covers what I did not re-drive live (idPrefixes, decimals, customerMaxWidth,
a Pressure-only change leaving Length untouched) and passed; I did not distrust it enough to
re-drive all of it in a real browser given it exercises the same non-DOM object-copy code the
DOM-level tick already confirmed behaves correctly.

JUDGEMENT CALL, not a defect -- the build agent flagged its own reading of R-342 as narrower than
a literal parse of "Otherwise a new project gets built-in defaults," which read alone could mean
"if ANY unit differs, revert EVERYTHING to built-in, not just the changed unit's pieces." I think
the shipped narrow reading is the better one: Tom's own closing sentence in the same message --
"The party line is that new projects follow current project as much as they can" -- only makes
sense under the narrow reading (an all-or-nothing wipe on the first mismatched unit is the
opposite of "as much as they can," and would mean changing an unrelated family like Age units
silently drops a person's ID prefixes and colour choices). But this is a genuine ambiguity in his
own prose with real stakes (surprise data loss vs. surprise carryover), and only Tom can rule
definitively which he meant -- worth him saying so explicitly rather than this holding as inferred.

UNVERIFIABLE FROM HERE -- whether the rendered MAP label (not the Settings-box preview, which I
did confirm) for Length/Diameter looks right by eye on an opened example. I tried to drive this
in real Chrome (turn on the Length label, sample rendered label text on Net1-US and the SI Basic
network example) and got empty samples both times -- my selector for the rendered label text was
wrong, not a defect I can pin on the branch; I did not have time to find the right one this round.
A person should open "Basic network, gpm (US)", turn on a pipe's Length in Settings > Link labels,
and confirm the label on the map itself shows a plain number with a trailing `'`, then repeat with
"Basic network, L/s (SI)" and confirm it shows " m".

LEAK CHECK: labelUnitMark() is now the single source both labelTableDefaults() (which sets the
tick) and labelUnitSuffix() (which decides what's printed) read, replacing two independent copies
of the ft/in special case -- so the tick and the printed mark cannot drift out of sync with each
other the way two separately-maintained conditionals could. resetUnitBearingDefaultsFor() is
scoped to the three named defaults fields, the length-only customerMaxWidth, and useUnits rows
whose OWN unit selector is in changedSelectors -- I read the loop and it does not touch decimals,
show/drop order, colours, or any field outside LPN_LABEL_FIELD_UNIT, matching what CLAUDE.md and
dev/unit-rulings.md now say.


# Perry review, feat/quality-settings R-349/R-350, 2026-09-27 (commit 97a36cef)

Reviewed 016576a4 ("R-349/R-350: link concentration everywhere a node has it; Source type
disables blank") against R-349 ("Node labels settings, Find, and Table has it, but I don't see
Concentration for Link or in Properties... incomplete execution") and R-350 ("Source type
should default to none... disable if Source quality is blank").

METHOD: ran dev/lpn-spike/quality-settings-harness.js (production functions via
dev/lpn-spike/lpn-dom-stub.js, not stubs of the claim itself) -- CITED all-pass, then copied the
same harness file to a worktree checked out at the immediate parent of the fix (d75a944c, one
commit before 016576a4) and re-ran it there: it throws (`Cannot read properties of undefined
(reading 'replace')`) partway through the R-349 section, proving the harness genuinely
discriminates old from new code rather than passing on both. Ran dev/lpn-spike/inp-roundtrip-net3-
harness.js and dev/lpn-spike/quality-net3-harness.js: Net3 unedited import->export is still 1229
tokens, 1229 byte-identical, 0 different.

Then drove REAL headless Chrome (dev/lpn-spike/browser-drive.js under flock
/tmp/engcalcs-browser.lock, several throwaway scripts, not committed) through the actual production
UI end to end on the shipped EPANET Net3 example: opened it from the real gallery card, opened
Water > Settings > Quality, selected "A reactive chemical" in the real <select>, typed "Chlorine"
in the real Chemical name <input>, pressed the real Calculate button
(`#lpn_toolbar_run`), then:

CONFIRMED live -- the Node AND Link Symbology "Color by" lists both read "Chlorine concentration"
/ "Average Chlorine concentration" the instant the name was typed (this was already true for the
node half; the link half is new and confirmed here too, since Tom's (3)(a) mentioned "Table" but
this shows the coloring legend followed too).

CONFIRMED live -- the real Pipes table (`#lpn_pane_pipes`, opened via the real `#lpn_pane_btn` and
`#lpn_pane_tab_pipes` buttons) has a column headed exactly "Average Chlorine concentration (mg/L)",
sitting beside "Reaction rate (mg/L/day)" as the build report claimed.

CONFIRMED live -- real Find (`#lpn_find_popup`), scope set to "Pipe" via the actual <select>, "What
to search" > Property lists "Average Chlorine concentration" as a choosable property -- the exact
row R-349 said was missing.

CONFIRMED live, and the sharpest check of the round -- used a real Find lookup (scope Pipe, ID
contains "10") to select "Pipe 101", clicked its result row (a real `.click()` on the actual
production row, not a synthetic hit-test guess), then dispatched a real PointerEvent
pointerdown+pointerup at the map canvas's own screen centre (`#lpn_canvas`, centred there because
Find's own `findGoTo()` recentres the view on the found element) to open the REAL Properties popup
through the page's own click-handling code, not a function called directly. The popup's own
`#lpn_popup_fields` now contains a `<label>` reading "Average Chlorine concentration (mg/L) ? 0.00"
between "Status" and "Reaction rate" -- exactly the missing row. (Flow/velocity/quality all read
0.00 because Net3's default has no Total run time set, which the box's own note says quality needs;
that is a property of the network settings, not of this fix, and orthogonal to the venue question
being checked.)

CONFIRMED live -- R-350, on a real junction (Find scope Junction, "Junction 10", opened
synchronously the same way a real node click does): BEFORE typing anything, the real Source type
`<select>` in the popup is `.disabled === true` and reads value `""` (options list starts with
"None"), while Source quality is blank -- exactly Tom's "disable if Source quality is blank... it's
ignored if Source Quality is blank." Typed "1" into the real Source quality `<input>` and dispatched
its own `change` event: the Source type select became enabled and read "CONCEN" (EPANET's own
default), live. Cleared the Source quality input again: Source type went back to disabled/blank.
Three real state transitions, all through the popup's own DOM and its own event listeners, none of
it called directly.

CONFIRMED at the harness level only, not independently reproduced live -- the SAME claim for a pump
and a valve (Tables column, Find row, Properties popup row). The harness drives the identical
`paneColLinkQuality()`/`linkQualityResultRow()`/`linkQualityLabel()` functions Chrome uses for a
pipe, with no type-specific branch in that code path, so the risk of a pump/valve-only defect is
low, but I did not click a pump or valve popup open in a live browser this round: my Find query for
Net3's two real pump IDs ("10", "335", confirmed against the shipped .lwn's own JSON) returned
"Nothing matched" for a query that should have matched "10" the same way the junction and pipe
queries did, and I could not diagnose why inside this round's budget -- most likely my own test
script rather than the product (the identical scope+property+condition+value recipe worked for
Junction and Pipe moments earlier in the same session), but I did not prove that either way.
UNVERIFIABLE FROM HERE: open a pump's Properties box in Net3 under a chemical run and read for an
"Average {chemical} concentration" row between Status and the bottom of the box.

LEAK CHECK: `paneColSourceType()`'s `choices(n)` only prepends the "None" option `when (n &&
!hasSourceQuality(n))` -- so the same column definition never grows an extra option on a NODE that
already has a stated source quality, and the harness's own check 6 confirms the Tables column and
the popup select agree on both the disabled state and the option list for both cases. No other
column reads `hasSourceQuality()`, so this is contained to the one control R-350 named.

No further findings this round -- both R-349 and R-350 are what Tom asked for, measured rather than
argued, in the harness, in Net3's byte-identical export, and in a real running Chrome.
## 2026-09-27 — feat/table-width (head 615c514a)

OBSERVED (real Chrome, headless, via dev/lpn-spike/browser-drive.js against a throwaway
`php -S` on the worktree, `flock /tmp/engcalcs-browser.lock` around every run): the initial
column-width rule (a)/(b) itself works as specified. Injected a long Description ("A very
long pipe description...", ~95 chars) into Net3 pipe 20 and two new vertices into pipe 40,
reloaded fresh (so `paneColInitialEm`'s cache saw the content at first render): Description
column opened to 597.9px / clientWidth==scrollWidth (no clipping); an empty Description
column elsewhere opened only to 48.4px, matching the heading-word-split floor for
"Description" (11 chars, split). Net3 (92 junctions, 117 pipes, etc.) and
Net3-Novato-CA-World.lwn both show ZERO overflowing cells (scrollWidth>clientWidth) across
every populated table — no one-character-wide columns, the R-027 failure mode did not
recur here. ID column centered on screen AND in the real print path (clicked
`lpn_pane_print`, built `#lpn_print_area`, emulated print media): `text-align: center` on
both th and td of `.lpn-pane-col-id`. Vertices cell reads `26.24/9.825|28.24/10.825` — no
spaces, matches the build agent's claim and Tom's own suggested shape. Old flat
`10/20/30/40` typed into a Vertices cell parses, and after a table refresh redisplays as
`10/20|30/40` — backward compatibility CONFIRMED, not just claimed. No new localStorage
key introduced (`git diff` shows only the pre-existing `LPN_PANECOLS_KEY` write).

OBSERVED, SEVERITY HIGH: the CSS change from `.lpn-pane-tight` (dragged columns only) to
plain `.lpn-pane-table thead th` (every column, always) makes ordinary undragged headings
break mid-word by default, visibly ugly, in English and worse in German. Screenshotted
both (see report). "Diameter (in)" renders as "Dia" / "mete" / "r (in)" on three lines;
"Roughness, C" as "Roug" / "hness" / ", C"; German's "Löschwasserbedarf" (fire flow) breaks
as "Löschwa" / "sserbedarf". The JS's own word-split-in-half heuristic (used only to
compute the WIDTH floor) does not correspond to where the browser's `overflow-wrap:
anywhere` actually breaks the rendered text, so even the "clean 50/50 split" the rule
describes is not what appears on screen — this is a scope leak from "the ID column" (what
Tom asked to try) to "every heading in every table, in every language", which nobody asked
for and which is a visible regression from master's behavior (word-break was gated on
`.lpn-pane-tight` there — confirmed by reading git history at `1701e62b` on master).

Method note for a future review: `browser-pane-switch-probe.js`'s pattern (localStorage
seed of `lpn_project_<key>`, `lpn_pane` for tab), then `.lpn-tab-name` click to select the
adopted project tab, is the reusable recipe for driving Looped-Network.php from a probe
script without a stub. Print path is a DIFFERENT DOM (`#lpn_print_area`, built by
`printPaneTable()`) from the live pane — a screenshot or measurement of `#lpn_pane_pipes`
under `Emulation.setEmulatedMedia({media:'print'})` measures nothing; you must click
`lpn_pane_print` first to build the printable copy.

## 2026-09-28 — feat/selection-preview (head 25a3cf2a)

OBSERVED, node harness (`node dev/lpn-spike/selection-preview-harness.js`, re-run myself, not
trusting the builder's report): all 30 assertions pass -- hit-agreement with click for node/link/
label, silence outside Select mode and on touch, no hover on bare canvas, clearing on pointerleave
and on a mode switch, selected-beats-hovered CSS priority for node/link/label/customer, zero label
passes, rAF-throttling and silence during `drag`.

OBSERVED, real headless Chrome against the branch's own served preview (port 8128, confirmed by
`curl`ing `css/engcalcs.css` and finding `.lpn-hover` there before trusting the port), via
`dev/lpn-spike/browser-drive.js` under `flock /tmp/engcalcs-browser.lock`, real toolbar buttons
(`#lpn_toolbar button[data-tool="..."]`) and real `PointerEvent`s, never a function called
directly:

- **Net1** and **Net3-Novato-CA-World.lwn** (a real geographic project, OSM tiles loaded): hovering
  a junction, a tank, a reservoir, a pipe, a pump, a node label, a link label and a Text object all
  set `.lpn-hover` on exactly the element a click then selects (compared class-for-class), on
  both projects. `.lpn-hover` never appears over empty canvas, and CDP screenshot capture confirms
  the classes are real DOM state, not a stub artifact.
- Leaving the canvas (`pointerleave`) clears it: confirmed present after hover, absent after.
  A `touch`-typed `PointerEvent` never sets `.lpn-hover`, confirmed on the same node a mouse
  hover just marked.
- **Switching mode away from Select clears it**, confirmed against the REAL toolbar buttons
  (`data-tool="delete"` and `data-tool="vertices"`), not the language-key strings I first
  mistook for DOM ids: hover set (count 1) before the click, gone (count 0) immediately after,
  for both Delete and Vertices.
- Opening a real Properties popup (clicking the hovered element) leaves the popup's own class atop
  the map and the underlying `.lpn-hover` class is masked by `.lpn-selected` (same element, CSS
  priority) rather than removed by the click -- **harmless here because it is the same element**,
  but technically the class is not cleared just because a dialog opened; only the next pointer
  move (or leave) clears it. Low severity: I found no path where this produces a visible stray
  mark, but I did not try every dialog-opening route (menu-triggered Properties on an item other
  than the one last hovered).
- **Customer/meter and Valve**: NOT independently confirmed live. No shipped example carries a
  valve link. Adding a customer via the real toolbar (`add-meter`, two presses) worked, but its
  drawn circle is ~2px and physically covered by an overlapping node/pipe hit target at every
  point I tried, so my synthetic click kept hitting the node instead of the meter -- a z-order
  property of the app (customers draw below pipes, Tom's own design), not something I could
  attribute to hover specifically. The harness itself does exercise the customer/meter CSS-priority
  case (PASS), and `hoverTargetFromHit()` (the diff) branches on `d.cust`/`d.custhandle` with the
  identical shape as the node/link branches -- no per-kind special-casing exists in the code to
  leak from, which is the strongest evidence available short of a live click landing cleanly on
  one.
- Pan/zoom: dispatched a `wheel` event and a pointer drag on empty ground after hovering a node;
  the hover class stayed on the same (correct) element in both cases with no follow-up
  `pointermove` -- expected, since the class travels with the element through the SVG transform
  exactly as `.lpn-selected` does, not a leak.

UNVERIFIABLE FROM HERE: **the actual on-screen contrast** -- is the grey (`#78909e`) ring
visibly present against the pipe/node's own drawn color at a normal, not-zoomed-in view, and does
it read as clearly WEAKER than the blue (`#1976d2`) selected ring, the way Ida's brief asked?
A CDP screenshot I captured did not show it plainly at the page's default resolution -- Tom
should hover a junction and a pipe on his own screen and say whether he can tell hover from
"nothing" and hover from "selected" without squinting. Also unverified: dark/OS dark-mode
rendering of the map canvas itself (the repo's only `prefers-color-scheme: dark` rule touches the
example gallery card, not the map, so the hover color is unthemed either way -- worth Tom
confirming it still reads on his own OS theme). Also unverified: whether a native browser tooltip
or a label-drag handle visually fights the hover ring in a real mouse session (I found no CSS or
JS collision reading the diff, but this needs an actual cursor).

No LEAK found: `hoverTargetFromHit()` reads the identical dataset branches `selectFromHit()`
already used; the CSS `:not(.lpn-selected)` guard is present on every one of the five hover rules
added (node, link-halo, label, meter). `dev/branch-policy.json`'s one-line addition only lists the
branch for the merge-approval mechanism and touches nothing else.

Verdict: READY for Tom's browser pass, with two things worth his own five minutes rather than mine:
the contrast/visibility question above, and a deliberate hover-then-Properties-dialog check to see
whether he notices any stray mark (I found none, but did not exhaust every dialog-opening path).

## 2026-09-27 -- Task 690, feat/ctrl-enter (d0858ea8), Declan's Ctrl+Enter spec

MUTATION-TESTED (OBSERVED): dev/lpn-spike/pane-ctrlenter-harness.js is not decorative. Loaded the
pre-fix commit's js/looped-network.js (fc862fa5) through the harness's own dom-stub `mutate` hook
and re-ran the anchor-broadcast assertion: the keystroke is still claimed (`preventDefault()`
fires) but only the anchor row carries the typed value -- rows 0-3 stay at their old demand while
row 4 (the anchor) reads 99. The harness's own assertions go red on old code, not just green on
new. 54/54 on the current tree.

CONFIRMED (real Chrome, `dev/browser-pass/lib/{env,session}.js` served from this worktree) --
multi-row single-column fill: selected a 3-row Elevation block on Net1's Junctions table, typed
555 into the anchor, Ctrl+Enter: all 3 rows read 555, notice read "Filled 2 cells. 0 were not
changed.", selection markup (`lpn-pane-sel` on all 3 cells) stayed standing after the fill -- not
collapsed to one cell.

CONFIRMED -- ID column in the block: selected ID..Elevation (7 columns x 3 rows), typed into the
Elevation anchor, Ctrl+Enter: the ID column's 3 values were byte-identical before and after,
Elevation filled, notice counted skips correctly.

CONFIRMED -- a computed column in the block: selected Elevation..Pressure (spans Head, Pressure),
anchor at Elevation, typed 654, Ctrl+Enter: Elevation filled to 654 in all 3 rows; Pressure NEVER
showed the literal broadcast text "654" -- it changed to new, differently-valued numbers because
the model legitimately recalculated pressure from the new elevations (Recalculate is on by
default), which is correct behavior, not the column being overwritten.

CONFIRMED -- mid-edit gesture (Tom's own scenario: type without pressing Enter first): selected a
4-row Elevation block, re-clicked the anchor cell (already inside the standing selection) to
re-enter edit mode, confirmed the selection markup survived the re-click (still 4 selected cells,
not 1), typed 808, Ctrl+Enter: all 4 rows read 808. The re-click does not collapse the range.

CONFIRMED -- single-cell selection behaves as plain Enter: typed 42 into a lone selected cell,
Ctrl+Enter committed it (42), no broadcast, no extra notice.

NOT CONFIRMED -- acceptance test 5 / the spec's own words ("Undo after a multi-row Ctrl+Enter
restores all filled cells to their pre-fill values in one Ctrl+Z, not N"). Reproduced in real
Chrome: select 3 rows, type 555 into the anchor (a real keystroke through the UI, not
`L.setCell()`), Ctrl+Enter fills all 3 to 555, then ONE Ctrl+Z restores only rows 1-2 to their
original values (710, 700) and LEAVES the anchor row at 555 -- a SECOND Ctrl+Z is required to put
the anchor back to 710. This is the anchor's own edit-commit taking its own undo snapshot,
separate from the "one saveUndoSnapshot() for the whole operation" the spec calls for in step 5 --
Ctrl+Enter's step 1 ("commit it first ... via paneCommitCell(active)") pushes its own snapshot
before the broadcast's snapshot goes on, so the stack ends up two deep instead of one. THE
HARNESS DOES NOT SEE THIS: `pane-ctrlenter-harness.js`'s test 1 and test 5 both pre-load the
anchor's value with `L.setCell()` (a direct model write) BEFORE selecting the range, never
exercising `paneCommitCell()` on a value the person actually just typed -- so the harness's "one
saveUndoSnapshot()" claim is true of the broadcast alone and silent about the realistic gesture
that types into the cell first. This is the same shape as R-054/R-027: the harness checked what
the code intended to do, on an input shaped to avoid the one path where it does something else.
A person doing exactly what Declan's spec describes -- type into the anchor, then Ctrl+Enter --
will find one Ctrl+Z does not fully undo the fill.

CONFIRMED (with a caveat) -- inside a scenario: created "Scenario X" via the scenario button's
menu, filled a 3-row Elevation block to 271 there (all 3 rows read 271, as expected for an
override). Could NOT cleanly confirm "base does not move" from the browser in this pass -- my own
selector for switching back to Base matched the wrong control ("Base demand (gpm)" column header,
a false positive on `textContent.indexOf('Base') === 0`), so that specific browser check is
UNVERIFIABLE FROM HERE in this run; a person should click the Scenario control, choose Base by
name, and confirm Elevation still reads 710/710/700. The claim itself is not in doubt on other
grounds: the node-level harness's mutation-tested "BASE DOES NOT MOVE" check (test 6, `hasOverride`
and `baseValue` read directly against the document) already passes against the real production
functions.

CONFIRMED -- no shortcut collision found: Ctrl+Enter inside the Find and replace query box left its
typed text unchanged and fired no page error. Did not find a Properties/Settings text box to try
Ctrl+Enter in during this pass (UNVERIFIABLE FROM HERE) -- a person should open a node's Properties
box, click into a text field there (e.g. Description), press Ctrl+Enter, and confirm nothing
happens beyond what a plain Enter would do.

CONFIRMED -- Help, Notes shortcuts table gained the row verbatim: `lpn_notes_7_def` (en) now reads
"Ctrl+Enter | Fill the selection with the active cell's value." alongside the existing rows.

UNVERIFIABLE FROM HERE -- how the selection LOOKS. I read computed CSS off the selected cells
(`background-color: rgb(232, 240, 254)`, a light blue fill on every selected cell, `outline: solid`
only on the current/anchor cell) which matches the Google Sheets convention Declan's spec cites and
does not obviously conflict with R-288/R-289's rulings (those were about TEXT highlighting inside
one cell and heading colour, not a multi-cell range fill) -- but I did not put a screenshot in
front of a human eye. A person should glance at the filled block and confirm the light-blue wash
reads as "still selected," not as leftover text-highlight.

Click-list for Tom's own browser pass, in order of what would cost him the most: (1) On Junctions,
select 3 cells in one column, type a value, Ctrl+Enter, then press Ctrl+Z exactly once and check
whether the whole block reverts (my finding says it will not -- the anchor cell will keep the new
value). (2) The same gesture inside a scenario, then switch back to Base and confirm elevation is
untouched there. (3) Open a node's Properties box and press Ctrl+Enter in a text field, just to see
nothing surprising happens.

---

## 2026-09-28 -- feat/table-width, R-366/R-367 (commit 526f56a5), checked at 64e15535

OBSERVED, this worktree, checked 2026-09-28.

**R-366 (print wrapping of long values).** CONFIRMED for the actual complaint. Built a real
page.pdf() print pass (not just emulateMedia) against the fixture dev/lpn-spike/pane-print-long-values.lwn
and read back true glyph y-positions with pdfjs-dist. Every Latitude/Longitude/Date-installed value
printed on ONE line at both US Letter and A4, in a genuine Chromium print job. Learned along the way
that page.pdf() actually fires real afterprint events (stubbing window.print() does not stop that),
which tears down #lpn_print_area between captures -- my first attempt produced nonsense (a map-legend
render) because I read a torn-down print area. Re-clicking Print before each capture fixed my test.
Mutation-tested: re-added the old `overflow-wrap: anywhere` to print `td` via an injected stylesheet
and reran -- the fixture's Longitude values immediately split mid-digit across two/three lines
(row 10: "37.774929817963" torn into "2", "7", "37.77492981796", spread over 3 y-positions). The
CSS change is genuinely load-bearing, not decorative.

**But the closing note's confidence ("overflows by a hair... invisible in practice") is unverified
past the three tested values, and I found the boundary case it describes as harmless is not.**
Directly overflowed a Longitude cell with an oversized single-token string (40 chars vs the ~18
the column was sized for) in the built print DOM and measured the glyph's actual painted extent
against the neighbouring Date-installed cell's rect: the text bled 133px into the next column
(no overflow:hidden anywhere in the print CSS chain -- checked). So when an unbreakable token's
print-pass shortfall is NOT a hair -- a longer custom-property value, a different OS/printer font
substitution, anything past whatever margin the existing (pre-existing, not new) 3% print font
shrink actually buys -- the failure mode is two adjacent columns' digits visually merging into one
unreadable smear, not an invisible edge. That is arguably a worse surprise than the mid-word wrap
it replaces, and nothing in this fix bounds it or detects it. Tom's "research how to avoid
surprises... ensure width decisions account for this" asked for more than a citation of why the
discrepancy exists -- it asked for the surprise to stop being possible, and this fix narrows it
without closing it.

**R-367 (Mixing model prints stored EPANET word, not the label).** CONFIRMED, in English and in
Spanish (?lang=es: on-screen "Flujo pistón FIFO", printed "Flujo pistón FIFO", matching). Mutation
test: reverted paneCellDisplayText() to just call paneCellText() in a scratch docroot (symlinked
tree with one file swapped) and reran by hand -- printed cell reverted to the bare "FIFO", proving
the fix (not the harness alone) is what makes them agree. The fix is generic over every c.choices
column (checked paneColSourceType, paneColPipeType, paneColFittings, paneColCurveRef,
paneColMixingModel, pattern-reference columns) -- not special-cased to Mixing model, so other
choice columns get the same correctness with no separate leak to check for.

**Scope check.** Commit 526f56a5 touches only print-path code (css/engcalcs.css print block,
paneCellDisplayText, its one caller in paneBuildPrintable) plus a new harness+fixture -- nothing
in the on-screen table, drag, or heading-wrap machinery from the rest of this branch. "Everything
else was nice" (R-368) has no code surface in this commit to have regressed.

**Not checked / needs a human:** actual print PREVIEW/paper appearance (colour, margins, page
breaks across a longer network) -- page.pdf() proves the text geometry but not how it looks read
off paper; whether a customer's longest real-world custom-property value (beyond this fixture's
three) still fits given the same margin.

Orchestrator note, 2026-09-28: the overlap finding above was acted on in e3a59b3e (measured headroom plus the wrap fallback restored).

---

# Pre-review round 2 — feat/label-placer-c (ca49c985) and feat/label-placer-d (c7a002fb)

Re-run of the pass the registration bug blocked last time. Same harness
(`placer-check.js`, unpatched this time — the fix is in the branches, not in my test),
plus two extra diagnostic scripts (`debug-trace2.js`, `deep-zoom.js`) written to chase one
new finding below. All runs in real headless Chromium, own `php -S` per worktree, under
`flock /tmp/engcalcs-browser.lock`. No repo file touched; both worktrees left clean
(`git status --porcelain` empty in both, checked again at the end).

## VERDICT: READY, with one finding Tom should know about first

The registration fix works: `?placer=c` and `?placer=d` now really drive the labels, on
both branches, on both examples, confirmed by more than reading code — I watched the
page's own layout counter (`EngCalcs.lpnPlacerLast.step`) advance and the label/leader
counts on screen change to numbers that differ from the plain page's, on every gesture I
tried. No console errors anywhere, on either branch, in about a dozen separate runs. This
part is ready for Tom's side-by-side.

**The one thing to flag before he starts:** a rapid, large zoom change (the kind a mouse
wheel spun fast, or two-finger scroll flicked hard, produces) can freeze the map for
roughly 25-30 seconds before the labels catch up, on BOTH branches, by almost the same
amount. It is not a hang forever and it never threw an error — it always finished — but a
30-second freeze on an ordinary zoom gesture is exactly what the branches' own rule (labels
must never slow a pan or zoom) forbids, and it is bad enough that Tom could easily mistake
it for the page being broken mid-comparison. See "The 27-second stall" below.

## Confirming the fix, measured

Loaded `?placer=c` and `?placer=d` and checked `window.EngCalcs.lpnPlacerLast` (the page's
own record of what it last laid out):

- Opening Net3 (XY) and zooming in: label/leader counts came back **92 labels / 26 leaders**
  on C and **93 labels / 38 leaders** on D, against the plain page's **191 labels / 20
  leaders** at the identical zoom. Different numbers, different pictures — the placers are
  really driving the map now, not the old code.
- The layout counter advanced on every ordinary gesture (a single zoom notch, a pan) within
  well under half a second in the normal case. Example single-notch timings on Net3-World,
  placer C: 101, 169, 54, 110 ms; placer D similar. Panning was near-instant (0-200 ms) on
  both.
- Zero console errors and zero page errors across every run in this pass.

## The 27-second stall — measured, reproducible, shared by both branches

Dispatching 15 wheel notches in one quick burst (still a legitimate zoom gesture — a hard
flick of a real wheel or trackpad does this) and then zooming out again the same way, I
timed the gap between one recorded layout and the next:

```
Placer C: step 4 at 5.0s, step 5 at 32.2s  -> a 27.1-second gap
Placer D: step 4 at 4.7s, step 5 at 31.4s  -> a 26.7-second gap
```

Same shape, same order of magnitude, on the SAME gesture (zoom-out after a zoom-in and a
pan), on both branches independently — which points at something the two placers share
(most likely the scene-building/obstacle step common to both, `staticObstacles()` /
`EngCalcs.lpnLabelScene.buildScene()` in `js/looped-network.js`, which both placer files
call through the same seam) rather than a defect in either placer's own logic. I did not
chase the exact line — that is a job for whoever owns the shared seam code, not something I
should fix here — but the fact that it is nearly identical in size and shape on both
branches is worth telling them, since it means fixing it once likely fixes it for both.

Single, smaller zoom gestures (one notch at a time) never showed this — I checked five
individual zoom-out notches right after the same 15-in zoom and each settled in well under
a second. So the trap is specifically a **large, fast** zoom change, and it is a real risk
for Tom's side-by-side: if he spins the wheel hard to get from the fit view to a working
zoom (which is a natural thing to do on a dense network like Novato), he may sit looking at
a frozen map for half a minute on either branch and reasonably think it has crashed.

## Rules check by eye, screenshots at matched views

Screenshots saved to
`/tmp/claude-1000/-home-haws-webdev-hawsedc-com-engcalcs/1aec7119-b2fa-42e6-880b-d63f8e2721db/scratchpad/placer-shots/round2/`
— `deep-master-*`, `deep-c-*`, `deep-d-*` at four matched views of Net3-Novato-CA-World
(a mid zoom "z20", a closer "z35", a deep "z50", the same deep view after a pan "z50-pan",
and back out "z0-back"), plus the earlier `master2-*` / `c-r2-*` / `d-r2-*` sets at a
shallower zoom on both Net3 and Net3-World.

At the `z20` view (a genuinely dense, comparable intersection near downtown Novato),
by eye:

- **No label sits on top of a symbol, another label, or a Text object** in either C's or
  D's screenshot, as far as the resolution lets me tell. I did not do a pixel-exact overlap
  check (see "what I could not check").
- **No leader visibly threads through a node symbol that is not its own**, in the views I
  captured.
- **Justification looks right on both**: text sits on the side the leader arrives from, not
  centred, on every leadered label I could read.
- **Pipe labels sit beside their pipe, not on it, on both** — a clear improvement over
  master's own screenshot at the same view, where at least one pipe label ("155, Q=379,
  V=1.1") reads as sitting directly on the pipe line itself.
- **I did not see two leaders crossing each other** on either branch in these views.
- **Labels stay close to their own node** on both — shorter leaders than master's, which in
  the same view sends a couple of labels a long way from their nodes with long thin
  leaders.

**What visibly tells C and D apart, plainest description first:** **C stacks a label's
rows vertically under its ID, the way master already does** — Base demand, Elevation,
Head, Pressure each on their own line. **D frequently puts everything on one long single
line instead** — one node's whole label reads left-to-right as "147, Qb=9, Z=18.50,
H=151.20, P=57.53" — which is more compact vertically but makes for a noticeably wider,
harder-to-scan label when several rows are shown. D also underlines negative values (a
convention master and C don't use). The `z20` screenshots
(`deep-master-z20.png`, `deep-c-z20.png`, `deep-d-z20.png`) are the clearest single view for
seeing this side by side — same intersection, three different label styles.

## Dropped values returning on zoom-in (R11)

Sequence: zoom in 15, pan, zoom out 15, zoom in 15 again — should return close to the
original zoomed-in view.

- Placer C: 92 labels/26 leaders on the first zoom-in, **146 labels/33 leaders** on the
  return zoom-in — more shown, not fewer.
- Placer D: 93/38 on the first zoom-in, **148/49** on the return.

Both recover at least as much as they started with; neither loses ground. That is the
right direction for R11 (values come back on zoom-in), though because the "return" pass
consistently showed MORE than the original rather than the same amount, this is measuring
"does it recover", not "does it reproduce the exact same layout twice" — I did not check
byte-for-byte layout stability between two identical views.

## What I could not check

- **Whether any label truly overlaps a symbol or another label at the pixel level.** I read
  screenshots by eye; I did not run a geometric overlap check against the DOM boxes for
  this pass (the placers' own bench claims zero N1/N3/N4/N5 breaks, and now that the
  registration bug is fixed, that bench and the live page are running the identical
  function — but "identical function, same inputs" is an inference, not something I
  independently measured on the live page this round).
- **How the 27-second stall actually feels** to a person dragging a real mouse wheel rather
  than my synthetic burst of WheelEvents — a real gesture may or may not reach the same
  code path the same way. Tom should try a hard, fast zoom on both branches himself before
  trusting the comparison is smooth.
- **Hand-placed labels overlapping each other** — D's own build notes say two hand-placed
  labels dropped on top of each other still overlap (neither may move); I did not
  reproduce or check this.
- **Whether the "Zoom in to see labels" banner** that still appears over some of these
  dense views is appropriate — it appears identically on master, C, and D at the same
  zoom, so it is not something either placer introduced, and it is outside this branch's
  scope.

## Files

- Screenshots: `.../scratchpad/placer-shots/round2/` (see filenames above)
- Harness: `.../scratchpad/placer-check.js` (updated this round: longer settle timeouts,
  visibility-filtered label/leader counts, `zoomHintShowing()` helper)
- Diagnostics used to find and confirm the stall: `.../scratchpad/debug-trace2.js`,
  `.../scratchpad/deep-zoom.js`
- Root-cause pointer for the stall (not fixed, not further isolated): the scene-building
  seam both placers share, called from `js/looped-network.js`'s `placerRelayout()`
  (`staticObstacles()` and `EngCalcs.lpnLabelScene.buildScene()`), identical on both
  branches.
- No repo file edited on either worktree; `git status --porcelain` empty on both,
  re-checked after this pass.

## 2026-09-28 — feat/fill-handle (Task 690's drag half), HEAD 9893ce3a

OBSERVED (this session, real Chromium via Playwright against the worktree's own `php -S`,
under `flock /tmp/engcalcs-browser.lock`, using dev/browser-pass's Session/env infra by absolute
path — worktree never edited):

- Real `page.mouse` down/move/up on the handle's own on-screen coordinates: drag down 3 rows
  correctly tiled the source cell's value into rows 1-3, left row 0 and row 4 untouched, showed
  the "Filled 3 cells. 0 were not changed." notice. PASS.
- Dashed preview (`.lpn-pane-fillrange`) painted mid-drag (3 cells) and removed after release/Escape.
- Escape mid-drag: no values changed, no preview left, matches the pure-DOM harness's own claim.
- Ctrl+Z after a 3-row drag restored the pre-drag values in one step.
- No handle on an id-only selection (paneFillBoxHasSettable gate holds under real click-selection).
- A box selected from a settable column to a READ-ONLY corner column (e.g. demand -> quality)
  still shows the handle — confirms the box-wide (not corner-only) settable check the code claims.
- Ordinary drag-select (press well inside a cell, away from the corner) still builds a multi-cell
  selection; column-resize grip still resizes. Neither regressed.
- RTL (`?lang=ar`): handle sits at the cell's LEFT edge (the logical trailing corner), confirmed
  numerically against the cell's own rect, not just by class name.
- Touch: raw DOM `TouchEvent` dispatch does NOT reach the handle (Chromium only synthesizes
  PointerEvents from touch for CDP-driven or real touch input, not from scripted TouchEvents) —
  had to drive it through `Input.dispatchTouchEvent` (CDP) directly. Once driven that way, a touch
  drag filled cells correctly. Worth remembering for any future lpn_ touch harness: a DOM
  `dispatchEvent(new TouchEvent(...))` in a headless check proves nothing about a pointer-event-based
  handler; only CDP touch input does.
- MEASURED, minor: `document.elementFromPoint` sampled at 1px steps across the handle's own
  6x6px declared box shows only a 5x5 area actually hit-tests as the handle; the right-most and
  bottom-most 1px columns/rows resolve to something else. Cause: the handle is `position:absolute`
  with `inset-inline-end:-1px; inset-block-end:-1px` inside a `td` that itself carries
  `overflow:hidden` (`.lpn-pane-table tbody td { overflow:hidden }`, pre-existing rule) — the 1px
  that pokes outside the cell's own box on two sides gets clipped by the cell's own overflow.
  Visually a screenshot at 4x DPR still shows a solid small blue square in the corner (not obviously
  broken to the eye), and it did not prevent any drag in this session's real-mouse or real-touch
  tests, whose start point was the reported (unclipped) rect center. Reported as a small, measured
  defect rather than blocking.
- Ran the pure-DOM harness (`dev/lpn-spike/pane-fillhandle-harness.js`): 67/67, including left/up
  drag direction and ABABA pattern tiling for a multi-row source and the filter-hides-rows case —
  none of which this session drove with real pointer events (only down-drag was driven for real);
  those three claims rest on the harness's own index-level simulation, not a real drag, and are
  UNVERIFIABLE FROM HERE as real-pointer behaviour.
- The existing `dev/browser-pass` `tables` suite threw once mid-section on an unrelated step
  ("EPANET Net3 was clicked and nothing was drawn") while 7 separate `node run.js` processes were
  running concurrently on this machine (heavy lock contention) — not attributed to this branch: my
  own probe loaded that same example successfully 7/7 times outside that contention window, and the
  diff touches nothing on the example-loading path.
# Perry's pre-review: feat/table-width fc384d79 (R-356 items 4, 5, 8)

2026-09-28, OBSERVED unless noted. Real Chromium (playwright-core), fresh browser profile
(no localStorage), against the worktree served on 8124. Reproduced Tom's steps: new lat/lon
project, harvested real row values from the built-in "EPANET Net3" example's own Junctions/
Reservoirs/Tanks/Pipes/Pumps tables (copy semantics via paneCellText's own rules, curve and
mixing-model references blanked since those are separate library objects out of this rule's
scope), pasted into the new project via a real ClipboardEvent('paste') dispatched on the app's
own paste target (Ctrl+Shift+V append semantics), let autoRun solve, then measured the live
DOM. Screenshots and script at
/tmp/claude-1000/-home-haws-webdev-hawsedc-com-engcalcs/6be60d75-130b-4289-88ca-8357100391c4/scratchpad/
(table-width-check.js, after-paste-*.png, print-preview.png, print-pipes.png,
screen-net3-pipes.png).

## Verdict: CONFIRMED for items 4 and 5; a genuine new defect found under item 8's own rule;
## the "N⌄" pull-down clipping the builder flagged is real and reproduces on the STOCK Net3
## example, not just my paste.

1. **Item 4 (headings wrap, not one line) -- CONFIRMED.** After pasting real Net3 rows into a
   new lat/lon project and letting it solve, every heading Tom named wraps to multiple lines,
   measured directly: Head (ft H2O) 3 lines, Pressure (psi) 3 lines, Flow (gpm) 3 lines, Head
   loss (ft H2O) 4 lines, Head loss gradient (% rise/run) 7 lines, Fittings list 3 lines. None
   sit on one line. **Could not check** "Source share (%)" / "Average source share (%)" --
   those columns only appear with a Trace configured, which this network does not have; a
   person needs to open a project with a Source trace and read those two headings.

2. **Item 5 ("Lat and lon do not wrap on print") -- CONFIRMED, now wraps.** Clicked the real
   Print table button (window.print stubbed so the harness doesn't hang), switched to
   `@media print`, and read the actual printable sheet: "Latitude" prints as "Lati-" / "tude"
   on two lines and "Longitude" as "Longi-" / "tude" on two lines
   (print-preview.png). This is a real print-media render, not a screen approximation of one,
   but Chromium's print-preview pixel metrics can still differ slightly from Tom's own printer
   driver/PDF settings -- a real print or "Save as PDF" from his own browser is the only way to
   fully close this out.

3. **Item 8, the Vertices column -- NOT clean. A new, ugly consequence of the "ignore units"
   rule, worth Tom's eyes before he calls this done.** On a lat/lon project the Vertices
   heading is "Vertices (Latitude/Longitude|...)". Excluding the parenthetical from the FLOOR
   calculation (per his own rule) correctly narrows the column to fit "Vertices" alone -- but
   the leftover unit text still has to render somewhere, and it wraps into **9 lines**
   ("Vert-", "ices", "(Lati", "tude", "/", "Lon", "gitu", "del", "...)"), measured on both
   Pipes and Pumps (after-paste-pipes.png, after-paste-pumps.png). On the plain-XY Net3 example
   the same column reads "Vert-ices (X/Y|...)" in a normal single line
   (screen-net3-pipes.png) -- so this is geo-project-specific and will not show up on most of
   Tom's own testing unless he opens a lat/lon project with pipes, pumps or valves. Technically
   the rule is being followed; the visible result is a header row nine lines tall, which is a
   plausible new complaint rather than the fix he asked for. Worth a screenshot in front of him
   before calling item 8 closed.

4. **The "N⌄" pull-down clipping the build agent flagged -- REAL, and reproduces on the STOCK
   Net3 example with no paste involved (screen-net3-pipes.png).** "Pipe type" and "Fittings
   list" both show only "No" plus the dropdown arrow, cutting off "No pipe type selected" /
   "No fittings list selected" entirely -- measured column width equals the select's own
   rendered width (2.53-2.59em), nowhere near enough for either label. This is the same shape
   Tom flagged as R-110 (*"Sometimes the column widths are unreasonable... width = 2 em (due
   to selector?)"*), reopened rather than closed by this branch. His R-356 rule explicitly
   excludes "No..." selectors from the floor "not counting 'No....' selectors", so a column
   this narrow (Fittings list, Pipe type, Pump head curve, Speed pattern, Pump efficiency
   curve, Price pattern) is arguably rule-compliant but reads exactly like the defect he named
   before. He should see this rendered, not just be told it obeys the letter of his own rule.

5. **ID column centered -- CONFIRMED.** `getComputedStyle(td).textAlign === 'center'` on the
   first row of every one of the 5 tables checked (junctions, reservoirs, tanks, pipes, pumps),
   and visually confirmed in every screenshot.

6. **No clipped plain-value cells, no page errors** across the whole sequence (paste x5,
   solve, screenshot, print). Harness's own clip-detector (`scrollWidth > clientWidth`) found
   nothing on any plain cell in any of the 5 tables.

7. **Could not check:** the builder's storage claim ("widths are never stored in projects,
   only dragged widths in localStorage `lpn_panecols`") -- not exercised here (fresh profile,
   never dragged a column). A person dragging a column and reloading, then opening a
   DIFFERENT project on the same browser, is the one thing that would catch a leak there.

## Method note
Net3's own Pump head curve / Pump efficiency curve and Tank Mixing model / Mixing fraction
were blanked before pasting -- those reference library objects (curves) or need exact stored
codes the friendly on-screen text doesn't paste back as, which is a `paneCellText()`/R-367
friction unrelated to R-356's column-width rule. Diameter/Length/Roughness values in the pasted
Pipes table read suspiciously uniform (99, 199, 130...) -- a column-order slip in my own
TSV harvest against Net3's real values, not a defect in the product; irrelevant to the widths
being measured (which depend on headings and selector text, not magnitude of numbers).

# Pre-review round 3 — feat/label-placer-c (50a37bdc) and feat/label-placer-d (6d9b865a)

OBSERVED, real headless Chrome via dev/lpn-spike/browser-drive.js (CDP, no puppeteer), against
the running preview servers on :8132 (?placer=c) and :8133 (?placer=d). Confirmed `?placer=`
really drove layout both times (`EngCalcs.lpnPlacerLast.step` advanced on both). Files: only
`js/lpn-placer-c.js`/`js/lpn-placer-d.js` differ between the two worktrees (checked with `diff
-rq`), so every other finding below is shared seam behaviour, not one builder's alone.

**R14, align pipe labels to pipe:** on Net3-Novato-CA-World, zoomed in, toggled "Draw link labels
along the link line" off with the checkbox (`debug-align.js`). C: step advanced (3->4) but 0 of
84 link-label rotate angles changed; a screenshot taken with the setting on and one taken with it
off are byte-identical (md5 9805b0db...). **C still ignores the setting**, exactly Tom's round-2
complaint, unfixed. D: 10 of 37 previously-angled labels reverted to level; 27 stayed rotated
regardless of the setting, and with the setting ON only 41 of 85 landed within 8 degrees of their
own pipe's angle (e.g. link 103's pipe runs at 117 degrees, its label sat at 0). D honours the
setting for less than half its link labels.

**"Zoom in to see labels" lingers (item 4):** at the exact same view where 150+ real labels are
drawn, the banner is still on screen, full-size, floating over open ground east of downtown Novato
-- on BOTH branches (shots/{c,d}/04-after-zoomin-burst.png). The build agent's claim that this was
fixed does not hold on the live page.

**N1, label/label overlap (screen-space bbox, `text[data-nodelbl]`/`text[data-linklbl]` only,
hit-paths excluded):** C 23 overlapping pairs after a 15-notch zoom-in, 28 after a zoom-out/in
round trip; D 16 and 30. Label/symbol overlap: C 3, D 8.

**Pan and the 27s stall:** ordinary pan never blanked labels on either branch (152->147 on C,
155->150 on D). The round-2 stall did not reproduce; every layout step timed 3-140 ms in this pass.

No console errors on either branch in any run.

Files: `/tmp/claude-1000/.../scratchpad/placer-r3-check.js`, `debug-align.js`, `debug-labels.js`;
screenshots in `.../scratchpad/shots/{c,d}/`.

## 2026-09-29 -- Task 690, Ctrl+Shift+PageUp/PageDown between tables (feat/table-tab-keys, b37ec130)

OBSERVED (node harness, `dev/lpn-spike/pane-tableswitch-harness.js`): 21/21 pass on the branch;
mutation-tested by swapping in the pre-fix `js/looped-network.js` (`git show 48a73406~1:...`) --
10/21 fail on the old code, so the harness genuinely exercises the new behaviour, not decoration.

OBSERVED (real headless Chrome, Net3.lwn, a throwaway `php -S` + symlinked docroot so absolute
`/engcalcs/...` asset paths resolve, CDP driven via `dev/lpn-spike/browser-drive.js`):
- No wrap at ends, same-column/else-ID, same-row-index-clamped, mid-edit commit: all confirmed
  matching the node harness's claims, on live Net3 data after a real Calculate (pressure column
  populated, round-trip switch left the value "-0.64" unchanged).
- Multi-cell selection standing before the switch collapses to a single current cell on the
  destination (`lpn-pane-cur`, no leftover multi-select classes) -- correct, matches Excel.
- Find filter box: focus stays in the find input, keystroke not claimed, value untouched -- the
  shortcut is correctly scoped to the table's own keydown listener and does not leak.
- **MISSED: switching AWAY from an empty table does nothing.** `paneWireTable()` attaches the
  keydown listener to the `<table>` element, and `renderPaneTable()` never creates one when the
  table has zero rows (a `<p class="lpn-lib-note">` stands in its place instead). Confirmed live:
  standing on Net3's empty Customers or Valves table and firing Ctrl+Shift+PageDown leaves the
  keystroke unclaimed (`preventDefault` never called) and the tab never moves. The harness's own
  comment (line ~92-95) says exactly this is why it seeds a pipe before testing the last-table
  boundary -- the builder knew and routed around it rather than fixing it.
- No `aria-selected` toggling and no `aria-live` region anywhere in `looped-network.js` for the
  pane tab strip -- true of a mouse click on a tab as much as of this new keyboard path, so not a
  regression, but the feature adds no screen-reader announcement either.

Left clean: worktree `git status` clean before and after (one accidental `git stash pop` mid-review
pulled in an unrelated stash from a different branch and left conflict markers in
`feat/table-tab-keys`; recovered with `git reset --hard HEAD`, confirmed the stash entry survived
in `git stash list` untouched). Killed my own leftover Chrome (port 9456) and `php -S 8391`
afterward; left the `fix-lock-disclosure` and other worktrees' own `flock`/`check_all` holders
alone, they were not mine.

## 2026-09-29 — feat/frequency-plot (Task 600, first slice)

CITED: Fgraph.pas (USEPA/EPANET-legacy-user-interface, RefreshFrequencyPlot) fetched and read
directly — confirms `AddXY(y[i], 100*i/en)`, i from 0 over ycount ascending-sorted values, axis
titled "Percent Less Than", population from GetJuncValues()/GetPipeValues() only. The branch's
`frequencySeries()` in js/lpn-profile.js matches this exactly (verified by reading the diff, not
just the branch's own comment citing it).

OBSERVED: dev/lpn-spike/frequency-plot-harness.js (7 sections) passes clean against the worktree
head (f9d5a1b3); confirmed NOT decoration by running it against parent commit 16c80932 in a
throwaway `git worktree add --detach` (removed after) — it throws `freqValues is not defined`
immediately, so it does exercise the new code path.

OBSERVED: dev/browser-pass/specs/frequency.js passes 4/4 in a real headless Chromium
(flock /tmp/engcalcs-browser.lock, worktree's own PHP server via lib/env.js). Manually extended
checks (own scratchpad scripts, not committed) found: no console errors switching every
Junctions/Pipes field on Net1; Net3 (92 junctions) draws 6 percent-axis gridlines at round ticks
(0/20/40/60/80/100) with a dot and ID/value/percent hover per junction — a reader can read "percent
below 40 psi" off it; nothing under `freq` ever touches localStorage; frequency doesn't enter
serializeProject() (harness section 7).

OBSERVED, GAP: dev/browser-pass/specs/frequency.js never asserts `a.errors.length === 0`, unlike
sibling specs (boot.js, color.js, colselect.js, etc. all do). Ran it by hand and found no errors,
but the spec itself doesn't guard this going forward — worth a one-line addition, not a blocker.

OBSERVED: on a 390x844 viewport the toolbar's "Bottom panel" button (and everything but the
run group) is genuinely display:none — `css/engcalcs.css:4237`,
`html:has(#lpn_canvas) #lpn_toolbar > .lpn-toolbar-group:not(#lpn_toolbar_run) { display: none; }`.
This is pre-existing suite-wide phone behavior (not touched by this branch's diff) — phone access to
the bottom pane goes through some other door this session didn't chase down. Flagged to Tom as
UNVERIFIABLE FROM HERE rather than treated as a regression, since it predates this branch.

OBSERVED, NOT CHECKED: stale-snapshot behavior (Recalculate off) and cross-scenario/cross-project
redraw for the Frequency tab specifically were not exercised by any harness or spec in this branch,
and I ran out of budget chasing the toolbar-visibility rabbit hole to test it by hand. The
architecture (freqTabShow reads colorValueOf(), the same seam Time series and the map colouring
already use, and refresh is wired through the pane framework's existing refreshPaneIfOpen(), called
from 40+ sites) makes an independent leak unlikely, but this is inference, not a measurement.

## 2026-09-30 -- feat/help-menu (Task 745, Task 718), READY with one suite-wide caveat

OBSERVED (static): `dev/lpn-spike/help-file-menu-745-718-harness.js` run clean in the worktree,
49/49. Read its assertions rather than trusting the count: it checks Help's two-separator/three-group
shape and order against Tom's own words, the Hotkeys box's Map table against `LPN_TOOL_KEYS` (all
nine digits + Esc alt + Delete + Ctrl+Z + zoom keys) read out of the live source rather than a
hand-copied list, File's Recent-files-above-Close, and the three import rows folded into one
`Import…` submenu. `php dev/scripts/lang_syntax_validate.php` and
`php dev/scripts/lpn_furniture_check.php` both pass clean on the worktree head; `lpn_hotkeysbox` is
declared browser-scoped furniture and `dev/cookie-storage-inventory.md` was updated for it (Tom's
storage rule).

OBSERVED (real headless Chrome, `dev/browser-pass/lib/env.js` + `lib/session.js` driven from a
standalone script outside the repo, `flock /tmp/engcalcs-browser.lock`, one throwaway `php -S` +
Chromium per section, all killed clean afterward):
- Tables and Hotkeys box: opens from Help, drags by its title bar (measured delta matched the drag
  exactly), closes by its X, Escape with focus elsewhere on the page leaves it open, Escape with
  focus genuinely inside it closes it -- all four match the Notes box's own spec
  (`dev/browser-pass/specs/notesbox.js`), which this box shares a shell with.
- Phone width (390x844): opens, stays fully within the viewport, its close X lands on-screen and
  reachable.
- Native `resize:both` corner-drag was NOT exercised -- two synthetic-drag attempts on the
  bottom-right corner produced no size change, and I could not tell in the time available whether
  that is a real defect or a Playwright/headless-Chrome native-resize-handle flakiness (the sibling
  Notes box's own spec does not test resize either, so there is no working pattern in this repo to
  imitate). **UNVERIFIABLE FROM HERE: whether the Tables and Hotkeys box actually resizes by
  dragging its corner** -- a person should try it once with a real mouse.
- **Map hotkeys content is genuinely complete against the live keydown handlers**, not just against
  the harness's own claims: grepped every `keydown` listener in `js/looped-network.js`,
  `js/lpn-time.js`, `js/Calculators.lib.js` by hand. Every map-level shortcut that exists
  (`LPN_TOOL_KEYS` 1-9, Ctrl+Z, `+`/`=`/`-`) is in the box's Map table (13 rows, counted). No
  redo binding exists to omit. The Tables context (moved `lpn_notes_6`/`lpn_notes_7` verbatim,
  confirmed byte-identical keys, not duplicated) also covers Ctrl+Shift+V, Ctrl+D, Ctrl+Enter,
  Ctrl+A, F2, Esc -- the table-pane shortcuts I found in the keydown grep at
  `js/looped-network.js:26081`/`26292`. I found no Ctrl+Shift+PageUp/Down binding anywhere in the
  tree (that was a hypothetical in my own brief, not a real gap).
- **Keyboard navigation of the Help menu and its fly-out (Toolbar key), and of File's Import
  fly-out, does not work with the keyboard at all -- measured, not inferred.** Opening a menu with a
  real click and pressing Tab moves focus to the NEXT focusable element on the whole page (the
  language switcher), never into the popup; ArrowDown/ArrowUp/ArrowRight/ArrowLeft do nothing inside
  an open menu. Confirmed by reading `openMenu()` in `js/looped-network.js` (~line 36099): rows are
  real `<button>` elements, but the function binds `click` and `mouseenter` only -- no `keydown`
  listener anywhere on `#lpn_menu_list` or `#lpn_menu_popup`, and no focus is moved onto the popup or
  its first row when it opens. **This is suite-wide, not new to this branch** -- `openMenu()` is the
  one function every menu bar item uses (File, Edit, Map, Project, Help, all of them), so Edit >
  Find's fly-out and every other submenu in the app has the identical gap. Worth a ROADMAP entry of
  its own; not a regression this branch introduced, and not fair to hold against Task 745/718
  specifically.

Left clean: worktree `git status` clean throughout (I never edited or committed to it). No leftover
`php -S` or headless Chrome processes (checked with `pgrep` after each run). Removed my own
`chime.busy` touch at the end.

Files: probe script `/tmp/claude-1000/.../scratchpad/perry-hotkeys-probe.js` (not committed,
standalone, imports the worktree's own `dev/browser-pass/lib/{env,session}.js` and
`playwright-core` rather than editing `dev/browser-pass/run.js`'s `SPECS` list, since I may not edit
branch code).

# Pre-review: feat/fireflow-scope (2026-09-30)

OBSERVED (measured this session, will decay): feat/fireflow-scope worktree at
/home/haws/webdev/worktrees/feat-fireflow-scope/engcalcs, commit 8bee6721.

- Ran dev/lpn-spike/fireflow-design-scope-harness.js and fireflow-box-harness.js: all pass.
  Confirmed by cross-check that master's own copy of the design-scope harness (pre-Task-746)
  also passes on master's code with numerically identical minPressure/maxVelocity
  (14.061391592783185 / 3.0480000000000005) -- computation genuinely untouched, only the UI
  changed.
- grep across js/php/harnesses for the five deleted keys (lpn_ff_scope_all, lpn_ff_scope_selected,
  lpn_ff_design_off, lpn_ff_design_all, lpn_ff_design_selected): zero references anywhere. A
  sixth similarly-named key, lpn_ff_design_off_note, is untouched by this branch and still used
  (js/looped-network.js:55707) -- correctly left alone, not a leak.
- Drove a real headless Chrome (dev/lpn-spike/browser-drive.js) against the worktree served by
  `php -S` with the worktree's PARENT as docroot (docroot must be the parent so /engcalcs/... paths
  resolve -- the app's chrome is absolute-from-origin). Opened Net1, Water > Fire flow analysis,
  and read the real DOM:
  - Checkbox row ("Design check (effect on system)") renders as a genuine <input type=checkbox>,
    13x13px, checked by default (ask.design defaults to 'all').
  - The scope <select> ("Pipes and other junctions to check") sits directly beneath it in both
    reading order and pixel y (checkbox y=453/449, scope y=477/478 in two runs) -- reads as
    Tom's "(b) ...; (specify) ... All/Selected" structure, heading-then-detail.
    UNVERIFIABLE FROM HERE: whether the visual indent/grouping communicates "belongs to
    checkbox" strongly enough -- that is a look-at-it judgment a browser pass should make.
  - Unchecking the checkbox disables the scope select (select.disabled true); rechecking
    re-enables it. Confirmed via direct DOM property AND via a simulated change event.
  - Tab order through the dialog is natural top-to-bottom: ...Residual pressure, Design check
    checkbox, Pipes-and-other-junctions select, Lowest pressure... -- no keyboard trap, disabled
    control correctly excluded from the offsetParent/!disabled focusable list.
  - Both no-selection messages fire and match Tom's words character-for-character:
    - (b) "The design check scope is set to Selected, but no assets are selected. Select assets
      or select All." -- matches his 2026-09-29 quote exactly.
    - (a) "No junction is selected. Choose one on the map, or select All." -- matches
      lib/lang.ec.en.php.
  - Phone width: emulated 390x844 (iPhone-class) via CDP Emulation.setDeviceMetricsOverride.
    All seven dialog rows fit inside the viewport (rowRight 377 < 390, no overflow); the .lpn-ff-row
    CSS rule the branch added (`input[type="checkbox"] { flex: 0 0 auto }`) does what it says --
    the checkbox does not stretch to the 8rem control column.
- css/engcalcs.css diff is a single added rule, correctly scoped to `.lpn-ff-row > input[type="checkbox"]`;
  no leak into other checkboxes elsewhere in the suite (selector is scoped to the fire-flow form).

Verdict: READY. No blockers found. One UNVERIFIABLE FROM HERE item above (visual grouping
strength of checkbox+scope) is the only thing left for an actual browser pass to judge; everything
else -- wiring, wording, disabling, tab order, phone width, key hygiene, computation parity --
was measured, not argued.

Trap for next time: php -S's docroot must be the WORKTREE'S PARENT, not the worktree itself, or
every /engcalcs/... asset 404s as HTML and the app never boots (silent "Unexpected token '<'"
exceptions, page falls back to rendering something that looks like the homepage). Also: two
php -S invocations on the same port fail silently (older one keeps serving) unless you check the
log for "Address already in use".

## 2026-09-30 -- three branches reviewed (filed by the orchestrator from Perry's scratch notes)

- feat/copy-lock: READY; reproduced, OBSERVED in real headless Chrome, a pre-existing data-loss hazard
  (an Explorer copy opened in the browser that has the original open rebinds the original's tab to the
  copy's file); fixed on the branch the same day.
- feat/criticality: READY with fixes; hand-checked four rows on Net3 against pattern multipliers and a
  raw EPANET run; found two leaks (Clear rings wiped the report; both analyses could run at once).
- feat/find-filter: READY with one leak (adding a scenario counted as an edit of every filtered row);
  measured the snapshot cost at about 2% of existing waits on a 2,024-junction table.
## 2026-10-01 pre-review feat/demand-scaling (Task 754), Perry

OBSERVED (real Chromium, php -S worktree): Water > Analyze holds Fire flow, Criticality, Demand scaling. Net1 US default limit 20 psi: Find says 5.76; independent re-solve (own scaler, page engine AND built-in solver) 5.76 -> 20.11 psi, 5.77 -> 19.81 psi. Net3 limit 5 psi at 6 h: 3.10 holds, 3.11 does not, via the dialog's own Run. Save-as before/after runs: identical except project name and docId (the Save-as artefacts; a control save shows the same). SI example: 14.06 m H2O default (fire flow's own 20 psi converted, pre-existing).
OBSERVED: a Find result stays on screen, unlabelled, when the clock is moved to another time step (Net3: t=0 verdict "0.51" still shown at 6 h, where the true answer is 3.1).
OBSERVED: "1 times", "1 junctions" plurals; nothing grammatical handled.
TRAP for method: Session Save as needs answerTrainingPanel() then a second queuePick; compare files with the project name and docId masked.
## 2026-10-02 -- pre-review feat/keyboard-menu a7daeafc (Task 748)
- OBSERVED (headless Chrome, preview :8151): arrows, Home/End wrap, disabled rows skipped, Right/Left on fly-outs, Escape one level, Tab/Shift+Tab, Space/Enter open, mouse-open then arrow, keyboard-open then hover: all work in all 6 top menus and all 8 fly-outs. Focus ring plainly visible. Phone 390px: tap opens/fly-out, no trap.
- OBSERVED DEFECT: Enter/Space on a command row (Edit>Select, Map>Zoom to fit, Water>Settings/Calculate, Help>About) closes the menu and leaves focus on BODY; the builder's "give focus back to opener" does not fire (focus log: row out -> null, no focusin after). Row that opens an input (Find and replace) is fine.
- Method note: the harness checks "menu closed" after Enter, not where focus lands; a green harness said nothing about it.
## 2026-10-02 -- Task 680 feat/drawing-keep (44c13d15)

- OBSERVED: NOT READY. In real Chrome (Net1 <-> Elm-Street-Center, tab switch only), a kept drawing that returns is
  sized for the OUTGOING project's zoom. Net1 back after Elm: node diameter 65.7/131.5 px (should be 12/24), label text
  huge; Net1 back after Novato: nodes and labels vanish (sub-pixel). Control on master (port 8100): 12/24 every time.
  Cause visible in refreshAllFromDocument(): refreshSymbolSizes()/refreshFontSizes() run before restoreViewOrFit();
  applyView() then skips onZoomChanged() because the record's restored lastLayoutScale equals the new state.s.
  Re-verify against the current tree before citing.
- OBSERVED: the builder's harness cannot see this -- its stub never moves the zoom between projects.
- OBSERVED clean: no document-level lookup in js/*.js reaches drawing elements (all via the globals or a layer);
  no duplicate ids; hidden layers byte-identical across drag, undo, draw pipe, Calculate, Settings change;
  closing a tab frees its 5 layers (25 -> 20 -> 15 -> 10).
- Method note: the first-visit build is correct, so a test must RETURN to a kept tab and read sizes in pixels.

## 2026-10-03 feat/keyboard-menu (3b0c190a), menu mnemonics
- OBSERVED: builder's two harnesses green. Real Chromium, Net3, focus in Junctions table cell: Alt+Shift+F/E/M/W/H/L all open with first row focused. Enter on a command row with no box (Undo, Select, Zoom to fit, Calculate) leaves focus on the menu-bar button, keyboard mode already ended, so he cannot get back to the cell (kbdModeReturn only used on Escape). Settings lands focus on the box's close button.
- OBSERVED: Map > Background image > Move / Scale by picking / Scale ... around a point you pick are not marked pointer-only. Zoom Window is a toolbar button only (no menu row).
- CITED (code): chord matches e.code, so Dvorak/Hebrew users press the key at the QWERTY position while the badge shows a Latin letter. Ctrl+Option on Mac is VoiceOver's modifier.
- SPECULATION: Windows Alt+Shift layout switch interaction not testable here.

## 2026-10-03 — feat/label-cache (Task 681) pre-review

## 2026-10-03 -- pre-review feat/label-cache 5d5d9727 (Task 681), Perry

- OBSERVED (real headless Chrome, php -S, worktree vs a copy with labelCacheEnabled=false, same scripted session, visible label text/position compared): Net1, Elm Street, Novato world. Wheel in 6 / out 6, demand edit 0->777, time step, node drag, undo, delete, window resize, tab switch away and back, pan, zoom window (off-notch), Zoom to fit then wheel. No stale value, no label on a moved/deleted element anywhere. A revisited notch equals its first visit exactly (Novato, 5 of 5). After every change the next settle reports "bank miss (changed)" and rebuilds.
- OBSERVED: Novato revisit settle 10-15 ms, 0 passes, vs 70-100 ms with the bank off; first visits unchanged (~90-100 ms). Net1 ~1.3 vs ~3.5 ms.
- OBSERVED: the bank survives a tab switch away and back (same drawing object); values after a time step were current.
- OBSERVED, on master-equivalent code (bank off): return to Novato after 5 other tabs (drawing evicted, rebuilt from kept layout) at identical view: 78 of 123 labels differ from before leaving (some rows shed, positions moved). captureLabelLayout() omits alignedAlong, stationSides, hiddenYielded, customer spots (by reading). Cause not isolated to those four fields.
- NOT EXERCISED: Settings changes, recalc-off edits, hover/select, pinch, real customers, georeference change.
- Method: snapshots must exclude other tabs' kept (display:none) layers; tab order at load is nondeterministic, so verify the current tab by name. Never pkill -f with a pattern that matches your own shell command.

## 2026-10-03 -- pre-review feat/profile-file 0c7d728e (Task 604), Perry

- CITED: USEPA/EPANET2.2 Delphi_GUI/epanet2w/Dgraph.pas (raw.githubusercontent.com): Save does Insert(0,ProfileID) then SaveToFile; Open does LoadFromFile then Delete(0). Filter '*.PRO'. Format matches the parser: identifier line, one node ID per line (TStringList: CRLF, ANSI, no BOM).
- OBSERVED (real headless Chrome, php -S, Net3.lwn, file fed to the input via DOM.setFileInputFiles): menu row last, below a separator, 32px like the others, no icon, text aligned with the others; the Profile panel gained no control. Sample draws "Nodes: 5, length: 21490 ft"; notice "5 of 5 nodes found". Mixed file: "2 of 4 ... ZZ9, QQ". One usable: refused, notice names ZZ9. Input value is '' after each pick, so the same file twice re-fires. A link-only ID (112) is reported as not in this network, and the rest still draw.
- NOT EXERCISED: the native file chooser (headless cannot), the real click on the row, non-ASCII IDs.
## 2026-10-03 -- pre-review feat/contour c07094a8 (Task 600), Perry

- OBSERVED (headless Chrome, php -S on the worktree, Net3 and Net3-Novato-CA-World): Graphs > Contour turns on filled contours and opens Settings at Node colors; Filled / Line / None all draw and clear; 1 layer under the pipes; legend sentence present. Recalculate off + node drag: plot unchanged until Calculate (snapshot holds, but the old outline stays where the node used to be). Play at 1x, nodal plot: no long tasks, 60 fps, redrawn once per step.
- OBSERVED: 3x median leaves 39% of Net3's pipe length (40% Novato) outside the fill, whole outer loops bare. 6x gives 95%, unlimited 98% (copy with the factor tunable).
- OBSERVED: nodal fill puts a low-pressure halo round each tank (tank level used as pressure); gone with the ground option.
- OBSERVED (Mapbox tiles stubbed in page; the real token answers 401 "Invalid Token" from jasmine): with the ground option on, Play has ~22 long tasks up to ~150 ms in 9 s, and re-reads the ground tiles twice per pass (18 tile requests) because a one-entry cache is keyed on the plot outline, which moves when controls open/close pipes.
- OBSERVED: the contour consent dialog says "the area ... as tile numbers" in paragraph 1 and then "these positions ... those coordinates" and "May we send your node positions" (paragraphs 2-3 unchanged). privacy.php still lists only "Ground elevations".
- OBSERVED: a file saved with the ground option ticked opens on a browser with no terrain yes with the box ticked, no question, nodal plot, nothing in the legend.
- OBSERVED clean: no new host, cookie or localStorage key (ec_terrain only on yes, a no stores nothing); settings ride in the project and survive reload; tab switching leaves one layer; .inp export byte-identical with the settings on or off.
- OBSERVED (mutation, scratch copy): harness stays green with the 3x edge limit removed, with pumps joined, with closed links joined. Its "gap" case is two unconnected arms, so the zone rule masks it alone.
- Method: tab order at load is nondeterministic, click the tab by name. My `pkill -f` matched my own shell again (exit 144): never pkill with a pattern on the command line.

## 2026-10-03 -- pre-review feat/contour acb3c811 (contour rework), Perry

- OBSERVED (real headless Chrome via playwright-core Session, Net3, 1400x900 and 390x844): all loops filled at the 2.5x default; soft fade round the corridor ends; contour lines smooth at 1x and 2x zoom; 42 labels at 5 psi, 108 at 1 psi, zero label-label and zero label-over-node-label overlaps; a zoom keeps labels ~15.5 px; 8 colour-by choices draw without error (Head draws the wall at the closed Lake pump too).
- OBSERVED: wall (black casing) drawn at the River pump 335 only; the closed Lake pump 10 shows no wall under Pressure (its far side is the same zone). No valve in Net3, so the in-zone fault line is verifiable only in the node harness.
- OBSERVED: storage: one new key lpn_contourbox {left,top,w,h,open}, written on open and on close; toggling interval/opacity/labels/buffer writes nothing else; no cookie, no IndexedDB change. Contour settings ride in the project.
- OBSERVED: the box opens centred on the map and hides most of the network on a desk; on a phone it fills the screen (like Find), so the map cannot be watched while tuning. Play with contour on: 2 long tasks of ~60 ms in 5 s, none with it off.
- NOT EXERCISED: Recalculate-off with a pressure-changing edit (only an unconnected node), Mapbox DEM option (needs token), real valve.
- Method: playwright Session scripts in scratchpad; close the box with #lpn_contour_close.

## 2026-10-03 feat/flow-balance @ 15250325 (Task 600, System flow tab)

- CITED: EPANET 2.2 Delphi_GUI/epanet2w/Fgraph.pas GetSysFlow: loop `for i := JUNCS to RESERVS`, demand > 0 adds to CONSUMED, else subtracted into PRODUCED; tanks excluded. Builder's definition matches exactly.
- OBSERVED (headless Chromium, this tree): Net1 and Net3 draw 25 points per line; the "now" line follows the step selector; sum of all node demands per step is ~1e-8 m3/s; flow unit change relabels and rescales the axis; no-run message appears on a blank project; mutation (tanks counted) makes the harness fail 4 checks.
- OBSERVED DEFECT: no CSS for #lpn_sysflow_chart (css/engcalcs.css:2329 lists the other three), so at 1280x800 the chart is 340 px in a 260 px pane and the time axis is below the fold; Time series fits (211 px).
- OBSERVED: the new tab pushes the strip to a second row at 1280 px in ru, fr, es, pt, tr (en and de fit); the "System flow" label is English in every language until translated. Decays when the tab label is translated.
## 2026-10-03 -- pre-review feat/keyboard-menu f783fe5f (row mnemonics, hotkeys, Help), Perry

- OBSERVED (real headless Chromium, Net1, focus in a Junctions demand cell): Alt+Shift+W, G, P opens the Profile graph; letters show only after a keyboard open; a mouse-opened menu shows Ctrl+Z / 1 / Delete / 2-9 and no letters. No duplicate or missing letter in any top menu or fly-out in en de ru he zh am fr; letters identical with an empty project and Net1 (disabled rows keep theirs). Hotkey column: no wrap, no taller row, gap >= 40 px in all 27 languages; no row has both an arrow and a hotkey.
- OBSERVED DEFECTS: (1) Scenarios fly-out letters of the fixed rows move with the number of scenarios (Delete scenario S with 7 scenarios, D with none; Basic mode C vs M). (2) A Latin key with no row of its own falls back to the row at that QWERTY position: keydown key=b code=KeyN (Dvorak b) in Edit fired the Delete network confirm. (3) After W,G,P focus lands on BODY, so a following "5" switched the map to Add Pipe. (4) Branch-level, present at 90ff85d4 too: while the run box is up, the first Enter on a keyboard-focused menu row is eaten by lpn-time.js's document Enter-closes-box listener (menu stays open).
- OBSERVED by running the page's own menuMnemonics(): a recent file whose name starts with L takes Close's letter (Close becomes 1).
- OBSERVED: harness mutations (hotkeys off, disabled rows skipped, old Help text) each fail it. Help Menus block is English in all 26 other languages (key only in en).
- Method: example cards fail to click once a chord+Escape has run; open the example first. ▸ renders as tofu in headless Linux (font), not a defect.

## 2026-10-03 -- pre-review feat/calibration 712bb260 (Task 601), Perry

- CITED (USEPA/EPANET2.2 Delphi_GUI Fcalib.pas, Uutils.pas): mean error = mean |sim-obs|; RMS; r between per-location means (0 when undefined); measured time linearly interpolated between report steps; Nsim=1 compares EVERY measurement to the one value; computed < 0 skipped; flow compared as |Q|; Tokenize splits on space, tab AND COMMA; a location group is a run of consecutive lines (a repeated ID later is a new row); t = duration is skipped (j2 out of range).
- OBSERVED (real Chrome, php -S, Net3): Water > Reports > Calibration between Status and Full, rows do not overlap; sample loads; stats 15/35/123/247 = 6/5/4/3 obs, r 0.992, J999 listed and counted, 26 h skipped and counted; three tabs draw; 11 rings on Time series; reload clears; no localStorage/cookie/IndexedDB change across the calibration steps.
- OBSERVED: independent epanet-js solve + EPANET's algorithm gives sim means 49.62/60.14/66.47/53.11; page shows 49.64/60.17/66.51/53.14 -- a uniform +0.05%, the suite's psi factor (0.43353 psi/ft) vs EPANET's 0.4333. Pre-existing, not this branch.
- OBSERVED DEFECT: the file is page-global. Loaded on Net3, switch tab to Net1: the report compares it against Net1's node 10 and Net1's Time series draws Net3's measured rings on Net1's node 10.
- OBSERVED DEFECT (parser, node): after an unreadable line ("J1 6:00 n/a") the continuation lines below it are filed under the PREVIOUS location (15), not J1; only the bad line is reported. EPANET files them under J1.
- OBSERVED: comma-separated lines ("15,0,42.1") are all rejected; EPANET reads them.
- OBSERVED: single-period run (Net3, duration 0): 18 of 19 measurements "outside the times", only t=0 compared; EPANET would compare all 19.
- OBSERVED: chart text 10 px at desktop, 7 px at 390 px (fixed viewBox), where the house Time series chart stays 10 px.
- OBSERVED: harness mutation-tested on a copy: signed mean error, nearest-step, correlation over points, continuation ignored, a localStorage write -- each fails it.
- Method: Net3.lwn duration -> 0 with sed gives a steady copy; DOM.setFileInputFiles drives the real FileReader path.

## 2026-10-04 Task 757 feat/table-selection (HEAD d2276943), pre-review
OBSERVED (real headless Chrome via browser-drive.js, Net3, php -S :8731 from worktree parent):
- Steps 1,2,3,4,5,6,7,9,10,11 pass. Ctrl+Shift+L is not intercepted by Chrome; handler fires from a focused cell.
- Step 8: drawn junction joins ("3 of 93") but only after a tab bounce; an UNFILTERED table also does not refresh on draw (92 -> 92), so not a regression.
- Phone 390x844: button on the Print row, hit-testable, strip height 130 with or without it (no extra wrap).
- Not exercised in real Chrome: paste-as-new (clipboard), project-switch clearing, mutation test of builder harness.
- Trap for next time: cookie banner covers the pane at 900px tall; click "Refuse all" first. Toolbar buttons carry aria-label, not title.


## 2026-10-03 — feat/dialog-audit (Task 710)

- OBSERVED (real Chrome, 1400 and 390 wide): scale-by-picking shows its instruction as a notice that is gone at 8 s. What remains is the generic bar "Adjusting the background image. [Cancel]"; the mode hint underneath is the SELECT-mode hint (not a picking hint), and at 390 wide the hint is display:none. The builder's "the picking mode itself still shows its own hint" is false. The second click still ends in a native prompt, so scaling can be finished, but a user who pauses >8 s has no instruction and no count of clicks made.
- OBSERVED: with the Libraries box open at 390 wide, a refused import's warning sits at (35,120) and elementFromPoint there is the library box, so it is hidden behind it. At 1400 wide the box is at left 692 and does not cover it. Same for Library "delete in use" refusals (the box is open by definition).
- OBSERVED: lpn_storage_unreadable was a modal because the status line is wiped by the first solve (code comment); now an 8 s notice. Log keeps it, but the user must know to open the log.
- OBSERVED: dedupe-on-text only: the newer severity replaces the older row; no hidden second occurrence, a notice/warning pair with identical text collapses to one row.
- Builder's two harnesses pass. Method note: a notice is invisible-by-position whenever a box covers the map's top-left; check elementFromPoint, not display.

## 2026-10-04 feat/scenario-option (Task 755), SHA 5ca59b4f
OBSERVED (real headless Chrome, Net1): builder's steps 1-10 all hold. Slider 25 stops on Base, 49 on a 48:00 scenario, frames match; export [TIMES] 48:00 vs 24:00; Ctrl+Z/redo, abc/-1 revert, 0 steady (slider off), save/reopen, narrow window scrolls (tablewrap).
OBSERVED: master compare of Net1 reads 2.57 ft/s; branch reads 2.76 at 11, 16:00 (whole-run extremes), with an on-screen note.
OBSERVED: Settings > Time shows 24:00 while a 48:00 scenario runs, no note. Editing it there changes nothing for that scenario.
OBSERVED: mutations (docTimes reads doc.times; export ignores opts.times) fail the harness.
TRAP for probes: the page adopts orphan localStorage projects in nondeterministic order; clear all lpn_project_* keys first. Menu text must be matched exactly ("Base" also matches "Apply Base values").
NOT CHECKED: pixels of the Time Series graph axis after switching back.

# Perry, Task 739 feat/setting-scope 8e493fe5 (2026-10-04)
OBSERVED: builder harness all ok. My own probe (probe.js, scratchpad) drove ~140 random Settings controls (3 seeds, incl. non-first rows the harness skips) and diffed lpn_* localStorage: 0 genuine mismatches (apparent ones were units dialog needing OK, out-of-range typed value, my own stale-index bug).
OBSERVED: divider tip absent at 0.7 s, present at 1.3 s; no native title. Search "browser" -> Page + Hydraulics only.
OBSERVED: Page marker "Saved in this browser" sits over Restore defaults / Start fresh buttons, which reset project settings.
OBSERVED: no colour inputs present on Net3 default, not driven.
# Perry 2026-10-04 feat/basemap-style (Task 617)
OBSERVED: harness basemap-style-harness.js passes; headless Chromium with stubbed OSM tiles: filter computed on .lpn-basemap only (canvas, credit none); survives reload and New Project (geo and local SI); old/unknown values Normal per harness. Satellite, visual look not checked. No new storage keys.
# Perry, 2026-10-04b, feat/dialog-audit (Task 710)
OBSERVED (real Chromium, no seam, own server): delete network Esc/Enter/double-Enter OK; new scenario prompt, double-Enter creates one; scenario delete Esc keeps it; friction select shows old value while box open, Esc keeps, Enter applies; search consent Esc = declined, 0 requests, Enter = accept then query prompt; consent buttons styled identically; goto bad input; scale-by-picking end to end; remove-backdrop Esc keeps.
OBSERVED defect: phone 390px, Scale-by-picking bar is a 195px x 400px column over the map (bar rect 98..293 x 426..828).
OBSERVED defect: held Enter after keyboard-opening Edit > Delete network auto-repeats into OK and wipes network.
NOT RUN: georef two-point/Keep placement, Revert/Save as, cascade multi-delete with scenario overrides, terrain consent. Code-read only.
Seam lpnDialogAnswerer: only lpn-dom-stub.js, lock-ask-browser-drive.js, dev/browser-pass/lib/pickers.js inject it; none in shipped js.
# Perry 1004c feat/tip-verdict
OBSERVED: elev_source_tip rewrite+2 requests not applied; mean_err_tip/pane_print_tip/time_run_tip delete verdicts not honoured; style leftovers (Checked/Click in scenario tips, "typed above"). Harnesses tip-verdict, deleted-key, default-pattern, custom-property pass. Headless load: 0 console errors, no empty titles.

## 2026-10-04 -- feat/chain-draw (Task 719), SHA b480ed0b
OBSERVED (real Chromium, preview :8106; probes in scratchpad/perry/p*.js):
- Core chain works: nodes/pipes counts exact on every exit (Escape, 2xEsc, right-click, button again, keys 1/2, new project, tab switch). No dangling pipe/orphan found. Snap radius ~12-14 screen px at all zooms.
- Dbl-click makes one junction, not two. Undo walks chain back correctly; Redo does NOT carry the ring forward.
- Click on a pipe ends the chain AND drops to Select with Properties open (inherited LINK_CLICK_EXITS_MODE).
- Phone: mode line is 0x0 (hidden), so "Press Escape" never shown; no on-screen way to end chain except Edit > Select.
- Toolbar goes 1 row -> 2 rows at window widths ~1201-1300 because of the extra button (measured by hiding it).
- Stale red rubber band over last pipe until pointer moves; after pan/pinch on touch it persists -- same in Pipe tool (inherited).
- Harness mutation: 4 mutants all caught (8,8,5,2 FAILs).
- Agent report said "Insert > Junction and Pipe": true, it is Water > Insert.
SPECULATION: none left.

# Perry journal, feat/pda ac32b95f, 2026-10-04

OBSERVED (re-verify before citing): Net1 US PDA min20/req150: page delivered demands equal epanet-js on the page's own export (131.24, 129.59, 87.21...). EPS steps show per-step deficits. Recalc OFF keeps snapshot.
OBSERVED: Convert as US->SI leaves minPressure/reqPressure unconverted (20/150 become 20/150 m H2O); convertUnitValues has no hydraulics branch.
OBSERVED: import of GPM file with `Pressure KPA` reads Required 400 as psi; EPANET reads kPa. Page delivered J1 81.98 vs EPANET 235.38.
OBSERVED: Required<=Minimum -> EPANET Error 200 shown with "numbers on screen came from the built-in solver" (false: nothing is shown).
OBSERVED: leftover Min/Req written to export after switching back to DDA; EPANET rejects Min>=Req even under DDA.
OBSERVED: EPANET GPM default Required Pressure is 0.1 psi (measured with epanet-js); tip says 0.142 in US.
OBSERVED: mutation: harness misses a broken Minimum-pressure conversion and a dropped Minimum Pressure line (all its cases use min 0).
Scripts: scratchpad/perry/p*.js, mutation copy scratchpad/perry/mut.

## Re-review at 6112980a (OBSERVED)
1 Convert as: fixed (14.07/105.5 m; same 87.5% delivery) but Settings shows 14.068774521117009 unrounded.
2 Required<=Min: fixed, clear message, also catches blank Required with big Min.
3 `Pressure KPA`: not honoured, now REPORTED in import dialog; answer still wrong by design.
4 leftover DDA export: fixed (no lines; epanet-js opens it).
5 default tip: fixed ("The default is 0.1 psi"; blank now sent as 0.1 psi).
6 dropdown fits ("Pressure driven"); stale unit labels until Settings reopened: not fixed.
Mutants: Minimum Pressure line omitted: now caught. Minimum conversion removed: STILL not caught (psi case).

# Perry journal, feat/times-statistic a18d28ac, 2026-10-04

OBSERVED (re-verify before citing): vendored EPANET (2.3.05) writes AVERAGE/MINIMUM/MAXIMUM/RANGE report blocks; link FLOW statistics use ABSOLUTE values (Net1 link 110: Averaged 575.06, Min 51.87, Max 1100, Range 1048.13 gpm; signed from the same 25 hourly values would be 5.74 / -1029.42 / 1100 / 2129.4). Pressure, demand and pump headloss are signed; the branch computes flow signed -> MISSED for any reversing link.
OBSERVED: EPANET averages the reporting periods from Report Start only (Report Start 6:00: node 10 = 121.77 psi = mean of 6..24h, not 123.60). Branch's frames already start at Report Start, so that part is right.
OBSERVED: the Settings select, the extra last entry, return to normal steps on goTo, NONE removing the entry: all work in a browser. Map labels carry no sign they are an average (legend still "P=Pressure").
OBSERVED (outside branch): app's Net1 EPS diverges from raw EPANET on reference Net1.inp from 10:00 (pump 9 control, example stores "unit":"head" for value 110); not investigated.
Harnesses: inp-export, net3 roundtrip, passthrough, import, times-statistic all pass. Branch is 18 commits behind master (diff vs master shows reversals; three-dot diff is clean).
Scripts: scratchpad stat.js, step.js, rs.js, br.js.
## feat/dock-flag-order at 8fa3fea5, flag drag reorder (OBSERVED, 2026-10-04)
OBSERVED: with 3 flags on one bar, a drag moves the flag exactly one slot then stops. Chrome releases pointer capture when insertBefore moves the tab (lostpointercapture fires mid-drag), so later moves and the pointerup never reach it. Mouse and CDP touch alike.
OBSERVED: consequence: no dockOrd stored, `lpn-dock-tab-drag` outline lingers, order reverts on next layout/reload. The builder's harness has only 2 flags so one slot is all it can test.
OBSERVED: at width <=640 docking is off (dockSideOf), so no flags exist on a phone; touch tap works at 700 px.
SPECULATION: record-less boxes (lpn_popup, crit, ds, alt, calib) sort last on reload (1e9).
Lesson: a harness with the minimum count of items cannot see an order bug that needs three. Probes deleted after use.

## feat/dock-flag-order re-review at ae1a7f06 (OBSERVED, 2026-10-04)
OBSERVED: first-pass defect fixed. 3 flags right bar, top flag dragged 300 px: order polled mid-drag walks one slot at a time to the end, ranks 2,0,1 stored, no stuck mark, survives reload, click after reload opens the flag it names. 4 flags left bar (Properties among them), last flag dragged 400 px up: reaches the front, no stuck mark; after reload Properties is gone (by design), others keep order; click opens Libraries. Harnesses: flag-order 31/31, dock-browser 71/71, title-band 156/156.
OBSERVED defect (minor): a one-event flick whose end point is off the strip (e.g. -150 px from the 2nd flag, strip top is y=116) changes nothing; same flick ending on the strip, or a stepped drag to the same point, reorders. Mouse only; touch flick not tried.
Probes in scratchpad/probe.js, probe2.js (copy of builder harness head).

## 2026-10-05 feat/engine-prefetch (Task 726), 65476269
OBSERVED: harness passes; mutations: savedata gate removed -> caught; idle removed -> caught; Run awaiting in-flight prefetch removed -> NOT caught; enginePromise guard removed -> NOT caught (harness counts server 200s, HTTP cache hides repeats).
OBSERVED: gating is main-thread idle only, not network idle; 3g not refused. prefetchPromise has no timeout; Run awaits it at low priority.
OBSERVED: only looped-network.js init schedules it; no other page. consent_body/privacy sentences unaffected; lpn_engine_fetching still true.
SPECULATION: two tabs both fetch if race before first put.

## feat/find-source review at e184bf40 (OBSERVED, 2026-10-05)
OBSERVED: Source scope found exactly the four nodes carrying a source quality on Net3 (Tank 1, J15, J40, Reservoir Lake); guard mutation bit (4 failures). MISSED by builder and harness: Filter in table under Source answered "applies to no table" for the source properties, left a stale Junctions filter, and Source > ID emptied Pipes. Also: three meanings of "source" in one menu (scope, dose properties, Connectivity wording) and junction-only/tank-only properties offered under Source. All fixed at e999a378 per the builder; not re-reviewed.

## feat/find-source re-review at e999a378 (OBSERVED, 2026-10-05; re-verify before citing)
OBSERVED: node-only filter, trimmed list, Replace list and no-chemical hint all held in real Chrome on Net3.
Method: Quality and sources set by editing the project file, then Find driven by real clicks.
Open, pre-existing and generic: a mixed-scope compound Filter in table answers "applies to no table" and leaves the old filter.

## 2026-10-05 Perry: feat/tip-door pre-review (tip 02c0e67d)

OBSERVED (headless Chromium, desktop 1400 and phone 390x844 touch, this tree; re-verify before citing):
- 15 calculators (all but Looped Network): clicking a ? opens, hover opens nothing, Esc / outside click / second click / Tab-away close; label words still focus the field; touch tap works, no keyboard raised. Harness 47/47, and the same harness FAILS on a master extract (so it is not decoration).
- Looped Network: all 37 desktop / 35 phone glyphs in Settings+Find+Fire flow etc. open on click; Properties pane glyphs (10/10) open; tip follows its ? when the Settings box scrolls; three Analyze boxes each have a corner ? with intro + scope tip joined, rows with a tip each show a ?.
- DEFECT (low): EngCalcs._explainOpen is not cleared when the box is rebuilt/hidden by a route that makes no pointer event; the next Esc is swallowed (does nothing visible). Repro: open a row ? in Demand scaling, change scope programmatically, press Esc once: _explainOpen still true until that Esc.
- Remaining hover-only ?: a ? inside a link or button (Darcy-Weisbach "Kinematic viscosity, v ?", Looped "Something wrong here? ?"). Hover shows tip (desktop); click follows the link. Pre-existing path, but not "one door".
- Phone: 22rem tip is flush with the right screen edge (left 38, right 390 of 390).
- Parity with master (not regressions): glyphless titled labels in Settings (Total run time, Use units...) show no tip on tap on either tree.
SPECULATION: looks (colour/focus ring on the ? when tabbed) not checked.

## feat/scenario-table at 0b973478 (OBSERVED, 2026-10-05; re-verify before citing)
OBSERVED real Chrome (Net1, Net3): Show scenarios works on Junctions/Pipes/Pumps; override wash, writes to the row's scenario only, undo/redo lands right, active scenario unchanged, bad input rejected with dialog, copy TSV ok, phone scrolls, Net3 368 rows toggle ~0.85 s.
OBSERVED defects (minor): new scenario while shown appends its rows at the bottom, not beside each asset; rename leaves old name in Scenario column until switch; fill down makes overrides equal to parent.
OBSERVED: stable sort changes ordinary tables vs master (tie rows keep previous order instead of ID) - intended.
Lesson: pane toggle button toggles; sort lives on the arrow button; dialogs routed to native by seam (answerPromptWith).

## 2026-10-05 Perry: pre-review of scenario model stages 4 and 5 (feat/bentley-interop @ 9b924f90)
- OBSERVED: harness passes (466). My own adversarial cases: shared alt across branches, child of alt-naming scenario, promote with ancestors, calc sets with parents, delete refusals all CONFIRMED.
- OBSERVED: mergeAlternativeInto() loses a nearer `demand` when the target holds a `demands` list (9 -> 100). Repro in scratchpad perry1.js.
- OBSERVED: merging an alternative into one that is not its ancestor silently drops what the first inherited from ITS parent (123 -> Base's 18).
- OBSERVED: with a stored tree, N setProp calls are quadratic (2000: 0.47 s, 8000: 8.3 s; derived: 9 ms) -- touchTree() empties the whole cache per write, and setProp reads between writes.
- OBSERVED: mutating out touchTree for clearOverride, createStored, deleteStored, merge, promote, eachOverrideMap, createScenario, deleteScenario, demandMultiplier, georef, applySaved, restoreUndoSnapshot leaves the harness green; the real code does touch at each.
- OBSERVED: no-tree examples re-save byte-identical to the pre-stage-4 code (md5, 13 files). Tree survives Save As, autosave, round trip; .inp from Base unchanged by a tree.
- Not checked: how anything LOOKS (nothing in the UI); paste / find-and-replace headless through the real UI.

## feat/tip-door at 4df634f8 (OBSERVED, 2026-10-06; re-verify before citing)
OBSERVED real Chrome (Net3 desktop, 900 touch, 390 phone): the delegated listener works for HTML titles: toolbar, menu rows, Water button (title parked while menu open, restored on close), pane close x, tabs, synthetic disabled button (Chrome fires pointerover on it), Tab-key focus tips; tap on a toolbar button / menu button / menu row just acts, no tip left. Harness 12/12 and 5/12 with the wireTipDelegation() call removed (so it is not decoration).
OBSERVED MISSED: SVG <title> CHILDREN still give the browser's native tip: Time series tab on Net3 has 100, Profile 126 (also Frequency, Calibration, scenario override ring via setOverrideTitle). The harness skips svg on purpose. CLAUDE.md line "the browser's native tooltip never shows" is false for these.
OBSERVED DEFECT (touch only): a non-control titled element (pane grip) tapped on a touch device opens a click-trigger tip that stays when you tap elsewhere (still up 1.5 s later); was silent on touch before.
Fire flow strings match Tom's words; only those two keys changed. dev/translation_payloads/lang.en.json still has the OLD accounting text (orchestrator regenerates).
## 2026-10-06 feat/asset-type (Water > Change type)

- OBSERVED (headless Chrome, Net1, tree 0f448176): tank 2 -> reservoir leaves head blank, so head = elevation 850 not 970; every junction pressure fell about 119 -> 60 psi after one convert. Dialog lists the lost water depth but never says the head changes.
- OBSERVED: with Recalculate off, the converted node's label shows P=0.00 (invented) while neighbours keep stale values.
- OBSERVED: undo and redo restore the doc byte-identically; Tables row counts move between tabs; symbol class becomes lpn-node-tank; lost-values list correct for junction (demand+extra, pattern, emitter) and tank (depths, diameter, volume curve, mixing, coeff); VOLUME curve stays in doc.curves; only `nodes` changed at top level.
- NOT CHECKED: Properties box refresh (box was closed), Net3 solve, scenario overrides in browser (harness covers).
- Method note: scratch copy of the tree with an injected EngCalcs.__t hook, served by php -S; real worktree untouched.

## 2026-10-05 feat/backdrop-attach (Task 282)
- CITED: EPANET 2.2 Delphi GUI, USEPA/EPANET2.2 Delphi_GUI/epanet2w/Umap.pas GetBackdropBounds: x0 = LL.X + Offset.X; y0 = UR.Y - Offset.Y (Y offset is DOWN-positive; Fmap.pas EndPanning comment agrees); picture keeps its aspect: if AR>1 h=w/AR else w=h*AR.
- OBSERVED: branch moves picture UP for positive OFFSET Y (OFFSET 0 10 on rect 0 0 200 50 -> top 60, EPANET 40). Portrait 100x400 picture in 200x50 rect lands 800 tall, EPANET 50 tall.
- OBSERVED: undo/redo is one step, re-import clears, no new localStorage keys. Tip is a visible div, not ec-help glyph (findHelpLabel exists). Geo export DIMENSIONS lat off by ~2 deg (code untouched by branch, not checked on master).

## 2026-10-05 feat/backdrop-attach, Export EPANET file saves BMP + .bpw (commits after 1117771d)
- CITED: EPANET2.2 Fmain.dfm picture filter is *.bmp;*.emf;*.wmf only; Umap.pas GetBackdrop is TPicture.LoadFromFile; no png/jpeg unit in Fmain/Umap/dpr. Builder's citation holds. Uimport.pas uses DIMENSIONS verbatim as map extent when present.
- OBSERVED (Chromium, flock): builder harness 61/61. My own run: Elm Street moved/scaled via world file -> DIMENSIONS, C/F, BMP all agree; RGBA PNG exported on white (alpha 0 -> 255,255,255; alpha 128 red -> 255,127,127); 4000x3000 PNG ends as 1600x1200 BMP 5.7 MB (existing 1600 px store cap), ~5 s.
- OBSERVED: Elm Street 3 of 18 nodes lie outside the picture rectangle that becomes EPANET DIMENSIONS. Unverifiable without EPANET desktop whether they draw. Decays: re-check against tree.
- Nothing stored on device in the diff.

## 2026-10-06 Perry: feat/backdrop-attach re-review, one .zip (tip 8adc7601)
- OBSERVED (Chromium via playwright, flock; re-verify before citing): builder harness 77/77. Zips from the page for Elm Street, "Café Ñandú 水" and "a$&b {file} x": Info-ZIP `unzip -t` OK, python zipfile testzip OK, flag 0x800, DOS date = local time, MS-DOS origin, no data descriptors. Stored fallback (CompressionStream deleted) also valid.
- OBSERVED: my own raw-CDP page that fires three downloads from one click lands only the first in headless=new Chrome with default prefs, so the harness's real-Chrome section does discriminate (not decoration).
- OBSERVED: inp-export (4497), net3 round trip, passthrough harnesses pass; branch's lpn-inp.js export change is gated on opts.backdropFile only.
- OBSERVED defect (low): String.replace with a name holding `$&` or `{file}` mangles the status line (project named `a$&b {file} x`). Files themselves fine.
- Other languages have no new keys, so they fall back to English (no stale translation).
- Not checkable: Windows Explorer, 7-Zip, macOS Archive Utility, EPANET desktop.
## 2026-10-05 feat/feedback (36dc08eb)
- OBSERVED: ecContactCompose resists CRLF in code/lang/cat/email; empty email sends, replyto ''. Harness passes.
- OBSERVED: privacy.php line 74 still lists only "name, email address and message" -- page, language, category, error code undisclosed.
- OBSERVED: contactYourEmail deleted from all 26 lang files; non-English pages now show English "Email (only if you want a reply)".
- OBSERVED: uppercase email (A@B.com) rejected by old lowercase-only regex; empty-message refusal is a bare die() text.
- OBSERVED: with empty email, mail headers end in a trailing CRLF (unverified effect).
- SPECULATION: render in php -S needs a parent dir with an /engcalcs symlink (base path).

## 2026-10-06 feat/feedback rebuild (eccd64ca) (OBSERVED; re-verify before citing)
- OBSERVED: no <a>/href/contact.php added vs merge-base; contact.php, formmail.php byte-identical to master; privacy.php differs only by the intended two edits.
- OBSERVED: harnesses 42/42, 74/74, grievance ALL PASS. Mutations: honeypot removed -> caught; rate limit removed -> caught; explicit CR/LF email check removed -> NOT caught (regex alone also refuses; redundant, harmless).
- OBSERVED DEFECT: 26 non-English lang files keep the old lpn_wrong_tip ("nothing you typed... Nadie puede responderle... Use Ayuda, Corregir algo") - now false. New lpn_fb_* keys fall back to English.
- OBSERVED: desk box 506x579 px (not small); phone 358x611, "What this sends" line clipped at the bottom of the box on 390x844 (scroll, unmeasured). Enter in email sends; Enter in comment is a newline.
- OBSERVED: outside click does not close box; Esc/Cancel reopen fresh.
- SPECULATION: global rate limit lets any curl script lock out real reporters for 10 min.
## feat/value-warning at 424b278e (OBSERVED, 2026-10-06; re-verify before citing)
OBSERVED real Chromium: branch's own harness passes. All 7 shipped examples: 0 warnings in every table. Undo/redo, unit change (in to mm: thresholds 12 and 3810 mm), method change all refresh the glyph. Net3 Pipes tab fill median ~9-10 ms before and after; 117 glyphs painted at no measurable cost.
OBSERVED DEFECT: touch (hover none): tapping the glyph in the Properties box opens the tip AND focuses the Diameter input (label activation), the exact 2026-08-29 complaint; initTips only cancels this on `.ec-tip`, the glyph here is a bare `.ec-help`. Tables-pane tap also focuses a cell input.
OBSERVED: Basic-example-SI-units opens with roughness unit ft (pre-existing); under D-W its tip reads ft in an SI project.
SPECULATION: how the glyph looks (zero-width inset over the input end) not judged.

## 2026-10-06 Perry: Settings table (Task 721 stage 3b), feat/bentley-interop @ 365def3d
OBSERVED (real Chromium, this tree; re-verify before citing):
- Branch harness passes (settings-table-browser-harness.js); removing undoTopHoldsSettings() from the Base write makes 3 checks FAIL, so the undo claim is not decoration.
- Typed-value refusals (bad number, 0 or negative multiplier, unknown choice, bad time) revert silently, no dialog, no undo step. Same as the ordinary tables. Choice rows have no picker: the exact word must be typed.
- Undo: Ctrl+Z after [Base table edit B, then Settings-box edit X] undoes B AND reverts X (B's step carries the settings as they were before B). Element edits do not do this. Redo likewise.
- Settings box vs table: with Peak open and a Peak override, picking another friction method in the box silently writes Base, the box snaps back to Peak's value. With no override, the box edit lands in Base and Peak follows with no mark.
- A row exists only if the project STATES the setting: Net3 lat/lon has no Friction method row (status bar says Hazen-Williams); a new project has no Accuracy, Maximum trials, Contour interval rows although the Settings box shows them.
- Value cells show stored ids (rdylgn, pretty, osm, muted, dem, value, top-right) and raw JSON (Map view, colour band boundaries, Quality parameter); Value aria-label is the raw path. Units not shown on Values (65000 for map width).
- New scenario seeds its own demand multiplier: wears the override wash while "No. of overrides: 0"; then Base edit to 1.4 leaves Peak at 1 and the count becomes 1.
- Perf Net3, 5 scenarios, Show scenarios 1422 rows: toggle 229 ms, one edit 60 ms sync.
Not checked: how anything looks beyond screenshots read; phone width of a 12-tab strip.

## 2026-10-06 Perry: Settings box seam re-review, feat/bentley-interop @ 60729ab4
OBSERVED (real Chromium, this tree; re-verify before citing):
- Branch harness settings-table-browser-harness.js passes. My seven repros: undo-only-what-an-edit-changed FIXED; box edit in Peak lands in Peak, Base untouched (also through the real in-page friction confirm: Cancel changes nothing, OK writes Peak); unstated settings are rows "X (default)" on Net3 lat/lon and a new project; new scenario seeds nothing (row unmarked, count 0, follows Base edit to 1.4); undo/redo across Base, Peak, Off box edits steps one edit at a time, redo-all restores identical stored JSON; reload leaves stored JSON identical; Net3 typing in a box number field with 2 scenarios + Settings tab open: no long task, 15-64 ms. Still raw ids: Node color "pressure", Pipe color "velocity" (read-only).
- DEFECT: with a scenario open, typing more than one character in any LABEL text field of the Settings box (Bef., Aft., text between values; 66 of them on Net3) keeps only the last character ("abcdef" -> "f"; paste of one string is fine). Each keystroke's rebuild swaps the input for a copy with the caret at 0. Base is fine. Number fields and the ID-prefix/other change-driven text fields are fine.
- DEFECT: Graphs > Contour menu row, run in Peak, writes Base (colour field pressure, contour fill smooth, lines on); Peak holds nothing. showContour() is outside the seam. The box's own controls then write Peak correctly.
- ID prefix "Apply to all" in a scenario renames Base's assets after a confirm; "Apply these new-asset values" is refused with "only in Base". Inconsistent, structural either way.
- Fuzz of all ~300 Settings controls in Peak (real edits): Base changed only through Units (by design: "Units are the same in every scenario"). Buttons, ramp popup, custom property add, time settings, energy, new-asset defaults, colour breaks all land in the scenario.
Not checked: how the box looks; Show scenarios toggle time re-measure; toolbar/legend controls outside the two boxes.

## 2026-10-06 Perry: Stage 3c (held mark in Settings box, hold the view), feat/bentley-interop @ 70cdf9a3
OBSERVED (real Chromium, Net1 XY and Net3 lat/lon, this tree; re-verify before citing):
- Branch harness passes; three mutations (untag symbol size, drop the undo redraw, drop remembering Base's view at Hold) each make it FAIL. routing, setting-scope, settings-table harnesses pass.
- 1:N honest at centre in Web Mercator: Net3 lat/lon 1:61919 vs my own WGS84 parallel-radius figure 61918.7. Resize keeps centre and scale. Save/reopen keeps held view and overrides; an `s`-form view still read; master and the pre-stage branch both open the new file without error.
- Base fuzz of 65 box controls: no marks in Base or in Peak. Rapid switching (32 switches) lands on the right view.
- DEFECT: Clear override on friction method leaves default roughness (0.00492, a D-W number) and roughness label decimals held in the scenario under Hazen-Williams. Base text for that default reads "Base: 100 ft".
- DEFECT: label text fields (Bef., Aft., Text between values) typed in a scenario do not mark until the box rebuilds; then the note says "Base: Not stated" while Base shows "Q=".
- DEFECT: latitude outside +-90 accepted (clamped to 85.05, scale recomputed wrong); longitude outside +-180 refused. A typed centre that only pans leaves a blank map with no "network is intact" notice. Centre boxes have no visible lat/lon or X/Y label.
- Minor: corners do not update on window resize until next pan/zoom; after undo of a view Clear override, or reopening, the note is a bare "Clear override" with no Base line, and undo does not move the camera; search "friction" shows the amber edge but hides the Base line and Clear override; label-row notes give a bare value ("Base: 0", "Base: No") without saying which part.
- Typing a scale in Base marks the file changed; panning does not (by design per code comment).
SPECULATION: "Base:" equal to the held view right after Hold may read as pointless to Tom.
## feat/table-export (Task 776) at 9dd3bc32 (OBSERVED, 2026-10-06; re-verify before citing)
OBSERVED real Chromium, Net1 solved: CSV and ODS download once per click from Junctions, Pipes, Pumps, and from a Show-scenarios Junctions table; results columns carry the displayed numbers; sorted order and Selection-only filter honoured; headings clean (no soft hyphens), units present. ODS passes zipfile/unzip -t and XML parse; office:value always dot-decimal, also under ?lang=fr and de (cell text is never localized). Copy with headings and plain Copy read back from the real clipboard correctly. Menu fits at 390x900 and 390x640. Harness 3 mutations all caught. No LibreOffice/soffice on this box: a real office suite NOT run.
OBSERVED limits: an empty table (Valves, 0 rows) has no cell to right-click, so it cannot be exported; yes/no columns export 1/0; a From/To value like 007 would be a float cell with office:value="007" (office suite behaviour unverified); fr/de menus show the three new rows in English until translated.
Lesson: pressing a menu row by text prefix hit a different "Copy" button elsewhere; match inside the menu only.

## 2026-10-06 feat/dxf (Task 772), pre-review

- OBSERVED: ezdxf 1.4.4 recover+audit+strict read: 0 errors on Net1, Net3-World, a nasty project (spaces, accents, CJK, 5000-char DESC, caret and percent sequences, 1.2e9 coordinate, customer) and Net3-World with a customer. dxf and dxf-parser (npm) also read them. LibreCAD 2.2.1.5 AppImage extracted but needs an X display (only xcb plugin; no Xvfb), so it did not read them. No gcc to build LibreDWG. AutoCAD/BricsCAD/ODA: not run.
- OBSERVED: a literal "^" is written as "^" (DXF Reference: caret must be written "^ "); strings over 2049 characters are written whole (limit 2049 for group codes 0-9, 1); "%%" is escaped in TEXT but not in ATTRIB/ATTDEF values; a user's own "\U+XXXX" is not escaped.
- OBSERVED: text height and symbol size follow the map zoom at export: Net1 at zoom 0.5 text 17.2 units, at saved zoom 1.2, at zoom 200 0.043 on a 70-unit-wide drawing.
- OBSERVED: the layer table matches the Duke-hosted AIA CAD Layer Guidelines text for EQPM, VALV, TANK, LABL, TEXT, RDME; NODE is a prescribed minor group there, not user-defined. That PDF is an older edition than v5; v5 itself was not fetchable.
- OBSERVED: dxf-export-harness.js passes and has no assertion on %% escaping, zoom, zone boundary or long strings.

## feat/section-grid at 0b3bad98 (OBSERVED, 2026-10-06; re-verify before citing)
OBSERVED real Chrome (desktop 1200, phone 390; US and SI via es locale; default and offset/negative sections): mi and wi grids render, 4-8 round marks, unit on largest mark for mi (ft/m follow the selects), negative elevations and stations starting at 1000 fine; no mark collides with the n labels, but gridlines run through them (and 0.04 strikes the section line, as on master).
OBSERVED: phone mi shrinks to 390 wide so marks render ~7px high (wi ~11px). Master mi overflowed at 600. Plot is ~12-16% smaller than master in mi.
OBSERVED: wi has no unit selects (Cw only), so bare numbers are honest. No dark mode on these pages (prefers-color-scheme only styles lpn cards).
Lesson: php -S needs a docroot with an engcalcs/ symlink (pages use /engcalcs/ asset paths); sticky header and consent bar cover element screenshots.
SPECULATION: print rendering not checked.

## 2026-10-06 feat/asset-type, link half (tree 4c26066b)

OBSERVED (real Chrome on a scratch copy with a test hook, this tree; re-verify before citing):
- Change-type harness passes with all its mutations. Net1 and Net3 (geographic): every key that vanished from a pipe, pump or valve (and from every scenario override, incl. custom property, GPV curve, library pipe type, fittings list, valve setting override) appeared in the box; Cancel left the document identical; undo identical (only the id counters X/M differ after the FIRST undo in a session, node version too).
- EPANET source: rules.c newpremise/newaction never check the PIPE/PUMP/VALVE word (true; but newaction turns a numeric setting on a pipe into open/closed and refuses one on a GPV). A curveless pump and a TCV solve in both engines, heads agree to 1e-4. Export writes a curveless pump as a 0.01 ft, 40 in pipe and it re-imports as a pipe.
- MISSED (medium): pump -> pipe or valve gives the New assets diameter (4 in on Net1) in place of the pump's stored 18, plus roughness and k from defaults; only Length (pipe) or type and setting (valve) are listed under "new". Node 10 head fell 22 m, 18 m/s in a 4 in pipe.
- MISSED (low): Recalculate off, pump -> pipe shows velocity 0.00 and head loss 204 ft / gradient 2043% invented from stale numbers.
- Pipe with scenario type override -> valve: that scenario's diameter silently reverts to Base's.
Method note: scratch copy served by php -S, injected EngCalcs.__t; playwright from ~/.npm/_npx; lock via flock.

## 2026-10-07 Perry: re-check of feat/bentley-interop @ 6f191a40
OBSERVED (real Chromium, Net1 and Net3 lat/lon; re-verify before citing):
- My three defects FIXED: Clear override on Friction method clears method, default roughness and roughness label decimals together, one undo restores all three; the H-W note reads "Base: 100" (no unit). Typed Bef./Aft./Separator text keeps the whole string and marks live, notes quote Base's real text (Bef.: Q=). Latitude 122, -95, 90.5, "abc" refused (silent revert, no dialog); longitude 190 refused; centre moved off the network shows "Your network is intact." with Zoom to fit.
- Tom's notes: 205 of 244 Settings-table rows matched their box section and sub-heading by label, 0 genuine mismatches (4 were same-name label collisions); an override typed in the box shows in the table within 400 ms with Show scenarios off, with the amber wash.
- Change type seam: junction 12 with a Peak demand override of 333 to Tank lists "12: Base demand 333 gpm, in scenario Peak", override count 1 to 0, undo restores 1 and the 333.
NOT CHECKED: how any of it looks beyond reading screenshots.

## feat/user-guide at 3efca049 (OBSERVED, 2026-10-07; re-verify before citing)

OBSERVED real Chromium (php -S on the worktree, 1400x900, 390x844 touch, ar, de): branch's own harness passes all; with a planted "guide row also clicks the target" mutation it fails 10 checks (not decoration). lpn_notes_6_def swap: own script, 27/27 files cells exactly exchanged, skeleton and every other line unchanged. All five top menus open by click and by keyboard, rows run, Esc closes (Edit keyboard Enter result identical to master). Guide rows never ran a command (undo 0->0).
OBSERVED: "Also in" correct on all 26 toolbar rows (read against the live menus). "?" ignored in Find box, table cell editor, Properties-type inputs; opens at hovered/focused toolbar and menu rows (keyboard-focused Edit row, hovered File row).
OBSERVED DEFECT (low-medium): guide stays open across a project switch with the transport rows dimmed ("off") until it is reopened; render happens only at open or strip repaint.
OBSERVED: de and ar show "User guide" and "Also in" in English (new keys; old translated "Tables and Hotkeys" gone); lpn_help_hotkeys orphaned in 26 files.
OBSERVED: the toolbar spec "a disabled one says why it is off" fails identically on master.
NOT CHECKED: a real lpn_dialog modal with "?" (guide listener is capture on window, so it would open under/over a modal); how it looks.
Method note: Playwright keyboard.press('Shift+/') sends '/', not '?'; use press('?').
## 2026-10-06 -- feat/dxf (05d5a7ad) and feat/section-grid (89905957)

Neither branch is my work. My test scripts and exported files are in the scratchpad (dxf/, sg-probe*.js, mut/).

### feat/dxf
- OBSERVED: both harnesses pass (the stub harness and the browser one, 46/46), and ezdxf reports 0 errors and 0 fixes. I re-exported Net1, Net3 lat/lon, Net1 with a customer, three scenarios, and Net1 in ru/zh/fr/ar/de/tr/my in real Chromium. All 12 files pass recover+audit, and every one contains only LWPOLYLINE/INSERT/ATTRIB/SEQEND entities, a read-me layer with 62=7 and 290=0, and STYLE group 3 = txt.
- OBSERVED: I mutated the stub harness on a scratch copy (read-me colour, plot flag, the visible tag, the attribute height). Each mutation turns it red.
- OBSERVED DEFECT: in ar, fa, he, km, sw, am, `lpn_field_id` is translated, so no tag equals 'ID' and every attribute in the file is invisible. The Arabic export has 0 visible model attributes.
- OBSERVED DEFECT: a scenario named in Cyrillic ("Пожар") is written on the -BASE layers. "Débit max" becomes D_BIT_MAX.
- OBSERVED DEFECT: values the user typed lose their exact characters. In Net3, 220.0 becomes 220, .1 becomes 0.1, 129.0 becomes 129, and 4530. becomes 4530. The export reads the numbers and skips EngCalcs.lpnNumText.
- CITED (code read only, not run): a junction's BASE_DEMAND comes from baseDemandTotal(), so a junction with several demand categories is written as their sum.
- OBSERVED: on Net3 lat/lon, the read-me and the blocks are 1 m high in a drawing 8.5 km wide.
- CITED: Autodesk DXF Reference. STYLE group 3 is the primary font file name; LAYER 62 is the colour number and 290 is the plotting flag.
- UNVERIFIABLE: whether AutoCAD still shows Arial when an attribute is edited.

### feat/section-grid
- OBSERVED: both harnesses pass (53/53 and 56 checks). The paste code is identical to what master already carries (e625b6a8). The branch conflicts with master in dev/browser-pass/points-data-roundtrip.js only.
- OBSERVED DEFECT: on mi, pasting more points than the table holds gives the new rows n = 1. Bank flags stay with their row number, not their point. Adding two dry points past the right bank changed the left overbank flow from 3.92 to 0.00 and the main channel from 28.96 to 36.74.
- OBSERVED DEFECT: "1,000.00" from a spreadsheet becomes station 1 and elevation 000.00. A decimal comma "10,5" becomes 10. No warning is shown in either case.
- OBSERVED: the new heading key exists in English only, so the es/fr/ar pages now show English "Points data".
- SPECULATION: before this change, mi's Copy carried n, the bank flags, the water surface and the slope. Removing that takes away the only way to move a whole section, because row inputs are not in the share URL.

## feat/user-guide at 9f844e56 (OBSERVED, 2026-10-06; re-verify before citing)

OBSERVED (real headless Chromium, desktop 1400x900, phone 390x844 touch, ar RTL, es; scripts in scratchpad/perry-guide/):
- Both branch harnesses pass (rail 40-odd checks, user-guide all). Mutation "F1/? go to Boxes not the entry" fails 6 rail checks, so not decoration. Mutation "rail choice not saved" is NOT caught (closing the box saves it anyway).
- MISSED (high): 14 of 17 boxes get the Guide "?", and every one of those 14 entries is a heading with no text. Only the 3 tipped boxes (no Guide "?") have words. The Guide box's own "?" opens its own empty entry.
- DEFECT: Fire flow and Demand scaling entries show literal "\n\n" (en 8 and 4, ar/es 4 and 4). Seen on phone screenshot.
- DEFECT: deep link on fresh load to #guide/box-<id> opens the guide at the top (Toolbar); #guide/tables on load works.
- DEFECT: "?" on Settings then Esc closes Settings, leaves the Guide (on top). F1 from a Settings field then Esc closes neither. Focus never moves into the Guide on ?/F1; on Esc it falls to body.
- DEFECT low: ar search "المحددة" (no shadda) misses the row with "المحدَّدة". Snippets join table cells with no space ("PageUpSwitch").
- Guide does not document Ctrl+K, F1, "/" ("Ctrl+K" search: nothing matched).
- CONFIRMED: rail 240 px / 34 collapsed / persists; RTL rail at right, chevron mirrored; phone closed "Contents" disclosure; no sideways scroll at 390 en and ar; Ctrl+K mid table-cell edit commits the typed 777 exactly as clicking away (undo 1); F1 outside a box is not intercepted.
- Two "?" kinds: blue thin tip ? (Fire flow) vs black bold Guide ? (Settings). Different colour/weight, same glyph, different behaviour.
- RTL: box corner (dock buttons, ?, X) not mirrored, pre-existing; new ? sits beside X at the right.
NOT CHECKED: whether a real Chrome/Edge/Firefox on Windows lets the page take F1; check_all; looks beyond two screenshots.

## feat/user-guide re-check at 0053b8df (OBSERVED, 2026-10-06; re-verify before citing)
OBSERVED real Chromium (Net3 desktop, 390 phone en/ar, ar, es): six harnesses pass (rail, user-guide, dock, tip-door, analyze-tip-fold, panel-touch).
- FIXED: all 17 entries have text; no literal \n; Fire flow 6 paragraphs, Demand scaling text reachable through the one Guide "?" (corner now dock,dock,GUIDE?; field tips stay); first-load #guide/box-lpn_settings_box lands on Settings; ar unpointed search finds pointed; snippets spaced; Ctrl+K/F1/"/" documented in "Using the guide"; phone width 390.
- NEW DEFECT (medium): open Settings, CLICK its "?" with the mouse, press Esc without moving the mouse: Guide AND Settings both close. Guide's Esc handler returns focus to the "?" and doesn't stop the event; the page Escape handler then sees focus+pointer in Settings. Harness misses it because it focuses the "?" by script with the pointer elsewhere. F1-from-field then Esc: correct (Guide only, focus back to field).
- Text review: inaccurate Status (says every time step; only changes), Alternatives (4 categories, of 9; "read-only" false), Energy ("entered in the box": box has no inputs), Library (controls/rules not referenced; Fittings missing), Properties (node or link only; results only "with Calculate"). Minor: Settings (one browser row), Contour (results only), Guide entry fragment.

# Perry journal, feat/screenshot @ 8a48a1d7, 2026-10-06
OBSERVED: both bundled harnesses pass (43/43, 48/48) yet the Rectangle/Freehand menu is clipped by the box (overflow hidden): harness checks display, not reachability.
OBSERVED: raised boxes (z 1201-1204) sit above the markup view (z 1200); Properties/Snip box cover the picture and swallow strokes.
OBSERVED: branch merge dd721cb3 emptied dev/agents/pre-reviewer/journal.md (3892 lines -> 0).
OBSERVED: eraser (key, button, mouse, CDP touch drag) removes one whole stroke; crossing click removes topmost only; undo/redo across pen/eraser exact.
OBSERVED: S/E/typing guard holds in Find, Settings, Tables, Notes, Properties inputs.
OBSERVED: unrendered keys: lpn_snip_button, lpn_snip_pen, lpn_snip_rectangle, lpn_snip_freehand, lpn_screenshot_scale (lpn_tool_undo IS used by the toolbar).
Probes: scratchpad probe*.js.

# Perry journal, feat/table-export @15e91ca0, 2026-10-06
OBSERVED: openpyxl 3.1.5 and odfpy load every XLSX/ODS exported from Net1 and Net3 (All x All, 2 scenarios): freeze B2, wrap, widths, numbers numeric with 0.00 formats, XML well-formed, sheet names <=31 and unique.
OBSERVED: CSV zip entry names carry scenario name raw: "Junctions-SSSSS/Peak: demand [x]? ...csv" -> unzip makes a folder; ':' '?' invalid on Windows.
OBSERVED: All scenarios: only the solved scenario has result columns; others blank (Head, Pressure, Demand).
OBSERVED: sheet names truncated at 31 drop the scenario part; trailing space left on a name.
OBSERVED: ID and Is active? stored as text in XLSX (green triangle in Excel; cannot confirm here).
UNVERIFIABLE: real Excel/LibreOffice open, ODS frozen pane, header row height.
Builder harnesses pass bare (table-export-harness all ok; dialog browser 39/39).

# Perry journal: feat/visit-dedupe pre-review, 2026-10-06 (head 82261d32)

Not my work; reviewed only.

- OBSERVED: dev/calc-spike/visit-dedupe-harness.js 39/39 pass; daily_report_selftest PASS; usage_report_selftest OK.
- OBSERVED: mutations in a scratch copy bite: ec_seen expiry back to 0 (2 fail), no 'day' row (3 fail), signal writer not diverting (1 fail). Harness has no formmail/contact case (read-only check: code diverts correctly).
- OBSERVED: under php -S with no env var, a request header or query named EC_TEST_LOG_DIR does not move the log dir (getenv false). Production SAPI is never cli-server.
- OBSERVED: all seven write sites (lang, human-view, calc, title, signal, contact, tester) checked; every main writer diverts to ecLogTester. consent.php writes no log. Offline queue and SW replay send credentials, so a replay is judged by the cookie at replay time.
- OBSERVED (defect): one consenting browser, 5 visits to Manning-Pipe-Flow with prior input -> 1 shop row, 4 repeat rows. lang-log-stats.sh REPEAT USE divides repeat rows (per page load) by said-yes shop rows (now once a year) -> ">100%". On master the session cookie gave 5 shop rows -> 80%.
- OBSERVED: spock.php still says PEOPLE "deduplicated per person per page"; lang-log-stats.sh column headers still say "people" while its legend now says one row is one browser; email says "browsers (said yes)".
- OBSERVED: "Consent share of reach rows" will fall as returning consenting browsers stop writing reach rows; its warning text now misleads.
- OBSERVED: daily_report tester "rows held out" sums both bucket tokens and all row kinds.
- SPECULATION: hosts without a redirect (hawsedc.com, www., librewaternet.org) each need their own mark, so one browser on two hosts on one day is two 'day' rows if they share a log dir.
- Judgement: the date in ec_nolog is not personal data (same for everyone that day, never logged with an identifier). But storage-rulings.md's reason "the stamp renews the year" is not what makes it necessary: a sliding expiry needs no date. The date exists for the side count.
- OBSERVED: check_all.sh in the worktree exit 0, all blocking checks pass; worktree left clean. Scratch servers stopped.
- Verdict: no PASS. One real defect (REPEAT USE), wording and doc defects, two things Tom must decide.

# Perry journal: feat/web-mercator (head 850558e1), 2026-10-06

Did not write any of this branch. Worktree /home/haws/webdev/worktrees/feat-web-mercator/engcalcs; untouched.

## The ask
CITED (caller relays Tom, verbatim): "Make 3857 real. They aren't the same thing, and some pedantic
people will notice if 3857 is missing or doesn't work. I grant that the rest will be confused. Maybe
we can suggest 4326..."

## Old-file risk (the biggest one named in the brief)
OBSERVED: no version of the page ever wrote project.crs = 'EPSG:3857'. 21c9b501 (first project.crs
writer, 2026-09-13 04:44) offered UTM only; from ce626311 (same day) on, assignProjectCrs() refused
3857, the New box mapped it to lat/lon, crsBoxOk() folded it, Convert as mapped it to 'geo'. No
.lwn/.json in the tree states EPSG:3857. So only a hand-edited file could hold degrees under 3857.
OBSERVED: such a hand-made file opens silently as metres (no notice). Acceptable given the above.

## Measured in real Chromium (scratchpad wm-probe1..5.js)
OBSERVED: File > New, geographic radio, chooser lists "WGS 84 (EPSG:4326) (suggested)" first and
3857 second; 3857 pick stores crs EPSG:3857, status strip names it, map coords unit "m".
OBSERVED: Go to 59.91 10.75 on a 3857 project lands on mx/my of that point.
OBSERVED: two junctions + pipe drawn by mouse at 59.91 N: Auto length 154.843 m = Vincenty 154.843
(plane 308.07). New-node DEM door receives the right lon/lat.
OBSERVED: Oslo network as lat/lon vs as 3857 at Zoom to fit: same pixel distances, same symbol and
label sizes, same scale bar (100 m bar = 99.90 m ground; 200 m bar = 200.14 m).
OBSERVED: Convert as 3857 -> UTM 32N -> 3857: 1.8e-9 m and 3.3e-9 m vs proj4/formula.
OBSERVED: place-name search with an extent on a 3857 project at 60 N zooms 2x too close (shows
59.855..59.965 of a 59.81..60.01 box); lat/lon project shows the whole box. projectedFitScale()
treats plane metres as ground metres. Low cost: a zoom, not a number.
OBSERVED (node stub): customer offset at 60 N reads 10.025 m for 20 Mercator m (ellipsoidal truth
E-W 10.025); ft project correct. Code comment calls 3857 conformal; on the ellipsoid it is not
(N-S vs E-W 0.17% at 60 N). Negligible.
OBSERVED: mutation: removing the ground-length branch, the scale branch, or the predicate each fails
web-mercator-harness.js. Scale bar and customer offsets have no harness of their own.
OBSERVED: stale comments at js/looped-network.js ~3737 and ~3747 still say 3857 is a geographic
answer.

## Not checked
How the "(suggested)" mark and the longer tip LOOK; the builder's "stale-zero-length side finding"
(I did not have its text); Find and replace From DEM driven end to end (same predicate and lon/lat
path as the new-node door, which I did drive).

## check_all on 850558e1
OBSERVED: exit 1, the only blocking failure is payload freshness (27 of 27 stale), the orchestrator's
regeneration job per CLAUDE.md. Everything else passes. The worktree is still clean after the run.

# Perry journal: feat/bentley-interop round three (head bae0ea6a), 2026-10-06

Method: A/B in real Chromium. I exported 32253c06 (before round three) and bae0ea6a into scratch trees
and ran identical scripts against both. Scripts: scratchpad/speed.js, fr.js, refill.js, audit.js, owner.js, prof.js.

- OBSERVED: the five branch harnesses all pass when run bare (speed, owner, labels, settings-table, settings-box-held).
- OBSERVED: mutation test. Putting back the per-element afterPropertyEdit in paneClearOverrides makes the speed
  harness fail (1680 ms against a 1000 ms limit, under check_all load). The harness bites, but only by a modest margin.
- OBSERVED: clearing a single roughness cell on Net3 was never slow: about 35-55 ms on old and new, under both
  Hazen-Williams and Darcy-Weisbach ("Roughness, e (ft)").
- OBSERVED: clearing the whole column with Show scenarios off took 820 ms on old Net3 under Hazen-Williams and
  1,172 ms under Darcy-Weisbach. The new code takes 70-100 ms. Darcy-Weisbach behaves no differently.
- OBSERVED: the same clear on a 25x25 grid (1,201 pipes, link labels on) took 144 s on old and 2.5-2.8 s on new.
  The profile puts about 1.5 s of that in buildLinkSegIndex, which layoutLinkLabel rebuilds once for every pipe
  label in the batch, so the cost still grows with the square of the pipe count.
- OBSERVED: map labels came out byte-identical between old and new (text, position) after a column clear, an undo,
  a Find and replace, and a Multiple properties edit. In each case a single undo restored the state.
- OBSERVED: Find and replace on 117 pipes went from 402 ms to 365 ms. Multiple properties went from 394 ms to 51 ms.
- OBSERVED: Fill down on 1,201 pipes in a scenario got slower, about 110-136 ms to 300-370 ms synchronous and about
  +450 ms in total. Q12 marks every cell. Opening a table and typing one value are unchanged.
- OBSERVED: the audit still misses one row. Net3 lat/lon colours nodes by Pressure, and the Settings box shows four
  "Color band boundaries" boxes for it, but the Settings table has no row for them, because unstated colorBreaks of
  the coloured field are never added. Everything else the box tags either has a row or has no control.
- OBSERVED: the comment above LPN_SETTAB_PART_ORDER says it follows "the box's own column order", but the box
  columns read Bef., Aft., Use units, Decimals, Show, Drop, while the table reads Decimals, Text before, Text after,
  Use units. Cosmetic.
- OBSERVED: delete_lang_key.php leaves english_string_hashes.json "count" stale. Nothing reads that field
  (detect_english_drift writes it on --update), so the defect is real but has no consequence.
- SPECULATION: Tom's CPU fan was the column clear, not the single cell, and most likely with Show scenarios on.
- OBSERVED: check_all on bae0ea6a fails only "payload freshness", which is expected because the orchestrator
  regenerates the payloads. Every harness passes. The worktree is still clean.
## feat/survey-code (Task 771) at b530f536 (OBSERVED, 2026-10-06; re-verify before citing)
CITED (read): Carlson Special Codes 2021 PDF: JPN 3.28, CLO 3.13 (a Carlson code, so the doc's "Civil 3D, unverified" attribution of CLO is wrong), +0/-0 PointCAD, group-number same-code joining. PennDOT WL/WV/FH/WM confirmed. Civil 3D CPN: search summary only (single separate segment, example `EP1 B CPN101`).
OBSERVED real Chromium (xy-us, geo-us, xy-si, geo-si, phone 390): one undo clears the import; unticked saved file identical to master (xy and geo); georef vertices keep the file's doubles; messy file (blank/mixed case/trailing spaces/WL10 vs WL1/forward JPN/self-cross) read as expected; bad rows carry line numbers.
OBSERVED defects: (1) a ring coded WL3 ... CLO with no second node draws NO pipe, and its other points are counted as "vertices"; same for a ring fed by a JPN tee. (2) two nodes at the same spot give a 0-length pipe, unreported. (3) PRE-EXISTING on master: New SI project, import throws in label refresh (no default pipe diameter), report dialog never appears; this branch inherits it with pipes.
Not done: harness mutation test (would need to edit the worktree), appearance of the table.
## feat/geojson at 46e034bd (OBSERVED, 2026-10-06; re-verify before citing)
OBSERVED GDAL 3.12 (pyogrio in a venv, no sudo): exported Net3 world loads, EPSG:4326, 216 features, mixed Point/LineString in one layer (QGIS offers per-geometry sublayers); `units` becomes a JSON field. Raw tokens (1e-3, 1.47E2, +5, 012) survive as legal JSON. Real State Plane (EPSG:2227, with and without a live origin) round-trips to 1e-8 m through the page.
OBSERVED DEFECTS: (1) projected export before the CRS table is loaded (basemap off) or for a CRS outside the 5,240 gets the "not valid latitudes" refusal naming an easting; the `crs` message is unreachable and not in lang. (2) Gusnet reads demand_pattern/head_pattern/speed_pattern as multiplier STRINGS and pump_curve/vol_curve as point lists; we write names. A pattern named 3 reads as a constant x3 in Gusnet, silently; pump_curve 1 errors. (3) Gusnet REQUIRES tank min_vol; we omit it. (4) D-W roughness in ft vs Gusnet 1e-3 ft; gradient in percent vs m/1000m. (5) result values carry float noise (56.999999999999744).
OBSERVED harness gaps by mutation on a scratch copy: a scenario switching an element off, a scenario-moved node, and the document origin are all unasserted (mutants passed). Swap lon/lat, drop vertices, results-without-solve, tank diameter unit are caught. I verified scenario and origin by hand: correct.
Lesson: the harness's projected case used a stub transform; run the real one.
## feat/bentley-interop at e6b7f7d0, type overrides in a scenario (OBSERVED, 2026-10-07; re-verify before citing)
OBSERVED headless probes on Net1 (both scenarios, built-in solver, Base byte-compared through serializeProject): rename, deactivate-in-B, undo across switch, Change type twice and back, Base type changed later, child scenario, compare swap, pane swap, delete scenario while showing it, autosave with a typed tank depth: all leave Base identical. Keyboard in real Chromium: Esc = Cancel (no change), Enter = Create overrides, Tab twice + Enter = Cancel.
OBSERVED DEFECT: Properties "Valve type" edit on a B-only valve (pipe made valve in B) writes l._setting directly and deletes B's setting override; _setting has an overridable name so it is not written back, and lay-back restores Base's (absent) value: B's valve ends with setting undefined. Base unharmed. Probe scratch only; not a repo file.
OBSERVED: first dock of Alternatives still lands at 45% (864 px at 1920) by design; grip then widens to ~1300 and stops at the map's 320 px.
Not done: Properties by real clicks for the valve case, appearance of anything, Find and replace, criticality/fire-flow runs while in B.
## feat/table-export, freeze + File > Export to at 3c0c093e (OBSERVED, 2026-10-07; re-verify before citing)
CITED: XlsxWriter worksheet.py _write_panes (same pane/3-selection shape as ours); openpyxl 3.1.5 own output (same minimal workbookView, sheetView/pane); ECMA XSD t-yuki/ooxml-xsd sml-sheet.xsd, sml-workbook.xsd (CT_Worksheet, CT_Workbook sequence); Tom's LibreOffice-saved gnu/sdnet.ods settings.xml.
OBSERVED: generated XLSX children are in CT_Worksheet/CT_Workbook order; openpyxl reads freeze B2/A2 on every sheet; zip testzip clean; odfpy loads ODS; ODS freeze items match sdnet.ods names and value semantics. Builder's three harnesses pass; mutation (delete bookViews) makes exactly one check fail, restored. No Excel/LibreOffice here: the freeze has still never been seen working in a real program.
DOUBTS: right-click "Export table as CSV/ODS" remains (no XLSX, no libraries); empty project + All exports nothing and says nothing.

## feat/dxf round at d578b129 (OBSERVED, 2026-10-07; re-verify before citing)
OBSERVED: dxf-export-harness and dxf-export-browser-harness (93/93, en/ar/zh/ru incl.) pass bare; ID tag still visible in ar/zh. Chunks <=250, never split inside \P or \U+XXXX (parts are atomic, ASCII/CP1252 only; no multibyte hazard). ezdxf audit 0 errors on a ru/zh/ar/600+ char read-me.
CITED: Autodesk MTEXT reference via search summary: 250-char chunks in group 3, last in group 1; escapes \\ \{ \} are real, so the / ( ) substitution is unnecessary.
OBSERVED defects: backslash/brace substitution alters user's characters; read-me total cap 2049 with non-Latin escapes at 6 chars each cuts later notes (categories note) silently. Multi-category BASE_DEMAND untested in harness (no grep hit).

## feat/workspace at be1d23ea (OBSERVED, 2026-10-07; re-verify before citing)
OBSERVED real Chromium 1400x900, net3 example, hand-edited workspace files then import+reload: no page error for wrong-shaped values (arrays, strings, nulls, huge/negative sizes, __proto__) across every box key; the box code falls back to defaults. Out-of-range positions are clamped but leave only a 28px sliver on screen (Settings at bottom right, Find at left edge). Key list: grep of every localStorage write in js/ matches LPN_WORKSPACE_KEYS + EXCLUDED; no sessionStorage; workspace_keys_check passes. Lang keys exist in en only (payload regen expected). File-project dirty path is guarded by the existing beforeunload prompt, not by the import.
Not done: harness mutation test; how boxes LOOK on a different-size real screen; unit cookie behaviour on other pages.
Lesson: do not wrap a harness that takes its own flock in an outer flock; it deadlocks against itself.

## 2026-10-07 feat/message-dismiss (Hide a standing message; Zoom Window row and W)
- OBSERVED: harness message-dismiss-browser-harness.js 30/30 passes; adding 'no-fixed-head' to the hideable set makes it fail (1 FAIL), so it holds the line.
- OBSERVED: the x is 18x15 px on desktop and at 390/320 wide; a real click at its centre works; no sideways scroll; Something-wrong button untouched.
- OBSERVED: hidden set is keyed on text only and survives the problem going away and returning (undo x2 then redo x2 left it hidden, chip shown). Chip is always "1 hidden" (only one message exists at a time, so it never miscounts).
- OBSERVED: W keys on e.key only; a keydown with key 'ц' code 'KeyW' does nothing. Latin w/W, toolbar-button focus, Settings box open: works; open menu: ignored; Escape-closed menu: works.
- OBSERVED: menu rows have no active state anywhere in this menu (menu closes on click), so Zoom Window row shows none; toolbar button does show pressed.
- LESSON: Session.closeMenu() only hides the popup with CSS, leaving openMenuAnchor set; use Escape in probes.
# Perry, feat/user-guide pre-review, 2026-10-08 (head 00862427)
OBSERVED: user-guide-find-harness ALL PASS. Net3 worked queries reproduce in en, de, zh, tr, ar, fr, es.
OBSERVED: the 7th worked query (Junction.Connectivity ...) FAILS on every non-English page tried ("Not a property of X: Connectivity"). English property words are NOT universally accepted: Connectivity, Source share, C, Minor loss, k, Average source share fail on es and de. Chapter says English words accepted in every language.
OBSERVED: precedence AND over OR, parentheses, case-insensitive, NOT unsupported, units suffix rejected, quotes both kinds: all as chapter says.
OBSERVED: "Pipe.Velocity highest" (no n) is an error; "n highest" lists 10.
OBSERVED: choice fix does not break Tank mixing model or Pipe.Closed typed Open/open/Closed/closed; unknown word matches nothing.
OBSERVED: phone 390 and desktop: no sideways page scroll, tables fit, rtl ar fine.
OBSERVED: no change in 0dc0bb62..00862427 touches the report names (item 7); guide entries read EPANET run report / Status report while Reports menu rows read Run (EPANET) / Status (EPANET).
OBSERVED: register: "asks four questions", "of its own" in new Find strings.
NOT RUN: mutation test of choice fix; Ctrl+K inside a table cell mid-edit.

## 2026-10-08 feat/workspace d14aa77c (Perry)
OBSERVED: dock-default (19/19), dock-memory (17/17), workspace-browser (43/43) pass bare.
OBSERVED: first visit, defaults opted in, 1280x720 and 1366x768: 6+8 tabs, fit (bottom 714 of 720); labels truncated with an ellipsis ("Set…", "Prop…", "Libr…"); consent banner covers the lower tabs until answered; examples wall not obstructed. Short window 560: tabs shrink, no overflow.
OBSERVED: one change then 3 reloads: 6+7 stable. Start fresh clears lpn_dockbox, defaults return. Old-format workspace (no lpn_dockbox, no dockOrd) imports, no defaults layered on, stable on reload.
OBSERVED: Properties flyout text matches the string.
SPECULATION: defaults gate looks only at box records + lpn_dockbox, not lpn_index; a returning visitor with projects but no box record gets 14 tabs once. navigator.webdriver true under --remote-debugging/automation Chrome.

## 2026-10-08 feat/visit-dedupe 22e3c4ca (Perry)
OBSERVED real Chromium (own probes, temp log dir): first visit with no answer leaves an empty cookie jar. Allow all via banner: ec_code (16 hex, 400.0 d, Lax, not HttpOnly) appears before any page load; the next page's reach row carries it just before "visitor". Both new harnesses pass bare (32/32, 67 checks); start-fresh harness 14/14 and deletes ec_code. Selftests (log_format, usage_report, daily_report, memory, log_bucket) and lang_syntax pass. lang-log-stats.sh on a coded fixture: browsers column, no sum.
OBSERVED the builder's service-worker flag is real and understated: a fresh SW install fetches all ~22 pages WITH cookies. First visit, no answer: 23 page-load rows. Returning visitor with ec_language cookie: said-yes gets 1 cookie row + 21 coded 'view' rows (uses, not browsers); said-no gets 23 page-load rows. A yes-first context with no language cookie got 1 row. Pre-existing (sw.php and the logging branch are untouched by this branch) but it inflates "uses" and "page loads" on every deploy-triggered SW update.
OBSERVED non-English banners (Spanish checked) still say "cookie de un solo dígito ... ya contamos esta página" and their yes now makes the random code; privacy.php is English only. Not an honest ask for the code. consent_current_granted still says "We limit logging for this browser profile."
OBSERVED librewaternet.org/features.html:177 says "no visitor identifier"; false for a yes-sayer once deployed.
CITED WebKit ITP 2.1: cookies written by document.cookie are capped at 7 days; the page rewrites ec_code by script on every DOMContentLoaded, so in Safari the "400 days" is probably 7. Not testable here (no WebKit).
NOT RUN: mutation test of the harnesses (would require editing the worktree); full check_all; the Safari point; appearance of spock with coded rows (its selftest drives the real page).
## 2026-10-08 feat/hover-label f8393134 (Perry)
OBSERVED: dev/lpn-spike/hover-card-browser-harness.js 26/26. Mutation (card composed from the user's own ticks instead of all-ticked) fails 5 checks, so the harness has teeth.
OBSERVED (label bench, headless, scratch archives of master a871d194 and HEAD): scenes for Net1, Net2, Net3, Novato zoom+seq identical byte for byte, with default fields AND with every node and link field ticked (the all-ticked run differs from the default run, so the compare is not vacuous). Placements unchanged.
OBSERVED: single-label refresh vs full pass, every field on, Net1/Net3: master differs on 13/24 and 119/216 elements (no Initial status, Cb, Cw, and the show order wrong: diameter before length); branch 0 differences. The builder said "three fields"; it is also the order.
OBSERVED real Chromium: card appears in Select mode only. Delete, Pipe, Vertices, Junction... modes: no card and no highlight (the pre-existing highlight is Select-only). Net3/Novato all fields on: sweep of 240 moves, frames p95 17.5 ms, no long tasks; 10 rests per net, no long tasks. Card never covers the pointer, never clipped (Net1, Net3, Novato). Card text via text nodes, a desc of <img onerror> stays inert. Dark scheme: card is the suite's black tip regardless. ar page: rtl, left aligned, "Init. مفتوح". de, zh words localized. Touch (hasTouch, 390 px): ecCanHover false, tap shows no card. Customer card OK. Setting survives reload; key removed returns the card.
OBSERVED defects: (1) card fires 500 ms after ENTERING a target, not after the pointer stops: moving steadily along a pipe, it appears mid-move and stays pinned where it appeared while the pointer goes on (110 px away after a sweep). (2) Esc and Ctrl+Z leave it up. (3) lines are the map's own abbreviations (Qb=, Hl=, a bare "0%"), no field names; with prefixes cleared the card is bare numbers. (4) setting row shows on a phone where it does nothing.
NOT CHECKED: Tom's eye on the look; recalc-off stale snapshot; scenarios.

## 2026-10-08 feat/workspace fb8eea71, in-place import (Perry)
OBSERVED real Chromium 1400x900 and 390x844: builder harnesses pass bare (inplace 19/19, browser 43/43). My own comparison (UI-arranged file, import into a browser with a different UI-arranged layout, then a real reload, every box's position/size/dock/z/state): no reload happened (window marker kept), no page errors, no duplicate dock tabs, focus on body, one Ctrl+Z undoes the pre-import edit, results kept (pressure in the pane and on map labels), docks and pinned/auto-hide state, pane sizes, right pane all equal a reload. Phone 390: zero differences from a reload, no sideways scroll. Old-style file (no dock fields) and empty file: equal to reload; flyout showing at import time: closed, equal.
OBSERVED DEFECT: a box the file stores with no position (left/top null) is placed from the map's current width, and the in-place import places it before the old dock margins are cleared. With an old right dock open, Settings landed at left 334 vs 964 on reload, Library 135 vs 691 (t 116 vs 118); with no docks in the old layout the difference vanished. Cause: setboxHomeCorner() reads svg width at placement time (js/looped-network.js, setboxHomeCorner); applyWorkspaceInPlace runs layoutDocks() last.
OBSERVED minor: Contour box 11 px shorter in place (356 vs 367); map margin variable left "0px" instead of unset; z-index values keep climbing (relative order matches reload).
Lesson (mine): the page's dialog stub (window.lpnDialogAnswerer) must be deleted, and a probe dialog I left queued made Ctrl+Z "fail" for three runs. Retract before reporting; control against a generic dialog first.
Not done: mutation test of the harness; contour plot on the map when the contour box is in dst but not the file; Properties box floating position when it stays open.

## 2026-10-08 feat/message-dismiss @ aaedf63e (second pass, x made visible)
- OBSERVED: both branch harnesses (message-dismiss-x 23 checks, message-dismiss-browser 55 checks) pass on this head.
- OBSERVED: own probe, Chromium. x present on "Add a reservoir"; Tab-focus + Enter hides it and moves focus to the history glyph; RELOAD brings every hidden message back (in-memory only); no localStorage/cookie key added (grep of diff + key scan).
- OBSERVED: es and ar at 1400 and 390 px: x 20x20, on screen, not overlapping text or Something wrong, no sideways scroll. aria/title on the x read "Hide this message" in English on es/ar pages (new keys not yet translated, expected).
- OBSERVED (code only): #lpn_status_notes (engine-difference notes, 2 min) has no x and keeps the box open after the diagnostic text is hidden.
- NOT EXERCISED: storage full / storage unreadable / unit unknown paths in a browser (my storage-full probe was pre-empted by a diagnostic); covered only by the generic mechanism and the "No solution" harness case.
- OBSERVED: branch also carries Zoom Window (W key, Map-menu row, corner triangle) unrelated to message hiding.

# Perry journal, feat/user-guide @ 92ce4d1b, 2026-10-08
OBSERVED (real Chromium, php -S via env.startServer, en/es/ar, 1280 and 390 px):
- Ring: dashed #c2185b, solid-ish 1.5 s then fades to gone by ~2.5 s; never covered by the Guide (menus stack above it). Same in es, ar (RTL ring placed correctly), phone.
- After ring fades, Water menu + Scenarios fly-out stay open indefinitely (5.8 s+). Clicking Guide text closes only the fly-out, not Water.
- Clicking Select card while Water menu open from a prior card: Water menu stays open, ring on Select -> stale menu.
- Desktop: the fly-out sits on top of the Basic mode card in the Guide itself (card partly hidden). Phone: menus cover most of the Guide.
- Properties card: note shown in magenta italic above the text; no hint where Properties opens.
- Search "mode": hit shows heading Water, then "Scenarios > [state glyph] Basic mode". Glyph is the menu row's check icon (tofu box in this headless font).
- Dark theme: prefers-color-scheme emulation changed nothing visible (page has no dark chrome here); --ec-point has no dark override. UNVERIFIED.
- Not checked: Esc behaviour was ambiguous (Esc closed the Guide with menus left "block" in my probe).

## 2026-10-08 Task 781 (feat/bentley-interop 07ca4206..2cfebc47) -- Perry
OBSERVED (real Chromium, php -S, this tree): Net1+1 customer, scenario B, junction 22 -> tank. EPANET tables equal a hand-edited Net1.inp (tank at 22) to the printed digit; Base-only save byte-identical to 07ca4206; B save/reopen reopens on B with same heads; B .inp export has new tank + L1..L4, no 22.
OBSERVED defect 1: a control/rule naming the old asset is NOT omitted from B's run (still in B's .inp export); EPANET Error 200, run falls back to built-in solver. Box text lpn_change_type_old_controls says it is omitted: false.
OBSERVED defect 2: after Create new assets, Properties box still shows old junction 22 while map selection is new tank T1.
OBSERVED: customer 100 gpm on 22 vanishes in B with no word; same as Base change-to-tank (pre-existing), box lists only "Base demand 200".
Native engine and undo taken from builder's harness, not re-run by me (headless harness re-run: all ok, incl. 7 mutations).


# Perry journal 2026-10-09: feat/bentley-interop stage 6 Scenario manager (head e2fad9e7)
OBSERVED (decays): driven in real Chromium on Net1, own scripts in scratchpad (p3..p10).
- Works: add/rename/F2/slow-click rename, Child_1/2_of_Horse numbering, Base2/Base3, drag reparent+reorder, cycle refusal, delete-in-use refusal naming users, Demand alt assigned in Scenarios table -> junction edit lands in alt, Base untouched, solve differs; copy own/share; Compare honours unchecked; save/reopen keeps tree, alternatives, compareSet; es shows menu/headings, new strings English.
- Defects: Delete on Base: misleading map message; Base2 Parent column says Base while tip says Base has no parent; scenario override count 0 though holds Dry year demand edit; builder harness has `|| true` assertions (1.1, 3.4, 2.1) and weak 5.5/6.4.
- Could not find the builder's "six self-declared calls" in git log or dev/*.md.

## 2026-10-11 feat/tank-volume @ 42f75c7f (Perry)

- OBSERVED: independent EPANET (js/vendor/epanet-js.js in node, no app code) on Net3 and on an SI (LPS) inp with a cylinder tank and a VOLUME-curve tank: app Usable volume = EN_TANKVOLUME - EN_MINVOLUME at every hour tested, Depth = EN_HEAD - elevation. All agree to display rounding. Note EN_TANKLEVEL is the INITIAL level in EPANET, not the current one; use head minus elevation.
- OBSERVED: Find (Tank scope) offers Depth and Usable volume, matches at the time shown, re-evaluates when time moves; Replace list correctly omits them.
- OBSERVED: "ft H2O" on Depth is the same suffix the existing Elevation / Water depth / Lowest / Highest columns carry, so not a leak; tank diameter correctly stays in plain ft.
- OBSERVED: with Recalculate OFF after a run, editing tank Elevation 50 -> 60 leaves Head stale (52.76) and Depth becomes -7.24 (stale head minus new elevation). Edit of Lowest water depth moves Usable volume at once while Head stays stale.
- OBSERVED: Tables pane is not shown at 390 px (display none, pre-existing); could not drive Properties at phone width.
- TRAP: the harness's "Depth = head - elevation" check restates the code; only the EPANET comparison is independent.

## 2026-10-11 Perry: feat/match-property @ 9b4709d4 (Task 782)
OBSERVED (in Chromium, Net1/Net3/Elm, this tree; re-verify before citing):
- Harness 42/42 passes. Pipe/junction/tank match, one-step undo, Recalculate OFF snapshot all correct.
- Inside scenario S1, pipe 10->11: Base untouched, BUT S1 gains 9 overrides ("S1 (9)") though only diameter differed; a later Base roughness edit on pipe 11 did not reach S1.
- Inside scenario S1, junction 10->15 rewrote BASE elevation of 15 (32->147). Elevation is not overridable; same as typing it in a scenario, but silent in a bulk tool.
- Plural: "to the 1 other selected assets?"; "1 properties copied" by code.
- Valve PRV->FCV: setting refused, valveType column has no setter so never copied. OK.
- Demand breakdown junction: demand/pattern silently skipped both directions; notice still counts "7 copied".
- Pump 10 (closed, curve 1) -> pump 335: closed=1 and curve ref copied.
- EPS at 4:00: match resets display to time-0 values; a Tables edit does the same (pre-existing).
- Right-click on node: no selection, no Properties; one-row menu. Document-level capture swallows ALL right-button presses on the canvas in Select mode (code).
SPECULATION: touch long-press yields native menu only (pointerdown button is 0).

# Perry journal: feat/snap c22988d5 (2026-10-11)
OBSERVED: harness 42/42 passes. Split reach for node tools now 14 px (was ~6): ground within reach of a pipe 7-9% -> 14-20% of the network bbox (Elm St, Net1, Net3 at fit zoom).
OBSERVED: dragging junction 31 onto junction 22 (same type) stacks exactly, glyph shown, no notice. Dragging a node onto the far end of its own pipe lands exactly on it (zero-length drawn pipe); own pipes excluded but not neighbour node.
OBSERVED: .inp export after tank snapped on 22 writes identical "50.00 40.00". Scenario drag writes override {x:30,y:10}, Base untouched, undo clears it. Hover cost 0.1 ms/move extra on Net3 world (580 nodes).
OBSERVED: in a scenario a junction pressed 9 px from pipe 10 is placed on the line, no split offer, no notice.
OBSERVED: Spanish notice mixes English template with Spanish names (key untranslated).
NOT CHECKED: touch, satellite glyph look, Recalc OFF (code path untouched), Alt vs OS shortcuts.

## 2026-10-11 Perry, feat/bentley-interop 784ea66f, Scenario manager tree
- OBSERVED: scenario-tree, scenario-manager, default-pattern-shown, scenario-active-topology browser harnesses and change-type-harness all pass on 784ea66f.
- OBSERVED: own probe (scratchpad/p/probe.js): menu on Night == buttons order; Base menu greys Make current/Rename/Delete, only Delete has a tip; Net1 Base vs master identical; child Peak dia 18->8 numbers identical to master Base dia 8; Base unchanged after returning.
- OBSERVED: 27 rows scroll inside tree, Home/End keep selection in view. Title carries two "?" (blue tip beside title, Guide "?" in header).
- NOT CHECKED: real long-press (CDP touch in headless fired 0 contextmenu events), mutation-testing of the new harness.

# Perry journal: feat/shape 8436cef6 (2026-10-11)
OBSERVED: harness 70/70 passes. geojson-export-harness 80/80, dxf-export-harness all pass, lang_syntax and chrome_colour checks clean.
OBSERVED: with no Shapes, Net1 .inp and DXF, and a geographic project's GeoJSON and DXF, are byte-identical to master's. Saved project file differs from master's only by settings.idPrefixes gaining S:"S"; no `shapes` key. Opening a master-saved file on the branch shows no spurious asterisk.
OBSERVED: master (d4271727) opens a file containing doc.shapes with no error and no notice; Shapes are silently absent and lost on its next save.
OBSERVED: master Net1 [LABELS] x changes on the first reload (-2.39947 -> -2.39837, 10.8899 -> 10.8756, 45.695 -> 45.716), stable on later reloads. Builder's side finding CONFIRMED, pre-existing.
OBSERVED: GeoJSON import of a QGIS-style file: 7 shapes, notice "1 features not imported: Nothing (...)", holes counted, multipart counted; plurals "1 Shapes", "1 features", "1 polygon holes" appear. Feature name "Lot A" (space) is dropped, minted S1; names of multipart parts dropped; no mention in the notice.
OBSERVED: 500 six-point polygons: import 1.1 s, reload 0.9 s, 0.4 ms per pointer move, wheel and pan unremarkable.
OBSERVED: Shape drawn on a project with a scenario active edits the one shared Shape (no override, no notice), as claimed.
OBSERVED: multi-select of Shape + junction then Delete = two Undo steps (one per element).
OBSERVED: a Shape under a data label cannot be selected at the label's hit area; grips of a selected one win.
OBSERVED: Select Area (window/lasso) never picks Shapes; no Tables tab; Find unaffected.
OBSERVED: Arabic page: Shape strings are English (untranslated, expected); phone 390 draws by taps, closes by tap on first point.
NOT CHECKED: Recalc OFF at runtime (code path calls only save/rebuild), projected-CRS import, visual appearance (colour, grips, 6% fill), dark theme, touch drag of grips.

# Perry journal: feat/shape 0a1f1359 (2026-10-12), round after Tom's 2026-10-11 pass
OBSERVED (decays): own scripts in real Chromium, new local and geo projects.
- 200 Shapes pasted three ways (LF + header; CRLF + header + trailing CRLF; no header with spaces around cells): all 200 made, one notice, copy-all gives Points text byte-identical to input (trailing zeros, 8 decimals), paste-back reports "200 not changed", one Undo restores. Reload keeps exact text. Project with doc.origin 512000/3456000: exact text, new pastes exact, reload exact.
- Refused cleanly with row named: comma decimal (512345,67 and 33,45), space-separated pairs, WKT, trailing pipe, no ID, duplicate ID in paste, lat out of range, no Points. Scientific notation and leading plus kept as typed.
- Quirks: Closed=1 on a 2-point row is silently left open; a quoted cell is NOT unquoted (shared libPasteCells, pre-existing, no quote handling, a multi-line quoted cell breaks into rows); a line with no tab is split on commas/spaces (pre-existing).
- es/ar: tab, column headings Closed/Points/Shape and the bad-paste sentence use English words inside a translated sentence (new keys untranslated, expected).
- Icon at 5x beside Text and Chain: clearly an open pentagon, distinct from Vertices. Vertices is NOT adjacent to Shape in the toolbar (Text, Shape sit after Customer).
- Builder's harness shape-table-browser-harness not run by me (lock held >280 s).
NOT CHECKED: scenario active at runtime, file with no origin rebased on Open (my Open reused the stored project, origin stayed 0), 1x pixel look of icon, touch.

# Perry journal: fix/run-report f908c408 (2026-10-11)
OBSERVED: builder's run-report-units-harness passes (57 checks). My own old-vs-new comparison (reportUnits stripped vs kept) on a hand-built 10-node .inp with emitters, PRV, FCV, head-curve pump with speed pattern, volume-curve tank, reservoir pattern, pressure/level/clock controls, 5 rules, PDA, chlorine with wall order 0 and 1, 24 h: heads, pressures, demands, flows, velocities, headlosses, levels, qualities, statuses, event timeline identical (3375 values, bad 0) for gpm, gph, mgd, afd, imgd, lpm, mld, cmd, cmh, m3ps, lps, in US and SI sets.
OBSERVED: with D-W or C-M roughness on an ill-posed (hydraulically unbalanced) network, old vs new differ at ~1e-6 and "Balanced after 17 vs 16 trials" appears; not wall-related. Unreproduced on a well-posed network; not checked.
SPECULATION: reportWallKept failing mid-loop leaves some pipes' wall coefficient already rescaled when it switches back to L/s; and the fallback tells the visitor nothing. Not exercised.
NOT CHECKED: browser, rendered Run report dialog.

# Perry journal: feat/tank-ground 5bf543f6 (2026-10-11)
OBSERVED: tank-ground (53), tank-ground-browser, tank-depth-volume-browser, examples-audit (319), inp-roundtrip-net3, inp-passthrough (1921), examples-vs-epanet all pass; scenario_seam_check passes.
OBSERVED: Net1 .inp export after editing a tank's ground is byte-identical to before (ground never reaches the .inp); editing base changes only the [TANKS] row. A blank base follows the ground into the [TANKS] row.
OBSERVED: type change tank(ground 900, base 880, depth 120)->reservoir keeps head 1000; ->tank gives depth 100 on ground 900, head 1000; ->junction keeps ground only.
OBSERVED: with Specific Gravity 1.1 the built-in engine reports the tank pressure x1.1 (23.47 m) and EPANET unscaled (21.34 m); junctions differ the same way (85.4 vs 77.7), so pre-existing between engines, but the idle label (x SG) jumps when an EPANET run starts.
OBSERVED: DXF ELEV for a tank now means ground; GeoJSON "elevation" still means base. Spanish/French base-elevation tip is the old translated text (lacks the "blank = at the ground" sentence); ground tip falls back to English.
NOT CHECKED: look of the new column and rows, v12 file in an old build in a real browser (code: master refuses saved.v > its version at js/looped-network.js:35815), scenario Find-replace of Base elevation.

2026-10-12 feat/convert-search b71bb912. OBSERVED: builder harness 16/16 pass (stubbed Nominatim; one request; prefill; world-map). CITED/read: second-search and cancel paths by code only, not run. SPECULATION: wide-extent hits (state/country) become the site width.

## 2026-10-12 - feat/match-property @ daa13a9c (Copy/Paste properties)

OBSERVED (ran builder's harness in Chromium, 51/51; plus my own scenario script): right-click rows, greyed tip, no dialog, one Undo, selection-only paste, junction->tank only elevation, pump Shut copied, no Match door in Edit menu or lang/PHP/JS, localStorage+cookie unchanged by Copy.
OBSERVED DEFECT: in scenario S1, pasting junction 10 onto 23 wrote ELEVATION into Base (node 23 elev 690 -> 710, no override), notice only "Values changed: 2". Cause: column setter -> setProp() writes Base for non-overridable props (elevation, tank dims, pump speed...). The removed Match build skipped+counted these. Same shape as R-027 (scope leak).
OBSERVED: junction elevation pasted onto tank changed tank elevation 850 -> 710 (a tank is a fixed head: moves its water surface).
CITED (code, not run): paste tip shows "No selected asset can take..." even when nothing is selected at all.
UNVERIFIED: how it looks; touch (no right-click); "The table is good" meaning - ambiguous, no table in the prior Match UI beyond Tables-pane column reuse (kept).

Perry journal, 2026-10-12, feat/graph-bubble 17a7c041. OBSERVED: harness 37/37 passes; delete-asset+undo leaves a bubble chart drawn at wrong scale (hidden when redrawn); zoom out piles all bubbles over the network (screen-pixel offsets); close is not undoable; deleted asset's bubble record stays in doc.bubbles (counts toward 12); master opens a bubbled file and drops the field on resave; .inp byte-identical with/without bubbles; tab switch hides and restores. SPECULATION: touch drag untested.

## 2026-10-12 -- feat/bentley-interop f370eef4 (Perry)
OBSERVED (real Chromium, probes in /tmp/claude-1000/p/): the Scenarios TABLE refuses a pick of "Base": the select offers it, but the
cell parser (scenarioTableCols().parse) accepts only '' or a stored record's name, and Base is no record, so paneCommitCell
reverts the cell silently. smAssign(..,'Base') itself works (headless 14.x calls it directly, which is why the harness is green).
Control: picking a real alternative from the same select commits. Tom's "I can't select Base" is NOT fixed in the table.
OBSERVED: Fig 5 case (child inherits parent's ticked label, clear it) now makes child's own Presentation alt named for it; parent/Base untouched; false overrides persist.
OBSERVED: junction elev (Properties + Tables), tank elev/diameter/min/max, pump speed: override marker, own Physical alt, Base unchanged, pressures change only in scenario, EPANET and built-in; .inp export carries them.
OBSERVED: dblclick on a Scenarios-TABLE name cell does nothing; tree dblclick makes current (no clash with F2/editor dblclick).
OBSERVED: Copy/share: edit in the copy changes the original silently (no note); delete scenario leaves its alt "Not used by any scenario" in tree and file, deletable.
OBSERVED: merge feat/match-property (05bda765) into f370eef4: conflicts in js/looped-network.js (10 hunks), lpn-geojson.js, lpn-inp.js, dev/new-english-keys.md. All code hunks are tank "Base elevation" (bottomElev, Base-owned plain write) vs effective(n,'elev'). Resolved ours; paste then writes bottomElev into BASE from a scenario (Net3 tank 1->2: Base bottomElev 116.5 -> 131.9) while the rest lands in the scenario.
Mistakes of mine worth keeping: clicking map symbols while Properties popup is open hits the popup (made a phantom "alt created on click" finding; discarded). Test seam a.answerPromptWith leaves window.lpnDialogAnswerer set, so later Ask dialogs throw "window[kind] is not a function"; delete it.
SPECULATION: none carried.

# Perry, feat/si-example d3bd3f23, 2026-10-12
OBSERVED: gallery order/titles correct; scale bars within 0.5% of ground on all 4 (farthest-pair measurement, headless Chromium).
OBSERVED: Net2 US and SI open with project.basemap=satellite and request api.mapbox.com tiles with no consent (cookie refused). privacy.php says the other three features "ask you first".
OBSERVED: Net2 US labelSettings (suffix/decimals/show/priority/useUnits/customer) and symbolCap* dropped vs Tom's /tmp/Net2.epp; nodes/links identical.
OBSERVED: translation payloads still carry lpn_ex_net3_world keys (orchestrator regenerates).
OBSERVED: Net3 SI colorBreaks {} -> legend auto-breaks 14.1/28.1/42.2/56.3 m, not round.

2026-10-12, feat/shape a4d9a471. OBSERVED: 7 earlier findings verified fixed on real files in Chromium. OBSERVED: the ArcGIS
default "Id" column outranks a Name column as the source of the Shape ID. OBSERVED: my own harness misreported
"0 shapes" by reading localStorage after a storage-full save. Lesson for this seat: when a count comes from saved storage,
also read the live document and the status bar before calling it a defect.

## 2026-10-13 review of feat/bentley-interop @ 5bcc28f0 (Perry)
- OBSERVED: all listed harnesses pass; undo of Copy scenario/Rename/Delete restores exactly (probe-undo.js, Basic mode, crafted Net1).
- OBSERVED: shipped examples contain no scenarios beyond Base, so misfit-on-arrival cannot hit them.
- OBSERVED: "Its 1 overrides" plural defect in lpn_scenario_delete_goes.
- OBSERVED: harness " | " in M1 output is the harness joining two strings, not a doubled notice; do not re-flag.
- SPECULATION: global localStorage Basic pref means opening a misfit project in one tab turns Basic off for other tabs.

## 2026-10-13 (2nd) -- feat/bentley-interop @ 170052b6 (Perry)
- OBSERVED (real Chromium, real in-page dialog with the native seam removed, probes /tmp/claude-1000/p/h1,h3,h4,h7,h9.js): DEFECT. In any scenario other than Base, a custom property's design edits in the Settings box (key, label, applies) are all lost: the page shows "Not named yet" on reopening and storage holds a blank row. In Base they keep. Master f5e5a36a keeps them in a scenario too. The setboxEditEnd fix covers Base only.
- OBSERVED: Tom's three actions on Net3 with Fig 4 > Fig 5: Basic on refused in a dialog (misfit); Basic off delete Fig 5 asks and names the alternative "Fig 5" as staying, says nothing about its override; after that Basic on is allowed; Basic on delete with one override says "Its one override is deleted with it."; deleting the left-behind alternative asks with the same sentence.
- OBSERVED: Copy properties on a node with no override in Fig 5, Basic off: dialog "No overrides to copy." with OK.
- OBSERVED: Task 790 by mouse: triangle tip and dialog say (1 total), correct; OK clears; one Ctrl+Z restores (and puts the open scenario back to Fig 4); hollow-dot click makes an override, undo removes it; markers are not tab stops; single-scenario Base Properties identical to master to the pixel. Base of a project WITH scenarios gains a 30 px empty gutter (popup 432->463 px wide), ID row not indented.
- CITED (code): help sentence "Creating a new scenario creates no alternatives" is false for Add base (one Base alternative per category) AND Copy scenario (copies its alternatives); the help's own later paragraph says the latter.
- OBSERVED: graph-bubble harness 40/40; a bubble on Net3 node 10 inside a non-Base scenario draws one line and the now mark.
- NOT CHECKED: Settings box marks by mouse (builder harness only), look of the dots, Scenarios table Base pick.

## 2026-10-14 review of feat/bentley-interop @ 42bf32ad (Perry)
- OBSERVED (real Chromium, probes /tmp/claude-1000/perry-bentley/probe*.js): Basic on -> Scenario manager row disabled with tip "Scenario manager is disabled when Basic mode is on."; clicking forced does nothing. Basic off (misfit project) -> row enabled; no stuck state found.
- OBSERVED: delete scenario Basic on "Its overrides (1) are deleted with it."; alternative-in-use refusal has a real newline ("...used by\nScenario Fig 6").
- OBSERVED: Settings headings Bef./Aft. align with inputs on marked and unmarked rows at 1600 and 390 px; yellow note gone (0 notes). At 390 the "Use units / 0.000 / Show / Drop" headings wrap mid-word (not compared to pre-branch).
- OBSERVED: Base Properties, junction 10 with child override: one-cell gutter, down triangle, asks "(2 total)", clears; junction with none has no gutter. Builder's no-change claim for 1g holds.
- OBSERVED: lpn_sm_help diff vs df2b02cf is only "grouped into"->"belong to" and comma removals; Example paragraph intact.
- Lesson: headless Chromium shows tofu for the check glyph in the menu; do not call checkbox state from the glyph.

## 2026-10-14 three-branch pre-review: zoom-selection, button-base, si-example-more (Perry)
- OBSERVED (real Chromium, Net3 geographic fixture with a vertex pipe, a loose customer, a Text, scenario "Alt"): Zoom to selection frames a customer, node, vertex pipe, Tables-pane selection and area-select result; row greyed with nothing selected; 390 px Map menu fits (84-355 of 390). Builder harness 30/30. Not checked: a lone Text lands with its anchor, not its box, at canvas centre.
- OBSERVED: at 390 px the floating Properties box covers the middle of the map, so a zoomed-to single asset is hidden behind it (same for every selection; fit ignores that box).
- OBSERVED (branch CSS vs merge-base CSS injected into same page): button-base changes are nearly invisible at 1400 and 390; tool corner radius 4 to 5 px, Tab focus ring is now blue and rounded instead of the browser's black rectangle; transport and menus unchanged. Dialog buttons not touched by selectors.
- OBSERVED: Net1 SI opens with L/s, m, mm in Tables, footer and labels; pump curve 94.635 L/s at 76.2 m; rule thresholds 40.538/36.576 m, controls 33.528/42.672 m; tank rises 36.576 to 40.955 m then pump closes at step 10. Scale bar reads 5 m on a 21 m drawing whose pipes are 1609 m (same as master Net1 in feet).
- SPECULATION: "two rule-based controls" undercounts: the file has 2 simple controls and 2 rules.

## 2026-10-14 review of feat/morph (Task 781) @ ca3e1104 (Perry)
- OBSERVED (real Chromium + headless stub, probes in the session scratchpad `perry/`): Tom's case on Net1 (22 renamed J1, scenario "Tank at J1", Water > Morph > Tank): tank drawn, four pipes kept, head 295.375 m -> 217.932 m (695 ft + 20 ft); built-in and EPANET agree to 6e-5 m; Base solves back to identical numbers. Autosave (localStorage), File > Save as and .inp export of Base right after viewing the scenario all hold 22 as a junction; scenario .inp holds it under [TANKS]. Tab switch and back keeps the morph. Rename J1 and delete (with the snapshot the menu takes) in the scenario, undo, delete scenario, reopen file: no leak found. Recalculate OFF: symbol changes, stale heads kept. Builder harnesses 2 of 2 green, mutations red.
- OBSERVED MISS (low-medium): Base "Break pipe" on a pipe that a scenario morphed to a valve copies the type override to both halves; the scenario then has two valves in series (js/looped-network.js eachOverrideMap copy, excludes only k and fittingsId).
- OBSERVED MISS (medium-low): customers on a junction morphed to a tank: demand dropped from model with no notice (a detached customer gets one). Pipe -> pump in a scenario: no "no head curve" line (Base box has it).
- OBSERVED (process): `$ec_lang_syn['lpn_morph_menu']` written by AI on a parenthetical remark; value is a sentence, fails the substitution test.
- Lesson: the scratchpad directory is shared with other sessions; two of my probe files were overwritten. Work in a private subfolder.

## 2026-10-14 feat/text-inplace @ 71e59287 (Perry)
- OBSERVED (real Chromium, probes in session scratchpad): builder harness 24/24 and vertex-mode harness pass. Editor overlays left/right/centre/top/bottom aligned, 45/-60 degree, 2x size, anchored (both sides) and 1000 px-wide Text within ~10 px of the words; its font is 12 px against 11 px map text (min 12), so it is about 9% larger than the words it covers.
- OBSERVED: no leak. Digits, Delete, Backspace, +,-,f, Ctrl+Z/Y inside the box never reach the map (Ctrl+Z is the textarea's own undo); Esc closes only the box, an open Properties box stays. Wheel, drag-pan and toolbar Undo commit first. Nothing new in localStorage/cookies.
- OBSERVED: Text tool: every commit click places another "Text" (3 clicks = 3 Texts); Esc closes the editor but the tool stays armed, second Esc leaves; the last placeholder is left on the map when leaving via the toolbar. Esc on a fresh Text keeps the placeholder.
- OBSERVED: empty commit leaves an invisible Text (0x0 box, stored ""), not deletable by double-click; same as Properties on master but now easy to reach.
- OBSERVED: window resize while editing leaves the box where it was while the words move. Touch emulation: double-tap (90 and 250 ms) opens the editor, single tap opens Properties, editor survives compat mouse events. NOT CHECKED: real soft keyboard, real double-tap zoom.
- CITED: removed gesture came from 9e85a004 (2026-07-30, Task 146, generic "double-click a label to send it back"); no Tom quote asks for it specifically for Text.

## 2026-10-14 (late) feat/bentley-interop @ 0fc37895 (Perry)
- OBSERVED (real Chromium, own probes in session scratchpad p/p1..p11.js, Tom's Fotobi_US_WGS84.epp): all 13 scenarios solve with engine epanet, ok, none refused, no page error; 7 switches 120 ms apart settle on the last scenario with the same result as a slow switch. EPS Pump off and 1-hr drain w pump off say "did not converge... Do not use them" (211 iterations, rel. err 0.011/0.018 at Accuracy 1e-5); the builder's harness attributes this to Accuracy, not to the network.
- OBSERVED: DEFECT. With Basic off and Base using an alternative (Fotobi: Base Physical = "1-hr drain w pump off", L10 diameter shows 2 against its own 1.25), Water > Scenarios > "Apply Base values to all scenarios" wipes overrides in EVERY alternative, including the one Base itself uses: confirm says "Values discarded: 53" (13 of them Base's own), L10 falls to 1.25 in Base and everywhere. Undo (Ctrl+Z) restores it. eachOverrideMap() walks all alternatives; pushBaseToScenarios() does not skip Base's.
- OBSERVED: Base with Initial = EPS: Base shows 23 on tanks, element keeps _level 15.01; a typed 21 goes into alternative a12; reload keeps 21; .inp export of Base writes 23 (what is on screen), clearing the pick exports 15.01 again; no loss of the element's own value. Every other child of Base (No wells, Flow tests) now ALSO inherits 23 (dashed gray ring) -- by design, but it is a Base-wide change from one cell. Deleting alternative EPS while Base uses it is refused, listing "Scenario Base" first.
- OBSERVED: Basic on, project whose Base names an alternative: Basic is turned off on arrival with the misfit notice, pref not written; ticking Basic on in the menu gives the misfit alert, stays off.
- OBSERVED: Text emptied in a non-Base scenario (Fotobi No wells, X42): editor closes, Text vanishes there (class lpn-lbl-hidden), notice "X42 is excluded from the network in No wells. It remains in the drawing and in the other scenarios. To remove it from the drawing, delete it in the Base scenario." The words are NOT cleared: they are still stored, Text tab row shows "Is active?" unticked, tick it to bring it back; Ctrl+Z also restores. Scenario-only Text emptied: deleted outright ("X4 is deleted. It was part of Alt only."), undo restores. Base and other scenarios untouched.
- OBSERVED: Fotobi already holds an invisible empty Text (X43, 0x0), not new, reachable only by the Text tab.
- OBSERVED: harnesses pass bare: scenario-pass-1014 27/27, fotobi-scenarios, text-inplace 35/35, text-ctxmenu 34/34, long-press 14/14, text-scenario, engine-refusal.
- OBSERVED: inherited ring on map: gray dashed ring, faint, partly hidden by the tank symbol at default zoom; amber is bold. The Properties marks and Settings marks for an INHERITED value NOT checked by me (could not select T-NW by map click: junction J2 sits on top of the tank symbol; Tables-row click opened an empty Properties).
- Lesson: in Fotobi a map click at a tank's centre hits junction J2; drive tanks from tables.

## 2026-10-14 feat/slope-length (Task 643) pre-review (Perry)
- OBSERVED (real Chromium): builder harness slope-length-browser-harness.js passes in full; unit-change, tank-ground, survey-codes, curve-library, mercator harnesses pass. Basic US L6 420.00 to 442.72 (5.41%), SI L6 0.50%, others under 0.03%; both open stamped v13.
- OBSERVED: a v13 file whose Auto length is horizontal (ends 0/40, L=300): editing J2 elevation to 0 gives 300 and to 90 gives 313.21 (the drawing is re-measured, no negative drift). v12 open then page reload: length 302.65 stored once, v13, no second migration.
- OBSERVED: elevation is not scenario-overridable (J2 shows 40 in a scenario carrying an elev override); Auto length unchanged there. Not a defect.
- OBSERVED: a file opened through the picker shows the unsaved mark for v12 and v13 alike, so migration is not what marks it.
- NOT CHECKED: Find and replace, paste, Settings push, Morph, redo, Recalculate OFF label pass (code read only), elevation-unit switch.
- SPECULATION: re-adding a Length tip Tom deleted 2026-10-04 (commit eccbd119) needs his word.

## 2026-10-14 feat/library-description @ 478c0eea (Perry)
- CITED (fetched EPANET dev input2.c/input3.c): LineComment set only for sections PATTERNS and CURVES from a token-less line (blank line sets it empty, so it cancels); cleared on any row; pattern takes it only at the first row of a run and only if it has none. Builder's pattern rule matches.
- OBSERVED (node probe over docFromInp/lpnExportInp, real Chromium on crafted .inp): DEFECT. [RULES] import drops blank lines but keeps comments, so a heading comment, blank, then ";desc R1" reads as ONE description ("Rules section heading desc R1"); clearing/editing R1's description or deleting R1 deletes the heading line.
- OBSERVED: a heading comment before the first control (Net3: two comments over four controls) becomes control 1's description only; trailing comment after the last control, comments between rows of one pattern, an extra comment above a pattern's description, a trailing comment on a pattern row: gone on import with the import report's dropped list empty.
- OBSERVED: Library spreadsheet export Patterns sheet has no Description column (Curves, Pipe types, Fittings sheets do). Empty pattern with a description writes no description to .inp.
- OBSERVED: builder's browser harness 3 sections x en/es pass; inp harness, library harness, inp-export 4497 checks, Net3 roundtrip pass; Net1/2/3 PATTERNS/CONTROLS tokens unchanged (Net2/3 CONTROLS byte-identical, comments kept). Rule edit/delete sequences by mouse keep the right lines. Not done: mutation check of the harnesses.

## 2026-10-15 feat/override-audit @ 89d2d09d, Task 800 (Perry)
- OBSERVED (real Chromium, Tom's Fotobi fixture): counts EPS 5, EPS Pump off 5, 1-hr 17, 8-hr 16, 12-hr 16, 16-hr 16 match my hand trace of the fixture JSON (parent alternatives a12/a14/a9/a11 never counted; empty a15 child of a14 counts 0; 17th is J-NE-S-3 demand 1 = Base 1 by presence). Menu, status strip and list header agree; shared alternative counts for both scenarios.
- OBSERVED: DEFECT, list shows an Active topology override of "not active" as a dash (EPS Pump off: Pump P-NE, Is active?, Override "—", Inherited "✓").
- OBSERVED: calc set multiplier equal to the project's is not counted (16-hr 15, Calculation group vanishes) while a demand equal to Base is counted; delete-alternative question (storedOverrideCount) counts the multiplier by presence, so it can disagree (code read only, not run).
- OBSERVED: phone 375 wide dialog fits, table scrolls inside; ?lang=es new keys fall back to English (expected pre-payload). Compare read by code (same function) and scenario-compare harness passes; Compare dialog not driven.
- OBSERVED: builder harness 31/31; scenario-* harnesses, seam check pass.

## 2026-10-15 feat/description-lines @ 4ebca4e0 (Task 806) (Perry)
- CITED (fetched EPANET v2.2 input2.c, input3.c, inpfile.c): gettokens keeps text after the first ';' as Comment; for PATTERNS and CURVES every comment-only line OVERWRITES LineComment (last one wins; a blank line clears it); the writer emits one `;comment` per pattern/curve and a trailing `;comment` per node/link row.
- OBSERVED (vendored epanet-js, crafted .inp in the exported layout): file opens without error; node comment = first line only, `;|` lines dropped on EPANET re-save; pattern comment reads as "|second line of it" and curve comment as "|rated 2019" (first line LOST, last line wins). Builder's "later lines above the rows" order is wrong for EPANET's reader.
- OBSERVED: builder's two description harnesses pass (19/19 browser; node all pass); net3 roundtrip, passthrough 1921, export 4497, import, library-description-inp pass. Mutation (lpnDescText reverted to old collapse) gives 15 FAILs in description-lines-harness, so it fails without the fix.
- OBSERVED (real Chromium, Net1): at 390 px the textarea is 196 px wide beside its label, grows to 651 px for 12 lines, popup body scrolls, no sideways overflow. Tab from an untouched desc moves on; after typing text, Tab lands on BODY (popup rebuilt on change; the change/refreshPopupIfOpen line is unchanged by the branch, so probably old). Tables-cell tip shows "Alpha line Beta para" on ONE line (white-space normal). Find result row collapses lines to spaces. DXF ^J, CSV quoting asserted by builder harness only.
- NOT CHECKED: EPANET 2.2 Windows GUI (not available), look of italics cell, print.

## 2026-10-15 feat/stopped-series (Task 808) @ 8ddac6da (Perry)
- OBSERVED (real Chromium, fotobi "Tanks run dry"): graph draws 0:00 to 4:00 only (polyline x 58..1572 = the whole plot frame, axis ticks 0:00..4:00), Flow balance axis also ends 4:00, Full report has 5 time steps, Status changes lists nothing past 1:00, step menu 0:00..4:00, Last/Next stop at 4:00, Play stops at 4:00, goto 20 h clamps. Tab switch and re-adding a junction keep/redo the partial run correctly. es page works (English sentence, key untranslated, as the older key is).
- OBSERVED: DEFECT (moderate). The "stopped, results run to 4:00" notice lives on the status line and is replaced by the first Next/Last/Play/time change; after that nothing on screen says the run was cut short (also gone after a tab round trip).
- OBSERVED: with Statistic set to Maximum on a partial run the setting is silently ignored (no statistic offered, nothing said).
- OBSERVED: builder harness passes; emptying the kept frames makes it fail 8 checks; reverting clampTime's cut does NOT fail it (it never asserts the stored time).
- SPECULATION (code read, fixture has no pumps): Pump energy box on a partial run with pumps would say "needs an extended period simulation, press Calculate" (run.energy absent). Partial frames carry no water age/quality, so those columns are blank, unexplained.

## 2026-10-16 feat/geojson-import @ d093cf428 (Task 728, GeoJSON half) (Perry)
- OBSERVED (real Chromium, own QGIS-style layer: string numbers, nulls, dup ID, MultiLineString, 3D point, T-junction end mid-pipe, EPSG variants): nothing dropped unreported; typed characters kept ("250.75", "912.30", "1e3", 12-digit lon); mapped length used as typed; solve runs (Calculate hidden, auto-solved). Both builder harnesses pass (72/72, 51/51).
- OBSERVED DEFECT: junctions added at a line end, and junctions with null elevation, get elevation 0; with a reservoir at 250.75 m they solved at P=250.75 m H2O and Auto lengths inflate (3% at 250 m drop, far worse for short pipes on high ground). Reported only as "default elevation 0".
- OBSERVED DEFECT: a demand mapped on a reservoir/tank row is dropped with no report line (unmapped-demand text only when unmapped). "unmapped-id" says every element when only pipes lacked an ID field.
- OBSERVED: 6589 features (3025 nodes, 3564 pipes) imports in ~10 s after Import, no busy indicator in the diff; ?lang=es dialog/report English (keys not translated yet); phone 390 px: dialog fits, Unit column clipped, reachable by sideways scroll only.
- OBSERVED: guesses miss LEN_M, PIPE, DIA_MM-after-DIA_IN; EPSG:4269 refused. Minor loss 2 is the project's New-assets default, reported.

## 2026-10-16 feat/theme-dark @ 6cde31e31 (Task 714 phases 2 and 3) (Perry)
- OBSERVED (real Chromium, colorScheme dark, scripted walk + screenshots): every menu, Settings (all sections), Find and replace, Libraries, User manual, About, Screenshot box, Properties popup, Tables pane (select, edit), time series / profile / frequency / flow balance graphs, close-unsaved confirm, consent banner, phone width 390: all dark and readable. No page errors.
- OBSERVED: DEFECT (front door). With no network open, the gallery heading ("Open a copy of an example", the two lines under it), and the Privacy/Terms/Cookie links at the foot are light text on the unthemed pale OSM map tiles: unreadable. Light OS shows them dark.
- OBSERVED: DEFECT. Example-card thumbnails are dark ink on dark ground (img SVG ignores currentColor): near invisible. The css comment says they keep white paper; the rule uses var(--ec-bg).
- OBSERVED: Bootstrap tooltips (menu-row and Bottom panel tips) are a WHITE box in dark (Bootstrap inverts), unlike the dark name tips; white on the white map they lose their edge. "Something wrong here?" under the map is ~1.9:1 grey on the white map.
- OBSERVED: lpn_theme set by Light/Dark, absent for System; no project key mentions theme/dark; Start fresh removes it and reloads as System; reload keeps Dark; no white flash (CSS and script held 2.5-4 s, paint is dark); calculator page Hazen-Williams under dark OS stays light, no data-theme.
- OBSERVED: focus ring on Play/step transport buttons is the browser default (dark on grey); time step/speed selects show no ring.
- NOT CHECKED: import report (open of crafted .inp did not complete in my driver), scenario manager box, EPANET run-report dialog.

## 2026-10-17 option/pane-boxes @ 2ac75bbbe (Task 799, bottom-pane tabs as boxes) (Perry)
- OBSERVED (real Chromium, Net3, scripted): builder's harness 34/34 passes; my own walk found: two boxes (table + graph, two tables, stacked on one side) fine; edit/undo/redo, Find filter, CSV export, column-width drag, scenario switch and auto-recalc redraw, Recalculate-off snapshot, project switch, workspace export/import, ?lpn_wipe=1, dark, RTL, reload all correct.
- OBSERVED DEFECT: a boxed Profile never starts the path chooser (second Profile press only raises the box), yet the box still says "Press Profile again to select a new path on the map."
- OBSERVED: a new box floats 814x686 over the tab strip it came from; default dock width 832 px each, so two docked boxes leave the map ~320 px at 1600 wide; at 1100x650 docked boxes are 163 px tall (pane stays open on another tab).
- OBSERVED: Ctrl+Shift+PageDown/Up inside a boxed table moves the PANE's tab and focus leaves the box.
- OBSERVED: "Open in a box" is English on ar/fr pages (key not in other language files; expected until the payload step).

## 2026-10-16 feat/hover-props @ 9cb2d1f8f (Task 773, hover card shows all properties) (Perry)
- OBSERVED (real Chromium; Net1, Net1-SI, Elm Street, Net3-World, with injected tag/desc/custom property/valve/customer): builder harness 59/59 passes. Card equals the map label's composers with every box ticked, so it is the LABEL's field list, not the Properties box's.
- OBSERVED: DEFECT (against "all of its properties"). Never on the card though in Properties: custom properties (Route RT0 on J2), X/Y or lat/lon, From/To, Closed, Is active, valve TYPE and SETTING (PRV 45 psi not shown), pump curve/speed/price/efficiency, pipe type, fittings list, emitter coefficient, required fire flow, tank min/max level, diameter, mixing, volume, head pattern, customer demand pattern and custom properties.
- OBSERVED: DEFECT. 8-line Description wraps at ~270px, card 533px tall; at viewport 520px tall it runs off the bottom (and top); at 390x740 phone width with 8 lines it sat 245px above the top of the screen. 3-line description fits both.
- OBSERVED: values with no Settings prefix print bare ("1609.3", "350", "Open" twice, "0.5 mg/L"); card cannot say which is length or diameter.
- OBSERVED: RTL (ar): card text-align is hard-coded left; unit marks flip ('5280, "14, "mg/L 0.5, .Init). Not compared with the map label.
- OBSERVED: no long tasks over 25 Net3 assets; ~500 ms rest delay is by design. Spanish/Arabic Settings row still carry the old wording (payloads not regenerated; expected).
- NOT CHECKED: harness mutation (does it fail on the pre-change code); dark theme; touch.

## 2026-10-16 feat/hover-props re-review @ eda6e7172 (Perry)
- OBSERVED (real Chromium, Net1 with injected tag/desc/custom property/PRV/customer, plus Net3, Net2, Elm Street): findings 1-4 are fixed. Card now carries the Properties rows in Properties' order and names (ID, X/Y, Description, Tag, Pipe type, Diameter, Length, Valve type, Pressure setting, From/To, Closed, custom Route, Is active, results). Empty fields are left out (Required fire flow, Emitter coefficient, Source quality, Price of power, reservoir Elevation); values use label decimals where a label field matches (Elevation 710.00, Pressure 119.13) else the raw number (Length 5280 where Properties shows 5280.00; Pump head curve "1" where Properties says "No curve chosen 1").
- OBSERVED: never off-screen at 1280x520 and 390x740/390x500 with 12-line Descriptions on node and pipe (Description cut to 8 lines with an ellipsis; two columns at 520 high). Card cost 3 ms per rest (10 ms first) on Net3, Net2, Elm, Net3-World; no long tasks. Hovering while Properties is open with an uncommitted typed value leaves value, focus and box untouched.
- OBSERVED: ar: dir rtl, right-aligned, colon on the correct side; "Chlorine" and custom-property names stay Latin; no Arabic font here so glyphs are boxes (not checked visually).
- OBSERVED leftovers: "Closed: —" for an open pipe, "Is active?: ✓", "No pipe type chosen", "No fittings list chosen", "No pattern", "Demand pattern: (default: 1)"; extra Description lines print as unlabelled rows.
- NOT CHECKED: harness mutation, dark theme, touch, ✓ glyph in the card (boxes in this headless font).

## 2026-10-17 feat/theme @ c57fc21e3 (Task 811, theme gallery) (Perry)
- OBSERVED (real Chromium, Net1): the branch's own harnesses pass (gallery 54, contrast 2976, light-tokens 339, theme 68). Light vs master computed-style diff: only the planned changes (grey band, darker status/? colour, field edges, the new Theme button). Gallery works by mouse, keyboard (harness) and touch at 390 px (tap keeps and closes, nothing overflows).
- OBSERVED: calculator pages (Manning-Pipe-Flow, Hazen-Williams) ignore lpn_theme entirely (white); consistent with plan "Branch 3", but the stored choice does not reach them.
- OBSERVED: DEFECT. @media print: no literal paper. Under Amber/Green/Dark the body text colour stays theme ink in print (amber 255,176,0 on white) and the map legend prints as a dark box; Tables print area inherits the same ink. Plan promised print literal.
- OBSERVED: es page shows English theme names and "Theme" (keys untranslated, expected until sprint).
- NOT CHECKED: Recalculate-off stale look under themes (CSS is opacity .5, theme-neutral), harness mutation, RTL gallery visually, Guide box in Green/Platinum.

## 2026-10-18 feat/theme round 2 (02b3b2be5)
OBSERVED (jasmine Chromium, Liberation fonts only): 10 themes at 1300/800(ar)/390 px, zero sideways scroll; map label positions (81 text boxes, relative to map) identical in every theme; only third-party host seen is tile.openstreetmap.org (pre-existing); no @font-face/@import/url(http) added. Amber/Green: Settings > Node labels header "Use units" splits to "Use / uni / ts" and the "Initial quality" prefix box reads "Ini" (15 px mono widens columns). Newspaper in Arabic shows blank text (jasmine has no Arabic glyphs; Light shows tofu), unverifiable here. Map is white inside Amber/Green/Arcade/Space (known). Rounded = Light + pills + softer boxes. Icons only change stroke weight/caps, none redrawn. Platinum name = Apple UI term (low risk, name only).
CAVEAT: my harness scrolled the page 35px after toolbar click (artifact, not a defect). Did not byte-compare Light to master.

## 2026-10-18 feat/theme round 3 (b9f4e4323)
OBSERVED (jasmine Chromium, Liberation fonts only, no Arabic glyphs): builder harnesses theme-design 490 ok, theme-contrast 6490 ok, theme-browser 68 ok, gallery 54 ok. Net3 Novato and Net1, 12 themes: map label positions (canvas-relative) identical to Light wherever the face resolves the same; exactly one label pass per face change, none Light<->Dark/HC, green after amber none; sweeping 13 gallery cards at ~150ms each = 10 passes (one per face change, coalescing only inside one frame). .inp, GeoJSON, DXF of Net3 byte-identical in 8 themes AND byte-identical to master (md5 d7376ea7d2/0b075abe56/c8c0a4686c). Each .inp export in a new-face theme costs 2 passes (Light and back), synchronous. Light canvas pixels and label positions identical to master for Net1 and Net3. Print: beforeprint/afterprint fire under page.pdf, print preview emulation is Light, PDF byte size within 1 of Light's in prairie/dark, theme and layout restored. Screenshot SVG carries Light inline colours, no dark values; page stays in theme. Dark map with OSM tiles: tiles veiled to mid grey, readable; lowest velocity class (dark purple) is faint on dark ground. No overflow at 390 / 1000 ar in prairie/desktop/dark. Desktop in jasmine is hard to tell from Rounded (no system font here).
NOT CHECKED: Arabic glyph look, real print dialog, clipboard copy, real Apple/Windows system fonts, hover feel.
# Perry journal, feat/scenario-results f4fdf62df, 2026-10-18 (OBSERVED, decays; re-verify before citing)
- OBSERVED: 6 steady scenarios on Net1 (multiplier, diameter, pipe closed, pipe inactive, node moved, DW method), 399 cells, match an independent Node epanet-js solve of hand-edited Net1.inp within display rounding. TSV full precision within 3e-4 relative (EPS@6h), 5e-5 steady.
- OBSERVED: page shows |flow| (shownFlow) so direction lost in table and TSV.
- OBSERVED: scenario unsolvable -> no column, no note in Results by asset. NoConv -> column, no flag. 2h-run scenario at 6:00 on screen -> its last frame (2:00), note claims 6:00.
- OBSERVED: Recalc OFF: screen stays snapshot; open scenario's column shows current inputs (differs from stale pane).
- OBSERVED: n600, 6 scenarios steady 0.3 s; 24h x6 2.1 s; Stop keeps finished.
- Fire flow: not offered. Gap remains.
- I used pkill -f on my own wait loop (violates brief); disclosed.
## 2026-10-18 feat/native-pbv-gpv @ 11212c9ed (Task 733 phase 2, PBV and GPV native) (Perry)
- CITED: OWA-EPANET v2.3.5 hydcoeffs.c pbvcoeff/gpvcoeff/curvecoeff, epanet.c EN_HEADLOSS (abs for non-pump). Fetched to perry-pbv/src.
- OBSERVED: native equations match source line for line; ~45 probes (probe1..9.js) all within 1-6 mm of EPANET except degenerate cases below.
- OBSERVED: US page-level GPV (gpm/ft) and PBV (psi) match hand answers and EPANET to <0.01 mm.
- OBSERVED: harness mutation: sign, TINY slope floor, PBV Y sign caught; PBV open threshold (>) and q TINY floor NOT caught.
- OBSERVED (pre-existing, master too): EPANET path ignores a GPV's Closed toggle once the session is warm.
- OBSERVED: zero-flow GPV, first segment negative intercept: J3 differs 1.33 m (EPANET's own tie is noise-decided).
2026-10-18 feat/msx b1a11204c. OBSERVED: harness 14/14; Net1+msx base/scenario export names match; IDs (j-1, Node.Two, 7, Res_A) survive .inp export; undo/redo of attach ok; 6MB attach not persisted past reload (saved silently-ish). 390px dialog fits. Merge with master conflicts only in dev/new-english-keys.md.

# Perry, feat/guide-page, 2026-10-19
OBSERVED: rendered en/es/ar scenarios, about, notes, user-manual, snip, using, index; Looped-Network en/es identical to master except mtime ?v= and build line; 404 on unknown slug, array slug 200 (index); no new storage (ec_language cookie is existing); sitemap 621 User-Manual locs for epanet-plus-plus.org, 0 for hawsedc.com.
FINDINGS: desc starts "How scenarios work: In Basic mode..." (colon run-on, no EPANET++); es/ar nav "Open the application" and index description English (keys only in en); aria-label "Languages" hardcoded; chapters about/notes/snip/user-manual thin or self-referential; no "what is EPANET++" line on chapter pages; 404 page shows index with no "not found" text.

## 2026-10-19 Perry: feat/eps-analysis pre-review
OBSERVED: Own Net3 bisection (snapshot per step) matched sweepSteps "every step": J209 6053.5 vs 6053.1 gpm at 1:00; J123 ceiling 10000.
OBSERVED: Net1 criticality whole run, own run with link removed/closed: link 10 empties tank at 5:00 (matches); link 9 matched only by removal (controls reopen a closed pump).
OBSERVED: fire flow "minp" on Net1 with demands x6 (tank drained at 2:00) picked 7:00, pressure -1357, every junction error; criticality guards this with beforeEmpty, fire flow does not.
OBSERVED: designT is set in lpn-fireflow.js sweepSteps but never displayed; "Lowest at" shows the worst-flow step while Design limit may come from another step.
OBSERVED: Hours below minimum counts every frame incl. the final one as a full step (20 h for 5:00..24:00).
OBSERVED: all existing fireflow/criticality/demand-scaling harnesses pass; new node + browser harnesses pass. No storage change. No em dashes in new strings.
UNVERIFIED: how it looks (column widths, 10-column fire flow table with extra column).

## 2026-10-17, feat/label-beside (Steps 0, 1, 3 of the label port plan)

- OBSERVED (Chromium, 9 views Net3/Novato/n600 at 1x/2x/4x, plus NovatoSI, Branford, Elm, bent n600): every label shown on master is drawn at the identical position on the branch; the level rung only adds labels. Step 1 is layout-identical.
- OBSERVED: Step 0 quotes all found verbatim in feat/label-placer sources; none strengthened.
- OBSERVED: no level label overlaps a label or node symbol, no leader crosses a leader, label or node. But many level labels with no leader are closer to ANOTHER pipe than their own (n600 2x: 100 of 137; Net3 2x: 9 of 14) and about 40% touch another pipe. Leaders appear only past a distance threshold, so a level label 25-45 px from its pipe has no leader. The harness checks N1/N3/N5 only, so it cannot see this.
- OBSERVED: n600 1x pass 905 -> 1128 ms (R10 bound is 1 s).
- Harnesses stay: they never measured "which pipe is this label for"; a metric of that kind is what a reviewer must add.

## 2026-10-18, feat/label-beside round 2 (head 8676cd1be)

- OBSERVED: Chromium 1920x1000 and 1400x900 via /usr/bin/google-chrome. Net3 at 6 notches: pipe labels 13 -> 38 (25 level), node labels 82 -> 82, none lost, none reworded. n600 fit: 13 -> 69 (56 level); 6 notches in: 52 -> 176 (124 level). 1400px: same Net3, n600 63 (52 level) at fit.
- OBSERVED: 112 not reproducible: 5 reruns each Net3 and n600 byte-identical level sets.
- OBSERVED: notch cost (long tasks) n600 ~1.0 s vs ~0.85 s master (headless); Net3 ~140 vs ~140.
- OBSERVED: leaderless level labels as close to another pipe as their own (Net3 6 notches pipe 115, "Q=422.6"; n600 6 notches pipes 831, 8911, 4668, 4316, a stack "Q=1.3" over "Q=40.1"). n600 6 notches: label-box overlaps 7 -> 16 vs master (L9875 over N666, 29x14 px); n600 fit: 4 level-label boxes over a node dot.
- Decays: re-verify before citing.

## 2026-10-18, feat/label-form (head c2cbd03b2)

- OBSERVED: Chromium 1920x1000, 1400x900, 390x844. Pass time (sum of long tasks per wheel notch, 3 reps): Net3 master 101 / beside 110 / form 168 / form without the one-line node trial 159 ms; n600 818 / 958 / 1617 / 1422 ms. Skipping the growth: time about -4%, values -37%.
- OBSERVED: node labels worse than master and beside on Net3 at 9 notches (84 -> 79 labels, 177 -> 167 values, 12 lose their ID, e.g. N105 is just "P=51.27"); entirely the one-line node trial (skip it and node counts equal master exactly).
- OBSERVED: a one-line node label struck through by a pipe ("N127, Qb=17.7, Z=56.00, P=44.52"); "L173 / Q=7963.3 / V=3.6" touches the rotated "Q=463.3"; at 390 px one-line node labels run off the right edge and under the legend.
- OBSERVED: Net1 pipe 113 labelled at all 15 zooms (master 8/15, beside 11/15); pipe 11 Q=1234.2 hidden at notch 4 where beside showed it, and pipe 10's "Q=1866.2" sits under pipe 11 though its leader goes to pipe 10.
- OBSERVED: 0 leader/leader crossings, 0 new leader-through-node; deterministic over 3 runs.
- Decays: re-verify before citing.

## 2026-10-20 feat/geojson-into-project (Task 814)
- OBSERVED (real Chromium, probes p1/p2/p3 in scratchpad): Net3 export -> Peak -> edited GeoJSON -> "Peak, open now": receipt names Peak; elevation 147->154.5 as Peak override only; JNEW inactive in Base, active in Peak; one Undo restores doc (only nextId counters differ).
- OBSERVED: .inp door unedited Net1 into Base-only: 0 changes; edited into scenario Alt: override only. Tank base 850->860 and pump blank->closed reported as real; closed<->open GeoJSON pump flips reported both ways.
- OBSERVED: foreign GeoJSON asks destination FIRST, then mapping, then units refusal by name.
- Gap: a .inp silent on a pump's status never reverts a Closed pump (nv undefined skipped); pre-existing.
## 2026-10-20 Perry, feat/label-leader round 6 (88191ee39)
OBSERVED (Chromium, own DOM counts, master e0ed97378 vs branch): Net3 6/9 notches and Novato fit/+3 identical to master (labels, values, leaders). Net1 SI/US wheel out: branch hides Pump Text at 8+ out (overprints Source), overlaps 5->2.
OBSERVED: Tom's long leader reproduced by dropping a label above the map's top edge; identical on master. Not reproduced by 240 random wheel/pan/drag steps or r5 (bcebdfa58) wheel sweeps.
OBSERVED: left-hung labels end-anchored (66 on Net3 at 9), leader ends touch words. LPN_COLUMN is two if-tests. Decays: re-verify.

## 2026-10-20 Perry, feat/sqlite-reader (b4589acd6), Task 749
OBSERVED (Chromium via session.js, Tom's own two files): both files -> units GPM/ft/in/psi, Base J-1 P=42.72, TGH-1 heads 94.606/94.105 ft, P-2 2250 gpm, matching EPANET on WaterGEMS's own .inp exports. WaterGEMS .out (Base): 6.38278 fps, head 98.7987, P 42.7455 (EPANET 42.7239; SG 0.998 vs 1.0).
OBSERVED: sqlite alone -> imports in LPS/SI, report says so; solve identical.
OBSERVED: report says "from its scenario Base and 1 more scenarios" (plural defect). Report shows raw table names and HMIGeometryScaledLength.
OBSERVED: fixture .wtg.sqlite 6.1 MB is the largest tracked file after js/looped-network.js (4.8 MB); no user name inside; holds Bentley schema SQL text.
Decays: re-verify.

## 2026-10-20 Perry, feat/label-margin (a4e28f48c) and feat/flow-arrow (5ebd338e2)
OBSERVED (Chromium, own DOM measurement vs master): Net1 Tom view 24 vs 21, none hidden; Net3 6 notches 141 vs 123; Novato 133 vs 115; 0 leader/leader crossings (all views). Counts confirmed.
OBSERVED: same view, N10/N11 cluster overprinted exactly as master; new external leaders longest ~200 px vs 46-61 on master; leader-through-label boxes Net3 6 notches 9 vs 1 (master), Novato 9 vs 1; text overlaps +1 (n101~l117); visible leaders striking "P=57.54".
OBSERVED: pan stable (0 moves). Phone 390x844 Net3 6 notches: leaders half off screen 14 vs 6.
OBSERVED: refreshOneLabelInPlace on an external pipe label: text moves 57-72 px left, leader unchanged (Net1 L11 524->467; Net3 l109, l117, l213, l215).
OBSERVED arrow: path of two closed triangles, fill none, stroke map ink 0.25; same colour as pipe so interior is the pipe; dark/newspaper fine.
Decays: re-verify.

## 2026-10-21 Perry, feat/sqlite-reader (110f29428), Task 749 alternatives/pump-valve nodes/continuous patterns
OBSERVED (Chromium, Tom's two files, own probe): import ok, 31 nodes/42 links GPM. Page solve of the import vs page solve of WaterGEMS's own .inp exports: Base heads/pressures max diff 1.4e-5, flows 1e-7; TGH-1 heads 1.5e-6, flows 5e-8 (31 nodes, 42 links, split nodes mapped 46-A->PMP-1-U).
OBSERVED: Base does NOT solve in EPANET (Error 110, pumps have no curve in Base); page falls back to built-in, amber banner. WaterGEMS's own Base run (.rpc 478 B) produced nothing either. WaterGEMS's TGH-1 run itself is pathological (head error 1e10, supplied 0 gpm at t=0, pumps closed); page shows P-2 9966 gpm V=40.7: EPANET on the export, not WaterGEMS.
OBSERVED: Basic mode is ON by default; Scenario manager row dimmed; alternatives tree (Physical/Demand, both named TGH-1) only after unchecking Basic mode. Scenario button says "TGH-1 (61)".
OBSERVED: harness mutation (linear interpolation -> stepwise) fails wtg-tgh-harness against the export. wtg-import-browser-harness does not solve TGH against the exports; only structural.
Decays: re-verify.

## 2026-10-21 Perry, feat/import-export-menu (fc45cda4b), Task 819
OBSERVED (Chromium, own probes in scratchpad p819): 1024x700, 800x600, 1600x900: third level opens at x = fly-out right - 5 px, no cover, on screen. Real-mouse diagonal hover Import>Network>EPANET file, Shapes switch, plain-row grace close all fine. Keyboard Right/Left/Escape one level at a time fine.
OBSERVED: phone 390x844 (touch): third level lands at left 180-378, covers the Import fly-out rows Shapes, Surveyed points, Libraries (elementFromPoint says covered); a tap where Shapes is runs EPANET file. Network > EPANET file itself imports Net2.inp fine.
OBSERVED: dir=rtl emulation: Export>Network third level opens at 844-1014 over the File menu (right of a flipped-left fly-out); emulation only.
OBSERVED: a fresh project (localStorage cleared) is Base only on branch and master. "7" is harness data. Note: a.answerTrainingPanel installs window.lpnDialogAnswerer which auto-presses Export; delete it or confirmations vanish (cost me one false alarm).
OBSERVED: Net1 Tables XLSX: sheets Junctions..Pumps, Text, Settings, Scenarios, Patterns, Curves-Pump_head, Controls (2), Rules (2 rules, 5 lines each, no blank lines). Net3: Controls 6, no Rules sheet (none). Confirm box on Net1-Scenarios quoted; Cancel and Escape write nothing; Export writes.
OBSERVED: .inp export of Novato byte-identical to master.
Decays: re-verify.

## 2026-10-22 Perry, feat/clear-same-overrides
- OBSERVED: builder's harness passes 18/18 (plain Basic-mode scenario, diameters). Did not test alternatives, demand lists, settings rows.
- OBSERVED: an override of 18.0000004 against inherited 18 shows "18 (same)" and enables the new button, because "(same)" compares printed text (6 decimals). Clearing would change the value, contradicting "Each value stays as it is".
- CITED (code read, not run): demand-list rows print only base demands, so a list differing only in pattern/category would also read "(same)". Bubble-set rows with no per-graph record are always same:true.
- OBSERVED: button not clipped at 1400px; bar wraps, "Clear all overrides" drops to a second line. No new storage in the diff.
- Not exercised: shared alternative, demand-list, settings/Presentation rows, Undo on those, narrow/phone width.
## 2026-10-22 Perry, second look at 5560add37
- OBSERVED: probe1 rerun: 18.0000004 vs 18 now marks nothing "(same)", button disabled. Fixed.
- CITED (grep): ownOverrideInherited has 3 callers, all in the Override manager/ownOverrideItems; inherited text for demand lists prints only .base (ovlValueText), so the added pattern/category is unread elsewhere. Properties, Tables, .inp export, solve do not call it. Not run: demand-list-with-pattern scenario in a browser.

## 2026-10-22 feat/export-scenario-confirm (Perry)
OBSERVED: own harness 93/93; backdrop-export-roundtrip 89/89; inp-export-scenario-name 6/6; scenario-receipt 24/24; fittings all passed.
OBSERVED: Base-only receipt reads "Exported X from Base of P." ; Escape and Enter work on question and receipt; odd names sanitize in file, raw in receipt; no new localStorage keys; phone 390 px fits.
OBSERVED: receipt untitled; es page shows English for the 3 new keys (untranslated, expected).
NOT CHECKED: zip receipt in browser (code reads zipName); visual feel of two dialogs.

## 2026-10-25 feat/shape-scenario (b7607a7c4), Task 831
OBSERVED (real Chromium, scratch scripts perry-shape-scenario-*): draw in Base/scenario, Is active column, Delete in Base with override (asks, purges), copy scenario, delete scenario, Override manager, merge upward into Base, CSV/XLSX scenario workbook, DXF import receipts Base vs scenario, .inp byte-identical with shapes and after reload, GeoJSON export 2 vs 1 features, build agent's own harness 27/27.
OBSERVED defects: status-bar override count stays 0 after drawing a Shape in a scenario (menu says 1; refreshes on next edit); deleting a scenario leaves its born-here Shapes inactive in Base, visible only as unticked rows in the Shapes table.
NOT CHECKED: how the new click-to-open Shape box FEELS; mutation test of the harness.

2026-10-25 Task 828 review. OBSERVED: 8111 Properties == master (display block, 0 grid classes); 8113 Properties is a grid (names one x, values one x) but ID/Text-title row, buttons off-grid; Demand scaling has two grids with different value x; Scenario comparison unconverted. Settings Drop cut-off identical on master (462 wide) - not this branch. Shots: _panel/www/img/box-rows-1025/.
2026-10-25 pass2 OBSERVED at 547697584: desktop Properties/boxes mostly one grid; phone 390 Properties inputs collapse (~30px), selects truncated, X value wraps per char; master phone fine; Fire flow phone clips selects/buttons. Junction demand block off-grid. Phone harness checks only no-scroll + name-above. Shots review2-*.png

# Perry, fix/phone-select f6daea31d, 2026-10-25 (OBSERVED, decays)
- OBSERVED phone 390: Settings Labels column headings break mid-word (Dro/p, Sh/ow, Us/e unit/s); 2-digit Drop numbers clipped. Index breaks mid-word (Nod/e/label/s).
- OBSERVED PC en override: labels table 481 vs pane 416, Drop clipped until scrolled. German PC headings clipped at top ("Anzei/gen" -> "gen").
- OBSERVED confirmed: Water menu no Properties (PC/phone, en); vertex morph prompts exact, undo restores; Basic scenario manager works; no phone pan.
- Shots: /home/haws/webdev/worktrees/_panel/www/img/phone-select-1025/
- Tom, 2026-10-25, overruled the mid-word findings above: word wrap, mid-word included, is fine; only a labels row's CONTROLS must stay on one line.

# Perry, 2026-10-26, feat/report-buttons 9c25c0dfc (Task 829)
- OBSERVED: /tmp/report-buttons.pdf metadata: Title "TGH notepad - Google Docs", Producer Skia/PDF, Chrome 155 on Windows. It is a Google Doc printed to PDF (pasted Copy HTML), NOT the Print report sheet. Build agent's "older build than print-width fix" is unsupported: 593bb7817 (Oct 25) print already has wide-fit layout and 3-line title; PDF has single-line bold title = reportTitleLine = Copy HTML.
- OBSERVED: Copy HTML (reportHtmlText) emits tables with no widths, no nowrap, no-break spaces, full "Chlorine concentration"; so the Docs paste keeps equal-width columns. Units-in-heading helps, word breaks in headings likely persist. UNVERIFIED in Docs.
- OBSERVED: Print report on Net1-SI, Net1-Scenarios, Net3: fits, no broken words, ids hold N9999, kWh whole, Conc. short only with chemical. Branch harness passes all.
- OBSERVED: leftover units in cells: Criticality whole run "97.01 psi at 4:00" (heading "Lowest pressure" no unit); Scenario comparison "108 psi at N32, 14:00"; Net3 ff "N40 drops to 5.68 psi".
- OBSERVED: heading units split across lines "(m / H2O)" on screen and print.
- Method note: Tom's PDF provenance came from strings on the PDF; check metadata first next time.

# Perry, feat/box-rows-properties 9ec48ca4d, 2026-10-26 (Task 828 spreadsheet boxes)
- OBSERVED: master (c5f2bbbb8, has fix/open-docked) is NOT merged into the branch (merge-base 45e558383). Libraries docked + auto-hidden: choosing "Edit types…" / "Edit fittings…" leaves the box visibility:hidden, class lpn-dock-collapsed. Tom's item 4 reproduced on the new option. Docked-pinned and floating work. Own harness checks display!=none, so it cannot see this.
- OBSERVED label column (fit to 90th percentile) at 1366: pipe 213 px (widest 200, p75 150, median 74); junction 193 (max 180, p75 128); tank 194; PRV 153 (p75 92); TCV 118. So ~1.07x the p94 label (was 1.5x) but still 1.4 to 1.7x the p75 label.
- OBSERVED "(ft H2O)" splits across lines on tank (Highest water depth) and TCV (Head loss): bdi wraps.
- OBSERVED far-right drag of divider: value controls clipped at right (12 controls) and the setting persists for every element type (one lpn_popup width). RTL (ar): header, rows, drag mirrored correctly. "Auto length" untranslated in ar/zh/de; the ", C" comma is ASCII in ar and zh.
- OBSERVED Convert as is NOT converted (no header, no grid; units are a row of small dropdowns with headings). Claimed converted.
- OBSERVED header only on first grid of New project and Demand scaling; Full report and Calibration put a Label|Value header over one row. Text and Customer: title and textarea sit between header and grid; grid inset.
- OBSERVED Settings untouched (no grid classes): no leak. Phone 390: Properties, Fire flow, New project stacked, nothing cut; junction demand-table header "Description" cut at right on phone.
- OBSERVED branch harnesses: box-spreadsheet 26/26, box-grid 129/129.
- Shots: /home/haws/webdev/worktrees/_panel/www/img/boxrows-1026/
- NOT CHECKED: Scenario manager (menu disabled with Net1), Calibration with real data, mutation test of harnesses, Settings pane unchanged on phone.

## Re-check a3afbf6b3, 2026-10-27 (OBSERVED, real Chromium, 1366x768 and 390 phone)
- (1) Edit types/fittings, docked-left auto-hidden: Libraries visible, on top, section selected. FIXED.
- (2) Convert as: box 615px tall, body scrolls inside (ok). Opens already scrolled 124px (top cut), OK button inside scroll, below fold. Rounding table left 3-column. FIXED with a small new problem.
- (3) units/brackets/"?" FIXED (pipe, tank, TCV shots). (4) drag far right/left, en and ar: value col 14.9 rem min, 0 clipped, 0 sideways scroll. FIXED. Width still persists across element types (one pref).
- (5) header gap 0 above grid in all PC boxes; none on single-row boxes (Full report, Calibration). Junction second run (Demand... Is active) has no header. Phone Description not cut. FIXED.
- (6) pipe 196px = 1.52x p75 (as claimed), PRV 1.47x. (7) comma proper in ar fa ur ps zh. FIXED.
- Shots: boxrows-1026/*-v2.png

- 2026-10-27 box-design pre-review. OBSERVED: first-view docks and Start here dock correctly on PC and phone; the PC Net3 block is 126 ms (4x: ~540 ms), the phone block is 1.2 s (4x: 4.8 s) with docks vs 1.4 s at 4x without. OBSERVED: the Properties box clips note paragraphs (487 px content in a 390 px body) because the grid value track is minmax(max-content,1fr); master has no clip. OBSERVED: Tables and Properties differ on Active/Is active?, Check valve/(CV), tank depth names. OBSERVED: Scenario comparison and Fire flow tables exceed the default box and scroll inside it. SPECULATION: borderless editable cells are not distinguishable from read-only ones to a first-time user. Method note: a headless browser starts with no docks unless window.EC_DEFAULT_DOCKS=true is set before load; a reviewer who forgets it will report "nothing docked" falsely (I did, once, and caught it in the source). Timing under load is noisy; repeat three times before reporting a number.
# Perry, feat/starter-example 0ae74603c, 2026-10-27 (Task 823)
- OBSERVED (real Chromium 1366x768, fresh profile, each card opened from the gallery): all four open with no page error, no dialog; map, title text, labels legible. Only console line: epanet-js Warning 4 "Pumps cannot deliver" on EVERY solve of the US extension (open, Base, all scenarios), absent in SI twin and both wells; never shown in the page (no body text, Run report empty). Console only.
- OBSERVED: gallery order puts Net3/Net2/Elm first; extension SI is 6th card, the well cards sit on the second row below the fold; first card a new user meets is "EPANET Net3, L/s (SI)".
- OBSERVED: SI twin is metric only in pipe sizes. Lengths 122/61/91 m, elevations 365.8..374.3, demands 0.38/0.76/0.63 L/s, tank 7.3 m x 6.1 m, pump 7.6 L/s at 83.8 m are feet converted; map labels print 3 decimals (P=39.000).
- OBSERVED: SI extension text says static 43.7 m at HYD-P; solved reading 43.600. Well FH-1: _fireFlow 32 L/s but map text and node Description say 31.5.
- OBSERVED: scenarios are numbered 1,2,3,5 (extension) and 5,6 (well) with no 4.
- OBSERVED: all-junction fire flow sweep at default 1000 gpm: WH-1 fails (179 gpm available), both engines identical; every other junction passes. Static: native circulates 3.18 gpm round the loop with zero demand (both unit sets), EPANET 0.07 gpm.
- CITED (arithmetic): well tank 24 ft x 20 ft = 3,384 gal/ft; pump cuts in at 12 ft, min level 2 ft: 33.8k gal below the cut-in; 500 gpm x 2 h = 60k gal; pump adds ~14k. Description claims the water below 12 ft is the fire reserve.
- OBSERVED: builder's harness 'all passed'; it asserts FH-1 only from the sweep.
- Shots: _panel/www/img/starter-1027/

# Perry, box-design fb3bf8d14, 2026-10-27 night (settings-fit, box-words, report-width, box-style)
- OBSERVED (real Chromium, 1366x768 and 390 phone, light and Dark): Settings opens 618 px; at 506 px wrapped rows put the toggle nearer its own inputs than the row above (fix shows); phone dropdown is the heading, no second heading. Net1 Morph vertex in a new scenario: dialog "Switch to Base and morph"/Cancel; Cancel changes nothing; accepting switches to Base, then asks the old "Clear elevation..." confirm, then morphs; undo restores. The switch happens BEFORE the second confirm, so cancelling that one leaves the visitor in Base.
- OBSERVED: Fire flow (Net3, all junctions) at the 814 px box: no sideways scroll, but body cells "Pressure"/"Design"/"velocity" in Design limit and Failure modes columns break mid-word on every row. Sort arrow is a tiny triangle at the heading's top-right, shown only on the sorted column. Scenario comparison's "same in every scenario" table still carries a Label/Value heading.
- OBSERVED: Dark and light: every option of every visible select in Properties, Find, Settings, Contour, Fire flow, Criticality, Demand scaling, Full report, Calibration, Scenario comparison readable (contrast >= 4.5, opaque). Computed styles, not the native popup pixels.
- OBSERVED: Copy HTML pasted into a contenteditable (synthetic paste of the clipboard string): td weight 400, th 700, no b/strong, title paragraph alone bold. Not Google Docs itself.
- OBSERVED: Properties typing + Tab commits (705 stuck), divider drag narrows name column 154->114. Contour numeric fields fill a 236 px cell, Demand scaling inputs 613 px, as Properties does; phone keeps them narrow.
- Method: the page's own dialogs are auto-answered by the Session until `delete window.lpnDialogAnswerer`; a test that never deletes it never sees a dialog. Scenario manager menu rows are disabled in the way unless a scenario exists.
- NOT CHECKED: Google Docs; phone Properties; Tables headings in a browser; mutation of the new harnesses.

# Perry, feat/report-widths 4650ca130, 2026-10-28 night (Task 848, adjustable report columns)
- OBSERVED (real Chromium, real mouse, Net3 + a second scenario): builder's harness passes (15 ok). Fire flow, Criticality, Demand scaling, Energy, Status, Full report, Scenario comparison, floating AND docked right: every column has a divider; automatic widths show no sideways scroll; a drag sets the width, the others keep theirs, it survives reopen and reload; double-click resets and clears the key. Calibration not run (needs a file).
- OBSERVED DEFECT: press on any divider while the table is scrolled sideways and the scroll snaps to 0 (rptColStartDrag clears the table width first). Double-click on a divider that needed scrolling to reach (Status, last column widened +300 past the box) does NOT reset: stored key stays. Not covered by the harness.
- OBSERVED: after a drag the table freezes at its widths; enlarging the box leaves it 694 px in a 1114 px box (blank right); shrinking scrolls. Automatic tables still refit. Units are not in the key (heading "demand not served", not "(gpm)"), so a unit change keeps widths.
- OBSERVED: the 7 px divider covers the right half of the 15 px sort arrow; a click on it neither sorts nor resizes. Click on heading body and arrow centre sort; a sorted table keeps its dragged widths. Touch: no touch handler on the divider (mouse only). Phone 390: Fire flow, Full report, Scenario comparison scroll sideways at automatic widths, identical on 4650ca130^ (pre-existing).
- OBSERVED: Copy HTML, Copy text, Print and CSV byte-identical before and after a drag on all seven reports. lpn_rptcols is in the inventory and the furniture/storage checks pass.
- Method: ad-hoc Playwright scripts in the session scratchpad; the box title buttons relabel to "Copied" after a click.

# Perry, feat/sheet-light b53d074ab, 2026-10-28 night (light sheet, Demand as rows)
- OBSERVED (real Chromium, 1366x768 and 390 touch, light and dark): hairline sheet is consistent across Properties (junction, pipe, tank, pump, PRV), Find, Contour, Fire flow, Criticality, Demand scaling, Scenario comparison, floating and docked. No sideways scroll anywhere.
- OBSERVED: the Demand categories box opens 618x615 (CSS asks 432x352): `.lpn-setbox` is declared later in the file than `.lpn-demandsbox` and wins. Docked it is 618 wide.
- OBSERVED: typing a value in a Demand categories cell and pressing Tab drops focus to the page body; on c1459847c the same keystrokes land on the next cell.
- OBSERVED: a junction with customers shows no trace of them in Properties (Base demand 150, Demand 155.00, "Demand categories 1"); the "5 gpm from Customers (2)" line now lives only behind "...".
- OBSERVED: editable vs computed is black vs #555 (light), white vs #b7bbc1 (dark); numeric inputs have no other cue until hover.
- OBSERVED, inherited from box-design (identical on c1459847c, master differs): Valves.lwn with docks on, docked Properties body is 38-39 px tall for every element.
- Scenario: edit in the box is an override (alternatives values n:11 demands), Base node unchanged, undo clears. Tables Junctions shows 210 after a 60 category. Builder's demand-rows harness 23/23, but it asserts neither the box size nor Tab.
- Method: my own scripts under scratchpad/perry; base tree via git archive; Playwright mouse.click on a node while a dock is open lands in the wrong place (map shifts).
- NOT CHECKED: mutation of harnesses; Settings/Library boxes; RTL; docked box following another junction.

# Perry, feat/gis-background f682e400c, 2026-10-29 night (Task 720 GIS background layers)
- OBSERVED (real Chromium, 1400x900 and 390x844 touch, Fotobi as a lat/lon file, real servers): World_Imagery MapServer (tiled, /tile/18/...), terrestris WMS (OSM-WMS, GetMap EPSG:3857) and an XYZ OSM layer each draw (12 tiles PC, 8 phone); opacity 0.3 and Draw off reach the layer; Remove empties tiles and credit; reload restores all (also the off one and the opacity); five bad addresses each give a plain message, a dead host is named once. Builder's harness 63/63 here. No page errors.
- OBSERVED: credit line runs together ("© OpenStreetMap contributorsSource: Esri...") with no separator, and with three layers it grows over the status bar's Longitude cell on PC.
- OBSERVED: Server address box is about 72 px wide (PC and phone), the kind dropdown cuts "Tile URL ({z}/{x}/{"; the layer rows show a tick, a number and Remove with no visible words for Draw/Opacity (aria-label only).
- OBSERVED: opening a project holding a layer sends requests to its server at once (reload test), so "Nothing is sent before you add one" (Settings note) is not true for an opened file; the privacy paragraph and CLAUDE.md say so honestly.
- NOT CHECKED: mutation of the harness; WMS registration by eye (harness measures tile boxes against the street tiles); unlocatable project message; Dark theme; a CORS-less real server.

# Perry, box-design 7de287871 (round 4), 2026-10-29 evening
- OBSERVED (real Chromium; 1400x900 mouse, 390x844 and 360x740 touch; Net1): Properties on node 22 opens two columns at all three sizes, 19 rows, no name over its value, no stacking; a docked Properties has a 240 px floor and holds two columns there. Contour plot, Fire flow, Criticality, Find and replace, Settings are two columns on the phone with no overlap and no text past the box edge; Contour's first row reads "Show plot".
- OBSERVED: Settings corner grip on the phone is 28 px at the box corner and a real touch drag shrinks the box (352x620 to 292x540). A first attempt failed only because my script had clicked every section header and opened the theme picker.
- OBSERVED: the flyout's left-edge handle (19 px phone, 8 px PC) overlaps no text or control; text starts 2 px (Properties, 360) to 4 px (Contour, 390) clear of it.
- OBSERVED: touch tap on a Text opens Properties at centre, either end, and 6 px above the words; 12 px below does not. Master opens it at centre and ends too, fails 6 px above.
- OBSERVED, not caused by round 4 (the code is older): on a phone, releasing a finger after dragging the flyout's edge tucks the flyout away (dockTuckLater, no hover on touch).
- Method: scripts in scratchpad/perry; the box-phone4 harness exists and I did not rely on it. NOT CHECKED: left-docked box handle, mutation of the harness, Properties for non-junction elements, other languages (only English "Show plot" changed).

## 2026-10-30 feat/gis-background round 2 (Task 720), HEAD 82be219db
- OBSERVED: builder's harness 81/81 passes on this tree. My own run against real Esri World Imagery and terrestris OSM-WMS, PC 1400x900 and phone 390x844: Map > Add layer... opens Settings at the layer controls, focus in Kind of server, option reads "ArcGIS REST (MapServer)"; both layers draw; reopen asks first and sends 0 requests before answer; Draw them redraws; Remove then pan sends 0. No layout overflow after box-design merge. Screenshots perry-gis2-*.png.
- OBSERVED: privacy.php says five features, but dev docs/UsageReport comment/third_party_request_check still say four (non-visitor). Summary says "other four ask first", detail says "three ask first" (layer starts on add): reads consistent enough.
- Not checked: disabled Add layer... row on an unplaced project (explanation?), how it looks to the eye beyond screenshots.
## 2026-10-30 -- box-design round 5 (b1c19252c, 36fa47163)
OBSERVED (re-verify before citing): builder's box-phone5 harness passes 54/54 in this worktree. My own touch-event runs
(390x844, 360x740, PC 1200x800; CDP touch drags) agree: rotate row full width under Angle, pill 4x32 on transparent 19px(phone)/8px(PC)
strip, half-height flyout (422/370 px = 50%), bottom pill drag +200 -> taller and stays open 3.5 s, side drag stays open 4 s, no :hover stuck.
Harness blind spot: part A (Text) runs WITHOUT EC_DEFAULT_DOCKS, so it measures a floating popup, not the docked half-height flyout.
With docks on, Text flyout is 50% high, rotate row fine, bottom pill overlaps body by ~1px only.
Tapping empty map tucks the flyout (existing behaviour). Node 31 (Net1, y~774 at 390x844) would not select by touch, tucks flyout; cause not found, not shown to be this branch.
Screens: _panel/www/img/perry5-*.png. Scripts in session scratchpad perry5*.js.
# Perry, feat/dxf-import e3b6c3e00, 2026-10-29 (Task 772 slice 1, DXF network import)
- OBSERVED (real Chromium, menu route): Net1, Net3, lat/lon Net3 export to DXF and import back with all nodes and links, same IDs, types, ends, elevations, demands, diameters, lengths, roughness. Customers not exercised in my run (the branch harness does).
- OBSERVED: lat/lon Net3 comes back as a projected project (EPSG:32610 UTM, metres), not geographic; map shows OSM attribution; node positions differ in stored x,y by design. Receipt does not mention the change of system.
- OBSERVED: Net3 closed pipe 330 and closed pump 10 come back OPEN (receipt says only "pipe status" in the generic line). Net1 Calculate after import: N10 39.0 psi vs 127.54, pump flow 3865 vs 1866 gpm (pump 9 lost its curve, solves as a pipe). Stated in receipt but not that results will differ.
- OBSERVED: map Text items (Tank, Source, Pump on Net1), initial quality (_initQuality), label positions (lx, ly, lside), demand patterns, custom property _custom_date_installed are not carried; Text items, initial quality and custom properties are NOT in the receipt's "not held" sentence.
- OBSERVED: ezdxf (AC1015) add LINE on WALLS, save: exactly one extra receipt line, "(WALLS (1 LINE))", Net1 and Net3. Phone 390x844: File > Import > Network > DXF file reachable, receipt scrolls inside, OK visible, no sideways scroll.
- OBSERVED: only lang.ec.en.php carries the 28 new keys (other 26 files none); German page still worked in branch harness (fallback).
- Scratch scripts: scratchpad pv/ (lib.js, run1.js, run3.js).

## 2026-10-30 feat/dxf-import round 2 (commits through 1670095ec)
- OBSERVED: real Chrome, unstripped examples, export then import DXF. Net1 and Net1 DW and a scenario that closes pipe 111 give identical Calculate results (diff <1e-12). Net1-Scenarios s2 and s1 import as networks, receipt "The drawing has no BASE alternative. The alternative MAX_DAY_WITH_MAIN_BREAK was read." Harness dxf-roundtrip-calc 66/66.
- OBSERVED: Net2/Net3 raw (with patterns) and Net1-Scenarios s1/s2 (scenario demand multiplier 1.5) come back with DIFFERENT results; receipt lists patterns but never a scenario demand multiplier. Harness strips patterns and calcSets first, so it cannot see this.
- Not run: mutation of the reader fix.
# Perry, feat/starter-example 490a07194, 2026-10-28 (Task 823)
- OBSERVED (real Chromium, OSM on, US and SI): every pipe of Fire flow extension (Johnson City: W Main St/US 290, N Ave F, N Ave E, E Pecan Dr) and Community well and tank (Munday: N 10th and 9th Ave, W D and W B St) sits on a street. Pipes hidden to compare with the bare map. TANK-1 is mid-block between W E and W F St.
- OBSERVED MISSED: examples/Net1-Scenarios-SI.lwn tank N2 has bottomElev 850 (ft number, unconverted) beside elev 259.08 m. Page shows P=674.8 m at N23 (US file: ~85 psi), head 885 m. The scenario browser harness only compares ordering; si-example-equivalence-harness was repointed to the plain dev Net1 pair, so the shipped scenarios pair is unchecked.
- OBSERVED: both Net1 descriptions end the walkthrough sentence with "gpm.. " / "L/s.. " (double period). Net1 cards are ~600 px tall at 167 px width and stretch the whole bottom row.
- OBSERVED: Help guide entries "Open the Net1 example" (scn_example: type Max day / Larger main, comparison table; cmp notes) were written for one-scenario Net1; the only Net1 card now has Max day already.
- OBSERVED: starter-examples-harness passes (62/56/48 psi, 1,500 gpm at 54.6... residual, 5 pump changes on tank level). HYD-P 61.91 psi on screen. Browser-pass find/zoomfitlabels pass.
- OBSERVED: no reference to the removed cards in sw.php, sitemap, or the three landing sites (librewaternet editorial-review.md only mentions the two Basic examples in prose). Translated Net1/Net2/Net3/Elm/Valves descriptions still carry the old order (units first) and the old Net1 title.
- Shots: /tmp/claude-1000/-home-haws-webdev-hawsedc-com-engcalcs/3f74533f-715d-4c2a-a95d-24464ab34423/scratchpad/perry-starter/
- OBSERVED full run_harnesses.sh on 490a07194: 614/620 pass. FAIL alone and pass on master: settings-table-browser, settings-table-owner-browser, table-export-dialog-browser, menu-mnemonic, theme-design-browser (amber/green "Calcul-ation" cut, section 12 Scenario manager on Net1), node-size-cap-browser (ENOENT examples/Net1.lwn). All open the Net1 card and assume the old plain file. zoomfurniture 1 fail (bootstrap tooltip page error) also fails on master. find, zoomfitlabels pass.

## 2026-10-30 Perry: feat/native-quality (d9bf806c3), Task 733 quality phase

- OBSERVED: truth is the vendored EPANET 2.3.5 WASM (lpnEpanetRun for the reference; saved .hyd read back for the OVER path), independent of js/lpn-native-run.js. 106/106 pass.
- OBSERVED: 14 deliberate mutations of the quality code (wall, bulk, FIFO/LIFO swap, 2COMP, zero source, MASS /60, SETPOINT, CONCEN junction, qstep +1, age step, tank bulk rate, stagnant threshold, source pattern, initial tank quality) were each caught (2 to 87 failures). One mutation target was not unique and was skipped. File restored with git checkout.
- OBSERVED: worst quality-over-EPANET-hydraulics gap 1.4e-9 (tol 1e-8); tightest end-to-end is Net3 trace at 0.94 of its tolerance.
- OBSERVED: diff vs master is js/lpn-native-run.js plus dev/ only; nothing outside it calls lpnNativeRun or passes quality:true. native-eps-harness 126/126.

## 2026-10-30 feat/theme-of-day (HEAD ffc86361e), Task 824
- OBSERVED: all 7 days open in the right theme in real Chrome (EC_NOW), noon UTC boundary right for all 7 noons, real clock (Fri 10:05 UTC = Thursday = platinum) right. One data-theme write, first paint already in final theme: no flash.
- OBSERVED: System and Dark picks store "system"/"dark", survive reload and a later day.
- OBSERVED: menu-button-harness fails 28 checks under lpn_theme=rounded on this branch AND on master archive: Rounded draws the menu buttons as pills (999px radius) in a brighter blue (11,87,208). The harness asserts the Light-theme style. Intended Rounded look, not a visitor defect; the clock pin hides a harness assumption, not a bug.
- OBSERVED: Net1 legend overlaps the Tank label on a 390px phone in every theme (not theme related).
- SPECULATION: visitors who earlier chose System had the key removed, so they now see the day theme until they pick again.

## 2026-10-30 feat/gis-background round 3 (Task 720), HEAD 236c4ef85
- OBSERVED (real Chromium, 1400x900 and 390x844; real Esri World_Imagery MapServer + terrestris OSM-WMS): add draws (12/8 tiles per layer); reload of the saved project draws both with no dialog (only the browser's own beforeunload), no console error; a .lwn holding a layer opened by File > Open draws at once, no dialog; Remove both layers then pan/zoom and reload: 0 GIS requests; projects with no layer: 0 GIS requests. Add-layer form does not overflow on the phone.
- OBSERVED: privacy.php and lpn_gis_note no longer say "asks"/"agree"; but "only at an address that was typed in" and "the server whose address you typed" are untrue of a file someone else made (File > Open of a foreign .lwn contacts its server at once, measured).
- OBSERVED: Settings box reopens on the last section (Symbology) when Add layer... is not used; not a regression.
- NOT CHECKED: Dark theme, mutation of the harness, other languages (key text changed in English only, other files hold the English), CORS-less server.
## 2026-10-30 -- box-design round 6 (f5f92ff72, vs round 5 36fa47163)
OBSERVED (re-verify before citing; real Chromium touch emulation, Net1; 390x844, 360x740, PC 1400x900): Properties rows visible without scrolling
junction 8 -> 12 (390), 6 -> 11 (360); pipe 8 -> 13, 7 -> 11. Median pitch 41 -> 27 px (not 24: some rows are 28, wrapped labels 45), so "half as high" is about a third less. Inputs 24 px,
a finger tap at centre and +-9 px focuses the input, typed value takes (verified by reselecting the node). No clipped text, overlap or misaligned label in Properties, Find, Fire flow, Criticality.
OBSERVED MISSED (partly): the side pill's strip is 12 px (was 19) but a touch tap on the map beside the flyout is still eaten out to 14 px from the box edge (r5: 16 px); 8 px and 12 px beside do not act as a map tap. Mouse click at the same spot acts as a map tap. A touch drag starting 8 px outside the strip still resizes. Cause not found (not the element: elementFromPoint says canvas); Chromium touch handling, not shown to be this branch.
OBSERVED: dockH saved in lpn_dockbox; reload reopens at dragged height (672); 360x740 clamps to 621; 360x500 clamps to 381; landscape 740x360 gives 174. PC identical to r5 (pane grip, side drag).
Method: p*.js in session scratchpad perry6; base tree via git archive 36fa47163 symlinked node_modules. A tap on empty map tucks the flyout, a useful proxy for "was a map tap".

## 2026-10-30 -- box-design round 7 (606a749a3, 63a38fe95, 69bf45b31, vs round 6 7b62eb90b)
OBSERVED (re-verify before citing; real Chromium touch emulation, Net1 and Net3): the round-6 tree REPRODUCES Tom's crushed Settings names (name column 20 px at 360 wide, 41 px at 390, rows 100-124 px tall); round 7 gives 106-117 px, rows 20-30 px. Fixed after dropdown-to-Page, after reload and after Start fresh (Start fresh reopens a 352 px wide box at 360, fine).
OBSERVED MISSED (minor): at 360 wide the Settings pane still scrolls sideways 12 px (Symbology group, Customer: .lpn-set-part and column-head stick out 12 px); at 320 wide 4 px (a text input). Same 12 px in round 6. No overflow at 390. box-phone7 does not measure it.
OBSERVED: full-height flyouts leave a 92 px strip of map at 390 (83 at 360, 55 at 320). On Net1 after tapping J22 only 2-3 elements stay tappable; box-phone6 had to reload Net1 between its element taps for this reason. Dragging the bottom pill up works at 390x844, 360x740/640, 340, 330, and survives reload.
OBSERVED MISSED: bottom pill drag up does nothing at 320x640 and 320x700 (works at 320x844). Cause not found.
OBSERVED: PC 1366x768 and landscape 844x390 identical to round 6. Find, Fire flow, Criticality open 382 px wide, full height on a 390 phone (cover whole map; not changed by this round).
Harness edits: box-phone5/6 dropped the "map stays visible under the box" check, replaced by a shorter-than-default check; no other check weakened. box-phone 38 px -> 23-32 px matches round 6.
Harnesses re-run green: box-phone7 14, box-phone6 67, box-phone5 52, box-phone 17, settings-phone-jump 104, settings-phone-width 24.
Method: probe*.js in session scratchpad perry7; base tree via git archive 7b62eb90b. Shots: _panel/www/img/perry7-*.png.

## 2026-10-30 -- box-design round 8 (55a756466, 0ab6ce3f5 vs 42dbd7128)
OBSERVED (re-verify before citing; real Chromium, Net1/Net3, 390/360/320 touch + 1280 PC): Close in the Select area help hides only the bubble, mode stays on, a window drag then selects (18 on Net1 phone, 25/212 on PC); 390 Net3 and 320 windows selected 0 (my window clamped to a clipped network, not a Close defect). Mode is left by the tool button/Esc only now.
OBSERVED MISSED (moderate): Properties shrinks to 80 px freely, no page sideways scroll, close button stays. But below ~130 px every value is pushed out of sight (inside-box sideways scroll, 0 of 13 inputs in view at 120/100/80); header title overlaps buttons below ~150; at 120 and under the dock/float/help buttons slip off the left edge. 150 px is usable (values truncate "10..."). Net3 shows 17-82 px of in-box sideways scroll from 180 px.
OBSERVED PRE-EXISTING (same on master): on a phone, Properties docked -> tap Float gives a 382 px wide floating box at left 113, so its right 105 px incl. Close, dock and help buttons are off screen; no touch grip. Not caused by round 8.
OBSERVED: settings-fit 17/18 fails on PC 580 px narrowing (gap above name line 0 vs 2 px below); phone passes. Invisible to Tom. box-narrow 22/22, phone-select 20/20, phone-dock 22/22, small-screen pass.
Method: probes in session scratchpad p8probe; shots _panel/www/img/perry8-*.png.

## 2026-10-30 -- box-design round 8b (efb086597)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, 390/320 touch docked + floated, 1280 PC floating, 180..80 px): every Properties value inside the box, 0 sideways scroll (page or body), 4 of 4 header buttons inside, at every width; Float on phone lands wholly on screen (l 4, r 386 / 316), has a 28 px grip, finger shrinks it to ~100 px with all values visible. Round-8 defect 1 and 2 FIXED.
OBSERVED MISSED (minor, visual): the Properties title is not kept clear of the header buttons: title text right edge is 701 px against button left edges 695 (150 px wide), 645 (100), 625 (80), so "Properties" is drawn over the buttons from 150 down (screenshots perry8b-phone-docked-80/150, float-shrunk). The harness titleOverlap check reads 0, so it is blind to this. Stacked rows: the ID value "10" collides with the "From" label at 80-150 px.
OBSERVED MISSED: Find and Fire flow (not fixed by this round) at 100/80 px: no input visible (0 of 5, 0 of 7), 2-3 header buttons off the box; at 150 px 2 buttons off. 200 px and up fine. Phone default widths 382/312 fine, 28 px grip present.
OBSERVED: harnesses green: box-narrow 148/148, settings-phone-width 24/24, box-phone7 26/26.
Method: p8probe/sweep2.js, ff.js, ti.js; shots _panel/www/img/perry8b-*.png.

## 2026-10-30 -- box-design round 8c (87c9abd0a)
OBSERVED (re-verify before citing; Chromium, Net1): Find, Fire flow, Properties at 150/100/80 px (PC floating; Properties also phone docked): every input and every header button incl. Close inside the box, no page or body sideways scroll, no text drawn over an input, stacked ID/From rows clear. Title is hidden at narrow widths, not overlapping (screenshots). Default widths two columns (PC 500, phone 273). 8b defects 1-3 FIXED.
OBSERVED (minor): a finger drag on the phone Find/Fire flow grip goes to 70 px, below the 80 px floor, with 5-9 px in-box sideways scroll; one Find text input shows "Everythin" clipped at 100 px (clip, not scroll). My title-overlap range metric is unreliable under ellipsis; judged by eye.
Method: p8probe/c.js, d.js; shots perry8c-*.png.

# Perry, feat/dxf-import round 3 a970103df, 2026-10-30 (embedded .inp sections)
- OBSERVED (real Chrome): dxf-roundtrip-calc-harness 107/107. My own runs: Net3, Net2, Net1 Base, Net1-Scenarios s1 (Max day) and Net3-Novato lat/lon export then import: heads and flows identical (diff 0); patterns, controls, rules counts match; s1 comes back with Demand Multiplier 1.5. Receipt line "The EPANET sections embedded in the drawing were read: ..." true on desktop and phone width. Export with the layer removed imports with no sections line (0 patterns). Pipe diameter edited to 777 with ezdxf wins on import.
- OBSERVED: ezdxf 1.4.5 recover + audit: 0 errors on all five exports. Layer C-WATR-EPANET-INP, white, plot flag 0, not frozen.
- OBSERVED MISSED (minor): the text column starts at the network's right edge + 10, not clear of the read-me, whose lines are up to 321 characters. On any network under ~290 units wide (all the grid examples) the read-me runs through the first piece of text at the same height. Real-scale and lat/lon projects unaffected.
- OBSERVED: layer name fields are 6 and 3 characters (EPANET, INP); every other layer here uses 4-character fields (MODL, RDME, NODE, BASE).
- Images: ~/webdev/worktrees/_panel/www/img/dxf3-net3.png and dxf3-net3-zoom.png. Not run: EPS comparison of my own (relied on the harness, checked it runs).

# Perry, feat/dxf-import round 4 8be06eefb, 2026-10-30 (wrapped MTEXT, one EPANET text, header)
- OBSERVED (real Chrome, examples unedited): Net1, Net2, Net3, Net1-Scenarios Max day export then import: heads diff 0, flows diff 0, patterns/controls/rules/curves/section line counts identical; header text appears in no imported field. A Net3 with a 2518-char .inp line, `\P`, braces, backslashes, ñ and Chinese in a comment and a pattern ID, and a project name with `{x} \P 中文` comes back byte-identical (comment-only `;` lines in a section are dropped on import, round-3 behaviour, not checked against a plain .inp import).
- OBSERVED: ezdxf 1.4.5 recover: 0 errors, one EPANET MTEXT (36 chunks on the nasty file, none over 250) with one group 41 = 80 on all four; read-me too. Layer unfrozen, plot 0.
- OBSERVED: text moved, layer frozen, layer off+locked, ezdxf resave, user-edited width/height/rotation, header deleted, header and BEGIN deleted, a note typed above the header, two-part reversed pieces on C-WATR-MODL-EPAN: all give the sections back. Re-layered text, and a round-3 file on the OLD layer name C-WATR-EPANET-INP (renamed in 3dbae68e1), give nothing back; the receipt names the layers not read.
- OBSERVED: mutation (header strip removed from the reader) turns dxf-import-reader-harness red (2 FAIL); restored the file.
- OBSERVED: Net3 sections text is ~98 wrapped lines = ~163 units tall against a 31-unit network; Net1 and Net2 ~157 and ~213 against 80 and 83. Read-me bottom is 3 to 4 units above the network top at a 0.9-per-character estimate.
- Scratch: scratchpad/p4 (rt.js, var.js, mk.py, aud.py).

## 2026-10-31 -- box-design round 9 (79f765c61)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, PC 1366x768 mouse, phone 390x844 touch, docks on): box-round9 harness 118/118. Labels one line with ellipsis in Properties, multi, Find, Fire flow; multi-selection sections do not overlap, share one divider, mouse and finger drag it; Find is sheet style with divider at natural width. First open: single Properties cuts 1/14..4/23 labels (the unit-bearing ones), multi cuts 13/69 (Net1) and 21/50 (Net3, 42%), multi Label column 85 px vs 161 single.
OBSERVED MISSED: Fire flow RESULTS columns cannot be dragged by finger: grip code listens to mousedown only, grip is 4 px wide; phone drag changed nothing. PC drag works and is stored in lpn_rptcols.
OBSERVED MISSED (minor): Fire flow control label "Lowest system pressure allowed (psi)?" is cut at first open with no tip (PC and phone); the harness flags cutNoTitle 5 and passes anyway because it asserts only for Properties.
OBSERVED PRE-EXISTING (same on master): phone, docked Properties, a finger divider drag ends and the flyout retracts ~200 ms later; the next drag then pans the map. May be a CDP-touch artifact.
Method: scratchpad p9 (fit, ff, multi, find, mp*.js); shots _panel/www/img/perry9-*.png.

## 2026-10-31 -- box-design round 9b (e2a7bf8fd)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, PC mouse, phone touch, docks on): all four round-9 findings FIXED. Phone finger drag of a Fire flow result column: 66 -> 126 px, stored `lpn_rptcols` 8.78 em, squeeze to 29 px; PC mouse 71 -> 151 still fine. Multi first Label column 153-165 px vs single 154-161 (was 85-124), cut labels 3-5 (was 13-21), `?` markers present as in single. Cut Fire flow control label has its full tip at rest (my first reading missed it: an armed tip sits in data-bs-original-title, not title). Phone docked Properties stays after a finger divider drag; four successive drags moved the divider (153->98->190->156->207). PC multi divider drags 154->94->194, 165->105->205.
Method: scratchpad p9 (ff, multi, fit, mp, mp4, tips, find); shots perry9b-*.png. LESSON: read data-bs-original-title as well as title when checking tips.

## 2026-10-31 -- box-design round 10 (b8e1956f7)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, PC 1366x900, phone 390x844 touch): box-round9 harness 153/153 and sheet-coverage 112/112 pass; my own sweep of Properties, Find, Fire flow, Criticality, Demand scaling, Scenario comparison, Calibration, Full report, Libraries sections, Settings, New project, CRS chooser, Convert as, Export tables found no ellipsis on any name, no heading band, no sideways scroll, Find buttons and help reaching both edges (L0 R0) on PC and phone. Phone tap on a divider-covered radio or checkbox still toggles it.
OBSERVED MISSED: Settings names the column cuts (14 at PC default on Net1, 26 on phone) carry no tip with the full name: real hover over "Snap leader lines to set angles" gives nothing; over a `?` row it gives the explanation, not the name. Cause: the Settings name cell is a plain span in a label, not `.lpn-set-name`, so the tip delegation never arms it. The labels harness passes because it checks only the Labels tables and dispatches a synthetic event.
OBSERVED: Convert as rounding is now two stacked lists (Round converted values, then Suffix), no longer the two side-by-side columns Tom asked for 2026-09-23 (R-217); the box is taller.
OBSERVED: Settings still `.lpn-set-row` not `.lpn-sheet`: no ruled cells; Fire flow/Criticality/Demand scaling number inputs fill the Value cell (Task 828 text says sized to content).
Method: scratchpad/perry probe*.js; shots _panel/www/img/perry10-*.png.

## 2026-10-31 -- box-design round 11 (71e8c3123)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, PC 1366x900 mouse, phone 390x844 CDP touch): sheet-coverage 153/153 and box-spreadsheet 41/41 pass; my own probes agree with them on the headline items. Convert as: opens, drags by title, resizes by corner (PC mouse, phone finger), second divider (Round to | Suffix) drags and moves all four rows equally (mouse and finger), first-column dividers drag. Chooser: opens above Convert as, drags, resizes, last-row divider drags (mouse and finger), Esc closes only the chooser. New project: dragging the divider right or left leaves the width at 337 px. No Label cut in any sheet box at opening width on PC, Net1 and Net3 (16 openers scanned); phone Contour on Net3 cuts "Ground between nodes from Mapbox".
OBSERVED MISSED: 11c's nowrap on every `.lpn-pane-table tbody td` also hits the PRINT tables, defeating the `overflow-wrap: anywhere` last resort: pane-print-cell-wrap-harness fails 2 (an overlong value no longer wraps, it is clipped at 54.7 px) and passes 42/42 at base 71ee9394f.
OBSERVED: chooser opening width follows its list (Net1 871 px, Net3 from Convert as 411 px with the list scrolling sideways by 153 px, from New project 567 px). New project: Friction method select shows "Hazen-Willia..." on PC (122 px) but whole on phone; box not movable or resizable. Convert as at 1366x900: body scrolls at first open, closing note cut mid-line.
SPECULATION: Tom's "Controls columns are not sizeable" probably is not the Controls/Rules entries (one Description row each, text input unaffected); curve point table columns are the other candidate.
Method: scratchpad conv.js crs2.js ph.js cut.js np.js td.js; shots _panel/www/img/perry11-*.png.

## 2026-11-01 -- box-design round 12 (867b6ace9)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, PC 1366 mouse, phone 390 touch, en/es): (1) Settings > Units with the real Spanish "Pie topografico de EE. UU." text: no row overlaps at 600, 440 and 390 px; value clipped with ellipsis and tip at 440. (2) Settings resize, real mouse drag of the floating corner and the docked grip, Spanish: section stays at the top on box-design (docked exact; floating drifts up to 72 px at 168 px wide, still visible); on parent 59c58df9a AND on master the section scrolls off (1724..3953 px, master 5883..24927). So not a regression from master; both lose it, round 12 fixes it. (3) Scenario manager: Scenario column drags 183 -> 28 px, ellipsis, full name in tip (real hover shows it); heading wraps "Sc/en-/ari/o". (4) Libraries: intros gone, tip on the `?` opens on click (not hover) with the intro text; the heading is a Bootstrap-default blue (13,110,253) underlined bold link, not an --ec token and unlike any other heading; the `?` itself does not open the manual, the heading does, to the whole Libraries entry. Patterns heading also became a link.
OBSERVED: the four new harnesses fail on the parent commit (units-wrap 12/16, library 4 FAIL + crash, scenario 3/5, resize 5/16). The units-wrap harness does not detect the overlap itself on the parent (no overlap reported), only the missing ellipsis styling.
OBSERVED: pane-print-cell-wrap-harness 42/42 at HEAD.
Method: scratchpad perry12 (u1 r2 s3 l4 l5 l6 ph t3 .js); shots _panel/www/img/box12-*.png.

## 2026-11-01 -- box-design round 12c (c81d316da)
OBSERVED (re-verify before citing; Chromium, Net1/Net3, PC 1366 mouse, phone 390 touch, en/es): CONFIRMED. No text-overflow ellipsis remains on any scanned box row (Settings whole box, Scenario manager, Find, Contour, Fire flow, Libraries x6 sections, Properties, New project, Convert as); cut text clips plain; overlaps/clips scan identical to base 1e452bc44 apart from the ellipsis. Left in place: Settings theme-button name (.lpn-theme-btn-name), Reports .lpn-rpt-trunc, box title bars, dock tab titles, tsb title, GIS credit.
OBSERVED: Libraries Curves/Pipe types/Fittings ?: no title, aria "User manual: <heading>"; real click (PC) and touchscreen tap (phone) open the manual with that entry's top at the pane top (hash #guide/term-lpn_guide_lib_*), entry text = old intro keys in order, en and es; User-Manual.php?chapter=libraries shows the three entries en/es. Patterns/Controls/Rules keep their heading tip. user-guide map/menus/tables/using/library/boxes/harness all pass.
OBSERVED: HEAD harnesses fail on base code (library 3+ FAIL and crash, scenario 3/5, units-wrap es FAILs, sheet-style 85/86).
SPECULATION: the ? is 14x20 px, a small finger target on a phone (tap landed in my probe).
Method: scratchpad perry12c q.js scan2.js scan3.js tip.js; shots _panel/www/img/box12c-*.png.

## 2026-11-01 -- feat/wtg-page-export (Task 749), one-click export (275d49f99)
OBSERVED (re-verify before citing): wtg-export-harness all passed; wtg-page-export-harness 54/54; wtg-page-export-browser-harness all passed (Net3: box opens first, no file chooser, one Net3.wtg.zip holding .wtg + .wtg.sqlite, integrity ok, 220 live elements, template fetched only at Export, same-origin only, no new device storage).
OBSERVED: template decompressed (6 MB sqlite, 65 KB .wtg): no author names, paths, machine names, project notes in text or table cells; HMISelectionSet and logical-control tables empty; ProjectOptions Title/Company/Engineer/Notes blank.
OBSERVED: valve rows are inserted by build_wtg_template.js defaultRow() from column DEFAULT clauses; one row per table, no WaterGEMS has ever opened them (doc says so itself).
OBSERVED: fact-check URLs on communities.bentley.com now 301 to bentleysystems.service-now.com; two of three titles resolve (water quality, pressure-dependent demand), the energy-cost URL redirects to the community root (dead).
OBSERVED: the export zip holds only the two project files; the CC BY credit is on screen in the receipt, not inside the zip.
Method: scratchpad t/ (decompressed template), br.txt.

## 2026-11-01 -- feat/native-wire, Task 733 slice 7 (bb5c8ab02)
OBSERVED (re-verify before citing; Chromium, Net1/Net3/n600 fixture): built-in solver ticked, Calculate runs the loop (engine native, 25 frames, no EPANET banner) on Net1 and Net3; unticked EPANET runs. native-wire-harness 50/50.
OBSERVED: Net3 native vs EPANET, 25 frames: junction heads within 2.4e-4 m, flows 3e-5, tank levels 1.2e-4 m, trace quality 0.10; status words identical. BUT in the frames: reservoir pressure 67.06 / 50.90 native vs 0 EPANET; a running pump's velocity 1.82 native vs 0 EPANET; a closed pump or closed pipe headloss -60.96 / -31.70 native vs 0 EPANET (steady native solver, same as before the branch; the Tables pane can show them).
OBSERVED: Net1 chemical native: notice shows once ("The built-in solver does not report reaction rates..."), not repeated on rerun, drawn over the map-tool hint line; frames carry no link rates.
OBSERVED: refused case (control on reservoir Lake, link 330): runs in EPANET, status "...does not run this simulation for: 330." Bare link id.
OBSERVED: 600-junction/1000-link n600 fixture with 24 h clock, no tanks: native run blocks the page 6.8 s (age quality 7.0 s); EPANET 1.2 s. No progress shown.
OBSERVED: scenario comparison still always uses EPANET for a period (scenarioCompareRunsPeriod); fire flow/criticality/demand scaling use engineFor() (steady, native when engine setting native) unchanged by the branch.
Method: scratchpad perry733 (a..i.js).

## 2026-11-01 -- feat/native-wire full pre-review (5de3fd208)
OBSERVED (re-verify before citing; Chromium, Net1/Net3/Valve types/arsenic MSX example, PC 1366 and phone 390x844): CONFIRMED in the real page: Net3 at demand x1.5, 25 frames, native vs EPANET: heads 2e-6 m, flows 4e-8, levels 5e-7, status words and every "Balanced after N trials" line identical. Net1 and Net3 at x1: same. Arsenic example and Net1 with a .msx attached: native vs EPANET species within 1e-14 (arsenic) and 6e-5 (Net1), MSX report and mass balance equal. Run report row greyed on an empty project, enabled on an opened example; phone box fits (382 px, text scrolls). Harnesses pass: native-wire-browser, run-report-box, native-msx(76), native-msx-report, native-report(22), native-valve, native-wire, native-pbv-gpv, native-analysis-wire, native-eps (255 passed, the 3 named GAPs), run-report-units, msx-run, native-eps-examples.
OBSERVED MISSED: the built-in run report ignores the project's reporting units. On every US example it prints "Tank 2 is filling at 36.58 m" and "Hydraulic Flow Balance (L/s)" where EPANET prints "120.00 ft" and "(gpm)"; same on a single-instant solve (Valve types) and on the m3/h arsenic example. This is Tom's own 2026-10-11 complaint (m minutes or metres, flow in L/s) returning under the built-in solver. Also: no "Water Quality Mass Balance" block for a chemical or trace run (plan line 482 says so; Tom was told "line for line"), and "Water Quality Tolerance ... 0.01 %" lacks EPANET's " from" on a trace run.
OBSERVED MISSED: stale English: lpn_notes_1_def ("such as one that uses EPANET-MSX, is always solved by the EPANET solver") and lpn_settings_engine_native_tip ("unless the network uses EPANET-MSX or another feature that only the EPANET solver runs") are false now; lpn_file_import_msx_tip / lpn_result_msx_tip still say the EPANET-MSX engine computes it. Plan table says 2COMP and LIFO tanks fall back; later commit runs them.
OBSERVED: single-instant solve now stops at EPANET's trial: heads at default Accuracy 0.001 are 0.24 mm off a 1e-5 solve, equal to EPANET's own looseness; speed on n600 steady unchanged vs master (113-125 ms vs 114-115). Branch is 19 commits behind master; trial merge conflicts only in this journal.
Method: scratchpad p733 (a..n.js).
## 2026-11-01 -- feat/alternative-import (c8be0f791), Task 814 port
OBSERVED (re-verify before citing; Chromium headless, PC 1600 and phone 320 viewport, Net3 + Peak hour naming a shared Physical alternative): import-alternative-browser-harness 39/39 passes. My own probe: the question lists Physical and Active topology, name box sits directly under "A new alternative" in each group, the shared label reads "Shared pipes, also used by Off peak, Fire A, Fire B and others (2)", Cancel says "Nothing was changed.". At 320 px the box is 16..304 px, no sideways page scroll, text wraps, the body scrolls and Import/Cancel stay pinned. Both old findings (name box position, own-label false when shared) hold.
OBSERVED: stylesheet adds only four `.lpn-dlg-*` rules (5 lines), no duplicate or conflicting rule; adhoc_style_check counts unchanged from baseline. One inline `label.style.display='block'` in askImportAlternatives (not counted, a class would be tidier).
OBSERVED MISSED (judgement): the build report and Tom's answer say the question is asked only when the open scenario names an alternative the file would touch; the code (importAltAsk) asks whenever Basic mode is off and the scenario is not Base, and harness A1 confirms it asks for a scenario that names none.
Method: scratchpad probe.js probe3.js; shots q-320.png q-1600.png.

## 2026-11-02 -- feat/native-wire, after Tom's browser pass (a18782092)
OBSERVED (re-verify before citing; Chromium, Net3, a 2-pipe steady and a 6 h .inp, arsenic MSX example): CONFIRMED toggle re-run (Net3 tick/untick, steady project too), banner "Looped Network built-in solver" vs EPANET's, row/title "Solver (run)", Settings has a Solver sub-heading holding the tick and Recalculate. native-solver-toggle-browser-harness passes 19/19 and FAILS 6 when the engine is dropped from the change check (it has teeth). native-refusal-harness 99/99. Arsenic native vs EPANET: species within 3e-15 over 1125 values; report now in ft/gpm and carries the Mass Balance blocks (both earlier MISSEDs fixed).
OBSERVED MISSED: the gap Tom named is not gone. EPANET chosen (the default) and EPANET cannot run the period: page still shows one instant with "The built-in solver shows this network at 0:00 only... Connect to the internet to download the EPANET solver" (driven by stubbing lpnEpanetRun to reject). Same family: lpn_engine_needed_failed(_why) say "this network can only be solved by [the EPANET solver]", false now. Checkbox label "Use the built-in solver when possible" still implies a fallback. lpn_engine_failed "Showing the built-in solver instead" is fine for steady.
OBSERVED: a control that cuts J2 off at 2:00: EPANET gives head -3,395,437 m; built-in stops with "These nodes have no path... The built-in solver stopped at 2:00..." (good). Tip says "runs every network the page builds" -- overstated by that case.
SPECULATION: report line "Input Data File ... temp.inp" is not the project's name (not checked against EPANET's).
Method: scratchpad p2 (a..h.js).

## 2026-11-03 feat/wtg-page-export (59538e531), Task 749, checked 2026-11-03
OBSERVED: browser export in Chromium: Net2, Net3 and wtg-export-parts.inp each download one .zip and the receipt lists what was left out; Net1 is refused by name (pump 9 has no three-point curve), no file. Browser harness and the three wtg Node harnesses pass.
OBSERVED: a project stating Quality Age plus a 0:30 quality time step exports with no mention of the step (box and receipt list only positions); js/lpn-wtg-export.js plan() has no check for it, dev/wtg-export.md lists it as not written.
OBSERVED: keys lpn_wtg_export_lost_emitters and ..._lost_pump_speed_pattern are never emitted by plan() now; stale comments looped-network.js:54788-54789 (still say "saved project").
OBSERVED: no Bentley letter/decompile text in shipped code; only licence-line comments and the harness guard. Candidate writers run only under opts.candidate, which the page never passes.
SPECULATION: the Net1 refusal may surprise Tom, who named Net1 to test; wording is honest.

## 2026-11-08 feat/assembly round 3 (d5be0d6c8, 77321abd5)
- OBSERVED: Pump+ and Valve+ toolbar icon plus are now the same path (M19 0V10M14 5H24); renders match v3 pictures. Map symbols carry no plus (harness + code).
- OBSERVED: Valve+ tip sentence 1 exact in lang.ec.en.php.
- OBSERVED (real Chrome, blank project, pipe drawn at angle, Pump+/Valve+ placed on it): upstream label always on the upstream side, downstream on the downstream side, for 0/20/90/180/200/270 deg; never overlaps the symbol; no leader on U/D; labels stay within ~60 px of the point at every zoom.
- OBSERVED DEFECT: at 45 and 135 deg the upstream label sits across the pipe's own line (135: pipe strikes through "Qb=0.0"). Candidates ignore the pipe direction on diagonals.
- OBSERVED: on Net1 vertical pipe, zoomed out, the one-line (inline) U label stretches left of the point, 23 px away, no leader; acceptable but wide.
- NOT DONE: label setting with one value vs four (my fixture did not load; labels stayed default); Recalculate off; save-reopen; Explode by hand. Harnesses pump-plus, valve-plus, pump-plus-drag-browser (23/23) pass.
- Method note: Pump+ placed on pipe via click at SVG path midpoint; label boxes via getBoundingClientRect.
- OBSERVED (CC, 2026-11-08): the 45/135 defect was fixed in 3e0e73295 with a 15-degree angle sweep harness; not re-reviewed.

## 2026-11-09 feat/assembly round 4 + Well slice 1 (82d965b73..b30b60829)
- OBSERVED (re-verify): harnesses pass: assembly-link-labels-browser 20/20, pump-plus-drag-browser 27/27, well-harness, virtual-pipe 38, pump-plus-harness.
- OBSERVED: Pump+ tip sentence 1 correct; link labels P1/V1 and well V2/P2 drawn on Net1; pipes join U/D (harness).
- OBSERVED DEFECT: Well with defaults (no curves) solves to Q=55,165,528 gpm in EPANET and 26,576,604,447 gpm in built-in; nothing says why.
- OBSERVED DEFECT: Properties box of a Pump+/Valve+/Well is titled "Properties: Text" (propsBoxTitleText falls through for currentPopup.kind 'assembly'; since 11-06).
- Method: scratchpad perry.js perry2.js; pictures in _panel/www/img/pump-plus/*-v4.png.


## 2026-11-09 feat/label-open-side round 4 (5bba9cc8f), Task 812
OBSERVED (re-verify; real Chromium, master fba145651 = merge-base vs branch, Novato 1920x1000 at Tom's fields, labelMaxWidth blank; probe in scratchpad p/):
- N161 hidden on master at 9.25 and 9.5 notches (about N163); branch shows it at all 56 notches swept 7-11; "Q=7565.7" is L179, and on branch it is shown at 9.25, 9.5, 9.75, 10 (master lacked it at 9.0 to 9.0); only 8.75 loses L179 (master had both). The trade is real only at one in-between zoom.
- Novato full labels 14 notches: values up at 12 of 14 (+3..+64), down 9 at notch 13; leaders +20-30% (58->71 at 0, 60->89 at 4). Median leader length unchanged or shorter, max unchanged. Labels lost that master showed: 5-11 pipe labels at every notch, plus N20 (notches 1, 4), N247 (8).
- Pipes alone (node labels off), 56 notches 1-12: branch differs from master in 2 views, +2 leaders over 1730. L181 already had a leader on master at 3,4,6,7,9; L185 leaderless at 4.5-9 on both; L233 same. The round's pipe-label work does not change this view.
- Leader through another label (bbox audit, may over-count): Novato branch has new cases at notches 0,3,4,5,8,12 (N139 over N141, N229 over L261 ...); master also has 0-4 per view.
- n600 1920 notch 9: 367 -> 510 leaders on 542 labels. n600 phone: 77 -> 145 at notch 9.
- Net1, Net3 phone: no new overlaps; Net3 phone notch 6 swaps L330 for NRiver.
- NOT DONE: mutation test of harness; Tom's own window size; a fixed fit scale for non-Novato scenes (fit differs between trees, Net1 notch 12 not comparable).

## 2026-11-09 night feat/assembly round 5 (6af7fa10d), Task 822
- OBSERVED (re-verify; real Chromium, Net1; probes in scratchpad pp/): plain Net1 and Net3 label text, leaders and overlaps byte-identical to master (no leak). assembly-sections-browser 12/12, assembly-link-labels-browser 22/22; well-tee, well, virtual-pipe 47, sections, pump-plus, valve-plus node harnesses pass.
- OBSERVED: Pump+/Valve+ link labels read "LP1 Q=1230.0" / "LV1 Q=172.8 V=4.4"; no vertical/level leader and none through a label at 6 zoom steps for a horizontal and a vertical pipe.
- OBSERVED DEFECT (small): at the fit view LP1 overlaps the rotated L110 label (14x14 px) on desktop and phone; nV1U/nV1D boxes overlap 6x17 px at every zoom (ink does not touch).
- OBSERVED: Well with no curves now refused by name ("These wells need a drawdown curve and a pump head curve") and the whole Net1 loses its results while the banner stands. With C1 headloss + C2 pump chosen, ground 690, static 590: tank full gives W1B 0 and pump flow 729.6 gpm into the system, EPANET = built-in to 0.1 gpm. Changing ground 0 -> 690 leaves static at -100 (absolute, independent).
- OBSERVED: drag moves all four nodes; .inp export writes W1T 690, virtual W1B 0.01 x 18 in (widest), ;VIRTUAL and ;ASSEMBLY comments; reimport as new project returns a Well, same flows. Length 0 on a pipe shows "Virtual pipe (length = 0)", V 0.0.
- NOT DONE: DEM fill (needs Mapbox), mutation test of harnesses, light/dark pictures of every state.

## 2026-11-10 feat/label-open-side round 5 (76fbb64b9), Task 812
OBSERVED (re-verify; real Chromium, master bff7bd03e vs branch, identical scale forced by injecting the saved view {s,cx,-cy} from master's fit; counter in scratchpad q/):
- Pipe fields shown, master->branch: Novato desktop notch 9 115->137, 11 107->132; n600 notch 9 334->360; Net3 notch 9 57->74. Pipe labels hidden down (Novato 9: 20->17). Leadered-but-shed pipe labels Novato 9: 16->11, 11: 10->6; still 7-11 left at 9-11.
- L180 (Tom's): branch still "Q=3.5" at 9, 11-16; HIDDEN on branch at 5-8 and 10 where master showed it (full at 5-7). L181 lost at 9. L185 full-fields now at 12-16 (master shed at 13,15,16), but hidden at 10,11 both trees.
- NODE labels on leaders: n600 notch 9 96->214, Net3 notch 0 36->48, phone Novato notch 8 11->36 (pre-existing from round 4, not new in 5).
- PASS TIME (?debug=perf labelSettle on a bank miss, two runs each, order swapped): Novato 188->257 ms (+37-44%), n600 1660->2540 ms (+53%). Builder said +6%/+8%. Did not find why.
- Stable: same notch reached by three paths, 0 label strings differ, both trees.
- Leaders through a label/node: no net regression; leader starting inside own end symbol (short pipes) 1-7 per view, 0 on master (by design).
NOT DONE: mutation test of harnesses; builder's own harnesses; Tom's window; light/dark.

## 2026-11-13 feat/library-order (c15ce4678..448c70096), Task 859
OBSERVED (re-verify; real Chromium, branch worktree vs master 947d5ad31; probes in scratchpad p1-p4.js, cmp.js; pictures _panel/www/img/library-order/perry-*.png):
- Buttons present and working in all six sections (Net1; Patterns/Curves/Pipe types/Fittings show none until 2+ items). Click selects (blue bar); top/up/down/bottom move; one Ctrl+Z per move; Ctrl+Y redoes; selection follows an item by id. Phone 420 px: row fits (buttons 31x23 px), sticky row holds while scrolling, touch tap selects and moves.
- LEAK check: entry HTML after Add / typing / Delete identical master vs branch in all six sections (0 differences); entries sit 6 px lower when the tool row shows; Add button stays visible on scroll (sticky) where master's scrolls away. No console errors, no new dialogs.
- DEFECT (OBSERVED): renaming the selected item's ID (type, then blur or press a Move button) loses the selection: buttons go grey, and a Move pressed straight after typing is swallowed (the box rebuilds under the click). Curves, Patterns checked; touch and mouse.
- UX note: the first view is four grey buttons with no visible cue to select; the only hint is the hover tip (it does show on a disabled button). Tap targets 31x23 px.
- library-order-harness.js 159 checks pass (it extracts the real functions). NOT DONE: mutation test, saved-on-master file opened literally (verified by diff: no load/serialize code touched, and Net1's list order identical on both trees), .inp export byte-exactness re-run, Tom's own window, light/dark.

## 2026-11-11 feat/assembly round 6 (b1c503b3b over a61a2177f), Task 822
OBSERVED (re-verify; real Chromium, Net1 plus fixture; probes in scratchpad pp/; pictures _panel/www/img/pump-plus/perry-*-v9.png):
- Valve symbol at a Well: NOT reproduced. Census of every symbol element within 400 px of the Well, both forms (simple on Net1, tank on Net1 and the fixture), at 14 zoom notches, selected, deselected, dragged, undo, redo, in a new scenario, after Explode then undo and redo, after reload, and after a run with curves chosen: only the one Well symbol (and its box and backdrop). Valve and pump symbols appear only after Explode, as they should.
- Click-vanish: Pump+, Valve+ and Well blocks each stayed drawn through click label, click node, click empty, zoom out 3 and in 3, twice. Label is one block per assembly, headed by ID.
- Ordinary labels: branch vs a61a2177f, text and pixel positions identical at 7 zoom steps on Net1, Net2, Net3, Novato at 1920, 1500, 1000 and 420 wide (leader counts too).
- Defect: a Pump+ block crosses a pipe on Net1 (P1 beside L111 at every window size 420-1920); in a nine-Pump+ stress, 6 of 9 blocks cross a pipe.
- Not reproduced: "block sheds to P1 Q=" on Net1's opening view, at five window sizes.
- Controls first open shows the two controls; Explode tip text is Tom's exact wording (tank form), simple form has its own.
NOT DONE: mutation test of the harnesses; DEM; Tom's own window; light/dark; the 30-degree leader rule is gone, only observed as long leaders from ordinary nodes (unchanged from base).

## 2026-11-13 feat/assembly round 7 (3331c5c9a), Task 822
OBSERVED (re-verify; real Chromium, Net1 plus curves DD1/PC1 added; probes in the session scratchpad pv/; pictures _panel/www/img/pump-plus/perry-*-v10.png):
- Panel step 1 says "Map, Insert": the Insert fly-out is under WATER. Pressing Pump cycles Pump, Pump+, Well, Well with tank as written.
- Without curves a solve is refused (banner) and the Well's block has no numbers; Net1 has no drawdown curve, so Tom must make one in Edit curves. The steps say "run a solve" only. Net1's label settings have no Head, so the W1R and W1D rows do not exist until Head is ticked.
- Block, Head ticked: stacked only when the placer stacks (zoom 8 on L21): "W1 Z=697.64 Q=1268.1 / W1R H=597.64 / W1D H=572.27 / W1P H=999.41 P=130.76" = his example. At fit and in a free spot it is ONE LINE ("W1 Z=0.00 W1R H=-100.00"), as ordinary multi-field labels are.
- Well spliced into L21: the whole block is hidden at fit and for 6 zoom notches (2.5 s settle), shown from notch 7. Open ground and L112: shown at every notch.
- Properties: Flow once above headings, Pressure only under Junction W1P. Confirmed.
- Symbol: toolbar icon and map symbol read as the sketch; map symbol is a constant 45x39 px at every zoom; upper cylinder filled light blue (sketch is not). Well with tank toolbar icon is a blob at toolbar size.
- Well with tank, 5 cases (tee at well / on pipe / on junction / on open ground; tank open ground / existing tank): each three presses, prompts right, one Ctrl+Z restores baseline. Tee on a tank refused by name. Escape after press 2 leaves well+tee, tool stays armed, one Undo removes both.
- Tee at the well's own point: clicking the symbol's exact centre opens Junction J1, not the Well; the Well opens 8 px below centre.
- Controls: library shows "LINK W1 OPEN IF NODE T1 BELOW 5 / CLOSED ... ABOVE 15", "Written by well W1. Change it in the Properties box of the well."
- Explode: members stay, well symbol gone, no status-bar notice; the old block (heading W1 + rows) is still drawn after 1.5 s; one Undo restores the Well.
- Morph: selecting the Pump+, Valve+, Well symbol (box title "Pump+ P1" etc.) and morphing to each offered type separates the group, status bar names it, one Undo restores the group. Tank form: tee J1, tank T1, pipe L2 each separate W1 and one Undo restores. NOT exercised in Chrome: a member picked from a table row (my table selection did not change the selection).
- Ordinary labels vs CURRENT master (main checkout served on a temporary port): text identical on Net1 at 3 zooms and Novato at 2 zooms; Novato fit shows no labels on either. The master preview on 8100 is STALE (its looped-network.js differs from the main checkout) and differs from the branch in 5-9 Net1 labels.
- Label drag: Net1 and Novato (dpr 2, fit and +4 notches, 3 alternating drags), master, the branch and stale 8100: pointer stays on the box (0 px worst). First drop of a Novato label ends 29 px lower than the pointer's travel on all three trees. Builder's 31-63 px drift NOT reproduced.
NOT DONE: mutation test of harnesses; old one-point Well file; Tom's window; light/dark; the label-drag-track harness itself (builder's and another session holds the lock).
## 2026-11-11 feat/contour-controls (d563be90d), Task 858
OBSERVED (re-verify; real Chromium, Net3, master 27710ab0f vs branch; probes in scratchpad q/):
- Old project, Color nodes by none/head/pressure, box opened: plot image (hash), legend, dots coloured identical to master in all three. Box order and tips as built; phone 390: box 4..386, no overflow.
- DEFECT: in a child scenario, tick Show node colors, then change Property to plot: map and key follow, the box select snaps back to the old property (stored override says the new one). Not in Base; not without the tick; not on master.
- DEFECT: choose Property to plot = head in the box, then Settings > Node colors = pressure: dots recolour to pressure, key and plot stay Head. Master had one setting so could not diverge.
- NOT DONE: mutation test of the builder's harness (worktree has no node_modules, harness not run), light/dark, Tables-row look.

## 2026-11-13 feat/contour-controls round 2 (2cd401111), Task 858
OBSERVED (re-verify; real Chromium, Net1 Base and a child scenario; probes in scratchpad r2/; pictures perry-*-r2.png):
- Base: ~20 chained moves across box, Settings box, Tables row (property, No color, ramp; Net1 and an old project with colorNodeField head and none, no contourField): box, Settings, Tables, key and dots agree in every step. Option values are elev / demandActual / demand (= "Base demand"); a probe using 'elevation' is an invalid option.
- DEFECT: Tables row edit with the Contour box open leaves the box showing the old property and tick (plot and Settings are right; reopening the box fixes it).
- DEFECT: in a child scenario, Settings Color nodes by changed with the box open: box select and tick lag (plot right); reopening fixes it. Builder's setTimeout rebuild is only in the box's own handler.
- DEFECT (panel step): Net1 opens with Show node colors cleared; the step "change Property to plot in the box and look at Color nodes by" shows No color unless the tick is set first.
- In the box a ? opens on click, hover on the ? alone showed nothing in 1.5 s (step says hover).
NOT DONE: mutation test of builder's harness; touch; phone; other languages.
## 2026-11-14 feat/pick-chooser (cfe6dca84), Task 861
OBSERVED (re-verify before citing; real Chromium, branch on 8101 vs master on 8100, fixture pick-chooser.lwn opened through File > Open, desktop 1400x900 and phone 390x844 touch; scripts in scratchpad pc/):
- Preview steps 1-7 walk exactly as written on desktop; 2, 3, 5 and the tap-bare-map close walk on a phone. Step 8 is mis-worded: the Q1/Q2 pair is the UPPER pair on screen (y 352, the exploded pile is y 632), not "lower". On a phone step 2's pipe click leaves Properties open over the whole map, so the pile tap does nothing until Properties is closed (not in the steps). First File > Open shows a "first time you save" panel needing Continue.
- Builder's claims held: rows Junction J1/J2/J3/Pipe P2/Pump PU9; no box for M, pipe alone, bare map, a junction added on a pipe, window select; box lower right of the press (8 px), flips up/left near the right and bottom edges with no row under the press (desktop and phone); phone rows 48 px; ghost click does not close it; row tap selects; tap or long-press elsewhere closes only; touch drag from the pile moves J3 and Ctrl+Z puts it back; Shift adds J2 to M.
- OBSERVED DEFECT (leak, ordinary editing on Net3): zoomed far out a click that master answers with one junction now opens a box. Same press at 12 wheel notches: master selects junction 1, branch opens a 15-row box (Junctions 183, 179, 35 ..., Pipes 199, 197 ..., Tank 1). Sweep of 454 clicks (every node, three points on every pipe): at the opening view 1 box (a true crossing of pipes 281 and 283), at 8 notches 9, at 12 notches 47; master 0. Node-centre clicks only, 97 each: 0 boxes at 0 and 2 notches (network 520 / 430 px wide), 2 at 4 (355 px), 11 at 6 (294 px), 16 at 8, 39 at 12 (166 px). Net1 and Net3 opening view: no other difference from master (selection identical).
- OBSERVED (no box, selection differs from master): once, after a box was dismissed, the next click selected nothing new (one in 454; not reproduced in isolation).
- Right-click and long-press on the pile give the ordinary Copy/Paste/Time series menu, no chooser (not claimed).
- OBSERVED: phone Net3 opening view, 433 taps: 0 boxes, selection identical to master. Net1 desktop 4 zooms, 50 clicks each: 0 boxes, identical.
- NOT DONE: phone far-zoom (my zoom button selector missed; sweep invalid past opening view), a geographic project made by hand (Net3 is geographic), mutation test of the builder's harness, light/dark.

## 2026-11-14 feat/library-order round 2 (7322b1d32), Task 859
OBSERVED (re-verify; real Chromium via the branch's own env.js server, Net1/Net3/own fixture .inp; scratchpad /tmp/claude-1000/perry-library/s1..s7.js):
- Row 8106 steps 1, 3, 4, 5, 6 walk and hold on Net3 (tips end with the order sentence; both ? land on "Controls and rules in a run", last paragraph repeats the three sentences). Step 2 is unwalkable on Net3 (0 rules; Pipe types and Fittings also 0, so no Move buttons: they show only with 2+ items). Net1 has 2 rules and works for step 2. No example has any pipe type or fittings list.
- Order sentences TRUE: Net1 UI-built, both engines via the Settings tick, pump flow by hour: controls CLOSED,OPEN at the same time -> runs; CLOSED moved last -> shuts; rules equal priority A(CLOSED) first -> shuts, B(OPEN) first -> runs; priority 5 closes wins in either order. Native = EPANET in every case.
- Round trip: patterns/controls/rules moved, export writes the moved order; file comments between items and trailing comments stay at their positions; reimport shows the same order; export-import-export identical except the title line. One Ctrl+Z per move.
- Libraries: no blank view found (section switch, close/reopen, resize window taller/shorter, delete 10 at end, Undo x4, box taller, door from a pipe popup). SETTINGS can still show an empty pane (scroll to its end: 0 of 6 children in view; stays so after window resize); the harness calls this by design.
- Phone 390x844: buttons 31x23 px, fit; tap selects and moves; a tap on a Move button shows no tip at all; Patterns has no ? and the other three ? entries do not hold "does not change a run" (the manual has it only inside Controls and rules in a run, in different words).
- Net3 step 1: the control text field's own long tip stays up (focus kept) and the Move tip overlaps it.
- NOT DONE: mutation run of box-view harness against master CSS; Settings on a phone; a long destination list through the pipe-type door; Tom's window.

## 2026-11-14 feat/contour-controls round 4 (be7e99f77), Task 858
OBSERVED (re-verify; real Chromium on :8105 and master :8100; probes in scratchpad s1..s12):
- Walked the 8105 row. Steps 1, 2, 4 (as to behaviour), 5, 6, 7 hold; contour-controls-browser-harness 56/56. Tip text exactly "Follows project Node colors settings."; three controls gone from box, Tables Settings tab, user guide text; Fill/opacity/buffer/lines/interval/labels/Show plot clear-restore unchanged; save/reopen keeps them; scenario switch, Ctrl+Z/Y, EPS stepping with box open all agree.
- DEFECT in the row: Settings box (z 1202) lies over the Contour box (z 1201) and the key at both 1440 and 1920 wide, so steps 3 and 4 cannot be SEEN (box line, key). Docking Settings at the left (its dock button) cures it.
- DEFECT (behaviour): a project saved on master with contour on and Color nodes by = No color (colorNodeField '') opens on the branch with NO plot, box closed, no message; master drew pressure. Made from master :8100 (Net1; Net3 with No color).
- Unrequested: two new Settings tips (lpn_settings_color_node_field_tip, lpn_settings_color_ramp_node_tip), hover on the labels of Color nodes by / Color scheme.
- NOT DONE: mutation test of the harness; phone Settings path (Settings button is folded away); light/dark; other languages.

## 2026-11-14 feat/label-leader-draw (e786f5f87), Task 812: leaders to the nearest row, N163 on one line
OBSERVED (re-verify; real Chromium, 8102 = branch vs 8100 = master's MERGE-BASE js 607be3eed, not master head; Novato 0-16 notches about N163 at 1920x1000 in the example's own fields, Net3 US 0-8, Net3 phone 0-6, n600 3/6/9; two identical runs, 0 of 5,889 labels differ; scratchpad p/):
- No label lost whole in Novato or n600; no leader newly across a pipe, a label, a node symbol or another leader; every attached leader ends on its row at all views, after Step forward x3, wheel in/out, a real label drag and its undo; Net3 phone identical to master. Changed leaders only ever shorter (Novato k9 total 991 -> 602 px).
- OBSERVED DEFECT (Tom's call, 2026-08-16 goal 7): node leaders more than 1.5 degrees off the 15-degree grid, Novato 42 -> 243 of ~790, Net3 33 -> 86, n600 30 -> 71; within 5 degrees of level/plumb 3 -> 46 (Tom also said not orthogonal). Up to 7.5 degrees off.
- OBSERVED: values lost vs master (3 fields -> 1): L251 at Novato 1-2 notches, L180 (Tom's) at 13-14, Net3 plain notch 3 L245 gone + L251 3->1 (forced ID/Q/V fields). Builder named L233/L317; not reproduced. Gains elsewhere (L249, L257, L219, L179, N211).
- OBSERVED MISSED (row step 2): real wheel over 163 from the fit, and Find > Junction 163 then wheel out, 1920x1000, 1600x900, 1366x768: master is ALREADY one line at 11-16 notches; the stack on master shows only at 17-18. The builder's stack at 12-16 is fitNotch(k,'163') only. Row step 2's "at 11 it stays a stack" is false (line in both).
- OBSERVED: row step 1 "Press F to fit": F starts the Shape tool. Find 163 gives two rows (Junction, Pipe); Junction jumps to ~31 notches in, not 11-16.
- OBSERVED: Recalculate off + edit Elevation in Properties: label text updates, leader returns to the first row (107 -> 79 px), ends on the label.
- NOT DONE: mutation test of harness; settle time; Novato phone; light/dark; labels moved by hand in a saved project.

## 2026-11-14 feat/assembly round 8 (b3bb7e4b1), Task 822
OBSERVED (re-verify; real Chromium via the branch's own env.js server, Net1 well-test-net1.lwn, scratchpad /tmp/claude-1000/perry-assembly/s*.js):
- Row 8103 steps 2, 3, 4, 6, 8, 9, 10, 11 walk and hold (headings Reservoir W1R / Drawdown valve W1DV / Junction W1D / Pump W1P / Junction W1; nine headings for Well with tank; tank and tee follow 700, tank typed 600 stays, tee follows 800; after reopen Well 900: tee 900, tank 600). Steps 7 and 8 say "Press F": F is the SHAPE tool (document keydown, setMode add-shape), there is no fit key; Zoom to fit is a toolbar button. Step 8 needs curves on the tank Well for step 11 (no curves: refusal banner, no flow). Step 12 "ID of any pump": 9 is refused only because NODE 9 exists; 110 (a pipe) and L3 (the Well's own branch pipe) are accepted; only a node ID, another Well, or a Pump+ ID (group uniqueness) is refused.
- Label ladder: a Well on open ground at the fit view shows heading + W1D only (W1R row missing) until the first wheel notch; old-file Wells show the heading line alone at fit; Well on pipe 22 shows all three at fit; Well on pipe 11 hidden to notch 8, as claimed.
- 700 ft case, EPS 24 h, both engines (node probe on the well-tee-harness network, tank 213.36 m below the tee): flow 51 L/s at v 6.49 m/s at t=0 with the tank 0.5 m below max, 0 from t=1 h on, engines equal to 3 digits; starting full gives 0 at every step. Browser steady-state: 1247 gpm, 31.8 ft/s in the pipe before; 0 and "Closed" after Initial = Maximum depth.
- Old fixture (dev/lpn-spike/assembly-before-round8.lwn, not fixtures/) opens with W1R/W1V/W1D/W1/W1P, tank well W2 with L5/J3/L6/T1; Explode+Undo ok. Pump+ and Valve+: headings Junction/Pump|Valve/Junction, Explode and Undo ok. .inp export of a Well and a Well with tank carries ID= TEE= TANK= PIPES=; reimport gives the same IDs, headings, flows, pressures.
- Symbol tint equals reservoir and tank (same class, one colour). Phone 390x844: box fits, no sideways scroll, Well label hidden at the opening view.
- NOT DONE: scenario in the browser (my New-scenario click made no scenario), Tables and Find renames, rename refusal wording (the harness answers dialogs, a plain junction shows none either), builder's harness mutation test, light/dark.

## 2026-11-16 feat/assembly round 11 (5e87804d4), Task 822: Well with pressure tank
OBSERVED (re-verify; real Chromium via the branch's env.js server, Net1 well-test-net1.lwn, US units, scratchpad p1..p21.js; node probe copied from well-tank-three-point-harness.js):
- BLOCKER: the default 40/60 psi (and every pump-off that is a multiple of 10 psi, 50/70/80...) in US units refuses to solve with "These wells need a pump-on level below the pump-off level..." (code well-levels). Cause: syncPressureTank writes a.pumpOff with toFixed(4) (138.4722) and the tank maxLevel with toPrecision(8) (138.47219); lpnDiagnose says off > lvMax. Reproduced in node (US: 40/60 FAIL, 35/55 ok, 45/65 ok; 20/40 FAIL, 25/45 ok) and in the page. SI passes (42 exact), which is the only unit the new harness checks.
- EPS 2 h, 1 min step, 35/55 psi, 2 gpm, 10 gpm class pump: both engines give the same numbers and the pump cycles every ~3 min; drawdown 5.2 gal for 2.7 ft3 at 33/35/55 (Boyle), plausible. Tank label H stays at the initial head (103.85) while P moves; Net1's own tank does the same (H=970 flat), so not this round's.
- Insert: Pump button takes 5 presses to reach the form, or Project > Insert (2 clicks); 3 map clicks; then the box: 2 curve selects (curves must already exist) and nothing else if the defaults solved. .inp export (;ASSEMBLY PT=, ;VOLUME, controls in head), re-import, Explode (tank box editable, no "Written by"), Undo regroup all hold. Phone 390: box fits, no sideways scroll.
- NOT DONE: mutation test of the harnesses, project-file Save as and reopen in the browser, Insert menu icon at real size, scenarios, light/dark, other languages.

## 2026-11-17, feat/assembly round 12 (tank lock), Perry

- OBSERVED: `check_all --fast` fails only payload freshness (expected). Both lock harnesses pass (8/8, three-point all passed). Find and replace on Tank diameter leaves T1 at 15 and says "Written by well W1..." under Replace.
- OBSERVED: the tank's locked rows show Tank diameter 15, Minimum volume, Can overflow, with the sentence, but the Well's own Properties has no diameter, minimum volume or overflow row: three locked inputs with no door. The sentence is clipped at the panel width ("...Properties box of the") and sits below X, Y, Mixing model, away from the locked rows. The tank's "Tank volume" row is the curve ID while the Well's "Tank volume (m^3)" is the vessel size.
- SPECULATION: diameter is ignored by the solver when a volume curve is present, so the lock is harmless to results.
- Not exercised: Tables cell look, scenario typing by hand, Undo of Explode, US units wizard.

## 2026-11-18, feat/assembly round 13 (Task 822), Perry

- OBSERVED (real Chromium, fresh New project, Insert > Well with pressure tank, three clicks, no curves chosen; Total tank volume 1000): the exploded tank's Minimum volume is blank, [TANKS] MinVol is 0 in the .inp before and after, the tank row set and the volume curve are identical before and after. Tom's item 3 not reproduced. Open-air form: Minimum volume 1000 only when typed as the Well's Minimum volume, and then it stays 1000 as such.
- OBSERVED: the tank's box opens with the Associated-with-Well sentence; the Well's box carries Total tank volume and, in the tank section, Elevation, Base elevation and the open-air inputs, typeable.
- OBSERVED: N1 arrow head stands clear of the circle on the map and on r13-well-symbol-proofs.png.
- NOT CHECKED: curves chosen (two-curve path), a hand look at the symbol zoomed in on the map.
## 2026-11-16 feat/pick-chooser round 4 (5f4e3d383), Task 861
OBSERVED (re-verify; real Chromium via env.js server; probes in scratchpad p/: geo.js measures the drawn ink of each glyph and node by sampling isPointInFill/Stroke, sweep.js presses at the overlap, node centre and nearest ink point):
- Net3 pumps 10 and 335, mouse, opening view and 4/8/12 notches out, and phone 8 out: every pair whose ink visibly overlaps opens a box at the overlap (junctions 10, 60, 61 and the Lake at opening); no pair with a clear gap opened one (601 at 3.8-8 px gap, 123, River at 0.7 px gap with zero ink overlap, none). Phone opening view: pump 10 is off screen (x -151).
- Synthetic sweep (junction at 4 px steps along, and 8..34 px off, a pump or valve at 0/40/90/200 degrees, mouse 3 runs, phone 24 configs): 0 false boxes. MISSES only where the ink contact is a graze about 1.5 px deep: pump tail ends (0.25 to 9 px2 of contact), and a valve with a junction 8 px off its middle over the notch between its triangles (19.5 to 24 px2 of contact, no box, while a 5 px2 contact at another spot does open one).
- Round 3 cases: Z1 gives 6 rows (Z8 Z1 Z2 Z3 Z4 Z5), O1 gives O2+O1, G1 none, pump/valve LINE 12/25/35 percent along: no box, selects the link; repo harnesses pick-symbols and pick-chooser-browser 129/129 pass.
- NOT DONE: mutation test of the harness; Net3 phone at opening view for pump 10; tank 3 over junction 20 at opening; light/dark; hidden-node touch fix; duplicate-Text IDs.

## 2026-11-18 feat/pick-chooser round 6 (75d1c441e), Task 861: box only on a press on two inks
OBSERVED (re-verify; real Chromium via env.js server, probes in scratchpad p/: sweep.js presses a 1.5 px grid round every pair of symbols whose boxes meet and compares the box with the SVG shapes' own isPointInFill/disc test; pair.js presses every overlap point):
- check_all --fast: only payload freshness fails. Branch harnesses pick-symbols, pick-chooser-browser (150), pick-chooser-zoom (39), pick-glyph-contact all pass.
- Net3 mouse at opening, 4 and 8 notches, phone at opening and 8: no overlap point (two inks under the pressed point, margin 0.5 to 2 px) without a box, except 3 of 9 rim points of Junction 60 / Pump 335 and the discs of 239/241 and 247/249 (a floating "wrong" button sits over them at the opening view, clicks go to it). Lake over Pump 10 and Pump 10 / Junction 10, Pump 335 / Junction 61: box on every overlap point.
- Box with fewer than two inks under the press: only (a) a symbol fully covered by others (Tank 1 / Junction 40, Tank 3 / 20, Tank 2 / 50 from 4 notches; Lake / Pump 10 from 8 notches: screenshot shows no pump glyph), by Tom's exception; (b) single points on a rim (0.6 px stroke).
- Fixture pick-chooser.lwn: HJ under Tank HT shows a ~1 px dome above the tank, so it is not fully hidden at the opening view; the dome selects HJ plainly, the HJ disc under the tank opens [Tank HT, Junction HJ], the rest of the tank selects HT; choosing HJ selects it. Pump free ink beside a junction stack: no box.
- Beside ink (2 to 30 px) mouse and touch: selects NOTHING on the branch AND on master 8100 (Net3 Junction 601). Not a regression; contradicts "the nearest thing".
- 1 px fix: screenToWorld() and worldToScreen() still omit svg.clientLeft/Top; only picking, snip, map rect use it.
- NOT DONE: mutation test of the harnesses; phone fixture; light/dark; other zooms than 0/4/8; 12 and 20 notches.

## 2026-11-18 feat/pick-chooser round 7 (32a927688), Task 861: finger's exact point on ink
OBSERVED (re-verify; real Chromium via env.js server, scratchpad perry2.js: taps on Pump 335's free ink, then 3/6/9/12 px off it, at 0/2/4/6/8 notches, phone 390x844 touch and PC):
- Branch harnesses pick-chooser-zoom (54) and pick-chooser-browser (153) pass. Phone taps ON Pump 335's ink select the pump at every notch 0-8 (the one overlap point with N61 at 8 notches opens the box, correct).
- Pump 335 is 13x18 px at the opening view, 9x12 at 4 notches, 6x8 at 8 notches (N60-N61 9 px apart). Phone tap 3 px OFF the ink: pump up to 2 notches, N61 from 4 notches (off3), River/N60/N61/601 at 6 px+. So the fix helps only a finger that lands exactly on the glyph; a 3 px miss still selects N61 at 4+ notches. PC: no tap off ink selects a node.
- NOT DONE: Tank 1 four notches, Lake, test project HJ by own probe (relied on harnesses); mutation test; light/dark.
## 2026-11-16 feat/volume-unit (Task 857)
OBSERVED (re-verify; real Chromium via the branch's own env.js server, scratchpad scripts p1-p4):
- Net3 US run, 9:00: Tanks table, Properties and time-series graph agree for tanks 1 and 3 in all seven units; hand check 125,239 ft^3 = 936,849 gal = 3546.4 m^3 = 2.88 ac-ft. Graph axis title and ticks follow the selector.
- Net2 US opens on gal, Net3 SI after US opens on m^3, Net1 US after SI opens on gal (selector resets with the project). Saved ML round-trips. Pre-857 project (no volume unit) with ft opens gal, with m opens m^3.
- 390 px: Settings opens, Available volume sits last in Units, no sideways scroll. ?lang=es: "Volumen disponible (gal)", options pies^3, no errors.
- CONCERN (judgement): Tanks table and Properties show "Minimum volume (ft^3)" beside "Available volume (gal)" under the US default.
- NOT DONE: mutation test, map colouring, .inp import in the browser, Net2 graph, light/dark.

## 2026-11-18 feat/volume-unit round 2 (f49bc5564), Task 857
OBSERVED (re-verify; real Chromium via the branch's env.js server, Net3 US, scratchpad p3-p9; check_all --fast: only payload freshness failed, as expected):
- Settings > Units row is "Volume", after Water age, before Roughness; choices gal, MG, ft^3, ac-ft, m^3, L, ML. Net3 US opens on ft^3, new US project on gal, new SI project on m^3, Net1 US on ft^3. A master-saved Net3 (MinVol 20000) reopens on ft^3 / 20000.
- Tanks table, Properties, Properties-box graph, map bubble and bottom Time series all offer "Available volume" and agree after Calculate (ft^3 73768.52 -> gal 551826.87).
- DEFECT (data): after opening an example the Volume select reads ft^3 but the page's memory of it is still the page default gal. First change to gal: no question, no refresh. First change to another unit (MG) with 20000 ft^3 typed: question asks, but Destructive converts as if the 20000 were gallons: 0.02 MG instead of 0.1496 MG; Available volume beside it 0.552 MG.
- DEFECT: that silent change leaves Properties box, Properties graph, bubble and Time series on ft^3 numbers and titles until Calculate.
- Stale comment left in js/looped-network.js near the Properties-box Minimum volume field: still says the Length unit cubed and no selector.
- .inp export: ft^3 20000 -> 20000; after gal reinterpret 20000 gal -> 2673.61 ft^3. Right.
- NOT DONE: mutation test, SI example, phone, other languages, volume-curve tank, scenarios.

## 2026-11-18 feat/volume-unit round 3 (Task 857)
- OBSERVED: Net3 tank 1, Minimum volume 20000, Volume ft^3 to gal Convert gives 149610; Keep is the focused button and Enter keeps; Cancel leaves ft; Length ft to m Convert, Decimals 2 gives 25.91 m (85 ft); 3 ft^3 to gal with Decimals 0 gives 22.44 (4 significant figure floor); SI preset Convert asks five blocks with one set of buttons, one Undo restores units and numbers. Harnesses green: unit-change, unit-change-first-browser, tank-depth-volume-browser, unit-preset-ask-browser, initial-volume-label (compares EPANET's own initial volume), convert-as, geojson, inp-export. No em dash in new English.
- TRAP for drivers: a bare element.click() in page.evaluate is ignored by the dialog buttons (needs a pointer press, detail 1); use a real click.
- Not checked: how Vi= looks on the map; Settings > New assets conversion by eye.

## 2026-11-16 feat/library-order round 5 (c5ae4391a), Task 859: comment rows, bold labels
OBSERVED (re-verify; real Chromium via the branch's env.js server, Net3 gallery example, scratchpad s2.js/s3.js/cmp.php):
- Five browser harnesses run alone: user-guide-library 50 pass, library-description-browser all passed, import-export-menu 60/60, table-export-dialog 81/81, box-view-visible all passed. inp-export 4497 and inp-roundtrip-net3 pass.
- Net3 Controls: 2 comment rows + 6 control rows; comment rows have a plain "Comment" label, no Understood tick, no bordered input. Move top/up/down/bottom each work on a comment row; Add a comment appends an empty row; Delete works. Export of the untouched example: [CONTROLS] lines identical to reference Net3.inp, one blank line at the end where the reference has two (section order differs).
- After moving a comment, its old blank line stays at the old list position (blank between Link 10 OPEN and CLOSED), not with the comment.
- Bold in the Controls ? entry: weight 700, inside the entry, no sideways scroll, in en, es, ar, he. Bold words differ from the language file's label strings in 14 files: add-label differs in ar bg bn cs fa km my ps pt tr ur; time label differs in he my ps ru uk ur. In ar, bg, cs the button itself reads "rule" (Add a rule) while the bold says "control".
- No "EPANET engine only" claim in lib/ or guide text; only a code comment in js/looped-network.js.
- NOT DONE: other 22 languages visually, Arabic glyphs (headless font lacks them, boxes only), phone, import-from-another-project path, harness mutation tests.

## 2026-11-18 feat/library-order round 6 (88e42e506), Task 859: manual bold everywhere, comment rows, import receipt
OBSERVED (re-verify; real Chromium via the branch's env.js server, Net3 example, scratchpad p6-p10.js):
- check_all --fast: only payload freshness fails (expected). guide-bold-labels 846 pass, library-order 249 pass, library-import pass.
- Net3 Controls: add a comment, type, move up with the Move buttons: it lands between controls, export writes a blank line before it. Delete the control between two comments: both stay as two rows with one blank line between. Autosave+reload, .inp export and re-import: same rows, identical [CONTROLS] text. Net3 has no rules (rules not walked in the browser).
- Library import (Net3.lwn into Net3): receipt line "Comment rows not copied in, because the item below each was not copied, or none follows: 2" sits ABOVE the Skipped line; hard to parse.
- Manual: 16 of 18 box entries carry bold (700), no sideways scroll; Demand categories and Screenshot box none. Entry text read from the language file with <strong> marked, not every sentence rendered.
- DEFECT (OBSERVED, text): Scenarios example table header half bold (Highest velocity, No. of overrides, Time (hr) bold; Lowest pressure, Scenario, Junction, Pressure (psi), Link, Velocity (ft/sec), Demand multiplier plain). Contour box entry: "Interval and Labels" plain beside bold Show contour lines, and Labels bold earlier in same entry. "(see **Replace and Undo**)" bolds a manual heading, not a screen label. Controls/Rules/Patterns/Curves/Fittings first cells plain beside bold "Pipe types". Undo, Cancel, Stop, Copy, Delete, Replace(verb) plain throughout. Settings section list: Calculation/Credits plain, Symbology/Map/Page bold.
- NOT DONE: ten entries opened through each ? button and looked at; Rules comment rows in the browser; phone; other languages; mutation test.

## 2026-11-16 feat/graph-scrub (976263e31), Task 863 second half
OBSERVED (re-verify; real Chromium, Net1 EPS 25 frames to 24 h, desktop 1400x900 mouse, 390x844 touch, ?lang=ar):
- Drag on the Time series line steps to stops (0 -> 54000 = selector 15:00), clamps both ends, click on or beside the line moves nothing, Play stops on press, a blur ends a drag; touch on the phone the same; no page scroll. Cursor over the line is ew-resize. Transport buttons/selects: markup, rects and styles identical to master (8100) at 1400 and 390. Builder's harness: all ok, including bubble and Properties graph.
- Floating Properties box covers the bottom-pane chart in the middle (line at 15:00 is under it: elementFromPoint gives the box graph's svg). A toast at the right edge covered the line at 24:00. On the phone the box covers the whole pane, so its own graph is the handle.
- Stray: lpn-time.js has an orphan doc comment ("A press on the graph's time line takes the clock in hand") above lpnTimeStops.
- NOT DONE: Net3 (examples list matched but result looked like Net1; not distinguished), system-flow chart alone, mutation test, how the line looks in the pane, dark theme.

## 2026-11-17 feat/graph-scrub round 2 (16c0c032d, cda4057ae), Perry

- OBSERVED (Chromium, 1366x768 mouse, Net1 EPS, junction 10, bottom Time series): at 0:00 a solid blue knob and blue line show on the left frame; mouse press-drag on the plot (not on the line) moves the run (to 7:00), the map labels change and the toolbar time selector agrees; Step forward moves the line one step; plain click on plot and on a dot moves nothing, the dot's hover tip still shows; dark theme line is a lighter blue, visible. check_all --fast exit 0.
- OBSERVED (390 wide, touch): in the Properties box chart a finger on the line or knob seeks; a finger on the plot away from the line seeks nothing and the pane scrolls (scrollTop 14 to 0); tap moves nothing.
- OBSERVED: at 1366x768 the floating Properties box and the "Reporting time steps" notice cover the middle of the bottom chart; plot drags must start left of x~640.
- SPECULATION: a shared scratchpad path let a sibling agent overwrite my fast.log; use a unique filename.

## 2026-11-18 feat/graph-scrub round 3 (Task 863)
- OBSERVED: transport-ends-browser-harness passes (46 ok). Own drive, real Chromium, Net1 EPS, Junction 10: thin blue time line (1.5px, token colour) visible at 0:00 on the left plot edge in the bottom pane and on the phone Properties graph; hover shows crosshair + time/value readout and changes nothing; click set 15:00, drag scrubbed; phone tap and sideways drag set time, readout shown with finger down; no page errors.
- OBSERVED: the run-finished Calculate dialog sits over the right of the bottom graph on first run (pre-existing, not this branch).
- Not checked: how it feels under a real finger; pixel look beyond screenshots.
## 2026-11-18 feat/assembly round 14 (40f324fae), Task 822, Perry
OBSERVED (re-verify; real Chromium via the branch's env.js server, well-test-net1.lwn, scratchpad r14a-r14h.js):
- Tom's (a) path (pressure form, 40/60 psi, Total tank volume 1000, curves chosen): tank T before Explode = lock sentence + "Tank volume W1TV"; after Explode = Tank volume chooser W1TV, no Tank diameter, no Minimum volume; head 815.39 and available volume 185.31 identical before and after. Stored min volume is blank, diameter 50 kept hidden. "Can overflow" row appears after Explode and was not there before (minor).
- Well's tank inputs, both forms: type+Tab, Enter, Base/Elevation, overflow select, Undo, scenario/save per the builder's harness (96/96 pass, lock 14/14). Scroll position survives a commit; Enter drops focus to body; Ctrl+Z closes the box (generic). Negative diameter -5 is accepted on the Well's box with no warning.
- Pressure form: the Well's box offers only Elevation and Base elevation for the tank; no diameter, minimum volume, overflow anywhere (by design).
- FINDABILITY: the tank section is the LAST section of the Well's box, about 1400 px below the top (1.5 screens at 1000 px), under 7 result sections; nothing at the top of the Well's box says a tank is there. Same layout as round 13, when Tom called the entry "disabled".
- Toolbar: Reservoir button cycles Reservoir, Well, Well with tank, Well with pressure tank (key 3 the same); Pump cycles Pump, Pump+. Insert menu: Reservoir, Well, Well with tank, Well with pressure tank, Tank, Pipe, Virtual pipe, Pump, Pump+. Phone width: toolbar hidden by design (menus only); Insert menu carries every form.
- NOT CHECKED: EPS and both engines before/after Explode, .inp round trip by hand, dark theme, other languages.

## 2026-11-20 feat/assembly round 15 (c984e0fca, 30761b129, ccad4eace), Perry
OBSERVED (re-verify; real Chromium, branch's env.js server, scratchpad p2-p9; blank project and the pressure-tank fixture with crs EPSG:2234):
- Both forms: tank's Elevation typeable on its own box, standard DEM row (Read DEM / Use DEM) present once, same as a plain tank (the row needs a locatable project plus a token; a blank unreferenced project shows none, on a plain tank too). Base elevation, depths, diameter, volume read-only under the lock sentence. Typing 123 stores elev=123 on the tank only; the Well's own elevation edit (50) moved the tee and the Well's nodes, not the tank. Survives reload, Undo (123 back from 200), and a scenario (physical alternative elev=33, Base stays 0). .inp export writes the tank's [TANKS] column as Base (the Elevation when Base is blank); re-import keeps 15/27 and the assembly. Ground 123 with Base 60 exports only 60 and re-imports as 60 (pre-existing 2026-10-11 ruling: ground has no [TANKS] column).
- Blank Base follows the tank's Elevation: head = Elevation + depth (15+35=50; 123 with Well Base 60 gives head 95, pressure -28).
- Label: beside the vessel, clear of vessel and circle, both forms. Drag follows the pointer with a constant offset, one relayout from one line to three lines at the press (same as a plain tank). Undo/redo of the drag fine. Explode keeps the label (offset kept, now at the tank's own point). Zoom to fit includes it, before and after Explode.
- DEFECT candidate: pressing the joined vessel and dragging moves the tank's hidden real point (799,467 to 842,411) while the drawing does not move at all; Explode later shows the tank elsewhere.
- Review queue holds no R-450 in this worktree (next free R-448); Tom's 11-20 words are not in it.
- NOT DONE: Use DEM click (no network), look at real zoom, dark theme, phone, other languages, mutation test of the builder's harnesses (their two run green).
- TRAP: the browser-pass Session auto-answers in-page dialogs until `delete window.lpnDialogAnswerer`; until then New scenario creates nothing and says nothing.

## 2026-11-22 feat/assembly round 16 (10a20ffd3, 51f4bec97, 81da94337), Perry
OBSERVED (re-verify; real Chromium, branch's env.js server, scratchpad probe.js/probe2.js, pressure-tank form; screenshots perry-asm16-*.png):
- Drag of the joined vessel now: tank drawn alone at the pointer, Well alone (symbol 26 px to 11 px wide), group kept, `apart` saved, Undo restores point and joined drawing, reload keeps it, Explode keeps the tank where dragged. Plain click on the vessel does not break it; dragging the Well circle keeps it joined.
- SURPRISE: a 4 px drag breaks the joined drawing (apart=true) and re-centres the tank on the pointer; tank point jumped 699 to 520 (the hidden point was ~180 units off the drawn vessel). No drag threshold seen.
- Scenario vessel drag: apartIn {s1:true}; Base still joined after switching back.
- Zero tank diameter flagged "EPANET does not accept zero or a negative number here." but EPANET (and lpn-native-run) treat zero area as a reservoir, not a refusal; claim doubtful for zero.
- NOT DONE: typed X/Y by hand in a box, .inp round trip by hand (node harness only), dark theme, other languages, mutation test.

## 2026-11-20 feat/wtg-page-scenario (b3b7f3d43..1c3ac51e3), Perry

- OBSERVED (real Chromium, the test sheet's five scenarios injected as saved project data, not clicked in): `Higher ground` (J3 +5 ft) is NOT written on the sheet's own project, because auto pipe lengths follow elevation; box and receipt say "Length (L2, L3)". The harness passes only because its fixture has typed lengths. With lengths typed, all three carried scenarios are written and the file holds exactly the overrides (alt rows: J3 67 ft; L2 8 in; J2 90 gpm; L4 8 in, C 110), Base unchanged, Base active, integrity ok.
- OBSERVED: pump-end elevation refusal fires (J1) and not for a plain junction. Switching refusal not driven by a real run (harness only sets the flag).
- SPECULATION: WaterGEMS acceptance of elevation/roughness children unverified (Tom's step 6).
## 2026-11-18 feat/pick-chooser round 8 (937be3668), Task 861, Perry
OBSERVED (re-verify; real Chromium phone 412x915 2.6x, real touch taps, Net3, own grid probes):
- pick-chooser-zoom harness 64 pass, pick-chooser-browser 153 pass (run WITHOUT an outer flock: they take the lock themselves; an outer flock deadlocks them into "NOT RUN").
- Far-zoom cluster, tap grid around Pump 335: 12 notches (glyph 4x6 px) a tap within about 2-3 px of the glyph gives the pump, 4+ px right River, left Junction 601, below Junction 61; box only in a 1-2 px sliver (pump+J60/J61). 8 notches (6x8 px) a tap up to ~12 px right of the pump on bare map gives the pump. 16 notches (3x4 px) the pump is selectable by 5 pixels in a 1 px grid, otherwise River, or a box "River / Junction 60" on any tap in River's body (J60 is wholly hidden under River's ink: the hidden-under rule).
- No 16-notch tap selecting nothing found within +-5 px of the pump; only far bare map selects nothing.
- Tank 1 box with Junction 40 at 2, 4, 8 notches (none at opening view); zoomed in 3 and 6 notches: pump, J60, J61, River, J601, J123 each selected by tapping its centre, no box.
- NOT DONE: pipe-body taps near a pump glyph (the new nearest-ink rule now includes pump glyphs, so a pipe tap within 24 px of a glyph may go to the pump), mutation test, a real finger.

## 2026-11-20 feat/pick-chooser round 9 (d4f8f0eed), Task 861, Perry
OBSERVED (re-verify; real Chromium phone 412x915 2.6x, CDP touch taps, Net3, own tap probes):
- pick-chooser-zoom harness: no FAIL (opening view 2 boxes, 20 notches 46, none listing a pipe); touch-radius: all passed.
- Pump 335 tap grid (+-6 px of glyph centre, 8 points) at opening, 4, 8, 10, 12, 16 notches: pump selected on almost every tap on or beside the glyph; 6 px above gives the box Junction 60 / Pump 335 at 8-10 notches, 6 px below gives Junction 61 at every view. At 16 notches (glyph 5.7x7.8) centre and sides give the pump, 3 px above a box, 6 px left Junction 601. Pump line itself is part of what is tapped (P regions run 16 px right of the glyph).
- Pump 10 (Lake end) is off-screen at the opening view and to 12 notches on a 412 phone (glyph x = -149 .. -14), so Tom cannot see it without panning. At 16 notches every tap within 10 px gives box "Reservoir Lake / Pump 10" or Lake/J10; the pump alone is only reachable through the box.
- Unreproduced: one first-tap-after-zoom "selects nothing" at the glyph centre (4 and 8 notches); repeated, 6 of 6 gave the pump. Zoom by wheel notches is not repeatable in size run to run (glyph 12.2 vs 9.1 px at "4 notches").
- NOT DONE: the 5-12 px junction-vs-pipe percentages (taken from the builder), long-press and drag harnesses, a real finger, mutation test.

## 2026-11-22 feat/pick-chooser round 10 (429054e4b), Task 861, Perry
OBSERVED (re-verify; real Chromium 390x844 DPR 3 isMobile touch, CDP touch taps, Net3; own scripts, builder's coordinates not used):
- Pump 10 / Lake, panned (Lake x 105..129): ink masks from screenshots with each symbol hidden in turn: Lake ink 198 css px2, pump ink 127, overlap 36.7 (29% of the pump's ink is under the Lake; 71% visible). The Lake is drawn on top (z-order) but covers only a corner of the pump circle.
- 1 px tap grid over Lake+pump (1645 touch taps): box iff on the ink of both (all 17 boxes off both inks and all non-boxes on both were within 1.2 px of an ink edge, antialiasing). Taps on the visible pump alone select the pump; taps on the visible Lake alone select the Lake. Taps off any ink within ~24 px reach still select Lake (finger allowance, by design).
- River/Junction 60, pinch 0.8 per step: opening view gap 9.7 px (bbox), tap on J60 gives J60, no box; first box at scale 0.41 of the opening view (0.51 none); at 0.33 three rows. DOM bbox overlap begins at 0.64 but the triangle's ink does not reach the dot until about 0.45.
- Round-9 text promised "At 16 notches or closer": wrong direction (box needs MORE zoomed out) and a phone has no notches.
- Harnesses: zoom ALL PASS 74; pick-chooser-browser see report.
- NOT DONE: real finger, mutation test of the B7 harness, Text-label overlaps (a Text RIVER shows in boxes at a 0.6 pinch).
## 2026-11-18 feat/volume-unit round 4 (0d78e562d), Perry
- OBSERVED (Chromium, Net1 and Net3 US): the unit question's Decimals box opens blank; typed 0 and 2 are obeyed exactly (Net3 tank 85 ft -> 25.91 m at 2; pipe 457 at 0; pump-curve points rounded likewise); Ctrl+Z after one Convert restores numbers and unit.
- OBSERVED: blank Convert stores binary noise (609.5999999999999 mm, 40.203120000000006 m, curve point 126.18039279999998); Settings tolerances are held to 6 sig figs, element inputs are not.
- OBSERVED: Decimals input has max 8, so a typed larger number is silently clamped; convert-as/unit-change/pda/initial-volume harnesses pass.
- CITED: lang.ec.en.php vs round 3 lost no keys; master-only keys are the removed units_* set and lpn_about_source (master moved after the last merge).
- Not checked: File > Convert as in a browser (static: select defaults to No rounding), DW roughness conversion, how noise displays.

## 2026-11-20 feat/volume-unit round 5 (9ab9abfa9, ef4cc96b3), Perry
- OBSERVED (Chromium, Net1 US and SI): the Decimals warning count equals the nonzero numbers that actually became 0 in the stored project (before/after diff, labelSettings excluded) in every case tried: diameter in/mm to m at 0 decimals 13, demand to m3/s at 0 decimals 9 (8 nodes + 1 pump-curve point), to mgd 8, Minimum volume to ML 1. Blank, and any Decimals that zeroes nothing, show no line. Settings tolerances never counted (no settings path ever zeroed).
- OBSERVED: typing updates live; Cancel leaves the document byte-identical; Convert as counts (13 SI, 11 US at step 100) equal the new copy's real zeros; an edit to a node's Base demand under the open Convert as box moved the count 8 -> 8 (0) -> 8 (5000) -> 9 (7).
- OBSERVED: out-of-range Decimals (13, -1) are treated as no rounding by Convert and the warning agrees; 1.5 behaves as 1 decimal.
- OBSERVED: Convert as line sits tight under the Head row with no gap; the warning glyph renders as a box in headless Chromium (font, probably environmental).
- Not checked: scenario overrides with numbers (Net1's are empty; harness covers only convert); how the glyph looks in Tom's browser.

## 2026-12-06 feat/assembly round 17 (116f3123e), Perry
- OBSERVED (Chromium, US new project): Well with tank and Well with pressure tank both place W1 at click 1, tee J1 at click 2, tank T1 at click 3, two pipes, each drawn as itself; Insert prompts name tee then tank at clicks 2 and 3; tank box says "Associated with Well W1"; dragging the tank moves only the tank; Delete on the Well removes 8 parts in one step with a notice; Ctrl+Z restores ids, positions, controls and curves exactly.
- OBSERVED: tee clicked on an existing pipe, Well deleted: pipe stays as L1 and L2 on the kept tee. Well elevation 50 -> tee 50, tank 0 (does not follow). Spanish page: the new notice shows in English (key absent from es).
- OBSERVED: deleting tank or tee alone ends the group entirely, leaving the Well's reservoir, valve and pump as loose ordinary elements.
- Not checked: scenario delete, old APART files, mutation test, look in Tom's browser.

## 2026-12-07 Perry, feat/assembly round 18 (0627d6dd5..HEAD)
- OBSERVED (real Chromium, Net1, own scripts in scratchpad perry18*.js): fresh Well (plain, tank, pressure) shows ring, 53 px, selected on click. Delete Well spliced on pipe 11 gives back pipe 11 (5280, 11>12) and original node/link set; one Undo restores. Tank-only, branch-pipe-only deletes: plain Well, pipe 11 healed to 5280. Pressure tank curve count 2->1 after tank-only.
- OBSERVED DEFECT: Base delete of tank with scenario overrides on tee J1 (n:J1), L2, T1: confirm counts 2 (T1, L2), should be 3. J1 is spared by tankFormRest() as "used" by the splice halves, but healSplitTee merges it away, so its override is lost uncounted (Undo restores).
- OBSERVED: delete tee only on a spliced tee: J1, L2, L3, T1 go AND pipes 11 and L1, so pipe 11-12 is missing from the network; notice does not name 11 or L1. Documented as "not done" in assemblies.md.
- OBSERVED: plain Well spliced into a pipe, Delete: notice "Deleted W1 with W1R, W1D, W1DV, W1P, W1, L1." names W1 twice.
- OBSERVED: round-17 project (teeSplit/wellSplit stripped) reopens, tank-only and Well delete work, no heal, no errors.
- OBSERVED: Morph > Vertex on open-ground tee works, group dissolves, no errors; on a spliced tee refused by name (4 pipes).
- TRAP: Session installs window.lpnDialogAnswerer that auto-answers confirms; delete it to see a confirm. Pipe click targets: polyline.lpn-link, not path[data-link].

### Addendum, re-run on 6237f70b5 (OBSERVED, real Chromium)
- Confirm now says (3) for tank delete with overrides on J1, L2, T1; Cancel keeps tank; OK drops them; Undo restores them.
- Tee-only on spliced pipe 11: pipe 11 rejoined (5280, 11>12), J1/L1 gone, notice "Deleted J1 with L2, L3, T1, L1."; Undo exact; Well delete after restores original.
- Same with L1 diameter changed: tee J1 stays holding both halves (11 and L1 intact), Well plain. Notice reads "Deleted L2 with L3, T1." (names L2 though user pressed Delete on the tee; tee itself survives).
- Plain spliced Well delete: "Deleted W1 with W1R, W1D, W1DV, W1P, L1." W1 once.
- Re-passed: branch pipes L2/L3, pressure tank, Morph (open ground and spliced), r17-style reopen, ring.
# Perry, feat/assembly round 19 (tip 77aab5d72), 2026-12-08
OBSERVED: builder harness well-tank-drag (52 checks) and three-point harness pass. My own Chromium drive: open ground and on-pipe Well with tank / pressure tank, delete well/tank/tee by Delete key: whole assembly goes, one Undo restores exactly; Properties title "Pressure tank T1" / "Tank T1"; nothing selected after insert. Halves identical: pipe rejoins. Halves differing (L2 diameter doubled): tee J3 and both halves stay, notice omits J3. Existing junction as tee, existing tank with other pipes: they stay, notice omits them. Delete tool: same. Scenario Peak: members only excluded, no "Deleted".
NOT VERIFIED: override confirm (my injected overrides did not trigger even the plain-junction confirm; probe flaw). Tables delete.

## Perry, 2026-12-08, feat/control-set 938c30ab9 (Task 860)
OBSERVED (real Chromium, Net1, UI-driven): New set + two timed controls; scenario chose it in Settings. Pump 9 at hour 6: Base 1813.1 gpm, scenario 0, in EPANET and in built-in solver. .inp export: Base writes Set 1's two level controls, scenario writes its own two timed ones. Rename (follows into Settings row), Undo of rename, Delete (names the scenario), Undo of delete (scenario's statement returns), duplicate and empty names refused. Libraries follow a scenario switch. Phone 390 wide: bar wraps to two lines, no overflow.
OBSERVED defect (minor): delete confirmation says "its 1 lines" for a one-line set.
Not checked: WaterGEMS export, saved-file reopen in browser, translations, rules UI per set beyond harness.

## Perry, 2026-12-16, feat/dem-ground ba92365ba (Task 867, Follow DEM)
- OBSERVED (real Chromium, DEM tiles stubbed by route to a sloping surface, server token present, consent cookie set; real Mapbox never called): Properties tick on Elevation row (junction, tank), none on reservoir and none in an XY project (no Settings row either); ticking reads the DEM at once; drag refills the Elevation and Undo/Redo keep place and ground together; Tables column on junctions and tanks, tick and typing work there; Find and replace has a Follow DEM row (search and change), Yes reads the DEM; third Elevation source value ticks new nodes; scenario typing is an override and Base keeps tick and value; .inp writes `;FOLLOWDEM: J1 T1` and re-import restores exactly, no DEM request on import; phone 390 wide keeps the Elevation row on one line (junction and tank).
- OBSERVED DEFECT: typing an Elevation in the OPEN Properties box commits and turns Follow DEM off (map label, reselect, Undo all agree), but the box keeps showing the tick selected until reselected. Next click on that stale tick un-ticks instead of re-reading. Tom's "visibly" is missed in Properties (Tables is right). terrain-harness is data-only and cannot see it.
- OBSERVED: new tip lpn_field_dem_follow_tip says "ticked"/"tick"; dev/language-strings.md 2026-10-04 ruling says selected/cleared, never tick. Junction Elevation label has no `?`, so the Follow DEM tip is hover-only.
- Not checked: mutation claims, Firefox/touch, real Mapbox, multi-select move, Well-owned nodes.

## 2026-12-19 (Arizona) — feat/dem-ground round 3 (Task 867)
- CITED: Tom's 12-19 notes: tip "read" to "updated"; "I didn't ask for it to be on every project"; New value source should offer (a) Typed, (b) Mapbox DEM, (c) Mapbox DEM with Follow; "Net3 is on the World Map".
- OBSERVED (8101, real Chromium, DEM stubbed to 200 m): gallery card "EPANET Net3, gpm (US)" shows the Settings row (3 enabled), a Tables column right after Elevation, Find (not Replace) lists Follow DEM, and 3 sources under Replace > Elevation. A new lat/lon project is the same. A grid project shows no door anywhere. Each Replace source does what it says and one Undo restores. Done line fired (spied). No page errors.
- OBSERVED: dem-ground follow-dem-browser-harness 67/67.
- OBSERVED: the Elevation source defaults to "Mapbox DEM" on the gallery Net3 and a new geo project (stored or default, unchanged by the branch).
- LESSON: a replace probe must use a DEM height different from the placement height, or it proves nothing.
- NOT CHECKED: real DEM, look and layout, scenarios, .inp round trip, mutation test, other languages.

## Perry, 2026-12-20, feat/dem-ground 85b71fd14 pass 3 (Task 867, paste)
- TRAP: another session was editing js/looped-network.js uncommitted in the worktree (page error paneLastCopy is not defined). I tested a `git archive` copy of HEAD under the scratchpad (perry3/head), not the working tree.
- OBSERVED (real Chromium, real keys): armed route Net1<->Net3 refuses only "Row 1: the ID 10 is already in use." Net1->new grid and Net3->new grid land by key (empty-table note + Ctrl+V); Net3's pattern IDs 3,4,2,5 refused once by name; grid->grid exact. Plain Ctrl+V over existing rows maps by key after "IDs that do not match (8). Paste anyway?". Plain text from a textarea at Demand cell: by position, no prompt, one Ctrl+Z restores.
- OBSERVED DEFECT: Ctrl+Shift+V and right-click Paste do NOT refuse misaligned columns; they refuse only where a cell fails validation. Net3->new grid (Ctrl+Shift+V): 92 rows added, Demand 0 (was 1), Required fire flow = Demand actual (620), 57-number "Patterns not in this project" notice. Net1->Net3 menu Paste over rows: Emitter coefficient got Head 1004.35 on node 10, IDs renamed.
- OBSERVED: Copy-with-headings + Ctrl+Shift+V lands by heading only where coordinate headings match (X/Y to X/Y); Net1->geo, Net3->grid, Net3->geo: "a new node needs both X and Y" for every row.
- OBSERVED: Demand pattern cell is a pull-down; an unknown pattern cannot be typed, only pasted. A paste that writes nothing still takes an Undo step.
- OBSERVED: right-click Paste still calls navigator.clipboard.readText() (Chrome's permission prompt in a real browser; headless had it granted).

## Perry, 2026-12-20, feat/dem-ground 19621fa13 pass 4 (Task 867, paste rework, "warnings only")
- OBSERVED (real Chromium, real keys, two tabs, real clipboard; own driver, not the builder's): steps 1-8, 10-12 produce what the builder wrote. Tom's four failed steps now each end with a message: ZZ9 names the pattern; Paste as new rows refuses "Row 1: the ID 10 is already in use."; Ctrl+Shift+V says why nothing was pasted and ends with the widths; right-click Paste shows the rows (10,11,12,13,21,22,23,31,32 selected, in view) and Ctrl+Z restores 10,15,20,35. paste harness 47/47 and pane-row-paste 186/186 pass.
- OBSERVED, step 9 as written is WRONG: same tab, Net3 copied, File > New local US, grey note, Ctrl+Shift+V lands BY KEY (paneLastCopy). Demand 0/1/0 and Elevation 147/32/129 correct, no 16-vs-15 warning; message "Pasted rows (92)... Cells not changed (464). Patterns not in this project: 3, 4, 2, 5." The 16-vs-15 warning with garbage columns happens only when the page did not do the copy (fresh context / other tab / other app).
- OBSERVED DEFECT (the large one): by-position paste puts values in the wrong columns. Right-click Paste always reads the clipboard as text (no map), so Net1 over Net3 sends Net1's Head 1004.35 into Emitter coefficient, X/Y of 20,70 into Net3's nodes, renames its IDs. Warned after, undoable; but no sentence says what to do instead (use Ctrl+V). Fresh-context Net3 -> new project: "Patterns not in this project:" followed by 57 numbers (189.95, 133.2 ...).
- OBSERVED: first click on a pull-down only selects; second opens; arrows move cells and never change the value; Tab moves on. Applies to every pull-down in every Tables tab, touch included (not checked).
- OBSERVED: after a paste, Ctrl+Z leaves the old "Pasted cells..." notice on screen. Step 8's paste into Net3 raised the Mapbox consent question (no consent given in the profile); not from these commits (diff touches none of it).
- NOT CHECKED: translations (new keys en only), real-browser clipboard permission prompt for right-click Paste, touch, mutation claims.

## Perry, 2026-12-21, feat/dem-ground 53df93cac pass 6 (Task 867, one Paste, the ID decides)
- OBSERVED (real Chromium, real keys and clipboard, two tabs, Net3 and Net1 from the gallery, own driver): steps 1-12 all behave as built. N1/N2/N3 + 2 numbers land in ID, Northing, Easting (3 added, no question, one Ctrl+Z removes them). Lines for 10/15/20 update in place from any ID cell. Two existing + two new asks once with (2)/(2); Cancel changes nothing; Paste then ONE Ctrl+Z restores everything and clears the message. Net1 over Net3: (1)/(8); elevation lands in Elevation, demand in Base demand, nothing in Follow DEM (all unticked); right-click Paste asks the same; menu has one Paste. Ctrl+Shift+V rename asks, Q1/Q2 with Ctrl+V gives the IDs-not-changed sentence, last-row Ctrl+V gives "Rows past the end (2)".
- OBSERVED DEFECTS: (1) a ONE-column paste on an ID cell is positional and silently ignores a new ID (Pasted cells (0), "IDs are not changed by Ctrl+V") while the same IDs with a trailing tab are by-ID; (2) every spreadsheet paste of 2+ columns prepends "Columns in this paste (n) differ from this table (16)... Rows copied from a table on this page land by column", also inside the mix question; (3) a paste that adds rows triggers the Mapbox consent on Net3 and Cancel replaces the paste's message with "Elevations were not filled in"; (4) Net1 into Net3 moves node 10 and places 8 nodes at Net1's raw coordinates (20,70) next to a 2,237,828 / 5,956,187 network, message silent about position; (5) Tom's step 8 names X1,X2 are Text labels in Net3: refused "already in use" (true, but invisible in Junctions).
- LESSON: a driver that clicks a cell without scrollIntoView and leaves a scratch textarea focused pastes into the textarea and shows nothing; blur and remove it.
- NOT CHECKED: translations (en only), touch, real clipboard-permission prompt, mutation claims, scenarios, other tables than Junctions.
## Perry, 2026-12-21, fix/criticality-supply (004e1ece8)
OBSERVED (real Chromium, branch served from the worktree, master served alongside for comparison): Net2 L1 design->fail, cut-off cell "1: N1" then "Left without a supply (33): N2...", no tank 26 listed; summary 20->21 of 40. Net1 at 116: summary reads the new sentence, 4 of 13, L9 and L10 fail with "Left without a supply (8)", L111/L112 design (orange), L110 and L11 untinted, no line. Munday: CV-1 newly fail ("Left without a supply (5)"), WP-1 was already fail, TL-1 none; whole-run table identical to master. Net3 summary 27 of 119.
OBSERVED: independent reachability from Net3.inp (own script, closed links and pump direction honoured, pump 10 and pipe 330 are Closed in the file): pipes 125, 238, 240, 241, 243, 273, 329, 335 are each the only path from a reservoir to 58, 16, 16, 16, 15, 6, 59, 59 consumers. Believable. Pump 335 and pipe 60/329 lie in series on the River line.
OBSERVED: criticality-harness passes on the branch; the same harness against master's code FAILS the new sections (mutation holds). user-guide-criticality-harness ALL PASS (20). TRAP: that harness takes the browser lock itself; wrapping it in flock deadlocks 280 s.
Not checked: how the two-line cell looks at phone width, scenarios with demand patterns/zero-demand steps, other languages (key absent from non-English; falls back to English).

## 2026-12-21 Perry, review of feat/fireflow-design (ef9710f82)
- OBSERVED: Net3 gpm card, fire flow at 0:00, defaults (1000 gpm, 20 psi, 10 ft/s, design All): 85 pass, 5 "failed" (4 are the at-rest-short junctions + N15), 3 affected (N15, N143, N60). Note lists N10, N20, N40, N50. Limited by columns (Junction, Flow) present, links go to the map, CSV carries "Limited by: Junction/Flow (gpm)", Copy HTML carries them, phone 390 px: no page overflow, table scrolls inside box.
- OBSERVED: dev/lpn-spike/fireflow-vs-epanet-harness.js passes ("all ok", 71 s) incl. independent EPANET bisection of the limit.
- OBSERVED: velocity limit 5 gives a second note for pipes L60, L125, L329 and 12 junctions affected; a pipe already over the limit is excluded even if the fire makes it worse (pipes extension, not asked).
- OBSERVED: the Limited by heading tip is title-only (shown=false): invisible on touch, and only on the Flow subheading.
- NOT CHECKED: every-step run (25 steps, too slow), design check None, scenarios, EPANET engine setting, other languages, print report.
- Decays: re-verify against current tree before citing.

## 2026-12-21 Perry, feat/criticality-outage (Outage duration box)

OBSERVED (real Chromium, worktree server, Playwright via perry-drive.js in this scratchpad):
- Net2, one step: pipe L1 red, "Left without a supply (33)" at 24 and 2000; only N1 at 0 and at blank. 0 and blank give identical tables and the same note ("Outage duration: no limit. A tank counts as a source.").
- Net1 at 116 psi, 24 h: "(4 of 13)", L110 all zeros, "Junctions already below it ... 2".
- Munday gpm, one step: CV-1 clean at 24, 0, blank, 1.5; at 100 h CV-1 and WP-1 fail with "Left without a supply (5): C-2..FH-1". Whole run: 24, 0, blank identical (run is exactly 24 h); at 2 h the note says "whole simulation (3 reporting steps)".
- "abc" and "-3" refused with the stated message; "1,5" read as 1.5.
- Phone 390 px: box fits, label and field on one row, ? is tap-armed, nothing hover-only seen.
- criticality-harness, user-guide-criticality-harness, eps-analysis-harness all pass (ran them).
NOT CHECKED: mutation test of the new harness checks; the baseline-no-supply note in a browser (no example card triggers it: tanks fill in the intact solve); tip popup rendering at 390 px; other 26 languages (English fallback shown on de).

## 2026-12-22 feat/fireflow-design (Perry)
- OBSERVED (Net3, defaults, Run, desk 1400px + phone 390 touch): 85 pass/5 fail/3 affected; strict sentence "(4) ... 0 pass" present under the count; at-rest note lists N10/N20/N40/N50 with psi and 0:00; box 928px = 58x16px, no sideways scroll (910/910); Limited by ? and Copy HTML tips show exact text on hover.
- OBSERVED: Copy HTML puts text/html (carries strict + at-rest lines) and text/plain (table only, NO summary/note/strict lines) on clipboard; CSV is table only. Tom pasted into a text editor, so he gets no strict sentence there.
- OBSERVED: on touch a tap on Copy HTML copies; no tip appears. Tip unreachable on a phone.
- OBSERVED: at 1200px-high window the box shows ~3 table rows under two bold lines + note.
- Not checked: master-vs-branch available flows; pipe half only via fireflow-atrest-harness (passes).

## 2026-12-22 feat/criticality-outage (whole-run start time + outage duration), Net2/Munday via drive.js
- OBSERVED: Net2 (gpm), The whole run, any duration, clock 0:00: the first rows (L29, L28, L26, L27...) report cut-off junction N1 (not N10) and "The solver reported an error and gave no answer." in Lowest pressure, "–" in Hours below and Tank empties. Same run from 1:00, 6:00, 20:00, 23:00, 54:00 solves fine. Cause not established; whether new since the rewrite not checked.
- OBSERVED: notes now read "Each outage began at 6:00 and ended at 8:00 (duration in hours: 2). Reporting steps judged: 3." The "first 3 reporting steps" objection is answered; "Reporting steps judged: n" is still unexplained, and "(duration in hours: 2)" is awkward.
- OBSERVED: extension note appears (54:00 + 2 h: "simulation lasts 55:00, extended to 56:00"); 55:00 blank/0 gives 1 step; Munday run 24 h gives 0 of 9; now-mode Net2/Net1-style results unchanged in wording.
- Method note: card titles in the gallery include the unit ("EPANET Net2, gpm (US)"); load with startsWith.

## Recheck, same day (commits 0d186b4d6, 269c03a8a)
- OBSERVED: Net2 whole run from 0:00 (2 h, blank, 0): 40 rows, 0 solver-error cells. The earlier "N1 vs N10" was my misreading of "N1" + "0" (hours) run together; the only defect was the error cell, now gone.
- OBSERVED: notes now "Each outage began at 6:00 and ended at 8:00. Reporting steps judged (6:00 to 8:00): 3." and "...lasted to the end of the simulation, at 55:00. Reporting steps judged (0:00 to 55:00): 56."
- OBSERVED: Outage tip renders as three paragraphs on hover/click (desktop) and on tap at 390 px (336 px wide, fits). Lowest-pressure tip unchanged in style.
- OBSERVED: one time step, Net2, 24 h: L1 row "Left without a supply (33): N2, N3, N4, N5, N6 and 28 more affected" (cut off: 1: N1).

## 2026-12-22 feat/theme-shape (Perry)
- OBSERVED (computed styles, 13 themes x 4 OS settings, master 8100 vs branch 8105): Light/Dark/System/HC changed as built; Newspaper, Platinum, Amber, Green unchanged. Desktop, Space, Arcade, Rounded, Prairie changed in ONE place: the Settings box's left index (.lpn-setbox-index) gained the theme's box radius; Desktop's index (and jump bar) also gained blur.
- OBSERVED: Light body text 16px -> 15px (Desktop's size), whole page tightens. HC stays 16px.
- OBSERVED: print emulation identical master vs branch (Light, Dark); map face still sans-serif in all four.
- OBSERVED: worst-backdrop contrast over frosted boxes all >=4.5 except Light link blue #0d6efd over a black backdrop (3.25; 4.50 over white, same as master).
- Not checked: satellite basemap, real screenshot export file, real print dialog.

# Perry journal, feat/flow-display, 2026-12-29
OBSERVED: flow-display-browser-harness, readout-sign, pda, geojson-export all pass in worktree (Chromium).
OBSERVED: Net3 Pipes table, pipe 110 shows -766.2 (en and es); map link label L10 Q=1866.2 unsigned.
OBSERVED: PDA on Net3: Delivered demand and Demand deficit in Labels list and in Time series node field list (en: yes, es: Demanda entregada / Déficit de demanda).
OBSERVED: es shows "Arrow size (pixels)" untranslated (new key, payloads not regenerated); check_all --fast fails only payload freshness (expected).
OBSERVED: lpn_scnres_flow_tip and guide_cmp_byasset_def removed from 26 non-en files, so they fall back to English until translated.
SPECULATION: Tables file export (CSV) not driven by me; relies on harness claim that Copy/files/print read the same cell.

## 2026-12-29 feat/criticality-outage @ 24ac0fc61 (Perry)
OBSERVED (Net2 gpm, headless, own php -S from the worktree; 8101 returned 403):
- Extended period defaults: start 0:00, duration 55 (Net2 sim length); note "out from 0:00 to 55:00 (55 h), the whole simulation."
- Start 0:00 dur 1: L29 demand not served 407 at 0:00 = one-time-step run at 0:00 (407): the run really breaks from 0:00.
- Start 6:00 dur 2: note lists 6:00, 7:00 and 8:00. Untyped duration follows start (6:00 -> 49).
- Blank / 0 duration refused: "Enter the outage duration in hours." / "An outage of 0 hours tests nothing."
- 6:30 refused: "...must fall on a pattern time step (1:00)..." (EPANET vocabulary).
- One time step, 24 h: L1 row = "Left without a supply (33)". 0 h and 1 h: only N1.
- Phone 390: rows fit (13..377 of 390), no overflow.
- Spanish: new strings (mode name, Outage start/duration, Tank must supply, notes, tips) show in English; rest Spanish. Not broken.
- eps-analysis-browser-harness (Net1) passes.
- Start 60:00 on a 55 h sim with a TYPED duration runs (extended to 63 h) instead of refusing; the "at or after the end" refusal only fires with untyped duration.
SPECULATION: Tom may still ask why the manual says "cannot be blank or 0" without a reason.


## 2026-12-29 feat/fireflow-design (Perry), HEAD 51e60c394
- OBSERVED (Net3, defaults, Run, 1400px): 85/5/3, strict line "(4) ... 0 pass", at-rest note N10/N20/N40/N50; head is three rows, groups 7+7, Result second, 2px divider; no Runs column, cost line under table.
- OBSERVED: N139 None, avail 1850, limited by N15 at 1585 (>1000 required), agrees with tip; N143 limited by N15 at 624 (<1000) is Design; consistent.
- OBSERVED: Result column head has no tip; Fire/Design/None explained only in the User Manual. How many others blank (not dash) when zero extra (N60).
- OBSERVED: Copy table clipboard: text/plain now carries title, summary, strict and at-rest lines, tab-separated table with "Group: Column" headers, cost line (the 12-22 gap is closed); text/html has 18 th, 2px border-left on 95 rows. CSV same flattened heads.
- OBSERVED: print (emulated, window.print stubbed): three header tiers, divider 2px, readable. Dark via window.ecTheme.set needs ~1s to settle; a screenshot at 300ms after setAttribute showed half-transitioned dark (artefact, not a defect).
- OBSERVED: es page: group heads, Result, strict/at-rest sentences, tip, Copy table are English (stale translations dropped by design). 
- OBSERVED: harnesses pass: user-guide-fireflow, fireflow-groups-browser, fireflow-box, goto-link.
- NOT CHECKED: mutation of new harness checks; Stop button in limit search; Copy table on the other seven boxes (shared code path REPORT_TOOL_BOXES); real print dialog; Net1 "144 times" figure in manual only via harness.

## 2026-12-31 feat/criticality-outage (a97f1ed83..cab51bd11) -- Perry

OBSERVED (ran in a real headless browser on Net1 gpm, branch tree):
- Analysis type / Single time step / Extended period present; default is Single time step; "Reporting step tested" gone from Criticality (still in Fire flow and Demand scaling).
- Extended 6:00 + 0 h: accepted; note "went out at 6:00 ... solved at that instant only"; Hours below minimum and Tank empties (tank, time) show dashes. 6:00+2 h note lists 6:00, 7:00 and 8:00. Blank refused ("Enter the outage duration in hours."), "abc" refused ("... 0 or more."). 6:30 refused (Net1 pattern step is 2:00). 0:00 + 55 extends, note correct. No page errors.
- Harnesses passed: eps-analysis-browser, criticality, user-guide-criticality, eps-analysis.
- Not done: mutation check of the new harness assertions; the tooltip pop-up itself (read from the language file, not rendered).
- Negative duration ("-1") is refused (regex rejects the minus sign).

SPECULATION: Tom's "Time of breakage / Analysis start time" concern is half answered: the label no longer implies a long outage on static conditions, but in Single time step the box still does not say which time is tested (it is "the reporting step on screen", set outside the box), and the Tank must supply for (hours) box is still a duration applied to static conditions.

# Perry, feat/fireflow-design, commits a634e20db + fd0f8f06d (2026-12-31)
OBSERVED (Net3 gpm US, defaults, headless Chromium on branch tree): table 3 bands 6/6/4, 16 headings in Tom's order; summary 85/5/3; N143 Pass 1069>=1000, highest 624, System; N139 None 1585; N60 992 Velocity; N10 Static failed Fail. Dividers 188 cells, 2px, all 4 themes; Copy HTML+text carry band (text prefixes "Band: heading"); print has 2 divider heads.
OBSERVED: leftover visitor-facing "Design": box label "Design check (effect on system)", 2 tips "design issue", error and none-notes "design check scope", manual lpn_guide_ff_asks_def "design check", column "Design limit" (Tom's own layout word).
OBSERVED: column ? are name tips only; box-corner ? lands on #guide/box-lpn_ff_box.
Not checked: how themes LOOK (dark screenshot via data-theme attr showed dark text on dark in the whole box, likely my attribute not the real theme switch), branch harnesses not mutation-tested.

## 2026-12-31 feat/flow-display (after 6f69bad9b) -- Perry
OBSERVED (real Chromium, php -S of the worktree, Net1 + Net3 gpm gallery cards):
- Settings Map > Size order Symbol, Link, Arrow, Text, Halo; Arrow size 20 -> every arrow 20.0 px; blank -> default 10.2 (builder harness all green; I re-ran it).
- Show negative flow: Net1 L110 Q=766.2 -> Q=-766.2 on tick, back on untick; arrows' transforms identical on/off (13 arrows). Net3: 31 of 119 labels negative on, 0 off. Stored in project (showNegativeFlow:true) and survives reload.
- Exports signed (tick-independent): Full report on-screen/CSV/Copy HTML (46 negative cells, L110 -766.18), TS Copy data (110 column -766.18, -748.58...), scenario results (copy -766.18; 110: -766.2 / +88.7), GeoJSON via node harness (flowrate<0, 81 checks).
- Copy data: title line "Net1 ... - Base - Flow (gpm) - date", header "Elapsed time<TAB>ids", rows 0:00.. one per step; double click ends on "Copy data".
COULD NOT DRIVE: GeoJSON download and Tables-pane Ctrl+C in my headless script (file picker stub); relied on builder's node harnesses (pass).
SPECULATION: with the tick on, the sign widens a label so the fitter sheds the id/velocity (Net3 "L40Q=460.3V=0.0" -> "Q=-460.3").
