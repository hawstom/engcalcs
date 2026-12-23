# English strings nobody has ruled on yet

**Generated — never hand-edited.** `php dev/scripts/new_english_keys.php --write`.
`check_all.sh` fails if this file has drifted from `lib/lang.ec.en.php`.

These are the keys that are in `lib/lang.ec.en.php` and in NONE of the other 26 language
files — which is, by construction, every string that has been written and not yet ruled on or
translated. **An absent key is the correct untranslated state**, so this is a worklist and never
a fault.

What to do with it: read the English, and say where it is wrong. A ruling is a sentence in
conversation, not an edit — the wording is Tom's and the editing is AI's. Once the wording is
settled these go into the next translation sprint as a batch.

**2 still to read on master**, of 2 untranslated keys, of 3523 English keys. **A branch section follows if anything is waiting there.** A key already marked _Ruled OK_ below needs nothing from you;
the ruling lapses by itself if the wording changes.

**Search for `@@ NEEDS RULING` to jump to every key that still needs you.** It sits
under each unread key, and on the heading of each group that still has one — so the first
hit takes you to a section and the rest walk its keys. A key already ruled does not carry
it, and a fully ruled group says `all ruled` and can be skipped whole.
Write your answer on the flag's own line. Anything is fine; "OK" is enough.

## Questions from the translators  (0, all answered)

Nothing is waiting. Every English-friction finding has a disposition, so `friction_check.php` is clear and a sprint can launch.

## Plain sentences to check  (2, all answered)

**These are your translator notes in `dev/plain-sentences.md`, not visitor wording.** Each was written
against English that has since changed, or against a key that no longer exists. Say which: keep it
as is, change it (give the new text), or remove it. CC applies your answer to the file.

- **`lpn_reports_epanet`**
  > Solver (run)
  *Why stale:* the English changed after this entry was written
  *Written against:* Run
  *Current plain sentence:* Run: the report of the simulation run.
  _Answered 2026-12-21: OK_

- **`lpn_settings_viscosity`**
  > Viscosity
  *Why stale:* the English changed after this entry was written
  *Written against:* Relative viscosity
  *Current plain sentence:* Relative viscosity: how thick the fluid is compared with water at 20 °C. It changes the friction factor under Darcy-Weisbach and nothing else.
  _Answered 2026-12-21: OK_

## ws_  (2, 2 to read @@ NEEDS RULING)

- **`ws_notes_cw_def`**
  > C<sub>w</sub> is not dimensionless, so enter it for the units you use. The ideal broad-crested value is 3.09 with feet and cubic feet per second and 1.70 with meters and cubic meters per second (multiply a feet value by 0.552). A real crest runs a little lower. The equation holds for free flow with a head between 1/20 and 1/2 of the crest length in the flow direction.
  @@ NEEDS RULING
- **`ws_notes_cw_term`**
  > Weir coefficient
  @@ NEEDS RULING

---

# Strings waiting on a branch

**21 still to read**, of 21 new keys across 10 unmerged branch(es).

A feature waits on its branch until you have used it and said so, so this is where new
wording lives before it reaches master. **These strings are real and are not on master**,
which is why the list above can honestly say none while there is reading to do here.

Each branch carries the commit it was read at. This part is a SNAPSHOT and is not held
fresh by the build — a branch moves whenever anybody commits on it, and failing master's
build for that would be a gate nobody keeps. Refresh it with
`php dev/scripts/new_english_keys.php --write`.

### chore/merge-1222 (`35ad2742b`) — already merged into chore/name-wording; its strings are listed there

### chore/name-wording (`9e0de93eb`) — adds no English strings

### chore/roadmap-1222 (`2145d2717`) — already merged into chore/name-wording; its strings are listed there

### chore/sprint-1222 (`eb1cceebf`) — already merged into chore/name-wording; its strings are listed there

### feat/criticality-outage (`9009d51fc`) — 10 new, 10 to read @@ NEEDS RULING

- **`lpn_crit_baseline_nosupply`**
  > Junctions already without a supply with nothing broken, because no tank lasts the outage duration: {n}. They are not counted.
  @@ NEEDS RULING
- **`lpn_crit_outage`**
  > Outage duration (hours)
  @@ NEEDS RULING
- **`lpn_crit_outage_bad`**
  > Outage duration must be a number of hours, 0 or more. Leave it blank for no time limit.
  @@ NEEDS RULING
- **`lpn_crit_outage_snap`**
  > Outage duration (hours): {n}. A tank counts as a source if its volume above its minimum level, divided by its outflow in that case, lasts that long. This is an estimate: the outflow is taken as it is at the time step tested.
  @@ NEEDS RULING
- **`lpn_crit_outage_tip`**
  > How long each outage lasts. A tank counts as a source of supply only while it still holds water above its minimum level for the hours entered. Leave it blank, or enter 0, for no time limit.\n\nFor the whole run, each outage begins at the time step on screen and lasts the hours entered, or to the end of the simulation when the box is blank or 0. A tank that empties within the outage leaves its junctions without a supply.\n\nFor one time step, a tank counts if its volume above the minimum level, divided by its outflow in that case, is at least the hours entered; this is an estimate. Blank or 0 counts every tank as a source, which answers whether the system works right now.
  @@ NEEDS RULING
- **`lpn_crit_outage_unlimited`**
  > Outage duration: no limit. A tank counts as a source.
  @@ NEEDS RULING
- **`lpn_crit_run_note_extended`**
  > The simulation lasts {sim}, so it was extended to {end} to cover the outage. The patterns repeat, as in EPANET.
  @@ NEEDS RULING
- **`lpn_crit_run_note_toend`**
  > Each outage began at {start} and lasted to the end of the simulation, at {end}. Reporting steps judged ({first} to {last}): {n}.
  @@ NEEDS RULING
- **`lpn_crit_run_note_window`**
  > Each outage began at {start} and ended at {end}. Reporting steps judged ({first} to {last}): {n}.
  @@ NEEDS RULING
- **`lpn_crit_run_tank`**
  > A tank counts as a source until it empties. Before the outage begins, the network runs with nothing broken, so each tank starts the outage at its level then.
  @@ NEEDS RULING

### feat/fireflow-design (`8a4db0359`) — 11 new, 11 to read @@ NEEDS RULING

- **`lpn_ff_atrest_at`**
  > at {time}
  @@ NEEDS RULING
- **`lpn_ff_atrest_links`**
  > Pipes already above the Highest velocity allowed with no fire drawn, {when}, are not counted against any fire ({n}): {ids}.
  @@ NEEDS RULING
- **`lpn_ff_atrest_nodes`**
  > Junctions already below the Lowest system pressure allowed with no fire drawn, {when}, are not counted against any fire ({n}): {ids}.
  @@ NEEDS RULING
- **`lpn_ff_atrest_step`**
  > at the step tested
  @@ NEEDS RULING
- **`lpn_ff_atrest_worst`**
  > each at its own worst reporting step
  @@ NEEDS RULING
- **`lpn_ff_col_limited`**
  > Limited by
  @@ NEEDS RULING
- **`lpn_ff_col_limited_tip`**
  > Every junction’s available flow stops at some limit. This column gives the junction whose pressure first falls below the Lowest system pressure allowed as the fire flow here is raised, and the flow at which it does. A junction that passes reached its required flow before that limit. A dash means no other junction falls below it before this junction reaches its available flow.
  @@ NEEDS RULING
- **`lpn_ff_summary_strict_both`**
  > If the junctions and pipes already outside their limits with no fire drawn (junctions: {nodes}, pipes: {links}) are counted against every fire, {clean} pass.
  @@ NEEDS RULING
- **`lpn_ff_summary_strict_links`**
  > If the pipes already above the Highest velocity allowed with no fire drawn ({n}) are counted against every fire, {clean} pass.
  @@ NEEDS RULING
- **`lpn_ff_summary_strict_nodes`**
  > If the junctions already below the Lowest system pressure allowed with no fire drawn ({n}) are counted against every fire, {clean} pass.
  @@ NEEDS RULING
- **`lpn_report_copy_html_tip`**
  > Copies the table and its notes for pasting into a word processor, spreadsheet, or e-mail as a formatted table. A plain text editor receives the notes as lines and the table as tab-separated text.
  @@ NEEDS RULING

### feat/theme-arcade (`d9837989e`) — adds no English strings

### feat/theme-shape (`42dd37c4c`) — adds no English strings

### feat/wtg-scenario-more (`551296568`) — adds no English strings

### fix/weir-audit (`2d60bc87d`) — already merged into chore/name-wording; its strings are listed there
