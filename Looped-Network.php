<?php
require_once('lib/base.inc.php');
// **ONE ADDRESS FOR THE APP, AND THE MOVE HAPPENS HERE RATHER THAN IN .htaccess** (Task 625, Tom
// 2026-09-10: *"hawsedc.com/engcalcs/Looped-Network.php: 301. I agree."*). An Apache rule on this
// script path would LOOP: librewaternet.org rewrites `/app/` onto this file internally, so the
// rule would fire on the rewritten request and bounce it straight back. ecCanonicalRedirectTarget()
// tests the address the visitor actually asked for, so it cannot; and it is gated on a DECLARED
// host, so dev.hawsedc.com and a local checkout are never moved. BEFORE echoHeader(), because a
// redirect after one byte of output is not a redirect.
$ec_app_move = ecCanonicalRedirectTarget(
	isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '',
	isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
	EC_CANONICAL_HOST_DECLARED, CANONICAL_ORIGIN, EC_CANONICAL_HOST);
if ($ec_app_move !== null && (!isset($_SERVER['REQUEST_METHOD'])
		|| $_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'HEAD')) {
	header('Location: ' . $ec_app_move, true, 301);
	exit;
}
$html_title = $ec_lang['lpn_main_title'];
$html_desc = $ec_lang['lpn_main_desc'];
// **NO "Save this calculation" BOX ON THIS PAGE** (Tom, 2026-08-18). The fourth argument hides it.
// That box names a calculation and puts the name in the URL, which is exactly right for a
// form-and-an-answer page and meaningless here: an lpn project is saved to a FILE or to the browser
// library, and File > Save is the control that does it.
// **"EngCalcsApp": THE SUITE NAVBAR AND THE H1/WELCOME BLOCK ARE SUPPRESSED** (Task 625). This
// page has its own menu bar, toolbar and tab strip; the suite's navbar made a fourth, carried a
// SECOND Help menu, and its Install and language picker are the two doors that moved rather than
// went (Help > Install app, and the Language menu, both built in js/looped-network.js).
// **THE ONE MARKER FOR WHERE A SETTING IS KEPT** (Task 739, Tom 2026-09-28: *"Systematically
// disclose to users where things are stored."*). `project` is the file, `browser` is this device,
// `session` is forgotten on reload. One key per class, reused by every sub-heading and row;
// dev/setting-scope.md is the inventory and setting-scope-check.php holds it true.
function lpnSavedMark($class) {
	global $ec_lang;
	return '<span class="lpn-saved" data-saved-class="' . $class . '">'
		. htmlspecialchars($ec_lang['lpn_saved_' . $class]) . '</span>';
}
// The browser's form restore pours stale values into this page's script-built controls by position
// (js/no-form-restore.js). It must be in <head>, ahead of the body, so it is inlined, not a module.
echoHeader("EngCalcsApp", $html_title,
	'<script>' . file_get_contents(__DIR__ . '/js/no-form-restore.js') . '</script>', false);
?>
<?php // **NO PAGE TITLES HERE ANY MORE** (Task 625). The h2 description, the "Hide these titles"
      // link and the inline visibility script that used to stand here are gone with the suite
      // chrome, and so is the Settings row that toggled them: a control that hides nothing is
      // worse than no control. $html_desc still feeds <meta name="Description"> and og:description
      // from echoHTMLHead(), which is where a search engine reads it -- nothing about discovery
      // depended on the words being painted over the map. ?>

<?php
// The "View printable" wiring that used to sit here has been REMOVED (2026-08-06). It was copied
// from echoCalculatorForm() along with the rest of this page's hand-built form, but the BUTTON it
// binds to is emitted by that library function's tail, which this page does not call -- so
// getElementById('btn-printable') was null and the listener threw a TypeError on every single page
// load. Found by driving the real page in headless Chromium; it had been in the console since the
// page was written. Not replaced with a null guard: that would leave a listener for a button that
// does not exist. A printable view for this page would be a feature (§13: nobody prints these,
// everybody screenshots), not a stray listener.
?>
<form id="formInput" action="javascript:EngCalcs.submitForm()" method="post">
	<?php // Restore Defaults' removal freed enough headroom to put the six selectors on the same
	      // line as the US/SI row instead of a line of their own (Tom, 2026-07-30). A flex wrapper,
	      // not a merge into one <div>: echoUnitsRow() keeps its own collapse toggle untouched, and
	      // flex-wrap lets the two pieces re-flow onto separate lines on a narrow screen without any
	      // extra markup -- the wrap-first-as-a-table/div behavior Tom asked for falls out of
	      // flex-wrap for free. ?>
	<?php // The units block is a SECTION OF THE SETTINGS PANEL (Tom, 2026-08-08). It lived
	      // in a popover of its own from Task 211 until then, which cost Tom himself two failed
	      // attempts to find it three days after he chose the location -- "I can't see them at all".
	      // It is rendered here, hidden, and MOVED into the panel by rebuildSettingsFields(); the
	      // selects must be server-rendered (echoUnitSelect) to keep their unit families and option
	      // values, so the node is adopted rather than rebuilt. Task 211's reason for getting them
	      // off the page -- seven permanent dropdowns spending the scarcest thing this page has,
	      // vertical room above the map -- still holds and is still honoured; they are simply behind
	      // ONE door now instead of a second one nobody found. The US/SI preset row comes with them,
	      // because it is the same decision at a coarser grain.
	      // SETTINGS, not View: a unit system is a property of the calculation, not of the look at it
	      // (Tom, 2026-08-04, overruling the first version -- "View menu traditionally is about
	      // camera-related (or layer-related) stuff"). ?>
	<div id="lpn_units_holder" class="d-print-none" style="display:none">
	<div id="lpn_units_block">
	<div class="d-flex flex-wrap align-items-center" style="gap:4px 12px">
	<?php echoUnitsRow(false, true); // hide Restore Defaults -- this page has no cookie to restore (Tom, 2026-07-30) ?>
	<?php // Six selectors (Tom, 2026-07-30, +Velocity added answering "are there others?"):
	      // Length/Map is declarative-only (AutoCAD-style grid units, no SI conversion -- see the
	      // lengthField() comment in looped-network.js) and is deliberately its own selector, NOT
	      // shared with Elevation/Head, even though both happen to use family distance_site vs
	      // total_head -- conflating "this labels a grid unit" with "this converts a real
	      // quantity" under one control was confusing in practice. Elevation and (reservoir) Fixed
	      // Head share ONE selector on purpose: both are real vertical-datum quantities on the
	      // same energy scale, and letting them diverge would make elev+pressure-head arithmetic
	      // meaningless. Pressure and Velocity have no INPUT field (they're solve results,
	      // canonically shown in the property popups per Tom, 2026-07-30), but the selectors are
	      // established now so results render in the right unit from the start.
	      //
	      // ROUGHNESS NOW HAS A UNIT SELECTOR, and it is the one selector here that is conditional
	      // (ROADMAP Task 271). Manning n and Hazen-Williams C are dimensionless; Darcy-Weisbach
	      // roughness height e is a LENGTH. Rather than three roughness fields, there is one whose
	      // MEANING follows settings.method -- exactly what bpn_ does (bpnUpdateMethodUI()) -- and
	      // this select is shown only under Darcy-Weisbach. It is server-rendered like every other
	      // one so it keeps its unit family and is visible to the us/si preset buttons; hiding it
	      // is a display decision made later, in applyMethodUI(). ?>
	<?php // **ONE SET OF UNITS, NOT AN INPUT SET AND A RESULT SET** (ROADMAP Task 522, Tom 2026-08-24:
	      // "we shouldn't allow them to be independent or to diverge"). Task 422 split this strip in
	      // two, with flow, elevation/head and pressure appearing in both rows; changing one row's
	      // Pressure while the other stayed put is a state a user cannot tell from a bug, and that is
	      // exactly how Task 521's real bug was misread as a legitimate difference.
	      //
	      // ONE SELECTOR PER QUANTITY, so a number is either in the unit this strip names or the page
	      // is wrong. Velocity and gradient sit here because they always did -- they are results-only
	      // and never had an input twin, which is why "one set" is the old input set PLUS two.
	      //
	      // No group heading now that there is one group: the Settings box already stands this block
	      // under its own "Units" sub-heading, and a second identical word under it is noise. ?>
	<?php // **EACH SELECTOR IS TWO LINES: THE NAME ABOVE, THE CONTROL BELOW** (ROADMAP Task 424, Tom
	      // 2026-08-18, twice). Side by side, eight name+select pairs make the widest thing in the
	      // Settings box by a distance, and the box then has to be as wide as the strip. Stacked, a
	      // pair is as wide as the longer of its two halves instead of their sum, so the whole strip
	      // wraps into a couple of tidy rows inside a sensible box.
	      //
	      // A <span> per pair, not a <label>: a wrapping <label> would make the name text a second
	      // click target for the select -- which on a narrow box means a stray tap opens a dropdown
	      // the user was only reading. Each select still gets its accessible name (ROADMAP Task 685)
	      // from the same string this span shows, passed straight to echoUnitSelect() as aria-label
	      // rather than tied through the span's id -- one fewer id to keep in sync with the name. ?>
	<div class="d-print-none" id="lpn_units_strip">
		<div id="lpn_units_all" class="lpn-units-group">
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_units_length']?></span><?php echoUnitSelect('lpn_u_length', 'distance_site', '', $ec_lang['lpn_units_length']); ?></span>
		<?php // DERIVED AND READ-ONLY (Task 693, in 696): what the coordinates are in, which is a fact
		      // the coordinate system states rather than a choice. No select, so nothing clones it
		      // and nothing converts through it. Filled by refreshMapCoordsUnit(). ?>
		<span class="lpn-units-item" id="lpn_u_mapcoords_row"><span class="lpn-units-name"><?=$ec_lang['lpn_units_mapcoords']?></span><span id="lpn_u_mapcoords" class="lpn-units-derived"></span></span>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_field_diameter']?></span><?php echoUnitSelect('lpn_u_diameter', 'distance_small', '', $ec_lang['lpn_field_diameter']); ?></span>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_units_elevhead']?></span><?php echoUnitSelect('lpn_u_elevhead', 'total_head', '', $ec_lang['lpn_units_elevhead']); ?></span>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_result_pressure']?></span><?php echoUnitSelect('lpn_u_pressure', 'partial_head', '', $ec_lang['lpn_result_pressure']); ?></span>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_result_flow']?></span><?php echoUnitSelect('lpn_u_flow', 'flow_epanet', '', $ec_lang['lpn_result_flow']); ?></span>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_result_velocity']?></span><?php echoUnitSelect('lpn_u_velocity', 'velocity', '', $ec_lang['lpn_result_velocity']); ?></span>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_result_gradient']?></span><?php echoUnitSelect('lpn_u_gradient', 'gradient', '', $ec_lang['lpn_result_gradient']); ?></span>
		<?php // RESULTS-ONLY, like Velocity and Head loss gradient beside it: nothing on this page is
		      // typed in hours. A source share is a percentage and has no selector at all. ?>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_result_water_age']?></span><?php echoUnitSelect('lpn_u_age', 'elapsed_time', '', $ec_lang['lpn_result_water_age']); ?></span>
		<?php // The tank volumes typed (Minimum volume) and solved (Available volume, Initial volume) alike, like Length. A volume curve's ordinates are outside it: they stay in the file's length cubed, with the curve's abscissa. ?>
		<span class="lpn-units-item"><span class="lpn-units-name"><?=$ec_lang['lpn_curve_volume_col']?></span><?php echoUnitSelect('lpn_u_volume', 'volume_tank', '', $ec_lang['lpn_curve_volume_col']); ?></span>
		<span class="lpn-units-item" id="lpn_u_roughness_row"><span class="lpn-units-name"><?=$ec_lang['lpn_field_roughness']?></span><?php echoUnitSelect('lpn_u_roughness', 'roughness', '', $ec_lang['lpn_field_roughness']); ?></span>
		</div>
	</div><?php // #lpn_units_strip ?>
	</div><?php // the flex wrapper ?>
	</div><?php // #lpn_units_block -- the node rebuildSettingsFields() adopts into the panel ?>
	</div><?php // #lpn_units_holder -- parking spot; every div here is labelled because an unclosed
	            // one in this block once swallowed the whole page (Task 211, 2026-08-04) ?>
	<?php // Menu, toolbar, tabs, map -- top to bottom (ROADMAP Task 211, revised 2026-08-04 after Tom
	      // saw the first version rendered). The MENU holds everything; the TOOLBAR is the high-use
	      // subset of it, which is the conventional relationship between the two and the reason
	      // duplication between them is correct rather than sloppy. The TAB STRIP sits last, directly
	      // on top of the map, the way a PDF editor's document tabs and AutoCAD's layout tabs do:
	      // the tab is the document, and the document is what is under it. The first version put the
	      // strip above the toolbar on the argument that the toolbar is per-document state; with a
	      // real menu bar above it that argument stops paying for itself, because the strip then sits
	      // in the middle of the chrome instead of against the thing it names. ?>
	<div class="d-print-none" id="lpn_menubar"></div>
<?php // **THE MENU CUE: it starts where the eye already is and points UP** (Ida's re-diagnosis,
      // dev/app-chrome-postdivorce-recommendations.md section F item 4). Two of three testers never
      // found the menu bar. It is not a paint problem -- both rows are painted identically, which
      // is the thing she retracted -- it is salience and genre: 5 items against 22, 401 px of ink
      // against 1,260, 1.05em icons against 1.35em, and a labelled nav-style row sitting under an
      // icon-only tool palette. MAH named it unprompted: the menu bar "belonged to the site".
      //
      // **PARITY IS NOT THE TARGET.** Five categories SHOULD be smaller than twenty-two tools, and
      // padding the bar with invented glyphs would be decoration. So this does not try to make the
      // menu bar louder. It meets the reader where they are looking.
      //
      // **AND IT DOES NOT REPEAT THE ONE DOCUMENTED FAILURE.** The Hide-titles highlight was missed
      // at four seconds AND at 120 (Task 616) because it marked a row nobody was looking at. This
      // is anchored to the TOOLBAR's top edge -- the row the evidence says the eye reaches first --
      // and its arrow points at the bar above.
      //
      // Placed in markup rather than built in JS so the id resolves and the string is translated
      // like every other; shown, positioned and retired by js/looped-network.js. ?>
	<div class="d-print-none" id="lpn_toolbar"></div>
	<div class="d-print-none" id="lpn_tabs"></div>
	<?php // Lock banner (Task 195 Phase 2). Empty and hidden until either someone else holds the lock
	      // on the project file (read-only, red) or something needs warning about but not blocking --
	      // no server to lock against, or a linked file that has gone missing (amber). renderBanner()
	      // in js/looped-network.js fills it and sets the colors; read-only wins when both apply. ?>
	<div class="d-print-none" id="lpn_lock_banner" role="status" style="display:none;margin:4px 0;padding:6px 8px;border:1px solid var(--ec-warn-border);background:var(--ec-warn-bg)"></div>
	<?php // `multiple` is the EXPERT shortcut for Task 276: pick the picture and its world file
	      // together and the registration happens with no further step. Picking only the picture is
	      // the ordinary path, and it now asks for NOTHING further (Task 297, Tom 2026-08-13: "We
	      // don't ask for world file... We ask for a paste of World File contents") -- scaling waits
	      // in the Background image menu until the user goes looking for it. The second hidden input
	      // that the deleted offer dialog opened is gone with it. The accept list still has to name
	      // the world-file extensions explicitly -- image/* alone would hide them from the picker.
	      //
	      // FOUR PICTURE FORMATS AND THEIR WORLD FILES, NOT image/* AND NOT *.* (Tom, 2026-08-14:
	      // "Why not just png, jpg, and gif and their world files?"). Correct, plus BMP, and the
	      // list must stay short enough to read in one line -- a filter nobody can read is one
	      // nobody can check.
	      //   png / jpg / gif -- what a plan sheet or an aerial actually arrives as.
	      //   bmp             -- Tom's colleague exports utility maps as Windows BMP (2026-08-11,
	      //                      the file that prompted the re-encode in downscaleImage()).
	      // WEBP, AVIF AND SVG WERE HERE AND ARE GONE. Browsers decode all three, which is not the
	      // test: nobody has ever handed this page one. image/* had the opposite problem -- it
	      // offered TIFF, which NO browser decodes, so a GeoTIFF site plan was picked and then
	      // failed silently.
	      // EXTENSIONS ONLY, NO MIME TYPES (Tom, 2026-08-14: "Do we really need pjp, jpe, jfif?").
	      // No -- and naming image/jpeg was how they got in. A browser expands a MIME type to every
	      // extension registered for it, so one tidy token puts .jfif, .pjp, .pjpeg and .jpe in the
	      // dialog's filter, which is the clutter he was looking at. An extension list shows exactly
	      // what it says. Extensions in accept= have been honoured by mobile pickers for years, so
	      // the MIME half bought nothing.
	      // Paired picture-then-world-file, in Tom's own order, so a missing sidecar is visible.
	      // A SHORT LIST IS CHEAP HERE, which is what settles the argument: accept= only filters the
	      // dialog, "All files" is always one click away, and since Task 300 a file we cannot decode
	      // says so (lpn_backdrop_unreadable) instead of doing nothing. So the cost of omitting a
	      // format is one extra click and a clear message -- not a dead end. Add one back when
	      // somebody actually turns up holding it. ?>
	<input type="file" id="lpn_backdrop_file" multiple accept=".png,.pgw,.jpg,.jpeg,.jgw,.gif,.gfw,.bmp,.bpw,.wld" style="display:none">
	<?php // Project import (Task 195). Lives here in the page, not inside any popover body, because
	      // those bodies get rebuilt wholesale and would take the input's wired change handler with
	      // them -- the same reason lpn_backdrop_file sits here. ?>
	<input type="file" id="lpn_project_file" accept=".epp,.lwn,.json,application/json" style="display:none">
	<?php // EPANET import (Task 196). A SECOND picker rather than another accept type on the one
	      // above: the two feed different readers, and one input serving both would have to guess
	      // which from the extension -- a guess whose wrong answer is silent.
	      // BOTH of EPANET's formats: .inp is its documented text interchange format, .net is what
	      // its Windows UI saves when you press Save. The accept list only filters the PICKER; which
	      // format a chosen file really is gets decided from its first bytes, not its name. ?>
	<input type="file" id="lpn_inp_file" accept=".inp,.net,.msx,text/plain" multiple style="display:none">
	<input type="file" id="lpn_workspace_file" accept=".json,application/json" style="display:none">
	<?php // File > Open as lat/lon… (Task 447). THE ONE PICKER THAT TAKES BOTH KINDS, because the row
	      // it serves is the recovery path for a lon/lat network in either kind of file. Which reader
	      // a chosen file goes to is decided from its first character -- a project file is JSON --
	      // never from its name, so the accept list only tidies the picker. ?>
	<input type="file" id="lpn_geo_file" accept=".epp,.lwn,.json,.inp,.net,application/json,text/plain" style="display:none">
	<?php // File > Import surveyed points (Task 592). A FOURTH picker, and its own for the reason the
	      // three above are their own: this one lands points in the OPEN project instead of making a
	      // new tab, so an input shared with them would have to guess which act was meant. A text
	      // point list; the accept list only tidies the picker, as it does for the three above. ?>
	<?php // The Profile tab menu's EPANET .PRO picker (Task 604). Its own input: it sets the profile path, not a project. ?>
	<input type="file" id="lpn_profile_file" accept=".pro,.txt,text/plain" style="display:none">
	<input type="file" id="lpn_survey_file" accept=".csv,.txt,.pnt,.pts,text/csv,text/plain" style="display:none">
	<input type="file" id="lpn_geojson_file" accept=".geojson,.json,application/geo+json,application/json" style="display:none">
	<?php // Task 779: DXF and shapefile Shapes. Each its own input, as the GeoJSON one is; the shapefile one takes several files so a .shp can arrive with its .dbf and .prj. ?>
	<input type="file" id="lpn_dxf_shapes_file" accept=".dxf" style="display:none">
	<input type="file" id="lpn_shp_file" accept=".zip,.shp,.dbf,.prj,.cpg,.shx" multiple style="display:none">
	<?php // Library import (Task 611). A picker of its own, and it takes the same two extensions
	      // #lpn_project_file does because it reads the same kind of file -- but it lands somewhere
	      // else entirely: it copies one library (pipe types, fittings or curves) into the project
	      // already open, rather than opening the file as a project of its own. One input per
	      // destination, which is the rule the three above are already on. Here in the page rather
	      // than in the Libraries box body, because that body is rebuilt wholesale on every add,
	      // delete and section change and would take a wired change handler with it. ?>
	<input type="file" id="lpn_library_file" accept=".epp,.lwn,.json,application/json" style="display:none">
	<?php // Floating "choose target mode" step of the Position sequence (Task 146 Phase 2) --
	      // mirrors #lpn_settings_box's static-PHP-plus-JS-clamped-position pattern (position:fixed,
	      // positioned/clamped by showBackdropTargetPanel() in looped-network.js), not the spike's
	      // fixed center-screen placement. ?>
	<div id="lpn_backdrop_target_panel" class="d-print-none" style="display:none;position:fixed;z-index:30;background:var(--ec-box-bg);border:var(--ec-box-border);padding:8px;box-shadow:var(--ec-box-shadow)">
		<label for="lpn_backdrop_target_mode"><?=$ec_lang['lpn_backdrop_target_label']?></label>
		<select id="lpn_backdrop_target_mode">
			<option value="node"><?=$ec_lang['lpn_backdrop_target_node']?></option>
			<option value="free"><?=$ec_lang['lpn_backdrop_target_free']?></option>
			<option value="coords"><?=$ec_lang['lpn_backdrop_target_coords']?></option>
		</select>
		<button type="button" id="lpn_backdrop_target_continue"><?=$ec_lang['lpn_backdrop_continue']?></button>
	</div>
	<?php // #lpn_status USED TO BE HERE, a <p> in the page flow directly above the canvas, and that is
	      // exactly what made the map move (Tom, 2026-08-17: "Does not have to be long to push the map
	      // down. Anything does it."). It now lives on the canvas with the other live readouts --
	      // see #lpn_map_overlay_tl below. Nothing between the tabs and the map. ?>
	<?php // `lpn-map-wrap`: the margins a docked box takes from the map (Task 441, css/engcalcs.css). ?>
	<div class="lpn-map-wrap" style="overflow-x:auto;position:relative">
		<?php // **height="10000" IS A CURTAIN, NOT A GUESS, AND THE DIFFERENCE IS THE WHOLE POINT.**
		      //
		      // It used to say 500. That is a guess at the answer, and a guess drawn on screen is a
		      // stage the user WATCHES: the map appeared half-way up the window and then jumped once
		      // the page had finished assembling and applyMapHeight() could measure something true
		      // (Tom, 2026-08-15: *"Why set a map bottom at all when it can't be calculated?"*).
		      //
		      // Zero was tried first and is worse, which Tom caught immediately: *"I say that height
		      // 10000 is better so that we don't see the 'under construction' stuff."* A zero-height
		      // canvas does not show nothing -- it pulls the site footer, the nav and the legal row
		      // up into the viewport, so the first thing a visitor sees is the page's plumbing. A
		      // number far larger than any screen pushes all of that below the fold instead, and what
		      // shows while the page settles is an empty map area: the right shape, waiting.
		      //
		      // NOBODY CAN MISTAKE 10000 FOR AN ANSWER, which is what makes it safe. 500 was in the
		      // range of a real height, so it read as a decision and survived for months.
		      //
		      // The measurement is unaffected either way: flowBelowMap() is `body.bottom -
		      // svg.bottom`, and the canvas's own height appears in both terms, so it cancels. ?>
		<svg id="lpn_canvas" dir="ltr" width="100%" height="10000" style="border:1px solid var(--ec-map-frame);background:var(--lpn-map-bg)"></svg>
		<?php // Persistent mode signal, INSIDE the canvas (Tom, 2026-07-30, second look: "I envisioned
		      // the mode status in the canvas area since it's active like coordinates" -- moved from a
		      // <p> above the map to this overlay, matching #lpn_coords' own treatment below: an
		      // absolutely-positioned, small-font, translucent-background readout that lives where the
		      // "live" map state actually is). Top-left so it doesn't compete with the upper-right
		      // legend or the bottom-left coordinate tracker. Updated by setMode() in
		      // looped-network.js. ?>
		<?php // THE TOP-LEFT STACK. A COLUMN, not a set of boxes at hand-computed offsets: the mode
		      // hint wraps to two lines in several languages, so any second overlay placed at a
		      // fixed `top` would sit on top of it there and nowhere else. Flex column, so each row
		      // is placed by the one above it having been measured.
		      // **THIS STACK NEVER MOVES FOR A LEGEND; THE LEGEND MOVES FOR IT** (Tom, 2026-08-27).
		      // A top-inset custom property used to push this column down under a top-left
		      // legend, which put the mode line an inch down the map. placeLegends() in
		      // looped-network.js now dodges the legends around whatever is measured here instead.
		      // Only the mode hint is reserved against by zoomExtent() (overlayReserve). The
		      // diagnostic is deliberately NOT, because a diagnostic appears BECAUSE OF THE MODEL
		      // and the fit must not depend on the model -- the same rule that keeps
		      // applyMapHeight() off this path (dev/lpn-spike/map-height-harness.js).
		      //
		      // **z-index:6, THE GEOREFERENCING BAR'S THEN** (Perry's review, 2026-09-22, reported
		      // twice: at 390px on a fresh project, #lpn_examples_pane intercepted every press
		      // meant for the glyph). `.lpn-examples` is `margin:0 auto;max-width:68rem` -- at
		      // 1280px that centres it narrower than the viewport, clear of this row's left edge,
		      // but at 390px the max-width does nothing and the block spans the canvas, painting
		      // OVER this row because #lpn_empty_hint comes later in the DOM and neither had a
		      // z-index. `pointer-events:auto` on `.lpn-examples` covers its whole padding box, not
		      // just its buttons, so the glyph was hit-tested underneath rather than on top. A
		      // stacking context on this row, not a change to the examples pane, because every
		      // other reader of #lpn_map_overlay_tl already assumes plain DOM-order painting for
		      // its own children. ?>
		<div id="lpn_map_overlay_tl" class="d-print-none" style="position:absolute;top:4px;left:4px;right:calc(4px + var(--lpn-overlay-right, 0px));z-index:6;display:flex;flex-direction:row;align-items:flex-start;gap:4px;pointer-events:none">
			<?php // **THE MESSAGE LOG BUTTON LIVES WHERE THE MESSAGES DO** (ROADMAP Task 704; Tom,
			      // 2026-09-21, having used it: *"the button/glyph must be where the messages appear,
			      // and it must appear and possibly highlight while a message displays."*). It shipped
			      // in the bottom strip beside the scenario button and the coordinate readout, which
			      // is the opposite corner of the map from the thing it recalls. Ida, agreeing: *"That
			      // is a real defect, not a matter of taste, and I should have caught it before you
			      // did."*
			      //
			      // **THE FIXED START EDGE OF THE WHOLE COLUMN, OUTSIDE THE PART THE NOTICE COVERS.**
			      // #lpn_map_notice covers #lpn_mode_hint exactly while it shows, so a control placed
			      // inside that stack would be underneath a message half the time it was wanted. This
			      // overlay is therefore a ROW: the button, then everything that comes and goes. It
			      // reads [glyph] [whatever the map is currently saying] in reading order, in both
			      // states -- mode line showing and notice showing alike -- and in RTL too, because
			      // the row is plain `flex-direction:row` with no direction override, so the browser
			      // itself reverses the visual order under `dir="rtl"` and the glyph still leads.
			      // **#lpn_map_notice moved INTO #lpn_map_overlay_tl_col in this same change** (Perry's
			      // review, 2026-09-22): it used to be a sibling of this whole row, absolutely
			      // positioned at the MAP's own top-left corner with a physical `left:4px` -- which is
			      // where the glyph now sits, so the notice sat exactly on top of the glyph and its
			      // highlight for the whole time a message showed, in every language, and doubly so in
			      // RTL where the glyph is at the physical right and the notice was still nailed to the
			      // physical left. It is now a child of the column below, positioned with
			      // `inset-inline-start:0` rather than `left`, so it starts at the column's own start
			      // edge -- immediately after the glyph -- in either direction.
			      //
			      // **AND THE MESSAGE TEXT IS NEVER PUT ON THIS LINE.** Folding the sentence into the
			      // mode line is the obvious next step and is wrong: the mode hint already wraps to
			      // two lines in several languages, and a row that must fit a glyph and a sentence
			      // side by side at 320px in a language 40% longer than English fits neither. The two
			      // stay stacked, one covering the other, exactly as they were.
			      //
			      // Same size, font-size and translucent pill as the mode text beside it, so the row
			      // reads as one readout rather than as a control parked next to one.
			      //
			      // **HIGHLIGHTED WHILE A MESSAGE SHOWS** (Ida's ruling, and Tom's own words above:
			      // "possibly highlight while a message displays"). showNotice() in
			      // js/looped-network.js is the one door every notice and the standing
			      // map-unmeasurable warning already go through, so it is the one place that adds
			      // and removes .lpn-msglog-active -- on while #lpn_map_notice is showing text, off
			      // the moment it is cleared, whether by the eight-second timer or by a later
			      // message replacing it. pointer-events:auto on the button alone, because the row
			      // it sits in is otherwise inert like every overlay here, and it is one keyboard
			      // stop like every other icon button on this page. ?>
			<button type="button" id="lpn_msglog_btn" class="lpn-msglog-btn"></button>
			<?php // Everything that comes and goes, in the stack it has always been in. `position:
			      // relative` is load-bearing: #lpn_map_notice is absolutely positioned at THIS box's
			      // top-left, which is how it goes on covering the mode hint now that the column no
			      // longer starts at the map's own corner. One number to get right, not two that have
			      // to be kept in step. ?>
			<div id="lpn_map_overlay_tl_col" style="position:relative;flex:1 1 auto;min-width:0;display:flex;flex-direction:column;align-items:flex-start;gap:4px">
			<div id="lpn_mode_hint" style="font-size:11px;background:var(--ec-map-overlay-bg);padding:2px 6px"></div>
			<?php // ONE-SHOT NOTICES SIT ON THE MAP, IN THE MODE HINT'S SLOT, AND EXPIRE (Tom, 2026-08-17:
			      // saving a project put a line of text above the canvas and "moves the map down past the
			      // bottom of the screen" -- then answered his own question, "maybe covering or replacing
			      // the mode status temporarily"). Same move the mode hint itself made, for the same
			      // reason: a readout that comes and goes must not be in the page's FLOW, because
			      // everything below it moves when it arrives.
			      // It COVERS the mode hint rather than writing into it, so nothing has to coordinate:
			      // updateModeHint() keeps the hint underneath correct and the notice's expiry simply
			      // uncovers it. It is not measured by overlayReserve(), which is the point -- a
			      // transient must not change the fit, or every save would re-zoom the map.
			      //
			      // **A CHILD OF THIS COLUMN, NOT A SIBLING OF THE WHOLE ROW** (Perry's review,
			      // 2026-09-22, catching a defect the glyph move introduced). It used to sit outside
			      // #lpn_map_overlay_tl entirely, positioned with a physical `left:4px` against the
			      // MAP's own corner -- which is exactly where the glyph now lives, so the notice sat
			      // on top of the glyph and its highlight for the whole time a message showed, making
			      // both invisible and the highlight pointless. `inset-inline-start:0` rather than
			      // `left:0`, and `top:0` rather than `top:4px`, because this box's own position:relative
			      // origin -- inherited from the column, whose own top-left corner is already past the
			      // glyph and the 4px inset -- is the coordinate system now, not the map's. The logical
			      // property is what keeps this correct in RTL: the column's own start edge is its
			      // right edge under `dir="rtl"`, and `inset-inline-start` follows that automatically
			      // where a physical `left` would not. ?>
			<div id="lpn_map_notice" class="d-print-none" role="status" style="display:none;position:absolute;top:0;inset-inline-start:0;z-index:5;max-width:60%;font-size:11px;background:var(--ec-warn-bg);border:1px solid var(--ec-warn-border);padding:2px 6px;pointer-events:none"></div>
			<?php // **THE MESSAGE LOG IS AN ON-MAP LIST NOW, NOT A DIALOG** (ROADMAP Task 704, Tom
			      // 2026-09-22, live on port 8099: *"The alert paradigm is not a good UX for showing
			      // past messages. User expects them to descend below the glyph, below the Mode status
			      // in similar appearance that they originally had... fill the map below the Mode
			      // status line with old messages with oldest at the bottom."*). This supersedes
			      // Ida's 2026-09-21 dialog design, which his own use of the page overruled the next
			      // day -- a live browser pass outranks a design note nobody has used yet.
			      //
			      // A CHILD OF THIS COLUMN, directly under the mode-hint/notice slot, so it reads as
			      // the next line down rather than as a separate control. Newest row FIRST, matching
			      // `noticeLog`'s own order (newest first), so no re-sorting happens at render time.
			      // Hidden by default; toggleMessageLogPanel() in js/looped-network.js shows and fills
			      // it, sets `aria-expanded` on the button, and closes it again on a second press, on
			      // Escape, or on a click outside either the panel or the button. `max-height` is set
			      // in JS against the map's own measured height (never a bare CSS percentage, which
			      // would measure the OVERLAY's own auto height and cap nothing) so a long history
			      // scrolls inside the map instead of running off the bottom of it.
			      //
			      // pointer-events:auto because unlike the readouts above it this one is scrollable
			      // content, not a passive overlay; role="region" plus an aria-label from the same
			      // heading key the old dialog used, because a list with no name is unannounced to a
			      // screen reader even though it is visually obvious to a sighted user. ?>
			<div id="lpn_msglog_panel" class="lpn-msglog-panel d-print-none" role="region" aria-label="<?=htmlspecialchars($ec_lang['lpn_msglog_heading'])?>" style="display:none;position:relative;pointer-events:auto;overflow-y:auto;width:100%"></div>
			<?php // **THE SELECT-AREA INSTRUCTION BUBBLE** (Task 266, Tom 2026-09-07: *"Show an
			      // instructions popup bubble for how to continue and end the current mode."*). A
			      // box of its own rather than more text in the mode line, because it says
			      // something the mode line cannot: what the NEXT click will do, which changes
			      // between the first click and the second. It is empty and hidden except while
			      // that tool is running, and it is pointer-events:none like everything in this
			      // column -- an instruction you have to dismiss is an instruction in the way. ?>
			<div id="lpn_area_hint" class="lpn-area-hint" style="display:none"></div>
			<?php // The solver's standing diagnostic ("Add a reservoir"), true until the model
			      // changes. Deliberately NOT d-print-none: if the drawing on screen has no answers,
			      // a print of it should say why rather than look like a finished network. ?>
			<p id="lpn_status" class="ec-status-warn" style="display:none;max-width:60%;margin:0;font-size:11px;padding:2px 6px;background:var(--ec-warn-bg);border:1px solid var(--ec-warn-border)"><?php
			      // THE TEXT IS ITS OWN ELEMENT NOW, and that is the whole DOM change Task 207 asks
			      // of this box. setStatus() used to write the <p>'s textContent, which would wipe
			      // any sibling control on every solve; it writes #lpn_status_text instead, so the
			      // grievance button beside it survives. setStatus() is still the ONE writer here. ?><span id="lpn_status_text"></span><?php
			      // HIDE THIS MESSAGE (Tom, 2026-10-07: "I wish there were a way to dismiss error messages that I
			      // no longer want to see"). Its own sibling, so setStatus()'s write of the text cannot wipe it
			      // and it never touches the grievance button below. Shown only for a message the user can work
			      // past. A hidden message leaves NOTHING on the map (Tom, 2026-10-07: "Hidden means hidden"); it
			      // waits as the top row of the message history instead, where it is restored. In memory only. ?><button type="button" id="lpn_status_dismiss" class="lpn-status-x d-print-none" style="display:none" title="<?=htmlspecialchars($ec_lang['lpn_lock_dismiss'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_lock_dismiss'])?>">&times;</button><?php
			      // AND THE ENGINE-DIFFERENCE NOTES ARE THEIR OWN SPAN, because they are the only
			      // part of this box that EXPIRES on a clock of its own (Tom, 2026-09-05, of the
			      // gravity note: "Give it a timer, maybe 2 minutes and maybe fading if that's
			      // easy."). Everything setStatus() writes is true until the model changes; these
			      // two are facts about the engine that stop being news. Kept in reading order --
			      // the diagnostic first, the remark about it second -- which is where the
			      // concatenated version put them anyway. ?><span id="lpn_status_notes" class="lpn-status-notes"></span><?php
			      // THE SECOND SITE OF THE ONE-TAP GRIEVANCE LINK (ROADMAP Task 207). The point of
			      // NOTICING: a person reading a complaint about their network is the person best
			      // placed to say the complaint itself is wrong. Rare -- the diagnostic box was met
			      // three times in ten days on production -- which is exactly why it cannot be the
			      // only site, and why the standing cell in the bottom strip is the primary one.
			      // d-print-none although the box around it is not: a printed sheet should carry
			      // the diagnostic and cannot carry a button. pointer-events:auto because the
			      // overlay stack it sits in is inert. ?><button type="button" id="lpn_wrong_status_btn" class="lpn-wrong-btn d-print-none"><?=ecTipLabel($ec_lang['lpn_wrong_btn'], $ec_lang['lpn_wrong_tip'])?></button></p>
			<?php // THE ENGINE WAIT (ROADMAP Task 608). Its own row in this column rather than a
			      // second writer of the diagnostic or of the one-shot notice, because it outlives
			      // both: it stands for as long as the download does, and every solve in between
			      // rewrites #lpn_status while a notice expires after eight seconds.
			      //
			      // It is a PROGRESS REPORT and not the advertisement Task 605 struck: it appears
			      // only for a network that cannot be solved without the engine, only while the file
			      // is in flight, and it goes when the file lands. Filled and shown by
			      // refreshEpanetBanner() in looped-network.js, which is its one writer.
			      //
			      // d-print-none, unlike the diagnostic beside it: a printed sheet should say why a
			      // drawing has no answers, and "still loading" will not be true of the paper. ?>
			<p id="lpn_engine_banner" class="d-print-none" role="status" style="display:none;max-width:60%;margin:0;font-size:11px;padding:2px 6px;background:var(--ec-a-255-255-255-9);border:1px solid var(--ec-hue-05a)"></p>
			<?php // **THE BAR, AND WHY ITS END IS NOT THE END OF THE TRANSFER** (Task 608, Tom
			      // 2026-09-19: *"We must include the unknown in the progress bar. The progress bar can
			      // stall at the end if necessary. But it can't disappear prematurely."*). The bytes are
			      // only part of the wait: after the last one there is still the import, the WASM
			      // instantiation and the first open of a project, none of which report anything. So the
			      // transfer is given the FIRST 90% of this track and the last tenth belongs to that
			      // unmeasured tail, which is why the bar can sit still at the end. It is filled and
			      // hidden by refreshEpanetBanner() in looped-network.js, its one writer.
			      //
			      // aria-valuenow is written only where there is a real fraction. Where the transfer
			      // states no size the bar runs INDETERMINATE -- it still exists and still moves, because
			      // his ruling is that the unknown belongs in the bar rather than out of it. ?>
			<div id="lpn_engine_bar" class="lpn-engine-bar d-print-none" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-label="<?=htmlspecialchars($ec_lang['lpn_engine_bar_label'])?>" style="display:none"><div id="lpn_engine_bar_fill" class="lpn-engine-bar-fill"></div></div>
			</div>
		</div>
		<?php // THE PLACEMENT BAR (ROADMAP Task 145). Top-CENTRE of the map, not the top-left stack:
		      // it is a modal-for-the-duration control rather than a readout, and it must not cover
		      // the mode hint or the solver's diagnostic. pointer-events on -- unlike every other
		      // overlay here, this one is buttons.
		      //
		      // STATIC MARKUP, filled and shown by georefRefreshBar() in looped-network.js, for the
		      // same reason #lpn_backdrop_target_panel is static: the strings are language keys and
		      // PHP is where those live. ?>
		<div id="lpn_georef_bar" class="d-print-none" style="display:none;position:absolute;top:4px;left:50%;transform:translateX(-50%);z-index:8;max-width:92%;font-size:12px;background:var(--ec-bg);border:1px solid var(--ec-hue-05a);padding:6px 10px;box-shadow:var(--ec-box-shadow)">
			<?php // WHICH STEP YOU ARE IN, SAID OUT LOUD (Tom, 2026-08-18: "there is an uncomfortable
			      // gray area between the described modes"). Filled by georefRefreshBar(); its text
			      // and the Detach button's are English literals in looped-network.js until their
			      // language keys exist, because a translation sprint owns lib/lang.ec.en.php. ?>
			<div id="lpn_georef_step" style="margin-bottom:2px;font-weight:bold"></div>
			<div id="lpn_georef_hint" style="margin-bottom:4px"></div>
			<span id="lpn_georef_numbers" style="display:none">
				<label><?=ecTipLabel($ec_lang['lpn_georef_scale'], $ec_lang['lpn_georef_scale_tip'])?>
					<input type="number" id="lpn_georef_scale_in" step="any" style="width:7em">
					<span id="lpn_georef_unit"></span></label>
				<label><?=ecTipLabel($ec_lang['lpn_georef_rotation'], $ec_lang['lpn_georef_rotation_tip'])?>
					<input type="number" id="lpn_georef_rot_in" step="any" style="width:5em"></label>
			</span>
			<button type="button" id="lpn_georef_goto"><?=$ec_lang['lpn_georef_goto']?></button>
			<?php // THE SURVEYOR'S ROUTE TO THE SAME PLACEMENT (Task 436). Shown in step 2 only, beside
			      // the scale and turn boxes, because all three set the SAME transform by typing rather
			      // than by dragging -- and because picking a point off the drawing needs the model to be
			      // on the ground, which is what step 2 means. ?>
			<button type="button" id="lpn_georef_twopt" style="display:none"><?=ecTipLabel($ec_lang['lpn_georef_twopt'], $ec_lang['lpn_georef_twopt_tip'])?></button>
			<?php // **THE "THESE ARE ALREADY lat/lon" BUTTON IS GONE** (R-219; Tom, 2026-09-24,
			      // answering R-190: "We have 'Ground distance per drawing unit' on Step 2 ... That
			      // can be set to 1 to use project coordinates. So I say drop it"). It offered, on a
			      // range-test guess, to reinterpret a small XY drawing's own numbers as degrees rather
			      // than place it; the same effect -- the file's numbers used unchanged as ground
			      // distance -- is reached by typing 1 into the Ground distance field the step-2
			      // controls above already carry, so the guess-and-button pair bought nothing a
			      // visitor could not already do. georefArmAsDegrees() itself stays: a project that
			      // ALREADY states it is georeferenced still lands through it automatically
			      // (georefOpenAnswered()), which is a known fact about that file, never a guess. ?>
			<button type="button" id="lpn_georef_drop"><?=$ec_lang['lpn_georef_drop']?></button>
			<button type="button" id="lpn_georef_detach"></button>
			<button type="button" id="lpn_georef_finish"><?=$ec_lang['lpn_georef_finish']?></button>
			<button type="button" id="lpn_georef_cancel"><?=$ec_lang['lpn_cancel']?></button>
		</div>
		<?php // THE CUSTOM GEOREFERENCE WIZARD (Tom, 2026-09-18). Its own bar and not a second mode of
		      // the placement bar above: that one ends by converting every coordinate in the project and
		      // this one ends by converting none, so a shared strip would be one set of buttons meaning
		      // two opposite things. Go to and Place name search are the placement bar's own labels
		      // reused whole, because they are the same two commands. ?>
		<div id="lpn_mapgeo_bar" class="d-print-none" style="display:none;position:absolute;top:4px;left:50%;transform:translateX(-50%);z-index:8;max-width:92%;font-size:12px;background:var(--ec-bg);border:1px solid var(--ec-hue-05a);padding:6px 10px;box-shadow:var(--ec-box-shadow)">
			<div id="lpn_mapgeo_step" style="margin-bottom:2px;font-weight:bold"></div>
			<div id="lpn_mapgeo_hint" style="margin-bottom:4px"></div>
			<?php // Its own line rather than a second sentence glued to the one above: a string
			      // composed at render time is the thing this suite's label rules forbid, and this
			      // one is only true while the dial is on screen. ?>
			<?php // **THE GESTURE SPLIT, STATED RATHER THAN DISCOVERED** (Tom, 2026-09-19: *"Zoom
			      // (normal gestures) works on everything (both) together, and we state this in the
			      // wizard. Pan (normal gestures) works on the map only, and we state this in the
			      // wizard."*). Two gestures with two different subjects is the one thing a reader
			      // cannot work out by trying, because both look like the whole picture moving. ?>
			<div id="lpn_mapgeo_hint_gestures" style="margin-bottom:4px"></div>
			<div id="lpn_mapgeo_hint_dial" style="margin-bottom:4px"></div>
			<?php // **THE TWO BUTTONS THAT LEAVE THE STEP SIT AT THE RIGHT** (Tom, 2026-09-19:
			      // *"'Place approximately', for a new user, this and 'Cancel' need to be at the
			      // right side of the box."*). They were in one run with Search and Go to, so the
			      // button that ENDS the step sat in the middle of a row of buttons that do not,
			      // and a reader meeting the wizard for the first time had no way to tell them
			      // apart. Left: the two that help you find your place, and both are step 1 only.
			      // Right: Place approximately (step 1) or Georeference here (step 2), and Cancel.
			      //
			      // `margin-left:auto` and not two fixed columns, so that when the left group is
			      // hidden in step 2 the right group is still at the right; and `flex-wrap`, so a
			      // narrow window stacks them rather than pushing the box off the screen. ?>
			<div style="display:flex;flex-wrap:wrap;gap:6px;align-items:center">
				<span style="display:flex;flex-wrap:wrap;gap:6px">
					<button type="button" id="lpn_mapgeo_search"><?=$ec_lang['lpn_crs_place']?></button>
					<button type="button" id="lpn_mapgeo_goto"><?=$ec_lang['lpn_georef_goto']?></button>
				</span>
				<span style="display:flex;flex-wrap:wrap;gap:6px;margin-left:auto">
					<button type="button" id="lpn_mapgeo_place"><?=$ec_lang['lpn_mapgeo_place']?></button>
					<button type="button" id="lpn_mapgeo_finish" style="display:none"><?=$ec_lang['lpn_mapgeo_finish']?></button>
					<button type="button" id="lpn_mapgeo_cancel"><?=$ec_lang['lpn_cancel']?></button>
				</span>
			</div>
		</div>
		<?php // ---- THE TWO SLIDERS, step 2 only (Tom, 2026-09-19) ----------------------------
		      //
		      // **TWO TALL VERTICAL SLIDERS SIDE BY SIDE, AND NO KNOB.** His own specification after
		      // using the first build: *"The slider is too small. I\'d like to see it almost as tall as
		      // the map... It may be best to use a slider for rotation also (the knob control is too
		      // hard to use), where the middle is 0, and up is counter-clockwise with a limit of about
		      // 10 degrees (since most convergence angles are less than 1 degree)."*
		      //
		      // **THE 10 DEGREE LIMIT IS THE POINT OF THE CONTROL, not a safety rail.** A knob spends
		      // its whole travel on a full circle, so the tenth of a degree that actually matters is a
		      // hair of it; a slider that ends at ten degrees spends all of its travel there. The cap
		      // is not a refusal either, because Cancel and the Map menu\'s own rows reopen this on the
		      // placement already on file, so a bigger correction is two passes rather than none.
		      //
		      // **EACH SLIDER CARRIES A NUMBER BOX, and the number is RELATIVE** -- his word. It is an
		      // adjustment to the fit step 1 left, not a heading and not an absolute size, so 1 and 0
		      // are what "leave it alone" reads as on the two of them.
		      //
		      // The height is set by JavaScript against the CANVAS, never declared here: the bottom
		      // pane cuts the canvas at will, and a control sized from the markup slid up under the
		      // toolbar. See mapgeoPlaceDial().
		      ?>
		<div id="lpn_mapgeo_dial" class="d-print-none" style="display:none;position:absolute;right:12px;top:8px;z-index:8;font-size:11px;text-align:center;background:var(--ec-bg);border:1px solid var(--ec-hue-05a);padding:6px 8px;box-shadow:var(--ec-box-shadow)">
			<?php // **THE NUMBER BOX AND THE READOUT SIT ABOVE THE BAR, not under it.** The bar is
			      // as tall as the map by instruction, so anything below it is at the far end of a
			      // 600 px control from the label that names it, and on a first-visit page the
			      // consent banner covers the bottom of the canvas outright. Measured in a real
			      // Chrome: at 1366x768 the panel reaches y = 733 and the boxes were not on screen. ?>
			<div style="display:flex;gap:10px;align-items:stretch">
				<div style="display:flex;flex-direction:column;align-items:center">
					<div id="lpn_mapgeo_size_label" style="white-space:nowrap"><?=htmlspecialchars($ec_lang['lpn_mapgeo_dial_size'])?></div>
					<input type="number" id="lpn_mapgeo_size_num" step="any" value="1" aria-labelledby="lpn_mapgeo_size_label" style="width:62px;font-size:11px;text-align:center;margin:3px 0">
					<div id="lpn_mapgeo_size_read" style="margin-bottom:3px;white-space:nowrap"></div>
					<input type="range" id="lpn_mapgeo_size" min="-1000" max="1000" step="1" value="0" aria-labelledby="lpn_mapgeo_size_label" style="writing-mode:vertical-lr;direction:rtl;-webkit-appearance:slider-vertical;width:26px;height:150px;margin:0 auto;touch-action:none">
				</div>
				<div style="display:flex;flex-direction:column;align-items:center">
					<div id="lpn_mapgeo_turn_label" style="white-space:nowrap"><?=htmlspecialchars($ec_lang['lpn_mapgeo_dial_turn'])?></div>
					<input type="number" id="lpn_mapgeo_turn_num" step="any" value="0" aria-labelledby="lpn_mapgeo_turn_label" style="width:62px;font-size:11px;text-align:center;margin:3px 0">
					<div id="lpn_mapgeo_turn_read" style="margin-bottom:3px;white-space:nowrap"></div>
					<input type="range" id="lpn_mapgeo_turn" min="-100" max="100" step="1" value="0" aria-labelledby="lpn_mapgeo_turn_label" style="writing-mode:vertical-lr;direction:rtl;-webkit-appearance:slider-vertical;width:26px;height:150px;margin:0 auto;touch-action:none">
				</div>
			</div>
		</div>
		<?php // Deliberately NOT d-print-none (Tom, 2026-07-30) -- the Labels popover itself is
		      // toolbar chrome and is hidden on print like the rest of #lpn_toolbar, so the color key
		      // for whichever fields are toggled on needs a separate, always-visible home to survive
		      // printing. Hidden by JS (display:none) whenever no field is toggled on, so it costs
		      // nothing when the map labels are off.
		      // Upper-right overlay, vertically stacked (Tom, 2026-07-30) -- the original above-canvas
		      // horizontal row read poorly. Fixed at upper-right for now; ROADMAP Task 146 notes a
		      // future gear-panel setting to choose among corners/edges (see the scope doc). ?>
		<?php // top/bottom/left/right deliberately absent -- applyLegendPosition() in
		      // looped-network.js sets those from settings.legendPosition (Task 146 gear panel,
		      // 2026-07-30; default now top-left, Tom 2026-09-28). ?>
		<?php // **z-index:7, ABOVE EVERYTHING ELSE ON THE MAP** (Tom, 2026-11-14: *"The legends should have
		      // higher zindex than anything on the map."*, replacing his 2026-09-28 hope that it sit
		      // under the messenger history). #lpn_map_overlay_tl -- the mode hint, the one-shot notice
		      // and the message-log panel -- is 6, the zoom chip 4, the footer and the examples wall
		      // auto. The three map tools with controls of their own (the georeferencing bar, the
		      // map-geometry bar and its dial) and the required tile credit are 8, because a legend
		      // that hid a button or an attribution would be worse than one under a notice. The legend
		      // takes no pointer events, so it never blocks what lies under it. The colour key carries
		      // the SAME number (css/engcalcs.css). ?>
		<div id="lpn_labels_legend" style="display:none;position:absolute;z-index:7;font-size:0.9em;line-height:1.4;background:var(--ec-a-255-255-255-85);padding:4px 8px;pointer-events:none"></div>
		<?php // THE ON-MAP ZOOM CHIP (ROADMAP Task 682) -- for a visitor with no wheel and no pinch
		      // surface: a trackpad, a trackball, a presentation remote. Fixed top-right, the same
		      // corner the labels legend above defaults to and the one Mapbox's own NavigationControl
		      // (the one mapping vendor already on this page) puts its zoom stack in by default.
		      //
		      // TOP-RIGHT IS THE ONLY CALM CORNER (Ida, 2026-09-17): top-left already carries a
		      // growing status column, bottom-left holds seven things, bottom-right is the
		      // non-dismissible tile attribution. Styled like every other chip in that population --
		      // rgba(255,255,255,.85), a thin border, nothing new drawn on the page.
		      //
		      // HIDDEN BELOW THE 640PX BREAKPOINT (css/engcalcs.css) -- a finger pinches instead.
		      //
		      // EMPTY IN THE MARKUP: filled by wireZoomControl() in js/looped-network.js, through the
		      // same icon+aria-label+tip door every toolbar icon button already uses
		      // (EngCalcs.setIconLabel()), so this gets an accessible name and a touch-reachable tip
		      // with no tip markup written by hand here. Registered in overlayOccupants() so a top-right
		      // labels legend dodges under it instead of through it. ?>
		<div id="lpn_zoom_control" class="d-print-none" style="position:absolute;top:4px;right:calc(4px + var(--lpn-overlay-right, 0px));z-index:4;background:var(--ec-a-255-255-255-85);border:1px solid var(--ec-gray-999)">
			<button type="button" id="lpn_zoom_in" style="width:26px;height:26px;padding:0;margin:0;border:0;background:none;cursor:pointer;color:inherit"></button>
			<button type="button" id="lpn_zoom_out" style="width:26px;height:26px;padding:0;margin:0;border:0;border-top:1px solid var(--ec-gray-999);background:none;cursor:pointer;color:inherit"></button>
		</div>
		<?php // No template_welcome here (Tom, 2026-07-30): it already shows at the top of every
		      // page via echoHeader(), and its link wasn't even clickable in this pointer-events:
		      // none overlay -- redundant, not just relocatable. ?>
		<?php // THE EMPTY CANVAS IS THE SHOP WINDOW (ROADMAP Task 314, Tom 2026-08-14: "I agree with
		      // the CC idea of using our first-visit map as an examples shop window").
		      //
		      // This replaces a placeholder sentence that had been on an empty canvas since
		      // 2026-07-29 -- "a blank canvas with a placeholder on it is the dominant failure of
		      // every map editor". Tom's own argument for why a picture beats the sentence: "'Add a
		      // background image' is not harnessing dilettantism. 'Open an example' is." A dabbler
		      // clicks a picture; they do not read a sentence about a menu path.
		      //
		      // POINTER EVENTS COME BACK ON here, unlike the placeholder that lived here before --
		      // these are real controls, not decoration. The wrapper stays pointer-events:none so
		      // the canvas behind the gallery is still pannable in the gaps between the cards; only
		      // the panel itself takes clicks. It is EMPTY in the markup and filled by
		      // renderExamplesGallery(): the manifest is fetched, so the server cannot know what
		      // goes here, and a PHP-rendered copy of the list would be a second index to keep in
		      // step with the generated one. ?>
		<div id="lpn_empty_hint" class="d-print-none" style="display:none;position:absolute;inset:0;pointer-events:none;overflow:auto">
			<div id="lpn_examples_pane" class="lpn-examples"></div>
		</div>
		<?php // ROADMAP Task 647, Tom 2026-09-13: "a blank map is equally fatal as a lost project.
		      // User doesn't know the difference" -- so when the model has elements but none of
		      // them intersect the current view, this says so instead of leaving a blank canvas
		      // that reads exactly like a lost project.
		      //
		      // **A PERSISTENT OVERLAY, NOT THE TRANSIENT NOTICE STRIP AND NOT THE MESSENGER LOG**
		      // (Ida, Task 647 journal entry): #lpn_map_notice is architecturally transient (its own
		      // doc comment: "a transient must not change the fit") and Task 616 measured that row
		      // going unread; the Messenger is a log of what already happened, opened by a glyph the
		      // reader must remember exists, and this is a fact about the CURRENT view, always true
		      // until the reader acts. So it sits centred where the emptiness is, styled after
		      // #lpn_empty_hint immediately above it: `inset:0`, wrapper `pointer-events:none` so
		      // panning still works in the gaps, and only the box itself takes clicks. No inherent
		      // side, so RTL needs nothing special. updateOffscreenNotice() in js/looped-network.js
		      // is the one place this is shown or hidden -- called only when a pan or a zoom gesture
		      // has settled, never mid-drag and never per wheel notch, reusing viewShowsModel()'s
		      // own arithmetic rather than a second geometry. Hidden instantly, no fade: the display
		      // toggle is the only style write. ?>
		<div id="lpn_offscreen_notice" class="d-print-none" role="status" style="display:none;position:absolute;inset:0;align-items:center;justify-content:center;pointer-events:none;text-align:center">
			<div class="lpn-offscreen-card">
				<div id="lpn_offscreen_notice_text" style="margin-bottom:6px"></div>
				<button type="button" id="lpn_offscreen_zoom_btn" class="btn btn-sm btn-outline-secondary"></button>
			</div>
		</div>
		<?php // THE BOTTOM STATUS STRIP. Both readouts in ONE flex row so their order is real rather
		      // than two absolute boxes that happen not to collide: settings first, then the
		      // coordinate tracker (Tom, 2026-08-10 -- "move to left before the coordinates to match
		      // EPANET more closely"). EPANET puts its unit/mode readouts at the left of the status
		      // bar and the cursor position after them, and this page is adopting that paradigm
		      // rather than inventing one.
		      //
		      // The WRAPPER is what zoomExtent() reserves against (overlayReserve('lpn_map_footer')),
		      // so a narrow window that wraps the strip onto two lines reserves two lines' worth --
		      // measuring only the coordinate box would have under-reserved the moment it wrapped. ?>
		<div id="lpn_map_footer" class="d-print-none" style="position:absolute;bottom:4px;left:4px;right:calc(4px + var(--lpn-overlay-right, 0px));display:flex;flex-wrap:wrap;gap:4px 8px;align-items:flex-end;pointer-events:none;font-size:11px">
			<?php // What the numbers on the map ARE. Map labels are bare numbers by design, so without
			      // this a first-time visitor cannot tell gpm from l/s -- they get US on an English
			      // page and SI on every other, and nothing said which. Filled by refreshMapStatus(). ?>
			<?php // WHICH SCENARIO the drawing is showing and solving, and how many values that
			      // scenario holds of its own (ROADMAP Task 184). A readout you can click: the same
			      // control answers "what am I working on right now" and switches, creates, renames
			      // and deletes. pointer-events:auto because the strip itself is inert -- it is an
			      // overlay over the map, and this is the one thing in it that is not just a
			      // readout. Filled and wired by refreshScenarioStatus()/wireScenarioButton(). ?>
			<?php // THE SATELLITE TEASER (ROADMAP Task 452). Tom, 2026-08-22: *"It's live, but the
			      // interface has no way to activate it. Should there be a little 'satellite' teaser
			      // tile/button in the corner of the map like at Google Maps?"* There WAS a way --
			      // View > Show satellite images -- but the row carries `hidden: !isLatLonProject() ||
			      // !satelliteAvailable()`, so on a grid project it does not exist at all, and on a
			      // geographic one it is four rows down a menu.
			      //
			      // A CELL OF THIS STRIP, NOT A SEVENTH CORNER. The two legends can each be parked in
			      // any of six corners and the tile attribution owns the seventh, so a teaser in a
			      // corner of its own has nowhere it cannot collide. This strip is already the
			      // bottom-left band, is already what zoomExtent() reserves against
			      // (overlayReserve('lpn_map_footer')), already wraps on a narrow window and is
			      // already d-print-none -- which is the whole list of things a teaser needs.
			      //
			      // THE THUMBNAIL IS DRAWN, NOT FETCHED. A real satellite tile behind this button
			      // would be a third-party request made before the user asked for one, which is
			      // precisely what the basemap is opt-in to avoid. It is CSS, in css/engcalcs.css.
			      // Shown, labelled and wired by refreshBasemapTeaser() in looped-network.js. ?>
			<button type="button" id="lpn_basemap_teaser" class="lpn-basemap-teaser" style="display:none"></button>
			<button type="button" id="lpn_scenario_btn" style="pointer-events:auto;font-size:11px;background:var(--ec-map-overlay-bg);padding:2px 6px;border:1px solid var(--ec-gray-bbb)"></button>
			<div id="lpn_map_status" style="background:var(--ec-map-overlay-bg);padding:2px 6px"></div>
			<?php // Monospace, and only this one: the X/Y digits change on every pointer move, and a
			      // proportional font makes the whole readout jitter as they do. ?>
			<div id="lpn_coords" style="font-family:monospace;background:var(--ec-map-overlay-bg);padding:2px 6px">X: --  Y: --</div>
			<?php // **THE PROJECTION, BESIDE THE COORDINATES IT EXPLAINS** (Task 641). A pair of numbers
			      // with no coordinate system named is the defect Tom found at 89.99 degrees: the
			      // readout was lying and nothing on screen said in what. Filled by
			      // refreshCrsReadout() in js/looped-network.js; NOT monospace, because it is a name
			      // rather than digits that change under the pointer. ?>
			<div id="lpn_crs" style="background:var(--ec-map-overlay-bg);padding:2px 6px"><?=$ec_lang['lpn_crs_none']?></div>
			<?php // **THE SCALE BAR** (Tom, 2026-09-11: *"let's add it"*). A cell of this strip like
			      // everything else in it, so it wraps on a narrow window and is reserved against by
			      // zoomExtent() with the rest. Its WIDTH is the measurement -- refreshScaleBar() in
			      // js/looped-network.js sets it -- and the bar itself is the bottom border, so the
			      // number and the length it labels cannot drift apart. Hidden until there is a view
			      // to measure; a view too wide for one number to be honest hides it again. ?>
			<div id="lpn_scalebar" class="lpn-scalebar" style="display:none"></div>
			<?php // THE STANDING ONE-TAP GRIEVANCE LINK (ROADMAP Task 207, Rung 0 of the cost ladder in
			      // dev/dilettante-path.md). Today the only invitation on this page is Help > Fix
			      // something, which opens contact.php in a new tab: the page whose users have the most
			      // to say has the longest path to saying it, and 15 years say a link-to-a-form
			      // structurally yields about 0.01%. The lever is the COST of replying, not the
			      // visibility of the request, so this posts on one press with nothing typed.
			      //
			      // A CELL OF THIS STRIP, for the same reasons the satellite teaser is one: the strip is
			      // already the bottom-left band, already reserved against by zoomExtent(), already
			      // wraps on a narrow window and is already d-print-none. A corner of its own would have
			      // nowhere it cannot collide with a legend.
			      //
			      // STANDING RATHER THAN CONDITIONAL, which is where the production log moved the
			      // answer: 17 of 20 opening moves this window were the example network on the map, and
			      // the diagnostic box was met three times in ten and a half days. The person with
			      // something to say is almost never the person who is stuck.
			      //
			      // LAST IN THE STRIP so it never pushes a live readout, and quiet by design -- it must
			      // not compete with the drawing. ?>
			<?php // THE MESSAGE LOG BUTTON MOVED (ROADMAP Task 704, Tom 2026-09-21) to
			      // #lpn_map_overlay_tl, beside the mode hint and the notice it recalls -- see the
			      // comment there. It is not a cell of this strip any more. ?>
			<button type="button" id="lpn_wrong_btn" class="lpn-wrong-btn"><?=ecTipLabel($ec_lang['lpn_wrong_btn'], $ec_lang['lpn_wrong_tip'])?></button>
		</div>
		<?php // THE OPENSTREETMAP ATTRIBUTION (ROADMAP Task 145). Required by the OSM tile usage
		      // policy whenever a tile is on screen, and therefore NOT dismissible: the only thing
		      // that removes it is View > Hide street map, which also removes the tiles.
		      //
		      // Deliberately NOT d-print-none, unlike every other overlay on this map: the tiles are
		      // drawn inside the SVG and therefore DO print, so a printed sheet needs the credit on
		      // it as much as the screen does.
		      //
		      // The credit text is NOT a language key. It is the wording the licence asks for, it
		      // names a project rather than describing a control, and it must read the same on all
		      // 27 languages of this page -- a translated legal credit is a different credit.
		      //
		      // Its own corner, not a cell of #lpn_map_footer: the footer is left-packed and hidden
		      // on print, and this has to survive both. Shown and hidden by refreshBasemapCredit(). ?>
		<div id="lpn_basemap_credit" style="display:none;position:absolute;bottom:4px;right:calc(4px + var(--lpn-overlay-right, 0px));z-index:8;font-size:10px;line-height:1.4;background:var(--ec-a-255-255-255-85);padding:1px 5px"><!-- Required attribution, one set per tile source; js/looped-network.js shows the set whose tiles are on screen. Mapbox's terms name Mapbox and its imagery supplier as well as OpenStreetMap, so the satellite set is not a superset of the street one. --><span data-basemap-credit="osm"><a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">© OpenStreetMap contributors</a></span><span data-basemap-credit="satellite" style="display:none"><!-- Mapbox's required attribution is the WORDMARK plus three links with their exact labels and URLs (ROADMAP Task 489, docs.mapbox.com/help/getting-started/attribution/). The mark is a CSS data: URI (.lpn-mapbox-logo), never an image fetched from Mapbox: no request may reach them before the visitor turns satellite on. Maxar is the imagery supplier and is credited beside them. --><a href="https://www.mapbox.com/about/maps/" target="_blank" rel="noopener" title="Mapbox"><span class="lpn-mapbox-logo" role="img" aria-label="Mapbox"></span></a> <a href="https://www.mapbox.com/about/maps/" target="_blank" rel="noopener">© Mapbox</a> <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">© OpenStreetMap</a> <a href="https://www.maxar.com/" target="_blank" rel="noopener">© Maxar</a> <a href="https://apps.mapbox.com/feedback/" target="_blank" rel="noopener">Improve this map</a></span><span data-basemap-credit="outdoors" style="display:none"><!-- Mapbox Outdoors (Task 617): the wordmark, (c) Mapbox, (c) OpenStreetMap and Improve this map. No imagery supplier, so no Maxar. --><a href="https://www.mapbox.com/about/maps/" target="_blank" rel="noopener" title="Mapbox"><span class="lpn-mapbox-logo" role="img" aria-label="Mapbox"></span></a> <a href="https://www.mapbox.com/about/maps/" target="_blank" rel="noopener">© Mapbox</a> <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">© OpenStreetMap</a> <a href="https://apps.mapbox.com/feedback/" target="_blank" rel="noopener">Improve this map</a></span><span data-gis-credit class="lpn-gis-credit" style="display:none"><!-- Task 720: text only, filled by js/looped-network.js from what a GIS server states about itself, or its host. --></span></div>
	</div>
</form>
<?php // ---- THE BOTTOM PANE (ROADMAP Task 434) ----------------------------------------------------
      //
      // One resizable panel docked under the map, carrying a TAB for each thing that is read while
      // the map is edited -- the profile now, the tabular editors (Junctions, Pipes, Pumps, Valves)
      // next. Tom, 2026-08-18, naming the frame every one of Tasks 284, 427, 433 and 146.04 kept
      // reaching for separately: decide the container once, or each of them invents a different one.
      //
      // **IN NORMAL FLOW, AND THAT IS THE WHOLE MECHANISM.** applyMapHeight() sizes the canvas from
      // `body.bottom - svg.bottom`, so a block that really sits below the map is already subtracted
      // from the map's height by measurement. Nothing here tells the canvas how tall to be; opening,
      // closing or dragging the pane is an ENVIRONMENT event that asks it to measure again.
      // A `position: fixed` overlay would have needed its height sent to the canvas by hand, which
      // is a second source of truth for the one number Task 432 just finished making measured.
      //
      // OUTSIDE #formInput, unlike the map: the tab bodies hold ordinary inputs, and a stray Enter
      // in one of them must not submit the calculator form.
      //
      // Settings and Labels are NOT tabs here. Both live in the Settings box (Task 441); neither is
      // something you read beside the drawing. ?>
<?php // ---- THE RIGHT PANEL: EMPTY, AND KEPT ON PURPOSE (ROADMAP Tasks 427, 434 and 441) ----
      //
      // Tom, 2026-08-18, superseding the panel that shipped the same day: "I think we can make this
      // a better application ... by abandoning the right pane altogether and focusing instead on a
      // single grand two-paned, indexed, draggable, and closeable settings box that includes even
      // labels ... For now we can keep the right pane, but empty it."
      //
      // So Labels and Color by value moved OUT, into #lpn_settings_box below, and this is the frame
      // with nothing in it: the toggle still works, the grip still drags, and the next thing that is
      // genuinely READ BESIDE THE DRAWING can dock here without any of that being rebuilt. It is not
      // a dead panel to delete -- it is the empty half of a decision Tom has explicitly deferred.
      //
      // **IT MUST NOT COVER THE LABEL LEGEND** (Tom, same day: "the right pane covers the map,
      // including the labels legend"). Being open pushes the map's overlay stack in from the right
      // by the panel's width -- see applyMapOverlayInset() in js/looped-network.js -- so a
      // right-positioned legend sits beside the panel rather than under it.
      //
      // AN OVERLAY ON THE MAP, not a column beside it: the canvas height is MEASURED (Task 432) and
      // a docked column would make its WIDTH a second measured number in the same layout.
      //
      // position:fixed and OUTSIDE #formInput, for the same reason the bottom pane is outside it:
      // a stray Enter in an input must not submit the calculator form. Being fixed, it is placed
      // from the canvas's own rect by positionRightPane(). ?>
<div id="lpn_rpane" class="d-print-none lpn-rpane" style="display:none" role="region" aria-labelledby="lpn_rpane_title">
	<?php // The grip is the panel's left EDGE, matching the bottom pane's top edge. ?>
	<div id="lpn_rpane_grip" class="lpn-rpane-grip" role="separator" aria-orientation="vertical"
		title="<?=htmlspecialchars($ec_lang['lpn_pane_resize'])?>"
		aria-label="<?=htmlspecialchars($ec_lang['lpn_pane_resize'])?>"></div>
	<div class="lpn-rpane-inner">
	<div class="lpn-rpane-head">
		<div id="lpn_rpane_title" class="lpn-rpane-title"><?=$ec_lang['lpn_pane_right_toggle']?></div>
		<button type="button" id="lpn_rpane_close" class="lpn-pane-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	</div>
	<div class="lpn-rpane-body">
		<?php // An empty panel SAYS it is empty and says where its contents went. A blank white
		      // rectangle over the map reads as a panel that failed to load. ?>
		<p id="lpn_rpane_empty" class="lpn-rpane-empty"><?=$ec_lang['lpn_rpane_empty']?></p>
	</div>
	</div>
</div>
<div id="lpn_pane" class="d-print-none lpn-pane" style="display:none">
	<?php // The drag handle is the pane's top EDGE, which is where a person aims. role="separator"
	      // with an aria-label rather than a tip glyph: it is a grip, not a labelled control, and a
	      // help glyph on it would put a character to miss in the middle of the drag target. ?>
	<div id="lpn_pane_grip" class="lpn-pane-grip" role="separator" aria-orientation="horizontal"
		title="<?=htmlspecialchars($ec_lang['lpn_pane_resize'])?>"
		aria-label="<?=htmlspecialchars($ec_lang['lpn_pane_resize'])?>"></div>
	<div id="lpn_pane_head" class="lpn-pane-head">
		<?php // ONE WRAPPING FLOW FOR THE PRINT BUTTON AND THE TABS (ROADMAP Task 488). The button
		      // used to be a sibling of the tab strip, so it held a column of its own and the tabs
		      // wrapped inside whatever was left instead of running under it. Both are items of
		      // this one wrapper now; the tablist keeps its own element (and therefore owns tabs
		      // and nothing else) but has no box of its own, so its tabs wrap alongside the button.
		      // The X stays outside, which is what keeps it pinned to the top-right corner. ?>
		<div id="lpn_pane_strip" class="lpn-pane-strip">
			<div id="lpn_pane_tabs" class="lpn-pane-tabs" role="tablist"></div>
		</div>
		<button type="button" id="lpn_pane_popout" class="lpn-pane-x lpn-pane-popout" title="<?=htmlspecialchars($ec_lang['lpn_pane_popout'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_pane_popout'])?>"><svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" focusable="false"><rect x="1.5" y="4.5" width="8" height="8" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M5 1.5h7.5V9" fill="none" stroke="currentColor" stroke-width="1.4"/></svg></button>
		<button type="button" id="lpn_pane_close" class="lpn-pane-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	</div>
	<div id="lpn_pane_body" class="lpn-pane-body">
		<?php // ---- Tab: Profile (Task 409, moved here by Task 433) ----
		      // The ground and the hydraulic grade line along one route. It lives here rather than in
		      // a floating box because it is READ WHILE THE MAP IS EDITED and it redraws on every
		      // solve -- and because as a popup it was, in Tom's words, too small: a proof of
		      // concept. Everything inside #lpn_profile_form and #lpn_profile_chart is built in JS,
		      // since the node lists and the chart both depend on the document. ?>
		<div id="lpn_pane_profile" class="lpn-pane-panel lpn-profile-panel" role="tabpanel" aria-labelledby="lpn_pane_tab_profile">
			<div class="lpn-profile-controls">
				<?php // The tab says "Profile"; this says WHICH profile -- a route through the
				      // network, not a section of one pipe. It is the panel's own title and stays
				      // even when the tab strip grows. ?>
				<div class="lpn-profile-heading"><?=$ec_lang['lpn_profile_title']?></div>
				<div id="lpn_profile_form"></div>
				<?php // The key is STATIC HTML, not JS: these three names never change with the
				      // document, and a swatch beside each is the whole of what a legend has to be. ?>
				<div class="lpn-profile-key">
					<span><i class="lpn-profile-key-ground"></i><?=$ec_lang['lpn_profile_ground']?></span>
					<span><i class="lpn-profile-key-hgl"></i><?=$ec_lang['lpn_profile_hgl']?></span>
					<span><i class="lpn-profile-key-band"></i><?=$ec_lang['lpn_result_pressure']?></span>
				</div>
				<div id="lpn_profile_note"></div>
			</div>
			<div id="lpn_profile_chart"></div>
		</div>
		<?php // ---- Tab: Time series (ROADMAP Task 599) ----
		      // One or more assets' chosen value across a whole extended-period run. The panel and
		      // the control row wear the PROFILE's own classes, which is the reuse the task asked
		      // for: the two charts are the same kind of thing in the same place, so the layout
		      // argument .lpn-profile-panel carries (a wrapping header row, the drawing taking the
		      // rest) is already made and is not made twice. Everything inside #lpn_ts_form is
		      // built in JS, because the asset list and the quantity list are both the document's.
		      //
		      // NO STATIC KEY BESIDE THE CHART, unlike the profile's three fixed lines: there is one
		      // line per chosen asset, so the key is the chips in the form row, each wearing its own
		      // line's color. See rebuildTsForm() for why that is one thing and not two. ?>
		<div id="lpn_pane_timeseries" class="lpn-pane-panel lpn-profile-panel lpn-ts-panel" role="tabpanel" aria-labelledby="lpn_pane_tab_timeseries">
			<div class="lpn-profile-controls">
				<?php // The tab says "Time series"; this says WHICH series -- values against time,
				      // for the assets named beside it. The panel's own title, as the profile's is. ?>
				<div class="lpn-profile-heading"><?=$ec_lang['lpn_ts_title']?></div>
				<div id="lpn_ts_form"></div>
				<div id="lpn_ts_note" class="lpn-profile-say"></div>
			</div>
			<div id="lpn_ts_chart"></div>
		</div>
		<?php // ---- Tab: Frequency (ROADMAP Task 600) ----
		      // EPANET's frequency plot: one value over every junction or every pipe, at the moment
		      // the map shows, against the percent of them less than it. The profile's classes again,
		      // for the reason the time-series panel gives above. ?>
		<div id="lpn_pane_frequency" class="lpn-pane-panel lpn-profile-panel lpn-ts-panel" role="tabpanel" aria-labelledby="lpn_pane_tab_frequency">
			<div class="lpn-profile-controls">
				<div class="lpn-profile-heading"><?=$ec_lang['lpn_freq_title']?></div>
				<div id="lpn_freq_form"></div>
				<div id="lpn_freq_note" class="lpn-profile-say"></div>
			</div>
			<div id="lpn_freq_chart"></div>
		</div>
		<?php // ---- Tab: System flow (ROADMAP Task 600) ----
		      // EPANET's System Flow Balance: total produced and total consumed against time across
		      // the run. No options, so no form: the key is two fixed names, built in JS because the
		      // colors are the charts' own. ?>
		<div id="lpn_pane_sysflow" class="lpn-pane-panel lpn-profile-panel lpn-ts-panel" role="tabpanel" aria-labelledby="lpn_pane_tab_sysflow">
			<div class="lpn-profile-controls">
				<div class="lpn-profile-heading"><?=$ec_lang['lpn_sysflow_title']?></div>
				<div id="lpn_sysflow_key" class="lpn-profile-key"></div>
				<div id="lpn_sysflow_note" class="lpn-profile-say"></div>
			</div>
			<div id="lpn_sysflow_chart"></div>
		</div>
		<?php // ---- Tabs: one ASSET TABLE per type (Task 434, all six since Task 455) ----
		      // The document as a spreadsheet, built entirely in JS: the rows are the network and
		      // the headings carry the current units. Every write goes through the same seam the
		      // property popup uses -- setProp() for an overridable property -- see
		      // renderPaneTable() and PANE_TABLES, which is the ONE renderer all six share.
		      //
		      // ONE HOST DIV PER TYPE, and that is what gives each type its own SCROLL POSITION for
		      // free: a scroll offset belongs to the element that scrolls, so six elements keep six
		      // offsets and nothing has to remember them. A single host reused by six tabs would
		      // have one, and sorting Pipes would land the reader halfway down Junctions.
		      //
		      // Text is NOT here and is not coming: nothing about a text label solves, so a table
		      // of them would have no column worth reading (Task 455). ?>
		<div id="lpn_pane_junctions" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_junctions"></div>
		<div id="lpn_pane_reservoirs" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_reservoirs"></div>
		<div id="lpn_pane_tanks" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_tanks"></div>
		<div id="lpn_pane_pipes" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_pipes"></div>
		<div id="lpn_pane_pumps" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_pumps"></div>
		<div id="lpn_pane_valves" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_valves"></div>
		<?php // The Text table (Tom, 2026-09-08): the multi-properties box takes its rows from the
		      // tables' column specs, so a Text object needed a table before it could have rows. ?>
		<div id="lpn_pane_text" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_text"></div>
		<?php // The Customer table (ROADMAP Task 247; Tom, 2026-08-24: "And we can add a Customer
		      // table! Yes!"). The pane generates one tab per row of paneTables(), so a Customer
		      // table is a row in that list plus this host div, and nothing else. ?>
		<div id="lpn_pane_customers" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_customers"></div>
		<?php // The Shape table (Task 779; Tom, 2026-10-11: "I need to be able to paste shapes so that
		      // I can import and export."). ?>
		<div id="lpn_pane_shapes" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_shapes"></div>
		<?php // The Settings table (Tom, 2026-10-05: "there will have to be a settings Table"): one row
		      // per setting a scenario may hold, a row of paneTables() like the others. ?>
		<div id="lpn_pane_settings" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_settings"></div>
		<?php // The Scenarios table (Tom, 2026-10-09, H02): one row per scenario, one column per
		      // alternatives category, each cell a pick-list of that category's alternatives. ?>
		<div id="lpn_pane_scenarios" class="lpn-pane-panel lpn-pane-scroll" role="tabpanel" aria-labelledby="lpn_pane_tab_scenarios"></div>
	</div>
</div>
<?php // position:fixed, not absolute: the popup is positioned from pointer-event clientX/clientY
      // (viewport-relative), but position:absolute is page-relative -- on a scrolled page those
      // are two different coordinate spaces, which was the actual cause of both the off-screen
      // popup and the "jarring pan on close" (the mismatch put the real Close button hitbox
      // somewhere other than where it visually appeared, so the tap fell through to the canvas
      // underneath and was read as a background pan). fixed is always viewport-relative, matching
      // clientX/clientY directly with no scroll math needed. ?>
<div id="lpn_popup" class="d-print-none lpn-popover lpn-propbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)">
	<?php // **THE DRAG BAND IS NAMED AND DELINEATED** (Tom, 2026-09-08: *"There is no visual title bar
	      // depiction. For a non-hog box like this I would expect a title bar with a title in it;
	      // maybe the right title is 'Properties'. Or empty for now. But a nice line delineating the
	      // title/drag bar would be nice."*). The 40px band at the top has been the drag surface
	      // since this popup was written and looked like nothing at all, so the one place it can be
	      // picked up by was the one place nothing said so.
	      //
	      // Same class and the same `pointer-events: none` as every other non-hogging box's title,
	      // deliberately: since 2026-09-09 .lpn-setbox-title carries the band AND the line that
	      // delineates it, so all ten boxes wear one bar and there is no per-box rule to keep in
	      // step. #lpn_popup_title below is a different thing and stays where it is -- it names the
	      // ELEMENT you opened (and holds its rename box), where this names the BOX. ?>
	<div id="lpn_popup_boxtitle" class="lpn-setbox-title"><?=$ec_lang['lpn_popup_boxtitle']?></div>
	<div class="lpn-popover-body">
	<div id="lpn_popup_title"></div>
	<div id="lpn_popup_fields"></div>
	<?php // The time series of one property of this element over the run (Task 637, revised by Tom
	      // 2026-09-29). Built by propGraphSync(), and hidden whenever there is no run to draw. ?>
	<div id="lpn_popup_graph" class="lpn-pgraph" style="display:none"></div>
	</div>
	<button type="button" id="lpn_popup_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">×</button>
</div>
<?php // A static settings panel, not a per-element property sheet -- deliberately its own popover
      // (not #lpn_popup/currentPopup) so this never interacts with the rename/undo/element-property
      // machinery. position:fixed and positioned from the Labels button's own screen rect (same
      // reasoning as #lpn_popup above: viewport-relative, clamped into view by JS on open). ?>
<?php // Find panel (Tasks 420 and 353). A PULL-DOWN, not a modal dialog: EPANET's Map Finder is
      // modeless for a reason -- you find something, look at the map, and search again without the
      // panel ever taking the map away. Everything inside is built in JS (wireFindPopup()), because
      // the property and condition lists depend on which kind of element you chose. ?>
<div id="lpn_find_popup" class="d-print-none lpn-popover lpn-sheetbox lpn-findbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)">
	<?php // The padded band at the top is the DRAG SURFACE, exactly as on #lpn_popup: `e.target` is
	      // the panel itself there and a child everywhere else, so a drag can never start on a
	      // control. That is why the padding is 40px on top and 8px elsewhere. ?>
	<?php // **THE TITLE LIVES IN THE DRAG BAND** (Tom, 2026-08-27: *"Maybe the draggable title area of
	      // the box can hold the title 'Find and replace'"*). It was a bold line inside the body,
	      // which spent one of the few lines a phone has on a word the band above it had room for and
	      // nothing in. Same treatment, same class and the same `pointer-events: none` as the Settings
	      // box's own title: the band has to stay a drag surface, and a title that swallowed the
	      // pointer would take the one place this box can be picked up by. ?>
	<div id="lpn_find_boxtitle" class="lpn-setbox-title"><?=$ec_lang['lpn_find_title']?></div>
	<button type="button" id="lpn_find_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body">
	<div id="lpn_find_form"></div>
	<div id="lpn_find_results"></div>
	</div>
</div>
<?php // ---- THE SETTINGS BOX (ROADMAP Task 441, absorbing 284) ----
      //
      // Tom, 2026-08-18: "a single grand two-paned, indexed, draggable, and closeable settings box
      // that includes even labels ... Combine Labels settings, present design Settings, Time
      // settings (from the bottom pane), and Coloring into the Settings box with a simple rule:
      // 'If it's for the entire project, it's in Settings.'"
      //
      // **THE MEMBERSHIP RULE IS HIS, AND IT IS THE WHOLE DESIGN.** Anything that applies to the
      // entire project belongs here; anything that applies to ONE element stays in the property
      // popup, which Tom calls good. That is why Labels is in (which fields the whole map prints)
      // and a Text element's own words are not.
      //
      // A BOX, NOT A PULL-DOWN. It has a close X and it drags by its chrome, exactly like the
      // property popup and Find -- which is what Tom asked for, and which reverses the 2026-08-13
      // "these are pull-downs, an X is not idiomatic" ruling for THIS panel only. That ruling was
      // about small anchored menus; this is a two-pane box you work in while looking at the map,
      // and a box you can neither move nor close would be in the way of the drawing it configures.
      //
      // TWO PANES, NO COLLAPSING (Tom, 2026-08-11, from epanet-js, raised to the governing paradigm
      // 2026-08-18): "the Settings box has a left 'index' pane and a right 'content' pane ... And
      // the right pane never collapses. This is a very conventional web paradigm." Both panes are
      // built in JS, because the index is DERIVED from the content -- a hand-written index is a
      // second list that silently loses a heading.
      //
      // NOT DOCKED, and deliberately not designed against docking. Tom: "I wonder if it can
      // eventually even be smart enough to dock left or right or to anchor and flyout ... like an
      // AutoCAD palette." Nothing here assumes a floating box: the whole thing is one element with
      // one placement function, so a future dock changes where it is put and nothing about what is
      // in it. ?>
<div id="lpn_settings_box" class="d-print-none lpn-popover lpn-setbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_setbox_title">
	<?php // The padded band at the top is the DRAG SURFACE, exactly as on #lpn_popup and #lpn_find_popup:
	      // `e.target` is the box itself there and a child everywhere else, so a drag can never start
	      // on a control. That is why the padding is 40px on top and 8px elsewhere. ?>
	<div id="lpn_setbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_tool_settings']?></div>
	<button type="button" id="lpn_setbox_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<?php // **THE SEARCH BOX MATCHES TIPS AS WELL AS TITLES** (Tom, same ruling). It is cheap
		      // because every row here already carries a tip, and it is what makes an index this long
		      // usable: the user knows the WORD ("roughness", "opacity", "pattern") long before they
		      // know which of four sections it is filed under. type=search, so the browser's own
		      // clear button comes free. ?>
		<div class="lpn-setbox-search">
			<?php // The help class that makes this title reachable on touch is added in JS
			      // (wireSettingsBox), not here: the tip helpers build a LABEL plus a "?" glyph, and
			      // this is a bare control carrying its own tip -- the toolbar-button treatment,
			      // which every other control on this page also gets from the JS side. ?>
			<input type="search" id="lpn_setbox_filter"
				placeholder="<?=htmlspecialchars($ec_lang['lpn_settings_search'])?>"
				aria-label="<?=htmlspecialchars($ec_lang['lpn_settings_search'])?>"
				title="<?=htmlspecialchars($ec_lang['lpn_settings_search_tip'])?>">
		</div>
		<div id="lpn_setbox_panes" class="lpn-setbox-panes">
			<?php // Built by buildSettingsIndex(), from the content pane's own headings. ?>
			<?php // The phone's jump bar (Task 835): visible only at 640 px or less, where it replaces the index pane. No title: it names the place it is. ?>
			<button type="button" id="lpn_setbox_jump" class="lpn-setbox-jump" aria-expanded="false" aria-controls="lpn_setbox_index"><span class="lpn-setbox-jump-text"></span><span class="lpn-setbox-jump-chev" aria-hidden="true"></span></button>
			<nav id="lpn_setbox_index" class="lpn-setbox-index" aria-label="<?=htmlspecialchars($ec_lang['lpn_tool_settings'])?>"></nav>
			<?php // ROADMAP Task 576. A separator, not a decoration: it is what the reader grabs to
			      // give the index more room, and it is focusable so a keyboard can move it too --
			      // a drag handle that only answers a mouse is a control half the visitors do not
			      // have. Wired in wireSetboxDivider(); the visible line stays on the index's own
			      // border-right, so this element is a grab strip and nothing else.
			      //
			      // **NO `title` ON IT, DELIBERATELY.** js/Calculators.lib.js wires tap tooltips on
			      // the help class alone, so a tip parked here would exist for a pointer and not for
			      // a finger -- and this control explains itself with a col-resize cursor and a
			      // separator role. One string instead of two, and no half-reachable tip. ?>
			<div id="lpn_setbox_divider" class="lpn-setbox-divider" role="separator"
				aria-orientation="vertical" tabindex="0"
				aria-label="<?=htmlspecialchars($ec_lang['lpn_setbox_divider'])?>"></div>
			<div id="lpn_setbox_content" class="lpn-setbox-content">
				<?php // ---- THE CATEGORIES ----------------------------------------------------------
				      //
				      // Tom, 2026-08-18, after using the box: the sections it opened with were the four
				      // panels it had absorbed -- Labels, Settings, Time, Coloring -- which is a record of
				      // where the controls came from, not a place a stranger can find one. Visualization,
				      // Map and page, New elements and Calculation are his own grouping, and Quality is
				      // still to come: it is a sibling of Hydraulics under Calculation and needs nothing
				      // here changed to arrive.
				      //
				      // **THERE IS NO SECTION CALLED "SETTINGS" ANY MORE.** The BOX is Settings; a section
				      // inside it repeating the word is the Settings-inside-Settings that made Tom ask
				      // "Settings is a bad heading. Can you advise?"
				      //
				      // **THE SUB-HEADINGS ARE MARKUP AND THE ROWS UNDER THEM ARE JS.** A sub-heading is a
				      // place in the box -- an index row, a jump target, a heading a translator reads --
				      // and none of that depends on the document. What is inside one does: the labels
				      // lists follow the friction method, the range editors exist only for a field being
				      // coloured by. So the skeleton is here, once, and the builders fill named hosts.
				      //
				      // A host carrying `lpn-set-part` is TRANSPARENT TO THE SEARCH: the filter recurses
				      // into it and hides row by row, so two builders can share one sub-heading without a
				      // search for "opacity" turning up everything either of them wrote. ?>
				<?php // ---- Section: SYMBOLOGY ----
				      // Tom, 2026-09-19: "Let's try changing main heading Visualization to Symbology and
				      // its subheadings to Node, Link, Customer, and All." That SUPERSEDES his own
				      // 2026-08-19 wording ("I really like Visualization ... leave the sub-heading Node and
				      // link as is"), and the change is the whole of it: each sub-heading used to repeat
				      // the main heading's word back at the reader -- Node symbology, Link symbology,
				      // Customer symbology -- which is four words to say what one says once the heading
				      // above them is Symbology. "All" replaces "Node and link" because the two controls
				      // under it are now true of a customer as well.
				      //
				      // FIRST, which is a claim about what this page is for: you draw a network and you look
				      // at it, and the index now opens on the controls that decide what you see. Map and page
				      // keeps what is true of the whole SHEET rather than of one kind of element. ?>
				<section id="lpn_set_sec_visual" class="lpn-set-sec" data-set-sec="visual">
					<h3 class="lpn-set-head"><?=$ec_lang['lpn_settings_sec_symbology']?></h3>
					<div class="lpn-set-secbody">
						<?php // **FIVE ENTRIES, LABELS AND COLOURS APART** (Tom, 2026-09-26, R-333: "Our lists are
						      // getting long. I think the Settings index pane Symbology section can be
						      // reworked to Node labels, Node colors, Link labels, Link colors, Customer.").
						      // Each is its own sub-heading, so each is its own row in the index and its own
						      // jump. The label entries reuse the Labels headings' own keys. Each kind's
						      // colours still follow its labels (Tom, 2026-08-19: "put a colour-ramp picker
						      // at the bottom of this group"), now as the next entry rather than the same one. ?>
						<div class="lpn-set-sub" id="lpn_set_sub_nodeSym" data-saved="project"><?=$ec_lang['lpn_labels_heading_node']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_labels_node_fields" class="lpn-set-part"></div>
						</div>
						<div class="lpn-set-sub" id="lpn_set_sub_nodeColors" data-saved="project"><?=$ec_lang['lpn_settings_sym_node_colors']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_set_colors_node" class="lpn-set-part"></div>
						</div>
						<div class="lpn-set-sub" id="lpn_set_sub_linkSym" data-saved="project"><?=$ec_lang['lpn_labels_heading_link']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_labels_link_fields" class="lpn-set-part"></div>
						</div>
						<div class="lpn-set-sub" id="lpn_set_sub_linkColors" data-saved="project"><?=$ec_lang['lpn_settings_sym_link_colors']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_set_colors_link" class="lpn-set-part"></div>
						</div>
						<?php // **THE TWO CONTROLS THAT ARE ABOUT BOTH KINDS AT ONCE** (Tom, 2026-08-19).
						      // The high/low mark and the text between values apply to a node label and a
						      // link label alike, so they belong to neither group and were being read as
						      // part of whichever one they were filed under. rebuildLabelsFields() fills
						      // this host. ?>
						<?php // **CUSTOMER SYMBOLOGY, A SECTION OF ITS OWN** (ROADMAP Task 247, Tom
						      // 2026-09-19). What a customer label says is chosen HERE and not in
						      // Node above -- he overruled his earlier ruling, because a junction's
						      // label answers "what is the pressure here" and a service's answers
						      // "whose is this and how much does it draw". It also carries the one
						      // question those rows cannot, namely how close the view has to be
						      // before a service is worth lettering. rebuildLabelsFields() fills it. ?>
						<div class="lpn-set-sub" id="lpn_set_sub_custLbl" data-saved="project"><?=$ec_lang['lpn_settings_sym_customer']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_labels_customer_fields" class="lpn-set-part"></div>
						</div>
						<div class="lpn-set-sub" id="lpn_set_sub_nodeLink" data-saved="project"><?=$ec_lang['lpn_settings_sym_all']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_labels_options" class="lpn-set-part"></div>
							<?php // Thematic map (Tom, 2026-08-19: "Move Thematic map to the Node and link
							      // section"), filled by buildColoringSection(). ITS OWN HOST rather than
							      // a third row inside #lpn_labels_options: that node is cleared wholesale
							      // by rebuildLabelsFields(), and buildColoringSection() is also called on
							      // its own (syncColorControls), so two builders sharing one node would
							      // each wipe the other depending on which ran last. ?>
							<div id="lpn_set_colors_nodelink" class="lpn-set-part"></div>
						</div>
					</div>
				</section>
				<?php // **MAP AND PAGE ARE TWO SECTIONS, AND NEITHER HAS AN INDEXED SUB-HEADING** (Tom,
				      // 2026-10-18). Map is cut by six small headings the index leaves out (.lpn-set-minor):
				      // Size, Angle, Zoom, Positions, Show, Thematic. Page is the four rows kept in this
				      // browser, and the two resets. Each is one saved class, so its marker stands on the
				      // section heading. The sub-heading in each is SILENT: hidden and out of the index, kept because
				      // the saved class, the filter and the Settings table all read a row's sub-heading.
				      // Positions is three builders' rows in one group: the labels legend, the colour legend
				      // (buildColoringSection) and the along-the-line switch, in that order. ?>
				<section id="lpn_set_sec_map" class="lpn-set-sec" data-set-sec="map">
					<h3 class="lpn-set-head"><?=$ec_lang['lpn_menu_map']?><?=lpnSavedMark('project')?></h3>
					<div class="lpn-set-secbody">
						<div class="lpn-set-sub lpn-set-sub-silent" id="lpn_set_sub_mapDisplay" data-saved="project"><?=$ec_lang['lpn_menu_map']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody">
							<div id="lpn_set_map_fields" class="lpn-set-part"></div>
							<div class="lpn-set-part">
								<div class="lpn-set-group lpn-set-minor"><?=$ec_lang['lpn_settings_grp_positions']?></div>
								<div id="lpn_set_pos_fields" class="lpn-set-part"></div>
								<div id="lpn_set_colors_shared" class="lpn-set-part"></div>
								<div id="lpn_set_pos_fields2" class="lpn-set-part"></div>
							</div>
							<div id="lpn_set_map_fields2" class="lpn-set-part"></div>
						</div>
					</div>
				</section>
				<section id="lpn_set_sec_page" class="lpn-set-sec" data-set-sec="page">
					<h3 class="lpn-set-head"><?=$ec_lang['lpn_settings_page']?><?=lpnSavedMark('browser')?></h3>
					<div class="lpn-set-secbody">
						<div class="lpn-set-sub lpn-set-sub-silent" id="lpn_set_sub_page" data-saved="browser"><?=$ec_lang['lpn_settings_page']?><?=lpnSavedMark('browser')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_page_fields" class="lpn-set-part"></div></div>
					</div>
				</section>
				<?php // ---- Section: NEW ELEMENTS ----
				      // "Element" is this app's own word (CLAUDE.md, the scope doc, every function name)
				      // and "Insert" is already the menu verb, so the category needed no new vocabulary.
				      // Everything here decides what the NEXT element you draw looks like and is called;
				      // nothing here changes anything already drawn. ?>
				<section id="lpn_set_sec_elements" class="lpn-set-sec" data-set-sec="elements">
					<h3 class="lpn-set-head"><?=$ec_lang['lpn_settings_sec_assets']?></h3>
					<div class="lpn-set-secbody">
						<div class="lpn-set-sub" id="lpn_set_sub_idPrefixes" data-saved="project"><?=$ec_lang['lpn_settings_id_prefixes']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_id_fields" class="lpn-set-part"></div></div>
						<div class="lpn-set-sub" id="lpn_set_sub_defaults" data-saved="project"><?=$ec_lang['lpn_settings_defaults']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_default_fields" class="lpn-set-part"></div></div>
						<?php // ---- Custom properties (ROADMAP Task 636) ----
						      // A field the user invents. The body is one abbreviated DESIGN TABLE, a row per
						      // property, built by js/looped-network.js; the heading lives here with every other
						      // sub-heading so that where a control sits is readable in one place. ?>
						<div class="lpn-set-sub" id="lpn_set_sub_customProps" data-saved="project"><?=ecTipLabel($ec_lang['lpn_settings_custom_props'], $ec_lang['lpn_settings_custom_props_note'])?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_custom_fields" class="lpn-set-part"></div></div>
					</div>
				</section>
				<?php // ---- Section: CALCULATION ----
				      // Solver, Units, Time, Hydraulics -- what the numbers MEAN, WHEN they are asked for, and HOW
				      // they are solved. "Hydraulics" is EPANET's own name for the third group (its
				      // Analysis Options are Hydraulics, Quality, Reactions, Times, Energy), so Tom's
				      // future Quality category is a sibling of it rather than a new idea.
				      //
				      // The time fields are built by js/lpn-time.js, which owns every string in them;
				      // absent that file the sub-heading stands over an empty body rather than breaking.
				      // The bottom pane's Time tab keeps the TRANSPORT -- play, step, slider -- because
				      // that changes which moment you are looking at and never touches the document. ?>
				<section id="lpn_set_sec_calc" class="lpn-set-sec" data-set-sec="calc">
					<h3 class="lpn-set-head"><?=$ec_lang['lpn_settings_sec_calculation']?></h3>
					<div class="lpn-set-secbody">
						<?php // Solver: which solver answers, and when it runs (Tom, 2026-11-01: *"Shouldn't the first
						      // three settings under Calculation, Hydraulics be directly under Calculation or
						      // Calculation, Solver?"*). EPANET's and Bentley's word. Hydraulics keeps the model. ?>
						<div class="lpn-set-sub" id="lpn_set_sub_solver" data-saved="project"><?=$ec_lang['lpn_settings_solver']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_solver_fields" class="lpn-set-part"></div></div>
						<div class="lpn-set-sub" id="lpn_set_sub_units" data-saved="project"><?=$ec_lang['lpn_view_units']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_units_fields" class="lpn-set-part"></div></div>
						<div class="lpn-set-sub" id="lpn_set_sub_time" data-saved="project"><?=$ec_lang['lpn_time_menu']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_time_fields" class="lpn-set-part"></div></div>
						<div class="lpn-set-sub" id="lpn_set_sub_hydraulics" data-saved="project"><?=$ec_lang['lpn_settings_hydraulics']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_hydraulics_fields" class="lpn-set-part"></div></div>
						<?php // Energy after Hydraulics: it is the one section here whose answer is money,
						      // and it is read on the extended-period run, so it sits after the clock and
						      // after the analysis that needs one (ROADMAP Task 566). ?>
						<div class="lpn-set-sub" id="lpn_set_sub_energy" data-saved="project"><?=$ec_lang['lpn_settings_energy']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_energy_fields" class="lpn-set-part"></div></div>
						<?php // **WATER QUALITY LAST, AND THIS REVERSES EPANET'S OWN ORDER ON PURPOSE**
						      // (Tom, 2026-09-04: *"Put the Water Quality stuff at the bottom of the options
						      // since it's advanced stuff."*). It used to follow Hydraulics because that is
						      // EPANET's Analysis Options order -- Hydraulics, Quality, Reactions, Times,
						      // Energy -- and the argument was that nobody should have to learn a second
						      // arrangement of the same ideas. That argument is kept here because it is a
						      // good one and would otherwise be re-made; what outranks it is that this is
						      // the section fewest readers want, and putting it mid-list makes everyone
						      // scroll past a chemistry question to reach the clock. Depth, not EPANET's
						      // sequence, decides the order of a list a beginner reads top to bottom. ?>
						<div class="lpn-set-sub" id="lpn_set_sub_quality" data-saved="project"><?=$ec_lang['lpn_settings_quality']?><?=lpnSavedMark('project')?></div>
						<div class="lpn-set-subbody"><div id="lpn_set_quality_fields" class="lpn-set-part"></div></div>
					</div>
				</section>
				<?php // **CREDITS IS A CATEGORY OF ITS OWN, AND IT IS THE LAST ONE** (Tom, 2026-09-06:
				      // "Add a category of one at the bottom of lpn Settings for Credits, and put the Credits
				      // there."). It was a bare FOOTER under every section, which is where Tom put it on
				      // 2026-08-19 after finding three sentences of licence text standing between Map
				      // appearance and Page ("It's a bit long for this place"). Both placements answer that
				      // complaint; a named section also earns a row in the index, so a reader looking for the
				      // acknowledgement can find it instead of scrolling to the bottom hoping.
				      //
				      // **AND IT IS EXEMPT FROM THE SEARCH FILTER, WHICH THE FOOTER GOT FOR FREE AND A
				      // SECTION DOES NOT.** Apache-2.0 clause 2 says the acknowledgement must appear in the
				      // software; the footer sat outside the nodes applySetboxFilter() hides, so it was on
				      // screen whenever the box was. An ordinary section would vanish on any search but the
				      // word "credits", which would be the licence broken by a text box. `data-set-nofilter`
				      // is that exemption, and it is read in one place.
				      //
				      // The heading reuses lpn_settings_color_credits -- the same whole label the colouring
				      // section's own link carries, which is what that link now jumps to. One concept, one
				      // key, 27 languages already written. Filled by buildColoringSection() from
				      // EngCalcs.lpnRamps.CREDITS, verbatim and untranslated. ?>
				<section id="lpn_set_sec_credits" class="lpn-set-sec" data-set-sec="credits" data-set-nofilter="1">
					<h3 class="lpn-set-head"><?=$ec_lang['lpn_settings_color_credits']?></h3>
					<div class="lpn-set-secbody">
						<div id="lpn_set_ramp_credits" class="lpn-rp-credit"></div>
					</div>
				</section>
			</div>
		</div>
		<?php // Shown only while the filter matches nothing, so an empty box is never mistaken for a
		      // box that failed to build. ?>
		<p id="lpn_setbox_none" class="lpn-setbox-none" style="display:none"></p>
	</div>
</div>
<?php // ---- THE LIBRARIES BOX (ROADMAP Tasks 462 and 460) -----------------------------------------
      //
      // Tom, 2026-08-20: "for Water Networks, I think we also need the following in a group:
      // Libraries (Patterns, Curves, Controls, Pumps, Pipes, Custom), Settings, Simulate,
      // Transport, Time selectors."
      //
      // **WHY A BOX OF ITS OWN, AND NOT THE TWO PLACES THAT ALREADY EXIST.**
      //
      //   * NOT the Settings box. The membership rule would let it in -- a pattern is a
      //     whole-project thing -- but the SHAPE would not survive: every row in that box is one
      //     name and one control in a measured column (dev/browser-pass/specs/setbox.js measures
      //     the control column's x and caps a number box at 80 px), and a pattern is a series with
      //     a chart beside it, a curve is a table, and a control is a sentence. Three exemptions to
      //     the one design that box exists to hold is not a section, it is a second box wearing the
      //     first one's chrome. Tom also names Libraries BESIDE Settings in the toolbar group, so
      //     he is already holding them apart.
      //   * NOT the bottom pane. That pane is for what is READ WHILE THE MAP IS EDITED, and its
      //     seven tabs are one generic row-per-element table (renderPaneTable). None of these three
      //     is row-per-element -- a pattern's rows are its own multipliers -- and authoring a
      //     control is not reading. Three more tabs would also be ten, and the tab strip wraps at a
      //     narrow window, which costs the map height.
      //
      // So: a standing box, dragged by its chrome, closed by its X, by Escape, and by the button
      // that opened it -- the same three the Settings box and the property popup have. Its
      // structure is the Settings box's, borrowed WHOLESALE (.lpn-setbox-* panes, index and
      // content), because a second box on this page must look like the first one.
      //
      // **THE INDEX IS A CHOOSER, NOT A SCROLL INDEX.** Settings derives its index from headings
      // and scrolls to them; these three are disjoint editors rather than sections of one document,
      // so a click SHOWS one and hides the others. Built in JS (buildLibraryBox), because what is
      // in each depends entirely on the document. ?>
<div id="lpn_library_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-libbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_libbox_title">
	<div id="lpn_libbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_library_menu']?></div>
	<button type="button" id="lpn_libbox_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div class="lpn-setbox-panes">
			<nav id="lpn_libbox_index" class="lpn-setbox-index" aria-label="<?=htmlspecialchars($ec_lang['lpn_library_menu'])?>"></nav>
			<div id="lpn_libbox_content" class="lpn-setbox-content"></div>
		</div>
	</div>
</div>
<?php // ---- THE FIRE FLOW BOX (ROADMAP Task 530) ----
      //
      // ONE RUN, ONE STORED RESULT SET, TWO REPORTS -- which is why this is one box and not two
      // buttons. Two buttons would ask the user to choose between "can this junction deliver the
      // flow" and "does drawing it break something else" before they can see what either says, and
      // the three-state map colouring Tom asked for needs both answers for every junction at once.
      //
      // A BOX, MOVEABLE AND RESIZEABLE, AND IT CENTRES (Tom, 2026-08-27). It borrows the Settings
      // box's whole shell -- `resize: both`, the touch grabber, the title in the drag band, the
      // scrolling body -- so there is one set of box mechanics on this page rather than a third.
      // The controls and both reports are built in JS (buildFireFlowBox), because what is in them
      // depends entirely on the document and on what the last run found. ?>
<div id="lpn_ff_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_ffbox_title">
	<div id="lpn_ffbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_ff_title']?></div>
	<button type="button" id="lpn_ff_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_ff_controls" class="lpn-ff-controls"></div>
		<div id="lpn_ff_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php /* THE RUN'S OWN DIALOG (ROADMAP Task 530). Progress, a Stop button and nothing else, on
   Tom's ruling of 2026-08-30. No close X: closing it would have to mean stopping the run, which is
   what the Stop button already says in words, and two controls for one act is how a user learns to
   distrust both. It sits above the fire flow box (z-index 23 against 22) because it is the modal
   half of the same act, and its body is built by openFireFlowRunBox(). */ ?>
<?php // CRITICALITY ANALYSIS (Tom, 2026-09-30): break each asset in turn and report what the system
      // loses. Fire flow's sibling, on the same box shell; the controls and the report are built in
      // JS (buildCriticalityControls, rebuildCriticalityReport). Its progress uses fire flow's run
      // dialog below, retitled for the run. ?>
<div id="lpn_crit_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_critbox_title">
	<div id="lpn_critbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_crit_title']?></div>
	<button type="button" id="lpn_crit_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_crit_controls" class="lpn-ff-controls"></div>
		<div id="lpn_crit_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // DEMAND SCALING (ROADMAP Task 754; Tom, 2026-09-30 and 2026-10-01): the demands multiplied on
      // a copy, and the largest multiplier the system holds above a pressure limit. The third
      // sibling on fire flow's box shell; built in JS (buildDemandScaleControls,
      // rebuildDemandScaleReport). ?>
<div id="lpn_ds_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_dsbox_title">
	<div id="lpn_dsbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_ds_title']?></div>
	<button type="button" id="lpn_ds_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_ds_controls" class="lpn-ff-controls"></div>
		<div id="lpn_ds_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // THE PUMP ENERGY REPORT (ROADMAP Task 566). What each pump ran, what it drew and what it
      // cost: the one answer on this page that is money. It borrows the fire flow box's whole
      // shell -- the drag band, the resize grip, the scrolling body -- so this page has one set of
      // box mechanics and not a fourth. The report itself is built in JS (rebuildEnergyReport),
      // because it exists only for as long as the run that produced it. ?>
<div id="lpn_energy_box" class="d-print-none lpn-popover lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_energybox_title">
	<div id="lpn_energybox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_energy_title']?></div>
	<button type="button" id="lpn_energy_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_energy_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // THE CONTOUR BOX (ROADMAP Task 600; Tom, 2026-10-03: *"we may want the Contour graph command
      // open a control box for this with color and contour controls"*). Small and non-modal, on the
      // Find box's shell: the drag band holds the title, the body is rows of a name and a control,
      // built in JS by buildContourBox() because every row reads the project's settings. Remembered
      // per browser as `lpn_contourbox`, like every other standing box. ?>
<div id="lpn_contour_box" class="d-print-none lpn-popover lpn-sheetbox lpn-findbox lpn-contourbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_contour_title">
	<div id="lpn_contour_title" class="lpn-setbox-title"><?=$ec_lang['lpn_contour_plot']?></div>
	<button type="button" id="lpn_contour_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div id="lpn_contour_body" class="lpn-popover-body"></div>
</div>
<?php // THE SCREENSHOT BOX (Tom, 2026-10-05: *"I hoped that there would be a box, possibly non-modal
      // and dockable, with the magnification amount and any other possible future settings for the
      // snip."*). Opens with Map > Screenshot, on the Contour box's shell. Its magnification is a
      // preference of this browser, not modelling data, so it rides in `lpn_snipbox` beside where
      // the box sits, and never in the project. ?>
<div id="lpn_snip_box" class="d-print-none lpn-popover lpn-findbox lpn-snipbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_snip_title">
	<div id="lpn_snip_title" class="lpn-setbox-title"><?=$ec_lang['lpn_screenshot_menu']?></div>
	<button type="button" id="lpn_snip_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div id="lpn_snip_body" class="lpn-popover-body"></div>
</div>
<?php // THE SCENARIO COMPARISON (the planning engineer's wish-list row 2). Solve every scenario in
      // the project and print one row each: the lowest pressure and the highest velocity, and where
      // each was found. It borrows the fire flow box's shell for the reason the pump energy report
      // does -- one set of box mechanics on this page, not a fifth -- and its table is built in JS
      // (rebuildScenarioCompareReport), because it exists only for as long as the run behind it. ?>
<div id="lpn_scncmp_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_scncmp_title">
	<div id="lpn_scncmp_title" class="lpn-setbox-title"><?=$ec_lang['lpn_scncmp_title']?></div>
	<button type="button" id="lpn_scncmp_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_scncmp_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // THE EPANET RUN REPORT GETS A BOX OF ITS OWN (ROADMAP Task 570). Tom, 2026-09-02: *"EPANET
      // report: How about we make that another draggable, sizeable, modal box?"* -- and, asked,
      // *"I meant non-modal. Sorry. Not easy to remember."* So it is the sixth ORDINARY box and
      // stops nothing, on the same shell as the fire flow, pump energy and scenario comparison
      // reports. It cost almost nothing structurally, which is the whole point of those seams.
      //
      // **THE BODY IS A <pre> WITH ITS OWN HORIZONTAL SCROLLER, and that is not a detail.** The
      // text is EPANET's own and untranslated (lpn_time_run_report_tip says so), and an EPANET
      // .rpt is column-aligned monospace: wrapping it destroys the only structure it has. The
      // popover body scrolls vertically already; this adds the other axis, inside the box. ?>
<div id="lpn_rptbox" class="d-print-none lpn-popover lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_rptbox_title">
	<div id="lpn_rptbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_time_run_report']?></div>
	<?php // Copy sits in the sticky .lpn-box-tools row, not the title band (the dock icons' and the
	      // X's): the report can be thousands of lines, and a Copy that scrolls away with the text
	      // is a Copy nobody finds. ?>
	<button type="button" id="lpn_rptbox_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div class="lpn-box-tools"><button type="button" id="lpn_rptbox_copy" class="lpn-rptbox-copy"><?=$ec_lang['points_data_copy']?></button></div>
		<p id="lpn_rptbox_scn" class="lpn-ff-note" style="display:none"></p>
		<pre id="lpn_rptbox_pre" class="lpn-rptbox-pre"></pre>
	</div>
</div>
<?php // THE STATUS REPORT (ROADMAP Task 716). EPANET's Report > Status: what changed, in time
      // order, over the last extended period simulation -- pumps and valves opening or closing,
      // tanks filling, emptying, filling up or running dry, and a step that did not converge. It
      // borrows the same box shell as the reports above it; the list is built in JS
      // (rebuildStatusReport) because it exists only for as long as the run behind it. ?>
<div id="lpn_status_box" class="d-print-none lpn-popover lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_statusbox_title">
	<div id="lpn_statusbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_status_title']?></div>
	<button type="button" id="lpn_status_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_status_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // THE SCENARIO MANAGER (dev/scenario-alternatives.md, stage 6; Tom, 2026-10-09). A narrow
      // docked box holding the inheritance tree of the scenarios and of each alternatives category:
      // name, rename, add, delete and move children and branches, and nothing else. Its position is
      // window furniture (localStorage `lpn_smbox`), never in the project file. The tree itself is
      // built in JS (rebuildScenarioManager). ?>
<div id="lpn_sm_box" class="d-print-none lpn-popover lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_smbox_title">
	<div id="lpn_smbox_title" class="lpn-setbox-title"><?=ecTipLabel($ec_lang['lpn_sm_title'], $ec_lang['lpn_sm_help'])?></div>
	<button type="button" id="lpn_sm_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<?php // ONE BOX, TWO PANES, LAID OUT AS SETTINGS LAYS OUT ITS INDEX AND ITS CONTENT (Tom,
		      // 2026-10-16: "this is a consolidated box now"): the manager's tree, Settings' own slim
		      // divider, and the Tables pane's Scenarios table moved in beside it (smTableSync()). One
		      // title band, one X, one row of dock buttons, one border. The divider and the table pane
		      // show only while the table is in (.lpn-sm-has-table on the box). ?>
		<div id="lpn_sm_panes" class="lpn-setbox-panes lpn-sm-panes">
			<div id="lpn_sm_body" class="lpn-sm-body"></div>
			<div id="lpn_sm_divider" class="lpn-setbox-divider lpn-sm-divider" role="separator"
				aria-orientation="vertical" tabindex="0"
				aria-label="<?=htmlspecialchars($ec_lang['lpn_pane_tab_scenarios'])?>"></div>
			<div id="lpn_sm_table" class="lpn-sm-table" role="region"
				aria-label="<?=htmlspecialchars($ec_lang['lpn_pane_tab_scenarios'])?>"></div>
		</div>
	</div>
</div>
<?php // THE FULL REPORT (ROADMAP Task 715). EPANET's Report > Full: every node and every link at
      // every reporting time step of the last run. Built in JS (rebuildFullReport) from the same
      // frames the Status report and the Tables pane read, so the three cannot disagree. Download
      // and Print sit in the sticky .lpn-box-tools row at the top of the body, never in the title
      // band (that band is the dock icons' and the X's), and the row stays put as the table
      // scrolls, because this table can run to thousands of rows and a button that scrolls away
      // with it is a button nobody finds. ?>
<div id="lpn_full_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_fullbox_title">
	<div id="lpn_fullbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_full_title']?></div>
	<button type="button" id="lpn_full_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_full_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // THE CALIBRATION REPORT (ROADMAP Task 601). EPANET's Report > Calibration: measured field
      // data from a calibration file against the last run, on EPANET's three tabbed pages. The
      // file input lives inside the box because loading a file is the box's own first step; the
      // file is held in memory only, and so is where the box sits -- it writes nothing to the
      // visitor's device. Built in JS (rebuildCalibReport). ?>
<div id="lpn_calib_box" class="d-print-none lpn-popover lpn-sheetbox lpn-setbox lpn-ffbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_calibbox_title">
	<div id="lpn_calibbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_calib_title']?></div>
	<button type="button" id="lpn_calib_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<input type="file" id="lpn_calib_file" accept=".dat,.txt,.cal,text/plain" style="display:none">
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_calib_report" class="lpn-ff-report"></div>
	</div>
</div>
<?php // THE DEMAND CATEGORIES BOX (sheet-light branch). Properties shows a junction's Base demand and a count; this is where the
      // categories are added, changed and removed, and where the customers lumped at the junction are listed. Built in JS
      // (rebuildDemandsBox), titled for the junction it shows. ?>
<div id="lpn_demands_box" class="d-print-none lpn-popover lpn-setbox lpn-demandsbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_demands_title">
	<div id="lpn_demands_title" class="lpn-setbox-title"><?=$ec_lang['lpn_demand_cats']?></div>
	<button type="button" id="lpn_demands_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body">
		<div id="lpn_demands_body"></div>
	</div>
</div>
<div id="lpn_ff_run_box" class="d-print-none lpn-popover lpn-ffrunbox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_ffrun_title">
	<div id="lpn_ffrun_title" class="lpn-setbox-title"><?=$ec_lang['lpn_ff_run_title']?></div>
	<div class="lpn-popover-body">
		<div id="lpn_ff_run_body"></div>
	</div>
</div>
<?php // ONE menu popover, reused by all three menus (ROADMAP Task 211): the File menu, a tab's own
      // menu, and the tab-strip overflow list. They differ only in their rows, and openMenu() in
      // js/looped-network.js builds those, so three popovers would have been three copies of the
      // same positioning and dismissal code. Replaces the Projects panel of Task 146.08 -- the tab
      // strip now answers "which network am I looking at", permanently and without a click. ?>
<div id="lpn_menu_popup" class="d-print-none lpn-popover" style="display:none;position:fixed;z-index:1850;background:var(--ec-box-bg);border:var(--ec-box-border);padding:4px;box-shadow:var(--ec-box-shadow)">
	<div id="lpn_menu_list"></div>
</div>
<?php // The SUBMENU layer (Task 264 rework, Tom 2026-08-10: "the universal convention is for that to
      // be a fly-out submenu of New rather than a visually disconnected replacement"). A second
      // element rather than a second use of the first, because a fly-out's whole point is that the
      // PARENT STAYS ON SCREEN -- replacing the list in one popup is what made New read as a menu
      // that had been navigated away from. z-index one above its parent so it paints over it where
      // the clamp has to overlap them on a narrow window. ?>
<div id="lpn_menu_popup2" class="d-print-none lpn-popover" style="display:none;position:fixed;z-index:1851;background:var(--ec-box-bg);border:var(--ec-box-border);padding:4px;box-shadow:var(--ec-box-shadow)">
	<div id="lpn_menu_list2"></div>
</div>
<?php // The THIRD level, used only by File > Import and File > Export (a group row such as Network opens
      // its rows beside the Import fly-out). One element more, same reason as the second. ?>
<div id="lpn_menu_popup3" class="d-print-none lpn-popover" style="display:none;position:fixed;z-index:1851;background:var(--ec-box-bg);border:var(--ec-box-border);padding:4px;box-shadow:var(--ec-box-shadow)">
	<div id="lpn_menu_list3"></div>
</div>
<?php // ONE dialog, reused for every question that has to be answered before anything else happens:
      // the close prompt, the read-only choice when somebody else has the file, and the first-run
      // file training panel. Deliberately NOT window.confirm(): showSaveFilePicker() needs a live
      // user activation, and Chrome's transient activation expires after a few seconds, so a
      // blocking dialog would work for a fast reader and throw for a careful one. A button in here
      // is a fresh click, so it always has an activation of its own. ?>
<!-- Swallows every click that is not in the dialog, which is what makes aria-modal true.
     z-index sits one below the dialog's 40. -->
<div id="lpn_dialog_backdrop" class="d-print-none" style="display:none;position:fixed;z-index:1860;left:0;top:0;right:0;bottom:0;background:var(--ec-a-0-0-0-25)"></div>
<?php // **AND EVERY QUESTION THE PAGE ASKS** (Task 710): askDialog() in js/looped-network.js puts each
      // former alert/confirm/prompt in here, with the same title bar as the page's other boxes. ?>
<div id="lpn_dialog" class="d-print-none lpn-dialog" role="dialog" aria-modal="true" aria-describedby="lpn_dialog_body" style="display:none;position:fixed;z-index:1870;left:50%;top:20%;transform:translateX(-50%);background:var(--ec-box-bg);border:var(--ec-box-border);box-shadow:var(--ec-box-shadow)">
	<div id="lpn_dialog_title" class="lpn-setbox-title" style="display:none"></div>
	<div id="lpn_dialog_body"></div>
	<div id="lpn_dialog_buttons" style="margin-top:10px;text-align:right"></div>
</div>

<?php // THE NOTES AND THE FEEDBACK LINE BOTH LEFT THE PAGE BODY (Tom, 2026-08-14: "LPN has a Help
      // menu now. Are we going to put the notes there and bump the bottom of the map against the
      // bottom of the screen?"). On a twenty-line calculator the Notes sit a scroll below the
      // answer and cost nothing; on a full-window map editor they are the reason the canvas stops
      // short of the fold, on the one page in the suite where vertical room IS the product.
      //
      // **THE MARKUP STAYS IN THE PAGE, hidden, rather than being built by JS.** These are six
      // translated definition pairs -- real content in 27 languages, and the only prose on this
      // page that says what the calculator assumes. Moving them into a JS string would take them
      // out of the HTML a search engine reads and out of the document a reader can print or
      // Find-in-page. So the popover below IS the notes: one copy, in the source, revealed by
      // Help > Notes.
      //
      // echoFeedback() is simply not called here, alone among the calculators. Its invitation now
      // lives as Help > Fix something (which opens contact.php in a new tab, like every other row
      // in that menu) and the template_feedback prose itself moved onto contact.php, where somebody
      // who followed the invitation actually reads it. ?>
<?php // ---- THE NEW-PROJECT BOX (ROADMAP Task 477) -------------------------------------------------
      //
      // It replaces the four-row File > New fly-out -- xy/US, xy/SI, lat-lon/US, lat-lon/SI -- which
      // could only ever offer the CROSS of two questions and had no room at all for the third and
      // fourth (which units exactly, and which head-loss formula). Tom, 2026-08-22, naming the
      // scope from epanet-js: *"they have a wizard box with xy and lat/lon as the top choices, and
      // if lat/lon is selected, a search box is enabled. Below it are the units and head loss
      // formula selectors."*
      //
      // **THE ARGUMENT AGAINST IT WAS REAL AND IS ANSWERED BY THE DEFAULTS.** The fly-out ASKED FOR
      // NOTHING -- the choice was which row you clicked -- and a wizard puts a form in front of the
      // commonest action. So every control here opens on a working answer (the visitor's own unit
      // preset, an xy grid, Hazen-Williams), and Create is the first thing the keyboard reaches:
      // the box can be dismissed with one press by anybody who wanted the old one-click blank.
      //
      // **STATIC MARKUP, filled and wired by newProjectBox() in js/looped-network.js**, for the same
      // reason every other panel on this page is: the strings are language keys and PHP is where
      // those live. What JS builds here is only the eight unit selects, and those are CLONED from
      // the page's own strip so nothing about a unit family or an option value is retyped. ?>
<div id="lpn_new_panel" class="d-print-none lpn-popover lpn-sheetbox" style="display:none;position:fixed;z-index:22;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_new_title">
	<div id="lpn_new_title" class="lpn-setbox-title"><?=$ec_lang['lpn_tab_new']?></div>
	<button type="button" id="lpn_new_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-gridhost" id="lpn_new_body">
		<?php // THE TOP CHOICE, and it is top because it is the one that cannot be changed afterwards
		      // (Task 641 phase 2, Tom's own specification of 2026-09-13). **TWO ANSWERS, NOT THREE.**
		      // A geographic project states a PROJECTION, and lat/lon is one of them -- EPSG:3857, the
		      // Web Mercator the drawing frame has always been. What is left over is the project that
		      // sits on no part of the Earth: local, schematic, custom, or not georeferenced yet.
		      //
		      // The permanence is stated in the group tip, in Tom's words, because this control is the
		      // only place it can be read before it binds. LPN_COORDS_GEO and assignProjectCrs() are
		      // where the two doors are actually shut.
		      //
		      // Each radio carries its own "?" INSIDE its label, which is the shipped pattern one line
		      // down in the legend rather than a new one: the glyph selects the radio it explains,
		      // which is the radio you were reading about. ?>
		<?php // ONE GRID (Task 828, Tom 2026-10-25): a heading spans the box; each choice is a row, its
		      // words in the name track, its radio, select or button in the value track, and what
		      // belongs beside it (the projection chooser and its answer) in the last. ?>
		<div class="lpn-ghead lpn-new-head"><?=ecTipLabel($ec_lang['lpn_new_coordsys'], $ec_lang['lpn_new_coordsys_tip'])?></div>
		<div class="lpn-grid">
			<div class="lpn-grow">
				<?php // Reuses Convert as's own lpn_convas_epsg / lpn_convas_epsg_tip (2026-09-25):
				      // once "projection" left both strings, this radio's own wording was identical
				      // to Convert as's, and a second copy of the same sentence is the one that
				      // could drift from it. ?>
				<span class="lpn-gname"><label for="lpn_new_coords_geo"><?=ecTipLabel($ec_lang['lpn_convas_epsg'], $ec_lang['lpn_convas_epsg_tip'])?></label></span>
				<span class="lpn-gval lpn-gwrap"><input type="radio" id="lpn_new_coords_geo" name="lpn_new_coords" value="geo">
				<?php // THE CHOOSER IS AN ELLIPSIS BUTTON AND THE ANSWER SITS BESIDE IT (Tom, 2026-09-14:
				      // *"The button is not a good place for the full projection name. How about an
				      // ellipsis button followed by the name?"*). It used to be one control doing both
				      // jobs -- the button's own label was the projection -- and a button that changes
				      // width every time you use it is a button that moves under the pointer. Register
				      // names run to 50 characters and there are 5,346 of them now, which is what turned
				      // a tidy idea into a stretched control.
				      //
				      // Still ONE thing to press, and the "..." is this page's own spelling of "opens a
				      // box". The name is TEXT, not a second control: nothing to click, nothing to tab
				      // to, and it can wrap without dragging the button with it. The button names the
				      // projection through aria-describedby, so a screen reader still hears what it
				      // would be changing rather than a bare ellipsis. ?>
				<button type="button" id="lpn_new_crs_pick" aria-describedby="lpn_new_crs_name" aria-label="<?=htmlspecialchars(strip_tags($ec_lang['lpn_new_coordsys']))?>">&hellip;</button><span id="lpn_new_crs_name" class="lpn-new-crs-name"></span></span>
			</div>
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_new_coords_local"><?=ecTipLabel($ec_lang['lpn_new_coordsys_local'], $ec_lang['lpn_new_coordsys_local_tip'])?></label></span>
				<input type="radio" class="lpn-gval" id="lpn_new_coords_local" name="lpn_new_coords" value="local" checked>
			</div>
		</div>
		<?php // The units, as Tom answered it on 2026-08-24: *"all units are shown ... with the US and
		      // SI presets to set them."* The selects are built by JS from the page's own strip; the
		      // two preset buttons are here because they are markup with strings in them. ?>
		<div class="lpn-ghead lpn-new-head"><?=ecTipLabel($ec_lang['lpn_view_units'], $ec_lang['lpn_new_units_tip'])?></div>
		<div class="lpn-new-presets lpn-gfull">
			<?php // SI first, US second, the order the page's own preset row uses (Tom, 2026-07-30:
			      // the suite serves a worldwide audience and most of it is metric). Same two
			      // strings as that row, so there is one name for each system on this page. ?>
			<button type="button" id="lpn_new_si"><?=$ec_lang['calc_units_si']?></button>
			<button type="button" id="lpn_new_us"><?=$ec_lang['calc_units_us']?></button>
		</div>
		<div id="lpn_new_units_fields" class="lpn-gsub"></div>
		<?php // Head loss at CREATION rather than four levels down in Settings -- it is a decision
		      // about the whole model and it decides what the roughness column of every pipe means.
		      // Every label is borrowed from bpn_, so this row costs no new key. ?>
		<div class="lpn-grid">
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_new_method"><?=$ec_lang['bpn_method']?></label></span>
				<select id="lpn_new_method" class="lpn-gval lpn-gw-fill">
					<option value="hw"><?=$ec_lang['bpn_method_hw']?></option>
					<option value="dw"><?=$ec_lang['bpn_method_dw']?></option>
					<option value="manning"><?=$ec_lang['bpn_method_manning']?></option>
				</select>
			</div>
		</div>
		<div class="lpn-new-actions lpn-gfull">
			<button type="button" id="lpn_new_create"><?=$ec_lang['lpn_new_create']?></button>
			<button type="button" id="lpn_new_cancel"><?=$ec_lang['lpn_cancel']?></button>
		</div>
	</div>
</div>

<?php // ---- FILE, CONVERT AS... (ROADMAP Task 696, absorbing 688 and 693) ------------------------
      //
      // Tom's shape, 2026-09-22/23: *"(a) Project and units (maybe this one menu row as 'Convert
      // as...' can handle both units and coordinates), (b) step 1 (if CRS changed), (c) step 2 (if
      // CRS changed)."* And: *"The first thing it needs to do is ask what coordinate system we are
      // going to."* So this box is page (a), and the coordinate system is its first question. The
      // three cases are his (R-155): EPSG, unnamed (local) georeference, not georeferenced. The
      // EPSG chooser is the New project box's own, and the units are cloned from the strip exactly
      // as that box clones them. Filled by js/looped-network.js (openConvertAsBox). ?>
<div id="lpn_convas_panel" class="d-print-none lpn-popover lpn-sheetbox" style="display:none;position:fixed;z-index:22;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 12px 12px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_convas_title">
	<div id="lpn_convas_title" class="lpn-setbox-title"><?=$ec_lang['lpn_convas_title']?></div>
	<button type="button" id="lpn_convas_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<?php // The coordinate system and the units are Label | Value rows of the box's one grid, as in New project
	      // (Task 828); the rounding table below is its own three-column table and stays one. ?>
	<div class="lpn-popover-body lpn-gridhost" id="lpn_convas_body">
		<div class="lpn-ghead lpn-new-head"><?=ecTipLabel($ec_lang['lpn_new_coordsys'], $ec_lang['lpn_convas_coordsys_tip'])?></div>
		<div id="lpn_convas_from" class="lpn-gspan"></div>
		<div class="lpn-grid">
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_convas_kind_epsg"><?=ecTipLabel($ec_lang['lpn_convas_epsg'], $ec_lang['lpn_convas_epsg_tip'])?></label></span>
				<span class="lpn-gval lpn-gwrap"><input type="radio" name="lpn_convas_kind" id="lpn_convas_kind_epsg" value="epsg">
				<button type="button" id="lpn_convas_crs_pick" aria-describedby="lpn_convas_crs_name" aria-label="<?=htmlspecialchars(strip_tags($ec_lang['lpn_convas_epsg']))?>">&hellip;</button>
				<span id="lpn_convas_crs_name" class="lpn-new-crs-name"></span></span>
			</div>
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_convas_kind_unnamed"><?=ecTipLabel($ec_lang['lpn_convas_unnamed'], $ec_lang['lpn_convas_unnamed_tip'])?></label></span>
				<input type="radio" class="lpn-gval" name="lpn_convas_kind" id="lpn_convas_kind_unnamed" value="unnamed">
			</div>
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_convas_kind_none"><?=ecTipLabel($ec_lang['lpn_crs_none'], $ec_lang['lpn_convas_none_tip'])?></label></span>
				<input type="radio" class="lpn-gval" name="lpn_convas_kind" id="lpn_convas_kind_none" value="none">
			</div>
		</div>
		<div class="lpn-ghead lpn-new-head"><?=ecTipLabel($ec_lang['lpn_view_units'], $ec_lang['lpn_convas_units_tip'])?></div>
		<div class="lpn-new-presets lpn-gfull">
			<button type="button" id="lpn_convas_si"><?=$ec_lang['calc_units_si']?></button>
			<button type="button" id="lpn_convas_us"><?=$ec_lang['calc_units_us']?></button>
		</div>
		<div id="lpn_convas_units_fields" class="lpn-gsub"></div>
		<?php // Tom's rounding request (Task 688): "Diameter, Depth, Demand and Flow, Head", each a
		      // selector of nearest 100, 10, 1, 0.1, 0.01, 0.001. The steps are numbers, not words, so
		      // they are not language keys. "No rounding" is the default: rounding changes a number
		      // beyond what the conversion itself does, so it is something a person asks for.
		      //
		      // Two columns (Tom, 2026-09-23): Round converted values, unchanged, and Label -- a
		      // suffix appended after that quantity on the copy's own map labels, through the same
		      // per-field labelSettings.suffix a Labels row already writes (js/looped-network.js
		      // setLabelAffix()), pre-filled from the unit chosen above.
		      //
		      // **DEPTH (TANK LEVEL) HAS NO SUCH FIELD, AND ITS BOX IS DISABLED RATHER THAN
		      // INVENTING ONE.** `level` is not one of nodeFieldDefs()'s rows. Making it one was
		      // measured, not guessed: it touches defaultLabelSettings() in four places (the node
		      // on/off map, its decimals map, and a RENUMBER of the seven-entry node priority rank
		      // -- Task 445's drop order, which dev/lpn-spike/label-priority-harness.js and
		      // node-shed-harness.js assert invariants over and would need new fixtures for), a new
		      // LPN_NODE_DROP_RULE classification (a judgement call among 'like'/'low'/'extreme',
		      // not mechanical), nodeFieldDefs() itself, and the value computed and pushed in BOTH
		      // node label render paths (refreshLabelTextPass() and the single-element
		      // refreshOneLabelInPlace() the stale-snapshot ruling requires) -- eight-plus touch
		      // points across the map's core render and collision path, for a feature (a new kind of
		      // map label) Tom has not asked for. That is Tom's call, not this wizard's. ?>
		<?php // ONE ROW A QUANTITY: THE ROUNDING AND THE SUFFIX SIDE BY SIDE (Tom, 2026-09-23, restored 2026-10-31). The Label column is the sheet's; the Value cell
		      // holds both controls, the step to round to and then the suffix, and the heading row over them names the second column. R-217 (Tom, 2026-09-24) dropped each
		      // row's own tip glyph; that stands. Depth's suffix box is enabled: tank water depth is a label field (nodeFieldDefs()'s 'level' row) with a suffix like the other three (Tom, 2026-09-25). ?>
		<div class="lpn-ghead lpn-new-head"><?=ecTipLabel($ec_lang['lpn_convas_round'], $ec_lang['lpn_convas_round_tip'])?></div>
		<div class="lpn-grid">
			<div class="lpn-grow lpn-convas-colhead">
				<span class="lpn-gname"></span>
				<span class="lpn-gwrap lpn-gval"><span class="lpn-convas-c1"></span><span class="lpn-convas-c2"><?=ecTipLabel($ec_lang['lpn_convas_label_col'], $ec_lang['lpn_convas_label_tip'])?></span></span>
			</div>
			<?php foreach (array('diameter' => 'lpn_field_diameter', 'depth' => 'lpn_field_tank_level',
				'flow' => 'lpn_convas_round_flow', 'head' => 'lpn_field_head') as $rk => $rkey) { ?>
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_convas_round_<?=$rk?>"><?=$ec_lang[$rkey]?></label></span>
				<span class="lpn-gwrap lpn-gval">
					<select id="lpn_convas_round_<?=$rk?>" class="lpn-convas-c1">
						<option value=""><?=$ec_lang['lpn_convas_round_none']?></option>
						<?php foreach (array('100', '10', '1', '0.1', '0.01', '0.001') as $st) { ?><option value="<?=$st?>"><?=$st?></option><?php } ?>
					</select>
					<input type="text" id="lpn_convas_suffix_<?=$rk?>" class="lpn-convas-suffix lpn-convas-c2" aria-label="<?=htmlspecialchars(strip_tags($ec_lang[$rkey]) . ' ' . strip_tags($ec_lang['lpn_convas_label_col']))?>">
				</span>
			</div>
			<?php } ?>
		</div>
		<p id="lpn_convas_zero_warn" class="lpn-unit-zero-warn" role="status"></p>
		<p class="lpn-dim"><?=$ec_lang['lpn_convas_oneway']?></p>
	</div>
	<?php // OK and Cancel stand in a footer outside the scrolling body, so they are always in view. ?>
	<div class="lpn-new-actions lpn-convas-foot">
		<button type="button" id="lpn_convas_ok"><?=$ec_lang['lpn_convas_ok']?></button>
		<button type="button" id="lpn_convas_cancel"><?=$ec_lang['lpn_cancel']?></button>
	</div>
</div>

<?php // ---- THE GEOGRAPHIC PROJECTION BOX (ROADMAP Task 641 phase 2) ----------------------------
      //
      // Tom's summary, 2026-09-13: it *"uses the map view as a UX element to filter the universe of
      // projections to the ones applicable to the project (view). Lets the user filter by name and
      // select a projection at any time."*
      //
      // **A SPATIAL FILTER IS DATA, NOT A TRANSFORM.** Every projection in the catalogue covers a
      // strip of the Earth stated in longitude and latitude -- that is what an EPSG area of use is
      // -- and a place-name result is a longitude and a latitude too, so the filter is a
      // containment test between two things that are already in the same units. Nothing here
      // converts a coordinate, and nothing here needs a projection library to exist.
      //
      // **THE PLACE SEARCH IS js/lpn-search.js, THROUGH ITS OWN GATE.** It is the suite's one
      // geocoder: EngCalcs.lpnSearchPoint() is a second DESTINATION for that engine and not a
      // second engine -- same consent question, same one-a-second rule, same chooser, same
      // repeated-query memory. See the third-party section of CLAUDE.md.
      //
      // STATIC MARKUP filled by js/looped-network.js, like every other panel here, because the
      // strings are language keys and PHP is where those live. ?>
<div id="lpn_crsbox" class="d-print-none lpn-popover lpn-sheetbox" style="display:none;position:fixed;z-index:23;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 12px 12px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_crsbox_title">
	<?php // Plain text, no tip (Tom, 2026-09-25: the old tip here read as non-functional, and a
	      // box title carries none elsewhere in this file -- see lpn_convas_title beside it). The
	      // permanence-warning tip this title used to carry had no other reader and is retired
	      // with it. ?>
	<div id="lpn_crsbox_title" class="lpn-setbox-title"><?=$ec_lang['lpn_new_coordsys']?></div>
	<button type="button" id="lpn_crsbox_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<?php // Label | Value rows of the box's one sheet (round 10b, the sheet-style audit, A11); the register's list is a list, not a value, so it spans both columns. js/looped-network.js
	      // (openCrsBox) makes the body the grid. ?>
	<div class="lpn-popover-body" id="lpn_crsbox_body">
		<?php // The two halves of Tom's top row: the spatial filter on the left and the control that
		      // MOVES the thing it filters by on the right. ?>
		<div class="lpn-grid">
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_crsbox_view"><?=ecTipLabel($ec_lang['lpn_crs_view'], $ec_lang['lpn_crs_view_tip'])?></label></span>
				<input type="checkbox" id="lpn_crsbox_view" class="lpn-gval" checked>
			</div>
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_crsbox_place"><?=ecTipLabel($ec_lang['lpn_crs_place'], $ec_lang['lpn_crs_place_tip'])?></label></span>
				<input type="text" id="lpn_crsbox_place" class="lpn-gval lpn-gw-fill" autocomplete="off" placeholder="<?=htmlspecialchars($ec_lang['lpn_new_place_hint'])?>">
			</div>
		</div>
		<div class="lpn-gfull lpn-crs-search"><button type="button" id="lpn_crsbox_search"><?=$ec_lang['lpn_crs_search']?></button></div>
		<div class="lpn-grid">
			<div class="lpn-grow">
				<span class="lpn-gname"><label for="lpn_crsbox_name"><?=ecTipLabel($ec_lang['lpn_crs_name'], $ec_lang['lpn_crs_name_tip'])?></label></span>
				<input type="text" id="lpn_crsbox_name" class="lpn-gval lpn-gw-fill" autocomplete="off">
			</div>
		</div>
		<div class="lpn-ghead"><label for="lpn_crsbox_list"><?=ecTipLabel($ec_lang['lpn_new_coordsys'], $ec_lang['lpn_crs_list_tip'])?></label></div>
		<div class="lpn-gfull lpn-crs-list">
			<select id="lpn_crsbox_list" size="10"></select>
			<div id="lpn_crsbox_note"></div>
		</div>
		<div class="lpn-new-actions lpn-gfull">
			<button type="button" id="lpn_crsbox_ok"><?=$ec_lang['lpn_dialog_ok']?></button>
			<button type="button" id="lpn_crsbox_cancel"><?=$ec_lang['lpn_cancel']?></button>
		</div>
	</div>
</div>


<?php // **THE ABOUT BOX** (ROADMAP Task 625; Tom, 2026-09-11: *"a simple popup like Notes that acts
      // like most programs"*). It REPLACES Help > About's old link to About.php, which was the
      // EngCalcs suite's About and the fourth of his four embarrassments -- a page about a
      // calculator suite, opened from an application that is no longer part of it.
      //
      // In-page rather than a link, because an About box should not tear down the workspace to
      // answer "what is this". Same furniture as the Notes popup deliberately: one kind of box,
      // one close button, one scrolling body.
      //
      // **THE DEDICATION IS IN ENGLISH ON PURPOSE AND IS NOT A LANGUAGE KEY.** It is the author's
      // own words -- a distillation of the mission paragraph already in `about_body_html` -- and
      // an author's dedication is conventionally left in the original language. Keying it would
      // send it to 26 translators as ordinary prose, and "you are not ruining everything" is the
      // kind of sentence that survives translation least well. The factual lines around it carry
      // the weight, which is what stops the box reading as unserious to somebody deciding whether
      // to trust this for a submitted report.
      //
      // **THE VERSION IS DERIVED, NOT DECLARED** -- see ecDeployIdentity(). A website has no
      // release to number, and what a bug report actually needs is which code answered. ?>
<div id="lpn_about_popup" class="d-print-none lpn-popover" style="display:none;position:fixed;z-index:20;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 12px 12px;box-shadow:var(--ec-box-shadow);max-width:30rem">
	<button type="button" id="lpn_about_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
<?php // ONE TITLE BAR ON EVERY NON-HOGGING BOX (2026-09-09). The class carries the band and the
      // divider; the 40px top padding above is the room it sits in. ?>
	<div id="lpn_about_boxtitle" class="lpn-setbox-title"><?=$ec_lang['about_main_menu']?></div>
	<div class="lpn-popover-body">
<?php   // The mark itself opens the box, so the box shows the mark: the reader's eye lands on the
        // thing they pressed.
        //
        // **THE COLOUR FAVICON, NOT THE MONO GLYPH** (Tom, 2026-09-11: *"The colored one is
        // lovely. Use it."*). I argued for mono and rendered both at real size
        // (dev/icon-preview/render/about-icon/about-icon.png); he looked and chose colour, and
        // the About box is the one place in the app where the mark is the SUBJECT rather than a
        // control, which is what makes a full-colour tile right here and wrong in the menu bar.
        //
        // An <img> of the shipped favicon rather than ecIcon(): the colour version is a composed
        // drawing with gradients and a sky, not a currentColor stroke glyph, so it is not in
        // $ec_icons and icon_name_check.php has nothing to check.
        //
        // **NO `?v=<filemtime>`, AND THAT IS THE SERVICE WORKER'S CALL RATHER THAN A PREFERENCE.**
        // It shipped with one for about ten minutes and sw_manifest_check.php refused it:
        // `ecSwAssetUrl()` deliberately does not version an image, so the worker precaches
        // `icons/favicon.svg` bare, and a page asking for `?v=...` asks for a URL the precache
        // does not hold -- a guaranteed cache miss on the one page whose offline promise matters.
        // The cost is Task 620's, already known and already true of every icon here: a CHANGED
        // favicon does not reach a visitor who has loaded the app before. Fix that at
        // ecSwAssetUrl(), for all icons at once, not by versioning one <img> and breaking the
        // precache to do it. ?>
<?php   // **THE NAME IS A LINK BECAUSE SOMEBODY TRIED TO CLICK IT** (MAH, browsing 2026-09-11,
        // relayed by Tom: *"He clicked LibreWaterNet.org in About. Maybe that can be a link to
        // Welcome on a new tab."*). A domain shown in an About box reads as clickable whatever we
        // intended, and the cheapest answer to a reader doing the reasonable thing is to let it
        // work. New tab, `rel="noopener"`: About is a side-trip, and a reader who opened it to
        // find out what this is should not lose an open project to read more. ?>
		<h2 class="lpn-about-name"><img class="lpn-about-mark" src="/engcalcs/icons/favicon.svg" alt="" width="24" height="24" /><a href="<?=htmlspecialchars(ecAppSiteUrl(), ENT_QUOTES, 'UTF-8')?>" target="_blank" rel="noopener"><?=htmlspecialchars(ecAppBrandName(), ENT_QUOTES, 'UTF-8')?></a></h2>
		<p class="lpn-about-dedication"><a href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html" target="_blank" rel="noopener"><?=htmlspecialchars($ec_lang['lpn_about_dedication'], ENT_QUOTES, 'UTF-8')?></a></p>
		<p><?=$ec_lang['lpn_about_license']?><br />Copyright &copy; 2009&ndash;2026 Thomas Gail Haws</p>
<?php   // How it is solved and What it does not do, and the page notes, are in the Guide (Tom,
        // 2026-10-09: *"It's not conventional to include notes in Help, About."*); About keeps the
        // conventional content: name, licence, credits, build. ?>
<?php   // Credits, which an About box conventionally carries (MAH's own observation) and which
        // this one can finally honour: credits.html is the About-EPANET page that survived
        // not-epanet.org, and naming what this is built on belongs here.
        //
        // **THE BRAND'S OWN SITE, THE SAME DOOR THE NAME LINK ABOVE USES, NOT THE LITERAL
        // LibreWaterNet CONSTANT** (pre-review, task 697 follow-up). EC_LWN_SITE_URL is
        // LibreWaterNet's own address unconditionally; on epanet-plus-plus.org this box's OWN
        // name links to that brand's site two lines up while Credits still pointed a visitor at
        // librewaternet.org/credits.html -- a different site than the one they were just reading
        // about. EPANET++ carries its own credits.html at its own root, so ecAppSiteUrl() (which
        // already resolves per host through ecAppBrandCurrent()) is the one function both links
        // must share. ?>
		<p><a href="<?=htmlspecialchars(ecAppSiteUrl(), ENT_QUOTES, 'UTF-8')?>credits.html" target="_blank" rel="noopener"><?=$ec_lang['lpn_about_credits']?></a></p>
<?php   // **THE SOURCE IS ONE CLICK FROM ABOUT** (Tom, 2026-11-18: *"I don't see a prominent link to the source
        // code. Why doesn't the commit id in Help, About have a link?"*). The licence above promises the source;
        // this line and the build's commit id are the two doors to it. ?>
		<p><a id="lpn_about_source" href="https://github.com/hawstom/engcalcs" target="_blank" rel="noopener"><?=$ec_lang['lpn_about_source']?></a></p>
<?php   $ec_build = ecDeployIdentity();
        if ($ec_build['date'] !== '' || $ec_build['sha'] !== '') : ?>
		<p class="lpn-about-build"><?php
            echo htmlspecialchars($ec_build['date'] !== '' && $ec_build['sha'] !== '' ? $ec_build['date'] . ' · ' : $ec_build['date']);
            if ($ec_build['sha'] !== '') : ?><a href="https://github.com/hawstom/engcalcs/commit/<?=htmlspecialchars($ec_build['sha'])?>" target="_blank" rel="noopener"><?=htmlspecialchars($ec_build['sha'])?></a><?php endif; ?></p>
<?php   endif; ?>
	</div>
</div>
<?php // ---- THE USER GUIDE (Tom, 2026-10-06; Ida's design; was the Tables and Hotkeys box, Task 745) ----
      //
      // ONE BOX where Help > "Tables and Hotkeys" and the Help > "Toolbar" fly-out stood. Four
      // sections under one search: Toolbar and Menus are DERIVED at runtime by renderGuide() in
      // js/looped-network.js from the strip and the menu rows themselves, so they cannot drift;
      // Map and Tables stay real PHP-rendered markup, as the Notes list is, so a search engine,
      // print and Find-in-page still see them. lpn_notes_6/7 moved here from Notes (Task 745) and
      // were not duplicated.
      //
      // **SAME SHELL AS NOTES** (.lpn-setbox / .lpn-notesbox), wired by wireHotkeysBox(): draggable,
      // resizable, remembered per browser as `lpn_hotkeysbox` (the key it always had; nothing new is
      // stored), dismissed only by its own X or an Escape pressed while focus is inside it. ?>
<div id="lpn_hotkeys_popup" class="d-print-none lpn-popover lpn-setbox lpn-notesbox lpn-guidebox" style="display:none;position:fixed;background:var(--ec-box-bg);border:var(--ec-box-border);padding:40px 8px 8px;box-shadow:var(--ec-box-shadow)" role="dialog" aria-labelledby="lpn_hotkeys_title">
	<div id="lpn_hotkeys_title" class="lpn-setbox-title"><?=$ec_lang['lpn_help_manual']?></div>
	<button type="button" id="lpn_hotkeys_close" class="lpn-popover-x" title="<?=htmlspecialchars($ec_lang['lpn_close'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_close'])?>">&times;</button>
	<div class="lpn-popover-body lpn-setbox-body lpn-guide-body">
<div id="lpn_guide_panes" class="lpn-guide-panes">
<aside id="lpn_guide_rail" class="lpn-guide-rail" aria-label="<?=htmlspecialchars($ec_lang['lpn_guide_contents'])?>">
	<div class="lpn-guide-railhead">
		<button type="button" id="lpn_guide_railtoggle" class="lpn-guide-railtoggle" aria-expanded="true" aria-controls="lpn_guide_railbody" title="<?=htmlspecialchars($ec_lang['lpn_guide_rail_hide'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_guide_rail_hide'])?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true"><path d="M10 3 5 8l5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></button>
		<span class="lpn-guide-railtitle"><?=$ec_lang['lpn_guide_contents']?></span>
	</div>
	<div id="lpn_guide_railbody" class="lpn-guide-railbody">
		<input type="search" id="lpn_guide_search" autocomplete="off" placeholder="<?=htmlspecialchars($ec_lang['lpn_guide_search'])?>" aria-label="<?=htmlspecialchars($ec_lang['lpn_guide_search'])?>">
		<nav id="lpn_guide_nav" class="lpn-guide-nav" aria-label="<?=htmlspecialchars($ec_lang['lpn_guide_contents'])?>"></nav>
	</div>
</aside>
<div id="lpn_guide_content" class="lpn-guide-content">
<p id="lpn_guide_none" class="lpn-guide-none" hidden><?=$ec_lang['lpn_find_none']?></p>
<?php // **USING THE GUIDE COMES FIRST** (Tom, 2026-10-07: *"Shouldn't 'Using the guide' be first?"*). ?>
<section class="lpn-guide-section" data-guide-section="using">
<h2><?=$ec_lang['lpn_guide_using_heading']?></h2>
<dl>
	<dt><?=$ec_lang['lpn_guide_keys_term']?></dt><dd><?=$ec_lang['lpn_guide_keys_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_use_term']?></dt><dd><?=$ec_lang['lpn_guide_use_def']?></dd>
</dl>
</section>
<section class="lpn-guide-section" data-guide-section="toolbar">
<h2><?=$ec_lang['lpn_help_icons']?></h2>
<dl>
	<dt><?=$ec_lang['lpn_guide_tb_row_term']?></dt><dd><?=$ec_lang['lpn_guide_tb_row_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_tb_dim_term']?></dt><dd><?=$ec_lang['lpn_guide_tb_dim_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_tb_two_term']?></dt><dd><?=$ec_lang['lpn_guide_tb_two_def']?></dd>
</dl>
<p id="lpn_guide_dimnote" class="lpn-guide-prose" hidden><?=$ec_lang['lpn_guide_dimmed']?></p>
<div id="lpn_guide_toolbar" class="lpn-guide-list"></div>
</section>
<section class="lpn-guide-section" data-guide-section="menus">
<h2><?=$ec_lang['lpn_hotkeys_menu_heading']?></h2>
<dl>
	<dt><?=$ec_lang['lpn_hotkeys_menu_term']?></dt><dd><?=$ec_lang['lpn_hotkeys_menu_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_mn_kbd_term']?></dt><dd><?=$ec_lang['lpn_guide_mn_kbd_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_mn_list_term']?></dt><dd><?=$ec_lang['lpn_guide_mn_list_def']?></dd>
</dl>
<div id="lpn_guide_menus" class="lpn-guide-list"></div>
</section>
<section class="lpn-guide-section" data-guide-section="map">
<h2><?=$ec_lang['lpn_hotkeys_map_heading']?></h2>
<dl>
	<dt class="lpn-guide-dup"><?=$ec_lang['lpn_hotkeys_map_term']?></dt><dd><?=str_replace('</tbody></table>', '<tr><td>W</td><td>' . $ec_lang['lpn_hotkeys_zoomwin_def'] . '</td></tr></tbody></table>', preg_replace('~</tr>~', '</tr><tr><td>1</td><td>' . $ec_lang['lpn_tool_add_chain'] . '</td></tr><tr><td>A</td><td>' . rtrim($ec_lang['lpn_tool_area_tip'], '.') . '</td></tr>', $ec_lang['lpn_hotkeys_map_def'], 1))?></dd>
	<dt><?=$ec_lang['lpn_guide_map_undo_term']?></dt><dd><?=$ec_lang['lpn_guide_map_undo_def']?></dd>
	<dt><?=$ec_lang['lpn_tool_delete']?></dt><dd><?=$ec_lang['lpn_guide_map_del_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_map_esc_term']?></dt><dd><?=$ec_lang['lpn_guide_map_esc_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_map_letters_term']?></dt><dd><?=$ec_lang['lpn_guide_map_letters_def']?></dd>
</dl>
</section>
<section class="lpn-guide-section" data-guide-section="snip">
<h2><?=$ec_lang['lpn_hotkeys_snip_heading']?></h2>
<dl>
	<dt class="lpn-guide-dup"><?=$ec_lang['lpn_hotkeys_snip_term']?></dt><dd><?=$ec_lang['lpn_hotkeys_snip_def']?></dd>
</dl>
</section>
<section class="lpn-guide-section" data-guide-section="tables">
<h2><?=$ec_lang['lpn_hotkeys_tables_heading']?></h2>
<dl>
	<dt><?=$ec_lang['lpn_notes_6_term']?></dt><dd><?=$ec_lang['lpn_notes_6_def']?></dd>
	<dt><?=$ec_lang['lpn_notes_7_term']?></dt><dd><?=$ec_lang['lpn_notes_7_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_tbl_tabs_term']?></dt><dd><?=$ec_lang['lpn_guide_tbl_tabs_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_tbl_cell_term']?></dt><dd><?=$ec_lang['lpn_guide_tbl_cell_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_tbl_fill_term']?></dt><dd><?=$ec_lang['lpn_guide_tbl_fill_def']?></dd>
</dl>
</section>
<section class="lpn-guide-section" data-guide-section="boxes">
<h2><?=$ec_lang['lpn_guide_boxes_heading']?></h2>
<p class="lpn-guide-prose"><?=$ec_lang['lpn_guide_boxes_intro']?></p>
<p class="lpn-guide-prose"><?=$ec_lang['lpn_guide_boxes_autohide']?></p>
<dl>
	<dt><?=$ec_lang['lpn_guide_bx_dock_term']?></dt><dd><?=$ec_lang['lpn_guide_bx_dock_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_bx_keep_term']?></dt><dd><?=$ec_lang['lpn_guide_bx_keep_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_bx_phone_term']?></dt><dd><?=$ec_lang['lpn_guide_bx_phone_def']?></dd>
</dl>
<div id="lpn_guide_boxes" class="lpn-guide-list"></div>
</section>
<section class="lpn-guide-section" data-guide-section="about">
<h2><?=$ec_lang['lpn_guide_about_heading']?></h2>
<dl>
	<dt><?=$ec_lang['lpn_notes_1_term']?></dt><dd><?=$ec_lang['lpn_notes_1_def']?></dd>
	<dt><?=$ec_lang['lpn_notes_2_term']?></dt><dd><?=$ec_lang['lpn_notes_2_def']?></dd>
</dl>
</section>
<section class="lpn-guide-section" data-guide-section="notes">
<h2><?=$ec_lang['lpn_help_notes']?></h2>
<dl>
	<dt><?=$ec_lang['lpn_notes_3_term']?></dt><dd><?=$ec_lang['lpn_notes_3_def']?></dd>
	<dt><?=$ec_lang['lpn_notes_5_term']?></dt><dd><?=$ec_lang['lpn_notes_5_def']?></dd>
	<dt><?=$ec_lang['lpn_notes_color_term']?></dt><dd><?=$ec_lang['lpn_notes_color_def']?></dd>
	<dt><?=$ec_lang['lpn_notes_engine_term']?></dt><dd><?=$ec_lang['lpn_notes_engine_def']?></dd>
	<dt><?=$ec_lang['lpn_guide_nt_example_term']?></dt><dd><?=$ec_lang['lpn_guide_nt_example_def']?></dd>
</dl>
</section>
<?php // The Find and replace chapter beyond its opening paragraphs (lpn_guide_text_find_popup):
      // renderGuideBoxes() copies this template into the box's entry. Tom, 2026-10-07: *"The Find
      // and Replace chapter says nothing about our query language (!!!)"*. ?>
<template id="lpn_guide_more_lpn_find_popup"><?=ecGuideDl('find')?></template>
<?php // The Scenarios chapter, after the Scenario manager's own help (lpn_sm_help) in its entry, and the
      // rest of the Scenario comparison chapter (Task 785). Same mechanism as the Find chapter above. ?>
<template id="lpn_guide_more_lpn_sm_box"><?=ecGuideDl('scenarios')?></template>
<?php // The Libraries chapter (Task 785), in the entry for the Libraries box. ?>
<template id="lpn_guide_more_lpn_library_box"><?=ecGuideDl('libraries')?></template>
<?php // The Properties chapter (Task 785), in the entry for the Properties box. ?>
<template id="lpn_guide_more_lpn_popup"><?=ecGuideDl('properties')?></template>
<?php // The Settings chapter (Task 785), in the entry for the Settings box. ?>
<template id="lpn_guide_more_lpn_settings_box"><?=ecGuideDl('settings')?></template>
<?php // The Fire flow analysis chapter (Task 785), in the entry for its box. ?>
<template id="lpn_guide_more_lpn_ff_box"><?=ecGuideDl('fire-flow')?></template>
<?php // The Criticality analysis chapter (Task 785). ?>
<template id="lpn_guide_more_lpn_crit_box"><?=ecGuideDl('criticality')?></template>
<?php // The Demand scaling chapter (Task 785). ?>
<template id="lpn_guide_more_lpn_ds_box"><?=ecGuideDl('demand-scaling')?></template>
<?php // The Pump energy chapter (Task 785). ?>
<template id="lpn_guide_more_lpn_energy_box"><?=ecGuideDl('pump-energy')?></template>
<?php // The Contour plot chapter (Task 785). ?>
<template id="lpn_guide_more_lpn_contour_box"><?=ecGuideDl('contour-plot')?></template>
<?php // The Run report, Status changes, and Full report chapters (Task 785). ?>
<template id="lpn_guide_more_lpn_rptbox"><?=ecGuideDl('run-report')?></template>
<template id="lpn_guide_more_lpn_status_box"><?=ecGuideDl('status-changes')?></template>
<template id="lpn_guide_more_lpn_full_box"><?=ecGuideDl('full-report')?></template>
<?php // The user manual's own entry (Task 785). ?>
<template id="lpn_guide_more_lpn_hotkeys_popup"><?=ecGuideDl('user-manual')?></template>
<?php // The Calibration chapter (Task 785). ?>
<template id="lpn_guide_more_lpn_calib_box"><?=ecGuideDl('calibration')?></template>
<template id="lpn_guide_more_lpn_scncmp_box"><?=ecGuideDl('scenario-comparison')?></template>
</div>
</div>
	</div>
</div>

<script>
EngCalcs.pageConfig = {
	lpn_settings_grp_size: <?=json_encode($ec_lang['lpn_settings_grp_size'])?>,
	lpn_settings_grp_angle: <?=json_encode($ec_lang['lpn_settings_grp_angle'])?>,
	lpn_settings_grp_zoom: <?=json_encode($ec_lang['lpn_settings_grp_zoom'])?>,
	lpn_settings_grp_thematic: <?=json_encode($ec_lang['lpn_settings_grp_thematic'])?>,
	lpn_tool_select: <?=json_encode($ec_lang['lpn_tool_select'])?>,
	lpn_tool_add_junction: <?=json_encode($ec_lang['lpn_tool_add_junction'])?>,
	lpn_tool_add_reservoir: <?=json_encode($ec_lang['lpn_tool_add_reservoir'])?>,
	lpn_tool_add_tank: <?=json_encode($ec_lang['lpn_tool_add_tank'])?>,
	lpn_tool_add_pipe: <?=json_encode($ec_lang['lpn_tool_add_pipe'])?>,
	lpn_tool_add_pump: <?=json_encode($ec_lang['lpn_tool_add_pump'])?>,
	lpn_tool_add_valve: <?=json_encode($ec_lang['lpn_tool_add_valve'])?>,
	lpn_tool_add_virtual: <?=json_encode($ec_lang['lpn_tool_add_virtual'])?>,
	lpn_tool_add_pumpplus: <?=json_encode($ec_lang['lpn_tool_add_pumpplus'])?>,
	lpn_tool_add_pumpplus_tip: <?=json_encode($ec_lang['lpn_tool_add_pumpplus_tip'])?>,
	lpn_mode_add_pumpplus: <?=json_encode($ec_lang['lpn_mode_add_pumpplus'])?>,
	lpn_tool_add_valveplus: <?=json_encode($ec_lang['lpn_tool_add_valveplus'])?>,
	lpn_tool_add_valveplus_tip: <?=json_encode($ec_lang['lpn_tool_add_valveplus_tip'])?>,
	lpn_mode_add_valveplus: <?=json_encode($ec_lang['lpn_mode_add_valveplus'])?>,
	lpn_tool_add_well: <?=json_encode($ec_lang['lpn_tool_add_well'])?>,
	lpn_tool_add_well_tip: <?=json_encode($ec_lang['lpn_tool_add_well_tip'])?>,
	lpn_mode_add_well: <?=json_encode($ec_lang['lpn_mode_add_well'])?>,
	lpn_tool_add_welltank: <?=json_encode($ec_lang['lpn_tool_add_welltank'])?>,
	lpn_tool_add_welltank_tip: <?=json_encode($ec_lang['lpn_tool_add_welltank_tip'])?>,
	lpn_mode_add_welltank: <?=json_encode($ec_lang['lpn_mode_add_welltank'])?>,
	lpn_welltank_tee_prompt: <?=json_encode($ec_lang['lpn_welltank_tee_prompt'])?>,
	lpn_welltank_tank_prompt: <?=json_encode($ec_lang['lpn_welltank_tank_prompt'])?>,
	lpn_welltank_tee_refused: <?=json_encode($ec_lang['lpn_welltank_tee_refused'])?>,
	lpn_welltank_tank_refused: <?=json_encode($ec_lang['lpn_welltank_tank_refused'])?>,
	lpn_tool_add_welltankp: <?=json_encode($ec_lang['lpn_tool_add_welltankp'])?>,
	lpn_tool_add_welltankp_tip: <?=json_encode($ec_lang['lpn_tool_add_welltankp_tip'])?>,
	lpn_mode_add_welltankp: <?=json_encode($ec_lang['lpn_mode_add_welltankp'])?>,
	lpn_welltankp_tank_prompt: <?=json_encode($ec_lang['lpn_welltankp_tank_prompt'])?>,
	lpn_welltankp_tank_refused: <?=json_encode($ec_lang['lpn_welltankp_tank_refused'])?>,
	lpn_field_well_pt_on_tip: <?=json_encode($ec_lang['lpn_field_well_pt_on_tip'])?>,
	lpn_field_well_pt_off_tip: <?=json_encode($ec_lang['lpn_field_well_pt_off_tip'])?>,
	lpn_field_well_pt_empty: <?=json_encode($ec_lang['lpn_field_well_pt_empty'])?>,
	lpn_field_well_pt_empty_tip: <?=json_encode($ec_lang['lpn_field_well_pt_empty_tip'])?>,
	lpn_field_well_pt_volume: <?=json_encode($ec_lang['lpn_field_well_pt_volume'])?>,
	lpn_field_well_pt_volume_tip: <?=json_encode($ec_lang['lpn_field_well_pt_volume_tip'])?>,
	lpn_field_well_pt_on_head: <?=json_encode($ec_lang['lpn_field_well_pt_on_head'])?>,
	lpn_field_well_pt_off_head: <?=json_encode($ec_lang['lpn_field_well_pt_off_head'])?>,
	lpn_field_well_pt_head_tip: <?=json_encode($ec_lang['lpn_field_well_pt_head_tip'])?>,
	lpn_field_well_static: <?=json_encode($ec_lang['lpn_field_well_static'])?>,
	lpn_field_well_static_tip: <?=json_encode($ec_lang['lpn_field_well_static_tip'])?>,
	lpn_well_drawdown_curve: <?=json_encode($ec_lang['lpn_well_drawdown_curve'])?>,
	lpn_well_drawdown_curve_tip: <?=json_encode($ec_lang['lpn_well_drawdown_curve_tip'])?>,
	lpn_well_identity_tip: <?=json_encode($ec_lang['lpn_well_identity_tip'])?>,
	lpn_well_pump_curve_tip: <?=json_encode($ec_lang['lpn_well_pump_curve_tip'])?>,
	lpn_assembly_explode_well_tip: <?=json_encode($ec_lang['lpn_assembly_explode_well_tip'])?>,
	lpn_assembly_explode_welltank_tip: <?=json_encode($ec_lang['lpn_assembly_explode_welltank_tip'])?>,
	lpn_tool_cycle_to: <?=json_encode($ec_lang['lpn_tool_cycle_to'])?>,
	cycleToIsEnglish: <?=json_encode(ecEnglishStrings(array('lpn_tool_cycle_to'))['lpn_tool_cycle_to'] === $ec_lang['lpn_tool_cycle_to'])?>,
	lpn_assembly_up_head: <?=json_encode($ec_lang['lpn_assembly_up_head'])?>,
	lpn_assembly_down_head: <?=json_encode($ec_lang['lpn_assembly_down_head'])?>,
	hw_pressure_up: <?=json_encode($ec_lang['hw_pressure_up'])?>,
	hw_pressure_down: <?=json_encode($ec_lang['hw_pressure_down'])?>,
	lpn_assembly_explode: <?=json_encode($ec_lang['lpn_assembly_explode'])?>,
	lpn_assembly_explode_tip: <?=json_encode($ec_lang['lpn_assembly_explode_tip'])?>,
	lpn_assembly_explode_valve_tip: <?=json_encode($ec_lang['lpn_assembly_explode_valve_tip'])?>,
	lpn_tool_add_virtual_tip: <?=json_encode($ec_lang['lpn_tool_add_virtual_tip'])?>,
	lpn_mode_add_virtual: <?=json_encode($ec_lang['lpn_mode_add_virtual'])?>,
	lpn_field_virtual_tip: <?=json_encode($ec_lang['lpn_field_virtual_tip'])?>,
	lpn_field_virtual_length0: <?=json_encode($ec_lang['lpn_field_virtual_length0'])?>,
	lpn_tool_add_text: <?=json_encode($ec_lang['lpn_tool_add_text'])?>,
	lpn_tool_add_chain: <?=json_encode($ec_lang['lpn_tool_add_chain'])?>,
	<?php // Customers: metered demands lumped at the nearest node (ROADMAP Task 247). ?>
	lpn_tool_add_meter: <?=json_encode($ec_lang['lpn_tool_add_meter'])?>,
	lpn_tool_add_meter_tip: <?=json_encode($ec_lang['lpn_tool_add_meter_tip'])?>,
	lpn_mode_add_meter: <?=json_encode($ec_lang['lpn_mode_add_meter'])?>,
	lpn_pane_tab_customers: <?=json_encode($ec_lang['lpn_pane_tab_customers'])?>,
	lpn_pane_tab_shapes: <?=json_encode($ec_lang['lpn_pane_tab_shapes'])?>,
	lpn_pane_shape_closed: <?=json_encode($ec_lang['lpn_pane_shape_closed'])?>,
	lpn_pane_shape_points: <?=json_encode($ec_lang['lpn_pane_shape_points'])?>,
	lpn_customer_heading: <?=json_encode($ec_lang['lpn_customer_heading'])?>,
	lpn_field_meter_demand: <?=json_encode($ec_lang['lpn_field_meter_demand'])?>,
	lpn_field_meter_count: <?=json_encode($ec_lang['lpn_field_meter_count'])?>,
	lpn_field_meter_total: <?=json_encode($ec_lang['lpn_field_meter_total'])?>,
	lpn_field_meter_total_tip: <?=json_encode($ec_lang['lpn_field_meter_total_tip'])?>,
	lpn_field_meter_pipe: <?=json_encode($ec_lang['lpn_field_meter_pipe'])?>,
	lpn_field_meter_pipe_tip: <?=json_encode($ec_lang['lpn_field_meter_pipe_tip'])?>,
	lpn_field_meter_pipe_suggest: <?=json_encode($ec_lang['lpn_field_meter_pipe_suggest'])?>,
	lpn_field_meter_node: <?=json_encode($ec_lang['lpn_field_meter_node'])?>,
	lpn_field_meter_node_tip: <?=json_encode($ec_lang['lpn_field_meter_node_tip'])?>,
	lpn_meter_pipe_unknown: <?=json_encode($ec_lang['lpn_meter_pipe_unknown'])?>,
	lpn_meter_pattern_unknown: <?=json_encode($ec_lang['lpn_meter_pattern_unknown'])?>,
	lpn_meter_placed: <?=json_encode($ec_lang['lpn_meter_placed'])?>,
	lpn_field_meter_station: <?=json_encode($ec_lang['lpn_field_meter_station'])?>,
	lpn_field_meter_station_tip: <?=json_encode($ec_lang['lpn_field_meter_station_tip'])?>,
	lpn_field_meter_offset: <?=json_encode($ec_lang['lpn_field_meter_offset'])?>,
	lpn_field_meter_offset_tip: <?=json_encode($ec_lang['lpn_field_meter_offset_tip'])?>,
	lpn_field_meter_lumped: <?=json_encode($ec_lang['lpn_field_meter_lumped'])?>,
	lpn_field_meter_lumped_tip: <?=json_encode($ec_lang['lpn_field_meter_lumped_tip'])?>,
	lpn_node_customers: <?=json_encode($ec_lang['lpn_node_customers'])?>,
	lpn_node_customers_tip: <?=json_encode($ec_lang['lpn_node_customers_tip'])?>,
	lpn_node_customers_sum: <?=json_encode($ec_lang['lpn_node_customers_sum'])?>,
	lpn_customer_detached: <?=json_encode($ec_lang['lpn_customer_detached'])?>,
	lpn_customer_fixed_head: <?=json_encode($ec_lang['lpn_customer_fixed_head'])?>,
	lpn_customer_node_inactive: <?=json_encode($ec_lang['lpn_customer_node_inactive'])?>,
	lpn_customer_detached_count: <?=json_encode($ec_lang['lpn_customer_detached_count'])?>,
	lpn_meter_pick_pipe: <?=json_encode($ec_lang['lpn_meter_pick_pipe'])?>,
	lpn_inp_export_flat_customers: <?=json_encode($ec_lang['lpn_inp_export_flat_customers'])?>,
	lpn_inp_export_flat_customers_inactive: <?=json_encode($ec_lang['lpn_inp_export_flat_customers_inactive'])?>,
	lpn_inp_export_flat_inactive_controls: <?=json_encode($ec_lang['lpn_inp_export_flat_inactive_controls'])?>,
	lpn_tool_vertices: <?=json_encode($ec_lang['lpn_tool_vertices'])?>,
	lpn_area_hint_window_start: <?=json_encode($ec_lang['lpn_area_hint_window_start'])?>,
	lpn_area_hint_window_go: <?=json_encode($ec_lang['lpn_area_hint_window_go'])?>,
	lpn_area_hint_lasso_start: <?=json_encode($ec_lang['lpn_area_hint_lasso_start'])?>,
	lpn_area_hint_lasso_go: <?=json_encode($ec_lang['lpn_area_hint_lasso_go'])?>,
	lpn_area_hint_polygon_start: <?=json_encode($ec_lang['lpn_area_hint_polygon_start'])?>,
	lpn_area_hint_polygon_go: <?=json_encode($ec_lang['lpn_area_hint_polygon_go'])?>,
	lpn_area_hint_shift: <?=json_encode($ec_lang['lpn_area_hint_shift'])?>,
	lpn_area_hint_show: <?=json_encode($ec_lang['lpn_area_hint_show'])?>,
	lpn_popup_boxtitle: <?=json_encode($ec_lang['lpn_popup_boxtitle'])?>,
	lpn_popup_boxtitle_of: <?=json_encode($ec_lang['lpn_popup_boxtitle_of'])?>,
	lpn_popup_pressure_tank: <?=json_encode($ec_lang['lpn_popup_pressure_tank'])?>,
	lpn_area_hint_touch_start: <?=json_encode($ec_lang['lpn_area_hint_touch_start'])?>,
	lpn_area_hint_touch_go: <?=json_encode($ec_lang['lpn_area_hint_touch_go'])?>,
	lpn_multi_title: <?=json_encode($ec_lang['lpn_multi_title'])?>,
	lpn_multi_varies: <?=json_encode($ec_lang['lpn_multi_varies'])?>,
	lpn_multi_applied: <?=json_encode($ec_lang['lpn_multi_applied'])?>,
	lpn_multi_no_fields: <?=json_encode($ec_lang['lpn_multi_no_fields'])?>,
	lpn_pane_pasted: <?=json_encode($ec_lang['lpn_pane_pasted'])?>,
	lpn_pane_pasted_by_id: <?=json_encode($ec_lang['lpn_pane_pasted_by_id'])?>,
	lpn_pane_pasted_by_id_skipped: <?=json_encode($ec_lang['lpn_pane_pasted_by_id_skipped'])?>,
	lpn_pane_paste_mix: <?=json_encode($ec_lang['lpn_pane_paste_mix'])?>,
	lpn_pane_paste_here: <?=json_encode($ec_lang['lpn_pane_paste_here'])?>,
	lpn_pane_paste_cols_past: <?=json_encode($ec_lang['lpn_pane_paste_cols_past'])?>,
	lpn_pane_paste_rows_past: <?=json_encode($ec_lang['lpn_pane_paste_rows_past'])?>,
	lpn_pane_paste_ids_differ: <?=json_encode($ec_lang['lpn_pane_paste_ids_differ'])?>,
	lpn_pane_paste_refused: <?=json_encode($ec_lang['lpn_pane_paste_refused'])?>,
	lpn_pane_paste_more: <?=json_encode($ec_lang['lpn_pane_paste_more'])?>,
	lpn_pane_paste_no_id: <?=json_encode($ec_lang['lpn_pane_paste_no_id'])?>,
	lpn_pane_paste_bad_id: <?=json_encode($ec_lang['lpn_pane_paste_bad_id'])?>,
	lpn_pane_paste_id_taken: <?=json_encode($ec_lang['lpn_pane_paste_id_taken'])?>,
	lpn_pane_paste_id_twice: <?=json_encode($ec_lang['lpn_pane_paste_id_twice'])?>,
	lpn_pane_paste_no_position: <?=json_encode($ec_lang['lpn_pane_paste_no_position'])?>,
	lpn_pane_paste_no_ends: <?=json_encode($ec_lang['lpn_pane_paste_no_ends'])?>,
	lpn_pane_paste_no_node: <?=json_encode($ec_lang['lpn_pane_paste_no_node'])?>,
	lpn_pane_paste_same_ends: <?=json_encode($ec_lang['lpn_pane_paste_same_ends'])?>,
	lpn_pane_paste_bad_cell: <?=json_encode($ec_lang['lpn_pane_paste_bad_cell'])?>,
	lpn_pane_paste_text_no_position: <?=json_encode($ec_lang['lpn_pane_paste_text_no_position'])?>,
	lpn_pane_paste_text_no_words: <?=json_encode($ec_lang['lpn_pane_paste_text_no_words'])?>,
	lpn_pane_paste_no_anchor: <?=json_encode($ec_lang['lpn_pane_paste_no_anchor'])?>,
	lpn_pane_paste_customer_no_position: <?=json_encode($ec_lang['lpn_pane_paste_customer_no_position'])?>,
	lpn_pane_paste_shape_no_points: <?=json_encode($ec_lang['lpn_pane_paste_shape_no_points'])?>,
	lpn_pane_paste_shape_bad_points: <?=json_encode($ec_lang['lpn_pane_paste_shape_bad_points'])?>,
	lpn_pane_paste_shape_closed_few: <?=json_encode($ec_lang['lpn_pane_paste_shape_closed_few'])?>,
	lpn_pane_paste_no_customer_ref: <?=json_encode($ec_lang['lpn_pane_paste_no_customer_ref'])?>,
	lpn_pane_paste_no_pipe: <?=json_encode($ec_lang['lpn_pane_paste_no_pipe'])?>,
	lpn_pane_paste_no_customer_node: <?=json_encode($ec_lang['lpn_pane_paste_no_customer_node'])?>,
	lpn_pane_paste_customer_node_no_pipe: <?=json_encode($ec_lang['lpn_pane_paste_customer_node_no_pipe'])?>,
	lpn_pane_filled: <?=json_encode($ec_lang['lpn_pane_filled'])?>,
	lpn_pane_filldown: <?=json_encode($ec_lang['lpn_pane_filldown'])?>,
	lpn_pane_delete_element: <?=json_encode($ec_lang['lpn_pane_delete_element'])?>,
	lpn_pane_delete_elements: <?=json_encode($ec_lang['lpn_pane_delete_elements'])?>,
	lpn_pane_fill_none: <?=json_encode($ec_lang['lpn_pane_fill_none'])?>,
	lpn_pane_ctrlenter_filled: <?=json_encode($ec_lang['lpn_pane_ctrlenter_filled'])?>,
	lpn_pane_hide_col: <?=json_encode($ec_lang['lpn_pane_hide_col'])?>,
	lpn_pane_hide_cols: <?=json_encode($ec_lang['lpn_pane_hide_cols'])?>,
	lpn_pane_show_all_cols: <?=json_encode($ec_lang['lpn_pane_show_all_cols'])?>,
	lpn_pane_sort_asc: <?=json_encode($ec_lang['lpn_pane_sort_asc'])?>,
	lpn_pane_sort_desc: <?=json_encode($ec_lang['lpn_pane_sort_desc'])?>,
	lpn_pane_manage_cols: <?=json_encode($ec_lang['lpn_pane_manage_cols'])?>,
	lpn_pane_manage_cols_title: <?=json_encode($ec_lang['lpn_pane_manage_cols_title'])?>,
	lpn_pane_manage_cols_show: <?=json_encode($ec_lang['lpn_pane_manage_cols_show'])?>,
	lpn_pane_manage_cols_up: <?=json_encode($ec_lang['lpn_pane_manage_cols_up'])?>,
	lpn_pane_manage_cols_down: <?=json_encode($ec_lang['lpn_pane_manage_cols_down'])?>,
	lpn_pane_manage_cols_top: <?=json_encode($ec_lang['lpn_pane_manage_cols_top'])?>,
	lpn_pane_manage_cols_bottom: <?=json_encode($ec_lang['lpn_pane_manage_cols_bottom'])?>,
	lpn_pane_colmenu_tip: <?=json_encode($ec_lang['lpn_pane_colmenu_tip'])?>,
	lpn_tool_area_window: <?=json_encode($ec_lang['lpn_tool_area_window'])?>,
	lpn_tool_area_lasso: <?=json_encode($ec_lang['lpn_tool_area_lasso'])?>,
	lpn_tool_area_polygon: <?=json_encode($ec_lang['lpn_tool_area_polygon'])?>,
	lpn_tool_area_tip: <?=json_encode($ec_lang['lpn_tool_area_tip'])?>,
	lpn_area_selected: <?=json_encode($ec_lang['lpn_area_selected'])?>,
	lpn_area_none: <?=json_encode($ec_lang['lpn_area_none'])?>,
	lpn_tool_vertices_tip: <?=json_encode($ec_lang['lpn_tool_vertices_tip'])?>,
	lpn_tool_delete: <?=json_encode($ec_lang['lpn_tool_delete'])?>,
	lpn_tool_zoom_extent: <?=json_encode($ec_lang['lpn_tool_zoom_extent'])?>,
	lpn_tool_zoom_selection: <?=json_encode($ec_lang['lpn_tool_zoom_selection'])?>,
	lpn_tool_zoom_window: <?=json_encode($ec_lang['lpn_tool_zoom_window'])?>,
	lpn_zoom_in: <?=json_encode($ec_lang['lpn_zoom_in'])?>,
	lpn_zoom_out: <?=json_encode($ec_lang['lpn_zoom_out'])?>,
	lpn_tool_undo: <?=json_encode($ec_lang['lpn_tool_undo'])?>,
	lpn_confirm_example: <?=json_encode($ec_lang['lpn_confirm_example'])?>,
	lpn_empty_hint: <?=json_encode($ec_lang['lpn_empty_hint'])?>,
	lpn_offscreen_intact: <?=json_encode($ec_lang['lpn_offscreen_intact'])?>,
	lpn_examples_welcome: <?=json_encode($ec_lang['lpn_examples_welcome'])?>,
	lpn_examples_heading: <?=json_encode($ec_lang['lpn_examples_heading'])?>,
	lpn_examples_sub: <?=json_encode($ec_lang['lpn_examples_sub'])?>,
	lpn_examples_open: <?=json_encode($ec_lang['lpn_examples_open'])?>,
	lpn_examples_menu: <?=json_encode($ec_lang['lpn_examples_menu'])?>,
	lpn_examples_blank: <?=json_encode($ec_lang['lpn_examples_blank'])?>,
	lpn_examples_size: <?=json_encode($ec_lang['lpn_examples_size'])?>,
	lpn_examples_failed: <?=json_encode($ec_lang['lpn_examples_failed'])?>,
	lpn_examples_loading: <?=json_encode($ec_lang['lpn_examples_loading'])?>,
	lpn_status_example_opened: <?=json_encode($ec_lang['lpn_status_example_opened'])?>,
	lpn_map_unmeasurable: <?=json_encode($ec_lang['lpn_map_unmeasurable'])?>,
	lpn_wrong_thanks: <?=json_encode($ec_lang['lpn_wrong_thanks'])?>,
	lpn_fb_intro: <?=json_encode($ec_lang['lpn_fb_intro'])?>,
	lpn_fb_pick_numbers: <?=json_encode($ec_lang['lpn_fb_pick_numbers'])?>,
	lpn_fb_pick_broken: <?=json_encode($ec_lang['lpn_fb_pick_broken'])?>,
	lpn_fb_pick_wording: <?=json_encode($ec_lang['lpn_fb_pick_wording'])?>,
	lpn_fb_pick_confusing: <?=json_encode($ec_lang['lpn_fb_pick_confusing'])?>,
	lpn_fb_comment: <?=json_encode($ec_lang['lpn_fb_comment'])?>,
	lpn_fb_email: <?=json_encode($ec_lang['lpn_fb_email'])?>,
	lpn_fb_sends: <?=json_encode($ec_lang['lpn_fb_sends'])?>,
	lpn_fb_send: <?=json_encode($ec_lang['lpn_fb_send'])?>,
	lpn_fb_sending: <?=json_encode($ec_lang['lpn_fb_sending'])?>,
	lpn_fb_failed: <?=json_encode($ec_lang['lpn_fb_failed'])?>,
	lpn_fb_bad_email: <?=json_encode($ec_lang['lpn_fb_bad_email'])?>,
	lpn_fb_busy: <?=json_encode($ec_lang['lpn_fb_busy'])?>,
	lpn_field_text_anchor: <?=json_encode($ec_lang['lpn_field_text_anchor'])?>,
	lpn_field_text_align: <?=json_encode($ec_lang['lpn_field_text_align'])?>,
	lpn_field_text_align_left: <?=json_encode($ec_lang['lpn_field_text_align_left'])?>,
	lpn_field_text_align_center: <?=json_encode($ec_lang['lpn_field_text_align_center'])?>,
	lpn_field_text_align_right: <?=json_encode($ec_lang['lpn_field_text_align_right'])?>,
	lpn_field_text_valign: <?=json_encode($ec_lang['lpn_field_text_valign'])?>,
	lpn_field_text_valign_top: <?=json_encode($ec_lang['lpn_field_text_valign_top'])?>,
	lpn_field_text_valign_bottom: <?=json_encode($ec_lang['lpn_field_text_valign_bottom'])?>,
	lpn_field_text_valign_middle: <?=json_encode($ec_lang['lpn_field_text_valign_middle'])?>,
	lpn_field_lon: <?=json_encode($ec_lang['lpn_field_lon'])?>,
	lpn_field_lat: <?=json_encode($ec_lang['lpn_field_lat'])?>,
	lpn_field_northing: <?=json_encode($ec_lang['lpn_field_northing'])?>,
	lpn_field_northing_abbr: <?=json_encode($ec_lang['lpn_field_northing_abbr'])?>,
	lpn_field_lat_abbr: <?=json_encode($ec_lang['lpn_field_lat_abbr'])?>,
	lpn_field_lon_abbr: <?=json_encode($ec_lang['lpn_field_lon_abbr'])?>,
	lpn_field_easting_abbr: <?=json_encode($ec_lang['lpn_field_easting_abbr'])?>,
	lpn_field_easting: <?=json_encode($ec_lang['lpn_field_easting'])?>,
	lpn_field_coord_tip: <?=json_encode($ec_lang['lpn_field_coord_tip'])?>,
	lpn_coord_off_world: <?=json_encode($ec_lang['lpn_coord_off_world'])?>,
	lpn_crs_none: <?=json_encode($ec_lang['lpn_crs_none'])?>,
	lpn_crs_unnamed: <?=json_encode($ec_lang['lpn_crs_unnamed'])?>,
	lpn_crs_noview: <?=json_encode($ec_lang['lpn_crs_noview'])?>,
	lpn_crs_count: <?=json_encode($ec_lang['lpn_crs_count'])?>,
	lpn_crs_count_network: <?=json_encode($ec_lang['lpn_crs_count_network'])?>,
	lpn_crs_unplaceable_mark: <?=json_encode($ec_lang['lpn_crs_unplaceable_mark'])?>,
	lpn_crs_suggested_mark: <?=json_encode($ec_lang['lpn_crs_suggested_mark'])?>,
	lpn_crs_unplaceable: <?=json_encode($ec_lang['lpn_crs_unplaceable'])?>,
	lpn_valve_type_pbv: <?=json_encode($ec_lang['lpn_valve_type_pbv'])?>,
	lpn_valve_type_gpv: <?=json_encode($ec_lang['lpn_valve_type_gpv'])?>,
	lpn_field_valve_setting_drop: <?=json_encode($ec_lang['lpn_field_valve_setting_drop'])?>,
	lpn_field_valve_setting_drop_tip: <?=json_encode($ec_lang['lpn_field_valve_setting_drop_tip'])?>,
	lpn_inp_drop_gpv_curve: <?=json_encode($ec_lang['lpn_inp_drop_gpv_curve'])?>,
	lpn_gpv_curve_source: <?=json_encode($ec_lang['lpn_gpv_curve_source'])?>,
	lpn_gpv_curve_source_tip: <?=json_encode($ec_lang['lpn_gpv_curve_source_tip'])?>,
	lpn_units_convert_q: <?=json_encode($ec_lang['lpn_units_convert_q'])?>,
	lpn_convas_ok: <?=json_encode($ec_lang['lpn_convas_ok'])?>,
	lpn_units_keep: <?=json_encode($ec_lang['lpn_units_keep'])?>,
	lpn_units_convert_note: <?=json_encode($ec_lang['lpn_units_convert_note'])?>,
	lpn_units_convert_drawn: <?=json_encode($ec_lang['lpn_units_convert_drawn'])?>,
	lpn_units_length_stayed: <?=json_encode($ec_lang['lpn_units_length_stayed'])?>,
	lpn_units_scn_settings: <?=json_encode($ec_lang['lpn_units_scn_settings'])?>,
	lpn_field_pump_power: <?=json_encode($ec_lang['lpn_field_pump_power'])?>,
	lpn_status_reinterpreted: <?=json_encode($ec_lang['lpn_status_reinterpreted'])?>,
	lpn_status_converted: <?=json_encode($ec_lang['lpn_status_converted'])?>,
	lpn_units_zero_warn: <?=json_encode($ec_lang['lpn_units_zero_warn'])?>,
	lpn_file_export_menu: <?=json_encode($ec_lang['lpn_file_export_menu'])?>,
	lpn_file_export_item_inp: <?=json_encode($ec_lang['lpn_file_export_item_inp'])?>,
	lpn_file_export_item_geojson: <?=json_encode($ec_lang['lpn_file_export_item_geojson'])?>,
	lpn_file_export_item_ods: <?=json_encode($ec_lang['lpn_file_export_item_ods'])?>,
	lpn_file_export_item_xlsx: <?=json_encode($ec_lang['lpn_file_export_item_xlsx'])?>,
	lpn_file_export_item_csv: <?=json_encode($ec_lang['lpn_file_export_item_csv'])?>,
	lpn_file_export_tables_tip: <?=json_encode($ec_lang['lpn_file_export_tables_tip'])?>,
	lpn_file_export_csv_tip: <?=json_encode($ec_lang['lpn_file_export_csv_tip'])?>,
	lpn_file_export_item_workspace: <?=json_encode($ec_lang['lpn_file_export_item_workspace'])?>,
	lpn_file_export_workspace_tip: <?=json_encode($ec_lang['lpn_file_export_workspace_tip'])?>,
	lpn_file_import_workspace: <?=json_encode($ec_lang['lpn_file_import_workspace'])?>,
	lpn_file_import_workspace_tip: <?=json_encode($ec_lang['lpn_file_import_workspace_tip'])?>,
	lpn_file_import_msx: <?=json_encode($ec_lang['lpn_file_import_msx'])?>,
	lpn_file_export_item_msx: <?=json_encode($ec_lang['lpn_file_export_item_msx'])?>,
	lpn_file_import_msx_tip: <?=json_encode($ec_lang['lpn_file_import_msx_tip'])?>,
	lpn_file_export_msx_tip: <?=json_encode($ec_lang['lpn_file_export_msx_tip'])?>,
	lpn_msx_report_heading: <?=json_encode($ec_lang['lpn_msx_report_heading'])?>,
	lpn_msx_report_kept: <?=json_encode($ec_lang['lpn_msx_report_kept'])?>,
	lpn_msx_report_species: <?=json_encode($ec_lang['lpn_msx_report_species'])?>,
	lpn_msx_report_no_species: <?=json_encode($ec_lang['lpn_msx_report_no_species'])?>,
	lpn_msx_too_big: <?=json_encode($ec_lang['lpn_msx_too_big'])?>,
	lpn_msx_report_missing: <?=json_encode($ec_lang['lpn_msx_report_missing'])?>,
	lpn_msx_not_msx: <?=json_encode($ec_lang['lpn_msx_not_msx'])?>,
	lpn_msx_attached_heading: <?=json_encode($ec_lang['lpn_msx_attached_heading'])?>,
	lpn_msx_removed: <?=json_encode($ec_lang['lpn_msx_removed'])?>,
	lpn_quality_msx: <?=json_encode($ec_lang['lpn_quality_msx'])?>,
	lpn_quality_msx_species: <?=json_encode($ec_lang['lpn_quality_msx_species'])?>,
	lpn_quality_msx_species_tip: <?=json_encode($ec_lang['lpn_quality_msx_species_tip'])?>,
	lpn_quality_msx_none: <?=json_encode($ec_lang['lpn_quality_msx_none'])?>,
	lpn_result_msx_tip: <?=json_encode($ec_lang['lpn_result_msx_tip'])?>,
	lpn_workspace_exported: <?=json_encode($ec_lang['lpn_workspace_exported'])?>,
	lpn_workspace_imported: <?=json_encode($ec_lang['lpn_workspace_imported'])?>,
	lpn_workspace_ignored: <?=json_encode($ec_lang['lpn_workspace_ignored'])?>,
	lpn_workspace_refused_unreadable: <?=json_encode($ec_lang['lpn_workspace_refused_unreadable'])?>,
	lpn_workspace_refused_format: <?=json_encode($ec_lang['lpn_workspace_refused_format'])?>,
	lpn_workspace_refused_newer: <?=json_encode($ec_lang['lpn_workspace_refused_newer'])?>,
	lpn_workspace_confirm: <?=json_encode($ec_lang['lpn_workspace_confirm'])?>,
	lpn_workspace_refused_storage: <?=json_encode($ec_lang['lpn_workspace_refused_storage'])?>,
	lpn_file_export_inp_tip: <?=json_encode($ec_lang['lpn_file_export_inp_tip'])?>,
	lpn_status_inp_exported: <?=json_encode($ec_lang['lpn_status_inp_exported'])?>,
	lpn_status_inp_exported_picture: <?=json_encode($ec_lang['lpn_status_inp_exported_picture'])?>,
	lpn_status_inp_exported_no_picture: <?=json_encode($ec_lang['lpn_status_inp_exported_no_picture'])?>,
	lpn_inp_export_differences: <?=json_encode($ec_lang['lpn_inp_export_differences'])?>,
	lpn_inp_export_difference_one: <?=json_encode($ec_lang['lpn_inp_export_difference_one'])?>,
	lpn_inp_export_refused: <?=json_encode($ec_lang['lpn_inp_export_refused'])?>,
	lpn_file_export_item_dxf: <?=json_encode($ec_lang['lpn_file_export_item_dxf'])?>,
	lpn_file_export_dxf_tip: <?=json_encode($ec_lang['lpn_file_export_dxf_tip'])?>,
	lpn_file_export_item_wtg: <?=json_encode($ec_lang['lpn_file_export_item_wtg'])?>,
	lpn_file_export_wtg_tip: <?=json_encode($ec_lang['lpn_file_export_wtg_tip'])?>,
	lpn_wtg_export_lost_lead: <?=json_encode($ec_lang['lpn_wtg_export_lost_lead'])?>,
	lpn_wtg_export_lost_quality: <?=json_encode($ec_lang['lpn_wtg_export_lost_quality'])?>,
	lpn_wtg_export_lost_energy_price: <?=json_encode($ec_lang['lpn_wtg_export_lost_energy_price'])?>,
	lpn_wtg_export_lost_rules: <?=json_encode($ec_lang['lpn_wtg_export_lost_rules'])?>,
	lpn_wtg_export_lost_controls_pressure: <?=json_encode($ec_lang['lpn_wtg_export_lost_controls_pressure'])?>,
	lpn_wtg_export_lost_tank_mixing: <?=json_encode($ec_lang['lpn_wtg_export_lost_tank_mixing'])?>,
	lpn_wtg_export_lost_positions: <?=json_encode($ec_lang['lpn_wtg_export_lost_positions'])?>,
	lpn_wtg_export_lost_demand_multiplier: <?=json_encode($ec_lang['lpn_wtg_export_lost_demand_multiplier'])?>,
	lpn_wtg_export_lost_demand_model: <?=json_encode($ec_lang['lpn_wtg_export_lost_demand_model'])?>,
	lpn_wtg_export_lost_texts: <?=json_encode($ec_lang['lpn_wtg_export_lost_texts'])?>,
	lpn_wtg_export_lost_backdrop: <?=json_encode($ec_lang['lpn_wtg_export_lost_backdrop'])?>,
	lpn_wtg_export_lost_scenario: <?=json_encode($ec_lang['lpn_wtg_export_lost_scenario'])?>,
	lpn_wtg_export_scn_root: <?=json_encode($ec_lang['lpn_wtg_export_scn_root'])?>,
	lpn_wtg_export_scn_nested: <?=json_encode($ec_lang['lpn_wtg_export_scn_nested'])?>,
	lpn_wtg_export_scn_switching: <?=json_encode($ec_lang['lpn_wtg_export_scn_switching'])?>,
	lpn_wtg_export_scn_what_assets: <?=json_encode($ec_lang['lpn_wtg_export_scn_what_assets'])?>,
	lpn_wtg_export_scn_what_demand_rows: <?=json_encode($ec_lang['lpn_wtg_export_scn_what_demand_rows'])?>,
	lpn_wtg_export_scn_what_pv_elev: <?=json_encode($ec_lang['lpn_wtg_export_scn_what_pv_elev'])?>,
	lpn_wtg_export_scn_what_file: <?=json_encode($ec_lang['lpn_wtg_export_scn_what_file'])?>,
	lpn_wtg_export_scn_what_other: <?=json_encode($ec_lang['lpn_wtg_export_scn_what_other'])?>,
	lpn_wtg_export_scn_unreadable: <?=json_encode($ec_lang['lpn_wtg_export_scn_unreadable'])?>,
	lpn_wtg_export_scn_name: <?=json_encode($ec_lang['lpn_wtg_export_scn_name'])?>,
	lpn_wtg_export_scn_layout: <?=json_encode($ec_lang['lpn_wtg_export_scn_layout'])?>,
	lpn_wtg_export_scn_unsupported: <?=json_encode($ec_lang['lpn_wtg_export_scn_unsupported'])?>,
	lpn_wtg_export_holds_children: <?=json_encode($ec_lang['lpn_wtg_export_holds_children'])?>,
	lpn_wtg_export_scn_rule: <?=json_encode($ec_lang['lpn_wtg_export_scn_rule'])?>,
	lpn_wtg_export_scn_autolength: <?=json_encode($ec_lang['lpn_wtg_export_scn_autolength'])?>,
	lpn_wtg_export_scn_what_auto_length: <?=json_encode($ec_lang['lpn_wtg_export_scn_what_auto_length'])?>,
	lpn_wtg_export_t_layout: <?=json_encode($ec_lang['lpn_wtg_export_t_layout'])?>,
	lpn_wtg_export_t_gpv_curve: <?=json_encode($ec_lang['lpn_wtg_export_t_gpv_curve'])?>,
	lpn_wtg_export_t_vol_range: <?=json_encode($ec_lang['lpn_wtg_export_t_vol_range'])?>,
	lpn_wtg_export_t_head_pattern: <?=json_encode($ec_lang['lpn_wtg_export_t_head_pattern'])?>,
	lpn_wtg_export_t_vol_missing: <?=json_encode($ec_lang['lpn_wtg_export_t_vol_missing'])?>,
	lpn_wtg_export_t_asset_kind: <?=json_encode($ec_lang['lpn_wtg_export_t_asset_kind'])?>,
	lpn_wtg_export_t_offline: <?=json_encode($ec_lang['lpn_wtg_export_t_offline'])?>,
	lpn_wtg_export_t_integrity: <?=json_encode($ec_lang['lpn_wtg_export_t_integrity'])?>,
	lpn_wtg_export_no_empty: <?=json_encode($ec_lang['lpn_wtg_export_no_empty'])?>,
	lpn_wtg_export_no_units: <?=json_encode($ec_lang['lpn_wtg_export_no_units'])?>,
	lpn_wtg_export_no_headloss: <?=json_encode($ec_lang['lpn_wtg_export_no_headloss'])?>,
	lpn_wtg_export_no_pump_curve: <?=json_encode($ec_lang['lpn_wtg_export_no_pump_curve'])?>,
	lpn_wtg_export_refused: <?=json_encode($ec_lang['lpn_wtg_export_refused'])?>,
	lpn_wtg_export_working: <?=json_encode($ec_lang['lpn_wtg_export_working'])?>,
	lpn_wtg_export_failed: <?=json_encode($ec_lang['lpn_wtg_export_failed'])?>,
	lpn_wtg_export_exported: <?=json_encode($ec_lang['lpn_wtg_export_exported'])?>,
	lpn_wtg_export_extract: <?=json_encode($ec_lang['lpn_wtg_export_extract'])?>,
	lpn_wtg_export_left_out: <?=json_encode($ec_lang['lpn_wtg_export_left_out'])?>,
	lpn_dxf_export_refused: <?=json_encode($ec_lang['lpn_dxf_export_refused'])?>,
	lpn_dxf_note_grid: <?=json_encode($ec_lang['lpn_dxf_note_grid'])?>,
	lpn_dxf_note_crs: <?=json_encode($ec_lang['lpn_dxf_note_crs'])?>,
	lpn_dxf_note_geo: <?=json_encode($ec_lang['lpn_dxf_note_geo'])?>,
	lpn_dxf_note_shortened: <?=json_encode($ec_lang['lpn_dxf_note_shortened'])?>,
	lpn_dxf_export_no_utm: <?=json_encode($ec_lang['lpn_dxf_export_no_utm'])?>,
	lpn_dxf_export_failed: <?=json_encode($ec_lang['lpn_dxf_export_failed'])?>,
	lpn_dxf_exported_geo: <?=json_encode($ec_lang['lpn_dxf_exported_geo'])?>,
	lpn_dxf_note_blocks: <?=json_encode($ec_lang['lpn_dxf_note_blocks'])?>,
	lpn_dxf_note_headloss: <?=json_encode($ec_lang['lpn_dxf_note_headloss'])?>,
	lpn_dxf_note_demand_multiplier: <?=json_encode($ec_lang['lpn_dxf_note_demand_multiplier'])?>,
	lpn_dxf_sections_header: <?=json_encode($ec_lang['lpn_dxf_sections_header'])?>,
	lpn_dxf_curve_points: <?=json_encode($ec_lang['lpn_dxf_curve_points'])?>,
	lpn_dxf_note_categories: <?=json_encode($ec_lang['lpn_dxf_note_categories'])?>,
	lpn_file_export_geojson_tip: <?=json_encode($ec_lang['lpn_file_export_geojson_tip'])?>,
	lpn_geojson_refused_local: <?=json_encode($ec_lang['lpn_geojson_refused_local'])?>,
	lpn_geojson_refused_range: <?=json_encode($ec_lang['lpn_geojson_refused_range'])?>,
	lpn_geojson_refused_crs: <?=json_encode($ec_lang['lpn_geojson_refused_crs'])?>,
	lpn_geojson_refused_empty: <?=json_encode($ec_lang['lpn_geojson_refused_empty'])?>,
	lpn_geojson_results_in: <?=json_encode($ec_lang['lpn_geojson_results_in'])?>,
	lpn_geojson_results_out: <?=json_encode($ec_lang['lpn_geojson_results_out'])?>,
	lpn_export_leaves_alternatives: <?=json_encode($ec_lang['lpn_export_leaves_alternatives'])?>,
	lpn_export_confirm_title: <?=json_encode($ec_lang['lpn_export_confirm_title'])?>,
	lpn_noscn_lead: <?=json_encode($ec_lang['lpn_noscn_lead'])?>,
	lpn_noscn_fmt_inp: <?=json_encode($ec_lang['lpn_noscn_fmt_inp'])?>,
	lpn_noscn_fmt_geojson: <?=json_encode($ec_lang['lpn_noscn_fmt_geojson'])?>,
	lpn_noscn_fmt_dxf: <?=json_encode($ec_lang['lpn_noscn_fmt_dxf'])?>,
	lpn_export_goes_scenario: <?=json_encode($ec_lang['lpn_export_goes_scenario'])?>,
	lpn_export_goes_base: <?=json_encode($ec_lang['lpn_export_goes_base'])?>,
	lpn_export_receipt_heading: <?=json_encode($ec_lang['lpn_export_receipt_heading'])?>,
	lpn_export_receipt_note: <?=json_encode($ec_lang['lpn_export_receipt_note'])?>,
	lpn_dxf_exported_geo_tail: <?=json_encode($ec_lang['lpn_dxf_exported_geo_tail'])?>,
	lpn_export_holds_scenario: <?=json_encode($ec_lang['lpn_export_holds_scenario'])?>,
	lpn_export_holds_base: <?=json_encode($ec_lang['lpn_export_holds_base'])?>,
	lpn_geojson_results_other: <?=json_encode($ec_lang['lpn_geojson_results_other'])?>,
	lpn_survey_added_scenario: <?=json_encode($ec_lang['lpn_survey_added_scenario'])?>,
	lpn_pane_pasted_scenario: <?=json_encode($ec_lang['lpn_pane_pasted_scenario'])?>,
	lpn_pane_pasted_overrides: <?=json_encode($ec_lang['lpn_pane_pasted_overrides'])?>,
	lpn_run_of_scenario: <?=json_encode($ec_lang['lpn_run_of_scenario'])?>,
	lpn_calib_scenario: <?=json_encode($ec_lang['lpn_calib_scenario'])?>,
	lpn_find_menu: <?=json_encode($ec_lang['lpn_find_menu'])?>,
	lpn_copy_props_menu: <?=json_encode($ec_lang['lpn_copy_props_menu'])?>,
	lpn_copy_props_done: <?=json_encode($ec_lang['lpn_copy_props_done'])?>,
	lpn_copy_props_no_overrides: <?=json_encode($ec_lang['lpn_copy_props_no_overrides'])?>,
	lpn_copy_props_done_ov: <?=json_encode($ec_lang['lpn_copy_props_done_ov'])?>,
	lpn_paste_alt_created: <?=json_encode($ec_lang['lpn_paste_alt_created'])?>,
	lpn_paste_props_menu: <?=json_encode($ec_lang['lpn_paste_props_menu'])?>,
	lpn_paste_props_off_none: <?=json_encode($ec_lang['lpn_paste_props_off_none'])?>,
	lpn_paste_props_off_select: <?=json_encode($ec_lang['lpn_paste_props_off_select'])?>,
	lpn_paste_props_off_kind: <?=json_encode($ec_lang['lpn_paste_props_off_kind'])?>,
	lpn_tsb_menu: <?=json_encode($ec_lang['lpn_tsb_menu'])?>,
	lpn_ctx_edit_text: <?=json_encode($ec_lang['lpn_ctx_edit_text'])?>,
	lpn_pick_chooser_label: <?=json_encode($ec_lang['lpn_pick_chooser_label'])?>,
	lpn_ctx_reset_position: <?=json_encode($ec_lang['lpn_ctx_reset_position'])?>,
	lpn_ctx_reset_position_off_tip: <?=json_encode($ec_lang['lpn_ctx_reset_position_off_tip'])?>,
	lpn_tsb_off_tip: <?=json_encode($ec_lang['lpn_tsb_off_tip'])?>,
	lpn_tsb_close: <?=json_encode($ec_lang['lpn_tsb_close'])?>,
	lpn_tsb_resize: <?=json_encode($ec_lang['lpn_tsb_resize'])?>,
	lpn_tsb_max: <?=json_encode($ec_lang['lpn_tsb_max'])?>,
	lpn_tsb_quantity: <?=json_encode($ec_lang['lpn_tsb_quantity'])?>,
	lpn_paste_done_one: <?=json_encode($ec_lang['lpn_paste_done_one'])?>,
	lpn_paste_done_many: <?=json_encode($ec_lang['lpn_paste_done_many'])?>,
	lpn_paste_skip_breakdown: <?=json_encode($ec_lang['lpn_paste_skip_breakdown'])?>,
	lpn_paste_skip_valve: <?=json_encode($ec_lang['lpn_paste_skip_valve'])?>,
	lpn_paste_skip_pattern: <?=json_encode($ec_lang['lpn_paste_skip_pattern'])?>,
	lpn_pane_paste_units_asis: <?=json_encode($ec_lang['lpn_pane_paste_units_asis'])?>,
	lpn_find_scope: <?=json_encode($ec_lang['lpn_find_scope'])?>,
	lpn_find_scope_all: <?=json_encode($ec_lang['lpn_find_scope_all'])?>,
	lpn_find_scope_source: <?=json_encode($ec_lang['lpn_find_scope_source'])?>,
	lpn_find_source_no_chemical: <?=json_encode($ec_lang['lpn_find_source_no_chemical'])?>,
	lpn_find_property: <?=json_encode($ec_lang['lpn_find_property'])?>,
	lpn_find_condition: <?=json_encode($ec_lang['lpn_find_condition'])?>,
	lpn_find_value: <?=json_encode($ec_lang['lpn_find_value'])?>,
	lpn_find_btn: <?=json_encode($ec_lang['lpn_find_btn'])?>,
	lpn_find_filter_btn: <?=json_encode($ec_lang['lpn_find_filter_btn'])?>,
	lpn_find_filter_tip: <?=json_encode($ec_lang['lpn_find_filter_tip'])?>,
	lpn_find_filter_row: <?=json_encode($ec_lang['lpn_find_filter_row'])?>,
	lpn_find_filter_summary: <?=json_encode($ec_lang['lpn_find_filter_summary'])?>,
	lpn_find_filter_none: <?=json_encode($ec_lang['lpn_find_filter_none'])?>,
	lpn_find_op_contains: <?=json_encode($ec_lang['lpn_find_op_contains'])?>,
	lpn_find_op_equals: <?=json_encode($ec_lang['lpn_find_op_equals'])?>,
	lpn_find_op_gt: <?=json_encode($ec_lang['lpn_find_op_gt'])?>,
	lpn_find_op_lt: <?=json_encode($ec_lang['lpn_find_op_lt'])?>,
	lpn_find_op_empty: <?=json_encode($ec_lang['lpn_find_op_empty'])?>,
	lpn_find_count: <?=json_encode($ec_lang['lpn_find_count'])?>,
	lpn_find_shift_hint: <?=json_encode($ec_lang['lpn_find_shift_hint'])?>,
	lpn_find_op_top: <?=json_encode($ec_lang['lpn_find_op_top'])?>,
	lpn_find_op_bottom: <?=json_encode($ec_lang['lpn_find_op_bottom'])?>,
	lpn_find_none: <?=json_encode($ec_lang['lpn_find_none'])?>,
	lpn_find_no_value: <?=json_encode($ec_lang['lpn_find_no_value'])?>,
	lpn_find_prop_connection: <?=json_encode($ec_lang['lpn_find_prop_connection'])?>,
	lpn_find_prop_demand_desc: <?=json_encode($ec_lang['lpn_find_prop_demand_desc'])?>,
	lpn_find_op_conn_unlinked: <?=json_encode($ec_lang['lpn_find_op_conn_unlinked'])?>,
	lpn_find_op_conn_noopen: <?=json_encode($ec_lang['lpn_find_op_conn_noopen'])?>,
	lpn_find_op_conn_nolinksource: <?=json_encode($ec_lang['lpn_find_op_conn_nolinksource'])?>,
	lpn_find_op_conn_noopensource: <?=json_encode($ec_lang['lpn_find_op_conn_noopensource'])?>,
	lpn_find_conn_none: <?=json_encode($ec_lang['lpn_find_conn_none'])?>,
	lpn_find_conn_no_fixed: <?=json_encode($ec_lang['lpn_find_conn_no_fixed'])?>,
	lpn_find_query_tip: <?=json_encode($ec_lang['lpn_find_query_tip'])?>,
	<?php // Task 540 phase 2: the query INPUT, its grammar words and its parse errors. The parser
	// reads these through a dynamic lookup (findMsg()), which pageconfig_check.php cannot see, so
	// this block is the one place that guarantees they arrive -- keep it complete by hand. ?>
	lpn_find_query_label: <?=json_encode($ec_lang['lpn_find_query_label'])?>,
	lpn_find_query_hint: <?=json_encode($ec_lang['lpn_find_query_hint'])?>,
	lpn_find_q_and: <?=json_encode($ec_lang['lpn_find_q_and'])?>,
	lpn_find_q_or: <?=json_encode($ec_lang['lpn_find_q_or'])?>,
	lpn_find_q_aside: <?=json_encode($ec_lang['lpn_find_q_aside'])?>,
	lpn_find_q_restore: <?=json_encode($ec_lang['lpn_find_q_restore'])?>,
	lpn_replace_q_bad: <?=json_encode($ec_lang['lpn_replace_q_bad'])?>,
	lpn_find_q_err_pos: <?=json_encode($ec_lang['lpn_find_q_err_pos'])?>,
	lpn_find_q_err_empty: <?=json_encode($ec_lang['lpn_find_q_err_empty'])?>,
	lpn_find_q_err_scope: <?=json_encode($ec_lang['lpn_find_q_err_scope'])?>,
	lpn_find_q_err_dot: <?=json_encode($ec_lang['lpn_find_q_err_dot'])?>,
	lpn_find_q_err_prop: <?=json_encode($ec_lang['lpn_find_q_err_prop'])?>,
	lpn_find_q_err_op: <?=json_encode($ec_lang['lpn_find_q_err_op'])?>,
	lpn_find_q_err_value: <?=json_encode($ec_lang['lpn_find_q_err_value'])?>,
	lpn_find_q_err_quote: <?=json_encode($ec_lang['lpn_find_q_err_quote'])?>,
	lpn_find_q_err_quote_end: <?=json_encode($ec_lang['lpn_find_q_err_quote_end'])?>,
	lpn_find_q_err_close: <?=json_encode($ec_lang['lpn_find_q_err_close'])?>,
	lpn_find_q_err_open: <?=json_encode($ec_lang['lpn_find_q_err_open'])?>,
	lpn_find_q_err_end: <?=json_encode($ec_lang['lpn_find_q_err_end'])?>,
	lpn_replace_title: <?=json_encode($ec_lang['lpn_replace_title'])?>,
	lpn_replace_selected_only: <?=json_encode($ec_lang['lpn_replace_selected_only'])?>,
	lpn_replace_prop: <?=json_encode($ec_lang['lpn_replace_prop'])?>,
	lpn_replace_value: <?=json_encode($ec_lang['lpn_replace_value'])?>,
	lpn_replace_source: <?=json_encode($ec_lang['lpn_replace_source'])?>,
	lpn_replace_asked: <?=json_encode($ec_lang['lpn_replace_asked'])?>,
	lpn_replace_btn: <?=json_encode($ec_lang['lpn_replace_btn'])?>,
	lpn_replace_preview: <?=json_encode($ec_lang['lpn_replace_preview'])?>,
	lpn_replace_apply: <?=json_encode($ec_lang['lpn_replace_apply'])?>,
	lpn_replace_done: <?=json_encode($ec_lang['lpn_replace_done'])?>,
	lpn_replace_none: <?=json_encode($ec_lang['lpn_replace_none'])?>,
	lpn_replace_no_value: <?=json_encode($ec_lang['lpn_replace_no_value'])?>,
	lpn_replace_scope: <?=json_encode($ec_lang['lpn_replace_scope'])?>,
	lpn_profile_menu: <?=json_encode($ec_lang['lpn_profile_menu'])?>,
	lpn_graphs_menu: <?=json_encode($ec_lang['lpn_graphs_menu'])?>,
	lpn_profile_draw_start: <?=json_encode($ec_lang['lpn_profile_draw_start'])?>,
	lpn_profile_draw_more: <?=json_encode($ec_lang['lpn_profile_draw_more'])?>,
	lpn_profile_draw_blocked: <?=json_encode($ec_lang['lpn_profile_draw_blocked'])?>,
	lpn_profile_tap_start: <?=json_encode($ec_lang['lpn_profile_tap_start'])?>,
	lpn_profile_tap_more: <?=json_encode($ec_lang['lpn_profile_tap_more'])?>,
	lpn_profile_say_idle: <?=json_encode($ec_lang['lpn_profile_say_idle'])?>,
	lpn_profile_none: <?=json_encode($ec_lang['lpn_profile_none'])?>,
	lpn_profile_no_path: <?=json_encode($ec_lang['lpn_profile_no_path'])?>,
	lpn_profile_no_solve: <?=json_encode($ec_lang['lpn_profile_no_solve'])?>,
	lpn_profile_summary: <?=json_encode($ec_lang['lpn_profile_summary'])?>,
	lpn_profile_axis_station: <?=json_encode($ec_lang['lpn_profile_axis_station'])?>,
	lpn_profile_axis_elev: <?=json_encode($ec_lang['lpn_profile_axis_elev'])?>,
	lpn_profile_choose: <?=json_encode($ec_lang['lpn_profile_choose'])?>,
	lpn_profile_edit: <?=json_encode($ec_lang['lpn_profile_edit'])?>,
	lpn_profile_edit_tip: <?=json_encode($ec_lang['lpn_profile_edit_tip'])?>,
	lpn_profile_edit_click: <?=json_encode($ec_lang['lpn_profile_edit_click'])?>,
	lpn_profile_edit_tap: <?=json_encode($ec_lang['lpn_profile_edit_tap'])?>,
	lpn_profile_edit_nowhere: <?=json_encode($ec_lang['lpn_profile_edit_nowhere'])?>,
	lpn_profile_saved: <?=json_encode($ec_lang['lpn_profile_saved'])?>,
	lpn_profile_new: <?=json_encode($ec_lang['lpn_profile_new'])?>,
	lpn_profile_new_name: <?=json_encode($ec_lang['lpn_profile_new_name'])?>,
	lpn_profile_rename: <?=json_encode($ec_lang['lpn_profile_rename'])?>,
	lpn_profile_delete: <?=json_encode($ec_lang['lpn_profile_delete'])?>,
	lpn_profile_open: <?=json_encode($ec_lang['lpn_profile_open'])?>,
	lpn_profile_file_done: <?=json_encode($ec_lang['lpn_profile_file_done'])?>,
	lpn_profile_file_missing: <?=json_encode($ec_lang['lpn_profile_file_missing'])?>,
	lpn_profile_file_short: <?=json_encode($ec_lang['lpn_profile_file_short'])?>,
	lpn_profile_prompt_name: <?=json_encode($ec_lang['lpn_profile_prompt_name'])?>,
	lpn_profile_delete_confirm: <?=json_encode($ec_lang['lpn_profile_delete_confirm'])?>,
	lpn_profile_none_saved: <?=json_encode($ec_lang['lpn_profile_none_saved'])?>,
	lpn_profile_missing: <?=json_encode($ec_lang['lpn_profile_missing'])?>,
	<?php // ---- the time-series chart (Task 599) ---- ?>
	lpn_ts_menu: <?=json_encode($ec_lang['lpn_ts_menu'])?>,
	lpn_ts_tip: <?=json_encode($ec_lang['lpn_ts_tip'])?>,
	lpn_ts_group_nodes: <?=json_encode($ec_lang['lpn_ts_group_nodes'])?>,
	lpn_ts_group_links: <?=json_encode($ec_lang['lpn_ts_group_links'])?>,
	lpn_ts_add: <?=json_encode($ec_lang['lpn_ts_add'])?>,
	lpn_ts_add_none: <?=json_encode($ec_lang['lpn_ts_add_none'])?>,
	lpn_ts_clear: <?=json_encode($ec_lang['lpn_ts_clear'])?>,
	lpn_ts_chip_tip: <?=json_encode($ec_lang['lpn_ts_chip_tip'])?>,
	lpn_ts_none: <?=json_encode($ec_lang['lpn_ts_none'])?>,
	lpn_ts_no_frames: <?=json_encode($ec_lang['lpn_ts_no_frames'])?>,
	lpn_ts_summary: <?=json_encode($ec_lang['lpn_ts_summary'])?>,
	lpn_ts_axis_time: <?=json_encode($ec_lang['lpn_ts_axis_time'])?>,
	lpn_pgraph_which: <?=json_encode($ec_lang['lpn_pgraph_which'])?>,
	lpn_well_drawdown_valve: <?=json_encode($ec_lang['lpn_well_drawdown_valve'])?>,
	lpn_pgraph_none: <?=json_encode($ec_lang['lpn_pgraph_none'])?>,
	lpn_pgraph_source_share_from: <?=json_encode($ec_lang['lpn_pgraph_source_share_from'])?>,
	lpn_result_pump_head_tip: <?=json_encode($ec_lang['lpn_result_pump_head_tip'])?>,
	lpn_report_pump_head: <?=json_encode($ec_lang['lpn_report_pump_head'])?>,
	lpn_freq_menu: <?=json_encode($ec_lang['lpn_freq_menu'])?>,
	lpn_freq_tip: <?=json_encode($ec_lang['lpn_freq_tip'])?>,
	lpn_freq_none: <?=json_encode($ec_lang['lpn_freq_none'])?>,
	lpn_freq_summary: <?=json_encode($ec_lang['lpn_freq_summary'])?>,
	lpn_freq_summary_time: <?=json_encode($ec_lang['lpn_freq_summary_time'])?>,
	lpn_freq_axis_percent: <?=json_encode($ec_lang['lpn_freq_axis_percent'])?>,
	lpn_contour_menu: <?=json_encode($ec_lang['lpn_contour_menu'])?>,
	lpn_contour_tip: <?=json_encode($ec_lang['lpn_contour_tip'])?>,
	lpn_contour_plot: <?=json_encode($ec_lang['lpn_contour_plot'])?>,
	lpn_contour_follows: <?=json_encode($ec_lang['lpn_contour_follows'])?>,
	lpn_contour_none_note: <?=json_encode($ec_lang['lpn_contour_none_note'])?>,
	lpn_contour_show: <?=json_encode($ec_lang['lpn_contour_show'])?>,
	lpn_contour_fill: <?=json_encode($ec_lang['lpn_contour_fill'])?>,
	lpn_contour_fill_tip: <?=json_encode($ec_lang['lpn_contour_fill_tip'])?>,
	lpn_contour_fill_smooth: <?=json_encode($ec_lang['lpn_contour_fill_smooth'])?>,
	lpn_contour_fill_bands: <?=json_encode($ec_lang['lpn_contour_fill_bands'])?>,
	lpn_contour_opacity: <?=json_encode($ec_lang['lpn_contour_opacity'])?>,
	lpn_contour_lines: <?=json_encode($ec_lang['lpn_contour_lines'])?>,
	lpn_contour_interval: <?=json_encode($ec_lang['lpn_contour_interval'])?>,
	lpn_contour_buffer: <?=json_encode($ec_lang['lpn_contour_buffer'])?>,
	lpn_contour_buffer_unit: <?=json_encode($ec_lang['lpn_contour_buffer_unit'])?>,
	lpn_contour_buffer_tip: <?=json_encode($ec_lang['lpn_contour_buffer_tip'])?>,
	lpn_contour_few: <?=json_encode($ec_lang['lpn_contour_few'])?>,
	lpn_contour_support: <?=json_encode($ec_lang['lpn_contour_support'])?>,
	lpn_contour_support_lines: <?=json_encode($ec_lang['lpn_contour_support_lines'])?>,
	lpn_contour_too_many: <?=json_encode($ec_lang['lpn_contour_too_many'])?>,
	lpn_contour_dem: <?=json_encode($ec_lang['lpn_contour_dem'])?>,
	lpn_contour_dem_tip: <?=json_encode($ec_lang['lpn_contour_dem_tip'])?>,
	lpn_contour_support_dem: <?=json_encode($ec_lang['lpn_contour_support_dem'])?>,
	lpn_contour_dem_failed: <?=json_encode($ec_lang['lpn_contour_dem_failed'])?>,
	lpn_contour_consent_1: <?=json_encode($ec_lang['lpn_contour_consent_1'])?>,
	lpn_contour_consent_2: <?=json_encode($ec_lang['lpn_contour_consent_2'])?>,
	lpn_contour_consent_3: <?=json_encode($ec_lang['lpn_contour_consent_3'])?>,
	lpn_contour_consent_4: <?=json_encode($ec_lang['lpn_contour_consent_4'])?>,
	lpn_sysflow_menu: <?=json_encode($ec_lang['lpn_sysflow_menu'])?>,
	lpn_sysflow_tip: <?=json_encode($ec_lang['lpn_sysflow_tip'])?>,
	lpn_sysflow_produced: <?=json_encode($ec_lang['lpn_sysflow_produced'])?>,
	lpn_sysflow_produced_tip: <?=json_encode($ec_lang['lpn_sysflow_produced_tip'])?>,
	lpn_sysflow_consumed: <?=json_encode($ec_lang['lpn_sysflow_consumed'])?>,
	lpn_sysflow_consumed_tip: <?=json_encode($ec_lang['lpn_sysflow_consumed_tip'])?>,
	lpn_pane_toggle: <?=json_encode($ec_lang['lpn_pane_toggle'])?>,
	lpn_pane_toggle_tip: <?=json_encode($ec_lang['lpn_pane_toggle_tip'])?>,
	lpn_pane_tab_junctions: <?=json_encode($ec_lang['lpn_pane_tab_junctions'])?>,
	lpn_pane_tab_reservoirs: <?=json_encode($ec_lang['lpn_pane_tab_reservoirs'])?>,
	lpn_pane_tab_tanks: <?=json_encode($ec_lang['lpn_pane_tab_tanks'])?>,
	lpn_pane_tab_pipes: <?=json_encode($ec_lang['lpn_pane_tab_pipes'])?>,
	lpn_pane_tab_pumps: <?=json_encode($ec_lang['lpn_pane_tab_pumps'])?>,
	lpn_pane_tab_valves: <?=json_encode($ec_lang['lpn_pane_tab_valves'])?>,
	lpn_pane_tab_tip: <?=json_encode($ec_lang['lpn_pane_tab_tip'])?>,
	lpn_pane_popout: <?=json_encode($ec_lang['lpn_pane_popout'])?>,
	lpn_pane_none: <?=json_encode($ec_lang['lpn_pane_none'])?>,
	lpn_pane_text_attached: <?=json_encode($ec_lang['lpn_pane_text_attached'])?>,
	lpn_pane_not_used: <?=json_encode($ec_lang['lpn_pane_not_used'])?>,
	lpn_pane_filter_note: <?=json_encode($ec_lang['lpn_pane_filter_note'])?>,
	lpn_pane_filter_stale: <?=json_encode($ec_lang['lpn_pane_filter_stale'])?>,
	lpn_pane_filter_clear: <?=json_encode($ec_lang['lpn_pane_filter_clear'])?>,
	lpn_pane_filter_none: <?=json_encode($ec_lang['lpn_pane_filter_none'])?>,
	lpn_pane_filter_sel_note: <?=json_encode($ec_lang['lpn_pane_filter_sel_note'])?>,
	lpn_pane_filter_sel_and: <?=json_encode($ec_lang['lpn_pane_filter_sel_and'])?>,
	lpn_pane_filter_sel_none: <?=json_encode($ec_lang['lpn_pane_filter_sel_none'])?>,
	lpn_pane_sel_only: <?=json_encode($ec_lang['lpn_pane_sel_only'])?>,
	lpn_pane_sel_only_none: <?=json_encode($ec_lang['lpn_pane_sel_only_none'])?>,
	lpn_pane_scn_show: <?=json_encode($ec_lang['lpn_pane_scn_show'])?>,
	lpn_pane_scn_ov_only: <?=json_encode($ec_lang['lpn_pane_scn_ov_only'])?>,
	lpn_pane_scn_cur_only: <?=json_encode($ec_lang['lpn_pane_scn_cur_only'])?>,
	lpn_pane_inactive_show: <?=json_encode($ec_lang['lpn_pane_inactive_show'])?>,
	lpn_pane_scn_filter_note: <?=json_encode($ec_lang['lpn_pane_scn_filter_note'])?>,
	lpn_pane_clear_override: <?=json_encode($ec_lang['lpn_pane_clear_override'])?>,
	lpn_pane_scn_alt_tip: <?=json_encode($ec_lang['lpn_pane_scn_alt_tip'])?>,
	lpn_pane_goto_tip: <?=json_encode($ec_lang['lpn_pane_goto_tip'])?>,
	lpn_goto_on_map: <?=json_encode($ec_lang['lpn_goto_on_map'])?>,
	lpn_pane_select_on_map: <?=json_encode($ec_lang['lpn_pane_select_on_map'])?>,
	lpn_pane_unselect_on_map: <?=json_encode($ec_lang['lpn_pane_unselect_on_map'])?>,
	// Borrowed, not owned here: the row-table point grid's own Copy/Paste labels, reused verbatim
	// by the pane table's right-click menu (Task 690) rather than re-keyed under lpn_.
	points_data_copy: <?=json_encode($ec_lang['points_data_copy'])?>,
	points_data_paste: <?=json_encode($ec_lang['points_data_paste'])?>,
	lpn_pane_print: <?=json_encode($ec_lang['lpn_pane_print'])?>,
	lpn_pane_copy_heads: <?=json_encode($ec_lang['lpn_pane_copy_heads'])?>,
	lpn_export_table_title: <?=json_encode($ec_lang['lpn_export_table_title'])?>,
	lpn_export_table_current: <?=json_encode($ec_lang['lpn_export_table_current'])?>,
	lpn_export_table_all: <?=json_encode($ec_lang['lpn_export_table_all'])?>,
	lpn_export_table_go: <?=json_encode($ec_lang['lpn_export_table_go'])?>,
	lpn_export_table_scn_note: <?=json_encode($ec_lang['lpn_export_table_scn_note'])?>,
	lpn_export_table_scn_keeps: <?=json_encode($ec_lang['lpn_export_table_scn_keeps'])?>,
	lpn_time_menu: <?=json_encode($ec_lang['lpn_time_menu'])?>,
	lpn_time_duration: <?=json_encode($ec_lang['lpn_time_duration'])?>,
	lpn_time_hyd_step: <?=json_encode($ec_lang['lpn_time_hyd_step'])?>,
	lpn_time_pattern_step: <?=json_encode($ec_lang['lpn_time_pattern_step'])?>,
	lpn_time_pattern_start: <?=json_encode($ec_lang['lpn_time_pattern_start'])?>,
	lpn_time_report_step: <?=json_encode($ec_lang['lpn_time_report_step'])?>,
	lpn_time_report_start: <?=json_encode($ec_lang['lpn_time_report_start'])?>,
	lpn_time_clock_start: <?=json_encode($ec_lang['lpn_time_clock_start'])?>,
	lpn_time_statistic: <?=json_encode($ec_lang['lpn_time_statistic'])?>,
	lpn_time_stat_none: <?=json_encode($ec_lang['lpn_time_stat_none'])?>,
	lpn_time_stat_averaged: <?=json_encode($ec_lang['lpn_time_stat_averaged'])?>,
	lpn_time_stat_minimum: <?=json_encode($ec_lang['lpn_time_stat_minimum'])?>,
	lpn_time_stat_maximum: <?=json_encode($ec_lang['lpn_time_stat_maximum'])?>,
	lpn_time_stat_range: <?=json_encode($ec_lang['lpn_time_stat_range'])?>,
	lpn_time_clock_day: <?=json_encode($ec_lang['lpn_time_clock_day'])?>,
	lpn_time_format_tip: <?=json_encode($ec_lang['lpn_time_format_tip'])?>,
	lpn_time_running: <?=json_encode($ec_lang['lpn_time_running'])?>,
	lpn_time_epanet_fallback: <?=json_encode($ec_lang['lpn_time_epanet_fallback'])?>,
	lpn_time_epanet_fallback_why: <?=json_encode($ec_lang['lpn_time_epanet_fallback_why'])?>,
	lpn_time_engine_fetch_failed: <?=json_encode($ec_lang['lpn_time_engine_fetch_failed'])?>,
	lpn_time_engine_start_failed: <?=json_encode($ec_lang['lpn_time_engine_start_failed'])?>,
	lpn_time_engine_run_failed: <?=json_encode($ec_lang['lpn_time_engine_run_failed'])?>,
	lpn_wrong_btn: <?=json_encode($ec_lang['lpn_wrong_btn'])?>,
	lpn_msglog_hidden: <?=json_encode($ec_lang['lpn_msglog_hidden'])?>,
	lpn_msglog_unhide: <?=json_encode($ec_lang['lpn_msglog_unhide'])?>,
	lpn_status_hidden_tip: <?=json_encode($ec_lang['lpn_status_hidden_tip'])?>,
	lpn_time_slider: <?=json_encode($ec_lang['lpn_time_slider'])?>,
	lpn_time_no_period: <?=json_encode($ec_lang['lpn_time_no_period'])?>,
	lpn_time_first: <?=json_encode($ec_lang['lpn_time_first'])?>,
	lpn_time_prev: <?=json_encode($ec_lang['lpn_time_prev'])?>,
	lpn_time_play: <?=json_encode($ec_lang['lpn_time_play'])?>,
	lpn_time_play_tip: <?=json_encode($ec_lang['lpn_time_play_tip'])?>,
	lpn_time_pause_tip: <?=json_encode($ec_lang['lpn_time_pause_tip'])?>,
	lpn_time_pause: <?=json_encode($ec_lang['lpn_time_pause'])?>,
	lpn_time_next: <?=json_encode($ec_lang['lpn_time_next'])?>,
	lpn_time_last: <?=json_encode($ec_lang['lpn_time_last'])?>,
	lpn_time_tank: <?=json_encode($ec_lang['lpn_time_tank'])?>,
	lpn_time_level: <?=json_encode($ec_lang['lpn_time_level'])?>,
	lpn_time_run: <?=json_encode($ec_lang['lpn_time_run'])?>,
	lpn_time_run_tip: <?=json_encode($ec_lang['lpn_time_run_tip'])?>,
<?php   // The run box (Task 450). Three new strings; `lpn_time_running` above says what it says
        // while it works, and `lpn_close` is the word already on every other dismiss control here. ?>
	lpn_time_run_done: <?=json_encode($ec_lang['lpn_time_run_done'])?>,
	lpn_time_run_unbalanced: <?=json_encode($ec_lang['lpn_time_run_unbalanced'])?>,
	lpn_time_run_warnings: <?=json_encode($ec_lang['lpn_time_run_warnings'])?>,
	lpn_time_run_see_report: <?=json_encode($ec_lang['lpn_time_run_see_report'])?>,
	lpn_time_runbox_hide: <?=json_encode($ec_lang['lpn_time_runbox_hide'])?>,
	lpn_time_run_failed: <?=json_encode($ec_lang['lpn_time_run_failed'])?>,
	lpn_time_run_fell_back: <?=json_encode($ec_lang['lpn_time_run_fell_back'])?>,
	lpn_time_run_report: <?=json_encode($ec_lang['lpn_time_run_report'])?>,
	lpn_time_run_report_copied: <?=json_encode($ec_lang['lpn_time_run_report_copied'])?>,
	lpn_time_run_report_tip: <?=json_encode($ec_lang['lpn_time_run_report_tip'])?>,
	lpn_close: <?=json_encode($ec_lang['lpn_close'])?>,
	lpn_dock_left: <?=json_encode($ec_lang['lpn_dock_left'])?>,
	lpn_dock_right: <?=json_encode($ec_lang['lpn_dock_right'])?>,
	lpn_dock_float: <?=json_encode($ec_lang['lpn_dock_float'])?>,
	lpn_dock_autohide: <?=json_encode($ec_lang['lpn_dock_autohide'])?>,
	lpn_popup_none: <?=json_encode($ec_lang['lpn_popup_none'])?>,
	lpn_time_speed: <?=json_encode($ec_lang['lpn_time_speed'])?>,
	lpn_time_speed_tip: <?=json_encode($ec_lang['lpn_time_speed_tip'])?>,
<?php   // The Settings box (Task 441). Four of its five strings are borrowed from controls that
        // already existed and are supplied elsewhere in this block; these are the ones it added. ?>
	lpn_settings_search: <?=json_encode($ec_lang['lpn_settings_search'])?>,
	lpn_settings_search_tip: <?=json_encode($ec_lang['lpn_settings_search_tip'])?>,
	lpn_settings_no_match: <?=json_encode($ec_lang['lpn_settings_no_match'])?>,
	lpn_rpane_empty: <?=json_encode($ec_lang['lpn_rpane_empty'])?>,
	lpn_time_settings_open: <?=json_encode($ec_lang['lpn_time_settings_open'])?>,
<?php // Libraries (Tasks 462/460). ?>
	lpn_library_menu: <?=json_encode($ec_lang['lpn_library_menu'])?>,
	lpn_library_patterns: <?=json_encode($ec_lang['lpn_library_patterns'])?>,
	lpn_library_patterns_tip: <?=json_encode($ec_lang['lpn_library_patterns_tip'])?>,
	lpn_library_curves: <?=json_encode($ec_lang['lpn_library_curves'])?>,
	lpn_library_curves_tip: <?=json_encode($ec_lang['lpn_library_curves_tip'])?>,
	lpn_library_curves_note: <?=json_encode($ec_lang['lpn_library_curves_note'])?>,
	lpn_library_curve_add: <?=json_encode($ec_lang['lpn_library_curve_add'])?>,
	lpn_library_curve_type: <?=json_encode($ec_lang['lpn_library_curve_type'])?>,
	lpn_library_curve_equation: <?=json_encode($ec_lang['lpn_library_curve_equation'])?>,
	lpn_library_curve_equation_tip: <?=json_encode($ec_lang['lpn_library_curve_equation_tip'])?>,
	lpn_library_curve_values_tip: <?=json_encode($ec_lang['lpn_library_curve_values_tip'])?>,
	lpn_library_curve_remove_point: <?=json_encode($ec_lang['lpn_library_curve_remove_point'])?>,
	lpn_library_curve_copy: <?=json_encode($ec_lang['lpn_library_curve_copy'])?>,
	lpn_library_curve_copy_tip: <?=json_encode($ec_lang['lpn_library_curve_copy_tip'])?>,
	lpn_library_curve_copy_manual: <?=json_encode($ec_lang['lpn_library_curve_copy_manual'])?>,
	lpn_library_curve_used_by: <?=json_encode($ec_lang['lpn_library_curve_used_by'])?>,
	lpn_library_curve_unused: <?=json_encode($ec_lang['lpn_library_curve_unused'])?>,
	lpn_library_curve_in_use: <?=json_encode($ec_lang['lpn_library_curve_in_use'])?>,
	lpn_library_curve_x: <?=json_encode($ec_lang['lpn_library_curve_x'])?>,
	lpn_library_curve_y: <?=json_encode($ec_lang['lpn_library_curve_y'])?>,
<?php // The pipe type library (Task 465). ?>
	lpn_library_pipetypes: <?=json_encode($ec_lang['lpn_library_pipetypes'])?>,
	lpn_library_pipetypes_tip: <?=json_encode($ec_lang['lpn_library_pipetypes_tip'])?>,
	lpn_library_pipetypes_note: <?=json_encode($ec_lang['lpn_library_pipetypes_note'])?>,
	lpn_library_pipetype_add: <?=json_encode($ec_lang['lpn_library_pipetype_add'])?>,
	lpn_library_pipetype_blank_tip: <?=json_encode($ec_lang['lpn_library_pipetype_blank_tip'])?>,
	lpn_library_pipetype_used_by: <?=json_encode($ec_lang['lpn_library_pipetype_used_by'])?>,
	lpn_library_pipetype_unused: <?=json_encode($ec_lang['lpn_library_pipetype_unused'])?>,
	lpn_library_pipetype_in_use: <?=json_encode($ec_lang['lpn_library_pipetype_in_use'])?>,
	lpn_field_pipetype: <?=json_encode($ec_lang['lpn_field_pipetype'])?>,
	lpn_field_pipetype_tip: <?=json_encode($ec_lang['lpn_field_pipetype_tip'])?>,
	lpn_pipetype_none: <?=json_encode($ec_lang['lpn_pipetype_none'])?>,
	lpn_pipetype_detach: <?=json_encode($ec_lang['lpn_pipetype_detach'])?>,
	lpn_pipetype_detach_tip: <?=json_encode($ec_lang['lpn_pipetype_detach_tip'])?>,
	lpn_library_fittings: <?=json_encode($ec_lang['lpn_library_fittings'])?>,
	lpn_library_fittings_tip: <?=json_encode($ec_lang['lpn_library_fittings_tip'])?>,
	lpn_library_fittings_note: <?=json_encode($ec_lang['lpn_library_fittings_note'])?>,
	lpn_library_fittings_source: <?=json_encode($ec_lang['lpn_library_fittings_source'])?>,
	lpn_library_fittings_add: <?=json_encode($ec_lang['lpn_library_fittings_add'])?>,
	lpn_library_fittings_used_by: <?=json_encode($ec_lang['lpn_library_fittings_used_by'])?>,
	lpn_library_fittings_unused: <?=json_encode($ec_lang['lpn_library_fittings_unused'])?>,
	lpn_library_fittings_in_use: <?=json_encode($ec_lang['lpn_library_fittings_in_use'])?>,
<?php // Importing one library out of another project file (Task 611). ?>
	lpn_library_import: <?=json_encode($ec_lang['lpn_library_import'])?>,
	lpn_library_import_tip: <?=json_encode($ec_lang['lpn_library_import_tip'])?>,
	lpn_library_import_choose: <?=json_encode($ec_lang['lpn_library_import_choose'])?>,
	lpn_library_import_count: <?=json_encode($ec_lang['lpn_library_import_count'])?>,
	lpn_library_import_note: <?=json_encode($ec_lang['lpn_library_import_note'])?>,
	lpn_library_import_go: <?=json_encode($ec_lang['lpn_library_import_go'])?>,
	lpn_library_import_no_libraries: <?=json_encode($ec_lang['lpn_library_import_no_libraries'])?>,
	lpn_library_import_heading: <?=json_encode($ec_lang['lpn_library_import_heading'])?>,
	lpn_library_import_added: <?=json_encode($ec_lang['lpn_library_import_added'])?>,
	lpn_library_import_comments: <?=json_encode($ec_lang['lpn_library_import_comments'])?>,
	lpn_library_import_comments_left: <?=json_encode($ec_lang['lpn_library_import_comments_left'])?>,
	lpn_library_import_conflict: <?=json_encode($ec_lang['lpn_library_import_conflict'])?>,
	lpn_library_import_none: <?=json_encode($ec_lang['lpn_library_import_none'])?>,
	lpn_library_import_curve_shape: <?=json_encode($ec_lang['lpn_library_import_curve_shape'])?>,
	lpn_library_import_needs_fittings: <?=json_encode($ec_lang['lpn_library_import_needs_fittings'])?>,
	lpn_library_import_units: <?=json_encode($ec_lang['lpn_library_import_units'])?>,
	lpn_library_import_units_line: <?=json_encode($ec_lang['lpn_library_import_units_line'])?>,
<?php // The quantity each unit selector is ABOUT, in the words the units strip already uses on it,
      // named by the import wizard's unit disclosure. lpn_field_diameter and lpn_result_flow are
      // already supplied further up this object; the elevation one was not supplied by anything. ?>
	lpn_units_elevhead: <?=json_encode($ec_lang['lpn_units_elevhead'])?>,
	lpn_units_mapcoords_deg: <?=json_encode($ec_lang['lpn_units_mapcoords_deg'])?>,
	lpn_units_usft: <?=json_encode($ec_lang['lpn_units_usft'])?>,
	u_m: <?=json_encode($ec_lang['u_m'])?>,
	u_ft: <?=json_encode($ec_lang['u_ft'])?>,
	lpn_fitting_qty: <?=json_encode($ec_lang['lpn_fitting_qty'])?>,
	lpn_fitting_name: <?=json_encode($ec_lang['lpn_fitting_name'])?>,
	lpn_fitting_k: <?=json_encode($ec_lang['lpn_fitting_k'])?>,
	lpn_fitting_add: <?=json_encode($ec_lang['lpn_fitting_add'])?>,
	lpn_fitting_remove: <?=json_encode($ec_lang['lpn_fitting_remove'])?>,
	lpn_fitting_total: <?=json_encode($ec_lang['lpn_fitting_total'])?>,
	lpn_field_fittings: <?=json_encode($ec_lang['lpn_field_fittings'])?>,
	lpn_field_fittings_tip: <?=json_encode($ec_lang['lpn_field_fittings_tip'])?>,
	lpn_fittings_none: <?=json_encode($ec_lang['lpn_fittings_none'])?>,
	lpn_fitting_globe: <?=json_encode($ec_lang['lpn_fitting_globe'])?>,
	lpn_fitting_angle: <?=json_encode($ec_lang['lpn_fitting_angle'])?>,
	lpn_fitting_swingcheck: <?=json_encode($ec_lang['lpn_fitting_swingcheck'])?>,
	lpn_fitting_gate: <?=json_encode($ec_lang['lpn_fitting_gate'])?>,
	lpn_fitting_elbow_short: <?=json_encode($ec_lang['lpn_fitting_elbow_short'])?>,
	lpn_fitting_elbow_medium: <?=json_encode($ec_lang['lpn_fitting_elbow_medium'])?>,
	lpn_fitting_elbow_long: <?=json_encode($ec_lang['lpn_fitting_elbow_long'])?>,
	lpn_fitting_elbow_45: <?=json_encode($ec_lang['lpn_fitting_elbow_45'])?>,
	lpn_fitting_return_bend: <?=json_encode($ec_lang['lpn_fitting_return_bend'])?>,
	lpn_fitting_tee_run: <?=json_encode($ec_lang['lpn_fitting_tee_run'])?>,
	lpn_fitting_tee_branch: <?=json_encode($ec_lang['lpn_fitting_tee_branch'])?>,
	lpn_fitting_entrance: <?=json_encode($ec_lang['lpn_fitting_entrance'])?>,
	lpn_fitting_exit: <?=json_encode($ec_lang['lpn_fitting_exit'])?>,
	lpn_fitting_other: <?=json_encode($ec_lang['lpn_fitting_other'])?>,
	lpn_inp_export_flat_lead: <?=json_encode($ec_lang['lpn_inp_export_flat_lead'])?>,
	lpn_inp_export_flat_types: <?=json_encode($ec_lang['lpn_inp_export_flat_types'])?>,
	lpn_inp_export_flat_fittings: <?=json_encode($ec_lang['lpn_inp_export_flat_fittings'])?>,
	lpn_inp_export_flat_coords: <?=json_encode($ec_lang['lpn_inp_export_flat_coords'])?>,
	lpn_inp_export_flat_label_semicolon: <?=json_encode($ec_lang['lpn_inp_export_flat_label_semicolon'])?>,
	lpn_library_controls: <?=json_encode($ec_lang['lpn_library_controls'])?>,
	lpn_library_controls_tip: <?=json_encode($ec_lang['lpn_library_controls_tip'])?>,
	lpn_library_pattern_add: <?=json_encode($ec_lang['lpn_library_pattern_add'])?>,
	lpn_library_pattern_values: <?=json_encode($ec_lang['lpn_library_pattern_values'])?>,
	lpn_library_pattern_values_tip: <?=json_encode($ec_lang['lpn_library_pattern_values_tip'])?>,
	lpn_library_pattern_span: <?=json_encode($ec_lang['lpn_library_pattern_span'])?>,
	lpn_library_pattern_axis_step: <?=json_encode($ec_lang['lpn_library_pattern_axis_step'])?>,
	lpn_library_pattern_none: <?=json_encode($ec_lang['lpn_library_pattern_none'])?>,
	lpn_choice_default: <?=json_encode($ec_lang['lpn_choice_default'])?>,
	lpn_settings_default_pattern: <?=json_encode($ec_lang['lpn_settings_default_pattern'])?>,
	lpn_settings_default_pattern_tip: <?=json_encode($ec_lang['lpn_settings_default_pattern_tip'])?>,
	lpn_settings_control_set: <?=json_encode($ec_lang['lpn_settings_control_set'])?>,
	lpn_settings_control_set_tip: <?=json_encode($ec_lang['lpn_settings_control_set_tip'])?>,
	lpn_ctlset_new: <?=json_encode($ec_lang['lpn_ctlset_new'])?>,
	lpn_ctlset_new_tip: <?=json_encode($ec_lang['lpn_ctlset_new_tip'])?>,
	lpn_ctlset_new_prompt: <?=json_encode($ec_lang['lpn_ctlset_new_prompt'])?>,
	lpn_ctlset_copy: <?=json_encode($ec_lang['lpn_ctlset_copy'])?>,
	lpn_ctlset_copy_tip: <?=json_encode($ec_lang['lpn_ctlset_copy_tip'])?>,
	lpn_ctlset_copy_prompt: <?=json_encode($ec_lang['lpn_ctlset_copy_prompt'])?>,
	lpn_ctlset_rename: <?=json_encode($ec_lang['lpn_ctlset_rename'])?>,
	lpn_ctlset_rename_tip: <?=json_encode($ec_lang['lpn_ctlset_rename_tip'])?>,
	lpn_ctlset_rename_prompt: <?=json_encode($ec_lang['lpn_ctlset_rename_prompt'])?>,
	lpn_ctlset_delete: <?=json_encode($ec_lang['lpn_ctlset_delete'])?>,
	lpn_ctlset_delete_tip: <?=json_encode($ec_lang['lpn_ctlset_delete_tip'])?>,
	lpn_ctlset_delete_first_tip: <?=json_encode($ec_lang['lpn_ctlset_delete_first_tip'])?>,
	lpn_ctlset_delete_confirm: <?=json_encode($ec_lang['lpn_ctlset_delete_confirm'])?>,
	lpn_ctlset_delete_users: <?=json_encode($ec_lang['lpn_ctlset_delete_users'])?>,
	lpn_ctlset_name_empty: <?=json_encode($ec_lang['lpn_ctlset_name_empty'])?>,
	lpn_ctlset_name_taken: <?=json_encode($ec_lang['lpn_ctlset_name_taken'])?>,
	lpn_ctlset_import: <?=json_encode($ec_lang['lpn_ctlset_import'])?>,
	lpn_ctlset_import_renamed: <?=json_encode($ec_lang['lpn_ctlset_import_renamed'])?>,
	lpn_ctlset_runs_note: <?=json_encode($ec_lang['lpn_ctlset_runs_note'])?>,
	lpn_ctlset_load_renamed: <?=json_encode($ec_lang['lpn_ctlset_load_renamed'])?>,
	lpn_ctlset_missing: <?=json_encode($ec_lang['lpn_ctlset_missing'])?>,
	lpn_ctlset_import_made: <?=json_encode($ec_lang['lpn_ctlset_import_made'])?>,
	lpn_settings_default_pattern_none: <?=json_encode($ec_lang['lpn_settings_default_pattern_none'])?>,
	lpn_demand_pattern_default: <?=json_encode($ec_lang['lpn_demand_pattern_default'])?>,
	lpn_demand_pattern_constant: <?=json_encode($ec_lang['lpn_demand_pattern_constant'])?>,
	lpn_library_pattern_default_mark: <?=json_encode($ec_lang['lpn_library_pattern_default_mark'])?>,
	lpn_library_pattern_default_tip: <?=json_encode($ec_lang['lpn_library_pattern_default_tip'])?>,
	lpn_library_pattern_default_deleted_to: <?=json_encode($ec_lang['lpn_library_pattern_default_deleted_to'])?>,
	lpn_library_pattern_default_deleted_none: <?=json_encode($ec_lang['lpn_library_pattern_default_deleted_none'])?>,
	lpn_library_pattern_default_deleted_also: <?=json_encode($ec_lang['lpn_library_pattern_default_deleted_also'])?>,
	lpn_library_pattern_default_deleted_in: <?=json_encode($ec_lang['lpn_library_pattern_default_deleted_in'])?>,
	lpn_junction_pattern_unknown: <?=json_encode($ec_lang['lpn_junction_pattern_unknown'])?>,
	lpn_pane_paste_refs_unknown: <?=json_encode($ec_lang['lpn_pane_paste_refs_unknown'])?>,
	lpn_library_control_add: <?=json_encode($ec_lang['lpn_library_control_add'])?>,
	lpn_library_control_tip: <?=json_encode($ec_lang['lpn_library_control_tip'])?>,
	lpn_library_control_ok: <?=json_encode($ec_lang['lpn_library_control_ok'])?>,
	lpn_library_control_bad: <?=json_encode($ec_lang['lpn_library_control_bad'])?>,
	lpn_library_control_missing: <?=json_encode($ec_lang['lpn_library_control_missing'])?>,
	lpn_library_rules: <?=json_encode($ec_lang['lpn_library_rules'])?>,
	lpn_library_rules_tip: <?=json_encode($ec_lang['lpn_library_rules_tip'])?>,
	lpn_library_rule_add: <?=json_encode($ec_lang['lpn_library_rule_add'])?>,
	lpn_library_comment_add: <?=json_encode($ec_lang['lpn_library_comment_add'])?>,
	lpn_library_comment: <?=json_encode($ec_lang['lpn_library_comment'])?>,
	lpn_library_rule_tip: <?=json_encode($ec_lang['lpn_library_rule_tip'])?>,
	lpn_library_rule_ok: <?=json_encode($ec_lang['lpn_library_rule_ok'])?>,
	lpn_library_rule_bad: <?=json_encode($ec_lang['lpn_library_rule_bad'])?>,
	lpn_library_move_top: <?=json_encode($ec_lang['lpn_library_move_top'])?>,
	lpn_library_move_bottom: <?=json_encode($ec_lang['lpn_library_move_bottom'])?>,
	lpn_library_move_group: <?=json_encode($ec_lang['lpn_library_move_group'])?>,
	lpn_library_move_tip: <?=json_encode($ec_lang['lpn_library_move_tip'])?>,
	lpn_library_move_tip_controls: <?=json_encode($ec_lang['lpn_library_move_tip_controls'])?>,
	lpn_library_move_tip_rules: <?=json_encode($ec_lang['lpn_library_move_tip_rules'])?>,
	lpn_library_move_tip_none: <?=json_encode($ec_lang['lpn_library_move_tip_none'])?>,
	lpn_field_base_demand: <?=json_encode($ec_lang['lpn_field_base_demand'])?>,
	lpn_result_demand_tip: <?=json_encode($ec_lang['lpn_result_demand_tip'])?>,
	lpn_field_demand_pattern: <?=json_encode($ec_lang['lpn_field_demand_pattern'])?>,
	lpn_demand_add: <?=json_encode($ec_lang['lpn_demand_add'])?>,
	lpn_demand_remove: <?=json_encode($ec_lang['lpn_demand_remove'])?>,
	lpn_demand_cats: <?=json_encode($ec_lang['lpn_demand_cats'])?>,
	lpn_demand_total_tip: <?=json_encode($ec_lang['lpn_demand_total_tip'])?>,
	lpn_field_head_pattern: <?=json_encode($ec_lang['lpn_field_head_pattern'])?>,
	lpn_field_head_pattern_tip: <?=json_encode($ec_lang['lpn_field_head_pattern_tip'])?>,
	lpn_field_pump_speed: <?=json_encode($ec_lang['lpn_field_pump_speed'])?>,
	lpn_field_pump_speed_tip: <?=json_encode($ec_lang['lpn_field_pump_speed_tip'])?>,
	lpn_field_pump_power_kw: <?=json_encode($ec_lang['lpn_field_pump_power_kw'])?>,
	lpn_field_pump_power_hp: <?=json_encode($ec_lang['lpn_field_pump_power_hp'])?>,
	lpn_field_pump_power_tip: <?=json_encode($ec_lang['lpn_field_pump_power_tip'])?>,
	lpn_field_speed_pattern: <?=json_encode($ec_lang['lpn_field_speed_pattern'])?>,
	lpn_field_speed_pattern_tip: <?=json_encode($ec_lang['lpn_field_speed_pattern_tip'])?>,
	lpn_help_fix: <?=json_encode($ec_lang['lpn_help_fix'])?>,
	lpn_help_manual: <?=json_encode($ec_lang['lpn_help_manual'])?>,
	lpn_guide_also: <?=json_encode($ec_lang['lpn_guide_also'])?>,
	lpn_guide_how_popup: <?=json_encode($ec_lang['lpn_guide_how_popup'])?>,
	lpn_sm_help: <?=json_encode($ec_lang['lpn_sm_help'])?>,
	lpn_guide_not_shown: <?=json_encode($ec_lang['lpn_guide_not_shown'])?>,
	lpn_guide_box_help: <?=json_encode($ec_lang['lpn_guide_box_help'])?>,
	lpn_guide_contents: <?=json_encode($ec_lang['lpn_guide_contents'])?>,
	lpn_guide_menu_named: <?=json_encode($ec_lang['lpn_guide_menu_named'])?>,
	lpn_guide_group_from: <?=json_encode($ec_lang['lpn_guide_group_from'])?>,
	lpn_guide_box_named: <?=json_encode($ec_lang['lpn_guide_box_named'])?>,
	lpn_guide_text_popup: <?=json_encode($ec_lang['lpn_guide_text_popup'])?>,
	lpn_guide_text_find_popup: <?=json_encode($ec_lang['lpn_guide_text_find_popup'])?>,
	lpn_guide_text_settings_box: <?=json_encode($ec_lang['lpn_guide_text_settings_box'])?>,
	lpn_guide_text_library_box: <?=json_encode($ec_lang['lpn_guide_text_library_box'])?>,
	lpn_guide_text_energy_box: <?=json_encode($ec_lang['lpn_guide_text_energy_box'])?>,
	lpn_guide_text_contour_box: <?=json_encode($ec_lang['lpn_guide_text_contour_box'])?>,
	lpn_guide_text_scncmp_box: <?=json_encode($ec_lang['lpn_guide_text_scncmp_box'])?>,
	lpn_guide_text_rptbox: <?=json_encode($ec_lang['lpn_guide_text_rptbox'])?>,
	lpn_guide_text_status_box: <?=json_encode($ec_lang['lpn_guide_text_status_box'])?>,
	lpn_guide_text_full_box: <?=json_encode($ec_lang['lpn_guide_text_full_box'])?>,
	lpn_guide_text_calib_box: <?=json_encode($ec_lang['lpn_guide_text_calib_box'])?>,
	lpn_guide_text_demands_box: <?=json_encode($ec_lang['lpn_guide_text_demands_box'])?>,
	lpn_guide_text_hotkeys_popup: <?=json_encode($ec_lang['lpn_guide_text_hotkeys_popup'])?>,
	lpn_guide_rail_hide: <?=json_encode($ec_lang['lpn_guide_rail_hide'])?>,
	lpn_guide_rail_show: <?=json_encode($ec_lang['lpn_guide_rail_show'])?>,
	<?php // **THE FIND QUERY'S WORDS IN ENGLISH, ON EVERY PAGE** (Perry's review, 2026-10-07): the
	      // parser accepts the English word for every scope, property and condition beside the
	      // translated one, so a query copied from the Guide or a colleague runs in any language.
	      // findEnglishDefs() reads these. The list is every key the Find word lists read
	      // (findPropDefs() and the label functions it calls); user-guide-find-harness.js holds it
	      // to the code, so a new property key that is missing here fails there. ?>
	findEnglishWords: <?=json_encode(ecEnglishStrings(array(
		'bpn_demand',
		'lpn_prop_label_symbol',
		'lpn_energy_price',
		'lpn_energy_price_pattern',
		'lpn_ff_required',
		'lpn_field_base_demand',
		'lpn_field_closed',
		'lpn_field_dem_follow',
		'lpn_settings_table_yes',
		'lpn_settings_table_no',
		'lpn_field_desc',
		'lpn_field_diameter',
		'lpn_field_easting',
		'lpn_field_easting_abbr',
		'lpn_field_elev',
		'lpn_field_emitter',
		'lpn_field_id',
		'lpn_field_km_short',
		'lpn_field_lat',
		'lpn_field_length',
		'lpn_field_lon',
		'lpn_field_meter_count',
		'lpn_field_meter_demand',
		'lpn_field_meter_lumped',
		'lpn_field_meter_offset',
		'lpn_field_meter_pipe',
		'lpn_field_meter_station',
		'lpn_field_meter_total',
		'lpn_field_northing',
		'lpn_field_northing_abbr',
		'lpn_field_pump_speed',
		'lpn_field_roughness',
		'lpn_field_tag',
		'lpn_field_tank_base_elev',
		'lpn_field_tank_diameter',
		'lpn_field_tank_level',
		'lpn_field_tank_maxlevel',
		'lpn_field_tank_minlevel',
		'lpn_field_tank_minvol',
		'lpn_field_tank_overflow',
		'lpn_field_text_all_zoom',
		'lpn_field_text_size',
		'lpn_field_x',
		'lpn_field_y',
		'lpn_find_op_bottom',
		'lpn_find_op_conn_nolinksource',
		'lpn_find_op_conn_noopen',
		'lpn_find_op_conn_noopensource',
		'lpn_find_op_conn_unlinked',
		'lpn_find_op_contains',
		'lpn_find_op_empty',
		'lpn_find_op_equals',
		'lpn_find_op_gt',
		'lpn_find_op_lt',
		'lpn_find_op_top',
		'lpn_find_prop_connection',
		'lpn_find_prop_demand_desc',
		'lpn_find_q_and',
		'lpn_find_q_or',
		'lpn_find_scope_all',
		'lpn_find_scope_source',
		'lpn_mixing_2comp',
		'lpn_mixing_fifo',
		'lpn_mixing_fraction',
		'lpn_mixing_lifo',
		'lpn_mixing_mixed',
		'lpn_mixing_model',
		'lpn_quality_initial',
		'lpn_quality_msx_species',
		'lpn_quality_named_avg_concentration',
		'lpn_quality_named_concentration',
		'lpn_reaction_bulk',
		'lpn_reaction_wall',
		'lpn_result_avg_concentration',
		'lpn_result_avg_source_share',
		'lpn_result_avg_water_age',
		'lpn_result_concentration',
		'lpn_result_depth',
		'lpn_result_flow',
		'lpn_result_gradient',
		'lpn_field_head',
		'lpn_result_headloss',
		'lpn_result_pressure',
		'lpn_field_head',
		'lpn_result_source_share',
		'lpn_result_status_closed',
		'lpn_result_status_cv',
		'lpn_result_status_open',
		'lpn_result_tank_volume',
		'lpn_result_velocity',
		'lpn_result_water_age',
		'lpn_source_pattern',
		'lpn_source_quality',
		'lpn_source_type',
		'lpn_source_type_concen',
		'lpn_source_type_flowpaced',
		'lpn_source_type_mass',
		'lpn_source_type_none',
		'lpn_source_type_setpoint',
		'lpn_tool_add_junction',
		'lpn_tool_add_meter',
		'lpn_tool_add_pipe',
		'lpn_tool_add_pump',
		'lpn_tool_add_reservoir',
		'lpn_tool_add_tank',
		'lpn_tool_add_text',
		'lpn_tool_add_valve'
	)), JSON_UNESCAPED_UNICODE)?>,
<?php   // The suite's existing legal-link strings, needed here because this page's Help menu and
        // examples gallery carry them instead of a footer. Reused, never re-keyed: the wording must
        // match the identical links on every other page. ?>
	privacy_link: <?=json_encode($ec_lang['privacy_link'])?>,
	terms_link: <?=json_encode($ec_lang['terms_link'])?>,
	consent_settings_link: <?=json_encode($ec_lang['consent_settings_link'])?>,
<?php   // Every example card's title and description, emitted BY PATTERN rather than one line each.
        // The gallery reads them by the key name the manifest gives it, so the set is data, not a
        // fixed list -- adding an example means adding two lang keys and nothing here.
        //
        // The cost of that convenience is that dev/scripts/pageconfig_check.php cannot see these:
        // it matches literal `EngCalcs.pageConfig.<key>` reads, and a bracket lookup is invisible to
        // it. So the guarantee is bought back in the generator instead --
        // generate_examples.php --check fails when an example's lpn_ex_*_title/_desc is missing from
        // lang.ec.en.php, and it is blocking in check_all.sh. Same protection, different tool,
        // because this is the one place on the page where the key set is not known in advance.
        foreach ($ec_lang as $k => $v) {
            if (strpos($k, 'lpn_ex_') !== 0) { continue; }
            echo "\t" . $k . ': ' . json_encode($v) . ",\n";
        } ?>
	lpn_field_text_bold: <?=json_encode($ec_lang['lpn_field_text_bold'])?>,
	lpn_field_text_rotation: <?=json_encode($ec_lang['lpn_field_text_rotation'])?>,
	lpn_field_text_match_pipe: <?=json_encode($ec_lang['lpn_field_text_match_pipe'])?>,
	lpn_field_text_flip: <?=json_encode($ec_lang['lpn_field_text_flip'])?>,
	lpn_field_text_attached: <?=json_encode($ec_lang['lpn_field_text_attached'])?>,
	lpn_field_text_attached_tip: <?=json_encode($ec_lang['lpn_field_text_attached_tip'])?>,
	lpn_field_emitter: <?=json_encode($ec_lang['lpn_field_emitter'])?>,
	lpn_field_emitter_tip: <?=json_encode($ec_lang['lpn_field_emitter_tip'])?>,
	lpn_field_elev: <?=json_encode($ec_lang['lpn_field_elev'])?>,
	lpn_field_head: <?=json_encode($ec_lang['lpn_field_head'])?>,
	lpn_field_head_tip: <?=json_encode($ec_lang['lpn_field_head_tip'])?>,
	lpn_field_tank_base_elev: <?=json_encode($ec_lang['lpn_field_tank_base_elev'])?>,
	lpn_field_tank_base_elev_tip: <?=json_encode($ec_lang['lpn_field_tank_base_elev_tip'])?>,
	lpn_tank_ground_elev_tip: <?=json_encode($ec_lang['lpn_tank_ground_elev_tip'])?>,
	lpn_field_tank_level: <?=json_encode($ec_lang['lpn_field_tank_level'])?>,
	lpn_field_tank_initvol: <?=json_encode($ec_lang['lpn_field_tank_initvol'])?>,
	lpn_field_tank_level_tip: <?=json_encode($ec_lang['lpn_field_tank_level_tip'])?>,
	lpn_field_tank_minlevel: <?=json_encode($ec_lang['lpn_field_tank_minlevel'])?>,
	lpn_field_tank_minlevel_tip: <?=json_encode($ec_lang['lpn_field_tank_minlevel_tip'])?>,
	lpn_field_tank_maxlevel: <?=json_encode($ec_lang['lpn_field_tank_maxlevel'])?>,
	lpn_field_tank_maxlevel_tip: <?=json_encode($ec_lang['lpn_field_tank_maxlevel_tip'])?>,
	lpn_field_tank_diameter: <?=json_encode($ec_lang['lpn_field_tank_diameter'])?>,
	lpn_field_tank_diameter_tip: <?=json_encode($ec_lang['lpn_field_tank_diameter_tip'])?>,
	lpn_field_tank_minvol: <?=json_encode($ec_lang['lpn_field_tank_minvol'])?>,
	lpn_field_tank_minvol_tip: <?=json_encode($ec_lang['lpn_field_tank_minvol_tip'])?>,
	lpn_field_tank_overflow: <?=json_encode($ec_lang['lpn_field_tank_overflow'])?>,
	lpn_field_tank_overflow_tip: <?=json_encode($ec_lang['lpn_field_tank_overflow_tip'])?>,
	lpn_tank_head_tip: <?=json_encode($ec_lang['lpn_tank_head_tip'])?>,
	lpn_field_diameter: <?=json_encode($ec_lang['lpn_field_diameter'])?>,
	lpn_field_valve_type: <?=json_encode($ec_lang['lpn_field_valve_type'])?>,
	lpn_field_valve_type_tip: <?=json_encode($ec_lang['lpn_field_valve_type_tip'])?>,
	lpn_valve_type_tcv: <?=json_encode($ec_lang['lpn_valve_type_tcv'])?>,
	lpn_valve_type_prv: <?=json_encode($ec_lang['lpn_valve_type_prv'])?>,
	lpn_valve_type_psv: <?=json_encode($ec_lang['lpn_valve_type_psv'])?>,
	lpn_valve_type_fcv: <?=json_encode($ec_lang['lpn_valve_type_fcv'])?>,
	lpn_field_valve_setting_pressure: <?=json_encode($ec_lang['lpn_field_valve_setting_pressure'])?>,
	lpn_field_valve_setting_pressure_tip: <?=json_encode($ec_lang['lpn_field_valve_setting_pressure_tip'])?>,
	lpn_field_valve_setting_flow: <?=json_encode($ec_lang['lpn_field_valve_setting_flow'])?>,
	lpn_field_valve_setting_flow_tip: <?=json_encode($ec_lang['lpn_field_valve_setting_flow_tip'])?>,
	lpn_field_valve_setting: <?=json_encode($ec_lang['lpn_field_valve_setting'])?>,
	lpn_field_valve_setting_loss: <?=json_encode($ec_lang['lpn_field_valve_setting_loss'])?>,
	lpn_field_valve_setting_loss_tip: <?=json_encode($ec_lang['lpn_field_valve_setting_loss_tip'])?>,
	lpn_field_valve_diameter_tip: <?=json_encode($ec_lang['lpn_field_valve_diameter_tip'])?>,
	lpn_field_valve_km_tip: <?=json_encode($ec_lang['lpn_field_valve_km_tip'])?>,
	lpn_demand_tip: <?=json_encode($ec_lang['lpn_demand_tip'])?>,
	lpn_field_roughness: <?=json_encode($ec_lang['lpn_field_roughness'])?>,
	lpn_field_roughness_tip: <?=json_encode($ec_lang['lpn_field_roughness_tip'])?>,
	// The reference table for the roughness a user is typing, chosen by the friction method --
	// a Manning user sent to a Hazen-Williams C table is worse off than with no link at all.
	// The addresses themselves live in lib/References.lib.php, which every page that links one
	// of these tables now reads from (Task 500). The KEYS here are the pageConfig contract.
	lpn_roughness_urls: <?=json_encode(ecRefRoughnessUrls())?>,
	lpn_field_length: <?=json_encode($ec_lang['lpn_field_length'])?>,
	lpn_field_length_slope_tip: <?=json_encode($ec_lang['lpn_field_length_slope_tip'])?>,
	lpn_field_from: <?=json_encode($ec_lang['lpn_field_from'])?>,
	lpn_link_end_unknown: <?=json_encode($ec_lang['lpn_link_end_unknown'])?>,
	lpn_link_end_same: <?=json_encode($ec_lang['lpn_link_end_same'])?>,
	lpn_split_pipe_ask: <?=json_encode($ec_lang['lpn_split_pipe_ask'])?>,
	lpn_snap_vertex: <?=json_encode($ec_lang['lpn_snap_vertex'])?>,
	lpn_snap_node_on_node: <?=json_encode($ec_lang['lpn_snap_node_on_node'])?>,
	lpn_snap_moved_on_node: <?=json_encode($ec_lang['lpn_snap_moved_on_node'])?>,
	lpn_snap_shape_point: <?=json_encode($ec_lang['lpn_snap_shape_point'])?>,
	lpn_field_to: <?=json_encode($ec_lang['lpn_field_to'])?>,
	// The minor-loss table, the same one mphl, hw, dw, mhp, bpn and ip all link to. One URL rather
	// than three: k is one quantity whatever friction method carries the pipe alongside it. The
	// address is in lib/References.lib.php.
	lpn_km_url: <?=json_encode(ecRefUrl('minor_loss_k'))?>,
	lpn_field_km: <?=json_encode($ec_lang['lpn_field_km'])?>,
	lpn_field_km_short: <?=json_encode($ec_lang['lpn_field_km_short'])?>,
	lpn_field_auto_length: <?=json_encode($ec_lang['lpn_field_auto_length'])?>,
	lpn_field_auto_length_tip: <?=json_encode($ec_lang['lpn_field_auto_length_tip'])?>,
	lpn_prop_label_unit: <?=json_encode($ec_lang['lpn_prop_label_unit'])?>,
	lpn_prop_label_symbol_unit: <?=json_encode($ec_lang['lpn_prop_label_symbol_unit'])?>,
	lpn_prop_label_symbol: <?=json_encode($ec_lang['lpn_prop_label_symbol'])?>,
	lpn_edit_pipetypes: <?=json_encode($ec_lang['lpn_edit_pipetypes'])?>,
	lpn_edit_fittings: <?=json_encode($ec_lang['lpn_edit_fittings'])?>,
	lpn_edit_curves: <?=json_encode($ec_lang['lpn_edit_curves'])?>,
	lpn_field_tank_level_short: <?=json_encode($ec_lang['lpn_field_tank_level_short'])?>,
	lpn_field_tank_minlevel_short: <?=json_encode($ec_lang['lpn_field_tank_minlevel_short'])?>,
	lpn_field_tank_maxlevel_short: <?=json_encode($ec_lang['lpn_field_tank_maxlevel_short'])?>,
	lpn_field_active_short: <?=json_encode($ec_lang['lpn_field_active_short'])?>,
	lpn_field_cv_short: <?=json_encode($ec_lang['lpn_field_cv_short'])?>,
	lpn_field_km_short_tip: <?=json_encode($ec_lang['lpn_field_km_short_tip'])?>,
	lpn_field_km_fittings_tip: <?=json_encode($ec_lang['lpn_field_km_fittings_tip'])?>,
	lpn_field_valve_km_short_tip: <?=json_encode($ec_lang['lpn_field_valve_km_short_tip'])?>,
	lpn_reaction_bulk_pipe_tip: <?=json_encode($ec_lang['lpn_reaction_bulk_pipe_tip'])?>,
	lpn_reaction_wall_pipe_tip: <?=json_encode($ec_lang['lpn_reaction_wall_pipe_tip'])?>,
	lpn_reaction_tank_short_tip: <?=json_encode($ec_lang['lpn_reaction_tank_short_tip'])?>,
	lpn_field_tank_level_short_tip: <?=json_encode($ec_lang['lpn_field_tank_level_short_tip'])?>,
	lpn_field_tank_minlevel_short_tip: <?=json_encode($ec_lang['lpn_field_tank_minlevel_short_tip'])?>,
	lpn_field_tank_maxlevel_short_tip: <?=json_encode($ec_lang['lpn_field_tank_maxlevel_short_tip'])?>,
	lpn_method_switch_confirm: <?=json_encode($ec_lang['lpn_method_switch_confirm'])?>,
	<?php // Borrowed for the roughness field, whose meaning follows the friction method (Task 271):
	      // bpn_roughness_tip names Manning n, Hazen-Williams C and Darcy-Weisbach e in one
	      // already-translated string, so the switchable field costs no new key. ?>
	bpn_roughness_tip: <?=json_encode($ec_lang['bpn_roughness_tip'])?>,
	lpn_field_closed: <?=json_encode($ec_lang['lpn_field_closed'])?>,
	lpn_field_closed_tip: <?=json_encode($ec_lang['lpn_field_closed_tip'])?>,
	lpn_field_cv_tip: <?=json_encode($ec_lang['lpn_field_cv_tip'])?>,
	lpn_field_x: <?=json_encode($ec_lang['lpn_field_x'])?>,
	lpn_field_y: <?=json_encode($ec_lang['lpn_field_y'])?>,
	lpn_field_text_size: <?=json_encode($ec_lang['lpn_field_text_size'])?>,
	lpn_field_text_all_zoom: <?=json_encode($ec_lang['lpn_field_text_all_zoom'])?>,
	lpn_field_text_all_zoom_tip: <?=json_encode($ec_lang['lpn_field_text_all_zoom_tip'])?>,
	lpn_tool_labels: <?=json_encode($ec_lang['lpn_tool_labels'])?>,
	lpn_labels_heading_node: <?=json_encode($ec_lang['lpn_labels_heading_node'])?>,
	lpn_labels_heading_link: <?=json_encode($ec_lang['lpn_labels_heading_link'])?>,
	lpn_labels_customer_note: <?=json_encode($ec_lang['lpn_labels_customer_note'])?>,
	lpn_labels_customer_width_tip: <?=json_encode($ec_lang['lpn_labels_customer_width_tip'])?>,
	lpn_settings_label_use_view: <?=json_encode($ec_lang['lpn_settings_label_use_view'])?>,
	lpn_settings_apply_to_all: <?=json_encode($ec_lang['lpn_settings_apply_to_all'])?>,
	lpn_settings_apply_to_all_tip: <?=json_encode($ec_lang['lpn_settings_apply_to_all_tip'])?>,
	lpn_confirm_apply_prefix: <?=json_encode($ec_lang['lpn_confirm_apply_prefix'])?>,
	lpn_prefix_applied: <?=json_encode($ec_lang['lpn_prefix_applied'])?>,
	lpn_labels_suffix_gradient_tip: <?=json_encode($ec_lang['lpn_labels_suffix_gradient_tip'])?>,
	lpn_labels_separator: <?=json_encode($ec_lang['lpn_labels_separator'])?>,
	lpn_labels_separator_tip: <?=json_encode($ec_lang['lpn_labels_separator_tip'])?>,
	lpn_labels_priority: <?=json_encode($ec_lang['lpn_labels_priority'])?>,
	lpn_labels_col_before: <?=json_encode($ec_lang['lpn_labels_col_before'])?>,
	lpn_labels_col_after: <?=json_encode($ec_lang['lpn_labels_col_after'])?>,
	lpn_labels_col_decimals: <?=json_encode($ec_lang['lpn_labels_col_decimals'])?>,
	lpn_labels_col_decimals_example: <?=json_encode($ec_lang['lpn_labels_col_decimals_example'])?>,
<?php // **A KEY THAT WAS TRANSLATED INTO ALL 26 AND NEVER REACHED THE PAGE.** The Labels panel read
      // `pc.lpn_labels_col_drop` and this line was not here, so the heading fell through to its
      // English fallback in every language while `lang.ec.es.php` had carried "Descarte" all along.
      // Found 2026-08-28 by diffing every `pc.<key>` read in js/looped-network.js against the keys
      // this block supplies -- which is a check nothing performs: pageconfig_check.php matches
      // literal `EngCalcs.pageConfig.<key>` reads, and this whole file's JS reads through the
      // one-letter alias `pc`, so every one of the 838 keys here is invisible to it. That gap is
      // ROADMAP Task 322's survey material, and it is the reason this was found by hand. ?>
	lpn_labels_col_drop: <?=json_encode($ec_lang['lpn_labels_col_drop'])?>,
	// R-326..R-334: the Show column, the Use units tick, the customer Drop tip, the Initial status row.
	lpn_labels_show_tip: <?=json_encode($ec_lang['lpn_labels_show_tip'])?>,
	lpn_labels_use_units: <?=json_encode($ec_lang['lpn_labels_use_units'])?>,
	lpn_labels_use_units_tip: <?=json_encode($ec_lang['lpn_labels_use_units_tip'])?>,
	lpn_labels_init_status: <?=json_encode($ec_lang['lpn_labels_init_status'])?>,
	lpn_labels_priority_node_tip: <?=json_encode($ec_lang['lpn_labels_priority_node_tip'])?>,
	lpn_field_id: <?=json_encode($ec_lang['lpn_field_id'])?>,
	lpn_pump_curve_source: <?=json_encode($ec_lang['lpn_pump_curve_source'])?>,
	lpn_pump_curve_source_tip: <?=json_encode($ec_lang['lpn_pump_curve_source_tip'])?>,
	lpn_curve_none: <?=json_encode($ec_lang['lpn_curve_none'])?>,
	lpn_curve_kind_head: <?=json_encode($ec_lang['lpn_curve_kind_head'])?>,
	lpn_curve_kind_effic: <?=json_encode($ec_lang['lpn_curve_kind_effic'])?>,
	lpn_curve_kind_headloss: <?=json_encode($ec_lang['lpn_curve_kind_headloss'])?>,
	lpn_curve_kind_volume: <?=json_encode($ec_lang['lpn_curve_kind_volume'])?>,
	lpn_curve_kind_generic: <?=json_encode($ec_lang['lpn_curve_kind_generic'])?>,
	lpn_curve_volume_col: <?=json_encode($ec_lang['lpn_curve_volume_col'])?>,
	lpn_field_desc: <?=json_encode($ec_lang['lpn_field_desc'])?>,
	lpn_field_tag: <?=json_encode($ec_lang['lpn_field_tag'])?>,
	lpn_field_tag_tip: <?=json_encode($ec_lang['lpn_field_tag_tip'])?>,
	lpn_pump_effic_curve: <?=json_encode($ec_lang['lpn_pump_effic_curve'])?>,
	lpn_pump_effic_curve_tip: <?=json_encode($ec_lang['lpn_pump_effic_curve_tip'])?>,
	lpn_pump_effic_col: <?=json_encode($ec_lang['lpn_pump_effic_col'])?>,
	lpn_pump_effic_global: <?=json_encode($ec_lang['lpn_pump_effic_global'])?>,
	lpn_pump_effic_unstated: <?=json_encode($ec_lang['lpn_pump_effic_unstated'])?>,
	lpn_mode_select: <?=json_encode($ec_lang['lpn_mode_select'])?>,
	lpn_mode_delete: <?=json_encode($ec_lang['lpn_mode_delete'])?>,
	lpn_mode_vertices: <?=json_encode($ec_lang['lpn_mode_vertices'])?>,
	lpn_mode_zoom_window: <?=json_encode($ec_lang['lpn_mode_zoom_window'])?>,
	lpn_select_first: <?=json_encode($ec_lang['lpn_select_first'])?>,
	lpn_mode_add_junction: <?=json_encode($ec_lang['lpn_mode_add_junction'])?>,
	lpn_mode_add_reservoir: <?=json_encode($ec_lang['lpn_mode_add_reservoir'])?>,
	lpn_mode_add_tank: <?=json_encode($ec_lang['lpn_mode_add_tank'])?>,
	lpn_mode_add_pipe: <?=json_encode($ec_lang['lpn_mode_add_pipe'])?>,
	lpn_mode_add_pump: <?=json_encode($ec_lang['lpn_mode_add_pump'])?>,
	lpn_mode_add_valve: <?=json_encode($ec_lang['lpn_mode_add_valve'])?>,
	lpn_mode_add_text: <?=json_encode($ec_lang['lpn_mode_add_text'])?>,
	lpn_mode_add_chain: <?=json_encode($ec_lang['lpn_mode_add_chain'])?>,
	lpn_mode_add_shape: <?=json_encode($ec_lang['lpn_mode_add_shape'])?>,
	lpn_tip_select: <?=json_encode($ec_lang['lpn_tip_select'])?>,
	bpn_demand: <?=json_encode($ec_lang['bpn_demand'])?>,
	bpn_method: <?=json_encode($ec_lang['bpn_method'])?>,
	bpn_method_hw: <?=json_encode($ec_lang['bpn_method_hw'])?>,
	bpn_method_dw: <?=json_encode($ec_lang['bpn_method_dw'])?>,
	bpn_method_manning: <?=json_encode($ec_lang['bpn_method_manning'])?>,
	<?php // Annotations on the example network (Task 254). Composed ENTIRELY from strings that
	      // already exist and are already translated, per Tom 2026-08-09 ("to minimize translation
	      // load, we can compose it from existing lang strings") -- menu_brand is suite chrome and
	      // so is translated in all 26 languages; bpn_p_min belongs to the sibling branched-network
	      // calculator and is translated wherever lpn_ is. Neither adds a single key to translate. ?>
	menu_brand: <?=json_encode($ec_lang['menu_brand'])?>,
	lpn_main_menu: <?=json_encode($ec_lang['lpn_main_menu'])?>,
	<?php // The browser-tab title's unit disclosure (ROADMAP Task 265). calc_units_us/si are suite
	      // chrome and already translated everywhere; lpn_title_units carries the {units} placeholder
	      // so a language decides its own word order rather than having "US" + "Units" concatenated
	      // for it at render time -- CLAUDE.md forbids composing a label from fragments. ?>
	calc_units_us: <?=json_encode($ec_lang['calc_units_us'])?>,
	calc_units_si: <?=json_encode($ec_lang['calc_units_si'])?>,
	lpn_title_units: <?=json_encode($ec_lang['lpn_title_units'])?>,
	bpn_p_min: <?=json_encode($ec_lang['bpn_p_min'])?>,
	lpn_id_invalid: <?=json_encode($ec_lang['lpn_id_invalid'])?>,
	lpn_id_taken: <?=json_encode($ec_lang['lpn_id_taken'])?>,
	lpn_diag_no_fixed_head: <?=json_encode($ec_lang['lpn_diag_no_fixed_head'])?>,
	lpn_diag_dangling_link: <?=json_encode($ec_lang['lpn_diag_dangling_link'])?>,
	lpn_diag_unreachable: <?=json_encode($ec_lang['lpn_diag_unreachable'])?>,
	lpn_omitted_note: <?=json_encode($ec_lang['lpn_omitted_note'])?>,
	lpn_roughness_method_note: <?=json_encode($ec_lang['lpn_roughness_method_note'])?>,
	lpn_engine_fetching: <?=json_encode($ec_lang['lpn_engine_fetching'])?>,
	lpn_engine_ready: <?=json_encode($ec_lang['lpn_engine_ready'])?>,
	lpn_engine_unavailable: <?=json_encode($ec_lang['lpn_engine_unavailable'])?>,
	lpn_engine_unavailable_why: <?=json_encode($ec_lang['lpn_engine_unavailable_why'])?>,
<?php   // The Task 608 pair: the wait a reader is currently in, and the one failure a background
        // fetch is entitled to report, because without the engine this network has no answers. ?>
	lpn_engine_needed_loading: <?=json_encode($ec_lang['lpn_engine_needed_loading'])?>,
	lpn_engine_needed_failed: <?=json_encode($ec_lang['lpn_engine_needed_failed'])?>,
	lpn_engine_needed_failed_why: <?=json_encode($ec_lang['lpn_engine_needed_failed_why'])?>,
	lpn_engine_wait: <?=json_encode($ec_lang['lpn_engine_wait'])?>,
	lpn_engine_wait_pct: <?=json_encode($ec_lang['lpn_engine_wait_pct'])?>,
	lpn_engine_wait_bytes: <?=json_encode($ec_lang['lpn_engine_wait_bytes'])?>,
	lpn_diag_valve_on_fixed_head: <?=json_encode($ec_lang['lpn_diag_valve_on_fixed_head'])?>,
	lpn_settings_default_is: <?=json_encode($ec_lang['lpn_settings_default_is'])?>,
	lpn_diag_not_converged: <?=json_encode($ec_lang['lpn_diag_not_converged'])?>,
	lpn_diag_not_converged_drawn: <?=json_encode($ec_lang['lpn_diag_not_converged_drawn'])?>,
	lpn_diag_not_converged_trials: <?=json_encode($ec_lang['lpn_diag_not_converged_trials'])?>,
	lpn_diag_not_converged_error: <?=json_encode($ec_lang['lpn_diag_not_converged_error'])?>,
	lpn_result_head_tip: <?=json_encode($ec_lang['lpn_result_head_tip'])?>,
	lpn_result_depth: <?=json_encode($ec_lang['lpn_result_depth'])?>,
	lpn_result_depth_tip: <?=json_encode($ec_lang['lpn_result_depth_tip'])?>,
	lpn_result_tank_volume: <?=json_encode($ec_lang['lpn_result_tank_volume'])?>,
	lpn_result_tank_volume_tip: <?=json_encode($ec_lang['lpn_result_tank_volume_tip'])?>,
	lpn_result_pressure: <?=json_encode($ec_lang['lpn_result_pressure'])?>,
	lpn_result_flow: <?=json_encode($ec_lang['lpn_result_flow'])?>,
	lpn_result_velocity: <?=json_encode($ec_lang['lpn_result_velocity'])?>,
	lpn_result_headloss: <?=json_encode($ec_lang['lpn_result_headloss'])?>,
	lpn_result_gradient: <?=json_encode($ec_lang['lpn_result_gradient'])?>,
	lpn_result_gradient_tip: <?=json_encode($ec_lang['lpn_result_gradient_tip'])?>,
	lpn_result_water_age: <?=json_encode($ec_lang['lpn_result_water_age'])?>,
	lpn_result_water_age_tip: <?=json_encode($ec_lang['lpn_result_water_age_tip'])?>,
	lpn_result_source_share: <?=json_encode($ec_lang['lpn_result_source_share'])?>,
	lpn_result_source_share_tip: <?=json_encode($ec_lang['lpn_result_source_share_tip'])?>,
	lpn_result_avg_water_age: <?=json_encode($ec_lang['lpn_result_avg_water_age'])?>,
	lpn_result_avg_source_share: <?=json_encode($ec_lang['lpn_result_avg_source_share'])?>,
	lpn_result_avg_concentration: <?=json_encode($ec_lang['lpn_result_avg_concentration'])?>,
	lpn_result_friction_factor: <?=json_encode($ec_lang['lpn_result_friction_factor'])?>,
	lpn_result_reaction_rate: <?=json_encode($ec_lang['lpn_result_reaction_rate'])?>,
	lpn_result_status: <?=json_encode($ec_lang['lpn_result_status'])?>,
	lpn_result_status_open: <?=json_encode($ec_lang['lpn_result_status_open'])?>,
	lpn_result_status_closed: <?=json_encode($ec_lang['lpn_result_status_closed'])?>,
	lpn_result_status_cv: <?=json_encode($ec_lang['lpn_result_status_cv'])?>,
	lpn_settings_quality: <?=json_encode($ec_lang['lpn_settings_quality'])?>,
	lpn_settings_quality_track: <?=json_encode($ec_lang['lpn_settings_quality_track'])?>,
	lpn_settings_quality_track_tip: <?=json_encode($ec_lang['lpn_settings_quality_track_tip'])?>,
	lpn_settings_quality_source: <?=json_encode($ec_lang['lpn_settings_quality_source'])?>,
	lpn_settings_quality_source_tip: <?=json_encode($ec_lang['lpn_settings_quality_source_tip'])?>,
	lpn_quality_none: <?=json_encode($ec_lang['lpn_quality_none'])?>,
	lpn_quality_trace: <?=json_encode($ec_lang['lpn_quality_trace'])?>,
	lpn_quality_chemical: <?=json_encode($ec_lang['lpn_quality_chemical'])?>,
	lpn_quality_needs_run: <?=json_encode($ec_lang['lpn_quality_needs_run'])?>,
	lpn_quality_chemical_name: <?=json_encode($ec_lang['lpn_quality_chemical_name'])?>,
	lpn_quality_chemical_name_tip: <?=json_encode($ec_lang['lpn_quality_chemical_name_tip'])?>,
	lpn_quality_mass_units: <?=json_encode($ec_lang['lpn_quality_mass_units'])?>,
	lpn_quality_mass_units_tip: <?=json_encode($ec_lang['lpn_quality_mass_units_tip'])?>,
	lpn_quality_unit_ug: <?=json_encode($ec_lang['lpn_quality_unit_ug'])?>,
	lpn_quality_tolerance: <?=json_encode($ec_lang['lpn_quality_tolerance'])?>,
	lpn_quality_tolerance_tip: <?=json_encode($ec_lang['lpn_quality_tolerance_tip'])?>,
	lpn_quality_diffusivity: <?=json_encode($ec_lang['lpn_quality_diffusivity'])?>,
	lpn_quality_diffusivity_tip: <?=json_encode($ec_lang['lpn_quality_diffusivity_tip'])?>,
	lpn_quality_named_concentration: <?=json_encode($ec_lang['lpn_quality_named_concentration'])?>,
	lpn_quality_named_avg_concentration: <?=json_encode($ec_lang['lpn_quality_named_avg_concentration'])?>,
	lpn_quality_initial: <?=json_encode($ec_lang['lpn_quality_initial'])?>,
	lpn_quality_initial_tip: <?=json_encode($ec_lang['lpn_quality_initial_tip'])?>,
	lpn_result_concentration: <?=json_encode($ec_lang['lpn_result_concentration'])?>,
	lpn_result_concentration_tip: <?=json_encode($ec_lang['lpn_result_concentration_tip'])?>,
	lpn_source_type: <?=json_encode($ec_lang['lpn_source_type'])?>,
	lpn_source_type_tip: <?=json_encode($ec_lang['lpn_source_type_tip'])?>,
	lpn_source_type_none: <?=json_encode($ec_lang['lpn_source_type_none'])?>,
	lpn_source_type_concen: <?=json_encode($ec_lang['lpn_source_type_concen'])?>,
	lpn_source_type_mass: <?=json_encode($ec_lang['lpn_source_type_mass'])?>,
	lpn_source_type_setpoint: <?=json_encode($ec_lang['lpn_source_type_setpoint'])?>,
	lpn_source_type_flowpaced: <?=json_encode($ec_lang['lpn_source_type_flowpaced'])?>,
	lpn_source_quality: <?=json_encode($ec_lang['lpn_source_quality'])?>,
	lpn_source_quality_tip: <?=json_encode($ec_lang['lpn_source_quality_tip'])?>,
	lpn_source_pattern: <?=json_encode($ec_lang['lpn_source_pattern'])?>,
	lpn_source_pattern_tip: <?=json_encode($ec_lang['lpn_source_pattern_tip'])?>,
	lpn_mixing_model: <?=json_encode($ec_lang['lpn_mixing_model'])?>,
	lpn_mixing_model_tip: <?=json_encode($ec_lang['lpn_mixing_model_tip'])?>,
	lpn_mixing_mixed: <?=json_encode($ec_lang['lpn_mixing_mixed'])?>,
	lpn_mixing_2comp: <?=json_encode($ec_lang['lpn_mixing_2comp'])?>,
	lpn_mixing_fifo: <?=json_encode($ec_lang['lpn_mixing_fifo'])?>,
	lpn_mixing_lifo: <?=json_encode($ec_lang['lpn_mixing_lifo'])?>,
	lpn_mixing_fraction: <?=json_encode($ec_lang['lpn_mixing_fraction'])?>,
	lpn_mixing_fraction_tip: <?=json_encode($ec_lang['lpn_mixing_fraction_tip'])?>,
	lpn_reaction_bulk: <?=json_encode($ec_lang['lpn_reaction_bulk'])?>,
	lpn_reaction_bulk_tip: <?=json_encode($ec_lang['lpn_reaction_bulk_tip'])?>,
	lpn_reaction_wall: <?=json_encode($ec_lang['lpn_reaction_wall'])?>,
	lpn_reaction_wall_tip: <?=json_encode($ec_lang['lpn_reaction_wall_tip'])?>,
	lpn_reaction_order_bulk: <?=json_encode($ec_lang['lpn_reaction_order_bulk'])?>,
	lpn_reaction_order_bulk_tip: <?=json_encode($ec_lang['lpn_reaction_order_bulk_tip'])?>,
	lpn_reaction_order_tank: <?=json_encode($ec_lang['lpn_reaction_order_tank'])?>,
	lpn_reaction_order_tank_tip: <?=json_encode($ec_lang['lpn_reaction_order_tank_tip'])?>,
	lpn_reaction_order_wall: <?=json_encode($ec_lang['lpn_reaction_order_wall'])?>,
	lpn_reaction_order_wall_tip: <?=json_encode($ec_lang['lpn_reaction_order_wall_tip'])?>,
	lpn_reaction_order_zero: <?=json_encode($ec_lang['lpn_reaction_order_zero'])?>,
	lpn_reaction_order_first: <?=json_encode($ec_lang['lpn_reaction_order_first'])?>,
	lpn_reaction_limiting: <?=json_encode($ec_lang['lpn_reaction_limiting'])?>,
	lpn_reaction_limiting_tip: <?=json_encode($ec_lang['lpn_reaction_limiting_tip'])?>,
	lpn_reaction_rough_corr: <?=json_encode($ec_lang['lpn_reaction_rough_corr'])?>,
	lpn_reaction_rough_corr_tip: <?=json_encode($ec_lang['lpn_reaction_rough_corr_tip'])?>,
	lpn_reaction_pipe_tip: <?=json_encode($ec_lang['lpn_reaction_pipe_tip'])?>,
	lpn_reaction_tank_tip: <?=json_encode($ec_lang['lpn_reaction_tank_tip'])?>,
	lpn_reaction_bulk_short: <?=json_encode($ec_lang['lpn_reaction_bulk_short'])?>,
	lpn_reaction_wall_short: <?=json_encode($ec_lang['lpn_reaction_wall_short'])?>,
	lpn_reaction_tank_short: <?=json_encode($ec_lang['lpn_reaction_tank_short'])?>,
	lpn_reaction_per_day: <?=json_encode($ec_lang['lpn_reaction_per_day'])?>,
	lpn_reaction_day: <?=json_encode($ec_lang['lpn_reaction_day'])?>,
	lpn_reaction_note: <?=json_encode($ec_lang['lpn_reaction_note'])?>,
	lpn_scncmp_title: <?=json_encode($ec_lang['lpn_scncmp_title'])?>,
	lpn_scncmp_menu_tip: <?=json_encode($ec_lang['lpn_scncmp_menu_tip'])?>,
	lpn_scncmp_running: <?=json_encode($ec_lang['lpn_scncmp_running'])?>,
	lpn_scncmp_empty: <?=json_encode($ec_lang['lpn_scncmp_empty'])?>,
	lpn_scncmp_col_maxvelocity: <?=json_encode($ec_lang['lpn_scncmp_col_maxvelocity'])?>,
	lpn_scncmp_same: <?=json_encode($ec_lang['lpn_scncmp_same'])?>,
	lpn_scncmp_period_note: <?=json_encode($ec_lang['lpn_scncmp_period_note'])?>,
	lpn_scncmp_current: <?=json_encode($ec_lang['lpn_scncmp_current'])?>,
	lpn_scncmp_note: <?=json_encode($ec_lang['lpn_scncmp_note'])?>,
	lpn_scncmp_progress: <?=json_encode($ec_lang['lpn_scncmp_progress'])?>,
	lpn_scncmp_stopped: <?=json_encode($ec_lang['lpn_scncmp_stopped'])?>,
	lpn_scnres_title: <?=json_encode($ec_lang['lpn_scnres_title'])?>,
	lpn_scnres_col: <?=json_encode($ec_lang['lpn_scnres_col'])?>,
	lpn_scnres_none: <?=json_encode($ec_lang['lpn_scnres_none'])?>,
	lpn_scnres_empty: <?=json_encode($ec_lang['lpn_scnres_empty'])?>,
	lpn_scnres_time_note: <?=json_encode($ec_lang['lpn_scnres_time_note'])?>,
	lpn_scnres_at_time: <?=json_encode($ec_lang['lpn_scnres_at_time'])?>,
	lpn_scnres_steady: <?=json_encode($ec_lang['lpn_scnres_steady'])?>,
	lpn_scnres_not_converged: <?=json_encode($ec_lang['lpn_scnres_not_converged'])?>,
	lpn_scnres_not_converged_note: <?=json_encode($ec_lang['lpn_scnres_not_converged_note'])?>,
	lpn_scnres_failed: <?=json_encode($ec_lang['lpn_scnres_failed'])?>,
	lpn_scnres_flow_tip: <?=json_encode($ec_lang['lpn_scnres_flow_tip'])?>,
	lpn_scnres_stale: <?=json_encode($ec_lang['lpn_scnres_stale'])?>,
	lpn_reports_menu: <?=json_encode($ec_lang['lpn_reports_menu'])?>,
	lpn_reports_epanet: <?=json_encode($ec_lang['lpn_reports_epanet'])?>,
	lpn_reports_status: <?=json_encode($ec_lang['lpn_reports_status'])?>,
	lpn_reports_status_tip: <?=json_encode($ec_lang['lpn_reports_status_tip'])?>,
	lpn_status_title: <?=json_encode($ec_lang['lpn_status_title'])?>,
	lpn_status_needs_run: <?=json_encode($ec_lang['lpn_status_needs_run'])?>,
	lpn_status_empty: <?=json_encode($ec_lang['lpn_status_empty'])?>,
	lpn_status_col_event: <?=json_encode($ec_lang['lpn_status_col_event'])?>,
	lpn_status_opened: <?=json_encode($ec_lang['lpn_status_opened'])?>,
	lpn_status_closed: <?=json_encode($ec_lang['lpn_status_closed'])?>,
	lpn_status_filling: <?=json_encode($ec_lang['lpn_status_filling'])?>,
	lpn_status_emptying: <?=json_encode($ec_lang['lpn_status_emptying'])?>,
	lpn_status_full: <?=json_encode($ec_lang['lpn_status_full'])?>,
	lpn_status_dry: <?=json_encode($ec_lang['lpn_status_dry'])?>,
	lpn_status_no_converge: <?=json_encode($ec_lang['lpn_status_no_converge'])?>,
	lpn_status_note: <?=json_encode($ec_lang['lpn_status_note'])?>,
	lpn_reports_full: <?=json_encode($ec_lang['lpn_reports_full'])?>,
	lpn_reports_full_tip: <?=json_encode($ec_lang['lpn_reports_full_tip'])?>,
	lpn_full_title: <?=json_encode($ec_lang['lpn_full_title'])?>,
	lpn_full_needs_run: <?=json_encode($ec_lang['lpn_full_needs_run'])?>,
	lpn_full_note: <?=json_encode($ec_lang['lpn_full_note'])?>,
	lpn_full_download_csv: <?=json_encode($ec_lang['lpn_full_download_csv'])?>,
	lpn_full_print: <?=json_encode($ec_lang['lpn_full_print'])?>,
	lpn_calib_title: <?=json_encode($ec_lang['lpn_calib_title'])?>,
	lpn_report_copy_html: <?=json_encode($ec_lang['lpn_report_copy_html'])?>,
	lpn_report_copy_html_tip: <?=json_encode($ec_lang['lpn_report_copy_html_tip'])?>,
	lpn_full_col_time: <?=json_encode($ec_lang['lpn_full_col_time'])?>,
	lpn_full_col_type: <?=json_encode($ec_lang['lpn_full_col_type'])?>,
	lpn_heading_unit: <?=json_encode($ec_lang['lpn_heading_unit'])?>,
	lpn_result_concentration_short: <?=json_encode($ec_lang['lpn_result_concentration_short'])?>,
	lpn_quality_named_concentration_short: <?=json_encode($ec_lang['lpn_quality_named_concentration_short'])?>,
	lpn_full_row_count: <?=json_encode($ec_lang['lpn_full_row_count'])?>,
	lpn_full_step_label: <?=json_encode($ec_lang['lpn_full_step_label'])?>,
<?php // The Calibration report (ROADMAP Task 601). ?>
	lpn_reports_calib: <?=json_encode($ec_lang['lpn_reports_calib'])?>,
	lpn_reports_calib_tip: <?=json_encode($ec_lang['lpn_reports_calib_tip'])?>,
	lpn_calib_param: <?=json_encode($ec_lang['lpn_calib_param'])?>,
	lpn_calib_param_tip: <?=json_encode($ec_lang['lpn_calib_param_tip'])?>,
	lpn_calib_load: <?=json_encode($ec_lang['lpn_calib_load'])?>,
	lpn_calib_load_tip: <?=json_encode($ec_lang['lpn_calib_load_tip'])?>,
	lpn_calib_none: <?=json_encode($ec_lang['lpn_calib_none'])?>,
	lpn_calib_session: <?=json_encode($ec_lang['lpn_calib_session'])?>,
	lpn_calib_file: <?=json_encode($ec_lang['lpn_calib_file'])?>,
	lpn_calib_units: <?=json_encode($ec_lang['lpn_calib_units'])?>,
	lpn_calib_missing: <?=json_encode($ec_lang['lpn_calib_missing'])?>,
	lpn_calib_missing_count: <?=json_encode($ec_lang['lpn_calib_missing_count'])?>,
	lpn_calib_bad_lines: <?=json_encode($ec_lang['lpn_calib_bad_lines'])?>,
	lpn_calib_outside: <?=json_encode($ec_lang['lpn_calib_outside'])?>,
	lpn_calib_no_value: <?=json_encode($ec_lang['lpn_calib_no_value'])?>,
	lpn_calib_single: <?=json_encode($ec_lang['lpn_calib_single'])?>,
	lpn_calib_needs_run: <?=json_encode($ec_lang['lpn_calib_needs_run'])?>,
	lpn_calib_no_pairs: <?=json_encode($ec_lang['lpn_calib_no_pairs'])?>,
	lpn_calib_tab_stats: <?=json_encode($ec_lang['lpn_calib_tab_stats'])?>,
	lpn_calib_tab_corr: <?=json_encode($ec_lang['lpn_calib_tab_corr'])?>,
	lpn_calib_tab_means: <?=json_encode($ec_lang['lpn_calib_tab_means'])?>,
	lpn_calib_col_location: <?=json_encode($ec_lang['lpn_calib_col_location'])?>,
	lpn_calib_col_n: <?=json_encode($ec_lang['lpn_calib_col_n'])?>,
	lpn_calib_col_obs_mean: <?=json_encode($ec_lang['lpn_calib_col_obs_mean'])?>,
	lpn_calib_col_sim_mean: <?=json_encode($ec_lang['lpn_calib_col_sim_mean'])?>,
	lpn_calib_col_mean_err: <?=json_encode($ec_lang['lpn_calib_col_mean_err'])?>,
	lpn_calib_col_mean_err_tip: <?=json_encode($ec_lang['lpn_calib_col_mean_err_tip'])?>,
	lpn_calib_col_rms_err: <?=json_encode($ec_lang['lpn_calib_col_rms_err'])?>,
	lpn_calib_col_rms_err_tip: <?=json_encode($ec_lang['lpn_calib_col_rms_err_tip'])?>,
	lpn_calib_network: <?=json_encode($ec_lang['lpn_calib_network'])?>,
	lpn_calib_corr_means: <?=json_encode($ec_lang['lpn_calib_corr_means'])?>,
	lpn_calib_corr_none: <?=json_encode($ec_lang['lpn_calib_corr_none'])?>,
	lpn_calib_axis_obs: <?=json_encode($ec_lang['lpn_calib_axis_obs'])?>,
	lpn_calib_axis_sim: <?=json_encode($ec_lang['lpn_calib_axis_sim'])?>,
	lpn_calib_observed: <?=json_encode($ec_lang['lpn_calib_observed'])?>,
	lpn_calib_computed: <?=json_encode($ec_lang['lpn_calib_computed'])?>,
	lpn_calib_point: <?=json_encode($ec_lang['lpn_calib_point'])?>,
	lpn_calib_corr_note: <?=json_encode($ec_lang['lpn_calib_corr_note'])?>,
	lpn_calib_ts_point: <?=json_encode($ec_lang['lpn_calib_ts_point'])?>,
	lpn_calib_ts_note: <?=json_encode($ec_lang['lpn_calib_ts_note'])?>,
	lpn_energy_title: <?=json_encode($ec_lang['lpn_energy_title'])?>,
	lpn_energy_menu: <?=json_encode($ec_lang['lpn_energy_menu'])?>,
	lpn_energy_efficiency: <?=json_encode($ec_lang['lpn_energy_efficiency'])?>,
	lpn_energy_efficiency_tip: <?=json_encode($ec_lang['lpn_energy_efficiency_tip'])?>,
	lpn_energy_price: <?=json_encode($ec_lang['lpn_energy_price'])?>,
	lpn_energy_price_tip: <?=json_encode($ec_lang['lpn_energy_price_tip'])?>,
	lpn_energy_pump_price_tip: <?=json_encode($ec_lang['lpn_energy_pump_price_tip'])?>,
	lpn_energy_price_pattern: <?=json_encode($ec_lang['lpn_energy_price_pattern'])?>,
	lpn_energy_price_pattern_tip: <?=json_encode($ec_lang['lpn_energy_price_pattern_tip'])?>,
	lpn_energy_demand_charge: <?=json_encode($ec_lang['lpn_energy_demand_charge'])?>,
	lpn_energy_demand_charge_tip: <?=json_encode($ec_lang['lpn_energy_demand_charge_tip'])?>,
	lpn_energy_currency: <?=json_encode($ec_lang['lpn_energy_currency'])?>,
	lpn_energy_currency_tip: <?=json_encode($ec_lang['lpn_energy_currency_tip'])?>,
	lpn_energy_kwh: <?=json_encode($ec_lang['lpn_energy_kwh'])?>,
	lpn_energy_kw: <?=json_encode($ec_lang['lpn_energy_kw'])?>,
	lpn_energy_price_note: <?=json_encode($ec_lang['lpn_energy_price_note'])?>,
	lpn_energy_needs_run: <?=json_encode($ec_lang['lpn_energy_needs_run'])?>,
	lpn_energy_no_pumps: <?=json_encode($ec_lang['lpn_energy_no_pumps'])?>,
	lpn_energy_over: <?=json_encode($ec_lang['lpn_energy_over'])?>,
	lpn_energy_col_pump: <?=json_encode($ec_lang['lpn_energy_col_pump'])?>,
	lpn_energy_col_running: <?=json_encode($ec_lang['lpn_energy_col_running'])?>,
	lpn_energy_col_effic: <?=json_encode($ec_lang['lpn_energy_col_effic'])?>,
	lpn_energy_col_avg_kw: <?=json_encode($ec_lang['lpn_energy_col_avg_kw'])?>,
	lpn_energy_col_avg_kw_tip: <?=json_encode($ec_lang['lpn_energy_col_avg_kw_tip'])?>,
	lpn_energy_col_peak_kw: <?=json_encode($ec_lang['lpn_energy_col_peak_kw'])?>,
	lpn_energy_col_cost: <?=json_encode($ec_lang['lpn_energy_col_cost'])?>,
	lpn_energy_total_kwh: <?=json_encode($ec_lang['lpn_energy_total_kwh'])?>,
	lpn_energy_total_energy_cost: <?=json_encode($ec_lang['lpn_energy_total_energy_cost'])?>,
	lpn_energy_peak_kw: <?=json_encode($ec_lang['lpn_energy_peak_kw'])?>,
	lpn_energy_total_demand_charge: <?=json_encode($ec_lang['lpn_energy_total_demand_charge'])?>,
	lpn_energy_total_cost: <?=json_encode($ec_lang['lpn_energy_total_cost'])?>,
	lpn_energy_no_price: <?=json_encode($ec_lang['lpn_energy_no_price'])?>,
	lpn_energy_price_zero: <?=json_encode($ec_lang['lpn_energy_price_zero'])?>,
	lpn_energy_curve_note: <?=json_encode($ec_lang['lpn_energy_curve_note'])?>,
	lpn_settings_restore_tip: <?=json_encode($ec_lang['lpn_settings_restore_tip'])?>,
	lpn_reset_all_tip: <?=json_encode($ec_lang['lpn_reset_all_tip'])?>,
	lpn_storage_too_new: <?=json_encode($ec_lang['lpn_storage_too_new'])?>,
	lpn_v2_restore_confirm: <?=json_encode($ec_lang['lpn_v2_restore_confirm'])?>,
	lpn_v2_restore_yes: <?=json_encode($ec_lang['lpn_v2_restore_yes'])?>,
	lpn_v2_restore_never: <?=json_encode($ec_lang['lpn_v2_restore_never'])?>,
	lpn_v2_restore_no: <?=json_encode($ec_lang['lpn_v2_restore_no'])?>,
	lpn_tool_file: <?=json_encode($ec_lang['lpn_tool_file'])?>,
	lpn_menu_edit: <?=json_encode($ec_lang['lpn_menu_edit'])?>,
	lpn_menu_insert: <?=json_encode($ec_lang['lpn_menu_insert'])?>,
	lpn_menu_map: <?=json_encode($ec_lang['lpn_menu_map'])?>,
	lpn_basemap_show: <?=json_encode($ec_lang['lpn_basemap_show'])?>,
	lpn_basemap_satellite_show: <?=json_encode($ec_lang['lpn_basemap_satellite_show'])?>,
	lpn_basemap_topo_show: <?=json_encode($ec_lang['lpn_basemap_topo_show'])?>,
	lpn_file_convert_as: <?=json_encode($ec_lang['lpn_file_convert_as'])?>,
	lpn_copy_of: <?=json_encode($ec_lang['lpn_copy_of'])?>,
	lpn_convas_from: <?=json_encode($ec_lang['lpn_convas_from'])?>,
	lpn_convas_no_transform: <?=json_encode($ec_lang['lpn_convas_no_transform'])?>,
	lpn_convas_done: <?=json_encode($ec_lang['lpn_convas_done'])?>,
	lpn_convas_cancelled: <?=json_encode($ec_lang['lpn_convas_cancelled'])?>,
	lpn_file_convert_as_tip: <?=json_encode($ec_lang['lpn_file_convert_as_tip'])?>,
	lpn_georef_intro: <?=json_encode($ec_lang['lpn_georef_intro'])?>,
	lpn_georef_step1: <?=json_encode($ec_lang['lpn_georef_step1'])?>,
	lpn_georef_step2: <?=json_encode($ec_lang['lpn_georef_step2'])?>,
	lpn_georef_step1_hint: <?=json_encode($ec_lang['lpn_georef_step1_hint'])?>,
	lpn_georef_detach: <?=json_encode($ec_lang['lpn_georef_detach'])?>,
	lpn_georef_size_prompt: <?=json_encode($ec_lang['lpn_georef_size_prompt'])?>,
	lpn_georef_twopt_pick1: <?=json_encode($ec_lang['lpn_georef_twopt_pick1'])?>,
	lpn_georef_twopt_pick2: <?=json_encode($ec_lang['lpn_georef_twopt_pick2'])?>,
	lpn_georef_twopt_same: <?=json_encode($ec_lang['lpn_georef_twopt_same'])?>,
	lpn_georef_twopt_done: <?=json_encode($ec_lang['lpn_georef_twopt_done'])?>,
	lpn_tool_add_chain_tip: <?=json_encode($ec_lang['lpn_tool_add_chain_tip'])?>,
	lpn_tool_add_shape: <?=json_encode($ec_lang['lpn_tool_add_shape'])?>,
	lpn_tool_add_shape_tip: <?=json_encode($ec_lang['lpn_tool_add_shape_tip'])?>,
	lpn_tool_undo_tip: <?=json_encode($ec_lang['lpn_tool_undo_tip'])?>,
	lpn_tool_zoom_extent_tip: <?=json_encode($ec_lang['lpn_tool_zoom_extent_tip'])?>,
	lpn_screenshot_menu: <?=json_encode($ec_lang['lpn_screenshot_menu'])?>,
	lpn_screenshot_tip: <?=json_encode($ec_lang['lpn_screenshot_tip'])?>,
	lpn_screenshot_hint: <?=json_encode($ec_lang['lpn_screenshot_hint'])?>,
	lpn_screenshot_copied: <?=json_encode($ec_lang['lpn_screenshot_copied'])?>,
	lpn_screenshot_saved: <?=json_encode($ec_lang['lpn_screenshot_saved'])?>,
	lpn_screenshot_no_basemap: <?=json_encode($ec_lang['lpn_screenshot_no_basemap'])?>,
	lpn_gis_title: <?=json_encode($ec_lang['lpn_gis_title'])?>,
	lpn_gis_unlocatable: <?=json_encode($ec_lang['lpn_gis_unlocatable'])?>,
	lpn_gis_kind: <?=json_encode($ec_lang['lpn_gis_kind'])?>,
	lpn_gis_kind_xyz: <?=json_encode($ec_lang['lpn_gis_kind_xyz'])?>,
	lpn_gis_kind_wms: <?=json_encode($ec_lang['lpn_gis_kind_wms'])?>,
	lpn_gis_kind_arcgis: <?=json_encode($ec_lang['lpn_gis_kind_arcgis'])?>,
	lpn_gis_url: <?=json_encode($ec_lang['lpn_gis_url'])?>,
	lpn_gis_wms_layers: <?=json_encode($ec_lang['lpn_gis_wms_layers'])?>,
	lpn_gis_add: <?=json_encode($ec_lang['lpn_gis_add'])?>,
	lpn_gis_menu: <?=json_encode($ec_lang['lpn_gis_menu'])?>,
	lpn_gis_draw: <?=json_encode($ec_lang['lpn_gis_draw'])?>,
	lpn_gis_opacity: <?=json_encode($ec_lang['lpn_gis_opacity'])?>,
	lpn_gis_note: <?=json_encode($ec_lang['lpn_gis_note'])?>,
	lpn_gis_err_address: <?=json_encode($ec_lang['lpn_gis_err_address'])?>,
	lpn_gis_err_template: <?=json_encode($ec_lang['lpn_gis_err_template'])?>,
	lpn_gis_err_layers: <?=json_encode($ec_lang['lpn_gis_err_layers'])?>,
	lpn_gis_err_mapserver: <?=json_encode($ec_lang['lpn_gis_err_mapserver'])?>,
	lpn_gis_unreachable: <?=json_encode($ec_lang['lpn_gis_unreachable'])?>,
	lpn_gis_failed: <?=json_encode($ec_lang['lpn_gis_failed'])?>,
	lpn_screenshot_no_gis: <?=json_encode($ec_lang['lpn_screenshot_no_gis'])?>,
	lpn_screenshot_failed: <?=json_encode($ec_lang['lpn_screenshot_failed'])?>,
	lpn_snip_hint_free: <?=json_encode($ec_lang['lpn_snip_hint_free'])?>,
	lpn_snip_tip_rect: <?=json_encode($ec_lang['lpn_snip_tip_rect'])?>,
	lpn_snip_tip_free: <?=json_encode($ec_lang['lpn_snip_tip_free'])?>,
	lpn_snip_tip_mode: <?=json_encode($ec_lang['lpn_snip_tip_mode'])?>,
	lpn_snip_tip_map: <?=json_encode($ec_lang['lpn_snip_tip_map'])?>,
	lpn_snip_tip_pen: <?=json_encode($ec_lang['lpn_snip_tip_pen'])?>,
	lpn_snip_tip_eraser: <?=json_encode($ec_lang['lpn_snip_tip_eraser'])?>,
	lpn_snip_tip_undo: <?=json_encode($ec_lang['lpn_snip_tip_undo'])?>,
	lpn_snip_tip_redo: <?=json_encode($ec_lang['lpn_snip_tip_redo'])?>,
	lpn_snip_tip_copy: <?=json_encode($ec_lang['lpn_snip_tip_copy'])?>,
	lpn_screenshot_scale_tip: <?=json_encode($ec_lang['lpn_screenshot_scale_tip'])?>,
	lpn_tool_zoom_selection_tip: <?=json_encode($ec_lang['lpn_tool_zoom_selection_tip'])?>,
	lpn_tool_zoom_window_tip: <?=json_encode($ec_lang['lpn_tool_zoom_window_tip'])?>,
	lpn_find_menu_tip: <?=json_encode($ec_lang['lpn_find_menu_tip'])?>,
	lpn_pane_right_toggle: <?=json_encode($ec_lang['lpn_pane_right_toggle'])?>,
	lpn_color_legend_open_tip: <?=json_encode($ec_lang['lpn_color_legend_open_tip'])?>,
	lpn_color_node_field: <?=json_encode($ec_lang['lpn_color_node_field'])?>,
	lpn_color_link_field: <?=json_encode($ec_lang['lpn_color_link_field'])?>,
	lpn_color_ramp_sequential: <?=json_encode($ec_lang['lpn_color_ramp_sequential'])?>,
	lpn_color_ramp_diverging: <?=json_encode($ec_lang['lpn_color_ramp_diverging'])?>,
	lpn_settings_color_classes: <?=json_encode($ec_lang['lpn_settings_color_classes'])?>,
	lpn_color_mode: <?=json_encode($ec_lang['lpn_color_mode'])?>,
	lpn_color_mode_equal: <?=json_encode($ec_lang['lpn_color_mode_equal'])?>,
	lpn_color_mode_quantile: <?=json_encode($ec_lang['lpn_color_mode_quantile'])?>,
	lpn_color_mode_jenks: <?=json_encode($ec_lang['lpn_color_mode_jenks'])?>,
	lpn_color_mode_stddev: <?=json_encode($ec_lang['lpn_color_mode_stddev'])?>,
	lpn_color_mode_pretty: <?=json_encode($ec_lang['lpn_color_mode_pretty'])?>,
	lpn_color_mode_log: <?=json_encode($ec_lang['lpn_color_mode_log'])?>,
	lpn_color_mode_manual: <?=json_encode($ec_lang['lpn_color_mode_manual'])?>,
	lpn_color_ranges_note: <?=json_encode($ec_lang['lpn_color_ranges_note'])?>,
	lpn_color_criterion_note: <?=json_encode($ec_lang['lpn_color_criterion_note'])?>,
	lpn_color_break_number: <?=json_encode($ec_lang['lpn_color_break_number'])?>,
	lpn_color_break_order: <?=json_encode($ec_lang['lpn_color_break_order'])?>,
	lpn_color_break_count: <?=json_encode($ec_lang['lpn_color_break_count'])?>,
	lpn_color_ramp_qualitative: <?=json_encode($ec_lang['lpn_color_ramp_qualitative'])?>,
	lpn_color_ramp_rainbow: <?=json_encode($ec_lang['lpn_color_ramp_rainbow'])?>,
	lpn_color_ramp_rainbow_eg: <?=json_encode($ec_lang['lpn_color_ramp_rainbow_eg'])?>,
	lpn_color_example_material: <?=json_encode($ec_lang['lpn_color_example_material'])?>,
	lpn_color_ramp_ylgnbu: <?=json_encode($ec_lang['lpn_color_ramp_ylgnbu'])?>,
	lpn_color_ramp_rdylbu: <?=json_encode($ec_lang['lpn_color_ramp_rdylbu'])?>,
	lpn_georef_adjust: <?=json_encode($ec_lang['lpn_georef_adjust'])?>,
	lpn_georef_answered: <?=json_encode($ec_lang['lpn_georef_answered'])?>,
	lpn_georef_confirm: <?=json_encode($ec_lang['lpn_georef_confirm'])?>,
	lpn_georef_done: <?=json_encode($ec_lang['lpn_georef_done'])?>,
	lpn_georef_backdrop_unrotated: <?=json_encode($ec_lang['lpn_georef_backdrop_unrotated'])?>,
	lpn_georef_empty: <?=json_encode($ec_lang['lpn_georef_empty'])?>,
	lpn_georef_unavailable: <?=json_encode($ec_lang['lpn_georef_unavailable'])?>,
	lpn_georef_tab_locked: <?=json_encode($ec_lang['lpn_georef_tab_locked'])?>,
	lpn_georef_save_locked: <?=json_encode($ec_lang['lpn_georef_save_locked'])?>,
	lpn_goto_menu: <?=json_encode($ec_lang['lpn_goto_menu'])?>,
	lpn_goto_prompt: <?=json_encode($ec_lang['lpn_goto_prompt'])?>,
	lpn_goto_bad: <?=json_encode($ec_lang['lpn_goto_bad'])?>,
	<?php // THE PLACE-NAME SEARCH'S CONSENT RECORD (Task 437). NOT language keys -- these three are
	      // the name, the version and the lifetime of the cookie js/lpn-search.js writes when a
	      // visitor says yes, handed over so lib/Consent.lib.php stays the one place they are
	      // decided. Every visitor-FACING string that search shows is an English literal inside
	      // js/lpn-search.js until lib/lang.ec.en.php gains its keys, exactly as the placement
	      // bar's step strings are. ?>
	lpn_mapbox_token: <?=json_encode(EC_MAPBOX_TOKEN)?>,
	lpn_geosearch_cookie: <?=json_encode(EC_GEOSEARCH_COOKIE)?>,
	lpn_geosearch_version: <?=json_encode(EC_GEOSEARCH_VERSION)?>,
	lpn_geosearch_days: <?=json_encode(EC_GEOSEARCH_DAYS)?>,
	<?php // THE TERRAIN LOOKUP'S CONSENT RECORD (Task 497), on the same footing and for the same
	      // reasons: not language keys, just the name/version/lifetime of the cookie
	      // js/lpn-terrain.js writes on a yes, so lib/config.inc.php stays the one place they are
	      // decided. Every visitor-FACING string that feature shows is an English literal inside
	      // js/lpn-terrain.js until lib/lang.ec.en.php gains its keys. ?>
	lpn_terrain_cookie: <?=json_encode(EC_TERRAIN_COOKIE)?>,
	lpn_terrain_version: <?=json_encode(EC_TERRAIN_VERSION)?>,
	lpn_terrain_days: <?=json_encode(EC_TERRAIN_DAYS)?>,
	lpn_menu_project: <?=json_encode($ec_lang['lpn_menu_project'])?>,
	lpn_morph_other_kind: <?=json_encode($ec_lang['lpn_morph_other_kind'])?>,
	lpn_morph_exploded: <?=json_encode($ec_lang['lpn_morph_exploded'])?>,
	lpn_assembly_exploded: <?=json_encode($ec_lang['lpn_assembly_exploded'])?>,
	lpn_assembly_deleted: <?=json_encode($ec_lang['lpn_assembly_deleted'])?>,
	lpn_field_type_tip: <?=json_encode($ec_lang['lpn_field_type_tip'])?>,
	lpn_morph_menu: <?=json_encode($ec_lang['lpn_morph_menu'])?>,
	lpn_morph_tip: <?=json_encode($ec_lang['lpn_morph_tip'])?>,
	lpn_morph_ok: <?=json_encode($ec_lang['lpn_morph_ok'])?>,
	lpn_morph_vertex: <?=json_encode($ec_lang['lpn_morph_vertex'])?>,
	lpn_morph_vertex_base: <?=json_encode($ec_lang['lpn_morph_vertex_base'])?>,
	lpn_morph_vertex_base_ask: <?=json_encode($ec_lang['lpn_morph_vertex_base_ask'])?>,
	lpn_morph_vertex_switch: <?=json_encode($ec_lang['lpn_morph_vertex_switch'])?>,
	lpn_morph_vertex_clear_both: <?=json_encode($ec_lang['lpn_morph_vertex_clear_both'])?>,
	lpn_morph_vertex_clear_elev: <?=json_encode($ec_lang['lpn_morph_vertex_clear_elev'])?>,
	lpn_morph_vertex_clear_demand: <?=json_encode($ec_lang['lpn_morph_vertex_clear_demand'])?>,
	lpn_morph_vertex_clear_quality: <?=json_encode($ec_lang['lpn_morph_vertex_clear_quality'])?>,
	lpn_morph_vertex_clear_also: <?=json_encode($ec_lang['lpn_morph_vertex_clear_also'])?>,
	lpn_morph_vertex_type: <?=json_encode($ec_lang['lpn_morph_vertex_type'])?>,
	lpn_morph_vertex_links: <?=json_encode($ec_lang['lpn_morph_vertex_links'])?>,
	lpn_morph_vertex_kind: <?=json_encode($ec_lang['lpn_morph_vertex_kind'])?>,
	lpn_morph_vertex_loop: <?=json_encode($ec_lang['lpn_morph_vertex_loop'])?>,
	lpn_morph_vertex_demand: <?=json_encode($ec_lang['lpn_morph_vertex_demand'])?>,
	lpn_morph_vertex_customers: <?=json_encode($ec_lang['lpn_morph_vertex_customers'])?>,
	lpn_morph_vertex_text: <?=json_encode($ec_lang['lpn_morph_vertex_text'])?>,
	lpn_morph_vertex_pipes: <?=json_encode($ec_lang['lpn_morph_vertex_pipes'])?>,
	lpn_morph_vertex_own: <?=json_encode($ec_lang['lpn_morph_vertex_own'])?>,
	lpn_morph_vertex_done: <?=json_encode($ec_lang['lpn_morph_vertex_done'])?>,
	lpn_change_type_lost: <?=json_encode($ec_lang['lpn_change_type_lost'])?>,
	lpn_change_type_key: <?=json_encode($ec_lang['lpn_change_type_key'])?>,
	lpn_change_type_line: <?=json_encode($ec_lang['lpn_change_type_line'])?>,
	lpn_change_type_line_scenario: <?=json_encode($ec_lang['lpn_change_type_line_scenario'])?>,
	lpn_change_type_line_alternative: <?=json_encode($ec_lang['lpn_change_type_line_alternative'])?>,
	lpn_change_type_more: <?=json_encode($ec_lang['lpn_change_type_more'])?>,
	lpn_change_type_meaning: <?=json_encode($ec_lang['lpn_change_type_meaning'])?>,
	lpn_change_type_surface: <?=json_encode($ec_lang['lpn_change_type_surface'])?>,
	lpn_change_type_born: <?=json_encode($ec_lang['lpn_change_type_born'])?>,
	lpn_change_type_no_curve: <?=json_encode($ec_lang['lpn_change_type_no_curve'])?>,
	lpn_change_type_becomes: <?=json_encode($ec_lang['lpn_change_type_becomes'])?>,
	lpn_change_type_customers: <?=json_encode($ec_lang['lpn_change_type_customers'])?>,
	lpn_change_type_setting: <?=json_encode($ec_lang['lpn_change_type_setting'])?>,
	lpn_change_type_rules: <?=json_encode($ec_lang['lpn_change_type_rules'])?>,
	lpn_menu_project_tip: <?=json_encode($ec_lang['lpn_menu_project_tip'])?>,
	lpn_tables_menu: <?=json_encode($ec_lang['lpn_tables_menu'])?>,
	lpn_tables_menu_tip: <?=json_encode($ec_lang['lpn_tables_menu_tip'])?>,
	lpn_run_menu_tip: <?=json_encode($ec_lang['lpn_run_menu_tip'])?>,
	lpn_settings_auto_run: <?=json_encode($ec_lang['lpn_settings_auto_run'])?>,
	lpn_settings_auto_run_tip: <?=json_encode($ec_lang['lpn_settings_auto_run_tip'])?>,
	lpn_calc_hint: <?=json_encode($ec_lang['lpn_calc_hint'])?>,
	lpn_calc_hint_mute: <?=json_encode($ec_lang['lpn_calc_hint_mute'])?>,
	lpn_settings_runbox: <?=json_encode($ec_lang['lpn_settings_runbox'])?>,
	lpn_settings_runbox_tip: <?=json_encode($ec_lang['lpn_settings_runbox_tip'])?>,
	lpn_time_run_slow: <?=json_encode($ec_lang['lpn_time_run_slow'])?>,
	<?php // Fire flow, the whole-system sweep (Task 530). js/looped-network.js reads every one of
	      // these through its `pc` alias, so dev/scripts/pageconfig_check.php holds this list
	      // against the file. Each site also carries its English literal as the fallback. ?>
	lpn_ff_menu: <?=json_encode($ec_lang['lpn_ff_menu'])?>,
	lpn_analyze_menu: <?=json_encode($ec_lang['lpn_analyze_menu'])?>,
	lpn_analyze_menu_tip: <?=json_encode($ec_lang['lpn_analyze_menu_tip'])?>,
	lpn_ff_menu_tip: <?=json_encode($ec_lang['lpn_ff_menu_tip'])?>,
	lpn_ff_title: <?=json_encode($ec_lang['lpn_ff_title'])?>,
	lpn_ff_intro: <?=json_encode($ec_lang['lpn_ff_intro'])?>,
	lpn_ff_scope: <?=json_encode($ec_lang['lpn_ff_scope'])?>,
	lpn_ff_all: <?=json_encode($ec_lang['lpn_ff_all'])?>,
	lpn_ff_selected: <?=json_encode($ec_lang['lpn_ff_selected'])?>,
	lpn_ff_no_junctions: <?=json_encode($ec_lang['lpn_ff_no_junctions'])?>,
	lpn_ff_no_selection: <?=json_encode($ec_lang['lpn_ff_no_selection'])?>,
	lpn_ff_skipped: <?=json_encode($ec_lang['lpn_ff_skipped'])?>,
	lpn_ff_required: <?=json_encode($ec_lang['lpn_ff_required'])?>,
	lpn_ff_required_tip: <?=json_encode($ec_lang['lpn_ff_required_tip'])?>,
	lpn_ff_required_own: <?=json_encode($ec_lang['lpn_ff_required_own'])?>,
	lpn_ff_required_node_tip: <?=json_encode($ec_lang['lpn_ff_required_node_tip'])?>,
	lpn_ff_residual: <?=json_encode($ec_lang['lpn_ff_residual'])?>,
	lpn_ff_residual_tip: <?=json_encode($ec_lang['lpn_ff_residual_tip'])?>,
	lpn_ff_design: <?=json_encode($ec_lang['lpn_ff_design'])?>,
	lpn_ff_design_off: <?=json_encode($ec_lang['lpn_ff_design_off'])?>,
	lpn_ff_design_all: <?=json_encode($ec_lang['lpn_ff_design_all'])?>,
	lpn_ff_design_selected: <?=json_encode($ec_lang['lpn_ff_design_selected'])?>,
	lpn_ff_design_tip: <?=json_encode($ec_lang['lpn_ff_design_tip'])?>,
	lpn_ff_design_no_selection: <?=json_encode($ec_lang['lpn_ff_design_no_selection'])?>,
	lpn_ff_minpressure: <?=json_encode($ec_lang['lpn_ff_minpressure'])?>,
	lpn_ff_minpressure_tip: <?=json_encode($ec_lang['lpn_ff_minpressure_tip'])?>,
	lpn_ff_maxvelocity: <?=json_encode($ec_lang['lpn_ff_maxvelocity'])?>,
	lpn_ff_maxvelocity_tip: <?=json_encode($ec_lang['lpn_ff_maxvelocity_tip'])?>,
	lpn_ff_accounting: <?=json_encode($ec_lang['lpn_ff_accounting'])?>,
	lpn_ff_engine_native: <?=json_encode($ec_lang['lpn_ff_engine_native'])?>,
	lpn_ff_engine_epanet: <?=json_encode($ec_lang['lpn_ff_engine_epanet'])?>,
	lpn_ff_run_title: <?=json_encode($ec_lang['lpn_ff_run_title'])?>,
	lpn_ff_calculate: <?=json_encode($ec_lang['lpn_ff_calculate'])?>,
	lpn_ff_stop: <?=json_encode($ec_lang['lpn_ff_stop'])?>,
	lpn_ff_clear: <?=json_encode($ec_lang['lpn_ff_clear'])?>,
	lpn_ff_working: <?=json_encode($ec_lang['lpn_ff_working'])?>,
	lpn_when: <?=json_encode($ec_lang['lpn_when'])?>,
	lpn_when_now: <?=json_encode($ec_lang['lpn_when_now'])?>,
	lpn_when_hour: <?=json_encode($ec_lang['lpn_when_hour'])?>,
	lpn_when_minp: <?=json_encode($ec_lang['lpn_when_minp'])?>,
	lpn_when_all: <?=json_encode($ec_lang['lpn_when_all'])?>,
	lpn_when_step: <?=json_encode($ec_lang['lpn_when_step'])?>,
	lpn_when_run: <?=json_encode($ec_lang['lpn_when_run'])?>,
	lpn_dur_not_back_tank: <?=json_encode($ec_lang['lpn_dur_not_back_tank'])?>,
	lpn_dur_not_back_junction: <?=json_encode($ec_lang['lpn_dur_not_back_junction'])?>,
	lpn_dur_col_margin: <?=json_encode($ec_lang['lpn_dur_col_margin'])?>,
	lpn_dur_col_drop: <?=json_encode($ec_lang['lpn_dur_col_drop'])?>,
	lpn_dur_junction: <?=json_encode($ec_lang['lpn_dur_junction'])?>,
	lpn_dur_junction_none: <?=json_encode($ec_lang['lpn_dur_junction_none'])?>,
	lpn_dur_junction_many: <?=json_encode($ec_lang['lpn_dur_junction_many'])?>,
	lpn_dur_shortfall: <?=json_encode($ec_lang['lpn_dur_shortfall'])?>,
	lpn_dur_option: <?=json_encode($ec_lang['lpn_dur_option'])?>,
	lpn_dur_start: <?=json_encode($ec_lang['lpn_dur_start'])?>,
	lpn_dur_length: <?=json_encode($ec_lang['lpn_dur_length'])?>,
	lpn_dur_length_tip: <?=json_encode($ec_lang['lpn_dur_length_tip'])?>,
	lpn_dur_no_junction: <?=json_encode($ec_lang['lpn_dur_no_junction'])?>,
	lpn_dur_bad_time: <?=json_encode($ec_lang['lpn_dur_bad_time'])?>,
	lpn_dur_head: <?=json_encode($ec_lang['lpn_dur_head'])?>,
	lpn_dur_holds: <?=json_encode($ec_lang['lpn_dur_holds'])?>,
	lpn_dur_fails: <?=json_encode($ec_lang['lpn_dur_fails'])?>,
	lpn_dur_lowest: <?=json_encode($ec_lang['lpn_dur_lowest'])?>,
	lpn_dur_no_empty: <?=json_encode($ec_lang['lpn_dur_no_empty'])?>,
	lpn_dur_empties: <?=json_encode($ec_lang['lpn_dur_empties'])?>,
	lpn_dur_recovers: <?=json_encode($ec_lang['lpn_dur_recovers'])?>,
	lpn_dur_recovery_to_end: <?=json_encode($ec_lang['lpn_dur_recovery_to_end'])?>,
	lpn_dur_recovery_cut: <?=json_encode($ec_lang['lpn_dur_recovery_cut'])?>,
	lpn_dur_col_pressure: <?=json_encode($ec_lang['lpn_dur_col_pressure'])?>,
	lpn_dur_col_nofire: <?=json_encode($ec_lang['lpn_dur_col_nofire'])?>,
	lpn_dur_col_low: <?=json_encode($ec_lang['lpn_dur_col_low'])?>,
	lpn_dur_col_end: <?=json_encode($ec_lang['lpn_dur_col_end'])?>,
	lpn_dur_col_end_nofire: <?=json_encode($ec_lang['lpn_dur_col_end_nofire'])?>,
	lpn_crit_col_hours: <?=json_encode($ec_lang['lpn_crit_col_hours'])?>,
	lpn_crit_col_empty: <?=json_encode($ec_lang['lpn_crit_col_empty'])?>,
	lpn_crit_run_note: <?=json_encode($ec_lang['lpn_crit_run_note'])?>,
	lpn_ds_run_note: <?=json_encode($ec_lang['lpn_ds_run_note'])?>,
	lpn_ds_limit_at: <?=json_encode($ec_lang['lpn_ds_limit_at'])?>,
	lpn_ds_empties_at: <?=json_encode($ec_lang['lpn_ds_empties_at'])?>,
	lpn_ds_lowest_at_time: <?=json_encode($ec_lang['lpn_ds_lowest_at_time'])?>,
	lpn_ff_working_steps: <?=json_encode($ec_lang['lpn_ff_working_steps'])?>,
	lpn_ff_col_hour: <?=json_encode($ec_lang['lpn_ff_col_hour'])?>,
	lpn_ds_col_hour: <?=json_encode($ec_lang['lpn_ds_col_hour'])?>,
	lpn_ff_no_steps: <?=json_encode($ec_lang['lpn_ff_no_steps'])?>,
	lpn_ff_tank_empties: <?=json_encode($ec_lang['lpn_ff_tank_empties'])?>,
	lpn_crit_col_lowest_tip: <?=json_encode($ec_lang['lpn_crit_col_lowest_tip'])?>,
	lpn_crit_empty_note: <?=json_encode($ec_lang['lpn_crit_empty_note'])?>,
	lpn_crit_col_stopped: <?=json_encode($ec_lang['lpn_crit_col_stopped'])?>,
	lpn_col_level: <?=json_encode($ec_lang['lpn_col_level'])?>,
	lpn_ff_at_step: <?=json_encode($ec_lang['lpn_ff_at_step'])?>,
	lpn_ff_at_minp: <?=json_encode($ec_lang['lpn_ff_at_minp'])?>,
	lpn_ff_at_all: <?=json_encode($ec_lang['lpn_ff_at_all'])?>,
	lpn_ff_stopped: <?=json_encode($ec_lang['lpn_ff_stopped'])?>,
	lpn_ff_cost: <?=json_encode($ec_lang['lpn_ff_cost'])?>,
	lpn_ff_stale: <?=json_encode($ec_lang['lpn_ff_stale'])?>,
	<?php // Criticality analysis (Tom, 2026-09-30). ?>
	lpn_crit_menu: <?=json_encode($ec_lang['lpn_crit_menu'])?>,
	lpn_crit_menu_tip: <?=json_encode($ec_lang['lpn_crit_menu_tip'])?>,
	lpn_crit_title: <?=json_encode($ec_lang['lpn_crit_title'])?>,
	lpn_crit_intro: <?=json_encode($ec_lang['lpn_crit_intro'])?>,
	lpn_crit_scope: <?=json_encode($ec_lang['lpn_crit_scope'])?>,
	lpn_crit_scope_tip: <?=json_encode($ec_lang['lpn_crit_scope_tip'])?>,
	lpn_crit_scope_all: <?=json_encode($ec_lang['lpn_crit_scope_all'])?>,
	lpn_crit_scope_selected: <?=json_encode($ec_lang['lpn_crit_scope_selected'])?>,
	lpn_crit_minpressure: <?=json_encode($ec_lang['lpn_crit_minpressure'])?>,
	lpn_crit_minpressure_tip: <?=json_encode($ec_lang['lpn_crit_minpressure_tip'])?>,
	lpn_crit_col_asset: <?=json_encode($ec_lang['lpn_crit_col_asset'])?>,
	lpn_crit_col_unserved: <?=json_encode($ec_lang['lpn_crit_col_unserved'])?>,
	lpn_crit_col_unserved_peak: <?=json_encode($ec_lang['lpn_crit_col_unserved_peak'])?>,
	lpn_crit_col_cutoff: <?=json_encode($ec_lang['lpn_crit_col_cutoff'])?>,
	lpn_crit_col_below: <?=json_encode($ec_lang['lpn_crit_col_below'])?>,
	lpn_crit_summary: <?=json_encode($ec_lang['lpn_crit_summary'])?>,
	lpn_crit_baseline_below: <?=json_encode($ec_lang['lpn_crit_baseline_below'])?>,
	lpn_crit_nosupply: <?=json_encode($ec_lang['lpn_crit_nosupply'])?>,
	lpn_crit_working: <?=json_encode($ec_lang['lpn_crit_working'])?>,
	lpn_crit_stopped: <?=json_encode($ec_lang['lpn_crit_stopped'])?>,
	lpn_crit_no_selection: <?=json_encode($ec_lang['lpn_crit_no_selection'])?>,
	lpn_crit_no_links: <?=json_encode($ec_lang['lpn_crit_no_links'])?>,
	lpn_crit_busy: <?=json_encode($ec_lang['lpn_crit_busy'])?>,
	lpn_crit_skipped: <?=json_encode($ec_lang['lpn_crit_skipped'])?>,
	lpn_crit_skipdead: <?=json_encode($ec_lang['lpn_crit_skipdead'])?>,
	lpn_crit_skipdead_tip: <?=json_encode($ec_lang['lpn_crit_skipdead_tip'])?>,
	lpn_crit_skipped_dead: <?=json_encode($ec_lang['lpn_crit_skipped_dead'])?>,
	lpn_crit_stale: <?=json_encode($ec_lang['lpn_crit_stale'])?>,
	lpn_ds_menu: <?=json_encode($ec_lang['lpn_ds_menu'])?>,
	lpn_ds_menu_tip: <?=json_encode($ec_lang['lpn_ds_menu_tip'])?>,
	lpn_ds_title: <?=json_encode($ec_lang['lpn_ds_title'])?>,
	lpn_ds_intro: <?=json_encode($ec_lang['lpn_ds_intro'])?>,
	lpn_ds_scope: <?=json_encode($ec_lang['lpn_ds_scope'])?>,
	lpn_ds_head_scale: <?=json_encode($ec_lang['lpn_ds_head_scale'])?>,
	lpn_ds_multiplier: <?=json_encode($ec_lang['lpn_ds_multiplier'])?>,
	lpn_ds_multiplier_tip: <?=json_encode($ec_lang['lpn_ds_multiplier_tip'])?>,
	lpn_ds_head_search: <?=json_encode($ec_lang['lpn_ds_head_search'])?>,
	lpn_ds_head_search_selected: <?=json_encode($ec_lang['lpn_ds_head_search_selected'])?>,
	lpn_ds_outside_below: <?=json_encode($ec_lang['lpn_ds_outside_below'])?>,
	lpn_ds_holds_max: <?=json_encode($ec_lang['lpn_ds_holds_max'])?>,
	lpn_ds_below_zero: <?=json_encode($ec_lang['lpn_ds_below_zero'])?>,
	lpn_ds_found: <?=json_encode($ec_lang['lpn_ds_found'])?>,
	lpn_ds_found_below: <?=json_encode($ec_lang['lpn_ds_found_below'])?>,
	lpn_ds_search_stopped: <?=json_encode($ec_lang['lpn_ds_search_stopped'])?>,
	lpn_ds_lowest_at: <?=json_encode($ec_lang['lpn_ds_lowest_at'])?>,
	lpn_ds_nosolve_at: <?=json_encode($ec_lang['lpn_ds_nosolve_at'])?>,
	lpn_ds_scale_ok: <?=json_encode($ec_lang['lpn_ds_scale_ok'])?>,
	lpn_ds_scale_below: <?=json_encode($ec_lang['lpn_ds_scale_below'])?>,
	lpn_ds_scaled_selected: <?=json_encode($ec_lang['lpn_ds_scaled_selected'])?>,
	lpn_ds_head_lowest: <?=json_encode($ec_lang['lpn_ds_head_lowest'])?>,
	lpn_ds_head_velocity: <?=json_encode($ec_lang['lpn_ds_head_velocity'])?>,
	lpn_ds_col_link: <?=json_encode($ec_lang['lpn_ds_col_link'])?>,
	lpn_ds_col_scaled: <?=json_encode($ec_lang['lpn_ds_col_scaled'])?>,
	lpn_ds_col_scaled_tip: <?=json_encode($ec_lang['lpn_ds_col_scaled_tip'])?>,
	lpn_ds_col_unscaled: <?=json_encode($ec_lang['lpn_ds_col_unscaled'])?>,
	lpn_ds_col_unscaled_tip: <?=json_encode($ec_lang['lpn_ds_col_unscaled_tip'])?>,
	lpn_ds_no_junctions: <?=json_encode($ec_lang['lpn_ds_no_junctions'])?>,
	lpn_ds_skipped: <?=json_encode($ec_lang['lpn_ds_skipped'])?>,
	lpn_ds_bad_multiplier: <?=json_encode($ec_lang['lpn_ds_bad_multiplier'])?>,
	lpn_ds_stale: <?=json_encode($ec_lang['lpn_ds_stale'])?>,
	lpn_analyze_at_time: <?=json_encode($ec_lang['lpn_analyze_at_time'])?>,
	lpn_analyze_time_moved: <?=json_encode($ec_lang['lpn_analyze_time_moved'])?>,
	lpn_ff_summary: <?=json_encode($ec_lang['lpn_ff_summary'])?>,
	lpn_ff_summary_error: <?=json_encode($ec_lang['lpn_ff_summary_error'])?>,
	lpn_ff_report_all: <?=json_encode($ec_lang['lpn_ff_report_all'])?>,
	lpn_ff_col_junction: <?=json_encode($ec_lang['lpn_ff_col_junction'])?>,
	lpn_ff_col_static: <?=json_encode($ec_lang['lpn_ff_col_static'])?>,
	lpn_ff_band_system: <?=json_encode($ec_lang['lpn_ff_band_system'])?>,
	lpn_ff_band_summary: <?=json_encode($ec_lang['lpn_ff_band_summary'])?>,
	lpn_ff_col_test: <?=json_encode($ec_lang['lpn_ff_col_test'])?>,
	lpn_ff_col_test_tip: <?=json_encode($ec_lang['lpn_ff_col_test_tip'])?>,
	lpn_ff_col_minp: <?=json_encode($ec_lang['lpn_ff_col_minp'])?>,
	lpn_ff_col_minp_tip: <?=json_encode($ec_lang['lpn_ff_col_minp_tip'])?>,
	lpn_ff_col_availmin: <?=json_encode($ec_lang['lpn_ff_col_availmin'])?>,
	lpn_ff_col_availmin_tip: <?=json_encode($ec_lang['lpn_ff_col_availmin_tip'])?>,
	lpn_ff_col_passfail: <?=json_encode($ec_lang['lpn_ff_col_passfail'])?>,
	lpn_ff_col_passfail_tip: <?=json_encode($ec_lang['lpn_ff_col_passfail_tip'])?>,
	lpn_ff_pass: <?=json_encode($ec_lang['lpn_ff_pass'])?>,
	lpn_ff_pass_tip: <?=json_encode($ec_lang['lpn_ff_pass_tip'])?>,
	lpn_ff_fail_tip: <?=json_encode($ec_lang['lpn_ff_fail_tip'])?>,
	lpn_ff_col_systime_tip: <?=json_encode($ec_lang['lpn_ff_col_systime_tip'])?>,
	lpn_ff_fail: <?=json_encode($ec_lang['lpn_ff_fail'])?>,
	lpn_ff_col_syslow: <?=json_encode($ec_lang['lpn_ff_col_syslow'])?>,
	lpn_ff_col_syslow_tip: <?=json_encode($ec_lang['lpn_ff_col_syslow_tip'])?>,
	lpn_ff_col_syslow_at: <?=json_encode($ec_lang['lpn_ff_col_syslow_at'])?>,
	lpn_ff_col_syslow_at_tip: <?=json_encode($ec_lang['lpn_ff_col_syslow_at_tip'])?>,
	lpn_ff_col_others_fail: <?=json_encode($ec_lang['lpn_ff_col_others_fail'])?>,
	lpn_ff_col_syslow_fail_tip: <?=json_encode($ec_lang['lpn_ff_col_syslow_fail_tip'])?>,
	lpn_ff_col_sysvel: <?=json_encode($ec_lang['lpn_ff_col_sysvel'])?>,
	lpn_ff_col_sysvel_tip: <?=json_encode($ec_lang['lpn_ff_col_sysvel_tip'])?>,
	lpn_ff_col_sysvel_at: <?=json_encode($ec_lang['lpn_ff_col_sysvel_at'])?>,
	lpn_ff_col_sysvel_at_tip: <?=json_encode($ec_lang['lpn_ff_col_sysvel_at_tip'])?>,
	lpn_ff_col_sysvel_fail_tip: <?=json_encode($ec_lang['lpn_ff_col_sysvel_fail_tip'])?>,
	lpn_ff_col_nofail: <?=json_encode($ec_lang['lpn_ff_col_nofail'])?>,
	lpn_ff_col_nofail_tip: <?=json_encode($ec_lang['lpn_ff_col_nofail_tip'])?>,
	lpn_ff_col_limit_tip: <?=json_encode($ec_lang['lpn_ff_col_limit_tip'])?>,
	lpn_ff_col_solves: <?=json_encode($ec_lang['lpn_ff_col_solves'])?>,
	lpn_ff_col_solves_tip: <?=json_encode($ec_lang['lpn_ff_col_solves_tip'])?>,
	lpn_ff_col_failmodes: <?=json_encode($ec_lang['lpn_ff_col_failmodes'])?>,
	lpn_ff_col_failmodes_tip: <?=json_encode($ec_lang['lpn_ff_col_failmodes_tip'])?>,
	lpn_ff_mode_system: <?=json_encode($ec_lang['lpn_ff_mode_system'])?>,
	lpn_ff_col_static_tip: <?=json_encode($ec_lang['lpn_ff_col_static_tip'])?>,
	lpn_ff_col_limit: <?=json_encode($ec_lang['lpn_ff_col_limit'])?>,
	lpn_ff_not_checked: <?=json_encode($ec_lang['lpn_ff_not_checked'])?>,
	lpn_ff_static_failed: <?=json_encode($ec_lang['lpn_ff_static_failed'])?>,
	lpn_ff_mode_none: <?=json_encode($ec_lang['lpn_ff_mode_none'])?>,
	lpn_ff_limit_both: <?=json_encode($ec_lang['lpn_ff_limit_both'])?>,
	lpn_ff_atleast: <?=json_encode($ec_lang['lpn_ff_atleast'])?>,
	lpn_ff_more: <?=json_encode($ec_lang['lpn_ff_more'])?>,
	lpn_ff_rows_more: <?=json_encode($ec_lang['lpn_ff_rows_more'])?>,
	lpn_ff_rows_more_links: <?=json_encode($ec_lang['lpn_ff_rows_more_links'])?>,
	lpn_ff_design_none: <?=json_encode($ec_lang['lpn_ff_design_none'])?>,
	lpn_ff_atrest_nodes: <?=json_encode($ec_lang['lpn_ff_atrest_nodes'])?>,
	lpn_ff_atrest_links: <?=json_encode($ec_lang['lpn_ff_atrest_links'])?>,
	lpn_ff_atrest_at: <?=json_encode($ec_lang['lpn_ff_atrest_at'])?>,
	lpn_ff_atrest_worst: <?=json_encode($ec_lang['lpn_ff_atrest_worst'])?>,
	lpn_ff_atrest_step: <?=json_encode($ec_lang['lpn_ff_atrest_step'])?>,
	lpn_ff_summary_strict_nodes: <?=json_encode($ec_lang['lpn_ff_summary_strict_nodes'])?>,
	lpn_ff_summary_strict_links: <?=json_encode($ec_lang['lpn_ff_summary_strict_links'])?>,
	lpn_ff_summary_strict_both: <?=json_encode($ec_lang['lpn_ff_summary_strict_both'])?>,
	lpn_ff_design_off_note: <?=json_encode($ec_lang['lpn_ff_design_off_note'])?>,
	lpn_ff_iso: <?=json_encode($ec_lang['lpn_ff_iso'])?>,
	lpn_ff_err_at_rest: <?=json_encode($ec_lang['lpn_ff_err_at_rest'])?>,
	lpn_ff_err_converge: <?=json_encode($ec_lang['lpn_ff_err_converge'])?>,
	lpn_ff_err_solve: <?=json_encode($ec_lang['lpn_ff_err_solve'])?>,
	lpn_ff_err_not_junction: <?=json_encode($ec_lang['lpn_ff_err_not_junction'])?>,
	lpn_ff_err_unknown: <?=json_encode($ec_lang['lpn_ff_err_unknown'])?>,
	lpn_menu_help: <?=json_encode($ec_lang['lpn_menu_help'])?>,
<?php // Help > Install, the door that moved off the suite navbar with the divorce (Task 625).
      // The suite's own key, already translated, rather than a new string before the freeze. ?>
	install_main_menu: <?=json_encode($ec_lang['install_main_menu'])?>,
	lpn_help_welcome: <?=json_encode($ec_lang['lpn_help_welcome'])?>,
	lpn_help_screenshots: <?=json_encode($ec_lang['lpn_help_screenshots'])?>,
	lpn_help_walkthroughs: <?=json_encode($ec_lang['lpn_help_walkthroughs'])?>,
	<?php // Reused verbatim from the suite navbar, not re-keyed: same words, same two pages, already
	      // translated in all 27 languages. See the concept-level label reuse rule in CLAUDE.md. ?>
	about_main_menu: <?=json_encode($ec_lang['about_main_menu'])?>,
	contact_main_menu: <?=json_encode($ec_lang['contact_main_menu'])?>,
	lpn_edit_delete_network: <?=json_encode($ec_lang['lpn_edit_delete_network'])?>,
	lpn_edit_reverse: <?=json_encode($ec_lang['lpn_edit_reverse'])?>,
	lpn_reverse_off_tip: <?=json_encode($ec_lang['lpn_reverse_off_tip'])?>,
	lpn_reverse_none: <?=json_encode($ec_lang['lpn_reverse_none'])?>,
	lpn_reverse_done: <?=json_encode($ec_lang['lpn_reverse_done'])?>,
	lpn_reverse_cv: <?=json_encode($ec_lang['lpn_reverse_cv'])?>,
	lpn_reverse_skipped: <?=json_encode($ec_lang['lpn_reverse_skipped'])?>,
	lpn_confirm_delete_network: <?=json_encode($ec_lang['lpn_confirm_delete_network'])?>,
	lpn_view_units: <?=json_encode($ec_lang['lpn_view_units'])?>,
	lpn_file_saveall: <?=json_encode($ec_lang['lpn_file_saveall'])?>,
	lpn_project_numbered: <?=json_encode($ec_lang['lpn_project_numbered'])?>,
	lpn_project_copy_suffix: <?=json_encode($ec_lang['lpn_project_copy_suffix'])?>,
	lpn_project_rename: <?=json_encode($ec_lang['lpn_project_rename'])?>,
	lpn_file_new: <?=json_encode($ec_lang['lpn_file_new'])?>,
	lpn_file_open: <?=json_encode($ec_lang['lpn_file_open'])?>,
	lpn_file_save: <?=json_encode($ec_lang['lpn_file_save'])?>,
	lpn_file_saveas: <?=json_encode($ec_lang['lpn_file_saveas'])?>,
	lpn_file_revert: <?=json_encode($ec_lang['lpn_file_revert'])?>,
	lpn_file_recent: <?=json_encode($ec_lang['lpn_file_recent'])?>,
	lpn_recent_denied: <?=json_encode($ec_lang['lpn_recent_denied'])?>,
	lpn_recent_gone: <?=json_encode($ec_lang['lpn_recent_gone'])?>,
	lpn_tab_new: <?=json_encode($ec_lang['lpn_tab_new'])?>,
	lpn_tab_all: <?=json_encode($ec_lang['lpn_tab_all'])?>,
	lpn_tab_menu: <?=json_encode($ec_lang['lpn_tab_menu'])?>,
	lpn_tab_duplicate: <?=json_encode($ec_lang['lpn_tab_duplicate'])?>,
	lpn_tab_move_left: <?=json_encode($ec_lang['lpn_tab_move_left'])?>,
	lpn_tab_move_right: <?=json_encode($ec_lang['lpn_tab_move_right'])?>,
	lpn_tab_unsaved: <?=json_encode($ec_lang['lpn_tab_unsaved'])?>,
	lpn_import_bad_file: <?=json_encode($ec_lang['lpn_import_bad_file'])?>,
	lpn_dialog_ok: <?=json_encode($ec_lang['lpn_dialog_ok'])?>,
	lpn_msglog_name: <?=json_encode($ec_lang['lpn_msglog_name'])?>,
	lpn_msglog_heading: <?=json_encode($ec_lang['lpn_msglog_heading'])?>,
	lpn_msglog_empty: <?=json_encode($ec_lang['lpn_msglog_empty'])?>,
	lpn_msglog_ago: <?=json_encode($ec_lang['lpn_msglog_ago'])?>,
	lpn_msglog_note: <?=json_encode($ec_lang['lpn_msglog_note'])?>,
	lpn_file_import_menu: <?=json_encode($ec_lang['lpn_file_import_menu'])?>,
	lpn_file_import_inp: <?=json_encode($ec_lang['lpn_file_import_inp'])?>,
	lpn_file_import_inp_tip: <?=json_encode($ec_lang['lpn_file_import_inp_tip'])?>,
	lpn_inp_bad_file: <?=json_encode($ec_lang['lpn_inp_bad_file'])?>,
	lpn_net_bad_file: <?=json_encode($ec_lang['lpn_net_bad_file'])?>,
	lpn_inp_report_heading: <?=json_encode($ec_lang['lpn_inp_report_heading'])?>,
	lpn_inp_report_counts: <?=json_encode($ec_lang['lpn_inp_report_counts'])?>,
	lpn_inp_report_clean: <?=json_encode($ec_lang['lpn_inp_report_clean'])?>,
	lpn_inp_report_label_anchor: <?=json_encode($ec_lang['lpn_inp_report_label_anchor'])?>,
	lpn_inp_report_no_crs: <?=json_encode($ec_lang['lpn_inp_report_no_crs'])?>,
	lpn_inp_report_lead: <?=json_encode($ec_lang['lpn_inp_report_lead'])?>,
	lpn_inp_drop_headloss: <?=json_encode($ec_lang['lpn_inp_drop_headloss'])?>,
	lpn_inp_drop_tank_curve: <?=json_encode($ec_lang['lpn_inp_drop_tank_curve'])?>,
	lpn_inp_drop_tcv: <?=json_encode($ec_lang['lpn_inp_drop_tcv'])?>,
	lpn_inp_drop_valve: <?=json_encode($ec_lang['lpn_inp_drop_valve'])?>,
	lpn_inp_drop_valve_active: <?=json_encode($ec_lang['lpn_inp_drop_valve_active'])?>,
	lpn_inp_drop_cv: <?=json_encode($ec_lang['lpn_inp_drop_cv'])?>,
	lpn_inp_drop_demands: <?=json_encode($ec_lang['lpn_inp_drop_demands'])?>,
	lpn_inp_drop_patterns: <?=json_encode($ec_lang['lpn_inp_drop_patterns'])?>,
	lpn_inp_drop_demand_pattern: <?=json_encode($ec_lang['lpn_inp_drop_demand_pattern'])?>,
	lpn_inp_drop_emitters: <?=json_encode($ec_lang['lpn_inp_drop_emitters'])?>,
	lpn_inp_drop_assembly: <?=json_encode($ec_lang['lpn_inp_drop_assembly'])?>,
	lpn_inp_drop_assembly_id: <?=json_encode($ec_lang['lpn_inp_drop_assembly_id'])?>,
	lpn_inp_drop_assembly_kind: <?=json_encode($ec_lang['lpn_inp_drop_assembly_kind'])?>,
	lpn_inp_drop_assembly_malformed: <?=json_encode($ec_lang['lpn_inp_drop_assembly_malformed'])?>,
	lpn_inp_drop_well_tank: <?=json_encode($ec_lang['lpn_inp_drop_well_tank'])?>,
	lpn_inp_drop_curve_long: <?=json_encode($ec_lang['lpn_inp_drop_curve_long'])?>,
	lpn_inp_drop_curve_missing: <?=json_encode($ec_lang['lpn_inp_drop_curve_missing'])?>,
	lpn_inp_drop_pump_power_curve: <?=json_encode($ec_lang['lpn_inp_drop_pump_power_curve'])?>,
	lpn_inp_drop_pump_power_invalid: <?=json_encode($ec_lang['lpn_inp_drop_pump_power_invalid'])?>,
	lpn_diag_pump_power_invalid: <?=json_encode($ec_lang['lpn_diag_pump_power_invalid'])?>,
	lpn_inp_drop_head_pattern: <?=json_encode($ec_lang['lpn_inp_drop_head_pattern'])?>,
	lpn_inp_drop_pump_speed: <?=json_encode($ec_lang['lpn_inp_drop_pump_speed'])?>,
	lpn_inp_drop_setting: <?=json_encode($ec_lang['lpn_inp_drop_setting'])?>,
	lpn_inp_drop_rules: <?=json_encode($ec_lang['lpn_inp_drop_rules'])?>,
	lpn_inp_drop_eps: <?=json_encode($ec_lang['lpn_inp_drop_eps'])?>,
	lpn_inp_drop_quality: <?=json_encode($ec_lang['lpn_inp_drop_quality'])?>,
	lpn_inp_drop_sources_mixing: <?=json_encode($ec_lang['lpn_inp_drop_sources_mixing'])?>,
	lpn_inp_drop_energy: <?=json_encode($ec_lang['lpn_inp_drop_energy'])?>,
	lpn_inp_drop_tags: <?=json_encode($ec_lang['lpn_inp_drop_tags'])?>,
	lpn_inp_drop_report: <?=json_encode($ec_lang['lpn_inp_drop_report'])?>,
	lpn_inp_drop_sections: <?=json_encode($ec_lang['lpn_inp_drop_sections'])?>,
	lpn_inp_drop_comments: <?=json_encode($ec_lang['lpn_inp_drop_comments'])?>,
	lpn_inp_drop_control_comments: <?=json_encode($ec_lang['lpn_inp_drop_control_comments'])?>,
	lpn_inp_drop_dup_pattern: <?=json_encode($ec_lang['lpn_inp_drop_dup_pattern'])?>,
	lpn_inp_drop_missing_default_pattern: <?=json_encode($ec_lang['lpn_inp_drop_missing_default_pattern'])?>,
	lpn_inp_drop_dup_curve: <?=json_encode($ec_lang['lpn_inp_drop_dup_curve'])?>,
	lpn_inp_dup_pattern_entry: <?=json_encode($ec_lang['lpn_inp_dup_pattern_entry'])?>,
	lpn_inp_dup_curve_entry: <?=json_encode($ec_lang['lpn_inp_dup_curve_entry'])?>,
	lpn_inp_dup_and: <?=json_encode($ec_lang['lpn_inp_dup_and'])?>,
	lpn_inp_dup_comma: <?=json_encode($ec_lang['lpn_inp_dup_comma'])?>,
	lpn_inp_drop_quality_options: <?=json_encode($ec_lang['lpn_inp_drop_quality_options'])?>,
	lpn_inp_drop_file_options: <?=json_encode($ec_lang['lpn_inp_drop_file_options'])?>,
	lpn_inp_drop_other_options: <?=json_encode($ec_lang['lpn_inp_drop_other_options'])?>,
	lpn_inp_drop_pressure_unit: <?=json_encode($ec_lang['lpn_inp_drop_pressure_unit'])?>,
	lpn_diag_pda_pressures: <?=json_encode($ec_lang['lpn_diag_pda_pressures'])?>,
	lpn_inp_drop_net_options: <?=json_encode($ec_lang['lpn_inp_drop_net_options'])?>,
	lpn_net_emergency: <?=json_encode($ec_lang['lpn_net_emergency'])?>,
	lpn_inp_drop_backdrop: <?=json_encode($ec_lang['lpn_inp_drop_backdrop'])?>,
	lpn_inp_backdrop_attach: <?=json_encode($ec_lang['lpn_inp_backdrop_attach'])?>,
	lpn_inp_backdrop_attach_tip: <?=json_encode($ec_lang['lpn_inp_backdrop_attach_tip'])?>,
	lpn_inp_backdrop_attached: <?=json_encode($ec_lang['lpn_inp_backdrop_attached'])?>,
	lpn_inp_backdrop_attached_other: <?=json_encode($ec_lang['lpn_inp_backdrop_attached_other'])?>,
	lpn_inp_drop_dangling: <?=json_encode($ec_lang['lpn_inp_drop_dangling'])?>,
	lpn_inp_drop_units: <?=json_encode($ec_lang['lpn_inp_drop_units'])?>,
	lpn_inp_drop_anchor_missing: <?=json_encode($ec_lang['lpn_inp_drop_anchor_missing'])?>,
	lpn_import_notes_heading: <?=json_encode($ec_lang['lpn_import_notes_heading'])?>,
	lpn_import_no_room: <?=json_encode($ec_lang['lpn_import_no_room'])?>,
	lpn_status_imported: <?=json_encode($ec_lang['lpn_status_imported'])?>,
	lpn_inpup_ask_title: <?=json_encode($ec_lang['lpn_inpup_ask_title'])?>,
	lpn_inpup_lead: <?=json_encode($ec_lang['lpn_inpup_lead'])?>,
	lpn_inpup_how: <?=json_encode($ec_lang['lpn_inpup_how'])?>,
	lpn_inpup_base_note: <?=json_encode($ec_lang['lpn_inpup_base_note'])?>,
	lpn_inpup_btn_new: <?=json_encode($ec_lang['lpn_inpup_btn_new'])?>,
	lpn_inpup_btn_project: <?=json_encode($ec_lang['lpn_inpup_btn_project'])?>,
	lpn_inpup_btn_scenario: <?=json_encode($ec_lang['lpn_inpup_btn_scenario'])?>,
	lpn_inpup_btn_newscn: <?=json_encode($ec_lang['lpn_inpup_btn_newscn'])?>,
	lpn_inpup_btn_newscn_basic: <?=json_encode($ec_lang['lpn_inpup_btn_newscn_basic'])?>,
	lpn_inpup_new_scn_basic: <?=json_encode($ec_lang['lpn_inpup_new_scn_basic'])?>,
	lpn_inpup_newscn_name: <?=json_encode($ec_lang['lpn_inpup_newscn_name'])?>,
	lpn_inpup_new_scn: <?=json_encode($ec_lang['lpn_inpup_new_scn'])?>,
	lpn_inpup_new_none: <?=json_encode($ec_lang['lpn_inpup_new_none'])?>,
	lpn_inpalt_lead: <?=json_encode($ec_lang['lpn_inpalt_lead'])?>,
	lpn_inpalt_base_note: <?=json_encode($ec_lang['lpn_inpalt_base_note'])?>,
	lpn_inpalt_heading: <?=json_encode($ec_lang['lpn_inpalt_heading'])?>,
	lpn_inpalt_own: <?=json_encode($ec_lang['lpn_inpalt_own'])?>,
	lpn_inpalt_shared: <?=json_encode($ec_lang['lpn_inpalt_shared'])?>,
	lpn_inpalt_more: <?=json_encode($ec_lang['lpn_inpalt_more'])?>,
	lpn_inpalt_new: <?=json_encode($ec_lang['lpn_inpalt_new'])?>,
	lpn_inpalt_name: <?=json_encode($ec_lang['lpn_inpalt_name'])?>,
	lpn_inpalt_base: <?=json_encode($ec_lang['lpn_inpalt_base'])?>,
	lpn_inpalt_receipt: <?=json_encode($ec_lang['lpn_inpalt_receipt'])?>,
	lpn_inpalt_cancelled: <?=json_encode($ec_lang['lpn_inpalt_cancelled'])?>,
	lpn_survey_where_title: <?=json_encode($ec_lang['lpn_survey_where_title'])?>,
	lpn_survey_where_lead: <?=json_encode($ec_lang['lpn_survey_where_lead'])?>,
	lpn_survey_where_note: <?=json_encode($ec_lang['lpn_survey_where_note'])?>,
	lpn_inpup_title: <?=json_encode($ec_lang['lpn_inpup_title'])?>,
	lpn_inpup_heading: <?=json_encode($ec_lang['lpn_inpup_heading'])?>,
	lpn_inpup_counts: <?=json_encode($ec_lang['lpn_inpup_counts'])?>,
	lpn_inpup_undo: <?=json_encode($ec_lang['lpn_inpup_undo'])?>,
	lpn_inpup_nothing: <?=json_encode($ec_lang['lpn_inpup_nothing'])?>,
	lpn_inpup_status: <?=json_encode($ec_lang['lpn_inpup_status'])?>,
	lpn_inpup_h_changed: <?=json_encode($ec_lang['lpn_inpup_h_changed'])?>,
	lpn_inpup_row: <?=json_encode($ec_lang['lpn_inpup_row'])?>,
	lpn_inpup_more: <?=json_encode($ec_lang['lpn_inpup_more'])?>,
	lpn_inpup_blank: <?=json_encode($ec_lang['lpn_inpup_blank'])?>,
	lpn_inpup_h_added: <?=json_encode($ec_lang['lpn_inpup_h_added'])?>,
	lpn_inpup_h_kept: <?=json_encode($ec_lang['lpn_inpup_h_kept'])?>,
	lpn_inpup_h_na: <?=json_encode($ec_lang['lpn_inpup_h_na'])?>,
	lpn_inpup_na_general: <?=json_encode($ec_lang['lpn_inpup_na_general'])?>,
	lpn_inpup_na_type: <?=json_encode($ec_lang['lpn_inpup_na_type'])?>,
	lpn_inpup_na_owned: <?=json_encode($ec_lang['lpn_inpup_na_owned'])?>,
	lpn_inpup_na_roughness: <?=json_encode($ec_lang['lpn_inpup_na_roughness'])?>,
	lpn_inpup_na_geo: <?=json_encode($ec_lang['lpn_inpup_na_geo'])?>,
	lpn_inpup_na_refs: <?=json_encode($ec_lang['lpn_inpup_na_refs'])?>,
	lpn_inpup_na_msx: <?=json_encode($ec_lang['lpn_inpup_na_msx'])?>,
	lpn_inpup_refused_heading: <?=json_encode($ec_lang['lpn_inpup_refused_heading'])?>,
	lpn_inpup_refused_lead: <?=json_encode($ec_lang['lpn_inpup_refused_lead'])?>,
	lpn_inpup_unit_row: <?=json_encode($ec_lang['lpn_inpup_unit_row'])?>,
	lpn_inpup_method_row: <?=json_encode($ec_lang['lpn_inpup_method_row'])?>,
	lpn_inpup_refused_lead_formula: <?=json_encode($ec_lang['lpn_inpup_refused_lead_formula'])?>,
	lpn_inpup_refused_lead_both: <?=json_encode($ec_lang['lpn_inpup_refused_lead_both'])?>,
	lpn_inpup_failed: <?=json_encode($ec_lang['lpn_inpup_failed'])?>,
	lpn_inpup_i_positions: <?=json_encode($ec_lang['lpn_inpup_i_positions'])?>,
	lpn_inpup_i_connections: <?=json_encode($ec_lang['lpn_inpup_i_connections'])?>,
	lpn_inpup_i_descriptions: <?=json_encode($ec_lang['lpn_inpup_i_descriptions'])?>,
	lpn_inpup_i_patterns: <?=json_encode($ec_lang['lpn_inpup_i_patterns'])?>,
	lpn_inpup_i_curves: <?=json_encode($ec_lang['lpn_inpup_i_curves'])?>,
	lpn_inpup_i_controls: <?=json_encode($ec_lang['lpn_inpup_i_controls'])?>,
	lpn_inpup_i_rules: <?=json_encode($ec_lang['lpn_inpup_i_rules'])?>,
	lpn_inpup_i_options: <?=json_encode($ec_lang['lpn_inpup_i_options'])?>,
	lpn_gjup_lead: <?=json_encode($ec_lang['lpn_gjup_lead'])?>,
	lpn_gjup_title: <?=json_encode($ec_lang['lpn_gjup_title'])?>,
	lpn_gjup_h_notes: <?=json_encode($ec_lang['lpn_gjup_h_notes'])?>,
	lpn_file_type_desc: <?=json_encode($ec_lang['lpn_file_type_desc'])?>,
	lpn_status_file_opened: <?=json_encode($ec_lang['lpn_status_file_opened'])?>,
	lpn_status_already_open: <?=json_encode($ec_lang['lpn_status_already_open'])?>,
	lpn_status_already_open_dirty: <?=json_encode($ec_lang['lpn_status_already_open_dirty'])?>,
	lpn_status_saved: <?=json_encode($ec_lang['lpn_status_saved'])?>,
	lpn_status_reverted: <?=json_encode($ec_lang['lpn_status_reverted'])?>,
	lpn_close_save_confirm: <?=json_encode($ec_lang['lpn_close_save_confirm'])?>,
	lpn_close_browser_confirm: <?=json_encode($ec_lang['lpn_close_browser_confirm'])?>,
	lpn_close_discard: <?=json_encode($ec_lang['lpn_close_discard'])?>,
	lpn_cancel: <?=json_encode($ec_lang['lpn_cancel'])?>,
	lpn_revert_confirm: <?=json_encode($ec_lang['lpn_revert_confirm'])?>,
	lpn_file_needs_reopen: <?=json_encode($ec_lang['lpn_file_needs_reopen'])?>,
	lpn_file_write_failed: <?=json_encode($ec_lang['lpn_file_write_failed'])?>,
	lpn_file_changed_elsewhere: <?=json_encode($ec_lang['lpn_file_changed_elsewhere'])?>,
	lpn_lock_somebody: <?=json_encode($ec_lang['lpn_lock_somebody'])?>,
	lpn_lock_open_heading: <?=json_encode($ec_lang['lpn_lock_open_heading'])?>,
	lpn_lock_open_readonly: <?=json_encode($ec_lang['lpn_lock_open_readonly'])?>,
	lpn_lock_break: <?=json_encode($ec_lang['lpn_lock_break'])?>,
	lpn_lock_open_inuse: <?=json_encode($ec_lang['lpn_lock_open_inuse'])?>,
	lpn_lock_open_care: <?=json_encode($ec_lang['lpn_lock_open_care'])?>,
	lpn_lock_age_inuse: <?=json_encode($ec_lang['lpn_lock_age_inuse'])?>,
	lpn_lock_age_saved: <?=json_encode($ec_lang['lpn_lock_age_saved'])?>,
	lpn_lock_age_never_saved: <?=json_encode($ec_lang['lpn_lock_age_never_saved'])?>,
	lpn_lock_age_edited: <?=json_encode($ec_lang['lpn_lock_age_edited'])?>,
	lpn_lock_age_unknown: <?=json_encode($ec_lang['lpn_lock_age_unknown'])?>,
	lpn_lock_open_choices_ask: <?=json_encode($ec_lang['lpn_lock_open_choices_ask'])?>,
	lpn_lock_ask: <?=json_encode($ec_lang['lpn_lock_ask'])?>,
	lpn_lock_ask_prompt: <?=json_encode($ec_lang['lpn_lock_ask_prompt'])?>,
	lpn_lock_ask_sent: <?=json_encode($ec_lang['lpn_lock_ask_sent'])?>,
	lpn_lock_ask_failed: <?=json_encode($ec_lang['lpn_lock_ask_failed'])?>,
	lpn_lock_open_cancelled: <?=json_encode($ec_lang['lpn_lock_open_cancelled'])?>,
	lpn_copy_title: <?=json_encode($ec_lang['lpn_copy_title'])?>,
	lpn_copy_body: <?=json_encode($ec_lang['lpn_copy_body'])?>,
	lpn_copy_body_nodate: <?=json_encode($ec_lang['lpn_copy_body_nodate'])?>,
	lpn_copy_original: <?=json_encode($ec_lang['lpn_copy_original'])?>,
	lpn_copy_copy: <?=json_encode($ec_lang['lpn_copy_copy'])?>,
	lpn_copy_opened: <?=json_encode($ec_lang['lpn_copy_opened'])?>,
	lpn_copy_opened_unsaved: <?=json_encode($ec_lang['lpn_copy_opened_unsaved'])?>,
	lpn_copy_kept_link: <?=json_encode($ec_lang['lpn_copy_kept_link'])?>,
	lpn_lock_requested: <?=json_encode($ec_lang['lpn_lock_requested'])?>,
	lpn_ago_seconds: <?=json_encode($ec_lang['lpn_ago_seconds'])?>,
	lpn_ago_minutes: <?=json_encode($ec_lang['lpn_ago_minutes'])?>,
	lpn_ago_hours: <?=json_encode($ec_lang['lpn_ago_hours'])?>,
	lpn_ago_days: <?=json_encode($ec_lang['lpn_ago_days'])?>,
	lpn_ago_unknown: <?=json_encode($ec_lang['lpn_ago_unknown'])?>,
	lpn_lock_readonly_banner: <?=json_encode($ec_lang['lpn_lock_readonly_banner'])?>,
	lpn_lock_unavailable: <?=json_encode($ec_lang['lpn_lock_unavailable'])?>,
	lpn_lock_storage_error: <?=json_encode($ec_lang['lpn_lock_storage_error'])?>,
	lpn_lock_full_error: <?=json_encode($ec_lang['lpn_lock_full_error'])?>,
	lpn_lock_not_asked: <?=json_encode($ec_lang['lpn_lock_not_asked'])?>,
	lpn_lock_restored: <?=json_encode($ec_lang['lpn_lock_restored'])?>,
	lpn_lock_dismiss: <?=json_encode($ec_lang['lpn_lock_dismiss'])?>,
	lpn_file_relink: <?=json_encode($ec_lang['lpn_file_relink'])?>,
	lpn_file_reconnect: <?=json_encode($ec_lang['lpn_file_reconnect'])?>,
	lpn_file_reconnect_alert: <?=json_encode($ec_lang['lpn_file_reconnect_alert'])?>,
	lpn_saveas_same_file: <?=json_encode($ec_lang['lpn_saveas_same_file'])?>,
	lpn_saveas_overwrites_project: <?=json_encode($ec_lang['lpn_saveas_overwrites_project'])?>,
	lpn_saveas_overwrites_newer: <?=json_encode($ec_lang['lpn_saveas_overwrites_newer'])?>,
<?php   // The Open button on the toolbar (Task 246). It is icon-only there and carries a tip for
        // the same reason Save and Save as do. ?>
	lpn_file_saveas_tip_download: <?=json_encode($ec_lang['lpn_file_saveas_tip_download'])?>,
	lpn_file_upload_explain: <?=json_encode($ec_lang['lpn_file_upload_explain'])?>,
	lpn_status_uploaded: <?=json_encode($ec_lang['lpn_status_uploaded'])?>,
	lpn_status_downloaded: <?=json_encode($ec_lang['lpn_status_downloaded'])?>,
<?php // **THESE TWO ARE NO LONGER DRAWN** (2026-09-17). The pre-Save panel is one paragraph now,
      // and that paragraph is lpn_file_training_permission below. They are still supplied because
      // dev/lpn-spike/lock-initials-harness.js asserts their ABSENCE from the panel and needs their
      // text to do it -- a check that cannot name what it is looking for is no check. Whether the
      // keys themselves are debt is a judgement for Tom rather than a sweep: they are 27
      // translations of prose that may yet be wanted somewhere else. ?>
	lpn_file_training_1: <?=json_encode($ec_lang['lpn_file_training_1'])?>,
	lpn_file_training_2: <?=json_encode($ec_lang['lpn_file_training_2'])?>,
	lpn_file_training_permission: <?=json_encode($ec_lang['lpn_file_training_permission'])?>,
	lpn_prompt_project_name: <?=json_encode($ec_lang['lpn_prompt_project_name'])?>,
	lpn_status_closed_opened: <?=json_encode($ec_lang['lpn_status_closed_opened'])?>,
	lpn_status_closed_empty: <?=json_encode($ec_lang['lpn_status_closed_empty'])?>,
	lpn_storage_full: <?=json_encode($ec_lang['lpn_storage_full'])?>,
	lpn_storage_unreadable: <?=json_encode($ec_lang['lpn_storage_unreadable'])?>,
	lpn_backdrop_menu: <?=json_encode($ec_lang['lpn_backdrop_menu'])?>,
	lpn_map_attach_menu: <?=json_encode($ec_lang['lpn_map_attach_menu'])?>,
	lpn_map_attach_tip: <?=json_encode($ec_lang['lpn_map_attach_tip'])?>,
	lpn_map_attach_add: <?=json_encode($ec_lang['lpn_map_attach_add'])?>,
	lpn_map_attach_readjust: <?=json_encode($ec_lang['lpn_map_attach_readjust'])?>,
	lpn_map_attach_readjust_tip: <?=json_encode($ec_lang['lpn_map_attach_readjust_tip'])?>,
	lpn_map_attach_scale_from: <?=json_encode($ec_lang['lpn_map_attach_scale_from'])?>,
	lpn_map_attach_scale_from_prompt: <?=json_encode($ec_lang['lpn_map_attach_scale_from_prompt'])?>,
	lpn_map_attach_scale_from_bad: <?=json_encode($ec_lang['lpn_map_attach_scale_from_bad'])?>,
	lpn_map_attach_scale_from_done: <?=json_encode($ec_lang['lpn_map_attach_scale_from_done'])?>,
	lpn_map_attach_none: <?=json_encode($ec_lang['lpn_map_attach_none'])?>,
	lpn_map_attach_remove: <?=json_encode($ec_lang['lpn_map_attach_remove'])?>,
	lpn_map_attach_remove_tip: <?=json_encode($ec_lang['lpn_map_attach_remove_tip'])?>,
	lpn_map_attach_done: <?=json_encode($ec_lang['lpn_map_attach_done'])?>,
	lpn_map_attach_removed: <?=json_encode($ec_lang['lpn_map_attach_removed'])?>,
	lpn_mapgeo_intro: <?=json_encode($ec_lang['lpn_mapgeo_intro'])?>,
	lpn_mapgeo_step1: <?=json_encode($ec_lang['lpn_mapgeo_step1'])?>,
	lpn_mapgeo_step2: <?=json_encode($ec_lang['lpn_mapgeo_step2'])?>,
	lpn_mapgeo_hint1: <?=json_encode($ec_lang['lpn_mapgeo_hint1'])?>,
	lpn_mapgeo_readjust_intro: <?=json_encode($ec_lang['lpn_mapgeo_readjust_intro'])?>,
	lpn_mapgeo_hint2: <?=json_encode($ec_lang['lpn_mapgeo_hint2'])?>,
	lpn_mapgeo_gestures: <?=json_encode($ec_lang['lpn_mapgeo_gestures'])?>,
	lpn_mapgeo_dial_turn: <?=json_encode($ec_lang['lpn_mapgeo_dial_turn'])?>,
	lpn_mapgeo_dial_turn_read: <?=json_encode($ec_lang['lpn_mapgeo_dial_turn_read'])?>,
	lpn_mapgeo_dial_size: <?=json_encode($ec_lang['lpn_mapgeo_dial_size'])?>,
	lpn_mapgeo_dial_size_read: <?=json_encode($ec_lang['lpn_mapgeo_dial_size_read'])?>,
	lpn_mapgeo_dial_help: <?=json_encode($ec_lang['lpn_mapgeo_dial_help'])?>,
	lpn_mapgeo_place: <?=json_encode($ec_lang['lpn_mapgeo_place'])?>,
	lpn_mapgeo_finish: <?=json_encode($ec_lang['lpn_mapgeo_finish'])?>,
	lpn_mapgeo_cancelled: <?=json_encode($ec_lang['lpn_mapgeo_cancelled'])?>,
	lpn_mapgeo_locked: <?=json_encode($ec_lang['lpn_mapgeo_locked'])?>,
	lpn_backdrop_add: <?=json_encode($ec_lang['lpn_backdrop_add'])?>,
	lpn_backdrop_scale: <?=json_encode($ec_lang['lpn_backdrop_scale'])?>,
	lpn_backdrop_scale_entry: <?=json_encode($ec_lang['lpn_backdrop_scale_entry'])?>,
	lpn_backdrop_scale_from: <?=json_encode($ec_lang['lpn_backdrop_scale_from'])?>,
	lpn_backdrop_scale_from_prompt1: <?=json_encode($ec_lang['lpn_backdrop_scale_from_prompt1'])?>,
	lpn_backdrop_scale_from_prompt2: <?=json_encode($ec_lang['lpn_backdrop_scale_from_prompt2'])?>,
	lpn_backdrop_scale_entry_prompt: <?=json_encode($ec_lang['lpn_backdrop_scale_entry_prompt'])?>,
	lpn_backdrop_scale_entry_bad: <?=json_encode($ec_lang['lpn_backdrop_scale_entry_bad'])?>,
	lpn_backdrop_wld_bad: <?=json_encode($ec_lang['lpn_backdrop_wld_bad'])?>,
	lpn_backdrop_unreadable: <?=json_encode($ec_lang['lpn_backdrop_unreadable'])?>,
	lpn_backdrop_position: <?=json_encode($ec_lang['lpn_backdrop_position'])?>,
	lpn_backdrop_remove: <?=json_encode($ec_lang['lpn_backdrop_remove'])?>,
	lpn_backdrop_remove_confirm: <?=json_encode($ec_lang['lpn_backdrop_remove_confirm'])?>,
	lpn_backdrop_scale_prompt1: <?=json_encode($ec_lang['lpn_backdrop_scale_prompt1'])?>,
	lpn_backdrop_scale_prompt2: <?=json_encode($ec_lang['lpn_backdrop_scale_prompt2'])?>,
	lpn_backdrop_position_prompt1: <?=json_encode($ec_lang['lpn_backdrop_position_prompt1'])?>,
	lpn_backdrop_position_prompt2: <?=json_encode($ec_lang['lpn_backdrop_position_prompt2'])?>,
	lpn_backdrop_busy: <?=json_encode($ec_lang['lpn_backdrop_busy'])?>,
	lpn_backdrop_target_label: <?=json_encode($ec_lang['lpn_backdrop_target_label'])?>,
	lpn_backdrop_target_node: <?=json_encode($ec_lang['lpn_backdrop_target_node'])?>,
	lpn_backdrop_target_free: <?=json_encode($ec_lang['lpn_backdrop_target_free'])?>,
	lpn_backdrop_target_coords: <?=json_encode($ec_lang['lpn_backdrop_target_coords'])?>,
	lpn_backdrop_coords_prompt: <?=json_encode($ec_lang['lpn_backdrop_coords_prompt'])?>,
	lpn_backdrop_continue: <?=json_encode($ec_lang['lpn_backdrop_continue'])?>,
	lpn_tool_settings: <?=json_encode($ec_lang['lpn_tool_settings'])?>,
	lpn_settings_id_prefixes: <?=json_encode($ec_lang['lpn_settings_id_prefixes'])?>,
	lpn_settings_defaults: <?=json_encode($ec_lang['lpn_settings_defaults'])?>,
	lpn_settings_defaults_note: <?=json_encode($ec_lang['lpn_settings_defaults_note'])?>,
	<?php // Custom properties (ROADMAP Task 636): the design table under Settings > Elements, the
	      // rows it draws on every asset it applies to, and the sentence a value that breaks its
	      // own design carries in its tip. ?>
	lpn_cp_add: <?=json_encode($ec_lang['lpn_cp_add'])?>,
	lpn_cp_add_tip: <?=json_encode($ec_lang['lpn_cp_add_tip'])?>,
	lpn_cp_applies: <?=json_encode($ec_lang['lpn_cp_applies'])?>,
	lpn_cp_applies_tip: <?=json_encode($ec_lang['lpn_cp_applies_tip'])?>,
	lpn_cp_bad_case: <?=json_encode($ec_lang['lpn_cp_bad_case'])?>,
	lpn_cp_bad_chars: <?=json_encode($ec_lang['lpn_cp_bad_chars'])?>,
	lpn_cp_bad_high: <?=json_encode($ec_lang['lpn_cp_bad_high'])?>,
	lpn_cp_bad_integer: <?=json_encode($ec_lang['lpn_cp_bad_integer'])?>,
	lpn_cp_bad_length: <?=json_encode($ec_lang['lpn_cp_bad_length'])?>,
	lpn_cp_bad_low: <?=json_encode($ec_lang['lpn_cp_bad_low'])?>,
	lpn_cp_bad_minlength: <?=json_encode($ec_lang['lpn_cp_bad_minlength'])?>,
	lpn_cp_bad_number: <?=json_encode($ec_lang['lpn_cp_bad_number'])?>,
	lpn_cp_bad_space: <?=json_encode($ec_lang['lpn_cp_bad_space'])?>,
	lpn_cp_design: <?=json_encode($ec_lang['lpn_cp_design'])?>,
	lpn_cp_design_tip: <?=json_encode($ec_lang['lpn_cp_design_tip'])?>,
	lpn_cp_flag: <?=json_encode($ec_lang['lpn_cp_flag'])?>,
	lpn_valwarn_diameter: <?=json_encode($ec_lang['lpn_valwarn_diameter'])?>,
	lpn_valwarn_hw: <?=json_encode($ec_lang['lpn_valwarn_hw'])?>,
	lpn_valwarn_manning: <?=json_encode($ec_lang['lpn_valwarn_manning'])?>,
	lpn_valwarn_dw: <?=json_encode($ec_lang['lpn_valwarn_dw'])?>,
	lpn_valwarn_positive: <?=json_encode($ec_lang['lpn_valwarn_positive'])?>,
	lpn_valwarn_negative: <?=json_encode($ec_lang['lpn_valwarn_negative'])?>,
	lpn_valwarn_tank_levels: <?=json_encode($ec_lang['lpn_valwarn_tank_levels'])?>,
	lpn_cp_high: <?=json_encode($ec_lang['lpn_cp_high'])?>,
	lpn_cp_high_tip: <?=json_encode($ec_lang['lpn_cp_high_tip'])?>,
	lpn_cp_key: <?=json_encode($ec_lang['lpn_cp_key'])?>,
	lpn_cp_key_needed: <?=json_encode($ec_lang['lpn_cp_key_needed'])?>,
	lpn_cp_key_taken: <?=json_encode($ec_lang['lpn_cp_key_taken'])?>,
	lpn_cp_key_tip: <?=json_encode($ec_lang['lpn_cp_key_tip'])?>,
	lpn_cp_label: <?=json_encode($ec_lang['lpn_cp_label'])?>,
	lpn_cp_label_tip: <?=json_encode($ec_lang['lpn_cp_label_tip'])?>,
	lpn_cp_length: <?=json_encode($ec_lang['lpn_cp_length'])?>,
	lpn_cp_length_tip: <?=json_encode($ec_lang['lpn_cp_length_tip'])?>,
	lpn_cp_low: <?=json_encode($ec_lang['lpn_cp_low'])?>,
	lpn_cp_low_tip: <?=json_encode($ec_lang['lpn_cp_low_tip'])?>,
	lpn_cp_minlength: <?=json_encode($ec_lang['lpn_cp_minlength'])?>,
	lpn_cp_minlength_tip: <?=json_encode($ec_lang['lpn_cp_minlength_tip'])?>,
	lpn_cp_none: <?=json_encode($ec_lang['lpn_cp_none'])?>,
	lpn_cp_remove_tip: <?=json_encode($ec_lang['lpn_cp_remove_tip'])?>,
	lpn_cp_restrict: <?=json_encode($ec_lang['lpn_cp_restrict'])?>,
	lpn_cp_restrict_allow: <?=json_encode($ec_lang['lpn_cp_restrict_allow'])?>,
	lpn_cp_restrict_mode: <?=json_encode($ec_lang['lpn_cp_restrict_mode'])?>,
	lpn_cp_restrict_mode_tip: <?=json_encode($ec_lang['lpn_cp_restrict_mode_tip'])?>,
	lpn_cp_restrict_tip: <?=json_encode($ec_lang['lpn_cp_restrict_tip'])?>,
	lpn_cp_allow_tip: <?=json_encode($ec_lang['lpn_cp_allow_tip'])?>,
	lpn_cp_characters_tip: <?=json_encode($ec_lang['lpn_cp_characters_tip'])?>,
	lpn_cp_unnamed: <?=json_encode($ec_lang['lpn_cp_unnamed'])?>,
	lpn_cp_val_camel: <?=json_encode($ec_lang['lpn_cp_val_camel'])?>,
	lpn_cp_val_hyphen: <?=json_encode($ec_lang['lpn_cp_val_hyphen'])?>,
	lpn_cp_val_integer: <?=json_encode($ec_lang['lpn_cp_val_integer'])?>,
	lpn_cp_val_none: <?=json_encode($ec_lang['lpn_cp_val_none'])?>,
	lpn_cp_val_number: <?=json_encode($ec_lang['lpn_cp_val_number'])?>,
	lpn_cp_val_number_comma: <?=json_encode($ec_lang['lpn_cp_val_number_comma'])?>,
	lpn_cp_val_pascal: <?=json_encode($ec_lang['lpn_cp_val_pascal'])?>,
	lpn_cp_val_snake: <?=json_encode($ec_lang['lpn_cp_val_snake'])?>,
	lpn_cp_val_upper: <?=json_encode($ec_lang['lpn_cp_val_upper'])?>,
	lpn_cp_validate: <?=json_encode($ec_lang['lpn_cp_validate'])?>,
	lpn_cp_validate_tip: <?=json_encode($ec_lang['lpn_cp_validate_tip'])?>,
	lpn_settings_custom_props_note: <?=json_encode($ec_lang['lpn_settings_custom_props_note'])?>,
	lpn_settings_push_note: <?=json_encode($ec_lang['lpn_settings_push_note'])?>,
	lpn_settings_push_btn: <?=json_encode($ec_lang['lpn_settings_push_btn'])?>,
	lpn_push_confirm: <?=json_encode($ec_lang['lpn_push_confirm'])?>,
	lpn_push_properties: <?=json_encode($ec_lang['lpn_push_properties'])?>,
	lpn_push_assets: <?=json_encode($ec_lang['lpn_push_assets'])?>,
	lpn_push_none_displayed: <?=json_encode($ec_lang['lpn_push_none_displayed'])?>,
	lpn_push_nothing: <?=json_encode($ec_lang['lpn_push_nothing'])?>,
	lpn_push_no_change: <?=json_encode($ec_lang['lpn_push_no_change'])?>,
<?php // Scenarios (ROADMAP Task 184) -- the selector/readout in the map's status strip, the
      // override marker in every property row, and the two confirms that count what an action is
      // about to throw away. ?>
	lpn_scenario_label: <?=json_encode($ec_lang['lpn_scenario_label'])?>,
	lpn_scenario_base: <?=json_encode($ec_lang['lpn_scenario_base'])?>,
	lpn_scenario_overrides: <?=json_encode($ec_lang['lpn_scenario_overrides'])?>,
	lpn_scenario_menu: <?=json_encode($ec_lang['lpn_scenario_menu'])?>,
	lpn_scenario_tip: <?=json_encode($ec_lang['lpn_scenario_tip'])?>,
	lpn_scenario_mark_tip: <?=json_encode($ec_lang['lpn_scenario_mark_tip'])?>,
	lpn_scenario_mark_inh_tip: <?=json_encode($ec_lang['lpn_scenario_mark_inh_tip'])?>,
	lpn_scenario_overrides_tip: <?=json_encode($ec_lang['lpn_scenario_overrides_tip'])?>,
	lpn_scenario_new: <?=json_encode($ec_lang['lpn_scenario_new'])?>,
	lpn_scenario_new_name: <?=json_encode($ec_lang['lpn_scenario_new_name'])?>,
	lpn_scenario_prompt_name: <?=json_encode($ec_lang['lpn_scenario_prompt_name'])?>,
	lpn_scenario_rename: <?=json_encode($ec_lang['lpn_scenario_rename'])?>,
	lpn_scenario_delete: <?=json_encode($ec_lang['lpn_scenario_delete'])?>,
	lpn_scenario_delete_ask: <?=json_encode($ec_lang['lpn_scenario_delete_ask'])?>,
	lpn_scenario_delete_goes: <?=json_encode($ec_lang['lpn_scenario_delete_goes'])?>,
	lpn_scenario_delete_stays: <?=json_encode($ec_lang['lpn_scenario_delete_stays'])?>,
	lpn_scenario_delete_has_children: <?=json_encode($ec_lang['lpn_scenario_delete_has_children'])?>,
	lpn_scenario_deactivated: <?=json_encode($ec_lang['lpn_scenario_deactivated'])?>,
	lpn_scenario_delete_in_base: <?=json_encode($ec_lang['lpn_scenario_delete_in_base'])?>,
	lpn_scenario_only_deleted: <?=json_encode($ec_lang['lpn_scenario_only_deleted'])?>,
	lpn_scenario_delete_blocked: <?=json_encode($ec_lang['lpn_scenario_delete_blocked'])?>,
	lpn_scenario_basic: <?=json_encode($ec_lang['lpn_scenario_basic'])?>,
	lpn_scenario_basic_tip: <?=json_encode($ec_lang['lpn_scenario_basic_tip'])?>,
	lpn_scenario_basic_misfit: <?=json_encode($ec_lang['lpn_scenario_basic_misfit'])?>,
	lpn_scenario_basic_misfit_base: <?=json_encode($ec_lang['lpn_scenario_basic_misfit_base'])?>,
	lpn_scenario_copy: <?=json_encode($ec_lang['lpn_scenario_copy'])?>,
	lpn_scenario_copy_tip: <?=json_encode($ec_lang['lpn_scenario_copy_tip'])?>,
	lpn_scenario_copy_off: <?=json_encode($ec_lang['lpn_scenario_copy_off'])?>,
	lpn_sm_title: <?=json_encode($ec_lang['lpn_sm_title'])?>,
	lpn_sm_menu: <?=json_encode($ec_lang['lpn_sm_menu'])?>,
	lpn_pane_tab_scenarios: <?=json_encode($ec_lang['lpn_pane_tab_scenarios'])?>,
	lpn_sm_col_parent: <?=json_encode($ec_lang['lpn_sm_col_parent'])?>,
	lpn_sm_add_child: <?=json_encode($ec_lang['lpn_sm_add_child'])?>,
	lpn_sm_add_base: <?=json_encode($ec_lang['lpn_sm_add_base'])?>,
	lpn_sm_add_base_tip: <?=json_encode($ec_lang['lpn_sm_add_base_tip'])?>,
	lpn_sm_add_base_alt_tip: <?=json_encode($ec_lang['lpn_sm_add_base_alt_tip'])?>,
	lpn_sm_delete: <?=json_encode($ec_lang['lpn_sm_delete'])?>,
	lpn_sm_base_kept: <?=json_encode($ec_lang['lpn_sm_base_kept'])?>,
	lpn_sm_rename: <?=json_encode($ec_lang['lpn_sm_rename'])?>,
	lpn_sm_rename_alts_ask: <?=json_encode($ec_lang['lpn_sm_rename_alts_ask'])?>,
	lpn_sm_make_current: <?=json_encode($ec_lang['lpn_sm_make_current'])?>,
	lpn_sm_current_already: <?=json_encode($ec_lang['lpn_sm_current_already'])?>,
	lpn_sm_none_selected: <?=json_encode($ec_lang['lpn_sm_none_selected'])?>,
	lpn_sm_base_named: <?=json_encode($ec_lang['lpn_sm_base_named'])?>,
	lpn_sm_merge_up: <?=json_encode($ec_lang['lpn_sm_merge_up'])?>,
	lpn_sm_merge_up_tip: <?=json_encode($ec_lang['lpn_sm_merge_up_tip'])?>,
	lpn_sm_merge_up_root: <?=json_encode($ec_lang['lpn_sm_merge_up_root'])?>,
	lpn_sm_merge_none: <?=json_encode($ec_lang['lpn_sm_merge_none'])?>,
	lpn_sm_merge_pick: <?=json_encode($ec_lang['lpn_sm_merge_pick'])?>,
	lpn_sm_merge_ask: <?=json_encode($ec_lang['lpn_sm_merge_ask'])?>,
	lpn_sm_merge_skipped: <?=json_encode($ec_lang['lpn_sm_merge_skipped'])?>,
	lpn_sm_merge_line: <?=json_encode($ec_lang['lpn_sm_merge_line'])?>,
	lpn_sm_copy_up: <?=json_encode($ec_lang['lpn_sm_copy_up'])?>,
	lpn_sm_copy_up_tip: <?=json_encode($ec_lang['lpn_sm_copy_up_tip'])?>,
	lpn_sm_copy_up_root: <?=json_encode($ec_lang['lpn_sm_copy_up_root'])?>,
	lpn_sm_copy_none: <?=json_encode($ec_lang['lpn_sm_copy_none'])?>,
	lpn_sm_copy_pick: <?=json_encode($ec_lang['lpn_sm_copy_pick'])?>,
	lpn_sm_copy_ask: <?=json_encode($ec_lang['lpn_sm_copy_ask'])?>,
	lpn_sm_copy_skipped: <?=json_encode($ec_lang['lpn_sm_copy_skipped'])?>,
	lpn_sm_list_overrides: <?=json_encode($ec_lang['lpn_sm_list_overrides'])?>,
	lpn_sm_list_overrides_tip: <?=json_encode($ec_lang['lpn_sm_list_overrides_tip'])?>,
	lpn_sm_list_overrides_none: <?=json_encode($ec_lang['lpn_sm_list_overrides_none'])?>,
	lpn_ovl_title: <?=json_encode($ec_lang['lpn_ovl_title'])?>,
	lpn_ovl_note: <?=json_encode($ec_lang['lpn_ovl_note'])?>,
	lpn_ovl_group: <?=json_encode($ec_lang['lpn_ovl_group'])?>,
	lpn_ovl_col_override: <?=json_encode($ec_lang['lpn_ovl_col_override'])?>,
	lpn_ovl_col_inherited: <?=json_encode($ec_lang['lpn_ovl_col_inherited'])?>,
	lpn_ovl_col_inherited_tip: <?=json_encode($ec_lang['lpn_ovl_col_inherited_tip'])?>,
	lpn_ovl_same: <?=json_encode($ec_lang['lpn_ovl_same'])?>,
	lpn_ovl_same_tip: <?=json_encode($ec_lang['lpn_ovl_same_tip'])?>,
	lpn_ovl_clear_selected: <?=json_encode($ec_lang['lpn_ovl_clear_selected'])?>,
	lpn_ovl_clear_all: <?=json_encode($ec_lang['lpn_ovl_clear_all'])?>,
	lpn_ovl_clear_all_ask: <?=json_encode($ec_lang['lpn_ovl_clear_all_ask'])?>,
	lpn_ovl_clear_same: <?=json_encode($ec_lang['lpn_ovl_clear_same'])?>,
	lpn_ovl_clear_same_ask: <?=json_encode($ec_lang['lpn_ovl_clear_same_ask'])?>,
	lpn_ovl_pick_tip: <?=json_encode($ec_lang['lpn_ovl_pick_tip'])?>,
	lpn_ovl_bubble_off: <?=json_encode($ec_lang['lpn_ovl_bubble_off'])?>,
	lpn_ovl_bubble_moved: <?=json_encode($ec_lang['lpn_ovl_bubble_moved'])?>,
	lpn_ovm_child_ask: <?=json_encode($ec_lang['lpn_ovm_child_ask'])?>,
	lpn_ovm_child_tip: <?=json_encode($ec_lang['lpn_ovm_child_tip'])?>,
	lpn_ovm_push_ask: <?=json_encode($ec_lang['lpn_ovm_push_ask'])?>,
	lpn_ovm_push_others: <?=json_encode($ec_lang['lpn_ovm_push_others'])?>,
	lpn_ovm_push_ask_cur: <?=json_encode($ec_lang['lpn_ovm_push_ask_cur'])?>,
	lpn_ovm_push_tip: <?=json_encode($ec_lang['lpn_ovm_push_tip'])?>,
	lpn_ovm_dot_clear: <?=json_encode($ec_lang['lpn_ovm_dot_clear'])?>,
	lpn_ovm_dot_clear_one: <?=json_encode($ec_lang['lpn_ovm_dot_clear_one'])?>,
	lpn_ovm_dot_alt: <?=json_encode($ec_lang['lpn_ovm_dot_alt'])?>,
	lpn_ovm_dot_alt_shared: <?=json_encode($ec_lang['lpn_ovm_dot_alt_shared'])?>,
	lpn_ovm_dot_set: <?=json_encode($ec_lang['lpn_ovm_dot_set'])?>,
	lpn_ovm_dot_set_from: <?=json_encode($ec_lang['lpn_ovm_dot_set_from'])?>,
	lpn_sm_delete_alt_ask: <?=json_encode($ec_lang['lpn_sm_delete_alt_ask'])?>,
	lpn_sm_in_use: <?=json_encode($ec_lang['lpn_sm_in_use'])?>,
	lpn_sm_alt_delete_has_children: <?=json_encode($ec_lang['lpn_sm_alt_delete_has_children'])?>,
	lpn_sm_item_scenario: <?=json_encode($ec_lang['lpn_sm_item_scenario'])?>,
	lpn_sm_item_alternative: <?=json_encode($ec_lang['lpn_sm_item_alternative'])?>,
	lpn_sm_name_taken: <?=json_encode($ec_lang['lpn_sm_name_taken'])?>,
	lpn_sm_cycle: <?=json_encode($ec_lang['lpn_sm_cycle'])?>,
	lpn_sm_used_by: <?=json_encode($ec_lang['lpn_sm_used_by'])?>,
	lpn_sm_used_by_tip: <?=json_encode($ec_lang['lpn_sm_used_by_tip'])?>,
	lpn_sm_used_by_none: <?=json_encode($ec_lang['lpn_sm_used_by_none'])?>,
	lpn_sm_tree_all: <?=json_encode($ec_lang['lpn_sm_tree_all'])?>,
	lpn_sm_tree_unused: <?=json_encode($ec_lang['lpn_sm_tree_unused'])?>,
	lpn_sm_unused_none: <?=json_encode($ec_lang['lpn_sm_unused_none'])?>,
	lpn_sm_all_row_tip: <?=json_encode($ec_lang['lpn_sm_all_row_tip'])?>,
	lpn_sm_compare_tip: <?=json_encode($ec_lang['lpn_sm_compare_tip'])?>,
	lpn_sm_inherited: <?=json_encode($ec_lang['lpn_sm_inherited'])?>,
	lpn_sm_shared_note: <?=json_encode($ec_lang['lpn_sm_shared_note'])?>,
	lpn_scncmp_none_checked: <?=json_encode($ec_lang['lpn_scncmp_none_checked'])?>,
	lpn_alt_cat_topology_tip: <?=json_encode($ec_lang['lpn_alt_cat_topology_tip'])?>,
	lpn_settings_table_major: <?=json_encode($ec_lang['lpn_settings_table_major'])?>,
	lpn_settings_table_minor: <?=json_encode($ec_lang['lpn_settings_table_minor'])?>,
	lpn_settings_table_category: <?=json_encode($ec_lang['lpn_settings_table_category'])?>,
	lpn_settings_table_owner: <?=json_encode($ec_lang['lpn_settings_table_owner'])?>,
	lpn_settings_table_setting: <?=json_encode($ec_lang['lpn_settings_table_setting'])?>,
	lpn_settings_table_yes: <?=json_encode($ec_lang['lpn_settings_table_yes'])?>,
	lpn_settings_table_no: <?=json_encode($ec_lang['lpn_settings_table_no'])?>,
	lpn_settings_row_of: <?=json_encode($ec_lang['lpn_settings_row_of'])?>,
	lpn_settings_row_labels_field: <?=json_encode($ec_lang['lpn_settings_row_labels_field'])?>,
	lpn_settings_row_labels_part: <?=json_encode($ec_lang['lpn_settings_row_labels_part'])?>,
	lpn_settings_row_labels_customer: <?=json_encode($ec_lang['lpn_settings_row_labels_customer'])?>,
	lpn_settings_row_label_before: <?=json_encode($ec_lang['lpn_settings_row_label_before'])?>,
	lpn_settings_row_label_after: <?=json_encode($ec_lang['lpn_settings_row_label_after'])?>,
	lpn_settings_row_label_on: <?=json_encode($ec_lang['lpn_settings_row_label_on'])?>,
	lpn_settings_row_label_show: <?=json_encode($ec_lang['lpn_settings_row_label_show'])?>,
	lpn_settings_row_label_drop: <?=json_encode($ec_lang['lpn_settings_row_label_drop'])?>,
	lpn_settings_row_id_prefix: <?=json_encode($ec_lang['lpn_settings_row_id_prefix'])?>,
	lpn_settings_row_symbol_cap_multiple: <?=json_encode($ec_lang['lpn_settings_row_symbol_cap_multiple'])?>,
	lpn_settings_row_symbol_cap_percentile: <?=json_encode($ec_lang['lpn_settings_row_symbol_cap_percentile'])?>,
	lpn_settings_row_contour_labels: <?=json_encode($ec_lang['lpn_settings_row_contour_labels'])?>,
	lpn_settings_row_check_freq: <?=json_encode($ec_lang['lpn_settings_row_check_freq'])?>,
	lpn_settings_row_max_check: <?=json_encode($ec_lang['lpn_settings_row_max_check'])?>,
	lpn_settings_row_status_report: <?=json_encode($ec_lang['lpn_settings_row_status_report'])?>,
	lpn_settings_row_pda_src: <?=json_encode($ec_lang['lpn_settings_row_pda_src'])?>,
	lpn_settings_row_quality_option: <?=json_encode($ec_lang['lpn_settings_row_quality_option'])?>,
	lpn_settings_row_tolerance: <?=json_encode($ec_lang['lpn_settings_row_tolerance'])?>,
	lpn_settings_row_emitter_exponent_old: <?=json_encode($ec_lang['lpn_settings_row_emitter_exponent_old'])?>,
	lpn_settings_row_elev_source_old: <?=json_encode($ec_lang['lpn_settings_row_elev_source_old'])?>,
	lpn_settings_row_basemap: <?=json_encode($ec_lang['lpn_settings_row_basemap'])?>,
	lpn_settings_row_basemap_last: <?=json_encode($ec_lang['lpn_settings_row_basemap_last'])?>,
	lpn_settings_row_customer_max_width: <?=json_encode($ec_lang['lpn_settings_row_customer_max_width'])?>,
	lpn_settings_row_quality_step: <?=json_encode($ec_lang['lpn_settings_row_quality_step'])?>,
	lpn_settings_row_view: <?=json_encode($ec_lang['lpn_settings_row_view'])?>,
	lpn_settings_row_bubbles: <?=json_encode($ec_lang['lpn_settings_row_bubbles'])?>,
	lpn_settings_row_contour_show: <?=json_encode($ec_lang['lpn_settings_row_contour_show'])?>,
	lpn_settings_row_contour_fill: <?=json_encode($ec_lang['lpn_settings_row_contour_fill'])?>,
	lpn_settings_row_contour_opacity: <?=json_encode($ec_lang['lpn_settings_row_contour_opacity'])?>,
	lpn_settings_row_contour_interval: <?=json_encode($ec_lang['lpn_settings_row_contour_interval'])?>,
	lpn_settings_row_contour_buffer: <?=json_encode($ec_lang['lpn_settings_row_contour_buffer'])?>,
	lpn_settings_row_contour_terrain: <?=json_encode($ec_lang['lpn_settings_row_contour_terrain'])?>,
	lpn_settings_row_new_asset: <?=json_encode($ec_lang['lpn_settings_row_new_asset'])?>,
	lpn_settings_row_default: <?=json_encode($ec_lang['lpn_settings_row_default'])?>,
	lpn_settings_row_view_value: <?=json_encode($ec_lang['lpn_settings_row_view_value'])?>,
	lpn_settings_held_in: <?=json_encode($ec_lang['lpn_settings_held_in'])?>,
	lpn_settings_held_item: <?=json_encode($ec_lang['lpn_settings_held_item'])?>,
	lpn_ovm_restores: <?=json_encode($ec_lang['lpn_ovm_restores'])?>,
	lpn_settings_held_from: <?=json_encode($ec_lang['lpn_settings_held_from'])?>,
	lpn_settings_held_default: <?=json_encode($ec_lang['lpn_settings_held_default'])?>,
	lpn_settings_held_none: <?=json_encode($ec_lang['lpn_settings_held_none'])?>,
	lpn_settings_view_center: <?=json_encode($ec_lang['lpn_settings_view_center'])?>,
	lpn_settings_view_scale: <?=json_encode($ec_lang['lpn_settings_view_scale'])?>,
	lpn_settings_view_scale_tip: <?=json_encode($ec_lang['lpn_settings_view_scale_tip'])?>,
	lpn_settings_view_top_left: <?=json_encode($ec_lang['lpn_settings_view_top_left'])?>,
	lpn_settings_view_bottom_right: <?=json_encode($ec_lang['lpn_settings_view_bottom_right'])?>,
	lpn_settings_view_save: <?=json_encode($ec_lang['lpn_settings_view_save'])?>,
	lpn_settings_view_save_tip: <?=json_encode($ec_lang['lpn_settings_view_save_tip'])?>,
	lpn_settings_row_basemap_osm: <?=json_encode($ec_lang['lpn_settings_row_basemap_osm'])?>,
	lpn_settings_row_basemap_satellite: <?=json_encode($ec_lang['lpn_settings_row_basemap_satellite'])?>,
	lpn_settings_row_basemap_topo: <?=json_encode($ec_lang['lpn_settings_row_basemap_topo'])?>,
	lpn_settings_units_one_project: <?=json_encode($ec_lang['lpn_settings_units_one_project'])?>,
	lpn_settings_restore_base_only: <?=json_encode($ec_lang['lpn_settings_restore_base_only'])?>,
	lpn_settings_sym_all: <?=json_encode($ec_lang['lpn_settings_sym_all'])?>,
	lpn_settings_sym_customer: <?=json_encode($ec_lang['lpn_settings_sym_customer'])?>,
	lpn_settings_sym_node_colors: <?=json_encode($ec_lang['lpn_settings_sym_node_colors'])?>,
	lpn_settings_sym_link_colors: <?=json_encode($ec_lang['lpn_settings_sym_link_colors'])?>,
	lpn_settings_solver: <?=json_encode($ec_lang['lpn_settings_solver'])?>,
	lpn_settings_hydraulics: <?=json_encode($ec_lang['lpn_settings_hydraulics'])?>,
	lpn_settings_quality: <?=json_encode($ec_lang['lpn_settings_quality'])?>,
	lpn_settings_energy: <?=json_encode($ec_lang['lpn_settings_energy'])?>,
	lpn_time_scn_overrides: <?=json_encode($ec_lang['lpn_time_scn_overrides'])?>,
	lpn_alt_cat_physical: <?=json_encode($ec_lang['lpn_alt_cat_physical'])?>,
	lpn_alt_cat_demand: <?=json_encode($ec_lang['lpn_alt_cat_demand'])?>,
	lpn_alt_cat_topology: <?=json_encode($ec_lang['lpn_alt_cat_topology'])?>,
	lpn_alt_cat_initial: <?=json_encode($ec_lang['lpn_alt_cat_initial'])?>,
	lpn_alt_cat_constituent: <?=json_encode($ec_lang['lpn_alt_cat_constituent'])?>,
	lpn_alt_cat_fireflow: <?=json_encode($ec_lang['lpn_alt_cat_fireflow'])?>,
	lpn_alt_cat_energy: <?=json_encode($ec_lang['lpn_alt_cat_energy'])?>,
	lpn_settings_custom_props: <?=json_encode($ec_lang['lpn_settings_custom_props'])?>,
	lpn_alt_cat_text: <?=json_encode($ec_lang['lpn_alt_cat_text'])?>,
	lpn_alt_cat_presentation: <?=json_encode($ec_lang['lpn_alt_cat_presentation'])?>,
	lpn_settings_sec_calculation: <?=json_encode($ec_lang['lpn_settings_sec_calculation'])?>,
<?php // Task 721: the ready-made scenarios' names and tips, read by key through LPN_PRESET_SCENARIOS. ?>
	lpn_scenario_preset_flow_static: <?=json_encode($ec_lang['lpn_scenario_preset_flow_static'])?>,
	lpn_scenario_preset_flow_static_tip: <?=json_encode($ec_lang['lpn_scenario_preset_flow_static_tip'])?>,
	lpn_scenario_preset_flow_mid: <?=json_encode($ec_lang['lpn_scenario_preset_flow_mid'])?>,
	lpn_scenario_preset_flow_mid_tip: <?=json_encode($ec_lang['lpn_scenario_preset_flow_mid_tip'])?>,
	lpn_scenario_preset_flow_max: <?=json_encode($ec_lang['lpn_scenario_preset_flow_max'])?>,
	lpn_scenario_preset_flow_max_tip: <?=json_encode($ec_lang['lpn_scenario_preset_flow_max_tip'])?>,
	lpn_scenario_preset_average_day: <?=json_encode($ec_lang['lpn_scenario_preset_average_day'])?>,
	lpn_scenario_preset_average_day_tip: <?=json_encode($ec_lang['lpn_scenario_preset_average_day_tip'])?>,
	lpn_scenario_preset_max_day: <?=json_encode($ec_lang['lpn_scenario_preset_max_day'])?>,
	lpn_scenario_preset_mult_tip: <?=json_encode($ec_lang['lpn_scenario_preset_mult_tip'])?>,
	lpn_scenario_preset_peak_hour: <?=json_encode($ec_lang['lpn_scenario_preset_peak_hour'])?>,
	lpn_delete_drops_overrides: <?=json_encode($ec_lang['lpn_delete_drops_overrides'])?>,
	lpn_push_base_only: <?=json_encode($ec_lang['lpn_push_base_only'])?>,
	lpn_field_active: <?=json_encode($ec_lang['lpn_field_active'])?>,
	lpn_field_active_tip: <?=json_encode($ec_lang['lpn_field_active_tip'])?>,
<?php // **THE HYDRAULICS OPTIONS** (ROADMAP Task 553). lpn_settings_emitter_exponent WAS
      // deliberately unwired here from 2026-07-30, on the argument that nothing can create an
      // emitter -- true of a network somebody DRAWS and false of one read from an EPANET file,
      // which js/lpn-inp.js has imported [EMITTERS] from all along. Its row and these four came
      // back with Task 553; each one changes an answer in both engines. ?>
	lpn_settings_emitter_exponent: <?=json_encode($ec_lang['lpn_settings_emitter_exponent'])?>,
	lpn_settings_emitter_exponent_tip: <?=json_encode($ec_lang['lpn_settings_emitter_exponent_tip'])?>,
	lpn_settings_demand_model: <?=json_encode($ec_lang['lpn_settings_demand_model'])?>,
	lpn_settings_demand_model_tip: <?=json_encode($ec_lang['lpn_settings_demand_model_tip'])?>,
	lpn_settings_demand_model_dda: <?=json_encode($ec_lang['lpn_settings_demand_model_dda'])?>,
	lpn_settings_demand_model_pda: <?=json_encode($ec_lang['lpn_settings_demand_model_pda'])?>,
	lpn_settings_min_pressure: <?=json_encode($ec_lang['lpn_settings_min_pressure'])?>,
	lpn_settings_min_pressure_tip: <?=json_encode($ec_lang['lpn_settings_min_pressure_tip'])?>,
	lpn_settings_req_pressure: <?=json_encode($ec_lang['lpn_settings_req_pressure'])?>,
	lpn_settings_req_pressure_tip: <?=json_encode($ec_lang['lpn_settings_req_pressure_tip'])?>,
	lpn_settings_pressure_exponent: <?=json_encode($ec_lang['lpn_settings_pressure_exponent'])?>,
	lpn_settings_pressure_exponent_tip: <?=json_encode($ec_lang['lpn_settings_pressure_exponent_tip'])?>,
	lpn_engine_native_used: <?=json_encode($ec_lang['lpn_engine_native_used'])?>,
	lpn_engine_epanet_used: <?=json_encode($ec_lang['lpn_engine_epanet_used'])?>,
	lpn_diag_valve_conflict: <?=json_encode($ec_lang['lpn_diag_valve_conflict'])?>,
	lpn_diag_gpv_curve_order: <?=json_encode($ec_lang['lpn_diag_gpv_curve_order'])?>,
	lpn_diag_well_no_curve: <?=json_encode($ec_lang['lpn_diag_well_no_curve'])?>,
	lpn_diag_well_levels: <?=json_encode($ec_lang['lpn_diag_well_levels'])?>,
	lpn_field_well_pump_on: <?=json_encode($ec_lang['lpn_field_well_pump_on'])?>,
	lpn_field_well_pump_on_tip: <?=json_encode($ec_lang['lpn_field_well_pump_on_tip'])?>,
	lpn_field_well_pump_off: <?=json_encode($ec_lang['lpn_field_well_pump_off'])?>,
	lpn_field_well_pump_off_tip: <?=json_encode($ec_lang['lpn_field_well_pump_off_tip'])?>,
	lpn_tank_associated: <?=json_encode($ec_lang['lpn_tank_associated'])?>,
	lpn_diag_rules_refused: <?=json_encode($ec_lang['lpn_diag_rules_refused'])?>,
	lpn_diag_control_refused: <?=json_encode($ec_lang['lpn_diag_control_refused'])?>,
	lpn_diag_rule_step_refused: <?=json_encode($ec_lang['lpn_diag_rule_step_refused'])?>,
	lpn_diag_speed_pattern_refused: <?=json_encode($ec_lang['lpn_diag_speed_pattern_refused'])?>,
	lpn_diag_demand_pattern_refused: <?=json_encode($ec_lang['lpn_diag_demand_pattern_refused'])?>,
	lpn_diag_tank_curve_refused: <?=json_encode($ec_lang['lpn_diag_tank_curve_refused'])?>,
	lpn_diag_tank_levels_refused: <?=json_encode($ec_lang['lpn_diag_tank_levels_refused'])?>,
	lpn_diag_pda_pressure_gap: <?=json_encode($ec_lang['lpn_diag_pda_pressure_gap'])?>,
	lpn_diag_quality_refused: <?=json_encode($ec_lang['lpn_diag_quality_refused'])?>,
	lpn_diag_energy_refused: <?=json_encode($ec_lang['lpn_diag_energy_refused'])?>,
	lpn_diag_builtin_stopped: <?=json_encode($ec_lang['lpn_diag_builtin_stopped'])?>,
	lpn_diag_builtin_stopped_at: <?=json_encode($ec_lang['lpn_diag_builtin_stopped_at'])?>,
	lpn_diag_builtin_error: <?=json_encode($ec_lang['lpn_diag_builtin_error'])?>,
	lpn_gpv_one_point_note: <?=json_encode($ec_lang['lpn_gpv_one_point_note'])?>,
	lpn_result_delivered_demand: <?=json_encode($ec_lang['lpn_result_delivered_demand'])?>,
	lpn_result_delivered_demand_tip: <?=json_encode($ec_lang['lpn_result_delivered_demand_tip'])?>,
	lpn_result_demand_deficit: <?=json_encode($ec_lang['lpn_result_demand_deficit'])?>,
	lpn_result_demand_deficit_tip: <?=json_encode($ec_lang['lpn_result_demand_deficit_tip'])?>,
	lpn_pda_deficit_note: <?=json_encode($ec_lang['lpn_pda_deficit_note'])?>,
	lpn_velocity_warn: <?=json_encode($ec_lang['lpn_velocity_warn'])?>,
	lpn_velocity_warn_steady: <?=json_encode($ec_lang['lpn_velocity_warn_steady'])?>,
	lpn_velocity_warn_more: <?=json_encode($ec_lang['lpn_velocity_warn_more'])?>,
	lpn_settings_velocity_limit: <?=json_encode($ec_lang['lpn_settings_velocity_limit'])?>,
	lpn_settings_velocity_limit_tip: <?=json_encode($ec_lang['lpn_settings_velocity_limit_tip'])?>,
	lpn_settings_accuracy: <?=json_encode($ec_lang['lpn_settings_accuracy'])?>,
	lpn_settings_accuracy_tip: <?=json_encode($ec_lang['lpn_settings_accuracy_tip'])?>,
	lpn_settings_specific_gravity: <?=json_encode($ec_lang['lpn_settings_specific_gravity'])?>,
	lpn_settings_viscosity: <?=json_encode($ec_lang['lpn_settings_viscosity'])?>,
	lpn_settings_viscosity_tip: <?=json_encode($ec_lang['lpn_settings_viscosity_tip'])?>,
	lpn_settings_trials: <?=json_encode($ec_lang['lpn_settings_trials'])?>,
	lpn_settings_trials_tip: <?=json_encode($ec_lang['lpn_settings_trials_tip'])?>,
	bpn_demand_mult: <?=json_encode($ec_lang['bpn_demand_mult'])?>,
	lpn_settings_demand_multiplier_tip: <?=json_encode($ec_lang['lpn_settings_demand_multiplier_tip'])?>,
<?php // **AND THE FIVE THAT ACT INSIDE EPANET ALONE** (Task 553, under Tom's 2026-08-29 ruling that
      // a setting now needs a REASON not to have a row rather than a reason to have one). Each tip
      // names the solver that reads it, which is the whole difference between an honest control and
      // one a person cannot tell from a dead one. ?>
	lpn_settings_unbalanced: <?=json_encode($ec_lang['lpn_settings_unbalanced'])?>,
	lpn_settings_unbalanced_tip: <?=json_encode($ec_lang['lpn_settings_unbalanced_tip'])?>,
	lpn_settings_unbalanced_continue: <?=json_encode($ec_lang['lpn_settings_unbalanced_continue'])?>,
	lpn_settings_unbalanced_stop: <?=json_encode($ec_lang['lpn_settings_unbalanced_stop'])?>,
	lpn_settings_unbalanced_trials: <?=json_encode($ec_lang['lpn_settings_unbalanced_trials'])?>,
	lpn_settings_unbalanced_trials_tip: <?=json_encode($ec_lang['lpn_settings_unbalanced_trials_tip'])?>,
	lpn_settings_head_error: <?=json_encode($ec_lang['lpn_settings_head_error'])?>,
	lpn_settings_head_error_tip: <?=json_encode($ec_lang['lpn_settings_head_error_tip'])?>,
	lpn_settings_flow_change: <?=json_encode($ec_lang['lpn_settings_flow_change'])?>,
	lpn_settings_flow_change_tip: <?=json_encode($ec_lang['lpn_settings_flow_change_tip'])?>,
	lpn_settings_damp_limit: <?=json_encode($ec_lang['lpn_settings_damp_limit'])?>,
	lpn_settings_damp_limit_tip: <?=json_encode($ec_lang['lpn_settings_damp_limit_tip'])?>,
	lpn_settings_option_unset: <?=json_encode($ec_lang['lpn_settings_option_unset'])?>,
<?php // **ELEVATION ON CREATION** (Task 542). The row is built only on a geographic project with a
      // Mapbox token, but the STRINGS are supplied unconditionally: pageConfig is assembled once at
      // render time and the project can change without a reload. ?>
	lpn_elev_dem_none: <?=json_encode($ec_lang['lpn_elev_dem_none'])?>,
	lpn_elev_dem_sample: <?=json_encode($ec_lang['lpn_elev_dem_sample'])?>,
	lpn_elev_dem_sample_tip: <?=json_encode($ec_lang['lpn_elev_dem_sample_tip'])?>,
	lpn_elev_dem_use: <?=json_encode($ec_lang['lpn_elev_dem_use'])?>,
	lpn_elev_dem_use_tip: <?=json_encode($ec_lang['lpn_elev_dem_use_tip'])?>,
	lpn_elev_dem_said: <?=json_encode($ec_lang['lpn_elev_dem_said'])?>,
	lpn_dem_scenario: <?=json_encode($ec_lang['lpn_dem_scenario'])?>,
	lpn_dem_base: <?=json_encode($ec_lang['lpn_dem_base'])?>,
	lpn_shapes_every_scenario: <?=json_encode($ec_lang['lpn_shapes_every_scenario'])?>,
	lpn_shapes_this_scenario: <?=json_encode($ec_lang['lpn_shapes_this_scenario'])?>,
	lpn_library_import_every_scenario: <?=json_encode($ec_lang['lpn_library_import_every_scenario'])?>,
	lpn_settings_elev_source: <?=json_encode($ec_lang['lpn_settings_elev_source'])?>,
	lpn_settings_elev_source_tip: <?=json_encode($ec_lang['lpn_settings_elev_source_tip'])?>,
	lpn_settings_elev_source_typed: <?=json_encode($ec_lang['lpn_settings_elev_source_typed'])?>,
	lpn_settings_elev_source_dem: <?=json_encode($ec_lang['lpn_settings_elev_source_dem'])?>,
	lpn_settings_elev_source_follow: <?=json_encode($ec_lang['lpn_settings_elev_source_follow'])?>,
	lpn_follow_kept: <?=json_encode($ec_lang['lpn_follow_kept'])?>,
	lpn_follow_unavailable: <?=json_encode($ec_lang['lpn_follow_unavailable'])?>,
	lpn_follow_opened: <?=json_encode($ec_lang['lpn_follow_opened'])?>,
	lpn_field_dem_follow: <?=json_encode($ec_lang['lpn_field_dem_follow'])?>,
	lpn_field_dem_follow_tip: <?=json_encode($ec_lang['lpn_field_dem_follow_tip'])?>,

	lpn_saved_project: <?=json_encode($ec_lang['lpn_saved_project'])?>,
	lpn_saved_browser: <?=json_encode($ec_lang['lpn_saved_browser'])?>,
	lpn_saved_session: <?=json_encode($ec_lang['lpn_saved_session'])?>,
	lpn_pane_manage_cols_width: <?=json_encode($ec_lang['lpn_pane_manage_cols_width'])?>,
	lpn_pane_width_tip: <?=json_encode($ec_lang['lpn_pane_width_tip'])?>,
	lpn_settings_show_titles: <?=json_encode($ec_lang['lpn_settings_show_titles'])?>,
	lpn_settings_area_hint: <?=json_encode($ec_lang['lpn_settings_area_hint'])?>,
	lpn_settings_area_hint_tip: <?=json_encode($ec_lang['lpn_settings_area_hint_tip'])?>,
	lpn_settings_hover_card: <?=json_encode($ec_lang['lpn_settings_hover_card'])?>,
	lpn_settings_hover_card_tip: <?=json_encode($ec_lang['lpn_settings_hover_card_tip'])?>,
	lpn_settings_override_marks: <?=json_encode($ec_lang['lpn_settings_override_marks'])?>,
	lpn_settings_override_marks_tip: <?=json_encode($ec_lang['lpn_settings_override_marks_tip'])?>,
	lpn_clean_map: <?=json_encode($ec_lang['lpn_clean_map'])?>,
	lpn_clean_map_tip: <?=json_encode($ec_lang['lpn_clean_map_tip'])?>,
	lpn_settings_theme: <?=json_encode($ec_lang['lpn_settings_theme'])?>,
	lpn_settings_theme_tip: <?=json_encode($ec_lang['lpn_settings_theme_tip'])?>,
	lpn_theme_system: <?=json_encode($ec_lang['lpn_theme_system'])?>,
	lpn_theme_light: <?=json_encode($ec_lang['lpn_theme_light'])?>,
	lpn_theme_dark: <?=json_encode($ec_lang['lpn_theme_dark'])?>,
	lpn_theme_hc: <?=json_encode($ec_lang['lpn_theme_hc'])?>,
	lpn_theme_amber: <?=json_encode($ec_lang['lpn_theme_amber'])?>,
	lpn_theme_green: <?=json_encode($ec_lang['lpn_theme_green'])?>,
	lpn_theme_platinum: <?=json_encode($ec_lang['lpn_theme_platinum'])?>,
	lpn_theme_rounded: <?=json_encode($ec_lang['lpn_theme_rounded'])?>,
	lpn_theme_desktop: <?=json_encode($ec_lang['lpn_theme_desktop'])?>,
	lpn_theme_newspaper: <?=json_encode($ec_lang['lpn_theme_newspaper'])?>,
	lpn_theme_arcade: <?=json_encode($ec_lang['lpn_theme_arcade'])?>,
	lpn_theme_space: <?=json_encode($ec_lang['lpn_theme_space'])?>,
	lpn_theme_prairie: <?=json_encode($ec_lang['lpn_theme_prairie'])?>,
	lpn_settings_engine_native: <?=json_encode($ec_lang['lpn_settings_engine_native'])?>,
	lpn_settings_engine_native_tip: <?=json_encode($ec_lang['lpn_settings_engine_native_tip'])?>,
	lpn_engine_loading: <?=json_encode($ec_lang['lpn_engine_loading'])?>,
	lpn_engine_failed: <?=json_encode($ec_lang['lpn_engine_failed'])?>,
	lpn_engine_failed_why: <?=json_encode($ec_lang['lpn_engine_failed_why'])?>,
	lpn_engine_manning_note: <?=json_encode($ec_lang['lpn_engine_manning_note'])?>,
<?php   // EPANET said no (Task 471), and the controls it would have said no over (Task 466). ?>
	lpn_engine_refused: <?=json_encode($ec_lang['lpn_engine_refused'])?>,
	lpn_engine_refused_why: <?=json_encode($ec_lang['lpn_engine_refused_why'])?>,
	lpn_engine_refused_fallback: <?=json_encode($ec_lang['lpn_engine_refused_fallback'])?>,
	lpn_time_run_stopped: <?=json_encode($ec_lang['lpn_time_run_stopped'])?>,
	lpn_time_stat_stopped: <?=json_encode($ec_lang['lpn_time_stat_stopped'])?>,
	lpn_time_stopped_no_quality: <?=json_encode($ec_lang['lpn_time_stopped_no_quality'])?>,
	lpn_energy_stopped: <?=json_encode($ec_lang['lpn_energy_stopped'])?>,
	lpn_time_run_stopped_kept: <?=json_encode($ec_lang['lpn_time_run_stopped_kept'])?>,
	lpn_time_run_cut_off: <?=json_encode($ec_lang['lpn_time_run_cut_off'])?>,
	lpn_time_run_cut_off_full: <?=json_encode($ec_lang['lpn_time_run_cut_off_full'])?>,
	lpn_time_run_cut_off_empty: <?=json_encode($ec_lang['lpn_time_run_cut_off_empty'])?>,
	lpn_control_dangling_note: <?=json_encode($ec_lang['lpn_control_dangling_note'])?>,
	lpn_control_unreadable_note: <?=json_encode($ec_lang['lpn_control_unreadable_note'])?>,
	lpn_rule_dangling_note: <?=json_encode($ec_lang['lpn_rule_dangling_note'])?>,
	lpn_control_inactive_note: <?=json_encode($ec_lang['lpn_control_inactive_note'])?>,
	lpn_rule_inactive_note: <?=json_encode($ec_lang['lpn_rule_inactive_note'])?>,
	lpn_rule_unreadable_note: <?=json_encode($ec_lang['lpn_rule_unreadable_note'])?>,
	lpn_unit_unknown: <?=json_encode($ec_lang['lpn_unit_unknown'])?>,
	lpn_settings_text_size: <?=json_encode($ec_lang['lpn_settings_text_size'])?>,
	lpn_settings_symbol_size: <?=json_encode($ec_lang['lpn_settings_symbol_size'])?>,
	lpn_settings_link_width: <?=json_encode($ec_lang['lpn_settings_link_width'])?>,
	lpn_settings_show_arrows: <?=json_encode($ec_lang['lpn_settings_show_arrows'])?>,
	lpn_settings_show_arrows_tip: <?=json_encode($ec_lang['lpn_settings_show_arrows_tip'])?>,
	lpn_settings_align_labels: <?=json_encode($ec_lang['lpn_settings_align_labels'])?>,
	lpn_settings_readability_bias: <?=json_encode($ec_lang['lpn_settings_readability_bias'])?>,
	lpn_settings_readability_bias_tip: <?=json_encode($ec_lang['lpn_settings_readability_bias_tip'])?>,
	lpn_settings_mask_labels: <?=json_encode($ec_lang['lpn_settings_mask_labels'])?>,
	lpn_settings_text_halo: <?=json_encode($ec_lang['lpn_settings_text_halo'])?>,
	lpn_settings_text_halo_tip: <?=json_encode($ec_lang['lpn_settings_text_halo_tip'])?>,
	lpn_settings_label_max_width: <?=json_encode($ec_lang['lpn_settings_label_max_width'])?>,
	lpn_settings_label_max_width_tip: <?=json_encode($ec_lang['lpn_settings_label_max_width_tip'])?>,
	lpn_settings_label_always: <?=json_encode($ec_lang['lpn_settings_label_always'])?>,
	lpn_settings_symbol_cap_sentence: <?=json_encode($ec_lang['lpn_settings_symbol_cap_sentence'])?>,
	lpn_settings_symbol_cap_tip: <?=json_encode($ec_lang['lpn_settings_symbol_cap_tip'])?>,
	lpn_settings_leader_snap: <?=json_encode($ec_lang['lpn_settings_leader_snap'])?>,
	lpn_settings_symbol_opacity: <?=json_encode($ec_lang['lpn_settings_symbol_opacity'])?>,
	lpn_settings_backdrop_opacity: <?=json_encode($ec_lang['lpn_settings_backdrop_opacity'])?>,
	lpn_settings_basemap_style: <?=json_encode($ec_lang['lpn_settings_basemap_style'])?>,
	lpn_basemap_style_normal: <?=json_encode($ec_lang['lpn_basemap_style_normal'])?>,
	lpn_basemap_style_muted: <?=json_encode($ec_lang['lpn_basemap_style_muted'])?>,
	lpn_basemap_style_faded: <?=json_encode($ec_lang['lpn_basemap_style_faded'])?>,
	lpn_basemap_style_grayscale: <?=json_encode($ec_lang['lpn_basemap_style_grayscale'])?>,
	lpn_settings_legend_position: <?=json_encode($ec_lang['lpn_settings_legend_position'])?>,
	lpn_settings_legend_off: <?=json_encode($ec_lang['lpn_settings_legend_off'])?>,
	lpn_settings_snap_off: <?=json_encode($ec_lang['lpn_settings_snap_off'])?>,
	lpn_settings_legend_top_left: <?=json_encode($ec_lang['lpn_settings_legend_top_left'])?>,
	lpn_settings_legend_top_right: <?=json_encode($ec_lang['lpn_settings_legend_top_right'])?>,
	lpn_settings_legend_middle_left: <?=json_encode($ec_lang['lpn_settings_legend_middle_left'])?>,
	lpn_settings_legend_middle_right: <?=json_encode($ec_lang['lpn_settings_legend_middle_right'])?>,
	lpn_settings_legend_bottom_left: <?=json_encode($ec_lang['lpn_settings_legend_bottom_left'])?>,
	lpn_settings_legend_bottom_right: <?=json_encode($ec_lang['lpn_settings_legend_bottom_right'])?>,
<?php // Colour by value (ROADMAP Task 384) and the thematic map (Task 327) -- the Settings panel's
      // "Color by value" section and the on-map colour key. ?>
	lpn_settings_color_node_field: <?=json_encode($ec_lang['lpn_settings_color_node_field'])?>,
	lpn_settings_color_link_field: <?=json_encode($ec_lang['lpn_settings_color_link_field'])?>,
	lpn_settings_color_ramp: <?=json_encode($ec_lang['lpn_settings_color_ramp'])?>,
	lpn_settings_color_node_field_tip: <?=json_encode($ec_lang['lpn_settings_color_node_field_tip'])?>,
	lpn_settings_color_ramp_node_tip: <?=json_encode($ec_lang['lpn_settings_color_ramp_node_tip'])?>,
	lpn_settings_color_credits: <?=json_encode($ec_lang['lpn_settings_color_credits'])?>,
	lpn_color_ramp_epanet: <?=json_encode($ec_lang['lpn_color_ramp_epanet'])?>,
	lpn_color_ramp_viridis: <?=json_encode($ec_lang['lpn_color_ramp_viridis'])?>,
	lpn_color_ramp_gray: <?=json_encode($ec_lang['lpn_color_ramp_gray'])?>,
	lpn_settings_color_reverse: <?=json_encode($ec_lang['lpn_settings_color_reverse'])?>,
	lpn_color_none: <?=json_encode($ec_lang['lpn_color_none'])?>,
	lpn_settings_color_key_position: <?=json_encode($ec_lang['lpn_settings_color_key_position'])?>,
	lpn_settings_color_breaks: <?=json_encode($ec_lang['lpn_settings_color_breaks'])?>,
	lpn_settings_color_equal_intervals: <?=json_encode($ec_lang['lpn_settings_color_equal_intervals'])?>,
	lpn_settings_color_equal_counts: <?=json_encode($ec_lang['lpn_settings_color_equal_counts'])?>,
	lpn_settings_color_no_values: <?=json_encode($ec_lang['lpn_settings_color_no_values'])?>,
	calc_defaults: <?=json_encode($ec_lang['calc_defaults'])?>,
	lpn_confirm_restore_defaults: <?=json_encode($ec_lang['lpn_confirm_restore_defaults'])?>,
	lpn_settings_wipe_btn: <?=json_encode($ec_lang['lpn_settings_wipe_btn'])?>,
	lpn_confirm_wipe: <?=json_encode($ec_lang['lpn_confirm_wipe'])?>,
<?php   // Place-name search and terrain elevations (Task 507). js/lpn-search.js and
        // js/lpn-terrain.js read these by BRACKET lookup on EngCalcs.pageConfig, so
        // dev/scripts/pageconfig_check.php cannot see them -- each site carries its English
        // literal as the fallback, which is what shipped before these keys existed and is what a
        // missing entry here degrades to. Every string either feature shows is in this list,
        // consent dialogs included: a permission question in a language the reader does not have
        // is not a permission question. ?>
	lpn_search_menu: <?=json_encode($ec_lang['lpn_search_menu'])?>,
	lpn_search_tip: <?=json_encode($ec_lang['lpn_search_tip'])?>,
	lpn_search_bar: <?=json_encode($ec_lang['lpn_search_bar'])?>,
	lpn_search_consent_1: <?=json_encode($ec_lang['lpn_search_consent_1'])?>,
	lpn_search_consent_2: <?=json_encode($ec_lang['lpn_search_consent_2'])?>,
	lpn_search_consent_3: <?=json_encode($ec_lang['lpn_search_consent_3'])?>,
	lpn_search_consent_4: <?=json_encode($ec_lang['lpn_search_consent_4'])?>,
	lpn_search_refused: <?=json_encode($ec_lang['lpn_search_refused'])?>,
	lpn_search_prompt: <?=json_encode($ec_lang['lpn_search_prompt'])?>,
	lpn_search_empty: <?=json_encode($ec_lang['lpn_search_empty'])?>,
	lpn_search_working: <?=json_encode($ec_lang['lpn_search_working'])?>,
	lpn_search_busy: <?=json_encode($ec_lang['lpn_search_busy'])?>,
	lpn_search_choose: <?=json_encode($ec_lang['lpn_search_choose'])?>,
	lpn_search_nochoice: <?=json_encode($ec_lang['lpn_search_nochoice'])?>,
	lpn_search_badchoice: <?=json_encode($ec_lang['lpn_search_badchoice'])?>,
	lpn_search_none: <?=json_encode($ec_lang['lpn_search_none'])?>,
	lpn_search_rate: <?=json_encode($ec_lang['lpn_search_rate'])?>,
	lpn_search_http: <?=json_encode($ec_lang['lpn_search_http'])?>,
	lpn_search_timeout: <?=json_encode($ec_lang['lpn_search_timeout'])?>,
	lpn_search_unreadable: <?=json_encode($ec_lang['lpn_search_unreadable'])?>,
	lpn_search_offline: <?=json_encode($ec_lang['lpn_search_offline'])?>,
	lpn_search_toofast: <?=json_encode($ec_lang['lpn_search_toofast'])?>,
	lpn_search_nofetch: <?=json_encode($ec_lang['lpn_search_nofetch'])?>,
	lpn_terrain_accuracy: <?=json_encode($ec_lang['lpn_terrain_accuracy'])?>,
	lpn_terrain_consent_1: <?=json_encode($ec_lang['lpn_terrain_consent_1'])?>,
	lpn_terrain_consent_2: <?=json_encode($ec_lang['lpn_terrain_consent_2'])?>,
	lpn_terrain_consent_3: <?=json_encode($ec_lang['lpn_terrain_consent_3'])?>,
	lpn_terrain_consent_4: <?=json_encode($ec_lang['lpn_terrain_consent_4'])?>,
	lpn_terrain_refused: <?=json_encode($ec_lang['lpn_terrain_refused'])?>,
	lpn_terrain_confirm: <?=json_encode($ec_lang['lpn_terrain_confirm'])?>,
	lpn_terrain_confirm_default_1: <?=json_encode($ec_lang['lpn_terrain_confirm_default_1'])?>,
	lpn_terrain_confirm_default_2: <?=json_encode($ec_lang['lpn_terrain_confirm_default_2'])?>,
	lpn_terrain_keep: <?=json_encode($ec_lang['lpn_terrain_keep'])?>,
	lpn_terrain_undo: <?=json_encode($ec_lang['lpn_terrain_undo'])?>,
	lpn_terrain_requests: <?=json_encode($ec_lang['lpn_terrain_requests'])?>,
	lpn_terrain_busy: <?=json_encode($ec_lang['lpn_terrain_busy'])?>,
	lpn_terrain_offmap: <?=json_encode($ec_lang['lpn_terrain_offmap'])?>,
	lpn_terrain_too_wide: <?=json_encode($ec_lang['lpn_terrain_too_wide'])?>,
	lpn_terrain_cancelled: <?=json_encode($ec_lang['lpn_terrain_cancelled'])?>,
	lpn_terrain_nofetch: <?=json_encode($ec_lang['lpn_terrain_nofetch'])?>,
	lpn_terrain_working: <?=json_encode($ec_lang['lpn_terrain_working'])?>,
	lpn_terrain_denied: <?=json_encode($ec_lang['lpn_terrain_denied'])?>,
	lpn_terrain_failed: <?=json_encode($ec_lang['lpn_terrain_failed'])?>,
	lpn_terrain_rate_limited: <?=json_encode($ec_lang['lpn_terrain_rate_limited'])?>,
	lpn_terrain_http: <?=json_encode($ec_lang['lpn_terrain_http'])?>,
	lpn_terrain_no_place: <?=json_encode($ec_lang['lpn_terrain_no_place'])?>,
	lpn_terrain_done: <?=json_encode($ec_lang['lpn_terrain_done'])?>,
	lpn_terrain_missed: <?=json_encode($ec_lang['lpn_terrain_missed'])?>,
	lpn_terrain_partial: <?=json_encode($ec_lang['lpn_terrain_partial'])?>,
	lpn_terrain_will_ids: <?=json_encode($ec_lang['lpn_terrain_will_ids'])?>,
	lpn_terrain_keep_ids: <?=json_encode($ec_lang['lpn_terrain_keep_ids'])?>,
	lpn_terrain_filled_ids: <?=json_encode($ec_lang['lpn_terrain_filled_ids'])?>,
	lpn_terrain_blank_ids: <?=json_encode($ec_lang['lpn_terrain_blank_ids'])?>,
	lpn_terrain_ids_more: <?=json_encode($ec_lang['lpn_terrain_ids_more'])?>,
<?php   // Reading a surveyed point list (Task 592). js/lpn-survey.js reads these through a pageConfig
        // ALIAS, so dev/scripts/pageconfig_check.php sees every one of them and
        // dev/scripts/js_fallback_string_check.php holds each English literal in that file against
        // lib/lang.ec.en.php -- which is why this block is not the bracket-lookup arrangement the
        // search and terrain blocks above it are. ?>
	lpn_file_import_survey: <?=json_encode($ec_lang['lpn_file_import_survey'])?>,
	lpn_file_import_survey_tip: <?=json_encode($ec_lang['lpn_file_import_survey_tip'])?>,
	lpn_file_import_shapes: <?=json_encode($ec_lang['lpn_file_import_shapes'])?>,
	lpn_menu_back: <?=json_encode($ec_lang['lpn_menu_back'])?>,
	lpn_file_import_shapes_tip: <?=json_encode($ec_lang['lpn_file_import_shapes_tip'])?>,
	lpn_file_import_gjnet: <?=json_encode($ec_lang['lpn_file_import_gjnet'])?>,
	lpn_file_import_gjnet_tip: <?=json_encode($ec_lang['lpn_file_import_gjnet_tip'])?>,
	lpn_file_import_dxfnet: <?=json_encode($ec_lang['lpn_file_import_dxfnet'])?>,
	lpn_file_import_dxfnet_tip: <?=json_encode($ec_lang['lpn_file_import_dxfnet_tip'])?>,
	lpn_gjnet_refuse_crs: <?=json_encode($ec_lang['lpn_gjnet_refuse_crs'])?>,
	lpn_gjnet_refuse_empty: <?=json_encode($ec_lang['lpn_gjnet_refuse_empty'])?>,
	lpn_gjnet_target_node_type: <?=json_encode($ec_lang['lpn_gjnet_target_node_type'])?>,
	lpn_gjnet_target_custom: <?=json_encode($ec_lang['lpn_gjnet_target_custom'])?>,
	lpn_gjnet_target_skip: <?=json_encode($ec_lang['lpn_gjnet_target_skip'])?>,
	lpn_gjnet_points_heading: <?=json_encode($ec_lang['lpn_gjnet_points_heading'])?>,
	lpn_gjnet_lines_heading: <?=json_encode($ec_lang['lpn_gjnet_lines_heading'])?>,
	lpn_gjnet_no_fields: <?=json_encode($ec_lang['lpn_gjnet_no_fields'])?>,
	lpn_gjnet_col_field: <?=json_encode($ec_lang['lpn_gjnet_col_field'])?>,
	lpn_gjnet_col_example: <?=json_encode($ec_lang['lpn_gjnet_col_example'])?>,
	lpn_gjnet_col_fills: <?=json_encode($ec_lang['lpn_gjnet_col_fills'])?>,
	lpn_gjnet_col_unit: <?=json_encode($ec_lang['lpn_gjnet_col_unit'])?>,
	lpn_gjnet_beta: <?=json_encode($ec_lang['lpn_gjnet_beta'])?>,
	lpn_gjnet_beta_tip: <?=json_encode($ec_lang['lpn_gjnet_beta_tip'])?>,
	lpn_gjnet_intro: <?=json_encode($ec_lang['lpn_gjnet_intro'])?>,
	lpn_gjnet_other: <?=json_encode($ec_lang['lpn_gjnet_other'])?>,
	lpn_gjnet_tolerance: <?=json_encode($ec_lang['lpn_gjnet_tolerance'])?>,
	lpn_gjnet_tolerance_tip: <?=json_encode($ec_lang['lpn_gjnet_tolerance_tip'])?>,
	lpn_gjnet_working: <?=json_encode($ec_lang['lpn_gjnet_working'])?>,
	lpn_gjnet_title: <?=json_encode($ec_lang['lpn_gjnet_title'])?>,
	lpn_gjnet_report_lead: <?=json_encode($ec_lang['lpn_gjnet_report_lead'])?>,
	lpn_gjnet_and_more: <?=json_encode($ec_lang['lpn_gjnet_and_more'])?>,
	lpn_gjnet_note_crs: <?=json_encode($ec_lang['lpn_gjnet_note_crs'])?>,
	lpn_gjnet_note_crs_nad83: <?=json_encode($ec_lang['lpn_gjnet_note_crs_nad83'])?>,
	lpn_gjnet_note_skip_geometry: <?=json_encode($ec_lang['lpn_gjnet_note_skip_geometry'])?>,
	lpn_gjnet_note_skip_kind: <?=json_encode($ec_lang['lpn_gjnet_note_skip_kind'])?>,
	lpn_gjnet_note_skip_position: <?=json_encode($ec_lang['lpn_gjnet_note_skip_position'])?>,
	lpn_gjnet_note_skip_id: <?=json_encode($ec_lang['lpn_gjnet_note_skip_id'])?>,
	lpn_gjnet_note_skip_no_node: <?=json_encode($ec_lang['lpn_gjnet_note_skip_no_node'])?>,
	lpn_gjnet_note_skip_loop: <?=json_encode($ec_lang['lpn_gjnet_note_skip_loop'])?>,
	lpn_gjnet_note_id_new: <?=json_encode($ec_lang['lpn_gjnet_note_id_new'])?>,
	lpn_gjnet_note_id_dup: <?=json_encode($ec_lang['lpn_gjnet_note_id_dup'])?>,
	lpn_gjnet_note_unmapped_id_point: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_id_point'])?>,
	lpn_gjnet_note_unmapped_id_line: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_id_line'])?>,
	lpn_gjnet_note_skip_short: <?=json_encode($ec_lang['lpn_gjnet_note_skip_short'])?>,
	lpn_gjnet_note_elev_taken: <?=json_encode($ec_lang['lpn_gjnet_note_elev_taken'])?>,
	lpn_gjnet_note_default_elev_added: <?=json_encode($ec_lang['lpn_gjnet_note_default_elev_added'])?>,
	lpn_gjnet_note_demand_kept: <?=json_encode($ec_lang['lpn_gjnet_note_demand_kept'])?>,
	lpn_gjnet_note_parts: <?=json_encode($ec_lang['lpn_gjnet_note_parts'])?>,
	lpn_gjnet_note_parts_points: <?=json_encode($ec_lang['lpn_gjnet_note_parts_points'])?>,
	lpn_gjnet_note_junction_added: <?=json_encode($ec_lang['lpn_gjnet_note_junction_added'])?>,
	lpn_gjnet_note_end_moved: <?=json_encode($ec_lang['lpn_gjnet_note_end_moved'])?>,
	lpn_gjnet_note_end_on_pipe: <?=json_encode($ec_lang['lpn_gjnet_note_end_on_pipe'])?>,
	lpn_gjnet_note_z: <?=json_encode($ec_lang['lpn_gjnet_note_z'])?>,
	lpn_gjnet_note_default_elev: <?=json_encode($ec_lang['lpn_gjnet_note_default_elev'])?>,
	lpn_gjnet_note_unmapped_elev: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_elev'])?>,
	lpn_gjnet_note_default_demand: <?=json_encode($ec_lang['lpn_gjnet_note_default_demand'])?>,
	lpn_gjnet_note_unmapped_demand: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_demand'])?>,
	lpn_gjnet_note_default_diameter: <?=json_encode($ec_lang['lpn_gjnet_note_default_diameter'])?>,
	lpn_gjnet_note_unmapped_diameter: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_diameter'])?>,
	lpn_gjnet_note_default_roughness: <?=json_encode($ec_lang['lpn_gjnet_note_default_roughness'])?>,
	lpn_gjnet_note_unmapped_roughness: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_roughness'])?>,
	lpn_gjnet_note_default_k: <?=json_encode($ec_lang['lpn_gjnet_note_default_k'])?>,
	lpn_gjnet_note_unmapped_k: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_k'])?>,
	lpn_gjnet_note_default_tank: <?=json_encode($ec_lang['lpn_gjnet_note_default_tank'])?>,
	lpn_gjnet_note_length_auto: <?=json_encode($ec_lang['lpn_gjnet_note_length_auto'])?>,
	lpn_gjnet_note_unmapped_length: <?=json_encode($ec_lang['lpn_gjnet_note_unmapped_length'])?>,
	lpn_gjnet_note_value_unread: <?=json_encode($ec_lang['lpn_gjnet_note_value_unread'])?>,
	lpn_gjnet_note_field_skipped: <?=json_encode($ec_lang['lpn_gjnet_note_field_skipped'])?>,
	lpn_gjnet_note_field_custom: <?=json_encode($ec_lang['lpn_gjnet_note_field_custom'])?>,
	lpn_gjnet_note_results: <?=json_encode($ec_lang['lpn_gjnet_note_results'])?>,
	lpn_gjnet_note_demand_rows: <?=json_encode($ec_lang['lpn_gjnet_note_demand_rows'])?>,
	lpn_gjnet_note_pipe_type: <?=json_encode($ec_lang['lpn_gjnet_note_pipe_type'])?>,
	lpn_gjnet_note_pattern_conflict: <?=json_encode($ec_lang['lpn_gjnet_note_pattern_conflict'])?>,
	lpn_gjnet_note_end_off_node: <?=json_encode($ec_lang['lpn_gjnet_note_end_off_node'])?>,
	lpn_gjnet_note_not_held: <?=json_encode($ec_lang['lpn_gjnet_note_not_held'])?>,
	lpn_dxfnet_note_layer_foreign: <?=json_encode($ec_lang['lpn_dxfnet_note_layer_foreign'])?>,
	lpn_dxfnet_note_layer_unknown: <?=json_encode($ec_lang['lpn_dxfnet_note_layer_unknown'])?>,
	lpn_dxfnet_note_alternative: <?=json_encode($ec_lang['lpn_dxfnet_note_alternative'])?>,
	lpn_dxfnet_note_alt_read: <?=json_encode($ec_lang['lpn_dxfnet_note_alt_read'])?>,
	lpn_dxfnet_note_curve_differs: <?=json_encode($ec_lang['lpn_dxfnet_note_curve_differs'])?>,
	lpn_dxfnet_note_shapes: <?=json_encode($ec_lang['lpn_dxfnet_note_shapes'])?>,
	lpn_dxfnet_note_entity_unread: <?=json_encode($ec_lang['lpn_dxfnet_note_entity_unread'])?>,
	lpn_dxfnet_note_paper_space: <?=json_encode($ec_lang['lpn_dxfnet_note_paper_space'])?>,
	lpn_dxfnet_note_tag_unknown: <?=json_encode($ec_lang['lpn_dxfnet_note_tag_unknown'])?>,
	lpn_dxfnet_note_block_unknown: <?=json_encode($ec_lang['lpn_dxfnet_note_block_unknown'])?>,
	lpn_dxfnet_note_bad_id: <?=json_encode($ec_lang['lpn_dxfnet_note_bad_id'])?>,
	lpn_dxfnet_note_dup_id: <?=json_encode($ec_lang['lpn_dxfnet_note_dup_id'])?>,
	lpn_dxfnet_note_no_position: <?=json_encode($ec_lang['lpn_dxfnet_note_no_position'])?>,
	lpn_dxfnet_note_link_no_block: <?=json_encode($ec_lang['lpn_dxfnet_note_link_no_block'])?>,
	lpn_dxfnet_note_block_no_line: <?=json_encode($ec_lang['lpn_dxfnet_note_block_no_line'])?>,
	lpn_dxfnet_note_line_no_block: <?=json_encode($ec_lang['lpn_dxfnet_note_line_no_block'])?>,
	lpn_dxfnet_note_end_ambiguous: <?=json_encode($ec_lang['lpn_dxfnet_note_end_ambiguous'])?>,
	lpn_dxfnet_note_end_no_node: <?=json_encode($ec_lang['lpn_dxfnet_note_end_no_node'])?>,
	lpn_dxfnet_note_end_loop: <?=json_encode($ec_lang['lpn_dxfnet_note_end_loop'])?>,
	lpn_dxfnet_note_pump_no_curve: <?=json_encode($ec_lang['lpn_dxfnet_note_pump_no_curve'])?>,
	lpn_dxfnet_note_crs_unknown: <?=json_encode($ec_lang['lpn_dxfnet_note_crs_unknown'])?>,
	lpn_dxfnet_note_method: <?=json_encode($ec_lang['lpn_dxfnet_note_method'])?>,
	lpn_dxfnet_note_geo_export: <?=json_encode($ec_lang['lpn_dxfnet_note_geo_export'])?>,
	lpn_dxfnet_note_sections_read: <?=json_encode($ec_lang['lpn_dxfnet_note_sections_read'])?>,
	lpn_dxfnet_note_sections_unread: <?=json_encode($ec_lang['lpn_dxfnet_note_sections_unread'])?>,
	lpn_dxfnet_count_nodes: <?=json_encode($ec_lang['lpn_dxfnet_count_nodes'])?>,
	lpn_dxfnet_count_links: <?=json_encode($ec_lang['lpn_dxfnet_count_links'])?>,
	lpn_dxfnet_count_customers: <?=json_encode($ec_lang['lpn_dxfnet_count_customers'])?>,
	lpn_dxfnet_held_custom: <?=json_encode($ec_lang['lpn_dxfnet_held_custom'])?>,
	lpn_dxfnet_held_text: <?=json_encode($ec_lang['lpn_dxfnet_held_text'])?>,
	lpn_dxfnet_note_unit_unknown: <?=json_encode($ec_lang['lpn_dxfnet_note_unit_unknown'])?>,
	lpn_dxfnet_note_coord_unit: <?=json_encode($ec_lang['lpn_dxfnet_note_coord_unit'])?>,
	lpn_dxfnet_note_customer_loose: <?=json_encode($ec_lang['lpn_dxfnet_note_customer_loose'])?>,
	lpn_dxfnet_note_not_held: <?=json_encode($ec_lang['lpn_dxfnet_note_not_held'])?>,
	lpn_dxfnet_none: <?=json_encode($ec_lang['lpn_dxfnet_none'])?>,
	lpn_dxfnet_report_lead: <?=json_encode($ec_lang['lpn_dxfnet_report_lead'])?>,
	lpn_file_import_dxf: <?=json_encode($ec_lang['lpn_file_import_dxf'])?>,
	lpn_file_import_dxf_tip: <?=json_encode($ec_lang['lpn_file_import_dxf_tip'])?>,
	lpn_file_import_shp: <?=json_encode($ec_lang['lpn_file_import_shp'])?>,
	lpn_file_import_shp_tip: <?=json_encode($ec_lang['lpn_file_import_shp_tip'])?>,
	lpn_dxf_import_skipped: <?=json_encode($ec_lang['lpn_dxf_import_skipped'])?>,
	lpn_dxf_import_skipped_one: <?=json_encode($ec_lang['lpn_dxf_import_skipped_one'])?>,
	lpn_dxf_import_inblocks: <?=json_encode($ec_lang['lpn_dxf_import_inblocks'])?>,
	lpn_dxf_import_bulge: <?=json_encode($ec_lang['lpn_dxf_import_bulge'])?>,
	lpn_dxf_import_bulge_one: <?=json_encode($ec_lang['lpn_dxf_import_bulge_one'])?>,
	lpn_dxf_import_units: <?=json_encode($ec_lang['lpn_dxf_import_units'])?>,
	lpn_dxf_import_refuse_geo: <?=json_encode($ec_lang['lpn_dxf_import_refuse_geo'])?>,
	lpn_dxf_import_unreadable: <?=json_encode($ec_lang['lpn_dxf_import_unreadable'])?>,
	lpn_dxf_import_binary: <?=json_encode($ec_lang['lpn_dxf_import_binary'])?>,
	lpn_shapes_import_frame: <?=json_encode($ec_lang['lpn_shapes_import_frame'])?>,
	lpn_shapes_frame_xy: <?=json_encode($ec_lang['lpn_shapes_frame_xy'])?>,
	lpn_shapes_frame_latlon: <?=json_encode($ec_lang['lpn_shapes_frame_latlon'])?>,
	lpn_shp_import_skipped: <?=json_encode($ec_lang['lpn_shp_import_skipped'])?>,
	lpn_shp_import_skipped_one: <?=json_encode($ec_lang['lpn_shp_import_skipped_one'])?>,
	lpn_shp_import_attrs: <?=json_encode($ec_lang['lpn_shp_import_attrs'])?>,
	lpn_shp_import_noprj: <?=json_encode($ec_lang['lpn_shp_import_noprj'])?>,
	lpn_shp_import_prj_same: <?=json_encode($ec_lang['lpn_shp_import_prj_same'])?>,
	lpn_shp_import_converted: <?=json_encode($ec_lang['lpn_shp_import_converted'])?>,
	lpn_shp_import_prj_other: <?=json_encode($ec_lang['lpn_shp_import_prj_other'])?>,
	lpn_shp_import_refuse_local: <?=json_encode($ec_lang['lpn_shp_import_refuse_local'])?>,
	lpn_shp_import_refuse_crs: <?=json_encode($ec_lang['lpn_shp_import_refuse_crs'])?>,
	lpn_shp_import_refuse_range: <?=json_encode($ec_lang['lpn_shp_import_refuse_range'])?>,
	lpn_shp_import_noshp: <?=json_encode($ec_lang['lpn_shp_import_noshp'])?>,
	lpn_shp_import_manyshp: <?=json_encode($ec_lang['lpn_shp_import_manyshp'])?>,
	lpn_shp_import_unreadable: <?=json_encode($ec_lang['lpn_shp_import_unreadable'])?>,
	lpn_shp_import_pick_hint: <?=json_encode($ec_lang['lpn_shp_import_pick_hint'])?>,
	lpn_shp_import_webmerc_ask: <?=json_encode($ec_lang['lpn_shp_import_webmerc_ask'])?>,
	lpn_shp_import_webmerc_far_ask: <?=json_encode($ec_lang['lpn_shp_import_webmerc_far_ask'])?>,
	lpn_shp_import_webmerc_ok: <?=json_encode($ec_lang['lpn_shp_import_webmerc_ok'])?>,
	lpn_shp_import_reprojected: <?=json_encode($ec_lang['lpn_shp_import_reprojected'])?>,
	lpn_shp_import_unplaced: <?=json_encode($ec_lang['lpn_shp_import_unplaced'])?>,
	lpn_shp_import_unplaced_one: <?=json_encode($ec_lang['lpn_shp_import_unplaced_one'])?>,
	lpn_shapes_import_none: <?=json_encode($ec_lang['lpn_shapes_import_none'])?>,
	lpn_shp_import_convert_hint: <?=json_encode($ec_lang['lpn_shp_import_convert_hint'])?>,
	lpn_shp_import_damaged: <?=json_encode($ec_lang['lpn_shp_import_damaged'])?>,
	lpn_shp_import_deleted: <?=json_encode($ec_lang['lpn_shp_import_deleted'])?>,
	lpn_shp_import_deleted_one: <?=json_encode($ec_lang['lpn_shp_import_deleted_one'])?>,
	lpn_dxf_import_paperspace: <?=json_encode($ec_lang['lpn_dxf_import_paperspace'])?>,
	lpn_shapes_import_more: <?=json_encode($ec_lang['lpn_shapes_import_more'])?>,
	lpn_geojson_import_done: <?=json_encode($ec_lang['lpn_geojson_import_done'])?>,
	lpn_geojson_import_done_one: <?=json_encode($ec_lang['lpn_geojson_import_done_one'])?>,
	lpn_geojson_import_renamed: <?=json_encode($ec_lang['lpn_geojson_import_renamed'])?>,
	lpn_geojson_import_renamed_one: <?=json_encode($ec_lang['lpn_geojson_import_renamed_one'])?>,
	lpn_geojson_import_skipped_one: <?=json_encode($ec_lang['lpn_geojson_import_skipped_one'])?>,
	lpn_geojson_import_holes_one: <?=json_encode($ec_lang['lpn_geojson_import_holes_one'])?>,
	lpn_geojson_import_parts_one: <?=json_encode($ec_lang['lpn_geojson_import_parts_one'])?>,
	lpn_geojson_import_skipped: <?=json_encode($ec_lang['lpn_geojson_import_skipped'])?>,
	lpn_geojson_import_why_network: <?=json_encode($ec_lang['lpn_geojson_import_why_network'])?>,
	lpn_geojson_import_why_geometry: <?=json_encode($ec_lang['lpn_geojson_import_why_geometry'])?>,
	lpn_geojson_import_why_position: <?=json_encode($ec_lang['lpn_geojson_import_why_position'])?>,
	lpn_geojson_import_holes: <?=json_encode($ec_lang['lpn_geojson_import_holes'])?>,
	lpn_geojson_import_parts: <?=json_encode($ec_lang['lpn_geojson_import_parts'])?>,
	lpn_geojson_import_local: <?=json_encode($ec_lang['lpn_geojson_import_local'])?>,
	lpn_geojson_import_unreadable: <?=json_encode($ec_lang['lpn_geojson_import_unreadable'])?>,
	lpn_survey_read_error: <?=json_encode($ec_lang['lpn_survey_read_error'])?>,
	lpn_survey_cancelled: <?=json_encode($ec_lang['lpn_survey_cancelled'])?>,
	lpn_survey_err_empty: <?=json_encode($ec_lang['lpn_survey_err_empty'])?>,
	lpn_survey_err_unreadable: <?=json_encode($ec_lang['lpn_survey_err_unreadable'])?>,
	lpn_survey_err_ambiguous_coord: <?=json_encode($ec_lang['lpn_survey_err_ambiguous_coord'])?>,
	lpn_survey_err_no_points: <?=json_encode($ec_lang['lpn_survey_err_no_points'])?>,
	lpn_survey_format_label: <?=json_encode($ec_lang['lpn_survey_format_label'])?>,
	lpn_survey_format_internal: <?=json_encode($ec_lang['lpn_survey_format_internal'])?>,
	lpn_survey_create: <?=json_encode($ec_lang['lpn_survey_create'])?>,
	lpn_survey_note_header_unread: <?=json_encode($ec_lang['lpn_survey_note_header_unread'])?>,
	lpn_survey_type_label: <?=json_encode($ec_lang['lpn_survey_type_label'])?>,
	lpn_survey_confirm_junction: <?=json_encode($ec_lang['lpn_survey_confirm_junction'])?>,
	lpn_survey_confirm_reservoir: <?=json_encode($ec_lang['lpn_survey_confirm_reservoir'])?>,
	lpn_survey_confirm_tank: <?=json_encode($ec_lang['lpn_survey_confirm_tank'])?>,
	lpn_survey_report_junction: <?=json_encode($ec_lang['lpn_survey_report_junction'])?>,
	lpn_survey_report_reservoir: <?=json_encode($ec_lang['lpn_survey_report_reservoir'])?>,
	lpn_survey_report_tank: <?=json_encode($ec_lang['lpn_survey_report_tank'])?>,
	lpn_survey_report_clean: <?=json_encode($ec_lang['lpn_survey_report_clean'])?>,
	lpn_survey_report_notes: <?=json_encode($ec_lang['lpn_survey_report_notes'])?>,
	lpn_survey_sev_error: <?=json_encode($ec_lang['lpn_survey_sev_error'])?>,
	lpn_survey_sev_warning: <?=json_encode($ec_lang['lpn_survey_sev_warning'])?>,
	lpn_survey_note_line: <?=json_encode($ec_lang['lpn_survey_note_line'])?>,
	lpn_survey_note_row_short: <?=json_encode($ec_lang['lpn_survey_note_row_short'])?>,
	lpn_survey_note_coord_missing: <?=json_encode($ec_lang['lpn_survey_note_coord_missing'])?>,
	lpn_survey_note_bad_coord: <?=json_encode($ec_lang['lpn_survey_note_bad_coord'])?>,
	lpn_survey_note_coord_range: <?=json_encode($ec_lang['lpn_survey_note_coord_range'])?>,
	lpn_survey_note_bad_elev: <?=json_encode($ec_lang['lpn_survey_note_bad_elev'])?>,
	lpn_survey_note_ambiguous_elev: <?=json_encode($ec_lang['lpn_survey_note_ambiguous_elev'])?>,
	lpn_survey_note_blank_rows: <?=json_encode($ec_lang['lpn_survey_note_blank_rows'])?>,
	lpn_survey_note_id_duplicate: <?=json_encode($ec_lang['lpn_survey_note_id_duplicate'])?>,
	lpn_survey_note_id_taken: <?=json_encode($ec_lang['lpn_survey_note_id_taken'])?>,
	lpn_survey_note_id_invalid: <?=json_encode($ec_lang['lpn_survey_note_id_invalid'])?>,
	lpn_survey_codes_toggle: <?=json_encode($ec_lang['lpn_survey_codes_toggle'])?>,
	lpn_survey_codes_tip: <?=json_encode($ec_lang['lpn_survey_codes_tip'])?>,
	lpn_survey_codes_col_code: <?=json_encode($ec_lang['lpn_survey_codes_col_code'])?>,
	lpn_survey_codes_col_type: <?=json_encode($ec_lang['lpn_survey_codes_col_type'])?>,
	lpn_survey_codes_add: <?=json_encode($ec_lang['lpn_survey_codes_add'])?>,
	lpn_survey_codes_remove: <?=json_encode($ec_lang['lpn_survey_codes_remove'])?>,
	lpn_survey_confirm_coded: <?=json_encode($ec_lang['lpn_survey_confirm_coded'])?>,
	lpn_survey_report_coded: <?=json_encode($ec_lang['lpn_survey_report_coded'])?>,
	lpn_survey_note_code_unknown: <?=json_encode($ec_lang['lpn_survey_note_code_unknown'])?>,
	lpn_survey_note_code_two_nodes: <?=json_encode($ec_lang['lpn_survey_note_code_two_nodes'])?>,
	lpn_survey_note_code_unread: <?=json_encode($ec_lang['lpn_survey_note_code_unread'])?>,
	lpn_survey_note_vertex_text: <?=json_encode($ec_lang['lpn_survey_note_vertex_text'])?>,
	lpn_survey_note_join_missing: <?=json_encode($ec_lang['lpn_survey_note_join_missing'])?>,
	lpn_survey_note_join_no_line: <?=json_encode($ec_lang['lpn_survey_note_join_no_line'])?>,
	lpn_survey_note_pipe_one_node: <?=json_encode($ec_lang['lpn_survey_note_pipe_one_node'])?>,
	lpn_survey_note_line_one_point: <?=json_encode($ec_lang['lpn_survey_note_line_one_point'])?>,
	lpn_survey_note_vertices: <?=json_encode($ec_lang['lpn_survey_note_vertices'])?>,
	lpn_survey_note_no_desc: <?=json_encode($ec_lang['lpn_survey_note_no_desc'])?>,
	lpn_survey_note_ring_junction: <?=json_encode($ec_lang['lpn_survey_note_ring_junction'])?>,
	lpn_survey_note_pipe_zero_length: <?=json_encode($ec_lang['lpn_survey_note_pipe_zero_length'])?>,
	lpn_survey_note_node_on_pipe: <?=json_encode($ec_lang['lpn_survey_note_node_on_pipe'])?>,
	lpn_new_create: <?=json_encode($ec_lang['lpn_new_create'])?>,
};
</script>
<script src="/engcalcs/js/PipeHydraulics.lib.js?v=<?=filemtime(__DIR__.'/js/PipeHydraulics.lib.js')?>"></script>
<script src="/engcalcs/js/lpn-solver.js?v=<?=filemtime(__DIR__.'/js/lpn-solver.js')?>"></script>
<script src="/engcalcs/js/lpn-epanet.js?v=<?=filemtime(__DIR__.'/js/lpn-epanet.js')?>"></script>
<?php // THE CLOCK LOADS BEFORE THE READER (ROADMAP Task 423). js/lpn-inp.js tests for
      // EngCalcs.lpnPatternMake and degrades AUDIBLY when it is absent -- reporting
      // [PATTERNS], [CONTROLS] and [TIMES] as unread -- so the order of these two tags is
      // the difference between importing a pattern and reporting that one was dropped. ?>
<script src="/engcalcs/js/lpn-patterns.js?v=<?=filemtime(__DIR__.'/js/lpn-patterns.js')?>"></script>
<script src="/engcalcs/js/lpn-inp.js?v=<?=filemtime(__DIR__.'/js/lpn-inp.js')?>"></script>
<?php // The GeoJSON writer (ROADMAP Task 728). Pure; reads EngCalcs.lpnNumText from lpn-inp.js, so AFTER it. ?>
<script src="/engcalcs/js/lpn-geojson.js?v=<?=filemtime(__DIR__.'/js/lpn-geojson.js')?>"></script>
<script src="/engcalcs/js/lpn-gisread.js?v=<?=filemtime(__DIR__.'/js/lpn-gisread.js')?>"></script>
<?php // The clock's RUN half (ROADMAP Task 248). AFTER lpn-patterns.js, which it reads for
      // lpnParseTime, lpnTimeText and lpnTimesDefaults; BEFORE looped-network.js, which calls
      // EngCalcs.lpnTimeInit() at script scope to register its own bottom-pane tab. Get this
      // order wrong and the Time tab simply never appears, silently. ?>
<script src="/engcalcs/js/lpn-time.js?v=<?=filemtime(__DIR__.'/js/lpn-time.js')?>"></script>
<?php // The built-in solver's own period loop and water-quality pass (Task 733, slice 7). AFTER
      // lpn-solver.js and lpn-patterns.js, which it reads at call time; lpn-time.js asks for it
      // through EngCalcs.lpnNativeRun and works without it, so a failed load costs only the
      // built-in solver's periods, which then go to EPANET. ?>
<script src="/engcalcs/js/lpn-native-msx.js?v=<?=filemtime(__DIR__.'/js/lpn-native-msx.js')?>"></script>
<script src="/engcalcs/js/lpn-native-run.js?v=<?=filemtime(__DIR__.'/js/lpn-native-run.js')?>"></script>
<script src="/engcalcs/js/lpn-net.js?v=<?=filemtime(__DIR__.'/js/lpn-net.js')?>"></script>
<?php // Rule-based controls, the language (ROADMAP Task 248.03). Pure grammar and unit kinds, no
      // DOM. BEFORE looped-network.js, whose modelRules() parses and converts every rule on the
      // way to the engine; without it no [RULES] section is written and a rule-driven network
      // solves as though its rules were not there. ?>
<script src="/engcalcs/js/lpn-rules.js?v=<?=filemtime(__DIR__.'/js/lpn-rules.js')?>"></script>
<?php // What a pipe's minor loss is MADE OF (ROADMAP Task 590): named fittings, quantities and
      // the sum, plus the coefficient table it seeds from. Pure arithmetic, no DOM, and BEFORE
      // looped-network.js, which reads EngCalcs.lpnFittingsSum on every k it shows. ?>
<script src="/engcalcs/js/lpn-fittings.js?v=<?=filemtime(__DIR__.'/js/lpn-fittings.js')?>"></script>
<?php // The pure geometry/collision halves of the map editor (ROADMAP Task 293) -- must precede
      // looped-network.js, which reads EngCalcs.lpnGeom/lpnCollide as it defines itself. ?>
<script src="/engcalcs/js/lpn-geom.js?v=<?=filemtime(__DIR__.'/js/lpn-geom.js')?>"></script>
<script src="/engcalcs/js/lpn-collide.js?v=<?=filemtime(__DIR__.'/js/lpn-collide.js')?>"></script>
<script src="/engcalcs/js/lpn-profile.js?v=<?=filemtime(__DIR__.'/js/lpn-profile.js')?>"></script>
<?php // The contour plot's pure half (Task 600): triangulation, zones, bands. No DOM; BEFORE
      // looped-network.js, which reads EngCalcs.lpnContour on every colour pass. ?>
<script src="/engcalcs/js/lpn-contour.js?v=<?=filemtime(__DIR__.'/js/lpn-contour.js')?>"></script>
<script src="/engcalcs/js/lpn-georef.js?v=<?=filemtime(__DIR__.'/js/lpn-georef.js')?>"></script>
<?php // **THE TRANSFORM, AND IT IS THE LOADER THAT SHIPS HERE, NOT THE LIBRARY** (Task 641 phase
      // 5). js/lpn-crs.js is a few kilobytes and fetches js/vendor/proj4.js (130 KB) and the 5,240
      // definitions (62 KB gzipped) only once a PROJECTED project actually needs them -- which is
      // never, for the majority who work in latitude and longitude, where tiles go straight into
      // the Mercator frame with no transform at all. Putting 190 KB on every page load to serve
      // the minority is the shape of decision that put the EPANET engine on the critical path. ?>
<script src="/engcalcs/js/lpn-crs.js?v=<?=filemtime(__DIR__.'/js/lpn-crs.js')?>"></script>
<?php // The colour catalogue and the swatch GEOMETRY (js/lpn-ramps.js). Pure arithmetic, no DOM:
      // the strip in the Coloring controls asks it how wide each box is rather than counting on
      // flex, which is how the first swatch came to eat the whole strip. ?>
<script src="/engcalcs/js/lpn-ramps.js?v=<?=filemtime(__DIR__.'/js/lpn-ramps.js')?>"></script>
<?php // Place-name search and its own consent gate (ROADMAP Task 437). BEFORE looped-network.js,
      // which calls EngCalcs.lpnSearchInit() at script scope -- the same ordering rule lpn-time.js
      // is under, and with the same silent failure if it is broken: the View row simply never
      // appears. ?>
<script src="/engcalcs/js/lpn-search.js?v=<?=filemtime(__DIR__.'/js/lpn-search.js')?>"></script>
<script src="/engcalcs/js/lpn-gis.js?v=<?=filemtime(__DIR__.'/js/lpn-gis.js')?>"></script>
<?php // Elevations from the land surface, and its own consent gate (ROADMAP Task 497). BEFORE
      // looped-network.js, which calls EngCalcs.lpnTerrainInit() at script scope -- same ordering
      // rule as lpn-search.js above, same silent failure if it is broken: the View row simply
      // never appears. ?>
<script src="/engcalcs/js/lpn-terrain.js?v=<?=filemtime(__DIR__.'/js/lpn-terrain.js')?>"></script>
<?php // The whole-system fire flow sweep (ROADMAP Task 530). Pure arithmetic, no DOM and no
      // strings of its own; it reads EngCalcs.G through js/lpn-solver.js, so it must follow that
      // tag, and BEFORE looped-network.js, which reads EngCalcs.lpnFireFlowDefaults when the box
      // is opened. ?>
<script src="/engcalcs/js/lpn-fireflow.js?v=<?=filemtime(__DIR__.'/js/lpn-fireflow.js')?>"></script>
<?php // Criticality analysis (Tom, 2026-09-30). Pure arithmetic like the fire flow sweep, and BEFORE
      // looped-network.js for the same reason; absent, the Run button does nothing. ?>
<script src="/engcalcs/js/lpn-criticality.js?v=<?=filemtime(__DIR__.'/js/lpn-criticality.js')?>"></script>
<script src="/engcalcs/js/lpn-demandscale.js?v=<?=filemtime(__DIR__.'/js/lpn-demandscale.js')?>"></script>
<?php // A fire for a stated duration inside a run (Task 578). Pure, BEFORE looped-network.js; absent, the
      // box does not offer it. ?>
<script src="/engcalcs/js/lpn-durfire.js?v=<?=filemtime(__DIR__.'/js/lpn-durfire.js')?>"></script>
<?php // A table as TSV, CSV or ODS (Tom, 2026-10-06). Pure, no DOM; BEFORE looped-network.js, whose Tables
      // pane menu calls EngCalcs.lpnTableCsv() and lpnTableOds(). ?>
<script src="/engcalcs/js/lpn-tablefile.js?v=<?=filemtime(__DIR__.'/js/lpn-tablefile.js')?>"></script>
<?php // Reading a surveyed point list from a text file (ROADMAP Task 592). Pure parsing and column
      // mapping, no DOM, and no request of any kind. BEFORE looped-network.js, which calls
      // EngCalcs.lpnSurveyParse() when somebody picks a file; absent, the button reports that the
      // file could not be read, which is a lie about the file. ?>
<script src="/engcalcs/js/lpn-survey.js?v=<?=filemtime(__DIR__.'/js/lpn-survey.js')?>"></script>
<?php // Calibration files and their statistics (ROADMAP Task 601). Pure parsing and arithmetic, no
      // DOM. BEFORE looped-network.js, which reads EngCalcs.lpnCalib when the Calibration report
      // opens; absent, the report draws nothing. ?>
<script src="/engcalcs/js/lpn-calib.js?v=<?=filemtime(__DIR__.'/js/lpn-calib.js')?>"></script>
<?php // Writing a DXF file of the model (ROADMAP Task 772). Pure text, no DOM, no request. BEFORE
      // looped-network.js, which calls EngCalcs.lpnDxfWrite() when File > Export DXF file is chosen. ?>
<script src="/engcalcs/js/lpn-dxf.js?v=<?=filemtime(__DIR__.'/js/lpn-dxf.js')?>"></script>
<?php // Writing a .wtg project of the model (ROADMAP Task 749). No DOM; the 658 KB SQLite engine it needs
      // (js/vendor/sql-wasm.*) is fetched only when File > Export > .wtg file is used. BEFORE looped-network.js. ?>
<script src="/engcalcs/js/lpn-wtg-export.js?v=<?=filemtime(__DIR__.'/js/lpn-wtg-export.js')?>"></script>
<?php // Reading a DXF file this page wrote, as a network (ROADMAP Task 772, slice 1). Pure text, no DOM, no request;
      // uses EngCalcs.lpnDxfRead (lpn-gisread.js) and lpn-dxf.js's constants. BEFORE looped-network.js, which
      // calls EngCalcs.lpnDxfNetRead() when File > Import > Network > DXF file is chosen. ?>
<script src="/engcalcs/js/lpn-dxf-read.js?v=<?=filemtime(__DIR__.'/js/lpn-dxf-read.js')?>"></script>
<script src="/engcalcs/js/looped-network.js?v=<?=filemtime(__DIR__.'/js/looped-network.js')?>"></script>
<script>
<?php echoCookieScript(); ?>
</script>
<?php
echoFooter("EngCalcs", false, false, false); // no site-nav row, no legal row (both live in the Help
// menu), and no W3C validator badges -- those only appear in DEBUG_MODE, but on a full-window map
// editor anything below the canvas is drawing room, and in dev they were a scrollable strip under
// the map (Tom, 2026-08-15).
// and the examples gallery instead (Task 314). The consent BANNER and the service worker still
// render -- those are not footer furniture, and echoFooter() emits them regardless.
// Omit last closing tag is good practice
