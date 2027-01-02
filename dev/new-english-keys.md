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

**3 still to read on master**, of 3 untranslated keys, of 3524 English keys. **A branch section follows if anything is waiting there.** A key already marked _Ruled OK_ below needs nothing from you;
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

## lpn_  (1, 1 to read @@ NEEDS RULING)

- **`lpn_wtg_export_scn_no_compute`**
  > The program that opens this file will not compute scenario {scenario}: tank {tank} holds water from {min} to {max} ft, and a control or rule tests its water depth at {value} ft, outside that range.
  @@ NEEDS RULING

## ws_  (2, 2 to read @@ NEEDS RULING)

- **`ws_notes_cw_def`**
  > C<sub>w</sub> is not dimensionless, so enter it for the units you use. The ideal broad-crested value is 3.09 with feet and cubic feet per second and 1.70 with meters and cubic meters per second (multiply a feet value by 0.552). A real crest runs a little lower. The equation holds for free flow with a head between 1/20 and 1/2 of the crest length in the flow direction.
  @@ NEEDS RULING
- **`ws_notes_cw_term`**
  > Weir coefficient
  @@ NEEDS RULING

---

# Strings waiting on a branch

**78 still to read**, of 78 new keys across 6 unmerged branch(es).

A feature waits on its branch until you have used it and said so, so this is where new
wording lives before it reaches master. **These strings are real and are not on master**,
which is why the list above can honestly say none while there is reading to do here.

Each branch carries the commit it was read at. This part is a SNAPSHOT and is not held
fresh by the build — a branch moves whenever anybody commits on it, and failing master's
build for that would be a gate nobody keeps. Refresh it with
`php dev/scripts/new_english_keys.php --write`.

### chore/merge-0101 (`fb0a48132`) — adds no English strings

### chore/terms-draft (`34881e92c`) — already merged into chore/merge-0101; its strings are listed there

### feat/criticality-outage (`b7273786f`) — 28 new, 28 to read @@ NEEDS RULING

- **`lpn_crit_at`**
  > Tested at {time}, the reporting step on screen.
  @@ NEEDS RULING
- **`lpn_crit_baseline_nosupply`**
  > Junctions already without a supply with nothing broken, because no tank can supply for the hours entered: {n}. They are not counted.
  @@ NEEDS RULING
- **`lpn_crit_no_steps`**
  > No reporting step falls inside the outage. Lengthen the outage or change the reporting times.
  @@ NEEDS RULING
- **`lpn_crit_outage`**
  > Outage duration (hours)
  @@ NEEDS RULING
- **`lpn_crit_outage_bad`**
  > Outage duration must be a number of hours, 0 or more.
  @@ NEEDS RULING
- **`lpn_crit_outage_blank`**
  > Enter the outage duration in hours.
  @@ NEEDS RULING
- **`lpn_crit_outage_snap`**
  > Tank must supply for {n} hours. A tank counts as a source if its volume above its minimum level, divided by its outflow in that case, lasts that long. This is an estimate: the outflow is taken as it is at the time step tested.
  @@ NEEDS RULING
- **`lpn_crit_outage_tip`**
  > How long each pipe, pump, or valve stays out of service, in hours from the outage start. It opens as the rest of the simulation. A longer outage extends the simulation, with the patterns repeating as in EPANET. Enter 0 to test immediate failure, with no tank drawdown or other extended-period changes.
  @@ NEEDS RULING
- **`lpn_crit_outage_unlimited`**
  > Tank must supply for 0 hours, so every tank counts as a source.
  @@ NEEDS RULING
- **`lpn_crit_run_note_extended`**
  > The simulation lasts {sim}, so it was extended to {end} to cover the outage. The patterns repeat, as in EPANET.
  @@ NEEDS RULING
- **`lpn_crit_run_note_instant`**
  > Each pipe, pump, or valve went out at {start} and the network was solved at that instant only, so tank drawdown and later changes were not tested.
  @@ NEEDS RULING
- **`lpn_crit_run_note_toend`**
  > Each pipe, pump, or valve was out from {start} to {end} ({hours} h), the whole simulation. Pressures were judged at every reporting step in that time.
  @@ NEEDS RULING
- **`lpn_crit_run_note_window`**
  > Each pipe, pump, or valve was out from {start} to {end} ({hours} h). Pressures were judged at every reporting step in that time: {steps}.
  @@ NEEDS RULING
- **`lpn_crit_run_tank`**
  > A tank counts as a source until it empties. Before the outage begins, the network runs with nothing broken, so each tank starts the outage at its level then.
  @@ NEEDS RULING
- **`lpn_crit_start`**
  > Outage start
  @@ NEEDS RULING
- **`lpn_crit_start_bad`**
  > Enter the outage start as a time, such as 6:00.
  @@ NEEDS RULING
- **`lpn_crit_start_end`**
  > The outage start is at or after the end of the simulation ({end}).
  @@ NEEDS RULING
- **`lpn_crit_start_step`**
  > The outage start must be a whole number of pattern time steps ({step} each) after 0:00, so that the demand of any area cut off stops at the moment the pipe closes.
  @@ NEEDS RULING
- **`lpn_crit_start_tip`**
  > The time, in hours and minutes from the start of the simulation, at which each pipe, pump, or valve goes out of service. The network runs with nothing broken from 0:00 to that time.
  @@ NEEDS RULING
- **`lpn_crit_steps_and`**
  > {list} and {last}
  @@ NEEDS RULING
- **`lpn_crit_steps_range`**
  > {first} through {last}
  @@ NEEDS RULING
- **`lpn_crit_supply`**
  > Tank must supply for (hours)
  @@ NEEDS RULING
- **`lpn_crit_supply_bad`**
  > Tank supply time must be a number of hours, 0 or more.
  @@ NEEDS RULING
- **`lpn_crit_supply_tip`**
  > A tank counts as a source if its volume above the minimum level, divided by its outflow in that case, lasts at least this many hours; this is an estimate. With 0 hours, every tank counts as a source, which answers whether the system works right now.
  @@ NEEDS RULING
- **`lpn_crit_when`**
  > Analysis type
  @@ NEEDS RULING
- **`lpn_crit_when_now`**
  > Single time step
  @@ NEEDS RULING
- **`lpn_crit_when_run`**
  > Extended period
  @@ NEEDS RULING
- **`lpn_crit_when_tip`**
  > Single time step tests the network as it stands at the reporting step on screen. Extended period runs the network with each pipe, pump, or valve out from the outage start for the outage duration.
  @@ NEEDS RULING

### feat/fireflow-design (`329ea52bd`) — 42 new, 42 to read @@ NEEDS RULING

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
- **`lpn_ff_band_summary`**
  > Summary
  @@ NEEDS RULING
- **`lpn_ff_band_system`**
  > System effect at fire flow
  @@ NEEDS RULING
- **`lpn_ff_col_availmin`**
  > Available flow at minimum pressure
  @@ NEEDS RULING
- **`lpn_ff_col_availmin_tip`**
  > The largest flow the test junction can deliver while it still holds the Minimum acceptable pressure. A junction that still holds it at the search ceiling shows more than the ceiling.
  @@ NEEDS RULING
- **`lpn_ff_col_failmodes`**
  > Failure modes
  @@ NEEDS RULING
- **`lpn_ff_col_failmodes_tip`**
  > None: the junction passes both tests. Fire flow: the Available flow at minimum pressure is less than the Required fire flow. System: with the Required fire flow drawn here, another junction falls below the Lowest system pressure allowed or a pipe runs above the Highest velocity allowed, unless it was already outside its limit with no fire flow drawn. Fire flow, System: both.
  @@ NEEDS RULING
- **`lpn_ff_col_limit_tip`**
  > Which limit the other junctions and pipes exceeded with the Required fire flow drawn at the test junction: Pressure, Velocity, or Pressure and velocity. A dash means none was exceeded.
  @@ NEEDS RULING
- **`lpn_ff_col_minp`**
  > Minimum acceptable pressure
  @@ NEEDS RULING
- **`lpn_ff_col_minp_tip`**
  > The pressure the test junction must still hold while it delivers the fire flow, set as Residual pressure to hold in the Fire flow analysis box. It is the yardstick for Available flow at minimum pressure.
  @@ NEEDS RULING
- **`lpn_ff_col_nofail`**
  > Highest flow with no system failures
  @@ NEEDS RULING
- **`lpn_ff_col_nofail_tip`**
  > The largest flow drawn at the test junction before any other junction falls below the Lowest system pressure allowed or any pipe runs above the Highest velocity allowed. A value with ≥ means no other junction or pipe failed at any flow up to the flow the test junction can deliver while it holds the Minimum acceptable pressure.
  @@ NEEDS RULING
- **`lpn_ff_col_others_fail`**
  > How many others fail?
  @@ NEEDS RULING
- **`lpn_ff_col_passfail`**
  > Pass/Fail
  @@ NEEDS RULING
- **`lpn_ff_col_passfail_tip`**
  > Pass when the Available flow at minimum pressure is at least the Required fire flow. Fail when it is less, or when the junction is already below the Minimum acceptable pressure with no fire flow drawn.
  @@ NEEDS RULING
- **`lpn_ff_col_solves_tip`**
  > The number of times the whole network was solved to test this junction.
  @@ NEEDS RULING
- **`lpn_ff_col_syslow`**
  > Lowest system pressure
  @@ NEEDS RULING
- **`lpn_ff_col_syslow_at`**
  > At which junction
  @@ NEEDS RULING
- **`lpn_ff_col_syslow_at_tip`**
  > The junction that has the Lowest system pressure.
  @@ NEEDS RULING
- **`lpn_ff_col_syslow_fail_tip`**
  > The number of other junctions that fall below the Lowest system pressure allowed with the Required fire flow drawn at the test junction. A junction already below it with no fire flow drawn is not counted.
  @@ NEEDS RULING
- **`lpn_ff_col_syslow_tip`**
  > The lowest pressure among the other junctions with the Required fire flow drawn at the test junction. A junction already below the Lowest system pressure allowed with no fire flow drawn is left out.
  @@ NEEDS RULING
- **`lpn_ff_col_systime_tip`**
  > The reporting step at which the system effect was read: the first step at which the required fire flow drawn here pushed another junction or pipe past its limit, or else the step of lowest available flow.
  @@ NEEDS RULING
- **`lpn_ff_col_sysvel`**
  > Highest system velocity
  @@ NEEDS RULING
- **`lpn_ff_col_sysvel_at`**
  > At which pipe
  @@ NEEDS RULING
- **`lpn_ff_col_sysvel_at_tip`**
  > The pipe that has the Highest system velocity.
  @@ NEEDS RULING
- **`lpn_ff_col_sysvel_fail_tip`**
  > The number of pipes that run above the Highest velocity allowed with the Required fire flow drawn at the test junction. A pipe already above it with no fire flow drawn is not counted.
  @@ NEEDS RULING
- **`lpn_ff_col_sysvel_tip`**
  > The highest velocity in any pipe with the Required fire flow drawn at the test junction. A pipe already above the Highest velocity allowed with no fire flow drawn is left out.
  @@ NEEDS RULING
- **`lpn_ff_col_test`**
  > Test junction
  @@ NEEDS RULING
- **`lpn_ff_col_test_tip`**
  > The junction that draws the fire flow. Each junction tested takes its turn, on top of its existing demand.
  @@ NEEDS RULING
- **`lpn_ff_fail`**
  > ⚠ Fail
  @@ NEEDS RULING
- **`lpn_ff_fail_tip`**
  > The Available flow at minimum pressure is less than the Required fire flow, or the junction is already below the Minimum acceptable pressure with no fire flow drawn.
  @@ NEEDS RULING
- **`lpn_ff_mode_system`**
  > System
  @@ NEEDS RULING
- **`lpn_ff_pass`**
  > ✓ Pass
  @@ NEEDS RULING
- **`lpn_ff_pass_tip`**
  > The Available flow at minimum pressure is at least the Required fire flow.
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

### feat/flow-display (`d13f43d8a`) — 8 new, 8 to read @@ NEEDS RULING

- **`lpn_guide_tbl_ts_def`**
  > <p>The <strong>Time series</strong> tab graphs the results for one or more elements over an extended period simulation. Select elements on the map and click <strong>Add selected</strong>. Click <strong>Copy data</strong> to copy the plotted elements at every reporting time as a table, with the times down the rows and one column for each element. The quantity and its unit are stated once above the table. A flow is signed, negative when the water runs from the end node to the start node.</p>
  @@ NEEDS RULING
- **`lpn_guide_tbl_ts_term`**
  > The Time series tab
  @@ NEEDS RULING
- **`lpn_settings_arrow_size`**
  > Arrow size (pixels)
  @@ NEEDS RULING
- **`lpn_settings_arrow_size_tip`**
  > The length of each flow direction arrow. Leave it blank to size the arrow from the symbol size.
  @@ NEEDS RULING
- **`lpn_settings_show_negative_flow`**
  > Show negative flow
  @@ NEEDS RULING
- **`lpn_settings_show_negative_flow_tip`**
  > Print each link's flow label with its sign, negative when the water runs from the end node to the start node, as EPANET reports it. Unchecked, the label is positive and the arrow shows the direction.
  @@ NEEDS RULING
- **`lpn_ts_copy`**
  > Copy data
  @@ NEEDS RULING
- **`lpn_ts_copy_tip`**
  > Copy the plotted elements at every reporting time as a table, with the times down the rows and one column for each element. The quantity and its unit are stated once above the table. A flow is signed, negative when the water runs from the end node to the start node.
  @@ NEEDS RULING

### feat/wtg-scenario-more (`3c44f7730`) — already merged into chore/merge-0101; its strings are listed there
