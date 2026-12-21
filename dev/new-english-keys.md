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

**141 still to read on master**, of 149 untranslated keys, of 3519 English keys. **A branch section follows if anything is waiting there.** A key already marked _Ruled OK_ below needs nothing from you;
the ruling lapses by itself if the wording changes.

**Search for `@@ NEEDS RULING` to jump to every key that still needs you.** It sits
under each unread key, and on the heading of each group that still has one — so the first
hit takes you to a section and the rest walk its keys. A key already ruled does not carry
it, and a fully ruled group says `all ruled` and can be skipped whole.
Write your answer on the flag's own line. Anything is fine; "OK" is enough.

## Questions from the translators  (0, all answered)

Nothing is waiting. Every English-friction finding has a disposition, so `friction_check.php` is clear and a sprint can launch.

## Plain sentences to check  (2, 2 to read @@ NEEDS RULING)

**These are your translator notes in `dev/plain-sentences.md`, not visitor wording.** Each was written
against English that has since changed, or against a key that no longer exists. Say which: keep it
as is, change it (give the new text), or remove it. CC applies your answer to the file.

- **`lpn_reports_epanet`**
  > Solver (run)
  *Why stale:* the English changed after this entry was written
  *Written against:* Run
  *Current plain sentence:* Run: the report of the simulation run.
  @@ NEEDS RULING

- **`lpn_settings_viscosity`**
  > Viscosity
  *Why stale:* the English changed after this entry was written
  *Written against:* Relative viscosity
  *Current plain sentence:* Relative viscosity: how thick the fluid is compared with water at 20 °C. It changes the friction factor under Darcy-Weisbach and nothing else.
  @@ NEEDS RULING

## lpn_  (145, 137 to read @@ NEEDS RULING)

- **`lpn_assembly_deleted`**
  > Deleted {id} with {parts}. Undo restores it.
  @@ NEEDS RULING
- **`lpn_assembly_down_head`**
  > Downstream head
  @@ NEEDS RULING
- **`lpn_assembly_explode`**
  > Explode
  @@ NEEDS RULING
- **`lpn_assembly_explode_tip`**
  > Separate this into its two nodes and its pump, which stay in the network as ordinary elements.
  @@ NEEDS RULING
- **`lpn_assembly_explode_valve_tip`**
  > Separate this into its two nodes and its valve, which stay in the network as ordinary elements.
  @@ NEEDS RULING
- **`lpn_assembly_explode_well_tip`**
  > Separate this into its reservoir, drawdown valve, valve/pump node, pump, and discharge node, which stay in the network as ordinary elements.
  @@ NEEDS RULING
- **`lpn_assembly_explode_welltank_tip`**
  > Separate this into its reservoir, drawdown valve, valve/pump node, pump, tee/connect node, virtual pipe, and tank, which stay in the network as ordinary elements.
  @@ NEEDS RULING
- **`lpn_assembly_exploded`**
  > Separated {id} into ordinary elements. Undo restores it.
  @@ NEEDS RULING
- **`lpn_assembly_up_head`**
  > Upstream head
  @@ NEEDS RULING
- **`lpn_ctlset_copy`**
  > Copy set
  @@ NEEDS RULING
- **`lpn_ctlset_copy_prompt`**
  > Name of the copy of control set {name}.
  @@ NEEDS RULING
- **`lpn_ctlset_copy_tip`**
  > Make a copy of the control set shown, to vary it.
  @@ NEEDS RULING
- **`lpn_ctlset_delete`**
  > Delete set
  @@ NEEDS RULING
- **`lpn_ctlset_delete_confirm`**
  > Delete control set {name} and the lines of controls and rules it holds ({n})?
  @@ NEEDS RULING
- **`lpn_ctlset_delete_first_tip`**
  > The first control set cannot be deleted. Its name can be changed.
  @@ NEEDS RULING
- **`lpn_ctlset_delete_tip`**
  > Delete the control set shown, with its controls and rules.
  @@ NEEDS RULING
- **`lpn_ctlset_delete_users`**
  > These scenarios state it and will use the set they inherit instead: {list}.
  @@ NEEDS RULING
- **`lpn_ctlset_import`**
  > Other control sets
  @@ NEEDS RULING
- **`lpn_ctlset_import_made`**
  > The first control set in the file is named {name}. This project has no set of that name, so it came in as a new set.
  @@ NEEDS RULING
- **`lpn_ctlset_import_renamed`**
  > Renamed, because this project already has a set of the same name: {names}.
  @@ NEEDS RULING
- **`lpn_ctlset_load_renamed`**
  > These control sets shared a name with another set, so they were renamed: {names}.
  @@ NEEDS RULING
- **`lpn_ctlset_missing`**
  > ⚠ No control set is named {name}. The set run is {used}.
  @@ NEEDS RULING
- **`lpn_ctlset_name_empty`**
  > A control set needs a name.
  @@ NEEDS RULING
- **`lpn_ctlset_name_taken`**
  > A control set named {name} already exists.
  @@ NEEDS RULING
- **`lpn_ctlset_new`**
  > New set
  @@ NEEDS RULING
- **`lpn_ctlset_new_prompt`**
  > Name of the new control set.
  @@ NEEDS RULING
- **`lpn_ctlset_new_tip`**
  > Make an empty control set.
  @@ NEEDS RULING
- **`lpn_ctlset_rename`**
  > Rename set
  @@ NEEDS RULING
- **`lpn_ctlset_rename_prompt`**
  > New name for control set {name}.
  @@ NEEDS RULING
- **`lpn_ctlset_rename_tip`**
  > Change the name of the control set shown. Scenarios that state it follow the new name.
  @@ NEEDS RULING
- **`lpn_ctlset_runs_note`**
  > The open scenario runs {name}, not the set shown.
  @@ NEEDS RULING
- **`lpn_diag_demand_pattern_refused`**
  > These junctions name a demand pattern that does not exist. Choose a pattern that is in the Library, or clear the pattern, in the Properties box of each:
  @@ NEEDS RULING
- **`lpn_diag_pump_power_invalid`**
  > The power of these pumps is not a number above zero. State a power above zero or choose a head curve:
  @@ NEEDS RULING
- **`lpn_diag_well_levels`**
  > These wells need a pump-on level below the pump-off level, both between the minimum and maximum depth of the tank. Correct them in the Properties box of each well:
  @@ NEEDS RULING
- **`lpn_diag_well_no_curve`**
  > These wells need a drawdown curve and a pump head curve. Choose both in the Properties box of each well:
  @@ NEEDS RULING
- **`lpn_edit_reverse`**
  > Reverse direction
  @@ NEEDS RULING
- **`lpn_field_dem_follow`**
  > Follow DEM
  _Ruled 2026-12-17: All approved except as noted._
- **`lpn_field_dem_follow_tip`**
  > When selected, the ground Elevation is updated from the Mapbox DEM when the node is placed or moved and each time the project is opened. Typing an Elevation clears Follow DEM.
  _Ruled 2026-12-19: Change "read" to "updated". OK._
- **`lpn_field_pump_power_hp`**
  > Power (hp)
  @@ NEEDS RULING
- **`lpn_field_pump_power_kw`**
  > Power (kW)
  @@ NEEDS RULING
- **`lpn_field_pump_power_tip`**
  > The constant power the pump delivers to the water at any flow (EPANET's POWER setting for a pump). Horsepower under US flow units, kilowatts otherwise. A pump states a power or a head curve; stating one clears the other.
  @@ NEEDS RULING
- **`lpn_field_tank_initvol`**
  > Initial volume
  @@ NEEDS RULING
- **`lpn_field_virtual_length0`**
  > Virtual pipe (length = 0)
  @@ NEEDS RULING
- **`lpn_field_virtual_tip`**
  > A virtual pipe joins two nodes with no length, volume, travel time, velocity or head loss. Both solvers treat it as a direct connection, and the diameter, roughness, minor loss and length below are not used. Cleared, it is an ordinary pipe again.
  @@ NEEDS RULING
- **`lpn_field_well_pt_empty`**
  > Empty pressure
  @@ NEEDS RULING
- **`lpn_field_well_pt_empty_tip`**
  > Gauge pressure of the air charge when the tank holds no water, the precharge. Leave blank for 2 psi below the pump on pressure.
  @@ NEEDS RULING
- **`lpn_field_well_pt_head_tip`**
  > The pump on or pump off pressure as a head of water. It is the tank's level, which the pump controls compare.
  @@ NEEDS RULING
- **`lpn_field_well_pt_off_head`**
  > Pump off pressure head
  @@ NEEDS RULING
- **`lpn_field_well_pt_off_tip`**
  > Gauge pressure above which the pump stops. It must be greater than the pump on pressure.
  @@ NEEDS RULING
- **`lpn_field_well_pt_on_head`**
  > Pump on pressure head
  @@ NEEDS RULING
- **`lpn_field_well_pt_on_tip`**
  > Gauge pressure below which the pump starts. The well writes it as a pressure head, the tank's level, in a pump control shown in the Libraries box under Controls.
  @@ NEEDS RULING
- **`lpn_field_well_pt_volume`**
  > Total tank volume
  @@ NEEDS RULING
- **`lpn_field_well_pt_volume_tip`**
  > Total volume of the tank, water and air together. A new tank is 20 gallons (2.7 cubic feet) or 76 liters (0.076 cubic meters), a common single-home size. The well writes the tank's volume curve from this volume, the pressures, and Boyle's law, with atmospheric pressure taken as 14.7 psi.
  @@ NEEDS RULING
- **`lpn_field_well_pump_off`**
  > Pump off above
  @@ NEEDS RULING
- **`lpn_field_well_pump_off_tip`**
  > Tank depth above which the pump stops. It must be greater than the pump on level, and both must lie between the minimum and maximum depth of the tank.
  @@ NEEDS RULING
- **`lpn_field_well_pump_on`**
  > Pump on below
  @@ NEEDS RULING
- **`lpn_field_well_pump_on_tip`**
  > Tank depth below which the pump starts. Leave both blank for no automatic control. The well writes this and the pump off level as two controls on the pump, shown in the Libraries box under Controls.
  @@ NEEDS RULING
- **`lpn_field_well_static`**
  > Static water level elevation
  @@ NEEDS RULING
- **`lpn_field_well_static_tip`**
  > Elevation of the static water level, the groundwater surface with the pump off. The groundwater reservoir and the pump node stand at this elevation.
  @@ NEEDS RULING
- **`lpn_follow_kept`**
  > Mapbox DEM was not read for these nodes, which keep their elevation: {ids}.
  _Ruled 2026-12-17: All approved except as noted._
- **`lpn_follow_opened`**
  > Elevations updated from Mapbox DEM by Follow DEM: {n}.
  _Ruled OK 2026-12-19._
- **`lpn_follow_unavailable`**
  > Follow DEM requires a geographic project and Mapbox DEM, which is not available here.
  _Ruled 2026-12-17: All approved except as noted._
- **`lpn_guide_lib_cset_def`**
  > <p>The controls and rules of a project are kept in control sets. Each project starts with one set, the first set. At the top of <strong>Controls</strong> and of <strong>Rules</strong>, the <strong>Control set</strong> row chooses the set shown and edited. Click <strong>New set</strong> for an empty set, or <strong>Copy set</strong> for a copy of the one shown, which is how a different operating regime is made. <strong>Rename set</strong> and <strong>Delete set</strong> act on the set shown. The first set can be renamed but not deleted.</p><p>A pump on and off control that a <strong>Well</strong> writes belongs to the network, so it applies in every set and is listed, read only, in each. Which set a run uses is the <strong>Control set</strong> setting in <strong>Settings</strong>, <strong>Hydraulics</strong>. A scenario can state its own, as it can any setting, and the <strong>Override manager</strong> lists it. A scenario that states none uses the set of the scenario it inherits from, and Base uses the first set unless it states another. Deleting a set clears it from every scenario that stated it. An .inp file holds one set of controls, so exporting writes the set the open scenario uses, and importing an .inp file puts its controls in the first set.</p>
  @@ NEEDS RULING
- **`lpn_guide_lib_cset_term`**
  > Control sets
  @@ NEEDS RULING
- **`lpn_guide_prop_virtual_def`**
  > <p>A virtual pipe joins two nodes with no length, volume, velocity or head loss. A pipe is virtual when the <strong>Virtual pipe</strong> box is ticked or when its <strong>Length</strong> is 0, and <strong>Properties</strong> then shows <strong>Virtual pipe (length = 0)</strong>. The built-in solver treats it as a direct connection and reports its velocity as 0. EPANET refuses a pipe of length 0, so EPANET and an exported .inp file are given a stand-in 0.01 m long, as wide as the largest ordinary pipe in the project (1000 mm when there is none), with a ;VIRTUAL: note that reopens it as a virtual pipe here. Plain EPANET reads the stand-in as a short, wide pipe.</p>
  @@ NEEDS RULING
- **`lpn_guide_prop_virtual_term`**
  > Virtual pipes and length 0
  @@ NEEDS RULING
- **`lpn_inp_drop_assembly`**
  > The file groups these pumps with nodes it does not contain, so the group was not restored. The nodes and pumps that are there came in as plain elements.
  @@ NEEDS RULING
- **`lpn_inp_drop_assembly_id`**
  > These groups share an ID with another group, so they were not restored. Their nodes and links came in as plain elements.
  @@ NEEDS RULING
- **`lpn_inp_drop_assembly_kind`**
  > These groups name an element that is not the kind the group needs, such as a pump that is not a pump or a tank that is not a tank, so they were not restored. Their nodes and links are kept as plain elements.
  @@ NEEDS RULING
- **`lpn_inp_drop_assembly_malformed`**
  > These ;ASSEMBLY lines are not in a form this page writes, so no group was restored from them.
  @@ NEEDS RULING
- **`lpn_inp_drop_missing_default_pattern`**
  > The Pattern option of this file names a pattern that the file does not define. EPANET applies no pattern to a demand that states none, so those demands are constant, and this page does the same.
  @@ NEEDS RULING
- **`lpn_inp_drop_pump_power_curve`**
  > These pumps state both a power and a head curve. As in EPANET, the one stated last was kept and the other was left out.
  @@ NEEDS RULING
- **`lpn_inp_drop_pump_power_invalid`**
  > These pumps state a power that is not a number above zero. EPANET refuses such a file. The text was kept as it was written, and the pumps are refused when the network is solved until you state a power or a head curve.
  @@ NEEDS RULING
- **`lpn_inp_drop_well_tank`**
  > These are one-point wells with a tank, a form this page no longer draws. Their reservoir, drawdown valve, pump, tee, virtual pipe, and tank are kept as ordinary elements, and their pump controls as ordinary controls.
  @@ NEEDS RULING
- **`lpn_mode_add_pumpplus`**
  > Mode: Add Pump+. Specify a point on the map to add a pump with its upstream and downstream nodes, or specify a pipe to split it and put the pump in it. Press Escape or switch to Select mode to stop.
  @@ NEEDS RULING
- **`lpn_mode_add_valveplus`**
  > Mode: Add Valve+. Specify a point on the map to add a valve with its upstream and downstream nodes, or specify a pipe to split it and put the valve in it. Press Escape or switch to Select mode to stop.
  @@ NEEDS RULING
- **`lpn_mode_add_virtual`**
  > Mode: Add Virtual Pipe. Select a start node and then an end node to connect them with a pipe that has no length, volume, velocity or head loss. Specify points in open space in between to bend the line, or press Escape to start over. Switch to Select mode to change or move elements, labels, and Text.
  @@ NEEDS RULING
- **`lpn_mode_add_well`**
  > Mode: Add Well. Specify a point on the map to add a well with its groundwater reservoir, drawdown valve, pump node, pump, and discharge node, or specify a pipe to split it and put the well in it. Press Escape or switch to Select mode to stop.
  @@ NEEDS RULING
- **`lpn_mode_add_welltank`**
  > Mode: Add Well with tank. Specify a point on the map for the well, or specify a pipe to split it and put the well in it. Then specify the tee and the tank. Press Escape or switch to Select mode to stop.
  @@ NEEDS RULING
- **`lpn_mode_add_welltankp`**
  > Mode: Add Well with pressure tank. Specify a point on the map for the well, or specify a pipe to split it and put the well in it. Then specify the tee and the tank. Press Escape or switch to Select mode to stop.
  @@ NEEDS RULING
- **`lpn_morph_exploded`**
  > Morph separated {ids} into ordinary elements, as Explode does. Undo restores it.
  @@ NEEDS RULING
- **`lpn_pane_paste_by_column_tip`**
  > Rows copied from a table on this page land by column when pasted with Ctrl+V or the right-click Paste.
  @@ NEEDS RULING
- **`lpn_pane_paste_check_undo`**
  > Check what was pasted. Ctrl+Z undoes the paste.
  @@ NEEDS RULING
- **`lpn_pane_paste_refs_unknown`**
  > Patterns not in this project: {ids}. Those cells were left unchanged.
  @@ NEEDS RULING
- **`lpn_pane_paste_units_asis`**
  > Headings with different units: {cols}. The numbers were taken as typed, in the units of this project.
  @@ NEEDS RULING
- **`lpn_pane_paste_width_differs`**
  > Columns in this paste ({n}) differ from this table ({m}).
  @@ NEEDS RULING
- **`lpn_pane_paste_width_first`**
  > Columns in this paste ({n}) were read as the first columns of this table: {cols}.
  @@ NEEDS RULING
- **`lpn_paste_skip_pattern`**
  > Not pasted: {n} (the pattern is not in this project).
  @@ NEEDS RULING
- **`lpn_pgraph_which`**
  > Graph which sub-element?
  @@ NEEDS RULING
- **`lpn_pick_chooser_label`**
  > Select one of the elements here
  @@ NEEDS RULING
- **`lpn_popup_pressure_tank`**
  > Pressure tank {id}
  @@ NEEDS RULING
- **`lpn_reverse_cv`**
  > Check valves now pass flow the other way: {n}.
  @@ NEEDS RULING
- **`lpn_reverse_done`**
  > Links reversed: {n}.
  @@ NEEDS RULING
- **`lpn_reverse_none`**
  > Select at least one pipe, pump or valve first.
  @@ NEEDS RULING
- **`lpn_reverse_off_tip`**
  > Select a pipe, pump or valve first.
  @@ NEEDS RULING
- **`lpn_reverse_skipped`**
  > Not reversed: {n} (part of a Pump+, Valve+ or Well).
  @@ NEEDS RULING
- **`lpn_settings_control_set`**
  > Control set
  @@ NEEDS RULING
- **`lpn_settings_control_set_tip`**
  > The controls and rules this scenario runs. Control sets are made in Libraries, under Controls.
  @@ NEEDS RULING
- **`lpn_settings_elev_source_follow`**
  > Mapbox DEM, with Follow DEM
  @@ NEEDS RULING
- **`lpn_tank_associated`**
  > Associated with Well {id}. Change volume and control properties there.
  @@ NEEDS RULING
- **`lpn_tool_add_pumpplus`**
  > Pump+
  @@ NEEDS RULING
- **`lpn_tool_add_pumpplus_tip`**
  > Add a pump, its upstream node, and its downstream node at one point. Specify a point on the map, or specify a pipe to split it and put the pump in it.
  @@ NEEDS RULING
- **`lpn_tool_add_valveplus`**
  > Valve+
  @@ NEEDS RULING
- **`lpn_tool_add_valveplus_tip`**
  > Add a valve, its upstream node, and its downstream node at one point. Specify a point on the map, or specify a pipe to split it and put the valve in it.
  @@ NEEDS RULING
- **`lpn_tool_add_virtual`**
  > Virtual pipe
  @@ NEEDS RULING
- **`lpn_tool_add_virtual_tip`**
  > Connect two nodes with a virtual pipe, which has no length, volume, velocity or head loss. Select a start node and then an end node.
  @@ NEEDS RULING
- **`lpn_tool_add_well`**
  > Well
  @@ NEEDS RULING
- **`lpn_tool_add_well_tip`**
  > Add a well: its groundwater reservoir, drawdown valve, pump node, pump, and discharge node at one point. Specify a point on the map, or specify a pipe to split it and put the well in it. A Well's Description and Tag are those of its discharge node, the junction that shares the Well's ID.
  @@ NEEDS RULING
- **`lpn_tool_add_welltank`**
  > Well with tank
  @@ NEEDS RULING
- **`lpn_tool_add_welltank_tip`**
  > Add a well with a tank: a well, a tee, and a tank, each at a point you specify, joined by pipes. The well's pump can be controlled by the tank level. Specify the well first, on the map or on a pipe to split it, then the tee, then the tank. A Well's Description and Tag are those of its discharge node, the junction that shares the Well's ID.
  @@ NEEDS RULING
- **`lpn_tool_add_welltankp`**
  > Well with pressure tank
  @@ NEEDS RULING
- **`lpn_tool_add_welltankp_tip`**
  > Add a well with a pressure tank: a well, a tee, and a bladder tank, each at a point you specify, joined by pipes. The tank stands on the ground at the well's elevation. Give the pump on and pump off pressures, the empty pressure and the tank volume. The well writes the tank's volume curve from Boyle's law, and the pump controls from the pressures.
  @@ NEEDS RULING
- **`lpn_tool_cycle_to`**
  > Press again to cycle to {forms}.
  _Ruled 2026-12-12: Reservoir: Press again to cycle to Well, Well with tank, and Well with pressure tank._
- **`lpn_units_convert_note`**
  > Convert rewrites each number in the new unit, rounded to the Decimals given; blank means no rounding. Keep leaves each number as typed and reads it in the new unit. Undo puts back a conversion.
  _Ruled OK 2026-11-20._
- **`lpn_units_convert_q`**
  > Convert inputs from {old} to {new}?
  @@ NEEDS RULING
- **`lpn_units_keep`**
  > Keep
  @@ NEEDS RULING
- **`lpn_units_zero_warn`**
  > ⚠ There are values ({n}) that would be converted to 0.
  _Ruled 2026-11-22: I love it._
- **`lpn_well_drawdown_curve`**
  > Drawdown curve
  @@ NEEDS RULING
- **`lpn_well_drawdown_curve_tip`**
  > The curve in the Libraries box that gives the drawdown below the static water level elevation at each pumping rate. It is a head loss curve and includes the point 0, 0.
  @@ NEEDS RULING
- **`lpn_well_drawdown_valve`**
  > Drawdown valve
  @@ NEEDS RULING
- **`lpn_well_identity_tip`**
  > A Well's Description and Tag are those of its discharge node, the junction that shares the Well's ID.
  @@ NEEDS RULING
- **`lpn_well_pump_curve_tip`**
  > The curve in the Libraries box that gives the head the pump adds at each flow, lifted from the pumping level (the static water level elevation less the drawdown). Several pumps can use the same curve, and editing it there changes all of them.
  @@ NEEDS RULING
- **`lpn_welltank_tank_prompt`**
  > Now specify the tank: a tank or a point on the map. Press Escape to stop with the well and its tee.
  @@ NEEDS RULING
- **`lpn_welltank_tank_refused`**
  > The tank must be a tank that is not part of another assembly. Specify the tank again.
  @@ NEEDS RULING
- **`lpn_welltank_tee_prompt`**
  > Now specify the tee: a junction, a point on a pipe, or the well's own point. Press Escape to stop with the well alone.
  @@ NEEDS RULING
- **`lpn_welltank_tee_refused`**
  > The tee must be a junction that is not part of another assembly. Specify the tee again.
  @@ NEEDS RULING
- **`lpn_welltankp_tank_prompt`**
  > Now specify the pressure tank: a point on the map. Press Escape to stop with the well and its tee.
  @@ NEEDS RULING
- **`lpn_welltankp_tank_refused`**
  > A pressure tank is made new. Specify a point on the map, not an existing tank.
  @@ NEEDS RULING
- **`lpn_wtg_export_holds_children`**
  > It holds the Base scenario and, as children of Base, scenarios ({n}): {scenarios}.
  @@ NEEDS RULING
- **`lpn_wtg_export_lost_scenario`**
  > Scenario {ids} is not written: {value}
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_autolength`**
  > it changes junction elevation, and the lengths of pipes that follow the drawing ({value}) change with it. Type those lengths to write this scenario.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_layout`**
  > the export template holds no rows to copy for it.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_name`**
  > its name is already used by a scenario or an alternative in the file.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_nested`**
  > only children of Base are written.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_root`**
  > it is a Base of its own, and only children of Base are written.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_rule`**
  > A scenario is written only where it differs from Base in pipe diameter, pipe roughness, junction elevation, or junction demand.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_switching`**
  > its pumps and controls switch at different times than in Base, and the file states Base's switching schedule only.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_unreadable`**
  > its network could not be read.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_unsupported`**
  > it differs from Base in properties this export does not write: {value}.
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_what_assets`**
  > Elements added or removed
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_what_auto_length`**
  > Length of pipes that follow the drawing
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_what_demand_rows`**
  > The number of demands, or a demand pattern
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_what_file`**
  > Project settings
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_what_other`**
  > Other properties
  @@ NEEDS RULING
- **`lpn_wtg_export_scn_what_pv_elev`**
  > Elevation at a pump or valve
  @@ NEEDS RULING

## u_  (4, 4 to read @@ NEEDS RULING)

- **`u_gal`**
  > gal
  @@ NEEDS RULING
- **`u_l`**
  > L
  @@ NEEDS RULING
- **`u_megaliter`**
  > ML
  @@ NEEDS RULING
- **`u_mgal`**
  > MG
  @@ NEEDS RULING

---

# Strings waiting on a branch

**4 still to read**, of 4 new keys across 3 unmerged branch(es).

A feature waits on its branch until you have used it and said so, so this is where new
wording lives before it reaches master. **These strings are real and are not on master**,
which is why the list above can honestly say none while there is reading to do here.

Each branch carries the commit it was read at. This part is a SNAPSHOT and is not held
fresh by the build — a branch moves whenever anybody commits on it, and failing master's
build for that would be a gate nobody keeps. Refresh it with
`php dev/scripts/new_english_keys.php --write`.

### feat/dem-ground (`05503e450`) — adds no English strings

### feat/graph-signed-flow (`74aac1245`) — adds no English strings

### fix/convert-drawn-length (`927d324c7`) — 4 new, 4 to read @@ NEEDS RULING

- **`lpn_field_pump_power`**
  > Pump power
  @@ NEEDS RULING
- **`lpn_units_convert_drawn`**
  > Pipe lengths, tank diameters and the wall coefficient stay as typed, because the drawing is in the Length unit. Keep reads those numbers in the new unit; to convert them together with the drawing, use File, Convert as.
  @@ NEEDS RULING
- **`lpn_units_length_stayed`**
  > The Length unit stayed {unit}.
  @@ NEEDS RULING
- **`lpn_units_scn_settings`**
  > Scenario settings
  @@ NEEDS RULING
