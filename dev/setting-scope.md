# Where each setting is kept

ROADMAP Task 739. Tom, 2026-09-28, on learning that dragged column widths live in the browser:
*"Systematically disclose to users where things are stored. Autodesk does this so well that I, a
user, can cite by memory that variables are stored in the drawing (project), session, or user
profile. Every sysvar listing includes 'Where it's stored.'"*

## The three classes, and the one key each

| Class | Words on screen | Key | Meaning |
|---|---|---|---|
| Project | Saved with the project | `lpn_saved_project` | Rides in `serializeProject()`; goes to the file and to a colleague |
| This browser | Saved in this browser | `lpn_saved_browser` | A `localStorage` key; follows the device, never the file |
| This session | Not saved | `lpn_saved_session` | Forgotten on reload. Only the three boxes of the GIS add-layer form (Kind of server, Server address, WMS layer names) are in this class: a draft kept until Add layer is pressed |

CLAUDE.md's rule is unchanged: a `lpn_` setting belongs to the project **or** the browser, never
both. The harness reports a control that changed both as `both` and fails it.

## How it is disclosed

- **A Settings sub-heading** carries one quiet marker after its title (`.lpn-saved`), inside the box
  body and never in the title bar. The class is declared in Looped-Network.php as
  `data-saved="..."` and the marker is written by `lpnSavedMark()`.
- **A row whose home differs from its sub-heading's** carries its own marker under its name
  (`row(..., saved)` in js/looped-network.js). Today: *Show the run progress box* under Solver
  (this browser, under a project heading).
- **Column width** is not a Settings control. Its discovery paths are the Width entry in Manage
  columns and a 1 s tip on the column divider, both saying the width is kept in this browser. The
  divider tip is never put on a device that cannot hover.
- The index and the search read the heading's own words: `setboxHeadingText()` leaves the marker
  out of the index, and the search matches the marker's words (search "browser").

## What is kept in this browser, and by which control

Derived from `EC_LPN_FURNITURE` in `dev/scripts/lpn_furniture_check.php`; the check
`setting_scope_check.php` fails if a key there is not named here.

| Key | Control |
|---|---|
| `lpn_pane` | Height and open tab of the bottom pane (drag the pane edge, pick a tab) |
| `lpn_rpane` | Width of the right pane (drag its edge) |
| `lpn_setbox`, `lpn_findbox`, `lpn_libbox`, `lpn_ffbox`, `lpn_energybox`, `lpn_cmpbox`, `lpn_reportbox`, `lpn_statusbox`, `lpn_fullbox`, `lpn_notesbox` (retired 2026-10-09, only swept), `lpn_hotkeysbox`, `lpn_contourbox`, `lpn_smbox` (the Scenario manager) | Position, size and openness of each standing box (drag, resize, close) |
| `lpn_gcols` | The divider between the Label and the Value column, in the header row of Properties, Find and replace, Contour plot, Fire flow and the other analysis boxes: drag it, press the arrow keys on it, or double-click to reset (Task 828) |
| `lpn_rptcols` | The divider on each column heading of an analysis report table: drag it, or double-click to reset (Task 848) |
| `lpn_paneboxes` | Bottom pane > Open in a box (the button beside the pane's X, or a right-click on a tab): which Tables and Graphs tabs are open as boxes, and where each was left, how big, and docked (option branch, Task 799) |
| `lpn_dockbox` | The dock buttons (Dock left, Dock right, Auto-hide, Float) and the X of Properties, Criticality analysis, Demand scaling, Alternatives and the Calibration report, the boxes with no record of their own: which edge, the order, the docked width, and whether each docked one is open |
| `lpn_snipbox` | Map > Screenshot: the Screenshot box's position and size (drag, resize), and its Magnification |
| `lpn_panecols` | Column width, order and hidden columns of the Tables (drag a divider or heading, Manage columns) |
| `lpn_runbox` | Settings > Calculation > Hydraulics > Show the run progress box |
| `lpn_scnbasic` | Scenarios > Basic mode |
| `lpn_hovercard` | Settings > Map and page > Page > Show all properties on hover |
| `lpn_ovrmarks` | Settings > Map and page > Page > Show override markers on the map |
| `lpn_cleanmap` | Map > Clean map |
| `lpn_theme` | Settings > Map and page > Page > Theme (the gallery: System, Light, Dark, High contrast, Amber, Green, Platinum) |
| `lpn_msghidden` | The x on a message in the amber box on the map (and Show in the message history): which messages this reader hid |
| `lpn_areahint` | Settings > Map and page > Page > Show the selection help, and the bubble's own checkbox |
| `lpn_calchint` | The Don't show this again button on the notice shown when Water, Calculate is chosen with Recalculate automatically on |
| `lpn_survey_format` | The column order last chosen when importing a surveyed point list |
| `lpn_show_titles` | None: the control is gone (Task 625) |

Not settings, and not in the inventory above: `lpn_project_*`, `lpn_index` and `lpn_identity` are the
project store and the lock identity, written through `writeJSON()`; the consent and language
cookies are in `dev/cookie-storage-inventory.md`.

## This session

Forgotten on reload, by reading `serializeProject()` and `savePaneColPrefs()` (neither names them):
the Tables' sort order, filter and heading selection, and the Settings search text. None is a
Settings control, so none carries a marker. This list is read from code, not driven; the harness
drives only the Settings box.

## Settings box inventory (generated)

Every value control in the Settings box was driven in a real browser and the change was read back:
a changed `lpn_project_*` record is Project, a changed other `lpn_*` key is This browser, a change
that reached neither is This session, both is a defect. One control per row is driven (a row of ten
checkboxes is one setting written by one handler). Run on Net3 with the box in its default state, so
rows that exist only on demand (a custom property, a colour-range editor, the EPANET-only accuracy
rows) are counted only when present. Regenerate with
`node dev/lpn-spike/setting-scope-browser-harness.js --write`.

<!-- INVENTORY:BEGIN (generated by dev/lpn-spike/setting-scope-browser-harness.js --write) -->
| Sub-heading | Controls | Project | This browser | This session |
|---|---|---|---|---|
| `lpn_set_sub_nodeSym` | 12 | 12 | 0 | 0 |
| `lpn_set_sub_nodeColors` | 4 | 4 | 0 | 0 |
| `lpn_set_sub_linkSym` | 18 | 18 | 0 | 0 |
| `lpn_set_sub_linkColors` | 5 | 5 | 0 | 0 |
| `lpn_set_sub_custLbl` | 7 | 7 | 0 | 0 |
| `lpn_set_sub_nodeLink` | 1 | 1 | 0 | 0 |
| `lpn_set_sub_mapDisplay` | 22 | 19 | 0 | 3 |
| `lpn_set_sub_page` | 3 | 0 | 3 | 0 |
| `lpn_set_sub_idPrefixes` | 8 | 8 | 0 | 0 |
| `lpn_set_sub_defaults` | 5 | 5 | 0 | 0 |
| `lpn_set_sub_customProps` | 10 | 10 | 0 | 0 |
| `lpn_set_sub_solver` | 3 | 2 | 1 | 0 |
| `lpn_set_sub_units` | 9 | 9 | 0 | 0 |
| `lpn_set_sub_time` | 8 | 8 | 0 | 0 |
| `lpn_set_sub_hydraulics` | 16 | 15 | 0 | 0 |
| `lpn_set_sub_energy` | 5 | 5 | 0 | 0 |
| `lpn_set_sub_quality` | 2 | 2 | 0 | 0 |
| **Total** | 138 | 130 | 4 | 3 |

Controls whose home is not their heading's default, as observed:

- `lpn_set_sub_mapDisplay`: Kind of server -- session
- `lpn_set_sub_mapDisplay`: Server address -- session
- `lpn_set_sub_mapDisplay`: WMS layer names -- session
- `lpn_set_sub_page`: Show the selection help -- browser
- `lpn_set_sub_page`: Show all properties on hover -- browser
- `lpn_set_sub_page`: Show override markers on the map -- browser
- `lpn_set_sub_solver`: Show the run progress box -- browser
- `lpn_set_sub_hydraulics`: Control set -- not driven
<!-- INVENTORY:END -->
