<?php

// All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='fracție';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sec';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% ridicare/drum';
$ec_lang['u_grade']='ridicare/drum';
$ec_lang['u_in2']='in^2';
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
$ec_lang['u_afd']='ac-ft/zi';
$ec_lang['u_lpm']='L/min';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='m^3/zi';
$ec_lang['u_mh2o']='m H2O';
$ec_lang['u_mld']='ML/zi';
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
$ec_lang['u_s']='sec';
$ec_lang['u_hr']='oră';
$ec_lang['u_day']='zi';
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
$ec_lang['menu_brand']='Calculatoare HawsEDC';
$ec_lang['menu_main_hydraulics']='Hidraulică';
$ec_lang['menu_help']='Ajutor';
$ec_lang['menu_libre']='Software liber';
$ec_lang['template_welcome']='Lasă temerile la ușă; dragostea se vorbește aici. Nu stricați totul. Bucurați-vă și de <a target="_blank" href="https://hawsedc.com/download.php">instrumentele gratuite HawsEDC AutoCAD</a>.';
$ec_lang['template_feedback']='Puteți sugera o formulare mai bună pentru acest text, sau altceva? Doriți să ajutați, sau să învățați să creați instrumente ca acestea? Vă rog, contactați-mă.';
$ec_lang['template_printable_title']='Titlu tipărit';
$ec_lang['template_printable_subtitle']='Subtitlu tipărit';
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
$ec_lang['consent_body']='Ne permiteți să salvăm un cod aleatoriu în acest browser, ca să nu vă numărăm din nou? Codul este generat pe loc, nu spune nimic despre dvs. sau despre dispozitivul dvs. și nu înregistrează nimic din ce introduceți.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Rezolvă această rețea la fiecare pas de timp hidraulic.';
$ec_lang['consent_accept']='Permit acum';
$ec_lang['consent_accept_all']='Permit mereu';
$ec_lang['consent_decline']='Refuz mereu';
$ec_lang['consent_current_granted']='Ați permis aceasta. Acest browser păstrează un cod aleatoriu, pentru ca să-l putem număra.';
$ec_lang['consent_current_denied']='Ați refuzat aceasta. Nu stocăm nimic, pentru a limita înregistrarea pentru acest profil de browser.';
$ec_lang['consent_region_label']='Alegerea dvs. privind codul de numărare.';
$ec_lang['consent_settings_link']='Setări cookie-uri';
$ec_lang['privacy_link']='Politica de confidențialitate';
$ec_lang['terms_link']='Termeni de utilizare';
$ec_lang['index_main_title']='Calculatoare Inginerești Gratuite Online';
$ec_lang['index_meta_desc_plain']='Calculatoare gratuite de inginerie hidraulică pentru conducte, canale, deversoare și irigații. Rulează direct în browser, funcționează offline și sunt disponibile în 27 de limbi.';
$ec_lang['calc_set_units']='Alegeți unitatea de măsură:';
$ec_lang['calc_set_units_tip']='Stabilește unitatea de măsură pentru toate câmpurile deodată. Nedistructiv: numerele pe care le-ați introdus rămân exact așa cum sunt, iar fiecare este acum citit în noua unitate. Un 6 rămâne 6, dar acum înseamnă 6 țoli în loc de 6 milimetri.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Restabilește valorile implicite';
$ec_lang['calc_defaults_confirm']='Resetează calculatorul la valorile implicite inițiale?';
$ec_lang['points_data_note']='(sau Copiați/Lipiți folosind zona de date)';
$ec_lang['points_data_heading']='Date calculator<br />(folosiți Copiați pentru a vedea formatul)';
$ec_lang['points_data_points_heading']='Date despre puncte<br />(folosiți Copiați pentru a vedea formatul)';
$ec_lang['points_data_copy']='Copiați';
$ec_lang['points_data_paste']='Lipiți';
$ec_lang['points_data_msg_line']='Nu a fost lipit nimic. Rândul {n} nu a putut fi citit ca stație și cotă.';
$ec_lang['points_data_msg_none']='Nu a fost lipit nimic. Nu s-a găsit nicio pereche stație-cotă.';
$ec_lang['calc_inputs']='Date de intrare';
$ec_lang['calc_results']='Rezultate';
$ec_lang['view_hide_line']='Ascunde această linie';
$ec_lang['view_printable']='Versiune tipăribilă (reîncărcați/actualizați pentru a restaura)';
$ec_lang['ec_name_label']='Salvați acest calcul:';
$ec_lang['ec_name_placeholder']='Nume';
$ec_lang['ec_name_tip']='Salvează valorile introduse în URL pentru marcaj, recuperare istoric și partajare';
$ec_lang['calc_copy_link']='Copiați linkul';
$ec_lang['ec_related_calcs']='Calculatoare conexe:';
$ec_lang['calc_copy_link_done']='Copiat!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Pierdere de Sarcină Conductă Darcy-Weisbach';
$ec_lang['dw_main_title']='Calculator Gratuit Online Pierdere de Sarcină Conductă Darcy-Weisbach';
$ec_lang['dw_main_desc']='Pierdere de Sarcină Conductă Darcy-Weisbach la Diametru, Rugozitate și Debit Date';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Înălțimea de rugozitate absolută, e, a peretelui conductei. Valori tipice: oțel (nou) 0,046 mm, oțel (uzat) 0,15 mm, HDPE 0,003 mm, PVC/uPVC 0,0015 mm, beton 0,3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s pentru apă curată la 20°C">Vâscozitate cinematică, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Vâscozitate cinematică, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s pentru apă curată la 20°C';
$ec_lang['dw_reynolds_number']='Numărul Reynolds, Re';
$ec_lang['dw_flow_regime']='Regimul de curgere';
$ec_lang['dw_regime_laminar']='laminar';
$ec_lang['dw_regime_transitional']='tranzitoriu';
$ec_lang['dw_regime_turbulent']='turbulent';
$ec_lang['dw_friction_factor_method']='Metoda factorului de frecare';
$ec_lang['dw_friction_factor']='Factorul de frecare, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Pierdere de Sarcină Conductă Hazen-Williams';
$ec_lang['hw_main_title']='Calculator Gratuit Online Pierdere de Sarcină Conductă Hazen-Williams';
$ec_lang['hw_main_desc']='Pierdere de Sarcină Conductă Hazen-Williams la Diametru, Rugozitate și Debit Date';
$ec_lang['hw_hgl_1']='HGL aval';
$ec_lang['hw_hgl_2']='HGL amonte';
$ec_lang['hw_elev_up']='Cotă amonte';
$ec_lang['hw_pressure_up']='Presiune amonte';
$ec_lang['hw_elev_down']='Cotă aval';
$ec_lang['hw_pressure_down']='Presiune aval';
$ec_lang['hw_pressure_check']='Verificare presiune';
$ec_lang['hw_pressure_ok_short']='Presiune pozitivă';
$ec_lang['hw_pressure_neg_short']='Presiune negativă';
$ec_lang['hw_pressure_neg']='Presiunea aval este sub zero. HGL coboară sub conductă, astfel încât conducta nu ar curge plină, iar acest rezultat poate să nu fie valid.';
$ec_lang['hw_roughness']='Coeficientul Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>Acest calculator nu modelează profilul conductei între cele două capete.</dt><dd>Utilizează doar cotele amonte și aval introduse de dumneavoastră. Dacă terenul se ridică mai sus decât oricare dintre capete undeva între ele, presiunea în acel punct înalt este mai mică decât orice presiune raportată aici. Rulați din nou calculatorul pentru lungimea de la capătul amonte până la punctul înalt pentru a-l verifica.</dd><dd>Acolo unde HGL coboară sub conductă, apa este sub presiune negativă. Aerul iese din soluție, o conductă cu pereți subțiri se poate prăbuși, iar apă subterană murdară poate fi atrasă prin îmbinări. Mențineți linia sub presiune pozitivă peste tot și luați în considerare o supapă de aer la fiecare punct înalt.</dd><dt>Presiunea amonte este o condiție la limită pe care o furnizați dumneavoastră.</dt><dd>Citiți-o de pe un manometru, de la nivelul apei dintr-un rezervor (înălțimea apei deasupra conductei) sau de pe curba pompei. O pompă furnizează o presiune mai mică pe măsură ce debitul crește, așa că folosiți punctul de pe curbă care corespunde debitului introdus mai sus.</dd><dt>Adunați dumneavoastră coeficienții de pierdere minoră (locală).</dt><dd>Însumați valorile K pentru fiecare vană, cot, teu, contor și intrare de pe linie și introduceți acel total. Urmați linkul de la acel câmp pentru valori tipice. Pe o magistrală de transport lungă, aceste pierderi sunt mici în comparație cu frecarea, dar în conductele scurte dintr-o stație ele pot reprezenta cea mai mare parte a pierderii.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Manning Canal cu Secțiune Neregulată';
$ec_lang['mi_main_title']='Calculator Gratuit Online Manning pentru Canal cu Secțiune Neregulată';
$ec_lang['mi_main_desc']='Calculator Manning de Curgere Uniformă în Canal cu Secțiune Neregulată';
$ec_lang['mi_waterSurfaceElevation']='Cota suprafeței apei';
$ec_lang['mi_q_617']='<span class="ec-help" title="Debitul compozit, Q, folosind un n compozit pentru fiecare regiune conform Chow 6-17, viteze egale">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Puncte de secțiune transversală';
$ec_lang['mi_groupPoint']='Punct';
$ec_lang['mi_groupSegment']='Segment';
$ec_lang['mi_groupRegion']='Regiune';
$ec_lang['mi_station']='Sta.';
$ec_lang['mi_elevation']='Cotă';
$ec_lang['mi_n']='n';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />limita<br />regiunii<br />(Mal)';
$ec_lang['mi_tau']='Efort<br />tangenț.<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />comp.';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n compozit';
$ec_lang['mi_notes_1_def']='Acest calculator urmează Manualul de Referință HEC-RAS în calculul n compozit de regiune folosind Chow 1959, pagina 136, ecuația 6-17 (nu 6-18).';


$ec_lang['mi_notes_2_term']='Placare cu rocă';
$ec_lang['mi_notes_2_def']='Folosiți Calculatorul Manning pentru Canal Trapezoidal pentru a proiecta placarea cu rocă. Acest calculator este mai potrivit pentru secțiuni naturale.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Manning Curgere Conductă';
$ec_lang['mpf_main_title']='Calculator Gratuit Online Manning Curgere Conductă';
$ec_lang['mpf_main_desc']='Formula Manning Curgere Uniformă în Conductă la Pantă și Adâncime Date';
$ec_lang['mpf_pipe_diameter']='Diametrul conductei, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Coeficientul de rugozitate Manning, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Panta de frecare, S<sub>f</sub></a><span class="ec-help" title="Uneori egală cu panta conductei. Urmați linkul pentru explicație (doar în engleză)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Adâncime relativă de curgere, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Debit, Q';
$ec_lang['mpf_flow_tip']='Debitul și adâncimea sunt calculate pentru o conductă infinit de lungă. Pentru a introduce acest debit în conductă poate fi necesară o adâncime mai mare a apei din amonte. Vedeți Notele de mai jos pentru detalii și un videoclip tutorial.';
$ec_lang['mpf_velocity']='Viteză, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Energie cinetică exprimată ca înălțime a coloanei de apă, v²/2g">Sarcina de viteză, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Aria de curgere, A';
$ec_lang['mpf_pipe_area']='Aria conductei, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Arie relativă, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Perimetrul udat, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Raza hidraulică, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Lățimea suprafeței libere, T';
$ec_lang['mpf_froude_number']='Numărul Froude, Fr';
$ec_lang['mpf_shear_stress']='Efortul tangențial mediu, τ';
$ec_lang['mpf_full_flow']='Debit la plin, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Raport față de debitul la plin, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Acesta este debitul și adâncimea în interiorul unei conducte <em>infinit lungi</em>.</dt><dd>Introducerea debitului în conductă poate necesita o adâncime a apei din amonte semnificativ mai mare. Adăugați cel puțin de 1,5 ori sarcina de viteză pentru a obține adâncimea din amonte sau <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">consultați tutorialul meu de 2 minute</a> pentru calculele standard ale nivelului din amonte ale podețelor folosind <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, programul gratuit pentru podețe al Administrației Federale a Autostrăzilor din S.U.A. (U.S. Federal Highway Administration).</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Proiectați o rețea de canalizare menajeră?</dt><dd>Consultați <a target="_blank" href="/sewslope.php">tabelele cu pantele minime ale canalizării</a> pentru conducte de la 4 la 96 inci (100 până la 2400 mm), date în m/m, mm/m și procente, și studiul <a target="_blank" href="/peakfact.php">factorilor de vârf pentru debite foarte mici</a>. Ambele sunt documente de referință disponibile doar în limba engleză.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Introduceți un Q țintă pozitiv.';
$ec_lang['mpf_solver_no_solution']='Fără soluție: Q depășește capacitatea conductei la y/d0 = 93.8% (Qmax = {qmax} în unitățile alese).';
$ec_lang['mpf_solve_btn']='Calculează';
$ec_lang['mpf_solve_for_flow']='pentru debit, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Manning Pierdere de Sarcină Conductă';
$ec_lang['mphl_main_title']='Calculator Gratuit Online Manning Pierdere de Sarcină Conductă';
$ec_lang['mphl_main_desc']='Formula Manning Pierdere de Sarcină la Curgere Plină Dată';
$ec_lang['mphl_pipe_length']='Lungimea, L';
$ec_lang['mphl_area']='Arie, A';
$ec_lang['mphl_total_junction_k']='Coeficient de pierdere minoră (locală), k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Coeficient de pierdere, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Coeficient de pierdere minoră (locală), km. Aceste pierderi apar la joncțiuni de conducte, intrări, ieșiri, coturi și vane — termenul „minoră” este convențional, dar înșelător; pe o conductă scurtă pot egala sau depăși pierderile prin frecare. Valori tipice k: intrare cu muchie ascuțită 0,5, fiecare cot de 45° 0,2–0,3, vană cu sertar (complet deschisă) 0,1, vană fluture 0,2, ieșire (spre rezervor sau atmosferă) 1,0. Însumați toate fitingurile pentru km total. Valoarea implicită 2,0 presupune o intrare, o ieșire și două coturi de 45°.';
$ec_lang['mphl_friction_slope']='Panta de frecare';
$ec_lang['mphl_friction_loss']='Pierdere prin frecare, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Pierdere minoră (locală), h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Pierdere totală, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='EGL aval';
$ec_lang['mphl_egl_2']='EGL amonte';
$ec_lang['mphl_hgl_egl_tip']='Acest rezultat poate să nu fie valid acolo unde conducta se ridică deasupra liniei piezometrice.';
$ec_lang['mphl_note_1']='<dl><dt>Acest calculator nu modelează profilul conductei între cele două capete.</dt><dd>Dacă HGL coboară sub partea superioară a conductei în orice punct, acest calcul poate să nu fie valid.</dd><dt>Pentru o condiție de intrare deschisă (podeț), este necesar să se verifice condițiile de control la intrare.</dt><dd>1. HGL amonte trebuie să fie deasupra cotei de adâncime normală amonte a curgerii (și mai sus decât conducta!).</dd><dd>2. Nivelul apei din amonte al unui podeț este mai bine reprezentat de EGL amonte decât de HGL amonte.</dd><dd>3. Consultați <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">tutorialul meu de 2 minute</a> pentru calculele simple standard ale nivelului din amonte ale podețelor folosind <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, programul gratuit pentru podețe al Administrației Federale a Autostrăzilor din S.U.A.</dd><dd>4. Această pagină rezolvă doar cazul de control la ieșire: o conductă care curge plină, unde condițiile din aval determină sarcina. Proiectarea podețelor înseamnă a decide dacă predomină controlul la intrare sau la ieșire, așa că folosiți HY-8 ori de câte ori oricare dintre cele două ar putea predomina.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Manning Canal Trapezoidal';
$ec_lang['mtc_main_title']='Calculator Gratuit Online Formula Manning Canal Trapezoidal';
$ec_lang['mtc_main_desc']='Formula Manning Curgere Uniformă în Canal Trapezoidal la Pantă și Adâncime Date';
$ec_lang['mtc_bottom_width']='Lățimea fundului, b';
$ec_lang['mtc_side_slope_1']='Taluz 1, z<sub>1</sub> (orizontal/vertical)';
$ec_lang['mtc_side_slope_2']='Taluz 2, z<sub>2</sub> (orizontal/vertical)';
$ec_lang['mtc_channel_slope']='Panta canalului, S';
$ec_lang['mtc_flow_depth']='Adâncimea de curgere, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Unghi de curbă, β</a><span class="ec-help" title="Pentru dimensionarea anrocamentului. Urmați linkul pentru schemă."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Densitate relativă la apă. Valoare tipică ≈ 2,65 pentru rocă concasată">Densitatea relativă a rocii, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Dimensiunea de proiectare a rocii, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n din dimensiunea de proiectare a rocii (metoda Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n din dimensiunea de proiectare a rocii (metoda Blodgett)';
$ec_lang['mtc_n_bathurst']='n din dimensiunea de proiectare a rocii (metoda Bathurst)';
$ec_lang['mtc_n_pi']='n din dimensiunea de proiectare a rocii (P&I, metoda Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett față de Bathurst';
$ec_lang['mtc_pi_range_check']='Verificare interval P&I';
$ec_lang['mtc_pi_ok']='d50 în intervalul P&I';
$ec_lang['mtc_pi_ok_tip']='0,28–0,36 ft (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='N/A';
$ec_lang['mtc_pi_out_of_range']='În afara intervalului';
$ec_lang['mtc_pi_tip']='Extrapolare în afara intervalului de date de 0,28–0,36 ft pe baza căruia a fost dezvoltată această ecuație — a se trata ca o verificare aproximativă, nu ca bază de proiectare';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Conform Isbash (1936) și Comitatul Maricopa, Arizona, SUA.">Dimensiunea necesară a rocii unghiulare de fund, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Conform Isbash (1936) și Comitatul Maricopa, Arizona, SUA.">Dimensiunea necesară a rocii unghiulare pentru taluzul 1, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Conform Isbash (1936) și Comitatul Maricopa, Arizona, SUA.">Dimensiunea necesară a rocii unghiulare pentru taluzul 2, D<sub>50</sub> (Isbash & MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Conform Maynord, Ruff și Abt (1989). Într-o curbă, roca este dimensionată pentru o viteză de curbă de 4/3 din viteza medie, conform California Division of Highways (1970); valoarea proprie de 1,5 a lui Maynord se aplică canalelor naturale.">Dimensiunea necesară a rocii unghiulare, D<sub>50</sub> (Maynord, Ruff și Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Dimensiunea necesară a rocii unghiulare, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Viteză rezonabilă pentru ipotezele de curgere uniformă.';
$ec_lang['mtc_vel_low']='Viteză mică — risc de sedimentare.';
$ec_lang['mtc_vel_high']='Viteza este ridicată și poate să nu fie realistă; verificați eroziunea îmbrăcăminții canalului, adâncimea suplimentară în curbe și pierderea de energie la lărgiri sau obstacole.';
$ec_lang['mtc_iteration_tip']='Alegeți o opțiune de rugozitate (B/B pentru Blodgett–Bathurst este recomandată) și o opțiune de dimensiune a rocii (Isbash recomandată) pentru a itera automat către o dimensiune uniformă a rocii pentru debitul dorit. Vedeți Notele de mai jos pentru metoda completă. Pentru a omite iterația, introduceți propria valoare de rugozitate (urmați linkul pentru îndrumări) și ignorați dimensiunea rocii.';
$ec_lang['mtc_note_1']='<dl><dt>Iterație automată de dimensionare a rocii și rugozității</dt><dd>Alegeți o opțiune de rugozitate (B/B pentru Blodgett–Bathurst este recomandată) și o opțiune de dimensiune de proiectare a rocii (Isbash recomandată). Ajustați adâncimea și factorul de siguranță al dimensiunii rocii pentru a atinge debitul dorit cu o dimensiune uniformă a rocii. De fiecare dată când modificați o valoare de intrare, calculatorul repetă acești pași: 1. Rugozitatea este calculată din dimensiunea de proiectare a rocii. 2. Valoarea rugozității din metoda aleasă de dvs. este copiată în rugozitatea de intrare. 3. Debitul canalului și dimensiunea necesară a rocii sunt calculate. 4. Dimensiunea de proiectare a rocii este ajustată. 5. Pașii se repetă până când eroarea din dimensiunea de proiectare a rocii devine foarte mică.</dd><dt>Calculator de bază (fără iterație)</dt><dd>Introduceți valoarea dorită de rugozitate. Ignorați zona de intrare a dimensiunii de proiectare a rocii.</dd></dl>';
$ec_lang['mtc_note_2_term']='Verificare viteză';
$ec_lang['mtc_note_2_def']='Viteza mare indică faptul că a existat o cădere de nivel mare, care a generat o energie specifică atât de ridicată. Acea energie se poate pierde rapid la lărgiri, curbe sau obstacole. Verificați dacă acest lucru este rezonabil pentru amplasament.';
$ec_lang['mtc_solver_no_solution']='Nu s-a găsit nicio soluție pentru Q dat cu aceste date de intrare ale canalului.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Deversor Simplu';
$ec_lang['ws_main_title']='Calculator Gratuit Online pentru Deversor Simplu cu Creastă Lată';
$ec_lang['ws_main_desc']='Calculator pentru Deversor Simplu cu Creastă Lată';
$ec_lang['ws_weirLength']='Lungimea deversorului, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Energie pe unitatea de greutate a apei — o înălțime a coloanei de apă, nu o presiune">Sarcină, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Coeficientul deversorului, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Note';
$ec_lang['ws_notes_we_term']='Ecuația deversorului';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Deversor Neregulat';
$ec_lang['wi_main_title']='Calculator Gratuit Online pentru Deversor Neregulat, Segmentat, cu Adâncime Variabilă';
$ec_lang['wi_main_desc']='Calculator pentru Deversor Neregulat';
$ec_lang['wi_weirPoints']='Puncte ale deversorului';
$ec_lang['wi_pondingHeight']='Înălțimea acumulării';
$ec_lang['wi_incrementalFlow']='Debit incremental';
$ec_lang['wi_cumulativeFlow']='Debit cumulat';
$ec_lang['wi_notes_we_def']='q = dacă (length = 0) atunci 0 altfel dacă (slope=0) atunci cw*length*d<sub>0</sub><sup>1.5</sup> altfel cw/(2.5*slope) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) unde d<sub>1</sub> și d<sub>0</sub> sunt întotdeauna pozitive sau zero';
// Orifice Flow
$ec_lang['or_main_menu']='Debit prin Orificiu';
$ec_lang['or_main_title']='Calculator Gratuit Online pentru Debitul prin Orificiu';
$ec_lang['or_main_desc']='Debit prin Orificiu — Liber sau Înecat';
$ec_lang['or_shape_circular']='Circulară';
$ec_lang['or_shape_rectangular']='Dreptunghiulară';
$ec_lang['or_diameter']='<span class="ec-help" title="Diametru pentru circular; înălțime pentru dreptunghiular">Diametru sau înălțime, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Numai deschideri dreptunghiulare">Lățime, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Fundul deschiderii">Cota radierului <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Nivelul apei amonte';
$ec_lang['or_twe']='Nivelul apei aval';
$ec_lang['or_cd']='Coeficient de debit, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Cota centroidului';
$ec_lang['or_head']='<span class="ec-help" title="Energie pe unitatea de greutate a apei — o înălțime a coloanei de apă, nu o presiune">Sarcină efectivă, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Aria deschiderii, A';
$ec_lang['or_regime']='Verificarea regimului de orificiu';
$ec_lang['or_regime_valid']='Curgere liberă';
$ec_lang['or_regime_submerged']='Orificiu înecat';
$ec_lang['or_regime_submerged_tip']='TWE deasupra centroidului — regimul de orificiu rămâne valid';
$ec_lang['or_regime_warn']='În afara regimului de orificiu';
$ec_lang['or_regime_warn_tip']='Nivelul apei amonte este sub coronamentul (partea superioară a) deschiderii';
$ec_lang['or_regime_twe_above_hwe']='Verificați datele de intrare';
$ec_lang['or_regime_twe_above_hwe_tip']='Nivelul apei aval (TWE) depășește nivelul apei amonte (HWE)';
$ec_lang['or_notes_1_term']='Ecuația orificiului';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Pentru curgere liberă: h = HWE − centroid. Pentru curgere înecată (TWE deasupra radierului): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Regimul orificiului';
$ec_lang['or_notes_2_def']='Ecuațiile de debit prin orificiu se aplică atunci când suprafața apei din amonte este deasupra coronamentului (partea superioară) deschiderii. Când nivelul din amonte este sub coronament, utilizați în schimb o ecuație de deversor.';
$ec_lang['or_notes_3_term']='Coeficient de debit';
$ec_lang['or_notes_3_def']='C<sub>d</sub> variază de la aproximativ 0,60–0,65 pentru orificii cu muchii ascuțite. Intrările rotunjite sau reintrante folosesc valori diferite. Consultați <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> sau Manualul de Referință Hidraulică HEC-RAS pentru îndrumări.';
$ec_lang['or_notes_4_term']='Înecare';
$ec_lang['or_notes_4_def']='Când TWE este deasupra radierului deschiderii, acest calculator aplică automat ecuația orificiului înecat folosind h = HWE − TWE. Când TWE este la nivelul radierului sau sub acesta, se presupune curgere liberă și h = HWE − centroid.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Micro-Hidroenergie';
$ec_lang['mhp_main_title']='Calculator gratuit online de micro-hidroenergie';
$ec_lang['mhp_main_desc']='Calculator de putere pentru micro-hidrocentrale la cursul apei (fără baraj)';
$ec_lang['mhp_gross_head']='Cădere brută, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Diametrul conductei sub presiune (conducta de alimentare)">Diametrul conductei sub presiune, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Randamentul centralei, η (0–1)';
$ec_lang['mhp_vel_check']='Verificarea vitezei';
$ec_lang['mhp_hl_check']='Verificarea pierderii de sarcină';
$ec_lang['mhp_hnet']='Cădere netă, H<sub>net</sub>';
$ec_lang['mhp_power']='Putere produsă, P';
$ec_lang['mhp_annual_kwh']='P ca energie anuală';
$ec_lang['mhp_vel_low']='Viteză mică — risc de sedimentare și antrenare de aer.';
$ec_lang['mhp_vel_high']='Viteză ridicată — verificați pierderile la tranziții, energia disponibilă și lovitura de berbec.';
$ec_lang['mhp_vel_ok_short']='OK';
$ec_lang['mhp_vel_high_short']='Ridicată';
$ec_lang['mhp_vel_low_short']='Mică';
$ec_lang['mhp_vel_ok_tip']='Viteza se află în intervalul eficient pentru proiectarea conductei sub presiune.';
$ec_lang['mhp_hl_ok_tip']='Pierderea de sarcină este sub 10% din sarcina brută. Această dimensiune de conductă este economică.';
$ec_lang['mhp_hl_warn_tip']='Pierderea de sarcină depășește 10% din sarcina brută. Luați în considerare o conductă mai mare.';
$ec_lang['mhp_hl_bad_tip']='Pierderea de sarcină depășește 20% din sarcina brută. Redimensionați conducta.';
$ec_lang['mhp_notes_1_term']='Pierdere de sarcină';
$ec_lang['mhp_notes_1_def']='Pierderea totală h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, unde h<sub>f</sub> = f(L/D)(v²/2g) este pierderea prin frecare Darcy-Weisbach, iar h<sub>m</sub> = k<sub>m</sub>·v²/2g acoperă intrarea, coturile și armăturile. Căderea netă H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Viteză';
$ec_lang['mhp_notes_2_def']='Verificați dacă viteza este rezonabilă pentru căderea disponibilă și costul conductei. O viteză foarte mică poate indica o conductă supradimensionată; o viteză foarte mare poate crește pierderile prin frecare și riscul de lovitură de berbec.';
$ec_lang['mhp_notes_3_term']='Ținta pierderilor de sarcină';
$ec_lang['mhp_notes_3_def']='Pierderile din conducta forțată (conducta de aducțiune) sub 10% din căderea brută sunt în general economice. Compromisul optim între costul conductei și puterea pierdută se situează adesea în jurul valorii de 4–6% atunci când prețul electricității este ridicat.';
$ec_lang['mhp_notes_6_term']='Randament';
$ec_lang['mhp_notes_6_def']='Randamentul tipic al centralei η variază între 0,70 și 0,85 pentru turbinele Pelton și cu flux încrucișat comune în micro-hidroenergie. Utilizați 0,75 ca primă estimare conservatoare.';
$ec_lang['mhp_notes_7_term']='Energie anuală';
$ec_lang['mhp_notes_7_def']='Energia anuală presupune funcționare continuă la debit maxim (8.760 de ore/an). Producția reală va fi mai mică din cauza variației sezoniere a debitului, întreruperii pentru întreținere și factorului de sarcină.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Timp de Golire a Iazului și Rezervorului';
$ec_lang['odt_main_title']='Calculator Gratuit Online Timp de Golire a Iazului, Bazinului și Rezervorului (Orificiu)';
$ec_lang['odt_main_desc']='Timp de Golire a Iazului, Bazinului sau Rezervorului — Evacuare prin Orificiu, Metoda Volumului Conic';
$ec_lang['odt_h1_elev']='Cota inițială a suprafeței apei';
$ec_lang['odt_a1']='Aria inițială, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Cota finală a suprafeței apei';
$ec_lang['odt_a0']='Aria la nivelul orificiului, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Interpolată din modelul conic la cota finală">Aria finală, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Verificarea cotei finale';
$ec_lang['odt_h2_ok']='Cota finală deasupra vârfului orificiului';
$ec_lang['odt_h2_warn']='Cota finală la nivelul sau sub vârful orificiului';
$ec_lang['odt_h2_warn_tip']='Vârful orificiului = centroid + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Diametru (circular) sau înălțime (dreptunghiular)">D orificiu <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Numai dreptunghiular">Lățimea orificiului, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Timp de golire (s)';
$ec_lang['odt_t_min']='Timp de golire (min)';
$ec_lang['odt_t_hr']='Timp de golire (ore)';
$ec_lang['odt_t_day']='Timp de golire (zile)';
$ec_lang['odt_notes_1_term']='Formulă';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) dă timpul de golire de la sarcina H până la orificiu. Timp de golire = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), unde H<sub>1</sub> = cota inițială − cota orificiului, H<sub>2</sub> = cota finală − cota orificiului.';
$ec_lang['odt_notes_2_term']='Metodă';
$ec_lang['odt_notes_2_def']='Metoda volumului conic modelează iazul sau bazinul ca o secțiune conică între aria inițială A<sub>1</sub> la suprafața inițială a apei și aria A<sub>0</sub> la cota centroidului orificiului. A<sub>2</sub>, aria iazului la cota finală, este interpolată din A<sub>1</sub> și A<sub>0</sub> folosind modelul secțiunii conice. Timpul de golire de la cota inițială la cea finală este egal cu timpul total de golire de la H<sub>1</sub> la orificiu minus timpul rămas de golire de la H<sub>2</sub> la orificiu.';
$ec_lang['odt_h1']='<span class="ec-help" title="Cota inițială a suprafeței apei minus cota centroidului orificiului">Sarcina inițială, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Debit maxim, Q<sub>max</sub>';
$ec_lang['odt_vol']='Volum golit';
$ec_lang['odt_sketch_start']='Început';
$ec_lang['odt_sketch_end']='Sfârșit';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Distanța dintre emițătoare, S<sub>e</sub>';
$ec_lang['ip_sl']='Distanța dintre laterale, S<sub>l</sub>';
$ec_lang['ip_n_e']='Emițătoare per lateral, n<sub>e</sub>';
$ec_lang['ip_n_l']='Laterale per zonă, n<sub>l</sub>';
$ec_lang['ip_d']='Adâncimea țintă de aplicare, d';
$ec_lang['ip_a_e']='Suprafața per emițător, A<sub>e</sub>';
$ec_lang['ip_pr']='Rata de aplicare, PR';
$ec_lang['ip_q_lat']='Debit pe lateral, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Debitul zonei, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Timp de funcționare (ore)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Infiltrația Canalului';
$ec_lang['cs_main_title']='Calculator Online Gratuit pentru Pierderi prin Infiltrație și Eficiența de Transport a Canalului';
$ec_lang['cs_main_desc']='Pierderi prin Infiltrație & Eficiența de Transport a Canalului — Metoda Influx-Eflux';
$ec_lang['cs_Q_in']='Influx, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Eflux, Q<sub>out</sub>';
$ec_lang['cs_L']='Lungimea tronsonului, L';
$ec_lang['cs_Q_loss']='Rata de pierderi prin infiltrație, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Verificare măsurători';
$ec_lang['cs_pct_loss']='Fracție pierdută';
$ec_lang['cs_Ec']='Eficiența de transport, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Clasificare eficiență';
$ec_lang['cs_Vol_day']='Volum pierdut zilnic';
$ec_lang['cs_Vol_year']='Volum pierdut anual';
$ec_lang['cs_Q_loss_per_L']='Pierdere pe unitate de lungime, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Valoarea apei';
$ec_lang['cs_lining_cost']='Costul căptușelii';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Obiectiv de eficiență a transportului după căptușire; fracție 0–1">Obiectiv de căptușeală, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Suprafață căptușeală, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Valoare anuală pierdută';
$ec_lang['cs_annual_value_recovered']='Valoare anuală recuperată';
$ec_lang['cs_lining_total_cost']='Costul total al căptușelii';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Amortizare simplă = costul total al căptușelii ÷ valoarea anuală recuperată">Perioadă de amortizare <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — infiltrație detectată';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — fără pierdere măsurabilă';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — verificați măsurătorile';
$ec_lang['cs_Ec_good']='Bun — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Satisfăcător — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Slab — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='Metoda influx-eflux estimează infiltrația prin măsurarea debitului la intrarea și ieșirea unui tronson de canal: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Eficiența de transport E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Volumul anual presupune funcționare continuă la debit maxim; pierderea reală este mai mică pentru canale sezoniere sau cu debit parțial.';
$ec_lang['cs_notes_2_term']='Clasificarea eficienței';
$ec_lang['cs_notes_2_def']='Canale de pământ necăptușite tipice: E<sub>c</sub> = 60–80%. Canale de pământ bine întreținute: 75–85%. Canale cu căptușeală din beton: 90–98%. Pierderi prin infiltrație peste 30% din debitul de intrare justifică adesea o investiție în căptușire. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Amortizarea Căptușelii';
$ec_lang['cs_notes_3_def']='Introduceți valoarea apei și costul căptușelii în orice monedă consistentă. Suprafață căptușeală = lungimea tronsonului × perimetrul udat — perimetrul udat al secțiunii transversale a canalului la adâncimea de curgere măsurată (lățimea fundului plus ambii taluzi udați). Valoarea anuală recuperată presupune că canalul căptușit atinge în mod continuu E<sub>c</sub> țintă. Amortizarea reală va fi mai lungă pentru canale sezoniere sau dacă căptușeala nu atinge eficiența țintă.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, ediția a 3-a (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='Despre';
$ec_lang['install_main_menu']='Instalare';
$ec_lang['install_main_title']='Instalează EngCalcs';
$ec_lang['install_main_desc']='Adaugă pe dispozitiv pentru utilizare offline';
$ec_lang['install_intro']='EngCalcs este o aplicație web progresivă (PWA). Odată instalată, toate calculatoarele funcționează complet offline — nu este nevoie de conexiune la internet.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Deschideți orice pagină de calculator în Chrome.</li><li>Atingeți butonul <strong>⬇ Instalare</strong> din bara de navigare de sus sau atingeți meniul browserului (⋮) și alegeți <strong>Adăugare pe ecranul de start</strong>.</li><li>Atingeți <strong>Instalare</strong> în fereastra care apare.</li><li>EngCalcs apare pe ecranul de start și funcționează offline.</li>';
$ec_lang['install_now_btn']='⬇ Instalează acum';
$ec_lang['install_prompt_unavailable']='Fereastra de instalare nu este disponibilă — folosiți meniul browserului.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Deschideți orice pagină de calculator în Safari.</li><li>Atingeți butonul <strong>Distribuire</strong> (pătrat cu săgeată în sus).</li><li>Derulați în jos și atingeți <strong>Adăugare pe ecranul de pornire</strong>.</li><li>Atingeți <strong>Adaugă</strong>. EngCalcs apare pe ecranul de start.</li>';
$ec_lang['install_ios_note']='Pe iOS, instalarea se face întotdeauna prin meniul Distribuire — nu există o fereastră automată de instalare.';
$ec_lang['install_desktop_heading']='Computer (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Deschideți orice pagină de calculator.</li><li>Faceți clic pe <strong>pictograma de instalare</strong> (⊕ sau pictograma unui computer) din bara de adrese a browserului sau deschideți meniul browserului și alegeți <strong>Instalare EngCalcs…</strong></li><li>Faceți clic pe <strong>Instalare</strong>. EngCalcs se deschide ca o aplicație independentă.</li>';
$ec_lang['install_firefox_heading']='Firefox / Alte browsere';
$ec_lang['install_firefox_body']='Dacă browserul nu oferă o opțiune de instalare, folosiți calculatoarele în browser ca de obicei. După prima vizită, paginile sunt stocate automat în cache pentru utilizare offline. Firefox pe desktop este cazul obișnuit.';
$ec_lang['install_cached_heading']='Ce este salvat în memoria cache';
$ec_lang['install_cached_body']='La prima instalare a EngCalcs, toate paginile calculatoarelor și fișierele lor suport (scripturi, stiluri) sunt salvate automat pe dispozitivul dvs. După aceea, totul funcționează fără conexiune la internet. Limba aleasă este reținută de la ultima vizită online.';
$ec_lang['contact_main_menu']='Contacteaza';
$ec_lang['about_main_title']='Despre calculatoarele de inginerie HawsEDC';
$ec_lang['about_main_desc']='Misiune, software liber și contribuții';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Misiune</h3><p>Calculatoarele de Inginerie HawsEDC sunt oferite gratuit online din 2010. Ele există pentru a servi ingineri și muncitori de teren din întreaga lume — în special cei care lucrează în regiuni cu deficit de apă, resurse limitate sau insuficient deservite. Aceste instrumente fac parte dintr-o misiune umanitară mai amplă: să spună fiecărui om în cel mai practic și eficient mod posibil <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">că este iubit și prețuit pentru totdeauna, că nu are nimic de care să se teamă și că nu va ruina totul</a>.</p><p>Calculatoarele sunt vehiculul. Destinația este o lume fără suferință.</p><h3>Licență de software liber și cu sursă deschisă</h3><p>Tot codul este publicat sub <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 sau mai nou</a> — liber ca în libertate. Puteți utiliza, studia, modifica și redistribui codul în aceleași condiții.</p><p>Site-ul care îl găzduiește este oferit gratuit astăzi și din 2010; dacă într-o zi nu va mai putea fi, software-ul rămâne al dumneavoastră, pentru a-l rula.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Cod Sursă</h3><p>Codul sursă complet este disponibil public pe GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Puteți răsfoi codul, semnala probleme sau face fork la depozit acolo.</p><h3>Contribuție</h3><p>Orice ajutor este binevenit. <a href="contact.php">Contactați-l pe Tom Haws</a>.</p><ul><li><strong>Traduceri:</strong> Sugerați o formulare mai bună. Îmbunătățiți sau adăugați o limbă.</li><li><strong>Rapoarte de erori:</strong> Utilizați formularul de feedback pe orice pagină de calculator sau semnalați o problemă pe GitHub.</li><li><strong>Calculatoare noi:</strong> Ideile pentru instrumente de inginerie hidraulică care servesc lucrătorilor de teren și practicienilor în irigații sunt deosebit de binevenite.</li><li><strong>Găzduire:</strong> Dacă puteți oglindi aceste calculatoare pentru o regiune cu conectivitate limitată, vă rugăm să mă contactați.</li></ul><h3>Utilizare offline</h3><p>Deschideți o dată oricare calculator cât timp sunteți conectat la internet și toate vor continua să funcționeze când nu mai sunteți: browserul dvs. stochează întreaga suită pe măsură ce lucrați. Mecanismul este o <strong>Aplicație Web Progresivă (PWA)</strong>. După aceea, toate calculatoarele funcționează offline — nu este necesar internetul.</p><p>Pe Android sau iOS, folosiți opțiunea „Adaugă pe ecranul principal” din browserul dvs. pentru a instala EngCalcs ca aplicație pe dispozitivul dvs. Pe desktop, căutați pictograma de instalare în bara de adrese a browserului.</p><p>Puteți, de asemenea, să salvați orice calculator individual folosind meniul „Salvare ca…” din browser pentru utilizare offline ocazională.</p><h3>Contact</h3><p>Tom Haws, inginer hidraulic și fondatorul acestor calculatoare.<br />Folosiți formularul de feedback pe orice pagină de calculator sau accesați codul sursă pe <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='Trimiteți un mesaj lui Tom Haws';
$ec_lang['contactYourName']='Numele dumneavoastră:';
$ec_lang['contactYourEmail']='Adresa dumneavoastră de e-mail:';
$ec_lang['contactSubject']='Subiect:';
$ec_lang['contact_message']='Mesaj:';
$ec_lang['contactSpamPrefix']='Cinci plus unu este egal cu';
$ec_lang['contactSpamPostfix']='(Vă rugăm să scrieți cu litere. 1=unu 2=doi 3=trei 4=patru 5=cinci 6=șase 7=șapte +=plus 5+1=6)';
$ec_lang['contactSubmitButton']='Trimiteți Mesajul';
$ec_lang['contact_success']='Mulțumesc că ați luat timp pentru a scrie.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Proiectarea Canalului Rapid de Anrocament (Robinson)';
$ec_lang['rc_main_title']='Calculator Online Gratuit pentru Proiectarea Canalului Rapid de Anrocament — Robinson (1998)';
$ec_lang['rc_main_desc']='Dimensionarea Pietrei de Protecție a Canalului Rapid — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Panta fundului canalului rapid, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Debitul pe unitate de lățime la intrarea în canalul rapid. Pentru un canal cu lățimea fundului B și debitul total Q, utilizați q_t = Q / B.">Debit unitar total, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Porozitatea pietrei de protecție, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Densitate relativă la apă. Granit sau bazalt concasat tipic ≈ 2,65. Interval valid Robinson: 2,54–2,82.">Densitatea relativă a rocii, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Abaterea standard a granulozității. Piatră uniformă ≈ 1,25. Interval valid Robinson: 1,15–1,47.">Granulozitate SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="Înălțarea (Hp > yn) este de dorit, deoarece reduce eroziunea în amonte. (USDA)">Adâncimea normală în canalul de intrare, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Ec. 1 (S0 < 0.10) sau Ec. 2 (0,10–0,40). Valid: D50 15–278 mm, S0 0,02–0,40. În afara intervalului: extrapolat.">Dimensiunea mediană necesară a pietrei, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Ecuație aplicată';
$ec_lang['rc_sg_check']='Verificare densitate relativă';
$ec_lang['rc_SD_check']='Verificare granulozitate SD';
$ec_lang['rc_sg_ok']='sg în intervalul valid';
$ec_lang['rc_sg_ok_tip']='2,54–2,82 (Robinson)';
$ec_lang['rc_sg_low']='sg sub intervalul Robinson';
$ec_lang['rc_sg_high']='sg peste intervalul Robinson';
$ec_lang['rc_sg_high_tip']='Interval valid: 2,54–2,82';
$ec_lang['rc_SD_ok']='SD în intervalul valid';
$ec_lang['rc_SD_ok_tip']='1,15–1,47 (Robinson)';
$ec_lang['rc_SD_low']='SD sub intervalul Robinson';
$ec_lang['rc_SD_high']='SD peste intervalul Robinson';
$ec_lang['rc_SD_high_tip']='Interval valid: 1,15–1,47';
$ec_lang['rc_layer']='Grosimea stratului de piatră (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Raza curbei la coronamentul superior (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Lungimea arcului curbei la coronament';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Necesară pentru susținerea structurală a pietrei canalului rapid. “Nivelul minim de apă din aval, rezultat din tronsonul de ieșire și din rezistența canalului din aval, este suficient pentru a asigura stabilitatea pietrei de protecție în tronsonul de ieșire.” (Robinson)">Lungimea radierului de ieșire (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Rugozitatea Manning în canalul rapid, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Fracțiunea din qt care curge prin porii pietrei de protecție. Restul qs curge la suprafață. Implicit np = 0,45 pentru piatră concasată cu muchii ascuțite.">Viteza prin mantaua de piatră, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Debit unitar prin mantaua de piatră, q<sub>m</sub>';
$ec_lang['rc_qs']='Debit unitar la suprafață, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Adâncimea curgerii deasupra suprafeței pietrei, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="Înălțarea (Hp > yn) este de dorit, deoarece reduce eroziunea în amonte. (USDA)">Sarcina pe deversorul de intrare, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Verificare înălțare la intrare';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — înălțare în amonte';
$ec_lang['rc_pond_ok_tip']='Înălțarea în amonte de intrarea canalului rapid este de dorit; reduce eroziunea în amonte. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — fără înălțare — risc de eroziune la intrare';
$ec_lang['rc_pond_warn_tip']='Nu există înălțare în amonte de intrarea canalului rapid; poate apărea eroziune în amonte. (USDA)';
$ec_lang['rc_eq1']='Ec. 1 (S<sub>0</sub> < 0,10) — pantă lină';
$ec_lang['rc_eq2']='Ec. 2 (0,10 ≤ S<sub>0</sub> ≤ 0,40) — pantă abruptă';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0,02 — sub intervalul de validare Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0,40 — peste intervalul de validare Robinson';
$ec_lang['rc_notes_1_term']='Ecuații de dimensionare a pietrei';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) au elaborat două ecuații empirice pentru dimensiunea mediană a pietrei de protecție D<sub>50</sub> pe baza pantei canalului și a debitului unitar. Ecuația 1 se aplică pentru pante line (S<sub>0</sub> < 0,10); Ecuația 2 se aplică pentru pante abrupte (0,10 ≤ S<sub>0</sub> ≤ 0,40). Ambele ecuații necesită q<sub>t</sub> în m²/s și returnează D<sub>50</sub> în mm. Intervalul validat este 0,02 ≤ S<sub>0</sub> ≤ 0,40.';
$ec_lang['rc_notes_2_term']='Debitul unitar';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> este debitul unitar total la coronamentul canalului rapid (debit total pe unitate de lățime). Pentru un canal cu lățimea fundului B și debitul total Q, se poate aproxima q<sub>t</sub> ≈ Q / B, sau se poate calcula din condiția adâncimii critice la intrarea în canalul rapid.';
$ec_lang['rc_notes_3_term']='Curgerea prin mantaua de piatră';
$ec_lang['rc_notes_3_def']='O fracțiune din debitul total se deplasează prin porii pietrei de protecție (debitul prin mantaua q<sub>m</sub>); restul curge la suprafața pietrei (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). Adâncimea de curgere d se calculează din ecuația lui Manning aplicată debitului de suprafață q<sub>s</sub> cu rugozitatea canalului rapid n. Porozitatea implicită n<sub>p</sub> = 0,45 este tipică pentru piatra concasată cu muchii ascuțite.';
$ec_lang['rc_notes_5_term']='Intervalul valid al dimensiunii pietrei';
$ec_lang['rc_notes_5_def']='Ecuațiile au fost elaborate pentru un interval D<sub>50</sub> de 15 mm până la 278 mm. Rezultatele în afara acestui interval sunt extrapolate și trebuie utilizate cu judecată inginerească suplimentară.';
$ec_lang['rc_notes_6_term']='Cota radierului de ieșire';
$ec_lang['rc_notes_6_def']='Cota suprafeței superioare a pietrei de protecție în zona de ieșire trebuie să fie la sau sub cota fundului canalului aval. Dacă este mai ridicată, piatra de protecție de la ieșire va fi instabilă.';

$ec_lang['rc_notes_7_def']='Când adâncimea normală în canalul de intrare este mai mică decât sarcina hidraulică (H<sub>p</sub>) necesară pentru a evacua q<sub>t</sub>, apare restricție de debit sau înălțare în amonte de intrarea în canal. Aceasta este în general acceptabilă — înălțarea reduce viteza și previne eroziunea în amonte. Verificare: utilizați un calculator de deversor pentru a determina H<sub>p</sub> pentru q<sub>t</sub> și lățimea crestei date, și comparați cu adâncimea normală a canalului de intrare. Dacă H<sub>p</sub> depășește adâncimea normală, va apărea înălțare.';
$ec_lang['rc_notes_4_term']='Referință';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Design of rock chutes</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS publică, de asemenea, un <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">tabel Excel</a> bazat pe aceeași metodă.';
// Sketch labels
$ec_lang['rc_sketch_filter']          = 'Filtru';
$ec_lang['rc_sketch_top_crest_curve'] = 'Curbă de coronament';
$ec_lang['rc_sketch_outlet_apron']    = 'Radier de ieșire';
$ec_lang['rc_sketch_radius']          = 'rază';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Presiune Irigație';
$ec_lang['ip_main_title']='Calculator Online Gratuit pentru Presiunea de Irigație & Uniformitatea Distribuției';
$ec_lang['ip_main_desc']='Presiunea Ramurii Test și Estimarea Uniformității';
$ec_lang['ip_h_supply']='Presiune de alimentare';
$ec_lang['ip_elev_supply']='Cota de alimentare, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Debit de proiectare al emițătorului, q<sub>design</sub>';
$ec_lang['ip_h_design']='Presiune de proiectare a emițătorului';
$ec_lang['ip_x']='<span class="ec-help" title="0,5 pentru emițători standard necompensați; aproape de 0 pentru emițători cu compensare de presiune">Exponentul de debit al emițătorului, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Calea test';
$ec_lang['ip_group_reach']='Tronson';
$ec_lang['ip_group_upstream']='Amonte';
$ec_lang['ip_group_downstream']='Aval';
$ec_lang['ip_group_loss']='Pierdere';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Bifat: acest tronson este un segment al lateralului test, din care emițătorii individuali preiau apă. Nebifat: acest tronson este o conductă principală, transmițând doar debit către laterale care nu sunt pe calea test.">Lat. <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Rânduri laterale: emițători doar în acest tronson. Rânduri principale: total emițători pe laterale ALTELE decât acesta, care se ramifică din acest tronson. Pentru tronsonul liniei principale care se termină la linia lateralului test, aceasta include și orice laterale dincolo de acel punct de-a lungul principalului, sau care împart aceeași joncțiune (de ex. un lateral de partea opusă) — debitul lor se ramifică tot din acest tronson.">Emițători <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Cota capătului aval al acestui tronson. Opțional pe rândurile interioare (implicit plat / la fel ca nodul de deasupra dacă se lasă gol). Necesară pe rândul final: acea valoare este cota ultimului emițător, care stabilește direct presiunea de alimentare necesară.">Cota Aval <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='Cota ultimului emițător (rândul final) a fost lăsată goală și s-a setat implicit la plat — introduceți-o pentru un rezultat exact';
$ec_lang['ip_press']='Pres.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Pierderea totală a tronsonului, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Presiune scăzută/negativă — verificați condițiile subatmosferice';
$ec_lang['ip_pressure_warn_short']='Scăzută';
$ec_lang['ip_pressure_high']='Presiune ridicată — necesită reducerea presiunii';
$ec_lang['ip_pressure_high_short']='Ridicată';
$ec_lang['ip_max_head']='Presiune max. adm. conductă';
$ec_lang['ip_max_head_tip']='Tronsoanele a căror presiune depășește această valoare sunt semnalate. Lăsați necompletat pentru a omite verificarea presiunii ridicate.';
$ec_lang['ip_h_far']='Presiunea ultimului emițător';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Debitul care intră doar în calea test modelată — pentru întreaga zonă/sistem, vezi Q_zone în Proiectarea Aplicației de mai jos.">Debitul de alimentare al căii test, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Debitul ultimului emițător, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Debitul mediu al emițătorului (lateralul test), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Cât de mult mai mare (sau mai mic) estimați că funcționează un lateral tipic în comparație cu acest lateral test. Lateralul test este presupus în mod deliberat cazul cel mai defavorabil, deci media sa proprie subestimează media de teren — lăsat la 0, verificarea uniformității și cifrele de proiectare a aplicației de mai jos folosesc media proprie a lateralului test (probabil optimistă) ca atare.">Est. Δpresiune, medie vs. lateralul test <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral reevaluat la presiunea fiecărui rând lateral, plus diferența de presiune introdusă mai sus — o încercare de a corecta faptul că lateralul test este presupus a fi cazul cel mai defavorabil, nu unul reprezentativ. Alimentează atât verificarea uniformității, cât și secțiunea de proiectare a aplicației de mai jos.">Est. debitul mediu al emițătorului pe teren, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Debitul calculat al ultimului emițător împărțit la debitul mediu estimat al emițătorului pe teren — aceasta este o aproximare a Uniformității Distribuției de sfert inferior standard (media grupului inferior ÷ media populației); provine dintr-un eșantion modelat mic și o corecție estimată de utilizator, nu dintr-un eșantion statistic complet de teren. Valorile la sau peste 1 sunt posibile și valide: înseamnă doar că presiunea ultimului emițător este la sau peste media estimată de teren, deci un alt emițător este punctul de presiune minimă. Aceasta se poate datora faptului că ultimul emițător se află pe teren jos sau că estimarea Δpresiune este prea mică.">Verificarea uniformității, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='Presiunea la emițătorul test ≥ presiunea de alimentare. Acesta probabil nu este emițătorul de caz cel mai defavorabil, sau conductele ar putea fi micșorate.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Aceasta este diferită de aproximarea noastră a măsurii standard de uniformitate.">Debitul ultimului emițător ÷ debitul de proiectare, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Fără soluție: presiunea de alimentare necesară depășește presiunea de alimentare introdusă. Măriți presiunea de alimentare, reduceți cererea sau utilizați o conductă mai mare.';
$ec_lang['ip_notes_1_def']='Estimează presiunea la ultimul (cel mai îndepărtat) emițător, apoi retrasează Linia Energetică înapoi către alimentare, tronson cu tronson, adăugând pierderi prin frecare și pierderi locale pe parcurs. Elevația și sarcina de viteză sunt scăzute la fiecare nod pentru a raporta presiunea reală acolo. Presiunea estimată la capătul îndepărtat este ajustată (prin bisecție) până când presiunea de alimentare calculată necesară corespunde cu presiunea de alimentare introdusă — aceeași problemă cu buclă închisă abordată de rezolvatorul curgerii în conductă din calculatorul Manning Pipe Flow, extinsă la o rețea ramificată.';
$ec_lang['ip_notes_2_term']='Tronsoane Principale vs. Laterale';
$ec_lang['ip_notes_2_def']='Fiecare rând este un tronson de-a lungul singurei căi hidraulic celei mai defavorabile (calea test) de la alimentare până la ultimul emițător. Un tronson Principal transmite debit doar către laterale care nu sunt pe calea test, deci extragerea sa este o simplă multiplicare (debitul de proiectare × numărul total de emițători ai tronsonului) — fără sensibilitate la presiunea locală. Conducta principală este o conductă trunchi partajată, deci tronsonul liniei principale care se termină la linia lateralului test trebuie să includă nu doar laterale între propriile sale capete, ci și orice laterale aflate mai departe de-a lungul principalului dincolo de acel punct, sau care împart aceeași joncțiune (de ex. un lateral de partea opusă) — debitul lor trece prin acest tronson înainte de a se ramifica, indiferent dacă apar sau nu în altă parte a acestui tabel. Un tronson Lateral este un segment al lateralului test propriu-zis: debitul emițătorului se calculează din presiunea locală reală via q = k·H<sup>x</sup>, iar pierderea prin frecare este redusă cu factorul F(n) al lui Christiansen pentru a ține cont de scăderea debitului pe măsură ce fiecare emițător din tronson preia apă.';
$ec_lang['ip_notes_3_term']='Limitări';
$ec_lang['ip_notes_3_def']='Modelează o singură presiune de alimentare fixă (fără curbă de pompă), o singură cale test (nu întregul teren), și o curbă a emițătorului cu 2 parametri (setați exponentul aproape de 0 pentru a aproxima un emițător cu compensare de presiune). Sunt raportate două rapoarte de uniformitate diferite, păstrate deliberat separate: q<sub>last</sub>/q<sub>avg,field</sub> este o aproximare a Uniformității Distribuției de sfert inferior standard (media grupului inferior ÷ media populației); dar aceasta provine dintr-un eșantion modelat mic și o corecție estimată de utilizator, în loc de eșantionul statistic complet de teren standard. De asemenea, lateralul test este presupus în mod deliberat a fi cazul cel mai defavorabil, deci media sa brută, necorectată, ar subestima media reală de teren și ar face uniformitatea să pară mai bună decât este; intrarea Δpresiune există special pentru a contracara această denaturare. Valorile de uniformitate la sau peste 1 sunt totuși posibile: ele înseamnă doar că presiunea ultimului emițător este la sau peste media estimată de teren, deci un alt emițător este punctul de presiune minimă. Aceasta se poate datora faptului că ultimul emițător se află pe teren jos sau că estimarea Δpresiune este prea mică. q<sub>last</sub>/q<sub>design</sub> este o verificare diferită, non-uniformitate, față de debitul nominal al fabricantului — utilă pentru detectarea unui sistem supra- sau subpresurizat în ansamblu, dar este o verificare separată, de citit alături de cifra de uniformitate, deoarece debitul de proiectare/nominal este independent de presiunea medie reală de funcționare a sistemului.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” Buletin 670 al Stației de Experiment Agricol California. Standardele ASAE/ASABE pentru proiectarea microirigației folosesc aceeași abordare a pierderii prin frecare cu ieșiri multiple.';
$ec_lang['ip_notes_5_term']='Proiectarea Aplicației';
$ec_lang['ip_notes_5_def']='Rata de aplicare și debitul sistemului/zonei folosesc debitul mediu estimat al emițătorului pe teren (q<sub>avg,field</sub> — media proprie a lateralului test, corectată prin estimarea Δpresiune introdusă), nu o rată ghicită: PR = q<sub>avg,field</sub> / A<sub>e</sub>, alimentată de valoarea modelată corectată. Distanța și numărul de laterale/emițători la nivelul întregului sistem sunt intrări separate aici, deoarece calea test modelează doar o singură ramură de caz cel mai defavorabil, nu fiecare lateral din teren.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Rețea de conducte ramificată';
$ec_lang['bpn_main_title']='Calculator online gratuit de presiune pentru rețele de conducte ramificate (fără bucle)';
$ec_lang['bpn_main_desc']='Debit și presiune în rețea de conducte ramificată (arborescentă)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Sarcina statică de alimentare: sarcina sursei la debit zero. Nivelul apei într-un rezervor sau bazin deasupra cotei de alimentare, sau sarcina la vană închisă a unei pompe. Adăugați punctele de alimentare 2 și 3 pentru a defini o pompă sau o curbă de alimentare variabilă; instrumentul citește sarcina la debitul de proiectare.';
$ec_lang['bpn_elev_source']='Cota de alimentare';
$ec_lang['bpn_q_total']='Debit total';
$ec_lang['bpn_q_total_tip']='Debitul total care iese din sursă (suma tuturor cerințelor din rețea).';
$ec_lang['bpn_p_min']='Presiunea minimă';
$ec_lang['bpn_p_min_tip']='Cea mai mică presiune aval din întreaga rețea; punctul critic de livrare.';
$ec_lang['bpn_method']='Metoda de frecare';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Tronsoane de conductă';
$ec_lang['bpn_id_tip']='Numele acestui tronson de conductă. Alte tronsoane îl referențiază în coloana ID amonte.';
$ec_lang['bpn_upstream']='ID amonte';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='ID-ul tronsonului care alimentează acest tronson. Lăsați necompletat pentru a urma tronsonul direct de deasupra (o conductă simplă în serie). Introduceți un ID aici pentru a ramifica dintr-un alt tronson.';
$ec_lang['bpn_roughness_tip']='Rugozitatea conductei pentru metoda de frecare aleasă: n Manning, C Hazen-Williams sau înălțimea de rugozitate e Darcy-Weisbach (o lungime). Conductă din plastic neted, valori tipice: n circa 0,009, C circa 150, e circa 0,0015 mm.';
$ec_lang['bpn_demand']='Cerință';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Debit fix livrat la capătul aval al acestui tronson.';
$ec_lang['bpn_demand_mult']='Multiplicator de debit';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Scalează simultan debitul tuturor tronsoanelor, pentru un calcul de oră de vârf sau de creștere viitoare. Utilizați 1 pentru debitele introduse ca atare.';
$ec_lang['bpn_elev_down']='Cotă av.';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Debit tronson';
$ec_lang['bpn_q_line_tip']='Debitul total transportat de acest tronson: cerința sa proprie plus fiecare cerință aval pe care o alimentează.';
$ec_lang['bpn_p_down']='Pres. av.';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Sarcina de presiune manometrică la nodul aval al acestui tronson. O valoare negativă (semnalată) înseamnă presiune subatmosferică; verificați proiectul.';
$ec_lang['bpn_sketch_heading']='Schema rețelei';
$ec_lang['bpn_source_label']='Sursă';
$ec_lang['bpn_line_problem']='Acest tronson nu este conectat la sursă: indică un ID amonte necunoscut, se referă la sine, repetă un ID deja folosit de alt tronson sau formează o buclă. Tronsoanele neconectate rămân nerezolvate.';
$ec_lang['bpn_bad_id_short']='ID incorect';


$ec_lang['bpn_pressure_warn']='Presiune scăzută/negativă; verificați condițiile subatmosferice';
$ec_lang['bpn_pressure_warn_short']='Scăzută';
$ec_lang['bpn_notes_1_term']='În serie implicit, ramificare prin excepție';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Dacă ID amonte este lăsat necompletat, tronsonul îl urmează pe cel de deasupra, ca o conductă în serie. Introduceți ID-ul unui tronson amonte pentru a ramifica din el. Implicit este o conductă în serie; un arbore se formează doar acolo unde este introdusă o ramificație.';
$ec_lang['bpn_notes_2_term']='Doar rețele ramificate, fără bucle';
$ec_lang['bpn_notes_2_def']='Fiecare tronson are exact un tronson amonte (un arbore). Acest instrument nu rezolvă rețele cu bucle, care necesită metode iterative (EPANET sau similar). Deoarece rețeaua nu are bucle, soluția este directă și exactă.';
$ec_lang['bpn_notes_3_term']='Fără controale active de presiune';
$ec_lang['bpn_notes_3_def']='Puteți adăuga o vană cu pierdere locală fixă (o valoare k), dar nu vane reductoare sau susținătoare de presiune (PRV/PSV). Starea lor deschis/închis depinde de debit și presiune, ceea ce ar forța iterația.';
$ec_lang['bpn_supply2_q']='Debit de alimentare 2';
$ec_lang['bpn_supply2_h']='Sarcină de alimentare 2';
$ec_lang['bpn_supply3_q']='Debit de alimentare 3';
$ec_lang['bpn_supply3_h']='Sarcină de alimentare 3';
$ec_lang['bpn_supply_pt_tip']='Puncte opționale 2 și 3 ale curbei de alimentare. Introduceți un debit și o sarcină pentru fiecare pentru a modela o pompă, sau orice sursă a cărei sarcină scade pe măsură ce livrează mai mult debit; instrumentul citește sarcina la debitul de proiectare. Punctul 1 de mai sus este sarcina statică la debit zero. Lăsați 2 și 3 necompletate pentru o sarcină de rezervor constantă.';
$ec_lang['bpn_h_supply']='Sarcină de alimentare';
$ec_lang['bpn_h_supply_tip']='Sarcina sursei la debitul de proiectare, citită din curba de alimentare. Este egală cu sarcina sursei introdusă atunci când curba este plată (un rezervor).';
$ec_lang['bpn_supply1_h']='Sarcină statică de alimentare';
$ec_lang['lpn_main_menu']='Rețea de apă';
$ec_lang['lpn_main_title']='Modelare online gratuită a rețelelor de distribuție a apei, cu rezolvitorul EPANET';
$ec_lang['lpn_main_desc']='Analiza rețelei de alimentare cu apă: desenați o rețea de conducte inelară sau importați fișiere EPANET';
$ec_lang['lpn_title_units']='Unități {units}';
$ec_lang['lpn_tool_select']='Selectare';
$ec_lang['lpn_tool_add_junction']='Joncțiune';
$ec_lang['lpn_tool_add_reservoir']='Rezervor';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Bazin';
$ec_lang['lpn_tool_add_pipe']='Conductă';
$ec_lang['lpn_tool_add_pump']='Pompă';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Vană';
$ec_lang['lpn_tool_add_text']='Text';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Lanț joncțiune-conductă';
$ec_lang['lpn_tool_vertices']='Vârfuri';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Abonat';
$ec_lang['lpn_tool_add_meter_tip']='Specificați punctul abonatului, apoi conexiunea lui: o legătură sau un nod. Cerința pe care o atribuiți abonatului este adăugată nodului de la capătul cel mai apropiat al acelei legături.';
$ec_lang['lpn_mode_add_meter']='Abonat: specificați unde se află abonatul, apoi selectați conducta sau nodul care îl deservește. Sau folosiți Esc pentru a anula.';
$ec_lang['lpn_pane_tab_customers']='Abonați';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Figuri';
$ec_lang['lpn_pane_shape_closed']='Închisă';
$ec_lang['lpn_pane_shape_points']='Puncte';
$ec_lang['lpn_customer_heading']='Abonat {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Cerință per branșament';
$ec_lang['lpn_field_meter_count']='Numărul de branșamente';
$ec_lang['lpn_field_meter_total']='Cerință totală';
$ec_lang['lpn_field_meter_total_tip']='Total adăugat joncțiunii numite mai jos.';
$ec_lang['lpn_field_meter_pipe']='Element conectat';
$ec_lang['lpn_field_meter_pipe_suggest']='Cel mai apropiat element este {id}. Introduceți aici ID-ul lui pentru a conecta acest abonat la el.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Conectat la';
$ec_lang['lpn_field_meter_node_tip']='Joncțiunea la care este conectat acest abonat. Trageți punctul de conectare pe o conductă pentru a-l deservi în schimb dintr-un punct de-a lungul acelei conducte.';
$ec_lang['lpn_meter_pipe_unknown']='Nimic din acest proiect nu se numește {id}, deci abonatul a fost lăsat unde era.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Niciun model din acest proiect nu se numește {id}, deci abonatul a fost lăsat cum era.';
$ec_lang['lpn_meter_placed']='Abonatul {id} a fost adăugat. Introduceți descrierea și cerința lui în tabelul Abonați sau selectați-l în modul Selectare pentru a deschide caseta lui de proprietăți.';
$ec_lang['lpn_field_meter_pipe_tip']='Elementul la care se conectează branșamentul acestui abonat. Introduceți aici sau în tabelul Abonați ID-ul unui alt element pentru a-l schimba, sau trageți punctul de conectare la un alt element.';
$ec_lang['lpn_field_meter_station']='Poziție de-a lungul conductei (%)';
$ec_lang['lpn_field_meter_station_tip']='Distanța de-a lungul conductei până la branșament, ca procent al conductei de la primul ei nod la al doilea. 0 este la un capăt, iar 100 la celălalt. Cercul de pe conductă face același lucru cu indicatorul.';
$ec_lang['lpn_field_meter_offset']='Decalaj față de conductă';
$ec_lang['lpn_field_meter_offset_tip']='Pozitiv înseamnă la dreapta conductei, privind de la primul ei nod spre al doilea. Introducerea unei valori aici poate muta abonatul de cealaltă parte a magistralei și aduce întotdeauna branșamentul perpendicular pe magistrală.';
$ec_lang['lpn_field_meter_lumped']='Adăugat la nod';
$ec_lang['lpn_field_meter_lumped_tip']='Cel mai apropiat nod; cerințele acestui abonat sunt adăugate acolo.';
$ec_lang['lpn_node_customers']='Cerințe ale abonaților';
$ec_lang['lpn_node_customers_tip']='Lista abonaților adăugați aici pentru că acesta a fost cel mai apropiat nod al lor. Cerințele abonaților se adaugă la celelalte cerințe listate aici. Un abonat se editează acolo unde se află pe hartă sau în tabelul Abonați.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} de la abonați ({n})';
$ec_lang['lpn_customer_detached']='⚠ Acest abonat nu este conectat la nicio conductă, deci cerința sa nu este inclusă în rezultate. Ștergeți-l, sau desenați o conductă și mutați abonatul pe ea.';
$ec_lang['lpn_customer_fixed_head']='⚠ Capătul apropiat al acelei conducte are o suprafață de apă fixă, deci această cerință nu afectează simularea.';
$ec_lang['lpn_customer_node_inactive']='Acest abonat este atribuit unei joncțiuni inactive în acest scenariu, deci cerința lui nu face parte din rezolvare.';
$ec_lang['lpn_customer_detached_count']='Abonați neconectați la o conductă ({n}). Cerința lor nu este luată în calcul.';
$ec_lang['lpn_meter_pick_pipe']='Acum selectați conducta sau nodul care deservește acest abonat. Abonatul rămâne unde l-ați pus. Apăsați Escape pentru a anula.';
$ec_lang['lpn_inp_export_flat_customers']='Un fișier EPANET nu are abonați. Cerința abonaților din acest proiect ({n}) este scrisă ca un rând de cerință pe joncțiunea la care este atribuit fiecare abonat, denumit cu marcajul abonatului. Fișierul nu înregistrează abonatul însuși: locația lui, conducta care îl deservește, locul de-a lungul acelei conducte unde se conectează branșamentul sau câte branșamente reprezintă. Aceste informații rămân în proiect; salvați fișierul de proiect pentru a le păstra.';

$ec_lang['lpn_area_hint_window_start']='Specificați un colț al ferestrei.';
$ec_lang['lpn_area_hint_window_go']='Specificați colțul opus pentru a termina.';
$ec_lang['lpn_area_hint_lasso_start']='Specificați un punct pentru a începe conturul.';
$ec_lang['lpn_area_hint_lasso_go']='Deplasați cursorul pentru a desena conturul. Specificați ultimul punct pentru a termina.';
$ec_lang['lpn_area_hint_polygon_start']='Specificați primul colț al zonei poligonale. Faceți dublu clic pentru a termina.';
$ec_lang['lpn_area_hint_polygon_go']='Specificați fiecare colț. Faceți dublu clic pe ultimul pentru a termina.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Țineți apăsat Shift în timp ce selectați pentru a continua cu selecția existentă, adăugând sau eliminând (comutare) ceea ce selectați.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Apăsați pe hartă și trageți în jurul a ceea ce doriți, apoi ridicați degetul.';
$ec_lang['lpn_area_hint_touch_go']='Trageți în jurul a ceea ce doriți, apoi ridicați degetul pentru a termina.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Afișează aceasta';
$ec_lang['lpn_multi_title']='{n} selectate';
$ec_lang['lpn_multi_varies']='Diverse';
$ec_lang['lpn_multi_applied']='S-a setat {prop} pe {n}.';
$ec_lang['lpn_multi_no_fields']='Acestea nu au nimic ce poate fi setat împreună aici.';
$ec_lang['lpn_pane_pasted']='Celule lipite ({n}). Celule nemodificate ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Selectați această zonă și lipiți rânduri dintr-un tabel de calcul pentru a le adăuga.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='ID-uri pe care această lipire le modifică ({n}). Faceți clic pe Lipire pentru a redenumi acele rânduri. Faceți clic pe Anulare pentru a nu modifica nimic.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Nimic nu a fost lipit. {reasons}';
$ec_lang['lpn_pane_paste_more']='Rânduri cu probleme neafișate aici: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Rândul {row}: un rând nou are nevoie de un ID.';
$ec_lang['lpn_pane_paste_bad_id']='Rândul {row}: ID-ul {id} conține un spațiu sau un ghilimele.';
$ec_lang['lpn_pane_paste_id_taken']='Rândul {row}: ID-ul {id} este deja folosit.';
$ec_lang['lpn_pane_paste_id_twice']='Rândul {row}: ID-ul {id} este folosit de două ori în această lipire.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Rândul {row}: un nod nou are nevoie atât de {first} cât și de {second}.';
$ec_lang['lpn_pane_paste_no_ends']='Rândul {row}: o legătură nouă are nevoie de un nod De la și un nod Către.';
$ec_lang['lpn_pane_paste_no_node']='Rândul {row}: nodul {id} nu există încă. Lipiți mai întâi nodurile, apoi legăturile.';
$ec_lang['lpn_pane_paste_same_ends']='Rândul {row}: De la și Către sunt același nod.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Rândul {row}: {text} nu este un {col} valid.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Rândul {row}: un Text nou are nevoie atât de {first} cât și de {second}.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Rândul {row}: {id} nu este încă un nod sau o conductă în această rețea. Lipiți-l mai întâi, apoi acest Text.';
$ec_lang['lpn_pane_paste_customer_no_position']='Rândul {row}: un Abonat nou are nevoie atât de {first} cât și de {second}.';
$ec_lang['lpn_pane_paste_shape_no_points']='Rândul {row}: o Figură nouă are nevoie de Puncte.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Rândul {row}: {text} nu este o listă de puncte. Scrieți fiecare punct ca {pair}, cu punct (.) ca separator zecimal, și separați punctele prin |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Rândul {row}: o Figură închisă are nevoie de cel puțin trei puncte.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Rândul {row}: un Abonat nou are nevoie de o conductă sau un nod conectat.';
$ec_lang['lpn_pane_paste_no_pipe']='Rândul {row}: conducta {id} nu există încă. Lipiți mai întâi conductele, apoi abonații.';
$ec_lang['lpn_pane_paste_no_customer_node']='Rândul {row}: nodul {id} nu există încă. Lipiți mai întâi joncțiunile, apoi abonații.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Rândul {row}: nodul {id} nu are nicio conductă de care să se atașeze un Abonat.';
$ec_lang['lpn_pane_filled']='Celule completate în jos ({n}). Celule nemodificate ({skipped}).';
$ec_lang['lpn_pane_filldown']='Completează în jos';
$ec_lang['lpn_pane_delete_element']='Ștergere element';
$ec_lang['lpn_pane_delete_elements']='Ștergere elemente';
$ec_lang['lpn_pane_fill_none']='Nimic din această selecție nu poate fi completat în jos.';
$ec_lang['lpn_pane_ctrlenter_filled']='Celule completate ({n}). Celule nemodificate ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Ascunde această coloană';
$ec_lang['lpn_pane_hide_cols']='Ascunde aceste coloane';
$ec_lang['lpn_pane_show_all_cols']='Arată toate coloanele';
$ec_lang['lpn_pane_sort_asc']='Sortare crescătoare';
$ec_lang['lpn_pane_sort_desc']='Sortare descrescătoare';
$ec_lang['lpn_pane_manage_cols']='Gestionare coloane…';
$ec_lang['lpn_pane_manage_cols_title']='Gestionare coloane';
$ec_lang['lpn_pane_manage_cols_show']='Arată';
$ec_lang['lpn_pane_manage_cols_up']='Mută în sus';
$ec_lang['lpn_pane_manage_cols_down']='Mută în jos';
$ec_lang['lpn_pane_manage_cols_top']='Mută la început';
$ec_lang['lpn_pane_manage_cols_bottom']='Mută la sfârșit';
$ec_lang['lpn_pane_manage_cols_width']='Lățime (em)';
$ec_lang['lpn_pane_width_tip']='Lățimile coloanelor sunt salvate în acest browser, nu în proiect. Faceți dublu clic pe separatorul unei coloane pentru a restabili lățimea implicită.';
$ec_lang['lpn_pane_colmenu_tip']='Ascunde sau gestionează coloane';
$ec_lang['lpn_tool_area_window']='Selectați o fereastră';
$ec_lang['lpn_tool_area_lasso']='Selectați un lasou';
$ec_lang['lpn_tool_area_polygon']='Selectați un poligon';
$ec_lang['lpn_tool_delete']='Ștergere';
$ec_lang['lpn_tool_zoom_extent']='Încadrează tot';
$ec_lang['lpn_tool_zoom_selection']='Încadrează selecția';
$ec_lang['lpn_tool_zoom_window']='Zoom fereastră';
$ec_lang['lpn_zoom_in']='Mărire';
$ec_lang['lpn_zoom_out']='Micșorare';
$ec_lang['lpn_field_text_bold']='Text îngroșat';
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
$ec_lang['lpn_field_text_anchor']='Atașat la';
$ec_lang['lpn_field_text_align']='Aliniere orizontală';
$ec_lang['lpn_field_text_align_left']='Stânga';
$ec_lang['lpn_field_text_align_center']='Centru';
$ec_lang['lpn_field_text_align_right']='Dreapta';
$ec_lang['lpn_field_text_valign']='Aliniere verticală';
$ec_lang['lpn_field_text_valign_top']='Sus';
$ec_lang['lpn_field_text_valign_middle']='Mijloc';
$ec_lang['lpn_field_text_valign_bottom']='Jos';
$ec_lang['lpn_field_text_rotation']='Unghi (grade)';
$ec_lang['lpn_field_text_match_pipe']='Rotiți la unghiul legăturii celei mai apropiate';
$ec_lang['lpn_field_text_flip']='Rotește 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Atașat la';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Acest text a fost plasat suficient de aproape de un element pentru a-l urma, deci se mișcă odată cu acel element și are o linie de indicație. Un text pe o linie de indicație își preia alinierea orizontală și verticală din partea pe care se află, motiv pentru care aceste două rânduri nu sunt oferite cât timp este atașat.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Coeficient emițător';
$ec_lang['lpn_field_emitter_tip']='Un debit suplimentar evacuat, care depinde de presiune, pentru un stropitor, o ieșire deschisă sau o pierdere modelată. Debitul eliberat este acest coeficient înmulțit cu presiunea ridicată la exponentul emițătorului, care se stabilește o singură dată pentru întreaga rețea la Setări, Calcul, Hidraulică. Lăsați necompletat la o joncțiune obișnuită.';
$ec_lang['lpn_field_elev']='Cotă';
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
$ec_lang['lpn_field_head']='Sarcină';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Nivelul suprafeței apei în rezervor, măsurat ca înălțime, nu ca presiune. Lăsați necompletat pentru a plasa suprafața apei la cota rezervorului.';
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
$ec_lang['lpn_field_tank_base_elev']='Cota fundului';
$ec_lang['lpn_field_tank_base_elev_tip']='Cota fundului bazinului, de la care se măsoară adâncimea și volumul apei. Dacă rămâne necompletată, fundul se află la cota terenului.';
$ec_lang['lpn_tank_ground_elev_tip']='Cota terenului la bazin. Presiunea la bazin se măsoară de aici, ca la o joncțiune.';
$ec_lang['lpn_field_tank_level']='Adâncime inițială';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Adâncimea apei din bazin, măsurată în sus de la fundul bazinului.';
$ec_lang['lpn_field_tank_minlevel']='Adâncimea minimă a apei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Adâncimea minimă admisă, măsurată în sus de la fundul bazinului.';
$ec_lang['lpn_field_tank_maxlevel']='Adâncimea maximă a apei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Adâncimea maximă admisă, măsurată în sus de la fundul bazinului.';
$ec_lang['lpn_field_tank_diameter']='Diametrul bazinului';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Pentru un cilindru vertical. Aceleași unități ca la cotă, nu ca la diametrul conductei. Stabilește câtă apă reține o anumită adâncime.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Cota suprafeței apei din bazin: cota fundului plus adâncimea apei.';
$ec_lang['lpn_close']='Închidere';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Ancorare în stânga hărții';
$ec_lang['lpn_dock_right']='Ancorare în dreapta hărții';
$ec_lang['lpn_dock_float']='Flotant';
$ec_lang['lpn_dock_autohide']='Ascundere automată';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Proprietăți';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Nu este selectat nimic. Selectați un element pe hartă pentru a vedea proprietățile lui.';
$ec_lang['lpn_empty_hint']='Utilizați Fișier, Proiect nou pentru a deschide un exemplu. Sau începeți prin a adăuga un rezervor, o joncțiune și o conductă din bara de instrumente.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Rețeaua dvs. este intactă.';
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
$ec_lang['lpn_examples_welcome']='Bun venit la modelarea rețelelor de alimentare cu apă, cu rezolvitorul EPANET';
$ec_lang['lpn_examples_heading']='Deschideți o copie a unui exemplu';
$ec_lang['lpn_examples_sub']='Fiecare exemplu se deschide ca o copie. Modificați-o și salvați-o sau deschideți o copie nouă pentru a o lua de la capăt.';
$ec_lang['lpn_examples_open']='Deschide';
$ec_lang['lpn_examples_menu']='Deschide exemplu…';
$ec_lang['lpn_examples_blank']='Sau începeți aici';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Noduri: {nodes}, legături: {links}';
$ec_lang['lpn_examples_failed']='Exemplele nu au putut fi încărcate. Utilizați Fișier, Proiect nou pentru a începe un desen.';
$ec_lang['lpn_examples_loading']='Se încarcă exemplele…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Reparați ceva';
$ec_lang['lpn_help_notes']='Note despre această pagină';
$ec_lang['lpn_guide_about_heading']='Despre acest calculator';
$ec_lang['lpn_guide_group_from']='Din {menu}';
$ec_lang['lpn_guide_menu_named']='Meniul {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Tabele și taste rapide';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Manual de utilizare';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Cuprins';
$ec_lang['lpn_guide_rail_hide']='Ascunde cuprinsul';
$ec_lang['lpn_guide_rail_show']='Arată cuprinsul';
$ec_lang['lpn_guide_search']='Căutare în manualul de utilizare';
$ec_lang['lpn_guide_boxes_heading']='Casete';
$ec_lang['lpn_guide_boxes_intro']='Fiecare casetă poate fi mutată, redimensionată, ancorată în stânga sau în dreapta hărții ori închisă. Semnul ? din bara de titlu a casetei deschide ajutorul ei.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Când cursorul părăsește caseta, o casetă fără focalizare se ascunde după o scurtă întârziere. O casetă cu focalizare se ascunde când faceți clic în afara ei, apăsați Esc sau părăsiți-o cu Tab, cu cursorul în altă parte.';
$ec_lang['lpn_guide_box_help']='Ajutor pentru această casetă';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Caseta {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Un nume atenuat este un buton ascuns în prezent pe bara de instrumente.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Arată proprietățile elementului selectat sau ale mai multor elemente selectate. Caseta se deschide lângă selecție sau acolo unde a fost mutată ultima dată. O valoare modificată schimbă imediat rețeaua, iar eticheta elementului de pe hartă și panoul Tabele se actualizează odată cu ea. Rezultatele calculate sunt afișate ca rânduri numai pentru citire și nu pot fi modificate.';
$ec_lang['lpn_guide_text_find_popup']='Găsește elementele care îndeplinesc o condiție, de exemplu toate conductele mai mici de 8 in. sau toate joncțiunile sub 40 psi, și poate modifica o proprietate la toate într-o singură operație. Folosiți-o pentru a verifica un model înainte de rezolvare (o cotă lipsă, un diametru introdus în unitatea greșită), pentru a lista locurile cu probleme după rezolvare (presiune scăzută, viteză mare) și pentru a face o corecție la mai multe elemente.\n\nListele Ce se caută, Proprietate, Condiție și Valoare construiesc o condiție și o scriu ca linie de text în caseta Interogare. Linia poate fi editată și direct, iar listele o urmează. O interogare pe care listele nu o pot exprima, de exemplu două condiții unite prin SAU, ascunde listele până când se face clic pe butonul Folosește comenzile în schimb. Pentru a căuta, apăsați Enter în caseta Interogare sau faceți clic pe butonul Găsire.';
$ec_lang['lpn_guide_text_settings_box']='Conține setările proiectului deschis și ale acestui browser, aranjate pe secțiuni. Alegeți Apă, Setări pentru a o deschide. Două butoane, Restabilește valorile implicite și Începeți din nou, le resetează. Caseta poate fi căutată: tastați unul sau mai multe cuvinte în Căutare în setări pentru a lista doar setările care le menționează pe toate. Poziția și dimensiunea acestei casete sunt păstrate numai în acest browser.';
$ec_lang['lpn_guide_text_library_box']='Conține modelele, curbele, tipurile de conductă, listele de fitinguri, comenzile și regulile proiectului, câte o secțiune pentru fiecare. Alegeți Apă, Biblioteci pentru a o deschide. Un element face trimitere la un model, o curbă, un tip de conductă sau o listă de fitinguri prin ID-ul acelui articol, iar articolul se creează, se editează și se șterge aici. Toate sunt salvate cu proiectul, iar Anulare inversează o modificare făcută aici. Poziția și dimensiunea casetei sunt păstrate numai în acest browser.';
$ec_lang['lpn_guide_text_energy_box']='Raportează consumul de energie, puterea de vârf și costul fiecărei pompe pe parcursul ultimei simulări pe perioadă extinsă, folosind eficiența fiecărei pompe și prețul energiei stabilit la Setări, Energie. Are nevoie de o Durată totală a rulării în Setări și de o rețea rezolvată. Nu modifică rețeaua.';
$ec_lang['lpn_guide_text_contour_box']='Controlează graficul de contur desenat pe hartă pornind de la proprietatea nodurilor aleasă în Colorează nodurile după, în schema de culori aleasă în Setări, Vizualizare, Culori noduri: umplerea și opacitatea ei, cât de departe de fiecare conductă ajunge culoarea, precum și intervalul și etichetele curbelor de nivel. Cu Fără culoare ales nu există nicio proprietate de trasat și nu se desenează nimic. Afișează graficul desenează sau ascunde graficul și nu schimbă nicio altă setare; culorile nodurilor rămân cum sunt. Schimbă doar afișarea, nu rețeaua.';
$ec_lang['lpn_guide_text_scncmp_box']='Rezolvă fiecare scenariu bifat în Managerul de scenarii, pe toate dacă nu au fost debifate, dintr-o copie a desenului, și tabelează pentru fiecare numărul de valori specifice, multiplicatorul cerinței, durata totală de rulare, pasul de timp hidraulic, cea mai mică presiune și cea mai mare viteză. Alegeți Apă, Rapoarte, Comparație scenarii pentru a o deschide. Comparația pornește la deschidere și pornește din nou după fiecare modificare cât timp rămâne deschisă.\n\nNu modifică proiectul, iar scenariul deschis rămâne așa cum era.';
$ec_lang['lpn_guide_text_rptbox']='Arată raportul text scris de motorul EPANET pentru ultima simulare pe perioadă extinsă, inclusiv avertismentele și sumarul rețelei. Fiecare simulare pe perioadă extinsă îl înlocuiește; o rezolvare la un singur moment nu îl înlocuiește, iar o editare lasă raportul anterior pe loc.';
$ec_lang['lpn_guide_text_status_box']='Listează, în ordine cronologică, fiecare schimbare din timpul ultimei simulări pe perioadă extinsă: deschiderea sau închiderea unei pompe, vane sau conducte, un bazin care începe să se umple sau să se golească ori care devine plin sau gol și orice pas de timp care nu a convergut complet. Sunt listate numai schimbările, nu fiecare pas de timp.';
$ec_lang['lpn_guide_text_full_box']='Listează fiecare nod și fiecare legătură la fiecare pas de timp de raportare, în unitățile arătate în panoul Tabele. Fără simulare pe perioadă extinsă, arată soluția curentă la un singur moment. Descărcarea, copierea sau tipărirea cuprinde fiecare pas de timp, iar tabelul arată câte unul pe rând.';
$ec_lang['lpn_guide_text_calib_box']='Compară un fișier de măsurători din teren cu rezultatele calculate în aceleași locuri și momente, câte un fișier pentru fiecare parametru. Fișierul este păstrat numai pe durata sesiunii curente și nu este salvat cu proiectul.';
$ec_lang['lpn_guide_text_hotkeys_popup']='Manualul de utilizare. Secțiunile sale sunt Folosirea manualului de utilizare, Bara de instrumente, Meniuri, Hartă, Captură de ecran, Tabele, Casete, Despre acest calculator și Note despre această pagină. Bara de instrumente și Meniuri listează fiecare buton al barei de instrumente și fiecare rând de meniu cu comanda lui rapidă de la tastatură, Casete are câte o intrare pentru fiecare casetă, iar celelalte secțiuni descriu ce face pagina. Alegerea unui rând arată unde se află acel control; nu îl execută. Apăsați Ctrl+K pentru a căuta, sau apăsați / cât timp manualul de utilizare are focalizarea. Ctrl+K nu caută cât timp o întrebare este deschisă.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Limbajul interogărilor';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Domeniu.Proprietate condiție valoare</code></td><td>O condiție. Domeniul, ales în lista Ce se caută, este Toate, Joncțiune, Rezervor, Bazin, Conductă, Pompă, Vană, Text, Abonat sau Sursă. Proprietatea este orice intrare din lista <strong>Proprietate</strong> pentru acel domeniu.</td></tr><tr><td>Condiții</td><td>egal cu, mai mare decât, mai mic decât, conține, cele mai mari n, cele mai mici n și gol. Conține se aplică numai textului. La cele mai mari n și cele mai mici n, n este un număr, ca în cele mai mari 5. Cu litera n însăși, ca în <code>Pipe.Velocity n highest</code>, sau cu caseta <strong>Valoare</strong> goală, sunt listate 10 elemente. Condiția gol găsește elementele care nu au nicio valoare pentru proprietate. Conectivitatea are patru condiții și nu primește valoare.</td></tr><tr><td>Valori</td><td>Un număr se introduce fără unitate, în unitatea arătată în <strong>Proprietăți</strong> și în panoul <strong>Tabele</strong>: 40, nu 40 psi. Textul, inclusiv un ID, se încadrează între ghilimele simple sau duble: <code>\'60\'</code>.</td></tr><tr><td>ȘI, SAU și parantezele</td><td>ȘI se evaluează înaintea lui SAU, iar parantezele grupează condițiile. Negarea (NOT) nu este disponibilă.</td></tr><tr><td>Ortografie</td><td>Cuvintele nu țin cont de majuscule. Cuvintele englezești sunt acceptate în orice limbă, deci o interogare copiată din acest manual de utilizare rulează pe o pagină în orice limbă.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Exemple pe Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Deschideți exemplul Net3 pentru a le urmări. Presiunea este în psi, iar viteza în ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>Joncțiunea 60 și conducta 60. O joncțiune și o conductă pot avea același ID, deci o căutare după ID la Toate poate returna mai multe elemente.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Joncțiunile 10, 40, 50, 20 și 153, începând cu cea mai mică presiune. Joncțiunea 10 are -0,6 psi, o presiune negativă care necesită verificare.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Conductele 60, 125, 329, 123 și 149, începând cu cea mai mare viteză. Conducta 60 transportă 9,3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Joncțiunile 10, 20, 40 și 50 și conductele 60, 125 și 329: presiuni scăzute și viteze mari într-o singură listă.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Joncțiunile 10, 20, 40 și 50, presiunile scăzute de pe terenul înalt. Ambele condiții trebuie să se aplice aceluiași tip de element: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> nu găsește nimic, deoarece niciun element nu este și joncțiune, și conductă.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>Conducta 330, singura conductă închisă în fișierul Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Nimic, așa cum este distribuit fișierul. Cu conducta 247 închisă (vezi Înlocuire și Anulare), joncțiunile 215, 217, 219 și 225: joncțiunile pe care o avarie a conductei 247 le-ar lăsa fără alimentare. Repetarea pentru fiecare conductă este o analiză de criticitate.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Rezultate, selecția și Tabele';
$ec_lang['lpn_guide_find_results_def']='<p>Elementele care corespund sunt listate sub butonul <strong>Găsire</strong>. Mai mare decât și cele mai mari n listează întâi valoarea cea mai mare, mai mic decât și cele mai mici n întâi valoarea cea mai mică, iar celelalte condiții listează după valoarea găsită, apoi după ID. O interogare cu AND sau OR listează nodurile, apoi legăturile, fiecare după ID. O singură potrivire este afișată imediat pe hartă. Selectați un rând pentru a centra harta pe acel element. Dacă nu este selectat nimic, elementul este și selectat; dacă ceva este selectat, elementul este evidențiat, iar selecția nu se schimbă. Shift+clic sau Ctrl+clic pe un rând îl adaugă la selecție sau îl elimină. Butonul <strong>Găsire</strong> nu selectează singur toate potrivirile.</p><p>Butonul <strong>Filtrează în tabelul curent</strong> aplică aceeași interogare panoului <strong>Tabele</strong>. Fiecare tabel la care se aplică interogarea arată numai rândurile care corespund, cu interogarea și numărul de rânduri deasupra. Pentru a selecta pe hartă toate potrivirile, selectați acele rânduri și alegeți <strong>Selectează pe hartă</strong> din meniul clic dreapta. Un filtru de tabel nu este salvat cu proiectul și se încheie când pagina este reîncărcată. Un rând editat astfel încât să nu mai corespundă rămâne în tabel, atenuat și marcat cu un semn de avertizare, până când butonul <strong>Filtrează în tabelul curent</strong> este apăsat din nou.</p>';
$ec_lang['lpn_guide_find_replace_term']='Înlocuire și Anulare';
$ec_lang['lpn_guide_find_replace_def']='<p>Partea <strong>Modifică ce a fost găsit</strong> din casetă scrie o proprietate la fiecare element găsit de interogare. Alegeți proprietatea în lista <strong>Proprietatea de modificat</strong>, introduceți noua valoare în caseta <strong>Valoare nouă</strong> în unitatea afișată și faceți clic pe butonul <strong>Înlocuiește</strong>. Caseta indică apoi câte elemente s-ar modifica, fără a le număra pe cele care au deja noua valoare. Faceți clic pe butonul <strong>Modifică-le</strong> pentru a aplica schimbarea sau pe <strong>Anulare</strong>. O singură <strong>Anulare</strong> inversează întreaga înlocuire.</p><p>Exemplu pe Net1: <code>Pipe.Diameter below 10</code> găsește conductele 31, 122, 113 și 121. Alegeți <strong>Diametru</strong>, introduceți 10 și faceți clic pe <strong>Înlocuiește</strong>; caseta arată „Modificați 4 elemente?”. Faceți clic pe <strong>Modifică-le</strong> pentru a seta toate cele patru conducte la 10 in. O singură <strong>Anulare</strong> le readuce la 6 și 8 in.</p><p>Exemplu pe Net3: <code>Pipe.ID equal to \'247\'</code> găsește conducta 247. Alegeți <strong>Închisă</strong> în lista <strong>Proprietatea de modificat</strong>, alegeți din nou <strong>Închisă</strong> în lista <strong>Valoare nouă</strong> și faceți clic pe <strong>Înlocuiește</strong>, apoi pe <strong>Modifică-le</strong>, pentru a închide conducta pentru exemplul de conectivitate de mai sus. <strong>Anularea</strong> o deschide din nou.</p><p><strong>Înlocuirea</strong> necesită un singur tip de element, deci la Toate alegeți mai întâi un tip de element în lista <strong>Ce se caută</strong>. Într-un scenariu altul decât Base, o înlocuire este stocată în acel scenariu, ca aceeași editare din <strong>Proprietăți</strong>. Acolo unde sunt disponibile cotele Mapbox, <strong>Cota</strong> poate fi înlocuită din Mapbox DEM în loc de o valoare tastată.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Valorile sunt comparate la precizie completă și listate cu patru zecimale. Egal cu se potrivește rar cu un rezultat calculat; folosiți mai mare decât și mai mic decât.</li><li>Presiunea, sarcina, debitul, viteza și celelalte rezultate sunt cele ale ultimului calcul. Cu setarea <strong>Recalculează automat</strong> debifată, ele descriu rețeaua așa cum era la ultimul <strong>Calculează</strong>.</li><li>Mai mare decât și mai mic decât pe text folosesc ordinea din dicționar, cu numerele în ordine numerică: pe Net1, <code>Junction.ID above \'20\'</code> găsește joncțiunile 21, 22, 23, 31 și 32.</li><li>La <strong>Toate</strong> sunt oferite numai ID, <strong>Descriere</strong>, <strong>Marcaj</strong> și <strong>Conectivitate</strong>. Alegeți un tip de element în lista <strong>Ce se caută</strong> pentru a vedea lista completă a proprietăților lui.</li><li>Un element Text nu are ID. <strong>Căutați</strong>-l după cuvintele lui, ca în <code>Text.Text contains \'pump\'</code>.</li><li>Cele patru condiții <strong>Conectivitate</strong> pentru un nod sunt fără legături la nod, fără legături deschise la nod, fără traseu de legături către o sursă și fără traseu deschis către o sursă. O sursă este un rezervor sau un bazin.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='La ce servește un scenariu';
$ec_lang['lpn_guide_scn_use_def']='<p>Scenariile salvează mai multe variante de proiectare, vizualizări sau situații în același proiect, de exemplu ziua medie, ziua maximă, ora de vârf, o figură de prezentare dintr-un raport, o conductă principală scoasă din funcțiune sau o înlocuire propusă. Rețeaua este desenată o singură dată, în scenariul Bază. Fiecare alt scenariu conține doar valorile sale specifice, adică valorile care diferă de scenariul din care moștenește, și citește tot restul din acel scenariu. O modificare în Bază ajunge deci la fiecare scenariu care nu a înlocuit acea valoare.</p><p>Un proiect nou pornește cu șase scenarii gata făcute: 1. Test de debit: Static, 2. Test de debit: Mediu, 3. Test de debit: Max, 4. Zi medie, 5. Zi maximă și 6. Oră de vârf. Sunt scenarii obișnuite care pot fi redenumite, modificate și șterse. Fiecare pornește cu o valoare specifică, multiplicatorul cerinței: 1 pentru testele de debit și Zi medie, 2 pentru Zi maximă și 3 pentru Oră de vârf. Multiplicatorii sunt valori provizorii, de înlocuit cu valori pentru sistemul modelat. Un proiect deschis dintr-un fișier, inclusiv fiecare exemplu, sau importat dintr-un fișier EPANET are doar Bază.</p><p>Debitul de incendiu se verifică cu <strong>Analiza debitului de incendiu</strong>, care testează toate joncțiunile sau joncțiunile selectate. Zi maximă este scenariul deschis în mod normal când se rulează.</p>';
$ec_lang['lpn_guide_scn_open_term']='Scenariul deschis';
$ec_lang['lpn_guide_scn_open_def']='<p>Butonul <strong>Scenariu</strong> din banda de stare de sub hartă numește scenariul deschis și îi numără valorile specifice, ca în Scenariu: Bază | <strong>Nr. de valori specifice</strong>: 0. Faceți clic pe el sau alegeți <strong>Apă</strong>, <strong>Scenarii</strong> pentru a comuta între scenarii sau pentru a adăuga, copia, redenumi ori șterge unul. Fiecare scenariu din listă își arată numărul de valori specifice între paranteze, iar o bifă marchează scenariul deschis. Rândul <strong>Manager de scenarii</strong> deschide arborele de scenarii și alternative sau, cât timp <strong>Mod de bază</strong> este bifat, doar lista de scenarii.</p><p>Desenul, etichetele, <strong>Proprietățile</strong>, <strong>Tabelele</strong> și rezultatele aparțin toate scenariului deschis, iar pagina rezolvă numai scenariul deschis. <strong>Comparația scenariilor</strong>, descrisă în propria intrare, le rezolvă pe celelalte din copii. Scenariul deschis este salvat cu proiectul.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Unde se văd valorile specifice';
$ec_lang['lpn_guide_scn_marks_def']='<p>Pe hartă, un element care are o valoare specifică în scenariul deschis este încercuit cu auriu, iar un element care moștenește o valoare specifică de la un scenariu părinte sau de la o alternativă este încercuit cu o linie întreruptă gri. Pentru cerință, diametru, rugozitate, coeficientul pierderii locale (minore) și lungime, un inel apare doar cât timp <strong>Setări</strong>, <strong>Vizualizare</strong>, <strong>Etichete noduri</strong> sau <strong>Etichete legături</strong> arată acea valoare pe hartă; o valoare specifică a oricărei alte proprietăți are mereu inelul ei. În <strong>Tabele</strong>, o celulă care conține o valoare stabilită de scenariul deschis are în stânga punctul plin și săgeata descrise mai jos, iar ele funcționează ca în <strong>Proprietăți</strong>. Sfatul ei arată alternativa care o deține, ca în Fizic, alt.: Conductă mai mare. <strong>Afișează scenariile</strong>, din meniul celulei unui tabel, listează fiecare element o dată pentru fiecare scenariu.</p><p>Fiecare rând din <strong>Proprietăți</strong> pe care un scenariu îl poate înlocui are o marcă în stânga. Un punct plin înseamnă că scenariul deschis înlocuiește valoarea; faceți clic pe el pentru a șterge valoarea specifică. O săgeată deasupra punctului plin împinge valoarea specifică în sus: faceți clic pe ea și, după o confirmare care indică unde ajunge valoarea, este ștearsă aici și introdusă în scenariul părinte. Un punct gol înseamnă că valoarea este moștenită; faceți clic pe el pentru a face din valoarea afișată o valoare specifică. Un triunghi înseamnă că scenariile de sub acesta înlocuiesc valoarea; faceți clic pe el pentru a le șterge valorile specifice, după o confirmare. Sub un rând înlocuit se află ceea ce restabilește Ștergerea, ca în Ștergerea restabilește 18 in, valoarea din Bază. Caseta <strong>Setări</strong> are doar punctul plin și triunghiul, deoarece tastarea unei valori acolo este ceea ce creează o valoare specifică.</p><p>Pentru a ascunde inelele, debifați <strong>Arată marcajele valorilor specifice pe hartă</strong> la <strong>Setări</strong>, <strong>Pagină</strong>, sau alegeți <strong>Hartă</strong>, <strong>Hartă curată</strong>. Ambele sunt păstrate în acest browser, nu în proiect. <strong>Tabele</strong> marchează valorile specifice în ambele cazuri.</p>';
$ec_lang['lpn_guide_scn_make_term']='Crearea și ștergerea valorilor specifice';
$ec_lang['lpn_guide_scn_make_def']='<p>Cu un alt scenariu decât Bază deschis, o modificare a unei valori pe care scenariile o pot înlocui este stocată ca valoare specifică în scenariul deschis, indiferent cum este făcută: tastare în <strong>Proprietăți</strong>, editarea unei celule în <strong>Tabele</strong>, <strong>Înlocuiește</strong> în <strong>Găsire și înlocuire</strong>, tragerea unui nod sau introducerea coordonatelor lui, <strong>Schimbare tip</strong> (noul tip este valoarea specifică) sau <strong>Lipește proprietățile în selecție</strong>. O setare tastată în caseta <strong>Setări</strong> este stocată ca valoare specifică atunci când scenariile pot înlocui acea setare. Baza nu este modificată. În Bază, aceleași modificări schimbă rețeaua însăși și ajung la fiecare scenariu care nu a înlocuit valoarea.</p><p><strong>Ștergerea</strong> acționează diferit. Într-un scenariu, <strong>Ștergere</strong> nu elimină un element care există în Bază. Face elementul inactiv în scenariul deschis și, dacă elementul este un nod, face inactive și conductele lui, iar un mesaj indică acest lucru. Elementul rămâne în desen și în celelalte scenarii. Un element desenat cât timp un scenariu este deschis este inactiv în Bază și activ în acel scenariu, iar <strong>Ștergere</strong> în acel scenariu îl elimină. Ștergerea unui element în Bază șterge și valorile lui specifice din fiecare scenariu, după o întrebare care le numără. O Figură urmează aceeași regulă ca un element. Abonații nu aparțin niciunui scenariu și sunt șterși definitiv.</p><p>Rândul <strong>Manager de valori specifice</strong> din lista <strong>Scenarii</strong> deschide o listă cu fiecare valoare specifică a scenariului deschis, pe categorii, fiecare lângă valoarea moștenită pe care o înlocuiește. Un grafic de serii de timp de pe hartă pe care scenariul l-a deschis, mutat sau modificat este un rând separat. Bifați rânduri și faceți clic pe <strong>Șterge valorile specifice selectate</strong>, faceți clic pe <strong>Șterge valoarea specifică</strong> într-un rând sau faceți clic pe <strong>Șterge toate valorile specifice</strong>. Fiecare valoare revine apoi la valoarea moștenită, iar <strong>Anulare</strong> o inversează. Selectați un ID din listă pentru a merge la elementul de pe hartă. Punctul din <strong>Proprietăți</strong> și rândul <strong>Șterge valoarea specifică</strong> din meniul celulei din <strong>Tabele</strong> șterg câte o valoare specifică.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Ce poate și ce nu poate înlocui un scenariu';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Proprietăți</strong></td><td>Orice proprietate a unui nod sau a unei legături, cu excepția celor listate mai jos, inclusiv poziția, dacă este activ și tipul (<strong>Schimbare tip</strong>). Un Text poate înlocui cuvintele, poziția, dimensiunea, alinierea, aldinul, unghiul și dacă este afișat. O Figură poate înlocui dacă este afișată. O proprietate personalizată poate fi înlocuită întotdeauna. Proprietățile sunt păstrate în categoriile <strong>Fizic</strong>, <strong>Cerință</strong>, <strong>Topologie activă</strong>, <strong>Setări inițiale</strong>, <strong>Constituent chimic</strong>, <strong>Debit de incendiu</strong>, <strong>Cost energie</strong>, <strong>Proprietăți personalizate</strong>, Text, <strong>Prezentare</strong> și <strong>Calcul</strong>.</td></tr><tr><td><strong>Setări</strong></td><td>Setările salvate cu proiectul, cu excepția celor listate mai jos: opțiunile de calcul (de exemplu multiplicatorul cerinței, durata totală de rulare, pasul de timp hidraulic și metoda de frecare), modelul implicit al cerinței, valorile date elementelor noi și setările de prezentare (dimensiuni, culori, etichete, curbe de nivel, vizualizarea hărții și graficele de serii de timp de pe hartă).</td></tr><tr><td><strong>La fel în fiecare scenariu</strong></td><td>ID-ul, <strong>Descrierea</strong> și <strong>Marcajul</strong> unui element; nodurile de capăt și cotiturile unei legături; Abonații și punctele unei Figuri; unitățile și sistemul de coordonate; și conținutul <strong>Bibliotecilor</strong> (modele, curbe, tipuri de conductă, liste de fitinguri, comenzi și reguli). O modificare a oricăruia dintre acestea schimbă fiecare scenariu. Un scenariu poate îndrepta un element către o altă curbă, un alt tip de conductă, o altă listă de fitinguri sau un alt model, dar nu poate schimba ce conțin acestea.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Exemplu pe Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Deschideți exemplul Net1. Comparația de mai jos listează și scenariile proprii ale exemplului, Zi maximă, Oră de vârf, și scenariile lor copil pentru avarie de conductă principală, care nu sunt folosite aici. Alegeți <strong>Apă</strong>, <strong>Scenarii</strong>, <strong>Scenariu nou…</strong>, tastați Conductă mai mare și faceți clic pe <strong>OK</strong>. Selectați Conducta 10 pe hartă și introduceți 24 pentru <strong>Diametru</strong> în <strong>Proprietăți</strong>; Baza are 18 in, afișat sub câmp ca Scenariul de bază: 18. Alegeți Bază în lista <strong>Scenarii</strong>, alegeți din nou <strong>Scenariu nou…</strong>, tastați Zi maximă 1,8 și introduceți 1,8 pentru <strong>Multiplicator de debit</strong> în <strong>Setări</strong>, <strong>Calcul</strong>, <strong>Hidraulică</strong>. Apoi alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Comparație scenarii</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Presiunea minimă</strong></td><td colspan="3"><strong>Viteză maximă</strong></td></tr><tr><td><strong>Scenariu</strong></td><td><strong>Nr. de valori specifice</strong></td><td><strong>Multiplicator de debit</strong></td><td><strong>Joncțiune</strong></td><td><strong>Presiune (psi)</strong></td><td><strong>Timp (hr)</strong></td><td><strong>Legătură</strong></td><td><strong>Viteză (ft/sec)</strong></td><td><strong>Timp (hr)</strong></td></tr><tr><td>Bază</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2,76</td><td>16:00</td></tr><tr><td>Conductă mai mare</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2,87</td><td>16:00</td></tr><tr><td>Zi maximă 1,8</td><td>1</td><td>1,8</td><td>N32</td><td>15,78</td><td>9:00</td><td>L10</td><td>3,49</td><td>9:00</td></tr></tbody></table><p>Durata totală de rulare este 24:00 în toate, deci fiecare cea mai mică presiune și cea mai mare viteză este extrema peste zi, la ora afișată. Conducta principală mai mare ridică cea mai mică presiune cu aproximativ 1 psi. Un multiplicator de 1,8 o coboară la 15,78 psi la 9:00, iar cea mai mare viteză trece la Conducta 10. Fiecare scenariu creat aici conține o valoare specifică, iar Baza își păstrează valorile.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Puncte de reținut';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>O valoare specifică egală cu valoarea moștenită este tot o valoare specifică. Este numărată, iar <strong>Manager de valori specifice</strong> o marchează (aceeași).</li><li><strong>Mod de bază</strong> este o setare pentru acest browser, nu pentru proiect. Este dezactivat pentru un proiect ale cărui scenarii și alternative nu le poate arăta. Alternativele și <strong>Managerul de scenarii</strong> sunt descrise la Cum funcționează scenariile și alternativele și la Cum se gestionează scenariile, în partea de sus a acestei intrări.</li><li><strong>Anulare</strong> păstrează 20 de pași. Fiecare pas restabilește scenariile și scenariul deschis odată cu desenul, deci adăugarea, redenumirea și ștergerea unui scenariu pot fi anulate.</li><li>Exportul unui fișier EPANET scrie numai scenariul deschis, cu valorile și pozițiile nodurilor pe care le citește acel scenariu. Scenariile în sine sunt înregistrate numai în fișierul proiectului.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Ce conține tabelul';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Scenariu</td><td>Numele scenariului. Scenariul deschis este marcat (deschis acum).</td></tr><tr><td><strong>Nr. de valori specifice</strong></td><td>Valorile specifice ale scenariului însuși, numărate ca în lista <strong>Scenarii</strong>. O opțiune de calcul, cum este multiplicatorul cerinței, se numără ca una, și se numără și o valoare specifică egală cu cea moștenită.</td></tr><tr><td><strong>Multiplicator de debit</strong>, <strong>Durata totală de rulare</strong>, <strong>Pas de timp hidraulic</strong></td><td>Valorile cu care a fost rezolvat scenariul, ale lui proprii sau ale proiectului. Un scenariu în regim permanent arată o liniuță pentru pasul de timp.</td></tr><tr><td><strong>Presiunea minimă</strong>: <strong>Joncțiune</strong>, <strong>Presiune</strong>, <strong>Timp (hr)</strong></td><td>Cea mai mică presiune dintr-o joncțiune, în trei coloane: ID-ul joncțiunii, presiunea și momentul în care apare. Rezervoarele și bazinele sunt omise, deoarece fiecare are o sarcină fixă.</td></tr><tr><td><strong>Viteză maximă</strong>: Legătură, <strong>Viteză</strong>, <strong>Timp (hr)</strong></td><td>Cea mai mare viteză dintr-o conductă sau o vană, în trei coloane: ID-ul legăturii, viteza și momentul în care apare. Pompele sunt omise.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Scenarii în regim permanent și pe perioadă extinsă';
$ec_lang['lpn_guide_cmp_run_def']='<p>Un scenariu cu o <strong>Durată totală de rulare</strong> mai mare decât 0 este rulat pe toată perioada prin motorul EPANET. Cea mai mică presiune și cea mai mare viteză ale sale sunt extremele peste fiecare pas de timp, fiecare afișată cu momentul ei. Un scenariu cu o <strong>Durată totală de rulare</strong> 0 este rezolvat la un singur moment. Durata totală de rulare este una dintre opțiunile pe care un scenariu le poate înlocui, deci un singur tabel poate conține ambele feluri.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Un scenariu care nu poate fi rezolvat arată motivul în locul celor două rezultate ale sale, de exemplu că o joncțiune nu are drum către o sursă după ce o conductă a fost făcută inactivă. Celelalte scenarii sunt rezolvate în continuare. Un scenariu care nu a convers arată ultimele sale rezultate și un mesaj.</li><li>Blocul de deasupra tabelului, <strong>La fel în fiecare scenariu</strong>, indică metoda de frecare, unitățile, acuratețea și numărul maxim de încercări. O setare care diferă între scenarii este omisă din bloc.</li><li>Nu există prag de reușită sau eșec. Citiți numerele în raport cu criteriile de proiectare ale sistemului modelat.</li><li>Exemplul din intrarea <strong>Manager de scenarii</strong> compară scenarii pe Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Ce conține fiecare secțiune';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Modele</strong></td><td>O listă de multiplicatori care se repetă cât timp durează o rulare, câte un multiplicator pentru fiecare pas de timp al modelului. Un model nou are 24 de multiplicatori de 1. Lipirea unei coloane de foaie de calcul umple caseta <strong>Multiplicatori</strong>. Modelul implicit al cerinței este marcat (implicit) și se alege în <strong>Setări</strong>, <strong>Calcul</strong>, <strong>Hidraulică</strong>.</td></tr><tr><td><strong>Curbe</strong></td><td>Patru feluri, alese ca <strong>Tip de curbă</strong>: <strong>Sarcina pompei</strong>, <strong>Eficiență pompă</strong>, <strong>Volum bazin</strong> și <strong>Pierdere de sarcină vană</strong>. Punctele se introduc într-un grilaj care acceptă o coloană lipită dintr-o foaie de calcul sau rânduri copiate dintr-un fișier EPANET. O curbă de sarcină a pompei cu un punct sau cu trei puncte care încep la debit zero este ajustată, iar linia <strong>Ecuație</strong> arată ajustarea; un punct este citit ca punct de proiectare, cu o sarcină la debit zero de 1,33334 ori sarcina lui și un debit maxim de 2 ori debitul lui, așa cum îl citește EPANET. Orice altă curbă de sarcină a pompei și fiecare dintre celelalte feluri unesc punctele cu linii drepte. O pompă sau o vană își indică curba în <strong>Proprietăți</strong>, unde ultima opțiune din lista de curbe, <strong>Editare curbe…</strong>, deschide această secțiune.</td></tr><tr><td><strong>Tipuri de conductă</strong></td><td>O definiție de diametru, rugozitate și coeficienți de reacție la care fac trimitere mai multe conducte. O proprietate poate fi lăsată necompletată în definiție și apoi introdusă pentru fiecare conductă. În <strong>Proprietăți</strong>, valorile pe care le indică un tip de conductă sunt dezactivate, iar <strong>Detașează de tipul de conductă</strong> le copiază în conductă și oprește conducta să mai folosească tipul.</td></tr><tr><td><strong>Fitinguri</strong></td><td>Liste de fitinguri cu o cantitate pentru fiecare, adunate într-un singur coeficient de pierdere locală (minoră), k, pentru o conductă sau un tip de conductă. Fitingurile oferite sunt cele treisprezece din Tabelul 3.3 din manualul de utilizare EPANET 2.2 și <strong>Alt fiting</strong>. Alegerea unuia copiază coeficientul lui în rând, unde poate fi schimbat.</td></tr><tr><td><strong>Comenzi</strong></td><td>Câte o instrucțiune, în sintaxa EPANET, ca în <code>LINK id OPEN IF NODE id BELOW value</code>. Sub fiecare, caseta indică dacă a fost înțeleasă.</td></tr><tr><td><strong>Reguli</strong></td><td>Mai multe rânduri fiecare, în sintaxa EPANET: RULE, IF, AND, OR, THEN, ELSE și PRIORITY. Sub fiecare, caseta indică dacă a fost citită.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Redenumirea, ștergerea și ce face trimitere la un articol';
$ec_lang['lpn_guide_lib_refs_def']='<p>Un ID se schimbă în secțiunea lui. Un ID necompletat sau un ID deja folosit în aceeași secțiune nu este acceptat. Redenumirea unui articol mută fiecare trimitere la el, în Bază și în fiecare scenariu. Pentru un model, trimiterile sunt modelul cerinței unei joncțiuni și modelul fiecărei categorii de cerință a ei, modelul cerinței unui Abonat, modelul de sarcină al unui rezervor, modelul de turație al unei pompe și modelul implicit al cerinței.</p><p>Un model care este folosit poate fi șters, iar fiecare trimitere la el este eliminată. Dacă era modelul implicit al cerinței, o notificare spune ce folosesc acum joncțiunile fără model. O curbă, un tip de conductă sau o listă de fitinguri care este folosită nu se șterge. Mesajul numește elementele care o folosesc, iar fiecăruia trebuie să i se dea întâi altă curbă sau trebuie detașat de tip ori de listă.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Bibliotecile și scenariile';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>Bibliotecile</strong> sunt aceleași în fiecare scenariu. Un scenariu poate îndrepta un element către o altă curbă, un alt tip de conductă, o altă listă de fitinguri sau un alt model, ceea ce este o valoare specifică a acelui element, dar conținutul unui articol nu este înlocuit. O modificare a unui model, a unei curbe, a unui tip de conductă sau a unei liste de fitinguri o schimbă pentru fiecare scenariu, indiferent care scenariu este deschis. Același lucru este valabil pentru un set de comenzi: un scenariu alege ce set de comenzi folosește, dar o modificare a comenzilor și regulilor dintr-un set schimbă acel set pentru fiecare scenariu care îl rulează. Modelul implicit al cerinței este o setare, nu un articol, iar un scenariu își poate avea propriul model.</p><p>O comandă sau o regulă care face trimitere la un element inactiv în scenariul deschis este ignorată în rularea acelui scenariu, iar caseta <strong>Biblioteci</strong> o listează. Una care face trimitere la un element pe care proiectul nu îl are este de asemenea ignorată, cu un avertisment.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Comenzile și regulile într-o rulare';
$ec_lang['lpn_guide_lib_ctl_def']='<p>O comandă este o singură instrucțiune, de exemplu LINK 10 OPEN AT TIME 1. O regulă este un bloc de rânduri care începe cu RULE. Indiferent de limba paginii, cuvintele-cheie se tastează în engleză, iar numerele în unitățile proiectului. <strong>Adaugă o comandă</strong> inserează o instrucțiune construită din această rețea, gata de modificat.</p><p>Comenzile și regulile schimbă un rezultat numai într-o simulare pe perioadă extinsă, adică atunci când <strong>Durata totală de rulare</strong> este mai mare decât 0. O soluție în regim permanent nu este schimbată de niciuna. Ambele sunt salvate cu proiectul și scrise într-un fișier EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='Importul de biblioteci dintr-un alt proiect';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Fișier</strong>, <strong>Importare…</strong>, <strong>Biblioteci…</strong> deschide un alt fișier de proiect și copiază din el biblioteci întregi în acest proiect. Un articol al cărui nume este deja folosit aici este omis și listat, deci nimic din ce există deja nu este schimbat. Un avertisment este afișat când fișierul și proiectul indică o mărime în unități diferite, iar articolele sunt importate așa cum sunt scrise. <strong>Tipurile de conductă</strong> care fac trimitere la o listă de fitinguri pe care acest proiect nu o are sunt listate; importați biblioteca de fitinguri din același fișier pentru a le rezolva.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Deschideți exemplul Net1 și alegeți <strong>Apă</strong>, <strong>Biblioteci</strong>. <strong>Modele</strong> conține modelul 1, Demand Pattern, cu 12 multiplicatori la intervale de 2:00, acoperind 24:00, marcat (implicit). <strong>Curbe</strong> conține curba 1, Pump Curve for Pump 9, o curbă <strong>Sarcina pompei</strong> cu un punct, 1500 gpm la 250 ft. <strong>Comenzi</strong> conține două instrucțiuni: prima deschide Legătura 9 când Nodul 2 scade sub 110, iar a doua o închide când Nodul 2 urcă peste 140. <strong>Reguli</strong> conține două reguli care testează ora ceasului și nivelul Bazinului 2.</p><p>Alegeți <strong>Apă</strong>, <strong>Calculează</strong>, apoi <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Modificări de stare</strong>. Pompa L9 este acum închisă la 10:00, acum deschisă la 15:00 și acum închisă la 21:00, iar Bazinul N2 se golește acum la 22:00. În <strong>Comenzi</strong>, schimbați 140 în 135 în a doua comandă și alegeți din nou <strong>Apă</strong>, <strong>Calculează</strong>. Ultima închidere se mută la 20:00, iar Bazinul N2 se golește acum la 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Un model se repetă cât timp durează o rulare, deci nu trebuie să acopere toată rularea.</li><li>Un fișier EPANET nu are loc pentru un tip de conductă sau o listă de fitinguri. Fișierul poartă numerele pe care le citește fiecare conductă, iar exportul spune ce conducte au fost aplatizate.</li><li>Poziția și dimensiunea casetei <strong>Biblioteci</strong> sunt păstrate în acest browser. Articolele sunt salvate cu proiectul.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Deschiderea Proprietăților';
$ec_lang['lpn_guide_prop_open_def']='<p>În modul <strong>Selectare</strong>, faceți clic pe un nod, o legătură, un Text sau un Abonat pentru a deschide <strong>Proprietățile</strong> lângă el sau acolo unde a fost mutată caseta ultima dată. Shift+clic pe alt element îl adaugă la selecție. Cu mai multe elemente selectate, caseta listează ce se poate stabili pe toate deodată (vedeți Mai multe elemente selectate, mai jos). O Figură nu are casetă <strong>Proprietăți</strong>, deoarece punctele ei se editează pe hartă.</p><p>Meniul clic dreapta al unui nod sau al unei legături are <strong>Copiază proprietățile</strong>, <strong>Lipește proprietățile în selecție</strong> și <strong>Grafic de serii de timp</strong>. Pe un ecran tactil, apăsați lung elementul pentru același meniu. <strong>Graficul de serii de timp</strong> are nevoie de rezultatele unei simulări pe perioadă extinsă.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Editarea unei valori';
$ec_lang['lpn_guide_prop_edit_def']='<p>O valoare intră în vigoare când câmpul este confirmat, prin părăsirea lui sau apăsarea tastei Enter. Este citită în unitatea indicată în eticheta ei, fără conversie, iar eticheta de pe hartă, <strong>Tabelele</strong> și rezultatele o urmează. Valorile calculate sunt rânduri numai pentru citire, fără casetă de tastare. Pentru o legătură ele urmează valorile ei de intrare, iar pentru un nod se află printre ele. Sunt rezultatele ultimului calcul, la momentul afișat, iar cu <strong>Recalculează automat</strong> debifat sunt cele ale ultimului <strong>Calculează</strong>.</p><p>O conductă care folosește un tip de conductă arată ca dezactivate valorile pe care le indică tipul. Faceți clic pe <strong>Detașează de tipul de conductă</strong> pentru a copia acele valori în conductă și a le edita acolo.</p>';
$ec_lang['lpn_guide_prop_id_term']='ID-ul';
$ec_lang['lpn_guide_prop_id_def']='<p>ID-ul se editează în bara de titlu. Nu poate conține spațiu sau ghilimele, iar ID-ul unui nod nu poate fi al altui nod, nici ID-ul unei legături al altei legături. Un nod și o legătură pot avea același ID. Un ID refuzat lasă la locul lui ID-ul vechi și afișează un mesaj. Redenumirea unui element duce cu ea valorile lui specifice din scenarii.</p>';
$ec_lang['lpn_guide_prop_scn_term']='Într-un scenariu';
$ec_lang['lpn_guide_prop_scn_def']='<p>Într-un alt scenariu decât Bază, o modificare a unei valori pe care scenariile o pot înlocui este stocată ca valoare specifică a scenariului deschis, iar rândul este marcat în stânga. Intrarea <strong>Manager de scenarii</strong> descrie mărcile și listează ce este la fel în fiecare scenariu: ID-ul, <strong>Descrierea</strong> și <strong>Marcajul</strong> sunt. Un Abonat nu are valori de scenariu. Comutarea între scenarii lasă <strong>Proprietățile</strong> deschise pe același element, arătând valorile scenariului care este acum deschis.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Mai multe elemente selectate';
$ec_lang['lpn_guide_prop_multi_def']='<p>Titlul spune, de exemplu, 2 selectate. Caseta are câte o secțiune pentru fiecare tip de element din selecție, cu titlul format din numele tipului și numărul de elemente de acest tip, ca în Conducte (2), iar fiecare secțiune poate fi restrânsă. O secțiune listează proprietățile pe care <strong>Tabelele</strong> le au drept coloane și care se pot stabili pe fiecare element din ea. Rezultatele și valorile pe care le indică un tip de conductă nu sunt listate. Un rând arată valoarea comună elementelor sau Diverse acolo unde diferă.</p><p>Tastarea unei valori într-un rând o stabilește pe fiecare element de acel tip din selecție. Un rând care nu a fost atins nu scrie nimic. O notificare indică numărul, ca în S-a setat Diametru (in) pe 2., iar o singură <strong>Anulare</strong> inversează tot rândul. Într-un alt scenariu decât Bază valorile sunt stocate ca valori specifice.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Deschideți exemplul Net1 și faceți clic pe Conducta 10. <strong>Proprietăți</strong> listează valorile de intrare, apoi rezultatele la momentul afișat: <strong>Debit</strong> 1866,2 gpm, <strong>Viteză</strong> 2,4 ft/sec și <strong>Pierdere de sarcină</strong> 19,12 ft H2O.</p><p>Faceți clic pe Conducta 113 și Shift+clic pe Conducta 31. Titlul spune 2 selectate, singura secțiune este Conducte (2), iar <strong>Diametru</strong> arată Diverse, deoarece Conducta 31 are 6 in, iar Conducta 113 are 8 in. Introduceți 10 pentru <strong>Diametru</strong>. Notificarea spune S-a setat <strong>Diametru</strong> (in) pe 2., ambele conducte au 10 in, iar o singură <strong>Anulare</strong> le readuce la 6 și 8 in.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Secțiunile și locul unde sunt salvate setările';
$ec_lang['lpn_guide_set_where_def']='<p>Lista din stânga casetei sare la o secțiune sau la un subtitlu. Secțiunile sunt <strong>Vizualizare</strong> (<strong>Etichete noduri</strong>, <strong>Culori noduri</strong>, <strong>Etichete legături</strong>, <strong>Culori legături</strong>, <strong>Abonat</strong> și <strong>Toate</strong>), <strong>Hartă</strong>, <strong>Pagină</strong>, <strong>Elemente</strong> (<strong>Prefixe ID</strong>, <strong>Valori la creare</strong> și <strong>Proprietăți personalizate</strong>), <strong>Calcul</strong> (<strong>Rezolvitor</strong>, <strong>Unități</strong>, <strong>Timp</strong>, <strong>Hidraulică</strong>, <strong>Energie</strong> și <strong>Calitatea apei</strong>) și <strong>Mulțumiri</strong>. Fiecare subtitlu indică dacă setările lui poartă mențiunea <strong>Salvat cu proiectul</strong> sau <strong>Salvat în acest browser</strong>. Totul este salvat cu proiectul, cu excepția setărilor de la <strong>Pagină</strong> și a unui rând din <strong>Rezolvitor</strong>, <strong>Afișează caseta de progres a rulării</strong>, care este marcat <strong>Salvat în acest browser</strong> chiar pe rândul respectiv.</p><p>Fila <strong>Setări</strong> din <strong>Tabele</strong> listează aceleași setări ca rânduri, cu <strong>Categoria</strong> și <strong>Valoarea</strong> lor, deci o setare poate fi găsită și verificată și acolo.</p>';
$ec_lang['lpn_guide_set_search_term']='Căutarea';
$ec_lang['lpn_guide_set_search_def']='<p>Tastați unul sau mai multe cuvinte în <strong>Căutare setări</strong> pentru a lista doar setările care le menționează pe toate, în nume sau în sfat. Un cuvânt care se potrivește cu un titlu arată fiecare setare de sub acel titlu. De exemplu, opacity listează <strong>Opacitate simbol (0 până la 1)</strong> și <strong>Opacitate imagine de fundal (0 până la 1)</strong>; opacity symbol o listează numai pe prima; iar sprinklers listează <strong>Exponent emițător</strong>, al cărui sfat menționează sprinklers, iar numele nu. Căutarea nu schimbă nicio setare.</p>';
$ec_lang['lpn_guide_set_scn_term']='Setările într-un scenariu';
$ec_lang['lpn_guide_set_scn_def']='<p>Într-un alt scenariu decât Bază, o valoare tastată pentru o setare pe care scenariile o pot înlocui este stocată ca valoare specifică, iar rândul este marcat cu un punct plin. Un triunghi marchează o setare pe care o înlocuiesc scenariile de sub cel deschis. Intrarea <strong>Manager de scenarii</strong> listează ce setări pot fi înlocuite. Unitățile sunt aceleași în fiecare scenariu. Restabilește valorile implicite este estompat în afara scenariului Bază, iar Aplică aceste valori pentru elemente noi la fiecare element existent este refuzat acolo, deoarece schimbă desenul însuși.</p>';
$ec_lang['lpn_guide_set_units_term']='Schimbarea unei unități';
$ec_lang['lpn_guide_set_units_def']='<p>Fiecare mărime are propria unitate în <strong>Unități</strong>. Când valorile din proiect sunt introduse în acea unitate, schimbarea ei pune mai întâi o întrebare. <strong>Nedistructiv</strong> păstrează fiecare număr așa cum a fost tastat și îl citește în noua unitate. <strong>Distructiv</strong> rescrie numerele prin conversie, astfel încât rețeaua rămâne fizic aceeași, iar numerele originale se pierd dacă nu se folosește <strong>Anulare</strong>; o singură <strong>Anulare</strong> restabilește numerele și unitatea. <strong>Anulare</strong> lasă totul așa cum era.</p><p>Exemplu pe Net1: alegeți mm pentru <strong>Diametru</strong> în <strong>Unități</strong>. <strong>Distructiv</strong> rescrie 13 valori, iar Conducta 10 se citește 457,2 mm. <strong>Nedistructiv</strong> lasă cele 13 valori neatinse, iar Conducta 10 se citește 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Elemente noi și aplicarea valorilor la cele existente';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>Prefixele ID</strong> și <strong>Valori la creare</strong> sunt pentru elementele desenate de acum înainte. Nu schimbă elementele deja desenate. <strong>Aplică la toate</strong>, lângă un <strong>prefix ID</strong>, dă fiecărui element existent de acel fel un ID care începe cu prefixul; fiecare își păstrează numărul, iar un ID care nu se termină cu un număr nu este schimbat. Aplică aceste valori pentru elemente noi la fiecare element existent înlocuiește acele proprietăți pe fiecare element existent, după o întrebare, dar numai pentru proprietățile ale căror etichete sunt afișate pe hartă. <strong>Anulare</strong> o inversează.</p>';
$ec_lang['lpn_guide_set_reset_term']='Restabilește valorile implicite și Începeți din nou';
$ec_lang['lpn_guide_set_reset_def']='<p>Restabilește valorile implicite întreabă mai întâi, apoi readuce la valorile lor originale <strong>prefixele ID</strong>, valorile la creare ale elementelor noi, setările rezolvitorului, aspectul hărții, poziția legendei și etichetele vizibile ale proiectului deschis. Rețeaua nu este schimbată, alte proiecte nu sunt afectate, iar o singură <strong>Anulare</strong> readuce setările.</p><p><strong>Începeți din nou</strong> întreabă mai întâi, apoi șterge fiecare proiect, fiecare imagine de fundal, toate setările și alegerile de unități salvate în acest browser și reîncarcă pagina așa cum ar vedea-o un vizitator nou. Nu poate fi anulat.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Citirea unui rând';
$ec_lang['lpn_guide_tb_row_def']='<p>Fiecare rând este un buton al barei de instrumente, în ordinea benzii, cu o linie între grupuri. Un rând arată pictograma, numele și sfatul butonului, apoi tastele lui. Acolo unde un rând de meniu face același lucru, rândul arată și calea meniului după cuvintele De asemenea în. Un clic pe un rând indică butonul de pe bara de instrumente. Nu rulează niciodată butonul. Când butonul nu este pe ecran, rândul deschide rândul de meniu care face același lucru.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Nume estompate';
$ec_lang['lpn_guide_tb_dim_def']='<p>Un nume estompat aparține unui buton care nu este acum pe ecran. Un buton care este pe ecran nu este estompat, indiferent dacă poate acționa sau nu în acel moment. <strong>Calculează</strong> este estompat cât timp <strong>Recalculează automat</strong> este bifat, deoarece butonul apare doar când acea setare este debifată.</p><p>Pe un telefon în modul vertical, doar cele cinci comenzi de rulare rămân pe bara de instrumente. Fiecare alt nume este estompat, iar un clic pe unul deschide rândul de meniu care face același lucru. Butonul <strong>Panou inferior</strong> nu are rând de meniu, deci rândul lui poate spune doar că controlul nu este pe ecran.</p>';
$ec_lang['lpn_guide_tb_two_term']='Butoane cu un triunghi în colț';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Încadrează tot</strong> și <strong>Selectați o fereastră</strong> au un mic triunghi în colțul din dreapta jos. Apăsarea butonului a doua oară, fără nimic apăsat între timp, îl schimbă: <strong>Încadrează tot</strong> devine <strong>Zoom fereastră</strong>, iar <strong>Selectați o fereastră</strong> trece ciclic prin formele de fereastră, lasou și poligon. Un clic pe colțul butonului <strong>Încadrează tot</strong> intră imediat în <strong>Zoom fereastră</strong>, fără a încadra vizualizarea.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Citirea listei de meniuri';
$ec_lang['lpn_guide_mn_list_def']='<p>Lista este desenată din meniurile însele: <strong>Fișier</strong>, <strong>Editare</strong>, <strong>Hartă</strong>, <strong>Apă</strong> și <strong>Ajutor</strong>, fiecare sub propriul titlu, cu rândurile unui submeniu indentate sub rândul care îl deschide și cu o linie între grupuri. Omite rândurile ascunse acum, titlurile din interiorul unui meniu și rândurile numite după proiect sau browser, cum sunt numele scenariilor. Merge la un submeniu adâncime și nu are intrare pentru meniul Limbă. Un rând dezactivat acum este totuși listat, fără nicio marcă care să arate că este dezactivat. Un clic pe un rând deschide meniul și submeniul cu acel rând indicat. Nu rulează niciodată rândul.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Meniurile de la tastatură';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Literele de după Alt+Shift sunt taste la poziții fixe, F pentru <strong>Fișier</strong>, E pentru <strong>Editare</strong>, M pentru <strong>Hartă</strong>, W pentru <strong>Apă</strong>, H pentru <strong>Ajutor</strong> și L pentru Limbă, pe orice aranjament de tastatură și în orice limbă. După F10, litera unui meniu singură îl deschide, iar Esc pe bara de meniuri readuce focalizarea unde era.</p><p>Rândurile pe care le poate folosi doar un indicator nu au literă, iar tastele săgeată le sar. Printre ele sunt <strong>Vârfuri</strong>, cele trei selecții de zonă, instrumentele de <strong>Inserare</strong>, <strong>Zoom fereastră</strong> și <strong>Captură de ecran</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Anulare și Refacere';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z anulează ultima modificare, iar Ctrl+Y sau Ctrl+Shift+Z o reface. Într-o celulă din <strong>Tabele</strong>, tastele aparțin proiectului cât timp celula este doar selectată și textului celulei după ce a început tastarea. Pagina păstrează ultimii 20 de pași, numai în memorie, iar comutarea între proiecte îi șterge. Un pas restabilește scenariile, scenariul deschis și unitățile odată cu desenul.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete sau Backspace șterge selecția, cu excepția timpului în care se tastează într-un câmp, unde tasta modifică textul câmpului. Cu nimic selectat, Delete afișează un mesaj că nimic nu este selectat, iar Backspace nu face nimic. O singură <strong>Anulare</strong> inversează ștergerea mai multor elemente. Într-un alt scenariu decât Bază, Delete nu elimină un element care există în Bază; intrarea <strong>Manager de scenarii</strong> descrie ce face.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Un Esc care închide un meniu, o listă derulantă sau o casetă nu face altceva. Casetele <strong>Proprietăți</strong>, <strong>Setări</strong> și <strong>Biblioteci</strong> se închid doar când focalizarea este în casetă și indicatorul este deasupra ei. Fără niciuna dintre acestea deschisă, Esc readuce instrumentul activ la <strong>Selectare</strong>, iar în <strong>Selectare</strong> șterge selecția. O conductă desenată pe jumătate cere un Esc pentru a fi abandonată și un al doilea pentru a reveni la <strong>Selectare</strong>. Într-un câmp, Esc aparține câmpului.</p>';
$ec_lang['lpn_guide_map_letters_term']='Litere, cifre și taste de zoom';
$ec_lang['lpn_guide_map_letters_def']='<p>W pornește <strong>Zoom fereastră</strong>, A pornește selectarea unei zone (o nouă apăsare a lui A trece ciclic prin fereastră, lasou și poligon), iar F desenează o Figură. Tasta plus sau egal mărește, iar tasta minus micșorează, cu un pas al rotiței. Aceste taste și cifrele de la 0 la 9 nu fac nimic pe hartă când o altă tastă le face o comandă rapidă, cum este Ctrl+C, nu fac nimic cât timp se tastează într-un câmp și lasă literele unui meniu deschis rândurilor lui. O cifră tastată pe o celulă selectată din <strong>Tabele</strong> suprascrie celula în loc să aleagă un instrument.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Filele';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Pentru a deschide panoul, faceți clic pe butonul <strong>Panou inferior</strong> sau alegeți <strong>Apă</strong>, <strong>Tabele</strong>. Filele lui, de la stânga la dreapta, sunt <strong>Joncțiuni</strong>, <strong>Rezervoare</strong>, <strong>Bazine</strong>, <strong>Conducte</strong>, <strong>Pompe</strong>, <strong>Vane</strong>, Text, <strong>Abonați</strong>, <strong>Figuri</strong>, <strong>Setări</strong>, <strong>Scenarii</strong>, <strong>Serii de timp</strong>, <strong>Profil</strong>, <strong>Frecvență</strong> și <strong>Bilanț de debit</strong>. Fila <strong>Scenarii</strong> este afișată când <strong>Mod de bază</strong> este debifat. Lățimea, ordinea și vizibilitatea coloanelor sunt păstrate în acest browser, nu în proiect.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Selectarea, introducerea și editarea unei celule';
$ec_lang['lpn_guide_tbl_cell_def']='<p>O celulă se află într-una din trei stări. Cât timp este doar selectată, tastele săgeată se mută de la o celulă la alta, iar Ctrl+Z este <strong>Anularea</strong> proiectului. Tastarea unui caracter peste o celulă selectată începe o introducere: textul tastat înlocuiește valoarea, iar o tastă săgeată o confirmă și trece la celula următoare. F2 sau dublu clic deschide celula pentru editare: cursorul de text este în valoare, iar tastele săgeată mută cursorul. Într-o introducere și într-o editare, Ctrl+Z anulează tastarea. Esc anulează introducerea sau editarea și lasă celula selectată.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Umplerea, filtrele și scenariile';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D umple în jos o zonă selectată pornind de la rândul ei de sus, iar Ctrl+Enter o umple cu valoarea celulei active. Ambele lasă neatinse coloana <strong>ID</strong> și celulele numai pentru citire, iar o notificare spune câte celule au fost umplute și câte nu au fost schimbate. Ctrl+Shift+L arată doar elementele selectate pe hartă. Cu un filtru activ, Ctrl+A și Ctrl+D acționează doar asupra rândurilor afișate, iar un rând editat astfel încât să nu se mai potrivească rămâne până când filtrul este aplicat din nou.</p><p>Într-un alt scenariu decât Bază, o editare de celulă, Ctrl+D, Ctrl+Enter și o lipire sunt stocate ca valori specifice ale scenariului deschis.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Ancorarea și filele';
$ec_lang['lpn_guide_bx_dock_def']='<p>Colțul barei de titlu a unei casete are <strong>Ancorare în stânga hărții</strong>, <strong>Ancorare în dreapta hărții</strong> și <strong>Flotant</strong> și, după ce caseta este ancorată, <strong>Ascundere automată</strong>. O casetă ancorată este o coloană lângă hartă. Cu <strong>Ascundere automată</strong>, este o filă pe o bandă îngustă la marginea hărții. Fila deschide caseta la trecerea cursorului, după 150 ms cu un mouse sau un stilou, sau la un clic ori o atingere. Caseta se restrânge în filă când cursorul a părăsit-o și focalizarea nu este în interiorul ei, când apăsați oriunde în afara ei sau când apăsați Esc. O casetă restrânsă este totuși deschisă. Un rând de meniu sau un buton al barei de instrumente care o deschide o extinde din filă.</p><p>Tragerea unei casete ancorate de bara ei de titlu o face flotantă și oprește ascunderea automată. Casetele ancorate pe o parte au aceeași lățime, iar harta păstrează cel puțin 320 px. Filele se reordonează trăgându-le sau apăsând Alt+Sus ori Alt+Jos pe o filă focalizată.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Ce își amintește o casetă';
$ec_lang['lpn_guide_bx_keep_def']='<p>Fiecare casetă păstrează în acest browser locul unde plutește, dimensiunea, dacă este deschisă, partea de ancorare, dacă se ascunde automat, lățimea ancorată și locul filei ei. <strong>Proprietăți</strong>, <strong>Analiza criticității</strong>, <strong>Scalarea cerinței</strong> și <strong>Calibrare</strong> păstrează doar partea de ancorare, ascunderea automată, locul filei și dacă sunt deschise; locul unde plutesc durează cât o încărcare a paginii. Un browser fără aranjament salvat pornește cu unele casete ancorate ca file, și nimic nu este stocat până când o casetă este schimbată.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Pe un telefon';
$ec_lang['lpn_guide_bx_phone_def']='<p>La 640 px sau mai îngust, o casetă ancorată este întotdeauna o filă cu ascundere automată și se deschide ca un panou peste hartă. Nimic nu rămâne fixat. O casetă care nu este ancorată umple fereastra.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Ce se cere de la fiecare joncțiune';
$ec_lang['lpn_guide_ff_asks_def']='<p>Fiecare joncțiune testată primește două teste, pe o copie a rețelei la pasul de timp de pe ecran și în scenariul deschis. Primul întreabă cât debit poate livra joncțiunea cât timp menține presiunea reziduală. Un debit este preluat la joncțiune, iar rezolvările repetate îl restrâng, până la un plafon egal cu 10000 gpm. O joncțiune care menține totuși presiunea reziduală la plafon este raportată ca livrând mai mult decât plafonul. Al doilea test, verificarea de proiectare, preia debitul necesar la joncțiune și întreabă dacă vreo altă joncțiune din domeniul ei scade sub <strong>Cea mai mică presiune permisă în sistem</strong> sau dacă vreo conductă din domeniul ei depășește <strong>Cea mai mare viteză permisă</strong>. Verificarea de proiectare nu se face când domeniul ei este <strong>Niciuna</strong>.</p><p>O joncțiune cu propria proprietate <strong>Debit de incendiu necesar</strong> este testată față de acea valoare, iar fiecare altă joncțiune față de valoarea din casetă.</p>';
$ec_lang['lpn_guide_ff_result_term']='Citirea rezultatelor';
$ec_lang['lpn_guide_ff_result_def']='<p>Rezumatul numără joncțiunile care au trecut toate verificările, joncțiunile care au picat la debitul de incendiu și joncțiunile care au afectat restul sistemului. Tabelul listează, pentru fiecare joncțiune testată, <strong>Presiunea statică</strong> înainte de preluarea oricărui debit de incendiu, <strong>Debitul necesar</strong>, <strong>Presiunea la debit necesar</strong>, <strong>Debitul disponibil</strong>, <strong>Reziduala menținută</strong>, <strong>Cel mai grav efect</strong> și <strong>Limita de proiectare</strong> ale verificării de proiectare, numărul de <strong>Rulări</strong>, adică numărul de rezolvări ale întregii rețele, și <strong>Modurile de eșec</strong>. O celulă fără număr arată o liniuță, niciodată un zero. O joncțiune care nu a putut fi rezolvată arată motivul ei în locul numerelor. Tabelul tipărește cel mult 200 de joncțiuni și spune câte nu a tipărit.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Inelele, Oprește și o singură analiză la un moment dat';
$ec_lang['lpn_guide_ff_marks_def']='<p>După o rulare, cercul fiecărei joncțiuni testate este conturat pe hartă după rezultatul ei, iar conturele diferă prin modelul liniei întrerupte, nu doar prin culoare. Alegeți <strong>Joncțiunile selectate</strong> pentru a testa doar joncțiunile selectate pe hartă; orice altceva selectat este numărat și nu este testat. <strong>Oprește</strong> încheie o rulare și păstrează joncțiunile deja terminate. Doar una dintre analizele debit de incendiu, criticitate și scalarea cerinței rulează la un moment dat.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Deschideți exemplul Net1, alegeți <strong>Apă</strong>, <strong>Analiză</strong>, <strong>Analiza debitului de incendiu…</strong> și faceți clic pe <strong>Rulează</strong> cu caseta așa cum se deschide. Pasul de timp este 0:00, iar rularea rezolvă întreaga rețea de 135 de ori. Opt din cele nouă joncțiuni trec toate verificările. Joncțiunea N32 pică la debitul de incendiu: presiunea ei statică este 111 psi, rămân doar 1,19 psi la cei 1000 gpm necesari, iar debitul ei disponibil este 892 gpm. Joncțiunea N31 poate livra 1339 gpm, iar Joncțiunea N12 mai mult de 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Ce face fiecare caz';
$ec_lang['lpn_guide_cr_case_def']='<p>Pentru fiecare legătură din domeniu, legătura este făcută inactivă pe o copie a rețelei, iar copia este rezolvată la pasul de timp de pe ecran în scenariul deschis. O rulare înseamnă o rezolvare pentru fiecare legătură și încă una fără nimic defect. O joncțiune rămasă fără drum deschis către un rezervor sau un bazin este izolată: este eliminată înainte de rezolvare, iar cerința ei este numărată ca <strong>Cerință neservită</strong>. Un bazin nu este o sursă. O legătură a cărei pierdere lasă o joncțiune cu cerință fără drum deschis către un rezervor sau o joncțiune de alimentare (o joncțiune cu cerință negativă) este evaluată ca nereușită, indiferent de presiuni, iar acele joncțiuni sunt listate în coloana de izolare după cuvintele rămase fără alimentare; o joncțiune de alimentare care este ea însăși izolată este listată acolo la fel. Pe întreaga simulare, un bazin alimentează până se golește, ceea ce raportează coloana bazin golit, deci o joncțiune alimentată numai de un bazin nu este listată ca rămasă fără alimentare. Dintre joncțiunile încă conectate, <strong>Joncțiuni sub minim</strong> listează pe cele a căror presiune scade sub <strong>Cea mai mică presiune permisă</strong>. O joncțiune care este deja sub ea cu nimic defect nu este numărată față de nicio legătură, iar rezumatul indică câte sunt. <strong>Cea mai mică presiune permisă</strong> este aceeași setare ca și caseta <strong>Cea mai mică presiune permisă în sistem</strong> din <strong>Analiza debitului de incendiu</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Capetele moarte și lista';
$ec_lang['lpn_guide_cr_dead_def']='<p>O legătură de capăt mort este una a cărei eliminare izolează joncțiuni care pot fi atinse doar prin ea. Tot ce se află dincolo de ea este pierderea ei, deci cu <strong>Omite capetele moarte</strong> bifat legătura nu este rezolvată, iar rezumatul spune câte au fost omise. Lista arată, pentru fiecare legătură, <strong>Cerința neservită</strong>, <strong>Joncțiunile izolate</strong> și <strong>Joncțiunile sub minim</strong>, fiecare cu numărul și primele cinci ID-uri, iar un clic pe un ID merge la el pe hartă. Legăturile care costă ceva sistemul sunt listate primele până când se face clic pe un titlu de coloană pentru sortare, iar rezumatul le numără față de numărul de legături testate. Alegeți <strong>Legăturile selectate</strong> pentru a defecta doar legăturile selectate pe hartă.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Deschideți exemplul Net1, alegeți <strong>Apă</strong>, <strong>Analiză</strong>, <strong>Analiza criticității…</strong>, introduceți 116 pentru <strong>Cea mai mică presiune permisă</strong> și faceți clic pe <strong>Rulează</strong>. Pasul de timp este 0:00, iar rularea rezolvă întreaga rețea de 14 ori. L9 (pompa) și L10 lasă numai bazinul să alimenteze rețeaua, deci fiecare este evaluată ca nereușită și listează joncțiunile ca rămase fără alimentare. Patru din cele 13 legături coboară o joncțiune sub 116 psi când sunt scoase: L9 (N10, N11 și N21), L10 (N11 și N21), L111 (N21 și N22) și L112 (N21 și N22). Două joncțiuni sunt deja sub 116 psi cu nimic defect și nu sunt numărate. Deoarece Net1 este inelară, pierderea unei singure legături nu izolează niciodată o joncțiune.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Rulează</strong> înmulțește cerințele de la joncțiunile alese cu <strong>Factorul de scalare a cerinței</strong>, pe o copie a rețelei la pasul de timp de pe ecran și în scenariul deschis. Face două rezolvări, una cu cerințele așa cum sunt și una scalată. Rezultatul listează <strong>Cele mai mici presiuni</strong> și <strong>Cele mai mari viteze</strong>, fiecare cu valoarea <strong>Scalat</strong> lângă valoarea <strong>Nescalat</strong>, care este valoarea pe care o arată harta. Fiecare listă are zece rânduri, iar caseta spune câte legături nu arată. <strong>Factorul de scalare a cerinței</strong> se aplică în plus față de multiplicatorul cerinței al scenariului deschis și nu este niciodată salvat în proiect.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Găsire</strong> caută factori de scalare a cerinței de la 0 la 20, până la cel mai apropiat 0,01, pentru cel mai mare la care fiecare joncțiune aleasă păstrează cel puțin <strong>Cea mai mică presiune permisă</strong>. Raportează factorul și cea mai mică presiune la el, și același lucru pentru pasul următor în sus, unde presiunea scade prima dată sub limită. Dacă cerințele așa cum sunt introduse lasă deja o joncțiune sub limită, răspunsul este marcat cu un semn de avertizare. Dacă fiecare joncțiune păstrează limita la 20, răspunsul spune acest lucru. <strong>Oprește</strong> încheie o căutare fără răspuns. <strong>Cea mai mică presiune permisă</strong> este aceeași setare ca și caseta <strong>Cea mai mică presiune permisă în sistem</strong> din <strong>Analiza debitului de incendiu</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Joncțiunile și pasul de timp';
$ec_lang['lpn_guide_ds_scope_def']='<p>Cu <strong>Joncțiunile selectate</strong>, doar joncțiunile selectate pe hartă sunt scalate și verificate. Celelalte joncțiuni sunt lăsate așa cum sunt, iar cele care scad sub limită sunt listate fără a limita răspunsul. Doar pasul de timp de pe ecran este scalat, iar nivelurile și stările sunt luate din el. Pentru a testa vârful, mutați ceasul la cerința de vârf înainte de rulare.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Deschideți exemplul Net1 și alegeți <strong>Apă</strong>, <strong>Analiză</strong>, <strong>Scalarea cerinței…</strong>. La pasul de timp 0:00, faceți clic pe <strong>Găsire</strong> cu caseta așa cum se deschide. Fiecare joncțiune păstrează cel puțin 20 psi până la un factor de scalare a cerinței de 5,76, unde cea mai mică presiune este 20,11 psi la joncțiunea N32. La 5,77 este 19,8 psi, iar căutarea a durat 13 rezolvări. Introduceți 3 pentru <strong>Factor de scalare a cerinței</strong> și faceți clic pe <strong>Rulează</strong>: Joncțiunea N32 scade de la 111 psi, nescalat, la 85,99 psi, iar Legătura L112 crește de la 0,535 ft/s la 3,13 ft/s.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Citirea raportului';
$ec_lang['lpn_guide_en_read_def']='<p>Alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Energie pompe</strong>. Raportul integrează puterea fiecărei pompe pe ultima simulare pe perioadă extinsă, deci are nevoie de o <strong>Durată totală de rulare</strong> mai mare decât 0 și de un calcul. Pentru fiecare pompă listează <strong>% din rulare</strong>, Efic., <strong>kW med.</strong>, <strong>kW de vârf</strong>, kWh și <strong>Cost</strong>. <strong>kW med.</strong> este media cât timp pompa a funcționat, nu pe perioadele de repaus. Sub tabel se află <strong>Energie consumată</strong>, <strong>Costul energiei</strong>, <strong>Consum de putere de vârf</strong>, <strong>Costul de vârf de sarcină</strong> și <strong>Cost total</strong>. O rețea fără pompe nu are nimic de raportat.</p>';
$ec_lang['lpn_guide_en_set_term']='Ce stabilește numerele';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Setări</strong>, <strong>Energie</strong> conține <strong>Eficiența pompei (procent)</strong>, folosită pentru fiecare pompă fără curbă de eficiență, <strong>Prețul energiei</strong> pentru un kilowatt-oră, un <strong>Model de preț</strong> care înmulțește prețul la fiecare pas al modelului, <strong>Tariful de vârf de sarcină</strong> pe kW și un text <strong>Monedă</strong> care este tipărit lângă costuri și nu convertește costurile. O pompă își poate avea propriul preț, propriul model de preț și propria curbă de eficiență în <strong>Proprietăți</strong>. Prețurile, modelul, tariful de vârf de sarcină, <strong>Eficiența pompei (procent)</strong> și valorile proprii ale unei pompe sunt în categoria <strong>Cost energie</strong>, deci un scenariu le poate înlocui. Când nu este indicat niciun preț sau prețul este zero, fiecare cost este zero, iar raportul spune acest lucru. Aplicația nu sugerează niciun preț.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Deschideți exemplul Net1, care are o durată totală de rulare de 24:00, și calculați. Alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Energie pompe</strong>. Pompa L9 funcționează 65,71% din rulare la o eficiență de 75% și consumă în medie 96,22 kW, 96,71 kW la vârf și 1518 kWh. Nu este indicat niciun preț, deci costul este 0, iar raportul spune acest lucru. Introduceți 0,12 pentru <strong>Prețul energiei</strong> în <strong>Setări</strong>, <strong>Energie</strong>, și calculați din nou: costul lui L9 este 182, <strong>Cost total</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Ce este graficul';
$ec_lang['lpn_guide_ct_what_def']='<p>Alegeți <strong>Apă</strong>, <strong>Grafice</strong>, <strong>Contur</strong>. Rândul bifează <strong>Afișează graficul</strong> în scenariul deschis și deschide caseta; graficul este desenat cu <strong>Umplere</strong> și curbele de nivel așa cum le are setate caseta, ceea ce pentru un proiect nou înseamnă o umplere netedă cu curbe etichetate. Graficul răspândește culorile nodurilor de-a lungul conductelor și, lângă ele, până la un multiplu stabilit al lungimii mediane a conductelor, estompându-se pe partea exterioară. Proprietatea lui este cea aleasă în <strong>Colorează nodurile după</strong>, în <strong>Setări</strong>, <strong>Vizualizare</strong>, <strong>Culori noduri</strong>; cu <strong>Fără culoare</strong> nu este nimic de trasat, iar caseta spune acest lucru. Nu colorează peste pompe, vane sau legături închise. Linia de sub cheia culorilor spune câte noduri și conducte folosește graficul, raza de lângă conducte și intervalul curbelor. Cu prea puține noduri, spune acest lucru.</p>';
$ec_lang['lpn_guide_ct_box_term']='Caseta';
$ec_lang['lpn_guide_ct_box_def']='<p>Prima linie a casetei spune Folosește setările „<strong>Culori noduri</strong>” ale proiectului, iar <strong>Culori noduri</strong> este o legătură care deschide <strong>Setări</strong> la <strong>Vizualizare</strong>, <strong>Culori noduri</strong>. Graficul răspândește proprietatea nodurilor aleasă în <strong>Colorează nodurile după</strong>, în <strong>Schemă de culori</strong>, ambele de acolo; caseta nu are o proprietate sau o schemă proprie, iar o schimbare în <strong>Setări</strong> se vede imediat în grafic. Cu <strong>Fără culoare</strong> ales, o a doua linie spune că nu este nimic de trasat, nu se desenează nimic, iar graficul revine când este aleasă din nou o proprietate. <strong>Afișează graficul</strong> desenează sau ascunde graficul și nu schimbă nimic altceva: când este debifat, <strong>Umplere</strong>, <strong>Curbe de nivel</strong>, <strong>Etichete</strong> și celelalte setări își păstrează valorile și nu au niciun efect, iar când este bifat acționează așa cum sunt setate; culorile nodurilor rămân în ambele cazuri. Caseta conține <strong>Umplere</strong> (<strong>Niciuna</strong>, <strong>Neted</strong> sau <strong>Benzi</strong>, care vopsește fiecare clasă într-o culoare uniformă), <strong>Opacitatea umplerii</strong>, <strong>Zonă tampon (× lungimea mediană a conductelor)</strong> și <strong>Curbe de nivel</strong>, cu <strong>Interval</strong> și <strong>Etichete</strong> ale lor. Într-un proiect așezat pe Pământ, caseta poate lua și terenul dintre noduri din Mapbox DEM, după ce vizitatorul este de acord să trimită numerele de dale ale zonei rețelei. Aceste setări sunt salvate cu proiectul și pot fi înlocuite de un scenariu. Graficul schimbă doar afișarea, nu rețeaua.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Deschideți exemplul Net1, alegeți <strong>Setări</strong>, <strong>Vizualizare</strong>, <strong>Culori noduri</strong>, iar la <strong>Colorează nodurile după</strong> alegeți <strong>Presiune</strong>. Apoi alegeți <strong>Apă</strong>, <strong>Grafice</strong>, <strong>Contur</strong>. Graficul de contur arată presiunea, iar linia de sub cheia culorilor spune 9 noduri, 11 conducte, o rază de 2,5 ori lungimea mediană a conductelor lângă ele și curbe la fiecare 5 psi. Pompa, Legătura 9, nu este una dintre cele 11 conducte. Nodurile își păstrează culorile după ce <strong>Afișează graficul</strong> este debifat, iar <strong>Umplere</strong> și curbele de nivel își păstrează setările pentru când este bifat din nou.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Ce conține raportul';
$ec_lang['lpn_guide_rr_what_def']='<p>Alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Rulare</strong>. <strong>Rulare: raport</strong> este raportul tipărit al unei rulări, în aranjamentul și cu formulările raportului EPANET. Rândul este gri până când rețeaua a fost rulată. Oricare dintre rezolvitoare îl scrie, pentru un singur moment sau pentru o simulare pe perioadă extinsă, iar antetul lui indică rezolvitorul folosit. Începe cu acel antet și numele rețelei, apoi numără joncțiunile, rezervoarele, bazinele, conductele, pompele și vanele, apoi indică opțiunile de analiză și apoi listează starea hidraulică a rulării cu avertismentele ei. Butonul Copiază copiază textul.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Deschideți exemplul Net1, care a fost deja calculat, și alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Rulare</strong>. Rezumatul numără 9 joncțiuni, 1 rezervor, 1 bazin, 12 conducte, 1 pompă și 0 vane. Formula pierderii de sarcină este Hazen-Williams, pasul de timp hidraulic este 1,00 hrs, iar durata totală este 24,00 hrs.</p>';
$ec_lang['lpn_guide_st_what_term']='Ce este listat';
$ec_lang['lpn_guide_st_what_def']='<p>Alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Modificări de stare</strong>. Fiecare rând dă momentul unei schimbări și schimbarea: o pompă, o vană sau o conductă acum deschisă sau acum închisă, sau un bazin care se umple, se golește, este plin sau este gol. Este listat și un pas de timp care nu a convergit complet. Lista este în ordinea timpului și conține doar schimbări, nu fiecare pas. Este citită din aceeași rulare pe perioadă extinsă ca panoul <strong>Tabele</strong> și <strong>Raportul complet</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Deschideți exemplul Net1 și alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Modificări de stare</strong>. Bazinul N2 se umple acum la 1:00, se golește la 11:00, se umple la 16:00 și se golește la 22:00. Pompa L9 este acum închisă la 10:00, acum deschisă la 15:00 și acum închisă la 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Complet</strong>. Tabelul are un rând pentru fiecare nod și legătură la fiecare pas de timp de raportare, în unitățile panoului <strong>Tabele</strong>. Coloanele lui sunt <strong>Tip</strong>, <strong>ID</strong>, <strong>Cerință</strong>, <strong>Sarcină</strong>, <strong>Presiune</strong>, <strong>Concentrație de clor</strong>, <strong>Debit</strong>, <strong>Viteză</strong>, <strong>Pierdere de sarcină</strong>, <strong>Sarcina pompei</strong> și <strong>Stare</strong>, iar o celulă este goală acolo unde elementul nu are acea mărime. Lista <strong>Pas de timp</strong> alege pasul afișat, iar <strong>Descarcă CSV</strong>, <strong>Copiază HTML</strong> și <strong>Tipărește raportul</strong> cuprind fiecare pas. Fără o simulare pe perioadă extinsă, tabelul arată soluția curentă la un singur moment.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Deschideți exemplul Net1 și alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Complet</strong>. Cele 24 de elemente sunt listate la 25 de pași de raportare, de la 0:00 la 24:00, adică 600 de rânduri. La 0:00, Joncțiunea 11 are o cerință de 150 gpm, o sarcină de 985,23 ft H2O și o presiune de 119,26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Ce compară raportul';
$ec_lang['lpn_guide_cal_what_def']='<p>Alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Calibrare</strong>. Lista <strong>Parametru</strong> alege ce măsoară fișierul: <strong>Cerință</strong>, <strong>Sarcină</strong>, <strong>Presiune</strong>, <strong>Concentrație de clor</strong>, <strong>Debit</strong> sau <strong>Viteză</strong>. Câte un fișier este păstrat pentru fiecare parametru, iar butonul <strong>Încarcă fișier de calibrare…</strong> deschide un selector de fișiere. Raportul are trei pagini. <strong>Statistici</strong> dă, pentru fiecare locație, numărul de observații, media observată, media calculată, eroarea medie și <strong>eroarea RMS</strong>, apoi un rând <strong>Rețea</strong> pentru toate locațiile împreună și corelația dintre medii. <strong>Grafic de corelație</strong> pune fiecare măsurătoare la valoarea ei observată pe orizontală și la valoarea ei calculată pe verticală, cu o linie diagonală unde cele două coincid. <strong>Comparații de medii</strong> desenează mediile observată și calculată ca o pereche de bare pentru fiecare locație.</p><p>Valoarea calculată este citită din rularea pe perioadă extinsă, iar o măsurătoare între doi pași de raportare este comparată cu valoarea interpolată între ei. O măsurătoare în afara momentelor raportate de rulare este omisă și numărată. Cu o soluție la un singur moment, fiecare măsurătoare este comparată cu acel singur rezultat, indiferent ce moment indică fișierul. Raportul se completează după ce rețeaua este calculată.</p>';
$ec_lang['lpn_guide_cal_file_term']='Fișierul de calibrare';
$ec_lang['lpn_guide_cal_file_def']='<p>Un fișier text cu un ID de locație, un moment și o valoare măsurată pe fiecare rând. Momentul este măsurat de la începutul simulării, în ore zecimale sau ore:minute. Un punct și virgulă începe un comentariu. Un rând cu doar un moment și o valoare aparține locației de deasupra. Valorile sunt citite în unitățile proiectului, iar raportul spune care este unitatea. O locație care nu este în rețea este listată, iar măsurătorile ei sunt numărate ca omise, un rând care nu poate fi citit este listat după numărul rândului, iar restul fișierului este folosit. Un fișier este păstrat în memorie pentru proiectul deschis și doar pentru această încărcare a paginii. Nu este salvat cu proiectul și nici pe acest dispozitiv. Când graficul <strong>Serii de timp</strong> arată aceeași mărime, valorile măsurate sunt desenate pe el ca inele.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Deschideți exemplul Net1, calculați-l și alegeți <strong>Apă</strong>, <strong>Rapoarte</strong>, <strong>Calibrare</strong>. Cu <strong>Presiune</strong> aleasă, încărcați un fișier care dă Joncțiunea 11 ca 118,5 psi la 0:00 și 121,0 psi la 12:00, Joncțiunea 31 ca 110,2 psi la 6:00 și 108,7 psi la 18:00 și Joncțiunea 99 ca 50 psi la 0:00, urmate de un rând care nu este date. Raportul spune că fișierul are 5 măsurători în 3 locații, numește Joncțiunea 99 ca nefiind în rețea, cu 1 măsurătoare omisă, și listează rândul ilizibil. <strong>Statistici</strong> arată Joncțiunea 11 cu 2 observații, o medie observată de 119,75 psi, o medie calculată de 116,53 psi, o eroare medie de 3,98 și o <strong>eroare RMS</strong> de 5,12. Joncțiunea 31 are 109,45, 118,71, 9,26 și 9,79. Rândul <strong>Rețea</strong> are 4 observații, o eroare medie de 6,62 și o <strong>eroare RMS</strong> de 7,81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Folosirea manualului de utilizare';
$ec_lang['lpn_guide_keys_term']='Comenzi rapide ale manualului de utilizare';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Deschide manualul de utilizare la butonul barei de instrumente sau la rândul de meniu aflat sub cursor sau care are focalizarea. În alt loc, îl deschide cu câmpul de căutare selectat. Tasta nu îl deschide cât timp se tastează într-un câmp sau cât timp o întrebare este deschisă.</td></tr><tr><td>F1</td><td>Deschide manualul de utilizare la intrarea pentru caseta care are focalizarea.</td></tr><tr><td>Ctrl+K</td><td>Deschide manualul de utilizare cu câmpul de căutare selectat și cu orice text selectat, până la 80 de caractere, în el. Înlocuiește Ctrl+K al browserului, cu excepția cazului în care o întrebare este deschisă, când manualul de utilizare nu se deschide.</td></tr><tr><td>/</td><td>Selectează câmpul de căutare cât timp manualul de utilizare are focalizarea.</td></tr><tr><td>Esc</td><td>Cât timp manualul de utilizare are focalizarea, îl închide și readuce focalizarea unde era.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Căutarea, linkurile și ce este reținut';
$ec_lang['lpn_guide_use_def']='<p>Căutarea ignoră majusculele și diacriticele și listează rândurile și intrările care conțin textul tastat. Alegerea unui rând arată unde se află acel control. Nu rulează niciodată controlul. Pe un telefon, unde bara de instrumente este strânsă, un rând al barei de instrumente deschide rândul de meniu care face același lucru.</p><p>Adresa paginii urmează intrarea citită, ca în <code>Looped-Network.php#guide</code>, deci poate fi copiată ca link către acea intrare. Închiderea manualului de utilizare o șterge. Manualul de utilizare își amintește în acest browser dacă a fost deschis, poziția și dimensiunea lui și dacă lista lui de conținut este ascunsă. Pe un telefon lista de conținut pornește ascunsă.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='De asemenea în {menu}';
$ec_lang['lpn_guide_how_popup']='Proprietăți se deschide când selectați un element sau un Text.';
$ec_lang['lpn_guide_not_shown']='Acest control nu este pe ecran în acest moment.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Tabele';
$ec_lang['lpn_hotkeys_map_heading']='Hartă';
$ec_lang['lpn_hotkeys_map_term']='Comenzi rapide de la tastatură pentru hartă';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 sau Esc</td><td>Selectare.</td></tr><tr><td>2</td><td>Adaugă o joncțiune.</td></tr><tr><td>3</td><td>Adaugă un rezervor.</td></tr><tr><td>4</td><td>Adaugă un bazin.</td></tr><tr><td>5</td><td>Adaugă o conductă.</td></tr><tr><td>6</td><td>Adaugă o pompă.</td></tr><tr><td>7</td><td>Adaugă o vană.</td></tr><tr><td>8</td><td>Adaugă un abonat.</td></tr><tr><td>9</td><td>Adaugă text.</td></tr><tr><td>Delete</td><td>Șterge selecția.</td></tr><tr><td>Ctrl+Z</td><td>Anulează ultima modificare.</td></tr><tr><td>+ sau =</td><td>Mărire.</td></tr><tr><td>-</td><td>Micșorare.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Zoom fereastră</strong>: trageți un dreptunghi pe hartă pentru a mări acea zonă.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Meniuri';
$ec_lang['lpn_hotkeys_menu_term']='Comenzi rapide de la tastatură pentru meniuri';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+literă</td><td>Deschide meniul cu acea literă, apoi apăsați litera unui rând pentru a-l alege. Literele se văd cât folosiți tastatura. Pe Mac, folosiți Ctrl+Option.</td></tr><tr><td>F10</td><td>Mergeți la bara de meniuri.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Captură de ecran';
$ec_lang['lpn_hotkeys_snip_term']='Comenzi rapide de la tastatură pentru captura de ecran';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Decupare, cât timp <strong>Captura de ecran</strong> este deschisă.</td></tr><tr><td>E</td><td>Radieră, în vizualizarea de adnotare.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Anulare</strong> și refacere, în vizualizarea de adnotare.</td></tr><tr><td>Esc</td><td><strong>Anulează</strong> o decupare sau părăsește radiera. În vizualizarea de adnotare, o închide când nu este desenat nimic.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Ceva nu este în regulă aici?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Ascuns';
$ec_lang['lpn_msglog_unhide']='Arată';
$ec_lang['lpn_status_hidden_tip']='Arată din nou pe hartă mesajul ascuns.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Raportați o eroare de pe această pagină. Se deschide o casetă în care puteți alege problema, adăuga un comentariu și introduce o adresă de e-mail dacă doriți un răspuns. Toate câmpurile sunt opționale, iar nimic nu se trimite până când apăsați Trimite.';
$ec_lang['lpn_wrong_thanks']='Mulțumim. Raportul dvs. a fost primit.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Mesaje predefinite (opțional). Nu se trimite nimic până când apăsați Trimite.';
$ec_lang['lpn_fb_pick_numbers']='Numerele par greșite';
$ec_lang['lpn_fb_pick_broken']='Ceva nu a funcționat';
$ec_lang['lpn_fb_pick_wording']='Formularea sau traducerea este greșită';
$ec_lang['lpn_fb_pick_confusing']='Aceasta este neclară';
$ec_lang['lpn_fb_comment']='Comentarii (opțional)';
$ec_lang['lpn_fb_email']='E-mail (opțional, doar dacă doriți un răspuns)';
$ec_lang['lpn_fb_sends']='Ce se trimite: numele acestei pagini, limba, versiunea site-ului, codul mesajului de pe hartă, dacă există unul, și ceea ce ați ales sau ați scris. Niciodată desenul sau rețeaua. Adresa de e-mail este folosită numai pentru a vă răspunde.';
$ec_lang['lpn_fb_send']='Trimite';
$ec_lang['lpn_fb_sending']='Se trimite…';
$ec_lang['lpn_fb_failed']='Mesajul nu a ajuns la noi. Ce ați scris este încă aici, deci puteți încerca din nou.';
$ec_lang['lpn_fb_bad_email']='Această adresă de e-mail nu pare corectă. Corectați-o sau lăsați câmpul gol.';
$ec_lang['lpn_fb_busy']='Au sosit prea multe mesaje în ultimele minute. Ce ați scris este încă aici, deci puteți încerca din nou mai târziu.';
$ec_lang['lpn_status_example_opened']='{name} a fost deschis ca o copie. Salvați-o cu Fișier, Salvare ca.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Această pagină nu a putut determina dimensiunea zonei de desenare, așa că harta arată ultima vizualizare pe care a putut să o calculeze. Redimensionarea ferestrei o face să încerce din nou. Dacă acest lucru continuă, o extensie de browser care blochează măsurătorile paginii este cauza obișnuită.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, scenarii și comenzi, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Patru scenarii sub Bază, ziua medie: Zi maximă (multiplicator de cerință 1,5) și Oră de vârf (2,25), fiecare cu un scenariu copil pentru avarie de conductă principală. Un exemplu EPANET fictiv, cu clor, un rezervor, un bazin, o pompă și două controale bazate pe reguli. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, scenarii și comenzi, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Patru scenarii sub Bază, ziua medie: Zi maximă (multiplicator de cerință 1,5) și Oră de vârf (2,25), fiecare cu un scenariu copil pentru avarie de conductă principală. Un exemplu EPANET fictiv, cu clor, un rezervor, un bazin, o pompă și două controale bazate pe reguli. Litri pe secundă, cu metri și milimetri.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='Un exemplu EPANET de la Branford, Connecticut, convertit din galoane pe minut, picioare și inci: 35 de joncțiuni și un bazin, fără rezervor, fără pompă și fără vane, pe aproximativ 2 km pe 4 km. Fluorura, o substanță nereactivă, intră dintr-o singură sursă. Litri pe secundă, cu metri și milimetri.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='Un exemplu EPANET de la Branford, Connecticut: 35 de joncțiuni și un bazin, fără rezervor, fără pompă și fără vane, pe aproximativ 1 milă pe 2 mile. Fluorura, o substanță nereactivă, intră dintr-o singură sursă. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='Un exemplu EPANET de la Novato, California, convertit din galoane pe minut, picioare și inci, cu harta lumii în spate: 92 de joncțiuni, 3 bazine și 2 rezervoare, fără vane, cu latura de aproximativ 8 km. O simulare pe perioadă extinsă de 24 de ore, cu o urmărire sursă de la Lac. Litri pe secundă, cu metri și milimetri.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='Un exemplu EPANET de la Novato, California, cu harta lumii în spate: 92 de joncțiuni, 3 bazine și 2 rezervoare, fără vane, cu latura de aproximativ 5 mile. O simulare pe perioadă extinsă de 24 de ore, cu o urmărire sursă de la Lac. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Imagine de fundal, negeoreferențiată. 17 joncțiuni, 1 rezervor și 1 pompă. Un amplasament comercial rezolvat pentru debitul de incendiu pe lângă cerința zilei maxime, la un moment dat, desenat peste un plan de amplasament. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_tool_undo']='Anulare';
$ec_lang['lpn_confirm_example']='Aceasta adaugă exemplul la rețeaua pe care o aveți deja. Continuați?';
$ec_lang['lpn_field_diameter']='Diametru';
$ec_lang['lpn_demand_tip']='Debite preluate din rețea în acest nod. Introduceți un număr negativ pentru debitul introdus în rețea aici.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Valori care înseamnă acum {unit} ({n}). Nimic nu a fost rescris.';
$ec_lang['lpn_status_converted']='Valori rescrise în {unit} ({n}).';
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
$ec_lang['lpn_units_length']='Lungime';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Coordonate pe hartă';
$ec_lang['lpn_units_mapcoords_deg']='grade';
$ec_lang['lpn_units_usft']='ft topografic SUA';
$ec_lang['lpn_units_elevhead']='Cotă și sarcină';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Gradient de pierdere de sarcină';
$ec_lang['lpn_result_gradient_tip']='Pierderea de sarcină împărțită la lungimea conductei. Folosiți-o pentru a compara conducte de lungimi diferite față de o singură limită de proiectare.';
$ec_lang['lpn_result_water_age']='Vechimea apei';
$ec_lang['lpn_result_water_age_tip']='Timpul petrecut în sistem de apa care ajunge în acest punct. Unde se întâlnesc debite, numărul este media vârstelor sosite, ponderată cu debitul. Într-un bazin este vârsta medie a apei reținute, deci un bazin cu reînnoire lentă conține de obicei cea mai veche apă dintr-o rețea. Nu există o limită de reglementare cu care să fie comparat, deci evaluați-l în raport cu condițiile din sistemul modelat.';
$ec_lang['lpn_result_source_share']='Pondere din sursă';
$ec_lang['lpn_result_source_share_tip']='Ponderea apei care ajunge în acest punct și provine din nodul de urmărire. Aceasta este ceea ce raportează analiza Urmărire sursă.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Vechimea medie a apei';
$ec_lang['lpn_result_avg_source_share']='Ponderea medie din sursă';
$ec_lang['lpn_result_avg_concentration']='Concentrația medie';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Factor de frecare';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Rata de reacție';
$ec_lang['lpn_result_status']='Stare';
$ec_lang['lpn_result_status_open']='Deschis';
$ec_lang['lpn_result_status_closed']='Închis';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Energia potențială a apei în acest nod, scrisă ca înălțime a coloanei de apă. Este o înălțime absolută, în timp ce presiunea este o măsurătoare manometrică.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Adâncime';
$ec_lang['lpn_result_depth_tip']='Adâncimea apei din bazin la momentul afișat, măsurată în sus de la fundul bazinului: sarcina minus cota bazinului.';
$ec_lang['lpn_result_tank_volume']='Volum disponibil';
$ec_lang['lpn_result_tank_volume_tip']='Volumul de apă de deasupra adâncimii minime a apei, deci este zero la acea adâncime. Volumul bazinului în EPANET include și apa de sub adâncimea minimă, care contează în continuare la amestec și la vârsta apei, de aceea cota bazinului rămâne la fundul bazinului.';
$ec_lang['lpn_result_pressure']='Presiune';
$ec_lang['lpn_result_flow']='Debit';
$ec_lang['lpn_result_velocity']='Viteză';
$ec_lang['lpn_result_headloss']='Pierdere de sarcină';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Resetează doar setările acestui proiect. Desenul și celelalte proiecte nu sunt modificate. Pentru a reutiliza un set de setări, salvați un fișier de proiect care conține numai setări.';
$ec_lang['lpn_reset_all_tip']='Șterge fiecare proiect, fiecare imagine de fundal, fiecare setare și alegerile dvs. de unități, apoi reîncarcă pagina exact așa cum o vede un vizitator nou. Aceasta este singura resetare care șterge totul.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Acest calculator stochează unitățile și valorile proiectului așa cum au fost introduse, dar anterior convertea numerele în SI pentru stocare. Acest proiect a fost salvat înainte de această schimbare, deci numerele lui au fost stocate în SI. Le convertiți o ultimă dată la unitățile curente? Pentru a vă ajuta să judecați, iată câteva diametre care ar fi convertite, cu valorile lor înainte și după:';
$ec_lang['lpn_v2_restore_yes']='Conversie';
$ec_lang['lpn_v2_restore_never']='Nu. Nu mai întrebați niciodată.';
$ec_lang['lpn_v2_restore_no']='Închide, ca să verific mai întâi unitățile curente';
$ec_lang['lpn_storage_too_new']='Acest proiect a fost salvat de o versiune mai nouă a paginii, deci nu poate fi deschis aici.';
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
$ec_lang['lpn_tool_file']='Fișier';
$ec_lang['lpn_menu_edit']='Editare';
$ec_lang['lpn_menu_insert']='Inserare';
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
$ec_lang['lpn_menu_map']='Hartă';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Afișează harta stradală';
$ec_lang['lpn_basemap_satellite_show']='Afișează imagini din satelit';
$ec_lang['lpn_basemap_topo_show']='Arată harta topografică';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='georeferențiat';
$ec_lang['lpn_xymap']='local';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Convertește ca…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Copie a {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Convertește ca';
$ec_lang['lpn_convas_coordsys_tip']='Sistemul de coordonate în care este convertită copia. Când diferă de cel al acestui proiect, urmează doi pași de amplasare. Un proiect care își cunoaște deja locul deschide ambii pași deja completați, astfel încât îi puteți accepta ca atare sau puteți face modificări.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Actual: {crs}';
$ec_lang['lpn_convas_epsg']='Sistem de coordonate EPSG';
$ec_lang['lpn_convas_epsg_tip']='Alegeți un sistem de coordonate din registrul EPSG. WGS 84 (EPSG:4326), latitudine și longitudine, este alegerea sugerată. WGS 84 / Pseudo-Mercator (EPSG:3857), numit în mod obișnuit Web Mercator, dă x și y în metri, iar distanțele sale pe hartă depășesc distanțele pe teren la distanță de ecuator. Lungimile conductelor sunt calculate ca distanțe pe teren în oricare dintre sisteme.';
$ec_lang['lpn_convas_unnamed']='Georeferențiere nedenumită (locală)';
$ec_lang['lpn_convas_unnamed_tip']='Coordonate locale în unitatea de lungime, cu harta lumii atașată.';
$ec_lang['lpn_convas_none_tip']='Coordonate locale în unitatea de lungime, fără hartă a lumii deocamdată.';
$ec_lang['lpn_convas_units_tip']='Unitățile în care este convertită copia.';
$ec_lang['lpn_convas_round']='Rotunjește valorile convertite';
$ec_lang['lpn_convas_round_tip']='Rotunjește doar numerele pe care le rescrie această conversie, la cel mai apropiat pas ales de dvs. Valorile a căror unitate nu se schimbă rămân neschimbate.';
$ec_lang['lpn_convas_round_none']='Fără rotunjire';
$ec_lang['lpn_convas_round_flow']='Cerință și debit';
$ec_lang['lpn_convas_label_col']='Sufix';
$ec_lang['lpn_convas_label_tip']='Text adăugat după această valoare pe etichetele hărții copiei, cum ar fi „ mm” sau „ gpm”. Precompletat din unitatea aleasă mai sus; ștergeți-l pentru niciun sufix.';
$ec_lang['lpn_convas_oneway']='Convertirea înapoi este o a doua conversie, nu o anulare. Un număr convertit și convertit înapoi poate să nu revină exact așa cum a fost tastat.';
$ec_lang['lpn_convas_ok']='Convertește';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} este unul dintre puținele sisteme de coordonate listate fără informații de proiecție utilizabile, deci nu poate fi folosit ca țintă sau sursă a conversiei. Nimic nu a fost convertit.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='Copia convertită este {name}. Proiectul original este neschimbat.';
$ec_lang['lpn_convas_cancelled']='Nimic nu a fost convertit. Copia este închisă, iar proiectul original este neschimbat.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Copiază acest proiect într-o filă nouă și convertește copia în sistemul de coordonate și unitățile alese de dvs. Când sistemul de coordonate se schimbă, un asistent vă ghidează mai întâi prin mărirea aproximativă a hărții din spatele rețelei, apoi prin scalarea și rotirea mai precisă a rețelei pe hartă. Acest proiect rămâne exact așa cum este. Pentru a georeferenția fără a converti nimic, folosiți în schimb Hartă, Harta lumii, Atașează.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Acest proiect este deja georeferențiat, deci rețeaua se află deja pe hartă și nimic nu a fost mutat. Verificați că se află în locul corect, apoi apăsați butonul Plasează modelul aici și butonul Păstrează acest amplasament.';
$ec_lang['lpn_georef_intro']='Plasarea modelului se face în doi pași. Pasul 1 este aproximativ: modelul rămâne fix pe ecran în timp ce deplasați și măriți harta din spatele lui, până când amplasamentul se află sub model la o scară aproximativ potrivită. Acest pas nu are rotație. Pasul 2 este precis: trageți, redimensionați și rotiți modelul însuși. Proiectul pornește pe o hartă a întregii lumi, deci găsiți mai întâi locația, apoi apăsați butonul Plasează modelul aici.';
$ec_lang['lpn_georef_adjust']='Modelul este acum atașat la hartă, deci se mișcă odată cu harta. Trageți modelul pentru a-l muta, trageți un colț pentru a-l redimensiona sau trageți mânerul rotund de deasupra modelului pentru a-l roti. Sau introduceți mai jos distanța pe teren și unghiul de rotație.';
$ec_lang['lpn_georef_step1']='Pasul 1 din 2 — rapid';
$ec_lang['lpn_georef_step2']='Pasul 2 din 2 — precis';
$ec_lang['lpn_georef_step1_hint']='Proiectul rămâne fix pe ecran. Deplasați și măriți harta de dedesubt până când harta arată aproximativ locația potrivită la o scară aproximativ potrivită, apoi apăsați butonul Plasează modelul aici.';
$ec_lang['lpn_georef_detach']='Ridică-l din nou';
$ec_lang['lpn_georef_size_prompt']='Care este lățimea aproximativă a proiectului, de la est la vest?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Înlănțuiți joncțiuni și conducte: specificați un punct pe hartă pentru a adăuga o joncțiune, apoi specificați fiecare punct următor pentru a adăuga o conductă și o joncțiune. Specificați un nod existent pentru a continua de la el. Apăsați Escape pentru a încheia lanțul.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Figură';
$ec_lang['lpn_tool_add_shape_tip']='Desenați pe hartă un punct, o polilinie sau un poligon. O Figură este o adnotare și nu face parte din rețea. Specificați fiecare punct, apoi specificați din nou ultimul punct, apăsați Enter sau faceți clic dreapta pentru a termina. Specificați din nou primul punct pentru a închide Figura într-un poligon.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Selectare de zonă cu fereastră, lasou sau poligon.';
$ec_lang['lpn_area_selected']='{n} selectate.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Nu s-a găsit nimic în acea zonă.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Adăugați și eliminați vârfurile conductelor. Specificați un punct pe o conductă pentru a adăuga un vârf, selectați un vârf pentru a-l elimina și trageți un vârf pentru a-l muta. Un vârf modifică lungimea automată, dar nu adaugă și nu modifică pierderile locale (minore).';
$ec_lang['lpn_tool_undo_tip']='Lungimea istoricului de anulare = 20 de acțiuni';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Încadrează întreaga rețea în fereastra hărții. Pentru a mări în schimb la un dreptunghi pe care îl trageți, apăsați W sau selectați triunghiul mic din colțul butonului Încadrează tot de pe bara de instrumente. Vedeți și comenzile de zoom ale hărții din dreapta sus.';
$ec_lang['lpn_tool_zoom_selection_tip']='Mărește sau micșorează harta astfel încât elementele selectate să umple fereastra hărții. Selectați mai întâi unul sau mai multe elemente.';
$ec_lang['lpn_tool_zoom_window_tip']='Specificați colțurile sau trageți un dreptunghi. Apăsați din nou pentru Încadrează tot.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Găsire și înlocuire simplă sau complexă';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Legenda barei de instrumente';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Vizibilitate';
$ec_lang['lpn_color_legend_open_tip']='Apăsați pentru a deschide setările de colorare și a modifica aceste culori.';
$ec_lang['lpn_color_node_field']='Colorează nodurile după';
$ec_lang['lpn_color_link_field']='Colorează conductele după';
$ec_lang['lpn_color_ramp_sequential']='Secvențială';
$ec_lang['lpn_color_ramp_diverging']='Divergentă';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Numărul de benzi';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Distribuția benzilor';
$ec_lang['lpn_color_ranges_note']='Limitele de mai jos sunt fixe odată stabilite; ele nu urmăresc rezultatele pe măsură ce acestea se schimbă. Alegerea unei metode de clasificare a datelor de mai sus stabilește limitele din starea actuală a sistemului. Dacă schimbați manual orice valoare, metoda de mai sus devine Manuală.';
$ec_lang['lpn_color_criterion_note']='Această metodă își ia limitele dintr-un standard de proiectare, deci numărul de culori este fix cât timp această metodă este aleasă.';
$ec_lang['lpn_color_break_number']='O limită trebuie să fie un număr. Harta rămâne neschimbată.';
$ec_lang['lpn_color_break_order']='Fiecare limită trebuie să fie mai mare decât cea dinaintea ei. Harta rămâne neschimbată.';
$ec_lang['lpn_color_break_count']='Trebuie să existe o limită mai puțin decât numărul de culori. Harta rămâne neschimbată.';
$ec_lang['lpn_color_ramp_qualitative']='Calitativă';
$ec_lang['lpn_color_ramp_rainbow']='Curcubeu';
$ec_lang['lpn_color_ramp_rainbow_eg']='ca în EPANET';
$ec_lang['lpn_color_example_material']='Material';
$ec_lang['lpn_color_ramp_ylgnbu']='Galben spre albastru';
$ec_lang['lpn_color_ramp_rdylbu']='Roșu spre albastru, prin galben';
$ec_lang['lpn_georef_drop']='Plasează modelul aici';
$ec_lang['lpn_georef_finish']='Păstrează acest amplasament';
$ec_lang['lpn_georef_scale']='Distanța pe teren per unitate de desen';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Calculat automat. Editați pentru a schimba. Introduceți 1 pentru a folosi coordonatele fișierului neschimbate ca distanță pe teren, de exemplu pentru un fișier fără sistem de coordonate.';
$ec_lang['lpn_georef_rotation']='Rotire în sens antiorar (grade)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Rotația în sens antiorar a întregului model, pentru a-l alinia cu noul sistem de coordonate.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Plasați modelul în acest loc pe hartă? Elementele pot fi trase în continuare pe rând după aceea. Continuarea convertește toate coordonatele deodată. Pentru a recăpăta coordonatele vechi, închideți acest proiect fără să îl salvați și deschideți proiectul original.';
$ec_lang['lpn_georef_done']='Acesta este acum un proiect lat/lon. Trageți orice element pentru a-l apropia de locul unde se află cu adevărat.';
$ec_lang['lpn_georef_backdrop_unrotated']='Imaginea de fundal a fost mutată și redimensionată odată cu modelul, dar nu a putut fi rotită. Folosiți Hartă, Imagine de fundal, Mutare pentru a o alinia.';
$ec_lang['lpn_georef_empty']='Acel fișier nu are nicio rețea în el, deci nu este nimic de plasat.';
$ec_lang['lpn_georef_unavailable']='Instrumentul de plasare nu s-a încărcat. Reîncărcați pagina și încercați din nou.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Terminați conversia cu butonul „Păstrează acest amplasament” sau apăsați Anulare, înainte de a schimba proiectele. Plasarea se aplică numai acestui proiect.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Finalizați plasarea cu butonul "Păstrează acest amplasament" sau apăsați Anulare, înainte de a salva. Proiectul este încă în curs de plasare, deci ceea ce este pe ecran nu este încă ceea ce s-ar scrie în fișier.';
$ec_lang['lpn_goto_menu']='Mergi la o latitudine și o longitudine…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Latitudine și longitudine, în această ordine';
$ec_lang['lpn_goto_bad']='Aceasta nu este o latitudine și o longitudine. Încercați 38 -122, cu un spațiu între ele.';
$ec_lang['lpn_georef_goto']='Mergi la…';
$ec_lang['lpn_georef_twopt']='Folosește două puncte cunoscute';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Plasați modelul exact atunci când latitudinea și longitudinea reale a două puncte de pe desen sunt cunoscute. Specificați unul dintre ele, introduceți latitudinea și longitudinea sa, apoi faceți la fel pentru un al doilea punct. Poziția, scara și rotația sunt calculate din aceste două puncte. Apăsați din nou pentru a anula sau apăsați Esc.';
$ec_lang['lpn_georef_twopt_pick1']='Specificați un punct pe desenul dvs. a cărui latitudine și longitudine le cunoașteți.';
$ec_lang['lpn_georef_twopt_pick2']='Acum specificați un al doilea punct cunoscut, cât mai departe posibil de primul.';
$ec_lang['lpn_georef_twopt_same']='Acesta este punctul pe care l-ați ales primul. Alegeți unul diferit.';
$ec_lang['lpn_georef_twopt_done']='Modelul este acum plasat pe cele două puncte pe care le-ați dat. Verificați-l, apoi apăsați butonul Păstrează acest amplasament.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Panou inferior';
$ec_lang['lpn_pane_toggle_tip']='Afișează sau ascunde panoul de sub hartă. Conține un tabel pentru fiecare tip de element și grafice.';
$ec_lang['lpn_pane_resize']='Trageți pentru a face panoul mai înalt sau mai scund';
$ec_lang['lpn_pane_tab_junctions']='Joncțiuni';
$ec_lang['lpn_pane_tab_reservoirs']='Rezervoare';
$ec_lang['lpn_pane_tab_tanks']='Bazine';
$ec_lang['lpn_pane_tab_pipes']='Conducte';
$ec_lang['lpn_pane_tab_pumps']='Pompe';
$ec_lang['lpn_pane_tab_valves']='Vane';
$ec_lang['lpn_pane_tab_tip']='Editați elementele ca într-un tabel de tip foaie de calcul. Coloanele de rezultate nu pot fi editate. Vedeți Ajutor, Note pentru comenzile rapide de la tastatură.';
$ec_lang['lpn_pane_popout']='Deschide într-o casetă';
$ec_lang['lpn_pane_none']='Această rețea nu are încă niciunul dintre acestea.';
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
$ec_lang['lpn_pane_text_attached']='Atașat';
$ec_lang['lpn_pane_not_used']='Nefolosit';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Filtrat după {q}. Se afișează {n} din {all}.';
$ec_lang['lpn_pane_filter_clear']='Afișează tot';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Rânduri care nu se mai potrivesc: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Nimic din acest tabel nu corespunde filtrului.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Doar selecția. Se afișează {n} din {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Filtrat după {q} și doar selecția. Se afișează {n} din {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Niciunul dintre elementele selectate nu se află în acest tabel.';
$ec_lang['lpn_pane_sel_only']='Doar selecția';
$ec_lang['lpn_pane_sel_only_none']='Nu este selectat niciun element. Selectați mai întâi elemente pe hartă.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Afișează scenariile';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Numai valori specifice';
$ec_lang['lpn_pane_scn_cur_only']='Numai scenariul curent';
$ec_lang['lpn_pane_inactive_show']='Include topologia inactivă';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Se afișează {n} din {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Ștergeți valorile specifice ale scenariilor copil ({n} în total)?';
$ec_lang['lpn_ovm_child_tip']='Scenariile copil înlocuiesc această valoare ({n} în total). Faceți clic pentru a le șterge valorile specifice.';
$ec_lang['lpn_ovm_dot_clear']='Faceți clic pentru a o șterge.';
$ec_lang['lpn_ovm_dot_set']='Moștenită. Faceți clic pentru a o face valoare specifică în acest scenariu, păstrând valoarea afișată.';
$ec_lang['lpn_pane_clear_override']='Șterge valoarea specifică';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category}, alt.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Mărește și selectează';
$ec_lang['lpn_goto_on_map']='Arată pe hartă';
$ec_lang['lpn_pane_select_on_map']='Selectează pe hartă';
$ec_lang['lpn_pane_unselect_on_map']='Deselectează pe hartă';
$ec_lang['lpn_pane_print']='Tipărește tabelul';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Copiază cu titlurile coloanelor';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Export în {format}';
$ec_lang['lpn_export_table_current']='Curent';
$ec_lang['lpn_export_table_all']='Toate';
$ec_lang['lpn_export_table_go']='Exportă';
$ec_lang['lpn_export_table_scn_note']='Rezultatele sunt exportate numai pentru scenariul calculat ultima dată.';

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
$ec_lang['lpn_menu_project']='Apă';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Tot ce este specific modelării rețelelor de apă (cu excepția comenzilor de redare a animației)';
$ec_lang['lpn_tables_menu']='Tabele';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Schimbare tip';
$ec_lang['lpn_morph_tip']='Schimbați nodurile selectate în joncțiuni, rezervoare sau bazine, ori legăturile selectate în conducte, pompe sau vane. Fiecare își păstrează ID-ul, poziția, conexiunile și fiecare valoare pe care o are și noul tip. În Bază, elementul însuși este schimbat, iar dacă s-ar pierde vreo valoare, vi se cere mai întâi confirmarea. În orice alt scenariu, noul tip este o valoare specifică numai în acel scenariu, iar valorile pe care le are numai noul tip pornesc de la Setări, Elemente, Valori la creare.';
$ec_lang['lpn_morph_ok']='Schimbă';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Tipul unui nod poate fi schimbat doar în alt tip de nod, iar cel al unei legături doar în alt tip de legătură. Tip neschimbat: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Tipul acestui element în acest scenariu, stabilit prin Schimbare tip. Ștergeți valoarea specifică pentru a folosi tipul scenariului părinte.';
$ec_lang['lpn_change_type_lost']='Aceste valori se vor pierde:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Fiecare linie: ID: proprietatea și valoarea care s-ar pierde';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, în scenariul {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, în alternativa {alternative}';
$ec_lang['lpn_change_type_more']='Și încă {n}.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Acestea păstrează suprafața apei unde era. Sarcina unui rezervor este cota bazinului plus adâncimea apei din el, iar adâncimea apei dintr-un bazin este sarcina rezervorului minus cota lui:';
$ec_lang['lpn_change_type_meaning']='Aceste controale și reguli testează un nod care se schimbă și îl vor citi diferit: o joncțiune este testată după presiunea ei, iar un bazin sau un rezervor după nivelul apei.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Aceste valori sunt noi, stabilite ca la un element desenat nou:';
$ec_lang['lpn_change_type_no_curve']='{id}: Nicio curbă de sarcină a pompei, deci pompa nu adaugă sarcină până când este aleasă una, iar un export .inp o scrie ca o conductă';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, în scenariul {scenario}, devine {new}';
$ec_lang['lpn_change_type_customers']='Doar o conductă deservește abonați, deci acești abonați sunt conectați în schimb la nodul afișat între paranteze, unde cerința lor este deja aplicată. Rămân unde sunt desenați, iar cerința lor nu se schimbă:';
$ec_lang['lpn_change_type_setting']='Aceste controale și reguli dau sau testează setarea unei legături care se schimbă. O setare este o mărime diferită la o conductă, la o pompă și la o vană, deci o vor citi diferit:';
$ec_lang['lpn_change_type_rules']='Aceste linii de reguli denumesc o legătură după tipul ei și o vor denumi după noul ei tip:';
$ec_lang['lpn_tables_menu_tip']='Vizualizați și editați elementele în tabele, în panoul de jos.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Rulează simularea. Nu este necesar cât timp Recalculează automat este bifat la Setări, Calcul, Rezolvitor. Când este debifat, apare butonul Calculează în bara de instrumente.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Recalculează automat';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Dezactivați dacă recalcularea este prea lentă. Cât timp este activată, butonul Calculează este ascuns.';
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
$ec_lang['lpn_time_run_slow']='Calculul acestei rețele a durat {secs} s, iar Recalculează automat este bifat, deci rețeaua se calculează după fiecare modificare. Pentru a opri asta și a afișa butonul Calculează, debifați Recalculează automat la Setări, Calcul, Rezolvitor.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Ajutor';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Galerie de capturi de ecran';
$ec_lang['lpn_help_walkthroughs']='Tutoriale';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Ștergere rețea';
$ec_lang['lpn_confirm_delete_network']='Ștergeți fiecare nod, conductă și etichetă text din acest proiect? Imaginea de fundal, numele proiectului și setările dvs. sunt păstrate.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Găsire și înlocuire';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Copiază proprietățile';
$ec_lang['lpn_copy_props_done']='Proprietățile lui {id} au fost copiate.';
$ec_lang['lpn_copy_props_no_overrides']='Nicio valoare specifică de copiat.';
$ec_lang['lpn_copy_props_done_ov']='Valorile specifice ale lui {id} în acest scenariu au fost copiate.';
$ec_lang['lpn_paste_alt_created']='A fost creată pentru acest scenariu alternativa {name} din categoria {category}.';
$ec_lang['lpn_paste_props_menu']='Lipește proprietățile în selecție';
$ec_lang['lpn_paste_props_off_none']='Nu a fost copiat nimic. Faceți clic dreapta sau apăsați lung pe un element și alegeți Copiază proprietățile.';
$ec_lang['lpn_paste_props_off_select']='Selectați elementele în care lipiți, apoi alegeți Lipește proprietățile în selecție.';
$ec_lang['lpn_paste_props_off_kind']='Niciun element selectat nu poate primi proprietățile copiate.';
$ec_lang['lpn_tsb_menu']='Grafic de serii de timp';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Editare text';
$ec_lang['lpn_ctx_reset_position']='Resetare poziție';
$ec_lang['lpn_ctx_reset_position_off_tip']='Doar o etichetă sau un Text atașat care a fost tras din poziția sa proprie poate fi resetat.';
$ec_lang['lpn_tsb_off_tip']='Are nevoie de rezultate pe perioadă extinsă. Stabiliți o Durată totală de rulare în Setări, Calcul, Timp și calculați.';
$ec_lang['lpn_tsb_close']='Închide graficul';
$ec_lang['lpn_tsb_resize']='Trageți pentru a redimensiona';
$ec_lang['lpn_tsb_quantity']='Mărimea de reprezentat grafic';
$ec_lang['lpn_tsb_max']='Închideți un grafic înainte de a deschide altul. Cel mult {n} rămân deschise.';
$ec_lang['lpn_paste_done_one']='Proprietățile lui {id} au fost lipite în {to}. Valori schimbate: {n}.';
$ec_lang['lpn_paste_done_many']='Proprietățile lui {id} au fost lipite în {m} elemente. Valori schimbate: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Nelipite: {n} (cerința este o listă de categorii).';
$ec_lang['lpn_paste_skip_valve']='Nelipite: {n} (tipurile de vană diferă).';
$ec_lang['lpn_find_title']='Găsire și înlocuire';
$ec_lang['lpn_find_scope']='Ce se caută';
$ec_lang['lpn_find_scope_all']='Toate';
$ec_lang['lpn_find_scope_source']='Sursă';
$ec_lang['lpn_find_source_no_chemical']='Nicio substanță chimică nu este urmărită, deci niciun nod nu are o sursă.';
$ec_lang['lpn_find_property']='Proprietate';
$ec_lang['lpn_find_condition']='Condiție';
$ec_lang['lpn_find_value']='Valoare';
$ec_lang['lpn_find_btn']='Găsire';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Filtrează în tabelul curent';
$ec_lang['lpn_find_filter_tip']='Afișează doar rândurile care corespund câmpului Ce se caută de mai sus, în fiecare tabel căutat.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} din {all}';
$ec_lang['lpn_find_filter_summary']='Filtrat după {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Această interogare nu se aplică niciunui tabel.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='conține';
$ec_lang['lpn_find_op_equals']='egal cu';
$ec_lang['lpn_find_op_gt']='mai mare decât';
$ec_lang['lpn_find_op_lt']='mai mic decât';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='gol';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} găsite. Selectați unul pentru a merge la el.';
$ec_lang['lpn_find_shift_hint']='Shift+clic pentru a comuta: adaugă dacă elementul nu este în selecție, sau elimină dacă este deja în selecție.';
$ec_lang['lpn_find_none']='Nimic nu s-a potrivit.';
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
$ec_lang['lpn_find_op_top']='cele mai mari {n}';
$ec_lang['lpn_find_op_bottom']='cele mai mici {n}';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Introduceți ce se caută.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Conectivitate';
$ec_lang['lpn_find_prop_demand_desc']='Descrierea categoriei de cerință';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='fără legături la nod';
$ec_lang['lpn_find_op_conn_noopen']='fără legături deschise la nod';
$ec_lang['lpn_find_op_conn_nolinksource']='fără traseu de legături către o sursă';
$ec_lang['lpn_find_op_conn_noopensource']='fără traseu deschis către o sursă';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Fiecare nod este conectat.';
$ec_lang['lpn_find_conn_no_fixed']='Această rețea nu are niciun rezervor sau bazin, deci nu există nicio sursă de atins. Se pot căuta doar fără legături la nod și fără legături deschise la nod.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='Căutarea dată, ca interogare text. Modificarea interogării actualizează controalele de mai sus.';
$ec_lang['lpn_find_query_label']='Interogare';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Combinați condițiile cu ȘI, SAU și ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='ȘI';
$ec_lang['lpn_find_q_or']='SAU';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Comenzile nu pot exprima interogarea de mai jos, așa că sunt ascunse.';
$ec_lang['lpn_find_q_restore']='Folosește comenzile în schimb';
$ec_lang['lpn_replace_q_bad']='Această interogare nu poate fi înțeleasă, deci nu se poate schimba nimic. Corectați-o mai sus mai întâi.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(la caracterul {n})';
$ec_lang['lpn_find_q_err_empty']='Interogarea este goală, deci nu se va căuta nimic.';
$ec_lang['lpn_find_q_err_scope']='Nu există nimic numit {w} de căutat. Încercați una dintre: {list}';
$ec_lang['lpn_find_q_err_dot']='Puneți un punct între ce se caută și proprietatea sa, ca Junction.ID';
$ec_lang['lpn_find_q_err_prop']='Nu este o proprietate a {scope}: {w}. Încercați una dintre: {list}';
$ec_lang['lpn_find_q_err_op']='Nu este o condiție pentru {prop}: {w}. Încercați una dintre: {list}';
$ec_lang['lpn_find_q_err_value']='Această condiție are nevoie de o valoare după ea: {op}';
$ec_lang['lpn_find_q_err_quote']='Puneți ghilimele în jurul unei valori text: {w} nu este un număr.';
$ec_lang['lpn_find_q_err_quote_end']='Acest text între ghilimele nu are ghilimea de închidere.';
$ec_lang['lpn_find_q_err_close']='Această paranteză ( a fost deschisă și nu a fost niciodată închisă.';
$ec_lang['lpn_find_q_err_open']='Această paranteză ) nu închide nimic.';
$ec_lang['lpn_find_q_err_end']='Nu era așteptat nimic aici. Uniți două căutări cu {and} sau {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Modifică ce a fost găsit';
$ec_lang['lpn_replace_prop']='Proprietatea de modificat';
$ec_lang['lpn_replace_value']='Valoare nouă';
$ec_lang['lpn_replace_source']='Sursa valorii noi';
$ec_lang['lpn_replace_asked']='Cote solicitate pentru noduri ({n}). Rezultatele apar când sunt primite.';
$ec_lang['lpn_replace_btn']='Înlocuiește';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Modificați elementele ({n})?';
$ec_lang['lpn_replace_apply']='Modifică-le';
$ec_lang['lpn_replace_done']='Elemente modificate: {n}. Aceasta poate fi anulată într-un singur pas.';
$ec_lang['lpn_replace_none']='Nimic nu s-ar schimba.';
$ec_lang['lpn_replace_no_value']='Introduceți valoarea nouă.';
$ec_lang['lpn_replace_scope']='Alegeți mai sus un singur tip de element. Înlocuiește modifică valorile numai la acel tip.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Profil';
$ec_lang['lpn_graphs_menu']='Grafice';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Profil de-a lungul unui traseu';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Selectați nodul de unde începe traseul.';
$ec_lang['lpn_profile_draw_more']='Deplasați cursorul peste hartă pentru a vedea traseul. Selectați un nod pentru a-l adăuga. Dublu clic pentru a termina. Esc anulează.';
$ec_lang['lpn_profile_draw_blocked']='Nu există traseu de la {a} la {b}. Selectați alt nod.';
$ec_lang['lpn_profile_tap_start']='Selectați nodul de unde începe traseul.';
$ec_lang['lpn_profile_tap_more']='Selectați un nod pentru a vedea traseul. Apăsați și țineți pentru a-l adăuga. Atingeți de două ori pentru a termina. Apăsați din nou Profil pentru a anula.';
$ec_lang['lpn_profile_say_idle']='Apăsați din nou Profil pentru a selecta un traseu nou pe hartă.';
$ec_lang['lpn_profile_none']='Niciun traseu încă. Apăsați din nou Profil pentru a selecta unul pe hartă.';
$ec_lang['lpn_profile_choose']='Selectați un nod de start și un nod de final.';
$ec_lang['lpn_profile_no_path']='Aceste două noduri nu sunt conectate prin nicio rută.';
$ec_lang['lpn_profile_no_solve']='Încă nu există rezultate, deci este desenată doar linia terenului.';
$ec_lang['lpn_profile_summary']='Noduri: {n}, lungime: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Distanța de-a lungul rutei ({u})';
$ec_lang['lpn_profile_axis_elev']='Cotă și sarcină ({u})';
$ec_lang['lpn_profile_ground']='Suprafața terenului';
$ec_lang['lpn_profile_hgl']='Linia piezometrică';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Editare';
$ec_lang['lpn_profile_edit_tip']='Schimbați un capăt al traseului, sau eliminați un nod de pe el, fără a-l desena din nou în întregime.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Trageți orice punct de pe traseu pentru a-l muta. Selectați un punct pe care l-ați adăugat pentru a-l elimina.';
$ec_lang['lpn_profile_edit_tap']='Trageți orice punct de pe traseu pentru a-l muta. Selectați un punct pe care l-ați adăugat pentru a-l elimina.';
$ec_lang['lpn_profile_edit_nowhere']='Un punct de pe traseu trebuie să fie un nod. Traseul rămâne neschimbat.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Trasee salvate';
$ec_lang['lpn_profile_new']='Traseu nou…';
$ec_lang['lpn_profile_new_name']='Traseul {n}';
$ec_lang['lpn_profile_rename']='Redenumire traseu…';
$ec_lang['lpn_profile_delete']='Ștergere traseu';
$ec_lang['lpn_profile_open']='Deschidere fișier de profil EPANET…';
$ec_lang['lpn_profile_file_done']='Profil citit din fișier: {used} din {total} noduri găsite în această rețea.';
$ec_lang['lpn_profile_file_missing']='Denumite în fișier, dar absente din această rețea: {ids}.';
$ec_lang['lpn_profile_file_short']='Fișierul denumește mai puțin de două noduri din această rețea, deci nu există un profil de desenat.';
$ec_lang['lpn_profile_prompt_name']='Nume pentru acest traseu';
$ec_lang['lpn_profile_delete_confirm']='Ștergeți traseul salvat {name}? Desenul propriu-zis nu este modificat.';
$ec_lang['lpn_profile_none_saved']='Niciun traseu salvat încă';
$ec_lang['lpn_profile_missing']='Traseul salvat {name} folosește noduri care nu se află în acest proiect: {ids}';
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
$ec_lang['lpn_ts_menu']='Serii de timp';
$ec_lang['lpn_ts_tip']='Reprezintă grafic rezultatele pentru unul sau mai multe elemente pe parcursul unei simulări pe perioadă extinsă.';
$ec_lang['lpn_ts_title']='Valori în funcție de timp';
$ec_lang['lpn_ts_group_nodes']='Noduri';
$ec_lang['lpn_ts_group_links']='Legături';
$ec_lang['lpn_pgraph_none']='Acest element nu are rezultate în rularea curentă.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Ponderea sursei din {node}';
$ec_lang['lpn_result_pump_head_tip']='Sarcina pe care pompa o adaugă de la aspirație la refulare, afișată ca număr pozitiv. Rezolvitorul și fișierele EPANET o păstrează ca pierdere de sarcină negativă.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Sarcina pompei';
$ec_lang['lpn_ts_add']='Adaugă selecția';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Nu s-a găsit nimic de adăugat.';
$ec_lang['lpn_ts_clear']='Elimină tot';
$ec_lang['lpn_ts_chip_tip']='Scoate {id} de pe grafic';
$ec_lang['lpn_ts_none']='Încă nimic de reprezentat grafic. Selectați elemente pe hartă și faceți clic pe Adaugă selecția.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Încă niciun rezultat pe perioadă extinsă. Apăsați Calculează pentru a rula simularea.';
$ec_lang['lpn_ts_summary']='Elemente: {n}, momente de raportare: {steps}';
$ec_lang['lpn_ts_axis_time']='Timp scurs';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Frecvență';
$ec_lang['lpn_freq_tip']='Distribuția de frecvență pentru o proprietate';
$ec_lang['lpn_freq_title']='Distribuția valorilor';
$ec_lang['lpn_freq_none']='Încă niciun rezultat pentru această valoare, așa că nu este nimic de reprezentat grafic.';
$ec_lang['lpn_freq_summary']='Reprezentate: {n} din {total}';
$ec_lang['lpn_freq_summary_time']='Reprezentate: {n} din {total}, la {time}';
$ec_lang['lpn_freq_axis_percent']='Procent mai mic decât';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Contur';
$ec_lang['lpn_contour_tip']='Afișează pe hartă un grafic de contur: culorile nodurilor se întind de-a lungul și lângă conducte, cu curbe de nivel etichetate. Deschide o casetă pentru reglaj sau dezactivare.';
$ec_lang['lpn_contour_plot']='Contur: grafic';
$ec_lang['lpn_contour_show']='Afișează graficul';
$ec_lang['lpn_contour_fill']='Umplere';
$ec_lang['lpn_contour_fill_tip']='Neted amestecă culorile de la o clasă la alta. Benzi vopsește uniform fiecare clasă a cheii de culori.';
$ec_lang['lpn_contour_fill_smooth']='Neted';
$ec_lang['lpn_contour_fill_bands']='Benzi';
$ec_lang['lpn_contour_opacity']='Opacitatea umplerii';
$ec_lang['lpn_contour_lines']='Curbe de nivel';
$ec_lang['lpn_contour_interval']='Interval';
$ec_lang['lpn_contour_buffer']='Zonă tampon (× lungimea mediană a conductelor)';
$ec_lang['lpn_contour_buffer_unit']='× lungimea mediană a conductelor';
$ec_lang['lpn_contour_buffer_tip']='Cât de departe ajunge culoarea de la fiecare conductă, ca multiplu al lungimii mediane a conductelor. Se estompează pe partea exterioară.';
$ec_lang['lpn_contour_few']='Prea puține noduri pentru a trasa conturul.';
$ec_lang['lpn_contour_support']='Grafic de contur: {n} noduri, interpolate de-a lungul a {p} conducte și până la de {k} ori lungimea mediană a conductelor lângă ele. Nicio culoare peste pompe, vane sau legături închise.';
$ec_lang['lpn_contour_support_lines']='Curbe de nivel la fiecare {i} {u}.';
$ec_lang['lpn_contour_too_many']='Prea multe curbe de nivel la acest interval; măriți intervalul pentru a le trasa.';
$ec_lang['lpn_contour_dem']='Terenul dintre noduri din Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='Între noduri, presiunea devine sarcina interpolată minus înălțimea terenului din Mapbox DEM, deci poate scădea sub cea mai mică presiune dintr-un nod pe un deal pe care rețeaua nu are niciun nod. Considerați terenul o hartă de curbe de nivel, nu o măsurătoare topografică.';
$ec_lang['lpn_contour_support_dem']='Între noduri, presiunea este sarcina interpolată minus cota terenului din Mapbox DEM, eșantionată aproximativ la fiecare {m} m.';
$ec_lang['lpn_contour_dem_failed']='Terenul nu a putut fi citit din Mapbox DEM, deci presiunea este interpolată doar între noduri.';
$ec_lang['lpn_contour_consent_1']='Trasarea presiunii peste teren trimite zona pe care o acoperă rețeaua dvs., sub forma numerelor de dale ale hărții Mapbox, către api.mapbox.com, pentru a afla înălțimea terenului de acolo.';
$ec_lang['lpn_contour_consent_2']='Aceasta este o întrebare diferită de imaginile hărții din spatele proiectului dvs. Imaginile arată doar unde priviți. Aceste dale arată unde se află rețeaua dvs. Mapbox va primi acele numere de dale și adresa dvs. IP. Nu trimitem nimic altceva: niciun nume, nicio conductă, niciun proiect. Nu păstrăm nicio evidență a acestui lucru, și nimic nu este stocat pe acest dispozitiv în afară de răspunsul dvs. la această întrebare.';
$ec_lang['lpn_contour_consent_3']='Ne permiteți să trimitem către Mapbox numerele de dale ale zonei rețelei dvs.?';
$ec_lang['lpn_contour_consent_4']='Dacă răspundeți nu, tot restul de pe această pagină continuă să funcționeze exact ca acum, iar graficul de contur este trasat doar între noduri. Reținem un da, pentru a nu mai fi nevoie să întrebăm din nou. Un nu nu este stocat deloc.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Bilanț de debit';
$ec_lang['lpn_sysflow_tip']='Reprezintă grafic în funcție de timp debitul total produs și debitul total consumat, pe parcursul simulării pe perioadă extinsă. Bazinele nu sunt în niciunul dintre totaluri, deci acolo unde cele două linii se despart, bazinele se umplu sau se golesc.';
$ec_lang['lpn_sysflow_title']='Bilanț de debit';
$ec_lang['lpn_sysflow_produced']='Produs';
$ec_lang['lpn_sysflow_produced_tip']='Debitul total care intră în rețea din rezervoare și din cerințe negative.';
$ec_lang['lpn_sysflow_consumed']='Consumat';
$ec_lang['lpn_sysflow_consumed_tip']='Totalul tuturor cerințelor pozitive: apa extrasă din rețea în joncțiuni și orice debit care intră într-un rezervor.';
$ec_lang['lpn_view_units']='Unități';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Salvează tot';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Proiect{n}';
$ec_lang['lpn_project_copy_suffix']='(copie)';
$ec_lang['lpn_project_rename']='Redenumire';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Proiect nou…';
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
$ec_lang['lpn_new_coordsys']='Sistem de coordonate';
$ec_lang['lpn_new_coordsys_tip']='Alegeți sistemul de coordonate al rețelei. Singura modalitate de a schimba această alegere este cu „Fișier, Convertește ca…” într-un proiect nou, iar acea conversie este aproximativă.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Local, schematic sau personalizat';
$ec_lang['lpn_new_coordsys_local_tip']='Fără georeferențiere. Atașați propria imagine de fundal sau niciuna.';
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
$ec_lang['lpn_crs_view']='Filtrează după vizualizarea hărții';
$ec_lang['lpn_crs_view_tip']='Oferă doar sistemele de coordonate care acoperă locul spre care este orientată harta. Debifați pentru a citi lista completă.';
$ec_lang['lpn_crs_place']='Căutare după nume de loc';
$ec_lang['lpn_crs_place_tip']='Căutările sunt trimise serviciului de denumiri de locuri OpenStreetMap, iar permisiunea este cerută prima dată. Un proiect geografic nou pornește și el din locul găsit aici.';
$ec_lang['lpn_crs_search']='Caută';
$ec_lang['lpn_crs_name']='Filtru după numele sistemului de coordonate';
$ec_lang['lpn_crs_name_tip']='Text care filtrează lista: sunt afișate doar sistemele de coordonate al căror nume sau cod EPSG îl conține.';
$ec_lang['lpn_crs_list_tip']='Sistemele de coordonate care trec de filtrele de mai sus. Alegeți unul, apoi apăsați OK.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Niciun loc nu a fost căutat încă, deci este oferită lista completă. Căutați un loc mai sus sau măriți harta pentru a o restrânge.';
$ec_lang['lpn_crs_count']='{n} din {total} sisteme de coordonate listate.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='{n} din {total} sisteme de coordonate acoperă această rețea.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(fără hartă)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(sugerat)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} este unul dintre puținele sisteme de coordonate listate fără informații de proiecție utilizabile. Aceasta înseamnă că harta lumii, căutarea după nume de loc și cotele DEM nu funcționează. Coordonatele dvs. nu sunt afectate.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='nedenumit';
$ec_lang['lpn_crs_none']='Fără georeferențiere';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Unitățile și alte setări sunt stocate cu fiecare proiect, deci această alegere se aplică doar acestui proiect și nu este salvată ca setare a browserului. Pentru a reutiliza preferințele, salvați un proiect gol ca șablon și începeți fiecare proiect nou de la el.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Sibiu, România';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Creează';
$ec_lang['lpn_file_open']='Deschidere…';
$ec_lang['lpn_file_save']='Salvare';
$ec_lang['lpn_file_saveas']='Salvare ca…';
$ec_lang['lpn_file_revert']='Revenire';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Fișiere recente';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='Nu a fost acordată permisiunea de a deschide acel fișier, deci nu a fost deschis.';
$ec_lang['lpn_recent_gone']='Nu s-a putut deschide {file}. Este posibil să fi fost mutat, redenumit sau șters, deci a fost scos din lista recentă.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Proiect nou';
$ec_lang['lpn_tab_all']='Toate proiectele';
$ec_lang['lpn_tab_menu']='Meniu proiect';
$ec_lang['lpn_tab_duplicate']='Duplicare';
$ec_lang['lpn_tab_move_left']='Mutare la stânga';
$ec_lang['lpn_tab_move_right']='Mutare la dreapta';
$ec_lang['lpn_tab_unsaved']='Nesalvat într-un fișier';
$ec_lang['lpn_import_bad_file']='Acel fișier nu a putut fi citit ca proiect salvat de pe această pagină.';
$ec_lang['lpn_import_no_room']='Nu mai există suficient spațiu de stocare în browser pentru a adăuga acest proiect. Ștergeți un proiect de care nu mai aveți nevoie și încercați din nou.';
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
$ec_lang['lpn_file_import_menu']='Importare…';
$ec_lang['lpn_file_import_inp']='Fișier EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Creați un proiect nou dintr-un fișier EPANET sau, când este deschis un proiect, actualizați-l din fișier. Fișierul este fie formatul de export .inp (preferat), fie formatul nativ .net (ultima soluție). Pentru a deschide și un model EPANET-MSX, alegeți în același timp fișierul lui .msx.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Export…';
$ec_lang['lpn_file_export_item_inp']='Fișier EPANET…';
$ec_lang['lpn_file_export_item_geojson']='Fișier GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='Fișier ODS…';
$ec_lang['lpn_file_export_item_xlsx']='Fișier XLSX…';
$ec_lang['lpn_file_export_item_csv']='Fișier CSV…';
$ec_lang['lpn_file_export_tables_tip']='Descărcați tabelele așa cum le arată panoul Tabele, într-un singur registru cu câte o foaie pentru fiecare tabel (și pentru fiecare scenariu ales), plus câte o foaie pentru fiecare bibliotecă care are intrări: modele, curbe, tipuri de conductă, fitinguri, comenzi și reguli. Rezultatele sunt incluse numai pentru scenariul calculat ultima dată.';
$ec_lang['lpn_file_export_csv_tip']='Descărcați un tabel așa cum îl arată panoul Tabele. Un tabel se obține ca un singur fișier CSV, fără biblioteci. Mai multe tabele sau scenarii se obțin ca un singur fișier zip de fișiere CSV, cu câte un fișier pentru fiecare bibliotecă care are intrări. Rezultatele sunt incluse numai pentru scenariul calculat ultima dată.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Descărcați această rețea ca fișier EPANET .inp (într-un fișier zip împreună cu imaginea, dacă este cazul). Tot ce formatul .inp nu poate păstra este listat după aceea.';
$ec_lang['lpn_status_inp_exported']='{file} a fost exportat.';
$ec_lang['lpn_status_inp_exported_picture']='S-a exportat {zip}, care conține fișierul EPANET {file}, imaginea sa de fundal {picture} și fișierul de georeferențiere {world}. Extrageți toate trei într-un singur dosar, apoi deschideți acolo fișierul .inp în EPANET; imaginea vine odată cu el.';
$ec_lang['lpn_status_inp_exported_no_picture']='S-a exportat {file}. Imaginea de fundal nu a putut fi salvată, deci fișierul .inp nu indică niciuna; în EPANET, adăugați-o cu Vizualizare, Fundal, Încărcare.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='{n} dintre acești abonați sunt atribuiți unei joncțiuni inactive în acest scenariu, deci cerința lor nu este în fișier.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Aceste comenzi și reguli fac trimitere la un element inactiv în acest scenariu, deci nu sunt în fișier: {ids}';
$ec_lang['lpn_inp_export_differences']='{n} lucruri pe care formatul .inp nu le poate păstra.';
$ec_lang['lpn_inp_export_difference_one']='Un lucru pe care formatul .inp nu îl poate păstra.';
$ec_lang['lpn_inp_export_refused']='Acest proiect nu poate fi scris ca fișier EPANET: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='Fișier DXF…';
$ec_lang['lpn_file_export_dxf_tip']='Descărcați această rețea pentru AutoCAD și alte programe CAD. Nodurile sunt scrise ca blocuri de simboluri; conductele, pompele și vanele sunt scrise ca polilinii; iar fiecare element poartă ID-ul și valorile proprietăților lui, în unitățile proiectului, ca atribute de bloc.';
$ec_lang['lpn_dxf_export_no_utm']='Fișierul DXF nu a fost scris: această rețea se află în afara latitudinilor acoperite de UTM (80° S până la 84° N), iar un desen necesită un caroiaj plan pe care să fie desenat.';
$ec_lang['lpn_dxf_export_refused']='Fișierul DXF nu a fost scris: conversia de coordonate necesară nu s-a încărcat. Verificați conexiunea și încercați din nou.';
$ec_lang['lpn_dxf_export_failed']='Fișierul DXF nu a fost scris: o eroare din această pagină l-a oprit ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Coordonate: X și Y ale acestui proiect, în {unit}. Nu este indicat niciun sistem de coordonate.';
$ec_lang['lpn_dxf_note_crs']='Coordonate: {crs}, exact așa cum le indică acest proiect.';
$ec_lang['lpn_dxf_note_geo']='Coordonate: {crs}, în metri, nu latitudine și longitudine. Latitudinile și longitudinile proiectului au fost convertite la acel caroiaj.';
$ec_lang['lpn_dxf_exported_geo']='Exportat {file}. Coordonatele sunt {crs}, în metri, nu latitudine și longitudine.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='Straturile sunt denumite {prefix}, codul elementului, o cratimă și alternativa, ca în {example}. Fiecare element este un bloc inserat la scara 1, cu atribute înalte de 1 unitate; scalați blocurile pentru a stabili înălțimea textului. Fiecare atribut este vizibil; atributele unui element sunt așezate într-o coloană lângă simbolul lui.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Valori mai lungi decât permite un fișier DXF ({max} caractere): {n}. Fiecare a fost scurtată și se termină cu trei puncte.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Joncțiuni cu mai multe categorii de cerință: {n}. Atributul lor {tag} conține suma cerințelor de bază ale tuturor categoriilor.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Descărcați această rețea ca fișier GeoJSON pentru QGIS, ArcGIS Pro și alte programe GIS. Joncțiunile, bazinele și rezervoarele sunt puncte, iar conductele, pompele și vanele sunt linii care urmează vârfurile lor. Pozițiile sunt latitudine și longitudine. Rezultatele sunt incluse doar când rețeaua a fost rezolvată.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Spațiu de lucru…';
$ec_lang['lpn_file_export_workspace_tip']='Descărcați un fișier mic care conține aranjamentul acestei pagini: unde se află panourile, coloanele tabelelor și casetele, dimensiunile lor și care sunt deschise, ancorate sau ascunse, plus opțiunile de afișare ale acestei pagini, de exemplu ce baloane de ajutor și ce card la trecerea cursorului sunt afișate. Proiectele, setările proiectului și cookie-urile dvs. (limba, consimțământul, unitățile) nu sunt incluse. Încărcați-l pe alt ecran sau browser cu Fișier, Import, Spațiu de lucru.';
$ec_lang['lpn_file_import_workspace']='Spațiu de lucru…';
$ec_lang['lpn_file_import_workspace_tip']='Aplicați un fișier de spațiu de lucru salvat cu Fișier, Export, Spațiu de lucru: aranjamentul panourilor, coloanelor tabelelor și casetelor, plus opțiunile de afișare ale acestei pagini, de exemplu ce baloane de ajutor și ce card la trecerea cursorului sunt afișate. Proiectele și cookie-urile dvs. nu sunt modificate.';
$ec_lang['lpn_workspace_exported']='Spațiu de lucru salvat în {file}: {n} setări.';
$ec_lang['lpn_workspace_imported']='Spațiu de lucru aplicat din {file}. Setări aplicate: {n}. Readuse la valorile implicite: {r}.';
$ec_lang['lpn_workspace_ignored']='Intrări ignorate deoarece nu au fost recunoscute: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Acest fișier nu a putut fi citit ca spațiu de lucru, deci nu s-a modificat nimic.';
$ec_lang['lpn_workspace_refused_format']='Acesta nu este un fișier de spațiu de lucru salvat de această pagină, deci nu s-a modificat nimic.';
$ec_lang['lpn_workspace_refused_newer']='Acest fișier de spațiu de lucru a fost salvat de o versiune mai nouă a acestei pagini (format {version}), deci nu s-a modificat nimic.';
$ec_lang['lpn_workspace_confirm']='Înlocuiți aranjamentul spațiului de lucru al acestui browser cu cel din fișier?';
$ec_lang['lpn_workspace_refused_storage']='Stocarea browserului este plină sau indisponibilă, deci spațiul de lucru nu a fost aplicat.';
$ec_lang['lpn_geojson_refused_local']='Un fișier GeoJSON conține doar latitudine și longitudine, iar acest proiect este desenat pe o grilă locală, fără un loc pe Pământ. Georeferențiați-l mai întâi cu Hartă, Harta lumii, Atașează, apoi exportați din nou.';
$ec_lang['lpn_geojson_refused_range']='Aceste poziții nu sunt latitudini și longitudini valide: {detail}';
$ec_lang['lpn_geojson_refused_crs']='Sistemul de coordonate al acestui proiect ({detail}) nu este cunoscut de această pagină, deci pozițiile lui nu pot fi convertite în latitudine și longitudine. Folosiți Convertește ca… pentru a copia proiectul într-unul pe care această pagină îl cunoaște, apoi exportați din nou.';
$ec_lang['lpn_geojson_refused_empty']='Nu există încă nimic de exportat. Desenați sau deschideți mai întâi o rețea.';
$ec_lang['lpn_geojson_results_in']='Rezultatele de pe ecran sunt incluse.';
$ec_lang['lpn_geojson_results_out']='Nu sunt incluse rezultate, deoarece rețeaua nu este rezolvată.';
$ec_lang['lpn_inp_bad_file']='Acel fișier nu a putut fi citit ca fișier de rețea EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Acesta pare a fi un fișier .net EPANET, dar această pagină nu l-a putut citi. Deschideți-l în EPANET și folosiți acolo comanda Fișier, Export, Rețea pentru a-l salva ca fișier .inp, apoi importați acel fișier.';
$ec_lang['lpn_inp_report_heading']='S-a importat {file}';
$ec_lang['lpn_inp_report_counts']='{nodes} joncțiuni, rezervoare și bazine, {links} conducte, pompe și vane, în {units}.';
$ec_lang['lpn_inp_report_clean']='Totul din fișier a fost preluat. Nimic nu a fost omis.';
$ec_lang['lpn_inp_report_label_anchor']='Etichetele de text sunt plasate așa cum le plasează EPANET, din colțul lor stânga sus.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='Fișierele EPANET nu conțin niciun sistem de coordonate, deci acest fișier nu va fi georeferențiat inițial. Pentru a-l plasa pe o hartă a lumii, folosiți Hartă, Harta lumii… Pentru a converti coordonatele sale, folosiți Fișier, Convertește ca…';
$ec_lang['lpn_inp_backdrop_attach']='Atașare {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='O pagină web nu poate deschide automat un fișier asociat. Alegeți fișierul de fundal pentru a fi plasat conform specificațiilor.';
$ec_lang['lpn_inp_backdrop_attached']='{file} a fost atașat, plasat unde spune fișierul că îi este locul.';
$ec_lang['lpn_inp_backdrop_attached_other']='{picked} a fost atașat, plasat unde spune fișierul că îi este locul. Fișierul denumește {file}, care este un alt nume.';
$ec_lang['lpn_inp_report_lead']='Această pagină nu folosește toate funcțiile EPANET, dar nicio dată din fișier nu este eliminată. Lista de mai jos arată datele din fișier care sunt păstrate fără a fi folosite și orice modificări făcute la import:';
$ec_lang['lpn_inp_drop_headloss']='Acest fișier nu folosește formula Hazen-Williams. Această pagină calculează cu Hazen-Williams, deci numerele de rugozitate ale conductelor au fost păstrate exact așa cum au fost scrise, dar rezultatele de aici nu vor coincide cu cele din EPANET.';
$ec_lang['lpn_inp_drop_tank_curve']='Aceste bazine nu au pereți drepți: fișierul dă forma lor ca o curbă de volum. Curba este păstrată în caseta Biblioteci, bazinul continuă să o indice, iar o simulare pe perioadă extinsă o folosește pentru a calcula nivelul pe măsură ce bazinul se umple și se golește. O analiză pe o singură perioadă nu este afectată, deoarece suprafața apei este la nivelul stabilit în fișier. Diametrul din fișier este păstrat alături de curbă și este folosit pentru a desena și rezolva un bazin fără curbă.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Aceste vane de reglaj au fost importate ca vane de reglaj, cu pierderea stabilită în fișier.';
$ec_lang['lpn_inp_drop_valve_active']='Aceste vane controlează presiunea sau debitul, iar starea lor se schimbă odată cu condițiile hidraulice. Au fost importate fără pierdere de date, iar această pagină le rezolvă.';
$ec_lang['lpn_inp_drop_valve']='Aceste vane sunt descrise printr-o curbă sau printr-o cădere de presiune fixă, pe care această pagină nu le putea păstra la importarea lor. Au fost importate ca conducte deschise, deci rețeaua rămâne conectată, dar presiunea și debitul nu sunt controlate în acele locuri.';
$ec_lang['lpn_inp_drop_cv']='În EPANET aceste conducte permit curgerea într-un singur sens (clapete de reținere). Au fost importate ca conducte obișnuite, deci acum apa poate curge în ambele sensuri.';
$ec_lang['lpn_inp_drop_demands']='Aceste joncțiuni aveau mai mult de o cerință. Cerințele au fost însumate într-o singură cerință, pe care o păstrează această pagină.';
$ec_lang['lpn_inp_drop_patterns']='Această pagină nu a citit modelele de cerință, deoarece partea ei care rulează o simulare pe o perioadă extinsă nu s-a încărcat. Fiecare cerință este numărul scris în fișier.';
$ec_lang['lpn_inp_drop_demand_pattern']='Aceste joncțiuni își schimbă cerința pe parcursul rulării. Modelele lor au fost importate integral, iar cerința afișată este cea pentru momentul indicat de ceas.';
$ec_lang['lpn_inp_drop_emitters']='Aceste joncțiuni au un coeficient de aspersor sau scurgere. A fost păstrat și este luat în calcul, dar deocamdată nu există un loc pe această pagină unde să îl vedeți sau să îl modificați.';
$ec_lang['lpn_inp_drop_curve_long']='Această curbă de pompă avea mai mult de trei puncte. Au fost păstrate punctul cel mai jos, punctul din mijloc și punctul cel mai înalt, deoarece această pagină ajustează o curbă la cel mult trei puncte.';
$ec_lang['lpn_inp_drop_curve_missing']='Această pompă indică o curbă care nu se află în fișier. Pompa a fost importată fără curbă, deci nu adaugă nicio sarcină.';
$ec_lang['lpn_inp_drop_head_pattern']='Aceste rezervoare au o sarcină care variază pe parcursul rulării. Modelele lor au fost importate integral, iar nivelul de apă afișat este valoarea la momentul indicat de ceas.';
$ec_lang['lpn_inp_drop_pump_speed']='Aceste pompe funcționează la o turație diferită de cea la care a fost măsurată curba lor, sau își schimbă turația pe parcursul rulării. Turația și modelul ei au fost importate integral, iar sarcina afișată este cea pentru momentul indicat de ceas.';
$ec_lang['lpn_inp_drop_setting']='Aceste conducte, pompe și vane au o setare pe care această pagină nu o poate păstra. Au fost importate deschise.';
$ec_lang['lpn_inp_drop_rules']='Acest fișier conține controale bazate pe reguli. Această pagină le citește și le aplică. Când modelul este rulat, regulile sunt aplicate, fiecare nivel, presiune și debit din ele fiind convertit în unitățile pe care le afișează acest proiect. Deschideți Reguli la Biblioteci pentru a vizualiza sau edita o regulă. Regulile sunt păstrate exact așa cum le precizează fișierul și sunt scrise înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inp_drop_eps']='Acest fișier descrie o simulare pe o perioadă extinsă. Partea acestei pagini care rulează o simulare pe o perioadă extinsă nu s-a încărcat, deci au fost importate doar condițiile inițiale.';
$ec_lang['lpn_inp_drop_quality']='Acest fișier descrie calitatea apei: concentrațiile inițiale și ratele de reacție în conducte și bazine. Această pagină citește și folosește aceste valori. Alegeți o substanță chimică la Setări, Calcul, Calitatea apei, apoi rulați modelul pentru a calcula concentrațiile în întreaga rețea pe durata rulării. Liniile sunt păstrate și sunt scrise înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='Acest fișier precizează unde este injectată o substanță chimică în rețea și cum se amestecă apa din fiecare bazin. Fiecare sursă este afișată la nodul unde este aplicată, iar fiecare bazin își arată modelul de amestecare. Ambele sunt folosite când rețeaua este rulată pe o durată totală de rulare.';
$ec_lang['lpn_inp_drop_energy']='Acest fișier EPANET include date de modelare a costului pompării. Această pagină le citește și le folosește. Rulați modelul cu motorul EPANET, apoi deschideți Apă, Rapoarte, Energie pompe pentru a vedea cât a funcționat fiecare pompă, ce putere a consumat, ce energie a folosit și cât a costat. Liniile sunt păstrate și sunt scrise înapoi dacă salvați un fișier EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Acest fișier atribuie marcaje unor joncțiuni, conducte sau altor elemente. Fiecare marcaj a fost importat și apare în proprietățile elementului său, unde poate fi vizualizat sau editat.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Acest fișier conține setări EPANET pentru formatul raportului. Raportul de rulare este disponibil la Rapoarte, Rulare, dar folosește formatul standard EPANET, nu formatul specificat de aceste setări. Liniile sunt păstrate și sunt scrise înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inp_drop_sections']='Acest fișier conține o secțiune pe care această pagină nu o citește deloc. Nimic aici nu o folosește. Este păstrată în întregime și este scrisă înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inp_drop_comments']='Aceste linii de comentariu din modelele acestui fișier nu au fost importate, deoarece această pagină nu are unde să le păstreze (de exemplu, între rândurile unui model). Fiecare model a fost importat integral.';
$ec_lang['lpn_inp_drop_file_options']='Acest fișier face trimitere la un fișier auxiliar: Map, care conține coordonate, sau Hydraulics, care conține hidraulica deja calculată. Această pagină nu poate deschide niciunul dintre ele, deci liniile sunt păstrate așa cum sunt și scrise înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inp_drop_other_options']='Acest fișier stabilește opțiuni pe care această pagină nu le citește. Nimic aici nu le folosește. Ele sunt păstrate și sunt scrise înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inp_drop_net_options']='Acest fișier .net EPANET precizează setări pentru care această pagină nu are niciun control, deci valorile lor sunt listate aici, în loc să fie preluate. Tot restul a fost preluat. Dacă aveți nevoie de ele, deschideți fișierul în EPANET și folosiți Fișier, Export, Rețea pentru a-l salva ca fișier .inp, apoi importați-l pe acela.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Acesta a fost un fișier .net EPANET, formatul nativ de proiect EPANET. Formatul nu are o specificație publicată; această pagină îl citește folosind un format dedus din fișiere exemplu, deci folosiți-l doar atunci când nu este disponibil un fișier .inp. Fișierul .inp este formatul documentat pe care îl citesc alte programe: în EPANET folosiți Fișier, Export, Rețea pentru a scrie unul și importați acel fișier în schimb, ori de câte ori este posibil.';
$ec_lang['lpn_inp_drop_backdrop']='Acest fișier indică o imagine de fundal, dar nu conține imaginea propriu-zisă. Adăugați-o dvs. cu Fișier, Imagine de fundal, Adaugă imagine.';
$ec_lang['lpn_inp_drop_dangling']='Aceste conducte indică o joncțiune care nu se află în fișier, deci au fost omise.';
$ec_lang['lpn_inp_drop_units']='Unitatea de debit numită în acest fișier nu este cunoscută de această pagină, deci fiecare număr a fost citit ca galoane pe minut. Verificați fiecare număr înainte de a folosi rezultatele.';
$ec_lang['lpn_inp_drop_anchor_missing']='Acest text era atașat unei joncțiuni, unui rezervor sau unui bazin care nu se află în fișier. A fost importat ca text liber în locul indicat de fișier și nu este atașat niciunui element.';
$ec_lang['lpn_import_notes_heading']='Acest proiect a fost citit dintr-un fișier EPANET. O parte din ce conține acel fișier este păstrată, dar nu este folosită pe această pagină.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='S-a deschis {name} dintr-un fișier și a fost adăugat în acest browser ca proiect nou.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Fișier proiect';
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
$ec_lang['lpn_file_upload_explain']='Acest browser nu se poate conecta la un fișier, deci deschiderea unui fișier aici este de fapt o încărcare: proiectul este copiat în acest browser, iar singurul mod de a salva munca înapoi în fișier este să suprascrieți fișierul cu Fișier, Salvare ca.';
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
$ec_lang['lpn_file_saveas_tip_download']='Salvează folosind setările de Descărcare ale browserului. Acest browser nu se poate conecta la un fișier, deci Salvare este dezactivată și este disponibilă doar Salvare ca. Dacă setarea browserului „Întreabă unde să salvezi fiecare fișier” este activată, fișierul original poate fi ales și suprascris.';
$ec_lang['lpn_status_uploaded']='Fișierul proiect a fost încărcat. Nu se poate menține nicio conexiune la el, deci singurul mod de a salva înapoi în el este folosind Fișier, Salvare ca.';
$ec_lang['lpn_status_downloaded']='S-a descărcat {file}. Acest browser nu se poate conecta la un fișier, deci acest proiect rămâne marcat ca nesalvat într-un fișier.';
$ec_lang['lpn_status_file_opened']='S-a deschis {file}.';
$ec_lang['lpn_status_already_open']='Acel fișier este deja deschis aici ca {name}, deci s-a comutat la el în loc să se deschidă o a doua copie.';
$ec_lang['lpn_status_already_open_dirty']='Acel fișier este deja deschis aici ca {name}, cu modificări pe care nu le-ați salvat în el. S-a comutat la el în loc să se deschidă o a doua copie. Folosiți Fișier, Revenire dacă doriți în schimb versiunea de pe disc.';
$ec_lang['lpn_status_saved']='S-a salvat {file}.';
$ec_lang['lpn_status_reverted']='S-a încărcat din nou {file} de pe disc.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Salvați modificările din {name} înainte de a-l închide?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} este păstrat doar în acest browser. Dacă îl închideți fără să îl salvați într-un fișier, se pierde definitiv.';
$ec_lang['lpn_close_discard']='Închide fără să salvezi';
$ec_lang['lpn_cancel']='Anulare';
$ec_lang['lpn_revert_confirm']='Renunțați la modificările făcute și încărcați din nou {file} de pe disc?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Acest proiect provine din {file}, dar conexiunea la acel fișier s-a pierdut. Alegeți din nou fișierul pentru a vă conecta la el.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Nu s-a putut scrie în fișier. Este posibil să fi fost mutat sau redenumit, sau permisiunea să fi fost retrasă. Munca dvs. este în continuare salvată în acest browser.';
$ec_lang['lpn_file_changed_elsewhere']='Alt utilizator a salvat în acest fișier de când l-ați deschis, deci salvarea acum ar suprascrie munca lui. Folosiți Fișier, Salvare ca pentru a salva modificările într-un fișier separat, sau Fișier, Revenire pentru a renunța la modificările dvs. și a încărca versiunea salvată.';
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
$ec_lang['lpn_lock_somebody']='Altcineva';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} are acest fișier deschis.';
$ec_lang['lpn_lock_open_readonly']='Deschide doar-citire';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Anulează blocarea';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Acest fișier pare să fie în uz.';
$ec_lang['lpn_lock_open_care']='Pentru a evita pierderea datelor, alegeți cu atenție dintre opțiunile de mai jos.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='Este în uz de {x}.';
$ec_lang['lpn_lock_age_edited']='A fost editat ultima dată acum {x}.';
$ec_lang['lpn_lock_age_saved']='A fost salvat ultima dată acum {x}.';
$ec_lang['lpn_lock_age_never_saved']='Încă nu a fost salvat nimic în acest fișier.';
$ec_lang['lpn_lock_age_unknown']='Nu există nicio evidență a duratei de utilizare, sau a momentului ultimei salvări ori editări.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='„Întreabă” anunță pe oricine are acest fișier deschis că doriți să îl folosiți, și nu schimbă nimic altceva. „Deschide doar-citire” vă permite să îl vedeți și să modificați orice doriți, fără a putea salva aici. „Anulează blocarea” vă permite să salvați peste fișier; munca lor nesalvată nu se pierde, dar nu vor mai putea să o salveze aici, iar cineva ar putea trebui să combine manual cele două.';
$ec_lang['lpn_lock_ask']='Întreabă';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Cine să spunem că întreabă? Introduceți, de exemplu, inițialele dvs. Sunt păstrate împreună cu blocarea acestui fișier pe serverul nostru, pentru oricine îl are deschis, și sunt șterse în cel mult 30 de zile.';
$ec_lang['lpn_lock_ask_sent']='Am cerut oricui are acest fișier deschis să îl închidă. Va vedea cererea în decurs de un minut, dacă pagina lui este încă deschisă. Nimic altceva nu s-a schimbat, iar fișierul este încă al lui până când îl închide.';
$ec_lang['lpn_lock_ask_failed']='Mesajul dvs. nu a putut fi livrat. Fie nimeni nu are acest fișier deschis acum, fie serverul nu a putut fi contactat.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Acel fișier nu a fost deschis, iar nimic de aici nu s-a schimbat. Altcineva îl are încă deschis.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Marcați fișierul ca o copie nouă?';
$ec_lang['lpn_copy_body']='Acest fișier spune că a fost creat la {date}, iar acest browser nu îl recunoaște. Este fișierul Original (păstrați aceeași blocare) sau o Copie (creați o blocare nouă)?';
$ec_lang['lpn_copy_body_nodate']='Acest browser nu recunoaște acest fișier. Este fișierul Original (păstrați aceeași blocare) sau o Copie (creați o blocare nouă)?';
$ec_lang['lpn_copy_original']='Original; păstrează aceeași blocare';
$ec_lang['lpn_copy_copy']='O copie; creează o blocare nouă';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='{name} a fost deschis ca original, mutat într-un loc nou. Salvează scrie acum în acest fișier.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='{file} a fost deschis ca o copie și salvat, cu o blocare nouă.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='{file} a fost deschis ca o copie, cu o blocare nouă care va fi salvată la următoarea salvare a fișierului.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} ar dori să editeze acest fișier. Când sunteți gata, salvați-vă munca și folosiți Fișier, Închidere pentru a-l preda.';
$ec_lang['lpn_ago_seconds']='{n} secunde';
$ec_lang['lpn_ago_minutes']='{n} minute';
$ec_lang['lpn_ago_hours']='{n} ore';
$ec_lang['lpn_ago_days']='{n} zile';
$ec_lang['lpn_ago_unknown']='un timp necunoscut';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Mesaje';
$ec_lang['lpn_msglog_heading']='Mesaje recente';
$ec_lang['lpn_msglog_empty']='Încă niciun mesaj.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='acum {x}';
$ec_lang['lpn_msglog_note']='Cele mai noi primele. Această pagină păstrează ultimele {n} mesaje cât timp este deschisă și nu le stochează pe computerul dvs.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Doar-citire: {name} are acest fișier deschis. Orice de aici poate fi modificat, dar nu salvat. Folosiți Fișier, Salvare ca pentru a salva într-un alt fișier.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Atenție: serverul nu a putut fi contactat pentru a verifica sau crea o blocare pe acest proiect, deci un alt utilizator poate edita același fișier în același timp. Apare un mesaj dacă blocarea este reluată.';
$ec_lang['lpn_lock_storage_error']='Atenție: acest site nu poate salva înregistrările de blocare, deci un alt utilizator poate edita același fișier în același timp. Aceasta este o eroare de configurare a serverului care nu poate fi remediată din această pagină: folderul de blocare nu poate fi scris de serverul web.';
$ec_lang['lpn_lock_full_error']='Atenție: acest site nu mai are spațiu de stocare pentru înregistrările de blocare, deci un alt utilizator poate edita același fișier în același timp. Aceasta este o eroare de configurare a serverului care nu poate fi remediată din această pagină.';
$ec_lang['lpn_lock_not_asked']='Blocarea nu este activă pentru acest proiect, deci un alt utilizator poate edita același fișier în același timp. Acest proiect nu are încă un identificator; salvarea lui într-un fișier îi atribuie unul.';
$ec_lang['lpn_lock_restored']='Blocarea a fost restabilită, iar acest fișier poate fi acum salvat.';
$ec_lang['lpn_lock_dismiss']='Ascunde acest mesaj';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Proiectul va fi salvat într-un fișier pe acest calculator. Este salvat doar când îl salvați dvs. și în niciun alt moment.';
$ec_lang['lpn_file_training_2']='Pentru ca două persoane să nu editeze niciodată un fișier în același timp, acest site urmărește cine îl are deschis. Dacă îl are deja cineva, poate fi totuși deschis pentru vizualizare sau copiat pentru a fi păstrat.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='Prima dată când salvați, browserul întreabă dacă acest site poate edita fișierul. Cererea vine de la browser, nu de la acest site, iar permisiunea este necesară pentru ca Salvare să scrie în fișier. De obicei este cerută o singură dată per fișier.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Alegeți din nou fișierul';
$ec_lang['lpn_file_reconnect']='Reconectare la acest fișier';
$ec_lang['lpn_file_reconnect_alert']='Acest proiect provine din {file}. Browserul dvs. are nevoie din nou de permisiunea dvs. înainte de a putea scrie în el. Reconectați-vă mai jos.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='Acesta este același fișier pe care îl are deschis altcineva, deci nu poate fi suprascris. Alegeți un alt fișier sau un alt nume.';
$ec_lang['lpn_saveas_overwrites_project']='Acel fișier conține deja un alt proiect, {name}. Salvarea aici îl înlocuiește complet. Continuați?';
$ec_lang['lpn_saveas_overwrites_newer']='Acel fișier s-a schimbat de când l-ați văzut ultima dată, deci aproape sigur altcineva a salvat în el. Salvarea aici înlocuiește versiunea lor cu a dvs. Continuați?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Nume pentru acest proiect';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='S-a închis {closed}. Se afișează acum {opened}.';
$ec_lang['lpn_status_closed_empty']='S-a închis {closed}. S-a pornit un proiect nou, gol.';
$ec_lang['lpn_storage_full']='Nu s-a salvat. Spațiul de stocare al browserului este plin sau indisponibil, deci modificările dvs. recente se vor pierde la închiderea acestei file.';
$ec_lang['lpn_storage_unreadable']='Nu s-a salvat. Acest proiect nu a putut fi citit din stocarea browserului. Copia stocată este lăsată exact așa cum este și nu va fi suprascrisă, deci nimic din acest tab nu este salvat. Deschideți un fișier sau creați un proiect nou pentru a continua lucrul.';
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
$ec_lang['lpn_about_credits']='Mulțumiri';
$ec_lang['lpn_about_source']='Cod sursă';
$ec_lang['lpn_help_welcome']='Pagina de bun venit';
$ec_lang['lpn_about_license']='Licențiat sub GNU General Public License v3.0 sau o versiune ulterioară.';
$ec_lang['lpn_about_dedication']='Ești iubit și prețuit pentru totdeauna, nu ai de ce să te temi și nu strici totul.';
$ec_lang['lpn_notes_1_term']='Cum se rezolvă';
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
$ec_lang['lpn_notes_1_def']='Implicit, rețeaua este rezolvată de rezolvitorul EPANET. Când este stabilită o durată totală de rulare, fiecare pas de timp de raportare este calculat pe rând: bazinele se umplu și se golesc, cerințele urmează modelele lor, iar bara de instrumente redă rularea. Cu <strong>Folosește rezolvitorul integrat când este posibil</strong> bifat, o soluție la un singur moment poate fi rezolvată în schimb de rezolvitorul integrat, dar o simulare pe perioadă extinsă este întotdeauna rezolvată de rezolvitorul EPANET.';
$ec_lang['lpn_notes_2_term']='Ce nu face';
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
$ec_lang['lpn_notes_2_def']='Supratensiunile și lovitura de berbec nu sunt modelate: toate rezultatele sunt valabile pentru curgere permanentă sau lent variabilă, nu pentru unda de presiune tranzitorie produsă de închiderea rapidă a unei vane. <strong>Vechimea apei</strong>, urmărirea sursei, o singură substanță chimică reactivă și calitatea apei multispecie dintr-un fișier EPANET-MSX atașat sunt modelate.';
$ec_lang['lpn_notes_3_term']='Salvarea proiectelor';
$ec_lang['lpn_notes_3_def']='Fiecare proiect este o filă, iar fiecare filă este salvată în acest browser pe măsură ce lucrați. Ștergerea datelor browserului le șterge pe toate, deci munca trebuie păstrată într-un fișier: <strong>Fișier</strong>, <strong>Salvare</strong> ca. Un asterisc pe o filă înseamnă că aceasta conține modificări care nu se află într-un fișier, iar închiderea acelei file întreabă mai întâi. Nimic nu este scris vreodată într-un fișier decât dacă se alege <strong>Salvare</strong> sau <strong>Salvare ca</strong>. În unele browsere un proiect se conectează la fișierul în care este salvat, iar <strong>Fișier</strong>, <strong>Salvare</strong> scrie de atunci încolo în același fișier; în altele nicio conexiune nu este posibilă, deci <strong>Salvare</strong> este dezactivată și este disponibilă doar <strong>Salvare ca</strong>. Acest site ține evidența cine are deschis un fișier de proiect, astfel încât două persoane să nu scrie una peste alta. Deschiderea unui fișier pe care un coleg îl are deja deschis oferă <strong>Întreabă</strong>, <strong>Deschide doar-citire</strong> și <strong>Anulează blocarea</strong>. Dacă serverul nu poate fi contactat, un avertisment spune că un alt utilizator poate edita același fișier în același timp.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Curba pompei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='O curbă de pompă se introduce în <strong>Apă</strong>, <strong>Biblioteci</strong>, ca o curbă <strong>Sarcina pompei</strong>, iar pompa indică acea curbă în <strong>Proprietăți</strong>. Ambele rezolvitoare o citesc așa cum o citește EPANET. Un singur punct folosește regula EPANET: sarcina la debit zero este 1,33334 ori sarcina introdusă, iar debitul maxim este de 2 ori debitul introdus. O curbă cu un punct și o curbă cu trei puncte care începe la debit zero sunt ajustate ca H = H₀ − aQ^b, unde H este sarcina adăugată de pompă, iar Q este debitul care trece prin ea, iar linia <strong>Ecuație</strong> arată ajustarea. Orice altă curbă (două puncte, trei puncte care nu încep la debit zero sau patru ori mai multe puncte) este folosită ca linii drepte între punctele ei, iar prima și ultima linie sunt prelungite dincolo de capetele curbei. O pompă fără curbă indicată nu adaugă nicio sarcină. Curba nu este întreruptă acolo unde sarcina ajunge la zero, deci un debit mai mare decât poate oferi curba dă o sarcină negativă. Soluția este o pompă mai mare sau o cerință mai mică, nu o altă curbă.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Ajutor pentru coloanele tabelului';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Clic pe antet</td><td>Selectare coloană</td></tr><tr><td>Ctrl+clic sau Shift+clic pe alt antet</td><td>Adaugă sau extinde selecția de coloane</td></tr><tr><td>Trageți sau folosiți <strong>Gestionare coloane…</strong> din meniul clic-dreapta sau ⋮</td><td>Mută (reordonează) coloana (coloanele) selectată(e)</td></tr><tr><td>Treceți cu indicatorul peste colțul de sus al unui antet, sau selectați ori navigați cu Tab într-un antet</td><td>Meniul ⋮ și săgeata de sortare.</td></tr><tr><td>Clic-dreapta pe antet sau meniul ⋮ din colțul din dreapta sus al antetului</td><td>Ascunde, <strong>Afișează tot</strong>, sau Gestionează vizibilitatea și ordinea</td></tr><tr><td>Pictograma săgeată din colțul din dreapta sus al antetului</td><td>Sortare după coloană</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Comenzi rapide de la tastatură pentru tabel';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Tastele săgeți</td><td>Navigare.</td></tr><tr><td>Tab, Enter</td><td>Finalizează introducerea și trece o celulă la dreapta (Tab) sau în jos (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Trece o celulă înapoi (Shift+Tab) sau în sus (Shift+Enter).</td></tr><tr><td>Shift+tastele săgeți</td><td>Extinde selecția.</td></tr><tr><td>Ctrl+C</td><td>Copiază selecția.</td></tr><tr><td>Ctrl+D</td><td>Completează selecția în jos, de la rândul de sus.</td></tr><tr><td>Ctrl+Enter</td><td>Completează selecția cu valoarea celulei active.</td></tr><tr><td>Ctrl+A</td><td>Selectează întregul tabel.</td></tr><tr><td>Ctrl+Shift+V</td><td>Lipește ca text simplu, după poziție, începând din celulă. Singura lipire care poate schimba un ID.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Comută la fila următoare sau la cea precedentă, fie tabel, fie grafic.</td></tr><tr><td><strong>Delete</strong></td><td>Golește celula activă. Pentru a goli un interval selectat, faceți clic dreapta și alegeți <strong>Ștergere</strong>.</td></tr><tr><td>F2</td><td>Deschide o celulă pentru editare.</td></tr><tr><td>Esc</td><td><strong>Anulează</strong> o editare.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Limitele benzilor de culoare rămân aceleași';
$ec_lang['lpn_notes_color_def']='<strong>Limitele benzilor de culoare</strong> sunt stabilite atunci când este aleasă o metodă de clasificare a datelor. Ele nu sunt stabilite din nou la fiecare pas de timp, pentru că asta ar face ca fiecare culoare să însemne altceva la fiecare pas, ceea ce nu ajută la vizualizarea unui sistem. Un scenariu arată limitele lui Bază. EPANET funcționează la fel. Pentru limite noi, alegeți din nou o metodă sau introduceți limite.';
$ec_lang['lpn_notes_engine_term']='Ce versiune de EPANET rulează această pagină';
$ec_lang['lpn_notes_engine_def']='Rezolvitorul EPANET de pe această pagină este OWA-EPANET 2.3.5, lansat pe 20 februarie 2025. EPANET este dezvoltat de Open Water Analytics, o comunitate care colaborează cu Agenția pentru Protecția Mediului a Statelor Unite (EPA), care a lansat versiunea 2.2.0 în decembrie 2019. Raportul de rulare îl numește 2.3.05, deoarece motorul scrie ultimul număr pe două cifre. Ajunge pe această pagină prin epanet-js 0.9.0, de Luke Butler, sub licența MIT, și rulează în browserul dvs.: rețeaua dvs. nu este trimisă niciodată nicăieri pentru a fi rezolvată.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Exemplu pe Net1: o pompă dincolo de curba ei';
$ec_lang['lpn_guide_nt_example_def']='Deschideți exemplul Net1 și alegeți <strong>Apă</strong>, <strong>Biblioteci</strong>. Curba 1, Pump Curve for Pump 9, are un punct, 1500 gpm la 250 ft. Sarcina la debit zero este 333,3 ft, iar debitul maxim este 3000 gpm. La 3500 gpm, care este dincolo de capătul curbei, curba dă o sarcină de −120,4 ft. Rezolvitorul EPANET raportează aceeași sarcină, o pierdere de 120,4 ft pe pompă, și avertizează că pompele nu pot livra suficient debit sau suficientă sarcină.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Deschideți exemplul Net1, apăsați Ctrl+K și tastați critic. Meniuri arată rândul <strong>Analiza criticității…</strong> la <strong>Apă</strong>, <strong>Analiză</strong>. Casete arată intrările care îl menționează, printre ele <strong>Găsire și înlocuire</strong>, <strong>Analiza debitului de incendiu</strong> și <strong>Analiza criticității</strong>, precum și această intrare. Alegerea rândului arată unde se află <strong>Analiza criticității…</strong> în meniul <strong>Analiză</strong> și nu o rulează.</p>';
$ec_lang['lpn_id_invalid']='Introduceți un ID fără spații și fără ghilimele.';
$ec_lang['lpn_id_taken']='Acel ID este deja folosit.';
$ec_lang['lpn_diag_no_fixed_head']='Adăugați un rezervor sau un bazin. Rețeaua are nevoie de cel puțin un nivel de apă cunoscut înainte de a putea fi rezolvată.';
$ec_lang['lpn_diag_dangling_link']='O conductă sau o pompă se conectează la un nod care nu mai există:';
$ec_lang['lpn_diag_unreachable']='Aceste noduri nu au niciun traseu către un rezervor sau bazin:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Omise din această rulare deoarece niciun traseu nu duce de la ele la un rezervor sau bazin: {ids}';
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
$ec_lang['lpn_engine_fetching']='Se descarcă rezolvitorul EPANET. Este descărcat o singură dată și apoi stocat pe acest dispozitiv, deci funcționează ulterior offline.';
$ec_lang['lpn_engine_ready']='Rezolvitorul EPANET se află acum pe acest dispozitiv și funcționează offline.';
$ec_lang['lpn_engine_unavailable']='Rezolvitorul EPANET, necesar pentru rezolvarea acestei rețele, nu a putut fi descărcat. După o conectare la internet, rezolvitorul este stocat pe acest dispozitiv.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Această rețea nu poate fi rezolvată fără rezolvitorul EPANET. {reason}';
$ec_lang['lpn_engine_needed_loading']='Se încarcă rezolvitorul EPANET în timp ce construiți. Rezultatele vor fi disponibile după încărcarea completă.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Progresul încărcării rezolvitorului';
$ec_lang['lpn_engine_wait']='Se încarcă rezolvitorul. Rezultatele sunt întârziate momentan. Continuați să lucrați.';
$ec_lang['lpn_engine_wait_pct']='Rezolvitor încărcat {percent}%.';
$ec_lang['lpn_engine_wait_bytes']='Rezolvitor: {kb} KB încărcați până acum. Totalul nu este disponibil, deci procentul de finalizare este necunoscut.';
$ec_lang['lpn_engine_needed_failed']='Rezolvitorul EPANET nu a fost încă încărcat, nu poate fi încărcat, iar această rețea poate fi rezolvată doar de el. Va fi încărcat atunci când sunteți conectat la internet.';
$ec_lang['lpn_engine_needed_failed_why']='Această rețea poate fi rezolvată doar de rezolvitorul EPANET. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Aceste vane sunt conectate direct la un rezervor sau la un bazin, care fixează linia piezometrică în acel nod, deci vana nu are nimic de controlat. Introduceți o conductă scurtă între vană și rezervor sau bazin:';
$ec_lang['lpn_diag_not_converged']='Nu s-a găsit nicio soluție. Verificați dacă există valori imposibile în realitate, cum ar fi un diametru zero.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Rezolvarea nu a convers. Aceste numere sunt din ultima iterație, nu un răspuns. Nu le folosiți.';
$ec_lang['lpn_diag_not_converged_trials']='S-a oprit după {iterations} iterații.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='S-a oprit după {iterations} iterații la o eroare relativă de {error}, care nu a atins setarea de Precizie de {accuracy}.';
$ec_lang['lpn_field_roughness']='Rugozitate';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Coeficientul Hazen-Williams C. Un număr mai mare înseamnă o conductă mai netedă: aproximativ 150 pentru plastic nou, 130 pentru oțel sau fontă nouă și 100 pentru conductă veche.';
$ec_lang['lpn_field_length']='Lungime';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Lungimea conductei. Când Automat este bifat, lungimea este măsurată de-a lungul pantei: lungimea desenată combinată cu diferența de cotă dintre cele două noduri de capăt.';
$ec_lang['lpn_field_from']='De la';
$ec_lang['lpn_field_to']='La';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Niciun nod nu are ID-ul {id}.';
$ec_lang['lpn_link_end_same']='De la și Până la trebuie să fie noduri diferite.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Împărțiți conducta {id} la acest nod?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, vârful {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} plasat în locul lui {target}. Cele două noduri nu sunt conectate.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} mutat în locul lui {target}. Cele două noduri nu sunt conectate.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, punctul {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Tipul vanei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Tipul vanei. O vană de reglaj (TCV) aplică o pierdere fixă. PRV, PSV și FCV mențin o presiune sau un debit și se deschid complet, se închid sau se închid parțial pe măsură ce condițiile hidraulice se schimbă. O PBV elimină o presiune fixă, iar o GPV urmează o curbă de pierdere de sarcină. Tipurile controlează proprietăți hidraulice diferite, deci setările pot fi pierdute la schimbarea tipului.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Reglaj (TCV)';
$ec_lang['lpn_valve_type_prv']='Reducătoare de presiune (PRV)';
$ec_lang['lpn_valve_type_psv']='Susținătoare de presiune (PSV)';
$ec_lang['lpn_valve_type_fcv']='Control debit (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Cădere fixă de presiune (PBV)';
$ec_lang['lpn_valve_type_gpv']='Uz general (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Cădere de presiune';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='Presiunea pe care o elimină vana. O vană cu cădere fixă de presiune elimină întotdeauna exact această presiune, indiferent de sensul de curgere a apei. Este o cădere pe vană, nu o presiune de menținut.';
$ec_lang['lpn_inp_drop_gpv_curve']='Această vană face trimitere la o curbă de pierdere de sarcină care nu se află în fișier. Vana a fost importată fără curbă, deci rămâne complet deschisă până când este aleasă o curbă.';
$ec_lang['lpn_gpv_curve_source']='Curbă de pierdere de sarcină a vanei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='Curba din caseta Biblioteci care dă pierderea de sarcină prin această vană la fiecare debit. Mai multe vane pot folosi aceeași curbă, iar editarea ei acolo le schimbă pe toate.';
$ec_lang['lpn_field_valve_setting_pressure']='Presiune de reglare';
$ec_lang['lpn_field_valve_setting_pressure_tip']='O vană reducătoare de presiune menține presiunea pe partea aval la sau sub această valoare. O vană susținătoare de presiune menține presiunea pe partea amonte la sau peste această valoare.';
$ec_lang['lpn_field_valve_setting_flow']='Debit de reglare';
$ec_lang['lpn_field_valve_setting_flow_tip']='Debitul maxim prin vană. Când debitul este mai mic decât această valoare, vana este complet deschisă și nu adaugă nicio pierdere.';
$ec_lang['lpn_field_valve_setting']='Setare';
$ec_lang['lpn_field_valve_setting_loss']='Coeficient de pierdere';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Sarcina eliminată de vana de reglaj, ca multiplu al sarcinii de viteză. Folosiți 0 pentru o vană complet deschisă. Această singură valoare reprezintă întreaga pierdere a unei vane de reglaj.';
$ec_lang['lpn_field_valve_diameter_tip']='Diametrul deschiderii vanei. Viteza prin vană este calculată din acest diametru, iar pierderea din acea viteză.';
$ec_lang['lpn_field_valve_km_tip']='Pierderea prin corpul vanei când vana este complet deschisă, în plus față de orice pierdere dată de setarea vanei. Este exprimată ca multiplu al sarcinii de viteză. Folosiți 0 pentru a o ignora.';
$ec_lang['lpn_field_km']='Coeficient de pierdere locală, k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Pierdere locală, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Curbă de sarcină a pompei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='Curba din caseta Biblioteci care dă sarcina pe care această pompă o adaugă la fiecare debit. Mai multe pompe pot folosi aceeași curbă, iar editarea ei acolo le schimbă pe toate.';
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
$ec_lang['lpn_field_desc']='Descriere';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Marcaj';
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
$ec_lang['lpn_field_tag_tip']='Un marcaj poate avea orice semnificație doriți, cum ar fi o zonă de presiune sau un ordin de lucru. Niciun calcul de aici sau din EPANET nu îl citește. Un marcaj este un singur cuvânt: EPANET se oprește din citire la primul spațiu, deci un spațiu este refuzat pe măsură ce îl tastați. Este păstrat la import și la export în fișierul EPANET.';
$ec_lang['lpn_pump_effic_curve']='Curbă de eficiență a pompei';
$ec_lang['lpn_pump_effic_curve_tip']='Curba din caseta Biblioteci care arată cât de eficientă este această pompă la fiecare debit. Mai multe pompe pot folosi aceeași curbă, iar modificarea ei acolo le schimbă pe toate. Această pompă păstrează doar referința; punctele în sine sunt citite și editate la Biblioteci, Curbe.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Nicio curbă aleasă';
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
$ec_lang['lpn_curve_kind_head']='Sarcină pompă';
$ec_lang['lpn_curve_kind_effic']='Eficiență pompă';
$ec_lang['lpn_curve_kind_volume']='Volum bazin';
$ec_lang['lpn_curve_kind_headloss']='Pierdere de sarcină vană';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Tip nespecificat';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Volum';
$ec_lang['lpn_pump_effic_col']='Eficiență';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Această pompă nu are nicio curbă de eficiență aleasă, deci funcționează la eficiența stabilită pentru întreaga rețea, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Această pompă indică o curbă de eficiență numită {name}, pe care nimic din acest proiect nu o definește, deci funcționează la eficiența stabilită pentru întreaga rețea, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Mod: Selectare. Selectați un element, o etichetă sau un Text pentru a-l vedea sau modifica. Trageți pentru a muta un nod, o etichetă sau un Text. Folosiți instrumentul Vârfuri pentru a adăuga sau elimina îndoiturile unei conducte.';
$ec_lang['lpn_mode_delete']='Mod: Ștergere. Faceți clic pe un element de pe hartă pentru a-l șterge.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Mod: Vârfuri. Vârfurile fiecărei conducte sunt afișate ca mici mânere pătrate. Specificați un punct pe o conductă pentru a adăuga un vârf, selectați un mâner pentru a-l elimina sau trageți un mâner pentru a-l muta. Nimic altceva de pe hartă nu poate fi modificat în acest mod.';
$ec_lang['lpn_mode_zoom_window']='Mod: Zoom fereastră. Specificați două colțuri opuse ale unui dreptunghi pe hartă, sau trageți unul, pentru a mări zona respectivă.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Nu este selectat nimic. Selectați mai întâi un element pe hartă, apoi apăsați Delete.';
$ec_lang['lpn_mode_add_junction']='Mod: Adăugare joncțiune. Specificați o locație pe hartă pentru a plasa o joncțiune. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_reservoir']='Mod: Adăugare rezervor. Specificați o locație pe hartă pentru a plasa un rezervor. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_tank']='Mod: Adăugare bazin. Specificați o locație pe hartă pentru a plasa un bazin. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_pipe']='Mod: Adăugare conductă. Selectați un nod de start, apoi un nod de final, pentru a le conecta. Specificați puncte în spațiu liber între ele pentru a îndoi linia, sau apăsați Escape pentru a începe din nou. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_pump']='Mod: Adăugare pompă. Selectați un nod de start, apoi un nod de final, pentru a le conecta. Specificați puncte în spațiu liber între ele pentru a îndoi linia, sau apăsați Escape pentru a începe din nou. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_valve']='Mod: Adăugare vană. Selectați un nod de start, apoi un nod de final, pentru a le conecta. Specificați puncte în spațiu liber între ele pentru a îndoi linia, sau apăsați Escape pentru a începe din nou. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Mod: Adăugare Text. Specificați o locație pe hartă pentru a plasa un Text. Specificați o locație lângă un nod pentru a atașa Textul la acel nod. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_chain']='Mod: Lanț joncțiune-conductă. Specificați un punct pe hartă pentru a adăuga o joncțiune, apoi specificați fiecare punct următor pentru a adăuga o conductă și o joncțiune. Specificați un nod existent pentru a continua de la el. Apăsați Escape pentru a încheia lanțul. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_mode_add_shape']='Mod: Adăugare Figură. Specificați fiecare punct. Specificați din nou ultimul punct sau apăsați Enter pentru a termina; specificați primul punct pentru a închide un poligon.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Folosiți acest mod pentru a selecta, muta și trage elemente și Texte pe hartă sau pentru a deplasa harta. Acesta este modul implicit. Apăsați Esc o dată pentru a anula acțiunea în curs; apăsați Esc din nou pentru a goli selecția.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Schimbarea metodei de frecare nu modifică numerele de rugozitate deja introduse pe conductele dvs., iar o rugozitate pentru o metodă nu are sens pentru alta. Verificați fiecare conductă după aceasta. Schimbați oricum?';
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
$ec_lang['lpn_field_closed']='Închisă';
$ec_lang['lpn_field_closed_tip']='Închideți această conductă pentru ca apa să nu poată trece prin ea. Conducta rămâne pe hartă și își păstrează toate numerele și poate fi deschisă din nou oricând.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Longitudine';
$ec_lang['lpn_field_lat']='Latitudine';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Nord';
$ec_lang['lpn_field_easting']='Est';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='N';
$ec_lang['lpn_field_easting_abbr']='E';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='Lat';
$ec_lang['lpn_field_lon_abbr']='Long';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='Introduceți o locație în coordonate pentru a amplasa exact acest nod. Într-un scenariu, această locație se aplică doar în acel scenariu, ca la tragere; în Bază, amplasează nodul în fiecare scenariu.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='Aceasta este în afara hărții. Latitudinea Pseudo Mercator variază de la -85,05 la 85,05, iar longitudinea de la -180 la 180.';
$ec_lang['lpn_field_text_size']='Factor de mărime';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Arată la toate nivelurile de zoom';
$ec_lang['lpn_field_text_all_zoom_tip']='Păstrează acest text pe desen oricât de mult micșorați. Debifați pentru a ascunde textul împreună cu celelalte etichete de îndată ce vizualizarea este mai largă decât pragul de etichetare stabilit la Hartă.';
$ec_lang['lpn_tool_labels']='Etichete';
$ec_lang['lpn_labels_heading_node']='Etichete noduri';
$ec_lang['lpn_labels_heading_link']='Etichete legături';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Aplică la toate';
$ec_lang['lpn_settings_apply_to_all_tip']='Fiecare element de acest tip deja desenat are prefixul ID-ului înlocuit cu acest text. Fiecare își păstrează numărul de la sfârșitul ID-ului. Un ID care nu se termină într-un număr nu este modificat.';
$ec_lang['lpn_confirm_apply_prefix']='Redenumiți {n} elemente astfel încât ID-urile lor să înceapă cu {prefix}? Fiecare își păstrează numărul de la sfârșitul ID-ului.';
$ec_lang['lpn_prefix_applied']='Elemente redenumite: {n}. Elemente nemodificate: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Text adăugat după panta pierderii de sarcină pe etichetele hărții. Nu introduceți aici un semn de procent. Este adăugat automat când unitatea este procent.';
$ec_lang['lpn_labels_separator']='Text între valori';
$ec_lang['lpn_labels_separator_tip']='Text între o proprietate și următoarea pe o etichetă. Un spațiu în mod implicit.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Ordinea de omitere';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='Ordinea în care valorile sunt eliminate atunci când o etichetă nu încape. Valoarea numerotată 1 este eliminată prima. Când rămâne o singură valoare și două etichete tot se suprapun, una dintre ele este ascunsă: cea cu cerința mai mică, cu presiunea mai apropiată de mijlocul intervalului sau cu cota ori sarcina mai apropiată numeric de nodurile vecine.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Pref.';
$ec_lang['lpn_labels_col_after']='Suf.';
$ec_lang['lpn_labels_col_decimals']='Zecimale';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='Ordinea în care apar valorile pe o etichetă. Valoarea numerotată 1 vine prima: în partea de sus a unei etichete stivuite, și la începutul unei etichete pe o singură linie.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Folosește unități';
$ec_lang['lpn_labels_use_units_tip']='Selectați pentru a arăta unitatea în caseta După și pe etichetă și pentru a o actualiza când unitățile se schimbă. Debifați pentru a introduce un text După personalizat.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Stare inițială';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Culori noduri';
$ec_lang['lpn_settings_sym_link_colors']='Culori legături';
$ec_lang['lpn_field_id']='ID';
$ec_lang['lpn_backdrop_menu']='Imagine de fundal…';
$ec_lang['lpn_backdrop_add']='Adăugare';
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
$ec_lang['lpn_backdrop_scale']='Scalare prin indicare';
$ec_lang['lpn_backdrop_scale_entry']='Scalare din fișier de georeferențiere sau din dimensiunea unui pixel de pe hartă';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Scalează din dimensiunea actuală, în jurul unui punct ales de dvs.';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Specificați punctul de pe imaginea de fundal care trebuie să rămână pe loc.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Scalați față de dimensiunea actuală. 1 o păstrează neschimbată, 1.1 o mărește cu 10%, 0.9 o micșorează cu 10%.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Introduceți dimensiunea unui pixel de pe hartă sau lipiți conținutul complet al fișierului de georeferențiere al imaginii';
$ec_lang['lpn_backdrop_scale_entry_bad']='Introduceți un singur număr pentru dimensiunea unui pixel de pe hartă, sau lipiți toate cele șase linii ale unui fișier de georeferențiere.';
$ec_lang['lpn_backdrop_wld_bad']='Acest fișier de georeferențiere rotește, oglindește sau întinde neuniform imaginea. Harta poate doar să mute o imagine și să o redimensioneze cu același factor pe ambele direcții, așa că fișierul nu a fost utilizat.';
$ec_lang['lpn_backdrop_unreadable']='Browserul dumneavoastră nu poate afișa această imagine. Salvați-o ca PNG sau JPEG și adăugați-o din nou.';
$ec_lang['lpn_backdrop_position']='Mutare';
$ec_lang['lpn_backdrop_remove']='Eliminare';
$ec_lang['lpn_backdrop_remove_confirm']='Eliminați imaginea de fundal?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Harta lumii…';
$ec_lang['lpn_map_attach_tip']='Atașează harta lumii la acest proiect fără a-l schimba în niciun alt fel.';
$ec_lang['lpn_map_attach_add']='Atașează';
$ec_lang['lpn_map_attach_readjust']='Reajustează';
$ec_lang['lpn_map_attach_readjust_tip']='Revino la Pasul 2 al procesului de atașare a hărții.';
$ec_lang['lpn_map_attach_scale_from']='Scalează de la dimensiunea actuală…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Scalează harta de la dimensiunea sa actuală, în jurul mijlocului desenului dvs. 1 o păstrează la fel, 1,1 o face cu 10% mai mare, 0,9 o face cu 10% mai mică.';
$ec_lang['lpn_map_attach_scale_from_bad']='Introduceți un singur număr mai mare decât zero.';
$ec_lang['lpn_map_attach_scale_from_done']='Harta este redimensionată, iar desenul dvs. și fiecare coordonată din el rămân exact cum erau.';
$ec_lang['lpn_map_attach_none']='Nu există încă nicio hartă a lumii atașată la acest proiect. Folosiți mai întâi Hartă, Harta lumii, Atașează.';
$ec_lang['lpn_map_attach_remove']='Detașează';
$ec_lang['lpn_map_attach_remove_tip']='Detașează harta lumii. Nu afectează rețeaua.';
$ec_lang['lpn_map_attach_done']='Harta lumii este acum afișată în spatele desenului, iar proiectul rămâne neschimbat. Folosiți Hartă, Harta lumii, Detașează pentru a o elimina.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='Harta lumii este detașată, iar rețeaua nu este afectată.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Desenul se află pe o hartă a întregii lumi, în ocean, la latitudine zero și longitudine zero. Găsiți mai întâi locația proiectului: deplasați și măriți harta din spatele desenului, căutați un nume de loc sau introduceți o latitudine și o longitudine. Desenul în sine nu se mișcă.';
$ec_lang['lpn_mapgeo_step1']='Pasul 1 din 2: găsiți locația proiectului';
$ec_lang['lpn_mapgeo_step2']='Pasul 2 din 2: potriviți harta din spatele desenului dvs.';
$ec_lang['lpn_mapgeo_hint1']='Deplasați și măriți harta din spatele desenului, căutați un loc sau introduceți o latitudine și o longitudine. Apoi apăsați Plasează aproximativ.';
$ec_lang['lpn_mapgeo_readjust_intro']='Desenul se află unde l-ați plasat ultima dată. Pentru a-l muta în altă parte, deplasați și măriți harta din spatele desenului, căutați un nume de loc sau introduceți o latitudine și o longitudine. Desenul în sine nu se mișcă.';
$ec_lang['lpn_mapgeo_hint2']='Trageți oriunde pentru a glisa harta sub desenul dvs. Desenul dvs. și fiecare coordonată din el rămân exact unde sunt. Apăsați Georeferențiază aici când harta este corectă.';
$ec_lang['lpn_mapgeo_gestures']='Zoom mișcă desenul și harta împreună, pentru a arăta cât de bine se aliniază. Tragerea mișcă doar harta.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Rotește harta';
$ec_lang['lpn_mapgeo_dial_turn_read']='{d} grade';
$ec_lang['lpn_mapgeo_dial_size']='Dimensiunea hărții';
$ec_lang['lpn_mapgeo_dial_size_read']='de {f} ori';
$ec_lang['lpn_mapgeo_dial_help']='Glisați cele două bare sau introduceți numere în casetele de deasupra lor, pentru a mări sau micșora harta și pentru a o roti. Mijlocul fiecărei bare păstrează potrivirea din pasul 1, deci o dimensiune de 1 și o rotație de 0 înseamnă nicio schimbare. Tastele săgeți funcționează pentru ambele.';
$ec_lang['lpn_mapgeo_place']='Plasează aproximativ';
$ec_lang['lpn_mapgeo_finish']='Georeferențiază aici';
$ec_lang['lpn_mapgeo_cancelled']='Harta lumii este restabilită la poziția anterioară, iar desenul nu a fost mutat.';
$ec_lang['lpn_mapgeo_locked']='Finalizați cu butonul Georeferențiază aici, sau apăsați Anulare, înainte de a schimba proiectele sau de a salva. Harta lumii este încă în curs de plasare.';
$ec_lang['lpn_backdrop_scale_prompt1']='Specificați două puncte pe imaginea de fundal, cum ar fi cele două capete ale unei scări grafice. Apoi introduceți distanța reală dintre ele.';
$ec_lang['lpn_backdrop_scale_prompt2']='Distanța reală dintre cele două puncte';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Specificați punctul de bază (pe imagine) pentru mutare.';
$ec_lang['lpn_backdrop_position_prompt2']='Alegeți metoda pentru punctul de destinație, apoi apăsați Continuare.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Se ajustează imaginea de fundal.';
$ec_lang['lpn_backdrop_target_label']='Mută acel punct la:';
$ec_lang['lpn_backdrop_target_node']='Un nod';
$ec_lang['lpn_backdrop_target_free']='Orice punct de pe hartă';
$ec_lang['lpn_backdrop_target_coords']='Coordonate pe care le introduceți';
$ec_lang['lpn_backdrop_coords_prompt']='Introduceți coordonatele X,Y la care ar trebui să se mute acel punct';
$ec_lang['lpn_backdrop_continue']='Continuare';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Setări';
$ec_lang['lpn_settings_show_titles']='Afișează titlurile paginii';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Ascunde aceste titluri';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Afișează ajutorul de selecție';
$ec_lang['lpn_settings_area_hint_tip']='Afișează indicația de pe hartă care dă pasul următor în timp ce selectați o zonă.';
$ec_lang['lpn_settings_hover_card']='Arată toate proprietățile la trecerea cursorului';
$ec_lang['lpn_settings_hover_card_tip']='Țineți cursorul pe un nod, o legătură sau un abonat pentru a-i vedea toate proprietățile formatate așa cum este specificat în Setări, la orice scară, indiferent dacă eticheta încape pe hartă. Aceasta este o setare pentru acest browser, nu pentru proiect.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Arată marcajele valorilor specifice pe hartă';
$ec_lang['lpn_settings_override_marks_tip']='Arată inelul auriu pe un element cu o valoare specifică în scenariul deschis și inelul gri întrerupt pe un element care moștenește una. Panoul Tabele marchează valorile specifice în ambele cazuri. Hartă, Hartă curată ascunde inelele cât timp este bifat. Aceasta este o setare pentru acest browser, nu pentru proiect.';
$ec_lang['lpn_clean_map']='Hartă curată';
$ec_lang['lpn_clean_map_tip']='Bifat: butoanele de zoom, butonul de hartă stradală și satelit, linia Mod, mesajele și butonul Mesaje, butonul de feedback și inelele valorilor specifice sunt ascunse. Debifat: sunt afișate. Rămâne pe hartă numai un mesaj care spune că o rulare nu a dat niciun răspuns. Mesajele ascunse sunt totuși păstrate, iar Mesaje le arată din nou când acest lucru este debifat. Aceasta este o setare pentru acest browser, nu pentru proiect.';
$ec_lang['lpn_settings_theme']='Temă';
$ec_lang['lpn_settings_theme_tip']='Alegeți aspectul paginii: culorile ei și, în unele teme, formele și tipul de literă. Fiecare card arată tema pe această pagină înainte de a fi aleasă. Sistem urmează setarea dispozitivului. Pe ecran, harta urmează și ea tema; paginile tipărite, capturile de ecran și fișierele exportate sunt întotdeauna desenate în Luminos. Aceasta este o setare pentru acest browser, nu pentru proiect.';
$ec_lang['lpn_theme_system']='Sistem';
$ec_lang['lpn_theme_light']='Luminoasă';
$ec_lang['lpn_theme_dark']='Întunecată';
$ec_lang['lpn_settings_id_prefixes']='Prefixe ID';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Valori la creare';
$ec_lang['lpn_settings_defaults_note']='Folosite pentru elementele pe care le creați de acum înainte. Elementele existente nu sunt modificate.';
$ec_lang['lpn_settings_push_note']='Sunt aplicate doar proprietățile ale căror etichete sunt afișate în acest moment.';
$ec_lang['lpn_settings_push_btn']='Aplică aceste valori pentru elemente noi la fiecare element existent';
$ec_lang['lpn_push_confirm']='Înlocuiți aceste proprietăți la fiecare element existent cu valorile stabilite acum pentru elementele noi? Valorile pe care le-ați introdus vor fi suprascrise. Puteți anula această acțiune.';
$ec_lang['lpn_push_properties']='Proprietăți:';
$ec_lang['lpn_push_assets']='Noduri și conducte:';
$ec_lang['lpn_push_none_displayed']='Nicio valoare inițială nu este afișată ca etichetă în acest moment, deci nu este nimic de aplicat. Activați etichetele pentru proprietățile dorite în panoul Etichete, apoi încercați din nou.';
$ec_lang['lpn_push_nothing']='Niciun element existent nu are vreuna dintre proprietățile care se aplică.';
$ec_lang['lpn_push_no_change']='Fiecare element are deja aceste valori, deci nimic nu s-ar schimba.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Proprietăți personalizate';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Proprietăți definite de utilizator. Stocate cu proiectul și scenariile, ca toate celelalte proprietăți.';
$ec_lang['lpn_cp_design']='Proiectare';
$ec_lang['lpn_cp_design_tip']='Un rând pentru fiecare proprietate personalizată, iar fiecare se deschide pentru a arăta: Cheie, Etichetă, Se aplică la, Validează ca, Permite sau restricționează, câmpul de caractere numit de această alegere, Limită inferioară a lungimii, Limită superioară a lungimii, Limită inferioară, Limită superioară.';
$ec_lang['lpn_cp_add']='Adaugă proprietate personalizată';
$ec_lang['lpn_cp_add_tip']='Adaugă un rând în tabelul de proiectare și îl deschide pentru editare.';
$ec_lang['lpn_cp_remove_tip']='Elimină această proprietate personalizată din lista de proprietăți personalizate. Valorile deja introduse pe elemente rămân în proiect și revin dacă o proprietate cu aceeași cheie este definită din nou.';
$ec_lang['lpn_cp_none']='Nicio proprietate personalizată nu este încă proiectată.';
$ec_lang['lpn_cp_unnamed']='Nedenumită încă';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Cheie';
$ec_lang['lpn_cp_key_tip']='Cheie: O proprietate este stocată sub acest nume. Spațiile nu sunt permise, iar un prefix este adăugat automat pentru ca cheia dvs. să nu poată intra niciodată în coliziune cu un câmp predefinit.';
$ec_lang['lpn_cp_label']='Etichetă';
$ec_lang['lpn_cp_label_tip']='Etichetă: Apare în caseta de proprietăți, în Găsire și la capul unei coloane de tabel.';
$ec_lang['lpn_cp_applies']='Se aplică la';
$ec_lang['lpn_cp_applies_tip']='Se aplică la: Listă de prefixe de ID separate prin virgulă, pentru elementele care folosesc această proprietate, de exemplu J,L,R.';
$ec_lang['lpn_cp_validate']='Validează ca';
$ec_lang['lpn_cp_validate_tip']='Validează ca: Formatul pe care trebuie să-l aibă o valoare validă. Regulile de scriere se aplică doar alfabetului englez. Alegeți Nu valida pentru a accepta orice valoare.';
$ec_lang['lpn_cp_restrict']='Restricționează aceste caractere';
$ec_lang['lpn_cp_restrict_tip']='Restricționează aceste caractere:';
$ec_lang['lpn_cp_allow_tip']='Permite doar aceste caractere:';
$ec_lang['lpn_cp_characters_tip']='„@” înseamnă orice literă; „#” înseamnă orice cifră, iar „-”, „.” și „,” trebuie enumerate separat dacă sunt permise; iar orice spațiu alb trebuie să se afle între alte caractere.';
$ec_lang['lpn_cp_restrict_mode']='Permite sau restricționează';
$ec_lang['lpn_cp_restrict_mode_tip']='Permite sau restricționează: Caracterele date sunt fie singurele pe care o valoare le poate folosi, fie cele pe care nu le poate folosi.';
$ec_lang['lpn_cp_restrict_allow']='Permite doar aceste caractere';
$ec_lang['lpn_cp_minlength']='Limită inferioară a lungimii';
$ec_lang['lpn_cp_minlength_tip']='Limită inferioară a lungimii: Orice intrare mai scurtă este semnalată. Folosiți-o pentru a găsi intrările goale și incomplete.';
$ec_lang['lpn_cp_length']='Limită superioară a lungimii';
$ec_lang['lpn_cp_length_tip']='Limită superioară a lungimii: Orice intrare mai lungă este semnalată.';
$ec_lang['lpn_cp_low']='Limită inferioară';
$ec_lang['lpn_cp_low_tip']='Limită inferioară: Aceasta este cea mai mică valoare pe care o așteptați. Numerele sunt comparate ca numere, iar textul în ordine alfabetică.';
$ec_lang['lpn_cp_high']='Limită superioară';
$ec_lang['lpn_cp_high_tip']='Limită superioară: Aceasta este cea mai mare valoare pe care o așteptați. Numerele sunt comparate ca numere, iar textul în ordine alfabetică.';
$ec_lang['lpn_cp_val_none']='Nu valida';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Număr .';
$ec_lang['lpn_cp_val_number_comma']='Număr ,';
$ec_lang['lpn_cp_val_integer']='Întreg';
$ec_lang['lpn_cp_val_upper']='MAJUSCULE';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} Valoarea este păstrată exact așa cum ați introdus-o.';
$ec_lang['lpn_valwarn_diameter']='Diametrul unei conducte sau al unei vane este în mod normal între {min} și {max} {unit}. Verificați numărul și unitatea diametrului.';
$ec_lang['lpn_valwarn_hw']='Un C Hazen-Williams este în mod normal între {min} și {max}. Un număr în afara acestui interval este adesea o rugozitate destinată altei metode de frecare.';
$ec_lang['lpn_valwarn_manning']='Un n Manning este în mod normal între {min} și {max}. Un număr în afara acestui interval este adesea o rugozitate destinată altei metode de frecare.';
$ec_lang['lpn_valwarn_dw']='Rugozitatea Darcy-Weisbach este în mod normal mai mare decât 0 și cel mult {max} {unit}. Un număr mai mare este adesea un C Hazen-Williams sau un n Manning.';
$ec_lang['lpn_valwarn_positive']='EPANET nu acceptă aici zero sau un număr negativ.';
$ec_lang['lpn_valwarn_negative']='EPANET nu acceptă aici un număr negativ.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET nu acceptă acest bazin. Cea mai mică adâncime a apei nu trebuie să depășească adâncimea apei, iar adâncimea apei nu trebuie să depășească cea mai mare adâncime a apei.';
$ec_lang['lpn_cp_bad_number']='Această valoare nu este un număr, așa cum se cere pentru această proprietate.';
$ec_lang['lpn_cp_bad_integer']='Această valoare nu este un număr întreg, așa cum se cere pentru această proprietate.';
$ec_lang['lpn_cp_bad_case']='Această valoare nu este scrisă cu MAJUSCULE, așa cum se cere pentru această proprietate.';
$ec_lang['lpn_cp_bad_chars']='Această valoare folosește un caracter pe care această proprietate nu îl permite.';
$ec_lang['lpn_cp_bad_space']='Spațiul alb este permis doar între alte caractere.';
$ec_lang['lpn_cp_bad_minlength']='Această valoare este mai scurtă decât permite această proprietate.';
$ec_lang['lpn_cp_bad_length']='Această valoare este mai lungă decât permite această proprietate.';
$ec_lang['lpn_cp_bad_low']='Această valoare este sub limita inferioară a acestei proprietăți.';
$ec_lang['lpn_cp_bad_high']='Această valoare este peste limita superioară a acestei proprietăți.';
$ec_lang['lpn_cp_key_needed']='Dați acestei proprietăți personalizate o cheie fără spații.';
$ec_lang['lpn_cp_key_taken']='O altă proprietate personalizată folosește deja acea cheie.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Scenariu';
$ec_lang['lpn_scenario_base']='Bază';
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
$ec_lang['lpn_scenario_overrides']='Nr. de valori specifice';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='Inelul auriu înseamnă că acest element are o valoare specifică în scenariul {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='Inelul gri întrerupt înseamnă că scenariul {name} moștenește pentru acest element o valoare specifică de la scenariul său părinte sau de la o alternativă.';
$ec_lang['lpn_scenario_overrides_tip']='Fiecare valoare specifică este marcată pe hartă cu un inel auriu. Comutați la {base} sau la alt scenariu părinte pentru a vedea desenul fără ele.';
$ec_lang['lpn_scenario_menu']='Scenarii';
$ec_lang['lpn_scenario_tip']='Setul de valori pe care desenul le arată și pe care pagina le rezolvă acum. Faceți clic pentru a schimba scenariile, sau pentru a adăuga, redenumi sau șterge unul.';
$ec_lang['lpn_scenario_new']='Scenariu nou…';
$ec_lang['lpn_scenario_new_name']='Scenariul {n}';
$ec_lang['lpn_scenario_prompt_name']='Nume pentru acest scenariu';
$ec_lang['lpn_scenario_rename']='Redenumire scenariu…';
$ec_lang['lpn_scenario_delete']='Ștergere scenariu';
$ec_lang['lpn_scenario_delete_ask']='Ștergeți scenariul {name}? Desenul propriu-zis nu este modificat.';
$ec_lang['lpn_scenario_delete_goes']='Valorile lui specifice ({n}) sunt șterse odată cu el.';
$ec_lang['lpn_scenario_delete_stays']='Aceste alternative pe care le folosește rămân în proiect: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Scenariul {name} nu poate fi șters deoarece are copii: {list}. Ștergeți-i mai întâi sau mutați-i la alt părinte.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} este exclus din rețea în {scenario}. Rămâne pe desen și în celelalte scenarii.';
$ec_lang['lpn_scenario_delete_in_base']='Pentru a-l elimina din desen, ștergeți-l în scenariul {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} este șters. Făcea parte numai din {scenario}.';
$ec_lang['lpn_scenario_delete_blocked']='{id} nu este șters, deoarece legătura {link} se termină la el, iar acea legătură există și în afara scenariului {scenario}. Pentru a le șterge pe amândouă, ștergeți-le în scenariul {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Mod de bază';
$ec_lang['lpn_scenario_basic_tip']='Bifat: alternativele sunt ascunse și automate, fiecare scenariu își arată valorile specifice ca fiind ale lui, iar toate scenariile noi sunt copii ale scenariului Bază; Managerul de scenarii arată o listă de scenarii, iar tabelul Scenarii nu este afișat. Debifat: Managerul de scenarii își arată arborele, tabelul Scenarii este afișat, iar alternativele pot fi partajate între scenarii. Mod de bază este dezactivat când un proiect are relații între scenarii și alternative pe care Mod de bază nu le poate arăta.';
$ec_lang['lpn_scenario_basic_misfit']='Acest proiect are relații între scenarii și alternative care nu sunt compatibile cu Mod de bază al scenariilor, deci Mod de bază este dezactivat.';
$ec_lang['lpn_scenario_basic_misfit_base']='Scenariul Bază folosește o altă alternativă decât Bază.';
$ec_lang['lpn_scenario_copy']='Copiază scenariul';
$ec_lang['lpn_scenario_copy_tip']='Copiază scenariul deschis și valorile lui specifice și deschide copia.';
$ec_lang['lpn_scenario_copy_off']='Copiază scenariul funcționează în Mod de bază. Cu Mod de bază dezactivat, adăugați un scenariu și alegeți alternativele lui în tabelul Scenarii.';
$ec_lang['lpn_sm_title']='Manager de scenarii';
$ec_lang['lpn_sm_menu']='Manager de scenarii…';
$ec_lang['lpn_pane_tab_scenarios']='Scenarii';
$ec_lang['lpn_sm_col_parent']='Părinte';
$ec_lang['lpn_sm_add_child']='Adaugă copil';
$ec_lang['lpn_sm_add_base']='Adaugă bază';
$ec_lang['lpn_sm_add_base_tip']='Adaugă un alt scenariu Bază. Pornește ca o copie a lui Bază, cu propriile alternative, iar modificările ulterioare ale lui Bază nu îl schimbă.';
$ec_lang['lpn_sm_add_base_alt_tip']='Adaugă o altă alternativă Bază. Pornește ca o copie a valorilor lui Bază din această categorie, iar modificările ulterioare ale lui Bază nu o schimbă.';
$ec_lang['lpn_sm_delete']='Șterge elementul selectat. Un element folosit nu este șters.';
$ec_lang['lpn_sm_base_kept']='Baza unui arbore nu este ștearsă. O altă Bază adăugată cu Adaugă bază este ștearsă când nimic nu o folosește.';
$ec_lang['lpn_sm_rename']='Redenumire';
$ec_lang['lpn_sm_rename_alts_ask']='Redenumiți alternativele cu același nume?';
$ec_lang['lpn_sm_make_current']='Fă curent';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Acest scenariu este deja scenariul curent.';
$ec_lang['lpn_sm_none_selected']='Selectați mai întâi un element din arbore.';
$ec_lang['lpn_sm_base_named']='Baza unui arbore nu este redenumită.';
$ec_lang['lpn_sm_merge_up']='Îmbină în sus';
$ec_lang['lpn_sm_merge_up_tip']='Mută valorile specifice ale alternativei selectate într-o alternativă de deasupra ei în arbore. Alternativa selectată moștenește apoi acele valori.';
$ec_lang['lpn_sm_merge_up_root']='O alternativă Bază nu are nimic deasupra în care să se îmbine.';
$ec_lang['lpn_sm_merge_none']='Alternativa {name} nu are valori specifice de îmbinat.';
$ec_lang['lpn_sm_merge_pick']='În ce alternativă se îmbină valorile specifice ale lui {name}? Părintele ei este listat primul.';
$ec_lang['lpn_sm_merge_ask']='Mutați în sus valorile specifice ({n}) ale lui {name} în {target}? După aceea le moștenește în loc să le înlocuiască. Puteți anula acest lucru.';
$ec_lang['lpn_sm_merge_skipped']='{between} înlocuiește și aceste valori. Este omisă și nu este schimbată, deci {name} le va citi din {between}, nu din {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Copiază în sus';
$ec_lang['lpn_sm_copy_up_tip']='Copiază valorile specifice ale alternativei selectate într-o alternativă de deasupra ei în arbore. Alternativa selectată își păstrează valorile specifice.';
$ec_lang['lpn_sm_copy_up_root']='O alternativă Bază nu are nimic deasupra în care să copieze.';
$ec_lang['lpn_sm_copy_none']='Alternativa {name} nu are valori specifice de copiat.';
$ec_lang['lpn_sm_copy_pick']='În ce alternativă se copiază valorile specifice ale lui {name}? Părintele ei este listat primul.';
$ec_lang['lpn_sm_copy_ask']='Copiați în sus valorile specifice ({n}) ale lui {name} în {target}? {name} le păstrează ca valori specifice proprii. Puteți anula acest lucru.';
$ec_lang['lpn_sm_copy_skipped']='{between} înlocuiește și aceste valori. Este omisă și nu este schimbată, deci își păstrează propriile valori pentru ele:';
$ec_lang['lpn_sm_list_overrides']='Manager de valori specifice…';
$ec_lang['lpn_sm_list_overrides_tip']='Listează valorile specifice ale scenariului pe categorii, fiecare cu valoarea moștenită pe care o înlocuiește, și permite ștergerea oricăreia dintre ele.';
$ec_lang['lpn_sm_list_overrides_none']='Acest scenariu nu are valori specifice.';
$ec_lang['lpn_ovl_title']='Manager de valori specifice: {name}';
$ec_lang['lpn_ovl_note']='Acestea sunt valorile pe care acest scenariu le stabilește el însuși în alternativele pe care le folosește, fiecare cu valoarea pe care o înlocuiește. Valorile pe care le moștenește nu sunt nici listate, nici numărate. Ștergeți o valoare specifică pentru a restabili valoarea moștenită; Anulare o inversează. Selectați un ID pentru a merge la elementul de pe hartă.';
$ec_lang['lpn_ovl_clear_selected']='Șterge valorile specifice selectate';
$ec_lang['lpn_ovl_clear_all']='Șterge toate valorile specifice';
$ec_lang['lpn_ovl_clear_all_ask']='Ștergeți toate valorile specifice ({n}) ale lui {name}? Fiecare valoare revine la valoarea moștenită. Anulare o inversează.';
$ec_lang['lpn_ovl_pick_tip']='Selectați această valoare specifică pentru butonul Șterge valorile specifice selectate.';
$ec_lang['lpn_ovl_bubble_off']='Nu este pe hartă';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, mutat sau redimensionat';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Valoare specifică';
$ec_lang['lpn_ovl_col_inherited']='Valoare moștenită';
$ec_lang['lpn_ovl_col_inherited_tip']='Valoarea pe care acest scenariu o citește fără valoarea specifică: valoarea părintelui alternativei sau valoarea din Bază.';
$ec_lang['lpn_ovl_same']='(aceeași)';
$ec_lang['lpn_ovl_same_tip']='Egală cu valoarea moștenită. Este totuși o valoare specifică și este numărată.';
$ec_lang['lpn_sm_help']='Cum funcționează scenariile și alternativele:\n\nÎn Mod de bază, alternativele sunt ascunse și automate, iar toate scenariile noi sunt copii ale scenariului Bază.\n\nCu Mod de bază dezactivat, este disponibil un arbore complex de moștenire, iar alternativele pot fi partajate între scenarii. Dar comportamentul implicit al modificărilor, când este nevoie de o nouă asociere de alternativă (în lipsa unei gestionări proactive din partea utilizatorului), este să creeze o alternativă cu numele scenariului curent, ceea ce dă fiecărui scenariu setul său unic de alternative.\n\nProprietățile și setările aparțin unor categorii de alternative care apar ca coloane ale tabelului de scenarii și alternative și ca opțiuni de gestionare în Managerul de scenarii.\n\nValorile specifice sunt create în scenarii, dar de fapt aparțin alternativelor respective asociate scenariului; deci un scenariu este ca o fereastră către alternativele sale. Asocierile alternativelor cu scenariile se gestionează în al doilea panou al Managerului de scenarii sau în tabelul Scenarii din panoul inferior. Crearea unui scenariu nou nu creează nicio alternativă; scenariul nou folosește alternativele părintelui său până când sunt create valori specifice care au nevoie de alternative noi. Când sunt create valori specifice într-un scenariu, ele sunt stocate în alternativa respectivă pentru scenariu; dacă scenariul nu are o astfel de alternativă, este creată o alternativă nouă cu numele scenariului.\n\nExemplu: creați un scenariu „Figură: ID-urile nodurilor și legăturilor” și editați un Text astfel încât să spună „ID-urile nodurilor și legăturilor.” Când creați scenariul, nu este creată nicio alternativă. Dar în momentul în care salvați Textul, este creată o alternativă de Text numită „Figură: ID-urile nodurilor și legăturilor” cu valoarea specifică pentru valoarea Textului. În Mod de bază, vedeți asta pur și simplu ca o valoare specifică în scenariul însuși.\n\nCopiază proprietățile copiază numai valorile specifice. În orice scenariu în afară de Bază, copiază numai valorile specifice pe care elementul le are în acel scenariu.\n\nCum se gestionează scenariile:\n\n- Alegeți Scenarii sau o categorie de alternative din lista de sus pentru a-i afișa arborele.\n\n- Creați un copil al elementului selectat cu Adaugă copil. Adaugă bază adaugă o altă Bază, care pornește ca o copie a lui Bază așa cum este acum; modificările ulterioare ale lui Bază nu o schimbă. Un copil nou primește numele părintelui său; tastați un nume pentru a-l redenumi. Copiază copiază alternativa selectată. Îmbină în sus mută valorile specifice ale alternativei selectate într-o alternativă de deasupra ei, aleasă după nume, iar alternativa selectată le moștenește apoi; mai întâi numește orice valoare pe care o înlocuiește și o alternativă pe care o omite, valoare care nu este schimbată. Pentru a copia un scenariu, folosiți Copiază scenariul în meniul Scenarii, în Mod de bază; copiază valorile specifice ale scenariului, cu alternativele care le conțin. Adaugă bază și Copiază scenariul creează fiecare alternative: Adaugă bază creează o alternativă Bază pentru noua Bază în fiecare categorie care conține valori, iar Copiază scenariul creează o alternativă nouă, cu numele copiei, pentru fiecare alternativă care conține valorile specifice ale scenariului.\n\n- Trageți un element peste altul pentru a-l face copil al acelui element. Un scenariu mutat la un părinte nou moștenește de la el tot ce nu a înlocuit; ce a înlocuit nu se schimbă. Trageți un element între două elemente pentru a le reordona.\n\n- Faceți clic pe un element pentru a-l selecta. Apăsați F2 sau alegeți Redenumire pentru a redenumi elementul selectat. Redenumirea unui scenariu întreabă dacă să fie redenumite alternativele care îi poartă numele; în Mod de bază ele sunt redenumite odată cu el, fără întrebare. Faceți dublu clic pe un scenariu sau apăsați Enter pentru a-l face curent. Faceți clic pe săgeata de lângă un element sau apăsați Stânga ori Dreapta pentru a-l restrânge sau extinde. Faceți clic dreapta pe un element pentru aceleași comenzi ca butoanele.\n\n- Apăsați Delete sau faceți clic pe butonul minus pentru a șterge elementul selectat. Un element în uz nu este șters, iar mesajul numește ce îl folosește. Ștergerea unui scenariu cu Mod de bază dezactivat păstrează alternativele pe care le folosește. Ștergerea unui scenariu cu Mod de bază activ șterge și fiecare dintre alternativele lui pe care nu le folosește niciun alt scenariu.\n\n- Pentru a face un scenariu să folosească altă alternativă, inclusiv Bază, alegeți-o în rândul scenariului din al doilea panou al Managerului de scenarii sau din tabelul Scenarii. O valoare specifică făcută într-o alternativă partajată schimbă fiecare scenariu care o folosește.';
$ec_lang['lpn_sm_delete_alt_ask']='Ștergeți alternativa {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nnu se poate șterge cât timp este în uz la\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='Alternativa {name} nu poate fi ștearsă deoarece are copii: {list}. Ștergeți-i mai întâi sau mutați-i la alt părinte.';
$ec_lang['lpn_sm_item_scenario']='Scenariul {name}';
$ec_lang['lpn_sm_item_alternative']='Alternativa {name}';
$ec_lang['lpn_sm_name_taken']='Numele {name} este deja folosit în acest arbore.';
$ec_lang['lpn_sm_cycle']='{name} nu poate fi mutat sub unul dintre propriii săi copii.';
$ec_lang['lpn_sm_used_by']='Folosit de scenarii: {n}';
$ec_lang['lpn_sm_used_by_tip']='Folosit de: {list}';
$ec_lang['lpn_sm_used_by_none']='Nefolosit de niciun scenariu';
$ec_lang['lpn_sm_tree_all']='Toate';
$ec_lang['lpn_sm_tree_unused']='Toate cele nefolosite';
$ec_lang['lpn_sm_unused_none']='Niciuna';
$ec_lang['lpn_sm_all_row_tip']='Faceți dublu clic pentru a-l deschide în arborele categoriei lui.';
$ec_lang['lpn_sm_compare_tip']='Include în Comparație scenarii';
$ec_lang['lpn_sm_inherited']='moștenit';
$ec_lang['lpn_sm_shared_note']='Partajat cu: {list}';
$ec_lang['lpn_scncmp_none_checked']='Niciun scenariu nu este bifat pentru comparație. Bifați scenarii în Managerul de scenarii.';
$ec_lang['lpn_time_scn_overrides']='Valori specifice scenariului:';
$ec_lang['lpn_settings_table_major']='Titlu principal';
$ec_lang['lpn_settings_table_minor']='Subtitlu';
$ec_lang['lpn_settings_table_category']='Categorie';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Aparține';
$ec_lang['lpn_settings_table_setting']='Setare';
$ec_lang['lpn_settings_table_yes']='Da';
$ec_lang['lpn_settings_table_no']='Nu';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Etichete abonați';
$ec_lang['lpn_settings_row_label_before']='Text înainte';
$ec_lang['lpn_settings_row_label_after']='Text după';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Activ';
$ec_lang['lpn_settings_row_label_show']='Ordinea afișării';
$ec_lang['lpn_settings_row_label_drop']='Ordinea omiterii';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Prefix ID';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Cel mai mare simbol, ca multiplu al unei lungimi tipice de conductă';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Lungimea tipică de conductă, ca percentilă a tuturor lungimilor de conductă';
$ec_lang['lpn_settings_row_contour_labels']='Etichete curbe de nivel';
$ec_lang['lpn_settings_row_check_freq']='Frecvența verificării stării';
$ec_lang['lpn_settings_row_max_check']='Număr maxim de verificări ale stării';
$ec_lang['lpn_settings_row_status_report']='Raport de stare';
$ec_lang['lpn_settings_row_pda_src']='Opțiuni de cerință dependentă de presiune indicate în fișier';
$ec_lang['lpn_settings_row_quality_option']='Opțiunea de calitate așa cum o indică fișierul';
$ec_lang['lpn_settings_row_tolerance']='Acuratețe (proiecte mai vechi)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Exponent emițător (proiecte mai vechi)';
$ec_lang['lpn_settings_row_elev_source_old']='Sursa cotei (proiecte mai vechi)';
$ec_lang['lpn_settings_row_basemap']='Harta de bază';
$ec_lang['lpn_settings_row_basemap_last']='Harta de bază la care se revine';
$ec_lang['lpn_settings_row_customer_max_width']='Arată etichetele abonaților când harta este mărită la această lățime sau mai puțin';
$ec_lang['lpn_settings_row_quality_step']='Pas de timp al calității';
$ec_lang['lpn_settings_row_view']='Vizualizarea hărții (centru și scară)';
$ec_lang['lpn_settings_row_bubbles']='Grafice de serii de timp pe hartă';
$ec_lang['lpn_settings_row_contour_fill']='Umplerea curbelor de nivel';
$ec_lang['lpn_settings_row_contour_opacity']='Opacitatea umplerii curbelor de nivel';
$ec_lang['lpn_settings_row_contour_interval']='Intervalul curbelor de nivel';
$ec_lang['lpn_settings_row_contour_buffer']='Zona tampon a curbelor de nivel';
$ec_lang['lpn_settings_row_contour_terrain']='Terenul dintre noduri pentru curbele de nivel din Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='Elemente noi: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (implicit)';
$ec_lang['lpn_settings_row_view_value']='Centru {x}, {y}; scară {s}';
$ec_lang['lpn_settings_held_in']='Valoare specifică în {scenario}.';
$ec_lang['lpn_settings_view_center']='Centrul hărții';
$ec_lang['lpn_settings_view_scale']='Scara hărții';
$ec_lang['lpn_settings_view_scale_tip']='Scara în centrul hărții, ca 1:N. Tastați 1:2000, sau doar 2000, pentru a mări la acea scară.';
$ec_lang['lpn_settings_view_top_left']='Colțul din stânga sus';
$ec_lang['lpn_settings_view_bottom_right']='Colțul din dreapta jos';
$ec_lang['lpn_settings_view_save']='Salvează această vizualizare în acest scenariu';
$ec_lang['lpn_settings_view_save_tip']='Stochează acest centru și această scară ale hărții în scenariul deschis, astfel încât deschiderea acelui scenariu mută harta aici. Mutarea ulterioară a hărții nu schimbă nimic până când apăsați din nou acest buton. Ștergeți valoarea specifică pentru a urma din nou vizualizarea din {base}.';
$ec_lang['lpn_settings_row_basemap_osm']='Hartă stradală';
$ec_lang['lpn_settings_row_basemap_satellite']='Imagini din satelit';
$ec_lang['lpn_settings_row_basemap_topo']='Hartă topografică';
$ec_lang['lpn_settings_units_one_project']='Unitățile sunt aceleași în fiecare scenariu.';
$ec_lang['lpn_settings_restore_base_only']='Comutați la Bază pentru a restabili valorile implicite.';
$ec_lang['lpn_alt_cat_physical']='Fizic';
$ec_lang['lpn_alt_cat_demand']='Cerință';
$ec_lang['lpn_alt_cat_topology']='Topologie activă';
$ec_lang['lpn_alt_cat_topology_tip']='Activarea elementelor';
$ec_lang['lpn_alt_cat_initial']='Setări inițiale';
$ec_lang['lpn_alt_cat_constituent']='Constituent chimic';
$ec_lang['lpn_alt_cat_fireflow']='Debit de incendiu';
$ec_lang['lpn_alt_cat_energy']='Cost energie';
$ec_lang['lpn_alt_cat_text']='Text';
$ec_lang['lpn_alt_cat_presentation']='Prezentare';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Test de debit: Static';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Calibrarea testului de debit pentru o rețea de proiectare la debit 0. În acest scenariu, setați cerința tuturor joncțiunilor la 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Test de debit: Mediu';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Calibrarea testului de debit pentru o rețea de proiectare la primul debit raportat. În acest scenariu, setați cerința joncțiunii prin care curge apa la primul debit măsurat, iar cerința tuturor celorlalte joncțiuni la 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Test de debit: Max';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Calibrarea testului de debit pentru o rețea de proiectare la debitul maxim raportat. În acest scenariu, setați cerința joncțiunii prin care curge apa la debitul maxim măsurat, iar cerința tuturor celorlalte joncțiuni la 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Zi medie';
$ec_lang['lpn_scenario_preset_average_day_tip']='Multiplicator de cerință 1: fiecare cerință așa cum a fost introdusă, considerată cerința zilei medii.';
$ec_lang['lpn_scenario_preset_max_day']='5. Zi maximă';
$ec_lang['lpn_scenario_preset_mult_tip']='Multiplicator de cerință {mult} ori ziua medie, o valoare provizorie. Majoritatea sistemelor se încadrează între {lo} și {hi} (National Research Council, 2006). Stabiliți valoarea pentru sistemul modelat în Setări, Calcul, Hidraulică, Multiplicator de cerință.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Oră de vârf';
$ec_lang['lpn_delete_drops_overrides']='Ștergerea acestui element șterge și valorile lui specifice scenariilor ({n}). Continuați?';
$ec_lang['lpn_push_base_only']='Această acțiune modifică desenul propriu-zis, deci poate fi făcută doar în {base}. Comutați la {base} și încercați din nou.';
$ec_lang['lpn_field_active']='Activ?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Debifați această casetă pentru a lăsa elementul pe desen, dar în afara rețelei: este desenat în gri, iar rezolvitorul îl ignoră. Într-un scenariu, așa devine o conductă activă sau inactivă.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Exponent emițător';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='Exponentul din ecuația emițătorului EPANET pentru aspersoare și scurgeri: debit = coeficient x presiune ridicată la acest exponent. Afectează rezultatele doar la nodurile cu un coeficient de emițător.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Citește DEM';
$ec_lang['lpn_elev_dem_sample_tip']='Citește cota din DEM la acest nod și o afișează mai jos. Nimic din caseta Cotă nu este schimbat. Rezoluția orizontală a DEM este de circa 30 m pentru cea mai mare parte a Pământului, și mai fină acolo unde există date mai bune.';
$ec_lang['lpn_elev_dem_use']='Folosește DEM';
$ec_lang['lpn_elev_dem_use_tip']='Plasează cota din DEM la acest nod în caseta Cotă de mai sus, înlocuind valoarea de acolo. DEM este citit mai întâi dacă nu a fost citit încă. O singură Anulare o readuce.';
$ec_lang['lpn_elev_dem_none']='DEM nu are nicio cotă pentru acest nod.';
$ec_lang['lpn_elev_dem_said']='Cota Mapbox DEM: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Sursa cotei';
$ec_lang['lpn_settings_elev_source_tip']='Acuratețea Mapbox DEM în 2026, orizontală apoi verticală: 1–10 m și sub 1 m în SUA, 2–10 m și 1–3 m în Europa și Japonia, 30 m și 10–16 m la nivel global și 90 m și peste 16 m la poli.';
$ec_lang['lpn_settings_elev_source_typed']='Valoare tastată';
$ec_lang['lpn_settings_elev_source_dem']='DEM Mapbox';
$ec_lang['lpn_settings_accuracy']='Precizie';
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
$ec_lang['lpn_settings_default_is']='Valoarea implicită este {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Limita de convergență pe care rezolvitorul trebuie s-o atingă înainte de a se opri, măsurată ca variația totală a debitului de la o încercare la următoarea, împărțită la debitul total din legături. Un număr mai mic este mai exact și durează mai mult.';
$ec_lang['lpn_settings_specific_gravity']='Densitate relativă';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Încercări maxime';
$ec_lang['lpn_settings_trials_tip']='Numărul maxim de încercări înainte ca rezolvitorul să se oprească pe o rețea care nu converge.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Dacă nu converge';
$ec_lang['lpn_settings_unbalanced_tip']='Acțiunea pentru o rețea care și-a epuizat încercările și tot nu a convergit. Permiterea unor încercări suplimentare duce adesea la convergență. Oprirea raportează ultima încercare așa cum este, ceea ce nu este o soluție.';
$ec_lang['lpn_settings_unbalanced_continue']='Permite încercări suplimentare';
$ec_lang['lpn_settings_unbalanced_stop']='Oprește și raportează ultima încercare';
$ec_lang['lpn_settings_unbalanced_trials']='Încercări suplimentare înainte de raportare';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Numărul de încercări suplimentare permise după ce maximul de mai sus este epuizat, înainte ca ultima încercare să fie raportată.';
$ec_lang['lpn_settings_head_error']='Limita erorii de sarcină';
$ec_lang['lpn_settings_head_error_tip']='Un test suplimentar pe care rezolvitorul trebuie să îl treacă înainte de a se opri: cea mai mare eroare de sarcină rămasă în orice conductă. Zero înseamnă că acest test nu se aplică. Doar rezolvitorul EPANET citește această casetă.';
$ec_lang['lpn_settings_flow_change']='Limita schimbării de debit';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Un test suplimentar pe care rezolvitorul trebuie să îl treacă înainte de a se opri: cea mai mare schimbare a debitului dintr-o conductă de la o încercare la următoarea. Zero înseamnă că acest test nu se aplică. Doar rezolvitorul EPANET citește această casetă.';
$ec_lang['lpn_settings_damp_limit']='Amortizarea începe la';
$ec_lang['lpn_settings_damp_limit_tip']='Precizia la care rezolvitorul începe să facă pași mai mici, ceea ce poate ajuta o rețea oscilantă să converge. Zero înseamnă că rezolvitorul nu amortizează niciodată. Doar rezolvitorul EPANET citește această casetă.';
$ec_lang['lpn_settings_option_unset']='Nespecificat';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Un singur factor aplicat simultan tuturor cerințelor din rețea. Fiecare scenariu poate avea o valoare separată, deci ziua medie, ziua maximă sau ora de vârf pot fi create schimbând doar această setare.';
$ec_lang['lpn_settings_engine_native']='Folosește rezolvitorul integrat când este posibil';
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
$ec_lang['lpn_settings_engine_native_tip']='Bifați pentru a folosi rezolvitorul integrat. În caz contrar, este folosit rezolvitorul EPANET de la US EPA. Rezolvitorul integrat rulează orice rețea construită de pagină, inclusiv o simulare pe perioadă extinsă și o analiză EPANET-MSX, iar bara de stare arată ce rezolvitor a fost folosit. O intrare pe care EPANET nu o acceptă nu este acceptată nici de rezolvitorul integrat, iar bara de stare o raportează. Prima dată când este folosit rezolvitorul EPANET, se descarcă aproximativ 650 KB, care rămân apoi pe acest dispozitiv.';
$ec_lang['lpn_engine_loading']='Se încarcă rezolvitorul EPANET…';
$ec_lang['lpn_engine_failed']='Rezolvitorul EPANET nu a putut fi încărcat. Se afișează în schimb rezolvitorul integrat.';
$ec_lang['lpn_engine_failed_why']='{reason} Se afișează în schimb rezolvitorul integrat.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Acest desen indică o unitate pe care această pagină nu o acceptă: {unit}. Toate valorile sunt păstrate și afișate exact așa cum au fost importate, iar nimic nu a fost modificat. Nu se poate calcula nimic până când unitatea este acceptată, deoarece factorul ei de conversie este necunoscut.';
$ec_lang['lpn_engine_manning_note']='Notă: cu rugozitate Manning, EPANET rotunjește constanta din ecuația Manning, astfel încât pierderea de sarcină este cu aproximativ 0,6% mai mică decât forma exactă.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='Rezolvitorul EPANET a respins această rețea, deci rularea nu a pornit.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Mesajul rezolvitorului EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='În schimb, numerele de pe ecran provin din rezolvitorul integrat.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='Rularea EPANET a eșuat la {time}, deci nu are rezultate. Raportul Rulare: raport spune de ce.';
$ec_lang['lpn_time_stat_stopped']='{statistic} nu este afișată: rularea s-a oprit înainte de sfârșitul perioadei.';
$ec_lang['lpn_time_stopped_no_quality']='Nu au fost calculate rezultate privind calitatea apei, deoarece analiza calității începe după încheierea rulării hidraulice.';
$ec_lang['lpn_energy_stopped']='Rularea EPANET s-a oprit înainte de sfârșitul perioadei, deci nu au fost calculate rezultate privind energia pompelor.';
$ec_lang['lpn_time_run_stopped_kept']='Rularea EPANET s-a oprit la {time}. Rezultatele sunt afișate până la {solved}, ultima perioadă rezolvată, iar după aceasta nu se afișează niciunul. Raportul Rulare: raport spune de ce.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET închisese {link}, apoi nu a mai putut rezolva pentru {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='Bazinul {tank} era plin, deci EPANET închisese {link} pentru a nu lăsa apa să intre în el, apoi nu a mai putut rezolva pentru {nodes}. Acest lucru se poate întâmpla când un bazin plin nu are nicio ieșire de apă, ca atunci când fiecare cerință este zero. O cerință puțin peste zero sau un nivel al bazinului puțin sub maxim îl evită.';
$ec_lang['lpn_time_run_cut_off_empty']='Bazinul {tank} era gol, deci EPANET închisese {link} pentru a nu-l lăsa să se golească mai mult, apoi nu a mai putut rezolva pentru {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='În schimb, numerele de pe ecran provin din rezolvitorul integrat. Acesta calculează câte un moment odată, deci aceasta este rețeaua doar la {time}, cu fiecare bazin încă la nivelul său inițial.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Aceste comenzi numesc un element care nu mai este în acest proiect, deci au fost omise: {ids}';
$ec_lang['lpn_control_unreadable_note']='Aceste comenzi nu au putut fi citite, deci au fost omise: {ids}';
$ec_lang['lpn_control_inactive_note']='Aceste comenzi fac trimitere la un element inactiv în acest scenariu, deci sunt ignorate în rularea lui: {ids}';
$ec_lang['lpn_rule_inactive_note']='Aceste reguli fac trimitere la un element inactiv în acest scenariu, deci sunt ignorate în rularea lui: {ids}';
$ec_lang['lpn_rule_dangling_note']='Aceste reguli indică un element care nu mai este în acest proiect, deci au fost ignorate la această rulare: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Aceste reguli nu au putut fi citite, deci au fost ignorate la această rulare: {ids}';
$ec_lang['lpn_settings_text_size']='Dimensiune text (pixeli)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Dimensiune simbol (pixeli)';
$ec_lang['lpn_settings_link_width']='Lățimea liniei legăturii (pixeli)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Săgeți de direcție a debitului';
$ec_lang['lpn_settings_show_arrows_tip']='Desenează o săgeată pe fiecare conductă care arată în ce sens curge apa. Săgețile apar după o rulare, iar dezactivarea lor lasă rezultatele neschimbate.';
$ec_lang['lpn_settings_align_labels']='Aliniază etichetele conductelor cu conductele';
$ec_lang['lpn_settings_readability_bias']='Întoarce o etichetă cu susul în jos când se înclină la stânga verticalei cu mai mult de acest număr de grade';
$ec_lang['lpn_settings_readability_bias_tip']='Întoarce o etichetă pentru a o menține cu susul în sus atunci când se înclină la stânga verticalei cu mai mult de acest număr de grade.';
$ec_lang['lpn_settings_mask_labels']='Fundal opac în spatele etichetelor';
$ec_lang['lpn_settings_text_halo']='Lățimea aureolei textului (procent din dimensiunea textului)';
$ec_lang['lpn_settings_text_halo_tip']='Lățimea conturului opac din spatele textului de pe hartă, ca procent din dimensiunea textului. Se aplică atunci când Fundal opac în spatele etichetelor este activat.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Prinde liniile indicatoare la unghiuri fixe';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Arată etichetele când sunteți măriți la această lățime a hărții sau mai puțin';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Etichetele sunt desenate doar cât timp vizualizarea hărții are această lățime sau mai puțin. Lăsați caseta goală pentru a le desena la orice nivel de zoom. Introduceți 0 pentru a nu desena niciodată o etichetă, la niciun nivel de zoom.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Arată întotdeauna';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Împiedică nodurile să se scaleze mai mari decât {n} ori lungimea {p} conductei de percentila';
$ec_lang['lpn_settings_symbol_cap_tip']='Joncțiunile încetează să își păstreze dimensiunea pe ecran odată ce diametrul lor pe hartă ar ajunge de atâtea ori lungimea conductei la acest percentil al tuturor lungimilor de conductă din rețea. Dincolo de acel punct de pe hartă, joncțiunile, conductele și celelalte simboluri se micșorează pe ecran pe măsură ce micșorați harta. Rezervoarele și bazinele fac excepție și își păstrează dimensiunea pe ecran la orice nivel de zoom.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Opacitate simbol (0 până la 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Opacitate imagine de fundal (0 până la 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Stilul hărții de bază';
$ec_lang['lpn_basemap_style_normal']='Normal';
$ec_lang['lpn_basemap_style_muted']='Estompat';
$ec_lang['lpn_basemap_style_faded']='Șters';
$ec_lang['lpn_basemap_style_grayscale']='Tonuri de gri';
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
$ec_lang['lpn_settings_legend_position']='Poziția legendei etichetelor';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Niciuna';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Dezactivat';
$ec_lang['lpn_settings_legend_top_left']='Sus stânga';
$ec_lang['lpn_settings_legend_top_right']='Sus dreapta';
$ec_lang['lpn_settings_legend_middle_left']='Mijloc stânga';
$ec_lang['lpn_settings_legend_middle_right']='Mijloc dreapta';
$ec_lang['lpn_settings_legend_bottom_left']='Jos stânga';
$ec_lang['lpn_settings_legend_bottom_right']='Jos dreapta';
$ec_lang['lpn_settings_color_node_field']='Culoare nod';
$ec_lang['lpn_settings_color_link_field']='Culoare conductă';
$ec_lang['lpn_settings_color_ramp']='Schemă de culori';
$ec_lang['lpn_settings_color_credits']='Credite';
$ec_lang['lpn_color_ramp_epanet']='Albastru spre roșu (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Violet spre galben (mai ușor de distins o culoare de alta)';
$ec_lang['lpn_color_ramp_gray']='Gri deschis spre gri închis';
$ec_lang['lpn_settings_color_reverse']='Inversează ordinea culorilor';
$ec_lang['lpn_color_none']='Fără culoare';
$ec_lang['lpn_settings_color_key_position']='Poziția legendei de culori';
$ec_lang['lpn_settings_color_breaks']='Limitele benzilor de culoare';
$ec_lang['lpn_settings_color_equal_intervals']='Intervale egale';
$ec_lang['lpn_settings_color_equal_counts']='Frecvențe egale';
$ec_lang['lpn_settings_color_no_values']='Nu există încă valori de la care să se pornească. Rezolvați mai întâi rețeaua.';
$ec_lang['lpn_confirm_restore_defaults']='Resetați toate setările (prefixe ID, valori inițiale, setări ale rezolvitorului, aspectul hărții, poziția legendei și etichetele vizibile) la valorile lor originale? Rețeaua dvs. nu este modificată. Setările aparțin proiectului deschis, deci celelalte proiecte ale dvs. le păstrează pe ale lor.';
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
$ec_lang['lpn_settings_wipe_btn']='Începeți din nou';
$ec_lang['lpn_confirm_wipe']='Începeți din nou și ștergeți TOTUL salvat pentru această pagină: fiecare proiect, fiecare imagine de fundal, toate setările și alegerile dvs. de unități? Pagina se reîncarcă exact așa cum ar vedea-o un vizitator complet nou. Această acțiune nu poate fi anulată.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Copiați acest link:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Timp';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Durata totală de rulare';
$ec_lang['lpn_time_hyd_step']='Pas de timp hidraulic';
$ec_lang['lpn_time_pattern_step']='Pas de timp al modelului';
$ec_lang['lpn_time_pattern_start']='Ora de start a modelului';
$ec_lang['lpn_time_report_step']='Pas de timp al raportării';
$ec_lang['lpn_time_report_start']='Ora de start a raportării';
$ec_lang['lpn_time_clock_start']='Ora ceasului la start';
$ec_lang['lpn_time_statistic']='Statistică';
$ec_lang['lpn_time_stat_none']='Niciuna';
$ec_lang['lpn_time_stat_averaged']='Med.';
$ec_lang['lpn_time_stat_minimum']='Min.';
$ec_lang['lpn_time_stat_maximum']='Max.';
$ec_lang['lpn_time_stat_range']='Interval';
$ec_lang['lpn_time_clock_day']='Ziua {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Scrieți o oră ca ore și minute, de exemplu 2:30. Un număr simplu înseamnă ore, deci 8 înseamnă opt ore. O jumătate de oră este 0:30.';
$ec_lang['lpn_time_running']='Se rulează simularea pe perioadă extinsă.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Descărcarea rezolvitorului EPANET a eșuat. Reîncărcați pagina pentru a încerca din nou; un firewall, un proxy sau o extensie a browserului o poate bloca.';
$ec_lang['lpn_time_engine_start_failed']='Browserul a refuzat pornirea rezolvitorului EPANET. WebAssembly poate fi dezactivat de o setare de securitate sau de o extensie.';
$ec_lang['lpn_time_engine_run_failed']='Rularea EPANET a eșuat. Aceasta este un defect al acestei pagini; folosiți legătura {wrong} pentru a-l raporta.';
$ec_lang['lpn_time_slider']='Timp de simulare scurs';
$ec_lang['lpn_time_no_period']='Acest proiect nu are stabilită o simulare pe o perioadă extinsă, deci există un singur moment de arătat. Stabiliți o Durată totală de rulare la Setări, Calcul, Timp pentru a rula o simulare pe o perioadă extinsă.';
$ec_lang['lpn_time_first']='Mergi la început';
$ec_lang['lpn_time_prev']='Pas înapoi';
$ec_lang['lpn_time_play']='Redare';
$ec_lang['lpn_time_play_tip']='Redă animația';
$ec_lang['lpn_time_pause_tip']='Pune animația în pauză';
$ec_lang['lpn_time_pause']='Pauză';
$ec_lang['lpn_time_next']='Pas înainte';
$ec_lang['lpn_time_last']='Mergi la sfârșit';
$ec_lang['lpn_time_tank']='Bazin';
$ec_lang['lpn_time_level']='Nivelul apei';
$ec_lang['lpn_time_run']='Calculează';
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
$ec_lang['lpn_time_run_done']='Rularea s-a încheiat. Momente de raportare: {frames}. Timp necesar: {secs} s.';
$ec_lang['lpn_time_runbox_hide']='Nu mai afișa această casetă';
$ec_lang['lpn_settings_runbox']='Afișează caseta de progres a rulării';
$ec_lang['lpn_settings_runbox_tip']='O casetă care raportează cât de departe a ajuns o rulare și ce a găsit. Cu ea dezactivată, o rulare terminată spune același lucru în linia de stare, timp de câteva secunde. Aceasta este o setare pentru acest browser, nu pentru proiect.';
$ec_lang['lpn_time_run_failed']='Rularea nu s-a încheiat, deci nu există rezultate pentru momentele ulterioare.';
$ec_lang['lpn_time_run_report']='Rulare: raport';
$ec_lang['lpn_time_run_report_copied']='Copiat';
$ec_lang['lpn_time_run_report_tip']='Raportul scris de EPANET pentru ultima rulare, textual: dacă a convergit și orice avertismente. Textul este produs de rezolvitorul EPANET, nu de această pagină.';

$ec_lang['lpn_time_speed']='Viteză';
$ec_lang['lpn_time_speed_tip']='Viteza de redare';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Căutare setări';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Introduceți un cuvânt sau mai multe cuvinte pentru a vedea setările care le menționează pe toate.';
$ec_lang['lpn_settings_no_match']='Nicio setare nu menționează acel cuvânt.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Lățimea listei secțiunilor din Setări';
$ec_lang['lpn_rpane_empty']='Nimic nu este ancorat aici încă. Tot ce aparține întregului proiect se află în Setări.';
$ec_lang['lpn_time_settings_open']='Setări de timp';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Vizualizare';
$ec_lang['lpn_settings_sec_assets']='Elemente';
$ec_lang['lpn_settings_sec_calculation']='Calcul';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Abonat';
$ec_lang['lpn_labels_customer_note']='O etichetă de abonat arată valorile alese aici. Este desenată la aceeași dimensiune a textului ca orice altă etichetă de pe hartă.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Etichetele de abonat sunt desenate doar cât timp vizualizarea hărții are această lățime sau mai puțin. Lăsați caseta goală pentru a le desena la orice nivel de zoom. Introduceți 0 pentru a nu desena niciodată o etichetă de abonat, la niciun nivel de zoom. Nu are efect dacă este mai mare decât setarea similară pentru toate etichetele.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Folosește vizualizarea curentă';
$ec_lang['lpn_settings_page']='Pagină';
$ec_lang['lpn_saved_project']='Salvat cu proiectul';
$ec_lang['lpn_saved_browser']='Salvat în acest browser';
$ec_lang['lpn_saved_session']='Nesalvat';
$ec_lang['lpn_settings_hydraulics']='Hidraulică';
$ec_lang['lpn_settings_quality']='Calitatea apei';
$ec_lang['lpn_settings_quality_track']='Parametru de calitate';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Alegeți ce trebuie să urmărească rularea prin conducte: cât timp a stat apa în sistem, de unde provine, sau o substanță chimică ce reacționează pe parcurs. Doar substanța chimică are nevoie de coeficienți.';
$ec_lang['lpn_settings_quality_source']='Nod de urmărire';
$ec_lang['lpn_settings_quality_source_tip']='Nodul a cărui apă este urmărită. Fiecare alt nod arată apoi ponderea apei sale care provine din acel nod.';
$ec_lang['lpn_quality_none']='Niciuna';
$ec_lang['lpn_quality_trace']='Urmărire sursă';
$ec_lang['lpn_quality_chemical']='O substanță chimică ce reacționează';
$ec_lang['lpn_quality_needs_run']='Calitatea apei este purtată de-a lungul conductelor pe măsură ce apa călătorește, deci are nevoie de o simulare pe o perioadă extinsă: motorul EPANET și o durată totală de rulare. Stabiliți o Durată totală de rulare la Timp, apoi apăsați butonul Calculează.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Substanța chimică și unitățile';
$ec_lang['lpn_quality_chemical_name_tip']='Substanța chimică urmărită, de exemplu Clor. Lăsați necompletat pentru a folosi eticheta implicită EPANET, Chemical. Apare în rapoarte, dar nu este folosită în calcule.';
$ec_lang['lpn_quality_mass_units']='Unități de masă';
$ec_lang['lpn_quality_mass_units_tip']='Partea de unități a intrării de calitate, dintre cele două opțiuni EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Toleranță de calitate';
$ec_lang['lpn_quality_tolerance_tip']='Diferența de concentrație sub care EPANET tratează două parcele de apă alăturate ca una singură. Necompletat folosește valoarea implicită EPANET de 0,01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Concentrație {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Concentrație medie {chemical}';
$ec_lang['lpn_quality_initial']='Calitate inițială';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Cantitatea de substanță chimică la acest nod la începutul rulării. Un rezervor își păstrează această valoare pe toată durata rulării, așa cum se exprimă de obicei concentrația reziduală la ieșirea dintr-o stație de tratare. Gol înseamnă 0.';
$ec_lang['lpn_result_concentration']='Concentrație';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Cantitatea de substanță chimică rămasă în acest punct după transport și reacție. Unitățile sunt cele introduse împreună cu numele substanței chimice la Setări, Calcul, Calitatea apei.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Tip de sursă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Ce fel de doză aplică acest nod apei care trece prin el. Concentrația tratează apa care intră aici în rețea ca sosind la valoarea Calitate sursă. Doza de masă adaugă o masă de substanță chimică în fiecare minut, indiferent de debit. Doza cu valoare fixă ridică concentrația care iese din acest nod la valoarea Calitate sursă și nu mai mult. Doza proporțională cu debitul adaugă valoarea Calitate sursă la ceea ce se află deja în apă.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Niciuna';
$ec_lang['lpn_source_type_concen']='Concentrație';
$ec_lang['lpn_source_type_mass']='Doză de masă';
$ec_lang['lpn_source_type_setpoint']='Doză cu valoare fixă';
$ec_lang['lpn_source_type_flowpaced']='Doză proporțională cu debitul';
$ec_lang['lpn_source_quality']='Calitate sursă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Intensitatea dozei. Pentru orice tip în afară de doza de masă, aceasta este o concentrație, în unitățile indicate lângă substanța chimică la Setări, Calcul, Calitatea apei; pentru o doză de masă este un debit masic pe minut. Gol înseamnă nicio sursă de substanță chimică, funcțional echivalent cu 0.';
$ec_lang['lpn_source_pattern']='Model sursă';
$ec_lang['lpn_source_pattern_tip']='Un model temporal care scalează doza pe parcursul rulării, pentru o alimentare care nu este constantă. Fără model înseamnă că doza este aceeași la fiecare pas.';
$ec_lang['lpn_mixing_model']='Model de amestecare';
$ec_lang['lpn_mixing_model_tip']='Modelul de amestecare a apei deja aflate în acest bazin cu apa care intră. Amestecarea completă amestecă instantaneu toată apa care intră cu întregul volum al bazinului. Amestecarea în două compartimente umple mai întâi o zonă de admisie și trece surplusul în zona principală. Curgerea de tip piston FIFO evacuează apa în ordinea sosirii. Curgerea de tip piston LIFO o stivuiește, deci ultima apă intrată este prima ieșită. Alegerea afectează vârsta apei și concentrația reziduală, nu presiunea sau debitul.';
$ec_lang['lpn_mixing_mixed']='Amestecare completă';
$ec_lang['lpn_mixing_2comp']='Amestecare în două compartimente';
$ec_lang['lpn_mixing_fifo']='Curgere de tip FIFO';
$ec_lang['lpn_mixing_lifo']='Curgere de tip LIFO';
$ec_lang['lpn_mixing_fraction']='Fracție de amestecare';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='Ponderea din volumul bazinului pe care o ocupă zona de admisie, între 0 și 1. Doar amestecarea în două compartimente o folosește. Lăsați-o goală și tot bazinul este zona de admisie, ceea ce presupune EPANET.';
$ec_lang['lpn_reaction_bulk']='Coeficient de reacție în masă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Reacția în masa apei (vedeți Ajutorul EPANET), folosită pentru fiecare conductă și bazin care nu are un coeficient individual. Un număr negativ descompune substanța chimică, iar unul pozitiv o mărește. Necompletat înseamnă nicio reacție în masă.';
$ec_lang['lpn_reaction_wall']='Coeficient de reacție la perete';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Reacția la peretele conductei, folosită pentru orice conductă care nu are propriul coeficient. Un număr negativ descompune substanța chimică. Reacția este de ordinul întâi, cu excepția cazului în care un fișier EPANET importat precizează alt ordin, deci coeficientul este o lungime pe zi, scrisă în unitatea de lungime a proiectului. O casetă goală înseamnă nicio reacție la perete.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Doar această conductă. Lăsați-o goală și conducta folosește coeficientul stabilit pentru întreaga rețea la Setări, Calitatea apei.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Reacția din apa reținută în acest bazin, ca rată în 1/zi. Un număr negativ descompune substanța chimică, iar unul pozitiv o mărește. Apa stă într-un bazin mult mai mult decât în orice conductă, deci aici se pierde adesea concentrația reziduală. Gol înseamnă a folosi coeficientul de reacție în masă stabilit pentru întreaga rețea la Setări, Calcul, Calitatea apei.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Reacție în masă';
$ec_lang['lpn_reaction_wall_short']='Reacție la perete';
$ec_lang['lpn_reaction_tank_short']='Reacție';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/zi';
$ec_lang['lpn_reaction_day']='zi';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Ordinul reacției în masă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='Exponentul la care este ridicată concentrația pentru reacția din corpul apei. Este permis orice număr real. 1 este valoarea implicită și este folosită pentru majoritatea modelărilor descompunerii clorului. 0 face ca rata să fie independentă de cantitatea de substanță chimică prezentă.';
$ec_lang['lpn_reaction_order_tank']='Ordinul reacției în bazin';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='Exponentul la care este ridicată concentrația pentru reacția din apa reținută într-un bazin, separat de ordinul reacției în masă, astfel încât un bazin poate reacționa la un ordin diferit de conducte. Este permis orice număr real, iar 1 este valoarea implicită. EPANET îl indică drept ORDER TANK într-un fișier și nu oferă o casetă pentru el în propria interfață.';
$ec_lang['lpn_reaction_order_wall']='Ordinul reacției la perete';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 înseamnă că reacția la perete are loc conform coeficientului (coeficienților) dat(i). 0 înseamnă că nu are loc. Acesta este un comutator pornit-oprit. Valoarea implicită este 1.';
$ec_lang['lpn_reaction_order_zero']='0, ordin zero';
$ec_lang['lpn_reaction_order_first']='1, ordinul întâi';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Potențial limitativ';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='O concentrație spre care se îndreaptă substanța chimică în loc să se descompună până la nimic sau să crească fără limită. Reacția încetinește pe măsură ce apa se apropie de aceasta și se oprește acolo. Folosiți unități consecvente. Fără limită dacă este necompletat.';
$ec_lang['lpn_reaction_rough_corr']='Corelație cu rugozitatea';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Factor care corelează coeficientul de reacție la perete cu rugozitatea fiecărei conducte, astfel încât o conductă mai rugoasă reacționează mai repede. Când este stabilit, un coeficient de perete este calculat pentru fiecare conductă din rugozitatea ei, iar coeficientul unic de perete de mai sus nu este folosit. Nu este folosit dacă este necompletat.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Această pagină nu oferă niciun coeficient de reacție propriu. Nu există un test standard pentru unul, iar valorile de teren publicate pentru același tip de apă diferă cu un factor de zece, deci un număr furnizat aici ar fi citit ca o recomandare. Introduceți unul pe care l-ați măsurat sau pe care îl puteți cita, sau lăsați casetele goale pentru o substanță chimică ce nu reacționează.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Energie';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Rapoarte';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Rulare';
$ec_lang['lpn_energy_title']='Pompe: raport de energie';
$ec_lang['lpn_energy_menu']='Energie pompe';
$ec_lang['lpn_energy_efficiency']='Eficiența pompei (procent)';
$ec_lang['lpn_energy_efficiency_tip']='Eficiența globală (de la rețeaua electrică la apă) folosită pentru orice pompă care nu are propria curbă de eficiență. EPANET folosește 75 la sută atunci când nu se precizează nimic.';
$ec_lang['lpn_energy_price']='Prețul energiei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Costul unui kilowatt-oră. Se aplică oricărei pompe care nu are un preț individual. Gol înseamnă 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Costul unui kilowatt-oră la această pompă. Gol înseamnă a folosi prețul stabilit pentru întreaga rețea la Setări, Energie.';
$ec_lang['lpn_energy_price_pattern']='Model de preț';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Un model care multiplică prețul la fiecare pas al modelului, așa se precizează un tarif redus în afara orelor de vârf. Lăsați-l gol pentru un preț constant pe toată rularea.';
$ec_lang['lpn_energy_demand_charge']='Tarif de vârf de sarcină';
$ec_lang['lpn_energy_demand_charge_tip']='Pe kW, pentru sarcina de vârf cerută de pompe';
$ec_lang['lpn_energy_currency']='Monedă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Text tipărit lângă fiecare valoare de cost. Este doar o etichetă; folosiți o singură monedă peste tot.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Această pagină nu oferă niciun preț propriu. Cât costă energia depinde de furnizor, de țară, de oră și de an, deci un număr furnizat aici ar fi citit ca o recomandare. Introduceți prețul din propriul dvs. tarif.';
$ec_lang['lpn_energy_needs_run']='Energia pompelor este puterea integrată pe durata rulării, deci are nevoie de o simulare pe o perioadă extinsă: motorul EPANET și o durată totală de rulare. Stabiliți o Durată totală de rulare la Setări, Calcul, Timp, apăsați butonul Calculează, apoi deschideți Apă, Rapoarte, Energie pompe.';
$ec_lang['lpn_energy_no_pumps']='Această rețea nu are pompe, deci nu există niciun consum de putere.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Comparație scenarii';
$ec_lang['lpn_scncmp_menu_tip']='Un tabel de scenarii cu numărul de valori specifice, cea mai mică presiune și cea mai mare viteză ale fiecăruia, și un tabel de rezultate pe elemente care poate fi copiat într-o foaie de calcul';
$ec_lang['lpn_scncmp_running']='Se rezolvă fiecare scenariu…';
$ec_lang['lpn_scncmp_empty']='Nu a fost desenat încă nimic, deci nu este nimic de rezolvat.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Viteză maximă';
$ec_lang['lpn_scncmp_same']='La fel în fiecare scenariu';
$ec_lang['lpn_scncmp_period_note']='Acolo unde un scenariu are o durată totală de rulare, presiunea sa cea mai mică și viteza cea mai mare sunt extremele întregii rețele, la momentul afișat.';
$ec_lang['lpn_scncmp_current']='(deschis în prezent)';
$ec_lang['lpn_scncmp_note']='Fiecare scenariu este rezolvat dintr-o copie a desenului. Nimic de aici nu schimbă proiectul, iar scenariul în care lucrați rămâne așa cum era.';
$ec_lang['lpn_energy_over']='Pentru simularea pe o perioadă extinsă de {time}';
$ec_lang['lpn_energy_col_pump']='Pompă';
$ec_lang['lpn_energy_col_running']='% din rulare';
$ec_lang['lpn_energy_col_effic']='Efic.';
$ec_lang['lpn_energy_col_avg_kw']='kW med.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='Puterea medie folosită cât timp a funcționat această pompă. Nu este mediată pe perioadele de repaus, deci o pompă care a stat oprită în cea mai mare parte a simulării pe o perioadă extinsă raportează totuși puterea folosită cât timp a funcționat.';
$ec_lang['lpn_energy_col_peak_kw']='kW de vârf';
$ec_lang['lpn_energy_col_cost']='Costul';
$ec_lang['lpn_energy_total_kwh']='Energie consumată';
$ec_lang['lpn_energy_total_energy_cost']='Costul energiei';
$ec_lang['lpn_energy_peak_kw']='Consum de putere de vârf';
$ec_lang['lpn_energy_total_demand_charge']='Costul de vârf de sarcină';
$ec_lang['lpn_energy_total_cost']='Cost total';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Modificări de stare';
$ec_lang['lpn_reports_status_tip']='Tabel cronologic al modificărilor de stare citite din pașii de timp EPANET ai ultimei simulări pe perioadă extinsă: pompe și vane care se deschid sau se închid, bazine care se umplu, se golesc, ajung pline sau rămân fără apă, și pași care nu au convergit complet.';
$ec_lang['lpn_status_title']='Stare: modificări';
$ec_lang['lpn_status_needs_run']='Raportul de stare listează ce s-a schimbat în timpul unei simulări pe perioadă extinsă. Stabiliți o Durată totală de rulare la Setări, Calcul, Timp, apăsați Calculează, apoi deschideți Apă, Rapoarte, Modificări de stare.';
$ec_lang['lpn_status_empty']='Nimic nu și-a schimbat starea în această rulare.';
$ec_lang['lpn_status_col_event']='Eveniment';
$ec_lang['lpn_status_opened']='{type} {id} s-a deschis acum';
$ec_lang['lpn_status_closed']='{type} {id} s-a închis acum';
$ec_lang['lpn_status_filling']='{type} {id} se umple acum';
$ec_lang['lpn_status_emptying']='{type} {id} se golește acum';
$ec_lang['lpn_status_full']='{type} {id} s-a umplut acum';
$ec_lang['lpn_status_dry']='{type} {id} s-a golit acum';
$ec_lang['lpn_status_no_converge']='Soluția hidraulică la acest pas nu a convers complet; numerele afișate sunt din ultima sa iterație.';
$ec_lang['lpn_status_note']='Citit din aceeași rulare pe perioadă extinsă ca panoul Tabele și Raportul complet. Este listată doar o schimbare, nu fiecare pas.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Complet';
$ec_lang['lpn_reports_full_tip']='Tabel cu toate nodurile și legăturile la fiecare pas de raportare al ultimei rulări';
$ec_lang['lpn_full_title']='Raport complet';
$ec_lang['lpn_full_needs_run']='Raportul complet listează fiecare nod și fiecare legătură la fiecare pas de timp de raportare. Faceți clic pe Calculează, apoi deschideți Apă, Rapoarte, Complet.';
$ec_lang['lpn_full_note']='Un rând pentru fiecare nod sau legătură la fiecare pas de timp de raportare, în unitățile arătate în panoul Tabele. O celulă este goală acolo unde nodul sau legătura nu are acea mărime. Descărcarea, copierea sau tipărirea cuprinde fiecare pas de timp; tabelul de mai jos arată câte unul pe rând.';
$ec_lang['lpn_full_step_label']='Pas de timp';
$ec_lang['lpn_full_download_csv']='Descarcă CSV';
$ec_lang['lpn_full_print']='Tipărește raportul';
$ec_lang['lpn_full_col_time']='Timp (hr)';
$ec_lang['lpn_full_col_type']='Tip';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Concentrație';
$ec_lang['lpn_quality_named_concentration_short']='Concentrație {chemical}';
$ec_lang['lpn_full_row_count']='Rânduri ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Calibrare';
$ec_lang['lpn_reports_calib_tip']='Comparați datele de teren măsurate dintr-un fișier de calibrare cu ultima rulare: statistici, un grafic de corelație și comparații de medii.';
$ec_lang['lpn_calib_title']='Calibrare: raport';
$ec_lang['lpn_calib_param']='Parametru';
$ec_lang['lpn_calib_param_tip']='Mărimea pe care o măsoară fișierul de calibrare. Se păstrează câte un fișier pentru fiecare parametru.';
$ec_lang['lpn_calib_load']='Încarcă fișier de calibrare…';
$ec_lang['lpn_calib_load_tip']='Un fișier text cu un ID de locație, un moment și o valoare măsurată pe fiecare linie. Momentul se măsoară de la începutul simulării, în ore zecimale sau ore:minute. Punctul și virgula începe un comentariu. O linie cu doar un moment și o valoare aparține locației de deasupra ei.';
$ec_lang['lpn_calib_none']='Pentru acest parametru nu este încărcat niciun fișier de calibrare.';
$ec_lang['lpn_calib_session']='Un fișier de calibrare este păstrat doar pentru această sesiune. Nu este salvat cu proiectul și nici pe acest dispozitiv.';
$ec_lang['lpn_calib_file']='{file}: măsurători ({n}) în locații ({m}).';
$ec_lang['lpn_calib_units']='Valorile din fișier sunt citite în unitățile acestui proiect: {unit}.';
$ec_lang['lpn_calib_missing']='Numite în fișier, dar absente din această rețea: {ids}.';
$ec_lang['lpn_calib_missing_count']='Măsurători omise deoarece locația lor nu se află în această rețea: {n}.';
$ec_lang['lpn_calib_bad_lines']='Linii care nu au putut fi citite, omise: {lines}';
$ec_lang['lpn_calib_outside']='Măsurători în afara momentelor raportate de această rulare, omise: {n}.';
$ec_lang['lpn_calib_no_value']='Măsurători fără valoare calculată la momentul lor, omise: {n}.';
$ec_lang['lpn_calib_single']='Aceasta este o rulare pe o singură perioadă, deci fiecare măsurătoare este comparată cu unicul ei rezultat, indiferent de momentul indicat în fișier.';
$ec_lang['lpn_calib_needs_run']='Încă nu există rezultate de comparat. Raportul se completează după ce rețeaua a fost calculată.';
$ec_lang['lpn_calib_no_pairs']='Nicio măsurătoare nu a putut fi comparată, deci nu este nimic de reprezentat grafic.';
$ec_lang['lpn_calib_tab_stats']='Statistici';
$ec_lang['lpn_calib_tab_corr']='Grafic de corelație';
$ec_lang['lpn_calib_tab_means']='Comparații de medii';
$ec_lang['lpn_calib_col_location']='Locație';
$ec_lang['lpn_calib_col_n']='Nr. obs.';
$ec_lang['lpn_calib_col_obs_mean']='Medie observată';
$ec_lang['lpn_calib_col_sim_mean']='Medie calculată';
$ec_lang['lpn_calib_col_mean_err']='Eroare medie';
$ec_lang['lpn_calib_col_mean_err_tip']='Media diferențelor absolute dintre fiecare valoare observată și valoarea calculată la același moment.';
$ec_lang['lpn_calib_col_rms_err']='Eroare RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='Eroarea pătratică medie: rădăcina pătrată a mediei pătratelor diferențelor dintre valorile observate și cele calculate.';
$ec_lang['lpn_calib_network']='Rețea';
$ec_lang['lpn_calib_corr_means']='Corelația dintre medii: {r}';
$ec_lang['lpn_calib_corr_none']='Corelația dintre medii: necesită cel puțin două locații ale căror medii diferă.';
$ec_lang['lpn_calib_axis_obs']='Observat: {q}';
$ec_lang['lpn_calib_axis_sim']='Calculat: {q}';
$ec_lang['lpn_calib_observed']='Observat';
$ec_lang['lpn_calib_computed']='Calculat';
$ec_lang['lpn_calib_point']='{id}, {time}: observat {o}, calculat {s}';
$ec_lang['lpn_calib_corr_note']='Fiecare punct este o măsurătoare. Cu cât punctele se află mai aproape de linia diagonală, cu atât valorile calculate se potrivesc mai bine cu cele observate.';
$ec_lang['lpn_calib_ts_point']='Măsurat la {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Inelele sunt valori măsurate din fișierul de calibrare.';
$ec_lang['lpn_energy_no_price']='Nu este precizat niciun preț al energiei, deci fiecare cost de aici este zero. Stabiliți unul la Setări, Energie.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Această rețea precizează un preț de zero, deci fiecare cost de aici este zero. Schimbați-l la Setări, Energie.';
$ec_lang['lpn_energy_curve_note']='Aceste pompe indică o curbă de eficiență fără puncte: {ids}. Au funcționat la eficiența stabilită pentru întreaga rețea.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0,000';
$ec_lang['lpn_labels_col_drop']='Omis';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Nod și legătură';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Interval egal';
$ec_lang['lpn_color_mode_quantile']='Cuantile (număr egal)';
$ec_lang['lpn_color_mode_jenks']='Praguri naturale (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Deviație standard';
$ec_lang['lpn_color_mode_pretty']='Frumos (rotunjit)';
$ec_lang['lpn_color_mode_log']='Logaritmic';
$ec_lang['lpn_color_mode_manual']='Manual';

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
$ec_lang['lpn_library_menu']='Biblioteci';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Modele';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Un model este o listă de multiplicatori care se repetă. Fiecare se aplică pentru un pas de timp al modelului, deci 24 de numere cu un pas de o oră alcătuiesc o zi care se repetă. O cerință de 10 cu un multiplicator de 1,5 este 15 în acel moment.';
$ec_lang['lpn_library_curves']='Curbe';
$ec_lang['lpn_library_curves_tip']='Sarcina sau eficiența pompei în funcție de debit, pierderea vanei în funcție de debit, sau volumul bazinului în funcție de adâncime';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Curbele sunt atașate pompelor și vanelor. Pentru o curbă de sarcină a pompei, rularea folosește o curbă ajustată prin puncte, așa cum este arătată; pentru orice alt tip, punctele sunt unite prin segmente drepte, așa cum sunt arătate.';
$ec_lang['lpn_library_curve_add']='Adaugă o curbă';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Tip de curbă';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Ecuație';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='Curba ajustată prin puncte și linia desenată pe graficul de mai jos. Este calculată din puncte de fiecare dată când este afișată și nu este niciodată stocată, iar numerele ei sunt în unitățile arătate de tabelul de mai sus. Rezolvitorul intern rulează pe această ecuație; motorul EPANET citește chiar punctele.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Selectați una sau două coloane dintr-un tabel de calcul, copiați-le și lipiți-le în prima celulă în care doriți să ajungă. Rândurile sunt adăugate pe măsură ce sunt necesare. Puteți lipi și linii copiate direct dintr-un fișier EPANET, inclusiv numele curbei.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Elimină acest punct';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Copiază punctele';
$ec_lang['lpn_library_curve_copy_tip']='Copiază fiecare punct ca două coloane, gata de lipit într-un tabel de calcul.';
$ec_lang['lpn_library_curve_copy_manual']='Copiază aceste puncte';
$ec_lang['lpn_library_curve_used_by']='Elemente care folosesc această curbă';
$ec_lang['lpn_library_curve_unused']='Nimic nu folosește această curbă.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Această curbă este folosită de elemente ({count}): {ids}. Atribuiți-le mai întâi altă curbă, apoi ștergeți-o pe aceasta.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Tipuri de conductă';
$ec_lang['lpn_library_pipetypes_tip']='Un tip de conductă este o definiție la care se pot referi mai multe conducte pentru diametrul, rugozitatea și coeficienții de reacție ai lor. Editarea definiției editează fiecare conductă care o folosește.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Fiecare proiect are o bibliotecă separată de tipuri de conductă. Proprietățile pot fi lăsate necompletate într-o definiție de tip de conductă; de exemplu, un tip de conductă poate specifica o rugozitate și niciun diametru. Tipurile de conductă sunt atribuite conductelor în proprietățile conductei. Editarea unei definiții aici modifică fiecare conductă care o referențiază.';
$ec_lang['lpn_library_pipetype_add']='Adaugă un tip de conductă';
$ec_lang['lpn_library_pipetype_blank_tip']='Proprietățile necompletate dintr-o definiție de tip de conductă sunt lăsate să fie introduse individual pentru fiecare conductă.';
$ec_lang['lpn_library_pipetype_used_by']='Conducte care folosesc acest tip';
$ec_lang['lpn_library_pipetype_unused']='Nimic nu folosește acest tip de conductă.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Acest tip de conductă este folosit de conducte ({count}): {ids}. Detașați-l de acestea înainte de a-l șterge.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Tip de conductă';
$ec_lang['lpn_field_pipetype_tip']='Tipul de conductă din biblioteca proiectului pe care îl folosește această conductă. Proprietățile incluse în tipul de conductă sunt dezactivate pentru editare aici. Detașați tipul de conductă pentru a activa editarea aici.';
$ec_lang['lpn_pipetype_none']='Niciun tip de conductă ales';
$ec_lang['lpn_pipetype_detach']='Detașează de tipul de conductă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Copiază în conductă valorile pe care aceasta le citește din tipul ei și încetează să mai folosească tipul. Valorile conductei nu se schimbă acum, iar de acum înainte aceste valori se editează aici.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Fitinguri';
$ec_lang['lpn_library_fittings_tip']='Fitinguri cu coeficienți de pierdere locală grupate în liste';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Fiecare proiect are o bibliotecă separată de fitinguri. O listă de fitinguri conține fitinguri cu o cantitate pentru fiecare și se însumează într-un singur coeficient de pierdere locală. Atât conductele, cât și tipurile de conductă se pot referi la o listă.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='Fitingurile oferite aici sunt cele treisprezece din Tabelul 3.3 al manualului utilizatorului EPANET 2.2. Alegerea unuia copiază coeficientul său în rând, unde poate fi modificat. Un coeficient depinde de dimensiunea și de marca fitingului, deci tratați tabelul ca punct de plecare, nu ca valori finale.';
$ec_lang['lpn_library_fittings_add']='Adaugă o listă de fitinguri';
$ec_lang['lpn_library_fittings_used_by']='Conducte care folosesc această listă de fitinguri';
$ec_lang['lpn_library_fittings_unused']='Nimic nu folosește această listă de fitinguri.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Această listă de fitinguri este folosită de conducte ({count}): {ids}. Detașați-o de acestea înainte de a o șterge.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Biblioteci…';
$ec_lang['lpn_library_import_tip']='Alegeți un alt fișier proiect și copiați biblioteci întregi din el în acest proiect. Tot ce are deja un nume folosit aici este omis și listat, deci nimic din ce aveți deja nu se schimbă.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Alegeți ce să copiați din {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Fiecare bibliotecă bifată este copiată integral. Ștergeți ulterior ce nu doriți, în același fel în care ștergeți orice altă intrare.';
$ec_lang['lpn_library_import_go']='Importă';
$ec_lang['lpn_library_import_no_libraries']='Acel fișier proiect nu are nicio bibliotecă de copiat.';
$ec_lang['lpn_library_import_heading']='Importat din {file}';
$ec_lang['lpn_library_import_added']='Copiate: {names}';
$ec_lang['lpn_library_import_conflict']='Omise, pentru că acest proiect are deja una cu același nume: {names}. Nimic de aici nu a fost schimbat. Redenumiți una dintre ele și importați din nou dacă le doriți pe amândouă.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Acel fișier proiect nu are niciuna dintre acestea de copiat.';
$ec_lang['lpn_library_import_curve_shape']='Aceste curbe au fost preluate exact așa cum le-a scris fișierul, iar o rulare nu poate folosi una dintre ele până când prima ei coloană crește de la un punct la următorul: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Aceste tipuri de conductă se referă la o listă de fitinguri pe care acest proiect nu o are: {names}. Importați biblioteca de fitinguri din același fișier pentru a rezolva aceste referințe.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Avertisment: Neconcordanță de unități. Va fi importat ca atare. Nerecomandat.';
$ec_lang['lpn_library_import_units_line']='{name}: acest proiect arată {mine}, fișierul arată {theirs}.';
$ec_lang['lpn_fitting_qty']='Cantitate';
$ec_lang['lpn_fitting_name']='Fiting';
$ec_lang['lpn_fitting_k']='Coeficient';
$ec_lang['lpn_fitting_add']='Adaugă un fiting';
$ec_lang['lpn_fitting_remove']='Elimină';
$ec_lang['lpn_fitting_total']='Coeficient total de pierdere locală (minoră), k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Listă de fitinguri';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='O listă de fitinguri din biblioteca proiectului. Cantitățile și coeficienții ei sunt însumați în coeficientul de pierdere locală al acestei conducte, iar caseta coeficientului devine apoi doar pentru citire. Nu alegeți nicio listă pentru a introduce coeficientul direct.';
$ec_lang['lpn_fittings_none']='Nicio listă de fitinguri aleasă';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Vană cu ventil (glob), complet deschisă';
$ec_lang['lpn_fitting_angle']='Vană de colț, complet deschisă';
$ec_lang['lpn_fitting_swingcheck']='Vană de reținere cu clapetă, complet deschisă';
$ec_lang['lpn_fitting_gate']='Vană cu sertar, complet deschisă';
$ec_lang['lpn_fitting_elbow_short']='Cot cu rază scurtă';
$ec_lang['lpn_fitting_elbow_medium']='Cot cu rază medie';
$ec_lang['lpn_fitting_elbow_long']='Cot cu rază lungă';
$ec_lang['lpn_fitting_elbow_45']='Cot de 45 de grade';
$ec_lang['lpn_fitting_return_bend']='Cot de întoarcere închis';
$ec_lang['lpn_fitting_tee_run']='Teu standard, curgere prin traseul drept';
$ec_lang['lpn_fitting_tee_branch']='Teu standard, curgere prin ramificație';
$ec_lang['lpn_fitting_entrance']='Intrare cu muchie ascuțită';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Ieșire';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Alt fiting';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Fișierul EPANET exportat este echivalent numeric cu acest proiect. Dar nu are loc pentru următoarele lucruri:';
$ec_lang['lpn_inp_export_flat_types']='Conducte de aici ({n}) se referă la tipuri de conductă ({t}). În fișier, fiecare dintre acele conducte poartă propria copie a numerelor, deci răspunsurile sunt aceleași. Ce nu poate păstra fișierul este tipul de conductă în sine, deci legătura dintre o definiție și fiecare conductă care o folosește este înregistrată doar în fișierul de proiect.';
$ec_lang['lpn_inp_export_flat_coords']='Un fișier EPANET păstrează o singură poziție pentru fiecare nod. Acest scenariu plasează {n} dintre ele în altă parte, iar acestea sunt pozițiile din fișier. Fiecare alt scenariu își păstrează propriile poziții doar în fișierul dvs. de proiect.';
$ec_lang['lpn_inp_export_flat_fittings']='Un fișier EPANET nu poate reține lista de coturi, vane și teuri din fișierul dvs. de proiect. Coeficientul de pierdere locală al conductelor de aici ({n}) este însumat dintr-o listă de fitinguri. Totalul intră în fișier exact așa cum este, deci nimic din răspunsuri nu se schimbă.';
$ec_lang['lpn_library_controls']='Comenzi';
$ec_lang['lpn_library_controls_tip']='Un control este o instrucțiune care deschide sau închide o legătură, sau îi schimbă setarea, pe baza nivelului apei dintr-un bazin, a presiunii dintr-un nod sau a timpului.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Adaugă un model';
$ec_lang['lpn_library_pattern_values']='Multiplicatori';
$ec_lang['lpn_library_pattern_values_tip']='Multiplicatorii, separați prin spații sau virgule. Lipiți o coloană dintr-un tabel de calcul dacă aveți una. Lista se repetă cât durează rularea, deci nu trebuie să acopere întreaga rulare.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Multiplicatori: {n}, la {step} distanță, acoperind {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Pas';
$ec_lang['lpn_library_pattern_none']='Niciun model';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Implicit';
$ec_lang['lpn_settings_default_pattern']='Model implicit de cerință';
$ec_lang['lpn_settings_default_pattern_tip']='Fiecare joncțiune fără model folosește acesta.';
$ec_lang['lpn_junction_pattern_unknown']='Niciun model din acest proiect nu are ID-ul {id}, deci joncțiunea a rămas neschimbată.';
$ec_lang['lpn_settings_default_pattern_none']='Niciunul (constant)';
$ec_lang['lpn_demand_pattern_default']='(implicit: {id})';
$ec_lang['lpn_demand_pattern_constant']='(constant)';
$ec_lang['lpn_library_pattern_default_mark']='(implicit)';
$ec_lang['lpn_library_pattern_default_tip']='Modelul de cerință implicit. Schimbați-l la Setări, Model de cerință implicit.';
$ec_lang['lpn_library_pattern_default_deleted_to']='Modelul {id} era modelul de cerință implicit. Joncțiunile fără model folosesc acum modelul {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='Modelul {id} era modelul de cerință implicit. Joncțiunile fără model folosesc acum o cerință constantă.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Scenarii care l-au folosit și ele ca model implicit: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='Modelul {id} era modelul implicit al cerinței în aceste scenarii: {list}.';
$ec_lang['lpn_library_control_add']='Adaugă o comandă';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='O propoziție, cu cuvintele folosite de EPANET. Patru forme: LINK 9 OPEN IF NODE 2 BELOW 110, LINK 9 CLOSED IF NODE 2 ABOVE 140, LINK 10 OPEN AT TIME 1, și LINK 12 CLOSED AT CLOCKTIME 3 AM. În loc de OPEN sau CLOSED puteți scrie un număr, care este o setare de vană sau o turație de pompă. Lăsați cuvintele-cheie în engleză; acestea sunt cele pe care le citește pagina.';
$ec_lang['lpn_library_control_ok']='✓ Înțeleasă';
$ec_lang['lpn_library_control_bad']='⚠ Neînțeleasă';
$ec_lang['lpn_library_control_missing']='⚠ Această rețea nu are nimic numit {id}';
$ec_lang['lpn_library_rules']='Reguli';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='O regulă deschide sau închide o legătură, sau îi schimbă setarea, atunci când un nivel de apă, o presiune, un debit sau timpul atinge o valoare stabilită. O regulă poate testa mai multe condiții și poate specifica acțiunea de întreprins când condiția este falsă.';
$ec_lang['lpn_library_rule_add']='Adaugă o regulă';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='O clauză pe linie. Urmează descrieri cu exemple în MAJUSCULE. Linia 1: Numele regulii, „RULE 1”. Linia 2: O condiție, „IF TANK 2 LEVEL BELOW 17.1”. Linia 3: O acțiune, „THEN PUMP 9 STATUS IS OPEN”. Linia 4: O prioritate, „PRIORITY 1”. Adăugați linii „AND” sau „OR” pentru a testa mai multe condiții și linii „ELSE” pentru a specifica acțiunea când condiția este falsă. O condiție poate citi LEVEL, HEAD, GRADE, PRESSURE sau DEMAND pe un nod, FLOW, STATUS sau SETTING pe o legătură, sau TIME și CLOCKTIME pe SYSTEM. Folosiți unități de proiect consecvente. Cuvintele cheie trebuie să fie în engleză.';
$ec_lang['lpn_library_rule_ok']='✓ Această regulă a fost citită';
$ec_lang['lpn_library_rule_bad']='⚠ Această regulă nu a putut fi citită';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Cerință de bază';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='Debitul pe care îl preia acest nod la pasul de timp afișat: fiecare cerință de bază înmulțită cu propriul model, însumate. Este un rezultat, nu o intrare.';
$ec_lang['lpn_field_demand_pattern']='Model de cerință';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Adaugă categorie de cerință';
$ec_lang['lpn_demand_remove']='Elimină această cerință';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Model de sarcină';
$ec_lang['lpn_field_head_pattern_tip']='Modelul nivelului de apă al acestui rezervor pe durata rulării. Sarcina de mai sus este înmulțită cu modelul.';
$ec_lang['lpn_field_pump_speed']='Turație relativă';
$ec_lang['lpn_field_pump_speed_tip']='Relativă la turația folosită pentru a genera curba de performanță publicată a pompei. Ignorată (nescalată) dacă există un model de turație.';
$ec_lang['lpn_field_speed_pattern']='Model de turație';
$ec_lang['lpn_field_speed_pattern_tip']='Fiecare intrare a modelului dă turația relativă pentru acea parte a rulării, în loc să scaleze o valoare de bază.';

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
$ec_lang['lpn_search_menu']='Căutați un loc după nume…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='Permisiunea este cerută la prima utilizare, deoarece căutările sunt trimise serviciului de nume de locuri OpenStreetMap.';
$ec_lang['lpn_search_bar']='Căutați după nume…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='Căutarea după numele locului trimite cuvintele pe care le introduceți către nominatim.openstreetmap.org, serviciul gratuit de nume de locuri al OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='Acesta este un serviciu diferit de imaginile hărții stradale din spatele proiectului. Imaginile arată doar unde priviți. O căutare arată ce ați introdus. Serviciul de nume de locuri va primi cuvintele de căutare și adresa dvs. IP. Nu trimitem nimic altceva și nu păstrăm nicio evidență a căutărilor dvs.';
$ec_lang['lpn_search_consent_3']='Ne permiteți să trimitem căutările dvs. către serviciul de nume de locuri?';
$ec_lang['lpn_search_consent_4']='Dacă răspundeți nu, totul altceva de pe această pagină continuă să funcționeze exact ca acum, inclusiv Mergi la o latitudine și o longitudine. Reținem un da, pentru a nu mai fi nevoie să întrebăm din nou. Un nu nu este stocat deloc.';
$ec_lang['lpn_search_refused']='Căutarea după nume de loc este dezactivată și nu s-a trimis nimic. Comanda Mergi la o latitudine și o longitudine funcționează în continuare.';
$ec_lang['lpn_search_prompt']='Căutați un loc după nume. Un oraș, o stradă, un reper — de exemplu: Petaluma, California';
$ec_lang['lpn_search_empty']='Introduceți un nume de loc de căutat.';
$ec_lang['lpn_search_working']='Se caută…';
$ec_lang['lpn_search_busy']='O căutare rulează deja. Așteptați să se termine.';
$ec_lang['lpn_search_choose']='Mai multe locuri se potrivesc. Care dintre ele?';
$ec_lang['lpn_search_nochoice']='Nimic nu a fost ales, deci harta nu s-a mutat.';
$ec_lang['lpn_search_badchoice']='Acesta nu este unul dintre numerele din listă.';
$ec_lang['lpn_search_none']='Nu s-a găsit nimic pentru acest nume.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Serviciul de nume de locuri a limitat rata cererilor. Așteptați un minut și încercați din nou.';
$ec_lang['lpn_search_http']='Serviciul de nume de locuri a returnat o eroare.';
$ec_lang['lpn_search_timeout']='Serviciul de nume de locuri nu a răspuns la timp. Restul acestei pagini funcționează fără el.';
$ec_lang['lpn_search_unreadable']='Serviciul de nume de locuri a returnat un răspuns pe care această pagină nu l-a putut citi.';
$ec_lang['lpn_search_offline']='Nu am putut contacta serviciul de nume de locuri. Este posibil să fiți offline. Tot restul acestei pagini funcționează fără el, inclusiv Mergi la o latitudine și o longitudine.';
$ec_lang['lpn_search_toofast']='Serviciul de nume de locuri permite o căutare pe secundă. Încercați din nou peste puțin timp.';
$ec_lang['lpn_search_nofetch']='Acest browser nu poate contacta serviciul de nume de locuri.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox asamblează aceste date din multe seturi publice de date de cotă, deci acuratețea depinde de locație. Acolo unde există o ridicare lidar națională, cum ar fi USGS 3DEP în cea mai mare parte a Statelor Unite și echivalentele ei în alte părți, poate fi mai bună de 1 m pe orizontală și de câteva zecimi de metru pe verticală. Acolo unde există doar date globale, este de circa 30 m pe orizontală și câțiva metri pe verticală. Mapbox nu raportează care sursă se aplică. Tratați-o ca pe o hartă cu curbe de nivel, nu ca pe o ridicare topografică, și verificați orice valoare de care depinde proiectul.';
$ec_lang['lpn_terrain_consent_1']='Completarea cotelor trimite poziția fiecărui nod care are nevoie de una — latitudinea și longitudinea sa — către api.mapbox.com, pentru a afla înălțimea terenului acolo.';
$ec_lang['lpn_terrain_consent_2']='Aceasta este o întrebare diferită de imaginile hărții din spatele proiectului dvs. Imaginile arată doar unde priviți. Aceste poziții sunt chiar rețeaua dvs. Mapbox va primi acele coordonate și adresa dvs. IP. Nu trimitem nimic altceva: niciun nume, nicio conductă, niciun proiect. Nu păstrăm nicio evidență a acestui lucru, și nimic nu este stocat pe acest dispozitiv în afară de răspunsul dvs. la această întrebare.';
$ec_lang['lpn_terrain_consent_3']='Ne permiteți să trimitem pozițiile nodurilor dvs. către Mapbox?';
$ec_lang['lpn_terrain_consent_4']='Dacă răspundeți nu, tot restul acestei pagini continuă să funcționeze exact ca acum, iar cotele pot fi introduse manual ca înainte. Reținem un da, pentru a nu mai întreba din nou. Un nu nu este stocat deloc.';
$ec_lang['lpn_terrain_refused']='Cotele nu au fost completate și nu s-a trimis nimic. Ele pot fi introduse manual ca înainte.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Completați cota a {n} nod(uri) din Mapbox DEM?';
$ec_lang['lpn_terrain_confirm_default_1']='Fiecare nod are deja o cotă, iar {n} dintre ele sunt încă la {v}, care este cota cu care începe un nod nou, nu una introdusă de dvs.';
$ec_lang['lpn_terrain_confirm_default_2']='Înlocuiți cota acelor noduri ({n}) cu valori din Mapbox DEM?';
$ec_lang['lpn_terrain_keep']='{k} noduri au deja o cotă și nu vor fi modificate.';
$ec_lang['lpn_terrain_undo']='Un singur Undo (Ctrl-Z) le readuce pe toate.';
$ec_lang['lpn_terrain_requests']='{n} cereri către api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Cotele sunt deja în curs de completare. Așteptați să se termine.';
$ec_lang['lpn_terrain_offmap']='Aceste poziții de noduri nu se află pe harta de teren, deci nu s-a trimis nimic.';
$ec_lang['lpn_terrain_too_wide']='Aceste noduri acoperă o parte prea mare din Pământ pentru a fi citite într-o singură operație ({n} cereri de dale). Nu s-a trimis nimic.';
$ec_lang['lpn_terrain_cancelled']='Nimic nu a fost schimbat și nimic nu a fost trimis.';
$ec_lang['lpn_terrain_nofetch']='Acest browser nu poate contacta serviciul de teren.';
$ec_lang['lpn_terrain_working']='Se citește suprafața terenului…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Serviciul de teren a refuzat cererea ({status}), deci nicio cotă nu a fost modificată. Este posibil ca tokenul Mapbox folosit de acest site să nu permită adresa web pe care vă aflați.';
$ec_lang['lpn_terrain_failed']='Nu am putut contacta serviciul de teren, deci nicio cotă nu a fost schimbată. Este posibil să fiți offline. Tot restul acestei pagini funcționează fără el.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Serviciul de teren a limitat rata cererilor (429), deci nicio cotă nu a fost schimbată. Încercați din nou peste un minut.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Serviciul de teren a răspuns cu o eroare ({status}), deci nicio cotă nu a fost schimbată. Nimic nu este în neregulă cu rețeaua dvs.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Niciunul dintre acele noduri nu are o poziție pe Pământ, deci nu s-a trimis nimic și nicio cotă nu a fost schimbată. Citirea suprafeței terenului necesită un proiect în latitudine și longitudine, sau unul pe o proiecție pe care această pagină o poate plasa.';
$ec_lang['lpn_terrain_done']='{n} cote completate.';
$ec_lang['lpn_terrain_missed']='{m} nu au putut fi citite și sunt încă necompletate.';
$ec_lang['lpn_terrain_partial']='{f} dale de teren nu au răspuns.';
$ec_lang['lpn_terrain_will_ids']='Aceste noduri vor primi o cotă: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Acele noduri sunt: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Aceste noduri au primit o cotă: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Aceste noduri încă nu au nicio cotă: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, și încă {n}';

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
$ec_lang['lpn_analyze_menu']='Analiză';
$ec_lang['lpn_analyze_menu_tip']='Analize care rulează rețeaua pe o copie: debitul de incendiu la fiecare joncțiune, pierderea fiecărei conducte, pompe și vane, și cerințele mărite sau reduse proporțional.';
$ec_lang['lpn_ff_menu']='Analiza debitului de incendiu…';
$ec_lang['lpn_ff_menu_tip']='Testați fiecare joncțiune selectată pentru debitul de incendiu și verificați efectul asupra restului sistemului';
$ec_lang['lpn_ff_title']='Debit de incendiu: analiză';
$ec_lang['lpn_ff_intro']='Fiecare joncțiune, pe rând, preia un debit de incendiu peste cerința ei existentă. Rularea folosește o copie a rețelei la pasul de timp de pe ecran, deci nimic din proiect nu se schimbă.\n\nCând proiectul are o simulare pe perioadă extinsă, Pas de raportare testat selectează condiția: pasul de timp de pe ecran, un pas de raportare ales, pasul de raportare cu cea mai mică presiune dintre joncțiunile testate sau fiecare pas de raportare. Ultima opțiune rulează baleierea la fiecare pas de raportare cu nivelurile bazinelor, modelele de cerință și stările legăturilor din acel pas și arată fiecare joncțiune la propriul ei pas cel mai defavorabil, pasul cu cel mai mic debit disponibil, în coloana Pasul cu cel mai mic debit.\n\nDebitul de incendiu se testează în mod normal la cerința zilei maxime, deci setați mai întâi rețeaua în această condiție.\n\nFiecare joncțiune testată necesită aproximativ 16 rezolvări ale întregii rețele, deci un sistem mare durează minute: alegeți joncțiunile înainte de rulare și opriți oricând pentru a păstra rezultatele parțiale.';
$ec_lang['lpn_ff_scope']='Joncțiuni de testat';
$ec_lang['lpn_ff_all']='Toate joncțiunile';
$ec_lang['lpn_ff_selected']='Joncțiunile selectate';
$ec_lang['lpn_ff_no_junctions']='Acest proiect nu are încă nicio joncțiune, deci nu este nimic de testat.';
$ec_lang['lpn_ff_no_selection']='Nicio joncțiune nu este selectată. Selectați joncțiuni sau alegeți opțiunea Toate.';
$ec_lang['lpn_ff_skipped']='{n} elemente selectate nu sunt joncțiuni, deci nu au fost testate.';
$ec_lang['lpn_ff_required']='Debit de incendiu necesar';
$ec_lang['lpn_ff_required_tip']='Debitul necesar la un hidrant conform codului de incendiu aplicabil sau autorității pentru incendii. Fiecare joncțiune este testată față de această valoare, cu excepția cazului în care pentru ea este introdus un debit de incendiu necesar.';
$ec_lang['lpn_ff_required_own']='Joncțiunile cu un debit de incendiu necesar individual sunt testate față de acea valoare. Numărul lor: {n}.';
$ec_lang['lpn_ff_required_node_tip']='Debitul de incendiu necesar la această joncțiune pentru destinația terenului pe care o deservește, conform codului de incendiu aplicabil sau autorității pentru incendii. Lăsați gol pentru a testa joncțiunea față de valoarea din caseta Debit de incendiu: analiză.';
$ec_lang['lpn_ff_residual']='Presiune reziduală de menținut';
$ec_lang['lpn_ff_residual_tip']='Presiunea pe care joncțiunea trebuie să o mențină în continuare în timp ce livrează debitul de incendiu. AWWA M31 și NFPA 291 folosesc 20 psi (140 kPa).';
$ec_lang['lpn_ff_design']='Verificare de proiectare (efect asupra sistemului)';
$ec_lang['lpn_ff_design_tip']='O întrebare separată de dacă joncțiunea poate livra debitul: cu acel debit preluat acolo, scade vreo altă joncțiune sub presiunea sa minimă sau depășește vreo conductă limita sa de viteză? Această verificare nu necesită niciun calcul suplimentar.';
$ec_lang['lpn_ff_design_off']='Niciuna';
$ec_lang['lpn_ff_design_all']='Toate';
$ec_lang['lpn_ff_design_selected']='Selectate';
$ec_lang['lpn_ff_design_no_selection']='Domeniul verificării de proiectare este setat pe Selectate, dar niciun element nu este selectat. Selectați elemente pe hartă sau alegeți Toate.';
$ec_lang['lpn_ff_minpressure']='Cea mai mică presiune permisă în sistem';
$ec_lang['lpn_ff_minpressure_tip']='O joncțiune care scade sub aceasta în timp ce alta își preia debitul de incendiu este raportată ca o problemă de proiectare.';
$ec_lang['lpn_ff_maxvelocity']='Cea mai mare viteză permisă';
$ec_lang['lpn_ff_maxvelocity_tip']='O conductă care depășește aceasta în timp ce se preia un debit de incendiu este raportată ca o problemă de proiectare.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='Presiunea este modelată chiar la joncțiune, metoda obișnuită. Hidrantul, lateralul și ajutajul lui nu sunt modelate, iar presiunea la ajutaj este mai mică decât la nod.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Este folosit rezolvitorul intern.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Este folosit motorul EPANET.';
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
$ec_lang['lpn_ff_run_title']='Rulare debit de incendiu';
$ec_lang['lpn_ff_calculate']='Rulează';
$ec_lang['lpn_ff_stop']='Oprește';
$ec_lang['lpn_ff_working']='Se lucrează: {done} din {total} joncțiuni.';
$ec_lang['lpn_ff_stopped']='Oprit după {done} din {total} joncțiuni. Rezultatele de mai jos sunt cele deja terminate.';
$ec_lang['lpn_ff_cost']='Această rulare a rezolvat întreaga rețea de {solves} ori.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Desenul s-a schimbat, deci rezultatele debitului de incendiu au fost șterse. Rulați din nou.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Șterge inelele';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='{clean} joncțiuni au trecut toate verificările. {fire} joncțiuni nu au satisfăcut debitul de incendiu. {design} joncțiuni au afectat restul sistemului.';
$ec_lang['lpn_ff_summary_error']='Joncțiuni care nu au putut fi rezolvate ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Fiecare joncțiune testată';
$ec_lang['lpn_ff_col_junction']='Joncțiune';
$ec_lang['lpn_ff_col_static']='Presiune statică';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='Presiunea la această joncțiune înainte de a se prelua orice debit de incendiu, cu cerințele obișnuite ale sistemului încă în funcțiune. Nimic nu este oprit pentru a o măsura, deci aceasta nu este o presiune la debit zero pentru sistem; este aceeași presiune pe care harta o arată la această joncțiune. Atât AWWA M31, cât și NFPA 291 numesc această citire presiune statică, iar de aici pornește un test de debit de incendiu.';
$ec_lang['lpn_ff_col_available']='Debit disponibil';
$ec_lang['lpn_ff_col_required']='Debit necesar';
$ec_lang['lpn_ff_col_residual']='Reziduală menținută';
$ec_lang['lpn_ff_col_atrequired']='Presiune la debit necesar';
$ec_lang['lpn_ff_col_affected']='Cel mai grav efect';
$ec_lang['lpn_ff_col_limit']='Limită de proiectare';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Neverificat';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Statică eșuată, deci neverificat';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Moduri de eșec';
$ec_lang['lpn_ff_mode_fire']='Incendiu';
$ec_lang['lpn_ff_mode_design']='Proiectare';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Niciunul';
$ec_lang['lpn_ff_col_solves']='Rulări';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Presiune și viteză';
$ec_lang['lpn_ff_atleast']='mai mult de {flow}';
$ec_lang['lpn_ff_more']='și încă {n} afectate';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='Încă {n} joncțiuni nu sunt afișate.';
$ec_lang['lpn_ff_rows_more_links']='Legături neafișate: {n}.';
$ec_lang['lpn_ff_design_none']='Cu debitul de incendiu al fiecărei joncțiuni testate preluat pe rând, nimic din domeniul verificării de proiectare nu și-a depășit limitele.';
$ec_lang['lpn_ff_design_off_note']='Efectul asupra restului sistemului nu a fost verificat în această rulare.';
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
$ec_lang['lpn_ff_iso']='Insurance Services Office (ISO) creditează un singur hidrant cu cel mult {flow}. Această limită nu este aplicată aici, deoarece o joncțiune poate reprezenta mai mult de un hidrant.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Deja sub presiunea reziduală înainte de a se prelua vreun debit de incendiu';
$ec_lang['lpn_ff_err_converge']='Rețeaua nu a convers.';
$ec_lang['lpn_ff_err_solve']='Rezolvitorul a raportat o eroare și nu a dat niciun răspuns.';
$ec_lang['lpn_ff_err_not_junction']='Nu este o joncțiune';
$ec_lang['lpn_ff_err_unknown']='Niciun rezultat. Cod de eroare: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Analiza criticității…';
$ec_lang['lpn_crit_menu_tip']='Scoateți pe rând din rețea fiecare conductă, pompă și vană și raportați efectul asupra sistemului.';
$ec_lang['lpn_crit_title']='Criticitate: analiză';
$ec_lang['lpn_crit_intro']='Fiecare element este scos pe rând din rețea, iar rețeaua este rezolvată la pasul de timp de pe ecran, în scenariul activ. Nimic din proiect nu este modificat; întreaga rulare se face pe o copie.\n\nCând proiectul are o simulare pe perioadă extinsă, Pas de raportare testat poate fi setat la Întreaga rulare. Fiecare scoatere din funcțiune este atunci simulată pe întreaga rulare, iar tabelul raportează cea mai mică presiune și pasul de raportare la care apare, orele petrecute de orice joncțiune sub cea mai mică presiune permisă, pasul de raportare la care un bazin se golește prima dată și cea mai mare cerință neservită pe parcursul rulării. Cele mai mici presiuni sunt citite numai înainte ca un bazin să se golească.';
$ec_lang['lpn_crit_scope']='Legături de întrerupt';
$ec_lang['lpn_crit_scope_tip']='Toate conductele, pompele și vanele, sau doar cele selectate pe hartă. Alegeți setul înainte de a rula.';
$ec_lang['lpn_crit_scope_all']='Toate legăturile';
$ec_lang['lpn_crit_scope_selected']='Legăturile selectate';
$ec_lang['lpn_crit_minpressure']='Cea mai mică presiune permisă';
$ec_lang['lpn_crit_minpressure_tip']='Este același număr ca în caseta Cea mai mică presiune permisă în sistem din Debit de incendiu: analiză. Dacă îl schimbați aici, se schimbă și acolo.';
$ec_lang['lpn_crit_col_asset']='Element';
$ec_lang['lpn_crit_col_unserved']='Cerință neservită';
$ec_lang['lpn_crit_col_cutoff']='Joncțiuni izolate';
$ec_lang['lpn_crit_col_below']='Joncțiuni sub minim';
$ec_lang['lpn_crit_summary']='Elemente care lasă cerința neservită, o joncțiune fără alimentare sau o joncțiune sub {pressure} ({n} din {total}).';
$ec_lang['lpn_crit_baseline_below']='Joncțiuni deja sub această valoare fără nimic întrerupt: {n}. Ele nu sunt numărate.';
$ec_lang['lpn_crit_working']='Se lucrează: {done} din {total} elemente.';
$ec_lang['lpn_crit_stopped']='Oprit după {done} din {total} elemente. Rezultatele de mai jos sunt cele deja terminate.';
$ec_lang['lpn_crit_no_selection']='Nicio legătură nu este selectată. Selectați legături sau alegeți Toate legăturile.';
$ec_lang['lpn_crit_no_links']='Acest proiect nu are încă nicio legătură, deci nu este nimic de întrerupt.';
$ec_lang['lpn_crit_busy']='Altă analiză rulează. Opriți-o sau așteptați să se termine.';
$ec_lang['lpn_crit_skipped']='{n} elemente selectate nu sunt legături, deci nu au fost întrerupte.';
$ec_lang['lpn_crit_stale']='Desenul s-a schimbat, deci rezultatele criticității au fost șterse. Rulați din nou.';
$ec_lang['lpn_crit_skipdead']='Omite capetele moarte';
$ec_lang['lpn_crit_skipdead_tip']='O legătură de capăt mort este una a cărei scoatere izolează joncțiuni care pot fi atinse doar prin ea, fără niciun rezervor sau bazin dincolo. Pierderea ei înseamnă tot ce se află dincolo de ea, deci nu este rezolvată. Sumarul spune câte au fost omise.';
$ec_lang['lpn_crit_skipped_dead']='Legături de capăt mort omise: {n}. Fiecare izolează tot ce se află dincolo de ea.';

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
$ec_lang['lpn_ds_menu']='Scalarea cerinței…';
$ec_lang['lpn_ds_menu_tip']='Înmulțiți cerințele pe o copie a rețelei și vedeți presiunile și vitezele, sau găsiți cel mai mare factor de scalare a cerinței pe care sistemul îl poate susține.';
$ec_lang['lpn_ds_title']='Cerință: scalare';
$ec_lang['lpn_ds_intro']='Apăsați butonul Rulează pentru a înmulți cerințele la joncțiunile alese cu factorul de scalare a cerinței și a vedea presiunile și vitezele.\n\nApăsați butonul Găsește pentru a găsi cel mai mare factor de scalare a cerinței, cu aproximație de {step}, la care toate aceste joncțiuni păstrează cel puțin cea mai mică presiune permisă; căutarea se face de la 0 la {max}.\n\nAmbele lucrează pe o copie a rețelei, rezolvată la pasul de timp de pe ecran, în scenariul activ, deci nimic din proiectul dvs. nu se schimbă. Implicit, doar pasul de timp de pe ecran este scalat, iar nivelurile și stările sunt preluate din el. Când proiectul are o simulare pe perioadă extinsă, setați Pas de raportare testat la Întreaga rulare pentru a scala cerințele pe întreaga rulare: fiecare pas de raportare este judecat, un bazin care se golește face ca factorul să nu fie acceptat, iar răspunsul numește pasul de raportare limitativ.';
$ec_lang['lpn_ds_scope']='Joncțiuni de scalat';
$ec_lang['lpn_ds_head_scale']='Scalarea cerințelor';
$ec_lang['lpn_ds_multiplier']='Factor de scalare a cerinței';
$ec_lang['lpn_ds_multiplier_tip']='Factorul cu care este înmulțită fiecare cerință; 1,5 înseamnă o creștere de 50%. Se aplică suplimentar față de multiplicatorul de cerință al scenariului activ, care este deja în cerințe, și nu este niciodată salvat în proiect.';
$ec_lang['lpn_ds_head_search']='Ce factor de scalare a cerinței poate suporta sistemul?';
$ec_lang['lpn_ds_head_search_selected']='Ce factor de scalare a cerinței pot suporta aceste joncțiuni?';
$ec_lang['lpn_ds_outside_below']='La un factor de scalare a cerinței de {m}, joncțiunile neselectate aflate sub {pressure}: {n} ({ids}). Ele nu limitează acest răspuns.';
$ec_lang['lpn_ds_holds_max']='✓ Fiecare joncțiune păstrează {pressure} până la un factor de scalare a cerinței de {max}, limita superioară a căutării.';
$ec_lang['lpn_ds_below_zero']='⚠ Cel puțin o joncțiune este sub {pressure} chiar și cu cerințele scalate la zero.';
$ec_lang['lpn_ds_found']='✓ Fiecare joncțiune verificată păstrează cel puțin {pressure} până la un factor de scalare a cerinței de {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Cerințele așa cum au fost introduse (un factor de scalare a cerinței de 1) lasă cel puțin o joncțiune sub {pressure}. Cel mai mare factor de scalare a cerinței care păstrează fiecare joncțiune la {pressure} sau peste este {m}.';
$ec_lang['lpn_ds_search_stopped']='Căutarea a fost oprită înainte de a găsi un răspuns.';
$ec_lang['lpn_ds_lowest_at']='La un factor de scalare a cerinței de {m}, cea mai mică presiune este {pressure}, la joncțiunea {id}.';
$ec_lang['lpn_ds_nosolve_at']='La un factor de scalare a cerinței de {m}, rețeaua nu a dat niciun răspuns. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ La un factor de scalare a cerinței de {m}, fiecare joncțiune păstrează {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ La un factor de scalare a cerinței de {m}, joncțiuni sub {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Joncțiuni scalate și verificate: {n}.';
$ec_lang['lpn_ds_head_lowest']='Cele mai mici presiuni';
$ec_lang['lpn_ds_head_velocity']='Cele mai mari viteze';
$ec_lang['lpn_ds_col_link']='Legătură';
$ec_lang['lpn_ds_col_scaled']='Scalat';
$ec_lang['lpn_ds_col_scaled_tip']='Cu cerințele înmulțite cu factorul de scalare a cerinței.';
$ec_lang['lpn_ds_col_unscaled']='Nescalat';
$ec_lang['lpn_ds_col_unscaled_tip']='Cu cerințele așa cum sunt în scenariul activ la acest pas de timp, aceeași valoare pe care o arată harta.';
$ec_lang['lpn_ds_no_junctions']='Acest proiect nu are încă joncțiuni, deci nu există cerințe de scalat.';
$ec_lang['lpn_ds_skipped']='Elemente selectate care nu sunt joncțiuni, lăsate neschimbate: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Introduceți un factor de scalare a cerinței de zero sau mai mare, de exemplu 1,5.';
$ec_lang['lpn_ds_stale']='Desenul s-a schimbat, deci rezultatele scalării cerinței au fost șterse. Rulați din nou.';
$ec_lang['lpn_analyze_at_time']='Pas de timp: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Aceasta a fost calculată la {time}, iar ceasul este acum la {now}. Rulați din nou pentru pasul de timp de pe ecran.';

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
$ec_lang['lpn_file_import_survey']='Puncte topografiate…';
$ec_lang['lpn_file_import_survey_tip']='Citește o listă de puncte topografiate dintr-un fișier text și creează câte o joncțiune la fiecare punct, preluând setările pentru elemente noi pentru tot ce fișierul nu precizează. Nu se desenează nicio conductă decât dacă bifați Citește descrierea ca pe coduri de teren, iar fiecare rând omis este raportat. Coordonatele sunt citite în sistemul de coordonate pe care acest proiect îl folosește deja, fie că este georeferențiat, fie că nu.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='Fișier GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='Citește punctele, liniile și poligoanele dintr-un fișier GeoJSON în acest proiect, ca Figuri. Elementele de rețea din fișier nu sunt importate; importați rețeaua cu Fișier, Import, Rețea, Fișier EPANET sau Fișier, Import, Rețea, Fișier GeoJSON. Proiectul trebuie să fie georeferențiat sau să indice un sistem de coordonate.';
$ec_lang['lpn_file_import_gjnet']='Fișier GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='Deschide un fișier GeoJSON ca proiect nou. Punctele sunt importate ca joncțiuni, rezervoare sau bazine, iar liniile ca conducte. Un fișier exportat din această pagină este citit așa cum a fost scris; pentru orice alt fișier, un pas asociază câmpurile lui cu proprietăți și unități.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} indică sistemul de coordonate {crs}. Pozițiile GeoJSON sunt latitudine și longitudine WGS 84 (RFC 7946), iar această pagină nu convertește un fișier GeoJSON dintr-un alt sistem. Exportați stratul din GIS în EPSG:4326 (WGS 84), apoi importați acel fișier.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} nu conține puncte sau linii.';
$ec_lang['lpn_gjnet_target_node_type']='Tip de nod';
$ec_lang['lpn_gjnet_target_custom']='Proprietate personalizată';
$ec_lang['lpn_gjnet_target_skip']='Nu importa';
$ec_lang['lpn_gjnet_points_heading']='Câmpuri de punct (joncțiuni, rezervoare și bazine)';
$ec_lang['lpn_gjnet_lines_heading']='Câmpuri de linie (conducte)';
$ec_lang['lpn_gjnet_no_fields']='Aceste obiecte nu au câmpuri de atribute.';
$ec_lang['lpn_gjnet_col_field']='Câmp';
$ec_lang['lpn_gjnet_col_example']='Exemplu';
$ec_lang['lpn_gjnet_col_fills']='Completează';
$ec_lang['lpn_gjnet_col_unit']='Unitate';
$ec_lang['lpn_gjnet_beta']='Beta: se solicită feedback';
$ec_lang['lpn_gjnet_beta_tip']='Acest import a fost încercat pe puține fișiere din programe GIS. Pentru a raporta o problemă sau a sugera o schimbare, apăsați {button} pe pagină și descrieți fișierul.';
$ec_lang['lpn_gjnet_intro']='Au fost găsite {points} puncte și {lines} linii. Punctele sunt importate ca joncțiuni, rezervoare sau bazine, iar liniile ca conducte. Alegeți proprietatea pe care o completează fiecare câmp și unitatea fiecărui număr.';
$ec_lang['lpn_gjnet_other']='{n} obiecte nu sunt nici puncte, nici linii și nu vor fi importate; raportul le listează.';
$ec_lang['lpn_gjnet_tolerance']='Toleranță de îmbinare (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Un capăt de linie aflat la această distanță de un punct sau de un alt capăt de linie este îmbinat cu acesta. Un capăt de linie mai departe de atât de orice punct primește o joncțiune nouă.';
$ec_lang['lpn_gjnet_working']='Se importă {file}…';
$ec_lang['lpn_gjnet_title']='Importă rețea GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='Fiecare schimbare făcută la import și fiecare obiect neimportat sunt listate mai jos, cu motivul:';
$ec_lang['lpn_gjnet_and_more']='și încă {n}';
$ec_lang['lpn_gjnet_note_crs']='Fișierul indică sistemul de coordonate {crs}, adică latitudine și longitudine WGS 84, sistemul cerut de RFC 7946. Pozițiile au fost citite așa cum sunt indicate.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Fișierul indică NAD83 (EPSG:4269). Pozițiile lui au fost citite ca WGS 84, ceea ce le plasează la aproximativ 1 până la 2 m de locul în care le pune NAD83.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Neimportat: obiectul nu este un punct sau o linie.';
$ec_lang['lpn_gjnet_note_skip_kind']='Neimportat: obiectul nu indică node_type sau link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Neimportat: o poziție nu este o latitudine și o longitudine valide.';
$ec_lang['lpn_gjnet_note_skip_id']='Neimportat: numele nu este un ID valid sau îl are alt element de același fel.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Neimportat: nodul de început sau de sfârșit numit nu este în fișier.';
$ec_lang['lpn_gjnet_note_skip_loop']='Neimportat: ambele capete ale liniei se îmbină cu același nod.';
$ec_lang['lpn_gjnet_note_id_new']='Aceste obiecte nu indică un ID valid și au primit ID-ul afișat între paranteze.';
$ec_lang['lpn_gjnet_note_id_dup']='Aceste ID-uri sunt indicate de mai mult de un obiect de același fel. Fiecare obiect următor a primit ID-ul afișat între paranteze.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Nu a fost ales niciun câmp pentru ID-ul punctului, deci fiecărui nod importat dintr-un punct i s-a atribuit un ID.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Nu a fost ales niciun câmp pentru ID-ul liniei, deci fiecărei conducte i s-a atribuit un ID.';
$ec_lang['lpn_gjnet_note_skip_short']='Neimportat: o linie are nevoie de cel puțin două poziții.';
$ec_lang['lpn_gjnet_note_elev_taken']='Aceste noduri nu indică o cotă. Fiecare a primit cota nodului afișat între paranteze: pentru o joncțiune adăugată la capătul unei linii, nodul de la celălalt capăt al conductei ei, altfel cel mai apropiat nod care indică una.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Aceste joncțiuni au fost adăugate la capete de linii și au cota implicită, {value}, deoarece niciun nod din fișier nu indică o cotă.';
$ec_lang['lpn_gjnet_note_demand_kept']='Un rezervor sau un bazin nu are cerință, deci cerința indicată pe aceste noduri a fost păstrată ca proprietate personalizată {key}.';
$ec_lang['lpn_gjnet_note_parts']='Aceste linii cu mai multe părți au părți care nu sunt conectate și au fost importate ca o conductă pentru fiecare parte.';
$ec_lang['lpn_gjnet_note_parts_points']='Aceste obiecte cu mai multe puncte au fost importate ca un nod pentru fiecare punct.';
$ec_lang['lpn_gjnet_note_junction_added']='Aceste joncțiuni au fost adăugate acolo unde un capăt de linie nu este la mai puțin de {tol} de un punct. Fiecare are cerința de bază implicită.';
$ec_lang['lpn_gjnet_note_end_moved']='Aceste conducte au un capăt la mai puțin de {tol} de un punct sau de alt capăt de linie, dar nu pe el. Capătul a fost îmbinat cu acesta; cea mai mare distanță este {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Aceste capete de linii se află pe conducta afișată între paranteze, dar nu la capătul ei, și nu sunt conectate la ea.';
$ec_lang['lpn_gjnet_note_z']='Aceste puncte indică o a treia coordonată, care nu a fost importată.';
$ec_lang['lpn_gjnet_note_default_elev']='Aceste noduri nu indică o cotă și au cota implicită, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Nu a fost ales niciun câmp pentru cotă, deci fiecare nod are cota implicită, {value}, iar lungimile automate nu includ nicio diferență de cotă.';
$ec_lang['lpn_gjnet_note_default_demand']='Aceste joncțiuni nu indică o cerință de bază și au cerința de bază implicită, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Nu a fost ales niciun câmp pentru cerința de bază, deci fiecare joncțiune are cerința de bază implicită, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Aceste conducte nu indică un diametru și au diametrul implicit, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Nu a fost ales niciun câmp pentru diametru, deci fiecare conductă are diametrul implicit, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Aceste conducte nu indică o rugozitate și au rugozitatea implicită, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Nu a fost ales niciun câmp pentru rugozitate, deci fiecare conductă are rugozitatea implicită, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Aceste conducte nu indică un coeficient de pierdere locală, deci fiecare are 0, ca într-un fișier EPANET care nu indică niciunul.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Nu a fost ales niciun câmp pentru coeficientul de pierdere locală, deci fiecare conductă are 0, ca într-un fișier EPANET care nu indică niciunul.';
$ec_lang['lpn_gjnet_note_default_tank']='Aceste bazine au adâncimile de apă și diametrul bazinului implicite.';
$ec_lang['lpn_gjnet_note_length_auto']='Aceste conducte nu indică o lungime. Fiecare lungime este calculată din linie (Automat).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Nu a fost ales niciun câmp pentru lungime, deci fiecare lungime de conductă este calculată din linie (Automat).';
$ec_lang['lpn_gjnet_note_value_unread']='Aceste valori nu sunt numere sau nu sunt recunoscute și nu au fost folosite.';
$ec_lang['lpn_gjnet_note_field_skipped']='Aceste câmpuri nu au fost importate, așa cum s-a ales.';
$ec_lang['lpn_gjnet_note_field_custom']='Aceste câmpuri au fost importate ca proprietăți personalizate.';
$ec_lang['lpn_gjnet_note_results']='Rezultatele din fișier nu au fost importate. Calculează le calculează din nou.';
$ec_lang['lpn_gjnet_note_demand_rows']='Aceste joncțiuni au avut mai mult de un rând de cerință. Un fișier GeoJSON o păstrează doar pe prima, care a fost importată.';
$ec_lang['lpn_gjnet_note_pipe_type']='Aceste conducte indică tipul de conductă afișat între paranteze, a cărui definiție un fișier GeoJSON nu o conține. Tipul de conductă nu a fost importat; diametrul și rugozitatea indicate în fișier au fost.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Aceste modele sunt indicate cu multiplicatori diferiți pe obiecte diferite. A fost folosit primul.';
$ec_lang['lpn_gjnet_note_end_off_node']='Linia fiecăreia dintre aceste legături nu începe și nu se termină la nodul ei. A fost folosită poziția nodului.';
$ec_lang['lpn_gjnet_note_not_held']='Un fișier GeoJSON nu conține comenzi, reguli, setări de timp, elemente Text, opțiuni EPANET sau bibliotecile de tipuri de conductă, fitinguri și curbe de eficiență, deci nimic din acestea nu a fost importat.';
$ec_lang['lpn_geojson_import_done']='{n} Figuri importate din {file}.';
$ec_lang['lpn_geojson_import_done_one']='O Figură importată din {file}.';
$ec_lang['lpn_geojson_import_renamed']='{n} nume de entități nu pot fi folosite ca ID-uri de Figură. Fiecărei Figuri i s-a atribuit alt ID și își păstrează numele entității: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Un nume de entitate nu poate fi folosit ca ID de Figură. Figura a primit alt ID și își păstrează numele entității: {list}.';
$ec_lang['lpn_geojson_import_skipped']='{n} entități neimportate: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='O entitate neimportată: {list}.';
$ec_lang['lpn_geojson_import_why_network']='element de rețea';
$ec_lang['lpn_geojson_import_why_geometry']='nu este punct, linie sau poligon';
$ec_lang['lpn_geojson_import_why_position']='poziție care nu este o latitudine și o longitudine valide';
$ec_lang['lpn_geojson_import_holes']='{n} găuri de poligon neimportate. O Figură are un singur contur.';
$ec_lang['lpn_geojson_import_holes_one']='O gaură de poligon neimportată. O Figură are un singur contur.';
$ec_lang['lpn_geojson_import_parts']='{n} entități cu mai multe părți importate ca o Figură pentru fiecare parte.';
$ec_lang['lpn_geojson_import_parts_one']='O entitate cu mai multe părți importată ca o Figură pentru fiecare parte.';
$ec_lang['lpn_geojson_import_local']='Pozițiile GeoJSON sunt latitudine și longitudine, iar acest proiect nu are un loc pe Pământ în care să poată fi convertite. Georeferențiați-l mai întâi cu Hartă, Harta lumii, Atașează, apoi importați din nou.';
$ec_lang['lpn_geojson_import_unreadable']='{file} nu este un fișier GeoJSON: {detail}';
$ec_lang['lpn_file_import_dxf']='Fișier DXF…';
$ec_lang['lpn_file_import_dxf_tip']='Citește punctele, liniile și poliliniile dintr-un fișier DXF ASCII în acest proiect, ca Figuri, păstrând numele fiecărui strat ca proprietate. Celelalte entități sunt numărate și listate, nu importate. Coordonatele sunt citite ca X și Y ale acestui proiect, fără conversie.';
$ec_lang['lpn_file_import_shp']='Fișier shapefile…';
$ec_lang['lpn_file_import_shp_tip']='Citește punctele, liniile și poligoanele dintr-un shapefile ESRI în acest proiect, ca Figuri, păstrând coloanele de atribute ca proprietăți. Selectați fie fișierul .zip, fie fișierul .shp împreună cu .shx, .dbf și .prj (țineți apăsat Ctrl sau Shift pentru a selecta mai multe). Coordonatele dintr-un sistem de coordonate diferit de cel al proiectului sunt convertite, iar notificarea indică acest lucru.';
$ec_lang['lpn_dxf_import_skipped']='{n} entități neimportate: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='O entitate neimportată: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='în definițiile de blocuri';
$ec_lang['lpn_dxf_import_bulge']='{n} polilinii au segmente de arc, care au fost importate ca segmente drepte între vârfurile lor.';
$ec_lang['lpn_dxf_import_bulge_one']='O polilinie are segmente de arc, care au fost importate ca segmente drepte între vârfurile sale.';
$ec_lang['lpn_dxf_import_units']='Desenul indică unitățile sale ca {theirs}, iar acest proiect folosește {ours}. Numerele nu au fost modificate.';
$ec_lang['lpn_dxf_import_refuse_geo']='Un desen DXF este plan, iar acest proiect este în latitudine și longitudine, deci coordonatele din {file} nu au loc în el. Folosiți Convertește ca… pentru a copia proiectul într-un sistem de coordonate, apoi importați din nou.';
$ec_lang['lpn_dxf_import_unreadable']='{file} nu este un fișier DXF ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} este un fișier DXF binar. Salvați-l din programul CAD ca DXF ASCII, apoi importați din nou.';
$ec_lang['lpn_shapes_import_frame']='Coordonatele au fost citite ca {frame}, fără conversie.';
$ec_lang['lpn_shapes_frame_xy']='X și Y ale acestui proiect';
$ec_lang['lpn_shapes_frame_latlon']='latitudine și longitudine';
$ec_lang['lpn_shp_import_skipped']='{n} înregistrări neimportate, deoarece tipul lor de geometrie nu este citit: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='O înregistrare neimportată, deoarece tipul ei de geometrie nu este citit: {list}.';
$ec_lang['lpn_shp_import_attrs']='Coloane de atribute păstrate ca proprietăți ale fiecărei Figuri: {list}.';
$ec_lang['lpn_shp_import_noprj']='Nu există fișier .prj, deci coordonatele au fost citite ca {frame}, fără conversie.';
$ec_lang['lpn_shp_import_prj_same']='Fișierul .prj indică {crs}, sistemul de coordonate al acestui proiect, deci coordonatele nu au fost modificate.';
$ec_lang['lpn_shp_import_converted']='Coordonatele sunt latitudine și longitudine. Au fost convertite în {crs} prin transformarea folosită de hartă.';
$ec_lang['lpn_shp_import_prj_other']='Fișierul .prj indică {theirs}. Acest proiect nu indică niciun sistem de coordonate, deci coordonatele au fost citite ca {frame}, fără conversie.';
$ec_lang['lpn_shp_import_refuse_local']='{file} este în latitudine și longitudine, iar acest proiect nu are un loc pe Pământ în care să poată fi convertite. Georeferențiați-l mai întâi cu Hartă, Harta lumii, Atașează, apoi importați din nou.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} indică {theirs}, iar acest proiect este în {ours}. Nu s-a importat și nu s-a convertit nimic.';
$ec_lang['lpn_shp_import_refuse_range']='{file} nu are fișier .prj, iar coordonatele sale nu sunt latitudini și longitudini, deci nu pot fi plasate în acest proiect.';
$ec_lang['lpn_shp_import_noshp']='{file} nu conține niciun fișier .shp. Selectați fie fișierul .zip al unui shapefile, fie fișierul .shp împreună cu .shx, .dbf și .prj (țineți apăsat Ctrl sau Shift pentru a selecta mai multe).';
$ec_lang['lpn_shp_import_manyshp']='{file} conține mai mult de un shapefile. Importați câte unul.';
$ec_lang['lpn_shp_import_unreadable']='{file} nu este un shapefile pe care această pagină îl poate citi: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Un shapefile este format din mai multe fișiere. Selectați fișierul .shp împreună cu .shx, .dbf și .prj (țineți apăsat Ctrl sau Shift pentru a selecta mai multe) sau selectați fișierul .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} nu are fișier .prj, iar numerele sale nu sunt latitudini și longitudini, dar se potrivesc cu metrii Web Mercator (EPSG:3857), sistemul folosit de QGIS și de hărțile web. Le importați ca EPSG:3857 și le convertiți pentru acest proiect?';
$ec_lang['lpn_shp_import_webmerc_ok']='Importă ca EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} indică {theirs}, iar citite în acest sistem, coordonatele sale se află la {km} km de acest proiect. Citite ca metri Web Mercator (EPSG:3857), sistemul folosit de QGIS și de hărțile web, ele se află acolo unde este acest proiect. Le importați ca EPSG:3857 și le convertiți pentru acest proiect?';
$ec_lang['lpn_shp_import_reprojected']='Coordonatele au fost convertite din {theirs} în {ours}.';
$ec_lang['lpn_shp_import_unplaced']='{n} înregistrări au coordonate pe care acest proiect nu le poate plasa, de exemplu o latitudine dincolo de limita hărții. Numere de înregistrare: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='O înregistrare are coordonate pe care acest proiect nu le poate plasa, de exemplu o latitudine dincolo de limita hărții. Număr de înregistrare: {list}.';
$ec_lang['lpn_shapes_import_none']='Nu s-a importat nimic din {file}.';
$ec_lang['lpn_shp_import_convert_hint']='Folosiți Convertește ca… pentru a copia proiectul în {theirs}, apoi importați din nou.';
$ec_lang['lpn_shp_import_damaged']='{file} este deteriorat sau trunchiat, deci nu s-a importat nimic.';
$ec_lang['lpn_shp_import_deleted']='{n} înregistrări marcate ca șterse în .dbf nu au fost importate.';
$ec_lang['lpn_shp_import_deleted_one']='O înregistrare marcată ca ștearsă în .dbf nu a fost importată.';
$ec_lang['lpn_dxf_import_paperspace']='în spațiul hârtie';
$ec_lang['lpn_shapes_import_more']='și încă {n}';
$ec_lang['lpn_survey_read_error']='Acel fișier nu a putut fi citit de pe disc.';
$ec_lang['lpn_survey_cancelled']='Nimic nu a fost creat și nimic nu a fost schimbat.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Acel fișier nu conține nimic.';
$ec_lang['lpn_survey_err_unreadable']='Acel fișier nu a putut fi citit ca o listă de puncte topografice.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Mai multe coloane din acel fișier ar putea fi {axis} ({detail}), iar această pagină nu alege între ele. Lăsați doar una dintre ele denumită {axis} și încercați din nou.';
$ec_lang['lpn_survey_err_no_points']='Niciun rând din acel fișier nu a putut fi citit ca punct topografic. Rânduri citite: {detail}';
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
$ec_lang['lpn_survey_format_label']='Format fișier:';
$ec_lang['lpn_survey_format_internal']='specificat intern';
$ec_lang['lpn_survey_create']='Creează noduri';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='Prima linie a fost omisă: nu numește nicio coloană cunoscută de această pagină.';
$ec_lang['lpn_survey_type_label']='Tip de nod:';
$ec_lang['lpn_survey_confirm_junction']='{n} joncțiune(i) găsită(e). Continuați?';
$ec_lang['lpn_survey_confirm_reservoir']='{n} rezervor(oare) găsit(e). Continuați?';
$ec_lang['lpn_survey_confirm_tank']='{n} bazin(e) găsit(e). Continuați?';
$ec_lang['lpn_survey_report_junction']='{n} joncțiune(i) importată(e), {m} cu cotă.';
$ec_lang['lpn_survey_report_reservoir']='{n} rezervor(oare) importat(e), {m} cu cotă.';
$ec_lang['lpn_survey_report_tank']='{n} bazin(e) importat(e), {m} cu cotă.';
$ec_lang['lpn_survey_report_clean']='Fiecare punct din fișier a fost importat fără modificări.';
$ec_lang['lpn_survey_report_notes']='Erori și note de import:';
$ec_lang['lpn_survey_sev_error']='eroare';
$ec_lang['lpn_survey_sev_warning']='avertisment';
$ec_lang['lpn_survey_note_line']='Linia {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Prea puține coloane pentru formatul de fișier de mai sus.';
$ec_lang['lpn_survey_note_coord_missing']='Celula {axis} este goală.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} nu se citește ca număr.';
$ec_lang['lpn_survey_note_coord_range']='{axis} este în afara intervalului permis de acest proiect.';
$ec_lang['lpn_survey_note_bad_elev']='Cotă nenumerică. Importat fără cotă.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Mai multe coloane ar putea fi cota, deci niciuna dintre ele nu a fost citită.';
$ec_lang['lpn_survey_note_blank_rows']='Linii goale omise: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Nume deja folosit mai devreme în acest fișier, s-a atribuit un nume nou.';
$ec_lang['lpn_survey_note_id_taken']='Nume deja existent în proiect, s-a atribuit un nume nou.';
$ec_lang['lpn_survey_note_id_invalid']='Numele nu poate fi folosit aici, s-a atribuit un nume nou.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Citește descrierea ca pe coduri de teren';
$ec_lang['lpn_survey_codes_tip']='Citiți primul cuvânt din fiecare descriere ca pe un cod din tabel. Punctele cu același cod de linie se unesc într-o singură conductă în ordinea din fișier, iar WL1 și WL2 sunt linii separate. +0 începe o linie, -0 o încheie, iar CLO o închide. JPN urmat de numele unui punct se unește cu acel punct (Carlson), iar Civil 3D îl scrie CPN.';
$ec_lang['lpn_survey_codes_col_code']='Cod';
$ec_lang['lpn_survey_codes_col_type']='Tip de element';
$ec_lang['lpn_survey_codes_add']='Adaugă cod';
$ec_lang['lpn_survey_codes_remove']='Elimină codul';
$ec_lang['lpn_survey_confirm_coded']='Au fost găsite {j} joncțiune(i), {r} rezervor(oare), {t} bazin(e) și {p} conductă(e). Continuați?';
$ec_lang['lpn_survey_report_coded']='Au fost importate {j} joncțiune(i), {r} rezervor(oare), {t} bazin(e) și {p} conductă(e), {m} dintre noduri cu cotă.';
$ec_lang['lpn_survey_note_code_unknown']='Cod absent din tabelul de coduri, importat ca tipul de nod ales mai sus.';
$ec_lang['lpn_survey_note_code_two_nodes']='Mai mult de un cod de nod, a fost folosit primul.';
$ec_lang['lpn_survey_note_code_unread']='Nu fiecare cuvânt este un cod pe care această pagină îl citește, păstrat în descriere.';
$ec_lang['lpn_survey_note_vertex_text']='Nu fiecare cuvânt este un cod pe care această pagină îl citește, iar un vârf nu păstrează descriere.';
$ec_lang['lpn_survey_note_join_missing']='JPN sau CPN denumește un punct care nu se află în acest fișier sau proiect, nu s-a desenat nicio conductă pentru el.';
$ec_lang['lpn_survey_note_join_no_line']='JPN sau CPN la un punct fără cod de linie, nu s-a desenat nicio conductă pentru el.';
$ec_lang['lpn_survey_note_pipe_one_node']='Această linie revine la același nod fără alt nod între ele, nu s-a desenat nicio conductă pentru ea.';
$ec_lang['lpn_survey_note_line_one_point']='Singurul punct de pe linia sa, nu s-a desenat nicio conductă din el.';
$ec_lang['lpn_survey_note_vertices']='Puncte care au devenit vârfuri de conductă: {detail}. Un vârf nu păstrează nume, cotă sau descriere.';
$ec_lang['lpn_survey_note_no_desc']='Codurile de teren sunt activate, dar acest fișier nu are coloană de descriere, deci nu s-a citit niciun cod.';
$ec_lang['lpn_survey_note_ring_junction']='Acest punct a devenit joncțiune pentru ca inelul să se poată închide.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Acest punct se află în același loc cu nodul dinaintea lui, deci conducta dintre ele nu are lungime.';
$ec_lang['lpn_survey_note_node_on_pipe']='Acest punct se află exact pe o conductă cu care nu este unit. Dacă se conectează, adăugați JPN pentru a o spune.';
$ec_lang['lpn_settings_demand_model']='Model de cerință';
$ec_lang['lpn_settings_demand_model_tip']='Alegeți cum primesc debit joncțiunile. Cerința impusă (DDA) livrează integral fiecare cerință, indiferent de presiune. Cerința dependentă de presiune (PDA) livrează mai puțin decât cerința acolo unde presiunea este sub presiunea necesară, și este calculată doar de rezolvitorul EPANET.';
$ec_lang['lpn_settings_demand_model_dda']='Cerință impusă';
$ec_lang['lpn_settings_demand_model_pda']='Cerință dependentă de presiune';
$ec_lang['lpn_settings_min_pressure']='Presiune minimă';
$ec_lang['lpn_settings_min_pressure_tip']='Introduceți presiunea la care sau sub care o joncțiune nu primește debit. Folosiți unitatea de presiune a acestui proiect.';
$ec_lang['lpn_settings_req_pressure']='Presiune necesară';
$ec_lang['lpn_settings_req_pressure_tip']='Introduceți presiunea la care sau peste care o joncțiune primește cerința integrală. Trebuie să fie mai mare decât presiunea minimă. Folosiți unitatea de presiune a acestui proiect. Lăsați gol pentru a folosi valoarea implicită EPANET, care este în psi pentru unitățile de debit din SUA și în metri în caz contrar.';
$ec_lang['lpn_settings_pressure_exponent']='Exponent de presiune';
$ec_lang['lpn_settings_pressure_exponent_tip']='Introduceți exponentul curbei care crește de la debit nul la presiunea minimă până la cerința integrală la presiunea necesară.';
$ec_lang['lpn_result_delivered_demand']='Cerință livrată';
$ec_lang['lpn_result_delivered_demand_tip']='Debitul pe care această joncțiune îl primește efectiv în modelul de cerință dependentă de presiune. Este mai mic decât cerința atunci când presiunea este sub presiunea necesară.';
$ec_lang['lpn_result_demand_deficit']='Deficit de cerință';
$ec_lang['lpn_result_demand_deficit_tip']='Partea din cerința acestei joncțiuni care nu este livrată, deoarece presiunea este sub presiunea necesară.';
$ec_lang['lpn_pda_deficit_note']='Joncțiuni care primesc mai puțin decât cerința lor: {n}.';
$ec_lang['lpn_diag_pda_pressures']='Presiunea necesară trebuie să fie mai mare decât Presiunea minimă. Schimbați una dintre ele în Setări.';
$ec_lang['lpn_inp_drop_pressure_unit']='Acest fișier indică o unitate de presiune diferită de cea pe care această pagină o citește pentru unitatea sa de debit, care este psi pentru unitățile din SUA și metri în caz contrar. Fiecare presiune din fișier este citită astfel, deci verificați setările vanelor, emițătorii și limitele de cerință dependentă de presiune pe care le conține. Linia este păstrată și este scrisă înapoi.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Captură de ecran';
$ec_lang['lpn_screenshot_tip']='Realizați o imagine a zonei hărții pe care o trageți, la o rezoluție mai mare decât a ecranului. Adnotați-o, apoi copiați-o într-un raport cu butonul Copiază. Faceți clic fără a trage pentru a captura toată harta.';
$ec_lang['lpn_screenshot_hint']='Trageți un dreptunghi peste hartă sau faceți clic pentru toată harta. Esc anulează.';
$ec_lang['lpn_screenshot_copied']='Captura de ecran a fost copiată.';
$ec_lang['lpn_screenshot_saved']='Clipboardul nu este disponibil aici, deci captura de ecran a fost descărcată ca fișier PNG.';
$ec_lang['lpn_screenshot_no_basemap']='Harta stradală sau imaginea din satelit nu au putut fi incluse.';
$ec_lang['lpn_screenshot_failed']='Captura de ecran nu a putut fi realizată.';
$ec_lang['lpn_snip_hint_free']='Trageți în jurul zonei de decupat sau faceți clic pentru toată harta. Esc anulează.';
$ec_lang['lpn_snip_tip_rect']='Decupați un dreptunghi (S)';
$ec_lang['lpn_snip_tip_free']='Decupați o formă liberă (S)';
$ec_lang['lpn_snip_tip_mode']='Forma decupării';
$ec_lang['lpn_snip_tip_map']='Captură de ecran a întregii hărți';
$ec_lang['lpn_snip_tip_pen']='Creion';
$ec_lang['lpn_snip_tip_eraser']='Radieră: faceți clic pe un trasaj pentru a-l elimina (E)';
$ec_lang['lpn_snip_tip_undo']='Anulare (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Refacere (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Copiază (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='Dimensiunea imaginii ca multiplu al zonei de pe ecran. O valoare mai mare dă o imagine mai clară și un fișier mai mare.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Deschide aplicația';
$ec_lang['lpn_guide_page_desc']='Manualul de utilizare {name}: câte o pagină pentru fiecare capitol, de la hartă și Proprietăți până la scenarii, analiza debitului de incendiu și analiza criticității.';
$ec_lang['lpn_guide_page_what']='{name} este o aplicație web gratuită pentru modelarea rețelelor de distribuție a apei, o extensie a EPANET.';
$ec_lang['lpn_guide_page_missing']='Nu există un astfel de capitol. Capitolele sunt listate mai jos.';
$ec_lang['lpn_guide_text_demands_box']='Listează categoriile de cerință ale joncțiunii selectate, câte un rând pentru fiecare, cu cerința de bază și modelul de cerință al fiecărei categorii. Butonul plus adaugă o categorie. Cu mai multe categorii, Cerința de bază din Proprietăți este totalul lor și este numai pentru citire. Abonații grupați la joncțiune sunt listați cu cerința lor. Într-un scenariu, o modificare este o valoare specifică, iar Baza nu se schimbă.';
$ec_lang['lpn_guide_scn_move_term']='Mutarea sau îmbinarea între scenarii';
$ec_lang['lpn_guide_scn_move_def']='<p>Pentru a muta sau a îmbina elemente dintr-un scenariu în altul, deschideți Tabelul lor, folosiți meniul contextual (clic dreapta) pentru <strong>Afișează scenariile</strong>, apoi setați comutatorul <strong>Activ</strong> și <strong>Șterge valoarea specifică</strong> după dorință în fiecare scenariu.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Sub tabel, <strong>Rezultate pe elemente</strong> listează câte un rând pentru fiecare element de tipul ales în <strong>Tip de element</strong>, cu câte o coloană pentru fiecare rezultat bifat în fiecare scenariu, de exemplu presiunea în fiecare joncțiune în Bază, Zi maximă și Oră de vârf. Un scenariu cu durată totală de rulare este citit la pasul de timp de pe ecran sau la ultimul său pas, dacă rularea se încheie mai devreme, iar fiecare antet arată momentul citit. Un scenariu care nu poate fi rezolvat păstrează coloane goale și o notă care spune de ce, iar un scenariu care nu a convers este marcat (neconvers) în antete. Copiază pune tabelul în clipboard ca text separat prin tabulatori, gata de lipit într-o foaie de calcul. <strong>Descarcă CSV</strong> salvează același tabel ca fișier. Ambele păstrează unitățile în antete și numerele în întregime, fără rotunjirea afișată în casetă. Semnul unui debit arată doar direcția pe care rezolvitorul a presupus-o pentru conductă; în afara rezolvitorului este util numai pentru a arăta, în acest tabel, dacă un debit și-a schimbat direcția între scenarii.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Când proiectul are o simulare pe perioadă extinsă, alegeți <strong>Un incendiu cu durată precizată</strong> la <strong>Pas de raportare testat</strong>. <strong>Debitul de incendiu necesar</strong> este apoi preluat la singura joncțiune selectată pe hartă, începând de la ora din <strong>Incendiul începe la</strong> și durând cât <strong>Durata incendiului</strong>, ambele multipli întregi ai pasului de timp al modelului. Întreaga simulare este rulată pe o copie a rețelei și comparată cu aceeași simulare fără incendiu. Rezumatul spune dacă joncțiunea menține <strong>Presiunea reziduală de menținut</strong> în timpul incendiului, cea mai mică presiune oriunde, dacă vreun bazin se golește și dacă sistemul își revine după incendiu. Un tabel dă cel mai mic nivel al fiecărui bazin, iar altul dă presiunea la joncțiunea incendiului la fiecare pas de raportare.</p>';
$ec_lang['lpn_ex_valves_title']='Tipuri de vane, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Un rezervor de pe un deal alimentează un nod central printr-o PBV, de la care se ramifică o PRV, o PSV, o FCV, o TCV și o GPV, fiecare reglând în rețeaua rezolvată. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_ex_extension_si_title']='Extinderea Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Un model de extindere a unei conducte principale, cu scenarii de calibrare de încercare. Sistemul existent este modelat ca un rezervor și o pompă pe baza unei probe de debit la un hidrant, în Johnson City, Texas. O nouă buclă de conductă principală de 300 mm și 200 mm este legată la el. O joncțiune cu hidrant de incendiu livrează 95 L/s cu 14 m de presiune reziduală. Litri pe secundă, cu metri și milimetri.';
$ec_lang['lpn_ex_extension_title']='Extinderea Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Un model de extindere a unei conducte principale, cu scenarii de calibrare de încercare. Sistemul existent este modelat ca un rezervor și o pompă pe baza unei probe de debit la un hidrant, în Johnson City, Texas. O nouă buclă de conductă principală de 12 inci și 8 inci este legată la el. O joncțiune cu hidrant de incendiu livrează 1.500 gpm cu 20 psi de presiune reziduală. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_ex_well_si_title']='Put și bazin Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Un put, o pompă, o vană de reținere, o buclă și un bazin ridicat, cu o simulare pe perioadă extinsă de 24 de ore și scenarii pentru Zi maximă și Oră de vârf, în Munday, Texas. O joncțiune cu hidrant de incendiu livrează 32 L/s cu 14 m de presiune reziduală. Litri pe secundă, cu metri și milimetri.';
$ec_lang['lpn_ex_well_title']='Put și bazin Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Un put, o pompă, o vană de reținere, o buclă și un bazin ridicat, cu o simulare pe perioadă extinsă de 24 de ore și scenarii pentru Zi maximă și Oră de vârf, în Munday, Texas. O joncțiune cu hidrant de incendiu livrează 500 gpm cu 20 psi de presiune reziduală. Galoane pe minut, cu picioare și inci.';
$ec_lang['lpn_result_status_cv']='VR';
$ec_lang['lpn_ovm_dot_clear_one']='Faceți clic pentru a șterge această valoare specifică.';
$ec_lang['lpn_ovm_dot_alt']='Această valoare specifică este stocată în alternativa „{alternative}”.';
$ec_lang['lpn_ovm_dot_alt_shared']='Această valoare specifică este stocată în alternativa „{alternative}”, folosită și de {list}, deci ștergerea sau editarea ei le modifică și pe acestea.';
$ec_lang['lpn_ovm_dot_set_from']='Moștenită de la {name}. Faceți clic pentru a o face valoare specifică în acest scenariu, păstrând valoarea afișată.';
$ec_lang['lpn_morph_vertex']='Vârf';
$ec_lang['lpn_morph_vertex_base']='O joncțiune poate fi transformată în vârf numai în Bază, deoarece cotiturile unei conducte sunt aceleași în fiecare scenariu.';
$ec_lang['lpn_morph_vertex_base_ask']='O joncțiune poate fi transformată în vârf numai în Bază, deoarece cotiturile unei conducte sunt aceleași în fiecare scenariu. Treceți la Bază și transformați?';
$ec_lang['lpn_morph_vertex_switch']='Treci la Bază și transformă';
$ec_lang['lpn_morph_vertex_type']='{id} nu a fost transformată în vârf: numai o joncțiune poate deveni vârf.';
$ec_lang['lpn_morph_vertex_links']='{id} nu a fost transformată în vârf: ea leagă {n} conducte, iar un vârf aparține exact unei conducte, deci o joncțiune trebuie să lege exact două.';
$ec_lang['lpn_morph_vertex_kind']='{id} nu a fost transformată în vârf: la ea este conectată o pompă sau o vană, iar un vârf aparține numai unei conducte.';
$ec_lang['lpn_morph_vertex_loop']='{id} nu a fost transformată în vârf: cele două conducte ale ei se leagă la aceeași altă joncțiune, iar o conductă nu poate începe și se termina în aceeași joncțiune.';
$ec_lang['lpn_morph_vertex_demand']='{id} nu a fost transformată în vârf: ea are cerință sau coeficient de emițător, iar un vârf nu are. Setați-le mai întâi la 0.';
$ec_lang['lpn_morph_vertex_customers']='{id} nu a fost transformată în vârf: la ea sunt conectați Abonați, iar un vârf nu are.';
$ec_lang['lpn_morph_vertex_text']='{id} nu a fost transformată în vârf: de ea este atașat un Text.';
$ec_lang['lpn_morph_vertex_pipes']='{id} nu a fost transformată în vârf: cele două conducte ale ei diferă ca diametru sau rugozitate, iar o conductă nu le poate avea pe amândouă.';
$ec_lang['lpn_morph_vertex_own']='{id} nu a fost transformată în vârf: ea are cotă proprie, marcaj, descriere sau alte date, iar un vârf nu are. Ștergeți mai întâi acele date.';
$ec_lang['lpn_morph_vertex_clear_both']='Ștergeți cota {elev} și cerințele {demands} de la {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='Ștergeți cota {elev} de la {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='Ștergeți cerințele {demands} de la {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='Ștergeți calitatea inițială {quality} de la {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='Calitatea inițială {quality} este ștearsă și ea.';
$ec_lang['lpn_morph_vertex_done']='{n} transformate în vârfuri. La fiecare, cele două conducte sunt acum o singură conductă, care păstrează ID-ul și valorile primei dintre ele.';
$ec_lang['lpn_calc_hint']='Când „Recalculează automat” este activat, această comandă nu este necesară.';
$ec_lang['lpn_calc_hint_mute']='Nu mai arăta aceasta';
$ec_lang['lpn_replace_selected_only']='Numai elementele selectate';
$ec_lang['lpn_dxf_note_headloss']='Formula pierderii de sarcină: {formula} ({code}). ROUGHNESS este coeficientul de rugozitate al acelei formule.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Multiplicator de cerință: {n}.';
$ec_lang['lpn_dxf_sections_header']='Secțiunile EPANET ale acestei rețele: modele, comenzi, reguli, timpi, opțiuni și alte setări pe care blocurile nu le pot conține. EPANET++ citește înapoi acest text la importul DXF. Puteți muta acest text sau îi puteți îngheța stratul; păstrați-l pe stratul {layer}.';
$ec_lang['lpn_dxf_curve_points']='Punctele curbei de sarcină a pompei (debit, sarcină)';
$ec_lang['lpn_file_import_msx']='Fișier EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='Atașați un fișier EPANET-MSX (.msx) la acest proiect sau arătați-l pe cel deja atașat. Este păstrat cu proiectul, scris înapoi neschimbat și rulat de motorul EPANET-MSX într-o simulare pe perioadă extinsă.';
$ec_lang['lpn_file_export_item_msx']='Fișier EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='Descărcați fișierul EPANET-MSX atașat exact așa cum a fost importat.';
$ec_lang['lpn_msx_report_heading']='Atașat: {file}';
$ec_lang['lpn_msx_report_kept']='Acest fișier EPANET-MSX este păstrat cu proiectul și scris înapoi neschimbat când fișierul EPANET-MSX este exportat. Calitatea apei este setată la Multispecie (EPANET-MSX) în Setări, Calcul, Calitate, deci o simulare pe perioadă extinsă rulează fiecare specie din fișier.';
$ec_lang['lpn_msx_report_species']='Specii în fișier: {list}.';
$ec_lang['lpn_msx_report_no_species']='Nu este listată nicio specie în fișier.';
$ec_lang['lpn_msx_too_big']='{file} este prea mare pentru a fi păstrat în stocarea browserului, deci nu a fost atașat.';
$ec_lang['lpn_msx_report_missing']='ID-uri din fișier pe care această rețea nu le are: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} nu pare un fișier EPANET-MSX: nu are secțiunea [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Fișier EPANET-MSX atașat: {file}';
$ec_lang['lpn_msx_removed']='{file} a fost eliminat din acest proiect.';
$ec_lang['lpn_quality_msx']='Multispecie (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Specii';
$ec_lang['lpn_quality_msx_species_tip']='Specia EPANET-MSX pe care o arată culorile hărții, panoul Tabele și panoul Grafic. Fiecare specie din fișier este calculată în aceeași rulare, deci schimbarea acesteia nu cere o rulare nouă. Valorile sunt în unitățile pe care le declară fișierul EPANET-MSX: masă pe litru pentru o specie din volumul apei, masă pe unitate de arie pentru o specie de pe perete.';
$ec_lang['lpn_quality_msx_none']='Niciun fișier EPANET-MSX nu este atașat la acest proiect. Atașați unul cu Fișier, Import, Rețea, Fișier EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='Valoarea acestei specii EPANET-MSX, calculată de motorul EPANET-MSX, în unitățile pe care le declară fișierul EPANET-MSX. Pentru o legătură este media de-a lungul legăturii.';
$ec_lang['lpn_inpup_ask_title']='Importă {file}';
$ec_lang['lpn_inpup_lead']='Alegeți unde se importă acest fișier EPANET: într-un proiect nou sau în acest proiect.\n\nLa import, elementele sunt potrivite după ID. Valorile sunt schimbate la elementele potrivite, elementele existente numai în fișier sunt adăugate, iar elementele existente numai în acest proiect rămân nemodificate.';
$ec_lang['lpn_inpup_how']='În acest proiect, elementele sunt potrivite după ID. Valorile sunt schimbate la elementele potrivite, elementele existente numai în fișier sunt adăugate, iar elementele existente numai în acest proiect rămân nemodificate.';
$ec_lang['lpn_inpup_base_note']='Alegerea Bazei nu șterge nicio valoare specifică a scenariilor.';
$ec_lang['lpn_inpup_btn_new']='Un proiect nou';
$ec_lang['lpn_inpup_btn_project']='Acest proiect, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, deschis acum';
$ec_lang['lpn_inpup_btn_newscn']='Un scenariu nou, copil al lui {parent}';
$ec_lang['lpn_inpup_newscn_name']='Nume, dacă alegeți un scenariu nou';
$ec_lang['lpn_inpup_new_scn']='Scenariul {scenario}, copil al lui {parent}, a fost creat și deschis.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Un scenariu nou';
$ec_lang['lpn_inpup_new_scn_basic']='Scenariul {scenario} a fost creat și deschis.';
$ec_lang['lpn_inpup_new_none']='Niciun scenariu nu a fost creat.';
$ec_lang['lpn_survey_where_title']='Importă puncte topografiate';
$ec_lang['lpn_survey_where_lead']='Fiecare punct devine un nod. Alegeți unde se pun nodurile.';
$ec_lang['lpn_survey_where_note']='Într-un scenariu, nodurile sunt inactive în Bază și active numai acolo. Alegerea Bazei le adaugă în Bază, deci fiecare scenariu le moștenește.';
$ec_lang['lpn_inpup_title']='Actualizare din fișier EPANET';
$ec_lang['lpn_gjup_lead']='Alegeți unde se importă acest fișier GeoJSON: într-un proiect nou sau în acest proiect.\n\nLa import, elementele sunt potrivite după ID. Valorile sunt schimbate la elementele potrivite, elementele existente numai în fișier sunt adăugate, iar elementele existente numai în acest proiect rămân nemodificate.';
$ec_lang['lpn_gjup_title']='Actualizare din fișier GeoJSON';
$ec_lang['lpn_gjup_h_notes']='Note de import';
$ec_lang['lpn_inpup_heading']='{file} importat în {scenario} din {project}';
$ec_lang['lpn_inpup_counts']='Valori schimbate ({n}), la elemente ({m}). Elemente adăugate ({a}). Elemente păstrate pe care fișierul nu le conține ({k}).';
$ec_lang['lpn_inpup_undo']='Anulare le inversează pe toate într-un singur pas.';
$ec_lang['lpn_inpup_nothing']='Fiecare valoare din fișier care corespunde unui element de aici este deja aceeași în {scenario}.';
$ec_lang['lpn_inpup_status']='{file} importat în {scenario} din {project}. Valori schimbate ({n}). Elemente adăugate ({a}).';
$ec_lang['lpn_inpup_h_changed']='Valori schimbate';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} la {new}';
$ec_lang['lpn_inpup_more']='încă {n}';
$ec_lang['lpn_inpup_blank']='necompletat';
$ec_lang['lpn_inpup_h_added']='Elemente adăugate';
$ec_lang['lpn_inpup_h_kept']='Păstrate, absente din fișier';
$ec_lang['lpn_inpup_h_na']='Neaplicate';
$ec_lang['lpn_inpup_na_general']='Fișierul conține și {items}. Acestea nu au fost aplicate.';
$ec_lang['lpn_inpup_na_type']='Fișierul indică un alt tip pentru aceste elemente, deci niciuna dintre valorile lor nu a fost schimbată: {ids}';
$ec_lang['lpn_inpup_na_owned']='Tipul de conductă indică unele valori ale acestor conducte, deci acele valori nu au fost schimbate: {ids}';
$ec_lang['lpn_inpup_na_roughness']='Rugozitatea nu a fost aplicată, deoarece acest proiect folosește formula Darcy-Weisbach, iar rugozitatea nu este comparată în acest caz.';
$ec_lang['lpn_inpup_na_geo']='Elementele existente numai în fișier ({n}) nu au fost adăugate, deoarece fișierul și acest proiect folosesc sisteme de coordonate diferite.';
$ec_lang['lpn_inpup_na_refs']='Aceste elemente adăugate fac trimitere la un model sau la o curbă pe care acest proiect nu le are, deci trimiterea a fost omisă: {ids}';
$ec_lang['lpn_inpup_na_msx']='Fișierul .msx ales împreună cu acest fișier nu a fost citit. Pentru a-l atașa la acest proiect, alegeți-l singur.';
$ec_lang['lpn_inpup_refused_heading']='Nimic nu a fost schimbat în {project}.';
$ec_lang['lpn_inpup_refused_lead']='Unitățile fișierului diferă de unitățile acestui proiect, iar această pagină nu convertește numerele dintr-un fișier. Importați fișierul ca proiect nou sau deschideți un proiect care folosește aceleași unități.';
$ec_lang['lpn_inpup_unit_row']='{family}: fișierul folosește {file}, iar acest proiect folosește {project}.';
$ec_lang['lpn_inpup_method_row']='Formula pierderii de sarcină: fișierul folosește {file}, iar acest proiect folosește {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='Formula pierderii de sarcină a fișierului diferă de formula acestui proiect, iar această pagină nu convertește valorile rugozității. Importați fișierul ca proiect nou sau deschideți un proiect care folosește aceeași formulă.';
$ec_lang['lpn_inpup_refused_lead_both']='Unitățile și formula pierderii de sarcină ale fișierului diferă de cele ale acestui proiect, iar această pagină nu convertește numerele dintr-un fișier. Importați fișierul ca proiect nou sau deschideți un proiect care folosește aceleași unități și aceeași formulă.';
$ec_lang['lpn_inpup_failed']='Actualizarea s-a oprit înainte de a se încheia, deci nimic în {project} nu a fost schimbat. Importați fișierul ca proiect nou pentru a-l deschide. Motiv: {reason}';
$ec_lang['lpn_inpup_i_positions']='pozițiile elementelor existente';
$ec_lang['lpn_inpup_i_connections']='conexiunile';
$ec_lang['lpn_inpup_i_descriptions']='descrierile';
$ec_lang['lpn_inpup_i_patterns']='modelele';
$ec_lang['lpn_inpup_i_curves']='curbele';
$ec_lang['lpn_inpup_i_controls']='comenzile';
$ec_lang['lpn_inpup_i_rules']='regulile';
$ec_lang['lpn_inpup_i_options']='opțiunile';
$ec_lang['lpn_roughness_method_note']='⚠ Conducte cu o rugozitate în afara intervalului normal pentru {method}: {n}. Valorile sunt nemodificate și este posibil să fi fost introduse pentru altă metodă de frecare.';
$ec_lang['lpn_field_cv_tip']='Această conductă lasă apa să treacă numai de la nodul ei de început la nodul ei de sfârșit, ca o clapetă de reținere. Dacă debitul s-ar inversa, conducta se închide până când poate curge din nou înainte. EPANET numește această stare CV.';
$ec_lang['lpn_theme_hc']='Contrast ridicat';
$ec_lang['lpn_theme_amber']='Chihlimbar';
$ec_lang['lpn_theme_green']='Verde';
$ec_lang['lpn_theme_platinum']='Platină';
$ec_lang['lpn_theme_rounded']='Rotunjit';
$ec_lang['lpn_theme_desktop']='Desktop';
$ec_lang['lpn_theme_newspaper']='Ziar';
$ec_lang['lpn_theme_arcade']='Arcadă';
$ec_lang['lpn_theme_space']='Spațiu';
$ec_lang['lpn_theme_prairie']='Prerie';
$ec_lang['lpn_ovl_clear_same']='Șterge valorile specifice egale cu cele moștenite';
$ec_lang['lpn_ovl_clear_same_ask']='Ștergeți valorile specifice ale lui {name} care sunt egale cu valoarea moștenită ({n} în total)? Fiecare valoare rămâne cum este și este din nou moștenită. Anulare inversează acest lucru.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Ștergerea restabilește {value}, {source}.';
$ec_lang['lpn_settings_held_from']='valoarea din {parent}';
$ec_lang['lpn_settings_held_default']='valoarea implicită';
$ec_lang['lpn_settings_held_none']='niciun text';
$ec_lang['lpn_dem_scenario']='Cotele scrise aici sunt valori specifice în scenariul {scenario}.';
$ec_lang['lpn_dem_base']='Cotele scrise aici intră în Bază, deci fiecare scenariu care nu a înlocuit o cotă le moștenește.';
$ec_lang['lpn_settings_grp_size']='Dimensiune';
$ec_lang['lpn_settings_grp_angle']='Unghi';
$ec_lang['lpn_settings_grp_zoom']='Zoom';
$ec_lang['lpn_settings_grp_positions']='Poziții';
$ec_lang['lpn_settings_grp_thematic']='Tematic';
$ec_lang['lpn_time_run_unbalanced']='Pași de timp neechilibrați ({n}).';
$ec_lang['lpn_time_run_warnings']='Avertismente ({n}).';
$ec_lang['lpn_time_run_see_report']='Vezi {report}.';
$ec_lang['lpn_scncmp_progress']='Se rezolvă scenariul {done} din {total}…';
$ec_lang['lpn_scncmp_stopped']='Oprit după {done} din {total} scenarii. Rezultatele de mai jos sunt cele deja terminate.';
$ec_lang['lpn_scnres_title']='Rezultate pe elemente';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Bifați cel puțin un rezultat de afișat.';
$ec_lang['lpn_scnres_empty']='Acest proiect nu are niciunul dintre aceste elemente.';
$ec_lang['lpn_scnres_time_note']='Un scenariu cu durată totală de rulare este citit la pasul de timp de pe ecran, {time}, sau la ultimul său pas, dacă rularea se încheie mai devreme. Fiecare antet arată momentul citit.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(regim permanent)';
$ec_lang['lpn_scnres_not_converged']='(neconvers)';
$ec_lang['lpn_scnres_not_converged_note']='O coloană marcată {mark} arată ultimele rezultate la care a ajuns rezolvitorul înainte de a se opri fără a converge.';
$ec_lang['lpn_scnres_failed']='{scenario} nu a putut fi rezolvat, deci coloanele lui sunt goale. {why}';
$ec_lang['lpn_scnres_flow_tip']='Semnul unui debit este semnul intern de direcție al rezolvitorului. Nu are altă utilizare în afara rezolvitorului decât să arate aici dacă un debit și-a schimbat direcția între scenarii.';
$ec_lang['lpn_scnres_stale']='Recalcularea este dezactivată, deci rezultatele de pe hartă și din panoul Tabele provin dintr-o rezolvare anterioară. Coloanele {scenario} de aici sunt rezolvate din datele de intrare curente și pot diferi de ele.';
$ec_lang['lpn_report_copy_html']='Copiază HTML';
$ec_lang['lpn_demand_cats']='Categorii de cerință';
$ec_lang['lpn_demand_total_tip']='Totalul cerințelor de bază ale tuturor categoriilor de cerință de la această joncțiune. Pentru a schimba o categorie, deschideți caseta Categorii de cerință.';
$ec_lang['lpn_when']='Pas de raportare testat';
$ec_lang['lpn_when_now']='Pasul de raportare de pe ecran';
$ec_lang['lpn_when_hour']='Un pas de raportare ales';
$ec_lang['lpn_when_minp']='Pasul de raportare cu cea mai mică presiune';
$ec_lang['lpn_when_all']='Fiecare pas de raportare, cazul cel mai defavorabil';
$ec_lang['lpn_when_step']='Pas de raportare';
$ec_lang['lpn_when_run']='Întreaga rulare';
$ec_lang['lpn_dur_option']='Un incendiu cu durată precizată';
$ec_lang['lpn_dur_start']='Incendiul începe la';
$ec_lang['lpn_dur_junction']='Joncțiunea incendiului';
$ec_lang['lpn_dur_junction_none']='Nicio selecție. Selectați o joncțiune pe hartă.';
$ec_lang['lpn_dur_junction_many']='Sunt selectate mai multe. Selectați o singură joncțiune pe hartă.';
$ec_lang['lpn_dur_length']='Durata incendiului';
$ec_lang['lpn_dur_length_tip']='Ore și minute, de exemplu 2:00. Debitul de incendiu este Debitul de incendiu necesar, preluat la singura joncțiune selectată pe hartă de la ora de început, pentru atâta timp. Întreaga simulare pe perioadă extinsă este rulată pe o copie a rețelei și comparată cu aceeași rulare fără incendiu. Începutul și durata trebuie să fie multipli întregi ai pasului de timp al modelului. Sistemul se consideră revenit când, la ultimul pas de raportare, nicio joncțiune nu se abate cu mai mult de aproximativ 0,14 psi (1 kPa) și niciun bazin cu mai mult de aproximativ 0,3 ft (0,1 m) față de rularea fără incendiu.';
$ec_lang['lpn_dur_no_junction']='Selectați o joncțiune pentru incendiu.';
$ec_lang['lpn_dur_bad_time']='Începutul și durata trebuie să fie multipli întregi ai pasului de timp al modelului, {step}, iar incendiul trebuie să înceapă în cadrul rulării.';
$ec_lang['lpn_dur_head']='Debit de incendiu de {flow} la joncțiunea {id}, de la {start} la {end}.';
$ec_lang['lpn_dur_holds']='✓ Joncțiunea {id} menține cel puțin {pressure} în timpul incendiului, peste presiunea reziduală de {residual}, la {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Doar {delivered} din debitul de incendiu de {flow} este livrat la joncțiunea {id}, la {time}, deci presiunea reziduală nu este un test al acelui incendiu.';
$ec_lang['lpn_dur_fails']='⚠ Joncțiunea {id} scade la {pressure} în timpul incendiului, sub presiunea reziduală de {residual}, la {time}.';
$ec_lang['lpn_dur_lowest']='Cea mai mică presiune oriunde este {pressure}, la joncțiunea {id}, la {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Niciun bazin nu se golește.';
$ec_lang['lpn_dur_empties']='⚠ Bazinul {id} se golește la {time}. Presiunile de la acel pas încolo nu sunt citite.';
$ec_lang['lpn_dur_recovers']='✓ Sistemul își revine după incendiu: la {time}, ultimul pas de raportare, nicio joncțiune nu diferă de rularea fără incendiu cu mai mult de {pressure} și niciun bazin cu mai mult de {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ La {time}, ultimul pas de raportare, bazinul {id} nu a revenit la nivelul de fără incendiu. Diferența este {level}, față de o toleranță de {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ La {time}, ultimul pas de raportare, joncțiunea {id} nu a revenit la presiunea de fără incendiu. Diferența este {pressure}, față de o toleranță de {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='Incendiul durează până la sfârșitul rulării, deci revenirea după el nu este evaluată.';
$ec_lang['lpn_dur_recovery_cut']='Rularea s-a oprit înainte de sfârșit, deci revenirea după incendiu nu este evaluată.';
$ec_lang['lpn_dur_col_pressure']='Presiune la joncțiunea incendiului';
$ec_lang['lpn_dur_col_nofire']='Presiune fără incendiu';
$ec_lang['lpn_dur_col_low']='Cel mai mic nivel atins';
$ec_lang['lpn_col_level']='Nivel';
$ec_lang['lpn_dur_col_margin']='Peste adâncimea minimă a apei';
$ec_lang['lpn_dur_col_drop']='Scădere față de început';
$ec_lang['lpn_dur_col_end']='Nivel la sfârșit';
$ec_lang['lpn_dur_col_end_nofire']='Nivel la sfârșit fără incendiu';
$ec_lang['lpn_crit_col_hours']='Ore sub minim';
$ec_lang['lpn_crit_col_stopped']='Rularea s-a oprit la';
$ec_lang['lpn_crit_col_empty']='Bazinul se golește';
$ec_lang['lpn_ds_run_note']='Judecat pe întreaga rulare, la fiecare pas de raportare.';
$ec_lang['lpn_ds_limit_at']='Pasul de raportare limitativ: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ La un factor de scalare a cerinței de {m}, un bazin se golește la {time}.';
$ec_lang['lpn_ds_lowest_at_time']='La un factor de scalare a cerinței de {m}, cea mai mică presiune este {pressure}, la joncțiunea {id}, la {time}.';
$ec_lang['lpn_crit_run_note']='Fiecare scoatere din funcțiune a fost simulată pe întreaga simulare ({n} pași de raportare).';
$ec_lang['lpn_ff_working_steps']='Se lucrează: pasul de raportare {step} din {steps}, joncțiunea {done} din {total}.';
$ec_lang['lpn_ff_col_hour']='Pasul cu cel mai mic debit';
$ec_lang['lpn_ds_col_hour']='Pasul cu cea mai mică presiune';
$ec_lang['lpn_ff_no_steps']='Un bazin se golește la {time}, înainte de a putea fi testat primul pas de raportare, deci niciun pas nu a fost testat.';
$ec_lang['lpn_ff_tank_empties']='Un bazin se golește la {time}; pașii de la acel moment încolo nu au fost testați.';
$ec_lang['lpn_crit_col_lowest_tip']='Citită numai înainte ca un bazin să se golească. După acel pas, joncțiunile rămase fără sursă raportează presiuni fără sens; coloana Bazinul se golește indică pasul.';
$ec_lang['lpn_crit_empty_note']='Cele mai mici presiuni sunt citite înainte ca un bazin să se golească. Joncțiunile sub minim includ cele rămase fără sursă de la acel pas încolo.';
$ec_lang['lpn_ff_at_step']='Testat la pasul de raportare {time}.';
$ec_lang['lpn_ff_at_minp']='Testat la {time}, pasul de raportare cu cea mai mică presiune dintre joncțiunile testate.';
$ec_lang['lpn_ff_at_all']='Cel mai defavorabil dintre {n} pași de raportare. Fiecare rând arată pasul cu cel mai mic debit disponibil pentru acea joncțiune.';
$ec_lang['lpn_ff_col_more']='Câte altele';
$ec_lang['lpn_crit_col_unserved_peak']='Cea mai mare cerință neservită';
$ec_lang['lpn_file_import_dxfnet']='Fișier DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='Creați un proiect nou dintr-un fișier DXF exportat de această pagină. Blocurile și polilinii de pe straturile care încep cu C-WATR-MODL- sunt citite cu atributele lor. Orice altceva din desen este listat și nu este citit.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Aceste straturi nu încep cu {prefix}, deci nimic de pe ele nu a fost citit.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Aceste nume de straturi încep cu {prefix}, dar nu sunt urmate de un cod de element pe care această pagină îl scrie (NODE, LINK, RESV, TANK, PUMP, VALV sau CUST) și apoi de o alternativă, deci nimic de pe ele nu a fost citit.';
$ec_lang['lpn_dxfnet_note_alternative']='Aceste straturi aparțin unei alternative, alta decât {alt}, cea care a fost citită, deci nimic de pe ele nu a fost citit.';
$ec_lang['lpn_dxfnet_note_alt_read']='Desenul nu are o alternativă BASE. Alternativa {alt} a fost citită.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Aceste pompe indică un ID de curbă pe care o altă pompă îl folosește cu puncte diferite. Prima curbă a fost păstrată.';
$ec_lang['lpn_dxfnet_note_shapes']='Aceste straturi conțin Figuri, pe care acest import nu le citește. Pentru ele folosiți Import, Figuri, Fișier DXF.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Aceste entități nu sunt de un tip pe care acest import îl citește pe stratul lor și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_paper_space']='Entități în spațiul hârtiei care nu au fost citite: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Aceste etichete de atribut nu sunt cele pe care această pagină le scrie pentru blocul lor, iar valorile lor nu au fost importate.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Aceste blocuri nu sunt blocul pe care această pagină îl scrie pentru stratul lor și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_bad_id']='Aceste elemente au un ID necompletat, mai lung de 31 de caractere sau care conține un spațiu, un punct și virgulă ori ghilimele, și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_dup_id']='Aceste ID-uri sunt indicate de mai multe elemente de același fel. Numai primul a fost importat.';
$ec_lang['lpn_dxfnet_note_no_position']='Aceste blocuri nu au o poziție utilizabilă și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Aceste polilinii nu au la mijloc un bloc care să indice ID-ul și proprietățile legăturii și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Aceste blocuri de legături nu au o polilinie prin mijloc și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Aceste conducte de branșament se termină acolo unde nu există un bloc de abonat și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Aceste legături au un capăt în care două noduri se află în același punct, deci nu se poate stabili în ce nod se termină legătura, și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Aceste legături au un capăt în care nu există niciun nod și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_end_loop']='Aceste legături încep și se termină în același nod și nu au fost importate.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Aceste pompe nu indică nicio curbă de sarcină, deci Calculează nu va da rezultatele inițiale până când fiecăreia nu i se dă o curbă.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Fișierul de informare indică un sistem de coordonate pe care această pagină nu îl cunoaște, deci desenul a fost deschis ca un caroiaj, fără loc pe o hartă.';
$ec_lang['lpn_dxfnet_note_method']='Formula pierderii de sarcină nu este în fișier, deci s-a presupus Hazen-Williams. Valorile rugozității au fost citite ca C Hazen-Williams.';
$ec_lang['lpn_dxfnet_note_geo_export']='Acest desen a fost exportat dintr-un proiect în latitudine și longitudine. Se deschide în {crs}, în metri, în același loc pe hartă.';
$ec_lang['lpn_dxfnet_note_sections_read']='Secțiunile EPANET încorporate în desen au fost citite: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='Secțiunile EPANET încorporate în desen nu au putut fi citite ca fișier EPANET, deci niciuna nu a fost importată.';
$ec_lang['lpn_dxfnet_count_nodes']='{n} joncțiuni, rezervoare și bazine.';
$ec_lang['lpn_dxfnet_count_links']='{n} conducte, pompe și vane.';
$ec_lang['lpn_dxfnet_count_customers']='{n} abonați.';
$ec_lang['lpn_dxfnet_held_custom']='proprietăți personalizate';
$ec_lang['lpn_dxfnet_held_text']='elementele Text de pe hartă și pozițiile etichetelor plasate manual';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Desenul indică aceste unități, pe care această pagină nu le cunoaște. Pentru ele au fost păstrate unitățile în uz.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Desenul indică coordonatele în {coord} și lungimile în {length}. Coordonatele au fost citite ca {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Conductele de branșament ale acestor abonați nu încep pe o conductă sau într-un nod. Abonații au fost plasați fără conexiune.';
$ec_lang['lpn_dxfnet_note_not_held']='Un fișier DXF nu conține acestea, deci niciuna nu a fost importată:';
$ec_lang['lpn_dxfnet_none']='Nimic nu a fost importat din {file}. Nu are blocuri pe straturi care încep cu {prefix} pe care această pagină să le poată citi.';
$ec_lang['lpn_dxfnet_report_lead']='Ce nu a fost citit și fiecare modificare făcută la import sunt listate mai jos, cu stratul, blocul sau ID-ul în cauză:';
$ec_lang['lpn_shapes_every_scenario']='Figurile apar în fiecare scenariu.';
$ec_lang['lpn_shapes_this_scenario']='Figurile apar numai în {scenario}.';
$ec_lang['lpn_library_import_every_scenario']='Fiecare scenariu le poate folosi.';
$ec_lang['lpn_menu_back']='Înapoi';
$ec_lang['lpn_diag_valve_conflict']='Aceste vane de reglare sunt legate între ele într-un mod pe care EPANET nu îl permite, de exemplu două vane reductoare de presiune în serie. Introduceți o conductă scurtă între ele:';
$ec_lang['lpn_diag_gpv_curve_order']='Curbele pierderii de sarcină ale acestor vane de uz general nu pot fi citite: fiecare debit trebuie să fie mai mare decât cel dinaintea lui, iar o curbă cu un punct are nevoie de un debit peste zero:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Aceste vane de uz general au o curbă a pierderii de sarcină cu un singur punct, deci pierderea lor de sarcină a fost considerată proporțională cu debitul, prin acel punct: {ids}';
$ec_lang['lpn_gis_title']='Straturi de fundal de pe un server GIS';
$ec_lang['lpn_gis_unlocatable']='Straturile de fundal au nevoie de un proiect așezat pe Pământ.';
$ec_lang['lpn_gis_kind']='Tipul de server';
$ec_lang['lpn_gis_kind_xyz']='URL de dale';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Adresa serverului';
$ec_lang['lpn_gis_wms_layers']='Numele straturilor WMS (separate prin virgulă)';
$ec_lang['lpn_gis_add']='Adaugă strat';
$ec_lang['lpn_gis_menu']='Adaugă strat…';
$ec_lang['lpn_gis_draw']='Afișează';
$ec_lang['lpn_gis_opacity']='Opacitate';
$ec_lang['lpn_gis_note']='Adăugarea unui strat trimite zona de pe ecran și adresa dvs. IP serverului pe care îl numiți. Deschiderea unui proiect care conține un strat le trimite din nou.';
$ec_lang['lpn_gis_err_address']='Adresa serverului trebuie să înceapă cu https://.';
$ec_lang['lpn_gis_err_template']='Un URL de dale trebuie să conțină {z}, {x} și {y}.';
$ec_lang['lpn_gis_err_layers']='Introduceți cel puțin un nume de strat WMS.';
$ec_lang['lpn_gis_err_mapserver']='O adresă ArcGIS trebuie să se termine cu /MapServer.';
$ec_lang['lpn_gis_unreachable']='inaccesibil';
$ec_lang['lpn_gis_failed']='{host} nu a returnat o imagine de hartă. Stratul lui nu este desenat.';
$ec_lang['lpn_screenshot_no_gis']='Un strat de fundal de pe un server GIS nu a putut fi inclus.';
$ec_lang['lpn_export_holds_scenario']='Conține numai scenariul {scenario}.';
$ec_lang['lpn_export_holds_base']='Conține numai scenariul Bază.';
$ec_lang['lpn_geojson_results_other']='Nu sunt incluse rezultate, deoarece rezultatele de pe ecran aparțin scenariului {scenario}.';
$ec_lang['lpn_survey_added_scenario']='Nodurile au fost adăugate în {scenario}. În Bază sunt inactive.';
$ec_lang['lpn_pane_pasted_scenario']='Aceste valori sunt valori specifice în scenariul {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Valori specifice noi ({n}).';
$ec_lang['lpn_run_of_scenario']='Rezultatele scenariului {scenario}.';
$ec_lang['lpn_calib_scenario']='Comparat cu rezultatele scenariului {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Alternativele stocate în acest proiect nu sunt în fișier.';
$ec_lang['lpn_export_confirm_title']='Exportă {format}';
$ec_lang['lpn_noscn_lead']='Acest proiect are {n} scenarii, dar {format} nu are scenarii sau alternative.';
$ec_lang['lpn_noscn_fmt_inp']='un fișier EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='un fișier GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='un fișier DXF';
$ec_lang['lpn_export_goes_scenario']='Se exportă scenariul „{scenario}” sub un nume de fișier unic.';
$ec_lang['lpn_export_goes_base']='Se exportă scenariul Bază.';
$ec_lang['lpn_export_receipt_heading']='{file} exportat din {scenario} al proiectului {project}.';
$ec_lang['lpn_export_receipt_note']='Acesta este un export, nu o salvare: acest proiect nu este conectat la fișier.';
$ec_lang['lpn_dxf_exported_geo_tail']='Coordonatele lui sunt în {crs}, în metri, nu în latitudine și longitudine.';
$ec_lang['lpn_field_auto_length']='Lungime automată';
$ec_lang['lpn_edit_pipetypes']='Editare tipuri…';
$ec_lang['lpn_edit_fittings']='Editare fitinguri…';
$ec_lang['lpn_edit_curves']='Editare curbe…';
$ec_lang['lpn_field_tank_level_short']='Adâncime inițială';
$ec_lang['lpn_field_tank_minlevel_short']='Adâncime minimă';
$ec_lang['lpn_field_tank_maxlevel_short']='Adâncime maximă';
$ec_lang['lpn_field_active_short']='Activ';
$ec_lang['lpn_field_cv_short']='Clapetă de reținere';
$ec_lang['lpn_field_km_short_tip']='Coeficientul pierderii locale (minore), k: sarcina pierdută în fitinguri și coturi de-a lungul conductei, ca multiplu al înălțimii cinetice.';
$ec_lang['lpn_field_km_fittings_tip']='Coeficientul pierderii locale (minore), k: suma coeficienților listei de fitinguri aleasă mai sus. Alegeți „Nicio listă de fitinguri aleasă” pentru a tasta o valoare.';
$ec_lang['lpn_field_valve_km_short_tip']='Coeficientul pierderii locale (minore), k: pierderea prin corpul vanei când vana este complet deschisă, ca multiplu al înălțimii cinetice, în plus față de orice pierdere provenită din setarea vanei. Folosiți 0 pentru a o ignora.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Coeficientul de reacție în volum: viteza de reacție în masa apei din această conductă (vezi Ajutorul EPANET). Un număr negativ descompune substanța chimică, iar unul pozitiv o mărește. Necompletat înseamnă că se folosește coeficientul stabilit pentru întreaga rețea la Setări, Calcul, Calitate.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Coeficientul de reacție la perete: viteza de reacție la peretele acestei conducte (vezi Ajutorul EPANET). Un număr negativ descompune substanța chimică. Necompletat înseamnă că se folosește coeficientul stabilit pentru întreaga rețea la Setări, Calcul, Calitate.';
$ec_lang['lpn_reaction_tank_short_tip']='Coeficientul de reacție: viteza de reacție în apa ținută în acest bazin, în 1/zi. Un număr negativ descompune substanța chimică, iar unul pozitiv o mărește. Necompletat înseamnă că se folosește coeficientul de reacție în volum stabilit pentru întreaga rețea la Setări, Calcul, Calitate.';
$ec_lang['lpn_field_tank_level_short_tip']='Adâncime inițială: adâncimea apei din bazin la începutul rulării, măsurată în sus de la fundul bazinului.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Adâncime minimă: cea mai mică adâncime admisă a apei din bazin, măsurată în sus de la fundul bazinului.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Adâncime maximă: cea mai mare adâncime admisă a apei din bazin, măsurată în sus de la fundul bazinului.';
$ec_lang['lpn_field_auto_length_tip']='Lungime automată: când este bifat, lungimea este măsurată de-a lungul pantei: pe linia desenată, cu urcarea sau coborârea dintre cele două cote de capăt, și urmează desenul când un nod este mutat sau când se schimbă o cotă de capăt. Debifați caseta pentru a tasta o lungime proprie.';
$ec_lang['u_millifeet']='mili-picioare';
$ec_lang['lpn_pane_paste_text_no_words']='Rândul {row}: un text nou are nevoie de cuvintele lui.';
$ec_lang['lpn_field_tank_minvol']='Volum minim';
$ec_lang['lpn_field_tank_minvol_tip']='Volumul de apă din bazin la adâncimea minimă, în unitatea de lungime la cub, pentru un bazin cu fundul înclinat sau curbat; 0 folosește diametrul bazinului, iar o curbă de volum îl înlocuiește.';
$ec_lang['lpn_field_tank_overflow']='Poate dezborda';
$ec_lang['lpn_field_tank_overflow_tip']='Alegeți Da pentru ca un bazin plin să verse ce nu poate păstra, astfel încât conducta care intră în el rămâne deschisă. Alegeți Nu pentru a închide conducta care intră într-un bazin plin. Setarea este folosită doar de o simulare pe perioadă extinsă.';
$ec_lang['lpn_popup_boxtitle_of']='Proprietăți: {asset}';
$ec_lang['lpn_ovm_push_ask']='Mutați această valoare specifică în sus, la {target}?';
$ec_lang['lpn_ovm_push_others']=' Cele {n} scenarii care o moștenesc se vor schimba.';
$ec_lang['lpn_ovm_push_ask_cur']='Mutați această valoare specifică în sus? Valoarea curentă în {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Mută această valoare specifică în sus';
$ec_lang['lpn_export_table_scn_keeps']='Cu Toate ales, fișierul conține câte o foaie pentru fiecare scenariu. Scenariile părinte, alternativele și moștenirea nu sunt în fișier.';
$ec_lang['lpn_contour_follows']='Folosește setările „{link}” ale proiectului.';
$ec_lang['lpn_contour_none_note']='Nu este nimic de trasat: „Colorează nodurile după” este setat pe „Fără culoare”.';
$ec_lang['lpn_file_export_item_wtg']='Fișier .wtg…';
$ec_lang['lpn_file_export_wtg_tip']='Descărcați această rețea ca proiect .wtg: un fișier .wtg și baza lui de date .wtg.sqlite, împreună într-un singur fișier .zip.';
$ec_lang['lpn_wtg_export_lost_lead']='Această exportare nu scrie încă următoarele:';
$ec_lang['lpn_wtg_export_lost_quality']='Calitatea apei: analiza, reacțiile, sursele și amestecarea în bazine.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Un model de preț al energiei pe care proiectul nu îl definește.';
$ec_lang['lpn_wtg_export_lost_rules']='Controale bazate pe reguli care nu sunt scrise (regulile {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Controale după presiunea unei joncțiuni sau după altă condiție (legăturile {ids}). Fiecare este scrisă ca momentele fixe de pe ceas la care rularea EPANET a deschis sau a închis legătura.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Modelul de amestecare din bazine (bazinele {ids}). Bazinele sunt scrise complet amestecate.';
$ec_lang['lpn_wtg_export_lost_positions']='Pozițiile reale de pe hartă. Elementele sunt plasate în picioare la o singură scară, deci desenul își păstrează forma, dar nu și locul.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Multiplicatorul cerinței {value}, ca setare. Fiecare cerință este scrisă deja înmulțită cu el.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Modelul de cerință {value} (analiză dependentă de presiune). Nu este scris, deci o rulare folosește cerințele așa cum sunt indicate.';
$ec_lang['lpn_wtg_export_lost_texts']='Textul de pe hartă.';
$ec_lang['lpn_wtg_export_lost_backdrop']='Imaginea de fundal.';
$ec_lang['lpn_wtg_export_t_layout']='Șablonul de exportare nu se potrivește cu structura fișierelor pe care le scrie această exportare.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='Vana {id} nu are nicio curbă de pierdere de sarcină în acest proiect.';
$ec_lang['lpn_wtg_export_t_vol_range']='Curba de volum a bazinului {id} nu acoperă intervalul adâncimilor apei din bazin.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Rezervorul {id} indică un model de sarcină pe care acest proiect nu îl definește.';
$ec_lang['lpn_wtg_export_t_vol_missing']='Bazinul {id} indică o curbă de volum pe care acest proiect nu o definește.';
$ec_lang['lpn_wtg_export_t_asset_kind']='Elementul {id} este de un tip pe care această exportare nu îl scrie.';
$ec_lang['lpn_wtg_export_t_offline']='Prima dată, exportarea are nevoie de o conexiune la acest site, pentru a încărca șablonul, motorul bazei de date și motorul EPANET. Verificați conexiunea și încercați din nou.';
$ec_lang['lpn_wtg_export_t_integrity']='Fișierele nu au trecut o verificare de integritate după ce au fost scrise, deci nu au fost oferite pentru descărcare.';
$ec_lang['lpn_wtg_export_no_empty']='Acest proiect nu are noduri, deci nu este nimic de exportat.';
$ec_lang['lpn_wtg_export_no_units']='Această rețea nu poate fi scrisă: unitatea ei de debit este {unit}, iar doar gpm este scrisă.';
$ec_lang['lpn_wtg_export_no_headloss']='Această rețea nu poate fi scrisă: doar formula de pierdere de sarcină Hazen-Williams este scrisă, iar acest proiect folosește {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Această rețea nu poate fi scrisă: pompele {ids} nu au o curbă de sarcină cu trei puncte sau cu un punct. O pompă cu putere constantă sau o curbă de sarcină cu alt număr de puncte nu este scrisă.';
$ec_lang['lpn_wtg_export_refused']='Acest proiect nu poate fi scris ca proiect .wtg: {detail}';
$ec_lang['lpn_wtg_export_working']='Se scrie proiectul .wtg…';
$ec_lang['lpn_wtg_export_failed']='Proiectul .wtg nu a fost scris: {detail}';
$ec_lang['lpn_wtg_export_exported']='Exportat {zip}, care conține {wtg} și {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Dezarhivați fișierul .zip într-un singur dosar, apoi deschideți fișierul .wtg.';
$ec_lang['lpn_wtg_export_left_out']='Nu au fost scrise: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Aceste ID-uri de model sunt definite în mai multe locuri din acest fișier. EPANET adaugă multiplicatorii următori după primii, deci fiecare este un singur model, iar această pagină îl citește la fel. Fiecare intrare indică liniile de unde încep multiplicatorii ei.';
$ec_lang['lpn_inp_drop_dup_curve']='Aceste ID-uri de curbă sunt definite în mai multe locuri din acest fișier. EPANET adaugă punctele următoare după primele, deci fiecare este o singură curbă, iar această pagină o citește la fel. Fiecare intrare indică liniile de unde încep punctele ei.';
$ec_lang['lpn_inp_dup_pattern_entry']='Modelul {id} (liniile {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Curba {id} (liniile {lines})';
$ec_lang['lpn_inp_dup_and']=' și ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Aceste comentarii de la sfârșitul liniilor de control nu au fost importate, deoarece acele controale nu au fost importate. Toate controalele care au putut fi importate au fost importate.';
$ec_lang['lpn_inp_drop_quality_options']='Acest fișier indică opțiuni EPANET de calitate a apei: opțiunea Quality, care indică tipul analizei de calitate a apei, și două setări care însoțesc o substanță chimică, Difuzivitatea și Toleranța calității. Toate trei sunt păstrate și folosite. Vârsta apei, urmărirea sursei și analiza unei substanțe chimice sunt calculate fiecare aici, iar cele două setări ale substanței chimice sunt folosite când se calculează o analiză a unei substanțe chimice. Toate sunt scrise înapoi dacă salvați un fișier EPANET.';
$ec_lang['lpn_inpalt_lead']='Acest fișier schimbă valori din categoriile de mai jos. Pentru fiecare categorie, alegeți alternativa care primește valorile ei.';
$ec_lang['lpn_inpalt_base_note']='Fiecare scenariu moștenește alternativa Bază, deci alegerea ei schimbă valorile din fiecare scenariu.';
$ec_lang['lpn_inpalt_heading']='Alternativa pentru {category}';
$ec_lang['lpn_inpalt_own']='Alternativa proprie a scenariului {scenario}';
$ec_lang['lpn_inpalt_shared']='{alternative}, folosită și de {scenarios}';
$ec_lang['lpn_inpalt_more']='și alte scenarii ({n})';
$ec_lang['lpn_inpalt_new']='O alternativă nouă, copil al alternativei {parent}';
$ec_lang['lpn_inpalt_name']='Numele alternativei noi';
$ec_lang['lpn_inpalt_base']='Alternativa Bază';
$ec_lang['lpn_inpalt_receipt']='Alternative care au primit valorile: {list}';
$ec_lang['lpn_inpalt_cancelled']='Nu a fost schimbat nimic.';
$ec_lang['lpn_settings_row_contour_show']='Afișează graficul de contur';
$ec_lang['lpn_settings_viscosity']='Vâscozitate';
$ec_lang['lpn_settings_viscosity_tip']='EPANET citește o valoare mai mare de 0,001 ca raport față de vâscozitatea apei la 20 de grade Celsius, iar o valoare de 0,001 sau mai mică ca vâscozitatea cinematică propriu-zisă, în ft²/s pentru unitățile de debit americane și în m²/s pentru unitățile de debit SI. Schimbă răspunsul numai la metoda Darcy-Weisbach.';
$ec_lang['lpn_settings_color_node_field_tip']='Stabilește culorile nodurilor după această proprietate. Graficul de contur folosește aceeași proprietate.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Stabilește culorile nodurilor, ale graficului de contur și ale legendei lui.';
$ec_lang['lpn_time_epanet_fallback']='Rezolvitorul EPANET nu a putut fi încărcat, deci rețeaua a fost rulată cu rezolvitorul integrat.';
$ec_lang['lpn_time_epanet_fallback_why']='Rețeaua a fost rulată cu rezolvitorul integrat, deoarece rezolvitorul EPANET nu a putut fi folosit. {reason}';
$ec_lang['lpn_settings_solver']='Rezolvitor';
$ec_lang['lpn_quality_diffusivity']='Difuzivitate';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET citește o valoare mai mare de 0,0001 ca raport față de difuzivitatea clorului în apă, iar o valoare de 0,0001 sau mai mică ca difuzivitatea propriu-zisă, în ft²/s pentru unitățile de debit americane și în m²/s pentru unitățile de debit SI. Gol folosește valoarea implicită EPANET, 1,0.';
$ec_lang['lpn_library_import_comments']='Rânduri de comentariu copiate odată cu elementele importate: {n}';
$ec_lang['lpn_library_import_comments_left']='Rânduri de comentariu omise deoarece elementul de sub fiecare a fost sărit sau nu urmează nimic după ele: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Textele ({n}) din acest proiect conțin un punct și virgulă, iar EPANET taie un text la primul punct și virgulă. Fiecare este scris integral în fișier, iar EPANET va citi doar partea dinaintea punctului și virgulă.';
$ec_lang['lpn_library_comment_add']='Adaugă un comentariu';
$ec_lang['lpn_library_comment']='Comentariu';
$ec_lang['lpn_library_move_top']='Mută la început';
$ec_lang['lpn_library_move_bottom']='Mută la sfârșit';
$ec_lang['lpn_library_move_group']='Mută elementul selectat';
$ec_lang['lpn_library_move_tip']='Mută elementul selectat. Faceți clic pe un element pentru a-l selecta. Ordinea este salvată odată cu proiectul.';
$ec_lang['lpn_library_move_tip_controls']='Când două controale schimbă aceeași legătură în același moment, se aplică controlul mai apropiat de sfârșitul listei.';
$ec_lang['lpn_library_move_tip_rules']='Când două reguli cer acțiuni care intră în conflict pe aceeași legătură, se aplică regula cu numărul PRIORITY mai mare, iar la PRIORITY egal se aplică regula mai apropiată de începutul listei.';
$ec_lang['lpn_library_move_tip_none']='Ordinea nu schimbă o rulare.';
$ec_lang['lpn_guide_lib_order_none']='Ordinea listelor de modele, curbe, tipuri de conducte și fitinguri nu schimbă niciodată o rulare.';
$ec_lang['lpn_engine_native_used']='Rezolvat cu rezolvitorul integrat.';
$ec_lang['lpn_engine_epanet_used']='Rezolvat cu rezolvitorul EPANET.';
$ec_lang['lpn_diag_rules_refused']='EPANET nu acceptă aceste reguli. O clauză din fiecare nu este validă pentru elementul la care se referă sau dă o valoare care nu poate fi citită. Corectați-le sau ștergeți-le:';
$ec_lang['lpn_diag_control_refused']='EPANET nu acceptă controalele de pe aceste legături, deoarece un control nu poate acționa asupra unei clapete de reținere, o setare numerică nu poate controla o vană de uz general, iar setarea unei conducte sau a unei pompe nu poate fi negativă. Corectați sau ștergeți controalele de pe:';
$ec_lang['lpn_diag_rule_step_refused']='Regulile cer un pas de timp hidraulic de cel puțin 10 secunde. EPANET evaluează regulile la o zecime din pasul de timp hidraulic, în secunde întregi, iar un rezultat de 0 nu poate rula. Măriți pasul de timp hidraulic sau ștergeți regulile.';
$ec_lang['lpn_diag_speed_pattern_refused']='Aceste pompe folosesc un model de turație care nu există sau care conține o valoare negativă. Un model de turație trebuie să existe și să conțină valori de 0 sau mai mari:';
$ec_lang['lpn_diag_tank_curve_refused']='Curbele de volum ale acestor bazine nu pot fi folosite. O curbă are nevoie de cel puțin două puncte, fiecare nivel mai mare decât cel dinainte, și de un interval care ajunge de la nivelul minim la nivelul maxim al bazinului:';
$ec_lang['lpn_diag_tank_levels_refused']='Nivelul inițial al acestor bazine nu se află între nivelul minim și nivelul maxim:';
$ec_lang['lpn_diag_quality_refused']='EPANET nu acceptă această intrare de calitate a apei: un tip de sursă, un model de sursă sau un model de amestecare care nu există, un pas de timp al calității de 0 secunde (un pas de timp hidraulic sub 10 secunde fără un pas de timp al calității indicat) sau un fișier EPANET-MSX care nu poate fi citit. Corectați:';
$ec_lang['lpn_diag_energy_refused']='EPANET nu acceptă această intrare de energie: un preț sau o taxă pe cerință negative, un randament de 0 sau mai mic, un model de preț care nu există sau o curbă de randament ai cărei debite nu cresc. Corectați:';
$ec_lang['lpn_diag_builtin_stopped']='Rezolvitorul integrat s-a oprit, deci rularea nu are rezultate. Pentru a rula această rețea cu rezolvitorul EPANET, schimbați setarea din Setări, Calcul, Rezolvitor.';
$ec_lang['lpn_diag_builtin_stopped_at']='Rezolvitorul integrat s-a oprit la {time}, deci rularea nu are rezultate. Pentru a rula această rețea cu rezolvitorul EPANET, schimbați setarea de la Calcul, Rezolvitor din Setări.';
$ec_lang['lpn_diag_builtin_error']='A apărut o eroare în rezolvitorul integrat: {message}';
$ec_lang['lpn_velocity_warn']='⚠ Viteza în conducta {id} este {velocity} la {time}, peste limită.';
$ec_lang['lpn_velocity_warn_steady']='⚠ Viteza în conducta {id} este {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Alte conducte peste {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Limita de avertizare pentru viteză';
$ec_lang['lpn_settings_velocity_limit_tip']='Viteza peste care o rulare raportează conducta cu cea mai mare viteză și câte alte conducte o depășesc. Gol folosește valoarea implicită. Zero dezactivează avertizarea.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET nu acceptă aceste limite ale cerinței dependente de presiune: Presiunea necesară trebuie să depășească Presiunea minimă cu cel puțin {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='Conductă virtuală';
$ec_lang['lpn_tool_add_pumpplus']='Pompă+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Adaugă într-un singur punct o pompă, nodul ei din amonte și nodul ei din aval. Specificați un punct pe hartă sau specificați o conductă pentru a o diviza și a plasa pompa la ruptură.';
$ec_lang['lpn_mode_add_pumpplus']='Mod: Adăugare Pompă+. Specificați un punct pe hartă pentru a adăuga o pompă cu nodurile ei din amonte și din aval, sau specificați o conductă pentru a o diviza și a plasa pompa la ruptură. Apăsați Escape sau comutați la modul Selectare pentru a opri.';
$ec_lang['lpn_tool_add_valveplus']='Vană+';
$ec_lang['lpn_tool_add_valveplus_tip']='Adaugă într-un singur punct o vană, nodul ei din amonte și nodul ei din aval. Specificați un punct pe hartă sau specificați o conductă pentru a o diviza și a plasa vana la ruptură.';
$ec_lang['lpn_mode_add_valveplus']='Mod: Adăugare Vană+. Specificați un punct pe hartă pentru a adăuga o vană cu nodurile ei din amonte și din aval, sau specificați o conductă pentru a o diviza și a plasa vana la ruptură. Apăsați Escape sau comutați la modul Selectare pentru a opri.';
$ec_lang['lpn_tool_add_well']='Puț';
$ec_lang['lpn_tool_add_well_tip']='Adaugă un puț: rezervorul lui de apă subterană, vana de denivelare, nodul pompei, pompa și nodul de refulare, într-un singur punct. Specificați un punct pe hartă sau specificați o conductă pentru a o diviza și a plasa puțul la ruptură. Descrierea și Marcajul unui puț sunt cele ale nodului său de refulare, joncțiunea care are același ID ca puțul.';
$ec_lang['lpn_mode_add_well']='Mod: Adăugare Puț. Specificați un punct pe hartă pentru a adăuga un puț cu rezervorul lui de apă subterană, vana de denivelare, nodul pompei, pompa și nodul de refulare, sau specificați o conductă pentru a o diviza și a plasa puțul la ruptură. Apăsați Escape sau comutați la modul Selectare pentru a opri.';
$ec_lang['lpn_tool_add_welltank']='Puț cu bazin';
$ec_lang['lpn_tool_add_welltank_tip']='Adaugă un puț cu bazin: un puț, un teu și un bazin, fiecare într-un punct specificat de dumneavoastră, unite prin conducte. Pompa puțului poate fi comandată de nivelul din bazin. Specificați mai întâi puțul, pe hartă sau pe o conductă pentru a o diviza, apoi teul, apoi bazinul. Descrierea și Marcajul unui puț sunt cele ale nodului său de refulare, joncțiunea care are același ID ca puțul.';
$ec_lang['lpn_mode_add_welltank']='Mod: Adăugare Puț cu bazin. Specificați un punct pe hartă pentru puț, sau specificați o conductă pentru a o diviza și a plasa puțul la ruptură. Apoi specificați teul și bazinul. Apăsați Escape sau comutați la modul Selectare pentru a opri.';
$ec_lang['lpn_tool_add_welltankp']='Puț cu rezervor sub presiune';
$ec_lang['lpn_tool_add_welltankp_tip']='Adaugă un puț cu rezervor sub presiune: un puț, un teu și un rezervor cu membrană, fiecare într-un punct specificat de dumneavoastră, unite prin conducte. Rezervorul stă pe sol, la cota puțului. Dați presiunile de pornire și de oprire a pompei, presiunea la gol și volumul rezervorului. Puțul scrie curba de volum a rezervorului pe baza legii lui Boyle, iar comenzile pompei pe baza presiunilor.';
$ec_lang['lpn_mode_add_welltankp']='Mod: Adăugare Puț cu rezervor sub presiune. Specificați un punct pe hartă pentru puț, sau specificați o conductă pentru a o diviza și a plasa puțul la ruptură. Apoi specificați teul și rezervorul. Apăsați Escape sau comutați la modul Selectare pentru a opri.';
$ec_lang['lpn_welltankp_tank_prompt']='Specificați acum rezervorul sub presiune: un punct pe hartă. Apăsați Escape pentru a opri cu puțul și teul lui.';
$ec_lang['lpn_welltankp_tank_refused']='Un rezervor sub presiune se creează nou. Specificați un punct pe hartă, nu un bazin existent.';
$ec_lang['lpn_welltank_tee_prompt']='Specificați acum teul: o joncțiune, un punct pe o conductă sau punctul puțului. Apăsați Escape pentru a opri cu puțul singur.';
$ec_lang['lpn_welltank_tank_prompt']='Specificați acum bazinul: un bazin sau un punct pe hartă. Apăsați Escape pentru a opri cu puțul și teul lui.';
$ec_lang['lpn_welltank_tee_refused']='Teul trebuie să fie o joncțiune care nu face parte dintr-un alt ansamblu. Specificați din nou teul.';
$ec_lang['lpn_welltank_tank_refused']='Bazinul trebuie să fie un bazin care nu face parte dintr-un alt ansamblu. Specificați din nou bazinul.';
$ec_lang['lpn_field_well_static']='Cota nivelului static al apei';
$ec_lang['lpn_field_well_static_tip']='Cota nivelului static al apei, suprafața apei subterane cu pompa oprită. Rezervorul de apă subterană și nodul pompei se află la această cotă.';
$ec_lang['lpn_well_identity_tip']='Descrierea și Marcajul unui puț sunt cele ale nodului său de refulare, joncțiunea care are același ID ca puțul.';
$ec_lang['lpn_well_drawdown_valve']='Vană de denivelare';
$ec_lang['lpn_well_drawdown_curve']='Curbă de denivelare';
$ec_lang['lpn_well_drawdown_curve_tip']='Curba din caseta Biblioteci care dă denivelarea sub cota nivelului static al apei la fiecare debit pompat. Este o curbă de pierdere de sarcină și include punctul 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='Curba din caseta Biblioteci care dă sarcina adăugată de pompă la fiecare debit, ridicată de la nivelul de pompare (cota nivelului static al apei minus denivelarea). Mai multe pompe pot folosi aceeași curbă, iar modificarea ei acolo le schimbă pe toate.';
$ec_lang['lpn_assembly_explode_well_tip']='Separă acest ansamblu în rezervorul, vana de denivelare, nodul vană/pompă, pompa și nodul de refulare, care rămân în rețea ca elemente obișnuite.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Separă acest ansamblu în rezervorul, vana de denivelare, nodul vană/pompă, pompa, nodul teu/conexiune, conducta virtuală și bazinul, care rămân în rețea ca elemente obișnuite.';
$ec_lang['lpn_tool_cycle_to']='Apăsați din nou pentru a trece la {forms}.';
$ec_lang['lpn_assembly_up_head']='Sarcină amonte';
$ec_lang['lpn_assembly_down_head']='Sarcină aval';
$ec_lang['lpn_assembly_explode']='Descompunere';
$ec_lang['lpn_assembly_explode_tip']='Separă acest ansamblu în cele două noduri ale sale și pompa sa, care rămân în rețea ca elemente obișnuite.';
$ec_lang['lpn_assembly_explode_valve_tip']='Separă acest ansamblu în cele două noduri ale sale și vana sa, care rămân în rețea ca elemente obișnuite.';
$ec_lang['lpn_tool_add_virtual_tip']='Conectează două noduri printr-o conductă virtuală, care nu are lungime, volum, viteză sau pierdere de sarcină. Selectați un nod de start, apoi un nod de final.';
$ec_lang['lpn_mode_add_virtual']='Mod: Adăugare conductă virtuală. Selectați un nod de start, apoi un nod de final, pentru a le conecta printr-o conductă care nu are lungime, volum, viteză sau pierdere de sarcină. Specificați puncte în spațiu liber între ele pentru a îndoi linia, sau apăsați Escape pentru a începe din nou. Comutați la modul Selectare pentru a modifica sau muta elemente, etichete și Text.';
$ec_lang['lpn_field_virtual_tip']='O conductă virtuală are lungime, volum, timp de parcurs, viteză și pierdere de sarcină egale cu zero. Diametrul, rugozitatea, pierderea locală și lungimea de mai jos nu sunt folosite. Dacă este debifată, conducta este din nou una obișnuită.';
$ec_lang['lpn_field_virtual_length0']='Conductă virtuală (lungime = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Rânduri actualizate ({updated}). Rânduri adăugate în rețea ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Rânduri actualizate ({updated}). Rânduri adăugate în rețea ({created}). Celule nemodificate ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Rânduri în această lipire ({n}). Rânduri al căror ID este deja în tabel ({old}): Lipirea va înlocui valorile din acele rânduri. Rânduri cu ID nou ({new}): Lipirea le va adăuga la sfârșitul tabelului. Faceți clic pe Lipire pentru a face ambele. Faceți clic pe Anulare pentru a nu modifica nimic.';
$ec_lang['lpn_pane_paste_cols_past']='Coloane dincolo de sfârșitul tabelului ({n}) nu au fost lipite.';
$ec_lang['lpn_pane_paste_rows_past']='Rânduri dincolo de sfârșitul tabelului ({n}) nu au fost lipite.';
$ec_lang['lpn_field_dem_follow']='Urmărește DEM';
$ec_lang['lpn_field_dem_follow_tip']='Când este bifată, Cota terenului este actualizată din Mapbox DEM la plasarea sau mutarea nodului și la fiecare deschidere a proiectului. Tastarea unei Cote debifează Urmărește DEM.';
$ec_lang['lpn_field_tank_initvol']='Volum inițial';
$ec_lang['lpn_popup_pressure_tank']='Rezervor sub presiune {id}';
$ec_lang['lpn_guide_lib_cset_term']='Seturi de comenzi';
$ec_lang['lpn_guide_lib_cset_def']='<p>Comenzile și regulile unui proiect sunt păstrate în seturi de comenzi. Fiecare proiect pornește cu un set, primul set. În partea de sus a secțiunilor <strong>Comenzi</strong> și <strong>Reguli</strong>, rândul <strong>Set de comenzi</strong> alege setul afișat și editat. Faceți clic pe <strong>Set nou</strong> pentru un set gol sau pe <strong>Copiere set</strong> pentru o copie a setului afișat, ceea ce este modul de a face un alt regim de exploatare. <strong>Redenumire set</strong> și <strong>Ștergere set</strong> acționează asupra setului afișat. Primul set poate fi redenumit, dar nu șters.</p><p>O comandă de pornire și oprire a pompei pe care o scrie un <strong>Puț</strong> aparține rețelei, deci se aplică în fiecare set și este listată, numai pentru citire, în fiecare. Setul folosit de o rulare este setarea <strong>Set de comenzi</strong> din <strong>Setări</strong>, <strong>Hidraulică</strong>. Un scenariu o poate stabili pe a lui, ca orice setare, iar <strong>Manager de valori specifice</strong> o listează. Un scenariu care nu stabilește niciuna folosește setul scenariului de la care moștenește, iar Baza folosește primul set, dacă nu stabilește altul. Ștergerea unui set îl elimină din fiecare scenariu care îl stabilea. Un fișier .inp conține un singur set de comenzi, deci exportul scrie setul folosit de scenariul deschis, iar importul unui fișier .inp pune comenzile lui în primul set.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Conducte virtuale';
$ec_lang['lpn_guide_prop_virtual_def']='<p>O conductă virtuală are lungime, volum, timp de parcurs, viteză și pierdere de sarcină egale cu zero. O conductă este virtuală când caseta ei <strong>Conductă virtuală</strong> este bifată sau când <strong>Lungimea</strong> ei este 0. <strong>Proprietăți</strong> afișează atunci <strong>Conductă virtuală (lungime = 0)</strong>. Rezolvitorul încorporat o tratează ca pe o conexiune directă și raportează viteza ei ca 0. EPANET refuză o conductă cu lungimea 0, deci EPANET și un fișier .inp exportat primesc o conductă înlocuitoare lungă de 0,01 m, de două ori mai lată decât cea mai mare conductă obișnuită din proiect (1000 mm când nu există niciuna), cu o notă ;VIRTUAL: care o redeschide aici ca pe o conductă virtuală. EPANET simplu citește conducta înlocuitoare ca pe o conductă scurtă și lată.</p>';
$ec_lang['lpn_units_convert_q']='Convertiți datele introduse din {old} în {new}?';
$ec_lang['lpn_units_keep']='Păstrează';
$ec_lang['lpn_units_convert_note']='Convertește rescrie fiecare număr în noua unitate, rotunjit la Zecimalele indicate; gol înseamnă fără rotunjire. Păstrează lasă fiecare număr așa cum a fost tastat și îl citește în noua unitate. Anulare restabilește o conversie.';
$ec_lang['lpn_units_convert_drawn']='Lungimile conductelor, diametrele bazinelor și coeficientul peretelui rămân așa cum au fost tastate, deoarece desenul este în unitatea Lungime. Butonul Păstrează reinterpretează acele numere în noua unitate. Pentru a le converti împreună cu desenul, alegeți Fișier, Convertește ca.';
$ec_lang['lpn_units_length_stayed']='Unitatea Lungime a rămas {unit}.';
$ec_lang['lpn_field_pump_power']='Puterea pompei';
$ec_lang['lpn_units_scn_settings']='Setări cu valori specifice în scenarii';
$ec_lang['lpn_units_zero_warn']='⚠ Există valori ({n}) care ar fi convertite în 0.';
$ec_lang['lpn_morph_exploded']='Schimbarea tipului a separat {ids} în elemente obișnuite, ca Descompunere. Anulare restabilește.';
$ec_lang['lpn_assembly_exploded']='{id} a fost separat în elemente obișnuite. Anulare restabilește.';
$ec_lang['lpn_assembly_deleted']='{id} a fost șters împreună cu {parts}. Anulare restabilește.';
$ec_lang['lpn_edit_reverse']='Inversare sens';
$ec_lang['lpn_reverse_off_tip']='Selectați mai întâi o conductă, o pompă sau o vană.';
$ec_lang['lpn_reverse_none']='Selectați mai întâi cel puțin o conductă, o pompă sau o vană.';
$ec_lang['lpn_reverse_done']='Legături inversate: {n}.';
$ec_lang['lpn_reverse_cv']='Vanele de reținere permit acum curgerea în celălalt sens: {n}.';
$ec_lang['lpn_reverse_skipped']='Neinversate: {n} (parte dintr-o Pompă+, o Vană+ sau un Puț).';
$ec_lang['lpn_pick_chooser_label']='Selectați aici unul dintre elemente';
$ec_lang['lpn_paste_skip_pattern']='Nelipite: {n} (modelul nu există în acest proiect).';
$ec_lang['lpn_pgraph_which']='Care subelement se reprezintă grafic?';
$ec_lang['lpn_wtg_export_lost_scenario']='Scenariul {ids} nu este scris: {value}';
$ec_lang['lpn_wtg_export_scn_root']='este o Bază separată, iar numai scenariile copil ale Bazei sunt scrise.';
$ec_lang['lpn_wtg_export_scn_nested']='numai scenariile copil ale Bazei sunt scrise.';
$ec_lang['lpn_wtg_export_scn_switching']='pompele și comenzile lui comută în alte momente decât în Bază, iar fișierul indică numai programul de comutare al Bazei.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Elemente adăugate sau eliminate';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Numărul de cerințe sau un model de cerință';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Cota la o pompă sau o vană';
$ec_lang['lpn_wtg_export_scn_what_file']='Setările proiectului';
$ec_lang['lpn_wtg_export_scn_what_other']='Alte proprietăți';
$ec_lang['lpn_wtg_export_scn_unreadable']='rețeaua lui nu a putut fi citită.';
$ec_lang['lpn_wtg_export_scn_name']='numele lui este deja folosit de un scenariu sau de o alternativă din fișier.';
$ec_lang['lpn_wtg_export_scn_layout']='fișierul șablon nu are rânduri pe care să le copieze, deci nu există unde să fie scris.';
$ec_lang['lpn_wtg_export_scn_unsupported']='diferă de Bază prin proprietăți pe care această exportare nu le scrie: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Un scenariu este scris numai acolo unde diferă de Bază prin diametrul conductei, rugozitatea conductei, cota joncțiunii sau cerința joncțiunii.';
$ec_lang['lpn_wtg_export_scn_autolength']='modifică cota joncțiunii, iar lungimile conductelor care urmează desenul ({value}) se modifică odată cu ea. Tastați acele lungimi pentru a scrie acest scenariu.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Lungimea conductelor care urmează desenul';
$ec_lang['lpn_wtg_export_holds_children']='Conține scenariul Bază și, ca scenarii copil ale Bazei, scenariile ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Fișierul grupează aceste pompe cu noduri inexistente, deci grupul nu a fost restabilit. Celelalte noduri și pompe au fost importate ca elemente obișnuite.';
$ec_lang['lpn_inp_drop_assembly_id']='Aceste grupuri au același ID cu un alt grup, deci nu au fost restabilite. Nodurile și legăturile lor au fost importate ca elemente obișnuite.';
$ec_lang['lpn_inp_drop_assembly_kind']='Aceste grupuri fac trimitere la un element care nu este de tipul de care are nevoie grupul, de exemplu o pompă care nu este pompă sau un bazin care nu este bazin, deci nu au fost restabilite. Nodurile și legăturile lor sunt păstrate ca elemente obișnuite.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Aceste linii ;ASSEMBLY nu sunt într-o formă pe care o scrie această pagină, deci niciun grup nu a fost restabilit din ele.';
$ec_lang['lpn_inp_drop_well_tank']='Acestea sunt puțuri cu bazin dintr-un singur punct, o formă pe care această pagină nu o mai desenează. Rezervorul, vana de denivelare, pompa, teul, conducta virtuală și bazinul lor sunt păstrate ca elemente obișnuite, iar comenzile pompei ca comenzi obișnuite.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='Opțiunea Pattern a acestui fișier face trimitere la un model pe care fișierul nu îl definește. EPANET nu aplică niciun model unei cerințe care nu indică unul, deci acele cerințe sunt constante, iar această pagină procedează la fel.';
$ec_lang['lpn_settings_elev_source_follow']='Mapbox DEM, cu Urmărește DEM';
$ec_lang['lpn_follow_kept']='Mapbox DEM nu a fost citit pentru aceste noduri, care își păstrează cota: {ids}.';
$ec_lang['lpn_follow_unavailable']='Urmărește DEM necesită un proiect geografic și Mapbox DEM, care nu este disponibil aici.';
$ec_lang['lpn_follow_opened']='Cote actualizate din Mapbox DEM prin Urmărește DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Anteturi cu unități diferite: {cols}. Numerele au fost luate așa cum au fost tastate, în unitățile acestui proiect.';
$ec_lang['lpn_pane_paste_refs_unknown']='Modele care nu există în acest proiect: {ids}. Acele celule au rămas neschimbate.';
$ec_lang['lpn_settings_control_set']='Set de comenzi';
$ec_lang['lpn_settings_control_set_tip']='Comenzile și regulile pe care le rulează acest scenariu. Seturile de comenzi se creează în Biblioteci, la Comenzi.';
$ec_lang['lpn_ctlset_new']='Set nou';
$ec_lang['lpn_ctlset_new_tip']='Creați un set de comenzi gol.';
$ec_lang['lpn_ctlset_new_prompt']='Numele noului set de comenzi.';
$ec_lang['lpn_ctlset_copy']='Copiere set';
$ec_lang['lpn_ctlset_copy_tip']='Creați o copie a setului de comenzi afișat, pentru a o varia.';
$ec_lang['lpn_ctlset_copy_prompt']='Numele copiei setului de comenzi {name}.';
$ec_lang['lpn_ctlset_rename']='Redenumire set';
$ec_lang['lpn_ctlset_rename_tip']='Schimbați numele setului de comenzi afișat. Scenariile care îl folosesc urmează noul nume.';
$ec_lang['lpn_ctlset_rename_prompt']='Noul nume pentru setul de comenzi {name}.';
$ec_lang['lpn_ctlset_delete']='Ștergere set';
$ec_lang['lpn_ctlset_delete_tip']='Ștergeți setul de comenzi afișat, împreună cu comenzile și regulile lui.';
$ec_lang['lpn_ctlset_delete_first_tip']='Primul set de comenzi nu poate fi șters. Numele lui poate fi schimbat.';
$ec_lang['lpn_ctlset_delete_confirm']='Ștergeți setul de comenzi {name} și liniile de comenzi și reguli pe care le conține ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Aceste scenarii îl stabilesc și vor folosi în schimb setul pe care îl moștenesc: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Un set de comenzi are nevoie de un nume.';
$ec_lang['lpn_ctlset_name_taken']='Există deja un set de comenzi cu numele {name}.';
$ec_lang['lpn_ctlset_import']='Alte seturi de comenzi';
$ec_lang['lpn_ctlset_import_renamed']='Redenumite, deoarece acest proiect are deja un set cu același nume: {names}.';
$ec_lang['lpn_ctlset_runs_note']='Scenariul deschis folosește {name}, nu setul afișat.';
$ec_lang['lpn_ctlset_load_renamed']='Aceste seturi de comenzi aveau același nume cu un alt set, deci au fost redenumite: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Niciun set de comenzi nu se numește {name}. Setul folosit la rulare este {used}.';
$ec_lang['lpn_ctlset_import_made']='Primul set de comenzi din fișier se numește {name}. Acest proiect nu are un set cu acest nume, deci a fost importat ca set nou.';
$ec_lang['lpn_field_pump_power_kw']='Putere (kW)';
$ec_lang['lpn_field_pump_power_hp']='Putere (hp)';
$ec_lang['lpn_field_pump_power_tip']='Puterea constantă pe care pompa o transmite apei la orice debit (setarea POWER din EPANET pentru o pompă). Cai putere la unitățile de debit SUA, kilowați în rest. O pompă indică o putere sau o curbă de sarcină; introducerea uneia o șterge pe cealaltă.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Aceste pompe indică o putere care nu este un număr mai mare decât zero. EPANET refuză un astfel de fișier. Textul a fost păstrat așa cum a fost scris, iar pompele sunt refuzate la rezolvarea rețelei până când indicați o putere sau o curbă de sarcină.';
$ec_lang['lpn_diag_pump_power_invalid']='Puterea acestor pompe nu este un număr mai mare decât zero. Indicați o putere mai mare decât zero sau alegeți o curbă de sarcină:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Aceste pompe indică și o putere, și o curbă de sarcină. Ca în EPANET, a fost păstrată cea indicată ultima, iar cealaltă a fost omisă.';
$ec_lang['lpn_crit_nosupply']='Rămase fără alimentare';
$ec_lang['lpn_diag_well_no_curve']='Aceste puțuri au nevoie de o curbă de denivelare și de o curbă de sarcină a pompei. Alegeți-le pe amândouă în caseta Proprietăți a fiecărui puț:';
$ec_lang['lpn_diag_well_levels']='Aceste puțuri au nevoie de un nivel de pornire a pompei sub nivelul de oprire a pompei, ambele între adâncimea minimă și cea maximă a bazinului. Corectați-le în caseta Proprietăți a fiecărui puț:';
$ec_lang['lpn_field_well_pump_on']='Pornire pompă sub';
$ec_lang['lpn_field_well_pump_on_tip']='Adâncimea din bazin sub care pompa pornește. Lăsați-le pe ambele necompletate pentru nicio comandă automată. Puțul scrie acest nivel și nivelul de oprire a pompei ca două comenzi ale pompei, afișate în caseta Biblioteci, la Comenzi.';
$ec_lang['lpn_field_well_pump_off']='Oprire pompă peste';
$ec_lang['lpn_field_well_pump_off_tip']='Adâncimea din bazin peste care pompa se oprește. Trebuie să fie mai mare decât nivelul de pornire a pompei, iar ambele trebuie să se afle între adâncimea minimă și cea maximă a bazinului.';
$ec_lang['lpn_field_well_pt_on_tip']='Presiunea manometrică sub care pompa pornește. Este stocată ca sarcină de presiune (nivelul din bazin) într-o comandă a pompei din caseta Biblioteci, la Comenzi.';
$ec_lang['lpn_field_well_pt_off_tip']='Presiunea manometrică peste care pompa se oprește. Trebuie să fie mai mare decât presiunea de pornire a pompei.';
$ec_lang['lpn_field_well_pt_empty']='Presiune la gol';
$ec_lang['lpn_field_well_pt_empty_tip']='Presiunea manometrică a pernei de aer când bazinul nu conține apă, presiunea de preîncărcare. Lăsați necompletat pentru 2 psi sub presiunea de pornire a pompei.';
$ec_lang['lpn_field_well_pt_volume']='Volumul total al bazinului';
$ec_lang['lpn_field_well_pt_volume_tip']='Volumul total al bazinului, apă și aer împreună. Dimensiunea inițială a bazinului este de 20 de galoane (2,7 picioare cubice) sau 76 de litri (0,076 metri cubi), o dimensiune obișnuită pentru o singură locuință. Puțul scrie curba de volum a bazinului pornind de la acest volum, de la presiuni și de la legea lui Boyle, cu presiunea atmosferică luată egală cu 14,7 psi.';
$ec_lang['lpn_field_well_pt_on_head']='Sarcina de presiune de pornire a pompei';
$ec_lang['lpn_field_well_pt_off_head']='Sarcina de presiune de oprire a pompei';
$ec_lang['lpn_field_well_pt_head_tip']='Presiunea de pornire sau de oprire a pompei exprimată ca sarcină de apă. Este nivelul din bazin, care declanșează comenzile pompei.';
$ec_lang['lpn_tank_associated']='Asociat cu Puțul {id}. Modificați acolo volumul și proprietățile de comandă.';
$ec_lang['lpn_diag_demand_pattern_refused']='Aceste joncțiuni fac trimitere la un model de cerință care nu există. Alegeți un model care se află în Biblioteci sau ștergeți modelul, în caseta Proprietăți a fiecăreia:';
