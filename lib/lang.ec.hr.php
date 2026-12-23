<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='udio';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/s';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% uspon/horizontala';
$ec_lang['u_grade']='uspon/horizontala';
$ec_lang['u_in2']='sq. in.';
$ec_lang['u_inh2o']='in H2O';
$ec_lang['u_in']='in';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='L/s';
$ec_lang['u_m2']='m^2';
$ec_lang['u_m3ps']='m^3/s';
$ec_lang['u_mgd']='MGD';
$ec_lang['u_imgd']='IMGD';
$ec_lang['u_afd']='ac-ft/d';
$ec_lang['u_lpm']='L/min';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='m^3/d';
$ec_lang['u_mh2o']='m H2O';
$ec_lang['u_mld']='ML/d';
$ec_lang['u_m']='m';
$ec_lang['u_mm2']='mm^2';
$ec_lang['u_mmh2o']='mm H2O';
$ec_lang['u_mm']='mm';
$ec_lang['u_mps']='m/s';
$ec_lang['u_npm2']='N/m^2';
$ec_lang['u_pa']='Pa';
$ec_lang['u_psf']='psf';
$ec_lang['u_psi']='psi';
$ec_lang['u_bar']='bar';
$ec_lang['u_kgfcm2']='kgf/cm^2';
$ec_lang['u_s']='s';
$ec_lang['u_hr']='h';
$ec_lang['u_day']='dan';
$ec_lang['u_lph']='L/hr';
$ec_lang['u_gph']='gal/hr';
$ec_lang['u_mmph']='mm/hr';
$ec_lang['u_inph']='in/hr';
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
$ec_lang['menu_brand']='HawsEDC Kalkulatori';
$ec_lang['menu_main_hydraulics']='Hidraulika';
$ec_lang['menu_help']='Pomoć';
$ec_lang['menu_libre']='Slobodni softver';
$ec_lang['template_welcome']='Ostavite strahove na ulazu; ovdje se govori ljubav. Ne kvarite sve. Uživajte u <a target="_blank" href="https://hawsedc.com/download.php">besplatnim HawsEDC AutoCAD alatima</a> također.';
$ec_lang['template_feedback']='Možete li predložiti bolju formulaciju ovog teksta ili nešto drugo? Želite li pomoći ili naučiti izrađivati ovakve alate? Javite mi se.';
$ec_lang['template_printable_title']='Naslov za ispis';
$ec_lang['template_printable_subtitle']='Podnaslov za ispis';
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
$ec_lang['consent_body']='Smijemo li u ovaj preglednik spremiti nasumični kod kako vas ne bismo ponovno brojili? Kod se stvara na licu mjesta, ne govori ništa o vama ni o vašem uređaju i ne bilježi ništa što unesete.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Riješi ovu mrežu u svakom hidrauličkom vremenskom koraku.';
$ec_lang['consent_accept']='Prihvati ovo';
$ec_lang['consent_accept_all']='Prihvati uvijek';
$ec_lang['consent_decline']='Odbij uvijek';
$ec_lang['consent_current_granted']='Dopustili ste ovo. Ovaj preglednik čuva nasumični kod kako bismo ga mogli izbrojati.';
$ec_lang['consent_current_denied']='Odbili ste ovo. Ne pohranjujemo ništa za ograničavanje bilježenja za ovaj profil preglednika.';
$ec_lang['consent_region_label']='Vaš izbor o kodu za brojenje.';
$ec_lang['consent_settings_link']='Postavke kolačića';
$ec_lang['privacy_link']='Obavijest o privatnosti';
$ec_lang['terms_link']='Uvjeti korištenja';
$ec_lang['index_main_title']='Besplatni online inženjerski kalkulatori';
$ec_lang['index_meta_desc_plain']='Besplatni hidrotehnički kalkulatori za cijevi, kanale, preljeve i navodnjavanje. Rade u vašem pregledniku, funkcioniraju bez interneta i dostupni su na 27 jezika.';
$ec_lang['calc_set_units']='Postavi jedinice:';
$ec_lang['calc_set_units_tip']='Postavlja jedinicu svakog polja odjednom. Nedestruktivno: brojevi koje ste upisali ostaju točno onakvi kakvi jesu, a svaki se sada čita u novoj jedinici. 6 ostaje 6, ali sada znači 6 inča umjesto 6 milimetara.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Vrati zadane vrijednosti';
$ec_lang['calc_defaults_confirm']='Resetiraj kalkulator na izvorne zadane vrijednosti?';
$ec_lang['points_data_note']='(ili Kopiraj/Zalijepi pomoću područja podataka)';
$ec_lang['points_data_heading']='Podaci kalkulatora<br />(za format upotrijebite Kopiraj)';
$ec_lang['points_data_points_heading']='Podaci o točkama<br />(za format upotrijebite Kopiraj)';
$ec_lang['points_data_copy']='Kopiraj';
$ec_lang['points_data_paste']='Zalijepi';
$ec_lang['points_data_msg_line']='Ništa nije zalijepljeno. Redak {n} nije moguće pročitati kao stacionažu i kotu.';
$ec_lang['points_data_msg_none']='Ništa nije zalijepljeno. Nisu pronađeni parovi stacionaže i kote.';
$ec_lang['calc_inputs']='Unosi';
$ec_lang['calc_results']='Rezultati';
$ec_lang['view_hide_line']='Sakrij ovaj redak';
$ec_lang['view_printable']='Verzija za ispis (osvježite stranicu za povratak)';
$ec_lang['ec_name_label']='Spremi ovaj izračun:';
$ec_lang['ec_name_placeholder']='Naziv';
$ec_lang['ec_name_tip']='Sprema ove unesene vrijednosti u URL za zabilješke, preuzimanje iz povijesti i zajedničko korištenje';
$ec_lang['calc_copy_link']='Kopiraj poveznicu';
$ec_lang['ec_related_calcs']='Povezani kalkulatori:';
$ec_lang['calc_copy_link_done']='Kopirano!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Darcy-Weisbach gubitak tlačne visine u cijevi';
$ec_lang['dw_main_title']='Besplatni online kalkulator Darcy-Weisbach gubitka tlačne visine u cijevi';
$ec_lang['dw_main_desc']='Darcy-Weisbach gubitak tlačne visine u cijevi pri zadanom promjeru, hrapavosti i protoku';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Apsolutna visina hrapavosti, e, stijenke cijevi. Tipične vrijednosti: čelik (novi) 0,046 mm, čelik (rabljeni) 0,15 mm, HDPE 0,003 mm, PVC/uPVC 0,0015 mm, beton 0,3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s za čistu vodu pri 20°C">Kinematička viskoznost, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Kinematička viskoznost, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s za čistu vodu pri 20°C';
$ec_lang['dw_reynolds_number']='Reynoldsov broj, Re';
$ec_lang['dw_flow_regime']='Režim tečenja';
$ec_lang['dw_regime_laminar']='laminarno';
$ec_lang['dw_regime_transitional']='prijelazno';
$ec_lang['dw_regime_turbulent']='turbulentno';
$ec_lang['dw_friction_factor_method']='Metoda faktora trenja';
$ec_lang['dw_friction_factor']='Faktor trenja, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Hazen-Williams gubitak tlačne visine u cijevi';
$ec_lang['hw_main_title']='Besplatni online kalkulator Hazen-Williams gubitka tlačne visine u cijevi';
$ec_lang['hw_main_desc']='Hazen-Williams gubitak tlačne visine u cijevi pri zadanom promjeru, Hazen-Williams koeficijentu C i protoku';
$ec_lang['hw_hgl_1']='Nizvodni HGL';
$ec_lang['hw_hgl_2']='Uzvodni HGL';
$ec_lang['hw_elev_up']='Uzvodna kota';
$ec_lang['hw_pressure_up']='Uzvodni tlak';
$ec_lang['hw_elev_down']='Nizvodna kota';
$ec_lang['hw_pressure_down']='Nizvodni tlak';
$ec_lang['hw_pressure_check']='Provjera tlaka';
$ec_lang['hw_pressure_ok_short']='Pozitivan tlak';
$ec_lang['hw_pressure_neg_short']='Negativan tlak';
$ec_lang['hw_pressure_neg']='Nizvodni tlak je ispod nule. Hidraulička linija (HGL) pada ispod cijevi, pa cijev ne bi tekla puna i ovaj rezultat možda nije valjan.';
$ec_lang['hw_roughness']='Hazen-Williams koeficijent, C';
$ec_lang['hw_note_1']='<dl><dt>Ovaj kalkulator ne modelira profil cijevi između dva kraja.</dt><dd>Koristi samo uzvodnu i nizvodnu kotu koje unesete. Ako teren negdje između ta dva kraja raste više od bilo kojeg od njih, tlak na toj najvišoj točki niži je od bilo kojeg tlaka prikazanog ovdje. Pokrenite kalkulator ponovno za dužinu od uzvodnog kraja do najviše točke kako biste to provjerili.</dd><dd>Tamo gdje hidraulička linija (HGL) padne ispod cijevi, voda je pod negativnim tlakom. Zrak izlazi iz otopine, tankostjena cijev može se urušiti, a onečišćena podzemna voda može se uvući kroz spojeve. Održavajte pozitivan tlak u cijeloj dionici i razmotrite ugradnju zračnog ventila na svakoj visokoj točki.</dd><dt>Uzvodni tlak je rubni uvjet koji sami unosite.</dt><dd>Očitajte ga s manometra, s razine vode u spremniku (visina vode iznad cijevi) ili s krivulje pumpe. Pumpa isporučuje niži tlak kako protok raste, stoga koristite točku na krivulji koja odgovara protoku unesenom iznad.</dd><dt>Zbrojite koeficijente lokalnih (manjih) gubitaka sami.</dt><dd>Zbrojite K vrijednosti za svaki ventil, koljeno, T-komad, mjerač i ulaz na dionici i unesite taj zbroj. Slijedite poveznicu uz to polje za tipične vrijednosti. Na dugom transportnom cjevovodu ti su gubici mali u odnosu na trenje, ali u kratkim cjevovodima unutar postrojenja mogu činiti većinu ukupnog gubitka.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Manning kanal nepravilnog presjeka';
$ec_lang['mi_main_title']='Besplatni online Manningov kalkulator za kanal nepravilnog presjeka';
$ec_lang['mi_main_desc']='Kalkulator jednolikog tečenja u kanalu nepravilnog presjeka prema Manningu';
$ec_lang['mi_waterSurfaceElevation']='Kota razine vode';
$ec_lang['mi_q_617']='<span class="ec-help" title="Složeni protok Q, uz složeni n za svako područje prema Chow 6-17, uz jednake brzine">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Točke poprečnog presjeka';
$ec_lang['mi_groupPoint']='Točka';
$ec_lang['mi_groupSegment']='Segment';
$ec_lang['mi_groupRegion']='Područje';
$ec_lang['mi_station']='Stacionaža';
$ec_lang['mi_elevation']='Kota';
$ec_lang['mi_n']='n<br />za seg-<br />ment';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />granica<br />područja<br />(Obala)';
$ec_lang['mi_tau']='Posmično<br />naprezanje<br />dna τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='Složeni<br />n';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='Složeni n';
$ec_lang['mi_notes_1_def']='Ovaj kalkulator slijedi HEC-RAS referentni priručnik u izračunu složenog n za područje prema Chow 1959, str. 136, jednadžba 6-17 (ne 6-18).';


$ec_lang['mi_notes_2_term']='Kamena obloga';
$ec_lang['mi_notes_2_def']='Koristite kalkulator trapezoidnog kanala prema Manningu za projektiranje kamene obloge. Ovaj kalkulator je više namijenjen prirodnim presjecima.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Manning protok kroz cijev';
$ec_lang['mpf_main_title']='Besplatni online kalkulator Manning protoka kroz cijev';
$ec_lang['mpf_main_desc']='Manning formula — jednolik protok kroz cijev pri zadanom nagibu i dubini';
$ec_lang['mpf_pipe_diameter']='Promjer cijevi, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Manningov koeficijent hrapavosti, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Nagib trenja, S<sub>f</sub></a><span class="ec-help" title="Ponekad jednak nagibu cijevi. Slijedite poveznicu za objašnjenje (samo na engleskom)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Relativna dubina toka, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Protok, Q';
$ec_lang['mpf_flow_tip']='Protok i dubina izračunati su za beskonačno dugu cijev. Za postizanje ovog protoka pri ulazu u cijev možda će biti potrebna veća dubina uzvodne vode. Pojedinosti i video s uputama potražite u Napomenama u nastavku.';
$ec_lang['mpf_velocity']='Brzina, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Kinetička energija izražena kao visina vodenog stupca, v²/2g">Brzinska visina, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Površina toka, A';
$ec_lang['mpf_pipe_area']='Površina cijevi, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Relativna površina, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Močeni opseg, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Hidraulički polumjer, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Gornja širina, T';
$ec_lang['mpf_froude_number']='Froudeov broj, Fr';
$ec_lang['mpf_shear_stress']='Prosječno posmično naprezanje, τ';
$ec_lang['mpf_full_flow']='Puni protok, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Omjer prema punom protoku, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Ovo je protok i dubina unutar <em>beskonačno dugačke</em> cijevi.</dt><dd>Uvođenje protoka u cijev može zahtijevati znatno veću dubinu uzvodne vode. Dodajte barem 1,5 puta brzinsku visinu za procjenu dubine uzvodne vode, ili <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">pogledajte moj 2-minutni tutorial</a> za standardne proračune uzvodne razine propusta pomoću <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, besplatnog programa za propuste Savezne uprave za autoceste SAD-a (U.S. Federal Highway Administration).</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Projektirate sanitarnu kanalizaciju?</dt><dd>Pogledajte <a target="_blank" href="/sewslope.php">tablice minimalnog nagiba kanalizacije</a> za cijevi od 4 do 96 inča (100 do 2400 mm), izražene u m/m, mm/m i postotku, te studiju <a target="_blank" href="/peakfact.php">faktora vršnog opterećenja za vrlo male protoke</a>. Oba dokumenta dostupna su samo na engleskom jeziku.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Unesite pozitivan ciljani Q.';
$ec_lang['mpf_solver_no_solution']='Nema rješenja: Q premašuje kapacitet cijevi pri y/d0 = 93.8% (Qmax = {qmax} u odabranim jedinicama).';
$ec_lang['mpf_solve_btn']='Izračunaj';
$ec_lang['mpf_solve_for_flow']='za protok, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Manning gubitak tlačne visine u cijevi';
$ec_lang['mphl_main_title']='Besplatni online kalkulator Manning gubitka tlačne visine u cijevi';
$ec_lang['mphl_main_desc']='Manning formula — gubitak tlačne visine pri zadanom punom protoku';
$ec_lang['mphl_pipe_length']='Duljina, L';
$ec_lang['mphl_area']='Površina, A';
$ec_lang['mphl_total_junction_k']='Koeficijent manjeg (lokalnog) gubitka, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Koeficijent gubitka, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Koeficijent lokalnog gubitka, km. Ovi gubici nastaju na spojevima cijevi, na ulazima, izlazima, koljenima i ventilima — naziv „manji” gubici uobičajen je, ali zavarava, jer na kratkoj dionici cjevovoda mogu biti jednaki gubicima trenja ili ih premašiti. Tipične vrijednosti k: oštar ulazni otvor 0,5, svako koljeno od 45° 0,2–0,3, zasunski ventil (potpuno otvoren) 0,1, leptirasti ventil 0,2, izlaz (u spremnik ili atmosferu) 1,0. Zbrojite sve fitinge za ukupni km. Zadana vrijednost 2,0 pretpostavlja jedan ulaz, jedan izlaz i dva koljena od 45°.';
$ec_lang['mphl_friction_slope']='Nagib trenja';
$ec_lang['mphl_friction_loss']='Gubitak trenja, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Manji (lokalni) gubitak, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Ukupni gubitak, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='Nizvodni EGL';
$ec_lang['mphl_egl_2']='Uzvodni EGL';
$ec_lang['mphl_hgl_egl_tip']='Ovaj rezultat možda nije valjan ondje gdje cijev raste iznad hidrauličke linije (HGL).';
$ec_lang['mphl_note_1']='<dl><dt>Ovaj kalkulator ne modelira profil cijevi između dva kraja.</dt><dd>Ako HGL na bilo kojoj točki padne ispod vrha cijevi, ovaj proračun možda nije valjan.</dd><dt>Za uvjete otvorenog ulaza (propust) potrebno je provjeriti uvjete kontrole ulaza.</dt><dd>1. Uzvodni HGL ne može biti niži od kote normalnog tečenja uzvodnog toka (niti niži od cijevi!).</dd><dd>2. Uzvodna razina propusta bolje je predstavljena uzvodnim EGL-om nego uzvodnim HGL-om.</dd><dd>3. Pogledajte <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">moj 2-minutni tutorial</a> za jednostavne standardne proračune uzvodne razine propusta pomoću <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, besplatnog programa za propuste Savezne uprave za autoceste SAD-a (U.S. Federal Highway Administration).</dd><dd>4. Ova stranica rješava samo slučaj kontrole na izlazu: cijev koja teče puna, gdje nizvodni uvjeti određuju tlačnu visinu. Projektiranje propusta uključuje odluku o tome vlada li kontrola na ulazu ili na izlazu, stoga koristite HY-8 kad god je moguće bilo koje od toga.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Manning trapezoidni kanal';
$ec_lang['mtc_main_title']='Besplatni online kalkulator Manning formule za trapezoidni kanal';
$ec_lang['mtc_main_desc']='Manning formula — jednolik protok u trapezoidnom kanalu pri zadanom nagibu i dubini';
$ec_lang['mtc_bottom_width']='Širina dna, b';
$ec_lang['mtc_side_slope_1']='Nagib bočne strane 1, z<sub>1</sub> (horiz./vert.)';
$ec_lang['mtc_side_slope_2']='Nagib bočne strane 2, z<sub>2</sub> (horiz./vert.)';
$ec_lang['mtc_channel_slope']='Nagib kanala, S';
$ec_lang['mtc_flow_depth']='Dubina tečenja, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Kut zavoja, β</a><span class="ec-help" title="Za dimenzioniranje kamenitog nasipa. Slijedite poveznicu za shemu."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Gustoća u odnosu na vodu. Tipično ≈ 2,65 za drobljeni kamen.">Relativna gustoća kamena, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Projektna veličina kamena, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n iz projektne veličine kamena (Stricklerova metoda)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n iz projektne veličine kamena (Blodgettova metoda)';
$ec_lang['mtc_n_bathurst']='n iz projektne veličine kamena (Bathurstova metoda)';
$ec_lang['mtc_n_pi']='n iz projektne veličine kamena (P&I, metoda Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett nasuprot Bathurstu';
$ec_lang['mtc_pi_range_check']='P&I provjera raspona';
$ec_lang['mtc_pi_ok']='d50 u P&I rasponu';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='n/p';
$ec_lang['mtc_pi_out_of_range']='Izvan raspona';
$ec_lang['mtc_pi_tip']='Ekstrapolacija izvan raspona podataka od 0,28–0,36 ft na kojem je ova jednadžba razvijena — smatrajte je okvirnom provjerom, a ne osnovom za projektiranje';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Prema Isbash (1936) i Maricopa County, Arizona, US.">Potrebna veličina uglatog kamena dna, D<sub>50</sub> (Isbash i MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Prema Isbash (1936) i Maricopa County, Arizona, US.">Potrebna veličina uglatog kamena bočne strane 1, D<sub>50</sub> (Isbash i MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Prema Isbash (1936) i Maricopa County, Arizona, US.">Potrebna veličina uglatog kamena bočne strane 2, D<sub>50</sub> (Isbash i MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Prema Maynordu, Ruffu i Abtu (1989). U zavoju je kamen dimenzioniran za brzinu u zavoju od 4/3 prosječne brzine, prema California Division of Highways (1970); Maynordova vlastita vrijednost 1,5 primjenjuje se na prirodne kanale.">Potrebna veličina uglatog kamena, D<sub>50</sub> (Maynord, Ruff i Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Potrebna veličina uglatog kamena, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Brzina prihvatljiva za pretpostavke jednolikog tečenja.';
$ec_lang['mtc_vel_low']='Brzina niska — opasnost od sedimentacije.';
$ec_lang['mtc_vel_high']='Brzina je visoka i možda nije realna; provjerite eroziju obloge kanala, dodatnu dubinu u zavojima i gubitak energije na proširenjima ili preprekama.';
$ec_lang['mtc_iteration_tip']='Odaberite opciju hrapavosti (preporučuje se B/B za Blodgett–Bathurst) i opciju veličine kamena (preporučuje se Isbash) kako biste automatskom iteracijom dobili jedinstvenu veličinu kamena za željeni protok. Cjeloviti postupak potražite u Napomenama u nastavku. Za preskakanje iteracije unesite vlastitu vrijednost hrapavosti (slijedite poveznicu za smjernice) i zanemarite veličinu kamena.';
$ec_lang['mtc_note_1']='<dl><dt>Automatizirana iteracija dimenzioniranja kamena i hrapavosti</dt><dd>Odaberite opciju hrapavosti (preporučuje se B/B za Blodgett–Bathurst) i opciju projektne veličine kamena (preporučuje se Isbash). Prilagodite dubinu i faktor sigurnosti veličine kamena kako biste postigli željeni protok s jednoličnom veličinom kamena. Svaki put kada promijenite ulazni podatak, kalkulator ponavlja ove korake: 1. Hrapavost se izračunava iz projektne veličine kamena. 2. Vrijednost hrapavosti iz odabrane metode kopira se u polje za unos hrapavosti. 3. Izračunavaju se protok kroz kanal i potrebna veličina kamena. 4. Projektna veličina kamena se prilagođava. 5. Koraci se ponavljaju dok pogreška u projektnoj veličini kamena ne postane vrlo mala.</dd><dt>Osnovni kalkulator (bez iteracije)</dt><dd>Unesite željenu vrijednost hrapavosti. Zanemarite područje unosa projektne veličine kamena.</dd></dl>';
$ec_lang['mtc_note_2_term']='Provjera brzine';
$ec_lang['mtc_note_2_def']='Visoka brzina podrazumijeva visoku specifičnu energiju uslijed raspoloživog pada. Ta energija može se brzo izgubiti na proširenjima, zavojima ili preprekama. Provjerite je li to razumno za dano gradilište.';
$ec_lang['mtc_solver_no_solution']='Nije pronađeno rješenje za zadani Q s ovim ulaznim podacima kanala.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Protok preko jednostavnog preljeva';
$ec_lang['ws_main_title']='Besplatni online kalkulator protoka preko jednostavnog preljeva široke krune';
$ec_lang['ws_main_desc']='Kalkulator protoka preko jednostavnog preljeva široke krune';
$ec_lang['ws_weirLength']='Duljina preljeva, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Energija po jedinici težine vode — visina vodenog stupca, a ne tlak">Preljevna visina, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Koeficijent preljeva, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Napomene';
$ec_lang['ws_notes_we_term']='Jednadžba preljeva';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Protok preko preljeva nepravilnog profila';
$ec_lang['wi_main_title']='Besplatni online kalkulator protoka preko segmentiranog preljeva promjenjive dubine i nepravilnog profila';
$ec_lang['wi_main_desc']='Kalkulator protoka preko preljeva nepravilnog profila';
$ec_lang['wi_weirPoints']='Točke preljeva';
$ec_lang['wi_pondingHeight']='Visina uspora';
$ec_lang['wi_incrementalFlow']='Parcijalni protok';
$ec_lang['wi_cumulativeFlow']='Kumulativni protok';
$ec_lang['wi_notes_we_def']='q = ako (length = 0) onda 0 inače ako (slope=0) onda cw*length*d<sub>0</sub><sup>1.5</sup> inače cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) gdje su d<sub>1</sub> i d<sub>0</sub> uvijek pozitivni ili nula';
// Orifice Flow
$ec_lang['or_main_menu']='Protok kroz otvor';
$ec_lang['or_main_title']='Besplatni online kalkulator protoka kroz otvor';
$ec_lang['or_main_desc']='Protok kroz otvor — slobodan ili potopljeni';
$ec_lang['or_shape_circular']='Kružni';
$ec_lang['or_shape_rectangular']='Pravokutni';
$ec_lang['or_diameter']='<span class="ec-help" title="Promjer za kružni oblik; visina za pravokutni oblik">Promjer ili visina, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Samo za pravokutne otvore">Širina, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Dno otvora">Kota dna otvora <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Kota uzvodne razine vode';
$ec_lang['or_twe']='Kota nizvodne razine vode';
$ec_lang['or_cd']='Koeficijent istjecanja, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Kota težišta';
$ec_lang['or_head']='<span class="ec-help" title="Energija po jedinici težine vode — visina vodenog stupca, a ne tlak">Efektivna visina, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Površina otvora, A';
$ec_lang['or_regime']='Provjera režima otvora';
$ec_lang['or_regime_valid']='Slobodni istjecaj';
$ec_lang['or_regime_submerged']='Potopljeni otvor';
$ec_lang['or_regime_submerged_tip']='TWE iznad težišta — režim otvora i dalje vrijedi';
$ec_lang['or_regime_warn']='Izvan režima otvora';
$ec_lang['or_regime_warn_tip']='Uzvodna razina vode ispod tjemena';
$ec_lang['or_regime_twe_above_hwe']='Provjerite unos';
$ec_lang['or_regime_twe_above_hwe_tip']='Nizvodna razina vode (TWE) iznad uzvodne razine vode (HWE)';
$ec_lang['or_notes_1_term']='Jednadžba otvora';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Za slobodni istjecaj: h = HWE − težište. Za potopljeni tok (TWE iznad dna): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Režim otvora';
$ec_lang['or_notes_2_def']='Jednadžbe protoka kroz otvor primjenjuju se kada je uzvodna razina vode iznad tjemena (vrha) otvora. Kada je uzvodna razina vode ispod tjemena, umjesto toga koristite jednadžbu preljeva.';
$ec_lang['or_notes_3_term']='Koeficijent istjecanja';
$ec_lang['or_notes_3_def']='C<sub>d</sub> iznosi otprilike 0,60–0,65 za oštrobridne otvore. Zaobljeni ili uvučeni ulazi imaju druge vrijednosti. Pogledajte <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> ili HEC-RAS Hidraulički referentni priručnik za smjernice.';
$ec_lang['or_notes_4_term']='Potopljenost';
$ec_lang['or_notes_4_def']='Kada je TWE iznad dna otvora, kalkulator automatski primjenjuje jednadžbu potopljenog otvora koristeći h = HWE − TWE. Kada je TWE na razini dna ili ispod nje, pretpostavlja se slobodni istjecaj i h = HWE − težište.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Mala hidroelektrana';
$ec_lang['mhp_main_title']='Besplatni online kalkulator za malu hidroelektranu';
$ec_lang['mhp_main_desc']='Kalkulator izlazne snage male hidroelektrane protočnog tipa';
$ec_lang['mhp_gross_head']='Bruto visinski pad, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Promjer tlačnog cjevovoda (dovodne cijevi)">Promjer dovodne cijevi, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Učinkovitost postrojenja, η (0–1)';
$ec_lang['mhp_vel_check']='Provjera brzine';
$ec_lang['mhp_hl_check']='Provjera gubitka tlačne visine';
$ec_lang['mhp_hnet']='Neto visinski pad, H<sub>net</sub>';
$ec_lang['mhp_power']='Izlazna snaga, P';
$ec_lang['mhp_annual_kwh']='P kao godišnja energija';
$ec_lang['mhp_vel_low']='Brzina niska — rizik od sedimentacije i usisa zraka.';
$ec_lang['mhp_vel_high']='Brzina visoka — provjerite gubitke pri tranziciji, raspoloživu energiju i rizik od vodnog udara.';
$ec_lang['mhp_vel_ok_short']='U redu';
$ec_lang['mhp_vel_high_short']='Visoka';
$ec_lang['mhp_vel_low_short']='Niska';
$ec_lang['mhp_vel_ok_tip']='Brzina je u učinkovitom rasponu za projektiranje dovodne cijevi.';
$ec_lang['mhp_hl_ok_tip']='Gubitak tlačne visine je manji od 10% bruto tlačne visine. Ova veličina cijevi je ekonomična.';
$ec_lang['mhp_hl_warn_tip']='Gubitak tlačne visine prelazi 10% bruto tlačne visine. Razmislite o većoj cijevi.';
$ec_lang['mhp_hl_bad_tip']='Gubitak tlačne visine prelazi 20% bruto tlačne visine. Prilagodite veličinu cijevi.';
$ec_lang['mhp_notes_1_term']='Gubitak tlačne visine';
$ec_lang['mhp_notes_1_def']='Ukupni gubitak dovodne cijevi h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, gdje je h<sub>f</sub> = f(L/D)(v²/2g) gubitak trenjem prema Darcy-Weisbachu, a h<sub>m</sub> = k<sub>m</sub>·v²/2g obuhvaća ulaz, koljena i ventile. Neto visinski pad H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Brzina';
$ec_lang['mhp_notes_2_def']='Provjerite je li brzina razumna s obzirom na raspoloživi pad i cijenu cijevi. Vrlo niska brzina može upućivati na predimenzioniranu cijev; vrlo visoka brzina može povećati gubitke trenjem i rizik od vodnog udara.';
$ec_lang['mhp_notes_3_term']='Ciljni gubitak tlačne visine';
$ec_lang['mhp_notes_3_def']='Gubici u dovodnoj cijevi ispod 10% bruto visinskog pada uglavnom su ekonomični. Optimalni kompromis između cijene cijevi i izgubljene snage obično je oko 4–6% ondje gdje je električna energija najvrjednija.';
$ec_lang['mhp_notes_6_term']='Učinkovitost';
$ec_lang['mhp_notes_6_def']='Tipična učinkovitost postrojenja η kreće se od 0,70 do 0,85 za Pelton i protočne (cross-flow) turbine uobičajene u malim hidroelektranama. Koristite 0,75 kao konzervativnu prvu procjenu.';
$ec_lang['mhp_notes_7_term']='Godišnja energija';
$ec_lang['mhp_notes_7_def']='Godišnja energija pretpostavlja neprekidan rad pri punom protoku (8760 sati/godišnje). Stvarna proizvodnja bit će niža zbog sezonskih varijacija protoka, zastoja za održavanje i faktora opterećenja.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Vrijeme pražnjenja jezerca i spremnika';
$ec_lang['odt_main_title']='Besplatni online kalkulator vremena pražnjenja jezerca, bazena i spremnika (otvor)';
$ec_lang['odt_main_desc']='Vrijeme pražnjenja jezerca, bazena ili spremnika — izljev kroz otvor, metoda koničnog volumena';
$ec_lang['odt_h1_elev']='Početna kota razine vode';
$ec_lang['odt_a1']='Početna površina, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Završna kota razine vode';
$ec_lang['odt_a0']='Površina na koti otvora, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Interpolirano iz koničnog modela na završnoj koti">Završna površina, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Provjera završne kote';
$ec_lang['odt_h2_ok']='Završna kota iznad gornjeg ruba otvora';
$ec_lang['odt_h2_warn']='Završna kota na razini ili ispod gornjeg ruba otvora';
$ec_lang['odt_h2_warn_tip']='Gornji rub otvora = težište + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Promjer (kružni) ili visina (pravokutni)">D otvora <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Samo za pravokutni oblik">Širina otvora, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Vrijeme pražnjenja (s)';
$ec_lang['odt_t_min']='Vrijeme pražnjenja (min)';
$ec_lang['odt_t_hr']='Vrijeme pražnjenja (h)';
$ec_lang['odt_t_day']='Vrijeme pražnjenja (dana)';
$ec_lang['odt_notes_1_term']='Formula';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) daje vrijeme pražnjenja od visine H do otvora. Vrijeme pražnjenja = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), gdje je H<sub>1</sub> = početna kota − kota otvora, H<sub>2</sub> = završna kota − kota otvora.';
$ec_lang['odt_notes_2_term']='Metoda';
$ec_lang['odt_notes_2_def']='Metoda koničnog volumena modelira jezerce ili bazen kao konični presjek između početne površine A<sub>1</sub> na početnoj razini vode i površine A<sub>0</sub> na koti težišta otvora. A<sub>2</sub>, površina jezerca na završnoj koti, interpolira se iz A<sub>1</sub> i A<sub>0</sub> pomoću modela koničnog presjeka. Vrijeme pražnjenja od početne do završne kote jednako je ukupnom vremenu pražnjenja od H<sub>1</sub> do otvora umanjenom za preostalo vrijeme pražnjenja od H<sub>2</sub> do otvora.';
$ec_lang['odt_h1']='<span class="ec-help" title="Početna kota razine vode umanjena za kotu težišta otvora">Početna visina, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Maksimalni protok, Q<sub>max</sub>';
$ec_lang['odt_vol']='Ispražnjeni volumen';
$ec_lang['odt_sketch_start']='Početak';
$ec_lang['odt_sketch_end']='Kraj';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Razmak emitera, S<sub>e</sub>';
$ec_lang['ip_sl']='Razmak laterala, S<sub>l</sub>';
$ec_lang['ip_n_e']='Emiteri po laterali, n<sub>e</sub>';
$ec_lang['ip_n_l']='Laterale po zoni, n<sub>l</sub>';
$ec_lang['ip_d']='Ciljna dubina navodnjavanja, d';
$ec_lang['ip_a_e']='Površina po emiteru, A<sub>e</sub>';
$ec_lang['ip_pr']='Norma navodnjavanja, PR';
$ec_lang['ip_q_lat']='Protok po laterali, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Protok zone, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Trajanje navodnjavanja (sati)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Procjeđivanje kanala';
$ec_lang['cs_main_title']='Besplatni online kalkulator gubitka procjeđivanjem u kanalu i korisnosti transporta';
$ec_lang['cs_main_desc']='Gubitak procjeđivanjem u kanalu & korisnost transporta — metoda ulaz-izlaz';
$ec_lang['cs_Q_in']='Dotok, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Otjecaj, Q<sub>out</sub>';
$ec_lang['cs_L']='Duljina dionice, L';
$ec_lang['cs_Q_loss']='Stopa gubitka procjeđivanjem, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Provjera mjerenja';
$ec_lang['cs_pct_loss']='Udio gubitka';
$ec_lang['cs_Ec']='Korisnost transporta, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Ocjena korisnosti';
$ec_lang['cs_Vol_day']='Dnevni izgubljeni volumen';
$ec_lang['cs_Vol_year']='Godišnji izgubljeni volumen';
$ec_lang['cs_Q_loss_per_L']='Gubitak po jedinici duljine, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Vrijednost vode';
$ec_lang['cs_lining_cost']='Trošak obloge';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Ciljna korisnost transporta nakon oblaganja; udio 0–1">Ciljna korisnost, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Površina obloge, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Godišnja vrijednost gubitka';
$ec_lang['cs_annual_value_recovered']='Godišnja vrijednost oporavljena';
$ec_lang['cs_lining_total_cost']='Ukupni trošak obloge';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Jednostavna amortizacija = ukupni trošak obloge ÷ godišnja oporavljena vrijednost">Razdoblje amortizacije <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — procjeđivanje otkriveno';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — nema mjerljivog gubitka';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — provjerite mjerenja';
$ec_lang['cs_Ec_good']='Dobro — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Zadovoljavajuće — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Loše — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='Metoda ulaz-izlaz procjenjuje procjeđivanje mjerenjem protoka na početku i kraju dionice kanala: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Korisnost transporta E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Godišnji volumen pretpostavlja neprekidan rad pri punom protoku; stvarni gubitak je manji za sezonske ili kanale s djelomičnim protokom.';
$ec_lang['cs_notes_2_term']='Ocjene korisnosti';
$ec_lang['cs_notes_2_def']='Tipični neobloženi zemljani kanali: E<sub>c</sub> = 60–80%. Dobro održavani zemljani kanali: 75–85%. Betonski obloženi kanali: 90–98%. Gubici procjeđivanjem iznad 30% dotoka često opravdavaju ulaganje u oblogu. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Amortizacija obloge';
$ec_lang['cs_notes_3_def']='Unesite vrijednost vode i trošak obloge u bilo kojoj konzistentnoj valuti. Površina obloge = duljina dionice × omočeni opseg — omočeni opseg kanalne poprečnog presjeka na mjernoj dubini vode (širina dna plus obje omočene padine). Godišnja vrijednost oporavljena pretpostavlja da obloženi kanal dosegne cilj E<sub>c</sub> neprekidno. Stvarna amortizacija bit će duža za sezonske kanale ili ako obloga ne dosegne ciljnu korisnost.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, 3. izd. (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='O nama';
$ec_lang['install_main_menu']='Instaliraj';
$ec_lang['install_main_title']='Instaliraj EngCalcs';
$ec_lang['install_main_desc']='Dodaj na uređaj za korištenje bez interneta';
$ec_lang['install_intro']='EngCalcs je progresivna web aplikacija (PWA). Nakon instalacije svi kalkulatori u potpunosti rade bez interneta — internetska veza nije potrebna.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Otvorite bilo koju stranicu s kalkulatorom u Chromeu.</li><li>Dodirnite gumb <strong>⬇ Instaliraj</strong> na gornjoj navigacijskoj traci ili dodirnite izbornik preglednika (⋮) i odaberite <strong>Dodaj na početni zaslon</strong>.</li><li>Dodirnite <strong>Instaliraj</strong> u prozoru koji se pojavi.</li><li>EngCalcs se pojavljuje na vašem početnom zaslonu i radi bez interneta.</li>';
$ec_lang['install_now_btn']='⬇ Instaliraj sada';
$ec_lang['install_prompt_unavailable']='Poziv za instalaciju nije dostupan — umjesto toga upotrijebite izbornik preglednika.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Otvorite bilo koju stranicu s kalkulatorom u Safariju.</li><li>Dodirnite gumb <strong>Dijeli</strong> (kvadratić sa strelicom prema gore).</li><li>Pomaknite se prema dolje i dodirnite <strong>Dodaj na početni zaslon</strong>.</li><li>Dodirnite <strong>Dodaj</strong>. EngCalcs se pojavljuje na vašem početnom zaslonu.</li>';
$ec_lang['install_ios_note']='Na iOS-u se instalacija uvijek obavlja putem izbornika Dijeli — automatski poziv za instalaciju ne postoji.';
$ec_lang['install_desktop_heading']='Računalo (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Otvorite bilo koju stranicu s kalkulatorom.</li><li>Kliknite <strong>ikonu za instalaciju</strong> (⊕ ili ikonu računala) u adresnoj traci preglednika, ili otvorite izbornik preglednika i odaberite <strong>Instaliraj EngCalcs…</strong></li><li>Kliknite <strong>Instaliraj</strong>. EngCalcs se otvara kao samostalni prozor aplikacije.</li>';
$ec_lang['install_firefox_heading']='Firefox / drugi preglednici';
$ec_lang['install_firefox_body']='Ako preglednik ne nudi mogućnost instalacije, upotrebljavajte kalkulatore u pregledniku kao i obično. Nakon prvog posjeta stranice se automatski spremaju u predmemoriju za korištenje bez interneta. Firefox na računalu uobičajen je slučaj.';
$ec_lang['install_cached_heading']='Što se sprema u predmemoriju';
$ec_lang['install_cached_body']='Prilikom prve instalacije EngCalcs-a sve stranice kalkulatora i njihove prateće datoteke (skripte, stilovi) automatski se spremaju na vaš uređaj. Nakon toga sve radi bez internetske veze. Vaš odabir jezika pamti se od posljednjeg posjeta uz internetsku vezu.';
$ec_lang['contact_main_menu']='Kontakt';
$ec_lang['about_main_title']='O HawsEDC inženjerskim kalkulatorima';
$ec_lang['about_main_desc']='Misija, slobodni softver i doprinosi';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Misija</h3><p>Inženjerski Kalkulatori HawsEDC postoje kako bi služili inženjerima i terenskim radnicima diljem svijeta — posebno onima koji rade u područjima s nedostatkom vode, ograničenim resursima ili slabom pokrivenošću. Ovi alati dio su šire humanitarne misije: reći svakom čovjeku na najpraktičniji i najučinkovitiji mogući način <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">da je voljeni i dragi zauvijek, da nema ničeg za brinuti i da neće sve upropastiti</a>.</p><p>Kalkulatori su sredstvo. Cilj je svijet bez patnje.</p><h3>Licencija slobodnog softvera otvorenog koda</h3><p>Sav kod objavljen je pod <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU Općom Javnom Licencijom v3.0 ili novijom</a> — slobodan u smislu slobode. Kod možete koristiti, proučavati, mijenjati i redistribuirati pod istim uvjetima.</p><p>Web stranica koja ga poslužuje besplatna je danas i od 2010.; ako jednog dana to više ne bude moguće, softver je i dalje vaš za pokretanje.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Izvorni Kod</h3><p>Cjelokupni izvorni kod javno je dostupan na GitHubu:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Tamo možete pregledavati kod, prijaviti probleme ili forknuti repozitorij.</p><h3>Doprinos</h3><p>Svaka pomoć je dobrodošla. <a href="contact.php">Kontaktirajte Toma Hawsa</a>.</p><ul><li><strong>Prijevodi:</strong> Predložite bolju formulaciju. Poboljšajte ili dodajte jezik.</li><li><strong>Prijave grešaka:</strong> Koristite obrazac za povratne informacije na bilo kojoj stranici kalkulatora ili prijavite problem na GitHubu.</li><li><strong>Novi kalkulatori:</strong> Ideje za hidrauličko-inženjerske alate koji služe terenskim radnicima i stručnjacima za navodnjavanje posebno su dobrodošle.</li><li><strong>Hosting:</strong> Ako možete zrcaliti ove kalkulatore za područje s ograničenom povezivošću, javite se.</li></ul><h3>Korištenje bez interneta</h3><p>Otvorite bilo koji kalkulator jednom dok ste povezani s internetom i svi nastavljaju raditi kad niste: vaš preglednik pohranjuje cijeli paket tijekom rada. Mehanizam je <strong>Progresivna web aplikacija (PWA)</strong>. Nakon toga svi kalkulatori rade bez interneta — nije potrebna internetska veza.</p><p>Na Androidu ili iOS-u koristite opciju „Dodaj na početni zaslon" u pregledniku kako biste instalirali EngCalcs kao aplikaciju na svom uređaju. Na stolnom računalu potražite ikonu instalacije u adresnoj traci preglednika.</p><p>Možete i pohraniti bilo koji pojedini kalkulator pomoću izbornika „Spremi kao…" u pregledniku za jednokratnu offline upotrebu.</p><h3>Kontakt</h3><p>Tom Haws — hidraulički inženjer i autor ovih kalkulatora.<br />Koristite obrazac za povratne informacije na bilo kojoj stranici kalkulatora ili pristupite izvornom kodu na <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHubu</a>.</p>';
$ec_lang['contactSendMessage']='Pošaljite poruku Tomu Hawsu';
$ec_lang['contactYourName']='Vaše ime:';
$ec_lang['contactYourEmail']='Vaša e-mail adresa:';
$ec_lang['contactSubject']='Predmet:';
$ec_lang['contact_message']='Poruka:';
$ec_lang['contactSpamPrefix']='Pet plus jedan jednako';
$ec_lang['contactSpamPostfix']='(Molimo napišite slovima. 1=jedan 2=dva 3=tri 4=četiri 5=pet 6=šest 7=sedam +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Pošalji poruku';
$ec_lang['contact_success']='Hvala vam što ste si odvojili vremena da napišete.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Projektiranje kamenog žlijeba (Robinson)';
$ec_lang['rc_main_title']='Besplatni online kalkulator za projektiranje kamenog žlijeba — Robinson (1998)';
$ec_lang['rc_main_desc']='Dimenzioniranje kamenitog nasipa za žlijeb — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Nagib dna žlijeba, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Protok po jedinici širine na ulazu u kameni žlijeb. Za kanal širine dna B s ukupnim protokom Q koristite q_t = Q / B.">Ukupni jedinični protok, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Poroznost kamenitog nasipa, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Gustoća u odnosu na vodu. Tipičan drobljeni granit ili bazalt ≈ 2,65. Robinsonov važeći raspon: 2,54 do 2,82.">Relativna gustoća kamena, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Standardna devijacija granulometrijskog sastava. Jednoličan kamen ≈ 1,25. Robinsonov važeći raspon: 1,15 do 1,47.">Gradacija SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="Uspor (Hp > yn) je poželjan jer smanjuje eroziju uzvodno. (USDA)">Normalna dubina u ulaznom kanalu, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Jedn. 1 (S0 < 0,10) ili Jedn. 2 (0,10-0,40). Važeće: D50 15-278 mm, S0 0,02-0,40. Izvan raspona: ekstrapolacija.">Potrebna medijalna veličina kamena, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Primijenjena jednadžba';
$ec_lang['rc_sg_check']='Provjera relativne gustoće';
$ec_lang['rc_SD_check']='Provjera gradacije SD';
$ec_lang['rc_sg_ok']='sg u važećem rasponu';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']='sg ispod Robinsonovog važećeg raspona';
$ec_lang['rc_sg_high']='sg iznad Robinsonovog važećeg raspona';
$ec_lang['rc_sg_high_tip']='Važeći raspon: 2,54–2,82';
$ec_lang['rc_SD_ok']='SD u važećem rasponu';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']='SD ispod Robinsonovog važećeg raspona';
$ec_lang['rc_SD_high']='SD iznad Robinsonovog važećeg raspona';
$ec_lang['rc_SD_high_tip']='Važeći raspon: 1,15–1,47';
$ec_lang['rc_layer']='Debljina sloja kamenitog nasipa (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Polumjer krivulje grebena (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Duljina luka krivulje grebena';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Potrebno za konstruktivnu potporu kamena žlijeba. “Minimalna nizvodna dubina vode koja nastaje uslijed otpora izlazne dionice i nizvodnog kanala dovoljna je za osiguranje stabilnosti kamenitog nasipa u izlaznoj dionici.” (Robinson)">Duljina izlazne ploče (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Manningov koeficijent hrapavosti u žlijebu, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Udio qt koji protječe kroz pore kamena. Ostatak qs teče preko površine. Zadana vrijednost np = 0,45 za uglati drobljeni kamen.">Brzina kroz kameni plašt, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Jedinični protok kroz plašt, q<sub>m</sub>';
$ec_lang['rc_qs']='Površinski jedinični protok, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Dubina toka iznad površine kamenitog nasipa, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="Uspor (Hp > yn) je poželjan jer smanjuje eroziju uzvodno. (USDA)">Visina preljeva na ulazu, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Provjera uspora na ulazu';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — uspor uzvodno';
$ec_lang['rc_pond_ok_tip']='Uspor uzvodno od ulaza u strmi kanal je poželjan; smanjuje eroziju uzvodno. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — nema uspora — mogućnost erozije na ulazu';
$ec_lang['rc_pond_warn_tip']='Nema uspora uzvodno od ulaza u žlijeb; može doći do erozije uzvodno. (USDA)';
$ec_lang['rc_eq1']='Jedn. 1 (S<sub>0</sub> < 0,10) — blagi nagib';
$ec_lang['rc_eq2']='Jedn. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — strmi nagib';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — ispod Robinsonovog raspona valjanosti';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — iznad Robinsonovog raspona valjanosti';
$ec_lang['rc_notes_1_term']='Jednadžbe za dimenzioniranje kamena';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) razvili su dvije empirijske jednadžbe za medijalnu veličinu kamenitog nasipa D<sub>50</sub> na temelju nagiba žlijeba i jediničnog protoka. Jednadžba 1 primjenjuje se za blage nagibe (S<sub>0</sub> < 0,10); Jednadžba 2 primjenjuje se za strme nagibe (0,10 ≤ S<sub>0</sub> ≤ 0,40). Obje jednadžbe zahtijevaju q<sub>t</sub> u m²/s i vraćaju D<sub>50</sub> u mm. Validirani raspon je 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Jedinični protok';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> je ukupni jedinični protok pri grebenu žlijeba (ukupni protok po jedinici širine). Za kanal širine dna B s ukupnim protokom Q, približno q<sub>t</sub> ≈ Q / B, ili ga izračunajte iz uvjeta kritične dubine pri ulazu u žlijeb.';
$ec_lang['rc_notes_3_term']='Protok kroz kameni plašt';
$ec_lang['rc_notes_3_def']='Dio ukupnog protoka prolazi kroz pore kamenitog nasipa (protok kroz plašt q<sub>m</sub>); ostatak teče preko površine kamena (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). Dubina toka d izračunava se Manningovom jednadžbom primijenjenom na površinski protok q<sub>s</sub> uz koeficijent hrapavosti žlijeba n. Zadana poroznost n<sub>p</sub> = 0,45 tipična je za uglati drobljeni kamen.';
$ec_lang['rc_notes_5_term']='Važeći raspon veličine kamena';
$ec_lang['rc_notes_5_def']='Jednadžbe su razvijene za raspon D<sub>50</sub> od 15 mm do 278 mm. Rezultati izvan ovog raspona su ekstrapolirani i trebaju se koristiti uz dodatnu inženjersku prosudbu.';
$ec_lang['rc_notes_6_term']='Kota izlazne ploče';
$ec_lang['rc_notes_6_def']='Kota vrha kamenitog nasipa u izlaznoj dionici treba biti na razini ili ispod kote dna nizvodnog kanala. Ako je viša, izlazni kamen bit će nestabilan.';

$ec_lang['rc_notes_7_def']='Kada je normalna dubina u ulaznom kanalu manja od visine preljeva (H<sub>p</sub>) potrebne za propuštanje q<sub>t</sub>, dolazi do ograničenog protoka ili uspora uzvodno od ulaza u žlijeb. To je općenito prihvatljivo — uspor smanjuje brzinu i sprječava eroziju uzvodno. Za provjeru: upotrijebite kalkulator preljeva za pronalaženje H<sub>p</sub> za zadani q<sub>t</sub> i širinu grebena te ga usporedite s normalnom dubinom ulaznog kanala. Ako H<sub>p</sub> premašuje normalnu dubinu, doći će do uspora.';
$ec_lang['rc_notes_4_term']='Izvor';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS također objavljuje <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">Excel tablicu</a> temeljenu na istoj metodi.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Filtar';
$ec_lang['rc_sketch_top_crest_curve']='Krivulja grebena';
$ec_lang['rc_sketch_outlet_apron']    = 'Izlazna ploča';
$ec_lang['rc_sketch_radius']          = 'polumjer';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Navodnjavanje — Tlak';
$ec_lang['ip_main_title']='Besplatni online kalkulator tlaka navodnjavanja i jednolikosti distribucije';
$ec_lang['ip_main_desc']='Tlak u testnoj grani i procijenjena jednolikost';
$ec_lang['ip_h_supply']='Tlak napajanja';
$ec_lang['ip_elev_supply']='Kota napajanja, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Projektni protok emitera, q<sub>design</sub>';
$ec_lang['ip_h_design']='Projektni tlak emitera';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 za standardne nekompenzacijske emitere; blizu 0 za emitere sa kompenzacijom tlaka">Eksponent istjecanja emitera, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Testni put';
$ec_lang['ip_group_reach']='Dionica';
$ec_lang['ip_group_upstream']='Uzvodno';
$ec_lang['ip_group_downstream']='Nizvodno';
$ec_lang['ip_group_loss']='Gubitak';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Označeno: ova dionica je segment ispitne laterale, iz koje pojedinačni emiteri crpe vodu. Neoznačeno: ova dionica je glavna, samo prosljeđuje protok lateralama koje nisu na ispitnom putu.">Lat. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Lateralne dionice: emiteri samo u ovoj dionici. Glavne dionice: ukupni emiteri na lateralama DRUGIMA od ove koja se grana iz ove dionice. Za dionicu na mjestu vlastite grane testne laterale, to uključuje i sve laterale dalje dolje po glavnoj cijevi ili koje dijele istu spojnu točku (npr. suprotnu lateralu) — njihov protok se grana iz iste dionice.">Emiteri <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Kota nizvodnog kraja ove dionice. Opcionalno u unutarnjim redacima (zadana vrijednost je ravno / ista kao čvor iznad ako je ostavljeno prazno). Obavezno u zadnjem redu: ta vrijednost je kota zadnjeg emitera, što izravno postavlja tlak opskrbe.">DS Kota <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='Kota zadnjeg emitera (zadnji red) je ostala prazna i zadana vrijednost je ravno — unesite je za točan rezultat';
$ec_lang['ip_press']='Tlak';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Ukupan gubitak dionice, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Nizak/negativan tlak — provjerite subatmosferske uvjete';
$ec_lang['ip_pressure_warn_short']='Nisko';
$ec_lang['ip_pressure_high']='Mjesta s visokim tlakom zahtijevaju smanjenje tlaka';
$ec_lang['ip_pressure_high_short']='Visoko';
$ec_lang['ip_max_head']='Maks. dop. tlak cijevi';
$ec_lang['ip_max_head_tip']='Dionice čiji tlak prelazi ovu vrijednost bit će označene. Ostavite prazno za preskakanje provjere visokog tlaka.';
$ec_lang['ip_h_far']='Tlak zadnjeg emitera';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Protok koji ulazi u modelirani testni put samo, ne u cijelu zonu/sustav — vidi Q_zone u Projektiranju primjene dolje za ukupan sustav.">Protok opskrbe testnog puta, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Protok zadnjeg emitera, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Prosječan protok emitera (testna laterala), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Za koliko više (ili manje) mislite da u prosjeku ide tipična/prosječna laterala u odnosu na ovu testnu lateralu. Testna laterala je namjerno pretpostavljena kao najgori slučaj, zato je njezina vlastita prosječna vrijednost pristrana-niska zamjena za prosječnu vrijednost polja — ako je postavljena na 0, provjera jednolikosti i brojevi projektiranja primjene dolje koriste vlastitu testne laterale (vjerojatno optimističnu) prosječnu vrijednost kao-je.">Proc. Δtlak, prosječno prema testnoj laterali <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral ponovno evaluiran kod tlaka svakog reda laterale plus unesena razlika tlaka iznad — pokušaj da se ispravi činjenica da je testna laterala pretpostavljena kao najgori slučaj, ne reprezentativna. Hrani i provjeru jednolikosti i odjeljak projektiranja primjene dolje.">Proc. prosječan protok emitera na poljima, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Protok zadnjeg emitera podijeljen s procijenjenim prosječnim protockom emitera na poljima — isti oblik kao udžbenička jednolikost distribucije niske grupe (prosjek niske grupe ÷ srednja vrijednost populacije), ali iz malog modeliranog uzorka i korisničke procijenjene ispravke, a ne iz pune statističke poljske pretrage. Vrijednosti na ili iznad 1 su moguće i nisu greška: to samo znači da zadnji emiter nije najniska točka u odnosu na procijenjeni prosječan na poljima (npr. povoljan padajući sloj, ili je procjena Δtlaka iznad premala).">Provjera jednolikosti, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='Tlak testnog emitera ≥ tlak opskrbe. Ovo vjerojatno nije emiter najgorega slučaja, ili bi cijevi mogle biti manje.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Ovo se razlikuje od naše procjene standardne mjere jednolikosti.">Protok zadnjeg emitera ÷ projektni protok, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Nema rješenja: potreban tlak opskrbe premašuje uneseni tlak opskrbe. Povećajte tlak opskrbe, smanjite potražnju ili upotrijebite veću cijev.';
$ec_lang['ip_notes_1_def']='Pogađa tlak u zadnjem (najudaljenijemu) emiteru, zatim ide s Linijom Energetskog Gradijenta prema napajanju, dionicu po dionicu, dodajući trenje i lokalne gubitke duž puta. Elevacija i brzinska energija oduzimaju se na svakom čvoru kako bi se prikazao stvarni tlak tamo. Pogađani tlak na daljnjem kraju se prilagođava (bisekcijom) dok se izračunani potreban tlak opskrbe ne poklopi s unešenim tlakom opskrbe — isti problem zatvorene petlje kojim se bavi rješavač tokova kroz cijev na kalkulatoru Manning Protok kroz cijev, proširena na granajuću mrežu.';
$ec_lang['ip_notes_2_term']='Glavne prema Lateralnim Dionicama';
$ec_lang['ip_notes_2_def']='Svaki red je jedna dionica duž jednog hidraulički najgorega puta (testnog puta) od opskrbe do zadnjeg emitera. Glavna dionica samo prosleđuje protok lateralama koje nisu na testnom putu, tako da se njezin zahvat je obična množenja (projektni protok × ukupan broj emitera te dionice) — nema lokalne osjetljivosti tlaka. Glavna je zajednička veza, tako da dionica na mjestu vlastite grane testne laterale mora uključiti ne samo laterale između vlastitih krajnjih točaka, već i sve laterale koje idu dalje dolje po glavnoj cijevi nakon tog grananja, ili koje dijele istu spojnu točku (npr. suprotnu lateralu) — njihov protok ide kroz tu istu dionicu prije nego se grananje odvoji, bez obzira pojavljuje li se drugdje u ovoj tablici. Lateralna dionica je segment same testne laterale: istjecanje emitera se izračunava iz stvarnog lokalnog tlaka preko q = k·H<sup>x</sup>, a gubitak trenja se smanjuje Christiansenovim F(n) faktorom kako bi se uzelo u obzir smanjenje protoka kako svaki emiter u dionici izvlači svoj dio.';
$ec_lang['ip_notes_3_term']='Ograničenja';
$ec_lang['ip_notes_3_def']='Modelira jedan fiksni tlak opskrbe (nema krivulje pumpe), samo jedan testni put (ne cijelo polje), i 2-parametarsku krivulju emitera (postavite eksponent blizu 0 za približavanje emiteru s kompenzacijom tlaka). Izvještavaju se dva različita omjera jednolikosti, namjerno odvojena: q<sub>last</sub>/q<sub>avg,field</sub> je približna vrijednost standardne jednolikosti distribucije niske grupe (prosjek niske grupe ÷ srednja vrijednost populacije); no ovo dolazi iz malog modeliranog uzorka i korisnički procijenjene ispravke, umjesto iz standardnog punog statističkog uzorka polja. Osim toga, testna laterala je namjerno pretpostavljeni najgori slučaj, pa bi njezin sirovi, neispravljeni prosjek podcijenio stvarni prosjek polja i učinio da jednolikost izgleda bolje nego što jest; unos Δtlaka postoji upravo da se suprotstavi toj pristranosti. Vrijednosti jednolikosti na ili iznad 1 su i dalje moguće: to samo znači da je tlak zadnjeg emitera na ili iznad procijenjenog prosjeka polja, pa je neki drugi emiter točka najniže tlaka. To može biti zato što je zadnji emiter na nižem terenu ili zato što je procjena Δtlaka premala. q<sub>last</sub>/q<sub>design</sub> je drugačija provjera, koja ne mjeri jednolikost, prema proizvođačevu nominalnom protoku — korisna za otkrivanje sustava koji je općenito pod previsokim ili preniskim tlakom, ali to je zasebna provjera koju treba čitati uz broj jednolikosti, jer projektni/nominalni protok ne ovisi o stvarnom prosječnom radnom tlaku sustava.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. ASAE/ASABE standardi za mikro-navodnjavanje koriste isti pristup gubitka trenja s više izlaza.';
$ec_lang['ip_notes_5_term']='Projektiranje Primjene';
$ec_lang['ip_notes_5_def']='Norma primjene i tok sustava/zone koriste procijenjeni prosječan protok emitera na poljima (q<sub>avg,field</sub> — vlastiti prosječan testne laterale, ispravljeni unešenom procjenom Δtlaka), ne pogađan tok: PR = q<sub>avg,field</sub> / A<sub>e</sub>, hranjena ispravljenom modeliranom vrijednosti. Razmak i broji laterala/emitera na razini cijelog sustava su odvojeni unosi jer testni put modelira samo jednu najgoru granu, ne svaku lateralu u poljima.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Razgranata cjevovodna mreža';
$ec_lang['bpn_main_title']='Besplatni online kalkulator tlaka razgranate cjevovodne mreže (bez petlji)';
$ec_lang['bpn_main_desc']='Protok i tlak razgranate (stablaste) cjevovodne mreže';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Statička tlačna visina opskrbe: tlačna visina izvora pri nultom protoku. Razina vode u spremniku ili rezervoaru iznad kote opskrbe, ili visina zatvorenog ventila pumpe (shutoff head). Dodajte točke opskrbe 2 i 3 za definiranje krivulje pumpe ili promjenjive opskrbe; alat čita tlačnu visinu pri projektnom protoku.';
$ec_lang['bpn_elev_source']='Kota opskrbe';
$ec_lang['bpn_q_total']='Ukupni protok';
$ec_lang['bpn_q_total_tip']='Ukupni protok koji izlazi iz izvora (zbroj svih potražnji u mreži).';
$ec_lang['bpn_p_min']='Najniži tlak';
$ec_lang['bpn_p_min_tip']='Najniži nizvodni tlak bilo gdje u mreži; kritična točka isporuke.';
$ec_lang['bpn_method']='Metoda trenja';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Dionice cjevovoda';
$ec_lang['bpn_id_tip']='Naziv ove dionice cjevovoda. Druge dionice se na nju pozivaju u stupcu Uzvodni ID.';
$ec_lang['bpn_upstream']='Uzvodni ID';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID dionice koja napaja ovu. Ostavite prazno da slijedi dionicu izravno iznad (obična serijska cjevovodna linija). Unesite ID ovdje za grananje s druge dionice.';
$ec_lang['bpn_roughness_tip']='Hrapavost cijevi za odabranu metodu trenja: Manningov koeficijent n, Hazen-Williamsov koeficijent C ili Darcy-Weisbachova visina hrapavosti e (duljina). Tipična glatka plastična cijev: n oko 0,009, C oko 150, e oko 0,0015 mm.';
$ec_lang['bpn_demand']='Potražnja';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Fiksni protok isporučen na nizvodnom kraju ove dionice.';
$ec_lang['bpn_demand_mult']='Množitelj potražnje';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Istovremeno skalira potražnju svih dionica, za proračun vršnog sata ili budućeg rasta. Upotrijebite 1 za unesene potražnje.';
$ec_lang['bpn_elev_down']='NZ kota';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Protok dionice';
$ec_lang['bpn_q_line_tip']='Ukupni protok koji nosi ova dionica: vlastita potražnja plus svaka nizvodna potražnja koju napaja.';
$ec_lang['bpn_p_down']='NZ tlak';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Manometarski tlak (tlačna visina) na nizvodnom čvoru ove dionice. Negativna vrijednost (označena) znači subatmosferski tlak; provjerite projekt.';
$ec_lang['bpn_sketch_heading']='Dijagram mreže';
$ec_lang['bpn_source_label']='Izvor';
$ec_lang['bpn_line_problem']='Ova dionica nije povezana s izvorom: upućuje na nepoznati uzvodni ID, upućuje na samu sebe, ponavlja ID koji već koristi druga dionica, ili tvori petlju. Dionice koje nisu povezane ostaju neriješene.';
$ec_lang['bpn_bad_id_short']='Neispravan ID';


$ec_lang['bpn_pressure_warn']='Nizak/negativan tlak; provjerite subatmosferske uvjete';
$ec_lang['bpn_pressure_warn_short']='Nisko';
$ec_lang['bpn_notes_1_term']='Serijski prema zadanom, grananje po iznimci';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Ako je Uzvodni ID prazan, dionica slijedi onu iznad nje kao serijski cjevovod. Unesite ID uzvodne dionice da se odvojite od nje. Zadano je serijski cjevovod; stablo se tvori samo tamo gdje je unesena grana.';
$ec_lang['bpn_notes_2_term']='Samo razgranate mreže, bez petlji';
$ec_lang['bpn_notes_2_def']='Svaka dionica ima točno jednu uzvodnu dionicu (stablo). Ovaj alat ne rješava prstenaste mreže, za koje su potrebne iterativne metode (EPANET ili slično). Budući da mreža nema petlji, rješenje je izravno i točno.';
$ec_lang['bpn_notes_3_term']='Bez aktivnih regulatora tlaka';
$ec_lang['bpn_notes_3_def']='Možete dodati fiksni ventil s lokalnim gubitkom (k-vrijednost), ali ne i ventile za redukciju ili održavanje tlaka (PRV/PSV). Njihovo stanje otvoreno/zatvoreno ovisi o protoku i tlaku, što bi zahtijevalo iteraciju.';
$ec_lang['bpn_supply2_q']='Protok opskrbe 2';
$ec_lang['bpn_supply2_h']='Tlačna visina opskrbe 2';
$ec_lang['bpn_supply3_q']='Protok opskrbe 3';
$ec_lang['bpn_supply3_h']='Tlačna visina opskrbe 3';
$ec_lang['bpn_supply_pt_tip']='Neobavezne točke krivulje opskrbe 2 i 3. Unesite protok i tlačnu visinu za svaku kako biste modelirali pumpu, ili bilo koji izvor čija tlačna visina pada kako isporučuje više; alat čita tlačnu visinu pri projektnom protoku. Točka 1 iznad je statička tlačna visina pri nultom protoku. Ostavite 2 i 3 prazne za konstantnu tlačnu visinu rezervoara.';
$ec_lang['bpn_h_supply']='Tlačna visina opskrbe';
$ec_lang['bpn_h_supply_tip']='Tlačna visina izvora pri projektnom protoku, očitana s krivulje opskrbe. Jednaka unesenoj tlačnoj visini izvora kada je krivulja ravna (rezervoar).';
$ec_lang['bpn_supply1_h']='Statička tlačna visina opskrbe';
$ec_lang['lpn_main_menu']='Vodoopskrbna mreža';
$ec_lang['lpn_main_title']='Besplatno online modeliranje vodoopskrbne mreže s EPANET rješavačem';
$ec_lang['lpn_main_desc']='Analiza vodoopskrbne mreže: nacrtajte prstenastu cjevovodnu mrežu ili uvezite EPANET datoteke';
$ec_lang['lpn_title_units']='Jedinice: {units}';
$ec_lang['lpn_tool_select']='Odabir';
$ec_lang['lpn_tool_add_junction']='Čvor';
$ec_lang['lpn_tool_add_reservoir']='Rezervoar';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Spremnik';
$ec_lang['lpn_tool_add_pipe']='Cijev';
$ec_lang['lpn_tool_add_pump']='Pumpa';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Ventil';
$ec_lang['lpn_tool_add_text']='Tekst';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Lanac čvor-cijev';
$ec_lang['lpn_tool_vertices']='Točke loma';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Korisnik';
$ec_lang['lpn_tool_add_meter_tip']='Odredite točku korisnika, zatim njegov priključak: vod ili čvor. Potražnja koju dodijelite korisniku dodaje se čvoru na bližem kraju tog voda.';
$ec_lang['lpn_mode_add_meter']='Korisnik: odredite gdje se korisnik nalazi, zatim odaberite cijev ili čvor koji ga opskrbljuje. Ili pritisnite Esc za odustajanje.';
$ec_lang['lpn_pane_tab_customers']='Korisnici';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Likovi';
$ec_lang['lpn_pane_shape_closed']='Zatvoren';
$ec_lang['lpn_pane_shape_points']='Točke';
$ec_lang['lpn_customer_heading']='Korisnik {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Potražnja po priključku';
$ec_lang['lpn_field_meter_count']='Broj priključaka';
$ec_lang['lpn_field_meter_total']='Ukupna potražnja';
$ec_lang['lpn_field_meter_total_tip']='Ukupno dodano čvoru navedenom ispod.';
$ec_lang['lpn_field_meter_pipe']='Povezani element';
$ec_lang['lpn_field_meter_pipe_suggest']='Najbliži element je {id}. Unesite ovdje njegov ID da biste s njim povezali ovog korisnika.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Povezano s';
$ec_lang['lpn_field_meter_node_tip']='Čvor s kojim je ovaj korisnik povezan. Povucite točku povezivanja na cijev da ga umjesto toga opskrbite sa stanice duž te cijevi.';
$ec_lang['lpn_meter_pipe_unknown']='Ništa u ovom projektu nije nazvano {id}, pa je korisnik ostavljen ondje gdje je bio.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Nijedan obrazac u ovom projektu nije nazvan {id}, pa je korisnik ostavljen kakav je bio.';
$ec_lang['lpn_meter_placed']='Korisnik {id} dodan. Unesite njegov opis i potražnju u tablici Korisnici ili ga odaberite u načinu Odabir da otvorite njegov okvir svojstava.';
$ec_lang['lpn_field_meter_pipe_tip']='Element s kojim je povezan priključak ovog korisnika. Da biste ga promijenili, unesite ID drugog elementa ovdje ili u tablici Korisnici, ili povucite točku povezivanja na drugi element.';
$ec_lang['lpn_field_meter_station']='Položaj duž cijevi (%)';
$ec_lang['lpn_field_meter_station_tip']='Udaljenost duž cijevi do priključka, kao postotak cijevi od njezina prvog čvora do drugog. 0 je na jednom kraju, a 100 na drugom. Krug na cijevi radi isto pomoću pokazivača.';
$ec_lang['lpn_field_meter_offset']='Odmak od cijevi';
$ec_lang['lpn_field_meter_offset_tip']='Pozitivno je desno od cijevi gledano od njezina prvog čvora prema drugom. Unos vrijednosti ovdje može premjestiti korisnika na drugu stranu glavne cijevi, a priključni vod uvijek postavlja pod pravim kutom na glavnu cijev.';
$ec_lang['lpn_field_meter_lumped']='Dodano čvoru';
$ec_lang['lpn_field_meter_lumped_tip']='Najbliži čvor; potražnja ovog korisnika se ondje dodaje.';
$ec_lang['lpn_node_customers']='Potražnje korisnika';
$ec_lang['lpn_node_customers_tip']='Popis korisnika dodanih ovdje jer je ovo bio njihov najbliži čvor. Potražnje korisnika dodaju se ostalim ovdje navedenim potražnjama. Korisnik se uređuje ondje gdje se nalazi na karti ili u tablici Korisnici.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} od korisnika ({n})';
$ec_lang['lpn_customer_detached']='⚠ Ovaj korisnik nije povezan s cijevi, pa njegova potražnja nije uključena u rezultate. Izbrišite ga, ili nacrtajte cijev i premjestite korisnika na nju.';
$ec_lang['lpn_customer_fixed_head']='⚠ Bliži kraj te cijevi ima fiksnu vodenu površinu, pa ova potražnja ne utječe na simulaciju.';
$ec_lang['lpn_customer_node_inactive']='Ovaj korisnik je dodijeljen čvoru koji je u ovom scenariju neaktivan, pa njegova potražnja nije dio rješenja.';
$ec_lang['lpn_customer_detached_count']='Korisnici koji nisu povezani s cijevi ({n}). Njihova potražnja nije uzeta u obzir.';
$ec_lang['lpn_meter_pick_pipe']='Sada odaberite cijev ili čvor koji opskrbljuje ovog korisnika. Korisnik ostaje ondje gdje ste ga postavili. Pritisnite Escape za odustajanje.';
$ec_lang['lpn_inp_export_flat_customers']='EPANET datoteka nema korisnika. Potražnja korisnika u ovom projektu ({n}) zapisuje se kao redak potražnje na čvoru kojemu je svaki korisnik dodijeljen, nazvan etiketom korisnika. Datoteka ne bilježi samog korisnika: njegov položaj, cijev koja ga opskrbljuje, mjesto duž te cijevi gdje se priključak spaja ni koliko priključaka predstavlja. Ti podaci ostaju u projektu; spremite datoteku projekta da ih zadržite.';

$ec_lang['lpn_area_hint_window_start']='Odredite jedan kut prozora.';
$ec_lang['lpn_area_hint_window_go']='Odredite suprotni kut da završite.';
$ec_lang['lpn_area_hint_lasso_start']='Odredite točku za početak obrisa.';
$ec_lang['lpn_area_hint_lasso_go']='Pomičite se da nacrtate obris. Odredite posljednju točku da završite.';
$ec_lang['lpn_area_hint_polygon_start']='Odredite prvi kut poligonskog područja. Dvaput kliknite da završite.';
$ec_lang['lpn_area_hint_polygon_go']='Odredite svaki kut. Dvaput kliknite posljednji da završite.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Držite Shift dok odabirete da nastavite s postojećim odabirom, dodajući ili uklanjajući (preklapajući) ono što odabirete.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Pritisnite na kartu i povucite oko onoga što želite, zatim otpustite.';
$ec_lang['lpn_area_hint_touch_go']='Povucite oko onoga što želite, zatim otpustite da završite.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Prikaži ovo';
$ec_lang['lpn_multi_title']='{n} odabrano';
$ec_lang['lpn_multi_varies']='Razlikuje se';
$ec_lang['lpn_multi_applied']='Postavljeno {prop} na {n}.';
$ec_lang['lpn_multi_no_fields']='Ovi elementi nemaju ništa što se ovdje može zajednički postaviti.';
$ec_lang['lpn_pane_pasted']='Zalijepljene ćelije ({n}). Nepromijenjene ćelije ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Odaberite ovo područje i zalijepite retke iz proračunske tablice da ih dodate.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ID-ovi koje ovo lijepljenje mijenja ({n}). Kliknite Zalijepi da preimenujete te retke. Kliknite Odustani da ništa ne mijenjate.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Ništa nije zalijepljeno. {reasons}';
$ec_lang['lpn_pane_paste_more']='Retci s problemima koji ovdje nisu prikazani: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Redak {row}: novi redak treba ID.';
$ec_lang['lpn_pane_paste_bad_id']='Redak {row}: ID {id} sadrži razmak ili navodnik.';
$ec_lang['lpn_pane_paste_id_taken']='Redak {row}: ID {id} je već u upotrebi.';
$ec_lang['lpn_pane_paste_id_twice']='Redak {row}: ID {id} se koristi dvaput u ovom lijepljenju.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Redak {row}: novi čvor treba i {first} i {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Redak {row}: novi vod treba čvor Od i čvor Do.';
$ec_lang['lpn_pane_paste_no_node']='Redak {row}: čvor {id} još ne postoji. Prvo zalijepite svoje čvorove, zatim vodove.';
$ec_lang['lpn_pane_paste_same_ends']='Redak {row}: Od i Do su isti čvor.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Redak {row}: {text} nije valjan(a) {col}.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Redak {row}: novi Tekst treba i {first} i {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Redak {row}: {id} još nije čvor ni cijev u ovoj mreži. Prvo zalijepite njega, zatim ovaj Tekst.';
$ec_lang['lpn_pane_paste_customer_no_position']='Redak {row}: novi Korisnik treba i {first} i {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Redak {row}: novi Lik treba Točke.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Redak {row}: {text} nije popis točaka. Svaku točku napišite kao {pair}, s točkom (.) kao decimalnim znakom, a točke odvojite znakom |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Redak {row}: zatvoren Lik treba najmanje tri točke.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Redak {row}: novi Korisnik treba povezanu cijev ili čvor.';
$ec_lang['lpn_pane_paste_no_pipe']='Redak {row}: cijev {id} još ne postoji. Prvo zalijepite svoje cijevi, zatim svoje korisnike.';
$ec_lang['lpn_pane_paste_no_customer_node']='Redak {row}: čvor {id} još ne postoji. Prvo zalijepite svoje čvorove, zatim svoje korisnike.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Redak {row}: čvor {id} nema cijev na koju bi se Korisnik mogao priključiti.';
$ec_lang['lpn_pane_filled']='Ćelije popunjene prema dolje ({n}). Nepromijenjene ćelije ({skipped}).';
$ec_lang['lpn_pane_filldown']='Popuni prema dolje';
$ec_lang['lpn_pane_delete_element']='Izbriši element';
$ec_lang['lpn_pane_delete_elements']='Izbriši elemente';
$ec_lang['lpn_pane_fill_none']='Ništa u ovom odabiru ne može se popuniti prema dolje.';
$ec_lang['lpn_pane_ctrlenter_filled']='Popunjene ćelije ({n}). Nepromijenjene ćelije ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Sakrij ovaj stupac';
$ec_lang['lpn_pane_hide_cols']='Sakrij ove stupce';
$ec_lang['lpn_pane_show_all_cols']='Prikaži sve stupce';
$ec_lang['lpn_pane_sort_asc']='Razvrstaj uzlazno';
$ec_lang['lpn_pane_sort_desc']='Razvrstaj silazno';
$ec_lang['lpn_pane_manage_cols']='Upravljaj stupcima…';
$ec_lang['lpn_pane_manage_cols_title']='Upravljanje stupcima';
$ec_lang['lpn_pane_manage_cols_show']='Prikaži';
$ec_lang['lpn_pane_manage_cols_up']='Pomakni gore';
$ec_lang['lpn_pane_manage_cols_down']='Pomakni dolje';
$ec_lang['lpn_pane_manage_cols_top']='Pomakni na početak';
$ec_lang['lpn_pane_manage_cols_bottom']='Pomakni na kraj';
$ec_lang['lpn_pane_manage_cols_width']='Širina (em)';
$ec_lang['lpn_pane_width_tip']='Širine stupaca spremaju se u ovom pregledniku, ne u projektu. Dvaput kliknite razdjelnik stupca da vratite zadanu širinu.';
$ec_lang['lpn_pane_colmenu_tip']='Sakrij ili upravljaj stupcima';
$ec_lang['lpn_tool_area_window']='Odaberi prozor';
$ec_lang['lpn_tool_area_lasso']='Odaberi laso';
$ec_lang['lpn_tool_area_polygon']='Odaberi poligon';
$ec_lang['lpn_tool_delete']='Izbriši';
$ec_lang['lpn_tool_zoom_extent']='Prikaži sve';
$ec_lang['lpn_tool_zoom_selection']='Zumiraj na odabir';
$ec_lang['lpn_tool_zoom_window']='Zumiraj prozor';
$ec_lang['lpn_zoom_in']='Uvećaj';
$ec_lang['lpn_zoom_out']='Umanji';
$ec_lang['lpn_field_text_bold']='Podebljani tekst';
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
$ec_lang['lpn_field_text_anchor']='Priključeno na';
$ec_lang['lpn_field_text_align']='Vodoravno poravnanje';
$ec_lang['lpn_field_text_align_left']='Lijevo';
$ec_lang['lpn_field_text_align_center']='Sredina';
$ec_lang['lpn_field_text_align_right']='Desno';
$ec_lang['lpn_field_text_valign']='Okomito poravnanje';
$ec_lang['lpn_field_text_valign_top']='Vrh';
$ec_lang['lpn_field_text_valign_middle']='Sredina';
$ec_lang['lpn_field_text_valign_bottom']='Dno';
$ec_lang['lpn_field_text_rotation']='Kut (stupnjevi)';
$ec_lang['lpn_field_text_match_pipe']='Okreni prema kutu najbližeg voda';
$ec_lang['lpn_field_text_flip']='Zakreni za 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Pričvršćeno na';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Ovaj je tekst postavljen dovoljno blizu elementa da ga prati, pa se pomiče s tim elementom i ima izvodnicu. Tekst na izvodnici preuzima svoje vodoravno i okomito poravnanje sa strane na kojoj se nalazi, zato ta dva retka nisu ponuđena dok je pridružen.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Koeficijent emitera';
$ec_lang['lpn_field_emitter_tip']='Dodatni istok koji ovisi o tlaku, za prskalicu, otvoreni izlaz ili modelirano curenje. Protok koji oslobađa jest ovaj koeficijent pomnožen tlakom podignutim na eksponent emitera, koji se postavlja jednom za cijelu mrežu pod Postavke, Proračun, Hidraulika. Ostavite prazno na običnom čvoru.';
$ec_lang['lpn_field_elev']='Kota';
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
$ec_lang['lpn_field_head']='Tlačna visina';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Razina vodene površine u rezervoaru, izražena kao visina, a ne kao tlak. Ostavite prazno da vodena površina bude na koti rezervoara.';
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
$ec_lang['lpn_field_tank_base_elev']='Kota dna';
$ec_lang['lpn_field_tank_base_elev_tip']='Kota dna spremnika, od koje se mjere dubina vode i volumen. Ako je prazno, dno je na koti terena.';
$ec_lang['lpn_tank_ground_elev_tip']='Kota terena na spremniku. Tlak u spremniku mjeri se od ove kote, kao u čvoru.';
$ec_lang['lpn_field_tank_level']='Početna dubina';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Dubina vode u spremniku, mjerena od dna spremnika prema gore. Razina vodene površine jednaka je koti dna spremnika uvećanoj za ovu dubinu.';
$ec_lang['lpn_field_tank_minlevel']='Najmanja dubina vode';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Dubina vode pri kojoj se spremnik smatra praznim, mjerena od dna spremnika prema gore.';
$ec_lang['lpn_field_tank_maxlevel']='Najveća dubina vode';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Dubina vode pri kojoj je spremnik pun, mjerena od dna spremnika prema gore.';
$ec_lang['lpn_field_tank_diameter']='Promjer spremnika';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Širina spremnika od jedne strane do druge. Izražava se u istim jedinicama kao kota, a ne u jedinicama promjera cijevi. Određuje koliko vode zadana dubina sadrži.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Kota vodene površine u spremniku: kota dna uvećana za dubinu vode.';
$ec_lang['lpn_close']='Zatvori';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Usidri lijevo od karte';
$ec_lang['lpn_dock_right']='Usidri desno od karte';
$ec_lang['lpn_dock_float']='Plutajuće';
$ec_lang['lpn_dock_autohide']='Automatsko skrivanje';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Svojstva';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Ništa nije odabrano. Odaberite element na karti da vidite njegova svojstva.';
$ec_lang['lpn_empty_hint']='Upotrijebite Datoteka, Novi projekt da otvorite primjer. Ili počnite dodavanjem rezervoara, čvora i cijevi s alatne trake.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Vaša mreža je netaknuta.';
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
$ec_lang['lpn_examples_welcome']='Dobrodošli u modeliranje vodoopskrbne mreže, s EPANET rješavačem';
$ec_lang['lpn_examples_heading']='Otvorite kopiju primjera';
$ec_lang['lpn_examples_sub']='Svaki primjer otvara se kao kopija. Uredite je i spremite ili otvorite novu kopiju da počnete iznova.';
$ec_lang['lpn_examples_open']='Otvori';
$ec_lang['lpn_examples_menu']='Otvori primjer…';
$ec_lang['lpn_examples_blank']='Ili počnite ovdje';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Čvorovi: {nodes}, vodovi: {links}';
$ec_lang['lpn_examples_failed']='Primjere nije bilo moguće učitati. Upotrijebite Datoteka, Novi projekt da započnete crtež.';
$ec_lang['lpn_examples_loading']='Učitavanje primjera…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Ispravi nešto';
$ec_lang['lpn_help_notes']='Napomene na ovoj stranici';
$ec_lang['lpn_guide_about_heading']='O ovom kalkulatoru';
$ec_lang['lpn_guide_group_from']='Iz izbornika {menu}';
$ec_lang['lpn_guide_menu_named']='Izbornik {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Tablice i tipkovnički prečaci';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Priručnik';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Sadržaj';
$ec_lang['lpn_guide_rail_hide']='Sakrij sadržaj';
$ec_lang['lpn_guide_rail_show']='Prikaži sadržaj';
$ec_lang['lpn_guide_search']='Pretraži priručnik';
$ec_lang['lpn_guide_boxes_heading']='Okviri';
$ec_lang['lpn_guide_boxes_intro']='Svaki okvir može se pomicati, mijenjati mu se veličina, usidriti lijevo ili desno od karte ili zatvoriti. Znak ? u naslovnoj traci okvira otvara njegovu pomoć.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Kada pokazivač napusti okvir bez fokusa, okvir se skriva nakon kratke odgode. Okvir s fokusom skriva se kada kliknete izvan njega, pritisnete Esc ili tipkom Tab izađete iz njega dok je pokazivač drugdje.';
$ec_lang['lpn_guide_box_help']='Pomoć za ovaj okvir';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Okvir {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Zatamnjen naziv je gumb koji je trenutačno skriven na alatnoj traci.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Prikazuje svojstva odabranog elementa ili više odabranih elemenata. Okvir se otvara pokraj odabira ili na mjestu na koje je zadnje pomaknut. Uređena vrijednost odmah mijenja mrežu, a s njom se ažuriraju oznaka elementa na karti i ploča Tablice. Izračunati rezultati prikazani su kao retci samo za čitanje i ne mogu se uređivati.';
$ec_lang['lpn_guide_text_find_popup']='Pronalazi elemente koji zadovoljavaju uvjet, primjerice sve cijevi manje od 8 in ili sve čvorove s tlakom ispod 40 psi, a može promijeniti jedno svojstvo na svima njima u jednoj operaciji. Koristite ga za provjeru modela prije rješavanja (kota koja nedostaje, promjer unesen u pogrešnoj jedinici), za popis problematičnih lokacija nakon rješavanja (nizak tlak, velika brzina) i za jedan ispravak na mnogo elemenata.\n\nPopisi Što pretražiti, Svojstvo, Uvjet i Vrijednost grade jedan uvjet i zapisuju ga kao redak teksta u okviru Upit. Redak se može i izravno uređivati, a popisi ga prate. Upit koji se popisima ne može izraziti, primjerice dva uvjeta povezana veznikom ILI, skriva popise dok ne kliknete gumb Umjesto toga koristi kontrole. Za pretraživanje pritisnite Enter u okviru Upit ili kliknite gumb Pronađi.';
$ec_lang['lpn_guide_text_settings_box']='Sadrži postavke otvorenog projekta i ovog preglednika, raspoređene po odjeljcima. Odaberite Voda, Postavke da ga otvorite. Dva gumba, Vrati zadane vrijednosti i Počni iznova, vraćaju postavke na početno stanje. Okvir se može pretraživati: upišite jednu ili više riječi u Pretraži postavke da se prikažu samo postavke koje spominju sve te riječi. Položaj i veličina ovog okvira čuvaju se samo u ovom pregledniku.';
$ec_lang['lpn_guide_text_library_box']='Sadrži obrasce, krivulje, vrste cijevi, popise armature, kontrole i pravila projekta, svaku u svom odjeljku. Odaberite Voda, Knjižnice da ga otvorite. Element upućuje na obrazac, krivulju, vrstu cijevi ili popis armature pomoću ID-a te stavke, a stavka se ovdje stvara, uređuje i briše. Sve se sprema s projektom, a Poništi poništava uređivanje učinjeno ovdje. Položaj i veličina okvira čuvaju se samo u ovom pregledniku.';
$ec_lang['lpn_guide_text_energy_box']='Izvještava o potrošnji energije, vršnoj snazi i trošku svake pumpe tijekom posljednje simulacije produljenog razdoblja, na temelju učinkovitosti svake pumpe i cijene energije postavljene u Postavke, Energija. Potrebni su Ukupno vrijeme rada u Postavkama i riješena mreža. Ne mijenja mrežu.';
$ec_lang['lpn_guide_text_contour_box']='Upravlja konturnim prikazom na karti, nacrtanim iz svojstva čvora odabranog u Boji čvorove prema, u shemi boja odabranoj u Postavke, Vizualizacija, Boje čvorova: ispuna i njezina neprozirnost, koliko daleko od svake cijevi boja seže te razmak izolinija i oznake. Uz Bez boje nema svojstva za prikaz i ništa se ne crta. Prikaži crtež crta ili skriva prikaz i ne mijenja nijednu drugu postavku; boje čvorova ostaju kakve jesu. Mijenja samo prikaz, ne i mrežu.';
$ec_lang['lpn_guide_text_scncmp_box']='Rješava svaki scenarij označen u Upravitelju scenarija, sve njih osim ako su oznake uklonjene, na kopiji crteža, te za svaki u tablici prikazuje broj zamjena, množitelj potražnje, ukupno vrijeme rada, hidraulički vremenski korak, najniži tlak i najveću brzinu. Odaberite Voda, Izvještaji, Usporedba scenarija da ga otvorite. Usporedba počinje kad se okvir otvori i ponovno počinje nakon svakog uređivanja dok je okvir otvoren.\n\nNe mijenja projekt, a otvoreni scenarij ostaje kakav je bio.';
$ec_lang['lpn_guide_text_rptbox']='Prikazuje tekstualni izvještaj koji je napisao EPANET mehanizam za posljednju simulaciju produljenog razdoblja, uključujući upozorenja i sažetak mreže. Svaka simulacija produljenog razdoblja zamjenjuje ga; rješavanje u jednom trenutku ne zamjenjuje ga, a ni uređivanje ne briše prethodni izvještaj.';
$ec_lang['lpn_guide_text_status_box']='Navodi, redom po vremenu, svaku promjenu tijekom posljednje simulacije produljenog razdoblja: otvaranje ili zatvaranje pumpe, ventila ili cijevi, početak punjenja ili pražnjenja spremnika ili njegovo punjenje ili pražnjenje do kraja te svaki vremenski korak koji nije potpuno konvergirao. Navode se samo promjene, a ne svaki vremenski korak.';
$ec_lang['lpn_guide_text_full_box']='Navodi svaki čvor i svaki vod u svakom izvještajnom vremenskom koraku, u jedinicama prikazanima na ploči Tablice. Bez simulacije produljenog razdoblja prikazuje trenutno rješenje u jednom trenutku. Preuzimanje, kopiranje ili ispis obuhvaća sve vremenske korake, a tablica prikazuje jedan po jedan.';
$ec_lang['lpn_guide_text_calib_box']='Uspoređuje datoteku terenskih mjerenja s izračunanim rezultatima na istim lokacijama i u istim trenucima, po jedna datoteka za svaki parametar. Datoteka se drži samo za tekuću sesiju i ne sprema se s projektom.';
$ec_lang['lpn_guide_text_hotkeys_popup']='Priručnik. Njegovi odjeljci su Korištenje priručnika, Alatna traka, Izbornici, Karta, Snimka zaslona, Tablice, Okviri, O ovom kalkulatoru i Napomene o ovoj stranici. Alatna traka i Izbornici navode svaki gumb alatne trake i svaki redak izbornika s tipkovničkim prečacem, Okviri imaju stavku za svaki okvir, a ostali odjeljci opisuju što stranica radi. Odabir retka pokazuje gdje se ta kontrola nalazi; nikada je ne pokreće. Za pretraživanje pritisnite Ctrl+K ili pritisnite / dok priručnik ima fokus. Ctrl+K ne pretražuje dok je otvoreno pitanje.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Jezik upita';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Opseg.Svojstvo uvjet vrijednost</code></td><td>Jedan uvjet. Opseg je Sve, Čvor, Rezervoar, Spremnik, Cijev, Pumpa, Ventil, Tekst, Korisnik ili Izvor. Svojstvo je bilo koja stavka na popisu <strong>Svojstvo</strong> za taj opseg.</td></tr><tr><td>Uvjeti</td><td>jednako, veće od, manje od, sadrži, n najvećih, n najmanjih i prazno. Sadrži se odnosi samo na tekst. U n najvećih i n najmanjih n je broj, kao u 5 najvećih. Sa samim slovom n, kao u <code>Pipe.Velocity n highest</code>, ili s praznim poljem <strong>Vrijednost</strong> navodi se 10 elemenata. Prazno pronalazi elemente koji nemaju vrijednost svojstva. Povezanost ima četiri uvjeta i ne prima vrijednost.</td></tr><tr><td>Vrijednosti</td><td>Broj se upisuje bez jedinice, u jedinici prikazanoj u <strong>Svojstvima</strong> i na ploči <strong>Tablice</strong>: 40, a ne 40 psi. Tekst, uključujući ID, stavlja se u jednostruke ili dvostruke navodnike: <code>\'60\'</code>.</td></tr><tr><td>I, ILI i zagrade</td><td>Veznik I izračunava se prije veznika ILI, a zagrade grupiraju uvjete. NOT nije dostupan.</td></tr><tr><td>Pisanje</td><td>Velika i mala slova se ne razlikuju. Engleske riječi prihvaćaju se u svakom jeziku, pa se upit kopiran iz ovog priručnika izvodi na stranici na bilo kojem jeziku.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Primjeri na Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Otvorite primjer Net3 da biste ih slijedili. Tlak je u psi, a brzina u ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>Čvor 60 i cijev 60. Čvor i cijev mogu imati isti ID, pa pretraga ID-a pod Sve može vratiti više od jednog elementa.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Čvorovi 10, 40, 50, 20 i 153, najprije najniži tlak. Čvor 10 ima -0,6 psi, negativan tlak koji zahtijeva provjeru.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Cijevi 60, 125, 329, 123 i 149, najprije najveća brzina. Cijev 60 prenosi 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Čvorovi 10, 20, 40 i 50 te cijevi 60, 125 i 329: niski tlakovi i velike brzine na jednom popisu.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Čvorovi 10, 20, 40 i 50, niski tlakovi na visokom terenu. Oba uvjeta moraju se odnositi na istu vrstu elementa: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> ne podudara se ni s čim, jer nijedan element nije istodobno čvor i cijev.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>Cijev 330, jedina cijev koja je zatvorena u datoteci Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Ništa, u datoteci kakva se distribuira. Sa zatvorenom cijevi 247 (vidi Zamijeni i Poništi), čvorovi 215, 217, 219 i 225: čvorovi koje bi puknuće na cijevi 247 ostavilo bez opskrbe. Ponavljanje ovoga za svaku cijev je analiza kritičnosti.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Rezultati, odabir i Tablice';
$ec_lang['lpn_guide_find_results_def']='<p>Pronađeni elementi navedeni su ispod gumba <strong>Pronađi</strong>. Veće od i n najvećih navode najprije najvišu vrijednost, manje od i n najmanjih najprije najnižu, a ostali uvjeti navode po pronađenoj vrijednosti, zatim po ID-u. Upit s veznikom I ili ILI navodi čvorove, zatim veze, svaku skupinu po ID-u. Jedno podudaranje odmah se prikazuje na karti. Odaberite redak da karta bude usredotočena na taj element. Ako ništa nije odabrano, element se i odabire; ako jest, element se ističe, a odabir se ne mijenja. Shift+klik ili Ctrl+klik na redak dodaje ga u odabir ili ga uklanja. <strong>Pronađi</strong> sam ne odabire sva podudaranja.</p><p>Gumb <strong>Filtriraj u trenutnoj tablici</strong> primjenjuje isti upit na ploču <strong>Tablice</strong>. Svaka tablica na koju se upit odnosi prikazuje samo podudarne retke, s upitom i brojem redaka iznad njih. Da biste na karti odabrali sva podudaranja, odaberite te retke i u izborniku desnog klika odaberite <strong>Odaberi na karti</strong>. Filtar tablice ne sprema se s projektom i prestaje kada se stranica ponovno učita. Redak uređen tako da se više ne podudara ostaje u tablici, zatamnjen i označen znakom upozorenja, dok ponovno ne pritisnete gumb <strong>Filtriraj u trenutnoj tablici</strong>.</p>';
$ec_lang['lpn_guide_find_replace_term']='Zamijeni i Poništi';
$ec_lang['lpn_guide_find_replace_def']='<p>Dio okvira <strong>Promijeni pronađeno</strong> upisuje jedno svojstvo na svaki element koji je upit pronašao. Odaberite svojstvo na popisu <strong>Svojstvo koje treba promijeniti</strong>, unesite novu vrijednost u okvir <strong>Nova vrijednost</strong> u prikazanoj jedinici i kliknite gumb <strong>Zamijeni</strong>. Okvir tada navodi koliko bi se elemenata promijenilo, ne računajući one koji već imaju novu vrijednost. Kliknite gumb <strong>Promijeni ih</strong> da primijenite promjenu ili <strong>Odustani</strong>. Jedno <strong>Poništi</strong> poništava cijelu zamjenu.</p><p>Primjer na Net1: <code>Pipe.Diameter below 10</code> pronalazi cijevi 31, 122, 113 i 121. Odaberite <strong>Promjer</strong>, unesite 10 i kliknite <strong>Zamijeni</strong>; okvir prikazuje „Promijeniti 4 elementa?”. Kliknite <strong>Promijeni ih</strong> da sve četiri cijevi postavite na 10 in. Jedno <strong>Poništi</strong> vraća ih na 6 i 8 in.</p><p>Primjer na Net3: <code>Pipe.ID equal to \'247\'</code> pronalazi cijev 247. Odaberite <strong>Zatvoreno</strong> na popisu <strong>Svojstvo koje treba promijeniti</strong>, ponovno odaberite <strong>Zatvoreno</strong> na popisu <strong>Nova vrijednost</strong>, pa kliknite <strong>Zamijeni</strong>, zatim <strong>Promijeni ih</strong>, da zatvorite cijev za gornji primjer povezanosti. <strong>Poništi</strong> je ponovno otvara.</p><p><strong>Zamijeni</strong> zahtijeva jednu vrstu elementa, pa pod Sve najprije odaberite vrstu elementa na popisu <strong>Što pretražiti</strong>. U scenariju koji nije Baza zamjena se pohranjuje u tom scenariju, kao i isto uređivanje u <strong>Svojstvima</strong>. Gdje su dostupne Mapbox kote, <strong>Kota</strong> se može zamijeniti iz Mapbox DEM-a umjesto upisane vrijednosti.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Vrijednosti se uspoređuju u punoj preciznosti, a navode na četiri decimale. Jednako se rijetko podudara s izračunanim rezultatom; koristite veće od i manje od.</li><li>Tlak, tlačna visina, protok, brzina i ostali rezultati su oni posljednjeg izračuna. Kada je isključena postavka <strong>Izračunavaj automatski</strong>, opisuju mrežu kakva je bila pri posljednjem pritisku na <strong>Izračunaj</strong>.</li><li>Veće od i manje od na tekstu koriste rječnički poredak, a brojevi se poredaju brojčano: na Net1, <code>Junction.ID above \'20\'</code> pronalazi čvorove 21, 22, 23, 31 i 32.</li><li>Pod <strong>Sve</strong> nude se samo ID, <strong>Opis</strong>, <strong>Etiketa</strong> i <strong>Povezanost</strong>. Odaberite vrstu elementa na popisu <strong>Što pretražiti</strong> da biste vidjeli cijeli popis njezinih svojstava.</li><li>Stavka Tekst nema ID. <strong>Pretražite</strong> je po njezinim riječima, kao u <code>Text.Text contains \'pump\'</code>.</li><li>Četiri uvjeta u <strong>Povezanost</strong> za čvor su nema veza na čvoru, nema otvorenih veza na čvoru, nema puta preko veza do izvora i nema otvorenog puta do izvora. Izvor je rezervoar ili spremnik.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='Čemu služi scenarij';
$ec_lang['lpn_guide_scn_use_def']='<p>Scenariji spremaju mnogo projektnih rješenja, prikaza ili situacija u istom projektu, kao što su prosječan dan, maksimalan dan, vršni sat, slika za prikaz u izvještaju, isključen glavni cjevovod ili predložena zamjena. Mreža se crta jednom, u scenariju Baza. Svaki drugi scenarij sadrži samo svoje zamjene, vrijednosti koje se razlikuju od scenarija od kojeg nasljeđuje, a sve ostalo čita iz tog scenarija. Uređivanje scenarija Baza zato dopire do svakog scenarija koji nije zamijenio tu vrijednost.</p><p>Novi projekt počinje sa šest gotovih scenarija: 1. Test protoka: statički, 2. Test protoka: srednji, 3. Test protoka: maksimalni, 4. Prosječan dan, 5. Maksimalan dan i 6. Vršni sat. To su obični scenariji koji se mogu preimenovati, uređivati i brisati. Svaki počinje s jednom zamjenom, svojim množiteljem potražnje: 1 za testove protoka i Prosječan dan, 2 za Maksimalan dan i 3 za Vršni sat. Množitelji su privremene vrijednosti koje treba zamijeniti vrijednostima sustava koji se modelira. Projekt otvoren iz datoteke, uključujući svaki primjer, ili uvezen iz EPANET datoteke ima samo Bazu.</p><p>Protupožarni protok provjerava se u okviru <strong>Analiza protupožarnog protoka</strong>, koji ispituje svaki čvor ili odabrane čvorove. Maksimalan dan je scenarij koji je obično otvoren kad se ona pokrene.</p>';
$ec_lang['lpn_guide_scn_open_term']='Otvoreni scenarij';
$ec_lang['lpn_guide_scn_open_def']='<p>Gumb <strong>Scenarij</strong> u statusnoj traci ispod karte navodi otvoreni scenarij i broji njegove zamjene, kao u Scenarij: Baza | <strong>Br. zamjena</strong>: 0. Kliknite ga ili odaberite <strong>Voda</strong>, <strong>Scenariji</strong> da promijenite scenarij ili da dodate, kopirate, preimenujete ili izbrišete scenarij. Svaki scenarij na popisu prikazuje broj svojih zamjena u zagradama, a kvačica je uz otvoreni. Redak <strong>Upravitelj scenarija</strong> otvara stablo scenarija i alternativa ili, dok je označen <strong>Osnovni način</strong>, samo popis scenarija.</p><p>Crtež, oznake, <strong>Svojstva</strong>, <strong>Tablice</strong> i rezultati pripadaju otvorenom scenariju, a stranica rješava samo otvoreni scenarij. <strong>Usporedba scenarija</strong>, opisana u svojoj stavci, rješava ostale na kopijama. Otvoreni scenarij sprema se s projektom.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Gdje se zamjene vide';
$ec_lang['lpn_guide_scn_marks_def']='<p>Na karti je element koji u otvorenom scenariju ima zamjenu zaokružen jantarnim prstenom, a element koji zamjenu nasljeđuje od nadređenog scenarija ili alternative zaokružen je isprekidanom sivom crtom. Za potražnju, promjer, hrapavost, koeficijent lokalnog gubitka i duljinu prsten se pojavljuje samo dok <strong>Postavke</strong>, <strong>Vizualizacija</strong>, <strong>Oznake čvorova</strong> ili <strong>Oznake vodova</strong> prikazuju tu vrijednost na karti; zamjena bilo kojeg drugog svojstva uvijek ima svoj prsten. U <strong>Tablicama</strong> ćelija koja sadrži vrijednost postavljenu u otvorenom scenariju s lijeve strane ima punu točku i strelicu opisane u nastavku, a one rade kao u <strong>Svojstvima</strong>. Njezin savjet prikazuje alternativu koja je drži, kao u Fizička alt.: Veći cjevovod. <strong>Prikaži scenarije</strong>, u izborniku ćelije tablice, navodi svaki element jednom za svaki scenarij.</p><p>Svaki redak <strong>Svojstava</strong> koji scenarij može zamijeniti ima oznaku s lijeve strane. Puna točka znači da otvoreni scenarij zamjenjuje vrijednost; kliknite je da uklonite zamjenu. Strelica iznad pune točke gura zamjenu prema gore: kliknite je i, nakon potvrde koja navodi kamo vrijednost ide, ovdje se uklanja i unosi u nadređeni scenarij. Šuplja točka znači da je vrijednost naslijeđena; kliknite je da prikazanu vrijednost učinite zamjenom. Trokut znači da scenariji ispod ovog zamjenjuju vrijednost; kliknite ga da uklonite njihove zamjene, nakon potvrde. Ispod zamijenjenog retka nalazi se ono što Ukloni vraća, kao u Ukloni vraća 18 in, vrijednost u Bazi. Okvir <strong>Postavke</strong> ima samo punu točku i trokut, jer upisivanje vrijednosti ondje stvara zamjenu.</p><p>Da sakrijete prstenove, uklonite oznaku s <strong>Prikaži oznake zamjena na karti</strong> u <strong>Postavke</strong>, <strong>Stranica</strong>, ili odaberite <strong>Karta</strong>, <strong>Čista karta</strong>. Oboje se čuva u ovom pregledniku, a ne u projektu. <strong>Tablice</strong> označavaju zamjene u oba slučaja.</p>';
$ec_lang['lpn_guide_scn_make_term']='Stvaranje i uklanjanje zamjena';
$ec_lang['lpn_guide_scn_make_def']='<p>Kad je otvoren scenarij različit od Baze, uređivanje vrijednosti koju scenariji mogu zamijeniti sprema se kao zamjena u otvorenom scenariju, ma kako bilo učinjeno: upisivanjem u <strong>Svojstva</strong>, uređivanjem ćelije u <strong>Tablicama</strong>, <strong>Zamijeni</strong> u <strong>Pronađi i zamijeni</strong>, povlačenjem čvora ili unosom njegovih koordinata, <strong>Promijeni vrstu</strong> (nova vrsta je zamjena) ili <strong>Zalijepi svojstva na odabrane</strong>. Postavka upisana u okvir <strong>Postavke</strong> sprema se kao zamjena kad scenariji mogu zamijeniti tu postavku. Baza se ne mijenja. U Bazi ista uređivanja mijenjaju samu mrežu i dopiru do svakog scenarija koji nije zamijenio vrijednost.</p><p><strong>Izbriši</strong> djeluje drukčije. U scenariju <strong>Izbriši</strong> ne uklanja element koji postoji u Bazi. Čini element neaktivnim u otvorenom scenariju, a kada je element čvor, neaktivnim čini i njegove cijevi, i poruka to navodi. Element je i dalje u crtežu i u ostalim scenarijima. Element nacrtan dok je scenarij otvoren neaktivan je u Bazi i aktivan u tom scenariju, a <strong>Izbriši</strong> u tom scenariju ga uklanja. Brisanje elementa u Bazi briše i njegove zamjene u svakom scenariju, nakon pitanja koje ih broji. Lik slijedi isto pravilo kao element. Korisnici ne pripadaju nijednom scenariju i brišu se potpuno.</p><p>Redak <strong>Upravitelj zamjena</strong> na popisu <strong>Scenariji</strong> otvara popis svake zamjene otvorenog scenarija po kategorijama, svaku uz naslijeđenu vrijednost koju zamjenjuje. Grafikon vremenskog niza na karti koji je scenarij otvorio, pomaknuo ili promijenio zaseban je redak. Označite retke i kliknite <strong>Ukloni odabrane zamjene</strong>, kliknite <strong>Ukloni vrijednost scenarija</strong> u jednom retku ili kliknite <strong>Ukloni sve zamjene</strong>. Svaka se vrijednost tada vraća na naslijeđenu vrijednost, a <strong>Poništi</strong> to poništava. Odaberite ID na popisu da odete na element na karti. Točka u <strong>Svojstvima</strong> i redak <strong>Ukloni vrijednost scenarija</strong> u izborniku ćelije <strong>Tablica</strong> uklanjaju po jednu zamjenu.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Što scenarij može i ne može zamijeniti';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Svojstva</strong></td><td>Svako svojstvo čvora ili voda osim niže navedenih, uključujući položaj, je li aktivan i vrstu (<strong>Promijeni vrstu</strong>). Tekst može zamijeniti svoje riječi, položaj, veličinu, poravnanje, podebljanje, kut i je li prikazan. Lik može zamijeniti samo je li prikazan. Prilagođeno svojstvo uvijek se može zamijeniti. Svojstva su razvrstana u kategorije <strong>Fizičko</strong>, <strong>Potražnja</strong>, <strong>Aktivna topologija</strong>, <strong>Početne postavke</strong>, <strong>Sastojak</strong>, <strong>Protupožarni protok</strong>, <strong>Trošak energije</strong>, <strong>Prilagođena svojstva</strong>, Tekst, <strong>Prikaz</strong> i <strong>Izračun</strong>.</td></tr><tr><td><strong>Postavke</strong></td><td>Postavke spremljene s projektom, osim niže navedenih: opcije izračuna (na primjer množitelj potražnje, ukupno vrijeme rada, hidraulički vremenski korak i metoda trenja), zadani obrazac potražnje, vrijednosti koje dobivaju novi elementi i postavke prikaza (veličine, boje, oznake, izolinije, pogled na kartu i grafikoni vremenskog niza na karti).</td></tr><tr><td><strong>Jednako u svakom scenariju</strong></td><td>ID, <strong>Opis</strong> i <strong>Etiketa</strong> elementa; krajnji čvorovi i lomovi voda; Korisnici i točke Lika; jedinice i koordinatni sustav; te sadržaj <strong>Knjižnica</strong> (obrasci, krivulje, vrste cijevi, popisi armature, kontrole i pravila). Uređivanje bilo čega od toga mijenja svaki scenarij. Scenarij može uputiti element na drugu krivulju, vrstu cijevi, popis armature ili obrazac, ali ne može promijeniti što je u njima.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Primjer na Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Otvorite primjer Net1. Usporedba u nastavku navodi i vlastite scenarije primjera, Maksimalan dan, Vršni sat i njihove podređene scenarije puknuća glavnog cjevovoda, koji se ovdje ne koriste. Odaberite <strong>Voda</strong>, <strong>Scenariji</strong>, <strong>Novi scenarij…</strong>, upišite Veći cjevovod i kliknite <strong>U redu</strong>. Odaberite Cijev 10 na karti i u <strong>Svojstvima</strong> unesite 24 za <strong>Promjer</strong>; Baza ima 18 in., što je prikazano ispod polja kao Bazni scenarij: 18. Odaberite Bazu na popisu <strong>Scenariji</strong>, ponovno odaberite <strong>Novi scenarij…</strong>, upišite Maksimalan dan 1,8 i unesite 1,8 za <strong>Množitelj potražnje</strong> u <strong>Postavke</strong>, <strong>Izračun</strong>, <strong>Hidraulika</strong>. Zatim odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Usporedba scenarija</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Najniži tlak</strong></td><td colspan="3"><strong>Najveća brzina</strong></td></tr><tr><td><strong>Scenarij</strong></td><td><strong>Br. zamjena</strong></td><td><strong>Množitelj potražnje</strong></td><td><strong>Čvor</strong></td><td><strong>Tlak (psi)</strong></td><td><strong>Vrijeme (hr)</strong></td><td><strong>Vod</strong></td><td><strong>Brzina (ft/sec)</strong></td><td><strong>Vrijeme (hr)</strong></td></tr><tr><td>Baza</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2,76</td><td>16:00</td></tr><tr><td>Veći cjevovod</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2,87</td><td>16:00</td></tr><tr><td>Maksimalan dan 1,8</td><td>1</td><td>1,8</td><td>N32</td><td>15,78</td><td>9:00</td><td>L10</td><td>3,49</td><td>9:00</td></tr></tbody></table><p>Ukupno vrijeme rada je 24:00 u svima, pa su najniži tlak i najveća brzina ekstremi tijekom dana, u prikazano vrijeme. Veći cjevovod podiže najniži tlak za oko 1 psi. Množitelj 1,8 spušta ga na 15,78 psi u 9:00, a najveća brzina prelazi na Cijev 10. Svaki ovdje izrađeni scenarij ima jednu zamjenu, a Baza zadržava svoje vrijednosti.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Što valja zapamtiti';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Zamjena jednaka naslijeđenoj vrijednosti i dalje je zamjena. Ona se broji, a <strong>Upravitelj zamjena</strong> je označava (isto).</li><li><strong>Osnovni način</strong> je postavka ovog preglednika, a ne projekta. Onemogućen je za projekt čije scenarije i alternative ne može prikazati. Alternative i <strong>Upravitelj scenarija</strong> opisani su u pomoći na vrhu ove stavke.</li><li><strong>Poništi</strong> čuva 20 koraka. Svaki korak vraća scenarije i otvoreni scenarij zajedno s crtežom, pa se dodavanje, preimenovanje i brisanje scenarija može poništiti.</li><li>Izvoz EPANET datoteke zapisuje samo otvoreni scenarij, s vrijednostima i položajima čvorova koje taj scenarij čita. Sami scenariji bilježe se samo u projektnoj datoteci.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Što tablica sadrži';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Scenarij</td><td>Naziv scenarija. Otvoreni scenarij označen je s (trenutno otvoren).</td></tr><tr><td><strong>Br. zamjena</strong></td><td>Zamjene samog scenarija, brojene kao na popisu <strong>Scenariji</strong>. Opcija izračuna poput množitelja potražnje broji se kao jedna, a broji se i zamjena jednaka naslijeđenoj vrijednosti.</td></tr><tr><td><strong>Množitelj potražnje</strong>, <strong>Ukupno vrijeme rada</strong>, <strong>Hidraulički vremenski korak</strong></td><td>Vrijednosti uz koje je scenarij riješen, njegove vlastite ili one projekta. Scenarij ustaljenog stanja za vremenski korak prikazuje crticu.</td></tr><tr><td><strong>Najniži tlak</strong>: <strong>Čvor</strong>, <strong>Tlak</strong>, <strong>Vrijeme (hr)</strong></td><td>Najniži tlak u čvoru, u tri stupca: ID čvora, tlak i vrijeme u kojem se javlja. Rezervoari i spremnici izostavljeni su jer svaki ima nepromjenjivu tlačnu visinu.</td></tr><tr><td><strong>Najveća brzina</strong>: Vod, <strong>Brzina</strong>, <strong>Vrijeme (hr)</strong></td><td>Najveća brzina u cijevi ili ventilu, u tri stupca: ID voda, brzina i vrijeme u kojem se javlja. Pumpe su izostavljene.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Scenariji ustaljenog stanja i produljenog razdoblja';
$ec_lang['lpn_guide_cmp_run_def']='<p>Scenarij s <strong>ukupnim vremenom rada</strong> većim od 0 pokreće se kroz cijelo razdoblje pomoću EPANET mehanizma. Njegov najniži tlak i najveća brzina su ekstremi kroz svaki vremenski korak, svaki prikazan sa svojim vremenom. Scenarij s <strong>ukupnim vremenom rada</strong> 0 rješava se u jednom trenutku. Ukupno vrijeme rada jedna je od opcija koje scenarij može zamijeniti, pa jedna tablica može sadržavati obje vrste.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Scenarij koji se ne može riješiti prikazuje razlog umjesto svoja dva rezultata, na primjer da čvor nema put do izvora nakon što je cijev postala neaktivna. Ostali se scenariji i dalje rješavaju. Scenarij koji nije konvergirao prikazuje svoje posljednje rezultate i poruku.</li><li>Blok iznad tablice, <strong>Jednako u svakom scenariju</strong>, navodi metodu trenja, jedinice, točnost i najveći broj pokušaja. Postavka koja se razlikuje među scenarijima izostavljena je iz bloka.</li><li>Nema granice za prolaz ili pad. Brojeve čitajte prema projektnim kriterijima sustava koji se modelira.</li><li>Primjer u stavci <strong>Upravitelj scenarija</strong> uspoređuje scenarije na Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Što sadrži svaki odjeljak';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Obrasci</strong></td><td>Popis množitelja koji se ponavlja koliko god traje pokretanje, po jedan množitelj za svaki vremenski korak obrasca. Novi obrazac je 24 množitelja 1. Lijepljenjem stupca iz proračunske tablice popunjava se polje <strong>Množitelji</strong>. Zadani obrazac potražnje označen je s (zadano), a bira se u <strong>Postavke</strong>, <strong>Izračun</strong>, <strong>Hidraulika</strong>.</td></tr><tr><td><strong>Krivulje</strong></td><td>Četiri vrste, birane kao <strong>Vrsta krivulje</strong>: <strong>Tlačna visina pumpe</strong>, <strong>Učinkovitost pumpe</strong>, <strong>Volumen spremnika</strong> i <strong>Gubitak tlačne visine ventila</strong>. Točke se unose u mrežu koja prihvaća zalijepljeni stupac iz proračunske tablice ili retke kopirane iz EPANET datoteke. Krivulja tlačne visine pumpe s jednom točkom ili s tri točke koje počinju pri nultom protoku prilagođava se jednadžbom, a redak <strong>Jednadžba</strong> prikazuje tu prilagodbu; jedna točka čita se kao projektna točka, s tlačnom visinom zatvorenog ventila 1,33334 puta većom od njezine tlačne visine i najvećim protokom 2 puta većim od njezina protoka, kako je čita EPANET. Svaka druga krivulja tlačne visine pumpe i svaka od ostalih vrsta spaja svoje točke ravnim crtama. Pumpa ili ventil navodi svoju krivulju u <strong>Svojstvima</strong>, gdje posljednja mogućnost na popisu krivulja, <strong>Uredi krivulje…</strong>, otvara ovaj odjeljak.</td></tr><tr><td><strong>Vrste cijevi</strong></td><td>Definicija promjera, hrapavosti i koeficijenata reakcije na koju upućuje više cijevi. Svojstvo se u definiciji može ostaviti prazno pa se zatim unijeti za svaku cijev. U <strong>Svojstvima</strong> su vrijednosti koje vrsta cijevi navodi onemogućene, a <strong>Odvoji od vrste cijevi</strong> kopira ih u cijev i prestaje cijev koristiti vrstu.</td></tr><tr><td><strong>Armature</strong></td><td>Popisi armature s količinom za svaku, zbrojeni u jedan koeficijent lokalnog gubitka, k, za cijev ili vrstu cijevi. Ponuđene armature su trinaest iz Tablice 3.3 korisničkog priručnika EPANET 2.2 i <strong>Druga armatura</strong>. Odabir jedne kopira njezin koeficijent u redak, gdje se može promijeniti.</td></tr><tr><td><strong>Kontrole</strong></td><td>Po jedna naredba, u EPANET sintaksi, kao u <code>LINK id OPEN IF NODE id BELOW value</code>. Ispod svake okvir navodi je li razumljiva.</td></tr><tr><td><strong>Pravila</strong></td><td>Po nekoliko redaka, u EPANET sintaksi: RULE, IF, AND, OR, THEN, ELSE i PRIORITY. Ispod svakog okvir navodi je li pročitano.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Preimenovanje, brisanje i što upućuje na stavku';
$ec_lang['lpn_guide_lib_refs_def']='<p>ID se mijenja u svom odjeljku. Prazan ID ili ID koji se već koristi u istom odjeljku ne prihvaća se. Preimenovanje stavke premješta svaku uputu na nju, u Bazi i u svakom scenariju. Za obrazac, upute su obrazac potražnje čvora i obrazac svake njegove kategorije potražnje, obrazac potražnje Korisnika, obrazac tlačne visine rezervoara, obrazac brzine pumpe i zadani obrazac potražnje.</p><p>Obrazac koji se koristi može se izbrisati, a svaka uputa na njega se uklanja. Ako je bio zadani obrazac potražnje, obavijest navodi što sada koriste čvorovi bez obrasca. Krivulja, vrsta cijevi ili popis armature koji se koristi ne briše se. Poruka navodi elemente koji ga koriste, a svaki mora prvo dobiti drugu krivulju ili se odvojiti od vrste ili popisa.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Knjižnice i scenariji';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>Knjižnice</strong> su iste u svakom scenariju. Scenarij može uputiti element na drugu krivulju, vrstu cijevi, popis armature ili obrazac, što je zamjena tog elementa, ali sadržaj stavke se ne zamjenjuje. Uređivanje obrasca, krivulje, vrste cijevi, popisa armature, kontrole ili pravila mijenja ga za svaki scenarij, bez obzira koji je scenarij otvoren. Zadani obrazac potražnje je postavka, a ne stavka, i scenarij može imati vlastiti.</p><p>Kontrola ili pravilo koje upućuje na element neaktivan u otvorenom scenariju zanemaruje se u pokretanju tog scenarija, a okvir <strong>Knjižnice</strong> ih navodi. Ono koje upućuje na element kojeg projekt nema također se zanemaruje, uz upozorenje.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Kontrole i pravila u pokretanju';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Kontrola je jedna naredba, na primjer LINK 10 OPEN AT TIME 1. Pravilo je blok redaka koji počinje s RULE. Ključne riječi upisuju se na engleskom bez obzira na jezik stranice, a brojevi su u jedinicama projekta. <strong>Dodaj kontrolu</strong> umeće naredbu izgrađenu iz ove mreže, spremnu za uređivanje.</p><p>Kontrole i pravila mijenjaju rezultat samo u simulaciji produljenog razdoblja, to jest kad je <strong>Ukupno vrijeme rada</strong> veće od 0. Rješenje ustaljenog stanja ne mijenja nijedno od njih. Oboje se sprema s projektom i zapisuje u EPANET datoteku.</p>';
$ec_lang['lpn_guide_lib_import_term']='Uvoz knjižnica iz drugog projekta';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Datoteka</strong>, <strong>Uvezi…</strong>, <strong>Knjižnice…</strong> otvara drugu projektnu datoteku i kopira cijele knjižnice iz nje u ovaj projekt. Stavka čiji se naziv ovdje već koristi preskače se i navodi, pa se ništa što je već ovdje ne mijenja. Upozorenje se prikazuje kad datoteka i projekt navode veličinu u različitim jedinicama, a stavke se uvoze kako su zapisane. <strong>Vrste cijevi</strong> koje upućuju na popis armature kojeg ovaj projekt nema navode se; uvezite knjižnicu armatura iz iste datoteke da to riješite.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Otvorite primjer Net1 i odaberite <strong>Voda</strong>, <strong>Knjižnice</strong>. <strong>Obrasci</strong> sadrže obrazac 1, Demand Pattern, s 12 množitelja razmaknutih 2:00, koji obuhvaćaju 24:00, označen s (zadano). <strong>Krivulje</strong> sadrže krivulju 1, Pump Curve for Pump 9, krivulju <strong>tlačne visine pumpe</strong> s jednom točkom, 1500 gpm pri 250 ft. <strong>Kontrole</strong> sadrže dvije naredbe: prva otvara Vod 9 kad Čvor 2 padne ispod 110, a druga ga zatvara kad Čvor 2 poraste iznad 140. <strong>Pravila</strong> sadrže dva pravila koja ispituju vrijeme na satu i razinu Spremnika 2.</p><p>Odaberite <strong>Voda</strong>, <strong>Izračunaj</strong>, a zatim <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Promjene stanja</strong>. Pumpa L9 sada je zatvorena u 10:00, sada otvorena u 15:00 i sada zatvorena u 21:00, a Spremnik N2 se sada prazni u 22:00. U <strong>Kontrolama</strong> promijenite 140 u 135 u drugoj kontroli i ponovno odaberite <strong>Voda</strong>, <strong>Izračunaj</strong>. Posljednje zatvaranje pomiče se na 20:00, a Spremnik N2 se sada prazni u 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Obrazac se ponavlja koliko god traje pokretanje, pa ne mora obuhvaćati cijelo pokretanje.</li><li>EPANET datoteka nema mjesta za vrstu cijevi ni popis armature. Datoteka nosi brojeve koje svaka cijev čita, a izvoz navodi koje su cijevi spljoštene.</li><li>Položaj i veličina okvira <strong>Knjižnice</strong> čuvaju se u ovom pregledniku. Stavke se spremaju s projektom.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Otvaranje Svojstava';
$ec_lang['lpn_guide_prop_open_def']='<p>U načinu <strong>Odabir</strong> kliknite čvor, vod, Tekst ili Korisnika da otvorite <strong>Svojstva</strong> pokraj njega ili na mjestu na koje je okvir zadnje pomaknut. Kliknite uz Shift drugi element da ga dodate odabiru. Kad je odabrano više elemenata, okvir navodi ono što se može postaviti na svima odjednom (vidi Odabrano više elemenata, niže). Lik nema okvir <strong>Svojstva</strong> jer se njegove točke uređuju na karti.</p><p>Izbornik desnog klika čvora ili voda ima <strong>Kopiraj svojstva</strong>, <strong>Zalijepi svojstva na odabrane</strong> i <strong>Grafikon vremenskog niza</strong>. Na zaslonu osjetljivom na dodir pritisnite i držite element za isti izbornik. <strong>Grafikon vremenskog niza</strong> treba rezultate simulacije produljenog razdoblja.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Uređivanje vrijednosti';
$ec_lang['lpn_guide_prop_edit_def']='<p>Vrijednost stupa na snagu kad se polje potvrdi, napuštanjem ili pritiskom na Enter. Čita se u jedinici navedenoj u njezinoj oznaci, bez pretvorbe, a oznaka na karti, <strong>Tablice</strong> i rezultati je prate. Izračunate vrijednosti su retci samo za čitanje bez polja za upis. Za vod slijede njegove ulazne podatke, a za čvor su među njima. To su rezultati posljednjeg izračuna, u prikazano vrijeme, a uz uklonjenu oznaku <strong>Izračunavaj automatski</strong> to su rezultati posljednjeg <strong>Izračunaj</strong>.</p><p>Cijev koja koristi vrstu cijevi prikazuje vrijednosti koje vrsta navodi kao onemogućene. Kliknite <strong>Odvoji od vrste cijevi</strong> da te vrijednosti kopirate u cijev i uređujete ih tamo.</p>';
$ec_lang['lpn_guide_prop_id_term']='ID';
$ec_lang['lpn_guide_prop_id_def']='<p>ID se uređuje u naslovnoj traci. Ne smije sadržavati razmak ni navodnik, a ID čvora ne smije biti ID drugog čvora, niti ID voda ID drugog voda. Čvor i vod mogu imati isti ID. Odbijeni ID ostavlja stari na mjestu i prikazuje poruku. Preimenovanje elementa nosi sa sobom njegove zamjene u scenarijima.</p>';
$ec_lang['lpn_guide_prop_scn_term']='U scenariju';
$ec_lang['lpn_guide_prop_scn_def']='<p>U scenariju različitom od Baze, uređivanje vrijednosti koju scenariji mogu zamijeniti sprema se kao zamjena otvorenog scenarija, a redak se označava s lijeve strane. Stavka <strong>Upravitelj scenarija</strong> opisuje oznake i navodi što je isto u svakom scenariju: ID, <strong>Opis</strong> i <strong>Etiketa</strong> jesu. Korisnik nema vrijednosti po scenariju. Promjena scenarija ostavlja <strong>Svojstva</strong> otvorena na istom elementu i prikazuje vrijednosti scenarija koji je sada otvoren.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Odabrano više elemenata';
$ec_lang['lpn_guide_prop_multi_def']='<p>Naslov glasi, na primjer, Odabrano: 2. Okvir ima po jedan odjeljak za svaku vrstu elementa u odabiru, s naslovom koji sadrži naziv vrste i broj elemenata te vrste, kao u Cijevi (2), a svaki se odjeljak može sažeti. Odjeljak navodi svojstva koja <strong>Tablice</strong> imaju kao stupce i koja se mogu postaviti na svakom elementu u njemu. Rezultati i vrijednosti koje navodi vrsta cijevi nisu navedeni. Redak prikazuje vrijednost koju elementi dijele ili Razno gdje se razlikuju.</p><p>Upis vrijednosti u redak postavlja je na svakom elementu te vrste u odabiru. Redak koji se ne dotakne ništa ne zapisuje. Obavijest navodi broj, kao u Postavljeno Promjer (in) na 2., a jedno <strong>Poništi</strong> poništava cijeli redak. U scenariju različitom od Baze vrijednosti se spremaju kao zamjene.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Otvorite primjer Net1 i kliknite Cijev 10. <strong>Svojstva</strong> navode ulazne podatke, a zatim rezultate u prikazano vrijeme: <strong>Protok</strong> 1866,2 gpm, <strong>Brzina</strong> 2,4 ft/sec i <strong>Gubitak tlačne visine</strong> 19,12 ft H2O.</p><p>Kliknite Cijev 113 i kliknite uz Shift Cijev 31. Naslov glasi Odabrano: 2, jedini odjeljak je Cijevi (2), a <strong>Promjer</strong> prikazuje Razno jer je Cijev 31 6 in., a Cijev 113 8 in. Unesite 10 za <strong>Promjer</strong>. Obavijest glasi Postavljeno <strong>Promjer</strong> (in) na 2., obje cijevi su 10 in., a jedno <strong>Poništi</strong> vraća ih na 6 i 8 in.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Odjeljci i gdje se postavke spremaju';
$ec_lang['lpn_guide_set_where_def']='<p>Popis s lijeve strane okvira skače na odjeljak ili podnaslov. Odjeljci su <strong>Vizualizacija</strong> (<strong>Oznake čvorova</strong>, <strong>Boje čvorova</strong>, <strong>Oznake vodova</strong>, <strong>Boje vodova</strong>, <strong>Korisnik</strong> i <strong>Sve</strong>), <strong>Karta</strong>, <strong>Stranica</strong>, <strong>Elementi</strong> (<strong>Prefiksi ID-a</strong>, <strong>Vrijednosti novih elemenata</strong> i <strong>Prilagođena svojstva</strong>), <strong>Izračun</strong> (<strong>Rješavač</strong>, <strong>Jedinice</strong>, <strong>Vrijeme</strong>, <strong>Hidraulika</strong>, <strong>Energija</strong> i <strong>Kvaliteta vode</strong>) i <strong>Zasluge</strong>. Svaki podnaslov navodi je li njegove postavke <strong>Spremljeno s projektom</strong> ili <strong>Spremljeno u ovom pregledniku</strong>. Sve se sprema s projektom osim postavki pod <strong>Stranica</strong> i jednog retka u <strong>Rješavaču</strong>, <strong>Prikaži okvir napretka izvođenja</strong>, koji je na samom retku označen <strong>Spremljeno u ovom pregledniku</strong>.</p><p>Kartica <strong>Postavke</strong> u <strong>Tablicama</strong> navodi iste postavke kao retke, s njihovim stupcima <strong>Kategorija</strong> i <strong>Vrijednost</strong>, pa se postavka može i ondje pronaći i provjeriti.</p>';
$ec_lang['lpn_guide_set_search_term']='Pretraživanje';
$ec_lang['lpn_guide_set_search_def']='<p>Upišite jednu ili više riječi u <strong>Pretraži postavke</strong> da se prikažu samo postavke koje spominju sve te riječi, u nazivu ili u savjetu. Riječ koja odgovara naslovu prikazuje svaku postavku pod tim naslovom. Na primjer, neprozirnost navodi <strong>Neprozirnost simbola (0 do 1)</strong> i <strong>Neprozirnost pozadinske slike (0 do 1)</strong>; neprozirnost simbola navodi samo prvu; a prskalice navodi <strong>Eksponent emitera</strong>, čiji savjet spominje prskalice, a naziv ne. Pretraživanje ne mijenja nijednu postavku.</p>';
$ec_lang['lpn_guide_set_scn_term']='Postavke u scenariju';
$ec_lang['lpn_guide_set_scn_def']='<p>U scenariju različitom od Baze, vrijednost upisana za postavku koju scenariji mogu zamijeniti sprema se kao zamjena, a redak je označen punom točkom. Trokut označava postavku koju zamjenjuju scenariji ispod otvorenog. Stavka <strong>Upravitelj scenarija</strong> navodi koje se postavke mogu zamijeniti. Jedinice su iste u svakom scenariju. Vrati zadane vrijednosti zasivljeno je izvan Baze, a Primijeni ove vrijednosti novih elemenata na svaki postojeći element ondje je odbijeno jer mijenja sam crtež.</p>';
$ec_lang['lpn_guide_set_units_term']='Promjena jedinice';
$ec_lang['lpn_guide_set_units_def']='<p>Svaka veličina ima vlastitu jedinicu u <strong>Jedinicama</strong>. Kad su vrijednosti u projektu unesene u toj jedinici, njezina promjena prvo postavlja pitanje. <strong>Pretvori</strong> prepisuje brojeve pretvorbom, zaokružene na zadane <strong>Decimale</strong> (prazno znači bez zaokruživanja), pa mreža fizički ostaje ista; jedno <strong>Poništi</strong> vraća brojeve i jedinicu. <strong>Zadrži</strong> ostavlja svaki broj kako je upisan i čita ga u novoj jedinici. <strong>Odustani</strong> ostavlja sve kako je bilo.</p><p>Primjer na Net1: odaberite mm za <strong>Promjer</strong> u <strong>Jedinicama</strong>. Uz prazno polje <strong>Pretvori</strong> prepisuje 13 vrijednosti, a Cijev 10 glasi 457,2 mm. <strong>Zadrži</strong> ostavlja 13 vrijednosti netaknutima, a Cijev 10 glasi 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Novi elementi i primjena vrijednosti na postojeće';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>Prefiksi ID-a</strong> i <strong>Vrijednosti novih elemenata</strong> vrijede za elemente nacrtane od sada. Ne mijenjaju već nacrtane elemente. <strong>Primijeni na sve</strong>, uz <strong>Prefiks ID-a</strong>, daje svakom postojećem elementu te vrste ID koji počinje prefiksom; svaki zadržava svoj broj, a ID koji ne završava brojem ne mijenja se. Primijeni ove vrijednosti novih elemenata na svaki postojeći element zamjenjuje ta svojstva na svakom postojećem elementu, nakon pitanja, ali samo za svojstva čije su oznake prikazane na karti. <strong>Poništi</strong> to poništava.</p>';
$ec_lang['lpn_guide_set_reset_term']='Vrati zadane vrijednosti i Počni iznova';
$ec_lang['lpn_guide_set_reset_def']='<p>Vrati zadane vrijednosti prvo pita, a zatim vraća <strong>prefikse ID-a</strong>, vrijednosti novih elemenata, postavke rješavača, izgled karte, položaj legende i vidljive oznake otvorenog projekta na izvorne vrijednosti. Mreža se ne mijenja, ostali projekti nisu pogođeni, a jedno <strong>Poništi</strong> vraća postavke.</p><p><strong>Počni iznova</strong> prvo pita, a zatim briše svaki projekt, svaku pozadinsku sliku, sve postavke i izbore jedinica spremljene u ovom pregledniku te ponovno učitava stranicu kako bi je vidio novi posjetitelj. Ne može se poništiti.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Čitanje retka';
$ec_lang['lpn_guide_tb_row_def']='<p>Svaki redak je jedan gumb alatne trake, redom kojim su u traci, s crtom između skupina. Redak prikazuje ikonu, naziv i savjet gumba, a zatim njegove tipke. Gdje redak izbornika radi isto, redak prikazuje i put izbornika iza riječi Također u izborniku. Klik na redak pokazuje gumb na alatnoj traci. Nikada ga ne pokreće. Kad gumb nije na zaslonu, redak otvara redak izbornika koji radi isto.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Zasivljeni nazivi';
$ec_lang['lpn_guide_tb_dim_def']='<p>Zasivljen naziv pripada gumbu koji sada nije na zaslonu. Gumb koji je na zaslonu nije zasivljen, bez obzira može li u tom trenutku djelovati. <strong>Izračunaj</strong> je zasivljen dok je označeno <strong>Izračunavaj automatski</strong>, jer se gumb pojavljuje samo kad je ta postavka uklonjena.</p><p>Na telefonu u uspravnom načinu na alatnoj traci ostaje samo pet kontrola pokretanja. Svaki drugi naziv je zasivljen, a klik na njega otvara redak izbornika koji radi isto. Gumb <strong>Donja ploča</strong> nema redak izbornika, pa njegov redak može samo reći da kontrola nije na zaslonu.</p>';
$ec_lang['lpn_guide_tb_two_term']='Gumbi s trokutom u kutu';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Prikaži sve</strong> i <strong>Odaberi prozor</strong> imaju mali trokut u donjem desnom kutu. Drugi pritisak na gumb, bez ičega pritisnutog između, mijenja ga: <strong>Prikaži sve</strong> postaje <strong>Zumiraj prozor</strong>, a <strong>Odaberi prozor</strong> kruži kroz oblike prozora, laso i poligon. Klik na kut gumba <strong>Prikaži sve</strong> odmah ulazi u <strong>Zumiraj prozor</strong>, bez prilagodbe pogleda.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Čitanje popisa izbornika';
$ec_lang['lpn_guide_mn_list_def']='<p>Popis je izvučen iz samih izbornika: <strong>Datoteka</strong>, <strong>Uredi</strong>, <strong>Karta</strong>, <strong>Voda</strong> i <strong>Pomoć</strong>, svaki pod svojim naslovom, s recima podizbornika uvučenim ispod retka koji ga otvara i crtom između skupina. Izostavlja retke koji su sada skriveni, naslove unutar izbornika i retke imenovane prema projektu ili pregledniku, kao što su nazivi scenarija. Ide jedan podizbornik u dubinu i nema stavku za izbornik Jezik. Redak koji je sada onemogućen i dalje je naveden, bez oznake da je onemogućen. Klik na redak otvara izbornik i podizbornik s tim retkom označenim. Nikada ne pokreće redak.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Izbornici s tipkovnice';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Slova nakon Alt+Shift tipke su na fiksnim položajima, F za <strong>Datoteka</strong>, E za <strong>Uredi</strong>, M za <strong>Karta</strong>, W za <strong>Voda</strong>, H za <strong>Pomoć</strong> i L za Jezik, na svakom rasporedu tipkovnice i na svakom jeziku. Nakon F10 samo slovo izbornika otvara ga, a Esc na traci izbornika vraća fokus na mjesto na kojem je bio.</p><p>Retci koje može koristiti samo pokazivač nemaju slovo, a tipke sa strelicama ih preskaču. Uključuju <strong>Točke loma</strong>, tri odabira područja, alate <strong>Umetni</strong>, <strong>Zumiraj prozor</strong> i <strong>Snimku zaslona</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Poništi i Ponovi';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z poništava zadnju promjenu, a Ctrl+Y ili Ctrl+Shift+Z je ponavlja. U ćeliji <strong>Tablica</strong> tipke pripadaju projektu dok je ćelija samo odabrana, a tekstu ćelije nakon što je počelo tipkanje. Stranica čuva zadnjih 20 koraka, samo u memoriji, a promjena projekta ih briše. Korak vraća scenarije, otvoreni scenarij i jedinice zajedno s crtežom.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete ili Backspace briše odabir, osim tijekom tipkanja u polju, gdje tipka uređuje tekst polja. Kad ništa nije odabrano, Delete prikazuje poruku da ništa nije odabrano, a Backspace ne radi ništa. Jedno <strong>Poništi</strong> poništava brisanje više elemenata. U scenariju različitom od Baze, Delete ne uklanja element koji postoji u Bazi; stavka <strong>Upravitelj scenarija</strong> opisuje što radi.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Esc koji zatvara izbornik, padajući popis ili okvir ne radi ništa drugo. Okviri <strong>Svojstva</strong>, <strong>Postavke</strong> i <strong>Knjižnice</strong> zatvaraju se samo kad je fokus u okviru, a pokazivač iznad njega. Kad ništa od toga nije otvoreno, Esc vraća aktivni alat na <strong>Odabir</strong>, a u <strong>Odabiru</strong> briše odabir. Napola nacrtanoj cijevi treba jedan Esc da se odustane od nje i drugi za povratak na <strong>Odabir</strong>. U polju Esc pripada polju.</p>';
$ec_lang['lpn_guide_map_letters_term']='Slova, znamenke i tipke zumiranja';
$ec_lang['lpn_guide_map_letters_def']='<p>W pokreće <strong>Zumiraj prozor</strong>, A pokreće odabir područja (ponovni pritisak na A kruži kroz prozor, laso i poligon), a F crta Lik. Tipka plus ili jednako povećava, a tipka minus smanjuje prikaz za jedan korak kotačića. Ove tipke i znamenke 0 do 9 ne rade ništa na karti kad ih druga tipka čini prečacem, kao Ctrl+C, ne rade ništa tijekom tipkanja u polju i ostavljaju slova otvorenog izbornika njegovim recima. Znamenka upisana na odabranu ćeliju <strong>Tablica</strong> prepisuje ćeliju umjesto da bira alat.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Kartice';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Da otvorite ploču, kliknite gumb <strong>Donja ploča</strong> ili odaberite <strong>Voda</strong>, <strong>Tablice</strong>. Njezine kartice, slijeva nadesno, su <strong>Čvorovi</strong>, <strong>Rezervoari</strong>, <strong>Spremnici</strong>, <strong>Cijevi</strong>, <strong>Pumpe</strong>, <strong>Ventili</strong>, Tekst, <strong>Korisnici</strong>, <strong>Likovi</strong>, <strong>Postavke</strong>, <strong>Scenariji</strong>, <strong>Vremenski niz</strong>, <strong>Profil</strong>, <strong>Učestalost</strong> i <strong>Bilanca protoka</strong>. Kartica <strong>Scenariji</strong> prikazana je kad je <strong>Osnovni način</strong> isključen. Širina, redoslijed i vidljivost stupaca čuvaju se u ovom pregledniku, a ne u projektu.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Odabir, unos i uređivanje ćelije';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Ćelija je u jednom od tri stanja. Dok je samo odabrana, tipke sa strelicama kreću se od ćelije do ćelije, a Ctrl+Z je <strong>Poništi</strong> projekta. Upis znaka preko odabrane ćelije započinje unos: upisani tekst zamjenjuje vrijednost, a tipka sa strelicom ga potvrđuje i prelazi na sljedeću ćeliju. F2 ili dvostruki klik otvara ćeliju za uređivanje: kursor je u vrijednosti, a tipke sa strelicama pomiču kursor. U unosu i u uređivanju Ctrl+Z poništava tipkanje. Esc otkazuje unos ili uređivanje i ostavlja ćeliju odabranom.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Popunjavanje, filtri i scenariji';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D popunjava odabrani raspon prema dolje od njegova gornjeg retka, a Ctrl+Enter ga popunjava vrijednošću aktivne ćelije. Oboje ostavljaju stupac <strong>ID</strong> i ćelije samo za čitanje netaknutima, a obavijest navodi koliko je ćelija popunjeno i koliko ih nije promijenjeno. Ctrl+Shift+L prikazuje samo elemente odabrane na karti. Uz uključen filtar Ctrl+A i Ctrl+D djeluju samo na prikazane retke, a redak uređen tako da više ne odgovara ostaje dok se filtar ponovno ne primijeni.</p><p>U scenariju različitom od Baze, uređivanje ćelije, Ctrl+D, Ctrl+Enter i lijepljenje spremaju se kao zamjene otvorenog scenarija.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Usidravanje i kartice';
$ec_lang['lpn_guide_bx_dock_def']='<p>Kut naslovne trake okvira ima <strong>Usidri lijevo od karte</strong>, <strong>Usidri desno od karte</strong> i <strong>Plutajuće</strong>, a kad je okvir usidren, i <strong>Automatsko skrivanje</strong>. Usidreni okvir je stupac pokraj karte. S <strong>automatskim skrivanjem</strong> to je kartica na uskoj traci na rubu karte. Kartica otvara okvir prelaskom pokazivača, nakon 150 ms mišem ili olovkom, ili klikom ili dodirom. Okvir se sažima na svoju karticu kad ga pokazivač napusti i fokus nije u njemu, kad pritisnete bilo gdje izvan njega ili kad pritisnete Esc. Sažeti okvir je i dalje otvoren. Redak izbornika ili gumb alatne trake koji ga otvara proširuje ga iz kartice.</p><p>Povlačenje usidrenog okvira za naslovnu traku čini ga plutajućim i isključuje automatsko skrivanje. Okviri usidreni na istoj strani dijele jednu širinu, a karta zadržava najmanje 320 px. Kartice se preraspoređuju povlačenjem ili pritiskom na Alt+Gore ili Alt+Dolje na kartici s fokusom.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Što okvir pamti';
$ec_lang['lpn_guide_bx_keep_def']='<p>Svaki okvir u ovom pregledniku pamti gdje pluta, svoju veličinu, je li otvoren, svoju stranu sidrenja, skriva li se automatski, svoju širinu u sidru i mjesto svoje kartice. <strong>Svojstva</strong>, <strong>Analiza kritičnosti</strong>, <strong>Skaliranje potražnje</strong> i <strong>Kalibracija</strong> pamte samo svoju stranu sidrenja, automatsko skrivanje, mjesto kartice i je li otvoren; mjesto na kojem plutaju traje jedno učitavanje stranice. Preglednik bez spremljenog rasporeda počinje s nekim okvirima usidrenim kao kartice, a ništa se ne sprema dok se okvir ne promijeni.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Na telefonu';
$ec_lang['lpn_guide_bx_phone_def']='<p>Pri 640 px ili užem usidreni je okvir uvijek kartica s automatskim skrivanjem i otvara se kao ploča preko karte. Ništa nije prikvačeno. Okvir koji nije usidren ispunjava prozor.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Što se traži od svakog čvora';
$ec_lang['lpn_guide_ff_asks_def']='<p>Svaki ispitani čvor dobiva dva ispitivanja, na kopiji mreže u prikazanom vremenskom koraku i u otvorenom scenariju. Prvo pita koliki protok čvor može isporučiti dok održava preostali tlak. Protok se povlači na čvoru, a ponovljena rješavanja ga sužavaju, do gornje granice jednake 10000 gpm. Čvor koji i pri gornjoj granici održava preostali tlak prijavljuje se kao čvor koji isporučuje više od gornje granice. Drugo ispitivanje, provjera projektnih uvjeta, povlači potrebni protok na čvoru i pita pada li bilo koji drugi čvor u njegovu opsegu ispod <strong>Najniži dopušteni tlak u sustavu</strong> ili radi li bilo koja cijev u njegovu opsegu iznad <strong>Najveća dopuštena brzina</strong>. Provjera projektnih uvjeta ne provodi se kad je njezin opseg <strong>Nijedan</strong>.</p><p>Čvor s vlastitim svojstvom <strong>Potrebni protupožarni protok</strong> ispituje se prema toj vrijednosti, a svaki drugi čvor prema vrijednosti u okviru.</p>';
$ec_lang['lpn_guide_ff_result_term']='Čitanje rezultata';
$ec_lang['lpn_guide_ff_result_def']='<p>Sažetak broji čvorove koji su zadovoljili sve provjere, čvorove koji nisu zadovoljili protupožarni protok i čvorove koji su utjecali na ostatak sustava. Tablica navodi, za svaki ispitani čvor, <strong>Statički tlak</strong> prije povlačenja bilo kakvog protupožarnog protoka, <strong>Potrebni protok</strong>, <strong>Tlak pri potr. protoku</strong>, <strong>Raspoloživi protok</strong>, <strong>Preostalo</strong>, <strong>Najgori učinak</strong> i <strong>Projektna granica</strong> provjere projektnih uvjeta, broj <strong>Pokretanja</strong>, što je broj rješavanja cijele mreže, i <strong>Vrste neuspjeha</strong>. Ćelija bez broja prikazuje crticu, nikad nulu. Čvor koji se nije mogao riješiti prikazuje svoj razlog umjesto brojeva. Tablica ispisuje najviše 200 čvorova i navodi koliko ih nije ispisala.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Prstenovi, Zaustavi i jedna analiza odjednom';
$ec_lang['lpn_guide_ff_marks_def']='<p>Nakon pokretanja krug svakog ispitanog čvora na karti dobiva obris prema rezultatu, a obrisi se razlikuju po uzorku crtkanja kao i po boji. Odaberite <strong>Odabrani čvorovi</strong> da ispitate samo čvorove odabrane na karti; sve ostalo što je odabrano broji se i ne ispituje. <strong>Zaustavi</strong> prekida pokretanje i zadržava već završene čvorove. Istodobno se izvodi samo jedna od analiza protupožarnog protoka, kritičnosti i skaliranja potražnje.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Otvorite primjer Net1, odaberite <strong>Voda</strong>, <strong>Analiza</strong>, <strong>Analiza protupožarnog protoka…</strong> i kliknite <strong>Pokreni</strong> s okvirom kakav se otvara. Vremenski korak je 0:00, a pokretanje rješava cijelu mrežu 135 puta. Osam od devet čvorova zadovoljava sve provjere. Čvor N32 ne zadovoljava protupožarni protok: njegov statički tlak je 111 psi, pri potrebnih 1000 gpm preostaje samo 1,19 psi, a njegov raspoloživi protok je 892 gpm. Čvor N31 može isporučiti 1339 gpm, a Čvor N12 više od 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Što radi svaki slučaj';
$ec_lang['lpn_guide_cr_case_def']='<p>Za svaki vod u opsegu vod se na kopiji mreže čini neaktivnim, a kopija se rješava u prikazanom vremenskom koraku u otvorenom scenariju. Pokretanje je jedno rješavanje za svaki vod i još jedno bez ičega prekinutog. Čvor bez otvorenog puta do rezervoara ili spremnika je odsječen: uklanja se prije rješavanja, a njegova potražnja broji se kao <strong>Neopskrbljena potražnja</strong>. Spremnik nije izvor. Vod čiji gubitak ostavlja čvor s potražnjom bez otvorenog puta do rezervoara ili opskrbnog čvora (čvora s negativnom potražnjom) ocjenjuje se kao neuspjeh, bez obzira na tlakove, a ti su čvorovi navedeni u stupcu odsječenih čvorova iza riječi ostavljeni bez opskrbe; opskrbni čvor koji je i sam odsječen također je ondje naveden. Tijekom cijele simulacije spremnik opskrbljuje dok se ne isprazni, što izvješćuje stupac praznog spremnika, pa čvor koji napaja samo spremnik nije naveden kao ostavljen bez opskrbe. Među čvorovima koji su i dalje povezani, <strong>Čvorovi ispod minimuma</strong> navodi one čiji tlak pada ispod <strong>Najniži dopušteni tlak</strong>. Čvor koji je već ispod njega bez ičega prekinutog ne računa se ni protiv jednog voda, a sažetak navodi koliko ih ima. <strong>Najniži dopušteni tlak</strong> je ista postavka kao okvir <strong>Najniži dopušteni tlak u sustavu</strong> u okviru <strong>Analiza protupožarnog protoka</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Slijepi završeci i popis';
$ec_lang['lpn_guide_cr_dead_def']='<p>Vod sa slijepim završetkom je onaj čije uklanjanje odsijeca čvorove do kojih se može doći samo kroz njega. Sve iza njega njegov je gubitak, pa se uz označeno <strong>Preskoči slijepe završetke</strong> vod ne rješava, a sažetak navodi koliko ih je preskočeno. Popis prikazuje, za svaki vod, <strong>Neopskrbljenu potražnju</strong>, <strong>Odsječene čvorove</strong> i <strong>Čvorove ispod minimuma</strong>, svaki s brojem i prvih pet ID-ova, a klik na ID vodi na njega na karti. Vodovi koji sustav nešto koštaju navedeni su prvi dok se ne klikne naslov stupca za razvrstavanje, a sažetak ih broji prema broju ispitanih vodova. Odaberite <strong>Odabrani vodovi</strong> da prekinete samo vodove odabrane na karti.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Otvorite primjer Net1, odaberite <strong>Voda</strong>, <strong>Analiza</strong>, <strong>Analiza kritičnosti…</strong>, unesite 116 za <strong>Najniži dopušteni tlak</strong> i kliknite <strong>Pokreni</strong>. Vremenski korak je 0:00, a pokretanje rješava cijelu mrežu 14 puta. L9 (pumpa) i L10 ostavljaju samo spremnik za opskrbu mreže, pa je svaki ocijenjen kao neuspjeh i navodi čvorove kao ostavljene bez opskrbe. Četiri od 13 vodova spuštaju čvor ispod 116 psi kad su isključeni: L9 (N10, N11 i N21), L10 (N11 i N21), L111 (N21 i N22) i L112 (N21 i N22). Dva čvora već su ispod 116 psi bez ičega prekinutog i ne broje se. Budući da je Net1 prstenasta, gubitak jednog voda nikad ne odsijeca čvor.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Pokreni</strong> množi potražnje na odabranim čvorovima <strong>Skalom potražnje</strong>, na kopiji mreže u prikazanom vremenskom koraku i u otvorenom scenariju. Provodi dva rješavanja, jedno s potražnjama kakve jesu i jedno skalirano. Rezultat navodi: <strong>Najniži tlakovi</strong> i <strong>Najveće brzine</strong>, svaki s vrijednošću <strong>Skalirano</strong> pokraj vrijednosti <strong>Neskalirano</strong>, a to je vrijednost koju prikazuje karta. Svaki popis ima deset redaka, a okvir navodi koliko vodova ne prikazuje. <strong>Skala potražnje</strong> primjenjuje se uz množitelj potražnje otvorenog scenarija i nikad se ne sprema u projekt.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Pronađi</strong> traži skale potražnje od 0 do 20, na najbližu 0,01, za najveću pri kojoj svaki odabrani čvor zadržava barem <strong>Najniži dopušteni tlak</strong>. Navodi skalu i najniži tlak pri njoj, te isto za sljedeći korak naviše, gdje tlak prvi put pada ispod granice. Ako potražnje kako su unesene već ostavljaju čvor ispod granice, odgovor je označen znakom upozorenja. Ako svaki čvor zadrži granicu pri 20, odgovor to kaže. <strong>Zaustavi</strong> prekida traženje bez odgovora. <strong>Najniži dopušteni tlak</strong> je ista postavka kao okvir <strong>Najniži dopušteni tlak u sustavu</strong> u okviru <strong>Analiza protupožarnog protoka</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Čvorovi i vremenski korak';
$ec_lang['lpn_guide_ds_scope_def']='<p>Uz <strong>Odabrani čvorovi</strong> skaliraju se i provjeravaju samo čvorovi odabrani na karti. Ostali čvorovi ostaju kakvi jesu, a oni koji padnu ispod granice navedeni su bez ograničavanja odgovora. Skalira se samo prikazani vremenski korak, a razine i stanja uzimaju se iz njega. Da ispitate vrhunac, pomaknite sat na vršnu potražnju prije pokretanja.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Otvorite primjer Net1 i odaberite <strong>Voda</strong>, <strong>Analiza</strong>, <strong>Skaliranje potražnje…</strong>. Pri vremenskom koraku 0:00 kliknite <strong>Pronađi</strong> s okvirom kakav se otvara. Svaki čvor zadržava najmanje 20 psi do skale potražnje 5,76, gdje je najniži tlak 20,11 psi na čvoru N32. Pri 5,77 iznosi 19,8 psi, a traženje je trajalo 13 rješavanja. Unesite 3 za <strong>Skala potražnje</strong> i kliknite <strong>Pokreni</strong>: Čvor N32 pada sa 111 psi, neskalirano, na 85,99 psi, a Vod L112 raste s 0,535 ft/sec na 3,13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Čitanje izvještaja';
$ec_lang['lpn_guide_en_read_def']='<p>Odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Energija pumpi</strong>. Izvještaj integrira snagu svake pumpe tijekom posljednje simulacije produljenog razdoblja, pa treba <strong>Ukupno vrijeme rada</strong> veće od 0 i izračun. Za svaku pumpu navodi <strong>% pokretanja</strong>, Učink., <strong>Prosj. kW</strong>, <strong>Vršni kW</strong>, kWh i <strong>Trošak</strong>. <strong>Prosj. kW</strong> je prosjek dok je pumpa radila, a ne tijekom razdoblja mirovanja. Ispod tablice su <strong>Utrošena energija</strong>, <strong>Trošak energije</strong>, <strong>Vršna potrošnja snage</strong>, <strong>Trošak vršne snage</strong> i <strong>Ukupni trošak</strong>. Mreža bez pumpi nema što izvijestiti.</p>';
$ec_lang['lpn_guide_en_set_term']='Što određuje brojeve';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Postavke</strong>, <strong>Energija</strong> sadrže <strong>Učinkovitost pumpe (postotak)</strong>, koja se koristi za svaku pumpu bez krivulje učinkovitosti, <strong>Cijenu energije</strong> za jedan kilovatsat, <strong>Obrazac cijene</strong> koji množi cijenu u svakom koraku obrasca, <strong>Naknadu za vršnu snagu</strong> po kW i tekst <strong>Valuta</strong> koji se ispisuje pokraj troškova i ne pretvara troškove. Pumpa u <strong>Svojstvima</strong> može imati vlastitu cijenu, obrazac cijene i krivulju učinkovitosti. Cijene, obrazac, naknada za vršnu snagu, <strong>Učinkovitost pumpe (postotak)</strong> i vlastite vrijednosti pumpe nalaze se u kategoriji <strong>Trošak energije</strong>, pa ih scenarij može zamijeniti. Kad cijena nije navedena ili je nula, svaki je trošak nula, što izvještaj navodi. Aplikacija ne predlaže cijenu.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Otvorite primjer Net1, koji ima ukupno vrijeme rada 24:00, i izračunajte. Odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Energija pumpi</strong>. Pumpa L9 radi 65,71% razdoblja uz učinkovitost 75%, a troši u prosjeku 96,22 kW, 96,71 kW u vrhuncu i 1518 kWh. Cijena nije navedena, pa je trošak 0, što izvještaj navodi. Unesite 0,12 za <strong>Cijenu energije</strong> u <strong>Postavke</strong>, <strong>Energija</strong> i ponovno izračunajte: trošak L9 je 182, što je <strong>Ukupni trošak</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Što je prikaz';
$ec_lang['lpn_guide_ct_what_def']='<p>Odaberite <strong>Voda</strong>, <strong>Grafikoni</strong>, <strong>Izolinije</strong>. Redak označava <strong>Prikaži crtež</strong> u otvorenom scenariju i otvara okvir; prikaz se crta s <strong>Ispuna</strong> i izolinijama kako su postavljeni u okviru, što je za novi projekt glatka ispuna s označenim crtama. Prikaz širi boje čvorova duž cijevi i do zadanog višekratnika medijana duljine cijevi pokraj njih, uz slabljenje na vanjskom dijelu. Njegovo svojstvo je ono odabrano u <strong>Boji čvorove prema</strong>, u <strong>Postavke</strong>, <strong>Vizualizacija</strong>, <strong>Boje čvorova</strong>; uz <strong>Bez boje</strong> nema što prikazati, što okvir i kaže. Ne boji preko pumpi, ventila ni zatvorenih vodova. Redak ispod ključa boja navodi koliko čvorova i cijevi prikaz koristi, doseg pokraj cijevi i razmak crta. S premalo čvorova to kaže.</p>';
$ec_lang['lpn_guide_ct_box_term']='Okvir';
$ec_lang['lpn_guide_ct_box_def']='<p>Prva crta okvira navodi Koristi postavke projekta „<strong>Boje čvorova</strong>”, a <strong>Boje čvorova</strong> je poveznica koja otvara <strong>Postavke</strong> na <strong>Vizualizacija</strong>, <strong>Boje čvorova</strong>. Prikaz širi svojstvo čvora odabrano u <strong>Boji čvorove prema</strong>, u <strong>Shema boja</strong>, oboje ondje; okvir nema vlastito svojstvo ni shemu, a promjena u <strong>Postavke</strong> odmah se vidi u prikazu. Uz odabir <strong>Bez boje</strong> druga crta kaže da nema što prikazati, ništa se ne crta, a prikaz se vraća kad se svojstvo ponovno odabere. <strong>Prikaži crtež</strong> crta ili skriva prikaz i ništa drugo ne mijenja: kad je oznaka uklonjena, <strong>Ispuna</strong>, <strong>Izolinije</strong>, <strong>Oznake</strong> i ostale postavke zadržavaju svoje vrijednosti i nemaju učinka, a kad je označeno, djeluju kako su postavljene; boje čvorova ostaju u oba slučaja. Okvir sadrži <strong>Ispuna</strong> (<strong>Nijedna</strong>, <strong>Glatko</strong> ili <strong>Pojasevi</strong>, koji boji svaki razred jednom punom bojom), <strong>Neprozirnost ispune</strong>, <strong>Zona (× medijan duljine cijevi)</strong> i <strong>Izolinije</strong>, s njihovim <strong>Razmak</strong> i <strong>Oznake</strong>. U projektu smještenom na Zemlji okvir može preuzeti i teren između čvorova iz Mapbox DEM-a, nakon što posjetitelj pristane poslati brojeve pločica područja mreže. Te se postavke spremaju s projektom i scenarij ih može zamijeniti. Prikaz mijenja samo izgled, a ne mrežu.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Otvorite primjer Net1, odaberite <strong>Postavke</strong>, <strong>Vizualizacija</strong>, <strong>Boje čvorova</strong>, a pod <strong>Boji čvorove prema</strong> odaberite <strong>Tlak</strong>. Zatim odaberite <strong>Voda</strong>, <strong>Grafikoni</strong>, <strong>Izolinije</strong>. Prikaz izolinija prikazuje tlak, a redak ispod ključa boja navodi 9 čvorova, 11 cijevi, doseg od 2,5 puta medijana duljine cijevi pokraj njih i crte svakih 5 psi. Pumpa, Vod 9, nije jedna od 11 cijevi. Čvorovi zadržavaju svoje boje nakon što se ukloni oznaka s <strong>Prikaži crtež</strong>, a <strong>Ispuna</strong> i izolinije zadržavaju svoje postavke za trenutak kad se ponovno označi.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Što izvještaj sadrži';
$ec_lang['lpn_guide_rr_what_def']='<p>Odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Pokretanje</strong>. <strong>Pokretanje: izvještaj</strong> je ispisani izvještaj pokretanja u izgledu i izričaju EPANET izvještaja. Redak je siv dok mreža nije pokrenuta. Piše ga svaki rješavač, za jedan trenutak ili za simulaciju produljenog razdoblja, a njegovo zaglavlje navodi korišteni rješavač. Počinje tim zaglavljem i nazivom mreže, zatim broji čvorove, rezervoare, spremnike, cijevi, pumpe i ventile, zatim navodi opcije analize, a zatim navodi hidraulički status pokretanja s upozorenjima. Gumb Kopiraj kopira tekst.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Otvorite primjer Net1, koji je već izračunat, i odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Pokretanje</strong>. Sažetak broji 9 čvorova, 1 rezervoar, 1 spremnik, 12 cijevi, 1 pumpu i 0 ventila. Formula gubitka tlačne visine je Hazen-Williams, hidraulički vremenski korak je 1,00 hrs, a ukupno trajanje je 24,00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='Što je navedeno';
$ec_lang['lpn_guide_st_what_def']='<p>Odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Promjene stanja</strong>. Svaki redak daje vrijeme promjene i promjenu: pumpa, ventil ili cijev sada otvorena ili sada zatvorena, ili spremnik koji se sada puni, prazni, pun je ili prazan. Navodi se i vremenski korak koji nije potpuno konvergirao. Popis je u vremenskom redoslijedu i sadrži samo promjene, a ne svaki korak. Čita se iz istog pokretanja produljenog razdoblja kao ploča <strong>Tablice</strong> i <strong>Izvještaj: puni</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Otvorite primjer Net1 i odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Promjene stanja</strong>. Spremnik N2 se sada puni u 1:00, prazni u 11:00, puni u 16:00 i prazni u 22:00. Pumpa L9 je sada zatvorena u 10:00, sada otvorena u 15:00 i sada zatvorena u 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Puni</strong>. Tablica ima jedan redak za svaki čvor i vod u svakom koraku izvještavanja, u jedinicama ploče <strong>Tablice</strong>. Njezini stupci su <strong>Vrsta</strong>, <strong>ID</strong>, <strong>Potražnja</strong>, <strong>Tlačna visina</strong>, <strong>Tlak</strong>, <strong>Koncentracija klora</strong>, <strong>Protok</strong>, <strong>Brzina</strong>, <strong>Gubitak tlačne visine</strong>, <strong>Tlačna visina pumpe</strong> i <strong>Status</strong>, a ćelija je prazna gdje element nema takvu veličinu. Popis <strong>Vremenski korak</strong> bira prikazani korak, a <strong>Preuzmi CSV</strong>, <strong>Kopiraj HTML</strong> i <strong>Ispiši izvještaj</strong> obuhvaćaju svaki korak. Bez simulacije produljenog razdoblja tablica prikazuje trenutno rješenje u jednom trenutku.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Otvorite primjer Net1 i odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Puni</strong>. Navedena su 24 elementa u 25 koraka izvještavanja, od 0:00 do 24:00, što je 600 redaka. U 0:00 Čvor 11 ima potražnju 150 gpm, tlačnu visinu 985,23 ft H2O i tlak 119,26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Što izvještaj uspoređuje';
$ec_lang['lpn_guide_cal_what_def']='<p>Odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Kalibracija</strong>. Popis <strong>Parametar</strong> bira što datoteka mjeri: <strong>Potražnju</strong>, <strong>Tlačnu visinu</strong>, <strong>Tlak</strong>, <strong>Koncentraciju klora</strong>, <strong>Protok</strong> ili <strong>Brzinu</strong>. Za svaki se parametar drži jedna datoteka, a gumb <strong>Učitaj datoteku kalibracije…</strong> otvara birač datoteke. Izvještaj ima tri stranice. <strong>Statistika</strong> daje, za svaku lokaciju, broj opažanja, opaženu srednju vrijednost, izračunatu srednju vrijednost, srednju pogrešku i <strong>RMS pogrešku</strong>, zatim redak <strong>Mreža</strong> za sve lokacije zajedno i korelaciju između srednjih vrijednosti. <strong>Dijagram korelacije</strong> stavlja svako mjerenje na njegovu opaženu vrijednost vodoravno i izračunatu vrijednost okomito, s dijagonalom gdje se dvije slažu. <strong>Usporedbe srednjih vrijednosti</strong> crtaju opaženu i izračunatu srednju vrijednost kao par stupaca za svaku lokaciju.</p><p>Izračunata vrijednost čita se iz pokretanja produljenog razdoblja, a mjerenje između dva koraka izvještavanja uspoređuje se s vrijednošću interpoliranom između njih. Mjerenje izvan vremena koja je pokretanje izvijestilo preskače se i broji. Kod rješenja u jednom trenutku svako se mjerenje uspoređuje s tim jednim rezultatom, bez obzira na vrijeme koje datoteka daje. Izvještaj se popunjava nakon što je mreža izračunata.</p>';
$ec_lang['lpn_guide_cal_file_term']='Datoteka kalibracije';
$ec_lang['lpn_guide_cal_file_def']='<p>Tekstualna datoteka s ID-om lokacije, vremenom i izmjerenom vrijednošću u svakom retku. Vrijeme se mjeri od početka simulacije, u decimalnim satima ili satima:minutama. Točka-zarez započinje komentar. Redak samo s vremenom i vrijednošću pripada lokaciji iznad njega. Vrijednosti se čitaju u jedinicama projekta, a izvještaj navodi koju jedinicu. Lokacija koje nema u mreži navodi se, a njezina mjerenja broje se kao preskočena, redak koji se ne može pročitati navodi se po broju retka, a ostatak datoteke se koristi. Datoteka se drži u memoriji za otvoreni projekt i samo za ovo učitavanje stranice. Ne sprema se s projektom ni na ovom uređaju. Kad grafikon <strong>Vremenski niz</strong> prikazuje istu veličinu, izmjerene vrijednosti crtaju se na njemu kao prstenovi.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Otvorite primjer Net1, izračunajte ga i odaberite <strong>Voda</strong>, <strong>Izvještaji</strong>, <strong>Kalibracija</strong>. S odabranim <strong>Tlakom</strong> učitajte datoteku koja daje Čvor 11 kao 118,5 psi u 0:00 i 121,0 psi u 12:00, Čvor 31 kao 110,2 psi u 6:00 i 108,7 psi u 18:00 te Čvor 99 kao 50 psi u 0:00, nakon čega slijedi redak koji nije podatak. Izvještaj kaže da datoteka ima 5 mjerenja na 3 lokacije, navodi Čvor 99 kao da nije u mreži s 1 preskočenim mjerenjem i navodi nečitljiv redak. <strong>Statistika</strong> prikazuje Čvor 11 s 2 opažanja, opaženom srednjom vrijednošću 119,75 psi, izračunatom srednjom vrijednošću 116,53 psi, srednjom pogreškom 3,98 i <strong>RMS pogreškom</strong> 5,12. Čvor 31 ima 109,45, 118,71, 9,26 i 9,79. Redak <strong>Mreža</strong> ima 4 opažanja, srednju pogrešku 6,62 i <strong>RMS pogrešku</strong> 7,81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Korištenje priručnika';
$ec_lang['lpn_guide_keys_term']='Tipkovnički prečaci priručnika';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Otvori priručnik na gumbu alatne trake ili retku izbornika ispod pokazivača ili s fokusom. Drugdje ga otvara s odabranim poljem za pretraživanje. Tipka ga ne otvara dok se tipka u polju ili dok je otvoreno pitanje.</td></tr><tr><td>F1</td><td>Otvori priručnik na stavci za okvir koji ima fokus.</td></tr><tr><td>Ctrl+K</td><td>Otvori priručnik s odabranim poljem za pretraživanje i s odabranim tekstom, do 80 znakova, u njemu. Zamjenjuje Ctrl+K samog preglednika, osim dok je otvoreno pitanje, kad se priručnik ne otvara.</td></tr><tr><td>/</td><td>Odaberi polje za pretraživanje dok priručnik ima fokus.</td></tr><tr><td>Esc</td><td>Dok priručnik ima fokus, zatvori ga i vrati fokus na mjesto na kojem je bio.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Pretraživanje, poveznice i što se pamti';
$ec_lang['lpn_guide_use_def']='<p>Pretraživanje zanemaruje velika slova i dijakritike i navodi retke i stavke koji sadrže upisani tekst. Odabir retka pokazuje gdje se ta kontrola nalazi. Nikada je ne pokreće. Na telefonu, gdje je alatna traka sklopljena, redak alatne trake otvara redak izbornika koji radi isto.</p><p>Adresa stranice prati stavku koja se čita, kao u <code>Looped-Network.php#guide</code>, pa se može kopirati kao poveznica na tu stavku. Zatvaranje priručnika briše je. Priručnik u ovom pregledniku pamti je li bio otvoren, svoj položaj i veličinu te je li popis sadržaja skriven. Na telefonu popis sadržaja počinje skriven.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Također u izborniku {menu}';
$ec_lang['lpn_guide_how_popup']='Svojstva se otvaraju kada odaberete element ili stavku Tekst.';
$ec_lang['lpn_guide_not_shown']='Ova kontrola trenutačno nije na zaslonu.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Tablice';
$ec_lang['lpn_hotkeys_map_heading']='Karta';
$ec_lang['lpn_hotkeys_map_term']='Tipkovnički prečaci karte';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 ili Esc</td><td>Odabir.</td></tr><tr><td>2</td><td>Dodaj čvor.</td></tr><tr><td>3</td><td>Dodaj rezervoar.</td></tr><tr><td>4</td><td>Dodaj spremnik.</td></tr><tr><td>5</td><td>Dodaj cijev.</td></tr><tr><td>6</td><td>Dodaj pumpu.</td></tr><tr><td>7</td><td>Dodaj ventil.</td></tr><tr><td>8</td><td>Dodaj korisnika.</td></tr><tr><td>9</td><td>Dodaj tekst.</td></tr><tr><td>Delete</td><td>Izbriši odabir.</td></tr><tr><td>Ctrl+Z</td><td>Poništi posljednju promjenu.</td></tr><tr><td>+ ili =</td><td>Povećaj prikaz.</td></tr><tr><td>-</td><td>Smanji prikaz.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Zumiraj prozor</strong>: povucite pravokutnik na karti da zumirate na to područje.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Izbornici';
$ec_lang['lpn_hotkeys_menu_term']='Tipkovnički prečaci izbornika';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+slovo</td><td>Otvorite izbornik s tim slovom, zatim pritisnite slovo retka da ga izaberete. Slova se vide dok koristite tipkovnicu. Na Macu koristite Ctrl+Option.</td></tr><tr><td>F10</td><td>Idi na traku izbornika.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Snimka zaslona';
$ec_lang['lpn_hotkeys_snip_term']='Tipkovnički prečaci snimke zaslona';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Izreži isječak, dok je <strong>Snimka zaslona</strong> otvorena.</td></tr><tr><td>E</td><td>Gumica, u prikazu bilježenja.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Poništi</strong> i ponovi, u prikazu bilježenja.</td></tr><tr><td>Esc</td><td><strong>Odustani</strong> od isječka ili napusti gumicu. U prikazu bilježenja zatvara ga kada ništa nije nacrtano.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Nešto ovdje ne valja?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Skriveno';
$ec_lang['lpn_msglog_unhide']='Prikaži';
$ec_lang['lpn_status_hidden_tip']='Ponovno prikaži skrivenu poruku na karti.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Prijavite pogrešku na ovoj stranici. Otvara se okvir u kojem odabirete problem, dodajete komentar i unosite adresu e-pošte ako želite odgovor. Sva polja su neobavezna i ništa se ne šalje dok ne pritisnete Pošalji.';
$ec_lang['lpn_wrong_thanks']='Hvala. Vaša prijava je primljena.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Gotove poruke (neobavezno). Ništa se ne šalje dok ne pritisnete Pošalji.';
$ec_lang['lpn_fb_pick_numbers']='Brojevi izgledaju pogrešno';
$ec_lang['lpn_fb_pick_broken']='Nešto nije radilo';
$ec_lang['lpn_fb_pick_wording']='Tekst ili prijevod je pogrešan';
$ec_lang['lpn_fb_pick_confusing']='Ovo je zbunjujuće';
$ec_lang['lpn_fb_comment']='Komentari (neobavezno)';
$ec_lang['lpn_fb_email']='E-pošta (neobavezno, samo ako želite odgovor)';
$ec_lang['lpn_fb_sends']='Što se šalje: naziv ove stranice, vaš jezik, inačica web-mjesta, šifra poruke na karti ako postoji te ono što ste odabrali ili upisali. Nikada vaš crtež ni vaša mreža. Vaša adresa e-pošte koristi se samo za odgovor.';
$ec_lang['lpn_fb_send']='Pošalji';
$ec_lang['lpn_fb_sending']='Slanje…';
$ec_lang['lpn_fb_failed']='Poruka nije stigla do nas. Ono što ste napisali još je ovdje, pa možete pokušati ponovno.';
$ec_lang['lpn_fb_bad_email']='Ta adresa e-pošte ne izgleda ispravno. Ispravite je ili je ostavite praznom.';
$ec_lang['lpn_fb_busy']='U posljednjih nekoliko minuta stiglo je previše poruka. Ono što ste napisali još je ovdje, pa možete pokušati kasnije.';
$ec_lang['lpn_status_example_opened']='Otvoreno {name} kao kopija. Spremite je pomoću Datoteka, Spremi kao.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Ova stranica nije mogla odrediti veličinu područja crtanja, pa karta prikazuje posljednji prikaz koji je uspjela izračunati. Promjena veličine prozora ponavlja mjerenje. Ako se to nastavi, uobičajen uzrok je proširenje preglednika koje blokira mjerenja stranice.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, scenariji i kontrole, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Četiri scenarija pod Bazom, prosječnim danom: Maksimalan dan (množitelj potražnje 1,5) i Vršni sat (2,25), svaki s podređenim scenarijem puknuća glavnog cjevovoda. Izmišljeni EPANET primjer s klorom, 1 rezervoarom, 1 spremnikom, 1 pumpom i dvije kontrole zasnovane na pravilima. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, scenariji i kontrole, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Četiri scenarija pod Bazom, prosječnim danom: Maksimalan dan (množitelj potražnje 1,5) i Vršni sat (2,25), svaki s podređenim scenarijem puknuća glavnog cjevovoda. Izmišljeni EPANET primjer s klorom, 1 rezervoarom, 1 spremnikom, 1 pumpom i dvije kontrole zasnovane na pravilima. Litre u sekundi, uz metre i milimetre.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, l/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='EPANET-ov primjer u Branfordu, Connecticut, pretvoren iz galona po minuti, stopa i inča: 35 čvorova i 1 spremnik, bez rezervoara, pumpe i ventila, dimenzija otprilike 2 × 4 km. Fluorid, nereaktivna tvar, ulazi na jednom izvoru. Litre u sekundi, uz metre i milimetre.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='EPANET-ov primjer u Branfordu, Connecticut: 35 čvorova i 1 spremnik, bez rezervoara, pumpe i ventila, dimenzija otprilike 1 × 2 milje. Fluorid, nereaktivna tvar, ulazi na jednom izvoru. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, l/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='EPANET-ov primjer u Novatu, Kalifornija, pretvoren iz galona po minuti, stopa i inča, sa svjetskom kartom iza mreže: 92 čvora, 3 spremnika i 2 rezervoara, bez ventila, otprilike 8 × 8 km. Simulacija produljenog razdoblja od 24 sata, s praćenjem izvora iz jezera Lake. Litre u sekundi, uz metre i milimetre.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='EPANET-ov primjer u Novatu, Kalifornija, sa svjetskom kartom iza mreže: 92 čvora, 3 spremnika i 2 rezervoara, bez ventila, otprilike 5 × 5 milja. Simulacija produljenog razdoblja od 24 sata, s praćenjem izvora iz jezera Lake. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Pozadinska slika, nije georeferencirana. 17 čvorova, 1 rezervoar i 1 pumpa. Poslovni objekt riješen za protupožarni protok povrh potražnje maksimalnog dana, u jednom trenutku, nacrtan preko situacijskog plana. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_tool_undo']='Poništi';
$ec_lang['lpn_confirm_example']='Ovo dodaje primjer u mrežu koju već imate. Nastaviti?';
$ec_lang['lpn_field_diameter']='Promjer';
$ec_lang['lpn_demand_tip']='Protok koji se uzima iz mreže na ovom čvoru. Unesite negativan broj za protok koji se ovdje dodaje u mrežu.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Vrijednosti koje sada znače {unit} ({n}). Ništa nije prepisano.';
$ec_lang['lpn_status_converted']='Vrijednosti prepisane u {unit} ({n}).';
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
$ec_lang['lpn_units_length']='Duljina';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Koordinate karte';
$ec_lang['lpn_units_mapcoords_deg']='stupnjevi';
$ec_lang['lpn_units_usft']='US izmjerena stopa';
$ec_lang['lpn_units_elevhead']='Kota i tlačna visina';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Gradijent gubitka tlačne visine';
$ec_lang['lpn_result_gradient_tip']='Gubitak tlačne visine podijeljen duljinom cijevi. Koristite ga za usporedbu cijevi različitih duljina prema jednom projektnom ograničenju.';
$ec_lang['lpn_result_water_age']='Starost vode';
$ec_lang['lpn_result_water_age_tip']='Vrijeme koje je voda koja stiže do ove točke provela u sustavu. Gdje se tokovi spajaju, broj je prosjek starosti pristiglih voda ponderiran protokom. U spremniku je to prosječna starost vode koju sadrži, pa spremnik koji se sporo izmjenjuje obično sadrži najstariju vodu u mreži. Ne postoji propisana granica s kojom bi se uspoređivala, pa je ocijenite prema uvjetima u modeliranom sustavu.';
$ec_lang['lpn_result_source_share']='Udio izvora';
$ec_lang['lpn_result_source_share_tip']='Udio vode koja stiže do ove točke, a potječe iz čvora praćenja. To izvještava analiza Praćenje izvora.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Prosječna starost vode';
$ec_lang['lpn_result_avg_source_share']='Prosječni udio izvora';
$ec_lang['lpn_result_avg_concentration']='Prosječna koncentracija';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Faktor trenja';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Stopa reakcije';
$ec_lang['lpn_result_status']='Status';
$ec_lang['lpn_result_status_open']='Otvoreno';
$ec_lang['lpn_result_status_closed']='Zatvoreno';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Potencijalna energija vode na ovom čvoru, zapisana kao visina vodenog stupca. To je apsolutna visina, dok je tlak manometarsko mjerenje.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Dubina';
$ec_lang['lpn_result_depth_tip']='Dubina vode u spremniku u prikazanom trenutku, mjerena od dna spremnika prema gore: tlačna visina umanjena za kotu spremnika.';
$ec_lang['lpn_result_tank_volume']='Raspoloživi volumen';
$ec_lang['lpn_result_tank_volume_tip']='Volumen vode iznad najniže dubine vode, pa je na toj dubini jednak nuli. Volumen spremnika u EPANET-u uključuje i vodu ispod najniže dubine vode, koja se i dalje računa u miješanje i starost vode, pa kota spremnika ostaje na dnu spremnika.';
$ec_lang['lpn_result_pressure']='Tlak';
$ec_lang['lpn_result_flow']='Protok';
$ec_lang['lpn_result_velocity']='Brzina';
$ec_lang['lpn_result_headloss']='Gubitak tlačne visine';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Vratite samo postavke ovog projekta. Crtež i drugi projekti se ne mijenjaju. Za ponovnu upotrebu skupa postavki spremite datoteku projekta koja sadrži samo postavke.';
$ec_lang['lpn_reset_all_tip']='Izbrišite svaki projekt, svaku pozadinsku sliku, svaku postavku i odabir jedinica, a zatim ponovno učitajte stranicu točno onako kako je vidi posjetitelj koji dolazi prvi put. Ovo je jedino vraćanje koje briše sve.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Ovaj kalkulator pohranjuje jedinice i unose projekta onako kako su uneseni, ali je prije pretvarao brojeve u SI radi pohrane. Ovaj projekt spremljen je prije te promjene, pa su njegovi brojevi pohranjeni u SI. Pretvoriti ih posljednji put u trenutačne jedinice? Za lakšu procjenu, evo nekih promjera koji bi bili pretvoreni, s vrijednostima prije i poslije:';
$ec_lang['lpn_v2_restore_yes']='Pretvori';
$ec_lang['lpn_v2_restore_never']='Ne. Ne pitaj me više.';
$ec_lang['lpn_v2_restore_no']='Zatvori da najprije provjerim trenutne jedinice';
$ec_lang['lpn_storage_too_new']='Ovaj projekt spremljen je novijom verzijom stranice, pa se ovdje ne može otvoriti.';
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
$ec_lang['lpn_tool_file']='Datoteka';
$ec_lang['lpn_menu_edit']='Uredi';
$ec_lang['lpn_menu_insert']='Umetni';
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
$ec_lang['lpn_menu_map']='Karta';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Prikaži kartu ulica';
$ec_lang['lpn_basemap_satellite_show']='Prikaži satelitske snimke';
$ec_lang['lpn_basemap_topo_show']='Prikaži topografsku kartu';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='georeferencirano';
$ec_lang['lpn_xymap']='lokalno';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Pretvori kao…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Kopija od {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Pretvori kao';
$ec_lang['lpn_convas_coordsys_tip']='Koordinatni sustav u koji se kopija pretvara. Kada se razlikuje od sustava ovog projekta, slijede dva koraka postavljanja. Za projekt koji je već georeferenciran, oba se koraka otvaraju dovršena, spremna za prihvaćanje ili promjenu.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Trenutačno: {crs}';
$ec_lang['lpn_convas_epsg']='EPSG koordinatni sustav';
$ec_lang['lpn_convas_epsg_tip']='Odaberite koordinatni sustav iz EPSG registra. WGS 84 (EPSG:4326), geografska širina i dužina, predloženi je izbor. WGS 84 / Pseudo-Mercator (EPSG:3857), uobičajeno zvan Web Mercator, daje x i y u metrima, a njegove udaljenosti na karti premašuju udaljenosti na terenu dalje od ekvatora. Duljine cijevi izračunavaju se kao udaljenosti na terenu u oba sustava.';
$ec_lang['lpn_convas_unnamed']='Neimenovano (lokalno) georeferenciranje';
$ec_lang['lpn_convas_unnamed_tip']='Lokalne koordinate u jedinici dužine, s pridruženom kartom svijeta.';
$ec_lang['lpn_convas_none_tip']='Lokalne koordinate u jedinici dužine, zasad bez karte svijeta.';
$ec_lang['lpn_convas_units_tip']='Jedinice u koje se kopija pretvara.';
$ec_lang['lpn_convas_round']='Zaokruži pretvorene vrijednosti';
$ec_lang['lpn_convas_round_tip']='Korak zaokruživanja, primijenjen samo na brojeve koje ova pretvorba prepisuje. Vrijednosti čija se jedinica ne mijenja ostaju kakve jesu.';
$ec_lang['lpn_convas_round_none']='Bez zaokruživanja';
$ec_lang['lpn_convas_round_flow']='Potražnja i protok';
$ec_lang['lpn_convas_label_col']='Sufiks';
$ec_lang['lpn_convas_label_tip']='Tekst dodan nakon ove vrijednosti na oznakama karte kopije, poput \' mm\' ili \' gpm\'. Unaprijed ispunjeno prema jedinici odabranoj iznad; obrišite ga za bez sufiksa.';
$ec_lang['lpn_convas_oneway']='Pretvaranje natrag je druga pretvorba, a ne poništavanje. Broj pretvoren i zatim pretvoren natrag možda se neće vratiti točno onakav kakav je bio upisan.';
$ec_lang['lpn_convas_ok']='Pretvori';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} jedan je od rijetkih navedenih koordinatnih sustava bez upotrebljivih podataka o projekciji, pa se ne može pretvoriti u njega ni iz njega. Ništa nije pretvoreno.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='Pretvorena kopija je {name}. Izvorni projekt nije promijenjen.';
$ec_lang['lpn_convas_cancelled']='Ništa nije pretvoreno. Kopija je zatvorena, a izvorni projekt nije promijenjen.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Kopirajte ovaj projekt na novu karticu i pretvorite kopiju u koordinatni sustav i jedinice koje odaberete. Kada se koordinatni sustav mijenja, čarobnjak vas vodi kroz približno zumiranje karte iza mreže, a zatim kroz preciznije skaliranje i zakretanje mreže na karti. Ovaj projekt ostaje točno onakav kakav jest. Za georeferenciranje bez pretvaranja ičega upotrijebite Karta, Karta svijeta, Pridruži.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Ovaj projekt je već georeferenciran, pa je mreža već na karti i ništa nije pomaknuto. Provjerite je li na pravom mjestu, zatim pritisnite gumb Postavi model ovdje i gumb Zadrži ovaj položaj.';
$ec_lang['lpn_georef_intro']='Postavljanje modela ima dva koraka. Korak 1 je približan: model ostaje nepomičan na zaslonu dok pomičete i zumirate kartu iza njega, dok lokacija nije ispod modela u približno ispravnom mjerilu. Ovaj korak nema zakretanja. Korak 2 je precizan: povlačite, mijenjate veličinu i zakrećete sam model. Projekt počinje na karti cijelog svijeta, pa najprije pronađite lokaciju, zatim pritisnite gumb Postavi model ovdje.';
$ec_lang['lpn_georef_adjust']='Model je sada pričvršćen na kartu, pa se pomiče zajedno s njom. Povucite model da ga pomaknete, povucite kut da mu promijenite veličinu ili povucite okruglu ručku iznad modela da ga zakrenete. Ili ispod unesite udaljenost na terenu i kut zakreta.';
$ec_lang['lpn_georef_step1']='Korak 1 od 2 — brzi';
$ec_lang['lpn_georef_step2']='Korak 2 od 2 — precizni';
$ec_lang['lpn_georef_step1_hint']='Projekt ostaje nepomičan na zaslonu. Pomičite i zumirajte kartu ispod njega dok karta ne prikaže približno ispravnu lokaciju u približno ispravnom mjerilu, zatim pritisnite gumb Postavi model ovdje.';
$ec_lang['lpn_georef_detach']='Ponovno ga podignite';
$ec_lang['lpn_georef_size_prompt']='Otprilike koliko je širok projekt, od istoka prema zapadu?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Lanac čvorova i cijevi: odredite točku na karti da dodate čvor, zatim odredite svaku sljedeću točku da dodate cijev i čvor. Odredite postojeći čvor da nastavite od njega. Pritisnite Escape da završite lanac.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Lik';
$ec_lang['lpn_tool_add_shape_tip']='Nacrtajte točku, poliliniju ili poligon na karti. Lik je bilješka i nije dio mreže. Odredite svaku točku, zatim ponovno odredite posljednju točku, pritisnite Enter ili kliknite desnom tipkom da završite. Ponovno odredite prvu točku da zatvorite Lik u poligon.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Odabir područja prozorom, lasom ili poligonom.';
$ec_lang['lpn_area_selected']='{n} odabrano.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Ništa nije pronađeno u tom području.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Dodajte i uklonite točke loma cijevi. Odredite točku na cijevi da dodate točku loma, odaberite točku loma da je uklonite i povucite točku loma da je pomaknete. Točka loma mijenja automatsku duljinu, ali ne dodaje niti mijenja lokalne gubitke.';
$ec_lang['lpn_tool_undo_tip']='Duljina povijesti poništavanja = 20 radnji';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Prilagodite cijelu mrežu prozoru karte. Za zumiranje na pravokutnik koji povučete pritisnite W ili kliknite mali trokut u kutu gumba alatne trake Prikaži sve. Pogledajte i kontrole zumiranja karte gore desno.';
$ec_lang['lpn_tool_zoom_selection_tip']='Zumirajte kartu tako da odabrani elementi ispune prozor karte. Prvo odaberite jedan ili više elemenata.';
$ec_lang['lpn_tool_zoom_window_tip']='Odredite kutove ili povucite pravokutnik. Ponovno pritisnite za Zumiraj na cijelo.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Jednostavno ili složeno pronalaženje i zamjena';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Legenda alatne trake';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Vidljivost';
$ec_lang['lpn_color_legend_open_tip']='Pritisnite da otvorite postavke bojenja i promijenite ove boje.';
$ec_lang['lpn_color_node_field']='Boji čvorove prema';
$ec_lang['lpn_color_link_field']='Boji vodove prema';
$ec_lang['lpn_color_ramp_sequential']='Sekvencijalna';
$ec_lang['lpn_color_ramp_diverging']='Divergentna';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Broj raspona';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Raspodjela raspona';
$ec_lang['lpn_color_ranges_note']='Granice ispod su fiksne nakon što su postavljene; ne prate rezultate kako se mijenjaju. Odabir metode klasifikacije podataka iznad postavlja granice prema trenutačnom stanju sustava. Ako ručno promijenite bilo koju vrijednost, metoda iznad postaje Ručno.';
$ec_lang['lpn_color_criterion_note']='Ova metoda uzima svoje granice iz projektnog standarda, pa je broj boja fiksan dok je ova metoda odabrana.';
$ec_lang['lpn_color_break_number']='Granica mora biti broj. Karta je nepromijenjena.';
$ec_lang['lpn_color_break_order']='Svaka granica mora biti veća od prethodne. Karta je nepromijenjena.';
$ec_lang['lpn_color_break_count']='Mora postojati jedna granica manje nego što ima boja. Karta je nepromijenjena.';
$ec_lang['lpn_color_ramp_qualitative']='Kvalitativna';
$ec_lang['lpn_color_ramp_rainbow']='Duga';
$ec_lang['lpn_color_ramp_rainbow_eg']='odgovara EPANET-u';
$ec_lang['lpn_color_example_material']='Materijal';
$ec_lang['lpn_color_ramp_ylgnbu']='Žuta do plave';
$ec_lang['lpn_color_ramp_rdylbu']='Crvena do plave, preko žute';
$ec_lang['lpn_georef_drop']='Postavi model ovdje';
$ec_lang['lpn_georef_finish']='Zadrži ovaj položaj';
$ec_lang['lpn_georef_scale']='Udaljenost na terenu po jedinici crteža';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Izračunato automatski. Uredite za promjenu. Unesite 1 da se koordinate datoteke koriste nepromijenjene kao udaljenost na terenu, primjerice za datoteku bez koordinatnog sustava.';
$ec_lang['lpn_georef_rotation']='Zakret suprotno od kazaljke na satu (stupnjevi)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Zakretanje cijelog modela suprotno od smjera kazaljke na satu, radi usklađivanja s novim koordinatnim sustavom.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Postaviti model na ovo mjesto na karti? Elementi se poslije i dalje mogu povlačiti jedan po jedan. Nastavak odjednom pretvara sve koordinate. Da biste vratili stare koordinate, zatvorite ovaj projekt bez spremanja i otvorite izvorni projekt.';
$ec_lang['lpn_georef_done']='Ovaj projekt sada koristi novi koordinatni sustav. Možete nastaviti povlačiti sve elemente koje treba dodatno prilagoditi.';
$ec_lang['lpn_georef_backdrop_unrotated']='Pozadinska slika pomaknuta je i promijenjena joj je veličina zajedno s modelom, ali nije se mogla zaokrenuti. Koristite Karta, Pozadinska slika, Pomakni da je poravnate.';
$ec_lang['lpn_georef_empty']='Ta datoteka nema mrežu u sebi, pa nema ništa za postaviti.';
$ec_lang['lpn_georef_unavailable']='Alat za postavljanje se nije učitao. Ponovno učitajte stranicu i pokušajte ponovno.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Dovršite pretvorbu gumbom „Zadrži ovaj položaj” ili pritisnite Odustani prije promjene projekta. Postavljanje vrijedi samo za ovaj projekt.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Prije spremanja dovršite postavljanje gumbom „Zadrži ovaj položaj” ili pritisnite Odustani. Projekt se još uvijek postavlja, pa ono što je na zaslonu još nije ono što bi se zapisalo u datoteku.';
$ec_lang['lpn_goto_menu']='Idi na zemljopisnu širinu i dužinu…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Zemljopisna širina i dužina, tim redoslijedom';
$ec_lang['lpn_goto_bad']='To nije jedna zemljopisna širina i jedna dužina. Pokušajte 38 -122, s razmakom između njih.';
$ec_lang['lpn_georef_goto']='Idi na…';
$ec_lang['lpn_georef_twopt']='Koristi dvije poznate točke';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Postavite model točno kada su poznate stvarne zemljopisne širine i dužine dviju točaka na crtežu. Odredite jednu od njih, unesite njezinu zemljopisnu širinu i dužinu, zatim isto učinite za drugu točku. Položaj, mjerilo i zakret izračunavaju se iz te dvije točke. Ponovno pritisnite za odustajanje ili pritisnite Esc.';
$ec_lang['lpn_georef_twopt_pick1']='Odredite točku na crtežu čiju zemljopisnu širinu i dužinu znate.';
$ec_lang['lpn_georef_twopt_pick2']='Sada odredite drugu poznatu točku, što dalje od prve.';
$ec_lang['lpn_georef_twopt_same']='To je točka koju ste odabrali prvu. Odaberite drugu.';
$ec_lang['lpn_georef_twopt_done']='Model je sada postavljen na dvije unesene točke. Provjerite ga, zatim pritisnite gumb Zadrži ovaj položaj.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Donja ploča';
$ec_lang['lpn_pane_toggle_tip']='Prikažite ili sakrijte ploču ispod karte. Sadrži tablicu za svaku vrstu elementa i grafikone.';
$ec_lang['lpn_pane_resize']='Povucite da ploču učinite višom ili nižom';
$ec_lang['lpn_pane_tab_junctions']='Čvorovi';
$ec_lang['lpn_pane_tab_reservoirs']='Rezervoari';
$ec_lang['lpn_pane_tab_tanks']='Spremnici';
$ec_lang['lpn_pane_tab_pipes']='Cijevi';
$ec_lang['lpn_pane_tab_pumps']='Pumpe';
$ec_lang['lpn_pane_tab_valves']='Ventili';
$ec_lang['lpn_pane_tab_tip']='Uređujte elemente kao tablicu nalik proračunskoj. Stupci rezultata ne mogu se uređivati. Tipkovničke prečace pogledajte u Pomoć, Bilješke.';
$ec_lang['lpn_pane_popout']='Otvori u okviru';
$ec_lang['lpn_pane_none']='Ova mreža još nema nijedan od njih.';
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
$ec_lang['lpn_pane_text_attached']='Pridruženo';
$ec_lang['lpn_pane_not_used']='Ne koristi se';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Filtrirano po {q}. Prikazano {n} od {all}.';
$ec_lang['lpn_pane_filter_clear']='Prikaži sve';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Retci koji više ne odgovaraju: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Ništa u ovoj tablici ne odgovara filtru.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Samo odabrano. Prikazano {n} od {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Filtrirano po {q} i samo odabrano. Prikazano {n} od {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Nijedan od odabranih elemenata nije u ovoj tablici.';
$ec_lang['lpn_pane_sel_only']='Samo odabrano';
$ec_lang['lpn_pane_sel_only_none']='Nijedan element nije odabran. Najprije odaberite elemente na karti.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Prikaži scenarije';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Samo zamjene';
$ec_lang['lpn_pane_scn_cur_only']='Samo trenutni scenarij';
$ec_lang['lpn_pane_inactive_show']='Uključi neaktivnu topologiju';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Prikazano {n} od {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Ukloniti zamjene podređenih scenarija (ukupno {n})?';
$ec_lang['lpn_ovm_child_tip']='Podređeni scenariji zamjenjuju ovu vrijednost (ukupno {n}). Kliknite da uklonite njihove zamjene.';
$ec_lang['lpn_ovm_dot_clear']='Kliknite da je uklonite.';
$ec_lang['lpn_ovm_dot_set']='Naslijeđeno. Kliknite da u ovom scenariju postane zamjena s prikazanom vrijednošću.';
$ec_lang['lpn_pane_clear_override']='Ukloni vrijednost scenarija';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} alt.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Zumiraj i odaberi';
$ec_lang['lpn_goto_on_map']='Prikaži na karti';
$ec_lang['lpn_pane_select_on_map']='Odaberi na karti';
$ec_lang['lpn_pane_unselect_on_map']='Poništi odabir na karti';
$ec_lang['lpn_pane_print']='Ispiši tablicu';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Kopiraj sa zaglavljima stupaca';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Izvoz u {format}';
$ec_lang['lpn_export_table_current']='Trenutna';
$ec_lang['lpn_export_table_all']='Sve';
$ec_lang['lpn_export_table_go']='Izvezi';
$ec_lang['lpn_export_table_scn_note']='Rezultati se izvoze samo za scenarij koji je posljednji izračunan.';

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
$ec_lang['lpn_menu_project']='Voda';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Sve što je specifično za modeliranje vodovodne mreže (osim tipki za reprodukciju animacije)';
$ec_lang['lpn_tables_menu']='Tablice';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Promijeni vrstu';
$ec_lang['lpn_morph_tip']='Promijenite odabrane čvorove u čvorove, rezervoare ili spremnike, ili odabrane vodove u cijevi, pumpe ili ventile. Svaki zadržava svoj ID, položaj, spojeve i svaku vrijednost koju ima i nova vrsta. U Bazi se mijenja sam element, a ako bi se neka vrijednost izgubila, prvo se traži potvrda. U bilo kojem drugom scenariju nova vrsta je zamjena samo u tom scenariju, a vrijednosti koje ima samo nova vrsta počinju od Postavke > Elementi > Vrijednosti novih elemenata.';
$ec_lang['lpn_morph_ok']='Promijeni';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Čvor se može promijeniti samo u drugu vrstu čvora, a vod samo u drugu vrstu voda. Nije promijenjeno: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Vrsta ovog elementa u ovom scenariju, postavljena naredbom Promijeni vrstu. Uklonite zamjenu da koristite vrstu nadređenog scenarija.';
$ec_lang['lpn_change_type_lost']='Ove vrijednosti bit će izgubljene:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Svaki redak: ID: svojstvo i vrijednost koji bi se izgubili';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, u scenariju {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, u alternativi {alternative}';
$ec_lang['lpn_change_type_more']='I još {n}.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Ove vrijednosti zadržavaju vodno lice na istom mjestu. Tlačna visina rezervoara jednaka je koti spremnika plus dubina vode u njemu, a dubina vode u spremniku jednaka je tlačnoj visini rezervoara minus kota:';
$ec_lang['lpn_change_type_meaning']='Ove kontrole i pravila ispituju čvor koji se mijenja i čitat će ga drukčije: čvor se ispituje prema tlaku, a spremnik ili rezervoar prema razini vode.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Ove vrijednosti su nove, postavljene kao na novocrtanom elementu:';
$ec_lang['lpn_change_type_no_curve']='{id}: nema krivulje tlačne visine pumpe, pa pumpa ne daje tlačnu visinu dok se ne odabere, a izvoz u .inp upisuje je kao cijev';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, u scenariju {scenario}, postaje {new}';
$ec_lang['lpn_change_type_customers']='Cijev je jedina koja opskrbljuje korisnike, pa se ovi korisnici umjesto toga spajaju na čvor prikazan u zagradama, gdje je njihova potražnja već primijenjena. Ostaju gdje su nacrtani, a njihova potražnja ostaje nepromijenjena:';
$ec_lang['lpn_change_type_setting']='Ove kontrole i pravila zadaju ili ispituju postavku voda koja se mijenja. Postavka je druga veličina na cijevi, pumpi i ventilu, pa će je čitati drukčije:';
$ec_lang['lpn_change_type_rules']='Ovi retci pravila navode vod prema njegovoj vrsti i umjesto toga navodit će njegovu novu vrstu:';
$ec_lang['lpn_tables_menu_tip']='Pregledajte i uređujte elemente u tablicama na donjoj ploči.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Pokreće simulaciju. Nije potrebno dok je u Postavke, Izračun, Rješavač označeno „Izračunavaj automatski”. Kad je oznaka uklonjena, na alatnoj traci pojavljuje se gumb Izračunaj.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Izračunavaj automatski';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Isključite ako je ponovni izračun prespor. Dok je ovo uključeno, gumb Pokreni je skriven.';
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
$ec_lang['lpn_time_run_slow']='Izračun ove mreže trajao je {secs} s, a označeno je „Izračunavaj automatski”, pa se izračunava nakon svake promjene. Da to zaustavite i prikažete gumb Izračunaj, uklonite oznaku „Izračunavaj automatski” u Postavke, Izračun, Rješavač.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Pomoć';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Galerija snimaka zaslona';
$ec_lang['lpn_help_walkthroughs']='Vodiči';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Izbriši mrežu';
$ec_lang['lpn_confirm_delete_network']='Izbrisati svaki čvor, cijev i tekst u ovom projektu? Pozadinska slika, naziv projekta i postavke se zadržavaju.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Pronađi i zamijeni';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Kopiraj svojstva';
$ec_lang['lpn_copy_props_done']='Kopirana svojstva elementa {id}.';
$ec_lang['lpn_copy_props_no_overrides']='Nema zamjena za kopiranje.';
$ec_lang['lpn_copy_props_done_ov']='Kopirane zamjene elementa {id} u ovom scenariju.';
$ec_lang['lpn_paste_alt_created']='Stvorena alternativa {name} kategorije {category} za ovaj scenarij.';
$ec_lang['lpn_paste_props_menu']='Zalijepi svojstva na odabrane';
$ec_lang['lpn_paste_props_off_none']='Ništa nije kopirano. Desnim klikom ili dugim pritiskom na element odaberite Kopiraj svojstva.';
$ec_lang['lpn_paste_props_off_select']='Odaberite elemente na koje lijepite, zatim odaberite Zalijepi svojstva na odabrane.';
$ec_lang['lpn_paste_props_off_kind']='Nijedan odabrani element ne može prihvatiti kopirana svojstva.';
$ec_lang['lpn_tsb_menu']='Grafikon vremenskog niza';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Uredi tekst';
$ec_lang['lpn_ctx_reset_position']='Vrati položaj';
$ec_lang['lpn_ctx_reset_position_off_tip']='Položaj se može vratiti samo oznaci ili pripojenom Tekstu koji je povučen sa svog mjesta.';
$ec_lang['lpn_tsb_off_tip']='Treba rezultate produljenog razdoblja. Postavite Ukupno vrijeme rada u Postavke, Izračun, Vrijeme i izračunajte.';
$ec_lang['lpn_tsb_close']='Zatvori grafikon';
$ec_lang['lpn_tsb_resize']='Povucite za promjenu veličine';
$ec_lang['lpn_tsb_quantity']='Veličina za grafikon';
$ec_lang['lpn_tsb_max']='Zatvorite jedan grafikon prije otvaranja drugog. Najviše {n} ostaje otvoreno.';
$ec_lang['lpn_paste_done_one']='Zalijepljena svojstva elementa {id} na {to}. Promijenjene vrijednosti: {n}.';
$ec_lang['lpn_paste_done_many']='Zalijepljena svojstva elementa {id} na {m} elemenata. Promijenjene vrijednosti: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Nije zalijepljeno: {n} (potražnja je popis kategorija).';
$ec_lang['lpn_paste_skip_valve']='Nije zalijepljeno: {n} (vrste ventila se razlikuju).';
$ec_lang['lpn_find_title']='Pronađi i zamijeni';
$ec_lang['lpn_find_scope']='Što pretražiti';
$ec_lang['lpn_find_scope_all']='Sve';
$ec_lang['lpn_find_scope_source']='Izvor';
$ec_lang['lpn_find_source_no_chemical']='Ne prati se nijedna kemikalija, pa nijedan čvor nema izvor.';
$ec_lang['lpn_find_property']='Svojstvo';
$ec_lang['lpn_find_condition']='Uvjet';
$ec_lang['lpn_find_value']='Vrijednost';
$ec_lang['lpn_find_btn']='Pronađi';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Filtriraj u trenutnoj tablici';
$ec_lang['lpn_find_filter_tip']='Prikaži samo retke koji odgovaraju polju „Što pretražiti” iznad, u svakoj pretraženoj tablici.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} od {all}';
$ec_lang['lpn_find_filter_summary']='Filtrirano prema {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Ovaj upit se ne odnosi ni na jednu tablicu.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='sadrži';
$ec_lang['lpn_find_op_equals']='jednako';
$ec_lang['lpn_find_op_gt']='veće od';
$ec_lang['lpn_find_op_lt']='manje od';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='prazno';
// {n} is a whole number.
$ec_lang['lpn_find_count']='Pronađeno: {n}. Odaberite jedan da odete do njega.';
$ec_lang['lpn_find_shift_hint']='Shift+klik za preklopno dodavanje: dodaje ako element nije u odabiru, ili uklanja ako već jest u odabiru.';
$ec_lang['lpn_find_none']='Ništa ne odgovara.';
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
$ec_lang['lpn_find_op_top']='{n} najvećih';
$ec_lang['lpn_find_op_bottom']='{n} najmanjih';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Unesite što tražiti.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Povezanost';
$ec_lang['lpn_find_prop_demand_desc']='Opis kategorije potražnje';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='nema veza na čvoru';
$ec_lang['lpn_find_op_conn_noopen']='nema otvorenih veza na čvoru';
$ec_lang['lpn_find_op_conn_nolinksource']='nema puta preko veza do izvora';
$ec_lang['lpn_find_op_conn_noopensource']='nema otvorenog puta do izvora';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Svaki čvor je povezan.';
$ec_lang['lpn_find_conn_no_fixed']='Ova mreža nema rezervoar ni spremnik, pa nema izvora do kojeg bi se moglo doći. Mogu se pretraživati samo nema veza na čvoru i nema otvorenih veza na čvoru.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='Zadana pretraga kao tekstualni upit. Promjena upita ažurira kontrole iznad.';
$ec_lang['lpn_find_query_label']='Upit';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Kombinirajte uvjete pomoću I, ILI i ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='I';
$ec_lang['lpn_find_q_or']='ILI';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Kontrole ne mogu izraziti upit ispod, pa su skrivene.';
$ec_lang['lpn_find_q_restore']='Umjesto toga koristi kontrole';
$ec_lang['lpn_replace_q_bad']='Ovaj upit nije moguće razumjeti, pa se ništa ne može promijeniti. Prvo ga ispravite iznad.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(na znaku {n})';
$ec_lang['lpn_find_q_err_empty']='Upit je prazan, pa se ništa neće pretraživati.';
$ec_lang['lpn_find_q_err_scope']='Ne postoji ništa što se zove {w} za pretraživanje. Pokušajte jedno od: {list}';
$ec_lang['lpn_find_q_err_dot']='Stavite točku između onoga što tražite i njegovog svojstva, npr. Čvor.ID';
$ec_lang['lpn_find_q_err_prop']='Nije svojstvo od {scope}: {w}. Pokušajte jedno od: {list}';
$ec_lang['lpn_find_q_err_op']='Nije uvjet za {prop}: {w}. Pokušajte jedno od: {list}';
$ec_lang['lpn_find_q_err_value']='Ovaj uvjet zahtijeva vrijednost nakon sebe: {op}';
$ec_lang['lpn_find_q_err_quote']='Stavite navodnike oko tekstualne vrijednosti: {w} nije broj.';
$ec_lang['lpn_find_q_err_quote_end']='Ovaj tekst pod navodnicima nema završni navodnik.';
$ec_lang['lpn_find_q_err_close']='Ova zagrada ( otvorena je i nikad zatvorena.';
$ec_lang['lpn_find_q_err_open']='Ova zagrada ) ništa ne zatvara.';
$ec_lang['lpn_find_q_err_end']='Ovdje se ništa nije očekivalo. Spojite dvije pretrage pomoću {and} ili {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Promijeni pronađeno';
$ec_lang['lpn_replace_prop']='Svojstvo koje treba promijeniti';
$ec_lang['lpn_replace_value']='Nova vrijednost';
$ec_lang['lpn_replace_source']='Izvor nove vrijednosti';
$ec_lang['lpn_replace_asked']='Zatražene kote za čvorove ({n}). Rezultati se prikazuju kada se prime.';
$ec_lang['lpn_replace_btn']='Zamijeni';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Promijeniti elemente ({n})?';
$ec_lang['lpn_replace_apply']='Promijeni ih';
$ec_lang['lpn_replace_done']='Promijenjeni elementi: {n}. Ovo se može poništiti u jednom koraku.';
$ec_lang['lpn_replace_none']='Ništa se ne bi promijenilo.';
$ec_lang['lpn_replace_no_value']='Unesite novu vrijednost.';
$ec_lang['lpn_replace_scope']='Odaberite jednu vrstu elementa iznad. Zamijeni mijenja vrijednosti samo na toj vrsti.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Profil';
$ec_lang['lpn_graphs_menu']='Grafikoni';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Profil duž rute';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Odaberite čvor u kojem put počinje.';
$ec_lang['lpn_profile_draw_more']='Pomičite pokazivač preko karte da vidite put. Odaberite čvor da ga dodate. Dvaput kliknite za završetak. Esc otkazuje.';
$ec_lang['lpn_profile_draw_blocked']='Nema rute od {a} do {b}. Odaberite drugi početni ili završni čvor.';
$ec_lang['lpn_profile_tap_start']='Odaberite čvor u kojem put počinje.';
$ec_lang['lpn_profile_tap_more']='Odaberite čvor da vidite put. Pritisnite i držite da ga dodate. Dvaput dodirnite za završetak. Ponovno pritisnite Profil za odustajanje.';
$ec_lang['lpn_profile_say_idle']='Ponovno pritisnite Profil da odaberete novu rutu na karti.';
$ec_lang['lpn_profile_none']='Ruta još nije odabrana. Ponovno pritisnite Profil da je odaberete na karti.';
$ec_lang['lpn_profile_choose']='Odaberite početni i završni čvor.';
$ec_lang['lpn_profile_no_path']='Ova dva čvora nisu povezana nijednom rutom.';
$ec_lang['lpn_profile_no_solve']='Još nema rezultata, pa je nacrtana samo linija terena.';
$ec_lang['lpn_profile_summary']='Čvorovi: {n}, duljina: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Udaljenost duž rute ({u})';
$ec_lang['lpn_profile_axis_elev']='Kota i tlačna visina ({u})';
$ec_lang['lpn_profile_ground']='Površina terena';
$ec_lang['lpn_profile_hgl']='Hidraulička linija (HGL)';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Uredi';
$ec_lang['lpn_profile_edit_tip']='Promijenite jedan kraj rute ili uklonite jedan čvor s nje, bez ponovnog crtanja cijele rute.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Povucite bilo koju točku na putu da je pomaknete. Odaberite točku koju ste dodali da je uklonite.';
$ec_lang['lpn_profile_edit_tap']='Povucite bilo koju točku na putu da je pomaknete. Odaberite točku koju ste dodali da je uklonite.';
$ec_lang['lpn_profile_edit_nowhere']='Točka na ruti mora biti čvor. Ruta je nepromijenjena.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Spremljene rute';
$ec_lang['lpn_profile_new']='Nova spremljena ruta…';
$ec_lang['lpn_profile_new_name']='Ruta {n}';
$ec_lang['lpn_profile_rename']='Preimenuj rutu…';
$ec_lang['lpn_profile_delete']='Izbriši rutu';
$ec_lang['lpn_profile_open']='Otvori EPANET datoteku profila…';
$ec_lang['lpn_profile_file_done']='Profil je pročitan iz datoteke: pronađeno je {used} od {total} čvorova u ovoj mreži.';
$ec_lang['lpn_profile_file_missing']='Navedeno u datoteci, a nema u ovoj mreži: {ids}.';
$ec_lang['lpn_profile_file_short']='Datoteka navodi manje od dva čvora iz ove mreže, pa nema profila za crtanje.';
$ec_lang['lpn_profile_prompt_name']='Naziv ove rute';
$ec_lang['lpn_profile_delete_confirm']='Izbrisati spremljenu rutu {name}? Sam crtež se ne mijenja.';
$ec_lang['lpn_profile_none_saved']='Još nema spremljenih ruta';
$ec_lang['lpn_profile_missing']='Spremljena ruta {name} koristi čvorove kojih nema u ovom projektu: {ids}';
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
$ec_lang['lpn_ts_menu']='Vremenski niz';
$ec_lang['lpn_ts_tip']='Prikažite grafikon rezultata za jedan ili više elemenata tijekom simulacije produljenog razdoblja.';
$ec_lang['lpn_ts_title']='Vrijednosti u odnosu na vrijeme';
$ec_lang['lpn_ts_group_nodes']='Čvorovi';
$ec_lang['lpn_ts_group_links']='Vodovi';
$ec_lang['lpn_pgraph_none']='Ovaj element nema rezultata u trenutačnom pokretanju.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Udio izvora iz čvora {node}';
$ec_lang['lpn_result_pump_head_tip']='Tlačna visina koju pumpa dodaje od usisa do potiska, prikazana kao pozitivan broj. Rješavač i EPANET datoteke bilježe je kao negativan gubitak tlačne visine.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Tlačna visina pumpe';
$ec_lang['lpn_ts_add']='Dodaj odabrano';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Nema ničega za dodavanje.';
$ec_lang['lpn_ts_clear']='Ukloni sve';
$ec_lang['lpn_ts_chip_tip']='Ukloni {id} s grafikona';
$ec_lang['lpn_ts_none']='Za sada nema ničega za prikaz. Odaberite elemente na karti i kliknite Dodaj odabrano.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Još nema rezultata proširenog razdoblja. Pritisnite Izračunaj da pokrenete simulaciju.';
$ec_lang['lpn_ts_summary']='Elementi: {n}, vremena izvještavanja: {steps}';
$ec_lang['lpn_ts_axis_time']='Proteklo vrijeme';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Učestalost';
$ec_lang['lpn_freq_tip']='Razdioba učestalosti za svojstvo';
$ec_lang['lpn_freq_title']='Raspodjela vrijednosti';
$ec_lang['lpn_freq_none']='Za ovu vrijednost još nema rezultata, pa nema ništa za prikaz.';
$ec_lang['lpn_freq_summary']='Prikazano: {n} od {total}';
$ec_lang['lpn_freq_summary_time']='Prikazano: {n} od {total}, u {time}';
$ec_lang['lpn_freq_axis_percent']='Postotak manje od';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Izolinije';
$ec_lang['lpn_contour_tip']='Prikažite na karti prikaz izolinija: boje čvorova šire se uzduž cijevi i pored njih, s označenim izolinijama. Otvara okvir za podešavanje ili isključivanje.';
$ec_lang['lpn_contour_plot']='Izolinije: prikaz';
$ec_lang['lpn_contour_show']='Prikaži crtež';
$ec_lang['lpn_contour_fill']='Ispuna';
$ec_lang['lpn_contour_fill_tip']='Glatko stapa boje iz jednog razreda u drugi. Pojasevi boje svaki razred legende boja jednolično.';
$ec_lang['lpn_contour_fill_smooth']='Glatko';
$ec_lang['lpn_contour_fill_bands']='Pojasevi';
$ec_lang['lpn_contour_opacity']='Neprozirnost ispune';
$ec_lang['lpn_contour_lines']='Izolinije';
$ec_lang['lpn_contour_interval']='Razmak';
$ec_lang['lpn_contour_buffer']='Zona (× medijan duljine cijevi)';
$ec_lang['lpn_contour_buffer_unit']='× medijan duljine cijevi';
$ec_lang['lpn_contour_buffer_tip']='Doseg boje od svake cijevi, kao višekratnik medijana duljine cijevi. U vanjskom dijelu postupno blijedi.';
$ec_lang['lpn_contour_few']='Premalo čvorova za izolinije.';
$ec_lang['lpn_contour_support']='Prikaz izolinija: {n} čvorova, interpolirano uzduž {p} cijevi i do {k} puta medijana duljine cijevi pored njih. Nema boje preko pumpi, ventila ni zatvorenih vodova.';
$ec_lang['lpn_contour_support_lines']='Izolinije svakih {i} {u}.';
$ec_lang['lpn_contour_too_many']='Previše izolinija pri ovom razmaku; povećajte ga da bi se iscrtale.';
$ec_lang['lpn_contour_dem']='Teren između čvorova iz Mapbox DEM-a';
$ec_lang['lpn_contour_dem_tip']='Između čvorova tlak postaje interpolirana tlačna visina minus visina terena iz Mapbox DEM-a, pa može pasti ispod najnižeg tlaka čvora na brdu na kojem mreža nema čvora. Teren shvatite kao kartu slojnica, a ne kao geodetsko mjerenje.';
$ec_lang['lpn_contour_support_dem']='Između čvorova tlak je interpolirana tlačna visina minus kota terena iz Mapbox DEM-a, očitana otprilike svakih {m} m.';
$ec_lang['lpn_contour_dem_failed']='Teren se nije mogao očitati iz Mapbox DEM-a, pa se tlak interpolira samo između čvorova.';
$ec_lang['lpn_contour_consent_1']='Crtanje tlaka preko terena šalje područje koje vaša mreža pokriva, kao brojeve Mapbox pločica karte, na api.mapbox.com, radi očitanja visine terena tamo.';
$ec_lang['lpn_contour_consent_2']='Ovo je drugo pitanje od slika karte iza vašeg projekta. Slike samo govore gdje gledate. Ove pločice govore gdje je vaša mreža. Mapbox će primiti te brojeve pločica i vašu IP adresu. Ne šaljemo ništa drugo: ni ime, ni cijevi, ni projekt. Ne vodimo nikakav zapis o tome, a na ovom uređaju ne pohranjuje se ništa osim vašeg odgovora na ovo pitanje.';
$ec_lang['lpn_contour_consent_3']='Smijemo li poslati Mapboxu brojeve pločica područja vaše mreže?';
$ec_lang['lpn_contour_consent_4']='Ako odgovorite ne, sve ostalo na ovoj stranici radi točno kao i sada, a prikaz izolinija crta se samo između čvorova. Odgovor „da“ pamtimo kako ne bismo ponovno pitali. Odgovor „ne“ ne pohranjuje se uopće.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Bilanca protoka';
$ec_lang['lpn_sysflow_tip']='Prikažite grafikonom ukupni proizvedeni i ukupni potrošeni protok u odnosu na vrijeme, tijekom simulacije proširenog razdoblja. Spremnici nisu ni u jednom zbroju, pa gdje se dvije linije razilaze, spremnici se pune ili prazne.';
$ec_lang['lpn_sysflow_title']='Bilanca protoka';
$ec_lang['lpn_sysflow_produced']='Proizvedeno';
$ec_lang['lpn_sysflow_produced_tip']='Ukupni protok u mrežu iz rezervoara i iz negativnih potražnji.';
$ec_lang['lpn_sysflow_consumed']='Potrošeno';
$ec_lang['lpn_sysflow_consumed_tip']='Zbroj svake pozitivne potražnje: voda povučena iz mreže na čvorovima i svaki protok u rezervoar.';
$ec_lang['lpn_view_units']='Jedinice';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Spremi sve';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Projekt{n}';
$ec_lang['lpn_project_copy_suffix']='(kopija)';
$ec_lang['lpn_project_rename']='Preimenuj';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Novi projekt…';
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
$ec_lang['lpn_new_coordsys']='Koordinatni sustav';
$ec_lang['lpn_new_coordsys_tip']='Odaberite koordinatni sustav svoje mreže. Jedini način da se ovaj izbor promijeni jest „Datoteka, Pretvori kao…” u novi projekt, a ta je pretvorba približna.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Lokalno, shematsko ili prilagođeno';
$ec_lang['lpn_new_coordsys_local_tip']='Nije georeferencirano. Pridružite vlastitu pozadinsku sliku ili nijednu.';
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
$ec_lang['lpn_crs_view']='Filtriraj prema prikazu karte';
$ec_lang['lpn_crs_view_tip']='Nudi samo koordinatne sustave koji pokrivaju mjesto koje karta prikazuje. Isključite da pročitate cijeli popis.';
$ec_lang['lpn_crs_place']='Pretraga po nazivu mjesta';
$ec_lang['lpn_crs_place_tip']='Pretraživanja se šalju usluzi OpenStreetMap za nazive mjesta, a dopuštenje se traži prvi put. Novi geografski projekt također počinje na ovdje pronađenom mjestu.';
$ec_lang['lpn_crs_search']='Pretraži';
$ec_lang['lpn_crs_name']='Filtar naziva koordinatnog sustava';
$ec_lang['lpn_crs_name_tip']='Tekst koji filtrira popis: prikazuju se samo koordinatni sustavi čiji naziv ili EPSG kod sadrži taj tekst.';
$ec_lang['lpn_crs_list_tip']='Koordinatni sustavi koji zadovoljavaju gornje filtre. Odaberite jedan, zatim pritisnite U redu.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Još nije pretraženo nijedno mjesto, pa je ponuđen cijeli popis. Pretražite mjesto iznad ili zumirajte kartu da ga suzite.';
$ec_lang['lpn_crs_count']='{n} od {total} koordinatnih sustava na popisu.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} od {total} koordinatnih sustava pokriva ovu mrežu.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(bez karte)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(predloženo)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} jedan je od rijetkih navedenih koordinatnih sustava bez upotrebljivih podataka o projekciji. To znači da karta svijeta, pretraga naziva mjesta i DEM kote ne rade. Vaše koordinate nisu pogođene.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='neimenovano';
$ec_lang['lpn_crs_none']='Nije georeferencirano';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Jedinice i druge postavke pohranjuju se sa svakim projektom, pa se ovaj izbor primjenjuje samo na ovaj projekt i ne sprema se kao postavka preglednika. Da biste ponovno koristili postavke, spremite prazan projekt kao predložak i počnite svaki novi projekt iz njega.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Petaluma, Kalifornija';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Stvori';
$ec_lang['lpn_file_open']='Otvori…';
$ec_lang['lpn_file_save']='Spremi';
$ec_lang['lpn_file_saveas']='Spremi kao…';
$ec_lang['lpn_file_revert']='Vrati';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Nedavne datoteke';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='Dopuštenje za otvaranje te datoteke nije dano, pa nije otvorena.';
$ec_lang['lpn_recent_gone']='Nije moguće otvoriti {file}. Možda je premještena, preimenovana ili izbrisana, pa je uklonjena s popisa nedavnih.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Novi projekt';
$ec_lang['lpn_tab_all']='Svi projekti';
$ec_lang['lpn_tab_menu']='Izbornik projekta';
$ec_lang['lpn_tab_duplicate']='Dupliciraj';
$ec_lang['lpn_tab_move_left']='Pomakni lijevo';
$ec_lang['lpn_tab_move_right']='Pomakni desno';
$ec_lang['lpn_tab_unsaved']='Nije spremljeno u datoteku';
$ec_lang['lpn_import_bad_file']='Tu datoteku nije moguće pročitati kao projekt spremljen s ove stranice.';
$ec_lang['lpn_import_no_room']='Nema dovoljno preostalog prostora u pohrani preglednika za dodavanje ovog projekta. Izbrišite projekt koji vam više ne treba i pokušajte ponovno.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='U redu';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='Uvezi…';
$ec_lang['lpn_file_import_inp']='EPANET datoteka…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Izradite novi projekt iz EPANET datoteke ili, kad je projekt otvoren, ažurirajte ga iz datoteke. Datoteka je u izvoznom formatu .inp (poželjno) ili u izvornom formatu .net (krajnja mogućnost). Da biste otvorili i model EPANET-MSX, istodobno odaberite njegovu datoteku .msx.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Izvezi…';
$ec_lang['lpn_file_export_item_inp']='EPANET datoteka…';
$ec_lang['lpn_file_export_item_geojson']='GeoJSON datoteka…';
$ec_lang['lpn_file_export_item_ods']='ODS datoteka…';
$ec_lang['lpn_file_export_item_xlsx']='XLSX datoteka…';
$ec_lang['lpn_file_export_item_csv']='CSV datoteka…';
$ec_lang['lpn_file_export_tables_tip']='Preuzmite tablice onako kako ih prikazuje ploča Tablice, u jednoj radnoj knjizi s listom za svaku tablicu (i za svaki scenarij koji odaberete), plus list za svaku knjižnicu koja ima stavke: obrasci, krivulje, vrste cijevi, armatura, kontrole i pravila. Rezultati su uključeni samo za scenarij koji je posljednji izračunan.';
$ec_lang['lpn_file_export_csv_tip']='Preuzmite tablicu onako kako je prikazuje ploča Tablice. Jedna tablica dolazi kao jedna CSV datoteka, bez knjižnica. Više tablica ili scenarija dolazi kao jedna zip datoteka CSV datoteka, s datotekom za svaku knjižnicu koja ima stavke. Rezultati su uključeni samo za scenarij koji je posljednji izračunan.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Preuzmite ovu mrežu kao EPANET .inp datoteku (u zip datoteci sa slikom, ako postoji). Sve što .inp format ne može sadržavati navedeno je poslije.';
$ec_lang['lpn_status_inp_exported']='Izvezeno {file}.';
$ec_lang['lpn_status_inp_exported_picture']='Izvezeno {zip}, koji sadrži EPANET datoteku {file}, pozadinsku sliku {picture} i datoteku za georeferenciranje {world}. Raspakirajte sve tri u jednu mapu, zatim tamo otvorite .inp u EPANET-u; slika se otvara s njom.';
$ec_lang['lpn_status_inp_exported_no_picture']='Izvezeno {file}. Pozadinsku sliku nije bilo moguće spremiti, pa .inp ne navodi nijednu; u EPANET-u je dodajte pomoću Pogled > Pozadina > Učitaj.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} od ovih korisnika dodijeljeno je čvoru koji je u ovom scenariju neaktivan, pa njihova potražnja nije u datoteci.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Ove kontrole i pravila upućuju na element koji je u ovom scenariju neaktivan, pa nisu u datoteci: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} stvari koje .inp format ne može sadržavati.';
$ec_lang['lpn_inp_export_difference_one']='Jedna stvar koju .inp format ne može sadržavati.';
$ec_lang['lpn_inp_export_refused']='Ovaj projekt se ne može zapisati kao EPANET datoteka: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='DXF datoteka…';
$ec_lang['lpn_file_export_dxf_tip']='Preuzmite ovu mrežu za AutoCAD i druge CAD programe. Čvorovi se zapisuju kao blokovi simbola; cijevi, pumpe i ventili zapisuju se kao polilinije; a svaki element nosi svoj ID i vrijednosti svojstava, u jedinicama projekta, kao atribute bloka.';
$ec_lang['lpn_dxf_export_no_utm']='DXF datoteka nije napisana: ova mreža leži izvan geografskih širina koje UTM pokriva (80° J do 84° S), a crtežu je potrebna ravna mreža na kojoj će se crtati.';
$ec_lang['lpn_dxf_export_refused']='DXF datoteka nije napisana: nije se učitala pretvorba koordinata koja je potrebna. Provjerite vezu i pokušajte ponovno.';
$ec_lang['lpn_dxf_export_failed']='DXF datoteka nije napisana: zaustavila ju je pogreška na ovoj stranici ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Koordinate: X i Y ovog projekta, u {unit}. Koordinatni sustav nije naveden.';
$ec_lang['lpn_dxf_note_crs']='Koordinate: {crs}, točno onako kako ih ovaj projekt navodi.';
$ec_lang['lpn_dxf_note_geo']='Koordinate: {crs}, u metrima, a ne geografska širina i dužina. Geografske širine i dužine projekta pretvorene su u tu mrežu.';
$ec_lang['lpn_dxf_exported_geo']='Izvezeno {file}. Njegove koordinate su {crs}, u metrima, a ne geografska širina i dužina.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='Slojevi se nazivaju {prefix}, šifra elementa, crtica i alternativa, kao u {example}. Svaki element je blok umetnut u mjerilu 1 s atributima visine 1 jedinica; promijenite mjerilo blokova da postavite visinu teksta. Svaki atribut je vidljiv; atributi jednog elementa složeni su u stupac pokraj njegova simbola.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Vrijednosti dulje nego što DXF datoteka dopušta ({max} znakova): {n}. Svaka je skraćena i završava s tri točke.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Čvorovi s više od jedne kategorije potražnje: {n}. Njihov atribut {tag} sadrži zbroj baznih potražnji svih kategorija.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Preuzmite ovu mrežu kao GeoJSON datoteku za QGIS, ArcGIS Pro i druge GIS programe. Čvorovi, spremnici i rezervoari su točke, a cijevi, pumpe i ventili linije koje prate svoje vrhove. Položaji su geografska širina i dužina. Rezultati su uključeni samo kada je mreža riješena.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Radni prostor…';
$ec_lang['lpn_file_export_workspace_tip']='Preuzmite malu datoteku koja sadrži raspored ove stranice: gdje se nalaze ploče, stupci tablica i okviri, njihove veličine te koji su otvoreni, usidreni ili skriveni, uz opcije prikaza ove stranice, primjerice koji se baloni pomoći i kartica pri prelasku pokazivačem prikazuju. U njoj nisu vaši projekti, postavke projekta ni kolačići (jezik, privola, jedinice). Učitajte je na drugom zaslonu ili pregledniku pomoću Datoteka, Uvezi, Radni prostor.';
$ec_lang['lpn_file_import_workspace']='Radni prostor…';
$ec_lang['lpn_file_import_workspace_tip']='Primijenite datoteku radnog prostora spremljenu pomoću Datoteka, Izvezi, Radni prostor: raspored ploča, stupaca tablica i okvira te opcije prikaza ove stranice, primjerice koji se baloni pomoći i kartica pri prelasku pokazivačem prikazuju. Vaši projekti i kolačići ne mijenjaju se.';
$ec_lang['lpn_workspace_exported']='Radni prostor spremljen u {file}: postavki {n}.';
$ec_lang['lpn_workspace_imported']='Radni prostor primijenjen iz {file}. Primijenjene postavke: {n}. Vraćeno na zadano: {r}.';
$ec_lang['lpn_workspace_ignored']='Zanemareni unosi jer nisu prepoznati: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Ova se datoteka nije mogla pročitati kao radni prostor, pa ništa nije promijenjeno.';
$ec_lang['lpn_workspace_refused_format']='Ovo nije datoteka radnog prostora koju je spremila ova stranica, pa ništa nije promijenjeno.';
$ec_lang['lpn_workspace_refused_newer']='Ovu datoteku radnog prostora spremila je novija inačica ove stranice (format {version}), pa ništa nije promijenjeno.';
$ec_lang['lpn_workspace_confirm']='Zamijeniti raspored radnog prostora u ovom pregledniku rasporedom iz datoteke?';
$ec_lang['lpn_workspace_refused_storage']='Pohrana preglednika je puna ili nedostupna, pa radni prostor nije primijenjen.';
$ec_lang['lpn_geojson_refused_local']='GeoJSON datoteka sadrži samo geografsku širinu i dužinu, a ovaj projekt je nacrtan na lokalnoj mreži bez mjesta na Zemlji. Najprije ga georeferencirajte pomoću Karta, Karta svijeta, Pridruži, zatim ponovno izvezite.';
$ec_lang['lpn_geojson_refused_range']='Ovi položaji nisu ispravne geografske širine i dužine: {detail}';
$ec_lang['lpn_geojson_refused_crs']='Koordinatni sustav ovog projekta ({detail}) ova stranica ne poznaje, pa se njegovi položaji ne mogu pretvoriti u geografsku širinu i dužinu. Pomoću Pretvori kao… kopirajte projekt u sustav koji ova stranica poznaje, zatim ponovno izvezite.';
$ec_lang['lpn_geojson_refused_empty']='Još nema ničega za izvoz. Najprije nacrtajte ili otvorite mrežu.';
$ec_lang['lpn_geojson_results_in']='Rezultati na zaslonu su uključeni.';
$ec_lang['lpn_geojson_results_out']='Rezultati nisu uključeni jer mreža nije riješena.';
$ec_lang['lpn_inp_bad_file']='Tu datoteku nije moguće pročitati kao EPANET datoteku mreže.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Ovo izgleda kao EPANET .net datoteka, ali je ova stranica nije mogla pročitati. Otvorite je u EPANET-u i upotrijebite naredbu Datoteka, Izvoz, Mreža da je spremite kao .inp datoteku, zatim uvezite tu.';
$ec_lang['lpn_inp_report_heading']='Uvezeno: {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} čvorova, rezervoara i spremnika, {links} cijevi, pumpi i ventila, u jedinicama {units}.';
$ec_lang['lpn_inp_report_clean']='Svi podaci iz datoteke su uvezeni. Ništa nije izostavljeno.';
$ec_lang['lpn_inp_report_label_anchor']='Tekstualne oznake postavljene su onako kako ih postavlja EPANET, od njihovog gornjeg lijevog kuta.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='EPANET datoteke ne sadrže koordinatni sustav, pa ova datoteka isprva neće biti georeferencirana. Da je postavite na kartu svijeta, koristite Karta, Karta svijeta… Da pretvorite njezine koordinate, koristite Datoteka, Pretvori kao…';
$ec_lang['lpn_inp_backdrop_attach']='Pridruži {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Web-stranica ne može sama otvoriti pridruženu datoteku. Odaberite datoteku podloge da bude postavljena kako je navedeno.';
$ec_lang['lpn_inp_backdrop_attached']='Pridruženo {file}, postavljeno tamo gdje datoteka kaže da pripada.';
$ec_lang['lpn_inp_backdrop_attached_other']='Pridruženo {picked}, postavljeno tamo gdje datoteka kaže da pripada. Datoteka navodi {file}, što je drugi naziv.';
$ec_lang['lpn_inp_report_lead']='Ova stranica ne koristi svaku EPANET značajku, ali nijedan podatak u datoteci se ne odbacuje. Popis ispod prikazuje podatke u datoteci koji se zadržavaju, ali ne koriste, i sve promjene učinjene pri uvozu:';
$ec_lang['lpn_inp_drop_headloss']='Ova datoteka ne koristi Hazen-Williamsovu formulu. Ova stranica računa prema Hazen-Williamsu, pa su brojevi hrapavosti cijevi zadržani točno onako kako su zapisani, ali rezultati ovdje neće odgovarati rezultatima u EPANET-u.';
$ec_lang['lpn_inp_drop_tank_curve']='Ovi spremnici nemaju ravne stijenke: datoteka zadaje njihov oblik krivuljom volumena. Krivulja se čuva u okviru Knjižnice, spremnik se i dalje na nju poziva, a simulacija produljenog razdoblja koristi je za izračun razine dok se spremnik puni i prazni. Analiza jednog razdoblja nije zahvaćena jer je vodno lice na razini navedenoj u datoteci. Promjer iz datoteke čuva se uz krivulju i koristi se za crtanje i rješavanje spremnika bez krivulje.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Ovi prigušni ventili uvezeni su kao prigušni ventili, s gubitkom navedenim u datoteci.';
$ec_lang['lpn_inp_drop_valve_active']='Ovi ventili reguliraju tlak ili protok, a njihovo stanje mijenja se s hidrauličkim uvjetima. Uvezeni su bez gubitka podataka, a ova stranica ih rješava.';
$ec_lang['lpn_inp_drop_valve']='Ovi ventili opisani su krivuljom ili stalnim padom tlaka, što ova stranica nije mogla zadržati kad su uvezeni. Uvezeni su kao otvorene cijevi, pa mreža ostaje povezana, ali tlak i protok na tim mjestima nisu regulirani.';
$ec_lang['lpn_inp_drop_cv']='U EPANET-u ove cijevi propuštaju protok samo u jednom smjeru (nepovratni ventili). Uvezene su kao obične cijevi, pa protok sada može prolaziti u oba smjera.';
$ec_lang['lpn_inp_drop_demands']='Ovi čvorovi imali su više od jedne potražnje. Potražnje su zbrojene u jednu potražnju koju ova stranica drži.';
$ec_lang['lpn_inp_drop_patterns']='Ova stranica nije pročitala obrasce potražnje jer se modul simulacije produljenog razdoblja nije učitao. Svaka potražnja je vrijednost navedena u datoteci.';
$ec_lang['lpn_inp_drop_demand_pattern']='Ovi čvorovi imaju potražnje koje se mijenjaju tijekom pokretanja. Njihovi obrasci uvezeni su u cijelosti, a prikazana potražnja je vrijednost u trenutku koji pokazuje sat.';
$ec_lang['lpn_inp_drop_emitters']='Ovi čvorovi imaju koeficijent prskalice ili curenja. Zadržan je i uključen u rješavanje, ali na ovoj stranici ga još nije moguće vidjeti ni promijeniti.';
$ec_lang['lpn_inp_drop_curve_long']='Ova krivulja pumpe imala je više od tri točke. Zadržane su njezina najniža, srednja i najviša točka, jer ova stranica prilagođava krivulju najviše trima točkama.';
$ec_lang['lpn_inp_drop_curve_missing']='Ova pumpa upućuje na krivulju koje nema u datoteci. Pumpa je uvezena bez krivulje, pa ne dodaje tlačnu visinu.';
$ec_lang['lpn_inp_drop_head_pattern']='Ovi rezervoari imaju tlačnu visinu koja se mijenja tijekom pokretanja. Njihovi obrasci uvezeni su u cijelosti, a prikazana razina vode je vrijednost u trenutku koji pokazuje sat.';
$ec_lang['lpn_inp_drop_pump_speed']='Ove pumpe rade pri brzini različitoj od one pri kojoj je izmjerena njihova krivulja ili mijenjaju brzinu tijekom pokretanja. Brzina i njezin obrazac uvezeni su u cijelosti, a prikazana tlačna visina je vrijednost u trenutku koji pokazuje sat.';
$ec_lang['lpn_inp_drop_setting']='Ove cijevi, pumpe i ventili imaju postavku koju ova stranica ne može pohraniti. Uvezeni su kao otvoreni.';
$ec_lang['lpn_inp_drop_rules']='Ova datoteka ima kontrole temeljene na pravilima. Ova stranica ih čita i primjenjuje. Kada se model pokrene, pravila se primjenjuju, a svaka razina, tlak i protok u njima pretvoreni su u jedinice koje ovaj projekt prikazuje. Otvorite Pravila pod Knjižnice da pogledate ili uredite pravilo. Pravila se zadržavaju točno onako kako ih datoteka navodi i zapisuju natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inp_drop_eps']='Ova datoteka opisuje simulaciju produljenog razdoblja. Modul simulacije produljenog razdoblja ove stranice nije se učitao, pa su uvezeni samo početni uvjeti.';
$ec_lang['lpn_inp_drop_quality']='Ova datoteka opisuje kvalitetu vode: početne koncentracije i brzine reakcija u cijevima i spremnicima. Ova stranica čita i koristi te vrijednosti. Odaberite kemikaliju pod Postavke, Proračun, Kvaliteta vode, zatim pokrenite model da izračunate koncentracije u cijeloj mreži tijekom pokretanja. Retci se zadržavaju i zapisuju natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inp_drop_sources_mixing']='Ova datoteka navodi gdje se kemikalija ubrizgava u mrežu i kako se voda miješa u svakom spremniku. Svaki izvor prikazan je na čvoru na kojem se primjenjuje, a svaki spremnik prikazuje svoj model miješanja. Oba se koriste kada se mreža pokrene kroz ukupno vrijeme rada.';
$ec_lang['lpn_inp_drop_energy']='Ova EPANET datoteka sadrži podatke za modeliranje troška pumpanja. Ova stranica ih čita i koristi. Izračunajte model EPANET rješavačem, zatim otvorite Voda, Izvještaji, Energija pumpi da vidite koliko je dugo svaka pumpa radila, koju je snagu trošila, koliko je energije potrošila i koliko je to koštalo. Retci se zadržavaju i zapisuju natrag ako spremite EPANET datoteku.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Ova datoteka dodjeljuje etikete nekim čvorovima, cijevima ili drugim elementima. Svaka etiketa je uvezena i prikazuje se u svojstvima svog elementa, gdje se može pregledati ili urediti.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Ova datoteka sadrži EPANET postavke formata izvještaja. Izvještaj pokretanja dostupan je pod Izvještaji, Pokretanje, ali koristi standardni EPANET format, a ne format koji te postavke određuju. Retci se zadržavaju i zapisuju natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inp_drop_sections']='Ova datoteka sadrži odjeljak koji ova stranica uopće ne čita. Ovdje se ništa od toga ne koristi. Zadržava se u cijelosti i zapisuje natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inp_drop_comments']='Ovi retci komentara u obrascima ove datoteke nisu uvezeni jer ova stranica nema mjesta za njihovo čuvanje (na primjer, između redaka jednog obrasca). Svaki obrazac uvezen je u cijelosti.';
$ec_lang['lpn_inp_drop_file_options']='Ova datoteka upućuje na pomoćnu datoteku: Map, koja sadrži koordinate, ili Hydraulics, koja sadrži već izračunatu hidrauliku. Ova stranica ne može otvoriti nijednu od njih, pa se retci zadržavaju kakvi jesu i zapisuju natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inp_drop_other_options']='Ova datoteka navodi opcije koje ova stranica ne čita. Ovdje se ništa od toga ne koristi. Zadržavaju se i zapisuju natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inp_drop_net_options']='Ova EPANET .net datoteka navodi postavke za koje ova stranica nema kontrolu, pa su njihove vrijednosti ovdje samo popisane, a ne prenesene. Sve ostalo je preneseno. Ako vam trebaju, otvorite datoteku u EPANET-u i upotrijebite Datoteka, Izvoz, Mreža (File, Export, Network) da je spremite kao .inp datoteku, zatim uvezite tu.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Ovo je bila EPANET .net datoteka, izvorni EPANET projektni format. Format nema objavljenu specifikaciju; ova stranica čita ga pomoću formata izvedenog iz primjera datoteka, pa ga koristite samo kada .inp datoteka nije dostupna. Datoteka .inp dokumentirani je format koji čitaju drugi programi: u EPANET-u upotrijebite File, Export, Network da je zapišete i, kad god je moguće, uvezite tu datoteku umjesto ove.';
$ec_lang['lpn_inp_drop_backdrop']='Ova datoteka navodi pozadinsku sliku, ali ne sadrži samu sliku. Dodajte je sami putem Datoteka, Pozadinska slika, Dodaj sliku.';
$ec_lang['lpn_inp_drop_dangling']='Ove cijevi navode čvor koji nije u datoteci, pa su izostavljene.';
$ec_lang['lpn_inp_drop_units']='Jedinica protoka navedena u ovoj datoteci nije jedinica koju ova stranica poznaje, pa je svaki broj pročitan kao galoni u minuti. Provjerite svaku vrijednost prije upotrebe rezultata.';
$ec_lang['lpn_inp_drop_anchor_missing']='Ovaj tekst bio je pričvršćen na čvor, rezervoar ili spremnik kojeg nema u datoteci. Uvezen je kao slobodan tekst na položaju navedenom u datoteci i nije pričvršćen ni na jedan element.';
$ec_lang['lpn_import_notes_heading']='Ovaj projekt učitan je iz EPANET datoteke. Dio onoga što ta datoteka sadrži zadržava se, ali se ne koristi na ovoj stranici.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='Otvoreno {name} iz datoteke i dodano u ovaj preglednik kao novi projekt.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Projektna datoteka';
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
$ec_lang['lpn_file_upload_explain']='Ovaj preglednik se ne može povezati s datotekom, pa je otvaranje datoteke ovdje prijenos: projekt se kopira u ovaj preglednik, a jedini način da se promjene spreme natrag u datoteku jest da se prepiše pomoću Datoteka, Spremi kao.';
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
$ec_lang['lpn_file_saveas_tip_download']='Spremite pomoću postavki preuzimanja preglednika. Ovaj preglednik se ne može povezati s datotekom, pa je Spremi onemogućeno i dostupno je samo Spremi kao. Ako je uključena postavka preglednika „Pitaj gdje spremiti svaku datoteku”, može se odabrati izvorna datoteka i prepisati.';
$ec_lang['lpn_status_uploaded']='Projektna datoteka je prenesena. Veza s njom se ne može održavati, pa je jedini način da spremite natrag u nju putem Datoteka, Spremi kao.';
$ec_lang['lpn_status_downloaded']='Preuzeto {file}. Ovaj preglednik se ne može povezati s datotekom, pa ovaj projekt ostaje označen kao nespremljen u datoteku.';
$ec_lang['lpn_status_file_opened']='Otvoreno {file}.';
$ec_lang['lpn_status_already_open']='Ta datoteka je ovdje već otvorena kao {name}, pa je prebačeno na nju umjesto otvaranja druge kopije.';
$ec_lang['lpn_status_already_open_dirty']='Ta datoteka je ovdje već otvorena kao {name}, s promjenama koje niste spremili u nju. Prebačeno je na nju umjesto otvaranja druge kopije. Upotrijebite Datoteka, Vrati ako umjesto toga želite verziju s diska.';
$ec_lang['lpn_status_saved']='Spremljeno {file}.';
$ec_lang['lpn_status_reverted']='Ponovno učitano {file} s diska.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Spremiti promjene u {name} prije zatvaranja?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} je pohranjen samo u ovom pregledniku. Ako ga zatvorite bez spremanja u datoteku, trajno je izgubljen.';
$ec_lang['lpn_close_discard']='Zatvori bez spremanja';
$ec_lang['lpn_cancel']='Odustani';
$ec_lang['lpn_revert_confirm']='Odbaciti napravljene promjene i ponovno učitati {file} s diska?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Ovaj projekt potječe iz {file}, ali veza s tom datotekom je izgubljena. Ponovno odaberite datoteku za povezivanje.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Nije moguće zapisati u datoteku. Možda je premještena ili preimenovana, ili je dopuštenje povučeno. Vaš rad je i dalje spremljen u ovom pregledniku.';
$ec_lang['lpn_file_changed_elsewhere']='Drugi korisnik spremio je u ovu datoteku otkako ste je otvorili, pa bi spremanje sada prepisalo taj rad. Upotrijebite Datoteka, Spremi kao da spremite svoje promjene u zasebnu datoteku, ili Datoteka, Vrati da odbacite svoje promjene i učitate spremljenu inačicu.';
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
$ec_lang['lpn_lock_somebody']='Netko drugi';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} ima ovu datoteku otvorenu.';
$ec_lang['lpn_lock_open_readonly']='Otvori samo za čitanje';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Prekini zaključavanje';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Čini se da je ova datoteka u upotrebi.';
$ec_lang['lpn_lock_open_care']='Da izbjegnete gubitak podataka, pažljivo odaberite između opcija ispod.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='U upotrebi je {x}.';
$ec_lang['lpn_lock_age_edited']='Posljednji put uređena prije {x}.';
$ec_lang['lpn_lock_age_saved']='Posljednji put spremljena prije {x}.';
$ec_lang['lpn_lock_age_never_saved']='Ništa još nije spremljeno u ovu datoteku.';
$ec_lang['lpn_lock_age_unknown']='Ne postoji zapis o tome koliko je dugo u upotrebi, ili kada je posljednji put spremljena ili uređena.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='„Pitaj” obavještava onoga tko ima ovu datoteku otvorenu da biste je željeli, i ništa drugo ne mijenja. „Otvori samo za čitanje” omogućuje vam da je pregledate i mijenjate što god želite, bez mogućnosti spremanja ovdje. „Prekini zaključavanje” omogućuje vam da spremite preko datoteke; njihov nespremljeni rad se ne gubi, ali više neće moći spremati ovdje, pa će netko možda morati ručno spojiti ta dva.';
$ec_lang['lpn_lock_ask']='Pitaj';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Koga da navedemo kao onoga tko traži? Unesite primjerice svoje inicijale. Čuvaju se uz zaključavanje ove datoteke na našem poslužitelju, za onoga tko je ima otvorenu, i brišu se u roku od 30 dana.';
$ec_lang['lpn_lock_ask_sent']='Zamolili smo onoga tko ima ovu datoteku otvorenu da je zatvori. Vidjet će to u roku od minute, ako je njegova stranica još otvorena. Ništa se drugo nije promijenilo, a datoteka je i dalje njegova dok je ne zatvori.';
$ec_lang['lpn_lock_ask_failed']='Vaša poruka nije mogla biti dostavljena. Ili nitko trenutačno nema ovu datoteku otvorenu, ili poslužitelj nije bio dostupan.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Ta datoteka nije otvorena, a ništa se ovdje nije promijenilo. Netko drugi je i dalje ima otvorenu.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Označiti datoteku kao novu kopiju?';
$ec_lang['lpn_copy_body']='Ova datoteka kaže da je nastala {date}, a ovaj je preglednik ne prepoznaje. Je li to izvornik (zadržati isto zaključavanje) ili kopija (napraviti novo zaključavanje)?';
$ec_lang['lpn_copy_body_nodate']='Ovaj preglednik ne prepoznaje ovu datoteku. Je li to izvornik (zadržati isto zaključavanje) ili kopija (napraviti novo zaključavanje)?';
$ec_lang['lpn_copy_original']='Izvornik; zadrži isto zaključavanje';
$ec_lang['lpn_copy_copy']='Kopija; napravi novo zaključavanje';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='Otvoreno {name} kao izvornik, premješten na novo mjesto. Spremanje sada piše u ovu datoteku.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='Otvoreno {file} kao kopija i spremljeno, s novim zaključavanjem.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='Otvoreno {file} kao kopija, s novim zaključavanjem koje će se spremiti sljedećim spremanjem datoteke.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} bi želio urediti ovu datoteku. Kada budete spremni, spremite svoj rad i koristite Datoteka, Zatvori projekt da je predate.';
$ec_lang['lpn_ago_seconds']='{n} sekundi';
$ec_lang['lpn_ago_minutes']='{n} minuta';
$ec_lang['lpn_ago_hours']='{n} sati';
$ec_lang['lpn_ago_days']='{n} dana';
$ec_lang['lpn_ago_unknown']='nepoznato vrijeme';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Poruke';
$ec_lang['lpn_msglog_heading']='Nedavne poruke';
$ec_lang['lpn_msglog_empty']='Još nema poruka.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='prije {x}';
$ec_lang['lpn_msglog_note']='Najnovije prve. Ova stranica čuva posljednjih {n} poruka dok je otvorena, a ništa se ne pohranjuje na vaše računalo.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Samo za čitanje: {name} ima ovu datoteku otvorenu. Sve se ovdje može promijeniti, ali ne i spremiti. Upotrijebite Datoteka, Spremi kao za spremanje u drugu datoteku.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Upozorenje: poslužitelj nije bio dostupan za provjeru ili stvaranje zaključavanja ovog projekta, pa drugi korisnik može istodobno uređivati istu datoteku. Poruka se prikazuje ako se zaključavanje nastavi.';
$ec_lang['lpn_lock_storage_error']='Upozorenje: ova stranica ne može spremiti zapise o zaključavanju, pa drugi korisnik može istodobno uređivati istu datoteku. To je pogreška konfiguracije poslužitelja koja se ne može ispraviti s ove stranice: web-poslužitelj ne može pisati u mapu za zaključavanje.';
$ec_lang['lpn_lock_full_error']='Upozorenje: ovoj stranici je ponestalo prostora za zapise o zaključavanju, pa drugi korisnik može istodobno uređivati istu datoteku. To je pogreška konfiguracije poslužitelja koja se ne može ispraviti s ove stranice.';
$ec_lang['lpn_lock_not_asked']='Zaključavanje nije aktivno za ovaj projekt, pa drugi korisnik može istodobno uređivati istu datoteku. Ovaj projekt još nema identifikator; spremanjem u datoteku dodjeljuje se jedan.';
$ec_lang['lpn_lock_restored']='Zaključavanje je vraćeno i ova se datoteka sada može spremati.';
$ec_lang['lpn_lock_dismiss']='Sakrij ovu poruku';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Projekt će biti spremljen u datoteku na ovom računalu. Sprema se samo kada ga spremite, i ni u jednom drugom trenutku.';
$ec_lang['lpn_file_training_2']='Kako dvoje ljudi nikada ne bi istodobno uređivalo jednu datoteku, ova stranica prati tko je ima otvorenu. Ako je netko već ima otvorenu, i dalje se može otvoriti za pregled ili kopirati.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='Prvi put kada spremite, preglednik pita smije li ova stranica uređivati datoteku. Zahtjev dolazi od preglednika, a ne od ove stranice, a dopuštenje je potrebno da bi Spremi zapisalo u datoteku. Obično se traži samo jednom po datoteci.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Ponovno odaberite datoteku';
$ec_lang['lpn_file_reconnect']='Ponovno se poveži s ovom datotekom';
$ec_lang['lpn_file_reconnect_alert']='Ovaj projekt potječe iz {file}. Vašem pregledniku ponovno je potrebno vaše dopuštenje prije nego što može zapisivati u nju. Ponovno se povežite ispod.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='To je ista datoteka koju netko drugi ima otvorenu, pa se ne može prepisati. Odaberite drugu datoteku ili drugo ime.';
$ec_lang['lpn_saveas_overwrites_project']='Ta datoteka već sadrži drugi projekt, {name}. Spremanje ovdje ga potpuno zamjenjuje. Nastaviti?';
$ec_lang['lpn_saveas_overwrites_newer']='Ta datoteka se promijenila otkako ste je posljednji put vidjeli, pa je gotovo sigurno netko drugi spremio u nju. Spremanje ovdje zamjenjuje njihovu verziju vašom. Nastaviti?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Naziv za ovaj projekt';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='Zatvoreno {closed}. Sada prikazano {opened}.';
$ec_lang['lpn_status_closed_empty']='Zatvoreno {closed}. Pokrenut novi prazan projekt.';
$ec_lang['lpn_storage_full']='Nije spremljeno. Pohrana preglednika je puna ili nedostupna, pa će vaše nedavne promjene biti izgubljene kada zatvorite ovu karticu.';
$ec_lang['lpn_storage_unreadable']='Nije spremljeno. Ovaj se projekt nije mogao pročitati iz pohrane preglednika. Njegova pohranjena kopija ostaje točno onakva kakva jest i neće biti prepisana, pa se ništa na ovoj kartici ne sprema. Otvorite datoteku ili napravite novi projekt da biste nastavili raditi.';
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
$ec_lang['lpn_about_credits']='Zasluge';
$ec_lang['lpn_about_source']='Izvorni kôd';
$ec_lang['lpn_help_welcome']='Stranica dobrodošlice';
$ec_lang['lpn_about_license']='Licencirano prema GNU General Public License v3.0 ili novijoj.';
$ec_lang['lpn_about_dedication']='Voljen si i cijenjen zauvijek, nemaš se čega bojati i ne uništavaš sve.';
$ec_lang['lpn_notes_1_term']='Kako se rješava';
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
$ec_lang['lpn_notes_1_def']='Mrežu prema zadanim postavkama rješava EPANET rješavač. Kad je postavljeno ukupno vrijeme rada, svaki korak izvještavanja izračunava se redom: spremnici se pune i prazne, potražnje slijede svoje obrasce, a alatna traka reproducira pokretanje. Uz označeno <strong>Koristi ugrađeni rješavač kad je moguće</strong>, rješenje u jednom trenutku može umjesto toga riješiti ugrađeni rješavač, ali simulaciju produljenog razdoblja uvijek rješava EPANET rješavač.';
$ec_lang['lpn_notes_2_term']='Što ne radi';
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
$ec_lang['lpn_notes_2_def']='Udarni val i vodeni udar nisu modelirani: svi rezultati vrijede za stacionarni ili sporo promjenjiv protok, a ne za prijelazni tlačni val uzrokovan naglim zatvaranjem ventila. <strong>Starost vode</strong>, praćenje izvora, jedna reaktivna kemikalija i višekomponentna kvaliteta vode iz priložene datoteke EPANET-MSX jesu modelirani.';
$ec_lang['lpn_notes_3_term']='Spremanje projekata';
$ec_lang['lpn_notes_3_def']='Svaki projekt je kartica, a svaka kartica se sprema u ovaj preglednik dok radite. Brisanje podataka preglednika briše ih sve, pa svoj rad čuvajte u datoteci: <strong>Datoteka</strong>, <strong>Spremi kao</strong>. Zvjezdica na kartici znači da sadrži promjene koje nisu u datoteci, a zatvaranje te kartice prvo pita. Ništa se nikada ne zapisuje u datoteku osim ako se odabere <strong>Spremi</strong> ili <strong>Spremi kao</strong>. U nekim preglednicima projekt se povezuje s datotekom u koju je spremljen, i <strong>Datoteka</strong>, <strong>Spremi</strong> od tada zapisuje natrag u tu istu datoteku; u drugima veza nije moguća, pa je <strong>Spremi</strong> onemogućeno i dostupno je samo <strong>Spremi kao</strong>. Ova stranica vodi evidenciju tko ima otvorenu projektnu datoteku, tako da dvoje ljudi ne prepisuju jedno preko drugoga. Otvaranje datoteke koju kolega već ima otvorenu nudi <strong>Pitaj</strong>, <strong>Otvori samo za čitanje</strong> i <strong>Prekini zaključavanje</strong>. Ako se poslužitelj ne može dosegnuti, upozorenje navodi da drugi korisnik može istodobno uređivati istu datoteku.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Krivulja pumpe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Krivulja pumpe unosi se u <strong>Voda</strong>, <strong>Knjižnice</strong>, kao krivulja <strong>tlačne visine pumpe</strong>, a pumpa tu krivulju navodi u <strong>Svojstvima</strong>. Oba rješavača čitaju je kako je čita EPANET. Jedna točka koristi EPANET-ovo pravilo: tlačna visina pri nultom protoku iznosi 1,33334 × unesena tlačna visina, a najveći protok je 2 × uneseni protok. Krivulja s jednom točkom i krivulja s tri točke koja počinje pri nultom protoku prilagođavaju se kao H = H₀ − aQ^b, gdje je H tlačna visina koju pumpa dodaje, a Q protok kroz nju, a redak <strong>Jednadžba</strong> prikazuje tu prilagodbu. Svaka druga krivulja (dvije točke, tri točke koje ne počinju pri nultom protoku ili četiri i više točaka) koristi se kao ravne crte među točkama, a prva i posljednja crta produljuju se izvan krajeva krivulje. Pumpa bez navedene krivulje ni snage ne dodaje tlačnu visinu. Krivulja se ne prekida ondje gdje tlačna visina dosegne nulu, pa protok veći od onoga što krivulja može isporučiti daje negativnu tlačnu visinu. Rješenje je veća pumpa ili manja potražnja, a ne drukčija krivulja.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Pomoć za stupce tablice';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Klik na zaglavlje</td><td>Odaberi stupac</td></tr><tr><td>Ctrl+klik ili Shift+klik na drugo zaglavlje</td><td>Dodaj ili proširi odabir stupaca</td></tr><tr><td>Povucite ili koristite <strong>Upravljaj stupcima…</strong> u izborniku desnog klika ili ⋮</td><td>Pomakni (promijeni redoslijed) odabranih stupaca</td></tr><tr><td>Pređite mišem preko gornjeg kuta zaglavlja, ili odaberite ili se Tabom prebacite u zaglavlje</td><td>Izbornik ⋮ i strelica za razvrstavanje.</td></tr><tr><td>Desni klik na zaglavlje ili izbornik ⋮ u gornjem desnom kutu zaglavlja</td><td>Sakrij, <strong>Prikaži sve</strong>, ili Upravljaj vidljivošću i redoslijedom</td></tr><tr><td>Ikona strelice u gornjem desnom kutu zaglavlja</td><td>Razvrstaj prema stupcu</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Tipkovnički prečaci tablice';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Tipke sa strelicama</td><td>Kretanje.</td></tr><tr><td>Tab, Enter</td><td>Završi unos i prijeđi jednu ćeliju udesno (Tab) ili prema dolje (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Prijeđi jednu ćeliju unatrag (Shift+Tab) ili prema gore (Shift+Enter).</td></tr><tr><td>Shift+tipke sa strelicama</td><td>Proširi odabir.</td></tr><tr><td>Ctrl+C</td><td>Kopiraj odabir.</td></tr><tr><td>Ctrl+D</td><td>Popuni odabir prema dolje od njegovog gornjeg retka.</td></tr><tr><td>Ctrl+Enter</td><td>Popuni odabir vrijednošću aktivne ćelije.</td></tr><tr><td>Ctrl+A</td><td>Odaberi cijelu tablicu.</td></tr><tr><td>Ctrl+Shift+V</td><td>Zalijepi kao običan tekst, prema položaju, od ćelije. Jedino lijepljenje koje može promijeniti ID.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Prijeđi na sljedeću ili prethodnu karticu, bilo tablicu ili graf.</td></tr><tr><td><strong>Delete</strong></td><td>Isprazni aktivnu ćeliju. Da biste ispraznili odabrani raspon, kliknite desnom tipkom i odaberite <strong>Izbriši</strong>.</td></tr><tr><td>F2</td><td>Otvori ćeliju za uređivanje.</td></tr><tr><td>Esc</td><td><strong>Odustani</strong> od uređivanja.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Granice raspona boja ostaju iste';
$ec_lang['lpn_notes_color_def']='<strong>Granice raspona boja</strong> postavljaju se kad se odabere metoda klasifikacije podataka. Ne postavljaju se ponovno u svakom vremenskom koraku, jer bi boje u svakom koraku značile nešto novo, što ne pomaže pri vizualizaciji sustava. Scenarij prikazuje granice Baze. EPANET radi na isti način. Da biste dobili nove granice, ponovno odaberite metodu ili unesite granice.';
$ec_lang['lpn_notes_engine_term']='Koju verziju EPANET-a ova stranica pokreće';
$ec_lang['lpn_notes_engine_def']='EPANET rješavač na ovoj stranici je OWA-EPANET 2.3.5, objavljen 20. veljače 2025. EPANET razvija Open Water Analytics, zajednica koja surađuje s Agencijom za zaštitu okoliša Sjedinjenih Američkih Država (EPA), koja je verziju 2.2.0 objavila u prosincu 2019. Izvještaj o pokretanju naziva ga 2.3.05 jer program zadnji broj zapisuje s dvije znamenke. Do ove stranice dolazi preko epanet-js 0.9.0 autora Lukea Butlera, pod MIT licencijom, i radi u pregledniku: mreža se nikada ne šalje poslužitelju na rješavanje.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Primjer na Net1: pumpa izvan svoje krivulje';
$ec_lang['lpn_guide_nt_example_def']='Otvorite primjer Net1 i odaberite <strong>Voda</strong>, <strong>Knjižnice</strong>. Krivulja 1, Pump Curve for Pump 9, ima jednu točku, 1500 gpm pri 250 ft. Tlačna visina pri nultom protoku je 333,3 ft, a najveći protok 3000 gpm. Pri 3500 gpm, što je izvan kraja krivulje, krivulja daje tlačnu visinu od −120,4 ft. EPANET rješavač prijavljuje istu tlačnu visinu, gubitak od 120,4 ft na pumpi, i upozorava da pumpe ne mogu isporučiti dovoljan protok ili tlačnu visinu.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Otvorite primjer Net1, pritisnite Ctrl+K i upišite critical. Izbornici prikazuju redak <strong>Analiza kritičnosti…</strong> pod <strong>Voda</strong>, <strong>Analiza</strong>. Okviri prikazuju stavke koje ga spominju, među njima <strong>Pronađi i zamijeni</strong>, <strong>Analiza protupožarnog protoka</strong> i <strong>Analiza kritičnosti</strong> te ovu stavku. Odabir retka pokazuje gdje je <strong>Analiza kritičnosti…</strong> u izborniku <strong>Analiza</strong>, a ne pokreće je.</p>';
$ec_lang['lpn_id_invalid']='Unesite ID bez razmaka i bez navodnika.';
$ec_lang['lpn_id_taken']='Taj ID je već u upotrebi.';
$ec_lang['lpn_diag_no_fixed_head']='Dodajte rezervoar ili spremnik. Mreža treba barem jednu poznatu razinu vode prije nego što se može riješiti.';
$ec_lang['lpn_diag_dangling_link']='Cijev ili pumpa spaja se na čvor koji više ne postoji:';
$ec_lang['lpn_diag_unreachable']='Ovi čvorovi nemaju put do rezervoara ili spremnika:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Izostavljeno iz ovog pokretanja jer od njih ne vodi put do rezervoara ili spremnika: {ids}';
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
$ec_lang['lpn_engine_fetching']='Preuzimanje EPANET rješavača. Preuzima se jednom i zatim pohranjuje na ovom uređaju, pa poslije radi i bez internetske veze.';
$ec_lang['lpn_engine_ready']='EPANET rješavač sada je pohranjen na ovom uređaju i radi bez internetske veze.';
$ec_lang['lpn_engine_unavailable']='EPANET rješavač, potreban za rješavanje ove mreže, nije bilo moguće preuzeti. Nakon jednog povezivanja s internetom rješavač se pohranjuje na ovom uređaju.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Ova se mreža ne može riješiti bez EPANET rješavača. {reason}';
$ec_lang['lpn_engine_needed_loading']='Učitavanje EPANET rješavača dok gradite. Rezultati će biti dostupni kada bude potpuno učitan.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Napredak učitavanja rješavača';
$ec_lang['lpn_engine_wait']='Učitavanje rješavača. Rezultati su trenutačno odgođeni. Nastavite s radom.';
$ec_lang['lpn_engine_wait_pct']='Rješavač učitan {percent}%.';
$ec_lang['lpn_engine_wait_bytes']='Rješavač učitan {kb} KB dosad. Ukupna veličina nije dostupna, pa je postotak dovršenosti nepoznat.';
$ec_lang['lpn_engine_needed_failed']='EPANET rješavač još nije učitan, ne može se učitati, a ova mreža može se riješiti samo njime. Bit će učitan kada budete povezani s internetom.';
$ec_lang['lpn_engine_needed_failed_why']='Ova se mreža može riješiti samo EPANET rješavačem. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Ovi ventili spojeni su izravno na rezervoar ili spremnik, koji na tom čvoru određuje hidrauličku liniju, pa ventil nema što regulirati. Umetnite kratku cijev između ventila i rezervoara ili spremnika:';
$ec_lang['lpn_diag_not_converged']='Rješenje nije pronađeno. Provjerite ima li fizički nemogućih vrijednosti, poput promjera nula.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Rješavanje nije konvergiralo. Ovi brojevi su posljednja iteracija, a ne rezultat. Nemojte ih koristiti.';
$ec_lang['lpn_diag_not_converged_trials']='Zaustavljeno je nakon {iterations} iteracija.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Zaustavljeno je nakon {iterations} iteracija uz relativnu pogrešku od {error}, što nije doseglo postavku Točnost od {accuracy}.';
$ec_lang['lpn_field_roughness']='Hrapavost';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams C. Veći broj znači glađu cijev: oko 150 za novu plastiku, 130 za novi čelik ili željezo, i 100 za staru cijev.';
$ec_lang['lpn_field_length']='Duljina';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Duljina cijevi. Kada je označeno Automatski, duljina se mjeri duž nagiba: nacrtana duljina u kombinaciji s razlikom kota između dvaju krajnjih čvorova.';
$ec_lang['lpn_field_from']='Od';
$ec_lang['lpn_field_to']='Do';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Nijedan čvor nema ID {id}.';
$ec_lang['lpn_link_end_same']='Početak i kraj moraju biti različiti čvorovi.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Podijeliti cijev {id} na ovom čvoru?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, točka loma {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} postavljen na lokaciju {target}. Ta dva čvora nisu povezana.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} pomaknut na lokaciju {target}. Ta dva čvora nisu povezana.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, točka {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Vrsta ventila';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Vrsta ventila. Prigušni ventil (TCV) primjenjuje stalan gubitak. PRV, PSV i FCV održavaju tlak ili protok te se potpuno otvaraju, zatvaraju ili djelomično zatvaraju kako se mijenjaju hidraulički uvjeti. PBV oduzima stalan tlak, a GPV slijedi krivulju gubitka tlačne visine. Vrste upravljaju različitim hidrauličkim svojstvima, pa se postavke mogu izgubiti kada se vrsta promijeni.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Prigušni (TCV)';
$ec_lang['lpn_valve_type_prv']='Za redukciju tlaka (PRV)';
$ec_lang['lpn_valve_type_psv']='Za održavanje tlaka (PSV)';
$ec_lang['lpn_valve_type_fcv']='Za regulaciju protoka (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Za rasterećenje tlaka (PBV)';
$ec_lang['lpn_valve_type_gpv']='Opće namjene (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Pad tlaka';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='Tlak koji ventil oduzima. Rasterećivač tlaka uvijek uklanja točno ovoliko tlaka, bez obzira u kojem smjeru voda teče. To je pad tlaka kroz ventil, a ne tlak koji se održava.';
$ec_lang['lpn_inp_drop_gpv_curve']='Ovaj ventil upućuje na krivulju gubitka tlačne visine koje nema u datoteci. Ventil je uvezen bez krivulje, pa ostaje potpuno otvoren dok se krivulja ne odabere.';
$ec_lang['lpn_gpv_curve_source']='Krivulja gubitka tlačne visine ventila';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='Krivulja u okviru Knjižnice koja daje gubitak tlačne visine kroz ovaj ventil pri svakom protoku. Više ventila može koristiti istu krivulju, a njezino uređivanje ondje mijenja sve njih.';
$ec_lang['lpn_field_valve_setting_pressure']='Postavka tlaka';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Ventil za redukciju tlaka održava tlak na svojoj nizvodnoj strani na ovoj vrijednosti ili niže. Ventil za održavanje tlaka održava tlak na svojoj uzvodnoj strani na ovoj vrijednosti ili više.';
$ec_lang['lpn_field_valve_setting_flow']='Postavka protoka';
$ec_lang['lpn_field_valve_setting_flow_tip']='Najveći protok kroz ventil. Kada je protok manji od ove vrijednosti, ventil je potpuno otvoren i ne dodaje gubitak.';
$ec_lang['lpn_field_valve_setting']='Postavka';
$ec_lang['lpn_field_valve_setting_loss']='Koeficijent gubitka';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Tlačna visina koju oduzima prigušni ventil, kao višekratnik brzinske visine. Upotrijebite 0 za potpuno otvoren ventil. Ova jedna vrijednost je cjelokupni gubitak prigušnog ventila.';
$ec_lang['lpn_field_valve_diameter_tip']='Promjer otvora ventila. Brzina kroz ventil izračunava se iz ovog promjera, a gubitak iz te brzine.';
$ec_lang['lpn_field_valve_km_tip']='Gubitak kroz tijelo ventila kada je ventil potpuno otvoren, uz svaki gubitak od postavke ventila. Izražava se kao višekratnik brzinske visine. Upotrijebite 0 da ga zanemarite.';
$ec_lang['lpn_field_km']='Koeficijent lokalnog (manjeg) gubitka, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Lokalni gubitak, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Krivulja tlačne visine pumpe';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='Krivulja u okviru Knjižnice koja daje tlačnu visinu koju ova pumpa dodaje pri svakom protoku. Više pumpi može koristiti istu krivulju, a njezino uređivanje ondje mijenja sve njih.';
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
$ec_lang['lpn_field_desc']='Opis';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Etiketa';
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
$ec_lang['lpn_field_tag_tip']='Etiketa može imati bilo koje značenje koje vam treba, poput zone tlaka ili radnog naloga. Nikakav izračun ovdje ni u EPANET-u je ne čita. Etiketa je jedna riječ: EPANET prestaje čitati na prvom razmaku, pa se razmak odbija dok ga upisujete. Prenosi se u EPANET datoteku i iz nje.';
$ec_lang['lpn_pump_effic_curve']='Krivulja učinkovitosti pumpe';
$ec_lang['lpn_pump_effic_curve_tip']='Krivulja u okviru Knjižnice koja daje učinkovitost ove pumpe pri svakom protoku. Više pumpi može koristiti istu krivulju, a njezino uređivanje ondje mijenja sve njih. Ova pumpa sadrži samo referencu; same točke čitaju se i uređuju pod Knjižnice, Krivulje.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Nijedna krivulja nije odabrana';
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
$ec_lang['lpn_curve_kind_head']='Tlačna visina pumpe';
$ec_lang['lpn_curve_kind_effic']='Učinkovitost pumpe';
$ec_lang['lpn_curve_kind_volume']='Volumen spremnika';
$ec_lang['lpn_curve_kind_headloss']='Gubitak tlačne visine ventila';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Vrsta nije navedena';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Volumen';
$ec_lang['lpn_pump_effic_col']='Učinkovitost';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Ova pumpa nema odabranu krivulju učinkovitosti, pa radi s učinkovitošću postavljenom za cijelu mrežu, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Ova pumpa navodi krivulju učinkovitosti pod nazivom {name}, koju ništa u ovom projektu ne definira, pa radi s učinkovitosti postavljenom za cijelu mrežu, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Način rada: Odabir. Odaberite element, oznaku ili tekst da ga vidite ili promijenite. Povucite da pomaknete čvor, oznaku ili tekst. Alatom Točke loma dodajte ili uklonite savijanja cijevi.';
$ec_lang['lpn_mode_delete']='Način rada: Brisanje. Kliknite element na karti da ga izbrišete.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Način rada: Točke loma. Točke loma svake cijevi prikazane su kao mala kvadratna hvatišta. Odredite točku na cijevi da dodate točku loma, odaberite hvatište da je uklonite ili povucite hvatište da je pomaknete. U ovom načinu rada ništa se drugo na karti ne može mijenjati.';
$ec_lang['lpn_mode_zoom_window']='Način rada: Zumiraj prozor. Odredite dva nasuprotna kuta okvira na karti, ili povucite jedan, da zumirate na njega.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Ništa nije odabrano. Najprije odaberite element na karti, zatim pritisnite Delete.';
$ec_lang['lpn_mode_add_junction']='Način rada: Dodaj čvor. Odredite položaj na karti da postavite čvor. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_reservoir']='Način rada: Dodaj rezervoar. Odredite položaj na karti da postavite rezervoar. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_tank']='Način rada: Dodaj spremnik. Odredite položaj na karti da postavite spremnik. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_pipe']='Način rada: Dodaj cijev. Odaberite početni čvor, a zatim završni čvor da ih povežete. Odredite točke u otvorenom prostoru između da savijete liniju ili pritisnite Escape da počnete iznova. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_pump']='Način rada: Dodaj pumpu. Odaberite početni čvor, a zatim završni čvor da ih povežete. Odredite točke u otvorenom prostoru između da savijete liniju ili pritisnite Escape da počnete iznova. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_valve']='Način rada: Dodaj ventil. Odaberite početni čvor, a zatim završni čvor da ih povežete. Odredite točke u otvorenom prostoru između da savijete liniju ili pritisnite Escape da počnete iznova. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Način rada: Dodaj tekst. Odredite položaj na karti da postavite tekst. Odredite položaj blizu čvora da tekst pridružite tom čvoru. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_chain']='Način rada: Lanac čvor-cijev. Odredite točku na karti da dodate čvor, zatim odredite svaku sljedeću točku da dodate cijev i čvor. Odredite postojeći čvor da nastavite od njega. Pritisnite Escape da završite lanac. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_mode_add_shape']='Način rada: Dodaj lik. Odredite svaku točku. Ponovno odredite posljednju točku ili pritisnite Enter da završite; odredite prvu točku da zatvorite poligon.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Koristite ovaj način rada za odabir, pomicanje i povlačenje elemenata i stavki Tekst na karti ili za pomicanje prikaza karte. To je zadani način rada. Jednim pritiskom na Esc otkazuje se radnja u tijeku; ponovnim pritiskom na Esc poništava se odabir.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Promjena metode trenja ne mijenja brojeve hrapavosti već unesene na cijevima, a hrapavost za jednu metodu nema smisla za drugu. Nakon ovoga provjerite svaku cijev. Ipak promijeniti?';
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
$ec_lang['lpn_field_closed']='Zatvoreno';
$ec_lang['lpn_field_closed_tip']='Zatvorite ovu cijev tako da kroz nju ne može proći voda. Cijev ostaje na karti i zadržava sve svoje vrijednosti, a može se ponovno otvoriti u bilo kojem trenutku.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Zemljopisna dužina';
$ec_lang['lpn_field_lat']='Zemljopisna širina';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Sjeverna koordinata';
$ec_lang['lpn_field_easting']='Istočna koordinata';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='S';
$ec_lang['lpn_field_easting_abbr']='I';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='Zš';
$ec_lang['lpn_field_lon_abbr']='Zd';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='Unesite koordinatni položaj da točno postavite ovaj čvor. U scenariju ovaj položaj vrijedi samo u tom scenariju, kao i povlačenje; u Bazi postavlja čvor u svaki scenarij.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='To je izvan karte. Pseudo Mercator zemljopisna širina kreće se od -85,05 do 85,05, a zemljopisna dužina od -180 do 180.';
$ec_lang['lpn_field_text_size']='Množitelj veličine';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Prikaži na svim razinama uvećanja';
$ec_lang['lpn_field_text_all_zoom_tip']='Zadržite ovaj tekst na crtežu koliko god se udaljili zumiranjem. Isključite da se tekst sakrije s ostalim oznakama kada je prikaz širi od praga označavanja postavljenog pod Karta.';
$ec_lang['lpn_tool_labels']='Oznake';
$ec_lang['lpn_labels_heading_node']='Oznake čvorova';
$ec_lang['lpn_labels_heading_link']='Oznake vodova';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Primijeni na sve';
$ec_lang['lpn_settings_apply_to_all_tip']='Svakom već nacrtanom elementu ove vrste prefiks ID-a zamjenjuje se ovim tekstom. Svaki zadržava broj na kraju svog ID-a. ID koji ne završava brojem ne mijenja se.';
$ec_lang['lpn_confirm_apply_prefix']='Preimenovati elemente ({n}) tako da njihovi ID-ovi počinju s {prefix}? Svaki zadržava broj na kraju svog ID-a.';
$ec_lang['lpn_prefix_applied']='Preimenovani elementi: {n}. Nepromijenjeni elementi: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Tekst dodan iza gradijenta gubitka tlačne visine na oznakama karte. Ovdje ne unosite znak postotka. Dodaje se automatski kada su jedinice postotak.';
$ec_lang['lpn_labels_separator']='Tekst između vrijednosti';
$ec_lang['lpn_labels_separator_tip']='Tekst između jednog svojstva i sljedećeg na oznaci. Prema zadanome, razmak.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Redoslijed izostavljanja';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='Redoslijed kojim se vrijednosti izostavljaju kada se oznaka ne uklapa. Vrijednost s brojem 1 izostavlja se prva. Kada preostane samo jedna vrijednost, a dvije oznake se i dalje preklapaju, jedna se skriva: ona s nižom potražnjom, s tlakom bližim sredini raspona ili s kotom ili tlačnom visinom brojčano bližom susjednim čvorovima.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Prij.';
$ec_lang['lpn_labels_col_after']='Posl.';
$ec_lang['lpn_labels_col_decimals']='Decimale';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='Redoslijed kojim se vrijednosti pojavljuju na oznaci. Vrijednost s brojem 1 dolazi prva: na vrhu slagane oznake, i na početku oznake u jednom retku.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Koristi jedinice';
$ec_lang['lpn_labels_use_units_tip']='Odaberite da se jedinica prikaže u okviru Poslije i na oznaci te da se ažurira kada se jedinice promijene. Isključite da unesete vlastiti tekst Poslije.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Početno stanje';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Boje čvorova';
$ec_lang['lpn_settings_sym_link_colors']='Boje vodova';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Pozadinska slika…';
$ec_lang['lpn_backdrop_add']='Dodaj';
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
$ec_lang['lpn_backdrop_scale']='Postavi mjerilo';
$ec_lang['lpn_backdrop_scale_entry']='Mjerilo prema datoteci za georeferenciranje ili veličini jednog piksela na karti';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Promijeni mjerilo od trenutačne veličine, oko točke koju odaberete';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Odredite točku na pozadinskoj slici koja treba ostati na svom mjestu.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Promijenite mjerilo od trenutačne veličine. 1 je zadržava istom, 1,1 je povećava za 10%, 0,9 je smanjuje za 10%.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Unesite veličinu jednog piksela na karti ili zalijepite cjelokupni sadržaj datoteke za georeferenciranje slike';
$ec_lang['lpn_backdrop_scale_entry_bad']='Unesite jedan broj za veličinu jednog piksela na karti ili zalijepite svih šest redaka datoteke za georeferenciranje.';
$ec_lang['lpn_backdrop_wld_bad']='Ova datoteka za georeferenciranje rotira, zrcali ili neravnomjerno rasteže sliku. Karta može samo pomaknuti sliku i promijeniti joj veličinu jednako u oba smjera, pa datoteka nije korištena.';
$ec_lang['lpn_backdrop_unreadable']='Vaš preglednik ne može prikazati ovu sliku. Spremite je kao PNG ili JPEG i dodajte je ponovno.';
$ec_lang['lpn_backdrop_position']='Pomakni';
$ec_lang['lpn_backdrop_remove']='Ukloni';
$ec_lang['lpn_backdrop_remove_confirm']='Ukloniti pozadinsku sliku?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Karta svijeta…';
$ec_lang['lpn_map_attach_tip']='Pridružite kartu svijeta ovom projektu, bez ikakve druge promjene.';
$ec_lang['lpn_map_attach_add']='Pridruži';
$ec_lang['lpn_map_attach_readjust']='Ponovno namjesti';
$ec_lang['lpn_map_attach_readjust_tip']='Vratite se na Korak 2 postupka pridruživanja karte.';
$ec_lang['lpn_map_attach_scale_from']='Promijeni mjerilo od trenutačne veličine…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Promijenite mjerilo karte od njezine trenutačne veličine, oko sredine vašeg crteža. 1 je zadržava istom, 1,1 je čini 10% većom, 0,9 je čini 10% manjom.';
$ec_lang['lpn_map_attach_scale_from_bad']='Unesite jedan broj veći od nule.';
$ec_lang['lpn_map_attach_scale_from_done']='Karti je promijenjena veličina, a vaš crtež i svaka koordinata u njemu ostaju točno kakvi su bili.';
$ec_lang['lpn_map_attach_none']='Ovom projektu još nije pridružena karta svijeta. Prvo koristite Karta, Karta svijeta, Pridruži.';
$ec_lang['lpn_map_attach_remove']='Odvoji';
$ec_lang['lpn_map_attach_remove_tip']='Odvojite kartu svijeta. Ne utječe na mrežu.';
$ec_lang['lpn_map_attach_done']='Karta svijeta sada se prikazuje iza crteža, a projekt je nepromijenjen. Upotrijebite Karta, Karta svijeta, Odvoji da je uklonite.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='Karta svijeta je odvojena, a mreža je nepromijenjena.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Crtež je na karti cijelog svijeta, u oceanu na nultoj zemljopisnoj širini i nultoj zemljopisnoj dužini. Najprije pronađite lokaciju projekta: pomičite i zumirajte kartu iza crteža, pretražite naziv mjesta ili unesite zemljopisnu širinu i dužinu. Sam crtež se ne pomiče.';
$ec_lang['lpn_mapgeo_step1']='Korak 1 od 2: pronađite lokaciju projekta';
$ec_lang['lpn_mapgeo_step2']='Korak 2 od 2: namjestite kartu iza vašeg crteža';
$ec_lang['lpn_mapgeo_hint1']='Pomičite i zumirajte kartu iza crteža, pretražite mjesto ili unesite zemljopisnu širinu i dužinu. Zatim pritisnite Postavi približno.';
$ec_lang['lpn_mapgeo_readjust_intro']='Crtež je ondje gdje ste ga zadnji put postavili. Da ga premjestite drugamo, pomičite i zumirajte kartu iza crteža, pretražite naziv mjesta ili unesite zemljopisnu širinu i dužinu. Sam crtež se ne pomiče.';
$ec_lang['lpn_mapgeo_hint2']='Povucite bilo gdje da pomaknete kartu ispod svog crteža. Vaš crtež i svaka koordinata u njemu ostaju točno gdje jesu. Pritisnite Georeferenciraj ovdje kada je karta ispravna.';
$ec_lang['lpn_mapgeo_gestures']='Zumiranje pomiče crtež i kartu zajedno, da se vidi koliko se dobro poklapaju. Povlačenje pomiče samo kartu.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Zakreni kartu';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} stupnjeva';
$ec_lang['lpn_mapgeo_dial_size']='Veličina karte';
$ec_lang['lpn_mapgeo_dial_size_read']='{f} puta';
$ec_lang['lpn_mapgeo_dial_help']='Povucite dvije trake ili unesite brojeve u okvire iznad njih da kartu povećate ili smanjite i da je zakrenete. Sredina svake trake zadržava prilagodbu iz koraka 1, pa veličina 1 i zakret 0 znače bez promjene. Tipke sa strelicama rade na obje.';
$ec_lang['lpn_mapgeo_place']='Postavi približno';
$ec_lang['lpn_mapgeo_finish']='Georeferenciraj ovdje';
$ec_lang['lpn_mapgeo_cancelled']='Karta svijeta vraćena je na prethodni položaj, a crtež nije pomaknut.';
$ec_lang['lpn_mapgeo_locked']='Završite gumbom Georeferenciraj ovdje, ili pritisnite Odustani, prije nego što promijenite projekt ili spremite. Karta svijeta se još uvijek postavlja.';
$ec_lang['lpn_backdrop_scale_prompt1']='Odredite dvije točke na pozadinskoj slici, primjerice dva kraja linearnog mjerila. Zatim unesite stvarnu udaljenost između njih.';
$ec_lang['lpn_backdrop_scale_prompt2']='Stvarna udaljenost između dviju točaka';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Odredite baznu točku (na slici) za pomicanje.';
$ec_lang['lpn_backdrop_position_prompt2']='Odaberite način za odredišnu točku, zatim pritisnite Nastavi.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Prilagodba pozadinske slike.';
$ec_lang['lpn_backdrop_target_label']='Pomakni tu točku na:';
$ec_lang['lpn_backdrop_target_node']='Čvor';
$ec_lang['lpn_backdrop_target_free']='Bilo koju točku na karti';
$ec_lang['lpn_backdrop_target_coords']='Koordinate koje unesete';
$ec_lang['lpn_backdrop_coords_prompt']='Unesite X,Y na koje se ta točka treba pomaknuti';
$ec_lang['lpn_backdrop_continue']='Nastavi';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Postavke';
$ec_lang['lpn_settings_show_titles']='Prikaži naslove stranice';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Sakrij ove naslove';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Prikaži pomoć za odabir';
$ec_lang['lpn_settings_area_hint_tip']='Prikažite upit iznad karte koji daje sljedeći korak dok odabirete područje.';
$ec_lang['lpn_settings_hover_card']='Prikaži sva svojstva pri prelasku pokazivačem';
$ec_lang['lpn_settings_hover_card_tip']='Zadržite pokazivač na čvoru, vodu ili korisniku da vidite sva njegova svojstva oblikovana kako je određeno u Postavkama, u bilo kojem mjerilu, bez obzira stane li oznaka na kartu. Ovo je postavka za ovaj preglednik, a ne za projekt.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Prikaži oznake zamjena na karti';
$ec_lang['lpn_settings_override_marks_tip']='Prikazuje jantarni prsten na elementu sa zamjenom u otvorenom scenariju i isprekidani sivi prsten na elementu koji je nasljeđuje. Ploča Tablice označava zamjene u oba slučaja. Karta, Čista karta skriva prstenove dok je označena. Ovo je postavka za ovaj preglednik, a ne za projekt.';
$ec_lang['lpn_clean_map']='Čista karta';
$ec_lang['lpn_clean_map_tip']='Označeno: gumbi zumiranja, gumb ulične karte i satelita, redak Način, poruke i gumb Poruke, gumb povratnih informacija i prstenovi zamjena su skriveni. Neoznačeno: prikazani su. Na karti ostaje samo poruka koja kaže da pokretanje nije dalo rješenje. Skrivene poruke i dalje se čuvaju, a Poruke ih ponovno prikazuju kad se ovo ukloni. Ovo je postavka za ovaj preglednik, a ne za projekt.';
$ec_lang['lpn_settings_theme']='Tema';
$ec_lang['lpn_settings_theme_tip']='Odaberite izgled stranice: njezine boje i, u nekim temama, oblike i pismo. Svaka kartica prikazuje temu na ovoj stranici prije odabira. Sustav slijedi postavku uređaja. Na zaslonu i karta slijedi temu; ispisane stranice, snimke zaslona i izvezene datoteke uvijek se crtaju u Svijetloj. Ovo je postavka za ovaj preglednik, a ne za projekt.';
$ec_lang['lpn_theme_system']='Sustav';
$ec_lang['lpn_theme_light']='Svijetla';
$ec_lang['lpn_theme_dark']='Tamna';
$ec_lang['lpn_settings_id_prefixes']='Prefiksi ID-a';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Vrijednosti novih elemenata';
$ec_lang['lpn_settings_defaults_note']='Koristi se za elemente koje stvorite od sada. Postojeći elementi se ne mijenjaju.';
$ec_lang['lpn_settings_push_note']='Primjenjuju se samo svojstva čije su oznake trenutno prikazane.';
$ec_lang['lpn_settings_push_btn']='Primijeni ove vrijednosti za nove elemente na svaki postojeći element';
$ec_lang['lpn_push_confirm']='Zamijeniti ova svojstva na svakom postojećem elementu vrijednostima koje su sada postavljene za nove elemente? Unesene vrijednosti bit će prepisane. Ovo se može poništiti.';
$ec_lang['lpn_push_properties']='Svojstva:';
$ec_lang['lpn_push_assets']='Čvorovi i cijevi:';
$ec_lang['lpn_push_none_displayed']='Nijedna početna vrijednost trenutno nije prikazana kao oznaka, pa nema ništa za primijeniti. Uključite oznake za svojstva koja želite u ploči Oznake, zatim pokušajte ponovno.';
$ec_lang['lpn_push_nothing']='Nijedan postojeći element nema nijedno od svojstava koja se primjenjuju.';
$ec_lang['lpn_push_no_change']='Svaki element već ima ove vrijednosti, pa se ništa ne bi promijenilo.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Prilagođena svojstva';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Svojstva koja definira korisnik. Pohranjuju se s projektom i scenarijima kao i sva druga svojstva.';
$ec_lang['lpn_cp_design']='Oblikovanje';
$ec_lang['lpn_cp_design_tip']='Jedan redak po prilagođenom svojstvu, a svaki se otvara i prikazuje: Ključ, Naziv, Odnosi se na, Provjeri kao, Dopusti ili ograniči, polje znakova imenovano tim izborom, Donja granica duljine, Gornja granica duljine, Donja granica, Gornja granica.';
$ec_lang['lpn_cp_add']='Dodaj prilagođeno svojstvo';
$ec_lang['lpn_cp_add_tip']='Dodajte redak u tablicu oblikovanja i otvorite ga za uređivanje.';
$ec_lang['lpn_cp_remove_tip']='Uklonite ovo prilagođeno svojstvo s popisa prilagođenih svojstava. Vrijednosti već unesene na elementima ostaju u projektu i vraćaju se ako se ponovno definira svojstvo s istim ključem.';
$ec_lang['lpn_cp_none']='Nijedno prilagođeno svojstvo još nije oblikovano.';
$ec_lang['lpn_cp_unnamed']='Još nije imenovano';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Ključ';
$ec_lang['lpn_cp_key_tip']='Ključ: Svojstvo se pohranjuje pod ovim nazivom. Razmaci nisu dopušteni, a predmetak vam se dodaje automatski kako se vaš ključ nikada ne bi sudario s ugrađenim poljem.';
$ec_lang['lpn_cp_label']='Oznaka';
$ec_lang['lpn_cp_label_tip']='Oznaka: prikazuje se u okviru svojstava, u opciji Pronađi i u zaglavlju stupca tablice.';
$ec_lang['lpn_cp_applies']='Odnosi se na';
$ec_lang['lpn_cp_applies_tip']='Odnosi se na: Popis predmetaka ID-a odvojenih zarezom za elemente koji koriste ovo svojstvo, poput J,L,R.';
$ec_lang['lpn_cp_validate']='Provjeri kao';
$ec_lang['lpn_cp_validate_tip']='Provjeri kao: oblik koji mora imati valjana vrijednost. Pravila o veličini slova primjenjuju se samo na englesku abecedu. Odaberite Ne provjeravaj da prihvatite bilo koju vrijednost.';
$ec_lang['lpn_cp_restrict']='Ograniči ove znakove';
$ec_lang['lpn_cp_restrict_tip']='Ograniči ove znakove:';
$ec_lang['lpn_cp_allow_tip']='Dopusti samo ove znakove:';
$ec_lang['lpn_cp_characters_tip']='»@« znači bilo koje slovo; »#« znači bilo koju znamenku, a »-«, ».« i »,« morate zasebno navesti ako su dopušteni; svi razmaci moraju biti između drugih znakova.';
$ec_lang['lpn_cp_restrict_mode']='Dopusti ili ograniči';
$ec_lang['lpn_cp_restrict_mode_tip']='Dopusti ili ograniči: Navedeni znakovi su ili jedini koje vrijednost smije koristiti ili oni koje ne smije.';
$ec_lang['lpn_cp_restrict_allow']='Dopusti samo ove znakove';
$ec_lang['lpn_cp_minlength']='Donja granica duljine';
$ec_lang['lpn_cp_minlength_tip']='Donja granica duljine: svaki kraći unos se označava. Koristite je za pronalaženje praznih i nepotpunih unosa.';
$ec_lang['lpn_cp_length']='Gornja granica duljine';
$ec_lang['lpn_cp_length_tip']='Gornja granica duljine: Svaki dulji unos se označava.';
$ec_lang['lpn_cp_low']='Donja granica';
$ec_lang['lpn_cp_low_tip']='Donja granica: Ovo je najmanja vrijednost koju očekujete. Brojevi se uspoređuju kao brojevi, a tekst po abecednom redu.';
$ec_lang['lpn_cp_high']='Gornja granica';
$ec_lang['lpn_cp_high_tip']='Gornja granica: Ovo je najveća vrijednost koju očekujete. Brojevi se uspoređuju kao brojevi, a tekst po abecednom redu.';
$ec_lang['lpn_cp_val_none']='Ne provjeravaj';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Broj .';
$ec_lang['lpn_cp_val_number_comma']='Broj ,';
$ec_lang['lpn_cp_val_integer']='Cijeli broj';
$ec_lang['lpn_cp_val_upper']='SVA VELIKA SLOVA';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} Vrijednost se zadržava točno onako kako je unesena.';
$ec_lang['lpn_valwarn_diameter']='Promjer cijevi ili ventila obično je između {min} i {max} {unit}. Provjerite broj i jedinicu promjera.';
$ec_lang['lpn_valwarn_hw']='Hazen-Williamsov C obično je između {min} i {max}. Broj izvan tog raspona često je hrapavost namijenjena drugoj metodi trenja.';
$ec_lang['lpn_valwarn_manning']='Manningov n obično je između {min} i {max}. Broj izvan tog raspona često je hrapavost namijenjena drugoj metodi trenja.';
$ec_lang['lpn_valwarn_dw']='Darcy-Weisbachova hrapavost obično je veća od 0 i najviše {max} {unit}. Veći broj često je Hazen-Williamsov C ili Manningov n.';
$ec_lang['lpn_valwarn_positive']='EPANET ovdje ne prihvaća nulu ni negativan broj.';
$ec_lang['lpn_valwarn_negative']='EPANET ovdje ne prihvaća negativan broj.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET ne prihvaća ovaj spremnik. Najmanja dubina vode ne smije premašiti dubinu vode, a dubina vode ne smije premašiti najveću dubinu vode.';
$ec_lang['lpn_cp_bad_number']='Ova vrijednost nije broj kako je potrebno za ovo svojstvo.';
$ec_lang['lpn_cp_bad_integer']='Ova vrijednost nije cijeli broj kako je potrebno za ovo svojstvo.';
$ec_lang['lpn_cp_bad_case']='Ova vrijednost nije napisana SVIM VELIKIM SLOVIMA kako je potrebno za ovo svojstvo.';
$ec_lang['lpn_cp_bad_chars']='Ova vrijednost koristi znak koji ovo svojstvo ne dopušta.';
$ec_lang['lpn_cp_bad_space']='Razmak je dopušten samo između drugih znakova.';
$ec_lang['lpn_cp_bad_minlength']='Ova je vrijednost kraća nego što ovo svojstvo dopušta.';
$ec_lang['lpn_cp_bad_length']='Ova je vrijednost dulja nego što ovo svojstvo dopušta.';
$ec_lang['lpn_cp_bad_low']='Ova je vrijednost ispod donje granice ovog svojstva.';
$ec_lang['lpn_cp_bad_high']='Ova je vrijednost iznad gornje granice ovog svojstva.';
$ec_lang['lpn_cp_key_needed']='Dajte ovom prilagođenom svojstvu ključ bez razmaka.';
$ec_lang['lpn_cp_key_taken']='Drugo prilagođeno svojstvo već koristi taj ključ.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Scenarij';
$ec_lang['lpn_scenario_base']='Baza';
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
$ec_lang['lpn_scenario_overrides']='Br. zamjena';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='Jantarni prsten znači da ovaj element ima zamjensku vrijednost u scenariju {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='Isprekidani sivi prsten znači da scenarij {name} nasljeđuje zamjenu za ovaj element od svog nadređenog scenarija ili alternative.';
$ec_lang['lpn_scenario_overrides_tip']='Svaka zamjena označena je na karti jantarnim prstenom. Prebacite se na {base} ili drugi nadređeni scenarij da vidite crtež bez njih.';
$ec_lang['lpn_scenario_menu']='Scenariji';
$ec_lang['lpn_scenario_tip']='Skup vrijednosti koje crtež trenutačno prikazuje i koje stranica upravo rješava. Kliknite da promijenite scenarij, ili da ga dodate, preimenujete ili izbrišete.';
$ec_lang['lpn_scenario_new']='Novi scenarij…';
$ec_lang['lpn_scenario_new_name']='Scenarij {n}';
$ec_lang['lpn_scenario_prompt_name']='Naziv ovog scenarija';
$ec_lang['lpn_scenario_rename']='Preimenuj scenarij…';
$ec_lang['lpn_scenario_delete']='Izbriši scenarij';
$ec_lang['lpn_scenario_delete_ask']='Izbrisati scenarij {name}? Sam crtež se ne mijenja.';
$ec_lang['lpn_scenario_delete_goes']='Njegove zamjene ({n}) brišu se s njim.';
$ec_lang['lpn_scenario_delete_stays']='Ove alternative koje koristi ostaju u projektu: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Scenarij {name} ne može se izbrisati jer ima podređene scenarije: {list}. Prvo ih izbrišite ili premjestite pod drugog nadređenog.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} je isključen iz mreže u scenariju {scenario}. Ostaje u crtežu i u drugim scenarijima.';
$ec_lang['lpn_scenario_delete_in_base']='Da biste ga uklonili iz crteža, izbrišite ga u scenariju {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} je izbrisan. Bio je dio samo scenarija {scenario}.';
$ec_lang['lpn_scenario_delete_blocked']='{id} nije izbrisan jer na njemu završava veza {link}, a ta veza postoji i izvan scenarija {scenario}. Da biste izbrisali oboje, izbrišite ih u scenariju {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Osnovni način';
$ec_lang['lpn_scenario_basic_tip']='Označeno: alternative su skrivene i automatske, svaki scenarij prikazuje svoje zamjene kao vlastite, a svi novi scenariji podređeni su scenariju Baza; Upravitelj scenarija prikazuje popis scenarija, a tablica Scenariji nije prikazana. Neoznačeno: Upravitelj scenarija prikazuje svoje stablo, tablica Scenariji je prikazana, a alternative se mogu dijeliti među scenarijima. Osnovni način onemogućen je kad projekt ima odnose scenarija i alternativa koje Osnovni način ne može prikazati.';
$ec_lang['lpn_scenario_basic_misfit']='Ovaj projekt ima odnose scenarija i alternativa koji nisu spojivi s Osnovnim načinom scenarija, pa je Osnovni način onemogućen.';
$ec_lang['lpn_scenario_basic_misfit_base']='Scenarij Baza koristi alternativu različitu od Baze.';
$ec_lang['lpn_scenario_copy']='Kopiraj scenarij';
$ec_lang['lpn_scenario_copy_tip']='Kopira otvoreni scenarij i njegove zamjene te otvara kopiju.';
$ec_lang['lpn_scenario_copy_off']='Kopiraj scenarij radi u Osnovnom načinu. Kad je Osnovni način isključen, dodajte scenarij i odaberite njegove alternative u tablici Scenariji.';
$ec_lang['lpn_sm_title']='Upravitelj scenarija';
$ec_lang['lpn_sm_menu']='Upravitelj scenarija…';
$ec_lang['lpn_pane_tab_scenarios']='Scenariji';
$ec_lang['lpn_sm_col_parent']='Nadređeni';
$ec_lang['lpn_sm_add_child']='Dodaj podređeni';
$ec_lang['lpn_sm_add_base']='Dodaj bazu';
$ec_lang['lpn_sm_add_base_tip']='Dodaje još jedan scenarij Baza. Počinje kao kopija Baze, sa svojim alternativama, a kasnije izmjene Baze ne mijenjaju ga.';
$ec_lang['lpn_sm_add_base_alt_tip']='Dodaje još jednu alternativu Baza. Počinje kao kopija vrijednosti Baze u ovoj kategoriji, a kasnije izmjene Baze ne mijenjaju je.';
$ec_lang['lpn_sm_delete']='Izbriši odabranu stavku. Stavka koja se koristi ne briše se.';
$ec_lang['lpn_sm_base_kept']='Baza stabla ne briše se. Druga Baza dodana pomoću Dodaj bazu briše se kad je ništa ne koristi.';
$ec_lang['lpn_sm_rename']='Preimenuj';
$ec_lang['lpn_sm_rename_alts_ask']='Preimenovati alternative jednakog naziva?';
$ec_lang['lpn_sm_make_current']='Postavi kao trenutni';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Ovaj scenarij već je trenutni scenarij.';
$ec_lang['lpn_sm_none_selected']='Prvo odaberite stavku u stablu.';
$ec_lang['lpn_sm_base_named']='Baza stabla ne preimenuje se.';
$ec_lang['lpn_sm_merge_up']='Spoji prema gore';
$ec_lang['lpn_sm_merge_up_tip']='Premješta zamjene odabrane alternative u alternativu iznad nje u stablu. Odabrana alternativa tada nasljeđuje te vrijednosti.';
$ec_lang['lpn_sm_merge_up_root']='Alternativa Baza nema iznad sebe ništa u što bi se spojila.';
$ec_lang['lpn_sm_merge_none']='Alternativa {name} nema zamjena za spajanje.';
$ec_lang['lpn_sm_merge_pick']='U koju alternativu spojiti zamjene alternative {name}? Njezin nadređeni naveden je prvi.';
$ec_lang['lpn_sm_merge_ask']='Premjestiti zamjene ({n}) alternative {name} gore u {target}? Nakon toga ih nasljeđuje umjesto da ih zamjenjuje. To možete poništiti.';
$ec_lang['lpn_sm_merge_skipped']='{between} također zamjenjuje ove vrijednosti. Preskače se i ne mijenja, pa će {name} čitati njih iz {between}, a ne iz {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Kopiraj prema gore';
$ec_lang['lpn_sm_copy_up_tip']='Kopira zamjene odabrane alternative u alternativu iznad nje u stablu. Odabrana alternativa zadržava svoje zamjene.';
$ec_lang['lpn_sm_copy_up_root']='Alternativa Baza nema iznad sebe ništa u što bi se kopirala.';
$ec_lang['lpn_sm_copy_none']='Alternativa {name} nema zamjena za kopiranje.';
$ec_lang['lpn_sm_copy_pick']='U koju alternativu kopirati zamjene alternative {name}? Njezin nadređeni naveden je prvi.';
$ec_lang['lpn_sm_copy_ask']='Kopirati zamjene ({n}) alternative {name} gore u {target}? {name} ih zadržava kao vlastite zamjene. To možete poništiti.';
$ec_lang['lpn_sm_copy_skipped']='{between} također zamjenjuje ove vrijednosti. Preskače se i ne mijenja, pa za njih zadržava vlastite vrijednosti:';
$ec_lang['lpn_sm_list_overrides']='Upravitelj zamjena…';
$ec_lang['lpn_sm_list_overrides_tip']='Navodi zamjene scenarija po kategorijama, svaku s naslijeđenom vrijednošću koju zamjenjuje, i omogućuje uklanjanje bilo koje od njih.';
$ec_lang['lpn_sm_list_overrides_none']='Ovaj scenarij nema zamjena.';
$ec_lang['lpn_ovl_title']='Upravitelj zamjena: {name}';
$ec_lang['lpn_ovl_note']='Ovo su vrijednosti koje ovaj scenarij sam postavlja u alternativama koje koristi, svaka s vrijednošću koju zamjenjuje. Naslijeđene vrijednosti nisu navedene ni brojane. Uklonite zamjenu da vratite naslijeđenu vrijednost; Poništi to poništava. Odaberite ID da odete na element na karti.';
$ec_lang['lpn_ovl_clear_selected']='Ukloni odabrane zamjene';
$ec_lang['lpn_ovl_clear_all']='Ukloni sve zamjene';
$ec_lang['lpn_ovl_clear_all_ask']='Ukloniti sve zamjene ({n}) scenarija {name}? Svaka vrijednost vraća se na naslijeđenu vrijednost. Poništi to poništava.';
$ec_lang['lpn_ovl_pick_tip']='Odaberite ovu zamjenu za gumb Ukloni odabrane zamjene.';
$ec_lang['lpn_ovl_bubble_off']='Nije na karti';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, pomaknuto ili promijenjene veličine';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Zamjena';
$ec_lang['lpn_ovl_col_inherited']='Naslijeđena vrijednost';
$ec_lang['lpn_ovl_col_inherited_tip']='Vrijednost koju ovaj scenarij čita bez zamjene: vrijednost nadređene alternative ili vrijednost Baze.';
$ec_lang['lpn_ovl_same']='(isto)';
$ec_lang['lpn_ovl_same_tip']='Jednako naslijeđenoj vrijednosti. Ipak je zamjena i broji se.';
$ec_lang['lpn_sm_help']='Kako rade scenariji i alternative:\n\nU Osnovnom načinu alternative su skrivene i automatske, a svi novi scenariji podređeni su scenariju Baza.\n\nKad je Osnovni način isključen, dostupno je složeno stablo nasljeđivanja, a alternative se mogu dijeliti među scenarijima. No zadano ponašanje uređivanja kad je potrebna nova veza s alternativom (bez proaktivnog upravljanja korisnika) jest stvaranje alternative imenovane kao trenutni scenarij, što svakom scenariju daje njegov jedinstveni skup alternativa.\n\nSvojstva i postavke pripadaju kategorijama alternativa koje se pojavljuju kao stupci tablice scenarija i alternativa i kao mogućnosti upravljanja u Upravitelju scenarija.\n\nZamjene se stvaraju u scenarijima, ali zapravo pripadaju odgovarajućim alternativama povezanima sa scenarijem; scenarij je tako poput prozora u svoje alternative. Veze alternativa sa scenarijima upravljaju se u drugoj ploči Upravitelja scenarija ili u tablici Scenariji u donjoj ploči. Stvaranje novog scenarija ne stvara alternative; novi scenarij koristi alternative svog nadređenog dok se ne stvore zamjene kojima trebaju nove alternative. Kad se zamjene stvaraju u scenariju, spremaju se u odgovarajuću alternativu za taj scenarij; ako scenarij nema takvu alternativu, stvara se nova alternativa s nazivom scenarija.\n\nPrimjer: stvorite scenarij „Slika: ID-ovi čvorova i vodova” i uredite Tekst da glasi „ID-ovi čvorova i vodova”. Kad stvorite scenarij, ne stvaraju se alternative. No u trenutku kad spremite Tekst, stvara se alternativa Teksta pod nazivom „Slika: ID-ovi čvorova i vodova” sa zamjenom vrijednosti Teksta. U Osnovnom načinu to vidite jednostavno kao zamjenu u samom scenariju.\n\nKopiraj svojstva kopira samo zamjene. U svakom scenariju osim Baze kopira samo zamjene koje element ima u tom scenariju.\n\nKako upravljati scenarijima:\n\n- Odaberite Scenariji ili kategoriju alternativa na popisu pri vrhu da prikažete njezino stablo.\n\n- Stvorite podređenu odabrane stavke pomoću Dodaj podređeni. Dodaj bazu dodaje još jednu Bazu, koja počinje kao kopija Baze kakva je sada; kasnije izmjene Baze ne mijenjaju je. Nova podređena dobiva naziv po svom nadređenom; upišite naziv da je preimenujete. Kopiraj kopira odabranu alternativu. Spoji prema gore premješta zamjene odabrane alternative u alternativu iznad nje, odabranu po nazivu, a odabrana alternativa ih tada nasljeđuje; prvo navodi svaku vrijednost koju zamjenjuje i alternativa koju preskače; ona se ne mijenja. Da kopirate scenarij, koristite Kopiraj scenarij u izborniku Scenariji, u Osnovnom načinu; kopira zamjene scenarija, s alternativama koje ih drže. Dodaj bazu i Kopiraj scenarij svaki stvaraju alternative: Dodaj bazu stvara alternativu Baza za novu Bazu u svakoj kategoriji koja drži vrijednosti, a Kopiraj scenarij stvara novu alternativu, imenovanu kao kopija, za svaku alternativu koja drži zamjene scenarija.\n\n- Povucite stavku na drugu da bude podređena toj stavci. Scenarij premješten pod novog nadređenog od njega nasljeđuje sve što nije zamijenio; ono što je zamijenio ne mijenja se. Povucite stavku između dvije stavke da ih preraspodijelite.\n\n- Kliknite stavku da je odaberete. Pritisnite F2 ili odaberite Preimenuj da preimenujete odabranu stavku. Preimenovanje scenarija pita treba li preimenovati alternative koje nose njegov naziv; u Osnovnom načinu preimenuju se s njim, bez pitanja. Dvaput kliknite scenarij ili pritisnite Enter da ga postavite kao trenutni. Kliknite strelicu pokraj stavke ili pritisnite Lijevo ili Desno da je sažmete ili proširite. Desnom tipkom miša kliknite stavku za iste naredbe kao gumbi.\n\n- Pritisnite Delete ili kliknite gumb minus da izbrišete odabranu stavku. Stavka koja se koristi ne briše se, a poruka navodi što je koristi. Brisanje scenarija uz isključen Osnovni način zadržava alternative koje koristi. Brisanje scenarija uz uključen Osnovni način briše i svaku njegovu alternativu koju ne koristi nijedan drugi scenarij.\n\n- Da scenarij koristi drugu alternativu, uključujući Bazu, odaberite je u retku scenarija u drugoj ploči Upravitelja scenarija ili u tablici Scenariji. Zamjena napravljena u zajedničkoj alternativi mijenja svaki scenarij koji je koristi.';
$ec_lang['lpn_sm_delete_alt_ask']='Izbrisati alternativu {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nse ne može izbrisati dok se koristi u\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='Alternativa {name} ne može se izbrisati jer ima podređene alternative: {list}. Prvo ih izbrišite ili premjestite pod drugog nadređenog.';
$ec_lang['lpn_sm_item_scenario']='Scenarij {name}';
$ec_lang['lpn_sm_item_alternative']='Alternativa {name}';
$ec_lang['lpn_sm_name_taken']='Naziv {name} već se koristi u ovom stablu.';
$ec_lang['lpn_sm_cycle']='{name} se ne može premjestiti pod jednu od vlastitih podređenih stavki.';
$ec_lang['lpn_sm_used_by']='Koriste ga scenariji: {n}';
$ec_lang['lpn_sm_used_by_tip']='Koriste ga: {list}';
$ec_lang['lpn_sm_used_by_none']='Ne koristi ga nijedan scenarij';
$ec_lang['lpn_sm_tree_all']='Sve';
$ec_lang['lpn_sm_tree_unused']='Sve nekorištene';
$ec_lang['lpn_sm_unused_none']='Nijedna';
$ec_lang['lpn_sm_all_row_tip']='Dvaput kliknite da je otvorite u stablu njezine kategorije.';
$ec_lang['lpn_sm_compare_tip']='Uključi u Usporedbu scenarija';
$ec_lang['lpn_sm_inherited']='naslijeđeno';
$ec_lang['lpn_sm_shared_note']='Dijeli se s: {list}';
$ec_lang['lpn_scncmp_none_checked']='Nijedan scenarij nije označen za usporedbu. Označite scenarije u Upravitelju scenarija.';
$ec_lang['lpn_time_scn_overrides']='Vrijednosti scenarija:';
$ec_lang['lpn_settings_table_major']='Glavni naslov';
$ec_lang['lpn_settings_table_minor']='Podnaslov';
$ec_lang['lpn_settings_table_category']='Kategorija';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Vlasnik';
$ec_lang['lpn_settings_table_setting']='Postavka';
$ec_lang['lpn_settings_table_yes']='Da';
$ec_lang['lpn_settings_table_no']='Ne';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Oznake korisnika';
$ec_lang['lpn_settings_row_label_before']='Tekst prije';
$ec_lang['lpn_settings_row_label_after']='Tekst poslije';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Aktivno';
$ec_lang['lpn_settings_row_label_show']='Redoslijed prikaza';
$ec_lang['lpn_settings_row_label_drop']='Redoslijed izostavljanja';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Prefiks ID-a';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Najveći simbol, kao višekratnik tipične duljine cijevi';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Tipična duljina cijevi, kao percentil svih duljina cijevi';
$ec_lang['lpn_settings_row_contour_labels']='Oznake izolinija';
$ec_lang['lpn_settings_row_check_freq']='Učestalost provjere statusa';
$ec_lang['lpn_settings_row_max_check']='Najveći broj provjera statusa';
$ec_lang['lpn_settings_row_status_report']='Izvještaj o statusu';
$ec_lang['lpn_settings_row_pda_src']='Opcije izračuna ovisnog o tlaku navedene u datoteci';
$ec_lang['lpn_settings_row_quality_option']='Opcija kvalitete kako je navodi datoteka';
$ec_lang['lpn_settings_row_tolerance']='Točnost (stariji projekti)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Eksponent emitera (stariji projekti)';
$ec_lang['lpn_settings_row_elev_source_old']='Izvor kote (stariji projekti)';
$ec_lang['lpn_settings_row_basemap']='Podloga';
$ec_lang['lpn_settings_row_basemap_last']='Podloga za povratak';
$ec_lang['lpn_settings_row_customer_max_width']='Prikaži oznake korisnika kad je karta zumirana na ovu širinu ili manje';
$ec_lang['lpn_settings_row_quality_step']='Vremenski korak kvalitete';
$ec_lang['lpn_settings_row_view']='Pogled na kartu (središte i mjerilo)';
$ec_lang['lpn_settings_row_bubbles']='Grafikoni vremenskog niza na karti';
$ec_lang['lpn_settings_row_contour_fill']='Ispuna izolinija';
$ec_lang['lpn_settings_row_contour_opacity']='Neprozirnost ispune izolinija';
$ec_lang['lpn_settings_row_contour_interval']='Razmak izolinija';
$ec_lang['lpn_settings_row_contour_buffer']='Zona izolinija';
$ec_lang['lpn_settings_row_contour_terrain']='Teren izolinija između čvorova iz Mapbox DEM-a';
$ec_lang['lpn_settings_row_new_asset']='Novi elementi: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (zadano)';
$ec_lang['lpn_settings_row_view_value']='Središte {x}, {y}; mjerilo {s}';
$ec_lang['lpn_settings_held_in']='Zamjena u {scenario}.';
$ec_lang['lpn_settings_view_center']='Središte karte';
$ec_lang['lpn_settings_view_scale']='Mjerilo karte';
$ec_lang['lpn_settings_view_scale_tip']='Mjerilo u središtu karte, kao 1:N. Upišite 1:2000 ili samo 2000 da zumirate na to mjerilo.';
$ec_lang['lpn_settings_view_top_left']='Gornji lijevi kut';
$ec_lang['lpn_settings_view_bottom_right']='Donji desni kut';
$ec_lang['lpn_settings_view_save']='Spremi ovaj pogled u ovom scenariju';
$ec_lang['lpn_settings_view_save_tip']='Sprema ovo središte i mjerilo karte u otvoreni scenarij, pa otvaranje tog scenarija pomiče kartu ovamo. Pomicanje karte nakon toga ništa ne mijenja dok ponovno ne pritisnete ovo. Uklonite zamjenu da ponovno pratite pogled scenarija {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='Ulična karta';
$ec_lang['lpn_settings_row_basemap_satellite']='Satelitske snimke';
$ec_lang['lpn_settings_row_basemap_topo']='Topografska karta';
$ec_lang['lpn_settings_units_one_project']='Jedinice su iste u svakom scenariju.';
$ec_lang['lpn_settings_restore_base_only']='Prijeđite na Bazu da vratite zadane vrijednosti.';
$ec_lang['lpn_alt_cat_physical']='Fizičko';
$ec_lang['lpn_alt_cat_demand']='Potražnja';
$ec_lang['lpn_alt_cat_topology']='Aktivna topologija';
$ec_lang['lpn_alt_cat_topology_tip']='Aktivacija elemenata';
$ec_lang['lpn_alt_cat_initial']='Početne postavke';
$ec_lang['lpn_alt_cat_constituent']='Sastojak';
$ec_lang['lpn_alt_cat_fireflow']='Protupožarni protok';
$ec_lang['lpn_alt_cat_energy']='Trošak energije';
$ec_lang['lpn_alt_cat_text']='Tekst';
$ec_lang['lpn_alt_cat_presentation']='Prikaz';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Test protoka: statički';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Kalibracija testom protoka za projektiranu mrežu pri nultom protoku. U ovom scenariju postavite potražnju na svim čvorovima na 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Test protoka: srednji';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Kalibracija testom protoka za projektiranu mrežu pri prvom prijavljenom protoku. U ovom scenariju postavite potražnju na čvoru s protokom na prvi izmjereni protok, a potražnju na svim ostalim čvorovima na 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Test protoka: maksimalni';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Kalibracija testom protoka za projektiranu mrežu pri najvećem prijavljenom protoku. U ovom scenariju postavite potražnju na čvoru s protokom na najveći izmjereni protok, a potražnju na svim ostalim čvorovima na 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Prosječan dan';
$ec_lang['lpn_scenario_preset_average_day_tip']='Množitelj potražnje 1: svaka potražnja onakva kakva je upisana, a pretpostavlja se da je to potražnja prosječnog dana.';
$ec_lang['lpn_scenario_preset_max_day']='5. Maksimalan dan';
$ec_lang['lpn_scenario_preset_mult_tip']='Množitelj potražnje {mult} puta prosječan dan, privremena vrijednost. Većina sustava je između {lo} i {hi} (National Research Council, 2006). Vrijednost za modelirani sustav postavite u Postavke, Proračun, Hidraulika, Množitelj potražnje.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Vršni sat';
$ec_lang['lpn_delete_drops_overrides']='Brisanjem ovog elementa brišu se i njegove zamjenske vrijednosti scenarija ({n}). Nastaviti?';
$ec_lang['lpn_push_base_only']='Ova radnja mijenja sam crtež, pa se može izvesti samo u {base}. Prijeđite na {base} i pokušajte ponovno.';
$ec_lang['lpn_field_active']='Aktivan?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Uklonite oznaku s ovog okvira da element ostane na crtežu, ali izvan mreže: crta se sivo, a rješavač ga zanemaruje. U scenariju se tako cijev čini aktivnom ili neaktivnom.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Eksponent emitera';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='Eksponent u EPANET-ovoj jednadžbi emitera za prskalice i curenja: protok = koeficijent x tlak na ovaj eksponent. Utječe na rezultate samo na čvorovima s koeficijentom emitera.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Očitaj DEM';
$ec_lang['lpn_elev_dem_sample_tip']='Očitajte kotu DEM-a na ovom čvoru i prikažite je ispod. Ništa se u polju Kota ne mijenja. Vodoravna razlučivost DEM-a iznosi oko 30 m za većinu Zemlje, a finija je ondje gdje postoje bolji podaci.';
$ec_lang['lpn_elev_dem_use']='Koristi DEM';
$ec_lang['lpn_elev_dem_use_tip']='Stavite kotu DEM-a na ovom čvoru u polje Kota iznad, zamjenjujući ono što je ondje. DEM se prvo očitava ako još nije očitan. Jedno Poništi vraća prethodnu vrijednost.';
$ec_lang['lpn_elev_dem_none']='DEM nema kotu za ovaj čvor.';
$ec_lang['lpn_elev_dem_said']='Kota prema Mapbox DEM-u: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Izvor kote';
$ec_lang['lpn_settings_elev_source_tip']='Točnost Mapbox DEM-a u 2026., horizontalna pa vertikalna: 1–10 m i manje od 1 m u SAD-u, 2–10 m i 1–3 m u Europi i Japanu, 30 m i 10–16 m globalno te 90 m i više od 16 m na polovima.';
$ec_lang['lpn_settings_elev_source_typed']='Upisana vrijednost';
$ec_lang['lpn_settings_elev_source_dem']='DEM Mapbox';
$ec_lang['lpn_settings_accuracy']='Točnost';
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
$ec_lang['lpn_settings_default_is']='Zadana vrijednost je {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Granica konvergencije koju rješavač mora dosegnuti prije zaustavljanja, mjerena kao ukupna promjena protoka od jedne iteracije do sljedeće, podijeljena ukupnim protokom u vodovima. Manji broj je točniji i traje dulje.';
$ec_lang['lpn_settings_specific_gravity']='Specifična težina';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Najveći broj iteracija';
$ec_lang['lpn_settings_trials_tip']='Najveći broj iteracija prije nego što se rješavač zaustavi na mreži koja ne konvergira.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Ako ne konvergira';
$ec_lang['lpn_settings_unbalanced_tip']='Radnja za mrežu koja je iskoristila sve iteracije, a još nije konvergirala. Dopuštanje dodatnih iteracija često dovodi do konvergencije. Zaustavljanje izvještava posljednju iteraciju kakva jest, što nije rješenje.';
$ec_lang['lpn_settings_unbalanced_continue']='Dopusti dodatne iteracije';
$ec_lang['lpn_settings_unbalanced_stop']='Zaustavi i izvijesti posljednju iteraciju';
$ec_lang['lpn_settings_unbalanced_trials']='Dodatne iteracije prije izvještavanja';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Broj dodatnih iteracija dopuštenih nakon što se iskoristi gornji najveći broj, prije nego što se izvijesti posljednja iteracija.';
$ec_lang['lpn_settings_head_error']='Granica pogreške tlačne visine';
$ec_lang['lpn_settings_head_error_tip']='Dodatni test koji rješavač mora proći prije nego što stane: najveća preostala pogreška tlačne visine u bilo kojoj cijevi. Nula znači da se ovaj test ne primjenjuje. Ovo polje čita samo EPANET rješavač.';
$ec_lang['lpn_settings_flow_change']='Granica promjene protoka';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Dodatni test koji rješavač mora proći prije nego što stane: najveća promjena protoka u bilo kojoj cijevi od jedne iteracije do sljedeće. Nula znači da se ovaj test ne primjenjuje. Ovo polje čita samo EPANET rješavač.';
$ec_lang['lpn_settings_damp_limit']='Prigušenje počinje pri';
$ec_lang['lpn_settings_damp_limit_tip']='Točnost pri kojoj rješavač počinje raditi manje korake, što može pomoći mreži koja oscilira da konvergira. Nula znači da rješavač nikad ne prigušuje. Ovo polje čita samo EPANET rješavač.';
$ec_lang['lpn_settings_option_unset']='Nije navedeno';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Jedan faktor primijenjen odjednom na svaku potražnju u mreži. Svaki scenarij može imati zasebnu vrijednost, pa se prosječan dan, maksimalan dan ili vršni sat mogu stvoriti mijenjanjem samo ove postavke.';
$ec_lang['lpn_settings_engine_native']='Koristi ugrađeni rješavač kad je moguće';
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
$ec_lang['lpn_settings_engine_native_tip']='Uključite da se koristi ugrađeni rješavač. U suprotnom se koristi EPANET rješavač američke agencije EPA. Ugrađeni rješavač izvodi svaku mrežu koju stranica izgradi, uključujući simulaciju produljenog razdoblja i EPANET-MSX analizu, a statusna traka navodi koji je rješavač korišten. Ulaz koji EPANET ne prihvaća ne prihvaća ni ugrađeni rješavač, a statusna traka to prijavljuje. Pri prvoj upotrebi EPANET rješavača preuzima se oko 650 KB, koji se zatim zadržava na ovom uređaju.';
$ec_lang['lpn_engine_loading']='Učitavanje EPANET rješavača…';
$ec_lang['lpn_engine_failed']='EPANET rješavač nije moguće učitati. Umjesto toga prikazuje se ugrađeni rješavač.';
$ec_lang['lpn_engine_failed_why']='{reason} Umjesto toga prikazuje se ugrađeni rješavač.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Ovaj crtež navodi jedinicu koju ova stranica ne podržava: {unit}. Sve vrijednosti zadržane su i prikazane točno onako kako su uvezene, a ništa nije promijenjeno. Ništa se ne može izračunati dok se jedinica ne podrži, jer je njezin faktor pretvorbe nepoznat.';
$ec_lang['lpn_engine_manning_note']='Napomena: uz Manningovu hrapavost EPANET zaokružuje konstantu u Manningovoj jednadžbi, pa je gubitak tlačne visine oko 0,6 % niži nego u točnom obliku.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='EPANET rješavač odbio je ovu mrežu, pa pokretanje nije započelo.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Poruka EPANET rješavača: {message}';
$ec_lang['lpn_engine_refused_fallback']='Brojevi na zaslonu umjesto toga dolaze iz ugrađenog rješavača.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='EPANET izračun nije uspio u {time}, pa nema rezultata. Izvještaj Pokretanje: izvještaj navodi razlog.';
$ec_lang['lpn_time_stat_stopped']='{statistic} nije prikazano: izračun je zaustavljen prije kraja razdoblja.';
$ec_lang['lpn_time_stopped_no_quality']='Rezultati kvalitete vode nisu izračunati jer analiza kvalitete počinje nakon završetka hidrauličkog izračuna.';
$ec_lang['lpn_energy_stopped']='EPANET izračun zaustavljen je prije kraja razdoblja, pa rezultati energije pumpi nisu izračunati.';
$ec_lang['lpn_time_run_stopped_kept']='EPANET izračun zaustavljen je u {time}. Rezultati se prikazuju do {solved}, posljednjeg riješenog razdoblja, a nakon njega se ne prikazuje nijedan. Izvještaj Pokretanje: izvještaj navodi razlog.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET je zatvorio {link}, a zatim nije mogao riješiti za {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='Spremnik {tank} bio je pun, pa je EPANET zatvorio {link} da spriječi ulazak vode u njega, a zatim nije mogao riješiti za {nodes}. To se može dogoditi kad iz punog spremnika ne izlazi voda, primjerice kad je svaka potražnja nula. Potražnja malo iznad nule ili razina spremnika malo ispod najveće to izbjegava.';
$ec_lang['lpn_time_run_cut_off_empty']='Spremnik {tank} bio je prazan, pa je EPANET zatvorio {link} da spriječi njegovo daljnje pražnjenje, a zatim nije mogao riješiti za {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='Brojevi na zaslonu umjesto toga dolaze iz ugrađenog rješavača. On rješava jedan trenutak odjednom, pa je ovo mreža samo u trenutku {time}, sa svakim spremnikom na početnoj razini.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Ove kontrole imenuju element kojeg više nema u ovom projektu, pa su izostavljene: {ids}';
$ec_lang['lpn_control_unreadable_note']='Ove kontrole nije bilo moguće pročitati, pa su izostavljene: {ids}';
$ec_lang['lpn_control_inactive_note']='Ove kontrole upućuju na element koji je u ovom scenariju neaktivan, pa se u njegovu pokretanju zanemaruju: {ids}';
$ec_lang['lpn_rule_inactive_note']='Ova pravila upućuju na element koji je u ovom scenariju neaktivan, pa se u njegovu pokretanju zanemaruju: {ids}';
$ec_lang['lpn_rule_dangling_note']='Ova pravila navode element koji više nije u ovom projektu, pa su u ovom pokretanju zanemarena: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Ova pravila nije bilo moguće pročitati, pa su u ovom pokretanju zanemarena: {ids}';
$ec_lang['lpn_settings_text_size']='Veličina teksta (pikseli)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Veličina simbola (pikseli)';
$ec_lang['lpn_settings_link_width']='Širina crte voda (pikseli)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Strelice smjera protoka';
$ec_lang['lpn_settings_show_arrows_tip']='Crtajte strelicu na svakoj cijevi koja pokazuje u kojem smjeru voda teče. Strelice se prikazuju nakon pokretanja, a njihovo isključivanje ne mijenja rezultate.';
$ec_lang['lpn_settings_align_labels']='Poravnaj oznake vodova s vodovima';
$ec_lang['lpn_settings_readability_bias']='Okreni oznaku naopako kada je nagnuta više od ovoliko stupnjeva lijevo od okomice';
$ec_lang['lpn_settings_readability_bias_tip']='Okreće oznaku da ostane uspravna kad je nagnuta više od ovoliko stupnjeva lijevo od okomice.';
$ec_lang['lpn_settings_mask_labels']='Neprozirna pozadina iza oznaka';
$ec_lang['lpn_settings_text_halo']='Širina oreola teksta (postotak veličine teksta)';
$ec_lang['lpn_settings_text_halo_tip']='Širina pune obrube iza teksta na karti, kao postotak veličine teksta. Vrijedi kada je uključena Neprozirna pozadina iza oznaka.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Privlači vodilice oznaka na zadane kutove';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Prikaži oznake pri ovoj širini karte ili manjoj';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Oznake se crtaju samo dok je prikaz karte ove širine ili uži. Ostavite okvir prazan da se crtaju pri svakom zumiranju. Unesite 0 da se oznaka nikada ne crta, pri bilo kojem zumiranju.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Uvijek prikaži';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Spriječi čvorove da rastu veći od {n} puta duljine {p} percentilne cijevi';
$ec_lang['lpn_settings_symbol_cap_tip']='Čvorovi prestaju zadržavati veličinu na zaslonu kada bi njihov promjer na karti bio ovoliko puta veći od duljine cijevi na ovom percentilu svih duljina cijevi u mreži. Nakon te točke na karti čvorovi, cijevi i drugi simboli smanjuju se na zaslonu kako umanjujete prikaz. Rezervoari i spremnici su iznimka i zadržavaju veličinu na zaslonu pri svakom zumiranju.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Neprozirnost simbola (0 do 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Neprozirnost pozadinske slike (0 do 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Stil podloge karte';
$ec_lang['lpn_basemap_style_normal']='Uobičajen';
$ec_lang['lpn_basemap_style_muted']='Prigušen';
$ec_lang['lpn_basemap_style_faded']='Izblijedio';
$ec_lang['lpn_basemap_style_grayscale']='Sivi tonovi';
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
$ec_lang['lpn_settings_legend_position']='Položaj legende oznaka';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Bez';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Isključeno';
$ec_lang['lpn_settings_legend_top_left']='Gore lijevo';
$ec_lang['lpn_settings_legend_top_right']='Gore desno';
$ec_lang['lpn_settings_legend_middle_left']='Sredina lijevo';
$ec_lang['lpn_settings_legend_middle_right']='Sredina desno';
$ec_lang['lpn_settings_legend_bottom_left']='Dolje lijevo';
$ec_lang['lpn_settings_legend_bottom_right']='Dolje desno';
$ec_lang['lpn_settings_color_node_field']='Boja čvora';
$ec_lang['lpn_settings_color_link_field']='Boja cijevi';
$ec_lang['lpn_settings_color_ramp']='Shema boja';
$ec_lang['lpn_settings_color_credits']='Zasluge';
$ec_lang['lpn_color_ramp_epanet']='Plava do crvena (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Ljubičasta do žuta (lakše razlikovati jednu boju od druge)';
$ec_lang['lpn_color_ramp_gray']='Svijetlo do tamno siva';
$ec_lang['lpn_settings_color_reverse']='Obrni redoslijed boja';
$ec_lang['lpn_color_none']='Bez boje';
$ec_lang['lpn_settings_color_key_position']='Položaj legende boja';
$ec_lang['lpn_settings_color_breaks']='Granice raspona boja';
$ec_lang['lpn_settings_color_equal_intervals']='Jednaki razmaci';
$ec_lang['lpn_settings_color_equal_counts']='Jednak broj';
$ec_lang['lpn_settings_color_no_values']='Još nema vrijednosti za rad. Prvo riješite mrežu.';
$ec_lang['lpn_confirm_restore_defaults']='Vratiti sve postavke (prefikse ID-a, početne vrijednosti, postavke rješavača, izgled karte, položaj legende i vidljive oznake) na izvorne vrijednosti? Mreža se ne mijenja. Postavke pripadaju otvorenom projektu, pa drugi projekti nisu zahvaćeni.';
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
$ec_lang['lpn_settings_wipe_btn']='Počni iznova';
$ec_lang['lpn_confirm_wipe']='Započeti iznova i izbrisati SVE spremljeno za ovu stranicu: svaki projekt, svaku pozadinsku sliku, sve postavke i vaš odabir jedinica? Stranica se ponovno učitava točno onako kako bi je vidio potpuno novi posjetitelj. Ovo se ne može poništiti.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Kopirajte ovu poveznicu:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Vrijeme';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Ukupno vrijeme rada';
$ec_lang['lpn_time_hyd_step']='Hidraulički vremenski korak';
$ec_lang['lpn_time_pattern_step']='Vremenski korak obrasca potražnje';
$ec_lang['lpn_time_pattern_start']='Početno vrijeme obrasca potražnje';
$ec_lang['lpn_time_report_step']='Vremenski korak izvješća';
$ec_lang['lpn_time_report_start']='Početno vrijeme izvješća';
$ec_lang['lpn_time_clock_start']='Vrijeme na satu na početku';
$ec_lang['lpn_time_statistic']='Statistika';
$ec_lang['lpn_time_stat_none']='Nema';
$ec_lang['lpn_time_stat_averaged']='Prosj.';
$ec_lang['lpn_time_stat_minimum']='Min.';
$ec_lang['lpn_time_stat_maximum']='Maks.';
$ec_lang['lpn_time_stat_range']='Raspon';
$ec_lang['lpn_time_clock_day']='Dan {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Upišite vrijeme kao sate i minute, na primjer 2:30. Obični broj znači sate, pa 8 znači osam sati. Pola sata je 0:30.';
$ec_lang['lpn_time_running']='Izvođenje simulacije produljenog razdoblja.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Preuzimanje EPANET rješavača nije uspjelo. Ponovno učitajte stranicu da pokušate opet; moguće ga blokira vatrozid, proxy ili dodatak preglednika.';
$ec_lang['lpn_time_engine_start_failed']='Preglednik je odbio pokrenuti EPANET rješavač. WebAssembly je možda isključen sigurnosnom postavkom ili dodatkom.';
$ec_lang['lpn_time_engine_run_failed']='EPANET pokretanje nije uspjelo. To je greška na ovoj stranici; upotrijebite vezu {wrong} da je prijavite.';
$ec_lang['lpn_time_slider']='Proteklo vrijeme simulacije';
$ec_lang['lpn_time_no_period']='Ovaj projekt nema postavljen izračun kroz vrijeme, pa postoji samo jedan trenutak za prikaz. Postavite Ukupno vrijeme rada u Postavke, Izračun, Vrijeme da izračunate mrežu kroz vrijeme.';
$ec_lang['lpn_time_first']='Idi na početak';
$ec_lang['lpn_time_prev']='Korak natrag';
$ec_lang['lpn_time_play']='Reproduciraj';
$ec_lang['lpn_time_play_tip']='Reproduciraj animaciju';
$ec_lang['lpn_time_pause_tip']='Pauziraj animaciju';
$ec_lang['lpn_time_pause']='Pauziraj';
$ec_lang['lpn_time_next']='Korak naprijed';
$ec_lang['lpn_time_last']='Idi na kraj';
$ec_lang['lpn_time_tank']='Spremnik';
$ec_lang['lpn_time_level']='Razina vode';
$ec_lang['lpn_time_run']='Izračunaj';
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
$ec_lang['lpn_time_run_done']='Pokretanje je završeno. Vremena izvještavanja: {frames}. Utrošeno vrijeme: {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Više ne prikazuj ovaj okvir';
$ec_lang['lpn_settings_runbox']='Prikaži okvir napretka izvođenja';
$ec_lang['lpn_settings_runbox_tip']='Okvir koji izvještava o napretku i ishodu pokretanja. Kada je isključen, dovršeno pokretanje umjesto toga isto navodi u statusnom retku nekoliko sekundi. Ovo je postavka za ovaj preglednik, a ne za projekt.';
$ec_lang['lpn_time_run_failed']='Pokretanje nije završeno, pa nema rezultata za kasnija vremena.';
$ec_lang['lpn_time_run_report']='Pokretanje: izvještaj';
$ec_lang['lpn_time_run_report_copied']='Kopirano';
$ec_lang['lpn_time_run_report_tip']='Izvještaj koji je EPANET napisao o posljednjem pokretanju, doslovno: je li konvergiralo i sva upozorenja. Tekst proizvodi EPANET rješavač, a ne ova stranica.';

$ec_lang['lpn_time_speed']='Brzina';
$ec_lang['lpn_time_speed_tip']='Brzina reprodukcije';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Pretraži postavke';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Unesite jednu ili više riječi da vidite postavke koje spominju sve njih.';
$ec_lang['lpn_settings_no_match']='Nijedna postavka ne spominje tu riječ.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Širina popisa odjeljka Postavke';
$ec_lang['lpn_rpane_empty']='Ovdje još ništa nije usidreno. Sve što pripada cijelom projektu nalazi se u Postavkama.';
$ec_lang['lpn_time_settings_open']='Postavke vremena';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Vizualizacija';
$ec_lang['lpn_settings_sec_assets']='Elementi';
$ec_lang['lpn_settings_sec_calculation']='Izračun';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Korisnik';
$ec_lang['lpn_labels_customer_note']='Oznaka korisnika prikazuje ovdje odabrane vrijednosti. Crta se u istoj veličini teksta kao i svaka druga oznaka na karti.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Oznake korisnika crtaju se samo dok je prikaz karte ove širine ili uži. Ostavite okvir prazan da se crtaju pri svakom zumiranju. Unesite 0 da se oznaka korisnika nikada ne crta, pri bilo kojem zumiranju. Nema učinka ako je veće od slične postavke za sve oznake.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Koristi trenutačni prikaz';
$ec_lang['lpn_settings_page']='Stranica';
$ec_lang['lpn_saved_project']='Spremljeno s projektom';
$ec_lang['lpn_saved_browser']='Spremljeno u ovom pregledniku';
$ec_lang['lpn_saved_session']='Nije spremljeno';
$ec_lang['lpn_settings_hydraulics']='Hidraulika';
$ec_lang['lpn_settings_quality']='Kvaliteta vode';
$ec_lang['lpn_settings_quality_track']='Parametar kvalitete';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Odaberite što pokretanje treba pratiti kroz cijevi: koliko je dugo voda u sustavu, odakle je došla, ili kemikaliju koja reagira dok putuje. Samo kemikalija zahtijeva koeficijente.';
$ec_lang['lpn_settings_quality_source']='Čvor praćenja';
$ec_lang['lpn_settings_quality_source_tip']='Čvor čija se voda prati. Svaki drugi čvor tada prikazuje udio svoje vode koji potječe iz tog čvora.';
$ec_lang['lpn_quality_none']='Ništa';
$ec_lang['lpn_quality_trace']='Praćenje izvora';
$ec_lang['lpn_quality_chemical']='Kemikalija koja reagira';
$ec_lang['lpn_quality_needs_run']='Kvaliteta vode nosi se kroz cijevi dok voda putuje, pa je potreban izračun kroz vrijeme: EPANET rješavač i ukupno vrijeme rada. Postavite Ukupno vrijeme rada pod Vrijeme, zatim pritisnite gumb Pokreni.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Kemikalija i jedinice';
$ec_lang['lpn_quality_chemical_name_tip']='Kemikalija koja se prati, na primjer klor. Ostavite prazno da se koristi zadana oznaka EPANET-a, Chemical. Prikazuje se u izvještajima, ali se ne koristi u proračunima.';
$ec_lang['lpn_quality_mass_units']='Jedinice mase';
$ec_lang['lpn_quality_mass_units_tip']='Dio unosa kvalitete koji čine jedinice, od dva EPANET-ova izbora.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Tolerancija kakvoće';
$ec_lang['lpn_quality_tolerance_tip']='Razlika koncentracije ispod koje EPANET dvije susjedne količine vode tretira kao jednu. Prazno koristi EPANET-ovu zadanu vrijednost 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Koncentracija {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Prosječna koncentracija {chemical}';
$ec_lang['lpn_quality_initial']='Početna kvaliteta';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Količina kemikalije na ovom čvoru kada pokretanje počne. Rezervoar zadržava ovu vrijednost tijekom cijelog pokretanja, što je uobičajeni način navođenja rezidualne koncentracije na izlazu iz postrojenja za obradu vode. Prazno znači 0.';
$ec_lang['lpn_result_concentration']='Koncentracija';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Količina kemikalije preostala u ovoj točki nakon transporta i reakcije. Jedinice su one unesene uz naziv kemikalije pod Postavke, Proračun, Kvaliteta vode.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Vrsta izvora';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Kakvu dozu ovaj čvor dodaje vodi koja kroz njega prolazi. Koncentracija tretira vodu koja ovdje ulazi u mrežu kao da dolazi s vrijednosti Kvaliteta izvora. Maseni pojačivač dodaje masu kemikalije svake minute, bez obzira na protok. Pojačivač na zadanu vrijednost podiže koncentraciju koja izlazi iz ovog čvora na vrijednost Kvaliteta izvora i ne dalje. Pojačivač razmjeran protoku dodaje vrijednost Kvaliteta izvora onome što je već u vodi.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Ništa';
$ec_lang['lpn_source_type_concen']='Koncentracija';
$ec_lang['lpn_source_type_mass']='Maseni pojačivač';
$ec_lang['lpn_source_type_setpoint']='Pojačivač na zadanu vrijednost';
$ec_lang['lpn_source_type_flowpaced']='Pojačivač razmjeran protoku';
$ec_lang['lpn_source_quality']='Kvaliteta izvora';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Jačina doze. Za sve vrste osim masenog pojačivača to je koncentracija, u jedinicama navedenim uz kemikaliju pod Postavke, Proračun, Kvaliteta vode; za maseni pojačivač to je maseni protok po minuti. Prazno znači da nema izvora kemikalije, funkcionalno jednako 0.';
$ec_lang['lpn_source_pattern']='Obrazac izvora';
$ec_lang['lpn_source_pattern_tip']='Vremenski obrazac koji tijekom pokretanja mijenja jačinu doze, za doziranje koje nije stalno. Bez obrasca doza je jednaka u svakom koraku.';
$ec_lang['lpn_mixing_model']='Model miješanja';
$ec_lang['lpn_mixing_model_tip']='Model miješanja vode koja je već u ovom spremniku s dotokom. Potpuno miješanje trenutno miješa sav dotok s cijelim volumenom spremnika. Dvokomorno miješanje najprije puni ulaznu zonu, a preljev prosljeđuje u glavnu zonu. FIFO klipni tok ispušta vodu redoslijedom kojim je stigla. LIFO klipni tok slaže je u slojeve, pa je posljednja voda koja je ušla prva koja izlazi. Izbor utječe na starost vode i rezidual, a ne na tlak ili protok.';
$ec_lang['lpn_mixing_mixed']='Potpuno miješanje';
$ec_lang['lpn_mixing_2comp']='Dvokomorno miješanje';
$ec_lang['lpn_mixing_fifo']='FIFO klipni protok';
$ec_lang['lpn_mixing_lifo']='LIFO klipni protok';
$ec_lang['lpn_mixing_fraction']='Udio miješanja';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='Udio volumena spremnika koji zauzima ulazna zona, između 0 i 1. Koristi ga samo dvokomorno miješanje. Ostavite prazno i cijeli spremnik je ulazna zona, što EPANET pretpostavlja.';
$ec_lang['lpn_reaction_bulk']='Koeficijent reakcije u tekućini';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Reakcija u masi vode (vidi EPANET Help), koristi se za svaku cijev i spremnik bez pojedinačnog koeficijenta. Negativan broj razgrađuje kemikaliju, a pozitivan je povećava. Prazno znači da nema reakcije u masi.';
$ec_lang['lpn_reaction_wall']='Koeficijent reakcije na stijenci';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Reakcija na stijenci cijevi, koja se koristi za svaku cijev koja nema vlastitu. Negativan broj razgrađuje kemikaliju. Reakcija je prvog reda osim ako uvezena EPANET datoteka ne navodi drugi red, pa je koeficijent duljina po danu, zapisana u jedinici duljine projekta. Prazan okvir znači da nema reakcije na stijenci.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Samo za ovu cijev. Ostavite prazno i cijev koristi koeficijent postavljen za cijelu mrežu pod Postavke, Kvaliteta vode.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Reakcija u vodi u ovom spremniku, kao brzina u 1/dan. Negativan broj razgrađuje kemikaliju, a pozitivan je povećava. Voda stoji u spremniku mnogo dulje nego u bilo kojoj cijevi, pa se ovdje često gubi rezidual. Prazno znači da se koristi koeficijent reakcije u masi vode postavljen za cijelu mrežu pod Postavke, Proračun, Kvaliteta vode.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Reakcija u tekućini';
$ec_lang['lpn_reaction_wall_short']='Reakcija na stijenci';
$ec_lang['lpn_reaction_tank_short']='Reakcija';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/dan';
$ec_lang['lpn_reaction_day']='dan';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Red reakcije u masi';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='Eksponent na koji se podiže koncentracija za reakciju u masi vode. Dopušten je bilo koji realni broj. 1 je zadana vrijednost i koristi se za većinu modeliranja raspada klora. 0 čini brzinu neovisnom o količini prisutne tvari.';
$ec_lang['lpn_reaction_order_tank']='Red reakcije u spremniku';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='Eksponent na koji se podiže koncentracija za reakciju u vodi u spremniku, odvojen od reda reakcije u masi vode, pa spremnik može reagirati po drugom redu od cijevi. Dopušten je bilo koji realan broj, a zadano je 1. EPANET ga navodi kao ORDER TANK u datoteci i nema unos za njega u EPANET sučelju.';
$ec_lang['lpn_reaction_order_wall']='Red reakcije na stijenci';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 znači da reakcija na stijenci nastupa prema zadanom koeficijentu (koeficijentima). 0 znači da ne nastupa. Ovo je prekidač uklj./isklj. Zadana vrijednost je 1.';
$ec_lang['lpn_reaction_order_zero']='0, nulti red';
$ec_lang['lpn_reaction_order_first']='1, prvi red';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Granični potencijal';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Koncentracija kojoj se kemikalija približava umjesto da se raspada do nule ili raste bez kraja. Reakcija usporava kako joj se voda približava i ondje se zaustavlja. Koristite dosljedne jedinice. Nema ograničenja ako je prazno.';
$ec_lang['lpn_reaction_rough_corr']='Korelacija s hrapavošću';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Faktor koji povezuje koeficijent reakcije na stijenci s hrapavošću svake cijevi, pa hrapavija cijev reagira brže. Kada je postavljen, koeficijent stijenke izračunava se za svaku cijev iz njezine hrapavosti, a jedinstveni koeficijent stijenke iznad ne koristi se. Ne koristi se ako je prazno.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Ova stranica ne nudi vlastiti koeficijent reakcije. Ne postoji standardni test za njega, a objavljene vrijednosti s terena za istu vrstu vode razlikuju se i za faktor deset, pa bi broj ponuđen ovdje bio shvaćen kao preporuka. Unesite onaj koji ste izmjerili ili onaj koji možete navesti kao izvor, ili ostavite okvire praznima za kemikaliju koja ne reagira.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Energija';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Izvještaji';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Pokretanje';
$ec_lang['lpn_energy_title']='Pumpe: izvještaj o energiji';
$ec_lang['lpn_energy_menu']='Energija pumpi';
$ec_lang['lpn_energy_efficiency']='Učinkovitost pumpe (postotak)';
$ec_lang['lpn_energy_efficiency_tip']='Ukupna učinkovitost (od električne energije do vode) koja se koristi za svaku pumpu bez krivulje učinkovitosti. EPANET koristi 75 posto kada vrijednost nije navedena.';
$ec_lang['lpn_energy_price']='Cijena energije';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Trošak jednog kilovatsata. Vrijedi za svaku pumpu bez zasebne cijene. Prazno znači 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Trošak jednog kilovatsata na ovoj pumpi. Prazno znači da se koristi cijena postavljena za cijelu mrežu pod Postavke, Energija.';
$ec_lang['lpn_energy_price_pattern']='Obrazac cijene';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Obrazac koji množi cijenu u svakom koraku obrasca, čime se navodi izvanvršna (jeftinija) tarifa. Ostavite prazno za jednu cijenu tijekom cijelog pokretanja.';
$ec_lang['lpn_energy_demand_charge']='Naknada za vršnu snagu';
$ec_lang['lpn_energy_demand_charge_tip']='Po kW, za vršno opterećenje koje zahtijevaju pumpe';
$ec_lang['lpn_energy_currency']='Valuta';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Tekst ispisan uz svaku vrijednost troška. Samo je oznaka; upotrijebite jednu valutu u cijelosti.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Ova stranica ne nudi vlastitu cijenu energije. Cijena energije ovisi o komunalnom poduzeću, državi, dobu dana i godini, pa bi broj ponuđen ovdje bio shvaćen kao preporuka. Unesite cijenu iz svoje vlastite tarife.';
$ec_lang['lpn_energy_needs_run']='Energija pumpi je snaga integrirana kroz pokretanje, pa je potreban izračun kroz vrijeme: EPANET rješavač i ukupno vrijeme rada. Postavite Ukupno vrijeme rada u Postavke, Izračun, Vrijeme, pritisnite gumb Pokreni, zatim otvorite Voda, Izvještaji, Energija pumpi.';
$ec_lang['lpn_energy_no_pumps']='Ova mreža nema pumpi, pa nema ništa što troši snagu.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Usporedba scenarija';
$ec_lang['lpn_scncmp_menu_tip']='Tablica scenarija s brojem zamjena, najnižim tlakom i najvećom brzinom svakog od njih te tablica rezultata po elementu koja se može kopirati u proračunsku tablicu';
$ec_lang['lpn_scncmp_running']='Rješavanje svakog scenarija…';
$ec_lang['lpn_scncmp_empty']='Ništa još nije nacrtano, pa nema što riješiti.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Najveća brzina';
$ec_lang['lpn_scncmp_same']='Jednako u svakom scenariju';
$ec_lang['lpn_scncmp_period_note']='Gdje scenarij ima ukupno vrijeme rada, njegov najniži tlak i najveća brzina su ekstremi cijele mreže, u prikazanom trenutku.';
$ec_lang['lpn_scncmp_current']='(trenutačno otvoren)';
$ec_lang['lpn_scncmp_note']='Svaki scenarij rješava se iz kopije crteža. Ništa se ovdje ne mijenja u projektu, a scenarij u kojem radite ostaje kakav je bio.';
$ec_lang['lpn_energy_over']='Za izračun kroz vrijeme od {time}';
$ec_lang['lpn_energy_col_pump']='Pumpa';
$ec_lang['lpn_energy_col_running']='% pokretanja';
$ec_lang['lpn_energy_col_effic']='Učink.';
$ec_lang['lpn_energy_col_avg_kw']='Prosj. kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='Prosječna snaga korištena dok je ova pumpa radila. Ne prosječi se kroz razdoblja mirovanja, pa pumpa koja je mirovala veći dio izračuna kroz vrijeme i dalje prijavljuje snagu koju je trošila dok je radila.';
$ec_lang['lpn_energy_col_peak_kw']='Vršni kW';
$ec_lang['lpn_energy_col_cost']='Trošak';
$ec_lang['lpn_energy_total_kwh']='Utrošena energija';
$ec_lang['lpn_energy_total_energy_cost']='Trošak energije';
$ec_lang['lpn_energy_peak_kw']='Vršna potrošnja snage';
$ec_lang['lpn_energy_total_demand_charge']='Trošak vršne snage';
$ec_lang['lpn_energy_total_cost']='Ukupni trošak';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Promjene stanja';
$ec_lang['lpn_reports_status_tip']='Kronološka tablica promjena stanja očitanih iz EPANET vremenskih koraka posljednje simulacije produljenog razdoblja: pumpe i ventili koji se otvaraju ili zatvaraju, spremnici koji se pune, prazne, prepune ili presuše te koraci koji nisu potpuno konvergirali.';
$ec_lang['lpn_status_title']='Promjene stanja';
$ec_lang['lpn_status_needs_run']='Izvještaj o stanju navodi što se promijenilo tijekom simulacije produljenog razdoblja. Postavite Ukupno vrijeme rada u Postavke, Proračun, Vrijeme, pritisnite Pokreni, zatim otvorite Voda, Izvještaji, Promjene stanja.';
$ec_lang['lpn_status_empty']='Ništa nije promijenilo stanje tijekom ovog pokretanja.';
$ec_lang['lpn_status_col_event']='Događaj';
$ec_lang['lpn_status_opened']='{type} {id}: sada otvoreno';
$ec_lang['lpn_status_closed']='{type} {id}: sada zatvoreno';
$ec_lang['lpn_status_filling']='{type} {id}: sada se puni';
$ec_lang['lpn_status_emptying']='{type} {id}: sada se prazni';
$ec_lang['lpn_status_full']='{type} {id}: sada puno';
$ec_lang['lpn_status_dry']='{type} {id}: sada prazno';
$ec_lang['lpn_status_no_converge']='Hidrauličko rješenje u ovom koraku nije potpuno konvergiralo; prikazani brojevi njegova su posljednja iteracija.';
$ec_lang['lpn_status_note']='Čita se iz istog pokretanja proširenog razdoblja kao ploča Tablice i Puni izvještaj. Navedena je samo promjena, ne svaki korak.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Puni';
$ec_lang['lpn_reports_full_tip']='Tablica svih čvorova i vodova u svakom vremenskom koraku izvještavanja posljednjeg pokretanja';
$ec_lang['lpn_full_title']='Izvještaj: puni';
$ec_lang['lpn_full_needs_run']='Puni izvještaj navodi svaki čvor i svaki vod u svakom vremenskom koraku izvještavanja. Pritisnite Izračunaj, zatim otvorite Voda, Izvještaji, Puni.';
$ec_lang['lpn_full_note']='Jedan redak po čvoru ili vodu po vremenskom koraku izvještavanja, u jedinicama prikazanim na ploči Tablice. Ćelija je prazna ondje gdje čvor ili vod nema takvu veličinu. Preuzimanje, kopiranje ili ispis obuhvaća svaki vremenski korak; tablica ispod prikazuje jedan po jedan.';
$ec_lang['lpn_full_step_label']='Vremenski korak';
$ec_lang['lpn_full_download_csv']='Preuzmi CSV';
$ec_lang['lpn_full_print']='Ispiši izvještaj';
$ec_lang['lpn_full_col_time']='Vrijeme (hr)';
$ec_lang['lpn_full_col_type']='Vrsta';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Koncentracija';
$ec_lang['lpn_quality_named_concentration_short']='Koncentracija {chemical}';
$ec_lang['lpn_full_row_count']='Retci ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Kalibracija';
$ec_lang['lpn_reports_calib_tip']='Usporedite izmjerene terenske podatke iz datoteke kalibracije s posljednjim pokretanjem: statistika, dijagram korelacije i usporedbe srednjih vrijednosti.';
$ec_lang['lpn_calib_title']='Kalibracija: izvještaj';
$ec_lang['lpn_calib_param']='Parametar';
$ec_lang['lpn_calib_param_tip']='Veličina koju mjeri datoteka kalibracije. Za svaki parametar drži se jedna datoteka.';
$ec_lang['lpn_calib_load']='Učitaj datoteku kalibracije…';
$ec_lang['lpn_calib_load_tip']='Tekstualna datoteka s ID-om lokacije, vremenom i izmjerenom vrijednošću u svakom retku. Vrijeme se mjeri od početka simulacije, u decimalnim satima ili satima:minutama. Točka sa zarezom započinje komentar. Redak samo s vremenom i vrijednošću pripada lokaciji iznad njega.';
$ec_lang['lpn_calib_none']='Za ovaj parametar nije učitana datoteka kalibracije.';
$ec_lang['lpn_calib_session']='Datoteka kalibracije drži se samo za ovu sesiju. Ne sprema se s projektom niti na ovom uređaju.';
$ec_lang['lpn_calib_file']='{file}: mjerenja ({n}) na lokacijama ({m}).';
$ec_lang['lpn_calib_units']='Vrijednosti iz datoteke čitaju se u jedinicama ovog projekta: {unit}.';
$ec_lang['lpn_calib_missing']='Navedeno u datoteci, a nije u ovoj mreži: {ids}.';
$ec_lang['lpn_calib_missing_count']='Preskočena mjerenja čija lokacija nije u ovoj mreži: {n}.';
$ec_lang['lpn_calib_bad_lines']='Retci koji se nisu mogli pročitati, preskočeni: {lines}';
$ec_lang['lpn_calib_outside']='Preskočena mjerenja izvan vremena koja je ovo pokretanje izvijestilo: {n}.';
$ec_lang['lpn_calib_no_value']='Preskočena mjerenja bez izračunate vrijednosti u njihovo vrijeme: {n}.';
$ec_lang['lpn_calib_single']='Ovo je pokretanje s jednim razdobljem, pa se svako mjerenje uspoređuje s njegovim jedinim rezultatom, bez obzira na vrijeme iz datoteke.';
$ec_lang['lpn_calib_needs_run']='Još nema rezultata za usporedbu. Izvještaj se popunjava kad se mreža izračuna.';
$ec_lang['lpn_calib_no_pairs']='Nijedno mjerenje nije se moglo usporediti, pa nema što crtati.';
$ec_lang['lpn_calib_tab_stats']='Statistika';
$ec_lang['lpn_calib_tab_corr']='Dijagram korelacije';
$ec_lang['lpn_calib_tab_means']='Usporedbe srednjih vrijednosti';
$ec_lang['lpn_calib_col_location']='Lokacija';
$ec_lang['lpn_calib_col_n']='Br. opaž.';
$ec_lang['lpn_calib_col_obs_mean']='Opažena srednja vr.';
$ec_lang['lpn_calib_col_sim_mean']='Izračunata srednja vr.';
$ec_lang['lpn_calib_col_mean_err']='Srednja pogreška';
$ec_lang['lpn_calib_col_mean_err_tip']='Srednja vrijednost apsolutnih razlika između svake opažene vrijednosti i izračunate vrijednosti u isto vrijeme.';
$ec_lang['lpn_calib_col_rms_err']='RMS pogreška';
$ec_lang['lpn_calib_col_rms_err_tip']='Korijen srednje kvadratne pogreške: drugi korijen srednje vrijednosti kvadrata razlika između opaženih i izračunatih vrijednosti.';
$ec_lang['lpn_calib_network']='Mreža';
$ec_lang['lpn_calib_corr_means']='Korelacija između srednjih vrijednosti: {r}';
$ec_lang['lpn_calib_corr_none']='Korelacija između srednjih vrijednosti: potrebne su najmanje dvije lokacije čije se srednje vrijednosti razlikuju.';
$ec_lang['lpn_calib_axis_obs']='Opaženo: {q}';
$ec_lang['lpn_calib_axis_sim']='Izračunato: {q}';
$ec_lang['lpn_calib_observed']='Opaženo';
$ec_lang['lpn_calib_computed']='Izračunato';
$ec_lang['lpn_calib_point']='{id}, {time}: opaženo {o}, izračunato {s}';
$ec_lang['lpn_calib_corr_note']='Svaka točka je jedno mjerenje. Što su točke bliže dijagonalnoj liniji, to se izračunate vrijednosti bolje podudaraju s opaženima.';
$ec_lang['lpn_calib_ts_point']='Izmjereno na {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Prstenovi su izmjerene vrijednosti iz datoteke kalibracije.';
$ec_lang['lpn_energy_no_price']='Nije navedena cijena energije, pa je svaki trošak ovdje nula. Postavite je pod Postavke, Energija.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Ova mreža navodi cijenu nula, pa je svaki trošak ovdje nula. Promijenite je pod Postavke, Energija.';
$ec_lang['lpn_energy_curve_note']='Ove pumpe pozivaju krivulju učinkovitosti bez točaka: {ids}. Radile su s učinkovitosti postavljenom za cijelu mrežu.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Izostavi';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Čvor i vod';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Jednaki razmaci';
$ec_lang['lpn_color_mode_quantile']='Kvantil (jednak broj)';
$ec_lang['lpn_color_mode_jenks']='Prirodne granice (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Standardna devijacija';
$ec_lang['lpn_color_mode_pretty']='Zaokruženo';
$ec_lang['lpn_color_mode_log']='Logaritamski';
$ec_lang['lpn_color_mode_manual']='Ručno';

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
$ec_lang['lpn_library_menu']='Knjižnice';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Obrasci';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Obrazac je popis množitelja koji se ponavlja. Svaki vrijedi za jedan vremenski korak obrasca, pa 24 broja s korakom od jednog sata čine dan koji se ponavlja. Potražnja od 10, s množiteljem 1,5, u tom je trenutku 15.';
$ec_lang['lpn_library_curves']='Krivulje';
$ec_lang['lpn_library_curves_tip']='Tlačna visina ili učinkovitost pumpe prema protoku, gubitak ventila prema protoku ili volumen spremnika prema dubini';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Krivulje su pridružene pumpama i ventilima. Za krivulju tlačne visine pumpe pokretanje koristi krivulju prilagođenu kroz točke, kako je prikazano; za svaku drugu vrstu točke se povezuju ravnim linijama, kako je prikazano.';
$ec_lang['lpn_library_curve_add']='Dodaj krivulju';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Vrsta krivulje';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Jednadžba';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='Krivulja prilagođena kroz točke, i linija nacrtana na grafu ispod. Izračunava se iznova svaki put kada se prikaže i nikada se ne sprema, a njezini brojevi su u jedinicama koje prikazuje tablica iznad. Ugrađeni rješavač radi s ovom jednadžbom; EPANET rješavač čita same točke.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Odaberite jedan ili dva stupca u proračunskoj tablici, kopirajte ih i zalijepite u prvu ciljnu ćeliju. Retci se dodaju prema potrebi. Mogu se zalijepiti i retci kopirani izravno iz EPANET datoteke, uključujući naziv krivulje.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Ukloni ovu točku';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Kopiraj točke';
$ec_lang['lpn_library_curve_copy_tip']='Kopirajte svaku točku kao dva stupca, spremna za lijepljenje u proračunsku tablicu.';
$ec_lang['lpn_library_curve_copy_manual']='Kopiraj ove točke';
$ec_lang['lpn_library_curve_used_by']='Elementi koji koriste ovu krivulju';
$ec_lang['lpn_library_curve_unused']='Ništa ne koristi ovu krivulju.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Ovu krivulju koriste elementi ({count}): {ids}. Najprije im dodijelite drugu krivulju, zatim izbrišite ovu.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Vrste cijevi';
$ec_lang['lpn_library_pipetypes_tip']='Vrsta cijevi je definicija na koju se više cijevi može pozvati za svoj promjer, hrapavost i koeficijente reakcije. Uređivanje definicije uređuje svaku cijev koja je koristi.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Svaki projekt ima zasebnu knjižnicu vrsta cijevi. Svojstva u definiciji vrste cijevi mogu ostati prazna; primjerice, vrsta cijevi može navesti hrapavost, a ne promjer. Vrste cijevi dodjeljuju se cijevima u svojstvima cijevi. Uređivanje definicije ovdje mijenja svaku cijev koja se na nju poziva.';
$ec_lang['lpn_library_pipetype_add']='Dodaj vrstu cijevi';
$ec_lang['lpn_library_pipetype_blank_tip']='Prazna svojstva u definiciji vrste cijevi ostaju za pojedinačni unos za svaku cijev.';
$ec_lang['lpn_library_pipetype_used_by']='Cijevi koje koriste ovu vrstu';
$ec_lang['lpn_library_pipetype_unused']='Ništa ne koristi ovu vrstu cijevi.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Ovu vrstu cijevi koriste cijevi ({count}): {ids}. Odvojite je od njih prije brisanja.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Vrsta cijevi';
$ec_lang['lpn_field_pipetype_tip']='Vrsta cijevi iz knjižnice projekta koju ova cijev koristi. Svojstva uključena u vrstu cijevi ovdje su onemogućena za uređivanje. Odvojite vrstu cijevi da omogućite uređivanje ovdje.';
$ec_lang['lpn_pipetype_none']='Nije odabrana vrsta cijevi';
$ec_lang['lpn_pipetype_detach']='Odvoji od vrste cijevi';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Kopirajte vrijednosti koje ova cijev čita iz svoje vrste u samu cijev i prestanite koristiti vrstu. Vrijednosti cijevi se sada ne mijenjaju, a od sada se ove vrijednosti uređuju ovdje.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Armature';
$ec_lang['lpn_library_fittings_tip']='Armature s koeficijentima lokalnog gubitka grupirane u popise';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Svaki projekt ima zasebnu knjižnicu armatura. Popis armatura sadrži armature s količinom za svaku i zbraja se u jedan koeficijent lokalnog gubitka. Na popis se mogu pozivati i cijevi i vrste cijevi.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='Ovdje ponuđene armature su trinaest iz Tablice 3.3 korisničkog priručnika EPANET 2.2. Odabirom jedne njezin se koeficijent kopira u redak, gdje se može promijeniti. Koeficijent ovisi o veličini i proizvođaču armature, pa tablicu tretirajte kao polazište, a ne kao konačne vrijednosti.';
$ec_lang['lpn_library_fittings_add']='Dodaj popis armatura';
$ec_lang['lpn_library_fittings_used_by']='Cijevi koje koriste ovaj popis armatura';
$ec_lang['lpn_library_fittings_unused']='Ništa ne koristi ovaj popis armatura.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Ovaj popis armatura koriste cijevi ({count}): {ids}. Odvojite ga od njih prije brisanja.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Knjižnice…';
$ec_lang['lpn_library_import_tip']='Odaberite drugu projektnu datoteku i kopirajte cijele knjižnice iz nje u ovaj projekt. Sve čiji je naziv ovdje već zauzet preskače se i navodi, tako da se ništa što već imate ne mijenja.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Odaberite što kopirati iz {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Svaka knjižnica koju označite kopira se u cijelosti. Izbrišite naknadno ono što ne želite, na isti način na koji brišete bilo koji drugi unos.';
$ec_lang['lpn_library_import_go']='Uvezi';
$ec_lang['lpn_library_import_no_libraries']='Ta projektna datoteka nema knjižnica za kopiranje.';
$ec_lang['lpn_library_import_heading']='Uvezeno iz {file}';
$ec_lang['lpn_library_import_added']='Kopirano: {names}';
$ec_lang['lpn_library_import_conflict']='Preskočeno, jer ovaj projekt već ima jedan s istim nazivom: {names}. Ništa ovdje nije promijenjeno. Preimenujte jedan od njih i ponovno uvezite ako želite oba.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Ta projektna datoteka nema ništa od ovoga za kopiranje.';
$ec_lang['lpn_library_import_curve_shape']='Ove krivulje uvezene su točno onako kako su zapisane u datoteci, a pokretanje ne može koristiti nijednu dok joj prvi stupac ne raste od svake točke do sljedeće: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Ove vrste cijevi upućuju na popis armatura koji ovaj projekt nema: {names}. Uvezite knjižnicu armatura iz iste datoteke da razriješite ove reference.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Upozorenje: Jedinice se ne podudaraju. Bit će uvezeno kako jest. Ne preporučuje se.';
$ec_lang['lpn_library_import_units_line']='{name}: ovaj projekt prikazuje {mine}, datoteka prikazuje {theirs}.';
$ec_lang['lpn_fitting_qty']='Količina';
$ec_lang['lpn_fitting_name']='Armatura';
$ec_lang['lpn_fitting_k']='Koeficijent';
$ec_lang['lpn_fitting_add']='Dodaj armaturu';
$ec_lang['lpn_fitting_remove']='Ukloni';
$ec_lang['lpn_fitting_total']='Ukupni koeficijent lokalnog (mjesnog) gubitka, k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Popis armatura';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Popis armature iz knjižnice projekta. Njegove količine i koeficijenti zbrajaju se u koeficijent lokalnog gubitka ove cijevi, a polje koeficijenta tada je samo za čitanje. Za izravan unos koeficijenta ostavite popis neodabranim.';
$ec_lang['lpn_fittings_none']='Nije odabran popis armatura';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Ventil s ravnim sjedištem, potpuno otvoren';
$ec_lang['lpn_fitting_angle']='Kutni ventil, potpuno otvoren';
$ec_lang['lpn_fitting_swingcheck']='Klapni nepovratni ventil, potpuno otvoren';
$ec_lang['lpn_fitting_gate']='Zasun, potpuno otvoren';
$ec_lang['lpn_fitting_elbow_short']='Koljeno malog radijusa';
$ec_lang['lpn_fitting_elbow_medium']='Koljeno srednjeg radijusa';
$ec_lang['lpn_fitting_elbow_long']='Koljeno velikog radijusa';
$ec_lang['lpn_fitting_elbow_45']='Koljeno 45 stupnjeva';
$ec_lang['lpn_fitting_return_bend']='Zatvoreno povratno koljeno';
$ec_lang['lpn_fitting_tee_run']='Standardni T-komad, protok kroz ravni dio';
$ec_lang['lpn_fitting_tee_branch']='Standardni T-komad, protok kroz odvojak';
$ec_lang['lpn_fitting_entrance']='Oštri ulaz';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Izlaz';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Druga armatura';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Izvezena EPANET datoteka brojčano je jednaka ovom projektu. No nema mjesta za sljedeće:';
$ec_lang['lpn_inp_export_flat_types']='Cijevi ovdje ({n}) upućuju na vrste cijevi ({t}). U datoteci svaka od tih cijevi nosi vlastitu kopiju brojeva, pa su rezultati isti. Datoteka ne može sadržavati samu vrstu cijevi, pa se veza između jedne definicije i svake cijevi koja je koristi bilježi samo u datoteci projekta.';
$ec_lang['lpn_inp_export_flat_coords']='EPANET datoteka sadrži jedan položaj za svaki čvor. Ovaj scenarij {n} njih postavlja negdje drugdje i to su položaji u datoteci. Svaki drugi scenarij čuva svoje položaje samo u datoteci projekta.';
$ec_lang['lpn_inp_export_flat_fittings']='EPANET datoteka ne može sadržavati popis koljena, ventila i T-komada iz vaše projektne datoteke. Koeficijent lokalnog gubitka cijevi ovdje ({n}) zbrojen je iz popisa armatura. Ukupan iznos ide u datoteku točno onakav kakav jest, tako da se u odgovorima ništa ne mijenja.';
$ec_lang['lpn_library_controls']='Kontrole';
$ec_lang['lpn_library_controls_tip']='Kontrola je jedna naredba koja otvara ili zatvara vod, ili mijenja njegovu postavku, prema razini vode u spremniku, tlaku u čvoru ili vremenu.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Dodaj obrazac';
$ec_lang['lpn_library_pattern_values']='Množitelji';
$ec_lang['lpn_library_pattern_values_tip']='Množitelji, odvojeni razmacima ili zarezima. Zalijepite stupac iz proračunske tablice ako ga imate. Popis se ponavlja onoliko dugo koliko traje pokretanje, pa ne mora pokrivati cijelo razdoblje.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Množitelji: {n}, razmaknuti {step}, obuhvaćaju {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Korak';
$ec_lang['lpn_library_pattern_none']='Bez obrasca';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Zadano';
$ec_lang['lpn_settings_default_pattern']='Zadani obrazac potražnje';
$ec_lang['lpn_settings_default_pattern_tip']='Svaki čvor bez obrasca koristi ovaj.';
$ec_lang['lpn_junction_pattern_unknown']='Nijedan obrazac u ovom projektu nema ID {id}, pa je čvor ostavljen kakav je bio.';
$ec_lang['lpn_settings_default_pattern_none']='Nema (konstantno)';
$ec_lang['lpn_demand_pattern_default']='(zadano: {id})';
$ec_lang['lpn_demand_pattern_constant']='(konstantno)';
$ec_lang['lpn_library_pattern_default_mark']='(zadano)';
$ec_lang['lpn_library_pattern_default_tip']='Zadani obrazac potražnje. Promijenite ga u Postavke, Zadani obrazac potražnje.';
$ec_lang['lpn_library_pattern_default_deleted_to']='Obrazac {id} bio je zadani obrazac potražnje. Čvorovi bez obrasca sada koriste obrazac {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='Obrazac {id} bio je zadani obrazac potražnje. Čvorovi bez obrasca sada koriste konstantnu potražnju.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Scenariji koji su ga također koristili kao zadani: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='Obrazac {id} bio je zadani obrazac potražnje u ovim scenarijima: {list}.';
$ec_lang['lpn_library_control_add']='Dodaj kontrolu';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Jednoretčano pravilo napisano EPANET sintaksom. Koristite dosljedne jedinice projekta. Ključne riječi moraju biti na engleskom. Primjeri: LINK 12 CLOSED IF NODE 23 ABOVE 20 (cijev 12 zatvara se kada razina u spremniku 23 prijeđe 20 ft); LINK 12 OPEN IF NODE 130 BELOW 30 (cijev 12 otvara se ako tlak u čvoru 130 padne ispod 30 psi); LINK PUMP02 1.5 AT TIME 16 (relativna brzina pumpe PUMP02 postavlja se na 1,5 nakon 16 sati simulacije); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (dva pravila: cijev 12 se ponavljano zatvara u 10 ujutro i otvara u 20 navečer tijekom cijele simulacije)';
$ec_lang['lpn_library_control_ok']='✓ Razumljivo';
$ec_lang['lpn_library_control_bad']='⚠ Nerazumljivo';
$ec_lang['lpn_library_control_missing']='⚠ Ova mreža nema ništa pod nazivom {id}';
$ec_lang['lpn_library_rules']='Pravila';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Pravilo otvara ili zatvara vod, ili mijenja njegovu postavku, kada razina vode, tlak, protok ili vrijeme dosegnu zadanu vrijednost. Pravilo može ispitivati više od jednog uvjeta i može odrediti radnju kada je uvjet neistinit.';
$ec_lang['lpn_library_rule_add']='Dodaj pravilo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Jedna klauzula po retku. Slijede opisi s primjerima velikim slovima. Redak 1: naziv pravila, „RULE 1”. Redak 2: uvjet, „IF TANK 2 LEVEL BELOW 17.1”. Redak 3: radnja, „THEN PUMP 9 STATUS IS OPEN”. Redak 4: prioritet, „PRIORITY 1”. Dodajte retke „AND” ili „OR” za ispitivanje više od jednog uvjeta i retke „ELSE” za određivanje radnje kada je uvjet neistinit. Uvjet može čitati LEVEL, HEAD, GRADE, PRESSURE ili DEMAND na čvoru, FLOW, STATUS ili SETTING na vodu, ili TIME i CLOCKTIME na SYSTEM. Koristite dosljedne jedinice projekta. Ključne riječi moraju biti na engleskom.';
$ec_lang['lpn_library_rule_ok']='✓ Ovo pravilo je pročitano';
$ec_lang['lpn_library_rule_bad']='⚠ Ovo pravilo nije bilo moguće pročitati';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Osnovna potražnja';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='Protok koji ovaj čvor crpi u prikazanom vremenskom koraku: svaka osnovna potražnja pomnožena vlastitim obrascem, zbrojene. To je rezultat, a ne ulazna vrijednost.';
$ec_lang['lpn_field_demand_pattern']='Obrazac potražnje';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Dodaj kategoriju potražnje';
$ec_lang['lpn_demand_remove']='Ukloni ovu potražnju';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Obrazac tlačne visine';
$ec_lang['lpn_field_head_pattern_tip']='Obrazac razine vode ovog rezervoara tijekom pokretanja. Tlačna visina iznad množi se obrascem.';
$ec_lang['lpn_field_pump_speed']='Relativna brzina';
$ec_lang['lpn_field_pump_speed_tip']='Relativno u odnosu na brzinu vrtnje korištenu za dobivanje objavljene krivulje radnih značajki. Zanemaruje se (ne skalira) ako postoji obrazac brzine.';
$ec_lang['lpn_field_speed_pattern']='Obrazac brzine';
$ec_lang['lpn_field_speed_pattern_tip']='Svaki unos obrasca daje relativnu brzinu za taj dio pokretanja, umjesto da skalira osnovnu vrijednost.';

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
$ec_lang['lpn_search_menu']='Pretraži mjesto po nazivu…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='Dopuštenje se traži pri prvoj upotrebi, jer se pretraživanja šalju usluzi OpenStreetMap za nazive mjesta.';
$ec_lang['lpn_search_bar']='Pretraži po nazivu…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='Pretraživanje po nazivu mjesta šalje riječi koje unesete na nominatim.openstreetmap.org, besplatnu uslugu naziva mjesta zaklade OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='To je druga usluga od slika karte ulica iza vašeg projekta. Slike samo govore gdje gledate. Pretraživanje govori što ste unijeli. Usluga naziva mjesta primit će riječi vašeg pretraživanja i vašu IP adresu. Ne šaljemo ništa drugo i ne vodimo evidenciju vaših pretraživanja.';
$ec_lang['lpn_search_consent_3']='Smijemo li vaša pretraživanja slati usluzi pretraživanja naziva mjesta?';
$ec_lang['lpn_search_consent_4']='Ako kažete ne, sve ostalo na ovoj stranici i dalje radi točno kao sada, uključujući Idi na zemljopisnu širinu i dužinu. Odgovor da pamtimo kako vas ne bismo morali ponovno pitati. Odgovor ne se uopće ne pohranjuje.';
$ec_lang['lpn_search_refused']='Pretraživanje naziva mjesta je isključeno i ništa nije poslano. Naredba Idi na zemljopisnu širinu i dužinu i dalje radi.';
$ec_lang['lpn_search_prompt']='Pretražite mjesto po nazivu. Grad, ulica, znamenitost — na primjer: Petaluma, California';
$ec_lang['lpn_search_empty']='Unesite naziv mjesta za pretraživanje.';
$ec_lang['lpn_search_working']='Pretraživanje…';
$ec_lang['lpn_search_busy']='Pretraživanje je već u tijeku. Pričekajte da završi.';
$ec_lang['lpn_search_choose']='Više mjesta odgovara upitu. Koje?';
$ec_lang['lpn_search_nochoice']='Ništa nije odabrano, pa se karta nije pomaknula.';
$ec_lang['lpn_search_badchoice']='To nije jedan od brojeva na popisu.';
$ec_lang['lpn_search_none']='Za taj naziv ništa nije pronađeno.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Usluga naziva mjesta ograničila je učestalost zahtjeva. Pričekajte minutu i pokušajte ponovno.';
$ec_lang['lpn_search_http']='Usluga naziva mjesta vratila je pogrešku.';
$ec_lang['lpn_search_timeout']='Usluga naziva mjesta nije odgovorila na vrijeme. Sve ostalo na ovoj stranici radi bez nje.';
$ec_lang['lpn_search_unreadable']='Usluga naziva mjesta vratila je odgovor koji ova stranica nije mogla pročitati.';
$ec_lang['lpn_search_offline']='Nismo uspjeli dosegnuti uslugu pretraživanja naziva mjesta. Možda ste izvan mreže. Sve ostalo na ovoj stranici radi i bez nje, uključujući Idi na zemljopisnu širinu i dužinu.';
$ec_lang['lpn_search_toofast']='Usluga naziva mjesta dopušta jedno pretraživanje u sekundi. Pokušajte ponovno za trenutak.';
$ec_lang['lpn_search_nofetch']='Ovaj preglednik ne može doseći uslugu pretraživanja naziva mjesta.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox ovo sastavlja iz mnogih javnih skupova podataka o visinama, pa točnost ovisi o lokaciji. Gdje postoji nacionalno lidarsko snimanje, poput USGS 3DEP na velikom dijelu Sjedinjenih Država i njegovih ekvivalenata drugdje, može biti bolja od 1 m vodoravno i nekoliko desetinki metra okomito. Gdje postoje samo globalni podaci, iznosi oko 30 m vodoravno i nekoliko metara okomito. Mapbox ne izvještava koji izvor vrijedi. Tretirajte to kao slojničnu kartu, a ne kao geodetsko snimanje, i provjerite svaku vrijednost o kojoj projekt ovisi.';
$ec_lang['lpn_terrain_consent_1']='Popunjavanje kota šalje položaj svakog čvora kojem je kota potrebna — njegovu zemljopisnu širinu i dužinu — na api.mapbox.com, radi očitavanja visine terena ondje.';
$ec_lang['lpn_terrain_consent_2']='Ovo je drugačije pitanje od slika karte iza vašeg projekta. Slike govore samo gdje gledate. Ovi položaji su sama vaša mreža. Mapbox će primiti te koordinate i vašu IP adresu. Ne šaljemo ništa drugo: ni ime, ni cijevi, ni projekt. Ne vodimo nikakvu evidenciju o tome, a na ovom se uređaju ne pohranjuje ništa osim vašeg odgovora na ovo pitanje.';
$ec_lang['lpn_terrain_consent_3']='Smijemo li poslati položaje vaših čvorova Mapboxu?';
$ec_lang['lpn_terrain_consent_4']='Ako kažete ne, sve ostalo na ovoj stranici radi točno kao sada, a kote se mogu unositi ručno kao prije. Odgovor „da” pamti se kako ne bismo morali ponovno pitati. Odgovor „ne” uopće se ne pohranjuje.';
$ec_lang['lpn_terrain_refused']='Kote nisu popunjene i ništa nije poslano. Mogu se unijeti ručno kao prije.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Popuniti kotu za {n} čvor(ova) iz Mapbox DEM-a?';
$ec_lang['lpn_terrain_confirm_default_1']='Svaki čvor već ima kotu, a {n} njih još je na {v}, što je kota s kojom novi čvor počinje, a ne kota koju ste unijeli.';
$ec_lang['lpn_terrain_confirm_default_2']='Zamijeniti kotu tih čvorova ({n}) vrijednostima iz Mapbox DEM-a?';
$ec_lang['lpn_terrain_keep']='{k} čvor(ova) već ima kotu i neće biti promijenjeno.';
$ec_lang['lpn_terrain_undo']='Jedno Poništi (Ctrl-Z) vraća ih sve natrag.';
$ec_lang['lpn_terrain_requests']='{n} zahtjev(a) prema api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Kote se već popunjavaju. Pričekajte da završi.';
$ec_lang['lpn_terrain_offmap']='Ovi položaji čvorova nisu na karti terena, pa ništa nije poslano.';
$ec_lang['lpn_terrain_too_wide']='Ovi čvorovi obuhvaćaju preveliki dio Zemlje za očitavanje u jednoj operaciji ({n} zahtjeva za pločice). Ništa nije poslano.';
$ec_lang['lpn_terrain_cancelled']='Ništa nije promijenjeno i ništa nije poslano.';
$ec_lang['lpn_terrain_nofetch']='Ovaj preglednik ne može doseći uslugu terena.';
$ec_lang['lpn_terrain_working']='Očitavanje površine terena…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Usluga terena odbila je zahtjev ({status}), pa nijedna kota nije promijenjena. Mapbox token koji ova stranica koristi možda ne dopušta web-adresu na kojoj se nalazite.';
$ec_lang['lpn_terrain_failed']='Nismo uspjeli dosegnuti uslugu terena, pa nijedna kota nije promijenjena. Možda ste izvan mreže. Sve ostalo na ovoj stranici radi i bez nje.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Usluga terena ograničila je učestalost zahtjeva (429), pa nijedna kota nije promijenjena. Pokušajte ponovno za minutu.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Usluga terena odgovorila je s greškom ({status}), pa nijedna kota nije promijenjena. Ništa nije pogrešno s vašom mrežom.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Nijedan od tih čvorova nema položaj na Zemlji, pa ništa nije poslano i nijedna kota nije promijenjena. Čitanje površine terena treba projekt u zemljopisnoj širini i dužini, ili projekciji koju ova stranica može postaviti.';
$ec_lang['lpn_terrain_done']='Popunjeno kota: {n}.';
$ec_lang['lpn_terrain_missed']='{m} nije bilo moguće očitati, pa su ostale prazne.';
$ec_lang['lpn_terrain_partial']='{f} pločica terena nije odgovorilo.';
$ec_lang['lpn_terrain_will_ids']='Ovi čvorovi će dobiti kotu: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Ti čvorovi su: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Ovi čvorovi su dobili kotu: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Ovi čvorovi još uvijek nemaju kotu: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, i još {n}';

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
$ec_lang['lpn_analyze_menu']='Analiza';
$ec_lang['lpn_analyze_menu_tip']='Analize koje pokreću mrežu na kopiji: protupožarni protok na svakom čvoru, gubitak svake cijevi, pumpe i ventila te potražnje povećane ili smanjene.';
$ec_lang['lpn_ff_menu']='Analiza protupožarnog protoka…';
$ec_lang['lpn_ff_menu_tip']='Ispitajte protupožarni protok svakog odabranog čvora i provjerite učinak na ostatak sustava';
$ec_lang['lpn_ff_title']='Protupožarni protok: analiza';
$ec_lang['lpn_ff_intro']='Svaki čvor redom povlači protupožarni protok povrh svoje postojeće potražnje. Pokretanje koristi kopiju mreže u vremenskom koraku na zaslonu, pa se ništa u projektu ne mijenja.\n\nKad projekt ima simulaciju produljenog razdoblja, Ispitani korak izvještavanja bira uvjet: vremenski korak na zaslonu, odabrani korak izvještavanja, korak izvještavanja s najnižim tlakom među ispitanim čvorovima ili svaki korak izvještavanja. Posljednja mogućnost provodi ispitivanje u svakom koraku izvještavanja s razinama spremnika, obrascima potražnje i stanjima vodova tog koraka te prikazuje svaki čvor u njegovu najnepovoljnijem koraku, koraku s najmanjim raspoloživim protokom, u stupcu Korak najmanjeg protoka.\n\nProtupožarni protok obično se ispituje pri potražnji maksimalnog dana, pa najprije postavite mrežu na taj uvjet.\n\nSvaki ispitani čvor traži oko 16 rješavanja cijele mreže, pa veliki sustav traje nekoliko minuta: odaberite čvorove prije pokretanja i zaustavite u bilo kojem trenutku da zadržite djelomične rezultate.';
$ec_lang['lpn_ff_scope']='Čvorovi za testiranje';
$ec_lang['lpn_ff_all']='Svi čvorovi';
$ec_lang['lpn_ff_selected']='Odabrani čvorovi';
$ec_lang['lpn_ff_no_junctions']='Ovaj projekt još nema čvorova, pa nema ništa za testirati.';
$ec_lang['lpn_ff_no_selection']='Nijedan čvor nije odabran. Odaberite čvorove ili izaberite Svi čvorovi.';
$ec_lang['lpn_ff_skipped']='{n} odabranih elemenata nisu čvorovi, pa nisu testirani.';
$ec_lang['lpn_ff_required']='Potrebni protupožarni protok';
$ec_lang['lpn_ff_required_tip']='Protok koji na hidrantu zahtijeva mjerodavni protupožarni propis ili vatrogasno tijelo. Svaki čvor ispituje se prema ovoj vrijednosti, osim ako je za taj čvor unesen potrebni protupožarni protok.';
$ec_lang['lpn_ff_required_own']='Čvorovi s pojedinačnim potrebnim protupožarnim protokom umjesto toga se ispituju prema toj vrijednosti. Njihov broj: {n}.';
$ec_lang['lpn_ff_required_node_tip']='Protupožarni protok potreban na ovom čvoru za namjenu površine koju opslužuje, prema mjerodavnom protupožarnom propisu ili vatrogasnom tijelu. Ostavite prazno da se čvor ispita prema vrijednosti u okviru Protupožarni protok: analiza.';
$ec_lang['lpn_ff_residual']='Preostali tlak koji treba održati';
$ec_lang['lpn_ff_residual_tip']='Tlak koji čvor mora i dalje održavati dok isporučuje protupožarni protok. AWWA M31 i NFPA 291 koriste 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Provjera projektnih uvjeta (učinak na sustav)';
$ec_lang['lpn_ff_design_tip']='Zasebno pitanje od toga može li čvor isporučiti protok: pada li uz taj protok povučen ondje bilo koji drugi čvor ispod svog minimalnog tlaka ili prelazi li bilo koja cijev svoju graničnu brzinu? Ova provjera ne zahtijeva dodatni izračun.';
$ec_lang['lpn_ff_design_off']='Nijedan';
$ec_lang['lpn_ff_design_all']='Svi';
$ec_lang['lpn_ff_design_selected']='Odabrani';
$ec_lang['lpn_ff_design_no_selection']='Opseg provjere projektnih uvjeta postavljen je na Odabrano, ali nijedan element nije odabran. Odaberite elemente na karti ili izaberite Svi.';
$ec_lang['lpn_ff_minpressure']='Najniži dopušteni tlak u sustavu';
$ec_lang['lpn_ff_minpressure_tip']='Čvor koji padne ispod ovoga dok drugi povlači svoj protupožarni protok prijavljuje se kao problem projektiranja.';
$ec_lang['lpn_ff_maxvelocity']='Najveća dopuštena brzina';
$ec_lang['lpn_ff_maxvelocity_tip']='Cijev koja radi iznad ovoga dok se povlači protupožarni protok prijavljuje se kao problem projektiranja.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='Tlak se modelira na samom čvoru, što je uobičajena metoda. Hidrant, njegova lateralna cijev i mlaznica nisu modelirani, a tlak na mlaznici manji je nego na čvoru.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Koristi se ugrađeni rješavač.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Koristi se EPANET rješavač.';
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
$ec_lang['lpn_ff_run_title']='Pokretanje protupožarnog protoka';
$ec_lang['lpn_ff_calculate']='Pokreni';
$ec_lang['lpn_ff_stop']='Zaustavi';
$ec_lang['lpn_ff_working']='U tijeku: {done} od {total} čvorova.';
$ec_lang['lpn_ff_stopped']='Zaustavljeno nakon {done} od {total} čvorova. Rezultati ispod su oni koji su već završeni.';
$ec_lang['lpn_ff_cost']='Ovo pokretanje riješilo je cijelu mrežu {solves} puta.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Crtež se promijenio, pa su rezultati protupožarnog protoka obrisani. Pokrenite ponovno.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Ukloni prstenove';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} čvorova zadovoljilo je sve provjere. {fire} čvorova nije zadovoljilo protupožarni protok. {design} čvorova utjecalo je na ostatak sustava.';
$ec_lang['lpn_ff_summary_error']='Čvorovi koje nije bilo moguće riješiti ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Svaki testirani čvor';
$ec_lang['lpn_ff_col_junction']='Čvor';
$ec_lang['lpn_ff_col_static']='Statički tlak';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='Tlak na ovom čvoru prije nego što je povučen ikakav protupožarni protok, dok uobičajene potražnje sustava i dalje rade. Ništa se ne zatvara da bi se to izmjerilo, pa ovo nije tlak pri nultom protoku za sustav; to je isti tlak koji karta prikazuje na ovom čvoru. AWWA M31 i NFPA 291 oba nazivaju ovo očitanje statičkim tlakom, i ondje počinje test protupožarnog protoka.';
$ec_lang['lpn_ff_col_available']='Raspoloživi protok';
$ec_lang['lpn_ff_col_required']='Potrebni protok';
$ec_lang['lpn_ff_col_residual']='Preostalo';
$ec_lang['lpn_ff_col_atrequired']='Tlak pri potr. protoku';
$ec_lang['lpn_ff_col_affected']='Najgori učinak';
$ec_lang['lpn_ff_col_limit']='Projektna granica';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Nije provjereno';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Statički nije zadovoljen, pa nije provjereno';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Vrste neuspjeha';
$ec_lang['lpn_ff_mode_fire']='Požar';
$ec_lang['lpn_ff_mode_design']='Projekt';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Nijedna';
$ec_lang['lpn_ff_col_solves']='Pokretanja';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Tlak i brzina';
$ec_lang['lpn_ff_atleast']='više od {flow}';
$ec_lang['lpn_ff_more']='i još {n} pogođenih';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='Čvorovi koji nisu prikazani: {n}.';
$ec_lang['lpn_ff_rows_more_links']='Vodovi koji nisu prikazani: {n}.';
$ec_lang['lpn_ff_design_none']='Uz protupožarni protok svakog ispitanog čvora povučen redom, ništa u opsegu provjere projektnih uvjeta nije prešlo svoje granice.';
$ec_lang['lpn_ff_design_off_note']='Učinak na ostatak sustava nije provjeren u ovom pokretanju.';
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
$ec_lang['lpn_ff_iso']='Insurance Services Office (ISO) priznaje jednom hidrantu najviše {flow}. Ta granica ovdje nije primijenjena, jer čvor može predstavljati više od jednog hidranta.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Već ispod preostalog tlaka prije nego što je povučen bilo kakav protupožarni protok';
$ec_lang['lpn_ff_err_converge']='Mreža nije konvergirala.';
$ec_lang['lpn_ff_err_solve']='Rješavač je prijavio pogrešku i nije dao odgovor.';
$ec_lang['lpn_ff_err_not_junction']='Nije čvor';
$ec_lang['lpn_ff_err_unknown']='Nema rezultata. Šifra pogreške: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Analiza kritičnosti…';
$ec_lang['lpn_crit_menu_tip']='Redom uklonite svaku cijev, pumpu i ventil iz mreže i izvijestite o učinku na sustav.';
$ec_lang['lpn_crit_title']='Kritičnost: analiza';
$ec_lang['lpn_crit_intro']='Svaki element redom se uklanja iz mreže, a mreža se rješava u vremenskom koraku na zaslonu u aktivnom scenariju. Ništa u projektu se ne mijenja; cijelo pokretanje izvodi se na kopiji.\n\nKad projekt ima simulaciju produljenog razdoblja, Ispitani korak izvještavanja može se postaviti na Cijelo pokretanje. Svaki se ispad tada simulira tijekom cijelog pokretanja, a tablica navodi najniži tlak i korak izvještavanja u kojem se javlja, sate koje bilo koji čvor provede ispod najnižeg dopuštenog tlaka, korak izvještavanja u kojem se spremnik prvi put isprazni i najveću neopskrbljenu potražnju tijekom pokretanja. Najniži tlakovi čitaju se samo prije nego što se spremnik isprazni.';
$ec_lang['lpn_crit_scope']='Vodovi za prekid';
$ec_lang['lpn_crit_scope_tip']='Sve cijevi, pumpe i ventili, ili samo oni odabrani na karti. Izaberite skup prije pokretanja.';
$ec_lang['lpn_crit_scope_all']='Svi vodovi';
$ec_lang['lpn_crit_scope_selected']='Odabrani vodovi';
$ec_lang['lpn_crit_minpressure']='Najniži dopušteni tlak';
$ec_lang['lpn_crit_minpressure_tip']='Ovo je isti broj kao okvir Najniži dopušteni tlak u sustavu u okviru Protupožarni protok: analiza. Promjena ovdje mijenja ga i tamo.';
$ec_lang['lpn_crit_col_asset']='Element';
$ec_lang['lpn_crit_col_unserved']='Neopskrbljena potražnja';
$ec_lang['lpn_crit_col_cutoff']='Odsječeni čvorovi';
$ec_lang['lpn_crit_col_below']='Čvorovi ispod minimuma';
$ec_lang['lpn_crit_summary']='Elementi koji ostavljaju potražnju neopskrbljenom, čvor bez opskrbe ili čvor ispod {pressure} ({n} od {total}).';
$ec_lang['lpn_crit_baseline_below']='Čvorovi koji su već ispod toga bez ikakvog kvara: {n}. Ne broje se.';
$ec_lang['lpn_crit_working']='U tijeku: {done} od {total} elemenata.';
$ec_lang['lpn_crit_stopped']='Zaustavljeno nakon {done} od {total} elemenata. Rezultati ispod su oni koji su već završeni.';
$ec_lang['lpn_crit_no_selection']='Nijedan vod nije odabran. Odaberite vodove ili izaberite Svi vodovi.';
$ec_lang['lpn_crit_no_links']='Ovaj projekt još nema vodova, pa nema što prekinuti.';
$ec_lang['lpn_crit_busy']='Druga analiza je u tijeku. Zaustavite je ili pričekajte da završi.';
$ec_lang['lpn_crit_skipped']='{n} odabranih elemenata nisu vodovi, pa nisu prekinuti.';
$ec_lang['lpn_crit_stale']='Crtež se promijenio, pa su rezultati analize kritičnosti obrisani. Pokrenite ponovno.';
$ec_lang['lpn_crit_skipdead']='Preskoči slijepe završetke';
$ec_lang['lpn_crit_skipdead_tip']='Slijepi vod je onaj čije uklanjanje odsijeca čvorove do kojih se može doći samo kroz njega, bez rezervoara ili spremnika iza njega. Njegov gubitak je sve iza njega, pa se ne rješava. Sažetak kaže koliko ih je preskočeno.';
$ec_lang['lpn_crit_skipped_dead']='Preskočeni slijepi vodovi: {n}. Svaki odsijeca sve iza sebe.';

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
$ec_lang['lpn_ds_menu']='Skaliranje potražnje…';
$ec_lang['lpn_ds_menu_tip']='Pomnožite potražnje na kopiji mreže i pogledajte tlakove i brzine, ili pronađite najveću skalu potražnje koju sustav može podnijeti.';
$ec_lang['lpn_ds_title']='Skaliranje potražnje';
$ec_lang['lpn_ds_intro']='Pritisnite gumb Pokreni da pomnožite potražnje na odabranim čvorovima skalom potražnje i vidite tlakove i brzine.\n\nPritisnite gumb Pronađi da pronađete najveću skalu potražnje, na najbliži {step}, pri kojoj svi ti čvorovi zadržavaju barem najniži dopušteni tlak; pretražuje od 0 do {max}.\n\nOba rade na kopiji mreže, riješenoj u vremenskom koraku na zaslonu u aktivnom scenariju, pa se ništa u projektu ne mijenja. Prema zadanim postavkama skalira se samo vremenski korak na zaslonu, a razine i stanja preuzimaju se iz njega. Kad projekt ima simulaciju produljenog razdoblja, postavite Ispitani korak izvještavanja na Cijelo pokretanje da skalirate potražnje tijekom cijelog pokretanja: procjenjuje se svaki korak izvještavanja, spremnik koji se isprazni ne zadovoljava skalu, a odgovor navodi mjerodavni korak izvještavanja.';
$ec_lang['lpn_ds_scope']='Čvorovi za skaliranje';
$ec_lang['lpn_ds_head_scale']='Skaliraj potražnje';
$ec_lang['lpn_ds_multiplier']='Skala potražnje';
$ec_lang['lpn_ds_multiplier_tip']='Faktor kojim se množi svaka potražnja; 1,5 je povećanje od 50 %. Primjenjuje se uz množitelj potražnje aktivnog scenarija, koji je već u potražnjama, i nikada se ne sprema u projekt.';
$ec_lang['lpn_ds_head_search']='Koju skalu potražnje sustav može podnijeti?';
$ec_lang['lpn_ds_head_search_selected']='Koju skalu potražnje mogu podnijeti ovi čvorovi?';
$ec_lang['lpn_ds_outside_below']='Pri skali potražnje {m}, neodabrani čvorovi ispod {pressure}: {n} ({ids}). Oni ne ograničavaju ovaj odgovor.';
$ec_lang['lpn_ds_holds_max']='✓ Svaki čvor zadržava {pressure} do skale potražnje {max}, vrha pretraživanja.';
$ec_lang['lpn_ds_below_zero']='⚠ Barem jedan čvor je ispod {pressure} čak i uz skalirane potražnje jednake nuli.';
$ec_lang['lpn_ds_found']='✓ Svaki provjeren čvor zadržava barem {pressure} do skale potražnje {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Potražnje kako su unesene (skala potražnje 1) ostavljaju barem jedan čvor ispod {pressure}. Najveća skala potražnje koja zadržava svaki čvor na {pressure} ili iznad je {m}.';
$ec_lang['lpn_ds_search_stopped']='Pretraživanje je zaustavljeno prije nego što je pronašlo odgovor.';
$ec_lang['lpn_ds_lowest_at']='Pri skali potražnje {m}, najniži tlak je {pressure}, na čvoru {id}.';
$ec_lang['lpn_ds_nosolve_at']='Pri skali potražnje {m}, mreža nije dala rješenje. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ Pri skali potražnje {m}, svaki čvor zadržava {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ Pri skali potražnje {m}, čvorovi ispod {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Skalirani i provjereni čvorovi: {n}.';
$ec_lang['lpn_ds_head_lowest']='Najniži tlakovi';
$ec_lang['lpn_ds_head_velocity']='Najveće brzine';
$ec_lang['lpn_ds_col_link']='Vod';
$ec_lang['lpn_ds_col_scaled']='Skalirano';
$ec_lang['lpn_ds_col_scaled_tip']='S potražnjama pomnoženima skalom potražnje.';
$ec_lang['lpn_ds_col_unscaled']='Neskalirano';
$ec_lang['lpn_ds_col_unscaled_tip']='S potražnjama kakve su u aktivnom scenariju u ovom vremenskom koraku, ista vrijednost koju prikazuje karta.';
$ec_lang['lpn_ds_no_junctions']='Ovaj projekt još nema čvorova, pa nema potražnji za skaliranje.';
$ec_lang['lpn_ds_skipped']='Odabrani elementi koji nisu čvorovi, ostavljeni kakvi jesu: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Unesite skalu potražnje nula ili više, primjerice 1,5.';
$ec_lang['lpn_ds_stale']='Crtež se promijenio, pa su rezultati skaliranja potražnje obrisani. Pokrenite ponovno.';
$ec_lang['lpn_analyze_at_time']='Vremenski korak: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Ovo je izračunato u {time}, a sat je sada na {now}. Pokrenite ponovno za vremenski korak na zaslonu.';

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
$ec_lang['lpn_file_import_survey']='Izmjerene točke…';
$ec_lang['lpn_file_import_survey_tip']='Pročitajte popis izmjerenih točaka iz tekstualne datoteke i napravite jedan čvor na svakoj točki, uzimajući postavke novih elemenata za sve što datoteka ne navodi. Cijevi se ne crtaju osim ako označite Čitaj opis kao terenske šifre, a svaki preskočeni redak se prijavljuje. Koordinate se čitaju u koordinatnom sustavu koji ovaj projekt već koristi, bilo da je georeferenciran ili ne.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='GeoJSON datoteka…';
$ec_lang['lpn_file_import_shapes_tip']='Čita točke, linije i poligone iz GeoJSON datoteke u ovaj projekt kao Likove. Elementi mreže u datoteci ne uvoze se; uvezite mrežu pomoću Datoteka, Uvezi, Mreža, EPANET datoteka ili Datoteka, Uvezi, Mreža, GeoJSON datoteka. Projekt mora biti georeferenciran ili imati naveden koordinatni sustav.';
$ec_lang['lpn_file_import_gjnet']='GeoJSON datoteka…';
$ec_lang['lpn_file_import_gjnet_tip']='Otvara GeoJSON datoteku kao novi projekt. Točke se uvoze kao čvorovi, rezervoari ili spremnici, a linije kao cijevi. Datoteka izvezena s ove stranice čita se kako je zapisana; za svaku drugu datoteku jedan korak preslikava njezina polja u svojstva i jedinice.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} navodi koordinatni sustav {crs}. Položaji u GeoJSON-u su WGS 84 zemljopisna širina i dužina (RFC 7946), a ova stranica ne pretvara GeoJSON datoteku iz drugog sustava. Izvezite sloj iz GIS-a u EPSG:4326 (WGS 84), a zatim uvezite tu datoteku.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} ne sadrži točke ni linije.';
$ec_lang['lpn_gjnet_target_node_type']='Vrsta čvora';
$ec_lang['lpn_gjnet_target_custom']='Prilagođeno svojstvo';
$ec_lang['lpn_gjnet_target_skip']='Ne uvozi';
$ec_lang['lpn_gjnet_points_heading']='Polja točaka (čvorovi, rezervoari i spremnici)';
$ec_lang['lpn_gjnet_lines_heading']='Polja linija (cijevi)';
$ec_lang['lpn_gjnet_no_fields']='Ovi objekti nemaju atributna polja.';
$ec_lang['lpn_gjnet_col_field']='Polje';
$ec_lang['lpn_gjnet_col_example']='Primjer';
$ec_lang['lpn_gjnet_col_fills']='Popunjava';
$ec_lang['lpn_gjnet_col_unit']='Jedinica';
$ec_lang['lpn_gjnet_beta']='Beta: tražimo povratne informacije';
$ec_lang['lpn_gjnet_beta_tip']='Ovaj uvoz isproban je na malo datoteka iz GIS programa. Da prijavite problem ili predložite promjenu, pritisnite {button} na stranici i opišite datoteku.';
$ec_lang['lpn_gjnet_intro']='Pronađeno je točaka: {points} i linija: {lines}. Točke se uvoze kao čvorovi, rezervoari ili spremnici, a linije kao cijevi. Odaberite svojstvo koje svako polje popunjava i jedinicu svakog broja.';
$ec_lang['lpn_gjnet_other']='{n} objekata nisu ni točke ni linije i neće se uvesti; izvještaj ih navodi.';
$ec_lang['lpn_gjnet_tolerance']='Tolerancija spajanja (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Kraj linije unutar ove udaljenosti od točke ili od kraja druge linije spaja se s njom. Kraj linije udaljeniji od ove vrijednosti od svake točke dobiva novi čvor.';
$ec_lang['lpn_gjnet_working']='Uvoz {file}…';
$ec_lang['lpn_gjnet_title']='Uvoz GeoJSON mreže: {file}';
$ec_lang['lpn_gjnet_report_lead']='Svaka promjena učinjena tijekom uvoza i svaki neuvezeni objekt navedeni su niže s razlogom:';
$ec_lang['lpn_gjnet_and_more']='i još {n}';
$ec_lang['lpn_gjnet_note_crs']='Datoteka navodi koordinatni sustav {crs}, a to je WGS 84 zemljopisna širina i dužina, sustav koji zahtijeva RFC 7946. Položaji su pročitani kako su navedeni.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Datoteka navodi NAD83 (EPSG:4269). Njezini položaji pročitani su kao WGS 84, što ih postavlja unutar otprilike 1 do 2 m od mjesta na koje ih postavlja NAD83.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Nije uvezeno: objekt nije točka ni linija.';
$ec_lang['lpn_gjnet_note_skip_kind']='Nije uvezeno: objekt ne navodi node_type ni link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Nije uvezeno: položaj nije valjana zemljopisna širina i dužina.';
$ec_lang['lpn_gjnet_note_skip_id']='Nije uvezeno: naziv nije valjan ID ili ga već ima drugi element iste vrste.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Nije uvezeno: navedenog početnog ili završnog čvora nema u datoteci.';
$ec_lang['lpn_gjnet_note_skip_loop']='Nije uvezeno: oba kraja linije spajaju se na isti čvor.';
$ec_lang['lpn_gjnet_note_id_new']='Ovi objekti ne navode valjan ID i dodijeljen im je ID prikazan u zagradama.';
$ec_lang['lpn_gjnet_note_id_dup']='Ove ID-ove navodi više od jednog objekta iste vrste. Svakom kasnijem objektu dodijeljen je ID prikazan u zagradama.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Nije odabrano polje za ID točke, pa je svakom čvoru uvezenom iz točke dodijeljen ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Nije odabrano polje za ID linije, pa je svakoj cijevi dodijeljen ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Nije uvezeno: linija treba najmanje dva položaja.';
$ec_lang['lpn_gjnet_note_elev_taken']='Ovi čvorovi ne navode kotu. Svakom je dana kota čvora prikazanog u zagradama: za čvor dodan na kraju linije čvor na drugom kraju njegove cijevi, a inače najbliži čvor koji je navodi.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Ovi čvorovi dodani su na krajevima linija i imaju zadanu kotu, {value}, jer nijedan čvor u datoteci ne navodi kotu.';
$ec_lang['lpn_gjnet_note_demand_kept']='Rezervoar ili spremnik nema potražnju, pa je potražnja navedena na ovim čvorovima zadržana kao prilagođeno svojstvo {key}.';
$ec_lang['lpn_gjnet_note_parts']='Ove linije od više dijelova imaju dijelove koji nisu povezani i uvezene su kao jedna cijev za svaki dio.';
$ec_lang['lpn_gjnet_note_parts_points']='Ovi objekti od više točaka uvezeni su kao jedan čvor za svaku točku.';
$ec_lang['lpn_gjnet_note_junction_added']='Ovi čvorovi dodani su gdje kraj linije nije unutar {tol} od točke. Svaki ima zadanu osnovnu potražnju.';
$ec_lang['lpn_gjnet_note_end_moved']='Ove cijevi imaju kraj unutar {tol} od točke ili kraja druge linije, ali ne na njoj. Kraj je spojen s njom; najveća udaljenost je {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Ovi krajevi linija leže na cijevi prikazanoj u zagradama, ali ne na njezinu kraju, i nisu povezani s njom.';
$ec_lang['lpn_gjnet_note_z']='Ove točke navode treću koordinatu, koja nije uvezena.';
$ec_lang['lpn_gjnet_note_default_elev']='Ovi čvorovi ne navode kotu i imaju zadanu kotu, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Nije odabrano polje za kotu, pa svaki čvor ima zadanu kotu, {value}, a automatske duljine ne uključuju razliku kota.';
$ec_lang['lpn_gjnet_note_default_demand']='Ovi čvorovi ne navode osnovnu potražnju i imaju zadanu osnovnu potražnju, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Nije odabrano polje za osnovnu potražnju, pa svaki čvor ima zadanu osnovnu potražnju, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Ove cijevi ne navode promjer i imaju zadani promjer, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Nije odabrano polje za promjer, pa svaka cijev ima zadani promjer, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Ove cijevi ne navode hrapavost i imaju zadanu hrapavost, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Nije odabrano polje za hrapavost, pa svaka cijev ima zadanu hrapavost, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Ove cijevi ne navode koeficijent lokalnog gubitka, pa svaka ima 0, kao u EPANET datoteci koja ga ne navodi.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Nije odabrano polje za koeficijent lokalnog gubitka, pa svaka cijev ima 0, kao u EPANET datoteci koja ga ne navodi.';
$ec_lang['lpn_gjnet_note_default_tank']='Ovi spremnici imaju zadane dubine vode i zadani promjer spremnika.';
$ec_lang['lpn_gjnet_note_length_auto']='Ove cijevi ne navode duljinu. Svaka je duljina izračunata iz linije (Automatski).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Nije odabrano polje za duljinu, pa je duljina svake cijevi izračunata iz linije (Automatski).';
$ec_lang['lpn_gjnet_note_value_unread']='Ove vrijednosti nisu brojevi ili nisu prepoznate i nisu korištene.';
$ec_lang['lpn_gjnet_note_field_skipped']='Ova polja nisu uvezena, kako je odabrano.';
$ec_lang['lpn_gjnet_note_field_custom']='Ova polja uvezena su kao prilagođena svojstva.';
$ec_lang['lpn_gjnet_note_results']='Rezultati u datoteci nisu uvezeni. Izračunaj ih ponovno izračunava.';
$ec_lang['lpn_gjnet_note_demand_rows']='Ovi čvorovi imali su više od jednog retka potražnje. GeoJSON datoteka drži samo prvi, koji je uvezen.';
$ec_lang['lpn_gjnet_note_pipe_type']='Ove cijevi navode vrstu cijevi prikazanu u zagradama, čiju definiciju GeoJSON datoteka ne drži. Vrsta cijevi nije uvezena; promjer i hrapavost navedeni u datoteci jesu.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Ovi obrasci navedeni su s različitim množiteljima na različitim objektima. Korišten je prvi.';
$ec_lang['lpn_gjnet_note_end_off_node']='Linija svakog od ovih vodova ne počinje niti završava na svom čvoru. Korišten je položaj čvora.';
$ec_lang['lpn_gjnet_note_not_held']='GeoJSON datoteka ne sadrži kontrole, pravila, vremenske postavke, Tekstove, EPANET opcije ni knjižnice vrsta cijevi, armature i krivulja učinkovitosti, pa ništa od toga nije uvezeno.';
$ec_lang['lpn_geojson_import_done']='Uvezeno Likova: {n}. Datoteka: {file}.';
$ec_lang['lpn_geojson_import_done_one']='Uvezen je jedan Lik iz {file}.';
$ec_lang['lpn_geojson_import_renamed']='Naziva značajki koji se ne mogu koristiti kao ID-ovi Likova: {n}. Svakom Liku dodijeljen je drugi ID, a naziv značajke je zadržan: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Jedan naziv značajke ne može se koristiti kao ID Lika. Liku je dodijeljen drugi ID, a naziv značajke je zadržan: {list}.';
$ec_lang['lpn_geojson_import_skipped']='Neuvezeno značajki ({n}): {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Jedna značajka nije uvezena: {list}.';
$ec_lang['lpn_geojson_import_why_network']='element mreže';
$ec_lang['lpn_geojson_import_why_geometry']='nije točka, linija ni poligon';
$ec_lang['lpn_geojson_import_why_position']='položaj nije valjana geografska širina i dužina';
$ec_lang['lpn_geojson_import_holes']='Neuvezenih rupa poligona: {n}. Lik ima jednu granicu.';
$ec_lang['lpn_geojson_import_holes_one']='Jedna rupa poligona nije uvezena. Lik ima jednu granicu.';
$ec_lang['lpn_geojson_import_parts']='Višedijelnih značajki uvezenih kao jedan Lik za svaki dio: {n}.';
$ec_lang['lpn_geojson_import_parts_one']='Jedna višedijelna značajka uvezena je kao jedan Lik za svaki dio.';
$ec_lang['lpn_geojson_import_local']='GeoJSON položaji su geografska širina i dužina, a ovaj projekt nema mjesto na Zemlji u koje bi se mogli pretvoriti. Najprije ga georeferencirajte pomoću Karta, Karta svijeta, Pridruži, zatim ponovno uvezite.';
$ec_lang['lpn_geojson_import_unreadable']='{file} nije GeoJSON datoteka: {detail}';
$ec_lang['lpn_file_import_dxf']='DXF datoteka…';
$ec_lang['lpn_file_import_dxf_tip']='Pročitajte točke, linije i polilinije iz ASCII DXF datoteke u ovaj projekt kao Likove, uz naziv svakog sloja zadržan kao svojstvo. Ostali entiteti se broje i navode, ali se ne uvoze. Koordinate se čitaju kao X i Y ovog projekta, bez pretvorbe.';
$ec_lang['lpn_file_import_shp']='Shapefile…';
$ec_lang['lpn_file_import_shp_tip']='Pročitajte točke, linije i poligone iz ESRI shapefilea u ovaj projekt kao Likove, uz stupce atributa zadržane kao svojstva. Odaberite ili .zip, ili .shp zajedno s njegovim .shx, .dbf i .prj (držite Ctrl ili Shift da odaberete više datoteka). Koordinate u koordinatnom sustavu različitom od sustava projekta pretvaraju se, a obavijest to navodi.';
$ec_lang['lpn_dxf_import_skipped']='Neuvezeno entiteta ({n}): {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Jedan entitet nije uvezen: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='u definicijama blokova';
$ec_lang['lpn_dxf_import_bulge']='Polilinije s lučnim segmentima: {n}. Uvezene su kao ravni segmenti između svojih vrhova.';
$ec_lang['lpn_dxf_import_bulge_one']='Jedna polilinija ima lučne segmente, koji su uvezeni kao ravni segmenti između njezinih vrhova.';
$ec_lang['lpn_dxf_import_units']='Crtež navodi svoje jedinice kao {theirs}, a ovaj projekt koristi {ours}. Brojevi nisu mijenjani.';
$ec_lang['lpn_dxf_import_refuse_geo']='DXF crtež je ravninski, a ovaj projekt je u geografskoj širini i dužini, pa koordinate iz {file} nemaju mjesto u njemu. Koristite Pretvori kao… da kopirate projekt u koordinatni sustav, zatim ponovno uvezite.';
$ec_lang['lpn_dxf_import_unreadable']='{file} nije ASCII DXF datoteka.';
$ec_lang['lpn_dxf_import_binary']='{file} je binarni DXF. Spremite ga iz svojeg CAD programa kao ASCII DXF, zatim ponovno uvezite.';
$ec_lang['lpn_shapes_import_frame']='Koordinate su pročitane kao {frame}, bez pretvorbe.';
$ec_lang['lpn_shapes_frame_xy']='X i Y ovog projekta';
$ec_lang['lpn_shapes_frame_latlon']='geografska širina i dužina';
$ec_lang['lpn_shp_import_skipped']='Neuvezeno zapisa ({n}), jer se njihov tip oblika ne čita: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Jedan zapis nije uvezen, jer se njegov tip oblika ne čita: {list}.';
$ec_lang['lpn_shp_import_attrs']='Stupci atributa zadržani kao svojstva svakog Lika: {list}.';
$ec_lang['lpn_shp_import_noprj']='Nema .prj datoteke, pa su koordinate pročitane kao {frame}, bez pretvorbe.';
$ec_lang['lpn_shp_import_prj_same']='.prj navodi {crs}, koordinatni sustav ovog projekta, pa koordinate nisu mijenjane.';
$ec_lang['lpn_shp_import_converted']='Koordinate su geografska širina i dužina. Pretvorene su u {crs} transformacijom koju koristi karta.';
$ec_lang['lpn_shp_import_prj_other']='.prj navodi {theirs}. Ovaj projekt ne navodi koordinatni sustav, pa su koordinate pročitane kao {frame}, bez pretvorbe.';
$ec_lang['lpn_shp_import_refuse_local']='{file} je u geografskoj širini i dužini, a ovaj projekt nema mjesto na Zemlji u koje bi se mogle pretvoriti. Najprije ga georeferencirajte pomoću Karta, Karta svijeta, Pridruži, zatim ponovno uvezite.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} navodi {theirs}, a ovaj projekt je u {ours}. Ništa nije uvezeno i ništa nije pretvoreno.';
$ec_lang['lpn_shp_import_refuse_range']='{file} nema .prj datoteku, a njezine koordinate nisu geografske širine i dužine, pa se ne mogu smjestiti u ovaj projekt.';
$ec_lang['lpn_shp_import_noshp']='{file} ne sadrži .shp datoteku. Odaberite ili .zip shapefilea, ili .shp zajedno s njegovim .shx, .dbf i .prj (držite Ctrl ili Shift da odaberete više datoteka).';
$ec_lang['lpn_shp_import_manyshp']='{file} sadrži više od jednog shapefilea. Uvezite ih jedan po jedan.';
$ec_lang['lpn_shp_import_unreadable']='{file} nije shapefile koji ova stranica može pročitati: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Shapefile je više datoteka. Odaberite .shp zajedno s njegovim .shx, .dbf i .prj (držite Ctrl ili Shift da odaberete više datoteka) ili odaberite .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} nema .prj datoteku i njezini brojevi nisu geografske širine i dužine, ali odgovaraju metrima Web Mercatora (EPSG:3857), sustava koji koriste QGIS i web karte. Uvesti ih kao EPSG:3857 i pretvoriti u ovaj projekt?';
$ec_lang['lpn_shp_import_webmerc_ok']='Uvezi kao EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} navodi {theirs}, a pročitane u tom sustavu njezine koordinate padaju {km} km od ovog projekta. Pročitane kao metri Web Mercatora (EPSG:3857), sustava koji koriste QGIS i web karte, padaju tamo gdje je ovaj projekt. Uvesti ih kao EPSG:3857 i pretvoriti u ovaj projekt?';
$ec_lang['lpn_shp_import_reprojected']='Koordinate su pretvorene iz {theirs} u {ours}.';
$ec_lang['lpn_shp_import_unplaced']='Zapisa s koordinatama koje ovaj projekt ne može smjestiti, poput geografske širine izvan granice karte: {n}. Brojevi zapisa: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Jedan zapis ima koordinate koje ovaj projekt ne može smjestiti, poput geografske širine izvan granice karte. Broj zapisa: {list}.';
$ec_lang['lpn_shapes_import_none']='Ništa nije uvezeno iz {file}.';
$ec_lang['lpn_shp_import_convert_hint']='Koristite Pretvori kao… da kopirate projekt u {theirs}, zatim ponovno uvezite.';
$ec_lang['lpn_shp_import_damaged']='{file} je oštećen ili skraćen, pa ništa nije uvezeno.';
$ec_lang['lpn_shp_import_deleted']='Zapisa označenih kao izbrisani u .dbf datoteci koji nisu uvezeni: {n}.';
$ec_lang['lpn_shp_import_deleted_one']='Jedan zapis označen kao izbrisan u .dbf datoteci nije uvezen.';
$ec_lang['lpn_dxf_import_paperspace']='u prostoru papira';
$ec_lang['lpn_shapes_import_more']='i još {n}';
$ec_lang['lpn_survey_read_error']='Ta datoteka nije mogla biti pročitana s vašeg diska.';
$ec_lang['lpn_survey_cancelled']='Ništa nije stvoreno i ništa nije promijenjeno.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Ta datoteka nema ništa u sebi.';
$ec_lang['lpn_survey_err_unreadable']='Ta datoteka nije mogla biti pročitana kao popis izmjerenih točaka.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Više od jednog stupca u toj datoteci moglo bi biti {axis} ({detail}), a ova stranica ne bira između njih. Ostavite samo jedan od njih nazvan {axis} i pokušajte ponovno.';
$ec_lang['lpn_survey_err_no_points']='Nijedan redak te datoteke nije se mogao pročitati kao izmjerena točka. Pročitani retci: {detail}';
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
$ec_lang['lpn_survey_format_label']='Format datoteke:';
$ec_lang['lpn_survey_format_internal']='određeno interno';
$ec_lang['lpn_survey_create']='Stvori čvorove';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='Prvi redak je preskočen: ne imenuje nijedan stupac koji ova stranica poznaje.';
$ec_lang['lpn_survey_type_label']='Vrsta čvora:';
$ec_lang['lpn_survey_confirm_junction']='Pronađeno {n} čvor(ova). Nastaviti?';
$ec_lang['lpn_survey_confirm_reservoir']='Pronađeno {n} rezervoar(a). Nastaviti?';
$ec_lang['lpn_survey_confirm_tank']='Pronađeno {n} spremnik(a). Nastaviti?';
$ec_lang['lpn_survey_report_junction']='Uvezeno {n} čvor(ova), {m} s kotom.';
$ec_lang['lpn_survey_report_reservoir']='Uvezeno {n} rezervoar(a), {m} s kotom.';
$ec_lang['lpn_survey_report_tank']='Uvezeno {n} spremnik(a), {m} s kotom.';
$ec_lang['lpn_survey_report_clean']='Svaka točka iz datoteke uvezena je bez promjene.';
$ec_lang['lpn_survey_report_notes']='Greške i napomene uvoza:';
$ec_lang['lpn_survey_sev_error']='greška';
$ec_lang['lpn_survey_sev_warning']='upozorenje';
$ec_lang['lpn_survey_note_line']='Redak {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Premalo stupaca za navedeni format datoteke.';
$ec_lang['lpn_survey_note_coord_missing']='Ćelija {axis} je prazna.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} se ne čita kao broj.';
$ec_lang['lpn_survey_note_coord_range']='{axis} je izvan raspona koji ovaj projekt dopušta.';
$ec_lang['lpn_survey_note_bad_elev']='Nenumerička kota. Uvezeno bez kote.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Više od jednog stupca moglo bi biti kota, pa nijedan od njih nije pročitan.';
$ec_lang['lpn_survey_note_blank_rows']='Preskočeni prazni retci: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Naziv je već korišten ranije u ovoj datoteci, dodijeljen je novi naziv.';
$ec_lang['lpn_survey_note_id_taken']='Naziv je već u projektu, dodijeljen je novi naziv.';
$ec_lang['lpn_survey_note_id_invalid']='Naziv se ovdje ne može koristiti, dodijeljen je novi naziv.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Čitaj opis kao terenske šifre';
$ec_lang['lpn_survey_codes_tip']='Čitajte prvu riječ svakog opisa kao šifru iz tablice. Točke s istom šifrom linije spajaju se u jednu cijev redom u datoteci, a WL1 i WL2 su zasebne linije. +0 započinje liniju, -0 je završava, a CLO je zatvara. JPN iza kojeg slijedi naziv točke spaja se s tom točkom (Carlson), a Civil 3D to piše kao CPN.';
$ec_lang['lpn_survey_codes_col_code']='Šifra';
$ec_lang['lpn_survey_codes_col_type']='Vrsta elementa';
$ec_lang['lpn_survey_codes_add']='Dodaj šifru';
$ec_lang['lpn_survey_codes_remove']='Ukloni šifru';
$ec_lang['lpn_survey_confirm_coded']='Pronađeno: čvorova {j}, rezervoara {r}, spremnika {t} i cijevi {p}. Nastaviti?';
$ec_lang['lpn_survey_report_coded']='Uvezeno: čvorova {j}, rezervoara {r}, spremnika {t} i cijevi {p}, od čvorova s kotom {m}.';
$ec_lang['lpn_survey_note_code_unknown']='Šifra nije u tablici šifri, uvezeno kao vrsta čvora odabrana gore.';
$ec_lang['lpn_survey_note_code_two_nodes']='Više od jedne šifre čvora, korištena je prva.';
$ec_lang['lpn_survey_note_code_unread']='Nije svaka riječ šifra koju ova stranica čita, zadržano u opisu.';
$ec_lang['lpn_survey_note_vertex_text']='Nije svaka riječ šifra koju ova stranica čita, a vrh ne zadržava opis.';
$ec_lang['lpn_survey_note_join_missing']='JPN ili CPN navodi točku koje nema u ovoj datoteci ili projektu, za nju nije nacrtana cijev.';
$ec_lang['lpn_survey_note_join_no_line']='JPN ili CPN na točki bez šifre linije, za nju nije nacrtana cijev.';
$ec_lang['lpn_survey_note_pipe_one_node']='Ova linija se vraća na isti čvor bez drugog čvora između, za nju nije nacrtana cijev.';
$ec_lang['lpn_survey_note_line_one_point']='Jedina točka na svojoj liniji, iz nje nije nacrtana cijev.';
$ec_lang['lpn_survey_note_vertices']='Točke koje su postale vrhovi cijevi: {detail}. Vrh ne zadržava naziv, kotu ni opis.';
$ec_lang['lpn_survey_note_no_desc']='Terenske šifre su uključene, ali ova datoteka nema stupac opisa, pa nijedna šifra nije pročitana.';
$ec_lang['lpn_survey_note_ring_junction']='Ova točka postala je čvor da bi se prsten mogao zatvoriti.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Ova točka je na istom mjestu kao prethodni čvor, pa cijev između njih nema duljinu.';
$ec_lang['lpn_survey_note_node_on_pipe']='Ova točka leži točno na cijevi s kojom nije spojena. Ako su povezane, dodajte JPN da to navedete.';
$ec_lang['lpn_settings_demand_model']='Model potražnje';
$ec_lang['lpn_settings_demand_model_tip']='Odaberite kako čvorovi primaju protok. Model vođen potražnjom (DDA) isporučuje svaku potražnju u cijelosti, bez obzira na tlak. Model vođen tlakom (PDA) isporučuje manje od potražnje tamo gdje je tlak ispod potrebnog tlaka, a izračunava ga samo EPANET rješavač.';
$ec_lang['lpn_settings_demand_model_dda']='Vođen potražnjom';
$ec_lang['lpn_settings_demand_model_pda']='Vođen tlakom';
$ec_lang['lpn_settings_min_pressure']='Minimalni tlak';
$ec_lang['lpn_settings_min_pressure_tip']='Unesite tlak pri kojem ili ispod kojeg čvor ne prima protok. Upotrijebite jedinicu tlaka ovog projekta.';
$ec_lang['lpn_settings_req_pressure']='Potrebni tlak';
$ec_lang['lpn_settings_req_pressure_tip']='Unesite tlak pri kojem ili iznad kojeg čvor prima punu potražnju. Mora biti veći od minimalnog tlaka. Upotrijebite jedinicu tlaka ovog projekta. Ostavite prazno da se koristi zadana vrijednost EPANET-a, koja je u psi za američke jedinice protoka, a inače u metrima.';
$ec_lang['lpn_settings_pressure_exponent']='Eksponent tlaka';
$ec_lang['lpn_settings_pressure_exponent_tip']='Unesite eksponent krivulje koja raste od nultog protoka pri minimalnom tlaku do pune potražnje pri potrebnom tlaku.';
$ec_lang['lpn_result_delivered_demand']='Isporučena potražnja';
$ec_lang['lpn_result_delivered_demand_tip']='Protok koji ovaj čvor stvarno prima prema modelu potražnje vođenom tlakom. Manji je od potražnje kada je tlak ispod potrebnog tlaka.';
$ec_lang['lpn_result_demand_deficit']='Manjak potražnje';
$ec_lang['lpn_result_demand_deficit_tip']='Potražnja na ovom čvoru koja nije isporučena jer je tlak ispod potrebnog tlaka.';
$ec_lang['lpn_pda_deficit_note']='Čvorovi koji primaju manje od svoje potražnje: {n}.';
$ec_lang['lpn_diag_pda_pressures']='Potrebni tlak mora biti veći od minimalnog tlaka. Promijenite jedan od njih u Postavkama.';
$ec_lang['lpn_inp_drop_pressure_unit']='Ova datoteka navodi jedinicu tlaka različitu od one koju ova stranica čita za njezinu jedinicu protoka, a to je psi za američke jedinice, inače metri. Svaki tlak u datoteci čita se na taj način, pa provjerite postavke ventila, emitere i granice vođene tlakom koje sadrži. Redak se zadržava i zapisuje natrag.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Snimka zaslona';
$ec_lang['lpn_screenshot_tip']='Snimite sliku područja karte koje povučete, u višoj razlučivosti od zaslona. Označite je, zatim je kopirajte u izvještaj gumbom Kopiraj. Kliknite bez povlačenja da snimite cijelu kartu.';
$ec_lang['lpn_screenshot_hint']='Povucite pravokutnik preko karte ili kliknite za cijelu kartu. Esc odustaje.';
$ec_lang['lpn_screenshot_copied']='Snimka zaslona kopirana.';
$ec_lang['lpn_screenshot_saved']='Međuspremnik ovdje nije dostupan, pa je snimka zaslona preuzeta kao PNG datoteka.';
$ec_lang['lpn_screenshot_no_basemap']='Kartu ulica ili satelitsku snimku nije bilo moguće uključiti.';
$ec_lang['lpn_screenshot_failed']='Snimku zaslona nije bilo moguće napraviti.';
$ec_lang['lpn_snip_hint_free']='Povucite oko područja za izrezivanje ili kliknite za cijelu kartu. Esc odustaje.';
$ec_lang['lpn_snip_tip_rect']='Izreži pravokutnik (S)';
$ec_lang['lpn_snip_tip_free']='Izreži slobodan oblik (S)';
$ec_lang['lpn_snip_tip_mode']='Oblik izreza';
$ec_lang['lpn_snip_tip_map']='Snimka zaslona cijele karte';
$ec_lang['lpn_snip_tip_pen']='Olovka';
$ec_lang['lpn_snip_tip_eraser']='Gumica: kliknite potez da ga uklonite (E)';
$ec_lang['lpn_snip_tip_undo']='Poništi (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Ponovi (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Kopiraj (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='Veličina slike kao višekratnik područja na zaslonu. Veća je oštrija i daje veću datoteku.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Otvori aplikaciju';
$ec_lang['lpn_guide_page_desc']='Korisnički priručnik za {name}: po jedna stranica za svako poglavlje, od karte i Svojstava do scenarija, analize protupožarnog protoka i analize kritičnosti.';
$ec_lang['lpn_guide_page_what']='{name} je besplatna web-aplikacija za modeliranje vodoopskrbnih mreža, proširenje programa EPANET.';
$ec_lang['lpn_guide_page_missing']='Takvo poglavlje ne postoji. Poglavlja su navedena u nastavku.';
$ec_lang['lpn_guide_text_demands_box']='Navodi kategorije potražnje odabranog čvora, po jedan redak za svaku, s osnovnom potražnjom i obrascem potražnje svake kategorije. Gumb plus dodaje kategoriju. Kad postoji više kategorija, Osnovna potražnja u Svojstvima njihov je zbroj i samo se čita. Korisnici sjedinjeni u čvoru navedeni su sa svojom potražnjom. U scenariju je izmjena zamjena, a Baza se ne mijenja.';
$ec_lang['lpn_guide_scn_move_term']='Premještanje ili spajanje među scenarijima';
$ec_lang['lpn_guide_scn_move_def']='<p>Da biste premjestili ili spojili elemente iz jednog scenarija u drugi, otvorite njihovu Tablicu, desnim klikom otvorite kontekstni izbornik i odaberite <strong>Prikaži scenarije</strong>, a zatim u svakom scenariju postavite prekidač <strong>Aktivno</strong> i <strong>Ukloni vrijednost scenarija</strong> prema potrebi.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Ispod tablice, <strong>Rezultati po elementu</strong> navodi po jedan redak za svaki element vrste odabrane u <strong>Vrsta elementa</strong>, s po jednim stupcem za svaki označeni rezultat u svakom scenariju, na primjer tlak u svakom čvoru u Bazi, Maksimalnom danu i Vršnom satu. Scenarij s ukupnim vremenom rada čita se u vremenskom koraku prikazanom na zaslonu ili u svom posljednjem koraku ako mu se izvođenje prije završi, a svaki naslov prikazuje pročitano vrijeme. Scenarij koji se ne može riješiti zadržava prazne stupce i napomenu s razlogom, a scenarij koji nije konvergirao označen je u naslovima s (nije konvergirao). Kopiraj stavlja tablicu u međuspremnik kao tekst odvojen tabulatorima, spreman za lijepljenje u proračunsku tablicu. <strong>Preuzmi CSV</strong> sprema istu tablicu kao datoteku. Oboje sadrže jedinice u naslovima i brojeve u cijelosti, bez zaokruživanja prikazanog u okviru. Predznak protoka pokazuje samo smjer koji je rješavač pretpostavio za cijev; izvan rješavača koristan je samo za prikaz, u ovoj tablici, je li protok promijenio smjer među scenarijima.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Kad projekt ima simulaciju produljenog razdoblja, odaberite <strong>Požar zadanog trajanja</strong> pod <strong>Ispitani korak izvještavanja</strong>. <strong>Potrebni protupožarni protok</strong> tada se povlači na jednom čvoru odabranom na karti, počevši u vrijeme iz <strong>Požar počinje u</strong> i trajući koliko <strong>Trajanje požara</strong>, oboje cjelobrojni višekratnici vremenskog koraka obrasca. Cijela se simulacija pokreće na kopiji mreže i uspoređuje s istom simulacijom bez požara. Sažetak navodi održava li čvor <strong>Preostali tlak koji treba održati</strong> tijekom požara, najniži tlak bilo gdje, prazni li se ijedan spremnik i oporavlja li se sustav nakon požara. Jedna tablica daje najnižu razinu svakog spremnika, a druga tlak na čvoru požara u svakom koraku izvještavanja.</p>';
$ec_lang['lpn_ex_valves_title']='Vrste ventila, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Rezervoar na vrhu brda napaja razdjelni čvor preko PBV-a, a iz njega se granaju PRV, PSV, FCV, TCV i GPV, svaki u riješenoj mreži regulira. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_ex_extension_si_title']='Proširenje mreže u Johnson Cityju, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Model proširenja glavnog cjevovoda sa scenarijima probne kalibracije. Postojeći sustav modeliran je kao rezervoar i pumpa na temelju ispitivanja protoka na hidrantu, u Johnson Cityju, Teksas. U njega je spojena nova petlja glavnog cjevovoda od 300 mm i 200 mm. Čvor protupožarnog hidranta isporučuje 95 L/s uz preostali tlak od 14 m. Litre u sekundi, uz metre i milimetre.';
$ec_lang['lpn_ex_extension_title']='Proširenje mreže u Johnson Cityju, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Model proširenja glavnog cjevovoda sa scenarijima probne kalibracije. Postojeći sustav modeliran je kao rezervoar i pumpa na temelju ispitivanja protoka na hidrantu, u Johnson Cityju, Teksas. U njega je spojena nova petlja glavnog cjevovoda od 12 inča i 8 inča. Čvor protupožarnog hidranta isporučuje 1500 gpm uz preostali tlak od 20 psi. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_ex_well_si_title']='Zdenac i spremnik u Mundayu, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Zdenac, pumpa, nepovratni ventil, petlja i povišeni spremnik, uz 24-satnu simulaciju produljenog razdoblja i scenarije za Maksimalan dan i Vršni sat, u Mundayu, Teksas. Čvor protupožarnog hidranta isporučuje 32 L/s uz preostali tlak od 14 m. Litre u sekundi, uz metre i milimetre.';
$ec_lang['lpn_ex_well_title']='Zdenac i spremnik u Mundayu, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Zdenac, pumpa, nepovratni ventil, petlja i povišeni spremnik, uz 24-satnu simulaciju produljenog razdoblja i scenarije za Maksimalan dan i Vršni sat, u Mundayu, Teksas. Čvor protupožarnog hidranta isporučuje 500 gpm uz preostali tlak od 20 psi. Galoni po minuti, uz stope i inče.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='Kliknite da uklonite ovu zamjenu.';
$ec_lang['lpn_ovm_dot_alt']='Ova zamjena spremljena je u alternativi "{alternative}".';
$ec_lang['lpn_ovm_dot_alt_shared']='Ova zamjena spremljena je u alternativi "{alternative}", koju koriste i {list}, pa njezino uklanjanje ili uređivanje mijenja i njih.';
$ec_lang['lpn_ovm_dot_set_from']='Naslijeđeno od {name}. Kliknite da postane zamjena u ovom scenariju, s prikazanom vrijednošću.';
$ec_lang['lpn_morph_vertex']='Točka loma';
$ec_lang['lpn_morph_vertex_base']='Čvor se može promijeniti u točku loma samo u Bazi, jer su lomovi cijevi isti u svakom scenariju.';
$ec_lang['lpn_morph_vertex_base_ask']='Čvor se može promijeniti u točku loma samo u Bazi, jer su lomovi cijevi isti u svakom scenariju. Prijeći na Bazu i promijeniti vrstu?';
$ec_lang['lpn_morph_vertex_switch']='Prijeđi na Bazu i promijeni vrstu';
$ec_lang['lpn_morph_vertex_type']='{id} nije promijenjen u točku loma: samo čvor može postati točka loma.';
$ec_lang['lpn_morph_vertex_links']='{id} nije promijenjen u točku loma: spaja {n} cijevi, a točka loma pripada točno jednoj cijevi, pa čvor mora spajati točno dvije.';
$ec_lang['lpn_morph_vertex_kind']='{id} nije promijenjen u točku loma: na njega je priključena pumpa ili ventil, a točka loma pripada samo cijevi.';
$ec_lang['lpn_morph_vertex_loop']='{id} nije promijenjen u točku loma: njegove dvije cijevi spajaju isti drugi čvor, a jedna cijev ne može početi i završiti u istom čvoru.';
$ec_lang['lpn_morph_vertex_demand']='{id} nije promijenjen u točku loma: ima potražnju ili koeficijent emitera, a točka loma ih nema. Najprije ih postavite na 0.';
$ec_lang['lpn_morph_vertex_customers']='{id} nije promijenjen u točku loma: na njega su priključeni Korisnici, a točka loma ih nema.';
$ec_lang['lpn_morph_vertex_text']='{id} nije promijenjen u točku loma: uz njega je vezan Tekst.';
$ec_lang['lpn_morph_vertex_pipes']='{id} nije promijenjen u točku loma: njegove dvije cijevi razlikuju se u promjeru ili hrapavosti, a jedna cijev ne može imati oboje.';
$ec_lang['lpn_morph_vertex_own']='{id} nije promijenjen u točku loma: ima vlastitu kotu, etiketu, opis ili druge podatke, a točka loma ih nema. Najprije uklonite te podatke.';
$ec_lang['lpn_morph_vertex_clear_both']='Ukloniti kotu {elev} i potražnje {demands} na {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='Ukloniti kotu {elev} na {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='Ukloniti potražnje {demands} na {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='Ukloniti početnu kvalitetu {quality} na {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='Početna kvaliteta {quality} također se uklanja.';
$ec_lang['lpn_morph_vertex_done']='Promijenjeno u točke loma: {n}. Na svakoj su dvije cijevi sada jedna cijev, koja zadržava ID i vrijednosti prve od njih.';
$ec_lang['lpn_calc_hint']='Kad je uključeno „Izračunavaj automatski“, ova naredba nije potrebna.';
$ec_lang['lpn_calc_hint_mute']='Ne prikazuj ovo ponovno';
$ec_lang['lpn_replace_selected_only']='Samo odabrani elementi';
$ec_lang['lpn_dxf_note_headloss']='Formula gubitka tlačne visine: {formula} ({code}). ROUGHNESS je koeficijent hrapavosti te formule.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Množitelj potražnje: {n}.';
$ec_lang['lpn_dxf_sections_header']='EPANET-ovi odjeljci ove mreže: obrasci, kontrole, pravila, vremena, opcije i druge postavke koje blokovi ne mogu sadržavati. EPANET++ čita ovaj tekst natrag pri uvozu DXF-a. Ovaj tekst smijete pomaknuti ili zamrznuti njegov sloj; zadržite ga na sloju {layer}.';
$ec_lang['lpn_dxf_curve_points']='Točke krivulje tlačne visine pumpe (protok, tlačna visina)';
$ec_lang['lpn_file_import_msx']='EPANET-MSX datoteka…';
$ec_lang['lpn_file_import_msx_tip']='Priložite ovom projektu EPANET-MSX datoteku (.msx) ili prikažite već priloženu. Čuva se s projektom, zapisuje se natrag nepromijenjena, a izvodi je mehanizam EPANET-MSX u simulaciji produljenog razdoblja.';
$ec_lang['lpn_file_export_item_msx']='EPANET-MSX datoteka…';
$ec_lang['lpn_file_export_msx_tip']='Preuzmite priloženu EPANET-MSX datoteku točno onakvu kakva je uvezena.';
$ec_lang['lpn_msx_report_heading']='Priloženo: {file}';
$ec_lang['lpn_msx_report_kept']='Ova EPANET-MSX datoteka čuva se s projektom i zapisuje se natrag nepromijenjena pri izvozu EPANET-MSX datoteke. Kvaliteta vode postavljena je na Višekomponentno (EPANET-MSX) u Postavke, Izračun, Kvaliteta vode, pa simulacija produljenog razdoblja izvodi svaku vrstu iz datoteke.';
$ec_lang['lpn_msx_report_species']='Vrste u datoteci: {list}.';
$ec_lang['lpn_msx_report_no_species']='U datoteci nije navedena nijedna vrsta.';
$ec_lang['lpn_msx_too_big']='{file} je prevelika za pohranu u pregledniku, pa nije priložena.';
$ec_lang['lpn_msx_report_missing']='ID-ovi u datoteci kojih ova mreža nema: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} ne izgleda kao EPANET-MSX datoteka: nema odjeljak [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Priložena EPANET-MSX datoteka: {file}';
$ec_lang['lpn_msx_removed']='{file} je uklonjena iz ovog projekta.';
$ec_lang['lpn_quality_msx']='Višekomponentno (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Vrste';
$ec_lang['lpn_quality_msx_species_tip']='Vrsta EPANET-MSX koju prikazuju boje karte, ploča Tablice i ploča Grafikon. Svaka vrsta iz datoteke izračunava se u istom pokretanju, pa promjena ovoga ne traži novo pokretanje. Vrijednosti su u jedinicama koje deklarira EPANET-MSX datoteka: masa po litri za vrstu u vodi, masa po jedinici površine za vrstu na stijenci.';
$ec_lang['lpn_quality_msx_none']='Ovom projektu nije priložena nijedna EPANET-MSX datoteka. Priložite je pomoću Datoteka, Uvezi, Mreža, EPANET-MSX datoteka.';
$ec_lang['lpn_result_msx_tip']='Vrijednost ove vrste EPANET-MSX, koju je izračunao mehanizam EPANET-MSX, u jedinicama koje deklarira EPANET-MSX datoteka. Za vod je to prosjek duž voda.';
$ec_lang['lpn_inpup_ask_title']='Uvezi {file}';
$ec_lang['lpn_inpup_lead']='Odaberite kamo uvesti ovu EPANET datoteku: u novi projekt ili u ovaj projekt.\n\nPri uvozu se elementi podudaraju prema ID-u. Vrijednosti se mijenjaju na elementima koji se podudaraju, elementi koji se nalaze samo u datoteci dodaju se, a elementi koji se nalaze samo u ovom projektu ostaju nepromijenjeni.';
$ec_lang['lpn_inpup_how']='U ovom se projektu elementi podudaraju prema ID-u. Vrijednosti se mijenjaju na elementima koji se podudaraju, elementi koji se nalaze samo u datoteci dodaju se, a elementi koji se nalaze samo u ovom projektu ostaju nepromijenjeni.';
$ec_lang['lpn_inpup_base_note']='Odabir Baze ne uklanja nijednu zamjenu scenarija.';
$ec_lang['lpn_inpup_btn_new']='Novi projekt';
$ec_lang['lpn_inpup_btn_project']='Ovaj projekt, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, sada otvoren';
$ec_lang['lpn_inpup_btn_newscn']='Novi scenarij, podređen scenariju {parent}';
$ec_lang['lpn_inpup_newscn_name']='Naziv, ako odaberete novi scenarij';
$ec_lang['lpn_inpup_new_scn']='Izrađen je scenarij {scenario}, podređen scenariju {parent}, i otvoren.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Novi scenarij';
$ec_lang['lpn_inpup_new_scn_basic']='Izrađen je scenarij {scenario} i otvoren.';
$ec_lang['lpn_inpup_new_none']='Nijedan scenarij nije izrađen.';
$ec_lang['lpn_survey_where_title']='Uvezi izmjerene točke';
$ec_lang['lpn_survey_where_lead']='Svaka točka postaje čvor. Odaberite kamo idu čvorovi.';
$ec_lang['lpn_survey_where_note']='U scenariju su čvorovi neaktivni u Bazi, a aktivni samo ondje. Odabirom Baze dodaju se u Bazu, pa ih nasljeđuje svaki scenarij.';
$ec_lang['lpn_inpup_title']='Ažuriraj iz EPANET datoteke';
$ec_lang['lpn_gjup_lead']='Odaberite kamo uvesti ovu GeoJSON datoteku: u novi projekt ili u ovaj projekt.\n\nPri uvozu se elementi podudaraju prema ID-u. Vrijednosti se mijenjaju na elementima koji se podudaraju, elementi koji se nalaze samo u datoteci dodaju se, a elementi koji se nalaze samo u ovom projektu ostaju nepromijenjeni.';
$ec_lang['lpn_gjup_title']='Ažuriraj iz GeoJSON datoteke';
$ec_lang['lpn_gjup_h_notes']='Napomene uz uvoz';
$ec_lang['lpn_inpup_heading']='Uvezeno {file} u {scenario} projekta {project}';
$ec_lang['lpn_inpup_counts']='Promijenjene vrijednosti ({n}), na elementima ({m}). Dodani elementi ({a}). Zadržani elementi kojih nema u datoteci ({k}).';
$ec_lang['lpn_inpup_undo']='Poništi sve to vraća u jednom koraku.';
$ec_lang['lpn_inpup_nothing']='Svaka vrijednost u datoteci koja se podudara s elementom ovdje već je ista u {scenario}.';
$ec_lang['lpn_inpup_status']='Uvezeno {file} u {scenario} projekta {project}. Promijenjene vrijednosti ({n}). Dodani elementi ({a}).';
$ec_lang['lpn_inpup_h_changed']='Promijenjene vrijednosti';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} u {new}';
$ec_lang['lpn_inpup_more']='još {n}';
$ec_lang['lpn_inpup_blank']='prazno';
$ec_lang['lpn_inpup_h_added']='Dodani elementi';
$ec_lang['lpn_inpup_h_kept']='Zadržano, nije u datoteci';
$ec_lang['lpn_inpup_h_na']='Nije primijenjeno';
$ec_lang['lpn_inpup_na_general']='Datoteka sadrži i {items}. Nisu primijenjeni.';
$ec_lang['lpn_inpup_na_type']='Datoteka navodi drukčiju vrstu za ove elemente, pa nijedna njihova vrijednost nije promijenjena: {ids}';
$ec_lang['lpn_inpup_na_owned']='Vrsta cijevi navodi neke vrijednosti ovih cijevi, pa te vrijednosti nisu promijenjene: {ids}';
$ec_lang['lpn_inpup_na_roughness']='Hrapavost nije primijenjena jer ovaj projekt koristi formulu Darcy-Weisbach, a hrapavost se u tom slučaju ne uspoređuje.';
$ec_lang['lpn_inpup_na_geo']='Elementi samo u datoteci ({n}) nisu dodani jer datoteka i ovaj projekt koriste različite koordinatne sustave.';
$ec_lang['lpn_inpup_na_refs']='Ovi dodani elementi upućuju na obrazac ili krivulju koje ovaj projekt nema, pa je upućivanje izostavljeno: {ids}';
$ec_lang['lpn_inpup_na_msx']='Datoteka .msx odabrana uz ovu datoteku nije pročitana. Da biste je priložili ovom projektu, odaberite je samu.';
$ec_lang['lpn_inpup_refused_heading']='Ništa nije promijenjeno u {project}.';
$ec_lang['lpn_inpup_refused_lead']='Jedinice datoteke razlikuju se od jedinica ovog projekta, a ova stranica ne pretvara brojeve u datoteci. Uvezite datoteku kao novi projekt ili otvorite projekt koji koristi iste jedinice.';
$ec_lang['lpn_inpup_unit_row']='{family}: datoteka koristi {file}, a ovaj projekt koristi {project}.';
$ec_lang['lpn_inpup_method_row']='Formula gubitka tlačne visine: datoteka koristi {file}, a ovaj projekt koristi {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='Formula gubitka tlačne visine u datoteci razlikuje se od formule ovog projekta, a ova stranica ne pretvara vrijednosti hrapavosti. Uvezite datoteku kao novi projekt ili otvorite projekt koji koristi istu formulu.';
$ec_lang['lpn_inpup_refused_lead_both']='Jedinice i formula gubitka tlačne visine u datoteci razlikuju se od onih u ovom projektu, a ova stranica ne pretvara brojeve u datoteci. Uvezite datoteku kao novi projekt ili otvorite projekt koji koristi iste jedinice i formulu.';
$ec_lang['lpn_inpup_failed']='Ažuriranje je prekinuto prije završetka, pa ništa u {project} nije promijenjeno. Uvezite datoteku kao novi projekt da biste je otvorili. Razlog: {reason}';
$ec_lang['lpn_inpup_i_positions']='položaji postojećih elemenata';
$ec_lang['lpn_inpup_i_connections']='spojevi';
$ec_lang['lpn_inpup_i_descriptions']='opisi';
$ec_lang['lpn_inpup_i_patterns']='obrasci';
$ec_lang['lpn_inpup_i_curves']='krivulje';
$ec_lang['lpn_inpup_i_controls']='kontrole';
$ec_lang['lpn_inpup_i_rules']='pravila';
$ec_lang['lpn_inpup_i_options']='opcije';
$ec_lang['lpn_roughness_method_note']='⚠ Cijevi s hrapavošću izvan uobičajenog raspona za {method}: {n}. Vrijednosti su nepromijenjene i možda su unesene za drugu metodu trenja.';
$ec_lang['lpn_field_cv_tip']='Ova cijev propušta vodu samo od svog početnog do završnog čvora, kao nepovratni ventil. Ako bi se protok okrenuo, cijev se zatvara dok opet ne može teći naprijed. EPANET ovo stanje naziva CV.';
$ec_lang['lpn_theme_hc']='Visoki kontrast';
$ec_lang['lpn_theme_amber']='Jantarna';
$ec_lang['lpn_theme_green']='Zelena';
$ec_lang['lpn_theme_platinum']='Platina';
$ec_lang['lpn_theme_rounded']='Zaobljena';
$ec_lang['lpn_theme_desktop']='Radna površina';
$ec_lang['lpn_theme_newspaper']='Novine';
$ec_lang['lpn_theme_arcade']='Arkada';
$ec_lang['lpn_theme_space']='Svemir';
$ec_lang['lpn_theme_prairie']='Prerija';
$ec_lang['lpn_ovl_clear_same']='Ukloni zamjene jednake naslijeđenima';
$ec_lang['lpn_ovl_clear_same_ask']='Ukloniti zamjene scenarija {name} koje su jednake naslijeđenoj vrijednosti (ukupno {n})? Svaka vrijednost ostaje kakva jest i ponovno se nasljeđuje. Poništi to vraća.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Ukloni vraća {value}, {source}.';
$ec_lang['lpn_settings_held_from']='vrijednost u {parent}';
$ec_lang['lpn_settings_held_default']='zadana vrijednost';
$ec_lang['lpn_settings_held_none']='bez teksta';
$ec_lang['lpn_dem_scenario']='Kote upisane ovdje zamjene su u scenariju {scenario}.';
$ec_lang['lpn_dem_base']='Kote upisane ovdje idu u Bazu, pa ih nasljeđuje svaki scenarij koji nije zamijenio kotu.';
$ec_lang['lpn_settings_grp_size']='Veličina';
$ec_lang['lpn_settings_grp_angle']='Kut';
$ec_lang['lpn_settings_grp_zoom']='Zumiranje';
$ec_lang['lpn_settings_grp_positions']='Položaji';
$ec_lang['lpn_settings_grp_thematic']='Tematski';
$ec_lang['lpn_time_run_unbalanced']='Vremenski koraci nisu uravnoteženi ({n}).';
$ec_lang['lpn_time_run_warnings']='Upozorenja ({n}).';
$ec_lang['lpn_time_run_see_report']='Pogledajte {report}.';
$ec_lang['lpn_scncmp_progress']='Rješavanje scenarija {done} od {total}…';
$ec_lang['lpn_scncmp_stopped']='Zaustavljeno nakon {done} od {total} scenarija. Rezultati u nastavku su već završeni.';
$ec_lang['lpn_scnres_title']='Rezultati po elementu';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Označite barem jedan rezultat za prikaz.';
$ec_lang['lpn_scnres_empty']='Ovaj projekt nema nijedan od ovih elemenata.';
$ec_lang['lpn_scnres_time_note']='Scenarij s ukupnim vremenom rada čita se u vremenskom koraku prikazanom na zaslonu, {time}, ili u svom posljednjem koraku ako mu se izvođenje prije završi. Svaki naslov prikazuje pročitano vrijeme.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(ustaljeno stanje)';
$ec_lang['lpn_scnres_not_converged']='(nije konvergirao)';
$ec_lang['lpn_scnres_not_converged_note']='Stupac označen s {mark} prikazuje posljednje rezultate koje je rješavač dosegnuo prije nego što je stao bez konvergencije.';
$ec_lang['lpn_scnres_failed']='{scenario} nije bilo moguće riješiti, pa su njegovi stupci prazni. {why}';
$ec_lang['lpn_scnres_flow_tip']='Predznak protoka unutarnji je predznak smjera rješavača. Izvan rješavača služi samo za prikaz ovdje je li protok promijenio smjer među scenarijima.';
$ec_lang['lpn_scnres_stale']='Izračunavaj automatski je isključeno, pa su rezultati na karti i u ploči Tablice iz ranijeg rješavanja. Stupci za {scenario} ovdje riješeni su iz trenutnih ulaznih podataka i mogu se od njih razlikovati.';
$ec_lang['lpn_report_copy_html']='Kopiraj HTML';
$ec_lang['lpn_demand_cats']='Potražnja: kategorije';
$ec_lang['lpn_demand_total_tip']='Zbroj osnovnih potražnji svih kategorija potražnje u ovom čvoru. Da biste promijenili kategoriju, otvorite okvir Potražnja: kategorije.';
$ec_lang['lpn_when']='Ispitani korak izvještavanja';
$ec_lang['lpn_when_now']='Korak izvještavanja na zaslonu';
$ec_lang['lpn_when_hour']='Odabrani korak izvještavanja';
$ec_lang['lpn_when_minp']='Korak izvještavanja s najnižim tlakom';
$ec_lang['lpn_when_all']='Svaki korak izvještavanja, najnepovoljniji slučaj';
$ec_lang['lpn_when_step']='Korak izvještavanja';
$ec_lang['lpn_when_run']='Cijelo pokretanje';
$ec_lang['lpn_dur_option']='Požar zadanog trajanja';
$ec_lang['lpn_dur_start']='Požar počinje u';
$ec_lang['lpn_dur_junction']='Čvor požara';
$ec_lang['lpn_dur_junction_none']='Nijedan nije odabran. Odaberite jedan čvor na karti.';
$ec_lang['lpn_dur_junction_many']='Odabrano ih je više. Odaberite jedan čvor na karti.';
$ec_lang['lpn_dur_length']='Trajanje požara';
$ec_lang['lpn_dur_length_tip']='Sati i minute, primjerice 2:00. Protupožarni protok je Potrebni protupožarni protok, povučen na jednom čvoru odabranom na karti od početnog vremena toliko dugo. Cijela simulacija produljenog razdoblja pokreće se na kopiji mreže i uspoređuje s istim pokretanjem bez požara. Početak i trajanje moraju biti cjelobrojni višekratnici vremenskog koraka obrasca. Smatra se da se sustav oporavio kad se u posljednjem koraku izvještavanja nijedan čvor ne razlikuje za više od oko 0,14 psi (1 kPa), a nijedan spremnik za više od oko 0,3 ft (0,1 m) od pokretanja bez požara.';
$ec_lang['lpn_dur_no_junction']='Odaberite jedan čvor za požar.';
$ec_lang['lpn_dur_bad_time']='Početak i trajanje moraju biti cjelobrojni višekratnici vremenskog koraka obrasca, {step}, a požar mora početi unutar pokretanja.';
$ec_lang['lpn_dur_head']='Protupožarni protok od {flow} na čvoru {id}, od {start} do {end}.';
$ec_lang['lpn_dur_holds']='✓ Čvor {id} tijekom požara održava najmanje {pressure}, iznad preostalog tlaka od {residual}, u {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Na čvoru {id} isporučuje se samo {delivered} od protupožarnog protoka {flow}, u {time}, pa preostali tlak nije ispitivanje tog požara.';
$ec_lang['lpn_dur_fails']='⚠ Čvor {id} tijekom požara pada na {pressure}, ispod preostalog tlaka od {residual}, u {time}.';
$ec_lang['lpn_dur_lowest']='Najniži tlak bilo gdje je {pressure}, na čvoru {id}, u {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Nijedan se spremnik ne prazni.';
$ec_lang['lpn_dur_empties']='⚠ Spremnik {id} prazni se u {time}. Tlakovi od tog koraka nadalje ne čitaju se.';
$ec_lang['lpn_dur_recovers']='✓ Sustav se oporavlja nakon požara: u {time}, posljednjem koraku izvještavanja, nijedan se čvor ne razlikuje od pokretanja bez požara za više od {pressure}, a nijedan spremnik za više od {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ U {time}, posljednjem koraku izvještavanja, spremnik {id} nije se vratio na svoju razinu bez požara. Razlika je {level}, uz dopušteno odstupanje od {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ U {time}, posljednjem koraku izvještavanja, čvor {id} nije se vratio na svoj tlak bez požara. Razlika je {pressure}, uz dopušteno odstupanje od {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='Požar traje do kraja pokretanja, pa se oporavak nakon njega ne procjenjuje.';
$ec_lang['lpn_dur_recovery_cut']='Pokretanje je stalo prije kraja, pa se oporavak nakon požara ne procjenjuje.';
$ec_lang['lpn_dur_col_pressure']='Tlak na čvoru požara';
$ec_lang['lpn_dur_col_nofire']='Tlak bez požara';
$ec_lang['lpn_dur_col_low']='Najniža dosegnuta razina';
$ec_lang['lpn_col_level']='Razina';
$ec_lang['lpn_dur_col_margin']='Iznad najmanje dubine vode';
$ec_lang['lpn_dur_col_drop']='Pad od početka';
$ec_lang['lpn_dur_col_end']='Razina na kraju';
$ec_lang['lpn_dur_col_end_nofire']='Razina na kraju bez požara';
$ec_lang['lpn_crit_col_hours']='Sati ispod minimuma';
$ec_lang['lpn_crit_col_stopped']='Pokretanje stalo u';
$ec_lang['lpn_crit_col_empty']='Spremnik se prazni';
$ec_lang['lpn_ds_run_note']='Procijenjeno tijekom cijelog pokretanja, u svakom koraku izvještavanja.';
$ec_lang['lpn_ds_limit_at']='Mjerodavni korak izvještavanja: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ Pri skali potražnje {m} spremnik se prazni u {time}.';
$ec_lang['lpn_ds_lowest_at_time']='Pri skali potražnje {m} najniži tlak je {pressure}, na čvoru {id}, u {time}.';
$ec_lang['lpn_crit_run_note']='Svaki ispad pokrenut je tijekom cijele simulacije (koraka izvještavanja: {n}).';
$ec_lang['lpn_ff_working_steps']='Radi: korak izvještavanja {step} od {steps}, čvor {done} od {total}.';
$ec_lang['lpn_ff_col_hour']='Korak najmanjeg protoka';
$ec_lang['lpn_ds_col_hour']='Korak najnižeg tlaka';
$ec_lang['lpn_ff_no_steps']='Spremnik se prazni u {time}, prije nego što je prvi korak izvještavanja mogao biti ispitan, pa nijedan korak nije ispitan.';
$ec_lang['lpn_ff_tank_empties']='Spremnik se prazni u {time}; koraci od tada nadalje nisu ispitani.';
$ec_lang['lpn_crit_col_lowest_tip']='Čita se samo prije nego što se spremnik isprazni. Nakon tog koraka čvorovi ostali bez izvora prijavljuju besmislene tlakove; stupac Spremnik se prazni daje korak.';
$ec_lang['lpn_crit_empty_note']='Najniži tlakovi čitaju se prije nego što se spremnik isprazni. Čvorovi ispod minimuma uključuju one ostale bez izvora od tog koraka nadalje.';
$ec_lang['lpn_ff_at_step']='Ispitano u koraku izvještavanja {time}.';
$ec_lang['lpn_ff_at_minp']='Ispitano u {time}, koraku izvještavanja s najnižim tlakom među ispitanim čvorovima.';
$ec_lang['lpn_ff_at_all']='Najnepovoljniji od {n} koraka izvještavanja. Svaki redak prikazuje korak s najmanjim raspoloživim protokom za taj čvor.';
$ec_lang['lpn_ff_col_more']='Koliko drugih';
$ec_lang['lpn_crit_col_unserved_peak']='Najveća neopskrbljena potražnja';
$ec_lang['lpn_file_import_dxfnet']='DXF datoteka…';
$ec_lang['lpn_file_import_dxfnet_tip']='Izradite novi projekt iz DXF datoteke koju je izvezla ova stranica. Blokovi i polilinije na slojevima koji počinju s C-WATR-MODL- čitaju se sa svojim atributima. Sve ostalo u crtežu navodi se i ne čita.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Ovi slojevi ne počinju s {prefix}, pa ništa na njima nije pročitano.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Nazivi ovih slojeva počinju s {prefix}, ali iza njih ne slijedi šifra elementa koju ova stranica zapisuje (NODE, LINK, RESV, TANK, PUMP, VALV ili CUST), a zatim alternativa, pa ništa na njima nije pročitano.';
$ec_lang['lpn_dxfnet_note_alternative']='Ovi slojevi pripadaju drugoj alternativi, a ne {alt}, koja je pročitana, pa ništa na njima nije pročitano.';
$ec_lang['lpn_dxfnet_note_alt_read']='Crtež nema alternativu BASE. Pročitana je alternativa {alt}.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Ove pumpe navode ID krivulje koji druga pumpa koristi s drukčijim točkama. Zadržana je prva krivulja.';
$ec_lang['lpn_dxfnet_note_shapes']='Ovi slojevi sadrže Likove, koje ovaj uvoz ne čita. Za njih koristite Uvezi, Likovi, DXF datoteka.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Ovi objekti nisu vrsta koju ovaj uvoz čita na njihovu sloju i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_paper_space']='Objekti u papirnom prostoru nisu pročitani: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Ove oznake atributa nisu one koje ova stranica zapisuje za njihov blok, pa njihove vrijednosti nisu uvezene.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Ovi blokovi nisu blok koji ova stranica zapisuje za njihov sloj i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_bad_id']='Ovi elementi imaju ID koji je prazan, dulji od 31 znaka ili sadrži razmak, točku sa zarezom ili navodnik i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_dup_id']='Ove ID-ove navodi više od jednog elementa iste vrste. Uvezen je samo prvi.';
$ec_lang['lpn_dxfnet_note_no_position']='Ovi blokovi nemaju upotrebljiv položaj i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Ove polilinije nemaju blok na sredini koji navodi ID i svojstva voda i nisu uvezene.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Ovi blokovi voda nemaju poliliniju kroz sredinu i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Ovi priključci završavaju ondje gdje nema bloka korisnika i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Ovi vodovi imaju kraj u kojem dva čvora leže na istoj točki, pa se ne može odrediti u kojem čvoru vod završava, i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Ovi vodovi imaju kraj u kojem nema čvora i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_end_loop']='Ovi vodovi počinju i završavaju u istom čvoru i nisu uvezeni.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Ove pumpe ne navode krivulju tlačne visine, pa Izračunaj neće dati izvorne rezultate dok se svakoj ne dodijeli krivulja.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Tekst s uputama navodi koordinatni sustav koji ova stranica ne poznaje, pa je crtež otvoren kao mreža, bez mjesta na karti.';
$ec_lang['lpn_dxfnet_note_method']='Formula gubitka tlačne visine nije u datoteci, pa je pretpostavljena Hazen-Williams. Vrijednosti hrapavosti pročitane su kao Hazen-Williams C.';
$ec_lang['lpn_dxfnet_note_geo_export']='Ovaj crtež izvezen je iz projekta u geografskoj širini i dužini. Otvara se u {crs}, u metrima, na istom mjestu na karti.';
$ec_lang['lpn_dxfnet_note_sections_read']='EPANET odjeljci ugrađeni u crtež su pročitani: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='EPANET odjeljci ugrađeni u crtež nisu se mogli pročitati kao EPANET datoteka, pa nijedan nije uvezen.';
$ec_lang['lpn_dxfnet_count_nodes']='Čvorovi, rezervoari i spremnici: {n}.';
$ec_lang['lpn_dxfnet_count_links']='Cijevi, pumpe i ventili: {n}.';
$ec_lang['lpn_dxfnet_count_customers']='Korisnici: {n}.';
$ec_lang['lpn_dxfnet_held_custom']='prilagođena svojstva';
$ec_lang['lpn_dxfnet_held_text']='tekstovi na karti i ručno postavljeni položaji oznaka';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Crtež navodi ove jedinice, koje ova stranica ne poznaje. Za njih su zadržane jedinice koje su u uporabi.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Crtež navodi koordinate u {coord}, a duljine u {length}. Koordinate su pročitane kao {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Priključci ovih korisnika ne počinju na cijevi ni u čvoru. Korisnici su postavljeni bez spoja.';
$ec_lang['lpn_dxfnet_note_not_held']='DXF datoteka ne sadrži ovo, pa ništa od toga nije uvezeno:';
$ec_lang['lpn_dxfnet_none']='Ništa nije uvezeno iz {file}. Nema blokova na slojevima koji počinju s {prefix} i koje ova stranica može pročitati.';
$ec_lang['lpn_dxfnet_report_lead']='Što nije pročitano i svaka promjena učinjena tijekom uvoza navedeni su u nastavku, sa slojem, blokom ili ID-om na koji se odnose:';
$ec_lang['lpn_shapes_every_scenario']='Likovi se pojavljuju u svakom scenariju.';
$ec_lang['lpn_shapes_this_scenario']='Likovi se pojavljuju samo u {scenario}.';
$ec_lang['lpn_library_import_every_scenario']='Može ih koristiti svaki scenarij.';
$ec_lang['lpn_menu_back']='Natrag';
$ec_lang['lpn_diag_valve_conflict']='Ovi regulacijski ventili međusobno su spojeni na način koji EPANET ne dopušta, primjerice dva redukcijska ventila tlaka u nizu. Umetnite kratku cijev među njih:';
$ec_lang['lpn_diag_gpv_curve_order']='Krivulje gubitka tlačne visine ovih ventila opće namjene ne mogu se pročitati: svaki protok mora biti veći od prethodnog, a krivulja s jednom točkom traži protok veći od nule:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Ovi ventili opće namjene imaju krivulju gubitka tlačne visine samo s jednom točkom, pa je njihov gubitak tlačne visine uzet kao razmjeran protoku, kroz tu točku: {ids}';
$ec_lang['lpn_gis_title']='Pozadinski slojevi s GIS poslužitelja';
$ec_lang['lpn_gis_unlocatable']='Pozadinski slojevi traže projekt koji je smješten na Zemlji.';
$ec_lang['lpn_gis_kind']='Vrsta poslužitelja';
$ec_lang['lpn_gis_kind_xyz']='URL pločica';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Adresa poslužitelja';
$ec_lang['lpn_gis_wms_layers']='Nazivi WMS slojeva (odvojeni zarezom)';
$ec_lang['lpn_gis_add']='Dodaj sloj';
$ec_lang['lpn_gis_menu']='Dodaj sloj…';
$ec_lang['lpn_gis_draw']='Prikaži';
$ec_lang['lpn_gis_opacity']='Neprozirnost';
$ec_lang['lpn_gis_note']='Dodavanje sloja šalje područje na zaslonu i vašu IP adresu poslužitelju koji navedete. Otvaranje projekta koji sadrži sloj šalje ih ponovno.';
$ec_lang['lpn_gis_err_address']='Adresa poslužitelja mora početi s https://.';
$ec_lang['lpn_gis_err_template']='URL pločice mora sadržavati {z}, {x} i {y}.';
$ec_lang['lpn_gis_err_layers']='Unesite barem jedan naziv WMS sloja.';
$ec_lang['lpn_gis_err_mapserver']='ArcGIS adresa mora završavati s /MapServer.';
$ec_lang['lpn_gis_unreachable']='nedostupan';
$ec_lang['lpn_gis_failed']='{host} nije vratio sliku karte. Njegov sloj nije nacrtan.';
$ec_lang['lpn_screenshot_no_gis']='Pozadinski sloj s GIS poslužitelja nije se mogao uključiti.';
$ec_lang['lpn_export_holds_scenario']='Sadrži samo scenarij {scenario}.';
$ec_lang['lpn_export_holds_base']='Sadrži samo scenarij Baza.';
$ec_lang['lpn_geojson_results_other']='Rezultati nisu uključeni jer rezultati na zaslonu pripadaju scenariju {scenario}.';
$ec_lang['lpn_survey_added_scenario']='Čvorovi su dodani u {scenario}. U Bazi su neaktivni.';
$ec_lang['lpn_pane_pasted_scenario']='Te vrijednosti zamjene su u scenariju {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Nove zamjene ({n}).';
$ec_lang['lpn_run_of_scenario']='Rezultati scenarija {scenario}.';
$ec_lang['lpn_calib_scenario']='Uspoređeno s rezultatima scenarija {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Alternative pohranjene u ovom projektu nisu u datoteci.';
$ec_lang['lpn_export_confirm_title']='Izvezi {format}';
$ec_lang['lpn_noscn_lead']='Ovaj projekt ima scenarija: {n}, ali {format} nema scenarije ni alternative.';
$ec_lang['lpn_noscn_fmt_inp']='EPANET datoteka';
$ec_lang['lpn_noscn_fmt_geojson']='GeoJSON datoteka';
$ec_lang['lpn_noscn_fmt_dxf']='DXF datoteka';
$ec_lang['lpn_export_goes_scenario']='Izvozi se scenarij "{scenario}" pod jedinstvenim nazivom datoteke.';
$ec_lang['lpn_export_goes_base']='Izvozi se scenarij Baza.';
$ec_lang['lpn_export_receipt_heading']='Izvezeno {file} iz {scenario} projekta {project}.';
$ec_lang['lpn_export_receipt_note']='Ovo je izvoz, a ne spremanje: ovaj projekt nije povezan s datotekom.';
$ec_lang['lpn_dxf_exported_geo_tail']='Njegove su koordinate u {crs}, u metrima, a ne u geografskoj širini i dužini.';
$ec_lang['lpn_field_auto_length']='Automatska duljina';
$ec_lang['lpn_edit_pipetypes']='Uredi vrste…';
$ec_lang['lpn_edit_fittings']='Uredi armature…';
$ec_lang['lpn_edit_curves']='Uredi krivulje…';
$ec_lang['lpn_field_tank_level_short']='Početna dubina';
$ec_lang['lpn_field_tank_minlevel_short']='Najmanja dubina';
$ec_lang['lpn_field_tank_maxlevel_short']='Najveća dubina';
$ec_lang['lpn_field_active_short']='Aktivan';
$ec_lang['lpn_field_cv_short']='Nepovratni ventil';
$ec_lang['lpn_field_km_short_tip']='Koeficijent lokalnog (manjeg) gubitka, k: tlačna visina izgubljena na armaturi i lomovima duž cijevi, kao višekratnik brzinske visine.';
$ec_lang['lpn_field_km_fittings_tip']='Koeficijent lokalnog (manjeg) gubitka, k: zbroj koeficijenata popisa armatura odabranog gore. Odaberite „Nije odabran popis armatura“ da upišete vrijednost.';
$ec_lang['lpn_field_valve_km_short_tip']='Koeficijent lokalnog (manjeg) gubitka, k: gubitak kroz tijelo ventila kad je potpuno otvoren, kao višekratnik brzinske visine, uz svaki gubitak od postavke ventila. Upišite 0 da ga zanemarite.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Koeficijent reakcije u masi vode: brzina reakcije u masi vode u ovoj cijevi (vidi EPANET pomoć). Negativan broj razgrađuje kemikaliju, a pozitivan je povećava. Prazno znači da se koristi koeficijent postavljen za cijelu mrežu u Postavke, Izračun, Kvaliteta vode.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Koeficijent reakcije na stijenci: brzina reakcije na stijenci ove cijevi (vidi EPANET pomoć). Negativan broj razgrađuje kemikaliju. Prazno znači da se koristi koeficijent postavljen za cijelu mrežu u Postavke, Izračun, Kvaliteta vode.';
$ec_lang['lpn_reaction_tank_short_tip']='Koeficijent reakcije: brzina reakcije u vodi u ovom spremniku, u 1/dan. Negativan broj razgrađuje kemikaliju, a pozitivan je povećava. Prazno znači da se koristi koeficijent reakcije u masi vode postavljen za cijelu mrežu u Postavke, Izračun, Kvaliteta vode.';
$ec_lang['lpn_field_tank_level_short_tip']='Početna dubina: dubina vode u spremniku na početku pokretanja, mjerena od dna spremnika.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Najmanja dubina: najmanja dopuštena dubina vode u spremniku, mjerena od dna spremnika.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Najveća dubina: najveća dopuštena dubina vode u spremniku, mjerena od dna spremnika.';
$ec_lang['lpn_field_auto_length_tip']='Automatska duljina: kad je označeno, duljina se mjeri po nagibu: duž nacrtane linije, s usponom ili padom između kota dvaju krajeva, i prati crtež kad se čvor pomakne ili se promijeni kota kraja. Uklonite oznaku da upišete vlastitu duljinu.';
$ec_lang['u_millifeet']='milistopa';
$ec_lang['lpn_pane_paste_text_no_words']='Redak {row}: novi Tekst treba riječi.';
$ec_lang['lpn_field_tank_minvol']='Najmanji volumen';
$ec_lang['lpn_field_tank_minvol_tip']='Volumen vode u spremniku pri njegovoj najmanjoj dubini, u jedinici volumena, za spremnik s kosim ili zakrivljenim dnom; 0 koristi promjer spremnika i najmanju dubinu, a krivulja volumena ima prednost.';
$ec_lang['lpn_field_tank_overflow']='Može prelijevati';
$ec_lang['lpn_field_tank_overflow_tip']='Odaberite Da da pun spremnik prelije ono što ne može primiti, pa cijev u njega ostaje otvorena. Odaberite Ne da se cijev u pun spremnik zatvori. Ovu postavku koristi samo simulacija produljenog razdoblja.';
$ec_lang['lpn_popup_boxtitle_of']='Svojstva: {asset}';
$ec_lang['lpn_ovm_push_ask']='Premjestiti ovu zamjenu više, u {target}?';
$ec_lang['lpn_ovm_push_others']=' Promijenit će se {n} scenarija koji je nasljeđuju.';
$ec_lang['lpn_ovm_push_ask_cur']='Premjestiti ovu zamjenu više? Trenutačna vrijednost u {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Premjesti ovu zamjenu više';
$ec_lang['lpn_export_table_scn_keeps']='Uz odabir Sve, datoteka sadrži po jedan list za svaki scenarij. Nadređeni scenariji, alternative i nasljeđivanje nisu u datoteci.';
$ec_lang['lpn_contour_follows']='Koristi postavke projekta „{link}”.';
$ec_lang['lpn_contour_none_note']='Nema što prikazati: „Boji čvorove prema” postavljeno je na „Bez boje”.';
$ec_lang['lpn_file_export_item_wtg']='.wtg datoteka…';
$ec_lang['lpn_file_export_wtg_tip']='Preuzmite ovu mrežu kao .wtg projekt: .wtg datoteku i njezinu bazu .wtg.sqlite, zajedno u jednoj .zip datoteci.';
$ec_lang['lpn_wtg_export_lost_lead']='Ovaj izvoz još ne zapisuje sljedeće:';
$ec_lang['lpn_wtg_export_lost_quality']='Kvaliteta vode: analiza, reakcije, izvori i miješanje u spremniku.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Obrazac cijene energije koji projekt ne definira.';
$ec_lang['lpn_wtg_export_lost_rules']='Kontrole temeljene na pravilima koje nisu zapisane (pravila {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Kontrole prema tlaku u čvoru ili drugom uvjetu (vodovi {ids}). Svaka je zapisana kao stalna vremena na satu u kojima je EPANET izračun otvorio ili zatvorio vod.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Model miješanja u spremniku (spremnici {ids}). Spremnici se zapisuju kao potpuno izmiješani.';
$ec_lang['lpn_wtg_export_lost_positions']='Stvarni položaji na karti. Elementi se postavljaju u stopama u jednom mjerilu, pa crtež zadržava oblik, ali ne i položaj.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Množitelj potražnje {value}, kao postavka. Svaka potražnja zapisuje se već pomnožena njime.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Model potražnje {value} (analiza uz tlakom određenu potražnju). Nije zapisan, pa pokretanje koristi potražnje kako su navedene.';
$ec_lang['lpn_wtg_export_lost_texts']='Tekst na karti.';
$ec_lang['lpn_wtg_export_lost_backdrop']='Pozadinska slika.';
$ec_lang['lpn_wtg_export_t_layout']='Predložak izvoza ne odgovara strukturi datoteka koje ovaj izvoz zapisuje.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='Ventil {id} u ovom projektu nema krivulju gubitka tlačne visine.';
$ec_lang['lpn_wtg_export_t_vol_range']='Krivulja volumena spremnika {id} ne pokriva raspon dubine vode u spremniku.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Rezervoar {id} navodi obrazac tlačne visine koji ovaj projekt ne definira.';
$ec_lang['lpn_wtg_export_t_vol_missing']='Spremnik {id} navodi krivulju volumena koju ovaj projekt ne definira.';
$ec_lang['lpn_wtg_export_t_asset_kind']='Element {id} je vrste koju ovaj izvoz ne zapisuje.';
$ec_lang['lpn_wtg_export_t_offline']='Izvozu je prvi put potrebna veza s ovom stranicom, da učita svoj predložak, mehanizam baze podataka i EPANET mehanizam. Provjerite vezu i pokušajte ponovno.';
$ec_lang['lpn_wtg_export_t_integrity']='Datoteke nisu prošle provjeru cjelovitosti nakon zapisivanja, pa nisu ponuđene za preuzimanje.';
$ec_lang['lpn_wtg_export_no_empty']='Ovaj projekt nema čvorova, pa nema što izvesti.';
$ec_lang['lpn_wtg_export_no_units']='Ova mreža ne može se zapisati: njezina jedinica protoka je {unit}, a zapisuje se samo gpm.';
$ec_lang['lpn_wtg_export_no_headloss']='Ova mreža ne može se zapisati: zapisuje se samo Hazen-Williamsova formula gubitka tlačne visine, a ovaj projekt koristi {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Ova mreža ne može se zapisati: pumpe {ids} nemaju krivulju tlačne visine s tri točke ni s jednom točkom. Pumpa zadana snagom ili krivulja tlačne visine s bilo kojim drugim brojem točaka ne zapisuje se.';
$ec_lang['lpn_wtg_export_refused']='Ovaj projekt ne može se zapisati kao .wtg projekt: {detail}';
$ec_lang['lpn_wtg_export_working']='Zapisuje se .wtg projekt…';
$ec_lang['lpn_wtg_export_failed']='.wtg projekt nije zapisan: {detail}';
$ec_lang['lpn_wtg_export_exported']='Izvezeno {zip}, koji sadrži {wtg} i {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Raspakirajte .zip datoteku u jednu mapu, zatim otvorite .wtg datoteku.';
$ec_lang['lpn_wtg_export_left_out']='Nije zapisano: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Ovi ID-ovi obrazaca definirani su na više mjesta u ovoj datoteci. EPANET dodaje kasnije množitelje prvima, pa je svaki jedan obrazac, a ova stranica ga čita na isti način. Svaki unos navodi retke u kojima počinju njegovi množitelji.';
$ec_lang['lpn_inp_drop_dup_curve']='Ovi ID-ovi krivulja definirani su na više mjesta u ovoj datoteci. EPANET dodaje kasnije točke prvima, pa je svaka jedna krivulja, a ova stranica je čita na isti način. Svaki unos navodi retke u kojima počinju njezine točke.';
$ec_lang['lpn_inp_dup_pattern_entry']='Obrazac {id} (retci {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Krivulja {id} (retci {lines})';
$ec_lang['lpn_inp_dup_and']=' i ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Ovi komentari na kraju redaka kontrola nisu uvezeni, jer te kontrole nisu uvezene. Svaka kontrola koja se mogla uvesti uvezena je.';
$ec_lang['lpn_inp_drop_quality_options']='Ova datoteka navodi EPANET opcije kvalitete vode: opciju Kvaliteta vode, koja određuje vrstu analize kvalitete vode, te dvije postavke koje idu uz kemikaliju, Difuzivnost i Tolerancija kakvoće. Sve tri su zadržane i koriste se. Starost vode, praćenje izvora i analiza kemikalije svaka se ovdje izračunava, a dvije postavke kemikalije koriste se kad se izračunava analiza kemikalije. Sve se zapisuju natrag ako spremite EPANET datoteku.';
$ec_lang['lpn_inpalt_lead']='Ova datoteka mijenja vrijednosti u kategorijama u nastavku. Za svaku kategoriju odaberite alternativu koja prima njezine vrijednosti.';
$ec_lang['lpn_inpalt_base_note']='Svaki scenarij nasljeđuje alternativu Baza, pa njezin odabir mijenja vrijednosti u svakom scenariju.';
$ec_lang['lpn_inpalt_heading']='Alternativa za {category}';
$ec_lang['lpn_inpalt_own']='Vlastita alternativa scenarija {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, koju koriste i {scenarios}';
$ec_lang['lpn_inpalt_more']='i drugi ({n})';
$ec_lang['lpn_inpalt_new']='Nova alternativa, podređena alternativi {parent}';
$ec_lang['lpn_inpalt_name']='Naziv nove alternative';
$ec_lang['lpn_inpalt_base']='Alternativa Baza';
$ec_lang['lpn_inpalt_receipt']='Alternative koje su primile vrijednosti: {list}';
$ec_lang['lpn_inpalt_cancelled']='Ništa nije promijenjeno.';
$ec_lang['lpn_settings_row_contour_show']='Prikaži izolinije';
$ec_lang['lpn_settings_viscosity']='Viskoznost';
$ec_lang['lpn_settings_viscosity_tip']='EPANET vrijednost veću od 0,001 čita kao omjer prema viskoznosti vode pri 20 stupnjeva Celzija, a vrijednost od 0,001 ili manju kao samu kinematičku viskoznost, u ft²/s za američke jedinice protoka i m²/s za SI jedinice protoka. Mijenja rezultat samo uz Darcy-Weisbachovu metodu.';
$ec_lang['lpn_settings_color_node_field_tip']='Postavlja boje čvorova prema ovom svojstvu. Prikaz izolinija koristi isto svojstvo.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Postavlja boje čvorova, prikaza izolinija i njegove legende.';
$ec_lang['lpn_time_epanet_fallback']='EPANET rješavač nije se mogao učitati, pa je ovu mrežu izračunao ugrađeni rješavač.';
$ec_lang['lpn_time_epanet_fallback_why']='Ovu mrežu izračunao je ugrađeni rješavač, jer se EPANET rješavač nije mogao koristiti. {reason}';
$ec_lang['lpn_settings_solver']='Rješavač';
$ec_lang['lpn_quality_diffusivity']='Difuzivnost';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET vrijednost veću od 0,0001 čita kao omjer prema difuzivnosti klora u vodi, a vrijednost od 0,0001 ili manju kao samu difuzivnost, u ft²/s za američke jedinice protoka i m²/s za SI jedinice protoka. Prazno koristi EPANET-ovu zadanu vrijednost 1,0.';
$ec_lang['lpn_library_import_comments']='Retci komentara kopirani s uvezenim stavkama: {n}';
$ec_lang['lpn_library_import_comments_left']='Retci komentara izostavljeni jer je stavka ispod svakog preskočena ili iza njih ništa ne slijedi: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Tekstovi ({n}) u ovom projektu sadrže točku sa zarezom, a EPANET Tekst prekida na prvoj točki sa zarezom. Svaki je u datoteci zapisan u cijelosti, a EPANET će pročitati samo dio prije točke sa zarezom.';
$ec_lang['lpn_library_comment_add']='Dodaj komentar';
$ec_lang['lpn_library_comment']='Komentar';
$ec_lang['lpn_library_move_top']='Premjesti na vrh';
$ec_lang['lpn_library_move_bottom']='Premjesti na dno';
$ec_lang['lpn_library_move_group']='Premjesti odabranu stavku';
$ec_lang['lpn_library_move_tip']='Premješta odabranu stavku. Kliknite stavku da je odaberete. Redoslijed se sprema s projektom.';
$ec_lang['lpn_library_move_tip_controls']='Kad dvije kontrole istodobno mijenjaju isti vod, primjenjuje se kontrola bliža dnu popisa.';
$ec_lang['lpn_library_move_tip_rules']='Kad dva pravila traže proturječne radnje na istom vodu, primjenjuje se pravilo s većim brojem PRIORITY, a pri jednakom PRIORITY primjenjuje se pravilo bliže vrhu popisa.';
$ec_lang['lpn_library_move_tip_none']='Redoslijed ne mijenja pokretanje.';
$ec_lang['lpn_guide_lib_order_none']='Redoslijed popisa obrazaca, krivulja, vrsta cijevi i spojnih elemenata nikada ne mijenja pokretanje.';
$ec_lang['lpn_engine_native_used']='Riješeno ugrađenim rješavačem.';
$ec_lang['lpn_engine_epanet_used']='Riješeno EPANET rješavačem.';
$ec_lang['lpn_diag_rules_refused']='EPANET ne prihvaća ova pravila. Klauzula u svakom nije valjana za element na koji upućuje ili daje vrijednost koja se ne može pročitati. Ispravite ih ili izbrišite:';
$ec_lang['lpn_diag_control_refused']='EPANET ne prihvaća kontrole na ovim vodovima, jer kontrola ne može djelovati na nepovratni ventil, brojčana postavka ne može upravljati ventilom opće namjene, a postavka cijevi ili pumpe ne može biti negativna. Ispravite ili izbrišite kontrole na:';
$ec_lang['lpn_diag_rule_step_refused']='Pravila traže hidraulički vremenski korak od najmanje 10 sekundi. EPANET procjenjuje pravila u jednoj desetini hidrauličkog vremenskog koraka, u cijelim sekundama, a rezultat 0 ne može se pokrenuti. Povećajte hidraulički vremenski korak ili izbrišite pravila.';
$ec_lang['lpn_diag_speed_pattern_refused']='Ove pumpe koriste obrazac brzine koji ne postoji ili sadrži negativnu vrijednost. Obrazac brzine mora postojati i sadržavati vrijednosti 0 ili veće:';
$ec_lang['lpn_diag_tank_curve_refused']='Krivulje volumena ovih spremnika ne mogu se koristiti. Krivulja treba najmanje dvije točke, svaka razina veća od prethodne, i raspon koji seže od najmanje do najveće razine spremnika:';
$ec_lang['lpn_diag_tank_levels_refused']='Početna razina ovih spremnika nije između najmanje i najveće razine:';
$ec_lang['lpn_diag_quality_refused']='EPANET ne prihvaća ovaj unos kvalitete vode: vrstu izvora, obrazac izvora ili model miješanja koji ne postoji, vremenski korak kvalitete od 0 sekundi (hidraulički vremenski korak ispod 10 sekundi bez navedenog vremenskog koraka kvalitete) ili EPANET-MSX datoteku koja se ne može pročitati. Ispravite:';
$ec_lang['lpn_diag_energy_refused']='EPANET ne prihvaća ovaj unos energije: negativnu cijenu ili naknadu za vršnu snagu, učinkovitost 0 ili manju, obrazac cijene koji ne postoji ili krivulju učinkovitosti čiji se protoci ne povećavaju. Ispravite:';
$ec_lang['lpn_diag_builtin_stopped']='Ugrađeni rješavač se zaustavio, pa pokretanje nema rezultata. Da ovu mrežu pokrenete EPANET rješavačem, promijenite postavku u Postavke, Izračun, Rješavač.';
$ec_lang['lpn_diag_builtin_stopped_at']='Ugrađeni rješavač zaustavio se u {time}, pa pokretanje nema rezultata. Da ovu mrežu pokrenete EPANET rješavačem, promijenite postavku pod Izračun, Rješavač u Postavke.';
$ec_lang['lpn_diag_builtin_error']='U ugrađenom rješavaču dogodila se pogreška: {message}';
$ec_lang['lpn_velocity_warn']='⚠ Brzina u cijevi {id} je {velocity} u {time}, iznad granice.';
$ec_lang['lpn_velocity_warn_steady']='⚠ Brzina u cijevi {id} je {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Ostale cijevi iznad {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Granica upozorenja o brzini';
$ec_lang['lpn_settings_velocity_limit_tip']='Brzina iznad koje pokretanje prijavljuje cijev s najvećom brzinom i koliko je drugih cijevi također premašuje. Prazno koristi zadanu vrijednost. Nula isključuje upozorenje.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET ne prihvaća ova ograničenja potražnje određene tlakom: Potrebni tlak mora premašivati Minimalni tlak za najmanje {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='Virtualna cijev';
$ec_lang['lpn_tool_add_virtual_tip']='Povežite dva čvora virtualnom cijevi, koja nema duljinu, volumen, brzinu ni gubitak tlačne visine. Odaberite početni čvor, a zatim završni čvor.';
$ec_lang['lpn_tool_add_pumpplus']='Pumpa+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Dodajte pumpu, njezin uzvodni čvor i njezin nizvodni čvor u jednoj točki. Odredite točku na karti ili odredite cijev da je podijelite i postavite pumpu na prekid.';
$ec_lang['lpn_mode_add_pumpplus']='Način rada: Dodaj Pumpu+. Odredite točku na karti da dodate pumpu s njezinim uzvodnim i nizvodnim čvorom ili odredite cijev da je podijelite i postavite pumpu na prekid. Pritisnite Escape ili se prebacite u način Odabir da prestanete.';
$ec_lang['lpn_tool_add_valveplus']='Ventil+';
$ec_lang['lpn_tool_add_valveplus_tip']='Dodajte ventil, njegov uzvodni čvor i njegov nizvodni čvor u jednoj točki. Odredite točku na karti ili odredite cijev da je podijelite i postavite ventil na prekid.';
$ec_lang['lpn_mode_add_valveplus']='Način rada: Dodaj Ventil+. Odredite točku na karti da dodate ventil s njegovim uzvodnim i nizvodnim čvorom ili odredite cijev da je podijelite i postavite ventil na prekid. Pritisnite Escape ili se prebacite u način Odabir da prestanete.';
$ec_lang['lpn_tool_add_well']='Bunar';
$ec_lang['lpn_tool_add_well_tip']='Dodajte bunar: njegov rezervoar podzemne vode, ventil sniženja razine, čvor pumpe, pumpu i tlačni čvor u jednoj točki. Odredite točku na karti ili odredite cijev da je podijelite i postavite bunar na prekid. Opis i Etiketa bunara su oni njegovog tlačnog čvora, čvora koji dijeli ID s bunarom.';
$ec_lang['lpn_mode_add_well']='Način rada: Dodaj bunar. Odredite točku na karti da dodate bunar s njegovim rezervoarom podzemne vode, ventilom sniženja razine, čvorom pumpe, pumpom i tlačnim čvorom ili odredite cijev da je podijelite i postavite bunar na prekid. Pritisnite Escape ili se prebacite u način Odabir da prestanete.';
$ec_lang['lpn_tool_add_welltank']='Bunar sa spremnikom';
$ec_lang['lpn_tool_add_welltank_tip']='Dodajte bunar sa spremnikom: bunar, T-komad i spremnik, svaki u točki koju odredite, spojene cijevima. Pumpom bunara može upravljati razina u spremniku. Prvo odredite bunar, na karti ili na cijevi koju treba podijeliti, zatim T-komad, zatim spremnik. Opis i Etiketa bunara su oni njegovog tlačnog čvora, čvora koji dijeli ID s bunarom.';
$ec_lang['lpn_mode_add_welltank']='Način rada: Dodaj bunar sa spremnikom. Odredite točku na karti za bunar ili odredite cijev da je podijelite i postavite bunar na prekid. Zatim odredite T-komad i spremnik. Pritisnite Escape ili se prebacite u način Odabir da prestanete.';
$ec_lang['lpn_tool_add_welltankp']='Bunar s tlačnim spremnikom';
$ec_lang['lpn_tool_add_welltankp_tip']='Dodajte bunar s tlačnim spremnikom: bunar, T-komad i membranski spremnik, svaki u točki koju odredite, spojene cijevima. Spremnik stoji na tlu na koti bunara. Zadajte tlakove uključenja i isključenja pumpe, tlak praznog spremnika i volumen spremnika. Bunar iz Boyleova zakona zapisuje krivulju volumena spremnika, a iz tlakova kontrole pumpe.';
$ec_lang['lpn_mode_add_welltankp']='Način rada: Dodaj bunar s tlačnim spremnikom. Odredite točku na karti za bunar ili odredite cijev da je podijelite i postavite bunar na prekid. Zatim odredite T-komad i spremnik. Pritisnite Escape ili se prebacite u način Odabir da prestanete.';
$ec_lang['lpn_welltankp_tank_prompt']='Sada odredite tlačni spremnik: točku na karti. Pritisnite Escape da stanete s bunarom i njegovim T-komadom.';
$ec_lang['lpn_welltankp_tank_refused']='Tlačni spremnik se izrađuje nov. Odredite točku na karti, a ne postojeći spremnik.';
$ec_lang['lpn_welltank_tee_prompt']='Sada odredite T-komad: čvor, točku na cijevi ili točku samog bunara. Pritisnite Escape da stanete samo s bunarom.';
$ec_lang['lpn_welltank_tank_prompt']='Sada odredite spremnik: spremnik ili točku na karti. Pritisnite Escape da stanete s bunarom i njegovim T-komadom.';
$ec_lang['lpn_welltank_tee_refused']='T-komad mora biti čvor koji nije dio drugog sklopa. Ponovno odredite T-komad.';
$ec_lang['lpn_welltank_tank_refused']='Spremnik mora biti spremnik koji nije dio drugog sklopa. Ponovno odredite spremnik.';
$ec_lang['lpn_field_well_static']='Kota statičke razine vode';
$ec_lang['lpn_field_well_static_tip']='Kota statičke razine vode, površine podzemne vode kad pumpa ne radi. Rezervoar podzemne vode i čvor pumpe nalaze se na ovoj koti.';
$ec_lang['lpn_well_identity_tip']='Opis i Etiketa bunara su oni njegovog tlačnog čvora, čvora koji dijeli ID s bunarom.';
$ec_lang['lpn_well_drawdown_valve']='Ventil sniženja razine';
$ec_lang['lpn_well_drawdown_curve']='Krivulja sniženja razine';
$ec_lang['lpn_well_drawdown_curve_tip']='Krivulja u okviru Knjižnice koja daje sniženje razine ispod kote statičke razine vode pri svakom protoku crpljenja. To je krivulja gubitka tlačne visine i uključuje točku 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='Krivulja u okviru Knjižnice koja daje tlačnu visinu koju pumpa dodaje pri svakom protoku, računato od razine crpljenja (kota statičke razine vode umanjena za sniženje razine). Nekoliko pumpi može koristiti istu krivulju, a njezino uređivanje ondje mijenja sve njih.';
$ec_lang['lpn_assembly_explode_well_tip']='Razdvojite ovo na njegov rezervoar, ventil sniženja razine, čvor ventila/pumpe, pumpu i tlačni čvor, koji ostaju u mreži kao obični elementi.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Razdvojite ovo na njegov rezervoar, ventil sniženja razine, čvor ventila/pumpe, pumpu, T-komad/spojni čvor, virtualnu cijev i spremnik, koji ostaju u mreži kao obični elementi.';
$ec_lang['lpn_tool_cycle_to']='Pritisnite ponovno da prijeđete na {forms}.';
$ec_lang['lpn_assembly_up_head']='Uzvodna tlačna visina';
$ec_lang['lpn_assembly_down_head']='Nizvodna tlačna visina';
$ec_lang['lpn_assembly_explode']='Rastavi';
$ec_lang['lpn_assembly_explode_tip']='Razdvojite ovo na njegova dva čvora i pumpu, koji ostaju u mreži kao obični elementi.';
$ec_lang['lpn_assembly_explode_valve_tip']='Razdvojite ovo na njegova dva čvora i ventil, koji ostaju u mreži kao obični elementi.';
$ec_lang['lpn_mode_add_virtual']='Način rada: Dodaj virtualnu cijev. Odaberite početni čvor, a zatim završni čvor da ih povežete cijevi koja nema duljinu, volumen, brzinu ni gubitak tlačne visine. Odredite točke u otvorenom prostoru između da savijete liniju ili pritisnite Escape da počnete iznova. Prebacite se u način Odabir da promijenite ili pomaknete elemente, oznake i tekstove.';
$ec_lang['lpn_field_virtual_tip']='Virtualna cijev ima nultu duljinu, volumen, vrijeme putovanja, brzinu i gubitak tlačne visine. Promjer, hrapavost, lokalni gubitak i duljina ispod ne koriste se. Kad se oznaka ukloni, ponovno je obična cijev.';
$ec_lang['lpn_field_virtual_length0']='Virtualna cijev (duljina = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Ažurirani retci ({updated}). Retci dodani u mrežu ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Ažurirani retci ({updated}). Retci dodani u mrežu ({created}). Nepromijenjene ćelije ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Retci u ovom lijepljenju ({n}). Retci čiji je ID već u tablici ({old}): Zalijepi će zamijeniti vrijednosti u tim recima. Retci s novim ID-om ({new}): Zalijepi će ih dodati na dno tablice. Kliknite Zalijepi da učinite oboje. Kliknite Odustani da ništa ne mijenjate.';
$ec_lang['lpn_pane_paste_cols_past']='Stupci iza kraja tablice ({n}) nisu zalijepljeni.';
$ec_lang['lpn_pane_paste_rows_past']='Retci iza kraja tablice ({n}) nisu zalijepljeni.';
$ec_lang['lpn_field_dem_follow']='Prati DEM';
$ec_lang['lpn_field_dem_follow_tip']='Kad je označeno, kota terena ažurira se iz Mapbox DEM-a kad se čvor postavi ili pomakne i svaki put kad se projekt otvori. Upis kote isključuje Prati DEM.';
$ec_lang['lpn_field_tank_initvol']='Početni volumen';
$ec_lang['lpn_popup_pressure_tank']='Tlačni spremnik {id}';
$ec_lang['lpn_guide_lib_cset_term']='Skupovi kontrola';
$ec_lang['lpn_guide_lib_cset_def']='<p>Kontrole i pravila projekta čuvaju se u skupovima kontrola. Svaki projekt počinje s jednim skupom, prvim skupom. Na vrhu <strong>Kontrola</strong> i <strong>Pravila</strong> redak <strong>Skup kontrola</strong> bira skup koji se prikazuje i uređuje. Kliknite <strong>Novi skup</strong> za prazan skup ili <strong>Kopiraj skup</strong> za kopiju prikazanog skupa, čime se izrađuje drukčiji režim rada. <strong>Preimenuj skup</strong> i <strong>Izbriši skup</strong> djeluju na prikazani skup. Prvi skup može se preimenovati, ali ne i izbrisati.</p><p>Kontrola uključenja i isključenja pumpe koju zapisuje <strong>Bunar</strong> pripada mreži, pa vrijedi u svakom skupu i u svakom je navedena samo za čitanje. Koji skup koristi pokretanje određuje postavka <strong>Skup kontrola</strong> u <strong>Postavke</strong>, <strong>Hidraulika</strong>. Scenarij može navesti vlastiti skup, kao i svaku postavku, a <strong>Upravitelj zamjena</strong> ga navodi. Scenarij koji nijedan ne navodi koristi skup scenarija od kojeg nasljeđuje, a Baza koristi prvi skup osim ako ne navede drugi. Brisanje skupa uklanja ga iz svakog scenarija koji ga je naveo. Datoteka .inp sadrži jedan skup kontrola, pa izvoz zapisuje skup koji koristi otvoreni scenarij, a uvoz datoteke .inp stavlja njezine kontrole u prvi skup.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Virtualne cijevi';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Virtualna cijev ima nultu duljinu, volumen, vrijeme putovanja, brzinu i gubitak tlačne visine. Cijev je virtualna kad je označen njezin okvir <strong>Virtualna cijev</strong> ili kad je njezina <strong>Duljina</strong> 0. <strong>Svojstva</strong> tada prikazuju <strong>Virtualna cijev (duljina = 0)</strong>. Ugrađeni rješavač tretira je kao izravnu vezu i njezinu brzinu izvješćuje kao 0. EPANET odbija cijev duljine 0, pa EPANET i izvezena datoteka .inp dobivaju zamjensku cijev duljine 0,01 m, dvostruko širu od najšire obične cijevi u projektu (1000 mm kad je nema), s napomenom ;VIRTUAL: koja je ovdje ponovno otvara kao virtualnu cijev. Običan EPANET zamjensku cijev čita kao kratku, široku cijev.</p>';
$ec_lang['lpn_units_convert_q']='Pretvoriti unose iz {old} u {new}?';
$ec_lang['lpn_units_keep']='Zadrži';
$ec_lang['lpn_units_convert_note']='Pretvori prepisuje svaki broj u novoj jedinici, zaokružen na zadane Decimale; prazno znači bez zaokruživanja. Zadrži ostavlja svaki broj kako je upisan i čita ga u novoj jedinici. Poništi vraća pretvorbu.';
$ec_lang['lpn_units_convert_drawn']='Duljine cijevi, promjeri spremnika i koeficijent stijenke ostaju kako su upisani, jer je crtež u jedinici duljine. Gumb Zadrži ponovno tumači te brojeve u novoj jedinici. Da ih pretvorite zajedno s crtežom, odaberite Datoteka, Pretvori kao.';
$ec_lang['lpn_units_length_stayed']='Jedinica duljine ostala je {unit}.';
$ec_lang['lpn_field_pump_power']='Snaga pumpe';
$ec_lang['lpn_units_scn_settings']='Postavke zamijenjene u scenarijima';
$ec_lang['lpn_units_zero_warn']='⚠ Postoje vrijednosti ({n}) koje bi se pretvorile u 0.';
$ec_lang['lpn_morph_exploded']='Promijeni vrstu razdvojila je {ids} na obične elemente, kao što radi Rastavi. Poništi to vraća.';
$ec_lang['lpn_assembly_exploded']='Razdvojeno {id} na obične elemente. Poništi to vraća.';
$ec_lang['lpn_assembly_deleted']='Izbrisano {id} s {parts}. Poništi to vraća.';
$ec_lang['lpn_edit_reverse']='Obrni smjer';
$ec_lang['lpn_reverse_off_tip']='Prvo odaberite cijev, pumpu ili ventil.';
$ec_lang['lpn_reverse_none']='Prvo odaberite barem jednu cijev, pumpu ili ventil.';
$ec_lang['lpn_reverse_done']='Obrnuti vodovi: {n}.';
$ec_lang['lpn_reverse_cv']='Nepovratni ventili sada propuštaju protok u suprotnom smjeru: {n}.';
$ec_lang['lpn_reverse_skipped']='Nije obrnuto: {n} (dio Pumpe+, Ventila+ ili Bunara).';
$ec_lang['lpn_pick_chooser_label']='Odaberite jedan od elemenata ovdje';
$ec_lang['lpn_paste_skip_pattern']='Nije zalijepljeno: {n} (obrazac nije u ovom projektu).';
$ec_lang['lpn_pgraph_which']='Prikazati grafikon kojeg podelementa?';
$ec_lang['lpn_wtg_export_lost_scenario']='Scenarij {ids} nije zapisan: {value}';
$ec_lang['lpn_wtg_export_scn_root']='to je zasebna Baza, a zapisuju se samo podređeni scenariji Baze.';
$ec_lang['lpn_wtg_export_scn_nested']='zapisuju se samo podređeni scenariji Baze.';
$ec_lang['lpn_wtg_export_scn_switching']='njegove pumpe i kontrole uključuju se u drugim trenucima nego u Bazi, a datoteka navodi samo raspored uključivanja Baze.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Dodani ili uklonjeni elementi';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Broj potražnji ili obrazac potražnje';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Kota na pumpi ili ventilu';
$ec_lang['lpn_wtg_export_scn_what_file']='Postavke projekta';
$ec_lang['lpn_wtg_export_scn_what_other']='Ostala svojstva';
$ec_lang['lpn_wtg_export_scn_unreadable']='njegova mreža nije se mogla pročitati.';
$ec_lang['lpn_wtg_export_scn_name']='njegov naziv već koristi scenarij ili alternativa u datoteci.';
$ec_lang['lpn_wtg_export_scn_layout']='datoteka predloška nema redaka za kopiranje, pa ga nema gdje zapisati.';
$ec_lang['lpn_wtg_export_scn_unsupported']='razlikuje se od Baze u svojstvima koja ovaj izvoz ne zapisuje: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Scenarij se zapisuje samo ondje gdje se od Baze razlikuje po promjeru cijevi, hrapavosti cijevi, koti čvora ili potražnji čvora.';
$ec_lang['lpn_wtg_export_scn_autolength']='mijenja kotu čvora, a s njom se mijenjaju i duljine cijevi koje prate crtež ({value}). Upišite te duljine da bi se ovaj scenarij zapisao.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Duljina cijevi koje prate crtež';
$ec_lang['lpn_wtg_export_holds_children']='Sadrži scenarij Baza i, kao podređene scenarije Baze, scenarije ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Datoteka grupira ove pumpe s nepostojećim čvorovima, pa grupa nije vraćena. Ostali čvorovi i pumpe uvezeni su kao obični elementi.';
$ec_lang['lpn_inp_drop_assembly_id']='Ove grupe dijele ID s drugom grupom, pa nisu vraćene. Njihovi čvorovi i vodovi uvezeni su kao obični elementi.';
$ec_lang['lpn_inp_drop_assembly_kind']='Ove grupe upućuju na element koji nije vrste koju grupa treba, primjerice pumpu koja nije pumpa ili spremnik koji nije spremnik, pa nisu vraćene. Njihovi čvorovi i vodovi zadržani su kao obični elementi.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Ovi retci ;ASSEMBLY nisu u obliku koji ova stranica zapisuje, pa iz njih nije vraćena nijedna grupa.';
$ec_lang['lpn_inp_drop_well_tank']='Ovo su bunari u jednoj točki sa spremnikom, oblik koji ova stranica više ne crta. Njihov rezervoar, ventil sniženja razine, pumpa, T-komad, virtualna cijev i spremnik zadržani su kao obični elementi, a kontrole pumpe kao obične kontrole.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='Opcija Pattern ove datoteke upućuje na obrazac koji datoteka ne definira. EPANET ne primjenjuje nijedan obrazac na potražnju koja ga ne navodi, pa su te potražnje konstantne, a ova stranica radi isto.';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM, uz Prati DEM';
$ec_lang['lpn_follow_kept']='Mapbox DEM nije pročitan za ove čvorove, koji zadržavaju svoju kotu: {ids}.';
$ec_lang['lpn_follow_unavailable']='Prati DEM zahtijeva geografski projekt i Mapbox DEM, koji ovdje nije dostupan.';
$ec_lang['lpn_follow_opened']='Kote ažurirane iz Mapbox DEM-a pomoću Prati DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Zaglavlja s drukčijim jedinicama: {cols}. Brojevi su preuzeti kako su upisani, u jedinicama ovog projekta.';
$ec_lang['lpn_pane_paste_refs_unknown']='Obrasci kojih nema u ovom projektu: {ids}. Te su ćelije ostavljene nepromijenjene.';
$ec_lang['lpn_settings_control_set']='Skup kontrola';
$ec_lang['lpn_settings_control_set_tip']='Kontrole i pravila koje ovaj scenarij izvodi. Skupovi kontrola izrađuju se u Knjižnicama, pod Kontrole.';
$ec_lang['lpn_ctlset_new']='Novi skup';
$ec_lang['lpn_ctlset_new_tip']='Izradite prazan skup kontrola.';
$ec_lang['lpn_ctlset_new_prompt']='Naziv novog skupa kontrola.';
$ec_lang['lpn_ctlset_copy']='Kopiraj skup';
$ec_lang['lpn_ctlset_copy_tip']='Izradite kopiju prikazanog skupa kontrola da biste ga varirali.';
$ec_lang['lpn_ctlset_copy_prompt']='Naziv kopije skupa kontrola {name}.';
$ec_lang['lpn_ctlset_rename']='Preimenuj skup';
$ec_lang['lpn_ctlset_rename_tip']='Promijenite naziv prikazanog skupa kontrola. Scenariji koji ga koriste prate novi naziv.';
$ec_lang['lpn_ctlset_rename_prompt']='Novi naziv skupa kontrola {name}.';
$ec_lang['lpn_ctlset_delete']='Izbriši skup';
$ec_lang['lpn_ctlset_delete_tip']='Izbrišite prikazani skup kontrola s njegovim kontrolama i pravilima.';
$ec_lang['lpn_ctlset_delete_first_tip']='Prvi skup kontrola ne može se izbrisati. Može mu se promijeniti naziv.';
$ec_lang['lpn_ctlset_delete_confirm']='Izbrisati skup kontrola {name} i retke kontrola i pravila koje sadrži ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Ovi scenariji ga navode i umjesto njega koristit će skup koji nasljeđuju: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Skup kontrola treba naziv.';
$ec_lang['lpn_ctlset_name_taken']='Skup kontrola naziva {name} već postoji.';
$ec_lang['lpn_ctlset_import']='Ostali skupovi kontrola';
$ec_lang['lpn_ctlset_import_renamed']='Preimenovano jer ovaj projekt već ima skup istog naziva: {names}.';
$ec_lang['lpn_ctlset_runs_note']='Otvoreni scenarij koristi {name}, a ne prikazani skup.';
$ec_lang['lpn_ctlset_load_renamed']='Ovi skupovi kontrola dijelili su naziv s drugim skupom, pa su preimenovani: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Nijedan skup kontrola ne zove se {name}. Izvodi se skup {used}.';
$ec_lang['lpn_ctlset_import_made']='Prvi skup kontrola u datoteci zove se {name}. Ovaj projekt nema skup tog naziva, pa je uvezen kao novi skup.';
$ec_lang['lpn_field_pump_power_kw']='Snaga (kW)';
$ec_lang['lpn_field_pump_power_hp']='Snaga (hp)';
$ec_lang['lpn_field_pump_power_tip']='Stalna snaga koju pumpa predaje vodi pri bilo kojem protoku (EPANET-ova postavka POWER za pumpu). Konjske snage uz američke jedinice protoka, inače kilovati. Pumpa navodi snagu ili krivulju tlačne visine; unos jedne briše drugu.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Ove pumpe navode snagu koja nije broj veći od nule. EPANET odbija takvu datoteku. Tekst je zadržan kako je napisan, a pumpe se odbijaju pri rješavanju mreže dok ne navedete snagu ili krivulju tlačne visine.';
$ec_lang['lpn_diag_pump_power_invalid']='Snaga ovih pumpi nije broj veći od nule. Navedite snagu veću od nule ili odaberite krivulju tlačne visine:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Ove pumpe navode i snagu i krivulju tlačne visine. Kao u EPANET-u, zadržana je ona navedena posljednja, a druga je izostavljena.';
$ec_lang['lpn_crit_nosupply']='Ostavljeno bez opskrbe';
$ec_lang['lpn_diag_well_no_curve']='Ovi bunari trebaju krivulju sniženja razine i krivulju tlačne visine pumpe. Odaberite obje u okviru Svojstva svakog bunara:';
$ec_lang['lpn_diag_well_levels']='Ovi bunari trebaju razinu uključenja pumpe ispod razine isključenja pumpe, obje između najmanje i najveće dubine spremnika. Ispravite ih u okviru Svojstva svakog bunara:';
$ec_lang['lpn_field_well_pump_on']='Pumpa uključena ispod';
$ec_lang['lpn_field_well_pump_on_tip']='Dubina spremnika ispod koje se pumpa pokreće. Ostavite oba prazna za bez automatske kontrole. Bunar zapisuje ovu i razinu isključenja pumpe kao dvije kontrole na pumpi, prikazane u okviru Knjižnice pod Kontrole.';
$ec_lang['lpn_field_well_pump_off']='Pumpa isključena iznad';
$ec_lang['lpn_field_well_pump_off_tip']='Dubina spremnika iznad koje se pumpa zaustavlja. Mora biti veća od razine uključenja pumpe, a obje moraju ležati između najmanje i najveće dubine spremnika.';
$ec_lang['lpn_field_well_pt_on_tip']='Manometarski tlak ispod kojeg se pumpa pokreće. Pohranjuje se kao tlačna visina (razina u spremniku) u kontroli pumpe u okviru Knjižnice pod Kontrole.';
$ec_lang['lpn_field_well_pt_off_tip']='Manometarski tlak iznad kojeg se pumpa zaustavlja. Mora biti veći od tlaka uključenja pumpe.';
$ec_lang['lpn_field_well_pt_empty']='Tlak praznog spremnika';
$ec_lang['lpn_field_well_pt_empty_tip']='Manometarski tlak zračnog punjenja kad spremnik ne sadrži vodu, predtlak. Ostavite prazno za 2 psi ispod tlaka uključenja pumpe.';
$ec_lang['lpn_field_well_pt_volume']='Ukupni volumen spremnika';
$ec_lang['lpn_field_well_pt_volume_tip']='Ukupni volumen spremnika, voda i zrak zajedno. Početna veličina spremnika je 20 galona (2,7 kubičnih stopa) ili 76 litara (0,076 kubičnih metara), uobičajena veličina za jednu kuću. Bunar zapisuje krivulju volumena spremnika iz ovog volumena, tlakova i Boyleova zakona, uz atmosferski tlak od 14,7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='Tlačna visina uključenja pumpe';
$ec_lang['lpn_field_well_pt_off_head']='Tlačna visina isključenja pumpe';
$ec_lang['lpn_field_well_pt_head_tip']='Tlak uključenja ili isključenja pumpe kao tlačna visina vode. To je razina u spremniku, koja pokreće kontrole pumpe.';
$ec_lang['lpn_tank_associated']='Povezano s bunarom {id}. Volumen i svojstva kontrole mijenjajte ondje.';
$ec_lang['lpn_diag_demand_pattern_refused']='Ovi čvorovi upućuju na obrazac potražnje koji ne postoji. Odaberite obrazac koji je u Knjižnici ili uklonite obrazac, u okviru Svojstva svakog od njih:';
