# Audit of "name / names / named / naming" in EngCalcs (read-only, master, 2026-12-21)

## 1. Counts and recommendation

| Category | Word occurrences (name, names, named, naming) | Non-optimal sense (my read) |
|---|---|---|
| 1a. `lib/lang.ec.en.php` values (visitor English) | 194 occurrences in 161 keys | 37 keys (about 41 sentences) use the sense "refer to, state, list, show"; about 12 more are borderline |
| 1b. English fallback strings in `js/*.js` only (not mirrored in the lang file) | 12 | 8 |
| 1b'. JS fallbacks that mirror the 37 lang keys above | about 75 string literals in `js/looped-network.js` | Same 37 sentences; must change in lockstep |
| 1c. Visitor pages in this repo (`privacy.php`, `User-Manual.php`, landing/calculator pages, About, Install, index) | 12 in `privacy.php`, 3 in `User-Manual.php` (all the `{name}` placeholder), 0 elsewhere | 2 |
| 2a. `CLAUDE.md` | 19 lines | 7 |
| 2b. `dev/*.md` (222 files, agent journals excluded) | 2,398 occurrences | about 880 lines match a verb-sense heuristic (upper bound; roughly half are true naming) |
| 2c. `dev/agents/*` journals and wishlists | 1,122 | not sampled for sense |
| 2d. Code comments, `js/*.js` | about 2,040 comment lines mention it (1,462 in `looped-network.js`) | about 770 lines match the verb heuristic, comments and code together |
| 2e. PHP comments (`Looped-Network.php`, `lib/*.php`, `spock.php`) | about 70 lines | about 35 |
| 2f. `dev/scripts`, `dev/english-friction/*.json`, `dev/*-spike` harnesses | 1,974, 1,285, 9,087 | Mostly identifiers (`.name`, `name=`, `$name`). Not worth hand review |
| `dev/terms.md` | 11 lines | 2 (headings at lines 695 and 733) |
| `dev/plain-sentences.md` | 1 line | 0 (line 76 is true naming) |
| Identifiers/keys | 42 lang keys contain "name"; JS has about 360 uses of the identifier `named` and 83 of `renamed`; about 2,300 uses of `name` in `looped-network.js` | Out of scope. Count only |

The sense you object to is almost entirely one verb pattern: "X names Y" meaning X refers to, lists, states or specifies Y. It lives in three families: EPANET import messages ("This file names a pattern"), Properties/scenario/library user-manual text ("the message names the elements"), and survey/GeoJSON import notes. It is not "pervasive" in the final visitor text as such; it is concentrated and fixable. In developer prose and comments the same verb is very common (about 40 percent of the hits I sampled), and there it also appears as "a check that cannot name what it is looking for".

### Recommended replacement table, by sense

| Current sense | Replace with | Example |
|---|---|---|
| "X names Y" = X refers to Y (a file, row, rule, control, group, pipe points at another element) | **refers to** | "These pipes refer to a junction that is not in the file" |
| "named in the file" = listed | **listed in** | "Listed in the file but not in this network" |
| "names the open scenario" / "the message names what uses it" = a display lists or reports it | **shows**, **lists**, **reports** | "shows the open scenario" |
| "the unit named in its label" = stated | **stated in** | "the unit stated in its label" |
| "the server you name" = typed an address | **the server whose address you type** | (matches Task 720 wording) |
| "names a head loss formula" = specifies | **specifies** | "This file specifies a head loss formula EPANET does not accept" |
| "Nothing is named {id}" where {id} is an ID | **has the ID** | "Nothing in this project has the ID {id}" |
| "name the seam in both briefs" (docs) | **state** or **cite** | "State the seam in both briefs" |

### What should stay (true naming)
Field labels and prompts "Name", "Name for this scenario/project/path", "Your name:"; "rename", "renamed", "unnamed", "Not named yet"; "a control set named {name}", "No control set is named {name}", "layers are named {prefix}...", "A new child is named after its parent", "an alternative named like the copy"; "{name}" placeholders standing for a project, scenario or alternative name; "place name", "place-name service", "Search by name", "Nothing found for that name" (a place name is a real name); "layer name", "feature name", "file name", "column names", "chemical name", "curve name", "WMS layer names"; "a cookie named after the calculator page" and the "Name" column header in `privacy.php`; "naming" in `spock.php` (the title-event telemetry where a visitor really names a calculation).

### Could a check hold the rule afterward?
Yes, narrowly. Add a check beside `dev/scripts/plain_english_swap_check.php` (it already reads English `$ec_lang` values only and is the right home) that fails on these patterns in English values and in `pc.<key> || '<literal>'` fallbacks:
`\b(names|naming)\s+(a|an|the|its|each|every|one|both|no|any|these|those|this|that|fewer|two)\b`, `\bnamed\s+(in|by|below|above|beside|here)\b`, `\b(file|row|rule|message|tip|group|control|pipe|pipes|junction|junctions|report|button|column|line|lines|header|key|it|they|which|that)\s+names?\b`, plus "named" immediately followed by a digit or placeholder only when preceded by "is" with an ID placeholder.
An allow list keyed on the exact sentence (like `english-key-rulings.json`) covers true naming. Dry run of the first three patterns against the current file hits 37 keys; of those about 34 are real, 3 are false positives (`lpn_guide_tb_dim_term` "Dimmed names", `lpn_library_import_added` "Copied in: {names}", `lpn_ctlset_load_renamed`/`import_renamed` "{names}"), so about 8 percent false positives on today's text, and near zero once those few are allow-listed. A check on developer prose or comments is not worth it (false-positive rate would be above 50 percent).

## 2. Category 1a: every flagged hit in `lib/lang.ec.en.php`

Format: line | key | sense | proposed verb | rewritten sentence. Original shown in the second line where it is not obvious. Every one of these also exists as an English fallback string in `js/looped-network.js` and must be changed there too, in the same commit (the js fallback check compares them).

A. Clear (the verb means refer to, list, state, specify)

1. 734 `lpn_field_meter_total_tip` | "the junction named below" = identified below | state | "Total added to the junction stated below."
2. 742 `lpn_meter_pipe_unknown` | "is named {id}" where {id} is an ID | give | "Nothing in this project has the ID {id}, so the customer was left where it was."
3. 746 `lpn_meter_pattern_unknown` | same | give | "No pattern in this project has the ID {id}, so the customer was left as it was."
4. 763 `lpn_inp_export_flat_customers` | "a demand row on the junction ..., named with the customer's tag" = identified by the tag (do not use "labeled": Label is our Notation term) | identify | "...is written as a demand row on the junction each customer is assigned to, identified by the customer's tag."
5. 1074 `lpn_guide_find_examples_def` | "Both conditions must name the same kind of element" | refer to | "Both conditions must refer to the same kind of element"
6. 1087 `lpn_guide_scn_open_def` | "The Scenario button ... names the open scenario and counts its overrides" | show | "shows the open scenario and counts its overrides"
7. 1089 `lpn_guide_scn_marks_def` (two hits) | "Its tip names the alternative that holds it" | state | "Its tip states the alternative that holds it"; "after a confirmation that names where the value goes" | state | "after a confirmation that states where the value goes"
8. 1114 `lpn_guide_lib_refs_def` | "The message names the elements that use it" | list | "The message lists the elements that use it"
9. 1116 `lpn_guide_lib_scn_def` (two hits) | "A control or rule that names an element which is inactive" and "One that names an element the project does not have" | refer to | "...that refers to an element which is inactive..." / "One that refers to an element the project does not have"
10. 1130 `lpn_guide_prop_edit_def` | "the unit named in its label" | state | "the unit stated in its label"
11. 1164 `lpn_guide_mn_list_def` | "rows named from the project or the browser, such as scenario names" | take text from | "rows whose text comes from the project or the browser, such as scenario names" (the second "names" stays)
12. 1236 `lpn_guide_cal_example_def` | "names Junction 99 as not in the network" | report | "reports Junction 99 as not in the network"
13. 1828 `lpn_change_type_rules` (two hits) | "These rule lines name a link by its kind, and will name its new kind instead:" | refer to | "These rule lines refer to a link by its kind, and will refer to its new kind instead:"
14. 2117 `lpn_profile_file_missing` and 4426 `lpn_calib_missing` | "Named in the file but not in this network: {ids}." | list | "Listed in the file but not in this network: {ids}."
15. 2118 `lpn_profile_file_short` | "The file names fewer than two nodes" | list | "The file lists fewer than two nodes in this network, so there is no profile to draw."
16. 2361 `lpn_status_inp_exported_no_picture` | "so the .inp names none" | refer to | "so the .inp refers to none; in EPANET, add it with View > Backdrop > Load."
17. 2504 `lpn_inp_backdrop_attached_other` | "The file names {file}, which is a different name." | refer to | "The file refers to {file}, which has a different name." (the final "name" is true naming)
18. 2506 `lpn_inp_drop_headloss` | "This file names a head loss formula EPANET does not accept" | specify | "This file specifies a head loss formula EPANET does not accept, so ..."
19. 2521 `lpn_inp_drop_assembly_kind` | "These groups name an element that is not the kind the group needs" | refer to | "These groups refer to an element that is not the kind the group needs, ..."
20. 2541 `lpn_inp_drop_missing_default_pattern` | "names a pattern that the file does not define" | refer to | "The Pattern option of this file refers to a pattern that the file does not define."
21. 2554 `lpn_inp_drop_backdrop` | "This file names a background picture but does not contain the picture itself" | refer to | "This file refers to a background picture but does not contain it."
22. 2555 `lpn_inp_drop_dangling` | "These pipes name a junction that is not in the file" | refer to | "These pipes refer to a junction that is not in the file, so they were left out."
23. 2556 `lpn_inp_drop_units` | "The flow unit named in this file" | state | "The flow unit stated in this file is not one this page knows, ..."
24. 3467 `lpn_cp_design_tip` | "the characters field named by that choice" | select | "the characters field selected by that choice"
25. 4219 `lpn_source_quality_tip` | "in the units named beside the chemical" | state | "in the units stated beside the chemical"
26. 5141 `lpn_ds_intro` | "the answer names the limiting reporting step" | state | "the answer states the limiting reporting step"
27. 5189 `lpn_file_import_survey_tip` | "no row is ever dropped without being named" | list | "no row is ever dropped without being listed"
28. 5226 `lpn_gjnet_note_skip_no_node` | "the start or end node named is not in the file" | refer to | "the start or end node it refers to is not in the file"
29. 5371 `lpn_survey_err_ambiguous_coord` | "Leave only one of them named as the {axis}" | give | "Leave only one of them set as the {axis} and try again." (or "marked as")
30. 5388 `lpn_survey_note_header_unread` | "it names no columns this page knows" | contain | "it contains no column names this page knows"
31. 5424 `lpn_survey_note_join_missing` | "JPN or CPN names a point not in this file" | refer to | "JPN or CPN refers to a point not in this file or project, no pipe drawn for it."
32. 5467 `lpn_diag_demand_pattern_refused` | "These junctions name a demand pattern that does not exist" | refer to | "These junctions refer to a demand pattern that does not exist."
33. 5509 `lpn_gis_note` | "to the server you name" | type | "to the server whose address you typed." (matches CLAUDE.md "a server whose address was typed in")
34. 3640 `lpn_sm_help`, two hits | "it first names any value an alternative it skips also overrides" | list | "it first lists any value an alternative it skips also overrides"; "the message names what uses it" | list | "the message lists what uses it". The other seven "name" uses in this key are true naming (named after, named like, chosen by name, carry its name).
35. 1050/1158/1159 `lpn_guide_dimmed`, `lpn_guide_tb_dim_term`, `lpn_guide_tb_dim_def` | "dimmed name" = a toolbar button's name | keep (true noun), but it is the very word Tom disliked in a status context; consider "A dimmed button name" if he wants it. Low priority.

B. Borderline (a "name" that is really an ID or a key; Tom's call)

36. 5408-5410 `lpn_survey_note_id_duplicate/_taken/_invalid` | "Name already used earlier in this file, new name assigned." The thing is the point ID | give | "ID already used earlier in this file, new ID assigned."
37. 5413 `lpn_survey_codes_tip` | "JPN followed by a point name" | state | "JPN followed by a point ID"
38. 4747 `lpn_library_rule_tip` | "Line 1: Name of rule, "RULE 1"." EPANET calls it the rule ID | state | "Line 1: Rule ID, "RULE 1"."
39. 598 `bpn_id_tip` | "Name of this pipe line. Other lines refer to it in the Upstream column." The key is `id`; the sentence says name | identify | "ID of this pipe line. ..."
40. 3477 `lpn_cp_key_tip` | "A property is stored under this name." The field is a Key | call | "A property is stored under this key."
41. 1297 `lpn_fb_sends` | "the name of this page" | state | "which page you were on" (page name is not a name the visitor gave)
42. 4720 `lpn_ctlset_missing`, `lpn_ctlset_import_made` | "named {name}" | keep, it is the set's real name
43. 2202/4841 consent strings "no name, no pipes, no project" | keep (your own name), but "no project name" would be exact
44. 1136 `lpn_guide_prop_multi_def` "headed by the name of the type" | keep, it is the heading text

C. Confirmed true naming in lang file, no action (about 110 keys): `ec_name_placeholder`, `contactYourName`, `lpn_guide_page_desc`, `lpn_guide_page_what`, `lpn_status_*` with {name}, `lpn_copy_of`, `lpn_convas_done`, all `lpn_scenario_*`, `lpn_sm_*` (name_taken, merge, copy, delete, rename), `lpn_ovl_*`, `lpn_ctlset_*` prompts/rename/empty/taken/import, `lpn_library_import_*` ({names} lists), `lpn_profile_prompt_name`, `lpn_profile_delete_confirm`, `lpn_prompt_project_name`, `lpn_inpup_newscn_name`, `lpn_inpalt_name`, `lpn_lock_*`, `lpn_close_*`, `lpn_saveas_*`, `lpn_crs_name(_tip)`, `lpn_crs_place`, `lpn_search_*` (place-name service), `lpn_mapgeo_*` (place name), `lpn_geojson_import_renamed(_one)` (feature names), `lpn_dxf_note_blocks` (layers are named), `lpn_wtg_export_scn_name`, `lpn_gis_wms_layers`, `lpn_gis_err_layers`, `lpn_library_curve_values_tip`, `lpn_result_concentration_tip`, `lpn_guide_cmp_cols_def`, `lpn_guide_rr_what_def`, `lpn_guide_set_search_def`, `lpn_guide_tb_row_def`, `lpn_guide_lib_import_def`, `lpn_export_goes_scenario`, `lpn_pump_effic_unstated` ("called {name}").

## 3. Category 1b: English strings that exist only in `js/*.js` (not in the lang file)

| Location | Current | Sense | Proposed |
|---|---|---|---|
| `js/lpn-wtg-export.js:536` | "Reservoir X names head pattern P, which the project does not define." | refers | "Reservoir X refers to head pattern P, ..." |
| `js/lpn-wtg-export.js:549` | "Tank X names volume curve C, ..." | refers | "Tank X refers to volume curve C, ..." |
| `js/lpn-wtg-export.js:939` | "Pump X names speed pattern P, ..." | refers | "Pump X refers to speed pattern P, ..." |
| `js/looped-network.js:47900-47901` | "Reservoir {id} names a head pattern that this project does not define." / "Tank {id} names a volume curve ..." | refers | "refers to" (same two) |
| `js/looped-network.js:93441` | "These controls name an element that is no longer in this project, so they were left out: {ids}" | refers | "These controls refer to an element that is no longer in this project, ..." |
| `js/looped-network.js:93448` | "These rules name an element that is no longer in this project, ..." | refers | "These rules refer to an element ..." |
| `js/lpn-geojson.js:391` | "...in this project's own units, named in units, exactly as typed" and "the gradient unit named in units" | states | "stated in units" (twice) |
| `js/lpn-native-msx.js:242` | "a name that is not defined / already used / a reserved word" | true name | keep (EPANET-MSX error text) |
| `js/lpn-wtg-export.js:1058` | "its name is empty, or already used ... (capitals do not tell names apart)" | true name | keep |
| `js/lpn-search.js` (17 strings), `js/lpn-survey.js:934-952` | place name, Name already... | true name / ID | same decisions as lang keys above |

Note the 37 lang keys of section 2 are mirrored as `pc.<key> || '<literal>'` literals in `js/looped-network.js` (for example lines 8028, 43633, 46720, 50299-50410, 52192, 91057...). `js_fallback_string_check.php` already ties them to the lang values, so editing both together is a mechanical change.

## 4. Category 1c: visitor pages in this repo

- `privacy.php:54` "...and one to a GIS server named in the project." | state | "a GIS server whose address is stored in the project." (Task 720 wording)
- `privacy.php:205` "opening it makes requests to the server it names." | state | "to the server whose address it holds."
- Keep: `privacy.php:70,141` "page name" (a page's actual name), `95` "your name", `150` the "Name" column header, `151` "A cookie named after the calculator page", `184` "Search for a place by name", `191` "the project's name".
- No hits in `About.php`, `index.php`, `Install.php`, `terms.php`, `consent.php`, `README.md`, the landing pages of this repo, or `lib/GuideChapters.lib.php`. The user manual's text is the `lpn_guide_*` keys in section 2. `contact.php`, `formmail.php`, `lpn-lock.php`, `HeadersFooters.lib.php` hits are HTML attributes and PHP variables only.
- `spock.php` "Naming a calculation / Naming events" is operator-only telemetry and true naming; keep.

## 5. Category 2: developer prose

### Counts per file (occurrences of name/names/named/naming)
CLAUDE.md 19 lines (7 verb-sense); dev/terms.md 11 (2); dev/plain-sentences.md 1 (0); dev/session-handoff.md 13 (about 4); dev/language-strings.md 26 (about 6); dev/english-friction/1017-qa-report.md 280 (213 matched my verb heuristic, mostly QA quoting of strings); dev/scenario-alternatives.md 96 (34); dev/roadmap-closed-ids.md 120 (50); dev/enforceable-rules-survey.md 54 (30); dev/import-export-scenarios.md 52 (25); dev/automated-checks.md 38 (20); dev/wtg-export.md 42 (16); dev/lpn-file-lock-test-punchlist.md 60 (15); dev/positioning.md 37 (5); dev/ROADMAP.md 31 (about 10); dev/editorial-review.md 32; dev/tip-and-selection-audit.md 31; dev/agents journals: pre-reviewer 170, market-researcher 168, utility-planning-engineer 151, interface-designer 127, data-entry-clerk 74. Code comments: `js/looped-network.js` about 1,460 comment lines, `js/lpn-inp.js` 119, `js/lpn-epanet.js` 58, `js/lpn-survey.js` 47, `js/lpn-time.js` 40, `js/lpn-geojson.js` 30, `js/lpn-wtg-export.js` 29, `js/lpn-terrain.js` 27, `Looped-Network.php` about 60.

### Fifteen representative examples
1. `CLAUDE.md:47` "A public menu label naming a real collection may be plural." -> "referring to".
2. `CLAUDE.md:51` "Name the seam in both briefs, or sequence them." -> "State the seam".
3. `CLAUDE.md:65` "name shared SEAMS in both briefs" -> "state".
4. `CLAUDE.md:191,194` "refused by name in both" -> "refused specifically in both" (or "refused with the cause stated").
5. `CLAUDE.md:211` "a server the visitor names" -> "a server whose address the visitor types".
6. `CLAUDE.md:353` "Which family a field names is a per-page choice." -> "declares".
7. `CLAUDE.md:200` "never 'named', in visitor strings" is a rule about the word and stays; it should also list "names" (verb) so the rule is complete.
8. `dev/terms.md:695` "Short code that names one item, like J-1 or P-12" -> "that identifies one item". Tom edits this file; list for him.
9. `dev/terms.md:733` "Words, values, or names the program writes beside a pipe or point" -> true naming noun; keep.
10. `dev/scenario-alternatives.md:43` "scenario -> the alternative it names for the property's category" -> "references".
11. `dev/enforceable-rules-survey.md:49` "a page's 'units' => 'x' names a real family" -> "references".
12. `dev/automated-checks.md:19,21` "Every icon this suite NAMES is one Icons.lib.php draws", "Every DOM id this suite NAMES" -> "references". (Capitalized to stress, which is the meaning we are rejecting.)
13. `dev/testing-notes.md:160,163,204` "a curve nothing defines is disclosed by name", "a pump naming no curve", "names the file" -> "refers to / lists".
14. `js/lpn-inp.js:15` "An .inp names its flow unit" -> "states"; `js/lpn-epanet.js:322,348` "[ENERGY] row naming a link", "EVERY ROW THAT NAMES AN ELEMENT NAMES ONE THIS FILE DECLARES" -> "refers to".
15. `js/lpn-time.js:282,284,302` "A SENTENCE NAMING AN ELEMENT THAT NO LONGER EXISTS", "A control names an element on BOTH sides" -> "referring to"; `Looped-Network.php:1005` "it names the ELEMENT you opened ... where this names the BOX" -> "shows".
`dev/plain-sentences.md` (do not edit): its one hit, line 76, is true naming ("give a name to these inputs"). Nothing for Tom to rule on there. Tom's own `dev/terms.md` has lines 3, 7, 9, 11, 17 that use "name" for the plain-words concept name; those are true naming.

## 6. Suggested sequencing if Tom approves building
1. Lang file plus JS fallback literals plus `privacy.php` for the 33 clear keys and 8 JS-only strings, one commit, followed by regeneration of translation payloads by the orchestrator (the English values change, so `detect_english_drift` will flag them; none needs retranslation sprint unless Tom wants it).
2. Add the narrow check with its allow list.
3. CLAUDE.md edits (7 lines) and `dev/terms.md` two headings for Tom. Leave comments and journals alone except when a file is edited for another reason, since rewriting 800 comment lines has no visitor effect.
4. Borderline ID items (survey notes, rule ID, `bpn_id_tip`, key tip) as one question to Tom.
