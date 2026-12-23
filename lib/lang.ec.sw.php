<?php

// Kiswahili — All missing text declarations will fall back to English.

$ec_lang['u_depthFrac']='sehemu';
$ec_lang['u_depthPercent']='%';
$ec_lang['u_ft2']='ft^2';
$ec_lang['u_ft3ps']='cfs';
$ec_lang['u_ft']='ft';
$ec_lang['u_fth2o']='ft H2O';
$ec_lang['u_ftps']='ft/sek';
$ec_lang['u_gpm']='gpm';
$ec_lang['u_gradePercent']='% kupanda/mlalo';
$ec_lang['u_grade']='kupanda/mlalo';
$ec_lang['u_in2']='in^2';
$ec_lang['u_inh2o']='in H2O';
$ec_lang['u_in']='in';
$ec_lang['u_knpcm2']='kN/cm^2';
$ec_lang['u_knpm2']='kN/m^2';
$ec_lang['u_kpa']='kPa';
$ec_lang['u_lps']='L/sek';
$ec_lang['u_m2']='m^2';
$ec_lang['u_m3ps']='m^3/sek';
$ec_lang['u_mgd']='MGD';
$ec_lang['u_imgd']='IMGD';
$ec_lang['u_afd']='ac-ft/d';
$ec_lang['u_lpm']='L/min';
$ec_lang['u_cmh']='m^3/h';
$ec_lang['u_cmd']='m^3/d';
$ec_lang['u_mh2o']='m H2O';
$ec_lang['u_mld']='ML/siku';
$ec_lang['u_m']='m';
$ec_lang['u_mm2']='mm^2';
$ec_lang['u_mmh2o']='mm H2O';
$ec_lang['u_mm']='mm';
$ec_lang['u_mps']='m/sek';
$ec_lang['u_npm2']='N/m^2';
$ec_lang['u_pa']='Pa';
$ec_lang['u_psf']='psf';
$ec_lang['u_psi']='psi';
$ec_lang['u_bar']='bar';
$ec_lang['u_kgfcm2']='kgf/cm^2';
$ec_lang['u_s']='sek';
$ec_lang['u_hr']='saa';
$ec_lang['u_day']='siku';
$ec_lang['u_lph']='L/hr';
$ec_lang['u_gph']='gal/hr';
$ec_lang['u_mmph']='mm/hr';
$ec_lang['u_inph']='in/hr';
$ec_lang['u_acft']='ekari-futi';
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
$ec_lang['menu_brand']='Vikokotoo vya HawsEDC';
$ec_lang['menu_main_hydraulics']='Haidroliki';
$ec_lang['menu_help']='Msaada';
$ec_lang['menu_libre']='Programu Huria';
$ec_lang['template_welcome']='Acha wasiwasi wako mlangoni; hapa upendo unasemwa. Huharibu kila kitu. Furahia <a target="_blank" href="https://hawsedc.com/download.php">zana za bure za HawsEDC AutoCAD</a> pia.';
$ec_lang['template_feedback']='Je, unaweza kupendekeza maneno bora zaidi ya ukurasa huu, au kitu kingine chochote? Unataka kusaidia, au kujifunza kutengeneza vikokotoo kama hivi? Tafadhali wasiliana nami.';
$ec_lang['template_printable_title']='Kichwa cha Kuchapishwa';
$ec_lang['template_printable_subtitle']='Kichwa Kidogo cha Kuchapishwa';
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
$ec_lang['consent_body']='Je, tunaweza kuhifadhi msimbo nasibu katika kivinjari hiki ili tusikuhesabu tena? Msimbo huundwa papo hapo, hauelezi chochote kukuhusu wewe wala kifaa chako, na hauhifadhi chochote unachoandika.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_time_run_tip']='Tatua mtandao huu kwa kila hatua ya wakati wa haidroliki, kutoka mwanzo wa uendeshaji hadi mwisho wake.';
$ec_lang['consent_accept']='Kubali hili';
$ec_lang['consent_accept_all']='Kubali siku zote';
$ec_lang['consent_decline']='Kataa siku zote';
$ec_lang['consent_current_granted']='Ulikubali hili. Kivinjari hiki kinahifadhi msimbo nasibu ili tuweze kukihesabu.';
$ec_lang['consent_current_denied']='Ulikataa hili. Hatuhifadhi chochote cha kupunguza urekodiaji kwa kivinjari hiki.';
$ec_lang['consent_region_label']='Chaguo lako kuhusu msimbo wa kuhesabu.';
$ec_lang['consent_settings_link']='Mipangilio ya Cookie';
$ec_lang['privacy_link']='Taarifa ya Faragha';
$ec_lang['terms_link']='Masharti ya Matumizi';
$ec_lang['index_main_title']='Vikokotoo vya Uhandisi Bure Mtandaoni';
$ec_lang['index_meta_desc_plain']='Vikokotoo bure vya uhandisi wa majimaji kwa ajili ya mabomba, mifereji, vizingiti vya maji na umwagiliaji. Hufanya kazi kwenye kivinjari chako, hufanya kazi bila mtandao, na vinapatikana katika lugha 27.';
$ec_lang['calc_set_units']='Weka vitengo:';
$ec_lang['calc_set_units_tip']='Huweka kitengo cha kila sehemu kwa wakati mmoja. Haiharibu: namba ulizoandika zinabaki kama zilivyo, na kila moja sasa inasomwa kwa kitengo kipya. 6 inabaki 6, lakini sasa inamaanisha inchi 6 badala ya milimita 6.';
$ec_lang['calc_units_us']='US';
$ec_lang['calc_units_si']='SI';
$ec_lang['calc_defaults']='Rejesha chaguo-msingi';
$ec_lang['calc_defaults_confirm']='Weka upya kikokotoo hadi thamani za awali za chaguo-msingi?';
$ec_lang['points_data_note']='(au Nakili/Bandika ukitumia eneo la data)';
$ec_lang['points_data_heading']='Data za kikokotoo<br />(tumia Nakili kuona umbizo)';
$ec_lang['points_data_points_heading']='Data ya nukta<br />(tumia Nakili kuona umbizo)';
$ec_lang['points_data_copy']='Nakili';
$ec_lang['points_data_paste']='Bandika';
$ec_lang['points_data_msg_line']='Hakuna kilichobandikwa. Mstari {n} haukuweza kusomwa kama stesheni na mwinuko.';
$ec_lang['points_data_msg_none']='Hakuna kilichobandikwa. Hakuna jozi za stesheni na mwinuko zilizopatikana.';
$ec_lang['calc_inputs']='Maingizo';
$ec_lang['calc_results']='Matokeo';
$ec_lang['view_hide_line']='Ficha mstari huu';
$ec_lang['view_printable']='Toleo la kuchapishwa (pakia upya ili kurejesha)';
$ec_lang['ec_name_label']='Hifadhi hesabu hii:';
$ec_lang['ec_name_placeholder']='Jina';
$ec_lang['ec_name_tip']='Huhifadhi maingizo haya kwenye URL kwa ajili ya kuweka alama, kurejea historia, na kushiriki';
$ec_lang['calc_copy_link']='Nakili kiungo';
$ec_lang['ec_related_calcs']='Vikokotoo vinavyohusiana:';
$ec_lang['calc_copy_link_done']='Imenakiliwa!';
// Darcy-Weisbach. See mphl_ for missing text.
$ec_lang['dw_main_menu']='Upotevu wa Kimo cha Bomba la Darcy-Weisbach';
$ec_lang['dw_main_title']='Kikokotoo cha Bure Mtandaoni cha Upotevu wa Kimo cha Bomba la Darcy-Weisbach';
$ec_lang['dw_main_desc']='Upotevu wa Kimo cha Bomba la Darcy-Weisbach kwa Kipenyo, Usuguo, na Mtiririko Uliowekwa';
$ec_lang['dw_roughness']='e';
$ec_lang['dw_roughness_tip']='Kina kamili cha usuguo, e, wa ukuta wa bomba. Thamani za kawaida: chuma (kipya) 0.046 mm, chuma (kilichotumika) 0.15 mm, HDPE 0.003 mm, PVC/uPVC 0.0015 mm, zege 0.3–3 mm.';
$ec_lang['dw_kinematic_viscosity']='<span class="ec-help" title="1×10⁻⁶ m²/s kwa maji safi kwenye 20°C">Mnato wa kinematiki, ν <span class="ec-tip">?</span></span>';
$ec_lang['dw_kinematic_viscosity_short']='Mnato wa kinematiki, ν';
$ec_lang['dw_kinematic_viscosity_tip']='1×10⁻⁶ m²/s kwa maji safi kwenye 20°C';
$ec_lang['dw_reynolds_number']='Nambari ya Reynolds, Re';
$ec_lang['dw_flow_regime']='Utaratibu wa mtiririko';
$ec_lang['dw_regime_laminar']='tulivu';
$ec_lang['dw_regime_transitional']='mpito';
$ec_lang['dw_regime_turbulent']='msukosuko';
$ec_lang['dw_friction_factor_method']='Njia ya kipengele cha msuguano';
$ec_lang['dw_friction_factor']='Kipengele cha msuguano, f';
// Hazen-Williams. See mphl_ for missing text.
$ec_lang['hw_main_menu']='Upotevu wa Kimo cha Bomba la Hazen-Williams';
$ec_lang['hw_main_title']='Kikokotoo cha Bure Mtandaoni cha Upotevu wa Kimo cha Bomba la Hazen-Williams';
$ec_lang['hw_main_desc']='Upotevu wa Kimo cha Bomba la Hazen-Williams kwa Kipenyo, Usuguo, na Mtiririko Uliowekwa';
$ec_lang['hw_hgl_1']='HGL ya Chini ya Mkondo';
$ec_lang['hw_hgl_2']='HGL ya Juu ya Mkondo';
$ec_lang['hw_elev_up']='Mwinuko wa juu ya mkondo';
$ec_lang['hw_pressure_up']='Shinikizo la juu ya mkondo';
$ec_lang['hw_elev_down']='Mwinuko wa chini ya mkondo';
$ec_lang['hw_pressure_down']='Shinikizo la chini ya mkondo';
$ec_lang['hw_pressure_check']='Ukaguzi wa shinikizo';
$ec_lang['hw_pressure_ok_short']='Shinikizo chanya';
$ec_lang['hw_pressure_neg_short']='Shinikizo hasi';
$ec_lang['hw_pressure_neg']='Shinikizo la chini ya mkondo liko chini ya sifuri. HGL inashuka chini ya bomba, hivyo bomba halitatiririsha likiwa limejaa, na matokeo haya huenda yasiwe sahihi.';
$ec_lang['hw_roughness']='Mgawo wa Hazen-Williams, C';
$ec_lang['hw_note_1']='<dl><dt>Kikokotoo hiki hakiigi mwinuko wa bomba kati ya ncha mbili.</dt><dd>Hutumia tu miinuko ya juu na chini ya mkondo unayoingiza. Ikiwa ardhi inapanda juu zaidi ya ncha yoyote mahali fulani katikati, shinikizo katika sehemu hiyo ya juu kabisa ni ndogo kuliko shinikizo lolote lililoripotiwa hapa. Endesha kikokotoo tena kwa urefu kutoka ncha ya juu ya mkondo hadi sehemu ya juu kabisa ili kuikagua.</dd><dd>Pale HGL inaposhuka chini ya bomba, maji huwa chini ya shinikizo hasi. Hewa hutoka kwenye myeyusho, bomba lenye kuta nyembamba linaweza kubonyea, na maji machafu ya ardhini yanaweza kuvutwa ndani kupitia viungio. Weka bomba chini ya shinikizo chanya kila mahali, na fikiria kuweka vali ya hewa kwenye kila sehemu ya juu kabisa.</dd><dt>Shinikizo la juu ya mkondo ni hali ya mpaka unayoitoa wewe mwenyewe.</dt><dd>Lisome kutoka kwa kipimo (gauge), kutoka kwa kiwango cha maji cha tangi (kimo cha maji juu ya bomba), au kutoka kwa mkondo wa pampu (pump curve). Pampu hutoa shinikizo dogo zaidi kadiri mtiririko unavyoongezeka, hivyo tumia sehemu ya mkondo huo inayolingana na mtiririko ulioingizwa hapo juu.</dd><dt>Jumlisha mgawo wa upotevu mdogo (wa ndani) K mwenyewe.</dt><dd>Jumlisha thamani za K za kila vali, kigeuzo, tee, mita, na muingilio kwenye mstari, kisha ingiza jumla hiyo. Fuata kiungo kwenye ingizo hilo kupata thamani za kawaida. Katika bomba kuu refu la usafirishaji, upotevu huu ni mdogo ukilinganisha na msuguano, lakini katika mabomba mafupi ya kituo unaweza kuwa sehemu kubwa ya upotevu.</dd></dl>';
// Manning Irregular
$ec_lang['mi_menu']='Mfereji wa Mkato Usio wa Kawaida wa Manning';
$ec_lang['mi_main_title']='Kikokotoo cha Bure Mtandaoni cha Mfereji wa Mkato Usio wa Kawaida wa Manning';
$ec_lang['mi_main_desc']='Kikokotoo cha Mtiririko Sawia wa Mfereji wa Mkato Usio wa Kawaida wa Manning';
$ec_lang['mi_waterSurfaceElevation']='Kiwango cha uso wa maji';
$ec_lang['mi_q_617']='<span class="ec-help" title="Mtiririko mchanganyiko, Q, ukitumia n mchanganyiko kwa kila eneo kulingana na Chow 6-17, kasi sawa">Q <span class="ec-tip">?</span></span>';
$ec_lang['mi_xSecPoints']='Nukta za mkato mtambuka';
$ec_lang['mi_groupPoint']='Nukta';
$ec_lang['mi_groupSegment']='Sehemu';
$ec_lang['mi_groupRegion']='Eneo';
$ec_lang['mi_station']='Stn';
$ec_lang['mi_elevation']='Mwinuko';
$ec_lang['mi_n']='n kwa<br />sehemu';
$ec_lang['mi_is_bank']='R<sub>h</sub>, Q<br />mpaka wa<br />eneo<br />(Ukingo)';
$ec_lang['mi_tau']='Msongo<br />wa chini<br />τ';
$ec_lang['mi_t']='T';
$ec_lang['mi_pw']='P<sub>w</sub>';
$ec_lang['mi_a']='A';
$ec_lang['mi_rh']='R<sub>h</sub>';
$ec_lang['mi_n617']='n<br />mchanganyiko';
$ec_lang['mi_v617']='v';
$ec_lang['mi_fr617']='Fr';
$ec_lang['mi_hv617']='h<sub>v</sub>';
$ec_lang['mi_q617']='Q';
$ec_lang['mi_notes_1_term']='n mchanganyiko';
$ec_lang['mi_notes_1_def']='Kikokotoo hiki kinafuata Mwongozo wa Marejeleo wa HEC-RAS katika kuhesabu n mchanganyiko wa eneo ukitumia Chow 1959, ukurasa 136, mlinganyo 6-17 (si 6-18).';


$ec_lang['mi_notes_2_term']='Kifuniko cha mawe';
$ec_lang['mi_notes_2_def']='Tumia Kikokotoo cha Mfereji wa Trapezoidi wa Manning kubuni kifuniko cha mawe. Kikokotoo hiki kinafaa zaidi kwa sehemu za asili.';
// Manning Pipe Flow
$ec_lang['mpf_main_menu']='Mtiririko wa Bomba la Manning';
$ec_lang['mpf_main_title']='Kikokotoo cha Bure Mtandaoni cha Mtiririko wa Bomba la Manning';
$ec_lang['mpf_main_desc']='Mtiririko Sawia wa Bomba la Fomula ya Manning kwa Mteremko na Kina Kilichowekwa';
$ec_lang['mpf_pipe_diameter']='Kipenyo cha bomba, d<sub>0</sub>';
$ec_lang['mpf_manningRoughness']='Mgawo wa usuguo wa Manning, n';
$ec_lang['mpf_friction_slope']='<a target="_blank" href="../frictionslope.php">Mteremko wa msuguano, S<sub>f</sub></a><span class="ec-help" title="Labda sawa na mteremko wa bomba. Fuata kiungo kwa maelezo (kwa Kiingereza pekee)."><span class="ec-tip">?</span></span>';
$ec_lang['mpf_depth_ratio']='Uwiano wa kina cha mtiririko, y/d<sub>0</sub>';
$ec_lang['mpf_flow']='Mtiririko, Q';
$ec_lang['mpf_flow_tip']='Mtiririko na kina vinahesabiwa kwa bomba refu bila kikomo. Kupata mtiririko huu ndani ya bomba huenda kukahitaji kina cha juu zaidi cha maji juu ya mlango. Angalia Maelezo hapa chini kwa maelezo zaidi na video ya mafunzo.';
$ec_lang['mpf_velocity']='Kasi, v';
$ec_lang['mpf_velocity_head']='<span class="ec-help" title="Nishati ya kinetiki ikiwa kimo cha safu ya maji, v²/2g">Kimo cha kasi, h<sub>v</sub> <span class="ec-tip">?</span></span>';
$ec_lang['mpf_flow_area']='Eneo la mtiririko, A';
$ec_lang['mpf_pipe_area']='Eneo la bomba, A<sub>0</sub>';
$ec_lang['mpf_area_ratio']='Uwiano wa eneo, A/A<sub>0</sub>';
$ec_lang['mpf_wetted_perimeter']='Mzingo ulioloweshwa, P<sub>w</sub>';
$ec_lang['mpf_hydraulic_radius']='Radiasi ya kihaidroliki, R<sub>h</sub>';
$ec_lang['mpf_top_width']='Upana wa juu, T';
$ec_lang['mpf_froude_number']='Nambari ya Froude, Fr';
$ec_lang['mpf_shear_stress']='Msongo wastani wa mkato, τ';
$ec_lang['mpf_full_flow']='Mtiririko kamili, Q<sub>0</sub>';
$ec_lang['mpf_full_flow_ratio']='Uwiano wa mtiririko kamili, Q/Q<sub>0</sub>';
$ec_lang['mpf_note_1']='<dl><dt>Huu ni mtiririko na kina ndani ya bomba la <em>urefu usio na kikomo</em>.</dt><dd>Kuingiza mtiririko kwenye bomba kunaweza kuhitaji kina cha maji juu ya mlango kinachozidi zaidi. Ongeza angalau mara 1.5 ya kimo cha kasi ili kupata kina hicho, au <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">tazama mafunzo yangu ya dakika 2</a> kwa mahesabu ya kawaida ya maji ya juu ya mkondo ya bomba la kupita ukitumia <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, programu huru ya bomba la kupita kutoka Utawala wa Shirikisho wa Barabara Kuu wa Marekani.</dd>';
$ec_lang['mpf_sewer_ref']='<dl><dt>Unabuni mfereji wa maji taka?</dt><dd>Angalia <a target="_blank" href="/sewslope.php">majedwali ya mteremko wa chini kabisa wa mfereji wa maji taka</a> kwa bomba la inchi 4 hadi 96 (mm 100 hadi 2400), yaliyotolewa katika m/m, mm/m na asilimia, na utafiti wa <a target="_blank" href="/peakfact.php">vigezo vya kilele kwa mtiririko mdogo sana</a>. Nyaraka zote mbili ni za marejeleo kwa Kiingereza pekee.</dd></dl>';
$ec_lang['mpf_solver_enter_positive_q']='Weka Q lengwa chanya.';
$ec_lang['mpf_solver_no_solution']='Hakuna suluhisho: Q inazidi uwezo wa bomba katika y/d0 = 93.8% (Qmax = {qmax} katika vitengo vilivyochaguliwa).';
$ec_lang['mpf_solve_btn']='Suluhisha';
$ec_lang['mpf_solve_for_flow']='kwa mtiririko, Q =';
// Manning Pipe Head Loss. See mpf_ for missing text.
$ec_lang['mphl_main_menu']='Upotevu wa Kimo cha Bomba la Manning';
$ec_lang['mphl_main_title']='Kikokotoo cha Bure Mtandaoni cha Upotevu wa Kimo cha Bomba la Manning';
$ec_lang['mphl_main_desc']='Upotevu wa Kimo wa Fomula ya Manning kwa Mtiririko Kamili Uliowekwa';
$ec_lang['mphl_pipe_length']='Urefu, L';
$ec_lang['mphl_area']='Eneo, A';
$ec_lang['mphl_total_junction_k']='Mgawo wa upotevu wa ndani, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_short']='Mgawo wa upotevu, k<sub>m</sub>';
$ec_lang['mphl_total_junction_k_tip']='Mgawo wa upotevu wa ndani (usiotokana na msuguano), km. Upotevu huu hutokea kwenye viungio vya mabomba, maingilio, matokeo, mapinde, na vali — neno "ndani" ni la kawaida katika matumizi lakini linaweza kupotosha; katika mstari mfupi wa bomba upotevu huu unaweza kulingana na au kuzidi upotevu wa msuguano. Thamani za kawaida za k: maingilio yenye ukingo mkali 0.5, kila pinde la 45° 0.2–0.3, vali ya lango (ikiwa wazi kabisa) 0.1, vali ya kipepeo 0.2, mtoko (kuelekea hifadhi ya maji au hewani) 1.0. Jumlisha viungio vyote kupata jumla ya km. Thamani chaguo-msingi ya 2.0 inadhania maingilio moja, mtoko mmoja, na mapinde mawili ya 45°.';
$ec_lang['mphl_friction_slope']='Mteremko wa msuguano';
$ec_lang['mphl_friction_loss']='Upotevu wa msuguano, h<sub>f</sub>';
$ec_lang['mphl_junction_loss']='Upotevu wa ndani, h<sub>m</sub>';
$ec_lang['mphl_total_loss']='Upotevu jumla, h<sub>L</sub>';
$ec_lang['mphl_egl_1']='EGL ya Chini ya Mkondo';
$ec_lang['mphl_egl_2']='EGL ya Juu ya Mkondo';
$ec_lang['mphl_hgl_egl_tip']='Jibu hili huenda lisiwe sahihi pale bomba linapoinuka juu ya mstari wa kimo cha maji.';
$ec_lang['mphl_note_1']='<dl><dt>Kikokotoo hiki hakizingatii mwinuko wa bomba kati ya ncha zake mbili.</dt><dd>Ikiwa HGL inashuka chini ya sehemu ya juu ya bomba popote, hesabu hii huenda isiwe sahihi.</dd><dt>Kwa hali ya mlango wazi (bomba la kupita), ni lazima kukagua hali za udhibiti wa mlango.</dt><dd>1. HGL ya juu ya mkondo lazima iwe juu ya kiwango cha mtiririko wa kina cha kawaida cha juu ya mkondo (na juu ya bomba!).</dd><dd>2. Maji ya juu ya mkondo ya bomba la kupita yanawakilishwa vizuri zaidi na EGL ya juu ya mkondo kuliko HGL ya juu ya mkondo.</dd><dd>3. Tazama <a target="_blank" href="https://www.youtube.com/watch?v=0O1Ezk8SVxU">mafunzo yangu ya dakika 2</a> kwa mahesabu rahisi ya kawaida ya maji ya juu ya mkondo ya bomba la kupita ukitumia <a target="_blank" href="https://www.fhwa.dot.gov/engineering/hydraulics/software/hy8/">HY-8</a>, programu huru ya bomba la kupita kutoka Utawala wa Shirikisho wa Barabara Kuu wa Marekani.</dd><dd>4. Ukurasa huu hutatua hali ya udhibiti wa mlango wa kutokea pekee: bomba linalotiririsha likiwa limejaa, ambapo hali za chini ya mkondo ndizo huamua kimo. Ubunifu wa bomba la kupita ni kazi ya kuamua kama udhibiti wa mlango wa kuingia au mlango wa kutokea ndio unaotawala, hivyo tumia HY-8 wakati wowote ambapo lolote kati ya hayo linaweza kutokea.</dd></dl>';
// Manning Trapezoid. See mpf_ for missing text.
$ec_lang['mtc_menu']='Mfereji wa Trapezoidi wa Manning';
$ec_lang['mtc_main_title']='Kikokotoo cha Bure Mtandaoni cha Mfereji wa Trapezoidi wa Fomula ya Manning';
$ec_lang['mtc_main_desc']='Mtiririko Sawia wa Mfereji wa Trapezoidi wa Fomula ya Manning kwa Mteremko na Kina Vilivyowekwa';
$ec_lang['mtc_bottom_width']='Upana wa chini, b';
$ec_lang['mtc_side_slope_1']='Mteremko wa upande 1, z<sub>1</sub> (usawa/wima)';
$ec_lang['mtc_side_slope_2']='Mteremko wa upande 2, z<sub>2</sub> (usawa/wima)';
$ec_lang['mtc_channel_slope']='Mteremko wa mfereji, S';
$ec_lang['mtc_flow_depth']='Kina cha mtiririko, y';
$ec_lang['mtc_bend_angle']='<a target="_blank" href="riprap-bend-angle.png">Pembe ya Kona, β</a><span class="ec-help" title="Kwa kupanga ukubwa wa mawe ya kinga. Fuata kiungo kwa mchoro."><span class="ec-tip">?</span></span>';
$ec_lang['mtc_sgrock']='<span class="ec-help" title="Uzito unaohusiana na maji. Kwa kawaida ≈ 2.65 kwa jiwe lililopondwa.">Uzito maalum wa jiwe, sg <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_in']='Ukubwa wa jiwe la kubuni, D<sub>50</sub>';
$ec_lang['mtc_n_strickler']='n kwa ukubwa wa jiwe la kubuni (njia ya Strickler)';
// Edited by TGH 2026-09-07
$ec_lang['mtc_n_blodgett']='n kwa ukubwa wa jiwe la kubuni (njia ya Blodgett)';
$ec_lang['mtc_n_bathurst']='n kwa ukubwa wa jiwe la kubuni (njia ya Bathurst)';
$ec_lang['mtc_n_pi']='n kwa ukubwa wa jiwe la kubuni (P&I, njia ya Phillips & Ingersoll)';
$ec_lang['mtc_blodgett_v_bathurst']='Blodgett dhidi ya Bathurst';
$ec_lang['mtc_pi_range_check']='Ukaguzi wa wigo wa P&I';
$ec_lang['mtc_pi_ok']='d50 iko ndani ya wigo wa P&I';
$ec_lang['mtc_pi_ok_tip']='futi 0.28–0.36 (Phillips & Ingersoll, 1998)';
$ec_lang['mtc_not_applicable']='Haihusiki';
$ec_lang['mtc_pi_out_of_range']='Nje ya wigo';
$ec_lang['mtc_pi_tip']='Unakadiria nje ya wigo wa data ya futi 0.28–0.36 uliotumika kutengeneza mlinganyo huu — chukulia kama ukaguzi wa haraka, si msingi wa kubuni';
$ec_lang['mtc_d50_bottom']='<span class="ec-help" title="Kulingana na Isbash (1936) na Maricopa County, Arizona, US.">Ukubwa wa jiwe la pembe unaohitajika chini, D<sub>50</sub> (Isbash na MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z1']='<span class="ec-help" title="Kulingana na Isbash (1936) na Maricopa County, Arizona, US.">Ukubwa wa jiwe la pembe unaohitajika kwa mteremko wa upande 1, D<sub>50</sub> (Isbash na MC) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_z2']='<span class="ec-help" title="Kulingana na Isbash (1936) na Maricopa County, Arizona, US.">Ukubwa wa jiwe la pembe unaohitajika kwa mteremko wa upande 2, D<sub>50</sub> (Isbash na MC) <span class="ec-tip">?</span></span>';
// Edited by TGH 2026-09-07
$ec_lang['mtc_d50_mra']='<span class="ec-help" title="Kulingana na Maynord, Ruff, na Abt (1989). Kwenye kona, jiwe hupimwa kwa kasi ya kona ya 4/3 ya wastani, kulingana na California Division of Highways (1970); thamani ya awali ya Maynord ya 1.5 hutumika kwa mikondo ya asili.">Ukubwa wa jiwe la pembe unaohitajika, D<sub>50</sub> (Maynord, Ruff, na Abt 1989) <span class="ec-tip">?</span></span>';
$ec_lang['mtc_d50_searcy']='Ukubwa wa jiwe la pembe unaohitajika, D<sub>50</sub> (Searcy 1967)';
$ec_lang['mtc_vel_ok']='Kasi inakubalika kwa makadirio ya mtiririko sawia.';
$ec_lang['mtc_vel_low']='Kasi ya chini — hatari ya mashapo.';
$ec_lang['mtc_vel_high']='Kasi ni ya juu na huenda isiwe halisi; kagua mmomonyoko wa kifuniko cha mfereji, kina cha ziada kwenye mapinda, na upotevu wa nishati kwenye mapanuko au vizuizi.';
$ec_lang['mtc_iteration_tip']='Chagua chaguo la usuguo (B/B kwa Blodgett–Bathurst inapendekezwa) na chaguo la ukubwa wa jiwe (Isbash inapendekezwa) ili kurudia hesabu kiotomatiki hadi kufikia ukubwa sawa wa jiwe kwa mtiririko unaolengwa. Angalia Maelezo hapa chini kwa mbinu kamili. Ili kuruka marudio, ingiza thamani yako ya usuguo (fuata kiungo kwa mwongozo) na upuuze ukubwa wa jiwe.';
$ec_lang['mtc_note_1']='<dl><dt>Marudio ya kiotomatiki ya ubunifu wa ukubwa wa jiwe na usuguo</dt><dd>Chagua chaguo la usuguo (B/B kwa Blodgett–Bathurst inapendekezwa) na chaguo la ukubwa wa jiwe la kubuni (Isbash inapendekezwa). Rekebisha kina na kipengele cha usalama cha ukubwa wa jiwe ili kufikia mtiririko unaolengwa kwa ukubwa sawa wa jiwe. Kila unapobadilisha thamani ya ingizo, kikokotoo hurudia hatua hizi: 1. Usuguo hukokotolewa kutoka ukubwa wa jiwe la kubuni. 2. Thamani ya usuguo kutoka kwenye njia uliyochagua hunakiliwa kwenye ingizo la usuguo. 3. Mtiririko wa mfereji na ukubwa wa jiwe unaohitajika hukokotolewa. 4. Ukubwa wa jiwe la kubuni hurekebishwa. 5. Hatua hurudiwa hadi hitilafu katika ukubwa wa jiwe la kubuni iwe ndogo sana.</dd><dt>Kikokotoo cha msingi (bila marudio)</dt><dd>Ingiza thamani ya usuguo unayotaka. Puuza eneo la ingizo la ukubwa wa jiwe la kubuni.</dd></dl>';
$ec_lang['mtc_note_2_term']='Ukaguzi wa kasi';
$ec_lang['mtc_note_2_def']='Kasi ya juu inaonyesha kulikuwa na anguko kubwa la mwinuko lililosababisha nishati mahususi ya juu namna hiyo. Nishati hiyo inaweza kupotea haraka kwenye mapanuko, mapinda, au vizuizi. Thibitisha kwamba hii inafaa kwa eneo husika.';
$ec_lang['mtc_solver_no_solution']='Hakuna suluhisho lililopatikana kwa Q iliyotolewa na ingizo hizi za mfereji.';
// Weir Flow Simple
$ec_lang['ws_main_menu']='Mtiririko wa Kizingiti cha Maji Rahisi';
$ec_lang['ws_main_title']='Kikokotoo cha Bure Mtandaoni Rahisi cha Mtiririko wa Kizingiti cha Maji Chenye Ukingo Mpana';
$ec_lang['ws_main_desc']='Kikokotoo Rahisi cha Mtiririko wa Kizingiti cha Maji Chenye Ukingo Mpana';
$ec_lang['ws_weirLength']='Urefu wa kizingiti cha maji, L';
$ec_lang['ws_headWaterHeight']='<span class="ec-help" title="Nishati kwa kila kitengo cha uzito wa maji — kimo cha safu ya maji, si shinikizo.">Kimo, h <span class="ec-tip">?</span></span>';
$ec_lang['ws_weirCoefficient']='Mgawo wa kizingiti cha maji, C<sub>w</sub>';
$ec_lang['ws_notes_heading']='Maelezo';
$ec_lang['ws_notes_we_term']='Mlinganyo wa Kizingiti cha Maji';
// Weir Flow Irregular. See ws_ for missing text.
$ec_lang['wi_menu']='Mtiririko wa Kizingiti cha Maji — Wasifu Usio wa Kawaida';
$ec_lang['wi_main_title']='Kikokotoo cha Bure Mtandaoni cha Mtiririko wa Kizingiti cha Maji wenye Sehemu Nyingi, Kina Kinachobadilika, na Wasifu Usio wa Kawaida';
$ec_lang['wi_main_desc']='Kikokotoo cha Mtiririko wa Kizingiti cha Maji chenye Wasifu Usio wa Kawaida';
$ec_lang['wi_weirPoints']='Vituo vya kizingiti cha maji';
$ec_lang['wi_pondingHeight']='Urefu wa Kutuama kwa Maji';
$ec_lang['wi_incrementalFlow']='Mtiririko wa Ziada';
$ec_lang['wi_cumulativeFlow']='Mtiririko Jumla';
$ec_lang['wi_notes_we_def']='q = kama (urefu = 0) basi 0 vinginevyo kama (mteremko=0) basi cw*urefu*d<sub>0</sub><sup>1.5</sup> vinginevyo cw/(2.5*mteremko) * (d<sub>0</sub><sup>2.5</sup> - d<sub>1</sub><sup>2.5</sup>) ambapo d<sub>1</sub> na d<sub>0</sub> daima ni chanya au sifuri';
// Orifice Flow
$ec_lang['or_main_menu']='Mtiririko wa Tundu';
$ec_lang['or_main_title']='Kikokotoo cha Bure Mtandaoni cha Mtiririko wa Tundu';
$ec_lang['or_main_desc']='Mtiririko wa Tundu — Huru au Uliozama';
$ec_lang['or_shape_circular']='Duara';
$ec_lang['or_shape_rectangular']='Mstatili';
$ec_lang['or_diameter']='<span class="ec-help" title="Kipenyo kwa duara; urefu kwa mstatili">Kipenyo au urefu, D <span class="ec-tip">?</span></span>';
$ec_lang['or_width']='<span class="ec-help" title="Ufunguzi wa mstatili tu">Upana, W <span class="ec-tip">?</span></span>';
$ec_lang['or_invert']='<span class="ec-help" title="Chini ya ufunguzi">Kiwango cha chini <span class="ec-tip">?</span></span>';
$ec_lang['or_hwe']='Kiwango cha maji juu';
$ec_lang['or_twe']='Kiwango cha maji chini';
$ec_lang['or_cd']='Mgawo wa kutoka, C<sub>d</sub>';
$ec_lang['or_centroid_elev']='Kiwango cha katikati';
$ec_lang['or_head']='<span class="ec-help" title="Nishati kwa kila kitengo cha uzito wa maji — kimo cha safu ya maji, si shinikizo.">Kimo cha ufanisi, h <span class="ec-tip">?</span></span>';
$ec_lang['or_area']='Eneo la ufunguzi, A';
$ec_lang['or_regime']='Ukaguzi wa utaratibu wa tundu';
$ec_lang['or_regime_valid']='Kutoka huru';
$ec_lang['or_regime_submerged']='Tundu lililozama';
$ec_lang['or_regime_submerged_tip']='TWE juu ya katikati — utaratibu wa tundu bado ni halali';
$ec_lang['or_regime_warn']='Nje ya utaratibu wa tundu';
$ec_lang['or_regime_warn_tip']='Maji ya juu yako chini ya kilele (sehemu ya juu ya ndani) ya ufunguzi.';
$ec_lang['or_regime_twe_above_hwe']='Angalia maingizo';
$ec_lang['or_regime_twe_above_hwe_tip']='Maji ya chini (TWE) juu ya maji ya juu (HWE)';
$ec_lang['or_notes_1_term']='Mlinganyo wa Tundu';
$ec_lang['or_notes_1_def']='Q = C<sub>d</sub> × A × √(2gh). Kwa kutoka huru: h = HWE − katikati. Kwa mtiririko uliozama (TWE juu ya kiwango cha chini): h = HWE − TWE.';
$ec_lang['or_notes_2_term']='Utaratibu wa Tundu';
$ec_lang['or_notes_2_def']='Mlinganyo wa mtiririko wa tundu unatumika wakati uso wa maji ya juu uko juu ya kilele (juu) ya ufunguzi. Wakati maji ya juu yako chini ya kilele, tumia mlinganyo wa kizingiti cha maji badala yake.';
$ec_lang['or_notes_3_term']='Mgawo wa Kutoka';
$ec_lang['or_notes_3_def']='C<sub>d</sub> inaanzia takriban 0.60–0.65 kwa matundu yenye makingo makali. Matundu yenye makingo ya mviringo au yanayoingia hutumia thamani tofauti. Tazama <a target="_blank" href="https://www.engineeringtoolbox.com/orifice-nozzle-venturi-d_590.html">Engineering Toolbox</a> au Mwongozo wa Marejeleo wa HEC-RAS Hydraulic kwa mwongozo.';
$ec_lang['or_notes_4_term']='Kuzama';
$ec_lang['or_notes_4_def']='Wakati TWE iko juu ya kiwango cha chini cha ufunguzi, kikokotoo hiki kinatumia kiotomatiki mlinganyo wa tundu lililozama ukitumia h = HWE − TWE. Wakati TWE iko kwenye au chini ya kiwango cha chini, kutoka huru kunakadiriwa na h = HWE − katikati.';
// Micro-Hydro Power
$ec_lang['mhp_main_menu']='Umeme Mdogo wa Maji';
$ec_lang['mhp_main_title']='Kikokotoo cha Bure cha Mtandaoni cha Umeme Mdogo wa Maji';
$ec_lang['mhp_main_desc']='Kikokotoo cha Uzalishaji wa Umeme Mdogo wa Maji kutoka Mtiririko wa Mto (Bila Bwawa)';
$ec_lang['mhp_gross_head']='Kimo cha jumla, H<sub>gross</sub>';
$ec_lang['mhp_diameter']='<span class="ec-help" title="Kipenyo cha bomba la shinikizo (bomba la kusambaza maji)">Kipenyo cha bomba la shinikizo, D <span class="ec-tip">?</span></span>';
$ec_lang['mhp_efficiency']='Ufanisi wa kiwanda, η (0–1)';
$ec_lang['mhp_vel_check']='Ukaguzi wa kasi';
$ec_lang['mhp_hl_check']='Ukaguzi wa upotevu wa kimo';
$ec_lang['mhp_hnet']='Kimo halisi, H<sub>net</sub>';
$ec_lang['mhp_power']='Nguvu inayotolewa, P';
$ec_lang['mhp_annual_kwh']='P kama nishati ya kila mwaka';
$ec_lang['mhp_vel_low']='Kasi ni ya chini; hatari ya mchanga kujilimbikiza na hewa kuingia majini.';
$ec_lang['mhp_vel_high']='Kasi ni ya juu; kagua upotevu wa mpito, nishati inayopatikana, na hatari ya mshtuko wa maji.';
$ec_lang['mhp_vel_ok_short']='Sawa';
$ec_lang['mhp_vel_high_short']='Juu';
$ec_lang['mhp_vel_low_short']='Chini';
$ec_lang['mhp_vel_ok_tip']='Kasi iko katika kiwango kinachofaa kwa ubunifu wa bomba la shinikizo.';
$ec_lang['mhp_hl_ok_tip']='Upotevu wa kimo ni chini ya 10% ya kimo jumla. Ukubwa huu wa bomba ni wa kiuchumi.';
$ec_lang['mhp_hl_warn_tip']='Upotevu wa kimo unazidi 10% ya kimo jumla. Fikiria bomba kubwa zaidi.';
$ec_lang['mhp_hl_bad_tip']='Upotevu wa kimo unazidi 20% ya kimo jumla. Badilisha ukubwa wa bomba.';
$ec_lang['mhp_notes_1_term']='Upotevu wa Kimo';
$ec_lang['mhp_notes_1_def']='Jumla ya upotevu wa bomba la shinikizo h<sub>L</sub> = h<sub>f</sub> + h<sub>m</sub>, ambapo h<sub>f</sub> = f(L/D)(v²/2g) ni upotevu wa msuguano wa Darcy-Weisbach na h<sub>m</sub> = k<sub>m</sub>·v²/2g ni upotevu wa ndani kwenye mlango wa kuingilia, mipinda, na valvu. Kimo halisi H<sub>net</sub> = H<sub>gross</sub> − h<sub>L</sub>.';
$ec_lang['mhp_notes_2_term']='Kasi';
$ec_lang['mhp_notes_2_def']='Hakikisha kasi ni ya kiasi kinachofaa kwa kushuka kunakopatikana na gharama ya bomba. Kasi ya chini sana inaweza kuonyesha bomba kubwa kupita kiasi; kasi ya juu sana inaweza kuongeza upotevu wa msuguano na hatari ya mshtuko wa maji.';
$ec_lang['mhp_notes_3_term']='Lengo la Upotevu wa Kimo';
$ec_lang['mhp_notes_3_def']='Upotevu wa bomba la kusambaza (penstock) chini ya 10% ya kimo cha jumla cha maji kwa kawaida huwa wa kiuchumi. Uwiano bora kati ya gharama ya bomba na nguvu inayopotea mara nyingi huwa karibu 4–6% pale bei ya umeme ikiwa juu zaidi.';
$ec_lang['mhp_notes_6_term']='Ufanisi';
$ec_lang['mhp_notes_6_def']='Ufanisi wa kawaida wa kiwanda η huanzia 0.70 hadi 0.85 kwa turbine za Pelton na turbine za mtiririko mtambuka zinazotumika sana katika mitambo midogo ya umeme wa maji. Tumia 0.75 kama makadirio ya awali ya kihafidhina.';
$ec_lang['mhp_notes_7_term']='Nishati ya Kila Mwaka';
$ec_lang['mhp_notes_7_def']='Nishati ya kila mwaka inadhania uendeshaji endelevu wa mtiririko kamili (masaa 8760 kwa mwaka). Uzalishaji halisi utakuwa mdogo zaidi kutokana na mabadiliko ya msimu wa mtiririko, muda wa kusimama kwa matengenezo, na kipengele cha mzigo.';

// Orifice Drain Time
$ec_lang['odt_main_menu']='Muda wa Kumwagika kwa Bwawa na Tanki';
$ec_lang['odt_main_title']='Kikokotoo cha Bure Mtandaoni cha Muda wa Kumwagika kwa Bwawa, Bonde, na Tanki (Tundu)';
$ec_lang['odt_main_desc']='Muda wa Kumwagika kwa Bwawa, Bonde, au Tanki — Utokaji wa Tundu, Njia ya Kiasi cha Koni';
$ec_lang['odt_h1_elev']='Kiwango cha awali cha uso wa maji';
$ec_lang['odt_a1']='Eneo la awali, A<sub>1</sub>';
$ec_lang['odt_h2_elev']='Kiwango cha mwisho cha uso wa maji';
$ec_lang['odt_a0']='Eneo la kiwango cha tundu, A<sub>0</sub>';
$ec_lang['odt_a_ending']='<span class="ec-help" title="Imekadiriwa kutoka mfano wa koni kwenye kiwango cha mwisho">Eneo la mwisho, A<sub>2</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_h2_check']='Ukaguzi wa kiwango cha mwisho';
$ec_lang['odt_h2_ok']='Kiwango cha mwisho juu ya sehemu ya juu ya tundu';
$ec_lang['odt_h2_warn']='Kiwango cha mwisho kwenye au chini ya sehemu ya juu ya tundu';
$ec_lang['odt_h2_warn_tip']='Sehemu ya juu ya tundu = katikati + D/2';
$ec_lang['odt_d']='<span class="ec-help" title="Kipenyo (duara) au urefu (mstatili)">Kipenyo cha tundu D <span class="ec-tip">?</span></span>';
$ec_lang['odt_w']='<span class="ec-help" title="Mstatili tu">Upana wa tundu, W <span class="ec-tip">?</span></span>';
$ec_lang['odt_t_sec']='Muda wa kumwagika (s)';
$ec_lang['odt_t_min']='Muda wa kumwagika (dak)';
$ec_lang['odt_t_hr']='Muda wa kumwagika (saa)';
$ec_lang['odt_t_day']='Muda wa kumwagika (siku)';
$ec_lang['odt_notes_1_term']='Fomula';
$ec_lang['odt_notes_1_def']='t = √H<sub>1</sub> / (C<sub>d</sub> A<sub>or</sub> √(2g)) × (2A<sub>x</sub>/5 + 8√(A<sub>x</sub>A<sub>0</sub>)/15 + 16A<sub>0</sub>/15) inatoa muda wa kumwagika kutoka kwa kimo H hadi kwenye tundu. Muda wa kumwagika = t(H<sub>1</sub>,A<sub>1</sub>,A<sub>0</sub>) − t(H<sub>2</sub>,A<sub>2</sub>,A<sub>0</sub>), ambapo H<sub>1</sub> = kiwango cha awali − kiwango cha tundu, H<sub>2</sub> = kiwango cha mwisho − kiwango cha tundu.';
$ec_lang['odt_notes_2_term']='Njia';
$ec_lang['odt_notes_2_def']='Njia ya kiasi cha koni inamodelisha bwawa au bonde kama sehemu ya koni kati ya eneo la awali A<sub>1</sub> kwenye uso wa maji wa awali na eneo A<sub>0</sub> kwenye kiwango cha katikati cha tundu. A<sub>2</sub>, eneo la bwawa kwenye kiwango cha mwisho, hukadiriwa kutoka A<sub>1</sub> na A<sub>0</sub> ukitumia mfano wa sehemu ya koni. Muda wa kumwagika kutoka kiwango cha awali hadi mwisho ni sawa na jumla ya muda wa kumwagika kutoka H<sub>1</sub> hadi kwenye tundu ukitoa muda wa kumwagika uliobaki kutoka H<sub>2</sub> hadi kwenye tundu.';
$ec_lang['odt_h1']='<span class="ec-help" title="Kiwango cha awali cha uso wa maji ukitoa kiwango cha katikati cha tundu">Kimo cha awali, H<sub>1</sub> <span class="ec-tip">?</span></span>';
$ec_lang['odt_q_max']='Mtiririko wa juu, Q<sub>max</sub>';
$ec_lang['odt_vol']='Kiasi kilichomwagwa';
$ec_lang['odt_sketch_start']='Mwanzo';
$ec_lang['odt_sketch_end']='Mwisho';
// Contact us.

// Irrigation
// Drip / Sprinkler Application Rate
$ec_lang['ip_se']='Nafasi ya kituo cha maji, S<sub>e</sub>';
$ec_lang['ip_sl']='Nafasi ya bomba la tawi, S<sub>l</sub>';
$ec_lang['ip_n_e']='Vituo vya maji kwa kila bomba la tawi, n<sub>e</sub>';
$ec_lang['ip_n_l']='Mabomba ya tawi kwa kila eneo, n<sub>l</sub>';
$ec_lang['ip_d']='Kina cha lengo la kunyunyizia maji, d';
$ec_lang['ip_a_e']='Eneo kwa kila kituo cha maji, A<sub>e</sub>';
$ec_lang['ip_pr']='Kiwango cha kunyunyizia maji, PR';
$ec_lang['ip_q_lat']='Mtiririko kwa kila bomba la tawi, Q<sub>lat</sub>';
$ec_lang['ip_q_sys']='Mtiririko wa eneo, Q<sub>zone</sub>';
$ec_lang['ip_t_run']='Muda wa uendeshaji (masaa)';
// Canal Seepage / Conveyance Efficiency. Prefix cs_.
$ec_lang['cs_main_menu']='Upotevu wa Mfereji';
$ec_lang['cs_main_title']='Kikokotoo cha Bure cha Mtandaoni cha Upotevu wa Mfereji kwa Kuingia Ardhini na Ufanisi wa Usafirishaji';
$ec_lang['cs_main_desc']='Upotevu wa Mfereji kwa Kuingia Ardhini & Ufanisi wa Usafirishaji — Njia ya Mtiririko wa Kuingia-Kutoka';
$ec_lang['cs_Q_in']='Mtiririko wa kuingia, Q<sub>in</sub>';
$ec_lang['cs_Q_out']='Mtiririko wa kutoka, Q<sub>out</sub>';
$ec_lang['cs_L']='Urefu wa sehemu, L';
$ec_lang['cs_Q_loss']='Kiwango cha upotevu wa maji ardhini, Q<sub>loss</sub>';
$ec_lang['cs_loss_check']='Ukaguzi wa kipimo';
$ec_lang['cs_pct_loss']='Upotevu kama sehemu';
$ec_lang['cs_Ec']='Ufanisi wa usafirishaji, E<sub>c</sub>';
$ec_lang['cs_Ec_check']='Tathmini ya ufanisi';
$ec_lang['cs_Vol_day']='Kiasi kinachopotea kila siku';
$ec_lang['cs_Vol_year']='Kiasi kinachopotea kila mwaka';
$ec_lang['cs_Q_loss_per_L']='Upotevu kwa kila kitengo, Q<sub>loss</sub>/L';
$ec_lang['cs_water_value']='Thamani ya maji';
$ec_lang['cs_lining_cost']='Gharama ya kusaruji';
$ec_lang['cs_Ec_target']='<span class="ec-help" title="Lengo la ufanisi wa usafirishaji baada ya kusaruji; sehemu 0–1">Lengo la ufanisi, E<sub>c,target</sub> <span class="ec-tip">?</span></span>';
$ec_lang['cs_lining_area']='Eneo la kusaruji, L × P<sub>w</sub>';
$ec_lang['cs_annual_value_lost']='Thamani ya kila mwaka inayopotea';
$ec_lang['cs_annual_value_recovered']='Thamani ya kila mwaka inayorejeshwa';
$ec_lang['cs_lining_total_cost']='Jumla ya gharama za kusaruji';
$ec_lang['cs_payback_years']='<span class="ec-help" title="Kulipwa rahisi = jumla ya gharama za kusaruji ÷ thamani ya kila mwaka inayorejeshwa">Kipindi cha kulipwa <span class="ec-tip">?</span></span>';
$ec_lang['cs_loss_positive']='Q<sub>in</sub> > Q<sub>out</sub> — upotevu wa maji umegunduliwa';
$ec_lang['cs_loss_zero']='Q<sub>in</sub> = Q<sub>out</sub> — hakuna upotevu unaoweza kupimwa';
$ec_lang['cs_loss_negative']='Q<sub>out</sub> > Q<sub>in</sub> — kagua vipimo';
$ec_lang['cs_Ec_good']='Nzuri — E<sub>c</sub> ≥ 80%';
$ec_lang['cs_Ec_fair']='Ya kati — E<sub>c</sub> 60–80%';
$ec_lang['cs_Ec_poor']='Mbaya — E<sub>c</sub> < 60%';
$ec_lang['cs_notes_1_def']='Njia ya mtiririko wa kuingia-kutoka inakadiria upotevu wa maji ardhini kwa kupima mtiririko mwanzoni na mwishoni mwa sehemu ya mfereji: Q<sub>loss</sub> = Q<sub>in</sub> − Q<sub>out</sub>. Ufanisi wa usafirishaji E<sub>c</sub> = Q<sub>out</sub> / Q<sub>in</sub>. Kiasi cha kila mwaka kinadhania uendeshaji wa mtiririko kamili bila kukoma; upotevu halisi ni mdogo zaidi kwa mifereji ya msimu au yenye mtiririko wa sehemu.';
$ec_lang['cs_notes_2_term']='Viwango vya Ufanisi';
$ec_lang['cs_notes_2_def']='Mifereji ya kawaida ya udongo isiyosarujiwa: E<sub>c</sub> = 60–80%. Mifereji ya udongo iliyotunzwa vizuri: 75–85%. Mifereji iliyosarujiwa: 90–98%. Upotevu wa maji ardhini zaidi ya 30% ya mtiririko wa kuingia mara nyingi unahalalisha uwekezaji wa kusaruji. (USBR, FAO)';
$ec_lang['cs_notes_3_term']='Kulipwa kwa Kusaruji';
$ec_lang['cs_notes_3_def']='Ingiza thamani ya maji na gharama ya kusaruji kwa sarafu yoyote thabiti. Eneo la kusaruji = urefu wa sehemu × mzingo ulioloweshwa — mzingo ulioloweshwa wa mkato wa mfereji kwenye kina cha mtiririko kilichopimwa (upana wa chini pamoja na miteremko yote iliyoloweshwa). Thamani ya kila mwaka inayorejeshwa inadhania mfereji uliosarujiwa unafikia lengo la E<sub>c</sub> bila kukoma. Kulipwa kwa kweli kutakuwa kwa muda mrefu zaidi kwa mifereji ya msimu au ikiwa kusaruji hakufikii ufanisi wa lengo.';
$ec_lang['cs_notes_4_def']='USBR <em>Water Measurement Manual</em>, toleo la 3 (2001). FAO Irrigation and Drainage Paper 57 (1999).';
// About
$ec_lang['about_main_menu']='Kuhusu';
$ec_lang['install_main_menu']='Sakinisha';
$ec_lang['install_main_title']='Sakinisha EngCalcs';
$ec_lang['install_main_desc']='Ongeza kwenye kifaa chako kwa matumizi bila mtandao';
$ec_lang['install_intro']='EngCalcs ni Programu ya Wavuti Inayoendelea (Progressive Web App, PWA). Ikishasakinishwa, vikokotoo vyote hufanya kazi bila mtandao — hauhitaji muunganisho wa intaneti.';
$ec_lang['install_android_heading']='Android (Chrome)';
$ec_lang['install_android_steps_html']='<li>Fungua ukurasa wowote wa kikokotoo kwenye Chrome.</li><li>Gusa kitufe cha <strong>⬇ Sakinisha</strong> kwenye upau wa juu wa urambazaji, au gusa menyu ya kivinjari (⋮) kisha uchague <strong>Ongeza kwenye Skrini ya Kwanza</strong>.</li><li>Gusa <strong>Sakinisha</strong> kwenye ujumbe utakaotokea.</li><li>EngCalcs itaonekana kwenye skrini yako ya kwanza na itafanya kazi bila mtandao.</li>';
$ec_lang['install_now_btn']='⬇ Sakinisha Sasa';
$ec_lang['install_prompt_unavailable']='Ujumbe wa usakinishaji haupatikani — tumia menyu ya kivinjari chako badala yake.';
$ec_lang['install_ios_heading']='iOS (Safari)';
$ec_lang['install_ios_steps_html']='<li>Fungua ukurasa wowote wa kikokotoo kwenye Safari.</li><li>Gusa kitufe cha <strong>Shiriki</strong> (sanduku lenye mshale unaoelekea juu).</li><li>Telemka chini kisha ugusa <strong>Ongeza kwenye Skrini ya Kwanza</strong>.</li><li>Gusa <strong>Ongeza</strong>. EngCalcs itaonekana kwenye skrini yako ya kwanza.</li>';
$ec_lang['install_ios_note']='Kwenye iOS, usakinishaji hutumia menyu ya Shiriki pekee — hakuna ujumbe wa usakinishaji wa moja kwa moja.';
$ec_lang['install_desktop_heading']='Kompyuta ya Mezani (Chrome / Edge)';
// Edited by TGH 2026-09-07
$ec_lang['install_desktop_steps_html']='<li>Fungua ukurasa wowote wa kikokotoo.</li><li>Bofya <strong>alama ya usakinishaji</strong> (⊕ au alama ya kompyuta) kwenye upau wa anwani wa kivinjari, au fungua menyu ya kivinjari kisha uchague <strong>Sakinisha EngCalcs…</strong></li><li>Bofya <strong>Sakinisha</strong>. EngCalcs itafunguka kama dirisha huru la programu.</li>';
$ec_lang['install_firefox_heading']='Firefox / Vivinjari Vingine';
$ec_lang['install_firefox_body']='Ikiwa kivinjari hakitoi chaguo la kusakinisha, tumia vikokotoo kwenye kivinjari kama kawaida. Baada ya ziara ya kwanza, kurasa huhifadhiwa kiotomatiki kwa matumizi bila mtandao. Firefox kwenye kompyuta ya mezani ndiyo hali ya kawaida.';
$ec_lang['install_cached_heading']='Kinachohifadhiwa';
$ec_lang['install_cached_body']='Mara ya kwanza unaposakinisha EngCalcs, kurasa zote za vikokotoo na faili zake za msaada (hati za programu, mitindo) huhifadhiwa kiotomatiki kwenye kifaa chako. Baada ya hapo, kila kitu hufanya kazi bila muunganisho wa intaneti. Chaguo lako la lugha hukumbukwa kutoka ziara yako ya mwisho ukiwa mtandaoni.';
$ec_lang['contact_main_menu']='Wasiliana';
$ec_lang['about_main_title']='Kuhusu Vikokotoo vya Uhandisi HawsEDC';
$ec_lang['about_main_desc']='Dhamira, Programu Huria, na Kuchangia';
// Edited by TGH 2026-09-07
$ec_lang['about_body_html']='<h3>Dhamira</h3><p>Vikokotoo vya Uhandisi vya HawsEDC vimetolewa bila malipo mtandaoni tangu 2010. Vipo ili kutumikia wahandisi na wafanyakazi wa shambani duniani kote — hasa wale wanaofanya kazi katika maeneo yenye upungufu wa maji, rasilimali chache, au yanayohudumwa kidogo. Zana hizi ni sehemu ya dhamira pana ya kibinadamu: kumwambia kila mtu kwa njia ya vitendo na yenye ufanisi zaidi iwezekanavyo <a target="_blank" href="https://tomsthird.blogspot.com/2026/10/why-engineering-calculator-needs-to.html">kwamba wanapendwa na kuthaminiwa milele, kwamba hawana chochote cha kuogopa, na kwamba hawataharabu kila kitu</a>.</p><p>Vikokotoo ni gari. Marudio ni ulimwengu usio na mateso.</p><h3>Leseni ya Programu Huria na Chanzo Wazi</h3><p>Msimbo wote unatolewa chini ya <a target="_blank" href="https://www.gnu.org/licenses/gpl-3.0.html">GNU General Public License v3.0 or later</a> — huru kama uhuru. Unaweza kutumia, kusoma, kubadilisha, na kusambaza tena msimbo chini ya masharti yale yale.</p><p>Tovuti inayoutoa inatolewa bila malipo leo na tangu 2010; ikiwa siku moja haitaweza, programu bado ni yako kuiendesha.</p><p>Copyright © 2009–2026 Thomas Gail Haws.</p><h3>Msimbo wa Chanzo</h3><p>Msimbo wote wa chanzo unapatikana hadharani kwenye GitHub:</p><p><a target="_blank" href="https://github.com/hawstom/engcalcs">github.com/hawstom/engcalcs</a></p><p>Unaweza kuvinjari msimbo, kuripoti matatizo, au kugawanya hifadhi huko.</p><h3>Kuchangia</h3><p>Msaada wowote unakaribishwa. <a href="contact.php">Wasiliana na Tom Haws</a>.</p><ul><li><strong>Tafsiri:</strong> Pendekeza maneno bora. Boresha au ongeza lugha.</li><li><strong>Ripoti za hitilafu:</strong> Tumia fomu ya maoni katika ukurasa wowote wa kikokotoo, au ripoti tatizo kwenye GitHub.</li><li><strong>Vikokotoo vipya:</strong> Mawazo ya zana za uhandisi wa majimaji zinazohudumia wafanyakazi wa shambani na wataalamu wa umwagiliaji yanakaribishwa sana.</li><li><strong>Uandikishaji:</strong> Ikiwa unaweza kuakisi vikokotoo hivi kwa eneo lenye muunganisho mdogo wa mtandao, tafadhali wasiliana nami.</li></ul><h3>Matumizi Bila Mtandao</h3><p>Fungua kikokotoo chochote mara moja ukiwa umeunganishwa na mtandao na vyote vitaendelea kufanya kazi ukiwa huna: kivinjari chako kinahifadhi mkusanyiko mzima unapoendelea. Utaratibu huo ni <strong>Programu ya Wavuti Inayoendelea (PWA)</strong>. Baada ya hapo, vikokotoo vyote vinafanya kazi bila mtandao — hakuna intaneti inayohitajika.</p><p>Kwenye Android au iOS, tumia chaguo la "Ongeza kwenye Skrini ya Nyumbani" katika kivinjari chako ili kusakinisha EngCalcs kama programu kwenye kifaa chako. Kwenye kompyuta ya mezani, tafuta ikoni ya usakinishaji katika upau wa anwani wa kivinjari chako.</p><p>Unaweza pia kuhifadhi kikokotoo chochote kwa kutumia menyu ya "Hifadhi kama…" ya kivinjari chako kwa matumizi ya mara moja bila mtandao.</p><h3>Mawasiliano</h3><p>Tom Haws — mhandisi wa majimaji na mwanzilishi wa vikokotoo hivi.<br />Tumia fomu ya maoni katika ukurasa wowote wa kikokotoo, au fikia msimbo wa chanzo kwenye <a target="_blank" href="https://github.com/hawstom/engcalcs">GitHub</a>.</p>';
$ec_lang['contactSendMessage']='Tuma Tom Haws ujumbe';
$ec_lang['contactYourName']='Jina lako:';
$ec_lang['contactYourEmail']='Anwani yako ya barua pepe:';
$ec_lang['contactSubject']='Mada:';
$ec_lang['contact_message']='Ujumbe:';
$ec_lang['contactSpamPrefix']='Tano pamoja na moja ni sawa na';
$ec_lang['contactSpamPostfix']='(Tafadhali andika kwa maneno. 1=moja 2=mbili 3=tatu 4=nne 5=tano 6=sita 7=saba +=pamoja 5+1=6)';
$ec_lang['contactSubmitButton']='Tuma Ujumbe';
$ec_lang['contact_success']='Asante kwa kuchukua muda wa kuandika.';
// Rock Chute Design (Robinson, Rice & Kadavy 1998). Prefix rc_.
$ec_lang['rc_main_menu']='Usanifu wa Mfereji wa Mawe (Robinson)';
$ec_lang['rc_main_title']='Kikokotoo cha Bure cha Mtandaoni cha Usanifu wa Mfereji wa Mawe — Robinson (1998)';
$ec_lang['rc_main_desc']='Upimaji wa Ukubwa wa Mawe ya Kuzuia Mmomonyoko kwa Mfereji wa Mawe wa Mwinuko — Robinson, Rice & Kadavy (1998)';
$ec_lang['rc_S0']='Mteremko wa sakafu ya mfereji, S<sub>0</sub>';
$ec_lang['rc_qt']='<span class="ec-help" title="Mtiririko kwa kila upana kwenye ingizo la mfereji wa mawe. Kwa mfereji wenye upana wa chini B na jumla ya mtiririko Q, tumia q_t = Q / B.">Jumla ya mtiririko wa kila upana, q<sub>t</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_np']='Upenyo wa mawe ya kuzuia mmomonyoko, n<sub>p</sub>';
$ec_lang['rc_sg']='<span class="ec-help" title="Uzito unaohusiana na maji. Graniti au basalti iliyovunjwa kwa kawaida ≈ 2.65. Wigo halali wa Robinson: 2.54 hadi 2.82.">Uzito maalum wa mawe, sg <span class="ec-tip">?</span></span>';
$ec_lang['rc_SD']='<span class="ec-help" title="Mkengeuko wa kawaida wa mgawanyiko wa ukubwa. Mawe yenye ukubwa sawa ≈ 1.25. Wigo halali wa Robinson: 1.15 hadi 1.47.">Mgawanyiko wa ukubwa SD = D<sub>84.1</sub>/D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_yn']='<span class="ec-help" title="Kutuama kwa maji (Hp > yn) kunafaa kwa sababu hupunguza mmomonyoko juu ya mkondo. (USDA)">Kina cha kawaida kwenye njia ya ingizo, y<sub>n</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_D50']='<span class="ec-help" title="Mwa. 1 (S0 < 0.10) au Mwa. 2 (0.10-0.40). Halali: D50 15-278 mm, S0 0.02-0.40. Nje ya wigo: imekadiriwa.">Ukubwa wa wastani wa mawe unaohitajika, D<sub>50</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_eq_used']='Mlinganyo uliotumika';
$ec_lang['rc_sg_check']='Ukaguzi wa uzito maalum';
$ec_lang['rc_SD_check']='Ukaguzi wa mgawanyiko wa ukubwa SD';
$ec_lang['rc_sg_ok']='sg iko ndani ya wigo halali';
$ec_lang['rc_sg_ok_tip']='2.54–2.82 (Robinson)';
$ec_lang['rc_sg_low']='sg chini ya wigo wa Robinson';
$ec_lang['rc_sg_high']='sg juu ya wigo wa Robinson';
$ec_lang['rc_sg_high_tip']='Wigo halali: 2.54–2.82';
$ec_lang['rc_SD_ok']='SD iko ndani ya wigo halali';
$ec_lang['rc_SD_ok_tip']='1.15–1.47 (Robinson)';
$ec_lang['rc_SD_low']='SD chini ya wigo wa Robinson';
$ec_lang['rc_SD_high']='SD juu ya wigo wa Robinson';
$ec_lang['rc_SD_high_tip']='Wigo halali: 1.15–1.47';
$ec_lang['rc_layer']='Unene wa safu ya mawe (2 × D<sub>50</sub>)';
$ec_lang['rc_crest_radius']='Radiasi ya upinde wa kilele cha juu (40 × D<sub>50</sub>)';
$ec_lang['rc_crest_length']='Urefu wa upinde wa kilele cha juu';
$ec_lang['rc_apron_length']='<span class="ec-help" title="Kunahitajika kwa msaada wa kimuundo wa mawe ya mfereji. “Kiwango cha chini cha maji ya mkia kinachotokana na mkondo wa kutokea na upinzani wa njia ya chini ya mkondo kinatosha kuhakikisha uthabiti wa mawe ya kuzuia mmomonyoko katika mkondo wa kutokea.” (Robinson)">Urefu wa sakafu ya kutokea (15 × D<sub>50</sub>) <span class="ec-tip">?</span></span>';
$ec_lang['rc_n_chute']='Usuguo wa Manning ndani ya mfereji, n';
$ec_lang['rc_Vm']='<span class="ec-help" title="Sehemu ya q_t inayopita kwenye mianya ya mawe. Kiasi kilichobaki q_s hutiririka juu ya uso. Upenyo wa msingi n_p = 0.45 kwa mawe yaliyovunjwa yenye pembe kali.">Kasi kupitia tabaka la mawe, V<sub>m</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_qm']='Mtiririko wa kila upana kupitia tabaka la mawe, q<sub>m</sub>';
$ec_lang['rc_qs']='Mtiririko wa kila upana wa juu ya uso, q<sub>s</sub> (q<sub>t</sub> − q<sub>m</sub>)';
$ec_lang['rc_d']='Kina cha mtiririko juu ya uso wa mawe, d';
$ec_lang['rc_Hp']='<span class="ec-help" title="Kutuama kwa maji (Hp > yn) kunafaa kwa sababu hupunguza mmomonyoko juu ya mkondo. (USDA)">Kimo cha bwawa cha ingizo, H<sub>p</sub> <span class="ec-tip">?</span></span>';
$ec_lang['rc_ponding_check']='Ukaguzi wa kutuama kwa maji kwenye ingizo';
$ec_lang['rc_pond_ok']='H<sub>p</sub> > y<sub>n</sub> — maji yanatuama juu ya mkondo';
$ec_lang['rc_pond_ok_tip']='Kutuama kwa maji juu ya mkondo kabla ya ingizo la mfereji mwinuko kunafaa; hupunguza mmomonyoko juu ya mkondo. (USDA)';
$ec_lang['rc_pond_warn']='H<sub>p</sub> ≤ y<sub>n</sub> — hakuna kutuama kwa maji — hatari ya mmomonyoko kwenye ingizo';
$ec_lang['rc_pond_warn_tip']='Hakuna kutuama kwa maji juu ya mkondo kabla ya ingizo la mfereji; mmomonyoko unaweza kutokea juu ya mkondo. (USDA)';
$ec_lang['rc_eq1']='Mwa. 1 (S<sub>0</sub> < 0.10) — mteremko laini';
$ec_lang['rc_eq2']='Mwa. 2 (0.10 ≤ S<sub>0</sub> ≤ 0.40) — mteremko mkali';
$ec_lang['rc_eq_warn_low']='S<sub>0</sub> < 0.02 — chini ya wigo wa uthibitisho wa Robinson';
$ec_lang['rc_eq_warn_high']='S<sub>0</sub> > 0.40 — juu ya wigo wa uthibitisho wa Robinson';
$ec_lang['rc_notes_1_term']='Milinganyo ya Kupima Ukubwa wa Mawe';
$ec_lang['rc_notes_1_def']='Robinson, Rice & Kadavy (1998) walitengeneza milinganyo miwili ya kimajaribio kwa ukubwa wa wastani wa mawe D<sub>50</sub>, kulingana na mteremko wa mfereji na mtiririko wa kila upana. Mlinganyo wa 1 unatumika kwa miteremko laini (S<sub>0</sub> < 0.10); Mlinganyo wa 2 unatumika kwa miteremko mikali (0.10 ≤ S<sub>0</sub> ≤ 0.40). Milinganyo yote miwili inahitaji q<sub>t</sub> katika m²/s na hutoa D<sub>50</sub> katika mm. Wigo ulioidhinishwa ni 0.02 ≤ S<sub>0</sub> ≤ 0.40.';
$ec_lang['rc_notes_2_term']='Mtiririko wa Kila Upana';
$ec_lang['rc_notes_2_def']='q<sub>t</sub> ni jumla ya mtiririko wa kila upana kwenye kilele cha mfereji (jumla ya mtiririko kwa kila upana wa mfereji). Kwa mfereji wenye upana wa chini B unaobeba jumla ya mtiririko Q, kadiria q<sub>t</sub> ≈ Q / B, au ukokotoe kutoka kwa hali ya kina-muhimu kwenye ingizo la mfereji.';
$ec_lang['rc_notes_3_term']='Mtiririko Kupitia Tabaka la Mawe';
$ec_lang['rc_notes_3_def']='Sehemu ya jumla ya mtiririko hupita kupitia mianya ya mawe ya kuzuia mmomonyoko (mtiririko wa ndani wa tabaka, q<sub>m</sub>); kiasi kilichobaki hutiririka juu ya uso wa mawe (q<sub>s</sub> = q<sub>t</sub> − q<sub>m</sub>). Kina cha mtiririko d hukokotolewa kutoka kwa mlinganyo wa Manning ukitumika kwa mtiririko wa uso q<sub>s</sub> na usuguo wa mfereji n. Upenyo wa msingi n<sub>p</sub> = 0.45 ni wa kawaida kwa mawe yaliyovunjwa yenye pembe kali.';
$ec_lang['rc_notes_5_term']='Wigo Halali wa Ukubwa wa Mawe';
$ec_lang['rc_notes_5_def']='Milinganyo ilitengenezwa ikitumia wigo wa D<sub>50</sub> kuanzia 15 mm hadi 278 mm. Matokeo nje ya wigo huu ni makadirio na yanapaswa kutumika pamoja na uamuzi wa ziada wa kihandisi.';
$ec_lang['rc_notes_6_term']='Mwinuko wa Sakafu ya Kutokea';
$ec_lang['rc_notes_6_def']='Mwinuko wa juu ya mawe katika mkondo wa kutokea unapaswa kuwa sawa na au chini ya mwinuko wa sakafu ya mkondo wa chini. Ukiwa juu zaidi, mawe ya kutokea hayatakuwa thabiti.';

$ec_lang['rc_notes_7_def']='Kina cha kawaida katika njia ya ingizo kinapokuwa chini ya kimo cha bwawa (H<sub>p</sub>) kinachohitajika kupitisha q<sub>t</sub>, mtiririko mdogo au kutuama kwa maji hutokea juu ya mkondo kabla ya ingizo la mfereji. Hii kwa ujumla inakubalika — kutuama kwa maji hupunguza kasi na huzuia mmomonyoko juu ya mkondo. Kukagua: tumia kikokotoo cha mtiririko wa bwawa kupata H<sub>p</sub> kwa q<sub>t</sub> na upana wa kilele uliopewa, kisha ulinganishe na kina cha kawaida cha njia ya ingizo. Ikiwa H<sub>p</sub> inazidi kina cha kawaida, kutuama kwa maji kutatokea.';
$ec_lang['rc_notes_4_term']='Marejeo';
$ec_lang['rc_notes_4_def']='Robinson, K.M., Rice, C.E., and Kadavy, K.C. (1998). "<a target="_blank" href="https://www.fs.usda.gov/biology/nsaec/fishxing/fplibrary/Robinson_1998_Design_of_Rock_Chutes.pdf">Usanifu wa mifereji ya mawe ya mwinuko</a>." <em>Transactions of the ASAE</em>, 41(3), 621–626. USDA ARS pia inachapisha <a target="_blank" href="https://data.nal.usda.gov/dataset/rock-chute-design">lahajedwali la Excel</a> linalotumia mbinu ile ile.';
// Sketch labels
$ec_lang['rc_sketch_filter']='Kichujio';
$ec_lang['rc_sketch_top_crest_curve']='Upinde wa Kilele cha Juu';
$ec_lang['rc_sketch_outlet_apron']='Sakafu ya Kutokea';
$ec_lang['rc_sketch_radius']='radiasi';
// Irrigation Pressure Calculator (branch pipe-network pressure/DU estimate). Prefix ip_.
$ec_lang['ip_main_menu']='Shinikizo la Umwagiliaji';
$ec_lang['ip_main_title']='Kikokotoo cha Bure cha Mtandaoni cha Shinikizo la Umwagiliaji & Usawa wa Usambazaji';
$ec_lang['ip_main_desc']='Shinikizo la Tawi la Jaribio na Ukadiriaji wa Usawa wa Usambazaji';
$ec_lang['ip_h_supply']='Shinikizo la usambazaji';
$ec_lang['ip_elev_supply']='Mwinuko wa usambazaji, z<sub>supply</sub>';
$ec_lang['ip_q_design']='Mtiririko wa kubuni wa kituo cha maji, q<sub>design</sub>';
$ec_lang['ip_h_design']='Shinikizo la kubuni la kituo cha maji';
$ec_lang['ip_x']='<span class="ec-help" title="0.5 kwa vituo vya maji vya kawaida visivyofidia shinikizo; karibu 0 kwa vituo vya maji vinavyofidia shinikizo">Kipeo cha utoaji wa kituo cha maji, x <span class="ec-tip">?</span></span>';
$ec_lang['ip_reach_table_heading']='Njia ya jaribio';
$ec_lang['ip_group_reach']='Sehemu ya bomba';
$ec_lang['ip_group_upstream']='Juu ya Mkondo';
$ec_lang['ip_group_downstream']='Chini ya Mkondo';
$ec_lang['ip_group_loss']='Upotevu';
$ec_lang['ip_is_lateral']='<span class="ec-help" title="Imechaguliwa: sehemu hii ni kipande cha bomba la tawi la jaribio, ambako vituo vya maji mmoja mmoja huchota maji. Imeondolewa alama: sehemu hii ni bomba kuu, linalopitisha mtiririko tu kwa mabomba ya tawi yasiyo kwenye njia ya jaribio.">Tawi <span class="ec-tip">?</span></span>';
$ec_lang['ip_count']='<span class="ec-help" title="Safu za tawi: vituo vya maji vilivyo katika sehemu hii tu. Safu za bomba kuu: jumla ya vituo vya maji kwenye mabomba ya tawi MENGINE yanayotokana na sehemu hii. Kwa sehemu ya bomba kuu inayoishia kwenye bomba la tawi la jaribio, hii pia inajumuisha mabomba yoyote ya tawi yaliyo mbele zaidi kwenye bomba kuu, au yanayoshiriki kiungo kile kile (k.m. tawi la upande wa pili) — mtiririko wake pia hutokana na sehemu hii hii.">Vituo vya Maji <span class="ec-tip">?</span></span>';
$ec_lang['ip_length']='L';
$ec_lang['ip_diameter']='D';
$ec_lang['ip_roughness']='e';
$ec_lang['ip_elev_ds']='<span class="ec-help" title="Mwinuko wa ncha ya chini ya mkondo ya sehemu hii. Si lazima kwa safu za ndani (ikiachwa tupu huchukuliwa kuwa tambarare / sawa na nodi ya juu). Ni lazima kwa safu ya mwisho: thamani hiyo ni mwinuko wa kituo cha mwisho cha maji, unaoamua moja kwa moja shinikizo la usambazaji linalohitajika.">Mwinuko wa Chini <span class="ec-tip">?</span></span>';
$ec_lang['ip_elev_ds_missing_warn']='Mwinuko wa kituo cha mwisho cha maji (safu ya mwisho) uliachwa tupu na ulichukuliwa kuwa tambarare — kiingize ili kupata matokeo sahihi';
$ec_lang['ip_press']='Shin.';
$ec_lang['ip_hf']='h<sub>f</sub>';
$ec_lang['ip_hm']='h<sub>m</sub>';
$ec_lang['ip_hl']='<span class="ec-help" title="Jumla ya upotevu wa sehemu, h_f + h_m">h<sub>L</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_pressure_warn']='Shinikizo la chini/hasi — angalia hali za chini ya anga';
$ec_lang['ip_pressure_warn_short']='Chini';
$ec_lang['ip_pressure_high']='Sehemu zenye shinikizo kubwa zinahitaji kupunguza shinikizo';
$ec_lang['ip_pressure_high_short']='Juu';
$ec_lang['ip_max_head']='Shinikizo la juu linaloruhusiwa la bomba';
$ec_lang['ip_max_head_tip']='Mistari ambayo shinikizo lake linazidi thamani hii huwekwa alama. Acha wazi ili kuruka ukaguzi wa shinikizo kubwa.';
$ec_lang['ip_h_far']='Shinikizo la kituo cha mwisho cha maji';
$ec_lang['ip_q_supply']='<span class="ec-help" title="Mtiririko unaoingia kwenye njia ya jaribio iliyoigwa tu — kwa eneo/mfumo mzima, angalia Q_zone katika Usanifu wa Matumizi hapa chini.">Mtiririko wa usambazaji wa njia ya jaribio, Q<sub>supply</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_critical']='Mtiririko wa kituo cha mwisho cha maji, q<sub>last</sub>';
$ec_lang['ip_q_avg_lateral']='Wastani wa mtiririko wa kituo cha maji (tawi la jaribio), q<sub>avg</sub>';
$ec_lang['ip_dp_avg']='<span class="ec-help" title="Ni kiasi gani cha juu zaidi (au chini zaidi) unavyokadiria bomba la tawi la kawaida hufanya kazi ukilinganisha na tawi hili la jaribio. Tawi la jaribio limechaguliwa makusudi kama hali mbaya zaidi inayodhaniwa, hivyo wastani wake wenyewe ni kikadirio kidogo kuliko wastani wa shambani — ikiachwa 0, ukaguzi wa usawa na namba za usanifu wa matumizi hapa chini hutumia wastani wa tawi la jaribio lenyewe (ambao huenda ni wa matumaini kupita kiasi) kama ulivyo.">Kadirio la Δshinikizo, wastani dhidi ya tawi la jaribio <span class="ec-tip">?</span></span>';
$ec_lang['ip_q_avg_field']='<span class="ec-help" title="q_avg_lateral inayokokotolewa upya kwa shinikizo la kila safu ya tawi pamoja na tofauti ya shinikizo iliyoingizwa hapo juu — jaribio la kusahihisha kwamba tawi la jaribio ni hali mbaya zaidi inayodhaniwa, si wakilishi. Hulisha ukaguzi wa usawa na sehemu ya usanifu wa matumizi hapa chini.">Kadirio la wastani wa mtiririko wa kituo cha maji shambani, q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_du_estimate']='<span class="ec-help" title="Mtiririko uliokokotolewa wa kituo cha mwisho cha maji ukigawanywa kwa kadirio la wastani wa mtiririko wa kituo cha maji shambani — hii ni kadirio la usawa wa usambazaji wa robo ya chini wa kawaida (wastani wa kundi la chini ÷ wastani wa jumla wa watu wote); hii inatokana na sampuli ndogo iliyoigwa na masahihisho yaliyokadiriwa na mtumiaji badala ya sampuli kamili ya kitakwimu ya shamba zima. Thamani sawa na au zaidi ya 1 zinawezekana na ni sahihi: zinamaanisha tu kwamba shinikizo la kituo cha mwisho cha maji liko sawa na au juu ya wastani wa shambani uliokadiriwa, hivyo kituo kingine cha maji ndicho chenye shinikizo la chini kabisa. Hili linaweza kuwa kwa sababu kituo cha mwisho cha maji kiko mahali pa chini, au kwa sababu kadirio la Δshinikizo ni dogo mno.">Ukaguzi wa usawa, q<sub>last</sub>/q<sub>avg,field</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_worst_case_warn']='Shinikizo kwenye kituo cha maji cha jaribio ni ≥ shinikizo la usambazaji. Huenda hiki si kituo cha maji chenye hali mbaya zaidi, au mabomba yanaweza kupunguzwa ukubwa.';
$ec_lang['ip_q_ratio']='<span class="ec-help" title="Hii ni tofauti na kadirio letu la kipimo cha kawaida cha usawa.">Mtiririko wa kituo cha mwisho cha maji ÷ mtiririko wa kubuni, q<sub>last</sub>/q<sub>design</sub> <span class="ec-tip">?</span></span>';
$ec_lang['ip_no_solution']='Hakuna suluhisho: shinikizo la usambazaji linalohitajika linazidi shinikizo la usambazaji lililoingizwa. Ongeza shinikizo la usambazaji, punguza mahitaji, au tumia bomba kubwa zaidi.';
$ec_lang['ip_notes_1_def']='Hukisia shinikizo kwenye kituo cha mwisho (cha mbali zaidi) cha maji, kisha hufuatilia Mstari wa Nishati kurudi kuelekea usambazaji, sehemu kwa sehemu, huku ukiongeza upotevu wa msuguano na upotevu wa ndani njiani. Mwinuko na kimo cha kasi hutolewa kwenye kila nodi ili kuripoti shinikizo halisi hapo. Shinikizo lililokisiwa la ncha ya mbali hurekebishwa (kwa njia ya kugawa mara mbili) hadi shinikizo la usambazaji linalohitajika lililokokotolewa lilingane na shinikizo la usambazaji lililoingizwa — tatizo lile lile la mzunguko funge linaloshughulikiwa na kisuluhishi cha mtiririko wa bomba kwenye kikokotoo cha Mtiririko wa Bomba la Manning, likipanuliwa hadi mtandao wenye matawi.';
$ec_lang['ip_notes_2_term']='Sehemu za Bomba Kuu dhidi ya za Tawi';
$ec_lang['ip_notes_2_def']='Kila safu ni sehemu moja ya bomba kwenye njia moja mbaya zaidi kihaidroliki (njia ya jaribio) kutoka usambazaji hadi kituo cha mwisho cha maji. Sehemu ya Bomba Kuu hupitisha mtiririko tu kwa mabomba ya tawi yasiyo kwenye njia ya jaribio, hivyo uchotaji wake ni kuzidisha rahisi (mtiririko wa kubuni × jumla ya vituo vya maji vya sehemu hiyo) — bila usikivu wa shinikizo la mahali. Bomba kuu ni bomba shina la pamoja, hivyo sehemu ya bomba kuu inayoishia kwenye bomba la tawi la jaribio lazima ijumuishe si tu mabomba ya tawi yaliyo kati ya ncha zake bali pia mabomba ya tawi yoyote yaliyo mbele zaidi kwenye bomba kuu baada ya mahali hapo, au yanayoshiriki kiungo kile kile (k.m. tawi la upande wa pili) — mtiririko wake hupitia sehemu ile ile kabla ya kujitenga, yawepo au yasiwepo mahali pengine kwenye jedwali hili. Sehemu ya Tawi ni kipande cha bomba la tawi la jaribio lenyewe: utoaji wa kituo cha maji hukokotolewa kutoka kwa shinikizo halisi la mahali kwa q = k·H<sup>x</sup>, na upotevu wa msuguano hupunguzwa kwa kigezo F(n) cha Christiansen ili kuzingatia kupungua kwa mtiririko kila kituo cha maji katika sehemu hiyo kinapochota maji.';
$ec_lang['ip_notes_3_term']='Vikomo';
$ec_lang['ip_notes_3_def']='Huiga shinikizo moja la usambazaji lisilobadilika (bila mkondo wa pampu), njia moja tu ya jaribio (si shamba zima), na mkondo wa kituo cha maji wenye vigezo viwili (weka kipeo karibu na 0 ili kukadiria kituo cha maji kinachofidia shinikizo). Uwiano mbili tofauti wa usawa huripotiwa, zikitenganishwa makusudi: q<sub>last</sub>/q<sub>avg,field</sub> ni kadirio la usawa wa usambazaji wa robo ya chini wa kawaida (wastani wa kundi la chini ÷ wastani wa jumla wa watu wote); lakini hii inatokana na sampuli ndogo iliyoigwa na masahihisho yaliyokadiriwa na mtumiaji badala ya sampuli kamili ya kitakwimu ya shamba zima. Zaidi ya hayo, tawi la jaribio limechaguliwa makusudi kama hali mbaya zaidi inayodhaniwa, hivyo wastani wake mbichi usiosahihishwa ungepunguza wastani halisi wa shambani na kufanya usawa uonekane bora kuliko ulivyo; ingizo la Δshinikizo lipo mahususi kupambana na upendeleo huo. Thamani za usawa sawa na au zaidi ya 1 bado zinawezekana: zinamaanisha tu kwamba shinikizo la kituo cha mwisho cha maji liko sawa na au juu ya wastani wa shambani uliokadiriwa, hivyo kituo kingine cha maji ndicho chenye shinikizo la chini kabisa. Hili linaweza kuwa kwa sababu kituo cha mwisho cha maji kiko mahali pa chini, au kwa sababu kadirio la Δshinikizo ni dogo mno. q<sub>last</sub>/q<sub>design</sub> ni ukaguzi mwingine, usiohusu usawa, dhidi ya mtiririko uliopangwa na mtengenezaji — unafaa kwa kubaini mfumo wenye shinikizo la juu au la chini kupita kiasi kwa ujumla, lakini ni ukaguzi tofauti wa kusoma pamoja na namba ya usawa, kwa kuwa mtiririko wa kubuni/uliopangwa hauna uhusiano wa lazima na shinikizo halisi la wastani la uendeshaji wa mfumo.';
$ec_lang['ip_notes_4_def']='Christiansen, J.E. (1942). “Irrigation by sprinkling.” California Agricultural Experiment Station Bulletin 670. Viwango vya ASAE/ASABE kwa usanifu wa umwagiliaji wa matone hutumia mbinu ile ile ya upotevu wa msuguano wa sehemu nyingi za kutoa maji.';
$ec_lang['ip_notes_5_term']='Usanifu wa Matumizi';
$ec_lang['ip_notes_5_def']='Kiwango cha kunyunyizia maji na mtiririko wa mfumo/eneo hutumia kadirio la wastani wa mtiririko wa kituo cha maji shambani (q<sub>avg,field</sub> — wastani wa tawi la jaribio lenyewe, uliosahihishwa kwa kadirio la Δshinikizo lililoingizwa), si kiwango kilichokisiwa: PR = q<sub>avg,field</sub> / A<sub>e</sub>, kikilishwa na thamani iliyoigwa iliyosahihishwa. Nafasi na idadi za mabomba ya tawi/vituo vya maji vya mfumo mzima ni maingizo tofauti hapa kwa sababu njia ya jaribio inaiga tawi moja tu la hali mbaya zaidi, si kila tawi shambani.';



// --- Branched Pipe Network (bpn_) --- English source ---
$ec_lang['bpn_main_menu']='Mtandao wa Bomba wenye Matawi';
$ec_lang['bpn_main_title']='Kikokotoo cha Bure Mtandaoni cha Shinikizo la Mtandao wa Bomba wenye Matawi (Bila Mizunguko)';
$ec_lang['bpn_main_desc']='Mtiririko na Shinikizo la Mtandao wa Bomba wenye Matawi (Mti)';
// Edited by TGH 2026-09-07
$ec_lang['bpn_h_source_tip']='Kimo tuli cha usambazaji: kimo cha chanzo wakati mtiririko ni sifuri. Kiwango cha maji katika hifadhi au tanki juu ya mwinuko wa usambazaji, au kimo cha kufungwa cha pampu. Ongeza vituo vya usambazaji 2 na 3 kufafanua mkondo wa pampu au usambazaji unaobadilika; zana husoma kimo kwenye mtiririko wa kubuni.';
$ec_lang['bpn_elev_source']='Mwinuko wa usambazaji';
$ec_lang['bpn_q_total']='Jumla ya mtiririko';
$ec_lang['bpn_q_total_tip']='Jumla ya mtiririko unaotoka kwenye chanzo (jumla ya mahitaji yote kwenye mtandao).';
$ec_lang['bpn_p_min']='Shinikizo la chini kabisa';
$ec_lang['bpn_p_min_tip']='Shinikizo la chini kabisa chini ya mkondo popote kwenye mtandao; kituo muhimu zaidi cha kusambaza maji.';
$ec_lang['bpn_method']='Njia ya msuguano';
$ec_lang['bpn_method_hw']='Hazen-Williams';
$ec_lang['bpn_method_dw']='Darcy-Weisbach';
$ec_lang['bpn_method_manning']='Manning';
$ec_lang['bpn_line_table_heading']='Mistari ya bomba';
$ec_lang['bpn_id_tip']='Jina la mstari huu wa bomba. Mistari mingine hurejelea kwake katika safu ya Juu ya Mkondo.';
$ec_lang['bpn_upstream']='Kitambulisho cha Juu ya Mkondo';
// Edited by TGH 2026-09-07
$ec_lang['bpn_upstream_tip']='Kitambulisho cha mstari unaolisha huu. Acha wazi ili kufuata mstari ulio juu yake moja kwa moja (bomba la mfululizo rahisi). Ingiza kitambulisho hapa ili kuchipuka kutoka kwa mstari mwingine.';
$ec_lang['bpn_roughness_tip']='Usuguo wa bomba kwa njia ya msuguano iliyochaguliwa: n ya Manning, C ya Hazen-Williams, au kimo cha usuguo cha Darcy-Weisbach e (urefu). Bomba la plastiki laini la kawaida: n karibu 0.009, C karibu 150, e karibu 0.0015 mm.';
$ec_lang['bpn_demand']='Mahitaji';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_tip']='Mtiririko uliowekwa unaotolewa kwenye ncha ya chini ya mkondo ya mstari huu.';
$ec_lang['bpn_demand_mult']='Kizidishi cha mahitaji';
// Edited by TGH 2026-09-07
$ec_lang['bpn_demand_mult_tip']='Huzidisha mahitaji ya kila mstari kwa wakati mmoja, kwa ajili ya saa ya kilele au ukuaji wa baadaye. Tumia 1 kwa mahitaji kama yalivyoingizwa.';
$ec_lang['bpn_elev_down']='Mwinuko wa CM';
// Edited by TGH 2026-09-07
$ec_lang['bpn_q_line']='Mtiririko wa mstari';
$ec_lang['bpn_q_line_tip']='Jumla ya mtiririko unaobebwa na mstari huu: mahitaji yake yenyewe pamoja na mahitaji yote ya chini ya mkondo unayolisha.';
$ec_lang['bpn_p_down']='Shinikizo la CM';
// Edited by TGH 2026-09-07
// Edited by TGH 2026-09-07
$ec_lang['bpn_p_down_tip']='Kimo cha shinikizo la kipimo kwenye nodi ya chini ya mkondo ya mstari huu. Thamani hasi (iliyowekwa alama) inamaanisha shinikizo lililo chini ya la anga; kagua ubunifu.';
$ec_lang['bpn_sketch_heading']='Mchoro wa Mtandao';
$ec_lang['bpn_source_label']='Chanzo';
$ec_lang['bpn_line_problem']='Mstari huu haujaunganishwa na chanzo: unaelekeza kwa kitambulisho kisichojulikana cha Juu ya Mkondo, unajirejelea wenyewe, unarudia kitambulisho kinachotumiwa na mstari mwingine, au unaunda mzunguko. Mistari isiyounganishwa na chanzo huachwa bila kusuluhishwa.';
$ec_lang['bpn_bad_id_short']='Kitambulisho kibaya';


$ec_lang['bpn_pressure_warn']='Shinikizo dogo/hasi; kagua hali za shinikizo lililo chini ya la anga';
$ec_lang['bpn_pressure_warn_short']='Dogo';
$ec_lang['bpn_notes_1_term']='Mfululizo kwa kawaida, tawi kwa ubaguzi';
// Edited by TGH 2026-09-07
$ec_lang['bpn_notes_1_def']='Ikiwa Kitambulisho cha Juu ya Mkondo kimeachwa wazi, mstari hufuata mstari ulio juu yake kama bomba la mfululizo. Andika kitambulisho cha mstari wa juu ya mkondo ili kuchipuka kutoka kwake. Chaguo-msingi ni bomba la mfululizo; mti hutokea tu pale tawi linapoandikwa.';
$ec_lang['bpn_notes_2_term']='Mitandao yenye matawi tu, bila mizunguko';
$ec_lang['bpn_notes_2_def']='Kila mstari una mstari mmoja tu wa juu ya mkondo (mti). Zana hii haitatui mitandao yenye mizunguko, ambayo huhitaji mbinu za marudio (EPANET au kama hiyo). Kwa kuwa mtandao hauna mizunguko, suluhisho ni la moja kwa moja na sahihi.';
$ec_lang['bpn_notes_3_term']='Hakuna vidhibiti hai vya shinikizo';
$ec_lang['bpn_notes_3_def']='Unaweza kuongeza vali ya upotevu wa ndani uliowekwa (thamani ya k), lakini si vali za kupunguza au kudumisha shinikizo (PRV/PSV). Hali yao ya kufunguka/kufungwa hutegemea mtiririko na shinikizo, jambo ambalo lingelazimisha marudio.';
$ec_lang['bpn_supply2_q']='Mtiririko wa usambazaji 2';
$ec_lang['bpn_supply2_h']='Kimo cha usambazaji 2';
$ec_lang['bpn_supply3_q']='Mtiririko wa usambazaji 3';
$ec_lang['bpn_supply3_h']='Kimo cha usambazaji 3';
$ec_lang['bpn_supply_pt_tip']='Vituo vya hiari vya mkondo wa usambazaji 2 na 3. Ingiza mtiririko na kimo kwa kila kimoja ili kuiga pampu, au chanzo chochote ambacho kimo chake hupungua kadiri kinavyosambaza zaidi; zana husoma kimo kwenye mtiririko wa kubuni. Kituo 1 hapo juu ni kimo tuli wakati mtiririko ni sifuri. Acha 2 na 3 wazi kwa kimo cha hifadhi kisichobadilika.';
$ec_lang['bpn_h_supply']='Kimo cha usambazaji';
$ec_lang['bpn_h_supply_tip']='Kimo cha chanzo kwenye mtiririko wa kubuni, kilichosomwa kutoka kwenye mkondo wa usambazaji. Ni sawa na kimo cha chanzo kilichoingizwa wakati mkondo ni tambarare (hifadhi ya maji).';
$ec_lang['bpn_supply1_h']='Kimo tuli cha usambazaji';
$ec_lang['lpn_main_menu']='Mtandao wa Usambazaji Maji';
$ec_lang['lpn_main_title']='Uigaji wa Bure Mtandaoni wa Mtandao wa Usambazaji Maji kwa Kitatuzi cha EPANET';
$ec_lang['lpn_main_desc']='Uchambuzi wa Mtandao wa Usambazaji Maji: Chora Mtandao wa Bomba wenye Mizunguko au Leta Faili za EPANET';
$ec_lang['lpn_title_units']='Vitengo vya {units}';
$ec_lang['lpn_tool_select']='Chagua';
$ec_lang['lpn_tool_add_junction']='Muunganiko';
$ec_lang['lpn_tool_add_reservoir']='Hifadhi ya Maji';
// A TANK is a separate asset from a reservoir (ROADMAP Task 248, 2026-08-14), not a
// reservoir with a level typed into it. A reservoir never runs down; a tank does. A
// steady-state solve cannot tell them apart, which is exactly why the two need different
// names on screen -- the difference is in what happens next, not in this instant.
$ec_lang['lpn_tool_add_tank']='Tanki';
$ec_lang['lpn_tool_add_pipe']='Bomba';
$ec_lang['lpn_tool_add_pump']='Pampu';
// A VALVE is a LINK, like a pipe and a pump -- it sits in the line between two nodes, not on a
// node (ROADMAP Task 248 phase 2, 2026-08-14). Four types are offered and the page names each one
// by what it does as well as by the abbreviation an engineer already knows, because the letters
// alone teach nobody and the words alone are longer than a modeller wants to read every time.
$ec_lang['lpn_tool_add_valve']='Vali';
$ec_lang['lpn_tool_add_text']='Maandishi';
// Junction and Pipe (Task 719): Tom's WaterCAD command, a junction, a pipe, a junction, a pipe, until Escape.
$ec_lang['lpn_tool_add_chain']='Mnyororo wa Muunganiko na Bomba';
$ec_lang['lpn_tool_vertices']='Kona';
// ---- CUSTOMERS: metered demands, lumped at the nearest node (ROADMAP Task 247) ----
// **THE FEATURE IS CALLED CUSTOMER AND NOTHING A PERSON READS SAYS METER** (Tom, 2026-09-18:
// *"This feature's name is Customer"*, and *"we are changing 'Meter' to 'Customer' all over in
// the interface"*). The key names still say meter and that is deliberate: renaming 26 translated
// files buys nothing a reader can see. A Customer is OURS -- EPANET has no such object, so there
// is no industry term to defer to. Everything hydraulic in these strings is EPANET's own word all
// the same -- demand, junction, pipe -- because inventing language an engineer does not recognise
// has been struck here three times. "Station along the pipe" is the survey word for a distance
// measured along a route, which is what it is.
$ec_lang['lpn_tool_add_meter']='Mteja';
$ec_lang['lpn_tool_add_meter_tip']='Bainisha nukta ya mteja, kisha muunganisho wake: kiungo au kifundo. Mahitaji unayompa mteja huongezwa kwenye kifundo kilicho kwenye ncha ya karibu zaidi ya kiungo hicho.';
$ec_lang['lpn_mode_add_meter']='Mteja: bainisha mahali alipo mteja, kisha chagua bomba au kifundo kinachomhudumia. Au tumia Esc kughairi.';
$ec_lang['lpn_pane_tab_customers']='Wateja';
// The Shape table (Task 779). Closed is a polygon's closure, not a pipe's or valve's status, so it
// is a key of its own and not lpn_field_closed: many languages use different words for the two.
// Points is the column of the Shape's points, "Shape S1, point 2" in lpn_snap_shape_point.
$ec_lang['lpn_pane_tab_shapes']='Vielelezo';
$ec_lang['lpn_pane_shape_closed']='Imefungwa';
$ec_lang['lpn_pane_shape_points']='Nukta';
$ec_lang['lpn_customer_heading']='Mteja {id}';
// ROADMAP Task 247. lpn_field_account and lpn_field_account_tip were DELETED 2026-09-19 (Tom:
// "Didn't I say to trash Account number since they can just make a Custom property for that or
// anything else?" and "Since Customer is a pseudo-node, what if we provide existing properties like
// Description and Tag instead of Account number? Then we aren't inventing something, and we incur no
// language debt."). A customer now carries lpn_field_desc and lpn_field_tag, the two identity
// strings every node and link already uses. Do not re-add an account key: a utility that wants a
// field of its own name makes a custom property.
$ec_lang['lpn_field_meter_demand']='Mahitaji kwa huduma moja';
$ec_lang['lpn_field_meter_count']='Idadi ya huduma';
$ec_lang['lpn_field_meter_total']='Jumla ya mahitaji';
$ec_lang['lpn_field_meter_total_tip']='Jumla inayoongezwa kwenye muunganiko ulioitwa hapa chini.';
$ec_lang['lpn_field_meter_pipe']='Kipengele kilichounganishwa';
$ec_lang['lpn_field_meter_pipe_suggest']='Kipengele kilicho karibu zaidi ni {id}. Andika Kitambulisho chake hapa ili kumuunganisha mteja huyu nacho.';
// Task 247, Tom, 2026-09-25: a service connected exactly to a node reads as a node, never as a
// pipe at station 0 or 100. Shown in place of lpn_field_meter_pipe/station/offset, never beside
// them (renderCustomerFields()).
$ec_lang['lpn_field_meter_node']='Imeunganishwa na';
$ec_lang['lpn_field_meter_node_tip']='Muunganiko ambao mteja huyu ameunganishwa nao. Buruta kidoti cha muunganisho kwenda kwenye bomba ili amhudumie kutoka kituo kando ya bomba hilo badala yake.';
$ec_lang['lpn_meter_pipe_unknown']='Hakuna kitu katika mradi huu kilichoitwa {id}, hivyo mteja ameachwa mahali alipokuwa.';
// ROADMAP Task 247. A customer's demand follows a pattern exactly as a junction's does, so the
// heading is the junction's own whole label reused and only the tip is new: what it says that the
// junction's does not is that the number the pattern multiplies is the TOTAL, count included.
$ec_lang['lpn_meter_pattern_unknown']='Hakuna muundo katika mradi huu ulioitwa {id}, hivyo mteja ameachwa kama alivyokuwa.';
$ec_lang['lpn_meter_placed']='Mteja {id} ameongezwa. Andika maelezo na mahitaji yake kwenye jedwali la Wateja, au mchague katika hali ya Chagua ili kufungua kisanduku cha sifa zake.';
$ec_lang['lpn_field_meter_pipe_tip']='Kipengele ambacho huduma ya mteja huyu inaunganishwa nacho. Andika Kitambulisho cha kipengele kingine hapa au kwenye jedwali la Wateja ili kukibadilisha, au buruta nukta ya muunganisho hadi kipengele kingine.';
$ec_lang['lpn_field_meter_station']='Nafasi kando ya bomba (%)';
$ec_lang['lpn_field_meter_station_tip']='Umbali kando ya bomba hadi muunganisho wa huduma, kama asilimia ya bomba kutoka kifundo chake cha kwanza hadi cha pili. 0 iko ncha moja na 100 iko ncha nyingine. Duara lililo kwenye bomba hufanya kitu hicho hicho kwa kishale.';
$ec_lang['lpn_field_meter_offset']='Mkengeuko kutoka kwenye bomba';
$ec_lang['lpn_field_meter_offset_tip']='Chanya ni upande wa kulia wa bomba ukitazama kutoka kifundo chake cha kwanza kuelekea cha pili. Kuandika thamani hapa kunaweza kumhamisha mteja kwenda upande mwingine wa bomba kuu, na daima huweka mstari wa huduma sawia na bomba kuu.';
$ec_lang['lpn_field_meter_lumped']='Imeongezwa kwenye kifundo';
$ec_lang['lpn_field_meter_lumped_tip']='Kifundo kilicho karibu zaidi; mahitaji ya mteja huyu huongezwa hapo.';
$ec_lang['lpn_node_customers']='Mahitaji ya wateja';
$ec_lang['lpn_node_customers_tip']='Orodha ya wateja walioongezwa hapa kwa sababu hiki kilikuwa kifundo chao cha karibu zaidi. Mahitaji ya wateja ni nyongeza ya mahitaji mengine yaliyoorodheshwa hapa. Mteja huhaririwa mahali alipo kwenye ramani au kwenye jedwali la Wateja.';
$ec_lang['lpn_node_customers_sum']='{total} {unit} kutoka kwa Wateja ({n})';
$ec_lang['lpn_customer_detached']='⚠ Mteja huyu hajaunganishwa na bomba lolote, hivyo mahitaji yake hayamo kwenye majibu. Mfute, au chora bomba kisha umhamishie juu yake.';
$ec_lang['lpn_customer_fixed_head']='⚠ Ncha iliyo karibu ya bomba hilo ina uso wa maji usiobadilika, hivyo mahitaji haya hayaathiri uigaji.';
$ec_lang['lpn_customer_node_inactive']='Mteja huyu amekabidhiwa muunganiko ambao haufanyi kazi katika senario hii, kwa hiyo mahitaji yake hayamo katika utatuzi.';
$ec_lang['lpn_customer_detached_count']='Wateja wasioungwa na bomba ({n}). Mahitaji yao hayajahesabiwa.';
$ec_lang['lpn_meter_pick_pipe']='Sasa chagua bomba au kifundo kinachomhudumia mteja huyu. Mteja hubaki mahali ulipomweka. Bonyeza Escape kughairi.';
$ec_lang['lpn_inp_export_flat_customers']='Faili la EPANET halina wateja. Mahitaji ya wateja wa mradi huu ({n}) huandikwa kama safu ya mahitaji kwenye muunganiko ambao kila mteja ameunganishwa nao, ikipewa jina kwa kitambulisho cha mteja. Faili halirekodi mteja mwenyewe: mahali alipo, bomba linalomhudumia, mahali kando ya bomba hilo huduma inapounganishwa, au huduma ngapi anazowakilisha. Taarifa hiyo inabaki kwenye mradi; hifadhi faili la mradi ili kuiweka.';

$ec_lang['lpn_area_hint_window_start']='Bainisha kona moja ya dirisha.';
$ec_lang['lpn_area_hint_window_go']='Bainisha kona iliyo kinyume ili kumaliza.';
$ec_lang['lpn_area_hint_lasso_start']='Bainisha nukta ya kuanzia mstari wa nje.';
$ec_lang['lpn_area_hint_lasso_go']='Sogeza ili kuchora mstari wa nje. Bainisha nukta ya mwisho ili kumaliza.';
$ec_lang['lpn_area_hint_polygon_start']='Bainisha kona ya kwanza ya eneo la poligoni. Bofya mara mbili ili kumaliza.';
$ec_lang['lpn_area_hint_polygon_go']='Bainisha kila kona. Bofya mara mbili kwenye ya mwisho ili kumaliza.';
// Tom, 2026-09-08, his own sentence: *"Hold Shift during selection to preserve the existing
// selection set and toggle (add/remove) affected assets."* Reworded so "toggle" needs no gloss.
$ec_lang['lpn_area_hint_shift']='Shikilia Shift wakati unachagua ili kuendelea na uchaguzi uliopo, ukiongeza au kuondoa (kubadilisha hali) unachochagua.';
// On a finger a window or a lasso is press, drag, lift (Tom, 2026-09-08); the polygon keeps its
// taps and its own two sentences above.
$ec_lang['lpn_area_hint_touch_start']='Bonyeza kwenye ramani na uburute kuzunguka unachotaka, kisha uondoe kidole.';
$ec_lang['lpn_area_hint_touch_go']='Buruta kuzunguka unachotaka, kisha uondoe kidole ili kumaliza.';
// The bubble's own dismissal (Tom, 2026-09-08: *"we better make the area help bubble
// dismissable with a 'Show this' checkbox"*). His words, unchanged. The way back is the
// Settings row below, because a checkbox that hides the box it sits in cannot undo itself.
$ec_lang['lpn_area_hint_show']='Onyesha hii';
$ec_lang['lpn_multi_title']='{n} zimechaguliwa';
$ec_lang['lpn_multi_varies']='Tofauti';
$ec_lang['lpn_multi_applied']='Weka {prop} kwenye {n}.';
$ec_lang['lpn_multi_no_fields']='Hivi havina chochote kinachoweza kuwekwa pamoja hapa.';
$ec_lang['lpn_pane_pasted']='Seli zilizobandikwa ({n}). Seli zisizobadilishwa ({skipped}).';
// Added after "This network has none of these yet." on an empty table, which is where a paste lands.
$ec_lang['lpn_pane_paste_here']='Chagua eneo hili na ubandike safu mlalo kutoka kwenye lahajedwali ili kuziongeza.';
// Asked before a paste as plain text (Ctrl+Shift+V, the one paste that can change IDs) would change the ID of {n} rows
// that already exist; the buttons are Paste and Cancel. Tom asked it to say what will happen (2026-12-21).
$ec_lang['lpn_pane_paste_ids_differ']='Vitambulisho ambavyo ubandikaji huu hubadilisha ({n}). Bofya Bandika ili kubadilisha majina ya safu mlalo hizo. Bofya Ghairi ili kutobadilisha chochote.';
// A paste that would add rows is refused whole when any row fails. {reasons} is one or more of the
// Row sentences below, each naming the row of the pasted block, counted from 1.
$ec_lang['lpn_pane_paste_refused']='Hakuna kilichobandikwa. {reasons}';
$ec_lang['lpn_pane_paste_more']='Safu mlalo zenye matatizo zisizoonyeshwa hapa: {n}.';
$ec_lang['lpn_pane_paste_no_id']='Safu mlalo {row}: safu mlalo mpya inahitaji kitambulisho.';
$ec_lang['lpn_pane_paste_bad_id']='Safu mlalo {row}: kitambulisho {id} kina nafasi au alama ya nukuu ndani yake.';
$ec_lang['lpn_pane_paste_id_taken']='Safu mlalo {row}: kitambulisho {id} kinatumika tayari.';
$ec_lang['lpn_pane_paste_id_twice']='Safu mlalo {row}: kitambulisho {id} kimetumika mara mbili kwenye kibandiko hiki.';
// {first} and {second} are the project's two coordinate names, such as Latitude and Longitude.
$ec_lang['lpn_pane_paste_no_position']='Safu mlalo {row}: kifundo kipya kinahitaji {first} na {second} zote mbili.';
$ec_lang['lpn_pane_paste_no_ends']='Safu mlalo {row}: kiungo kipya kinahitaji kifundo cha Kutoka na kifundo cha Kwenda.';
$ec_lang['lpn_pane_paste_no_node']='Safu mlalo {row}: kifundo {id} bado hakipo. Bandika vifundo vyako kwanza, kisha viungo vyako.';
$ec_lang['lpn_pane_paste_same_ends']='Safu mlalo {row}: Kutoka na Kwenda ni kifundo kile kile.';
// {text} is what was pasted and {col} is the column heading, with its unit, such as Diameter (in).
$ec_lang['lpn_pane_paste_bad_cell']='Safu mlalo {row}: {text} si {col} sahihi.';
// A new Text's position, the same rule paste-creates-rows gives a new node ({first}/{second} are
// the project's two coordinate names).
$ec_lang['lpn_pane_paste_text_no_position']='Safu mlalo {row}: Maandishi mapya yanahitaji {first} na {second} zote mbili.';
// {id} is what the Text table's own Attached to cell named.
$ec_lang['lpn_pane_paste_no_anchor']='Safu mlalo {row}: {id} si kifundo wala bomba katika mtandao huu bado. Bandika hicho kwanza, kisha Maandishi haya.';
$ec_lang['lpn_pane_paste_customer_no_position']='Safu mlalo {row}: Mteja mpya anahitaji {first} na {second} zote mbili.';
$ec_lang['lpn_pane_paste_shape_no_points']='Safu mlalo {row}: Kielelezo kipya kinahitaji Nukta zake.';
// {pair} is the Points heading's own pair in this project's axis words: X/Y, N/E or Lat/Lon.
$ec_lang['lpn_pane_paste_shape_bad_points']='Safu mlalo {row}: {text} si orodha ya nukta. Andika kila nukta kama {pair}, ukitumia nukta (.) kama alama ya desimali, na utenganishe nukta kwa |.';
$ec_lang['lpn_pane_paste_shape_closed_few']='Safu mlalo {row}: Kielelezo kilichofungwa kinahitaji angalau nukta tatu.';
$ec_lang['lpn_pane_paste_no_customer_ref']='Safu mlalo {row}: Mteja mpya anahitaji bomba au kifundo kilichounganishwa.';
$ec_lang['lpn_pane_paste_no_pipe']='Safu mlalo {row}: bomba {id} bado halipo. Bandika mabomba yako kwanza, kisha wateja wako.';
$ec_lang['lpn_pane_paste_no_customer_node']='Safu mlalo {row}: kifundo {id} bado hakipo. Bandika miunganiko yako kwanza, kisha wateja wako.';
$ec_lang['lpn_pane_paste_customer_node_no_pipe']='Safu mlalo {row}: kifundo {id} hakina bomba ambalo Mteja anaweza kuambatanishwa nalo.';
$ec_lang['lpn_pane_filled']='Seli zilizojazwa chini ({n}). Seli zisizobadilishwa ({skipped}).';
$ec_lang['lpn_pane_filldown']='Jaza chini';
$ec_lang['lpn_pane_delete_element']='Futa kipengele';
$ec_lang['lpn_pane_delete_elements']='Futa vipengele';
$ec_lang['lpn_pane_fill_none']='Hakuna kitu katika uteuzi huu kinachoweza kujazwa chini.';
$ec_lang['lpn_pane_ctrlenter_filled']='Seli zilizojazwa ({n}). Seli zisizobadilishwa ({skipped}).';
$ec_lang['lpn_pane_hide_col']='Ficha safu hii';
$ec_lang['lpn_pane_hide_cols']='Ficha safu hizi';
$ec_lang['lpn_pane_show_all_cols']='Onyesha safu zote';
$ec_lang['lpn_pane_sort_asc']='Panga kwa kupanda';
$ec_lang['lpn_pane_sort_desc']='Panga kwa kushuka';
$ec_lang['lpn_pane_manage_cols']='Simamia safu…';
$ec_lang['lpn_pane_manage_cols_title']='Simamia safu';
$ec_lang['lpn_pane_manage_cols_show']='Onyesha';
$ec_lang['lpn_pane_manage_cols_up']='Hamisha juu';
$ec_lang['lpn_pane_manage_cols_down']='Hamisha chini';
$ec_lang['lpn_pane_manage_cols_top']='Hamisha mwanzoni';
$ec_lang['lpn_pane_manage_cols_bottom']='Hamisha mwishoni';
$ec_lang['lpn_pane_manage_cols_width']='Upana (em)';
$ec_lang['lpn_pane_width_tip']='Upana wa safu wima huhifadhiwa kwenye kivinjari hiki, si kwenye mradi. Bofya mara mbili kigawanyaji cha safu wima ili kurejesha upana chaguo-msingi.';
$ec_lang['lpn_pane_colmenu_tip']='Ficha au simamia safu';
$ec_lang['lpn_tool_area_window']='Chagua dirisha';
$ec_lang['lpn_tool_area_lasso']='Chagua kitanzi';
$ec_lang['lpn_tool_area_polygon']='Chagua poligoni';
$ec_lang['lpn_tool_delete']='Futa';
$ec_lang['lpn_tool_zoom_extent']='Onyesha Yote';
$ec_lang['lpn_tool_zoom_selection']='Kuza hadi Uteuzi';
$ec_lang['lpn_tool_zoom_window']='Kuza Eneo';
$ec_lang['lpn_zoom_in']='Kuza';
$ec_lang['lpn_zoom_out']='Punguza';
$ec_lang['lpn_field_text_bold']='Maandishi mazito';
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
$ec_lang['lpn_field_text_anchor']='Imeambatanishwa na';
$ec_lang['lpn_field_text_align']='Mpangilio mlalo';
$ec_lang['lpn_field_text_align_left']='Kushoto';
$ec_lang['lpn_field_text_align_center']='Katikati';
$ec_lang['lpn_field_text_align_right']='Kulia';
$ec_lang['lpn_field_text_valign']='Mpangilio wima';
$ec_lang['lpn_field_text_valign_top']='Juu';
$ec_lang['lpn_field_text_valign_middle']='Katikati';
$ec_lang['lpn_field_text_valign_bottom']='Chini';
$ec_lang['lpn_field_text_rotation']='Pembe (nyuzi)';
$ec_lang['lpn_field_text_match_pipe']='Elekeza kulingana na pembe ya kiungo cha karibu';
$ec_lang['lpn_field_text_flip']='Geuza 180°';
// A Text object may follow a junction, reservoir or tank, or a station along a pipe, pump or
// valve (Task 502). This row names what it is following. OUR VOCABULARY: the element is a Text.
$ec_lang['lpn_field_text_attached']='Imeambatanishwa na';
// **THE TIP CARRIES THE MISSING ROWS** (Tom, 2026-09-08: *"in its properties, there are no
// alignment selectors. An old text does have alignment selectors."*). A Text placed near a node or
// a pipe follows it, and an attached Text is not offered the two alignment rows (his own 2026-08-18
// ruling: the leader decides). Nothing said so, so two Texts that look alike offered different
// controls; this row already states the attachment, so it is where the consequence belongs.
$ec_lang['lpn_field_text_attached_tip']='Maandishi haya yaliwekwa karibu vya kutosha na kipengele hivi kwamba yanakifuata, hivyo yanahamia pamoja na kipengele hicho na yana kiongozi. Maandishi kwenye kiongozi hupata mpangilio wake wa mlalo na wima kutoka upande ulioegemea, ndiyo maana safu hizo mbili hazitolewi wakati yameambatanishwa.';
// **A JUNCTION'S OWN EMITTER, THE ROW THAT WAS MISSING** (Task 191; Tom, 2026-09-08: *"emitter
// coeff. ... should be under Node properties."*). EPANET states the coefficient per junction and
// the exponent once for the whole model, which is why only the second had a control.
// runtime: units appended -- the page writes the flow and pressure unit tokens after the label, so
// the value names no unit itself.
$ec_lang['lpn_field_emitter']='Mgawo wa kituo cha maji';
$ec_lang['lpn_field_emitter_tip']='Mtoko wa ziada unaotegemea shinikizo, kwa ajili ya kinyunyizio, mtoko wazi, au uvujaji uliogeuzwa kuwa mfano. Mtiririko unaotolewa ni mgawo huu ukizidishwa na shinikizo lililoinuliwa kwa kipeo cha kituo cha maji, ambacho hupangwa mara moja kwa mtandao mzima chini ya Mipangilio, Hesabu, Hidroliki. Acha wazi kwenye muunganiko wa kawaida.';
$ec_lang['lpn_field_elev']='Mwinuko';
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
$ec_lang['lpn_field_head']='Kimo';
// 'head' is a documented trap term in glossary.json (anatomical head; pressure). The tip says
// outright that it is a height and not a pressure, which is the exact confusion the glossary's
// avoid list guards against.
$ec_lang['lpn_field_head_tip']='Kiwango cha uso wa maji katika hifadhi, kilichopimwa kama kimo, si kama shinikizo. Acha wazi ili uso wa maji uwe kwenye mwinuko wa hifadhi.';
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
$ec_lang['lpn_field_tank_base_elev']='Mwinuko wa sakafu';
$ec_lang['lpn_field_tank_base_elev_tip']='Mwinuko wa sakafu ya tanki, ambapo kina cha maji na ujazo hupimwa. Ukiachwa wazi, sakafu iko kwenye mwinuko wa ardhi.';
$ec_lang['lpn_tank_ground_elev_tip']='Mwinuko wa ardhi mahali tanki lilipo. Shinikizo kwenye tanki hupimwa kutoka hapa, kama kwenye muunganiko.';
$ec_lang['lpn_field_tank_level']='Kina cha awali';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_level_tip']='Kina cha maji yaliyosimama tangani, kikipimwa kutoka sakafu ya tanki kwenda juu. Uso wa maji ni mwinuko wa sakafu ya tanki pamoja na kina hiki.';
$ec_lang['lpn_field_tank_minlevel']='Kina cha chini kabisa cha maji';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_minlevel_tip']='Kina cha maji ambapo tanki huchukuliwa kuwa tupu, kikipimwa kutoka sakafu ya tanki kwenda juu.';
$ec_lang['lpn_field_tank_maxlevel']='Kina cha juu kabisa cha maji';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_maxlevel_tip']='Kina cha maji ambapo tanki huchukuliwa kuwa imejaa, kikipimwa kutoka sakafu ya tanki kwenda juu.';
$ec_lang['lpn_field_tank_diameter']='Kipenyo cha tanki';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_tank_diameter_tip']='Upana wa tanki kutoka upande mmoja hadi mwingine. Uko katika vitengo vile vile vya mwinuko, si vitengo vya kipenyo cha bomba. Huamua kiasi cha maji kinachoshikiliwa na kina fulani.';
// 'head' is a documented trap term in glossary.json. This tip names it as a level, which is the
// same guard lpn_field_head_tip carries for the reservoir.
// Edited by TGH 2026-09-07
$ec_lang['lpn_tank_head_tip']='Mwinuko wa uso wa maji tangani: mwinuko wa sakafu pamoja na kina cha maji.';
$ec_lang['lpn_close']='Funga';
// The corner buttons beside every standing box's X (Task 441). Each is an icon-only button, so the
// value is its name: the hover tip and the screen reader's label at once. Auto-hide is a toggle and
// says its state through aria-pressed, so one wording serves both states (AutoCAD's own word).
$ec_lang['lpn_dock_left']='Weka upande wa kushoto wa ramani';
$ec_lang['lpn_dock_right']='Weka upande wa kulia wa ramani';
$ec_lang['lpn_dock_float']='Elea';
$ec_lang['lpn_dock_autohide']='Ficha kiotomatiki';
// The property popup's own name, in its drag bar (Tom, 2026-09-08: *"maybe the right title is
// 'Properties'"*). It names the BOX, not the element in it: lpn_popup_title below the bar carries
// the element's id and its rename box, and the two are read one under the other.
$ec_lang['lpn_popup_boxtitle']='Sifa';
// What a docked Properties box says while nothing is selected: it stays in its dock (Tom, 2026-10-07).
$ec_lang['lpn_popup_none']='Hakuna kilichochaguliwa. Chagua kipengele kwenye ramani ili kuona sifa zake.';
$ec_lang['lpn_empty_hint']='Tumia Faili, Mradi Mpya ili kufungua mfano. Au anza kwa kuongeza hifadhi ya maji, muunganiko, na bomba kutoka kwenye upau wa zana.';
// ROADMAP Task 647, Tom 2026-09-13: a project with elements, none of which the current view can
// see, reads exactly like a lost project unless something says otherwise. Shown in a centred
// overlay on the map (see #lpn_offscreen_notice in Looped-Network.php), paired with a "Zoom to
// fit" button that reuses lpn_tool_zoom_extent rather than a second copy of that string.
$ec_lang['lpn_offscreen_intact']='Mtandao wako uko salama.';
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
$ec_lang['lpn_examples_welcome']='Karibu kwenye uigaji wa mtandao wa usambazaji maji, ukitumia kitatuzi cha EPANET';
$ec_lang['lpn_examples_heading']='Fungua nakala ya mfano';
$ec_lang['lpn_examples_sub']='Kila mfano hufunguka kama nakala. Uhariri na uhifadhi, au fungua nakala mpya ili kuanza tena.';
$ec_lang['lpn_examples_open']='Fungua';
$ec_lang['lpn_examples_menu']='Fungua mfano…';
$ec_lang['lpn_examples_blank']='Au anzia hapa';
// The SAME exit, worded for the other way in, is lpn_close (Task 699 merged its own 'Close' key
// into it). Opened from File the user already has work on screen, so "start with a blank map"
// reads as "discard it" and they do not dare press the only button that leaves (Tom, 2026-08-17:
// "I can't back out of the gallery... I am forced to open an example"). Closing never touches a
// project either way.
$ec_lang['lpn_examples_size']='Vifundo {nodes}, viungo {links}';
$ec_lang['lpn_examples_failed']='Mifano haikuweza kupakiwa. Tumia Faili, Mradi Mpya ili kuanza mchoro.';
$ec_lang['lpn_examples_loading']='Inapakia mifano…';
// Two new Help rows (Tom, 2026-08-14). "Fix something" is a VERB, which is the point: it invites
// the small correction people actually send -- a wrong word, a bad number -- rather than sounding
// like a request for money or code, which is what "Contribute" reads as to most visitors. It opens
// contact.php, the same place the old page-bottom invitation went.
$ec_lang['lpn_help_fix']='Rekebisha kitu';
$ec_lang['lpn_help_notes']='Maelezo kuhusu ukurasa huu';
$ec_lang['lpn_guide_about_heading']='Kuhusu kikokotoo hiki';
$ec_lang['lpn_guide_group_from']='Kutoka {menu}';
$ec_lang['lpn_guide_menu_named']='Menyu ya {menu}';
// **THE NEW BOX, TASK 745** (Tom, 2026-09-29: reorganize Help into three groups, with a new
// "Tables and Hotkeys" box gathering all table help and all keyboard shortcuts). One key names
// both the Help row and the box's own title bar, the same pattern lpn_help_notes already carries
// for the Notes box.
$ec_lang['lpn_help_hotkeys']='Jedwali na Vitufe vya Mkato';
// **THE USER GUIDE** (Tom, 2026-10-06: "Maybe items 2 and 3 combined into a simple User Manual or
// whatever the 2026 thing is?"; Ida's design). Names both the Help row and the box's title bar. It
// replaces lpn_help_hotkeys and the Help > Toolbar fly-out (lpn_help_icons, which still heads the
// box's Toolbar section).
$ec_lang['lpn_help_manual']='Mwongozo';
// The Guide's contents rail, its search, its Boxes section and the "?" in every box's title bar.
$ec_lang['lpn_guide_contents']='Yaliyomo';
$ec_lang['lpn_guide_rail_hide']='Ficha yaliyomo';
$ec_lang['lpn_guide_rail_show']='Onyesha yaliyomo';
$ec_lang['lpn_guide_search']='Tafuta kwenye mwongozo';
$ec_lang['lpn_guide_boxes_heading']='Visanduku';
$ec_lang['lpn_guide_boxes_intro']='Kila kisanduku kinaweza kuhamishwa, kubadilishwa ukubwa, kuwekwa kushoto au kulia mwa ramani, au kufungwa. Alama ya ? kwenye upau wa kichwa cha kisanduku hufungua msaada wake.';
// Tom's own wording, 2026-10-07 (his typo "to not" corrected). Below lpn_guide_boxes_intro.
$ec_lang['lpn_guide_boxes_autohide']='Kielekezi kikiondoka, kisanduku kisicho na mwelekeo hujificha baada ya muda mfupi. Kisanduku chenye mwelekeo hujificha unapobofya nje yake, kubonyeza Esc, au kutoka ndani yake kwa Tab huku kielekezi kikiwa kwingine.';
$ec_lang['lpn_guide_box_help']='Msaada wa kisanduku hiki';
// A Boxes entry whose box shares its name with a section of the Guide ("Screenshot"), in the Guide
// only, so its Contents list does not show one word twice. Keep {box} as it is.
$ec_lang['lpn_guide_box_named']='Kisanduku cha {box}';
// Above the Toolbar rows, shown only while some are dimmed (on a phone, or Calculate while
// Recalculate automatically is on): a grey name otherwise reads as a disabled button.
$ec_lang['lpn_guide_dimmed']='Jina lililofifishwa ni kitufe ambacho kwa sasa kimefichwa kwenye upau wa zana.';
// One entry in the Guide's Boxes section for each box, shown by the "?" in its title bar. Fire flow,
// Critical assets, and Demand scaling carry theirs in lpn_ff_intro and the keys that follow it.
$ec_lang['lpn_guide_text_popup']='Huonyesha sifa za kipengele kilichochaguliwa, au za vipengele kadhaa vilivyochaguliwa. Kisanduku hufunguka kando ya uteuzi au mahali kilipohamishwa mara ya mwisho. Thamani iliyohaririwa hubadilisha mtandao papo hapo, na lebo ya kipengele kwenye ramani na kidirisha cha Majedwali husasishwa pamoja nacho. Matokeo yaliyokokotolewa huonyeshwa kama safu za kusoma tu na hayawezi kuhaririwa.';
$ec_lang['lpn_guide_text_find_popup']='Hutafuta vipengele vinavyokidhi sharti, kama vile kila bomba lililo dogo kuliko inchi 8 au kila muunganiko ulio chini ya psi 40, na linaweza kubadilisha sifa moja kwenye vyote kwa operesheni moja. Litumie kukagua modeli kabla haijatatuliwa (mwinuko unaokosekana, kipenyo kilichoingizwa katika kitengo kisicho sahihi), kuorodhesha maeneo yenye matatizo baada ya kutatuliwa (shinikizo la chini, kasi ya juu), na kufanya marekebisho moja kwenye vipengele vingi.\n\nOrodha za Cha kutafuta, Sifa, Sharti na Thamani hujenga sharti moja na kuliandika kama mstari wa maandishi kwenye kisanduku cha Hoja. Mstari huo pia unaweza kuhaririwa moja kwa moja, na orodha hufuata. Hoja ambayo orodha haziwezi kuielezea, kama vile masharti mawili yaliyounganishwa kwa AU, huficha orodha hadi kitufe cha Tumia vidhibiti badala yake kibofywe. Ili kutafuta, bonyeza Enter kwenye kisanduku cha Hoja au bofya kitufe cha Tafuta.';
$ec_lang['lpn_guide_text_settings_box']='Hushikilia mipangilio ya mradi uliofunguliwa na ya kivinjari hiki, iliyopangwa katika sehemu. Chagua Maji, Mipangilio ili kukifungua. Vitufe viwili, Rudisha chaguo-msingi na Anza upya, huiweka upya. Kisanduku kinaweza kutafutwa: andika neno moja au zaidi kwenye Tafuta mipangilio ili kuorodhesha mipangilio inayotaja maneno yote tu. Nafasi na ukubwa wa kisanduku hiki huhifadhiwa kwenye kivinjari hiki pekee.';
$ec_lang['lpn_guide_text_library_box']='Hushikilia miundo, mikondo, aina za bomba, orodha za viungio, vidhibiti, na kanuni za mradi, kila kimoja katika sehemu yake. Chagua Maji, Maktaba ili kukifungua. Kipengele hurejelea muundo, mkondo, aina ya bomba, au orodha ya viungio kwa kitambulisho cha kipengee hicho, na kipengee hicho huundwa, huhaririwa, na hufutwa hapa. Vyote huhifadhiwa pamoja na mradi, na Tengua hubatilisha uhariri uliofanywa hapa. Nafasi na ukubwa wa kisanduku huhifadhiwa kwenye kivinjari hiki pekee.';
$ec_lang['lpn_guide_text_energy_box']='Huripoti matumizi ya nishati, nguvu ya kilele na gharama ya kila pampu katika uigaji wa kipindi kirefu wa mwisho, kwa kutumia ufanisi wa kila pampu na bei ya nishati iliyowekwa chini ya Mipangilio, Nishati. Kinahitaji Muda wote wa kuendesha kwenye Mipangilio na mtandao uliotatuliwa. Hakibadilishi mtandao.';
$ec_lang['lpn_guide_text_contour_box']='Hudhibiti mchoro wa kontua unaochorwa kwenye ramani kutoka sifa ya kifundo iliyochaguliwa katika Paka rangi vifundo kwa, kwa mpangilio wa rangi uliochaguliwa katika Mipangilio, Taswira, Rangi za vifundo: kujaza na uwazi wake, umbali ambao rangi hufika kutoka kila bomba, na muda wa mistari ya kontua na lebo zake. Ikichaguliwa Hakuna rangi, hakuna sifa ya kuchora na hakuna kinachochorwa. Onyesha mchoro huchora au kuficha mchoro na haubadilishi mpangilio mwingine wowote; rangi za vifundo hubaki kama zilivyo. Hubadilisha onyesho tu, si mtandao.';
$ec_lang['lpn_guide_text_scncmp_box']='Hutatua kila senario iliyowekewa alama katika Senario: msimamizi, zote isipokuwa alama ziwe zimeondolewa, kutoka nakala ya mchoro, na huweka kwenye jedwali kwa kila moja idadi ya thamani maalum, kizidishi cha mahitaji, muda wote wa kuendesha, hatua ya muda ya kihaidroliki, shinikizo la chini kabisa, na kasi ya juu kabisa. Chagua Maji, Ripoti, Ulinganisho wa senario ili kukifungua. Ulinganisho huanza kisanduku kinapofunguka na huanza tena baada ya kila uhariri kikiwa wazi.\n\nHaubadilishi mradi, na senario iliyo wazi huachwa kama ilivyokuwa.';
$ec_lang['lpn_guide_text_rptbox']='Huonyesha ripoti ya maandishi iliyoandikwa na injini ya EPANET kwa uigaji wa kipindi kirefu wa mwisho, ikiwa ni pamoja na maonyo yake na muhtasari wa mtandao. Kila uigaji wa kipindi kirefu huibadilisha; utatuzi wa wakati mmoja haubadilishi, na uhariri huacha ripoti ya awali mahali pake.';
$ec_lang['lpn_guide_text_status_box']='Huorodhesha, kwa mpangilio wa muda, kila badiliko katika uigaji wa kipindi kirefu wa mwisho: pampu, vali au bomba kufunguka au kufungwa, tanki kuanza kujaa au kutoka, au kuwa limejaa au tupu, na hatua yoyote ya muda isiyofikia muunganiko kikamilifu. Mabadiliko pekee ndiyo huorodheshwa, si kila hatua ya muda.';
$ec_lang['lpn_guide_text_full_box']='Huorodhesha kila kifundo na kila kiungo katika kila hatua ya muda ya kuripoti, katika vitengo vinavyoonyeshwa kwenye kidirisha cha Majedwali. Bila uigaji wa kipindi kirefu, huonyesha suluhisho la sasa la wakati mmoja. Kupakua au kuchapisha hubeba kila hatua ya muda, na jedwali huonyesha moja kwa wakati.';
$ec_lang['lpn_guide_text_calib_box']='Hulinganisha faili la vipimo vya uwandani na matokeo yaliyokokotolewa katika maeneo na nyakati zile zile, faili moja kwa kila kigezo. Faili hushikiliwa kwa kipindi cha sasa pekee na halihifadhiwi pamoja na mradi.';
$ec_lang['lpn_guide_text_hotkeys_popup']='Mwongozo wa mtumiaji. Sehemu zake ni Kutumia mwongozo wa mtumiaji, Upau wa zana, Menyu, Ramani, Picha ya skrini, Majedwali, Visanduku, Kuhusu kikokotoo hiki, na Maelezo kuhusu ukurasa huu. Upau wa zana na Menyu huorodhesha kila kitufe cha upau wa zana na kila safu ya menyu pamoja na njia yake ya mkato ya kibodi, Visanduku vina ingizo kwa kila kisanduku, na sehemu zingine zinaeleza ukurasa unachofanya. Kuchagua safu hukuonyesha kidhibiti hicho kilipo; hakiiendeshi kamwe. Bonyeza Ctrl+K ili kutafuta, au bonyeza / wakati mwongozo wa mtumiaji una mwelekeo. Ctrl+K haitafuti wakati swali liko wazi.';
// The Find and replace chapter beyond its opening paragraphs, in the Guide's Boxes section
// (Tom, 2026-10-07). Each _def is HTML: keep the tags. A query inside <code> runs as written in
// English on a page in any language; translate it with the words the Find box shows in your
// language, or leave it in English. Asset IDs (60, 247, 330) and the numbers are measured on Net1
// and Net3 by dev/lpn-spike/user-guide-find-harness.js: never change them in translation.
$ec_lang['lpn_guide_find_query_term']='Lugha ya hoja';
$ec_lang['lpn_guide_find_query_def']='<table class="lpn-notes-table"><tbody><tr><td><code>Scope.Property condition value</code></td><td>Sharti moja. Cha kutafuta ni Vyote, Muunganiko, Hifadhi ya Maji, Tanki, Bomba, Pampu, Vali, Maandishi, Mteja, au Chanzo. Sifa ni ingizo lolote kwenye orodha ya <strong>Sifa</strong> kwa kitu hicho cha kutafuta.</td></tr><tr><td>Masharti</td><td>sawa na, kubwa kuliko, ndogo kuliko, ina, n za juu zaidi, n za chini zaidi, na tupu. Sharti la ina hutumika kwa maandishi pekee. Katika n za juu zaidi na n za chini zaidi, n ni hesabu, kama katika 5 za juu zaidi. Kisanduku cha <strong>Thamani</strong> kikiwa tupu, au n ikiwa herufi n yenyewe, kama katika <code>Pipe.Velocity n highest</code>, vipengele 10 huorodheshwa. Sharti la tupu hupata vipengele visivyo na thamani kwa sifa hiyo. Muunganisho una masharti manne na hauhitaji thamani.</td></tr><tr><td>Thamani</td><td>Nambari huingizwa bila kitengo chake, katika kitengo kinachoonyeshwa kwenye <strong>Sifa</strong> na kidirisha cha <strong>Majedwali</strong>: 40, si 40 psi. Maandishi, ikiwa ni pamoja na kitambulisho, hufungwa kwa alama za nukuu moja au mbili: <code>\'60\'</code>.</td></tr><tr><td>NA, AU, na mabano</td><td>NA hutathminiwa kabla ya AU, na mabano hupanga masharti pamoja. NOT haipatikani.</td></tr><tr><td>Tahajia</td><td>Herufi kubwa na ndogo hazitofautishwi. Maneno ya Kiingereza hukubaliwa katika kila lugha, kwa hiyo hoja iliyonakiliwa kutoka mwongozo huu hufanya kazi kwenye ukurasa wa lugha yoyote.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_examples_term']='Mifano kwenye Net3';
$ec_lang['lpn_guide_find_examples_def']='<p>Fungua mfano wa Net3 ili kufuata haya. Shinikizo liko katika psi na kasi katika ft/s.</p><table class="lpn-notes-table"><tbody><tr><td><code>Everything.ID equal to \'60\'</code></td><td>Muunganiko 60 na Bomba 60. Muunganiko na bomba vinaweza kuwa na kitambulisho kimoja, kwa hiyo utafutaji wa kitambulisho chini ya Vyote unaweza kurudisha kipengele zaidi ya kimoja.</td></tr><tr><td><code>Junction.Pressure below 40</code></td><td>Miunganiko 10, 40, 50, 20 na 153, shinikizo la chini zaidi kwanza. Muunganiko 10 uko -0.6 psi, shinikizo hasi linalohitaji kupitiwa.</td></tr><tr><td><code>Pipe.Velocity 5 highest</code></td><td>Mabomba 60, 125, 329, 123 na 149, kasi ya juu zaidi kwanza. Bomba 60 hubeba 9.3 ft/s.</td></tr><tr><td><code>Junction.Pressure below 20 OR Pipe.Velocity above 5</code></td><td>Miunganiko 10, 20, 40 na 50, na Mabomba 60, 125 na 329: shinikizo la chini na kasi za juu katika orodha moja.</td></tr><tr><td><code>Junction.Pressure below 40 AND Junction.Elevation above 100</code></td><td>Miunganiko 10, 20, 40 na 50, shinikizo la chini kwenye ardhi ya juu. Masharti yote mawili lazima yahusu aina ile ile ya kipengele: <code>Junction.Pressure below 40 AND Pipe.Velocity above 3</code> haipati chochote, kwa sababu hakuna kipengele ambacho ni muunganiko na bomba kwa wakati mmoja.</td></tr><tr><td><code>Pipe.Closed equal to \'closed\'</code></td><td>Bomba 330, bomba pekee lililofungwa kwenye faili la Net3.</td></tr><tr><td><code>Junction.Connectivity no open path to a source</code></td><td>Hakuna chochote, faili linavyosambazwa. Bomba 247 likiwa limefungwa (tazama Badilisha na Tengua), Miunganiko 215, 217, 219 na 225: miunganiko ambayo mpasuko kwenye Bomba 247 ungeiacha bila maji. Kurudia hili kwa kila bomba ni uchambuzi wa umuhimu.</td></tr></tbody></table>';
$ec_lang['lpn_guide_find_results_term']='Matokeo, uteuzi, na Majedwali';
$ec_lang['lpn_guide_find_results_def']='<p>Vipengele vinavyolingana huorodheshwa chini ya kitufe cha <strong>Tafuta</strong>. Kubwa kuliko na n za juu zaidi huorodhesha thamani ya juu zaidi kwanza, ndogo kuliko na n za chini zaidi thamani ya chini zaidi kwanza, na masharti mengine huorodhesha kwa thamani iliyopatikana, kisha kwa kitambulisho. Hoja yenye NA au AU huorodhesha vifundo, kisha viungo, kila kimoja kwa kitambulisho. Mlinganisho mmoja huonyeshwa kwenye ramani mara moja. Chagua safu ili kuweka ramani katikati ya kipengele hicho. Ikiwa hakuna kilichochaguliwa, kipengele hicho pia huchaguliwa; ikiwa kuna kilichochaguliwa, kipengele huangaziwa na uteuzi haubadilishwi. Shift+bofya au Ctrl+bofya safu ili kuiongeza kwenye uteuzi au kuiondoa. <strong>Tafuta</strong> haichagui mlinganisho wote yenyewe.</p><p>Kitufe cha <strong>Chuja kwenye jedwali la sasa</strong> hutumia hoja ile ile kwenye kidirisha cha <strong>Majedwali</strong>. Kila jedwali ambalo hoja inalihusu huonyesha safu zinazolingana pekee, na hoja pamoja na idadi ya safu juu yake. Ili kuchagua mlinganisho wote kwenye ramani, chagua safu hizo kisha uchague <strong>Chagua kwenye ramani</strong> kutoka menyu ya kubofya kulia. Kichujio cha jedwali hakihifadhiwi pamoja na mradi na huisha ukurasa unapopakiwa upya. Safu iliyohaririwa hadi isilingane tena hubaki kwenye jedwali, ikiwa imefifishwa na kuwekewa alama ya onyo, hadi kitufe cha <strong>Chuja kwenye jedwali la sasa</strong> kibonyezwe tena.</p>';
$ec_lang['lpn_guide_find_replace_term']='Badilisha na Tengua';
$ec_lang['lpn_guide_find_replace_def']='<p>Sehemu ya <strong>Badilisha vilivyopatikana</strong> ya kisanduku huandika sifa moja kwenye kila kipengele ambacho hoja ilipata. Chagua sifa kwenye orodha ya <strong>Sifa ya kubadilisha</strong>, andika thamani mpya kwenye kisanduku cha <strong>Thamani mpya</strong> katika kitengo kinachoonyeshwa, kisha bofya kitufe cha <strong>Badilisha</strong>. Kisanduku kisha hueleza ni vipengele vingapi vingebadilika, bila kuhesabu vile ambavyo tayari vina thamani mpya. Bofya kitufe cha <strong>Vibadilishe</strong> ili kutekeleza mabadiliko, au <strong>Ghairi</strong>. <strong>Tengua</strong> moja hurudisha ubadilishaji wote.</p><p>Mfano kwenye Net1: <code>Pipe.Diameter below 10</code> hupata Mabomba 31, 122, 113 na 121. Chagua <strong>Kipenyo</strong>, andika 10, kisha bofya <strong>Badilisha</strong>; kisanduku huonyesha "Badilisha vipengele 4?". Bofya <strong>Vibadilishe</strong> ili kuweka mabomba yote manne kuwa inchi 10. <strong>Tengua</strong> moja huyarudisha kuwa inchi 6 na 8.</p><p>Mfano kwenye Net3: <code>Pipe.ID equal to \'247\'</code> hupata Bomba 247. Chagua <strong>Imefungwa</strong> kwenye orodha ya <strong>Sifa ya kubadilisha</strong>, chagua <strong>Imefungwa</strong> tena kwenye orodha ya <strong>Thamani mpya</strong>, kisha bofya <strong>Badilisha</strong>, halafu <strong>Vibadilishe</strong>, ili kufunga bomba kwa mfano wa muunganisho ulio juu. <strong>Tengua</strong> hulifungua tena.</p><p><strong>Badilisha</strong> linahitaji aina moja ya kipengele, kwa hiyo chini ya Vyote, chagua kwanza aina ya kipengele kwenye orodha ya <strong>Cha kutafuta</strong>. Katika senario nyingine isiyo Msingi, ubadilishaji huhifadhiwa kwenye senario hiyo, kama uhariri ule ule kwenye <strong>Sifa</strong> ungehifadhiwa. Pale mwinuko wa Mapbox unapopatikana, <strong>Mwinuko</strong> unaweza kubadilishwa kutoka DEM ya Mapbox badala ya thamani iliyoandikwa.</p>';
$ec_lang['lpn_guide_find_notes_def']='<ul><li>Thamani hulinganishwa kwa usahihi kamili na kuorodheshwa kwa tarakimu nne za desimali. Sawa na mara chache hulingana na matokeo yaliyokokotolewa; tumia kubwa kuliko na ndogo kuliko.</li><li>Shinikizo, kimo, mtiririko, kasi na matokeo mengine ni yale ya ukokotoaji wa mwisho. Mpangilio wa <strong>Kokotoa upya kiotomatiki</strong> ukiwa umezimwa, huelezea mtandao kama ulivyokuwa wakati wa <strong>Kokotoa</strong> ya mwisho.</li><li>Kubwa kuliko na ndogo kuliko kwenye maandishi hutumia mpangilio wa kamusi, na nambari kwa mpangilio wa nambari: kwenye Net1, <code>Junction.ID above \'20\'</code> hupata Miunganiko 21, 22, 23, 31 na 32.</li><li>Chini ya <strong>Vyote</strong>, Kitambulisho, <strong>Maelezo</strong>, <strong>Tagi</strong> na <strong>Muunganisho</strong> pekee ndizo hutolewa. Chagua aina ya kipengele kwenye orodha ya <strong>Cha kutafuta</strong> ili kuona orodha kamili ya sifa zake.</li><li>Kipengele cha Maandishi hakina kitambulisho. <strong>Tafuta</strong> kwa maneno yake, kama katika <code>Text.Text contains \'pump\'</code>.</li><li>Masharti manne ya <strong>Muunganisho</strong> kwa kifundo ni hakuna viungo kwenye kifundo, hakuna viungo wazi kwenye kifundo, hakuna njia ya kiungo kuelekea chanzo, na hakuna njia wazi kuelekea chanzo. Chanzo ni hifadhi ya maji au tanki.</li></ul>';
// The Scenarios chapter, in the entry for the Scenario manager box (Task 785). Written from the code of
// feat/bentley-interop and held by dev/lpn-spike/user-guide-scenarios-harness.js. The box's own help
// (lpn_sm_help, Tom's wording of 2026-10-16) comes first in the entry; nothing here restates or
// contradicts it. Terms follow the Find and replace chapter's pattern.
$ec_lang['lpn_guide_scn_use_term']='Senario ni za nini';
$ec_lang['lpn_guide_scn_use_def']='<p>Senario huhifadhi miundo mingi, mwonekano mwingi, au hali nyingi katika mradi mmoja, kama vile siku ya wastani, siku ya juu kabisa, saa ya kilele, picha ya kuwasilishwa kwenye ripoti, bomba kuu lililotolewa kwenye huduma, au badala inayopendekezwa. Mtandao huchorwa mara moja, katika senario ya Msingi. Kila senario nyingine hushikilia thamani zake maalum tu, yaani thamani zinazotofautiana na senario inayorithi kutoka kwake, na husoma kila kitu kingine kutoka kwa senario hiyo. Kwa hiyo uhariri wa Msingi hufikia kila senario ambayo haijabadilisha thamani hiyo.</p><p>Mradi mpya huanza na senario sita zilizotayarishwa: 1. Jaribio la mtiririko: Tuli, 2. Jaribio la mtiririko: Kati, 3. Jaribio la mtiririko: Upeo, 4. Siku ya wastani, 5. Siku ya upeo, na 6. Saa ya kilele. Ni senario za kawaida zinazoweza kubadilishwa jina, kuhaririwa, na kufutwa. Kila moja huanza na thamani moja maalum, kizidishi chake cha mahitaji: 1 kwa majaribio ya mtiririko na Siku ya wastani, 2 kwa Siku ya upeo, na 3 kwa Saa ya kilele. Vizidishi hivi ni vishikilia nafasi vya kubadilishwa na thamani za mfumo unaoigwa. Mradi uliofunguliwa kutoka faili, ikiwemo kila mfano, au ulioletwa kutoka faili la EPANET una Msingi pekee.</p><p>Mtiririko wa moto hukaguliwa kwa <strong>Uchambuzi wa mtiririko wa moto</strong>, unaojaribu kila muunganiko au miunganiko iliyochaguliwa. Siku ya upeo ndiyo senario ambayo kwa kawaida huwa wazi inapoendeshwa.</p>';
$ec_lang['lpn_guide_scn_open_term']='Senario iliyo wazi';
$ec_lang['lpn_guide_scn_open_def']='<p>Kitufe cha <strong>Senario</strong> kwenye mstari wa hali chini ya ramani hutaja senario iliyo wazi na kuhesabu thamani zake maalum, kama katika Senario: Msingi | <strong>Idadi ya thamani maalum</strong>: 0. Kibofye, au chagua <strong>Maji</strong>, <strong>Senario</strong>, ili kubadili senario au kuongeza, kunakili, kubadilisha jina, au kufuta moja. Kila senario kwenye orodha huonyesha idadi ya thamani zake maalum kwenye mabano, na alama ya tiki iko kwenye ile iliyo wazi. Safu ya <strong>Senario: msimamizi</strong> hufungua mti wa senario na mbadala, au orodha ya senario pekee wakati <strong>Hali ya msingi</strong> ina alama.</p><p>Mchoro, lebo, <strong>Sifa</strong>, <strong>Majedwali</strong>, na matokeo yote ni vya senario iliyo wazi, na ukurasa hutatua senario iliyo wazi tu. <strong>Ulinganisho wa senario</strong>, ulioelezwa kwenye ingizo lake, hutatua nyingine kutoka nakala. Senario iliyo wazi huhifadhiwa pamoja na mradi.</p>';
$ec_lang['lpn_guide_scn_marks_term']='Mahali thamani maalum zinapoonekana';
$ec_lang['lpn_guide_scn_marks_def']='<p>Kwenye ramani, kipengele chenye thamani maalum katika senario iliyo wazi huzungushiwa pete ya rangi ya kaharabu, na kipengele kinachorithi thamani maalum kutoka senario mzazi au mbadala huzungushiwa pete ya mstari wa kijivu uliokatika. Kwa mahitaji, kipenyo, usuguo, mgawo wa upotevu mdogo (wa ndani), na urefu, pete huonekana tu wakati <strong>Mipangilio</strong>, <strong>Taswira</strong>, <strong>Lebo za vifundo</strong> au <strong>Lebo za viungo</strong> inaonyesha thamani hiyo kwenye ramani; thamani maalum ya sifa nyingine yoyote huwa na pete yake kila wakati. Katika <strong>Majedwali</strong>, seli yenye thamani iliyowekwa na senario iliyo wazi ina nukta imara na mshale ulioelezwa hapa chini upande wake wa kushoto, na hufanya kazi kama zinavyofanya katika <strong>Sifa</strong>. Kidokezo chake huonyesha mbadala unaoishikilia, kama katika Mbadala wa Kimwili: Bomba kuu kubwa. <strong>Onyesha senario</strong>, kwenye menyu ya seli ya jedwali, huorodhesha kila kipengele mara moja kwa kila senario.</p><p>Kila safu ya <strong>Sifa</strong> ambayo senario inaweza kuibadilisha ina alama upande wake wa kushoto. Nukta imara humaanisha senario iliyo wazi ina thamani maalum; ibofye ili kuiondoa. Mshale juu ya nukta imara husukuma thamani maalum juu: ibofye, na baada ya uthibitisho unaoeleza mahali thamani inapokwenda, huondolewa hapa na kuingizwa katika senario mzazi. Nukta tupu humaanisha thamani imerithiwa; ibofye ili kuifanya thamani inayoonyeshwa kuwa thamani maalum. Pembetatu humaanisha senario zilizo chini ya hii zina thamani maalum; ibofye ili kuondoa thamani zao maalum, baada ya uthibitisho. Chini ya safu yenye thamani maalum kuna kile ambacho Ondoa hurejesha, kama katika Ondoa hurejesha 18 in, thamani katika Msingi. Kisanduku cha <strong>Mipangilio</strong> kina nukta imara na pembetatu tu, kwa sababu kuandika thamani hapo ndiko kunakotengeneza thamani maalum.</p><p>Ili kuficha pete, ondoa alama ya <strong>Onyesha alama za thamani maalum kwenye ramani</strong> katika <strong>Mipangilio</strong>, <strong>Ukurasa</strong>, au chagua <strong>Ramani</strong>, <strong>Ramani safi</strong>. Zote mbili huhifadhiwa kwenye kivinjari hiki, si kwenye mradi. <strong>Majedwali</strong> huashiria thamani maalum kwa vyovyote.</p>';
$ec_lang['lpn_guide_scn_make_term']='Kutengeneza na kuondoa thamani maalum';
$ec_lang['lpn_guide_scn_make_def']='<p>Senario isiyo Msingi ikiwa wazi, uhariri wa thamani ambayo senario zinaweza kuibadilisha huhifadhiwa kama thamani maalum katika senario iliyo wazi, bila kujali unafanyikaje: kuandika kwenye <strong>Sifa</strong>, kuhariri seli kwenye <strong>Majedwali</strong>, <strong>Badilisha</strong> kwenye <strong>Tafuta na ubadilishe</strong>, kuburuta kifundo au kuingiza viwianishi vyake, <strong>Badilisha aina</strong> (aina mpya ndiyo thamani maalum), au <strong>Bandika sifa kwenye uteuzi</strong>. Mpangilio ulioandikwa kwenye kisanduku cha <strong>Mipangilio</strong> huhifadhiwa kama thamani maalum senario zinapoweza kubadilisha mpangilio huo. Msingi haubadilishwi. Katika Msingi, uhariri huo huo hubadilisha mtandao wenyewe na kufikia kila senario ambayo haijabadilisha thamani hiyo.</p><p><strong>Futa</strong> hufanya kazi tofauti. Katika senario, <strong>Futa</strong> haiondoi kipengele kilichopo katika Msingi. Hukifanya kipengele kisifanye kazi katika senario iliyo wazi, na kipengele hicho kikiwa kifundo, hufanya mabomba yake pia yasifanye kazi, na ujumbe unasema hivyo. Kipengele bado kiko kwenye mchoro na katika senario zingine. Kipengele kilichochorwa wakati senario iko wazi hakifanyi kazi katika Msingi na kinafanya kazi katika senario hiyo, na <strong>Futa</strong> katika senario hiyo hukiondoa. Kufuta kipengele katika Msingi pia hufuta thamani zake maalum katika kila senario, baada ya swali linalozihesabu. Kielelezo hufuata kanuni ileile kama kipengele. Wateja si wa senario yoyote na hufutwa moja kwa moja.</p><p>Safu ya <strong>Kidhibiti cha thamani maalum</strong> katika orodha ya <strong>Senario</strong> hufungua orodha ya kila thamani maalum ya senario iliyo wazi kwa kategoria, kila moja kando ya thamani iliyorithiwa inayoibadilisha. Grafu ya mfululizo wa muda kwenye ramani ambayo senario ilifungua, ilihamisha, au ilibadilisha ni safu yake yenyewe. Weka alama kwenye safu kisha bofya <strong>Ondoa thamani maalum zilizochaguliwa</strong>, bofya <strong>Ondoa thamani maalum</strong> kwenye safu moja, au bofya <strong>Ondoa thamani zote maalum</strong>. Kila thamani kisha hurudi kwenye thamani iliyorithiwa, na <strong>Tengua</strong> hubatilisha. Chagua kitambulisho kwenye orodha ili kwenda kwenye kipengele kwenye ramani. Nukta kwenye <strong>Sifa</strong> na safu ya <strong>Ondoa thamani maalum</strong> kwenye menyu ya seli ya <strong>Majedwali</strong> huondoa thamani moja maalum kwa wakati mmoja.</p>';
$ec_lang['lpn_guide_scn_scope_term']='Senario inachoweza na isichoweza kubadilisha';
$ec_lang['lpn_guide_scn_scope_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Sifa</strong></td><td>Kila sifa ya kifundo au kiungo isipokuwa zilizoorodheshwa hapa chini, ikiwemo nafasi yake, kama inafanya kazi, na aina yake (<strong>Badilisha aina</strong>). Maandishi yanaweza kubadilisha maneno yake, nafasi, ukubwa, mpangilio, herufi nzito, pembe, na kama yanaonyeshwa. Kielelezo kinaweza kubadilisha kama kinaonyeshwa. Sifa maalum inaweza kubadilishwa kila wakati. Sifa hushikiliwa katika kategoria <strong>Kimwili</strong>, <strong>Mahitaji</strong>, <strong>Uwashaji wa vipengele</strong>, <strong>Mipangilio ya awali</strong>, <strong>Kiambato</strong>, <strong>Mtiririko wa moto</strong>, <strong>Gharama ya nishati</strong>, <strong>Sifa maalum</strong>, Maandishi, <strong>Uwasilishaji</strong>, na <strong>Ukokotoaji</strong>.</td></tr><tr><td><strong>Mipangilio</strong></td><td>Mipangilio iliyohifadhiwa pamoja na mradi, isipokuwa iliyoorodheshwa hapa chini: chaguo za ukokotoaji (kwa mfano kizidishi cha mahitaji, muda wote wa kuendesha, hatua ya muda ya kihaidroliki, na njia ya msuguano), muundo wa mahitaji wa chaguo-msingi, thamani zinazopewa vipengele vipya, na mipangilio ya uwasilishaji (ukubwa, rangi, lebo, kontua, mwonekano wa ramani, na grafu za mfululizo wa muda kwenye ramani).</td></tr><tr><td><strong>Sawa katika kila senario</strong></td><td>Kitambulisho, <strong>Maelezo</strong>, na <strong>Tagi</strong> ya kipengele; vifundo vya mwisho na kona za kiungo; Wateja na Vielelezo; vipimo na mfumo wa viwianishi; na yaliyomo kwenye <strong>Maktaba</strong> (miundo, mikondo, aina za bomba, orodha za viungio, vidhibiti, na kanuni). Uhariri wa yoyote kati ya haya hubadilisha kila senario. Senario inaweza kukielekeza kipengele kwenye mkondo, aina ya bomba, orodha ya viungio, au muundo tofauti, lakini haiwezi kubadilisha kilichomo ndani yake.</td></tr></tbody></table>';
$ec_lang['lpn_guide_scn_example_term']='Mfano kwenye Net1';
$ec_lang['lpn_guide_scn_example_def']='<p>Fungua mfano wa Net1. Ulinganisho ulio hapa chini pia huorodhesha senario za mfano wenyewe, Siku ya juu, Saa ya kilele, na watoto wao wa mpasuko wa bomba kuu, ambazo hazitumiki hapa. Chagua <strong>Maji</strong>, <strong>Senario</strong>, <strong>Senario mpya…</strong>, andika Bomba kuu kubwa, kisha bofya <strong>Sawa</strong>. Chagua Bomba 10 kwenye ramani na uingize 24 kwa <strong>Kipenyo</strong> kwenye <strong>Sifa</strong>; Msingi una inchi 18, zinazoonyeshwa chini ya sehemu kama Senario ya Msingi: 18. Chagua Msingi kwenye orodha ya <strong>Senario</strong>, chagua <strong>Senario mpya…</strong> tena, andika Siku ya juu 1.8, na uingize 1.8 kwa <strong>Kizidishi cha mahitaji</strong> katika <strong>Mipangilio</strong>, <strong>Ukokotoaji</strong>, <strong>Haidroliki</strong>. Kisha chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Ulinganisho wa senario</strong>.</p><table class="lpn-notes-table"><tbody><tr><td></td><td></td><td></td><td colspan="3"><strong>Shinikizo la chini kabisa</strong></td><td colspan="3"><strong>Kasi ya juu kabisa</strong></td></tr><tr><td><strong>Senario</strong></td><td><strong>Idadi ya thamani maalum</strong></td><td><strong>Kizidishi cha mahitaji</strong></td><td><strong>Muunganiko</strong></td><td><strong>Shinikizo (psi)</strong></td><td><strong>Muda (hr)</strong></td><td><strong>Kiungo</strong></td><td><strong>Kasi (ft/sec)</strong></td><td><strong>Muda (hr)</strong></td></tr><tr><td>Msingi</td><td>0</td><td>1</td><td>N32</td><td>108</td><td>14:00</td><td>L11</td><td>2.76</td><td>16:00</td></tr><tr><td>Bomba kuu kubwa</td><td>1</td><td>1</td><td>N32</td><td>109</td><td>14:00</td><td>L11</td><td>2.87</td><td>16:00</td></tr><tr><td>Siku ya juu 1.8</td><td>1</td><td>1.8</td><td>N32</td><td>15.78</td><td>9:00</td><td>L10</td><td>3.49</td><td>9:00</td></tr></tbody></table><p>Muda wote wa kuendesha ni 24:00 katika zote, kwa hiyo kila shinikizo la chini kabisa na kasi ya juu kabisa ni kiwango kikubwa au kidogo zaidi cha siku nzima, wakati unaoonyeshwa. Bomba kuu kubwa huongeza shinikizo la chini kabisa kwa takriban psi 1. Kizidishi cha 1.8 hulishusha hadi 15.78 psi saa 9:00, na kasi ya juu kabisa huhamia Bomba 10. Kila senario ina thamani moja maalum, na Msingi huhifadhi thamani zake.</p>';
$ec_lang['lpn_guide_scn_notes_term']='Mambo ya kuzingatia';
$ec_lang['lpn_guide_scn_notes_def']='<ul><li>Thamani maalum inayolingana na thamani iliyorithiwa bado ni thamani maalum. Inahesabiwa, na <strong>Kidhibiti cha thamani maalum</strong> huiashiria (sawa).</li><li><strong>Hali ya msingi</strong> ni mpangilio wa kivinjari hiki, si wa mradi. Imezimwa kwa mradi ambao senario na mbadala zake haiwezi kuzionyesha. Mbadala na <strong>Senario: msimamizi</strong> zimeelezwa chini ya Jinsi senario na mbadala zinavyofanya kazi na Jinsi ya kusimamia senario, juu ya ingizo hili.</li><li><strong>Tengua</strong> huhifadhi hatua 20. Kila hatua hurejesha senario na senario iliyo wazi pamoja na mchoro, kwa hiyo kuongeza, kubadilisha jina, na kufuta senario kunaweza kutenguliwa.</li><li>Kuhamisha faili la EPANET huandika senario iliyo wazi tu, pamoja na thamani na nafasi za vifundo ambazo senario hiyo husoma. Senario zenyewe hurekodiwa kwenye faili la mradi pekee.</li></ul>';
// The Scenario comparison chapter beyond its opening paragraphs (lpn_guide_text_scncmp_box), copied into
// the box's entry by renderGuideBoxes() from <template id="lpn_guide_more_lpn_scncmp_box">. Task 785.
$ec_lang['lpn_guide_cmp_cols_term']='Jedwali lina nini';
$ec_lang['lpn_guide_cmp_cols_def']='<table class="lpn-notes-table"><tbody><tr><td>Senario</td><td>Jina la senario. Senario iliyo wazi huwekewa alama (iliyo wazi sasa).</td></tr><tr><td><strong>Idadi ya thamani maalum</strong></td><td>Thamani maalum za senario yenyewe, zilizohesabiwa kama kwenye orodha ya <strong>Senario</strong>. Chaguo la ukokotoaji kama kizidishi cha mahitaji huhesabiwa kama moja, na thamani maalum inayolingana na iliyorithiwa huhesabiwa.</td></tr><tr><td><strong>Kizidishi cha mahitaji</strong>, <strong>Muda wote wa kuendesha</strong>, <strong>Hatua ya muda ya kihaidroliki</strong></td><td>Thamani ambazo senario ilitatuliwa kwazo, zake yenyewe au za mradi. Senario ya hali thabiti huonyesha kistari kwa hatua ya muda.</td></tr><tr><td><strong>Shinikizo la chini kabisa</strong>: <strong>Muunganiko</strong>, <strong>Shinikizo</strong>, <strong>Muda (hr)</strong></td><td>Shinikizo la chini kabisa kwenye muunganiko, katika safu tatu: kitambulisho cha muunganiko, shinikizo, na wakati linapotokea. Hifadhi za maji na matanki hazijumuishwi kwa sababu kila moja ina kimo kisichobadilika.</td></tr><tr><td><strong>Kasi ya juu kabisa</strong>: Kiungo, <strong>Kasi</strong>, <strong>Muda (hr)</strong></td><td>Kasi ya juu kabisa katika bomba au vali, katika safu tatu: kitambulisho cha kiungo, kasi, na wakati inapotokea. Pampu hazijumuishwi.</td></tr></tbody></table>';
$ec_lang['lpn_guide_cmp_run_term']='Senario za hali thabiti na za kipindi kirefu';
$ec_lang['lpn_guide_cmp_run_def']='<p>Senario yenye <strong>Muda wote wa kuendesha</strong> mkubwa kuliko 0 huendeshwa katika kipindi chote kupitia injini ya EPANET. Shinikizo lake la chini kabisa na kasi yake ya juu kabisa ni viwango vikubwa na vidogo zaidi katika kila hatua ya muda, kila kimoja kikionyeshwa pamoja na wakati wake. Senario yenye <strong>Muda wote wa kuendesha</strong> wa 0 hutatuliwa kwa wakati mmoja. Muda wote wa kuendesha ni mojawapo ya chaguo ambazo senario inaweza kuzibadilisha, kwa hiyo jedwali moja linaweza kuwa na aina zote mbili.</p>';
$ec_lang['lpn_guide_cmp_notes_def']='<ul><li>Senario isiyoweza kutatuliwa huonyesha sababu badala ya matokeo yake mawili, kwa mfano kwamba muunganiko hauna njia kuelekea chanzo baada ya bomba kufanywa lisilofanya kazi. Senario nyingine bado zinatatuliwa. Senario ambayo haikukaribia suluhisho huonyesha matokeo yake ya mwisho na ujumbe.</li><li>Kizuizi kilicho juu ya jedwali, <strong>Sawa katika kila senario</strong>, kinaeleza njia ya msuguano, vipimo, usahihi, na idadi ya juu kabisa ya majaribio. Mpangilio unaotofautiana kati ya senario huachwa nje ya kizuizi.</li><li>Hakuna kiwango cha kufaulu au kufeli. Soma namba kwa kulinganisha na vigezo vya ubunifu vya mfumo unaoigwa.</li><li>Mfano uliotolewa kwenye ingizo la <strong>Senario: msimamizi</strong> hulinganisha senario kwenye Net1.</li></ul>';
// The Libraries chapter, in the entry for the Libraries box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_library_box">. Written from the code and held by
// dev/lpn-spike/user-guide-library-harness.js.
$ec_lang['lpn_guide_lib_kinds_term']='Kila sehemu ina nini';
$ec_lang['lpn_guide_lib_kinds_def']='<table class="lpn-notes-table"><tbody><tr><td><strong>Miundo</strong></td><td>Orodha ya vizidishi inayojirudia kwa muda wote wa uendeshaji, kizidishi kimoja kwa kila hatua ya muda ya muundo. Muundo mpya ni vizidishi 24 vya 1. Kubandika safu wima ya lahajedwali hujaza kisanduku cha <strong>Vizidishi</strong>. Muundo wa mahitaji wa chaguo-msingi huwekewa alama (chaguo-msingi) na huchaguliwa katika <strong>Mipangilio</strong>, <strong>Ukokotoaji</strong>, <strong>Haidroliki</strong>.</td></tr><tr><td><strong>Mikondo</strong></td><td>Aina nne, zinazochaguliwa kama <strong>Aina ya mkondo</strong>: <strong>Kimo cha pampu</strong>, <strong>Ufanisi wa pampu</strong>, <strong>Ujazo wa tanki</strong>, na <strong>Upotevu wa kimo wa vali</strong>. Nukta huingizwa kwenye gridi inayokubali safu wima ya lahajedwali iliyobandikwa au mistari iliyonakiliwa kutoka faili la EPANET. Mkondo wa kimo cha pampu wenye nukta moja au nukta tatu zinazoanza kwenye mtiririko sifuri hupatanishwa, na mstari wa <strong>Mlingano</strong> huonyesha upatanisho; nukta moja husomwa kama nukta ya kubuni, ikiwa na kimo cha kuzima cha mara 1.33334 ya kimo chake na mtiririko wa juu kabisa wa mara 2 ya mtiririko wake, kama EPANET inavyoisoma. Mkondo mwingine wowote wa kimo cha pampu, na kila aina nyingine, huunganisha nukta zake kwa mistari iliyonyooka. Pampu au vali hutaja mkondo wake kwenye <strong>Sifa</strong>, ambapo chaguo la mwisho katika orodha ya mikondo, <strong>Hariri mikondo…</strong>, hufungua sehemu hii.</td></tr><tr><td><strong>Aina za bomba</strong></td><td>Ufafanuzi wa kipenyo, usuguo, na migawo ya miitikio ambao mabomba kadhaa hurejelea. Sifa inaweza kuachwa tupu kwenye ufafanuzi kisha kuingizwa kwa kila bomba. Kwenye <strong>Sifa</strong>, thamani ambazo aina ya bomba hutaja zimezimwa, na <strong>Ondoa kutoka aina ya bomba</strong> huzinakili kwenye bomba na kuliacha bomba lisitumie aina hiyo.</td></tr><tr><td><strong>Viungio</strong></td><td>Orodha za viungio zenye idadi kwa kila kimoja, zinazojumlishwa kuwa mgawo mmoja wa upotevu mdogo (wa ndani), k, kwa bomba au aina ya bomba. Viungio vinavyotolewa ni kumi na vitatu vilivyo katika Jedwali 3.3 la mwongozo wa mtumiaji wa EPANET 2.2 na <strong>Kiungio kingine</strong>. Kuchagua kimoja hunakili mgawo wake kwenye safu, ambapo unaweza kubadilishwa.</td></tr><tr><td><strong>Vidhibiti</strong></td><td>Kauli moja kila kimoja, kwa sintaksia ya EPANET, kama <code>LINK id OPEN IF NODE id BELOW value</code>. Chini ya kila kimoja, kisanduku hueleza kama kimeeleweka.</td></tr><tr><td><strong>Kanuni</strong></td><td>Mistari kadhaa kila moja, kwa sintaksia ya EPANET: RULE, IF, AND, OR, THEN, ELSE, na PRIORITY. Chini ya kila moja, kisanduku hueleza kama imesomwa.</td></tr></tbody></table>';
$ec_lang['lpn_guide_lib_refs_term']='Kubadilisha jina, kufuta, na kinachorejelea kipengee';
$ec_lang['lpn_guide_lib_refs_def']='<p>Kitambulisho hubadilishwa katika sehemu yake. Kitambulisho tupu, au kitambulisho kilichokwisha kutumika katika sehemu hiyo hiyo, hakikubaliwi. Kubadilisha jina la kipengee huhamisha kila marejeleo yake, katika Msingi na katika kila senario. Kwa muundo, marejeleo ni muundo wa mahitaji wa muunganiko na muundo wa kila kategoria yake ya mahitaji, muundo wa mahitaji wa Mteja, muundo wa kimo wa hifadhi ya maji, muundo wa kasi wa pampu, na muundo wa mahitaji wa chaguo-msingi.</p><p>Muundo unaotumika unaweza kufutwa, na kila marejeleo yake huondolewa. Ikiwa ulikuwa muundo wa mahitaji wa chaguo-msingi, taarifa inasema miunganiko isiyo na muundo sasa inatumia nini. Mkondo, aina ya bomba, au orodha ya viungio inayotumika haifutwi. Ujumbe hutaja vipengele vinavyoitumia, na kila kimoja lazima kipewe mkondo mwingine, au kitenganishwe na aina au orodha hiyo, kwanza.</p>';
$ec_lang['lpn_guide_lib_scn_term']='Maktaba na senario';
$ec_lang['lpn_guide_lib_scn_def']='<p><strong>Maktaba</strong> ni zilezile katika kila senario. Senario inaweza kukielekeza kipengele kwenye mkondo, aina ya bomba, orodha ya viungio, au muundo tofauti, ambayo ni thamani maalum ya kipengele hicho, lakini yaliyomo kwenye kipengee hayabadilishwi na senario. Uhariri wa muundo, mkondo, aina ya bomba, au orodha ya viungio hukibadilisha kwa kila senario, bila kujali senario ipi iko wazi. Vivyo hivyo kwa seti ya vidhibiti: senario huchagua seti ya vidhibiti inayotumia, lakini uhariri wa vidhibiti na kanuni zilizo ndani ya seti hubadilisha seti hiyo kwa kila senario inayoiendesha. Muundo wa mahitaji wa chaguo-msingi ni mpangilio badala ya kipengee, na senario inaweza kuwa na wake yenyewe.</p><p>Kidhibiti au kanuni inayotaja kipengele ambacho hakifanyi kazi katika senario iliyo wazi hupuuzwa katika uendeshaji wa senario hiyo, na kisanduku cha <strong>Maktaba</strong> kinaiorodhesha. Ile inayotaja kipengele ambacho mradi hauna pia hupuuzwa, pamoja na onyo.</p>';
$ec_lang['lpn_guide_lib_ctl_term']='Vidhibiti na kanuni katika uendeshaji';
$ec_lang['lpn_guide_lib_ctl_def']='<p>Kidhibiti ni kauli moja, kwa mfano LINK 10 OPEN AT TIME 1. Kanuni ni kundi la mistari linaloanza na RULE. Maneno muhimu huandikwa kwa Kiingereza bila kujali lugha ya ukurasa, na namba huandikwa katika vipimo vya mradi. <strong>Ongeza kidhibiti</strong> huingiza kauli iliyojengwa kutoka kwenye mtandao huu, tayari kuhaririwa.</p><p>Vidhibiti na kanuni hubadilisha matokeo tu katika uigaji wa kipindi kirefu cha muda, yaani wakati <strong>Muda wote wa kuendesha</strong> ni mkubwa kuliko 0. Suluhisho la hali thabiti halibadilishwi na kimojawapo. Vyote huhifadhiwa pamoja na mradi na huandikwa kwenye faili la EPANET.</p>';
$ec_lang['lpn_guide_lib_import_term']='Kuleta maktaba kutoka mradi mwingine';
$ec_lang['lpn_guide_lib_import_def']='<p><strong>Faili</strong>, <strong>Leta…</strong>, <strong>Maktaba…</strong> hufungua faili lingine la mradi na kunakili maktaba nzima kutoka humo kwenye mradi huu. Kipengee ambacho jina lake limekwisha kutumika hapa huruka na kuorodheshwa, kwa hiyo hakuna kilichopo hapa kinachobadilishwa. Onyo huonyeshwa wakati faili na mradi vinaeleza kiasi kwa vipimo tofauti, na vipengee huletwa kama vilivyoandikwa. <strong>Aina za bomba</strong> zinazorejelea orodha ya viungio ambayo mradi huu hauna huorodheshwa; leta maktaba ya viungio kutoka faili hilo hilo ili kuzitatua.</p>';
$ec_lang['lpn_guide_lib_example_def']='<p>Fungua mfano wa Net1 na uchague <strong>Maji</strong>, <strong>Maktaba</strong>. <strong>Miundo</strong> ina muundo 1, Muundo wa Mahitaji, wenye vizidishi 12 vilivyotenganishwa kwa saa 2:00, vinavyofunika 24:00, ukiwekewa alama (chaguo-msingi). <strong>Mikondo</strong> ina mkondo 1, Mkondo wa Pampu kwa Pampu 9, mkondo wa <strong>Kimo cha pampu</strong> wenye nukta moja, 1500 gpm kwa 250 ft. <strong>Vidhibiti</strong> vina kauli mbili: ya kwanza hufungua Kiungo 9 wakati Kifundo 2 kinaposhuka chini ya 110, na ya pili hukifunga wakati Kifundo 2 kinapopanda juu ya 140. <strong>Kanuni</strong> zina kanuni mbili zinazojaribu wakati wa saa na kiwango cha Tanki 2.</p><p>Chagua <strong>Maji</strong>, <strong>Kokotoa</strong>, kisha <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Mabadiliko ya hali</strong>. Pampu L9 sasa imefungwa saa 10:00, sasa imefunguka saa 15:00, na sasa imefungwa saa 21:00, na Tanki N2 sasa inapungua saa 22:00. Kwenye <strong>Vidhibiti</strong>, badilisha 140 kuwa 135 katika kidhibiti cha pili kisha uchague <strong>Maji</strong>, <strong>Kokotoa</strong> tena. Kufunga kwa mwisho kunahamia 20:00, na Tanki N2 sasa inapungua saa 21:00.</p>';
$ec_lang['lpn_guide_lib_notes_def']='<ul><li>Muundo hujirudia kwa muda wote wa uendeshaji, kwa hiyo si lazima ufunike uendeshaji mzima.</li><li>Faili la EPANET halina mahali pa aina ya bomba wala orodha ya viungio. Faili hubeba namba ambazo kila bomba husoma, na uhamishaji husema mabomba yapi yalifupishwa kuwa namba tu.</li><li>Nafasi na ukubwa wa kisanduku cha <strong>Maktaba</strong> huhifadhiwa kwenye kivinjari hiki. Vipengee huhifadhiwa pamoja na mradi.</li></ul>';
// The Properties chapter, in the entry for the Properties box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_popup">. Held by dev/lpn-spike/user-guide-properties-harness.js.
$ec_lang['lpn_guide_prop_open_term']='Kufungua Sifa';
$ec_lang['lpn_guide_prop_open_def']='<p>Katika hali ya <strong>Chagua</strong>, bofya kifundo, kiungo, Maandishi, au Mteja ili kufungua <strong>Sifa</strong> kando yake, au mahali kisanduku kilipohamishwa mara ya mwisho. Shift-bofya kipengele kingine ili kukiongeza kwenye uteuzi. Vipengele zaidi ya kimoja vikichaguliwa, kisanduku huorodhesha kinachoweza kuwekwa kwa vyote kwa wakati mmoja (angalia Vipengele kadhaa vilivyochaguliwa, hapa chini). Kielelezo hakina kisanduku cha <strong>Sifa</strong>, kwa sababu nukta zake huhaririwa kwenye ramani.</p><p>Menyu ya kubofya kulia ya kifundo au kiungo ina <strong>Nakili sifa</strong>, <strong>Bandika sifa kwenye uteuzi</strong>, na <strong>Grafu ya mfululizo wa muda</strong>. Kwenye skrini ya kugusa, bonyeza na ushikilie kipengele kwa menyu hiyo hiyo. <strong>Grafu ya mfululizo wa muda</strong> inahitaji matokeo ya uigaji wa kipindi kirefu.</p>';
$ec_lang['lpn_guide_prop_edit_term']='Kuhariri thamani';
$ec_lang['lpn_guide_prop_edit_def']='<p>Thamani hutekelezwa sehemu inapokamilishwa, kwa kuiacha au kubonyeza Enter. Husomwa katika kipimo kilichotajwa kwenye lebo yake, bila ubadilishaji, na lebo ya ramani, <strong>Majedwali</strong>, na matokeo hufuata. Thamani zilizokokotolewa ni safu za kusoma tu zisizo na kisanduku cha kuandikia. Kwa kiungo hufuata ingizo zake, na kwa kifundo huwa kati yake. Ni matokeo ya ukokotoaji wa mwisho, wakati unaoonyeshwa, na <strong>Kokotoa upya kiotomatiki</strong> ikiwa imeondolewa alama ni yale ya <strong>Kokotoa</strong> ya mwisho.</p><p>Bomba linalotumia aina ya bomba huonyesha thamani ambazo aina hiyo hutaja zikiwa zimezimwa. Bofya <strong>Ondoa kutoka aina ya bomba</strong> ili kunakili thamani hizo kwenye bomba na kuzihariri hapo.</p>';
$ec_lang['lpn_guide_prop_id_term']='Kitambulisho';
$ec_lang['lpn_guide_prop_id_def']='<p>Kitambulisho huhaririwa kwenye upau wa kichwa. Hakiwezi kuwa na nafasi wala alama ya nukuu, na kitambulisho cha kifundo hakiwezi kuwa kile cha kifundo kingine, wala cha kiungo kuwa kile cha kiungo kingine. Kifundo na kiungo vinaweza kuwa na kitambulisho kimoja. Kitambulisho kilichokataliwa huacha cha zamani mahali pake na kuonyesha ujumbe. Kubadilisha jina la kipengele huhamisha thamani zake maalum za senario pamoja nacho.</p>';
$ec_lang['lpn_guide_prop_scn_term']='Katika senario';
$ec_lang['lpn_guide_prop_scn_def']='<p>Katika senario isiyo Msingi, uhariri wa thamani ambayo senario zinaweza kuibadilisha huhifadhiwa kama thamani maalum ya senario iliyo wazi, na safu huwekewa alama upande wake wa kushoto. Ingizo la <strong>Senario: msimamizi</strong> linaeleza alama na kuorodhesha kilicho sawa katika kila senario: Kitambulisho, <strong>Maelezo</strong>, na <strong>Tagi</strong> ni vya aina hiyo. Mteja hana thamani za senario. Kubadili senario huacha <strong>Sifa</strong> wazi kwenye kipengele hicho hicho, ikionyesha thamani za senario iliyo wazi sasa.</p>';
$ec_lang['lpn_guide_prop_multi_term']='Vipengele kadhaa vilivyochaguliwa';
$ec_lang['lpn_guide_prop_multi_def']='<p>Kichwa husomeka, kwa mfano, 2 zimechaguliwa. Kisanduku kina sehemu moja kwa kila aina ya kipengele kilicho kwenye uteuzi, yenye jina la aina na idadi ya vipengele vyake, kama Mabomba (2), na kila sehemu inaweza kukunjwa. Sehemu huorodhesha sifa ambazo <strong>Majedwali</strong> ina kama safu wima na ambazo zinaweza kuwekwa kwa kila kipengele ndani yake. Matokeo na thamani ambazo aina ya bomba hutaja hazijaorodheshwa. Safu huonyesha thamani ambayo vipengele vinashiriki, au Mbalimbali pale vinapotofautiana.</p><p>Kuandika thamani kwenye safu huiweka kwa kila kipengele cha aina hiyo kwenye uteuzi. Safu isiyoguswa haiandiki chochote. Taarifa inaeleza idadi, kama Imeweka Kipenyo (in) kwa 2., na <strong>Tengua</strong> moja hubatilisha safu nzima. Katika senario isiyo Msingi thamani huhifadhiwa kama thamani maalum.</p>';
$ec_lang['lpn_guide_prop_example_def']='<p>Fungua mfano wa Net1 na ubofye Bomba 10. <strong>Sifa</strong> huorodhesha ingizo kisha matokeo wakati unaoonyeshwa: <strong>Mtiririko</strong> 1866.2 gpm, <strong>Kasi</strong> 2.4 ft/sec, na <strong>Upotevu wa Kimo</strong> 19.12 ft H2O.</p><p>Bofya Bomba 113 na Shift-bofya Bomba 31. Kichwa kinasomeka 2 zimechaguliwa, sehemu moja ni Mabomba (2), na <strong>Kipenyo</strong> kinaonyesha Mbalimbali, kwa sababu Bomba 31 ni in. 6 na Bomba 113 ni in. 8. Ingiza 10 kwa <strong>Kipenyo</strong>. Taarifa inasomeka Imeweka <strong>Kipenyo</strong> (in) kwa 2., mabomba yote mawili ni in. 10, na <strong>Tengua</strong> moja huyarudisha kuwa in. 6 na 8.</p>';
// The Settings chapter, in the entry for the Settings box (Task 785), copied in by renderGuideBoxes() from
// <template id="lpn_guide_more_lpn_settings_box">. Held by dev/lpn-spike/user-guide-settings-harness.js.
$ec_lang['lpn_guide_set_where_term']='Sehemu, na mahali mipangilio inapohifadhiwa';
$ec_lang['lpn_guide_set_where_def']='<p>Orodha iliyo upande wa kushoto wa kisanduku huruka hadi sehemu au kichwa kidogo. Sehemu ni <strong>Taswira</strong> (<strong>Lebo za vifundo</strong>, <strong>Rangi za vifundo</strong>, <strong>Lebo za viungo</strong>, <strong>Rangi za viungo</strong>, <strong>Mteja</strong>, na <strong>Yote</strong>), <strong>Ramani</strong>, <strong>Ukurasa</strong>, <strong>Vipengele</strong> (<strong>Viambishi vya kitambulisho</strong>, <strong>Thamani za kuanzia</strong>, na <strong>Sifa maalum</strong>), <strong>Ukokotoaji</strong> (<strong>Kitatuzi</strong>, <strong>Vitengo</strong>, <strong>Muda</strong>, <strong>Haidroliki</strong>, <strong>Nishati</strong>, na <strong>Ubora wa maji</strong>), na <strong>Shukrani</strong>. Kila kichwa kidogo hueleza kama mipangilio yake <strong>Imehifadhiwa na mradi</strong> au <strong>Imehifadhiwa kwenye kivinjari hiki</strong>. Kila kitu huhifadhiwa pamoja na mradi isipokuwa mipangilio iliyo chini ya <strong>Ukurasa</strong> na safu moja katika <strong>Kitatuzi</strong>, <strong>Onyesha kisanduku cha maendeleo ya usuluhishaji</strong>, ambayo imewekewa alama <strong>Imehifadhiwa kwenye kivinjari hiki</strong> kwenye safu yenyewe.</p><p>Kichupo cha <strong>Mipangilio</strong> katika <strong>Majedwali</strong> huorodhesha mipangilio hiyo hiyo kama safu, zikiwa na <strong>Kategoria</strong> na <strong>Thamani</strong> yake, kwa hiyo mpangilio unaweza pia kupatikana na kukaguliwa huko.</p>';
$ec_lang['lpn_guide_set_search_term']='Kutafuta';
$ec_lang['lpn_guide_set_search_def']='<p>Andika neno moja au zaidi kwenye <strong>Tafuta mipangilio</strong> ili kuorodhesha mipangilio inayotaja maneno yote, kwenye jina au kwenye kidokezo. Neno linalolingana na kichwa huonyesha kila mpangilio ulio chini ya kichwa hicho. Kwa mfano, uzito huorodhesha <strong>Uzito wa alama (0 hadi 1)</strong> na <strong>Uzito wa picha ya nyuma (0 hadi 1)</strong>; uzito alama huorodhesha ya kwanza pekee; na vinyunyizio huorodhesha <strong>Kipeo cha emitter</strong>, ambacho kidokezo chake kinataja vinyunyizio na jina lake halitaji. Utafutaji hauubadilishi mpangilio wowote.</p>';
$ec_lang['lpn_guide_set_scn_term']='Mipangilio katika senario';
$ec_lang['lpn_guide_set_scn_def']='<p>Katika senario isiyo Msingi, thamani iliyoandikwa kwa mpangilio ambao senario zinaweza kuubadilisha huhifadhiwa kama thamani maalum, na safu huwekewa alama ya nukta imara. Pembetatu huashiria mpangilio ambao senario zilizo chini ya iliyo wazi zinaubadilisha. Ingizo la <strong>Senario: msimamizi</strong> huorodhesha mipangilio ipi inaweza kubadilishwa. Vipimo ni vilevile katika kila senario. Rudisha chaguo-msingi hufifishwa nje ya Msingi, na Tumia thamani hizi za vipengele vipya kwa kila kipengele kilichopo hukataliwa huko, kwa sababu hubadilisha mchoro wenyewe.</p>';
$ec_lang['lpn_guide_set_units_term']='Kubadilisha kipimo';
$ec_lang['lpn_guide_set_units_def']='<p>Kila kiasi kina kipimo chake katika <strong>Vitengo</strong>. Thamani katika mradi zinapoingizwa kwa kipimo hicho, kukibadilisha huuliza swali kwanza. <strong>Badilisha</strong> huandika upya namba kwa ubadilishaji, zikizungushwa hadi <strong>Desimali</strong> unazotoa (tupu humaanisha bila kuzungusha), ili mtandao ubaki uleule kimwili; <strong>Tengua</strong> moja hurejesha namba na kipimo. <strong>Dumisha</strong> huacha kila namba kama ilivyoandikwa na kuisoma katika kipimo kipya. <strong>Ghairi</strong> huacha kila kitu kama kilivyokuwa.</p><p>Mfano kwenye Net1: chagua mm kwa <strong>Kipenyo</strong> katika <strong>Vitengo</strong>. Sehemu ikiwa tupu, <strong>Badilisha</strong> huandika upya thamani 13, na Bomba 10 husomeka 457.2 mm. <strong>Dumisha</strong> huacha thamani 13 bila kuzigusa, na Bomba 10 husomeka 18 mm.</p>';
$ec_lang['lpn_guide_set_assets_term']='Vipengele vipya, na kutumia thamani kwa vilivyopo';
$ec_lang['lpn_guide_set_assets_def']='<p><strong>Viambishi vya kitambulisho</strong> na <strong>Thamani za kuanzia</strong> ni kwa vipengele vitakavyochorwa kuanzia sasa. Havibadilishi vipengele vilivyokwisha kuchorwa. <strong>Tumia kwa vyote</strong>, kando ya <strong>Kiambishi cha kitambulisho</strong>, humpa kila kipengele kilichopo cha aina hiyo kitambulisho kinachoanza na kiambishi; kila kimoja huweka namba yake, na kitambulisho kisichoishia na namba hakibadilishwi. Tumia thamani hizi za vipengele vipya kwa kila kipengele kilichopo hubadilisha sifa hizo kwa kila kipengele kilichopo, baada ya swali, lakini kwa sifa ambazo lebo zake zinaonyeshwa kwenye ramani tu. <strong>Tengua</strong> hukibatilisha.</p>';
$ec_lang['lpn_guide_set_reset_term']='Rudisha chaguo-msingi na Anza upya';
$ec_lang['lpn_guide_set_reset_def']='<p>Rudisha chaguo-msingi huuliza kwanza, kisha hurudisha <strong>Viambishi vya kitambulisho</strong>, thamani za vipengele vipya, mipangilio ya kitatuzi, mwonekano wa ramani, nafasi ya kielelezo, na lebo zinazoonekana za mradi uliofunguliwa kwenye thamani zake za awali. Mtandao haubadilishwi, miradi mingine haiathiriwi, na <strong>Tengua</strong> moja hurejesha mipangilio.</p><p><strong>Anza upya</strong> huuliza kwanza, kisha hufuta kila mradi, kila picha ya nyuma, mipangilio yote, na chaguo za vipimo vilivyohifadhiwa kwenye kivinjari hiki, na kupakia ukurasa upya kama mgeni mpya angeuona. Haiwezi kutenguliwa.</p>';
// The Toolbar chapter (Task 785), terms in the Toolbar section above its rows. Held by
// dev/lpn-spike/user-guide-toolbar-harness.js.
$ec_lang['lpn_guide_tb_row_term']='Kusoma safu';
$ec_lang['lpn_guide_tb_row_def']='<p>Kila safu ni kitufe kimoja cha upau wa zana, kwa mpangilio wa upau, na mstari kati ya makundi. Safu huonyesha ikoni ya kitufe, jina, na kidokezo, kisha vitufe vyake. Pale safu ya menyu inapofanya jambo hilo hilo, safu pia huonyesha njia ya menyu baada ya maneno Pia katika. Kubofya safu huelekeza kwenye kitufe kilicho kwenye upau wa zana. Haiendeshi kitufe kamwe. Kitufe kisipokuwa kwenye skrini, safu hufungua safu ya menyu inayofanya jambo hilo hilo.</p>';
$ec_lang['lpn_guide_tb_dim_term']='Majina yaliyofifishwa';
$ec_lang['lpn_guide_tb_dim_def']='<p>Jina lililofifishwa ni la kitufe ambacho hakiko kwenye skrini sasa. Kitufe kilicho kwenye skrini hakififishwi, iwe kinaweza kufanya kazi wakati huo au la. <strong>Kokotoa</strong> hufifishwa wakati <strong>Kokotoa upya kiotomatiki</strong> ina alama, kwa sababu kitufe huonekana tu wakati mpangilio huo umeondolewa alama.</p><p>Kwenye simu katika hali ya wima, vidhibiti vitano tu vya uendeshaji hubaki kwenye upau wa zana. Kila jina lingine hufifishwa, na kubofya moja hufungua safu ya menyu inayofanya jambo hilo hilo. Kitufe cha <strong>Kidirisha cha chini</strong> hakina safu ya menyu, kwa hiyo safu yake inaweza tu kusema kwamba kidhibiti hakiko kwenye skrini.</p>';
$ec_lang['lpn_guide_tb_two_term']='Vitufe vyenye pembetatu kwenye kona';
$ec_lang['lpn_guide_tb_two_def']='<p><strong>Onyesha Yote</strong> na <strong>Chagua dirisha</strong> vina pembetatu ndogo kwenye kona ya chini kulia. Kubonyeza kitufe mara ya pili, bila kubonyeza kingine katikati, huibadilisha: <strong>Onyesha Yote</strong> huwa <strong>Kuza Eneo</strong>, na <strong>Chagua dirisha</strong> hupitia maumbo ya dirisha, kitanzi, na poligoni. Kubofya kona ya <strong>Onyesha Yote</strong> huingia <strong>Kuza Eneo</strong> mara moja, bila kutoshea mwonekano.</p>';
// The Menus chapter (Task 785), two terms after the ruled keys table. Held by dev/lpn-spike/user-guide-menus-harness.js.
$ec_lang['lpn_guide_mn_list_term']='Kusoma orodha ya menyu';
$ec_lang['lpn_guide_mn_list_def']='<p>Orodha huchorwa kutoka kwenye menyu zenyewe: <strong>Faili</strong>, <strong>Hariri</strong>, <strong>Ramani</strong>, <strong>Maji</strong>, na <strong>Msaada</strong>, kila moja chini ya kichwa chake, na safu za menyu ndogo zikiwa zimeingizwa ndani chini ya safu inayoifungua na mstari kati ya makundi. Huacha safu zilizofichwa sasa, vichwa ndani ya menyu, na safu zinazotajwa kwa mradi au kivinjari, kama majina ya senario. Huenda hadi menyu ndogo moja kwa kina, na haina ingizo la menyu ya Lugha. Safu iliyozimwa sasa bado imeorodheshwa, bila alama ya kuonyesha imezimwa. Kubofya safu hufungua menyu na menyu ndogo yenye safu hiyo ikielekezwa. Haiendeshi safu kamwe.</p>';
$ec_lang['lpn_guide_mn_kbd_term']='Menyu kutoka kwenye kibodi';
$ec_lang['lpn_guide_mn_kbd_def']='<p>Herufi zinazofuata Alt+Shift ni vitufe vilivyo kwenye nafasi zisizobadilika, F kwa <strong>Faili</strong>, E kwa <strong>Hariri</strong>, M kwa <strong>Ramani</strong>, W kwa <strong>Maji</strong>, H kwa <strong>Msaada</strong>, na L kwa Lugha, kwenye kila mpangilio wa kibodi na katika kila lugha. Baada ya F10, herufi ya menyu pekee huifungua, na Esc kwenye upau wa menyu hurudisha mwelekeo ulipokuwa.</p><p>Safu ambazo kielekezi pekee kinaweza kuzitumia hazina herufi, na vitufe vya mshale huziruka. Zinajumuisha <strong>Kona</strong>, uteuzi wa maeneo matatu, zana za <strong>Ingiza</strong>, <strong>Kuza Eneo</strong>, na <strong>Picha ya skrini</strong>.</p>';
// The Map chapter (Task 785): terms after the ruled keys table. Held by dev/lpn-spike/user-guide-map-harness.js.
$ec_lang['lpn_guide_map_undo_term']='Tengua na Rudia';
$ec_lang['lpn_guide_map_undo_def']='<p>Ctrl+Z hutengua badiliko la mwisho, na Ctrl+Y au Ctrl+Shift+Z huirudia. Katika seli ya <strong>Majedwali</strong>, vitufe ni vya mradi wakati seli imechaguliwa tu, na ni vya maandishi ya seli mara uandishi unapoanza. Ukurasa huhifadhi hatua 20 za mwisho, kwenye kumbukumbu pekee, na kubadili miradi huzifuta. Hatua hurejesha senario, senario iliyo wazi, na vipimo pamoja na mchoro.</p>';
$ec_lang['lpn_guide_map_del_def']='<p>Delete au Backspace hufuta uteuzi, isipokuwa wakati wa kuandika kwenye sehemu, ambapo kitufe huhariri maandishi ya sehemu hiyo. Bila kitu kilichochaguliwa, Delete huonyesha ujumbe kwamba hakuna kilichochaguliwa, na Backspace haifanyi chochote. <strong>Tengua</strong> moja hubatilisha ufutaji wa vipengele kadhaa. Katika senario isiyo Msingi, Delete haiondoi kipengele kilichopo katika Msingi; ingizo la <strong>Senario: msimamizi</strong> linaeleza inachofanya.</p>';
$ec_lang['lpn_guide_map_esc_term']='Esc';
$ec_lang['lpn_guide_map_esc_def']='<p>Esc inayofunga menyu, orodha kunjuzi, au kisanduku haifanyi kingine chochote. Visanduku vya <strong>Sifa</strong>, <strong>Mipangilio</strong>, na <strong>Maktaba</strong> hufungwa tu wakati mwelekeo uko ndani ya kisanduku na kielekezi kiko juu yake. Bila yoyote kati ya hivyo kuwa wazi, Esc hurudisha zana inayotumika kwenye <strong>Chagua</strong>, na katika <strong>Chagua</strong> huondoa uteuzi. Bomba lililochorwa nusu huhitaji Esc moja kuliacha na ya pili kurudi kwenye <strong>Chagua</strong>. Kwenye sehemu ya kuandikia, Esc ni ya sehemu hiyo.</p>';
$ec_lang['lpn_guide_map_letters_term']='Herufi, tarakimu, na vitufe vya kukuza';
$ec_lang['lpn_guide_map_letters_def']='<p>W huanza <strong>Kuza Eneo</strong>, A huanza kuchagua eneo (kubonyeza A tena hupitia dirisha, kitanzi, na poligoni), na F huchora Kielelezo. Kitufe cha kujumlisha au cha sawa hukuza ndani, na kitufe cha kutoa hukuza nje, kwa hatua moja ya gurudumu. Vitufe hivi na tarakimu 0 hadi 9 havifanyi chochote kwenye ramani kitufe kingine kikivifanya njia ya mkato, kama Ctrl+C, havifanyi chochote wakati wa kuandika kwenye sehemu, na huacha herufi za menyu iliyo wazi kwa safu zake. Tarakimu iliyoandikwa kwenye seli ya <strong>Majedwali</strong> iliyochaguliwa huandika juu ya seli badala ya kuchagua zana.</p>';
// The Tables chapter (Task 785): terms after the two ruled key tables. Held by dev/lpn-spike/user-guide-tables-harness.js.
$ec_lang['lpn_guide_tbl_tabs_term']='Vichupo';
$ec_lang['lpn_guide_tbl_tabs_def']='<p>Ili kufungua kidirisha, bofya kitufe cha <strong>Kidirisha cha chini</strong> au chagua <strong>Maji</strong>, <strong>Majedwali</strong>. Vichupo vyake, kutoka kushoto kwenda kulia, ni <strong>Miunganiko</strong>, <strong>Hifadhi za Maji</strong>, <strong>Matanki</strong>, <strong>Mabomba</strong>, <strong>Pampu</strong>, <strong>Vali</strong>, Maandishi, <strong>Wateja</strong>, <strong>Vielelezo</strong>, <strong>Mipangilio</strong>, <strong>Senario</strong>, <strong>Mfululizo wa muda</strong>, <strong>Wasifu</strong>, <strong>Marudio</strong>, na <strong>Mizani ya mtiririko</strong>. Kichupo cha <strong>Senario</strong> huonyeshwa wakati <strong>Hali ya msingi</strong> imeondolewa alama. Upana, mpangilio, na uonekano wa safu wima huhifadhiwa kwenye kivinjari hiki, si kwenye mradi.</p>';
$ec_lang['lpn_guide_tbl_cell_term']='Kuchagua, kuingiza, na kuhariri seli';
$ec_lang['lpn_guide_tbl_cell_def']='<p>Seli iko katika hali moja kati ya tatu. Ikiwa imechaguliwa tu, vitufe vya mshale husogeza kutoka seli hadi seli, na Ctrl+Z ni <strong>Tengua</strong> ya mradi. Kuandika herufi juu ya seli iliyochaguliwa huanza ingizo: maandishi yaliyoandikwa hubadilisha thamani, na kitufe cha mshale huliwasilisha na kuhamia seli inayofuata. F2 au kubofya mara mbili hufungua seli ili kuihariri: kielekezi cha maandishi kiko ndani ya thamani, na vitufe vya mshale husogeza kielekezi hicho. Katika ingizo na katika uhariri, Ctrl+Z hutengua uandishi. Esc hughairi ingizo au uhariri na kuiacha seli ikiwa imechaguliwa.</p>';
$ec_lang['lpn_guide_tbl_fill_term']='Kujaza, vichujio, na senario';
$ec_lang['lpn_guide_tbl_fill_def']='<p>Ctrl+D hujaza kuteremka masafa yaliyochaguliwa kutoka safu yake ya juu, na Ctrl+Enter huyajaza kwa thamani ya seli inayotumika. Zote mbili huacha safu wima ya <strong>Kitambulisho</strong> na seli za kusoma tu, na taarifa inasema seli ngapi zilijazwa na ngapi hazikubadilishwa. Ctrl+Shift+L huonyesha vipengele vilivyochaguliwa kwenye ramani tu. Kichujio kikiwa kimewashwa, Ctrl+A na Ctrl+D hufanya kazi kwenye safu zinazoonyeshwa tu, na safu iliyohaririwa hadi isilingane tena hubaki hadi kichujio kitumike tena.</p><p>Katika senario isiyo Msingi, uhariri wa seli, Ctrl+D, Ctrl+Enter, na ubandikaji huhifadhiwa kama thamani maalum za senario iliyo wazi.</p>';
// The Boxes chapter (Task 785): terms after Tom's two paragraphs. Held by dev/lpn-spike/user-guide-boxes-harness.js.
$ec_lang['lpn_guide_bx_dock_term']='Kuweka kando ya ramani na vichupo';
$ec_lang['lpn_guide_bx_dock_def']='<p>Kona ya upau wa kichwa wa kisanduku ina <strong>Weka upande wa kushoto wa ramani</strong>, <strong>Weka upande wa kulia wa ramani</strong>, na <strong>Elea</strong>, na, kisanduku kikishawekwa kando, <strong>Ficha kiotomatiki</strong>. Kisanduku kilichowekwa kando ni safu wima kando ya ramani. Kwa <strong>Ficha kiotomatiki</strong>, ni kichupo kwenye mstari mwembamba ukingoni mwa ramani. Kichupo hufungua kisanduku kielekezi kikikaa juu yake, baada ya ms 150 kwa kipanya au kalamu, au kwa kubofya au kugusa. Kisanduku hujirudisha kwenye kichupo chake kielekezi kikiwa kimeondoka na kitovu cha uingizaji hakiko ndani yake, unapobonyeza mahali popote nje yake, au unapobonyeza Esc. Kisanduku kilichojirudisha bado kiko wazi. Safu ya menyu au kitufe cha upau wa zana kinachokifungua huking\'oa kutoka kwenye kichupo chake.</p><p>Kuburuta kisanduku kilichowekwa kando kwa upau wake wa kichwa huifanya kielee na kuzima ficha kiotomatiki. Visanduku vilivyowekwa upande mmoja hushiriki upana mmoja, na ramani hubaki na angalau px 320. Vichupo hupangwa upya kwa kuviburuta au kwa kubonyeza Alt+Juu au Alt+Chini kwenye kichupo chenye kitovu cha uingizaji.</p>';
$ec_lang['lpn_guide_bx_keep_term']='Kisanduku kinachokumbuka';
$ec_lang['lpn_guide_bx_keep_def']='<p>Kila kisanduku huhifadhi kwenye kivinjari hiki mahali kinapoelea, ukubwa wake, kama kiko wazi, upande wake wa kuwekwa, kama kinajificha kiotomatiki, upana wake kikiwa kimewekwa kando, na mahali pa kichupo chake. <strong>Sifa</strong>, <strong>Uchambuzi wa umuhimu</strong>, <strong>Upimaji wa mahitaji</strong>, na <strong>Urekebishaji</strong> huhifadhi tu upande wao wa kuwekwa, ficha kiotomatiki, mahali pa kichupo, na kama viko wazi; mahali vinapoelea hudumu kwa upakiaji mmoja wa ukurasa. Kivinjari kisicho na mpangilio uliohifadhiwa huanza na visanduku vingine vimewekwa kando kama vichupo, na hakuna kinachohifadhiwa hadi kisanduku kibadilishwe.</p>';
$ec_lang['lpn_guide_bx_phone_term']='Kwenye simu';
$ec_lang['lpn_guide_bx_phone_def']='<p>Kwa upana wa px 640 au chini, kisanduku kilichowekwa kando huwa kichupo cha kujificha kiotomatiki kila wakati, na hufunguka kama paneli juu ya ramani. Hakuna kinachobandikwa. Kisanduku ambacho hakijawekwa kando hujaza dirisha.</p>';
// The Fire flow analysis chapter (Task 785), in the entry for its box. Held by dev/lpn-spike/user-guide-fireflow-harness.js.
$ec_lang['lpn_guide_ff_asks_term']='Kinachoulizwa kwa kila muunganiko';
$ec_lang['lpn_guide_ff_asks_def']='<p>Kila muunganiko unaojaribiwa hupata majaribio mawili, kwenye nakala ya mtandao katika hatua ya muda iliyo kwenye skrini na katika senario iliyo wazi. La kwanza huuliza muunganiko unaweza kutoa mtiririko kiasi gani huku ukishikilia shinikizo linalobaki. Mtiririko huchotwa kwenye muunganiko, na utatuzi unaorudiwa huupunguza, hadi kikomo sawa na 10000 gpm. Muunganiko unaoendelea kushikilia shinikizo linalobaki kwenye kikomo huripotiwa kama unaotoa zaidi ya kikomo. Jaribio la pili, ukaguzi wa kubuni, huchota mtiririko unaohitajika kwenye muunganiko na kuuliza kama muunganiko mwingine wowote ulio katika wigo wake unashuka chini ya <strong>Shinikizo la chini kabisa la mfumo linaloruhusiwa</strong>, au bomba lolote lililo katika wigo wake linapita <strong>Kasi ya juu kabisa inayoruhusiwa</strong>. Ukaguzi wa kubuni haufanywi wigo wake ukiwa <strong>Hakuna</strong>.</p><p>Muunganiko wenye sifa yake yenyewe ya <strong>Mtiririko wa moto unaohitajika</strong> hujaribiwa dhidi ya thamani hiyo, na kila muunganiko mwingine dhidi ya thamani iliyo kwenye kisanduku.</p>';
$ec_lang['lpn_guide_ff_result_term']='Kusoma matokeo';
$ec_lang['lpn_guide_ff_result_def']='<p>Muhtasari huhesabu miunganiko iliyofaulu ukaguzi wote, miunganiko iliyofeli mtiririko wa moto, na miunganiko iliyoathiri sehemu nyingine ya mfumo. Jedwali huorodhesha, kwa kila muunganiko uliojaribiwa, <strong>Shinikizo tuli</strong> kabla ya mtiririko wowote wa moto kuchotwa, <strong>Mtiririko unaohitajika</strong>, <strong>Shinikizo kwa mtiririko unaohitajika</strong>, <strong>Mtiririko unaopatikana</strong>, <strong>Lililobaki</strong>, <strong>Athari mbaya zaidi</strong> na <strong>Kikomo cha kubuni</strong> cha ukaguzi wa kubuni, idadi ya <strong>Utatuzi</strong>, ambayo ni idadi ya utatuzi wa mtandao mzima, na <strong>Aina za kushindwa</strong>. Seli isiyo na namba huonyesha kistari, kamwe sifuri. Muunganiko ambao haukuweza kutatuliwa huonyesha sababu yake badala ya namba. Jedwali huchapisha miunganiko 200 kwa kiwango cha juu na kueleza ngapi haikuchapishwa.</p>';
$ec_lang['lpn_guide_ff_marks_term']='Pete, Simamisha, na uchambuzi mmoja kwa wakati';
$ec_lang['lpn_guide_ff_marks_def']='<p>Baada ya uendeshaji, duara la kila muunganiko uliojaribiwa huwekewa mstari wa nje kwenye ramani kulingana na matokeo yake, na mistari ya nje hutofautiana kwa mtindo wa vipande kama ilivyo kwa rangi. Chagua <strong>Miunganiko iliyochaguliwa</strong> ili kujaribu miunganiko iliyochaguliwa kwenye ramani tu; kitu kingine chochote kilichochaguliwa huhesabiwa na hakijaribiwi. <strong>Simamisha</strong> humaliza uendeshaji na kuhifadhi miunganiko iliyokwisha kukamilika. Mmoja tu kati ya uchambuzi wa mtiririko wa moto, umuhimu, na upimaji wa mahitaji huendeshwa kwa wakati mmoja.</p>';
$ec_lang['lpn_guide_ff_example_def']='<p>Fungua mfano wa Net1, chagua <strong>Maji</strong>, <strong>Changanua</strong>, <strong>Uchambuzi wa mtiririko wa moto…</strong>, na ubofye <strong>Endesha</strong> ukiwa na kisanduku kama kilivyofunguka. Hatua ya muda ni 0:00, na uendeshaji hutatua mtandao mzima mara 135. Miunganiko minane kati ya tisa inafaulu ukaguzi wote. Muunganiko N32 unafeli mtiririko wa moto: shinikizo lake tuli ni 111 psi, 1.19 psi tu inabaki kwenye 1000 gpm zinazohitajika, na mtiririko wake unaopatikana ni 892 gpm. Muunganiko N31 unaweza kutoa 1339 gpm, na Muunganiko N12 zaidi ya 10000 gpm.</p>';
// The Criticality analysis chapter (Task 785). Held by dev/lpn-spike/user-guide-criticality-harness.js.
$ec_lang['lpn_guide_cr_case_term']='Kila kisa kinafanya nini';
$ec_lang['lpn_guide_cr_case_def']='<p>Kwa kila kiungo katika wigo, kiungo hufanywa kisichofanya kazi kwenye nakala ya mtandao, na nakala hutatuliwa katika hatua ya muda iliyo kwenye skrini katika senario iliyo wazi. Uendeshaji ni utatuzi mmoja kwa kila kiungo na mmoja zaidi bila kitu kilichovunjwa. Muunganiko uliobaki bila njia wazi kuelekea hifadhi ya maji au tanki umekatwa: huondolewa kabla ya utatuzi, na mahitaji yake huhesabiwa kama <strong>Mahitaji yasiyohudumiwa</strong>. Tanki si chanzo. Kiungo ambacho upotevu wake huacha muunganiko wenye mahitaji bila njia wazi kuelekea hifadhi ya maji au muunganiko wa usambazaji (muunganiko wenye mahitaji hasi) hukadiriwa kushindwa, bila kujali shinikizo, na miunganiko hiyo huorodheshwa kwenye safu ya miunganiko iliyokatwa baada ya maneno imeachwa bila usambazaji; muunganiko wa usambazaji ambao nao umekatwa huorodheshwa hapo pia. Katika uigaji mzima tanki hutoa maji hadi litupu, jambo ambalo safu ya tanki-tupu huripoti, kwa hiyo muunganiko unaolishwa na tanki pekee haiorodheshwi kuwa umeachwa bila usambazaji. Kati ya miunganiko ambayo bado imeunganika, <strong>Miunganiko chini ya kiwango cha chini</strong> huorodhesha ile ambayo shinikizo lake linashuka chini ya <strong>Shinikizo la chini kabisa linaloruhusiwa</strong>. Muunganiko ambao tayari uko chini yake bila kitu kilichovunjwa hauhesabiwi dhidi ya kiungo chochote, na muhtasari unasema wangapi. <strong>Shinikizo la chini kabisa linaloruhusiwa</strong> ni mpangilio uleule kama kisanduku cha <strong>Shinikizo la chini kabisa la mfumo linaloruhusiwa</strong> cha <strong>Uchambuzi wa mtiririko wa moto</strong>.</p>';
$ec_lang['lpn_guide_cr_dead_term']='Miisho iliyokufa, na orodha';
$ec_lang['lpn_guide_cr_dead_def']='<p>Kiungo cha mwisho uliokufa ni kile ambacho kuondolewa kwake hukata miunganiko inayoweza kufikiwa kupitia kwacho tu. Kila kitu kilicho nyuma yake ni hasara yake, kwa hiyo <strong>Ruka miisho iliyokufa</strong> ikiwa na alama kiungo hakitatuliwi, na muhtasari unasema vingapi viliruka. Orodha huonyesha, kwa kila kiungo, <strong>Mahitaji yasiyohudumiwa</strong>, <strong>Miunganiko iliyokatwa</strong>, na <strong>Miunganiko chini ya kiwango cha chini</strong>, kila moja ikiwa na idadi na vitambulisho vitano vya kwanza, na kubofya kitambulisho huenda kwake kwenye ramani. Viungo vinavyoigharimu mfumo kitu huorodheshwa kwanza hadi kichwa cha safu wima kibofywe ili kupanga, na muhtasari huvihesabu dhidi ya idadi ya viungo vilivyojaribiwa. Chagua <strong>Viungo vilivyoteuliwa</strong> ili kuvunja tu viungo vilivyochaguliwa kwenye ramani.</p>';
$ec_lang['lpn_guide_cr_example_def']='<p>Fungua mfano wa Net1, chagua <strong>Maji</strong>, <strong>Changanua</strong>, <strong>Uchambuzi wa umuhimu…</strong>, ingiza 116 kwa <strong>Shinikizo la chini kabisa linaloruhusiwa</strong>, na ubofye <strong>Endesha</strong>. Hatua ya muda ni 0:00, na uendeshaji hutatua mtandao mzima mara 14. L9 (pampu) na L10 huacha tanki pekee kusambaza mtandao, kwa hiyo kila kimoja hukadiriwa kushindwa na huorodhesha miunganiko kuwa imeachwa bila usambazaji. Viungo vinne kati ya 13 hushusha muunganiko chini ya 116 psi vinapokuwa nje: L9 (N10, N11, na N21), L10 (N11 na N21), L111 (N21 na N22), na L112 (N21 na N22). Miunganiko miwili tayari iko chini ya 116 psi bila kitu kilichovunjwa na haihesabiwi. Kwa kuwa Net1 ina vitanzi, kupoteza kiungo kimoja hakukati kamwe muunganiko.</p>';
// The Demand scaling chapter (Task 785). Held by dev/lpn-spike/user-guide-demandscale-harness.js.
$ec_lang['lpn_guide_ds_run_def']='<p><strong>Endesha</strong> huzidisha mahitaji kwenye miunganiko iliyochaguliwa kwa <strong>Kipimo cha mahitaji</strong>, kwenye nakala ya mtandao katika hatua ya muda iliyo kwenye skrini na katika senario iliyo wazi. Hufanya utatuzi mbili, mmoja ukiwa na mahitaji kama yalivyo na mmoja uliopimwa. Matokeo huorodhesha <strong>Shinikizo la chini kabisa</strong> na <strong>Kasi za juu kabisa</strong>, kila moja na thamani ya <strong>Imepimwa</strong> kando ya ile ya <strong>Haijapimwa</strong>, ambayo ni thamani ambayo ramani inaonyesha. Kila orodha ina safu kumi, na kisanduku kinasema viungo vingapi hakionyeshi. <strong>Kipimo cha mahitaji</strong> hutumiwa pamoja na kizidishi cha mahitaji cha senario iliyo wazi, na hakihifadhiwi kamwe kwenye mradi.</p>';
$ec_lang['lpn_guide_ds_find_def']='<p><strong>Tafuta</strong> hutafuta vipimo vya mahitaji kutoka 0 hadi 20, kwa 0.01 iliyo karibu zaidi, kwa kile kikubwa zaidi ambapo kila muunganiko uliochaguliwa hudumisha angalau <strong>Shinikizo la chini kabisa linaloruhusiwa</strong>. Huripoti kipimo na shinikizo la chini kabisa hapo, na vivyo hivyo kwa hatua inayofuata juu, ambapo shinikizo hushuka kwanza chini ya kikomo. Mahitaji kama yalivyoingizwa tayari yakimwacha muunganiko chini ya kikomo, jibu huwekewa alama ya onyo. Kila muunganiko ukidumisha kikomo katika 20, jibu linasema hivyo. <strong>Simamisha</strong> humaliza utafutaji bila jibu. <strong>Shinikizo la chini kabisa linaloruhusiwa</strong> ni mpangilio uleule kama kisanduku cha <strong>Shinikizo la chini kabisa la mfumo linaloruhusiwa</strong> cha <strong>Uchambuzi wa mtiririko wa moto</strong>.</p>';
$ec_lang['lpn_guide_ds_scope_term']='Miunganiko, na hatua ya muda';
$ec_lang['lpn_guide_ds_scope_def']='<p>Kwa <strong>Miunganiko iliyochaguliwa</strong>, miunganiko iliyochaguliwa kwenye ramani tu ndiyo hupimwa na kukaguliwa. Miunganiko mingine huachwa kama ilivyo, na ile inayoshuka chini ya kikomo huorodheshwa bila kupunguza jibu. Hatua ya muda iliyo kwenye skrini tu ndiyo hupimwa, na viwango na hali huchukuliwa kutoka kwake. Ili kujaribu kilele, hamisha saa hadi mahitaji ya kilele kabla ya kuendesha.</p>';
$ec_lang['lpn_guide_ds_example_def']='<p>Fungua mfano wa Net1 na uchague <strong>Maji</strong>, <strong>Changanua</strong>, <strong>Upimaji wa mahitaji…</strong>. Katika hatua ya muda 0:00, bofya <strong>Tafuta</strong> ukiwa na kisanduku kama kilivyofunguka. Kila muunganiko hudumisha angalau 20 psi hadi kipimo cha mahitaji cha 5.76, ambapo shinikizo la chini kabisa ni 20.11 psi kwenye muunganiko N32. Kwa 5.77 ni 19.8 psi, na utafutaji ulichukua utatuzi 13. Ingiza 3 kwa <strong>Kipimo cha mahitaji</strong> na ubofye <strong>Endesha</strong>: Muunganiko N32 unashuka kutoka 111 psi, bila kupimwa, hadi 85.99 psi, na Kiungo L112 kinapanda kutoka 0.535 ft/sec hadi 3.13 ft/sec.</p>';
// The Pump energy chapter (Task 785). Held by dev/lpn-spike/user-guide-energy-harness.js.
$ec_lang['lpn_guide_en_read_term']='Kusoma ripoti';
$ec_lang['lpn_guide_en_read_def']='<p>Chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Nishati ya pampu</strong>. Ripoti hujumlisha nguvu ya kila pampu katika uigaji wa mwisho wa kipindi kirefu, kwa hiyo inahitaji <strong>Muda wote wa kuendesha</strong> mkubwa kuliko 0 na ukokotoaji. Kwa kila pampu huorodhesha <strong>% ya uendeshaji</strong>, Ufanisi, <strong>Wastani kW</strong>, <strong>Kilele kW</strong>, kWh, na <strong>Gharama</strong>. <strong>Wastani kW</strong> ni wastani wakati pampu ilipokuwa ikiendesha, si katika vipindi vya kutofanya kazi. Chini ya jedwali kuna <strong>Nishati iliyotumika</strong>, <strong>Gharama ya nishati</strong>, <strong>Matumizi ya kilele cha nguvu</strong>, <strong>Gharama ya kilele cha mahitaji</strong>, na <strong>Gharama jumla</strong>. Mtandao usio na pampu hauna cha kuripoti.</p>';
$ec_lang['lpn_guide_en_set_term']='Kinachoweka namba';
$ec_lang['lpn_guide_en_set_def']='<p><strong>Mipangilio</strong>, <strong>Nishati</strong> ina <strong>Ufanisi wa pampu (asilimia)</strong>, unaotumika kwa kila pampu isiyo na mkondo wa ufanisi, <strong>Bei ya nguvu</strong> kwa saa moja ya kilowati, <strong>Muundo wa bei</strong> unaozidisha bei katika kila hatua ya muundo, <strong>Ada ya kilele cha mahitaji</strong> kwa kW, na maandishi ya <strong>Sarafu</strong> yanayochapishwa kando ya gharama na hayabadilishi gharama. Pampu inaweza kuwa na bei yake, muundo wa bei, na mkondo wa ufanisi kwenye <strong>Sifa</strong>. Bei, muundo, ada ya kilele cha mahitaji, <strong>Ufanisi wa pampu (asilimia)</strong>, na thamani za pampu yenyewe ziko katika kategoria ya <strong>Gharama ya nishati</strong>, kwa hiyo senario inaweza kuzibadilisha. Bei isipotajwa, au bei ikiwa sifuri, kila gharama ni sifuri na ripoti inasema hivyo. Programu haipendekezi bei yoyote.</p>';
$ec_lang['lpn_guide_en_example_def']='<p>Fungua mfano wa Net1, ambao una muda wote wa kuendesha wa 24:00, na ukokotoe. Chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Nishati ya pampu</strong>. Pampu L9 huendesha kwa 65.71% ya uendeshaji kwa ufanisi wa 75%, na hutumia 96.22 kW kwa wastani, 96.71 kW kwenye kilele, na 1518 kWh. Hakuna bei iliyotajwa, kwa hiyo gharama ni 0 na ripoti inasema hivyo. Ingiza 0.12 kwa <strong>Bei ya nguvu</strong> katika <strong>Mipangilio</strong>, <strong>Nishati</strong>, na ukokotoe tena: gharama ya L9 ni 182, <strong>Gharama jumla</strong>.</p>';
// The Contour plot chapter (Task 785). Held by dev/lpn-spike/user-guide-contour-harness.js.
$ec_lang['lpn_guide_ct_what_term']='Mchoro ni nini';
$ec_lang['lpn_guide_ct_what_def']='<p>Chagua <strong>Maji</strong>, <strong>Grafu</strong>, <strong>Kontua</strong>. Safu huweka alama <strong>Onyesha mchoro</strong> katika senario iliyo wazi na hufungua kisanduku; mchoro huchorwa kwa <strong>Kujaza</strong> na mistari ya kontua kama kisanduku kilivyowekwa, ambayo kwa mradi mpya ni kujaza laini na mistari yenye lebo. Mchoro husambaza rangi za vifundo kando ya mabomba na hadi kizidishi kilichowekwa cha urefu wa kati wa bomba kando yake, ukififia kwenye sehemu ya nje. Sifa yake ni ile iliyochaguliwa katika <strong>Paka rangi vifundo kwa</strong>, katika <strong>Mipangilio</strong>, <strong>Taswira</strong>, <strong>Rangi za vifundo</strong>; kwa <strong>Hakuna rangi</strong> hakuna cha kuchora, na kisanduku kinasema hivyo. Haupaki rangi kuvuka pampu, vali, au viungo vilivyofungwa. Mstari ulio chini ya kielelezo cha rangi unasema vifundo na mabomba mangapi mchoro unatumia, eneo la pembeni ya mabomba, na muda wa mistari. Vifundo vikiwa vichache mno, unasema hivyo.</p>';
$ec_lang['lpn_guide_ct_box_term']='Kisanduku';
$ec_lang['lpn_guide_ct_box_def']='<p>Mstari wa kwanza wa kisanduku unasema Hutumia mipangilio ya "<strong>Rangi za vifundo</strong>" ya mradi, na <strong>Rangi za vifundo</strong> ni kiungo kinachofungua <strong>Mipangilio</strong> kwenye <strong>Taswira</strong>, <strong>Rangi za vifundo</strong>. Mchoro husambaza sifa ya kifundo iliyochaguliwa katika <strong>Paka rangi vifundo kwa</strong>, katika <strong>Mpangilio wa rangi</strong>, vyote viwili vikiwa huko; kisanduku hakina sifa wala mpangilio wake chenyewe, na mabadiliko katika <strong>Mipangilio</strong> huonekana kwenye mchoro mara moja. <strong>Hakuna rangi</strong> ikichaguliwa, mstari wa pili unasema hakuna cha kuchora, hakuna kinachochorwa, na mchoro hurudi sifa ikichaguliwa tena. <strong>Onyesha mchoro</strong> huchora au kuficha mchoro na haubadilishi kingine chochote: ikiondolewa alama, <strong>Kujaza</strong>, <strong>Mistari ya kontua</strong>, <strong>Lebo</strong>, na mipangilio mingine hubaki na thamani zake na haina athari, na ikiwekewa alama hutenda kama ilivyowekwa; rangi za vifundo hubaki kwa vyovyote. Kisanduku kina <strong>Kujaza</strong> (<strong>Hakuna</strong>, <strong>Laini</strong>, au <strong>Bendi</strong>, ambayo hupaka kila daraja kwa rangi moja thabiti), <strong>Uwazi wa kujaza</strong>, <strong>Eneo la pembeni (× urefu wa kati wa bomba)</strong>, na <strong>Mistari ya kontua</strong>, pamoja na <strong>Muda</strong> na <strong>Lebo</strong> zake. Katika mradi uliowekwa kwenye Dunia, kisanduku kinaweza pia kuchukua ardhi kati ya vifundo kutoka Mapbox DEM, baada ya mgeni kukubali kutuma namba za vigae za eneo la mtandao. Mipangilio hii huhifadhiwa pamoja na mradi na senario inaweza kuibadilisha. Mchoro hubadilisha onyesho tu, si mtandao.</p>';
$ec_lang['lpn_guide_ct_example_def']='<p>Fungua mfano wa Net1, chagua <strong>Mipangilio</strong>, <strong>Taswira</strong>, <strong>Rangi za vifundo</strong>, na chini ya <strong>Paka rangi vifundo kwa</strong> chagua <strong>Shinikizo</strong>. Kisha chagua <strong>Maji</strong>, <strong>Grafu</strong>, <strong>Kontua</strong>. Mchoro wa kontua unaonyesha shinikizo, na mstari ulio chini ya kielelezo cha rangi unasema vifundo 9, mabomba 11, eneo la pembeni la mara 2.5 ya urefu wa kati wa bomba kando yake, na mistari kila psi 5. Pampu, Kiungo 9, si mojawapo ya mabomba 11. Vifundo hubaki na rangi zake baada ya <strong>Onyesha mchoro</strong> kuondolewa alama, na <strong>Kujaza</strong> na mistari ya kontua hubaki na mipangilio yake hadi itakapowekewa alama tena.</p>';
// The Run report, Status changes, and Full report chapters (Task 785). Held by dev/lpn-spike/user-guide-reports-harness.js.
$ec_lang['lpn_guide_rr_what_term']='Ripoti ina nini';
$ec_lang['lpn_guide_rr_what_def']='<p>Chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Uendeshaji</strong>. <strong>Uendeshaji: ripoti</strong> ni ripoti iliyochapishwa ya uendeshaji, kwa mpangilio na maneno ya ripoti ya EPANET. Safu ni ya kijivu hadi mtandao uwe umeendeshwa. Kitatuzi chochote huiandika, kwa wakati mmoja au kwa uigaji wa kipindi kirefu cha muda, na bango lake hutaja kitatuzi kilichotumika. Huanza na bango hilo na jina la mtandao, kisha huhesabu miunganiko, hifadhi za maji, matanki, mabomba, pampu, na vali, kisha hueleza chaguo za uchambuzi, kisha huorodhesha hali ya haidroliki ya uendeshaji pamoja na maonyo yake. Kitufe cha Nakili hunakili maandishi.</p>';
$ec_lang['lpn_guide_rr_example_def']='<p>Fungua mfano wa Net1, ambao tayari umekokotolewa, na uchague <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Uendeshaji</strong>. Muhtasari unahesabu miunganiko 9, hifadhi ya maji 1, tanki 1, mabomba 12, pampu 1, na vali 0. Fomula ya upotevu wa kimo ni Hazen-Williams, hatua ya muda ya kihaidroliki ni saa 1.00, na muda wote ni saa 24.00.</p>';
$ec_lang['lpn_guide_st_what_term']='Kinachoorodheshwa';
$ec_lang['lpn_guide_st_what_def']='<p>Chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Mabadiliko ya hali</strong>. Kila safu hutoa wakati wa badiliko na badiliko lenyewe: pampu, vali, au bomba sasa limefunguka au sasa limefungwa, au tanki sasa linajaa, linapungua, limejaa, au limekauka. Hatua ya muda ambayo haikukaribia suluhisho kikamilifu pia imeorodheshwa. Orodha iko kwa mpangilio wa wakati na ina mabadiliko tu, si kila hatua. Inasomwa kutoka uendeshaji huohuo wa kipindi kirefu kama kidirisha cha <strong>Majedwali</strong> na <strong>Taarifa kamili</strong>.</p>';
$ec_lang['lpn_guide_st_example_def']='<p>Fungua mfano wa Net1 na uchague <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Mabadiliko ya hali</strong>. Tanki N2 sasa inajaa saa 1:00, inapungua saa 11:00, inajaa saa 16:00, na inapungua saa 22:00. Pampu L9 sasa imefungwa saa 10:00, sasa imefunguka saa 15:00, na sasa imefungwa saa 21:00.</p>';
$ec_lang['lpn_guide_fr_what_def']='<p>Chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Kamili</strong>. Jedwali lina safu moja kwa kila kifundo na kiungo katika kila hatua ya muda ya kuripoti, katika vipimo vya kidirisha cha <strong>Majedwali</strong>. Safu wima zake ni <strong>Aina</strong>, <strong>Kitambulisho</strong>, <strong>Mahitaji</strong>, <strong>Kimo</strong>, <strong>Shinikizo</strong>, <strong>Mkusanyiko wa klorini</strong>, <strong>Mtiririko</strong>, <strong>Kasi</strong>, <strong>Upotevu wa kimo</strong>, <strong>Kimo cha pampu</strong>, na <strong>Hali</strong>, na seli huachwa tupu pale kipengele kisipokuwa na kiasi hicho. Orodha ya <strong>Hatua ya muda</strong> huchagua hatua inayoonyeshwa, na <strong>Pakua CSV</strong>, <strong>Nakili HTML</strong>, na <strong>Chapisha taarifa</strong> hubeba kila hatua. Bila uigaji wa kipindi kirefu, jedwali huonyesha suluhisho la sasa kwa wakati mmoja.</p>';
$ec_lang['lpn_guide_fr_example_def']='<p>Fungua mfano wa Net1 na uchague <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Kamili</strong>. Vipengele 24 vimeorodheshwa katika hatua 25 za kuripoti, 0:00 hadi 24:00, ambazo ni safu 600. Saa 0:00, Muunganiko 11 una mahitaji ya 150 gpm, kimo cha 985.23 ft H2O, na shinikizo la 119.26 psi.</p>';
// The Calibration chapter (Task 785). Held by dev/lpn-spike/user-guide-calibration-harness.js.
$ec_lang['lpn_guide_cal_what_term']='Ripoti inalinganisha nini';
$ec_lang['lpn_guide_cal_what_def']='<p>Chagua <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Urekebishaji</strong>. Orodha ya <strong>Kigezo</strong> huchagua faili linapima nini: <strong>Mahitaji</strong>, <strong>Kimo</strong>, <strong>Shinikizo</strong>, <strong>Mkusanyiko wa klorini</strong>, <strong>Mtiririko</strong>, au <strong>Kasi</strong>. Faili moja hushikiliwa kwa kila kigezo, na kitufe cha <strong>Pakia faili la urekebishaji…</strong> hufungua kichagua faili. Ripoti ina kurasa tatu. <strong>Takwimu</strong> hutoa, kwa kila mahali, idadi ya uchunguzi, wastani uliopimwa, wastani uliokokotolewa, kosa la wastani, na <strong>kosa la RMS</strong>, kisha safu ya <strong>Mtandao</strong> kwa maeneo yote pamoja na uhusiano kati ya wastani. <strong>Mchoro wa uhusiano</strong> huweka kila kipimo kwenye thamani yake iliyopimwa kwa mlalo na thamani yake iliyokokotolewa kwa wima, na mstari wa mshazari pale mbili zinapolingana. <strong>Ulinganisho wa wastani</strong> huchora wastani uliopimwa na uliokokotolewa kama jozi ya nguzo kwa kila mahali.</p><p>Thamani iliyokokotolewa husomwa kutoka uendeshaji wa kipindi kirefu, na kipimo kati ya hatua mbili za kuripoti hulinganishwa na thamani iliyokadiriwa kati yake. Kipimo kilicho nje ya nyakati ambazo uendeshaji uliripoti huruka na kuhesabiwa. Kwa suluhisho la wakati mmoja, kila kipimo hulinganishwa na matokeo hayo moja, bila kujali wakati ambao faili linatoa. Ripoti hujazwa baada ya mtandao kukokotolewa.</p>';
$ec_lang['lpn_guide_cal_file_term']='Faili la urekebishaji';
$ec_lang['lpn_guide_cal_file_def']='<p>Faili la maandishi lenye kitambulisho cha mahali, wakati, na thamani iliyopimwa kwenye kila mstari. Wakati hupimwa kutoka mwanzo wa uigaji, kwa saa za desimali au saa:dakika. Nukta-mkato huanza maelezo. Mstari wenye wakati na thamani pekee ni wa mahali palipo juu yake. Thamani husomwa katika vipimo vya mradi, na ripoti inasema kipimo kipi. Mahali ambapo hapamo kwenye mtandao huorodheshwa na vipimo vyake huhesabiwa kama vimeruka, mstari usioweza kusomwa huorodheshwa kwa namba ya mstari, na sehemu nyingine ya faili hutumika. Faili hushikiliwa kwenye kumbukumbu kwa mradi ulio wazi na upakiaji huu wa ukurasa pekee. Halihifadhiwi pamoja na mradi wala kwenye kifaa hiki. Chati ya <strong>Mfululizo wa muda</strong> inapoonyesha kiasi hicho hicho, thamani zilizopimwa huchorwa juu yake kama pete.</p>';
$ec_lang['lpn_guide_cal_example_def']='<p>Fungua mfano wa Net1, ukokotoe, na uchague <strong>Maji</strong>, <strong>Ripoti</strong>, <strong>Urekebishaji</strong>. <strong>Shinikizo</strong> likiwa limechaguliwa, pakia faili linalotoa Muunganiko 11 kama 118.5 psi saa 0:00 na 121.0 psi saa 12:00, Muunganiko 31 kama 110.2 psi saa 6:00 na 108.7 psi saa 18:00, na Muunganiko 99 kama 50 psi saa 0:00, ikifuatiwa na mstari usio data. Ripoti inasema faili lina vipimo 5 katika maeneo 3, inataja Muunganiko 99 kuwa haumo kwenye mtandao ukiwa na kipimo 1 kilichoruka, na inaorodhesha mstari usioweza kusomwa. <strong>Takwimu</strong> huonyesha Muunganiko 11 ukiwa na uchunguzi 2, wastani uliopimwa wa 119.75 psi, wastani uliokokotolewa wa 116.53 psi, kosa la wastani la 3.98, na <strong>kosa la RMS</strong> la 5.12. Muunganiko 31 una 109.45, 118.71, 9.26, na 9.79. Safu ya <strong>Mtandao</strong> ina uchunguzi 4, kosa la wastani la 6.62, na <strong>kosa la RMS</strong> la 7.81.</p>';
// Where the Guide lists its own keys, so that a search for one finds it.
$ec_lang['lpn_guide_using_heading']='Kutumia mwongozo';
$ec_lang['lpn_guide_keys_term']='Njia za mkato za kibodi za mwongozo';
$ec_lang['lpn_guide_keys_def']='<table class="lpn-notes-table"><tbody><tr><td>?</td><td>Fungua mwongozo wa mtumiaji kwenye kitufe cha upau wa zana au safu ya menyu iliyo chini ya kielekezi au yenye mwelekeo. Mahali pengine, ufungue ukiwa na sehemu ya kutafuta imechaguliwa. Kitufe hakifungui wakati sehemu inaandikwa au wakati swali liko wazi.</td></tr><tr><td>F1</td><td>Fungua mwongozo wa mtumiaji kwenye ingizo la kisanduku chenye mwelekeo.</td></tr><tr><td>Ctrl+K</td><td>Fungua mwongozo wa mtumiaji ukiwa na sehemu ya kutafuta imechaguliwa na maandishi yoyote yaliyochaguliwa, hadi herufi 80, ndani yake. Hubadilisha Ctrl+K ya kivinjari chenyewe, isipokuwa swali likiwa wazi, ambapo mwongozo wa mtumiaji haufunguki.</td></tr><tr><td>/</td><td>Chagua sehemu ya kutafuta wakati mwongozo wa mtumiaji una mwelekeo.</td></tr><tr><td>Esc</td><td>Mwongozo wa mtumiaji ukiwa na mwelekeo, ufunge na urudishe mwelekeo ulipokuwa.</td></tr></tbody></table>';
$ec_lang['lpn_guide_use_term']='Kutafuta, viungo, na kinachokumbukwa';
$ec_lang['lpn_guide_use_def']='<p>Utafutaji hupuuza herufi kubwa na alama za lafudhi na huorodhesha safu na maingizo yenye maandishi yaliyoandikwa. Kuchagua safu hukuonyesha kidhibiti hicho kilipo. Haikiendeshi kamwe. Kwenye simu, ambapo upau wa zana umekunjwa, safu ya upau wa zana hufungua safu ya menyu inayofanya jambo hilo hilo.</p><p>Anwani ya ukurasa hufuata ingizo linalosomwa, kama <code>Looped-Network.php#guide</code>, kwa hiyo inaweza kunakiliwa kama kiungo cha ingizo hilo. Kufunga mwongozo wa mtumiaji huifuta. Mwongozo wa mtumiaji hukumbuka kwenye kivinjari hiki kama ulikuwa wazi, nafasi na ukubwa wake, na kama orodha yake ya yaliyomo imefichwa. Kwenye simu orodha ya yaliyomo huanza ikiwa imefichwa.</p>';
// Under a toolbar button in the User guide, naming the menu row that does the same thing.
// {menu} becomes a path such as "Edit > Delete", drawn with chevrons; keep {menu} as it is.
$ec_lang['lpn_guide_also']='Pia katika {menu}';
$ec_lang['lpn_guide_how_popup']='Sifa hufunguka unapochagua kipengele au kipengee cha Maandishi.';
$ec_lang['lpn_guide_not_shown']='Kidhibiti hiki hakipo kwenye skrini sasa hivi.';
// The box's two context headings. "Tables" holds the two table-help entries that used to sit only
// in the Notes list (lpn_notes_6/7, moved rather than duplicated); "Map" is new -- the digit tool
// keys, Undo and the zoom keys had never been gathered anywhere before.
$ec_lang['lpn_hotkeys_tables_heading']='Jedwali';
$ec_lang['lpn_hotkeys_map_heading']='Ramani';
$ec_lang['lpn_hotkeys_map_term']='Vitufe vya mkato vya ramani';
// Same shape as lpn_notes_7_def: one table, one row per key. The ten digits are LPN_TOOL_KEYS in
// js/looped-network.js; Select also answers to Esc and Delete to the Delete key
// (LPN_TOOL_ALT_KEYS); Ctrl+Z is undo(); +/- and = are keyZoom() (ROADMAP Task 682).
$ec_lang['lpn_hotkeys_map_def']='<table class="lpn-notes-table"><tbody><tr><td>0 au Esc</td><td>Chagua.</td></tr><tr><td>2</td><td>Ongeza muunganiko.</td></tr><tr><td>3</td><td>Ongeza hifadhi ya maji.</td></tr><tr><td>4</td><td>Ongeza tanki.</td></tr><tr><td>5</td><td>Ongeza bomba.</td></tr><tr><td>6</td><td>Ongeza pampu.</td></tr><tr><td>7</td><td>Ongeza vali.</td></tr><tr><td>8</td><td>Ongeza mteja.</td></tr><tr><td>9</td><td>Ongeza maandishi.</td></tr><tr><td>Delete</td><td>Futa uteuzi.</td></tr><tr><td>Ctrl+Z</td><td>Tengua badiliko la mwisho.</td></tr><tr><td>+ au =</td><td>Kuza karibu.</td></tr><tr><td>-</td><td>Punguza.</td></tr></tbody></table>';
// The W row of the Map table. Its own key, spliced into the table by Looped-Network.php, because a new row in
// lpn_hotkeys_map_def is new markup that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_zoomwin_def']='<strong>Kuza Eneo</strong>: buruta mstatili kwenye ramani ili kukuza eneo hilo.';
// The menu chords (Task 748): Alt+Shift+letter on Windows and Linux, Ctrl+Option on a Mac, and F10.
// Exactly two rows (Tom, 2026-10-03: "show only the Alt+Shift and the F10"); the letters themselves
// are assigned per language by menuMnemonics() and shown on the menus, never listed here.
// A separate block rather than rows in lpn_hotkeys_map_def, because a new row there is new markup
// that 'lang markup matches English' refuses until all 26 languages carry it.
$ec_lang['lpn_hotkeys_menu_heading']='Menyu';
$ec_lang['lpn_hotkeys_menu_term']='Vitufe vya mkato vya menyu';
$ec_lang['lpn_hotkeys_menu_def']='<table class="lpn-notes-table"><tbody><tr><td>Alt+Shift+herufi</td><td>Fungua menyu yenye herufi hiyo, kisha bonyeza herufi ya safu ili kuichagua. Herufi zinaonekana ukiwa unatumia kibodi. Kwenye Mac, tumia Ctrl+Option.</td></tr><tr><td>F10</td><td>Nenda kwenye upau wa menyu.</td></tr></tbody></table>';
// The Screenshot keys. A separate block, for the reason given above the menu block.
$ec_lang['lpn_hotkeys_snip_heading']='Picha ya skrini';
$ec_lang['lpn_hotkeys_snip_term']='Mikato ya kibodi ya picha ya skrini';
$ec_lang['lpn_hotkeys_snip_def']='<table class="lpn-notes-table"><tbody><tr><td>S</td><td>Kata sehemu, wakati <strong>Picha ya skrini</strong> imefunguliwa.</td></tr><tr><td>E</td><td>Kifutio, katika mwonekano wa alama.</td></tr><tr><td>Ctrl+Z, Ctrl+Y</td><td><strong>Tengua</strong> na rudia, katika mwonekano wa alama.</td></tr><tr><td>Esc</td><td><strong>Ghairi</strong> ukataji, au toka kwenye kifutio. Katika mwonekano wa alama, uufunge ikiwa hakuna kilichochorwa.</td></tr></tbody></table>';
// ---- "Something wrong here?" (ROADMAP Tasks 207 and 768) ----
// Two sites, one behaviour -- a standing cell in the map's bottom strip, and the same control inside
// the solver's diagnostic box when one is on screen. The first click opens a box; Send is the second.
// The thank-you must never imply an answer: a reply comes only to somebody who left an address.
$ec_lang['lpn_wrong_btn']='Kuna tatizo hapa?';
// The standing message's own Hide control. A hidden message leaves the map and waits as the top row of the
// message history (the down-arrow glyph), marked by lpn_msglog_hidden, with lpn_msglog_unhide to bring it back.
$ec_lang['lpn_msglog_hidden']='Imefichwa';
$ec_lang['lpn_msglog_unhide']='Onyesha';
$ec_lang['lpn_status_hidden_tip']='Onyesha tena ujumbe uliofichwa kwenye ramani.';
// Rewritten for the two-click box (Task 768); TGH's 2026-09-07 wording described one press.
$ec_lang['lpn_wrong_tip']='Ripoti hitilafu kwenye ukurasa huu. Hii hufungua kisanduku cha kuchagua tatizo, kuongeza maoni, na kuandika anwani ya barua pepe ikiwa jibu linatakiwa. Sehemu zote ni hiari, na hakuna kinachotumwa hadi ubonyeze Tuma.';
$ec_lang['lpn_wrong_thanks']='Asante. Ripoti yako imepokelewa.';
// The box "Something wrong here?" opens (ROADMAP Task 768). Every field is optional; Send with
// nothing in it posts only the anonymous tally the button always posted. The four picks are canned
// phrases a visitor may toggle in any combination. lpn_fb_sends must stay true to send-feedback.php
// and to the "Messages you send us" row of privacy.php.
$ec_lang['lpn_fb_intro']='Ujumbe uliotayarishwa (hiari). Hakuna kinachotumwa hadi ubonyeze Tuma.';
$ec_lang['lpn_fb_pick_numbers']='Namba zinaonekana si sahihi';
$ec_lang['lpn_fb_pick_broken']='Kitu hakikufanya kazi';
$ec_lang['lpn_fb_pick_wording']='Maneno au tafsiri si sahihi';
$ec_lang['lpn_fb_pick_confusing']='Hii inachanganya';
$ec_lang['lpn_fb_comment']='Maoni (hiari)';
$ec_lang['lpn_fb_email']='Barua pepe (hiari, tu ikiwa unataka jibu)';
$ec_lang['lpn_fb_sends']='Kinachotumwa: jina la ukurasa huu, lugha yako, toleo la tovuti, msimbo wa ujumbe ulio kwenye ramani ikiwa upo, na ulichochagua au kuandika. Kamwe mchoro wako wala mtandao wako. Anwani yako ya barua pepe hutumika kukujibu tu.';
$ec_lang['lpn_fb_send']='Tuma';
$ec_lang['lpn_fb_sending']='Inatuma…';
$ec_lang['lpn_fb_failed']='Hilo halikutufikia. Ulichoandika bado kipo hapa, kwa hiyo unaweza kujaribu tena.';
$ec_lang['lpn_fb_bad_email']='Anwani hiyo ya barua pepe haionekani sahihi. Irekebishe, au iache wazi.';
$ec_lang['lpn_fb_busy']='Ujumbe mwingi sana umefika katika dakika chache zilizopita. Ulichoandika bado kipo hapa, kwa hiyo unaweza kujaribu tena baadaye.';
$ec_lang['lpn_status_example_opened']='Imefungua {name} kama nakala. Ihifadhi kwa Faili, Hifadhi kama.';
// Stands while the fault stands, rather than expiring like every other notice on the map: it
// reports a page that cannot lay itself out, which is true until a measurement recovers.
$ec_lang['lpn_map_unmeasurable']='Ukurasa huu haukuweza kubaini ukubwa wa eneo la kuchora, hivyo ramani inaonyesha mwonekano wa mwisho iliyoweza kuukokotoa. Kubadilisha ukubwa wa dirisha hurudia kipimo. Tatizo likiendelea, chanzo cha kawaida ni kiongezi cha kivinjari kinachozuia vipimo vya ukurasa.';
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
$ec_lang['lpn_ex_net1_title']='EPANET Net1, senario na vidhibiti, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net1_desc']='Senario nne chini ya Msingi, siku ya wastani: Siku ya juu (kizidishi cha mahitaji 1.5) na Saa ya kilele (2.25), kila moja ikiwa na mtoto wa mpasuko wa bomba kuu. Mfano wa kubuni wa EPANET wenye klorini, hifadhi 1 ya maji, tanki 1, pampu 1, na vidhibiti viwili vinavyotegemea kanuni. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_ex_net1_si_title']='EPANET Net1, senario na vidhibiti, L/s (SI)';
$ec_lang['lpn_ex_net1_si_desc']='Senario nne chini ya Msingi, siku ya wastani: Siku ya juu (kizidishi cha mahitaji 1.5) na Saa ya kilele (2.25), kila moja ikiwa na mtoto wa mpasuko wa bomba kuu. Mfano wa kubuni wa EPANET wenye klorini, hifadhi 1 ya maji, tanki 1, pampu 1, na vidhibiti viwili vinavyotegemea kanuni. Lita kwa sekunde, kwa mita na milimita.';
$ec_lang['lpn_ex_net2_si_title']='EPANET Net2, L/s (SI)';
$ec_lang['lpn_ex_net2_si_desc']='Mfano wa EPANET huko Branford, Connecticut, uliobadilishwa kutoka galoni kwa dakika, futi, na inchi: miunganiko 35 na tanki 1, bila hifadhi ya maji, bila pampu, na bila vali, takriban kilomita 2 kwa kilomita 4. Floridi, dutu isiyotenda kikemikali, huingia kwenye chanzo kimoja. Lita kwa sekunde, kwa mita na milimita.';
$ec_lang['lpn_ex_net2_title']='EPANET Net2, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net2_desc']='Mfano wa EPANET huko Branford, Connecticut: miunganiko 35 na tanki 1, bila hifadhi ya maji, bila pampu, na bila vali, takriban maili 1 kwa maili 2. Floridi, dutu isiyotenda kikemikali, huingia kwenye chanzo kimoja. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_ex_net3_si_title']='EPANET Net3, L/s (SI)';
$ec_lang['lpn_ex_net3_si_desc']='Mfano wa EPANET huko Novato, California, uliobadilishwa kutoka galoni kwa dakika, futi, na inchi, ukiwa na ramani ya dunia nyuma yake: miunganiko 92, matanki 3, na hifadhi 2 za maji, bila vali, takriban kilomita 8 kwa kila upande. Uigaji wa kipindi kirefu wa saa 24, wenye ufuatiliaji wa chanzo kutoka Ziwa. Lita kwa sekunde, kwa mita na milimita.';
$ec_lang['lpn_ex_net3_title']='EPANET Net3, gpm (US)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ex_net3_desc']='Mfano wa EPANET huko Novato, California, ukiwa na ramani ya dunia nyuma yake: miunganiko 92, matanki 3, na hifadhi 2 za maji, bila vali, takriban maili 5 kwa kila upande. Uigaji wa kipindi kirefu wa saa 24, wenye ufuatiliaji wa chanzo kutoka Ziwa. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_ex_elm_street_title']='Elm Street Center, gpm (US)';
$ec_lang['lpn_ex_elm_street_desc']='Picha ya nyuma, isiyo na viwianishi vya kijiografia. Miunganiko 17, hifadhi 1 ya maji, na pampu 1. Eneo la kibiashara lililotatuliwa kwa mtiririko wa moto pamoja na mahitaji ya siku ya juu, kwa wakati mmoja, likichorwa juu ya ramani ya eneo. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_tool_undo']='Tengua';
$ec_lang['lpn_confirm_example']='Hii inaongeza mfano kwenye mtandao ulio nao tayari. Endelea?';
$ec_lang['lpn_field_diameter']='Kipenyo';
$ec_lang['lpn_demand_tip']='Mtiririko unaotolewa kwenye mtandao katika kifundo hiki. Ingiza namba hasi kwa mtiririko unaoingizwa kwenye mtandao hapa.';
// **THE UNITS STRIP IS TWO GROUPS** (Task 422). The first decides what the numbers in the document
// MEAN, so changing one is a model change and the page asks first; the second is how results are
// read, and changes with no fanfare. Three quantities appear in both because they serve both sides.
// {n} is a whole number.
$ec_lang['lpn_status_reinterpreted']='Thamani ({n}) sasa zinamaanisha {unit}. Hakuna kilichoandikwa upya.';
$ec_lang['lpn_status_converted']='Thamani ({n}) ziliandikwa upya kuwa {unit}.';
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
$ec_lang['lpn_units_length']='Urefu';
// The derived line: degrees for lat/lon, the coordinate system's own unit for an EPSG plane, and
// the length unit for a local grid. A display of what the coordinate system says, never an input.
$ec_lang['lpn_units_mapcoords']='Kuratibu za ramani';
$ec_lang['lpn_units_mapcoords_deg']='digrii';
$ec_lang['lpn_units_usft']='futi za upimaji za Marekani';
$ec_lang['lpn_units_elevhead']='Mwinuko na Kimo';
// Head loss GRADIENT (headloss/length, dimensionless -- grade or gradePercent, same options as
// mpf_/mphl_'s 'slope' family but lpn_'s own 'gradient' family so it can default to gradePercent)
// alongside the existing total head loss (ROADMAP Task 177, Tom agreed 2026-07-30) -- matches
// mpf_/mphl_'s own friction-slope convention rather than inventing a per-1000-length form.
$ec_lang['lpn_result_gradient']='Mteremko wa Upotevu wa Kimo';
$ec_lang['lpn_result_gradient_tip']='Upotevu wa kimo ukigawanywa na urefu wa bomba. Tumia hii kulinganisha mabomba ya urefu tofauti dhidi ya kikomo kimoja cha kubuni.';
$ec_lang['lpn_result_water_age']='Umri wa maji';
$ec_lang['lpn_result_water_age_tip']='Muda ambao maji yanayofika kwenye nukta hii yametumia ndani ya mfumo. Mitiririko inapokutana, namba ni wastani wa umri wa maji yanayowasili, uliopimwa kwa mtiririko. Kwenye tanki ni wastani wa umri wa maji yaliyohifadhiwa, kwa hiyo tanki linalobadilisha maji yake polepole kwa kawaida lina maji ya zamani zaidi kwenye mtandao. Hakuna kikomo cha kisheria cha kulinganisha nacho, kwa hiyo tathmini dhidi ya hali za mfumo unaoigwa.';
$ec_lang['lpn_result_source_share']='Mgao wa chanzo';
$ec_lang['lpn_result_source_share_tip']='Sehemu ya maji yanayofika kwenye nukta hii iliyotoka kwenye kifundo cha ufuatiliaji. Hii ndiyo inayoripotiwa na uchambuzi wa Ufuatiliaji wa chanzo.';
// **THE LINK HALF OF THE THREE QUALITY ANSWERS** (ROADMAP Task 638). EPANET reports a node's own
// value and a LINK's AVERAGE over the water standing in it, so the two are different quantities and
// take different words. Three whole names rather than one name built from a word and a heading: a
// label composed at render time breaks in a gendered, a word-order and a right-to-left language,
// which is the rule in CLAUDE.md under Concept-level label reuse.
$ec_lang['lpn_result_avg_water_age']='Wastani wa umri wa maji';
$ec_lang['lpn_result_avg_source_share']='Wastani wa mgao wa chanzo';
$ec_lang['lpn_result_avg_concentration']='Wastani wa mkusanyiko';
// EPANET's own two link report columns, in EPANET's own words. A friction factor is the
// dimensionless Darcy-Weisbach f the head loss along this link works out to, whichever friction
// method produced the loss, so it has no unit and never crosses one.
$ec_lang['lpn_result_friction_factor']='Sababu ya msuguano';
// **EPANET'S OWN COLUMN NAME, AND THE FIFTH OF ITS LINK REPORT COLUMNS** (ROADMAP Task 652). Not a
// plainer synonym: reaction rate is the term of art an engineer reads on a report, and the number
// shown IS EPANET's own, read off the binary output file it prints that report from. One key and
// no tip beside it, because a link result has no popup row to hang one on -- the two facts a
// reader needs (that it is a MAGNITUDE, and that its unit is the stated concentration per day) are
// carried by the unit mark the legend prints and by dev/water-quality.md until there is a row.
$ec_lang['lpn_result_reaction_rate']='Kiwango cha mmenyuko';
$ec_lang['lpn_result_status']='Hali';
$ec_lang['lpn_result_status_open']='Wazi';
$ec_lang['lpn_result_status_closed']='Imefungwa';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_head_tip']='Nishati ya uwezo ya maji kwenye kifundo hiki, iliyoandikwa kama kimo cha safu ya maji. Ni kimo kamili, ilhali shinikizo ni kipimo cha gauge.';
// A tank's depth and usable volume (Task 783). Depth is head minus the tank bottom, which is our
// Elevation. Volume is zero at the Lowest water depth, so it is NOT EPANET's tank volume, which also
// counts the water below the lowest water depth (that water is in the mixing volume, it just cannot be drawn down).
$ec_lang['lpn_result_depth']='Kina';
$ec_lang['lpn_result_depth_tip']='Kina cha maji tangani wakati unaoonyeshwa, kipimo kikiwa kutoka sakafu ya tanki kwenda juu: kimo ukitoa mwinuko wa tanki.';
$ec_lang['lpn_result_tank_volume']='Ujazo unaopatikana';
$ec_lang['lpn_result_tank_volume_tip']='Ujazo wa maji juu ya kina cha chini kabisa cha maji, kwa hiyo ni sifuri kwenye kina hicho. Ujazo wa tanki wa EPANET pia unajumuisha maji yaliyo chini ya kina cha chini kabisa cha maji, ambayo bado huhesabiwa katika uchanganyaji na umri wa maji, kwa hiyo mwinuko wa tanki hubaki kwenye sakafu ya tanki.';
$ec_lang['lpn_result_pressure']='Shinikizo';
$ec_lang['lpn_result_flow']='Mtiririko';
$ec_lang['lpn_result_velocity']='Kasi';
$ec_lang['lpn_result_headloss']='Upotevu wa Kimo';
// The three reset controls -- Clear project (toolbar), Restore all settings and Delete all projects
// (Settings panel) -- get THREE tips, not one shared one. The shared version claimed they had to be
// "used together" to reach a first-time-visitor state; that is false (Tom caught it 2026-07-31).
// Settings live INSIDE each project document, so deleting every project deletes every setting too:
// Delete all projects alone is the full reset, exactly as init()'s own comment says. Each tip now
// states only its own scope, so none of them can be wrong about the others -- and no tip quotes
// another button's label, which is the cross-key dependency lpn_empty_hint was fixed for.
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_restore_tip']='Rejesha mipangilio ya mradi huu pekee. Mchoro na miradi mingine haibadiliki. Ili kutumia tena seti ya mipangilio, hifadhi faili la mradi lenye mipangilio pekee.';
$ec_lang['lpn_reset_all_tip']='Futa kila mradi, kila picha ya nyuma, kila mpangilio, na chaguo zako za vitengo, kisha pakia upya ukurasa kama anavyouona mgeni wa mara ya kwanza. Huu ndio urejeshaji pekee unaofuta kila kitu.';
// `lpn_tool_clear`, `lpn_tool_clear_tip` and `lpn_confirm_clear` were REMOVED by Task 211 with the
// "Clear project" command itself -- see lpn_edit_delete_network for what replaced it and why.
// Task 263's one-time migration offer. Shown ONCE, on opening a project saved before inputs
// stopped being converted, and never again whatever the answer. Plain text only -- it is built with
// textContent into the dialog body.
$ec_lang['lpn_v2_restore_confirm']='Kikokotoo hiki huhifadhi vitengo vya mradi na maingizo kama yalivyoandikwa, lakini hapo awali kilibadilisha namba kuwa SI kwa ajili ya kuhifadhi. Mradi huu ulihifadhiwa kabla ya mabadiliko hayo, kwa hiyo namba zake zilihifadhiwa kwa SI. Zibadilishe mara ya mwisho kwenda vitengo vya sasa? Ili kukusaidia kuamua, hapa kuna baadhi ya vipenyo ambavyo vingebadilishwa, pamoja na thamani zake kabla na baada:';
$ec_lang['lpn_v2_restore_yes']='Badilisha';
$ec_lang['lpn_v2_restore_never']='Hapana. Usiulize tena.';
$ec_lang['lpn_v2_restore_no']='Funga ili nikague vitengo vya sasa kwanza';
$ec_lang['lpn_storage_too_new']='Mradi huu ulihifadhiwa na toleo jipya zaidi la ukurasa huu, hivyo hauwezi kufunguliwa hapa.';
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
$ec_lang['lpn_tool_file']='Faili';
$ec_lang['lpn_menu_edit']='Hariri';
$ec_lang['lpn_menu_insert']='Ingiza';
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
$ec_lang['lpn_menu_map']='Ramani';
// The street map behind a geographic project (ROADMAP Task 145). "Street map" rather than
// "basemap": a person who has never used GIS knows what a street map is.
//
// **THE MENU'S OWN HIDE/SHOW ROWS RETIRED 2026-09-22** (Tom: "I think we can retire the Hide/Show
// street map and satellite images rows. Detach and attach provide the same functionality."). Map,
// World map, Attach/Detach is now the on/off switch for every project kind. These two SHOW keys
// stay because the corner teaser (refreshBasemapTeaser()) still uses them for its street/satellite
// swap; lpn_basemap_hide, lpn_basemap_satellite_hide, lpn_basemap_tip and lpn_basemap_satellite_tip
// were deleted with the rows -- nothing else read them.
$ec_lang['lpn_basemap_show']='Onyesha ramani ya barabara';
$ec_lang['lpn_basemap_satellite_show']='Onyesha picha za satelaiti';
$ec_lang['lpn_basemap_topo_show']='Onyesha ramani ya topografia';
// **THE PAIR OF NOUNS IS 'local' and 'georeferenced', LOWER CASE** (Tom's own edit of this block,
// 2026-09-16, dev/tom-coordinate-vocabulary-2026-09-16.md: *"The terms we need to use are
// 'Georeferenced' vs. 'Local or Arbitrary'"*). They replaced 'lat/lon' and 'xy'. Nothing renders
// these two: they are the ONE rendering of each project kind that every other string naming it must
// agree with, inside each language, and dev/scripts/mode_name_check.php reads them for exactly that.
$ec_lang['lpn_geomap']='za kijiografia';
$ec_lang['lpn_xymap']='za ndani';
// **ONE ROW FOR UNITS AND COORDINATES** (Task 696, Tom 2026-09-23: *"Combine: 693 and 688 with 696
// as a single wizard"*). The placement steps follow only when the coordinate system changes.
$ec_lang['lpn_file_convert_as']='Badilisha kama…';
// **HIS OWN NAME FOR THE COPY** (Tom, 2026-09-18): the command belongs to the Save as family,
// so its result is a second version of this project and is named the way a second version is.
$ec_lang['lpn_copy_of']='Nakala ya {name}';
// ---- THE CONVERT AS BOX (Task 696) ------------------------------------------------------------
// The three coordinate cases are Tom's own (R-155, 2026-09-22): "EPSG, unnamed (local) georeference,
// and not georeferenced". lat/lon is one EPSG system (EPSG:4326), not a fourth case; EPSG:3857 is a
// projected system in meters since Task 775.
$ec_lang['lpn_convas_title']='Badilisha kama';
$ec_lang['lpn_convas_coordsys_tip']='Mfumo wa kuratibu ambao nakala inabadilishwa kwenda kwao. Ukitofautiana na ule wa mradi huu, hatua mbili za uwekaji hufuata. Kwa mradi ambao tayari una marejeleo ya kijiografia, hatua zote mbili hufunguka zikiwa zimekamilika, tayari kukubaliwa au kubadilishwa.';
// {crs} is the name the map status strip shows for this project's coordinate system.
$ec_lang['lpn_convas_from']='Sasa hivi: {crs}';
$ec_lang['lpn_convas_epsg']='Mfumo wa kuratibu wa EPSG';
$ec_lang['lpn_convas_epsg_tip']='Chagua mfumo wa kuratibu kutoka sajili ya EPSG. WGS 84 (EPSG:4326), latitudo na longitudo, ndio chaguo linalopendekezwa. WGS 84 / Pseudo-Mercator (EPSG:3857), unaoitwa kwa kawaida Web Mercator, hutoa x na y kwa mita, na umbali wake wa ramani huzidi umbali wa ardhini kadiri unavyokuwa mbali na ikweta. Urefu wa mabomba hukokotolewa kama umbali wa ardhini katika mfumo wowote kati ya hiyo miwili.';
$ec_lang['lpn_convas_unnamed']='Marejeleo ya kijiografia yasiyo na jina (ya ndani)';
$ec_lang['lpn_convas_unnamed_tip']='Kuratibu za ndani katika kitengo cha urefu, zikiwa na ramani ya dunia imeambatishwa.';
$ec_lang['lpn_convas_none_tip']='Kuratibu za ndani katika kitengo cha urefu, bila ramani ya dunia kwa sasa.';
$ec_lang['lpn_convas_units_tip']='Vitengo ambavyo nakala inabadilishwa kwenda kwavyo.';
$ec_lang['lpn_convas_round']='Rundisha thamani zilizobadilishwa';
$ec_lang['lpn_convas_round_tip']='Hatua ya kurundisha, inayotumika kwa namba ambazo ubadilishaji huu unaandika upya pekee. Thamani ambazo kitengo chake hakibadiliki huachwa kama zilivyo.';
$ec_lang['lpn_convas_round_none']='Bila kurundisha';
$ec_lang['lpn_convas_round_flow']='Mahitaji na mtiririko';
$ec_lang['lpn_convas_label_col']='Kiambishi tamati';
$ec_lang['lpn_convas_label_tip']='Maandishi yanayoongezwa baada ya thamani hii kwenye lebo za ramani za nakala, kama vile \' mm\' au \' gpm\'. Yamejazwa mapema kutoka kwa kitengo kilichochaguliwa hapo juu; yafute ili kutokuwa na kiambishi tamati.';
$ec_lang['lpn_convas_oneway']='Kubadilisha kurudi ni ubadilishaji wa pili, si kutengua. Namba iliyobadilishwa kisha kubadilishwa kurudi huenda isirudi sawasawa na ilivyoandikwa.';
$ec_lang['lpn_convas_ok']='Badilisha';
// {crs} is the coordinate system's own name, or its code if this build does not know it (Tom,
// 2026-09-25: "What, specifically, is 'that coordinate system'?").
$ec_lang['lpn_convas_no_transform']='{crs} ni mojawapo ya mifumo michache ya kuratibu iliyoorodheshwa isiyo na taarifa za mchoro wa dunia (projection) zinazoweza kutumika, hivyo haiwezi kubadilishwa kwenda au kutoka humo. Hakuna kilichobadilishwa.';
// {name} is the new project's name.
$ec_lang['lpn_convas_done']='Nakala iliyobadilishwa ni {name}. Mradi asili haujabadilika.';
$ec_lang['lpn_convas_cancelled']='Hakuna kilichobadilishwa. Nakala imefungwa, na mradi asili haujabadilika.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_convert_as_tip']='Nakili mradi huu kwenye kichupo kipya na ubadilishe nakala kwenda kwenye mfumo wa kuratibu na vitengo unavyochagua. Mfumo wa kuratibu unapobadilika, mchawi hukuongoza kukuza ramani iliyo nyuma ya mtandao wako kwa makadirio, kisha kupima na kuzungusha mtandao wako kwenye ramani kwa usahihi zaidi. Mradi huu unabaki kama ulivyo hasa. Ili kuweka marejeleo ya kijiografia bila kubadilisha chochote, tumia Ramani, Ramani ya dunia, Ambatisha badala yake.';
// Task 696: a project that already knows where it is (lat/lon, an EPSG coordinate system, or an
// attached world map) opens the placement steps already answered. Tom's own sentence for this case
// from his 2026-09-16 edits, with the step 1 button added because the wizard opens at step 1.
$ec_lang['lpn_georef_answered']='Mradi huu tayari una marejeleo ya kijiografia, hivyo mtandao tayari uko kwenye ramani na hakuna kilichohamishwa. Hakikisha uko mahali sahihi, kisha bonyeza kitufe cha Weka mchoro hapa na kitufe cha Weka mahali hapa.';
$ec_lang['lpn_georef_intro']='Kuweka mchoro kuna hatua mbili. Hatua ya 1 ni ya makadirio: mchoro hubaki bila kusogea kwenye skrini unaposogeza na kukuza ramani iliyo nyuma yake, hadi eneo liwe chini ya mchoro kwa kipimo kinachokaribia sahihi. Hatua hii haina mzunguko. Hatua ya 2 ni ya usahihi: buruta, badilisha ukubwa, na uzungushe mchoro wenyewe. Mradi huanza kwenye ramani ya dunia nzima, kwa hiyo tafuta eneo kwanza, kisha bonyeza kitufe cha Weka mchoro hapa.';
$ec_lang['lpn_georef_adjust']='Mchoro sasa umeambatishwa kwenye ramani, kwa hiyo husogea pamoja na ramani. Buruta mchoro ili kuuhamisha, buruta kona ili kubadilisha ukubwa wake, au buruta kishikizo cha duara juu ya mchoro ili kuuzungusha. Au andika umbali wa ardhini na pembe ya mzunguko hapa chini.';
$ec_lang['lpn_georef_step1']='Hatua 1 ya 2 — haraka';
$ec_lang['lpn_georef_step2']='Hatua 2 ya 2 — sahihi';
$ec_lang['lpn_georef_step1_hint']='Mradi unabaki bila kusogea kwenye skrini. Sogeza na kuza ramani iliyo chini yake hadi ramani ionyeshe takriban mahali sahihi kwa kipimo kinachokaribia sahihi, kisha bonyeza kitufe cha Weka mchoro hapa.';
$ec_lang['lpn_georef_detach']='Ichukue tena';
$ec_lang['lpn_georef_size_prompt']='Upana wa mradi kutoka mashariki hadi magharibi, takriban?';
// ---- The icon-only toolbar (dev/toolbar-icons.md) ----
$ec_lang['lpn_tool_add_chain_tip']='Unganisha miunganiko na mabomba kwa mnyororo: bainisha nukta kwenye ramani ili kuongeza muunganiko, kisha bainisha kila nukta inayofuata ili kuongeza bomba na muunganiko. Bainisha kifundo kilichopo ili kuendelea kutoka kwacho. Bonyeza Escape ili kumaliza mnyororo.';
// The Shape tool (Task 779). The word is Tom's: "we call it a 'Shape'".
$ec_lang['lpn_tool_add_shape']='Kielelezo';
$ec_lang['lpn_tool_add_shape_tip']='Chora nukta, mstari mwingi, au poligoni kwenye ramani. Kielelezo ni maelezo ya ziada na si sehemu ya mtandao. Bainisha kila nukta, kisha bainisha nukta ya mwisho tena, bonyeza Enter, au bofya kulia ili kumaliza. Bainisha nukta ya kwanza tena ili kufunga Kielelezo kuwa poligoni.';
// Edited by TGH 2026-09-07; the Shift sentence rewritten 2026-09-08 on his ruling that Shift keeps
// the selection and toggles what the shape catches (it used to say "add").
$ec_lang['lpn_tool_area_tip']='Chagua eneo kwa dirisha, kitanzi, au poligoni.';
$ec_lang['lpn_area_selected']='{n} zimechaguliwa.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_area_none']='Hakuna kilichopatikana katika eneo hilo.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_vertices_tip']='Ongeza na uondoe kona za bomba. Bainisha nukta kwenye bomba ili kuongeza kona, chagua kona ili kuiondoa, na buruta kona ili kuisogeza. Kona hubadilisha urefu wa kiotomatiki, lakini haziongezi wala kubadilisha upotevu mdogo (wa ndani).';
$ec_lang['lpn_tool_undo_tip']='Urefu wa historia ya kutengua = vitendo 20';
// Edited by TGH 2026-09-07
$ec_lang['lpn_tool_zoom_extent_tip']='Weka mtandao wote ndani ya dirisha la ramani. Ili kukuza hadi mstatili unaoburuta badala yake, bonyeza W au chagua pembetatu ndogo kwenye kona ya kitufe cha upau wa zana cha Onyesha Yote. Tazama pia vidhibiti vya kukuza vilivyo juu kulia mwa ramani.';
$ec_lang['lpn_tool_zoom_selection_tip']='Kuza ramani ili vipengele vilivyochaguliwa vijaze dirisha la ramani. Chagua kipengele kimoja au zaidi kwanza.';
$ec_lang['lpn_tool_zoom_window_tip']='Bainisha pembe au buruta mstatili. Bonyeza tena kwa Onyesha Yote.';
// Tom's wording, 2026-09-25.
// Tom's wording, 2026-09-25.
// Edited by TGH 2026-09-07
$ec_lang['lpn_find_menu_tip']='Tafuta na ubadilishe, rahisi au changamano';
// **"Toolbar"** (Tom renamed it from "Toolbar key" to "Toolbar" on 2026-09-30).
// The row is not a second toolbar and not a repeat of one -- it is the LEGEND for an icon-only
// strip, derived from toolbarIconIndex, and on a touch screen it is the only way to read the
// strip at all without a deliberate press-and-hold. The row earns its place.
$ec_lang['lpn_help_icons']='Alama za upau wa zana';
// ---- The right panel: Visibility ----
$ec_lang['lpn_pane_right_toggle']='Uonekanaji';
$ec_lang['lpn_color_legend_open_tip']='Bonyeza ili kufungua mipangilio ya rangi na kubadilisha rangi hizi.';
$ec_lang['lpn_color_node_field']='Paka rangi vifundo kwa';
$ec_lang['lpn_color_link_field']='Paka rangi viungo kwa';
$ec_lang['lpn_color_ramp_sequential']='Mfululizo';
$ec_lang['lpn_color_ramp_diverging']='Inayotofautiana';
// The ramp picker (ROADMAP Tasks 427 and 429). The RAMPS themselves carry no names on screen --
// the picker is pictures -- so the only strings here are the family headings, the controls beside
// them, and the three ways a typed range limit can be refused.
$ec_lang['lpn_settings_color_classes']='Idadi ya wigo';
// "Data classification method", the trade's own term -- ArcGIS Pro's help page is titled
// "Data classification methods" and QGIS calls the act "Classify"; quantile, natural breaks
// (Jenks) and equal interval are all named there. "Range allocation" was our own coinage and
// appears in none of the reference tools. Tom, 2026-08-19: "Don't drop the 'method'. That's the
// point of this control." -- the dropdown holds METHODS, and the noun alone would name the result.
$ec_lang['lpn_color_mode']='Mgawanyo wa wigo';
$ec_lang['lpn_color_ranges_note']='Mipaka iliyo chini imefungwa mara ikiwekwa; haifuati matokeo yanapobadilika. Kuchagua mbinu ya kuainisha data hapo juu huweka mipaka kutoka hali ya sasa ya mfumo. Ukibadilisha thamani yoyote kwa mkono, mbinu hapo juu inakuwa Mwenyewe.';
$ec_lang['lpn_color_criterion_note']='Mbinu hii huchukua mipaka yake kutoka kiwango cha kubuni, hivyo idadi ya rangi haibadiliki wakati mbinu hii imechaguliwa.';
$ec_lang['lpn_color_break_number']='Mpaka wa wigo lazima uwe namba. Ramani haijabadilika.';
$ec_lang['lpn_color_break_order']='Kila mpaka wa wigo lazima uwe mkubwa kuliko uliotangulia. Ramani haijabadilika.';
$ec_lang['lpn_color_break_count']='Idadi ya mipaka lazima iwe pungufu kwa moja ya idadi ya wigo. Ramani haijabadilika.';
$ec_lang['lpn_color_ramp_qualitative']='Kimaelezo';
$ec_lang['lpn_color_ramp_rainbow']='Upinde wa mvua';
$ec_lang['lpn_color_ramp_rainbow_eg']='sawa na EPANET';
$ec_lang['lpn_color_example_material']='Nyenzo';
$ec_lang['lpn_color_ramp_ylgnbu']='Njano hadi bluu';
$ec_lang['lpn_color_ramp_rdylbu']='Nyekundu hadi bluu, kupitia njano';
$ec_lang['lpn_georef_drop']='Weka mchoro hapa';
$ec_lang['lpn_georef_finish']='Weka mahali hapa';
$ec_lang['lpn_georef_scale']='Umbali wa ardhini kwa kila kitengo cha mchoro';
// Edited by TGH 2026-09-07
// R-219 (Tom, 2026-09-24, answering R-190): the sentence that replaces the retired "These are
// already lat/lon" button -- typing 1 here reaches the same result the button used to, for a file
// whose own numbers should be used unchanged.
$ec_lang['lpn_georef_scale_tip']='Hukokotolewa kiotomatiki. Hariri ili kubadilisha. Andika 1 ili kutumia viwianishi vya faili bila mabadiliko kama umbali wa ardhini, kwa mfano kwa faili isiyo na mfumo wa kuratibu.';
$ec_lang['lpn_georef_rotation']='Zungusha kinyume cha saa (nyuzi)';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_rotation_tip']='Mzunguko wa mchoro mzima kinyume cha saa, ili kuulinganisha na mfumo mpya wa kuratibu.';
// Tom's own wording for these two, from his 2026-09-16 edits (dev/tom-coordinate-vocabulary-2026-09-16.md):
// the wizard now ends on whichever coordinate system File, Convert as chose, not always lat/lon.
$ec_lang['lpn_georef_confirm']='Weka mtandao mahali hapa kwenye ramani? Vipengele bado vinaweza kuburutwa kimoja kimoja baadaye. Kuendelea hubadilisha kuratibu zote kwa wakati mmoja. Ili kurudisha kuratibu za zamani, funga mradi huu bila kuhifadhi na ufungue mradi wa asili.';
$ec_lang['lpn_georef_done']='Huu sasa ni mradi wa lat/lon. Buruta kipengele chochote ili kukisogeza karibu na mahali kilipo halisi.';
$ec_lang['lpn_georef_backdrop_unrotated']='Picha ya nyuma ilihamishwa na kubadilishwa ukubwa pamoja na mchoro, lakini haikuweza kuzungushwa. Tumia Ramani, Picha ya Nyuma, Hamisha ili kuilinganisha.';
$ec_lang['lpn_georef_empty']='Faili hilo halina mtandao ndani yake, hivyo hakuna cha kuweka.';
$ec_lang['lpn_georef_unavailable']='Zana ya kuweka mchoro haikupakia. Pakia upya ukurasa na ujaribu tena.';
// Switching projects while a model is being placed corrupted BOTH of them (Tom, 2026-09-08),
// so the strip refuses and says which two commands end the wizard.
$ec_lang['lpn_georef_tab_locked']='Maliza ubadilishaji kwa kitufe cha "Weka mahali hapa", au bonyeza Ghairi, kabla ya kubadilisha mradi. Uwekaji unatumika kwa mradi huu pekee.';
// Saving during the wizard writes a document whose coordinates are half moved, so Save takes the
// same refusal (Tom, 2026-09-08: *"Maybe the Save button should be disabled for consistency."*).
// Its own sentence rather than the one above: the two commands that end the wizard are the same,
// and "before you switch projects" is not true of a save.
$ec_lang['lpn_georef_save_locked']='Maliza uwekaji kwa kitufe cha "Weka mahali hapa", au bonyeza Ghairi, kabla ya kuhifadhi. Mradi bado unawekwa mahali, hivyo kilichopo skrini si bado kile ambacho kingeandikwa kwenye faili.';
$ec_lang['lpn_goto_menu']='Nenda kwenye latitudo na longitudo…';
// Edited by TGH 2026-09-07
// **TOM'S OWN TWO SENTENCES, 2026-09-08**, replacing a longer pair and an explanation he struck:
// *"The tip clarification is pointless IMO because nobody thinks that a single number is a
// lat/lon."* The parser accepts `38,122` and `38.122` as a pair on his ruling of the same day; the
// examples in lpn_goto_bad show all three shapes, which is where somebody whose last attempt failed
// is actually reading.
$ec_lang['lpn_goto_prompt']='Latitudo na longitudo, kwa mpangilio huo';
$ec_lang['lpn_goto_bad']='Hiyo si latitudo moja na longitudo moja. Jaribu 38 -122, ukiwa na nafasi kati yake.';
$ec_lang['lpn_georef_goto']='Nenda kwa…';
$ec_lang['lpn_georef_twopt']='Tumia sehemu mbili zinazojulikana';
// Edited by TGH 2026-09-07
$ec_lang['lpn_georef_twopt_tip']='Weka mchoro mahali sahihi kabisa pale latitudo na longitudo halisi za nukta mbili kwenye mchoro zinajulikana. Bainisha moja yake, andika latitudo na longitudo yake, kisha fanya vivyo hivyo kwa nukta ya pili. Nafasi, kipimo, na mzunguko hukokotolewa kutoka nukta hizo mbili. Bonyeza tena ili kughairi, au bonyeza Esc.';
$ec_lang['lpn_georef_twopt_pick1']='Bainisha nukta kwenye mchoro wako ambayo latitudo na longitudo yake unaijua.';
$ec_lang['lpn_georef_twopt_pick2']='Sasa bainisha nukta ya pili inayojulikana, iliyo mbali iwezekanavyo na ya kwanza.';
$ec_lang['lpn_georef_twopt_same']='Hiyo ndiyo sehemu uliyochagua kwanza. Chagua nyingine.';
$ec_lang['lpn_georef_twopt_done']='Mchoro sasa umewekwa kwenye nukta mbili zilizoandikwa. Ukague, kisha bonyeza kitufe cha Weka mahali hapa.';

// ---- The bottom pane (ROADMAP Task 434) ----
// One panel below the map, holding a tab for each thing that is read while the map is edited: the
// profile first, tables later. The toggle is on the toolbar because it is the strip a reader
// scans for "what else can this page show me".
$ec_lang['lpn_pane_toggle']='Kidirisha cha chini';
$ec_lang['lpn_pane_toggle_tip']='Onyesha au ficha kidirisha kilicho chini ya ramani. Kina jedwali kwa kila aina ya kipengele, na grafu.';
$ec_lang['lpn_pane_resize']='Buruta ili kufanya kidirisha kirefu zaidi au kifupi zaidi';
$ec_lang['lpn_pane_tab_junctions']='Miunganiko';
$ec_lang['lpn_pane_tab_reservoirs']='Hifadhi za Maji';
$ec_lang['lpn_pane_tab_tanks']='Matanki';
$ec_lang['lpn_pane_tab_pipes']='Mabomba';
$ec_lang['lpn_pane_tab_pumps']='Pampu';
$ec_lang['lpn_pane_tab_valves']='Vali';
$ec_lang['lpn_pane_tab_tip']='Hariri vipengele kama jedwali linalofanana na lahajedwali. Safu wima za matokeo haziwezi kuhaririwa. Tazama Msaada, Maelezo kwa mikato ya kibodi.';
$ec_lang['lpn_pane_popout']='Fungua kwenye kisanduku';
$ec_lang['lpn_pane_none']='Mtandao huu bado hauna hivi.';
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
$ec_lang['lpn_pane_text_attached']='Imeambatanishwa';
$ec_lang['lpn_pane_not_used']='Haitumiki';
// What a filtered table says above its rows, so hidden rows always have a visible cause. {q} is the
// query line, {n} how many rows are showing and {all} how many the table holds unfiltered.
$ec_lang['lpn_pane_filter_note']='Imechujwa kwa {q}. Inaonyesha {n} kati ya {all}.';
$ec_lang['lpn_pane_filter_clear']='Onyesha vyote';
// Added to the filtered table's line (Task 738): rows edited since Filter in table was pressed stay
// in the table even when they no longer match, dimmed and marked, until it is pressed again. {n} is
// how many. Worded as a label and a count so no plural form is needed.
$ec_lang['lpn_pane_filter_stale']='Safu mlalo ambazo hazilingani tena: {n}.';
// Not lpn_pane_none: the network may be full of pipes and none of them match the filter, which is a
// different fact and the one the reader needs.
$ec_lang['lpn_pane_filter_none']='Hakuna kitu kwenye jedwali hili kinacholingana na kichujio.';
// Selection only (Task 757): the Tables pane filtered to what is selected on the map. Parallel to
// lpn_pane_filter_note. The line names the Find filter too when both are on.
$ec_lang['lpn_pane_filter_sel_note']='Uchaguzi pekee. Inaonyesha {n} kati ya {all}.';
$ec_lang['lpn_pane_filter_sel_and']='Imechujwa kwa {q} na uchaguzi pekee. Inaonyesha {n} kati ya {all}.';
$ec_lang['lpn_pane_filter_sel_none']='Hakuna kati ya vipengele vilivyochaguliwa kilicho kwenye jedwali hili.';
$ec_lang['lpn_pane_sel_only']='Uchaguzi pekee';
$ec_lang['lpn_pane_sel_only_none']='Hakuna vipengele vilivyochaguliwa. Chagua vipengele kwenye ramani kwanza.';
// Show scenarios (Tom, 2026-10-05): the table's cell menu switch that lists every asset once per
// scenario, with a Scenario column after ID.
$ec_lang['lpn_pane_scn_show']='Onyesha senario';
// Two switches on the cell menu while Show scenarios is on (Tom, 2026-10-07): keep only the rows whose
// scenario holds a value of its own in this table, and keep only the open scenario's rows.
$ec_lang['lpn_pane_scn_ov_only']='Thamani maalum pekee';
$ec_lang['lpn_pane_scn_cur_only']='Senario ya sasa pekee';
$ec_lang['lpn_pane_inactive_show']='Jumuisha topolojia isiyofanya kazi';
// The line above a table while either switch is on, beside the filter's own Show all. {filters} is one
// or both of the two switch names, joined by a comma; {n} the rows showing, {all} the rows without them.
$ec_lang['lpn_pane_scn_filter_note']='{filters}. Inaonyesha {n} kati ya {all}.';
// The cell menu's item that removes the selected cells' scenario overrides, so each reads what its
// scenario inherits (Tom, 2026-10-06). Greyed when no selected cell holds one.
$ec_lang['lpn_ovm_child_ask']='Ondoa thamani maalum za senario watoto (jumla {n})?';
$ec_lang['lpn_ovm_child_tip']='Senario watoto zina thamani maalum ya thamani hii (jumla {n}). Bofya ili kuondoa thamani zao maalum.';
$ec_lang['lpn_ovm_dot_clear']='Bofya ili kuiondoa.';
$ec_lang['lpn_ovm_dot_set']='Imerithiwa. Bofya ili kuifanya thamani maalum katika senario hii, ikishikilia thamani inayoonyeshwa.';
$ec_lang['lpn_pane_clear_override']='Ondoa thamani maalum';
// The tip on a table cell holding a value set in its row's scenario (Tom, 2026-10-06: "Demand alt.:
// Max day"). {category} is an lpn_alt_cat_* name; {alternative} is the alternative's name, which
// in Basic mode is its scenario's.
$ec_lang['lpn_pane_scn_alt_tip']='{category} mbad.: {alternative}';
// The pin beside the ID in the first column. The ID itself was this control until 2026-09-19,
// underlined and turning link blue; the ID is an ordinary editable cell now and this is the way
// back to the map. It is the button's ONLY name, the button having no text, so it is both the tip
// and what a screen reader says, with the ID read after it.
$ec_lang['lpn_pane_goto_tip']='Kuza na chagua';
$ec_lang['lpn_goto_on_map']='Onyesha kwenye ramani';
$ec_lang['lpn_pane_select_on_map']='Chagua kwenye ramani';
$ec_lang['lpn_pane_unselect_on_map']='Ondoa uteuzi kwenye ramani';
$ec_lang['lpn_pane_print']='Chapisha jedwali';
// Tom, 2026-10-06. Copy with headings puts the heading line, unit included, above the selected cells; plain
// Copy never does. The two Export rows download the whole table as shown.
$ec_lang['lpn_pane_copy_heads']='Nakili pamoja na vichwa vya safu wima';
// Tom, 2026-10-07. File, Export to, ODS/XLSX/CSV file: a box asking which tables and which scenarios.
// {format} is ODS, XLSX or CSV, the file format's own name, never translated.
$ec_lang['lpn_export_table_title']='Hamisha kwa {format}';
$ec_lang['lpn_export_table_current']='Ya sasa';
$ec_lang['lpn_export_table_all']='Yote';
$ec_lang['lpn_export_table_go']='Hamisha';
$ec_lang['lpn_export_table_scn_note']='Matokeo huhamishwa kwa senario iliyokokotolewa mara ya mwisho pekee.';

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
$ec_lang['lpn_menu_project']='Maji';
// THE ONE MENU-BAR ITEM WITH A TIP (Task 499.02). The other five are the words every application
// uses; this one is ours, and the tip says what a person gains by opening it. **The value is TOM'S
// OWN FINAL WORDING, 2026-08-24, and it is set verbatim** -- an earlier draft added "under the map"
// to his sentence, which was both an edit he did not make and factually wrong: the transport sits in
// the TOOLBAR, above the map. Do not qualify this sentence again. The rule it states is in
// dev/looped-network-calculator-scope.md: every command lives in the menu bar, the transport is the
// one exception, and it is exempt because it is a position in a run rather than a command.
$ec_lang['lpn_menu_project_tip']='Kila kitu mahususi kwa uigaji wa mtandao wa maji (isipokuwa vidhibiti vya kuchezesha uhuishaji)';
$ec_lang['lpn_tables_menu']='Majedwali';
// Water > Morph (Task 781; Tom, 2026-10-14: *"I like the term 'Morph' (Transform) for this feature"*;
// first built as Change type, Tom, 2026-10-05: *"It would be nice to provide a tool under Water or Tables
// to Change node type for any asset, where if it has information that can't be ported to the new
// type, we alert and ask."*). The fly-out reuses lpn_tool_add_junction/_reservoir/_tank. The box it
// asks in lists one line per value lost: {id} is the asset's ID, {property} a field label the
// popup already uses, {value} the number or name with its unit, {scenario} a scenario's name.
// dev/asset-type.md.
$ec_lang['lpn_morph_menu']='Badilisha aina';
$ec_lang['lpn_morph_tip']='Badilisha vifundo vilivyochaguliwa kuwa miunganiko, hifadhi za maji, au matanki, au viungo vilivyochaguliwa kuwa mabomba, pampu, au vali. Kila kimoja huhifadhi kitambulisho chake, mahali pake, miunganisho yake, na kila thamani ambayo aina mpya pia ina. Katika Msingi kipengele chenyewe hubadilishwa, na utaulizwa kwanza ikiwa thamani yoyote ingepotea. Katika senario nyingine aina mpya ni thamani maalum katika senario hiyo pekee, na thamani ambazo aina mpya pekee ina huanza kutoka Mipangilio > Vipengele > Thamani za kuanzia.';
$ec_lang['lpn_morph_ok']='Badilisha';
// {ids} lists the selected assets of the other kind (nodes when a link type was chosen, and links
// when a node type was chosen), separated by commas.
$ec_lang['lpn_morph_other_kind']='Kifundo kinaweza kubadilishwa kuwa aina nyingine ya kifundo tu, na kiungo kuwa aina nyingine ya kiungo tu. Havikubadilishwa: {ids}';
// The Properties row shown where a scenario morphs the asset (Task 781): the type it is in this
// scenario, beside the override marker.
$ec_lang['lpn_field_type_tip']='Aina ya kipengele hiki katika senario hii, iliyowekwa na Badilisha aina. Ondoa thamani maalum ili kutumia aina ya senario mzazi.';
$ec_lang['lpn_change_type_lost']='Thamani hizi zitapotea:';
// The key to the lines under it (Tom, 2026-10-06: *"Provide a key for the loss report. 'ID: Lost entry'."*).
$ec_lang['lpn_change_type_key']='Kila mstari: Kitambulisho: sifa na thamani ambayo ingepotea';
$ec_lang['lpn_change_type_line']='{id}: {property} {value}';
$ec_lang['lpn_change_type_line_scenario']='{id}: {property} {value}, katika senario {scenario}';
$ec_lang['lpn_change_type_line_alternative']='{id}: {property} {value}, katika mbadala {alternative}';
$ec_lang['lpn_change_type_more']='Na {n} zaidi.';
// Heads the lines a tank-to-reservoir or reservoir-to-tank change states rather than loses: the
// water surface is carried, so the new head or water depth is listed with its value.
$ec_lang['lpn_change_type_surface']='Hizi huweka uso wa maji mahali ulipokuwa. Kimo cha hifadhi ya maji ni mwinuko wa tanki pamoja na kina cha maji yake, na kina cha maji cha tanki ni kimo cha hifadhi ya maji kuondoa mwinuko wake:';
$ec_lang['lpn_change_type_meaning']='Vidhibiti na kanuni hizi hujaribu kifundo kinachobadilishwa, na zitakisoma tofauti: muunganiko hujaribiwa kwa shinikizo lake, na tanki au hifadhi ya maji kwa kiwango chake cha maji.';
// The link half (Tom, 2026-10-06: "Proceed."). Each heads a list of "ID: entry" lines.
$ec_lang['lpn_change_type_born']='Thamani hizi ni mpya, zimewekwa kama kwenye kipengele kilichochorwa karibuni:';
$ec_lang['lpn_change_type_no_curve']='{id}: Hakuna mkondo wa kimo cha pampu, kwa hiyo pampu haiongezi kimo hadi mkondo uchaguliwe, na uhamishaji wa .inp huiandika kama bomba';
$ec_lang['lpn_change_type_becomes']='{id}: {property} {value}, katika senario {scenario}, inakuwa {new}';
$ec_lang['lpn_change_type_customers']='Ni bomba pekee linalohudumia wateja, kwa hiyo wateja hawa wanaunganishwa badala yake kwenye kifundo kilichoonyeshwa kwenye mabano, ambako mahitaji yao tayari yametumika. Hubaki mahali walipochorwa, na mahitaji yao hayabadiliki:';
$ec_lang['lpn_change_type_setting']='Vidhibiti na kanuni hizi hutoa au hujaribu mpangilio wa kiungo kinachobadilishwa. Mpangilio ni kiasi tofauti kwenye bomba, pampu, na vali, kwa hiyo zitaisoma tofauti:';
$ec_lang['lpn_change_type_rules']='Mistari hii ya kanuni hutaja kiungo kwa aina yake, na itataja aina yake mpya badala yake:';
$ec_lang['lpn_tables_menu_tip']='Tazama na hariri vipengele katika majedwali kwenye kidirisha cha chini.';
// The Run row's own tip, NOT lpn_time_run_tip: this row exists partly to answer "where is my Run
// button?" for somebody whose project recalculates by itself, and that sentence is not true of the
// toolbar button, which is the one that goes away.
// Edited by TGH 2026-09-07
$ec_lang['lpn_run_menu_tip']='Huendesha uigaji. Si lazima wakati "Kokotoa upya kiotomatiki" imewekewa alama katika Mipangilio, Ukokotoaji, Kitatuzi. Alama ikiondolewa, kitufe cha Kokotoa huonekana kwenye upau wa zana.';
// ---- automatic recalculation (Task 467) ----
// "Simulation" rather than "network" or "results": it is the word EPANET uses for working a network
// out over time, and this switch is about the run, not about the drawing.
$ec_lang['lpn_settings_auto_run']='Kokotoa upya kiotomatiki';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_auto_run_tip']='Zima ikiwa ukokotoaji upya ni wa polepole mno. Hii ikiwa imewashwa, kitufe cha Kokotoa kimefichwa.';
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
$ec_lang['lpn_time_run_slow']='Mtandao huu ulichukua sekunde {secs} kukokotoa, na "Kokotoa upya kiotomatiki" imewekewa alama, kwa hiyo hukokotoa baada ya kila mabadiliko. Ili kusitisha hilo na kuonyesha kitufe cha Kokotoa, ondoa alama kwenye "Kokotoa upya kiotomatiki" katika Mipangilio, Ukokotoaji, Kitatuzi.';
// Moved out of the suite-wide More menu, 2026-08-13 (Tom: "the walkthrough is a little
// incongruous... Should it go in the lpn menu instead?"). It should, for two reasons the More menu
// could not satisfy. The post is entirely about THIS calculator, so beside About/Install/Contact
// the plural read as "guides to the calculators" and overstated it; here it needs no qualifier.
// And every other menu-bar item acts on the project, while this one leaves the site -- unremarkable
// as a row inside Help, out of place as a sixth document verb.
$ec_lang['lpn_menu_help']='Msaada';
// PLURAL is literally true and is not aspirational (Tom, 2026-08-13): the single post contains
// three use-case walkthroughs of this calculator. So the row links straight to the post; no blog
// label page is needed to make the plural honest.
//
// The post is in English and the label does NOT say so (Tom, 2026-08-13): "I am inclined to take my
// chances with automatic browser translators and not flag it as English." Browser translation is
// good enough on a blog page, and a permanent "(in English)" cost more, constantly, than the
// occasional reader who meets it untranslated.
$ec_lang['lpn_help_screenshots']='Mkusanyiko wa picha za skrini';
$ec_lang['lpn_help_walkthroughs']='Mafunzo';
// Replaces "Clear project" (Task 211). Tom, 2026-08-04: that command was a vestige of the days when
// this page held ONE project -- with tabs, emptying a project is not a thing anyone needs, because
// starting a new tab and closing the old one is the same act in fewer ideas. What is genuinely still
// wanted is emptying the DRAWING while keeping the project: duplicate a project, delete its network,
// keep its settings and its background image.
$ec_lang['lpn_edit_delete_network']='Futa mtandao';
$ec_lang['lpn_confirm_delete_network']='Futa kila kifundo, bomba, na lebo ya maandishi katika mradi huu? Picha ya nyuma, jina la mradi, na mipangilio vinabaki.';
// Find and replace (Tasks 420, 353 and 389). One panel does all three jobs: an exact ID lookup,
// which is what EPANET's Map Finder does; a condition on a value, which nothing else offers; and a
// write to everything the condition matched. **It is called by the standard name** -- Tom,
// 2026-08-24: "call it the standard 'Find and replace'. Do that under Edit. Very conventional,
// though deceptively understated for such a powerful thing, as always." The understatement is the
// point: a conventional name is what makes a powerful command findable by somebody who has never
// read a word about this page.
$ec_lang['lpn_find_menu']='Tafuta na ubadilishe';
// Copy and Paste properties (Task 782; Tom, 2026-10-12: a clipboard, no confirmation). Identity and
// placement are never pasted.
$ec_lang['lpn_copy_props_menu']='Nakili sifa';
$ec_lang['lpn_copy_props_done']='Sifa za {id} zimenakiliwa.';
$ec_lang['lpn_copy_props_no_overrides']='Hakuna thamani maalum za kunakili.';
$ec_lang['lpn_copy_props_done_ov']='Thamani maalum za {id} katika senario hii zimenakiliwa.';
$ec_lang['lpn_paste_alt_created']='Mbadala wa {category} {name} umeundwa kwa senario hii.';
$ec_lang['lpn_paste_props_menu']='Bandika sifa kwenye uteuzi';
$ec_lang['lpn_paste_props_off_none']='Hakuna kilichonakiliwa. Bofya kulia kipengele au kibonyeze kwa muda mrefu kisha uchague Nakili sifa.';
$ec_lang['lpn_paste_props_off_select']='Chagua vipengele vya kubandikia, kisha uchague Bandika sifa kwenye uteuzi.';
$ec_lang['lpn_paste_props_off_kind']='Hakuna kipengele kilichochaguliwa kinachoweza kupokea sifa zilizonakiliwa.';
$ec_lang['lpn_tsb_menu']='Grafu ya mfululizo wa muda';
// The map's right-click (and long press) menu on a Text and on a dragged label (2026-10-14). Edit text
// opens the in-place editor; Reset position sends a dragged label or an attached Text home.
$ec_lang['lpn_ctx_edit_text']='Hariri maandishi';
$ec_lang['lpn_ctx_reset_position']='Rudisha nafasi';
$ec_lang['lpn_ctx_reset_position_off_tip']='Ni lebo tu au Maandishi yaliyoambatishwa yaliyoburutwa kutoka nafasi yake yenyewe ndiyo yanaweza kurudishwa.';
$ec_lang['lpn_tsb_off_tip']='Inahitaji matokeo ya kipindi kirefu. Weka Muda wote wa kuendesha katika Mipangilio, Ukokotoaji, Muda, kisha ukokotoe.';
$ec_lang['lpn_tsb_close']='Funga grafu';
$ec_lang['lpn_tsb_resize']='Buruta ili kubadilisha ukubwa';
$ec_lang['lpn_tsb_quantity']='Kiasi cha kuchora';
$ec_lang['lpn_tsb_max']='Funga grafu kabla ya kufungua nyingine. Hadi {n} hubaki wazi.';
$ec_lang['lpn_paste_done_one']='Sifa za {id} zimebandikwa kwenye {to}. Thamani zilizobadilika: {n}.';
$ec_lang['lpn_paste_done_many']='Sifa za {id} zimebandikwa kwenye vipengele {m}. Thamani zilizobadilika: {n}.';
$ec_lang['lpn_paste_skip_breakdown']='Havikubandikwa: {n} (mahitaji ni orodha ya kategoria).';
$ec_lang['lpn_paste_skip_valve']='Havikubandikwa: {n} (aina za vali ni tofauti).';
$ec_lang['lpn_find_title']='Tafuta na ubadilishe';
$ec_lang['lpn_find_scope']='Cha kutafuta';
$ec_lang['lpn_find_scope_all']='Vyote';
$ec_lang['lpn_find_scope_source']='Chanzo';
$ec_lang['lpn_find_source_no_chemical']='Hakuna kemikali inayofuatiliwa, kwa hiyo hakuna kifundo chenye chanzo.';
$ec_lang['lpn_find_property']='Sifa';
$ec_lang['lpn_find_condition']='Sharti';
$ec_lang['lpn_find_value']='Thamani';
$ec_lang['lpn_find_btn']='Tafuta';
// THE TABLE FILTER (Task 597). {q} is the query line as the reader wrote it, {n} and {all} are
// whole numbers. Tom, 2026-09-06: "Maybe Find could have next to the Find button a Filter in tables
// button ... with a selector for which table." Task 708, 2026-09-23: the button sits on the
// same line as Find. R-197 (2026-09-25), after the selector was cut and Tom reported "We lost the
// selector now": "I think what is simplest and closest to what we have is a simple 'Filter in
// table' button ... I think it implies that we filter all tables insofar as we can if 'Everything'
// is selected." One button, no selector; which table(s) it fills follows the scope in
// buildFilterRow()/applyTableFilter(), never a control of its own.
$ec_lang['lpn_find_filter_btn']='Chuja kwenye jedwali la sasa';
$ec_lang['lpn_find_filter_tip']='Onyesha tu safu mlalo zinazolingana na "Cha kutafuta" hapo juu, katika kila jedwali lililotafutwa.';
// The multi-table receipt, printed when "Everything" (or a typed compound query) filters more than
// one table at once: one {table}: {n} of {all} row per table the query could be asked of, joined
// into {rows} of the summary line below. Every number is a count already shown on the table's own
// banner; this line only says which tables got one.
$ec_lang['lpn_find_filter_row']='{table}: {n} kati ya {all}';
$ec_lang['lpn_find_filter_summary']='Imechujwa kwa {q}. {rows}.';
// The one case a typed query can reach with no table left to fill: every property it names is one
// no table on this page carries (Everything.Connectivity, filtering junctions and reservoirs and
// tanks, does not reach this line; it is here for a future property that names nothing at all).
$ec_lang['lpn_find_filter_none']='Hoja hii haitumiki kwa jedwali lolote.';
// The conditions read as the middle of a sentence: "ID contains 12", "Pressure below 20".
// Keep them lowercase, so the three pull-downs read left to right, and keep them COPULA-FREE
// (Task 438 Wave 0): a finite verb has to agree with the property noun chosen in the select above
// it, and no one fixed fragment can agree with Diameter, Elevation and Status at once.
// **THE COMPARISON WORDS ARE EPANET'S** (Tom, 2026-09-06: "EPANET uses Below, Equal to, and Above
// for filter comparisons. I like this."). They were "greater than" and "less than" until the table
// filter shipped (Task 597), and one vocabulary across the two boxes is the whole point: a filter
// and a search that teach different words for one idea are two things to learn. The old spellings
// are still ACCEPTED by the query parser, so a line written down before the change still reads.
$ec_lang['lpn_find_op_contains']='ina';
$ec_lang['lpn_find_op_equals']='sawa na';
$ec_lang['lpn_find_op_gt']='kubwa kuliko';
$ec_lang['lpn_find_op_lt']='ndogo kuliko';
// A condition that takes no value: it asks whether the asset states this property at all.
$ec_lang['lpn_find_op_empty']='tupu';
// {n} is a whole number.
$ec_lang['lpn_find_count']='{n} zimepatikana. Chagua moja ili kuiendea.';
$ec_lang['lpn_find_shift_hint']='Shift+bofya ili kubadilisha hali: kuongeza kama hakipo kwenye seti ya uteuzi, au kukiondoa kama tayari kipo kwenye seti ya uteuzi.';
$ec_lang['lpn_find_none']='Hakuna kilicholingana.';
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
$ec_lang['lpn_find_op_top']='{n} za juu zaidi';
$ec_lang['lpn_find_op_bottom']='{n} za chini zaidi';
// EPANET's Map Finder calls this "Adjacent Links". Said plainly here: the pipes, pumps and valves
// that meet at the node you found.
$ec_lang['lpn_find_no_value']='Andika unachotafuta.';
// Task 540: the disconnected-node report. "Disconnected" is three different faults and each is
// said as a CONDITION on one property, so the report is the Find panel with a different condition
// rather than a second tool. Each op completes the sentence "Junction.Connection ___".
$ec_lang['lpn_find_prop_connection']='Muunganisho';
$ec_lang['lpn_find_prop_demand_desc']='Maelezo ya kategoria ya mahitaji';
// **ALL FOUR ARE TOM'S OWN WORDS, 2026-08-26**, and so is the ORDER. His frame: *"I see two
// points, sources and this node. And I see either no connection (missing link) or no open
// connection."* Two points x two kinds of break, plus his original local question, is this menu.
// They NEST -- each row is the one above plus one more way to be cut off -- which is what a
// searcher wants: pick how wide to cast. Earlier wordings ("is cut off for any reason", "is
// behind closed links", "reaches no source") presented four mutually exclusive cases he did not
// recognise, and "is behind closed links" never said behind them RELATIVE TO WHAT. Do not restore.
$ec_lang['lpn_find_op_conn_unlinked']='hakuna viungo kwenye kifundo';
$ec_lang['lpn_find_op_conn_noopen']='hakuna viungo wazi kwenye kifundo';
$ec_lang['lpn_find_op_conn_nolinksource']='hakuna njia ya kiungo kuelekea chanzo';
$ec_lang['lpn_find_op_conn_noopensource']='hakuna njia wazi kuelekea chanzo';
// A result row prints the NARROWEST condition true of that node beside its id, because "no links"
// says more than "no open path to a source" and both are true of the same node. It prints the
// SAME four keys above with the first letter capitalized in code (findConnLabel()), not a second
// capitalized copy of each (Task 699, Tom 2026-09-30: "do the Find redesign").
// "None" is the good news a report is run for, so it is said out loud rather than left as a blank
// box.
$ec_lang['lpn_find_conn_none']='Kila kifundo kimeunganika.';
$ec_lang['lpn_find_conn_no_fixed']='Mtandao huu hauna hifadhi ya maji wala tanki, hivyo hakuna chanzo cha kufikia. Ni hakuna viungo kwenye kifundo na hakuna viungo wazi kwenye kifundo pekee vinavyoweza kutafutwa.';
// Task 540: the query written as one line, above the Find button -- and typed into. The controls
// write it and it writes the controls, so it teaches the shape of a search by being operated from
// either end.
$ec_lang['lpn_find_query_tip']='Utafutaji uliotolewa kama hoja ya maandishi. Kubadilisha hoja husasisha vidhibiti vilivyo hapo juu.';
$ec_lang['lpn_find_query_label']='Hoja';
// Tom's own line, 2026-08-26, and "expandable" is his word: it says the grammar will grow.
$ec_lang['lpn_find_query_hint']='Unganisha masharti kwa NA, AU na ()';
// The two joining words. They are TRANSLATED, like every other word in the query line -- but the
// English spellings are accepted in every language as well, so a query pasted from a colleague or
// from our documentation still runs.
$ec_lang['lpn_find_q_and']='NA';
$ec_lang['lpn_find_q_or']='AU';
// When the typed query says more than three pull-downs can say, the pull-downs LEAVE rather than
// stand there describing a search that is not the one about to run.
$ec_lang['lpn_find_q_aside']='Vidhibiti haviwezi kuonyesha hoja iliyo chini, hivyo vimefichwa.';
$ec_lang['lpn_find_q_restore']='Tumia vidhibiti badala yake';
$ec_lang['lpn_replace_q_bad']='Hoja hii haielewiki, hivyo hakuna kinachoweza kubadilishwa. Irekebishe hapo juu kwanza.';
// The parse errors. Each says what could not be understood and where, and NONE of them is followed
// by a search: a query that cannot be read searches nothing.
// {n} is a whole number; {w} is the word the reader typed; {list} is a comma-separated list of the
// words that would have worked.
$ec_lang['lpn_find_q_err_pos']='(kwenye herufi {n})';
$ec_lang['lpn_find_q_err_empty']='Hoja iko tupu, hivyo hakuna kitakachotafutwa.';
$ec_lang['lpn_find_q_err_scope']='Hakuna kinachoitwa {w} cha kutafuta. Jaribu mojawapo ya: {list}';
$ec_lang['lpn_find_q_err_dot']='Weka nukta kati ya kile cha kutafuta na sifa yake, kama Muunganiko.Kitambulisho';
$ec_lang['lpn_find_q_err_prop']='Si sifa ya {scope}: {w}. Jaribu mojawapo ya: {list}';
$ec_lang['lpn_find_q_err_op']='Si sharti la {prop}: {w}. Jaribu mojawapo ya: {list}';
$ec_lang['lpn_find_q_err_value']='Sharti hili linahitaji thamani baada yake: {op}';
$ec_lang['lpn_find_q_err_quote']='Weka alama za nukuu kuzunguka thamani ya maandishi: {w} si namba.';
$ec_lang['lpn_find_q_err_quote_end']='Maandishi haya yenye nukuu hayana alama ya kufunga.';
$ec_lang['lpn_find_q_err_close']='Mabano haya ( yalifunguliwa na hayakufungwa kamwe.';
$ec_lang['lpn_find_q_err_open']='Mabano haya ) hayafungi kitu chochote.';
$ec_lang['lpn_find_q_err_end']='Hakuna kilichotarajiwa baada ya hapa. Unganisha tafuti mbili kwa {and} au {or}.';
// Replace (Task 389): the same search, plus a write. It sits inside the Find panel, so the heading
// says what the section does to the list above it rather than naming a second tool. "Assets" is the
// word this page already uses for its nodes and pipes.
$ec_lang['lpn_replace_title']='Badilisha vilivyopatikana';
$ec_lang['lpn_replace_prop']='Sifa ya kubadilisha';
$ec_lang['lpn_replace_value']='Thamani mpya';
$ec_lang['lpn_replace_source']='Chanzo cha thamani mpya';
$ec_lang['lpn_replace_asked']='Miinuko iliyoombwa kwa vifundo ({n}). Matokeo huonekana yakipokelewa.';
$ec_lang['lpn_replace_btn']='Badilisha';
// The count IS the confirmation: a bulk write reaches assets spread over a map the user is not
// looking at, so it is shown, and answered, before anything is written. {n} is a whole number.
$ec_lang['lpn_replace_preview']='Badilisha vipengele ({n})?';
$ec_lang['lpn_replace_apply']='Vibadilishe';
$ec_lang['lpn_replace_done']='Vipengele vilivyobadilishwa: {n}. Hili linaweza kutenguliwa kwa hatua moja.';
$ec_lang['lpn_replace_none']='Hakuna kitakachobadilika.';
$ec_lang['lpn_replace_no_value']='Andika thamani mpya.';
$ec_lang['lpn_replace_scope']='Chagua aina moja ya kipengele hapo juu. Badilisha hubadilisha thamani kwenye aina hiyo pekee.';
// ---- the profile view (ROADMAP Task 409) ------------------------------------------------------
// A drawing of the ground and the hydraulic grade line along one chosen route through the network.
// {u} is a unit name, {n} a count and {len} a length; they are substituted, not concatenated, so a
// language that puts the unit somewhere else can.
$ec_lang['lpn_profile_menu']='Wasifu';
$ec_lang['lpn_graphs_menu']='Grafu';
// **THE SYNONYMS ARE IN dev/plain-sentences.md, THE CHANNEL MEANT FOR THEM.** They
// shipped as `lpn_profile_tip_syn` / `lpn_profile_title_syn` -- ordinary $ec_lang keys with no call
// site, which nothing rendered and which a sprint would have translated into 26 languages for
// nobody to read. Sprint 459's Wave 0 found them; Tom ruled the move on 2026-08-24 ("these _syns
// are really needed. Are they simply keyed wrong? I guess 1. My mistake."), which is the written
// permission a plain sentence requires. Same text, correct channel.
$ec_lang['lpn_profile_title']='Wasifu kwa njia';
// Task 433 -- the path chooser. The gesture is Google Directions': click the start node, move over
// the map to see the path, click to add a stop, double-click to finish.
$ec_lang['lpn_profile_draw_start']='Chagua kifundo ambako njia inaanzia.';
$ec_lang['lpn_profile_draw_more']='Sogeza juu ya ramani ili kuona njia. Chagua kifundo ili kukiongeza. Bofya mara mbili ili kumaliza. Esc inaghairi.';
$ec_lang['lpn_profile_draw_blocked']='Hakuna njia kutoka {a} hadi {b}. Chagua kifundo kingine cha kuanzia au cha kuishia.';
$ec_lang['lpn_profile_tap_start']='Chagua kifundo ambako njia inaanzia.';
$ec_lang['lpn_profile_tap_more']='Chagua kifundo ili kuona njia. Bonyeza na ushikilie ili kukiongeza. Gusa mara mbili ili kumaliza. Bonyeza Wasifu tena ili kughairi.';
$ec_lang['lpn_profile_say_idle']='Bonyeza Wasifu tena ili kuchagua njia mpya kwenye ramani.';
$ec_lang['lpn_profile_none']='Bado hakuna njia. Bonyeza Wasifu tena ili kuchagua moja kwenye ramani.';
$ec_lang['lpn_profile_choose']='Chagua kifundo cha kuanzia na kifundo cha kuishia.';
$ec_lang['lpn_profile_no_path']='Vifundo hivi viwili havijaunganishwa na njia yoyote.';
$ec_lang['lpn_profile_no_solve']='Hakuna matokeo bado, hivyo mstari wa ardhi pekee ndio umechorwa.';
$ec_lang['lpn_profile_summary']='Vifundo: {n}, urefu: {len} {u}';
$ec_lang['lpn_profile_axis_station']='Umbali kwenye njia ({u})';
$ec_lang['lpn_profile_axis_elev']='Mwinuko na kimo ({u})';
$ec_lang['lpn_profile_ground']='Uso wa ardhi';
$ec_lang['lpn_profile_hgl']='Mstari wa kimo cha maji';
// ---- Task 509: the two operations the control column took with it ----------------------------
// Task 506 removed the From/To pull-downs and the waypoint chips, and with them the only way to
// change ONE end of a path or take ONE node off it. They come back in an overlay box over the map,
// reached by this button, so the panel stays one line and the map keeps its full width. The four
// keys above (`_from`, `_to`, `_through`, `_clear`) are the box's own labels again.
$ec_lang['lpn_profile_edit']='Hariri';
$ec_lang['lpn_profile_edit_tip']='Badilisha ncha moja ya njia, au ondoa kifundo kimoja kutoka kwake, bila kuchora njia yote tena.';
// **A POINTER/TOUCH PAIR, and the suffix is the VERB each one uses.** `_click` was `_say` until
// Tom read it (2026-08-27: *"What is '_say' supposed to mean? Don't you mean '_click'?"*). He is
// right: its twin is `_tap`, so the only thing the two names can honestly differ by is the word
// inside them, and `_say` named nothing at all.
$ec_lang['lpn_profile_edit_click']='Buruta nukta yoyote kwenye njia ili kuisogeza. Chagua nukta uliyoongeza ili kuiondoa.';
$ec_lang['lpn_profile_edit_tap']='Buruta nukta yoyote kwenye njia ili kuisogeza. Chagua nukta uliyoongeza ili kuiondoa.';
$ec_lang['lpn_profile_edit_nowhere']='Sehemu kwenye njia lazima iwe kifundo. Njia haijabadilika.';
// ---- Task 510: paths kept in the project, by name ---------------------------------------------
// A client report carries the same three or four profiles every time, so a path is worth keeping.
// {n} is a count, {name} a name the user typed and {ids} a list of node names; all substituted.
$ec_lang['lpn_profile_saved']='Njia zilizohifadhiwa';
$ec_lang['lpn_profile_new']='Njia mpya iliyohifadhiwa…';
$ec_lang['lpn_profile_new_name']='Njia {n}';
$ec_lang['lpn_profile_rename']='Badilisha jina la njia…';
$ec_lang['lpn_profile_delete']='Futa njia';
$ec_lang['lpn_profile_open']='Fungua faili la wasifu la EPANET…';
$ec_lang['lpn_profile_file_done']='Wasifu umesomwa kutoka kwenye faili: vifundo {used} kati ya {total} vimepatikana katika mtandao huu.';
$ec_lang['lpn_profile_file_missing']='Vimetajwa kwenye faili lakini havimo katika mtandao huu: {ids}.';
$ec_lang['lpn_profile_file_short']='Faili linataja vifundo vichache kuliko viwili katika mtandao huu, kwa hiyo hakuna wasifu wa kuchora.';
$ec_lang['lpn_profile_prompt_name']='Jina la njia hii';
$ec_lang['lpn_profile_delete_confirm']='Futa njia iliyohifadhiwa {name}? Mchoro wenyewe hautabadilika.';
$ec_lang['lpn_profile_none_saved']='Bado hakuna njia zilizohifadhiwa';
$ec_lang['lpn_profile_missing']='Njia iliyohifadhiwa {name} inatumia vifundo ambavyo havimo kwenye mradi huu: {ids}';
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
$ec_lang['lpn_ts_menu']='Mfululizo wa muda';
$ec_lang['lpn_ts_tip']='Chora grafu ya matokeo ya kipengele kimoja au zaidi kwa muda wa uigaji wa kipindi kirefu.';
$ec_lang['lpn_ts_title']='Thamani dhidi ya muda';
$ec_lang['lpn_ts_group_nodes']='Vifundo';
$ec_lang['lpn_ts_group_links']='Viungo';
$ec_lang['lpn_pgraph_none']='Kipengele hiki hakina matokeo katika uendeshaji wa sasa.';
// The Properties graph's own selector entry for a source share (Tom, 2026-09-30: "In selector, use
// 'Source share from {trace node}'"). Distinct from the shared lpn_result_source_share, which still
// labels the bare quantity everywhere else -- the Tables column, Find's property list, the Labels
// popover and the colour legend -- where naming the trace node in every heading would be clutter.
$ec_lang['lpn_pgraph_source_share_from']='Sehemu ya chanzo kutoka {node}';
$ec_lang['lpn_result_pump_head_tip']='Kimo ambacho pampu huongeza kutoka kuvuta hadi kutoa, kinachoonyeshwa kama namba chanya. Kitatuzi na faili za EPANET hukibeba kama upotevu hasi wa kimo.';
// The Full report puts every node and link in one table, where a node's Head column already sits, so a
// pump's column there says whose head it is. Elsewhere the pump's own row or tab says so, and lpn_result_pump_head is enough.
$ec_lang['lpn_report_pump_head']='Kimo cha pampu';
$ec_lang['lpn_ts_add']='Ongeza vilivyoteuliwa';
// Said out loud rather than ignored: a button that does nothing cannot be told from a broken one.
$ec_lang['lpn_ts_add_none']='Hakuna cha kuongeza kilichopatikana.';
$ec_lang['lpn_ts_clear']='Ondoa vyote';
$ec_lang['lpn_ts_chip_tip']='Ondoa {id} kwenye grafu';
$ec_lang['lpn_ts_none']='Hakuna cha kuchora bado. Chagua vipengele kwenye ramani kisha bofya Ongeza vilivyoteuliwa.';
// The run belongs to EPANET alone, so this is also what a page whose engine is unreachable lands
// on; the status bar says why in that case, and lpn_time_no_period covers the project that has set
// no run time at all.
$ec_lang['lpn_ts_no_frames']='Bado hakuna matokeo ya kipindi kirefu cha muda. Bonyeza Kokotoa ili kuendesha uigaji.';
$ec_lang['lpn_ts_summary']='Vipengele: {n}, nyakati za taarifa: {steps}';
$ec_lang['lpn_ts_axis_time']='Muda uliopita';
// EPANET's Frequency Plot (Task 600): one value over every junction or every pipe, at the time the
// map shows, against the percent of them less than it. "Percent less than" is EPANET's own axis
// title. {n} and {total} are counts, {time} an elapsed time; all substituted, never concatenated.
// The Junctions/Pipes choice reuses lpn_pane_tab_junctions and lpn_pane_tab_pipes.
$ec_lang['lpn_freq_menu']='Marudio';
$ec_lang['lpn_freq_tip']='Usambazaji wa marudio wa sifa';
$ec_lang['lpn_freq_title']='Usambazaji wa thamani';
$ec_lang['lpn_freq_none']='Hakuna matokeo ya thamani hii bado, hivyo hakuna cha kuchora.';
$ec_lang['lpn_freq_summary']='Vilivyochorwa: {n} kati ya {total}';
$ec_lang['lpn_freq_summary_time']='Vilivyochorwa: {n} kati ya {total}, katika {time}';
$ec_lang['lpn_freq_axis_percent']='Asilimia iliyo chini ya';
// EPANET's Contour Plot (Task 600), drawn as a layer under the map rather than in a window of its
// own, from the pipes outward. {n} and {p} are counts, {k} and {i} numbers, {u} a unit symbol, {m} a
// distance in metres; all substituted. lpn_contour_buffer_unit follows the Buffer number box.
// lpn_contour_consent_1..4 are the terrain question's four paragraphs, reworded for what the contour
// plot sends: tile numbers for the network's area, not each node's latitude and longitude.
$ec_lang['lpn_contour_menu']='Kontua';
$ec_lang['lpn_contour_tip']='Onyesha mchoro wa kontua kwenye ramani: rangi za vifundo zinaenea kando ya mabomba na pembeni mwake, pamoja na mistari ya kontua yenye lebo. Hufungua kisanduku cha kuurekebisha au kuuzima.';
$ec_lang['lpn_contour_plot']='Kontua: mchoro';
$ec_lang['lpn_contour_show']='Onyesha mchoro';
$ec_lang['lpn_contour_fill']='Kujaza';
$ec_lang['lpn_contour_fill_tip']='Laini huchanganya rangi kutoka daraja moja hadi jingine. Bendi hupaka kila daraja la ufunguo wa rangi rangi moja tambarare.';
$ec_lang['lpn_contour_fill_smooth']='Laini';
$ec_lang['lpn_contour_fill_bands']='Bendi';
$ec_lang['lpn_contour_opacity']='Uwazi wa kujaza';
$ec_lang['lpn_contour_lines']='Mistari ya kontua';
$ec_lang['lpn_contour_interval']='Muda';
$ec_lang['lpn_contour_buffer']='Eneo la pembeni (× urefu wa kati wa bomba)';
$ec_lang['lpn_contour_buffer_unit']='× urefu wa kati wa bomba';
$ec_lang['lpn_contour_buffer_tip']='Umbali wa rangi kutoka kila bomba, kama kizidishi cha urefu wa kati wa mabomba. Rangi hufifia katika sehemu ya nje.';
$ec_lang['lpn_contour_few']='Vifundo ni vichache mno kuchora kontua.';
$ec_lang['lpn_contour_support']='Mchoro wa kontua: vifundo {n}, vimekadiriwa kando ya mabomba {p} na hadi mara {k} ya urefu wa kati wa bomba pembeni mwake. Hakuna rangi kuvuka pampu, vali, au viungo vilivyofungwa.';
$ec_lang['lpn_contour_support_lines']='Mistari ya kontua kila {i} {u}.';
$ec_lang['lpn_contour_too_many']='Mistari ya kontua ni mingi mno kwa muda huu; ongeza muda ili ichorwe.';
$ec_lang['lpn_contour_dem']='Ardhi kati ya vifundo kutoka Mapbox DEM';
$ec_lang['lpn_contour_dem_tip']='Kati ya vifundo, shinikizo ni kimo cha maji kilichokadiriwa ukitoa kimo cha ardhi kutoka Mapbox DEM, kwa hiyo linaweza kushuka chini ya shinikizo la chini kabisa la kifundo kwenye kilima ambacho mtandao hauna kifundo. Chukulia ardhi kama ramani ya kontua, si upimaji wa ardhi.';
$ec_lang['lpn_contour_support_dem']='Kati ya vifundo, shinikizo ni kimo cha maji kilichokadiriwa ukitoa mwinuko wa ardhi kutoka Mapbox DEM, uliochukuliwa kila baada ya mita {m} hivi.';
$ec_lang['lpn_contour_dem_failed']='Ardhi haikuweza kusomwa kutoka Mapbox DEM, kwa hiyo shinikizo linakadiriwa kati ya vifundo pekee.';
$ec_lang['lpn_contour_consent_1']='Kuchora shinikizo juu ya ardhi kunatuma eneo ambalo mtandao wako unafunika, kama namba za vigae vya ramani ya Mapbox, kwenda api.mapbox.com, ili kusoma kimo cha ardhi huko.';
$ec_lang['lpn_contour_consent_2']='Hili ni swali tofauti na picha za ramani nyuma ya mradi wako. Picha hizo zinasema tu unakotazama. Vigae hivi vinasema mtandao wako ulipo. Mapbox itapokea namba hizo za vigae na anwani yako ya IP. Hatutumi kingine chochote: si jina, si mabomba, si mradi. Hatuhifadhi kumbukumbu yake, na hakuna kinachohifadhiwa kwenye kifaa hiki isipokuwa jibu lako kwa swali hili.';
$ec_lang['lpn_contour_consent_3']='Je, tunaruhusiwa kutuma namba za vigae vya eneo la mtandao wako kwa Mapbox?';
$ec_lang['lpn_contour_consent_4']='Ukisema hapana, kila kitu kingine kwenye ukurasa huu kinaendelea kufanya kazi kama sasa, na mchoro wa kontua unachorwa kati ya vifundo pekee. Tunakumbuka ndiyo ili tusikuulize tena. Hapana haihifadhiwi kabisa.';
// EPANET's System Flow plot (Task 600). "System flow" is its Graph Selection name, "System flow
// balance" its window title, "Produced" and "Consumed" its series. The definition is its own code
// (Fgraph.pas GetSysFlow): junction and reservoir demands only, split by sign; tanks in neither.
// The axis reuses lpn_result_flow and lpn_ts_axis_time.
$ec_lang['lpn_sysflow_menu']='Mizani ya mtiririko';
$ec_lang['lpn_sysflow_tip']='Chora grafu ya jumla ya mtiririko unaozalishwa na jumla ya mtiririko unaotumika dhidi ya muda, katika uigaji wa kipindi kirefu cha muda. Matanki hayamo katika jumla yoyote, kwa hiyo mistari miwili inapotengana, matanki yanajaa au yanapungua.';
$ec_lang['lpn_sysflow_title']='Mizani ya mtiririko';
$ec_lang['lpn_sysflow_produced']='Unaozalishwa';
$ec_lang['lpn_sysflow_produced_tip']='Jumla ya mtiririko unaoingia kwenye mtandao kutoka hifadhi za maji na kutoka mahitaji hasi.';
$ec_lang['lpn_sysflow_consumed']='Unaotumika';
$ec_lang['lpn_sysflow_consumed_tip']='Jumla ya kila hitaji chanya: maji yanayochotwa kutoka mtandaoni kwenye miunganiko, na mtiririko wowote unaoingia kwenye hifadhi ya maji.';
$ec_lang['lpn_view_units']='Vitengo';
// Offered only when more than one file has unsaved changes, which is the only time it beats Save.
$ec_lang['lpn_file_saveall']='Hifadhi vyote';
// {n} is a whole number. Assigned at creation as a real, renameable name -- and it is the LOWEST
// number not currently in use, so closing Project 2 makes the next new project Project 2 again. A
// counter that only ever went up would reach "Project 47" in an afternoon and read as a fault.
$ec_lang['lpn_project_numbered']='Mradi{n}';
$ec_lang['lpn_project_copy_suffix']='(nakala)';
$ec_lang['lpn_project_rename']='Badilisha Jina';
// The File menu. "New" is the same act as the + tab, deliberately: one function, two doors.
$ec_lang['lpn_file_new']='Mradi Mpya…';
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
$ec_lang['lpn_new_coordsys']='Mfumo wa kuratibu';
$ec_lang['lpn_new_coordsys_tip']='Chagua mfumo wa kuratibu wa mtandao wako. Njia pekee ya kubadilisha chaguo hili ni kwa “Faili, Badilisha kama…” kwenda mradi mpya, na ubadilishaji huo ni wa makadirio.';
// **DELETED 2026-09-25: lpn_new_coordsys_geo / lpn_new_coordsys_geo_tip.** Don't expose the word
// "projection" (dev/session-handoff.md RULINGS); once reworded, both were the identical string
// lpn_convas_epsg / lpn_convas_epsg_tip already carries, so the radio reuses those keys rather than
// keeping a second copy that could drift from Convert as's own wording of the same thing.
$ec_lang['lpn_new_coordsys_local']='Ya ndani, mchoro rahisi, au maalum';
$ec_lang['lpn_new_coordsys_local_tip']='Haijawekewa marejeleo ya kijiografia. Ambatisha picha yako mwenyewe ya nyuma au usiweke yoyote.';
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
$ec_lang['lpn_crs_view']='Chuja kwa mwonekano wa ramani';
$ec_lang['lpn_crs_view_tip']='Toa tu mifumo ya kuratibu inayofunika mahali ambapo ramani inaonyesha. Ondoa alama ili kusoma orodha nzima.';
$ec_lang['lpn_crs_place']='Tafuta jina la mahali';
$ec_lang['lpn_crs_place_tip']='Utafutaji hutumwa kwenye huduma ya majina ya mahali ya OpenStreetMap, na idhini huombwa mara ya kwanza. Mradi mpya wa kijiografia pia huanzia mahali palipopatikana hapa.';
$ec_lang['lpn_crs_search']='Tafuta';
$ec_lang['lpn_crs_name']='Chuja jina la mfumo wa kuratibu';
$ec_lang['lpn_crs_name_tip']='Maandishi yanayochuja orodha: ni mifumo ya kuratibu tu ambayo jina au msimbo wake wa EPSG una maandishi hayo ndiyo huonyeshwa.';
$ec_lang['lpn_crs_list_tip']='Mifumo ya kuratibu inayopita vichujio vilivyo hapo juu. Chagua mmoja, kisha bonyeza Sawa.';
// Said rather than left blank: a filter that is on and filtering nothing looks broken.
$ec_lang['lpn_crs_noview']='Hakuna mahali palipotafutwa bado, hivyo orodha nzima inatolewa. Tafuta mahali hapo juu au kuza ramani ili kupunguza orodha.';
$ec_lang['lpn_crs_count']='Mifumo ya kuratibu {n} kati ya {total} imeorodheshwa.';
// The same count when the list is filtered by the whole network's extent (File, Convert as, Tom
// 2026-09-26: "should automatically filter EPSG CRSes for the displayed area or network extents"),
// so the reader knows why the list is short. The Filter by map view box above still shows them all.
$ec_lang['lpn_crs_count_network']='Mifumo {n} kati ya {total} ya kuratibu inashughulikia mtandao huu.';
// Shown beside a coordinate system in the chooser, and beside the chosen one in the New project box,
// when this page has no transform for it. Short on purpose: it sits at the end of a register name
// that can already run to 50 characters.
$ec_lang['lpn_crs_unplaceable_mark']='(hakuna ramani)';
// Shown beside WGS 84 (EPSG:4326) in the chooser only (Task 775), never on the status strip.
$ec_lang['lpn_crs_suggested_mark']='(inapendekezwa)';
// The same fact in a sentence: when such a project is created, and when Go to or place name search
// is used on one. File, Convert as says it in its own words (lpn_convas_no_transform).
$ec_lang['lpn_crs_unplaceable']='{crs} ni mojawapo ya mifumo michache ya kuratibu iliyoorodheshwa isiyo na taarifa za mchoro wa dunia (projection) zinazoweza kutumika. Hii inamaanisha ramani ya dunia, utafutaji wa majina ya mahali, na miinuko ya DEM havifanyi kazi. Kuratibu zako hazibadiliki.';
// What the status strip says when a project has no projection at all. The local grid is a plane the
// user declared the meaning of, and it sits nowhere on the Earth.
// **AND WHAT IT SAYS WHEN THE WORLD MAP IS ATTACHED BUT NAMES NO COORDINATE SYSTEM** (Tom,
// 2026-09-17). The custom georeference wizard defines a coordinate system of its own -- an anchor
// point, a scale and a turn -- and no register has a name or a number for it, so the strip says
// that it has one and that it is nobody's. Lower case: it is not a proper name.
$ec_lang['lpn_crs_unnamed']='isiyo na jina';
$ec_lang['lpn_crs_none']='Haijawekewa marejeleo ya kijiografia';
// **THE ONE PLACE THIS PAGE NAMES A lat/lon PROJECT'S COORDINATE SYSTEM** (R-218/2026-09-25: Tom
// asked for WGS 84 (EPSG:4326) as an ordinary catalogue entry, so this now reads that entry
// (`crsDisplayName()` in js/looped-network.js) instead of carrying its own wording -- the register's
// own name for 4326 already says what R-218 needed said, and a second string that could drift from
// the catalogue's is one this page no longer needs.
// Edited by TGH 2026-09-07
// Task 584: the page-wide rule stated where it is decided. A new project gets the hard-coded
// defaults; a preference is a template FILE rather than an invisible saved setting.
// Edited by TGH 2026-09-07
$ec_lang['lpn_new_units_tip']='Vitengo na mipangilio mingine huhifadhiwa pamoja na kila mradi, hivyo chaguo hili ni la mradi huu pekee na halihifadhiwi kama mpangilio wa kivinjari. Ili kutumia tena mapendeleo, hifadhi mradi mtupu kama kiolezo na anzisha kila mradi mpya kutoka humo.';
// A worked example rather than an instruction, in the placeholder where an instruction would be
// read as the answer. Petaluma is the example js/lpn-search.js already uses.
$ec_lang['lpn_new_place_hint']='Zanzibar, Tanzania';
// The button that does the thing. "Create", not "OK": a dialog's OK says nothing about what is
// about to happen, and this one makes a project.
$ec_lang['lpn_new_create']='Unda';
$ec_lang['lpn_file_open']='Fungua…';
$ec_lang['lpn_file_save']='Hifadhi';
$ec_lang['lpn_file_saveas']='Hifadhi kama…';
$ec_lang['lpn_file_revert']='Rudisha';
// Recent files (Task 258). "Files", not "projects": a project you closed was discarded, but the file
// it was saved to is still on the disk, and that is what this list reopens.
$ec_lang['lpn_file_recent']='Faili za hivi karibuni';
// Edited by TGH 2026-09-07
$ec_lang['lpn_recent_denied']='Ruhusa ya kufungua faili hilo haikutolewa, hivyo halikufunguliwa.';
$ec_lang['lpn_recent_gone']='Imeshindwa kufungua {file}. Huenda lilihamishwa, kubadilishwa jina, au kufutwa, hivyo liliondolewa kwenye orodha ya hivi karibuni.';
// The tab strip. These are titles on small controls, so each has to stand alone with no sentence
// around it.
$ec_lang['lpn_tab_new']='Mradi mpya';
$ec_lang['lpn_tab_all']='Miradi yote';
$ec_lang['lpn_tab_menu']='Menyu ya mradi';
$ec_lang['lpn_tab_duplicate']='Nakili';
$ec_lang['lpn_tab_move_left']='Hamisha kushoto';
$ec_lang['lpn_tab_move_right']='Hamisha kulia';
$ec_lang['lpn_tab_unsaved']='Haijahifadhiwa kwenye faili';
$ec_lang['lpn_import_bad_file']='Faili hilo halikuweza kusomwa kama mradi uliohifadhiwa kutoka ukurasa huu.';
$ec_lang['lpn_import_no_room']='Hifadhi ya kivinjari haitoshi kuongeza mradi huu. Futa mradi usioutumia tena kisha ujaribu tena.';
// ---- EPANET .inp import (ROADMAP Task 196) ----
// The import REPORTS every difference between the file and what this page can hold, so each
// lpn_inp_drop_* key is one whole sentence naming one thing that changed and why. They are joined
// to a list of asset IDs at render time and to nothing else -- no key here is a fragment of
// another sentence, and none may become one.
// {file} is a file name; {nodes}, {links} and {units} are numbers and a unit name. Word order is
// the translator's to choose.
$ec_lang['lpn_dialog_ok']='Sawa';
// **TASK 718** (Tom, 2026-09-25: *"We have three import items. It's probably time for an Import
// sub-menu."*). The three rows -- surveyed points, an EPANET file, and libraries -- now open as a
// fly-out off one row, the same submenu idiom Help > Toolbar already uses. Each row keeps its
// own existing key and tip; only this one row is new.
$ec_lang['lpn_file_import_menu']='Leta…';
$ec_lang['lpn_file_import_inp']='Faili la EPANET…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_import_inp_tip']='Unda mradi mpya kutoka faili la EPANET, au, mradi ukiwa wazi, uusasishe kutoka faili hilo. Faili ni umbizo la kuhamisha la .inp (linalopendekezwa) au umbizo asilia la .net (njia ya mwisho). Ili kufungua pia modeli ya EPANET-MSX, chagua faili lake la .msx kwa wakati mmoja.';
// The other direction (Task 281). A DOWNLOAD, so the word is Export rather than Save: this page
// keeps no handle on an `.inp` and never writes back to one.
// File > Export is a submenu (Tom, 2026-10-06), so its rows drop the verb the heading carries. The
// two keys above are what the rows were called before it.
$ec_lang['lpn_file_export_menu']='Hamisha…';
$ec_lang['lpn_file_export_item_inp']='Faili la EPANET…';
$ec_lang['lpn_file_export_item_geojson']='Faili la GeoJSON…';
$ec_lang['lpn_file_export_item_ods']='Faili la ODS…';
$ec_lang['lpn_file_export_item_xlsx']='Faili la XLSX…';
$ec_lang['lpn_file_export_item_csv']='Faili la CSV…';
$ec_lang['lpn_file_export_tables_tip']='Pakua majedwali kama kidirisha cha Majedwali kinavyoyaonyesha, katika kitabu kimoja cha kazi chenye karatasi kwa kila jedwali (na kwa kila senario unayochagua), pamoja na karatasi kwa kila maktaba yenye vipengee: miundo, mikondo, aina za bomba, viungio, vidhibiti, na kanuni. Matokeo yanajumuishwa kwa senario iliyokokotolewa mara ya mwisho pekee.';
$ec_lang['lpn_file_export_csv_tip']='Pakua jedwali kama kidirisha cha Majedwali kinavyolionyesha. Jedwali moja huja kama faili moja la CSV bila maktaba. Majedwali au senario kadhaa huja kama faili moja la zip la mafaili ya CSV, pamoja na faili kwa kila maktaba yenye vipengee. Matokeo yanajumuishwa kwa senario iliyokokotolewa mara ya mwisho pekee.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_file_export_inp_tip']='Pakua mtandao huu kama faili la EPANET .inp (ndani ya faili la zip pamoja na picha yake ikiwa ipo). Chochote ambacho muundo wa .inp hauwezi kubeba kinaorodheshwa baadaye.';
$ec_lang['lpn_status_inp_exported']='{file} imehamishwa.';
$ec_lang['lpn_status_inp_exported_picture']='Imehamisha {zip}, lenye faili la EPANET {file}, picha yake ya nyuma {picture}, na faili la kuratibu {world}. Toa vyote vitatu kwenye folda moja, kisha fungua .inp hapo kwenye EPANET; picha huambatana nalo.';
$ec_lang['lpn_status_inp_exported_no_picture']='Imehamisha {file}. Picha ya nyuma haikuweza kuhifadhiwa, kwa hiyo .inp haitaji yoyote; kwenye EPANET, iongeze kwa View > Backdrop > Load.';
// {n} is a whole number. Said plainly rather than hidden: a file that quietly loses a pump curve is
// the failure this whole feature exists to prevent.
$ec_lang['lpn_inp_export_flat_customers_inactive']='Wateja {n} kati ya hawa wamekabidhiwa muunganiko ambao haufanyi kazi katika senario hii, kwa hiyo mahitaji yao hayamo kwenye faili.';
$ec_lang['lpn_inp_export_flat_inactive_controls']='Vidhibiti na kanuni hizi hurejelea kipengele ambacho hakifanyi kazi katika senario hii, kwa hiyo hazimo kwenye faili: {ids}';
$ec_lang['lpn_inp_export_differences']='Vitu {n} ambavyo muundo wa .inp hauwezi kubeba.';
$ec_lang['lpn_inp_export_difference_one']='Jambo moja ambalo muundo wa .inp hauwezi kubeba.';
$ec_lang['lpn_inp_export_refused']='Mradi huu hauwezi kuandikwa kama faili la EPANET: {detail}';
// Task 772: File > Export DXF file. The model's data for AutoCAD and other CAD programs.
$ec_lang['lpn_file_export_item_dxf']='Faili la DXF…';
$ec_lang['lpn_file_export_dxf_tip']='Pakua mtandao huu kwa AutoCAD na programu nyingine za CAD. Vifundo huandikwa kama vizuizi vya alama; mabomba, pampu, na vali huandikwa kama mistari mingi; na kila kipengele hubeba kitambulisho chake na thamani za sifa, katika vitengo vya mradi, kama sifa za kizuizi.';
$ec_lang['lpn_dxf_export_no_utm']='Faili la DXF halikuandikwa: mtandao huu uko nje ya latitudo ambazo UTM inazifunika (80° S hadi 84° N), na mchoro unahitaji gridi tambarare ya kuchorwa juu yake.';
$ec_lang['lpn_dxf_export_refused']='Faili la DXF halikuandikwa: ubadilishaji wa viwianishi unaohitajika haukupakiwa. Angalia muunganisho kisha ujaribu tena.';
$ec_lang['lpn_dxf_export_failed']='Faili la DXF halikuandikwa: hitilafu kwenye ukurasa huu iliizuia ({error}).';
// The read-me written into the file as a block of attributes, on a layer that does not plot; the
// file writes it in capital letters. Each says what
// the coordinates are and claims no coordinate system the file does not have. {unit} is a length
// unit as written in English (ft, m), not translated; {crs} is a coordinate system name with its EPSG code.
$ec_lang['lpn_dxf_note_grid']='Viwianishi: X na Y za mradi huu, katika {unit}. Hakuna mfumo wa viwianishi ulioelezwa.';
$ec_lang['lpn_dxf_note_crs']='Viwianishi: {crs}, kama mradi huu unavyoeleza.';
$ec_lang['lpn_dxf_note_geo']='Viwianishi: {crs}, katika mita, si latitudo na longitudo. Latitudo na longitudo za mradi zilibadilishwa kuwa gridi hiyo.';
$ec_lang['lpn_dxf_exported_geo']='Imehamishwa {file}. Viwianishi vyake ni {crs}, katika mita, si latitudo na longitudo.';
// {prefix} is the layer-name prefix, C-WATR-MODL-; {example} is a whole layer name such as
// C-WATR-MODL-NODE-BASE.
$ec_lang['lpn_dxf_note_blocks']='Tabaka zinaitwa {prefix}, msimbo wa kipengele, kistari cha kuunganisha, na mbadala, kama katika {example}. Kila kipengele ni kizuizi kilichowekwa kwa kipimo 1 chenye sifa za urefu wa kitengo 1; kipimo cha vizuizi kibadilishwe ili kuweka urefu wa maandishi. Kila sifa inaonekana; sifa za kipengele kimoja zimepangwa wima kwenye safu kando ya alama yake.';
// {n} is a whole number; {max} is 2049. Each shortened value ends in three periods (...).
$ec_lang['lpn_dxf_note_shortened']='Thamani ndefu kuliko faili la DXF linavyoruhusu (herufi {max}): {n}. Kila moja ilifupishwa na kuishia kwa nukta tatu.';
// {n} is a whole number; {tag} is an attribute tag in capitals, BASE_DEMAND in English.
$ec_lang['lpn_dxf_note_categories']='Miunganiko yenye kategoria zaidi ya moja za mahitaji: {n}. Sifa yao ya {tag} ina jumla ya mahitaji ya msingi ya kategoria zote.';
// GeoJSON export (Task 728). The command is worded like Export EPANET file. Positions in a GeoJSON
// file are always longitude and latitude (RFC 7946), so a project with no place on the Earth is
// refused and told how to get one, never written with an invented coordinate system.
$ec_lang['lpn_file_export_geojson_tip']='Pakua mtandao huu kama faili la GeoJSON kwa QGIS, ArcGIS Pro, na programu nyingine za GIS. Miunganiko, matanki, na hifadhi za maji ni nukta, na mabomba, pampu, na vali ni mistari inayofuata kona zake. Nafasi ni latitudo na longitudo. Matokeo yanajumuishwa tu mtandao ukiwa umetatuliwa.';
// Workspace export and import (Tom, 2026-10-07). {file}, {n}, {r}, {u} and {version} are filled in by the page.
$ec_lang['lpn_file_export_item_workspace']='Nafasi ya kazi…';
$ec_lang['lpn_file_export_workspace_tip']='Pakua faili dogo lenye mpangilio wa ukurasa huu: mahali vidirisha, safu wima za jedwali na visanduku vilipo, ukubwa wake, na vipi viko wazi, vimewekwa kando au vimefichwa, pamoja na chaguo za onyesho za ukurasa huu, kama vile viputo vipi vya msaada na kadi ya kuelea vinaonyeshwa. Miradi yako, mipangilio ya mradi na vidakuzi (lugha, idhini, vitengo) haviko ndani yake. Lipakie kwenye skrini au kivinjari kingine kwa Faili, Leta, Nafasi ya kazi.';
$ec_lang['lpn_file_import_workspace']='Nafasi ya kazi…';
$ec_lang['lpn_file_import_workspace_tip']='Tumia faili la nafasi ya kazi lililohifadhiwa kwa Faili, Hamisha, Nafasi ya kazi: mpangilio wa vidirisha, safu wima za jedwali na visanduku, na chaguo za onyesho za ukurasa huu, kama vile viputo vipi vya msaada na kadi ya kuelea vinaonyeshwa. Miradi yako na vidakuzi haviguswi.';
$ec_lang['lpn_workspace_exported']='Nafasi ya kazi imehifadhiwa kwenye {file}: mipangilio {n}.';
$ec_lang['lpn_workspace_imported']='Nafasi ya kazi imetumika kutoka {file}. Mipangilio iliyotumika: {n}. Iliyorudishwa kwenye chaguo-msingi: {r}.';
$ec_lang['lpn_workspace_ignored']='Maingizo yaliyopuuzwa kwa kuwa hayakutambuliwa: {u}.';
$ec_lang['lpn_workspace_refused_unreadable']='Faili hili halikuweza kusomwa kama nafasi ya kazi, kwa hiyo hakuna kilichobadilishwa.';
$ec_lang['lpn_workspace_refused_format']='Hili si faili la nafasi ya kazi lililohifadhiwa na ukurasa huu, kwa hiyo hakuna kilichobadilishwa.';
$ec_lang['lpn_workspace_refused_newer']='Faili hili la nafasi ya kazi lilihifadhiwa na toleo jipya zaidi la ukurasa huu (umbizo {version}), kwa hiyo hakuna kilichobadilishwa.';
$ec_lang['lpn_workspace_confirm']='Badilisha mpangilio wa nafasi ya kazi wa kivinjari hiki na ule ulio kwenye faili?';
$ec_lang['lpn_workspace_refused_storage']='Hifadhi ya kivinjari imejaa au haipatikani, kwa hiyo nafasi ya kazi haikutumika.';
$ec_lang['lpn_geojson_refused_local']='Faili la GeoJSON lina latitudo na longitudo pekee, na mradi huu umechorwa kwenye gridi ya ndani isiyo na mahali duniani. Uwekee marejeleo ya kijiografia kwanza kwa Ramani, Ramani ya dunia, Ambatisha, kisha uhamishe tena.';
$ec_lang['lpn_geojson_refused_range']='Nafasi hizi si latitudo na longitudo halali: {detail}';
$ec_lang['lpn_geojson_refused_crs']='Mfumo wa kuratibu wa mradi huu ({detail}) haujulikani na ukurasa huu, kwa hiyo nafasi zake haziwezi kubadilishwa kuwa latitudo na longitudo. Tumia Badilisha kama… ili kunakili mradi kwenye mfumo ambao ukurasa huu unaujua, kisha uhamishe tena.';
$ec_lang['lpn_geojson_refused_empty']='Bado hakuna cha kuhamisha. Chora au fungua mtandao kwanza.';
$ec_lang['lpn_geojson_results_in']='Matokeo yaliyo kwenye skrini yamejumuishwa.';
$ec_lang['lpn_geojson_results_out']='Hakuna matokeo yaliyojumuishwa, kwa sababu mtandao haujatatuliwa.';
$ec_lang['lpn_inp_bad_file']='Faili hilo halikuweza kusomwa kama faili la mtandao la EPANET.';
// EPANET has two file formats. This one is about the BINARY .net that its Windows program saves;
// the way out named here always works, so keep the instruction in the message rather than leaving
// the reader to guess.
$ec_lang['lpn_net_bad_file']='Hii inaonekana kama faili la .net la EPANET, lakini ukurasa huu haukuweza kulisoma. Lifungue katika EPANET na utumie amri ya Faili, Hamisha, Mtandao huko ili kulihifadhi kama faili la .inp, kisha ulete hilo.';
$ec_lang['lpn_inp_report_heading']='Imeletwa {file}';
$ec_lang['lpn_inp_report_counts']='Miunganiko, hifadhi za maji na matanki {nodes}, mabomba, pampu na vali {links}, kwa vitengo vya {units}.';
$ec_lang['lpn_inp_report_clean']='Data yote kwenye faili iliingizwa. Hakuna kilichoachwa.';
$ec_lang['lpn_inp_report_label_anchor']='Lebo za maandishi zimewekwa jinsi EPANET inavyoziweka, kutoka kwenye kona yao ya juu kushoto.';
// **R-219; Tom, 2026-09-24, answering R-190**: dropping the "These are already lat/lon" button in
// favor of typing 1 for Step 2's Ground distance field means both Import and Convert as have to say
// that door still exists. Shown for any file that lands as a plain XY drawing -- Feet, Meters, None
// or no [BACKDROP] line at all, never only "None" -- because none of those states a real coordinate
// system either. See showInpReport() in js/looped-network.js.
$ec_lang['lpn_inp_report_no_crs']='Mafaili ya EPANET hayana mfumo wa kuratibu, hivyo faili hili halitakuwa na marejeleo ya kijiografia mwanzoni. Kuliweka kwenye ramani ya dunia, tumia Ramani, Ramani ya dunia… Kubadilisha kuratibu zake, tumia Faili, Badilisha kama…';
$ec_lang['lpn_inp_backdrop_attach']='Ambatisha {file}…';
$ec_lang['lpn_inp_backdrop_attach_tip']='Ukurasa wa wavuti hauwezi kufungua faili linalohusiana kiotomatiki. Chagua faili la picha ya nyuma ili liwekwe kama ilivyobainishwa.';
$ec_lang['lpn_inp_backdrop_attached']='Imeambatisha {file}, na kuiweka mahali faili linaposema ni pake.';
$ec_lang['lpn_inp_backdrop_attached_other']='Imeambatisha {picked}, na kuiweka mahali faili linaposema ni pake. Faili linataja {file}, ambalo ni jina tofauti.';
$ec_lang['lpn_inp_report_lead']='Ukurasa huu hautumii kila kipengele cha EPANET, lakini hakuna data kwenye faili inayotupwa. Orodha iliyo hapa chini inaonyesha data iliyo kwenye faili ambayo imehifadhiwa lakini haitumiki, na mabadiliko yoyote yaliyofanywa wakati wa kuingiza:';
$ec_lang['lpn_inp_drop_headloss']='Faili hili halitumii fomula ya Hazen-Williams. Ukurasa huu hukokotoa Hazen-Williams, hivyo namba za usuguo wa bomba zilihifadhiwa kama zilivyoandikwa, lakini matokeo hapa hayatalingana na matokeo ya EPANET.';
$ec_lang['lpn_inp_drop_tank_curve']='Matanki haya hayana kuta zilizonyooka: faili linatoa umbo lake kama mkondo wa ujazo. Mkondo huhifadhiwa kwenye kisanduku cha Maktaba, tanki bado linaurejelea, na uigaji wa kipindi kirefu cha muda huutumia kukokotoa kiwango tanki linapojaa na kupungua. Uchambuzi wa kipindi kimoja haiathiriwi, kwa sababu uso wa maji uko kwenye kiwango kilichotajwa kwenye faili. Kipenyo kilicho kwenye faili huhifadhiwa kando ya mkondo na hutumika kuchora na kutatua tanki lisilo na mkondo.';
// Three outcomes a valve in a file can meet, one string each (Task 248 phase 2). Only the last is
// a loss; the first two are reported because the reader deserves to know what became of a valve
// their file states, not because anything was thrown away.
$ec_lang['lpn_inp_drop_tcv']='Vali hizi za kubana ziliingizwa kama vali za kubana, zikiwa na upotevu uliotajwa kwenye faili.';
$ec_lang['lpn_inp_drop_valve_active']='Vali hizi hudhibiti shinikizo au mtiririko, na hali yake hubadilika kulingana na hali za haidroliki. Ziliingizwa bila kupoteza data, na ukurasa huu huzitatua.';
$ec_lang['lpn_inp_drop_valve']='Vali hizi zinaelezwa kwa mkondo au kwa kushuka kwa shinikizo kulikowekwa, ambavyo ukurasa huu haukuweza kuvihifadhi zilipoingizwa. Ziliingizwa kama mabomba wazi, hivyo mtandao unabaki umeunganika, lakini shinikizo na mtiririko havidhibitiwi katika maeneo hayo.';
$ec_lang['lpn_inp_drop_cv']='Katika EPANET mabomba haya huruhusu mtiririko upande mmoja tu (vali za kuzuia kurudi nyuma). Yaliingizwa kama mabomba ya kawaida, hivyo mtiririko sasa unaweza kupita upande wowote.';
$ec_lang['lpn_inp_drop_demands']='Miunganiko hii ilikuwa na mahitaji zaidi ya moja. Mahitaji hayo yaliongezwa pamoja kuwa mahitaji moja anayoshikilia ukurasa huu.';
$ec_lang['lpn_inp_drop_patterns']='Ukurasa huu haukusoma miundo ya mahitaji, kwa sababu moduli ya uigaji wa kipindi kirefu cha muda haikupakia. Kila mahitaji ni thamani iliyotajwa kwenye faili.';
$ec_lang['lpn_inp_drop_demand_pattern']='Miunganiko hii ina mahitaji yanayobadilika wakati wa uendeshaji. Miundo yake iliingizwa kamili, na mahitaji yanayoonyeshwa ni thamani ya wakati ulio kwenye saa.';
$ec_lang['lpn_inp_drop_emitters']='Miunganiko hii ina mgawo wa mvujisho au sprinkler. Ulihifadhiwa na unatatuliwa, lakini bado hakuna sehemu kwenye ukurasa huu ya kuuona au kuubadilisha.';
$ec_lang['lpn_inp_drop_curve_long']='Mkondo huu wa pampu ulikuwa na zaidi ya vituo vitatu. Vituo vyake vya chini kabisa, vya kati, na vya juu kabisa vilihifadhiwa, kwa sababu ukurasa huu hulinganisha mkondo kwa vituo vitatu zaidi zaidi.';
$ec_lang['lpn_inp_drop_curve_missing']='Pampu hii inarejelea mkondo ambao haumo kwenye faili. Pampu iliingizwa bila mkondo, hivyo haiongezi kimo chochote.';
$ec_lang['lpn_inp_drop_head_pattern']='Hifadhi hizi za maji zina kimo kinachobadilika wakati wa uendeshaji. Miundo yake iliingizwa kamili, na kiwango cha maji kinachoonyeshwa ni thamani ya wakati ulio kwenye saa.';
$ec_lang['lpn_inp_drop_pump_speed']='Pampu hizi huendeshwa kwa kasi tofauti na ile iliyotumika kupima mkondo wake, au hubadilisha kasi wakati wa uendeshaji. Kasi na muundo wake viliingizwa kamili, na kimo kinachoonyeshwa ni thamani ya wakati ulio kwenye saa.';
$ec_lang['lpn_inp_drop_setting']='Mabomba, pampu, na vali hizi zina mpangilio ambao ukurasa huu hauwezi kuuhifadhi. Ziliingizwa zikiwa wazi.';
$ec_lang['lpn_inp_drop_rules']='Faili hili lina vidhibiti vya msingi wa kanuni. Ukurasa huu huvisoma na kuvitumia. Muundo unapoendeshwa, kanuni hutumika, huku kila kiwango, shinikizo, na mtiririko ndani yake vikibadilishwa kwenda kwenye vitengo ambavyo mradi huu unaonyesha. Fungua Kanuni chini ya Maktaba ili kutazama au kuhariri kanuni. Kanuni huhifadhiwa kama zilivyotajwa kwenye faili na kuandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inp_drop_eps']='Faili hili linaeleza uigaji wa kipindi kirefu cha muda. Moduli ya uigaji wa kipindi kirefu cha muda ya ukurasa huu haikupakia, hivyo hali za mwanzo pekee ndizo zilizoingizwa.';
$ec_lang['lpn_inp_drop_quality']='Faili hili linaeleza ubora wa maji: mkusanyiko wa awali na viwango vya mmenyuko katika mabomba na matanki. Ukurasa huu husoma na kutumia thamani hizo. Chagua kemikali chini ya Mipangilio, Ukokotoaji, Ubora wa maji, kisha endesha muundo ili kukokotoa mkusanyiko katika mtandao mzima wakati wa uendeshaji. Mistari hiyo inahifadhiwa na kuandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inp_drop_sources_mixing']='Faili hili linatamka mahali kemikali inapoingizwa kwenye mtandao na jinsi maji yanavyochanganyika katika kila tanki. Kila chanzo kinaonyeshwa kwenye kifundo kinakotumika, na kila tanki linaonyesha muundo wake wa uchanganyaji. Vyote vinatumika mtandao unapoendeshwa kwa muda wote wa uendeshaji.';
$ec_lang['lpn_inp_drop_energy']='Faili hili la EPANET lina data ya uigaji wa gharama za kusukuma maji. Ukurasa huu unaisoma na kuitumia. Endesha muundo kwa kutumia injini ya EPANET, kisha fungua Maji, Ripoti, Nishati ya pampu ili kuona kila pampu ilifanya kazi muda gani, nguvu iliyotumia, nishati iliyotumia, na gharama yake. Mistari hiyo inahifadhiwa, na inaandikwa tena ukihifadhi faili la EPANET.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_tags']='Faili hili linatoa vitambulisho (tag) kwa baadhi ya miunganiko, mabomba, au vipengele vingine. Kila kitambulisho kiliingizwa na kinaonekana katika sifa za kipengele chake, ambako kinaweza kutazamwa au kuhaririwa.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_inp_drop_report']='Faili hili lina mipangilio ya muundo wa ripoti ya EPANET. Ripoti ya uendeshaji inapatikana chini ya Ripoti, Uendeshaji, lakini inatumia muundo wa kawaida wa EPANET badala ya muundo unaotajwa na mipangilio hii. Mistari hiyo inahifadhiwa na kuandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inp_drop_sections']='Faili hili lina sehemu ambayo ukurasa huu hausomi kabisa. Hakuna kinachoitumia hapa. Inahifadhiwa yote kama ilivyo, na inaandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inp_drop_comments']='Mistari hii ya maoni katika miundo ya faili hili haikuingizwa, kwa sababu ukurasa huu hauna mahali pa kuihifadhi (kwa mfano, kati ya safu za muundo mmoja). Kila muundo uliingizwa kikamilifu.';
$ec_lang['lpn_inp_drop_file_options']='Faili hili linarejelea faili la ziada: Ramani, linaloshikilia kuratibu, au Haidroliki, linaloshikilia matokeo ya haidroliki yaliyokokotolewa awali. Ukurasa huu hauwezi kufungua lolote kati ya hayo, hivyo mistari hiyo inahifadhiwa kama ilivyo na kuandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inp_drop_other_options']='Faili hili linaeleza chaguo ambazo ukurasa huu hausomi. Hakuna kinachozitumia hapa. Zinahifadhiwa na zinaandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inp_drop_net_options']='Faili hili la .net la EPANET linaeleza mipangilio ambayo ukurasa huu hauna kidhibiti chake, hivyo thamani zake zimeorodheshwa hapa badala ya kuingizwa moja kwa moja. Kila kitu kingine kiliingia. Ikiwa unazihitaji, fungua faili kwenye EPANET na tumia Faili, Hamisha, Mtandao ili kuihifadhi kama faili la .inp, kisha liingize hilo.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_net_emergency']='Hili lilikuwa faili la .net la EPANET, muundo asilia wa mradi wa EPANET. Muundo huu hauna maelezo yaliyochapishwa; ukurasa huu unausoma kwa kutumia muundo uliokisiwa kutoka kwenye faili za mfano, kwa hiyo utumie tu pale hakuna faili la .inp. Faili la .inp ni muundo ulioandikwa ambao programu nyingine husoma: kwenye EPANET tumia Faili, Hamisha, Mtandao ili kuandika moja, na uingize faili hilo badala yake kila inapowezekana.';
$ec_lang['lpn_inp_drop_backdrop']='Faili hili linataja picha ya nyuma lakini halina picha yenyewe. Iongeze mwenyewe kwa Faili, Picha ya Nyuma, Ongeza picha.';
$ec_lang['lpn_inp_drop_dangling']='Mabomba haya yanataja kifundo ambacho hakipo kwenye faili, hivyo yaliachwa nje.';
$ec_lang['lpn_inp_drop_units']='Kitengo cha mtiririko kilichotajwa kwenye faili hili si kimojawapo ambacho ukurasa huu unakijua, hivyo kila namba ilisomwa kama galoni kwa dakika. Kagua kila thamani kabla ya kutumia matokeo.';
$ec_lang['lpn_inp_drop_anchor_missing']='Maandishi haya yaliambatishwa kwenye muunganiko, hifadhi ya maji, au tanki ambalo halimo kwenye faili. Yaliingizwa kama maandishi huru mahali faili lilipoyaweka, na hayajaambatishwa kwenye kipengele chochote.';
$ec_lang['lpn_import_notes_heading']='Mradi huu ulisomwa kutoka faili la EPANET. Baadhi ya kile faili hilo linalobeba kinahifadhiwa lakini hakitumiki kwenye ukurasa huu.';
// {name} is a project name; word order is the translator's to choose. Says where the user landed,
// the same way lpn_status_deleted_opened does -- an opened file becomes a NEW project here, and
// that is the part a user cannot see for themselves.
$ec_lang['lpn_status_imported']='Imefunguliwa {name} kutoka faili, na kuongezwa kwenye kivinjari hiki kama mradi mpya.';
// Live file link (Task 195 Phase 2). Only reachable where the browser has the File System Access
// API -- Chromium today, not Firefox or Safari -- so a translator will not find these on every
// browser they test in. That is expected, not a bug.
// {file} is a file name and {name} a project name; word order is the translator's to choose.
$ec_lang['lpn_file_type_desc']='Faili la mradi';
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
$ec_lang['lpn_file_upload_explain']='Kivinjari hiki hakiwezi kuunganika na faili, hivyo kufungua faili hapa ni kupakia: mradi unanakiliwa ndani ya kivinjari hiki, na njia pekee ya kuhifadhi mabadiliko kwenye faili ni kuliandika juu yake kwa Faili, Hifadhi kama.';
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
$ec_lang['lpn_file_saveas_tip_download']='Hifadhi kwa kutumia mipangilio ya Upakuaji ya kivinjari chako. Kivinjari hiki hakiwezi kuunganika na faili, hivyo Hifadhi imezimwa na Hifadhi kama pekee inapatikana. Ikiwa mpangilio wa kivinjari chako "Uliza mahali pa kuhifadhi kila faili" umewashwa, faili la asili linaweza kuchaguliwa na kuandikwa juu yake.';
$ec_lang['lpn_status_uploaded']='Faili la mradi limepakiwa. Hakuna muunganiko unaoweza kudumishwa nalo, hivyo njia pekee ya kuhifadhi kwake ni kutumia Faili, Hifadhi kama.';
$ec_lang['lpn_status_downloaded']='Imepakuliwa {file}. Kivinjari hiki hakiwezi kuunganika na faili, hivyo mradi huu unabaki umewekwa alama kuwa haujahifadhiwa kwenye faili.';
$ec_lang['lpn_status_file_opened']='Imefunguliwa {file}.';
$ec_lang['lpn_status_already_open']='Faili hilo tayari limefunguliwa hapa kama {name}, hivyo hii ilibadilisha kwenda kwake badala ya kufungua nakala ya pili.';
$ec_lang['lpn_status_already_open_dirty']='Faili hilo tayari limefunguliwa hapa kama {name}, likiwa na mabadiliko usiyoyahifadhi bado. Hii ilibadilisha kwenda kwake badala ya kufungua nakala ya pili. Tumia Faili, Rudisha ikiwa unataka toleo lililopo diskini badala yake.';
$ec_lang['lpn_status_saved']='Imehifadhiwa {file}.';
$ec_lang['lpn_status_reverted']='Imepakiwa {file} tena kutoka diskini.';
// Nothing is written to a file except when the user asks (Task 211). Autosave to the file is gone on
// purpose: a program that writes your file behind your back takes away your right to walk away from
// a session. So these three carry the whole close/discard/revert conversation.
// {name} is a project name and {file} a file name; word order is the translator\'s to choose.
$ec_lang['lpn_close_save_confirm']='Hifadhi mabadiliko yako kwenye {name} kabla ya kuyafunga?';
// A browser project is in no file at all, so closing it really is the end of it. Said plainly rather
// than softened -- this is the one destructive act left on the page.
$ec_lang['lpn_close_browser_confirm']='{name} imehifadhiwa kwenye kivinjari hiki tu. Ukiifunga bila kuihifadhi kwenye faili, itapotea kabisa.';
$ec_lang['lpn_close_discard']='Funga bila kuhifadhi';
$ec_lang['lpn_cancel']='Ghairi';
$ec_lang['lpn_revert_confirm']='Tupa mabadiliko uliyoyafanya na upakie {file} tena kutoka kwenye diski?';
// A file project whose page has been reloaded. Browsers do not stay connected to a file across a
// page load, so the link is gone even though we still know the name. Says what to do, not just what
// happened.
$ec_lang['lpn_file_needs_reopen']='Mradi huu ulitoka {file}, lakini muunganiko na faili hilo umepotea. Chagua faili hilo tena ili kuunganika nalo.';
// Says what is still safe before it says what failed: the reassurance is the part a worried user
// needs, and it is true -- the browser copy is written on every edit regardless.
$ec_lang['lpn_file_write_failed']='Imeshindwa kuandika kwenye faili. Huenda lilihamishwa au kubadilishwa jina, au ruhusa iliondolewa. Kazi yako bado imehifadhiwa kwenye kivinjari hiki.';
$ec_lang['lpn_file_changed_elsewhere']='Mtumiaji mwingine amehifadhi kwenye faili hili tangu ulipolifungua, kwa hiyo kuhifadhi sasa kungeandika juu ya kazi yake. Tumia Faili, Hifadhi kama ili kuhifadhi mabadiliko yako kwenye faili tofauti, au Faili, Rudisha ili kutupa mabadiliko yako na kupakia toleo lililohifadhiwa.';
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
$ec_lang['lpn_lock_somebody']='Mtu mwingine';
// Opening a file somebody else has open is a CHOICE, not a surprise (Task 211). One question at the
// moment of opening, with both real answers on it -- the way every drawing and document program has
// always done it.
$ec_lang['lpn_lock_open_heading']='{name} ana faili hili wazi.';
$ec_lang['lpn_lock_open_readonly']='Fungua kwa kusoma tu';
// "Create a copy", not "my own copy" (Tom, 2026-08-04): two projects cannot share one name, and
// "my own copy" quietly promises a personal one of everything -- the proliferation this page keeps
// trying not to encourage. "Create a copy" says what happens and claims nothing.
$ec_lang['lpn_lock_break']='Vunja mfungo';
// **TASK 667(b): NOBODY IS ASKED FOR A NAME UNTIL A COLLEAGUE ACTUALLY WANTS THE FILE** (Tom,
// 2026-09-17). The page used to ask the FIRST user for initials the first time they saved, for a
// name nobody would ever read unless a colleague happened to collide with them -- and on a site
// with no login and no account, that reads as a registration. So the lock is taken anonymously and
// the four sentences below are what a second user gets instead: the ages, then the answers.
// **He conceded the trade rather than denying it** -- *"Of course saving initials with the lock is
// better. But asking user A for their initials the first time they save a file is a bit startling,
// not to mention easily confused with a login or account registration."* Asking up front is the
// REJECTED ALTERNATIVE, not an improvement waiting to be proposed.
$ec_lang['lpn_lock_open_inuse']='Faili hili linaonekana linatumika.';
$ec_lang['lpn_lock_open_care']='Ili kuepuka kupoteza data, chagua kwa uangalifu kutoka chaguo zilizo hapa chini.';
// THREE AGES, EACH ITS OWN SENTENCE, AND EACH SAID ONLY WHERE IT IS KNOWN. A dialog that decides
// whether somebody interrupts a colleague must never carry a number it had to invent: an age the
// server has no record of is simply not stated. `lpn_lock_age_inuse` is the server's own clock;
// the other two are the holder's, reported with every heartbeat.
$ec_lang['lpn_lock_age_inuse']='Limekuwa likitumika kwa {x}.';
$ec_lang['lpn_lock_age_edited']='Lilihaririwa mara ya mwisho {x} zilizopita.';
$ec_lang['lpn_lock_age_saved']='Lilihifadhiwa mara ya mwisho {x} zilizopita.';
$ec_lang['lpn_lock_age_never_saved']='Hakuna kilichohifadhiwa kwenye faili hili bado.';
$ec_lang['lpn_lock_age_unknown']='Hakuna kumbukumbu ya muda gani limekuwa likitumika, au lini lilihifadhiwa au kuhaririwa mara ya mwisho.';
// Four answers now, in Tom's own order, so the prose and the button row read the same way.
// **IN THE BUTTON ROW'S OWN ORDER** (2026-09-17): Ask, Open read-only, Break lock. The prose and
// the row have to read the same way down the page, or the sentence a person is reading is about
// a different button from the one their eye has landed on. Cancel is not described, because a
// Cancel that needed a sentence would not be a Cancel.
$ec_lang['lpn_lock_open_choices_ask']='"Uliza" humwambia yeyote aliye na faili hili wazi kwamba unalitaka, na haibadilishi kitu kingine chochote. "Fungua kwa kusoma tu" hukuruhusu kuliangalia na kubadilisha chochote unachotaka, bila uwezo wa kuhifadhi hapa. "Vunja mfungo" hukuruhusu kuhifadhi juu ya faili; kazi yao isiyohifadhiwa haipotei, lakini hawataweza tena kuihifadhi hapa, na mtu anaweza kuhitajika kuchanganya hizo mbili kwa mkono.';
$ec_lang['lpn_lock_ask']='Uliza';
// Asked at the one moment the name is useful. Nothing is written to this computer for it; the lock
// broker keeps it in that file's lock record for the holder to read (Tom, 2026-09-29, correcting a
// prompt that said "stored only in this browser").
$ec_lang['lpn_lock_ask_prompt']='Tumwambie nani anaomba? Andika herufi za mwanzo za jina lako, kwa mfano. Zinahifadhiwa pamoja na mfungo wa faili hili kwenye seva yetu, kwa yeyote aliyelifungua, na hufutwa ndani ya siku 30.';
$ec_lang['lpn_lock_ask_sent']='Tumemwomba yeyote aliye na faili hili wazi kulifunga. Ataliona ndani ya dakika moja, ikiwa ukurasa wake bado uko wazi. Hakuna kingine kilichobadilika, na faili bado ni lake hadi atakapolifunga.';
$ec_lang['lpn_lock_ask_failed']='Ujumbe wako haukuweza kufikishwa. Ima hakuna aliye na faili hili wazi sasa, au seva haikuweza kufikiwa.';
// **A CANCEL THAT LEAVES NO RESIDUE IS THE DEFECT** (ROADMAP Task 704, Ida's diagnosis). Backing
// out of the locked-file dialog used to say nothing at all, so a reader who pressed Cancel by
// reflex had no way to learn what had just been offered. It says what did not happen, and why.
$ec_lang['lpn_lock_open_cancelled']='Faili hilo halikufunguliwa, na hakuna kilichobadilika hapa. Bado kuna mtu mwingine aliye nalo wazi.';
// Task 747: a file copied outside this page keeps its original's document ID, and so its lock. Asked
// whenever this browser cannot guarantee it already knows the file (Tom, 2026-09-30). {date} is when
// the ID was minted, in the visitor's own regional date-time format.
$ec_lang['lpn_copy_title']='Weka alama kwenye faili kuwa nakala mpya?';
$ec_lang['lpn_copy_body']='Faili hili linasema liliundwa tarehe {date}, na kivinjari hiki hakilitambui. Je, ni faili la Asili (weka mfungo ule ule) au Nakala (tengeneza mfungo mpya)?';
$ec_lang['lpn_copy_body_nodate']='Kivinjari hiki hakilitambui faili hili. Je, ni faili la Asili (weka mfungo ule ule) au Nakala (tengeneza mfungo mpya)?';
$ec_lang['lpn_copy_original']='Asili; weka mfungo ule ule';
$ec_lang['lpn_copy_copy']='Nakala; tengeneza mfungo mpya';
// What "Original" does when the file's id is already open in a tab here with a different file:
// switch to the tab, without changing the tab's file.
$ec_lang['lpn_copy_kept_link']='Umefungua {name} kama asili, iliyohamishwa mahali papya. Hifadhi sasa inaandika kwenye faili hili.';
// Tom, 2026-10-05: the copy is saved the moment it is chosen, so nobody has to remember to.
$ec_lang['lpn_copy_opened']='Imefungua {file} kama nakala na kuihifadhi, ikiwa na mfungo mpya.';
// Said only when that save did not happen (permission refused, file gone); the tab stays unsaved.
$ec_lang['lpn_copy_opened_unsaved']='Imefungua {file} kama nakala, ikiwa na mfungo mpya utakaohifadhiwa na uhifadhi unaofuata wa faili.';
// The other end of the back channel, shown to the holder.
$ec_lang['lpn_lock_requested']='{name} angependa kuhariri faili hili. Ukiwa tayari, hifadhi kazi yako kisha tumia Faili, Funga mradi ili kulikabidhi.';
$ec_lang['lpn_ago_seconds']='sekunde {n}';
$ec_lang['lpn_ago_minutes']='dakika {n}';
$ec_lang['lpn_ago_hours']='saa {n}';
$ec_lang['lpn_ago_days']='siku {n}';
$ec_lang['lpn_ago_unknown']='muda usiojulikana';
// ---- The message log (ROADMAP Task 704) ----
// A notice is on screen for eight seconds and is then gone; these name the place it went. Kept in
// memory only, for as long as the page is open.
$ec_lang['lpn_msglog_name']='Ujumbe';
$ec_lang['lpn_msglog_heading']='Ujumbe wa hivi karibuni';
$ec_lang['lpn_msglog_empty']='Hakuna ujumbe bado.';
// The wrapper around lpn_ago_seconds and its siblings, so a language can put the word for "ago"
// wherever its own grammar wants it.
$ec_lang['lpn_msglog_ago']='{x} zilizopita';
$ec_lang['lpn_msglog_note']='Mpya kwanza. Ukurasa huu huhifadhi ujumbe {n} wa mwisho ukiwa wazi, na hauuhifadhi kwenye kompyuta yako.';
// Read-only means read-only: it never turns itself back into an editable file while you are looking
// at it, and it never offers to save over the other person\'s file. It cannot -- their file has moved
// on since you opened it, so writing yours over it would destroy their work. What you CAN do is
// everything else, including changing the network and keeping it as a file of your own.
$ec_lang['lpn_lock_readonly_banner']='Kusoma tu: {name} amefungua faili hili. Chochote hapa kinaweza kubadilishwa, lakini hakiwezi kuhifadhiwa. Tumia Faili, Hifadhi kama ili kuhifadhi kwenye faili tofauti.';
// Opening a file we could not lock is the moment of danger (Tom, 2026-08-03): from then on nothing
// stops a colleague editing the same file. Editing still works -- an unreachable server must never
// take the calculator away -- so this warns rather than blocks, and promises the follow-up that
// lpn_lock_restored keeps.
$ec_lang['lpn_lock_unavailable']='Onyo: seva haikuweza kufikiwa ili kukagua au kuunda mfungo kwenye mradi huu, hivyo mtumiaji mwingine anaweza kuhariri faili hilo hilo wakati huo huo. Ujumbe huonekana mfungo ukirejea.';
$ec_lang['lpn_lock_storage_error']='Onyo: tovuti hii haiwezi kuhifadhi rekodi za mfungo, hivyo mtumiaji mwingine anaweza kuhariri faili hilo hilo wakati huo huo. Hili ni hitilafu ya usanidi wa seva isiyoweza kurekebishwa kutoka ukurasa huu: folda ya mfungo haiandikiki na seva ya wavuti.';
$ec_lang['lpn_lock_full_error']='Onyo: tovuti hii haina nafasi iliyobaki ya kuhifadhi rekodi za mfungo, hivyo mtumiaji mwingine anaweza kuhariri faili hilo hilo wakati huo huo. Hili ni hitilafu ya usanidi wa seva isiyoweza kurekebishwa kutoka ukurasa huu.';
$ec_lang['lpn_lock_not_asked']='Mfungo haufanyi kazi kwa mradi huu, hivyo mtumiaji mwingine anaweza kuhariri faili hilo hilo wakati huo huo. Mradi huu bado hauna kitambulisho; kuuhifadhi kwenye faili humpa kimoja.';
$ec_lang['lpn_lock_restored']='Mfungo umerejeshwa, na faili hili sasa linaweza kuhifadhiwa.';
$ec_lang['lpn_lock_dismiss']='Ficha ujumbe huu';
// Shown once per browser, before the first file picker opens. Three short paragraphs on purpose:
// this is the one place the whole file-and-lock idea is explained, and it has to survive translation
// into 26 languages, so it says one thing per sentence and avoids every word of jargon it can.
$ec_lang['lpn_file_training_1']='Mradi utahifadhiwa kwenye faili katika kompyuta hii. Huhifadhiwa unapouhifadhi tu, na wakati mwingine wowote hapana.';
$ec_lang['lpn_file_training_2']='Ili watu wawili wasihariri faili moja kwa wakati mmoja, tovuti hii hufuatilia ni nani amelifungua. Ikiwa mtu tayari analo, bado linaweza kufunguliwa kwa kutazama, au kunakiliwa ili kuhifadhiwa.';
// Said BEFORE it happens, because it is alarming and unexplained when it happens (Tom, 2026-08-04:
// "hawsedc.com will be able to edit ... is a canned browser warning whose confusing meaning we
// cannot fix"). He is right that we cannot fix it -- it is the browser asking, in the browser\'s
// own words, and there is no way to reword it, suppress it, or pre-approve it. What we CAN do is
// warn that it is coming and say it is normal, which is what this line is for.
$ec_lang['lpn_file_training_permission']='Mara ya kwanza unapohifadhi, kivinjari huuliza kama tovuti hii inaweza kuhariri faili. Ombi hilo linatoka kwa kivinjari, si kwa tovuti hii, na idhini inahitajika ili Hifadhi iandike kwenye faili. Kwa kawaida huombwa mara moja tu kwa kila faili.';
// Corrected 2026-08-04: the old wording said anyone you SEND THE FILE TO can see this name, which is
// false -- the name is never written into the project file. It is held in this browser and on this
// site, and it is shown to whoever opens the SAME file. That is still public enough to be worth
// saying, so the warning stays and only the claim changes.
// Recovery when the linked file has moved, been renamed, or been deleted. The button does the
// finding; the message never tells someone to go hunting through a menu.
$ec_lang['lpn_file_relink']='Chagua faili tena';
$ec_lang['lpn_file_reconnect']='Unganika tena na faili hili';
$ec_lang['lpn_file_reconnect_alert']='Mradi huu ulitoka {file}. Kivinjari chako kinahitaji ruhusa yako tena kabla ya kuweza kuandika kwake. Unganika tena hapa chini.';
// Read-only means read-only, so Save as from a read-only project refuses the file it came from --
// the one file it must never write. handle.isSameEntry() is what makes this checkable at all.
$ec_lang['lpn_saveas_same_file']='Hilo ni faili lile lile ambalo mtu mwingine analo wazi, hivyo haliwezi kuhifadhiwa juu yake. Chagua faili tofauti au jina tofauti.';
$ec_lang['lpn_saveas_overwrites_project']='Faili hilo tayari lina mradi tofauti, {name}. Kuhifadhi hapa kunalibadilisha kabisa. Endelea?';
$ec_lang['lpn_saveas_overwrites_newer']='Faili hilo limebadilika tangu ulipoliona mara ya mwisho, hivyo mtu mwingine karibu kabisa amelihifadhi. Kuhifadhi hapa kunabadilisha toleo lao na lako. Endelea?';
// The "Save to file every N seconds" setting and its 60-180 second range are GONE (Task 211). One
// number was doing three jobs -- the write interval, the lock heartbeat, and the how-long-until-a
// -colleague-may-take-over threshold -- so the range was protecting a coupling rather than the user.
// Nothing is written to a file on a timer any more, so there is no interval to set.
$ec_lang['lpn_prompt_project_name']='Jina la mradi huu';
// Closing the CURRENT project opens the most recently updated survivor, so a network the user did
// not ask for appears. Tom, 2026-07-31: do NOT warn beforehand -- say afterwards where you landed.
// (Task 211 renamed the act from Delete to Close: closing IS the removal, and there is no longer a
// separate Delete for it to be confused with.)
// {closed} and {opened} are project names; word order is the translator's to choose.
$ec_lang['lpn_status_closed_opened']='Imefungwa {closed}. Sasa inaonyesha {opened}.';
$ec_lang['lpn_status_closed_empty']='Imefungwa {closed}. Umeanzishwa mradi mpya tupu.';
$ec_lang['lpn_storage_full']='Haijahifadhiwa. Hifadhi ya kivinjari imejaa au haipatikani, hivyo mabadiliko yako ya hivi karibuni yatapotea ukifunga kichupo hiki.';
$ec_lang['lpn_storage_unreadable']='Hakijahifadhiwa. Mradi huu haukuweza kusomwa kutoka hifadhi ya kivinjari. Nakala yake iliyohifadhiwa imeachwa kama ilivyo hasa na haitaandikwa upya, hivyo hakuna kinachohifadhiwa kwenye kichupo hiki. Fungua faili au unda mradi mpya ili kuendelea kufanya kazi.';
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
$ec_lang['lpn_about_credits']='Shukrani';
$ec_lang['lpn_about_source']='Msimbo chanzo';
$ec_lang['lpn_help_welcome']='Ukurasa wa karibu';
$ec_lang['lpn_about_license']='Imepewa leseni chini ya GNU General Public License v3.0 au toleo jipya zaidi.';
$ec_lang['lpn_about_dedication']='Unapendwa na kuthaminiwa milele, huna chochote cha kuogopa, na hutaharibu kila kitu.';
$ec_lang['lpn_notes_1_term']='Jinsi linavyotatuliwa';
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
$ec_lang['lpn_notes_1_def']='Kwa chaguo-msingi mtandao hutatuliwa na kitatuzi cha EPANET. Muda wote wa uendeshaji ukiwekwa, kila hatua ya muda ya kuripoti hukokotolewa kwa mfuatano: matanki hujaa na kupungua, mahitaji hufuata miundo yake, na upau wa zana huchezesha uendeshaji. Kukiwa na <strong>Tumia kitatuzi kilichojengwa ndani inapowezekana</strong> kimewekewa alama, suluhisho la wakati mmoja linaweza kutatuliwa na kitatuzi kilichojengwa ndani badala yake, lakini uigaji wa kipindi kirefu hutatuliwa kila wakati na kitatuzi cha EPANET.';
$ec_lang['lpn_notes_2_term']='Kisichofanya';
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
$ec_lang['lpn_notes_2_def']='Msukumo wa ghafla na nyundo ya maji havijaigwa: matokeo yote ni ya mtiririko thabiti au unaobadilika polepole, si ya wimbi la shinikizo la muda mfupi linalosababishwa na kufunga vali haraka. <strong>Umri wa maji</strong>, ufuatiliaji wa chanzo, kemikali moja inayoitikia, na ubora wa maji wa spishi nyingi kutoka faili ya EPANET-MSX iliyoambatishwa vimeigwa.';
$ec_lang['lpn_notes_3_term']='Kuhifadhi miradi';
$ec_lang['lpn_notes_3_def']='Kila mradi ni kichupo, na kila kichupo huhifadhiwa kwenye kivinjari hiki kazi inapoendelea. Kufuta data ya kivinjari huvifuta vyote, kwa hiyo kazi ina mahali pake kwenye faili: <strong>Faili</strong>, <strong>Hifadhi</strong> kama. Nyota kwenye kichupo humaanisha kina mabadiliko ambayo hayamo kwenye faili, na kufunga kichupo hicho huuliza kwanza. Hakuna kinachoandikwa kwenye faili isipokuwa <strong>Hifadhi</strong> au <strong>Hifadhi kama</strong> ichaguliwe. Katika baadhi ya vivinjari mradi huunganika na faili ulilohifadhiwa, na <strong>Faili</strong>, <strong>Hifadhi</strong> huandika kwenye faili hilo hilo tangu wakati huo; katika vingine muunganiko hauwezekani, kwa hiyo <strong>Hifadhi</strong> imezimwa na <strong>Hifadhi kama</strong> pekee inapatikana. Tovuti hii hufuatilia nani ana faili la mradi wazi, ili watu wawili wasiandikiane kazi. Kufungua faili ambalo mwenzako tayari analo wazi hutoa <strong>Uliza</strong>, <strong>Fungua kwa kusoma tu</strong>, na <strong>Vunja mfungo</strong>. Seva isipoweza kufikiwa, onyo linasema kwamba mtumiaji mwingine anaweza kuhariri faili hilo hilo wakati huohuo.';
// Pump curve documentation (Tom, 2026-07-30: "How should we document the curve equations?").
// It lives in the Notes list, not in the pump popup: the popup is a small floating panel that has
// to stay readable on a phone, while the Notes section is already this page's documentation home,
// prints with the page, and is translated with everything else. **The popup no longer carries even
// a pointer to here** (Tom, 2026-09-06): it holds a curve REFERENCE and nothing else, and the
// Library's Curves section is where a curve is read and edited.
// H and Q are symbols -- keep them as they are in every language.
$ec_lang['lpn_notes_5_term']='Mkondo wa pampu';
// Edited by TGH 2026-09-07
$ec_lang['lpn_notes_5_def']='Mkondo wa pampu huingizwa katika <strong>Maji</strong>, <strong>Maktaba</strong>, kama mkondo wa <strong>Kimo cha pampu</strong>, na pampu hutaja mkondo huo kwenye <strong>Sifa</strong>. Vitatuzi vyote viwili huusoma kama EPANET inavyousoma. Nukta moja hutumia kanuni ya EPANET: kimo katika mtiririko sifuri ni mara 1.33334 ya kimo kilichoingizwa, na mtiririko wa juu kabisa ni mara 2 ya mtiririko ulioingizwa. Mkondo wa nukta moja na mkondo wa nukta tatu zinazoanza kwenye mtiririko sifuri hupatanishwa kama H = H₀ − aQ^b, ambapo H ni kimo ambacho pampu inaongeza na Q ni mtiririko unaopita ndani yake, na mstari wa <strong>Mlingano</strong> huonyesha upatanisho. Mkondo mwingine wowote (nukta mbili, nukta tatu ambazo hazianzi kwenye mtiririko sifuri, au nukta nne au zaidi) hutumika kama mistari iliyonyooka kati ya nukta zake, na mistari ya kwanza na ya mwisho hurefushwa zaidi ya ncha za mkondo. Pampu isiyo na mkondo wala nguvu iliyoelezwa haiongezi kimo chochote. Mkondo hautengwi pale kimo kinapofika sifuri, hivyo mtiririko mkubwa kuliko mkondo unavyoweza kutoa hutoa kimo hasi. Suluhisho ni pampu kubwa zaidi au mahitaji madogo zaidi, si mkondo tofauti.';
// WAS "Planned additions", NAMING THREE THINGS THAT NOW SHIP (scenarios, result tables, .inp
// export). A planned-additions list is stale the moment it is right, and it tells a returning
// user the tool is less capable than it is, so this slot now points at what is here instead.
// The invitation it used to carry lives in Help > Fix something.
$ec_lang['lpn_notes_6_term']='Msaada wa safu za jedwali';
// The Paste as new rows row (R-312) went with the command (Tom, 2026-12-21: one Paste, the ID decides).
// **GESTURE FIRST, THEN ACTION, SINCE 2026-10-06** (Ida, User guide): the cells were
// swapped in all 27 files, by script and unchanged, so this table reads in the same order as the
// key-then-action tables beside it (lpn_notes_7_def, lpn_hotkeys_map_def).
$ec_lang['lpn_notes_6_def']='<table class="lpn-notes-table"><tbody><tr><td>Bofya kichwa</td><td>Chagua safu</td></tr><tr><td>Ctrl+click au Shift+click kichwa kingine</td><td>Ongeza au panua uteuzi wa safu</td></tr><tr><td>Buruta au tumia <strong>Simamia safu…</strong> kwenye menyu ya kubofya kulia au ⋮</td><td>Hamisha (panga upya) safu zilizoteuliwa</td></tr><tr><td>Elea juu ya kona ya juu ya kichwa, au chagua au Tab hadi kwenye kichwa</td><td>Menyu ⋮ na mshale wa kupanga.</td></tr><tr><td>Bofya kulia kichwa au menyu ⋮ kwenye kona ya juu kulia ya kichwa</td><td>Ficha, <strong>Onyesha vyote</strong>, au Simamia mwonekano na mpangilio</td></tr><tr><td>Ikoni ya mshale kwenye kona ya juu kulia ya kichwa</td><td>Panga kwa safu</td></tr></tbody></table>';
$ec_lang['lpn_notes_7_term']='Njia za mkato za kibodi za jedwali';
// Ctrl+Shift+V (Tom, 2026-12-21): Paste as new rows went with one Paste, the ID decides; Ctrl+Shift+V is plain text, the browser's own meaning.
$ec_lang['lpn_notes_7_def']='<table class="lpn-notes-table"><tbody><tr><td>Vitufe vya mshale</td><td>Pitia.</td></tr><tr><td>Tab, Enter</td><td>Maliza uandishi kisha songa seli moja kulia (Tab) au chini (Enter).</td></tr><tr><td>Shift+Tab, Shift+Enter</td><td>Songa seli moja nyuma (Shift+Tab) au juu (Shift+Enter).</td></tr><tr><td>Shift+vitufe vya mshale</td><td>Panua uteuzi.</td></tr><tr><td>Ctrl+C</td><td>Nakili uteuzi.</td></tr><tr><td>Ctrl+D</td><td>Jaza uteuzi chini kutoka safu mlalo yake ya juu.</td></tr><tr><td>Ctrl+Enter</td><td>Jaza uteuzi kwa thamani ya seli inayotumika.</td></tr><tr><td>Ctrl+A</td><td>Chagua jedwali zima.</td></tr><tr><td>Ctrl+Shift+V</td><td>Bandika kama maandishi matupu, kwa nafasi, kuanzia seli hiyo. Ubandikaji pekee unaoweza kubadilisha Kitambulisho.</td></tr><tr><td>Ctrl+Shift+PageDown, Ctrl+Shift+PageUp</td><td>Badilisha kwenda kichupo kinachofuata au kilichotangulia, iwe jedwali au grafu.</td></tr><tr><td><strong>Delete</strong></td><td>Safisha seli inayotumika. Ili kusafisha masafa yaliyoteuliwa, bofya kulia na uchague <strong>Futa</strong>.</td></tr><tr><td>F2</td><td>Fungua seli kuihariri.</td></tr><tr><td>Esc</td><td><strong>Ghairi</strong> uhariri.</td></tr></tbody></table>';
// COLOR BAND LIMITS ARE FROZEN, NOT LIVE (Task 448). Tom, 2026-08-19: *"colors are subconsciously
// expected to be stable through an animation... recomputing at each time step gives a wrong
// impression of the system. In this we are ratifying EPANET."* The mechanism is
// settings.colorFrozenBreaks in js/looped-network.js.
$ec_lang['lpn_notes_color_term']='Mipaka ya bendi za rangi inabaki ile ile';
$ec_lang['lpn_notes_color_def']='<strong>Mipaka ya bendi za rangi</strong> huwekwa unapochagua njia ya kuainisha data. Haiwekwi tena kwa kila hatua ya muda, kwa sababu hilo lingefanya rangi zimaanishe kitu kipya kwa kila hatua, jambo ambalo halisaidii kuonyesha mfumo. Senario huonyesha mipaka ya Msingi. EPANET hufanya kazi kwa njia hiyo hiyo. Ili kupata mipaka mipya, chagua njia tena au andika mipaka.';
$ec_lang['lpn_notes_engine_term']='EPANET gani inayoendeshwa na ukurasa huu';
$ec_lang['lpn_notes_engine_def']='Kitatuzi cha EPANET kwenye ukurasa huu ni OWA-EPANET 2.3.5, kilichotolewa tarehe 20 Februari 2025. EPANET inatengenezwa na Open Water Analytics, jumuiya inayofanya kazi na Shirika la Ulinzi wa Mazingira la Marekani, ambalo lilitoa toleo la 2.2.0 Desemba 2019. Ripoti ya uendeshaji inaiita 2.3.05 kwa sababu kitatuzi huandika namba ya mwisho kwa tarakimu mbili. Inafikishwa kwenye ukurasa huu kupitia epanet-js 0.9.0 ya Luke Butler, chini ya leseni ya MIT, na inaendeshwa kwenye kivinjari: mtandao haupelekwi kamwe kwenye seva ili kutatuliwa.';
// The Notes example (Task 785). Held by dev/lpn-spike/user-guide-notes-harness.js.
$ec_lang['lpn_guide_nt_example_term']='Mfano kwenye Net1: pampu iliyopita mkondo wake';
$ec_lang['lpn_guide_nt_example_def']='Fungua mfano wa Net1 na uchague <strong>Maji</strong>, <strong>Maktaba</strong>. Mkondo 1, Mkondo wa Pampu kwa Pampu 9, una nukta moja, 1500 gpm kwa 250 ft. Kimo katika mtiririko sifuri ni 333.3 ft na mtiririko wa juu kabisa ni 3000 gpm. Kwa 3500 gpm, ambayo iko nje ya mwisho wa mkondo, mkondo hutoa kimo cha −120.4 ft. Kitatuzi cha EPANET huripoti kimo hicho hicho, hasara ya 120.4 ft kuvuka pampu, na kuonya kwamba pampu haziwezi kutoa mtiririko au kimo cha kutosha.';
// The user manual's own entry (Task 785). Held by dev/lpn-spike/user-guide-own-harness.js.
$ec_lang['lpn_guide_own_example_def']='<p>Fungua mfano wa Net1, bonyeza Ctrl+K, na uandike critical. Menyu huonyesha safu <strong>Uchambuzi wa umuhimu…</strong> chini ya <strong>Maji</strong>, <strong>Changanua</strong>. Visanduku huonyesha maingizo yanayoutaja, kati yake <strong>Tafuta na ubadilishe</strong>, <strong>Uchambuzi wa mtiririko wa moto</strong>, na <strong>Uchambuzi wa umuhimu</strong>, na ingizo hili. Kuchagua safu kunaonyesha <strong>Uchambuzi wa umuhimu…</strong> ulipo kwenye menyu ya <strong>Changanua</strong>, na hakuuendeshi.</p>';
$ec_lang['lpn_id_invalid']='Ingiza kitambulisho kisicho na nafasi wala alama za nukuu.';
$ec_lang['lpn_id_taken']='Kitambulisho hicho tayari kinatumika.';
$ec_lang['lpn_diag_no_fixed_head']='Ongeza hifadhi ya maji au tanki. Mtandao unahitaji angalau kiwango kimoja cha maji kinachojulikana kabla ya kutatuliwa.';
$ec_lang['lpn_diag_dangling_link']='Bomba au pampu inaunganika na kifundo ambacho hakipo tena:';
$ec_lang['lpn_diag_unreachable']='Vifundo hivi havina njia ya kufika kwenye hifadhi ya maji au tanki:';
// Tom, 2026-10-09: a node nothing connects to a source is left out of the run, not refused. The
// ids stand in the status bar until the network changes. Said in EPANET's own terms (junction,
// reservoir, tank) and never as an error, because the run happened.
$ec_lang['lpn_omitted_note']='Viliachwa nje ya uendeshaji huu kwa sababu hakuna njia inayotoka kwao hadi hifadhi ya maji au tanki: {ids}';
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
$ec_lang['lpn_engine_fetching']='Inapakua kitatuzi cha EPANET. Kinapakuliwa mara moja kisha kuhifadhiwa kwenye kifaa hiki, hivyo kinafanya kazi bila mtandao baadaye.';
$ec_lang['lpn_engine_ready']='Kitatuzi cha EPANET sasa kimehifadhiwa kwenye kifaa hiki na kinafanya kazi bila mtandao.';
$ec_lang['lpn_engine_unavailable']='Kitatuzi cha EPANET, kinachohitajika kutatua mtandao huu, hakikuweza kupakuliwa. Baada ya muunganisho mmoja wa intaneti, kitatuzi huhifadhiwa kwenye kifaa hiki.';
// The cause-specific sibling: {reason} is lpn_time_engine_fetch_failed (only a download can reach this notice).
// Offline keeps the sentence above. {wrong} in lpn_time_engine_run_failed is filled with lpn_wrong_btn.
$ec_lang['lpn_engine_unavailable_why']='Mtandao huu hauwezi kutatuliwa bila kitatuzi cha EPANET. {reason}';
$ec_lang['lpn_engine_needed_loading']='Inapakia kitatuzi cha EPANET wakati unajenga. Matokeo yatapatikana kitatuzi kikisha kupakiwa kikamilifu.';
// **THE WAIT, SAID OUT LOUD, WITH A NUMBER ON IT** (ROADMAP Task 608). The first sentence is Tom's
// own, 2026-09-08, and "Continue working" is the half that matters: it says the page is not frozen.
// The other two are the progress readout, which is a whole sentence of its own so a language can
// put the number where it belongs. There is no invented percentage: where the transfer does not
// state a total, the kilobytes are reported instead and the reader is told why.
// The bar under that sentence is named for a screen reader, which cannot see it fill.
$ec_lang['lpn_engine_bar_label']='Maendeleo ya kupakia kitatuzi';
$ec_lang['lpn_engine_wait']='Inapakia kitatuzi. Matokeo yamecheleweshwa kwa muda mfupi. Endelea kufanya kazi.';
$ec_lang['lpn_engine_wait_pct']='Kitatuzi kimepakiwa {percent}%.';
$ec_lang['lpn_engine_wait_bytes']='Kitatuzi kimepakia KB {kb} hadi sasa. Jumla haipatikani, hivyo asilimia ya ukamilifu haijulikani.';
$ec_lang['lpn_engine_needed_failed']='Kitatuzi cha EPANET hakijapakiwa bado, hakiwezi kupakiwa, na mtandao huu unaweza kutatuliwa nacho pekee. Kitapakiwa utakapounganishwa na mtandao wa intaneti.';
$ec_lang['lpn_engine_needed_failed_why']='Mtandao huu unaweza kutatuliwa tu na kitatuzi cha EPANET. {reason}';
$ec_lang['lpn_diag_valve_on_fixed_head']='Vali hizi zimeunganishwa moja kwa moja kwenye hifadhi ya maji au tanki, ambayo huweka kiwango cha haidroliki kwenye kifundo hicho, kwa hiyo vali haina cha kudhibiti. Weka bomba fupi kati ya vali na hifadhi ya maji au tanki:';
$ec_lang['lpn_diag_not_converged']='Hakuna suluhisho lililopatikana. Kagua thamani zisizowezekana kimwili, kama kipenyo cha sifuri.';
// **THE NUMBERS ARE DRAWN AND MARKED, NOT THROWN AWAY** (ROADMAP Task 565). A solve that did not
// converge still produced the last iterate, and that is every number this page has -- refusing to
// draw it leaves nothing on screen and tells the user less, not more. So it is drawn and the status
// bar leads with this. `lpn_diag_not_converged` above is still the message for a solve that gave us
// nothing at all; these are for one that gave us something we do not vouch for.
// "Converge" is the profession's word and EPANET's own, and is deliberately not simplified.
$ec_lang['lpn_diag_not_converged_drawn']='Suluhisho halikupatikana. Namba hizi ni za marudio ya mwisho, si jibu. Usizitumie.';
$ec_lang['lpn_diag_not_converged_trials']='Ilisimama baada ya marudio {iterations}.';
// Both numbers are EPANET's own, read back from the engine after the run. The accuracy is the one
// the engine actually used, which is not always the one the project asked for.
$ec_lang['lpn_diag_not_converged_error']='Ilisimama baada ya marudio {iterations} ikiwa na hitilafu ya uwiano ya {error}, ambayo haikufikia mpangilio wa Usahihi wa {accuracy}.';
$ec_lang['lpn_field_roughness']='Usuguo';
// Which coefficient this is was invisible: assembleModel() hardcodes Hazen-Williams, so a user
// typing a Manning n of 0.013 into it got nonsense with no warning. Revisit when a friction-method
// selector lands (see numberFieldPlain()'s own note).
$ec_lang['lpn_field_roughness_tip']='Hazen-Williams C. Namba kubwa zaidi inamaanisha bomba laini zaidi: kama 150 kwa plastiki mpya, 130 kwa chuma au chuma pua mpya, na 100 kwa bomba kuukuu.';
$ec_lang['lpn_field_length']='Urefu';
// Task 643 (Tom, 2026-10-14): an Auto length is the slope distance. No claim about accuracy (Task 641).
$ec_lang['lpn_field_length_slope_tip']='Urefu wa bomba. Auto ikiwa imeteuliwa, urefu hupimwa kando ya mteremko: urefu uliochorwa ukichanganywa na tofauti ya mwinuko kati ya vifundo viwili vya ncha.';
$ec_lang['lpn_field_from']='Kutoka';
$ec_lang['lpn_field_to']='Hadi';
// Tom, 2026-10-09: From and To are editable text. Said in the box a refused ID is said in.
$ec_lang['lpn_link_end_unknown']='Hakuna kifundo chenye kitambulisho {id}.';
$ec_lang['lpn_link_end_same']='Kutoka na Hadi lazima viwe vifundo tofauti.';
// Tom, 2026-10-09: "Break link for node?", adapted to name the pipe. The two answers are Yes and No
// because No is not a cancel: it places the node where it was pressed, joined to nothing.
$ec_lang['lpn_split_pipe_ask']='Gawanya bomba {id} kwenye kifundo hiki?';
// Object snap (Task 782). The tip beside the snap glyph on a pipe vertex: "Pipe 10, vertex 2". A node
// or a pipe is named by its type word and ID alone.
$ec_lang['lpn_snap_vertex']='{link}, kona {n}';
// A tank, reservoir or junction snapped onto a node of another type is placed at exactly that
// position. Two nodes at one point are legal in EPANET, and the map cannot show that they are separate.
$ec_lang['lpn_snap_node_on_node']='{new} kimewekwa mahali pa {target}. Vifundo hivyo viwili havijaunganishwa.';
// The same, for a node DRAGGED onto another node.
$ec_lang['lpn_snap_moved_on_node']='{moved} kimehamishwa hadi mahali pa {target}. Vifundo hivyo viwili havijaunganishwa.';
// The Shape (Task 779): map annotation, a point, a polyline or a polygon. Tom, 2026-10-06: "Either
// way, we call it a 'Shape'". The tip beside the snap glyph on a Shape point: "Shape S1, point 2".
$ec_lang['lpn_snap_shape_point']='{shape}, nukta {n}';
// Plain-text wording of the concept mphl_total_junction_k/mphl_junction_loss already own (their
// values carry k<sub>m</sub> markup, incompatible with this popup's textContent-only fields) --
// Tom, 2026-07-30, "default to 2" matches mphl_total_junction_k_tip's own stated default exactly.
// ---- Valve fields (Task 248 phase 2) ----
// THE SETTING IS A DIFFERENT QUANTITY FOR EACH TYPE, which is why there are three labels here and
// not one "Setting". A pressure, a flow and a bare loss coefficient are not the same number in
// different units, and one shared label would have to be vague enough to cover all three.
$ec_lang['lpn_field_valve_type']='Aina ya vali';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_type_tip']='Aina ya vali. Vali ya kubana (TCV) hutumia upotevu usiobadilika. PRV, PSV, na FCV hudumisha shinikizo au mtiririko, na hufunguka kabisa, kufunga, au kufunga kwa sehemu hali za haidroliki zinapobadilika. PBV huondoa shinikizo lisilobadilika, na GPV hufuata mkondo wa upotevu wa kimo. Aina hizi hudhibiti sifa tofauti za haidroliki, kwa hiyo mipangilio inaweza kupotea aina inapobadilishwa.';
// THE ENGLISH IS ELLIPTICAL ON PURPOSE -- the noun "valve" is dropped because the dropdown above
// already says "Valve type" -- so a translator meets a bare modifier with no head noun, and
// "throttle" alone pulls hard toward a car accelerator. Each _syn supplies the noun plus alternates
// (Wave 0, sprint 316; wording approved by Tom 2026-08-14, who rejected "pressure holding" for PSV).
$ec_lang['lpn_valve_type_tcv']='Kubana (TCV)';
$ec_lang['lpn_valve_type_prv']='Kupunguza shinikizo (PRV)';
$ec_lang['lpn_valve_type_psv']='Kudumisha shinikizo (PSV)';
$ec_lang['lpn_valve_type_fcv']='Kudhibiti mtiririko (FCV)';
// The two EPANET valve types this page used to substitute with an open pipe (Task 248, 2026-08-17).
// Both keep EPANET's own name and initials, for the same reason the four above do: an engineer who
// knows the model knows these letters, and a name of our own invention would make them look up ours.
$ec_lang['lpn_valve_type_pbv']='Kuvunja shinikizo (PBV)';
$ec_lang['lpn_valve_type_gpv']='Matumizi ya jumla (GPV)';
$ec_lang['lpn_field_valve_setting_drop']='Kushuka kwa shinikizo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_drop_tip']='Shinikizo ambalo vali huliondoa. Kivunja shinikizo huondoa kiasi hiki hasa cha shinikizo daima, hata maji yakielekea upande gani. Ni kushuka kwenye vali, si shinikizo la kudumisha.';
$ec_lang['lpn_inp_drop_gpv_curve']='Vali hii inarejelea mkondo wa upotevu wa kimo ambao haumo kwenye faili. Vali iliingizwa bila mkondo, hivyo inabaki wazi kabisa hadi mkondo uchaguliwe.';
$ec_lang['lpn_gpv_curve_source']='Mkondo wa upotevu wa kimo wa vali';
// Edited by TGH 2026-09-07
$ec_lang['lpn_gpv_curve_source_tip']='Mkondo ulio kwenye kisanduku cha Maktaba unaotoa upotevu wa kimo kupitia vali hii kwa kila mtiririko. Vali kadhaa zinaweza kutumia mkondo huo huo, na kuubadilisha huko kunabadilisha zote.';
$ec_lang['lpn_field_valve_setting_pressure']='Mpangilio wa shinikizo';
$ec_lang['lpn_field_valve_setting_pressure_tip']='Vali ya kupunguza shinikizo hudumisha shinikizo upande wake wa chini ya mkondo kwenye thamani hii au chini yake. Vali ya kudumisha shinikizo hudumisha shinikizo upande wake wa juu ya mkondo kwenye thamani hii au juu yake.';
$ec_lang['lpn_field_valve_setting_flow']='Mpangilio wa mtiririko';
$ec_lang['lpn_field_valve_setting_flow_tip']='Mtiririko wa juu kabisa kupitia vali. Mtiririko ukiwa chini ya thamani hii, vali iko wazi kabisa na haiongezi upotevu.';
$ec_lang['lpn_field_valve_setting']='Mpangilio';
$ec_lang['lpn_field_valve_setting_loss']='Mgawo wa upotevu';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_valve_setting_loss_tip']='Kimo kinachoondolewa na vali ya kubana, kama kizidishi cha kimo cha kasi. Tumia 0 kwa vali iliyo wazi kabisa. Thamani hii moja ndiyo upotevu wote wa vali ya kubana.';
$ec_lang['lpn_field_valve_diameter_tip']='Kipenyo cha tundu la vali. Kasi kupitia vali hukokotolewa kutoka kipenyo hiki, na upotevu kutoka kasi hiyo.';
$ec_lang['lpn_field_valve_km_tip']='Upotevu kupitia mwili wa vali wakati vali iko wazi kabisa, juu ya upotevu wowote unaotokana na mpangilio wa vali. Unaonyeshwa kama kizidishi cha kimo cha kasi. Tumia 0 kuupuuza.';
$ec_lang['lpn_field_km']='Mgawo wa upotevu wa ndani (wa mahali), k';
// Short form of the same concept, for the two NARROW uses: the Labels checkbox list and the on-map
// legend beside it. Per CLAUDE.md's rule that a shared label must fit its narrowest use, these get
// their own key rather than being asked to carry the full popup-field wording -- an on-map legend
// entry reading "Minor (local) loss coefficient, km" would set the width of the whole legend box.
$ec_lang['lpn_field_km_short']='Upotevu wa ndani, k';
// **A PUMP NAMES A CURVE IN THE LIBRARY** (Task 586, Tom: *"move all pump curve data to the Library
// under curves and leave only curve references in the pump properties"*). `lpn_pump_curve_own` and
// `lpn_pump_curve_ref_note` went with the change: they were the two halves of `curveRef`, which
// named ANOTHER PUMP to copy points from because there was nothing else to point at. Two pumps on
// one curve name the same curve now, so there is no borrow to describe.
$ec_lang['lpn_pump_curve_source']='Mkondo wa kimo cha pampu';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pump_curve_source_tip']='Mkondo ulio kwenye kisanduku cha Maktaba unaotoa kimo ambacho pampu hii huongeza kwa kila mtiririko. Pampu kadhaa zinaweza kutumia mkondo huo huo, na kuubadilisha huko kunabadilisha zote.';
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
$ec_lang['lpn_field_desc']='Maelezo';
// THE THREE THINGS SOMEBODY HAS TO KNOW, and the third is the one nothing else on the page says: a
// description is free text, so the tag's one-word rule does NOT apply to it, but a line break cannot
// be written as a trailing comment and is turned into a space. The tip says what the field is for
// first, because that is what a reader of a blank box wants.
// **THE ELEMENT'S TAG** (Task 579, EPANET's `[TAGS]`). Deliberately not called a "label": on this
// page a Label is our own annotation and a Text is EPANET's label, and a third word in that
// neighbourhood is the collision CLAUDE.md's vocabulary rule exists to stop. Tag is EPANET's own
// word for this and a hydraulic engineer already knows it.
$ec_lang['lpn_field_tag']='Tagi';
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
$ec_lang['lpn_field_tag_tip']='Tagi inaweza kuwa na maana yoyote unayohitaji, kama vile eneo la shinikizo au agizo la kazi. Hakuna ukokotoaji hapa au kwenye EPANET unaoisoma. Tagi ni neno moja: EPANET husimama kusoma kwenye nafasi ya kwanza, hivyo nafasi inakataliwa unapoiandika. Inabebwa ndani na nje ya faili la EPANET.';
$ec_lang['lpn_pump_effic_curve']='Mkondo wa ufanisi wa pampu';
$ec_lang['lpn_pump_effic_curve_tip']='Mkondo ulio kwenye kisanduku cha Maktaba unaotoa ufanisi wa pampu hii kwa kila mtiririko. Pampu kadhaa zinaweza kutumia mkondo huo huo, na kuubadilisha huko kunabadilisha zote. Pampu hii ina rejea pekee; nukta zenyewe husomwa na kuhaririwa chini ya Maktaba, Mikondo.';
// **THE STRINGS EVERY CURVE CONTROL SHARES** (Task 586). One chooser serves a pump's head curve, a
// pump's efficiency curve and a valve's head-loss curve, so its fixed entries are keyed once.
$ec_lang['lpn_curve_none']='Hakuna mkondo uliochaguliwa';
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
$ec_lang['lpn_curve_kind_head']='Kimo cha pampu';
$ec_lang['lpn_curve_kind_effic']='Ufanisi wa pampu';
$ec_lang['lpn_curve_kind_volume']='Ujazo wa tanki';
$ec_lang['lpn_curve_kind_headloss']='Upotevu wa kimo wa vali';
// **NOT A FIFTH KIND.** A curve whose file states no type comment and which nothing references, so
// there is nothing to state. It is never offered as a choice; it is only shown, already selected,
// on a curve in that state, so it can be seen and changed.
$ec_lang['lpn_curve_kind_generic']='Aina haijatajwa';
// A volume curve's second column. It has no unit family on this page and is carried as the file's
// own number, so the heading names the quantity and no unit.
$ec_lang['lpn_curve_volume_col']='Ujazo';
$ec_lang['lpn_pump_effic_col']='Ufanisi';
// The pump's own efficiency curve, editable since Task 585. Growable where the head curve's table
// is three fixed rows, because this page FITS a head curve from at most three points while EPANET
// reads an efficiency curve directly: truncating an imported five-point curve would be rewriting
// numbers that are the user's.
$ec_lang['lpn_pump_effic_global']='Pampu hii haina mkondo wa ufanisi uliochaguliwa, hivyo inaendesha kwa ufanisi uliowekwa kwa mtandao mzima, {percent}.';
$ec_lang['lpn_pump_effic_unstated']='Pampu hii inarejelea mkondo wa ufanisi uitwao {name}, ambao hakuna kitu kwenye mradi huu kinachoueleza, hivyo inaendesha kwa ufanisi uliowekwa kwa mtandao mzima, {percent}.';
// Persistent mode-hint line (Task 146.01 follow-up, 2026-07-30): whole sentences, not composed
// from a "Mode:" prefix + the tool's own label, per CLAUDE.md's concept-level label reuse rule --
// word order/grammar around a mode name varies by language, so each mode gets its own full string.
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_select']='Hali: Chagua. Chagua kipengele, lebo, au Maandishi ili kuvitazama au kuvibadilisha. Buruta ili kuhamisha kifundo, lebo, au Maandishi. Tumia zana ya Kona ili kuongeza au kuondoa kona za bomba.';
$ec_lang['lpn_mode_delete']='Hali: Futa. Bofya kipengele kwenye ramani ili kukifuta.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mode_vertices']='Hali: Kona. Kona za kila bomba zinaonyeshwa kama vishikizo vidogo vya mraba. Bainisha nukta kwenye bomba ili kuongeza kona, chagua kishikizo ili kukiondoa, au kiburute ili kukisogeza. Hakuna kingine kwenye ramani kinachoweza kubadilishwa katika hali hii.';
$ec_lang['lpn_mode_zoom_window']='Hali: Kuza eneo. Bainisha pembe mbili zinazopingana za kisanduku, au buruta moja, kwenye ramani ili kukuza eneo hilo.';
// One-shot notice when the Delete key is pressed with nothing picked (Task 415). It has to name the
// gesture, because the whole point of the change is that the order is now subject, then verb.
$ec_lang['lpn_select_first']='Hakuna kilichochaguliwa. Chagua kipengele kwenye ramani kwanza, kisha bonyeza Futa.';
$ec_lang['lpn_mode_add_junction']='Hali: Ongeza Muunganiko. Bainisha mahali kwenye ramani ili kuweka muunganiko. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_reservoir']='Hali: Ongeza Hifadhi ya Maji. Bainisha mahali kwenye ramani ili kuweka hifadhi ya maji. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_tank']='Hali: Ongeza Tanki. Bainisha mahali kwenye ramani ili kuweka tanki. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_pipe']='Hali: Ongeza Bomba. Chagua kifundo cha kuanzia kisha kifundo cha mwisho ili kuviunganisha. Bainisha nukta katika nafasi wazi katikati ili kupinda mstari, au bonyeza Escape ili kuanza upya. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_pump']='Hali: Ongeza Pampu. Chagua kifundo cha kuanzia kisha kifundo cha mwisho ili kuviunganisha. Bainisha nukta katika nafasi wazi katikati ili kupinda mstari, au bonyeza Escape ili kuanza upya. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_valve']='Hali: Ongeza Vali. Chagua kifundo cha kuanzia kisha kifundo cha mwisho ili kuviunganisha. Bainisha nukta katika nafasi wazi katikati ili kupinda mstari, au bonyeza Escape ili kuanza upya. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
// Text was wrong (Tom, 2026-07-30): "click a node first to anchor it there" implied a two-click
// sequence (click node, THEN click to place), but placing near a node anchors it in that ONE click.
$ec_lang['lpn_mode_add_text']='Hali: Ongeza Maandishi. Bainisha mahali kwenye ramani ili kuweka Maandishi. Bainisha mahali karibu na kifundo ili kuambatisha Maandishi kwenye kifundo hicho. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_chain']='Hali: Mnyororo wa Muunganiko na Bomba. Bainisha nukta kwenye ramani ili kuongeza muunganiko, kisha bainisha kila nukta inayofuata ili kuongeza bomba na muunganiko. Bainisha kifundo kilichopo ili kuendelea kutoka kwacho. Bonyeza Escape ili kumaliza mnyororo. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_mode_add_shape']='Hali: Ongeza Kielelezo. Bainisha kila nukta. Bainisha nukta ya mwisho tena au bonyeza Enter ili kumaliza; bainisha nukta ya kwanza ili kufunga poligoni.';
// Toolbar button tips (Tom, 2026-07-30): hover/tap explanations on the two buttons a new user is
// most likely to miss the point of -- that Select is what you use to edit/move things, and that a
// label itself can be dragged. Both economize on translation for later, per CLAUDE.md's tip-only
// whole-label-wrap convention -- the button itself is already the click target (no separate "?"
// glyph needed), so the tip goes straight on the button as a title, matched to the .ec-help class.
$ec_lang['lpn_tip_select']='Tumia hali hii kuchagua, kuhamisha na kuburuta vipengele na vipengee vya Maandishi kwenye ramani, au kusogeza ramani. Hii ndiyo hali chaguo-msingi. Bonyeza Esc mara moja ili kughairi kitendo kinachoendelea; bonyeza Esc tena ili kuondoa uteuzi.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_method_switch_confirm']='Kubadilisha njia ya msuguano hakubadilishi namba za usuguo zilizokwisha kuandikwa kwenye mabomba yako, na usuguo wa njia moja hauna maana kwa njia nyingine. Kagua kila bomba baada ya hili. Ubadilishe hata hivyo?';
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
$ec_lang['lpn_field_closed']='Imefungwa';
$ec_lang['lpn_field_closed_tip']='Funga bomba hili ili maji yasiweze kupita ndani yake. Bomba linabaki kwenye ramani na kuhifadhi namba zake zote, na linaweza kufunguliwa tena wakati wowote.';
$ec_lang['lpn_field_x']='X';
$ec_lang['lpn_field_y']='Y';
// A geographic project's coordinates (Task 145). The SAME two rows as X and Y, in the vocabulary
// that project uses -- longitude is the x one and latitude the y one, which is the opposite order
// from the "lat, long" a person says out loud.
$ec_lang['lpn_field_lon']='Longitudo';
$ec_lang['lpn_field_lat']='Latitudo';
// The two axes of a projected coordinate system, named as a surveyor names them. Read in PUBLIC
// order, northing first, which is the same order the latitude above is read in.
$ec_lang['lpn_field_northing']='Kaskazini';
$ec_lang['lpn_field_easting']='Mashariki';
// layout: status strip. The one-line readout at the bottom of the map, where the full words
// spend most of the line. A surveyor reads these off a single letter; use your language's own.
$ec_lang['lpn_field_northing_abbr']='K';
$ec_lang['lpn_field_easting_abbr']='M';
// layout: table heading, the Vertices column's order hint "(Lat/Lon|Lat/Lon|...)" (Tom, 2026-09-28).
// The short forms of Latitude and Longitude above, in a narrow column heading; use your language's
// own customary abbreviation.
$ec_lang['lpn_field_lat_abbr']='Lat';
$ec_lang['lpn_field_lon_abbr']='Lon';
// Task 674: the coordinate rows on a node are typeable, so the six axis names above now label an
// INPUT as well as a readout. One tip for both boxes, because one sentence is true of both, and it
// states the thing a reader cannot see: a position is shared by every scenario, exactly as it is
// when the node is dragged.
$ec_lang['lpn_field_coord_tip']='Andika mahali pa kuratibu ili kuweka kifundo hiki kwa usahihi. Katika senario, mahali hapa hutumika kwenye senario hiyo pekee, kama kuburuta kunavyofanya; katika Msingi huweka kifundo katika kila senario.';
// Refused, and it says what the range is. Only a geographic project has one: Web Mercator has no
// finite y at the poles, so a latitude past the cut-off would put the node nowhere at all.
$ec_lang['lpn_coord_off_world']='Hiyo iko nje ya ramani. Latitudo ya Pseudo Mercator huanzia -85.05 hadi 85.05 na longitudo huanzia -180 hadi 180.';
$ec_lang['lpn_field_text_size']='Kizidishi cha ukubwa';
// **SHOW AT ALL ZOOM LEVELS** (Task 705). A Text object is authored content, so it ships exempt
// from the labeling threshold and this switch is how a note is made to fade out with the generated
// labels instead. Unticking it is the only way a Text object has ever hidden because of the zoom.
$ec_lang['lpn_field_text_all_zoom']='Onyesha katika kukuza yoyote';
$ec_lang['lpn_field_text_all_zoom_tip']='Weka maandishi haya kwenye mchoro bila kujali umepunguza kukuza kiasi gani. Ondoa alama ili kuyaficha pamoja na lebo nyingine mara mwonekano unapokuwa mpana kuliko kizingiti cha lebo kilichowekwa chini ya Ramani.';
$ec_lang['lpn_tool_labels']='Lebo';
$ec_lang['lpn_labels_heading_node']='Lebo za vifundo';
$ec_lang['lpn_labels_heading_link']='Lebo za viungo';
// "Apply to all" beside each ID prefix (ROADMAP Task 345): an ID prefix normally governs only the assets
// you draw from now on, and this is the way to say "I meant the ones already here". {n} and
// {skipped} are whole numbers; {prefix} is the text the user typed.
$ec_lang['lpn_settings_apply_to_all']='Tumia kwa vyote';
$ec_lang['lpn_settings_apply_to_all_tip']='Kila kipengele cha aina hii kilichokwisha kuchorwa hubadilishiwa kiambishi cha kitambulisho chake na maandishi haya. Kila kimoja huhifadhi namba iliyo mwishoni mwa kitambulisho chake. Kitambulisho kisichoishia kwa namba hakibadilishwi.';
$ec_lang['lpn_confirm_apply_prefix']='Badilisha jina la vipengele {n} ili vitambulisho vyake vianze na {prefix}? Kila kimoja huhifadhi namba iliyo mwishoni mwa kitambulisho chake.';
$ec_lang['lpn_prefix_applied']='Vipengele vilivyobadilishwa jina: {n}. Vipengele visivyobadilishwa: {skipped}.';
$ec_lang['lpn_labels_suffix_gradient_tip']='Maandishi yanayoongezwa baada ya mteremko wa upotevu wa kimo kwenye lebo za ramani. Usiandike alama ya asilimia hapa. Huongezwa kiotomatiki kitengo kinapokuwa asilimia.';
$ec_lang['lpn_labels_separator']='Maandishi kati ya thamani';
$ec_lang['lpn_labels_separator_tip']='Maandishi kati ya sifa moja na nyingine kwenye lebo. Nafasi (space) ndiyo chaguo-msingi.';
// The Drop column in the Labels box (ROADMAP Task 397; inverted by Task 445). Both tips say "1 is
// dropped first", because that one sentence is what the two columns share; what differs is WHAT the
// number orders, and each tip says which. Kept plain and short: these sit on a small box in a
// crowded row. 'lpn_labels_priority' is the term of art and is used only inside the two tips now --
// the column itself is headed by the word below.
$ec_lang['lpn_labels_priority']='Mpangilio wa kuacha lebo';
// Edited by TGH 2026-09-07
// NAMES ALL THREE RULES, because they are not settable and so the tip is the only place a user can
// learn them (Tom, 2026-08-16). His own draft of this sentence said "lowest flow"; a flow is a link
// value and this box is on a node row, so it reads as demand here.
// Edited by TGH 2026-09-07
$ec_lang['lpn_labels_priority_node_tip']='Mpangilio ambao thamani huachwa lebo isipotosha. Thamani yenye namba 1 huachwa kwanza. Thamani moja ikibaki na lebo mbili bado zinapishana, mojawapo hufichwa: ile yenye mahitaji ya chini zaidi, yenye shinikizo lililo karibu zaidi na katikati ya wigo, au yenye mwinuko au kimo kinachofanana zaidi na vifundo jirani.';
// Column headings for the Labels box rows. Short because they sit over boxes 3.5 to 4.5 em wide, and
// the row's own field name is the wide column beside them.
$ec_lang['lpn_labels_col_before']='Kbl.';
$ec_lang['lpn_labels_col_after']='Bd.';
$ec_lang['lpn_labels_col_decimals']='Desimali';
// ---- R-326..R-334 (2026-09-26): Show order, Use units, the customer Drop column, the new rows ----
// "Show" heads the Show order column beside Drop (Tom, R-329: "I don't like that ID needs to
// display first, but also may need to drop first."). As short as "Drop" and for the same reason:
// it heads a box about three characters wide, and its tip carries the whole meaning.
$ec_lang['lpn_labels_show_tip']='Mpangilio ambao thamani zinaonekana kwenye lebo. Thamani yenye namba 1 huja kwanza: juu ya lebo iliyorundikwa, na mwanzoni mwa lebo iliyo kwenye mstari mmoja.';
// Tom's own words for the control (R-331: "a code or a toggle to 'Use units' for the After string").
// It heads a narrow column and names each row's tick box.
$ec_lang['lpn_labels_use_units']='Tumia vitengo';
$ec_lang['lpn_labels_use_units_tip']='Chagua ili kuonyesha kitengo kwenye kisanduku cha Baada na kwenye lebo, na kukisasisha vitengo vinapobadilika. Ondoa alama ili kuandika maandishi maalum ya Baada.';
// EPANET's own name for a link's starting state, beside the Status row, which is the run's answer.
$ec_lang['lpn_labels_init_status']='Hali ya awali';
// The Symbology index, reworked (Tom, R-333: "Node labels, Node colors, Link labels, Link colors,
// Customer"). The two label entries reuse lpn_labels_heading_node/_link.
$ec_lang['lpn_settings_sym_node_colors']='Rangi za vifundo';
$ec_lang['lpn_settings_sym_link_colors']='Rangi za viungo';
$ec_lang['lpn_field_id']='Kitambulisho';
$ec_lang['lpn_backdrop_menu']='Picha ya Nyuma…';
$ec_lang['lpn_backdrop_add']='Ongeza';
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
$ec_lang['lpn_backdrop_scale']='Weka kipimo kwa kubofya';
$ec_lang['lpn_backdrop_scale_entry']='Weka kipimo kwa faili la kuratibu za picha au ukubwa wa pikseli moja kwenye ramani';
// Scale FROM CURRENT, about a picked point (Tom, 2026-08-16). The relative sibling of the two
// absolute scale commands above: it changes the size by a factor and holds one point still, which
// is what the last stage of fitting an aerial photograph actually needs.
$ec_lang['lpn_backdrop_scale_from']='Badilisha kipimo kutoka ukubwa wa sasa, kuzunguka kituo unachochagua';
$ec_lang['lpn_backdrop_scale_from_prompt1']='Bainisha nukta kwenye picha ya nyuma inayopaswa kubaki mahali ilipo.';
$ec_lang['lpn_backdrop_scale_from_prompt2']='Badilisha kipimo kutoka ukubwa wake wa sasa. 1 huiacha ile ile, 1.1 huifanya kubwa zaidi kwa asilimia 10, 0.9 huifanya ndogo zaidi kwa asilimia 10.';
$ec_lang['lpn_backdrop_scale_entry_prompt']='Andika ukubwa wa pikseli moja kwenye ramani, au bandika maudhui yote ya faili la kuratibu za picha';
$ec_lang['lpn_backdrop_scale_entry_bad']='Andika namba moja kwa ukubwa wa pikseli moja kwenye ramani, au bandika mistari yote sita ya faili la kuratibu za picha.';
$ec_lang['lpn_backdrop_wld_bad']='Faili hili la kuratibu za picha linazungusha, linaakisi, au kunyoosha picha kwa viwango visivyo sawa. Ramani inaweza tu kuhamisha picha na kubadilisha ukubwa wake kwa kiwango sawa pande zote mbili, hivyo faili halikutumika.';
$ec_lang['lpn_backdrop_unreadable']='Kivinjari chako hakiwezi kuonyesha picha hii. Ihifadhi kama PNG au JPEG kisha uiongeze tena.';
$ec_lang['lpn_backdrop_position']='Hamisha';
$ec_lang['lpn_backdrop_remove']='Ondoa';
$ec_lang['lpn_backdrop_remove_confirm']='Ondoa picha ya nyuma?';
// **THE WORLD MAP BEHIND A GRID DRAWING** (Task 646). Tom's own sentence is the tip, because the
// point of these rows is that the project's own numbers are untouched, which is the whole of what
// separates this from the placement wizard that converts a project.
// **ONE ROW WITH A SUBMENU, BUILT TO MATCH Background image** (Tom, 2026-09-18: *"Change Map,
// Custom georeference to Map, World map... (to be parallel with Background image). And can it have
// a submenu with Attach (at top), Move, Scale by picking, Scale from the current size..., Detach,
// similar to the Background map submenu."*). The two rows this replaces named the WIZARD and named
// the UNDOING of it, which is a pair of commands rather than a thing; a picture behind the drawing
// and a map behind the drawing are the same kind of thing to a reader, so they read the same way.
$ec_lang['lpn_map_attach_menu']='Ramani ya dunia…';
$ec_lang['lpn_map_attach_tip']='Ambatisha ramani ya dunia kwenye mradi huu bila kuubadilisha kwa njia nyingine yoyote.';
$ec_lang['lpn_map_attach_add']='Ambatisha';
$ec_lang['lpn_map_attach_readjust']='Rekebisha upya';
$ec_lang['lpn_map_attach_readjust_tip']='Rudi kwenye Hatua ya 2 ya mchakato wa kuambatisha ramani.';
$ec_lang['lpn_map_attach_scale_from']='Pima kutoka ukubwa wa sasa…';
$ec_lang['lpn_map_attach_scale_from_prompt']='Pima ramani kutoka ukubwa wake wa sasa, kuhusu katikati ya mchoro wako. 1 huiacha sawa, 1.1 huifanya kubwa zaidi kwa 10%, 0.9 huifanya ndogo zaidi kwa 10%.';
$ec_lang['lpn_map_attach_scale_from_bad']='Andika namba moja iliyo kubwa kuliko sifuri.';
$ec_lang['lpn_map_attach_scale_from_done']='Ramani imebadilishwa ukubwa, na mchoro wako na kila kuratibu ndani yake ziko sawasawa kama zilivyokuwa.';
$ec_lang['lpn_map_attach_none']='Hakuna ramani ya dunia iliyoambatishwa kwenye mradi huu bado. Tumia Ramani, Ramani ya dunia, Ambatisha kwanza.';
$ec_lang['lpn_map_attach_remove']='Ondoa';
$ec_lang['lpn_map_attach_remove_tip']='Ondoa ramani ya dunia. Haiathiri mtandao.';
$ec_lang['lpn_map_attach_done']='Ramani ya dunia sasa inaonyeshwa nyuma ya mchoro, na mradi haujabadilika. Tumia Ramani, Ramani ya dunia, Ondoa ili kuiondoa.';
// Edited by TGH 2026-10-07
$ec_lang['lpn_map_attach_removed']='Ramani ya dunia imeondolewa, na mtandao haujaathiriwa.';
// **THE CUSTOM GEOREFERENCE WIZARD, IN TOM'S OWN THREE STEPS** (2026-09-18, and
// dev/tom-coordinate-vocabulary-2026-09-16.md). Georeferencing here means attaching the world map,
// never converting a coordinate, so every sentence below says what stays still as well as what
// moves: the drawing does not move, the ground does.
$ec_lang['lpn_mapgeo_intro']='Mchoro uko kwenye ramani ya dunia nzima, baharini kwenye latitudo sifuri na longitudo sifuri. Tafuta mahali pa mradi kwanza: sogeza na kuza ramani iliyo nyuma ya mchoro, tafuta jina la mahali, au andika latitudo na longitudo. Mchoro wenyewe hausogei.';
$ec_lang['lpn_mapgeo_step1']='Hatua ya 1 kati ya 2: tafuta mahali pa mradi';
$ec_lang['lpn_mapgeo_step2']='Hatua ya 2 kati ya 2: pima ramani iendane na mchoro wako';
$ec_lang['lpn_mapgeo_hint1']='Sogeza na kuza ramani iliyo nyuma ya mchoro wako, au tafuta mahali, au andika latitudo na longitudo. Kisha bonyeza Weka kwa makadirio.';
$ec_lang['lpn_mapgeo_readjust_intro']='Mchoro uko mahali ulipouweka mara ya mwisho. Ili kuuhamishia mahali pengine, sogeza na kuza ramani iliyo nyuma ya mchoro, tafuta jina la mahali, au andika latitudo na longitudo. Mchoro wenyewe hausogei.';
$ec_lang['lpn_mapgeo_hint2']='Buruta mahali popote ili kuteleza ramani chini ya mchoro wako. Mchoro wako na kila kuratibu ndani yake hubaki mahali pale pale. Bonyeza Weka marejeleo ya kijiografia hapa ramani ikiwa sahihi.';
$ec_lang['lpn_mapgeo_gestures']='Kukuza husogeza mchoro wako na ramani pamoja, ili kuonyesha jinsi zinavyolingana vizuri. Kuburuta husogeza ramani pekee.';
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
$ec_lang['lpn_mapgeo_dial_turn']='Zungusha ramani';
$ec_lang['lpn_mapgeo_dial_turn_read']='digrii {d}';
$ec_lang['lpn_mapgeo_dial_size']='Ukubwa wa ramani';
$ec_lang['lpn_mapgeo_dial_size_read']='mara {f}';
$ec_lang['lpn_mapgeo_dial_help']='Teleza pau mbili, au andika namba kwenye visanduku vilivyo juu yake, ili kufanya ramani kubwa au ndogo na kuizungusha. Katikati ya kila pau huhifadhi ulinganifu wa hatua ya 1, hivyo ukubwa wa 1 na mzunguko wa 0 humaanisha hakuna mabadiliko. Vitufe vya mshale hufanya kazi kwa zote mbili.';
$ec_lang['lpn_mapgeo_place']='Weka kwa ukadiriaji';
$ec_lang['lpn_mapgeo_finish']='Weka marejeleo ya kijiografia hapa';
$ec_lang['lpn_mapgeo_cancelled']='Ramani ya dunia imerudishwa kwenye nafasi yake ya awali, na mchoro haukusogezwa.';
$ec_lang['lpn_mapgeo_locked']='Maliza kwa kitufe cha Weka marejeleo ya kijiografia hapa, au bonyeza Ghairi, kabla ya kubadilisha miradi au kuhifadhi. Ramani ya dunia bado inawekwa.';
$ec_lang['lpn_backdrop_scale_prompt1']='Bainisha nukta mbili kwenye picha ya nyuma, kama ncha mbili za kipimo cha mstari. Kisha andika umbali halisi kati yake.';
$ec_lang['lpn_backdrop_scale_prompt2']='Umbali halisi kati ya vituo hivyo viwili';
// Tom's own wording, 2026-08-16. "Base point" is the drafting term and it is what the second step
// then has a destination FOR; "any point on the background image" did not say that the two steps are
// one move. The second names the panel it is about to show, so the alert and the panel read as one
// step rather than two.
$ec_lang['lpn_backdrop_position_prompt1']='Bainisha nukta ya msingi (kwenye picha) kwa ajili ya kuhamisha.';
$ec_lang['lpn_backdrop_position_prompt2']='Chagua njia ya kupata nukta ya marudio, kisha bonyeza Endelea.';
// The standing "you are in the middle of something" bar, shown while a background-image scale or
// move is waiting for a click. It carries the only visible way out of that state.
$ec_lang['lpn_backdrop_busy']='Inarekebisha picha ya nyuma.';
$ec_lang['lpn_backdrop_target_label']='Hamisha kituo hicho kwenda:';
$ec_lang['lpn_backdrop_target_node']='Kifundo';
$ec_lang['lpn_backdrop_target_free']='Kituo chochote kwenye ramani';
$ec_lang['lpn_backdrop_target_coords']='Kuratibu unazoandika';
$ec_lang['lpn_backdrop_coords_prompt']='Andika X,Y ambako nukta hiyo inapaswa kuhamia';
$ec_lang['lpn_backdrop_continue']='Endelea';
// "Settings" rather than Tools -> Options (Windows) or Preferences (Mac): nobody has ever settled
// this one, and of the three, Settings is the word a person is most likely to look for first.
// One key for the toolbar button, the Project menu row and the Settings box's own title (Task 699).
$ec_lang['lpn_tool_settings']='Mipangilio';
$ec_lang['lpn_settings_show_titles']='Onyesha vichwa vya ukurasa';
// Edited by TGH 2026-09-07
// The link that rides on the headings themselves (Tom's 2026-09-08 worklist). It throws the switch AND opens the
// box at the row that holds it, so the way back is learned in the same gesture.
$ec_lang['lpn_hide_titles']='Ficha vichwa hivi';
// The Settings row that turns the selection bubble back on. Its sibling checkbox lives in the
// bubble and reads 'Show this'; this one has to name what it is talking about.
$ec_lang['lpn_settings_area_hint']='Onyesha msaada wa uchaguzi';
$ec_lang['lpn_settings_area_hint_tip']='Onyesha kidokezo juu ya ramani kinachotoa hatua inayofuata wakati wa kuchagua eneo.';
$ec_lang['lpn_settings_hover_card']='Onyesha sifa zote kielekezi kinapokaa juu';
$ec_lang['lpn_settings_hover_card_tip']='Weka kielekezi juu ya kifundo, kiungo au mteja ili kuona sifa zake zote zilizopangwa kama ilivyobainishwa kwenye Mipangilio, kwa kipimo chochote, iwe lebo inatosha kwenye ramani au la. Huu ni mpangilio wa kivinjari hiki, si wa mradi.';
// Task 805 (Tom, 2026-10-15, R-396: "It would be good to be able to hide the amber override
// indicators from the map. Maybe a Map, Clean map button is a good idea after all"). The rings'
// own switch, in Settings, Map and page, Page; and the Map menu row that hides them with the
// controls over the drawing. Both are browser settings.
$ec_lang['lpn_settings_override_marks']='Onyesha alama za thamani maalum kwenye ramani';
$ec_lang['lpn_settings_override_marks_tip']='Onyesha pete ya kaharabu kwenye kipengele chenye thamani maalum katika senario iliyo wazi, na pete ya mstari wa kijivu uliokatika kwenye kipengele kinachorithi thamani maalum. Kidirisha cha Majedwali huashiria thamani maalum kwa vyovyote. Ramani, Ramani safi huficha pete wakati imewekewa alama. Huu ni mpangilio wa kivinjari hiki, si wa mradi.';
$ec_lang['lpn_clean_map']='Ramani safi';
$ec_lang['lpn_clean_map_tip']='Imewekewa alama: vitufe vya kukuza, kitufe cha ramani ya barabara na satelaiti, mstari wa Hali, ujumbe na kitufe cha Ujumbe, kitufe cha maoni, na pete za thamani maalum vimefichwa. Imeondolewa alama: vinaonyeshwa. Ujumbe unaosema uendeshaji haukutoa jibu pekee ndio hubaki kwenye ramani. Ujumbe uliofichwa bado huhifadhiwa, na Ujumbe huuonyesha tena hii ikiondolewa alama. Huu ni mpangilio wa kivinjari hiki, si wa mradi.';
$ec_lang['lpn_settings_theme']='Mandhari';
$ec_lang['lpn_settings_theme_tip']='Chagua mwonekano wa ukurasa: rangi zake na, katika baadhi ya mandhari, maumbo na herufi zake. Kila kadi huonyesha mandhari kwenye ukurasa huu kabla ya kuchaguliwa. Mfumo hufuata mpangilio wa kifaa. Kwenye skrini ramani hufuata mandhari pia; kurasa zilizochapishwa, picha za skrini na faili zilizohamishwa huchorwa kila wakati katika Nyepesi. Huu ni mpangilio wa kivinjari hiki, si wa mradi.';
$ec_lang['lpn_theme_system']='Mfumo';
$ec_lang['lpn_theme_light']='Nyepesi';
$ec_lang['lpn_theme_dark']='Nyeusi';
$ec_lang['lpn_settings_id_prefixes']='Viambishi vya kitambulisho';
// NEVER "Starting values" (Tom, 2026-08-19: "The problem is that it's misleading"). These are what
// a NEW asset is created with; "starting" reads as the initial condition of a run, which on a
// page that now has a duration and a clock is a different thing entirely -- and a tank really does
// have one. The heading is the bare word because it sits inside the "New assets" section; the
// three push strings below it stopped saying "starting values" in sprint 438's Wave 0, which found
// them still carrying the rejected wording.
$ec_lang['lpn_settings_defaults']='Thamani za kuanzia';
$ec_lang['lpn_settings_defaults_note']='Zinatumika kwa vipengele unavyotengeneza kuanzia sasa. Vipengele vilivyopo tayari havibadiliki.';
$ec_lang['lpn_settings_push_note']='Sifa ambazo lebo zake zinaonekana sasa hivi tu ndizo zinazotumika.';
$ec_lang['lpn_settings_push_btn']='Tumia thamani hizi za vipengele vipya kwa kila kipengele kilichopo';
$ec_lang['lpn_push_confirm']='Badilisha sifa hizi kwenye kila kipengele kilichopo na thamani zilizowekwa sasa kwa vipengele vipya? Thamani ulizoandika zitaandikwa upya. Hili linaweza kutenguliwa.';
$ec_lang['lpn_push_properties']='Sifa:';
$ec_lang['lpn_push_assets']='Vifundo na mabomba:';
$ec_lang['lpn_push_none_displayed']='Hakuna thamani ya kuanzia inayoonekana kama lebo sasa hivi, hivyo hakuna cha kutumia. Washa lebo za sifa unazotaka kwenye Kidirisha cha Lebo, kisha jaribu tena.';
$ec_lang['lpn_push_nothing']='Hakuna kipengele kilichopo kinachomiliki sifa yoyote kati ya zinazotumiwa.';
$ec_lang['lpn_push_no_change']='Kila kipengele tayari kina thamani hizi, hivyo hakuna kitakachobadilika.';
// ---- Custom properties (ROADMAP Task 636) ----
// A field the user invents, designed one row at a time in Settings > Assets, and then carried by
// every asset kind the row applies to. The key a document stores is ALWAYS namespaced, so a custom
// property can never collide with a built-in field; the visible key is what the reader types and
// the prefix is added for them.
$ec_lang['lpn_settings_custom_props']='Sifa maalum';
// **THE HEADING'S OWN TIP, AND IT IS TOM'S SENTENCE** (2026-09-13, revision 1 of eleven): it says
// what a custom property is FOR and that it behaves like every other property, which is the whole
// of what a reader needs before opening the design table.
$ec_lang['lpn_settings_custom_props_note']='Sifa zilizofafanuliwa na mtumiaji. Huhifadhiwa pamoja na mradi na senario kama sifa nyingine zote.';
$ec_lang['lpn_cp_design']='Muundo';
$ec_lang['lpn_cp_design_tip']='Safu moja kwa kila sifa maalum, na kila moja hufunguka kuonyesha: Ufunguo, Lebo, Inatumika kwa, Thibitisha kama, Ruhusu au zuia, sehemu ya vibambo iliyotajwa na chaguo hilo, Kikomo cha chini cha urefu, Kikomo cha juu cha urefu, Kikomo cha chini, Kikomo cha juu.';
$ec_lang['lpn_cp_add']='Ongeza sifa maalum';
$ec_lang['lpn_cp_add_tip']='Ongeza safu kwenye jedwali la muundo na uifungue kwa ajili ya kuhariri.';
$ec_lang['lpn_cp_remove_tip']='Ondoa sifa hii maalum kwenye orodha ya sifa maalum. Thamani zilizokwisha kuandikwa kwenye vipengele hubaki kwenye mradi, na hurudi ikiwa sifa yenye ufunguo huo huo itafafanuliwa tena.';
$ec_lang['lpn_cp_none']='Hakuna sifa maalum iliyofafanuliwa bado.';
$ec_lang['lpn_cp_unnamed']='Bado haijapewa jina';
// **EVERY COLUMN TIP LEADS WITH THE NAME OF ITS COLUMN** (Tom, 2026-09-13, revision 4). The heading
// above it is truncated to keep twenty rows readable at once, so the tip is the only place the
// full name of the column is ever written out.
$ec_lang['lpn_cp_key']='Ufunguo';
$ec_lang['lpn_cp_key_tip']='Ufunguo: Sifa huhifadhiwa chini ya jina hili. Nafasi hairuhusiwi, na kiambishi huongezwa kwa niaba yako ili ufunguo wako usigongane na sehemu iliyojengwa ndani.';
$ec_lang['lpn_cp_label']='Lebo';
$ec_lang['lpn_cp_label_tip']='Lebo: Huonekana kwenye kisanduku cha sifa, kwenye Tafuta, na juu ya safu wima ya jedwali.';
$ec_lang['lpn_cp_applies']='Inatumika kwa';
$ec_lang['lpn_cp_applies_tip']='Inatumika kwa: Orodha ya viambishi vya ID vilivyotenganishwa kwa mkato, kwa vipengele vinavyotumia sifa hii, kama vile J,L,R.';
$ec_lang['lpn_cp_validate']='Thibitisha kama';
$ec_lang['lpn_cp_validate_tip']='Thibitisha kama: Muundo ambao thamani halali lazima iwe nao. Kanuni za herufi kubwa na ndogo zinatumika kwa alfabeti ya Kiingereza pekee. Chagua Usithibitishe ili kukubali thamani yoyote.';
$ec_lang['lpn_cp_restrict']='Zuia vibambo hivi';
$ec_lang['lpn_cp_restrict_tip']='Zuia vibambo hivi:';
$ec_lang['lpn_cp_allow_tip']='Ruhusu vibambo hivi pekee:';
$ec_lang['lpn_cp_characters_tip']='"@" humaanisha herufi yoyote; "#" humaanisha tarakimu yoyote, na lazima uorodheshe "-", ".", na "," kando ikiwa vinaruhusiwa; na vibambo vyovyote vya nafasi tupu lazima viwe kati ya vibambo vingine.';
$ec_lang['lpn_cp_restrict_mode']='Ruhusu au zuia';
$ec_lang['lpn_cp_restrict_mode_tip']='Ruhusu au zuia: Vibambo vilivyotolewa ndivyo pekee thamani inaweza kutumia au ndivyo haviruhusiwi kutumika.';
$ec_lang['lpn_cp_restrict_allow']='Ruhusu vibambo hivi pekee';
$ec_lang['lpn_cp_minlength']='Kikomo cha chini cha urefu';
$ec_lang['lpn_cp_minlength_tip']='Kikomo cha chini cha urefu: Kiingizo chochote kifupi zaidi huwekewa alama. Itumie kupata viingizo tupu na visivyokamilika.';
$ec_lang['lpn_cp_length']='Kikomo cha juu cha urefu';
$ec_lang['lpn_cp_length_tip']='Kikomo cha juu cha urefu: Kiingizo kirefu zaidi huashiriwa.';
$ec_lang['lpn_cp_low']='Kikomo cha chini';
$ec_lang['lpn_cp_low_tip']='Kikomo cha chini: Hii ndiyo thamani ndogo zaidi unayotarajia. Nambari hulinganishwa kama nambari na maandishi kwa mpangilio wa kamusi.';
$ec_lang['lpn_cp_high']='Kikomo cha juu';
$ec_lang['lpn_cp_high_tip']='Kikomo cha juu: Hii ndiyo thamani kubwa zaidi unayotarajia. Nambari hulinganishwa kama nambari na maandishi kwa mpangilio wa kamusi.';
$ec_lang['lpn_cp_val_none']='Usithibitishe';
// **TWO NUMERIC TYPES, TOLD APART BY THE DECIMAL MARK** (Tom, 2026-09-13, revision 11: *"make
// Number into 'Number .', and add also a 'Number ,'"*). The separator is shown rather than named,
// so the option reads the same in every language this suite ships in.
$ec_lang['lpn_cp_val_number']='Nambari .';
$ec_lang['lpn_cp_val_number_comma']='Nambari ,';
$ec_lang['lpn_cp_val_integer']='Namba kamili';
$ec_lang['lpn_cp_val_upper']='HERUFI KUBWA ZOTE';
$ec_lang['lpn_cp_val_camel']='camelCase';
$ec_lang['lpn_cp_val_pascal']='PascalCase';
$ec_lang['lpn_cp_val_snake']='snake_case';
$ec_lang['lpn_cp_val_hyphen']='hyphen-case';
// **A VALUE THAT BREAKS ITS OWN DESIGN IS FLAGGED AND KEPT** (Tom, 2026-09-13). Tightening a limit
// is a way of asking a question about the data, so nothing is ever cleared or refused: the value
// stays exactly as it was typed and says what is wrong with it.
$ec_lang['lpn_cp_flag']='{label}: {reason} Thamani imehifadhiwa kama ulivyoiandika hasa.';
$ec_lang['lpn_valwarn_diameter']='Kipenyo cha bomba au vali kwa kawaida huwa kati ya {min} na {max} {unit}. Kagua namba na kitengo cha kipenyo.';
$ec_lang['lpn_valwarn_hw']='C ya Hazen-Williams kwa kawaida huwa kati ya {min} na {max}. Namba iliyo nje ya wigo huo mara nyingi ni usuguo uliokusudiwa kwa njia nyingine ya msuguano.';
$ec_lang['lpn_valwarn_manning']='n ya Manning kwa kawaida huwa kati ya {min} na {max}. Namba iliyo nje ya wigo huo mara nyingi ni usuguo uliokusudiwa kwa njia nyingine ya msuguano.';
$ec_lang['lpn_valwarn_dw']='Usuguo wa Darcy-Weisbach kwa kawaida huwa zaidi ya 0 na hadi {max} {unit}. Namba kubwa zaidi mara nyingi ni C ya Hazen-Williams au n ya Manning.';
$ec_lang['lpn_valwarn_positive']='EPANET haikubali sifuri au namba hasi hapa.';
$ec_lang['lpn_valwarn_negative']='EPANET haikubali namba hasi hapa.';
$ec_lang['lpn_valwarn_tank_levels']='EPANET haikubali tanki hili. Kina cha chini kabisa cha maji hakipaswi kuzidi kina cha maji, na kina cha maji hakipaswi kuzidi kina cha juu kabisa cha maji.';
$ec_lang['lpn_cp_bad_number']='Thamani hii si nambari kama inavyohitajika kwa sifa hii.';
$ec_lang['lpn_cp_bad_integer']='Thamani hii si namba kamili kama inavyohitajika kwa sifa hii.';
$ec_lang['lpn_cp_bad_case']='Thamani hii si HERUFI KUBWA ZOTE kama inavyohitajika kwa sifa hii.';
$ec_lang['lpn_cp_bad_chars']='Thamani hii inatumia kibambo ambacho sifa hii hakiruhusu.';
$ec_lang['lpn_cp_bad_space']='Nafasi tupu inaruhusiwa kati ya vibambo vingine pekee.';
$ec_lang['lpn_cp_bad_minlength']='Thamani hii ni fupi zaidi ya kile sifa hii inaruhusu.';
$ec_lang['lpn_cp_bad_length']='Thamani hii ni ndefu zaidi ya kile sifa hii inaruhusu.';
$ec_lang['lpn_cp_bad_low']='Thamani hii iko chini ya kikomo cha chini cha sifa hii.';
$ec_lang['lpn_cp_bad_high']='Thamani hii iko juu ya kikomo cha juu cha sifa hii.';
$ec_lang['lpn_cp_key_needed']='Ipe sifa hii maalum ufunguo usio na nafasi.';
$ec_lang['lpn_cp_key_taken']='Sifa nyingine maalum tayari inatumia ufunguo huo.';
// ---- Scenarios (ROADMAP Task 184) ----
// A project holds one drawing and a list of scenarios. Base is the drawing itself; every other
// scenario is nothing but a set of values of its own, laid over Base.
// "Own values", not "overrides": the readout sits in an 11px status strip beside the units, and the
// question it answers is how much of this scenario is its own rather than inherited.
$ec_lang['lpn_scenario_label']='Senario';
$ec_lang['lpn_scenario_base']='Msingi';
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
$ec_lang['lpn_scenario_overrides']='Idadi ya thamani maalum';
// ROADMAP Task 512. The amber ring was designed, correct, and silent: two independent users read it
// as a stuck highlight they could not turn off. These two strings are the ring's own explanation and
// the readout's, so neither requires clicking the element to find out what is going on.
// {name} is the active scenario's display name -- the ring is a fact about WHICH SCENARIO is
// showing, not a state of the element, and naming the scenario is what makes that recoverable.
$ec_lang['lpn_scenario_mark_tip']='Pete ya rangi ya kahawia-njano inamaanisha kipengele hiki kina thamani maalum katika senario {name}.';
$ec_lang['lpn_scenario_mark_inh_tip']='Pete ya mstari wa kijivu uliokatika humaanisha senario {name} inarithi thamani maalum ya kipengele hiki kutoka senario mzazi au mbadala wake.';
$ec_lang['lpn_scenario_overrides_tip']='Kila thamani maalum huwekewa alama kwenye ramani kwa pete ya rangi ya kahawia-njano. Badilisha kwenda {base} au senario nyingine ya mzazi ili kuona mchoro bila thamani hizo.';
$ec_lang['lpn_scenario_menu']='Senario';
$ec_lang['lpn_scenario_tip']='Mkusanyiko wa thamani ambazo mchoro unaonyesha na ukurasa unatatua sasa hivi. Bofya ili kubadilisha senario, au kuongeza, kubadilisha jina, au kufuta moja.';
$ec_lang['lpn_scenario_new']='Senario mpya…';
$ec_lang['lpn_scenario_new_name']='Senario {n}';
$ec_lang['lpn_scenario_prompt_name']='Jina la senario hii';
$ec_lang['lpn_scenario_rename']='Badilisha jina la senario…';
$ec_lang['lpn_scenario_delete']='Futa senario';
$ec_lang['lpn_scenario_delete_ask']='Kufuta senario {name}? Mchoro wenyewe haubadilishwi.';
$ec_lang['lpn_scenario_delete_goes']='Thamani zake maalum ({n}) hufutwa pamoja nayo.';
$ec_lang['lpn_scenario_delete_stays']='Mbadala hizi inazotumia hubaki kwenye mradi: {list}.';
$ec_lang['lpn_scenario_delete_has_children']='Senario {name} haiwezi kufutwa kwa sababu ina watoto: {list}. Zifute kwanza, au zihamishie kwa mzazi mwingine.';
// Edited by TGH 2026-09-07
// "Base scenario", not bare "Base" -- an ENGLISH fix, so this needs no _syn either. This is the one
// place the polysemy genuinely bites: here the word sits beside a NUMBER, in a field popup with no
// scenario dropdown nearby to frame it, which is exactly the reading that invites "base amount".
// The dropdown keeps the short name (lpn_scenario_base); only the exposed use is disambiguated.
// Same label-versus-sentence distinction that decided the eigenvalue fixes in sprint 316.
$ec_lang['lpn_scenario_deactivated']='{id} imetengwa na mtandao katika {scenario}. Inabaki kwenye mchoro na katika senario nyingine.';
$ec_lang['lpn_scenario_delete_in_base']='Ili kukiondoa kwenye mchoro, kifute kwenye senario ya {base}.';
$ec_lang['lpn_scenario_only_deleted']='{id} kimefutwa. Kilikuwa sehemu ya {scenario} pekee.';
$ec_lang['lpn_scenario_delete_blocked']='{id} hakijafutwa, kwa sababu kiungo {link} kinaishia kwake, na kiungo hicho pia kipo nje ya {scenario}. Ili kufuta vyote viwili, vifute kwenye senario ya {base}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_scenario_basic']='Hali ya msingi';
$ec_lang['lpn_scenario_basic_tip']='Imewekewa alama: mbadala zimefichwa na ni za kiotomatiki, kila senario huonyesha thamani zake maalum kama zake yenyewe, na senario zote mpya ni watoto wa senario ya Msingi; Senario: msimamizi huonyesha orodha ya senario, na jedwali la Senario halionyeshwi. Imeondolewa alama: Senario: msimamizi huonyesha mti wake na jedwali la Senario huonyeshwa, na mbadala zinaweza kushirikiwa kati ya senario. Hali ya msingi imezimwa wakati mradi una uhusiano wa senario na mbadala ambao Hali ya msingi haiwezi kuuonyesha.';
$ec_lang['lpn_scenario_basic_misfit']='Mradi huu una uhusiano wa senario na mbadala usiolingana na Hali ya msingi ya Senario, kwa hiyo Hali ya msingi imezimwa.';
$ec_lang['lpn_scenario_basic_misfit_base']='Senario ya Msingi inatumia mbadala mwingine usio Msingi.';
$ec_lang['lpn_scenario_copy']='Nakili senario';
$ec_lang['lpn_scenario_copy_tip']='Hunakili senario iliyo wazi na thamani zake maalum, na kufungua nakala.';
$ec_lang['lpn_scenario_copy_off']='Nakili senario hufanya kazi katika Hali ya msingi. Hali ya msingi ikizimwa, ongeza senario na uchague mbadala zake katika jedwali la Senario.';
$ec_lang['lpn_sm_title']='Senario: msimamizi';
$ec_lang['lpn_sm_menu']='Senario: msimamizi…';
$ec_lang['lpn_pane_tab_scenarios']='Senario';
$ec_lang['lpn_sm_col_parent']='Mzazi';
$ec_lang['lpn_sm_add_child']='Ongeza mtoto';
$ec_lang['lpn_sm_add_base']='Ongeza msingi';
$ec_lang['lpn_sm_add_base_tip']='Ongeza senario nyingine ya Msingi. Huanza kama nakala ya Msingi, ikiwa na mbadala zake yenyewe, na uhariri wa baadaye wa Msingi haubadilishi.';
$ec_lang['lpn_sm_add_base_alt_tip']='Ongeza mbadala mwingine wa Msingi. Huanza kama nakala ya thamani za Msingi katika kategoria hii, na uhariri wa baadaye wa Msingi haubadilishi.';
$ec_lang['lpn_sm_delete']='Futa kipengee kilichochaguliwa. Kipengee kinachotumika hakifutwi.';
$ec_lang['lpn_sm_base_kept']='Msingi wa mti hautafutwi. Msingi mwingine ulioongezwa kwa Ongeza msingi hufutwa wakati hakuna kinachoutumia.';
$ec_lang['lpn_sm_rename']='Badilisha jina';
$ec_lang['lpn_sm_rename_alts_ask']='Kubadilisha jina la mbadala zenye jina sawa?';
$ec_lang['lpn_sm_make_current']='Ifanye ya sasa';
// Tips on greyed Scenario manager commands, saying why they are greyed (Perry, 2026-10-11).
$ec_lang['lpn_sm_current_already']='Senario hii tayari ndiyo senario ya sasa.';
$ec_lang['lpn_sm_none_selected']='Chagua kipengee kwenye mti kwanza.';
$ec_lang['lpn_sm_base_named']='Msingi wa mti haubadilishwi jina.';
$ec_lang['lpn_sm_merge_up']='Unganisha juu';
$ec_lang['lpn_sm_merge_up_tip']='Hamisha thamani maalum za mbadala uliochaguliwa kwenye mbadala ulio juu yake kwenye mti. Mbadala uliochaguliwa kisha hurithi thamani hizo.';
$ec_lang['lpn_sm_merge_up_root']='Mbadala wa Msingi hauna kitu juu yake cha kuunganishwa nacho.';
$ec_lang['lpn_sm_merge_none']='Mbadala {name} hauna thamani maalum za kuunganisha.';
$ec_lang['lpn_sm_merge_pick']='Kuunganisha thamani maalum za {name} kwenye mbadala upi? Mzazi wake ameorodheshwa kwanza.';
$ec_lang['lpn_sm_merge_ask']='Kuhamisha thamani maalum ({n}) za {name} juu hadi {target}? Baada ya hapo, huzirithi badala ya kuzibadilisha. Unaweza kutengua hili.';
$ec_lang['lpn_sm_merge_skipped']='{between} pia hubadilisha thamani hizi. Huruka na haubadilishwi, kwa hiyo {name} itazisoma kutoka {between}, si kutoka {target}:';
$ec_lang['lpn_sm_merge_line']='{asset}: {property}';
$ec_lang['lpn_sm_copy_up']='Nakili juu';
$ec_lang['lpn_sm_copy_up_tip']='Nakili thamani maalum za mbadala uliochaguliwa kwenye mbadala ulio juu yake kwenye mti. Mbadala uliochaguliwa huhifadhi thamani zake maalum.';
$ec_lang['lpn_sm_copy_up_root']='Mbadala wa Msingi hauna kitu juu yake cha kunakiliwa kwacho.';
$ec_lang['lpn_sm_copy_none']='Mbadala {name} hauna thamani maalum za kunakili.';
$ec_lang['lpn_sm_copy_pick']='Kunakili thamani maalum za {name} kwenye mbadala upi? Mzazi wake ameorodheshwa kwanza.';
$ec_lang['lpn_sm_copy_ask']='Kunakili thamani maalum ({n}) za {name} juu hadi {target}? {name} huzihifadhi kama thamani zake maalum. Unaweza kutengua hili.';
$ec_lang['lpn_sm_copy_skipped']='{between} pia hubadilisha thamani hizi. Huruka na haubadilishwi, kwa hiyo huhifadhi thamani zake yenyewe kwa hizo:';
$ec_lang['lpn_sm_list_overrides']='Kidhibiti cha thamani maalum…';
$ec_lang['lpn_sm_list_overrides_tip']='Orodhesha thamani maalum za senario kwa kategoria, kila moja na thamani iliyorithiwa inayoibadilisha, na uondoe yoyote kati yake.';
$ec_lang['lpn_sm_list_overrides_none']='Senario hii haina thamani maalum.';
$ec_lang['lpn_ovl_title']='Kidhibiti cha thamani maalum: {name}';
$ec_lang['lpn_ovl_note']='Hizi ni thamani ambazo senario hii inaziweka yenyewe katika mbadala inazotumia, kila moja na thamani inayoibadilisha. Thamani inazorithi hazijaorodheshwa wala hazihesabiwi. Ondoa thamani maalum ili kurejesha thamani iliyorithiwa; Tengua hubatilisha. Chagua kitambulisho ili kwenda kwenye kipengele kwenye ramani.';
$ec_lang['lpn_ovl_clear_selected']='Ondoa thamani maalum zilizochaguliwa';
$ec_lang['lpn_ovl_clear_all']='Ondoa thamani zote maalum';
$ec_lang['lpn_ovl_clear_all_ask']='Kuondoa thamani zote maalum ({n}) za {name}? Kila thamani hurudi kwenye thamani iliyorithiwa. Tengua hubatilisha hili.';
$ec_lang['lpn_ovl_pick_tip']='Chagua thamani hii maalum kwa kitufe cha Ondoa thamani maalum zilizochaguliwa.';
$ec_lang['lpn_ovl_bubble_off']='Haipo kwenye ramani';
$ec_lang['lpn_ovl_bubble_moved']='{quantity}, imehamishwa au kubadilishwa ukubwa';
$ec_lang['lpn_ovl_group']='{category}: {alternative}';
$ec_lang['lpn_ovl_col_override']='Thamani maalum';
$ec_lang['lpn_ovl_col_inherited']='Thamani iliyorithiwa';
$ec_lang['lpn_ovl_col_inherited_tip']='Thamani ambayo senario hii inasoma bila thamani maalum: thamani ya mzazi wa mbadala, au thamani ya Msingi.';
$ec_lang['lpn_ovl_same']='(sawa)';
$ec_lang['lpn_ovl_same_tip']='Sawa na thamani iliyorithiwa. Bado ni thamani maalum, na inahesabiwa.';
$ec_lang['lpn_sm_help']='Jinsi senario na mbadala zinavyofanya kazi:\n\nKatika Hali ya msingi, mbadala zimefichwa na ni za kiotomatiki, na senario zote mpya ni watoto wa senario ya Msingi.\n\nHali ya msingi ikizimwa, mti tata wa urithi unapatikana, na mbadala zinaweza kushirikiwa kati ya senario. Lakini tabia ya chaguo-msingi ya uhariri wakati uhusiano mpya wa mbadala unahitajika (bila usimamizi wa makusudi wa mtumiaji) ni kuunda mbadala unaoitwa kama senario ya sasa, jambo linalompa kila senario seti yake ya kipekee ya mbadala.\n\nSifa na mipangilio ni za kategoria za mbadala zinazoonekana kama safu wima za jedwali la senario na mbadala na kama chaguo za usimamizi katika Senario: msimamizi.\n\nThamani maalum huundwa katika senario, lakini kwa kweli ni za mbadala husika unaohusishwa na senario; kwa hiyo senario ni kama dirisha la mbadala wake. Uhusiano wa mbadala na senario husimamiwa kwenye kidirisha cha pili cha Senario: msimamizi au kwenye jedwali la Senario kwenye kidirisha cha chini. Kuunda senario mpya hakuundi mbadala wowote; senario mpya hutumia mbadala wa mzazi wake hadi thamani maalum zinazohitaji mbadala mpya ziundwe. Thamani maalum zinapoundwa katika senario, huhifadhiwa katika mbadala wake husika kwa senario hiyo; senario isipokuwa na mbadala huo, mbadala mpya huundwa kwa kutumia jina la senario.\n\nMfano: Unaunda senario ya "Mchoro: Vitambulisho vya vifundo na viungo" na kuhariri Maandishi yaseme "Vitambulisho vya Vifundo na Viungo." Unapounda senario, hakuna mbadala unaoundwa. Lakini wakati unapohifadhi Maandishi, mbadala wa Maandishi unaoitwa "Mchoro: Vitambulisho vya vifundo na viungo" huundwa pamoja na thamani maalum ya thamani ya Maandishi. Katika Hali ya msingi, unaona hili kama thamani maalum katika senario yenyewe tu.\n\nNakili sifa hunakili thamani maalum tu. Katika senario yoyote isiyo Msingi, hunakili tu thamani maalum ambazo kipengele kina katika senario hiyo.\n\nJinsi ya kusimamia senario:\n\n- Chagua Senario au kategoria ya mbadala kwenye orodha iliyo juu ili kuonyesha mti wake.\n\n- Unda mtoto wa kipengee kilichochaguliwa kwa Ongeza mtoto. Ongeza msingi huongeza Msingi mwingine, unaoanza kama nakala ya Msingi ulivyo sasa; uhariri wa baadaye wa Msingi haubadilishi. Mtoto mpya hupewa jina la mzazi wake; andika jina ili kuubadilisha jina. Nakili hunakili mbadala uliochaguliwa. Unganisha juu huhamisha thamani maalum za mbadala uliochaguliwa kwenye mbadala ulio juu yake, unaochaguliwa kwa jina, na mbadala uliochaguliwa kisha huzirithi; kwanza hutaja thamani yoyote ambayo mbadala unaoruka pia huibadilisha, ambayo haibadilishwi. Ili kunakili senario, tumia Nakili senario kwenye menyu ya Senario, katika Hali ya msingi; hunakili thamani maalum za senario, pamoja na mbadala unaozishikilia. Ongeza msingi na Nakili senario kila moja huunda mbadala: Ongeza msingi huunda mbadala wa Msingi kwa Msingi mpya katika kila kategoria yenye thamani, na Nakili senario huunda mbadala mpya, unaoitwa kama nakala, kwa kila mbadala unaoshikilia thamani maalum za senario.\n\n- Buruta kipengee juu ya kingine ili kukifanya mtoto wa kipengee hicho. Senario iliyohamishiwa kwa mzazi mpya hurithi kutoka kwake kila kitu ambacho haijakibadilisha; kile ilichobadilisha hakibadiliki. Buruta kipengee kati ya vipengee viwili ili kuvipanga upya.\n\n- Bofya kipengee ili kukichagua. Bonyeza F2 au chagua Badilisha jina ili kubadilisha jina la kipengee kilichochaguliwa. Kubadilisha jina la senario huuliza kama kubadilisha jina la mbadala wanaobeba jina lake; katika Hali ya msingi hubadilishwa jina pamoja nayo, bila kuuliza. Bofya mara mbili senario au bonyeza Enter ili kuifanya ya sasa. Bofya mshale kando ya kipengee au bonyeza Kushoto au Kulia ili kukikunja au kukipanua. Bofya kulia kipengee kwa amri zilezile kama vitufe.\n\n- Bonyeza Delete au bofya kitufe cha kutoa ili kufuta kipengee kilichochaguliwa. Kipengee kinachotumika hakifutwi, na ujumbe hutaja kinachokitumia. Kufuta senario Hali ya msingi ikiwa imezimwa huhifadhi mbadala inazotumia. Kufuta senario Hali ya msingi ikiwa imewashwa pia hufuta kila mbadala wake ambao senario nyingine hazitumii.\n\n- Ili kufanya senario itumie mbadala mwingine, ikiwemo Msingi, uchague kwenye safu ya senario hiyo kwenye kidirisha cha pili cha Senario: msimamizi au jedwali la Senario. Thamani maalum iliyofanywa katika mbadala unaoshirikiwa hubadilisha kila senario inayoutumia.';
$ec_lang['lpn_sm_delete_alt_ask']='Kufuta mbadala {name}?';
$ec_lang['lpn_sm_in_use']='{item}\nhaiwezi kufutwa wakati inatumiwa na\n{list}';
$ec_lang['lpn_sm_alt_delete_has_children']='Mbadala {name} hauwezi kufutwa kwa sababu una watoto: {list}. Wafute kwanza, au uwahamishie kwa mzazi mwingine.';
$ec_lang['lpn_sm_item_scenario']='Senario {name}';
$ec_lang['lpn_sm_item_alternative']='Mbadala {name}';
$ec_lang['lpn_sm_name_taken']='Jina {name} tayari linatumika katika mti huu.';
$ec_lang['lpn_sm_cycle']='{name} haiwezi kuhamishwa chini ya mmoja wa watoto wake yenyewe.';
$ec_lang['lpn_sm_used_by']='Inatumiwa na senario: {n}';
$ec_lang['lpn_sm_used_by_tip']='Inatumiwa na: {list}';
$ec_lang['lpn_sm_used_by_none']='Haitumiwi na senario yoyote';
$ec_lang['lpn_sm_tree_all']='Zote';
$ec_lang['lpn_sm_tree_unused']='Zote zisizotumika';
$ec_lang['lpn_sm_unused_none']='Hakuna';
$ec_lang['lpn_sm_all_row_tip']='Bofya mara mbili ili kuifungua katika mti wa kategoria yake.';
$ec_lang['lpn_sm_compare_tip']='Jumuisha katika Ulinganisho wa senario';
$ec_lang['lpn_sm_inherited']='imerithiwa';
$ec_lang['lpn_sm_shared_note']='Inashirikiwa na: {list}';
$ec_lang['lpn_scncmp_none_checked']='Hakuna senario iliyowekewa alama ya kulinganisha. Weka alama kwenye senario katika Senario: msimamizi.';
$ec_lang['lpn_time_scn_overrides']='Thamani maalum za senario:';
$ec_lang['lpn_settings_table_major']='Kichwa kikuu';
$ec_lang['lpn_settings_table_minor']='Kichwa kidogo';
$ec_lang['lpn_settings_table_category']='Kategoria';
// The Settings table's third heading level, between Minor heading and Setting: the label field, coloured
// field, asset or custom property a group of settings belongs to (Tom, 2026-10-07: "We could call it
// 'Owner'.").
$ec_lang['lpn_settings_table_owner']='Mmiliki';
$ec_lang['lpn_settings_table_setting']='Mpangilio';
$ec_lang['lpn_settings_table_yes']='Ndiyo';
$ec_lang['lpn_settings_table_no']='Hapana';
$ec_lang['lpn_settings_row_of']='{setting}, {member}';
$ec_lang['lpn_settings_row_labels_field']='{labels}: {field}';
$ec_lang['lpn_settings_row_labels_part']='{labels}: {field}, {part}';
$ec_lang['lpn_settings_row_labels_customer']='Lebo za wateja';
$ec_lang['lpn_settings_row_label_before']='Maandishi kabla';
$ec_lang['lpn_settings_row_label_after']='Maandishi baada';
// A label field's settings, named in the Setting column with the field itself in the Owner column
// (Tom, 2026-10-07: "Symbology.Node labels.ID.Is Active", "Show order", "Drop order"). Whether the
// value appears on the label at all; where it sits on the label (1 first); which value is given up
// first when labels crowd (1 first).
$ec_lang['lpn_settings_row_label_on']='Inafanya kazi';
$ec_lang['lpn_settings_row_label_show']='Mpangilio wa kuonyesha';
$ec_lang['lpn_settings_row_label_drop']='Mpangilio wa kuacha';
// The Setting column of an ID prefix row; the asset it applies to is in the Owner column.
$ec_lang['lpn_settings_row_id_prefix']='Kiambishi cha kitambulisho';
$ec_lang['lpn_settings_row_symbol_cap_multiple']='Alama kubwa zaidi, kama kizidishi cha urefu wa kawaida wa bomba';
$ec_lang['lpn_settings_row_symbol_cap_percentile']='Urefu wa kawaida wa bomba, kama asilimia ya urefu wote wa mabomba';
$ec_lang['lpn_settings_row_contour_labels']='Lebo za kontua';
$ec_lang['lpn_settings_row_check_freq']='Masafa ya ukaguzi wa hali';
$ec_lang['lpn_settings_row_max_check']='Ukaguzi wa juu kabisa wa hali';
$ec_lang['lpn_settings_row_status_report']='Ripoti ya hali';
$ec_lang['lpn_settings_row_pda_src']='Chaguo za kuendeshwa na shinikizo zilizotajwa kwenye faili';
$ec_lang['lpn_settings_row_quality_option']='Chaguo la ubora kama faili linavyolitaja';
$ec_lang['lpn_settings_row_tolerance']='Usahihi (miradi ya zamani)';
$ec_lang['lpn_settings_row_emitter_exponent_old']='Kipeo cha emitter (miradi ya zamani)';
$ec_lang['lpn_settings_row_elev_source_old']='Chanzo cha mwinuko (miradi ya zamani)';
$ec_lang['lpn_settings_row_basemap']='Ramani ya msingi';
$ec_lang['lpn_settings_row_basemap_last']='Ramani ya msingi ya kurudia';
$ec_lang['lpn_settings_row_customer_max_width']='Onyesha lebo za wateja ramani inapokuzwa hadi upana huu au chini';
$ec_lang['lpn_settings_row_quality_step']='Hatua ya muda ya ubora';
$ec_lang['lpn_settings_row_view']='Mwonekano wa ramani (kituo na kipimo)';
$ec_lang['lpn_settings_row_bubbles']='Grafu za mfululizo wa muda kwenye ramani';
$ec_lang['lpn_settings_row_contour_fill']='Kujaza kontua';
$ec_lang['lpn_settings_row_contour_opacity']='Uwazi wa kujaza kontua';
$ec_lang['lpn_settings_row_contour_interval']='Muda wa kontua';
$ec_lang['lpn_settings_row_contour_buffer']='Eneo la pembeni la kontua';
$ec_lang['lpn_settings_row_contour_terrain']='Ardhi ya kontua kati ya vifundo kutoka Mapbox DEM';
$ec_lang['lpn_settings_row_new_asset']='Vipengele vipya: {setting}';
$ec_lang['lpn_settings_row_default']='{value} (chaguo-msingi)';
$ec_lang['lpn_settings_row_view_value']='Kituo {x}, {y}; kipimo {s}';
$ec_lang['lpn_settings_held_in']='Thamani maalum katika {scenario}.';
$ec_lang['lpn_settings_view_center']='Kituo cha ramani';
$ec_lang['lpn_settings_view_scale']='Kipimo cha ramani';
$ec_lang['lpn_settings_view_scale_tip']='Kipimo katika kituo cha ramani, kama 1:N. Andika 1:2000, au 2000 tu, ili kukuza hadi kipimo hicho.';
$ec_lang['lpn_settings_view_top_left']='Kona ya juu kushoto';
$ec_lang['lpn_settings_view_bottom_right']='Kona ya chini kulia';
$ec_lang['lpn_settings_view_save']='Hifadhi mwonekano huu katika senario hii';
$ec_lang['lpn_settings_view_save_tip']='Huhifadhi kituo na kipimo hiki cha ramani katika senario iliyo wazi, ili kufungua senario hiyo kuhamishie ramani hapa. Kusogeza ramani baadaye hakubadilishi chochote hadi ubonyeze hii tena. Ondoa thamani maalum ili kufuata mwonekano wa {base} tena.';
$ec_lang['lpn_settings_row_basemap_osm']='Ramani ya barabara';
$ec_lang['lpn_settings_row_basemap_satellite']='Picha za satelaiti';
$ec_lang['lpn_settings_row_basemap_topo']='Ramani ya topografia';
$ec_lang['lpn_settings_units_one_project']='Vipimo ni vilevile katika kila senario.';
$ec_lang['lpn_settings_restore_base_only']='Badili hadi Msingi ili kurudisha chaguo-msingi.';
$ec_lang['lpn_alt_cat_physical']='Kimwili';
$ec_lang['lpn_alt_cat_demand']='Mahitaji';
$ec_lang['lpn_alt_cat_topology']='Uwashaji wa vipengele';
$ec_lang['lpn_alt_cat_topology_tip']='Kuwashwa kwa kipengele';
$ec_lang['lpn_alt_cat_initial']='Mipangilio ya awali';
$ec_lang['lpn_alt_cat_constituent']='Kiambato';
$ec_lang['lpn_alt_cat_fireflow']='Mtiririko wa moto';
$ec_lang['lpn_alt_cat_energy']='Gharama ya nishati';
$ec_lang['lpn_alt_cat_text']='Maandishi';
$ec_lang['lpn_alt_cat_presentation']='Uwasilishaji';
// Edited by TGH 2026-09-07
// Task 721: the scenarios every new project starts with. Keep the leading number: the list sorts
// by name, and the numbers hold Tom's order in every language.
$ec_lang['lpn_scenario_preset_flow_static']='1. Jaribio la mtiririko: Tuli';
$ec_lang['lpn_scenario_preset_flow_static_tip']='Urekebishaji wa jaribio la mtiririko kwa mtandao wa kubuni kwenye mtiririko 0. Katika senario hii, weka mahitaji kwenye miunganiko yote kuwa 0.';
$ec_lang['lpn_scenario_preset_flow_mid']='2. Jaribio la mtiririko: Kati';
$ec_lang['lpn_scenario_preset_flow_mid_tip']='Urekebishaji wa jaribio la mtiririko kwa mtandao wa kubuni kwenye mtiririko wa kwanza ulioripotiwa. Katika senario hii, weka mahitaji kwenye muunganiko unaotiririka kuwa mtiririko wa kwanza uliopimwa, na mahitaji kwenye miunganiko mingine yote kuwa 0.';
$ec_lang['lpn_scenario_preset_flow_max']='3. Jaribio la mtiririko: Upeo';
$ec_lang['lpn_scenario_preset_flow_max_tip']='Urekebishaji wa jaribio la mtiririko kwa mtandao wa kubuni kwenye mtiririko wa juu kabisa ulioripotiwa. Katika senario hii, weka mahitaji kwenye muunganiko unaotiririka kuwa mtiririko wa juu kabisa uliopimwa, na mahitaji kwenye miunganiko mingine yote kuwa 0.';
$ec_lang['lpn_scenario_preset_average_day']='4. Siku ya wastani';
$ec_lang['lpn_scenario_preset_average_day_tip']='Kizidishi cha mahitaji 1: kila hitaji kama lilivyoingizwa, ambalo huchukuliwa kuwa mahitaji ya siku ya wastani.';
$ec_lang['lpn_scenario_preset_max_day']='5. Siku ya upeo';
$ec_lang['lpn_scenario_preset_mult_tip']='Kigawo cha mahitaji {mult} mara siku ya wastani, thamani ya mahali pa kushikilia. Mifumo mingi iko kati ya {lo} na {hi} (National Research Council, 2006). Weka thamani ya mfumo unaoigwa katika Mipangilio, Ukokotoaji, Haidroliki, Kigawo cha mahitaji.';
$ec_lang['lpn_scenario_preset_peak_hour']='6. Saa ya kilele';
$ec_lang['lpn_delete_drops_overrides']='Kufuta kipengele hiki pia kunafuta thamani maalum za senario kwa ajili yake ({n}). Endelea?';
$ec_lang['lpn_push_base_only']='Kitendo hiki kinabadilisha mchoro wenyewe, hivyo kinaweza kufanywa tu katika {base}. Badilisha kwenda {base} na ujaribu tena.';
$ec_lang['lpn_field_active']='Inatumika?';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_active_tip']='Ondoa alama kwenye kisanduku hiki ili kuacha kipengele kwenye mchoro lakini nje ya mtandao: kinachorwa kwa rangi ya kijivu na kitatuzi hukipuuza. Katika senario, hivi ndivyo bomba linavyofanywa lifanye kazi au lisifanye kazi.';
// ---- Task 412: a Base-wide property SAYS it is Base-wide ----
// Shown only inside a scenario, on the rows that have no "Only in this scenario" box, so the two
// states are read the same way. Before this, a Base-wide row was announced by an ABSENCE, and an
// absence cannot be told from an oversight (Tom, 2026-08-17: "How do they know, other than trial
// and error, that position applies to all?"). Static text, never a permanently-unticked box.
// Carries the sentence Task 338 owes: the drawing belongs to the network, not to the scenario.
// A scenario is a set of water values; two scenarios of one network must look the same, or you
// cannot compare them.
$ec_lang['lpn_settings_emitter_exponent']='Kipeo cha emitter';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_emitter_exponent_tip']='Kipeo katika mlinganyo wa emitter wa EPANET kwa vinyunyizio na uvujaji: mtiririko = mgawo x shinikizo likiinuliwa kwa kipeo hiki. Huathiri matokeo tu kwenye vifundo vyenye mgawo wa emitter.';
// The Settings panel's Computation section (Tom, 2026-08-10). "Computation", not "Solver": what the
// two rows under it decide is the arithmetic the user gets, and "solver" names the internals.
$ec_lang['lpn_elev_dem_sample']='Soma DEM';
$ec_lang['lpn_elev_dem_sample_tip']='Soma mwinuko wa DEM kwenye kifundo hiki na uuonyeshe hapa chini. Hakuna kinachobadilishwa kwenye kisanduku cha Mwinuko. Ubora wa mlalo wa DEM ni takriban mita 30 kwa sehemu kubwa ya Dunia, na bora zaidi pale data nzuri zaidi ipo.';
$ec_lang['lpn_elev_dem_use']='Tumia DEM';
$ec_lang['lpn_elev_dem_use_tip']='Weka mwinuko wa DEM kwenye kifundo hiki ndani ya kisanduku cha Mwinuko hapo juu, ukibadilisha kilichokuwepo. DEM husomwa kwanza ikiwa bado haijasomwa. Tengua moja huurejesha.';
$ec_lang['lpn_elev_dem_none']='DEM haina mwinuko kwa kifundo hiki.';
$ec_lang['lpn_elev_dem_said']='Mwinuko wa DEM wa Mapbox: {v} {u}.';
$ec_lang['lpn_settings_elev_source']='Chanzo cha mwinuko';
$ec_lang['lpn_settings_elev_source_tip']='Usahihi wa DEM ya Mapbox mwaka 2026, wa mlalo kisha wima: 1–10 m na chini ya 1 m Marekani, 2–10 m na 1–3 m Ulaya na Japani, 30 m na 10–16 m duniani kote, na 90 m na zaidi ya 16 m kwenye ncha za dunia.';
$ec_lang['lpn_settings_elev_source_typed']='Thamani iliyoandikwa';
$ec_lang['lpn_settings_elev_source_dem']='DEM ya Mapbox';
$ec_lang['lpn_settings_accuracy']='Usahihi';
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
$ec_lang['lpn_settings_default_is']='Chaguo-msingi ni {n}.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_accuracy_tip']='Kikomo cha muunganiko ambacho kitatuzi lazima kifikie kabla ya kusimama, kikipimwa kama jumla ya mabadiliko ya mtiririko kutoka jaribio moja hadi linalofuata, ikigawanywa kwa jumla ya mtiririko katika viungo. Namba ndogo zaidi ni sahihi zaidi na huchukua muda mrefu zaidi.';
$ec_lang['lpn_settings_specific_gravity']='Uzito maalum';
// **THE PASHTO COLLISION THIS ANSWERS IS REAL AND IS INSIDE PASHTO** (sprint 584-wave1). ps renders
// this key with the word غلظت, which carries BOTH viscosity/thickness AND concentration -- so it
// collided with the word the same sprint used for lpn_result_concentration, on the same screen.
// Tom approved a synonym on 2026-09-06. **HIS FIRST WORDING WAS 'Relative rate of diffusion' and it
// is NOT what shipped**: that is diffusivity, and this key is viscosity. He was given a friction
// entry that quoted a translator's mistaken description of the key without anyone checking it
// against this file -- so the note below says what the number IS and what it is NOT, because two
// separate readers have now reached for a transport coefficient on a fluid property.
$ec_lang['lpn_settings_trials']='Idadi ya juu ya marudio';
$ec_lang['lpn_settings_trials_tip']='Idadi ya juu ya majaribio kabla kitatuzi hakijasimama kwenye mtandao usiofikia suluhisho.';
// **THE REST OF EPANET'S HYDRAULIC OPTIONS GET A ROW EACH** (Tom, 2026-08-29: *"every setting from
// EPANET must be added and implemented unless research says otherwise"*). Written in OUR words and
// not EPANET's -- there is no "Unbalanced" or "DampLimit" on the page, because a name only a person
// who already reads .inp files can parse teaches nobody anything.
//
// **EACH TIP SAYS WHICH SOLVER READS THE BOX, AND THAT IS THE LOAD-BEARING SENTENCE.** These five
// act inside EPANET's iteration and the built-in solver has no equivalent term, so a user who does
// not know which engine is answering cannot tell a control that did nothing from a setting that had
// no effect. Saying it in the tip is cheaper than a second Settings section, and honest.
$ec_lang['lpn_settings_unbalanced']='Ikiwa halijapata suluhisho';
$ec_lang['lpn_settings_unbalanced_tip']='Kitendo kwa mtandao ambao umemaliza majaribio yake na bado haujafikia suluhisho. Kuruhusu majaribio ya ziada mara nyingi hufikia suluhisho. Kusimama huripoti jaribio la mwisho jinsi lilivyo, ambalo si suluhisho.';
$ec_lang['lpn_settings_unbalanced_continue']='Ruhusu marudio ya ziada';
$ec_lang['lpn_settings_unbalanced_stop']='Simama na uripoti jaribio la mwisho';
$ec_lang['lpn_settings_unbalanced_trials']='Marudio ya ziada kabla ya kuripoti';
$ec_lang['lpn_settings_unbalanced_trials_tip']='Idadi ya majaribio zaidi yanayoruhusiwa baada ya kiwango cha juu cha hapo juu kuisha, kabla jaribio la mwisho kuripotiwa.';
$ec_lang['lpn_settings_head_error']='Kikomo cha hitilafu ya kimo';
$ec_lang['lpn_settings_head_error_tip']='Jaribio la ziada ambalo kitatuzi lazima lipite kabla ya kusimama: hitilafu kubwa zaidi ya kimo iliyobaki kwenye bomba lolote moja. Sifuri inamaanisha usitumie jaribio hili. Kisanduku hiki kinasomwa na kitatuzi cha EPANET pekee.';
$ec_lang['lpn_settings_flow_change']='Kikomo cha mabadiliko ya mtiririko';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_flow_change_tip']='Jaribio la ziada ambalo kitatuzi lazima lipite kabla ya kusimama: mabadiliko makubwa zaidi ya mtiririko wa bomba lolote moja kutoka jaribio moja hadi lingine. Sifuri inamaanisha usitumie jaribio hili. Kisanduku hiki kinasomwa na kitatuzi cha EPANET pekee.';
$ec_lang['lpn_settings_damp_limit']='Ukandamizaji huanza kwa';
$ec_lang['lpn_settings_damp_limit_tip']='Usahihi ambao kitatuzi huanza kuchukua hatua ndogo zaidi, jambo linaloweza kusaidia mtandao unaotikisika kupata suluhisho. Sifuri inamaanisha kitatuzi hakiwahi kukandamiza. Kisanduku hiki kinasomwa na kitatuzi cha EPANET pekee.';
$ec_lang['lpn_settings_option_unset']='Haijatajwa';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_demand_multiplier_tip']='Kigawo kimoja kinachotumika kwa mahitaji yote katika mtandao mara moja. Kila senario inaweza kuwa na thamani tofauti, hivyo siku ya wastani, siku ya juu kabisa, au saa ya kilele zinaweza kuundwa kwa kubadilisha mpangilio huu pekee.';
$ec_lang['lpn_settings_engine_native']='Tumia kitatuzi kilichojengwa ndani inapowezekana';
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
$ec_lang['lpn_settings_engine_native_tip']='Chagua hii ili kutumia kitatuzi kilichojengwa ndani. Vinginevyo, kitatuzi cha EPANET cha EPA ya Marekani hutumika. Kitatuzi kilichojengwa ndani huendesha kila mtandao unaojengwa na ukurasa, ikiwemo uigaji wa kipindi kirefu cha muda na uchambuzi wa EPANET-MSX, na upau wa hali hueleza kitatuzi kipi kilitumika. Ingizo ambalo EPANET halikubali halikubaliwi pia na kitatuzi kilichojengwa ndani, na upau wa hali huliripoti. Mara ya kwanza kitatuzi cha EPANET kinapotumika, takriban KB 650 hupakuliwa kisha kuhifadhiwa kwenye kifaa hiki.';
$ec_lang['lpn_engine_loading']='Inapakia kitatuzi cha EPANET…';
$ec_lang['lpn_engine_failed']='Imeshindwa kupakia kitatuzi cha EPANET. Inaonyesha kitatuzi cha ndani badala yake.';
$ec_lang['lpn_engine_failed_why']='{reason} Inaonyesha kitatuzi kilichojengwa ndani badala yake.';
// Said out loud, never silently: the user picked the built-in solver and this network was sent to
// the EPANET solver anyway, because it holds a valve the built-in solver does not calculate. The
// setting is not changed, so removing the valve puts the page straight back on the chosen engine.
$ec_lang['lpn_unit_unknown']='Mchoro huu unataja kitengo ambacho ukurasa huu hauwezi kutumia: {unit}. Thamani zote zimehifadhiwa na kuonyeshwa kama zilivyoingizwa, na hakuna kilichobadilishwa. Hakuna kinachoweza kukokotolewa hadi kitengo kiungwe mkono, kwa sababu kigezo chake cha ubadilishaji hakijulikani.';
$ec_lang['lpn_engine_manning_note']='Kumbuka: kwa usuguo wa Manning, EPANET hurundisha kigezo katika mlingano wa Manning, hivyo upotevu wa kimo ni chini kwa takriban asilimia 0.6 kuliko fomu kamili.';
// ---- EPANET said no (ROADMAP Task 471) -------------------------------------------------------
// Three sentences for three different facts, on the model of lpn_unit_unknown: what would not
// happen, what the solver itself objected to, and where the numbers on screen actually came from.
// A user told only the first goes looking for a broken pipe; a user told none of them -- which is
// what shipped until now -- reads our own solver's answer as EPANET's.
$ec_lang['lpn_engine_refused']='Kitatuzi cha EPANET kilikataa mtandao huu, hivyo uendeshaji haukuanza.';
// {message} is EPANET's own text and is NOT translated: it names what the solver choked on, which
// is the only part a user can act on, and nothing of ours could reconstruct it.
$ec_lang['lpn_engine_refused_why']='Ujumbe wa kitatuzi cha EPANET: {message}';
$ec_lang['lpn_engine_refused_fallback']='Namba zilizo kwenye skrini zilitoka kwenye kitatuzi cha ndani badala yake.';
// A run EPANET started and could not finish, for example when a tank empties and the junctions it
// fed have no other source (Error 110). {time} is the run time it stopped at, H:MM.
$ec_lang['lpn_time_run_stopped']='Uendeshaji wa EPANET ulishindwa saa {time}, kwa hiyo hauna matokeo. Ripoti ya Kitatuzi (uendeshaji) inaeleza sababu.';
$ec_lang['lpn_time_stat_stopped']='{statistic} haionyeshwi: uendeshaji ulisimama kabla ya mwisho wa kipindi.';
$ec_lang['lpn_time_stopped_no_quality']='Hakuna matokeo ya ubora wa maji yaliyokokotolewa, kwa sababu uchambuzi wa ubora huanza baada ya uendeshaji wa haidroliki kuisha.';
$ec_lang['lpn_energy_stopped']='Uendeshaji wa EPANET ulisimama kabla ya mwisho wa kipindi, kwa hiyo hakuna matokeo ya nishati ya pampu yaliyokokotolewa.';
$ec_lang['lpn_time_run_stopped_kept']='Uendeshaji wa EPANET ulisimama saa {time}. Matokeo yanaonyeshwa hadi {solved}, kipindi cha mwisho ilichotatua, na hakuna yanayoonyeshwa baada yake. Ripoti ya Kitatuzi (uendeshaji) inaeleza sababu.';
// Why a stopped run stopped, read from EPANET's own run report (R-402). {link} is the link EPANET
// had just closed, {tank} the tank at one end of it, {nodes} the ids of the nodes EPANET then could
// not solve for, comma-separated. Follows lpn_time_run_stopped or lpn_time_run_stopped_kept.
$ec_lang['lpn_time_run_cut_off']='EPANET ilikuwa imefunga {link} kisha haikuweza kutatua {nodes}.';
$ec_lang['lpn_time_run_cut_off_full']='Tanki {tank} lilikuwa limejaa, kwa hiyo EPANET ilifunga {link} ili kuzuia maji kuingia ndani yake, kisha haikuweza kutatua {nodes}. Hili linaweza kutokea tanki lililojaa lisipokuwa na maji yanayotoka, kama kila mahitaji yakiwa sifuri. Mahitaji juu kidogo ya sifuri, au kiwango cha tanki chini kidogo ya kiwango chake cha juu, huliepusha.';
$ec_lang['lpn_time_run_cut_off_empty']='Tanki {tank} lilikuwa tupu, kwa hiyo EPANET ilifunga {link} ili kuzuia lisipungue zaidi, kisha haikuweza kutatua {nodes}.';
// The run's own version of that last sentence: a period run has a moment and a tank level to name,
// and a one-moment solve does not, which is where the shared label stops.
$ec_lang['lpn_time_run_fell_back']='Namba zilizo kwenye skrini zilitoka kwenye kitatuzi kilichojengwa ndani badala yake. Hutatua wakati mmoja kwa wakati, hivyo huu ni mtandao katika {time} pekee, huku kila tanki likiwa kwenye kiwango chake cha mwanzo.';
// ---- controls we could not use (ROADMAP Task 466) ---------------------------------------------
// A control naming an element that is no longer drawn has to be left out -- EPANET rejects the
// whole network over one of them -- and {ids} names which, because "a control was ignored" with
// nothing to point at leaves the user reading every sentence they ever wrote.
// Edited by TGH 2026-09-07
$ec_lang['lpn_control_dangling_note']='Vidhibiti hivi vinataja kipengele ambacho hakimo tena kwenye mradi huu, hivyo viliachwa nje: {ids}';
$ec_lang['lpn_control_unreadable_note']='Vidhibiti hivi havikuweza kusomwa, hivyo viliachwa nje: {ids}';
$ec_lang['lpn_control_inactive_note']='Vidhibiti hivi hurejelea kipengele ambacho hakifanyi kazi katika senario hii, kwa hiyo hupuuzwa katika uendeshaji wake: {ids}';
$ec_lang['lpn_rule_inactive_note']='Kanuni hizi hurejelea kipengele ambacho hakifanyi kazi katika senario hii, kwa hiyo hupuuzwa katika uendeshaji wake: {ids}';
$ec_lang['lpn_rule_dangling_note']='Kanuni hizi zinarejelea kipengele ambacho hakipo tena kwenye mradi huu, hivyo zilipuuzwa katika uendeshaji huu: {ids}';
$ec_lang['lpn_rule_unreadable_note']='Kanuni hizi hazikuweza kusomwa, hivyo zilipuuzwa katika uendeshaji huu: {ids}';
$ec_lang['lpn_settings_text_size']='Ukubwa wa maandishi (pikseli)';
// Symbols (node circles, pipe width, flow arrows, vertex handles) are sized as a MULTIPLE of the
// text size rather than in their own units (Tom, 2026-07-30), so one number changes how big
// everything on the map is and symbols follow the text into map-vs-screen units automatically.
$ec_lang['lpn_settings_symbol_size']='Ukubwa wa alama (pikseli)';
$ec_lang['lpn_settings_link_width']='Upana wa mstari wa kiungo (pikseli)';
// Task 549: turning the flow arrows off. "Flow direction" is the profession's own phrase and
// EPANET's own display option, so it is named rather than explained; the tip carries the two things
// the label cannot say, which are that the arrows only appear once there are results and that the
// setting travels with the project.
$ec_lang['lpn_settings_show_arrows']='Mishale ya mwelekeo wa mtiririko';
$ec_lang['lpn_settings_show_arrows_tip']='Chora mshale kwenye kila bomba unaoonyesha upande ambao maji yanatiririka. Mishale huonekana baada ya uendeshaji, na kuizima hakubadilishi matokeo.';
$ec_lang['lpn_settings_align_labels']='Lainisha lebo za viungo kando ya mstari wa kiungo';
$ec_lang['lpn_settings_readability_bias']='Geuza lebo chini juu ikiwa imeinama zaidi ya nyuzi hizi kushoto ya wima';
$ec_lang['lpn_settings_readability_bias_tip']='Geuza lebo ili ibaki sawa juu wakati imeinama zaidi ya nyuzi hizi kushoto ya wima.';
$ec_lang['lpn_settings_mask_labels']='Mandharinyuma imara nyuma ya lebo';
$ec_lang['lpn_settings_text_halo']='Upana wa ukingo wa maandishi (asilimia ya ukubwa wa maandishi)';
$ec_lang['lpn_settings_text_halo_tip']='Upana wa mstari imara wa nje nyuma ya maandishi ya ramani, kama asilimia ya ukubwa wa maandishi. Hutumika wakati Mandharinyuma imara nyuma ya lebo imewashwa.';
// Task 408: dragging a label away from its node draws a leader line, and this pulls that line onto
// a round angle when the drag comes close to one. The values are numbers and the degree sign, which
// need no translation; "Off" borrows lpn_settings_legend_off, the same word for the same idea.
// **NOT "snap to grid"** -- nothing here snaps to a grid of positions, and a reader who has used a
// drawing program would expect exactly that from those words.
$ec_lang['lpn_settings_leader_snap']='Bandika mistari inayounganisha lebo kwenye pembe zilizowekwa';
// Edited by TGH 2026-09-07
// **THE LABELING THRESHOLD** (Tasks 669 and 705). The row's name is Tom's own wording from the
// Task 705 restorations. Its capture button reuses lpn_settings_label_use_view, the customer
// row's key, because it is the same button doing the same thing. The placeholder is the only place
// on screen that says what a blank box means. The length unit is shown beside the box at run time.
$ec_lang['lpn_settings_label_max_width']='Onyesha lebo ukiwa umekuza hadi upana huu wa ramani au chini yake';
// **NO LONGER SAYS ANYTHING ABOUT SYMBOL SIZE** (Task 705, Tom, 2026-09-22: *"I'd prefer not to have
// two rules"*, removing the "piggyback" where a blank box here also decided where symbols stopped
// growing). That rule now lives entirely in lpn_settings_symbol_cap_tip below.
// **0 IS NEVER, IN THE CUSTOMER TIP'S OWN WORDING** (2026-09-23, replacing "Thematic map
// (colors only)"). See lpn_labels_customer_width_tip above for the pattern this follows.
// **LAST SENTENCE REMOVED** (Tom, 2026-09-23 (c): "similar to the all labels tip, but with the
// last sentence removed since it's misleading") -- "Text you placed yourself stays, and your label
// choices are kept either way" implied this row decides what survives, which it does not.
$ec_lang['lpn_settings_label_max_width_tip']='Lebo huchorwa tu wakati mwonekano wa ramani una upana huu au mwembamba zaidi. Acha kisanduku wazi ili kuzichora katika kila kiwango cha kukuza. Andika 0 ili usichore lebo kamwe, katika kiwango chochote cha kukuza.';
// **"ALWAYS SHOW", NOT "ALWAYS SHOW LABELS"** (Tom, 2026-09-23 (a)) -- shared as the placeholder
// for both the all-labels row above and the customer row (lpn_labels_customer_width_tip's row),
// so a word this generic does not need "labels" or "customer labels" to say what a blank box means.
$ec_lang['lpn_settings_label_always']='Onyesha daima';
// **THE ONE MAXIMUM-SYMBOL-SIZE RULE** (Task 705, his own wording, 2026-09-22: *"Prevent nodes from
// scaling larger than __ times the length of the __ percentile pipe"*). Split across three keys
// because the row holds two number boxes; the row label is the leading fragment, `_mid` sits
// between the boxes and `_post` follows the second one (which is shown as a percentage, so "20"
// reads as "20% percentile pipe").
$ec_lang['lpn_settings_symbol_cap_sentence']='Zuia vifundo visipime kubwa zaidi ya {n} mara urefu wa {p} bomba la asilimia';
$ec_lang['lpn_settings_symbol_cap_tip']='Miunganiko huacha kudumisha ukubwa wake wa skrini pale kipenyo chake cha ramani kingefikia mara hii nyingi ya urefu wa bomba katika asilimia hii ya urefu wa mabomba yote katika mtandao. Kupita hatua hiyo kwenye ramani, miunganiko, mabomba, na alama nyingine hupungua kwenye skrini unapopunguza kukuza. Hifadhi za maji na matanki ni vighairi na hudumisha ukubwa wake wa skrini katika kila kiwango cha kukuza.';
// Fading the symbols (not the labels) is a LAYOUT aid: it lets a backdrop aerial or plan show
// through the network while you place nodes on top of it (Tom, 2026-07-30).
$ec_lang['lpn_settings_symbol_opacity']='Uzito wa alama (0 hadi 1)';
// The counterpart control: fade the backdrop image so a busy or dark one stops swallowing the
// network drawn over it (Tom, 2026-07-30).
$ec_lang['lpn_settings_backdrop_opacity']='Uzito wa picha ya nyuma (0 hadi 1)';
// Task 617: a display-time filter on the street or satellite tiles only; the drawing and the credit are untouched.
$ec_lang['lpn_settings_basemap_style']='Mtindo wa ramani ya msingi';
$ec_lang['lpn_basemap_style_normal']='Kawaida';
$ec_lang['lpn_basemap_style_muted']='Tulivu';
$ec_lang['lpn_basemap_style_faded']='Iliyofifia';
$ec_lang['lpn_basemap_style_grayscale']='Kijivu';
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
$ec_lang['lpn_settings_legend_position']='Nafasi ya ufunguo wa lebo';
// ROADMAP Task 529. Tom, 2026-08-25, after a phone session: *"one of the legend placement options
// must be 'Off'... Especially the labels legend. With all the control we have given the user, the
// legend is of less value now compared to when we were distinguishing coloured numbers."*
// It sits in the placement dropdown, not beside it as a checkbox, because where the box goes and
// whether it goes anywhere are one decision.
$ec_lang['lpn_settings_legend_off']='Hakuna';
// Split from `lpn_settings_legend_off` 2026-09-02 (Task 573 Wave 0). One key served a legend
// POSITION list and a leader-snap ANGLE list; English 'Off' covers both and Spanish does not
// (Ninguno for a position, Desactivado for a switch), so one of the two selects was going to be
// wrong in most of the 26.
$ec_lang['lpn_settings_snap_off']='Imezimwa';
$ec_lang['lpn_settings_legend_top_left']='Juu kushoto';
$ec_lang['lpn_settings_legend_top_right']='Juu kulia';
$ec_lang['lpn_settings_legend_middle_left']='Katikati kushoto';
$ec_lang['lpn_settings_legend_middle_right']='Katikati kulia';
$ec_lang['lpn_settings_legend_bottom_left']='Chini kushoto';
$ec_lang['lpn_settings_legend_bottom_right']='Chini kulia';
$ec_lang['lpn_settings_color_node_field']='Rangi ya kifundo';
$ec_lang['lpn_settings_color_link_field']='Rangi ya bomba';
$ec_lang['lpn_settings_color_ramp']='Mpangilio wa rangi';
$ec_lang['lpn_settings_color_credits']='Shukrani';
$ec_lang['lpn_color_ramp_epanet']='Bluu hadi nyekundu (EPANET)';
$ec_lang['lpn_color_ramp_viridis']='Zambarau hadi njano (rahisi zaidi kutofautisha rangi moja na nyingine)';
$ec_lang['lpn_color_ramp_gray']='Kijivu hafifu hadi kijivu kiza';
$ec_lang['lpn_settings_color_reverse']='Geuza mpangilio wa rangi';
$ec_lang['lpn_color_none']='Hakuna rangi';
$ec_lang['lpn_settings_color_key_position']='Nafasi ya ufunguo wa rangi';
$ec_lang['lpn_settings_color_breaks']='Mipaka ya bendi za rangi';
$ec_lang['lpn_settings_color_equal_intervals']='Vipindi sawa';
$ec_lang['lpn_settings_color_equal_counts']='Idadi sawa';
$ec_lang['lpn_settings_color_no_values']='Hakuna thamani za kutumia bado. Tatua mtandao kwanza.';
$ec_lang['lpn_confirm_restore_defaults']='Rejesha mipangilio yote (viambishi awali vya kitambulisho, thamani za kuanzia, mipangilio ya kitatuzi, mwonekano wa ramani, nafasi ya ufunguo wa ramani, na lebo zinazoonekana) kwenye thamani zake za asili? Mtandao haubadiliki. Mipangilio ni ya mradi ulio wazi, kwa hiyo miradi mingine haiathiriwi.';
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
$ec_lang['lpn_settings_wipe_btn']='Anza upya';
$ec_lang['lpn_confirm_wipe']='Anza upya, na ufute KILA KITU kilichohifadhiwa kwa ukurasa huu: kila mradi, kila picha ya nyuma, mipangilio yote, na chaguo lako la vitengo? Ukurasa utapakiwa upya kama vile mtembeleaji mpya kabisa angeuona. Hili haliwezi kutenguliwa.';

// Share this calculation (ROADMAP Task 228). template_share_link and template_share_copied were
// RETIRED in Task 438 Wave 0: the duplicate control under the Printable Title is gone, the
// navbar's calc_copy_link is the only way to copy a link, and two labels for one behaviour would
// have invited 26 translators to invent a distinction the code does not have. This one survives
// because lib/Menus.lib.php still reads it for the manual-copy box.
$ec_lang['template_share_manual']='Nakili kiungo hiki:';

// Extended-period simulation: the clock, the run, and the control that steps through it
// (ROADMAP Task 248 and its 248.01 child). The seven settings keep EPANET's own names, because a
// reader who has used EPANET recognises them and a reader who has not is no worse off for a plain
// two-word phrase. Times are written the way EPANET writes them, so the tip has to say that a
// plain number means hours.
$ec_lang['lpn_time_menu']='Muda';
// lpn_time_menu_tip was DELETED on 2026-09-08 (Tom: "Time menu tip: Delete."). It named the bottom
// pane's Time tab, that tab is gone, and it had been supplied to pageConfig and read by nothing
// since. Removed from all 27 language files and from the pageConfig supply in the same pass.
$ec_lang['lpn_time_duration']='Muda wote wa kuendesha';
$ec_lang['lpn_time_hyd_step']='Hatua ya muda ya kihaidroliki';
$ec_lang['lpn_time_pattern_step']='Hatua ya muda ya muundo';
$ec_lang['lpn_time_pattern_start']='Muda wa kuanzia wa muundo';
$ec_lang['lpn_time_report_step']='Hatua ya muda ya taarifa';
$ec_lang['lpn_time_report_start']='Muda wa kuanzia wa taarifa';
$ec_lang['lpn_time_clock_start']='Saa mwanzoni';
$ec_lang['lpn_time_statistic']='Takwimu';
$ec_lang['lpn_time_stat_none']='Hakuna';
$ec_lang['lpn_time_stat_averaged']='Wastani';
$ec_lang['lpn_time_stat_minimum']='Chini';
$ec_lang['lpn_time_stat_maximum']='Juu';
$ec_lang['lpn_time_stat_range']='Wigo';
$ec_lang['lpn_time_clock_day']='Siku {day}, {clock}';
$ec_lang['lpn_time_format_tip']='Andika muda kama saa na dakika, kwa mfano 2:30. Namba peke yake inamaanisha saa, hivyo 8 ni saa nane. Nusu saa ni 0:30.';
$ec_lang['lpn_time_running']='Inaendesha uigaji wa kipindi kirefu cha muda.';
// lpn_time_no_engine says "connect to the internet", which is true only offline. For the other causes
// of a failed extended period run the same note ends in {reason}, one of the three sentences below.
$ec_lang['lpn_time_engine_fetch_failed']='Upakuaji wa kitatuzi cha EPANET umeshindwa. Pakia upya ukurasa ili kujaribu tena; ngome ya moto, seva mbadala, au kiongezi cha kivinjari kinaweza kuuzuia.';
$ec_lang['lpn_time_engine_start_failed']='Kivinjari kimekataa kuanzisha kitatuzi cha EPANET. WebAssembly inaweza kuwa imezimwa na mpangilio wa usalama au kiongezi.';
$ec_lang['lpn_time_engine_run_failed']='Uendeshaji wa EPANET umeshindwa. Hiyo ni hitilafu katika ukurasa huu; tumia kiungo cha {wrong} kuiripoti.';
$ec_lang['lpn_time_slider']='Muda';
$ec_lang['lpn_time_no_period']='Mradi huu hauna uigaji wa kipindi kirefu cha muda uliowekwa, hivyo kuna wakati mmoja tu wa kuonyesha. Weka Muda wote wa kuendesha chini ya Mipangilio, Ukokotoaji, Muda ili kuendesha uigaji wa kipindi kirefu cha muda.';
$ec_lang['lpn_time_first']='Nenda mwanzoni';
$ec_lang['lpn_time_prev']='Rudi hatua moja';
$ec_lang['lpn_time_play']='Cheza';
$ec_lang['lpn_time_play_tip']='Cheza mchoro hai';
$ec_lang['lpn_time_pause_tip']='Simamisha mchoro hai';
$ec_lang['lpn_time_pause']='Simamisha';
$ec_lang['lpn_time_next']='Songa hatua moja';
$ec_lang['lpn_time_last']='Nenda mwishoni';
$ec_lang['lpn_time_tank']='Tanki';
$ec_lang['lpn_time_level']='Kiwango cha maji';
$ec_lang['lpn_time_run']='Kokotoa';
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
$ec_lang['lpn_time_run_done']='Uendeshaji umekamilika. Nyakati za taarifa: {frames}. Muda uliochukua: sekunde {secs}.';
$ec_lang['lpn_time_runbox_hide']='Usionyeshe kisanduku hiki tena';
$ec_lang['lpn_settings_runbox']='Onyesha kisanduku cha maendeleo ya usuluhishaji';
$ec_lang['lpn_settings_runbox_tip']='Kisanduku kinachoripoti maendeleo na matokeo ya uendeshaji. Kikizimwa, uendeshaji uliokamilika hutoa ujumbe huo huo kwenye mstari wa hali kwa sekunde chache badala yake. Huu ni mpangilio wa kivinjari hiki, si wa mradi.';
$ec_lang['lpn_time_run_failed']='Uendeshaji haukukamilika, hivyo hakuna matokeo kwa nyakati za baadaye.';
$ec_lang['lpn_time_run_report']='Uendeshaji: ripoti';
$ec_lang['lpn_time_run_report_copied']='Imenakiliwa';
$ec_lang['lpn_time_run_report_tip']='Ripoti ambayo EPANET iliandika kwa uendeshaji wa mwisho, neno kwa neno: kama ilifikia suluhisho, na maonyo yoyote. Maandishi yanatolewa na kitatuzi cha EPANET, si na ukurasa huu.';

$ec_lang['lpn_time_speed']='Kasi';
$ec_lang['lpn_time_speed_tip']='Ni kwa kasi gani uendeshaji unachezwa tena.';

// ---- The Settings box (ROADMAP Task 441) ----------------------------------------------------
// One box for everything that belongs to the whole project: Labels, Settings, Time and Coloring,
// with an index down the left and a search across the top. The section titles are not new keys --
// each borrows the name it already had (lpn_tool_labels, lpn_tool_settings, lpn_time_menu,
// lpn_settings_colors), so the box cannot drift from the doors that open it.
$ec_lang['lpn_settings_search']='Tafuta mipangilio';
// **AND-OF-WORDS, STATED AS SUCH** (Tom, 2026-09-23 (g): "can Settings filter work as an AND word
// search? I think it currently works as an entire string search."). It did -- filterSetboxContainer()
// tested the whole typed string as one substring. It now splits on whitespace and requires every
// word somewhere in a row's own searchable text (setboxUnitText()'s name+tip+aria-label+placeholder
// join), so "zoom label" finds a row without either word next to the other. His own sentence is the
// tip, verbatim.
$ec_lang['lpn_settings_search_tip']='Andika neno moja au maneno kadhaa ili kuona mipangilio inayoyataja yote.';
$ec_lang['lpn_settings_no_match']='Hakuna mpangilio unaotaja neno hilo.';
// The grab strip between the two panes (ROADMAP Task 576). An aria-label, so it is a NAME rather
// than an instruction: what the control adjusts, not how to operate it.
$ec_lang['lpn_setbox_divider']='Upana wa orodha ya sehemu ya Mipangilio';
$ec_lang['lpn_rpane_empty']='Hakuna kilichowekwa hapa bado. Kila kinachohusu mradi mzima kiko kwenye Mipangilio.';
$ec_lang['lpn_time_settings_open']='Mipangilio ya muda';

// ---- The Settings box's four categories (ROADMAP Task 441, restructured) ---------------------
// Tom, 2026-08-18, using the box for the first time: the four sections it opened with were the
// four panels it had absorbed, which is a history rather than a structure. These are his own
// groupings. THERE IS NO SECTION CALLED "SETTINGS": the box is Settings, so nothing inside it
// repeats the word.
// "Symbology" is the standard word -- QGIS, ArcGIS and Bentley all use it -- and covers both the
// colour a value is drawn in and the label printed beside it.
// "Hydraulics" is EPANET's own name for the friction-method/accuracy/engine group, which also
// leaves room for its siblings (Quality, Reactions) as they arrive.
$ec_lang['lpn_settings_sec_symbology']='Taswira';
$ec_lang['lpn_settings_sec_assets']='Vipengele';
$ec_lang['lpn_settings_sec_calculation']='Ukokotoaji';
// ROADMAP Task 247. A customer label's CONTENT is the node rows above it (Tom: "Customer labels
// would follow Node styles"), so this section has one control and no checkboxes: how close the
// view has to be before a service is worth lettering.
$ec_lang['lpn_settings_sym_customer']='Mteja';
$ec_lang['lpn_labels_customer_note']='Lebo ya mteja huonyesha thamani zilizochaguliwa hapa. Huchorwa kwa ukubwa wa maandishi ule ule kama kila lebo nyingine kwenye ramani.';
// **THE ROW NAME IS lpn_settings_label_max_width NOW, NOT A KEY OF ITS OWN** (Tom, 2026-09-23:
// "Make the Customer labels and All labels zoom limits settings interfaces identical... Both to
// say 'Show labels when zoomed to this map width or less'"). KEY DELETED: lpn_labels_customer_width
// -- nothing renders it and nothing checks it; it was untranslated in every other language, so
// deleting it costs no translation. The tip stays its own key, since its WORDS differ from the
// all-labels tip (this row's own gate, plus the (e) qualifier that the all-labels limit wins).
$ec_lang['lpn_labels_customer_width_tip']='Lebo za wateja huchorwa tu wakati mwonekano wa ramani una upana huu au mwembamba zaidi. Acha kisanduku wazi ili kuzichora katika kila kiwango cha kukuza. Andika 0 ili usiwahi kuchora lebo ya mteja, katika kiwango chochote cha kukuza. Hii haina athari ikiwa ni kubwa kuliko mpangilio unaofanana wa lebo zote.';
// ROADMAP Task 247. The capture button beside the width above (Tom, 2026-09-19: "Widest view: Add a
// 'Use current view' button like the other one we restored in a different branch."). The SAME key
// name and the same words as that control, deliberately: it is one idea and a reader who has met it
// once must not have to learn a second wording for it.
$ec_lang['lpn_settings_label_use_view']='Tumia mwoneko wa sasa';
$ec_lang['lpn_settings_page']='Ukurasa';
$ec_lang['lpn_saved_project']='Imehifadhiwa na mradi';
$ec_lang['lpn_saved_browser']='Imehifadhiwa kwenye kivinjari hiki';
$ec_lang['lpn_saved_session']='Haijahifadhiwa';
$ec_lang['lpn_settings_hydraulics']='Haidroliki';
$ec_lang['lpn_settings_quality']='Ubora wa maji';
$ec_lang['lpn_settings_quality_track']='Kigezo cha ubora';
// Edited by TGH 2026-09-07
$ec_lang['lpn_settings_quality_track_tip']='Chagua kile ambacho uendeshaji unapaswa kufuatilia kupitia mabomba: muda ambao maji yamekuwa ndani ya mfumo, yalikotoka, au kemikali inayoitikia inaposafiri. Kemikali pekee ndiyo inayohitaji viwango vya mwitikio.';
$ec_lang['lpn_settings_quality_source']='Kifundo cha ufuatiliaji';
$ec_lang['lpn_settings_quality_source_tip']='Kifundo ambacho maji yake yanafuatiliwa. Kila kifundo kingine kisha huonyesha mgao wa maji yake yaliyotoka kwenye kifundo hicho.';
$ec_lang['lpn_quality_none']='Hakuna';
$ec_lang['lpn_quality_trace']='Ufuatiliaji wa chanzo';
$ec_lang['lpn_quality_chemical']='Kemikali inayoitikia';
$ec_lang['lpn_quality_needs_run']='Ubora wa maji hubebwa kupitia mabomba huku maji yakisafiri, hivyo unahitaji uigaji wa kipindi kirefu cha muda: injini ya EPANET na muda wote wa kuendesha. Weka Muda wote wa kuendesha chini ya Muda, kisha bonyeza kitufe cha Kokotoa.';
// **THE CHEMICAL / REACTION MODE** (ROADMAP Task 566, dev/water-quality.md). EPANET's own words
// throughout: bulk and wall reaction coefficient, initial quality, concentration. The unit of a
// concentration is TEXT the document states beside the chemical name and is never converted, which
// is why there is no unit family and no unit key here.
// R-323: "Our interface is very clear that these don't matter to the calculations. But
// explanation aside, our interface is arguably less friendly than EPANET because they have a
// dropdown for Mass Units ... and they don't 'require' the chemical name." Split into a name (this
// key) and a Mass units dropdown (lpn_quality_mass_units) below, matching EPANET's own Parameter
// and Mass Units fields; the name is optional, exactly as EPANET's own is.
$ec_lang['lpn_quality_chemical_name']='Kemikali na vipimo';
$ec_lang['lpn_quality_chemical_name_tip']='Kemikali inayofuatiliwa, kwa mfano Klorini. Iache wazi ili kutumia lebo chaguo-msingi ya EPANET, Chemical. Huonyeshwa kwenye ripoti, lakini haitumiki katika hesabu.';
$ec_lang['lpn_quality_mass_units']='Vitengo vya uzito';
$ec_lang['lpn_quality_mass_units_tip']='Sehemu ya vitengo ya ingizo la ubora wa maji, kutoka chaguo mbili za EPANET.';
$ec_lang['lpn_quality_unit_ug']='µg/L';
// R-322: "Quality tolerance: I don't see this in our interface. Is it missing?" "Relative
// diffusivity: I don't see this in our interface. Is it missing?" Both were carried in the file
// and handed to the engine with no box to read or change them from; EPANET's own names and its own
// defaults (0.01 and 1.0), shown only for a chemical, which is all either one means anything to.
$ec_lang['lpn_quality_tolerance']='Uvumilivu wa ubora';
$ec_lang['lpn_quality_tolerance_tip']='Tofauti ya mkusanyiko ambayo chini yake EPANET huchukulia vipande viwili vya maji vinavyopakana kama kimoja. Wazi hutumia chaguo-msingi la EPANET la 0.01.';
// R-323: "We could put it in Properties, Find, and Tables as '{chemical} concentration', and that
// would be very cool." One template, read by qualityLabel() everywhere a concentration is named.
$ec_lang['lpn_quality_named_concentration']='Mkusanyiko wa {chemical}';
// R-349, the link half of R-323: linkQualityLabel()'s named-chemical case. A whole template
// ("Average" is never glued to lpn_quality_named_concentration's own string at render time).
$ec_lang['lpn_quality_named_avg_concentration']='Wastani wa mkusanyiko wa {chemical}';
$ec_lang['lpn_quality_initial']='Ubora wa awali';
// Edited by TGH 2026-09-07
$ec_lang['lpn_quality_initial_tip']='Kiasi cha kemikali kwenye kifundo hiki uendeshaji unapoanza. Hifadhi ya maji huhifadhi thamani hii kwa uendeshaji wote, ndivyo kiasi kinachobaki kikitoka kwenye kiwanda cha kusafisha maji kinavyotajwa kwa kawaida. Wazi humaanisha 0.';
$ec_lang['lpn_result_concentration']='Mkusanyiko';
// Edited by TGH 2026-09-07
$ec_lang['lpn_result_concentration_tip']='Kiasi cha kemikali kinachobaki kwenye nukta hii baada ya usafirishaji na mwitikio. Vitengo ni vile vilivyoandikwa pamoja na jina la kemikali chini ya Mipangilio, Ukokotoaji, Ubora wa maji.';
// **THE BOOSTER DOSE AND THE TANK MIXING MODEL** (ROADMAP Task 579), EPANET's `[SOURCES]` and
// `[MIXING]`. EPANET's own words throughout, and its own four source types and four mixing models,
// because an engineer choosing between them is choosing between real pieces of equipment and real
// tank behaviour. A source strength has no unit family for the same reason an initial quality has
// none: it is written in the units named beside the chemical, and nobody converts it.
$ec_lang['lpn_source_type']='Aina ya chanzo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_type_tip']='Ni aina gani ya dozi kifundo hiki kinachoiweka kwenye maji yanayopita kupitia kwake. Mkusanyiko unachukulia maji yanayoingia kwenye mtandao hapa kama yanawasili kwa thamani ya Ubora wa chanzo. Kiongezaji cha wingi huongeza wingi wa kemikali kila dakika, bila kujali mtiririko ni kiasi gani. Kiongezaji cha kiwango kilichowekwa hupandisha mkusanyiko unaotoka kwenye kifundo hiki hadi thamani ya Ubora wa chanzo na si zaidi. Kiongezaji kinachoendana na mtiririko huongeza thamani ya Ubora wa chanzo kwa chochote kilichomo tayari ndani ya maji.';
// R-350: "Source type should default to none... it's ignored if Source Quality is blank." The
// disabled state's own word, shown only while the box beside it carries no quality.
$ec_lang['lpn_source_type_none']='Hakuna';
$ec_lang['lpn_source_type_concen']='Mkusanyiko';
$ec_lang['lpn_source_type_mass']='Kiongezaji cha wingi';
$ec_lang['lpn_source_type_setpoint']='Kiongezaji cha kiwango kilichowekwa';
$ec_lang['lpn_source_type_flowpaced']='Kiongezaji kinachoendana na mtiririko';
$ec_lang['lpn_source_quality']='Ubora wa chanzo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_source_quality_tip']='Nguvu ya dozi. Kwa kila aina isipokuwa kiongezaji cha wingi hii ni mkusanyiko, kwa vitengo vilivyotajwa kando ya kemikali chini ya Mipangilio, Ukokotoaji, Ubora wa maji; kwa kiongezaji cha wingi ni mtiririko wa wingi kwa dakika. Wazi humaanisha hakuna chanzo cha kemikali, sawa kiutendaji na 0.';
$ec_lang['lpn_source_pattern']='Muundo wa chanzo';
$ec_lang['lpn_source_pattern_tip']='Muundo wa muda unaozidisha dozi wakati wa uendeshaji, kwa chanzo kisicho na kiwango kimoja. Kutokuwepo muundo maana yake dozi ni ile ile kwa kila hatua.';
$ec_lang['lpn_mixing_model']='Mfumo wa uchanganyaji';
$ec_lang['lpn_mixing_model_tip']='Muundo wa jinsi maji yaliyopo tayari kwenye tanki hili yanavyochanganyika na maji yanayoingia. Uchanganyaji kamili huchanganya maji yote yanayoingia papo hapo na ujazo mzima wa tanki. Uchanganyaji wa vyumba viwili hujaza eneo la mlango kwanza kisha hupitisha ziada kwenye eneo kuu. Mtiririko wa bamba wa FIFO hutoa maji kwa mpangilio yalivyowasili. Mtiririko wa bamba wa LIFO huyapanga juu ya mengine, hivyo maji ya mwisho kuingia ndiyo ya kwanza kutoka. Chaguo hili huathiri umri wa maji na mabaki, si shinikizo wala mtiririko.';
$ec_lang['lpn_mixing_mixed']='Uchanganyaji kamili';
$ec_lang['lpn_mixing_2comp']='Uchanganyaji wa vyumba viwili';
$ec_lang['lpn_mixing_fifo']='Mtiririko wa FIFO';
$ec_lang['lpn_mixing_lifo']='Mtiririko wa LIFO';
$ec_lang['lpn_mixing_fraction']='Kiwango cha uchanganyaji';
// Edited by TGH 2026-09-07
$ec_lang['lpn_mixing_fraction_tip']='Sehemu ya ujazo wa tanki inayochukuliwa na eneo la mlango, kati ya 0 na 1. Uchanganyaji wa vyumba viwili pekee ndio unaotumia hii. Kiache tupu na tanki lote litakuwa eneo la mlango, ndicho EPANET inachodhania.';
$ec_lang['lpn_reaction_bulk']='Mgawo wa mwitikio wa wingi wa maji';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_bulk_tip']='Mwitikio ndani ya wingi wa maji (tazama Msaada wa EPANET), unaotumika kwa kila bomba na tanki lisilo na mgawo wake. Namba hasi huozesha kemikali na namba chanya huiongeza. Wazi humaanisha hakuna mwitikio wa wingi wa maji.';
$ec_lang['lpn_reaction_wall']='Mgawo wa mwitikio wa ukuta';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_wall_tip']='Mwitikio kwenye ukuta wa bomba, unaotumika kwa kila bomba lisilo na wake wenyewe. Namba hasi huozesha kemikali. Mwitikio ni wa mpangilio wa kwanza isipokuwa faili la EPANET lililoingizwa linataja mpangilio mwingine, hivyo mgawo ni urefu kwa siku, ulioandikwa kwa kipimo cha urefu cha mradi. Kisanduku tupu maana yake hakuna mwitikio wa ukuta.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_pipe_tip']='Bomba hili peke yake. Kiache tupu na bomba litatumia mgawo uliowekwa kwa mtandao mzima chini ya Mipangilio, Ubora wa maji.';
// The tank's own coefficient. EPANET's Tank properties call it exactly this, and the popup it
// stands in is a tank's, so the word "tank" would only be said twice.
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_tank_tip']='Mwitikio ndani ya maji yaliyohifadhiwa kwenye tanki hili, kama kiwango cha 1/siku. Namba hasi huozesha kemikali na namba chanya huiongeza. Maji hukaa kwenye tanki muda mrefu zaidi kuliko kwenye bomba lolote, hivyo mara nyingi hapa ndipo kiasi kinachobaki hupotea. Wazi humaanisha kutumia mgawo wa mwitikio wa wingi wa maji uliowekwa kwa mtandao mzima chini ya Mipangilio, Ukokotoaji, Ubora wa maji.';
// Three column headings, in tables whose tab already says what the parts are. Column width is king,
// so each drops the word "coefficient" that the popup label carries in full.
$ec_lang['lpn_reaction_bulk_short']='Mwitikio wa wingi wa maji';
$ec_lang['lpn_reaction_wall_short']='Mwitikio wa ukuta';
$ec_lang['lpn_reaction_tank_short']='Mwitikio';
// The two unit words the coefficient labels are built from. Translatable, because the abbreviation
// for a day is not the same word everywhere.
$ec_lang['lpn_reaction_per_day']='1/siku';
$ec_lang['lpn_reaction_day']='siku';
// **THE FIVE A FILE COULD STATE AND NOTHING COULD SHOW** (Task 593). Net2 and Net3 both state all
// five; they parsed, round-tripped and reached the engine all along, and only the reader was
// missing. **Each tip says what the number DOES to the coefficients rather than restating the
// label**, because every one of these changes what a coefficient MEANS rather than scaling it --
// which is the whole reason the roadmap called a bare row worse than no row.
$ec_lang['lpn_reaction_order_bulk']='Mpangilio wa mwitikio wa wingi wa maji';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_order_bulk_tip']='Kipeo ambacho mkusanyiko hukuzwa kwa ajili ya mwitikio ndani ya wingi wa maji. Namba yoyote halisi inaruhusiwa. 1 ni thamani chaguo-msingi na hutumika kwa uigaji mwingi wa kuozesha klorini. 0 hufanya kiwango kisitegemee kiasi cha kemikali kilichopo.';
$ec_lang['lpn_reaction_order_tank']='Mpangilio wa mwitikio wa tanki';
// **TANK REACTION ORDER EXISTS, AND THE TIP NOW SAYS WHERE** (Tom, 2026-09-07:
// "I am not finding that there is such a thing as tank reaction order. Please investigate."). It is
// EPANET's own `ORDER TANK` line in `[REACTIONS]`, and `EN_TANKORDER` in the toolkit; what it is
// missing is a box in EPANET's own interface, which is why looking for it there finds nothing. The
// tip carried a byte-identical copy of the BULK order tip until 2026-09-08, so it also never said
// what makes a tank order a separate number from a bulk one.
//
// The EPANET mention earns its place under the 2026-09-06 rule: a reader standing on this row who
// went looking for it in EPANET and did not find it is experiencing exactly that right now.
$ec_lang['lpn_reaction_order_tank_tip']='Kipeo ambacho mkusanyiko hukuzwa kwa mwitikio ndani ya maji yaliyohifadhiwa kwenye tanki, tofauti na mpangilio wa mwitikio wa wingi wa maji ili tanki liweze kuitikia kwa mpangilio tofauti na mabomba. Namba yoyote halisi inaruhusiwa, na 1 ni chaguo-msingi. EPANET huitaja kama ORDER TANK kwenye faili na haina ingizo lake kwenye kiolesura cha EPANET.';
$ec_lang['lpn_reaction_order_wall']='Mpangilio wa mwitikio wa ukuta';
// Edited by TGH 2026-09-07
// R-324: "Our Wall reaction order tip is wrong. We need to say '1 means that the wall reaction is
// dependent on the concentration in the bulk flow. 0 means it is not.'" His exact words.
$ec_lang['lpn_reaction_order_wall_tip']='1 inamaanisha mwitikio wa ukuta hutokea kulingana na mgawo (au migawo) uliotolewa. 0 inamaanisha hautokei. Hii ni swichi ya kuwasha na kuzima. Thamani chaguo-msingi ni 1.';
$ec_lang['lpn_reaction_order_zero']='0, mpangilio sifuri';
$ec_lang['lpn_reaction_order_first']='1, mpangilio wa kwanza';
// **EPANET'S OWN HELP SAYS "Limiting Concentration"** (Tom, 2026-09-08, having checked it:
// *"Purge 'potential' from this subject."*). Three translators independently rendered the old
// English as a concentration, against the words in front of them, which is what sent him to the
// help. `Limiting Potential` is still the KEYWORD in an EPANET file's [REACTIONS] section and is
// still written and read verbatim there; this is the label a person reads.
$ec_lang['lpn_reaction_limiting']='Kiwango cha kikomo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_limiting_tip']='Mkusanyiko ambao kemikali huelekea badala ya kuozea kwa sifuri au kukua bila mwisho. Mwitikio hupungua kasi kadiri maji yanavyokaribia kiwango hicho na kusimama hapo. Tumia vipimo vinavyolingana. Hakuna kikomo kikiwa tupu.';
$ec_lang['lpn_reaction_rough_corr']='Uhusiano wa usuguo';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_rough_corr_tip']='Kigezo kinachohusisha mgawo wa mwitikio wa ukuta na usuguo wa kila bomba, hivyo bomba lenye usuguo mkubwa zaidi huitikia kwa kasi zaidi. Kikiwekwa, mgawo wa ukuta hukokotolewa kwa kila bomba kutokana na usuguo wake, na mgawo mmoja wa ukuta ulio hapo juu haukutumika. Hakitumiki ikiwa wazi.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_reaction_note']='Ukurasa huu hautoi mgawo wowote wa mwitikio wake wenyewe. Hakuna kipimo cha kawaida cha kuupata, na thamani zilizochapishwa za uwandani kwa aina ile ile ya maji hutofautiana kwa mara kumi, hivyo namba ingetolewa hapa ingesomwa kama pendekezo. Ingiza uliyoipima wewe mwenyewe au unayoweza kuithibitisha, au acha visanduku tupu kwa kemikali isiyoitikia.';
// **PUMP ENERGY AND COST** (ROADMAP Task 566, dev/pump-energy.md). EPANET's own words: efficiency,
// price, demand charge, energy pattern. The one section of this page whose answer is money, so the
// wording has to be careful in two places: there is no default price and the note says why, and the
// currency is a LABEL the user types, never a unit this page converts.
$ec_lang['lpn_settings_energy']='Nishati';
// The Reports fly-out (Tom, 2026-09-04). The parent says "report" once, so no row under it has to;
// the BOX titles still name the objects themselves, which is why lpn_energy_title and
// lpn_time_run_report keep the word and lpn_energy_menu and lpn_reports_epanet do not.
$ec_lang['lpn_reports_menu']='Ripoti';
// Edited by TGH 2026-09-07
// Row label only (the box title is lpn_time_run_report). Tom, 2026-10-07: no row carries '(EPANET)';
// the tips say where a report comes from. Run is EPANET's verbatim report.
$ec_lang['lpn_reports_epanet']='Uendeshaji';
$ec_lang['lpn_energy_title']='Pampu: ripoti ya nishati';
$ec_lang['lpn_energy_menu']='Nishati ya pampu';
$ec_lang['lpn_energy_efficiency']='Ufanisi wa pampu (asilimia)';
$ec_lang['lpn_energy_efficiency_tip']='Ufanisi wa umeme hadi maji unaotumika kwa kila pampu isiyo na mkondo wa ufanisi. EPANET hutumia asilimia 75 wakati hakuna thamani iliyotajwa.';
$ec_lang['lpn_energy_price']='Bei ya nguvu';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_tip']='Gharama ya kilowati saa moja. Inatumika kwa kila pampu isiyo na bei yake. Wazi humaanisha 0.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_pump_price_tip']='Gharama ya kilowati saa moja kwenye pampu hii. Wazi humaanisha kutumia bei iliyowekwa kwa mtandao mzima chini ya Mipangilio, Nishati.';
$ec_lang['lpn_energy_price_pattern']='Muundo wa bei';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_pattern_tip']='Muundo unaozidisha bei kwenye kila hatua ya muundo, ndivyo kiwango cha nje-ya-kilele kinavyotajwa. Kiache tupu kwa bei moja kwa uendeshaji wote.';
$ec_lang['lpn_energy_demand_charge']='Ada ya kilele cha mahitaji';
$ec_lang['lpn_energy_demand_charge_tip']='Kwa kila kW, kwa mzigo wa kilele unaohitajika na pampu';
$ec_lang['lpn_energy_currency']='Sarafu';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_currency_tip']='Maandishi yanayochapishwa kando ya kila thamani ya gharama. Ni lebo tu; tumia sarafu moja kote.';
$ec_lang['lpn_energy_kwh']='kWh';
$ec_lang['lpn_energy_kw']='kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_price_note']='Ukurasa huu hautoi bei yoyote yake yenyewe. Gharama ya nguvu inategemea shirika la maji, nchi, saa na mwaka, hivyo namba ingetolewa hapa ingesomwa kama pendekezo. Ingiza bei kutoka kwenye kiwango chako mwenyewe cha malipo.';
$ec_lang['lpn_energy_needs_run']='Nishati ya pampu ni nguvu iliyokusanywa katika uendeshaji wote, hivyo inahitaji uigaji wa kipindi kirefu cha muda: injini ya EPANET na muda wote wa kuendesha. Weka Muda wote wa kuendesha chini ya Mipangilio, Ukokotoaji, Muda, bonyeza kitufe cha Kokotoa, kisha fungua Maji, Ripoti, Nishati ya pampu.';
$ec_lang['lpn_energy_no_pumps']='Mtandao huu hauna pampu, hivyo hakuna kinachotumia nguvu.';

// ---- The scenario comparison (the planning engineer's wish-list row 2) ------------------------
// One row per scenario, solved from a copy. The two column headings this borrows rather than
// re-keying are lpn_scenario_label and lpn_scenario_overrides, which already name the same two
// things in the scenario menu.
$ec_lang['lpn_scncmp_title']='Ulinganisho wa senario';
$ec_lang['lpn_scncmp_menu_tip']='Jedwali la senario lenye idadi ya thamani maalum, shinikizo la chini kabisa, na kasi ya juu kabisa ya kila moja, na jedwali la matokeo kwa kipengele linaloweza kunakiliwa kwenye lahajedwali';
$ec_lang['lpn_scncmp_running']='Inakokotoa kila senario…';
$ec_lang['lpn_scncmp_empty']='Hakuna kilichochorwa bado, hivyo hakuna cha kukokotoa.';
$ec_lang['lpn_scncmp_col_maxvelocity']='Kasi ya juu kabisa';
$ec_lang['lpn_scncmp_same']='Sawa katika kila senario';
$ec_lang['lpn_scncmp_period_note']='Senario ikiwa na muda wote wa uendeshaji, shinikizo lake la chini kabisa na kasi yake ya juu kabisa ni viwango vikali vya mtandao mzima, kwa wakati ulioonyeshwa.';
$ec_lang['lpn_scncmp_current']='(iliyofunguliwa sasa)';
$ec_lang['lpn_scncmp_note']='Kila senario inakokotolewa kutoka kwenye nakala ya mchoro. Hakuna kinachobadilisha mradi hapa, na senario unayofanyia kazi inaachwa jinsi ilivyokuwa.';
$ec_lang['lpn_energy_over']='Kwa uigaji wa kipindi kirefu cha muda wa {time}';
$ec_lang['lpn_energy_col_pump']='Pampu';
$ec_lang['lpn_energy_col_running']='% ya uendeshaji';
$ec_lang['lpn_energy_col_effic']='Ufanisi';
$ec_lang['lpn_energy_col_avg_kw']='Wastani kW';
// Edited by TGH 2026-09-07
$ec_lang['lpn_energy_col_avg_kw_tip']='Wastani wa nguvu iliyotumika wakati pampu hii ilikuwa ikifanya kazi. Haijapigwa wastani kwa vipindi vya kutofanya kazi, hivyo pampu iliyokaa bila kufanya kazi kwa muda mwingi wa uigaji wa kipindi kirefu cha muda bado inaripoti nguvu iliyoitumia ilipofanya kazi.';
$ec_lang['lpn_energy_col_peak_kw']='Kilele kW';
$ec_lang['lpn_energy_col_cost']='Gharama';
$ec_lang['lpn_energy_total_kwh']='Nishati iliyotumika';
$ec_lang['lpn_energy_total_energy_cost']='Gharama ya nishati';
$ec_lang['lpn_energy_peak_kw']='Matumizi ya kilele cha nguvu';
$ec_lang['lpn_energy_total_demand_charge']='Gharama ya kilele cha mahitaji';
$ec_lang['lpn_energy_total_cost']='Gharama jumla';

// ---- The Status report (ROADMAP Task 716) and the Full report (ROADMAP Task 715) --------------
// EPANET's own Report menu, Status and Full: Status lists what changed over an extended period
// simulation, in time order; Full lists every node and every link at every reporting time step.
// Both read the run's own frames (js/lpn-time.js), so neither is a second computation.
// **THE ROW AND THE BOX TITLE BOTH SAY "Status changes"** (Tom, 2026-10-07), so menu and box agree.
$ec_lang['lpn_reports_status']='Mabadiliko ya hali';
$ec_lang['lpn_reports_status_tip']='Jedwali la mpangilio wa wakati la mabadiliko ya hali yaliyosomwa kutoka hatua za muda za EPANET za uigaji wa mwisho wa kipindi kirefu cha muda: pampu na vali kufunguka au kufungwa, matanki kujaa, kuwa tupu, kujaa kabisa au kukauka, na hatua ambazo hazikufikia suluhisho kikamilifu.';
$ec_lang['lpn_status_title']='Hali: mabadiliko';
$ec_lang['lpn_status_needs_run']='Ripoti ya hali huorodhesha kilichobadilika wakati wa uigaji wa kipindi kirefu cha muda. Weka Muda wote wa uendeshaji katika Mipangilio, Ukokotoaji, Muda, bonyeza Kokotoa, kisha fungua Maji, Ripoti, Mabadiliko ya hali.';
$ec_lang['lpn_status_empty']='Hakuna kilichobadilisha hali wakati wa uendeshaji huu.';
$ec_lang['lpn_status_col_event']='Tukio';
$ec_lang['lpn_status_opened']='{type} {id} sasa imefunguka';
$ec_lang['lpn_status_closed']='{type} {id} sasa imefungwa';
$ec_lang['lpn_status_filling']='{type} {id} sasa inajaa';
$ec_lang['lpn_status_emptying']='{type} {id} sasa inapungua';
$ec_lang['lpn_status_full']='{type} {id} sasa imejaa';
$ec_lang['lpn_status_dry']='{type} {id} sasa imekauka';
$ec_lang['lpn_status_no_converge']='Suluhisho la kihaidroliki katika hatua hii halikukaribiana kikamilifu; namba zinazoonyeshwa ni marudio yake ya mwisho.';
$ec_lang['lpn_status_note']='Imesomwa kutoka kwa uendeshaji ule ule wa kipindi kirefu cha muda kama Kidirisha cha Majedwali na Taarifa Kamili. Mabadiliko pekee yanaorodheshwa, si kila hatua.';

// Same rule as Status above: the row says "Full", the box says "Full report".
$ec_lang['lpn_reports_full']='Kamili';
$ec_lang['lpn_reports_full_tip']='Jedwali la vifundo na viungo vyote katika kila hatua ya muda ya kuripoti ya uendeshaji wa mwisho';
$ec_lang['lpn_full_title']='Taarifa kamili';
$ec_lang['lpn_full_needs_run']='Taarifa kamili huorodhesha kila kifundo na kila kiungo katika kila hatua ya muda ya kuripoti. Bonyeza Kokotoa, kisha fungua Maji, Ripoti, Kamili.';
$ec_lang['lpn_full_note']='Safu mlalo moja kwa kila kifundo au kiungo kwa kila hatua ya muda ya kuripoti, katika vitengo vinavyoonyeshwa kwenye kidirisha cha Majedwali. Seli ni tupu pale kifundo au kiungo kisipokuwa na kiasi hicho. Kupakua, kunakili au kuchapisha hubeba kila hatua ya muda; jedwali lililo hapa chini linaonyesha moja kwa wakati.';
$ec_lang['lpn_full_step_label']='Hatua ya muda';
$ec_lang['lpn_full_download_csv']='Pakua CSV';
$ec_lang['lpn_full_print']='Chapisha taarifa';
$ec_lang['lpn_full_col_time']='Muda (hr)';
$ec_lang['lpn_full_col_type']='Aina';
$ec_lang['lpn_heading_unit']='{label} ({unit})';
$ec_lang['lpn_result_concentration_short']='Mkusanyiko';
$ec_lang['lpn_quality_named_concentration_short']='Mkusanyiko wa {chemical}';
$ec_lang['lpn_full_row_count']='Safu mlalo ({n}).';

// ---- The Calibration report (ROADMAP Task 601) -------------------------------------------------
// EPANET's Report > Calibration and its three tabbed pages, with EPANET's own column names (EPANET
// 2.2 manual, section 9.6). Mean error is EPANET's term for the mean ABSOLUTE difference. "Num obs"
// is EPANET's own column heading, kept short because results columns are narrow.
// lpn_calib_missing: keep in step with feat/profile-file's lpn_profile_file_missing (Task 604), the same sentence.
$ec_lang['lpn_reports_calib']='Urekebishaji';
$ec_lang['lpn_reports_calib_tip']='Linganisha data ya shambani iliyopimwa kutoka faili la urekebishaji na uendeshaji wa mwisho: takwimu, mchoro wa uhusiano, na ulinganisho wa wastani.';
$ec_lang['lpn_calib_title']='Urekebishaji: ripoti';
$ec_lang['lpn_calib_param']='Kigezo';
$ec_lang['lpn_calib_param_tip']='Kiasi ambacho faili la urekebishaji hupima. Faili moja linashikiliwa kwa kila kigezo.';
$ec_lang['lpn_calib_load']='Pakia faili la urekebishaji…';
$ec_lang['lpn_calib_load_tip']='Faili la maandishi lenye kitambulisho cha mahali, wakati, na thamani iliyopimwa kwenye kila mstari. Wakati unapimwa tangu mwanzo wa uigaji, kwa saa za desimali au saa:dakika. Nukta-mkato huanza maoni. Mstari wenye wakati na thamani pekee ni wa mahali palipo juu yake.';
$ec_lang['lpn_calib_none']='Hakuna faili la urekebishaji lililopakiwa kwa kigezo hiki.';
$ec_lang['lpn_calib_session']='Faili la urekebishaji linashikiliwa kwa kipindi hiki pekee. Halihifadhiwi na mradi wala kwenye kifaa hiki.';
$ec_lang['lpn_calib_file']='{file}: vipimo ({n}) katika maeneo ({m}).';
$ec_lang['lpn_calib_units']='Thamani za faili zinasomwa kwa vipimo vya mradi huu: {unit}.';
$ec_lang['lpn_calib_missing']='Zimetajwa kwenye faili lakini hazimo kwenye mtandao huu: {ids}.';
$ec_lang['lpn_calib_missing_count']='Vipimo vilivyorukwa kwa sababu mahali pake hapamo kwenye mtandao huu: {n}.';
$ec_lang['lpn_calib_bad_lines']='Mistari isiyoweza kusomwa, imerukwa: {lines}';
$ec_lang['lpn_calib_outside']='Vipimo vilivyo nje ya nyakati ambazo uendeshaji huu uliripoti, vimerukwa: {n}.';
$ec_lang['lpn_calib_no_value']='Vipimo visivyo na thamani iliyokokotolewa wakati wake, vimerukwa: {n}.';
$ec_lang['lpn_calib_single']='Huu ni uendeshaji wa kipindi kimoja, kwa hiyo kila kipimo kinalinganishwa na matokeo yake pekee, wakati wowote ambao faili linautoa.';
$ec_lang['lpn_calib_needs_run']='Bado hakuna matokeo ya kulinganisha nayo. Ripoti itajaa mara mtandao utakapokuwa umekokotolewa.';
$ec_lang['lpn_calib_no_pairs']='Hakuna kipimo kilichoweza kulinganishwa, kwa hiyo hakuna cha kuchora.';
$ec_lang['lpn_calib_tab_stats']='Takwimu';
$ec_lang['lpn_calib_tab_corr']='Mchoro wa uhusiano';
$ec_lang['lpn_calib_tab_means']='Ulinganisho wa wastani';
$ec_lang['lpn_calib_col_location']='Mahali';
$ec_lang['lpn_calib_col_n']='Idadi ya vipimo';
$ec_lang['lpn_calib_col_obs_mean']='Wastani uliopimwa';
$ec_lang['lpn_calib_col_sim_mean']='Wastani uliokokotolewa';
$ec_lang['lpn_calib_col_mean_err']='Kosa la wastani';
$ec_lang['lpn_calib_col_mean_err_tip']='Wastani wa tofauti kamili kati ya kila thamani iliyopimwa na thamani iliyokokotolewa wakati ule ule.';
$ec_lang['lpn_calib_col_rms_err']='Kosa la RMS';
$ec_lang['lpn_calib_col_rms_err_tip']='Kosa la mzizi wa wastani wa miraba: mzizi wa mraba wa wastani wa miraba ya tofauti kati ya thamani zilizopimwa na zilizokokotolewa.';
$ec_lang['lpn_calib_network']='Mtandao';
$ec_lang['lpn_calib_corr_means']='Uhusiano kati ya wastani: {r}';
$ec_lang['lpn_calib_corr_none']='Uhusiano kati ya wastani: unahitaji angalau maeneo mawili ambayo wastani wake unatofautiana.';
$ec_lang['lpn_calib_axis_obs']='Iliyopimwa: {q}';
$ec_lang['lpn_calib_axis_sim']='Iliyokokotolewa: {q}';
$ec_lang['lpn_calib_observed']='Iliyopimwa';
$ec_lang['lpn_calib_computed']='Iliyokokotolewa';
$ec_lang['lpn_calib_point']='{id}, {time}: iliyopimwa {o}, iliyokokotolewa {s}';
$ec_lang['lpn_calib_corr_note']='Kila nukta ni kipimo kimoja. Kadiri nukta zinavyokaribia mstari wa mshazari, ndivyo thamani zilizokokotolewa zinavyokaribia zilizopimwa.';
$ec_lang['lpn_calib_ts_point']='Imepimwa kwenye {id}, {time}: {v}';
$ec_lang['lpn_calib_ts_note']='Pete ni thamani zilizopimwa kutoka faili la urekebishaji.';
$ec_lang['lpn_energy_no_price']='Hakuna bei ya nguvu iliyotajwa, hivyo kila gharama hapa ni sifuri. Weka moja chini ya Mipangilio, Nishati.';
// The sibling of the line above, and the difference between them is the whole of Task 581: a file
// that states a price of zero is not a file that states no price, and the report must not say the
// second when the document says the first. All three EPA reference networks state zero.
$ec_lang['lpn_energy_price_zero']='Mtandao huu unaeleza bei ya sifuri, hivyo kila gharama hapa ni sifuri. Ibadilishe chini ya Mipangilio, Nishati.';
$ec_lang['lpn_energy_curve_note']='Pampu hizi zinarejelea mkondo wa ufanisi usio na vituo: {ids}. Ziliendesha kwa ufanisi uliowekwa kwa mtandao mzima.';
// The Labels lists' two narrowest column headings, which are a column three characters wide each.
// The decimals column is headed by an EXAMPLE of what it does -- and the example is translatable
// because the DECIMAL SEPARATOR is a locale fact (Tom, 2026-08-18: "We could translate to '0,000'
// where needed"), not punctuation to copy. Write your own locale's separator; keep three decimals.
// "Drop" heads the priority column (Task 445): the number says the order values and labels are
// given up in, and the term of art, Priority, lives in the heading's own tip. It replaced an icon,
// so it must stay about as short as one -- a heading that needs a wider box is the wrong word.
$ec_lang['lpn_labels_col_decimals_example']='0.000';
$ec_lang['lpn_labels_col_drop']='Ruka';

// ---- Task 441 follow-up: the two symbology groups each carry a colour scheme -----------------
// A third sub-heading over the two controls that are about a node label and a link label alike.
// "Node and link" rather than "Both": it names the two things, which survives translation into a
// language with no single word for the pair.
$ec_lang['lpn_settings_sym_all']='Kifundo na kiungo';
// THE RANGE ALLOCATION MODES, which decide where one colour stops and the next begins. Named for
// what they DO to the numbers, in the vocabulary QGIS, ArcGIS and every GIS textbook already use --
// a translator should reach for their own discipline's standard term rather than a literal
// rendering. Two carry the method's own proper name in brackets (Jenks is a person); keep it.
// "Pressure" is not an algorithm at all: it is a set of thresholds out of a design standard, and it
// is offered only while pressure is the quantity being coloured.
$ec_lang['lpn_color_mode_equal']='Vipindi sawa';
$ec_lang['lpn_color_mode_quantile']='Quantile (idadi sawa)';
$ec_lang['lpn_color_mode_jenks']='Mipaka ya asili (Jenks)';
$ec_lang['lpn_color_mode_stddev']='Mkengeuko wa kawaida';
$ec_lang['lpn_color_mode_pretty']='Nadhifu (imezungushwa)';
$ec_lang['lpn_color_mode_log']='Logarithimu';
$ec_lang['lpn_color_mode_manual']='Mwenyewe';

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
$ec_lang['lpn_library_menu']='Maktaba';
// The three section names. Each is the word EPANET's own input file uses for the section, because
// that is the word every water-network user and every tutorial already has -- see the note in
// dev/scripts/glossary.json about deferring to a discipline's standard term.
$ec_lang['lpn_library_patterns']='Miundo';
// **THE SYNONYMS ARE TOM'S OWN, GIVEN 2026-08-24**, which is the written permission this array
// requires. "Pattern" is the discipline's standard term and stays the label; the payload exists so
// a translator who cannot recover the concept from that one word has the shape of it.
//
// "Run" was on his list and he struck it the same day, on the collision: this page's Run is the
// button that plays an extended-period simulation back, so a translator reaching for their word for
// a program run would have named the wrong thing. Tom: *"Yes. It's not the best term."*
$ec_lang['lpn_library_patterns_tip']='Muundo ni orodha ya vizidishi vinavyorudiwarudiwa. Kila kimoja kinatumika kwa hatua moja ya muda ya muundo, hivyo namba 24 kwenye hatua ya saa moja hufanya siku inayorudiwarudiwa. Mahitaji ya 10 yenye kizidishi cha 1.5 ni 15 wakati huo.';
$ec_lang['lpn_library_curves']='Mikondo';
$ec_lang['lpn_library_curves_tip']='Kimo au ufanisi wa pampu dhidi ya mtiririko, upotevu wa vali dhidi ya mtiririko, au ujazo wa tanki dhidi ya kina';
// **CURVES IS AN EDITOR** (Task 586). It was a read-only report about pumps until the curves became
// document objects of their own, and the note said so; it now says what the box does and where a
// curve is pointed at an element from.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curves_note']='Mikondo huambatanishwa kwenye pampu na vali. Kwa mkondo wa kimo cha pampu, uendeshaji hutumia mkondo uliopatanishwa kupitia vituo kama inavyoonyeshwa; kwa kila aina nyingine unaunganisha vituo kwa mistari iliyonyooka kama inavyoonyeshwa.';
$ec_lang['lpn_library_curve_add']='Ongeza mkondo';
// **THE HEADER READS LIKE EPANET'S OWN CURVE EDITOR** (Tom, 2026-09-05: *"Just to be parallel with
// EPANET, put pump ID (with new ID label above it) and Description on row/line 1 and Type selector
// and Equation (for pump head) on row/line 2."*). EPANET calls the control "Curve Type", so that is
// what it is called here; `lpn_library_curve_type_tip` above stays as its tip, where the longer sentence
// belongs.
$ec_lang['lpn_library_curve_type']='Aina ya mkondo';
// **THE FIT, WRITTEN OUT, AND IT IS DERIVED AND STORED NOWHERE.** EPANET's curve editor prints the
// fitted equation under the type; this one prints the same thing for a pump head curve and nothing
// at all for a kind that has no equation, because a placeholder there would be a promise of an
// answer that does not exist.
$ec_lang['lpn_library_curve_equation']='Mlingano';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_curve_equation_tip']='Mkondo uliopatanishwa kupitia vituo, na mstari uliochorwa kwenye kielelezo hapa chini. Unakokotolewa kutoka kwenye vituo kila unapoonyeshwa na hauhifadhiwi kamwe, na namba zake ziko kwa vipimo vinavyoonyeshwa na jedwali hapo juu. Kitatuzi kilichojengwa ndani hutumia mlingano huu; injini ya EPANET husoma vituo vyenyewe.';
// **NOW A GRID, SO THIS SENTENCE IS ABOUT PASTING INTO ONE** (Tom, 2026-09-05: *"The line given is
// worse than EPANET, and it really can't take a spreadsheet paste."*). Shown once under the section
// heading rather than once per curve, so it is a note and no longer a tip.
$ec_lang['lpn_library_curve_values_tip']='Chagua safu wima moja au mbili kwenye lahajedwali, zinakili, na uzibandike kwenye kisanduku cha kwanza cha lengo. Safu mlalo huongezwa kadri inavyohitajika. Mistari iliyonakiliwa moja kwa moja kutoka kwenye faili la EPANET, pamoja na jina la mkondo, pia inaweza kubandikwa.';
// EPANET states a curve's description in the comment above its rows, and this page has read it and
// written it back since Task 586 without showing it to anybody.
$ec_lang['lpn_library_curve_remove_point']='Ondoa kituo hiki';
// The OUT direction of ROADMAP Task 186: two columns, tab separated, ready to paste into a
// spreadsheet. The prompt is what a browser that refuses the clipboard gets instead.
$ec_lang['lpn_library_curve_copy']='Nakili vituo';
$ec_lang['lpn_library_curve_copy_tip']='Nakili kila nukta kama safu wima mbili, tayari kubandikwa kwenye lahajedwali.';
$ec_lang['lpn_library_curve_copy_manual']='Nakili vituo hivi';
$ec_lang['lpn_library_curve_used_by']='Vipengele vinavyotumia mkondo huu';
$ec_lang['lpn_library_curve_unused']='Hakuna kinachotumia mkondo huu.';
// **A CURVE IN USE IS NOT DELETED.** A junction with no pattern still has a steady demand, so
// clearing a pattern reference is harmless; a pump with no curve is a lossless connection, so the
// same gesture would quietly turn a pumped system into an open one. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_curve_in_use']='Mkondo huu unatumiwa na vipengele ({count}): {ids}. Vipe mkondo mwingine kwanza, kisha ufute huu.';
// The two column headings for a curve this page does not compute with -- a tank volume curve, or one
// a file stated that nothing here reads. Naming a quantity would be inventing one.
$ec_lang['lpn_library_curve_x']='X';
$ec_lang['lpn_library_curve_y']='Y';
// ---- THE PIPE TYPE LIBRARY (Task 465) --------------------------------------------------------
// A definition several pipes refer to for their physical properties. Bound by ID and never by name:
// a library that matches its items by LABEL re-points every reference the moment two labels collide
// (dev/pipe-library-design.md §4), so the picker shows the name and the document stores the id.
$ec_lang['lpn_library_pipetypes']='Aina za bomba';
$ec_lang['lpn_library_pipetypes_tip']='Aina ya bomba ni ufafanuzi ambao mabomba kadhaa yanaweza kuurejelea kwa kipenyo chake, usuguo, na migawo ya mwitikio. Kuhariri ufafanuzi huhariri kila bomba linalotumia.';
// **WHAT A DEFINITION CONTAINS IS THE USER\'S CHOICE**, and the note has to say so: a type that
// states a roughness and no diameter is the way a real approved-materials table handles two ages of
// the same material, and it is the half of Tom\'s shape that makes the feature work.
$ec_lang['lpn_library_pipetypes_note']='Kila mradi una maktaba tofauti ya aina za bomba. Sifa zinaweza kuachwa wazi katika ufafanuzi wa aina ya bomba; kwa mfano, aina ya bomba inaweza kutaja usuguo bila kipenyo. Aina za bomba hupewa mabomba katika sifa za bomba. Kuhariri ufafanuzi hapa hubadilisha kila bomba linalourejelea.';
$ec_lang['lpn_library_pipetype_add']='Ongeza aina ya bomba';
$ec_lang['lpn_library_pipetype_blank_tip']='Sifa tupu kwenye ufafanuzi wa aina ya bomba huachwa ziingizwe kivyake kwa kila bomba.';
$ec_lang['lpn_library_pipetype_used_by']='Mabomba yanayotumia aina hii';
$ec_lang['lpn_library_pipetype_unused']='Hakuna kinachotumia aina hii ya bomba.';
// A TYPE IN USE IS NOT DELETED, for the reason the curve above is not: deleting it would change the
// diameter and the roughness of every pipe that stated it, in silence. {count} and {ids} are
// placeholders, not concatenation (Task 193).
$ec_lang['lpn_library_pipetype_in_use']='Aina hii ya bomba inatumiwa na mabomba ({count}): {ids}. Iondoe kwao kabla ya kuifuta.';
// The pipe popup\'s own selector and the two controls beside it.
$ec_lang['lpn_field_pipetype']='Aina ya bomba';
$ec_lang['lpn_field_pipetype_tip']='Aina ya bomba katika maktaba ya mradi ambayo bomba hili linatumia. Sifa zilizomo kwenye aina ya bomba zimezimwa kwa kuhaririwa hapa. Ondoa aina ya bomba ili kuwezesha kuhariri hapa.';
$ec_lang['lpn_pipetype_none']='Hakuna aina ya bomba iliyochaguliwa';
$ec_lang['lpn_pipetype_detach']='Ondoa kutoka aina ya bomba';
// Edited by TGH 2026-09-07
$ec_lang['lpn_pipetype_detach_tip']='Nakili thamani ambazo bomba hili husoma kutoka kwenye aina yake hadi kwenye bomba lenyewe na uache kutumia aina hiyo. Thamani za bomba hazibadiliki sasa, na kuanzia sasa thamani hizi zinahaririwa hapa.';
// ---- THE FITTINGS LIBRARY (ROADMAP Task 590, dev/pipe-library-design.md §3) ----
// A pipe's minor loss is a SUM of named fittings and quantities -- Crane Technical Paper 410's
// additive-K method, which is what Bentley's Minor Loss Collection and KYPipe's SigmaM both offer.
// Bound by id like the pipe types above it, and for the same Bentley finding.
$ec_lang['lpn_library_fittings']='Viungio';
$ec_lang['lpn_library_fittings_tip']='Viungio vyenye migawo ya upotevu mdogo vilivyopangwa katika orodha';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_fittings_note']='Kila mradi una maktaba tofauti ya viungio. Orodha ya viungio ina viungio vyenye idadi kwa kila kimoja, na hujumlisha kuwa mgawo mmoja wa upotevu mdogo. Mabomba na aina za bomba zote zinaweza kurejelea orodha.';
// **WHERE THE OFFERED NUMBERS CAME FROM, STATED TO THE READER RATHER THAN ONLY IN THE SOURCE.** An
// unsourced coefficient is worse than none, because it looks authoritative; and a coefficient is a
// starting point, since the real one depends on the size and the make of the fitting. This names
// EPANET because the reader is looking at its numbers right now, which is the test that mention has
// to pass (dev/language-strings.md).
$ec_lang['lpn_library_fittings_source']='Viungio vinavyotolewa hapa ni vile kumi na vitatu vilivyo kwenye Jedwali 3.3 la mwongozo wa mtumiaji wa EPANET 2.2. Kuchagua kimoja hunakili mgawo wake kwenye safu mlalo, ambako unaweza kubadilishwa. Mgawo hutegemea ukubwa na mtengenezaji wa kiungio, kwa hiyo chukulia jedwali kama mahali pa kuanzia, si thamani za mwisho.';
$ec_lang['lpn_library_fittings_add']='Ongeza orodha ya viungio';
$ec_lang['lpn_library_fittings_used_by']='Mabomba yanayotumia orodha hii ya viungio';
$ec_lang['lpn_library_fittings_unused']='Hakuna kinachotumia orodha hii ya viungio.';
// A LIST IN USE IS NOT DELETED, for the reason a pipe type in use is not: it would change the minor
// loss of every pipe that referred to it, in silence. {count} and {ids} are placeholders (Task 193).
$ec_lang['lpn_library_fittings_in_use']='Orodha hii ya viungio inatumiwa na mabomba ({count}): {ids}. Iondoe kwao kabla ya kuifuta.';
// Importing libraries out of another project file (ROADMAP Task 611). ONE WIZARD, ONE DOOR: the
// Import libraries row under File, and nothing in the Libraries box (Tom, 2026-09-18: 'Remove
// buttons except at the File menu.'). The label and its tip name no particular library, because
// the FILE decides what is on offer rather than whatever section anybody was looking at.
$ec_lang['lpn_library_import']='Maktaba…';
$ec_lang['lpn_library_import_tip']='Chagua faili lingine la mradi kisha nakili maktaba nzima kutoka humo kwenda kwenye mradi huu. Chochote ambacho jina lake linatumika tayari hapa huruka na kuorodheshwa, hivyo hakuna kilicho tayari nacho kinachobadilika.';
// The chooser, which is step 2 of the wizard: what the chosen file turned out to hold. The count
// beside each name is the only thing on that screen that says what the file actually has in it.
$ec_lang['lpn_library_import_choose']='Chagua cha kunakili kutoka {file}';
$ec_lang['lpn_library_import_count']='{name} ({count})';
$ec_lang['lpn_library_import_note']='Kila maktaba unayoiweka alama hunakiliwa nzima. Futa usichokitaka baadaye, kwa njia ile ile unayofuta ingizo lingine lolote.';
$ec_lang['lpn_library_import_go']='Ingiza';
$ec_lang['lpn_library_import_no_libraries']='Faili hilo la mradi halina maktaba za kunakili.';
$ec_lang['lpn_library_import_heading']='Imeingizwa kutoka {file}';
$ec_lang['lpn_library_import_added']='Zimenakiliwa: {names}';
$ec_lang['lpn_library_import_conflict']='Zimerukwa, kwa sababu mradi huu tayari una moja yenye jina lile lile: {names}. Hakuna kilichobadilika hapa. Badilisha jina la mojawapo kisha ingiza tena ikiwa unataka zote mbili.';
// Said under ONE library's heading in the receipt, where 'these' is that library. The whole-file
// case is lpn_library_import_no_libraries above, which has no heading over it to lean on.
$ec_lang['lpn_library_import_none']='Faili hilo la mradi halina lolote kati ya haya la kunakili.';
$ec_lang['lpn_library_import_curve_shape']='Mikondo hii iliingizwa sawasawa kama ilivyoandikwa kwenye faili, na uendeshaji hauwezi kutumia mkondo hadi safu yake ya kwanza ipande kutoka kila nukta hadi inayofuata: {names}';
$ec_lang['lpn_library_import_needs_fittings']='Aina hizi za mabomba zinarejelea orodha ya viungio ambayo mradi huu hauna: {names}. Ingiza maktaba ya viungio kutoka faili lile lile ili kutatua marejeleo haya.';
// Said in the CHOOSER, above the Import button, and never in the receipt: it is a fact to weigh
// before importing, not a note about what has already been done. A DISCLOSURE and not an offer to
// convert, because changing a unit on this page reinterprets a typed number rather than converting
// it, and a number that came from a file is the user's. {name} is the quantity, {mine} and {theirs}
// the two unit labels, each read off this project's own unit selector.
// WORDED BY TOM, 2026-09-18, after using it: 'This is too wordy and confusing. Have mercy on the
// humans.' It opens with the word Warning and says Not recommended because he wants the
// discouragement explicit; the per-quantity lines below carry the whole of the detail. Do not
// restore the longer explanation, and do not add a convert button it would read as offering.
$ec_lang['lpn_library_import_units']='Onyo: Vitengo havilingani. Vitaingizwa kama vilivyo. Haipendekezwi.';
$ec_lang['lpn_library_import_units_line']='{name}: mradi huu unaonyesha {mine}, faili linaonyesha {theirs}.';
$ec_lang['lpn_fitting_qty']='Idadi';
$ec_lang['lpn_fitting_name']='Kiungio';
$ec_lang['lpn_fitting_k']='Mgawo';
$ec_lang['lpn_fitting_add']='Ongeza kiungio';
$ec_lang['lpn_fitting_remove']='Ondoa';
$ec_lang['lpn_fitting_total']='Jumla ya mgawo wa upotevu mdogo (wa ndani), k';
// The pipe popup\'s own selector.
$ec_lang['lpn_field_fittings']='Orodha ya viungio';
// Edited by TGH 2026-09-07
$ec_lang['lpn_field_fittings_tip']='Orodha ya viungio kutoka maktaba ya mradi. Idadi na migawo yake hujumlishwa kuwa mgawo wa upotevu wa ndani wa bomba hili, kisha kisanduku cha mgawo huwa cha kusoma tu. Usichague orodha yoyote ili kuandika mgawo mwenyewe.';
$ec_lang['lpn_fittings_none']='Hakuna orodha ya viungio iliyochaguliwa';
// EPANET 2.2 user manual, Table 3.3, Minor Loss Coefficients for Selected Fittings. THE MANUAL\'S
// OWN THIRTEEN NAMES, in its own order. CLAUDE.md: default to the EPANET terminology, since a
// hydraulic engineer has to recognise every one of these.
$ec_lang['lpn_fitting_globe']='Vali ya globu, wazi kabisa';
$ec_lang['lpn_fitting_angle']='Vali ya pembe, wazi kabisa';
$ec_lang['lpn_fitting_swingcheck']='Vali kinga ya kuzungusha, wazi kabisa';
$ec_lang['lpn_fitting_gate']='Vali ya lango, wazi kabisa';
$ec_lang['lpn_fitting_elbow_short']='Kigeuzo chenye mzunguko mfupi';
$ec_lang['lpn_fitting_elbow_medium']='Kigeuzo chenye mzunguko wa kati';
$ec_lang['lpn_fitting_elbow_long']='Kigeuzo chenye mzunguko mrefu';
$ec_lang['lpn_fitting_elbow_45']='Kigeuzo cha nyuzi 45';
$ec_lang['lpn_fitting_return_bend']='Kigeuzo cha kurudi kilichofungwa';
$ec_lang['lpn_fitting_tee_run']='Tee ya kawaida, mtiririko kupitia mstari mkuu';
$ec_lang['lpn_fitting_tee_branch']='Tee ya kawaida, mtiririko kupitia tawi';
$ec_lang['lpn_fitting_entrance']='Muingilio wa mraba';
// Tom, 2026-09-30, ruling sprint 2026-09-30-golf item 1: _syn = "All junctions" / "Selected junctions".
$ec_lang['lpn_fitting_exit']='Mtoko';
// THE ONE ROW THAT IS NOT THE MANUAL\'S: a fitting the table does not carry, whose coefficient the
// user states. Without it the picker would quietly refuse every fitting nobody could source.
$ec_lang['lpn_fitting_other']='Kiungio kingine';
// ---- THE EXPORT ALERT (ROADMAP Task 465 slice 5) ----
// The same discipline js/lpn-inp.js applies on IMPORT, pointed the other way: report the
// difference, never drop it silently. **TWO THINGS FLATTEN AND THEY DO NOT SHARE A MESSAGE** -- a
// pipe type loses its INDIRECTION while every number still goes out byte for byte, and a fittings
// list loses its ITEMISATION while the total goes out exactly as it stood. It names EPANET because
// the reader has just asked for an EPANET file, which is the test a mention has to pass.
$ec_lang['lpn_inp_export_flat_lead']='Faili la EPANET lililohamishwa ni sawa kwa hesabu na mradi huu. Lakini halina nafasi kwa mambo yafuatayo:';
$ec_lang['lpn_inp_export_flat_types']='Mabomba hapa ({n}) yanarejelea aina za bomba ({t}). Kwenye faili kila bomba kati ya hayo lina nakala yake ya namba, hivyo matokeo ni yale yale. Kisichoweza kuhifadhiwa na faili ni aina ya bomba yenyewe, kwa hiyo uhusiano kati ya ufafanuzi mmoja na kila bomba linalouitumia unarekodiwa kwenye faili la mradi pekee.';
$ec_lang['lpn_inp_export_flat_coords']='Faili la EPANET lina nafasi moja kwa kila kifundo. Senario hii inaweka {n} kati yake mahali pengine, na hizo ndizo nafasi zilizo kwenye faili. Kila senario nyingine huhifadhi nafasi zake kwenye faili la mradi pekee.';
$ec_lang['lpn_inp_export_flat_fittings']='Faili la EPANET haliwezi kuhifadhi orodha ya vigeuzo, vali, na tee zilizomo kwenye faili lako la mradi. Mgawo wa upotevu mdogo (wa ndani) wa mabomba hapa ({n}) umejumlishwa kutoka orodha ya viungio. Jumla hiyo huingia kwenye faili kama ilivyo hasa, hivyo hakuna kinachobadilika kuhusu majibu.';
$ec_lang['lpn_library_controls']='Vidhibiti';
$ec_lang['lpn_library_controls_tip']='Kidhibiti ni sentensi moja inayofungua au kufunga kiungo, au kubadilisha mpangilio wake, kulingana na kiwango cha maji cha tanki, shinikizo la kifundo, au muda.';
// A verb and its object, not a bare "Add": a bare imperative is the hardest kind of string to
// translate well, and there are two of these buttons a few centimetres apart.
$ec_lang['lpn_library_pattern_add']='Ongeza muundo';
$ec_lang['lpn_library_pattern_values']='Vizidishi';
$ec_lang['lpn_library_pattern_values_tip']='Vizidishi, vikitenganishwa na nafasi au koma. Bandika safu wima kutoka lahajedwali ikiwa unayo. Orodha inarudiwarudiwa kwa muda wote uendeshaji unavyoendelea, hivyo haihitaji kufunika uendeshaji wote.';
// {n} values, {step} apart, covering {span}. Placeholders rather than three joined fragments
// (Task 193): the order of the three differs by language and a sandwich cannot express that.
$ec_lang['lpn_library_pattern_span']='Vizidishi: {n}, vikitenganishwa na {step}, vinavyofunika {span}';
// Under the pattern graph, beside the clock-time row: the ordinal of each time period (1, 2, 3).
$ec_lang['lpn_library_pattern_axis_step']='Hatua';
$ec_lang['lpn_library_pattern_none']='Hakuna muundo';
// The blank first option of a selector whose blank follows a project-wide default (a junction's or
// customer's demand pattern, a pump's price pattern and efficiency curve). Tom, 2026-10-04.
$ec_lang['lpn_choice_default']='Chaguo-msingi';
$ec_lang['lpn_settings_default_pattern']='Muundo wa chaguo-msingi wa mahitaji';
$ec_lang['lpn_settings_default_pattern_tip']='Kila muunganiko usio na muundo hutumia huu.';
$ec_lang['lpn_junction_pattern_unknown']='Hakuna muundo katika mradi huu wenye kitambulisho {id}, kwa hiyo muunganiko uliachwa ulivyokuwa.';
$ec_lang['lpn_settings_default_pattern_none']='Hakuna (thabiti)';
$ec_lang['lpn_demand_pattern_default']='(chaguo-msingi: {id})';
$ec_lang['lpn_demand_pattern_constant']='(thabiti)';
$ec_lang['lpn_library_pattern_default_mark']='(chaguo-msingi)';
$ec_lang['lpn_library_pattern_default_tip']='Muundo chaguo-msingi wa mahitaji. Ubadilishe kwenye Mipangilio, Muundo chaguo-msingi wa mahitaji.';
$ec_lang['lpn_library_pattern_default_deleted_to']='Muundo {id} ulikuwa muundo chaguo-msingi wa mahitaji. Miunganiko isiyo na muundo sasa hutumia muundo {now}.';
$ec_lang['lpn_library_pattern_default_deleted_none']='Muundo {id} ulikuwa muundo chaguo-msingi wa mahitaji. Miunganiko isiyo na muundo sasa hutumia mahitaji thabiti.';
$ec_lang['lpn_library_pattern_default_deleted_also']='Senario zilizokitumia pia kama chaguo-msingi lao: {list}.';
$ec_lang['lpn_library_pattern_default_deleted_in']='Muundo {id} ulikuwa muundo wa mahitaji wa chaguo-msingi katika senario hizi: {list}.';
$ec_lang['lpn_library_control_add']='Ongeza kidhibiti';
// THE KEYWORDS IN THE EXAMPLES ARE NOT TRANSLATED and must be left exactly as they are: LINK,
// OPEN, CLOSED, IF, NODE, ABOVE, BELOW, AT, TIME and CLOCKTIME are what the reader types into the
// box, and the page reads back only those words. Translate the sentence around them.
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_control_tip']='Kanuni ya mstari mmoja kwa kutumia sintaksia ya EPANET. Tumia vitengo thabiti vya mradi. Maneno makuu lazima yawe kwa Kiingereza. Mifano: LINK 12 CLOSED IF NODE 23 ABOVE 20 (Bomba 12 litafungwa wakati kiwango katika Tanki 23 kinapozidi futi 20); LINK 12 OPEN IF NODE 130 BELOW 30 (Bomba 12 litafunguliwa iwapo shinikizo katika Kifundo 130 litashuka chini ya psi 30); LINK PUMP02 1.5 AT TIME 16 (Kasi ya jamaa ya pampu PUMP02 inawekwa kuwa 1.5 saa 16 baada ya kuanza kwa uigaji); LINK 12 CLOSED AT CLOCKTIME 10 AM LINK 12 OPEN AT CLOCKTIME 8 PM (Kanuni mbili: Bomba 12 hufungwa mara kwa mara saa 10 asubuhi na kufunguliwa saa 8 jioni katika uigaji wote)';
$ec_lang['lpn_library_control_ok']='✓ Imeeleweka';
$ec_lang['lpn_library_control_bad']='⚠ Haijaeleweka';
$ec_lang['lpn_library_control_missing']='⚠ Mtandao huu hauna kitu kinachoitwa {id}';
$ec_lang['lpn_library_rules']='Kanuni';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rules_tip']='Kanuni hufungua au kufunga kiungo, au kubadilisha mpangilio wake, kiwango cha maji, shinikizo, mtiririko, au muda kinapofikia thamani iliyowekwa. Kanuni inaweza kujaribu zaidi ya sharti moja na inaweza kubainisha kitendo cha kuchukua sharti linapokuwa si kweli.';
$ec_lang['lpn_library_rule_add']='Ongeza kanuni';
// Edited by TGH 2026-09-07
$ec_lang['lpn_library_rule_tip']='Kifungu kimoja kwa kila mstari. Maelezo yenye mifano katika "ALL CAPS" yanafuata. Mstari wa 1: Jina la kanuni, "RULE 1". Mstari wa 2: Sharti, "IF TANK 2 LEVEL BELOW 17.1". Mstari wa 3: Kitendo, "THEN PUMP 9 STATUS IS OPEN". Mstari wa 4: Kipaumbele, "PRIORITY 1". Ongeza mistari ya "AND" au "OR" ili kujaribu zaidi ya sharti moja, na mistari ya "ELSE" ili kubainisha kitendo sharti linapokuwa si kweli. Sharti linaweza kusoma LEVEL, HEAD, GRADE, PRESSURE au DEMAND kwenye kifundo, FLOW, STATUS au SETTING kwenye kiungo, au TIME na CLOCKTIME kwenye SYSTEM. Tumia vitengo vya mradi vinavyolingana. Maneno muhimu lazima yawe kwa Kiingereza.';
$ec_lang['lpn_library_rule_ok']='✓ Kanuni hii ilisomwa';
$ec_lang['lpn_library_rule_bad']='⚠ Kanuni hii haikuweza kusomwa';
// PER JUNCTION, so it is in the property popup and not in this box -- the Settings rule ("if it is
// for the entire project it is in Settings") drawn on its other side. Without it a pattern you
// author can only be used by making it the default one, which is not what a library is for.
// TWO DIFFERENT QUANTITIES, and the page shows both (Tom, 2026-08-25). The BASE demand is the
// number the user typed or the file stated; the DEMAND is that number with its pattern applied at
// the moment on the clock, which is what the pipes around the node actually carry. Reading Net3's
// junctions as "Demand" while the pipes carried 1.34 times as much made a labelling defect look
// like a solver defect. 'Demand' itself stays bpn_demand -- the concept-level label reuse this page
// already makes for it.
$ec_lang['lpn_field_base_demand']='Mahitaji ya msingi';
// **REWORDED BY TOM, 2026-08-27**, for demand categories (Task 468): a junction's base demand is a
// LIST now, so "the base demand multiplied by its pattern" was true only of a one-category
// junction. The first sentence is his wording verbatim; the second is the one that was already
// there and is untouched, because it says the other thing this tip exists for -- that the number
// is a RESULT and not a field. The key has never been translated, so the reword cost nothing.
$ec_lang['lpn_result_demand_tip']='Mtiririko ambao kifundo hiki huchota katika hatua ya muda inayoonyeshwa: kila mahitaji ya msingi yakizidishwa na muundo wake, kisha kujumlishwa. Ni matokeo, si ingizo.';
$ec_lang['lpn_field_demand_pattern']='Muundo wa mahitaji';
// A JUNCTION’S DEMAND IS A LIST (Task 468). The PATTERN says what KIND of user this is
// (“residential”); the CATEGORY says WHO it is (“Elm Acres”). Nothing validates a category and there
// is no list to choose one from, which is why the tip describes it rather than instructing.
$ec_lang['lpn_demand_add']='Ongeza jamii ya mahitaji';
$ec_lang['lpn_demand_remove']='Ondoa mahitaji haya';
// A RESERVOIR AND A PUMP TAKE A PATTERN TOO, on the same rule: whole-project settings live in the
// Libraries box, one asset’s own choice lives in its property popup.
$ec_lang['lpn_field_head_pattern']='Muundo wa kimo';
$ec_lang['lpn_field_head_pattern_tip']='Muundo wa kiwango cha maji cha hifadhi hii wakati wa uendeshaji. Kimo kilichoandikwa hapo juu kinazidishwa na muundo.';
$ec_lang['lpn_field_pump_speed']='Kasi ya uwiano';
$ec_lang['lpn_field_pump_speed_tip']='Kulingana na kasi ya kuzunguka iliyotumika kutengeneza mkondo wake uliochapishwa wa utendaji. Hupuuzwa (haizidishwi) ikiwa kuna muundo wa kasi.';
$ec_lang['lpn_field_speed_pattern']='Muundo wa kasi';
$ec_lang['lpn_field_speed_pattern_tip']='Kila kiingizo cha muundo hutoa kasi ya uwiano kwa sehemu hiyo ya uendeshaji badala ya kuzidisha thamani ya msingi.';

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
$ec_lang['lpn_search_menu']='Tafuta mahali kwa jina…';
// Edited by TGH 2026-09-07
$ec_lang['lpn_search_tip']='Idhini huombwa wakati wa matumizi ya kwanza, kwa sababu utafutaji hutumwa kwenye huduma ya majina ya mahali ya OpenStreetMap.';
$ec_lang['lpn_search_bar']='Tafuta kwa jina…';
// The four paragraphs of the ask: what is sent and to whom; why this is a separate question from
// the map pictures; the question itself; and what a no costs (nothing).
$ec_lang['lpn_search_consent_1']='Kutafuta kwa jina la mahali hutuma maneno unayoandika kwenda nominatim.openstreetmap.org, huduma ya bure ya majina ya mahali ya OpenStreetMap Foundation.';
$ec_lang['lpn_search_consent_2']='Hii ni huduma tofauti na picha za ramani ya mitaa zilizo nyuma ya mradi wako. Picha hizo hutaja tu mahali unapoangalia. Utafutaji hutaja ulichoandika. Huduma ya majina ya mahali itapokea maneno yako ya utafutaji na anwani yako ya IP. Hatutumi kitu kingine chochote, na hatuhifadhi rekodi ya utafutaji wako.';
$ec_lang['lpn_search_consent_3']='Je, tunaweza kutuma utafutaji wako kwenye huduma ya majina ya mahali?';
$ec_lang['lpn_search_consent_4']='Ukisema hapana, kila kitu kingine kwenye ukurasa huu kinaendelea kufanya kazi kama kinavyofanya sasa, kikiwemo Nenda kwa latitudo na longitudo. Tunakumbuka ndiyo ili tusihitaji kuuliza tena. Hapana haihifadhiwi kabisa.';
$ec_lang['lpn_search_refused']='Utafutaji wa jina la mahali umezimwa, na hakuna kilichotumwa. Amri ya Nenda kwa latitudo na longitudo bado inafanya kazi.';
$ec_lang['lpn_search_prompt']='Tafuta mahali kwa jina. Mji, mtaa, alama maarufu — kwa mfano: Petaluma, California';
$ec_lang['lpn_search_empty']='Andika jina la mahali la kutafuta.';
$ec_lang['lpn_search_working']='Inatafuta…';
$ec_lang['lpn_search_busy']='Utafutaji tayari unaendelea. Subiri ukamilike.';
$ec_lang['lpn_search_choose']='Mahali zaidi ya moja yanalingana. Lipi?';
$ec_lang['lpn_search_nochoice']='Hakuna kilichochaguliwa, hivyo ramani haijasogea.';
$ec_lang['lpn_search_badchoice']='Hiyo si mojawapo ya namba zilizo kwenye orodha.';
$ec_lang['lpn_search_none']='Hakuna kilichopatikana kwa jina hilo.';
// Five different failures, five different next actions. Keep them distinct in translation too --
// "search failed" for all five is exactly what this set exists to avoid.
$ec_lang['lpn_search_rate']='Huduma ya majina ya mahali imepunguza kiwango cha maombi. Subiri dakika moja kisha ujaribu tena.';
$ec_lang['lpn_search_http']='Huduma ya majina ya mahali ilirudisha hitilafu.';
$ec_lang['lpn_search_timeout']='Huduma ya majina ya mahali haikujibu kwa wakati. Kila kitu kingine kwenye ukurasa huu kinafanya kazi bila huduma hiyo.';
$ec_lang['lpn_search_unreadable']='Huduma ya majina ya mahali ilirudisha jibu ambalo ukurasa huu haukuweza kulisoma.';
$ec_lang['lpn_search_offline']='Hatukuweza kufikia huduma ya majina ya mahali. Huenda huna mtandao. Kila kitu kingine kwenye ukurasa huu kinafanya kazi bila hiyo, kikiwemo Nenda kwa latitudo na longitudo.';
$ec_lang['lpn_search_toofast']='Huduma ya majina ya mahali inaruhusu utafutaji mmoja kwa sekunde. Jaribu tena baada ya muda mfupi.';
$ec_lang['lpn_search_nofetch']='Kivinjari hiki hakiwezi kufikia huduma ya majina ya mahali.';
// Shown three times -- the menu tip, the confirm and the result notice -- so that the three cannot
// drift into three different claims about the same data. One sentence, translated once.
$ec_lang['lpn_terrain_accuracy']='Mapbox huikusanya kutoka hifadhidata nyingi za umma za miinuko, kwa hiyo usahihi wake hutegemea eneo. Pale upimaji wa kitaifa wa lidar upo, kama vile USGS 3DEP katika sehemu kubwa ya Marekani na vinavyolingana nao mahali pengine, unaweza kuwa bora kuliko mita 1 kimlalo na sehemu chache za kumi za mita kiwima. Pale data ya kimataifa pekee ipo, ni takriban mita 30 kimlalo na mita kadhaa kiwima. Mapbox haitaji chanzo kipi kinatumika. Ichukulie kama ramani ya mikondo ya usawa, si upimaji, na hakiki thamani yoyote ambayo muundo unaitegemea.';
$ec_lang['lpn_terrain_consent_1']='Kujaza miinuko kunatuma nafasi ya kila kifundo kinachohitaji mwinuko — latitudo na longitudo yake — kwenda api.mapbox.com, ili kuangalia urefu wa ardhi mahali hapo.';
$ec_lang['lpn_terrain_consent_2']='Hili ni swali tofauti na picha za ramani zilizo nyuma ya mradi wako. Picha zinasema tu unapoangalia. Nafasi hizi ni mtandao wako wenyewe. Mapbox itapokea kuratibu hizo na anwani yako ya IP. Hatutumi kitu kingine chochote: hakuna jina, hakuna mabomba, hakuna mradi. Hatuhifadhi kumbukumbu yake, na hakuna kinachohifadhiwa kwenye kifaa hiki isipokuwa jibu lako kwa swali hili.';
$ec_lang['lpn_terrain_consent_3']='Je, tunaweza kutuma nafasi za vifundo vyako kwenda Mapbox?';
$ec_lang['lpn_terrain_consent_4']='Ukisema hapana, kila kitu kingine kwenye ukurasa huu kinaendelea kufanya kazi kama kinavyofanya sasa, na miinuko inaweza kuandikwa kwa mkono kama awali. Tunakumbuka ndiyo ili tusihitaji kuuliza tena. Hapana haihifadhiwi kabisa.';
$ec_lang['lpn_terrain_refused']='Miinuko haikujazwa, na hakuna kilichotumwa. Inaweza kuandikwa kwa mkono kama awali.';
// {n} is a whole number, {k} a whole number, {v} an elevation with its unit, {m} and {f} whole
// numbers. Substituted, never concatenated.
$ec_lang['lpn_terrain_confirm']='Jaza mwinuko wa vifundo {n} kutoka DEM ya Mapbox?';
$ec_lang['lpn_terrain_confirm_default_1']='Kila kifundo tayari kina mwinuko, na {n} kati yake bado viko kwenye {v}, ambao ni mwinuko ambao kifundo kipya huanzia nao badala ya ule ulioandika.';
$ec_lang['lpn_terrain_confirm_default_2']='Badilisha mwinuko wa vifundo hivyo ({n}) kwa thamani kutoka DEM ya Mapbox?';
$ec_lang['lpn_terrain_keep']='Vifundo {k} tayari vina mwinuko na havitabadilishwa.';
$ec_lang['lpn_terrain_undo']='Tendua moja (Ctrl-Z) inavirudisha vyote.';
$ec_lang['lpn_terrain_requests']='{n} ombi/maombi kwenda api.mapbox.com.';
$ec_lang['lpn_terrain_busy']='Miinuko tayari inajazwa. Subiri ikamilike.';
$ec_lang['lpn_terrain_offmap']='Nafasi za vifundo hivi hazipo kwenye ramani ya ardhi, hivyo hakuna kilichotumwa.';
$ec_lang['lpn_terrain_too_wide']='Vifundo hivi vinaenea sehemu kubwa mno ya Dunia kusomwa kwa operesheni moja (maombi {n} ya vigae). Hakuna kilichotumwa.';
$ec_lang['lpn_terrain_cancelled']='Hakuna kilichobadilishwa na hakuna kilichotumwa.';
$ec_lang['lpn_terrain_nofetch']='Kivinjari hiki hakiwezi kufikia huduma ya ardhi.';
$ec_lang['lpn_terrain_working']='Inasoma usoni mwa ardhi…';
// {status} is a number the service sent back, such as 403.
$ec_lang['lpn_terrain_denied']='Huduma ya ardhi imekataa ombi ({status}), hivyo hakuna mwinuko uliobadilishwa. Ishara ya Mapbox inayotumiwa na tovuti hii huenda isiruhusu anwani ya wavuti unayoitumia.';
$ec_lang['lpn_terrain_failed']='Hatukuweza kufikia huduma ya ardhi, hivyo hakuna mwinuko uliobadilishwa. Huenda huna mtandao. Kila kitu kingine kwenye ukurasa huu kinafanya kazi bila hiyo.';
// A 429 is the service asking us to slow down. It is not a refusal and not a lost network, so it
// gets its own sentence: the same request works in a minute.
$ec_lang['lpn_terrain_rate_limited']='Huduma ya ardhi imepunguza kiwango cha maombi (429), hivyo hakuna mwinuko uliobadilishwa. Jaribu tena baada ya dakika moja.';
// Any other status the service sent back. {status} is that number.
$ec_lang['lpn_terrain_http']='Huduma ya ardhi imejibu kwa hitilafu ({status}), hivyo hakuna mwinuko uliobadilishwa. Hakuna tatizo lolote na mtandao wako.';
// Said when the nodes asked about have no position on the Earth at all, which is what a projected
// project reports when this page has no transform for its coordinate system.
$ec_lang['lpn_terrain_no_place']='Hakuna hata kimoja cha vifundo hivyo chenye nafasi Duniani, hivyo hakuna kilichotumwa na hakuna mwinuko uliobadilishwa. Kusoma uso wa ardhi kunahitaji mradi ulio katika latitudo na longitudo, au ulio kwenye mchoro wa dunia (projection) ambao ukurasa huu unaweza kuuweka.';
$ec_lang['lpn_terrain_done']='Miinuko {n} imejazwa.';
$ec_lang['lpn_terrain_missed']='{m} haikuweza kusomwa na bado ni tupu.';
$ec_lang['lpn_terrain_partial']='Vigae {f} vya ardhi havikujibu.';
$ec_lang['lpn_terrain_will_ids']='Vifundo hivi vitapata mwinuko: {ids}';
$ec_lang['lpn_terrain_keep_ids']='Vifundo hivyo ni: {ids}';
$ec_lang['lpn_terrain_filled_ids']='Vifundo hivi vimepata mwinuko: {ids}';
$ec_lang['lpn_terrain_blank_ids']='Vifundo hivi bado havina mwinuko: {ids}';
$ec_lang['lpn_terrain_ids_more']='{ids}, na {n} zaidi';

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
$ec_lang['lpn_analyze_menu']='Changanua';
$ec_lang['lpn_analyze_menu_tip']='Uchambuzi unaoendesha mtandao kwenye nakala: mtiririko wa moto kwenye kila muunganiko, upotevu wa kila bomba, pampu, na vali, na mahitaji yaliyopandishwa au kushushwa.';
$ec_lang['lpn_ff_menu']='Uchambuzi wa mtiririko wa moto…';
$ec_lang['lpn_ff_menu_tip']='Jaribu kila muunganiko uliochaguliwa kwa mtiririko wa moto, na kagua athari kwa mfumo uliobaki';
$ec_lang['lpn_ff_title']='Mtiririko wa moto: uchambuzi';
$ec_lang['lpn_ff_intro']='Kila muunganiko kwa zamu huchota mtiririko wa moto juu ya mahitaji yake yaliyopo. Uendeshaji hutumia nakala ya mtandao katika hatua ya muda iliyo kwenye skrini, hivyo hakuna kinachobadilika kwenye mradi.\n\nMradi ukiwa na uigaji wa kipindi kirefu, Hatua ya kuripoti inayojaribiwa huchagua hali: hatua ya muda iliyo kwenye skrini, hatua ya kuripoti iliyochaguliwa, hatua ya kuripoti yenye shinikizo la chini kabisa kati ya miunganiko iliyojaribiwa, au kila hatua ya kuripoti. Chaguo la mwisho huendesha uchunguzi katika kila hatua ya kuripoti kwa viwango vya matanki, miundo ya mahitaji, na hali za viungo za hatua hiyo, na huonyesha kila muunganiko katika hatua yake mbaya zaidi, hatua yenye mtiririko wa chini kabisa unaopatikana, kwenye safu wima ya Hatua ya mtiririko wa chini kabisa.\n\nMtiririko wa moto kwa kawaida hujaribiwa kwa mahitaji ya siku ya juu kabisa, kwa hiyo weka mtandao katika hali hiyo kwanza.\n\nKila muunganiko unaojaribiwa huchukua takriban suluhisho 16 za mtandao mzima, kwa hiyo mfumo mkubwa huchukua dakika kadhaa: chagua miunganiko kabla ya kuendesha, na simamisha wakati wowote ili kuhifadhi matokeo ya sehemu.';
$ec_lang['lpn_ff_scope']='Miunganiko ya kujaribu';
$ec_lang['lpn_ff_all']='Miunganiko yote';
$ec_lang['lpn_ff_selected']='Miunganiko iliyochaguliwa';
$ec_lang['lpn_ff_no_junctions']='Mradi huu bado hauna miunganiko, hivyo hakuna cha kujaribu.';
$ec_lang['lpn_ff_no_selection']='Hakuna miunganiko iliyochaguliwa. Chagua miunganiko au chagua chaguo la Yote.';
$ec_lang['lpn_ff_skipped']='Vipengele {n} vilivyoteuliwa si miunganiko, hivyo havikujaribiwa.';
$ec_lang['lpn_ff_required']='Mtiririko wa moto unaohitajika';
$ec_lang['lpn_ff_required_tip']='Mtiririko unaohitajika kwenye hydranti kwa mujibu wa kanuni ya moto inayotumika au mamlaka ya zimamoto. Kila muunganiko hujaribiwa dhidi ya thamani hii isipokuwa mtiririko wa moto unaohitajika umeandikwa kwa muunganiko huo.';
$ec_lang['lpn_ff_required_own']='Miunganiko yenye mtiririko wa moto unaohitajika wake hujaribiwa dhidi ya thamani hiyo badala yake. Idadi yake: {n}.';
$ec_lang['lpn_ff_required_node_tip']='Mtiririko wa moto unaohitajika kwenye muunganiko huu kwa matumizi ya ardhi unayohudumia, kutoka kanuni ya moto inayotumika au mamlaka ya zimamoto. Uache wazi ili kujaribu muunganiko dhidi ya thamani iliyo kwenye kisanduku cha Mtiririko wa moto: uchambuzi.';
$ec_lang['lpn_ff_residual']='Shinikizo linalobaki la kushikilia';
$ec_lang['lpn_ff_residual_tip']='Shinikizo ambalo muunganiko lazima liendelee kushikilia wakati unatoa mtiririko wa moto. AWWA M31 na NFPA 291 hutumia psi 20 (kPa 140).';
$ec_lang['lpn_ff_design']='Ukaguzi wa kubuni (athari kwenye mfumo)';
$ec_lang['lpn_ff_design_tip']='Swali tofauti na kama muunganiko unaweza kutoa mtiririko: mtiririko huo ukichotwa hapo, je, muunganiko mwingine wowote unashuka chini ya shinikizo lake la chini kabisa au bomba lolote linazidi kikomo chake cha kasi? Ukaguzi huu hauhitaji ukokotoaji wa ziada.';
$ec_lang['lpn_ff_design_off']='Hakuna';
$ec_lang['lpn_ff_design_all']='Yote';
$ec_lang['lpn_ff_design_selected']='Iliyochaguliwa';
$ec_lang['lpn_ff_design_no_selection']='Upeo wa ukaguzi wa muundo umewekwa kuwa Iliyochaguliwa, lakini hakuna vipengele vilivyochaguliwa. Chagua vipengele kwenye ramani au chagua Yote.';
$ec_lang['lpn_ff_minpressure']='Shinikizo la chini kabisa la mfumo linaloruhusiwa';
$ec_lang['lpn_ff_minpressure_tip']='Muunganiko unaoshuka chini ya hili wakati mwingine unachota mtiririko wake wa moto huripotiwa kama tatizo la kubuni.';
$ec_lang['lpn_ff_maxvelocity']='Kasi ya juu kabisa inayoruhusiwa';
$ec_lang['lpn_ff_maxvelocity_tip']='Bomba linaloendesha juu ya hili wakati mtiririko wa moto unachotwa huripotiwa kama tatizo la kubuni.';
// HOW HYDRANT LOSSES ARE ACCOUNTED FOR, STATED IN THE INTERFACE rather than left to be assumed
// (Tom, 2026-08-25: "I want to be very explicit and transparent... about how we account if at all
// for hydrant losses beyond the node."). IT LEADS WITH THE METHOD, NOT WITH THE ABSENCE: Tom read
// the first wording as "no losses are accounted for at the raw node", which is a hole in the tool
// rather than the deliberate and standard choice it actually is.
$ec_lang['lpn_ff_accounting']='Shinikizo linaigwa kwenye muunganiko wenyewe, ambayo ndiyo mbinu ya kawaida. Hydranti, bomba lake la pembeni, na mdomo wake havijaigwa, na shinikizo kwenye mdomo ni dogo kuliko kwenye kifundo.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_native']='Kitatuzi kilichojengwa ndani kinatumika.';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_engine_epanet']='Injini ya EPANET inatumika.';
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
$ec_lang['lpn_ff_run_title']='Utendeshaji wa mtiririko wa moto';
$ec_lang['lpn_ff_calculate']='Endesha';
$ec_lang['lpn_ff_stop']='Simamisha';
$ec_lang['lpn_ff_working']='Inafanya kazi: {done} kati ya {total} miunganiko.';
$ec_lang['lpn_ff_stopped']='Imesimama baada ya {done} kati ya {total} miunganiko. Matokeo yaliyo chini ni yale yaliyokwisha kamilika.';
$ec_lang['lpn_ff_cost']='Utendeshaji huu ulitatua mtandao wote mara {solves}.';
// The results are about the network as it stood when the run finished. Opening a different network
// still clears them; an edit to THIS one no longer does (Tom, 2026-09-21) -- the user decides when
// to look at fresh rings, with the Clear button below for whenever they want to do it themselves.
$ec_lang['lpn_ff_stale']='Mchoro umebadilika, hivyo matokeo ya mtiririko wa moto yamefutwa. Uendeshe tena.';
// Clears the rings on purpose -- the reader's own decision, not news the page has to break to them.
$ec_lang['lpn_ff_clear']='Futa pete';
// **COUNTED THE SAME WAY THE ROWS ARE READ, or the summary contradicts the table above it.** The
// two failure modes are independent -- a junction can miss its fire flow AND pull its neighbours
// down -- so these three do not add up to the number of junctions, and that is correct rather than
// a rounding slip. Said as three separate facts for that reason.
$ec_lang['lpn_ff_summary']='Miunganiko {clean} ilipita ukaguzi wote. Miunganiko {fire} ilishindwa mtiririko wa moto. Miunganiko {design} iliathiri mfumo uliobaki.';
$ec_lang['lpn_ff_summary_error']='Miunganiko iliyoshindwa kutatuliwa ({n}).';
// ONE WIDE TABLE, NOT TWO REPORTS (Tom, 2026-08-30, with a competitor's own table in front of him:
// "Normally they are kind of wide and they include the information from both tables in one table.")
// One run has always produced one result set holding both answers per junction, so two headings
// were this page showing its own architecture rather than the answer.
//
// THE HEADINGS ARE OURS, NOT THE COMPETITOR'S. Every column below is the MEANING of one of theirs
// written in this page's own words, and each is kept as narrow as the meaning allows: column width
// is king, and mid-word wrap is cheaper than a wide column.
$ec_lang['lpn_ff_report_all']='Kila muunganiko uliojaribiwa';
$ec_lang['lpn_ff_col_junction']='Muunganiko';
$ec_lang['lpn_ff_col_static']='Shinikizo tuli';
// Edited by TGH 2026-09-07
$ec_lang['lpn_ff_col_static_tip']='Shinikizo kwenye muunganiko huu kabla ya mtiririko wowote wa moto kutolewa, huku mahitaji ya kawaida ya mfumo bado yakiendelea. Hakuna kinachozimwa ili kukipima, hivyo hili si shinikizo la mtiririko-sifuri kwa mfumo; ni shinikizo lile lile ambalo ramani inaonyesha kwenye muunganiko huu. AWWA M31 na NFPA 291 zote mbili huita usomaji huu shinikizo tuli, na ndipo jaribio la mtiririko wa moto linapoanzia.';
$ec_lang['lpn_ff_col_available']='Mtiririko unaopatikana';
$ec_lang['lpn_ff_col_required']='Mtiririko unaohitajika';
$ec_lang['lpn_ff_col_residual']='Lililobaki';
$ec_lang['lpn_ff_col_atrequired']='Shinikizo kwa mtiririko unaohitajika';
$ec_lang['lpn_ff_col_affected']='Athari mbaya zaidi';
$ec_lang['lpn_ff_col_limit']='Kikomo cha kubuni';
// **THE CELL THAT SAYS THE QUESTION WAS NEVER ASKED.** A junction that cannot deliver the required
// flow is never checked for what it would pull down, because the design question is not asked at a
// flow that cannot be drawn (js/lpn-fireflow.js). That cell used to print the same dash a PASSING
// junction prints, where the dash means "checked, and nothing was pulled down" -- good news drawn
// as no news.
$ec_lang['lpn_ff_not_checked']='Haikukaguliwa';
// **THE CELL FOR A JUNCTION THAT FAILED BEFORE THE TEST BEGAN.** If the residual is already unmet
// with nothing drawn, no fire flow test is run at all -- there is no available flow, no residual at
// it and no pressure at the required flow, because none of those was ever measured. A dash said
// that in a way nobody could read. Tom, 2026-09-02: *"I agree that a word or two is better."*
$ec_lang['lpn_ff_static_failed']='Tuli ilishindwa, hivyo haikukaguliwa';
// **THE LAST COLUMN NAMES WHAT WENT WRONG RATHER THAN GRADING THE JUNCTION** (Tom, 2026-09-02:
// *"What if we call it Failure modes and it can have two words, Fire and Design?"*). The two are
// independent: a junction can fail to deliver its fire flow AND pull its neighbours down, and the
// old single verdict could only name one of them.
$ec_lang['lpn_ff_col_modes']='Aina za kushindwa';
$ec_lang['lpn_ff_mode_fire']='Moto';
$ec_lang['lpn_ff_mode_design']='Kubuni';
// Nothing went wrong. A word, not a blank: a blank in this column would read as "not tested".
$ec_lang['lpn_ff_mode_none']='Hakuna';
$ec_lang['lpn_ff_col_solves']='Utatuzi';
// Which criterion the junction broke while drawing the required flow. A junction that broke nothing
// shows a dash, never one of these words.
$ec_lang['lpn_ff_limit_both']='Shinikizo na kasi';
$ec_lang['lpn_ff_atleast']='zaidi ya {flow}';
$ec_lang['lpn_ff_more']='na {n} zaidi zilizoathirika';
// Split from `lpn_ff_more` 2026-09-02 (Task 573 Wave 0). One string counted affected assets in
// the Worst effect cell and undisplayed junctions under the table; a gendered language must
// agree with one noun and would have been wrong at the other call site.
$ec_lang['lpn_ff_rows_more']='Miunganiko {n} zaidi haionyeshwi.';
$ec_lang['lpn_ff_rows_more_links']='Viungo visivyoonyeshwa: {n}.';
$ec_lang['lpn_ff_design_none']='Mtiririko wa moto wa kila muunganiko uliojaribiwa ukichotwa kwa zamu, hakuna kitu katika upeo wa ukaguzi wa muundo kilichozidi vikomo vyake.';
$ec_lang['lpn_ff_design_off_note']='Athari kwenye mfumo uliobaki haikukaguliwa katika utendeshaji huu.';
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
$ec_lang['lpn_ff_iso']='Insurance Services Office (ISO) hutambua hydranti moja kwa kiwango cha juu cha {flow}. Kikomo hicho hakitumiki hapa, kwa sababu muunganiko unaweza kuwakilisha hydranti zaidi ya moja.';
// Every way a junction can fail to produce a number is named. None of them is ever shown as a flow
// of zero: "there is no available fire flow" and "the available fire flow is zero" are different
// facts, and only the first one is ever true.
$ec_lang['lpn_ff_err_at_rest']='Tayari chini ya kinachopaswa kubaki kabla ya mtiririko wowote wa moto kuchotwa';
$ec_lang['lpn_ff_err_converge']='Mtandao haukupata suluhisho.';
$ec_lang['lpn_ff_err_solve']='Kitatuzi kiliripoti hitilafu na hakikutoa jibu.';
$ec_lang['lpn_ff_err_not_junction']='Si muunganiko';
$ec_lang['lpn_ff_err_unknown']='Hakuna matokeo. Msimbo wa hitilafu: {code}';

// ---- Water > Criticality analysis (Tom, 2026-09-30) -------------------------------------------
//
// Break each asset in turn, on a copy, and report what the system loses. "Criticality analysis" is
// the industry's term (WaterGEMS, InfoWater); EPANET has no such tool and no word for it. The run
// dialog, Run, Stop, the engine sentence and the cost line are fire flow's own keys.
//
// {n}, {done} and {total} are whole numbers; {pressure} is a pressure with its unit.
$ec_lang['lpn_crit_menu']='Uchambuzi wa umuhimu…';
$ec_lang['lpn_crit_menu_tip']='Ondoa kila bomba, pampu, na vali kutoka kwenye mtandao kwa zamu na ripoti athari kwa mfumo.';
$ec_lang['lpn_crit_title']='Umuhimu: uchambuzi';
$ec_lang['lpn_crit_intro']='Kila kipengele huondolewa kwenye mtandao kwa zamu, na mtandao hutatuliwa katika hatua ya muda iliyo kwenye skrini kwenye senario inayotumika. Hakuna kinachobadilika kwenye mradi; uendeshaji wote hufanywa kwenye nakala.\n\nMradi ukiwa na uigaji wa kipindi kirefu, Hatua ya kuripoti inayojaribiwa inaweza kuwekwa kuwa Uendeshaji mzima. Kila kukatika kisha huigwa katika uendeshaji mzima, na jedwali huripoti shinikizo la chini kabisa na hatua ya kuripoti linapotokea, saa ambazo muunganiko wowote hukaa chini ya shinikizo la chini linaloruhusiwa, hatua ya kuripoti ambapo tanki hukwisha maji kwanza, na mahitaji makubwa zaidi yasiyohudumiwa katika uendeshaji. Shinikizo la chini kabisa husomwa kabla ya tanki kukwisha maji tu.';
$ec_lang['lpn_crit_scope']='Viungo vya kuvunja';
$ec_lang['lpn_crit_scope_tip']='Mabomba, pampu, na vali zote, au zile zilizoteuliwa kwenye ramani pekee. Chagua kundi kabla ya kuendesha.';
$ec_lang['lpn_crit_scope_all']='Viungo vyote';
$ec_lang['lpn_crit_scope_selected']='Viungo vilivyoteuliwa';
$ec_lang['lpn_crit_minpressure']='Shinikizo la chini kabisa linaloruhusiwa';
$ec_lang['lpn_crit_minpressure_tip']='Hii ni namba ileile ya kisanduku cha Shinikizo la chini kabisa la mfumo linaloruhusiwa cha Mtiririko wa moto: uchambuzi. Kuibadilisha hapa kunaibadilisha huko.';
$ec_lang['lpn_crit_col_asset']='Kipengele';
$ec_lang['lpn_crit_col_unserved']='Mahitaji yasiyohudumiwa';
$ec_lang['lpn_crit_col_cutoff']='Miunganiko iliyokatwa';
$ec_lang['lpn_crit_col_below']='Miunganiko chini ya kiwango cha chini';
$ec_lang['lpn_crit_summary']='Vipengele vinavyoacha mahitaji bila kuhudumiwa, muunganiko bila usambazaji, au muunganiko chini ya {pressure} ({n} kati ya {total}).';
$ec_lang['lpn_crit_baseline_below']='Miunganiko ambayo tayari iko chini yake bila kitu kilichovunjwa: {n}. Haihesabiwi.';
$ec_lang['lpn_crit_working']='Inafanya kazi: vipengele {done} kati ya {total}.';
$ec_lang['lpn_crit_stopped']='Imesimama baada ya vipengele {done} kati ya {total}. Matokeo yaliyo chini ni yale yaliyokwisha kamilika.';
$ec_lang['lpn_crit_no_selection']='Hakuna viungo vilivyochaguliwa. Chagua viungo au chagua Viungo vyote.';
$ec_lang['lpn_crit_no_links']='Mradi huu bado hauna viungo, hivyo hakuna cha kuvunja.';
$ec_lang['lpn_crit_busy']='Uchambuzi mwingine unaendelea. Usimamishe, au subiri ukamilike.';
$ec_lang['lpn_crit_skipped']='Vipengele {n} vilivyoteuliwa si viungo, hivyo havikuvunjwa.';
$ec_lang['lpn_crit_stale']='Mchoro umebadilika, hivyo matokeo ya umuhimu yamefutwa. Uendeshe tena.';
$ec_lang['lpn_crit_skipdead']='Ruka miisho iliyokufa';
$ec_lang['lpn_crit_skipdead_tip']='Kiungo cha mwisho uliokufa ni kile ambacho kuondolewa kwake kunakata miunganiko inayoweza kufikiwa kupitia kwake pekee, bila hifadhi ya maji wala tanki upande wa pili. Hasara yake ni kila kitu kilicho zaidi yake, kwa hiyo hakitatuliwi. Muhtasari unasema vingapi vilirukwa.';
$ec_lang['lpn_crit_skipped_dead']='Viungo vya mwisho uliokufa vilivyorukwa: {n}. Kila kimoja hukata kila kitu kilicho zaidi yake.';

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
$ec_lang['lpn_ds_menu']='Upimaji wa mahitaji…';
$ec_lang['lpn_ds_menu_tip']='Zidisha mahitaji kwenye nakala ya mtandao na uone shinikizo na kasi, au tafuta kipimo kikubwa zaidi cha mahitaji ambacho mfumo unaweza kubeba.';
$ec_lang['lpn_ds_title']='Mahitaji: upimaji';
$ec_lang['lpn_ds_intro']='Bonyeza kitufe cha Endesha ili kuzidisha mahitaji kwenye miunganiko iliyochaguliwa kwa kipimo cha mahitaji na kuona shinikizo na kasi.\n\nBonyeza kitufe cha Tafuta ili kupata kipimo kikubwa zaidi cha mahitaji, hadi {step} iliyo karibu zaidi, ambacho miunganiko hii yote hudumisha angalau shinikizo la chini kabisa linaloruhusiwa; hutafuta kuanzia 0 hadi {max}.\n\nZote mbili hufanya kazi kwenye nakala ya mtandao, iliyotatuliwa katika hatua ya muda iliyo kwenye skrini katika senario inayotumika, kwa hiyo hakuna kinachobadilika kwenye mradi wako. Kwa chaguo-msingi ni hatua ya muda iliyo kwenye skrini pekee inayopimwa, na viwango na hali huchukuliwa kutoka kwake. Mradi ukiwa na uigaji wa kipindi kirefu, weka Hatua ya kuripoti inayojaribiwa kuwa Uendeshaji mzima ili kupima mahitaji katika uendeshaji mzima: kila hatua ya kuripoti inahukumiwa, tanki linalokwisha maji hufeli kipimo, na jibu hutaja hatua ya kuripoti yenye kikomo.';
$ec_lang['lpn_ds_scope']='Miunganiko ya kupimwa';
$ec_lang['lpn_ds_head_scale']='Pima mahitaji';
$ec_lang['lpn_ds_multiplier']='Kipimo cha mahitaji';
$ec_lang['lpn_ds_multiplier_tip']='Kigawo ambacho kila mahitaji huzidishwa nacho; 1.5 ni ongezeko la asilimia 50. Hutumika pamoja na kigawo cha mahitaji cha senario inayotumika, ambacho tayari kiko kwenye mahitaji, na hakihifadhiwi kamwe kwenye mradi.';
$ec_lang['lpn_ds_head_search']='Mfumo unaweza kubeba kipimo gani cha mahitaji?';
$ec_lang['lpn_ds_head_search_selected']='Miunganiko hii inaweza kubeba kipimo gani cha mahitaji?';
$ec_lang['lpn_ds_outside_below']='Kwa kipimo cha mahitaji cha {m}, miunganiko isiyochaguliwa iliyo chini ya {pressure}: {n} ({ids}). Haizuii jibu hili.';
$ec_lang['lpn_ds_holds_max']='✓ Kila muunganiko hudumisha {pressure} hadi kipimo cha mahitaji cha {max}, kiwango cha juu cha utafutaji.';
$ec_lang['lpn_ds_below_zero']='⚠ Angalau muunganiko mmoja uko chini ya {pressure} hata mahitaji yaliyopimwa yakiwa sifuri.';
$ec_lang['lpn_ds_found']='✓ Kila muunganiko uliokaguliwa hudumisha angalau {pressure} hadi kipimo cha mahitaji cha {m}.';
$ec_lang['lpn_ds_found_below']='⚠ Mahitaji kama yalivyoingizwa (kipimo cha mahitaji cha 1) yanamwacha angalau muunganiko mmoja chini ya {pressure}. Kipimo kikubwa zaidi cha mahitaji kinachodumisha kila muunganiko kwenye {pressure} au zaidi ni {m}.';
$ec_lang['lpn_ds_search_stopped']='Utafutaji ulisimamishwa kabla ya kupata jibu.';
$ec_lang['lpn_ds_lowest_at']='Kwa kipimo cha mahitaji cha {m}, shinikizo la chini kabisa ni {pressure}, kwenye muunganiko {id}.';
$ec_lang['lpn_ds_nosolve_at']='Kwa kipimo cha mahitaji cha {m}, mtandao haukutoa jibu. {reason}';
$ec_lang['lpn_ds_scale_ok']='✓ Kwa kipimo cha mahitaji cha {m}, kila muunganiko hudumisha {pressure}.';
$ec_lang['lpn_ds_scale_below']='⚠ Kwa kipimo cha mahitaji cha {m}, miunganiko iliyo chini ya {pressure}: {n}.';
$ec_lang['lpn_ds_scaled_selected']='Miunganiko iliyopimwa na kukaguliwa: {n}.';
$ec_lang['lpn_ds_head_lowest']='Shinikizo la chini kabisa';
$ec_lang['lpn_ds_head_velocity']='Kasi za juu kabisa';
$ec_lang['lpn_ds_col_link']='Kiungo';
$ec_lang['lpn_ds_col_scaled']='Imepimwa';
$ec_lang['lpn_ds_col_scaled_tip']='Mahitaji yakiwa yamezidishwa kwa kipimo cha mahitaji.';
$ec_lang['lpn_ds_col_unscaled']='Haijapimwa';
$ec_lang['lpn_ds_col_unscaled_tip']='Mahitaji yakiwa kama yalivyo katika senario inayotumika kwenye hatua hii ya muda, thamani ile ile inayoonyeshwa na ramani.';
$ec_lang['lpn_ds_no_junctions']='Mradi huu bado hauna miunganiko, kwa hiyo hakuna mahitaji ya kupima.';
$ec_lang['lpn_ds_skipped']='Vipengele vilivyochaguliwa ambavyo si miunganiko, vimeachwa kama vilivyo: {n}.';
$ec_lang['lpn_ds_bad_multiplier']='Andika kipimo cha mahitaji cha sifuri au zaidi, kama 1.5.';
$ec_lang['lpn_ds_stale']='Mchoro umebadilika, kwa hiyo matokeo ya upimaji wa mahitaji yameondolewa. Liendeshe tena.';
$ec_lang['lpn_analyze_at_time']='Hatua ya muda: {time}.';
$ec_lang['lpn_analyze_time_moved']='⚠ Hii ilikokotolewa saa {time}, na saa sasa iko {now}. Iendeshe tena kwa hatua ya muda iliyo kwenye skrini.';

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
$ec_lang['lpn_file_import_survey']='Nukta zilizopimwa…';
$ec_lang['lpn_file_import_survey_tip']='Soma orodha ya nukta zilizopimwa kutoka kwenye faili la maandishi na utengeneze muunganiko mmoja kwenye kila nukta, ukichukua mipangilio ya kipengele kipya kwa kila kitu ambacho faili halitaji. Hakuna mabomba yanayochorwa isipokuwa uweke alama kwenye Soma maelezo kama misimbo ya uwandani, na kila safu mlalo inayorukwa huripotiwa. Viwianishi husomwa katika mfumo wa kuratibu ambao mradi huu tayari unautumia, ukiwa umewekewa marejeleo ya kijiografia au la.';
// GeoJSON import of Shapes (Task 779). Only points, lines and polygons come in, as Shapes; the
// network is imported from an EPANET file. Every feature not imported is named in the report.
$ec_lang['lpn_file_import_shapes']='Faili la GeoJSON…';
$ec_lang['lpn_file_import_shapes_tip']='Soma nukta, mistari, na poligoni za faili la GeoJSON kwenye mradi huu kama Vielelezo. Vipengele vya mtandao vilivyomo kwenye faili haviletwi; leta mtandao kwa Faili, Leta, Mtandao, Faili la EPANET au Faili, Leta, Mtandao, Faili la GeoJSON. Mradi lazima uwe umerejelewa kijiografia au uwe na mfumo wa kuratibu ulioelezwa.';
$ec_lang['lpn_file_import_gjnet']='Faili la GeoJSON…';
$ec_lang['lpn_file_import_gjnet_tip']='Fungua faili la GeoJSON kama mradi mpya. Nukta huletwa kama miunganiko, hifadhi za maji, au matanki, na mistari kama mabomba. Faili lililohamishwa kutoka ukurasa huu husomwa kama lilivyoandikwa; kwa faili lingine lolote, hatua moja huoanisha sehemu zake na sifa na vipimo.';
$ec_lang['lpn_gjnet_refuse_crs']='{file} linataja mfumo wa viwianishi {crs}. Nafasi za GeoJSON ni latitudo na longitudo za WGS 84 (RFC 7946), na ukurasa huu haubadilishi faili la GeoJSON kutoka mfumo mwingine. Hamisha safu kutoka GIS katika EPSG:4326 (WGS 84), kisha uleta faili hilo.';
$ec_lang['lpn_gjnet_refuse_empty']='{file} halina nukta wala mistari.';
$ec_lang['lpn_gjnet_target_node_type']='Aina ya kifundo';
$ec_lang['lpn_gjnet_target_custom']='Sifa maalum';
$ec_lang['lpn_gjnet_target_skip']='Usilete';
$ec_lang['lpn_gjnet_points_heading']='Sehemu za nukta (miunganiko, hifadhi za maji, na matanki)';
$ec_lang['lpn_gjnet_lines_heading']='Sehemu za mistari (mabomba)';
$ec_lang['lpn_gjnet_no_fields']='Vitu hivi havina sehemu za sifa.';
$ec_lang['lpn_gjnet_col_field']='Sehemu';
$ec_lang['lpn_gjnet_col_example']='Mfano';
$ec_lang['lpn_gjnet_col_fills']='Hujaza';
$ec_lang['lpn_gjnet_col_unit']='Kipimo';
$ec_lang['lpn_gjnet_beta']='Beta: maoni yanaombwa';
$ec_lang['lpn_gjnet_beta_tip']='Uletaji huu umejaribiwa kwenye faili chache tu kutoka programu za GIS. Ili kuripoti tatizo au kupendekeza badiliko, bonyeza {button} kwenye ukurasa na ueleze faili.';
$ec_lang['lpn_gjnet_intro']='Nukta {points} na mistari {lines} zimepatikana. Nukta huletwa kama miunganiko, hifadhi za maji, au matanki, na mistari kama mabomba. Chagua sifa ambayo kila sehemu hujaza na kipimo cha kila namba.';
$ec_lang['lpn_gjnet_other']='Vitu {n} si nukta wala mistari na havitaletwa; ripoti inavitaja.';
$ec_lang['lpn_gjnet_tolerance']='Ustahimilivu wa kuunganisha (m)';
$ec_lang['lpn_gjnet_tolerance_tip']='Mwisho wa mstari ulio ndani ya umbali huu kutoka kwenye nukta, au kutoka mwisho mwingine wa mstari, huunganishwa nayo. Mwisho wa mstari ulio mbali zaidi ya hapo kutoka kila nukta hupata muunganiko mpya.';
$ec_lang['lpn_gjnet_working']='Inaleta {file}…';
$ec_lang['lpn_gjnet_title']='Leta mtandao wa GeoJSON: {file}';
$ec_lang['lpn_gjnet_report_lead']='Kila badiliko lililofanywa wakati wa kuleta, na kila kitu ambacho hakikuletwa, kimeorodheshwa hapa chini pamoja na sababu:';
$ec_lang['lpn_gjnet_and_more']='na {n} zaidi';
$ec_lang['lpn_gjnet_note_crs']='Faili linataja mfumo wa viwianishi {crs}, ambao ni latitudo na longitudo za WGS 84, mfumo ambao RFC 7946 inauhitaji. Nafasi zilisomwa kama zilivyotajwa.';
$ec_lang['lpn_gjnet_note_crs_nad83']='Faili linataja NAD83 (EPSG:4269). Nafasi zake zilisomwa kama WGS 84, jambo linaziweka ndani ya takriban m 1 hadi 2 kutoka mahali NAD83 inapoziweka.';
$ec_lang['lpn_gjnet_note_skip_geometry']='Haikuletwa: kitu si nukta wala mstari.';
$ec_lang['lpn_gjnet_note_skip_kind']='Haikuletwa: kitu hakitaji node_type wala link_type.';
$ec_lang['lpn_gjnet_note_skip_position']='Haikuletwa: nafasi si latitudo na longitudo halali.';
$ec_lang['lpn_gjnet_note_skip_id']='Haikuletwa: jina si kitambulisho halali, au kipengele kingine cha aina hiyo hiyo kinalo.';
$ec_lang['lpn_gjnet_note_skip_no_node']='Haikuletwa: kifundo cha mwanzo au mwisho kilichotajwa hakimo kwenye faili.';
$ec_lang['lpn_gjnet_note_skip_loop']='Haikuletwa: ncha zote mbili za mstari huunganisha kwenye kifundo kimoja.';
$ec_lang['lpn_gjnet_note_id_new']='Vitu hivi havitaji kitambulisho halali na vilipewa kitambulisho kilichoonyeshwa kwenye mabano.';
$ec_lang['lpn_gjnet_note_id_dup']='Vitambulisho hivi vimetajwa na zaidi ya kitu kimoja cha aina hiyo hiyo. Kila kitu cha baadaye kilipewa kitambulisho kilichoonyeshwa kwenye mabano.';
$ec_lang['lpn_gjnet_note_unmapped_id_point']='Hakuna sehemu iliyochaguliwa kwa kitambulisho cha nukta, kwa hiyo kila kifundo kilicholetwa kutoka nukta kilipewa kitambulisho.';
$ec_lang['lpn_gjnet_note_unmapped_id_line']='Hakuna sehemu iliyochaguliwa kwa kitambulisho cha mstari, kwa hiyo kila bomba lilipewa kitambulisho.';
$ec_lang['lpn_gjnet_note_skip_short']='Haikuletwa: mstari unahitaji angalau nafasi mbili.';
$ec_lang['lpn_gjnet_note_elev_taken']='Vifundo hivi havitaji mwinuko. Kila kimoja kilipewa mwinuko wa kifundo kilichoonyeshwa kwenye mabano: kwa muunganiko ulioongezwa kwenye mwisho wa mstari, kifundo kilicho mwisho mwingine wa bomba lake, vinginevyo kifundo cha karibu zaidi kinachotaja mwinuko.';
$ec_lang['lpn_gjnet_note_default_elev_added']='Miunganiko hii iliongezwa kwenye ncha za mistari na ina mwinuko wa chaguo-msingi, {value}, kwa sababu hakuna kifundo kwenye faili kinachotaja mwinuko.';
$ec_lang['lpn_gjnet_note_demand_kept']='Hifadhi ya maji au tanki haina mahitaji, kwa hiyo mahitaji yaliyotajwa kwenye vifundo hivi yalihifadhiwa kama sifa maalum {key}.';
$ec_lang['lpn_gjnet_note_parts']='Mistari hii yenye sehemu nyingi ina sehemu ambazo hazijaunganishwa na ililetwa kama bomba moja kwa kila sehemu.';
$ec_lang['lpn_gjnet_note_parts_points']='Vitu hivi vyenye nukta nyingi vililetwa kama kifundo kimoja kwa kila nukta.';
$ec_lang['lpn_gjnet_note_junction_added']='Miunganiko hii iliongezwa mahali ambapo mwisho wa mstari haupo ndani ya {tol} ya nukta. Kila mmoja una mahitaji ya msingi ya chaguo-msingi.';
$ec_lang['lpn_gjnet_note_end_moved']='Mabomba haya yana mwisho ndani ya {tol} ya nukta au mwisho mwingine wa mstari, lakini si juu yake. Mwisho uliunganishwa nayo; umbali mkubwa zaidi ni {dist}.';
$ec_lang['lpn_gjnet_note_end_on_pipe']='Ncha hizi za mistari ziko juu ya bomba lililoonyeshwa kwenye mabano, lakini si kwenye mwisho wake, na hazijaunganishwa nalo.';
$ec_lang['lpn_gjnet_note_z']='Nukta hizi hutaja kiwianishi cha tatu, ambacho hakikuletwa.';
$ec_lang['lpn_gjnet_note_default_elev']='Vifundo hivi havitaji mwinuko na vina mwinuko wa chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_elev']='Hakuna sehemu iliyochaguliwa kwa mwinuko, kwa hiyo kila kifundo kina mwinuko wa chaguo-msingi, {value}, na urefu wa kiotomatiki hauna tofauti ya mwinuko.';
$ec_lang['lpn_gjnet_note_default_demand']='Miunganiko hii haitaji mahitaji ya msingi na ina mahitaji ya msingi ya chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_demand']='Hakuna sehemu iliyochaguliwa kwa mahitaji ya msingi, kwa hiyo kila muunganiko una mahitaji ya msingi ya chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_default_diameter']='Mabomba haya hayataji kipenyo na yana kipenyo cha chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_diameter']='Hakuna sehemu iliyochaguliwa kwa kipenyo, kwa hiyo kila bomba lina kipenyo cha chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_default_roughness']='Mabomba haya hayataji usuguo na yana usuguo wa chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_unmapped_roughness']='Hakuna sehemu iliyochaguliwa kwa usuguo, kwa hiyo kila bomba lina usuguo wa chaguo-msingi, {value}.';
$ec_lang['lpn_gjnet_note_default_k']='Mabomba haya hayataji mgawo wa upotevu mdogo, kwa hiyo kila moja lina 0, kama katika faili la EPANET lisilotaja.';
$ec_lang['lpn_gjnet_note_unmapped_k']='Hakuna sehemu iliyochaguliwa kwa mgawo wa upotevu mdogo, kwa hiyo kila bomba lina 0, kama katika faili la EPANET lisilotaja.';
$ec_lang['lpn_gjnet_note_default_tank']='Matanki haya yana kina cha maji na kipenyo cha tanki vya chaguo-msingi.';
$ec_lang['lpn_gjnet_note_length_auto']='Mabomba haya hayataji urefu. Kila urefu hukokotolewa kutoka mstari (Kiotomatiki).';
$ec_lang['lpn_gjnet_note_unmapped_length']='Hakuna sehemu iliyochaguliwa kwa urefu, kwa hiyo kila urefu wa bomba hukokotolewa kutoka mstari (Kiotomatiki).';
$ec_lang['lpn_gjnet_note_value_unread']='Thamani hizi si namba au hazitambuliki, na hazikutumika.';
$ec_lang['lpn_gjnet_note_field_skipped']='Sehemu hizi hazikuletwa, kama ilivyochaguliwa.';
$ec_lang['lpn_gjnet_note_field_custom']='Sehemu hizi zililetwa kama sifa maalum.';
$ec_lang['lpn_gjnet_note_results']='Matokeo yaliyomo kwenye faili hayakuletwa. Kokotoa huyakokotoa tena.';
$ec_lang['lpn_gjnet_note_demand_rows']='Miunganiko hii ilikuwa na zaidi ya safu moja ya mahitaji. Faili la GeoJSON hushikilia ya kwanza tu, ambayo ililetwa.';
$ec_lang['lpn_gjnet_note_pipe_type']='Mabomba haya hutaja aina ya bomba iliyoonyeshwa kwenye mabano, ambayo ufafanuzi wake faili la GeoJSON halishikilii. Aina ya bomba haikuletwa; kipenyo na usuguo vilivyotajwa kwenye faili vililetwa.';
$ec_lang['lpn_gjnet_note_pattern_conflict']='Miundo hii imetajwa kwa vizidishi tofauti kwenye vitu tofauti. Uliotajwa kwanza ulitumika.';
$ec_lang['lpn_gjnet_note_end_off_node']='Mstari wa kila kimoja cha viungo hivi hauanzii wala hauishii kwenye kifundo chake. Nafasi ya kifundo ilitumika.';
$ec_lang['lpn_gjnet_note_not_held']='Faili la GeoJSON halishikilii vidhibiti, kanuni, mipangilio ya muda, vipengee vya Maandishi, chaguo za EPANET, wala maktaba za aina ya bomba, viungio, na mkondo wa ufanisi, kwa hiyo hakuna kati ya hivi kilicholetwa.';
$ec_lang['lpn_geojson_import_done']='Vielelezo {n} vimeletwa kutoka {file}.';
$ec_lang['lpn_geojson_import_done_one']='Kielelezo kimoja kimeletwa kutoka {file}.';
$ec_lang['lpn_geojson_import_renamed']='Majina ya vitu {n} hayawezi kutumika kama vitambulisho vya Vielelezo. Kila Kielelezo kilipewa kitambulisho kingine na kinabaki na jina la kitu chake: {list}.';
$ec_lang['lpn_geojson_import_renamed_one']='Jina moja la kitu haliwezi kutumika kama kitambulisho cha Kielelezo. Kielelezo kilipewa kitambulisho kingine na kinabaki na jina la kitu chake: {list}.';
$ec_lang['lpn_geojson_import_skipped']='Vitu {n} havikuletwa: {list}.';
$ec_lang['lpn_geojson_import_skipped_one']='Kitu kimoja hakikuletwa: {list}.';
$ec_lang['lpn_geojson_import_why_network']='kipengele cha mtandao';
$ec_lang['lpn_geojson_import_why_geometry']='si nukta, mstari, wala poligoni';
$ec_lang['lpn_geojson_import_why_position']='nafasi si latitudo na longitudo halali';
$ec_lang['lpn_geojson_import_holes']='Mashimo {n} ya poligoni hayakuletwa. Kielelezo kina mpaka mmoja.';
$ec_lang['lpn_geojson_import_holes_one']='Shimo moja la poligoni halikuletwa. Kielelezo kina mpaka mmoja.';
$ec_lang['lpn_geojson_import_parts']='Vitu {n} vya sehemu nyingi vimeletwa kama Kielelezo kimoja kwa kila sehemu.';
$ec_lang['lpn_geojson_import_parts_one']='Kitu kimoja cha sehemu nyingi kimeletwa kama Kielelezo kimoja kwa kila sehemu.';
$ec_lang['lpn_geojson_import_local']='Nafasi za GeoJSON ni latitudo na longitudo, na mradi huu hauna mahali duniani ambapo zinaweza kubadilishwa kwenda. Uwekee marejeleo ya kijiografia kwanza kwa Ramani, Ramani ya dunia, Ambatisha, kisha leta tena.';
$ec_lang['lpn_geojson_import_unreadable']='{file} si faili la GeoJSON: {detail}';
$ec_lang['lpn_file_import_dxf']='Faili la DXF…';
$ec_lang['lpn_file_import_dxf_tip']='Soma nukta, mistari, na mistari mingi ya faili la DXF la ASCII kwenye mradi huu kama Vielelezo, huku jina la kila tabaka likihifadhiwa kama sifa. Huluki nyingine huhesabiwa na kuorodheshwa, haziletwi. Viwianishi husomwa kama X na Y za mradi huu, bila ubadilishaji.';
$ec_lang['lpn_file_import_shp']='Faili la shapefile…';
$ec_lang['lpn_file_import_shp_tip']='Soma nukta, mistari, na poligoni za shapefile ya ESRI kwenye mradi huu kama Vielelezo, huku safu wima za sifa zikihifadhiwa kama sifa. Chagua .zip, au .shp pamoja na .shx, .dbf, na .prj zake (shikilia Ctrl au Shift ili kuchagua kadhaa). Viwianishi vilivyo katika mfumo wa kuratibu tofauti na wa mradi hubadilishwa, na taarifa inasema hivyo.';
$ec_lang['lpn_dxf_import_skipped']='Huluki {n} hazikuletwa: {list}.';
$ec_lang['lpn_dxf_import_skipped_one']='Huluki moja haikuletwa: {list}.';
$ec_lang['lpn_dxf_import_inblocks']='ndani ya fasili za vizuizi';
$ec_lang['lpn_dxf_import_bulge']='Mistari mingi {n} ina sehemu za tao, ambazo zililetwa kama sehemu zilizonyooka kati ya kona zake.';
$ec_lang['lpn_dxf_import_bulge_one']='Mstari mmoja mwingi una sehemu za tao, ambazo zililetwa kama sehemu zilizonyooka kati ya kona zake.';
$ec_lang['lpn_dxf_import_units']='Mchoro unataja vitengo vyake kuwa {theirs} na mradi huu unatumia {ours}. Namba hazikubadilishwa.';
$ec_lang['lpn_dxf_import_refuse_geo']='Mchoro wa DXF ni tambarare, na mradi huu uko katika latitudo na longitudo, kwa hiyo viwianishi vya {file} havina mahali ndani yake. Tumia Badilisha kama… kunakili mradi kwenye mfumo wa kuratibu, kisha leta tena.';
$ec_lang['lpn_dxf_import_unreadable']='{file} si faili la DXF la ASCII.';
$ec_lang['lpn_dxf_import_binary']='{file} ni DXF ya jozi (binary). Ihifadhi kutoka programu yako ya CAD kama DXF ya ASCII, kisha leta tena.';
$ec_lang['lpn_shapes_import_frame']='Viwianishi vilisomwa kama {frame}, bila ubadilishaji.';
$ec_lang['lpn_shapes_frame_xy']='X na Y za mradi huu';
$ec_lang['lpn_shapes_frame_latlon']='latitudo na longitudo';
$ec_lang['lpn_shp_import_skipped']='Rekodi {n} hazikuletwa, kwa sababu aina yake ya jiometri haisomwi: {list}.';
$ec_lang['lpn_shp_import_skipped_one']='Rekodi moja haikuletwa, kwa sababu aina yake ya jiometri haisomwi: {list}.';
$ec_lang['lpn_shp_import_attrs']='Safu wima za sifa zilizohifadhiwa kama sifa za kila Kielelezo: {list}.';
$ec_lang['lpn_shp_import_noprj']='Hakuna faili la .prj, kwa hiyo viwianishi vilisomwa kama {frame}, bila ubadilishaji.';
$ec_lang['lpn_shp_import_prj_same']='.prj inataja {crs}, mfumo wa kuratibu wa mradi huu, kwa hiyo viwianishi havikubadilishwa.';
$ec_lang['lpn_shp_import_converted']='Viwianishi ni latitudo na longitudo. Vilibadilishwa kwenda {crs} kwa ubadilishaji ambao ramani hutumia.';
$ec_lang['lpn_shp_import_prj_other']='.prj inataja {theirs}. Mradi huu haujataja mfumo wa kuratibu, kwa hiyo viwianishi vilisomwa kama {frame}, bila ubadilishaji.';
$ec_lang['lpn_shp_import_refuse_local']='{file} iko katika latitudo na longitudo, na mradi huu hauna mahali duniani ambapo zinaweza kubadilishwa kwenda. Uwekee marejeleo ya kijiografia kwanza kwa Ramani, Ramani ya dunia, Ambatisha, kisha leta tena.';
$ec_lang['lpn_shp_import_refuse_crs']='{file} inataja {theirs}, na mradi huu uko katika {ours}. Hakuna kilicholetwa na hakuna kilichobadilishwa.';
$ec_lang['lpn_shp_import_refuse_range']='{file} haina faili la .prj, na viwianishi vyake si latitudo na longitudo, kwa hiyo haviwezi kuwekwa kwenye mradi huu.';
$ec_lang['lpn_shp_import_noshp']='{file} haina faili la .shp. Chagua .zip ya shapefile, au .shp pamoja na .shx, .dbf, na .prj zake (shikilia Ctrl au Shift ili kuchagua kadhaa).';
$ec_lang['lpn_shp_import_manyshp']='{file} ina shapefile zaidi ya moja. Leta moja kwa wakati.';
$ec_lang['lpn_shp_import_unreadable']='{file} si shapefile ambayo ukurasa huu unaweza kusoma: {detail}';
$ec_lang['lpn_shp_import_pick_hint']='Shapefile ni faili kadhaa. Chagua .shp pamoja na .shx, .dbf, na .prj zake (shikilia Ctrl au Shift ili kuchagua kadhaa), au chagua .zip.';
$ec_lang['lpn_shp_import_webmerc_ask']='{file} haina faili la .prj, na namba zake si latitudo na longitudo, lakini zinafaa mita za Web Mercator (EPSG:3857), mfumo ambao QGIS na ramani za wavuti hutumia. Je, ziletwe kama EPSG:3857 na zibadilishwe kwenda mradi huu?';
$ec_lang['lpn_shp_import_webmerc_ok']='Leta kama EPSG:3857';
$ec_lang['lpn_shp_import_webmerc_far_ask']='{file} inataja {theirs}, na zikisomwa katika mfumo huo viwianishi vyake huangukia kilomita {km} kutoka mradi huu. Zikisomwa kama mita za Web Mercator (EPSG:3857), mfumo ambao QGIS na ramani za wavuti hutumia, huangukia mahali mradi huu ulipo. Je, ziletwe kama EPSG:3857 na zibadilishwe kwenda mradi huu?';
$ec_lang['lpn_shp_import_reprojected']='Viwianishi vilibadilishwa kutoka {theirs} kwenda {ours}.';
$ec_lang['lpn_shp_import_unplaced']='Rekodi {n} zina viwianishi ambavyo mradi huu hauwezi kuviweka, kama latitudo iliyo zaidi ya kikomo cha ramani. Namba za rekodi: {list}.';
$ec_lang['lpn_shp_import_unplaced_one']='Rekodi moja ina viwianishi ambavyo mradi huu hauwezi kuviweka, kama latitudo iliyo zaidi ya kikomo cha ramani. Namba ya rekodi: {list}.';
$ec_lang['lpn_shapes_import_none']='Hakuna kilicholetwa kutoka {file}.';
$ec_lang['lpn_shp_import_convert_hint']='Tumia Badilisha kama… kunakili mradi kwenye {theirs}, kisha leta tena.';
$ec_lang['lpn_shp_import_damaged']='{file} imeharibika au imekatwa, kwa hiyo hakuna kilicholetwa.';
$ec_lang['lpn_shp_import_deleted']='Rekodi {n} zilizowekewa alama ya kufutwa kwenye .dbf hazikuletwa.';
$ec_lang['lpn_shp_import_deleted_one']='Rekodi moja iliyowekewa alama ya kufutwa kwenye .dbf haikuletwa.';
$ec_lang['lpn_dxf_import_paperspace']='katika nafasi ya karatasi';
$ec_lang['lpn_shapes_import_more']='na {n} zaidi';
$ec_lang['lpn_survey_read_error']='Faili hilo halikuweza kusomwa kutoka kwenye kifaa chako.';
$ec_lang['lpn_survey_cancelled']='Hakuna kilichoundwa na hakuna kilichobadilika.';
// What the project calls its two axes, for a sentence js/lpn-survey.js writes about a column. The
// page's own axisNames() answers this for a project that is open; these two are the fallback for a
// reading done before there is one, and they are the surveyor's own words rather than the map's.
// A column in a file that states no names of its own. Counted from 1, the way a spreadsheet does.
$ec_lang['lpn_survey_err_empty']='Faili hilo halina kitu ndani yake.';
$ec_lang['lpn_survey_err_unreadable']='Faili hilo halikuweza kusomwa kama orodha ya vituo vilivyopimwa.';
$ec_lang['lpn_survey_err_ambiguous_coord']='Zaidi ya safu wima moja kwenye faili hilo inaweza kuwa {axis} ({detail}), na ukurasa huu hauchagui kati yake. Acha moja tu ikiwa imeitwa {axis} kisha jaribu tena.';
$ec_lang['lpn_survey_err_no_points']='Hakuna hata safu mlalo moja ya faili hilo iliyoweza kusomwa kama kituo kilichopimwa. Safu mlalo zilizosomwa: {detail}';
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
$ec_lang['lpn_survey_format_label']='Muundo wa faili:';
$ec_lang['lpn_survey_format_internal']='umetajwa ndani';
$ec_lang['lpn_survey_create']='Unda vifundo';
// Which of the two answered for THIS file, said out loud, so the reader can see that a header beat
// the chooser rather than taking it on trust.
$ec_lang['lpn_survey_note_header_unread']='Mstari wa kwanza umerukwa: hautaji safu yoyote inayojulikana na ukurasa huu.';
$ec_lang['lpn_survey_type_label']='Aina ya kifundo:';
$ec_lang['lpn_survey_confirm_junction']='Miunganiko {n} imepatikana. Endelea?';
$ec_lang['lpn_survey_confirm_reservoir']='Hifadhi za maji {n} zimepatikana. Endelea?';
$ec_lang['lpn_survey_confirm_tank']='Matanki {n} yamepatikana. Endelea?';
$ec_lang['lpn_survey_report_junction']='Miunganiko {n} imeingizwa, {m} ikiwa na mwinuko.';
$ec_lang['lpn_survey_report_reservoir']='Hifadhi za maji {n} zimeingizwa, {m} zikiwa na mwinuko.';
$ec_lang['lpn_survey_report_tank']='Matanki {n} yameingizwa, {m} yakiwa na mwinuko.';
$ec_lang['lpn_survey_report_clean']='Kila nukta kwenye faili iliingizwa bila mabadiliko.';
$ec_lang['lpn_survey_report_notes']='Hitilafu na maelezo ya kuingiza:';
$ec_lang['lpn_survey_sev_error']='hitilafu';
$ec_lang['lpn_survey_sev_warning']='onyo';
$ec_lang['lpn_survey_note_line']='Mstari {line}: {sev}: {code}: {text}';
$ec_lang['lpn_survey_note_row_short']='Safu chache mno kwa muundo wa faili ulio hapo juu.';
$ec_lang['lpn_survey_note_coord_missing']='Seli ya {axis} iko wazi.';
$ec_lang['lpn_survey_note_bad_coord']='{axis} haisomeki kama namba.';
$ec_lang['lpn_survey_note_coord_range']='{axis} iko nje ya wigo unaoruhusiwa na mradi huu.';
$ec_lang['lpn_survey_note_bad_elev']='Mwinuko usio wa kinamba. Umeingizwa bila mwinuko.';
$ec_lang['lpn_survey_note_ambiguous_elev']='Safu zaidi ya moja zingeweza kuwa mwinuko, hivyo hakuna hata moja iliyosomwa.';
$ec_lang['lpn_survey_note_blank_rows']='Mistari mitupu imerukwa: {detail}.';
$ec_lang['lpn_survey_note_id_duplicate']='Jina limekwisha tumika mapema kwenye faili hili, jina jipya limetolewa.';
$ec_lang['lpn_survey_note_id_taken']='Jina liko tayari kwenye mradi, jina jipya limetolewa.';
$ec_lang['lpn_survey_note_id_invalid']='Jina haliwezi kutumika hapa, jina jipya limetolewa.';
// Field codes (Task 771): the Description read as Carlson-style codes. See dev/survey-codes.md.
$ec_lang['lpn_survey_codes_toggle']='Soma maelezo kama misimbo ya uwandani';
$ec_lang['lpn_survey_codes_tip']='Soma neno la kwanza la kila maelezo kama msimbo kutoka kwenye jedwali. Nukta zenye msimbo wa mstari mmoja huungana kuwa bomba moja kwa mpangilio wa faili, na WL1 na WL2 ni mistari tofauti. +0 huanza mstari, -0 huumaliza, na CLO huufunga. JPN ikifuatiwa na jina la nukta huungana na nukta hiyo (Carlson), na Civil 3D huiandika CPN.';
$ec_lang['lpn_survey_codes_col_code']='Msimbo';
$ec_lang['lpn_survey_codes_col_type']='Aina ya kipengele';
$ec_lang['lpn_survey_codes_add']='Ongeza msimbo';
$ec_lang['lpn_survey_codes_remove']='Ondoa msimbo';
$ec_lang['lpn_survey_confirm_coded']='Miunganiko {j}, hifadhi za maji {r}, matanki {t}, na mabomba {p} yamepatikana. Endelea?';
$ec_lang['lpn_survey_report_coded']='Miunganiko {j}, hifadhi za maji {r}, matanki {t}, na mabomba {p} vimeingizwa, {m} ya vifundo vyenye mwinuko.';
$ec_lang['lpn_survey_note_code_unknown']='Msimbo haumo kwenye jedwali la misimbo, umeingizwa kama aina ya kifundo iliyochaguliwa hapo juu.';
$ec_lang['lpn_survey_note_code_two_nodes']='Zaidi ya msimbo mmoja wa kifundo, wa kwanza ulitumika.';
$ec_lang['lpn_survey_note_code_unread']='Si kila neno ni msimbo ambao ukurasa huu husoma, limehifadhiwa kwenye maelezo.';
$ec_lang['lpn_survey_note_vertex_text']='Si kila neno ni msimbo ambao ukurasa huu husoma, na kona haihifadhi maelezo.';
$ec_lang['lpn_survey_note_join_missing']='JPN au CPN inataja nukta isiyo kwenye faili hili au mradi, hakuna bomba lililochorwa kwa ajili yake.';
$ec_lang['lpn_survey_note_join_no_line']='JPN au CPN kwenye nukta isiyo na msimbo wa mstari, hakuna bomba lililochorwa kwa ajili yake.';
$ec_lang['lpn_survey_note_pipe_one_node']='Mstari huu unarudi kwenye kifundo kile kile bila kifundo kingine katikati, hakuna bomba lililochorwa kwa ajili yake.';
$ec_lang['lpn_survey_note_line_one_point']='Nukta pekee kwenye mstari wake, hakuna bomba lililochorwa kutoka kwake.';
$ec_lang['lpn_survey_note_vertices']='Nukta zilizokuwa kona za bomba: {detail}. Kona haihifadhi jina, mwinuko, wala maelezo.';
$ec_lang['lpn_survey_note_no_desc']='Misimbo ya uwandani imewashwa, lakini faili hili halina safu wima ya maelezo, kwa hiyo hakuna misimbo iliyosomwa.';
$ec_lang['lpn_survey_note_ring_junction']='Nukta hii ikawa muunganiko ili duara lifungwe.';
$ec_lang['lpn_survey_note_pipe_zero_length']='Nukta hii iko mahali pale pale na kifundo kilichotangulia, kwa hiyo bomba kati yake halina urefu.';
$ec_lang['lpn_survey_note_node_on_pipe']='Nukta hii iko hasa juu ya bomba ambalo haijaunganishwa nalo. Ikiwa vinaunganika, ongeza JPN ili kusema hivyo.';
$ec_lang['lpn_settings_demand_model']='Muundo wa mahitaji';
$ec_lang['lpn_settings_demand_model_tip']='Chagua jinsi miunganiko inavyopokea mtiririko. Unaoendeshwa na mahitaji (DDA) hutoa kila mahitaji kikamilifu, bila kujali shinikizo. Unaoendeshwa na shinikizo (PDA) hutoa chini ya mahitaji pale shinikizo likiwa chini ya shinikizo linalohitajika, na ni kitatuzi cha EPANET pekee kinachoukokotoa.';
$ec_lang['lpn_settings_demand_model_dda']='Unaoendeshwa na mahitaji';
$ec_lang['lpn_settings_demand_model_pda']='Unaoendeshwa na shinikizo';
$ec_lang['lpn_settings_min_pressure']='Shinikizo la chini kabisa';
$ec_lang['lpn_settings_min_pressure_tip']='Andika shinikizo ambalo muunganiko haupokei mtiririko wowote likiwa ndilo au chini yake. Tumia kitengo cha shinikizo cha mradi huu.';
$ec_lang['lpn_settings_req_pressure']='Shinikizo linalohitajika';
$ec_lang['lpn_settings_req_pressure_tip']='Andika shinikizo ambalo muunganiko hupokea mahitaji yake kamili likiwa ndilo au zaidi yake. Lazima liwe kubwa kuliko shinikizo la chini kabisa. Tumia kitengo cha shinikizo cha mradi huu. Liache wazi ili kutumia chaguo-msingi la EPANET, ambalo ni psi kwa vitengo vya mtiririko vya Marekani na mita vinginevyo.';
$ec_lang['lpn_settings_pressure_exponent']='Kipeo cha shinikizo';
$ec_lang['lpn_settings_pressure_exponent_tip']='Andika kipeo cha mkunjo unaopanda kutoka kutokuwa na mtiririko kwenye shinikizo la chini kabisa hadi mahitaji kamili kwenye shinikizo linalohitajika.';
$ec_lang['lpn_result_delivered_demand']='Mahitaji yaliyotolewa';
$ec_lang['lpn_result_delivered_demand_tip']='Mtiririko ambao muunganiko huu hupokea kweli chini ya muundo wa mahitaji unaoendeshwa na shinikizo. Ni mdogo kuliko mahitaji wakati shinikizo liko chini ya shinikizo linalohitajika.';
$ec_lang['lpn_result_demand_deficit']='Upungufu wa mahitaji';
$ec_lang['lpn_result_demand_deficit_tip']='Mahitaji kwenye muunganiko huu ambayo hayajatolewa, kwa sababu shinikizo liko chini ya shinikizo linalohitajika.';
$ec_lang['lpn_pda_deficit_note']='Miunganiko inayopokea chini ya mahitaji yake: {n}.';
$ec_lang['lpn_diag_pda_pressures']='Shinikizo linalohitajika lazima liwe kubwa kuliko Shinikizo la chini kabisa. Badilisha mojawapo katika Mipangilio.';
$ec_lang['lpn_inp_drop_pressure_unit']='Faili hili linataja kitengo cha shinikizo tofauti na ambacho ukurasa huu husoma kwa kitengo chake cha mtiririko, ambacho ni psi kwa vitengo vya Marekani na mita vinginevyo. Kila shinikizo kwenye faili husomwa hivyo, kwa hiyo kagua mipangilio ya vali, emitter, na vikomo vya shinikizo vilivyomo. Mstari huhifadhiwa na kuandikwa tena.';

// Map > Screenshot (Tom, 2026-10-05): a snipping tool that re-draws the dragged map area larger than its screen size (3x unless the Screenshot box says otherwise).
$ec_lang['lpn_screenshot_menu']='Picha ya skrini';
$ec_lang['lpn_screenshot_tip']='Piga picha ya eneo la ramani unalolivuta, kwa azimio la juu kuliko skrini. Ichore alama, kisha ibandike kwenye ripoti kwa kitufe cha Nakili. Bofya bila kuburuta ili kuchukua ramani nzima.';
$ec_lang['lpn_screenshot_hint']='Buruta mstatili juu ya ramani, au bofya kwa ramani nzima. Esc inaghairi.';
$ec_lang['lpn_screenshot_copied']='Picha ya skrini imenakiliwa.';
$ec_lang['lpn_screenshot_saved']='Ubao wa kunakili haupatikani hapa, kwa hiyo picha ya skrini ilipakuliwa kama faili la PNG.';
$ec_lang['lpn_screenshot_no_basemap']='Ramani ya mitaa au picha ya setilaiti haikuweza kujumuishwa.';
$ec_lang['lpn_screenshot_failed']='Picha ya skrini haikuweza kutengenezwa.';
$ec_lang['lpn_snip_hint_free']='Buruta kuzunguka eneo la kukata, au bofya kwa ramani nzima. Esc inaghairi.';
$ec_lang['lpn_snip_tip_rect']='Kata mstatili (S)';
$ec_lang['lpn_snip_tip_free']='Kata umbo huru (S)';
$ec_lang['lpn_snip_tip_mode']='Umbo la kukata';
$ec_lang['lpn_snip_tip_map']='Picha ya skrini ya ramani nzima';
$ec_lang['lpn_snip_tip_pen']='Kalamu';
$ec_lang['lpn_snip_tip_eraser']='Kifutio: bofya mstari ili kuuondoa (E)';
$ec_lang['lpn_snip_tip_undo']='Tengua (Ctrl+Z)';
$ec_lang['lpn_snip_tip_redo']='Rudia (Ctrl+Y)';
$ec_lang['lpn_snip_tip_copy']='Nakili (Ctrl+C)';
$ec_lang['lpn_screenshot_scale_tip']='Ukubwa wa picha kama kizidishi cha eneo lililo kwenye skrini. Kikubwa zaidi ni kikali zaidi na hutoa faili kubwa zaidi.';
$ec_lang['lpn_prop_label_unit']='{label} ({unit})';
$ec_lang['lpn_prop_label_symbol_unit']='{label}, {symbol} ({unit})';
$ec_lang['lpn_prop_label_symbol']='{label}, {symbol}';
$ec_lang['lpn_guide_page_open']='Fungua programu';
$ec_lang['lpn_guide_page_desc']='Mwongozo wa mtumiaji wa {name}: ukurasa mmoja kwa kila sura, kuanzia ramani na Sifa hadi senario, uchambuzi wa mtiririko wa moto, na uchambuzi wa umuhimu.';
$ec_lang['lpn_guide_page_what']='{name} ni programu ya wavuti isiyolipishwa ya kuiga mitandao ya usambazaji wa maji, upanuzi wa EPANET.';
$ec_lang['lpn_guide_page_missing']='Hakuna sura kama hiyo. Sura zimeorodheshwa hapa chini.';
$ec_lang['lpn_guide_text_demands_box']='Huorodhesha kategoria za mahitaji za muunganiko uliochaguliwa, safu moja kwa kila kategoria, pamoja na mahitaji ya msingi na muundo wa mahitaji wa kila kategoria. Kitufe cha kuongeza hongeza kategoria. Kukiwa na kategoria zaidi ya moja, Mahitaji ya msingi kwenye Sifa ni jumla yake na yanasomwa tu. Wateja waliokusanywa kwenye muunganiko huorodheshwa pamoja na mahitaji yao. Katika senario, uhariri ni thamani maalum na Msingi haubadilishwi.';
$ec_lang['lpn_guide_scn_move_term']='Kuhamisha au kuunganisha kati ya senario';
$ec_lang['lpn_guide_scn_move_def']='<p>Ili kuhamisha au kuunganisha vipengele kutoka senario moja hadi nyingine, fungua Jedwali lao, tumia menyu ya muktadha ya kubofya kulia kuchagua <strong>Onyesha senario</strong>, kisha weka swichi yao ya <strong>Inafanya kazi</strong> na <strong>Ondoa thamani maalum</strong> kama unavyotaka katika kila senario.</p>';
$ec_lang['lpn_guide_cmp_byasset_def']='<p>Chini ya jedwali, <strong>Matokeo kwa kipengele</strong> huorodhesha safu moja kwa kila kipengele cha aina iliyochaguliwa katika <strong>Aina ya kipengele</strong>, na safu wima moja kwa kila tokeo lililowekewa alama katika kila senario, kwa mfano shinikizo kwenye kila muunganiko katika Msingi, Siku ya juu, na Saa ya kilele. Senario yenye muda wote wa kuendesha huchukuliwa katika hatua ya muda iliyo kwenye skrini, au katika hatua yake ya mwisho ikiwa uendeshaji wake unaisha mapema, na kila kichwa huonyesha wakati uliosomwa. Senario isiyoweza kutatuliwa huacha safu wima tupu na dokezo linalosema sababu, na senario ambayo haikukaribia suluhisho huwekewa alama (haikukaribia suluhisho) kwenye vichwa vyake. Nakili huweka jedwali kwenye ubao wa kunakili kama maandishi yaliyotenganishwa kwa tabo, tayari kubandikwa kwenye lahajedwali. <strong>Pakua CSV</strong> huhifadhi jedwali hilo hilo kama faili. Zote mbili hubeba vipimo kwenye vichwa na namba kamili, bila kuzungushwa kunakoonyeshwa kwenye kisanduku. Ishara ya mtiririko huonyesha tu mwelekeo ambao kitatuzi kilidhania kwa bomba; nje ya kitatuzi inafaa tu kuonyesha, kwenye jedwali hili, kama mtiririko ulibadilisha mwelekeo kati ya senario.</p>';
$ec_lang['lpn_guide_ff_dur_def']='<p>Mradi unapokuwa na uigaji wa kipindi kirefu, chagua <strong>Moto wa muda uliotajwa</strong> chini ya <strong>Hatua ya kuripoti inayojaribiwa</strong>. <strong>Mtiririko wa moto unaohitajika</strong> kisha huchotwa kwenye muunganiko mmoja uliochaguliwa kwenye ramani, kuanzia wakati ulio katika <strong>Moto huanza saa</strong> na kudumu kwa <strong>Muda wa moto</strong>, vyote vikiwa vizidisho kamili vya hatua ya muda ya muundo. Uigaji mzima huendeshwa kwenye nakala ya mtandao na kulinganishwa na uigaji ule ule bila moto. Muhtasari unasema kama muunganiko unadumisha <strong>Shinikizo linalobaki la kushikilia</strong> wakati wa moto, shinikizo la chini kabisa mahali popote, kama tanki lolote linakwisha maji, na kama mfumo unapona baada ya moto. Jedwali moja linaonyesha kiwango cha chini kabisa cha kila tanki, na jingine linaonyesha shinikizo kwenye muunganiko wa moto katika kila hatua ya kuripoti.</p>';
$ec_lang['lpn_ex_valves_title']='Aina za vali, gpm (US)';
$ec_lang['lpn_ex_valves_desc']='Hifadhi ya maji iliyo juu ya kilima hulisha kitovu kupitia PBV, na PRV, PSV, FCV, TCV, na GPV hutawanyika kutoka kwake, kila moja ikidhibiti katika mtandao uliotatuliwa. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_ex_extension_si_title']='Upanuzi wa Johnson City, L/s (SI)';
$ec_lang['lpn_ex_extension_si_desc']='Mfano wa upanuzi wa bomba kuu wenye senario za urekebishaji wa majaribio. Mfumo uliopo umeigwa kama hifadhi ya maji na pampu kwa msingi wa jaribio la mtiririko wa hidranti, huko Johnson City, Texas. Kitanzi kipya cha bomba kuu la mm 300 na mm 200 kimeunganishwa nao. Muunganiko wa hidranti ya moto hutoa L/s 95 kwa shinikizo linalobaki la m 14. Lita kwa sekunde, kwa mita na milimita.';
$ec_lang['lpn_ex_extension_title']='Upanuzi wa Johnson City, gpm (US)';
$ec_lang['lpn_ex_extension_desc']='Mfano wa upanuzi wa bomba kuu wenye senario za urekebishaji wa majaribio. Mfumo uliopo umeigwa kama hifadhi ya maji na pampu kwa msingi wa jaribio la mtiririko wa hidranti, huko Johnson City, Texas. Kitanzi kipya cha bomba kuu la inchi 12 na inchi 8 kimeunganishwa nao. Muunganiko wa hidranti ya moto hutoa gpm 1,500 kwa shinikizo linalobaki la psi 20. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_ex_well_si_title']='Kisima na tanki la Munday, L/s (SI)';
$ec_lang['lpn_ex_well_si_desc']='Kisima, pampu, vali ya kuzuia mtiririko kurudi nyuma, kitanzi, na tanki lililoinuliwa, pamoja na uigaji wa kipindi kirefu wa saa 24 na senario za Siku ya juu na Saa ya kilele, huko Munday, Texas. Muunganiko wa hidranti ya moto hutoa L/s 32 kwa shinikizo linalobaki la m 14. Lita kwa sekunde, kwa mita na milimita.';
$ec_lang['lpn_ex_well_title']='Kisima na tanki la Munday, gpm (US)';
$ec_lang['lpn_ex_well_desc']='Kisima, pampu, vali ya kuzuia mtiririko kurudi nyuma, kitanzi, na tanki lililoinuliwa, pamoja na uigaji wa kipindi kirefu wa saa 24 na senario za Siku ya juu na Saa ya kilele, huko Munday, Texas. Muunganiko wa hidranti ya moto hutoa gpm 500 kwa shinikizo linalobaki la psi 20. Galoni kwa dakika, kwa futi na inchi.';
$ec_lang['lpn_result_status_cv']='CV';
$ec_lang['lpn_ovm_dot_clear_one']='Bofya ili kuondoa thamani hii maalum.';
$ec_lang['lpn_ovm_dot_alt']='Thamani hii maalum imehifadhiwa kwenye mbadala "{alternative}".';
$ec_lang['lpn_ovm_dot_alt_shared']='Thamani hii maalum imehifadhiwa kwenye mbadala "{alternative}", unaotumiwa pia na {list}, kwa hiyo kuiondoa au kuihariri hubadilisha hizo pia.';
$ec_lang['lpn_ovm_dot_set_from']='Imerithiwa kutoka {name}. Bofya ili kuifanya thamani maalum katika senario hii, ikishikilia thamani inayoonyeshwa.';
$ec_lang['lpn_morph_vertex']='Kona';
$ec_lang['lpn_morph_vertex_base']='Muunganiko unaweza kubadilishwa kuwa kona katika Msingi pekee, kwa sababu kona za bomba ni zilezile katika kila senario.';
$ec_lang['lpn_morph_vertex_base_ask']='Muunganiko unaweza kubadilishwa kuwa kona katika Msingi pekee, kwa sababu kona za bomba ni zilezile katika kila senario. Hamia Msingi na ubadilishe aina?';
$ec_lang['lpn_morph_vertex_switch']='Hamia Msingi na ubadilishe aina';
$ec_lang['lpn_morph_vertex_type']='{id} haikubadilishwa kuwa kona: muunganiko pekee ndio unaweza kuwa kona.';
$ec_lang['lpn_morph_vertex_links']='{id} haikubadilishwa kuwa kona: inaunganisha mabomba {n}, na kona ni ya bomba moja tu, kwa hiyo muunganiko lazima uunganishe mabomba mawili hasa.';
$ec_lang['lpn_morph_vertex_kind']='{id} haikubadilishwa kuwa kona: pampu au vali imeunganishwa kwake, na kona ni ya bomba tu.';
$ec_lang['lpn_morph_vertex_loop']='{id} haikubadilishwa kuwa kona: mabomba yake mawili yanaunganisha muunganiko mwingine ule ule, na bomba moja haliwezi kuanzia na kuishia kwenye muunganiko mmoja.';
$ec_lang['lpn_morph_vertex_demand']='{id} haikubadilishwa kuwa kona: ina mahitaji au mgawo wa kituo cha maji, na kona haina. Viweke 0 kwanza.';
$ec_lang['lpn_morph_vertex_customers']='{id} haikubadilishwa kuwa kona: Wateja wameunganishwa kwake, na kona haina.';
$ec_lang['lpn_morph_vertex_text']='{id} haikubadilishwa kuwa kona: Maandishi yameambatishwa kwake.';
$ec_lang['lpn_morph_vertex_pipes']='{id} haikubadilishwa kuwa kona: mabomba yake mawili yanatofautiana kwa kipenyo au usuguo, na bomba moja haliwezi kushikilia vyote viwili.';
$ec_lang['lpn_morph_vertex_own']='{id} haikubadilishwa kuwa kona: ina mwinuko wake yenyewe, tagi, maelezo au data nyingine, na kona haina. Ondoa data hiyo kwanza.';
$ec_lang['lpn_morph_vertex_clear_both']='Ondoa mwinuko {elev} na mahitaji {demands} kwenye {id}?';
$ec_lang['lpn_morph_vertex_clear_elev']='Ondoa mwinuko {elev} kwenye {id}?';
$ec_lang['lpn_morph_vertex_clear_demand']='Ondoa mahitaji {demands} kwenye {id}?';
$ec_lang['lpn_morph_vertex_clear_quality']='Ondoa ubora wa awali {quality} kwenye {id}?';
$ec_lang['lpn_morph_vertex_clear_also']='Ubora wa awali {quality} pia huondolewa.';
$ec_lang['lpn_morph_vertex_done']='Imebadilisha {n} kuwa kona. Kwenye kila moja, mabomba mawili sasa ni bomba moja, linalobaki na kitambulisho na thamani za la kwanza kati yao.';
$ec_lang['lpn_calc_hint']='Wakati “Kokotoa upya kiotomatiki” imewashwa, amri hii haihitajiki.';
$ec_lang['lpn_calc_hint_mute']='Usionyeshe tena';
$ec_lang['lpn_replace_selected_only']='Vipengele vilivyochaguliwa tu';
$ec_lang['lpn_dxf_note_headloss']='Fomula ya upotevu wa kimo: {formula} ({code}). ROUGHNESS ni mgawo wa usuguo wa fomula hiyo.';
$ec_lang['lpn_dxf_note_demand_multiplier']='Kizidishi cha mahitaji: {n}.';
$ec_lang['lpn_dxf_sections_header']='Sehemu za EPANET za mtandao huu: miundo, vidhibiti, kanuni, nyakati, chaguo, na mipangilio mingine ambayo vizuizi haviwezi kushikilia. EPANET++ husoma maandishi haya tena DXF inapoletwa. Unaweza kuhamisha maandishi haya au kugandisha tabaka lake; yaweke kwenye tabaka {layer}.';
$ec_lang['lpn_dxf_curve_points']='Nukta za mkondo wa kimo cha pampu (mtiririko, kimo)';
$ec_lang['lpn_file_import_msx']='Faili la EPANET-MSX…';
$ec_lang['lpn_file_import_msx_tip']='Ambatisha faili la EPANET-MSX (.msx) kwenye mradi huu, au onyesha lile lililoambatishwa tayari. Huhifadhiwa pamoja na mradi, huandikwa tena bila mabadiliko, na kuendeshwa na injini ya EPANET-MSX katika uigaji wa kipindi kirefu.';
$ec_lang['lpn_file_export_item_msx']='Faili la EPANET-MSX…';
$ec_lang['lpn_file_export_msx_tip']='Pakua faili la EPANET-MSX lililoambatishwa kama lilivyoletwa hasa.';
$ec_lang['lpn_msx_report_heading']='Imeambatishwa {file}';
$ec_lang['lpn_msx_report_kept']='Faili hili la EPANET-MSX huhifadhiwa pamoja na mradi na kuandikwa tena bila mabadiliko faili la EPANET-MSX linapohamishwa. Ubora wa maji umewekwa kuwa Spishi nyingi (EPANET-MSX) chini ya Mipangilio, Ukokotoaji, Ubora, kwa hiyo uigaji wa kipindi kirefu huendesha kila spishi iliyo kwenye faili.';
$ec_lang['lpn_msx_report_species']='Spishi zilizo kwenye faili: {list}.';
$ec_lang['lpn_msx_report_no_species']='Hakuna spishi zilizoorodheshwa kwenye faili.';
$ec_lang['lpn_msx_too_big']='{file} ni kubwa mno kuhifadhiwa kwenye hifadhi ya kivinjari, kwa hiyo haikuambatishwa.';
$ec_lang['lpn_msx_report_missing']='Vitambulisho vilivyo kwenye faili ambavyo mtandao huu hauna: {ids}.';
$ec_lang['lpn_msx_not_msx']='{file} haionekani kama faili la EPANET-MSX: halina sehemu ya [SPECIES].';
$ec_lang['lpn_msx_attached_heading']='Faili la EPANET-MSX lililoambatishwa: {file}';
$ec_lang['lpn_msx_removed']='Imeondoa {file} kutoka mradi huu.';
$ec_lang['lpn_quality_msx']='Spishi nyingi (EPANET-MSX)';
$ec_lang['lpn_quality_msx_species']='Spishi';
$ec_lang['lpn_quality_msx_species_tip']='Spishi ya EPANET-MSX ambayo rangi za ramani, kidirisha cha Majedwali na kidirisha cha Grafu huonyesha. Kila spishi iliyo kwenye faili hukokotolewa katika uendeshaji uleule, kwa hiyo kubadilisha hii hakuhitaji uendeshaji mpya. Thamani ziko katika vipimo ambavyo faili la EPANET-MSX hutangaza: uzito kwa lita kwa spishi ya wingi, uzito kwa kipimo cha eneo kwa spishi ya ukuta.';
$ec_lang['lpn_quality_msx_none']='Hakuna faili la EPANET-MSX lililoambatishwa kwenye mradi huu. Ambatisha moja kwa Faili, Leta, Mtandao, Faili la EPANET-MSX.';
$ec_lang['lpn_result_msx_tip']='Thamani ya spishi hii ya EPANET-MSX, iliyokokotolewa na injini ya EPANET-MSX, katika vipimo ambavyo faili la EPANET-MSX hutangaza. Kwa kiungo ni wastani kwenye kiungo.';
$ec_lang['lpn_inpup_ask_title']='Leta {file}';
$ec_lang['lpn_inpup_lead']='Chagua mahali pa kuleta faili hili la EPANET: kwenye mradi mpya, au kwenye mradi huu.\n\nUnapoleta, vipengele hulinganishwa kwa kitambulisho. Thamani hubadilishwa kwenye vipengele vinavyolingana, vipengele vinavyopatikana kwenye faili pekee huongezwa, na vipengele vinavyopatikana kwenye mradi huu pekee huachwa bila kubadilishwa.';
$ec_lang['lpn_inpup_how']='Katika mradi huu, vipengele hulinganishwa kwa kitambulisho. Thamani hubadilishwa kwenye vipengele vinavyolingana, vipengele vinavyopatikana kwenye faili pekee huongezwa, na vipengele vinavyopatikana kwenye mradi huu pekee huachwa bila kubadilishwa.';
$ec_lang['lpn_inpup_base_note']='Kuchagua Msingi hakuondoi thamani maalum za senario yoyote.';
$ec_lang['lpn_inpup_btn_new']='Mradi mpya';
$ec_lang['lpn_inpup_btn_project']='Mradi huu, {project}';
$ec_lang['lpn_inpup_btn_scenario']='{scenario}, iliyo wazi sasa';
$ec_lang['lpn_inpup_btn_newscn']='Senario mpya, mtoto wa {parent}';
$ec_lang['lpn_inpup_newscn_name']='Jina, ukichagua senario mpya';
$ec_lang['lpn_inpup_new_scn']='Imeunda senario {scenario}, mtoto wa {parent}, na kuifungua.';
$ec_lang['lpn_inpup_btn_newscn_basic']='Senario mpya';
$ec_lang['lpn_inpup_new_scn_basic']='Imeunda senario {scenario} na kuifungua.';
$ec_lang['lpn_inpup_new_none']='Hakuna senario iliyoundwa.';
$ec_lang['lpn_survey_where_title']='Leta nukta zilizopimwa';
$ec_lang['lpn_survey_where_lead']='Kila nukta inakuwa kifundo. Chagua mahali vifundo vinakoenda.';
$ec_lang['lpn_survey_where_note']='Katika senario, vifundo havifanyi kazi katika Msingi na hufanya kazi huko tu. Kuchagua Msingi huviongeza kwenye Msingi, kwa hiyo kila senario huvirithi.';
$ec_lang['lpn_inpup_title']='Sasisha kutoka faili la EPANET';
$ec_lang['lpn_gjup_lead']='Chagua mahali pa kuleta faili hili la GeoJSON: kwenye mradi mpya, au kwenye mradi huu.\n\nUnapoleta, vipengele hulinganishwa kwa kitambulisho. Thamani hubadilishwa kwenye vipengele vinavyolingana, vipengele vinavyopatikana kwenye faili pekee huongezwa, na vipengele vinavyopatikana kwenye mradi huu pekee huachwa bila kubadilishwa.';
$ec_lang['lpn_gjup_title']='Sasisha kutoka faili la GeoJSON';
$ec_lang['lpn_gjup_h_notes']='Madokezo ya uletaji';
$ec_lang['lpn_inpup_heading']='Imeleta {file} kwenye {scenario} ya {project}';
$ec_lang['lpn_inpup_counts']='Thamani zilizobadilishwa ({n}), kwenye vipengele ({m}). Vipengele vilivyoongezwa ({a}). Vipengele vilivyobaki ambavyo faili haina ({k}).';
$ec_lang['lpn_inpup_undo']='Tengua hubatilisha yote kwa hatua moja.';
$ec_lang['lpn_inpup_nothing']='Kila thamani iliyo kwenye faili inayolingana na kipengele hapa tayari ni ileile katika {scenario}.';
$ec_lang['lpn_inpup_status']='Imeleta {file} kwenye {scenario} ya {project}. Thamani zilizobadilishwa ({n}). Vipengele vilivyoongezwa ({a}).';
$ec_lang['lpn_inpup_h_changed']='Thamani zilizobadilishwa';
$ec_lang['lpn_inpup_row']='{id}, {property}: {old} hadi {new}';
$ec_lang['lpn_inpup_more']='{n} zaidi';
$ec_lang['lpn_inpup_blank']='tupu';
$ec_lang['lpn_inpup_h_added']='Vipengele vilivyoongezwa';
$ec_lang['lpn_inpup_h_kept']='Vimebaki, haviko kwenye faili';
$ec_lang['lpn_inpup_h_na']='Havikutumika';
$ec_lang['lpn_inpup_na_general']='Faili pia lina {items}. Havikutumika.';
$ec_lang['lpn_inpup_na_type']='Faili linaeleza aina tofauti kwa vipengele hivi, kwa hiyo hakuna thamani zake zilizobadilishwa: {ids}';
$ec_lang['lpn_inpup_na_owned']='Aina ya bomba hueleza baadhi ya thamani za mabomba haya, kwa hiyo thamani hizo hazikubadilishwa: {ids}';
$ec_lang['lpn_inpup_na_roughness']='Usuguo haukutumika, kwa sababu mradi huu unatumia fomula ya Darcy-Weisbach na usuguo hauchunguzwi katika hali hiyo.';
$ec_lang['lpn_inpup_na_geo']='Vipengele vilivyo kwenye faili pekee ({n}) havikuongezwa, kwa sababu faili na mradi huu hutumia mifumo tofauti ya kuratibu.';
$ec_lang['lpn_inpup_na_refs']='Vipengele hivi vilivyoongezwa vinarejelea muundo au mkondo ambao mradi huu hauna, kwa hiyo rejeo liliachwa: {ids}';
$ec_lang['lpn_inpup_na_msx']='Faili la .msx lililochaguliwa pamoja na faili hili halikusomwa. Ili kuliambatisha kwenye mradi huu, lichague peke yake.';
$ec_lang['lpn_inpup_refused_heading']='Hakuna kilichobadilishwa katika {project}.';
$ec_lang['lpn_inpup_refused_lead']='Vipimo vya faili vinatofautiana na vipimo vya mradi huu, na ukurasa huu haubadilishi namba za faili. Leta faili kama mradi mpya, au fungua mradi unaotumia vipimo vilevile.';
$ec_lang['lpn_inpup_unit_row']='{family}: faili linatumia {file} na mradi huu unatumia {project}.';
$ec_lang['lpn_inpup_method_row']='Fomula ya upotevu wa kimo: faili linatumia {file} na mradi huu unatumia {project}.';
$ec_lang['lpn_inpup_refused_lead_formula']='Fomula ya upotevu wa kimo ya faili inatofautiana na fomula ya mradi huu, na ukurasa huu haubadilishi thamani za usuguo. Leta faili kama mradi mpya, au fungua mradi unaotumia fomula ileile.';
$ec_lang['lpn_inpup_refused_lead_both']='Vipimo na fomula ya upotevu wa kimo ya faili vinatofautiana na vile vya mradi huu, na ukurasa huu haubadilishi namba za faili. Leta faili kama mradi mpya, au fungua mradi unaotumia vipimo na fomula vilevile.';
$ec_lang['lpn_inpup_failed']='Usasishaji ulisimama kabla ya kukamilika, kwa hiyo hakuna kilichobadilishwa katika {project}. Leta faili kama mradi mpya ili kulifungua. Sababu: {reason}';
$ec_lang['lpn_inpup_i_positions']='nafasi za vipengele vilivyopo';
$ec_lang['lpn_inpup_i_connections']='miunganisho';
$ec_lang['lpn_inpup_i_descriptions']='maelezo';
$ec_lang['lpn_inpup_i_patterns']='miundo';
$ec_lang['lpn_inpup_i_curves']='mikondo';
$ec_lang['lpn_inpup_i_controls']='vidhibiti';
$ec_lang['lpn_inpup_i_rules']='kanuni';
$ec_lang['lpn_inpup_i_options']='chaguo';
$ec_lang['lpn_roughness_method_note']='⚠ Mabomba yenye usuguo nje ya kiwango cha kawaida cha {method}: {n}. Thamani hazijabadilishwa na huenda ziliingizwa kwa njia nyingine ya msuguano.';
$ec_lang['lpn_field_cv_tip']='Bomba hili hupitisha maji kutoka kifundo chake cha mwanzo hadi kifundo chake cha mwisho tu, kama vali ya kuzuia mtiririko kurudi nyuma inavyofanya. Mtiririko ukitaka kugeuka, bomba hufungwa hadi liweze kutiririsha mbele tena. EPANET huita hali hii CV.';
$ec_lang['lpn_theme_hc']='Utofautishaji wa juu';
$ec_lang['lpn_theme_amber']='Kaharabu';
$ec_lang['lpn_theme_green']='Kijani';
$ec_lang['lpn_theme_platinum']='Platinamu';
$ec_lang['lpn_theme_rounded']='Mviringo';
$ec_lang['lpn_theme_desktop']='Eneo-kazi';
$ec_lang['lpn_theme_newspaper']='Gazeti';
$ec_lang['lpn_theme_arcade']='Ukumbi wa michezo';
$ec_lang['lpn_theme_space']='Anga';
$ec_lang['lpn_theme_prairie']='Nyika';
$ec_lang['lpn_ovl_clear_same']='Ondoa thamani maalum zinazolingana na zilizorithiwa';
$ec_lang['lpn_ovl_clear_same_ask']='Ondoa thamani maalum za {name} zinazolingana na thamani iliyorithiwa (jumla {n})? Kila thamani hubaki kama ilivyo na hurithiwa tena. Tengua hubatilisha hili.';
$ec_lang['lpn_settings_held_item']='{setting}: {restores}';
$ec_lang['lpn_ovm_restores']='Ondoa hurejesha {value}, {source}.';
$ec_lang['lpn_settings_held_from']='thamani katika {parent}';
$ec_lang['lpn_settings_held_default']='chaguo-msingi';
$ec_lang['lpn_settings_held_none']='hakuna maandishi';
$ec_lang['lpn_dem_scenario']='Miinuko iliyoandikwa hapa ni thamani maalum katika senario {scenario}.';
$ec_lang['lpn_dem_base']='Miinuko iliyoandikwa hapa huingia kwenye Msingi, kwa hiyo kila senario ambayo haijabadilisha mwinuko huirithi.';
$ec_lang['lpn_settings_grp_size']='Ukubwa';
$ec_lang['lpn_settings_grp_angle']='Pembe';
$ec_lang['lpn_settings_grp_zoom']='Kukuza';
$ec_lang['lpn_settings_grp_positions']='Nafasi';
$ec_lang['lpn_settings_grp_thematic']='Kimada';
$ec_lang['lpn_time_run_unbalanced']='Hatua za muda hazijasawazishwa ({n}).';
$ec_lang['lpn_time_run_warnings']='Maonyo ({n}).';
$ec_lang['lpn_time_run_see_report']='Tazama {report}.';
$ec_lang['lpn_scncmp_progress']='Inatatua senario {done} kati ya {total}…';
$ec_lang['lpn_scncmp_stopped']='Imesimama baada ya senario {done} kati ya {total}. Matokeo yaliyo hapa chini ni yale yaliyokwisha kukamilika.';
$ec_lang['lpn_scnres_title']='Matokeo kwa kipengele';
$ec_lang['lpn_scnres_col']='{quantity} ({unit}), {scenario}';
$ec_lang['lpn_scnres_none']='Weka alama kwenye angalau tokeo moja la kuonyesha.';
$ec_lang['lpn_scnres_empty']='Mradi huu hauna vipengele hivi.';
$ec_lang['lpn_scnres_time_note']='Senario yenye muda wote wa kuendesha husomwa katika hatua ya muda iliyo kwenye skrini, {time}, au katika hatua yake ya mwisho ikiwa uendeshaji wake unaisha mapema. Kila kichwa huonyesha wakati uliosomwa.';
$ec_lang['lpn_scnres_at_time']='({time})';
$ec_lang['lpn_scnres_steady']='(hali thabiti)';
$ec_lang['lpn_scnres_not_converged']='(haikukaribia suluhisho)';
$ec_lang['lpn_scnres_not_converged_note']='Safu wima iliyowekewa alama {mark} inaonyesha matokeo ya mwisho ambayo kitatuzi kilifikia kabla ya kusimama bila kukaribia suluhisho.';
$ec_lang['lpn_scnres_failed']='{scenario} haikuweza kutatuliwa, kwa hiyo safu wima zake ni tupu. {why}';
$ec_lang['lpn_scnres_flow_tip']='Ishara ya mtiririko ni ishara ya mwelekeo wa ndani ya kitatuzi. Haina matumizi nje ya kitatuzi isipokuwa kuonyesha hapa kama mtiririko ulibadilisha mwelekeo kati ya senario.';
$ec_lang['lpn_scnres_stale']='Kokotoa upya kiotomatiki imezimwa, kwa hiyo matokeo kwenye ramani na kwenye kidirisha cha Majedwali ni ya utatuzi wa awali. Safu wima za {scenario} hapa zimetatuliwa kutoka ingizo za sasa na zinaweza kutofautiana nayo.';
$ec_lang['lpn_report_copy_html']='Nakili HTML';
$ec_lang['lpn_demand_cats']='Kategoria za mahitaji';
$ec_lang['lpn_demand_total_tip']='Jumla ya mahitaji ya msingi ya kategoria zote za mahitaji kwenye muunganiko huu. Ili kubadilisha kategoria, fungua kisanduku cha Kategoria za mahitaji.';
$ec_lang['lpn_when']='Hatua ya kuripoti inayojaribiwa';
$ec_lang['lpn_when_now']='Hatua ya kuripoti iliyo kwenye skrini';
$ec_lang['lpn_when_hour']='Hatua ya kuripoti iliyochaguliwa';
$ec_lang['lpn_when_minp']='Hatua ya kuripoti yenye shinikizo la chini kabisa';
$ec_lang['lpn_when_all']='Kila hatua ya kuripoti, hali mbaya zaidi';
$ec_lang['lpn_when_step']='Hatua ya kuripoti';
$ec_lang['lpn_when_run']='Uendeshaji mzima';
$ec_lang['lpn_dur_option']='Moto wa muda uliotajwa';
$ec_lang['lpn_dur_start']='Moto huanza saa';
$ec_lang['lpn_dur_junction']='Muunganiko wa moto';
$ec_lang['lpn_dur_junction_none']='Hakuna uliochaguliwa. Chagua muunganiko mmoja kwenye ramani.';
$ec_lang['lpn_dur_junction_many']='Miunganiko kadhaa imechaguliwa. Chagua muunganiko mmoja kwenye ramani.';
$ec_lang['lpn_dur_length']='Muda wa moto';
$ec_lang['lpn_dur_length_tip']='Saa na dakika, kama 2:00. Mtiririko wa moto ni Mtiririko wa moto unaohitajika, unaochotwa kwenye muunganiko mmoja uliochaguliwa kwenye ramani kuanzia wakati wa kuanza kwa muda huu. Uigaji mzima wa kipindi kirefu huendeshwa kwenye nakala ya mtandao na kulinganishwa na uendeshaji uleule bila moto. Mwanzo na muda lazima ziwe vizidisho kamili vya hatua ya muda ya muundo. Mfumo huhesabiwa kuwa umepona wakati, katika hatua ya mwisho ya kuripoti, hakuna muunganiko unaotofautiana kwa zaidi ya takriban psi 0.14 (kPa 1) na hakuna tanki kwa zaidi ya takriban ft 0.3 (m 0.1) kutoka kwenye uendeshaji bila moto.';
$ec_lang['lpn_dur_no_junction']='Chagua muunganiko mmoja kwa ajili ya moto.';
$ec_lang['lpn_dur_bad_time']='Mwanzo na muda lazima ziwe vizidisho kamili vya hatua ya muda ya muundo, {step}, na moto lazima uanze ndani ya uendeshaji.';
$ec_lang['lpn_dur_head']='Mtiririko wa moto wa {flow} kwenye muunganiko {id}, kuanzia {start} hadi {end}.';
$ec_lang['lpn_dur_holds']='✓ Muunganiko {id} hudumisha angalau {pressure} wakati wa moto, juu ya shinikizo linalobaki la {residual}, saa {time}.';
$ec_lang['lpn_dur_shortfall']='⚠ Ni {delivered} tu kati ya mtiririko wa moto wa {flow} inayotolewa kwenye muunganiko {id}, saa {time}, kwa hiyo shinikizo linalobaki si jaribio la moto huo.';
$ec_lang['lpn_dur_fails']='⚠ Muunganiko {id} unashuka hadi {pressure} wakati wa moto, chini ya shinikizo linalobaki la {residual}, saa {time}.';
$ec_lang['lpn_dur_lowest']='Shinikizo la chini kabisa mahali popote ni {pressure}, kwenye muunganiko {id}, saa {time}.';
$ec_lang['lpn_dur_no_empty']='✓ Hakuna tanki linalokwisha maji.';
$ec_lang['lpn_dur_empties']='⚠ Tanki {id} linakwisha maji saa {time}. Shinikizo la kuanzia hatua hiyo halisomwi.';
$ec_lang['lpn_dur_recovers']='✓ Mfumo unapona baada ya moto: saa {time}, hatua ya mwisho ya kuripoti, hakuna muunganiko unaotofautiana na uendeshaji bila moto kwa zaidi ya {pressure} wala tanki kwa zaidi ya {level}.';
$ec_lang['lpn_dur_not_back_tank']='⚠ Saa {time}, hatua ya mwisho ya kuripoti, tanki {id} halijarudi kwenye kiwango chake bila moto. Tofauti ni {level}, dhidi ya uvumilivu wa {tolerance}.';
$ec_lang['lpn_dur_not_back_junction']='⚠ Saa {time}, hatua ya mwisho ya kuripoti, muunganiko {id} haujarudi kwenye shinikizo lake bila moto. Tofauti ni {pressure}, dhidi ya uvumilivu wa {tolerance}.';
$ec_lang['lpn_dur_recovery_to_end']='Moto hudumu hadi mwisho wa uendeshaji, kwa hiyo kupona baada yake hakutathminiwi.';
$ec_lang['lpn_dur_recovery_cut']='Uendeshaji ulisimama kabla ya mwisho wake, kwa hiyo kupona baada ya moto hakutathminiwi.';
$ec_lang['lpn_dur_col_pressure']='Shinikizo kwenye muunganiko wa moto';
$ec_lang['lpn_dur_col_nofire']='Shinikizo bila moto';
$ec_lang['lpn_dur_col_low']='Kiwango cha chini kabisa kilichofikiwa';
$ec_lang['lpn_col_level']='Kiwango';
$ec_lang['lpn_dur_col_margin']='Juu ya kina cha chini kabisa cha maji';
$ec_lang['lpn_dur_col_drop']='Kushuka tangu mwanzo';
$ec_lang['lpn_dur_col_end']='Kiwango mwishoni';
$ec_lang['lpn_dur_col_end_nofire']='Kiwango mwishoni bila moto';
$ec_lang['lpn_crit_col_hours']='Saa chini ya kiwango cha chini';
$ec_lang['lpn_crit_col_stopped']='Uendeshaji ulisimama saa';
$ec_lang['lpn_crit_col_empty']='Tanki linakwisha maji';
$ec_lang['lpn_ds_run_note']='Imehukumiwa katika uendeshaji mzima, kwenye kila hatua ya kuripoti.';
$ec_lang['lpn_ds_limit_at']='Hatua ya kuripoti yenye kikomo: {time}.';
$ec_lang['lpn_ds_empties_at']='⚠ Kwa kipimo cha mahitaji cha {m}, tanki linakwisha maji saa {time}.';
$ec_lang['lpn_ds_lowest_at_time']='Kwa kipimo cha mahitaji cha {m}, shinikizo la chini kabisa ni {pressure}, kwenye muunganiko {id}, saa {time}.';
$ec_lang['lpn_crit_run_note']='Kila kukatika kuliendeshwa katika uigaji mzima (hatua za kuripoti {n}).';
$ec_lang['lpn_ff_working_steps']='Inafanya kazi: hatua ya kuripoti {step} kati ya {steps}, muunganiko {done} kati ya {total}.';
$ec_lang['lpn_ff_col_hour']='Hatua ya mtiririko wa chini kabisa';
$ec_lang['lpn_ds_col_hour']='Hatua ya shinikizo la chini kabisa';
$ec_lang['lpn_ff_no_steps']='Tanki linakwisha maji saa {time}, kabla ya hatua ya kwanza ya kuripoti kujaribiwa, kwa hiyo hakuna hatua iliyojaribiwa.';
$ec_lang['lpn_ff_tank_empties']='Tanki linakwisha maji saa {time}; hatua za kuanzia hapo hazikujaribiwa.';
$ec_lang['lpn_crit_col_lowest_tip']='Husomwa kabla ya tanki kukwisha maji tu. Baada ya hatua hiyo, miunganiko iliyobaki bila chanzo huripoti shinikizo zisizo na maana; safu wima ya Tanki linakwisha maji hutoa hatua.';
$ec_lang['lpn_crit_empty_note']='Shinikizo la chini kabisa husomwa kabla ya tanki kukwisha maji. Miunganiko chini ya kiwango cha chini inajumuisha ile iliyobaki bila chanzo kuanzia hatua hiyo.';
$ec_lang['lpn_ff_at_step']='Imejaribiwa katika hatua ya kuripoti {time}.';
$ec_lang['lpn_ff_at_minp']='Imejaribiwa saa {time}, hatua ya kuripoti yenye shinikizo la chini kabisa kati ya miunganiko iliyojaribiwa.';
$ec_lang['lpn_ff_at_all']='Hali mbaya zaidi kati ya hatua {n} za kuripoti. Kila safu mlalo inaonyesha hatua yenye mtiririko wa chini kabisa unaopatikana kwa muunganiko huo.';
$ec_lang['lpn_ff_col_more']='Ngapi zingine';
$ec_lang['lpn_crit_col_unserved_peak']='Mahitaji makubwa zaidi yasiyohudumiwa';
$ec_lang['lpn_file_import_dxfnet']='Faili la DXF…';
$ec_lang['lpn_file_import_dxfnet_tip']='Unda mradi mpya kutoka faili la DXF ambalo ukurasa huu ulihamisha. Vizuizi na polilaini zilizo kwenye tabaka zinazoanza na C-WATR-MODL- husomwa pamoja na sifa zake. Chochote kingine kwenye mchoro huorodheshwa na hakisomwi.';
$ec_lang['lpn_dxfnet_note_layer_foreign']='Tabaka hizi hazianzi na {prefix}, kwa hiyo hakuna kilichosomwa juu yake.';
$ec_lang['lpn_dxfnet_note_layer_unknown']='Majina haya ya tabaka yanaanza na {prefix} lakini hayafuatwi na msimbo wa kipengele ambao ukurasa huu huandika (NODE, LINK, RESV, TANK, PUMP, VALV, au CUST) kisha mbadala, kwa hiyo hakuna kilichosomwa juu yake.';
$ec_lang['lpn_dxfnet_note_alternative']='Tabaka hizi ni za mbadala mwingine isipokuwa {alt}, ule uliosomwa, kwa hiyo hakuna kilichosomwa juu yake.';
$ec_lang['lpn_dxfnet_note_alt_read']='Mchoro hauna mbadala wa BASE. Mbadala {alt} ulisomwa.';
$ec_lang['lpn_dxfnet_note_curve_differs']='Pampu hizi hutaja kitambulisho cha mkondo ambacho pampu nyingine hutumia kwa nukta tofauti. Mkondo wa kwanza ulihifadhiwa.';
$ec_lang['lpn_dxfnet_note_shapes']='Tabaka hizi zina Vielelezo, ambavyo uletaji huu hausomi. Tumia Leta, Vielelezo, Faili la DXF kwa hivyo.';
$ec_lang['lpn_dxfnet_note_entity_unread']='Huluki hizi si aina ambayo uletaji huu husoma kwenye tabaka lake, na hazikuletwa.';
$ec_lang['lpn_dxfnet_note_paper_space']='Huluki zilizo kwenye nafasi ya karatasi hazikusomwa: {n}.';
$ec_lang['lpn_dxfnet_note_tag_unknown']='Lebo hizi za sifa si zile ambazo ukurasa huu huandika kwa kizuizi chake, na thamani zake hazikuletwa.';
$ec_lang['lpn_dxfnet_note_block_unknown']='Vizuizi hivi si kizuizi ambacho ukurasa huu huandika kwa tabaka lake, na havikuletwa.';
$ec_lang['lpn_dxfnet_note_bad_id']='Vipengele hivi vina kitambulisho ambacho ni tupu, kirefu kuliko herufi 31, au kina nafasi, nukta-mkato au alama ya nukuu, na havikuletwa.';
$ec_lang['lpn_dxfnet_note_dup_id']='Vitambulisho hivi vimetajwa na zaidi ya kipengele kimoja cha aina ileile. Cha kwanza tu kililetwa.';
$ec_lang['lpn_dxfnet_note_no_position']='Vizuizi hivi havina nafasi inayoweza kutumika na havikuletwa.';
$ec_lang['lpn_dxfnet_note_link_no_block']='Polilaini hizi hazina kizuizi katikati yake cha kueleza kitambulisho na sifa za kiungo, na hazikuletwa.';
$ec_lang['lpn_dxfnet_note_block_no_line']='Vizuizi hivi vya viungo havina polilaini inayopita katikati yake, na havikuletwa.';
$ec_lang['lpn_dxfnet_note_line_no_block']='Mistari hii ya huduma inaishia pasipo kizuizi cha mteja, na haikuletwa.';
$ec_lang['lpn_dxfnet_note_end_ambiguous']='Viungo hivi vina mwisho ambapo vifundo viwili viko kwenye nukta ileile, kwa hiyo haiwezekani kubaini kiungo kinaishia kwenye kifundo kipi, na havikuletwa.';
$ec_lang['lpn_dxfnet_note_end_no_node']='Viungo hivi vina mwisho ambapo hakuna kifundo, na havikuletwa.';
$ec_lang['lpn_dxfnet_note_end_loop']='Viungo hivi vinaanzia na kuishia kwenye kifundo kimoja, na havikuletwa.';
$ec_lang['lpn_dxfnet_note_pump_no_curve']='Pampu hizi hazitaji mkondo wa kimo, kwa hiyo Kokotoa haitatoa matokeo ya awali hadi kila moja ipewe mkondo.';
$ec_lang['lpn_dxfnet_note_crs_unknown']='Faili la maelezo linataja mfumo wa kuratibu ambao ukurasa huu haujui, kwa hiyo mchoro ulifunguliwa kama gridi, bila mahali kwenye ramani.';
$ec_lang['lpn_dxfnet_note_method']='Fomula ya upotevu wa kimo haimo kwenye faili, kwa hiyo Hazen-Williams ilidhaniwa. Thamani za usuguo zilisomwa kama C ya Hazen-Williams.';
$ec_lang['lpn_dxfnet_note_geo_export']='Mchoro huu ulihamishwa kutoka mradi wa latitudo na longitudo. Hufunguka katika {crs}, kwa mita, mahali pale pale kwenye ramani.';
$ec_lang['lpn_dxfnet_note_sections_read']='Sehemu za EPANET zilizopachikwa kwenye mchoro zilisomwa: {sections}.';
$ec_lang['lpn_dxfnet_note_sections_unread']='Sehemu za EPANET zilizopachikwa kwenye mchoro hazikuweza kusomwa kama faili la EPANET, kwa hiyo hakuna iliyoletwa.';
$ec_lang['lpn_dxfnet_count_nodes']='Miunganiko, hifadhi za maji na matanki {n}.';
$ec_lang['lpn_dxfnet_count_links']='Mabomba, pampu na vali {n}.';
$ec_lang['lpn_dxfnet_count_customers']='Wateja {n}.';
$ec_lang['lpn_dxfnet_held_custom']='sifa maalum';
$ec_lang['lpn_dxfnet_held_text']='vipengee vya Maandishi vya ramani na nafasi za lebo zilizowekwa kwa mkono';
$ec_lang['lpn_dxfnet_note_unit_unknown']='Mchoro unaeleza vipimo hivi, ambavyo ukurasa huu haujui. Vipimo vinavyotumika vilihifadhiwa badala yake.';
$ec_lang['lpn_dxfnet_note_coord_unit']='Mchoro unaeleza viwianishi vyake katika {coord} na urefu wake katika {length}. Viwianishi vilisomwa kama {length}.';
$ec_lang['lpn_dxfnet_note_customer_loose']='Mistari ya huduma ya wateja hawa haianzii kwenye bomba wala kwenye kifundo. Wateja waliwekwa bila muunganisho.';
$ec_lang['lpn_dxfnet_note_not_held']='Faili la DXF halishikilii haya, kwa hiyo hakuna lililoletwa:';
$ec_lang['lpn_dxfnet_none']='Hakuna kilicholetwa kutoka {file}. Haina vizuizi kwenye tabaka zinazoanza na {prefix} ambavyo ukurasa huu unaweza kusoma.';
$ec_lang['lpn_dxfnet_report_lead']='Kile ambacho hakikusomwa, na kila badiliko lililofanywa wakati wa kuleta, kimeorodheshwa hapa chini pamoja na tabaka, kizuizi au kitambulisho husika:';
$ec_lang['lpn_shapes_every_scenario']='Vielelezo huonekana katika kila senario.';
$ec_lang['lpn_shapes_this_scenario']='Vielelezo huonekana katika {scenario} pekee.';
$ec_lang['lpn_library_import_every_scenario']='Kila senario inaweza kuvitumia.';
$ec_lang['lpn_menu_back']='Rudi';
$ec_lang['lpn_diag_valve_conflict']='Vali hizi za kudhibiti zimeunganishwa kwa njia ambayo EPANET hairuhusu, kama vali mbili za kupunguza shinikizo mfululizo. Weka bomba fupi kati yake:';
$ec_lang['lpn_diag_gpv_curve_order']='Mikondo ya upotevu wa kimo ya vali hizi za matumizi ya jumla haiwezi kusomwa: kila mtiririko lazima uwe mkubwa kuliko ule uliotangulia, na mkondo wa nukta moja unahitaji mtiririko juu ya sifuri:';
$ec_lang['lpn_gpv_one_point_note']='⚠ Vali hizi za matumizi ya jumla zina mkondo wa upotevu wa kimo wenye nukta moja tu, kwa hiyo upotevu wake wa kimo ulichukuliwa kuwa sawia na mtiririko, kupitia nukta hiyo: {ids}';
$ec_lang['lpn_gis_title']='Tabaka za nyuma kutoka seva ya GIS';
$ec_lang['lpn_gis_unlocatable']='Tabaka za nyuma zinahitaji mradi uliowekwa kwenye dunia.';
$ec_lang['lpn_gis_kind']='Aina ya seva';
$ec_lang['lpn_gis_kind_xyz']='URL ya vigae';
$ec_lang['lpn_gis_kind_wms']='WMS';
$ec_lang['lpn_gis_kind_arcgis']='ArcGIS REST (MapServer)';
$ec_lang['lpn_gis_url']='Anwani ya seva';
$ec_lang['lpn_gis_wms_layers']='Majina ya tabaka za WMS (yametenganishwa kwa koma)';
$ec_lang['lpn_gis_add']='Ongeza tabaka';
$ec_lang['lpn_gis_menu']='Ongeza tabaka…';
$ec_lang['lpn_gis_draw']='Onyesha';
$ec_lang['lpn_gis_opacity']='Uwazi';
$ec_lang['lpn_gis_note']='Kuongeza tabaka hutuma eneo lililo kwenye skrini, na anwani yako ya IP, kwa seva unayoitaja. Kufungua mradi wenye tabaka hutuma tena eneo hilo na anwani hiyo.';
$ec_lang['lpn_gis_err_address']='Anwani ya seva lazima ianze na https://.';
$ec_lang['lpn_gis_err_template']='URL ya vigae lazima iwe na {z}, {x} na {y}.';
$ec_lang['lpn_gis_err_layers']='Ingiza angalau jina moja la tabaka la WMS.';
$ec_lang['lpn_gis_err_mapserver']='Anwani ya ArcGIS lazima iishie na /MapServer.';
$ec_lang['lpn_gis_unreachable']='haipatikani';
$ec_lang['lpn_gis_failed']='{host} haikurudisha picha ya ramani. Tabaka lake halichorwi.';
$ec_lang['lpn_screenshot_no_gis']='Tabaka la nyuma kutoka seva ya GIS halikuweza kujumuishwa.';
$ec_lang['lpn_export_holds_scenario']='Inashikilia senario {scenario} pekee.';
$ec_lang['lpn_export_holds_base']='Inashikilia senario ya Msingi pekee.';
$ec_lang['lpn_geojson_results_other']='Hakuna matokeo yaliyojumuishwa, kwa sababu matokeo yaliyo kwenye skrini ni ya senario {scenario}.';
$ec_lang['lpn_survey_added_scenario']='Vifundo viliongezwa kwenye {scenario}. Katika Msingi havifanyi kazi.';
$ec_lang['lpn_pane_pasted_scenario']='Thamani hizi ni thamani maalum katika senario {scenario}.';
$ec_lang['lpn_pane_pasted_overrides']='Thamani maalum mpya ({n}).';
$ec_lang['lpn_run_of_scenario']='Matokeo ya senario {scenario}.';
$ec_lang['lpn_calib_scenario']='Imelinganishwa na matokeo ya senario {scenario}.';
$ec_lang['lpn_export_leaves_alternatives']='Mbadala zilizohifadhiwa katika mradi huu hazimo kwenye faili.';
$ec_lang['lpn_export_confirm_title']='Hamisha {format}';
$ec_lang['lpn_noscn_lead']='Mradi huu una senario {n}, lakini {format} halina senario wala mbadala.';
$ec_lang['lpn_noscn_fmt_inp']='faili la EPANET';
$ec_lang['lpn_noscn_fmt_geojson']='faili la GeoJSON';
$ec_lang['lpn_noscn_fmt_dxf']='faili la DXF';
$ec_lang['lpn_export_goes_scenario']='Inahamisha senario "{scenario}" kwa jina la kipekee la faili.';
$ec_lang['lpn_export_goes_base']='Inahamisha senario ya Msingi.';
$ec_lang['lpn_export_receipt_heading']='Imehamisha {file} kutoka {scenario} ya {project}.';
$ec_lang['lpn_export_receipt_note']='Huu ni uhamishaji, si uhifadhi: mradi huu haujaunganishwa na faili.';
$ec_lang['lpn_dxf_exported_geo_tail']='Viwianishi vyake ni {crs}, kwa mita, si latitudo na longitudo.';
$ec_lang['lpn_field_auto_length']='Urefu wa kiotomatiki';
$ec_lang['lpn_edit_pipetypes']='Hariri aina…';
$ec_lang['lpn_edit_fittings']='Hariri viungio…';
$ec_lang['lpn_edit_curves']='Hariri mikondo…';
$ec_lang['lpn_field_tank_level_short']='Kina cha awali';
$ec_lang['lpn_field_tank_minlevel_short']='Kina cha chini';
$ec_lang['lpn_field_tank_maxlevel_short']='Kina cha juu';
$ec_lang['lpn_field_active_short']='Hai';
$ec_lang['lpn_field_cv_short']='Vali ya kuzuia mtiririko kurudi nyuma';
$ec_lang['lpn_field_km_short_tip']='Mgawo wa upotevu mdogo (wa ndani), k: kimo kinachopotea kwenye viungio na mikunjo kando ya bomba, kama kizidisho cha kimo cha kasi.';
$ec_lang['lpn_field_km_fittings_tip']='Mgawo wa upotevu mdogo (wa ndani), k: jumla ya migawo ya orodha ya viungio iliyochaguliwa hapo juu. Chagua "Hakuna orodha ya viungio iliyochaguliwa" ili kuandika thamani.';
$ec_lang['lpn_field_valve_km_short_tip']='Mgawo wa upotevu mdogo (wa ndani), k: upotevu kupitia mwili wa vali wakati vali iko wazi kabisa, kama kizidisho cha kimo cha kasi, pamoja na upotevu wowote kutoka kwenye mpangilio wa vali. Tumia 0 kuupuuza.';
$ec_lang['lpn_reaction_bulk_pipe_tip']='Mgawo wa mwitikio wa wingi: kiwango cha mwitikio ndani ya mwili wa maji katika bomba hili (tazama Msaada wa EPANET). Namba hasi hupunguza kemikali na chanya huiongeza. Tupu humaanisha kutumia mgawo uliowekwa kwa mtandao mzima chini ya Mipangilio, Ukokotoaji, Ubora.';
$ec_lang['lpn_reaction_wall_pipe_tip']='Mgawo wa mwitikio wa ukuta: kiwango cha mwitikio kwenye ukuta wa bomba hili (tazama Msaada wa EPANET). Namba hasi hupunguza kemikali. Tupu humaanisha kutumia mgawo uliowekwa kwa mtandao mzima chini ya Mipangilio, Ukokotoaji, Ubora.';
$ec_lang['lpn_reaction_tank_short_tip']='Mgawo wa mwitikio: kiwango cha mwitikio katika maji yaliyomo kwenye tanki hili, kwa 1/siku. Namba hasi hupunguza kemikali na chanya huiongeza. Tupu humaanisha kutumia mgawo wa mwitikio wa wingi uliowekwa kwa mtandao mzima chini ya Mipangilio, Ukokotoaji, Ubora.';
$ec_lang['lpn_field_tank_level_short_tip']='Kina cha awali: kina cha maji kwenye tanki mwanzoni mwa uendeshaji, kinachopimwa kutoka chini ya tanki kwenda juu.';
$ec_lang['lpn_field_tank_minlevel_short_tip']='Kina cha chini: kina cha chini kabisa kinachoruhusiwa cha maji kwenye tanki, kinachopimwa kutoka chini ya tanki kwenda juu.';
$ec_lang['lpn_field_tank_maxlevel_short_tip']='Kina cha juu: kina cha juu kabisa kinachoruhusiwa cha maji kwenye tanki, kinachopimwa kutoka chini ya tanki kwenda juu.';
$ec_lang['lpn_field_auto_length_tip']='Urefu wa kiotomatiki: ukiwa umewekewa alama, urefu hupimwa kando ya mteremko: kando ya mstari uliochorwa, pamoja na kupanda au kushuka kati ya miinuko ya ncha mbili, na hufuata mchoro kifundo kinapohamishwa au mwinuko wa mwisho unapobadilika. Ondoa alama kwenye kisanduku ili kuandika urefu wako mwenyewe.';
$ec_lang['u_millifeet']='milifuti';
$ec_lang['lpn_pane_paste_text_no_words']='Safu mlalo {row}: Maandishi mapya yanahitaji maneno yake.';
$ec_lang['lpn_field_tank_minvol']='Ujazo wa chini kabisa';
$ec_lang['lpn_field_tank_minvol_tip']='Ujazo wa maji kwenye tanki katika kina chake cha chini kabisa, katika kitengo cha Ujazo, kwa tanki lenye sakafu iliyoinama au iliyopinda; 0 hutumia kipenyo cha tanki na kina cha chini kabisa, na mkondo wa ujazo huubatilisha.';
$ec_lang['lpn_field_tank_overflow']='Inaweza kufurika';
$ec_lang['lpn_field_tank_overflow_tip']='Chagua Ndiyo ili tanki lililojaa litoe maji yasiyoweza kuhifadhiwa, hivyo bomba linaloingia kwake hubaki wazi. Chagua Hapana ili kufunga bomba linaloingia kwenye tanki lililojaa. Ni uigaji wa kipindi kirefu cha muda pekee unaotumia mpangilio huu.';
$ec_lang['lpn_popup_boxtitle_of']='Sifa: {asset}';
$ec_lang['lpn_ovm_push_ask']='Hamisha thamani hii maalum juu hadi {target}?';
$ec_lang['lpn_ovm_push_others']=' Senario {n} zinazoirithi zitabadilika.';
$ec_lang['lpn_ovm_push_ask_cur']='Hamisha thamani hii maalum juu? Thamani ya sasa katika {target}: {old}.';
$ec_lang['lpn_ovm_push_tip']='Hamisha thamani hii maalum juu';
$ec_lang['lpn_export_table_scn_keeps']='Ukichagua Yote, faili lina karatasi moja kwa kila senario. Senario mzazi, mbadala, na urithi havimo kwenye faili.';
$ec_lang['lpn_contour_follows']='Hutumia mipangilio ya "{link}" ya mradi.';
$ec_lang['lpn_contour_none_note']='Hakuna cha kuchora: "Paka rangi vifundo kwa" imewekwa "Hakuna rangi".';
$ec_lang['lpn_file_export_item_wtg']='Faili la .wtg…';
$ec_lang['lpn_file_export_wtg_tip']='Pakua mtandao huu kama mradi wa .wtg: faili la .wtg na hifadhidata yake ya .wtg.sqlite, pamoja katika .zip moja.';
$ec_lang['lpn_wtg_export_lost_lead']='Uhamishaji huu bado haundiki yafuatayo:';
$ec_lang['lpn_wtg_export_lost_quality']='Ubora wa maji: uchambuzi, miitikio, vyanzo, na uchanganyaji wa tanki.';
$ec_lang['lpn_wtg_export_lost_energy_price']='Muundo wa bei ya nishati ambao mradi haujauelezea.';
$ec_lang['lpn_wtg_export_lost_rules']='Vidhibiti vya msingi wa kanuni ambavyo haviandikwi (kanuni {ids}).';
$ec_lang['lpn_wtg_export_lost_controls_pressure']='Vidhibiti vya shinikizo la muunganiko au hali nyingine (viungo {ids}). Kila kimoja huandikwa kama saa zisizobadilika ambazo uendeshaji wa EPANET ulifungua au kufunga kiungo.';
$ec_lang['lpn_wtg_export_lost_tank_mixing']='Muundo wa uchanganyaji wa tanki (matanki {ids}). Matanki huandikwa yakiwa yamechanganyika kikamilifu.';
$ec_lang['lpn_wtg_export_lost_positions']='Nafasi halisi za ramani. Vipengele huwekwa kwa futi kwa kipimo kimoja, kwa hiyo mchoro hubaki na umbo lake lakini si mahali pake.';
$ec_lang['lpn_wtg_export_lost_demand_multiplier']='Kizidishi cha mahitaji {value}, kama mpangilio. Kila mahitaji huandikwa tayari yamezidishwa nacho.';
$ec_lang['lpn_wtg_export_lost_demand_model']='Muundo wa mahitaji {value} (uchambuzi unaoendeshwa na shinikizo). Haundikwi, kwa hiyo uendeshaji hutumia mahitaji kama yalivyotajwa.';
$ec_lang['lpn_wtg_export_lost_texts']='Maandishi kwenye ramani.';
$ec_lang['lpn_wtg_export_lost_backdrop']='Picha ya nyuma.';
$ec_lang['lpn_wtg_export_t_layout']='Kiolezo cha uhamishaji hakilingani na muundo wa faili ambazo uhamishaji huu huandika.';
$ec_lang['lpn_wtg_export_t_gpv_curve']='Vali {id} haina mkondo wa upotevu wa kimo katika mradi huu.';
$ec_lang['lpn_wtg_export_t_vol_range']='Mkondo wa ujazo wa tanki {id} hauenei katika upeo wa kina cha maji cha tanki.';
$ec_lang['lpn_wtg_export_t_head_pattern']='Hifadhi {id} inataja muundo wa kimo ambao mradi huu haujauelezea.';
$ec_lang['lpn_wtg_export_t_vol_missing']='Tanki {id} linataja mkondo wa ujazo ambao mradi huu haujauelezea.';
$ec_lang['lpn_wtg_export_t_asset_kind']='Kipengele {id} ni cha aina ambayo uhamishaji huu haundiki.';
$ec_lang['lpn_wtg_export_t_offline']='Uhamishaji unahitaji muunganisho na tovuti hii mara ya kwanza, ili kupakia kiolezo chake, injini ya hifadhidata, na injini ya EPANET. Kagua muunganisho kisha ujaribu tena.';
$ec_lang['lpn_wtg_export_t_integrity']='Faili zilishindwa ukaguzi wa uadilifu baada ya kuandikwa, kwa hiyo hazikutolewa kupakuliwa.';
$ec_lang['lpn_wtg_export_no_empty']='Mradi huu hauna vifundo, kwa hiyo hakuna cha kuhamisha.';
$ec_lang['lpn_wtg_export_no_units']='Mtandao huu hauwezi kuandikwa: kitengo chake cha mtiririko ni {unit}, na gpm pekee ndicho huandikwa.';
$ec_lang['lpn_wtg_export_no_headloss']='Mtandao huu hauwezi kuandikwa: ni fomula ya upotevu wa kimo ya Hazen-Williams pekee huandikwa, na mradi huu unatumia {method}.';
$ec_lang['lpn_wtg_export_no_pump_curve']='Mtandao huu hauwezi kuandikwa: pampu {ids} hazina mkondo wa kimo wa nukta tatu au nukta moja. Pampu ya nguvu, au mkondo wa kimo wenye idadi nyingine ya nukta, haundikwi.';
$ec_lang['lpn_wtg_export_refused']='Mradi huu hauwezi kuandikwa kama mradi wa .wtg: {detail}';
$ec_lang['lpn_wtg_export_working']='Inaandika mradi wa .wtg…';
$ec_lang['lpn_wtg_export_failed']='Mradi wa .wtg haukuandikwa: {detail}';
$ec_lang['lpn_wtg_export_exported']='Imehamisha {zip}, lenye {wtg} na {sqlite}.';
$ec_lang['lpn_wtg_export_extract']='Fungua faili la .zip kwenye folda moja, kisha fungua faili la .wtg.';
$ec_lang['lpn_wtg_export_left_out']='Havikuandikwa: {items}';
$ec_lang['lpn_inp_drop_dup_pattern']='Vitambulisho hivi vya miundo vimeelezwa mahali pamoja zaidi ya mara moja katika faili hili. EPANET huongeza vizidishi vya baadaye kwenye vya kwanza, kwa hiyo kila kimoja ni muundo mmoja, na ukurasa huu huusoma vivyo hivyo. Kila kipengee kinatoa mistari ambapo vizidishi vyake vinaanzia.';
$ec_lang['lpn_inp_drop_dup_curve']='Vitambulisho hivi vya mikondo vimeelezwa mahali pamoja zaidi ya mara moja katika faili hili. EPANET huongeza nukta za baadaye kwenye za kwanza, kwa hiyo kila kimoja ni mkondo mmoja, na ukurasa huu huusoma vivyo hivyo. Kila kipengee kinatoa mistari ambapo nukta zake zinaanzia.';
$ec_lang['lpn_inp_dup_pattern_entry']='Muundo {id} (mistari {lines})';
$ec_lang['lpn_inp_dup_curve_entry']='Mkondo {id} (mistari {lines})';
$ec_lang['lpn_inp_dup_and']=' na ';
$ec_lang['lpn_inp_dup_comma']=', ';
$ec_lang['lpn_inp_drop_control_comments']='Maoni haya mwishoni mwa mistari ya vidhibiti hayakuingizwa, kwa sababu vidhibiti hivyo havikuingizwa. Kila kidhibiti kilichoweza kuingizwa kiliingizwa.';
$ec_lang['lpn_inp_drop_quality_options']='Faili hili linataja chaguo za ubora wa maji za EPANET: chaguo la Quality, linalotaja aina ya uchambuzi wa ubora wa maji, na mipangilio miwili inayoambatana na kemikali, Diffusivity na Quality tolerance. Zote tatu huhifadhiwa na kutumika. Umri wa maji, ufuatiliaji wa chanzo, na uchambuzi wa kemikali kila kimoja hukokotolewa hapa, na mipangilio miwili ya kemikali hutumika uchambuzi wa kemikali unapokokotolewa. Zote huandikwa tena ukihifadhi faili la EPANET.';
$ec_lang['lpn_inpalt_lead']='Faili hili hubadilisha thamani katika makundi yaliyo hapa chini. Kwa kila kundi, chagua mbadala utakaopokea thamani zake.';
$ec_lang['lpn_inpalt_base_note']='Kila senario hurithi mbadala wa Msingi, kwa hiyo kuuchagua hubadilisha thamani katika kila senario.';
$ec_lang['lpn_inpalt_heading']='Mbadala wa {category}';
$ec_lang['lpn_inpalt_own']='Mbadala wa {scenario} wenyewe';
$ec_lang['lpn_inpalt_shared']='{alternative}, unaotumiwa pia na {scenarios}';
$ec_lang['lpn_inpalt_more']='na wengine ({n})';
$ec_lang['lpn_inpalt_new']='Mbadala mpya, mtoto wa {parent}';
$ec_lang['lpn_inpalt_name']='Jina la mbadala mpya';
$ec_lang['lpn_inpalt_base']='Mbadala wa Msingi';
$ec_lang['lpn_inpalt_receipt']='Mbadala uliopokea thamani: {list}';
$ec_lang['lpn_inpalt_cancelled']='Hakuna kilichobadilishwa.';
$ec_lang['lpn_settings_row_contour_show']='Onyesha mchoro wa kontua';
$ec_lang['lpn_settings_viscosity']='Mnato';
$ec_lang['lpn_settings_viscosity_tip']='EPANET husoma thamani juu ya 0.001 kama uwiano wa mnato wa maji kwenye nyuzi joto 20 za Selsiasi, na thamani ya 0.001 au chini kama mnato wa kinematiki wenyewe, katika ft²/s kwa vitengo vya mtiririko vya Marekani na m²/s kwa vitengo vya mtiririko vya SI. Hubadilisha jibu chini ya mbinu ya Darcy-Weisbach pekee.';
$ec_lang['lpn_settings_color_node_field_tip']='Huweka rangi za vifundo kutoka sifa hii. Mchoro wa kontua hutumia sifa hiyo hiyo.';
$ec_lang['lpn_settings_color_ramp_node_tip']='Huweka rangi za vifundo, mchoro wa kontua, na ufunguo wake wa rangi.';
$ec_lang['lpn_time_epanet_fallback']='Kitatuzi cha EPANET hakikuweza kupakiwa, kwa hiyo kitatuzi kilichojengwa ndani kiliendesha mtandao huu.';
$ec_lang['lpn_time_epanet_fallback_why']='Kitatuzi kilichojengwa ndani kiliendesha mtandao huu, kwa sababu kitatuzi cha EPANET hakikuweza kutumika. {reason}';
$ec_lang['lpn_settings_solver']='Kitatuzi';
$ec_lang['lpn_quality_diffusivity']='Usambaaji';
$ec_lang['lpn_quality_diffusivity_tip']='EPANET husoma thamani juu ya 0.0001 kama uwiano wa usambaaji wa klorini majini, na thamani ya 0.0001 au chini kama usambaaji wenyewe, katika ft²/s kwa vitengo vya mtiririko vya Marekani na m²/s kwa vitengo vya mtiririko vya SI. Ukiachwa wazi hutumia chaguo-msingi la EPANET la 1.0.';
$ec_lang['lpn_library_import_comments']='Safu za maoni zilizonakiliwa pamoja na vitu vilivyoingizwa: {n}';
$ec_lang['lpn_library_import_comments_left']='Safu za maoni zilizoachwa kwa sababu kitu kilicho chini ya kila moja kiliruka, au hakuna kinachofuata: {n}';
$ec_lang['lpn_inp_export_flat_label_semicolon']='Maandishi ({n}) katika mradi huu yana nukta mkato, na EPANET hukata Maandishi kwenye nukta mkato ya kwanza. Kila moja huandikwa kamili kwenye faili, na EPANET itasoma sehemu iliyo kabla ya nukta mkato pekee.';
$ec_lang['lpn_library_comment_add']='Ongeza maoni';
$ec_lang['lpn_library_comment']='Maoni';
$ec_lang['lpn_library_move_top']='Hamisha juu kabisa';
$ec_lang['lpn_library_move_bottom']='Hamisha chini kabisa';
$ec_lang['lpn_library_move_group']='Hamisha kipengee kilichochaguliwa';
$ec_lang['lpn_library_move_tip']='Huhamisha kipengee kilichochaguliwa. Bofya kipengee ili kukichagua. Mpangilio huhifadhiwa pamoja na mradi.';
$ec_lang['lpn_library_move_tip_controls']='Vidhibiti viwili vikibadilisha kiungo kimoja wakati mmoja, kidhibiti kilicho karibu zaidi na mwisho wa orodha ndicho kinachotumika.';
$ec_lang['lpn_library_move_tip_rules']='Kanuni mbili zikidai hatua zinazopingana kwenye kiungo kimoja, kanuni yenye namba kubwa ya PRIORITY ndiyo inayotumika, na PRIORITY zikiwa sawa kanuni iliyo karibu zaidi na juu ya orodha ndiyo inayotumika.';
$ec_lang['lpn_library_move_tip_none']='Mpangilio hautabadilisha uendeshaji.';
$ec_lang['lpn_guide_lib_order_none']='Mpangilio wa orodha za miundo, mikondo, aina za bomba, na viungio hautabadilisha uendeshaji kamwe.';
$ec_lang['lpn_engine_native_used']='Imetatuliwa kwa kitatuzi kilichojengwa ndani.';
$ec_lang['lpn_engine_epanet_used']='Imetatuliwa kwa kitatuzi cha EPANET.';
$ec_lang['lpn_diag_rules_refused']='EPANET haikubali kanuni hizi. Kifungu katika kila moja si halali kwa kipengele kinachorejelea, au kinatoa thamani isiyoweza kusomwa. Zirekebishe au zifute:';
$ec_lang['lpn_diag_control_refused']='EPANET haikubali vidhibiti kwenye viungo hivi, kwa sababu kidhibiti hakiwezi kuathiri vali ya kuzuia kurudi nyuma, mpangilio wa namba hauwezi kudhibiti vali ya matumizi ya jumla, na mpangilio wa bomba au pampu hauwezi kuwa hasi. Rekebisha au futa vidhibiti kwenye:';
$ec_lang['lpn_diag_rule_step_refused']='Kanuni zinahitaji hatua ya muda ya haidroliki ya angalau sekunde 10. EPANET hutathmini kanuni kwa moja ya kumi ya hatua ya muda ya haidroliki, kwa sekunde nzima, na matokeo ya 0 hayawezi kuendeshwa. Ongeza hatua ya muda ya haidroliki au futa kanuni.';
$ec_lang['lpn_diag_speed_pattern_refused']='Pampu hizi zinatumia muundo wa kasi ambao haupo au una thamani hasi. Muundo wa kasi lazima uwepo na uwe na thamani za 0 au zaidi:';
$ec_lang['lpn_diag_tank_curve_refused']='Mikondo ya ujazo ya matanki haya haiwezi kutumika. Mkondo unahitaji angalau nukta mbili, kila kina kikiwa kikubwa kuliko cha kabla yake, na upeo unaofika kutoka kina cha chini hadi kina cha juu cha tanki:';
$ec_lang['lpn_diag_tank_levels_refused']='Kina cha awali cha matanki haya hakiko kati ya kina cha chini na kina cha juu:';
$ec_lang['lpn_diag_quality_refused']='EPANET haikubali ingizo hili la ubora wa maji: aina ya chanzo, muundo wa chanzo au mfano wa uchanganyaji usiokuwepo, hatua ya muda ya ubora ya sekunde 0 (hatua ya muda ya haidroliki chini ya sekunde 10 bila hatua ya muda ya ubora iliyotajwa), au faili la EPANET-MSX lisiloweza kusomwa. Yarekebishe:';
$ec_lang['lpn_diag_energy_refused']='EPANET haikubali ingizo hili la nishati: bei hasi au gharama ya mahitaji hasi, ufanisi wa 0 au chini, muundo wa bei usiokuwepo, au mkondo wa ufanisi ambao mtiririko wake haupandi. Yarekebishe:';
$ec_lang['lpn_diag_builtin_stopped']='Kitatuzi kilichojengwa ndani kilisimama, kwa hiyo uendeshaji hauna matokeo. Ili kuendesha mtandao huu kwa kitatuzi cha EPANET, badilisha mpangilio katika Mipangilio, Ukokotoaji, Kitatuzi.';
$ec_lang['lpn_diag_builtin_stopped_at']='Kitatuzi kilichojengwa ndani kilisimama saa {time}, kwa hiyo uendeshaji hauna matokeo. Ili kuendesha mtandao huu kwa kitatuzi cha EPANET, badilisha mpangilio chini ya Ukokotoaji, Kitatuzi katika Mipangilio.';
$ec_lang['lpn_diag_builtin_error']='Hitilafu ilitokea katika kitatuzi kilichojengwa ndani: {message}';
$ec_lang['lpn_velocity_warn']='⚠ Kasi ya bomba {id} ni {velocity} saa {time}, juu ya kikomo.';
$ec_lang['lpn_velocity_warn_steady']='⚠ Kasi ya bomba {id} ni {velocity}.';
$ec_lang['lpn_velocity_warn_more']='⚠ Mabomba mengine juu ya {limit}: {n}.';
$ec_lang['lpn_settings_velocity_limit']='Kikomo cha onyo la kasi';
$ec_lang['lpn_settings_velocity_limit_tip']='Kasi ambayo juu yake uendeshaji huripoti bomba lenye kasi ya juu kabisa na mabomba mengine mangapi pia huvuka. Ukiachwa wazi hutumia chaguo-msingi. Sifuri huzima onyo.';
$ec_lang['lpn_diag_pda_pressure_gap']='EPANET haikubali mipaka hii ya mahitaji yanayoendeshwa na shinikizo: Shinikizo linalohitajika lazima lizidi Shinikizo la chini kabisa kwa angalau {limit}.';
$ec_lang['u_gal']='gal';
$ec_lang['u_mgal']='MG';
$ec_lang['u_l']='L';
$ec_lang['u_megaliter']='ML';
$ec_lang['lpn_tool_add_virtual']='Bomba dhahania';
$ec_lang['lpn_tool_add_pumpplus']='Pampu+';
$ec_lang['lpn_tool_add_pumpplus_tip']='Ongeza pampu, kifundo chake cha juu ya mkondo, na kifundo chake cha chini ya mkondo katika nukta moja. Bainisha mahali kwenye ramani, au bainisha bomba ili kuligawanya na kuweka pampu mahali pa kuvunjika.';
$ec_lang['lpn_mode_add_pumpplus']='Hali: Ongeza Pampu+. Bainisha mahali kwenye ramani ili kuongeza pampu pamoja na vifundo vyake vya juu na chini ya mkondo, au bainisha bomba ili kuligawanya na kuweka pampu mahali pa kuvunjika. Bonyeza Escape au badilisha kwenda hali ya Chagua ili kusimama.';
$ec_lang['lpn_tool_add_valveplus']='Vali+';
$ec_lang['lpn_tool_add_valveplus_tip']='Ongeza vali, kifundo chake cha juu ya mkondo, na kifundo chake cha chini ya mkondo katika nukta moja. Bainisha mahali kwenye ramani, au bainisha bomba ili kuligawanya na kuweka vali mahali pa kuvunjika.';
$ec_lang['lpn_mode_add_valveplus']='Hali: Ongeza Vali+. Bainisha mahali kwenye ramani ili kuongeza vali pamoja na vifundo vyake vya juu na chini ya mkondo, au bainisha bomba ili kuligawanya na kuweka vali mahali pa kuvunjika. Bonyeza Escape au badilisha kwenda hali ya Chagua ili kusimama.';
$ec_lang['lpn_tool_add_well']='Kisima';
$ec_lang['lpn_tool_add_well_tip']='Ongeza kisima: hifadhi yake ya maji ya ardhini, vali ya drawdown, kifundo cha pampu, pampu, na kifundo cha utoaji katika nukta moja. Bainisha mahali kwenye ramani, au bainisha bomba ili kuligawanya na kuweka kisima mahali pa kuvunjika. Maelezo na Tagi ya Kisima ni yale ya kifundo chake cha utoaji, muunganiko unaoshiriki Kitambulisho cha Kisima.';
$ec_lang['lpn_mode_add_well']='Hali: Ongeza Kisima. Bainisha mahali kwenye ramani ili kuongeza kisima pamoja na hifadhi yake ya maji ya ardhini, vali ya drawdown, kifundo cha pampu, pampu, na kifundo cha utoaji, au bainisha bomba ili kuligawanya na kuweka kisima mahali pa kuvunjika. Bonyeza Escape au badilisha kwenda hali ya Chagua ili kusimama.';
$ec_lang['lpn_tool_add_welltank']='Kisima chenye tanki';
$ec_lang['lpn_tool_add_welltank_tip']='Ongeza kisima chenye tanki: kisima, tee, na tanki, kila kimoja katika nukta unayobainisha, vilivyounganishwa kwa mabomba. Pampu ya kisima inaweza kudhibitiwa na kiwango cha tanki. Bainisha kisima kwanza, kwenye ramani au kwenye bomba ili kuligawanya, kisha tee, kisha tanki. Maelezo na Tagi ya Kisima ni yale ya kifundo chake cha utoaji, muunganiko unaoshiriki Kitambulisho cha Kisima.';
$ec_lang['lpn_mode_add_welltank']='Hali: Ongeza Kisima chenye tanki. Bainisha mahali kwenye ramani kwa ajili ya kisima, au bainisha bomba ili kuligawanya na kuweka kisima mahali pa kuvunjika. Kisha bainisha tee na tanki. Bonyeza Escape au badilisha kwenda hali ya Chagua ili kusimama.';
$ec_lang['lpn_tool_add_welltankp']='Kisima chenye tanki la shinikizo';
$ec_lang['lpn_tool_add_welltankp_tip']='Ongeza kisima chenye tanki la shinikizo: kisima, tee, na tanki la kibofu, kila kimoja katika nukta unayobainisha, vilivyounganishwa kwa mabomba. Tanki husimama juu ya ardhi kwenye mwinuko wa kisima. Toa shinikizo la kuwasha pampu na la kuzima pampu, shinikizo tupu, na ujazo wa tanki. Kisima huandika mkondo wa ujazo wa tanki kutoka sheria ya Boyle, na vidhibiti vya pampu kutoka kwa shinikizo hizo.';
$ec_lang['lpn_mode_add_welltankp']='Hali: Ongeza Kisima chenye tanki la shinikizo. Bainisha mahali kwenye ramani kwa ajili ya kisima, au bainisha bomba ili kuligawanya na kuweka kisima mahali pa kuvunjika. Kisha bainisha tee na tanki. Bonyeza Escape au badilisha kwenda hali ya Chagua ili kusimama.';
$ec_lang['lpn_welltankp_tank_prompt']='Sasa bainisha tanki la shinikizo: mahali kwenye ramani. Bonyeza Escape ili kusimama na kisima na tee yake.';
$ec_lang['lpn_welltankp_tank_refused']='Tanki la shinikizo huundwa mpya. Bainisha mahali kwenye ramani, si tanki lililopo.';
$ec_lang['lpn_welltank_tee_prompt']='Sasa bainisha tee: muunganiko, mahali kwenye bomba, au nukta ya kisima chenyewe. Bonyeza Escape ili kusimama na kisima peke yake.';
$ec_lang['lpn_welltank_tank_prompt']='Sasa bainisha tanki: tanki au mahali kwenye ramani. Bonyeza Escape ili kusimama na kisima na tee yake.';
$ec_lang['lpn_welltank_tee_refused']='Tee lazima iwe muunganiko usio sehemu ya mkusanyiko mwingine. Bainisha tee tena.';
$ec_lang['lpn_welltank_tank_refused']='Tanki lazima liwe tanki lisilo sehemu ya mkusanyiko mwingine. Bainisha tanki tena.';
$ec_lang['lpn_field_well_static']='Mwinuko wa kiwango tuli cha maji';
$ec_lang['lpn_field_well_static_tip']='Mwinuko wa kiwango tuli cha maji, uso wa maji ya ardhini pampu ikiwa imezimwa. Hifadhi ya maji ya ardhini na kifundo cha pampu viko kwenye mwinuko huu.';
$ec_lang['lpn_well_identity_tip']='Maelezo na Tagi ya Kisima ni yale ya kifundo chake cha utoaji, muunganiko unaoshiriki Kitambulisho cha Kisima.';
$ec_lang['lpn_well_drawdown_valve']='Vali ya drawdown';
$ec_lang['lpn_well_drawdown_curve']='Mkondo wa drawdown';
$ec_lang['lpn_well_drawdown_curve_tip']='Mkondo ulio kwenye kisanduku cha Maktaba unaotoa drawdown chini ya mwinuko wa kiwango tuli cha maji kwa kila kiwango cha kusukuma. Ni mkondo wa upotevu wa kimo na unajumuisha nukta 0, 0.';
$ec_lang['lpn_well_pump_curve_tip']='Mkondo ulio kwenye kisanduku cha Maktaba unaotoa kimo ambacho pampu huongeza kwa kila mtiririko, kinachoinuliwa kutoka kiwango cha kusukuma (mwinuko wa kiwango tuli cha maji ukiondoa drawdown). Pampu kadhaa zinaweza kutumia mkondo mmoja, na kuuhariri hapo hubadilisha zote.';
$ec_lang['lpn_assembly_explode_well_tip']='Tenganisha hiki kuwa hifadhi yake, vali ya drawdown, kifundo cha vali/pampu, pampu, na kifundo cha utoaji, ambavyo hubaki kwenye mtandao kama vipengele vya kawaida.';
$ec_lang['lpn_assembly_explode_welltank_tip']='Tenganisha hiki kuwa hifadhi yake, vali ya drawdown, kifundo cha vali/pampu, pampu, kifundo cha tee/muunganisho, bomba dhahania, na tanki, ambavyo hubaki kwenye mtandao kama vipengele vya kawaida.';
$ec_lang['lpn_tool_cycle_to']='Bonyeza tena ili kuzunguka hadi {forms}.';
$ec_lang['lpn_assembly_up_head']='Kimo cha juu ya mkondo';
$ec_lang['lpn_assembly_down_head']='Kimo cha chini ya mkondo';
$ec_lang['lpn_assembly_explode']='Tenganisha';
$ec_lang['lpn_assembly_explode_tip']='Tenganisha hiki kuwa vifundo vyake viwili na pampu yake, ambavyo hubaki kwenye mtandao kama vipengele vya kawaida.';
$ec_lang['lpn_assembly_explode_valve_tip']='Tenganisha hiki kuwa vifundo vyake viwili na vali yake, ambavyo hubaki kwenye mtandao kama vipengele vya kawaida.';
$ec_lang['lpn_tool_add_virtual_tip']='Unganisha vifundo viwili kwa bomba dhahania, lisilo na urefu, ujazo, kasi wala upotevu wa kimo. Chagua kifundo cha kuanzia kisha kifundo cha mwisho.';
$ec_lang['lpn_mode_add_virtual']='Hali: Ongeza Bomba Dhahania. Chagua kifundo cha kuanzia kisha kifundo cha mwisho ili kuviunganisha kwa bomba lisilo na urefu, ujazo, kasi wala upotevu wa kimo. Bainisha nukta katika nafasi wazi katikati ili kupinda mstari, au bonyeza Escape ili kuanza upya. Badilisha kwenda hali ya Chagua ili kubadilisha au kuhamisha vipengele, lebo, na Maandishi.';
$ec_lang['lpn_field_virtual_tip']='Bomba dhahania lina urefu, ujazo, muda wa kusafiri, kasi na upotevu wa kimo sifuri. Kipenyo, usuguo, upotevu wa ndani na urefu vilivyo hapa chini havitumiki. Likiondolewa alama, hurudi kuwa bomba la kawaida.';
$ec_lang['lpn_field_virtual_length0']='Bomba dhahania (urefu = 0)';
$ec_lang['lpn_pane_pasted_by_id']='Safu mlalo zilizosasishwa ({updated}). Safu mlalo zilizoongezwa kwenye mtandao ({created}).';
$ec_lang['lpn_pane_pasted_by_id_skipped']='Safu mlalo zilizosasishwa ({updated}). Safu mlalo zilizoongezwa kwenye mtandao ({created}). Seli ambazo hazikubadilishwa ({skipped}).';
$ec_lang['lpn_pane_paste_mix']='Safu mlalo katika ubandikaji huu ({n}). Safu mlalo ambazo Kitambulisho chake tayari kiko kwenye jedwali ({old}): Bandika litabadilisha thamani katika safu mlalo hizo. Safu mlalo zenye Kitambulisho kipya ({new}): Bandika litaziongeza chini ya jedwali. Bofya Bandika ili kufanya yote mawili. Bofya Ghairi ili kutobadilisha chochote.';
$ec_lang['lpn_pane_paste_cols_past']='Safu wima zilizopita mwisho wa jedwali ({n}) hazikubandikwa.';
$ec_lang['lpn_pane_paste_rows_past']='Safu mlalo zilizopita mwisho wa jedwali ({n}) hazikubandikwa.';
$ec_lang['lpn_field_dem_follow']='Fuata DEM';
$ec_lang['lpn_field_dem_follow_tip']='Ikiwa imewekewa alama, Mwinuko wa ardhi husasishwa kutoka DEM ya Mapbox kifundo kinapowekwa au kuhamishwa na kila mradi unapofunguliwa. Kuandika Mwinuko huondoa alama ya Fuata DEM.';
$ec_lang['lpn_field_tank_initvol']='Ujazo wa awali';
$ec_lang['lpn_popup_pressure_tank']='Tanki la shinikizo {id}';
$ec_lang['lpn_guide_lib_cset_term']='Seti za vidhibiti';
$ec_lang['lpn_guide_lib_cset_def']='<p>Vidhibiti na kanuni za mradi huhifadhiwa katika seti za vidhibiti. Kila mradi huanza na seti moja, seti ya kwanza. Juu ya <strong>Vidhibiti</strong> na <strong>Kanuni</strong>, safu ya <strong>Seti ya vidhibiti</strong> huchagua seti inayoonyeshwa na kuhaririwa. Bofya <strong>Seti mpya</strong> kwa seti tupu, au <strong>Nakili seti</strong> kwa nakala ya ile inayoonyeshwa, ndivyo utaratibu tofauti wa uendeshaji unavyotengenezwa. <strong>Badilisha jina la seti</strong> na <strong>Futa seti</strong> hufanya kazi kwenye seti inayoonyeshwa. Seti ya kwanza inaweza kubadilishwa jina lakini haiwezi kufutwa.</p><p>Kidhibiti cha kuwasha na kuzima pampu ambacho <strong>Kisima</strong> huandika ni cha mtandao, kwa hiyo kinatumika katika kila seti na kimeorodheshwa, kwa kusoma tu, katika kila moja. Seti ambayo uendeshaji hutumia ni mpangilio wa <strong>Seti ya vidhibiti</strong> katika <strong>Mipangilio</strong>, <strong>Haidroliki</strong>. Senario inaweza kuweka yake yenyewe, kama mpangilio wowote, na <strong>Kidhibiti cha thamani maalum</strong> huiorodhesha. Senario isiyoweka seti yoyote hutumia seti ya senario inayorithi kutoka kwake, na Msingi hutumia seti ya kwanza isipokuwa iweke nyingine. Kufuta seti huiondoa kwenye kila senario iliyoiweka. Faili la .inp lina seti moja ya vidhibiti, kwa hiyo kuhamisha huandika seti inayotumiwa na senario iliyo wazi, na kuleta faili la .inp huweka vidhibiti vyake kwenye seti ya kwanza.</p>';
$ec_lang['lpn_guide_prop_virtual_term']='Mabomba dhahania';
$ec_lang['lpn_guide_prop_virtual_def']='<p>Bomba dhahania lina urefu, ujazo, muda wa kusafiri, kasi na upotevu wa kimo sifuri. Bomba ni dhahania kisanduku chake cha <strong>Bomba dhahania</strong> kikiwa kimewekewa alama au <strong>Urefu</strong> wake ukiwa 0. <strong>Sifa</strong> kisha huonyesha <strong>Bomba dhahania (urefu = 0)</strong>. Kitatuzi kilichojengwa ndani hulichukulia kama muunganisho wa moja kwa moja na kuripoti kasi yake kuwa 0. EPANET hukataa bomba la urefu 0, kwa hiyo EPANET na faili la .inp lililohamishwa hupewa mbadala wa urefu wa m 0.01, upana mara mbili ya bomba la kawaida kubwa zaidi kwenye mradi (mm 1000 ikiwa hakuna), pamoja na dokezo la ;VIRTUAL: ambalo hulifungua tena kama bomba dhahania hapa. EPANET ya kawaida husoma mbadala huo kama bomba fupi pana.</p>';
$ec_lang['lpn_units_convert_q']='Badilisha viingizo kutoka {old} kuwa {new}?';
$ec_lang['lpn_units_keep']='Dumisha';
$ec_lang['lpn_units_convert_note']='Badilisha huandika upya kila namba katika kipimo kipya, ikizungushwa hadi Desimali zilizotolewa; tupu humaanisha bila kuzungusha. Dumisha huacha kila namba kama ilivyoandikwa na kuisoma katika kipimo kipya. Tengua hurudisha ubadilishaji.';
$ec_lang['lpn_units_convert_drawn']='Urefu wa mabomba, kipenyo cha matanki, na mgawo wa ukuta hubaki kama ulivyoandikwa, kwa sababu mchoro uko katika kipimo cha Urefu. Kitufe cha Dumisha hufasiri namba hizo katika kipimo kipya. Ili kuzibadilisha pamoja na mchoro, chagua Faili, Badilisha kama.';
$ec_lang['lpn_units_length_stayed']='Kipimo cha Urefu kilibaki {unit}.';
$ec_lang['lpn_units_scn_settings']='Mipangilio yenye thamani maalum katika senario';
$ec_lang['lpn_units_zero_warn']='⚠ Kuna thamani ({n}) ambazo zingebadilishwa kuwa 0.';
$ec_lang['lpn_morph_exploded']='Badilisha aina imetenganisha {ids} kuwa vipengele vya kawaida, kama Tenganisha inavyofanya. Tengua huirejesha.';
$ec_lang['lpn_assembly_exploded']='{id} imetenganishwa kuwa vipengele vya kawaida. Tengua huirejesha.';
$ec_lang['lpn_assembly_deleted']='{id} imefutwa pamoja na {parts}. Tengua huirejesha.';
$ec_lang['lpn_edit_reverse']='Pindua mwelekeo';
$ec_lang['lpn_reverse_off_tip']='Chagua bomba, pampu au vali kwanza.';
$ec_lang['lpn_reverse_none']='Chagua angalau bomba, pampu au vali moja kwanza.';
$ec_lang['lpn_reverse_done']='Viungo vilivyopinduliwa: {n}.';
$ec_lang['lpn_reverse_cv']='Vali za kuzuia kurudi nyuma sasa hupitisha mtiririko upande mwingine: {n}.';
$ec_lang['lpn_reverse_skipped']='Havikupinduliwa: {n} (sehemu ya Pampu+, Vali+ au Kisima).';
$ec_lang['lpn_pick_chooser_label']='Chagua mojawapo ya vipengele hapa';
$ec_lang['lpn_paste_skip_pattern']='Havikubandikwa: {n} (muundo hauko kwenye mradi huu).';
$ec_lang['lpn_pgraph_which']='Chora grafu ya kipengele kidogo kipi?';
$ec_lang['lpn_wtg_export_lost_scenario']='Senario {ids} haijaandikwa: {value}';
$ec_lang['lpn_wtg_export_scn_root']='ni Msingi wake yenyewe, na ni senario zilizo watoto wa Msingi pekee huandikwa.';
$ec_lang['lpn_wtg_export_scn_nested']='ni senario zilizo watoto wa Msingi pekee huandikwa.';
$ec_lang['lpn_wtg_export_scn_switching']='pampu na vidhibiti vyake hubadilika kwa nyakati tofauti na katika Msingi, na faili hueleza ratiba ya kubadilisha ya Msingi pekee.';
$ec_lang['lpn_wtg_export_scn_what_assets']='Vipengele vilivyoongezwa au kuondolewa';
$ec_lang['lpn_wtg_export_scn_what_demand_rows']='Idadi ya mahitaji, au muundo wa mahitaji';
$ec_lang['lpn_wtg_export_scn_what_pv_elev']='Mwinuko kwenye pampu au vali';
$ec_lang['lpn_wtg_export_scn_what_file']='Mipangilio ya mradi';
$ec_lang['lpn_wtg_export_scn_what_other']='Sifa nyingine';
$ec_lang['lpn_wtg_export_scn_unreadable']='mtandao wake haukuweza kusomwa.';
$ec_lang['lpn_wtg_export_scn_name']='jina lake tayari linatumiwa na senario au mbadala kwenye faili.';
$ec_lang['lpn_wtg_export_scn_layout']='faili la kiolezo halina safu za kunakili, kwa hiyo hakuna mahali pa kuliandikia.';
$ec_lang['lpn_wtg_export_scn_unsupported']='inatofautiana na Msingi katika sifa ambazo uhamishaji huu hauandiki: {value}.';
$ec_lang['lpn_wtg_export_scn_rule']='Senario huandikwa tu pale inapotofautiana na Msingi katika kipenyo cha bomba, usuguo wa bomba, mwinuko wa muunganiko, au mahitaji ya muunganiko.';
$ec_lang['lpn_wtg_export_scn_autolength']='inabadilisha mwinuko wa muunganiko, na urefu wa mabomba yanayofuata mchoro ({value}) hubadilika pamoja nao. Andika urefu huo ili kuandika senario hii.';
$ec_lang['lpn_wtg_export_scn_what_auto_length']='Urefu wa mabomba yanayofuata mchoro';
$ec_lang['lpn_wtg_export_holds_children']='Ina senario ya Msingi na, kama watoto wa Msingi, senario ({n}): {scenarios}.';
$ec_lang['lpn_inp_drop_assembly']='Faili linaweka pampu hizi katika kikundi pamoja na vifundo visivyokuwepo, kwa hiyo kikundi hakikurejeshwa. Vifundo na pampu zingine ziliingizwa kama vipengele vya kawaida.';
$ec_lang['lpn_inp_drop_assembly_id']='Vikundi hivi vinashiriki Kitambulisho na kikundi kingine, kwa hiyo havikurejeshwa. Vifundo na viungo vyake viliingizwa kama vipengele vya kawaida.';
$ec_lang['lpn_inp_drop_assembly_kind']='Vikundi hivi vinarejelea kipengele ambacho si aina ambayo kikundi kinahitaji, kama pampu ambayo si pampu au tanki ambalo si tanki, kwa hiyo havikurejeshwa. Vifundo na viungo vyake hubaki kama vipengele vya kawaida.';
$ec_lang['lpn_inp_drop_assembly_malformed']='Mistari hii ya ;ASSEMBLY haiko katika umbo ambalo ukurasa huu huandika, kwa hiyo hakuna kikundi kilichorejeshwa kutoka kwayo.';
$ec_lang['lpn_inp_drop_well_tank']='Hivi ni visima vya nukta moja vyenye tanki, umbo ambalo ukurasa huu haulichori tena. Hifadhi yake, vali ya drawdown, pampu, tee, bomba dhahania, na tanki hubaki kama vipengele vya kawaida, na vidhibiti vya pampu yake kama vidhibiti vya kawaida.';
$ec_lang['lpn_inp_drop_missing_default_pattern']='Chaguo la Muundo la faili hili linarejelea muundo ambao faili halifafanui. EPANET haitumii muundo wowote kwa mahitaji yasiyotaja, kwa hiyo mahitaji hayo ni thabiti, na ukurasa huu hufanya vivyo hivyo.';
$ec_lang['lpn_settings_elev_source_follow']='DEM ya Mapbox, pamoja na Fuata DEM';
$ec_lang['lpn_follow_kept']='DEM ya Mapbox haikusomwa kwa vifundo hivi, ambavyo hubaki na mwinuko wao: {ids}.';
$ec_lang['lpn_follow_unavailable']='Fuata DEM inahitaji mradi wa kijiografia na DEM ya Mapbox, ambayo haipatikani hapa.';
$ec_lang['lpn_follow_opened']='Miinuko iliyosasishwa kutoka DEM ya Mapbox na Fuata DEM: {n}.';
$ec_lang['lpn_pane_paste_units_asis']='Vichwa vyenye vitengo tofauti: {cols}. Namba zilichukuliwa kama zilivyoandikwa, katika vitengo vya mradi huu.';
$ec_lang['lpn_pane_paste_refs_unknown']='Miundo isiyo kwenye mradi huu: {ids}. Seli hizo ziliachwa bila kubadilishwa.';
$ec_lang['lpn_settings_control_set']='Seti ya vidhibiti';
$ec_lang['lpn_settings_control_set_tip']='Vidhibiti na kanuni ambazo senario hii huendesha. Seti za vidhibiti hutengenezwa kwenye Maktaba, chini ya Vidhibiti.';
$ec_lang['lpn_ctlset_new']='Seti mpya';
$ec_lang['lpn_ctlset_new_tip']='Tengeneza seti tupu ya vidhibiti.';
$ec_lang['lpn_ctlset_new_prompt']='Jina la seti mpya ya vidhibiti.';
$ec_lang['lpn_ctlset_copy']='Nakili seti';
$ec_lang['lpn_ctlset_copy_tip']='Tengeneza nakala ya seti ya vidhibiti inayoonyeshwa, ili kuibadilisha.';
$ec_lang['lpn_ctlset_copy_prompt']='Jina la nakala ya seti ya vidhibiti {name}.';
$ec_lang['lpn_ctlset_rename']='Badilisha jina la seti';
$ec_lang['lpn_ctlset_rename_tip']='Badilisha jina la seti ya vidhibiti inayoonyeshwa. Senario zinazoitumia hufuata jina jipya.';
$ec_lang['lpn_ctlset_rename_prompt']='Jina jipya la seti ya vidhibiti {name}.';
$ec_lang['lpn_ctlset_delete']='Futa seti';
$ec_lang['lpn_ctlset_delete_tip']='Futa seti ya vidhibiti inayoonyeshwa, pamoja na vidhibiti na kanuni zake.';
$ec_lang['lpn_ctlset_delete_first_tip']='Seti ya kwanza ya vidhibiti haiwezi kufutwa. Jina lake linaweza kubadilishwa.';
$ec_lang['lpn_ctlset_delete_confirm']='Futa seti ya vidhibiti {name} na mistari ya vidhibiti na kanuni inayoshikilia ({n})?';
$ec_lang['lpn_ctlset_delete_users']='Senario hizi huiweka na zitatumia seti inayorithiwa badala yake: {list}.';
$ec_lang['lpn_ctlset_name_empty']='Seti ya vidhibiti inahitaji jina.';
$ec_lang['lpn_ctlset_name_taken']='Seti ya vidhibiti iitwayo {name} tayari ipo.';
$ec_lang['lpn_ctlset_import']='Seti nyingine za vidhibiti';
$ec_lang['lpn_ctlset_import_renamed']='Imebadilishwa jina, kwa sababu mradi huu tayari una seti ya jina hilo: {names}.';
$ec_lang['lpn_ctlset_runs_note']='Senario iliyo wazi hutumia {name}, si seti inayoonyeshwa.';
$ec_lang['lpn_ctlset_load_renamed']='Seti hizi za vidhibiti zilishiriki jina na seti nyingine, kwa hiyo zilibadilishwa jina: {names}.';
$ec_lang['lpn_ctlset_missing']='⚠ Hakuna seti ya vidhibiti iitwayo {name}. Seti iliyoendeshwa ni {used}.';
$ec_lang['lpn_ctlset_import_made']='Seti ya kwanza ya vidhibiti kwenye faili inaitwa {name}. Mradi huu hauna seti ya jina hilo, kwa hiyo ililetwa kama seti mpya.';
$ec_lang['lpn_field_pump_power']='Nguvu ya pampu';
$ec_lang['lpn_field_pump_power_kw']='Nguvu (kW)';
$ec_lang['lpn_field_pump_power_hp']='Nguvu (hp)';
$ec_lang['lpn_field_pump_power_tip']='Nguvu isiyobadilika ambayo pampu hutoa kwa maji katika mtiririko wowote (mpangilio wa POWER wa EPANET kwa pampu). Nguvu-farasi chini ya vitengo vya mtiririko vya Marekani, kilowati vinginevyo. Pampu hueleza nguvu au mkondo wa kimo; kuingiza kimoja huondoa kingine.';
$ec_lang['lpn_inp_drop_pump_power_invalid']='Pampu hizi zinaeleza nguvu ambayo si namba kubwa kuliko sifuri. EPANET hukataa faili kama hilo. Maandishi yalihifadhiwa kama yalivyoandikwa, na pampu hukataliwa mtandao unapotatuliwa hadi ueleze nguvu au mkondo wa kimo.';
$ec_lang['lpn_diag_pump_power_invalid']='Nguvu ya pampu hizi si namba kubwa kuliko sifuri. Eleza nguvu kubwa kuliko sifuri au chagua mkondo wa kimo:';
$ec_lang['lpn_inp_drop_pump_power_curve']='Pampu hizi zinaeleza nguvu na mkondo wa kimo vyote viwili. Kama katika EPANET, kilichoelezwa mwisho kilihifadhiwa na kingine kiliachwa.';
$ec_lang['lpn_crit_nosupply']='Imeachwa bila usambazaji';
$ec_lang['lpn_diag_well_no_curve']='Visima hivi vinahitaji mkondo wa drawdown na mkondo wa kimo cha pampu. Chagua yote mawili kwenye kisanduku cha Sifa cha kila kisima:';
$ec_lang['lpn_diag_well_levels']='Visima hivi vinahitaji kiwango cha pampu kuwaka kilicho chini ya kiwango cha pampu kuzimika, vyote viwili kati ya kina cha chini na cha juu cha tanki. Virekebishe kwenye kisanduku cha Sifa cha kila kisima:';
$ec_lang['lpn_field_well_pump_on']='Pampu iwake chini ya';
$ec_lang['lpn_field_well_pump_on_tip']='Kina cha tanki ambacho chini yake pampu huanza. Acha vyote viwili wazi ili kutokuwa na udhibiti wa kiotomatiki. Kisima huandika hiki na kiwango cha pampu kuzimika kama vidhibiti viwili kwenye pampu, vinavyoonyeshwa kwenye kisanduku cha Maktaba chini ya Vidhibiti.';
$ec_lang['lpn_field_well_pump_off']='Pampu izime juu ya';
$ec_lang['lpn_field_well_pump_off_tip']='Kina cha tanki ambacho juu yake pampu husimama. Lazima kiwe kikubwa kuliko kiwango cha pampu kuwaka, na vyote viwili lazima viwe kati ya kina cha chini na cha juu cha tanki.';
$ec_lang['lpn_field_well_pt_on_tip']='Shinikizo la kipimo ambalo chini yake pampu huanza. Huhifadhiwa kama kimo cha shinikizo (kiwango cha tanki) katika kidhibiti cha pampu kwenye kisanduku cha Maktaba chini ya Vidhibiti.';
$ec_lang['lpn_field_well_pt_off_tip']='Shinikizo la kipimo ambalo juu yake pampu husimama. Lazima liwe kubwa kuliko shinikizo la pampu kuwaka.';
$ec_lang['lpn_field_well_pt_empty']='Shinikizo tupu';
$ec_lang['lpn_field_well_pt_empty_tip']='Shinikizo la kipimo la chaji ya hewa tanki likiwa halina maji, shinikizo la awali. Acha wazi kwa psi 2 chini ya shinikizo la pampu kuwaka.';
$ec_lang['lpn_field_well_pt_volume']='Ujazo wote wa tanki';
$ec_lang['lpn_field_well_pt_volume_tip']='Ujazo wote wa tanki, maji na hewa pamoja. Ukubwa wa awali wa tanki ni galoni 20 (futi za ujazo 2.7) au lita 76 (mita za ujazo 0.076), ukubwa wa kawaida wa nyumba moja. Kisima huandika mkondo wa ujazo wa tanki kutoka ujazo huu, shinikizo, na sheria ya Boyle, kwa shinikizo la angahewa kuchukuliwa kuwa psi 14.7.';
$ec_lang['lpn_field_well_pt_on_head']='Kimo cha shinikizo la pampu kuwaka';
$ec_lang['lpn_field_well_pt_off_head']='Kimo cha shinikizo la pampu kuzimika';
$ec_lang['lpn_field_well_pt_head_tip']='Shinikizo la pampu kuwaka au kuzimika kama kimo cha maji. Ni kiwango cha tanki, kinachoamsha vidhibiti vya pampu.';
$ec_lang['lpn_tank_associated']='Inahusishwa na Kisima {id}. Badilisha sifa za ujazo na udhibiti huko.';
$ec_lang['lpn_diag_demand_pattern_refused']='Miunganiko hii inarejelea muundo wa mahitaji usiokuwepo. Chagua muundo ulio kwenye Maktaba, au ondoa muundo, kwenye kisanduku cha Sifa cha kila mmoja:';
