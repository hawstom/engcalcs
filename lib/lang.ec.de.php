<?php

// äöüÄÖÜß — All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='Anteil';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft WS';
$ec_lang['u_ftps']='ft/s';
$ec_lang['u_gpm']='gal/min';
$ec_lang['u_gradePercent']='% Gefälle';
$ec_lang['u_grade']='Gefälle';
$ec_lang['u_in2']='in^2';
$ec_lang['u_inh2o']='in WS';
$ec_lang['u_in']='in';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='L/s';
$ec_lang['u_m2']='m^2';
$ec_lang['u_m3ps']='m^3/s';
$ec_lang['u_mgd']='MGD';
$ec_lang['u_imgd']='Mgal imp/Tag';
$ec_lang['u_afd']='ac-ft/d';
$ec_lang['u_lpm']='L/min';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='m^3/d';
$ec_lang['u_mh2o']='m WS';
$ec_lang['u_mld']='ML/d';
$ec_lang['u_m']='m';
$ec_lang['u_mm2']='mm^2';
$ec_lang['u_mmh2o']='mm WS';
$ec_lang['u_mm']='mm';
$ec_lang['u_mps']='m/s';
$ec_lang['u_npm2']='N/m^2';
$ec_lang['u_pa']='Pa';
$ec_lang['u_psf']='lb/ft^2';
$ec_lang['u_psi']='psi';
$ec_lang['u_bar']='bar';
$ec_lang['u_kgfcm2']='kgf/cm^2';
$ec_lang['u_s']='s';
$ec_lang['u_hr']='h';
$ec_lang['u_day']='d';
$ec_lang['u_lph']='L/h';
$ec_lang['u_gph']='gal/h';
$ec_lang['u_mmph']='mm/h';
$ec_lang['u_inph']='in/h';
$ec_lang['u_acft']='ac-ft';
$ec_lang['u_ft3']='ft^3';
$ec_lang['u_m3']='m^3';
$ec_lang['u_kw']='kW';
$ec_lang['u_mw']='MW';
$ec_lang['u_kwh_yr']='kWh/yr';
$ec_lang['u_mwh_yr']='MWh/yr';
$ec_lang['u_hp']='hp';
$ec_lang['u_m2ps']='m^2/s';
$ec_lang['u_ft2ps']='cfs/ft';

// Page text
// In page order for easiest maintenance.
// Menu and General
$ec_lang['menu_brand']='HawsEDC Rechner';
$ec_lang['menu_main_hydraulics']='Hydraulik';
$ec_lang['menu_help']='Hilfe';
$ec_lang['menu_libre']='Freie Software';
$ec_lang['template_welcome']='Lasst Eure Ängste an der Tür; hier wird Liebe gesprochen. Ihr ruiniert nicht alles. Genießt auch die <a target="_blank" href="https://hawsedc.com/download.php">kostenlosen HawsEDC AutoCAD-Tools.</a>';
$ec_lang['template_feedback']='Fällt Ihnen eine bessere Formulierung für diese Seite auf, oder sonst etwas? Möchten Sie mitwirken oder lernen, wie man solche Werkzeuge entwickelt? Bitte kontaktieren Sie mich.';
$ec_lang['template_printable_title']='Druckbarer Titel';
$ec_lang['template_printable_subtitle']='Druckbarer Untertitel';
// Consent banner and the two site documents behind it (ROADMAP Task 286). These are UI, not legal
// prose, and they are translated into all 26 languages for one reason: consent that the visitor
// cannot read is not consent. The long-form privacy notice and terms are a separate question --
// English-authoritative, and translated by a human later if at all.
// Edited by TGH 2026-09-07; the word "cookie" approved by TGH 2026-09-09.
// **REWRITTEN 2026-10-08 (Tom, call F01: "Go (random code, new consent text)")**, his draft used
// exactly. The yes now also covers a random browser code (EC_CODE_COOKIE in lib/config.inc.php), so
// "a one-digit cookie" was no longer the whole of what is asked for. The code is what the sentence
// names because it is what the yes newly buys: counting browsers, not only page loads.
//
// EC_CONSENT_VERSION WENT FROM 1 TO 2 WITH IT, because what is stored changed. Everybody who chose
// "Allow this" is asked again; "Allow all" and "Refuse all" are not. The other 26 languages keep
// their old sentence until the next translation sprint, under the same version.
$ec_lang['consent_body']='Dürfen wir in diesem Browser einen zufälligen Code speichern, damit wir Sie nicht noch einmal zählen? Der Code wird im Moment des Speicherns erzeugt, sagt nichts über Sie oder Ihr Gerät aus und hält nichts fest, was Sie eingeben.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Löst dieses Netz zu jedem hydraulischen Zeitschritt.';
$ec_lang['consent_accept']='Diesmal annehmen';
$ec_lang['consent_accept_all']='Immer annehmen';
$ec_lang['consent_decline']='Immer ablehnen';
$ec_lang['consent_current_granted']='Sie haben dem zugestimmt. Dieser Browser behält einen zufälligen Code, damit wir ihn zählen können.';
$ec_lang['consent_current_denied']='Sie haben dies abgelehnt. Wir speichern nichts, um die Protokollierung für dieses Browserprofil einzuschränken.';
$ec_lang['consent_region_label']='Ihre Wahl zum Zählcode.';
$ec_lang['consent_settings_link']='Cookie-Einstellungen';
$ec_lang['privacy_link']='Datenschutzerklärung';
$ec_lang['terms_link']='Nutzungsbedingungen';
$ec_lang['index_main_title']='Kostenlose Ingenieurrechner online';
$ec_lang['index_meta_desc_plain']='Kostenlose Ingenieurrechner für Hydraulik: Rohre, Kanäle, Wehre und Bewässerung. Sie laufen im Browser, funktionieren offline und sind in 27 Sprachen verfügbar.';
$ec_lang['calc_set_units']='Einheiten festlegen:';
$ec_lang['calc_set_units_tip']='Legt die Einheit aller Felder auf einmal fest. Nicht destruktiv: Die von Ihnen eingegebenen Zahlen bleiben genau wie sie sind, jede wird nur in der neuen Einheit gelesen. Eine 6 bleibt eine 6, bedeutet aber jetzt 6 Zoll statt 6 Millimeter.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Standardwerte wiederherstellen';
$ec_lang['calc_defaults_confirm']='Rechner auf die ursprünglichen Standardwerte zurücksetzen?';
$ec_lang['points_data_note']='(oder Kopieren/Einfügen im Datenbereich)';
$ec_lang['points_data_heading']='Rechnerdaten<br />(Format mit Kopieren anzeigen)';
$ec_lang['points_data_points_heading']='Punktedaten<br />(Format mit Kopieren anzeigen)';
$ec_lang['points_data_copy']='Kopieren';
$ec_lang['points_data_paste']='Einfügen';
$ec_lang['points_data_msg_line']='Es wurde nichts eingefügt. Zeile {n} konnte nicht als Station und Höhe gelesen werden.';
$ec_lang['points_data_msg_none']='Es wurde nichts eingefügt. Es wurden keine Paare aus Station und Höhe gefunden.';
$ec_lang['calc_inputs']='Eingaben';
$ec_lang['calc_results']='Ergebnisse';
$ec_lang['view_hide_line']='Diese Zeile ausblenden';
$ec_lang['view_printable']='Druckversion (Seite neu laden zum Zurücksetzen)';
$ec_lang['ec_name_label']='Diese Berechnung speichern:';
$ec_lang['ec_name_placeholder']='Name';
$ec_lang['ec_name_tip']='Speichert diese Eingaben in der URL zum Lesezeichen, zum Abrufen aus dem Verlauf und zum Teilen';
$ec_lang['calc_copy_link']='Link kopieren';
$ec_lang['ec_related_calcs']='Verwandte Rechner:';
$ec_lang['calc_copy_link_done']='Kopiert!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Rohrreibungsverlust Darcy-Weisbach';
$ec_lang['dw_main_title']='Kostenloser Online-Rechner Rohrreibungsverlust Darcy-Weisbach';
$ec_lang['dw_main_desc']='Rohrreibungsverlust nach Darcy-Weisbach bei gegebenem Durchmesser, Rauheit und Durchfluss';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Absolute Rauheitshöhe, e, der Rohrwand. Typische Werte: Stahl (neu) 0,046 mm, Stahl (gebraucht) 0,15 mm, HDPE 0,003 mm, PVC/uPVC 0,0015 mm, Beton 0,3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s für sauberes Wasser bei 20°C">Kinematische Viskosität, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Kinematische Viskosität, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s für sauberes Wasser bei 20°C';
$ec_lang['dw_reynolds_number']='Reynolds-Zahl, Re';
$ec_lang['dw_flow_regime']='Strömungsregime';
$ec_lang['dw_regime_laminar']='laminar';
$ec_lang['dw_regime_transitional']='Übergangsbereich';
$ec_lang['dw_regime_turbulent']='turbulent';
$ec_lang['dw_friction_factor_method']='Methode des Reibungskoeffizienten';
$ec_lang['dw_friction_factor']='Reibungskoeffizient, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Rohrreibungsverlust Hazen-Williams';
$ec_lang['hw_main_title']='Kostenloser Online-Rechner Rohrreibungsverlust Hazen-Williams';
$ec_lang['hw_main_desc']='Rohrreibungsverlust nach Hazen-Williams bei gegebenem Durchmesser, Rauheit und Durchfluss';
$ec_lang['hw_hgl_1']='HGL flussabwärts';
$ec_lang['hw_hgl_2']='HGL flussaufwärts';
$ec_lang['hw_elev_up']='Höhe flussaufwärts';
$ec_lang['hw_pressure_up']='Druck flussaufwärts';
$ec_lang['hw_elev_down']='Höhe flussabwärts';
$ec_lang['hw_pressure_down']='Druck flussabwärts';
$ec_lang['hw_pressure_check']='Druckprüfung';
$ec_lang['hw_pressure_ok_short']='Positiver Druck';
$ec_lang['hw_pressure_neg_short']='Negativer Druck';
$ec_lang['hw_pressure_neg']='Der Druck flussabwärts liegt unter null. Die HGL fällt unter das Rohr, sodass das Rohr nicht vollständig durchströmt wäre und dieses Ergebnis möglicherweise nicht gültig ist.';
$ec_lang['hw_roughness']='Hazen-Williams-Koeffizient, C';
$ec_lang['hw_note_1']='<dl><dt>Dieser Rechner bildet den Rohrverlauf zwischen den beiden Enden nicht ab.</dt><dd>Er verwendet nur die von Ihnen eingegebenen Höhen flussaufwärts und flussabwärts. Steigt das Gelände irgendwo dazwischen höher an als beide Enden, ist der Druck an diesem Hochpunkt niedriger als jeder hier angezeigte Druck. Führen Sie den Rechner erneut für die Strecke vom flussaufwärtigen Ende bis zum Hochpunkt aus, um dies zu prüfen.</dd><dd>Fällt die HGL unter das Rohr, steht das Wasser unter negativem Druck. Luft tritt aus der Lösung aus, ein dünnwandiges Rohr kann einbrechen, und verunreinigtes Grundwasser kann durch die Rohrverbindungen eindringen. Halten Sie die Leitung überall unter positivem Druck, und ziehen Sie an jedem Hochpunkt ein Entlüftungsventil in Betracht.</dd><dt>Der Druck flussaufwärts ist eine von Ihnen vorgegebene Randbedingung.</dt><dd>Lesen Sie ihn von einem Manometer, vom Wasserstand eines Behälters (der Höhe des Wassers über dem Rohr) oder von einer Pumpenkennlinie ab. Eine Pumpe liefert bei steigendem Durchfluss weniger Druck; verwenden Sie daher den Punkt auf der Kennlinie, der dem oben eingegebenen Durchfluss entspricht.</dd><dt>Addieren Sie die örtlichen (Einzel-)Verlustbeiwerte selbst.</dt><dd>Addieren Sie die K-Werte für jeden Schieber, jede Krümmung, jedes T-Stück, jeden Zähler und jeden Einlauf auf der Leitung, und geben Sie diese Summe ein. Folgen Sie dem Link bei dieser Eingabe für typische Werte. Bei einer langen Transportleitung sind diese Verluste im Vergleich zur Reibung gering, in kurzer Stationsverrohrung können sie jedoch den Großteil des Verlusts ausmachen.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Unregelmäßiges Profil Manning';
$ec_lang['mi_main_title']='Kostenloser Online-Rechner unregelmäßiges Profil Manning';
$ec_lang['mi_main_desc']='Gleichförmiger Abflussrechner für unregelmäßiges Profil nach Manning';
$ec_lang['mi_waterSurfaceElevation']='Wasserstand';
$ec_lang['mi_q_617']='<span class="ec-help" title="Der zusammengesetzte Durchfluss, Q, unter Verwendung eines zusammengesetzten n für jeden Bereich nach Chow 6-17, bei gleichen Geschwindigkeiten">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Querschnittspunkte';
$ec_lang['mi_groupPoint']='Punkt';
$ec_lang['mi_groupSegment']='Segment';
$ec_lang['mi_groupRegion']='Bereich';
$ec_lang['mi_station']='Sta.';
$ec_lang['mi_elevation']='Höhe';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />Bereich-<br />grenze<br />(Ufer)';
$ec_lang['mi_tau']='Sohl-<br />schub-<br />spg. τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='Zus.-<br />ges. n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='Zusammengesetztes n';
$ec_lang['mi_notes_1_def']='Dieser Rechner folgt dem HEC-RAS-Referenzhandbuch bei der Berechnung des zusammengesetzten n des Bereichs nach Chow 1959, Seite 136, Gleichung 6-17 (nicht 6-18).';


$ec_lang['mi_notes_2_term']='Steindeckwerk';
$ec_lang['mi_notes_2_def']='Verwenden Sie den Manning-Trapezkanal-Rechner für die Steindeckwerk-Bemessung. Dieser Rechner eignet sich besser für natürliche Querschnitte.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Rohrdurchfluss Manning';
$ec_lang['mpf_main_title']='Kostenloser Online-Rechner Rohrdurchfluss Manning';
$ec_lang['mpf_main_desc']='Manning-Formel für gleichförmigen Rohrdurchfluss bei gegebenem Gefälle und Füllhöhe';
$ec_lang['mpf_pipe_diameter']='Rohrdurchmesser, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Manning-Rauheitskoeffizient, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Reibungsgefälle, S<sub>f</sub></a><span class="ec-help" title="Mitunter gleich dem Rohrgefälle. Dem Link für die Erklärung folgen (nur auf Englisch)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Relative Füllhöhe, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Durchfluss, Q';
$ec_lang['mpf_flow_tip']='Durchfluss und Tiefe werden für ein unendlich langes Rohr berechnet. Um diesen Durchfluss tatsächlich in das Rohr einzuleiten, kann eine größere Oberwassertiefe erforderlich sein. Einzelheiten und ein Lehrvideo finden Sie unten in den Hinweisen.';
$ec_lang['mpf_velocity']='Fließgeschwindigkeit, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Kinetische Energie als Höhe der Wassersäule, v²/2g">Geschwindigkeitshöhe, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Durchflossene Fläche, A';
$ec_lang['mpf_pipe_area']='Rohrquerschnitt, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Relative Fläche, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Benetzter Umfang, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Hydraulischer Radius, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Wasserspiegelbreite, T';
$ec_lang['mpf_froude_number']='Froude-Zahl, Fr';
$ec_lang['mpf_shear_stress']='Mittlere Sohlschubspannung, τ';
$ec_lang['mpf_full_flow']='Vollfüllung, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Füllungsverhältnis, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Dies ist der Durchfluss und die Tiefe innerhalb eines <em>unendlich langen</em> Rohres.</dt><dd>Um den Durchfluss in das Rohr zu leiten, kann eine erheblich höhere Oberwassertiefe erforderlich sein. Addieren Sie mindestens das 1,5-fache der Geschwindigkeitshöhe zur Oberwassertiefe oder <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">sehen Sie das 2-Minuten-Tutorial</a> für Standard-Durchlassberechnungen mit <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, dem kostenlosen Durchlassprogramm der US-amerikanischen Bundesstraßenverwaltung (FHWA).</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Planen Sie einen Schmutzwasserkanal?</dt><dd>Siehe die <a target="_blank" href="/sewslope.php">Tabellen für das Mindestgefälle von Abwasserkanälen</a> für Rohre von 4 bis 96 Zoll (100 bis 2400 mm), angegeben in m/m, mm/m und Prozent, sowie die Studie <a target="_blank" href="/peakfact.php">Spitzenfaktoren für sehr geringe Durchflüsse</a>. Beide sind Referenzdokumente ausschließlich in englischer Sprache.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Geben Sie ein positives Ziel-Q ein.';
$ec_lang['mpf_solver_no_solution']='Keine Lösung: Q übersteigt die Rohrkapazität bei y/d0 = 93.8% (Qmax = {qmax} in den gewählten Einheiten).';
$ec_lang['mpf_solve_btn']='Berechnen';
$ec_lang['mpf_solve_for_flow']='für Durchfluss, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Rohrverlusthöhe Manning';
$ec_lang['mphl_main_title']='Kostenloser Online-Rechner Rohrverlusthöhe Manning';
$ec_lang['mphl_main_desc']='Manning-Formel Verlusthöhe bei gegebenem Vollfüllungsdurchfluss';
$ec_lang['mphl_pipe_length']='Länge, L';
$ec_lang['mphl_area']='Fläche, A';
$ec_lang['mphl_total_junction_k']='Örtlicher (Einzel-)Verlustbeiwert, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Verlustbeiwert, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Örtlicher (Einzel-)Verlustbeiwert, km. Diese Verluste treten an Rohrverzweigungen, Einläufen, Auslässen, Krümmern und Armaturen auf — die Bezeichnung „gering“ ist üblich, aber irreführend; auf einer kurzen Leitung können sie die Reibungsverluste erreichen oder übersteigen. Typische k-Werte: scharfkantiger Einlauf 0,5, je 45°-Krümmer 0,2–0,3, Schieber (vollständig geöffnet) 0,1, Klappenventil 0,2, Auslass (in Reservoir oder Atmosphäre) 1,0. Alle Formstücke zur Ermittlung des gesamten km addieren. Der Standardwert 2,0 geht von einem Einlauf, einem Auslass und zwei 45°-Krümmern aus.';
$ec_lang['mphl_friction_slope']='Reibungsgefälle';
$ec_lang['mphl_friction_loss']='Reibungsverlust, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Örtlicher (Einzel-)Verlust, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Gesamtverlust, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='EGL flussabwärts';
$ec_lang['mphl_egl_2']='EGL flussaufwärts';
$ec_lang['mphl_hgl_egl_tip']='Dieses Ergebnis ist möglicherweise nicht gültig, wo das Rohr über die Druckhöhenlinie steigt.';
$ec_lang['mphl_note_1']='<dl><dt>Dieser Rechner bildet den Rohrverlauf zwischen den beiden Enden nicht ab.</dt><dd>Liegt die HGL an irgendeiner Stelle unter der Rohroberkante, ist diese Berechnung möglicherweise nicht gültig.</dd><dt>Für einen offenen Einlauf (Durchlass) müssen die Einlaufsteuerungsbedingungen geprüft werden.</dt><dd>1. Die HGL flussaufwärts muss über der normalen Fließtiefe flussaufwärts liegen (und höher als das Rohr!).</dd><dd>2. Der Oberwasserstand eines Durchlasses wird besser durch die EGL flussaufwärts als durch die HGL flussaufwärts dargestellt.</dd><dd>3. Sehen Sie <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">das 2-Minuten-Tutorial</a> für einfache Standard-Durchlassberechnungen mit <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, dem kostenlosen Durchlassprogramm der US-amerikanischen Bundesstraßenverwaltung (FHWA).</dd><dd>4. Diese Seite löst nur den Fall der Auslasssteuerung: ein vollständig durchströmtes Rohr, bei dem die Bedingungen flussabwärts die Höhe (den Druck) vorgeben. Bei der Durchlassbemessung muss entschieden werden, ob Einlauf- oder Auslasssteuerung maßgebend ist; verwenden Sie daher HY-8, wann immer beides infrage kommen könnte.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Trapezprofil-Kanal Manning';
$ec_lang['mtc_main_title']='Kostenloser Online-Rechner Trapezkanal Manning-Formel';
$ec_lang['mtc_main_desc']='Manning-Formel gleichförmiger Abfluss im Trapezkanal bei gegebenem Gefälle und Tiefe';
$ec_lang['mtc_bottom_width']='Sohlbreite, b';
$ec_lang['mtc_side_slope_1']='Böschung 1, z<sub>1</sub> (horiz./vert.)';
$ec_lang['mtc_side_slope_2']='Böschung 2, z<sub>2</sub> (horiz./vert.)';
$ec_lang['mtc_channel_slope']='Kanalgefälle, S';
$ec_lang['mtc_flow_depth']='Fließtiefe, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Kurvenwinkel, β</a><span class="ec-help" title="Für Deckwerksbemessung. Dem Link für die Skizze folgen."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Dichte relativ zu Wasser. Typisch ≈ 2,65 für Schotter.">Relative Dichte des Steins, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Bemessungskorngröße, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n aus der Bemessungskorngröße (Methode nach Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n aus der Bemessungskorngröße (Methode nach Blodgett)';
$ec_lang['mtc_n_bathurst']='n aus der Bemessungskorngröße (Methode nach Bathurst)';
$ec_lang['mtc_n_pi']='n aus der Bemessungskorngröße (Methode nach Phillips & Ingersoll, P&I)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett gegenüber Bathurst';
$ec_lang['mtc_pi_range_check']='P&I-Bereichsprüfung';
$ec_lang['mtc_pi_ok']='d50 im P&I-Bereich';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='n. z.';
$ec_lang['mtc_pi_out_of_range']='Außerhalb des Bereichs';
$ec_lang['mtc_pi_tip']='Extrapolation außerhalb des Datenbereichs von 0,28–0,36 ft, für den diese Gleichung entwickelt wurde — als grobe Kontrolle, nicht als Bemessungsgrundlage zu verstehen';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Nach Isbash (1936) und Maricopa County, Arizona, USA.">Erforderliche Körnung kantenreicher Steine Sohle, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Nach Isbash (1936) und Maricopa County, Arizona, USA.">Erforderliche Körnung kantenreicher Steine Böschung 1, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Nach Isbash (1936) und Maricopa County, Arizona, USA.">Erforderliche Körnung kantenreicher Steine Böschung 2, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Nach Maynord, Ruff und Abt (1989). In einer Kurve wird das Gestein für eine Kurvengeschwindigkeit von 4/3 der mittleren Geschwindigkeit bemessen, nach California Division of Highways (1970); Maynords eigener Wert von 1,5 gilt für natürliche Gerinne.">Erforderliche Körnung kantenreicher Steine, D<sub>50</sub> (Maynord, Ruff und Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Erforderliche Körnung kantenreicher Steine, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Geschwindigkeit plausibel für Gleichströmungsannahmen.';
$ec_lang['mtc_vel_low']='Geschwindigkeit niedrig – Sedimentationsrisiko.';
$ec_lang['mtc_vel_high']='Geschwindigkeit ist hoch und möglicherweise nicht realistisch – Erosion der Gerinneauskleidung, zusätzliche Tiefe in Bögen und Energieverlust an Aufweitungen oder Hindernissen prüfen.';
$ec_lang['mtc_iteration_tip']='Wählen Sie eine Rauheitsoption (Blodgett–Bathurst, B/B, wird empfohlen) und eine Option für die Korngröße (Isbash wird empfohlen), um automatisch auf eine gleichmäßige Korngröße für Ihren Zieldurchfluss zu iterieren. Die vollständige Methode steht unten in den Hinweisen. Um die Iteration zu überspringen, geben Sie Ihren eigenen Rauheitswert ein (der Link enthält Hinweise) und ignorieren Sie die Korngröße.';
$ec_lang['mtc_note_1']='<dl><dt>Automatische Iteration von Korngröße und Rauheit</dt><dd>Wählen Sie eine Rauheitsoption (Blodgett–Bathurst, B/B, wird empfohlen) und eine Option für die Bemessungskorngröße (Isbash wird empfohlen). Passen Sie Tiefe und Sicherheitsbeiwert der Korngröße an, um Ihren Zieldurchfluss mit einer gleichmäßigen Korngröße zu erreichen. Bei jeder Änderung einer Eingabe wiederholt der Rechner diese Schritte: 1. Die Rauheit wird aus der Bemessungskorngröße berechnet. 2. Der Rauheitswert der gewählten Methode wird in das Eingabefeld für die Rauheit kopiert. 3. Kanaldurchfluss und erforderliche Korngröße werden berechnet. 4. Die Bemessungskorngröße wird angepasst. 5. Die Schritte werden wiederholt, bis der Fehler der Bemessungskorngröße sehr klein ist.</dd><dt>Einfacher Rechner (ohne Iteration)</dt><dd>Geben Sie den gewünschten Rauheitswert ein. Ignorieren Sie den Eingabebereich für die Bemessungskorngröße.</dd></dl>';
$ec_lang['mtc_note_2_term']='Geschwindigkeitsprüfung';
$ec_lang['mtc_note_2_def']='Hohe Geschwindigkeit impliziert hohe spezifische Energie aus einem verfügbaren Absturz. Diese Energie kann schnell an Aufweitungen, Bögen oder Hindernissen abgebaut werden. Prüfen Sie, ob dies für den Standort plausibel ist.';
$ec_lang['mtc_solver_no_solution']='Für das gegebene Q wurde bei diesen Kanaleingaben keine Lösung gefunden.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Einfaches Wehr';
$ec_lang['ws_main_title']='Kostenloser Online-Rechner für den Durchfluss über ein einfaches breitkroniges Wehr';
$ec_lang['ws_main_desc']='Rechner für den Durchfluss über ein einfaches breitkroniges Wehr';
$ec_lang['ws_weirLength']='Wehrlänge, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Energie pro Gewichtseinheit des Wassers – eine Höhe der Wassersäule, kein Druck">Überfallhöhe, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Wehrbeiwert, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Hinweise';
$ec_lang['ws_notes_we_term']='Wehrformel';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Unregelmäßiges Wehr';
$ec_lang['wi_main_title']='Kostenloser Online-Rechner für segmentierte, unregelmäßige Wehre mit veränderlicher Kronenhöhe';
$ec_lang['wi_main_desc']='Rechner für den Durchfluss über ein unregelmäßiges Wehr';
$ec_lang['wi_weirPoints']='Wehrpunkte';
$ec_lang['wi_pondingHeight']='Stauhöhe';
$ec_lang['wi_incrementalFlow']='Teildurchfluss';
$ec_lang['wi_cumulativeFlow']='Kumulierter Durchfluss';
$ec_lang['wi_notes_we_def']='q = wenn (Länge = 0) dann 0, sonst wenn (Gefälle=0) dann cw*Länge*d<sub>0</sub><sup>1.5</sup>, sonst cw/(2.5*Gefälle) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) wobei d<sub>1</sub> und d<sub>0</sub> immer positiv oder null sind';
// Orifice Flow
$ec_lang['or_main_menu']='Ausfluss durch Öffnung';
$ec_lang['or_main_title']='Kostenloser Online-Rechner für den Ausfluss durch Öffnungen';
$ec_lang['or_main_desc']='Ausfluss durch Öffnung — frei oder eingestaut';
$ec_lang['or_shape_circular']='Kreisförmig';
$ec_lang['or_shape_rectangular']='Rechteckig';
$ec_lang['or_diameter']='<span class="ec-help" title="Durchmesser bei kreisförmig; Höhe bei rechteckig">Durchmesser oder Höhe, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Nur bei rechteckigen Öffnungen">Breite, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Unterkante der Öffnung">Sohlhöhe <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Oberwasserstand';
$ec_lang['or_twe']='Unterwasserstand';
$ec_lang['or_cd']='Ausflusskoeffizient, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Schwerpunkthöhe';
$ec_lang['or_head']='<span class="ec-help" title="Energie pro Gewichtseinheit des Wassers – eine Höhe der Wassersäule, kein Druck">Wirksame Druckhöhe, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Öffnungsfläche, A';
$ec_lang['or_regime']='Prüfung des Öffnungsregimes';
$ec_lang['or_regime_valid']='Freier Ausfluss';
$ec_lang['or_regime_submerged']='Eingestaute Öffnung';
$ec_lang['or_regime_submerged_tip']='TWE über dem Schwerpunkt — Öffnungsregime weiterhin gültig';
$ec_lang['or_regime_warn']='Außerhalb des Öffnungsregimes';
$ec_lang['or_regime_warn_tip']='Oberwasser unter dem Scheitel der Öffnung';
$ec_lang['or_regime_twe_above_hwe']='Eingaben prüfen';
$ec_lang['or_regime_twe_above_hwe_tip']='Unterwasserstand (TWE) über Oberwasserstand (HWE)';
$ec_lang['or_notes_1_term']='Ausflussformel';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Bei freiem Ausfluss: h = HWE − Schwerpunkt. Bei eingestautem Ausfluss (TWE über Sohle): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Öffnungsregime';
$ec_lang['or_notes_2_def']='Die Ausflussformeln für Öffnungen gelten, wenn der Oberwasserspiegel über dem Scheitel (der Oberkante) der Öffnung liegt. Liegt der Oberwasserspiegel darunter, ist stattdessen eine Wehrformel zu verwenden.';
$ec_lang['or_notes_3_term']='Ausflusskoeffizient';
$ec_lang['or_notes_3_def']='C<sub>d</sub> liegt bei ca. 0,60–0,65 für scharfkantige Öffnungen. Abgerundete oder einspringende Einläufe haben andere Werte. Siehe <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> oder das HEC-RAS Hydraulic Reference Manual.';
$ec_lang['or_notes_4_term']='Einstau';
$ec_lang['or_notes_4_def']='Wenn TWE über der Sohle der Öffnung liegt, verwendet der Rechner automatisch die Formel für eingestauten Ausfluss mit h = HWE − TWE. Liegt TWE auf oder unter der Sohle, wird freier Ausfluss angenommen und h = HWE − Schwerpunkt.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Mikro-Wasserkraft';
$ec_lang['mhp_main_title']='Kostenloser Online-Rechner für Mikro-Wasserkraft';
$ec_lang['mhp_main_desc']='Leistungsrechner für Laufwasser-Mikro-Wasserkraftanlagen';
$ec_lang['mhp_gross_head']='Bruttofallhöhe, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Durchmesser der Druckrohrleitung (Zuleitung)">Rohrdurchmesser der Druckrohrleitung, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Anlagenwirkungsgrad, η (0–1)';
$ec_lang['mhp_vel_check']='Geschwindigkeitsprüfung';
$ec_lang['mhp_hl_check']='Druckverlustprüfung';
$ec_lang['mhp_hnet']='Nettofallhöhe, H<sub>net</sub>';
$ec_lang['mhp_power']='Leistungsabgabe, P';
$ec_lang['mhp_annual_kwh']='P als Jahresenergie';
$ec_lang['mhp_vel_low']='Geschwindigkeit niedrig – Risiko von Sedimentation und Lufteintrag.';
$ec_lang['mhp_vel_high']='Geschwindigkeit hoch – Übergangsverluste, verfügbare Energie und Druckstoß prüfen.';
$ec_lang['mhp_vel_ok_short']='OK';
$ec_lang['mhp_vel_high_short']='Hoch';
$ec_lang['mhp_vel_low_short']='Niedrig';
$ec_lang['mhp_vel_ok_tip']='Geschwindigkeit liegt im effizienten Bereich für die Auslegung der Druckrohrleitung.';
$ec_lang['mhp_hl_ok_tip']='Der Druckverlust liegt unter 10 % der Bruttofallhöhe. Diese Rohrgröße ist wirtschaftlich.';
$ec_lang['mhp_hl_warn_tip']='Der Druckverlust liegt über 10 % der Bruttofallhöhe. Erwägen Sie ein größeres Rohr.';
$ec_lang['mhp_hl_bad_tip']='Der Druckverlust liegt über 20 % der Bruttofallhöhe. Passen Sie die Rohrgröße an.';
$ec_lang['mhp_notes_1_term']='Druckverlust';
$ec_lang['mhp_notes_1_def']='Gesamtverlust der Druckrohrleitung h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, wobei h<sub>f</sub> = f(L/D)(v²/2g) der Darcy-Weisbach-Reibungsverlust ist und h<sub>m</sub> = k<sub>m</sub>·v²/2g Einläufe, Krümmer und Armaturen berücksichtigt. Nettofallhöhe H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Fließgeschwindigkeit';
$ec_lang['mhp_notes_2_def']='Prüfen Sie, ob die Geschwindigkeit für das verfügbare Gefälle und die Rohrkosten angemessen ist. Sehr niedrige Geschwindigkeit kann auf Überdimensionierung hindeuten; sehr hohe Geschwindigkeit kann Reibungsverluste und das Risiko eines Wasserschlags erhöhen.';
$ec_lang['mhp_notes_3_term']='Druckverlustziel';
$ec_lang['mhp_notes_3_def']='Verluste in der Druckrohrleitung (Zuleitung) unter 10 % der Bruttofallhöhe sind in der Regel wirtschaftlich. Der optimale Kompromiss zwischen Rohrkosten und Leistungsverlust liegt oft bei 4–6 %, wenn der Strompreis am oberen Ende liegt.';
$ec_lang['mhp_notes_6_term']='Wirkungsgrad';
$ec_lang['mhp_notes_6_def']='Der typische Anlagenwirkungsgrad η liegt für Pelton- und Durchströmturbinen, die in der Mikro-Wasserkraft verbreitet sind, zwischen 0,70 und 0,85. Als konservativen Anfangswert 0,75 verwenden.';
$ec_lang['mhp_notes_7_term']='Jahresenergie';
$ec_lang['mhp_notes_7_def']='Die Jahresenergie setzt einen kontinuierlichen Vollbetrieb voraus (8760 Stunden/Jahr). Die tatsächliche Produktion ist aufgrund saisonaler Durchflussschwankungen, Wartungsausfallzeiten und des Lastfaktors geringer.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Teich- & Behälter-Entleerungszeit';
$ec_lang['odt_main_title']='Kostenloser Online-Rechner für die Entleerungszeit von Teich, Becken und Behälter (Öffnung)';
$ec_lang['odt_main_desc']='Entleerungszeit von Teich, Becken oder Behälter — Auslauf durch Öffnung, Kegelvolumenmethode';
$ec_lang['odt_h1_elev']='Anfangswasserspiegelhöhe';
$ec_lang['odt_a1']='Anfangsfläche, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Endwasserspiegelhöhe';
$ec_lang['odt_a0']='Fläche auf Öffnungshöhe, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Interpoliert aus dem Kegelmodell bei der Endhöhe">Endfläche, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Prüfung der Endhöhe';
$ec_lang['odt_h2_ok']='Endhöhe über dem Scheitel der Öffnung';
$ec_lang['odt_h2_warn']='Endhöhe auf oder unter dem Scheitel der Öffnung';
$ec_lang['odt_h2_warn_tip']='Scheitel der Öffnung = Schwerpunkt + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Durchmesser (kreisförmig) oder Höhe (rechteckig)">Öffnung D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Nur rechteckig">Öffnungsbreite, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Entleerungszeit (s)';
$ec_lang['odt_t_min']='Entleerungszeit (min)';
$ec_lang['odt_t_hr']='Entleerungszeit (h)';
$ec_lang['odt_t_day']='Entleerungszeit (Tage)';
$ec_lang['odt_notes_1_term']='Formel';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) ergibt die Entleerungszeit von der Druckhöhe H bis zur Öffnung. Entleerungszeit = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), wobei H<sub>1</sub> = Anfangshöhe − Öffnungshöhe, H<sub>2</sub> = Endhöhe − Öffnungshöhe.';
$ec_lang['odt_notes_2_term']='Methode';
$ec_lang['odt_notes_2_def']='Die Kegelvolumenmethode modelliert den Teich oder das Becken als Kegelschnitt zwischen der Anfangsfläche A<sub>1</sub> beim Anfangswasserspiegel und der Fläche A<sub>0</sub> auf der Schwerpunkthöhe der Öffnung. A<sub>2</sub>, die Fläche bei der Endhöhe, wird aus A<sub>1</sub> und A<sub>0</sub> nach dem Kegelmodell interpoliert. Die Entleerungszeit von der Anfangs- bis zur Endhöhe entspricht der gesamten Entleerungszeit von H<sub>1</sub> bis zur Öffnung abzüglich der verbleibenden Entleerungszeit von H<sub>2</sub> bis zur Öffnung.';
$ec_lang['odt_h1']='<span class="ec-help" title="Anfangswasserspiegelhöhe minus Schwerpunkthöhe der Öffnung">Anfangsdruckhöhe, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Maximaler Ausfluss, Q<sub>max</sub>';
$ec_lang['odt_vol']='Entleertes Volumen';
$ec_lang['odt_sketch_start']='Anfang';
$ec_lang['odt_sketch_end']='Ende';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Emitterabstand, S<sub>e</sub>';
$ec_lang['ip_sl']='Lateralabstand, S<sub>l</sub>';
$ec_lang['ip_n_e']='Emitter pro Lateral, n<sub>e</sub>';
$ec_lang['ip_n_l']='Laterale pro Zone, n<sub>l</sub>';
$ec_lang['ip_d']='Ziel-Ausbringungstiefe, d';
$ec_lang['ip_a_e']='Fläche pro Emitter, A<sub>e</sub>';
$ec_lang['ip_pr']='Beregnungsintensität, PR';
$ec_lang['ip_q_lat']='Durchfluss pro Lateral, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Zonendurchfluss, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Laufzeit (Stunden)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Kanalversickerung';
$ec_lang['cs_main_title']='Kostenloser Online-Rechner für Kanalversickerungsverlust und Transportwirkungsgrad';
$ec_lang['cs_main_desc']='Kanalversickerungsverlust & Transportwirkungsgrad — Zu-/Abfluss-Methode';
$ec_lang['cs_Q_in']='Zufluss, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Abfluss, Q<sub>out</sub>';
$ec_lang['cs_L']='Haltungslänge, L';
$ec_lang['cs_Q_loss']='Versickerungsverlustrate, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Messungskontrolle';
$ec_lang['cs_pct_loss']='Verlorener Anteil';
$ec_lang['cs_Ec']='Transportwirkungsgrad, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Wirkungsgradbewertung';
$ec_lang['cs_Vol_day']='Täglich verlorenes Volumen';
$ec_lang['cs_Vol_year']='Jährlich verlorenes Volumen';
$ec_lang['cs_Q_loss_per_L']='Verlust je Längeneinheit, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Wasserwert';
$ec_lang['cs_lining_cost']='Auskleidungskosten';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Ziel-Transportwirkungsgrad nach Auskleidung; Anteil 0–1">Auskleidungsziel, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Auskleidungsfläche, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Jährlich verlorener Wert';
$ec_lang['cs_annual_value_recovered']='Jährlich zurückgewonnener Wert';
$ec_lang['cs_lining_total_cost']='Gesamte Auskleidungskosten';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Einfache Amortisation = gesamte Auskleidungskosten ÷ jährlich zurückgewonnener Wert">Amortisationszeit <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — Versickerung festgestellt';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — kein messbarer Verlust';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — Messungen prüfen';
$ec_lang['cs_Ec_good']='Gut — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Mittel — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Schlecht — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='Die Zu-/Abfluss-Methode schätzt die Versickerung, indem der Durchfluss am Anfang und Ende einer Kanalhaltung gemessen wird: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Der Transportwirkungsgrad E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Das Jahresvolumen setzt einen durchgehenden Vollbetrieb voraus; der tatsächliche Verlust ist bei saisonalen oder teilweise betriebenen Kanälen geringer.';
$ec_lang['cs_notes_2_term']='Wirkungsgradbewertungen';
$ec_lang['cs_notes_2_def']='Typische unbefestigte Erdkanäle: E<sub>c</sub> = 60–80 %. Gut unterhaltene Erdkanäle: 75–85 %. Betonausgekleidete Kanäle: 90–98 %. Versickerungsverluste über 30 % des Zuflusses rechtfertigen häufig eine Investition in die Auskleidung. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Amortisation der Auskleidung';
$ec_lang['cs_notes_3_def']='Geben Sie Wasserwert und Auskleidungskosten in einer beliebigen, aber einheitlichen Währung ein. Auskleidungsfläche = Haltungslänge × benetzter Umfang — der benetzte Umfang des Kanalquerschnitts bei der gemessenen Fließtiefe (Sohlbreite plus beide benetzten Böschungen). Der jährlich zurückgewonnene Wert setzt voraus, dass der ausgekleidete Kanal den Ziel-E<sub>c</sub> dauerhaft erreicht. Die tatsächliche Amortisationszeit ist bei saisonalen Kanälen oder wenn die Auskleidung die Zieleffizienz nicht erreicht, länger.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3. Aufl. (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='Über';
$ec_lang['install_main_menu']='Installieren';
$ec_lang['install_main_title']='EngCalcs installieren';
$ec_lang['install_main_desc']='Zum Gerät hinzufügen für Offline-Nutzung';
$ec_lang['install_intro']='EngCalcs ist eine Progressive Web App (PWA). Nach der Installation funktionieren alle Rechner vollständig offline — keine Internetverbindung nötig.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Öffnen Sie eine beliebige Rechnerseite in Chrome.</li><li>Tippen Sie oben in der Navigationsleiste auf die Schaltfläche <strong>⬇ Installieren</strong>, oder öffnen Sie das Browsermenü (⋮) und wählen Sie <strong>Zum Startbildschirm hinzufügen</strong>.</li><li>Tippen Sie in der angezeigten Aufforderung auf <strong>Installieren</strong>.</li><li>EngCalcs erscheint auf Ihrem Startbildschirm und funktioniert offline.</li>';
$ec_lang['install_now_btn']='⬇ Jetzt installieren';
$ec_lang['install_prompt_unavailable']='Installationsaufforderung nicht verfügbar — nutzen Sie stattdessen Ihr Browsermenü.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Öffnen Sie eine beliebige Rechnerseite in Safari.</li><li>Tippen Sie auf die Schaltfläche <strong>Teilen</strong> (Kästchen mit nach oben zeigendem Pfeil).</li><li>Scrollen Sie nach unten und tippen Sie auf <strong>Zum Home-Bildschirm</strong>.</li><li>Tippen Sie auf <strong>Hinzufügen</strong>. EngCalcs erscheint auf Ihrem Startbildschirm.</li>';
$ec_lang['install_ios_note']='Unter iOS erfolgt die Installation immer über das Teilen-Menü — es gibt keine automatische Installationsaufforderung.';
$ec_lang['install_desktop_heading']='Desktop (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Öffnen Sie eine beliebige Rechnerseite.</li><li>Klicken Sie auf das <strong>Installationssymbol</strong> (⊕ oder Computersymbol) in der Adressleiste des Browsers, oder öffnen Sie das Browsermenü und wählen Sie <strong>EngCalcs installieren…</strong></li><li>Klicken Sie auf <strong>Installieren</strong>. EngCalcs öffnet sich als eigenständiges App-Fenster.</li>';
$ec_lang['install_firefox_heading']='Firefox / Andere Browser';
$ec_lang['install_firefox_body']='Bietet der Browser keine Installationsoption, nutzen Sie die Rechner wie gewohnt im Browser. Nach dem ersten Besuch werden die Seiten automatisch für die Offline-Nutzung zwischengespeichert. Firefox auf dem Desktop ist der übliche Fall.';
$ec_lang['install_cached_heading']='Was zwischengespeichert wird';
$ec_lang['install_cached_body']='Beim ersten Installieren von EngCalcs werden alle Rechnerseiten und ihre zugehörigen Dateien (Skripte, Stile) automatisch auf Ihrem Gerät gespeichert. Danach funktioniert alles ohne Internetverbindung. Ihre Sprachauswahl wird von Ihrem letzten Online-Besuch übernommen.';
$ec_lang['contact_main_menu']='Kontakt';
$ec_lang['about_main_title']='Über die HawsEDC-Ingenieurrechner';
$ec_lang['about_main_desc']='Mission, Freie Software und Mitwirken';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Mission</h3><p>Die HawsEDC-Ingenieurrechner werden seit 2010 frei im Internet angeboten. Sie dienen Ingenieuren und Feldarbeitern auf der ganzen Welt — insbesondere solchen, die in wasserarmen, ressourcenarmen oder unterversorgten Regionen arbeiten. Diese Werkzeuge sind Teil einer breiteren humanitären Mission: jedem Menschen auf die praktischste und wirkungsvollste Weise zu sagen, <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">dass er für immer geliebt und geschätzt wird, dass er nichts zu befürchten hat und dass er nicht alles zunichte machen wird</a>.</p><p>Die Rechner sind das Mittel. Das Ziel ist eine Welt frei von Leid.</p><h3>Freie-Libre-Open-Source-Lizenz</h3><p>Aller Code wird unter der <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 oder später</a> veröffentlicht — frei wie in Freiheit. Sie dürfen den Code unter denselben Bedingungen nutzen, studieren, ändern und weitergeben.</p><p>Die Website, die sie bereitstellt, wird heute und seit 2010 frei angeboten; sollte das eines Tages nicht mehr möglich sein, bleibt die Software weiterhin Ihnen zum Betreiben überlassen.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Quellcode</h3><p>Der vollständige Quellcode ist öffentlich auf GitHub verfügbar:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Sie können dort den Code durchsuchen, Probleme melden oder das Repository forken.</p><h3>Mitwirken</h3><p>Jede Hilfe ist willkommen. <a href="contact.php">Tom Haws kontaktieren</a>.</p><ul><li><strong>Übersetzungen:</strong> Schlagen Sie eine bessere Formulierung vor. Verbessern oder ergänzen Sie eine Sprache.</li><li><strong>Fehlerberichte:</strong> Nutzen Sie das Feedback-Formular auf einer beliebigen Rechnerseite oder melden Sie ein Problem auf GitHub.</li><li><strong>Neue Rechner:</strong> Ideen für hydraulisch-ingenieurtechnische Werkzeuge, die Feldarbeitern und Bewässerungspraktikern dienen, sind besonders willkommen.</li><li><strong>Hosting:</strong> Wenn Sie diese Rechner für eine Region mit eingeschränkter Konnektivität spiegeln können, nehmen Sie bitte Kontakt auf.</li></ul><h3>Offline-Nutzung</h3><p>Öffnen Sie einen beliebigen Rechner einmal, während Sie online sind, und alle funktionieren weiter, wenn Sie es nicht sind: Ihr Browser speichert die ganze Sammlung im Laufe der Zeit. Der Mechanismus ist eine <strong>Progressive Web App (PWA)</strong>. Danach funktionieren alle Rechner offline — kein Internet erforderlich.</p><p>Verwenden Sie auf Android oder iOS die Option „Zum Startbildschirm hinzufügen“ Ihres Browsers, um EngCalcs als App auf Ihrem Gerät zu installieren. Auf dem Desktop suchen Sie nach dem Installationssymbol in der Adressleiste Ihres Browsers.</p><p>Sie können auch jeden einzelnen Rechner über das Menü „Speichern unter…“ Ihres Browsers für die einmalige Offline-Nutzung speichern.</p><h3>Kontakt</h3><p>Tom Haws, Wasserbauingenieur und Gründer dieser Rechner.<br />Nutzen Sie das Feedback-Formular auf einer beliebigen Rechnerseite oder greifen Sie auf den Quellcode unter <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a> zu.</p>';
$ec_lang['contactSendMessage']='Senden Sie Tom Haws eine Nachricht';
$ec_lang['contactYourName']='Ihr Name:';
$ec_lang['contactYourEmail']='Ihre E-Mail-Adresse:';
$ec_lang['contactSubject']='Betreff:';
$ec_lang['contact_message']='Nachricht:';
$ec_lang['contactSpamPrefix']='Fünf plus eins ergibt';
$ec_lang['contactSpamPostfix']='(Bitte auf Englisch ausschreiben. 1=one 2=two 3=three 4=four 5=five 6=six 7=seven +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Nachricht senden';
$ec_lang['contact_success']='Danke, dass Sie sich die Zeit genommen haben zu schreiben.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Steingerinne-Bemessung (Robinson)';
$ec_lang['rc_main_title']='Kostenloser Online-Rechner für Steingerinne-Bemessung — Robinson (1998)';
$ec_lang['rc_main_desc']='Steingerinne Bruchsteinbemessung — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Gerinnegefälle, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Abfluss je Breiteneinheit am Gerinneeinlauf. Bei einem Gerinne mit Sohlbreite B und Gesamtabfluss Q gilt q_t = Q / B.">Gesamtspezifischer Abfluss, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Bruchsteinporosität, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Dichte relativ zu Wasser. Typisch für gebrochenen Granit oder Basalt ≈ 2,65. Gültiger Robinson-Bereich: 2,54 bis 2,82.">Relative Dichte des Gesteins, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Standardabweichung der Kornverteilung. Gleichförmiges Gestein ≈ 1,25. Gültiger Robinson-Bereich: 1,15 bis 1,47.">Kornverteilung SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="Einstau (Hp > yn) ist günstig, weil er die Erosion oberstrom vermindert. (USDA)">Normaltiefe im Zulaufgerinne, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Gl. 1 (S0 < 0,10) oder Gl. 2 (0,10–0,40). Gültig: D50 15–278 mm, S0 0,02–0,40. Außerhalb des Bereichs: extrapoliert.">Erforderlicher medianer Steindurchmesser, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Angewandte Gleichung';
$ec_lang['rc_sg_check']='Prüfung relative Dichte';
$ec_lang['rc_SD_check']='Prüfung Kornverteilung SD';
$ec_lang['rc_sg_ok']   ='sg im gültigen Bereich (2,54–2,82)';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']  ='sg < 2,54 — unterhalb des Robinson-Bereichs';
$ec_lang['rc_sg_high'] ='sg > 2,82 — oberhalb des Robinson-Bereichs';
$ec_lang['rc_sg_high_tip']='Gültiger Bereich: 2,54–2,82';
$ec_lang['rc_SD_ok']   ='SD im gültigen Bereich (1,15–1,47)';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']  ='SD < 1,15 — unterhalb des Robinson-Bereichs';
$ec_lang['rc_SD_high'] ='SD > 1,47 — oberhalb des Robinson-Bereichs';
$ec_lang['rc_SD_high_tip']='Gültiger Bereich: 1,15–1,47';
$ec_lang['rc_layer']='Steinlagenstärke (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Krümmungsradius Oberkante (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Bogenlänge Oberkante';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Erforderlich zur Lagestabilisierung des Bruchsteins. “Der minimale Unterwasserstand, der durch den Auslaufbereich und den Widerstand des Unterliegergerinnes entsteht, ist ausreichend, um die Stabilität des Bruchsteins im Auslaufbereich zu gewährleisten.” (Robinson)">Vorschüttstrecke Auslauf (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Manning-Rauheit im Gerinne, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Anteil von qt, der durch die Steinporen fließt. Der Rest qs fließt über die Oberfläche. Standard np = 0,45 für gebrochenes Kantgestein.">Fließgeschwindigkeit durch Steinmatte, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Spezifischer Durchfluss durch Steinmatte, q<sub>m</sub>';
$ec_lang['rc_qs']='Oberflächenspezifischer Abfluss, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Fließtiefe über Bruchsteinoberfläche, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="Einstau (Hp > yn) ist günstig, weil er die Erosion oberstrom vermindert. (USDA)">Einlaufstauhöhe, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Einstauprüfung am Einlauf';
$ec_lang['rc_pond_ok']  ='H<sub>p</sub> > y<sub>n</sub> — Einstau oberstrom';
$ec_lang['rc_pond_ok_tip']='Einstau oberstrom des Gerinneeinlaufs ist günstig; er vermindert die Erosion oberstrom. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — kein Einstau — Erosionspotenzial am Einlauf';
$ec_lang['rc_pond_warn_tip']='Kein Einstau oberstrom des Gerinneeinlaufs; es kann zu Erosion oberstrom kommen. (USDA)';
$ec_lang['rc_eq1']='Gl. 1 (S<sub>0</sub> < 0,10) — flaches Gefälle';
$ec_lang['rc_eq2']='Gl. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — steiles Gefälle';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — unterhalb des Robinson-Gültigkeitsbereichs';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — oberhalb des Robinson-Gültigkeitsbereichs';
$ec_lang['rc_notes_1_term']='Steinbemessungsgleichungen';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) entwickelten zwei empirische Gleichungen für den medianen Bruchsteindurchmesser D<sub>50</sub> aus Kanalgefälle und spezifischem Durchfluss. Gleichung 1 gilt für flache Gefälle (S<sub>0</sub> < 0,10); Gleichung 2 gilt für steile Gefälle (0,10 ≤ S<sub>0</sub> ≤ 0,40). Beide Gleichungen erfordern q<sub>t</sub> in m²/s und liefern D<sub>50</sub> in mm. Der validierte Bereich ist 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Spezifischer Abfluss';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> ist der gesamte spezifische Abfluss an der Gerinneoberkante (Gesamtabfluss je Breiteneinheit). Für ein Gerinne mit Sohlbreite B und Gesamtabfluss Q gilt näherungsweise q<sub>t</sub> ≈ Q / B, oder es wird aus der Grenztiefenbedingung am Gerinneeinlauf berechnet.';
$ec_lang['rc_notes_3_term']='Durchfluss durch die Steinmatte';
$ec_lang['rc_notes_3_def']='Ein Teil des Gesamtabflusses fließt durch die Poren des Bruchsteins (Mattendurchfluss q<sub>m</sub>); der Rest fließt über die Steinoberfläche (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). Die Fließtiefe d wird aus der Manning-Gleichung für den Oberflächenabfluss q<sub>s</sub> mit der Gerinnerauheit n berechnet. Die Standardporosität n<sub>p</sub> = 0,45 ist typisch für gebrochenes Kantgestein.';
$ec_lang['rc_notes_5_term']='Gültiger Steindurchmesserbereich';
$ec_lang['rc_notes_5_def']='Die Gleichungen wurden für einen D<sub>50</sub>-Bereich von 15 mm bis 278 mm entwickelt. Ergebnisse außerhalb dieses Bereichs sind extrapoliert und sollten mit zusätzlichem ingenieurmäßigem Urteilsvermögen verwendet werden.';
$ec_lang['rc_notes_6_term']='Höhenlage Auslaufvorschüttung';
$ec_lang['rc_notes_6_def']='Die Oberkante des Bruchsteins im Auslaufbereich sollte auf oder unter der Sohlhöhe des Unterliegergerinnes liegen. Liegt sie höher, ist der Auslaufstein instabil.';

$ec_lang['rc_notes_7_def']='Wenn die Normaltiefe im Zulaufgerinne kleiner ist als die erforderliche Wehrstauhöhe (H<sub>p</sub>) für den Abfluss q<sub>t</sub>, kommt es oberstrom der Einlaufschüttung zu eingeschränktem Abfluss oder Einstau. Dies ist grundsätzlich akzeptabel — Einstau vermindert die Fließgeschwindigkeit und verhindert Erosion oberstrom. Zur Prüfung: mit einem Wehrrechner H<sub>p</sub> für das gegebene q<sub>t</sub> und die Breite berechnen und mit der Normaltiefe im Zulaufgerinne vergleichen. Übersteigt H<sub>p</sub> die Normaltiefe, tritt Einstau auf.';
$ec_lang['rc_notes_4_term']='Literatur';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., und Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. Der USDA ARS veröffentlicht auch ein <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel-Arbeitsblatt</a> auf Basis derselben Methode.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Filter';
$ec_lang['rc_sketch_top_crest_curve'] = 'Oberkantenkurve';
$ec_lang['rc_sketch_outlet_apron']    = 'Auslaufvorschüttung';
$ec_lang['rc_sketch_radius']          = 'Radius';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Bewässerungsdruck';
$ec_lang['ip_main_title']='Kostenloser Online-Rechner für Bewässerungsdruck und Verteilungsgleichmäßigkeit';
$ec_lang['ip_main_desc']='Testzweig-Druck und Gleichmäßigkeitsschätzung';
$ec_lang['ip_h_supply']='Versorgungsdruck';
$ec_lang['ip_elev_supply']='Versorgungshöhe, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Emitter-Bemessungsdurchfluss, q<sub>design</sub>';
$ec_lang['ip_h_design']='Emitter-Bemessungsdruck';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 für Standard-Emitter ohne Druckausgleich; nahe 0 für druckkompensierte Emitter">Emitter-Abflussexponent, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Testpfad';
$ec_lang['ip_group_reach']='Strecke';
$ec_lang['ip_group_upstream']='Oberstrom';
$ec_lang['ip_group_downstream']='Unterstrom';
$ec_lang['ip_group_loss']='Verlust';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Ausgewählt: Diese Strecke ist ein Segment der Testleitung (Lateral), aus der einzelne Emitter Wasser entnehmen. Nicht ausgewählt: Diese Strecke ist eine Hauptleitung, die den Durchfluss nur an Laterale weiterleitet, die nicht auf dem Testpfad liegen.">Lat. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Lateral-Zeilen: nur die Emitter in dieser Strecke. Hauptleitungs-Zeilen: Gesamtzahl der Emitter auf Lateralen AUSSER diesem, die von dieser Strecke abzweigen. Für die Strecke der Hauptleitung, die an der Testleitung endet, zählen zusätzlich alle Laterale, die weiter entlang der Hauptleitung liegen, oder die denselben Knotenpunkt teilen (z. B. ein gegenüberliegendes Lateral) — ihr Durchfluss zweigt ebenfalls von dieser Strecke ab.">Emitter <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Höhe am unterstromigen Ende dieser Strecke. Optional bei inneren Zeilen (Standard: eben / gleich wie der Knoten darüber, falls leer gelassen). Erforderlich in der letzten Zeile: dieser Wert ist die Höhe des letzten Emitters, der direkt den erforderlichen Versorgungsdruck bestimmt.">US Höhe <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='Höhe des letzten Emitters (letzte Zeile) wurde leer gelassen und standardmäßig auf eben gesetzt — für ein genaues Ergebnis bitte eingeben';
$ec_lang['ip_press']='Druck';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Gesamter Streckenverlust, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Niedriger/negativer Druck — auf subatmosphärische Bedingungen prüfen';
$ec_lang['ip_pressure_warn_short']='Niedrig';
$ec_lang['ip_pressure_high']='Hoher Druck — Druckminderung erforderlich';
$ec_lang['ip_pressure_high_short']='Hoch';
$ec_lang['ip_max_head']='Max. zul. Druck';
$ec_lang['ip_max_head_tip']='Leitungen, deren Druck diesen Wert überschreitet, werden markiert. Leer lassen, um die Prüfung auf zu hohen Druck zu überspringen.';
$ec_lang['ip_h_far']='Druck am letzten Emitter';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Durchfluss, der nur in den modellierten Testpfad eintritt — für die gesamte Zone/das System siehe Q_zone unter Anwendungsauslegung weiter unten.">Versorgungsdurchfluss des Testpfads, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Durchfluss des letzten Emitters, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Durchschnittlicher Emitter-Durchfluss (Testleitung), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Wie viel höher (oder niedriger) Sie schätzen, dass eine typische Leitung im Vergleich zu dieser Testleitung arbeitet. Die Testleitung ist bewusst der angenommene schlechteste Fall, daher unterschätzt ihr eigener Durchschnitt den Feld-Durchschnitt — bei 0 belassen, verwenden die Gleichmäßigkeitsprüfung und die Zahlen zur Anwendungsauslegung unten den eigenen (wahrscheinlich optimistischen) Durchschnitt der Testleitung unverändert.">Geschätzte Δ-Druckdifferenz, Durchschn. gegenüber Testleitung <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral neu bewertet bei jeder Lateral-Zeile mit deren Druck plus der oben eingegebenen Druckdifferenz — ein Versuch, dafür zu korrigieren, dass die Testleitung der angenommene schlechteste Fall ist und nicht repräsentativ. Fließt sowohl in die Gleichmäßigkeitsprüfung als auch in den Abschnitt Anwendungsauslegung weiter unten ein.">Geschätzter Feld-Durchschnitt Emitter-Durchfluss, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Der berechnete Durchfluss des letzten Emitters geteilt durch den geschätzten Feld-Durchschnitt des Emitter-Durchflusses — dies ist eine Annäherung an die standardmäßige Verteilungsgleichmäßigkeit des unteren Viertels (Durchschnitt der unteren Gruppe ÷ Populationsmittelwert); sie stammt jedoch aus einer klein modellierten Stichprobe und einer vom Benutzer geschätzten Korrektur statt aus einer vollständigen statistischen Feldstichprobe. Werte bei oder über 1 sind möglich und gültig: Sie bedeuten nur, dass der Druck des letzten Emitters bei oder über dem geschätzten Feld-Durchschnitt liegt, sodass ein anderer Emitter der Punkt mit dem niedrigsten Druck ist. Dies kann daran liegen, dass der letzte Emitter auf tiefer gelegenem Gelände liegt, oder daran, dass die Δ-Druck-Schätzung zu klein ist.">Gleichmäßigkeitsprüfung, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='Der Druck am Testemitter ist ≥ Versorgungsdruck. Dies ist wahrscheinlich nicht der Emitter mit dem schlechtesten Fall, oder die Rohre könnten kleiner dimensioniert werden.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Dies unterscheidet sich von unserer Annäherung an das standardmäßige Gleichmäßigkeitsmaß.">Durchfluss des letzten Emitters ÷ Bemessungsdurchfluss, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Keine Lösung: Der erforderliche Versorgungsdruck übersteigt den eingegebenen Versorgungsdruck. Erhöhen Sie den Versorgungsdruck, verringern Sie den Bedarf, oder verwenden Sie ein größeres Rohr.';
$ec_lang['ip_notes_1_def']='Schätzt den Druck am letzten (entferntesten) Emitter und führt dann die Energielinie Strecke für Strecke zurück zur Versorgung, wobei Reibungs- und örtliche (Einzel-)Verluste addiert werden. Höhe und Geschwindigkeitshöhe werden an jedem Knoten abgezogen, um dort den tatsächlichen Druck auszugeben. Der geschätzte Druck am Fernende wird (per Bisektion) so lange angepasst, bis der berechnete erforderliche Versorgungsdruck mit dem eingegebenen Versorgungsdruck übereinstimmt — dasselbe geschlossene Problem, das auch der Rohrdurchfluss-Löser im Rechner Manning-Rohrdurchfluss löst, hier erweitert auf ein verzweigtes Netz.';
$ec_lang['ip_notes_2_term']='Hauptleitungs- und Lateralstrecken';
$ec_lang['ip_notes_2_def']='Jede Zeile ist eine Strecke entlang des einzigen hydraulisch schlechtesten Pfades (des Testpfads) von der Versorgung zum letzten Emitter. Eine Hauptleitungsstrecke leitet den Durchfluss nur an Laterale weiter, die nicht auf dem Testpfad liegen, daher ist ihre Entnahme eine einfache Multiplikation (Bemessungsdurchfluss × Gesamtzahl der Emitter dieser Strecke) — ohne lokale Druckabhängigkeit. Die Hauptleitung ist ein gemeinsames Stammrohr, daher muss die Strecke der Hauptleitung, die an der Testleitung endet, nicht nur die Laterale zwischen ihren eigenen Endpunkten einschließen, sondern auch alle Laterale, die noch weiter unten an der Hauptleitung liegen, oder die denselben Knotenpunkt teilen (z. B. ein gegenüberliegendes Lateral) — deren Durchfluss verläuft durch dieselbe Strecke, bevor er abzweigt, unabhängig davon, ob sie sonst irgendwo in dieser Tabelle auftauchen. Eine Lateralstrecke ist ein Segment der Testleitung selbst: Die Emitterabgabe wird aus dem tatsächlichen lokalen Druck über q = k·H<sup>x</sup> berechnet, und der Reibungsverlust wird durch Christiansens F(n)-Faktor verringert, um die Abnahme des Durchflusses zu berücksichtigen, da jeder Emitter in der Strecke Wasser entnimmt.';
$ec_lang['ip_notes_3_term']='Einschränkungen';
$ec_lang['ip_notes_3_def']='Modelliert einen festen Versorgungsdruck (keine Pumpenkennlinie), nur einen Testpfad (nicht das gesamte Feld) und eine Emitterkurve mit 2 Parametern (setzen Sie den Exponenten nahe 0, um einen druckkompensierten Emitter anzunähern). Es werden zwei unterschiedliche Gleichmäßigkeitsverhältnisse ausgegeben, die bewusst getrennt gehalten werden: q<sub>last</sub>/q<sub>avg,field</sub> ist eine Annäherung an die standardmäßige Verteilungsgleichmäßigkeit des unteren Viertels (Durchschnitt der unteren Gruppe ÷ Populationsmittelwert); dies stammt jedoch aus einer klein modellierten Stichprobe und einer vom Benutzer geschätzten Korrektur anstelle der vollständigen statistischen Feldstichprobe. Außerdem ist die Testleitung bewusst der angenommene schlechteste Fall, sodass ihr roher, unkorrigierter Durchschnitt den wahren Feld-Durchschnitt unterschätzen und die Gleichmäßigkeit besser erscheinen lassen würde, als sie ist; die Δ-Druck-Eingabe existiert eigens, um diese Verzerrung auszugleichen. Werte für die Gleichmäßigkeit bei oder über 1 sind weiterhin möglich: Sie bedeuten nur, dass der Druck des letzten Emitters bei oder über dem geschätzten Feld-Durchschnitt liegt, sodass ein anderer Emitter der Punkt mit dem niedrigsten Druck ist. Dies kann daran liegen, dass der letzte Emitter auf tiefer gelegenem Gelände liegt, oder daran, dass die Δ-Druck-Schätzung zu klein ist. q<sub>last</sub>/q<sub>design</sub> ist eine andere, nicht auf Gleichmäßigkeit bezogene Prüfung gegen den vom Hersteller angegebenen Nenndurchfluss — nützlich, um ein insgesamt über- oder unterdruckbeaufschlagtes System zu erkennen, aber es ist eine separate Prüfung, die zusammen mit dem Gleichmäßigkeitswert zu lesen ist, da der Bemessungs-/Nenndurchfluss unabhängig vom tatsächlichen mittleren Betriebsdruck des Systems ist.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). „Irrigation by sprinkling." California Agricultural Experiment Station Bulletin 670. Die ASAE/ASABE-Normen für die Mikrobewässerungsauslegung verwenden denselben Mehrfachauslass-Reibungsverlust-Ansatz.';
$ec_lang['ip_notes_5_term']='Anwendungsauslegung';
$ec_lang['ip_notes_5_def']='Beregnungsintensität und System-/Zonendurchfluss verwenden den geschätzten Feld-Durchschnitt des Emitter-Durchflusses (q<sub>avg,field</sub> — der eigene Durchschnitt der Testleitung, korrigiert durch die eingegebene Δ-Druck-Schätzung), nicht eine geschätzte Rate: PR = q<sub>avg,field</sub> / A<sub>e</sub>, gespeist vom korrigierten modellierten Wert. Abstand sowie systemweite Lateral-/Emitterzahlen sind hier separate Eingaben, da der Testpfad nur einen Zweig mit dem schlechtesten Fall modelliert, nicht jedes Lateral im Feld.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Verzweigtes Rohrnetz';
$ec_lang['bpn_main_title']='Kostenloser Online-Druckrechner für verzweigte Rohrnetze (ohne Ringschluss)';
$ec_lang['bpn_main_desc']='Durchfluss und Druck im verzweigten Rohrnetz (Baumstruktur)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Statische Versorgungshöhe: die Quellhöhe bei Durchfluss null. Ein Wasserspiegel in Reservoir oder Tank über der Versorgungshöhe, oder die Nullförderhöhe einer Pumpe. Punkte 2 und 3 hinzufügen, um eine Pumpen- oder veränderliche Versorgungskennlinie festzulegen; das Werkzeug liest die Höhe beim Bemessungsdurchfluss ab.';
$ec_lang['bpn_elev_source']='Versorgungshöhe';
$ec_lang['bpn_q_total']='Gesamtdurchfluss';
$ec_lang['bpn_q_total_tip']='Gesamtdurchfluss, der die Quelle verlässt (Summe aller Entnahmen im Netz).';
$ec_lang['bpn_p_min']='Niedrigster Druck';
$ec_lang['bpn_p_min_tip']='Der niedrigste unterstromige Druck im gesamten Netz; der kritische Übergabepunkt.';
$ec_lang['bpn_method']='Reibungsmethode';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Rohrleitungen';
$ec_lang['bpn_id_tip']='Name dieser Rohrleitung. Andere Leitungen verweisen in der Spalte Oberstrom-ID darauf.';
$ec_lang['bpn_upstream']='Oberstrom-ID';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID der Leitung, die diese speist. Leer lassen, um der unmittelbar darüberliegenden Leitung zu folgen (einfache Reihenleitung). Hier eine ID eingeben, um von einer anderen Leitung abzuzweigen.';
$ec_lang['bpn_roughness_tip']='Rohrrauheit für die gewählte Reibungsmethode: Manning n, Hazen-Williams C oder Darcy-Weisbach-Rauheitshöhe e (eine Länge). Typisches glattes Kunststoffrohr: n etwa 0,009, C etwa 150, e etwa 0,0015 mm.';
$ec_lang['bpn_demand']='Entnahme';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Fester Durchfluss, der am unterstromigen Ende dieser Leitung entnommen wird.';
$ec_lang['bpn_demand_mult']='Entnahmefaktor';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Skaliert die Entnahme aller Leitungen gleichzeitig — etwa für eine Spitzenstunden- oder Zukunftsprognose. Für die eingegebenen Entnahmewerte 1 verwenden.';
$ec_lang['bpn_elev_down']='US-Höhe';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Leitungsdurchfluss';
$ec_lang['bpn_q_line_tip']='Gesamtdurchfluss, den diese Leitung führt: ihre eigene Entnahme plus jede unterstromige Entnahme, die sie versorgt.';
$ec_lang['bpn_p_down']='US-Druck';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Druckhöhe (Überdruck) am unterstromigen Knoten dieser Leitung. Ein negativer Wert (markiert) bedeutet Unterdruck (unter Atmosphärendruck); Bemessung prüfen.';
$ec_lang['bpn_sketch_heading']='Netzdiagramm';
$ec_lang['bpn_source_label']='Quelle';
$ec_lang['bpn_line_problem']='Diese Leitung ist nicht mit der Quelle verbunden: Sie verweist auf eine unbekannte Oberstrom-ID, verweist auf sich selbst, wiederholt eine ID, die eine andere Leitung bereits verwendet, oder bildet einen Ringschluss. Nicht verbundene Leitungen bleiben ungelöst.';
$ec_lang['bpn_bad_id_short']='Fehlerhafte ID';


$ec_lang['bpn_pressure_warn']='Niedriger/negativer Druck; auf Unterdruck (unter Atmosphärendruck) prüfen';
$ec_lang['bpn_pressure_warn_short']='Niedrig';
$ec_lang['bpn_notes_1_term']='Standardmäßig in Reihe, verzweigt nur bei Bedarf';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Bleibt Oberstrom-ID leer, schließt die Leitung als Reihenleitung an die darüberliegende Leitung an. Die ID einer Oberstromleitung eingeben, um von ihr abzuzweigen. Standard ist eine Reihenleitung; ein Baum entsteht nur dort, wo eine Abzweigung eingegeben wird.';
$ec_lang['bpn_notes_2_term']='Nur verzweigte Netze, keine Ringschlüsse';
$ec_lang['bpn_notes_2_def']='Jede Leitung hat genau eine Oberstromleitung (ein Baum). Dieses Werkzeug löst keine vermaschten (Ring-)Netze; dafür sind iterative Methoden nötig (EPANET oder ähnlich). Da das Netz keine Ringschlüsse enthält, ist die Lösung direkt und exakt.';
$ec_lang['bpn_notes_3_term']='Keine aktiven Druckregler';
$ec_lang['bpn_notes_3_def']='Ein fester Einzelverlust-Ventilbeiwert (ein k-Wert) kann hinzugefügt werden, aber keine Druckminder- oder Druckhalteventile (PRV/PSV). Deren Öffnungs-/Schließzustand hängt von Durchfluss und Druck ab, was Iteration erzwingen würde.';
$ec_lang['bpn_supply2_q']='Versorgungsdurchfluss 2';
$ec_lang['bpn_supply2_h']='Versorgungshöhe 2';
$ec_lang['bpn_supply3_q']='Versorgungsdurchfluss 3';
$ec_lang['bpn_supply3_h']='Versorgungshöhe 3';
$ec_lang['bpn_supply_pt_tip']='Optionale Punkte 2 und 3 der Versorgungskennlinie. Für jeden einen Durchfluss und eine Höhe eingeben, um eine Pumpe oder jede Quelle abzubilden, deren Höhe mit steigender Abgabe sinkt; das Werkzeug liest die Höhe beim Bemessungsdurchfluss ab. Punkt 1 oben ist die statische Höhe bei Durchfluss null. 2 und 3 für eine konstante Reservoirhöhe leer lassen.';
$ec_lang['bpn_h_supply']='Versorgungshöhe';
$ec_lang['bpn_h_supply_tip']='Quellhöhe beim Bemessungsdurchfluss, abgelesen von der Versorgungskennlinie. Entspricht der eingegebenen Quellhöhe, wenn die Kennlinie flach verläuft (ein Reservoir).';
$ec_lang['bpn_supply1_h']='Statische Versorgungshöhe';
$ec_lang['lpn_main_menu']='Wasserversorgungsnetz';
$ec_lang['lpn_main_title']='Kostenlose Online-Modellierung von Wasserverteilungsnetzen mit dem EPANET-Löser';
$ec_lang['lpn_main_desc']='Wasserversorgungsnetz-Analyse: Zeichnen Sie ein vermaschtes Rohrnetz oder importieren Sie EPANET-Dateien';
$ec_lang['lpn_title_units']='{units}-Einheiten';
$ec_lang['lpn_tool_select']='Auswählen';
$ec_lang['lpn_tool_add_junction']='Entnahmeknoten';
$ec_lang['lpn_tool_add_reservoir']='Reservoir';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Tank';
$ec_lang['lpn_tool_add_pipe']='Rohr';
$ec_lang['lpn_tool_add_pump']='Pumpe';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Ventil';
$ec_lang['lpn_tool_add_text']='Text';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Entnahmeknoten-Rohr-Kette';
$ec_lang['lpn_tool_vertices']='Stützpunkte';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Kunde';
$ec_lang['lpn_tool_add_meter_tip']='Geben Sie den Kundenpunkt an und dann dessen Anschluss: eine Verbindung oder einen Knoten. Die dem Kunden zugewiesene Entnahme wird zum Knoten am nächstgelegenen Ende dieser Verbindung addiert.';
$ec_lang['lpn_mode_add_meter']='Kunde: Geben Sie an, wo sich der Kunde befindet, und wählen Sie dann das Rohr oder den Knoten aus, der ihn versorgt. Oder brechen Sie mit Esc ab.';
$ec_lang['lpn_pane_tab_customers']='Kunden';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Figuren';
$ec_lang['lpn_pane_shape_closed']='Geschlossen';
$ec_lang['lpn_pane_shape_points']='Punkte';
$ec_lang['lpn_customer_heading']='Kunde {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Entnahme je Anschluss';
$ec_lang['lpn_field_meter_count']='Anzahl der Anschlüsse';
$ec_lang['lpn_field_meter_total']='Gesamtentnahme';
$ec_lang['lpn_field_meter_total_tip']='Gesamtwert, der zum unten genannten Entnahmeknoten addiert wird.';
$ec_lang['lpn_field_meter_pipe']='Verbundenes Element';
$ec_lang['lpn_field_meter_pipe_suggest']='Das nächstgelegene Element ist {id}. Geben Sie hier seine ID ein, um diesen Kunden mit ihm zu verbinden.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Verbunden mit';
$ec_lang['lpn_field_meter_node_tip']='Der Entnahmeknoten, mit dem dieser Kunde verbunden ist. Ziehen Sie den Anschlusspunkt auf ein Rohr, um ihn stattdessen von einer Station entlang dieses Rohrs zu versorgen.';
$ec_lang['lpn_meter_pipe_unknown']='Nichts in diesem Projekt heißt {id}, daher wurde der Kunde dort belassen, wo er war.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Kein Muster in diesem Projekt heißt {id}, daher wurde der Kunde unverändert belassen.';
$ec_lang['lpn_meter_placed']='Kunde {id} hinzugefügt. Geben Sie seine Beschreibung und Entnahme in der Tabelle Kunden ein, oder wählen Sie ihn im Modus Auswählen aus, um sein Eigenschaftenfeld zu öffnen.';
$ec_lang['lpn_field_meter_pipe_tip']='Das Element, mit dem der Anschluss dieses Kunden verbunden ist. Geben Sie hier oder in der Tabelle Kunden die ID eines anderen Elements ein, um es zu ändern, oder ziehen Sie den Anschlusspunkt auf ein anderes Element.';
$ec_lang['lpn_field_meter_station']='Station entlang des Rohrs (%)';
$ec_lang['lpn_field_meter_station_tip']='Distanz entlang des Rohrs bis zum Anschluss, als Prozentsatz des Rohrs vom ersten Knoten zum zweiten. 0 liegt an einem Ende, 100 am anderen. Der Kreis auf dem Rohr leistet mit dem Zeiger dasselbe.';
$ec_lang['lpn_field_meter_offset']='Abstand vom Rohr';
$ec_lang['lpn_field_meter_offset_tip']='Positiv ist rechts vom Rohr, vom ersten Knoten zum zweiten gesehen. Die Eingabe eines Werts hier kann den Kunden auf die andere Seite der Hauptleitung verschieben, und die Anschlussleitung steht dabei immer rechtwinklig zur Hauptleitung.';
$ec_lang['lpn_field_meter_lumped']='Zum Knoten hinzugefügt';
$ec_lang['lpn_field_meter_lumped_tip']='Nächstgelegener Knoten; die Entnahmen dieses Kunden werden dort hinzugefügt.';
$ec_lang['lpn_node_customers']='Kundenentnahmen';
$ec_lang['lpn_node_customers_tip']='Liste der Kunden, die hier hinzugefügt wurden, weil dieser Knoten ihr nächstgelegener war. Kundenentnahmen kommen zu den anderen hier aufgeführten Entnahmen hinzu. Ein Kunde wird dort bearbeitet, wo er auf der Karte liegt, oder in der Tabelle Kunden.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} von Kunden ({n})';
$ec_lang['lpn_customer_detached']='⚠ Dieser Kunde ist mit keinem Rohr verbunden, daher steckt seine Entnahme nicht in den Ergebnissen. Löschen Sie ihn, oder zeichnen Sie ein Rohr und verschieben Sie den Kunden darauf.';
$ec_lang['lpn_customer_fixed_head']='⚠ Das nahe Ende dieses Rohrs hat einen festen Wasserspiegel, daher wirkt sich diese Entnahme nicht auf die Simulation aus.';
$ec_lang['lpn_customer_node_inactive']='Dieser Kunde ist einem Entnahmeknoten zugeordnet, der in diesem Szenario inaktiv ist, daher geht seine Entnahme nicht in die Berechnung ein.';
$ec_lang['lpn_customer_detached_count']='Kunden ohne Verbindung zu einem Rohr ({n}). Ihre Entnahme wird nicht berücksichtigt.';
$ec_lang['lpn_meter_pick_pipe']='Wählen Sie jetzt das Rohr oder den Knoten aus, der diesen Kunden versorgt. Der Kunde bleibt dort, wo Sie ihn platziert haben. Drücken Sie Esc, um abzubrechen.';
$ec_lang['lpn_inp_export_flat_customers']='Eine EPANET-Datei kennt keine Kunden. Die Entnahme der Kunden in diesem Projekt ({n}) wird als Entnahmezeile an dem Entnahmeknoten geschrieben, dem jeder Kunde zugeordnet ist, benannt mit dem Tag des Kunden. Die Datei hält den Kunden selbst nicht fest: seinen Standort, das Rohr, das ihn versorgt, die Stelle entlang dieses Rohrs, an der der Anschluss ansetzt, oder wie viele Anschlüsse er vertritt. Diese Informationen bleiben im Projekt; speichern Sie die Projektdatei, um sie zu behalten.';

$ec_lang['lpn_area_hint_window_start']='Geben Sie eine Ecke des Fensters an.';
$ec_lang['lpn_area_hint_window_go']='Geben Sie die gegenüberliegende Ecke an, um abzuschließen.';
$ec_lang['lpn_area_hint_lasso_start']='Geben Sie einen Punkt an, um den Umriss zu beginnen.';
$ec_lang['lpn_area_hint_lasso_go']='Bewegen Sie den Zeiger, um den Umriss zu zeichnen. Geben Sie den letzten Punkt an, um abzuschließen.';
$ec_lang['lpn_area_hint_polygon_start']='Geben Sie die erste Ecke der Polygonfläche an. Doppelklicken Sie zum Abschließen.';
$ec_lang['lpn_area_hint_polygon_go']='Geben Sie jede Ecke an. Doppelklicken Sie auf die letzte, um abzuschließen.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Halten Sie beim Auswählen die Umschalttaste gedrückt, um mit der bestehenden Auswahl fortzufahren und Ihre Auswahl hinzuzufügen oder zu entfernen (umschalten).';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Drücken Sie auf die Karte, ziehen Sie um das Gewünschte und lassen Sie dann los.';
$ec_lang['lpn_area_hint_touch_go']='Ziehen Sie um das Gewünschte und lassen Sie zum Abschließen los.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Dies anzeigen';
$ec_lang['lpn_multi_title']='{n} ausgewählt';
$ec_lang['lpn_multi_varies']='Unterschiedlich';
$ec_lang['lpn_multi_applied']='{prop} bei {n} festgelegt.';
$ec_lang['lpn_multi_no_fields']='Diese haben nichts, was hier gemeinsam festgelegt werden kann.';
$ec_lang['lpn_pane_pasted']='Eingefügte Zellen ({n}). Nicht geänderte Zellen ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Wählen Sie diesen Bereich aus, und fügen Sie Zeilen aus einer Tabellenkalkulation ein, um sie hinzuzufügen.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='IDs, die diese Einfügung ändert ({n}). Klicken Sie auf Einfügen, um diese Zeilen umzubenennen. Klicken Sie auf Abbrechen, um nichts zu ändern.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Es wurde nichts eingefügt. {reasons}';
$ec_lang['lpn_pane_paste_more']='Weitere Zeilen mit Problemen, hier nicht angezeigt: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Zeile {row}: Eine neue Zeile braucht eine ID.';
$ec_lang['lpn_pane_paste_bad_id']='Zeile {row}: Die ID {id} enthält ein Leerzeichen oder ein Anführungszeichen.';
$ec_lang['lpn_pane_paste_id_taken']='Zeile {row}: Die ID {id} wird bereits verwendet.';
$ec_lang['lpn_pane_paste_id_twice']='Zeile {row}: Die ID {id} wird in diesem Einfügevorgang zweimal verwendet.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Zeile {row}: Ein neuer Knoten braucht sowohl {first} als auch {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Zeile {row}: Eine neue Verbindung braucht einen Von-Knoten und einen Nach-Knoten.';
$ec_lang['lpn_pane_paste_no_node']='Zeile {row}: Der Knoten {id} existiert noch nicht. Fügen Sie zuerst Ihre Knoten ein, dann Ihre Verbindungen.';
$ec_lang['lpn_pane_paste_same_ends']='Zeile {row}: Von und Nach sind derselbe Knoten.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Zeile {row}: {text} ist kein gültiger Wert für {col}.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Zeile {row}: Ein neuer Text braucht sowohl {first} als auch {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Zeile {row}: {id} ist noch kein Knoten oder Rohr in diesem Netz. Fügen Sie es zuerst ein, dann diesen Text.';
$ec_lang['lpn_pane_paste_customer_no_position']='Zeile {row}: Ein neuer Kunde braucht sowohl {first} als auch {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Zeile {row}: Eine neue Figur braucht ihre Punkte.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Zeile {row}: {text} ist keine Liste von Punkten. Schreiben Sie jeden Punkt als {pair}, mit einem Punkt (.) als Dezimalzeichen, und trennen Sie die Punkte mit |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Zeile {row}: Eine geschlossene Figur braucht mindestens drei Punkte.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Zeile {row}: Ein neuer Kunde braucht ein verbundenes Rohr oder einen verbundenen Knoten.';
$ec_lang['lpn_pane_paste_no_pipe']='Zeile {row}: Das Rohr {id} existiert noch nicht. Fügen Sie zuerst Ihre Rohre ein, dann Ihre Kunden.';
$ec_lang['lpn_pane_paste_no_customer_node']='Zeile {row}: Der Knoten {id} existiert noch nicht. Fügen Sie zuerst Ihre Entnahmeknoten ein, dann Ihre Kunden.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Zeile {row}: Der Knoten {id} hat kein Rohr, an das ein Kunde angeschlossen werden kann.';
$ec_lang['lpn_pane_filled']='Nach unten ausgefüllte Zellen ({n}). Nicht geänderte Zellen ({skipped}).';
$ec_lang['lpn_pane_filldown']='Nach unten ausfüllen';
$ec_lang['lpn_pane_delete_element']='Element löschen';
$ec_lang['lpn_pane_delete_elements']='Elemente löschen';
$ec_lang['lpn_pane_fill_none']='In dieser Auswahl kann nichts nach unten ausgefüllt werden.';
$ec_lang['lpn_pane_ctrlenter_filled']='Ausgefüllte Zellen ({n}). Nicht geänderte Zellen ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Diese Spalte ausblenden';
$ec_lang['lpn_pane_hide_cols']='Diese Spalten ausblenden';
$ec_lang['lpn_pane_show_all_cols']='Alle Spalten anzeigen';
$ec_lang['lpn_pane_sort_asc']='Aufsteigend sortieren';
$ec_lang['lpn_pane_sort_desc']='Absteigend sortieren';
$ec_lang['lpn_pane_manage_cols']='Spalten verwalten…';
$ec_lang['lpn_pane_manage_cols_title']='Spalten verwalten';
$ec_lang['lpn_pane_manage_cols_show']='Anzeigen';
$ec_lang['lpn_pane_manage_cols_up']='Nach oben verschieben';
$ec_lang['lpn_pane_manage_cols_down']='Nach unten verschieben';
$ec_lang['lpn_pane_manage_cols_top']='An den Anfang verschieben';
$ec_lang['lpn_pane_manage_cols_bottom']='An das Ende verschieben';
$ec_lang['lpn_pane_manage_cols_width']='Breite (em)';
$ec_lang['lpn_pane_width_tip']='Spaltenbreiten werden in diesem Browser gespeichert, nicht im Projekt. Doppelklicken Sie auf einen Spaltentrenner, um die Standardbreite wiederherzustellen.';
$ec_lang['lpn_pane_colmenu_tip']='Spalten ausblenden oder verwalten';
$ec_lang['lpn_tool_area_window']='Fenster auswählen';
$ec_lang['lpn_tool_area_lasso']='Lasso auswählen';
$ec_lang['lpn_tool_area_polygon']='Polygon auswählen';
$ec_lang['lpn_tool_delete']='Löschen';
$ec_lang['lpn_tool_zoom_extent']='Alles anzeigen';
$ec_lang['lpn_tool_zoom_selection']='Auf Auswahl zoomen';
$ec_lang['lpn_tool_zoom_window']='Fenster zoomen';
$ec_lang['lpn_zoom_in']='Vergrößern';
$ec_lang['lpn_zoom_out']='Verkleinern';
$ec_lang['lpn_field_text_bold']='Fetter Text';
// Justification for a Text object (Task 342). **The standard terms, and nothing invented** (Tom,
// 2026-08-17: "standard English usage would be better... Horizontal justification and Vertical
// justification; you don't even have to mention the anchor point").
//
// **NO SYNONYM ENTRY, and the reason is a rule rather than an omission** (Tom, 2026-08-18: "no syn.
// It's a technical term. We can only give a definition, which is not our job."). A plain sentence
// (dev/plain-sentences.md, then $ec_lang_syn) holds phrases that could STAND ON THE CONTROL in place of the label; a technical term has no such
// alternatives, and what a first draft put there was a definition wearing a synonym's clothes.
// The Text table's own column naming what a Text is attached to (a node or a link ID), read-only:
// attaching and detaching are map gestures, never a typed rename.
$ec_lang['lpn_field_text_anchor']='Angeschlossen an';
$ec_lang['lpn_field_text_align']='Horizontale Ausrichtung';
$ec_lang['lpn_field_text_align_left']='Links';
$ec_lang['lpn_field_text_align_center']='Mitte';
$ec_lang['lpn_field_text_align_right']='Rechts';
$ec_lang['lpn_field_text_valign']='Vertikale Ausrichtung';
$ec_lang['lpn_field_text_valign_top']='Oben';
$ec_lang['lpn_field_text_valign_middle']='Mitte';
$ec_lang['lpn_field_text_valign_bottom']='Unten';
$ec_lang['lpn_field_text_rotation']='Winkel (Grad)';
$ec_lang['lpn_field_text_match_pipe']='Zum Winkel der nächsten Verbindung drehen';
$ec_lang['lpn_field_text_flip']='Um 180° drehen';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Verknüpft mit';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Dieser Text wurde nah genug an einem Element platziert, um ihm zu folgen, daher bewegt er sich mit diesem Element und hat eine Hinweislinie. Ein Text mit Hinweislinie übernimmt seine horizontale und vertikale Ausrichtung von der Seite, an der er sitzt, weshalb diese beiden Zeilen nicht angeboten werden, solange er verknüpft ist.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Emitterkoeffizient';
$ec_lang['lpn_field_emitter_tip']='Ein zusätzlicher Abfluss, der vom Druck abhängt, etwa für einen Sprinkler, einen offenen Auslass oder ein simuliertes Leck. Der freigesetzte Durchfluss ist dieser Koeffizient mal dem Druck, potenziert mit dem Emitterexponenten, der einmal für das gesamte Netz unter Einstellungen, Berechnung, Hydraulik festgelegt wird. Lassen Sie dieses Feld bei einem gewöhnlichen Entnahmeknoten leer.';
$ec_lang['lpn_field_elev']='Höhe';
// Task 193 trap-term tips. Every one of these is a DEFINITION the user can read, which is also
// what anchors the concept for the 26 translators in sprint 146.06 -- per CLAUDE.md's polysemy
// protocol, a visible tip is the preferred home for a definition, in place of a plain-sentence
// entry carrying translatable payload nobody on the page can see.
// A reservoir carries an elevation AND a head. Leaving the head blank means "the water surface is
// at the reservoir's own elevation"; the placeholder string is what shows in that empty box.
// This USED to read "so it doubles as a tank" (Tom, 2026-07-30), which was true only while there
// was no tank. Since Task 248 there is one, and the two are different assets: a reservoir's level
// never moves, a tank's does. Raising a reservoir's head is still a legitimate thing to do -- it is
// just not how you model storage any more.
$ec_lang['lpn_field_head']='Druckhöhe';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Wasserspiegel im Reservoir, angegeben als Höhe, nicht als Druck. Leer lassen, um den Wasserspiegel auf die Reservoirhöhe zu setzen.';
// ---- Tank fields (Task 248) ----
// EVERY ONE OF THESE IS A HEIGHT IN THE ELEVATION/HEAD UNIT, the tank diameter included, and each
// tip says so in words a reader can act on. The diameter is the one that catches people: it is a
// distance across the ground of the same order as the elevations beside it, so reading it in the
// pipe-diameter unit would put a 15 m tank on screen as 15000. Same reason the three levels say
// "measured up from the tank bottom" rather than leaving the datum to be guessed -- EPANET measures
// a tank level from the vessel floor, not from the same zero the elevations use.
// A tank has two elevations (Tom, 2026-10-11): Elevation is the ground, the pressure datum as at a
// junction; Base elevation is the tank bottom, EPANET's [TANKS] Elevation, from which depth and
// volume are measured.
$ec_lang['lpn_field_tank_base_elev']='Höhe des Tankbodens';
$ec_lang['lpn_field_tank_base_elev_tip']='Höhe des Tankbodens, von der aus Wassertiefe und Volumen gemessen werden. Bleibt das Feld leer, liegt der Boden auf Geländehöhe.';
$ec_lang['lpn_tank_ground_elev_tip']='Geländehöhe am Tank. Der Druck am Tank wird von hier aus gemessen, wie an einem Entnahmeknoten.';
$ec_lang['lpn_field_tank_level']='Anfangstiefe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Tiefe des im Tank stehenden Wassers, gemessen vom Tankboden nach oben.';
$ec_lang['lpn_field_tank_minlevel']='Niedrigste Wassertiefe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Minimal zulässige Tiefe, gemessen vom Tankboden nach oben.';
$ec_lang['lpn_field_tank_maxlevel']='Höchste Wassertiefe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Maximal zulässige Tiefe, gemessen vom Tankboden nach oben.';
$ec_lang['lpn_field_tank_diameter']='Tankdurchmesser';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Für einen senkrechten Zylinder. Gleiche Einheit wie die Höhe, nicht die des Rohrdurchmessers. Sie bestimmt, wie viel Wasser eine bestimmte Tiefe fasst.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Höhe des Wasserspiegels im Tank: die Höhe des Tankbodens plus die Wassertiefe.';
$ec_lang['lpn_close']='Schließen';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Links von der Karte andocken';
$ec_lang['lpn_dock_right']='Rechts von der Karte andocken';
$ec_lang['lpn_dock_float']='Schwebend';
$ec_lang['lpn_dock_autohide']='Automatisch ausblenden';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Eigenschaften';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Nichts ist ausgewählt. Wählen Sie ein Element auf der Karte aus, um seine Eigenschaften zu sehen.';
$ec_lang['lpn_empty_hint']='Verwenden Sie Datei, Neues Projekt, um ein Beispiel zu öffnen. Oder beginnen Sie, indem Sie über die Werkzeugleiste ein Reservoir, einen Entnahmeknoten und ein Rohr hinzufügen.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Ihr Netz ist unversehrt.';
// The examples gallery (ROADMAP Task 314). lpn_empty_hint above is no longer rendered by the page
// -- the empty canvas shows the gallery instead -- but the key is KEPT rather than deleted while
// the gallery is new: it is the fallback sentence if the manifest cannot be fetched, and deleting
// a key translated into 26 languages to get it back a week later is the expensive direction.
// **THE ENGINE CLAUSE IS GONE FROM THIS BANNER** (Task 605, Tom 2026-09-06: *"No more banner about
// the EPANET solver."*). It read "with the EPANET solver" and was, under Task 222, the one place
// this page said what engine it runs. EPANET is now simply what solves, so a banner announcing it
// advertises a choice the visitor is no longer being asked to make. The gallery keeps its welcome;
// lpn_main_title still names EPANET, which is where a search engine reads it, and that claim is
// true and stays.
$ec_lang['lpn_examples_welcome']='Willkommen bei der Modellierung von Wasserversorgungsnetzen, mit dem EPANET-Löser';
$ec_lang['lpn_examples_heading']='Kopie eines Beispiels öffnen';
$ec_lang['lpn_examples_sub']='Jedes Beispiel wird als Kopie geöffnet. Bearbeiten und speichern Sie sie, oder öffnen Sie eine neue Kopie, um von vorn zu beginnen.';
$ec_lang['lpn_examples_open']='Öffnen';
$ec_lang['lpn_examples_menu']='Beispiel öffnen…';
$ec_lang['lpn_examples_blank']='Oder hier beginnen';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Knoten: {nodes}, Verbindungen: {links}';
$ec_lang['lpn_examples_failed']='Die Beispiele konnten nicht geladen werden. Verwenden Sie Datei, Neues Projekt, um eine Zeichnung zu beginnen.';
$ec_lang['lpn_examples_loading']='Beispiele werden geladen…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Etwas reparieren';
$ec_lang['lpn_help_notes']='Hinweise zu dieser Seite';
$ec_lang['lpn_guide_about_heading']='Über diesen Rechner';
$ec_lang['lpn_guide_group_from']='Aus {menu}';
$ec_lang['lpn_guide_menu_named']='Menü {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Tabellen und Tastenkürzel';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Anleitung';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Inhalt';
$ec_lang['lpn_guide_rail_hide']='Inhalt ausblenden';
$ec_lang['lpn_guide_rail_show']='Inhalt anzeigen';
$ec_lang['lpn_guide_search']='Anleitung durchsuchen';
$ec_lang['lpn_guide_boxes_heading']='Felder';
$ec_lang['lpn_guide_boxes_intro']='Jedes Feld kann verschoben, in der Größe geändert, links oder rechts an der Karte angedockt oder geschlossen werden. Das ? in der Titelleiste eines Felds öffnet dessen Hilfe.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Verlässt der Zeiger ein Feld ohne Fokus, wird es nach kurzer Verzögerung ausgeblendet. Ein Feld mit Fokus wird ausgeblendet, wenn Sie außerhalb davon klicken, Esc drücken oder mit Tab aus dem Feld wechseln, während der Zeiger woanders steht.';
$ec_lang['lpn_guide_box_help']='Hilfe zu diesem Feld';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Feld {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Ein abgeblendeter Name bezeichnet eine Schaltfläche, die in der Werkzeugleiste derzeit ausgeblendet ist.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Zeigt die Eigenschaften des ausgewählten Elements oder mehrerer ausgewählter Elemente. Das Feld öffnet sich neben der Auswahl oder dort, wohin es zuletzt verschoben wurde. Ein geänderter Wert ändert das Netz sofort, und die Beschriftung des Elements auf der Karte und der Bereich Tabellen werden mit aktualisiert. Berechnete Ergebnisse stehen in schreibgeschützten Zeilen und können nicht bearbeitet werden.';
$ec_lang['lpn_guide_text_find_popup']='Findet die Elemente, die eine Bedingung erfüllen, etwa alle Rohre unter 8 in. oder alle Entnahmeknoten unter 40 psi, und kann eine Eigenschaft an allen in einem Arbeitsgang ändern. Verwenden Sie es, um ein Modell vor der Berechnung zu prüfen (eine fehlende Höhe, ein in der falschen Einheit eingegebener Durchmesser), um nach der Berechnung Problemstellen aufzulisten (niedriger Druck, hohe Geschwindigkeit) und um eine Korrektur an vielen Elementen vorzunehmen.\n\nDie Listen Wonach gesucht wird, Eigenschaft, Bedingung und Wert bilden eine Bedingung und schreiben sie als Textzeile in das Feld Abfrage. Die Zeile kann auch direkt bearbeitet werden, und die Listen folgen ihr. Eine Abfrage, die die Listen nicht ausdrücken können, etwa zwei mit ODER verknüpfte Bedingungen, blendet die Listen aus, bis auf die Schaltfläche Stattdessen die Felder verwenden geklickt wird. Zum Suchen drücken Sie Enter im Feld Abfrage oder klicken auf die Schaltfläche Suchen.';
$ec_lang['lpn_guide_text_settings_box']='Enthält die Einstellungen des geöffneten Projekts und dieses Browsers, in Abschnitte gegliedert. Wählen Sie Wasser, Einstellungen, um es zu öffnen. Zwei Schaltflächen, Standardwerte wiederherstellen und Neu beginnen, setzen sie zurück. Das Feld ist durchsuchbar: Geben Sie unter Einstellungen durchsuchen ein oder mehrere Wörter ein, um nur die Einstellungen aufzulisten, die alle diese Wörter enthalten. Position und Größe dieses Felds werden nur in diesem Browser gespeichert.';
$ec_lang['lpn_guide_text_library_box']='Enthält die Muster, Kennlinien, Rohrtypen, Formstücklisten, Steuerungen und Regeln des Projekts, je einen Abschnitt. Wählen Sie Wasser, Bibliotheken, um es zu öffnen. Ein Element verweist über die ID des Eintrags auf ein Muster, eine Kennlinie, einen Rohrtyp oder eine Formstückliste, und der Eintrag wird hier angelegt, bearbeitet und gelöscht. Alles wird mit dem Projekt gespeichert, und Rückgängig macht eine hier vorgenommene Änderung rückgängig. Position und Größe des Felds werden nur in diesem Browser gespeichert.';
$ec_lang['lpn_guide_text_energy_box']='Berichtet Energieverbrauch, Spitzenleistung und Kosten jeder Pumpe über die letzte Simulation mit erweitertem Zeitraum, anhand des Wirkungsgrads jeder Pumpe und des unter Einstellungen, Energie festgelegten Energiepreises. Dazu sind eine Gesamtlaufzeit in den Einstellungen und ein berechnetes Netz erforderlich. Das Netz wird nicht geändert.';
$ec_lang['lpn_guide_text_contour_box']='Steuert die auf der Karte gezeichnete Konturdarstellung aus dem unter Knoten einfärben nach gewählten Knotenwert, im Farbschema, das unter Einstellungen, Visualisierung, Knotenfarben gewählt ist: die Füllung und ihre Deckkraft, den Abstand der Konturlinien und deren Beschriftungen sowie die Reichweite der Farbe von jedem Rohr aus. Ist Keine Farbe gewählt, gibt es keinen Wert zum Darstellen, und es wird nichts gezeichnet. Darstellung anzeigen blendet die Darstellung ein oder aus und ändert keine andere Einstellung; die Knotenfarben bleiben bestehen. Es ändert nur die Anzeige, nicht das Netz.';
$ec_lang['lpn_guide_text_scncmp_box']='Berechnet jedes Szenario, das im Szenarioverwaltung angehakt ist (alle, solange kein Häkchen entfernt wurde), an einer Kopie der Zeichnung und stellt für jedes die Anzahl der Überschreibungen, den Entnahmefaktor, die Gesamtlaufzeit, den hydraulischen Zeitschritt, den niedrigsten Druck und die höchste Geschwindigkeit tabellarisch dar. Wählen Sie Wasser, Berichte, Szenarienvergleich, um es zu öffnen. Der Vergleich beginnt beim Öffnen und beginnt nach jeder Änderung erneut, solange das Feld geöffnet bleibt.\n\nDas Projekt wird nicht geändert, und das geöffnete Szenario bleibt, wie es war.';
$ec_lang['lpn_guide_text_rptbox']='Zeigt den EPANET-Textbericht des letzten Laufs, einschließlich seiner Warnungen und der Netzübersicht. Jeder Löser schreibt ihn, für einen einzelnen Zeitpunkt oder für eine Simulation mit erweitertem Zeitraum. Jeder Lauf ersetzt ihn, und eine Änderung, die keinen Lauf auslöst, lässt den vorherigen Bericht bestehen.';
$ec_lang['lpn_guide_text_status_box']='Listet in zeitlicher Reihenfolge jede Änderung während der letzten Simulation mit erweitertem Zeitraum auf: das Öffnen oder Schließen einer Pumpe, eines Ventils oder eines Rohrs, einen Tank, der sich zu füllen oder zu leeren beginnt oder voll oder leer wird, sowie jeden Zeitschritt, der nicht vollständig konvergiert ist. Es werden nur Änderungen aufgelistet, nicht jeder Zeitschritt.';
$ec_lang['lpn_guide_text_full_box']='Listet jeden Knoten und jede Verbindung zu jedem Berichtszeitschritt in den Einheiten auf, die der Bereich Tabellen zeigt. Ohne Simulation mit erweitertem Zeitraum zeigt es die aktuelle Lösung zu einem einzelnen Zeitpunkt. Herunterladen, Kopieren oder Drucken umfasst alle Zeitschritte, und die Tabelle zeigt jeweils einen.';
$ec_lang['lpn_guide_text_calib_box']='Vergleicht eine Datei mit Feldmessungen mit den berechneten Ergebnissen an denselben Orten und zu denselben Zeiten, eine Datei je Parameter. Die Datei wird nur für die aktuelle Sitzung gehalten und nicht mit dem Projekt gespeichert.';
$ec_lang['lpn_guide_text_hotkeys_popup']='Die Anleitung. Seine Abschnitte sind Anleitung verwenden, Werkzeugleiste, Menüs, Karte, Screenshot, Tabellen, Felder, Über diesen Rechner und Hinweise zu dieser Seite. Werkzeugleiste und Menüs führen jede Schaltfläche der Werkzeugleiste und jede Menüzeile mit ihrem Tastenkürzel auf, Felder hat einen Eintrag für jedes Feld, und die übrigen Abschnitte beschreiben, was die Seite tut. Das Wählen einer Zeile zeigt, wo sich das Bedienelement befindet; es führt es nie aus. Drücken Sie Strg+K zum Suchen oder, solange die Anleitung den Fokus hat, /. Strg+K sucht nicht, solange eine Frage geöffnet ist.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Die Abfragesprache';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>Eine Bedingung. Der Bereich ist Alles, Entnahmeknoten, Reservoir, Tank, Rohr, Pumpe, Ventil, Text, Kunde oder Quelle. Die Eigenschaft ist ein beliebiger Eintrag der Liste <strong>Eigenschaft</strong> für diesen Bereich.</td></tr><tr><td>Bedingungen</td><td>gleich, größer als, kleiner als, enthält, Höchste n, Niedrigste n und leer. Enthält gilt nur für Text. Bei Höchste n und Niedrigste n ist n eine Anzahl, etwa Höchste 5. Mit dem Buchstaben n selbst, etwa <code>Pipe.Velocity n highest</code>, oder bei leerem Feld <strong>Wert</strong> werden 10 Elemente aufgelistet. Leer findet die Elemente, die für die Eigenschaft keinen Wert haben. Die Konnektivität hat vier Bedingungen und nimmt keinen Wert an.</td></tr><tr><td>Werte</td><td>Eine Zahl wird ohne Einheit in der Einheit eingegeben, die in <strong>Eigenschaften</strong> und im Bereich <strong>Tabellen</strong> angezeigt wird: 40, nicht 40 psi. Text, auch eine ID, steht in einfachen oder doppelten Anführungszeichen: <code>\'60\'</code>.</td></tr><tr><td>AND, OR und Klammern</td><td>AND wird vor OR ausgewertet, und Klammern gruppieren Bedingungen. NOT ist nicht verfügbar.</td></tr><tr><td>Schreibweise</td><td>Groß- und Kleinschreibung wird nicht unterschieden. Die englischen Wörter werden in jeder Sprache akzeptiert, sodass eine aus dieser Anleitung kopierte Abfrage auf einer Seite in jeder Sprache läuft.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Beispiele an Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Öffnen Sie das Beispiel Net3, um diese nachzuvollziehen. Der Druck ist in psi und die Geschwindigkeit in ft/s angegeben.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>Entnahmeknoten 60 und Rohr 60. Ein Entnahmeknoten und ein Rohr können dieselbe ID haben, sodass eine ID-Suche unter Alles mehr als ein Element liefern kann.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Entnahmeknoten 10, 40, 50, 20 und 153, der niedrigste Druck zuerst. Entnahmeknoten 10 liegt bei -0,6 psi, einem negativen Druck, der zu prüfen ist.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Rohre 60, 125, 329, 123 und 149, die höchste Geschwindigkeit zuerst. Rohr 60 führt 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Entnahmeknoten 10, 20, 40 und 50 sowie Rohre 60, 125 und 329: niedrige Drücke und hohe Geschwindigkeiten in einer Liste.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Entnahmeknoten 10, 20, 40 und 50, die niedrigen Drücke auf hoch gelegenem Gelände. Beide Bedingungen müssen auf dieselbe Elementart zutreffen: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> findet nichts, weil kein Element zugleich Entnahmeknoten und Rohr ist.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>Rohr 330, das einzige geschlossene Rohr in der Datei Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Nichts, so wie die Datei geliefert wird. Bei geschlossenem Rohr 247 (siehe Ersetzen und Rückgängig) die Entnahmeknoten 215, 217, 219 und 225: die Entnahmeknoten, die ein Bruch an Rohr 247 ohne Versorgung ließe. Dies für jedes Rohr zu wiederholen, ist eine Kritikalitätsanalyse.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Ergebnisse, die Auswahl und Tabellen';
$ec_lang['lpn_guide_find_results_def']='<p>Die gefundenen Elemente werden unter der Schaltfläche <strong>Suchen</strong> aufgelistet. Größer als und Höchste n listen den höchsten Wert zuerst auf, kleiner als und Niedrigste n den niedrigsten Wert zuerst, und andere Bedingungen listen nach dem gefundenen Wert, dann nach ID. Eine Abfrage mit AND oder OR listet zuerst Knoten, dann Verbindungen, jeweils nach ID. Ein einzelner Treffer wird sofort auf der Karte angezeigt. Wählen Sie eine Zeile aus, um die Karte auf dieses Element zu zentrieren. Ist nichts ausgewählt, wird das Element auch ausgewählt; ist etwas ausgewählt, wird das Element hervorgehoben, und die Auswahl bleibt unverändert. Mit Shift+Klick oder Ctrl+Klick auf eine Zeile wird sie zur Auswahl hinzugefügt oder daraus entfernt. <strong>Suchen</strong> wählt nicht von selbst alle Treffer aus.</p><p>Die Schaltfläche <strong>In aktueller Tabelle filtern</strong> wendet dieselbe Abfrage auf den Bereich <strong>Tabellen</strong> an. Jede Tabelle, auf die die Abfrage zutrifft, zeigt nur die passenden Zeilen, mit der Abfrage und der Zeilenzahl darüber. Um alle Treffer auf der Karte auszuwählen, wählen Sie diese Zeilen aus und wählen im Kontextmenü (Rechtsklick) <strong>Auf der Karte auswählen</strong>. Ein Tabellenfilter wird nicht mit dem Projekt gespeichert und endet, wenn die Seite neu geladen wird. Eine Zeile, die so bearbeitet wurde, dass sie nicht mehr passt, bleibt abgeblendet und mit einem Warnzeichen markiert in der Tabelle, bis die Schaltfläche <strong>In aktueller Tabelle filtern</strong> erneut gedrückt wird.</p>';
$ec_lang['lpn_guide_find_replace_term']='Ersetzen und Rückgängig';
$ec_lang['lpn_guide_find_replace_def']='<p>Der Teil <strong>Gefundenes ändern</strong> des Felds schreibt eine Eigenschaft in jedes Element, das die Abfrage gefunden hat. Wählen Sie die Eigenschaft in der Liste <strong>Zu ändernde Eigenschaft</strong>, geben Sie den neuen Wert im Feld <strong>Neuer Wert</strong> in der angezeigten Einheit ein, und klicken Sie auf die Schaltfläche <strong>Ersetzen</strong>. Das Feld nennt dann, wie viele Elemente sich ändern würden, ohne die, die den neuen Wert bereits haben. Klicken Sie auf die Schaltfläche <strong>Ändern</strong>, um die Änderung anzuwenden, oder <strong>Abbrechen</strong>. Ein einziges <strong>Rückgängig</strong> macht die gesamte Ersetzung rückgängig.</p><p>Beispiel an Net1: <code>Pipe.Diameter below 10</code> findet die Rohre 31, 122, 113 und 121. Wählen Sie <strong>Durchmesser</strong>, geben Sie 10 ein, und klicken Sie auf <strong>Ersetzen</strong>; das Feld zeigt „Änderung an 4 Elementen?“. Klicken Sie auf <strong>Ändern</strong>, um alle vier Rohre auf 10 in. zu setzen. Ein <strong>Rückgängig</strong> stellt 6 und 8 in. wieder her.</p><p>Beispiel an Net3: <code>Pipe.ID equal to \'247\'</code> findet Rohr 247. Wählen Sie in der Liste <strong>Zu ändernde Eigenschaft</strong> <strong>Geschlossen</strong>, wählen Sie in der Liste <strong>Neuer Wert</strong> erneut <strong>Geschlossen</strong>, und klicken Sie auf <strong>Ersetzen</strong> und dann auf <strong>Ändern</strong>, um das Rohr für das obige Konnektivitätsbeispiel zu schließen. <strong>Rückgängig</strong> öffnet es wieder.</p><p><strong>Ersetzen</strong> setzt eine einzige Elementart voraus, wählen Sie daher unter Alles zuerst in der Liste <strong>Wonach gesucht wird</strong> eine Elementart. In einem anderen Szenario als Basis wird eine Ersetzung in diesem Szenario gespeichert, so wie dieselbe Änderung in <strong>Eigenschaften</strong>. Wo Mapbox-Höhen verfügbar sind, kann die <strong>Höhe</strong> statt durch einen eingegebenen Wert aus dem Mapbox-DEM ersetzt werden.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Werte werden mit voller Genauigkeit verglichen und mit vier Dezimalstellen aufgelistet. Gleich trifft auf ein berechnetes Ergebnis selten zu; verwenden Sie größer als und kleiner als.</li><li>Druck, Druckhöhe, Durchfluss, Geschwindigkeit und die übrigen Ergebnisse sind die der letzten Berechnung. Bei ausgeschalteter Einstellung <strong>Automatisch neu berechnen</strong> beschreiben sie das Netz, wie es beim letzten <strong>Berechnen</strong> war.</li><li>Größer als und kleiner als verwenden bei Text die Wörterbuchreihenfolge, bei Zahlen die numerische Reihenfolge: an Net1 findet <code>Junction.ID above \'20\'</code> die Entnahmeknoten 21, 22, 23, 31 und 32.</li><li>Unter <strong>Alles</strong> werden nur ID, <strong>Beschreibung</strong>, <strong>Tag</strong> und <strong>Konnektivität</strong> angeboten. Wählen Sie in der Liste <strong>Wonach gesucht wird</strong> eine Elementart, um deren vollständige Eigenschaftenliste zu sehen.</li><li>Ein Textelement hat keine ID. <strong>Suchen</strong> Sie es anhand seiner Wörter, etwa <code>Text.Text contains \'pump\'</code>.</li><li>Die vier Bedingungen der <strong>Konnektivität</strong> für einen Knoten lauten ohne Verbindungen am Knoten, ohne offene Verbindungen am Knoten, ohne Verbindungsweg zu einer Quelle und ohne offenen Weg zu einer Quelle. Eine Quelle ist ein Reservoir oder ein Tank.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='Wozu ein Szenario dient';
$ec_lang['lpn_guide_scn_use_def']='<p>Szenarien speichern viele Entwürfe, Ansichten oder Situationen im selben Projekt, etwa mittlerer Tag, Maximaltag, Spitzenstunde, eine Abbildung für einen Bericht, eine außer Betrieb genommene Hauptleitung oder einen geplanten Ersatz. Das Netz wird einmal gezeichnet, im Szenario Basis. Jedes andere Szenario enthält nur seine Überschreibungen, also die Werte, die von dem Szenario abweichen, von dem es erbt, und liest alles Übrige aus diesem Szenario. Eine Änderung in Basis wirkt daher auf jedes Szenario, das diesen Wert nicht überschrieben hat.</p><p>Ein neues Projekt beginnt mit sechs vorbereiteten Szenarien: 1. Durchflusstest: Statisch, 2. Durchflusstest: Mittel, 3. Durchflusstest: Maximum, 4. Mittlerer Tag, 5. Maximaltag und 6. Spitzenstunde. Es sind gewöhnliche Szenarien, die umbenannt, bearbeitet und gelöscht werden können. Jedes beginnt mit einer Überschreibung, seinem Entnahmefaktor: 1 für die Durchflusstests und Mittlerer Tag, 2 für Maximaltag und 3 für Spitzenstunde. Die Faktoren sind Platzhalter, die durch Werte für das modellierte System ersetzt werden sollen. Ein aus einer Datei geöffnetes Projekt, auch jedes Beispiel, oder ein aus einer EPANET-Datei importiertes Projekt hat nur Basis.</p><p>Der Löschwasserbedarf wird mit der <strong>Löschwasserprüfung</strong> geprüft, die alle oder die ausgewählten Entnahmeknoten testet. Maximaltag ist das Szenario, das beim Ausführen normalerweise geöffnet ist.</p>';
$ec_lang['lpn_guide_scn_open_term']='Das geöffnete Szenario';
$ec_lang['lpn_guide_scn_open_def']='<p>Die Schaltfläche <strong>Szenario</strong> in der Statusleiste unter der Karte nennt das geöffnete Szenario und zählt seine Überschreibungen, etwa Szenario: Basis | <strong>Anzahl der Überschreibungen</strong>: 0. Klicken Sie darauf oder wählen Sie <strong>Wasser</strong>, <strong>Szenarien</strong>, um das Szenario zu wechseln oder eines hinzuzufügen, zu kopieren, umzubenennen oder zu löschen. Jedes Szenario in der Liste zeigt in Klammern seine Anzahl der Überschreibungen, und beim geöffneten steht ein Haken. Die Zeile <strong>Szenarioverwaltung</strong> öffnet den Stammbaum der Szenarien und Alternativen, bei angehaktem <strong>Basismodus</strong> nur die Liste der Szenarien.</p><p>Die Zeichnung, die Beschriftungen, <strong>Eigenschaften</strong>, <strong>Tabellen</strong> und die Ergebnisse gehören alle zum geöffneten Szenario, und die Seite berechnet nur das geöffnete Szenario. Der <strong>Szenarienvergleich</strong>, der in einem eigenen Eintrag beschrieben ist, berechnet die anderen an Kopien. Das geöffnete Szenario wird mit dem Projekt gespeichert.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Wo Überschreibungen angezeigt werden';
$ec_lang['lpn_guide_scn_marks_def']='<p>Auf der Karte ist ein Element, das im geöffneten Szenario eine Überschreibung hat, bernsteinfarben eingerahmt, und ein Element, das eine Überschreibung von einem Elternszenario oder einer Elternalternative erbt, mit einer gestrichelten grauen Linie. Bei Entnahme, Durchmesser, Rauheit, Einzelverlustbeiwert und Länge erscheint ein Ring nur, solange <strong>Einstellungen</strong>, <strong>Visualisierung</strong>, <strong>Knotenbeschriftungen</strong> oder <strong>Verbindungsbeschriftungen</strong> diesen Wert auf der Karte anzeigt; eine Überschreibung jeder anderen Eigenschaft hat immer ihren Ring. In <strong>Tabellen</strong> hat eine Zelle, die einen vom geöffneten Szenario festgelegten Wert enthält, links den ausgefüllten Punkt und den unten beschriebenen Pfeil, und beide funktionieren wie in <strong>Eigenschaften</strong>. Ihr Tipp zeigt die Alternative, die den Wert enthält, etwa Physical alt.: Larger main. <strong>Szenarien anzeigen</strong> im Zellenmenü einer Tabelle listet jedes Element einmal für jedes Szenario auf.</p><p>Jede Zeile in <strong>Eigenschaften</strong>, die ein Szenario überschreiben kann, hat links eine Markierung. Ein ausgefüllter Punkt bedeutet, dass das geöffnete Szenario den Wert überschreibt; ein Klick darauf löscht die Überschreibung. Ein Pfeil über dem ausgefüllten Punkt schiebt die Überschreibung nach oben: Nach einem Klick darauf und einer Rückfrage, die angibt, wohin der Wert geht, wird sie hier gelöscht und im Elternszenario eingetragen. Ein hohler Punkt bedeutet, dass der Wert geerbt ist; ein Klick darauf macht den angezeigten Wert zu einer Überschreibung. Ein Dreieck bedeutet, dass Kindszenarien den Wert überschreiben; ein Klick darauf löscht deren Überschreibungen nach einer Rückfrage. Unter einer überschriebenen Zeile steht, was Löschen wiederherstellt, etwa Löschen stellt 18 in wieder her, den Wert in Basis. Das Feld <strong>Einstellungen</strong> hat nur den ausgefüllten Punkt und das Dreieck, weil das Eintippen eines Werts dort die Überschreibung erzeugt.</p><p>Um die Ringe auszublenden, entfernen Sie unter <strong>Einstellungen</strong>, <strong>Seite</strong> das Häkchen bei <strong>Überschreibungsmarkierungen auf der Karte anzeigen</strong> oder wählen Sie <strong>Karte</strong>, <strong>Saubere Karte</strong>. Beides wird in diesem Browser gespeichert, nicht im Projekt. <strong>Tabellen</strong> markiert Überschreibungen in jedem Fall.</p>';
$ec_lang['lpn_guide_scn_make_term']='Überschreibungen erzeugen und löschen';
$ec_lang['lpn_guide_scn_make_def']='<p>Ist ein anderes Szenario als Basis geöffnet, wird eine Änderung an einem Wert, den Szenarien überschreiben können, als Überschreibung im geöffneten Szenario gespeichert, gleich wie sie vorgenommen wird: Eintippen in <strong>Eigenschaften</strong>, Bearbeiten einer Zelle in <strong>Tabellen</strong>, <strong>Ersetzen</strong> in <strong>Suchen und ersetzen</strong>, Ziehen eines Knotens oder Eingeben seiner Koordinaten, <strong>Typ ändern</strong> (der neue Typ ist die Überschreibung) oder <strong>Eigenschaften in Auswahl einfügen</strong>. Eine im Feld <strong>Einstellungen</strong> eingegebene Einstellung wird als Überschreibung gespeichert, wenn Szenarien diese Einstellung überschreiben können. Basis wird nicht geändert. In Basis ändern dieselben Änderungen das Netz selbst und wirken auf jedes Szenario, das den Wert nicht überschrieben hat.</p><p><strong>Löschen</strong> verhält sich anders. In einem Szenario entfernt <strong>Löschen</strong> kein Element, das in Basis existiert. Es macht das Element im geöffneten Szenario inaktiv und, wenn das Element ein Knoten ist, auch seine Rohre; eine Meldung weist darauf hin. Das Element bleibt in der Zeichnung und in den anderen Szenarien. Ein Element, das gezeichnet wird, während ein Szenario geöffnet ist, ist in Basis inaktiv und in diesem Szenario aktiv, und <strong>Löschen</strong> in diesem Szenario entfernt es. Das Löschen eines Elements in Basis löscht auch seine Überschreibungen in jedem Szenario, nach einer Frage, die sie zählt. Eine Figur folgt derselben Regel wie ein Element. Kunden gehören zu keinem Szenario und werden endgültig gelöscht.</p><p>Die Zeile <strong>Überschreibungsverwaltung</strong> der Liste <strong>Szenarien</strong> öffnet eine Liste aller Überschreibungen des geöffneten Szenarios nach Kategorie, jeweils neben dem geerbten Wert, den sie ersetzt. Ein Zeitreihendiagramm auf der Karte, das das Szenario geöffnet, verschoben oder geändert hat, ist eine eigene Zeile. Haken Sie Zeilen an und klicken Sie auf <strong>Ausgewählte Überschreibungen löschen</strong>, klicken Sie in einer Zeile auf <strong>Überschreibung löschen</strong> oder klicken Sie auf <strong>Alle Überschreibungen löschen</strong>. Jeder Wert kehrt dann zum geerbten Wert zurück, und <strong>Rückgängig</strong> macht es rückgängig. Wählen Sie eine ID in der Liste, um zum Element auf der Karte zu gehen. Der Punkt in <strong>Eigenschaften</strong> und die Zeile <strong>Überschreibung löschen</strong> im Zellenmenü von <strong>Tabellen</strong> löschen jeweils eine Überschreibung.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Was ein Szenario überschreiben kann und was nicht';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Eigenschaften</strong></td><td>Jede Eigenschaft eines Knotens oder einer Verbindung außer den unten genannten, einschließlich ihrer Position, ob sie aktiv ist, und ihres Typs (<strong>Typ ändern</strong>). Ein Text kann seinen Wortlaut, seine Position, Größe, Ausrichtung, Fettdruck, seinen Winkel und seine Sichtbarkeit überschreiben. Eine Figur kann ihre Sichtbarkeit überschreiben. Eine benutzerdefinierte Eigenschaft kann immer überschrieben werden. Die Eigenschaften sind in den Kategorien <strong>Physikalisch</strong>, <strong>Entnahme</strong>, <strong>Aktive Topologie</strong>, <strong>Anfangseinstellungen</strong>, <strong>Inhaltsstoff</strong>, <strong>Löschwassermenge</strong>, <strong>Energiekosten</strong>, <strong>Eigene Eigenschaften</strong>, Text, <strong>Darstellung</strong> und <strong>Berechnung</strong> zusammengefasst.</td></tr><tr><td><strong>Einstellungen</strong></td><td>Die mit dem Projekt gespeicherten Einstellungen außer den unten genannten: die Berechnungsoptionen (zum Beispiel Entnahmefaktor, Gesamtlaufzeit, hydraulischer Zeitschritt und Reibungsverfahren), das Standardmuster für die Entnahme, die Werte für neue Elemente und die Darstellungseinstellungen (Größen, Farben, Beschriftungen, Konturen, die Kartenansicht und die Zeitreihendiagramme auf der Karte).</td></tr><tr><td><strong>In jedem Szenario gleich</strong></td><td>ID, <strong>Beschreibung</strong> und <strong>Tag</strong> eines Elements; die Endknoten und Knickpunkte einer Verbindung; Kunden und die Punkte einer Figur; die Einheiten und das Koordinatensystem; und der Inhalt der <strong>Bibliotheken</strong> (Muster, Kennlinien, Rohrtypen, Formstücklisten sowie die Steuerungen und Regeln in jedem Steuerungssatz). Eine Änderung daran ändert jedes Szenario. Ein Szenario kann ein Element auf eine andere Kennlinie, einen anderen Rohrtyp, eine andere Formstückliste oder ein anderes Muster verweisen lassen und einen anderen Steuerungssatz wählen, aber nicht ändern, was darin steht.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Beispiel an Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Öffnen Sie das Beispiel Net1. Der Vergleich unten führt auch die eigenen <strong>Szenarien</strong> des Beispiels auf, Max day, Peak hour und deren Kindszenarien mit Rohrbruch, die hier nicht verwendet werden. Wählen Sie <strong>Wasser</strong>, <strong>Szenarien</strong>, <strong>Neues Szenario…</strong>, geben Sie Larger main ein und klicken Sie auf <strong>OK</strong>. Wählen Sie Rohr 10 auf der Karte und geben Sie in <strong>Eigenschaften</strong> 24 als <strong>Durchmesser</strong> ein; Basis hat 18 in., unter dem Feld angezeigt als Basisszenario: 18. Wählen Sie Basis in der Szenarienliste, wählen Sie erneut <strong>Neues Szenario…</strong>, geben Sie Max day 1.8 ein und geben Sie unter <strong>Einstellungen</strong>, <strong>Berechnung</strong>, <strong>Hydraulik</strong> 1,8 als <strong>Entnahmefaktor</strong> ein. Wählen Sie dann <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Szenarienvergleich</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Niedrigster Druck</strong></td><td colspan="3"><strong>Höchste Geschwindigkeit</strong></td></tr><tr><td><strong>Szenario</strong></td><td><strong>Anzahl der Überschreibungen</strong></td><td><strong>Entnahmefaktor</strong></td><td><strong>Entnahmeknoten</strong></td><td><strong>Druck (psi)</strong></td><td><strong>Zeit (hr)</strong></td><td><strong>Verbindung</strong></td><td><strong>Geschwindigkeit (ft/sec)</strong></td><td><strong>Zeit (hr)</strong></td></tr><tr><td>Basis</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2,76</td><td>16:00</td></tr><tr><td>Larger main</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2,87</td><td>16:00</td></tr><tr><td>Max day 1.8</td><td>1</td><td>1,8</td><td>N32</td><td>15,78</td><td>9:00</td><td>L10</td><td>3,49</td><td>9:00</td></tr></tbody></table><p>Die Gesamtlaufzeit beträgt in allen 24:00, daher ist jeder niedrigste Druck und jede höchste Geschwindigkeit der Extremwert über den Tag, zu der angezeigten Zeit. Die größere Hauptleitung hebt den niedrigsten Druck um etwa 1 psi. Ein Faktor von 1,8 senkt ihn auf 15,78 psi um 9:00, und die höchste Geschwindigkeit wandert zu Rohr 10. Jedes hier angelegte Szenario enthält eine Überschreibung, und Basis behält seine Werte.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Zu beachten';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Eine Überschreibung, die dem geerbten Wert entspricht, ist trotzdem eine Überschreibung. Sie wird gezählt, und die <strong>Überschreibungsverwaltung</strong> markiert sie mit (gleich).</li><li>Der <strong>Basismodus</strong> ist eine Einstellung für diesen Browser, nicht für das Projekt. Er ist für ein Projekt deaktiviert, dessen Szenarien und Alternativen er nicht darstellen kann. Alternativen und die <strong>Szenarioverwaltung</strong> sind unter Wie Szenarien und Alternativen funktionieren und Wie Szenarien verwaltet werden am Anfang dieses Eintrags beschrieben.</li><li><strong>Rückgängig</strong> behält 20 Schritte. Jeder Schritt stellt zusammen mit der Zeichnung die Szenarien und das geöffnete Szenario wieder her, sodass das Hinzufügen, Umbenennen und Löschen eines Szenarios rückgängig gemacht werden kann.</li><li>Der Export einer EPANET-Datei schreibt nur das geöffnete Szenario, mit den Werten und Knotenpositionen, die dieses Szenario liest. Die Szenarien selbst werden nur in der Projektdatei festgehalten.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Was die Tabelle enthält';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Szenario</td><td>Der Name des Szenarios. Das geöffnete Szenario ist mit (derzeit geöffnet) markiert.</td></tr><tr><td><strong>Anzahl der Überschreibungen</strong></td><td>Die Überschreibungen des Szenarios selbst, gezählt wie in der Liste <strong>Szenarien</strong>. Eine Berechnungsoption wie der Entnahmefaktor zählt als eine, und eine Überschreibung, die dem geerbten Wert entspricht, zählt mit.</td></tr><tr><td><strong>Entnahmefaktor</strong>, <strong>Gesamtlaufzeit</strong>, <strong>Hydraulischer Zeitschritt</strong></td><td>Die Werte, mit denen das Szenario berechnet wurde, seine eigenen oder die des Projekts. Ein stationäres Szenario zeigt beim Zeitschritt einen Strich.</td></tr><tr><td><strong>Niedrigster Druck</strong>: <strong>Entnahmeknoten</strong>, <strong>Druck</strong>, <strong>Zeit (hr)</strong></td><td>Der niedrigste Druck an einem Entnahmeknoten in drei Spalten: die ID des Entnahmeknotens, der Druck und die Zeit, zu der er auftritt. Reservoire und Tanks sind ausgenommen, weil jedes eine feste Druckhöhe hat.</td></tr><tr><td><strong>Höchste Geschwindigkeit</strong>: Verbindung, <strong>Geschwindigkeit</strong>, <strong>Zeit (hr)</strong></td><td>Die höchste Geschwindigkeit in einem Rohr oder Ventil in drei Spalten: die ID der Verbindung, die Geschwindigkeit und die Zeit, zu der sie auftritt. Pumpen sind ausgenommen.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Stationäre Szenarien und Szenarien mit erweitertem Zeitraum';
$ec_lang['lpn_guide_cmp_run_def']='<p>Ein Szenario mit einer <strong>Gesamtlaufzeit</strong> größer als 0 wird über den gesamten Zeitraum mit dem EPANET-Löser berechnet. Sein niedrigster Druck und seine höchste Geschwindigkeit sind die Extremwerte über alle Zeitschritte, jeweils mit ihrer Zeit angezeigt. Ein Szenario mit einer <strong>Gesamtlaufzeit</strong> von 0 wird für einen Zeitpunkt gelöst. Die Gesamtlaufzeit gehört zu den Optionen, die ein Szenario überschreiben kann, daher kann eine Tabelle beide Arten enthalten.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Ein Szenario, das nicht gelöst werden kann, zeigt anstelle seiner beiden Ergebnisse den Grund, zum Beispiel dass ein Entnahmeknoten keinen Weg zu einer Quelle hat, nachdem ein Rohr inaktiv gemacht wurde. Die anderen Szenarien werden trotzdem berechnet. Ein Szenario, das nicht konvergiert ist, zeigt seine letzten Ergebnisse und eine Meldung.</li><li>Der Block über der Tabelle, <strong>In jedem Szenario gleich</strong>, nennt Reibungsverfahren, Einheiten, Genauigkeit und maximale Iterationen. Eine Einstellung, die sich zwischen den Szenarien unterscheidet, bleibt im Block weg.</li><li>Es gibt keinen Grenzwert für bestanden oder nicht bestanden. Lesen Sie die Zahlen gegen die Bemessungskriterien des modellierten Systems.</li><li>Das Beispiel im Eintrag <strong>Szenarioverwaltung</strong> vergleicht Szenarien an Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Was jeder Abschnitt enthält';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Muster</strong></td><td>Eine Liste von Multiplikatoren, die sich so lange wiederholt, wie ein Lauf dauert, ein Multiplikator für jeden Zeitschritt des Musters. Ein neues Muster besteht aus 24 Multiplikatoren mit dem Wert 1. Das Einfügen einer Tabellenspalte füllt das Feld <strong>Multiplikatoren</strong>. Das Standardmuster für die Entnahme ist mit (Standard) markiert und wird unter <strong>Einstellungen</strong>, <strong>Berechnung</strong>, <strong>Hydraulik</strong> gewählt.</td></tr><tr><td><strong>Kennlinien</strong></td><td>Vier Arten, gewählt als <strong>Kennlinientyp</strong>: <strong>Pumpendruckhöhe</strong>, <strong>Pumpenwirkungsgrad</strong>, <strong>Tankvolumen</strong> und <strong>Ventil-Druckverlust</strong>. Die Punkte werden in einem Raster eingegeben, das eine eingefügte Tabellenspalte oder aus einer EPANET-Datei kopierte Zeilen annimmt. Eine Pumpenkennlinie mit einem Punkt oder mit drei Punkten, die bei Durchfluss null beginnen, wird angepasst, und die Zeile <strong>Gleichung</strong> zeigt die Anpassung; ein einzelner Punkt wird als Bemessungspunkt gelesen, mit einer Förderhöhe bei geschlossenem Schieber vom 1,33334-Fachen seiner Förderhöhe und einem maximalen Durchfluss vom 2-Fachen seines Durchflusses, so wie EPANET ihn liest. Jede andere Pumpenkennlinie und jede der anderen Arten verbindet ihre Punkte mit geraden Linien. Eine Pumpe oder ein Ventil nennt seine Kennlinie in <strong>Eigenschaften</strong>, wo die letzte Option der Kennlinienliste, <strong>Kennlinien bearbeiten…</strong>, diesen Abschnitt öffnet.</td></tr><tr><td><strong>Rohrtypen</strong></td><td>Eine Festlegung von Durchmesser, Rauheit und Reaktionskoeffizienten, auf die sich mehrere Rohre beziehen. Eine Eigenschaft kann in der Festlegung leer bleiben und dann für jedes Rohr eingegeben werden. In <strong>Eigenschaften</strong> sind die Werte, die ein Rohrtyp festlegt, deaktiviert, und <strong>Vom Rohrtyp lösen</strong> kopiert sie in das Rohr, das den Typ dann nicht mehr verwendet.</td></tr><tr><td><strong>Formstücke</strong></td><td>Listen von Formstücken mit einer Anzahl für jedes, die zu einem Einzelverlustbeiwert k für ein Rohr oder einen Rohrtyp addiert werden. Angeboten werden die dreizehn aus Tabelle 3.3 des EPANET-2.2-Benutzerhandbuchs und <strong>Anderes Formstück</strong>. Beim Wählen eines Formstücks wird sein Beiwert in die Zeile kopiert, wo er geändert werden kann.</td></tr><tr><td><strong>Steuerungen</strong></td><td>Je eine Anweisung in EPANET-Syntax, etwa <code>LINK id OPEN IF NODE id BELOW value</code>. Unter jeder steht im Feld, ob sie verstanden wurde.</td></tr><tr><td><strong>Regeln</strong></td><td>Je mehrere Zeilen in EPANET-Syntax: RULE, IF, AND, OR, THEN, ELSE und PRIORITY. Unter jeder steht im Feld, ob sie gelesen wurde.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Umbenennen, Löschen und was auf einen Eintrag verweist';
$ec_lang['lpn_guide_lib_refs_def']='<p>Eine ID wird in ihrem Abschnitt geändert. Eine leere ID oder eine ID, die im selben Abschnitt schon verwendet wird, wird nicht angenommen. Das Umbenennen eines Eintrags überträgt jeden Verweis darauf, in Basis und in jedem Szenario. Bei einem Muster sind die Verweise das Entnahmemuster eines Entnahmeknotens und das Muster jeder seiner Entnahmekategorien, das Entnahmemuster eines Kunden, das Druckhöhenmuster eines Reservoirs, das Drehzahlmuster einer Pumpe und das Standardmuster für die Entnahme.</p><p>Ein Muster, das verwendet wird, kann gelöscht werden, und jeder Verweis darauf wird entfernt. War es das Standardmuster für die Entnahme, nennt ein Hinweis, was Entnahmeknoten ohne Muster nun verwenden. Eine Kennlinie, ein Rohrtyp oder eine Formstückliste, die verwendet wird, wird nicht gelöscht. Die Meldung nennt die Elemente, die sie verwenden, und jedem muss zuerst eine andere Kennlinie zugewiesen oder es muss vom Typ oder von der Liste gelöst werden.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Bibliotheken und Szenarien';
$ec_lang['lpn_guide_lib_scn_def']='<p>Die <strong>Bibliotheken</strong> sind in jedem Szenario gleich. Ein Szenario kann ein Element auf eine andere Kennlinie, einen anderen Rohrtyp, eine andere Formstückliste oder ein anderes Muster verweisen lassen, was eine Überschreibung dieses Elements ist, aber der Inhalt eines Eintrags wird nicht überschrieben. Eine Änderung an einem Muster, einer Kennlinie, einem Rohrtyp oder einer Formstückliste ändert sie für jedes Szenario, gleich welches Szenario geöffnet ist. Dasselbe gilt für einen Steuerungssatz: Ein Szenario wählt, welchen Steuerungssatz es verwendet, aber eine Änderung an den Steuerungen und Regeln in einem Satz ändert diesen Satz für jedes Szenario, das ihn ausführt. Das Standardmuster für die Entnahme ist eine Einstellung und kein Eintrag, und ein Szenario kann ein eigenes haben.</p><p>Eine Steuerung oder Regel, die auf ein Element verweist, das im geöffneten Szenario inaktiv ist, wird im Lauf dieses Szenarios ignoriert, und das Feld <strong>Bibliotheken</strong> listet sie auf. Eine, die auf ein Element verweist, das das Projekt nicht hat, wird ebenfalls ignoriert, mit einer Warnung.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Steuerungen und Regeln in einem Lauf';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Eine Steuerung ist eine einzelne Anweisung, zum Beispiel LINK 10 OPEN AT TIME 1. Eine Regel ist ein Block aus Zeilen, der mit RULE beginnt. Schlüsselwörter werden unabhängig von der Sprache der Seite auf Englisch eingegeben, und Zahlen stehen in den Einheiten des Projekts. <strong>Steuerung hinzufügen</strong> fügt eine aus diesem Netz gebildete Anweisung ein, die dann zur gewünschten bearbeitet wird.</p><p>Steuerungen und Regeln ändern ein Ergebnis nur in einer Simulation mit erweitertem Zeitraum, also wenn die <strong>Gesamtlaufzeit</strong> größer als 0 ist. Eine stationäre Lösung wird von keiner der beiden geändert. Beide werden mit dem Projekt gespeichert und in eine EPANET-Datei geschrieben.</p>';
$ec_lang['lpn_guide_lib_import_term']='Bibliotheken aus einem anderen Projekt importieren';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Datei</strong>, <strong>Importieren…</strong>, <strong>Bibliotheken…</strong> öffnet eine andere Projektdatei und kopiert ganze Bibliotheken daraus in dieses Projekt. Ein Eintrag, dessen Name hier schon verwendet wird, wird übersprungen und aufgelistet, sodass nichts, was schon hier ist, geändert wird. Eine Warnung erscheint, wenn die Datei und das Projekt eine Größe in verschiedenen Einheiten angeben; die Einträge werden dann wie geschrieben importiert. <strong>Rohrtypen</strong>, die auf eine Formstückliste verweisen, die dieses Projekt nicht hat, werden aufgelistet; importieren Sie die Formstückbibliothek aus derselben Datei, um das zu beheben.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Öffnen Sie das Beispiel Net1 und wählen Sie <strong>Wasser</strong>, <strong>Bibliotheken</strong>. <strong>Muster</strong> enthält das Muster 1, Demand Pattern, mit 12 Multiplikatoren im Abstand von 2:00, die 24:00 abdecken, markiert mit (Standard). <strong>Kennlinien</strong> enthält die Kennlinie 1, Pump Curve for Pump 9, eine Kennlinie vom Typ <strong>Pumpendruckhöhe</strong> mit einem Punkt, 1500 gpm bei 250 ft. <strong>Steuerungen</strong> enthält zwei Anweisungen: Die erste öffnet Verbindung 9, wenn Knoten 2 unter 110 fällt, und die zweite schließt sie, wenn Knoten 2 über 140 steigt. <strong>Regeln</strong> enthält zwei Regeln, die die Uhrzeit und den Füllstand von Tank 2 prüfen.</p><p>Wählen Sie <strong>Wasser</strong>, <strong>Berechnen</strong> und dann <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Statusänderungen</strong>. Pumpe L9 ist um 10:00 jetzt geschlossen, um 15:00 jetzt offen und um 21:00 jetzt geschlossen, und Tank N2 leert sich um 22:00. Ändern Sie in <strong>Steuerungen</strong> 140 in der zweiten Steuerung auf 135 und wählen Sie erneut <strong>Wasser</strong>, <strong>Berechnen</strong>. Das letzte Schließen rückt auf 20:00, und Tank N2 leert sich um 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Ein Muster wiederholt sich, so lange ein Lauf dauert, sodass es nicht den ganzen Lauf abdecken muss.</li><li>Eine EPANET-Datei hat keinen Platz für einen Rohrtyp oder eine Formstückliste. Die Datei enthält die Zahlen, die jedes Rohr liest, und der Export nennt die Rohre, die vereinfacht wurden.</li><li>Position und Größe des Felds <strong>Bibliotheken</strong> werden in diesem Browser gespeichert. Die Einträge werden mit dem Projekt gespeichert.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Eigenschaften öffnen';
$ec_lang['lpn_guide_prop_open_def']='<p>Klicken Sie im Modus <strong>Auswählen</strong> auf einen Knoten, eine Verbindung, einen Text oder einen Kunden, um <strong>Eigenschaften</strong> daneben oder dort zu öffnen, wohin das Feld zuletzt verschoben wurde. Klicken Sie mit gedrückter Umschalttaste auf ein weiteres Element, um es zur Auswahl hinzuzufügen. Sind mehrere Elemente ausgewählt, listet das Feld auf, was sich bei allen auf einmal einstellen lässt (siehe Mehrere Elemente ausgewählt unten). Eine Figur hat kein Feld <strong>Eigenschaften</strong>, weil ihre Punkte auf der Karte bearbeitet werden.</p><p>Das Kontextmenü eines Knotens oder einer Verbindung enthält <strong>Eigenschaften kopieren</strong>, <strong>Eigenschaften in Auswahl einfügen</strong> und <strong>Zeitreihendiagramm</strong>. Auf einem Touchscreen halten Sie das Element gedrückt, um dasselbe Menü zu öffnen. Das <strong>Zeitreihendiagramm</strong> braucht die Ergebnisse einer Simulation mit erweitertem Zeitraum.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Einen Wert bearbeiten';
$ec_lang['lpn_guide_prop_edit_def']='<p>Ein Wert wird wirksam, wenn das Feld bestätigt wird, durch Verlassen oder Drücken der Eingabetaste. Er wird in der Einheit gelesen, die in seiner Beschriftung steht, ohne Umrechnung, und die Beschriftung auf der Karte, <strong>Tabellen</strong> und die Ergebnisse ziehen nach. Berechnete Werte stehen in schreibgeschützten Zeilen ohne Eingabefeld. Bei einer Verbindung folgen sie ihren Eingaben, und bei einem Knoten stehen sie dazwischen. Sie sind die Ergebnisse der letzten Berechnung, zu der angezeigten Zeit, und bei nicht angehaktem <strong>Automatisch neu berechnen</strong> sind es die der letzten Berechnung per <strong>Berechnen</strong>.</p><p>Ein Rohr, das einen Rohrtyp verwendet, zeigt die Werte, die der Typ festlegt, als deaktiviert. Klicken Sie auf <strong>Vom Rohrtyp lösen</strong>, um diese Werte ins Rohr zu kopieren und dort zu bearbeiten.</p>';
$ec_lang['lpn_guide_prop_id_term']='Die ID';
$ec_lang['lpn_guide_prop_id_def']='<p>Die ID wird in der Titelleiste bearbeitet. Sie darf kein Leerzeichen und kein Anführungszeichen enthalten, und die ID eines Knotens darf nicht die eines anderen Knotens sein, die einer Verbindung nicht die einer anderen Verbindung. Ein Knoten und eine Verbindung können dieselbe ID haben. Eine abgelehnte ID lässt die alte bestehen und zeigt eine Meldung. Beim Umbenennen eines Elements werden seine Szenario-Überschreibungen mitgenommen.</p>';
$ec_lang['lpn_guide_prop_scn_term']='In einem Szenario';
$ec_lang['lpn_guide_prop_scn_def']='<p>In einem anderen Szenario als Basis wird eine Änderung an einem Wert, den Szenarien überschreiben können, als Überschreibung des geöffneten Szenarios gespeichert, und die Zeile ist links markiert. Der Eintrag <strong>Szenarioverwaltung</strong> beschreibt die Markierungen und listet auf, was in jedem Szenario gleich ist: ID, <strong>Beschreibung</strong> und <strong>Tag</strong> gehören dazu. Ein Kunde hat keine Szenariowerte. Beim Wechseln des Szenarios bleibt <strong>Eigenschaften</strong> am selben Element geöffnet und zeigt die Werte des Szenarios, das nun geöffnet ist.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Mehrere Elemente ausgewählt';
$ec_lang['lpn_guide_prop_multi_def']='<p>Der Titel lautet zum Beispiel 2 ausgewählt. Das Feld hat für jeden Elementtyp in der Auswahl einen Abschnitt, überschrieben mit dem Namen des Typs und der Anzahl der Elemente dieses Typs, etwa Rohre (2), und jeder Abschnitt lässt sich einklappen. Ein Abschnitt listet die Eigenschaften auf, die <strong>Tabellen</strong> als Spalten hat und die bei jedem Element darin eingestellt werden können. Ergebnisse und Werte, die ein Rohrtyp festlegt, werden nicht aufgelistet. Eine Zeile zeigt den Wert, den die Elemente gemeinsam haben, oder Unterschiedlich, wo sie abweichen.</p><p>Das Eintippen eines Werts in eine Zeile setzt ihn bei jedem Element dieses Typs in der Auswahl. Eine Zeile, die nicht berührt wird, schreibt nichts. Ein Hinweis nennt die Anzahl, etwa Durchmesser (in) auf 2 gesetzt., und ein <strong>Rückgängig</strong> macht die ganze Zeile rückgängig. In einem anderen Szenario als Basis werden die Werte als Überschreibungen gespeichert.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Öffnen Sie das Beispiel Net1 und klicken Sie auf Rohr 10. <strong>Eigenschaften</strong> listet Eingaben und dann Ergebnisse zur angezeigten Zeit auf: <strong>Durchfluss</strong> 1866,2 gpm, <strong>Geschwindigkeit</strong> 2,4 ft/sec und <strong>Druckverlust</strong> 19,12 ft H2O.</p><p>Klicken Sie auf Rohr 113 und mit gedrückter Umschalttaste auf Rohr 31. Der Titel lautet 2 ausgewählt, der eine Abschnitt ist Rohre (2), und <strong>Durchmesser</strong> zeigt Unterschiedlich, weil Rohr 31 6 in. hat und Rohr 113 8 in. Geben Sie für <strong>Durchmesser</strong> 10 ein. Der Hinweis lautet <strong>Durchmesser</strong> (in) auf 2 gesetzt., beide Rohre haben 10 in., und ein <strong>Rückgängig</strong> stellt sie auf 6 und 8 in. zurück.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Abschnitte und wo Einstellungen gespeichert werden';
$ec_lang['lpn_guide_set_where_def']='<p>Die Liste links im Feld springt zu einem Abschnitt oder einer Zwischenüberschrift. Die Abschnitte sind <strong>Visualisierung</strong> (<strong>Knotenbeschriftungen</strong>, <strong>Knotenfarben</strong>, <strong>Verbindungsbeschriftungen</strong>, <strong>Verbindungsfarben</strong>, <strong>Kunde</strong> und <strong>Alle</strong>), <strong>Karte</strong>, <strong>Seite</strong>, <strong>Elemente</strong> (<strong>ID-Präfixe</strong>, <strong>Startwerte</strong> und <strong>Eigene Eigenschaften</strong>), <strong>Berechnung</strong> (<strong>Löser</strong>, <strong>Einheiten</strong>, <strong>Zeit</strong>, <strong>Hydraulik</strong>, <strong>Energie</strong> und <strong>Wasserqualität</strong>) und <strong>Mitwirkende</strong>. Jede Zwischenüberschrift gibt an, ob ihre Einstellungen <strong>Mit dem Projekt gespeichert</strong> oder <strong>In diesem Browser gespeichert</strong> werden. Alles wird mit dem Projekt gespeichert, außer den Einstellungen unter <strong>Seite</strong> und einer Zeile in <strong>Löser</strong>, <strong>Das Fortschrittsfeld des Laufs anzeigen</strong>, die auf der Zeile selbst mit <strong>In diesem Browser gespeichert</strong> markiert ist.</p><p>Die Registerkarte <strong>Einstellungen</strong> in <strong>Tabellen</strong> listet dieselben Einstellungen als Zeilen mit ihrer <strong>Kategorie</strong> und ihrem <strong>Wert</strong> auf, sodass eine Einstellung auch dort gefunden und geprüft werden kann.</p>';
$ec_lang['lpn_guide_set_search_term']='Suchen';
$ec_lang['lpn_guide_set_search_def']='<p>Geben Sie unter <strong>Einstellungen durchsuchen</strong> ein oder mehrere Wörter ein, um nur die Einstellungen aufzulisten, die alle diese Wörter im Namen oder im Tipp enthalten. Ein Wort, das zu einer Überschrift passt, zeigt jede Einstellung unter dieser Überschrift. Zum Beispiel listet opacity die <strong>Symboldeckkraft (0 bis 1)</strong> und die <strong>Deckkraft des Hintergrundbilds (0 bis 1)</strong>; opacity symbol listet nur die erste; und sprinklers listet <strong>Sprühkoeffizient-Exponent</strong>, dessen Tipp sprinklers erwähnt und dessen Name nicht. Die Suche ändert keine Einstellung.</p>';
$ec_lang['lpn_guide_set_scn_term']='Einstellungen in einem Szenario';
$ec_lang['lpn_guide_set_scn_def']='<p>In einem anderen Szenario als Basis wird ein eingegebener Wert für eine Einstellung, die Szenarien überschreiben können, als Überschreibung gespeichert, und die Zeile ist mit einem ausgefüllten Punkt markiert. Ein Dreieck markiert eine Einstellung, die Szenarien unterhalb des geöffneten überschreiben. Der Eintrag <strong>Szenarioverwaltung</strong> listet auf, welche Einstellungen überschrieben werden können. Die Einheiten sind in jedem Szenario gleich. Standardwerte wiederherstellen ist außerhalb von Basis abgeblendet, und Diese Werte für neue Elemente auf jedes bestehende Element anwenden wird dort abgelehnt, weil es die Zeichnung selbst ändert.</p>';
$ec_lang['lpn_guide_set_units_term']='Eine Einheit ändern';
$ec_lang['lpn_guide_set_units_def']='<p>Jede Größe hat unter <strong>Einheiten</strong> ihre eigene Einheit. Wenn Werte im Projekt in dieser Einheit eingegeben sind, fragt das Ändern zuerst nach. <strong>Umrechnen</strong> schreibt die Zahlen durch Umrechnung um, gerundet auf die von Ihnen angegebenen <strong>Dezimalstellen</strong> (leer bedeutet keine Rundung), sodass das Netz physikalisch dasselbe bleibt; ein <strong>Rückgängig</strong> stellt die Zahlen und die Einheit wieder her. <strong>Beibehalten</strong> behält jede Zahl, wie sie eingegeben wurde, und liest sie in der neuen Einheit. <strong>Abbrechen</strong> lässt alles, wie es war.</p><p>Beispiel an Net1: Wählen Sie unter <strong>Einheiten</strong> für <strong>Durchmesser</strong> mm. Bei leerem Feld schreibt <strong>Umrechnen</strong> 13 Werte um, und Rohr 10 liest 457,2 mm. <strong>Beibehalten</strong> lässt die 13 Werte unverändert, und Rohr 10 liest 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Neue Elemente und das Anwenden von Werten auf bestehende';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>ID-Präfixe</strong> und <strong>Startwerte</strong> gelten für Elemente, die ab jetzt gezeichnet werden. Sie ändern keine bereits gezeichneten Elemente. <strong>Auf alle anwenden</strong> neben einem <strong>ID-Präfix</strong> gibt jedem bestehenden Element dieser Art eine ID, die mit dem Präfix beginnt; jedes behält seine Nummer, und eine ID, die nicht auf eine Zahl endet, bleibt unverändert. Diese Werte für neue Elemente auf jedes bestehende Element anwenden ersetzt diese Eigenschaften bei jedem bestehenden Element, nach einer Rückfrage, aber nur für die Eigenschaften, deren Beschriftungen auf der Karte angezeigt werden. <strong>Rückgängig</strong> macht es rückgängig.</p>';
$ec_lang['lpn_guide_set_reset_term']='Standardwerte wiederherstellen und Neu beginnen';
$ec_lang['lpn_guide_set_reset_def']='<p>Standardwerte wiederherstellen fragt zuerst nach und setzt dann <strong>ID-Präfixe</strong>, Werte für neue Elemente, Einstellungen des Lösers, Kartendarstellung, Legendenposition und sichtbare Beschriftungen des geöffneten Projekts auf ihre ursprünglichen Werte zurück. Das Netz wird nicht geändert, andere Projekte sind nicht betroffen, und ein <strong>Rückgängig</strong> stellt die Einstellungen wieder her.</p><p><strong>Neu beginnen</strong> fragt zuerst nach und löscht dann jedes Projekt, jedes Hintergrundbild, alle Einstellungen und die in diesem Browser gespeicherten Einheitenwahlen und lädt die Seite so neu, wie ein neuer Besucher sie sähe. Es lässt sich nicht rückgängig machen.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Eine Zeile lesen';
$ec_lang['lpn_guide_tb_row_def']='<p>Jede Zeile ist eine Schaltfläche der Werkzeugleiste, in der Reihenfolge der Leiste, mit einer Trennlinie zwischen den Gruppen. Eine Zeile zeigt Symbol, Namen und Tipp der Schaltfläche, dann ihre Tasten. Wo eine Menüzeile dasselbe tut, zeigt die Zeile hinter den Worten Auch in zusätzlich den Menüpfad. Ein Klick auf eine Zeile zeigt auf die Schaltfläche in der Werkzeugleiste. Er führt die Schaltfläche nie aus. Ist die Schaltfläche nicht auf dem Bildschirm, öffnet die Zeile die Menüzeile, die dasselbe tut.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Abgeblendete Namen';
$ec_lang['lpn_guide_tb_dim_def']='<p>Ein abgeblendeter Name gehört zu einer Schaltfläche, die gerade nicht auf dem Bildschirm ist. Eine Schaltfläche, die auf dem Bildschirm ist, ist nicht abgeblendet, ob sie in diesem Moment wirken kann oder nicht. <strong>Berechnen</strong> ist abgeblendet, solange <strong>Automatisch neu berechnen</strong> angehakt ist, weil die Schaltfläche nur erscheint, wenn diese Einstellung nicht angehakt ist.</p><p>Auf einem Telefon im Hochformat bleiben nur die fünf Bedienelemente für den Lauf in der Werkzeugleiste. Jeder andere Name ist abgeblendet, und ein Klick darauf öffnet die Menüzeile, die dasselbe tut. Die Schaltfläche <strong>Unteres Panel</strong> hat keine Menüzeile, daher kann ihre Zeile nur sagen, dass das Bedienelement nicht auf dem Bildschirm ist.</p>';
$ec_lang['lpn_guide_tb_two_term']='Schaltflächen mit einem Dreieck in der Ecke';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Alles anzeigen</strong> und <strong>Fenster auswählen</strong> haben unten rechts in der Ecke ein kleines Dreieck. Wird die Schaltfläche ein zweites Mal gedrückt, ohne dass dazwischen etwas gedrückt wurde, ändert sie sich: <strong>Alles anzeigen</strong> wird zu <strong>Fenster zoomen</strong>, und <strong>Fenster auswählen</strong> wechselt zwischen den Formen Fenster, Lasso und Polygon. Ein Klick auf die Ecke von <strong>Alles anzeigen</strong> wechselt sofort zu <strong>Fenster zoomen</strong>, ohne die Ansicht anzupassen.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Die Menüliste lesen';
$ec_lang['lpn_guide_mn_list_def']='<p>Die Liste wird aus den Menüs selbst gebildet: <strong>Datei</strong>, <strong>Bearbeiten</strong>, <strong>Karte</strong>, <strong>Wasser</strong> und <strong>Hilfe</strong>, jedes unter seiner eigenen Überschrift, wobei die Zeilen eines Untermenüs unter der Zeile eingerückt sind, die es öffnet, und zwischen den Gruppen eine Trennlinie steht. Sie lässt Zeilen weg, die gerade ausgeblendet sind, Überschriften innerhalb eines Menüs und Zeilen, die nach dem Projekt oder dem Browser benannt sind, etwa Szenarionamen. Sie geht ein Untermenü tief und hat keinen Eintrag für das Menü Sprache. Eine Zeile, die gerade deaktiviert ist, wird trotzdem aufgelistet, ohne Markierung, dass sie deaktiviert ist. Ein Klick auf eine Zeile öffnet das Menü und das Untermenü und zeigt auf diese Zeile. Er führt die Zeile nie aus.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Menüs über die Tastatur';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Die Buchstaben nach Alt+Umschalt sind Tasten an festen Positionen, F für <strong>Datei</strong>, E für <strong>Bearbeiten</strong>, M für <strong>Karte</strong>, W für <strong>Wasser</strong>, H für <strong>Hilfe</strong> und L für Sprache, auf jeder Tastaturbelegung und in jeder Sprache. Nach F10 öffnet der Buchstabe eines Menüs allein es, und Esc in der Menüleiste gibt den Fokus an die vorherige Stelle zurück.</p><p>Zeilen, die nur mit einem Zeiger benutzt werden können, haben keinen Buchstaben, und die Pfeiltasten überspringen sie. Dazu gehören <strong>Stützpunkte</strong>, die drei Bereichsauswahlen, die Werkzeuge des Menüs <strong>Einfügen</strong>, <strong>Fenster zoomen</strong> und <strong>Screenshot</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Rückgängig und Wiederholen';
$ec_lang['lpn_guide_map_undo_def']='<p>Strg+Z macht die letzte Änderung rückgängig, und Strg+Y oder Strg+Umschalt+Z stellt sie wieder her. In einer Zelle von <strong>Tabellen</strong> gehören die Tasten zum Projekt, solange die Zelle nur ausgewählt ist, und zum Text der Zelle, sobald das Tippen begonnen hat. Die Seite behält die letzten 20 Schritte, nur im Arbeitsspeicher, und das Wechseln des Projekts löscht sie. Ein Schritt stellt zusammen mit der Zeichnung die Szenarien, das geöffnete Szenario und die Einheiten wieder her.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Entf oder die Rücktaste löscht die Auswahl, außer beim Tippen in einem Feld, wo die Taste den Text des Felds bearbeitet. Ist nichts ausgewählt, zeigt Entf eine Meldung, dass nichts ausgewählt ist, und die Rücktaste tut nichts. Ein <strong>Rückgängig</strong> macht das Löschen mehrerer Elemente rückgängig. In einem anderen Szenario als Basis entfernt Entf kein Element, das in Basis existiert; der Eintrag <strong>Szenarioverwaltung</strong> beschreibt, was es stattdessen tut.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Ein Esc, das ein Menü, eine Auswahlliste oder ein Feld schließt, tut sonst nichts. Die Felder <strong>Eigenschaften</strong>, <strong>Einstellungen</strong> und <strong>Bibliotheken</strong> schließen sich nur, wenn der Fokus im Feld ist und der Zeiger darüber steht. Ist keines davon geöffnet, setzt Esc das aktive Werkzeug auf <strong>Auswählen</strong> zurück, und in <strong>Auswählen</strong> hebt es die Auswahl auf. Ein halb gezeichnetes Rohr braucht ein Esc zum Abbrechen und ein zweites, um zu <strong>Auswählen</strong> zurückzukehren. In einem Feld gehört Esc dem Feld.</p>';
$ec_lang['lpn_guide_map_letters_term']='Buchstaben, Ziffern und Zoomtasten';
$ec_lang['lpn_guide_map_letters_def']='<p>W startet <strong>Fenster zoomen</strong>, A beginnt die Auswahl eines Bereichs (erneutes Drücken von A wechselt zwischen Fenster, Lasso und Polygon), und F zeichnet eine Figur. Die Plus- oder Gleichheitstaste zoomt hinein, die Minustaste hinaus, um einen Radschritt. Diese Tasten und die Ziffern 0 bis 9 tun auf der Karte nichts, wenn eine andere Taste sie zu einem Kürzel macht, etwa Strg+C, tun beim Tippen in einem Feld nichts und überlassen die Buchstaben eines geöffneten Menüs dessen Zeilen. Eine Ziffer, die auf einer ausgewählten Zelle von <strong>Tabellen</strong> getippt wird, überschreibt die Zelle, statt ein Werkzeug zu wählen.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Die Registerkarten';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Um den Bereich zu öffnen, klicken Sie auf die Schaltfläche <strong>Unteres Panel</strong> oder wählen Sie <strong>Wasser</strong>, <strong>Tabellen</strong>. Seine Registerkarten sind von links nach rechts <strong>Entnahmeknoten</strong>, <strong>Reservoire</strong>, <strong>Tanks</strong>, <strong>Rohre</strong>, <strong>Pumpen</strong>, <strong>Ventile</strong>, Text, <strong>Kunden</strong>, <strong>Figuren</strong>, <strong>Einstellungen</strong>, <strong>Szenarien</strong>, <strong>Zeitreihe</strong>, <strong>Profil</strong>, <strong>Häufigkeit</strong> und <strong>Durchflussbilanz</strong>. Die Registerkarte <strong>Szenarien</strong> wird angezeigt, wenn <strong>Basismodus</strong> nicht angehakt ist. Spaltenbreite, Reihenfolge und Sichtbarkeit werden in diesem Browser gespeichert, nicht im Projekt.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Eine Zelle auswählen, eingeben und bearbeiten';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Eine Zelle befindet sich in einem von drei Zuständen. Solange sie nur ausgewählt ist, bewegen die Pfeiltasten von Zelle zu Zelle, und Strg+Z ist das <strong>Rückgängig</strong> des Projekts. Wird ein Zeichen über eine ausgewählte Zelle getippt, beginnt eine Eingabe: Der getippte Text ersetzt den Wert, und eine Pfeiltaste übernimmt ihn und geht zur nächsten Zelle. F2 oder ein Doppelklick öffnet die Zelle zum Bearbeiten: Der Cursor steht im Wert, und die Pfeiltasten bewegen den Cursor. Bei einer Eingabe und bei einer Bearbeitung macht Strg+Z das Tippen rückgängig. Esc bricht die Eingabe oder Bearbeitung ab und lässt die Zelle ausgewählt.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Füllen, Filter und Szenarien';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Strg+D füllt einen ausgewählten Bereich ab seiner obersten Zeile nach unten, und Strg+Eingabe füllt ihn mit dem Wert der aktiven Zelle. Beide lassen die <strong>ID</strong>-Spalte und schreibgeschützte Zellen unberührt, und ein Hinweis nennt, wie viele Zellen gefüllt und wie viele nicht geändert wurden. Strg+Umschalt+L zeigt nur die auf der Karte ausgewählten Elemente. Bei eingeschaltetem Filter wirken Strg+A und Strg+D nur auf die angezeigten Zeilen, und eine Zeile, die so bearbeitet wurde, dass sie nicht mehr passt, bleibt, bis der Filter erneut angewendet wird.</p><p>In einem anderen Szenario als Basis werden eine Zellenänderung, Strg+D, Strg+Eingabe und ein Einfügen als Überschreibungen des geöffneten Szenarios gespeichert.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Andocken und Registerkarten';
$ec_lang['lpn_guide_bx_dock_def']='<p>Die Ecke der Titelleiste eines Felds enthält <strong>Links von der Karte andocken</strong>, <strong>Rechts von der Karte andocken</strong> und <strong>Schwebend</strong> und, sobald das Feld angedockt ist, <strong>Automatisch ausblenden</strong>. Ein angedocktes Feld ist eine Spalte neben der Karte. Mit <strong>Automatisch ausblenden</strong> ist es eine Registerkarte auf einem schmalen Streifen am Rand der Karte. Die Registerkarte öffnet das Feld beim Überfahren, nach 150 ms mit Maus oder Stift, oder bei einem Klick oder Tippen. Das Feld klappt zu seiner Registerkarte zusammen, wenn der Zeiger es verlassen hat und der Fokus nicht darin liegt, wenn Sie irgendwo außerhalb drücken oder wenn Sie Esc drücken. Ein eingeklapptes Feld ist weiterhin geöffnet. Eine Menüzeile oder Schaltfläche der Werkzeugleiste, die es öffnet, klappt es aus seiner Registerkarte auf.</p><p>Wird ein angedocktes Feld an seiner Titelleiste gezogen, schwebt es und das automatische Ausblenden wird ausgeschaltet. Auf einer Seite angedockte Felder teilen sich eine Breite, und die Karte behält mindestens 320 px. Registerkarten werden durch Ziehen oder durch Drücken von Alt+Aufwärts oder Alt+Abwärts auf einer fokussierten Registerkarte umgeordnet.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Was sich ein Feld merkt';
$ec_lang['lpn_guide_bx_keep_def']='<p>Jedes Feld behält in diesem Browser, wo es schwebt, seine Größe, ob es geöffnet ist, seine angedockte Seite, ob es sich automatisch ausblendet, seine angedockte Breite und den Platz seiner Registerkarte. <strong>Eigenschaften</strong>, <strong>Kritikalitätsanalyse</strong>, <strong>Entnahmeskalierung</strong> und <strong>Kalibrierung</strong> behalten nur ihre angedockte Seite, das automatische Ausblenden, den Platz der Registerkarte und ob sie geöffnet sind; wo sie schweben, gilt nur für ein Laden der Seite. Ein Browser ohne gespeichertes Layout beginnt mit einigen als Registerkarten angedockten Feldern, und nichts wird gespeichert, bis ein Feld geändert wird.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Auf einem Telefon';
$ec_lang['lpn_guide_bx_phone_def']='<p>Bei 640 px oder weniger Breite ist ein angedocktes Feld immer eine Registerkarte mit automatischem Ausblenden und öffnet sich als Bereich über der Karte. Nichts wird festgehalten. Ein Feld, das nicht angedockt ist, füllt das Fenster.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Was für jeden Entnahmeknoten geprüft wird';
$ec_lang['lpn_guide_ff_asks_def']='<p>Jeder getestete Entnahmeknoten erhält zwei Tests, an einer Kopie des Netzes zum Zeitschritt auf dem Bildschirm und im geöffneten Szenario. Der erste fragt, wie viel Durchfluss der Entnahmeknoten liefern kann, während er den Restdruck hält. Am Entnahmeknoten wird ein Durchfluss entnommen, und wiederholte Berechnungen grenzen ihn ein, bis zu einer Obergrenze von 10000 gpm. Ein Entnahmeknoten, der an der Obergrenze noch den Restdruck hält, wird als mehr als die Obergrenze liefernd gemeldet. Der zweite Test, die Systemprüfung, entnimmt am Entnahmeknoten den erforderlichen Durchfluss und fragt, ob ein anderer Entnahmeknoten in ihrem Bereich unter den <strong>niedrigsten zulässigen Systemdruck</strong> fällt oder ein Rohr in ihrem Bereich über der <strong>höchsten zulässigen Geschwindigkeit</strong> läuft. Die Systemprüfung entfällt, wenn ihr Bereich <strong>Keine</strong> ist.</p><p>Ein Entnahmeknoten mit einer eigenen Eigenschaft <strong>Löschwasserbedarf</strong> wird gegen diesen Wert getestet, jeder andere Entnahmeknoten gegen den Wert im Feld.</p>';
$ec_lang['lpn_guide_ff_result_term']='Die Ergebnisse lesen';
$ec_lang['lpn_guide_ff_result_def']='<p>Die Zusammenfassung zählt die Entnahmeknoten, die alle Prüfungen bestanden haben, die Entnahmeknoten, bei denen die Löschwasserprüfung fehlgeschlagen ist, und die Entnahmeknoten, die den Rest des Systems beeinträchtigt haben. Die Tabelle listet für jeden getesteten Entnahmeknoten den <strong>Statischen Druck</strong>, bevor ein Löschwasserbedarf entnommen wird, die <strong>Erforderliche Menge</strong>, den <strong>Druck bei Bedarf</strong>, die <strong>Verfügbare Menge</strong>, den <strong>Gehaltenen Restdruck</strong>, die <strong>Stärkste Auswirkung</strong> und den <strong>Grenzwert</strong> der Systemprüfung, die Anzahl der <strong>Läufe</strong>, also die Anzahl der Berechnungen des ganzen Netzes, und die <strong>Fehlerarten</strong>. Eine Zelle ohne Zahl zeigt einen Strich, nie eine Null. Ein Entnahmeknoten, der nicht berechnet werden konnte, zeigt anstelle von Zahlen seinen Grund. Die Tabelle gibt höchstens 200 Entnahmeknoten aus und nennt, wie viele sie nicht ausgegeben hat.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Ringe, Anhalten und jeweils eine Analyse';
$ec_lang['lpn_guide_ff_marks_def']='<p>Nach einem Lauf wird der Kreis jedes getesteten Entnahmeknotens auf der Karte nach seinem Ergebnis umrandet, und die Umrandungen unterscheiden sich im Strichmuster ebenso wie in der Farbe. Wählen Sie <strong>Ausgewählte Entnahmeknoten</strong>, um nur die auf der Karte ausgewählten Entnahmeknoten zu testen; alles andere, was ausgewählt ist, wird gezählt und nicht getestet. <strong>Anhalten</strong> beendet einen Lauf und behält die bereits fertigen Entnahmeknoten. Von den Analysen Löschwasserprüfung, Kritikalitätsanalyse und Entnahmeskalierung läuft jeweils nur eine.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Öffnen Sie das Beispiel Net1, wählen Sie <strong>Wasser</strong>, <strong>Analysieren</strong>, <strong>Löschwasserprüfung…</strong> und klicken Sie auf <strong>Starten</strong>, wobei das Feld so bleibt, wie es sich öffnet. Der Zeitschritt ist 0:00, und der Lauf berechnet das ganze Netz 135 Mal. Acht der neun Entnahmeknoten bestehen alle Prüfungen. Entnahmeknoten N32 besteht die Löschwasserprüfung nicht: Sein statischer Druck beträgt 111 psi, beim erforderlichen Durchfluss von 1000 gpm bleiben nur 1,19 psi, und sein verfügbarer Durchfluss beträgt 892 gpm. Entnahmeknoten N31 kann 1339 gpm liefern und Entnahmeknoten N12 mehr als 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Was jeder Fall tut';
$ec_lang['lpn_guide_cr_case_def']='<p>Für jede Verbindung im Bereich wird die Verbindung an einer Kopie des Netzes inaktiv gemacht, und die Kopie wird zum Zeitschritt auf dem Bildschirm im geöffneten Szenario berechnet. Ein Lauf besteht aus einer Berechnung für jede Verbindung und einer weiteren ohne Ausfall. Ein Entnahmeknoten, der keinen offenen Weg zu einem Reservoir oder Tank mehr hat, ist abgetrennt: Er wird vor der Berechnung entfernt, und seine Entnahme wird als <strong>Nicht gedeckte Entnahme</strong> gezählt. Ein Tank ist keine Quelle. Eine Verbindung, deren Ausfall einen Entnahmeknoten mit Entnahme ohne offenen Weg zu einem Reservoir oder einem Einspeiseknoten (einem Entnahmeknoten mit negativer Entnahme) zurücklässt, wird unabhängig von den Drücken als nicht bestanden bewertet, und diese Entnahmeknoten werden nach den Worten ohne Versorgung in der Spalte Abgetrennte Entnahmeknoten aufgelistet; ein Einspeiseknoten, der selbst abgetrennt ist, wird dort ebenfalls aufgelistet. Über die gesamte Simulation versorgt ein Tank, bis er leer ist, was die Spalte Tank wird leer meldet, sodass ein Entnahmeknoten, der nur von einem Tank gespeist wird, nicht als ohne Versorgung aufgelistet wird. Von den Entnahmeknoten, die noch verbunden sind, listet <strong>Entnahmeknoten unter Minimum</strong> diejenigen auf, deren Druck unter den <strong>niedrigsten zulässigen Druck</strong> fällt. Ein Entnahmeknoten, der ohne Ausfall schon darunter liegt, wird keiner Verbindung angelastet, und die Zusammenfassung nennt, wie viele es sind. <strong>Niedrigster zulässiger Druck</strong> ist dieselbe Einstellung wie das Feld <strong>Niedrigster zulässiger Systemdruck</strong> der <strong>Löschwasserprüfung</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Sackgassen und die Liste';
$ec_lang['lpn_guide_cr_dead_def']='<p>Eine Sackgassenverbindung ist eine, deren Entfernen Entnahmeknoten abtrennt, die nur über sie erreichbar sind. Alles dahinter ist ihr Verlust, daher wird die Verbindung bei angehaktem <strong>Sackgassen überspringen</strong> nicht berechnet, und die Zusammenfassung nennt, wie viele übersprungen wurden. Die Liste zeigt für jede Verbindung die <strong>Nicht gedeckte Entnahme</strong>, die <strong>Abgetrennten Entnahmeknoten</strong> und die <strong>Entnahmeknoten unter Minimum</strong>, jeweils mit der Anzahl und den ersten fünf IDs, und ein Klick auf eine ID geht zu ihr auf der Karte. Verbindungen, die das System etwas kosten, stehen zuerst, bis auf eine Spaltenüberschrift zum Sortieren geklickt wird, und die Zusammenfassung zählt sie gegen die Anzahl der getesteten Verbindungen. Wählen Sie <strong>Ausgewählte Verbindungen</strong>, um nur die auf der Karte ausgewählten Verbindungen zu unterbrechen.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Öffnen Sie das Beispiel Net1, wählen Sie <strong>Wasser</strong>, <strong>Analysieren</strong>, <strong>Kritikalitätsanalyse…</strong>, geben Sie für <strong>Niedrigster zulässiger Druck</strong> 116 ein und klicken Sie auf <strong>Starten</strong>. Der Zeitschritt ist 0:00, und der Lauf berechnet das ganze Netz 14 Mal. L9 (die Pumpe) und L10 lassen nur den Tank für die Versorgung des Netzes übrig, daher wird jede als nicht bestanden bewertet und listet die Entnahmeknoten als ohne Versorgung auf. Vier der 13 Verbindungen lassen einen Entnahmeknoten unter 116 psi fallen, wenn sie ausfallen: L9 (N10, N11 und N21), L10 (N11 und N21), L111 (N21 und N22) und L112 (N21 und N22). Zwei Entnahmeknoten liegen ohne Ausfall schon unter 116 psi und werden nicht gezählt. Weil Net1 vermascht ist, trennt der Verlust einer Verbindung nie einen Entnahmeknoten ab.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Starten</strong> multipliziert die Entnahmen an den gewählten Entnahmeknoten mit dem <strong>Skalierungsfaktor</strong>, an einer Kopie des Netzes zum Zeitschritt auf dem Bildschirm und im geöffneten Szenario. Es macht zwei Berechnungen, eine mit den Entnahmen, wie sie sind, und eine skalierte. Das Ergebnis listet die <strong>Niedrigsten Drücke</strong> und die <strong>Höchsten Geschwindigkeiten</strong>, jeweils mit dem <strong>Skalierten</strong> Wert neben dem <strong>Unskalierten</strong>, der dem Wert entspricht, den die Karte zeigt. Jede Liste hat zehn Zeilen, und das Feld nennt, wie viele Verbindungen es nicht zeigt. Der <strong>Skalierungsfaktor</strong> wird zusätzlich zum Entnahmefaktor des geöffneten Szenarios angewendet und nie im Projekt gespeichert.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Suchen</strong> durchsucht Skalierungsfaktoren von 0 bis 20, auf 0,01 genau, nach dem größten, bei dem jeder gewählte Entnahmeknoten mindestens den <strong>niedrigsten zulässigen Druck</strong> behält. Es meldet den Faktor und den niedrigsten Druck dort sowie dasselbe für den nächsten Schritt darüber, wo der Druck zuerst unter den Grenzwert fällt. Lässt schon die Entnahme wie eingegeben einen Entnahmeknoten unter dem Grenzwert, ist die Antwort mit einem Warnzeichen markiert. Hält jeder Entnahmeknoten den Grenzwert noch bei 20, sagt die Antwort das. <strong>Anhalten</strong> beendet eine Suche ohne Antwort. <strong>Niedrigster zulässiger Druck</strong> ist dieselbe Einstellung wie das Feld <strong>Niedrigster zulässiger Systemdruck</strong> der <strong>Löschwasserprüfung</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Entnahmeknoten und der Zeitschritt';
$ec_lang['lpn_guide_ds_scope_def']='<p>Mit <strong>Ausgewählte Entnahmeknoten</strong> werden nur die auf der Karte ausgewählten Entnahmeknoten skaliert und geprüft. Andere Entnahmeknoten bleiben, wie sie sind, und diejenigen, die unter den Grenzwert fallen, werden aufgelistet, ohne die Antwort zu begrenzen. Nur der Zeitschritt auf dem Bildschirm wird skaliert, und Füllstände und Zustände werden von ihm übernommen. Um die Spitze zu testen, stellen Sie die Uhr vor dem Ausführen auf die Spitzenentnahme.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Öffnen Sie das Beispiel Net1 und wählen Sie <strong>Wasser</strong>, <strong>Analysieren</strong>, <strong>Entnahmeskalierung…</strong>. Klicken Sie beim Zeitschritt 0:00 auf <strong>Suchen</strong>, wobei das Feld so bleibt, wie es sich öffnet. Jeder Entnahmeknoten behält mindestens 20 psi bis zu einem Skalierungsfaktor von 5,76, bei dem der niedrigste Druck 20,11 psi am Entnahmeknoten N32 beträgt. Bei 5,77 sind es 19,8 psi, und die Suche brauchte 13 Berechnungen. Geben Sie für <strong>Skalierungsfaktor</strong> 3 ein und klicken Sie auf <strong>Starten</strong>: Entnahmeknoten N32 fällt von 111 psi, unskaliert, auf 85,99 psi, und Verbindung L112 steigt von 0,535 ft/sec auf 3,13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Den Bericht lesen';
$ec_lang['lpn_guide_en_read_def']='<p>Wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Pumpenenergie</strong>. Der Bericht integriert die Leistung jeder Pumpe über die letzte Simulation mit erweitertem Zeitraum und braucht daher eine <strong>Gesamtlaufzeit</strong> größer als 0 und eine Berechnung. Für jede Pumpe listet er <strong>% der Laufzeit</strong>, Wirkgr., <strong>Ø kW</strong>, <strong>Spitzen-kW</strong>, kWh und <strong>Kosten</strong>. <strong>Ø kW</strong> ist der Durchschnitt, solange die Pumpe lief, nicht über Stillstandszeiten. Unter der Tabelle stehen <strong>Verbrauchte Energie</strong>, <strong>Energiekosten</strong>, <strong>Spitzenleistung</strong>, <strong>Kosten für Spitzenlast</strong> und <strong>Gesamtkosten</strong>. Ein Netz ohne Pumpen hat nichts zu berichten.</p>';
$ec_lang['lpn_guide_en_set_term']='Was die Zahlen bestimmt';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Einstellungen</strong>, <strong>Energie</strong> enthält den <strong>Pumpenwirkungsgrad (Prozent)</strong>, der für jede Pumpe ohne Wirkungsgradkennlinie verwendet wird, den <strong>Strompreis</strong> für eine Kilowattstunde, ein <strong>Preismuster</strong>, das den Preis bei jedem Schritt des Musters multipliziert, den <strong>Leistungspreis für Spitzenlast</strong> pro kW und einen Text für die <strong>Währung</strong>, der neben den Kosten ausgegeben wird und die Kosten nicht umrechnet. Eine Pumpe kann in <strong>Eigenschaften</strong> ihren eigenen Preis, ihr eigenes Preismuster und ihre eigene Wirkungsgradkennlinie haben. Die Preise, das Muster, der Leistungspreis für Spitzenlast, der <strong>Pumpenwirkungsgrad (Prozent)</strong> und die eigenen Werte einer Pumpe gehören zur Kategorie <strong>Energiekosten</strong>, sodass ein Szenario sie überschreiben kann. Ist kein Preis angegeben oder ist der Preis null, sind alle Kosten null, und der Bericht sagt das. Die Anwendung schlägt keinen Preis vor.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Öffnen Sie das Beispiel Net1, das eine Gesamtlaufzeit von 24:00 hat, und berechnen Sie es. Wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Pumpenenergie</strong>. Pumpe L9 läuft 65,71 % des Laufs mit einem Wirkungsgrad von 75 % und verbraucht im Durchschnitt 96,22 kW, in der Spitze 96,71 kW und insgesamt 1518 kWh. Es ist kein Preis angegeben, daher sind die Kosten 0, und der Bericht sagt das. Geben Sie unter <strong>Einstellungen</strong>, <strong>Energie</strong> 0,12 als <strong>Strompreis</strong> ein und berechnen Sie erneut: Die Kosten von L9 betragen 182, die <strong>Gesamtkosten</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Was die Darstellung ist';
$ec_lang['lpn_guide_ct_what_def']='<p>Wählen Sie <strong>Wasser</strong>, <strong>Graphen</strong>, <strong>Konturen</strong>. Die Zeile hakt <strong>Darstellung anzeigen</strong> im geöffneten Szenario an und öffnet das Feld; die Darstellung wird mit der <strong>Füllung</strong> und den Konturlinien gezeichnet, wie das Feld sie eingestellt hat, bei einem neuen Projekt also als weiche Füllung mit beschrifteten Linien. Die Darstellung verteilt die Knotenfarben entlang der Rohre und bis zu einem festgelegten Vielfachen der mittleren Rohrlänge daneben und blendet im äußeren Teil aus. Ihr Knotenwert ist der unter <strong>Knoten einfärben nach</strong> gewählte, unter <strong>Einstellungen</strong>, <strong>Visualisierung</strong>, <strong>Knotenfarben</strong>; bei <strong>Keine Farbe</strong> gibt es nichts darzustellen, und das Feld sagt es. Sie färbt nicht über Pumpen, Ventile oder geschlossene Verbindungen hinweg. Die Zeile unter der Farbskala nennt, wie viele Knoten und Rohre die Darstellung verwendet, die Reichweite neben den Rohren und den Abstand der Linien. Bei zu wenigen Knoten sagt sie das.</p>';
$ec_lang['lpn_guide_ct_box_term']='Das Feld';
$ec_lang['lpn_guide_ct_box_def']='<p>Die erste Zeile des Feldes lautet Verwendet die Einstellungen des Projekts „<strong>Knotenfarben</strong>“, und <strong>Knotenfarben</strong> ist ein Link, der <strong>Einstellungen</strong> bei <strong>Visualisierung</strong>, <strong>Knotenfarben</strong> öffnet. Die Darstellung verteilt den unter <strong>Knoten einfärben nach</strong> gewählten Knotenwert im <strong>Farbschema</strong>, beide dort eingestellt; das Feld hat weder einen eigenen Knotenwert noch ein eigenes Farbschema, und eine Änderung in den <strong>Einstellungen</strong> zeigt sich sofort in der Darstellung. Ist <strong>Keine Farbe</strong> gewählt, sagt eine zweite Zeile, dass es nichts darzustellen gibt, es wird nichts gezeichnet, und die Darstellung kehrt zurück, wenn wieder ein Knotenwert gewählt wird. <strong>Darstellung anzeigen</strong> blendet die Darstellung ein oder aus und ändert nichts sonst: Ist es abgehakt, behalten die <strong>Füllung</strong>, <strong>Konturlinien anzeigen</strong>, die <strong>Beschriftungen</strong> und die anderen Einstellungen ihre Werte und haben keine Wirkung, und ist es angehakt, wirken sie wie eingestellt; die Knotenfarben bleiben in beiden Fällen. Das Feld enthält die <strong>Füllung</strong> (<strong>Keine</strong>, <strong>Weich</strong> oder <strong>Stufen</strong>, die jede Klasse in einer einzigen Volltonfarbe füllen), die <strong>Deckkraft der Füllung</strong>, den <strong>Puffer (× mittlere Rohrlänge)</strong> und <strong>Konturlinien anzeigen</strong> mit ihrem <strong>Abstand</strong> und ihren <strong>Beschriftungen</strong>. In einem auf der Erde platzierten Projekt kann das Feld außerdem das Gelände zwischen den Knoten aus Mapbox-DEM übernehmen, nachdem der Besucher zugestimmt hat, die Kachelnummern des Netzbereichs zu senden. Diese Einstellungen werden mit dem Projekt gespeichert und können von einem Szenario überschrieben werden. Die Darstellung ändert nur die Anzeige, nicht das Netz.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Öffnen Sie das Beispiel Net1, wählen Sie <strong>Einstellungen</strong>, <strong>Visualisierung</strong>, <strong>Knotenfarben</strong> und unter <strong>Knoten einfärben nach</strong> den <strong>Druck</strong>. Wählen Sie dann <strong>Wasser</strong>, <strong>Graphen</strong>, <strong>Konturen</strong>. Die Konturdarstellung zeigt den Druck, und die Zeile unter der Farbskala nennt 9 Knoten, 11 Rohre, eine Reichweite von 2,5 mal der mittleren Rohrlänge daneben und Linien alle 5 psi. Die Pumpe, Verbindung 9, gehört nicht zu den 11 Rohren. Die Knoten behalten ihre Farben, auch nachdem <strong>Darstellung anzeigen</strong> abgehakt wurde, und die <strong>Füllung</strong> und die Konturlinien behalten ihre Einstellungen für den Fall, dass es wieder angehakt wird.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Was der Bericht enthält';
$ec_lang['lpn_guide_rr_what_def']='<p>Wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Löser (Lauf)</strong>. Der <strong>Löserbericht (Lauf)</strong> ist der gedruckte Bericht eines Laufs im Layout und Wortlaut des EPANET-Berichts. Die Zeile ist grau, bis das Netz gelaufen ist. Jeder Löser schreibt ihn, für einen einzelnen Zeitpunkt oder für eine Simulation mit erweitertem Zeitraum, und seine Kopfzeile nennt den verwendeten Löser. Er beginnt mit dieser Kopfzeile und dem Namen des Netzes, zählt dann die Entnahmeknoten, Reservoire, Tanks, Rohre, Pumpen und Ventile, nennt dann die Analyseoptionen und listet dann den hydraulischen Status des Laufs mit seinen Warnungen auf. Die Schaltfläche Kopieren kopiert den Text.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Öffnen Sie das Beispiel Net1, das bereits berechnet ist, und wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Löser (Lauf)</strong>. Die Zusammenfassung zählt 9 Entnahmeknoten, 1 Reservoir, 1 Tank, 12 Rohre, 1 Pumpe und 0 Ventile. Die Verlusthöhenformel ist Hazen-Williams, der hydraulische Zeitschritt ist 1.00 hrs, und die Gesamtdauer ist 24.00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='Was aufgelistet wird';
$ec_lang['lpn_guide_st_what_def']='<p>Wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Statusänderungen</strong>. Jede Zeile gibt den Zeitpunkt einer Änderung und die Änderung an: eine Pumpe, ein Ventil oder ein Rohr, die jetzt geöffnet oder jetzt geschlossen sind, oder ein Tank, der sich jetzt füllt, leert, voll oder leer ist. Ein Zeitschritt, der nicht vollständig konvergiert ist, wird ebenfalls aufgelistet. Die Liste ist nach Zeit geordnet und enthält nur Änderungen, nicht jeden Schritt. Sie wird aus demselben Lauf mit erweitertem Zeitraum gelesen wie der Bereich <strong>Tabellen</strong> und der <strong>Vollständiger Bericht</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Öffnen Sie das Beispiel Net1 und wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Statusänderungen</strong>. Tank N2 füllt sich um 1:00, leert sich um 11:00, füllt sich um 16:00 und leert sich um 22:00. Pumpe L9 ist um 10:00 jetzt geschlossen, um 15:00 jetzt geöffnet und um 21:00 jetzt geschlossen.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Vollständig</strong>. Die Tabelle hat für jeden Knoten und jede Verbindung bei jedem Berichtszeitschritt eine Zeile, in den Einheiten des Bereichs <strong>Tabellen</strong>. Ihre Spalten sind <strong>Typ</strong>, <strong>ID</strong>, <strong>Entnahme</strong>, <strong>Druckhöhe</strong>, <strong>Druck</strong>, <strong>Chlorkonzentration</strong>, <strong>Durchfluss</strong>, <strong>Geschwindigkeit</strong>, <strong>Druckverlust</strong>, <strong>Pumpendruckhöhe</strong> und <strong>Status</strong>, und eine Zelle ist leer, wo das Element diese Größe nicht hat. Die Liste <strong>Zeitschritt</strong> wählt den angezeigten Schritt, und <strong>CSV herunterladen</strong>, <strong>HTML kopieren</strong> und <strong>Bericht drucken</strong> enthalten jeden Schritt. Ohne Simulation mit erweitertem Zeitraum zeigt die Tabelle die aktuelle Lösung zu einem Zeitpunkt.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Öffnen Sie das Beispiel Net1 und wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Vollständig</strong>. Die 24 Elemente werden zu 25 Berichtsschritten von 0:00 bis 24:00 aufgelistet, das sind 600 Zeilen. Bei 0:00 hat Entnahmeknoten 11 eine Entnahme von 150 gpm, eine Druckhöhe von 985,23 ft H2O und einen Druck von 119,26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Was der Bericht vergleicht';
$ec_lang['lpn_guide_cal_what_def']='<p>Wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Kalibrierung</strong>. Die Liste <strong>Parameter</strong> wählt, was die Datei misst: <strong>Entnahme</strong>, <strong>Druckhöhe</strong>, <strong>Druck</strong>, <strong>Chlorkonzentration</strong>, <strong>Durchfluss</strong> oder <strong>Geschwindigkeit</strong>. Für jeden Parameter wird eine Datei gehalten, und die Schaltfläche <strong>Kalibrierdatei laden…</strong> öffnet eine Dateiauswahl. Der Bericht hat drei Seiten. <strong>Statistik</strong> gibt für jeden Standort die Anzahl der Beobachtungen, den beobachteten Mittelwert, den berechneten Mittelwert, den mittleren Fehler und den <strong>RMS-Fehler</strong> an, dann eine Zeile <strong>Netz</strong> für alle Standorte zusammen und die Korrelation zwischen den Mittelwerten. <strong>Korrelationsdiagramm</strong> trägt jede Messung mit ihrem beobachteten Wert waagerecht und ihrem berechneten Wert senkrecht auf, mit einer Diagonale, wo beide übereinstimmen. <strong>Mittelwertvergleiche</strong> zeichnet die beobachteten und berechneten Mittelwerte als Balkenpaar für jeden Standort.</p><p>Der berechnete Wert wird aus dem Lauf mit erweitertem Zeitraum gelesen, und eine Messung zwischen zwei Berichtsschritten wird mit dem zwischen ihnen interpolierten Wert verglichen. Eine Messung außerhalb der Zeiten, die der Lauf berichtet hat, wird übersprungen und gezählt. Bei einer Lösung zu einem Zeitpunkt wird jede Messung mit diesem einen Ergebnis verglichen, welche Zeit die Datei auch angibt. Der Bericht füllt sich, nachdem das Netz berechnet wurde.</p>';
$ec_lang['lpn_guide_cal_file_term']='Die Kalibrierdatei';
$ec_lang['lpn_guide_cal_file_def']='<p>Eine Textdatei mit einer Standort-ID, einer Zeit und einem Messwert in jeder Zeile. Die Zeit wird ab dem Beginn der Simulation gemessen, in Dezimalstunden oder Stunden:Minuten. Ein Semikolon beginnt einen Kommentar. Eine Zeile mit nur einer Zeit und einem Wert gehört zum Standort darüber. Die Werte werden in den Einheiten des Projekts gelesen, und der Bericht nennt die Einheit. Ein Standort, der nicht im Netz ist, wird aufgelistet, und seine Messungen werden als übersprungen gezählt, eine Zeile, die nicht gelesen werden kann, wird mit ihrer Zeilennummer aufgelistet, und der Rest der Datei wird verwendet. Eine Datei wird nur für das geöffnete Projekt und dieses Laden der Seite im Arbeitsspeicher gehalten. Sie wird weder mit dem Projekt noch auf diesem Gerät gespeichert. Zeigt das Diagramm <strong>Zeitreihe</strong> dieselbe Größe, werden die Messwerte darin als Ringe gezeichnet.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Öffnen Sie das Beispiel Net1, berechnen Sie es und wählen Sie <strong>Wasser</strong>, <strong>Berichte</strong>, <strong>Kalibrierung</strong>. Laden Sie bei gewähltem <strong>Druck</strong> eine Datei, die Entnahmeknoten 11 mit 118,5 psi bei 0:00 und 121,0 psi bei 12:00, Entnahmeknoten 31 mit 110,2 psi bei 6:00 und 108,7 psi bei 18:00 und Entnahmeknoten 99 mit 50 psi bei 0:00 angibt, gefolgt von einer Zeile, die keine Daten sind. Der Bericht sagt, die Datei hat 5 Messungen an 3 Standorten, nennt Entnahmeknoten 99 als nicht im Netz mit 1 übersprungenen Messung und listet die nicht lesbare Zeile auf. <strong>Statistik</strong> zeigt Entnahmeknoten 11 mit 2 Beobachtungen, einem beobachteten Mittelwert von 119,75 psi, einem berechneten Mittelwert von 116,53 psi, einem mittleren Fehler von 3,98 und einem <strong>RMS-Fehler</strong> von 5,12. Entnahmeknoten 31 hat 109,45, 118,71, 9,26 und 9,79. Die Zeile <strong>Netz</strong> hat 4 Beobachtungen, einen mittleren Fehler von 6,62 und einen <strong>RMS-Fehler</strong> von 7,81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Die Anleitung verwenden';
$ec_lang['lpn_guide_keys_term']='Tastenkürzel der Anleitung';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Die Anleitung bei der Schaltfläche der Werkzeugleiste oder der Menüzeile öffnen, die unter dem Zeiger liegt oder den Fokus hat. An anderer Stelle öffnet sie die Anleitung mit ausgewähltem Suchfeld. Die Taste öffnet sie nicht, solange in ein Feld getippt wird oder eine Frage geöffnet ist.</td></tr><tr><td>F1</td><td>Die Anleitung beim Eintrag des Felds öffnen, das den Fokus hat.</td></tr><tr><td>Strg+K</td><td>Die Anleitung mit ausgewähltem Suchfeld öffnen, mit einem ausgewählten Text, bis zu 80 Zeichen, darin. Es ersetzt das eigene Strg+K des Browsers, außer solange eine Frage geöffnet ist, dann wird die Anleitung nicht geöffnet.</td></tr><tr><td>/</td><td>Das Suchfeld auswählen, solange die Anleitung den Fokus hat.</td></tr><tr><td>Esc</td><td>Solange die Anleitung den Fokus hat, sie schließen und den Fokus dorthin zurückgeben, wo er war.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Suchen, Links und was gemerkt wird';
$ec_lang['lpn_guide_use_def']='<p>Die Suche ignoriert Groß- und Kleinschreibung und Akzente und listet die Zeilen und Einträge auf, die den getippten Text enthalten. Das Wählen einer Zeile zeigt, wo sich das Bedienelement befindet. Es führt es nie aus. Auf einem Telefon, wo die Werkzeugleiste eingeklappt ist, öffnet eine Zeile der Werkzeugleiste die Menüzeile, die dasselbe tut.</p><p>Die Adresse der Seite folgt dem gerade gelesenen Eintrag, etwa <code>Looped-Network.php#guide</code>, sodass sie als Link auf diesen Eintrag kopiert werden kann. Das Schließen der Anleitung entfernt ihn. Die Anleitung merkt sich in diesem Browser, ob sie geöffnet war, ihre Position und Größe und ob ihr Inhaltsverzeichnis ausgeblendet ist. Auf einem Telefon beginnt das Inhaltsverzeichnis ausgeblendet.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Auch in {menu}';
$ec_lang['lpn_guide_how_popup']='Eigenschaften öffnet sich, wenn Sie ein Element oder ein Textelement auswählen.';
$ec_lang['lpn_guide_not_shown']='Dieses Bedienelement ist derzeit nicht auf dem Bildschirm zu sehen.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Tabellen';
$ec_lang['lpn_hotkeys_map_heading']='Karte';
$ec_lang['lpn_hotkeys_map_term']='Tastenkürzel der Karte';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 oder Esc</td><td>Auswählen.</td></tr><tr><td>2</td><td>Einen Entnahmeknoten hinzufügen.</td></tr><tr><td>3</td><td>Ein Reservoir hinzufügen.</td></tr><tr><td>4</td><td>Einen Tank hinzufügen.</td></tr><tr><td>5</td><td>Ein Rohr hinzufügen.</td></tr><tr><td>6</td><td>Eine Pumpe hinzufügen.</td></tr><tr><td>7</td><td>Ein Ventil hinzufügen.</td></tr><tr><td>8</td><td>Einen Kunden hinzufügen.</td></tr><tr><td>9</td><td>Text hinzufügen.</td></tr><tr><td>Delete</td><td>Die Auswahl löschen.</td></tr><tr><td>Ctrl+Z</td><td>Die letzte Änderung rückgängig machen.</td></tr><tr><td>+ oder =</td><td>Vergrößern.</td></tr><tr><td>-</td><td>Verkleinern.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Fenster zoomen</strong>: Ziehen Sie ein Rechteck auf der Karte auf, um auf diesen Bereich zu zoomen.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Menüs';
$ec_lang['lpn_hotkeys_menu_term']='Tastenkürzel der Menüs';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Umschalt+Buchstabe</td><td>Öffnet das Menü mit diesem Buchstaben; drücken Sie dann den Buchstaben einer Zeile, um sie zu wählen. Die Buchstaben werden angezeigt, solange Sie die Tastatur benutzen. Auf einem Mac verwenden Sie Strg+Option.</td></tr><tr><td>F10</td><td>Wechselt zur Menüleiste.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Screenshot';
$ec_lang['lpn_hotkeys_snip_term']='Tastenkürzel für Screenshot';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Ausschnitt, während <strong>Screenshot</strong> geöffnet ist.</td></tr><tr><td>E</td><td>Radierer, in der Markierungsansicht.</td></tr><tr><td>Strg+Z, Strg+Y</td><td><strong>Rückgängig</strong> und Wiederholen, in der Markierungsansicht.</td></tr><tr><td>Esc</td><td>Einen Ausschnitt <strong>abbrechen</strong> oder den Radierer verlassen. In der Markierungsansicht schließen, wenn nichts gezeichnet ist.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Hier stimmt etwas nicht?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Ausgeblendet';
$ec_lang['lpn_msglog_unhide']='Anzeigen';
$ec_lang['lpn_status_hidden_tip']='Die ausgeblendete Meldung wieder auf der Karte anzeigen.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Einen Fehler auf dieser Seite melden. Dies öffnet ein Feld, in dem das Problem gewählt, ein Kommentar hinzugefügt und, falls eine Antwort gewünscht ist, eine E-Mail-Adresse eingegeben werden kann. Alle Felder sind optional, und es wird nichts gesendet, bis Sie Senden drücken.';
$ec_lang['lpn_wrong_thanks']='Vielen Dank. Ihre Meldung ist eingegangen.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Vorgefertigte Nachrichten (optional). Es wird nichts gesendet, bevor Sie Senden drücken.';
$ec_lang['lpn_fb_pick_numbers']='Die Zahlen sehen falsch aus';
$ec_lang['lpn_fb_pick_broken']='Etwas hat nicht funktioniert';
$ec_lang['lpn_fb_pick_wording']='Die Formulierung oder Übersetzung ist falsch';
$ec_lang['lpn_fb_pick_confusing']='Das ist verwirrend';
$ec_lang['lpn_fb_comment']='Kommentare (optional)';
$ec_lang['lpn_fb_email']='E-Mail (optional, nur wenn Sie eine Antwort wünschen)';
$ec_lang['lpn_fb_sends']='Was gesendet wird: der Name dieser Seite, die Sprache, die Version der Website, der Code der Meldung auf der Karte, falls vorhanden, und das, was gewählt oder eingegeben wurde. Niemals die Zeichnung oder das Netz. Die E-Mail-Adresse wird nur verwendet, um zu antworten.';
$ec_lang['lpn_fb_send']='Senden';
$ec_lang['lpn_fb_sending']='Wird gesendet…';
$ec_lang['lpn_fb_failed']='Das hat uns nicht erreicht. Ihr Text ist noch vorhanden, Sie können es also erneut versuchen.';
$ec_lang['lpn_fb_bad_email']='Diese E-Mail-Adresse sieht nicht richtig aus. Korrigieren Sie sie, oder lassen Sie das Feld leer.';
$ec_lang['lpn_fb_busy']='In den letzten Minuten sind zu viele Nachrichten eingegangen. Ihr Text ist noch vorhanden, Sie können es also später erneut versuchen.';
$ec_lang['lpn_status_example_opened']='{name} als Kopie geöffnet. Speichern Sie sie mit Datei, Speichern unter.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Diese Seite konnte die Größe des Zeichenbereichs nicht ermitteln, daher zeigt die Karte die letzte Ansicht, die berechnet werden konnte. Durch Ändern der Fenstergröße wird die Messung wiederholt. Besteht das Problem weiterhin, ist die übliche Ursache eine Browsererweiterung, die Seitenmessungen blockiert.';
// Each example's own card text. These live here, and NOT in the examples folder's own JSON, for one
// reason: a string that is not in a lang file is a string no translator will ever see. The manifest
// carries the English as a fallback for an example that has no keys yet, so a new example still
// shows up in English the moment its file is dropped in.
// FLOW UNIT FIRST in each description (Tom, 2026-08-14: "list flow units first for two reasons:
// EPANET and clarity"). EPANET identifies a whole unit system by its flow unit -- its [OPTIONS]
// setting is literally GPM or LPS, never "US" or "SI" -- so a water engineer reads the flow unit as
// the name of the system, and the length units as detail that follows from it.
// **NOT PLAIN EPA Net1 ANY MORE, AND THE TITLE SAYS SO** (Tom, 2026-09-08: *"Net1 plus rule-based
// controls: OK"*). Two `[RULES]` were added to the shipped file so the rule editor can be exercised
// from the gallery; the rules stay, and the name stops claiming to be the sample as EPA ships it.
$ec_lang['lpn_ex_net1_title']='EPANET Net1, Szenarien und Steuerungen, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Vier Szenarien unter Basis, dem Durchschnittstag: Max day (Entnahmefaktor 1,5) und Peak hour (2,25), jeweils mit einem Kindszenario mit Rohrbruch. Ein fiktives EPANET-Beispiel mit Chlor, 1 Reservoir, 1 Tank, 1 Pumpe und zwei regelbasierten Steuerungen. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, Szenarien und Steuerungen, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Vier Szenarien unter Basis, dem Durchschnittstag: Max day (Entnahmefaktor 1,5) und Peak hour (2,25), jeweils mit einem Kindszenario mit Rohrbruch. Ein fiktives EPANET-Beispiel mit Chlor, 1 Reservoir, 1 Tank, 1 Pumpe und zwei regelbasierten Steuerungen. Liter pro Sekunde, mit Metern und Millimetern.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, l/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='Ein EPANET-Beispiel in Branford, Connecticut, umgerechnet aus Gallonen pro Minute, Fuß und Zoll: 35 Entnahmeknoten und 1 Tank, ohne Reservoir, ohne Pumpe und ohne Ventile, etwa 2 km mal 4 km. Fluorid, ein nicht reaktiver Stoff, gelangt an einer Quelle ins Netz. Liter pro Sekunde, mit Metern und Millimetern.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='Ein EPANET-Beispiel in Branford, Connecticut: 35 Entnahmeknoten und 1 Tank, ohne Reservoir, ohne Pumpe und ohne Ventile, etwa 1 Meile mal 2 Meilen. Fluorid, ein nicht reaktiver Stoff, gelangt an einer Quelle ins Netz. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, l/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='Ein EPANET-Beispiel in Novato, Kalifornien, umgerechnet aus Gallonen pro Minute, Fuß und Zoll, mit der Weltkarte dahinter: 92 Entnahmeknoten, 3 Tanks und 2 Reservoire, keine Ventile, etwa 8 km im Quadrat. Eine 24-Stunden-Simulation mit erweitertem Zeitraum, mit einer Quellenverfolgung vom Lake aus. Liter pro Sekunde, mit Metern und Millimetern.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='Ein EPANET-Beispiel in Novato, Kalifornien, mit der Weltkarte dahinter: 92 Entnahmeknoten, 3 Tanks und 2 Reservoire, keine Ventile, etwa 5 Meilen im Quadrat. Eine 24-Stunden-Simulation mit erweitertem Zeitraum, mit einer Quellenverfolgung vom Lake aus. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Hintergrundbild, nicht georeferenziert. 17 Entnahmeknoten, 1 Reservoir und 1 Pumpe. Ein Gewerbestandort, berechnet für Löschwasser zusätzlich zum maximalen Tagesbedarf, zu einem einzelnen Zeitpunkt, über einen Lageplan gezeichnet. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_tool_undo']='Rückgängig';
$ec_lang['lpn_confirm_example']='Dies fügt das Beispiel zu dem bereits vorhandenen Netz hinzu. Fortfahren?';
$ec_lang['lpn_field_diameter']='Durchmesser';
$ec_lang['lpn_demand_tip']='Durchflüsse, die diesem Knoten aus dem Netz entnommen werden. Geben Sie eine negative Zahl ein, um hier Durchfluss in das Netz einzuspeisen.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Werte ({n}) bedeuten jetzt {unit}. Es wurde nichts umgeschrieben.';
$ec_lang['lpn_status_converted']='Werte ({n}) wurden in {unit} umgerechnet.';
// The toolbar's one-control colour-by-value (Task 327). No label of its own: the select's own
// options say what it does, and the toolbar is where space is scarcest.
// Edited by TGH 2026-09-07
// **THE NATURAL ENGLISH GOES ON THE CONTROL; the ultra-simple rendering goes to the translator**
// (Tom, 2026-08-18: *"'Input units' and 'Results units'... both more natural than the ultra simple
// English you used. While I like that you are thinking simple for translators, this should go in
// _syn and the more natural in English."*). That is the routing rule stated on a real case: simple
// English is for when an English reader would stumble, and here one would not.
// **LENGTH ONLY** (Task 693, folded into 696; Tom 2026-09-18: *"when the map unit is lat/lon, this
// unit label is a lie"*). What the coordinates are in is a separate, derived, read-only line below.
$ec_lang['lpn_units_length']='Länge';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Kartenkoordinaten';
$ec_lang['lpn_units_mapcoords_deg']='Grad';
$ec_lang['lpn_units_usft']='US Survey Foot';
$ec_lang['lpn_units_elevhead']='Höhe und Druckhöhe';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Druckverlustgefälle';
$ec_lang['lpn_result_gradient_tip']='Druckverlust geteilt durch die Rohrlänge. Damit lassen sich Rohre unterschiedlicher Länge gegen einen gemeinsamen Grenzwert vergleichen.';
$ec_lang['lpn_result_water_age']='Wasseralter';
$ec_lang['lpn_result_water_age_tip']='Zeit, die das an diesem Punkt ankommende Wasser im System verbracht hat. Wo Durchflüsse zusammentreffen, ist die Zahl der nach Durchfluss gewichtete Durchschnitt der ankommenden Alter. In einem Tank ist es das durchschnittliche Alter des gehaltenen Wassers, weshalb ein Tank mit langsamem Wasserwechsel meist das älteste Wasser im Netz enthält. Es gibt keinen behördlichen Grenzwert, an dem sich die Zahl messen lässt; beurteilen Sie sie anhand der Bedingungen im modellierten System.';
$ec_lang['lpn_result_source_share']='Quellenanteil';
$ec_lang['lpn_result_source_share_tip']='Anteil des an diesem Punkt ankommenden Wassers, der vom Verfolgungsknoten stammt. Das ist es, was die Analyse Quellenverfolgung ausgibt.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Durchschnittliches Wasseralter';
$ec_lang['lpn_result_avg_source_share']='Durchschnittlicher Quellenanteil';
$ec_lang['lpn_result_avg_concentration']='Durchschnittliche Konzentration';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Reibungskoeffizient';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Reaktionsrate';
$ec_lang['lpn_result_status']='Status';
$ec_lang['lpn_result_status_open']='Offen';
$ec_lang['lpn_result_status_closed']='Geschlossen';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Potenzielle Energie des Wassers an diesem Knoten, angegeben als Höhe der Wassersäule. Es ist eine absolute Höhe, während der Druck eine Relativmessung (Manometerdruck) ist.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Wassertiefe';
$ec_lang['lpn_result_depth_tip']='Wassertiefe im Tank zum angezeigten Zeitpunkt, vom Tankboden aus nach oben gemessen: die Druckhöhe minus die Tankhöhe.';
$ec_lang['lpn_result_tank_volume']='Nutzbares Volumen';
$ec_lang['lpn_result_tank_volume_tip']='Wasservolumen oberhalb der niedrigsten Wassertiefe, das bei dieser Tiefe also null ist. Das EPANET-Tankvolumen enthält auch das Wasser unterhalb der niedrigsten Wassertiefe, das weiterhin zu Durchmischung und Wasseralter beiträgt; die Tankhöhe bleibt daher am Tankboden.';
$ec_lang['lpn_result_pressure']='Druck';
$ec_lang['lpn_result_flow']='Durchfluss';
$ec_lang['lpn_result_velocity']='Geschwindigkeit';
$ec_lang['lpn_result_headloss']='Druckverlust';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Nur die Einstellungen dieses Projekts zurücksetzen. Die Zeichnung und andere Projekte bleiben unverändert. Um einen Satz Einstellungen wiederzuverwenden, speichern Sie eine Projektdatei, die nur Einstellungen enthält.';
$ec_lang['lpn_reset_all_tip']='Jedes Projekt, jedes Hintergrundbild, jede Einstellung und die Einheitenwahl löschen und die Seite dann genau so neu laden, wie sie ein Erstbesucher sieht. Dies ist die einzige Rücksetzung, die alles löscht.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Dieser Rechner speichert Projekteinheiten und Eingaben so, wie sie eingegeben wurden, hat Zahlen früher jedoch zur Speicherung in SI umgerechnet. Dieses Projekt wurde vor dieser Änderung gespeichert, seine Zahlen liegen also in SI vor. Sollen sie ein letztes Mal in die aktuellen Einheiten umgerechnet werden? Damit Sie das beurteilen können, hier einige Durchmesser, die umgerechnet würden, mit ihren Werten vorher und nachher:';
$ec_lang['lpn_v2_restore_yes']='Umrechnen';
$ec_lang['lpn_v2_restore_never']='Nein. Nie wieder fragen.';
$ec_lang['lpn_v2_restore_no']='Schließen, damit ich zuerst die aktuellen Einheiten prüfen kann';
$ec_lang['lpn_storage_too_new']='Dieses Projekt wurde mit einer neueren Version der Seite gespeichert und kann hier nicht geöffnet werden.';
// ---- Projects as tabs, files as files (ROADMAP Task 211) ----
// The whole surface below follows one rule: THE ASTERISK DECIDES. A tab wearing an asterisk has
// something that is not in a file, so closing it asks first; a tab without one closes silently. A
// browser project always wears one (it is in no file at all); a file project wears one only while it
// has unsaved changes. Nothing here needs the words "browser project" or "file project" -- those are
// our words for talking about the code, and the user sees only a name, an asterisk, and a file
// extension.
// The menu bar. The MENU holds everything; the TOOLBAR is the high-use subset of it, which is the
// conventional relationship and the reason the duplication between them is correct rather than
// sloppy. Names are the ones every desktop application has used for thirty years -- this is a
// paradigm we are ADOPTING, not inventing, and the point of adopting one is that nobody has to be
// taught it (Tom, 2026-08-04).
$ec_lang['lpn_tool_file']='Datei';
$ec_lang['lpn_menu_edit']='Bearbeiten';
$ec_lang['lpn_menu_insert']='Einfügen';
// **VIEW BECAME MAP** (Tom, 2026-08-27). He had found the terrain-elevation row filed under View
// and said what it cost: *"our menu system is getting confusing and complicated with this under
// View when it really has something to do with mapping, but nothing to do with view."* The menu now
// holds the drawing's frame, the pictures behind it, where on Earth it is, and the elevations read
// off that ground -- and only the first of those is a "view". EPANET files its own Dimensions and
// Backdrop under View and nobody finds that strange, so this is a choice rather than a correction;
// Map is simply more literal, and it is the word Tom picked.
//
// The 26 translations of this key were DELETED with the rename, not carried across: every one of
// them was the word "View" in its own language, and a translated "View" under a key drawn as Map
// would be the one kind of wrong a reader cannot see. Absent is the correct untranslated state.
$ec_lang['lpn_menu_map']='Karte';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Straßenkarte anzeigen';
$ec_lang['lpn_basemap_satellite_show']='Satellitenbilder anzeigen';
$ec_lang['lpn_basemap_topo_show']='Topokarte anzeigen';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='Georeferenziert';
$ec_lang['lpn_xymap']='Lokal';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Konvertieren als…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Kopie von {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Konvertieren als';
$ec_lang['lpn_convas_coordsys_tip']='Das Koordinatensystem, in das die Kopie umgewandelt wird. Weicht es von dem dieses Projekts ab, folgen zwei Platzierungsschritte. Bei einem bereits georeferenzierten Projekt werden beide Schritte ausgefüllt geöffnet und können übernommen oder geändert werden.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Aktuell: {crs}';
$ec_lang['lpn_convas_epsg']='EPSG-Koordinatensystem';
$ec_lang['lpn_convas_epsg_tip']='Wählen Sie ein Koordinatensystem aus dem EPSG-Register. WGS 84 (EPSG:4326), Breite und Länge, ist die vorgeschlagene Wahl. WGS 84 / Pseudo-Mercator (EPSG:3857), allgemein Web Mercator genannt, liefert x und y in Metern, und seine Kartenabstände übersteigen mit wachsendem Abstand vom Äquator die Bodenabstände. Rohrlängen werden in beiden Systemen als Bodenabstände berechnet.';
$ec_lang['lpn_convas_unnamed']='Unbenannte (lokale) Georeferenzierung';
$ec_lang['lpn_convas_unnamed_tip']='Lokale Koordinaten in der Längeneinheit, mit angehefteter Weltkarte.';
$ec_lang['lpn_convas_none_tip']='Lokale Koordinaten in der Längeneinheit, vorerst ohne Weltkarte.';
$ec_lang['lpn_convas_units_tip']='Die Einheiten, in die die Kopie umgewandelt wird.';
$ec_lang['lpn_convas_round']='Umgewandelte Werte runden';
$ec_lang['lpn_convas_round_tip']='Die Schrittweite, auf die gerundet wird; sie gilt nur für die Zahlen, die diese Umwandlung neu schreibt. Werte, deren Einheit sich nicht ändert, bleiben unverändert.';
$ec_lang['lpn_convas_round_none']='Nicht runden';
$ec_lang['lpn_convas_round_flow']='Entnahme und Durchfluss';
$ec_lang['lpn_convas_label_col']='Suffix';
$ec_lang['lpn_convas_label_tip']='Text, der bei den Kartenbeschriftungen der Kopie nach diesem Wert angehängt wird, etwa „ mm“ oder „ gpm“. Wird aus der oben gewählten Einheit vorausgefüllt; leeren für kein Suffix.';
$ec_lang['lpn_convas_oneway']='Ein Zurückkonvertieren ist eine zweite Umwandlung, kein Rückgängig. Eine Zahl, die umgewandelt und zurückumgewandelt wird, kehrt möglicherweise nicht genau zu dem zurück, was eingegeben wurde.';
$ec_lang['lpn_convas_ok']='Umwandeln';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} ist eines der wenigen aufgeführten Koordinatensysteme ohne verwendbare Projektionsangaben, daher kann nicht zu oder von ihm umgewandelt werden. Es wurde nichts umgewandelt.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='Die umgewandelte Kopie ist {name}. Das ursprüngliche Projekt ist unverändert.';
$ec_lang['lpn_convas_cancelled']='Es wurde nichts umgewandelt. Die Kopie wird geschlossen, und das ursprüngliche Projekt ist unverändert.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Dieses Projekt in einen neuen Tab kopieren und die Kopie in das gewählte Koordinatensystem und die gewählten Einheiten umwandeln. Ändert sich das Koordinatensystem, führt ein Assistent zunächst durch das ungefähre Zoomen der Karte hinter dem Netz und dann durch das genauere Skalieren und Drehen des Netzes auf der Karte. Dieses Projekt bleibt unverändert. Um zu georeferenzieren, ohne etwas umzuwandeln, verwenden Sie stattdessen Karte, Weltkarte, Anheften.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Dieses Projekt ist bereits georeferenziert, das Netz liegt also schon auf der Karte, und nichts wurde verschoben. Prüfen Sie, ob es an der richtigen Stelle liegt, und drücken Sie dann die Schaltfläche Modell hier platzieren und die Schaltfläche Diese Platzierung übernehmen.';
$ec_lang['lpn_georef_intro']='Das Platzieren des Modells erfolgt in zwei Schritten. Schritt 1 ist ungefähr: Das Modell bleibt auf dem Bildschirm fest, während Sie die Karte dahinter verschieben und zoomen, bis der Standort ungefähr im richtigen Maßstab unter dem Modell liegt. Dieser Schritt enthält keine Drehung. Schritt 2 ist genau: Ziehen, skalieren und drehen Sie das Modell selbst. Das Projekt beginnt auf einer Karte der ganzen Welt, suchen Sie also zuerst den Standort und drücken Sie dann die Schaltfläche Modell hier platzieren.';
$ec_lang['lpn_georef_adjust']='Das Modell ist jetzt an der Karte angebracht und bewegt sich daher mit der Karte. Ziehen Sie das Modell, um es zu verschieben, ziehen Sie an einer Ecke, um die Größe zu ändern, oder ziehen Sie am runden Griff über dem Modell, um es zu drehen. Oder geben Sie unten die Bodenentfernung und den Drehwinkel ein.';
$ec_lang['lpn_georef_step1']='Schritt 1 von 2 — schnell';
$ec_lang['lpn_georef_step2']='Schritt 2 von 2 — genau';
$ec_lang['lpn_georef_step1_hint']='Das Projekt bleibt auf dem Bildschirm fest. Verschieben und zoomen Sie die Karte darunter, bis sie ungefähr den richtigen Ort im ungefähr richtigen Maßstab zeigt, und drücken Sie dann die Schaltfläche Modell hier platzieren.';
$ec_lang['lpn_georef_detach']='Wieder aufnehmen';
$ec_lang['lpn_georef_size_prompt']='Wie breit ist das Projekt ungefähr, von Ost nach West?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Entnahmeknoten und Rohre verketten: Geben Sie einen Punkt auf der Karte an, um einen Entnahmeknoten hinzuzufügen, und geben Sie dann jeden weiteren Punkt an, um ein Rohr und einen Entnahmeknoten hinzuzufügen. Geben Sie einen vorhandenen Knoten an, um von ihm aus fortzufahren. Drücken Sie Esc, um die Kette zu beenden.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Figur';
$ec_lang['lpn_tool_add_shape_tip']='Eine Figur auf der Karte zeichnen: einen Punkt, eine Polylinie oder ein Polygon. Eine Figur ist eine Anmerkung und gehört nicht zum Netz. Geben Sie jeden Punkt an, und geben Sie dann den letzten Punkt erneut an, drücken Sie Enter oder klicken Sie mit der rechten Maustaste, um abzuschließen. Geben Sie den ersten Punkt erneut an, um die Figur zu einem Polygon zu schließen.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Bereichsauswahl mit Fenster, Lasso oder Polygon.';
$ec_lang['lpn_area_selected']='{n} ausgewählt.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='In diesem Bereich wurde nichts gefunden.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Rohrstützpunkte hinzufügen und entfernen. Geben Sie einen Punkt auf einem Rohr an, um einen Stützpunkt hinzuzufügen, wählen Sie einen Stützpunkt aus, um ihn zu entfernen, und ziehen Sie einen Stützpunkt, um ihn zu verschieben. Ein Stützpunkt ändert die automatische Länge, fügt aber keine Einzelverluste (örtliche Verluste) hinzu und ändert sie nicht.';
$ec_lang['lpn_tool_undo_tip']='Länge des Rückgängig-Verlaufs = 20 Aktionen';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Das gesamte Netz in das Kartenfenster einpassen. Um stattdessen auf ein aufgezogenes Rechteck zu zoomen, drücken Sie W oder wählen das kleine Dreieck in der Ecke der Werkzeugleistenschaltfläche Alles anzeigen aus. Siehe auch die Zoomsteuerung oben rechts auf der Karte.';
$ec_lang['lpn_tool_zoom_selection_tip']='Die Karte so zoomen, dass die ausgewählten Elemente das Kartenfenster ausfüllen. Wählen Sie zuerst ein oder mehrere Elemente aus.';
$ec_lang['lpn_tool_zoom_window_tip']='Geben Sie Ecken an, oder ziehen Sie ein Rechteck auf. Erneut drücken für Alles anzeigen.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Einfaches oder komplexes Suchen und Ersetzen';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Legende der Symbolleiste';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Sichtbarkeit';
$ec_lang['lpn_color_legend_open_tip']='Drücken, um die Farbeinstellungen zu öffnen und diese Farben zu ändern.';
$ec_lang['lpn_color_node_field']='Knoten einfärben nach';
$ec_lang['lpn_color_link_field']='Verbindungen einfärben nach';
$ec_lang['lpn_color_ramp_sequential']='Sequenziell';
$ec_lang['lpn_color_ramp_diverging']='Divergierend';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Anzahl der Bereiche';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Bereichszuordnung';
$ec_lang['lpn_color_ranges_note']='Die untenstehenden Grenzen sind, einmal festgelegt, fest; sie folgen den Ergebnissen nicht, wenn diese sich ändern. Die Wahl einer Klassifizierungsmethode für die Daten oben setzt die Grenzen anhand des aktuellen Systemzustands. Wenn Sie einen Wert von Hand ändern, wird die Methode oben zu Manuell.';
$ec_lang['lpn_color_criterion_note']='Diese Methode entnimmt ihre Grenzen einer Bemessungsnorm, daher ist die Anzahl der Farben festgelegt, solange diese Methode gewählt ist.';
$ec_lang['lpn_color_break_number']='Eine Grenze muss eine Zahl sein. Die Karte bleibt unverändert.';
$ec_lang['lpn_color_break_order']='Jede Grenze muss größer sein als die vorherige. Die Karte bleibt unverändert.';
$ec_lang['lpn_color_break_count']='Es muss eine Grenze weniger geben als die Anzahl der Farben. Die Karte bleibt unverändert.';
$ec_lang['lpn_color_ramp_qualitative']='Qualitativ';
$ec_lang['lpn_color_ramp_rainbow']='Regenbogen';
$ec_lang['lpn_color_ramp_rainbow_eg']='entspricht EPANET';
$ec_lang['lpn_color_example_material']='Material';
$ec_lang['lpn_color_ramp_ylgnbu']='Gelb nach Blau';
$ec_lang['lpn_color_ramp_rdylbu']='Rot nach Blau, über Gelb';
$ec_lang['lpn_georef_drop']='Modell hier platzieren';
$ec_lang['lpn_georef_finish']='Diese Platzierung übernehmen';
$ec_lang['lpn_georef_scale']='Bodenentfernung je Zeicheneinheit';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Automatisch berechnet. Zum Ändern bearbeiten. Geben Sie 1 ein, um die Dateikoordinaten unverändert als Bodenentfernung zu verwenden, zum Beispiel bei einer Datei ohne Koordinatensystem.';
$ec_lang['lpn_georef_rotation']='Drehung gegen den Uhrzeigersinn (Grad)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Drehung des gesamten Modells gegen den Uhrzeigersinn, um es am neuen Koordinatensystem auszurichten.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Das Modell an dieser Stelle auf der Karte platzieren? Elemente können danach weiterhin einzeln gezogen werden. Mit dem Fortfahren werden alle Koordinaten auf einmal umgerechnet. Um die alten Koordinaten zurückzubekommen, schließen Sie dieses Projekt, ohne zu speichern, und öffnen Sie das ursprüngliche Projekt.';
$ec_lang['lpn_georef_done']='Dieses Projekt verwendet jetzt das neue Koordinatensystem. Sie können weiterhin Elemente ziehen, die noch nachjustiert werden müssen.';
$ec_lang['lpn_georef_backdrop_unrotated']='Das Hintergrundbild wurde mit dem Modell verschoben und skaliert, konnte aber nicht gedreht werden. Verwenden Sie Karte, Hintergrundbild, Verschieben, um es auszurichten.';
$ec_lang['lpn_georef_empty']='Diese Datei enthält kein Netz, daher gibt es nichts zu platzieren.';
$ec_lang['lpn_georef_unavailable']='Das Platzierungswerkzeug wurde nicht geladen. Laden Sie die Seite neu und versuchen Sie es erneut.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Schließen Sie die Umwandlung mit der Schaltfläche „Diese Platzierung übernehmen“ ab, oder drücken Sie Abbrechen, bevor Sie das Projekt wechseln. Die Platzierung gilt nur für dieses Projekt.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Schließen Sie die Platzierung mit der Schaltfläche „Diese Platzierung übernehmen“ ab, oder drücken Sie Abbrechen, bevor Sie speichern. Das Projekt wird noch platziert, daher entspricht das, was auf dem Bildschirm zu sehen ist, noch nicht dem, was in die Datei geschrieben würde.';
$ec_lang['lpn_goto_menu']='Zu einer Breite und Länge gehen…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Breite und Länge, in dieser Reihenfolge';
$ec_lang['lpn_goto_bad']='Das ist nicht eine Breite und eine Länge. Versuchen Sie 38 -122, mit einem Leerzeichen dazwischen.';
$ec_lang['lpn_georef_goto']='Gehe zu…';
$ec_lang['lpn_georef_twopt']='Zwei bekannte Punkte verwenden';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Das Modell genau platzieren, wenn die tatsächliche Breite und Länge zweier Punkte der Zeichnung bekannt sind. Geben Sie einen davon an, geben Sie seine Breite und Länge ein und verfahren Sie dann ebenso mit einem zweiten Punkt. Lage, Maßstab und Drehung werden aus diesen beiden Punkten berechnet. Erneut drücken oder Esc drücken, um abzubrechen.';
$ec_lang['lpn_georef_twopt_pick1']='Geben Sie einen Punkt Ihrer Zeichnung an, dessen Breite und Länge Sie kennen.';
$ec_lang['lpn_georef_twopt_pick2']='Geben Sie nun einen zweiten bekannten Punkt an, möglichst weit vom ersten entfernt.';
$ec_lang['lpn_georef_twopt_same']='Das ist der Punkt, den Sie zuerst gewählt haben. Wählen Sie einen anderen.';
$ec_lang['lpn_georef_twopt_done']='Das Modell liegt jetzt auf den beiden eingegebenen Punkten. Prüfen Sie es, und drücken Sie dann die Schaltfläche Diese Platzierung übernehmen.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Unteres Panel';
$ec_lang['lpn_pane_toggle_tip']='Das Feld unter der Karte ein- oder ausblenden. Es enthält eine Tabelle für jede Art von Element sowie Diagramme.';
$ec_lang['lpn_pane_resize']='Ziehen, um das Panel höher oder niedriger zu machen';
$ec_lang['lpn_pane_tab_junctions']='Entnahmeknoten';
$ec_lang['lpn_pane_tab_reservoirs']='Reservoire';
$ec_lang['lpn_pane_tab_tanks']='Tanks';
$ec_lang['lpn_pane_tab_pipes']='Rohre';
$ec_lang['lpn_pane_tab_pumps']='Pumpen';
$ec_lang['lpn_pane_tab_valves']='Ventile';
$ec_lang['lpn_pane_tab_tip']='Elemente wie in einer Tabellenkalkulation als Tabelle bearbeiten. Ergebnisspalten können nicht bearbeitet werden. Tastenkürzel siehe Hilfe, Hinweise.';
$ec_lang['lpn_pane_popout']='In einem Feld öffnen';
$ec_lang['lpn_pane_none']='Dieses Netz hat davon noch keine.';
// **A PERSISTENT NOTE, NOT A HOVER TIP** (Tom, 2026-09-08, asking for wording "to the effect that
// 'This table is intended to be ready for asset entry and creation by pasting from a spreadsheet'").
// His own sentence would be FALSE today: panePasteAt() fills rows that already exist and cannot
// create one, so the shipped sentence says what the table does. It also gets its own key rather than
// joining lpn_pane_none, which six Library sections share and which create rows by an Add button.
// **It names Help and no row under it** (Tom, 2026-09-08, ruling on the shipped wording): there
// are two Help buttons, so "Help, Fix something" reads as a path a reader cannot follow from where
// they are standing. Naming the menu alone is the part that is true from both of them.
// What the two alignment cells say for a Text that is attached to an asset. It is a STATE, not a
// value: an attached text takes its alignment from the side of the leader it sits on, so the stored
// centre/middle is not the answer and showing it read as a control that had stopped working. The
// cell carries lpn_field_text_attached_tip, which is the property popup's own sentence for the same
// rule.
$ec_lang['lpn_pane_text_attached']='Verknüpft';
$ec_lang['lpn_pane_not_used']='Nicht verwendet';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Gefiltert nach {q}. Zeigt {n} von {all}.';
$ec_lang['lpn_pane_filter_clear']='Alle anzeigen';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Zeilen, die nicht mehr passen: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Nichts in dieser Tabelle entspricht dem Filter.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Nur Auswahl. {n} von {all} werden angezeigt.';
$ec_lang['lpn_pane_filter_sel_and']='Gefiltert nach {q} und nur Auswahl. {n} von {all} werden angezeigt.';
$ec_lang['lpn_pane_filter_sel_none']='Keines der ausgewählten Elemente befindet sich in dieser Tabelle.';
$ec_lang['lpn_pane_sel_only']='Nur Auswahl';
$ec_lang['lpn_pane_sel_only_none']='Es sind keine Elemente ausgewählt. Wählen Sie zuerst Elemente auf der Karte aus.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Szenarien anzeigen';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Nur Überschreibungen';
$ec_lang['lpn_pane_scn_cur_only']='Nur aktuelles Szenario';
$ec_lang['lpn_pane_inactive_show']='Inaktive Topologie einbeziehen';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. {n} von {all} werden angezeigt.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Untergeordnete Überschreibungen löschen (insgesamt {n})?';
$ec_lang['lpn_ovm_child_tip']='Untergeordnete Szenarien überschreiben diesen Wert (insgesamt {n}). Klicken, um ihre Überschreibungen zu löschen.';
$ec_lang['lpn_ovm_dot_clear']='Klicken, um sie zu löschen.';
$ec_lang['lpn_ovm_dot_set']='Geerbt. Klicken, um daraus eine Überschreibung in diesem Szenario mit dem angezeigten Wert zu machen.';
$ec_lang['lpn_pane_clear_override']='Überschreibung löschen';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} Alt.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Zoomen & auswählen';
$ec_lang['lpn_goto_on_map']='Auf der Karte anzeigen';
$ec_lang['lpn_pane_select_on_map']='Auf der Karte auswählen';
$ec_lang['lpn_pane_unselect_on_map']='Auswahl auf der Karte aufheben';
$ec_lang['lpn_pane_print']='Tabelle drucken';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Mit Spaltenüberschriften kopieren';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Als {format} exportieren';
$ec_lang['lpn_export_table_current']='Aktuell';
$ec_lang['lpn_export_table_all']='Alle';
$ec_lang['lpn_export_table_go']='Exportieren';
$ec_lang['lpn_export_table_scn_note']='Ergebnisse werden nur für das zuletzt berechnete Szenario exportiert.';

// **HIDE MAP READOUTS IS RETIRED, 2026-09-22** (Tom: "Hide map readouts was a print prep command.
// But it isn't very useful any more. Let's remove it."). lpn_clean_map, lpn_clean_map_off and
// lpn_clean_map_tip were deleted with the row; nothing else read them. lpn_clean_map and
// lpn_clean_map_tip are back since Task 805 for a DIFFERENT command (it hides controls, not readouts).
// THE PROJECT MENU (ROADMAP Task 467). Tom, 2026-08-20: "Maybe we can have a Project menu with
// Settings, Library, and Report under it?" Its rows borrow the names they already have --
// lpn_tool_settings, lpn_library_menu, lpn_time_run_report -- so a door cannot drift from the thing
// it opens. EPANET and epanet-js both say "project" for a network and its settings; "model" was the
// alternative and Tom kept Project.
// ROADMAP Task 523, Tom 2026-08-24. **The KEY is still lpn_menu_project and that is deliberate** --
// renaming it would drag the DOM id, two browser-pass specs and 27 lang files along for no
// user-visible gain, and `lpn_menu_project` is still what the menu bar's own element is called.
//
// "Water", not "Project": Project is a hair's breadth from File, and this menu is not about the
// document at all -- it is the business logic, and the business is water. It is also the one entry
// on the bar this page invents (File / Edit / Insert / View / Help are conventions that only pay
// while they are the conventions everyone knows), so it is the only one a rename costs nothing in
// familiarity. And it keeps EPANET's vocabulary off our surfaces, which is a standing rule here.
//
// NOT to be confused with `lpn_tab_menu` ('Project menu'), which really IS about the document and
// correctly keeps the word. Those two wearing one label was half the problem.
$ec_lang['lpn_menu_project']='Wasser';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Alles, was speziell die Modellierung von Wassernetzen betrifft (außer den Abspielsteuerungen der Animation)';
$ec_lang['lpn_tables_menu']='Tabellen';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Typ ändern';
$ec_lang['lpn_morph_tip']='Die ausgewählten Knoten in Entnahmeknoten, Reservoire oder Tanks bzw. die ausgewählten Verbindungen in Rohre, Pumpen oder Ventile ändern. Jedes behält seine ID, seine Position, seine Anschlüsse und jeden Wert, den auch der neue Typ hat. In Basis wird das Element selbst geändert, und geht dabei ein Wert verloren, erfolgt zuerst eine Rückfrage. In jedem anderen Szenario ist der neue Typ nur in diesem Szenario eine Überschreibung, und die Werte, die nur der neue Typ hat, beginnen mit den Werten aus Einstellungen > Elemente > Startwerte.';
$ec_lang['lpn_morph_ok']='Ändern';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Ein Knoten kann nur in einen anderen Knotentyp und eine Verbindung nur in einen anderen Verbindungstyp geändert werden. Nicht geändert: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Der Typ dieses Elements in diesem Szenario, festgelegt durch Typ ändern. Die Überschreibung löschen, um den Typ des übergeordneten Szenarios zu verwenden.';
$ec_lang['lpn_change_type_lost']='Diese Werte gehen verloren:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Jede Zeile: ID: die Eigenschaft und der Wert, die verloren gingen';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, im Szenario {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, in Alternative {alternative}';
$ec_lang['lpn_change_type_more']='Und {n} weitere.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Bei diesen bleibt der Wasserspiegel erhalten. Die Druckhöhe eines Reservoirs ist die Höhe des Tanks plus seine Wassertiefe, und die Wassertiefe eines Tanks ist die Druckhöhe des Reservoirs minus seine Höhe:';
$ec_lang['lpn_change_type_meaning']='Diese Steuerungen und Regeln prüfen einen Knoten, der geändert wird, und lesen ihn anders: Ein Entnahmeknoten wird anhand seines Drucks geprüft, ein Tank oder ein Reservoir anhand seines Wasserstands.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Diese Werte sind neu und wie bei einem neu gezeichneten Element festgelegt:';
$ec_lang['lpn_change_type_no_curve']='{id}: Keine Pumpenkennlinie, daher fügt die Pumpe keine Druckhöhe hinzu, bis eine gewählt wird, und ein .inp-Export schreibt sie als Rohr';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, im Szenario {scenario}, wird zu {new}';
$ec_lang['lpn_change_type_customers']='Nur ein Rohr versorgt Kunden, daher werden diese Kunden stattdessen mit dem in Klammern angegebenen Knoten verbunden, auf den ihre Entnahme bereits angewendet wird. Sie bleiben dort, wo sie gezeichnet sind, und ihre Entnahme bleibt unverändert:';
$ec_lang['lpn_change_type_setting']='Diese Steuerungen und Regeln setzen oder prüfen die Einstellung einer Verbindung, die geändert wird. Eine Einstellung ist an einem Rohr, einer Pumpe und einem Ventil jeweils eine andere Größe, daher werden diese sie anders lesen:';
$ec_lang['lpn_change_type_rules']='Diese Regelzeilen benennen eine Verbindung nach ihrer Art und benennen stattdessen ihre neue Art:';
$ec_lang['lpn_tables_menu_tip']='Elemente in Tabellen im unteren Bereich anzeigen und bearbeiten.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Führt die Simulation aus. Nicht erforderlich, solange „Automatisch neu berechnen“ unter Einstellungen, Berechnung, Löser aktiviert ist. Ist es deaktiviert, erscheint in der Werkzeugleiste die Schaltfläche Berechnen.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Automatisch neu berechnen';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Ausschalten, wenn die Neuberechnung zu langsam ist. Solange dies eingeschaltet ist, ist die Schaltfläche Berechnen ausgeblendet.';
// **AN EDIT SAYS NOTHING AT ALL WHEN THE SWITCH IS OFF** (Tom, 2026-09-19: *"Recalc off Old
// values: Leave in place stale. Don't clear. Trust the user."*). `lpn_manual_results_cleared`
// stood here for part of one day and is DELETED, English-only, never translated: it announced a
// clearing that no longer happens. With the box unticked an edit leaves the last answers exactly
// where they are and says nothing about them, because whether they are still worth reading is
// the user's judgement and not this page's. Do not write a replacement -- a grey-out or a
// "stale" marker is the same decision in quieter clothes.
// Says what it MEASURED and where the switch is, in that order. The number first, because a person
// who has just waited a second already knows something is slow and wants it confirmed, not
// explained. {secs} is one decimal.
$ec_lang['lpn_time_run_slow']='Die Berechnung dieses Netzes hat {secs} s gedauert, und „Automatisch neu berechnen“ ist aktiviert, sodass nach jeder Änderung neu berechnet wird. Um das zu stoppen und die Schaltfläche Berechnen anzuzeigen, deaktivieren Sie „Automatisch neu berechnen“ unter Einstellungen, Berechnung, Löser.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Hilfe';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Screenshot-Galerie';
$ec_lang['lpn_help_walkthroughs']='Anleitungen';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Netz löschen';
$ec_lang['lpn_confirm_delete_network']='Jeden Knoten, jedes Rohr und jede Textbeschriftung in diesem Projekt löschen? Das Hintergrundbild, der Projektname und Ihre Einstellungen bleiben erhalten.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Suchen und ersetzen';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Eigenschaften kopieren';
$ec_lang['lpn_copy_props_done']='Eigenschaften von {id} kopiert.';
$ec_lang['lpn_copy_props_no_overrides']='Keine Überschreibungen zum Kopieren.';
$ec_lang['lpn_copy_props_done_ov']='Überschreibungen von {id} in diesem Szenario kopiert.';
$ec_lang['lpn_paste_alt_created']='Alternative {name} der Kategorie {category} für dieses Szenario angelegt.';
$ec_lang['lpn_paste_props_menu']='Eigenschaften in Auswahl einfügen';
$ec_lang['lpn_paste_props_off_none']='Es ist nichts kopiert. Klicken Sie mit der rechten Maustaste oder halten Sie ein Element gedrückt und wählen Sie Eigenschaften kopieren.';
$ec_lang['lpn_paste_props_off_select']='Wählen Sie die Elemente aus, in die eingefügt werden soll, und wählen Sie dann Eigenschaften in Auswahl einfügen.';
$ec_lang['lpn_paste_props_off_kind']='Kein ausgewähltes Element kann die kopierten Eigenschaften übernehmen.';
$ec_lang['lpn_tsb_menu']='Zeitreihendiagramm';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Text bearbeiten';
$ec_lang['lpn_ctx_reset_position']='Position zurücksetzen';
$ec_lang['lpn_ctx_reset_position_off_tip']='Nur eine Beschriftung oder ein verknüpfter Text, der von seiner eigenen Position weggezogen wurde, kann zurückgesetzt werden.';
$ec_lang['lpn_tsb_off_tip']='Braucht Ergebnisse einer Simulation mit erweitertem Zeitraum. Legen Sie unter Einstellungen, Berechnung, Zeit eine Gesamtlaufzeit fest und berechnen Sie.';
$ec_lang['lpn_tsb_close']='Diagramm schließen';
$ec_lang['lpn_tsb_resize']='Zum Ändern der Größe ziehen';
$ec_lang['lpn_tsb_quantity']='Darzustellende Größe';
$ec_lang['lpn_tsb_max']='Schließen Sie ein Diagramm, bevor Sie ein weiteres öffnen. Bis zu {n} bleiben geöffnet.';
$ec_lang['lpn_paste_done_one']='Eigenschaften von {id} in {to} eingefügt. Geänderte Werte: {n}.';
$ec_lang['lpn_paste_done_many']='Eigenschaften von {id} in {m} Elemente eingefügt. Geänderte Werte: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Nicht eingefügt: {n} (die Entnahme ist eine Liste von Kategorien).';
$ec_lang['lpn_paste_skip_valve']='Nicht eingefügt: {n} (die Ventiltypen unterscheiden sich).';
$ec_lang['lpn_find_title']='Suchen und ersetzen';
$ec_lang['lpn_find_scope']='Wonach gesucht wird';
$ec_lang['lpn_find_scope_all']='Alles';
$ec_lang['lpn_find_scope_source']='Quelle';
$ec_lang['lpn_find_source_no_chemical']='Es wird keine Chemikalie verfolgt, daher hat kein Knoten eine Quelle.';
$ec_lang['lpn_find_property']='Eigenschaft';
$ec_lang['lpn_find_condition']='Bedingung';
$ec_lang['lpn_find_value']='Wert';
$ec_lang['lpn_find_btn']='Suchen';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='In aktueller Tabelle filtern';
$ec_lang['lpn_find_filter_tip']='Nur die Zeilen anzeigen, die dem oben unter Wonach gesucht wird Eingegebenen entsprechen, in jeder durchsuchten Tabelle.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} von {all}';
$ec_lang['lpn_find_filter_summary']='Gefiltert nach {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Diese Abfrage trifft auf keine Tabelle zu.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='enthält';
$ec_lang['lpn_find_op_equals']='gleich';
$ec_lang['lpn_find_op_gt']='größer als';
$ec_lang['lpn_find_op_lt']='kleiner als';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='leer';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} gefunden. Wählen Sie eines aus, um dorthin zu wechseln.';
$ec_lang['lpn_find_shift_hint']='Shift+Klick zum Umschalten: fügt es der Auswahl hinzu, wenn es dort noch nicht enthalten ist, oder entfernt es, wenn es bereits enthalten ist.';
$ec_lang['lpn_find_none']='Keine Übereinstimmung.';
// The two extremes, as conditions on the same footing as "above" -- the Value box holds how
// many. "Top"/"Bottom" were changed to "Highest"/"Lowest" in Task 438 Wave 0, because on a MAP the
// top is an edge, and lowercased with the count moved in FRONT on 2026-08-26 -- both Tom's ("'n
// highest' and 'n lowest' will be better"). Every other operator is lowercase so the three
// pull-downs read as one sentence left to right, and "{n} highest" is the English for what the box
// holds where "highest {n}" asks the reader to work out that the number is a count and not a rank.
//
// **{n} IS A REAL PLACEHOLDER, AND THIS ONE STRING SERVES BOTH THE PULL-DOWN AND THE QUERY LINE**
// (Tom, 2026-08-27: *"What needs to match are the selector and the string, both per the lang
// file."*). The pull-down prints the letter n in the slot, because the number is not chosen yet;
// the query line above the Find button prints the count the search will actually use, so it reads
// "Pipe.Velocity 10 highest". Keep the placeholder: the query PARSER is built from this same value
// and reads a number wherever {n} stands, so a translation that dropped it would take the count
// off the line as well.
$ec_lang['lpn_find_op_top']='Höchste {n}';
$ec_lang['lpn_find_op_bottom']='Niedrigste {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Geben Sie ein, wonach gesucht werden soll.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Konnektivität';
$ec_lang['lpn_find_prop_demand_desc']='Beschreibung der Entnahmekategorie';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='ohne Verbindungen am Knoten';
$ec_lang['lpn_find_op_conn_noopen']='ohne offene Verbindungen am Knoten';
$ec_lang['lpn_find_op_conn_nolinksource']='ohne Verbindungsweg zu einer Quelle';
$ec_lang['lpn_find_op_conn_noopensource']='ohne offenen Weg zu einer Quelle';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Jeder Knoten ist verbunden.';
$ec_lang['lpn_find_conn_no_fixed']='Dieses Netz hat weder Reservoir noch Tank, es gibt also keine Quelle zu erreichen. Es können nur ohne Verbindungen am Knoten und ohne offene Verbindungen am Knoten gesucht werden.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='Die angegebene Suche als Textabfrage. Eine Änderung der Abfrage aktualisiert die Felder oben.';
$ec_lang['lpn_find_query_label']='Abfrage';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Bedingungen mit UND, ODER und () verbinden';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='UND';
$ec_lang['lpn_find_q_or']='ODER';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Die Felder können die untenstehende Abfrage nicht abbilden, daher sind sie ausgeblendet.';
$ec_lang['lpn_find_q_restore']='Stattdessen die Felder verwenden';
$ec_lang['lpn_replace_q_bad']='Diese Abfrage kann nicht verstanden werden, daher kann nichts geändert werden. Beheben Sie das zuerst oben.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(bei Zeichen {n})';
$ec_lang['lpn_find_q_err_empty']='Die Abfrage ist leer, daher wird nichts gesucht.';
$ec_lang['lpn_find_q_err_scope']='Es gibt nichts namens {w} zu durchsuchen. Versuchen Sie eines von: {list}';
$ec_lang['lpn_find_q_err_dot']='Setzen Sie einen Punkt zwischen das Gesuchte und seine Eigenschaft, wie Entnahmeknoten.ID';
$ec_lang['lpn_find_q_err_prop']='Keine Eigenschaft von {scope}: {w}. Versuchen Sie eine von: {list}';
$ec_lang['lpn_find_q_err_op']='Keine Bedingung für {prop}: {w}. Versuchen Sie eine von: {list}';
$ec_lang['lpn_find_q_err_value']='Diese Bedingung braucht danach einen Wert: {op}';
$ec_lang['lpn_find_q_err_quote']='Setzen Sie Anführungszeichen um einen Textwert: {w} ist keine Zahl.';
$ec_lang['lpn_find_q_err_quote_end']='Dieser Text in Anführungszeichen hat kein schließendes Anführungszeichen.';
$ec_lang['lpn_find_q_err_close']='Diese Klammer ( wurde geöffnet und nie geschlossen.';
$ec_lang['lpn_find_q_err_open']='Diese Klammer ) schließt nichts.';
$ec_lang['lpn_find_q_err_end']='Danach wurde nichts erwartet. Verbinden Sie zwei Suchen mit {and} oder {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Gefundenes ändern';
$ec_lang['lpn_replace_prop']='Zu ändernde Eigenschaft';
$ec_lang['lpn_replace_value']='Neuer Wert';
$ec_lang['lpn_replace_source']='Quelle des neuen Werts';
$ec_lang['lpn_replace_asked']='Angeforderte Höhen für Knoten ({n}). Die Ergebnisse erscheinen, sobald sie eingehen.';
$ec_lang['lpn_replace_btn']='Ersetzen';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Elemente ändern ({n})?';
$ec_lang['lpn_replace_apply']='Ändern';
$ec_lang['lpn_replace_done']='Geänderte Elemente: {n}. Dies kann in einem Schritt rückgängig gemacht werden.';
$ec_lang['lpn_replace_none']='Nichts würde sich ändern.';
$ec_lang['lpn_replace_no_value']='Geben Sie den neuen Wert ein.';
$ec_lang['lpn_replace_scope']='Wählen Sie oben eine Elementart aus. Ersetzen ändert Werte nur bei dieser Art.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Profil';
$ec_lang['lpn_graphs_menu']='Graphen';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Profil entlang eines Wegs';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Wählen Sie den Knoten aus, an dem der Weg beginnt.';
$ec_lang['lpn_profile_draw_more']='Bewegen Sie den Zeiger über die Karte, um den Weg zu sehen. Wählen Sie einen Knoten aus, um ihn hinzuzufügen. Doppelklicken Sie zum Abschließen. Esc bricht ab.';
$ec_lang['lpn_profile_draw_blocked']='Keine Route von {a} nach {b}. Wählen Sie einen anderen Start- oder Endknoten aus.';
$ec_lang['lpn_profile_tap_start']='Wählen Sie den Knoten aus, an dem der Weg beginnt.';
$ec_lang['lpn_profile_tap_more']='Wählen Sie einen Knoten aus, um den Weg zu sehen. Zum Hinzufügen gedrückt halten. Zum Abschließen doppelt tippen. Drücken Sie erneut auf Profil, um abzubrechen.';
$ec_lang['lpn_profile_say_idle']='Drücken Sie erneut auf Profil, um einen neuen Weg auf der Karte auszuwählen.';
$ec_lang['lpn_profile_none']='Noch kein Weg. Drücken Sie erneut auf Profil, um einen auf der Karte auszuwählen.';
$ec_lang['lpn_profile_choose']='Wählen Sie einen Startknoten und einen Endknoten aus.';
$ec_lang['lpn_profile_no_path']='Diese beiden Knoten sind durch keine Route verbunden.';
$ec_lang['lpn_profile_no_solve']='Noch keine Ergebnisse, daher wird nur die Geländelinie gezeichnet.';
$ec_lang['lpn_profile_summary']='Knoten: {n}, Länge: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Entfernung entlang der Route ({u})';
$ec_lang['lpn_profile_axis_elev']='Höhe und Druckhöhe ({u})';
$ec_lang['lpn_profile_ground']='Geländeoberfläche';
$ec_lang['lpn_profile_hgl']='Druckhöhenlinie';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Bearbeiten';
$ec_lang['lpn_profile_edit_tip']='Ändert ein Ende des Wegs oder entfernt einen Knoten daraus, ohne den ganzen Weg neu zu zeichnen.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Ziehen Sie einen beliebigen Punkt des Wegs, um ihn zu verschieben. Wählen Sie einen hinzugefügten Punkt aus, um ihn zu entfernen.';
$ec_lang['lpn_profile_edit_tap']='Ziehen Sie einen beliebigen Punkt des Wegs, um ihn zu verschieben. Wählen Sie einen hinzugefügten Punkt aus, um ihn zu entfernen.';
$ec_lang['lpn_profile_edit_nowhere']='Ein Punkt des Wegs muss ein Knoten sein. Der Weg bleibt unverändert.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Gespeicherte Wege';
$ec_lang['lpn_profile_new']='Neuer gespeicherter Weg…';
$ec_lang['lpn_profile_new_name']='Weg {n}';
$ec_lang['lpn_profile_rename']='Weg umbenennen…';
$ec_lang['lpn_profile_delete']='Weg löschen';
$ec_lang['lpn_profile_open']='EPANET-Profildatei öffnen…';
$ec_lang['lpn_profile_file_done']='Profil aus der Datei gelesen: {used} von {total} Knoten in diesem Netz gefunden.';
$ec_lang['lpn_profile_file_missing']='In der Datei genannt, aber nicht in diesem Netz: {ids}.';
$ec_lang['lpn_profile_file_short']='Die Datei nennt weniger als zwei Knoten in diesem Netz, daher gibt es kein Profil zu zeichnen.';
$ec_lang['lpn_profile_prompt_name']='Name für diesen Weg';
$ec_lang['lpn_profile_delete_confirm']='Den gespeicherten Weg {name} löschen? Die Zeichnung selbst wird nicht geändert.';
$ec_lang['lpn_profile_none_saved']='Noch keine gespeicherten Wege';
$ec_lang['lpn_profile_missing']='Der gespeicherte Weg {name} verwendet Knoten, die in diesem Projekt nicht vorhanden sind: {ids}';
// ---- the time-series chart (ROADMAP Task 599) -------------------------------------------------
// One or more assets' chosen value against time across an extended period simulation. {id} is an
// asset name the user gave, {n} a count and {steps} a count of reporting times; all substituted,
// never concatenated, so a language that puts them somewhere else can.
//
// **THE Y AXIS HAS NO KEY OF ITS OWN, AND THAT IS DELIBERATE.** Its title is the quantity's own
// whole label with the project's unit in parentheses, built by the same expression the map's color
// key already uses -- so the chart and the key name one quantity the same way and there is no
// second place a wording could drift. The quantity labels themselves are the Labels popover's, in
// every language it already has them in.
$ec_lang['lpn_ts_menu']='Zeitreihe';
$ec_lang['lpn_ts_tip']='Die Ergebnisse für ein oder mehrere Elemente über eine Simulation mit erweitertem Zeitraum grafisch darstellen.';
$ec_lang['lpn_ts_title']='Werte über die Zeit';
$ec_lang['lpn_ts_group_nodes']='Knoten';
$ec_lang['lpn_ts_group_links']='Verbindungen';
$ec_lang['lpn_pgraph_none']='Dieses Element hat im aktuellen Lauf keine Ergebnisse.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Quellenanteil von {node}';
$ec_lang['lpn_result_pump_head_tip']='Die Druckhöhe, die die Pumpe von der Saug- zur Druckseite hinzufügt, als positive Zahl dargestellt. Der Löser und EPANET-Dateien führen sie als negativen Druckverlust.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Pumpendruckhöhe';
$ec_lang['lpn_ts_add']='Auswahl hinzufügen';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Nichts zum Hinzufügen gefunden.';
$ec_lang['lpn_ts_clear']='Alle entfernen';
$ec_lang['lpn_ts_chip_tip']='{id} aus dem Graphen entfernen';
$ec_lang['lpn_ts_none']='Noch nichts zum Zeichnen vorhanden. Wählen Sie Elemente auf der Karte aus und klicken Sie auf Auswahl hinzufügen.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Noch keine Ergebnisse für den erweiterten Zeitraum. Drücken Sie Berechnen, um die Simulation auszuführen.';
$ec_lang['lpn_ts_summary']='Elemente: {n}, Berichtszeitpunkte: {steps}';
$ec_lang['lpn_ts_axis_time']='Verstrichene Zeit';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Häufigkeit';
$ec_lang['lpn_freq_tip']='Häufigkeitsverteilung einer Eigenschaft';
$ec_lang['lpn_freq_title']='Verteilung der Werte';
$ec_lang['lpn_freq_none']='Für diesen Wert liegen noch keine Ergebnisse vor, daher gibt es nichts zu zeichnen.';
$ec_lang['lpn_freq_summary']='Gezeichnet: {n} von {total}';
$ec_lang['lpn_freq_summary_time']='Gezeichnet: {n} von {total}, bei {time}';
$ec_lang['lpn_freq_axis_percent']='Prozent kleiner als';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Konturen';
$ec_lang['lpn_contour_tip']='Zeigt auf der Karte eine Konturdarstellung: Die Farben der Knoten breiten sich entlang und neben den Rohren aus, mit beschrifteten Konturlinien. Öffnet ein Feld zum Einstellen oder zum Ausschalten.';
$ec_lang['lpn_contour_plot']='Konturdarstellung';
$ec_lang['lpn_contour_show']='Darstellung anzeigen';
$ec_lang['lpn_contour_fill']='Füllung';
$ec_lang['lpn_contour_fill_tip']='Weich blendet die Farben von einer Klasse in die nächste über. Stufen malt jede Klasse der Farbskala einfarbig.';
$ec_lang['lpn_contour_fill_smooth']='Weich';
$ec_lang['lpn_contour_fill_bands']='Stufen';
$ec_lang['lpn_contour_opacity']='Deckkraft der Füllung';
$ec_lang['lpn_contour_lines']='Konturlinien anzeigen';
$ec_lang['lpn_contour_interval']='Abstand';
$ec_lang['lpn_contour_buffer']='Puffer (× mittlere Rohrlänge)';
$ec_lang['lpn_contour_buffer_unit']='× mittlere Rohrlänge';
$ec_lang['lpn_contour_buffer_tip']='Wie weit die Farbe von jedem Rohr aus reicht, als Vielfaches der mittleren Rohrlänge (Median). Im äußeren Teil blendet sie aus.';
$ec_lang['lpn_contour_few']='Zu wenige Knoten für eine Konturdarstellung.';
$ec_lang['lpn_contour_support']='Konturdarstellung: {n} Knoten, interpoliert entlang von {p} Rohren und bis zum {k}-Fachen der mittleren Rohrlänge daneben. Keine Farbe über Pumpen, Ventile oder geschlossene Verbindungen hinweg.';
$ec_lang['lpn_contour_support_lines']='Konturlinien alle {i} {u}.';
$ec_lang['lpn_contour_too_many']='Zu viele Konturlinien bei diesem Abstand; vergrößern Sie ihn, um sie zu zeichnen.';
$ec_lang['lpn_contour_dem']='Gelände zwischen den Knoten aus Mapbox-DEM';
$ec_lang['lpn_contour_dem_tip']='Zwischen den Knoten wird der Druck zur interpolierten Druckhöhe minus der Geländehöhe aus Mapbox-DEM, sodass er an einem Hügel, auf dem das Netz keinen Knoten hat, unter den niedrigsten Knotendruck fallen kann. Betrachten Sie das Gelände als Höhenkarte, nicht als Vermessung.';
$ec_lang['lpn_contour_support_dem']='Zwischen den Knoten ist der Druck die interpolierte Druckhöhe minus die Geländehöhe aus Mapbox-DEM, etwa alle {m} m abgetastet.';
$ec_lang['lpn_contour_dem_failed']='Das Gelände konnte nicht aus Mapbox-DEM gelesen werden, daher wird der Druck nur zwischen den Knoten interpoliert.';
$ec_lang['lpn_contour_consent_1']='Das Zeichnen des Drucks über dem Gelände sendet das Gebiet, das Ihr Netz abdeckt, als Mapbox-Kachelnummern an api.mapbox.com, um dort die Geländehöhe zu lesen.';
$ec_lang['lpn_contour_consent_2']='Das ist eine andere Frage als die Kartenbilder hinter Ihrem Projekt. Die Bilder sagen nur, wohin Sie gerade schauen. Diese Kacheln sagen, wo Ihr Netz liegt. Mapbox erhält diese Kachelnummern und Ihre IP-Adresse. Wir senden nichts weiter: keinen Namen, keine Rohre, kein Projekt. Wir führen darüber keine Aufzeichnung, und auf diesem Gerät wird nichts gespeichert außer Ihrer Antwort auf diese Frage.';
$ec_lang['lpn_contour_consent_3']='Dürfen wir die Kachelnummern des Gebiets Ihres Netzes an Mapbox senden?';
$ec_lang['lpn_contour_consent_4']='Wenn Sie Nein sagen, funktioniert alles andere auf dieser Seite genau wie jetzt weiter, und die Konturdarstellung wird nur zwischen den Knoten gezeichnet. Ein Ja merken wir uns, damit wir nicht erneut fragen müssen. Ein Nein wird überhaupt nicht gespeichert.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Durchflussbilanz';
$ec_lang['lpn_sysflow_tip']='Stellt den insgesamt erzeugten und den insgesamt verbrauchten Durchfluss über die Zeit dar, über die Simulation mit erweitertem Zeitraum. Tanks gehören zu keiner der beiden Summen; wo die beiden Linien auseinanderlaufen, füllen oder leeren sich also die Tanks.';
$ec_lang['lpn_sysflow_title']='Durchflussbilanz';
$ec_lang['lpn_sysflow_produced']='Erzeugt';
$ec_lang['lpn_sysflow_produced_tip']='Gesamter Durchfluss ins Netz aus Reservoiren und aus negativen Entnahmen.';
$ec_lang['lpn_sysflow_consumed']='Verbraucht';
$ec_lang['lpn_sysflow_consumed_tip']='Summe jeder positiven Entnahme: Wasser, das an Entnahmeknoten aus dem Netz entnommen wird, und jeder Durchfluss in ein Reservoir.';
$ec_lang['lpn_view_units']='Einheiten';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Alle speichern';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Projekt{n}';
$ec_lang['lpn_project_copy_suffix']='(Kopie)';
$ec_lang['lpn_project_rename']='Umbenennen';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Neues Projekt…';
// ---- THE NEW-PROJECT BOX (Task 477) ----------------------------------------------------------
// It replaced a four-row fly-out whose rows were the cross of two questions -- xy or lat/lon, US or
// SI -- and which had nowhere to put the two questions that matter just as much: which units
// exactly, and which head-loss formula. Those four keys (lpn_new_blank_us/si, lpn_new_geo_us/si)
// were deleted with the fly-out; they are in git if the wording is ever wanted again.
//
// **EVERY CONTROL IN THE BOX OPENS ON A WORKING ANSWER**, so nothing here has to be read by
// somebody who just wants a blank sheet.
// ---- THE COORDINATE SYSTEM QUESTION, AS TOM SPECIFIED IT (Task 641 phase 2, 2026-09-13) ------
// **TWO ANSWERS, NOT THREE**: an EPSG coordinate system (lat/lon, WGS 84 EPSG:4326, is one of
// them), or local and not georeferenced. The keys of the older three-radio box (lpn_new_coords and
// its five siblings) are gone; Tom called the last of them obsolete on 2026-09-16.
$ec_lang['lpn_new_coordsys']='Koordinatensystem';
$ec_lang['lpn_new_coordsys_tip']='Wählen Sie das Koordinatensystem Ihres Netzes. Diese Wahl lässt sich nur über „Datei, Konvertieren als…“ in ein neues Projekt ändern, und diese Umwandlung ist näherungsweise.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Lokal, schematisch oder benutzerdefiniert';
$ec_lang['lpn_new_coordsys_local_tip']='Nicht georeferenziert. Fügen Sie ein eigenes Hintergrundbild hinzu, oder keines.';
// ---- THE COORDINATE SYSTEM BOX -----------------------------------------------------------------
// Tom's summary: it "uses the map view as a UX element to filter the universe of projections to the
// ones applicable to the project (view). Lets the user filter by name and select a projection at
// any time." (His own words, kept verbatim; "projection" in visitor strings became "coordinate
// system" on 2026-09-25 -- don't expose the word "projection".) Two filters over one catalogue, and
// the catalogue itself is not keyed: a coordinate system's NAME is the EPSG register's own, exactly
// as the OpenStreetMap credit is, and a GIS reader in any language looks for those characters.
// **THE SUB-BOX'S OWN TITLE** (Tom, 2026-09-25) is lpn_new_coordsys, as are its list label and
// the New project box's chooser button (Task 699): it names the box's own subject rather than
// either caller's radio label.
// The spatial filter. A zoned system covers a strip of the Earth and nothing outside it, so a place
// answers most of the question by itself: searching a town in Arizona leaves two UTM zones standing
// out of a hundred and twenty.
$ec_lang['lpn_crs_view']='Nach Kartenausschnitt filtern';
$ec_lang['lpn_crs_view_tip']='Nur die Koordinatensysteme anbieten, die den auf der Karte gezeigten Ort abdecken. Abwählen, um die gesamte Liste anzuzeigen.';
$ec_lang['lpn_crs_place']='Ortssuche';
$ec_lang['lpn_crs_place_tip']='Suchanfragen werden an den Ortsnamendienst von OpenStreetMap gesendet; beim ersten Mal wird um Erlaubnis gefragt. Ein neues geografisches Projekt beginnt ebenfalls an dem hier gefundenen Ort.';
$ec_lang['lpn_crs_search']='Suchen';
$ec_lang['lpn_crs_name']='Koordinatensystemnamen-Filter';
$ec_lang['lpn_crs_name_tip']='Text, der die Liste filtert: Es werden nur die Koordinatensysteme angezeigt, deren Name oder EPSG-Code ihn enthält.';
$ec_lang['lpn_crs_list_tip']='Die Koordinatensysteme, die die obigen Filter erfüllen. Wählen Sie eines aus und drücken Sie OK.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Es wurde noch nach keinem Ort gesucht, daher wird die gesamte Liste angeboten. Suchen Sie oben nach einem Ort, oder zoomen Sie die Karte, um sie einzugrenzen.';
$ec_lang['lpn_crs_count']='{n} von {total} Koordinatensystemen aufgeführt.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} von {total} Koordinatensystemen decken dieses Netz ab.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(keine Karte)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(vorgeschlagen)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} ist eines der wenigen aufgeführten Koordinatensysteme ohne verwendbare Projektionsangaben. Das bedeutet, dass Weltkarte, Ortsnamensuche und DGM-Höhen nicht funktionieren. Ihre Koordinaten sind davon nicht betroffen.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='unbenannt';
$ec_lang['lpn_crs_none']='Nicht georeferenziert';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Einheiten und andere Einstellungen werden mit jedem Projekt gespeichert, daher gilt diese Wahl nur für dieses Projekt und wird nicht als Browser-Einstellung gespeichert. Um Einstellungen wiederzuverwenden, speichern Sie ein leeres Projekt als Vorlage, und beginnen Sie jedes neue Projekt davon.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Petaluma, Kalifornien';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Erstellen';
$ec_lang['lpn_file_open']='Öffnen…';
$ec_lang['lpn_file_save']='Speichern';
$ec_lang['lpn_file_saveas']='Speichern unter…';
$ec_lang['lpn_file_revert']='Zurücksetzen auf gespeicherte Version';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Zuletzt verwendete Dateien';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='Die Berechtigung, diese Datei zu öffnen, wurde nicht erteilt, daher wurde sie nicht geöffnet.';
$ec_lang['lpn_recent_gone']='{file} konnte nicht geöffnet werden. Sie wurde möglicherweise verschoben, umbenannt oder gelöscht und wurde deshalb von der Liste zuletzt verwendeter Dateien entfernt.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Neues Projekt';
$ec_lang['lpn_tab_all']='Alle Projekte';
$ec_lang['lpn_tab_menu']='Projektmenü';
$ec_lang['lpn_tab_duplicate']='Duplizieren';
$ec_lang['lpn_tab_move_left']='Nach links verschieben';
$ec_lang['lpn_tab_move_right']='Nach rechts verschieben';
$ec_lang['lpn_tab_unsaved']='Nicht in einer Datei gespeichert';
$ec_lang['lpn_import_bad_file']='Diese Datei konnte nicht als ein von dieser Seite gespeichertes Projekt gelesen werden.';
$ec_lang['lpn_import_no_room']='Es ist nicht genug Browserspeicher übrig, um dieses Projekt hinzuzufügen. Löschen Sie ein nicht mehr benötigtes Projekt und versuchen Sie es erneut.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='OK';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='Importieren…';
$ec_lang['lpn_file_import_inp']='EPANET-Datei…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Ein neues Projekt aus einer EPANET-Datei anlegen oder, wenn ein Projekt geöffnet ist, es aus der Datei aktualisieren. Die Datei ist entweder das Exportformat .inp (bevorzugt) oder das native Format .net (Notlösung). Um zugleich ein EPANET-MSX-Modell zu öffnen, wählen Sie gleichzeitig dessen .msx-Datei.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Exportieren…';
$ec_lang['lpn_file_export_item_inp']='EPANET-Datei…';
$ec_lang['lpn_file_export_item_geojson']='GeoJSON-Datei…';
$ec_lang['lpn_file_export_item_ods']='ODS-Datei…';
$ec_lang['lpn_file_export_item_xlsx']='XLSX-Datei…';
$ec_lang['lpn_file_export_item_csv']='CSV-Datei…';
$ec_lang['lpn_file_export_tables_tip']='Die Tabellen so herunterladen, wie sie der Bereich Tabellen zeigt, in einer Arbeitsmappe mit einem Blatt je Tabelle (und je gewähltem Szenario) sowie einem Blatt je Bibliothek mit Einträgen: Muster, Kennlinien, Rohrtypen, Formstücke, Steuerungen und Regeln. Ergebnisse sind nur für das zuletzt berechnete Szenario enthalten.';
$ec_lang['lpn_file_export_csv_tip']='Eine Tabelle so herunterladen, wie sie der Bereich Tabellen zeigt. Eine Tabelle wird zu einer einzelnen CSV-Datei ohne Bibliotheken. Mehrere Tabellen oder Szenarien werden zu einer Zip-Datei mit CSV-Dateien, mit einer Datei je Bibliothek mit Einträgen. Ergebnisse sind nur für das zuletzt berechnete Szenario enthalten.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Dieses Netz als EPANET-.inp-Datei herunterladen (bei Bedarf zusammen mit seinem Bild in einer Zip-Datei). Alles, was das .inp-Format nicht abbilden kann, wird anschließend aufgelistet.';
$ec_lang['lpn_status_inp_exported']='{file} exportiert.';
$ec_lang['lpn_status_inp_exported_picture']='{zip} exportiert, mit der EPANET-Datei {file}, ihrem Hintergrundbild {picture} und der Worldfile {world}. Entpacken Sie alle drei in einen Ordner, und öffnen Sie dort die .inp-Datei in EPANET; das Bild wird mitgeladen.';
$ec_lang['lpn_status_inp_exported_no_picture']='{file} exportiert. Das Hintergrundbild konnte nicht gespeichert werden, daher nennt die .inp-Datei keines; fügen Sie es in EPANET mit View > Backdrop > Load hinzu.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} dieser Kunden sind einem Entnahmeknoten zugeordnet, der in diesem Szenario inaktiv ist, daher ist ihre Entnahme nicht in der Datei.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Diese Steuerungen und Regeln verweisen auf ein Element, das in diesem Szenario inaktiv ist, daher sind sie nicht in der Datei: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} Dinge, die das .inp-Format nicht abbilden kann.';
$ec_lang['lpn_inp_export_difference_one']='Eine Sache, die das .inp-Format nicht abbilden kann.';
$ec_lang['lpn_inp_export_refused']='Dieses Projekt kann nicht als EPANET-Datei geschrieben werden: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='DXF-Datei…';
$ec_lang['lpn_file_export_dxf_tip']='Dieses Netz für AutoCAD und andere CAD-Programme herunterladen. Knoten werden als Symbolblöcke geschrieben; Rohre, Pumpen und Ventile werden als Polylinien geschrieben; und jedes Element trägt seine ID und seine Eigenschaftswerte in den Projekteinheiten als Blockattribute.';
$ec_lang['lpn_dxf_export_no_utm']='Die DXF-Datei wurde nicht geschrieben: Dieses Netz liegt außerhalb der Breitengrade, die UTM abdeckt (80° S bis 84° N), und eine Zeichnung braucht ein ebenes Gitter, auf dem sie gezeichnet wird.';
$ec_lang['lpn_dxf_export_refused']='Die DXF-Datei wurde nicht geschrieben: Die erforderliche Koordinatenumrechnung wurde nicht geladen. Prüfen Sie die Verbindung, und versuchen Sie es erneut.';
$ec_lang['lpn_dxf_export_failed']='Die DXF-Datei wurde nicht geschrieben: Ein Fehler auf dieser Seite hat sie gestoppt ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Koordinaten: X und Y dieses Projekts in {unit}. Es ist kein Koordinatensystem angegeben.';
$ec_lang['lpn_dxf_note_crs']='Koordinaten: {crs}, genau so, wie dieses Projekt sie angibt.';
$ec_lang['lpn_dxf_note_geo']='Koordinaten: {crs}, in Metern, nicht in Breite und Länge. Die Breiten und Längen des Projekts wurden in dieses Gitter umgerechnet.';
$ec_lang['lpn_dxf_exported_geo']='{file} exportiert. Seine Koordinaten sind {crs}, in Metern, nicht Breite und Länge.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='Layer heißen {prefix}, der Elementcode, ein Bindestrich und die Alternative, etwa {example}. Jedes Element ist ein Block, der im Maßstab 1 eingefügt wird, mit Attributen von 1 Einheit Höhe; skalieren Sie die Blöcke, um die Texthöhe festzulegen. Jedes Attribut ist sichtbar; die Attribute eines Elements sind in einer Spalte neben seinem Symbol gestapelt.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Werte, die länger sind, als eine DXF-Datei zulässt ({max} Zeichen): {n}. Jeder wurde gekürzt und endet mit drei Punkten.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Entnahmeknoten mit mehr als einer Entnahmekategorie: {n}. Ihr Attribut {tag} enthält die Summe der Grundentnahmen aller Kategorien.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Dieses Netz als GeoJSON-Datei für QGIS, ArcGIS Pro und andere GIS-Programme herunterladen. Entnahmeknoten, Tanks und Reservoire sind Punkte, Rohre, Pumpen und Ventile sind Linien, die ihren Stützpunkten folgen. Positionen sind Breite und Länge. Ergebnisse sind nur enthalten, wenn das Netz berechnet wurde.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Arbeitsbereich…';
$ec_lang['lpn_file_export_workspace_tip']='Eine kleine Datei herunterladen, die das Layout dieser Seite enthält: wo die Bereiche, Tabellenspalten und Felder liegen, ihre Größen und welche geöffnet, angedockt oder ausgeblendet sind, sowie die Anzeigeoptionen dieser Seite, etwa welche Hilfeblasen und die Hover-Karte angezeigt werden. Ihre Projekte, Projekteinstellungen und Cookies (Sprache, Einwilligung, Einheiten) sind nicht darin enthalten. Laden Sie sie auf einem anderen Bildschirm oder Browser mit Datei, Importieren, Arbeitsbereich.';
$ec_lang['lpn_file_import_workspace']='Arbeitsbereich…';
$ec_lang['lpn_file_import_workspace_tip']='Eine mit Datei, Exportieren, Arbeitsbereich gespeicherte Arbeitsbereichsdatei anwenden: das Layout der Bereiche, Tabellenspalten und Felder sowie die Anzeigeoptionen dieser Seite, etwa welche Hilfeblasen und die Hover-Karte angezeigt werden. Ihre Projekte und Cookies bleiben unberührt.';
$ec_lang['lpn_workspace_exported']='Arbeitsbereich in {file} gespeichert: {n} Einstellungen.';
$ec_lang['lpn_workspace_imported']='Arbeitsbereich aus {file} angewendet. Angewendete Einstellungen: {n}. Auf ihre Standardwerte zurückgesetzt: {r}.';
$ec_lang['lpn_workspace_ignored']='Nicht erkannte und daher ignorierte Einträge: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Diese Datei konnte nicht als Arbeitsbereich gelesen werden, daher wurde nichts geändert.';
$ec_lang['lpn_workspace_refused_format']='Dies ist keine von dieser Seite gespeicherte Arbeitsbereichsdatei, daher wurde nichts geändert.';
$ec_lang['lpn_workspace_refused_newer']='Diese Arbeitsbereichsdatei wurde von einer neueren Version dieser Seite gespeichert (Format {version}), daher wurde nichts geändert.';
$ec_lang['lpn_workspace_confirm']='Das Arbeitsbereichslayout dieses Browsers durch das Layout in der Datei ersetzen?';
$ec_lang['lpn_workspace_refused_storage']='Der Browserspeicher ist voll oder nicht verfügbar, daher wurde der Arbeitsbereich nicht angewendet.';
$ec_lang['lpn_geojson_refused_local']='Eine GeoJSON-Datei enthält nur Breite und Länge, und dieses Projekt ist auf einem lokalen Raster ohne Ort auf der Erde gezeichnet. Georeferenzieren Sie es zuerst mit Karte, Weltkarte, Anheften, und exportieren Sie dann erneut.';
$ec_lang['lpn_geojson_refused_range']='Diese Positionen sind keine gültigen Breiten und Längen: {detail}';
$ec_lang['lpn_geojson_refused_crs']='Das Koordinatensystem dieses Projekts ({detail}) ist dieser Seite nicht bekannt, daher können seine Positionen nicht in Breite und Länge umgerechnet werden. Verwenden Sie Konvertieren als…, um das Projekt in eines zu kopieren, das diese Seite kennt, und exportieren Sie dann erneut.';
$ec_lang['lpn_geojson_refused_empty']='Es gibt noch nichts zu exportieren. Zeichnen oder öffnen Sie zuerst ein Netz.';
$ec_lang['lpn_geojson_results_in']='Die auf dem Bildschirm angezeigten Ergebnisse sind enthalten.';
$ec_lang['lpn_geojson_results_out']='Es sind keine Ergebnisse enthalten, weil das Netz nicht berechnet ist.';
$ec_lang['lpn_inp_bad_file']='Diese Datei konnte nicht als EPANET-Netzdatei gelesen werden.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Dies sieht wie eine EPANET-.net-Datei aus, konnte von dieser Seite aber nicht gelesen werden. Öffnen Sie sie in EPANET, und speichern Sie sie dort mit dem Befehl Datei, Exportieren, Netz als .inp-Datei; importieren Sie anschließend diese.';
$ec_lang['lpn_inp_report_heading']='{file} importiert';
$ec_lang['lpn_inp_report_counts']='{nodes} Entnahmeknoten, Reservoire und Tanks, {links} Rohre, Pumpen und Ventile, in {units}.';
$ec_lang['lpn_inp_report_clean']='Alles aus der Datei wurde übernommen. Nichts wurde weggelassen.';
$ec_lang['lpn_inp_report_label_anchor']='Textbeschriftungen werden so platziert, wie EPANET sie platziert: ausgehend von ihrer oberen linken Ecke.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='EPANET-Dateien enthalten kein Koordinatensystem, daher ist diese Datei zunächst nicht georeferenziert. Um sie auf einer Weltkarte zu platzieren, verwenden Sie Karte, Weltkarte… Um ihre Koordinaten umzuwandeln, verwenden Sie Datei, Konvertieren als…';
$ec_lang['lpn_inp_backdrop_attach']='{file} anheften…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Eine Webseite kann eine zugehörige Datei nicht automatisch öffnen. Wählen Sie die Hintergrunddatei aus, damit sie wie angegeben platziert wird.';
$ec_lang['lpn_inp_backdrop_attached']='{file} angeheftet, platziert dort, wo die Datei es vorsieht.';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} angeheftet, platziert dort, wo die Datei es vorsieht. Die Datei nennt {file}, was ein anderer Name ist.';
$ec_lang['lpn_inp_report_lead']='Diese Seite verwendet nicht jede EPANET-Funktion, aber keine Daten der Datei werden verworfen. Die folgende Liste zeigt Daten der Datei, die beibehalten, aber nicht verwendet werden, sowie alle beim Import vorgenommenen Änderungen:';
$ec_lang['lpn_inp_drop_headloss']='Diese Datei nennt eine Druckverlustformel, die EPANET nicht akzeptiert, daher wurden die Rauheitswerte der Rohre genau wie geschrieben übernommen und als Hazen-Williams gelesen.';
$ec_lang['lpn_inp_drop_tank_curve']='Diese Tanks haben keine geraden Seitenwände: Die Datei gibt ihre Form als Volumenkennlinie an. Die Kennlinie wird im Bibliotheken-Feld beibehalten, der Tank verweist weiterhin auf sie, und eine Simulation mit erweitertem Zeitraum verwendet sie, um den Wasserstand beim Füllen und Entleeren des Tanks zu berechnen. Eine Analyse mit einem einzelnen Zeitpunkt ist nicht betroffen, da der Wasserspiegel auf dem in der Datei angegebenen Stand liegt. Der in der Datei angegebene Durchmesser wird neben der Kennlinie beibehalten und dient zum Zeichnen und Lösen eines Tanks ohne Kennlinie.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Diese Drosselventile wurden als Drosselventile übernommen, mit dem in der Datei angegebenen Verlust.';
$ec_lang['lpn_inp_drop_valve_active']='Diese Ventile regeln Druck oder Durchfluss, und ihr Zustand ändert sich mit den hydraulischen Bedingungen. Sie wurden ohne Datenverlust übernommen, und diese Seite berechnet sie.';
$ec_lang['lpn_inp_drop_valve']='Diese Ventile werden durch eine Kennlinie oder einen festen Druckabfall beschrieben, den diese Seite beim Import nicht aufnehmen konnte. Sie wurden als offene Rohre übernommen, sodass das Netz verbunden bleibt, aber Druck und Durchfluss an diesen Stellen nicht geregelt werden.';
$ec_lang['lpn_inp_drop_cv']='In EPANET lassen diese Rohre den Durchfluss nur in eine Richtung zu (Rückschlagventile). Sie wurden als gewöhnliche Rohre übernommen, sodass der Durchfluss jetzt in beide Richtungen möglich ist.';
$ec_lang['lpn_inp_drop_demands']='Diese Entnahmeknoten hatten mehr als eine Entnahme. Die Entnahmen wurden zu der einzelnen Entnahme addiert, die diese Seite führt.';
$ec_lang['lpn_inp_drop_patterns']='Diese Seite hat die Entnahmemuster nicht gelesen, weil der Teil, der eine Simulation mit erweitertem Zeitraum durchführt, nicht geladen wurde. Jede Entnahme ist die in der Datei geschriebene Zahl.';
$ec_lang['lpn_inp_drop_demand_pattern']='Diese Entnahmeknoten ändern ihre Entnahme im Lauf der Zeit. Ihre Muster wurden vollständig übernommen, und die angezeigte Entnahme ist die für den Zeitpunkt, den die Uhr gerade zeigt.';
$ec_lang['lpn_inp_drop_emitters']='Diese Entnahmeknoten haben einen Sprüh- oder Leckagekoeffizienten. Er wurde übernommen und wird berechnet, aber es gibt auf dieser Seite noch keine Stelle, um ihn anzuzeigen oder zu ändern.';
$ec_lang['lpn_inp_drop_curve_long']='Diese Pumpenkennlinie hatte mehr als drei Punkte. Ihr niedrigster, mittlerer und höchster Punkt wurden übernommen, denn diese Seite passt eine Kennlinie an höchstens drei Punkte an.';
$ec_lang['lpn_inp_drop_curve_missing']='Diese Pumpe verweist auf eine Kennlinie, die nicht in der Datei enthalten ist. Die Pumpe wurde ohne Kennlinie übernommen und fügt daher keine Druckhöhe hinzu.';
$ec_lang['lpn_inp_drop_head_pattern']='Diese Reservoire haben eine Druckhöhe, die sich im Lauf verändert. Ihre Muster wurden vollständig übernommen, und der angezeigte Wasserspiegel ist der Wert zum Zeitpunkt der Uhr.';
$ec_lang['lpn_inp_drop_pump_speed']='Diese Pumpen laufen mit einer anderen Drehzahl als der, bei der ihre Kennlinie gemessen wurde, oder ändern ihre Drehzahl im Lauf der Zeit. Die Drehzahl und ihr Muster wurden vollständig übernommen, und die angezeigte Druckhöhe ist die für den Zeitpunkt, den die Uhr gerade zeigt.';
$ec_lang['lpn_inp_drop_setting']='Diese Rohre, Pumpen und Ventile tragen eine Einstellung, die diese Seite nicht abbilden kann. Sie wurden offen übernommen.';
$ec_lang['lpn_inp_drop_rules']='Diese Datei enthält regelbasierte Steuerungen. Diese Seite liest und verwendet sie. Wird das Modell ausgeführt, werden die Regeln angewendet, wobei jeder darin enthaltene Wasserstand, Druck und Durchfluss in die von diesem Projekt angezeigten Einheiten umgerechnet wird. Öffnen Sie Regeln unter Bibliotheken, um eine Regel anzuzeigen oder zu bearbeiten. Regeln werden genau so beibehalten, wie sie in der Datei angegeben sind, und beim Speichern als EPANET-Datei zurückgeschrieben.';
$ec_lang['lpn_inp_drop_eps']='Diese Datei beschreibt eine Simulation mit erweitertem Zeitraum. Der Teil dieser Seite, der eine solche Simulation durchführt, wurde nicht geladen, daher wurden nur die Anfangsbedingungen übernommen.';
$ec_lang['lpn_inp_drop_quality']='Diese Datei beschreibt die Wasserqualität: Anfangskonzentrationen und Reaktionsraten in Rohren und Tanks. Diese Seite liest und verwendet diese Werte. Wählen Sie eine Chemikalie unter Einstellungen, Berechnung, Wasserqualität, und führen Sie dann das Modell aus, um die Konzentrationen im gesamten Netz über den Lauf zu berechnen. Die Zeilen werden beibehalten und beim Speichern als EPANET-Datei zurückgeschrieben.';
$ec_lang['lpn_inp_drop_sources_mixing']='Diese Datei gibt an, wo ein Stoff in das Netz eingebracht wird und wie sich das Wasser in jedem Tank vermischt. Jede Dosierung wird an dem Knoten angezeigt, an dem sie angewendet wird, und jeder Tank zeigt sein Mischungsmodell. Beide werden verwendet, wenn das Netz über eine Gesamtlaufzeit berechnet wird.';
$ec_lang['lpn_inp_drop_energy']='Diese EPANET-Datei enthält Daten zur Pumpenkostenmodellierung. Diese Seite liest sie und verwendet sie. Rechnen Sie das Modell mit dem EPANET-Solver durch, und öffnen Sie dann Wasser, Berichte, Pumpenenergie, um zu sehen, wie lange jede Pumpe lief, welche Leistung sie aufnahm, welche Energie sie verbrauchte und was das kostete. Die Zeilen werden beibehalten und beim Speichern als EPANET-Datei zurückgeschrieben.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Diese Datei weist einigen Entnahmeknoten, Rohren oder anderen Elementen Tags zu. Jedes Tag wurde übernommen und erscheint in den Eigenschaften seines Elements, wo es angezeigt oder bearbeitet werden kann.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Diese Datei enthält EPANET-Einstellungen zum Berichtsformat. Der Löserbericht (Lauf) ist unter Berichte, Löser (Lauf) verfügbar, verwendet aber das EPANET-Standardformat statt des Formats, das diese Einstellungen vorgeben. Die Zeilen werden beibehalten und beim Speichern als EPANET-Datei zurückgeschrieben.';
$ec_lang['lpn_inp_drop_sections']='Diese Datei enthält einen Abschnitt, den diese Seite überhaupt nicht liest. Nichts hier verwendet ihn. Er wird vollständig beibehalten und beim Speichern als EPANET-Datei zurückgeschrieben.';
$ec_lang['lpn_inp_drop_comments']='Diese Kommentarzeilen in den Mustern dieser Datei wurden nicht übernommen, weil diese Seite keinen Platz hat, sie aufzubewahren (zum Beispiel zwischen den Zeilen eines Musters). Jedes Muster wurde vollständig übernommen.';
$ec_lang['lpn_inp_drop_file_options']='Diese Datei verweist auf eine Zusatzdatei: Karte, die Koordinaten enthält, oder Hydraulik, die bereits berechnete Hydraulik enthält. Diese Seite kann keine von beiden öffnen, daher werden die Zeilen unverändert beibehalten und beim Speichern als EPANET-Datei zurückgeschrieben.';
$ec_lang['lpn_inp_drop_other_options']='Diese Datei gibt Optionen an, die diese Seite nicht liest. Nichts hier verwendet sie. Sie werden beibehalten und beim Speichern als EPANET-Datei zurückgeschrieben.';
$ec_lang['lpn_inp_drop_net_options']='Diese EPANET-.net-Datei enthält Einstellungen, für die diese Seite keine Steuerung besitzt. Ihre Werte werden deshalb hier aufgelistet, statt übernommen zu werden. Alles andere wurde übernommen. Falls Sie sie benötigen, öffnen Sie die Datei in EPANET und nutzen Sie Datei, Exportieren, Netz, um sie als .inp-Datei zu speichern, und importieren Sie diese dann.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Dies war eine EPANET-.net-Datei, das native EPANET-Projektformat. Das Format hat keine veröffentlichte Spezifikation; diese Seite liest es anhand eines aus Beispieldateien abgeleiteten Formats, verwenden Sie es daher nur, wenn keine .inp-Datei verfügbar ist. Die .inp-Datei ist das dokumentierte Format, das andere Programme lesen: Verwenden Sie in EPANET Datei, Exportieren, Netz, um eine zu schreiben, und importieren Sie nach Möglichkeit stattdessen diese Datei.';
$ec_lang['lpn_inp_drop_backdrop']='Diese Datei nennt ein Hintergrundbild, enthält das Bild selbst aber nicht. Fügen Sie es selbst über Datei, Hintergrundbild, Bild hinzufügen hinzu.';
$ec_lang['lpn_inp_drop_dangling']='Diese Rohre nennen einen Entnahmeknoten, der nicht in der Datei enthalten ist, und wurden deshalb nicht übernommen.';
$ec_lang['lpn_inp_drop_units']='Die in dieser Datei angegebene Durchflusseinheit ist dieser Seite nicht bekannt, daher wurde jede Zahl als Gallonen pro Minute gelesen. Prüfen Sie jede Zahl, bevor Sie die Ergebnisse verwenden.';
$ec_lang['lpn_inp_drop_anchor_missing']='Dieser Text war an einen Entnahmeknoten, ein Reservoir oder einen Tank angehängt, der bzw. das nicht in der Datei enthalten ist. Er wurde als freier Text an der in der Datei angegebenen Stelle übernommen und ist an kein Element angehängt.';
$ec_lang['lpn_import_notes_heading']='Dieses Projekt wurde aus einer EPANET-Datei gelesen. Manches, was diese Datei enthält, wird beibehalten, aber auf dieser Seite nicht verwendet.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='{name} aus einer Datei geöffnet und diesem Browser als neues Projekt hinzugefügt.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Projektdatei';
// Where there is no File System Access API -- Firefox, Safari, or any page not served over https --
// a save cannot connect to a file, so every press really is another copy in the downloads folder.
// The label says which of the two you are getting rather than leaving the duplicate looking like a
// bug.
// **The MENU still says Save and Save as… there** (Tom, 2026-08-04: *"'Download a copy' is a mistake,
// and the menu item we want is 'Save as...'"*). A paradigm we are adopting has two names for writing
// a file, and this page already spends the word "copy" on Duplicate; a third word for a third thing
// is the invention we are trying to stop doing. The caveat lives in a tip on those rows, and in a
// notice after the act -- at the moment the question arises -- rather than in a label forever.
// `lpn_file_download_tip` was removed 2026-08-04 with the fallback Save row itself: where no
// connection is possible, Save is disabled and only Save as remains, so the caveat belongs on Save
// as (lpn_file_saveas_tip_download) and nowhere else. A tip on a disabled row would never be seen
// anyway -- a disabled button fires no mouse events.
// Opening a file where there is no File System Access API is an UPLOAD, not an open: the browser
// hands over the contents and nothing else -- no way to write back, no way to lock it, no way even
// to recognise it next time. A user who is not told will reasonably expect Save to go back where the
// file came from. Explained once per browser by lpn_file_upload_explain, then said every time by
// lpn_status_uploaded.
$ec_lang['lpn_file_upload_explain']='Dieser Browser kann sich nicht mit einer Datei verbinden, daher ist das Öffnen einer Datei hier ein Hochladen: Das Projekt wird in diesen Browser kopiert, und die einzige Möglichkeit, Änderungen in die Datei zurückzuschreiben, ist, sie mit Datei, Speichern unter zu überschreiben.';
// The tip on the Open button, which reached the toolbar with Task 246. It exists because that
// button is icon-only: on a menu row the word carries the whole meaning, and on the strip the tip
// is where the rest of it lives.
// Tips on the two Save rows. They differ by what the browser can do, which is the one thing a user
// cannot see for themselves, and "connect" is the word that carries it (Tom, 2026-08-04).
// The one thing a user can actually DO about the proliferation of files (Tom, 2026-08-04: "I hate to
// cause the proliferation of files"). We cannot make a browser ask where to put a download -- there
// is no API for it, and the download attribute cannot override the setting -- but the user can turn
// that setting on themselves, and then Save as really does let them overwrite the file they started
// from. It belongs in this tip rather than in a dialog: it answers a question asked at the moment
// the user is choosing where their work goes.
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_saveas_tip_download']='Mit den Download-Einstellungen Ihres Browsers speichern. Dieser Browser kann sich nicht mit einer Datei verbinden, daher ist Speichern deaktiviert und nur Speichern unter verfügbar. Ist die Browsereinstellung „Für jede Datei nachfragen, wo sie gespeichert werden soll“ aktiviert, kann die ursprüngliche Datei gewählt und überschrieben werden.';
$ec_lang['lpn_status_uploaded']='Projektdatei hochgeladen. Eine Verbindung zu ihr kann nicht aufrechterhalten werden, daher ist die einzige Möglichkeit, in sie zurückzuspeichern, Datei, Speichern unter zu verwenden.';
$ec_lang['lpn_status_downloaded']='{file} heruntergeladen. Dieser Browser kann sich nicht mit einer Datei verbinden, daher bleibt dieses Projekt als nicht in einer Datei gespeichert markiert.';
$ec_lang['lpn_status_file_opened']='{file} geöffnet.';
$ec_lang['lpn_status_already_open']='Diese Datei ist hier bereits als {name} geöffnet, daher wurde dazu gewechselt, statt eine zweite Kopie zu öffnen.';
$ec_lang['lpn_status_already_open_dirty']='Diese Datei ist hier bereits als {name} geöffnet, mit Änderungen, die Sie darin nicht gespeichert haben. Es wurde dazu gewechselt, statt eine zweite Kopie zu öffnen. Verwenden Sie Datei, Zurücksetzen auf gespeicherte Version, wenn Sie stattdessen die Version auf der Festplatte möchten.';
$ec_lang['lpn_status_saved']='{file} gespeichert.';
$ec_lang['lpn_status_reverted']='{file} erneut von der Festplatte geladen.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Ihre Änderungen an {name} vor dem Schließen speichern?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} wird nur in diesem Browser aufbewahrt. Wenn Sie es schließen, ohne es in einer Datei zu speichern, ist es unwiderruflich verloren.';
$ec_lang['lpn_close_discard']='Ohne Speichern schließen';
$ec_lang['lpn_cancel']='Abbrechen';
$ec_lang['lpn_revert_confirm']='Die vorgenommenen Änderungen verwerfen und {file} erneut von der Festplatte laden?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Dieses Projekt stammt aus {file}, aber die Verbindung zu dieser Datei ist verlorengegangen. Wählen Sie die Datei erneut aus, um die Verbindung wiederherzustellen.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='In die Datei konnte nicht geschrieben werden. Sie wurde möglicherweise verschoben oder umbenannt, oder die Berechtigung wurde entzogen. Ihre Arbeit ist weiterhin in diesem Browser gespeichert.';
$ec_lang['lpn_file_changed_elsewhere']='Ein anderer Benutzer hat diese Datei gespeichert, seit Sie sie geöffnet haben; ein jetziges Speichern würde diese Arbeit überschreiben. Verwenden Sie Datei, Speichern unter, um Ihre Änderungen in einer eigenen Datei zu sichern, oder Datei, Zurücksetzen auf gespeicherte Version, um Ihre Änderungen zu verwerfen und die gespeicherte Version zu laden.';
// Project locks (Task 195 Phase 2) -- who is editing a shared project file right now. {name} is a
// person as they chose to be known ("Dave T."), never a login; word order is the translator's to
// choose. A lock never expires on its own, so none of these may suggest waiting will free it.
// Initials, and said to be public: whoever opens the same file sees this name, including outside the
// office (Tom, 2026-08-03 -- "your friendly name may need to be a cryptic name"). Asking for initials
// rather than a name makes the safe answer the obvious one.
// Corrected 2026-08-05 to match lpn_file_training_3, which Task 211 fixed and this string missed: the
// name is never written into the project file, so "anyone you send the file to" was false here too.
// The stand-in when someone locked a project before giving a name. Reads in place of {name}
// everywhere above, so it has to work mid-sentence.
$ec_lang['lpn_lock_somebody']='Jemand anderes';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} hat diese Datei geöffnet.';
$ec_lang['lpn_lock_open_readonly']='Schreibgeschützt öffnen';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Deren Sperre aufheben';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Diese Datei scheint gerade verwendet zu werden.';
$ec_lang['lpn_lock_open_care']='Wählen Sie unten sorgfältig, um Datenverlust zu vermeiden.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='Sie wird seit {x} verwendet.';
$ec_lang['lpn_lock_age_edited']='Sie wurde zuletzt vor {x} bearbeitet.';
$ec_lang['lpn_lock_age_saved']='Sie wurde zuletzt vor {x} gespeichert.';
$ec_lang['lpn_lock_age_never_saved']='In dieser Datei wurde noch nichts gespeichert.';
$ec_lang['lpn_lock_age_unknown']='Es gibt keine Aufzeichnung darüber, wie lange sie schon verwendet wird oder wann sie zuletzt gespeichert oder bearbeitet wurde.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='„Fragen“ teilt demjenigen, der diese Datei geöffnet hat, mit, dass Sie sie haben möchten, und ändert sonst nichts. „Schreibgeschützt öffnen“ lässt Sie sie ansehen und beliebig ändern, ohne hier speichern zu können. „Sperre aufheben“ lässt Sie über die Datei speichern; die ungespeicherte Arbeit der anderen Person geht dabei nicht verloren, aber sie kann hier nicht mehr speichern, und jemand muss die beiden möglicherweise von Hand zusammenführen.';
$ec_lang['lpn_lock_ask']='Fragen';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Wen sollen wir als Anfragenden nennen? Geben Sie beispielsweise Ihre Initialen ein. Sie werden zusammen mit der Sperre dieser Datei auf unserem Server gespeichert, für wen auch immer sie geöffnet hat, und innerhalb von 30 Tagen gelöscht.';
$ec_lang['lpn_lock_ask_sent']='Wir haben denjenigen, der diese Datei geöffnet hat, gebeten, sie zu schließen. Er sieht dies innerhalb einer Minute, sofern seine Seite noch geöffnet ist. Sonst hat sich nichts geändert, und die Datei gehört ihm weiterhin, bis er sie schließt.';
$ec_lang['lpn_lock_ask_failed']='Ihre Nachricht konnte nicht zugestellt werden. Entweder hat gerade niemand diese Datei geöffnet, oder der Server war nicht erreichbar.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Diese Datei wurde nicht geöffnet, und hier hat sich nichts geändert. Jemand anderes hat sie noch geöffnet.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Datei als neue Kopie kennzeichnen?';
$ec_lang['lpn_copy_body']='Diese Datei gibt an, dass sie am {date} erstellt wurde, und dieser Browser erkennt sie nicht. Ist sie die Originaldatei (dieselbe Sperre behalten) oder eine Kopie (neue Sperre erzeugen)?';
$ec_lang['lpn_copy_body_nodate']='Dieser Browser erkennt diese Datei nicht. Ist sie die Originaldatei (dieselbe Sperre behalten) oder eine Kopie (neue Sperre erzeugen)?';
$ec_lang['lpn_copy_original']='Original; dieselbe Sperre behalten';
$ec_lang['lpn_copy_copy']='Eine Kopie; neue Sperre erzeugen';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} wurde als Original geöffnet, an einen neuen Ort verschoben. Speichern schreibt jetzt in diese Datei.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} wurde als Kopie mit einer neuen Sperre geöffnet und gespeichert.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} als Kopie geöffnet, mit einer neuen Sperre, die beim nächsten Speichern der Datei mitgespeichert wird.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} möchte diese Datei bearbeiten. Speichern Sie Ihre Arbeit, sobald Sie bereit sind, und verwenden Sie Datei, Projekt schließen, um sie zu übergeben.';
$ec_lang['lpn_ago_seconds']='{n} Sekunden';
$ec_lang['lpn_ago_minutes']='{n} Minuten';
$ec_lang['lpn_ago_hours']='{n} Stunden';
$ec_lang['lpn_ago_days']='{n} Tagen';
$ec_lang['lpn_ago_unknown']='einer unbekannten Zeit';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Meldungen';
$ec_lang['lpn_msglog_heading']='Neueste Meldungen';
$ec_lang['lpn_msglog_empty']='Noch keine Meldungen.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='vor {x}';
$ec_lang['lpn_msglog_note']='Neueste zuerst. Diese Seite behält die letzten {n} Meldungen, solange sie geöffnet ist, und speichert sie nicht auf Ihrem Computer.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Schreibgeschützt: {name} hat diese Datei geöffnet. Alles hier kann geändert, aber nicht gespeichert werden. Verwenden Sie Datei, Speichern unter, um in einer anderen Datei zu speichern.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Achtung: Der Server konnte nicht erreicht werden, um eine Sperre für dieses Projekt zu prüfen oder anzulegen, daher kann ein anderer Benutzer dieselbe Datei gleichzeitig bearbeiten. Eine Meldung erscheint, wenn die Sperrfunktion wieder funktioniert.';
$ec_lang['lpn_lock_storage_error']='Achtung: Diese Seite kann keine Sperrdatensätze speichern, daher kann ein anderer Benutzer dieselbe Datei gleichzeitig bearbeiten. Dies ist ein Konfigurationsfehler des Servers, der von dieser Seite aus nicht behoben werden kann: Der Sperrordner ist für den Webserver nicht beschreibbar.';
$ec_lang['lpn_lock_full_error']='Achtung: Auf dieser Seite ist kein Speicherplatz mehr für Sperrdatensätze vorhanden, daher kann ein anderer Benutzer dieselbe Datei gleichzeitig bearbeiten. Dies ist ein Konfigurationsfehler des Servers, der von dieser Seite aus nicht behoben werden kann.';
$ec_lang['lpn_lock_not_asked']='Für dieses Projekt ist die Sperrfunktion nicht aktiv, daher kann ein anderer Benutzer dieselbe Datei gleichzeitig bearbeiten. Dieses Projekt hat noch keinen Bezeichner; durch das Speichern in einer Datei erhält es einen.';
$ec_lang['lpn_lock_restored']='Die Sperrfunktion ist wiederhergestellt, und diese Datei kann jetzt gespeichert werden.';
$ec_lang['lpn_lock_dismiss']='Diese Meldung ausblenden';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Das Projekt wird in einer Datei auf diesem Computer gespeichert. Es wird nur gespeichert, wenn Sie speichern, und zu keinem anderen Zeitpunkt.';
$ec_lang['lpn_file_training_2']='Damit niemals zwei Personen gleichzeitig dieselbe Datei bearbeiten, verzeichnet diese Seite, wer sie geöffnet hat. Hat jemand sie bereits geöffnet, kann sie dennoch zur Ansicht geöffnet oder als Kopie behalten werden.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='Beim ersten Speichern fragt der Browser, ob diese Seite die Datei bearbeiten darf. Die Anfrage kommt vom Browser, nicht von dieser Seite, und die Berechtigung ist erforderlich, damit Speichern in die Datei schreiben kann. Sie wird meist nur einmal pro Datei angefordert.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Datei erneut auswählen';
$ec_lang['lpn_file_reconnect']='Verbindung zu dieser Datei wiederherstellen';
$ec_lang['lpn_file_reconnect_alert']='Dieses Projekt stammt aus {file}. Ihr Browser benötigt erneut Ihre Erlaubnis, bevor er hineinschreiben kann. Unten erneut verbinden.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='Das ist dieselbe Datei, die jemand anderes geöffnet hat, daher kann nicht darüber gespeichert werden. Wählen Sie eine andere Datei oder einen anderen Namen.';
$ec_lang['lpn_saveas_overwrites_project']='Diese Datei enthält bereits ein anderes Projekt, {name}. Hier zu speichern ersetzt es vollständig. Fortfahren?';
$ec_lang['lpn_saveas_overwrites_newer']='Diese Datei hat sich geändert, seit Sie sie zuletzt gesehen haben, daher hat mit ziemlicher Sicherheit jemand anderes darin gespeichert. Hier zu speichern ersetzt dessen Version durch Ihre. Fortfahren?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Name für dieses Projekt';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='{closed} geschlossen. Zeigt jetzt {opened}.';
$ec_lang['lpn_status_closed_empty']='{closed} geschlossen. Ein neues leeres Projekt wurde gestartet.';
$ec_lang['lpn_storage_full']='Nicht gespeichert. Der Browserspeicher ist voll oder nicht verfügbar, daher gehen Ihre letzten Änderungen beim Schließen dieses Tabs verloren.';
$ec_lang['lpn_storage_unreadable']='Nicht gespeichert. Dieses Projekt konnte nicht aus dem Browserspeicher gelesen werden. Seine gespeicherte Kopie bleibt genau so erhalten, wie sie ist, und wird nicht überschrieben, daher wird auf diesem Tab nichts gespeichert. Öffnen Sie eine Datei oder erstellen Sie ein neues Projekt, um weiterzuarbeiten.';
// The About box's one translatable sentence (Task 625). The LICENCE NAME itself is deliberately
// inside it in English: the FSF asks that "GNU General Public License" not be translated, and a
// translated licence name is a different licence as far as a reader checking it is concerned.
// The one-time cue that points from the toolbar up to the menu bar (Task 625). Says where the
// menus ARE rather than what they contain: a reader who has not noticed the row does not need a
// list of it, they need to look up once.
// **THE WAY HOME IS A HELP ROW NOW** (Tom, 2026-09-11). This was `lpn_menu_home_tip`, the tip on
// a product mark at the far left of the menu bar; the mark is gone and the row replaced it, on
// his instruction: *"Help menu to include Welcome Page ... as last item in top group."* The key
// was never translated, having lived for less than a day, so renaming it costs nothing.
//
// The DOMAIN is not in the label: a Help row sits among other rows that name what they do, and
// "Welcome page" is what this one does. The address belongs in the browser's status bar, where a
// link's destination is already shown.
// The About box's second link (MAH, browsing on 2026-09-11, relayed by Tom: *"I noticed that
// About often has a 'Credits' link."* He is right, and this one has somewhere real to point --
// librewaternet.org/credits.html, which is the About-EPANET page that survived not-epanet.org).
$ec_lang['lpn_about_credits']='Mitwirkende';
$ec_lang['lpn_about_source']='Quellcode';
$ec_lang['lpn_help_welcome']='Willkommensseite';
$ec_lang['lpn_about_license']='Lizenziert unter der GNU General Public License v3.0 oder später.';
$ec_lang['lpn_about_dedication']='Du bist für immer geliebt und geschätzt, du hast nichts zu befürchten, und du machst nicht alles kaputt.';
$ec_lang['lpn_notes_1_term']='Wie es gelöst wird';
// **IT NAMED THE WRONG SOLVER** (Tom, 2026-09-10: *"Wrong facts."*). It said every moment "is
// solved with the global gradient algorithm", which describes the BUILT-IN solver -- and Task 605
// retired that one from view: EPANET is the default and the built-in one answers only when EPANET
// cannot be fetched. dev/lpn-spike/eps-net3-harness.js reproduces EPA's own published 24-hour
// Net3 report at all 25 reporting steps.
// **THE FALLBACK SENTENCE LEFT THIS NOTE 2026-09-11** (Tom: *"I am not sure that mentioning the
// EPANET solver being unavailable for download makes sense ... the case for the note is
// vanishingly small."*). His premise is not quite right -- the app IS offline-capable, so a
// returning visitor with the page cached and the engine not cached is a real state, and Task 608
// shrank it further by fetching the engine before anybody is waiting. But the conclusion holds on
// a better reason: **the reader is already told, at the moment it happens, by
// lpn_time_no_engine and lpn_engine_unavailable.** A note everybody reads should not carry a
// failure explanation that the failure itself delivers. Task 605's rule is untouched -- every
// sentence a reader meets only when something has gone wrong SURVIVES, and those two are it.
$ec_lang['lpn_notes_1_def']='Standardmäßig wird das Netz vom EPANET-Löser berechnet. Ist eine Gesamtlaufzeit festgelegt, wird jeder Berichtszeitschritt der Reihe nach berechnet: Tanks füllen und leeren sich, Entnahmen folgen ihren Mustern, und die Werkzeugleiste spielt den Lauf ab. Ist <strong>Den eingebauten Löser verwenden</strong> ausgewählt, wird stattdessen das Netz vom eingebauten Löser berechnet, einschließlich einer Simulation mit erweitertem Zeitraum und einer EPANET-MSX-Analyse. Eingaben, die EPANET nicht akzeptiert, akzeptiert auch der eingebaute Löser nicht, und die Statusleiste meldet es.';
$ec_lang['lpn_notes_2_term']='Was hier nicht abgedeckt ist';
// **"Water quality chemistry is not modeled" WAS FLATLY FALSE** (Tom, 2026-09-10: *"Wrong
// facts."*). A reacting chemical, bulk and wall reaction coefficients and a limiting
// concentration all ship -- see lpn_quality_chemical and the lpn_reaction_* keys below. The note
// had not been read since the water-quality work landed, and it was telling every visitor in 27
// languages that a feature they can see on the screen does not exist.
//
// **THE TERM IS NOW "What it does not do", AND WHAT GOES IN IT IS TOM'S CALL.** Naming an
// omission is a public claim about scope, and this file's history says those go wrong in the
// confident direction; the one omission stated here is the one nothing in this tree implements
// or claims to. Do not lengthen the list without him.
$ec_lang['lpn_notes_2_def']='Druckstoß und Wasserschlag werden nicht abgebildet: Alle Ergebnisse gelten für stationäre oder langsam veränderliche Strömung, nicht für die transiente Druckwelle durch schnelles Schließen eines Ventils. <strong>Wasseralter</strong>, Quellenverfolgung, ein reagierender Stoff und die Wasserqualität mit mehreren Spezies aus einer angehängten EPANET-MSX-Datei werden abgebildet.';
$ec_lang['lpn_notes_3_term']='Projekte speichern';
$ec_lang['lpn_notes_3_def']='Jedes Projekt ist ein Tab, und jeder Tab wird während der Arbeit in diesem Browser gespeichert. Das Löschen der Browserdaten löscht sie alle, deshalb gehört die Arbeit in eine Datei: <strong>Datei</strong>, <strong>Speichern</strong> unter. Ein Sternchen an einem Tab bedeutet, dass er Änderungen enthält, die nicht in einer Datei stehen, und das Schließen dieses Tabs fragt zuerst nach. Es wird nie in eine Datei geschrieben, wenn nicht <strong>Speichern</strong> oder <strong>Speichern unter</strong> gewählt wird. In manchen Browsern verbindet sich ein Projekt mit der Datei, in der es gespeichert wird, und <strong>Datei</strong>, <strong>Speichern</strong> schreibt von da an in dieselbe Datei zurück; in anderen ist keine Verbindung möglich, sodass <strong>Speichern</strong> deaktiviert ist und nur <strong>Speichern unter</strong> verfügbar ist. Diese Website hält fest, wer eine Projektdatei geöffnet hat, damit zwei Personen nicht übereinander schreiben. Das Öffnen einer Datei, die ein Kollege bereits geöffnet hat, bietet <strong>Fragen</strong>, <strong>Schreibgeschützt öffnen</strong> und <strong>Deren Sperre aufheben</strong> an. Ist der Server nicht erreichbar, weist eine Warnung darauf hin, dass ein anderer Benutzer dieselbe Datei gleichzeitig bearbeiten kann.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Pumpenkennlinie';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Eine Pumpenkennlinie wird unter <strong>Wasser</strong>, <strong>Bibliotheken</strong> als Kennlinie vom Typ <strong>Pumpendruckhöhe</strong> eingegeben, und die Pumpe nennt diese Kennlinie in <strong>Eigenschaften</strong>. Beide Löser lesen sie so, wie EPANET sie liest. Ein Punkt verwendet die Regel von EPANET: Die Druckhöhe bei Durchfluss null ist das 1,33334-Fache der eingegebenen Druckhöhe, und der höchste Durchfluss ist das 2-Fache des eingegebenen Durchflusses. Eine Kennlinie mit einem Punkt und eine Kennlinie mit drei Punkten, die bei Durchfluss null beginnt, werden als H = H₀ − aQ^b angepasst, wobei H die von der Pumpe hinzugefügte Druckhöhe und Q der durch sie fließende Durchfluss ist, und die Zeile <strong>Gleichung</strong> zeigt die Anpassung. Jede andere Kennlinie (zwei Punkte, drei Punkte, die nicht bei Durchfluss null beginnen, oder vier und mehr Punkte) wird als gerade Linien zwischen ihren Punkten verwendet, und die erste und die letzte Linie werden über die Enden der Kennlinie hinaus verlängert. Eine Pumpe, für die weder eine Kennlinie noch eine Leistung angegeben ist, fügt keine Druckhöhe hinzu. Die Kennlinie wird nicht dort abgeschnitten, wo die Druckhöhe null erreicht, sodass ein Durchfluss, den die Kennlinie nicht liefern kann, eine negative Druckhöhe ergibt. Die Lösung ist eine größere Pumpe oder eine kleinere Entnahme, nicht eine andere Kennlinie.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Hilfe zu Tabellenspalten';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Überschrift anklicken</td><td>Spalte auswählen</td></tr><tr><td>Ctrl+click oder Shift+click auf eine weitere Überschrift</td><td>Spaltenauswahl hinzufügen oder erweitern</td></tr><tr><td>Ziehen oder <strong>Spalten verwalten…</strong> im Rechtsklick- oder ⋮-Menü verwenden</td><td>Ausgewählte Spalte(n) verschieben (neu anordnen)</td></tr><tr><td>Mit dem Zeiger über die obere Ecke einer Überschrift fahren, oder eine Überschrift auswählen oder per Tab erreichen</td><td>Menü ⋮ und Sortierpfeil.</td></tr><tr><td>Überschrift rechtsklicken oder ⋮-Menü in der oberen rechten Ecke der Überschrift</td><td>Ausblenden, <strong>Alle anzeigen</strong> oder Sichtbarkeit und Reihenfolge verwalten</td></tr><tr><td>Pfeilsymbol in der oberen rechten Ecke der Überschrift</td><td>Nach Spalte sortieren</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Tastenkürzel der Tabelle';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Pfeiltasten</td><td>Navigieren.</td></tr><tr><td>Tab, Enter</td><td>Eingabe abschließen und eine Zelle nach rechts (Tab) oder nach unten (Enter) wechseln.</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Eine Zelle zurück (Shift+Tab) oder nach oben (Shift+Enter) wechseln.</td></tr><tr><td>Shift+Pfeiltasten</td><td>Auswahl erweitern.</td></tr><tr><td>Ctrl+C</td><td>Auswahl kopieren.</td></tr><tr><td>Ctrl+D</td><td>Auswahl von ihrer obersten Zeile aus nach unten ausfüllen.</td></tr><tr><td>Ctrl+Enter</td><td>Auswahl mit dem Wert der aktiven Zelle ausfüllen.</td></tr><tr><td>Ctrl+A</td><td>Die gesamte Tabelle auswählen.</td></tr><tr><td>Ctrl+Shift+V</td><td>Als reinen Text positionsweise ab der Zelle einfügen. Das einzige Einfügen, das eine ID ändern kann.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Zum nächsten oder vorherigen Tab wechseln, ob Tabelle oder Diagramm.</td></tr><tr><td><strong>Entf</strong></td><td>Die aktive Zelle leeren. Um einen ausgewählten Bereich zu leeren, klicken Sie mit der rechten Maustaste und wählen <strong>Löschen</strong>.</td></tr><tr><td>F2</td><td>Eine Zelle zum Bearbeiten öffnen.</td></tr><tr><td>Esc</td><td>Eine Bearbeitung <strong>abbrechen</strong>.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Farbbandgrenzen bleiben gleich';
$ec_lang['lpn_notes_color_def']='Die <strong>Grenzen der Farbbänder</strong> werden festgelegt, wenn eine Klassifizierungsmethode für die Daten gewählt wird. Sie werden nicht bei jedem Zeitschritt neu festgelegt, denn dann würden die Farben bei jedem Schritt etwas Neues bedeuten, was für die Visualisierung eines Systems nicht hilfreich ist. Ein Szenario zeigt die Grenzen von Basis. EPANET arbeitet auf dieselbe Weise. Um neue Grenzen zu erhalten, wählen Sie erneut eine Methode oder geben Sie Grenzen ein.';
$ec_lang['lpn_notes_engine_term']='Welches EPANET diese Seite verwendet';
$ec_lang['lpn_notes_engine_def']='Der EPANET-Löser auf dieser Seite ist OWA-EPANET 2.3.5, veröffentlicht am 20. Februar 2025. EPANET wird von Open Water Analytics entwickelt, einer Gemeinschaft, die mit der US-amerikanischen Umweltschutzbehörde zusammenarbeitet, die im Dezember 2019 Version 2.2.0 veröffentlichte. Der Löserbericht (Lauf) nennt es 2.3.05, weil die Engine die letzte Zahl zweistellig schreibt. Es erreicht diese Seite über epanet-js 0.9.0 von Luke Butler unter der MIT-Lizenz und läuft im Browser: Das Netz wird nie an einen Server gesendet, um gelöst zu werden.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Beispiel an Net1: eine Pumpe jenseits ihrer Kennlinie';
$ec_lang['lpn_guide_nt_example_def']='Öffnen Sie das Beispiel Net1 und wählen Sie <strong>Wasser</strong>, <strong>Bibliotheken</strong>. Kennlinie 1, Pump Curve for Pump 9, hat einen Punkt, 1500 gpm bei 250 ft. Die Druckhöhe bei Durchfluss null beträgt 333,3 ft und der höchste Durchfluss 3000 gpm. Bei 3500 gpm, also jenseits des Endes der Kennlinie, ergibt die Kennlinie eine Druckhöhe von −120,4 ft. Der EPANET-Löser meldet dieselbe Druckhöhe, einen Verlust von 120,4 ft an der Pumpe, und warnt, dass Pumpen nicht genug Durchfluss oder Druckhöhe liefern können.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Öffnen Sie das Beispiel Net1, drücken Sie Strg+K und tippen Sie critical. Menüs zeigt die Zeile <strong>Kritikalitätsanalyse…</strong> unter <strong>Wasser</strong>, <strong>Analysieren</strong>. Felder zeigt die Einträge, die sie erwähnen, darunter <strong>Suchen und ersetzen</strong>, <strong>Löschwasserprüfung</strong> und <strong>Kritikalitätsanalyse</strong> sowie diesen Eintrag. Das Wählen der Zeile zeigt, wo <strong>Kritikalitätsanalyse…</strong> im Menü <strong>Analysieren</strong> steht, und führt sie nicht aus.</p>';
$ec_lang['lpn_id_invalid']='Geben Sie eine ID ohne Leerzeichen und ohne Anführungszeichen ein.';
$ec_lang['lpn_id_taken']='Diese ID wird bereits verwendet.';
$ec_lang['lpn_diag_no_fixed_head']='Fügen Sie ein Reservoir oder einen Tank hinzu. Das Netz benötigt mindestens einen bekannten Wasserspiegel, bevor es gelöst werden kann.';
$ec_lang['lpn_diag_dangling_link']='Ein Rohr oder eine Pumpe ist mit einem Knoten verbunden, der nicht mehr existiert:';
$ec_lang['lpn_diag_unreachable']='Diese Knoten haben keinen Weg zu einem Reservoir oder Tank:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='In diesem Lauf nicht berücksichtigt, weil von ihnen kein Weg zu einem Reservoir oder Tank führt: {ids}';
// BOTH OF THESE NAME THE VALVES. The page ends each one with a list of IDs, which is the reason
// this calculator writes its own messages instead of showing EPANET\'s numbered errors: a person
// looking at a drawing can act on \'V3\' and can do nothing at all with \'error 110\'.
// ---- Warming the EPANET solver (Tom, 2026-08-14) ----
// The 664 KB solver is fetched the moment a network first needs it -- when an active valve type is
// chosen, when the solver is switched on, or when a project arrives already holding one -- because
// that is the moment the user is still online. These three say what is happening in plain terms,
// and the point of all three is the SECOND half of each sentence: the fetch happens once and then
// the network works offline. A message that only said "downloading" would explain the wait without
// explaining why it is worth it.
// TWO PAIRS, because the same fetch has two reasons and one message cannot be true of both.
// Tom turned the solver ON and was told about VALVES he had not created (2026-08-14). The valve
// pair is right when a valve triggered the fetch; the plain pair is right when the user simply
// chose the solver.
$ec_lang['lpn_engine_fetching']='Der EPANET-Löser wird heruntergeladen. Der Download erfolgt einmal; danach ist er auf diesem Gerät gespeichert und funktioniert offline.';
$ec_lang['lpn_engine_ready']='Der EPANET-Löser ist jetzt auf diesem Gerät gespeichert und funktioniert offline.';
$ec_lang['lpn_engine_unavailable']='Der EPANET-Löser konnte nicht heruntergeladen werden, daher berechnet der eingebaute Löser dieses Netz. Nach einer einmaligen Internetverbindung ist der EPANET-Löser auf diesem Gerät gespeichert.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Der EPANET-Löser konnte nicht heruntergeladen werden, daher berechnet der eingebaute Löser dieses Netz. {reason}';
$ec_lang['lpn_engine_needed_loading']='EPANET-Löser wird geladen, während Sie bauen. Ergebnisse stehen zur Verfügung, sobald das Laden abgeschlossen ist.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Ladefortschritt des Lösers';
$ec_lang['lpn_engine_wait']='Löser wird geladen. Ergebnisse verzögern sich kurz. Arbeiten Sie weiter.';
$ec_lang['lpn_engine_wait_pct']='Löser zu {percent}% geladen.';
$ec_lang['lpn_engine_wait_bytes']='Löser bisher {kb} KB geladen. Die Gesamtgröße ist nicht bekannt, daher ist der Fortschritt in Prozent unbekannt.';
$ec_lang['lpn_engine_needed_failed']='Der EPANET-Löser wurde noch nicht geladen und kann jetzt nicht geladen werden, daher berechnet der eingebaute Löser dieses Netz. EPANET wird geladen, sobald Sie mit dem Internet verbunden sind.';
$ec_lang['lpn_engine_needed_failed_why']='Der EPANET-Löser konnte nicht geladen werden, daher berechnet der eingebaute Löser dieses Netz. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Diese Ventile sind direkt an ein Reservoir oder einen Tank angeschlossen, wodurch die Druckhöhe an diesem Knoten festliegt; das Ventil hat daher nichts zu regeln. Setzen Sie ein kurzes Rohr zwischen das Ventil und das Reservoir oder den Tank:';
$ec_lang['lpn_diag_not_converged']='Es wurde keine Lösung gefunden. Prüfen Sie auf Werte, die in der Realität unmöglich sind, etwa einen Durchmesser von null.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Die Berechnung hat nicht konvergiert. Diese Zahlen sind der letzte Versuch, keine Lösung. Verwenden Sie sie nicht.';
$ec_lang['lpn_diag_not_converged_trials']='Sie wurde nach {iterations} Versuchen abgebrochen.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Sie wurde nach {iterations} Versuchen bei einem relativen Fehler von {error} abgebrochen, der die Genauigkeitseinstellung von {accuracy} nicht erreicht hat.';
$ec_lang['lpn_field_roughness']='Rauheit';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams-C. Eine höhere Zahl bedeutet ein glatteres Rohr: etwa 150 für neuen Kunststoff, 130 für neuen Stahl oder Guss, und 100 für altes Rohr.';
$ec_lang['lpn_field_length']='Länge';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Rohrlänge. Ist Automatisch ausgewählt, wird die Länge entlang des Gefälles gemessen: die gezeichnete Länge, kombiniert mit dem Höhenunterschied zwischen den beiden Endknoten.';
$ec_lang['lpn_field_from']='Von';
$ec_lang['lpn_field_to']='Bis';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Kein Knoten hat die ID {id}.';
$ec_lang['lpn_link_end_same']='Von und Nach müssen verschiedene Knoten sein.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Rohr {id} an diesem Knoten teilen?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, Stützpunkt {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} an der Position von {target} platziert. Die beiden Knoten sind nicht verbunden.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} an die Position von {target} verschoben. Die beiden Knoten sind nicht verbunden.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, Punkt {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Ventiltyp';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Ventiltyp. Ein Drosselventil (TCV) bewirkt einen festen Verlust. PRV, PSV und FCV halten einen Druck oder einen Durchfluss und öffnen sich vollständig, schließen sich oder schließen sich teilweise, wenn sich die hydraulischen Bedingungen ändern. Ein PBV baut einen festen Druck ab, und ein GPV folgt einer Druckverlustkurve. Die Typen steuern unterschiedliche hydraulische Eigenschaften, daher können Einstellungen beim Wechsel des Typs verloren gehen.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Drossel (TCV)';
$ec_lang['lpn_valve_type_prv']='Druckmindernd (PRV)';
$ec_lang['lpn_valve_type_psv']='Druckhaltend (PSV)';
$ec_lang['lpn_valve_type_fcv']='Durchflussregelnd (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Druckabbau (PBV)';
$ec_lang['lpn_valve_type_gpv']='Allzweck (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Druckabfall';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='Der Druck, den das Ventil abbaut. Ein Druckabbau-Ventil nimmt immer genau diesen Druck weg, unabhängig von der Fließrichtung des Wassers. Es handelt sich um einen Abfall über das Ventil, nicht um einen zu haltenden Druck.';
$ec_lang['lpn_inp_drop_gpv_curve']='Dieses Ventil verweist auf eine Druckverlustkennlinie, die nicht in der Datei enthalten ist. Das Ventil wurde ohne Kennlinie importiert und bleibt daher vollständig offen, bis eine Kennlinie gewählt wird.';
$ec_lang['lpn_gpv_curve_source']='Ventil-Druckverlustkurve';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='Die Kennlinie im Bibliotheken-Feld, die den Druckverlust durch dieses Ventil bei jedem Durchfluss angibt. Mehrere Ventile können dieselbe Kennlinie verwenden, und eine dortige Änderung wirkt sich auf alle aus.';
$ec_lang['lpn_field_valve_setting_pressure']='Solldruck';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Ein druckminderndes Ventil hält den Druck auf seiner stromabwärtigen Seite bei oder unter diesem Wert. Ein druckhaltendes Ventil hält den Druck auf seiner stromaufwärtigen Seite bei oder über diesem Wert.';
$ec_lang['lpn_field_valve_setting_flow']='Solldurchfluss';
$ec_lang['lpn_field_valve_setting_flow_tip']='Maximaler Durchfluss durch das Ventil. Ist der Durchfluss kleiner als dieser Wert, ist das Ventil vollständig geöffnet und verursacht keinen Verlust.';
$ec_lang['lpn_field_valve_setting']='Einstellung';
$ec_lang['lpn_field_valve_setting_loss']='Verlustbeiwert';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Vom Drosselventil abgebaute Druckhöhe, als Vielfaches der Geschwindigkeitshöhe. 0 steht für ein vollständig geöffnetes Ventil. Dieser eine Wert ist der gesamte Verlust eines Drosselventils.';
$ec_lang['lpn_field_valve_diameter_tip']='Durchmesser der Ventilöffnung. Aus diesem Durchmesser wird die Geschwindigkeit durch das Ventil berechnet, und aus dieser Geschwindigkeit der Verlust.';
$ec_lang['lpn_field_valve_km_tip']='Verlust am Ventilkörper bei vollständig geöffnetem Ventil, zusätzlich zu jedem Verlust aus der Ventileinstellung. Er wird als Vielfaches der Geschwindigkeitshöhe angegeben. Mit 0 wird er vernachlässigt.';
$ec_lang['lpn_field_km']='Örtlicher (Einzel-)Verlustbeiwert, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Einzelverlust, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Pumpenkennlinie';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='Die Kennlinie im Bibliotheken-Feld, die die von dieser Pumpe bei jedem Durchfluss hinzugefügte Druckhöhe angibt. Mehrere Pumpen können dieselbe Kennlinie verwenden, und eine dortige Änderung wirkt sich auf alle aus.';
// **"THE NOTES BELOW" DO NOT EXIST ON THIS PAGE** (Tom, 2026-09-05: *"There are no notes below.
// It's in Help, Notes on this page."*). Every other calculator in this suite is a form with its
// notes printed under it, and this sentence was written in that habit; the map page is a full-window
// drawing surface and its notes are a Help row. The sentence now names the row the way the menu
// does. Reworded in English only, so the 26 translations are stale until the next sprint resyncs
// them -- `detect_english_drift.php` is what carries that.
// **THE PUMP'S OWN EFFICIENCY, ON THE PUMP** (Tom, 2026-09-05: *"The pump has no efficiency of its
// own, and I don't see an interface for that."*). Three states and three sentences, because "this
// pump has no curve" and "this pump names a curve the file never stated" reach the same arithmetic
// by different roads and only one of them is a problem the reader can act on.
//
// {name} and {percent} are placeholders and not concatenation (Task 193): a language that puts the
// curve name first, or wraps a percentage in its own punctuation, cannot express a prefix sandwich.
// **THE ELEMENT'S DESCRIPTION** (Task 674). EPANET's own word, and EPANET's own Property Editor row:
// the terminology rule decides it, and there is no vocabulary collision here of the kind Label and
// Text have. EPANET carries it as the trailing comment on the element's own row in the file, which is
// where this page now reads and writes it; until Task 674 it was read nowhere and every imported
// description was discarded in silence.
$ec_lang['lpn_field_desc']='Beschreibung';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Tag';
// Tom, 2026-09-06, in dev/new-english-keys.md, answering Wave 0's finding that a bare 'Tag'
// reads as markup or as a price tag in most languages: Add _syn 'Tag or user defined field
// possibly for grouping assets possibly in pressure zones'. His sentence is the commentary,
// verbatim and right of the pipe; the substitutable half is left of it, because the generator
// strips commentary by POSITION and a whole sentence on the left ships to 26 agents as a
// synonym list.
// Edited by TGH 2026-09-07
// ROADMAP Task 247. Tom's own words, given verbatim on 2026-09-19 when he shortened the label from
// "Services at this customer" to "Number of services": the short label loses the "at this customer"
// that told a translator WHOSE services are being counted, and this is where that goes back.
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tag_tip']='Ein Tag kann jede Bedeutung haben, die Sie benötigen, etwa eine Druckzone oder einen Arbeitsauftrag. Keine Berechnung hier oder in EPANET liest ihn aus. Ein Tag ist ein einziges Wort: EPANET liest nur bis zum ersten Leerzeichen, daher wird ein Leerzeichen schon bei der Eingabe abgelehnt. Er wird in die EPANET-Datei übernommen und aus ihr gelesen.';
$ec_lang['lpn_pump_effic_curve']='Pumpenwirkungsgradkurve';
$ec_lang['lpn_pump_effic_curve_tip']='Die Kennlinie im Bibliotheken-Feld, die angibt, wie effizient diese Pumpe bei jedem Durchfluss ist. Mehrere Pumpen können dieselbe Kennlinie verwenden, und eine Änderung dort wirkt sich auf alle aus. Diese Pumpe enthält nur den Verweis; die Punkte selbst werden unter Bibliotheken, Kennlinien gelesen und bearbeitet.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Keine Kennlinie gewählt';
// **THE CHOOSER OFFERS NO WAY TO MAKE A CURVE** (Tom, 2026-09-05: *"Pump properties has no 'New
// curve...' button. And it shouldn't unless that's a link to the Curves library."*). It offered
// one, and it made curve DATA from inside a pump's properties. This is the link that replaced it,
// and it opens the box rather than describing where it is.
// {name} and {ids} are placeholders and not concatenation (Task 193). Said only when a second
// element is really on the curve: a table on one element's popup reads as that element's own, and
// the moment it is not is exactly the moment an edit here moves somebody else's answer.
// A curve of more than three points is READ-ONLY on the popup: this table offers three rows because
// the page fits a head curve from at most three points, and shrinking a manufacturer's curve to fit
// a widget is what the curve library exists to have stopped.
// **WHAT A CURVE DESCRIBES, AND EPANET HAS EXACTLY FOUR** (Tom, 2026-09-05: *"there will be four
// kinds of curve, Pump (head), (Pump) Efficiency, (Tank) Volume, and Headloss. Right?"*). The kind
// decides the two column headings and their units. EPANET states it in a `;PUMP:`-style comment
// above the curve's own rows, which this page reads and writes back, so a curve nothing references
// still knows what it is.
$ec_lang['lpn_curve_kind_head']='Pumpenkennlinie';
$ec_lang['lpn_curve_kind_effic']='Pumpenwirkungsgrad';
$ec_lang['lpn_curve_kind_volume']='Tankvolumen';
$ec_lang['lpn_curve_kind_headloss']='Ventil-Druckverlust';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Art nicht angegeben';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Volumen';
$ec_lang['lpn_pump_effic_col']='Wirkungsgrad';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Für diese Pumpe ist keine Wirkungsgradkurve gewählt, daher läuft sie mit dem für das gesamte Netz eingestellten Wirkungsgrad von {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Diese Pumpe verweist auf eine Wirkungsgradkurve namens {name}, die in diesem Projekt nirgends definiert ist, daher läuft sie mit dem für das gesamte Netz eingestellten Wirkungsgrad von {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Modus: Auswählen. Wählen Sie ein Element, eine Beschriftung oder einen Text aus, um diese anzuzeigen oder zu ändern. Ziehen Sie, um einen Knoten, eine Beschriftung oder einen Text zu verschieben. Verwenden Sie das Werkzeug Stützpunkte, um die Biegungen eines Rohrs hinzuzufügen oder zu entfernen.';
$ec_lang['lpn_mode_delete']='Modus: Löschen. Klicken Sie auf der Karte auf ein Element, um es zu löschen.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Modus: Stützpunkte. Die Stützpunkte jedes Rohrs werden als kleine quadratische Griffe angezeigt. Geben Sie einen Punkt auf einem Rohr an, um einen Stützpunkt hinzuzufügen, wählen Sie einen Griff aus, um ihn zu entfernen, oder ziehen Sie einen Griff, um ihn zu verschieben. In diesem Modus lässt sich sonst nichts auf der Karte ändern.';
$ec_lang['lpn_mode_zoom_window']='Modus: Fenster zoomen. Geben Sie zwei gegenüberliegende Ecken eines Rechtecks auf der Karte an, oder ziehen Sie eines auf, um dorthin zu zoomen.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Nichts ist ausgewählt. Wählen Sie zuerst ein Element auf der Karte aus, und drücken Sie dann Entf.';
$ec_lang['lpn_mode_add_junction']='Modus: Entnahmeknoten hinzufügen. Geben Sie einen Ort auf der Karte an, um einen Entnahmeknoten zu platzieren. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_reservoir']='Modus: Reservoir hinzufügen. Geben Sie einen Ort auf der Karte an, um ein Reservoir zu platzieren. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_tank']='Modus: Tank hinzufügen. Geben Sie einen Ort auf der Karte an, um einen Tank zu platzieren. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_pipe']='Modus: Rohr hinzufügen. Wählen Sie einen Anfangsknoten und dann einen Endknoten aus, um sie zu verbinden. Geben Sie Punkte im freien Raum dazwischen an, um die Linie zu biegen, oder drücken Sie Esc, um neu zu beginnen. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_pump']='Modus: Pumpe hinzufügen. Wählen Sie einen Anfangsknoten und dann einen Endknoten aus, um sie zu verbinden. Geben Sie Punkte im freien Raum dazwischen an, um die Linie zu biegen, oder drücken Sie Esc, um neu zu beginnen. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_valve']='Modus: Ventil hinzufügen. Wählen Sie einen Anfangsknoten und dann einen Endknoten aus, um sie zu verbinden. Geben Sie Punkte im freien Raum dazwischen an, um die Linie zu biegen, oder drücken Sie Esc, um neu zu beginnen. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Modus: Text hinzufügen. Geben Sie einen Ort auf der Karte an, um einen Text zu platzieren. Geben Sie einen Ort nahe einem Knoten an, um den Text an diesem Knoten zu befestigen. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_chain']='Modus: Entnahmeknoten-Rohr-Kette. Geben Sie einen Punkt auf der Karte an, um einen Entnahmeknoten hinzuzufügen, und geben Sie dann jeden weiteren Punkt an, um ein Rohr und einen Entnahmeknoten hinzuzufügen. Geben Sie einen vorhandenen Knoten an, um von ihm aus fortzufahren. Drücken Sie Esc, um die Kette zu beenden. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_mode_add_shape']='Modus: Figur hinzufügen. Geben Sie jeden Punkt an. Geben Sie den letzten Punkt erneut an oder drücken Sie Enter, um abzuschließen; geben Sie den ersten Punkt an, um ein Polygon zu schließen.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Mit diesem Modus werden Elemente und Texte auf der Karte ausgewählt, verschoben und gezogen oder die Karte verschoben. Dies ist der Standardmodus. Drücken Sie einmal Esc, um die laufende Aktion abzubrechen; drücken Sie Esc erneut, um die Auswahl aufzuheben.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Das Ändern der Reibungsmethode ändert nicht die bereits für Ihre Rohre eingegebenen Rauheitswerte, und ein Rauheitswert für die eine Methode ist für eine andere bedeutungslos. Prüfen Sie danach jedes Rohr. Trotzdem ändern?';
// "Closed", not "Shut" (R-224, Tom, 2026-09-24: "we are using different words Shut and Closed.
// What are the translators supposed to do? EPANET says Closed. So we purge Shut."). "Shut" had been
// chosen (2026-08-14) because "closed" is a live polysemy INSIDE hydraulics -- a CLOSED CONDUIT is
// a full, pressurised pipe as opposed to an open channel, and every pipe on this page is one, so
// the wrong reading was not obviously wrong to a translator. Tom's ruling overrides that: EPANET's
// own word wins, translators already had EPANET's dictionary for it (every language here that had
// translated this key had independently landed on its own word for "closed", not "shut"), and one
// polysemy risk does not outweigh the suite running two words for one state. This is unrelated to
// Active, which is a different question -- whether the scenario contains the link at all
// (paneColClosed() in js/looped-network.js) -- and stays "Active".
$ec_lang['lpn_field_closed']='Geschlossen';
$ec_lang['lpn_field_closed_tip']='Dieses Rohr schließen, sodass kein Wasser hindurchfließen kann. Das Rohr bleibt auf der Karte und behält alle seine Werte; es kann jederzeit wieder geöffnet werden.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Länge';
$ec_lang['lpn_field_lat']='Breite';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Hochwert';
$ec_lang['lpn_field_easting']='Rechtswert';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='H';
$ec_lang['lpn_field_easting_abbr']='R';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='Br';
$ec_lang['lpn_field_lon_abbr']='Lä';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='Geben Sie einen Koordinatenort ein, um diesen Knoten genau zu platzieren. In einem Szenario gilt dieser Ort nur in diesem Szenario, wie beim Ziehen; in Basis platziert er den Knoten in jedem Szenario.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='Das liegt außerhalb der Karte. Bei Pseudo-Mercator reicht die Breite von -85,05 bis 85,05 und die Länge von -180 bis 180.';
$ec_lang['lpn_field_text_size']='Größenfaktor';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Bei jeder Zoomstufe anzeigen';
$ec_lang['lpn_field_text_all_zoom_tip']='Diesen Text in der Zeichnung beibehalten, egal wie weit herausgezoomt wird. Abwählen, um den Text zusammen mit den anderen Beschriftungen auszublenden, sobald die Ansicht breiter ist als der unter Karte festgelegte Schwellenwert für Beschriftungen.';
$ec_lang['lpn_tool_labels']='Beschriftungen';
$ec_lang['lpn_labels_heading_node']='Knotenbeschriftungen';
$ec_lang['lpn_labels_heading_link']='Verbindungsbeschriftungen';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Auf alle anwenden';
$ec_lang['lpn_settings_apply_to_all_tip']='Bei jedem bereits gezeichneten Element dieser Art wird das Präfix seiner ID durch diesen Text ersetzt. Jedes behält die Nummer am Ende seiner ID. Eine ID, die nicht mit einer Zahl endet, bleibt unverändert.';
$ec_lang['lpn_confirm_apply_prefix']='Elemente umbenennen ({n}), sodass ihre IDs mit {prefix} beginnen? Jedes behält die Nummer am Ende seiner ID.';
$ec_lang['lpn_prefix_applied']='Umbenannte Elemente: {n}. Nicht geänderte Elemente: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Text, der auf Kartenbeschriftungen nach dem Druckverlustgefälle eingefügt wird. Geben Sie hier kein Prozentzeichen ein. Es wird automatisch hinzugefügt, wenn die Einheit Prozent ist.';
$ec_lang['lpn_labels_separator']='Text zwischen Werten';
$ec_lang['lpn_labels_separator_tip']='Text zwischen einer Eigenschaft und der nächsten auf einer Beschriftung. Standardmäßig ein Leerzeichen.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Reihenfolge beim Weglassen';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='Die Reihenfolge, in der Werte weggelassen werden, wenn eine Beschriftung nicht passt. Der mit 1 nummerierte Wert wird zuerst weggelassen. Bleibt nur noch ein Wert übrig und überlappen sich zwei Beschriftungen trotzdem, wird eine davon ausgeblendet: die mit der niedrigeren Entnahme, mit einem Druck näher an der Mitte des Wertebereichs oder mit einer Höhe oder Druckhöhe, die den benachbarten Knoten ähnlicher ist.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Vor.';
$ec_lang['lpn_labels_col_after']='Nach.';
$ec_lang['lpn_labels_col_decimals']='Dezimalstellen';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='Die Reihenfolge, in der Werte auf einer Beschriftung erscheinen. Der mit 1 nummerierte Wert kommt zuerst: oben bei einer gestapelten Beschriftung und am Anfang bei einer einzeiligen Beschriftung.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Einheiten verwenden';
$ec_lang['lpn_labels_use_units_tip']='Auswählen, um die Einheit im Feld Danach und auf der Beschriftung anzuzeigen und bei einer Änderung der Einheiten zu aktualisieren. Abwählen, um einen eigenen Text für Danach einzugeben.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Anfangsstatus';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Knotenfarben';
$ec_lang['lpn_settings_sym_link_colors']='Verbindungsfarben';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Hintergrundbild…';
$ec_lang['lpn_backdrop_add']='Hinzufügen';
// BARE VERBS, and they are only correct because BOTH doors now print a "Background image" heading
// over them (backdropRows() in js/looped-network.js). The 2026-08-04 ruling that made these
// "Scale image"/"Position image" was right about the defect -- a bare verb orphans in the Insert
// menu, where nothing above it says what is being scaled -- and wrong about the cheapest fix: the
// object belongs in ONE heading, not repeated in five labels. Never restore a bare verb here
// without checking the heading is still rendered.
// Two ways to set the same number, so both say which one they are (Task 276). Picking is the coarse
// step -- Tom, 2026-08-10: "mouse (and hand!!!) picking is never precise" -- and the other is the
// correction. The second label NAMES the World File rather than saying "by typing", because the
// World File was "hidden and hard to discover" (Tom, 2026-08-13) and a menu is where it gets found.
// "The size of one pixel ON THE MAP", in all three, and NOT "pixel size" (Task 297 Wave 0). "Pixel
// size" reads just as easily as the image's pixel DIMENSIONS -- a property of the file -- as it does
// the distance one pixel covers, which is the only thing the code wants. Tom, 2026-08-13, chose the
// qualifier: "'map' is better than real world or real" -- the reader is looking at a map, so the
// frame they are being asked about is the one already in front of them.
// The longer label costs nothing since Task 276 made this control a menu button rather than a
// <select>, so a row label no longer sets the collapsed width.
// "world file" stays LOWERCASE. Title Case reads as a brand and invites a translator to leave it in
// English; the concept carries its own glossary.json entry instead.
//
// There are NO lpn_backdrop_wld_ask/_none/_choose keys (Tom, 2026-08-13): "We don't ask for world
// file... We ask for a paste of World File contents." The dialog that opened a second file picker is
// gone; the two doors that remain both take the CONTENTS -- the multi-select picker and the textarea
// behind lpn_backdrop_scale_entry. Do not re-add an ask.
$ec_lang['lpn_backdrop_scale']='Maßstab festlegen';
$ec_lang['lpn_backdrop_scale_entry']='Maßstab per Worldfile oder Pixelgröße';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Ausgehend von der aktuellen Größe skalieren, um einen von Ihnen gewählten Punkt';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Geben Sie den Punkt auf dem Hintergrundbild an, der an seinem Platz bleiben soll.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Skalierung ausgehend von der aktuellen Größe. 1 lässt sie unverändert, 1,1 macht sie 10 % größer, 0,9 macht sie 10 % kleiner.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Geben Sie die Größe eines Pixels auf der Karte ein, oder fügen Sie den vollständigen Inhalt der Worldfile für das Bild ein';
$ec_lang['lpn_backdrop_scale_entry_bad']='Geben Sie eine einzige Zahl für die Größe eines Pixels auf der Karte ein, oder fügen Sie alle sechs Zeilen einer Worldfile ein.';
$ec_lang['lpn_backdrop_wld_bad']='Diese Worldfile dreht, spiegelt oder verzerrt das Bild ungleichmäßig. Die Karte kann ein Bild nur verschieben und in beide Richtungen gleich stark skalieren, daher wurde die Datei nicht verwendet.';
$ec_lang['lpn_backdrop_unreadable']='Dieses Bild kann in Ihrem Browser nicht angezeigt werden. Speichern Sie es als PNG oder JPEG und fügen Sie es erneut hinzu.';
$ec_lang['lpn_backdrop_position']='Verschieben';
$ec_lang['lpn_backdrop_remove']='Entfernen';
$ec_lang['lpn_backdrop_remove_confirm']='Das Hintergrundbild entfernen?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Weltkarte…';
$ec_lang['lpn_map_attach_tip']='Heftet die Weltkarte an dieses Projekt an, ohne es sonst zu verändern.';
$ec_lang['lpn_map_attach_add']='Anheften';
$ec_lang['lpn_map_attach_readjust']='Neu anpassen';
$ec_lang['lpn_map_attach_readjust_tip']='Kehrt zu Schritt 2 des Anheftvorgangs der Karte zurück.';
$ec_lang['lpn_map_attach_scale_from']='Von der aktuellen Größe aus skalieren…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Skaliert die Karte ausgehend von ihrer aktuellen Größe, um die Mitte Ihrer Zeichnung. 1 belässt sie unverändert, 1,1 macht sie 10 % größer, 0,9 macht sie 10 % kleiner.';
$ec_lang['lpn_map_attach_scale_from_bad']='Geben Sie eine einzelne Zahl größer als null ein.';
$ec_lang['lpn_map_attach_scale_from_done']='Die Karte ist neu skaliert, und Ihre Zeichnung sowie jede Koordinate darin bleiben genau, wie sie waren.';
$ec_lang['lpn_map_attach_none']='An dieses Projekt ist noch keine Weltkarte angeheftet. Verwenden Sie zuerst Karte, Weltkarte, Anheften.';
$ec_lang['lpn_map_attach_remove']='Ablösen';
$ec_lang['lpn_map_attach_remove_tip']='Die Weltkarte ablösen. Das Netz bleibt unverändert.';
$ec_lang['lpn_map_attach_done']='Die Weltkarte wird jetzt hinter der Zeichnung angezeigt, und das Projekt ist unverändert. Verwenden Sie Karte, Weltkarte, Ablösen, um sie zu entfernen.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='Die Weltkarte ist abgelöst, und das Netz ist unverändert.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Die Zeichnung liegt auf einer Karte der ganzen Welt, im Ozean bei Breite null und Länge null. Finden Sie zuerst den Projektstandort: Verschieben und zoomen Sie die Karte hinter der Zeichnung, suchen Sie nach einem Ortsnamen, oder geben Sie eine Breite und Länge ein. Die Zeichnung selbst bewegt sich nicht.';
$ec_lang['lpn_mapgeo_step1']='Schritt 1 von 2: Projektstandort finden';
$ec_lang['lpn_mapgeo_step2']='Schritt 2 von 2: Passen Sie die Karte hinter Ihre Zeichnung ein';
$ec_lang['lpn_mapgeo_hint1']='Verschieben und zoomen Sie die Karte hinter Ihrer Zeichnung, oder suchen Sie nach einem Ort, oder geben Sie eine Breite und Länge ein. Drücken Sie dann Ungefähr platzieren.';
$ec_lang['lpn_mapgeo_readjust_intro']='Die Zeichnung liegt dort, wo sie zuletzt platziert wurde. Um sie anderswohin zu verschieben, verschieben und zoomen Sie die Karte hinter der Zeichnung, suchen Sie nach einem Ortsnamen, oder geben Sie eine Breite und Länge ein. Die Zeichnung selbst bewegt sich nicht.';
$ec_lang['lpn_mapgeo_hint2']='Ziehen Sie an einer beliebigen Stelle, um die Karte unter Ihrer Zeichnung zu verschieben. Ihre Zeichnung und jede Koordinate darin bleiben genau, wo sie sind. Drücken Sie Hier georeferenzieren, wenn die Karte richtig liegt.';
$ec_lang['lpn_mapgeo_gestures']='Zoomen bewegt Zeichnung und Karte gemeinsam, um zu zeigen, wie gut sie übereinstimmen. Ziehen bewegt nur die Karte.';
// ---- THE SIZE AND TURN DIAL (Tom, 2026-09-18) -------------------------------------------------
//
// **A SLIDER, BECAUSE THERE IS NO DIRECT MANIPULATION HERE TO GIVE UP.** His own refutation of the
// objection: *"The map is practically infinite. There is no way to visually enlarge it or reduce
// it. The rectangle is a poor metaphor (and isn't working anyway). And the scroll wheel is
// discrete, not continuous."* A corner handle is a grip on a bounded object and the ground has no
// bounds, so the rectangle was never a picture of the thing it was resizing.
//
// **AND THE MIDDLE IS WHERE STEP 1 LEFT IT.** He asked for *"a slider for scale with 1 (from step
// 1) in the middle"*, so the readout is a factor and not a distance: it says how much bigger or
// smaller the ground is than the fit already agreed, which is the only quantity a person can judge
// by looking. The band is narrow on purpose and a wider move is the rectangle's job, or Map, World
// map, Move, which is the pick-it-up-again door.
$ec_lang['lpn_mapgeo_dial_turn']='Karte drehen';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} Grad';
$ec_lang['lpn_mapgeo_dial_size']='Kartengröße';
$ec_lang['lpn_mapgeo_dial_size_read']='{f}-fach';
$ec_lang['lpn_mapgeo_dial_help']='Verschieben Sie die beiden Schieberegler, oder geben Sie Zahlen in die Felder darüber ein, um die Karte zu vergrößern oder zu verkleinern und zu drehen. Die Mitte jedes Reglers behält die Anpassung aus Schritt 1 bei, daher bedeuten eine Größe von 1 und eine Drehung von 0 keine Änderung. Die Pfeiltasten funktionieren bei beiden.';
$ec_lang['lpn_mapgeo_place']='Ungefähr platzieren';
$ec_lang['lpn_mapgeo_finish']='Hier georeferenzieren';
$ec_lang['lpn_mapgeo_cancelled']='Die Weltkarte ist in ihre vorherige Position zurückversetzt, und die Zeichnung wurde nicht verschoben.';
$ec_lang['lpn_mapgeo_locked']='Schließen Sie mit der Schaltfläche Hier georeferenzieren ab, oder drücken Sie Abbrechen, bevor Sie das Projekt wechseln oder speichern. Die Weltkarte wird noch platziert.';
$ec_lang['lpn_backdrop_scale_prompt1']='Geben Sie zwei Punkte auf dem Hintergrundbild an, etwa die beiden Enden eines Maßstabsbalkens. Geben Sie dann den tatsächlichen Abstand zwischen ihnen ein.';
$ec_lang['lpn_backdrop_scale_prompt2']='Wirklicher Abstand zwischen den beiden Punkten';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Geben Sie den Basispunkt (auf dem Bild) für die Verschiebung an.';
$ec_lang['lpn_backdrop_position_prompt2']='Wählen Sie die Methode für den Zielpunkt, und drücken Sie dann Weiter.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Hintergrundbild wird angepasst.';
$ec_lang['lpn_backdrop_target_label']='Diesen Punkt verschieben nach:';
$ec_lang['lpn_backdrop_target_node']='Ein Knoten';
$ec_lang['lpn_backdrop_target_free']='Ein beliebiger Punkt auf der Karte';
$ec_lang['lpn_backdrop_target_coords']='Von Ihnen eingegebene Koordinaten';
$ec_lang['lpn_backdrop_coords_prompt']='Geben Sie die X,Y ein, zu denen dieser Punkt verschoben werden soll';
$ec_lang['lpn_backdrop_continue']='Weiter';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Einstellungen';
$ec_lang['lpn_settings_show_titles']='Seitentitel anzeigen';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Diese Titel ausblenden';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Auswahlhilfe anzeigen';
$ec_lang['lpn_settings_area_hint_tip']='Die Eingabeaufforderung über der Karte anzeigen, die den nächsten Schritt angibt, während ein Bereich ausgewählt wird.';
$ec_lang['lpn_settings_hover_card']='Alle Eigenschaften beim Überfahren anzeigen';
$ec_lang['lpn_settings_hover_card_tip']='Den Zeiger auf einem Knoten, einer Verbindung oder einem Kunden ruhen lassen, um alle seine Eigenschaften gemäß den Einstellungen formatiert in jedem Maßstab zu sehen, unabhängig davon, ob die Beschriftung auf die Karte passt. Dies ist eine Einstellung für diesen Browser, nicht für das Projekt.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Überschreibungsmarkierungen auf der Karte anzeigen';
$ec_lang['lpn_settings_override_marks_tip']='Den bernsteinfarbenen Ring bei einem Element mit einer Überschreibung im geöffneten Szenario anzeigen und den gestrichelten grauen Ring bei einem Element, das eine erbt. Der Bereich Tabellen markiert Überschreibungen in jedem Fall. Karte, Saubere Karte blendet die Ringe aus, solange es angehakt ist. Dies ist eine Einstellung für diesen Browser, nicht für das Projekt.';
$ec_lang['lpn_clean_map']='Saubere Karte';
$ec_lang['lpn_clean_map_tip']='Angehakt: Die Zoomschaltflächen, die Schaltfläche für Straßenkarte und Satellit, die Modus-Zeile, die Meldungen und die Schaltfläche Meldungen, die Schaltfläche für Rückmeldungen und die Überschreibungsringe sind ausgeblendet. Nicht angehakt: Sie werden angezeigt. Nur eine Meldung, dass ein Lauf keine Antwort ergab, bleibt auf der Karte. Ausgeblendete Meldungen werden weiterhin aufbewahrt, und Meldungen zeigt sie wieder an, wenn dies abgehakt wird. Dies ist eine Einstellung für diesen Browser, nicht für das Projekt.';
$ec_lang['lpn_settings_theme']='Design';
$ec_lang['lpn_settings_theme_tip']='Das Aussehen der Seite wählen: ihre Farben und bei manchen Designs auch ihre Formen und Schrift. Jede Karte zeigt das Design auf dieser Seite, bevor es gewählt wird. System folgt der Einstellung Ihres Geräts. Auf dem Bildschirm folgt auch die Karte dem Design; gedruckte Seiten, Screenshots und exportierte Dateien werden immer in Hell gezeichnet. Dies ist eine Einstellung für diesen Browser, nicht für das Projekt.';
$ec_lang['lpn_theme_system']='System';
$ec_lang['lpn_theme_light']='Hell';
$ec_lang['lpn_theme_dark']='Dunkel';
$ec_lang['lpn_settings_id_prefixes']='ID-Präfixe';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Startwerte';
$ec_lang['lpn_settings_defaults_note']='Wird für Elemente verwendet, die Sie ab jetzt erstellen. Bestehende Elemente werden nicht geändert.';
$ec_lang['lpn_settings_push_note']='Nur die Eigenschaften, deren Beschriftungen gerade angezeigt werden, werden angewendet.';
$ec_lang['lpn_settings_push_btn']='Diese Werte für neue Elemente auf jedes bestehende Element anwenden';
$ec_lang['lpn_push_confirm']='Diese Eigenschaften bei jedem bestehenden Element durch die jetzt für neue Elemente festgelegten Werte ersetzen? Eingegebene Werte werden überschrieben. Dies kann rückgängig gemacht werden.';
$ec_lang['lpn_push_properties']='Eigenschaften:';
$ec_lang['lpn_push_assets']='Knoten und Rohre:';
$ec_lang['lpn_push_none_displayed']='Momentan wird kein Startwert als Beschriftung angezeigt, daher gibt es nichts anzuwenden. Schalten Sie im Bereich Beschriftungen die gewünschten Eigenschaften ein und versuchen Sie es erneut.';
$ec_lang['lpn_push_nothing']='Kein bestehendes Element hat eine der angewendeten Eigenschaften.';
$ec_lang['lpn_push_no_change']='Jedes Element hat diese Werte bereits, es würde sich also nichts ändern.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Eigene Eigenschaften';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Benutzerdefinierte Eigenschaften. Sie werden wie alle anderen Eigenschaften mit dem Projekt und den Szenarien gespeichert.';
$ec_lang['lpn_cp_design']='Definition';
$ec_lang['lpn_cp_design_tip']='Eine Zeile je benutzerdefinierter Eigenschaft; jede lässt sich aufklappen und zeigt: Schlüssel, Beschriftung, Gilt für, Validieren als, Erlauben oder einschränken, das durch diese Wahl benannte Zeichenfeld, Untere Längengrenze, Obere Längengrenze, Untergrenze, Obergrenze.';
$ec_lang['lpn_cp_add']='Benutzerdefinierte Eigenschaft hinzufügen';
$ec_lang['lpn_cp_add_tip']='Der Definitionstabelle eine Zeile hinzufügen und zur Bearbeitung öffnen.';
$ec_lang['lpn_cp_remove_tip']='Diese benutzerdefinierte Eigenschaft aus der Liste der benutzerdefinierten Eigenschaften entfernen. Bereits bei Elementen eingegebene Werte bleiben im Projekt erhalten und kehren zurück, wenn eine Eigenschaft mit demselben Schlüssel erneut definiert wird.';
$ec_lang['lpn_cp_none']='Es ist noch keine benutzerdefinierte Eigenschaft definiert.';
$ec_lang['lpn_cp_unnamed']='Noch nicht benannt';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Schlüssel';
$ec_lang['lpn_cp_key_tip']='Schlüssel: Eine Eigenschaft wird unter diesem Namen gespeichert. Leerzeichen sind nicht erlaubt, und es wird automatisch ein Präfix hinzugefügt, damit Ihr Schlüssel nie mit einem eingebauten Feld kollidieren kann.';
$ec_lang['lpn_cp_label']='Beschriftung';
$ec_lang['lpn_cp_label_tip']='Beschriftung: Erscheint im Eigenschaftenfeld, in Suchen und am Kopf einer Tabellenspalte.';
$ec_lang['lpn_cp_applies']='Gilt für';
$ec_lang['lpn_cp_applies_tip']='Gilt für: Durch Komma getrennte Liste von ID-Präfixen der Elemente, die diese Eigenschaft verwenden, etwa J,L,R.';
$ec_lang['lpn_cp_validate']='Validieren als';
$ec_lang['lpn_cp_validate_tip']='Validieren als: Das Format, das ein gültiger Wert haben muss. Die Regeln zur Groß-/Kleinschreibung gelten nur für das englische Alphabet. Wählen Sie Nicht validieren, um jeden Wert zu akzeptieren.';
$ec_lang['lpn_cp_restrict']='Diese Zeichen einschränken';
$ec_lang['lpn_cp_restrict_tip']='Diese Zeichen einschränken:';
$ec_lang['lpn_cp_allow_tip']='Nur diese Zeichen zulassen:';
$ec_lang['lpn_cp_characters_tip']='„@“ steht für einen beliebigen Buchstaben; „#“ steht für eine beliebige Ziffer, und „-“, „.“ und „,“ müssen gesondert aufgeführt werden, wenn sie erlaubt sind; Leerzeichen müssen zwischen anderen Zeichen stehen.';
$ec_lang['lpn_cp_restrict_mode']='Erlauben oder einschränken';
$ec_lang['lpn_cp_restrict_mode_tip']='Erlauben oder einschränken: Die angegebenen Zeichen sind entweder die einzigen, die ein Wert verwenden darf, oder die, die er nicht verwenden darf.';
$ec_lang['lpn_cp_restrict_allow']='Nur diese Zeichen erlauben';
$ec_lang['lpn_cp_minlength']='Untere Längengrenze';
$ec_lang['lpn_cp_minlength_tip']='Untere Längengrenze: Jeder kürzere Eintrag wird markiert. Damit lassen sich leere und unvollständige Einträge finden.';
$ec_lang['lpn_cp_length']='Obere Längengrenze';
$ec_lang['lpn_cp_length_tip']='Obere Längengrenze: Jeder längere Eintrag wird markiert.';
$ec_lang['lpn_cp_low']='Untergrenze';
$ec_lang['lpn_cp_low_tip']='Untergrenze: Dies ist der kleinste erwartete Wert. Zahlen werden als Zahlen verglichen, Text in alphabetischer Reihenfolge.';
$ec_lang['lpn_cp_high']='Obergrenze';
$ec_lang['lpn_cp_high_tip']='Obergrenze: Dies ist der größte erwartete Wert. Zahlen werden als Zahlen verglichen, Text in alphabetischer Reihenfolge.';
$ec_lang['lpn_cp_val_none']='Nicht validieren';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Zahl .';
$ec_lang['lpn_cp_val_number_comma']='Zahl ,';
$ec_lang['lpn_cp_val_integer']='Ganzzahl';
$ec_lang['lpn_cp_val_upper']='GROSSBUCHSTABEN';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} Der Wert wird genau so beibehalten, wie Sie ihn eingegeben haben.';
$ec_lang['lpn_valwarn_diameter']='Ein Rohr- oder Ventildurchmesser liegt normalerweise zwischen {min} und {max} {unit}. Prüfen Sie die Zahl und die Durchmessereinheit.';
$ec_lang['lpn_valwarn_hw']='Ein Hazen-Williams-C liegt normalerweise zwischen {min} und {max}. Eine Zahl außerhalb dieses Bereichs ist oft eine Rauheit, die für eine andere Reibungsmethode gedacht ist.';
$ec_lang['lpn_valwarn_manning']='Ein Manning-n liegt normalerweise zwischen {min} und {max}. Eine Zahl außerhalb dieses Bereichs ist oft eine Rauheit, die für eine andere Reibungsmethode gedacht ist.';
$ec_lang['lpn_valwarn_dw']='Eine Darcy-Weisbach-Rauheit ist normalerweise größer als 0 und höchstens {max} {unit}. Eine größere Zahl ist oft ein Hazen-Williams-C oder ein Manning-n.';
$ec_lang['lpn_valwarn_positive']='EPANET akzeptiert hier weder null noch eine negative Zahl.';
$ec_lang['lpn_valwarn_negative']='EPANET akzeptiert hier keine negative Zahl.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET akzeptiert diesen Tank nicht. Die niedrigste Wassertiefe darf die Wassertiefe nicht überschreiten, und die Wassertiefe darf die höchste Wassertiefe nicht überschreiten.';
$ec_lang['lpn_cp_bad_number']='Dieser Wert ist keine Zahl, wie es diese Eigenschaft erfordert.';
$ec_lang['lpn_cp_bad_integer']='Dieser Wert ist keine ganze Zahl, wie es diese Eigenschaft erfordert.';
$ec_lang['lpn_cp_bad_case']='Dieser Wert ist nicht in GROSSBUCHSTABEN, wie es diese Eigenschaft erfordert.';
$ec_lang['lpn_cp_bad_chars']='Dieser Wert verwendet ein Zeichen, das diese Eigenschaft nicht zulässt.';
$ec_lang['lpn_cp_bad_space']='Leerzeichen sind nur zwischen anderen Zeichen erlaubt.';
$ec_lang['lpn_cp_bad_minlength']='Dieser Wert ist kürzer, als diese Eigenschaft zulässt.';
$ec_lang['lpn_cp_bad_length']='Dieser Wert ist länger, als diese Eigenschaft zulässt.';
$ec_lang['lpn_cp_bad_low']='Dieser Wert liegt unter der Untergrenze dieser Eigenschaft.';
$ec_lang['lpn_cp_bad_high']='Dieser Wert liegt über der Obergrenze dieser Eigenschaft.';
$ec_lang['lpn_cp_key_needed']='Geben Sie dieser benutzerdefinierten Eigenschaft einen Schlüssel ohne Leerzeichen.';
$ec_lang['lpn_cp_key_taken']='Eine andere benutzerdefinierte Eigenschaft verwendet diesen Schlüssel bereits.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Szenario';
$ec_lang['lpn_scenario_base']='Basis';
// "Base" is four letters carrying six English senses, standing alone as a proper name in a dropdown.
// KEPT, because Tom is right that it is solid where it sits (2026-08-14) and it is what WaterGEMS and
// InfoWater scenario managers call it -- so the fix belongs here, not in the English. Word list is
// his; "Original" was struck at his instruction.
// "Overrides" (Tom, 2026-10-04: *"I believe that the technical term may be 'Enter the scenario's
// override'"*; Mary found it is Bentley WaterGEMS's word, "Overriding Inheritance"). It replaced
// "custom values" (2026-08-14). The rejected alternative stays rejected for a TRANSLATION reason:
// "own values" calques onto the standard term for EIGENVALUES in most of Europe (es valores propios,
// de Eigenwerte, ru sobstvennye), and "changed values" is FALSE, because an override may equal
// Base's number (lpn_scenario_override_tip; dev/lpn-spike/scenario-harness.js). "Override" has no
// mathematical calque and says the scenario's value stands in for the parent's.
$ec_lang['lpn_scenario_overrides']='Überschreibungen';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='Der bernsteinfarbene Ring bedeutet, dass dieses Element im Szenario {name} eine Überschreibung hat.';
$ec_lang['lpn_scenario_mark_inh_tip']='Der gestrichelte graue Ring bedeutet, dass das Szenario {name} für dieses Element eine Überschreibung von seinem übergeordneten Szenario oder seiner Alternative erbt.';
$ec_lang['lpn_scenario_overrides_tip']='Jede Überschreibung ist auf der Karte mit einem bernsteinfarbenen Ring markiert. Wechseln Sie zu {base} oder einem anderen übergeordneten Szenario, um die Zeichnung ohne sie zu sehen.';
$ec_lang['lpn_scenario_menu']='Szenarien';
$ec_lang['lpn_scenario_tip']='Der Satz von Werten, den die Zeichnung gerade zeigt und den die Seite gerade berechnet. Klicken Sie, um das Szenario zu wechseln oder ein Szenario hinzuzufügen, umzubenennen oder zu löschen.';
$ec_lang['lpn_scenario_new']='Neues Szenario…';
$ec_lang['lpn_scenario_new_name']='Szenario {n}';
$ec_lang['lpn_scenario_prompt_name']='Name für dieses Szenario';
$ec_lang['lpn_scenario_rename']='Szenario umbenennen…';
$ec_lang['lpn_scenario_delete']='Szenario löschen';
$ec_lang['lpn_scenario_delete_ask']='Szenario {name} löschen? Die Zeichnung selbst wird nicht geändert.';
$ec_lang['lpn_scenario_delete_goes']='Seine Überschreibungen ({n}) werden mit gelöscht.';
$ec_lang['lpn_scenario_delete_stays']='Diese Alternativen, die es verwendet, bleiben im Projekt: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Das Szenario {name} kann nicht gelöscht werden, weil es untergeordnete Szenarien hat: {list}. Löschen Sie diese zuerst oder verschieben Sie sie unter ein anderes übergeordnetes Szenario.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} ist in {scenario} nicht Teil des Netzes. Es verbleibt in der Zeichnung und in den anderen Szenarien.';
$ec_lang['lpn_scenario_delete_in_base']='Um es aus der Zeichnung zu entfernen, löschen Sie es im Szenario {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} ist gelöscht. Es gehörte nur zu {scenario}.';
$ec_lang['lpn_scenario_delete_blocked']='{id} ist nicht gelöscht, weil die Verbindung {link} dort endet und diese Verbindung auch außerhalb von {scenario} existiert. Um beide zu löschen, löschen Sie sie im Szenario {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Basismodus';
$ec_lang['lpn_scenario_basic_tip']='Angehakt: Alternativen sind ausgeblendet und automatisch, jedes Szenario zeigt seine Überschreibungen als seine eigenen, und alle neuen Szenarien sind Kinder des Szenarios Basis; die Szenarioverwaltung zeigt eine Liste der Szenarien, und die Tabelle Szenarien wird nicht angezeigt. Nicht angehakt: Die Szenarioverwaltung zeigt ihren Stammbaum, die Tabelle Szenarien wird angezeigt, und Alternativen können von Szenarien gemeinsam genutzt werden. Der Basismodus ist deaktiviert, wenn ein Projekt Beziehungen zwischen Szenarien und Alternativen hat, die der Basismodus nicht darstellen kann.';
$ec_lang['lpn_scenario_basic_misfit']='Dieses Projekt hat Beziehungen zwischen Szenarien und Alternativen, die mit dem Basismodus der Szenarien nicht vereinbar sind, daher ist der Basismodus deaktiviert.';
$ec_lang['lpn_scenario_basic_misfit_base']='Das Szenario Basis verwendet eine andere Alternative als Basis.';
$ec_lang['lpn_scenario_copy']='Szenario kopieren';
$ec_lang['lpn_scenario_copy_tip']='Kopiert das geöffnete Szenario mit seinen Überschreibungen und öffnet die Kopie.';
$ec_lang['lpn_scenario_copy_off']='Szenario kopieren funktioniert im Basismodus. Fügen Sie bei ausgeschaltetem Basismodus ein Szenario hinzu und wählen Sie seine Alternativen in der Tabelle Szenarien.';
$ec_lang['lpn_sm_title']='Szenarioverwaltung';
$ec_lang['lpn_sm_menu']='Szenarioverwaltung…';
$ec_lang['lpn_pane_tab_scenarios']='Szenarien';
$ec_lang['lpn_sm_col_parent']='Übergeordnet';
$ec_lang['lpn_sm_add_child']='Untergeordnetes hinzufügen';
$ec_lang['lpn_sm_add_base']='Basis hinzufügen';
$ec_lang['lpn_sm_add_base_tip']='Ein weiteres Szenario Basis hinzufügen. Es beginnt als Kopie von Basis mit eigenen Alternativen, und spätere Änderungen an Basis ändern es nicht.';
$ec_lang['lpn_sm_add_base_alt_tip']='Eine weitere Alternative Basis hinzufügen. Sie beginnt als Kopie der Werte von Basis in dieser Kategorie, und spätere Änderungen an Basis ändern sie nicht.';
$ec_lang['lpn_sm_delete']='Den ausgewählten Eintrag löschen. Ein verwendeter Eintrag wird nicht gelöscht.';
$ec_lang['lpn_sm_base_kept']='Die Basis eines Baums wird nicht gelöscht. Eine andere mit Basis hinzufügen angelegte Basis wird gelöscht, wenn nichts sie verwendet.';
$ec_lang['lpn_sm_rename']='Umbenennen';
$ec_lang['lpn_sm_rename_alts_ask']='Gleichnamige Alternativen umbenennen?';
$ec_lang['lpn_sm_make_current']='Aktuell setzen';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Dieses Szenario ist bereits das aktuelle Szenario.';
$ec_lang['lpn_sm_none_selected']='Wählen Sie zuerst einen Eintrag im Baum aus.';
$ec_lang['lpn_sm_base_named']='Die Basis eines Baums wird nicht umbenannt.';
$ec_lang['lpn_sm_merge_up']='Nach oben zusammenführen';
$ec_lang['lpn_sm_merge_up_tip']='Die Überschreibungen der ausgewählten Alternative in eine Alternative darüber im Baum verschieben. Die ausgewählte Alternative erbt diese Werte dann.';
$ec_lang['lpn_sm_merge_up_root']='Eine Alternative Basis hat darüber nichts, in das sie zusammengeführt werden könnte.';
$ec_lang['lpn_sm_merge_none']='Die Alternative {name} hat keine Überschreibungen zum Zusammenführen.';
$ec_lang['lpn_sm_merge_pick']='Die Überschreibungen von {name} in welche Alternative zusammenführen? Die übergeordnete steht zuerst.';
$ec_lang['lpn_sm_merge_ask']='Die Überschreibungen ({n}) von {name} nach oben in {target} verschieben? Danach erbt sie diese, statt sie zu überschreiben. Dies lässt sich rückgängig machen.';
$ec_lang['lpn_sm_merge_skipped']='{between} überschreibt diese Werte ebenfalls. Sie wird übersprungen und nicht geändert, sodass {name} sie von {between} liest, nicht von {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Nach oben kopieren';
$ec_lang['lpn_sm_copy_up_tip']='Die Überschreibungen der ausgewählten Alternative in eine Alternative darüber im Baum kopieren. Die ausgewählte Alternative behält ihre Überschreibungen.';
$ec_lang['lpn_sm_copy_up_root']='Eine Alternative Basis hat darüber nichts, in das sie kopiert werden könnte.';
$ec_lang['lpn_sm_copy_none']='Die Alternative {name} hat keine Überschreibungen zum Kopieren.';
$ec_lang['lpn_sm_copy_pick']='Die Überschreibungen von {name} in welche Alternative kopieren? Die übergeordnete steht zuerst.';
$ec_lang['lpn_sm_copy_ask']='Die Überschreibungen ({n}) von {name} nach oben in {target} kopieren? {name} behält sie als eigene Überschreibungen. Dies lässt sich rückgängig machen.';
$ec_lang['lpn_sm_copy_skipped']='{between} überschreibt diese Werte ebenfalls. Sie wird übersprungen und nicht geändert, sodass sie ihre eigenen Werte dafür behält:';
$ec_lang['lpn_sm_list_overrides']='Überschreibungsverwaltung…';
$ec_lang['lpn_sm_list_overrides_tip']='Die Überschreibungen des Szenarios nach Kategorie auflisten, jeweils mit dem geerbten Wert, den sie überschreiben, und beliebige davon löschen.';
$ec_lang['lpn_sm_list_overrides_none']='Dieses Szenario hat keine Überschreibungen.';
$ec_lang['lpn_ovl_title']='Überschreibungsverwaltung: {name}';
$ec_lang['lpn_ovl_note']='Dies sind die Werte, die dieses Szenario in den Alternativen, die es verwendet, selbst festlegt, jeweils mit dem Wert, den sie ersetzen. Geerbte Werte werden weder aufgelistet noch gezählt. Löschen Sie eine Überschreibung, um den geerbten Wert wiederherzustellen; Rückgängig macht es rückgängig. Wählen Sie eine ID, um zum Element auf der Karte zu gehen.';
$ec_lang['lpn_ovl_clear_selected']='Ausgewählte Überschreibungen löschen';
$ec_lang['lpn_ovl_clear_all']='Alle Überschreibungen löschen';
$ec_lang['lpn_ovl_clear_all_ask']='Alle Überschreibungen ({n}) von {name} löschen? Jeder Wert kehrt zum geerbten Wert zurück. Rückgängig macht dies rückgängig.';
$ec_lang['lpn_ovl_pick_tip']='Diese Überschreibung für die Schaltfläche Ausgewählte Überschreibungen löschen anhaken.';
$ec_lang['lpn_ovl_bubble_off']='Nicht auf der Karte';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, verschoben oder in der Größe geändert';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Überschreibung';
$ec_lang['lpn_ovl_col_inherited']='Geerbter Wert';
$ec_lang['lpn_ovl_col_inherited_tip']='Der Wert, den dieses Szenario ohne die Überschreibung liest: der Wert des übergeordneten Elements der Alternative oder der Wert von Basis.';
$ec_lang['lpn_ovl_same']='(gleich)';
$ec_lang['lpn_ovl_same_tip']='Entspricht dem geerbten Wert. Es ist trotzdem eine Überschreibung, und sie wird gezählt.';
$ec_lang['lpn_sm_help']='So funktionieren Szenarien und Alternativen:\n\nIm Basismodus sind Alternativen ausgeblendet und automatisch, und alle neuen Szenarien sind Kinder des Szenarios Basis.\n\nBei ausgeschaltetem Basismodus steht ein komplexer Stammbaum der Vererbung zur Verfügung, und Alternativen können von Szenarien gemeinsam genutzt werden. Das Standardverhalten von Änderungen, wenn eine neue Zuordnung zu einer Alternative nötig ist (ohne vorausschauende Verwaltung durch den Benutzer), besteht aber darin, eine Alternative mit dem Namen des aktuellen Szenarios anzulegen, die jedem Szenario seinen eigenen Satz von Alternativen gibt.\n\nEigenschaften und Einstellungen gehören zu Alternativenkategorien, die als Spalten der Tabelle der Szenarien und Alternativen und als Verwaltungsoptionen in der Szenarioverwaltung erscheinen.\n\nÜberschreibungen werden in Szenarien erzeugt, gehören aber eigentlich zu den jeweiligen Alternativen, die dem Szenario zugeordnet sind; ein Szenario ist also wie ein Fenster auf seine Alternativen. Die Zuordnungen von Alternativen zu Szenarien werden im zweiten Bereich der Szenarioverwaltung oder in der Tabelle Szenarien im unteren Bereich verwaltet. Das Anlegen eines neuen Szenarios legt keine Alternativen an; das neue Szenario verwendet die Alternativen seines Elternszenarios, bis Überschreibungen erzeugt werden, die neue Alternativen brauchen. Werden in einem Szenario Überschreibungen erzeugt, werden sie in der jeweiligen Alternative für das Szenario gespeichert; hat das Szenario keine solche Alternative, wird eine neue Alternative mit dem Namen des Szenarios angelegt.\n\nBeispiel: Sie legen ein Szenario "Figure: Node and link IDs" an und bearbeiten einen Text so, dass er "Node and Link IDs" lautet. Beim Anlegen des Szenarios werden keine Alternativen angelegt. Aber in dem Moment, in dem Sie den Text speichern, wird eine Text-Alternative namens "Figure: Node and link IDs" mit der Überschreibung für den Wert des Texts angelegt. Im Basismodus sehen Sie dies einfach als Überschreibung im Szenario selbst.\n\nEigenschaften kopieren kopiert nur Überschreibungen. In jedem anderen Szenario als Basis kopiert es nur die Überschreibungen, die das Element in diesem Szenario hat.\n\nSo verwalten Sie Szenarien:\n\n- Wählen Sie Szenarien oder eine Alternativenkategorie in der Liste oben, um ihren Stammbaum anzuzeigen.\n\n- Legen Sie mit Kind hinzufügen ein Kind des ausgewählten Eintrags an. Basis hinzufügen fügt eine weitere Basis hinzu, die als Kopie von Basis in ihrem jetzigen Zustand beginnt; spätere Änderungen an Basis ändern sie nicht. Ein neues Kind wird nach seinem Elternteil benannt; tippen Sie einen Namen ein, um es umzubenennen. Kopieren kopiert die ausgewählte Alternative. Nach oben zusammenführen verschiebt die Überschreibungen der ausgewählten Alternative in eine Alternative darüber, die nach Namen gewählt wird, und die ausgewählte Alternative erbt sie dann; es nennt zuvor jeden Wert, den eine übersprungene Alternative ebenfalls überschreibt und der nicht geändert wird. Um ein Szenario zu kopieren, verwenden Sie im Basismodus Szenario kopieren im Menü Szenarien; es kopiert die Überschreibungen des Szenarios mit den Alternativen, die sie enthalten. Basis hinzufügen und Szenario kopieren legen jeweils Alternativen an: Basis hinzufügen legt für die neue Basis in jeder Kategorie, die Werte enthält, eine Alternative Basis an, und Szenario kopieren legt für jede Alternative, die Überschreibungen des Szenarios enthält, eine neue Alternative mit dem Namen der Kopie an.\n\n- Ziehen Sie einen Eintrag auf einen anderen, um ihn zu einem Kind dieses Eintrags zu machen. Ein Szenario, das unter ein neues Elternteil verschoben wird, erbt von diesem alles, was es nicht überschrieben hat; was es überschrieben hat, ändert sich nicht. Ziehen Sie einen Eintrag zwischen zwei Einträge, um sie umzuordnen.\n\n- Klicken Sie auf einen Eintrag, um ihn auszuwählen. Drücken Sie F2 oder wählen Sie Umbenennen, um den ausgewählten Eintrag umzubenennen. Beim Umbenennen eines Szenarios wird gefragt, ob die Alternativen umbenannt werden sollen, die seinen Namen tragen; im Basismodus werden sie ohne Nachfrage mit umbenannt. Doppelklicken Sie auf ein Szenario oder drücken Sie die Eingabetaste, um es zum aktuellen zu machen. Klicken Sie auf den Pfeil neben einem Eintrag oder drücken Sie Links oder Rechts, um ihn ein- oder auszuklappen. Klicken Sie einen Eintrag mit der rechten Maustaste an, um dieselben Befehle wie bei den Schaltflächen zu erhalten.\n\n- Drücken Sie Entf oder klicken Sie auf die Minusschaltfläche, um den ausgewählten Eintrag zu löschen. Ein Eintrag in Verwendung wird nicht gelöscht, und die Meldung nennt, was ihn verwendet. Das Löschen eines Szenarios bei ausgeschaltetem Basismodus behält die Alternativen, die es verwendet. Das Löschen eines Szenarios bei eingeschaltetem Basismodus löscht außerdem jede seiner Alternativen, die kein anderes Szenario verwendet.\n\n- Um ein Szenario eine andere Alternative verwenden zu lassen, auch Basis, wählen Sie sie in der Zeile des Szenarios im zweiten Bereich der Szenarioverwaltung oder in der Tabelle Szenarien. Eine Überschreibung in einer gemeinsam genutzten Alternative ändert jedes Szenario, das sie verwendet.';
$ec_lang['lpn_sm_delete_alt_ask']='Alternative {name} löschen?';
$ec_lang['lpn_sm_in_use']='{item}\nkann nicht gelöscht werden, solange es verwendet wird von\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='Die Alternative {name} kann nicht gelöscht werden, weil sie untergeordnete Alternativen hat: {list}. Löschen Sie diese zuerst oder verschieben Sie sie unter ein anderes übergeordnetes Element.';
$ec_lang['lpn_sm_item_scenario']='Szenario {name}';
$ec_lang['lpn_sm_item_alternative']='Alternative {name}';
$ec_lang['lpn_sm_name_taken']='Der Name {name} wird in diesem Baum bereits verwendet.';
$ec_lang['lpn_sm_cycle']='{name} kann nicht unter eines seiner eigenen untergeordneten Elemente verschoben werden.';
$ec_lang['lpn_sm_used_by']='Verwendet von Szenarien: {n}';
$ec_lang['lpn_sm_used_by_tip']='Verwendet von: {list}';
$ec_lang['lpn_sm_used_by_none']='Von keinem Szenario verwendet';
$ec_lang['lpn_sm_tree_all']='Alle';
$ec_lang['lpn_sm_tree_unused']='Alle unverwendeten';
$ec_lang['lpn_sm_unused_none']='Keine';
$ec_lang['lpn_sm_all_row_tip']='Doppelklicken, um sie in ihrem Kategoriebaum zu öffnen.';
$ec_lang['lpn_sm_compare_tip']='In den Szenarienvergleich einbeziehen';
$ec_lang['lpn_sm_inherited']='geerbt';
$ec_lang['lpn_sm_shared_note']='Gemeinsam genutzt mit: {list}';
$ec_lang['lpn_scncmp_none_checked']='Für den Vergleich ist kein Szenario angehakt. Haken Sie Szenarien in der Szenarioverwaltung an.';
$ec_lang['lpn_time_scn_overrides']='Szenario-Überschreibungen:';
$ec_lang['lpn_settings_table_major']='Hauptüberschrift';
$ec_lang['lpn_settings_table_minor']='Zwischenüberschrift';
$ec_lang['lpn_settings_table_category']='Kategorie';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Eigentümer';
$ec_lang['lpn_settings_table_setting']='Einstellung';
$ec_lang['lpn_settings_table_yes']='Ja';
$ec_lang['lpn_settings_table_no']='Nein';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Kundenbeschriftungen';
$ec_lang['lpn_settings_row_label_before']='Text davor';
$ec_lang['lpn_settings_row_label_after']='Text danach';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Ist aktiv';
$ec_lang['lpn_settings_row_label_show']='Reihenfolge der Anzeige';
$ec_lang['lpn_settings_row_label_drop']='Reihenfolge des Weglassens';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='ID-Präfix';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Größtes Symbol, als Vielfaches einer typischen Rohrlänge';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Typische Rohrlänge, als Perzentil aller Rohrlängen';
$ec_lang['lpn_settings_row_contour_labels']='Konturbeschriftungen';
$ec_lang['lpn_settings_row_check_freq']='Häufigkeit der Statusprüfung';
$ec_lang['lpn_settings_row_max_check']='Maximale Statusprüfungen';
$ec_lang['lpn_settings_row_status_report']='Statusbericht';
$ec_lang['lpn_settings_row_pda_src']='In der Datei angegebene Optionen für druckgesteuerte Entnahme';
$ec_lang['lpn_settings_row_quality_option']='Qualitätsoption, wie die Datei sie angibt';
$ec_lang['lpn_settings_row_tolerance']='Genauigkeit (ältere Projekte)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Sprühkoeffizient-Exponent (ältere Projekte)';
$ec_lang['lpn_settings_row_elev_source_old']='Höhenquelle (ältere Projekte)';
$ec_lang['lpn_settings_row_basemap']='Hintergrundkarte';
$ec_lang['lpn_settings_row_basemap_last']='Hintergrundkarte, zu der zurückgekehrt wird';
$ec_lang['lpn_settings_row_customer_max_width']='Kundenbeschriftungen bei dieser Kartenbreite oder weniger anzeigen';
$ec_lang['lpn_settings_row_quality_step']='Zeitschritt der Wasserqualität';
$ec_lang['lpn_settings_row_view']='Kartenansicht (Mittelpunkt und Maßstab)';
$ec_lang['lpn_settings_row_bubbles']='Zeitreihendiagramme auf der Karte';
$ec_lang['lpn_settings_row_contour_fill']='Konturfüllung';
$ec_lang['lpn_settings_row_contour_opacity']='Deckkraft der Konturfüllung';
$ec_lang['lpn_settings_row_contour_interval']='Konturabstand';
$ec_lang['lpn_settings_row_contour_buffer']='Konturpuffer';
$ec_lang['lpn_settings_row_contour_terrain']='Gelände zwischen den Knoten für die Konturen aus Mapbox-DEM';
$ec_lang['lpn_settings_row_new_asset']='Neue Elemente: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (Standard)';
$ec_lang['lpn_settings_row_view_value']='Mittelpunkt {x}, {y}; Maßstab {s}';
$ec_lang['lpn_settings_held_in']='Überschreibung in {scenario}.';
$ec_lang['lpn_settings_view_center']='Kartenmittelpunkt';
$ec_lang['lpn_settings_view_scale']='Kartenmaßstab';
$ec_lang['lpn_settings_view_scale_tip']='Der Maßstab in der Kartenmitte als 1:N. Geben Sie 1:2000 oder nur 2000 ein, um auf diesen Maßstab zu zoomen.';
$ec_lang['lpn_settings_view_top_left']='Linke obere Ecke';
$ec_lang['lpn_settings_view_bottom_right']='Rechte untere Ecke';
$ec_lang['lpn_settings_view_save']='Diese Ansicht in diesem Szenario speichern';
$ec_lang['lpn_settings_view_save_tip']='Speichert diesen Kartenmittelpunkt und Maßstab im geöffneten Szenario, sodass das Öffnen dieses Szenarios die Karte hierher bewegt. Ein späteres Verschieben der Karte ändert nichts, bis Sie dies erneut drücken. Löschen Sie die Überschreibung, um wieder der Ansicht von {base} zu folgen.';
$ec_lang['lpn_settings_row_basemap_osm']='Straßenkarte';
$ec_lang['lpn_settings_row_basemap_satellite']='Satellitenbilder';
$ec_lang['lpn_settings_row_basemap_topo']='Topokarte';
$ec_lang['lpn_settings_units_one_project']='Die Einheiten sind in jedem Szenario gleich.';
$ec_lang['lpn_settings_restore_base_only']='Wechseln Sie zu Basis, um die Standardwerte wiederherzustellen.';
$ec_lang['lpn_alt_cat_physical']='Physikalisch';
$ec_lang['lpn_alt_cat_demand']='Entnahme';
$ec_lang['lpn_alt_cat_topology']='Aktive Topologie';
$ec_lang['lpn_alt_cat_topology_tip']='Aktivierung von Elementen';
$ec_lang['lpn_alt_cat_initial']='Anfangseinstellungen';
$ec_lang['lpn_alt_cat_constituent']='Inhaltsstoff';
$ec_lang['lpn_alt_cat_fireflow']='Löschwassermenge';
$ec_lang['lpn_alt_cat_energy']='Energiekosten';
$ec_lang['lpn_alt_cat_text']='Text';
$ec_lang['lpn_alt_cat_presentation']='Darstellung';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Durchflusstest: Statisch';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Kalibrierung des Durchflusstests für ein Planungsnetz bei Durchfluss 0. Setzen Sie in diesem Szenario die Entnahme an allen Entnahmeknoten auf 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Durchflusstest: Mittel';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Kalibrierung des Durchflusstests für ein Planungsnetz beim zuerst gemeldeten Durchfluss. Setzen Sie in diesem Szenario die Entnahme am Entnahmeknoten, an dem Wasser abfließt, auf den zuerst gemessenen Durchfluss und die Entnahme an allen anderen Entnahmeknoten auf 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Durchflusstest: Maximum';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Kalibrierung des Durchflusstests für ein Planungsnetz beim maximal gemeldeten Durchfluss. Setzen Sie in diesem Szenario die Entnahme am Entnahmeknoten, an dem Wasser abfließt, auf den maximal gemessenen Durchfluss und die Entnahme an allen anderen Entnahmeknoten auf 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Mittlerer Tag';
$ec_lang['lpn_scenario_preset_average_day_tip']='Entnahmefaktor 1: jede Entnahme wie eingegeben, die als mittlere Tagesentnahme gilt.';
$ec_lang['lpn_scenario_preset_max_day']='5. Maximaltag';
$ec_lang['lpn_scenario_preset_mult_tip']='Entnahmefaktor {mult} mal Tagesdurchschnitt, ein Platzhalterwert. Die meisten Systeme liegen zwischen {lo} und {hi} (National Research Council, 2006). Legen Sie den Wert für das modellierte System unter Einstellungen, Berechnung, Hydraulik, Entnahmefaktor fest.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Spitzenstunde';
$ec_lang['lpn_delete_drops_overrides']='Beim Löschen dieses Elements werden auch seine Szenario-Überschreibungen ({n}) gelöscht. Fortfahren?';
$ec_lang['lpn_push_base_only']='Diese Aktion ändert die Zeichnung selbst und kann daher nur in {base} ausgeführt werden. Wechseln Sie zu {base} und versuchen Sie es erneut.';
$ec_lang['lpn_field_active']='Ist aktiv?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Dieses Kontrollkästchen abwählen, um das Element in der Zeichnung zu belassen, aber aus dem Netz zu nehmen: Es wird grau dargestellt, und der Löser ignoriert es. In einem Szenario wird auf diese Weise ein Rohr aktiv oder inaktiv gesetzt.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Sprühkoeffizient-Exponent';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='Der Exponent in der EPANET-Emittergleichung für Sprinkler und Lecks: Durchfluss = Koeffizient × Druck hoch diesem Exponenten. Er beeinflusst die Ergebnisse nur an Knoten mit einem Emitterkoeffizienten.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='DEM lesen';
$ec_lang['lpn_elev_dem_sample_tip']='Die Höhe des DEM an diesem Knoten lesen und unten anzeigen. Im Feld Höhe wird nichts geändert. Die horizontale DEM-Auflösung beträgt für die meiste Erde etwa 30 m und ist feiner, wo bessere Daten vorliegen.';
$ec_lang['lpn_elev_dem_use']='DEM verwenden';
$ec_lang['lpn_elev_dem_use_tip']='Die Höhe des DEM an diesem Knoten in das Feld Höhe oben eintragen und den bisherigen Wert ersetzen. Falls das DEM noch nicht gelesen wurde, wird es zuerst gelesen. Mit einmal Rückgängig wird der vorherige Wert wiederhergestellt.';
$ec_lang['lpn_elev_dem_none']='Das DEM hat für diesen Knoten keine Höhe.';
$ec_lang['lpn_elev_dem_said']='Mapbox-DEM-Höhe: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Höhenquelle';
$ec_lang['lpn_settings_elev_source_tip']='Genauigkeit des Mapbox-DEM 2026, horizontal, dann vertikal: 1–10 m und unter 1 m in den USA, 2–10 m und 1–3 m in Europa und Japan, 30 m und 10–16 m weltweit sowie 90 m und über 16 m an den Polen.';
$ec_lang['lpn_settings_elev_source_typed']='Eingegebener Wert';
$ec_lang['lpn_settings_elev_source_dem']='Mapbox-DEM';
$ec_lang['lpn_settings_accuracy']='Genauigkeit';
// **APPENDED TO EVERY HYDRAULICS TIP, because the box no longer shows the default** (Tom,
// 2026-09-01: *"There's no value, and the tip states the default."*). A whole sentence with a
// number in it, joined to the tip's own sentences -- not a fragment composed into a label, which is
// the thing dev/language-strings.md forbids. It is true of every row it is appended to, which is
// the test a shared sentence has to pass.
//
// **IT SAID "The usual value is {n}." FOR ONE REVIEW AND TOM STRUCK IT:** *"'Usual' is not a
// synonym of 'default'. You are calling it default in our conversation, and yet you put 'usual'."*
// **Default IS the standard term** -- EPANET's own, every engineering interface's own -- and
// replacing it with a plain-English near-miss makes the string HARDER to translate, not easier,
// because the translator has no term to look up. See the correction added to
// dev/language-strings.md and guarded by dev/scripts/plain_english_swap_check.php.
$ec_lang['lpn_settings_default_is']='Der Standard ist {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Konvergenzgrenze, die der Löser erreichen muss, bevor er anhält, gemessen als die gesamte Durchflussänderung von einem Versuch zum nächsten, geteilt durch den Gesamtdurchfluss in den Verbindungen. Eine kleinere Zahl ist genauer und dauert länger.';
$ec_lang['lpn_settings_specific_gravity']='Spezifisches Gewicht';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Maximale Versuche';
$ec_lang['lpn_settings_trials_tip']='Maximale Anzahl von Versuchen, bevor der Löser bei einem nicht konvergierenden Netz anhält.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Wenn keine Konvergenz erreicht wird';
$ec_lang['lpn_settings_unbalanced_tip']='Aktion für ein Netz, das seine Versuche aufgebraucht hat und noch immer nicht konvergiert ist. Zusätzliche Versuche führen oft zur Konvergenz. Anhalten meldet den letzten Versuch, wie er steht; dieser ist keine Lösung.';
$ec_lang['lpn_settings_unbalanced_continue']='Zusätzliche Versuche zulassen';
$ec_lang['lpn_settings_unbalanced_stop']='Anhalten und den letzten Versuch melden';
$ec_lang['lpn_settings_unbalanced_trials']='Zusätzliche Versuche vor der Meldung';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Anzahl weiterer Versuche, die nach Ausschöpfen der oben genannten Höchstzahl erlaubt sind, bevor der letzte Versuch gemeldet wird.';
$ec_lang['lpn_settings_head_error']='Grenzwert für Druckhöhenfehler';
$ec_lang['lpn_settings_head_error_tip']='Eine zusätzliche Prüfung, die der Löser bestehen muss, bevor er stoppt: der größte verbleibende Druckhöhenfehler in irgendeinem Rohr. Null bedeutet, diese Prüfung nicht anzuwenden. Nur der EPANET-Löser liest dieses Feld.';
$ec_lang['lpn_settings_flow_change']='Grenzwert für Durchflussänderung';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Eine zusätzliche Prüfung, die der Löser bestehen muss, bevor er stoppt: die größte Änderung des Durchflusses in irgendeinem Rohr von einem Versuch zum nächsten. Null bedeutet, diese Prüfung nicht anzuwenden. Nur der EPANET-Löser liest dieses Feld.';
$ec_lang['lpn_settings_damp_limit']='Dämpfung beginnt bei';
$ec_lang['lpn_settings_damp_limit_tip']='Die Genauigkeit, bei der der Löser beginnt, kleinere Schritte zu machen, was einem schwingenden Netz helfen kann zu konvergieren. Null bedeutet, dass der Löser nie dämpft. Nur der EPANET-Löser liest dieses Feld.';
$ec_lang['lpn_settings_option_unset']='Nicht angegeben';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Ein einzelner Faktor, der auf einmal auf jede Entnahme im Netz angewendet wird. Jedes Szenario kann einen eigenen Wert haben, sodass Tagesdurchschnitt, Tagesmaximum oder Spitzenstunde allein durch Ändern dieser Einstellung erzeugt werden können.';
$ec_lang['lpn_settings_engine_native']='Den eingebauten Löser verwenden';
// **THIS TIP NO LONGER ARGUES THE TWO SOLVERS AGAINST EACH OTHER** (Task 605, Tom 2026-09-06:
// *"We scrub our tips and alerts for any undue weight on the existence of two solvers."*). It
// spent three sentences on speed and on the two measured disagreements -- minor losses 0.08%
// (EPANET rounds g to 32.2 ft/s^2) and Manning 0.6% -- addressed to a reader who is no longer
// being asked to choose an engine. Both are still announced in the status line when a network
// actually holds the thing, which is where they are a fact about the number on screen rather
// than a comparison offered in advance.
//
// What the tip keeps is the two things a person ticking this box does need: which paths go to
// EPANET whatever the box says, and the one-time download, which is the cost a visitor on a slow
// connection actually pays.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_engine_native_tip']='Anhaken, um den eingebauten Löser zu verwenden. Andernfalls wird der EPANET-Löser der US-Umweltbehörde EPA verwendet. Der eingebaute Löser berechnet jedes Netz, das die Seite aufbaut, einschließlich einer Simulation mit erweitertem Zeitraum und einer EPANET-MSX-Analyse, und die Statusleiste gibt an, welcher Löser verwendet wurde. Eingaben, die EPANET nicht akzeptiert, akzeptiert auch der eingebaute Löser nicht, und die Statusleiste meldet es. Bei der ersten Verwendung des EPANET-Lösers werden etwa 650 KB heruntergeladen und danach auf diesem Gerät gespeichert.';
$ec_lang['lpn_engine_loading']='Der EPANET-Löser wird geladen…';
$ec_lang['lpn_engine_failed']='Der EPANET-Löser konnte nicht geladen werden. Stattdessen wird der eingebaute Löser angezeigt.';
$ec_lang['lpn_engine_failed_why']='{reason} Es werden stattdessen die Ergebnisse des eingebauten Lösers angezeigt.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Diese Zeichnung gibt eine Einheit an, die diese Seite nicht unterstützt: {unit}. Alle Werte werden genau so beibehalten und angezeigt, wie sie importiert wurden, und nichts wurde geändert. Solange die Einheit nicht unterstützt wird, kann nichts berechnet werden, weil ihr Umrechnungsfaktor unbekannt ist.';
$ec_lang['lpn_engine_manning_note']='Hinweis: Bei Manning-Rauheit rundet EPANET die Konstante in der Manning-Gleichung, sodass der Druckverlust etwa 0,6 % niedriger ausfällt als bei der exakten Form.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='Der EPANET-Löser hat dieses Netz abgelehnt, daher wurde der Lauf nicht gestartet.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Der EPANET-Löser meldete: {message}';
$ec_lang['lpn_engine_refused_fallback']='Die angezeigten Zahlen stammen stattdessen vom eingebauten Löser.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='Der EPANET-Lauf ist bei {time} fehlgeschlagen und hat daher keine Ergebnisse. Der Löserbericht (Lauf) nennt den Grund.';
$ec_lang['lpn_time_stat_stopped']='{statistic} wird nicht angezeigt: Der Lauf wurde vor dem Ende des Zeitraums angehalten.';
$ec_lang['lpn_time_stopped_no_quality']='Es wurden keine Wasserqualitätsergebnisse berechnet, weil die Qualitätsanalyse erst nach dem Ende des hydraulischen Laufs beginnt.';
$ec_lang['lpn_energy_stopped']='Der EPANET-Lauf wurde vor dem Ende des Zeitraums angehalten, daher wurden keine Pumpenenergieergebnisse berechnet.';
$ec_lang['lpn_time_run_stopped_kept']='Der EPANET-Lauf wurde bei {time} angehalten. Die Ergebnisse reichen bis {solved}, dem letzten berechneten Zeitpunkt, und danach wird nichts angezeigt. Der Löserbericht (Lauf) nennt den Grund.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET hatte {link} geschlossen und konnte dann für {nodes} nicht lösen.';
$ec_lang['lpn_time_run_cut_off_full']='Tank {tank} war voll, daher hatte EPANET {link} geschlossen, um Wasser aus ihm fernzuhalten, und konnte dann für {nodes} nicht lösen. Das kann vorkommen, wenn aus einem vollen Tank kein Wasser abfließt, etwa wenn jede Entnahme null ist. Eine Entnahme knapp über null oder ein Tankfüllstand knapp unter dem Maximum vermeidet es.';
$ec_lang['lpn_time_run_cut_off_empty']='Tank {tank} war leer, daher hatte EPANET {link} geschlossen, um ein weiteres Leerlaufen zu verhindern, und konnte dann für {nodes} nicht lösen.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='Die angezeigten Zahlen stammen stattdessen vom eingebauten Löser. Sie zeigen das Netz nur zum Zeitpunkt {time}, wobei jeder Tank auf seinem Anfangsstand steht.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Diese Steuerungen nennen ein Element, das nicht mehr in diesem Projekt vorhanden ist, und wurden daher weggelassen: {ids}';
$ec_lang['lpn_control_unreadable_note']='Diese Steuerungen konnten nicht gelesen werden und wurden daher weggelassen: {ids}';
$ec_lang['lpn_control_inactive_note']='Diese Steuerungen verweisen auf ein Element, das in diesem Szenario inaktiv ist, daher werden sie in seinem Lauf ignoriert: {ids}';
$ec_lang['lpn_rule_inactive_note']='Diese Regeln verweisen auf ein Element, das in diesem Szenario inaktiv ist, daher werden sie in seinem Lauf ignoriert: {ids}';
$ec_lang['lpn_rule_dangling_note']='Diese Regeln beziehen sich auf eine Anlage, die nicht mehr in diesem Projekt vorhanden ist, daher wurden sie in diesem Lauf ignoriert: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Diese Regeln konnten nicht gelesen werden, daher wurden sie in diesem Lauf ignoriert: {ids}';
$ec_lang['lpn_settings_text_size']='Textgröße (Pixel)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Symbolgröße (Pixel)';
$ec_lang['lpn_settings_link_width']='Verbindungslinienbreite (Pixel)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Durchflussrichtungspfeile';
$ec_lang['lpn_settings_show_arrows_tip']='Auf jedem Rohr einen Pfeil zeichnen, der zeigt, in welche Richtung das Wasser fließt. Die Pfeile erscheinen nach einem Lauf, und das Ausschalten lässt die Ergebnisse unverändert.';
$ec_lang['lpn_settings_align_labels']='Verbindungsbeschriftungen an Verbindungen ausrichten';
$ec_lang['lpn_settings_readability_bias']='Beschriftung auf den Kopf stellen, wenn sie mehr als so viele Grad links von der Senkrechten geneigt ist';
$ec_lang['lpn_settings_readability_bias_tip']='Dreht eine Beschriftung um, damit sie aufrecht bleibt, wenn sie mehr als so viele Grad links von der Senkrechten geneigt ist.';
$ec_lang['lpn_settings_mask_labels']='Deckender Hintergrund hinter Beschriftungen';
$ec_lang['lpn_settings_text_halo']='Breite des Texthofs (Prozent der Textgröße)';
$ec_lang['lpn_settings_text_halo_tip']='Breite der durchgehenden Umrandung hinter Kartentext, in Prozent der Textgröße. Gilt, wenn Deckender Hintergrund hinter Beschriftungen aktiviert ist.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Verweislinien auf feste Winkel einrasten';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Beschriftungen anzeigen, wenn auf diese Kartenbreite oder weniger gezoomt ist';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Beschriftungen werden nur gezeichnet, solange die Kartenansicht diese Breite oder schmaler ist. Lassen Sie das Feld leer, um sie bei jedem Zoom zu zeichnen. Geben Sie 0 ein, um bei keinem Zoom eine Beschriftung zu zeichnen.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Immer anzeigen';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Knoten daran hindern, größer zu werden als {n} mal die Länge des {p} Perzentil-Rohrs';
$ec_lang['lpn_settings_symbol_cap_tip']='Entnahmeknoten behalten ihre Bildschirmgröße nicht mehr, sobald ihr Kartendurchmesser dieses Vielfache der Rohrlänge bei diesem Perzentil aller Rohrlängen im Netz erreichen würde. Jenseits dieses Punkts schrumpfen Entnahmeknoten, Rohre und andere Symbole auf dem Bildschirm beim Herauszoomen. Reservoire und Tanks sind die Ausnahme und behalten bei jedem Zoom ihre Bildschirmgröße.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Symboldeckkraft (0 bis 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Deckkraft des Hintergrundbilds (0 bis 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Stil der Straßenkarte';
$ec_lang['lpn_basemap_style_normal']='Normal';
$ec_lang['lpn_basemap_style_muted']='Gedämpft';
$ec_lang['lpn_basemap_style_faded']='Verblasst';
$ec_lang['lpn_basemap_style_grayscale']='Graustufen';
// PARKED 2026-08-14, not deleted. The "Map height" settings row was removed when the map learned
// to fill the window by itself (Tom: "So Map height is now obsolete. Right?" -- yes; see
// LPN_MAP_MIN in js/looped-network.js). Nothing renders these two keys now, so key_hygiene_check
// will list them; that is expected and they are kept on purpose, because restoring a settings row
// is cheap and recovering 27 translations is not.
//
// **IF THE ROW EVER COMES BACK, REWRITE THE TIP FIRST -- it is now FALSE in all 27 languages.** It
// promises "part of the page is always left to scroll", which is the exact behaviour the fit-the-
// window change removed. Reusing it as-is would ship a confident wrong explanation everywhere at
// once, which is worse than having no tip at all.
// The cap in applyMapHeight() makes this field look ignored on a phone (ROADMAP Task 146.08's
// own note). It is a render cap, not a stored value -- say so instead of leaving the user to guess.
$ec_lang['lpn_settings_legend_position']='Position der Beschriftungslegende';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Keine';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Aus';
$ec_lang['lpn_settings_legend_top_left']='Oben links';
$ec_lang['lpn_settings_legend_top_right']='Oben rechts';
$ec_lang['lpn_settings_legend_middle_left']='Mitte links';
$ec_lang['lpn_settings_legend_middle_right']='Mitte rechts';
$ec_lang['lpn_settings_legend_bottom_left']='Unten links';
$ec_lang['lpn_settings_legend_bottom_right']='Unten rechts';
$ec_lang['lpn_settings_color_node_field']='Knotenfarbe';
$ec_lang['lpn_settings_color_link_field']='Rohrfarbe';
$ec_lang['lpn_settings_color_ramp']='Farbschema';
$ec_lang['lpn_settings_color_credits']='Quellenangabe';
$ec_lang['lpn_color_ramp_epanet']='Blau nach Rot (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Violett nach Gelb (Farben leichter unterscheidbar)';
$ec_lang['lpn_color_ramp_gray']='Hellgrau nach Dunkelgrau';
$ec_lang['lpn_settings_color_reverse']='Farbreihenfolge umkehren';
$ec_lang['lpn_color_none']='Keine Farbe';
$ec_lang['lpn_settings_color_key_position']='Position der Farblegende';
$ec_lang['lpn_settings_color_breaks']='Grenzen der Farbbänder';
$ec_lang['lpn_settings_color_equal_intervals']='Gleiche Abstände';
$ec_lang['lpn_settings_color_equal_counts']='Gleiche Anzahl';
$ec_lang['lpn_settings_color_no_values']='Es liegen noch keine Werte vor, mit denen gearbeitet werden kann. Berechnen Sie zuerst das Netz.';
$ec_lang['lpn_confirm_restore_defaults']='Alle Einstellungen (ID-Präfixe, Startwerte, Löser-Einstellungen, Kartendarstellung, Position der Legende und sichtbare Beschriftungen) auf ihre ursprünglichen Werte zurücksetzen? Ihr Netz wird nicht verändert. Die Einstellungen gehören zum geöffneten Projekt, Ihre anderen Projekte behalten also ihre eigenen.';
// **"Start fresh", the nuclear option named as one** (Tom, 2026-09-09, after weighing "Restart app",
// "Clear cache", "Clear app" and "Flush cache": *"We want something that sounds like the nuclear
// option. And we give fair warning after clicking, so a long name isn't necessary."*).
// **"Clear cache" was the tempting one and it is the one to refuse**: it is the most familiar phrase
// of the set and it is a lie here. This deletes the visitor's SAVED PROJECTS, and everybody who has
// ever cleared a browser cache has done so expecting to lose nothing. A word that reads as safe on a
// control that is not safe is how somebody's work gets destroyed. "Restart app" fails more mildly in
// the same direction: a restart is something you recover FROM, not something that takes your files.
// The name is short because lpn_confirm_wipe below does the explaining, which is also why it does
// not have to say "on this page".
$ec_lang['lpn_settings_wipe_btn']='Neu beginnen';
$ec_lang['lpn_confirm_wipe']='Neu beginnen und ALLES löschen, was für diese Seite gespeichert ist: jedes Projekt, jedes Hintergrundbild, alle Einstellungen und Ihre Einheitenwahl? Die Seite wird genau so neu geladen, wie sie ein ganz neuer Besucher sehen würde. Dies kann nicht rückgängig gemacht werden.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Diesen Link kopieren:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Zeit';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Gesamtlaufzeit';
$ec_lang['lpn_time_hyd_step']='Hydraulischer Zeitschritt';
$ec_lang['lpn_time_pattern_step']='Muster-Zeitschritt';
$ec_lang['lpn_time_pattern_start']='Musterstartzeit';
$ec_lang['lpn_time_report_step']='Berichts-Zeitschritt';
$ec_lang['lpn_time_report_start']='Berichtsstartzeit';
$ec_lang['lpn_time_clock_start']='Uhrzeit zu Beginn';
$ec_lang['lpn_time_statistic']='Statistik';
$ec_lang['lpn_time_stat_none']='Keine';
$ec_lang['lpn_time_stat_averaged']='Mittel';
$ec_lang['lpn_time_stat_minimum']='Min.';
$ec_lang['lpn_time_stat_maximum']='Max.';
$ec_lang['lpn_time_stat_range']='Spanne';
$ec_lang['lpn_time_clock_day']='Tag {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Geben Sie eine Zeit als Stunden und Minuten an, wie 2:30. Eine reine Zahl bedeutet Stunden, also sind 8 acht Stunden. Eine halbe Stunde ist 0:30.';
$ec_lang['lpn_time_running']='Die Simulation mit erweitertem Zeitraum wird ausgeführt.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Der Download des EPANET-Lösers ist fehlgeschlagen. Laden Sie die Seite neu, um es erneut zu versuchen; möglicherweise blockiert eine Firewall, ein Proxy oder eine Browsererweiterung den Download.';
$ec_lang['lpn_time_engine_start_failed']='Der Browser hat den Start des EPANET-Lösers abgelehnt. WebAssembly ist möglicherweise durch eine Sicherheitseinstellung oder eine Erweiterung ausgeschaltet.';
$ec_lang['lpn_time_engine_run_failed']='Der EPANET-Lauf ist fehlgeschlagen. Das ist ein Fehler in dieser Seite; melden Sie ihn über den Link {wrong}.';
$ec_lang['lpn_time_slider']='Verstrichene Simulationszeit';
$ec_lang['lpn_time_no_period']='Dieses Projekt hat keine Simulation mit erweitertem Zeitraum eingestellt, daher gibt es nur einen Zeitpunkt zu zeigen. Legen Sie unter Einstellungen, Berechnung, Zeit eine Gesamtlaufzeit fest, um eine Simulation mit erweitertem Zeitraum durchzuführen.';
$ec_lang['lpn_time_first']='Zum Anfang springen';
$ec_lang['lpn_time_prev']='Einen Schritt zurück';
$ec_lang['lpn_time_play']='Abspielen';
$ec_lang['lpn_time_play_tip']='Animation abspielen';
$ec_lang['lpn_time_pause_tip']='Animation pausieren';
$ec_lang['lpn_time_pause']='Pause';
$ec_lang['lpn_time_next']='Einen Schritt vor';
$ec_lang['lpn_time_last']='Zum Ende springen';
$ec_lang['lpn_time_tank']='Tank';
$ec_lang['lpn_time_level']='Wasserspiegel';
$ec_lang['lpn_time_run']='Berechnen';
// Edited by TGH 2026-09-07
// **THE NOTE THAT USED TO STAND HERE IS GONE, AND SO IS THE STATE IT DESCRIBED** (2026-09-19).
// `lpn_time_run_note` told the reader they were seeing the first reporting time and that only the
// LATER times were going stale. That was true while "Recalculate automatically" suppressed nothing
// but the later time steps, and Tom read it as the defect it was: *"when Recalculate is off, the
// first time step is still calculated. This is bad. Off means off."* Off now means off -- an edit
// with the box unticked solves nothing at all -- so there is no such state left to describe, and
// nothing replaced it: the last answers simply stay on screen until the reader presses Calculate.
// The measurement and the new gate: scheduleSolve() in js/looped-network.js.
// ---- The run box (ROADMAP Task 450) ----------------------------------------------------------
// Three keys, and no more: 'lpn_time_running' is already the sentence for a run in progress and
// 'lpn_close' is already the word on every other dismiss control on this page, so both are
// borrowed rather than re-keyed.
$ec_lang['lpn_time_run_done']='Der Lauf ist abgeschlossen. Berichtszeitpunkte: {frames}. Benötigte Zeit: {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Dieses Feld nicht mehr anzeigen';
$ec_lang['lpn_settings_runbox']='Das Fortschrittsfeld des Laufs anzeigen';
$ec_lang['lpn_settings_runbox_tip']='Ein Feld, das anzeigt, wie weit ein Lauf fortgeschritten ist und was er ergeben hat. Ist es ausgeschaltet, zeigt ein abgeschlossener Lauf dasselbe stattdessen für ein paar Sekunden in der Statuszeile. Dies ist eine Einstellung für diesen Browser, nicht für das Projekt.';
$ec_lang['lpn_time_run_failed']='Der Lauf wurde nicht abgeschlossen, daher gibt es keine Ergebnisse für die späteren Zeitpunkte.';
$ec_lang['lpn_time_run_report']='Löserbericht (Lauf)';
$ec_lang['lpn_time_run_report_copied']='Kopiert';
$ec_lang['lpn_time_run_report_tip']='Der Textbericht des letzten Laufs: die Anzahl der Netzelemente, die Analyseoptionen, ob er konvergiert ist, der Status jedes Schritts und alle Warnungen. Seine Kopfzeile nennt den verwendeten Löser, und beide Löser verwenden das Layout und den Wortlaut des EPANET-Berichts.';

$ec_lang['lpn_time_speed']='Wiedergabegeschwindigkeit';
$ec_lang['lpn_time_speed_tip']='Wiedergabegeschwindigkeit';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Einstellungen durchsuchen';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Geben Sie ein Wort oder mehrere Wörter ein, um die Einstellungen zu sehen, die alle davon erwähnen.';
$ec_lang['lpn_settings_no_match']='Keine Einstellung erwähnt dieses Wort.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Breite der Liste im Bereich Einstellungen';
$ec_lang['lpn_rpane_empty']='Hier ist noch nichts angedockt. Alles, was zum gesamten Projekt gehört, finden Sie in Einstellungen.';
$ec_lang['lpn_time_settings_open']='Zeiteinstellungen';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Visualisierung';
$ec_lang['lpn_settings_sec_assets']='Elemente';
$ec_lang['lpn_settings_sec_calculation']='Berechnung';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Kunde';
$ec_lang['lpn_labels_customer_note']='Eine Kundenbeschriftung zeigt die hier gewählten Werte. Sie wird in derselben Textgröße gezeichnet wie jede andere Beschriftung auf der Karte.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Kundenbeschriftungen werden nur gezeichnet, solange die Kartenansicht diese Breite oder schmaler ist. Lassen Sie das Feld leer, um sie bei jedem Zoom zu zeichnen. Geben Sie 0 ein, um bei keinem Zoom eine Kundenbeschriftung zu zeichnen. Dies hat keine Wirkung, wenn der Wert größer ist als die entsprechende Einstellung für alle Beschriftungen.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Aktuelle Ansicht verwenden';
$ec_lang['lpn_settings_page']='Seite';
$ec_lang['lpn_saved_project']='Mit dem Projekt gespeichert';
$ec_lang['lpn_saved_browser']='In diesem Browser gespeichert';
$ec_lang['lpn_saved_session']='Nicht gespeichert';
$ec_lang['lpn_settings_hydraulics']='Hydraulik';
$ec_lang['lpn_settings_quality']='Wasserqualität';
$ec_lang['lpn_settings_quality_track']='Qualitätsparameter';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Wählen Sie, was der Lauf durch die Rohrleitungen verfolgen soll: wie lange sich das Wasser schon im System befindet, woher es stammt, oder eine Chemikalie, die unterwegs reagiert. Nur die Chemikalie braucht Koeffizienten.';
$ec_lang['lpn_settings_quality_source']='Verfolgungsknoten';
$ec_lang['lpn_settings_quality_source_tip']='Der Knoten, dessen Wasser verfolgt wird. Jeder andere Knoten zeigt dann den Anteil seines Wassers, der von diesem Knoten stammt.';
$ec_lang['lpn_quality_none']='Nichts';
$ec_lang['lpn_quality_trace']='Quellenverfolgung';
$ec_lang['lpn_quality_chemical']='Eine reagierende Chemikalie';
$ec_lang['lpn_quality_needs_run']='Die Wasserqualität wird beim Fließen entlang der Rohrleitungen mitgeführt, daher braucht sie eine Simulation mit erweitertem Zeitraum: den EPANET-Solver und eine Gesamtlaufzeit. Legen Sie unter Zeit eine Gesamtlaufzeit fest, und drücken Sie dann auf die Schaltfläche Berechnen.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Stoff und Einheiten';
$ec_lang['lpn_quality_chemical_name_tip']='Der verfolgte Stoff, zum Beispiel Chlor. Leer lassen, um die EPANET-Standardbezeichnung Chemical zu verwenden. Wird in Berichten angezeigt, aber nicht in den Berechnungen verwendet.';
$ec_lang['lpn_quality_mass_units']='Masseneinheiten';
$ec_lang['lpn_quality_mass_units_tip']='Der Einheitenteil des Qualitätseintrags, aus den zwei EPANET-Möglichkeiten.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Qualitätstoleranz';
$ec_lang['lpn_quality_tolerance_tip']='Konzentrationsunterschied, unterhalb dessen EPANET zwei benachbarte Wasserpakete als eines behandelt. Leer verwendet den EPANET-Standardwert von 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='{chemical}-Konzentration';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Mittlere {chemical}-Konzentration';
$ec_lang['lpn_quality_initial']='Anfangskonzentration';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Menge des Stoffs an diesem Knoten beim Start des Laufs. Ein Reservoir behält diesen Wert für den gesamten Lauf, was der üblichen Angabe des Restgehalts entspricht, der ein Wasserwerk verlässt. Leer bedeutet 0.';
$ec_lang['lpn_result_concentration']='Konzentration';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Menge des Stoffs, die an diesem Punkt nach Transport und Reaktion verbleibt. Die Einheiten sind die, die unter Einstellungen, Berechnung, Wasserqualität zusammen mit dem Namen des Stoffs eingegeben wurden.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Quellenart';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Welche Art von Dosierung dieser Knoten dem durchfließenden Wasser zufügt. Konzentration behandelt das hier ins Netz eintretende Wasser so, als käme es mit dem Wert Quellkonzentration an. Massendosierung fügt jede Minute eine Stoffmasse hinzu, unabhängig vom Durchfluss. Sollwertdosierung hebt die den Knoten verlassende Konzentration auf den Wert Quellkonzentration an, aber nicht darüber hinaus. Durchflussproportionale Dosierung addiert den Wert Quellkonzentration zu dem, was bereits im Wasser enthalten ist.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Keine';
$ec_lang['lpn_source_type_concen']='Konzentration';
$ec_lang['lpn_source_type_mass']='Massendosierung';
$ec_lang['lpn_source_type_setpoint']='Sollwertdosierung';
$ec_lang['lpn_source_type_flowpaced']='Durchflussproportionale Dosierung';
$ec_lang['lpn_source_quality']='Quellkonzentration';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Stärke der Dosierung. Für jede Art außer der Massendosierung ist dies eine Konzentration, in den Einheiten, die unter Einstellungen, Berechnung, Wasserqualität neben der Chemikalie genannt sind; für eine Massendosierung ist es ein Massenstrom pro Minute. Leer bedeutet keine Chemikalienquelle, funktional gleichbedeutend mit 0.';
$ec_lang['lpn_source_pattern']='Quellenmuster';
$ec_lang['lpn_source_pattern_tip']='Ein Zeitmuster, das die Dosierung im Lauf der Zeit skaliert, für eine Dosierung, die nicht konstant ist. Kein Muster bedeutet, dass die Dosierung bei jedem Zeitschritt gleich ist.';
$ec_lang['lpn_mixing_model']='Mischungsmodell';
$ec_lang['lpn_mixing_model_tip']='Modell dafür, wie sich das bereits im Tank befindliche Wasser mit dem Zufluss vermischt. Vollständige Durchmischung vermischt den gesamten Zufluss sofort mit dem gesamten Tankvolumen. Zweikammer-Mischung füllt zuerst eine Einlaufzone und leitet den Überlauf an die Hauptzone weiter. FIFO-Kolbenströmung gibt das Wasser in der Reihenfolge ab, in der es eintraf. LIFO-Kolbenströmung stapelt es, sodass das zuletzt eingetretene Wasser als Erstes wieder austritt. Die Wahl beeinflusst Wasseralter und Restgehalt, nicht Druck oder Durchfluss.';
$ec_lang['lpn_mixing_mixed']='Vollständige Durchmischung';
$ec_lang['lpn_mixing_2comp']='Zweikammer-Mischung';
$ec_lang['lpn_mixing_fifo']='FIFO-Kolbenströmung';
$ec_lang['lpn_mixing_lifo']='LIFO-Kolbenströmung';
$ec_lang['lpn_mixing_fraction']='Mischungsanteil';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='Der Anteil des Tankvolumens, den die Einlaufzone einnimmt, zwischen 0 und 1. Nur die Zweikammer-Mischung nutzt ihn. Bleibt es leer, ist der ganze Tank die Einlaufzone, was auch EPANET annimmt.';
$ec_lang['lpn_reaction_bulk']='Reaktionskoeffizient im Wasserkörper';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Reaktion im Wasserkörper (siehe EPANET-Hilfe), verwendet für jedes Rohr und jeden Tank ohne eigenen Koeffizienten. Eine negative Zahl baut den Stoff ab, eine positive lässt ihn zunehmen. Leer bedeutet keine Reaktion im Wasserkörper.';
$ec_lang['lpn_reaction_wall']='Reaktionskoeffizient an der Rohrwand';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Reaktion an der Rohrwand, verwendet für jede Rohrleitung, die keinen eigenen hat. Eine negative Zahl baut den Stoff ab. Die Reaktion ist erster Ordnung, sofern eine importierte EPANET-Datei keine andere Ordnung angibt, daher ist der Koeffizient eine Länge pro Tag, geschrieben in der Längeneinheit des Projekts. Ein leeres Feld bedeutet keine Reaktion an der Rohrwand.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Diese Rohrleitung allein. Bleibt es leer, verwendet die Rohrleitung den für das gesamte Netz unter Einstellungen, Wasserqualität festgelegten Koeffizienten.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Reaktion im Wasser dieses Tanks, als Rate in 1/Tag. Eine negative Zahl baut den Stoff ab, eine positive lässt ihn zunehmen. Wasser verbleibt in einem Tank weit länger als in jedem Rohr, daher geht hier oft ein Restgehalt verloren. Leer bedeutet, dass der für das gesamte Netz unter Einstellungen, Berechnung, Wasserqualität festgelegte Reaktionskoeffizient im Wasserkörper verwendet wird.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Reaktion im Wasserkörper';
$ec_lang['lpn_reaction_wall_short']='Reaktion an der Wand';
$ec_lang['lpn_reaction_tank_short']='Reaktion';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/Tag';
$ec_lang['lpn_reaction_day']='Tag';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Reaktionsordnung im Wasserkörper';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='Der Exponent, mit dem die Konzentration für die Reaktion im Wasserkörper potenziert wird. Jede reelle Zahl ist zulässig. 1 ist der Standardwert und wird für die meisten Modellierungen des Chlorabbaus verwendet. 0 macht die Rate unabhängig davon, wie viel Chemikalie vorhanden ist.';
$ec_lang['lpn_reaction_order_tank']='Reaktionsordnung im Tank';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='Der Exponent, mit dem die Konzentration für die Reaktion im Wasser eines Tanks potenziert wird, getrennt von der Reaktionsordnung im Wasserkörper, damit ein Tank mit einer anderen Ordnung reagieren kann als die Rohre. Jede reelle Zahl ist zulässig, 1 ist der Standardwert. EPANET gibt dies in einer Datei als ORDER TANK an und hat in der EPANET-Oberfläche kein Eingabefeld dafür.';
$ec_lang['lpn_reaction_order_wall']='Reaktionsordnung an der Wand';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 bedeutet, dass die Wandreaktion gemäß dem angegebenen Koeffizienten (den angegebenen Koeffizienten) erfolgt. 0 bedeutet, dass sie nicht erfolgt. Dies ist ein Ein-/Aus-Schalter. Der Standardwert ist 1.';
$ec_lang['lpn_reaction_order_zero']='0, nullter Ordnung';
$ec_lang['lpn_reaction_order_first']='1, erster Ordnung';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Grenzkonzentration';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Eine Konzentration, der sich die Chemikalie annähert, anstatt bis auf null abzubauen oder unbegrenzt zu wachsen. Die Reaktion verlangsamt sich, je näher das Wasser dieser Konzentration kommt, und kommt dort zum Stillstand. Verwenden Sie einheitliche Einheiten. Kein Grenzwert, wenn leer.';
$ec_lang['lpn_reaction_rough_corr']='Rauheitskorrelation';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Faktor, der den Wandreaktionskoeffizienten mit der Rauheit jedes Rohrs korreliert, sodass ein raueres Rohr schneller reagiert. Ist er festgelegt, wird für jedes Rohr aus dessen Rauheit ein Wandkoeffizient berechnet, und der einzelne Wandkoeffizient oben wird nicht verwendet. Wird nicht verwendet, wenn leer.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Diese Seite bietet keinen eigenen Reaktionskoeffizienten an. Es gibt keinen Standardtest dafür, und veröffentlichte Feldwerte für dieselbe Wasserart weichen um das Zehnfache voneinander ab, sodass eine hier vorgegebene Zahl als Empfehlung verstanden würde. Geben Sie einen selbst gemessenen oder belegbaren Wert ein, oder lassen Sie die Felder für einen nicht reagierenden Stoff leer.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Energie';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Berichte';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Löser (Lauf)';
$ec_lang['lpn_energy_title']='Pumpenenergiebericht';
$ec_lang['lpn_energy_menu']='Pumpenenergie';
$ec_lang['lpn_energy_efficiency']='Pumpenwirkungsgrad (Prozent)';
$ec_lang['lpn_energy_efficiency_tip']='Der Wirkungsgrad von Strom zu Wasser, der für jede Pumpe ohne eigene Wirkungsgradkurve verwendet wird. EPANET verwendet 75 Prozent, wenn nichts angegeben ist.';
$ec_lang['lpn_energy_price']='Strompreis';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Kosten einer Kilowattstunde. Gilt für jede Pumpe ohne eigenen Preis. Leer bedeutet 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Kosten einer Kilowattstunde an dieser Pumpe. Leer bedeutet, dass der für das gesamte Netz unter Einstellungen, Energie festgelegte Preis verwendet wird.';
$ec_lang['lpn_energy_price_pattern']='Preismuster';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Ein Muster, das den Preis bei jedem Musterschritt vervielfacht, womit ein Schwachlasttarif angegeben wird. Bleibt es leer, gilt ein Preis über den ganzen Lauf.';
$ec_lang['lpn_energy_demand_charge']='Leistungspreis für Spitzenlast';
$ec_lang['lpn_energy_demand_charge_tip']='Pro kW, für die von den Pumpen verlangte Spitzenlast';
$ec_lang['lpn_energy_currency']='Währung';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Text, der neben jedem Kostenwert ausgedruckt wird. Er ist nur eine Bezeichnung; verwenden Sie durchgehend eine Währung.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Diese Seite bietet keinen eigenen Preis an. Was Strom kostet, hängt vom Versorgungsunternehmen, vom Land, von der Stunde und vom Jahr ab, sodass eine hier vorgegebene Zahl als Empfehlung verstanden würde. Geben Sie den Preis aus Ihrem eigenen Tarif ein.';
$ec_lang['lpn_energy_needs_run']='Pumpenenergie ist die über den Lauf integrierte Leistung, daher braucht sie eine Simulation mit erweitertem Zeitraum: den EPANET-Solver und eine Gesamtlaufzeit. Legen Sie unter Einstellungen, Berechnung, Zeit eine Gesamtlaufzeit fest, drücken Sie auf Berechnen und öffnen Sie dann Wasser, Berichte, Pumpenenergie.';
$ec_lang['lpn_energy_no_pumps']='Dieses Netz hat keine Pumpen, daher wird nirgends Leistung aufgenommen.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Szenarienvergleich';
$ec_lang['lpn_scncmp_menu_tip']='Eine Tabelle der Szenarien mit der Anzahl der Überschreibungen, dem niedrigsten Druck und der höchsten Geschwindigkeit je Szenario sowie eine Tabelle der Ergebnisse nach Element, die sich in eine Tabellenkalkulation kopieren lässt';
$ec_lang['lpn_scncmp_running']='Alle Szenarien werden gelöst…';
$ec_lang['lpn_scncmp_empty']='Es wurde noch nichts gezeichnet, daher gibt es nichts zu lösen.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Höchste Geschwindigkeit';
$ec_lang['lpn_scncmp_same']='In jedem Szenario gleich';
$ec_lang['lpn_scncmp_period_note']='Hat ein Szenario eine Gesamtlaufzeit, sind sein niedrigster Druck und seine höchste Geschwindigkeit die Extremwerte des gesamten Netzes zum angezeigten Zeitpunkt.';
$ec_lang['lpn_scncmp_current']='(derzeit geöffnet)';
$ec_lang['lpn_scncmp_note']='Jedes Szenario wird anhand einer Kopie der Zeichnung gelöst. Nichts hier ändert das Projekt, und das Szenario, in dem Sie arbeiten, bleibt unverändert.';
$ec_lang['lpn_energy_over']='Für eine Simulation mit erweitertem Zeitraum von {time}';
$ec_lang['lpn_energy_col_pump']='Pumpe';
$ec_lang['lpn_energy_col_running']='% der Laufzeit';
$ec_lang['lpn_energy_col_effic']='Wirkgr.';
$ec_lang['lpn_energy_col_avg_kw']='Ø kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='Die durchschnittliche Leistung, die diese Pumpe während des Betriebs aufnahm. Sie wird nicht über die Stillstandzeiten gemittelt, daher gibt eine Pumpe, die während eines Großteils der Simulation mit erweitertem Zeitraum stillstand, weiterhin die Leistung an, die sie während des Betriebs aufnahm.';
$ec_lang['lpn_energy_col_peak_kw']='Spitzen-kW';
$ec_lang['lpn_energy_col_cost']='Kosten';
$ec_lang['lpn_energy_total_kwh']='Verbrauchte Energie';
$ec_lang['lpn_energy_total_energy_cost']='Energiekosten';
$ec_lang['lpn_energy_peak_kw']='Spitzenleistung';
$ec_lang['lpn_energy_total_demand_charge']='Kosten für Spitzenlast';
$ec_lang['lpn_energy_total_cost']='Gesamtkosten';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Statusänderungen';
$ec_lang['lpn_reports_status_tip']='Chronologische Tabelle der Statusänderungen, gelesen aus den EPANET-Zeitschritten der letzten Simulation mit erweitertem Zeitraum: Pumpen und Ventile, die öffnen oder schließen, Tanks, die sich füllen, leeren, volllaufen oder trockenfallen, sowie Schritte, die nicht vollständig konvergiert sind.';
$ec_lang['lpn_status_title']='Statusänderungen';
$ec_lang['lpn_status_needs_run']='Der Statusbericht listet auf, was sich während einer Simulation mit erweitertem Zeitraum geändert hat. Legen Sie unter Einstellungen, Berechnung, Zeit eine Gesamtlaufzeit fest, drücken Sie Berechnen, und öffnen Sie dann Wasser, Berichte, Statusänderungen.';
$ec_lang['lpn_status_empty']='Während dieses Laufs hat sich der Status von nichts geändert.';
$ec_lang['lpn_status_col_event']='Ereignis';
$ec_lang['lpn_status_opened']='{type} {id} ist jetzt geöffnet';
$ec_lang['lpn_status_closed']='{type} {id} ist jetzt geschlossen';
$ec_lang['lpn_status_filling']='{type} {id} füllt sich jetzt';
$ec_lang['lpn_status_emptying']='{type} {id} leert sich jetzt';
$ec_lang['lpn_status_full']='{type} {id} ist jetzt voll';
$ec_lang['lpn_status_dry']='{type} {id} ist jetzt leer';
$ec_lang['lpn_status_no_converge']='Die hydraulische Lösung dieses Schritts ist nicht vollständig konvergiert; die angezeigten Zahlen stammen aus ihrer letzten Iteration.';
$ec_lang['lpn_status_note']='Stammt aus demselben Lauf mit erweitertem Zeitraum wie das Feld Tabellen und der Vollständige Bericht. Es wird nur eine Änderung aufgeführt, nicht jeder Schritt.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Vollständig';
$ec_lang['lpn_reports_full_tip']='Tabelle aller Knoten und Verbindungen zu jedem Berichtszeitpunkt des letzten Laufs';
$ec_lang['lpn_full_title']='Vollständiger Bericht';
$ec_lang['lpn_full_needs_run']='Der vollständige Bericht listet jeden Knoten und jede Verbindung zu jedem Berichtszeitschritt auf. Drücken Sie Berechnen, und öffnen Sie dann Wasser, Berichte, Vollständig.';
$ec_lang['lpn_full_note']='Eine Zeile je Knoten oder Verbindung und Berichtszeitschritt, in den im Bereich Tabellen angezeigten Einheiten. Eine Zelle ist leer, wo der Knoten oder die Verbindung diese Größe nicht hat. Herunterladen, Kopieren oder Drucken enthält jeden Zeitschritt; die Tabelle unten zeigt jeweils einen.';
$ec_lang['lpn_full_step_label']='Zeitschritt';
$ec_lang['lpn_full_download_csv']='CSV herunterladen';
$ec_lang['lpn_full_print']='Bericht drucken';
$ec_lang['lpn_full_col_time']='Zeit (hr)';
$ec_lang['lpn_full_col_type']='Typ';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Konzentration';
$ec_lang['lpn_quality_named_concentration_short']='{chemical}-Konzentration';
$ec_lang['lpn_full_row_count']='Zeilen ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Kalibrierung';
$ec_lang['lpn_reports_calib_tip']='Vergleicht gemessene Felddaten aus einer Kalibrierdatei mit dem letzten Lauf: Statistiken, ein Korrelationsdiagramm und Mittelwertvergleiche.';
$ec_lang['lpn_calib_title']='Kalibrierungsbericht';
$ec_lang['lpn_calib_param']='Parameter';
$ec_lang['lpn_calib_param_tip']='Die Größe, die die Kalibrierdatei misst. Für jeden Parameter wird eine Datei gehalten.';
$ec_lang['lpn_calib_load']='Kalibrierdatei laden…';
$ec_lang['lpn_calib_load_tip']='Eine Textdatei mit einer Standort-ID, einer Zeit und einem Messwert in jeder Zeile. Die Zeit wird ab dem Beginn der Simulation gemessen, in Dezimalstunden oder Stunden:Minuten. Ein Semikolon beginnt einen Kommentar. Eine Zeile mit nur einer Zeit und einem Wert gehört zum Standort darüber.';
$ec_lang['lpn_calib_none']='Für diesen Parameter ist keine Kalibrierdatei geladen.';
$ec_lang['lpn_calib_session']='Eine Kalibrierdatei wird nur für diese Sitzung gehalten. Sie wird weder mit dem Projekt noch auf diesem Gerät gespeichert.';
$ec_lang['lpn_calib_file']='{file}: Messungen ({n}) an Standorten ({m}).';
$ec_lang['lpn_calib_units']='Die Werte der Datei werden in den Einheiten dieses Projekts gelesen: {unit}.';
$ec_lang['lpn_calib_missing']='In der Datei genannt, aber nicht in diesem Netz: {ids}.';
$ec_lang['lpn_calib_missing_count']='Übersprungene Messungen, weil ihr Standort nicht in diesem Netz liegt: {n}.';
$ec_lang['lpn_calib_bad_lines']='Zeilen, die nicht gelesen werden konnten, übersprungen: {lines}';
$ec_lang['lpn_calib_outside']='Übersprungene Messungen außerhalb der Zeiten, die dieser Lauf ausgegeben hat: {n}.';
$ec_lang['lpn_calib_no_value']='Übersprungene Messungen ohne berechneten Wert zu ihrer Zeit: {n}.';
$ec_lang['lpn_calib_single']='Dies ist ein Lauf mit einem einzigen Zeitraum, daher wird jede Messung mit seinem einen Ergebnis verglichen, unabhängig von der Zeit, die die Datei angibt.';
$ec_lang['lpn_calib_needs_run']='Es gibt noch keine Ergebnisse zum Vergleichen. Der Bericht füllt sich, sobald das Netz berechnet wurde.';
$ec_lang['lpn_calib_no_pairs']='Keine Messung konnte verglichen werden, daher gibt es nichts darzustellen.';
$ec_lang['lpn_calib_tab_stats']='Statistik';
$ec_lang['lpn_calib_tab_corr']='Korrelationsdiagramm';
$ec_lang['lpn_calib_tab_means']='Mittelwertvergleiche';
$ec_lang['lpn_calib_col_location']='Standort';
$ec_lang['lpn_calib_col_n']='Anz. Beob.';
$ec_lang['lpn_calib_col_obs_mean']='Beobachteter Mittelwert';
$ec_lang['lpn_calib_col_sim_mean']='Berechneter Mittelwert';
$ec_lang['lpn_calib_col_mean_err']='Mittlerer Fehler';
$ec_lang['lpn_calib_col_mean_err_tip']='Der Mittelwert der Absolutbeträge der Differenzen zwischen jedem beobachteten Wert und dem berechneten Wert zur selben Zeit.';
$ec_lang['lpn_calib_col_rms_err']='RMS-Fehler';
$ec_lang['lpn_calib_col_rms_err_tip']='Quadratischer Mittelwertfehler (Root Mean Square Error): die Quadratwurzel aus dem Mittelwert der quadrierten Differenzen zwischen beobachteten und berechneten Werten.';
$ec_lang['lpn_calib_network']='Netz';
$ec_lang['lpn_calib_corr_means']='Korrelation zwischen den Mittelwerten: {r}';
$ec_lang['lpn_calib_corr_none']='Korrelation zwischen den Mittelwerten: Sie braucht mindestens zwei Standorte mit unterschiedlichen Mittelwerten.';
$ec_lang['lpn_calib_axis_obs']='Beobachtet: {q}';
$ec_lang['lpn_calib_axis_sim']='Berechnet: {q}';
$ec_lang['lpn_calib_observed']='Beobachtet';
$ec_lang['lpn_calib_computed']='Berechnet';
$ec_lang['lpn_calib_point']='{id}, {time}: beobachtet {o}, berechnet {s}';
$ec_lang['lpn_calib_corr_note']='Jeder Punkt ist eine Messung. Je näher die Punkte an der Diagonallinie liegen, desto besser stimmen die berechneten mit den beobachteten Werten überein.';
$ec_lang['lpn_calib_ts_point']='Gemessen an {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Ringe sind gemessene Werte aus der Kalibrierdatei.';
$ec_lang['lpn_energy_no_price']='Es ist kein Strompreis angegeben, daher sind alle Kosten hier null. Legen Sie einen unter Einstellungen, Energie fest.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Dieses Netz gibt einen Preis von null an, daher sind alle Kosten hier null. Ändern Sie ihn unter Einstellungen, Energie.';
$ec_lang['lpn_energy_curve_note']='Diese Pumpen verweisen auf eine Wirkungsgradkurve ohne Punkte: {ids}. Sie liefen mit dem für das gesamte Netz festgelegten Wirkungsgrad.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Weglassen';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Knoten und Verbindung';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Gleiche Intervalle';
$ec_lang['lpn_color_mode_quantile']='Quantil (gleiche Anzahl)';
$ec_lang['lpn_color_mode_jenks']='Natürliche Grenzen (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Standardabweichung';
$ec_lang['lpn_color_mode_pretty']='Gerundet';
$ec_lang['lpn_color_mode_log']='Logarithmisch';
$ec_lang['lpn_color_mode_manual']='Manuell';

// ---- LIBRARIES (ROADMAP Tasks 462 and 460) ---------------------------------------------------
// The document has carried patterns, curves and controls since Task 423; nothing on the page could
// see one. This is that interface. Tom, 2026-08-20: "for Water Networks, I think we also need the
// following in a group: Libraries (Patterns, Curves, Controls, Pumps, Pipes, Custom), Settings,
// Simulate, Transport, Time selectors."
//
// ONE NAME, THREE DOORS: the toolbar button, the Edit menu row and the box's own title all read
// this key, exactly as lpn_tool_settings serves the Settings box's three.
// Plural, because it is a shelf of them: a user opens Libraries to reach the patterns, not to reach
// "the library".
$ec_lang['lpn_library_menu']='Bibliotheken';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Muster';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Ein Muster ist eine sich wiederholende Liste von Multiplikatoren. Jeder gilt für einen Muster-Zeitschritt, sodass 24 Zahlen bei einem Ein-Stunden-Schritt einen sich wiederholenden Tag ergeben. Eine Entnahme von 10 mit einem Multiplikator von 1,5 ergibt zu diesem Zeitpunkt 15.';
$ec_lang['lpn_library_curves']='Kennlinien';
$ec_lang['lpn_library_curves_tip']='Pumpendruckhöhe oder Wirkungsgrad über Durchfluss, Ventilverlust über Durchfluss oder Tankvolumen über Tiefe';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Kennlinien sind Pumpen und Ventilen zugeordnet. Für eine Pumpenkennlinie verwendet der Lauf eine wie angezeigt durch die Punkte gelegte Kennlinie; für jede andere Art verbindet er die Punkte wie angezeigt mit geraden Linien.';
$ec_lang['lpn_library_curve_add']='Kennlinie hinzufügen';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Kennlinientyp';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Gleichung';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='Die durch die Punkte gelegte Kennlinie, wie sie im Diagramm unten gezeichnet ist. Sie wird jedes Mal, wenn sie angezeigt wird, aus den Punkten neu berechnet und nie gespeichert, und ihre Werte stehen in den Einheiten der obigen Tabelle. Der eingebaute Solver rechnet mit dieser Gleichung; der EPANET-Solver liest die Punkte selbst.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Wählen Sie in einer Tabellenkalkulation eine oder zwei Spalten aus, kopieren Sie sie, und fügen Sie sie in die erste Zielzelle ein. Zeilen werden nach Bedarf hinzugefügt. Direkt aus einer EPANET-Datei kopierte Zeilen, einschließlich des Kennliniennamens, können ebenfalls eingefügt werden.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Diesen Punkt entfernen';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Punkte kopieren';
$ec_lang['lpn_library_curve_copy_tip']='Jeden Punkt als zwei Spalten kopieren, bereit zum Einfügen in eine Tabellenkalkulation.';
$ec_lang['lpn_library_curve_copy_manual']='Diese Punkte kopieren';
$ec_lang['lpn_library_curve_used_by']='Anlagen, die diese Kennlinie verwenden';
$ec_lang['lpn_library_curve_unused']='Nichts verwendet diese Kennlinie.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Diese Kennlinie wird von Elementen verwendet ({count}): {ids}. Weisen Sie ihnen zuerst eine andere Kennlinie zu, und löschen Sie dann diese.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Rohrtypen';
$ec_lang['lpn_library_pipetypes_tip']='Ein Rohrtyp ist eine Definition, auf die sich mehrere Rohre für ihren Durchmesser, ihre Rauheit und ihre Reaktionskoeffizienten beziehen können. Das Bearbeiten der Definition ändert jedes Rohr, das sie verwendet.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Jedes Projekt hat eine eigene Rohrtyp-Bibliothek. In einer Rohrtyp-Definition dürfen Eigenschaften leer bleiben; ein Rohrtyp kann beispielsweise eine Rauheit und keinen Durchmesser angeben. Rohrtypen werden den Rohren in den Rohreigenschaften zugeordnet. Das Bearbeiten einer Definition hier ändert jedes Rohr, das sich darauf bezieht.';
$ec_lang['lpn_library_pipetype_add']='Rohrtyp hinzufügen';
$ec_lang['lpn_library_pipetype_blank_tip']='Leere Eigenschaften in einer Rohrtyp-Definition bleiben zur individuellen Eingabe für jedes Rohr offen.';
$ec_lang['lpn_library_pipetype_used_by']='Rohre, die diesen Typ verwenden';
$ec_lang['lpn_library_pipetype_unused']='Nichts verwendet diesen Rohrtyp.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Dieser Rohrtyp wird von Rohren verwendet ({count}): {ids}. Lösen Sie ihn von diesen, bevor Sie ihn löschen.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Rohrtyp';
$ec_lang['lpn_field_pipetype_tip']='Der Rohrtyp aus der Projektbibliothek, den dieses Rohr verwendet. Eigenschaften, die im Rohrtyp enthalten sind, können hier nicht bearbeitet werden. Lösen Sie den Rohrtyp, um die Bearbeitung hier zu ermöglichen.';
$ec_lang['lpn_pipetype_none']='Kein Rohrtyp gewählt';
$ec_lang['lpn_pipetype_detach']='Vom Rohrtyp lösen';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Die Werte, die dieses Rohr von seinem Typ übernimmt, in das Rohr selbst kopieren und den Typ nicht mehr verwenden. Die Werte des Rohrs ändern sich jetzt nicht, und von nun an werden diese Werte hier bearbeitet.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Formstücke';
$ec_lang['lpn_library_fittings_tip']='Formstücke mit Einzelverlustkoeffizienten, zu Listen zusammengefasst';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Jedes Projekt hat eine eigene Formstück-Bibliothek. Eine Formstückliste enthält Formstücke mit jeweils einer Menge und ergibt zusammen einen einzigen Einzelverlustkoeffizienten. Sowohl Rohre als auch Rohrtypen können sich auf eine Liste beziehen.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='Die hier angebotenen Formstücke sind die dreizehn aus Tabelle 3.3 des EPANET-2.2-Benutzerhandbuchs. Die Auswahl eines Formstücks kopiert dessen Koeffizienten in die Zeile, wo Sie ihn ändern können. Ein Koeffizient hängt von der Größe und dem Fabrikat des Formstücks ab, betrachten Sie die Tabelle daher als Ausgangspunkt und nicht als endgültige Werte.';
$ec_lang['lpn_library_fittings_add']='Formstückliste hinzufügen';
$ec_lang['lpn_library_fittings_used_by']='Rohre, die diese Formstückliste verwenden';
$ec_lang['lpn_library_fittings_unused']='Nichts verwendet diese Formstückliste.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Diese Formstückliste wird von Rohren verwendet ({count}): {ids}. Lösen Sie sie von diesen, bevor Sie sie löschen.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Bibliotheken…';
$ec_lang['lpn_library_import_tip']='Wählen Sie eine andere Projektdatei und kopieren Sie ganze Bibliotheken daraus in dieses Projekt. Alles, dessen Name hier bereits vergeben ist, wird übersprungen und aufgelistet, sodass nichts, was Sie bereits haben, verändert wird.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Wählen Sie, was aus {file} kopiert werden soll';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Jede angehakte Bibliothek wird vollständig kopiert. Löschen Sie danach, was Sie nicht möchten, so wie Sie jeden anderen Eintrag löschen.';
$ec_lang['lpn_library_import_go']='Importieren';
$ec_lang['lpn_library_import_no_libraries']='Diese Projektdatei hat keine Bibliotheken zum Kopieren.';
$ec_lang['lpn_library_import_heading']='Importiert aus {file}';
$ec_lang['lpn_library_import_added']='Kopiert: {names}';
$ec_lang['lpn_library_import_conflict']='Übersprungen, weil dieses Projekt bereits einen Eintrag mit demselben Namen hat: {names}. Hier wurde nichts geändert. Benennen Sie einen der beiden um und importieren Sie erneut, wenn Sie beide möchten.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Diese Projektdatei hat nichts davon zum Kopieren.';
$ec_lang['lpn_library_import_curve_shape']='Diese Kennlinien wurden genau so übernommen, wie die Datei sie geschrieben hat, und ein Lauf kann eine davon erst verwenden, wenn ihre erste Spalte von Punkt zu Punkt ansteigt: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Diese Rohrtypen verweisen auf eine Formstückliste, die dieses Projekt nicht hat: {names}. Importieren Sie die Formstück-Bibliothek aus derselben Datei, um diese Verweise aufzulösen.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Warnung: Einheiten stimmen nicht überein. Wird unverändert importiert. Nicht empfohlen.';
$ec_lang['lpn_library_import_units_line']='{name}: Dieses Projekt zeigt {mine}, die Datei zeigt {theirs}.';
$ec_lang['lpn_fitting_qty']='Menge';
$ec_lang['lpn_fitting_name']='Formstück';
$ec_lang['lpn_fitting_k']='Koeffizient';
$ec_lang['lpn_fitting_add']='Formstück hinzufügen';
$ec_lang['lpn_fitting_remove']='Entfernen';
$ec_lang['lpn_fitting_total']='Gesamter Einzelverlustkoeffizient, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Formstückliste';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Eine Formstückliste aus der Projektbibliothek. Ihre Mengen und Koeffizienten werden zum Einzelverlustkoeffizienten dieses Rohrs aufaddiert, und das Koeffizientenfeld ist dann nur lesbar. Wählen Sie keine Liste, um den Koeffizienten selbst einzugeben.';
$ec_lang['lpn_fittings_none']='Keine Formstückliste gewählt';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Ventil (Globe), vollständig geöffnet';
$ec_lang['lpn_fitting_angle']='Winkelventil, vollständig geöffnet';
$ec_lang['lpn_fitting_swingcheck']='Rückschlagklappe, vollständig geöffnet';
$ec_lang['lpn_fitting_gate']='Schieber, vollständig geöffnet';
$ec_lang['lpn_fitting_elbow_short']='Kurzradius-Bogen';
$ec_lang['lpn_fitting_elbow_medium']='Mittelradius-Bogen';
$ec_lang['lpn_fitting_elbow_long']='Langradius-Bogen';
$ec_lang['lpn_fitting_elbow_45']='45-Grad-Bogen';
$ec_lang['lpn_fitting_return_bend']='Geschlossener Rückbogen';
$ec_lang['lpn_fitting_tee_run']='Standard-T-Stück, Durchfluss geradeaus';
$ec_lang['lpn_fitting_tee_branch']='Standard-T-Stück, Durchfluss durch Abzweig';
$ec_lang['lpn_fitting_entrance']='Rechtwinklige Einlaufkante';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Auslass';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Anderes Formstück';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Die exportierte EPANET-Datei ist rechnerisch gleichwertig zu diesem Projekt. Für Folgendes bietet sie jedoch keinen Platz:';
$ec_lang['lpn_inp_export_flat_types']='Rohre hier ({n}) beziehen sich auf Rohrtypen ({t}). In der Datei trägt jedes dieser Rohre eine eigene Kopie der Zahlen, sodass die Ergebnisse gleich sind. Was die Datei nicht aufnehmen kann, ist der Rohrtyp selbst; die Verknüpfung zwischen einer Definition und jedem Rohr, das sie verwendet, wird daher nur in der Projektdatei festgehalten.';
$ec_lang['lpn_inp_export_flat_coords']='Eine EPANET-Datei enthält eine Position für jeden Knoten. Dieses Szenario platziert {n} davon anderswo, und das sind die Positionen in der Datei. Jedes andere Szenario behält seine Positionen nur in der Projektdatei.';
$ec_lang['lpn_inp_export_flat_fittings']='Eine EPANET-Datei kann die Liste der Bögen, Ventile und T-Stücke aus Ihrer Projektdatei nicht enthalten. Der Einzelverlustkoeffizient der Rohre hier ({n}) wird aus einer Formstückliste aufaddiert. Die Summe wird unverändert in die Datei übernommen, sodass sich an den Ergebnissen nichts ändert.';
$ec_lang['lpn_library_controls']='Steuerungen';
$ec_lang['lpn_library_controls_tip']='Eine Steuerung ist eine Anweisung, die eine Verbindung öffnet oder schließt oder ihre Einstellung ändert, abhängig von einem Tankwasserstand, einem Knotendruck oder der Uhrzeit.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Muster hinzufügen';
$ec_lang['lpn_library_pattern_values']='Multiplikatoren';
$ec_lang['lpn_library_pattern_values_tip']='Die Multiplikatoren, getrennt durch Leerzeichen oder Kommas. Fügen Sie bei Bedarf eine Spalte aus einer Tabellenkalkulation ein. Die Liste wiederholt sich für die gesamte Dauer des Laufs und muss diesen daher nicht vollständig abdecken.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Multiplikatoren: {n}, im Abstand von {step}, über {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Schritt';
$ec_lang['lpn_library_pattern_none']='Kein Muster';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Standard';
$ec_lang['lpn_settings_default_pattern']='Standard-Entnahmemuster';
$ec_lang['lpn_settings_default_pattern_tip']='Jeder Entnahmeknoten ohne eigenes Muster verwendet dieses.';
$ec_lang['lpn_junction_pattern_unknown']='Kein Muster in diesem Projekt hat die ID {id}, daher blieb der Entnahmeknoten unverändert.';
$ec_lang['lpn_settings_default_pattern_none']='Keines (konstant)';
$ec_lang['lpn_demand_pattern_default']='(Standard: {id})';
$ec_lang['lpn_demand_pattern_constant']='(konstant)';
$ec_lang['lpn_library_pattern_default_mark']='(Standard)';
$ec_lang['lpn_library_pattern_default_tip']='Das Standard-Entnahmemuster. Ändern Sie es unter Einstellungen, Standard-Entnahmemuster.';
$ec_lang['lpn_library_pattern_default_deleted_to']='Muster {id} war das Standard-Entnahmemuster. Entnahmeknoten ohne Muster verwenden jetzt Muster {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='Muster {id} war das Standard-Entnahmemuster. Entnahmeknoten ohne Muster verwenden jetzt eine konstante Entnahme.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Szenarien, die es ebenfalls als ihr Standardmuster verwendeten: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='Das Muster {id} war in diesen Szenarien das Standardmuster für die Entnahme: {list}.';
$ec_lang['lpn_library_control_add']='Steuerung hinzufügen';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Ein Satz, in den Wörtern, die EPANET verwendet. Vier Formen: LINK 9 OPEN IF NODE 2 BELOW 110, LINK 9 CLOSED IF NODE 2 ABOVE 140, LINK 10 OPEN AT TIME 1 und LINK 12 CLOSED AT CLOCKTIME 3 AM. Statt OPEN oder CLOSED können Sie eine Zahl schreiben, die eine Ventileinstellung oder eine Pumpendrehzahl ist. Lassen Sie die Schlüsselwörter auf Englisch; sie sind es, was die Seite liest.';
$ec_lang['lpn_library_control_ok']='✓ Verstanden';
$ec_lang['lpn_library_control_bad']='⚠ Nicht verstanden';
$ec_lang['lpn_library_control_missing']='⚠ Dieses Netz enthält nichts mit dem Namen {id}';
$ec_lang['lpn_library_rules']='Regeln';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Eine Regel öffnet oder schließt eine Verbindung oder ändert deren Einstellung, wenn ein Wasserstand, ein Druck, ein Durchfluss oder die Zeit einen festgelegten Wert erreicht. Eine Regel kann mehr als eine Bedingung prüfen und die Aktion festlegen, die bei nicht erfüllter Bedingung auszuführen ist.';
$ec_lang['lpn_library_rule_add']='Regel hinzufügen';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Eine Klausel pro Zeile. Es folgen Beschreibungen mit Beispielen in „GROSSBUCHSTABEN“. Zeile 1: Name der Regel, „RULE 1“. Zeile 2: eine Bedingung, „IF TANK 2 LEVEL BELOW 17.1“. Zeile 3: eine Aktion, „THEN PUMP 9 STATUS IS OPEN“. Zeile 4: eine Priorität, „PRIORITY 1“. Fügen Sie AND- oder OR-Zeilen hinzu, um mehr als eine Bedingung zu prüfen, und ELSE-Zeilen, um die Aktion festzulegen, wenn die Bedingung nicht erfüllt ist. Eine Bedingung kann LEVEL, HEAD, GRADE, PRESSURE oder DEMAND an einem Knoten lesen, FLOW, STATUS oder SETTING an einer Verbindung oder TIME und CLOCKTIME an SYSTEM. Verwenden Sie durchgängig die Projekteinheiten. Schlüsselwörter müssen auf Englisch stehen.';
$ec_lang['lpn_library_rule_ok']='✓ Diese Regel wurde gelesen';
$ec_lang['lpn_library_rule_bad']='⚠ Diese Regel konnte nicht gelesen werden';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Basisentnahme';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='Der Durchfluss, den dieser Knoten zum angezeigten Zeitschritt entnimmt: jede Basisentnahme multipliziert mit ihrem eigenen Muster, aufsummiert. Er ist ein Ergebnis, keine Eingabe.';
$ec_lang['lpn_field_demand_pattern']='Entnahmemuster';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Entnahmekategorie hinzufügen';
$ec_lang['lpn_demand_remove']='Diese Entnahme entfernen';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Druckhöhenmuster';
$ec_lang['lpn_field_head_pattern_tip']='Muster des Wasserspiegels dieses Reservoirs im Lauf. Die oben angegebene Druckhöhe wird mit dem Muster multipliziert.';
$ec_lang['lpn_field_pump_speed']='Relative Drehzahl';
$ec_lang['lpn_field_pump_speed_tip']='Relativ zu der Drehzahl, mit der die veröffentlichte Kennlinie erzeugt wurde. Wird ignoriert (nicht skaliert), wenn ein Drehzahlmuster vorliegt.';
$ec_lang['lpn_field_speed_pattern']='Drehzahlmuster';
$ec_lang['lpn_field_speed_pattern_tip']='Jeder Mustereintrag gibt die relative Drehzahl für diesen Teil des Laufs an, statt einen Basiswert zu skalieren.';

// ---- place-name search and terrain elevations (Task 507) ---------------------------------------
// Both features ask an outside service for something, and each asks its own permission question
// first. The dialog is the feature, so it is translated like anything else: it shipped as English
// literals inside js/lpn-search.js and js/lpn-terrain.js, which meant a permission dialog nobody
// could read in 26 of the 27 languages. The literals stay in those files as the fallback; these
// keys are what the visitor actually sees.
//
// THE CONSENT TEXT IS ONE KEY PER PARAGRAPH, joined with a blank line in JS. A lang value is one
// line by construction here -- nothing in these files has ever held a newline -- and splitting is
// better than inventing a line-break placeholder: a translator sees four short questions instead of
// one wall, and the order of the paragraphs stays ours rather than the translation's.
$ec_lang['lpn_search_menu']='Nach einem Ort suchen…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='Bei der ersten Verwendung wird um Erlaubnis gefragt, weil Suchanfragen an den Ortsnamendienst von OpenStreetMap gesendet werden.';
$ec_lang['lpn_search_bar']='Nach Namen suchen…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='Die Suche nach Ortsnamen sendet die eingegebenen Wörter an nominatim.openstreetmap.org, den kostenlosen Ortsnamendienst der OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='Dies ist ein anderer Dienst als die Straßenkartenbilder hinter dem Projekt. Die Bilder geben nur an, welcher Ausschnitt angezeigt wird. Eine Suche gibt an, was eingegeben wurde. Der Ortsnamendienst erhält die Suchwörter und die IP-Adresse. Wir senden nichts weiter und führen kein Protokoll der Suchen.';
$ec_lang['lpn_search_consent_3']='Dürfen wir Ihre Suchanfragen an den Ortsnamendienst senden?';
$ec_lang['lpn_search_consent_4']='Wenn Sie Nein sagen, funktioniert alles andere auf dieser Seite genau wie jetzt weiter, einschließlich Zu einer Breite und Länge gehen. Ein Ja merken wir uns, damit wir nicht erneut fragen müssen. Ein Nein wird überhaupt nicht gespeichert.';
$ec_lang['lpn_search_refused']='Die Ortsnamensuche ist ausgeschaltet, und es wurde nichts gesendet. Der Befehl Zu einer Breite und Länge gehen funktioniert weiterhin.';
$ec_lang['lpn_search_prompt']='Suchen Sie einen Ort nach Namen. Eine Stadt, eine Straße, ein Wahrzeichen — zum Beispiel: Petaluma, Kalifornien';
$ec_lang['lpn_search_empty']='Geben Sie einen Ortsnamen zum Suchen ein.';
$ec_lang['lpn_search_working']='Suche läuft…';
$ec_lang['lpn_search_busy']='Eine Suche läuft bereits. Warten Sie, bis sie abgeschlossen ist.';
$ec_lang['lpn_search_choose']='Mehr als ein Ort passt. Welcher?';
$ec_lang['lpn_search_nochoice']='Nichts ausgewählt, daher hat sich die Karte nicht bewegt.';
$ec_lang['lpn_search_badchoice']='Das ist keine der Zahlen in der Liste.';
$ec_lang['lpn_search_none']='Für diesen Namen wurde nichts gefunden.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Der Ortsnamendienst hat die Anfragerate begrenzt. Warten Sie eine Minute, und versuchen Sie es erneut.';
$ec_lang['lpn_search_http']='Der Ortsnamendienst hat einen Fehler zurückgegeben.';
$ec_lang['lpn_search_timeout']='Der Ortsnamendienst hat nicht rechtzeitig geantwortet. Alles andere auf dieser Seite funktioniert auch ohne ihn.';
$ec_lang['lpn_search_unreadable']='Der Ortsnamendienst hat eine Antwort zurückgegeben, die diese Seite nicht lesen konnte.';
$ec_lang['lpn_search_offline']='Wir konnten den Ortsnamendienst nicht erreichen. Möglicherweise sind Sie offline. Alles andere auf dieser Seite funktioniert auch ohne ihn, einschließlich Zu einer Breite und Länge gehen.';
$ec_lang['lpn_search_toofast']='Der Ortsnamendienst erlaubt eine Suche pro Sekunde. Versuchen Sie es gleich noch einmal.';
$ec_lang['lpn_search_nofetch']='Dieser Browser kann den Ortsnamendienst nicht erreichen.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox stellt dies aus vielen öffentlichen Höhendatensätzen zusammen, daher hängt die Genauigkeit vom Standort ab. Wo eine nationale Lidar-Vermessung vorliegt, wie USGS 3DEP in weiten Teilen der Vereinigten Staaten und Entsprechungen anderswo, kann sie horizontal besser als 1 m und vertikal auf wenige Zehntelmeter genau sein. Wo nur globale Daten vorliegen, beträgt sie horizontal etwa 30 m und vertikal mehrere Meter. Mapbox gibt nicht an, welche Quelle zutrifft. Behandeln Sie es als Höhenlinienkarte, nicht als Vermessung, und prüfen Sie jeden Wert, von dem der Entwurf abhängt.';
$ec_lang['lpn_terrain_consent_1']='Das Ausfüllen von Höhen sendet die Position jedes Knotens, der eine benötigt — seine Breite und Länge — an api.mapbox.com, um dort die Geländehöhe nachzuschlagen.';
$ec_lang['lpn_terrain_consent_2']='Das ist eine andere Frage als die Kartenbilder hinter Ihrem Projekt. Die Bilder sagen nur, wohin Sie gerade schauen. Diese Positionen sind Ihr Netz selbst. Mapbox erhält diese Koordinaten und Ihre IP-Adresse. Wir senden nichts weiter: keinen Namen, keine Rohre, kein Projekt. Wir führen kein Protokoll darüber, und auf diesem Gerät wird nichts gespeichert außer Ihrer Antwort auf diese Frage.';
$ec_lang['lpn_terrain_consent_3']='Dürfen wir die Positionen Ihrer Knoten an Mapbox senden?';
$ec_lang['lpn_terrain_consent_4']='Wenn Sie Nein sagen, funktioniert alles andere auf dieser Seite genau wie jetzt weiter, und Sie können Höhen wie bisher selbst eingeben. Ein Ja merken wir uns, damit wir nicht erneut fragen müssen. Ein Nein wird überhaupt nicht gespeichert.';
$ec_lang['lpn_terrain_refused']='Höhen wurden nicht eingetragen, und es wurde nichts gesendet. Sie können wie bisher von Hand eingegeben werden.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Die Höhe von {n} Knoten aus dem Mapbox-DEM ausfüllen?';
$ec_lang['lpn_terrain_confirm_default_1']='Jeder Knoten hat bereits eine Höhe, und {n} davon stehen noch auf {v}, der Höhe, mit der ein neuer Knoten beginnt, und nicht auf einem eingegebenen Wert.';
$ec_lang['lpn_terrain_confirm_default_2']='Die Höhe dieser Knoten ({n}) durch Werte aus dem Mapbox-DEM ersetzen?';
$ec_lang['lpn_terrain_keep']='{k} Knoten haben bereits eine Höhe und werden nicht verändert.';
$ec_lang['lpn_terrain_undo']='Ein einziges Rückgängig (Strg-Z) stellt sie alle wieder her.';
$ec_lang['lpn_terrain_requests']='{n} Anfrage(n) an api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Höhen werden bereits eingetragen. Warten Sie, bis dies abgeschlossen ist.';
$ec_lang['lpn_terrain_offmap']='Diese Knotenpositionen liegen nicht auf der Geländekarte, daher wurde nichts gesendet.';
$ec_lang['lpn_terrain_too_wide']='Diese Knoten erstrecken sich über zu viel von der Erde, um sie in einem Vorgang zu lesen ({n} Kachelanfragen). Es wurde nichts gesendet.';
$ec_lang['lpn_terrain_cancelled']='Es wurde nichts geändert und nichts gesendet.';
$ec_lang['lpn_terrain_nofetch']='Dieser Browser kann den Geländedienst nicht erreichen.';
$ec_lang['lpn_terrain_working']='Geländeoberfläche wird gelesen…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Der Geländedienst hat die Anfrage abgelehnt ({status}), daher wurde keine Höhe geändert. Möglicherweise erlaubt das von dieser Seite verwendete Mapbox-Token die Webadresse, auf der Sie sich befinden, nicht.';
$ec_lang['lpn_terrain_failed']='Wir konnten den Geländedienst nicht erreichen, daher wurde keine Höhe geändert. Möglicherweise sind Sie offline. Alles andere auf dieser Seite funktioniert auch ohne ihn.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Der Geländedienst hat die Anfragerate begrenzt (429), daher wurde keine Höhe geändert. Versuchen Sie es in einer Minute erneut.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Der Geländedienst hat mit einem Fehler geantwortet ({status}), daher wurde keine Höhe geändert. An Ihrem Netz liegt es nicht.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Keiner dieser Knoten hat eine Position auf der Erde, daher wurde nichts gesendet und keine Höhe geändert. Das Einlesen der Geländeoberfläche erfordert ein Projekt in Breite und Länge, oder eines auf einer Projektion, die diese Seite platzieren kann.';
$ec_lang['lpn_terrain_done']='{n} Höhe(n) ausgefüllt.';
$ec_lang['lpn_terrain_missed']='{m} konnten nicht gelesen werden und sind noch leer.';
$ec_lang['lpn_terrain_partial']='{f} Geländekachel(n) hat/haben nicht geantwortet.';
$ec_lang['lpn_terrain_will_ids']='Diese Knoten erhalten eine Höhe: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Das sind diese Knoten: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Diese Knoten haben eine Höhe erhalten: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Diese Knoten haben noch keine Höhe: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids} und {n} weitere';

// ---- Fire flow: the whole-system sweep (ROADMAP Task 530) ---------------------------------------
// Tom's question, 2026-08-27: which junctions can provide the fire flow their code asks for, and
// which of them break something else in the system while doing it. So there is ONE run and TWO
// reports, and every junction comes back Passing, Failing, or with a Design issue.
//
// THE DEMAND GOES ON THE JUNCTION ITSELF and no hydrant is modelled. That is what both inspectable
// tools do, and it is why lpn_ff_accounting exists: how hydrant losses are accounted for has to be
// said out loud rather than assumed by the reader.
//
// {flow} and {velocity} are quantities with their units, {pressure} a pressure with its unit,
// {id} a junction or pipe name, and {done}, {total}, {n}, {pass}, {fail}, {design} and {solves}
// are whole numbers. Every one is substituted, never concatenated.
$ec_lang['lpn_analyze_menu']='Analysieren';
$ec_lang['lpn_analyze_menu_tip']='Analysen, die das Netz auf einer Kopie berechnen: Löschwassermenge an jedem Entnahmeknoten, der Verlust jedes Rohrs, jeder Pumpe und jedes Ventils sowie die hinauf- oder herunterskalierten Entnahmen.';
$ec_lang['lpn_ff_menu']='Löschwasserprüfung…';
$ec_lang['lpn_ff_menu_tip']='Jeden ausgewählten Entnahmeknoten auf seine Löschwassermenge testen und die Auswirkung auf das übrige System untersuchen';
$ec_lang['lpn_ff_title']='Löschwasserprüfung';
$ec_lang['lpn_ff_intro']='Jeder Entnahmeknoten wird der Reihe nach mit einer Löschwassermenge zusätzlich zu seiner bestehenden Entnahme belastet. Der Lauf verwendet eine Kopie des Netzes zum angezeigten Zeitschritt, sodass am Projekt nichts geändert wird.\n\nHat das Projekt eine Simulation mit erweitertem Zeitraum, wählt Geprüfter Berichtsschritt die Bedingung: den Zeitschritt auf dem Bildschirm, einen gewählten Berichtsschritt, den Berichtsschritt mit dem niedrigsten Druck unter den geprüften Entnahmeknoten oder jeden Berichtsschritt. Die letzte Option führt die Prüfung bei jedem Berichtsschritt mit den Tankständen, Entnahmemustern und Verbindungszuständen dieses Schritts aus und zeigt jeden Entnahmeknoten bei seinem eigenen ungünstigsten Schritt, dem Schritt mit dem niedrigsten verfügbaren Durchfluss, in der Spalte Schritt mit niedrigstem Durchfluss.\n\nDie Löschwassermenge wird normalerweise bei maximaler Tagesentnahme geprüft; stellen Sie das Netz daher zuerst auf diesen Zustand ein.\n\nFür jeden geprüften Entnahmeknoten sind etwa 16 Berechnungen des gesamten Netzes erforderlich, ein großes System braucht daher Minuten: Wählen Sie die Entnahmeknoten vor dem Lauf aus, und brechen Sie jederzeit ab, um die Teilergebnisse zu behalten.';
$ec_lang['lpn_ff_scope']='Zu testende Entnahmeknoten';
$ec_lang['lpn_ff_all']='Alle Entnahmeknoten';
$ec_lang['lpn_ff_selected']='Ausgewählte Entnahmeknoten';
$ec_lang['lpn_ff_no_junctions']='Dieses Projekt hat noch keine Entnahmeknoten, daher gibt es nichts zu testen.';
$ec_lang['lpn_ff_no_selection']='Kein Entnahmeknoten ist ausgewählt. Wählen Sie Entnahmeknoten aus oder wählen Sie die Option Alle.';
$ec_lang['lpn_ff_skipped']='{n} ausgewählte Elemente sind keine Entnahmeknoten, daher wurden sie nicht geprüft.';
$ec_lang['lpn_ff_required']='Löschwasserbedarf';
$ec_lang['lpn_ff_required_tip']='Der an einem Hydranten von der geltenden Feuerschutzvorschrift oder Feuerwehrbehörde geforderte Durchfluss. Jeder Entnahmeknoten wird gegen diesen Wert getestet, sofern für ihn kein Löschwasserbedarf eingegeben ist.';
$ec_lang['lpn_ff_required_own']='Entnahmeknoten mit einem individuellen Löschwasserbedarf werden stattdessen gegen diesen Wert getestet. Anzahl: {n}.';
$ec_lang['lpn_ff_required_node_tip']='Der an diesem Entnahmeknoten erforderliche Löschwasserbedarf für die von ihm versorgte Landnutzung, gemäß der geltenden Feuerschutzvorschrift oder Feuerwehrbehörde. Leer lassen, um den Entnahmeknoten gegen den Wert im Feld Löschwasserprüfung zu testen.';
$ec_lang['lpn_ff_residual']='Zu haltender Restdruck';
$ec_lang['lpn_ff_residual_tip']='Der Druck, den der Entnahmeknoten noch halten muss, während er die Löschwassermenge liefert. AWWA M31 und NFPA 291 verwenden 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Systemprüfung (Auswirkung auf das Netz)';
$ec_lang['lpn_ff_design_tip']='Eine eigene Frage, unabhängig davon, ob der Entnahmeknoten den Durchfluss liefern kann: Fällt bei dieser Entnahme dort irgendein anderer Entnahmeknoten unter seinen Mindestdruck, oder überschreitet ein Rohr seinen Geschwindigkeitsgrenzwert? Diese Prüfung erfordert keine zusätzliche Berechnung.';
$ec_lang['lpn_ff_design_off']='Keine';
$ec_lang['lpn_ff_design_all']='Alle';
$ec_lang['lpn_ff_design_selected']='Ausgewählte';
$ec_lang['lpn_ff_design_no_selection']='Der Umfang der Systemprüfung ist auf Ausgewählte eingestellt, aber es sind keine Anlagen ausgewählt. Wählen Sie Anlagen auf der Karte aus oder wählen Sie Alle.';
$ec_lang['lpn_ff_minpressure']='Niedrigster zulässiger Systemdruck';
$ec_lang['lpn_ff_minpressure_tip']='Ein Entnahmeknoten, der unter diesen Wert fällt, während ein anderer seine Löschwassermenge liefert, wird als Systemproblem gemeldet.';
$ec_lang['lpn_ff_maxvelocity']='Höchste zulässige Geschwindigkeit';
$ec_lang['lpn_ff_maxvelocity_tip']='Ein Rohr, das oberhalb dieses Werts läuft, während eine Löschwassermenge entnommen wird, wird als Systemproblem gemeldet.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='Der Druck wird am Entnahmeknoten selbst modelliert, der üblichen Methode. Der Hydrant, seine Anschlussleitung und seine Düse werden nicht modelliert, und der Druck an der Düse ist geringer als am Knoten.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Der eingebaute Löser wird verwendet.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='EPANET-Löser wird verwendet.';
// Edited by TGH 2026-09-07
// The one-condition sentence. Shown only where this project has a run clock, because that is the
// only place a reader could reasonably expect a fire flow to follow it.
//
// IT ENDS AT "maximum day demand". The old tail, "and read as a single steady condition", said the
// first sentence over again in other words -- Tom: "I don't know what this means. Are we just
// repeating what we said above?" It was. What the practice half carries that the first sentence
// does not is the DEMAND the fire flow is added to, and that survives.
// THE RUN HAS A DIALOG OF ITS OWN (Tom, 2026-08-30: "The run progress bar is so important that all
// applications put it in a new dialog with nothing but the progress, a stop button, and maybe some
// other progress stats."). It says how far along it is and never how long is left: per-solve cost
// RISES through a run, so a time left over would be optimistic and get worse as the run went on.
$ec_lang['lpn_ff_run_title']='Lauf der Löschwasserprüfung';
$ec_lang['lpn_ff_calculate']='Starten';
$ec_lang['lpn_ff_stop']='Anhalten';
$ec_lang['lpn_ff_working']='In Arbeit: {done} von {total} Entnahmeknoten.';
$ec_lang['lpn_ff_stopped']='Angehalten nach {done} von {total} Entnahmeknoten. Die Ergebnisse unten sind die bereits abgeschlossenen.';
$ec_lang['lpn_ff_cost']='Dieser Lauf hat das gesamte Netz {solves} Mal berechnet.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Die Zeichnung hat sich geändert, daher wurden die Ergebnisse der Löschwasserprüfung gelöscht. Führen Sie sie erneut aus.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Ringe löschen';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} Entnahmeknoten haben alle Prüfungen bestanden. {fire} Entnahmeknoten haben die Löschwasserprüfung nicht bestanden. {design} Entnahmeknoten haben das übrige System beeinträchtigt.';
$ec_lang['lpn_ff_summary_error']='Entnahmeknoten, die nicht berechnet werden konnten ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Jeder getestete Entnahmeknoten';
$ec_lang['lpn_ff_col_junction']='Entnahmeknoten';
$ec_lang['lpn_ff_col_static']='Statischer Druck';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='Der Druck an diesem Knoten, bevor überhaupt Löschwasser entnommen wird, während der normale Verbrauch des Systems weiterläuft. Zur Messung wird nichts abgesperrt, daher ist dies kein Druck bei null Durchfluss für das System; es ist derselbe Druck, den die Karte an diesem Knoten zeigt. AWWA M31 und NFPA 291 nennen diesen Messwert beide den Ruhedruck, und dort beginnt eine Löschwasserprüfung.';
$ec_lang['lpn_ff_col_available']='Verfügbare Menge';
$ec_lang['lpn_ff_col_required']='Erforderliche Menge';
$ec_lang['lpn_ff_col_residual']='Gehaltener Restdruck';
$ec_lang['lpn_ff_col_atrequired']='Druck bei Bedarf';
$ec_lang['lpn_ff_col_affected']='Stärkste Auswirkung';
$ec_lang['lpn_ff_col_limit']='Grenzwert';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Nicht geprüft';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Statisch fehlgeschlagen, daher nicht geprüft';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Fehlerarten';
$ec_lang['lpn_ff_mode_fire']='Löschwasser';
$ec_lang['lpn_ff_mode_design']='System';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Keine';
$ec_lang['lpn_ff_col_solves']='Läufe';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Druck und Geschwindigkeit';
$ec_lang['lpn_ff_atleast']='mehr als {flow}';
$ec_lang['lpn_ff_more']='und {n} weitere betroffen';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='{n} weitere Entnahmeknoten werden nicht angezeigt.';
$ec_lang['lpn_ff_rows_more_links']='Nicht angezeigte Verbindungen: {n}.';
$ec_lang['lpn_ff_design_none']='Während die Löschwassermenge jedes geprüften Entnahmeknotens der Reihe nach entnommen wurde, hat im Umfang der Systemprüfung nichts seine Grenzwerte verletzt.';
$ec_lang['lpn_ff_design_off_note']='Die Auswirkung auf das übrige Netz wurde in diesem Lauf nicht geprüft.';
// **WHY IT IS SAID AND NEVER APPLIED, in Tom's words (2026-09-02), and the reason is the MODEL, not
// the arithmetic:** *"These models are not always fine-grained. They don't represent every pipe,
// junction, or fire hydrant. Many things may be ganged at a node including categories and fire
// hydrants. That is why we don't enforce the credit limit."* A node is not a hydrant. It may stand
// for one, or for a block of them, and nothing in the file says which -- so a per-hydrant cap
// cannot be applied to a per-node number without knowing a thing the model does not carry.
//
// **"Credit" is ISO's own word and is a RATING term, not a hydraulic one** -- what a hydrant is
// allowed to count for when a fire-suppression rating is computed, which is why it can sit beside a
// hydraulic answer without contradicting it.
//
// ISO credits a single hydrant with at most 1,500 gpm whatever the hydraulics say. Said beside the
// numbers and never applied to them: a number quietly cut down to a credit limit is a lie with a
// tidy face.
$ec_lang['lpn_ff_iso']='Das Insurance Services Office (ISO) rechnet einem einzelnen Hydranten höchstens {flow} an. Diese Grenze wird hier nicht angewendet, da ein Entnahmeknoten mehr als einen Hydranten darstellen kann.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Bereits unter dem Restdruck, bevor überhaupt Löschwasser entnommen wird';
$ec_lang['lpn_ff_err_converge']='Das Netz ist nicht konvergiert.';
$ec_lang['lpn_ff_err_solve']='Der Löser hat einen Fehler gemeldet und keine Antwort geliefert.';
$ec_lang['lpn_ff_err_not_junction']='Kein Entnahmeknoten';
$ec_lang['lpn_ff_err_unknown']='Kein Ergebnis. Fehlercode: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Kritikalitätsanalyse…';
$ec_lang['lpn_crit_menu_tip']='Jedes Rohr, jede Pumpe und jedes Ventil nacheinander aus dem Netz entfernen und die Auswirkung auf das System melden.';
$ec_lang['lpn_crit_title']='Kritikalitätsanalyse';
$ec_lang['lpn_crit_intro']='Jedes Element wird nacheinander aus dem Netz genommen, und das Netz wird im aktuell angezeigten Zeitschritt im aktiven Szenario berechnet. Am Projekt wird nichts geändert; der gesamte Lauf erfolgt an einer Kopie.\n\nHat das Projekt eine Simulation mit erweitertem Zeitraum, kann Geprüfter Berichtsschritt auf Der gesamte Lauf gesetzt werden. Jeder Ausfall wird dann über den vollen Lauf simuliert, und die Tabelle nennt den niedrigsten Druck und den Berichtsschritt, in dem er auftritt, die Stunden, die ein Entnahmeknoten unter dem niedrigsten zulässigen Druck verbringt, den Berichtsschritt, in dem ein Tank zuerst leer wird, und die größte nicht gedeckte Entnahme über den Lauf. Niedrigste Drücke werden nur vor dem Leerwerden eines Tanks gelesen.';
$ec_lang['lpn_crit_scope']='Zu unterbrechende Verbindungen';
$ec_lang['lpn_crit_scope_tip']='Alle Rohre, Pumpen und Ventile oder nur die auf der Karte ausgewählten. Wählen Sie die Menge, bevor Sie starten.';
$ec_lang['lpn_crit_scope_all']='Alle Verbindungen';
$ec_lang['lpn_crit_scope_selected']='Ausgewählte Verbindungen';
$ec_lang['lpn_crit_minpressure']='Niedrigster zulässiger Druck';
$ec_lang['lpn_crit_minpressure_tip']='Das ist dieselbe Zahl wie das Feld Niedrigster zulässiger Systemdruck der Löschwasserprüfung. Wenn Sie sie hier ändern, ändert sie sich dort.';
$ec_lang['lpn_crit_col_asset']='Element';
$ec_lang['lpn_crit_col_unserved']='Nicht gedeckte Entnahme';
$ec_lang['lpn_crit_col_cutoff']='Abgetrennte Entnahmeknoten';
$ec_lang['lpn_crit_col_below']='Entnahmeknoten unter Minimum';
$ec_lang['lpn_crit_summary']='Elemente, die Entnahme ungedeckt lassen, einen Entnahmeknoten ohne Versorgung zurücklassen oder einen Entnahmeknoten unter {pressure} fallen lassen ({n} von {total}).';
$ec_lang['lpn_crit_baseline_below']='Entnahmeknoten, die ohne Ausfall bereits darunter liegen: {n}. Sie werden nicht mitgezählt.';
$ec_lang['lpn_crit_working']='In Arbeit: {done} von {total} Elementen.';
$ec_lang['lpn_crit_stopped']='Angehalten nach {done} von {total} Elementen. Die Ergebnisse unten sind die bereits abgeschlossenen.';
$ec_lang['lpn_crit_no_selection']='Es sind keine Verbindungen ausgewählt. Wählen Sie Verbindungen aus oder wählen Sie Alle Verbindungen.';
$ec_lang['lpn_crit_no_links']='Dieses Projekt hat noch keine Verbindungen, daher gibt es nichts zu unterbrechen.';
$ec_lang['lpn_crit_busy']='Eine andere Analyse läuft. Halten Sie sie an oder warten Sie, bis sie fertig ist.';
$ec_lang['lpn_crit_skipped']='{n} ausgewählte Elemente sind keine Verbindungen, daher wurden sie nicht unterbrochen.';
$ec_lang['lpn_crit_stale']='Die Zeichnung hat sich geändert, daher wurden die Ergebnisse der Kritikalitätsanalyse gelöscht. Führen Sie sie erneut aus.';
$ec_lang['lpn_crit_skipdead']='Sackgassen überspringen';
$ec_lang['lpn_crit_skipdead_tip']='Eine Sackgassenverbindung ist eine, deren Entfernung Entnahmeknoten abtrennt, die nur über sie erreichbar sind, ohne Reservoir oder Tank dahinter. Ihr Verlust ist alles dahinter, daher wird sie nicht berechnet. Die Zusammenfassung nennt, wie viele übersprungen wurden.';
$ec_lang['lpn_crit_skipped_dead']='Übersprungene Sackgassenverbindungen: {n}. Jede trennt alles dahinter ab.';

// ---- Water > Analyze > Demand scaling (ROADMAP Task 754) ----------------------------------------
//
// Tom, 2026-09-30 and 2026-10-01: the demands multiplied on a copy, like Fire flow, and "What demand
// scale can the system handle with this pressure limit?" The run dialog's Stop, the engine sentence,
// the cost line, the Junction heading and the solver's reasons are fire flow's own keys.
//
// {m} and {max} are demand scales printed as numbers (1.37); {step} is the search's tolerance
// (0.01); {n} is a whole number, always after a colon so no plural has to agree with it; {time} and
// {now} are elapsed times (6:00); {pressure} is a pressure with its unit; {id} becomes a link to the
// junction on the map; {reason} is a whole sentence saying why the solver gave no answer.
$ec_lang['lpn_ds_menu']='Entnahmeskalierung…';
$ec_lang['lpn_ds_menu_tip']='Die Entnahmen an einer Kopie des Netzes multiplizieren und Drücke und Geschwindigkeiten ansehen, oder den größten Skalierungsfaktor bestimmen, den das System bewältigen kann.';
$ec_lang['lpn_ds_title']='Entnahmeskalierung';
$ec_lang['lpn_ds_intro']='Drücken Sie die Schaltfläche Ausführen, um die Entnahmen an den gewählten Entnahmeknoten mit dem Entnahmefaktor zu multiplizieren und Drücke und Geschwindigkeiten zu sehen.\n\nDrücken Sie die Schaltfläche Suchen, um den größten Entnahmefaktor, auf {step} genau, zu finden, bei dem alle diese Entnahmeknoten mindestens den niedrigsten zulässigen Druck halten; die Suche läuft von 0 bis {max}.\n\nBeide arbeiten an einer Kopie des Netzes, die zum auf dem Bildschirm angezeigten Zeitschritt im aktiven Szenario berechnet wird, sodass am Projekt nichts geändert wird. Standardmäßig wird nur der Zeitschritt auf dem Bildschirm skaliert, und Füllstände und Zustände werden aus ihm übernommen. Hat das Projekt eine Simulation mit erweitertem Zeitraum, setzen Sie Geprüfter Berichtsschritt auf Der gesamte Lauf, um die Entnahmen über den gesamten Lauf zu skalieren: Jeder Berichtsschritt wird beurteilt, ein Tank, der leer wird, lässt den Faktor durchfallen, und die Antwort nennt den maßgebenden Berichtsschritt.';
$ec_lang['lpn_ds_scope']='Zu skalierende Entnahmeknoten';
$ec_lang['lpn_ds_head_scale']='Entnahmen skalieren';
$ec_lang['lpn_ds_multiplier']='Skalierungsfaktor';
$ec_lang['lpn_ds_multiplier_tip']='Der Faktor, mit dem jede Entnahme multipliziert wird; 1,5 ist eine Erhöhung um 50 %. Er gilt zusätzlich zum Entnahmefaktor des aktiven Szenarios, der bereits in den Entnahmen enthalten ist, und wird nie im Projekt gespeichert.';
$ec_lang['lpn_ds_head_search']='Welchen Skalierungsfaktor kann das System bewältigen?';
$ec_lang['lpn_ds_head_search_selected']='Welchen Skalierungsfaktor können diese Entnahmeknoten bewältigen?';
$ec_lang['lpn_ds_outside_below']='Bei einem Skalierungsfaktor von {m} liegen nicht ausgewählte Entnahmeknoten unter {pressure}: {n} ({ids}). Sie begrenzen diese Antwort nicht.';
$ec_lang['lpn_ds_holds_max']='✓ Jeder Entnahmeknoten hält {pressure} bis zu einem Skalierungsfaktor von {max}, dem oberen Ende der Suche.';
$ec_lang['lpn_ds_below_zero']='⚠ Mindestens ein Entnahmeknoten liegt unter {pressure}, selbst wenn die skalierten Entnahmen null sind.';
$ec_lang['lpn_ds_found']='✓ Jeder geprüfte Entnahmeknoten hält mindestens {pressure} bis zu einem Skalierungsfaktor von {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Die Entnahmen wie eingegeben (ein Skalierungsfaktor von 1) lassen mindestens einen Entnahmeknoten unter {pressure}. Der größte Skalierungsfaktor, bei dem jeder Entnahmeknoten {pressure} oder mehr hält, ist {m}.';
$ec_lang['lpn_ds_search_stopped']='Die Suche wurde beendet, bevor sie ein Ergebnis fand.';
$ec_lang['lpn_ds_lowest_at']='Bei einem Skalierungsfaktor von {m} beträgt der niedrigste Druck {pressure}, am Entnahmeknoten {id}.';
$ec_lang['lpn_ds_nosolve_at']='Bei einem Skalierungsfaktor von {m} lieferte das Netz kein Ergebnis. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ Bei einem Skalierungsfaktor von {m} hält jeder Entnahmeknoten {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ Bei einem Skalierungsfaktor von {m} liegen Entnahmeknoten unter {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Skalierte und geprüfte Entnahmeknoten: {n}.';
$ec_lang['lpn_ds_head_lowest']='Niedrigste Drücke';
$ec_lang['lpn_ds_head_velocity']='Höchste Geschwindigkeiten';
$ec_lang['lpn_ds_col_link']='Verbindung';
$ec_lang['lpn_ds_col_scaled']='Skaliert';
$ec_lang['lpn_ds_col_scaled_tip']='Mit den mit dem Skalierungsfaktor multiplizierten Entnahmen.';
$ec_lang['lpn_ds_col_unscaled']='Unskaliert';
$ec_lang['lpn_ds_col_unscaled_tip']='Mit den Entnahmen, wie sie im aktiven Szenario zu diesem Zeitschritt vorliegen, derselbe Wert, den die Karte zeigt.';
$ec_lang['lpn_ds_no_junctions']='Dieses Projekt hat noch keine Entnahmeknoten, daher gibt es keine Entnahmen zu skalieren.';
$ec_lang['lpn_ds_skipped']='Ausgewählte Elemente, die keine Entnahmeknoten sind, unverändert belassen: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Geben Sie einen Skalierungsfaktor von null oder mehr ein, etwa 1,5.';
$ec_lang['lpn_ds_stale']='Die Zeichnung wurde geändert, daher wurden die Ergebnisse der Entnahmeskalierung gelöscht. Führen Sie sie erneut aus.';
$ec_lang['lpn_analyze_at_time']='Zeitschritt: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Dies wurde zu {time} berechnet, und die Uhr steht jetzt bei {now}. Führen Sie es erneut für den auf dem Bildschirm angezeigten Zeitschritt aus.';

// ---- Settings > New assets > Import surveyed points: CSV and GPX (ROADMAP Task 592) -----------
//
// A field survey produces a flat list of a name, a latitude and a longitude -- never an EPANET
// `.inp` -- and EPANET has no path for one either. js/lpn-survey.js reads the file; these are the
// sentences it and js/looped-network.js say about what came across.
//
// **EVERY ONE OF THESE EXISTS BECAUSE A ROW THAT CANNOT BE HONOURED IS REPORTED, never dropped and
// never guessed at.** That is the rule the `.inp` importer already answered this question with, and
// a note per case is what makes it true rather than claimed: the reader is told which row, what its
// own number said, and what was done instead.
//
// The two refusals that matter most are about GUESSING. A latitude outside its range is very
// probably a longitude in the wrong column, and this page says so and changes nothing, because it
// cannot tell a mistake from a place; a file of eastings and northings is refused by name, because
// a plane coordinate read as a degree is silent and puts a network in the Gulf of Guinea.
$ec_lang['lpn_file_import_survey']='Vermessene Punkte…';
$ec_lang['lpn_file_import_survey_tip']='Eine Liste vermessener Punkte aus einer Textdatei lesen und an jedem Punkt einen Entnahmeknoten anlegen, wobei für alles, was die Datei nicht angibt, die Einstellungen für neue Elemente verwendet werden. Es werden keine Rohre gezeichnet, es sei denn, Sie haken Beschreibung als Feldcodes lesen an, und jede übersprungene Zeile wird gemeldet. Die Koordinaten werden in dem Koordinatensystem gelesen, das dieses Projekt bereits verwendet, georeferenziert oder nicht.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='GeoJSON-Datei…';
$ec_lang['lpn_file_import_shapes_tip']='Die Punkte, Linien und Polygone einer GeoJSON-Datei als Figuren in dieses Projekt einlesen. Netzelemente in der Datei werden nicht importiert; importieren Sie das Netz mit Datei, Importieren, Netz, EPANET-Datei oder Datei, Importieren, Netz, GeoJSON-Datei. Das Projekt muss georeferenziert sein oder ein Koordinatensystem angeben.';
$ec_lang['lpn_file_import_gjnet']='GeoJSON-Datei…';
$ec_lang['lpn_file_import_gjnet_tip']='Eine GeoJSON-Datei als neues Projekt öffnen. Punkte werden als Entnahmeknoten, Reservoire oder Tanks importiert und Linien als Rohre. Eine von dieser Seite exportierte Datei wird so gelesen, wie sie geschrieben wurde; bei jeder anderen Datei ordnet ein Schritt ihre Felder Eigenschaften und Einheiten zu.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} gibt das Koordinatensystem {crs} an. GeoJSON-Positionen sind geografische Breite und Länge nach WGS 84 (RFC 7946), und diese Seite rechnet eine GeoJSON-Datei aus einem anderen System nicht um. Exportieren Sie die Ebene aus dem GIS in EPSG:4326 (WGS 84) und importieren Sie dann diese Datei.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} enthält keine Punkte oder Linien.';
$ec_lang['lpn_gjnet_target_node_type']='Knotentyp';
$ec_lang['lpn_gjnet_target_custom']='Benutzerdefinierte Eigenschaft';
$ec_lang['lpn_gjnet_target_skip']='Nicht importieren';
$ec_lang['lpn_gjnet_points_heading']='Punktfelder (Entnahmeknoten, Reservoire und Tanks)';
$ec_lang['lpn_gjnet_lines_heading']='Linienfelder (Rohre)';
$ec_lang['lpn_gjnet_no_fields']='Diese Objekte haben keine Attributfelder.';
$ec_lang['lpn_gjnet_col_field']='Feld';
$ec_lang['lpn_gjnet_col_example']='Beispiel';
$ec_lang['lpn_gjnet_col_fills']='Füllt';
$ec_lang['lpn_gjnet_col_unit']='Einheit';
$ec_lang['lpn_gjnet_beta']='Beta: Rückmeldung erwünscht';
$ec_lang['lpn_gjnet_beta_tip']='Dieser Import wurde mit wenigen Dateien aus GIS-Programmen erprobt. Um ein Problem zu melden oder eine Änderung vorzuschlagen, klicken Sie auf der Seite auf {button} und beschreiben Sie die Datei.';
$ec_lang['lpn_gjnet_intro']='{points} Punkte und {lines} Linien wurden gefunden. Punkte werden als Entnahmeknoten, Reservoire oder Tanks importiert und Linien als Rohre. Wählen Sie die Eigenschaft, die jedes Feld füllt, und die Einheit jeder Zahl.';
$ec_lang['lpn_gjnet_other']='{n} Objekte sind weder Punkte noch Linien und werden nicht importiert; der Bericht listet sie auf.';
$ec_lang['lpn_gjnet_tolerance']='Verbindungstoleranz (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Ein Linienende innerhalb dieses Abstands von einem Punkt oder einem anderen Linienende wird mit diesem verbunden. Ein Linienende, das von jedem Punkt weiter entfernt ist, erhält einen neuen Entnahmeknoten.';
$ec_lang['lpn_gjnet_working']='{file} wird importiert…';
$ec_lang['lpn_gjnet_title']='GeoJSON-Netz importieren: {file}';
$ec_lang['lpn_gjnet_report_lead']='Jede beim Import vorgenommene Änderung und jedes nicht importierte Objekt ist unten mit dem Grund aufgelistet:';
$ec_lang['lpn_gjnet_and_more']='und {n} weitere';
$ec_lang['lpn_gjnet_note_crs']='Die Datei gibt das Koordinatensystem {crs} an, das ist geografische Breite und Länge nach WGS 84, das System, das RFC 7946 verlangt. Die Positionen wurden wie angegeben gelesen.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Die Datei gibt NAD83 (EPSG:4269) an. Ihre Positionen wurden als WGS 84 gelesen, was sie etwa 1 bis 2 m von dort platziert, wo NAD83 sie platziert.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Nicht importiert: Das Objekt ist kein Punkt und keine Linie.';
$ec_lang['lpn_gjnet_note_skip_kind']='Nicht importiert: Das Objekt gibt weder node_type noch link_type an.';
$ec_lang['lpn_gjnet_note_skip_position']='Nicht importiert: Eine Position ist keine gültige geografische Breite und Länge.';
$ec_lang['lpn_gjnet_note_skip_id']='Nicht importiert: Der Name ist keine gültige ID, oder ein anderes Element derselben Art hat sie.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Nicht importiert: Der genannte Start- oder Endknoten ist nicht in der Datei.';
$ec_lang['lpn_gjnet_note_skip_loop']='Nicht importiert: Beide Enden der Linie verbinden denselben Knoten.';
$ec_lang['lpn_gjnet_note_id_new']='Diese Objekte geben keine gültige ID an und erhielten die in Klammern gezeigte ID.';
$ec_lang['lpn_gjnet_note_id_dup']='Diese IDs werden von mehr als einem Objekt derselben Art angegeben. Jedes spätere Objekt erhielt die in Klammern gezeigte ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Für die Punkt-ID wurde kein Feld gewählt, daher erhielt jeder aus einem Punkt importierte Knoten eine ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Für die Linien-ID wurde kein Feld gewählt, daher erhielt jedes Rohr eine ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Nicht importiert: Eine Linie braucht mindestens zwei Positionen.';
$ec_lang['lpn_gjnet_note_elev_taken']='Diese Knoten geben keine Höhe an. Jeder erhielt die Höhe des in Klammern gezeigten Knotens: bei einem am Linienende hinzugefügten Entnahmeknoten der Knoten am anderen Ende seines Rohrs, sonst der nächste Knoten, der eine angibt.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Diese Entnahmeknoten wurden an Linienenden hinzugefügt und haben die Standardhöhe {value}, weil kein Knoten in der Datei eine Höhe angibt.';
$ec_lang['lpn_gjnet_note_demand_kept']='Ein Reservoir oder Tank hat keine Entnahme, daher wurde die an diesen Knoten angegebene Entnahme als benutzerdefinierte Eigenschaft {key} beibehalten.';
$ec_lang['lpn_gjnet_note_parts']='Diese mehrteiligen Linien haben Teile, die nicht verbunden sind, und wurden als je ein Rohr für jeden Teil importiert.';
$ec_lang['lpn_gjnet_note_parts_points']='Diese Mehrpunktobjekte wurden als je ein Knoten für jeden Punkt importiert.';
$ec_lang['lpn_gjnet_note_junction_added']='Diese Entnahmeknoten wurden hinzugefügt, wo ein Linienende nicht innerhalb von {tol} eines Punkts liegt. Jeder hat die Standard-Basisentnahme.';
$ec_lang['lpn_gjnet_note_end_moved']='Diese Rohre haben ein Ende innerhalb von {tol} eines Punkts oder eines anderen Linienendes, aber nicht darauf. Das Ende wurde damit verbunden; der größte Abstand beträgt {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Diese Linienenden liegen auf dem in Klammern gezeigten Rohr, aber nicht an seinem Ende, und sind nicht mit ihm verbunden.';
$ec_lang['lpn_gjnet_note_z']='Diese Punkte geben eine dritte Koordinate an, die nicht importiert wurde.';
$ec_lang['lpn_gjnet_note_default_elev']='Diese Knoten geben keine Höhe an und haben die Standardhöhe {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Für die Höhe wurde kein Feld gewählt, daher hat jeder Knoten die Standardhöhe {value}, und automatische Längen enthalten keinen Höhenunterschied.';
$ec_lang['lpn_gjnet_note_default_demand']='Diese Entnahmeknoten geben keine Basisentnahme an und haben die Standard-Basisentnahme {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Für die Basisentnahme wurde kein Feld gewählt, daher hat jeder Entnahmeknoten die Standard-Basisentnahme {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Diese Rohre geben keinen Durchmesser an und haben den Standarddurchmesser {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Für den Durchmesser wurde kein Feld gewählt, daher hat jedes Rohr den Standarddurchmesser {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Diese Rohre geben keine Rauheit an und haben die Standardrauheit {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Für die Rauheit wurde kein Feld gewählt, daher hat jedes Rohr die Standardrauheit {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Diese Rohre geben keinen Einzelverlustbeiwert an, daher hat jedes 0, wie in einer EPANET-Datei, die keinen angibt.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Für den Einzelverlustbeiwert wurde kein Feld gewählt, daher hat jedes Rohr 0, wie in einer EPANET-Datei, die keinen angibt.';
$ec_lang['lpn_gjnet_note_default_tank']='Diese Tanks haben die Standardwassertiefen und den Standard-Tankdurchmesser.';
$ec_lang['lpn_gjnet_note_length_auto']='Diese Rohre geben keine Länge an. Jede Länge wird aus der Linie berechnet (Automatisch).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Für die Länge wurde kein Feld gewählt, daher wird jede Rohrlänge aus der Linie berechnet (Automatisch).';
$ec_lang['lpn_gjnet_note_value_unread']='Diese Werte sind keine Zahlen oder werden nicht erkannt und wurden nicht verwendet.';
$ec_lang['lpn_gjnet_note_field_skipped']='Diese Felder wurden wie gewählt nicht importiert.';
$ec_lang['lpn_gjnet_note_field_custom']='Diese Felder wurden als benutzerdefinierte Eigenschaften importiert.';
$ec_lang['lpn_gjnet_note_results']='Die Ergebnisse in der Datei wurden nicht importiert. Berechnen berechnet sie erneut.';
$ec_lang['lpn_gjnet_note_demand_rows']='Diese Entnahmeknoten hatten mehr als eine Entnahmezeile. Eine GeoJSON-Datei enthält nur die erste, die importiert wurde.';
$ec_lang['lpn_gjnet_note_pipe_type']='Diese Rohre geben den in Klammern gezeigten Rohrtyp an, dessen Festlegung eine GeoJSON-Datei nicht enthält. Der Rohrtyp wurde nicht importiert; der in der Datei angegebene Durchmesser und die Rauheit wurden es.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Diese Muster sind bei verschiedenen Objekten mit unterschiedlichen Multiplikatoren angegeben. Das erste wurde verwendet.';
$ec_lang['lpn_gjnet_note_end_off_node']='Die Linie jeder dieser Verbindungen beginnt oder endet nicht an ihrem Knoten. Die Knotenposition wurde verwendet.';
$ec_lang['lpn_gjnet_note_not_held']='Eine GeoJSON-Datei enthält keine Steuerungen, Regeln, Zeiteinstellungen, Textelemente, EPANET-Optionen und nicht die Bibliotheken für Rohrtypen, Formstücke und Wirkungsgradkennlinien, daher wurde nichts davon importiert.';
$ec_lang['lpn_geojson_import_done']='{n} Figuren aus {file} importiert.';
$ec_lang['lpn_geojson_import_done_one']='Eine Figur aus {file} importiert.';
$ec_lang['lpn_geojson_import_renamed']='{n} Objektnamen können nicht als Figuren-ID verwendet werden. Jede Figur erhielt eine andere ID und behält ihren Objektnamen: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Ein Objektname kann nicht als Figuren-ID verwendet werden. Die Figur erhielt eine andere ID und behält ihren Objektnamen: {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} Objekte nicht importiert: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Ein Objekt nicht importiert: {list}.';
$ec_lang['lpn_geojson_import_why_network']='Netzelement';
$ec_lang['lpn_geojson_import_why_geometry']='kein Punkt, keine Linie und kein Polygon';
$ec_lang['lpn_geojson_import_why_position']='Position keine gültige Breite und Länge';
$ec_lang['lpn_geojson_import_holes']='{n} Polygonlöcher nicht importiert. Eine Figur hat nur eine Begrenzung.';
$ec_lang['lpn_geojson_import_holes_one']='Ein Polygonloch nicht importiert. Eine Figur hat nur eine Begrenzung.';
$ec_lang['lpn_geojson_import_parts']='{n} mehrteilige Objekte als je eine Figur pro Teil importiert.';
$ec_lang['lpn_geojson_import_parts_one']='Ein mehrteiliges Objekt als je eine Figur pro Teil importiert.';
$ec_lang['lpn_geojson_import_local']='GeoJSON-Positionen sind Breite und Länge, und dieses Projekt hat keinen Ort auf der Erde, in den sie umgerechnet werden können. Georeferenzieren Sie es zuerst mit Karte, Weltkarte, Anheften, und importieren Sie dann erneut.';
$ec_lang['lpn_geojson_import_unreadable']='{file} ist keine GeoJSON-Datei: {detail}';
$ec_lang['lpn_file_import_dxf']='DXF-Datei…';
$ec_lang['lpn_file_import_dxf_tip']='Die Punkte, Linien und Polylinien einer ASCII-DXF-Datei als Figuren in dieses Projekt einlesen, wobei jeder Layername als Eigenschaft erhalten bleibt. Andere Entitäten werden gezählt und aufgelistet, nicht importiert. Die Koordinaten werden ohne Umrechnung als X und Y dieses Projekts gelesen.';
$ec_lang['lpn_file_import_shp']='Shapefile-Datei…';
$ec_lang['lpn_file_import_shp_tip']='Die Punkte, Linien und Polygone eines ESRI-Shapefiles als Figuren in dieses Projekt einlesen, wobei die Attributspalten als Eigenschaften erhalten bleiben. Wählen Sie entweder die .zip-Datei oder die .shp-Datei zusammen mit .shx, .dbf und .prj aus (Ctrl- oder Umschalttaste gedrückt halten, um mehrere auszuwählen). Koordinaten in einem anderen Koordinatensystem als dem des Projekts werden umgerechnet, und die Meldung gibt dies an.';
$ec_lang['lpn_dxf_import_skipped']='{n} Entitäten nicht importiert: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Eine Entität nicht importiert: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='in Blockdefinitionen';
$ec_lang['lpn_dxf_import_bulge']='{n} Polylinien haben Bogensegmente, die als gerade Segmente zwischen ihren Stützpunkten importiert wurden.';
$ec_lang['lpn_dxf_import_bulge_one']='Eine Polylinie hat Bogensegmente, die als gerade Segmente zwischen ihren Stützpunkten importiert wurden.';
$ec_lang['lpn_dxf_import_units']='Die Zeichnung gibt ihre Einheiten als {theirs} an, und dieses Projekt verwendet {ours}. Die Zahlen wurden nicht geändert.';
$ec_lang['lpn_dxf_import_refuse_geo']='Eine DXF-Zeichnung ist eben, und dieses Projekt liegt in Breite und Länge, daher haben die Koordinaten von {file} darin keinen Platz. Verwenden Sie Konvertieren als…, um das Projekt in ein Koordinatensystem zu kopieren, und importieren Sie dann erneut.';
$ec_lang['lpn_dxf_import_unreadable']='{file} ist keine ASCII-DXF-Datei.';
$ec_lang['lpn_dxf_import_binary']='{file} ist eine binäre DXF-Datei. Speichern Sie sie in Ihrem CAD-Programm als ASCII-DXF, und importieren Sie dann erneut.';
$ec_lang['lpn_shapes_import_frame']='Die Koordinaten wurden ohne Umrechnung als {frame} gelesen.';
$ec_lang['lpn_shapes_frame_xy']='X und Y dieses Projekts';
$ec_lang['lpn_shapes_frame_latlon']='Breite und Länge';
$ec_lang['lpn_shp_import_skipped']='{n} Datensätze nicht importiert, weil ihr Geometrietyp nicht gelesen wird: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Ein Datensatz nicht importiert, weil sein Geometrietyp nicht gelesen wird: {list}.';
$ec_lang['lpn_shp_import_attrs']='Attributspalten als Eigenschaften jeder Figur erhalten: {list}.';
$ec_lang['lpn_shp_import_noprj']='Es gibt keine .prj-Datei, daher wurden die Koordinaten ohne Umrechnung als {frame} gelesen.';
$ec_lang['lpn_shp_import_prj_same']='Die .prj-Datei gibt {crs} an, das Koordinatensystem dieses Projekts, daher wurden die Koordinaten nicht geändert.';
$ec_lang['lpn_shp_import_converted']='Die Koordinaten sind Breite und Länge. Sie wurden mit der von der Karte verwendeten Transformation in {crs} umgerechnet.';
$ec_lang['lpn_shp_import_prj_other']='Die .prj-Datei gibt {theirs} an. Dieses Projekt gibt kein Koordinatensystem an, daher wurden die Koordinaten ohne Umrechnung als {frame} gelesen.';
$ec_lang['lpn_shp_import_refuse_local']='{file} liegt in Breite und Länge, und dieses Projekt hat keinen Ort auf der Erde, in den sie umgerechnet werden können. Georeferenzieren Sie es zuerst mit Karte, Weltkarte, Anheften, und importieren Sie dann erneut.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} gibt {theirs} an, und dieses Projekt liegt in {ours}. Es wurde nichts importiert und nichts umgerechnet.';
$ec_lang['lpn_shp_import_refuse_range']='{file} hat keine .prj-Datei, und ihre Koordinaten sind keine Breiten und Längen, daher können sie in diesem Projekt nicht platziert werden.';
$ec_lang['lpn_shp_import_noshp']='{file} enthält keine .shp-Datei. Wählen Sie entweder die .zip-Datei eines Shapefiles oder die .shp-Datei zusammen mit .shx, .dbf und .prj aus (Ctrl- oder Umschalttaste gedrückt halten, um mehrere auszuwählen).';
$ec_lang['lpn_shp_import_manyshp']='{file} enthält mehr als ein Shapefile. Importieren Sie sie einzeln.';
$ec_lang['lpn_shp_import_unreadable']='{file} ist kein Shapefile, das diese Seite lesen kann: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Ein Shapefile besteht aus mehreren Dateien. Wählen Sie die .shp-Datei zusammen mit .shx, .dbf und .prj aus (Ctrl- oder Umschalttaste gedrückt halten, um mehrere auszuwählen), oder wählen Sie die .zip-Datei aus.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} hat keine .prj-Datei, und ihre Zahlen sind keine Breiten und Längen, passen aber zu Web-Mercator-Metern (EPSG:3857), dem System, das QGIS und Webkarten verwenden. Als EPSG:3857 importieren und in dieses Projekt umrechnen?';
$ec_lang['lpn_shp_import_webmerc_ok']='Als EPSG:3857 importieren';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} gibt {theirs} an, und in diesem System gelesen liegen ihre Koordinaten {km} km von diesem Projekt entfernt. Als Web-Mercator-Meter (EPSG:3857) gelesen, dem System, das QGIS und Webkarten verwenden, liegen sie dort, wo dieses Projekt liegt. Als EPSG:3857 importieren und in dieses Projekt umrechnen?';
$ec_lang['lpn_shp_import_reprojected']='Die Koordinaten wurden von {theirs} in {ours} umgerechnet.';
$ec_lang['lpn_shp_import_unplaced']='{n} Datensätze haben Koordinaten, die dieses Projekt nicht platzieren kann, etwa eine Breite jenseits der Grenze der Karte. Datensatznummern: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Ein Datensatz hat Koordinaten, die dieses Projekt nicht platzieren kann, etwa eine Breite jenseits der Grenze der Karte. Datensatznummer: {list}.';
$ec_lang['lpn_shapes_import_none']='Aus {file} wurde nichts importiert.';
$ec_lang['lpn_shp_import_convert_hint']='Verwenden Sie Konvertieren als…, um das Projekt in {theirs} zu kopieren, und importieren Sie dann erneut.';
$ec_lang['lpn_shp_import_damaged']='{file} ist beschädigt oder abgeschnitten, daher wurde nichts importiert.';
$ec_lang['lpn_shp_import_deleted']='{n} im .dbf als gelöscht markierte Datensätze wurden nicht importiert.';
$ec_lang['lpn_shp_import_deleted_one']='Ein im .dbf als gelöscht markierter Datensatz wurde nicht importiert.';
$ec_lang['lpn_dxf_import_paperspace']='im Papierbereich';
$ec_lang['lpn_shapes_import_more']='und {n} weitere';
$ec_lang['lpn_survey_read_error']='Diese Datei konnte nicht von Ihrer Festplatte gelesen werden.';
$ec_lang['lpn_survey_cancelled']='Es wurde nichts erstellt und nichts geändert.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Diese Datei enthält nichts.';
$ec_lang['lpn_survey_err_unreadable']='Diese Datei konnte nicht als Liste vermessener Punkte gelesen werden.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Mehr als eine Spalte in dieser Datei könnte der {axis} sein ({detail}), und diese Seite wählt nicht zwischen ihnen. Lassen Sie nur eine davon als {axis} benannt, und versuchen Sie es erneut.';
$ec_lang['lpn_survey_err_no_points']='Keine einzige Zeile dieser Datei konnte als vermessener Punkt gelesen werden. Gelesene Zeilen: {detail}';
// THE FILE FORMAT CHOOSER (Tom, 2026-09-17: "We will need to include a file format chooser
// (PNEZD, PENZD, or whatever format is useful for Declan."). PNEZD and PENZD are the same five
// columns and differ only in which coordinate comes first, and the trade has at least eight named
// orderings between them. The QUESTION is asked in plain words and the trade name only identifies
// the answer, because the person holding the file knows what is in each column and may well not
// know which acronym puts the northing first.
//
// A file whose first line names its own columns is read from those names and the chooser is left
// alone. Nothing is ever worked out from the size of the numbers: that is right on the file it was
// tried against and wrong on the next one.
$ec_lang['lpn_survey_format_label']='Dateiformat:';
$ec_lang['lpn_survey_format_internal']='intern festgelegt';
$ec_lang['lpn_survey_create']='Knoten erstellen';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='Die erste Zeile wurde übersprungen: Sie benennt keine Spalten, die diese Seite kennt.';
$ec_lang['lpn_survey_type_label']='Knotentyp:';
$ec_lang['lpn_survey_confirm_junction']='{n} Entnahmeknoten gefunden. Fortfahren?';
$ec_lang['lpn_survey_confirm_reservoir']='{n} Reservoir(e) gefunden. Fortfahren?';
$ec_lang['lpn_survey_confirm_tank']='{n} Tank(s) gefunden. Fortfahren?';
$ec_lang['lpn_survey_report_junction']='{n} Entnahmeknoten importiert, davon {m} mit Höhe.';
$ec_lang['lpn_survey_report_reservoir']='{n} Reservoir(e) importiert, davon {m} mit Höhe.';
$ec_lang['lpn_survey_report_tank']='{n} Tank(s) importiert, davon {m} mit Höhe.';
$ec_lang['lpn_survey_report_clean']='Jeder Punkt der Datei wurde unverändert importiert.';
$ec_lang['lpn_survey_report_notes']='Importfehler und Hinweise:';
$ec_lang['lpn_survey_sev_error']='Fehler';
$ec_lang['lpn_survey_sev_warning']='Warnung';
$ec_lang['lpn_survey_note_line']='Zeile {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Zu wenige Spalten für das oben genannte Dateiformat.';
$ec_lang['lpn_survey_note_coord_missing']='Die Zelle für {axis} ist leer.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} lässt sich nicht als Zahl lesen.';
$ec_lang['lpn_survey_note_coord_range']='{axis} liegt außerhalb des von diesem Projekt zugelassenen Bereichs.';
$ec_lang['lpn_survey_note_bad_elev']='Nicht-numerische Höhe. Ohne Höhe importiert.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Mehr als eine Spalte könnte die Höhe sein, daher wurde keine davon gelesen.';
$ec_lang['lpn_survey_note_blank_rows']='Leerzeilen übersprungen: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Name wird bereits früher in dieser Datei verwendet, neuer Name zugewiesen.';
$ec_lang['lpn_survey_note_id_taken']='Name bereits im Projekt vorhanden, neuer Name zugewiesen.';
$ec_lang['lpn_survey_note_id_invalid']='Name kann hier nicht verwendet werden, neuer Name zugewiesen.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Beschreibung als Feldcodes lesen';
$ec_lang['lpn_survey_codes_tip']='Das erste Wort jeder Beschreibung als Code aus der Tabelle lesen. Punkte mit demselben Linien-Code werden in Dateireihenfolge zu einem Rohr verbunden, und WL1 und WL2 sind getrennte Linien. +0 beginnt eine Linie, -0 beendet eine, und CLO schließt eine. JPN gefolgt von einem Punktnamen verbindet mit diesem Punkt (Carlson), und Civil 3D schreibt es als CPN.';
$ec_lang['lpn_survey_codes_col_code']='Code';
$ec_lang['lpn_survey_codes_col_type']='Elementtyp';
$ec_lang['lpn_survey_codes_add']='Code hinzufügen';
$ec_lang['lpn_survey_codes_remove']='Code entfernen';
$ec_lang['lpn_survey_confirm_coded']='{j} Entnahmeknoten, {r} Reservoire, {t} Tanks und {p} Rohre gefunden. Fortfahren?';
$ec_lang['lpn_survey_report_coded']='{j} Entnahmeknoten, {r} Reservoire, {t} Tanks und {p} Rohre importiert, {m} der Knoten mit Höhe.';
$ec_lang['lpn_survey_note_code_unknown']='Code nicht in der Codetabelle, als der oben gewählte Knotentyp importiert.';
$ec_lang['lpn_survey_note_code_two_nodes']='Mehr als ein Knotencode, der erste wurde verwendet.';
$ec_lang['lpn_survey_note_code_unread']='Nicht jedes Wort ist ein Code, den diese Seite liest; in der Beschreibung beibehalten.';
$ec_lang['lpn_survey_note_vertex_text']='Nicht jedes Wort ist ein Code, den diese Seite liest, und ein Stützpunkt behält keine Beschreibung.';
$ec_lang['lpn_survey_note_join_missing']='JPN oder CPN nennt einen Punkt, der nicht in dieser Datei oder diesem Projekt ist; dafür wurde kein Rohr gezeichnet.';
$ec_lang['lpn_survey_note_join_no_line']='JPN oder CPN an einem Punkt ohne Linien-Code; dafür wurde kein Rohr gezeichnet.';
$ec_lang['lpn_survey_note_pipe_one_node']='Diese Linie kehrt zum selben Knoten zurück, ohne anderen Knoten dazwischen; dafür wurde kein Rohr gezeichnet.';
$ec_lang['lpn_survey_note_line_one_point']='Einziger Punkt seiner Linie; von ihm aus wurde kein Rohr gezeichnet.';
$ec_lang['lpn_survey_note_vertices']='Punkte, die zu Rohrstützpunkten wurden: {detail}. Ein Stützpunkt behält keinen Namen, keine Höhe und keine Beschreibung.';
$ec_lang['lpn_survey_note_no_desc']='Feldcodes sind eingeschaltet, aber diese Datei hat keine Beschreibungsspalte, daher wurden keine Codes gelesen.';
$ec_lang['lpn_survey_note_ring_junction']='Dieser Punkt wurde zu einem Entnahmeknoten, damit der Ring geschlossen werden konnte.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Dieser Punkt liegt am selben Ort wie der Knoten davor, daher hat das Rohr dazwischen keine Länge.';
$ec_lang['lpn_survey_note_node_on_pipe']='Dieser Punkt liegt genau auf einem Rohr, mit dem er nicht verbunden ist. Falls sie verbunden sind, fügen Sie JPN hinzu, um das anzugeben.';
$ec_lang['lpn_settings_demand_model']='Entnahmemodell';
$ec_lang['lpn_settings_demand_model_tip']='Wählen Sie, wie Entnahmeknoten Durchfluss erhalten. Entnahmegesteuert (DDA) liefert jede Entnahme vollständig, unabhängig vom Druck. Druckgesteuert (PDA) liefert weniger als die Entnahme, wo der Druck unter dem erforderlichen Druck liegt.';
$ec_lang['lpn_settings_demand_model_dda']='Entnahmegesteuert';
$ec_lang['lpn_settings_demand_model_pda']='Druckgesteuert';
$ec_lang['lpn_settings_min_pressure']='Mindestdruck';
$ec_lang['lpn_settings_min_pressure_tip']='Geben Sie den Druck ein, bei dem oder unterhalb dessen ein Entnahmeknoten keinen Durchfluss erhält. Verwenden Sie die Druckeinheit dieses Projekts.';
$ec_lang['lpn_settings_req_pressure']='Erforderlicher Druck';
$ec_lang['lpn_settings_req_pressure_tip']='Geben Sie den Druck ein, bei dem oder oberhalb dessen ein Entnahmeknoten seine volle Entnahme erhält. Er muss größer als der Mindestdruck sein. Verwenden Sie die Druckeinheit dieses Projekts. Leer lassen, um den EPANET-Standardwert zu verwenden, der bei US-Durchflusseinheiten in psi und sonst in Metern angegeben ist.';
$ec_lang['lpn_settings_pressure_exponent']='Druckexponent';
$ec_lang['lpn_settings_pressure_exponent_tip']='Geben Sie den Exponenten der Kennlinie ein, die vom Durchfluss null beim Mindestdruck auf die volle Entnahme beim erforderlichen Druck ansteigt.';
$ec_lang['lpn_result_delivered_demand']='Gelieferte Entnahme';
$ec_lang['lpn_result_delivered_demand_tip']='Der Durchfluss, den dieser Entnahmeknoten unter dem druckgesteuerten Entnahmemodell tatsächlich erhält. Er ist kleiner als die Entnahme, wenn der Druck unter dem erforderlichen Druck liegt.';
$ec_lang['lpn_result_demand_deficit']='Entnahmedefizit';
$ec_lang['lpn_result_demand_deficit_tip']='Die Entnahme an diesem Entnahmeknoten, die nicht geliefert wird, weil der Druck unter dem erforderlichen Druck liegt.';
$ec_lang['lpn_pda_deficit_note']='Entnahmeknoten, die weniger als ihre Entnahme erhalten: {n}.';
$ec_lang['lpn_diag_pda_pressures']='Der erforderliche Druck muss größer als der Mindestdruck sein. Ändern Sie einen von beiden unter Einstellungen.';
$ec_lang['lpn_inp_drop_pressure_unit']='Diese Datei gibt eine andere Druckeinheit an als die, die diese Seite für ihre Durchflusseinheit liest, nämlich psi für US-Einheiten und sonst Meter. Jeder Druck in der Datei wird so gelesen, prüfen Sie daher die darin enthaltenen Ventileinstellungen, Emitter und druckgesteuerten Grenzwerte. Die Zeile wird beibehalten und zurückgeschrieben.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Screenshot';
$ec_lang['lpn_screenshot_tip']='Ein Bild des aufgezogenen Kartenbereichs in höherer Auflösung als auf dem Bildschirm aufnehmen. Markieren Sie es, und kopieren Sie es dann mit der Schaltfläche Kopieren in einen Bericht. Klicken Sie ohne zu ziehen, um die gesamte Karte aufzunehmen.';
$ec_lang['lpn_screenshot_hint']='Ziehen Sie ein Rechteck über die Karte, oder klicken Sie für die gesamte Karte. Esc bricht ab.';
$ec_lang['lpn_screenshot_copied']='Screenshot kopiert.';
$ec_lang['lpn_screenshot_saved']='Die Zwischenablage ist hier nicht verfügbar, daher wurde der Screenshot als PNG-Datei heruntergeladen.';
$ec_lang['lpn_screenshot_no_basemap']='Die Straßenkarte oder das Satellitenbild konnte nicht aufgenommen werden.';
$ec_lang['lpn_screenshot_failed']='Der Screenshot konnte nicht erstellt werden.';
$ec_lang['lpn_snip_hint_free']='Ziehen Sie um den Bereich, der ausgeschnitten werden soll, oder klicken Sie für die gesamte Karte. Esc bricht ab.';
$ec_lang['lpn_snip_tip_rect']='Ein Rechteck ausschneiden (S)';
$ec_lang['lpn_snip_tip_free']='Eine Freihandform ausschneiden (S)';
$ec_lang['lpn_snip_tip_mode']='Form des Ausschnitts';
$ec_lang['lpn_snip_tip_map']='Screenshot der gesamten Karte';
$ec_lang['lpn_snip_tip_pen']='Stift';
$ec_lang['lpn_snip_tip_eraser']='Radierer: Strich auswählen, um ihn zu entfernen (E)';
$ec_lang['lpn_snip_tip_undo']='Rückgängig (Strg+Z)';
$ec_lang['lpn_snip_tip_redo']='Wiederholen (Strg+Y)';
$ec_lang['lpn_snip_tip_copy']='Kopieren (Strg+C)';
$ec_lang['lpn_screenshot_scale_tip']='Die Größe des Bildes als Vielfaches des Bereichs auf dem Bildschirm. Ein größerer Wert ist schärfer und ergibt eine größere Datei.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Anwendung öffnen';
$ec_lang['lpn_guide_page_desc']='Benutzerhandbuch zu {name}: eine Seite je Kapitel, von der Karte und den Eigenschaften bis zu Szenarien, Löschwasseranalyse und Kritikalitätsanalyse.';
$ec_lang['lpn_guide_page_what']='{name} ist eine kostenlose Webanwendung zur Modellierung von Wasserverteilnetzen, eine Erweiterung von EPANET.';
$ec_lang['lpn_guide_page_missing']='Dieses Kapitel gibt es nicht. Die Kapitel sind unten aufgeführt.';
$ec_lang['lpn_guide_text_demands_box']='Listet die Entnahmekategorien des ausgewählten Entnahmeknotens auf, eine Zeile je Kategorie, mit der Basisentnahme und dem Entnahmemuster jeder Kategorie. Die Plus-Schaltfläche fügt eine Kategorie hinzu. Bei mehr als einer Kategorie ist die Basisentnahme in Eigenschaften ihre Summe und schreibgeschützt. Am Entnahmeknoten zusammengefasste Kunden werden mit ihrer Entnahme aufgeführt. In einem Szenario ist eine Änderung eine Überschreibung, und Basis bleibt unverändert.';
$ec_lang['lpn_guide_scn_move_term']='Verschieben oder Zusammenführen zwischen Szenarien';
$ec_lang['lpn_guide_scn_move_def']='<p>Um Elemente von einem Szenario in ein anderes zu verschieben oder zusammenzuführen, öffnen Sie ihre Tabelle, wählen Sie im Kontextmenü (Rechtsklick) <strong>Szenarien anzeigen</strong> und setzen Sie dann in jedem Szenario den Schalter <strong>Ist aktiv</strong> und <strong>Überschreibung löschen</strong> nach Bedarf.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Unter der Tabelle listet <strong>Ergebnisse nach Element</strong> eine Zeile je Element des unter <strong>Elementtyp</strong> gewählten Typs auf, mit einer Spalte für jedes angehakte Ergebnis in jedem Szenario, zum Beispiel den Druck an jedem Entnahmeknoten in Basis, Max day und Peak hour. Ein Szenario mit einer Gesamtlaufzeit wird zum angezeigten Zeitschritt genommen oder zu seinem letzten Zeitschritt, wenn sein Lauf früher endet, und jede Spaltenüberschrift nennt die gelesene Zeit. Ein Szenario, das nicht gelöst werden kann, behält leere Spalten und einen Hinweis, der den Grund nennt, und ein Szenario, das nicht konvergiert ist, wird in seinen Überschriften mit (nicht konvergiert) markiert. Kopieren legt die Tabelle als tabulatorgetrennten Text in die Zwischenablage, bereit zum Einfügen in eine Tabellenkalkulation. <strong>CSV herunterladen</strong> speichert dieselbe Tabelle als Datei. Beide enthalten die Einheiten in den Überschriften und die Zahlen vollständig, ohne die im Feld gezeigte Rundung. Das Vorzeichen eines Durchflusses zeigt nur die Richtung, die der Löser für das Rohr angenommen hat; außerhalb des Lösers ist es nur in dieser Tabelle nützlich, um zu zeigen, ob ein Durchfluss zwischen Szenarien die Richtung gewechselt hat.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Hat das Projekt eine Simulation mit erweitertem Zeitraum, wählen Sie unter <strong>Geprüfter Berichtsschritt</strong> die Option <strong>Ein Brand für eine festgelegte Dauer</strong>. Der Erforderliche <strong>Löschwasserbedarf</strong> wird dann an dem einen auf der Karte ausgewählten Entnahmeknoten entnommen, beginnend zu der Zeit unter <strong>Brand beginnt um</strong> und für die Dauer unter <strong>Branddauer</strong>, beide ganze Vielfache des Zeitschritts des Musters. Die gesamte Simulation wird an einer Kopie des Netzes ausgeführt und mit derselben Simulation ohne den Brand verglichen. Die Zusammenfassung nennt, ob der Entnahmeknoten den <strong>zu haltenden Restdruck</strong> während des Brandes hält, den niedrigsten Druck irgendwo, ob ein Tank leer wird und ob sich das System nach dem Brand erholt. Eine Tabelle gibt den niedrigsten Stand jedes Tanks an, eine weitere den Druck am Brandknoten bei jedem Berichtsschritt.</p>';
$ec_lang['lpn_ex_valves_title']='Ventilarten, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Ein Reservoir auf einem Hügel speist über ein PBV einen Verteilknoten, von dem ein PRV, ein PSV, ein FCV, ein TCV und ein GPV abzweigen, die im gelösten Netz jeweils regeln. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_ex_extension_si_title']='Erweiterung Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Ein Modell einer Hauptleitungserweiterung mit Szenarien zur Testkalibrierung. Das bestehende System ist anhand eines Hydranten-Durchflusstests in Johnson City, Texas, als Reservoir und Pumpe modelliert. Eine neue Schleife aus Hauptleitungen DN 300 und DN 200 ist daran angeschlossen. Ein Hydrantenknoten liefert 95 L/s bei 14 m Restdruck. Liter pro Sekunde, mit Metern und Millimetern.';
$ec_lang['lpn_ex_extension_title']='Erweiterung Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Ein Modell einer Hauptleitungserweiterung mit Szenarien zur Testkalibrierung. Das bestehende System ist anhand eines Hydranten-Durchflusstests in Johnson City, Texas, als Reservoir und Pumpe modelliert. Eine neue Schleife aus Hauptleitungen mit 12 Zoll und 8 Zoll ist daran angeschlossen. Ein Hydrantenknoten liefert 1.500 gpm bei 20 psi Restdruck. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_ex_well_si_title']='Brunnen und Tank Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Ein Brunnen, eine Pumpe, ein Rückschlagventil, eine Schleife und ein Hochbehälter, mit einer 24-Stunden-Simulation mit erweitertem Zeitraum und Szenarien für Max day und Peak hour, in Munday, Texas. Ein Hydrantenknoten liefert 32 L/s bei 14 m Restdruck. Liter pro Sekunde, mit Metern und Millimetern.';
$ec_lang['lpn_ex_well_title']='Brunnen und Tank Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Ein Brunnen, eine Pumpe, ein Rückschlagventil, eine Schleife und ein Hochbehälter, mit einer 24-Stunden-Simulation mit erweitertem Zeitraum und Szenarien für Max day und Peak hour, in Munday, Texas. Ein Hydrantenknoten liefert 500 gpm bei 20 psi Restdruck. Gallonen pro Minute, mit Fuß und Zoll.';
$ec_lang['lpn_result_status_cv']='RV';
$ec_lang['lpn_ovm_dot_clear_one']='Klicken, um diese Überschreibung zu löschen.';
$ec_lang['lpn_ovm_dot_alt']='Diese Überschreibung ist in der Alternative „{alternative}“ gespeichert.';
$ec_lang['lpn_ovm_dot_alt_shared']='Diese Überschreibung ist in der Alternative „{alternative}“ gespeichert, die auch {list} verwenden; Löschen oder Ändern wirkt sich daher auch auf sie aus.';
$ec_lang['lpn_ovm_dot_set_from']='Geerbt von {name}. Klicken, um daraus eine Überschreibung in diesem Szenario mit dem angezeigten Wert zu machen.';
$ec_lang['lpn_morph_vertex']='Stützpunkt';
$ec_lang['lpn_morph_vertex_base']='Ein Entnahmeknoten kann nur in Basis in einen Stützpunkt geändert werden, weil die Knickpunkte eines Rohrs in jedem Szenario gleich sind.';
$ec_lang['lpn_morph_vertex_base_ask']='Ein Entnahmeknoten kann nur in Basis in einen Stützpunkt geändert werden, weil die Knickpunkte eines Rohrs in jedem Szenario gleich sind. Zu Basis wechseln und ändern?';
$ec_lang['lpn_morph_vertex_switch']='Zu Basis wechseln und ändern';
$ec_lang['lpn_morph_vertex_type']='{id} wurde nicht in einen Stützpunkt geändert: Nur ein Entnahmeknoten kann einer werden.';
$ec_lang['lpn_morph_vertex_links']='{id} wurde nicht in einen Stützpunkt geändert: Er verbindet {n} Rohre, und ein Stützpunkt gehört zu genau einem Rohr, daher muss ein Entnahmeknoten genau zwei verbinden.';
$ec_lang['lpn_morph_vertex_kind']='{id} wurde nicht in einen Stützpunkt geändert: Eine Pumpe oder ein Ventil ist mit ihm verbunden, und ein Stützpunkt gehört nur zu einem Rohr.';
$ec_lang['lpn_morph_vertex_loop']='{id} wurde nicht in einen Stützpunkt geändert: Seine beiden Rohre verbinden denselben anderen Entnahmeknoten, und ein Rohr kann nicht am selben Entnahmeknoten beginnen und enden.';
$ec_lang['lpn_morph_vertex_demand']='{id} wurde nicht in einen Stützpunkt geändert: Er hat eine Entnahme oder einen Tropferbeiwert, und ein Stützpunkt hat keine. Setzen Sie sie zuerst auf 0.';
$ec_lang['lpn_morph_vertex_customers']='{id} wurde nicht in einen Stützpunkt geändert: Kunden sind mit ihm verbunden, und ein Stützpunkt hat keine.';
$ec_lang['lpn_morph_vertex_text']='{id} wurde nicht in einen Stützpunkt geändert: Ein Text ist ihm zugeordnet.';
$ec_lang['lpn_morph_vertex_pipes']='{id} wurde nicht in einen Stützpunkt geändert: Seine beiden Rohre unterscheiden sich in Durchmesser oder Rauheit, und ein Rohr kann nicht beides haben.';
$ec_lang['lpn_morph_vertex_own']='{id} wurde nicht in einen Stützpunkt geändert: Er hat eine eigene Höhe, ein eigenes Tag, eine eigene Beschreibung oder andere eigene Daten, und ein Stützpunkt hat keine. Löschen Sie diese Daten zuerst.';
$ec_lang['lpn_morph_vertex_clear_both']='Höhe {elev} und Entnahmen {demands} an {id} löschen?';
$ec_lang['lpn_morph_vertex_clear_elev']='Höhe {elev} an {id} löschen?';
$ec_lang['lpn_morph_vertex_clear_demand']='Entnahmen {demands} an {id} löschen?';
$ec_lang['lpn_morph_vertex_clear_quality']='Anfangswasserqualität {quality} an {id} löschen?';
$ec_lang['lpn_morph_vertex_clear_also']='Die Anfangswasserqualität {quality} wird ebenfalls gelöscht.';
$ec_lang['lpn_morph_vertex_done']='{n} in Stützpunkte geändert. An jedem sind die beiden Rohre nun ein Rohr, das die ID und die Werte des ersten von beiden behält.';
$ec_lang['lpn_calc_hint']='Ist „Automatisch neu berechnen“ eingeschaltet, wird dieser Befehl nicht benötigt.';
$ec_lang['lpn_calc_hint_mute']='Nicht mehr anzeigen';
$ec_lang['lpn_replace_selected_only']='Nur die ausgewählten Elemente';
$ec_lang['lpn_dxf_note_headloss']='Druckverlustformel: {formula} ({code}). ROUGHNESS ist der Rauheitsbeiwert dieser Formel.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Entnahmefaktor: {n}.';
$ec_lang['lpn_dxf_sections_header']='EPANET-Abschnitte dieses Netzes: Muster, Steuerungen, Regeln, Zeiten, Optionen und andere Einstellungen, die die Blöcke nicht aufnehmen können. EPANET++ liest diesen Text beim Import der DXF-Datei wieder ein. Sie können diesen Text verschieben oder seinen Layer fixieren; lassen Sie ihn auf dem Layer {layer}.';
$ec_lang['lpn_dxf_curve_points']='Punkte der Pumpenkennlinie (Durchfluss, Druckhöhe)';
$ec_lang['lpn_file_import_msx']='EPANET-MSX-Datei…';
$ec_lang['lpn_file_import_msx_tip']='Eine EPANET-MSX-Datei (.msx) an dieses Projekt anhängen oder die bereits angehängte anzeigen. Sie wird mit dem Projekt aufbewahrt, unverändert zurückgeschrieben und in einer Simulation mit erweitertem Zeitraum von dem Löser ausgeführt, der in den Einstellungen gewählt ist.';
$ec_lang['lpn_file_export_item_msx']='EPANET-MSX-Datei…';
$ec_lang['lpn_file_export_msx_tip']='Die angehängte EPANET-MSX-Datei genau so herunterladen, wie sie importiert wurde.';
$ec_lang['lpn_msx_report_heading']='Angehängt: {file}';
$ec_lang['lpn_msx_report_kept']='Diese EPANET-MSX-Datei wird mit dem Projekt aufbewahrt und beim Export der EPANET-MSX-Datei unverändert zurückgeschrieben. Die Wasserqualität ist unter Einstellungen, Berechnung, Wasserqualität auf Mehrere Spezies (EPANET-MSX) gesetzt, sodass eine Simulation mit erweitertem Zeitraum jede Spezies in der Datei berechnet.';
$ec_lang['lpn_msx_report_species']='Spezies in der Datei: {list}.';
$ec_lang['lpn_msx_report_no_species']='In der Datei sind keine Spezies aufgeführt.';
$ec_lang['lpn_msx_too_big']='{file} ist zu groß für den Speicher des Browsers und wurde daher nicht angehängt.';
$ec_lang['lpn_msx_report_missing']='IDs in der Datei, die dieses Netz nicht hat: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} sieht nicht wie eine EPANET-MSX-Datei aus: Sie hat keinen Abschnitt [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Angehängte EPANET-MSX-Datei: {file}';
$ec_lang['lpn_msx_removed']='{file} wurde aus diesem Projekt entfernt.';
$ec_lang['lpn_quality_msx']='Mehrere Spezies (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Spezies';
$ec_lang['lpn_quality_msx_species_tip']='Die EPANET-MSX-Spezies, die die Kartenfarben, der Bereich Tabellen und der Bereich Graph zeigen. Jede Spezies in der Datei wird im selben Lauf berechnet, sodass eine Änderung keinen neuen Lauf braucht. Die Werte stehen in den Einheiten, die die EPANET-MSX-Datei festlegt: Masse pro Liter für eine Spezies in der Flüssigkeit, Masse pro Flächeneinheit für eine Spezies an der Wand.';
$ec_lang['lpn_quality_msx_none']='An dieses Projekt ist keine EPANET-MSX-Datei angehängt. Hängen Sie eine mit Datei, Importieren, Netz, EPANET-MSX-Datei an.';
$ec_lang['lpn_result_msx_tip']='Der Wert dieser EPANET-MSX-Spezies, vom gewählten Löser berechnet, in den Einheiten, die die EPANET-MSX-Datei festlegt. Bei einer Verbindung ist es der Mittelwert über die Verbindung.';
$ec_lang['lpn_inpup_ask_title']='{file} importieren';
$ec_lang['lpn_inpup_lead']='Wählen Sie, wohin diese EPANET-Datei importiert werden soll: in ein neues Projekt oder in dieses Projekt.\n\nBeim Import werden Elemente anhand ihrer ID zugeordnet. Bei übereinstimmenden Elementen werden Werte geändert, Elemente, die nur in der Datei vorkommen, werden hinzugefügt, und Elemente, die nur in diesem Projekt vorkommen, bleiben unverändert.';
$ec_lang['lpn_inpup_how']='In diesem Projekt werden Elemente anhand ihrer ID zugeordnet. Bei übereinstimmenden Elementen werden Werte geändert, Elemente, die nur in der Datei vorkommen, werden hinzugefügt, und Elemente, die nur in diesem Projekt vorkommen, bleiben unverändert.';
$ec_lang['lpn_inpup_base_note']='Die Wahl von Basis löscht keine Überschreibungen von Szenarien.';
$ec_lang['lpn_inpup_btn_new']='Ein neues Projekt';
$ec_lang['lpn_inpup_btn_project']='Dieses Projekt, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, jetzt geöffnet';
$ec_lang['lpn_inpup_btn_newscn']='Ein neues Szenario, Kind von {parent}';
$ec_lang['lpn_inpup_newscn_name']='Name, wenn Sie ein neues Szenario wählen';
$ec_lang['lpn_inpup_new_scn']='Das Szenario {scenario} wurde als Kind von {parent} angelegt und geöffnet.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Ein neues Szenario';
$ec_lang['lpn_inpup_new_scn_basic']='Das Szenario {scenario} wurde angelegt und geöffnet.';
$ec_lang['lpn_inpup_new_none']='Es wurde kein Szenario angelegt.';
$ec_lang['lpn_survey_where_title']='Vermessene Punkte importieren';
$ec_lang['lpn_survey_where_lead']='Jeder Punkt wird zu einem Knoten. Wählen Sie, wohin die Knoten kommen.';
$ec_lang['lpn_survey_where_note']='In einem Szenario sind die Knoten in Basis inaktiv und nur dort aktiv. Die Wahl von Basis fügt sie Basis hinzu, sodass jedes Szenario sie erbt.';
$ec_lang['lpn_inpup_title']='Aus EPANET-Datei aktualisieren';
$ec_lang['lpn_gjup_lead']='Wählen Sie, wohin diese GeoJSON-Datei importiert werden soll: in ein neues Projekt oder in dieses Projekt.\n\nBeim Import werden Elemente anhand ihrer ID zugeordnet. Bei übereinstimmenden Elementen werden Werte geändert, Elemente, die nur in der Datei vorkommen, werden hinzugefügt, und Elemente, die nur in diesem Projekt vorkommen, bleiben unverändert.';
$ec_lang['lpn_gjup_title']='Aus GeoJSON-Datei aktualisieren';
$ec_lang['lpn_gjup_h_notes']='Hinweise zum Import';
$ec_lang['lpn_inpup_heading']='{file} in {scenario} von {project} importiert';
$ec_lang['lpn_inpup_counts']='Werte geändert ({n}), an Elementen ({m}). Elemente hinzugefügt ({a}). Elemente beibehalten, die die Datei nicht enthält ({k}).';
$ec_lang['lpn_inpup_undo']='Rückgängig macht alles in einem Schritt rückgängig.';
$ec_lang['lpn_inpup_nothing']='Jeder Wert in der Datei, der zu einem Element hier passt, ist in {scenario} bereits gleich.';
$ec_lang['lpn_inpup_status']='{file} in {scenario} von {project} importiert. Werte geändert ({n}). Elemente hinzugefügt ({a}).';
$ec_lang['lpn_inpup_h_changed']='Werte geändert';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} zu {new}';
$ec_lang['lpn_inpup_more']='{n} weitere';
$ec_lang['lpn_inpup_blank']='leer';
$ec_lang['lpn_inpup_h_added']='Elemente hinzugefügt';
$ec_lang['lpn_inpup_h_kept']='Beibehalten, nicht in der Datei';
$ec_lang['lpn_inpup_h_na']='Nicht angewendet';
$ec_lang['lpn_inpup_na_general']='Die Datei enthält auch {items}. Sie wurden nicht angewendet.';
$ec_lang['lpn_inpup_na_type']='Die Datei gibt für diese Elemente einen anderen Typ an, daher wurde keiner ihrer Werte geändert: {ids}';
$ec_lang['lpn_inpup_na_owned']='Der Rohrtyp legt einige Werte dieser Rohre fest, daher wurden diese Werte nicht geändert: {ids}';
$ec_lang['lpn_inpup_na_roughness']='Die Rauheit wurde nicht angewendet, weil dieses Projekt die Formel nach Darcy-Weisbach verwendet und die Rauheit in diesem Fall nicht verglichen wird.';
$ec_lang['lpn_inpup_na_geo']='Elemente, die nur in der Datei vorkommen ({n}), wurden nicht hinzugefügt, weil die Datei und dieses Projekt unterschiedliche Koordinatensysteme verwenden.';
$ec_lang['lpn_inpup_na_refs']='Diese hinzugefügten Elemente verweisen auf ein Muster oder eine Kennlinie, die dieses Projekt nicht hat, daher wurde der Verweis weggelassen: {ids}';
$ec_lang['lpn_inpup_na_msx']='Die zusammen mit dieser Datei gewählte .msx-Datei wurde nicht gelesen. Um sie an dieses Projekt anzuhängen, wählen Sie sie allein aus.';
$ec_lang['lpn_inpup_refused_heading']='In {project} wurde nichts geändert.';
$ec_lang['lpn_inpup_refused_lead']='Die Einheiten der Datei weichen von den Einheiten dieses Projekts ab, und diese Seite rechnet Zahlen in einer Datei nicht um. Importieren Sie die Datei als neues Projekt oder öffnen Sie ein Projekt mit denselben Einheiten.';
$ec_lang['lpn_inpup_unit_row']='{family}: Die Datei verwendet {file}, und dieses Projekt verwendet {project}.';
$ec_lang['lpn_inpup_method_row']='Druckverlustformel: Die Datei verwendet {file}, und dieses Projekt verwendet {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='Die Druckverlustformel der Datei weicht von der Formel dieses Projekts ab, und diese Seite rechnet Rauheitswerte nicht um. Importieren Sie die Datei als neues Projekt oder öffnen Sie ein Projekt mit derselben Formel.';
$ec_lang['lpn_inpup_refused_lead_both']='Die Einheiten und die Druckverlustformel der Datei weichen von denen dieses Projekts ab, und diese Seite rechnet Zahlen in einer Datei nicht um. Importieren Sie die Datei als neues Projekt oder öffnen Sie ein Projekt mit denselben Einheiten und derselben Formel.';
$ec_lang['lpn_inpup_failed']='Die Aktualisierung wurde vor ihrem Ende abgebrochen, daher wurde in {project} nichts geändert. Importieren Sie die Datei als neues Projekt, um sie zu öffnen. Grund: {reason}';
$ec_lang['lpn_inpup_i_positions']='Positionen vorhandener Elemente';
$ec_lang['lpn_inpup_i_connections']='Verbindungen';
$ec_lang['lpn_inpup_i_descriptions']='Beschreibungen';
$ec_lang['lpn_inpup_i_patterns']='Muster';
$ec_lang['lpn_inpup_i_curves']='Kennlinien';
$ec_lang['lpn_inpup_i_controls']='Steuerungen';
$ec_lang['lpn_inpup_i_rules']='Regeln';
$ec_lang['lpn_inpup_i_options']='Optionen';
$ec_lang['lpn_roughness_method_note']='⚠ Rohre mit einer Rauheit außerhalb des üblichen Bereichs für {method}: {n}. Die Werte sind unverändert und wurden möglicherweise für ein anderes Reibungsverfahren eingegeben.';
$ec_lang['lpn_field_cv_tip']='Dieses Rohr leitet Wasser nur von seinem Anfangsknoten zu seinem Endknoten, wie ein Rückschlagventil. Würde sich der Durchfluss umkehren, schließt das Rohr, bis es wieder vorwärts fließen kann. EPANET nennt diesen Status CV.';
$ec_lang['lpn_theme_hc']='Hoher Kontrast';
$ec_lang['lpn_theme_amber']='Bernstein';
$ec_lang['lpn_theme_green']='Grün';
$ec_lang['lpn_theme_platinum']='Platin';
$ec_lang['lpn_theme_rounded']='Abgerundet';
$ec_lang['lpn_theme_desktop']='Arbeitsfläche';
$ec_lang['lpn_theme_newspaper']='Zeitung';
$ec_lang['lpn_theme_arcade']='Spielhalle';
$ec_lang['lpn_theme_space']='Weltraum';
$ec_lang['lpn_theme_prairie']='Prärie';
$ec_lang['lpn_ovl_clear_same']='Überschreibungen löschen, die dem geerbten Wert entsprechen';
$ec_lang['lpn_ovl_clear_same_ask']='Die Überschreibungen von {name}, die dem geerbten Wert entsprechen, löschen (insgesamt {n})? Jeder Wert bleibt, wie er ist, und wird wieder geerbt. Rückgängig macht dies rückgängig.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Löschen stellt {value} wieder her, {source}.';
$ec_lang['lpn_settings_held_from']='der Wert in {parent}';
$ec_lang['lpn_settings_held_default']='der Standardwert';
$ec_lang['lpn_settings_held_none']='kein Text';
$ec_lang['lpn_dem_scenario']='Hier geschriebene Höhen sind Überschreibungen im Szenario {scenario}.';
$ec_lang['lpn_dem_base']='Hier geschriebene Höhen gehen in Basis ein, sodass jedes Szenario, das eine Höhe nicht überschrieben hat, sie erbt.';
$ec_lang['lpn_settings_grp_size']='Größe';
$ec_lang['lpn_settings_grp_angle']='Winkel';
$ec_lang['lpn_settings_grp_zoom']='Vergrößerung';
$ec_lang['lpn_settings_grp_positions']='Positionen';
$ec_lang['lpn_settings_grp_thematic']='Thematisch';
$ec_lang['lpn_time_run_unbalanced']='Zeitschritte nicht im Gleichgewicht ({n}).';
$ec_lang['lpn_time_run_warnings']='Warnungen ({n}).';
$ec_lang['lpn_time_run_see_report']='Siehe {report}.';
$ec_lang['lpn_scncmp_progress']='Szenario {done} von {total} wird gelöst…';
$ec_lang['lpn_scncmp_stopped']='Nach {done} von {total} Szenarien angehalten. Die Ergebnisse unten sind die bereits fertigen.';
$ec_lang['lpn_scnres_title']='Ergebnisse nach Element';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Haken Sie mindestens ein Ergebnis zur Anzeige an.';
$ec_lang['lpn_scnres_empty']='Dieses Projekt hat keines dieser Elemente.';
$ec_lang['lpn_scnres_time_note']='Ein Szenario mit einer Gesamtlaufzeit wird zum angezeigten Zeitschritt, {time}, gelesen oder zu seinem letzten Zeitschritt, wenn sein Lauf früher endet. Jede Überschrift nennt die gelesene Zeit.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(stationär)';
$ec_lang['lpn_scnres_not_converged']='(nicht konvergiert)';
$ec_lang['lpn_scnres_not_converged_note']='Eine mit {mark} markierte Spalte zeigt die letzten Ergebnisse, die der Löser erreichte, bevor er ohne Konvergenz anhielt.';
$ec_lang['lpn_scnres_failed']='{scenario} konnte nicht gelöst werden, daher sind seine Spalten leer. {why}';
$ec_lang['lpn_scnres_flow_tip']='Das Vorzeichen eines Durchflusses ist das interne Richtungsvorzeichen des Lösers. Außerhalb des Lösers hat es keinen Nutzen, außer hier zu zeigen, ob ein Durchfluss zwischen Szenarien die Richtung gewechselt hat.';
$ec_lang['lpn_scnres_stale']='Neu berechnen ist ausgeschaltet, daher stammen die Ergebnisse auf der Karte und im Bereich Tabellen aus einer früheren Berechnung. Die Spalten von {scenario} hier werden aus den aktuellen Eingaben gelöst und können davon abweichen.';
$ec_lang['lpn_report_copy_html']='HTML kopieren';
$ec_lang['lpn_demand_cats']='Entnahmekategorien';
$ec_lang['lpn_demand_total_tip']='Die Summe der Basisentnahmen aller Entnahmekategorien an diesem Entnahmeknoten. Um eine Kategorie zu ändern, öffnen Sie das Feld Entnahmekategorien.';
$ec_lang['lpn_when']='Geprüfter Berichtsschritt';
$ec_lang['lpn_when_now']='Der Berichtsschritt auf dem Bildschirm';
$ec_lang['lpn_when_hour']='Ein gewählter Berichtsschritt';
$ec_lang['lpn_when_minp']='Der Berichtsschritt mit dem niedrigsten Druck';
$ec_lang['lpn_when_all']='Jeder Berichtsschritt, ungünstigster Fall';
$ec_lang['lpn_when_step']='Berichtsschritt';
$ec_lang['lpn_when_run']='Der gesamte Lauf';
$ec_lang['lpn_dur_option']='Ein Brand für eine festgelegte Dauer';
$ec_lang['lpn_dur_start']='Brand beginnt um';
$ec_lang['lpn_dur_junction']='Brandknoten';
$ec_lang['lpn_dur_junction_none']='Keiner ausgewählt. Wählen Sie einen Entnahmeknoten auf der Karte aus.';
$ec_lang['lpn_dur_junction_many']='Mehrere sind ausgewählt. Wählen Sie einen Entnahmeknoten auf der Karte aus.';
$ec_lang['lpn_dur_length']='Branddauer';
$ec_lang['lpn_dur_length_tip']='Stunden und Minuten, etwa 2:00. Der Löschwasserdurchfluss ist der Erforderliche Löschwasserbedarf, der ab der Startzeit so lange an dem einen auf der Karte ausgewählten Entnahmeknoten entnommen wird. Die gesamte Simulation mit erweitertem Zeitraum wird an einer Kopie des Netzes ausgeführt und mit demselben Lauf ohne den Brand verglichen. Der Beginn und die Dauer müssen ganze Vielfache des Zeitschritts des Musters sein. Das System gilt als erholt, wenn beim letzten Berichtsschritt kein Entnahmeknoten um mehr als etwa 0,14 psi (1 kPa) und kein Tank um mehr als etwa 0,3 ft (0,1 m) vom Lauf ohne den Brand abweicht.';
$ec_lang['lpn_dur_no_junction']='Wählen Sie einen Entnahmeknoten für den Brand aus.';
$ec_lang['lpn_dur_bad_time']='Der Beginn und die Dauer müssen ganze Vielfache des Zeitschritts des Musters, {step}, sein, und der Brand muss innerhalb des Laufs beginnen.';
$ec_lang['lpn_dur_head']='Löschwasserdurchfluss von {flow} am Entnahmeknoten {id}, von {start} bis {end}.';
$ec_lang['lpn_dur_holds']='✓ Entnahmeknoten {id} hält während des Brandes mindestens {pressure}, über dem Restdruck von {residual}, bei {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Vom Löschwasserdurchfluss von {flow} werden am Entnahmeknoten {id} bei {time} nur {delivered} geliefert, daher ist der Restdruck keine Prüfung dieses Brandes.';
$ec_lang['lpn_dur_fails']='⚠ Entnahmeknoten {id} fällt während des Brandes auf {pressure}, unter den Restdruck von {residual}, bei {time}.';
$ec_lang['lpn_dur_lowest']='Der niedrigste Druck irgendwo beträgt {pressure}, am Entnahmeknoten {id}, bei {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Kein Tank wird leer.';
$ec_lang['lpn_dur_empties']='⚠ Tank {id} wird bei {time} leer. Drücke ab diesem Schritt werden nicht gelesen.';
$ec_lang['lpn_dur_recovers']='✓ Das System erholt sich nach dem Brand: bei {time}, dem letzten Berichtsschritt, weicht kein Entnahmeknoten um mehr als {pressure} und kein Tank um mehr als {level} vom Lauf ohne den Brand ab.';
$ec_lang['lpn_dur_not_back_tank']='⚠ Bei {time}, dem letzten Berichtsschritt, ist Tank {id} nicht wieder auf seinem Stand ohne den Brand. Der Unterschied beträgt {level}, bei einer Toleranz von {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ Bei {time}, dem letzten Berichtsschritt, ist Entnahmeknoten {id} nicht wieder auf seinem Druck ohne den Brand. Der Unterschied beträgt {pressure}, bei einer Toleranz von {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='Der Brand dauert bis zum Ende des Laufs, daher wird die Erholung danach nicht beurteilt.';
$ec_lang['lpn_dur_recovery_cut']='Der Lauf wurde vor seinem Ende angehalten, daher wird die Erholung nach dem Brand nicht beurteilt.';
$ec_lang['lpn_dur_col_pressure']='Druck am Brandknoten';
$ec_lang['lpn_dur_col_nofire']='Druck ohne den Brand';
$ec_lang['lpn_dur_col_low']='Niedrigster erreichter Stand';
$ec_lang['lpn_col_level']='Stand';
$ec_lang['lpn_dur_col_margin']='Über niedrigster Wassertiefe';
$ec_lang['lpn_dur_col_drop']='Absenkung ab Beginn';
$ec_lang['lpn_dur_col_end']='Stand am Ende';
$ec_lang['lpn_dur_col_end_nofire']='Stand am Ende ohne den Brand';
$ec_lang['lpn_crit_col_hours']='Stunden unter Minimum';
$ec_lang['lpn_crit_col_stopped']='Lauf angehalten bei';
$ec_lang['lpn_crit_col_empty']='Tank wird leer';
$ec_lang['lpn_ds_run_note']='Beurteilt über den gesamten Lauf, bei jedem Berichtsschritt.';
$ec_lang['lpn_ds_limit_at']='Maßgebender Berichtsschritt: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ Bei einem Entnahmefaktor von {m} wird ein Tank bei {time} leer.';
$ec_lang['lpn_ds_lowest_at_time']='Bei einem Entnahmefaktor von {m} beträgt der niedrigste Druck {pressure}, am Entnahmeknoten {id}, bei {time}.';
$ec_lang['lpn_crit_run_note']='Jeder Ausfall wurde über die gesamte Simulation berechnet ({n} Berichtsschritte).';
$ec_lang['lpn_ff_working_steps']='In Arbeit: Berichtsschritt {step} von {steps}, Entnahmeknoten {done} von {total}.';
$ec_lang['lpn_ff_col_hour']='Schritt mit niedrigstem Durchfluss';
$ec_lang['lpn_ds_col_hour']='Schritt mit niedrigstem Druck';
$ec_lang['lpn_ff_no_steps']='Ein Tank wird bei {time} leer, bevor der erste Berichtsschritt geprüft werden konnte, daher wurde kein Schritt geprüft.';
$ec_lang['lpn_ff_tank_empties']='Ein Tank wird bei {time} leer; Schritte ab diesem Zeitpunkt wurden nicht geprüft.';
$ec_lang['lpn_crit_col_lowest_tip']='Nur vor dem Leerwerden eines Tanks gelesen. Nach diesem Schritt melden Entnahmeknoten ohne Quelle sinnlose Drücke; die Spalte Tank wird leer nennt den Schritt.';
$ec_lang['lpn_crit_empty_note']='Niedrigste Drücke werden vor dem Leerwerden eines Tanks gelesen. Entnahmeknoten unter Minimum schließen solche ein, die ab diesem Schritt ohne Quelle sind.';
$ec_lang['lpn_ff_at_step']='Geprüft beim Berichtsschritt {time}.';
$ec_lang['lpn_ff_at_minp']='Geprüft bei {time}, dem Berichtsschritt mit dem niedrigsten Druck unter den geprüften Entnahmeknoten.';
$ec_lang['lpn_ff_at_all']='Ungünstigster von {n} Berichtsschritten. Jede Zeile zeigt den Schritt mit dem niedrigsten verfügbaren Durchfluss für diesen Entnahmeknoten.';
$ec_lang['lpn_ff_col_more']='Wie viele weitere';
$ec_lang['lpn_crit_col_unserved_peak']='Größte nicht gedeckte Entnahme';
$ec_lang['lpn_file_import_dxfnet']='DXF-Datei…';
$ec_lang['lpn_file_import_dxfnet_tip']='Ein neues Projekt aus einer DXF-Datei anlegen, die diese Seite exportiert hat. Die Blöcke und Polylinien auf Layern, die mit C-WATR-MODL- beginnen, werden mit ihren Attributen gelesen. Alles andere in der Zeichnung wird aufgelistet und nicht gelesen.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Diese Layer beginnen nicht mit {prefix}, daher wurde nichts darauf gelesen.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Diese Layernamen beginnen mit {prefix}, werden aber nicht von einem Elementcode, den diese Seite schreibt (NODE, LINK, RESV, TANK, PUMP, VALV oder CUST), und dann einer Alternative gefolgt, daher wurde nichts darauf gelesen.';
$ec_lang['lpn_dxfnet_note_alternative']='Diese Layer gehören zu einer anderen Alternative als {alt}, die gelesen wurde, daher wurde nichts darauf gelesen.';
$ec_lang['lpn_dxfnet_note_alt_read']='Die Zeichnung hat keine Alternative BASE. Die Alternative {alt} wurde gelesen.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Diese Pumpen geben eine Kennlinien-ID an, die eine andere Pumpe mit anderen Punkten verwendet. Die erste Kennlinie wurde beibehalten.';
$ec_lang['lpn_dxfnet_note_shapes']='Diese Layer enthalten Figuren, die dieser Import nicht liest. Verwenden Sie dafür Importieren, Figuren, DXF-Datei.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Diese Objekte sind keine Art, die dieser Import auf ihrem Layer liest, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_paper_space']='Objekte im Papierbereich wurden nicht gelesen: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Diese Attributnamen schreibt diese Seite für ihren Block nicht, und ihre Werte wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Diese Blöcke sind nicht der Block, den diese Seite für ihren Layer schreibt, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_bad_id']='Diese Elemente haben eine ID, die leer ist, länger als 31 Zeichen ist oder ein Leerzeichen, ein Semikolon oder ein Anführungszeichen enthält, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_dup_id']='Diese IDs werden von mehr als einem Element derselben Art angegeben. Nur das erste wurde importiert.';
$ec_lang['lpn_dxfnet_note_no_position']='Diese Blöcke haben keine verwendbare Position und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Diese Polylinien haben in ihrer Mitte keinen Block, der die ID und die Eigenschaften der Verbindung angibt, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Diese Verbindungsblöcke haben keine Polylinie durch ihre Mitte und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Diese Anschlussleitungen enden dort, wo kein Kundenblock liegt, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Diese Verbindungen haben ein Ende, an dem zwei Knoten auf demselben Punkt liegen, sodass nicht bestimmt werden kann, an welchem Knoten die Verbindung endet, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Diese Verbindungen haben ein Ende, an dem kein Knoten liegt, und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_end_loop']='Diese Verbindungen beginnen und enden am selben Knoten und wurden nicht importiert.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Diese Pumpen geben keine Pumpenkennlinie an, daher liefert Berechnen nicht die ursprünglichen Ergebnisse, bis jeder eine Kennlinie zugewiesen wird.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Die Lies-mich-Datei nennt ein Koordinatensystem, das diese Seite nicht kennt, daher wurde die Zeichnung als Raster ohne Ort auf einer Karte geöffnet.';
$ec_lang['lpn_dxfnet_note_method']='Die Druckverlustformel steht nicht in der Datei, daher wurde Hazen-Williams angenommen. Rauheitswerte wurden als Hazen-Williams-C gelesen.';
$ec_lang['lpn_dxfnet_note_geo_export']='Diese Zeichnung wurde aus einem Projekt mit Breite und Länge exportiert. Sie öffnet sich in {crs}, in Metern, an derselben Stelle der Karte.';
$ec_lang['lpn_dxfnet_note_sections_read']='Die in der Zeichnung eingebetteten EPANET-Abschnitte wurden gelesen: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='Die in der Zeichnung eingebetteten EPANET-Abschnitte konnten nicht als EPANET-Datei gelesen werden, daher wurde keiner importiert.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} Entnahmeknoten, Reservoire und Tanks.';
$ec_lang['lpn_dxfnet_count_links']='{n} Rohre, Pumpen und Ventile.';
$ec_lang['lpn_dxfnet_count_customers']='{n} Kunden.';
$ec_lang['lpn_dxfnet_held_custom']='benutzerdefinierte Eigenschaften';
$ec_lang['lpn_dxfnet_held_text']='Textelemente auf der Karte und von Hand gesetzte Beschriftungspositionen';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Die Zeichnung gibt diese Einheiten an, die diese Seite nicht kennt. Dafür wurden die verwendeten Einheiten beibehalten.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Die Zeichnung gibt ihre Koordinaten in {coord} und ihre Längen in {length} an. Die Koordinaten wurden als {length} gelesen.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Die Anschlussleitungen dieser Kunden beginnen nicht an einem Rohr oder an einem Knoten. Die Kunden wurden ohne Verbindung platziert.';
$ec_lang['lpn_dxfnet_note_not_held']='Eine DXF-Datei enthält diese nicht, daher wurde nichts davon importiert:';
$ec_lang['lpn_dxfnet_none']='Aus {file} wurde nichts importiert. Sie hat keine Blöcke auf Layern, die mit {prefix} beginnen und die diese Seite lesen kann.';
$ec_lang['lpn_dxfnet_report_lead']='Was nicht gelesen wurde und jede beim Import vorgenommene Änderung ist unten mit dem betreffenden Layer, Block oder der betreffenden ID aufgeführt:';
$ec_lang['lpn_shapes_every_scenario']='Figuren erscheinen in jedem Szenario.';
$ec_lang['lpn_shapes_this_scenario']='Figuren erscheinen nur in {scenario}.';
$ec_lang['lpn_library_import_every_scenario']='Jedes Szenario kann sie verwenden.';
$ec_lang['lpn_menu_back']='Zurück';
$ec_lang['lpn_diag_valve_conflict']='Diese Regelventile sind auf eine Weise miteinander verbunden, die EPANET nicht zulässt, etwa zwei Druckminderventile in Reihe. Fügen Sie ein kurzes Rohr zwischen ihnen ein:';
$ec_lang['lpn_diag_gpv_curve_order']='Die Druckverlustkennlinien dieser Allzweckventile können nicht gelesen werden: Jeder Durchfluss muss größer sein als der vorhergehende, und eine Kennlinie mit einem Punkt braucht einen Durchfluss über null:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Diese Allzweckventile haben eine Druckverlustkennlinie mit nur einem Punkt, daher wurde ihr Druckverlust als proportional zum Durchfluss durch diesen Punkt angenommen: {ids}';
$ec_lang['lpn_gis_title']='Hintergrundebenen von einem GIS-Server';
$ec_lang['lpn_gis_unlocatable']='Hintergrundebenen brauchen ein Projekt, das auf der Erde platziert ist.';
$ec_lang['lpn_gis_kind']='Art des Servers';
$ec_lang['lpn_gis_kind_xyz']='Kachel-URL';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Serveradresse';
$ec_lang['lpn_gis_wms_layers']='WMS-Ebenennamen (durch Kommas getrennt)';
$ec_lang['lpn_gis_add']='Ebene hinzufügen';
$ec_lang['lpn_gis_menu']='Ebene hinzufügen…';
$ec_lang['lpn_gis_draw']='Anzeigen';
$ec_lang['lpn_gis_opacity']='Deckkraft';
$ec_lang['lpn_gis_note']='Das Hinzufügen einer Ebene sendet den auf dem Bildschirm sichtbaren Bereich und Ihre IP-Adresse an den von Ihnen genannten Server. Das Öffnen eines Projekts, das eine Ebene enthält, sendet sie erneut.';
$ec_lang['lpn_gis_err_address']='Die Serveradresse muss mit https:// beginnen.';
$ec_lang['lpn_gis_err_template']='Eine Kachel-URL muss {z}, {x} und {y} enthalten.';
$ec_lang['lpn_gis_err_layers']='Geben Sie mindestens einen WMS-Ebenennamen ein.';
$ec_lang['lpn_gis_err_mapserver']='Eine ArcGIS-Adresse muss auf /MapServer enden.';
$ec_lang['lpn_gis_unreachable']='nicht erreichbar';
$ec_lang['lpn_gis_failed']='{host} hat kein Kartenbild geliefert. Seine Ebene wird nicht gezeichnet.';
$ec_lang['lpn_screenshot_no_gis']='Eine Hintergrundebene von einem GIS-Server konnte nicht einbezogen werden.';
$ec_lang['lpn_export_holds_scenario']='Sie enthält nur das Szenario {scenario}.';
$ec_lang['lpn_export_holds_base']='Sie enthält nur das Szenario Basis.';
$ec_lang['lpn_geojson_results_other']='Es sind keine Ergebnisse enthalten, weil die Ergebnisse auf dem Bildschirm zum Szenario {scenario} gehören.';
$ec_lang['lpn_survey_added_scenario']='Die Knoten wurden zu {scenario} hinzugefügt. In Basis sind sie inaktiv.';
$ec_lang['lpn_pane_pasted_scenario']='Diese Werte sind Überschreibungen im Szenario {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Neue Überschreibungen ({n}).';
$ec_lang['lpn_run_of_scenario']='Ergebnisse des Szenarios {scenario}.';
$ec_lang['lpn_calib_scenario']='Verglichen mit den Ergebnissen des Szenarios {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Die in diesem Projekt gespeicherten Alternativen sind nicht in der Datei.';
$ec_lang['lpn_export_confirm_title']='{format} exportieren';
$ec_lang['lpn_noscn_lead']='Dieses Projekt hat {n} Szenarien, aber {format} hat keine Szenarien oder Alternativen.';
$ec_lang['lpn_noscn_fmt_inp']='eine EPANET-Datei';
$ec_lang['lpn_noscn_fmt_geojson']='eine GeoJSON-Datei';
$ec_lang['lpn_noscn_fmt_dxf']='eine DXF-Datei';
$ec_lang['lpn_export_goes_scenario']='Das Szenario „{scenario}“ wird unter einem eindeutigen Dateinamen exportiert.';
$ec_lang['lpn_export_goes_base']='Das Szenario Basis wird exportiert.';
$ec_lang['lpn_export_receipt_heading']='{file} aus {scenario} von {project} exportiert.';
$ec_lang['lpn_export_receipt_note']='Dies ist ein Export, kein Speichern: Dieses Projekt ist nicht mit der Datei verbunden.';
$ec_lang['lpn_dxf_exported_geo_tail']='Ihre Koordinaten sind {crs}, in Metern, nicht Breite und Länge.';
$ec_lang['lpn_field_auto_length']='Länge automatisch';
$ec_lang['lpn_edit_pipetypes']='Typen bearbeiten…';
$ec_lang['lpn_edit_fittings']='Formstücke bearbeiten…';
$ec_lang['lpn_edit_curves']='Kennlinien bearbeiten…';
$ec_lang['lpn_field_tank_level_short']='Anfangswassertiefe';
$ec_lang['lpn_field_tank_minlevel_short']='Minimale Wassertiefe';
$ec_lang['lpn_field_tank_maxlevel_short']='Maximale Wassertiefe';
$ec_lang['lpn_field_active_short']='Aktiv';
$ec_lang['lpn_field_cv_short']='Rückschlagventil';
$ec_lang['lpn_field_km_short_tip']='Einzelverlustbeiwert (örtlicher Verlust), k: der Druckhöhenverlust durch Formstücke und Krümmer entlang des Rohrs, als Vielfaches der Geschwindigkeitshöhe.';
$ec_lang['lpn_field_km_fittings_tip']='Einzelverlustbeiwert (örtlicher Verlust), k: die Summe der Beiwerte der oben gewählten Formstückliste. Wählen Sie „Keine Formstückliste gewählt“, um einen Wert einzugeben.';
$ec_lang['lpn_field_valve_km_short_tip']='Einzelverlustbeiwert (örtlicher Verlust), k: der Verlust durch den Ventilkörper bei vollständig geöffnetem Ventil, als Vielfaches der Geschwindigkeitshöhe, zusätzlich zu einem Verlust durch die Ventileinstellung. Verwenden Sie 0, um ihn zu ignorieren.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Reaktionskoeffizient in der Flüssigkeit: die Reaktionsgeschwindigkeit im Wasserkörper in diesem Rohr (siehe EPANET-Hilfe). Eine negative Zahl baut den Stoff ab, eine positive erhöht ihn. Leer bedeutet, den Koeffizienten zu verwenden, der für das gesamte Netz unter Einstellungen, Berechnung, Wasserqualität festgelegt ist.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Wandreaktionskoeffizient: die Reaktionsgeschwindigkeit an der Wand dieses Rohrs (siehe EPANET-Hilfe). Eine negative Zahl baut den Stoff ab. Leer bedeutet, den Koeffizienten zu verwenden, der für das gesamte Netz unter Einstellungen, Berechnung, Wasserqualität festgelegt ist.';
$ec_lang['lpn_reaction_tank_short_tip']='Reaktionskoeffizient: die Reaktionsgeschwindigkeit im Wasser in diesem Tank, in 1/Tag. Eine negative Zahl baut den Stoff ab, eine positive erhöht ihn. Leer bedeutet, den Reaktionskoeffizienten in der Flüssigkeit zu verwenden, der für das gesamte Netz unter Einstellungen, Berechnung, Wasserqualität festgelegt ist.';
$ec_lang['lpn_field_tank_level_short_tip']='Anfangswassertiefe: die Wassertiefe im Tank zu Beginn des Laufs, von der Tanksohle aus gemessen.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Minimale Wassertiefe: die niedrigste zulässige Wassertiefe im Tank, von der Tanksohle aus gemessen.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Maximale Wassertiefe: die höchste zulässige Wassertiefe im Tank, von der Tanksohle aus gemessen.';
$ec_lang['lpn_field_auto_length_tip']='Länge automatisch: Ist das Kontrollkästchen angehakt, wird die Länge entlang der Neigung gemessen: entlang der gezeichneten Linie, mit dem Anstieg oder Gefälle zwischen den beiden Endhöhen, und sie folgt der Zeichnung, wenn ein Knoten verschoben oder eine Endhöhe geändert wird. Entfernen Sie das Häkchen, um eine eigene Länge einzugeben.';
$ec_lang['u_millifeet']='Millifuß';
$ec_lang['lpn_pane_paste_text_no_words']='Zeile {row}: Ein neuer Text braucht seinen Wortlaut.';
$ec_lang['lpn_field_tank_minvol']='Mindestvolumen';
$ec_lang['lpn_field_tank_minvol_tip']='Das Wasservolumen im Tank bei seiner niedrigsten Tiefe, in der Volumeneinheit, für einen Tank mit geneigtem oder gewölbtem Boden; 0 verwendet den Tankdurchmesser und die niedrigste Tiefe, und eine Volumenkennlinie hat Vorrang.';
$ec_lang['lpn_field_tank_overflow']='Kann überlaufen';
$ec_lang['lpn_field_tank_overflow_tip']='Wählen Sie Ja, damit ein voller Tank überläuft, was er nicht mehr fassen kann, sodass das Rohr in den Tank geöffnet bleibt. Wählen Sie Nein, um das Rohr in einen vollen Tank zu schließen. Nur eine Simulation mit erweitertem Zeitraum verwendet diese Einstellung.';
$ec_lang['lpn_popup_boxtitle_of']='Eigenschaften: {asset}';
$ec_lang['lpn_ovm_push_ask']='Diese Überschreibung nach oben in {target} verschieben?';
$ec_lang['lpn_ovm_push_others']=' Die {n} Szenarien, die sie erben, ändern sich.';
$ec_lang['lpn_ovm_push_ask_cur']='Diese Überschreibung nach oben verschieben? Aktueller Wert in {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Diese Überschreibung nach oben verschieben';
$ec_lang['lpn_export_table_scn_keeps']='Bei gewähltem Alle enthält die Datei ein Blatt je Szenario. Elternszenarien, Alternativen und Vererbung sind nicht in der Datei.';
$ec_lang['lpn_contour_follows']='Verwendet die Einstellungen des Projekts „{link}“.';
$ec_lang['lpn_contour_none_note']='Nichts darzustellen: „Knoten einfärben nach“ ist auf „Keine Farbe“ gesetzt.';
$ec_lang['lpn_file_export_item_wtg']='.wtg-Datei…';
$ec_lang['lpn_file_export_wtg_tip']='Dieses Netz als .wtg-Projekt herunterladen: eine .wtg-Datei und ihre .wtg.sqlite-Datenbank, zusammen in einer .zip-Datei.';
$ec_lang['lpn_wtg_export_lost_lead']='Dieser Export schreibt Folgendes noch nicht:';
$ec_lang['lpn_wtg_export_lost_quality']='Wasserqualität: die Analyse, die Reaktionen, die Quellen und die Tankdurchmischung.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Ein Energiepreismuster, das das Projekt nicht definiert.';
$ec_lang['lpn_wtg_export_lost_rules']='Regelbasierte Steuerungen, die nicht geschrieben werden (Regeln {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Steuerungen nach einem Knotendruck oder einer anderen Bedingung (Verbindungen {ids}). Jede wird als die festen Uhrzeiten geschrieben, zu denen der EPANET-Lauf die Verbindung geöffnet oder geschlossen hat.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Tankmischmodell (Tanks {ids}). Tanks werden als vollständig durchmischt geschrieben.';
$ec_lang['lpn_wtg_export_lost_positions']='Die wahren Kartenpositionen. Elemente werden in Fuß in einem einzigen Maßstab platziert, sodass die Zeichnung ihre Form behält, nicht aber ihre Lage.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Entnahmefaktor {value} als Einstellung. Jede Entnahme wird bereits damit multipliziert geschrieben.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Entnahmemodell {value} (druckgesteuerte Analyse). Es wird nicht geschrieben, sodass ein Lauf die Entnahmen wie angegeben verwendet.';
$ec_lang['lpn_wtg_export_lost_texts']='Text auf der Karte.';
$ec_lang['lpn_wtg_export_lost_backdrop']='Das Hintergrundbild.';
$ec_lang['lpn_wtg_export_t_layout']='Die Exportvorlage stimmt nicht mit der Struktur der Dateien überein, die dieser Export schreibt.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='Ventil {id} hat in diesem Projekt keine Verlustkennlinie.';
$ec_lang['lpn_wtg_export_t_vol_range']='Die Volumenkennlinie von Tank {id} deckt den Bereich der Wassertiefe des Tanks nicht ab.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Reservoir {id} nennt ein Druckhöhenmuster, das dieses Projekt nicht definiert.';
$ec_lang['lpn_wtg_export_t_vol_missing']='Tank {id} nennt eine Volumenkennlinie, die dieses Projekt nicht definiert.';
$ec_lang['lpn_wtg_export_t_asset_kind']='Element {id} ist von einer Art, die dieser Export nicht schreibt.';
$ec_lang['lpn_wtg_export_t_offline']='Der Export braucht beim ersten Mal eine Verbindung zu dieser Website, um seine Vorlage, die Datenbank-Engine und den EPANET-Löser zu laden. Prüfen Sie die Verbindung und versuchen Sie es erneut.';
$ec_lang['lpn_wtg_export_t_integrity']='Die Dateien haben nach dem Schreiben eine Integritätsprüfung nicht bestanden und wurden daher nicht zum Herunterladen angeboten.';
$ec_lang['lpn_wtg_export_no_empty']='Dieses Projekt hat keine Knoten, daher gibt es nichts zu exportieren.';
$ec_lang['lpn_wtg_export_no_units']='Dieses Netz kann nicht geschrieben werden: Seine Durchflusseinheit ist {unit}, und nur gpm wird geschrieben.';
$ec_lang['lpn_wtg_export_no_headloss']='Dieses Netz kann nicht geschrieben werden: Nur die Druckverlustformel nach Hazen-Williams wird geschrieben, und dieses Projekt verwendet {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Dieses Netz kann nicht geschrieben werden: Die Pumpen {ids} haben keine Druckhöhenkennlinie mit drei oder einem Punkt. Eine Pumpe mit Leistung oder eine Druckhöhenkennlinie mit einer anderen Punktzahl wird nicht geschrieben.';
$ec_lang['lpn_wtg_export_refused']='Dieses Projekt kann nicht als .wtg-Projekt geschrieben werden: {detail}';
$ec_lang['lpn_wtg_export_working']='Das .wtg-Projekt wird geschrieben…';
$ec_lang['lpn_wtg_export_failed']='Das .wtg-Projekt wurde nicht geschrieben: {detail}';
$ec_lang['lpn_wtg_export_exported']='{zip} exportiert, mit {wtg} und {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Entpacken Sie die .zip-Datei in einen Ordner und öffnen Sie dann die .wtg-Datei.';
$ec_lang['lpn_wtg_export_left_out']='Nicht geschrieben: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Diese Muster-IDs sind in dieser Datei an mehr als einer Stelle definiert. EPANET hängt die späteren Multiplikatoren an die ersten an, sodass jede ein einziges Muster ist, und diese Seite liest sie genauso. Jeder Eintrag nennt die Zeilen, in denen seine Multiplikatoren beginnen.';
$ec_lang['lpn_inp_drop_dup_curve']='Diese Kennlinien-IDs sind in dieser Datei an mehr als einer Stelle definiert. EPANET hängt die späteren Punkte an die ersten an, sodass jede eine einzige Kennlinie ist, und diese Seite liest sie genauso. Jeder Eintrag nennt die Zeilen, in denen seine Punkte beginnen.';
$ec_lang['lpn_inp_dup_pattern_entry']='Muster {id} (Zeilen {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Kennlinie {id} (Zeilen {lines})';
$ec_lang['lpn_inp_dup_and']=' und ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Diese Kommentare am Ende von Steuerungszeilen wurden nicht übernommen, weil diese Steuerungen nicht übernommen wurden. Jede Steuerung, die übernommen werden konnte, wurde übernommen.';
$ec_lang['lpn_inp_drop_quality_options']='Diese Datei nennt Optionen der EPANET-Wasserqualität: die Option Wasserqualität, die die Art der Wasserqualitätsanalyse angibt, und zwei Einstellungen, die zu einem chemischen Stoff gehören, Diffusivität und Qualitätstoleranz. Alle drei werden übernommen und verwendet. Wasseralter, Quellenverfolgung und eine Analyse eines chemischen Stoffes werden hier jeweils berechnet, und die beiden Einstellungen für den chemischen Stoff werden verwendet, wenn eine Analyse eines chemischen Stoffes berechnet wird. Alle werden zurückgeschrieben, wenn Sie eine EPANET-Datei speichern.';
$ec_lang['lpn_inpalt_lead']='Diese Datei ändert Werte in den folgenden Kategorien. Wählen Sie für jede Kategorie die Alternative, die ihre Werte erhält.';
$ec_lang['lpn_inpalt_base_note']='Jedes Szenario erbt die Alternative Basis, daher ändert ihre Wahl die Werte in jedem Szenario.';
$ec_lang['lpn_inpalt_heading']='Alternative für {category}';
$ec_lang['lpn_inpalt_own']='Eigene Alternative von {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, auch verwendet von {scenarios}';
$ec_lang['lpn_inpalt_more']='und weitere ({n})';
$ec_lang['lpn_inpalt_new']='Eine neue Alternative, Kind von {parent}';
$ec_lang['lpn_inpalt_name']='Name der neuen Alternative';
$ec_lang['lpn_inpalt_base']='Die Alternative Basis';
$ec_lang['lpn_inpalt_receipt']='Alternativen, die die Werte erhalten haben: {list}';
$ec_lang['lpn_inpalt_cancelled']='Es wurde nichts geändert.';
$ec_lang['lpn_settings_row_contour_show']='Konturdarstellung anzeigen';
$ec_lang['lpn_settings_viscosity']='Viskosität';
$ec_lang['lpn_settings_viscosity_tip']='EPANET liest einen Wert über 0,001 als Verhältnis zur Viskosität von Wasser bei 20 Grad Celsius und einen Wert von 0,001 oder weniger als die kinematische Viskosität selbst, in ft²/s bei US-Durchflusseinheiten und in m²/s bei SI-Durchflusseinheiten. Sie ändert das Ergebnis nur beim Verfahren nach Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='Legt die Knotenfarben nach dieser Eigenschaft fest. Die Konturdarstellung verwendet dieselbe Eigenschaft.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Legt die Farben der Knoten, der Konturdarstellung und ihrer Legende fest.';
$ec_lang['lpn_time_epanet_fallback']='Der EPANET-Löser konnte nicht geladen werden, daher hat der eingebaute Löser dieses Netz berechnet.';
$ec_lang['lpn_time_epanet_fallback_why']='Der eingebaute Löser hat dieses Netz berechnet, weil der EPANET-Löser nicht verwendet werden konnte. {reason}';
$ec_lang['lpn_settings_solver']='Löser';
$ec_lang['lpn_quality_diffusivity']='Diffusivität';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET liest einen Wert über 0,0001 als Verhältnis zur Diffusivität von Chlor in Wasser und einen Wert von 0,0001 oder weniger als die Diffusivität selbst, in ft²/s bei US-Durchflusseinheiten und in m²/s bei SI-Durchflusseinheiten. Leer verwendet den EPANET-Standardwert 1,0.';
$ec_lang['lpn_library_import_comments']='Mit den importierten Elementen kopierte Kommentarzeilen: {n}';
$ec_lang['lpn_library_import_comments_left']='Weggelassene Kommentarzeilen, weil das Element unter jeder übersprungen wurde oder nichts auf sie folgt: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Texte ({n}) in diesem Projekt enthalten ein Semikolon, und EPANET schneidet einen Text am ersten Semikolon ab. Jeder wird in der Datei vollständig geschrieben, und EPANET liest nur den Teil vor dem Semikolon.';
$ec_lang['lpn_library_comment_add']='Kommentar hinzufügen';
$ec_lang['lpn_library_comment']='Kommentar';
$ec_lang['lpn_library_move_top']='An den Anfang verschieben';
$ec_lang['lpn_library_move_bottom']='Ans Ende verschieben';
$ec_lang['lpn_library_move_group']='Das ausgewählte Element verschieben';
$ec_lang['lpn_library_move_tip']='Verschiebt das ausgewählte Element. Klicken Sie ein Element an, um es auszuwählen. Die Reihenfolge wird mit dem Projekt gespeichert.';
$ec_lang['lpn_library_move_tip_controls']='Wenn zwei Steuerungen dieselbe Verbindung zur selben Zeit ändern, wird die Steuerung angewendet, die näher am Ende der Liste steht.';
$ec_lang['lpn_library_move_tip_rules']='Wenn zwei Regeln widersprüchliche Aktionen für dieselbe Verbindung verlangen, wird die Regel mit der größeren PRIORITY-Zahl angewendet, und bei gleicher PRIORITY die Regel, die näher am Anfang der Liste steht.';
$ec_lang['lpn_library_move_tip_none']='Die Reihenfolge ändert keinen Lauf.';
$ec_lang['lpn_guide_lib_order_none']='Die Reihenfolge der Listen von Mustern, Kennlinien, Rohrarten und Formstücken ändert nie einen Lauf.';
$ec_lang['lpn_engine_native_used']='Mit dem eingebauten Löser berechnet.';
$ec_lang['lpn_engine_epanet_used']='Mit dem EPANET-Löser berechnet.';
$ec_lang['lpn_diag_rules_refused']='EPANET akzeptiert diese Regeln nicht. Eine Klausel in jeder ist für das Element, auf das sie sich bezieht, nicht gültig oder enthält einen Wert, der nicht gelesen werden kann. Korrigieren oder löschen Sie sie:';
$ec_lang['lpn_diag_control_refused']='EPANET akzeptiert die Steuerungen für diese Verbindungen nicht, weil eine Steuerung nicht auf ein Rückschlagventil wirken kann, eine numerische Einstellung ein Allzweckventil nicht steuern kann und die Einstellung eines Rohres oder einer Pumpe nicht negativ sein darf. Korrigieren oder löschen Sie die Steuerungen für:';
$ec_lang['lpn_diag_rule_step_refused']='Regeln brauchen einen hydraulischen Zeitschritt von mindestens 10 Sekunden. EPANET wertet Regeln mit einem Zehntel des hydraulischen Zeitschritts in ganzen Sekunden aus, und ein Ergebnis von 0 kann nicht laufen. Vergrößern Sie den hydraulischen Zeitschritt oder löschen Sie die Regeln.';
$ec_lang['lpn_diag_speed_pattern_refused']='Diese Pumpen verwenden ein Drehzahlmuster, das nicht existiert oder einen negativen Wert enthält. Ein Drehzahlmuster muss existieren und Werte von 0 oder mehr enthalten:';
$ec_lang['lpn_diag_tank_curve_refused']='Die Volumenkennlinien dieser Tanks können nicht verwendet werden. Eine Kennlinie braucht mindestens zwei Punkte, jede Wassertiefe größer als die vorige, und einen Bereich, der von der niedrigsten bis zur höchsten Wassertiefe des Tanks reicht:';
$ec_lang['lpn_diag_tank_levels_refused']='Die Anfangswassertiefe dieser Tanks liegt nicht zwischen der niedrigsten und der höchsten Wassertiefe:';
$ec_lang['lpn_diag_quality_refused']='EPANET akzeptiert diese Wasserqualitätseingabe nicht: einen Quellentyp, ein Quellenmuster oder ein Mischmodell, das nicht existiert, einen Qualitätszeitschritt von 0 Sekunden (ein hydraulischer Zeitschritt unter 10 Sekunden ohne angegebenen Qualitätszeitschritt) oder eine EPANET-MSX-Datei, die nicht gelesen werden kann. Korrigieren Sie diese:';
$ec_lang['lpn_diag_energy_refused']='EPANET akzeptiert diese Energieeingabe nicht: einen negativen Preis oder Leistungspreis, einen Wirkungsgrad von 0 oder weniger, ein Preismuster, das nicht existiert, oder eine Wirkungsgradkennlinie, deren Durchflüsse nicht zunehmen. Korrigieren Sie diese:';
$ec_lang['lpn_diag_builtin_stopped']='Der eingebaute Löser wurde angehalten, daher hat der Lauf keine Ergebnisse. Um dieses Netz mit dem EPANET-Löser zu berechnen, ändern Sie die Einstellung unter Einstellungen, Berechnung, Löser.';
$ec_lang['lpn_diag_builtin_stopped_at']='Der eingebaute Löser wurde bei {time} angehalten, daher hat der Lauf keine Ergebnisse. Um dieses Netz mit dem EPANET-Löser zu berechnen, ändern Sie die Einstellung unter Einstellungen, Berechnung, Löser.';
$ec_lang['lpn_diag_builtin_error']='Im eingebauten Löser ist ein Fehler aufgetreten: {message}';
$ec_lang['lpn_velocity_warn']='⚠ Die Geschwindigkeit in Rohr {id} beträgt {velocity} bei {time}, über dem Grenzwert.';
$ec_lang['lpn_velocity_warn_steady']='⚠ Die Geschwindigkeit in Rohr {id} beträgt {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Weitere Rohre über {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Grenzwert der Geschwindigkeitswarnung';
$ec_lang['lpn_settings_velocity_limit_tip']='Die Geschwindigkeit, über der ein Lauf das Rohr mit der höchsten Geschwindigkeit meldet und wie viele andere Rohre sie ebenfalls überschreiten. Leer verwendet den Standardwert. Null schaltet die Warnung aus.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET akzeptiert diese Grenzen der druckgesteuerten Entnahme nicht: Der erforderliche Druck muss den Mindestdruck um mindestens {limit} übersteigen.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='Virtuelles Rohr';
$ec_lang['lpn_tool_add_pumpplus']='Pumpe+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Fügt an einem Punkt eine Pumpe mit ihrem Oberstrom- und ihrem Unterstromknoten hinzu. Geben Sie einen Punkt auf der Karte an oder ein Rohr, das geteilt wird, um die Pumpe an der Trennstelle einzusetzen.';
$ec_lang['lpn_mode_add_pumpplus']='Modus: Pumpe+ hinzufügen. Geben Sie einen Punkt auf der Karte an, um eine Pumpe mit ihrem Oberstrom- und ihrem Unterstromknoten hinzuzufügen, oder ein Rohr, das geteilt wird, um die Pumpe an der Trennstelle einzusetzen. Drücken Sie Esc oder wechseln Sie zum Modus Auswählen, um den Vorgang zu beenden.';
$ec_lang['lpn_tool_add_valveplus']='Ventil+';
$ec_lang['lpn_tool_add_valveplus_tip']='Fügt an einem Punkt ein Ventil mit seinem Oberstrom- und seinem Unterstromknoten hinzu. Geben Sie einen Punkt auf der Karte an oder ein Rohr, das geteilt wird, um das Ventil an der Trennstelle einzusetzen.';
$ec_lang['lpn_mode_add_valveplus']='Modus: Ventil+ hinzufügen. Geben Sie einen Punkt auf der Karte an, um ein Ventil mit seinem Oberstrom- und seinem Unterstromknoten hinzuzufügen, oder ein Rohr, das geteilt wird, um das Ventil an der Trennstelle einzusetzen. Drücken Sie Esc oder wechseln Sie zum Modus Auswählen, um den Vorgang zu beenden.';
$ec_lang['lpn_tool_add_well']='Brunnen';
$ec_lang['lpn_tool_add_well_tip']='Fügt an einem Punkt einen Brunnen hinzu: sein Grundwasser-Reservoir, Absenkungsventil, Pumpenknoten, seine Pumpe und seinen Abgabeknoten. Geben Sie einen Punkt auf der Karte an oder ein Rohr, das geteilt wird, um den Brunnen an der Trennstelle einzusetzen. Beschreibung und Tag eines Brunnens sind die seines Abgabeknotens, des Entnahmeknotens mit derselben ID wie der Brunnen.';
$ec_lang['lpn_mode_add_well']='Modus: Brunnen hinzufügen. Geben Sie einen Punkt auf der Karte an, um einen Brunnen mit seinem Grundwasser-Reservoir, Absenkungsventil, Pumpenknoten, seiner Pumpe und seinem Abgabeknoten hinzuzufügen, oder ein Rohr, das geteilt wird, um den Brunnen an der Trennstelle einzusetzen. Drücken Sie Esc oder wechseln Sie zum Modus Auswählen, um den Vorgang zu beenden.';
$ec_lang['lpn_tool_add_welltank']='Brunnen mit Tank';
$ec_lang['lpn_tool_add_welltank_tip']='Fügt einen Brunnen mit Tank hinzu: einen Brunnen, ein T-Stück und einen Tank, jeweils an einem von Ihnen angegebenen Punkt und durch Rohre verbunden. Die Pumpe des Brunnens kann über den Tankfüllstand gesteuert werden. Geben Sie zuerst den Brunnen an, auf der Karte oder an einem Rohr, das geteilt wird, dann das T-Stück und dann den Tank. Beschreibung und Tag eines Brunnens sind die seines Abgabeknotens, des Entnahmeknotens mit derselben ID wie der Brunnen.';
$ec_lang['lpn_mode_add_welltank']='Modus: Brunnen mit Tank hinzufügen. Geben Sie einen Punkt auf der Karte für den Brunnen an oder ein Rohr, das geteilt wird, um den Brunnen an der Trennstelle einzusetzen. Geben Sie dann das T-Stück und den Tank an. Drücken Sie Esc oder wechseln Sie zum Modus Auswählen, um den Vorgang zu beenden.';
$ec_lang['lpn_tool_add_welltankp']='Brunnen mit Druckbehälter';
$ec_lang['lpn_tool_add_welltankp_tip']='Fügt einen Brunnen mit Druckbehälter hinzu: einen Brunnen, ein T-Stück und einen Membrandruckbehälter, jeweils an einem von Ihnen angegebenen Punkt und durch Rohre verbunden. Der Behälter steht auf dem Boden in der Höhe des Brunnens. Geben Sie die Einschalt- und Ausschaltdrücke der Pumpe, den Druck im leeren Zustand und das Behältervolumen an. Der Brunnen erzeugt die Volumenkennlinie des Behälters nach dem Gesetz von Boyle und die Pumpensteuerung aus den Drücken.';
$ec_lang['lpn_mode_add_welltankp']='Modus: Brunnen mit Druckbehälter hinzufügen. Geben Sie einen Punkt auf der Karte für den Brunnen an oder ein Rohr, das geteilt wird, um den Brunnen an der Trennstelle einzusetzen. Geben Sie dann das T-Stück und den Behälter an. Drücken Sie Esc oder wechseln Sie zum Modus Auswählen, um den Vorgang zu beenden.';
$ec_lang['lpn_welltankp_tank_prompt']='Geben Sie nun den Druckbehälter an: einen Punkt auf der Karte. Drücken Sie Esc, um nur mit dem Brunnen und seinem T-Stück abzuschließen.';
$ec_lang['lpn_welltankp_tank_refused']='Ein Druckbehälter wird neu erzeugt. Geben Sie einen Punkt auf der Karte an, nicht einen vorhandenen Tank.';
$ec_lang['lpn_welltank_tee_prompt']='Geben Sie nun das T-Stück an: einen Entnahmeknoten, einen Punkt auf einem Rohr oder den Punkt des Brunnens selbst. Drücken Sie Esc, um nur mit dem Brunnen abzuschließen.';
$ec_lang['lpn_welltank_tank_prompt']='Geben Sie nun den Tank an: einen Tank oder einen Punkt auf der Karte. Drücken Sie Esc, um nur mit dem Brunnen und seinem T-Stück abzuschließen.';
$ec_lang['lpn_welltank_tee_refused']='Das T-Stück muss ein Entnahmeknoten sein, der nicht zu einer anderen Baugruppe gehört. Geben Sie das T-Stück erneut an.';
$ec_lang['lpn_welltank_tank_refused']='Der Tank muss ein Tank sein, der nicht zu einer anderen Baugruppe gehört. Geben Sie den Tank erneut an.';
$ec_lang['lpn_field_well_static']='Höhe des Ruhewasserspiegels';
$ec_lang['lpn_field_well_static_tip']='Höhe des Ruhewasserspiegels, der Grundwasseroberfläche bei ausgeschalteter Pumpe. Das Grundwasser-Reservoir und der Pumpenknoten liegen auf dieser Höhe.';
$ec_lang['lpn_well_identity_tip']='Beschreibung und Tag eines Brunnens sind die seines Abgabeknotens, des Entnahmeknotens mit derselben ID wie der Brunnen.';
$ec_lang['lpn_well_drawdown_valve']='Absenkungsventil';
$ec_lang['lpn_well_drawdown_curve']='Absenkungskennlinie';
$ec_lang['lpn_well_drawdown_curve_tip']='Die Kennlinie in der Box Bibliotheken, die die Absenkung unter der Höhe des Ruhewasserspiegels bei jeder Förderrate angibt. Sie ist eine Druckverlust-Kennlinie und enthält den Punkt 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='Die Kennlinie in der Box Bibliotheken, die die Druckhöhe angibt, die die Pumpe bei jedem Durchfluss zufügt, gemessen ab dem Pumpwasserspiegel (Höhe des Ruhewasserspiegels abzüglich der Absenkung). Mehrere Pumpen können dieselbe Kennlinie verwenden; eine Änderung dort wirkt sich auf alle aus.';
$ec_lang['lpn_assembly_explode_well_tip']='Zerlegt dies in Reservoir, Absenkungsventil, Ventil-/Pumpenknoten, Pumpe und Abgabeknoten, die als gewöhnliche Elemente im Netz bleiben.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Zerlegt dies in Reservoir, Absenkungsventil, Ventil-/Pumpenknoten, Pumpe, T-Stück-/Verbindungsknoten, virtuelles Rohr und Tank, die als gewöhnliche Elemente im Netz bleiben.';
$ec_lang['lpn_tool_cycle_to']='Erneut drücken, um zu {forms} zu wechseln.';
$ec_lang['lpn_assembly_up_head']='Druckhöhe oberstrom';
$ec_lang['lpn_assembly_down_head']='Druckhöhe unterstrom';
$ec_lang['lpn_assembly_explode']='Zerlegen';
$ec_lang['lpn_assembly_explode_tip']='Zerlegt dies in seine beiden Knoten und seine Pumpe, die als gewöhnliche Elemente im Netz bleiben.';
$ec_lang['lpn_assembly_explode_valve_tip']='Zerlegt dies in seine beiden Knoten und sein Ventil, die als gewöhnliche Elemente im Netz bleiben.';
$ec_lang['lpn_tool_add_virtual_tip']='Verbindet zwei Knoten mit einem virtuellen Rohr, das keine Länge, kein Volumen, keine Geschwindigkeit und keinen Druckverlust hat. Wählen Sie einen Anfangsknoten und dann einen Endknoten aus.';
$ec_lang['lpn_mode_add_virtual']='Modus: Virtuelles Rohr hinzufügen. Wählen Sie einen Anfangsknoten und dann einen Endknoten aus, um sie mit einem Rohr zu verbinden, das keine Länge, kein Volumen, keine Geschwindigkeit und keinen Druckverlust hat. Geben Sie Punkte im freien Raum dazwischen an, um die Linie zu biegen, oder drücken Sie Esc, um neu zu beginnen. Wechseln Sie zum Modus Auswählen, um Elemente, Beschriftungen und Texte zu ändern oder zu verschieben.';
$ec_lang['lpn_field_virtual_tip']='Ein virtuelles Rohr hat die Länge, das Volumen, die Fließzeit, die Geschwindigkeit und den Druckverlust null. Durchmesser, Rauheit, Einzelverlust und Länge unten werden nicht verwendet. Ist die Auswahl aufgehoben, ist es wieder ein gewöhnliches Rohr.';
$ec_lang['lpn_field_virtual_length0']='Virtuelles Rohr (Länge = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Aktualisierte Zeilen ({updated}). Dem Netz hinzugefügte Zeilen ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Aktualisierte Zeilen ({updated}). Dem Netz hinzugefügte Zeilen ({created}). Nicht geänderte Zellen ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Zeilen in dieser Einfügung ({n}). Zeilen, deren ID bereits in der Tabelle vorhanden ist ({old}): Einfügen ersetzt die Werte in diesen Zeilen. Zeilen mit neuer ID ({new}): Einfügen fügt sie unten an die Tabelle an. Klicken Sie auf Einfügen, um beides auszuführen. Klicken Sie auf Abbrechen, um nichts zu ändern.';
$ec_lang['lpn_pane_paste_cols_past']='Spalten über das Tabellenende hinaus ({n}) wurden nicht eingefügt.';
$ec_lang['lpn_pane_paste_rows_past']='Zeilen über das Tabellenende hinaus ({n}) wurden nicht eingefügt.';
$ec_lang['lpn_field_dem_follow']='DEM folgen';
$ec_lang['lpn_field_dem_follow_tip']='Ist die Option angehakt, wird die Geländehöhe aus dem Mapbox-DEM aktualisiert, wenn der Knoten platziert oder verschoben wird, und bei jedem Öffnen des Projekts. Das Eingeben einer Höhe hebt die Markierung von DEM folgen auf.';
$ec_lang['lpn_field_tank_initvol']='Anfangsvolumen';
$ec_lang['lpn_popup_pressure_tank']='Druckbehälter {id}';
$ec_lang['lpn_guide_lib_cset_term']='Steuerungssätze';
$ec_lang['lpn_guide_lib_cset_def']='<p>Die Steuerungen und Regeln eines Projekts werden in Steuerungssätzen geführt. Jedes Projekt beginnt mit einem Satz, dem ersten Satz. Oben in <strong>Steuerungen</strong> und in <strong>Regeln</strong> wählt die Zeile <strong>Steuerungssatz</strong> den angezeigten und bearbeiteten Satz. Klicken Sie auf <strong>Neuer Satz</strong> für einen leeren Satz oder auf <strong>Satz kopieren</strong> für eine Kopie des angezeigten Satzes; so entsteht ein anderes Betriebsregime. <strong>Satz umbenennen</strong> und <strong>Satz löschen</strong> wirken auf den angezeigten Satz. Der erste Satz kann umbenannt, aber nicht gelöscht werden.</p><p>Eine Ein- und Ausschaltsteuerung der Pumpe, die ein <strong>Brunnen</strong> schreibt, gehört zum Netz, gilt daher in jedem Satz und wird in jedem schreibgeschützt aufgelistet. Welchen Satz ein Lauf verwendet, bestimmt die Einstellung <strong>Steuerungssatz</strong> unter <strong>Einstellungen</strong>, <strong>Hydraulik</strong>. Ein Szenario kann einen eigenen angeben, wie jede Einstellung, und die <strong>Überschreibungsverwaltung</strong> listet ihn auf. Ein Szenario, das keinen angibt, verwendet den Satz des Szenarios, von dem es erbt, und Basis verwendet den ersten Satz, sofern es keinen anderen angibt. Das Löschen eines Satzes entfernt ihn aus jedem Szenario, das ihn angegeben hat. Eine .inp-Datei enthält einen Satz Steuerungen; daher schreibt der Export den Satz, den das geöffnete Szenario verwendet, und der Import einer .inp-Datei legt ihre Steuerungen im ersten Satz ab.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Virtuelle Rohre';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Ein virtuelles Rohr hat die Länge, das Volumen, die Fließzeit, die Geschwindigkeit und den Druckverlust null. Ein Rohr ist virtuell, wenn sein Feld <strong>Virtuelles Rohr</strong> angehakt ist oder seine <strong>Länge</strong> 0 beträgt. <strong>Eigenschaften</strong> zeigt dann <strong>Virtuelles Rohr (Länge = 0)</strong>. Der integrierte Löser behandelt es als direkte Verbindung und meldet seine Geschwindigkeit als 0. EPANET lehnt ein Rohr der Länge 0 ab, daher erhalten EPANET und eine exportierte .inp-Datei einen Ersatz von 0,01 m Länge, doppelt so weit wie das größte gewöhnliche Rohr im Projekt (1000 mm, wenn es keines gibt), mit einem Hinweis ;VIRTUAL:, der es hier wieder als virtuelles Rohr öffnet. Reines EPANET liest den Ersatz als kurzes, weites Rohr.</p>';
$ec_lang['lpn_units_convert_q']='Eingaben von {old} in {new} umrechnen?';
$ec_lang['lpn_units_keep']='Beibehalten';
$ec_lang['lpn_units_convert_note']='Umrechnen schreibt jede Zahl in der neuen Einheit um, gerundet auf die angegebenen Dezimalstellen; leer bedeutet keine Rundung. Beibehalten lässt jede Zahl, wie sie eingegeben wurde, und liest sie in der neuen Einheit. Rückgängig stellt eine Umrechnung wieder her.';
$ec_lang['lpn_units_convert_drawn']='Rohrlängen, Tankdurchmesser und der Wandkoeffizient bleiben, wie eingegeben, weil die Zeichnung in der Längeneinheit vorliegt. Die Schaltfläche Beibehalten liest diese Zahlen in der neuen Einheit. Um sie zusammen mit der Zeichnung umzurechnen, wählen Sie Datei, Konvertieren als.';
$ec_lang['lpn_units_length_stayed']='Die Längeneinheit blieb {unit}.';
$ec_lang['lpn_field_pump_power']='Pumpenleistung';
$ec_lang['lpn_units_scn_settings']='In Szenarien überschriebene Einstellungen';
$ec_lang['lpn_units_zero_warn']='⚠ Werte, die in 0 umgerechnet würden: {n}.';
$ec_lang['lpn_morph_exploded']='Typ ändern hat {ids} in gewöhnliche Elemente zerlegt, wie es Zerlegen tut. Rückgängig stellt sie wieder her.';
$ec_lang['lpn_assembly_exploded']='{id} in gewöhnliche Elemente zerlegt. Rückgängig stellt sie wieder her.';
$ec_lang['lpn_assembly_deleted']='{id} mit {parts} gelöscht. Rückgängig stellt es wieder her.';
$ec_lang['lpn_edit_reverse']='Richtung umkehren';
$ec_lang['lpn_reverse_off_tip']='Wählen Sie zuerst ein Rohr, eine Pumpe oder ein Ventil aus.';
$ec_lang['lpn_reverse_none']='Wählen Sie zuerst mindestens ein Rohr, eine Pumpe oder ein Ventil aus.';
$ec_lang['lpn_reverse_done']='Umgekehrte Verbindungen: {n}.';
$ec_lang['lpn_reverse_cv']='Rückschlagventile lassen den Durchfluss jetzt in die andere Richtung durch: {n}.';
$ec_lang['lpn_reverse_skipped']='Nicht umgekehrt: {n} (Teil von Pumpe+, Ventil+ oder Brunnen).';
$ec_lang['lpn_pick_chooser_label']='Eines der Elemente hier auswählen';
$ec_lang['lpn_paste_skip_pattern']='Nicht eingefügt: {n} (das Muster ist nicht in diesem Projekt vorhanden).';
$ec_lang['lpn_pgraph_which']='Welches Teilelement grafisch darstellen?';
$ec_lang['lpn_wtg_export_lost_scenario']='Das Szenario {ids} wird nicht geschrieben: {value}';
$ec_lang['lpn_wtg_export_scn_root']='es ist eine eigene Basis, und nur Kinder von Basis werden geschrieben.';
$ec_lang['lpn_wtg_export_scn_nested']='nur Kinder von Basis werden geschrieben.';
$ec_lang['lpn_wtg_export_scn_switching']='seine Pumpen und Steuerungen schalten zu anderen Zeiten als in Basis, und die Datei gibt nur den Schaltplan von Basis an.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Hinzugefügte oder entfernte Elemente';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Die Anzahl der Entnahmen oder ein Entnahmemuster';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Höhe an einer Pumpe oder einem Ventil';
$ec_lang['lpn_wtg_export_scn_what_file']='Projekteinstellungen';
$ec_lang['lpn_wtg_export_scn_what_other']='Andere Eigenschaften';
$ec_lang['lpn_wtg_export_scn_unreadable']='sein Netz konnte nicht gelesen werden.';
$ec_lang['lpn_wtg_export_scn_name']='sein Name wird in der Datei bereits von einem Szenario oder einer Alternative verwendet.';
$ec_lang['lpn_wtg_export_scn_layout']='die Vorlagendatei hat keine Zeilen, die es kopieren könnte, daher gibt es keine Stelle, an die es geschrieben werden kann.';
$ec_lang['lpn_wtg_export_scn_unsupported']='es unterscheidet sich von Basis in Eigenschaften, die dieser Export nicht schreibt: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Ein Szenario wird nur geschrieben, wenn es sich von Basis im Rohrdurchmesser, in der Rohrrauheit, in der Höhe eines Entnahmeknotens oder in der Entnahme eines Entnahmeknotens unterscheidet.';
$ec_lang['lpn_wtg_export_scn_autolength']='es ändert die Höhe eines Entnahmeknotens, und die Längen der Rohre, die der Zeichnung folgen ({value}), ändern sich mit ihr. Geben Sie diese Längen ein, um dieses Szenario zu schreiben.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Länge der Rohre, die der Zeichnung folgen';
$ec_lang['lpn_wtg_export_holds_children']='Sie enthält das Szenario Basis und, als Kinder von Basis, Szenarien ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Die Datei gruppiert diese Pumpen mit nicht vorhandenen Knoten, daher wurde die Gruppe nicht wiederhergestellt. Die übrigen Knoten und Pumpen wurden als einfache Elemente übernommen.';
$ec_lang['lpn_inp_drop_assembly_id']='Diese Gruppen haben dieselbe ID wie eine andere Gruppe, daher wurden sie nicht wiederhergestellt. Ihre Knoten und Verbindungen wurden als einfache Elemente übernommen.';
$ec_lang['lpn_inp_drop_assembly_kind']='Diese Gruppen verweisen auf ein Element, das nicht die Art ist, die die Gruppe braucht, etwa eine Pumpe, die keine Pumpe ist, oder ein Tank, der kein Tank ist, daher wurden sie nicht wiederhergestellt. Ihre Knoten und Verbindungen bleiben als einfache Elemente erhalten.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Diese ;ASSEMBLY-Zeilen haben keine Form, die diese Seite schreibt, daher wurde aus ihnen keine Gruppe wiederhergestellt.';
$ec_lang['lpn_inp_drop_well_tank']='Dies sind Brunnen mit Tank an einem Punkt, eine Form, die diese Seite nicht mehr zeichnet. Ihr Reservoir, Absenkungsventil, ihre Pumpe, ihr T-Stück, virtuelles Rohr und ihr Tank bleiben als gewöhnliche Elemente erhalten, ihre Pumpensteuerungen als gewöhnliche Steuerungen.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='Die Option Pattern dieser Datei verweist auf ein Muster, das die Datei nicht definiert. EPANET wendet auf eine Entnahme ohne Angabe kein Muster an, daher sind diese Entnahmen konstant, und diese Seite verfährt ebenso.';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox-DEM, mit DEM folgen';
$ec_lang['lpn_follow_kept']='Das Mapbox-DEM wurde für diese Knoten nicht gelesen; sie behalten ihre Höhe: {ids}.';
$ec_lang['lpn_follow_unavailable']='DEM folgen erfordert ein geografisches Projekt und das Mapbox-DEM, das hier nicht verfügbar ist.';
$ec_lang['lpn_follow_opened']='Durch DEM folgen aus dem Mapbox-DEM aktualisierte Höhen: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Überschriften mit abweichenden Einheiten: {cols}. Die Zahlen wurden wie eingegeben übernommen, in den Einheiten dieses Projekts.';
$ec_lang['lpn_pane_paste_refs_unknown']='Muster, die nicht in diesem Projekt vorhanden sind: {ids}. Diese Zellen blieben unverändert.';
$ec_lang['lpn_settings_control_set']='Steuerungssatz';
$ec_lang['lpn_settings_control_set_tip']='Die Steuerungen und Regeln, die dieses Szenario ausführt. Steuerungssätze werden unter Bibliotheken, Steuerungen angelegt.';
$ec_lang['lpn_ctlset_new']='Neuer Satz';
$ec_lang['lpn_ctlset_new_tip']='Einen leeren Steuerungssatz anlegen.';
$ec_lang['lpn_ctlset_new_prompt']='Name des neuen Steuerungssatzes.';
$ec_lang['lpn_ctlset_copy']='Satz kopieren';
$ec_lang['lpn_ctlset_copy_tip']='Eine Kopie des angezeigten Steuerungssatzes anlegen, um ihn abzuwandeln.';
$ec_lang['lpn_ctlset_copy_prompt']='Name der Kopie des Steuerungssatzes {name}.';
$ec_lang['lpn_ctlset_rename']='Satz umbenennen';
$ec_lang['lpn_ctlset_rename_tip']='Den Namen des angezeigten Steuerungssatzes ändern. Szenarien, die ihn verwenden, übernehmen den neuen Namen.';
$ec_lang['lpn_ctlset_rename_prompt']='Neuer Name für den Steuerungssatz {name}.';
$ec_lang['lpn_ctlset_delete']='Satz löschen';
$ec_lang['lpn_ctlset_delete_tip']='Den angezeigten Steuerungssatz mit seinen Steuerungen und Regeln löschen.';
$ec_lang['lpn_ctlset_delete_first_tip']='Der erste Steuerungssatz kann nicht gelöscht werden. Sein Name kann geändert werden.';
$ec_lang['lpn_ctlset_delete_confirm']='Den Steuerungssatz {name} und die Zeilen mit Steuerungen und Regeln löschen, die er enthält ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Diese Szenarien geben ihn an und verwenden stattdessen den Satz, den sie erben: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Ein Steuerungssatz braucht einen Namen.';
$ec_lang['lpn_ctlset_name_taken']='Ein Steuerungssatz mit dem Namen {name} ist bereits vorhanden.';
$ec_lang['lpn_ctlset_import']='Andere Steuerungssätze';
$ec_lang['lpn_ctlset_import_renamed']='Umbenannt, weil dieses Projekt bereits einen Satz mit demselben Namen hat: {names}.';
$ec_lang['lpn_ctlset_runs_note']='Das geöffnete Szenario verwendet {name}, nicht den angezeigten Satz.';
$ec_lang['lpn_ctlset_load_renamed']='Diese Steuerungssätze hatten denselben Namen wie ein anderer Satz und wurden daher umbenannt: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Es gibt keinen Steuerungssatz mit dem Namen {name}. Der ausgeführte Satz ist {used}.';
$ec_lang['lpn_ctlset_import_made']='Der erste Steuerungssatz in der Datei heißt {name}. Dieses Projekt hat keinen Satz mit diesem Namen, daher wurde er als neuer Satz importiert.';
$ec_lang['lpn_field_pump_power_kw']='Leistung (kW)';
$ec_lang['lpn_field_pump_power_hp']='Leistung (hp)';
$ec_lang['lpn_field_pump_power_tip']='Die konstante Leistung, die die Pumpe bei jedem Durchfluss an das Wasser abgibt (die Einstellung POWER von EPANET für eine Pumpe). Pferdestärken (hp) bei US-Durchflusseinheiten, sonst Kilowatt. Eine Pumpe gibt eine Leistung oder eine Pumpenkennlinie an; die Eingabe der einen löscht die andere.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Diese Pumpen geben eine Leistung an, die keine Zahl über null ist. EPANET lehnt eine solche Datei ab. Der Text wurde so beibehalten, wie er geschrieben war, und die Pumpen werden bei der Berechnung des Netzes abgelehnt, bis Sie eine Leistung oder eine Pumpenkennlinie angeben.';
$ec_lang['lpn_diag_pump_power_invalid']='Die Leistung dieser Pumpen ist keine Zahl über null. Geben Sie eine Leistung über null an oder wählen Sie eine Pumpenkennlinie:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Diese Pumpen geben sowohl eine Leistung als auch eine Pumpenkennlinie an. Wie in EPANET wurde die zuletzt angegebene beibehalten und die andere weggelassen.';
$ec_lang['lpn_crit_nosupply']='Ohne Versorgung';
$ec_lang['lpn_diag_well_no_curve']='Diese Brunnen brauchen eine Absenkungskennlinie und eine Pumpenkennlinie. Wählen Sie beide im Feld Eigenschaften jedes Brunnens:';
$ec_lang['lpn_diag_well_levels']='Diese Brunnen brauchen einen Einschaltpegel der Pumpe unterhalb des Ausschaltpegels, beide zwischen der kleinsten und der größten Tiefe des Tanks. Korrigieren Sie sie im Feld Eigenschaften jedes Brunnens:';
$ec_lang['lpn_field_well_pump_on']='Pumpe ein unter';
$ec_lang['lpn_field_well_pump_on_tip']='Tanktiefe, unter der die Pumpe startet. Lassen Sie beide leer, wenn keine automatische Steuerung gelten soll. Der Brunnen schreibt diese und die Ausschalttiefe als zwei Steuerungen an der Pumpe, die im Feld Bibliotheken unter Steuerungen angezeigt werden.';
$ec_lang['lpn_field_well_pump_off']='Pumpe aus über';
$ec_lang['lpn_field_well_pump_off_tip']='Tanktiefe, über der die Pumpe stoppt. Sie muss größer sein als die Einschalttiefe, und beide müssen zwischen der kleinsten und der größten Tiefe des Tanks liegen.';
$ec_lang['lpn_field_well_pt_on_tip']='Überdruck, unter dem die Pumpe startet. Er wird als Druckhöhe (der Füllstand des Tanks) in einer Pumpensteuerung im Feld Bibliotheken unter Steuerungen gespeichert.';
$ec_lang['lpn_field_well_pt_off_tip']='Überdruck, über dem die Pumpe stoppt. Er muss größer sein als der Einschaltdruck der Pumpe.';
$ec_lang['lpn_field_well_pt_empty']='Druck im leeren Zustand';
$ec_lang['lpn_field_well_pt_empty_tip']='Überdruck der Luftfüllung, wenn der Tank kein Wasser enthält, der Vordruck. Leer lassen für 2 psi unter dem Einschaltdruck der Pumpe.';
$ec_lang['lpn_field_well_pt_volume']='Gesamtvolumen des Tanks';
$ec_lang['lpn_field_well_pt_volume_tip']='Gesamtvolumen des Tanks, Wasser und Luft zusammen. Die anfängliche Tankgröße beträgt 20 Gallonen (2,7 Kubikfuß) oder 76 Liter (0,076 Kubikmeter), eine übliche Größe für ein Einfamilienhaus. Der Brunnen schreibt die Volumenkennlinie des Tanks aus diesem Volumen, den Drücken und dem Gesetz von Boyle-Mariotte, wobei der atmosphärische Druck mit 14,7 psi angesetzt wird.';
$ec_lang['lpn_field_well_pt_on_head']='Einschaltdruckhöhe der Pumpe';
$ec_lang['lpn_field_well_pt_off_head']='Ausschaltdruckhöhe der Pumpe';
$ec_lang['lpn_field_well_pt_head_tip']='Der Einschalt- oder Ausschaltdruck der Pumpe als Wassersäule. Sie ist der Füllstand des Tanks, der die Pumpensteuerungen auslöst.';
$ec_lang['lpn_tank_associated']='Gehört zu Brunnen {id}. Ändern Sie Volumen und Steuerungseigenschaften dort.';
$ec_lang['lpn_diag_demand_pattern_refused']='Diese Entnahmeknoten verweisen auf ein Entnahmemuster, das nicht vorhanden ist. Wählen Sie im Feld Eigenschaften jedes Knotens ein Muster aus der Bibliothek oder löschen Sie das Muster:';
